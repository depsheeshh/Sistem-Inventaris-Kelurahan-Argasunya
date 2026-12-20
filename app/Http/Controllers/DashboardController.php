<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inventaris;
use App\Models\Peminjaman;
use App\Models\PeminjamanPerson;
use App\Models\Ruangan;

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

        $pendingRuanganCount = Peminjaman::where('status', 'pending')->count();
        $pendingPersonCount  = PeminjamanPerson::where('status', 'pending')->count();
        $totalPending        = $pendingRuanganCount + $pendingPersonCount;

        $today = now()->toDateString();
        $terlambatRuangan = Peminjaman::with(['inventaris', 'ruangan'])
            ->where('status', 'disetujui')
            ->whereNotNull('rencana_kembali')
            ->whereDate('rencana_kembali', '<', $today)
            ->orderBy('rencana_kembali')
            ->get();

        $terlambatPerson = PeminjamanPerson::with('inventaris')
            ->where('status', 'disetujui')
            ->whereNotNull('rencana_kembali')
            ->whereDate('rencana_kembali', '<', $today)
            ->orderBy('rencana_kembali')
            ->get();

        $totalTerlambat = $terlambatRuangan->count() + $terlambatPerson->count();

        $barangTersedia = Inventaris::where('jumlah', '>', 0)->count();
        $barangHabis = Inventaris::where('jumlah', '=', 0)->count();

        // Pengajuan pending terbaru (untuk aksi cepat petugas)
        $pendingTerbaruPerson = PeminjamanPerson::with('inventaris')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        // Aktivitas terbaru
        $aktivitasTerbaru = ActivityLog::latest()->limit(6)->get();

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
            'totalInventaris', 'totalRuangan', 'totalPeminjaman', 'peminjamanAktif',
            'totalPending', 'pendingRuanganCount', 'pendingPersonCount',
            'totalTerlambat', 'terlambatRuangan', 'terlambatPerson',
            'barangTersedia', 'barangHabis',
            'pendingTerbaruPerson', 'aktivitasTerbaru',
            'peminjamanPerRuangan', 'totalPeminjamanRuangan', 'totalPeminjamanPerson'
        ));
    }
}
