<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 – Teacher Performance Scoring Module
 *
 * Stores multi-dimensional performance scores per guru per period.
 * Scores are kept as separate columns (not JSON) for easier querying,
 * sorting, and future reporting exports.
 *
 * Score dimensions:
 *   skor_kehadiran   – derived from rekap_kinerja_guru.persentase_kehadiran
 *   skor_observasi   – entered manually by manajemen_guru (class observation)
 *   skor_siswa       – derived from student attendance in the teacher's class
 *
 * Final skor is NOT stored; compute it at query time:
 *   skor_final = (skor_kehadiran * 0.50) + (skor_observasi * 0.30) + (skor_siswa * 0.20)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_kinerja_guru', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                  ->constrained('guru')
                  ->onDelete('cascade');

            // Same period key as rekap_kinerja_guru (e.g. "2026-W08")
            $table->string('periode', 20);

            // --- Score dimensions (0 – 100) ---
            $table->decimal('skor_kehadiran', 5, 2)->default(0.00)
                  ->comment('Auto-filled from rekap_kinerja_guru');

            $table->decimal('skor_observasi', 5, 2)->default(0.00)
                  ->comment('Manual entry by manajemen_guru');

            $table->decimal('skor_siswa', 5, 2)->default(0.00)
                  ->comment('Derived from kehadiran_siswa for this teacher\'s classes');

            // Free-form notes from the evaluator
            $table->text('catatan')->nullable();

            // Who created / last updated this evaluation
            $table->foreignId('dinilai_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->timestamps();

            // One evaluation entry per teacher per period
            $table->unique(['guru_id', 'periode'], 'uq_penilaian_guru_periode');

            $table->index('periode', 'idx_penilaian_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_kinerja_guru');
    }
};
