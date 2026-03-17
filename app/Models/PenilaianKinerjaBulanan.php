<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class PenilaianKinerjaBulanan extends Model
{
    use HasFactory;

    protected $table = 'penilaian_kinerja_bulanan';

    protected $fillable = [
        'guru_id',
        'bulan',
        'tahun',
        'skor_kehadiran',
        'skor_administrasi_avg',
        'skor_manajemen_avg',
        'skor_akhir',
        'catatan',
        'dinilai_oleh',
    ];

    protected $casts = [
        'skor_kehadiran' => 'float',
        'skor_administrasi_avg' => 'float',
        'skor_manajemen_avg' => 'float',
        'skor_akhir' => 'float',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }

    /**
     * Logika Kalkulasi v2.3:
     * 50% Kehadiran, 30% Administrasi, 20% Manajemen.
     * Jika Manajemen kosong, Administrasi jadi 50%.
     */
    public function hitungSkorAkhir(): float
    {
        $kehadiran = $this->skor_kehadiran * 0.50;
        
        if ($this->skor_manajemen_avg === null || $this->skor_manajemen_avg == 0) {
            // Jika manajemen kosong, administrasi bobotnya 50%
            $administrasi = $this->skor_administrasi_avg * 0.50;
            $manajemen = 0;
        } else {
            $administrasi = $this->skor_administrasi_avg * 0.30;
            $manajemen = $this->skor_manajemen_avg * 0.20;
        }

        return round($kehadiran + $administrasi + $manajemen, 2);
    }

    /**
     * Cek apakah window penilaian aktif (v2.3: 3 hari sebelum akhir bulan).
     */
    public static function isWindowPenilaianAktif(): bool
    {
        $today = Carbon::now();
        $endOfMonth = $today->copy()->endOfMonth();
        $threeDaysBefore = $endOfMonth->copy()->subDays(3);

        return $today->between($threeDaysBefore, $endOfMonth);
    }

    public function getPredikatAttribute(): string
    {
        $skor = $this->skor_akhir;
        if ($skor >= 91) return 'Sangat Baik';
        if ($skor >= 76) return 'Baik';
        if ($skor >= 61) return 'Cukup';
        return 'Kurang';
    }
}
