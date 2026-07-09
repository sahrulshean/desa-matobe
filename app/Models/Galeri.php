<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeris';

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
        'tanggal_kegiatan',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            return asset('uploads/galeri/' . $this->gambar);
        }

        return asset('images/default-galeri.jpg');
    }

    public function getTanggalFormatAttribute(): string
    {
        if ($this->tanggal_kegiatan) {
            return $this->tanggal_kegiatan->format('d M Y');
        }

        return '-';
    }
}