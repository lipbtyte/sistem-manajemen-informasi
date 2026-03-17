<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('guru')->insert([
            ['kode_guru'=>'M.0','nama_guru'=>'H. Solihin, M.Pd','mata_pelajaran'=>'Matematika'],
            ['kode_guru'=>'P.1','nama_guru'=>'Jatnika Kussumah, S.Pd.','mata_pelajaran'=>'Pendidikan Pancasila'],
            ['kode_guru'=>'P.2','nama_guru'=>'Subekti, S.Pd.','mata_pelajaran'=>'Pendidikan Pancasila'],
            ['kode_guru'=>'A.1','nama_guru'=>'Dra. Hj. Dedeh Faridah','mata_pelajaran'=>'Pendidikan Agama Islam'],
            ['kode_guru'=>'A.2','nama_guru'=>'M. Firman Solih, S.Pd.I','mata_pelajaran'=>'Pendidikan Agama Islam'],
            ['kode_guru'=>'A.3','nama_guru'=>'Robby Adityas Jurgen, S.Pd.','mata_pelajaran'=>'Pendidikan Agama Islam'],
            ['kode_guru'=>'Id.1','nama_guru'=>'Lilis Daryani, S.Pd.','mata_pelajaran'=>'Bahasa Indonesia'],
            ['kode_guru'=>'Id.2','nama_guru'=>'Indriana Muliyanti, S.Pd.','mata_pelajaran'=>'Bahasa Indonesia'],
            ['kode_guru'=>'Id.3','nama_guru'=>'Lies Widiawaty, M.Pd.','mata_pelajaran'=>'Bahasa Indonesia'],
            ['kode_guru'=>'Id.4','nama_guru'=>'Mia Nadeillya, S.S.','mata_pelajaran'=>'Bahasa Indonesia'],
            ['kode_guru'=>'Jr','nama_guru'=>'Dra. Hj. Keni Suarnia K.','mata_pelajaran'=>'Bahasa Jerman'],
            ['kode_guru'=>'S.1','nama_guru'=>'Hj. Sri Tresnaningsih, S.Pd.','mata_pelajaran'=>'Sejarah'],
            ['kode_guru'=>'S.2','nama_guru'=>'Purwanto, S.Pd.','mata_pelajaran'=>'Sejarah'],
            ['kode_guru'=>'S.3','nama_guru'=>'Dra. Hj. Arum Imanurodiah','mata_pelajaran'=>'Sejarah'],
            ['kode_guru'=>'Ig.1','nama_guru'=>'Dra. Lilis Nursita','mata_pelajaran'=>'Bahasa Inggris'],
            ['kode_guru'=>'Ig.2','nama_guru'=>'Puji Rahayuningsih, S.Pd.','mata_pelajaran'=>'Bahasa Inggris (Lanjut)'],
            ['kode_guru'=>'Ig.3','nama_guru'=>'Iis Sabiah, S.I.Kom., S.Pd., M.Hum.','mata_pelajaran'=>'Bahasa Inggris'],
            ['kode_guru'=>'Ig.4','nama_guru'=>'Heni Gusnaeni, S.B.','mata_pelajaran'=>'Bahasa Inggris'],
            ['kode_guru'=>'O.1','nama_guru'=>'Didin Rahmat, M.Pd.','mata_pelajaran'=>'Penjaskes'],
            ['kode_guru'=>'O.2','nama_guru'=>'Drs. Toni Kurniawan, M.Pd.','mata_pelajaran'=>'Penjaskes'],
            ['kode_guru'=>'O.3','nama_guru'=>'Rita Cahyati Rachmat, S.Pd.','mata_pelajaran'=>'Penjaskes'],
            ['kode_guru'=>'M.1','nama_guru'=>'H. Syahrudin Ali R, S.Pd.','mata_pelajaran'=>'Matematika'],
            ['kode_guru'=>'M.2','nama_guru'=>'Hj. Euis Istianah, M.Pd.','mata_pelajaran'=>'Matematika'],
            ['kode_guru'=>'M.3','nama_guru'=>'Yoseph Harismijaya, S.Pd.','mata_pelajaran'=>'Matematika'],
            ['kode_guru'=>'M.4','nama_guru'=>'Djatmiko, M.Pd.','mata_pelajaran'=>'Matematika'],
            ['kode_guru'=>'M.5','nama_guru'=>'Drs. Dodo Juanda','mata_pelajaran'=>'Matematika'],
            ['kode_guru'=>'F.1','nama_guru'=>'Nani Dahliani, S.Pd.','mata_pelajaran'=>'Fisika'],
            ['kode_guru'=>'F.2','nama_guru'=>'Tedy Sukamto, M.Pd.','mata_pelajaran'=>'Fisika'],
            ['kode_guru'=>'F.3','nama_guru'=>'Cuncun Cahyadi, S.Si, M.M.','mata_pelajaran'=>'Fisika'],
            ['kode_guru'=>'K.1','nama_guru'=>'Hj. Iis Sutji R, M.P.Kim','mata_pelajaran'=>'Kimia'],
            ['kode_guru'=>'K.2','nama_guru'=>'Hj. Ine Juliani, M.Pd.','mata_pelajaran'=>'Kimia'],
            ['kode_guru'=>'K.3','nama_guru'=>'Dra. Tri Sulistyowati','mata_pelajaran'=>'Kimia'],
            ['kode_guru'=>'B.1','nama_guru'=>'Momo Suratma, S.Pd.','mata_pelajaran'=>'Biologi'],
            ['kode_guru'=>'B.2','nama_guru'=>'H. Suyono, S.Pd.','mata_pelajaran'=>'Biologi'],
            ['kode_guru'=>'B.3','nama_guru'=>'Maman Adetiawarman, S.Pd.','mata_pelajaran'=>'Biologi'],
            ['kode_guru'=>'Sos.1','nama_guru'=>'Dra. Garnita Kusumawaty','mata_pelajaran'=>'Sosiologi'],
            ['kode_guru'=>'Sos.2','nama_guru'=>'Drs. Agus Soemantri','mata_pelajaran'=>'Sosiologi'],
            ['kode_guru'=>'E.1','nama_guru'=>'Maftuhah, S.E., M.M.','mata_pelajaran'=>'Ekonomi'],
            ['kode_guru'=>'E.2','nama_guru'=>'Riany Febrianita, S.Pd.','mata_pelajaran'=>'Ekonomi'],
            ['kode_guru'=>'E.3','nama_guru'=>'Deatri Nurulita, S.Pd.','mata_pelajaran'=>'Ekonomi'],
            ['kode_guru'=>'Gf.1','nama_guru'=>'Lina Herlina A, S.Pd.','mata_pelajaran'=>'Geografi'],
            ['kode_guru'=>'Gf.2','nama_guru'=>'Janu Eko Herwanto, S.Pd.','mata_pelajaran'=>'Geografi'],
            ['kode_guru'=>'SM.1','nama_guru'=>'Laksmitha Dewi N Q, S.Pd.','mata_pelajaran'=>'Seni Musik'],
            ['kode_guru'=>'SR.1','nama_guru'=>'Mahmud Nasrullah, S.Pd.','mata_pelajaran'=>'Seni Rupa'],
            ['kode_guru'=>'Sd.1','nama_guru'=>'Pungky Dewantari, M.Pd.','mata_pelajaran'=>'Bahasa Sunda'],
            ['kode_guru'=>'Sd.2','nama_guru'=>'Syifa Nurafifa, M.Pd.','mata_pelajaran'=>'Bahasa Sunda'],
            ['kode_guru'=>'PK.1','nama_guru'=>'I. Ketut Rizky, S.Sn.','mata_pelajaran'=>'PKWU'],
            ['kode_guru'=>'PK.3','nama_guru'=>'Cecep MA Sugandhi, S.Pd.','mata_pelajaran'=>'PKWU'],
            ['kode_guru'=>'IF.1','nama_guru'=>'Lia Risniawati, S.Pd.','mata_pelajaran'=>'Informatika'],
            ['kode_guru'=>'IF.2','nama_guru'=>'Evan Yosua Paruli Manurung, S.Pd.','mata_pelajaran'=>'Informatika'],
            ['kode_guru'=>'BK.1','nama_guru'=>'Rahma Hartini, S.Psi.','mata_pelajaran'=>'Bimbingan Konseling'],
            ['kode_guru'=>'BK.2','nama_guru'=>'Succy Ayu Pertiwi, S.Sos.','mata_pelajaran'=>'Bimbingan Konseling'],
            ['kode_guru'=>'BK.3','nama_guru'=>'Aditia Asa, S.Pd.','mata_pelajaran'=>'Bimbingan Konseling'],
            ['kode_guru'=>'K.4','nama_guru'=>'Tesa Maria Anggraeni, S.Pd.','mata_pelajaran'=>'Kimia'],
            ['kode_guru'=>'PK.4','nama_guru'=>'Vanni Hadiani, S.Pd.','mata_pelajaran'=>'PKWU'],
        ]);
    }
}
