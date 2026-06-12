<?php
use App\Models\Alasan;
use Illuminate\Database\Seeder;

class AlasanSeeder extends Seeder
{
    public function run()
    {
        Alasan::create([
            'judul' => 'Kenapa Memilih Prodi Ini?',
            'deskripsi' => 'Karena kurikulumnya selalu update dan dosennya berpengalaman.',
        ]);

        Alasan::create([
            'judul' => 'Lulusan Mudah Bekerja',
            'deskripsi' => 'Banyak alumni sudah bekerja di perusahaan teknologi besar.',
        ]);
    }
}
