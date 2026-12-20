<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inventaris;
use App\Models\Peminjaman;
use App\Models\Ruangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    private function authorizeWrite()
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'Petugas'])) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
        }
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Peminjaman::with(['inventaris', 'ruangan', 'user']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('keperluan', 'like', "%{$q}%")
                    ->orWhereHas('inventaris', fn ($b) => $b->where('nama', 'like', "%{$q}%")->orWhere('kode_barang', 'like', "%{$q}%"))
                    ->orWhereHas('ruangan', fn ($r) => $r->where('nama', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ruangan_id')) {
            $query->where('ruangan_id', $request->ruangan_id);
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        }

        if ($request->input('terlambat') === '1') {
            $query->where('status', 'disetujui')
                ->whereNotNull('rencana_kembali')
                ->whereDate('rencana_kembali', '<', now()->toDateString());
        }

        return $query;
    }

    public function index(Request $request)
    {
        $peminjaman = $this->buildFilteredQuery($request)->latest()->paginate(10)->withQueryString();
        $inventaris = Inventaris::where('jumlah', '>', 0)->where('kondisi', '!=', 'hilang')->orderBy('nama')->get();
        $ruangan    = Ruangan::orderBy('nama')->get();

        return view('peminjaman.index', compact('peminjaman', 'inventaris', 'ruangan'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'inventaris_id'   => 'required|exists:inventaris,id',
            'ruangan_id'      => 'required|exists:ruangan,id',
            'jumlah_pinjam'   => 'required|integer|min:1',
            'tanggal_pinjam'  => 'required|date',
            'rencana_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'keperluan'       => 'nullable|string|max:255',
        ]);

        $inventaris = Inventaris::findOrFail($request->inventaris_id);
        $ruangan = Ruangan::findOrFail($request->ruangan_id);

        if ($inventaris->kondisi === 'hilang') {
            return back()->with('error', 'Barang dengan kondisi hilang tidak dapat dipinjam.');
        }

        if ($request->jumlah_pinjam > $inventaris->jumlah) {
            return back()->with('error', 'Jumlah pinjam melebihi stok tersedia');
        }

        Peminjaman::create([
            'inventaris_id'   => $request->inventaris_id,
            'ruangan_id'      => $request->ruangan_id,
            'user_id'         => auth()->id(),
            'jumlah_pinjam'   => $request->jumlah_pinjam,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'rencana_kembali' => $request->rencana_kembali,
            'keperluan'       => $request->keperluan,
            'status'          => 'pending',
        ]);

        ActivityLog::record('tambah', 'Peminjaman Ruangan', "Membuat request peminjaman {$inventaris->nama} ({$request->jumlah_pinjam} unit) untuk {$ruangan->nama}.");

        return redirect('/peminjaman')->with('success', 'Request peminjaman berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWrite();

        $request->validate([
            'status'  => 'required|in:disetujui,ditolak,dikembalikan',
            'catatan' => 'nullable|string|max:500',
        ]);

        $errorMessage = null;
        $logDesc = null;

        DB::transaction(function () use ($request, $id, &$errorMessage, &$logDesc) {
            $peminjaman = Peminjaman::with(['inventaris', 'ruangan'])->lockForUpdate()->findOrFail($id);

            if (in_array($peminjaman->status, ['dikembalikan', 'ditolak'])) {
                $errorMessage = 'Transaksi sudah selesai, tidak bisa diubah lagi';
                return;
            }

            $inventaris = Inventaris::lockForUpdate()->findOrFail($peminjaman->inventaris_id);

            if ($request->status === 'disetujui' && $peminjaman->status === 'pending') {
                if ($peminjaman->jumlah_pinjam > $inventaris->jumlah) {
                    $errorMessage = 'Stok tidak cukup untuk disetujui';
                    return;
                }
                $inventaris->jumlah -= $peminjaman->jumlah_pinjam;
                $inventaris->status = $inventaris->jumlah > 0 ? 'tersedia' : 'habis';
                $inventaris->save();
            }

            if ($request->status === 'ditolak' && $peminjaman->status === 'disetujui') {
                $errorMessage = 'Transaksi yang sudah disetujui tidak bisa ditolak';
                return;
            }

            if ($request->status === 'dikembalikan') {
                if ($peminjaman->status !== 'disetujui') {
                    $errorMessage = 'Tidak bisa mengembalikan barang yang belum disetujui';
                    return;
                }
                $inventaris->jumlah += $peminjaman->jumlah_pinjam;
                $inventaris->status = $inventaris->jumlah > 0 ? 'tersedia' : 'habis';
                $inventaris->save();

                $peminjaman->tanggal_kembali = now();
            }

            $peminjaman->status = $request->status;
            if ($request->filled('catatan')) {
                $peminjaman->catatan = $request->catatan;
            }
            $peminjaman->save();

            $ruanganNama = $peminjaman->ruangan?->nama ?? '-';
            $logDesc = "Mengubah status peminjaman {$inventaris->nama} ({$peminjaman->jumlah_pinjam} unit, {$ruanganNama}) menjadi {$request->status}.";
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        if ($logDesc) {
            ActivityLog::record($request->status, 'Peminjaman Ruangan', $logDesc);
        }

        return redirect('/peminjaman')->with('success', 'Status peminjaman diperbarui');
    }

    public function exportPdf(Request $request)
    {
        $peminjaman = $this->buildFilteredQuery($request)->latest()->get();
        $pdf = Pdf::loadView('pdf.peminjaman', compact('peminjaman'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Peminjaman-Barang-' . date('Ymd') . '.pdf');
    }
}
