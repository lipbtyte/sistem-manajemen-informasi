# Arsitektur Modular — Sistem Informasi Manajemen Kehadiran Guru

> Laravel 12 · MySQL · Internal School System
> Dianalisis: 2026-02-19

---

## 1. Analisis Kondisi Saat Ini

### ✅ Yang Sudah Baik

- Role-based middleware (`CheckRole`) sudah benar
- AuditLog model dengan static `record()` helper — pattern yang tepat
- Route grouping per-role sudah rapi
- Relasi Eloquent sudah terdefinisi (Guru → Kehadiran, Kelas → Kehadiran)

### ⚠️ Masalah yang Perlu Diperbaiki

| Area        | Masalah                                                                                        | Dampak                       |
| ----------- | ---------------------------------------------------------------------------------------------- | ---------------------------- |
| Controllers | Business logic langsung di controller (query stats di `KelasDashboardController`)              | Sulit ditest, tidak reusable |
| Database    | Field `nama_pelajaran` di migration guru tidak cocok dengan `mata_pelajaran` di fillable Model | Bug potensi import data      |
| AuditLog    | `aksi` dan `activity` redundan (diisi sama)                                                    | Inconsistency data           |
| Routes      | Hanya 1 file `web.php`, akan panjang saat skala bertambah                                      | Maintainability              |
| Views       | Tidak ada layout per-role (semua pakai 1 layout)                                               | UX kurang optimal            |
| Models      | Tidak ada `Siswa` model untuk kehadiran siswa                                                  | Scope belum lengkap          |
| Services    | Tidak ada Service layer → logic tersebar di Controller                                         | Duplikasi kode               |

---

## 2. Proposed Module Architecture

Sistem dibagi ke dalam **5 Domain Module**, masing-masing self-contained:

```
MODUL                   TANGGUNGJAWAB
─────────────────────── ──────────────────────────────────────────
CoreModule              Auth, Role, User, AuditLog
PiketModule             Kehadiran Guru (fitur utama yang sudah ada)
SiswaModule             Kehadiran Siswa (baru)
RekapModule             Rekap Performa Guru (calculasi persentase)
DashboardModule         Role-based dashboard (Admin, Manajemen, Sekretaris)
```

---

## 3. Folder Structure (Target)

```
app/
├── Console/
│   └── Commands/
│       └── ImportKehadiran.php          ← existing, pertahankan
│
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── AuthController.php       ← PINDAH dari Controllers/AuthController
│   │   │
│   │   ├── Admin/
│   │   │   ├── AuditLogController.php   ← PINDAH + diperkaya
│   │   │   ├── GuruController.php       ← BARU: CRUD data guru
│   │   │   ├── KelasController.php      ← BARU: CRUD data kelas
│   │   │   └── UserController.php       ← BARU: manajemen user & role
│   │   │
│   │   ├── Piket/
│   │   │   └── KehadiranController.php  ← PINDAH dari Controllers/KehadiranController
│   │   │
│   │   ├── Siswa/
│   │   │   ├── KehadiranSiswaController.php ← BARU
│   │   │   └── SiswaController.php          ← BARU
│   │   │
│   │   ├── Rekap/
│   │   │   └── RekapController.php      ← BARU: rekap performa guru
│   │   │
│   │   ├── Laporan/
│   │   │   └── LaporanController.php    ← PINDAH + diperkaya
│   │   │
│   │   └── Dashboard/
│   │       ├── AdminDashboardController.php    ← pecah dari DashboardController
│   │       ├── ManajemenDashboardController.php ← pecah
│   │       └── KelasDashboardController.php    ← PINDAH + refactor
│   │
│   ├── Middleware/
│   │   ├── CheckRole.php                ← existing, pertahankan
│   │   └── LogActivity.php             ← BARU: auto-log per request
│   │
│   └── Requests/                        ← BARU: Form Request Validation
│       ├── Piket/
│       │   └── StoreKehadiranRequest.php
│       ├── Siswa/
│       │   └── StoreKehadiranSiswaRequest.php
│       └── Admin/
│           └── StoreGuruRequest.php
│
├── Models/
│   ├── User.php                         ← existing + tambah helper methods
│   ├── Guru.php                         ← existing + tambah relasi Siswa wali kelas
│   ├── Kelas.php                        ← existing + tambah relasi Siswa
│   ├── Kehadiran.php                    ← existing (Kehadiran Guru)
│   ├── AuditLog.php                     ← existing + perbaiki field redundancy
│   ├── Siswa.php                        ← BARU
│   └── KehadiranSiswa.php              ← BARU
│
├── Services/                            ← BARU: Business Logic Layer
│   ├── Piket/
│   │   └── KehadiranService.php         ← logic dari KehadiranController
│   ├── Rekap/
│   │   └── RekapPerformaService.php     ← kalkulasi % kehadiran guru
│   ├── Siswa/
│   │   └── KehadiranSiswaService.php
│   └── Audit/
│       └── AuditService.php             ← wrapper atas AuditLog::record()
│
└── Providers/
    └── AppServiceProvider.php           ← existing

database/
├── migrations/
│   ├── [existing migrations...]         ← JANGAN dihapus
│   ├── [NEW] _add_jabatan_to_guru_table.php
│   ├── [NEW] _create_siswa_table.php
│   ├── [NEW] _create_kehadiran_siswa_table.php
│   └── [NEW] _fix_audit_logs_remove_redundant_aksi.php
│
└── seeders/
    ├── [existing seeders...]
    └── SiswaSeeder.php                  ← BARU

resources/views/
├── layouts/
│   ├── app.blade.php                    ← existing, jadikan base layout
│   ├── admin.blade.php                  ← BARU: layout khusus admin (sidebar penuh)
│   └── sekretaris.blade.php             ← BARU: layout terbatas
├── auth/
│   └── login.blade.php                  ← existing
├── dashboard/
│   ├── admin.blade.php                  ← pecah dari dashboard.blade.php
│   ├── manajemen.blade.php
│   └── sekretaris.blade.php
├── piket/
│   └── create.blade.php                 ← existing kehadiran/create, rename folder
├── siswa/                               ← BARU
│   ├── index.blade.php
│   └── create.blade.php
├── rekap/                               ← BARU
│   └── index.blade.php
├── laporan/
│   └── index.blade.php                  ← existing
├── admin/
│   ├── audit_logs.blade.php             ← existing
│   ├── guru/index.blade.php             ← BARU
│   └── user/index.blade.php             ← BARU
└── kelas/
    └── dashboard.blade.php              ← existing

routes/
├── web.php                              ← hanya include file lain
├── auth.php                             ← BARU: login/logout routes
├── admin.php                            ← BARU: admin-only routes
├── piket.php                            ← BARU: kehadiran guru routes
├── siswa.php                            ← BARU: kehadiran siswa routes
└── rekap.php                            ← BARU: rekap routes
```

---

## 4. Database Migration Plan

### 4.1 Migrasi BARU yang Diperlukan

#### A. Fix field `guru` table (nama_pelajaran → mata_pelajaran)

```php
// ⚠️ PENTING: Ada mismatch antara migration & model!
// Migration pakai: nama_pelajaran
// Model fillable pakai: mata_pelajaran
// Cek database aktual, lalu buat migration perbaikan jika perlu
```

#### B. Tambah kolom `jabatan` dan `nip` ke tabel `guru`

```sql
ALTER TABLE guru
  ADD COLUMN nip VARCHAR(20) NULLABLE UNIQUE AFTER kode_guru,
  ADD COLUMN jabatan VARCHAR(100) NULLABLE AFTER nama_guru,
  ADD COLUMN status ENUM('aktif','tidak_aktif') DEFAULT 'aktif' AFTER jabatan;
```

#### C. Tabel `siswa` (BARU)

```sql
CREATE TABLE siswa (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(20) UNIQUE NOT NULL,
  nama_siswa VARCHAR(100) NOT NULL,
  kelas_id BIGINT UNSIGNED NOT NULL,
  status ENUM('aktif','tidak_aktif') DEFAULT 'aktif',
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE RESTRICT
);
```

#### D. Tabel `kehadiran_siswa` (BARU)

```sql
CREATE TABLE kehadiran_siswa (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  siswa_id BIGINT UNSIGNED NOT NULL,
  kelas_id BIGINT UNSIGNED NOT NULL,
  jam_ke TINYINT UNSIGNED NOT NULL,
  status ENUM('Hadir','Izin','Sakit','Alpa') NOT NULL,
  keterangan TEXT NULLABLE,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  INDEX idx_tanggal (tanggal),
  INDEX idx_siswa_tanggal (siswa_id, tanggal),
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES users(id)
);
```

#### E. Cleanup `audit_logs` — hapus redundansi `aksi`

```sql
-- aksi dan activity mengandung nilai yang sama
-- rencanakan: hapus kolom aksi, standarisasi ke activity
-- (lakukan setelah cek tidak ada code yang bergantung hanya ke aksi)
ALTER TABLE audit_logs
  DROP COLUMN aksi,
  ADD COLUMN module VARCHAR(50) NULLABLE AFTER activity,
  ADD COLUMN entity_type VARCHAR(50) NULLABLE AFTER module,
  ADD COLUMN entity_id BIGINT NULLABLE AFTER entity_type;
```

### 4.2 Tabel yang SUDAH ADA — Tidak Diubah

| Tabel        | Status           | Catatan                                        |
| ------------ | ---------------- | ---------------------------------------------- |
| `users`      | ✅ Pertahankan   | Tambah index pada kolom `role`                 |
| `guru`       | ✅ Pertahankan   | Cek field `nama_pelajaran` vs `mata_pelajaran` |
| `kelas`      | ✅ Pertahankan   | Mungkin perlu `tingkat` (VII/VIII/IX) jika SMP |
| `kehadiran`  | ✅ Pertahankan   | Sudah ada index. Baik.                         |
| `audit_logs` | ⚠️ Minor cleanup | Hapus redundansi, tambah entity tracking       |

### 4.3 Urutan Jalankan Migrasi

```
1. _add_fields_to_guru_table          (non-breaking, nullable columns)
2. _create_siswa_table                (fresh table)
3. _create_kehadiran_siswa_table      (depends on siswa & kelas)
4. _update_audit_logs_standardize     (terakhir, setelah cek code)
```

---

## 5. Service Layer — Implementasi Prioritas Utama

### 5.1 `KehadiranService` — Ekstrak dari Controller

```php
<?php
// app/Services/Piket/KehadiranService.php

namespace App\Services\Piket;

use App\Models\Kehadiran;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class KehadiranService
{
    public function store(array $data): Kehadiran
    {
        $data['created_by'] = Auth::id();
        $kehadiran = Kehadiran::create($data);

        AuditLog::record(
            Auth::id(),
            'CREATE_KEHADIRAN',
            "Recorded attendance: {$data['status_kehadiran']} for kelas_id {$data['kelas_id']}",
            $data['kelas_id'],
            $data['tanggal']
        );

        return $kehadiran;
    }

    public function update(Kehadiran $kehadiran, array $data): Kehadiran
    {
        $kehadiran->update($data);

        AuditLog::record(
            Auth::id(),
            'UPDATE_KEHADIRAN',
            "Updated attendance for {$kehadiran->guru->nama_guru}",
            $kehadiran->kelas_id,
            $kehadiran->tanggal
        );

        return $kehadiran;
    }

    public function destroy(Kehadiran $kehadiran): void
    {
        $snapshot = $kehadiran->load('guru');
        $kehadiran->delete();

        AuditLog::record(
            Auth::id(),
            'DELETE_KEHADIRAN',
            "Deleted attendance for {$snapshot->guru->nama_guru}",
            $snapshot->kelas_id,
            $snapshot->tanggal
        );
    }
}
```

### 5.2 `RekapPerformaService` — BARU

```php
<?php
// app/Services/Rekap/RekapPerformaService.php

namespace App\Services\Rekap;

use App\Models\Guru;
use App\Models\Kehadiran;
use Illuminate\Support\Collection;

class RekapPerformaService
{
    /**
     * Hitung persentase kehadiran setiap guru dalam rentang tanggal
     */
    public function hitungRekap(?string $tanggalMulai, ?string $tanggalAkhir): Collection
    {
        $query = Guru::with(['kehadiran' => function ($q) use ($tanggalMulai, $tanggalAkhir) {
            if ($tanggalMulai && $tanggalAkhir) {
                $q->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir]);
            }
        }])->get();

        return $query->map(function ($guru) {
            $total     = $guru->kehadiran->count();
            $hadir     = $guru->kehadiran->where('status_kehadiran', 'Hadir')->count();
            $mendampingi = $guru->kehadiran->where('status_kehadiran', 'Mendampingi')->count();
            $tidakHadir = $guru->kehadiran->where('status_kehadiran', 'Tidak Hadir')->count();

            $persen = $total > 0 ? round((($hadir + $mendampingi) / $total) * 100, 1) : 0;

            return [
                'guru'         => $guru,
                'total'         => $total,
                'hadir'        => $hadir,
                'mendampingi'  => $mendampingi,
                'tidak_hadir'  => $tidakHadir,
                'persentase'   => $persen,
                'kategori'     => $this->kategori($persen),
            ];
        })->sortByDesc('persentase')->values();
    }

    private function kategori(float $persen): string
    {
        return match(true) {
            $persen >= 90   => 'Sangat Baik',
            $persen >= 75   => 'Baik',
            $persen >= 60   => 'Cukup',
            default         => 'Perlu Perhatian',
        };
    }
}
```

---

## 6. Routes — Pemisahan Per-Module

```php
// routes/web.php (BARU — hanya jadi loader)
<?php
require __DIR__.'/auth.php';
require __DIR__.'/piket.php';
require __DIR__.'/admin.php';
require __DIR__.'/rekap.php';
require __DIR__.'/siswa.php';
```

```php
// routes/piket.php
Route::middleware(['role:admin,manajemen_guru,sekretaris_kelas'])->prefix('piket')->name('piket.')->group(function () {
    Route::get('/create', [KehadiranController::class, 'create'])->name('create');
    Route::post('/', [KehadiranController::class, 'store'])->name('store');
    Route::put('/{kehadiran}', [KehadiranController::class, 'update'])->name('update');
    Route::delete('/{kehadiran}', [KehadiranController::class, 'destroy'])->name('destroy');
});

// routes/admin.php
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('users', UserController::class);
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit_logs');
});

// routes/rekap.php
Route::middleware(['role:admin,manajemen_guru'])->prefix('rekap')->name('rekap.')->group(function () {
    Route::get('/', [RekapController::class, 'index'])->name('index');
    Route::get('/export', [RekapController::class, 'export'])->name('export');
});

// routes/siswa.php
Route::middleware(['role:admin,manajemen_guru,sekretaris_kelas'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::resource('/', KehadiranSiswaController::class)->only(['index','create','store','update','destroy']);
});
```

---

## 7. Form Request Validation (Refactor dari Controller)

```php
// app/Http/Requests/Piket/StoreKehadiranRequest.php
class StoreKehadiranRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tanggal'          => 'required|date',
            'kelas_id'         => 'required|exists:kelas,id',
            'guru_id'          => 'required|exists:guru,id',
            'jam_ke'           => 'required|integer|min:1|max:12',
            'status_kehadiran' => 'required|in:Hadir,Mendampingi,Tidak Hadir',
            'status_tugas'     => 'required|in:Ada,Tidak Ada',
            'keterangan'       => 'nullable|string|max:255',
        ];
    }
}
```

---

## 8. Model Baru yang Diperlukan

### `Siswa` Model

```php
// app/Models/Siswa.php
class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = ['nis', 'nama_siswa', 'kelas_id', 'status'];

    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function kehadiran() { return $this->hasMany(KehadiranSiswa::class); }
}
```

### `KehadiranSiswa` Model

```php
// app/Models/KehadiranSiswa.php
class KehadiranSiswa extends Model
{
    protected $table = 'kehadiran_siswa';
    protected $fillable = ['tanggal','siswa_id','kelas_id','jam_ke','status','keterangan','created_by'];

    public function siswa()    { return $this->belongsTo(Siswa::class); }
    public function kelas()    { return $this->belongsTo(Kelas::class); }
    public function creator()  { return $this->belongsTo(User::class, 'created_by'); }
}
```

---

## 9. Roadmap Implementasi (Prioritas)

### Fase 1 — Stabilisasi (Lakukan Sekarang) ⚡

| Task                                                      | File              |
| --------------------------------------------------------- | ----------------- |
| Fix mismatch `nama_pelajaran` vs `mata_pelajaran` di Guru | Migration + Model |
| Ekstrak StoreKehadiranRequest dari KehadiranController    | Form Request      |
| Buat `KehadiranService` — pindahkan logic                 | Service Layer     |
| Pisah routes ke file terpisah                             | routes/\*.php     |

### Fase 2 — Fitur Baru (Sprint 1) 🚀

| Task                               | File                 |
| ---------------------------------- | -------------------- |
| Migration + Model `Siswa`          | database + Models    |
| Migration + Model `KehadiranSiswa` | database + Models    |
| CRUD Kehadiran Siswa               | Controller + Views   |
| Tambah CRUD Guru ke Admin panel    | Admin/GuruController |

### Fase 3 — Rekap & Laporan (Sprint 2) 📊

| Task                     | File                      |
| ------------------------ | ------------------------- |
| `RekapPerformaService`   | Services/Rekap            |
| `RekapController` + View | Controller + Views        |
| Export Excel rekap guru  | Maatwebsite/Laravel-Excel |
| Perkaya dashboard admin  | Admin widget              |

### Fase 4 — Polish & Hardening (Sprint 3) 🔒

| Task                                  | File                 |
| ------------------------------------- | -------------------- |
| `UserController` (admin manage users) | Admin/UserController |
| Cleanup AuditLog redundansi           | Migration            |
| Form Request untuk semua form         | Http/Requests/       |
| Unit test untuk Services              | tests/               |

---

## 10. File yang TIDAK Perlu Diubah

- `app/Http/Middleware/CheckRole.php` — sudah bagus
- `database/migrations/` yang sudah ada — JANGAN hapus/ubah
- `database/seeders/` yang sudah ada — pertahankan
- `.env`, `composer.json`, `vite.config.js`

---

## Ringkasan Arsitektur

```
┌─────────────────────────────────────────────────────┐
│                    ROUTES LAYER                      │
│  auth.php | piket.php | admin.php | rekap.php        │
└───────────────────┬─────────────────────────────────┘
                    │
┌───────────────────▼─────────────────────────────────┐
│                 MIDDLEWARE LAYER                     │
│          CheckRole | LogActivity                     │
└───────────────────┬─────────────────────────────────┘
                    │
┌───────────────────▼─────────────────────────────────┐
│               CONTROLLER LAYER                      │
│  Admin/ | Piket/ | Siswa/ | Rekap/ | Dashboard/     │
│  (Thin Controllers — hanya orchestration)            │
└───────────────────┬─────────────────────────────────┘
                    │
┌───────────────────▼─────────────────────────────────┐
│                SERVICE LAYER (BARU)                 │
│  KehadiranService | RekapPerformaService             │
│  KehadiranSiswaService | AuditService                │
└───────────────────┬─────────────────────────────────┘
                    │
┌───────────────────▼─────────────────────────────────┐
│                  MODEL LAYER                        │
│  User | Guru | Kelas | Kehadiran                     │
│  Siswa | KehadiranSiswa | AuditLog                   │
└───────────────────┬─────────────────────────────────┘
                    │
┌───────────────────▼─────────────────────────────────┐
│                 DATABASE (MySQL)                    │
│  users | guru | kelas | kehadiran                    │
│  siswa | kehadiran_siswa | audit_logs                │
└─────────────────────────────────────────────────────┘
```
