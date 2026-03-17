<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SMI v2.2.0 — Rekap Kehadiran Guru Per Pekan (ROMBAK tabel rekap_kinerja_guru)
 *
 * Tabel baru yang menggantikan logika lama. Menyimpan rekap mingguan:
 * - Pekan dihitung dari Senin, dimulai 12 Januari
 * - Menyimpan nomor minggu, tanggal awal/akhir pekan
 * - Filter per guru, mapel, kelas
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_kehadiran_guru', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                  ->constrained('guru')
                  ->onDelete('cascade');

            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('minggu_ke')->comment('Nomor minggu dalam tahun (mulai 12 Jan)');
            $table->date('tanggal_mulai')->comment('Senin pekan ini');
            $table->date('tanggal_selesai')->comment('Sabtu pekan ini');

            $table->unsignedInteger('total_jam_wajib')->default(0);
            $table->unsignedInteger('total_jam_hadir')->default(0);
            $table->decimal('persentase_kehadiran', 5, 2)->default(0);

            $table->timestamps();

            // Satu guru satu rekap per minggu per tahun
            $table->unique(['guru_id', 'tahun', 'minggu_ke'], 'uq_rekap_guru_minggu');
            $table->index(['tahun', 'minggu_ke'], 'idx_rekap_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kehadiran_guru');
    }
};
