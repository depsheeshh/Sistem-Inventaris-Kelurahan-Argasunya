<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Inventaris;
use App\Models\Ruangan;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{
    /**
     * Hanya Admin & Petugas yang boleh akses method write.
     */
    private function authorizeWrite()
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'Petugas'])) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
        }
    }

    public function index()
    {
        $peminjaman = Peminjaman::with(['inventaris', 'ruangan', 'user'])->latest()->paginate(10);
        $inventaris = Inventaris::where('jumlah', '>', 0)->get(); // hanya stok > 0
        $ruangan    = Ruangan::all();
        return view('peminjaman.index', compact('peminjaman', 'inventaris', 'ruangan'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'inventaris_id' => 'required|exists:inventaris,id',
            'ruangan_id'    => 'required|exists:ruangan,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $inventaris = Inventaris::findOrFail($request->inventaris_id);

        if ($request->jumlah_pinjam > $inventaris->jumlah) {
            return back()->with('error', 'Jumlah pinjam melebihi stok tersedia');
        }

        Peminjaman::create([
            'inventaris_id'  => $request->inventaris_id,
            'ruangan_id'     => $request->ruangan_id,
            'user_id'        => auth()->id(),
            'jumlah_pinjam'  => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status'         => 'pending',
        ]);

        // stok belum dikurangi sampai status disetujui
        return redirect('/peminjaman')->with('success', 'Request peminjaman berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWrite();

        $peminjaman = Peminjaman::findOrFail($id);

        // Jika sudah final, jangan bisa diubah lagi
        if (in_array($peminjaman->status, ['dikembalikan', 'ditolak'])) {
            return back()->with('error', 'Transaksi sudah selesai, tidak bisa diubah lagi');
        }

        $request->validate([
            'status' => 'required|in:disetujui,ditolak,dikembalikan',
        ]);

        $inventaris = $peminjaman->inventaris;

        // Pending → Disetujui
        if ($request->status == 'disetujui' && $peminjaman->status == 'pending') {
            if ($peminjaman->jumlah_pinjam > $inventaris->jumlah) {
                return back()->with('error', 'Stok tidak cukup untuk disetujui');
            }
            $inventaris->jumlah -= $peminjaman->jumlah_pinjam;

            // cek status setelah stok berkurang
            $inventaris->status = $inventaris->jumlah > 0 ? 'tersedia' : 'habis';
            $inventaris->save();
        }

        // Disetujui → Ditolak (tidak boleh)
        if ($request->status == 'ditolak' && $peminjaman->status == 'disetujui') {
            return back()->with('error', 'Transaksi yang sudah disetujui tidak bisa ditolak');
        }

        // Disetujui → Dikembalikan
        if ($request->status == 'dikembalikan') {
            if ($peminjaman->status != 'disetujui') {
                return back()->with('error', 'Tidak bisa mengembalikan barang yang belum disetujui');
            }
            $inventaris->jumlah += $peminjaman->jumlah_pinjam;

            // cek status setelah stok bertambah
            $inventaris->status = $inventaris->jumlah > 0 ? 'tersedia' : 'habis';
            $inventaris->save();

            $peminjaman->tanggal_kembali = now();
        }

        $peminjaman->status = $request->status;
        $peminjaman->save();

        return redirect('/peminjaman')->with('success', 'Status peminjaman diperbarui');
  

    }

    /**
     * Export semua data peminjaman ke PDF.
     */
    public function exportPdf()
    {
        $peminjaman = Peminjaman::with(['inventaris', 'ruangan', 'user'])->get();
        $pdf = Pdf::loadView('pdf.peminjaman', compact('peminjaman'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Peminjaman-Barang-' . date('Ymd') . '.pdf');
    }

}


