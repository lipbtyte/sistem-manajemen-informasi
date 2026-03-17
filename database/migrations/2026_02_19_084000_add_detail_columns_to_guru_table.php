<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 1 – Stabilization
 *
 * Adds NIP, jabatan (position), and status to the existing guru table.
 * All new columns are nullable so existing rows are never broken.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            // NIP – unique national teacher ID, optional for internal schools
            $table->string('nip', 30)->nullable()->unique()->after('kode_guru');

            // Formal position / title (e.g. Guru Tetap, Guru Honor)
            $table->string('jabatan', 100)->nullable()->after('mata_pelajaran');

            // Soft-deactivation instead of hard deletes
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif')->after('jabatan');

            // Index for common filter queries
            $table->index('status', 'idx_guru_status');
        });
    }

    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropIndex('idx_guru_status');
            $table->dropUnique(['nip']);
            $table->dropColumn(['nip', 'jabatan', 'status']);
        });
    }
};
