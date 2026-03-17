<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'aktivitas',    // renamed from 'activity' (migration: standardise_audit_logs_table)
        'module',       // e.g. 'Piket', 'Siswa', 'Auth'
        'entity_type',  // e.g. 'Kehadiran', 'Guru'
        'entity_id',    // PK of the affected row
        'description',
        'ip_address',
        'user_agent',
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ──────────────────────────────────────────────────────────────
    // Static Helper
    // ──────────────────────────────────────────────────────────────

    /**
     * Record an audit event.
     *
     * @param  int|null    $userId
     * @param  string      $aktivitas   Action key, e.g. 'CREATE_KEHADIRAN'
     * @param  string|null $description Human-readable detail
     * @param  string|null $module      Module name, e.g. 'Piket'
     * @param  string|null $entityType  Model class or table name
     * @param  int|null    $entityId    PK of the affected record
     */
    public static function record(
        ?int    $userId,
        string  $aktivitas,
        ?string $description = null,
        ?string $module      = null,
        ?string $entityType  = null,
        ?int    $entityId    = null
    ): self {
        return self::create([
            'user_id'     => $userId,
            'aktivitas'   => $aktivitas,
            'module'      => $module,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'description' => $description,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
        ]);
    }
}
