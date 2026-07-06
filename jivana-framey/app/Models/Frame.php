<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    protected $fillable = [
        'nama_frame',
        'kategori',
        'gambar',
        'deskripsi',

        'photo_x',
        'photo_y',
        'photo_width',
        'photo_height',
    ];
}