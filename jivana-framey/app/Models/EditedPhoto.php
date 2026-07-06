<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditedPhoto extends Model
{
    protected $fillable = [
        'user_id',
        'frame_id',
        'image'
    ];
}