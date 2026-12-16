<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportsField extends Model
{
    protected $fillable = [
        'nama_lapangan',
        'gambar',
        'jenis',
        'lokasi',
        'kondisi',
        'deskripsi',
    ];
}
