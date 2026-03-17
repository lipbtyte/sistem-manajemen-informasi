<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SMI v2.2.0 — Penilaian MGMP
 *
 * Formula:
 * - 40% Kehadiran (rata-rata guru dalam MGMP)
 * - 30% Penilaian Siswa (oleh sekretaris kelas)
 * - 30% Administrasi (oleh admin/atasan)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_mgmp', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mgmp_id')
                  ->constrained('mgmp')
                  ->onDelete('cascade');

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');

            $table->decimal('skor_kehadiran', 5, 2)->default(0)->comment('Rata-rata kehadiran guru dalam MGMP');
            $table->decimal('skor_siswa', 5, 2)->default(0)->comment('Penilaian oleh sekretaris kelas');
            $table->decimal('skor_administrasi', 5, 2)->default(0)->comment('Penilaian oleh admin/atasan');
            $table->decimal('skor_akhir', 5, 2)->default(0);
            $table->text('catatan')->nullable();

            $table->foreignId('dinilai_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->unique(['mgmp_id', 'bulan', 'tahun'], 'uq_penilaian_mgmp_bulan');
            $table->index(['bulan', 'tahun'], 'idx_penilaian_mgmp_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_mgmp');
    }
};
