@extends('layouts.app')
@section('title','Dashboard - APLIKASI SARPRAS')
@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="page-title">Selamat Datang di Aplikasi SARPRAS</div>
        <p class="page-subtitle mb-0">Ringkasan inventaris dan peminjaman sarana prasarana Kelurahan Argasunya</p>
    </div>
    <a href="{{ route('portal.index') }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-globe me-1"></i>Lihat Portal Publik Warga
    </a>
</div>

{{-- Banner Notifikasi Penting (Pending / Terlambat) --}}
@if($totalPending > 0 || $totalTerlambat > 0)
<div class="row g-3 mb-4">
    @if($totalPending > 0)
    <div class="col-md-6">
        <div class="alert alert-warning d-flex align-items-center justify-content-between mb-0 shadow-sm" style="background:#fff9db;color:#8a5a00;">
            <div>
                <i class="bi bi-hourglass-split me-2"></i>
                <strong>{{ $totalPending }} pengajuan menunggu persetujuan</strong>
                <span class="small d-block">({{ $pendingRuanganCount }} ruangan, {{ $pendingPersonCount }} perorangan/warga)</span>
            </div>
            <a href="{{ $pendingPersonCount > 0 ? route('peminjaman-person.index', ['status' => 'pending']) : route('peminjaman.index', ['status' => 'pending']) }}" class="btn btn-sm btn-warning">
                Tinjau
            </a>
        </div>
    </div>
    @endif

    @if($totalTerlambat > 0)
    <div class="col-md-6">
        <div class="alert alert-danger d-flex align-items-center justify-content-between mb-0 shadow-sm">
            <div>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>{{ $totalTerlambat }} peminjaman melewati batas kembali</strong>
                <span class="small d-block">Segera hubungi peminjam untuk pengembalian barang.</span>
            </div>
            <a href="{{ $terlambatPerson->count() > 0 ? route('peminjaman-person.index', ['terlambat' => 1]) : route('peminjaman.index', ['terlambat' => 1]) }}" class="btn btn-sm btn-danger">
                Lihat
            </a>
        </div>
    </div>
    @endif
</div>
@endif

{{-- Kartu Statistik Utama --}}
<div class="row g-4">
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#eef2ff;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-box-seam" style="font-size:1.6rem;color:#3b5bdb;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#3b5bdb;">{{ $totalInventaris }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Inventaris Gudang</h6>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#fff0f6;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-building" style="font-size:1.6rem;color:#e64980;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#e64980;">{{ $totalRuangan }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Total Ruangan</h6>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#fff9db;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-arrow-left-right" style="font-size:1.6rem;color:#f59f00;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#f59f00;">{{ $totalPeminjaman }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Total Peminjaman</h6>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#ebfbee;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-check-circle-fill" style="font-size:1.6rem;color:#37b24d;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#37b24d;">{{ $peminjamanAktif }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Peminjaman Aktif</h6>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <p class="fs-2 fw-bold mb-0 text-success">{{ $barangTersedia }}</p>
                <small class="text-muted fw-semibold text-uppercase">Barang Tersedia</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <p class="fs-2 fw-bold mb-0 text-danger">{{ $barangHabis }}</p>
                <small class="text-muted fw-semibold text-uppercase">Barang Habis</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <p class="fs-2 fw-bold mb-0 text-warning">{{ $totalPending }}</p>
                <small class="text-muted fw-semibold text-uppercase">Menunggu Persetujuan</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <p class="fs-2 fw-bold mb-0 text-danger">{{ $totalTerlambat }}</p>
                <small class="text-muted fw-semibold text-uppercase">Terlambat Kembali</small>
            </div>
        </div>
    </div>
</div>

{{-- GRAFIK ANALISIS PEMINJAMAN --}}
<div class="row g-4 mt-2">
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:38px;height:38px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:12px;">
                        <i class="bi bi-bar-chart-fill" style="font-size:1.1rem;color:#3b5bdb;"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold" style="font-size:0.95rem;">Peminjaman Barang per Ruangan</h6>
                        <small class="text-muted">Jumlah transaksi peminjaman dari setiap ruangan</small>
                    </div>
                </div>
                <div style="position:relative; height:260px;">
                    <canvas id="chartPeminjamanRuangan"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:38px;height:38px;background:#fff9db;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:12px;">
                        <i class="bi bi-pie-chart-fill" style="font-size:1.1rem;color:#f59f00;"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold" style="font-size:0.95rem;">Perbandingan Jenis Peminjaman</h6>
                        <small class="text-muted">Ruangan vs Perorangan/Warga</small>
                    </div>
                </div>
                <div style="position:relative; height:210px; display:flex; align-items:center; justify-content:center;">
                    <canvas id="chartPerbandinganPeminjaman"></canvas>
                </div>
                <div class="d-flex justify-content-center gap-4 mt-3">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:14px;height:14px;border-radius:4px;background:#3b5bdb;"></div>
                        <small class="text-muted">Ruangan <strong class="text-dark">({{ $totalPeminjamanRuangan }})</strong></small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:14px;height:14px;border-radius:4px;background:#f59f00;"></div>
                        <small class="text-muted">Perorangan <strong class="text-dark">({{ $totalPeminjamanPerson }})</strong></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- PANEL PENGAJUAN PENDING & AKTIVITAS TERBARU --}}
<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history text-warning me-2"></i>Pengajuan Warga/Perorangan Pending</span>
                <a href="{{ route('peminjaman-person.index', ['status' => 'pending']) }}" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 small">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Barang</th>
                                <th>Tgl Pinjam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingTerbaruPerson as $pp)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $pp->nama_peminjam }}</div>
                                    <span class="text-muted">{{ $pp->kode_booking ?? '#'.$pp->id }}</span>
                                </td>
                                <td>{{ $pp->inventaris->nama ?? '-' }} ({{ $pp->jumlah_pinjam }})</td>
                                <td>{{ $pp->tanggal_pinjam }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Tidak ada pengajuan pending saat ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity text-primary me-2"></i>Aktivitas Terbaru</span>
                @if(Auth::user()->hasAnyRole(['Admin', 'Lurah']))
                    <a href="{{ route('activity-logs.index') }}" class="small text-decoration-none">Lihat semua</a>
                @endif
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush small">
                    @forelse($aktivitasTerbaru as $log)
                    <li class="list-group-item px-3 py-2">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $log->aktor }}</strong>
                            <span class="text-muted">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted">{{ $log->deskripsi }}</div>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted py-4">Belum ada aktivitas tercatat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const barColors = [
        '#3b5bdb','#e64980','#f59f00','#37b24d','#7950f2',
        '#1098ad','#f06595','#74c0fc','#a9e34b','#ffa94d'
    ];

    const ruanganLabels = @json($peminjamanPerRuangan->pluck('nama'));
    const ruanganTotals = @json($peminjamanPerRuangan->pluck('total'));

    const ctxBar = document.getElementById('chartPeminjamanRuangan').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ruanganLabels.length > 0 ? ruanganLabels : ['Belum ada data'],
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: ruanganTotals.length > 0 ? ruanganTotals : [0],
                backgroundColor: ruanganLabels.map((_, i) => barColors[i % barColors.length] + 'CC'),
                borderColor: ruanganLabels.map((_, i) => barColors[i % barColors.length]),
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} transaksi` } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: 'rgba(0,0,0,0.06)' } },
                x: { ticks: { font: { size: 11 } }, grid: { display: false } }
            }
        }
    });

    const totalRuangan = {{ $totalPeminjamanRuangan }};
    const totalPerson  = {{ $totalPeminjamanPerson }};

    const ctxPie = document.getElementById('chartPerbandinganPeminjaman').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Peminjaman Ruangan', 'Peminjaman Perorangan'],
            datasets: [{
                data: [totalRuangan, totalPerson],
                backgroundColor: ['#3b5bdbCC', '#f59f00CC'],
                borderColor: ['#3b5bdb', '#f59f00'],
                borderWidth: 2,
                hoverOffset: 10,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const total = totalRuangan + totalPerson;
                            const pct = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                            return ` ${ctx.parsed} transaksi (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>

@endsection
