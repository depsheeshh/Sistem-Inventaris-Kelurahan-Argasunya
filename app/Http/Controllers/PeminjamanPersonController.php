<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PeminjamanPerson;
use App\Models\Inventaris;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanPersonController extends Controller
{
    private function authorizeWrite()
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'Petugas'])) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
        }
    }

    public function index()
    {
        // Terbaru di atas
        $peminjaman = PeminjamanPerson::with('inventaris')->latest()->paginate(10);
        $inventaris = Inventaris::where('jumlah', '>', 0)->where('kondisi', '!=', 'hilang')->orderBy('nama')->get();
        return view('peminjaman_person.index', compact('peminjaman', 'inventaris'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'inventaris_id'  => 'required|exists:inventaris,id',
            'nama_peminjam'  => 'required|string|max:100',
            'kontak'         => 'nullable|string|max:50',
            'foto_peminjam'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jumlah_pinjam'  => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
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

        PeminjamanPerson::create([
            'inventaris_id'  => $request->inventaris_id,
            'nama_peminjam'  => $request->nama_peminjam,
            'kontak'         => $request->kontak,
            'foto_peminjam'  => $fotoPath,
            'jumlah_pinjam'  => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status'         => 'pending',
        ]);

        return redirect('/peminjaman-person')->with('success', 'Request peminjaman berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWrite();

        $request->validate([
            'status' => 'required|in:disetujui,ditolak,dikembalikan',
        ]);

        $errorMessage = null;

        DB::transaction(function () use ($request, $id, &$errorMessage) {
            $peminjaman = PeminjamanPerson::lockForUpdate()->findOrFail($id);

            // Jika sudah final, jangan bisa diubah lagi
            if (in_array($peminjaman->status, ['dikembalikan', 'ditolak'])) {
                $errorMessage = 'Transaksi sudah selesai, tidak bisa diubah lagi';
                return;
            }

            $inventaris = Inventaris::lockForUpdate()->findOrFail($peminjaman->inventaris_id);

            // Pending → Disetujui
            if ($request->status === 'disetujui' && $peminjaman->status === 'pending') {
                if ($peminjaman->jumlah_pinjam > $inventaris->jumlah) {
                    $errorMessage = 'Stok tidak cukup untuk disetujui';
                    return;
                }
                $inventaris->jumlah -= $peminjaman->jumlah_pinjam;
                $inventaris->status = $inventaris->jumlah > 0 ? 'tersedia' : 'habis';
                $inventaris->save();
            }

            // Disetujui → Ditolak (tidak boleh)
            if ($request->status === 'ditolak' && $peminjaman->status === 'disetujui') {
                $errorMessage = 'Transaksi yang sudah disetujui tidak bisa ditolak';
                return;
            }

            // Disetujui → Dikembalikan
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
            $peminjaman->save();
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        return redirect('/peminjaman-person')->with('success', 'Status peminjaman diperbarui');
    }

    /**
     * Export semua data peminjaman perorangan ke PDF.
     */
    public function exportPdf()
    {
        $peminjaman = PeminjamanPerson::with('inventaris')->latest()->get();
        $pdf = Pdf::loadView('pdf.peminjaman_person', compact('peminjaman'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Peminjaman-Perorangan-' . date('Ymd') . '.pdf');
    }
}
