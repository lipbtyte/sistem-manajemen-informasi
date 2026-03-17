<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Analytics\AnalyticsService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function index()
    {
        $user = Auth::user();
        $stats = $this->analyticsService->getQuickStats();
        
        $data = [
            'totalKehadiran' => $stats['totalKehadiran'],
            'totalGuru'      => $stats['totalGuru'],
            'totalKelas'     => $stats['totalKelas'],
            'totalSiswa'     => $stats['totalSiswa'],
            'user'           => $user,
        ];

        // Data Tambahan untuk Admin & Manajemen Guru
        if (in_array($user->role, ['admin', 'manajemen_guru'])) {
            $data['persentaseHadir'] = $this->analyticsService->getAttendancePercentage();
            $data['rekapKbm'] = \App\Models\Kehadiran::whereDate('tanggal', now())->count();
        }

        // Data Tambahan untuk Sekretaris Kelas
        if ($user->role === 'sekretaris_kelas') {
            $data['kelas'] = $user->kelas;
            if ($user->kelas) {
                $data['historyHarian'] = \App\Models\Kehadiran::where('kelas_id', $user->kelas->id)
                    ->whereDate('tanggal', now())
                    ->latest()
                    ->get();
                
                $data['statsKelas'] = $this->analyticsService->getKelasStats($user->kelas->id);
                
                // Tambahan: Stats Absensi Siswa Hari Ini
                $data['statsSiswa'] = \App\Models\KehadiranSiswa::where('kelas_id', $user->kelas->id)
                    ->whereDate('tanggal', now())
                    ->select('status', \DB::raw('count(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status')
                    ->toArray();
            }
        }

        return view('dashboard', $data);
    }
}
