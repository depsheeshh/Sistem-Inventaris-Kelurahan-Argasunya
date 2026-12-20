@extends('layouts.app')

@section('title','Edit Profil - APLIKASI SARPRAS')

@section('content')
<div class="page-title">Edit Profil</div>
<p class="page-subtitle">Perbarui informasi dan foto profil Anda</p>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-person-gear me-2"></i>Edit Profil
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <!-- Foto Preview (kotak) -->
                    <div class="mb-4 text-center">
                        @if($user->foto)
                            <img src="{{ asset('storage/'.$user->foto) }}"
                                 id="foto-preview"
                                 width="130" height="130"
                                 class="img-sq mb-2"
                                 style="width:130px;height:130px;object-fit:cover;border-radius:12px;border:3px solid #e2e8f0;">
                        @else
                            <div id="foto-placeholder"
                                 style="width:130px;height:130px;border-radius:12px;background:linear-gradient(135deg,#3b5bdb,#4dabf7);display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                                <i class="bi bi-person-fill" style="font-size:3.5rem;color:rgba(255,255,255,0.9);"></i>
                            </div>
                            <img src="" id="foto-preview"
                                 width="130" height="130"
                                 class="img-sq mb-2 d-none"
                                 style="width:130px;height:130px;object-fit:cover;border-radius:12px;border:3px solid #e2e8f0;">
                        @endif
                    </div>

                    <div class="mb-3">
                        <label>Foto Profil</label>
                        <input type="file" name="foto" id="foto-input" class="form-control" accept="image/*"
                               onchange="previewFoto(event)">
                    </div>

                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ $user->nama }}" class="form-control" placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ $user->username }}" class="form-control" required placeholder="Masukkan username">
                    </div>

                    <div class="mb-4">
                        <label>Password Baru <span style="color:#aaa;font-weight:400;text-transform:none;font-size:0.78rem;">(biarkan kosong jika tidak ingin mengubah)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </form>

                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function previewFoto(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('foto-preview');
        const placeholder = document.getElementById('foto-placeholder');
        if (preview) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        }
        if (placeholder) {
            placeholder.classList.add('d-none');
        }
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
