<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamanPersonController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =====================================================================
// Portal Publik (Masyarakat & Umum — Tanpa Login)
// =====================================================================
Route::get('/', [PublicPortalController::class, 'index'])->name('portal.index');
Route::post('/ajukan-peminjaman', [PublicPortalController::class, 'storeRequest'])
    ->middleware('throttle:public-booking')
    ->name('portal.request');
Route::get('/cek-status', [PublicPortalController::class, 'cekStatus'])->name('portal.status');
Route::get('/bukti-peminjaman/{kode_booking}', [PublicPortalController::class, 'cetakBukti'])->name('portal.bukti');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =====================================================================
// Semua role yang sudah login (Admin, Petugas, Lurah)
// =====================================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Export PDF (harus sebelum resource agar tidak tertangkap oleh parameter)
    Route::get('/inventaris/export/pdf', [InventarisController::class, 'exportPdf'])->name('inventaris.export.pdf');
    Route::get('/peminjaman/export/pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.export.pdf');
    Route::get('/peminjaman-person/export/pdf', [PeminjamanPersonController::class, 'exportPdf'])->name('peminjaman-person.export.pdf');
    Route::get('/peminjaman-person/{id}/bukti', [PeminjamanPersonController::class, 'cetakBukti'])->name('peminjaman-person.bukti');
    Route::get('/ruangan/{kode}/export/pdf', [RuanganController::class, 'exportPdf'])->name('ruangan.export.pdf');

    Route::get('/ruangan/{kode}', [RuanganController::class, 'index'])->name('ruangan.show');

    // Inventaris & Peminjaman (Lurah view-only via controller)
    Route::resource('inventaris', InventarisController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'store', 'update']);
    Route::resource('peminjaman-person', PeminjamanPersonController::class)->only(['index', 'store', 'update']);
});

// =====================================================================
// Admin & Lurah: Riwayat Aktivitas (Audit Log)
// =====================================================================
Route::middleware(['auth', 'role:Admin|Lurah'])->group(function () {
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// =====================================================================
// Admin Only: Manajemen Ruangan, User, Role, Permission
// =====================================================================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/manajemen-ruangan', [RuanganController::class, 'manage'])->name('ruangan.manage');
    Route::post('/manajemen-ruangan', [RuanganController::class, 'store'])->name('ruangan.store');
    Route::put('/manajemen-ruangan/{id}', [RuanganController::class, 'update'])->name('ruangan.update');
    Route::delete('/manajemen-ruangan/{id}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');

    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('roles', RoleController::class)->except(['create', 'show', 'edit']);
    Route::post('/roles/{id}/assign-permissions', [RoleController::class, 'assignPermissions'])->name('roles.assign-permissions');
    Route::resource('permissions', PermissionController::class)->except(['create', 'show', 'edit']);
});
