<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gelato extends Model
{
    protected $fillable = [
        'gambar',
        'nama_gelato',
        'komposisi',
        'harga',
        'kategori',
    ];
}
