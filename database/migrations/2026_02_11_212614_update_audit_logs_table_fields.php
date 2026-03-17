<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('aksi')->nullable()->after('user_id');
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->after('aksi');
            $table->date('tanggal')->nullable()->after('kelas_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropColumn(['aksi', 'kelas_id', 'tanggal']);
        });
    }
};
