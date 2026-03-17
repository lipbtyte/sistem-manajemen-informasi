<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mgmp extends Model
{
    use HasFactory;

    protected $table = 'mgmp';

    protected $fillable = [
        'nama_mapel',
        'deskripsi',  // v2.3
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    /** Guru yang tergabung dalam MGMP ini */
    public function guru(): HasMany
    {
        return $this->hasMany(Guru::class, 'mgmp_id');
    }

    /** Penilaian MGMP bulanan */
    public function penilaian(): HasMany
    {
        return $this->hasMany(PenilaianMgmp::class, 'mgmp_id');
    }

    // ──────────────────────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────────────────────

    /** Jumlah anggota guru */
    public function getJumlahAnggotaAttribute(): int
    {
        return $this->guru()->count();
    }

    // ──────────────────────────────────────────────────────────────
    // Auto-Sync Helper (v2.3)
    // ──────────────────────────────────────────────────────────────

    /**
     * Otomatis buat MGMP jika belum ada, lalu return ID-nya.
     * Dipanggil saat guru disimpan/diupdate.
     */
    public static function autoSync(string $mataPelajaran): int
    {
        $mgmp = self::firstOrCreate(
            ['nama_mapel' => $mataPelajaran],
            ['deskripsi'  => "Kelompok MGMP {$mataPelajaran}"]
        );

        return $mgmp->id;
    }
}
