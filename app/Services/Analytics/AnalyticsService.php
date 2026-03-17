<?php

namespace App\Services\Analytics;

use App\Models\Kehadiran;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;

class AnalyticsService
{
    /**
     * Mendapatkan statistik ringkas untuk dashboard utama.
     */
    public function getQuickStats(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('dashboard_quick_stats', 300, function () {
            return [
                'totalKehadiran' => Kehadiran::count(),
                'totalGuru'      => Guru::count(),
                'totalKelas'     => Kelas::count(),
                'totalSiswa'     => Siswa::count(),
            ];
        });
    }

    /**
     * Mendapatkan statistik detail untuk satu kelas.
     */
    public function getKelasStats(int $kelasId): array
    {
        return \Illuminate\Support\Facades\Cache::remember("kelas_stats_{$kelasId}", 300, function () use ($kelasId) {
            return [
                'Hadir'       => Kehadiran::where('kelas_id', $kelasId)->where('status_kehadiran', 'Hadir')->count(),
                'Tidak Hadir' => Kehadiran::where('kelas_id', $kelasId)->where('status_kehadiran', 'Tidak Hadir')->count(),
                'Mendampingi' => Kehadiran::where('kelas_id', $kelasId)->where('status_kehadiran', 'Mendampingi')->count(),
            ];
        });
    }

    public function getAttendancePercentage(): float
    {
        return \Illuminate\Support\Facades\Cache::remember('attendance_percentage', 300, function () {
            $totalGuru = Guru::count();
            if ($totalGuru === 0) return 0;
            $totalHadir = Kehadiran::where('status_kehadiran', 'Hadir')->count();
            // Estimasi 20 hari kerja x jam mengajar
            return round(($totalHadir / ($totalGuru * 20)) * 100, 1);
        });
    }
}
