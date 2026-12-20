<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Peminjaman - Kelurahan Argasunya</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6fb; color: #1e293b; min-height: 100vh; display: flex; flex-direction: column; }
        .btn-primary { background: #3b5bdb; border-color: #3b5bdb; border-radius: 10px; font-weight: 600; }
        .form-control { border-radius: 10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="{{ route('portal.index') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" width="32" height="32" style="object-fit:contain;" onerror="this.style.display='none'">
            <span>SARPRAS ARGASUNYA</span>
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('portal.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login Petugas</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container my-5 flex-grow-1" style="max-width:820px;">
    <div class="text-center mb-4">
        <h3 class="fw-bold mb-1">Cek Status Pengajuan Peminjaman</h3>
        <p class="text-muted">Masukkan <strong>Kode Booking</strong> (contoh: <code>PJM-20261220-001</code>) atau <strong>Nomor HP</strong> yang Anda gunakan saat mendaftar.</p>
    </div>

    <form method="GET" action="{{ route('portal.status') }}" class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="input-group input-group-lg">
            <input type="text" name="q" value="{{ $keyword }}" class="form-control" placeholder="Masukkan Kode Booking atau No. HP..." required autofocus>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-search me-1"></i>Lacak
            </button>
        </div>
    </form>

    @if($keyword !== '')
        @forelse($results as $item)
            <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3">
                    <div>
                        <span class="badge bg-primary-subtle text-primary me-2">{{ $item->kode_booking ?? '#'.$item->id }}</span>
                        <strong>{{ $item->inventaris->nama ?? '-' }}</strong> ({{ $item->jumlah_pinjam }} unit)
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
                        @if($item->isTerlambat())
                            <span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>Terlambat {{ $item->hariTerlambat() }} hari</span>
                        @endif
                        <span class="badge
                            @if($item->status === 'pending') bg-warning text-dark
                            @elseif($item->status === 'disetujui') bg-success
                            @elseif($item->status === 'ditolak') bg-danger
                            @else bg-secondary @endif px-3 py-2">
                            @if($item->status === 'pending') Menunggu Persetujuan
                            @elseif($item->status === 'disetujui') Disetujui (Sedang Dipinjam)
                            @elseif($item->status === 'ditolak') Ditolak
                            @else Sudah Dikembalikan @endif
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 small">
                        <div class="col-md-6"><strong>Nama Peminjam:</strong> {{ $item->nama_peminjam }}</div>
                        <div class="col-md-6"><strong>Kategori:</strong> {{ $item->kategori_peminjam === 'internal' ? 'Pegawai Kantor' : 'Masyarakat Umum' }}</div>
                        <div class="col-md-6"><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->isoFormat('D MMMM YYYY') }}</div>
                        <div class="col-md-6"><strong>Rencana Kembali:</strong> {{ $item->rencana_kembali ? \Carbon\Carbon::parse($item->rencana_kembali)->isoFormat('D MMMM YYYY') : '-' }}</div>
                        @if($item->tanggal_kembali)
                            <div class="col-md-6"><strong>Tanggal Dikembalikan:</strong> {{ \Carbon\Carbon::parse($item->tanggal_kembali)->isoFormat('D MMMM YYYY') }}</div>
                        @endif
                        @if($item->keperluan)
                            <div class="col-12"><strong>Keperluan:</strong> {{ $item->keperluan }}</div>
                        @endif
                        @if($item->catatan)
                            <div class="col-12 mt-2">
                                <div class="alert alert-light border mb-0 py-2">
                                    <strong>Catatan Petugas:</strong> {{ $item->catatan }}
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($item->kode_booking && in_array($item->status, ['disetujui', 'dikembalikan']))
                        <div class="mt-3 pt-3 border-top d-flex justify-content-end">
                            <a href="{{ route('portal.bukti', $item->kode_booking) }}" class="btn btn-outline-danger btn-sm" target="_blank">
                                <i class="bi bi-file-earmark-pdf me-1"></i>Unduh Surat Bukti Peminjaman (PDF)
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
                <i class="bi bi-search fs-1 mb-2"></i>
                <h6>Data pengajuan tidak ditemukan</h6>
                <p class="small mb-0">Pastikan Kode Booking atau Nomor HP yang Anda masukkan sudah benar.</p>
            </div>
        @endforelse
    @endif
</main>

<footer class="bg-white border-top py-3 text-center text-muted small">
    Sistem Inventaris Kelurahan Argasunya &mdash; Kota Cirebon
</footer>

</body>
</html>
