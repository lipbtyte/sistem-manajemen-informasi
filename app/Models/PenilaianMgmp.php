<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianMgmp extends Model
{
    use HasFactory;

    protected $table = 'penilaian_mgmp';

    protected $fillable = [
        'mgmp_id',
        'bulan',
        'tahun',
        'skor_kehadiran',
        'skor_siswa',
        'skor_administrasi',
        'skor_akhir',
        'catatan',
        'dinilai_oleh',
    ];

    protected $casts = [
        'skor_kehadiran'    => 'float',
        'skor_siswa'        => 'float',
        'skor_administrasi' => 'float',
        'skor_akhir'        => 'float',
    ];

    public function mgmp(): BelongsTo
    {
        return $this->belongsTo(Mgmp::class, 'mgmp_id');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }

    /**
     * Logika Kalkulasi v2.3:
     * 40% Kehadiran, 30% Penilaian Siswa, 30% Administrasi.
     */
    public function hitungSkorAkhir(): float
    {
        $kehadiran    = $this->skor_kehadiran * 0.40;
        $siswa        = $this->skor_siswa * 0.30;
        $administrasi = $this->skor_administrasi * 0.30;

        return round($kehadiran + $siswa + $administrasi, 2);
    }

    public function getPredikatAttribute(): string
    {
        $skor = $this->skor_akhir;
        if ($skor >= 90) return 'Sangat Aktif';
        if ($skor >= 75) return 'Aktif';
        if ($skor >= 60) return 'Cukup Aktif';
        return 'Kurang Aktif';
    }
}
