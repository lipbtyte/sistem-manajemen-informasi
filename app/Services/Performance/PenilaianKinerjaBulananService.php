<?php

namespace App\Services\Performance;

use App\Models\Guru;
use App\Models\PenilaianKinerjaBulanan;
use App\Services\Rekap\RekapKehadiranService;
use Illuminate\Support\Facades\DB;

class PenilaianKinerjaBulananService
{
    protected RekapKehadiranService $rekapService;

    public function __construct(RekapKehadiranService $rekapService)
    {
        $this->rekapService = $rekapService;
    }

    /**
     * Cek apakah window penilaian aktif (3 hari terakhir bulan).
     */
    public function isWindowAktif(): bool
    {
        return PenilaianKinerjaBulanan::isWindowPenilaianAktif();
    }

    /**
     * Buat atau update penilaian kinerja bulanan untuk satu guru.
     */
    public function simpanPenilaian(array $data): PenilaianKinerjaBulanan
    {
        return DB::transaction(function () use ($data) {
            $penilaian = PenilaianKinerjaBulanan::updateOrCreate(
                [
                    'guru_id' => $data['guru_id'],
                    'bulan'   => $data['bulan'],
                    'tahun'   => $data['tahun'],
                ],
                [
                    'skor_kehadiran'        => $data['skor_kehadiran'] ?? 0,
                    'skor_administrasi_avg' => $data['skor_administrasi_avg'] ?? 0,
                    'skor_manajemen_avg'    => $data['skor_manajemen_avg'] ?? null,
                    'catatan'               => $data['catatan'] ?? null,
                    'dinilai_oleh'          => auth()->id(),
                ]
            );

            // Hitung dan simpan skor akhir
            $penilaian->skor_akhir = $penilaian->hitungSkorAkhir();
            $penilaian->save();

            return $penilaian;
        });
    }

    /**
     * Sinkronisasi skor kehadiran otomatis dari rekap mingguan.
     */
    public function syncSkorKehadiran(int $guruId, int $bulan, int $tahun): void
    {
        $skorKehadiran = $this->rekapService->rataRataKehadiranBulanan($guruId, $bulan, $tahun);

        $penilaian = PenilaianKinerjaBulanan::firstOrCreate(
            ['guru_id' => $guruId, 'bulan' => $bulan, 'tahun' => $tahun],
            ['dinilai_oleh' => auth()->id()]
        );

        $penilaian->skor_kehadiran = $skorKehadiran;
        $penilaian->skor_akhir = $penilaian->hitungSkorAkhir();
        $penilaian->save();
    }

    /**
     * Sinkronisasi skor kehadiran untuk semua guru aktif.
     */
    public function syncSemuaGuru(int $bulan, int $tahun): int
    {
        $guruIds = Guru::aktif()->pluck('id');
        $count = 0;

        foreach ($guruIds as $guruId) {
            $this->syncSkorKehadiran($guruId, $bulan, $tahun);
            $count++;
        }

        return $count;
    }

    /**
     * Ambil data penilaian dengan filter + eager loading.
     */
    public function getPenilaianFiltered(array $filters = [])
    {
        $query = PenilaianKinerjaBulanan::with(['guru', 'guru.mgmp', 'penilai'])
            ->orderByDesc('tahun')
            ->orderByDesc('bulan');

        if (!empty($filters['bulan'])) {
            $query->where('bulan', $filters['bulan']);
        }
        if (!empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }
        if (!empty($filters['guru_id'])) {
            $query->where('guru_id', $filters['guru_id']);
        }

        return $query->paginate(20)->withQueryString();
    }
}
