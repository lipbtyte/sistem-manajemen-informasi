<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
    ];

    // ──────────────────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────────────────

    /** Kehadiran guru di kelas ini */
    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'kelas_id');
    }

    /** Siswa yang terdaftar di kelas ini */
    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    /** Kehadiran siswa di kelas ini */
    public function kehadiranSiswa(): HasMany
    {
        return $this->hasMany(KehadiranSiswa::class, 'kelas_id');
    }

    /** Jadwal mengajar untuk kelas ini */
    public function jadwalMengajar(): HasMany
    {
        return $this->hasMany(JadwalMengajar::class, 'kelas_id');
    }

    /** User (sekretaris) yang mengelola kelas ini */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'kelas_id');
    }
}
