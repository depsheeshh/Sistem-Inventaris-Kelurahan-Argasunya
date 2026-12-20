<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Inventaris - Kelurahan Argasunya</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6fb; color: #1e293b; }
        .portal-navbar { background: #ffffff; border-bottom: 1px solid #e2e8f0; }
        .hero-section {
            background: linear-gradient(135deg, #1a2340 0%, #3b5bdb 100%);
            color: #fff;
            padding: 56px 0 48px;
        }
        .step-card {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 14px;
            padding: 16px;
            height: 100%;
        }
        .stat-pill {
            background: #fff;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
        }
        .item-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #fff;
        }
        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(59, 91, 219, 0.12);
        }
        .item-thumb {
            height: 185px;
            width: 100%;
            object-fit: cover;
            background: #eef2ff;
        }
        .item-thumb-placeholder {
            height: 185px;
            background: linear-gradient(135deg, #eef2ff, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }
        .btn-primary { background: #3b5bdb; border-color: #3b5bdb; border-radius: 10px; font-weight: 600; }
        .btn-primary:hover { background: #3451c7; border-color: #3451c7; }
        .form-control, .form-select { border-radius: 10px; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg portal-navbar sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="{{ route('portal.index') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" width="34" height="34" style="object-fit:contain;" onerror="this.style.display='none'">
            <div>
                <div style="font-size:0.95rem;line-height:1.1;">SARPRAS ARGASUNYA</div>
                <small class="text-muted fw-normal" style="font-size:0.72rem;">Kelurahan Argasunya, Kota Cirebon</small>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#portalNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="portalNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="#katalog"><i class="bi bi-grid me-1"></i>Katalog Barang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('portal.status') }}"><i class="bi bi-search me-1"></i>Cek Status Peminjaman</a>
                </li>
                <li class="nav-item">
                    <button class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#ajukanModal">
                        <i class="bi bi-send me-1"></i>Ajukan Pinjam
                    </button>
                </li>
                <li class="nav-item">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard Petugas
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login Petugas
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="bi bi-building-check me-1"></i>Layanan Resmi Kelurahan Argasunya
                </span>
                <h1 class="fw-bold mb-3" style="font-size:2.1rem;line-height:1.25;">
                    Portal Inventaris &amp; Peminjaman Barang Kelurahan Argasunya
                </h1>
                <p class="mb-4" style="color:rgba(255,255,255,0.88);font-size:1rem;">
                    Lihat ketersediaan sarana prasarana kelurahan secara transparan dan ajukan peminjaman barang secara online — mudah untuk pegawai kantor maupun warga masyarakat.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-warning fw-semibold px-4 py-2" data-bs-toggle="modal" data-bs-target="#ajukanModal">
                        <i class="bi bi-plus-circle me-2"></i>Ajukan Peminjaman Online
                    </button>
                    <a href="{{ route('portal.status') }}" class="btn btn-outline-light px-4 py-2">
                        <i class="bi bi-clipboard-check me-2"></i>Lacak Status Pengajuan
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-2">
                    <div class="col-12">
                        <div class="step-card d-flex align-items-start gap-3">
                            <div class="badge bg-warning text-dark rounded-circle p-2" style="width:32px;height:32px;">1</div>
                            <div>
                                <div class="fw-semibold">Pilih Barang di Katalog</div>
                                <small style="color:rgba(255,255,255,0.8);">Cek stok barang yang tersedia dan klik tombol Pinjam.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="step-card d-flex align-items-start gap-3">
                            <div class="badge bg-warning text-dark rounded-circle p-2" style="width:32px;height:32px;">2</div>
                            <div>
                                <div class="fw-semibold">Isi Form &amp; Simpan Kode Booking</div>
                                <small style="color:rgba(255,255,255,0.8);">Lengkapi identitas, keperluan, dan jadwal pengembalian.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="step-card d-flex align-items-start gap-3">
                            <div class="badge bg-warning text-dark rounded-circle p-2" style="width:32px;height:32px;">3</div>
                            <div>
                                <div class="fw-semibold">Verifikasi Petugas &amp; Ambil Barang</div>
                                <small style="color:rgba(255,255,255,0.8);">Pantau status dengan Kode Booking &amp; cetak bukti peminjaman.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-4">
    {{-- ALERT BOOKING BERHASIL --}}
    @if(session('booking_success'))
        @php $bk = session('booking_success'); @endphp
        <div class="alert alert-success border-0 shadow-sm p-4 rounded-4 mb-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i>Pengajuan Peminjaman Berhasil Dikirim!</h5>
                    <p class="mb-2">
                        Terima kasih <strong>{{ $bk['nama_peminjam'] }}</strong>. Pengajuan untuk <strong>{{ $bk['barang'] }} ({{ $bk['jumlah'] }} unit)</strong> sedang menunggu persetujuan Petugas Kelurahan.
                    </p>
                    <div class="d-inline-flex align-items-center gap-2 bg-white px-3 py-2 rounded-3 border">
                        <span class="text-muted small">Kode Booking Anda:</span>
                        <strong class="fs-5 text-primary" id="kodeBookingText">{{ $bk['kode_booking'] }}</strong>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="navigator.clipboard.writeText('{{ $bk['kode_booking'] }}'); this.innerHTML='<i class=\'bi bi-check\'></i> Disalin';">
                            <i class="bi bi-clipboard"></i> Salin
                        </button>
                    </div>
                </div>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('portal.status', ['q' => $bk['kode_booking']]) }}" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Cek Status Sekarang
                    </a>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Mohon periksa isian form:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK RINGKAS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-pill d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#eef2ff;color:#3b5bdb;">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ $stats['jenis_tersedia'] }}</div>
                    <div class="text-muted small">Jenis Barang Siap Pinjam</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-pill d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#ebfbee;color:#2b8a3e;">
                    <i class="bi bi-boxes fs-4"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ $stats['total_unit'] }}</div>
                    <div class="text-muted small">Total Unit Tersedia di Gudang</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-pill d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#fff9db;color:#e67700;">
                    <i class="bi bi-building fs-4"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ $stats['total_ruangan'] }}</div>
                    <div class="text-muted small">Ruangan Kantor Terdata</div>
                </div>
            </div>
        </div>
    </div>

    {{-- KATALOG BARANG --}}
    <div id="katalog" class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-0">Katalog Inventaris Kelurahan</h4>
            <small class="text-muted">Daftar barang sarana &amp; prasarana yang dikelola Kelurahan Argasunya</small>
        </div>
    </div>

    {{-- FILTER BAR --}}
    <form method="GET" action="{{ route('portal.index') }}#katalog" class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Barang</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Ketik nama, kode barang, atau deskripsi...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="hanya_tersedia" value="1" id="hanyaTersedia" {{ request('hanya_tersedia') === '1' ? 'checked' : '' }}>
                    <label class="form-check-label small" for="hanyaTersedia">Hanya tersedia</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Cari</button>
                @if(request()->hasAny(['q', 'kategori', 'hanya_tersedia']))
                    <a href="{{ route('portal.index') }}#katalog" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </div>
    </form>

    {{-- GRID KATALOG --}}
    <div class="row g-4">
        @forelse($katalog as $item)
            <div class="col-md-6 col-lg-4">
                <div class="item-card h-100 d-flex flex-column">
                    @if($item->foto)
                        <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->nama }}" class="item-thumb">
                    @else
                        <div class="item-thumb-placeholder">
                            <i class="bi bi-box-seam" style="font-size:3rem;"></i>
                        </div>
                    @endif
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-light text-dark border">{{ $item->kategori ?? 'Umum' }}</span>
                            @if($item->kode_barang)
                                <small class="text-muted fw-semibold">{{ $item->kode_barang }}</small>
                            @endif
                        </div>
                        <h6 class="fw-bold mb-1">{{ $item->nama }}</h6>
                        @if($item->deskripsi)
                            <p class="text-muted small mb-3">{{ Str::limit($item->deskripsi, 85) }}</p>
                        @else
                            <p class="text-muted small mb-3">Inventaris Kelurahan Argasunya (kondisi {{ $item->kondisi }}).</p>
                        @endif

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                @if($item->jumlah > 0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia: {{ $item->jumlah }} unit
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                        <i class="bi bi-x-circle me-1"></i>Stok Habis
                                    </span>
                                @endif
                                <span class="badge bg-secondary-subtle text-secondary">Kondisi: {{ ucfirst($item->kondisi) }}</span>
                            </div>

                            @if($item->jumlah > 0)
                                <button type="button"
                                        class="btn btn-primary w-100 btn-pinjam-barang"
                                        data-id="{{ $item->id }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ajukanModal">
                                    <i class="bi bi-hand-index-thumb me-1"></i>Pinjam Barang Ini
                                </button>
                            @else
                                <button type="button" class="btn btn-outline-secondary w-100" disabled>Sedang Tidak Tersedia</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 mb-2"></i>
                    <h6>Barang tidak ditemukan</h6>
                    <p class="small mb-0">Coba ubah kata kunci pencarian atau filter kategori.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $katalog->links() }}
    </div>
</div>

{{-- MODAL AJUKAN PEMINJAMAN --}}
<div class="modal fade" id="ajukanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-send-check me-2"></i>Form Pengajuan Peminjaman Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                @if($barangTersediaList->isEmpty())
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>Saat ini belum ada barang dengan stok tersedia untuk dipinjam.
                    </div>
                @else
                <form method="POST" action="{{ route('portal.request') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap Peminjam <span class="text-danger">*</span></label>
                            <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam') }}" class="form-control" required placeholder="Contoh: Budi Santoso">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori Peminjam <span class="text-danger">*</span></label>
                            <select name="kategori_peminjam" class="form-select" required>
                                <option value="masyarakat" {{ old('kategori_peminjam') === 'masyarakat' ? 'selected' : '' }}>Masyarakat / Warga Luar Kantor</option>
                                <option value="internal" {{ old('kategori_peminjam') === 'internal' ? 'selected' : '' }}>Pegawai / Internal Kantor Kelurahan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="kontak" value="{{ old('kontak') }}" class="form-control" required placeholder="Contoh: 081234567890">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat / RT-RW / Instansi <span class="text-danger">*</span></label>
                            <input type="text" name="alamat" value="{{ old('alamat') }}" class="form-control" required placeholder="Contoh: RT 02 / RW 05 Kel. Argasunya">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Barang yang Dipinjam <span class="text-danger">*</span></label>
                            <select name="inventaris_id" id="portalBarangSelect" class="form-select" required>
                                @foreach($barangTersediaList as $b)
                                    <option value="{{ $b->id }}" data-stok="{{ $b->jumlah }}" {{ old('inventaris_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->kode_barang ? '['.$b->kode_barang.'] ' : '' }}{{ $b->nama }} — Stok: {{ $b->jumlah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jumlah <span class="text-muted" id="portalStokHint"></span></label>
                            <input type="number" name="jumlah_pinjam" id="portalJumlahInput" value="{{ old('jumlah_pinjam', 1) }}" min="1" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Rencana Tanggal Kembali <span class="text-danger">*</span></label>
                            <input type="date" name="rencana_kembali" value="{{ old('rencana_kembali', date('Y-m-d', strtotime('+2 days'))) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Keperluan Peminjaman <span class="text-danger">*</span></label>
                            <input type="text" name="keperluan" value="{{ old('keperluan') }}" class="form-control" required placeholder="Contoh: Kegiatan Rapat Karang Taruna / Kerja Bakti RW 03">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Foto Diri / Identitas (Opsional)</label>
                            <input type="file" name="foto_peminjam" class="form-control" accept="image/*">
                            <small class="text-muted">JPG/PNG/WebP maksimal 2MB untuk memudahkan verifikasi petugas.</small>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                        <i class="bi bi-send-fill me-2"></i>Kirim Pengajuan Peminjaman
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<footer class="bg-white border-top py-4 mt-5 text-center text-muted small">
    <div class="container">
        <strong>Pemerintah Kota Cirebon — Kelurahan Argasunya</strong><br>
        Jl. Pramuka No. 41, Kel. Argasunya, Kec. Harjamukti, Kota Cirebon, Jawa Barat 45145
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('portalBarangSelect');
    const input  = document.getElementById('portalJumlahInput');
    const hint   = document.getElementById('portalStokHint');

    function syncMax() {
        if (!select || !input) return;
        const stok = parseInt(select.options[select.selectedIndex]?.dataset.stok || '1', 10);
        input.max = stok;
        if (parseInt(input.value, 10) > stok) input.value = stok;
        if (hint) hint.textContent = `(maks. ${stok})`;
    }

    if (select) {
        select.addEventListener('change', syncMax);
        syncMax();
    }

    document.querySelectorAll('.btn-pinjam-barang').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!select) return;
            select.value = this.dataset.id;
            syncMax();
        });
    });
});
</script>
</body>
</html>
