<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Kehadiran;
use App\Models\JadwalMengajar;
use App\Models\Mgmp;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Seeder Data Dummy v2.3 — Data Realistis untuk Testing
 *
 * Generate otomatis:
 * - Jadwal KBM: 20–30 jam/minggu per guru
 * - 1 sesi mapel: 1–4 jam (random)
 * - 1 kelas: ±45 siswa dengan NIS, Nama, JK, Kelas, Wali Kelas, Status
 * - Data kehadiran guru (6 minggu)
 * - MGMP auto-sync
 * - User guru_penilai
 */
class DummyDataSeeder extends Seeder
{
    private array $namaDepanLaki = [
        'Ahmad', 'Rizki', 'Dian', 'Fajar', 'Gilang', 'Hendra', 'Irfan', 'Joko',
        'Kevin', 'Lutfi', 'Muhammad', 'Naufal', 'Oki', 'Pratama', 'Qori',
        'Raka', 'Satria', 'Taufik', 'Umar', 'Vino', 'Wahyu', 'Yoga', 'Zaki',
        'Arif', 'Bambang', 'Cahyo', 'Deni', 'Eko', 'Farhan', 'Galih',
        'Bayu', 'Candra', 'Dimas', 'Fauzan', 'Hafiz', 'Ilham', 'Kurniawan',
    ];

    private array $namaDepanPerempuan = [
        'Adinda', 'Bunga', 'Citra', 'Dewi', 'Eka', 'Fitri', 'Gina', 'Hana',
        'Indah', 'Jasmine', 'Kartini', 'Lestari', 'Mira', 'Nadia', 'Oktavia',
        'Putri', 'Qonita', 'Rani', 'Sari', 'Tika', 'Ulfa', 'Vina', 'Wulan',
        'Yuli', 'Zahra', 'Anisa', 'Bella', 'Cantika', 'Dina', 'Farah',
        'Nabila', 'Lina', 'Sinta', 'Aulia', 'Nurul', 'Kania', 'Rahma',
    ];

    private array $namaBelakang = [
        'Saputra', 'Hidayat', 'Pratama', 'Wijaya', 'Nugraha', 'Wibowo', 'Halim',
        'Firmansyah', 'Ramadhan', 'Putra', 'Kusuma', 'Permana', 'Suryadi', 'Utama',
        'Ramadhani', 'Setiawan', 'Sulistyo', 'Prabowo', 'Hartono', 'Gunawan',
        'Santoso', 'Susanto', 'Wahyudi', 'Hermawan', 'Sutrisno', 'Maulana',
        'Budiman', 'Kurniawan', 'Apriliani', 'Oktaviani', 'Maharani', 'Lestari',
        'Handayani', 'Anggraeni', 'Rahmawati', 'Puspitasari', 'Cahyani',
    ];

    public function run(): void
    {
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════');
        $this->command->info('  SMI v2.3 — Dummy Data Seeder');
        $this->command->info('═══════════════════════════════════════════');

        // 1. MGMP Auto-Sync (dari data guru yang sudah ada)
        $this->syncMgmp();

        // 2. Jadwal KBM (20-30 jam/minggu per guru)
        $this->generateJadwal();

        // 3. Siswa (±45 per kelas)
        $this->generateSiswa();

        // 4. Data Kehadiran Guru (6 minggu terakhir)
        $this->generateKehadiran();

        // 5. User guru_penilai
        $this->generateUserGuruPenilai();

        $this->command->info('');
        $this->command->info('✅ Seeder v2.3 selesai!');
        $this->command->info('═══════════════════════════════════════════');
    }

    // ──────────────────────────────────────────
    // 1. Auto-Sync MGMP
    // ──────────────────────────────────────────
    private function syncMgmp(): void
    {
        $this->command->info('');
        $this->command->info('📚 [1/5] Sinkronisasi MGMP...');

        $mataPelajaranList = Guru::whereNotNull('mata_pelajaran')
            ->where('mata_pelajaran', '!=', '')
            ->distinct()
            ->pluck('mata_pelajaran');

        foreach ($mataPelajaranList as $mapel) {
            $mgmp = Mgmp::firstOrCreate(
                ['nama_mapel' => $mapel],
                ['deskripsi'  => "Kelompok MGMP {$mapel}"]
            );

            Guru::where('mata_pelajaran', $mapel)
                ->whereNull('mgmp_id')
                ->update(['mgmp_id' => $mgmp->id]);

            $count = Guru::where('mgmp_id', $mgmp->id)->count();
            $this->command->info("  ✓ MGMP '{$mapel}' — {$count} guru");
        }

        $this->command->info("  Total MGMP: " . Mgmp::count());
    }

    // ──────────────────────────────────────────
    // 2. Jadwal KBM (20-30 jam/minggu per guru)
    // ──────────────────────────────────────────
    private function generateJadwal(): void
    {
        $this->command->info('');
        $this->command->info('📅 [2/5] Generate jadwal KBM...');

        // Skip jika sudah ada jadwal
        if (JadwalMengajar::count() > 0) {
            $this->command->warn('  ⚠ Jadwal sudah ada, skip.');
            return;
        }

        $guruList = Guru::aktif()->get();
        $kelasList = Kelas::all();

        if ($guruList->isEmpty() || $kelasList->isEmpty()) {
            $this->command->warn('  ⚠ Data guru atau kelas kosong.');
            return;
        }

        $hariNama = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'];
        $jadwalData = [];

        foreach ($guruList as $guru) {
            $targetJam = rand(20, 30); // 20-30 jam/minggu per guru
            $jamTerpakai = 0;

            // Distribusi ke 5 hari (Senin-Jumat)
            $hariAcak = collect(range(1, 5))->shuffle()->take(rand(3, 5));

            foreach ($hariAcak as $hari) {
                if ($jamTerpakai >= $targetJam) break;

                $kelasAcak = $kelasList->random(rand(1, 3));
                $jamKe = 1;

                foreach ($kelasAcak as $kelas) {
                    if ($jamTerpakai >= $targetJam) break;

                    $durasiSesi = rand(1, 4); // 1-4 JP per sesi (v2.3)
                    $durasiSesiActual = min($durasiSesi, $targetJam - $jamTerpakai);

                    $jadwalData[] = [
                        'guru_id'              => $guru->id,
                        'kelas_id'             => $kelas->id,
                        'hari'                 => $hari,
                        'jam_ke'               => $jamKe,
                        'total_jam_mengajar'   => $durasiSesiActual,
                        'created_at'           => now(),
                        'updated_at'           => now(),
                    ];

                    $jamKe += $durasiSesiActual;
                    $jamTerpakai += $durasiSesiActual;
                }
            }
        }

        // Bulk insert
        foreach (array_chunk($jadwalData, 200) as $chunk) {
            JadwalMengajar::insert($chunk);
        }

        $this->command->info("  ✓ {$guruList->count()} guru × rata-rata " . round(count($jadwalData) / max($guruList->count(), 1)) . " sesi = " . count($jadwalData) . " jadwal");
    }

    // ──────────────────────────────────────────
    // 3. Siswa (±45 per kelas)
    // ──────────────────────────────────────────
    private function generateSiswa(): void
    {
        $this->command->info('');
        $this->command->info('👨‍🎓 [3/5] Generate data siswa...');

        if (Siswa::count() > 100) {
            $this->command->warn('  ⚠ Data siswa sudah ada (>100), skip.');
            return;
        }

        // Hapus data lama
        Schema::disableForeignKeyConstraints();
        Siswa::truncate();
        Schema::enableForeignKeyConstraints();

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        if ($kelasList->isEmpty()) {
            $this->command->warn('  ⚠ Data kelas kosong.');
            return;
        }

        // Daftar wali kelas (ambil dari guru yang ada)
        $waliKelas = Guru::aktif()->inRandomOrder()->take($kelasList->count())->pluck('nama_guru')->toArray();
        $siswaData = [];
        $totalSiswa = 0;
        $nisCounter = 2026000; // NIS dimulai dari 2026000

        foreach ($kelasList as $idx => $kelas) {
            $jumlahSiswa = rand(40, 48); // ±45 siswa per kelas
            $wali = $waliKelas[$idx] ?? null;

            for ($i = 0; $i < $jumlahSiswa; $i++) {
                $nisCounter++;
                $jk = rand(0, 1) ? 'L' : 'P';
                $namaDepan = $jk === 'L'
                    ? $this->namaDepanLaki[array_rand($this->namaDepanLaki)]
                    : $this->namaDepanPerempuan[array_rand($this->namaDepanPerempuan)];
                $namaBelakang = $this->namaBelakang[array_rand($this->namaBelakang)];

                $siswaData[] = [
                    'nis'            => (string)$nisCounter,
                    'nama_siswa'     => "{$namaDepan} {$namaBelakang}",
                    'jenis_kelamin'  => $jk,
                    'kelas_id'       => $kelas->id,
                    'wali_kelas'     => $wali,
                    'status'         => rand(1, 100) <= 97 ? 'aktif' : 'tidak_aktif', // 97% aktif
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
                $totalSiswa++;
            }
        }

        // Bulk insert (chunk per 300)
        foreach (array_chunk($siswaData, 300) as $chunk) {
            DB::table('siswa')->insert($chunk);
        }

        $this->command->info("  ✓ {$kelasList->count()} kelas × ±45 siswa = {$totalSiswa} siswa");
    }

    // ──────────────────────────────────────────
    // 4. Data Kehadiran Guru (6 minggu terakhir)
    // ──────────────────────────────────────────
    private function generateKehadiran(): void
    {
        $this->command->info('');
        $this->command->info('📝 [4/5] Generate data kehadiran guru...');

        // Hapus data kehadiran lama (reseed)
        Schema::disableForeignKeyConstraints();
        Kehadiran::truncate();
        Schema::enableForeignKeyConstraints();

        $guruList = Guru::aktif()->get();
        $kelasList = Kelas::all();

        if ($guruList->isEmpty() || $kelasList->isEmpty()) {
            $this->command->warn('  ⚠ Data guru atau kelas kosong.');
            return;
        }

        $statusKehadiran = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Mendampingi', 'Tidak Hadir'];
        $statusTugas     = ['Ada', 'Ada', 'Ada', 'Ada', 'Ada', 'Ada', 'Ada', 'Tidak Ada'];
        $kehadiranData = [];
        $adminUserId = User::where('role', 'admin')->first()?->id ?? 1;

        // 6 minggu data (mulai dari 12 Januari 2026)
        $startDate = Carbon::parse('2026-01-12');
        $totalHari = 30; // 6 minggu × 5 hari kerja

        for ($day = 0; $day < $totalHari; $day++) {
            $currentDate = $startDate->copy()->addDays($day);

            // Skip weekend
            if ($currentDate->isWeekend()) continue;

            foreach ($guruList as $guru) {
                // Setiap guru mengajar 3-5 sesi per hari
                $sesiPerHari = rand(2, 4);
                $jamKe = 1;

                for ($sesi = 0; $sesi < $sesiPerHari; $sesi++) {
                    $status = $statusKehadiran[array_rand($statusKehadiran)];
                    $lamaJam = rand(1, 4); // v2.3: random 1-4 JP

                    $kehadiranData[] = [
                        'tanggal'          => $currentDate->format('Y-m-d'),
                        'guru_id'          => $guru->id,
                        'kelas_id'         => $kelasList->random()->id,
                        'jam_ke'           => $jamKe,
                        'lama_jam'         => $lamaJam,     // v2.3
                        'status_kehadiran' => $status,
                        'status_tugas'     => $status === 'Tidak Hadir' ? 'Tidak Ada' : $statusTugas[array_rand($statusTugas)],
                        'keterangan'       => null,
                        'created_by'       => $adminUserId,
                        'created_at'       => $currentDate->copy()->setTime(rand(6, 8), rand(0, 59)),
                        'updated_at'       => $currentDate->copy()->setTime(rand(6, 8), rand(0, 59)),
                    ];

                    $jamKe += $lamaJam;
                }
            }
        }

        // Bulk insert (chunk per 500 untuk performa)
        foreach (array_chunk($kehadiranData, 500) as $chunk) {
            DB::table('kehadiran')->insert($chunk);
        }

        $this->command->info("  ✓ " . count($kehadiranData) . " record kehadiran di-generate");
        $this->command->info("  ✓ Rentang: {$startDate->format('d M Y')} — {$startDate->copy()->addDays($totalHari)->format('d M Y')}");
    }

    // ──────────────────────────────────────────
    // 5. User Guru Penilai (v2.3)
    // ──────────────────────────────────────────
    private function generateUserGuruPenilai(): void
    {
        $this->command->info('');
        $this->command->info('🔐 [5/5] Generate user guru_penilai...');

        User::firstOrCreate(
            ['email' => 'penilai@school.test'],
            [
                'name'     => 'Guru Penilai',
                'password' => Hash::make('password'),
                'role'     => 'guru_penilai',
            ]
        );

        User::firstOrCreate(
            ['email' => 'penilai2@school.test'],
            [
                'name'     => 'Guru Penilai 2',
                'password' => Hash::make('password'),
                'role'     => 'guru_penilai',
            ]
        );

        $this->command->info('  ✓ 2 user guru_penilai (penilai@school.test / penilai2@school.test)');
    }
}
