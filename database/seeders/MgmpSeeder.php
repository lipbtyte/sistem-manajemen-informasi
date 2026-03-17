<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Mgmp;
use Illuminate\Database\Seeder;

/**
 * Seeder MGMP — Auto-assign guru ke kelompok MGMP berdasarkan mata_pelajaran.
 *
 * Jalankan: php artisan db:seed --class=MgmpSeeder
 */
class MgmpSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ambil semua mata pelajaran unik dari guru
        $mataPelajaranList = Guru::whereNotNull('mata_pelajaran')
            ->where('mata_pelajaran', '!=', '')
            ->distinct()
            ->pluck('mata_pelajaran');

        if ($mataPelajaranList->isEmpty()) {
            $this->command->warn('⚠ Tidak ada data mata pelajaran di tabel guru.');
            return;
        }

        $this->command->info("📚 Ditemukan {$mataPelajaranList->count()} mata pelajaran unik.");

        // 2. Buat MGMP untuk setiap mata pelajaran
        foreach ($mataPelajaranList as $mapel) {
            $mgmp = Mgmp::firstOrCreate(
                ['nama_mapel' => $mapel]
            );

            // 3. Auto-assign guru ke MGMP ini
            $count = Guru::where('mata_pelajaran', $mapel)
                ->whereNull('mgmp_id')
                ->update(['mgmp_id' => $mgmp->id]);

            $this->command->info("  ✓ MGMP '{$mapel}' — {$count} guru di-assign.");
        }

        $totalMgmp = Mgmp::count();
        $totalAssigned = Guru::whereNotNull('mgmp_id')->count();
        $this->command->info("✅ Selesai! Total MGMP: {$totalMgmp}, Guru ter-assign: {$totalAssigned}");
    }
}
