<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Mujibu Rahman, S.TP., M.Si.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 1],
            ['nama' => 'Dr. Andi Lisnawati, SP., M.Si.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 2],
            ['nama' => 'Anis Syauqi, S.TP., M.Sc', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 3],
            ['nama' => 'Ahmad Zamroni, S.Hut., MP.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 4],
            ['nama' => 'Muh. Yamin, S.TP., M.Si.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 5],
            ['nama' => 'Dr. Farida Aryani, S.Hut., MP.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 6],
            ['nama' => 'Dr. Netty Maria Naibaho, S.TP., MP, M.Sc.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 7],
            ['nama' => 'Dr. Rudito, S.TP., MP.', 'bidang_keahlian' => 'Teknologi Hasil Perkebunan', 'urutan' => 8],
        ];
        foreach ($data as $d) {
            Dosen::create($d);
        }
    }
}
