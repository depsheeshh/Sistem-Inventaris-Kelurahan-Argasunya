<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use App\Models\Ruangan;
use App\Models\Peminjaman;
use App\Models\PeminjamanPerson;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInventaris = Inventaris::count();
        $totalRuangan = Ruangan::count();

        $totalPeminjamanRuangan = Peminjaman::count();
        $totalPeminjamanPerson  = PeminjamanPerson::count();
        $totalPeminjaman        = $totalPeminjamanRuangan + $totalPeminjamanPerson;

        $peminjamanAktif = Peminjaman::where('status', 'disetujui')->count()
            + PeminjamanPerson::where('status', 'disetujui')->count();

        $barangTersedia = Inventaris::where('jumlah', '>', 0)->count();
        $barangHabis = Inventaris::where('jumlah', '=', 0)->count();

        // Data grafik: peminjaman per ruangan (bar chart)
        $peminjamanPerRuangan = Peminjaman::with('ruangan')
            ->selectRaw('ruangan_id, COUNT(*) as total')
            ->groupBy('ruangan_id')
            ->get()
            ->map(function ($item) {
                return [
                    'nama'  => $item->ruangan ? $item->ruangan->nama : 'Unknown',
                    'total' => $item->total,
                ];
            });

        return view('dashboard', compact(
            'totalInventaris','totalRuangan','totalPeminjaman','peminjamanAktif',
            'barangTersedia','barangHabis',
            'peminjamanPerRuangan','totalPeminjamanRuangan','totalPeminjamanPerson'
        ));
    }
}


