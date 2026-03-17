<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kehadiran extends Model
{
    use HasFactory;

    protected $table = 'kehadiran';

    protected $fillable = [
        'tanggal',
        'guru_id',
        'kelas_id',
        'jam_ke',
        'lama_jam',       // v2.3 — Lama jam pelajaran (1-4 JP)
        'status_kehadiran',
        'status_tugas',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'tanggal'  => 'date',
        'jam_ke'   => 'integer',
        'lama_jam' => 'integer',
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
