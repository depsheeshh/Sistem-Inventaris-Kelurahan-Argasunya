<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Peminjaman;
use App\Models\Ruangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RuanganController extends Controller
{
    public function index($kode)
    {
        $ruangan = Ruangan::where('kode', $kode)->firstOrFail();
        $peminjaman = Peminjaman::with('inventaris', 'user')
            ->where('ruangan_id', $ruangan->id)
            ->latest()
            ->get();

        return view('ruangan.index', compact('ruangan', 'peminjaman'));
    }

    public function exportPdf($kode)
    {
        $ruangan = Ruangan::where('kode', $kode)->firstOrFail();
        $peminjaman = Peminjaman::with('inventaris', 'user')
            ->where('ruangan_id', $ruangan->id)
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pdf.peminjaman', compact('ruangan', 'peminjaman'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Ruangan-' . str_replace(' ', '-', $ruangan->nama) . '-' . date('Ymd') . '.pdf';

        return $pdf->download($namaFile);
    }

    public function manage()
    {
        $ruangans = Ruangan::withCount('peminjaman')->orderBy('nama')->get();

        return view('ruangan.manage', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'nullable|string|max:50|alpha_dash|unique:ruangan,kode',
        ]);

        $kode = $request->filled('kode')
            ? Str::slug($request->kode)
            : Str::slug($request->nama);

        if (Ruangan::where('kode', $kode)->exists()) {
            return back()->with('error', "Kode ruangan '{$kode}' sudah digunakan. Silakan masukkan kode lain.");
        }

        $ruangan = Ruangan::create([
            'nama' => $request->nama,
            'kode' => $kode,
        ]);

        ActivityLog::record('tambah', 'Ruangan', "Menambahkan ruangan baru: {$ruangan->nama} ({$ruangan->kode}).");

        return redirect()->route('ruangan.manage')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:50|alpha_dash|unique:ruangan,kode,' . $ruangan->id,
        ]);

        $ruangan->update([
            'nama' => $request->nama,
            'kode' => Str::slug($request->kode),
        ]);

        ActivityLog::record('ubah', 'Ruangan', "Memperbarui ruangan: {$ruangan->nama} ({$ruangan->kode}).");

        return redirect()->route('ruangan.manage')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);

        if ($ruangan->peminjaman()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki riwayat peminjaman barang.');
        }

        $nama = $ruangan->nama;
        $ruangan->delete();

        ActivityLog::record('hapus', 'Ruangan', "Menghapus ruangan: {$nama}.");

        return redirect()->route('ruangan.manage')->with('success', 'Ruangan berhasil dihapus.');
    }
}
