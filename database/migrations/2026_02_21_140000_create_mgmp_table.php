<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SMI v2.2.0 — Tabel MGMP (Musyawarah Guru Mata Pelajaran)
 *
 * Mengelompokkan guru berdasarkan mata pelajaran yang diampu.
 * Data ini menjadi dasar penilaian per kelompok MGMP.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mgmp', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mapel')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mgmp');
    }
};
