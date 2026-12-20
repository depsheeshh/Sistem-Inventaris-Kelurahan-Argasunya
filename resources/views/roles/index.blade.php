@extends('layouts.app')
@section('title','Roles - APLIKASI SARPRAS')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="page-title">Manajemen Roles</div>
        <p class="page-subtitle mb-0">Kelola daftar role sistem & permissions</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Role
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Nama Role</th><th>Permissions</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($roles as $index => $role)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $role->name }}</td>
                    <td>
                        @foreach($role->permissions as $perm)
                            <span class="badge bg-info text-dark">{{ $perm->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role->id }}">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#assignPermModal{{ $role->id }}">
                            <i class="bi bi-key-fill"></i> Permissions
                        </button>
                        <form action="/roles/{{ $role->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus role ini?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i> Hapus</button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Role -->
                <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header bg-warning">
                        <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <form method="POST" action="/roles/{{ $role->id }}">
                          @csrf @method('PUT')
                          <div class="mb-3">
                            <label>Nama Role</label>
                            <input type="text" name="name" value="{{ $role->name }}" class="form-control" required>
                          </div>
                          <button type="submit" class="btn btn-warning w-100">Update Role</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Modal Assign Permissions -->
                <div class="modal fade" id="assignPermModal{{ $role->id }}" tabindex="-1">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header bg-secondary text-white">
                        <h5 class="modal-title"><i class="bi bi-key-fill me-2"></i>Assign Permissions</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <form method="POST" action="/roles/{{ $role->id }}/assign-permissions">
                          @csrf
                          <div class="mb-3">
                            @foreach($permissions as $perm)
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                  {{ $role->permissions->contains('name',$perm->name) ? 'checked' : '' }}>
                                <label class="form-check-label">{{ $perm->name }}</label>
                              </div>
                            @endforeach
                          </div>
                          <button type="submit" class="btn btn-secondary w-100">Update Permissions</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Role -->
<div class="modal fade" id="createRoleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Role Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/roles">
          @csrf
          <div class="mb-3">
            <label>Nama Role</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Role</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
