<?php

namespace App\Services\Performance;

use App\Models\Guru;
use App\Models\JadwalMengajar;
use App\Models\Kehadiran;
use App\Models\KehadiranSiswa;
use App\Models\PenilaianKinerjaGuru;
use App\Models\RekapKinerjaGuru;
use Illuminate\Support\Facades\DB;

class PerformanceService
{
    /**
     * Sinkronisasi skor kinerja untuk guru berdasarkan data objektif (Absensi Guru & Siswa)
     */
    public function syncSkorObjektif(int $guruId, string $periode): void
    {
        // 1. Ambil Skor Kehadiran dari RekapKinerjaGuru
        $rekap = RekapKinerjaGuru::where('guru_id', $guruId)
            ->where('periode', $periode)
            ->first();
        
        $skorKehadiran = $rekap ? $rekap->persentase_kehadiran : 0;

        // 2. Ambil Skor Siswa (Persentase kehadiran siswa di kelas yang diajar guru ini)
        $skorSiswa = $this->calculateStudentAttendanceScore($guruId, $periode);

        // 3. Update or Create penilaian
        PenilaianKinerjaGuru::updateOrCreate(
            ['guru_id' => $guruId, 'periode' => $periode],
            [
                'skor_kehadiran' => $skorKehadiran,
                'skor_siswa'     => $skorSiswa,
                // skor_observasi dibiarkan tetap (input manual oleh Manajemen)
            ]
        );
    }

    /**
     * Menghitung skor berdasarkan tingkat kehadiran siswa di kelas guru tersebut.
     * Rumus: (Total siswa hadir / Total record absensi siswa) * 100
     */
    private function calculateStudentAttendanceScore(int $guruId, string $periode): float
    {
        // Ambil kelas yang diajar guru ini berdasarkan jadwal mengajar
        $kelasIds = JadwalMengajar::where('guru_id', $guruId)->pluck('kelas_id')->unique();

        if ($kelasIds->isEmpty()) {
            return 0;
        }

        // Parse periode (format: "2026-W08") → rentang tanggal
        try {
            $startDate = \Carbon\Carbon::parse($periode)->startOfWeek()->format('Y-m-d');
            $endDate = \Carbon\Carbon::parse($periode)->endOfWeek()->format('Y-m-d');
        } catch (\Exception $e) {
            return 0;
        }

        // Hitung total data absensi siswa dari kelas-kelas yang diajar guru ini
        $totalRecords = KehadiranSiswa::whereIn('kelas_id', $kelasIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->count();

        if ($totalRecords === 0) {
            return 0;
        }

        // Hitung berapa banyak yang statusnya 'hadir'
        $totalHadir = KehadiranSiswa::whereIn('kelas_id', $kelasIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'hadir')
            ->count();

        return round(($totalHadir / $totalRecords) * 100, 2);
    }

    /**
     * Input skor observasi manual oleh Manajemen Guru / Kepala Sekolah.
     */
    public function updateObservasi(int $guruId, string $periode, float $skor, ?string $catatan = null): void
    {
        PenilaianKinerjaGuru::updateOrCreate(
            ['guru_id' => $guruId, 'periode' => $periode],
            [
                'skor_observasi'    => $skor,
                'catatan_observasi' => $catatan,
                'dinilai_oleh'      => auth()->id()
            ]
        );
    }

    /**
     * Hitung Skor Akhir Kinerja Guru
     * 
     * Rumus:
     * Skor Akhir = (50% Presentase Kehadiran) + (30% Observasi Manajemen) + (20% Penilaian Siswa)
     */
    public function hitungSkorAkhir(int $guruId, string $periode): array
    {
        $penilaian = PenilaianKinerjaGuru::where('guru_id', $guruId)
            ->where('periode', $periode)
            ->first();

        if (!$penilaian) {
            return [
                'skor_kehadiran' => 0,
                'skor_observasi' => 0,
                'skor_siswa' => 0,
                'skor_akhir' => 0,
                'grade' => '-',
            ];
        }

        $skorKehadiran = $penilaian->skor_kehadiran ?? 0;
        $skorObservasi = $penilaian->skor_observasi ?? 0;
        $skorSiswa = $penilaian->skor_siswa ?? 0;

        $skorAkhir = ($skorKehadiran * 0.5) + ($skorObservasi * 0.3) + ($skorSiswa * 0.2);
        $skorAkhir = round($skorAkhir, 2);

        // Tentukan grade
        $grade = match(true) {
            $skorAkhir >= 90 => 'A',
            $skorAkhir >= 80 => 'B',
            $skorAkhir >= 70 => 'C',
            $skorAkhir >= 60 => 'D',
            default => 'E',
        };

        return [
            'skor_kehadiran' => $skorKehadiran,
            'skor_observasi' => $skorObservasi,
            'skor_siswa' => $skorSiswa,
            'skor_akhir' => $skorAkhir,
            'grade' => $grade,
        ];
    }
}
