@extends('layouts.app')
@section('title','Riwayat Aktivitas - APLIKASI SARPRAS')
@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="page-title">Riwayat Aktivitas Sistem</div>
        <p class="page-subtitle mb-0">Catatan otomatis perubahan inventaris, peminjaman, dan pengajuan masyarakat</p>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('activity-logs.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label>Cari Aktor / Deskripsi</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama petugas, warga, atau aktivitas...">
            </div>
            <div class="col-md-4">
                <label>Modul</label>
                <select name="modul" class="form-select">
                    <option value="">Semua Modul</option>
                    @foreach($modulList as $m)
                        <option value="{{ $m }}" {{ request('modul') === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
                @if(request()->hasAny(['q', 'modul']))
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktor</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="text-nowrap small text-muted">{{ $log->created_at->isoFormat('D MMM YYYY, HH:mm') }}</td>
                        <td class="fw-semibold">{{ $log->aktor }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $log->modul }}</span></td>
                        <td>
                            <span class="badge
                                @if(in_array($log->aksi, ['tambah', 'disetujui'])) bg-success
                                @elseif(in_array($log->aksi, ['hapus', 'ditolak'])) bg-danger
                                @elseif($log->aksi === 'pengajuan_publik') bg-warning text-dark
                                @else bg-primary @endif">
                                {{ str_replace('_', ' ', ucfirst($log->aksi)) }}
                            </span>
                        </td>
                        <td>{{ $log->deskripsi }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-clock-history fs-3 d-block mb-1"></i>
                            Belum ada riwayat aktivitas tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $logs->links() }}
</div>

@endsection
