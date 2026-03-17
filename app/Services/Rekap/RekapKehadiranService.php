<?php

namespace App\Services\Rekap;

use App\Models\Guru;
use App\Models\Kehadiran;
use App\Models\JadwalMengajar;
use App\Models\RekapKehadiranGuru;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RekapKehadiranService
{
    /**
     * Tanggal awal referensi pekan (Senin, 12 Januari 2026).
     * Pekan dimulai setiap hari Senin.
     */
    private const REFERENCE_DATE = '2026-01-12';

    /**
     * Hitung nomor minggu dari tanggal referensi.
     */
    public function hitungMingguKe(Carbon $tanggal): int
    {
        $reference = Carbon::parse(self::REFERENCE_DATE)->startOfDay();
        $start = $tanggal->copy()->startOfWeek(Carbon::MONDAY);

        if ($start->lt($reference)) {
            return 1;
        }

        return (int) $reference->diffInWeeks($start) + 1;
    }

    /**
     * Ambil tanggal Senin & Jumat untuk pekan tertentu.
     * v2.3: Diubah dari Sabtu ke Jumat (Senin-Jumat).
     */
    public function getTanggalPekan(int $mingguKe, int $tahun = null): array
    {
        $reference = Carbon::parse(self::REFERENCE_DATE);

        if ($tahun && $tahun > $reference->year) {
            $reference = Carbon::create($tahun, 1, 12)->startOfWeek(Carbon::MONDAY);
        }

        $senin = $reference->copy()->addWeeks($mingguKe - 1);
        $jumat = $senin->copy()->addDays(4); // Senin + 4 = Jumat (v2.3: Senin-Jumat)

        return [
            'senin' => $senin,
            'jumat' => $jumat,
        ];
    }

    /**
     * Dapatkan daftar semua minggu yang tersedia (berdasarkan data kehadiran).
     */
    public function getDaftarMinggu(int $tahun = null): array
    {
        $tahun = $tahun ?? now()->year;
        $mingguList = [];

        // Ambil rentang tanggal kehadiran
        $firstDate = Kehadiran::min('tanggal');
        $lastDate = Kehadiran::max('tanggal');

        if (!$firstDate || !$lastDate) {
            // Default: 4 minggu terakhir
            for ($i = 4; $i >= 1; $i--) {
                $mingguKe = $this->hitungMingguKe(now()->subWeeks($i - 1));
                $pekan = $this->getTanggalPekan($mingguKe);
                $mingguList[] = [
                    'minggu_ke' => $mingguKe,
                    'label'     => "Pekan {$mingguKe} ({$pekan['senin']->format('d M')} - {$pekan['jumat']->format('d M')})",
                    'senin'     => $pekan['senin']->format('Y-m-d'),
                    'jumat'     => $pekan['jumat']->format('Y-m-d'),
                ];
            }
            return $mingguList;
        }

        $current = Carbon::parse($firstDate)->startOfWeek(Carbon::MONDAY);
        $end = Carbon::parse($lastDate)->startOfWeek(Carbon::MONDAY);

        while ($current->lte($end)) {
            $mingguKe = $this->hitungMingguKe($current);
            $jumat = $current->copy()->addDays(4);

            $mingguList[] = [
                'minggu_ke' => $mingguKe,
                'label'     => "Pekan {$mingguKe} ({$current->format('d M')} - {$jumat->format('d M')})",
                'senin'     => $current->format('Y-m-d'),
                'jumat'     => $jumat->format('Y-m-d'),
            ];

            $current->addWeek();
        }

        return array_reverse($mingguList);
    }

    /**
     * Hitung rekap kehadiran guru untuk 1 pekan tertentu.
     *
     * v2.3 PERUBAHAN KRITIKAL:
     * Total Jam Hadir = SUM(lama_jam) bukan lagi COUNT(*)
     * Persentase = (total_jam_hadir / total_jam_wajib_dari_jadwal) × 100
     */
    public function hitungRekapPekan(int $guruId, int $mingguKe, int $tahun = null): RekapKehadiranGuru
    {
        $tahun = $tahun ?? now()->year;
        $pekan = $this->getTanggalPekan($mingguKe);
        $senin = $pekan['senin'];
        $jumat = $pekan['jumat'];

        // Total jam WAJIB dari Jadwal Mengajar (per minggu)
        $totalJamWajib = JadwalMengajar::where('guru_id', $guruId)
            ->sum('total_jam_mengajar');

        // v2.3: Total jam HADIR = SUM(lama_jam) untuk status Hadir/Mendampingi
        $totalJamHadir = (int) Kehadiran::where('guru_id', $guruId)
            ->whereBetween('tanggal', [$senin->format('Y-m-d'), $jumat->format('Y-m-d')])
            ->whereIn('status_kehadiran', ['Hadir', 'Mendampingi'])
            ->sum('lama_jam');

        // Hitung persentase
        $persentase = $totalJamWajib > 0
            ? min(100, round(($totalJamHadir / $totalJamWajib) * 100, 2))
            : 0;

        // Update or Create
        return RekapKehadiranGuru::updateOrCreate(
            ['guru_id' => $guruId, 'tahun' => $tahun, 'minggu_ke' => $mingguKe],
            [
                'tanggal_mulai'        => $senin->format('Y-m-d'),
                'tanggal_selesai'      => $jumat->format('Y-m-d'),
                'total_jam_wajib'      => $totalJamWajib,
                'total_jam_hadir'      => $totalJamHadir,
                'persentase_kehadiran' => $persentase,
            ]
        );
    }

    /**
     * Sinkronisasi rekap untuk semua guru aktif pada minggu tertentu.
     */
    public function syncSemuaGuru(int $mingguKe, int $tahun = null): int
    {
        $tahun = $tahun ?? now()->year;
        $guruIds = Guru::aktif()->pluck('id');
        $count = 0;

        foreach ($guruIds as $guruId) {
            $this->hitungRekapPekan($guruId, $mingguKe, $tahun);
            $count++;
        }

        // Invalidate cache
        Cache::forget("rekap_pekan_{$tahun}_{$mingguKe}");

        return $count;
    }

    /**
     * Ambil data rekap per pekan dengan filter + eager loading.
     * v2.3: Tambah filter tanggal mulai-akhir.
     */
    public function getRekapFiltered(array $filters = [])
    {
        $query = RekapKehadiranGuru::with(['guru', 'guru.mgmp'])
            ->orderByDesc('tahun')
            ->orderByDesc('minggu_ke');

        // Filter Minggu
        if (!empty($filters['minggu_ke'])) {
            $query->where('minggu_ke', $filters['minggu_ke']);
        }

        // Filter Tahun
        if (!empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }

        // Filter Guru
        if (!empty($filters['guru_id'])) {
            $query->where('guru_id', $filters['guru_id']);
        }

        // Filter Mata Pelajaran (via relasi guru)
        if (!empty($filters['mata_pelajaran'])) {
            $query->whereHas('guru', function ($q) use ($filters) {
                $q->where('mata_pelajaran', $filters['mata_pelajaran']);
            });
        }

        // Filter Kelas (via jadwal mengajar)
        if (!empty($filters['kelas_id'])) {
            $query->whereHas('guru.jadwalMengajar', function ($q) use ($filters) {
                $q->where('kelas_id', $filters['kelas_id']);
            });
        }

        // v2.3: Filter Tanggal (rentang)
        if (!empty($filters['tanggal_mulai'])) {
            $query->where('tanggal_mulai', '>=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $query->where('tanggal_selesai', '<=', $filters['tanggal_selesai']);
        }

        return $query->paginate(20)->withQueryString();
    }

    /**
     * Hitung rata-rata kehadiran 4 pekan (1 bulan) untuk guru tertentu.
     */
    public function rataRataKehadiranBulanan(int $guruId, int $bulan, int $tahun): float
    {
        // Cari pekan-pekan yang masuk dalam bulan ini
        $startOfMonth = Carbon::create($tahun, $bulan, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $rekap = RekapKehadiranGuru::where('guru_id', $guruId)
            ->where('tanggal_mulai', '>=', $startOfMonth->format('Y-m-d'))
            ->where('tanggal_selesai', '<=', $endOfMonth->format('Y-m-d'))
            ->get();

        if ($rekap->isEmpty()) {
            return 0;
        }

        return round($rekap->avg('persentase_kehadiran'), 2);
    }
}
