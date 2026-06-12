<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestasiMahasiswa extends Model
{
    protected $table = 'prestasi_mahasiswas';

    protected $fillable = [
        'nama_mahasiswa',
        'judul_prestasi',
        'tingkat',
        'penghargaan',
        'tahun',
        'penyelenggara',
        'image',
    ];
}