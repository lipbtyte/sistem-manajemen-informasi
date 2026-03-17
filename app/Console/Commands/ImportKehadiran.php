<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Console\Command;

class ImportKehadiran extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:kehadiran';

    /** 
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import data kehadiran dari CSV';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = storage_path('app/REKAP KEHADIRAN GURU DI KELAS (REAL TIME) - DATA_INSERT (1).csv');

        if (!file_exists($path)) {
            $this->error('File tidak ditemukan: ' . $path);
            return;
        }

        $file = fopen($path, 'r');
        $header = fgetcsv($file); // skip header

        $count = 0;
        $skipped = 0;
        $duplicates = 0;

        // Map status values from CSV to Database Enums
        $statusKehadiranMap = [
            'Sudah Ada' => 'Hadir',
            'Belum Ada' => 'Tidak Hadir',
            'Hadir' => 'Hadir',
            'Mendampingi' => 'Mendampingi',
            'Tidak Hadir' => 'Tidak Hadir',
        ];

        $statusTugasMap = [
            'Ada' => 'Ada',
            'Tidak Ada' => 'Tidak Ada',
        ];

        while (($row = fgetcsv($file, 1000, ",")) !== FALSE) {
            if (empty($row[0])) continue;

            // Date construction (Assuming January 2026 based on calendar match for "30" being JUM'AT)
            // If the CSV only contains the day number, we need to be careful.
            $day = sprintf('%02d', trim($row[0]));
            $tanggal = "2026-01-" . $day; 

            $kelasNama = trim($row[1]);
            $jam = trim($row[3]);
            
            if ($jam === '' || !is_numeric($jam)) {
                $skipped++;
                continue;
            }

            $namaGuru = trim($row[6]);
            
            if (empty($namaGuru)) {
                $skipped++;
                continue;
            }

            $statusKehadiranCsv = trim($row[7]);
            $statusTugasCsv = trim($row[8]);

            $statusKehadiran = $statusKehadiranMap[$statusKehadiranCsv] ?? 'Hadir';
            $statusTugas = $statusTugasMap[$statusTugasCsv] ?? 'Tidak Ada';

            $kelas = DB::table('kelas')->where('nama_kelas', $kelasNama)->first();
            $guru = DB::table('guru')->where('nama_guru', $namaGuru)->first();

            if (!$guru) {
                 // Create Guru if not found
                 $kodeGuru = 'G-' . bin2hex(random_bytes(8));
                 $mapel = trim($row[5]) ?: '-';

                 try {
                     $guruId = DB::table('guru')->insertGetId([
                         'kode_guru' => $kodeGuru,
                         'nama_guru' => $namaGuru,
                         'mata_pelajaran' => $mapel,
                         'created_at' => now(),
                         'updated_at' => now(),
                     ]);
                     $guru = DB::table('guru')->find($guruId);
                     $this->info("Guru dibuat: $namaGuru ($mapel)");
                 } catch (\Exception $e) {
                     $this->error("Gagal buat guru ($namaGuru): " . $e->getMessage());
                     $skipped++;
                     continue;
                 }
            }

            if ($kelas && $guru) {
                // Cek duplikat
                $exists = DB::table('kehadiran')
                    ->where('tanggal', $tanggal)
                    ->where('guru_id', $guru->id)
                    ->where('kelas_id', $kelas->id)
                    ->where('jam_ke', $jam)
                    ->exists();

                if ($exists) {
                    $duplicates++;
                    continue;
                }

                DB::table('kehadiran')->insert([
                    'tanggal' => $tanggal,
                    'guru_id' => $guru->id,
                    'kelas_id' => $kelas->id,
                    'jam_ke' => $jam,
                    'status_kehadiran' => $statusKehadiran,
                    'status_tugas' => $statusTugas,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $count++;
            } else {
                $skipped++;
                if (!$kelas) $this->warn("Kelas tidak ditemukan: $kelasNama");
                // Guru should be created above, so this branch is unlikely for guru
                if (!$guru) $this->warn("Guru tidak ditemukan (gagal buat): $namaGuru");
            }
        }

        fclose($file);

        $this->info("Import selesai. $count data berhasil diimport, $duplicates data duplikat, $skipped data dilewati (kelas tidak ditemukan/invalid).");
    }
}
