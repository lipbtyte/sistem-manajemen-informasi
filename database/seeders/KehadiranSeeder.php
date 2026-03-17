<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KehadiranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kehadiran')->insert([
            [
                'tanggal' => '2026-02-01',
                'guru_id' => 1,
                'kelas_id' => 1,
                'jam_ke' => 1,
                'status_kehadiran' => 'Hadir',
                'status_tugas' => 'Ada',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-02-01',
                'guru_id' => 2,
                'kelas_id' => 1,
                'jam_ke' => 2,
                'status_kehadiran' => 'Tidak Hadir',
                'status_tugas' => 'Tidak Ada',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-02-01',
                'guru_id' => 3,
                'kelas_id' => 2,
                'jam_ke' => 1,
                'status_kehadiran' => 'Mendampingi',
                'status_tugas' => 'Ada',
                'created_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
