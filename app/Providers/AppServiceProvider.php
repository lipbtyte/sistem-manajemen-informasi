<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);

        // Audit Log Observers
        \App\Models\Guru::observe(\App\Observers\AuditObserver::class);
        \App\Models\Siswa::observe(\App\Observers\AuditObserver::class);
        \App\Models\Kehadiran::observe(\App\Observers\AuditObserver::class);
        \App\Models\KehadiranSiswa::observe(\App\Observers\AuditObserver::class);
    }
}
