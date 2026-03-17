<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapKehadiranGuru extends Model
{
    use HasFactory;

    protected $table = 'rekap_kehadiran_guru';

    protected $fillable = [
        'guru_id',
        'tahun',
        'minggu_ke',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_jam_wajib',
        'total_jam_hadir',
        'persentase_kehadiran',
    ];

    protected $casts = [
        'persentase_kehadiran' => 'decimal:2',
        'tanggal_mulai'       => 'date',
        'tanggal_selesai'     => 'date',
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

    /** Label kategori berdasarkan persentase kehadiran */
    public function getKategoriAttribute(): string
    {
        return match (true) {
            $this->persentase_kehadiran >= 90 => 'Sangat Baik',
            $this->persentase_kehadiran >= 75 => 'Baik',
            $this->persentase_kehadiran >= 60 => 'Cukup',
            default                           => 'Perlu Perhatian',
        };
    }

    /** Warna badge untuk tampilan UI */
    public function getBadgeColorAttribute(): string
    {
        return match (true) {
            $this->persentase_kehadiran >= 90 => 'emerald',
            $this->persentase_kehadiran >= 75 => 'indigo',
            $this->persentase_kehadiran >= 60 => 'amber',
            default                           => 'rose',
        };
    }

    /** Label periode: "Pekan 5 (12 Jan - 18 Jan 2026)" */
    public function getLabelPeriodeAttribute(): string
    {
        $mulai  = $this->tanggal_mulai->translatedFormat('d M');
        $selesai = $this->tanggal_selesai->translatedFormat('d M Y');
        return "Pekan {$this->minggu_ke} ({$mulai} - {$selesai})";
    }
}
