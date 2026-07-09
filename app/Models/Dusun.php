<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dusun extends Model
{
    protected $table = 'dusuns';

    protected $fillable = [
        'nama_dusun',
        'kepala_dusun',
        'jumlah_penduduk',
        'jumlah_kk',
        'laki_laki',
        'perempuan',
        'deskripsi',
        'urutan',
    ];
}