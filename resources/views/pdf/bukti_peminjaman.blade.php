<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Bukti Peminjaman - {{ $peminjaman->kode_booking }}</title>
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
        .border-kop-thin { border-bottom: 1px solid #333; margin-bottom: 18px; }
        .judul-wrap { text-align: center; margin-bottom: 16px; }
        .judul { font-size: 13px; font-weight: 700; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.8px; }
        .subjudul { font-size: 10px; color: #444; margin-top: 3px; }
        .detail-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .detail-table td { padding: 6px 8px; border: 1px solid #ccc; }
        .detail-key { width: 32%; background: #f4f6fa; font-weight: 700; }
        .note-box { border: 1px solid #d0d7de; background: #f8f9fa; padding: 10px 12px; font-size: 10px; margin-bottom: 22px; line-height: 1.5; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px 12px; }
        .ttd-space { height: 62px; }
        .ttd-garis { border-top: 1px solid #111; width: 170px; margin: 0 auto 3px; }
        .footer-cetak { border-top: 1px solid #ccc; padding-top: 5px; margin-top: 28px; font-size: 8px; color: #777; text-align: center; }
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
    <div class="judul">Surat Bukti Peminjaman Barang Inventaris</div>
    <div class="subjudul">Kode Booking: <strong>{{ $peminjaman->kode_booking ?? '#'.$peminjaman->id }}</strong></div>
</div>

<table class="detail-table">
    <tr>
        <td class="detail-key">Nama Peminjam</td>
        <td>{{ $peminjaman->nama_peminjam }}</td>
    </tr>
    <tr>
        <td class="detail-key">Kategori Peminjam</td>
        <td>{{ $peminjaman->kategori_peminjam === 'internal' ? 'Pegawai / Internal Kantor' : 'Masyarakat / Luar Kantor' }}</td>
    </tr>
    <tr>
        <td class="detail-key">Kontak / No. HP</td>
        <td>{{ $peminjaman->kontak ?? '-' }}</td>
    </tr>
    <tr>
        <td class="detail-key">Alamat / Instansi</td>
        <td>{{ $peminjaman->alamat ?? '-' }}</td>
    </tr>
    <tr>
        <td class="detail-key">Nama Barang</td>
        <td>
            {{ $peminjaman->inventaris->kode_barang ? '['.$peminjaman->inventaris->kode_barang.'] ' : '' }}
            <strong>{{ $peminjaman->inventaris->nama ?? '-' }}</strong>
        </td>
    </tr>
    <tr>
        <td class="detail-key">Jumlah Dipinjam</td>
        <td>{{ $peminjaman->jumlah_pinjam }} unit</td>
    </tr>
    <tr>
        <td class="detail-key">Keperluan</td>
        <td>{{ $peminjaman->keperluan ?? '-' }}</td>
    </tr>
    <tr>
        <td class="detail-key">Tanggal Pinjam</td>
        <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->isoFormat('D MMMM YYYY') }}</td>
    </tr>
    <tr>
        <td class="detail-key">Rencana Tanggal Kembali</td>
        <td>{{ $peminjaman->rencana_kembali ? \Carbon\Carbon::parse($peminjaman->rencana_kembali)->isoFormat('D MMMM YYYY') : '-' }}</td>
    </tr>
    <tr>
        <td class="detail-key">Tanggal Dikembalikan</td>
        <td>{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->isoFormat('D MMMM YYYY') : 'Belum dikembalikan' }}</td>
    </tr>
    <tr>
        <td class="detail-key">Status Transaksi</td>
        <td><strong>{{ strtoupper($peminjaman->status) }}</strong></td>
    </tr>
    @if($peminjaman->catatan)
    <tr>
        <td class="detail-key">Catatan Petugas</td>
        <td>{{ $peminjaman->catatan }}</td>
    </tr>
    @endif
</table>

<div class="note-box">
    <strong>Ketentuan Peminjaman:</strong><br>
    1. Peminjam bertanggung jawab menjaga barang inventaris Kelurahan Argasunya agar tetap dalam kondisi baik.<br>
    2. Barang wajib dikembalikan sesuai jadwal rencana pengembalian yang tertera pada dokumen ini.<br>
    3. Tunjukkan surat bukti ini kepada Petugas Inventaris saat pengambilan maupun pengembalian barang.
</div>

<table class="ttd-table">
    <tr>
        <td>
            <div>&nbsp;</div>
            <div>Peminjam,</div>
            <div class="ttd-space"></div>
            <div class="ttd-garis"></div>
            <div><strong>{{ $peminjaman->nama_peminjam }}</strong></div>
        </td>
        <td>
            <div>Cirebon, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</div>
            <div>Petugas Inventaris Kelurahan Argasunya,</div>
            <div class="ttd-space"></div>
            <div class="ttd-garis"></div>
            <div><strong>{{ auth()->check() ? (auth()->user()->nama ?? auth()->user()->username) : 'Petugas Inventaris' }}</strong></div>
        </td>
    </tr>
</table>

<div class="footer-cetak">
    Dicetak pada: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB &nbsp;|&nbsp;
    Sistem Informasi Sarana &amp; Prasarana &mdash; Kelurahan Argasunya, Kota Cirebon
</div>

</body>
</html>
