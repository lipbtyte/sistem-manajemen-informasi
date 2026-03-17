<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SekretarisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            'X' => 'sepuluh',
            'XI' => 'sebelas',
            'XII' => 'duabelas'
        ];

        $numbers = [
            1 => 'satu',
            2 => 'dua',
            3 => 'tiga',
            4 => 'empat',
            5 => 'lima',
            6 => 'enam',
            7 => 'tujuh',
            8 => 'delapan',
            9 => 'sembilan'
        ];

        foreach ($levels as $levelCode => $levelToken) {
            foreach ($numbers as $numberDigit => $numberToken) {
                $className = "{$levelCode}-{$numberDigit}";
                $token = "{$levelToken}{$numberToken}";
                
                // 1. Ensure Kelas exists
                $kelas = \App\Models\Kelas::firstOrCreate(['nama_kelas' => $className]);

                // 2. Create User
                \App\Models\User::firstOrCreate(
                    ['email' => "{$token}@school.test"],
                    [
                        'name' => "Sekretaris {$className}",
                        'password' => \Illuminate\Support\Facades\Hash::make($token),
                        'role' => 'sekretaris_kelas',
                        'kelas_id' => $kelas->id,
                    ]
                );
            }
        }
    }
}
