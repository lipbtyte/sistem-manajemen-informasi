<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SMI v2.2.0 — Tambah kolom mgmp_id ke tabel guru
 *
 * Foreign key ke tabel mgmp, nullable agar data lama tidak rusak.
 * Auto-assign bisa dilakukan via Seeder/Command berdasarkan kolom mata_pelajaran.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->foreignId('mgmp_id')
                  ->nullable()
                  ->after('status')
                  ->constrained('mgmp')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropForeign(['mgmp_id']);
            $table->dropColumn('mgmp_id');
        });
    }
};
