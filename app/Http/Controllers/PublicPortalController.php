<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inventaris;
use App\Models\PeminjamanPerson;
use App\Models\Ruangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventaris::query()
            ->where('kondisi', '!=', 'hilang');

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

        if ($request->input('hanya_tersedia') === '1') {
            $query->where('jumlah', '>', 0);
        }

        $katalog = $query->orderByDesc('jumlah')->orderBy('nama')->paginate(9)->withQueryString();
        $barangTersediaList = Inventaris::where('jumlah', '>', 0)
            ->where('kondisi', '!=', 'hilang')
            ->orderBy('nama')
            ->get();

        $stats = [
            'jenis_tersedia' => Inventaris::where('jumlah', '>', 0)->where('kondisi', '!=', 'hilang')->count(),
            'total_unit'     => (int) Inventaris::where('kondisi', '!=', 'hilang')->sum('jumlah'),
            'total_ruangan'  => Ruangan::count(),
        ];

        $kategoriList = Inventaris::KATEGORI_LIST;

        return view('public.portal', compact('katalog', 'barangTersediaList', 'stats', 'kategoriList'));
    }

    public function storeRequest(Request $request)
    {
        $request->validate([
            'inventaris_id'     => 'required|exists:inventaris,id',
            'nama_peminjam'     => 'required|string|max:100',
            'kategori_peminjam' => 'required|in:internal,masyarakat',
            'kontak'            => 'required|string|max:50',
            'alamat'            => 'required|string|max:255',
            'keperluan'         => 'required|string|max:255',
            'jumlah_pinjam'     => 'required|integer|min:1',
            'tanggal_pinjam'    => 'required|date',
            'rencana_kembali'   => 'required|date|after_or_equal:tanggal_pinjam',
            'foto_peminjam'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $inventaris = Inventaris::findOrFail($request->inventaris_id);

        if ($inventaris->kondisi === 'hilang' || $inventaris->jumlah < 1) {
            return back()->withInput()->with('error', 'Maaf, barang tersebut sedang tidak tersedia untuk dipinjam.');
        }

        if ($request->jumlah_pinjam > $inventaris->jumlah) {
            return back()->withInput()->with('error', "Jumlah pinjam melebihi stok tersedia ({$inventaris->jumlah} unit).");
        }

        $fotoPath = null;
        if ($request->hasFile('foto_peminjam')) {
            $fotoPath = $request->file('foto_peminjam')->store('peminjaman_person', 'public');
        }

        $kodeBooking = PeminjamanPerson::generateKodeBooking();

        $peminjaman = PeminjamanPerson::create([
            'kode_booking'      => $kodeBooking,
            'inventaris_id'     => $inventaris->id,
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

        ActivityLog::record(
            'pengajuan_publik',
            'Peminjaman Perorangan',
            "Pengajuan online [{$kodeBooking}] oleh {$peminjaman->nama_peminjam} ({$peminjaman->kategori_peminjam}) untuk {$inventaris->nama} ({$peminjaman->jumlah_pinjam} unit).",
            $peminjaman->nama_peminjam
        );

        return redirect()->route('portal.index')->with('booking_success', [
            'kode_booking'  => $kodeBooking,
            'nama_peminjam' => $peminjaman->nama_peminjam,
            'barang'        => $inventaris->nama,
            'jumlah'        => $peminjaman->jumlah_pinjam,
        ]);
    }

    public function cekStatus(Request $request)
    {
        $keyword = trim((string) $request->input('q', ''));
        $results = collect();

        if ($keyword !== '') {
            $results = PeminjamanPerson::with('inventaris')
                ->where('kode_booking', $keyword)
                ->orWhere('kontak', 'like', "%{$keyword}%")
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('public.cek-status', compact('keyword', 'results'));
    }

    public function cetakBukti(string $kodeBooking)
    {
        $peminjaman = PeminjamanPerson::with('inventaris')
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.bukti_peminjaman', compact('peminjaman'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Bukti-Peminjaman-' . $peminjaman->kode_booking . '.pdf');
    }
}
