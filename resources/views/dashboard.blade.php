@extends('layouts.app')
@section('title','Dashboard - APLIKASI SARPRAS')
@section('content')

<div class="page-title">Selamat Datang di Aplikasi SARPRAS</div>
<p class="page-subtitle">Ringkasan data inventaris sarana dan prasarana</p>

<div class="row g-4">
    <!-- Inventaris Gudang -->
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#eef2ff;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-box-seam" style="font-size:1.6rem;color:#3b5bdb;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#3b5bdb;">{{ $totalInventaris }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Inventaris Gudang</h6>
            </div>
        </div>
    </div>

    <!-- Total Ruangan -->
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#fff0f6;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-building" style="font-size:1.6rem;color:#e64980;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#e64980;">{{ $totalRuangan }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Total Ruangan</h6>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#fff9db;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-arrow-left-right" style="font-size:1.6rem;color:#f59f00;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#f59f00;">{{ $totalPeminjaman }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Total Peminjaman</h6>
            </div>
        </div>
    </div>

    <!-- Peminjaman Aktif -->
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#ebfbee;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-check-circle-fill" style="font-size:1.6rem;color:#37b24d;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#37b24d;">{{ $peminjamanAktif }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Peminjaman Aktif</h6>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
    <!-- Barang Tersedia -->
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#ebfbee;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-check-circle-fill" style="font-size:1.6rem;color:#37b24d;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#37b24d;">{{ $barangTersedia }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Barang Tersedia</h6>
            </div>
        </div>
    </div>

    <!-- Barang Habis -->
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="width:52px;height:52px;background:#fff5f5;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-x-circle-fill" style="font-size:1.6rem;color:#c92a2a;"></i>
                </div>
                <p class="display-5 fw-bold mb-1" style="color:#c92a2a;">{{ $barangHabis }}</p>
                <h6 class="text-muted mb-0" style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Barang Habis</h6>
            </div>
        </div>
    </div>
</div>

</div>

{{-- ===== GRAFIK ANALISIS PEMINJAMAN ===== --}}
<div class="row g-4 mt-3">
    {{-- Grafik Bar: Peminjaman Per Ruangan --}}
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
                <div style="position:relative; height:280px;">
                    <canvas id="chartPeminjamanRuangan"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Pie: Perbandingan Peminjaman Ruangan vs Perorangan --}}
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:38px;height:38px;background:#fff9db;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:12px;">
                        <i class="bi bi-pie-chart-fill" style="font-size:1.1rem;color:#f59f00;"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold" style="font-size:0.95rem;">Perbandingan Jenis Peminjaman</h6>
                        <small class="text-muted">Ruangan vs Perorangan/Luar</small>
                    </div>
                </div>
                <div style="position:relative; height:220px; display:flex; align-items:center; justify-content:center;">
                    <canvas id="chartPerbandinganPeminjaman"></canvas>
                </div>
                {{-- Legend --}}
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

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Warna palet untuk bar chart ──
    const barColors = [
        '#3b5bdb','#e64980','#f59f00','#37b24d','#7950f2',
        '#1098ad','#f06595','#74c0fc','#a9e34b','#ffa94d'
    ];

    // ── Data dari Laravel (PHP → JS) ──
    const ruanganLabels = @json($peminjamanPerRuangan->pluck('nama'));
    const ruanganTotals = @json($peminjamanPerRuangan->pluck('total'));

    // ── Bar Chart: Peminjaman per Ruangan ──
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
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} transaksi`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { size: 11 } },
                    grid: { color: 'rgba(0,0,0,0.06)' }
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });

    // ── Pie Chart: Perbandingan Ruangan vs Perorangan ──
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
