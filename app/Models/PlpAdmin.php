<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlpAdmin extends Model
{
    protected $table = 'plp_admins';
    protected $fillable = ['nama', 'nip', 'image', 'kategori', 'urutan'];
}
