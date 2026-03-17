<?php

use App\Http\Controllers\Piket\KehadiranController;
use Illuminate\Support\Facades\Route;

// v2.3: guru_penilai bisa melihat data absensi, tapi TIDAK bisa menghapus
Route::middleware(['auth', 'role:admin,manajemen_guru,sekretaris_kelas,guru_penilai'])->group(function () {
    Route::prefix('kehadiran')->name('kehadiran.')->group(function () {
        Route::get('/', [KehadiranController::class, 'index'])->name('index');
        Route::get('/create', [KehadiranController::class, 'create'])->name('create');
        Route::post('/store', [KehadiranController::class, 'store'])->name('store');
        Route::put('/{kehadiran}', [KehadiranController::class, 'update'])->name('update');
    });
});

// Hanya admin & manajemen yang bisa hapus kehadiran (guru_penilai dilarang)
Route::middleware(['auth', 'role:admin,manajemen_guru,sekretaris_kelas'])->group(function () {
    Route::delete('/kehadiran/{kehadiran}', [KehadiranController::class, 'destroy'])->name('kehadiran.destroy');
});
