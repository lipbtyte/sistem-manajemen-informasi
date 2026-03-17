<?php

namespace App\Services\Piket;

use App\Models\Kehadiran;
use App\Models\AuditLog;
use App\Services\Rekap\RekapKehadiranService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KehadiranService
{
    protected $rekapService;

    public function __construct(RekapKehadiranService $rekapService)
    {
        $this->rekapService = $rekapService;
    }
    /**
     * Menyimpan data kehadiran guru.
     */
    public function store(array $data): Kehadiran
    {
        return DB::transaction(function () use ($data) {
            // v2.3: Validasi Jam Bentrok
            $this->cekJamBentrok($data);

            $data['created_by'] = Auth::id() ?? 1;
            $kehadiran = Kehadiran::create($data);

            AuditLog::record(
                Auth::id(),
                'CREATE_KEHADIRAN',
                'Mencatat kehadiran: ' . $data['status_kehadiran'] . ' (Jam ke-' . $data['jam_ke'] . ')',
                'Piket',
                'Kehadiran',
                $kehadiran->id
            );

            // v2.3: Auto-update rekap pekanan
            $mingguKe = $this->rekapService->hitungMingguKe(Carbon::parse($kehadiran->tanggal));
            $this->rekapService->hitungRekapPekan($kehadiran->guru_id, $mingguKe);

            // Clear Cache
            \Illuminate\Support\Facades\Cache::forget('dashboard_quick_stats');
            \Illuminate\Support\Facades\Cache::forget('attendance_percentage');
            \Illuminate\Support\Facades\Cache::forget("kelas_stats_{$kehadiran->kelas_id}");

            return $kehadiran;
        });
    }

    /**
     * Memperbarui data kehadiran guru.
     */
    public function update(Kehadiran $kehadiran, array $data): Kehadiran
    {
        return DB::transaction(function () use ($kehadiran, $data) {
            // v2.3: Validasi Jam Bentrok (abaikan ID sekarang)
            $this->cekJamBentrok($data, $kehadiran->id);

            $oldKelasId = $kehadiran->kelas_id;
            $kehadiran->update($data);

            AuditLog::record(
                Auth::id(),
                'UPDATE_KEHADIRAN',
                'Memperbarui kehadiran untuk ' . $kehadiran->guru->nama_guru . ' (Jam ke-' . $kehadiran->jam_ke . ')',
                'Piket',
                'Kehadiran',
                $kehadiran->id
            );

            // v2.3: Auto-update rekap pekanan
            $mingguKe = $this->rekapService->hitungMingguKe(Carbon::parse($kehadiran->tanggal ?? now()));
            $this->rekapService->hitungRekapPekan($kehadiran->guru_id, $mingguKe);

            // Clear Cache
            \Illuminate\Support\Facades\Cache::forget('dashboard_quick_stats');
            \Illuminate\Support\Facades\Cache::forget('attendance_percentage');
            \Illuminate\Support\Facades\Cache::forget("kelas_stats_{$oldKelasId}");
            \Illuminate\Support\Facades\Cache::forget("kelas_stats_{$kehadiran->kelas_id}");

            return $kehadiran;
        });
    }

    /**
     * Menghapus data kehadiran guru.
     */
    public function destroy(Kehadiran $kehadiran): void
    {
        DB::transaction(function () use ($kehadiran) {
            $oldData = $kehadiran->replicate();
            $kelasId = $kehadiran->kelas_id;
            $kehadiran->delete();

            AuditLog::record(
                Auth::id(),
                'DELETE_KEHADIRAN',
                'Menghapus kehadiran untuk ' . $oldData->guru->nama_guru . ' pada ' . $oldData->tanggal,
                'Piket',
                'Kehadiran',
                null
            );

            // v2.3: Auto-update rekap pekanan
            $mingguKe = $this->rekapService->hitungMingguKe(Carbon::parse($oldData->tanggal));
            $this->rekapService->hitungRekapPekan($oldData->guru_id, $mingguKe);

            // Clear Cache
            \Illuminate\Support\Facades\Cache::forget('dashboard_quick_stats');
            \Illuminate\Support\Facades\Cache::forget('attendance_percentage');
            \Illuminate\Support\Facades\Cache::forget("kelas_stats_{$kelasId}");
        });
    }

    /**
     * v2.3: Cek apakah guru sudah mengajar di jam tersebut (termasuk rentang lama_jam).
     */
    protected function cekJamBentrok(array $data, ?int $exceptId = null): void
    {
        $start = $data['jam_ke'];
        $end = $start + ($data['lama_jam'] ?? 1) - 1;

        $bentrok = Kehadiran::where('guru_id', $data['guru_id'])
            ->where('tanggal', $data['tanggal'])
            ->when($exceptId, fn($q) => $q->where('id', '!=', $exceptId))
            ->where(function($query) use ($start, $end) {
                // Syarat bentrok: 
                // Jam mulai input berada di antara jam_ke dan (jam_ke + lama_jam - 1) data yang sudah ada
                // ATAU Jam selesai input berada di antara jam_ke dan (jam_ke + lama_jam - 1) data yang sudah ada
                $query->whereRaw("? BETWEEN jam_ke AND (jam_ke + lama_jam - 1)", [$start])
                      ->orWhereRaw("? BETWEEN jam_ke AND (jam_ke + lama_jam - 1)", [$end])
                      ->orWhereRaw("jam_ke BETWEEN ? AND ?", [$start, $end]);
            })
            ->first();

        if ($bentrok) {
            $kelas = $bentrok->kelas->nama_kelas ?? 'kelas lain';
            throw new \Exception("Guru tersebut sudah tercatat mengajar di {$kelas} pada jam ke-{$bentrok->jam_ke} selama {$bentrok->lama_jam} JP.");
        }
    }
}

