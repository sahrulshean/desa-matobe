<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BansosDesa extends Model
{
    protected $table = 'bansos_desas';

    protected $fillable = [
        'nama_program',
        'slug',
        'kategori',
        'dusun',
        'sumber_dana',
        'tahun',
        'jumlah_penerima',
        'deskripsi',
        'status',
    ];
}