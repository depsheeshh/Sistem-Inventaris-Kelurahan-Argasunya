@extends('layouts.app')

@section('title', 'Manajemen User - APLIKASI SARPRAS')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-1">
    <div>
        <div class="page-title">Manajemen User</div>
        <p class="page-subtitle mb-0">Kelola data pengguna dan hak akses sistem</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
        <i class="bi bi-person-plus-fill me-2"></i>Tambah User
    </button>
</div>

<div class="mt-4">
    <!-- Tabel User -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="padding-left:20px;">#</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            <td style="padding-left:20px;color:#94a3b8;font-size:0.78rem;">{{ $index + 1 }}</td>
                            <td>
                                <span style="font-weight:500;">{{ $user->username }}</span>
                                @if($user->nama)
                                <br><small class="text-muted">{{ $user->nama }}</small>
                                @endif
                            </td>
                            <td>
                                @foreach($user->roles as $role)
                                    <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:600;
                                        background:{{ $role->name == 'Admin' ? '#eef2ff' : ($role->name == 'Lurah' ? '#fff0f6' : '#ebfbee') }};
                                        color:{{ $role->name == 'Admin' ? '#3b5bdb' : ($role->name == 'Lurah' ? '#e64980' : '#37b24d') }};">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                @if($user->foto)
                                    <img src="{{ asset('storage/'.$user->foto) }}" width="44" height="44"
                                         style="object-fit:cover;border-radius:8px;border:2px solid #e2e8f0;">
                                @else
                                    <div style="width:44px;height:44px;border-radius:8px;background:linear-gradient(135deg,#3b5bdb,#4dabf7);display:flex;align-items:center;justify-content:center;">
                                        <i class="bi bi-person-fill" style="color:white;font-size:1.2rem;"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </button>
                                @if(auth()->id() !== $user->id)
                                <form action="/users/{{ $user->id }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data user.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modals Edit User -->
@foreach($users as $user)
<div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form method="POST" action="/users/{{ $user->id }}" enctype="multipart/form-data">
          @csrf @method('PUT')
          <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="{{ $user->nama }}" class="form-control" required placeholder="Masukkan nama lengkap">
          </div>
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="{{ $user->username }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password <span style="color:#aaa;font-weight:400;text-transform:none;font-size:0.75rem;">(opsional)</span></label>
            <input type="password" name="password" class="form-control">
          </div>
          <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
              @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-4">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
            @if($user->foto)
              <img src="{{ asset('storage/'.$user->foto) }}" width="70" height="70"
                   class="mt-2" style="object-fit:cover;border-radius:8px;border:2px solid #e2e8f0;">
            @endif
          </div>
          <button type="submit" class="btn btn-warning w-100">
            <i class="bi bi-save me-2"></i>Update User
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

<!-- Modal Tambah User -->
<div class="modal fade" id="createUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i>Tambah User Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form method="POST" action="/users" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
          </div>
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
          </div>
          <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
              @foreach($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-4">
            <label>Foto <span style="color:#aaa;font-weight:400;text-transform:none;font-size:0.75rem;">(opsional)</span></label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-person-plus-fill me-2"></i>Simpan User
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
