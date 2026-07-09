<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduans';

    protected $fillable = [
        'nama',
        'email',
        'nomor_hp',
        'judul',
        'isi',
        'isi_pengaduan',
        'status',
        'tanggapan',
    ];
}