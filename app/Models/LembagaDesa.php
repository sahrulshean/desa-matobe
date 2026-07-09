<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LembagaDesa extends Model
{
    protected $table = 'lembaga_desas';

    protected $fillable = [
        'nama_lembaga',
        'slug',
        'kategori',
        'ketua',
        'kontak',
        'alamat',
        'deskripsi',
        'status',
    ];
}