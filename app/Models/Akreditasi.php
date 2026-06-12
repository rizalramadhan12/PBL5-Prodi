<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Akreditasi extends Model {
    protected $table = 'akreditasis';
    protected $fillable = ['nama_lembaga', 'nilai', 'tahun', 'berlaku_sampai', 'sertifikat'];
    protected $casts = ['berlaku_sampai' => 'date'];
}
