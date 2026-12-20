@extends('layouts.app')
@section('title','Manajemen Ruangan - APLIKASI SARPRAS')
@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="page-title">Manajemen Ruangan</div>
        <p class="page-subtitle mb-0">Kelola daftar ruangan kantor Kelurahan Argasunya</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRuanganModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Ruangan
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Ruangan</th>
                        <th>Kode URL</th>
                        <th>Total Peminjaman</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ruangans as $index => $r)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $r->nama }}</td>
                        <td><code>{{ $r->kode }}</code></td>
                        <td>
                            <a href="{{ route('ruangan.show', $r->kode) }}" class="badge bg-primary-subtle text-primary text-decoration-none px-2 py-1">
                                {{ $r->peminjaman_count }} transaksi
                            </a>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editRuanganModal{{ $r->id }}">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </button>
                            <form action="{{ route('ruangan.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus ruangan ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data ruangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($ruangans as $r)
<div class="modal fade" id="editRuanganModal{{ $r->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit Ruangan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('ruangan.update', $r->id) }}">
          @csrf @method('PUT')
          <div class="mb-3">
            <label>Nama Ruangan</label>
            <input type="text" name="nama" value="{{ $r->nama }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Kode Ruangan</label>
            <input type="text" name="kode" value="{{ $r->kode }}" class="form-control" required>
            <small class="text-muted">Huruf kecil tanpa spasi (contoh: ruang-rapat)</small>
          </div>
          <button type="submit" class="btn btn-warning w-100">Update Ruangan</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

<div class="modal fade" id="createRuanganModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Ruangan Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('ruangan.store') }}">
          @csrf
          <div class="mb-3">
            <label>Nama Ruangan</label>
            <input type="text" name="nama" class="form-control" required placeholder="Contoh: Ruang Rapat Utama">
          </div>
          <div class="mb-3">
            <label>Kode Ruangan <span class="text-muted">(opsional, otomatis dari nama)</span></label>
            <input type="text" name="kode" class="form-control" placeholder="Contoh: rapat-utama">
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Ruangan</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
