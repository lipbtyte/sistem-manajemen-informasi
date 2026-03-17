<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 2 – Student Module
 *
 * Creates the `siswa` (student) table.
 * Each student belongs to exactly one kelas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();

            // NIS – Nomor Induk Siswa (unique per school)
            $table->string('nis', 20)->unique();

            $table->string('nama_siswa', 100);

            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->onDelete('restrict'); // keep history if class is deleted

            // Allows soft-deactivation (graduated / dropped out)
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');

            $table->timestamps();

            // Indexes for the most common queries
            $table->index('kelas_id', 'idx_siswa_kelas');
            $table->index('status', 'idx_siswa_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
