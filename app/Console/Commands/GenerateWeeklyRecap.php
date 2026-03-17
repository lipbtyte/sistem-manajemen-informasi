<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Rekap\RekapKehadiranService;

class GenerateWeeklyRecap extends Command
{
    /**
     * The name and signature of the console command.
     * v2.3: Menggunakan minggu_ke dan tahun.
     */
    protected $signature = 'rekap:sync 
                            {minggu_ke? : Nomor minggu (Pekan ke-X)} 
                            {tahun? : Tahun rekap}';

    /**
     * The console command description.
     */
    protected $description = 'v2.3: Sinkronisasi data rekap kehadiran guru mingguan (Senin-Jumat)';

    protected $rekapService;

    public function __construct(RekapKehadiranService $rekapService)
    {
        parent::__construct();
        $this->rekapService = $rekapService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mingguKe = $this->argument('minggu_ke') ?? $this->rekapService->hitungMingguKe(now());
        $tahun = $this->argument('tahun') ?? now()->year;
        
        $this->info("🔄 Memulai sinkronisasi rekap SMI v2.3");
        $this->info("📅 Pekan ke: {$mingguKe}, Tahun: {$tahun}");

        try {
            $count = $this->rekapService->syncSemuaGuru($mingguKe, $tahun);
            $this->info("✅ Sukses: {$count} data guru berhasil disinkronkan.");
        } catch (\Exception $e) {
            $this->error('❌ Gagal: ' . $e->getMessage());
        }
    }
}
