<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembangunanDesa extends Model
{
    protected $table = 'pembangunan_desas';

    protected $fillable = [
        'nama_kegiatan',
        'slug',
        'lokasi',
        'sumber_dana',
        'tahun',
        'nilai_anggaran',
        'nilai_realisasi',
        'progres',
        'status_pembangunan',
        'deskripsi',
        'status',
    ];

    public function getSisaAnggaranAttribute()
    {
        return $this->nilai_anggaran - $this->nilai_realisasi;
    }

    public function getPersentaseRealisasiAttribute()
    {
        if ($this->nilai_anggaran <= 0) {
            return 0;
        }

        return round(($this->nilai_realisasi / $this->nilai_anggaran) * 100, 2);
    }
}