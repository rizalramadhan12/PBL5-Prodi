<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model {
    protected $table = 'beasiswas';
    protected $fillable = ['nama_beasiswa', 'penyelenggara', 'deskripsi', 'persyaratan', 'batas_pendaftaran', 'link_pendaftaran', 'aktif'];
    protected $casts = ['batas_pendaftaran' => 'date', 'aktif' => 'boolean'];
}
