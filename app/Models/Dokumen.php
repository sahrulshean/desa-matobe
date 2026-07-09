<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dokumen extends Model
{
    protected $table = 'dokumens';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'deskripsi',
        'file',
        'jumlah_download',
        'status',
    ];

    public function getFileUrlAttribute()
    {
        return $this->file ? Storage::url($this->file) : null;
    }
}