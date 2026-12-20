<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanPersonController;

// Root: redirect ke dashboard jika sudah login, ke login jika belum
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================================================================
// Semua role yang sudah login:
// Dashboard, Profile, Ruangan, Inventaris, Peminjaman
//
// Catatan: Proteksi write (store/update/destroy) ditangani di
// controller via authorizeWrite() — Lurah akan dapat 403 jika mencoba.
// =====================================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/ruangan/{kode}', [RuanganController::class, 'index'])->name('ruangan.show');

    // Inventaris & Peminjaman: semua role bisa akses (Lurah view only via controller)
    Route::resource('inventaris', InventarisController::class);

    // Export PDF — harus sebelum resource agar tidak tertangkap oleh /{id} show
    Route::get('/peminjaman/export/pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.export.pdf');
    Route::get('/peminjaman-person/export/pdf', [PeminjamanPersonController::class, 'exportPdf'])->name('peminjaman-person.export.pdf');
    Route::get('/ruangan/{kode}/export/pdf', [RuanganController::class, 'exportPdf'])->name('ruangan.export.pdf');

    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('peminjaman-person', PeminjamanPersonController::class);
});

// =====================================================================
// Admin Only: Manajemen User, Role, Permission
// =====================================================================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
});

