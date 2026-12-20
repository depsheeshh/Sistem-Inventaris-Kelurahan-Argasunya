@extends('layouts.auth')

@section('title', 'Login') {{-- Supaya title di layout.app dinamis --}}

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h4 class="mb-4 text-center">Selamat Datang di Aplikasi Inventaris Kelurahan Argasunya</h4>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">User Login</div>
            <div class="card-body">
                <!-- Alert Error Login -->
                @if($errors->has('login'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ $errors->first('login') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Form Login -->
                <form method="POST" action="{{ url('/login') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('portal.index') }}" class="text-decoration-none small text-muted">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Portal Publik Warga
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
