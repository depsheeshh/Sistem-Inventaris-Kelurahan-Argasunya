<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamanPersonController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Root: redirect ke dashboard jika sudah login, ke login jika belum
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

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
    Route::resource('inventaris', InventarisController::class)->only(['index', 'store', 'update', 'destroy']);

    // Export PDF — harus sebelum resource agar tidak tertangkap oleh /{id} show
    Route::get('/peminjaman/export/pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.export.pdf');
    Route::get('/peminjaman-person/export/pdf', [PeminjamanPersonController::class, 'exportPdf'])->name('peminjaman-person.export.pdf');
    Route::get('/ruangan/{kode}/export/pdf', [RuanganController::class, 'exportPdf'])->name('ruangan.export.pdf');

    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'store', 'update']);
    Route::resource('peminjaman-person', PeminjamanPersonController::class)->only(['index', 'store', 'update']);
});

// =====================================================================
// Admin Only: Manajemen User, Role, Permission
// =====================================================================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('roles', RoleController::class)->except(['create', 'show', 'edit']);
    Route::post('/roles/{id}/assign-permissions', [RoleController::class, 'assignPermissions'])->name('roles.assign-permissions');
    Route::resource('permissions', PermissionController::class)->except(['create', 'show', 'edit']);
});

