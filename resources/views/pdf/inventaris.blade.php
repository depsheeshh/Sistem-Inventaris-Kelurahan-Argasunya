<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Inventaris Kelurahan Argasunya</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #111; background: #fff; }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-table td { padding: 4px; vertical-align: middle; }
        .kop-logo { width: 80px; text-align: center; }
        .kop-info { text-align: center; padding: 4px 10px; }
        .kop-instansi-atas { font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .kop-instansi-nama { font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin: 3px 0; }
        .kop-instansi-alamat { font-size: 9px; color: #444; }
        .kop-spacer { width: 80px; }
        .border-kop { border-bottom: 3px solid #111; margin-bottom: 2px; }
        .border-kop-thin { border-bottom: 1px solid #333; margin-bottom: 16px; }
        .judul-wrap { text-align: center; margin-bottom: 14px; }
        .judul { font-size: 13px; font-weight: 700; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.8px; }
        .subjudul { font-size: 10px; color: #444; margin-top: 3px; }
        .meta-table { width: auto; border-collapse: collapse; font-size: 10px; margin-bottom: 14px; }
        .meta-table td { padding: 1px 4px; }
        .meta-key { font-weight: 700; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 10px; margin-bottom: 14px; }
        .data-table thead tr { background: #1a2340; color: #fff; }
        .data-table thead th { padding: 7px 8px; border: 1px solid #1a2340; text-align: center; }
        .data-table tbody td { padding: 5px 8px; border: 1px solid #ccc; vertical-align: middle; }
        .data-table tbody tr:nth-child(even) { background: #f8f9fa; }
        .td-center { text-align: center; }
        .rekap-table { border-collapse: collapse; font-size: 10px; margin-bottom: 18px; }
        .rekap-table td { padding: 4px 10px; border: 1px solid #ccc; }
        .rekap-label { font-weight: 700; background: #f0f0f0; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .ttd-table td { vertical-align: top; }
        .ttd-kiri { width: 60%; }
        .ttd-kanan { width: 40%; text-align: center; }
        .ttd-space { height: 60px; }
        .ttd-garis { border-top: 1px solid #111; width: 180px; margin: 0 auto 3px; }
        .footer-cetak { border-top: 1px solid #ccc; padding-top: 5px; margin-top: 20px; font-size: 8px; color: #888; text-align: center; }
    </style>
</head>
<body>

<div class="border-kop">
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                <img src="{{ public_path('img/logo.png') }}" alt="Logo Cirebon" style="width:70px;height:70px;object-fit:contain;">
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

<div class="judul-wrap">
    <div class="judul">Laporan Data Inventaris Barang</div>
    <div class="subjudul">Sarana dan Prasarana Kelurahan Argasunya</div>
</div>

@php
    $totalJenis = $inventaris->count();
    $totalUnit  = $inventaris->sum('jumlah');
    $baik       = $inventaris->where('kondisi', 'baik')->count();
    $rusak      = $inventaris->where('kondisi', 'rusak')->count();
    $hilang     = $inventaris->where('kondisi', 'hilang')->count();
@endphp

<table class="meta-table">
    <tr>
        <td class="meta-key">Tanggal Cetak</td><td>:</td><td>{{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</td>
        <td style="width:36px;"></td>
        <td class="meta-key">Total Jenis Barang</td><td>:</td><td>{{ $totalJenis }} jenis ({{ $totalUnit }} unit)</td>
    </tr>
    <tr>
        <td class="meta-key">Dicetak Oleh</td><td>:</td><td>{{ auth()->user()->nama ?? auth()->user()->username }}</td>
        <td colspan="4"></td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:28px;">No</th>
            <th style="width:78px;">Kode</th>
            <th>Nama Barang</th>
            <th style="width:100px;">Kategori</th>
            <th style="width:45px;">Stok</th>
            <th style="width:65px;">Kondisi</th>
            <th style="width:65px;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($inventaris as $idx => $item)
        <tr>
            <td class="td-center">{{ $idx + 1 }}</td>
            <td class="td-center">{{ $item->kode_barang ?? '-' }}</td>
            <td>
                <strong>{{ $item->nama }}</strong>
                @if($item->deskripsi)
                    <br><span style="font-size:8.5px;color:#555;">{{ $item->deskripsi }}</span>
                @endif
            </td>
            <td class="td-center">{{ $item->kategori ?? 'Umum' }}</td>
            <td class="td-center">{{ $item->jumlah }}</td>
            <td class="td-center">{{ ucfirst($item->kondisi) }}</td>
            <td class="td-center">{{ ucfirst($item->status) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="td-center" style="padding:16px;color:#888;font-style:italic;">Tidak ada data inventaris.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<table class="rekap-table">
    <tr>
        <td class="rekap-label">Kondisi Baik</td><td>{{ $baik }}</td>
        <td class="rekap-label">Rusak</td><td>{{ $rusak }}</td>
        <td class="rekap-label">Hilang</td><td>{{ $hilang }}</td>
        <td class="rekap-label">Total Unit</td><td><strong>{{ $totalUnit }}</strong></td>
    </tr>
</table>

<table class="ttd-table">
    <tr>
        <td class="ttd-kiri">
            <div style="font-size:9px;color:#666;">
                Dokumen ini digenerate otomatis oleh Sistem Informasi Sarpras Kelurahan Argasunya.
            </div>
        </td>
        <td class="ttd-kanan">
            <div>Cirebon, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</div>
            <div>Kepala Kelurahan Argasunya</div>
            <div class="ttd-space"></div>
            <div class="ttd-garis"></div>
            <div style="font-size:9.5px;">NIP. ........................................</div>
        </td>
    </tr>
</table>

<div class="footer-cetak">
    Dicetak pada: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB &nbsp;|&nbsp;
    Sistem Informasi Sarana &amp; Prasarana &mdash; Kelurahan Argasunya, Kota Cirebon
</div>

</body>
</html>
