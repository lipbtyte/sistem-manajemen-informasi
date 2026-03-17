<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'kode_guru',
        'nip',
        'nama_guru',
        'mata_pelajaran',
        'jabatan',
        'status',
        'mgmp_id',
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'guru_id');
    }

    public function jadwalMengajar(): HasMany
    {
        return $this->hasMany(JadwalMengajar::class, 'guru_id');
    }

    public function rekapKinerja(): HasMany
    {
        return $this->hasMany(RekapKinerjaGuru::class, 'guru_id');
    }

    public function penilaianKinerja(): HasMany
    {
        return $this->hasMany(PenilaianKinerjaGuru::class, 'guru_id');
    }

    /** Relasi ke MGMP (kelompok mata pelajaran) */
    public function mgmp(): BelongsTo
    {
        return $this->belongsTo(Mgmp::class, 'mgmp_id');
    }

    /** Rekap kehadiran per pekan (v2.2.0) */
    public function rekapKehadiran(): HasMany
    {
        return $this->hasMany(RekapKehadiranGuru::class, 'guru_id');
    }

    /** Penilaian kinerja bulanan (v2.2.0) */
    public function penilaianKinerjaBulanan(): HasMany
    {
        return $this->hasMany(PenilaianKinerjaBulanan::class, 'guru_id');
    }

    // ──────────────────────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
