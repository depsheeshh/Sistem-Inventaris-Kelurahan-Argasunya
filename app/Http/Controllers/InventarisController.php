<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inventaris;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
{
    private function authorizeWrite()
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'Petugas'])) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
        }
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Inventaris::query();

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_barang', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $inventaris = $this->buildFilteredQuery($request)->latest()->paginate(10)->withQueryString();
        $kategoriList = Inventaris::KATEGORI_LIST;

        return view('inventaris.index', compact('inventaris', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'kode_barang' => 'nullable|string|max:30|unique:inventaris,kode_barang',
            'nama'        => 'required|string|max:255',
            'kategori'    => 'nullable|string|max:60',
            'deskripsi'   => 'nullable|string|max:1000',
            'jumlah'      => 'required|integer|min:0',
            'kondisi'     => 'required|in:baik,rusak,hilang',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('inventaris', 'public');
        }

        $kode = $request->filled('kode_barang')
            ? strtoupper(trim($request->kode_barang))
            : Inventaris::generateKodeBarang();

        $item = Inventaris::create([
            'kode_barang' => $kode,
            'nama'        => $request->nama,
            'kategori'    => $request->kategori ?: 'Lainnya',
            'deskripsi'   => $request->deskripsi,
            'jumlah'      => $request->jumlah,
            'kondisi'     => $request->kondisi,
            'status'      => $request->jumlah > 0 ? 'tersedia' : 'habis',
            'foto'        => $fotoPath,
        ]);

        ActivityLog::record('tambah', 'Inventaris', "Menambahkan barang [{$item->kode_barang}] {$item->nama} (stok: {$item->jumlah}, kondisi: {$item->kondisi}).");

        return redirect('/inventaris')->with('success', 'Barang inventaris berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWrite();

        $inventaris = Inventaris::findOrFail($id);

        $request->validate([
            'kode_barang' => 'nullable|string|max:30|unique:inventaris,kode_barang,' . $inventaris->id,
            'nama'        => 'required|string|max:255',
            'kategori'    => 'nullable|string|max:60',
            'deskripsi'   => 'nullable|string|max:1000',
            'jumlah'      => 'required|integer|min:0',
            'kondisi'     => 'required|in:baik,rusak,hilang',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['nama', 'kategori', 'deskripsi', 'jumlah', 'kondisi']);
        $data['kode_barang'] = $request->filled('kode_barang')
            ? strtoupper(trim($request->kode_barang))
            : ($inventaris->kode_barang ?: Inventaris::generateKodeBarang());
        $data['kategori'] = $request->kategori ?: 'Lainnya';
        $data['status'] = $request->jumlah > 0 ? 'tersedia' : 'habis';

        if ($request->hasFile('foto')) {
            if ($inventaris->foto) {
                Storage::disk('public')->delete($inventaris->foto);
            }
            $data['foto'] = $request->file('foto')->store('inventaris', 'public');
        }

        $inventaris->update($data);

        ActivityLog::record('ubah', 'Inventaris', "Memperbarui barang [{$inventaris->kode_barang}] {$inventaris->nama} (stok: {$inventaris->jumlah}, kondisi: {$inventaris->kondisi}).");

        return redirect('/inventaris')->with('success', 'Barang inventaris berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->authorizeWrite();

        $inventaris = Inventaris::findOrFail($id);

        $hasActiveLoan = $inventaris->peminjaman()->whereIn('status', ['pending', 'disetujui'])->exists()
            || $inventaris->peminjamanPerson()->whereIn('status', ['pending', 'disetujui'])->exists();

        if ($hasActiveLoan) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih memiliki peminjaman aktif atau menunggu persetujuan.');
        }

        if ($inventaris->peminjamanPerson()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih tercatat dalam riwayat peminjaman perorangan.');
        }

        $label = ($inventaris->kode_barang ? "[{$inventaris->kode_barang}] " : '') . $inventaris->nama;

        if ($inventaris->foto) {
            Storage::disk('public')->delete($inventaris->foto);
        }

        $inventaris->delete();

        ActivityLog::record('hapus', 'Inventaris', "Menghapus barang {$label}.");

        return redirect('/inventaris')->with('success', 'Barang inventaris berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $inventaris = $this->buildFilteredQuery($request)->orderBy('nama')->get();

        $pdf = Pdf::loadView('pdf.inventaris', compact('inventaris'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Data-Inventaris-' . date('Ymd') . '.pdf');
    }
}
