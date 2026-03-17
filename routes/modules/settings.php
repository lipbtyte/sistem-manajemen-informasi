<?php

/**
 * Routes Modul Pengaturan Sistem
 * Akses: Admin saja
 * Fitur: CRUD Guru, Kelas, Siswa, Jadwal, Users
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Settings\SettingsController;

Route::prefix('settings')->middleware(['auth', 'role:admin', 'audit:Settings'])->group(function () {

    // Halaman utama pengaturan
    Route::get('/', [SettingsController::class, 'index'])->name('admin.settings');

    // ── Manajemen Guru ──
    Route::get('/guru', [SettingsController::class, 'guruIndex'])->name('settings.guru');
    Route::post('/guru', [SettingsController::class, 'guruStore'])->name('settings.guru.store');
    Route::put('/guru/{guru}', [SettingsController::class, 'guruUpdate'])->name('settings.guru.update');
    Route::delete('/guru/{guru}', [SettingsController::class, 'guruDestroy'])->name('settings.guru.destroy');

    // ── Manajemen Kelas ──
    Route::get('/kelas', [SettingsController::class, 'kelasIndex'])->name('settings.kelas');
    Route::post('/kelas', [SettingsController::class, 'kelasStore'])->name('settings.kelas.store');
    Route::put('/kelas/{kelas}', [SettingsController::class, 'kelasUpdate'])->name('settings.kelas.update');
    Route::delete('/kelas/{kelas}', [SettingsController::class, 'kelasDestroy'])->name('settings.kelas.destroy');

    // ── Manajemen Siswa ──
    Route::get('/siswa', [SettingsController::class, 'siswaIndex'])->name('settings.siswa');
    Route::post('/siswa', [SettingsController::class, 'siswaStore'])->name('settings.siswa.store');
    Route::put('/siswa/{siswa}', [SettingsController::class, 'siswaUpdate'])->name('settings.siswa.update');
    Route::delete('/siswa/{siswa}', [SettingsController::class, 'siswaDestroy'])->name('settings.siswa.destroy');

    // ── Jadwal KBM ──
    Route::get('/jadwal', [SettingsController::class, 'jadwalIndex'])->name('settings.jadwal');
    Route::post('/jadwal', [SettingsController::class, 'jadwalStore'])->name('settings.jadwal.store');
    Route::put('/jadwal/{jadwal}', [SettingsController::class, 'jadwalUpdate'])->name('settings.jadwal.update');
    Route::delete('/jadwal/{jadwal}', [SettingsController::class, 'jadwalDestroy'])->name('settings.jadwal.destroy');

    // ── Manajemen User ──
    Route::get('/users', [SettingsController::class, 'usersIndex'])->name('settings.users');
    Route::post('/users', [SettingsController::class, 'usersStore'])->name('settings.users.store');
    Route::put('/users/{user}', [SettingsController::class, 'usersUpdate'])->name('settings.users.update');
    Route::delete('/users/{user}', [SettingsController::class, 'usersDestroy'])->name('settings.users.destroy');
});
