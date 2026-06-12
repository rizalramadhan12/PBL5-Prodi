<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontenStatis extends Model
{
    protected $table = 'konten_statis';
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, string $default = ''): string
    {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }
}
