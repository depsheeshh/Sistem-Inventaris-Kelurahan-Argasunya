<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Barang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #111;
            background: #fff;
        }

        /* ─── KOP SURAT ─── */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .kop-table td {
            padding: 4px;
            vertical-align: middle;
        }
        .kop-logo {
            width: 80px;
            text-align: center;
        }
        .kop-logo-box {
            width: 70px;
            height: 70px;
            text-align: center;
            vertical-align: middle;
            font-size: 8px;
            font-weight: 700;
            color: #555;
            padding-top: 22px;
        }
        .kop-info {
            text-align: center;
            padding: 4px 10px;
        }
        .kop-instansi-atas {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .kop-instansi-nama {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 3px 0;
        }
        .kop-instansi-alamat {
            font-size: 9px;
            color: #444;
            margin-top: 2px;
        }
        .kop-spacer { width: 80px; }

        .border-kop {
            border-bottom: 3px solid #111;
            margin-bottom: 2px;
        }
        .border-kop-thin {
            border-bottom: 1px solid #333;
            margin-bottom: 18px;
        }

        /* ─── JUDUL LAPORAN ─── */
        .judul-wrap {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: underline;
        }
        .subjudul {
            font-size: 10px;
            color: #444;
            margin-top: 3px;
        }

        /* ─── INFO META ─── */
        .meta-table {
            width: auto;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 14px;
        }
        .meta-table td {
            padding: 1px 3px;
            vertical-align: top;
        }
        .meta-key { font-weight: 700; white-space: nowrap; }
        .meta-sep { padding: 1px 6px; }

        /* ─── TABEL DATA ─── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 14px;
        }
        .data-table thead tr {
            background-color: #1a2340;
            color: #fff;
        }
        .data-table thead th {
            padding: 7px 8px;
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            border: 1px solid #1a2340;
        }
        .data-table tbody td {
            padding: 5px 8px;
            border: 1px solid #ccc;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) { background-color: #f8f9fa; }
        .td-center { text-align: center; }
        .empty-row td {
            text-align: center;
            color: #888;
            font-style: italic;
            padding: 18px;
        }

        /* ─── REKAPITULASI ─── */
        .rekap-table {
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 18px;
        }
        .rekap-table td {
            padding: 3px 10px;
            border: 1px solid #ccc;
        }
        .rekap-label {
            font-weight: 700;
            background-color: #f0f0f0;
        }
        .rekap-val {
            text-align: center;
            min-width: 30px;
        }

        /* ─── TANDA TANGAN ─── */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .ttd-table td { padding: 2px; vertical-align: top; }
        .ttd-kiri { width: 60%; }
        .ttd-kanan { width: 40%; text-align: center; }
        .ttd-kota { margin-bottom: 3px; font-size: 10.5px; }
        .ttd-jabatan { font-size: 10.5px; }
        .ttd-space { height: 60px; }
        .ttd-garis {
            border-top: 1px solid #111;
            width: 180px;
            margin: 0 auto;
        }
        .ttd-nama {
            font-weight: 700;
            font-size: 11px;
            text-align: center;
        }
        .ttd-nip {
            font-size: 9.5px;
            text-align: center;
            margin-top: 2px;
        }

        /* ─── FOOTER ─── */
        .footer-cetak {
            border-top: 1px solid #ccc;
            padding-top: 5px;
            margin-top: 20px;
            font-size: 8px;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>

{{-- ===== KOP SURAT ===== --}}
<div class="border-kop">
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                <div class="kop-logo-box">
                    <img src="{{ public_path('img/logo.png') }}" alt="Logo Cirebon" style="width: 70px; height: 70px; object-fit: contain;">
                </div>
            </td>
            <td class="kop-info">
                <div class="kop-instansi-atas">Pemerintah Kota Cirebon</div>
                <div class="kop-instansi-nama">Kelurahan Argasunya</div>
                <div class="kop-instansi-alamat">
                    Jl. Pramuka No. 41, Kel. Argasunya, Kec. Harjamukti, Kota Cirebon, Jawa Barat 45145<br>
                    Telepon: (0231) 123456 &nbsp;|&nbsp; Email: argasunya@cirebonkota.go.id
                </div>
            </td>
            <td class="kop-spacer"></td>
        </tr>
    </table>
</div>
<div class="border-kop-thin"></div>

{{-- ===== JUDUL ===== --}}
<div class="judul-wrap">
    <div class="judul">
        Laporan Peminjaman Barang
        @if(isset($ruangan)) &mdash; {{ $ruangan->nama }} @endif
    </div>
    <div class="subjudul">Sarana dan Prasarana Kelurahan Argasunya</div>
</div>

{{-- ===== NOMOR SURAT ===== --}}
@php
    $nomorUrut  = str_pad($peminjaman->count() > 0 ? 1 : 0, 3, '0', STR_PAD_LEFT);
    $tahunSurat = \Carbon\Carbon::now()->year;
    $nomorSurat = $nomorUrut . '/INV/' . $tahunSurat;
@endphp

{{-- ===== META INFO ===== --}}
@php
    $total    = $peminjaman->count();
    $pending  = $peminjaman->where('status','pending')->count();
    $approved = $peminjaman->where('status','disetujui')->count();
    $returned = $peminjaman->where('status','dikembalikan')->count();
    $rejected = $peminjaman->where('status','ditolak')->count();
@endphp
<table class="meta-table">
    <tr>
        <td class="meta-key">Nomor Surat</td>
        <td class="meta-sep">:</td>
        <td><strong>{{ $nomorSurat }}</strong></td>
    </tr>
    <tr>
        <td class="meta-key">Tanggal Cetak</td>
        <td class="meta-sep">:</td>
        <td>{{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</td>
        <td style="width:40px;"></td>
        <td class="meta-key">Total Transaksi</td>
        <td class="meta-sep">:</td>
        <td>{{ $total }} transaksi</td>
    </tr>
    <tr>
        <td class="meta-key">Dicetak Oleh</td>
        <td class="meta-sep">:</td>
        <td>{{ auth()->user()->nama ?? auth()->user()->username }}</td>
        <td></td>
        @if(isset($ruangan))
        <td class="meta-key">Ruangan</td>
        <td class="meta-sep">:</td>
        <td>{{ $ruangan->nama }}</td>
        @else
        <td colspan="3"></td>
        @endif
    </tr>
</table>

{{-- ===== TABEL DATA ===== --}}
<table class="data-table">
    <thead>
        <tr>
            <th style="width:28px">No</th>
            <th>Nama Barang</th>
            @if(!isset($ruangan))<th>Ruangan</th>@endif
            <th>Petugas</th>
            <th style="width:36px">Jml</th>
            <th style="width:82px">Tgl Pinjam</th>
            <th style="width:82px">Tgl Kembali</th>
            <th style="width:68px">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $index => $p)
        <tr>
            <td class="td-center">{{ $index + 1 }}</td>
            <td>{{ $p->inventaris->nama }}</td>
            @if(!isset($ruangan))<td>{{ $p->ruangan->nama }}</td>@endif
            <td>{{ $p->user->nama ?? $p->user->username }}</td>
            <td class="td-center">{{ $p->jumlah_pinjam }}</td>
            <td class="td-center">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->isoFormat('D MMM YYYY') }}</td>
            <td class="td-center">{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->isoFormat('D MMM YYYY') : '-' }}</td>
            <td class="td-center">{{ ucfirst($p->status) }}</td>
        </tr>
        @empty
        <tr class="empty-row">
            <td colspan="{{ isset($ruangan) ? 7 : 8 }}">Tidak ada data peminjaman.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ===== REKAPITULASI ===== --}}
<table class="rekap-table">
    <tr>
        <td class="rekap-label">Pending</td>
        <td class="rekap-val">{{ $pending }}</td>
        <td class="rekap-label">Disetujui</td>
        <td class="rekap-val">{{ $approved }}</td>
        <td class="rekap-label">Dikembalikan</td>
        <td class="rekap-val">{{ $returned }}</td>
        <td class="rekap-label">Ditolak</td>
        <td class="rekap-val">{{ $rejected }}</td>
        <td class="rekap-label">Total</td>
        <td class="rekap-val"><strong>{{ $total }}</strong></td>
    </tr>
</table>

{{-- ===== TANDA TANGAN ===== --}}
<table class="ttd-table">
    <tr>
        <td class="ttd-kiri">
            <div style="font-size:9px; color:#666;">
                Dokumen ini digenerate secara otomatis oleh Sistem Informasi Sarpras Kelurahan Argasunya.<br>
                Halaman ini bersifat resmi dan dapat dipertanggungjawabkan.
            </div>
        </td>
        <td class="ttd-kanan">
            <div class="ttd-kota">Cirebon, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</div>
            <div class="ttd-jabatan">Kepala Kelurahan Argasunya</div>
            <div class="ttd-space"></div>
            <div class="ttd-garis"></div>
            <div class="ttd-nip">NIP. ........................................</div>
        </td>
    </tr>
</table>

{{-- ===== FOOTER CETAK ===== --}}
<div class="footer-cetak">
    Dicetak pada: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB &nbsp;|&nbsp;
    Sistem Informasi Sarana &amp; Prasarana &mdash; Kelurahan Argasunya, Kota Cirebon
</div>

</body>
</html>
