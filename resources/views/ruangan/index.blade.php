@extends('layouts.app')
@section('title','Data Ruangan - APLIKASI SARPRAS')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="page-title">{{ $ruangan->nama }}</div>
        <p class="page-subtitle mb-0">Data peminjaman barang untuk ruangan ini</p>
    </div>
    <a href="{{ route('ruangan.export.pdf', $ruangan->kode) }}" class="btn btn-outline-danger" target="_blank">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>#</th><th>Barang</th><th>Petugas</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($peminjaman as $index => $p)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $p->inventaris->nama ?? '-' }}</td>
                        <td>{{ $p->user->nama ?? $p->user->username ?? '-' }}</td>
                        <td>{{ $p->jumlah_pinjam }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                        <td>
                            <span class="badge 
                                @if($p->status=='pending') bg-warning text-dark
                                @elseif($p->status=='disetujui') bg-success
                                @elseif($p->status=='ditolak') bg-danger
                                @else bg-secondary @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data peminjaman barang untuk ruangan ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
