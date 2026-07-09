<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apbdesa extends Model
{
    protected $table = 'apbdesas';

    protected $fillable = [
        'tahun',
        'jenis',
        'kategori',
        'uraian',
        'anggaran',
        'realisasi',
        'keterangan',
    ];

    public function getSisaAttribute()
    {
        return $this->anggaran - $this->realisasi;
    }

    public function getPersentaseAttribute()
    {
        if ($this->anggaran <= 0) {
            return 0;
        }

        return round(($this->realisasi / $this->anggaran) * 100, 2);
    }
}