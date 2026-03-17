<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 2 – Student Attendance Module
 *
 * Stores daily attendance records for each student (per jam/slot).
 * Status values match the official Indonesian school attendance vocabulary:
 *   hadir   → present
 *   izin    → excused absence (with letter)
 *   sakit   → sick leave
 *   alpa    → unexcused absence
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadiran_siswa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                  ->constrained('siswa')
                  ->onDelete('cascade');

            // Denormalize kelas_id for faster reporting without joining siswa
            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->onDelete('cascade');

            $table->date('tanggal');

            // Which teaching period this attendance record belongs to
            $table->tinyInteger('jam_ke')->unsigned()->default(1);

            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa']);

            $table->text('keterangan')->nullable();

            // Who recorded this entry
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->onDelete('restrict');

            $table->timestamps();

            // Prevent duplicate entry for the same student/slot/day
            $table->unique(['siswa_id', 'tanggal', 'jam_ke'], 'uq_kehadiran_siswa_slot');

            // Performance indexes for the most frequent query patterns
            $table->index(['tanggal', 'kelas_id'], 'idx_ks_tanggal_kelas');
            $table->index(['siswa_id', 'tanggal'], 'idx_ks_siswa_tanggal');
            $table->index('status', 'idx_ks_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadiran_siswa');
    }
};
