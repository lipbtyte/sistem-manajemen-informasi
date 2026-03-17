<?php

use App\Http\Controllers\Siswa\KehadiranSiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('absensi-siswa')->name('siswa.absensi.')->group(function () {
    
    // Akses Lihat (Semua User Terkait)
    Route::get('/', [KehadiranSiswaController::class, 'index'])->name('index');
    
    // Akses Input (Admin & Sekretaris)
    Route::middleware('role:admin,sekretaris_kelas')->group(function () {
        Route::get('/create', [KehadiranSiswaController::class, 'create'])->name('create');
        Route::post('/store', [KehadiranSiswaController::class, 'store'])->name('store');
        Route::put('/{kehadiranSiswa}', [KehadiranSiswaController::class, 'update'])->name('update');
        Route::delete('/{kehadiranSiswa}', [KehadiranSiswaController::class, 'destroy'])->name('destroy');
    });
});
