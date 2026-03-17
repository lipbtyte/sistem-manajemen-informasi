<?php

namespace App\Services\Siswa;

use App\Models\KehadiranSiswa;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KehadiranSiswaService
{
    /**
     * Mencatat kehadiran siswa.
     */
    public function store(array $data): KehadiranSiswa
    {
        return DB::transaction(function () use ($data) {
            $kehadiran = KehadiranSiswa::updateOrCreate(
                [
                    'siswa_id' => $data['siswa_id'],
                    'tanggal'  => $data['tanggal'],
                    'jam_ke'   => $data['jam_ke']
                ],
                [
                    'kelas_id'   => $data['kelas_id'],
                    'status'     => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'created_by' => Auth::id() ?? 1,
                ]
            );

            AuditLog::record(
                Auth::id(),
                $kehadiran->wasRecentlyCreated ? 'CREATE_ATTENDANCE_SISWA' : 'UPDATE_ATTENDANCE_SISWA',
                ($kehadiran->wasRecentlyCreated ? "Mencatat" : "Memperbarui") . " absensi siswa ID: {$data['siswa_id']} status: {$data['status']}",
                'Siswa',
                'KehadiranSiswa',
                $kehadiran->id
            );

            return $kehadiran;
        });
    }

    /**
     * Mendapatkan riwayat absensi kelas pada tanggal tertentu.
     */
    public function getHistoryByKelas(int $kelasId, string $tanggal)
    {
        return KehadiranSiswa::with('siswa')
            ->where('kelas_id', $kelasId)
            ->whereDate('tanggal', $tanggal)
            ->orderBy('jam_ke')
            ->get();
    }

    /**
     * Menghapus record absensi siswa.
     */
    public function destroy(KehadiranSiswa $kehadiranSiswa): bool
    {
        return DB::transaction(function () use ($kehadiranSiswa) {
            AuditLog::record(
                Auth::id(),
                'DELETE_ATTENDANCE_SISWA',
                "Menghapus absensi siswa ID: {$kehadiranSiswa->siswa_id} tanggal: {$kehadiranSiswa->tanggal}",
                'Siswa',
                'KehadiranSiswa',
                $kehadiranSiswa->id
            );

            return $kehadiranSiswa->delete();
        });
    }
}
