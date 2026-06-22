<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kitab extends Model
{
    protected $fillable = [
        'nama_kitab',
        'file_asli',
        'file_hasil',
    ];

    protected $casts = [
        'file_hasil' => 'array',
    ];
}