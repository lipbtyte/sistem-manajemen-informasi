<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SMI v2.2.0 — Penilaian Kinerja Guru Bulanan (Baru)
 *
 * Tabel terpisah dari penilaian_kinerja_guru lama.
 * Formula:
 * - Jika ada manajemen: (50% kehadiran) + (30% administrasi) + (20% manajemen)
 * - Jika tidak ada manajemen: (50% kehadiran) + (50% administrasi)
 *
 * Window penilaian: 3 hari terakhir setiap bulan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_kinerja_bulanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                  ->constrained('guru')
                  ->onDelete('cascade');

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');

            $table->decimal('skor_kehadiran', 5, 2)->default(0)->comment('Otomatis dari rekap 4 pekan');
            $table->decimal('skor_administrasi_avg', 5, 2)->default(0)->comment('Rata-rata dari 5 atasan');
            $table->decimal('skor_manajemen_avg', 5, 2)->nullable()->comment('Opsional: rata-rata manajemen guru');
            $table->decimal('skor_akhir', 5, 2)->default(0);
            $table->text('catatan')->nullable();

            $table->foreignId('dinilai_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->unique(['guru_id', 'bulan', 'tahun'], 'uq_penilaian_guru_bulan');
            $table->index(['bulan', 'tahun'], 'idx_penilaian_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_kinerja_bulanan');
    }
};
