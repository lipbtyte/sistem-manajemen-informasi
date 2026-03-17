<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            ['nama_kelas'=>'X-1'],['nama_kelas'=>'X-2'],['nama_kelas'=>'X-3'],
            ['nama_kelas'=>'X-4'],['nama_kelas'=>'X-5'],['nama_kelas'=>'X-6'],
            ['nama_kelas'=>'X-7'],['nama_kelas'=>'X-8'],['nama_kelas'=>'X-9'],
            ['nama_kelas'=>'XI-1'],['nama_kelas'=>'XI-2'],['nama_kelas'=>'XI-3'],
            ['nama_kelas'=>'XI-4'],['nama_kelas'=>'XI-5'],['nama_kelas'=>'XI-6'],
            ['nama_kelas'=>'XI-7'],['nama_kelas'=>'XI-8'],['nama_kelas'=>'XI-9'],
            ['nama_kelas'=>'XII-1'],['nama_kelas'=>'XII-2'],['nama_kelas'=>'XII-3'],
            ['nama_kelas'=>'XII-4'],['nama_kelas'=>'XII-5'],['nama_kelas'=>'XII-6'],
            ['nama_kelas'=>'XII-7'],['nama_kelas'=>'XII-8'],['nama_kelas'=>'XII-9'],
        ]);
    }
}
