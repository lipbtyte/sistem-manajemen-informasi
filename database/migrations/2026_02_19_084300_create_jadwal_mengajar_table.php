<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 2 – Teacher Schedule Module
 *
 * Stores the weekly teaching schedule (jadwal mengajar) for each guru.
 * This is the reference table used to compute:
 *   - Total jam wajib per week
 *   - Kehadiran deviation (absent vs scheduled)
 *
 * `hari` uses integer representation (1=Senin … 6=Sabtu) for easy ordering.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_mengajar', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                  ->constrained('guru')
                  ->onDelete('cascade');

            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->onDelete('cascade');

            // Day of week: 1=Senin, 2=Selasa, …, 6=Sabtu
            $table->tinyInteger('hari')->unsigned()->comment('1=Senin,2=Selasa,3=Rabu,4=Kamis,5=Jumat,6=Sabtu');

            // Which period/slot (jam ke-1 … jam ke-12)
            $table->tinyInteger('jam_ke')->unsigned();

            // Total scheduled teaching hours for this slot
            $table->tinyInteger('total_jam_mengajar')->unsigned()->default(1);

            $table->timestamps();

            // A guru cannot teach two classes at the same slot on the same day
            $table->unique(['guru_id', 'hari', 'jam_ke'], 'uq_jadwal_guru_slot');

            // Lookup index for dashboard / report queries
            $table->index(['kelas_id', 'hari'], 'idx_jadwal_kelas_hari');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_mengajar');
    }
};
