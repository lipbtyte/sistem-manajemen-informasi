<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 3 – Teacher Performance Recap Module
 *
 * Stores aggregated weekly attendance data per guru.
 * This table is populated by a scheduled command (or manually by admin)
 * and drives the performance dashboard charts.
 *
 * `periode` format: "2026-W08" (ISO 8601 week notation) for consistency.
 * For monthly grouping use: "2026-02".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_kinerja_guru', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                  ->constrained('guru')
                  ->onDelete('cascade');

            // ISO week string, e.g. "2026-W08" or monthly "2026-02"
            $table->string('periode', 20);

            // How many teaching hours were scheduled (from jadwal_mengajar)
            $table->unsignedSmallInteger('total_jam_wajib')->default(0);

            // How many hours the teacher was actually present/mendampingi
            $table->unsignedSmallInteger('total_jam_hadir')->default(0);

            // Stored as computed value to avoid re-calculating on every read
            $table->decimal('persentase_kehadiran', 5, 2)->default(0.00)
                  ->comment('Percentage 0.00 – 100.00');

            $table->timestamps();

            // One recap row per teacher per period
            $table->unique(['guru_id', 'periode'], 'uq_rekap_guru_periode');

            $table->index('periode', 'idx_rekap_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kinerja_guru');
    }
};
