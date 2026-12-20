<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inventaris;
use App\Models\PeminjamanPerson;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanPersonController extends Controller
{
    private function authorizeWrite()
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'Petugas'])) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
        }
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = PeminjamanPerson::with('inventaris');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_booking', 'like', "%{$q}%")
                    ->orWhere('nama_peminjam', 'like', "%{$q}%")
                    ->orWhere('kontak', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%")
                    ->orWhere('keperluan', 'like', "%{$q}%")
                    ->orWhereHas('inventaris', fn ($b) => $b->where('nama', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori_peminjam')) {
            $query->where('kategori_peminjam', $request->kategori_peminjam);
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

        return view('peminjaman_person.index', compact('peminjaman', 'inventaris'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'inventaris_id'     => 'required|exists:inventaris,id',
            'nama_peminjam'     => 'required|string|max:100',
            'kategori_peminjam' => 'required|in:internal,masyarakat',
            'kontak'            => 'nullable|string|max:50',
            'alamat'            => 'nullable|string|max:255',
            'keperluan'         => 'nullable|string|max:255',
            'foto_peminjam'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jumlah_pinjam'     => 'required|integer|min:1',
            'tanggal_pinjam'    => 'required|date',
            'rencana_kembali'   => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        $inventaris = Inventaris::findOrFail($request->inventaris_id);

        if ($inventaris->kondisi === 'hilang') {
            return back()->with('error', 'Barang dengan kondisi hilang tidak dapat dipinjam.');
        }

        if ($request->jumlah_pinjam > $inventaris->jumlah) {
            return back()->with('error', 'Jumlah pinjam melebihi stok tersedia');
        }

        $fotoPath = null;
        if ($request->hasFile('foto_peminjam')) {
            $fotoPath = $request->file('foto_peminjam')->store('peminjaman_person', 'public');
        }

        $kodeBooking = PeminjamanPerson::generateKodeBooking();

        PeminjamanPerson::create([
            'kode_booking'      => $kodeBooking,
            'inventaris_id'     => $request->inventaris_id,
            'nama_peminjam'     => $request->nama_peminjam,
            'kategori_peminjam' => $request->kategori_peminjam,
            'kontak'            => $request->kontak,
            'alamat'            => $request->alamat,
            'keperluan'         => $request->keperluan,
            'foto_peminjam'     => $fotoPath,
            'jumlah_pinjam'     => $request->jumlah_pinjam,
            'tanggal_pinjam'    => $request->tanggal_pinjam,
            'rencana_kembali'   => $request->rencana_kembali,
            'status'            => 'pending',
        ]);

        ActivityLog::record('tambah', 'Peminjaman Perorangan', "Membuat peminjaman [{$kodeBooking}] untuk {$request->nama_peminjam} ({$inventaris->nama}, {$request->jumlah_pinjam} unit).");

        return redirect('/peminjaman-person')->with('success', "Request peminjaman berhasil dibuat (Kode: {$kodeBooking})");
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
            $peminjaman = PeminjamanPerson::lockForUpdate()->findOrFail($id);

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

            $kode = $peminjaman->kode_booking ?: '#' . $peminjaman->id;
            $logDesc = "Mengubah status peminjaman [{$kode}] ({$peminjaman->nama_peminjam} - {$inventaris->nama}) menjadi {$request->status}.";
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        if ($logDesc) {
            ActivityLog::record($request->status, 'Peminjaman Perorangan', $logDesc);
        }

        return redirect('/peminjaman-person')->with('success', 'Status peminjaman diperbarui');
    }

    public function exportPdf(Request $request)
    {
        $peminjaman = $this->buildFilteredQuery($request)->latest()->get();
        $pdf = Pdf::loadView('pdf.peminjaman_person', compact('peminjaman'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Peminjaman-Perorangan-' . date('Ymd') . '.pdf');
    }

    public function cetakBukti($id)
    {
        $peminjaman = PeminjamanPerson::with('inventaris')->findOrFail($id);
        $pdf = Pdf::loadView('pdf.bukti_peminjaman', compact('peminjaman'))
            ->setPaper('a4', 'portrait');

        $kode = $peminjaman->kode_booking ?: $peminjaman->id;

        return $pdf->download('Bukti-Peminjaman-' . $kode . '.pdf');
    }
}
