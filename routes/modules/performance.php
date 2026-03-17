<?php

use App\Http\Controllers\Performance\PerformanceController;
use App\Http\Controllers\Performance\PenilaianKinerjaBulananController;
use App\Http\Controllers\Performance\PenilaianMgmpController;
use App\Http\Controllers\Rekap\RekapKehadiranController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════════
// REKAP KEHADIRAN GURU (Per Pekan) — v2.3
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin,manajemen_guru'])->prefix('rekap-kehadiran')->name('rekap-kehadiran.')->group(function () {
    Route::get('/', [RekapKehadiranController::class, 'index'])->name('index');
    Route::post('/sync', [RekapKehadiranController::class, 'sync'])->name('sync');
    Route::put('/{rekapKehadiran}', [RekapKehadiranController::class, 'update'])->name('update');
    Route::delete('/{rekapKehadiran}', [RekapKehadiranController::class, 'destroy'])->name('destroy');
    Route::get('/export', [RekapKehadiranController::class, 'export'])->name('export');
});

// ══════════════════════════════════════════════
// PENILAIAN KINERJA GURU BULANAN — v2.3
// v2.3: guru_penilai dapat input nilai administrasi
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin,manajemen_guru,guru_penilai'])->prefix('penilaian-kinerja')->name('penilaian-kinerja.')->group(function () {
    Route::get('/', [PenilaianKinerjaBulananController::class, 'index'])->name('index');
    Route::post('/sync', [PenilaianKinerjaBulananController::class, 'sync'])->name('sync');
    Route::post('/store', [PenilaianKinerjaBulananController::class, 'store'])->name('store');
    Route::delete('/{penilaianKinerja}', [PenilaianKinerjaBulananController::class, 'destroy'])->name('destroy');
    Route::get('/export', [PenilaianKinerjaBulananController::class, 'export'])->name('export');
});

// ══════════════════════════════════════════════
// PENILAIAN MGMP — v2.3
// v2.3: guru_penilai + sekretaris dapat input
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin,manajemen_guru,sekretaris_kelas,guru_penilai'])->prefix('penilaian-mgmp')->name('penilaian-mgmp.')->group(function () {
    Route::get('/', [PenilaianMgmpController::class, 'index'])->name('index');
    Route::post('/sync', [PenilaianMgmpController::class, 'sync'])->name('sync');
    Route::post('/store', [PenilaianMgmpController::class, 'store'])->name('store');
    Route::delete('/{penilaianMgmp}', [PenilaianMgmpController::class, 'destroy'])->name('destroy');
    Route::get('/export', [PenilaianMgmpController::class, 'export'])->name('export');
});

// ══════════════════════════════════════════════
// LEGACY: Penilaian Kinerja Lama (tetap dipertahankan)
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin,manajemen_guru'])->prefix('performance')->name('performance.')->group(function () {
    Route::get('/', [PerformanceController::class, 'index'])->name('index');
    Route::post('/sync', [PerformanceController::class, 'sync'])->name('sync');
    Route::post('/update-score', [PerformanceController::class, 'updateScore'])->name('update');
});
