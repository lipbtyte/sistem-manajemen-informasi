<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    /**
     * Otomatis log saat baris data baru dibuat.
     */
    public function created(Model $model)
    {
        $this->logActivity($model, 'INSERT', 'Menambahkan data baru');
    }

    /**
     * Otomatis log saat data diperbarui.
     */
    public function updated(Model $model)
    {
        // Hanya log jika ada perubahan data asli
        if ($model->wasChanged()) {
            $changes = $model->getChanges();
            unset($changes['updated_at']); // Abaikan timestamp
            
            $this->logActivity($model, 'UPDATE', 'Mengubah data: ' . json_encode($changes));
        }
    }

    /**
     * Otomatis log saat data dihapus.
     */
    public function deleted(Model $model)
    {
        $this->logActivity($model, 'DELETE', 'Menghapus data');
    }

    /**
     * Helper untuk merekam ke database.
     */
    protected function logActivity(Model $model, string $aksi, string $desc)
    {
        if (Auth::check()) {
            AuditLog::record(
                Auth::id(),
                $aksi,
                $desc,
                class_basename($model), // Mengambil nama Model sebagai Module
                get_class($model),
                $model->id
            );
        }
    }
}
