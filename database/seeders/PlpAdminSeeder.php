<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlpAdmin;

class PlpAdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Dody Purwanto, SP',           'jabatan' => 'Pranata Laboratorium Pendidikan', 'kategori' => 'plp',   'urutan' => 1],
            ['nama' => 'Rindawati, S.Hut',             'jabatan' => 'Pranata Laboratorium Pendidikan', 'kategori' => 'plp',   'urutan' => 2],
            ['nama' => 'Silvia Darmans, SP., MP',      'jabatan' => 'Pranata Laboratorium Pendidikan', 'kategori' => 'plp',   'urutan' => 3],
            ['nama' => 'Supriono, SP.',                 'jabatan' => 'Pranata Laboratorium Pendidikan', 'kategori' => 'plp',   'urutan' => 4],
            ['nama' => 'Thresia Adi Susanti, SP',      'jabatan' => 'Pranata Laboratorium Pendidikan', 'kategori' => 'plp',   'urutan' => 5],
            ['nama' => 'Yuliana Sabarina Lewar, S.TP', 'jabatan' => 'Pranata Laboratorium Pendidikan', 'kategori' => 'plp',   'urutan' => 6],
            ['nama' => 'Hairul Anwar',                  'jabatan' => 'Administrasi',                    'kategori' => 'admin', 'urutan' => 1],
            ['nama' => 'Wa Ode Nurwiana, S.Tr.Kom',   'jabatan' => 'Administrasi',                    'kategori' => 'admin', 'urutan' => 2],
        ];
        foreach ($data as $d) {
            PlpAdmin::create($d);
        }
    }
}
