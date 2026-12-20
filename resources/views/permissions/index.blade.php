@extends('layouts.app')
@section('title','Permissions - APLIKASI SARPRAS')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="page-title">Manajemen Permissions</div>
        <p class="page-subtitle mb-0">Kelola daftar permission sistem</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Permission
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>#</th><th>Nama Permission</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($permissions as $index => $permission)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $permission->name }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editPermissionModal{{ $permission->id }}">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </button>
                            <form action="/permissions/{{ $permission->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus permission ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada data permission.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($permissions as $permission)
<!-- Modal Edit -->
<div class="modal fade" id="editPermissionModal{{ $permission->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit Permission</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/permissions/{{ $permission->id }}">
          @csrf @method('PUT')
          <div class="mb-3">
            <label>Nama Permission</label>
            <input type="text" name="name" value="{{ $permission->name }}" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-warning w-100">Update Permission</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

<!-- Modal Tambah -->
<div class="modal fade" id="createPermissionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Permission Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/permissions">
          @csrf
          <div class="mb-3">
            <label>Nama Permission</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Permission</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
