<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StuntingDesa extends Model
{
    protected $table = 'stunting_desas';

    protected $fillable = [
        'judul',
        'slug',
        'dusun',
        'tahun',
        'jumlah_balita_diperiksa',
        'jumlah_balita_normal',
        'jumlah_balita_berisiko',
        'jumlah_balita_stunting',
        'keterangan',
        'status',
    ];

    public function getPersentaseStuntingAttribute()
    {
        if ($this->jumlah_balita_diperiksa <= 0) {
            return 0;
        }

        return round(($this->jumlah_balita_stunting / $this->jumlah_balita_diperiksa) * 100, 2);
    }
}