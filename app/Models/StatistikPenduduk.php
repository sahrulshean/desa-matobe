<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatistikPenduduk extends Model
{
    protected $table = 'statistik_penduduks';

    protected $fillable = [
        'tahun',
        'kategori',
        'label',
        'jumlah',
        'jumlah_penduduk',
        'jumlah_kk',
        'laki_laki',
        'perempuan',
        'usia_0_17',
        'usia_18_55',
        'usia_56_keatas',
        'keterangan',
    ];
}