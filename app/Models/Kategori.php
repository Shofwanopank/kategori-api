<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Nama kolom yang boleh diisi lewat mass assignment
    protected $fillable = [
        'nama',
        'deskripsi',
    ];
}
