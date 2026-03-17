<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianKinerjaGuru extends Model
{
    use HasFactory;

    protected $table = 'penilaian_kinerja_guru';

    protected $fillable = [
        'guru_id',
        'periode',
        'skor_kehadiran',
        'skor_observasi',
        'skor_siswa',
        'catatan_observasi',
        'dinilai_oleh',
    ];

    protected $casts = [
        'skor_kehadiran' => 'decimal:2',
        'skor_observasi' => 'decimal:2',
        'skor_siswa'     => 'decimal:2',
    ];

    /**
     * Weight configuration — easy to adjust without touching query code.
     */
    public const BOBOT = [
        'kehadiran' => 0.50,
        'observasi' => 0.30,
        'siswa'     => 0.20,
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }

    // ──────────────────────────────────────────────────────────────
    // Computed Accessor
    // ──────────────────────────────────────────────────────────────

    /**
     * Weighted final score — computed on-the-fly, never stored.
     *
     * Formula:
     *   skor_final = (skor_kehadiran × 0.50)
     *              + (skor_observasi × 0.30)
     *              + (skor_siswa     × 0.20)
     */
    public function getSkorFinalAttribute(): float
    {
        return round(
            ($this->skor_kehadiran * self::BOBOT['kehadiran']) +
            ($this->skor_observasi * self::BOBOT['observasi']) +
            ($this->skor_siswa     * self::BOBOT['siswa']),
            2
        );
    }

    public function getPredikatAttribute(): string
    {
        if ($this->skor_observasi <= 0) {
            return 'Belum Dinilai';
        }

        $skor = $this->getSkorFinalAttribute();

        return match (true) {
            $skor >= 90 => 'Sangat Baik',
            $skor >= 75 => 'Baik',
            $skor >= 60 => 'Cukup',
            default     => 'Kurang', // Tambahan untuk di bawah 60
        };
    }
}
