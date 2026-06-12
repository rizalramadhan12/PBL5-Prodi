<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model {
    protected $table = 'kurikulums';
    protected $fillable = ['kode_mk', 'nama_mk', 'sks', 'semester', 'kelompok'];
}
