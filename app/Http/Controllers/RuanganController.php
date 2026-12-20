<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;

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

    /**
     * Export data peminjaman per ruangan ke PDF.
     */
    public function exportPdf($kode)
    {
        $ruangan   = Ruangan::where('kode', $kode)->firstOrFail();
        $peminjaman = Peminjaman::with('inventaris', 'user')
                        ->where('ruangan_id', $ruangan->id)
                        ->latest()
                        ->get();

        $pdf = Pdf::loadView('pdf.peminjaman', compact('ruangan', 'peminjaman'))
                  ->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Ruangan-' . str_replace(' ', '-', $ruangan->nama) . '-' . date('Ymd') . '.pdf';
        return $pdf->download($namaFile);
    }
}
