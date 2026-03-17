<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
    ['email' => 'admin@school.test'],
    [
        'name' => 'Admin',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]
);

DB::table('users')->updateOrInsert(
    ['email' => 'mg@school.test'],
    [
        'name' => 'Manajemen Guru',
        'password' => Hash::make('password'),
        'role' => 'manajemen_guru',
        'created_at' => now(),
        'updated_at' => now(),
    ]
);

DB::table('users')->updateOrInsert(
    ['email' => 'sekretaris@school.test'],
    [
        'name' => 'Sekretaris Kelas',
        'password' => Hash::make('password'),
        'role' => 'sekretaris_kelas',
        'created_at' => now(),
        'updated_at' => now(),
    ]
);

DB::table('users')->updateOrInsert(
    ['email' => 'viewer@school.test'],
    [
        'name' => 'Viewer Only',
        'password' => Hash::make('password'),
        'role' => 'viewer',
        'created_at' => now(),
        'updated_at' => now(),
    ]
);
    }
}
