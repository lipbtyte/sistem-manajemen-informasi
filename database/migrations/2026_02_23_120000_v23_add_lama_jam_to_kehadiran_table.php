<?php

/**
 * Migrasi v2.3 — Perubahan Kritikal
 *
 * 1. Tambah kolom `lama_jam` ke tabel `kehadiran` (range 1–4 JP)
 * 2. Tambah kolom `jenis_kelamin` dan `wali_kelas` ke tabel `siswa`
 * 3. Tambah kolom `deskripsi` ke tabel `mgmp`
 * 4. Index tambahan untuk performa
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah lama_jam ke kehadiran
        Schema::table('kehadiran', function (Blueprint $table) {
            $table->unsignedTinyInteger('lama_jam')->default(1)->after('jam_ke')
                  ->comment('Lama jam pelajaran 1-4 JP');

            // Index untuk optimasi query rekap
            $table->index('tanggal', 'idx_kehadiran_tanggal');
            $table->index('status_kehadiran', 'idx_kehadiran_status');
        });

        // 2. Tambah field siswa: jenis_kelamin, wali_kelas
        Schema::table('siswa', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L')->after('nama_siswa');
            $table->string('wali_kelas', 100)->nullable()->after('kelas_id');
        });

        // 3. Tambah deskripsi ke MGMP
        Schema::table('mgmp', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('nama_mapel');
        });
    }

    public function down(): void
    {
        Schema::table('kehadiran', function (Blueprint $table) {
            $table->dropColumn('lama_jam');
            $table->dropIndex('idx_kehadiran_tanggal');
            $table->dropIndex('idx_kehadiran_status');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'wali_kelas']);
        });

        Schema::table('mgmp', function (Blueprint $table) {
            $table->dropColumn('deskripsi');
        });
    }
};
