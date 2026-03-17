<?php

/**
 * v2.3 — Tambahkan role 'guru_penilai' ke enum kolom 'role' tabel users.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modify enum to include guru_penilai
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','manajemen_guru','sekretaris_kelas','viewer','guru_penilai') NOT NULL DEFAULT 'viewer'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','manajemen_guru','sekretaris_kelas','viewer') NOT NULL DEFAULT 'viewer'");
    }
};
