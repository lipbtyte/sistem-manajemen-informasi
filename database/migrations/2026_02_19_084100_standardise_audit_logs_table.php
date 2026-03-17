<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 1 – Stabilization
 *
 * Standardises the audit_logs table:
 *   - Removes the redundant `aksi` column (duplicate of `activity`)
 *   - Renames `activity` → `aktivitas` to match the system spec
 *   - Adds module / entity tracking for richer audit trails
 *   - Drops the coupled `tanggal` column (use `created_at` instead)
 *
 * ⚠️  Run only AFTER verifying no application code reads `aksi` or `tanggal`
 *     directly from audit_logs. The AuditLog model already uses `activity`;
 *     update it to `aktivitas` after this migration runs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            // 1. Drop redundant / misnamed columns that were added incrementally
            $table->dropForeign(['kelas_id']);
            $table->dropColumn(['aksi', 'kelas_id', 'tanggal']);

            // 2. Rename activity → aktivitas (matches spec & Indonesian naming)
            $table->renameColumn('activity', 'aktivitas');

            // 3. Add structured module + entity tracking
            $table->string('module', 50)->nullable()->after('user_id');        // e.g. 'Piket', 'Siswa'
            $table->string('entity_type', 50)->nullable()->after('module');    // e.g. 'Kehadiran'
            $table->unsignedBigInteger('entity_id')->nullable()->after('entity_type'); // PK of affected row

            // 4. Rename description (keep) and add ip_address index
            $table->index('user_id', 'idx_audit_user');
            $table->index('module', 'idx_audit_module');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('idx_audit_user');
            $table->dropIndex('idx_audit_module');
            $table->dropColumn(['module', 'entity_type', 'entity_id']);
            $table->renameColumn('aktivitas', 'activity');

            // Restore dropped columns
            $table->string('aksi')->nullable()->after('user_id');
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->after('aksi');
            $table->date('tanggal')->nullable()->after('kelas_id');
        });
    }
};
