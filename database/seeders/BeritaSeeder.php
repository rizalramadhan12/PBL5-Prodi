<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    public function run()
    {
        Berita::create([
            'judul' => 'Pengumuman Wisuda',
            'isi' => 'Wisuda akan dilaksanakan pada tanggal 25 Juni 2025.',
            'penulis' => 'Admin Prodi'
        ]);
    }
}
