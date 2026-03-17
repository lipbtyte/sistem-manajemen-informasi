<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\KelasDashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\User;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Basic access for all logged in users (Dashboard & Input)
// v2.3: tambah guru_penilai
Route::middleware(['auth', 'role:admin,manajemen_guru,sekretaris_kelas,guru_penilai', 'audit:Dashboard'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kelas/{nama_kelas}/dashboard', [KelasDashboardController::class, 'index'])->name('kelas.dashboard');
});

// ══════════════════════════════════════════════
// PROFIL & PASSWORD
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin,manajemen_guru,sekretaris_kelas,guru_penilai'])->group(function () {
    // Ubah Password — semua role
    Route::get('/profil/ubah-password', [ProfileController::class, 'showChangePassword'])->name('profile.password.form');
    Route::put('/profil/ubah-password', [ProfileController::class, 'changePassword'])->name('profile.password.update');

    // Reset Password — admin only (dipanggil dari settings/users)
    Route::put('/profil/reset-password/{user}', [ProfileController::class, 'resetPassword'])->name('profile.password.reset');
});

// ══════════════════════════════════════════════
// HALAMAN INFORMASI (Bantuan & Tentang Aplikasi)
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin,manajemen_guru,sekretaris_kelas,guru_penilai'])->group(function () {
    Route::get('/bantuan', fn() => view('info.bantuan'))->name('bantuan');
    Route::get('/tentang', fn() => view('info.tentang'))->name('tentang');
});

// Modular Routes
require __DIR__.'/modules/piket.php';
require __DIR__.'/modules/siswa.php';
require __DIR__.'/modules/performance.php';
require __DIR__.'/modules/settings.php';

// Restricted access (Reports)
Route::middleware(['auth', 'role:admin,manajemen_guru', 'audit:Laporan'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// Admin only (Audit Logs)
Route::middleware(['auth', 'role:admin', 'audit:Admin'])->group(function () {
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit_logs');
});
