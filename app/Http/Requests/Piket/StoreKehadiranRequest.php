<?php

namespace App\Http\Requests\Piket;

use Illuminate\Foundation\Http\FormRequest;

class StoreKehadiranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Izin diberikan jika user sudah login (role dicek di middleware)
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'tanggal'          => 'required|date',
            'kelas_id'         => 'required|exists:kelas,id',
            'guru_id'          => 'required|exists:guru,id',
            'jam_ke'           => 'required|integer|min:0|max:12',
            'lama_jam'         => 'required|integer|min:1|max:4', // v2.3 — Lama JP (1-4)
            'status_kehadiran' => 'required|in:Hadir,Mendampingi,Tidak Hadir',
            'status_tugas'     => 'required|in:Ada,Tidak Ada',
            'keterangan'       => 'nullable|string|max:255',
        ];
    }

    /**
     * Custom messages for validation.
     */
    public function messages(): array
    {
        return [
            'guru_id.required'      => 'Nama guru harus dipilih.',
            'kelas_id.required'     => 'Kelas harus dipilih.',
            'jam_ke.required'       => 'Jam ke berapa harus diisi.',
            'lama_jam.required'     => 'Lama jam pelajaran harus diisi.',
            'lama_jam.min'          => 'Lama jam pelajaran minimal 1 JP.',
            'lama_jam.max'          => 'Lama jam pelajaran maksimal 4 JP.',
            'status_kehadiran.in'   => 'Status kehadiran tidak valid.',
        ];
    }
}
