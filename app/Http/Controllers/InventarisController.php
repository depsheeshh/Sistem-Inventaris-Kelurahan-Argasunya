<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventaris;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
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
        // Terbaru di atas
        $inventaris = Inventaris::latest()->paginate(10);
        return view('inventaris.index', compact('inventaris'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'nama'    => 'required',
            'jumlah'  => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak,hilang',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('inventaris', 'public');
        }

        Inventaris::create([
            'nama'    => $request->nama,
            'jumlah'  => $request->jumlah,
            'kondisi' => $request->kondisi,
            'status'  => 'tersedia',
            'foto'    => $fotoPath,
        ]);

        return redirect('/inventaris')->with('success', 'Barang inventaris berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $this->authorizeWrite();

        $inventaris = Inventaris::findOrFail($id);

        $request->validate([
            'nama'    => 'required',
            'jumlah'  => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak,hilang',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['nama', 'jumlah', 'kondisi']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($inventaris->foto) {
                Storage::disk('public')->delete($inventaris->foto);
            }
            $data['foto'] = $request->file('foto')->store('inventaris', 'public');
        }

        $inventaris->update($data);
        return redirect('/inventaris')->with('success', 'Barang inventaris berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->authorizeWrite();

        $inventaris = Inventaris::findOrFail($id);

        // Hapus foto dari storage jika ada
        if ($inventaris->foto) {
            Storage::disk('public')->delete($inventaris->foto);
        }

        $inventaris->delete();
        return redirect('/inventaris')->with('success', 'Barang inventaris berhasil dihapus');
    }
}
