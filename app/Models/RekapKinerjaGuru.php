<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapKinerjaGuru extends Model
{
    use HasFactory;

    protected $table = 'rekap_kinerja_guru';

    protected $fillable = [
        'guru_id',
        'periode',
        'total_jam_wajib',
        'total_jam_hadir',
        'persentase_kehadiran',
    ];

    protected $casts = [
        'persentase_kehadiran' => 'decimal:2',
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    // ──────────────────────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────────────────────

    /**
     * Return a colour-coded category label based on attendance percentage.
     */
    public function getKategoriAttribute(): string
    {
        return match (true) {
            $this->persentase_kehadiran >= 90 => 'Sangat Baik',
            $this->persentase_kehadiran >= 75 => 'Baik',
            $this->persentase_kehadiran >= 60 => 'Cukup',
            default                           => 'Perlu Perhatian',
        };
    }

    /**
     * Bootstrap color for badge display.
     */
    public function getBadgeColorAttribute(): string
    {
        return match (true) {
            $this->persentase_kehadiran >= 90 => 'success',
            $this->persentase_kehadiran >= 75 => 'primary',
            $this->persentase_kehadiran >= 60 => 'warning',
            default                           => 'danger',
        };
    }
}
