<?php

namespace App\Services\Performance;

use App\Models\Guru;
use App\Models\Mgmp;
use App\Models\PenilaianMgmp;
use App\Models\RekapKehadiranGuru;
use Illuminate\Support\Facades\DB;

class PenilaianMgmpService
{
    /**
     * Simpan atau update penilaian MGMP.
     */
    public function simpanPenilaian(array $data): PenilaianMgmp
    {
        return DB::transaction(function () use ($data) {
            $penilaian = PenilaianMgmp::updateOrCreate(
                [
                    'mgmp_id' => $data['mgmp_id'],
                    'bulan'   => $data['bulan'],
                    'tahun'   => $data['tahun'],
                ],
                [
                    'skor_kehadiran'    => $data['skor_kehadiran'] ?? 0,
                    'skor_siswa'        => $data['skor_siswa'] ?? 0,
                    'skor_administrasi' => $data['skor_administrasi'] ?? 0,
                    'catatan'           => $data['catatan'] ?? null,
                    'dinilai_oleh'      => auth()->id(),
                ]
            );

            // Hitung dan simpan skor akhir
            $penilaian->skor_akhir = $penilaian->hitungSkorAkhir();
            $penilaian->save();

            return $penilaian;
        });
    }

    /**
     * Hitung rata-rata kehadiran semua guru dalam MGMP tertentu untuk 1 bulan.
     */
    public function hitungRataRataKehadiran(int $mgmpId, int $bulan, int $tahun): float
    {
        $guruIds = Guru::where('mgmp_id', $mgmpId)->aktif()->pluck('id');

        if ($guruIds->isEmpty()) {
            return 0;
        }

        $startOfMonth = \Carbon\Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        // Ambil rekap pekanan yang beririsan dengan bulan ini
        $avg = RekapKehadiranGuru::whereIn('guru_id', $guruIds)
            ->where('tahun', $tahun)
            ->whereBetween('bulan', [$bulan, $bulan]) // assuming field exists or filter by dates
            ->orWhere(function($q) use ($startOfMonth, $endOfMonth, $guruIds) {
                $q->whereIn('guru_id', $guruIds)
                  ->where('tanggal_mulai', '<=', $endOfMonth->format('Y-m-d'))
                  ->where('tanggal_selesai', '>=', $startOfMonth->format('Y-m-d'));
            })
            ->avg('persentase_kehadiran');

        return round($avg ?? 0, 2);
    }

    /**
     * Sinkronisasi skor kehadiran MGMP untuk semua kelompok.
     */
    public function syncSemuaMgmp(int $bulan, int $tahun): int
    {
        $mgmps = Mgmp::all();
        $count = 0;

        foreach ($mgmps as $mgmp) {
            $skorKehadiran = $this->hitungRataRataKehadiran($mgmp->id, $bulan, $tahun);

            $penilaian = PenilaianMgmp::firstOrCreate(
                ['mgmp_id' => $mgmp->id, 'bulan' => $bulan, 'tahun' => $tahun],
                ['dinilai_oleh' => auth()->id()]
            );

            $penilaian->skor_kehadiran = $skorKehadiran;
            $penilaian->skor_akhir = $penilaian->hitungSkorAkhir();
            $penilaian->save();

            $count++;
        }

        return $count;
    }

    /**
     * Ambil data penilaian MGMP dengan filter.
     */
    public function getPenilaianFiltered(array $filters = [])
    {
        $query = PenilaianMgmp::with(['mgmp', 'penilai'])
            ->orderByDesc('tahun')
            ->orderByDesc('bulan');

        if (!empty($filters['bulan'])) {
            $query->where('bulan', $filters['bulan']);
        }
        if (!empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }
        if (!empty($filters['mgmp_id'])) {
            $query->where('mgmp_id', $filters['mgmp_id']);
        }

        return $query->paginate(20)->withQueryString();
    }
}
