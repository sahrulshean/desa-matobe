<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $table = 'beritas';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'gambar',
        'penulis',
        'status',
        'views',
        'tanggal_publish',
    ];

    protected $casts = [
        'tanggal_publish' => 'datetime',
        'views' => 'integer',
    ];

    public static function buatSlug(string $judul, ?int $ignoreId = null): string
    {
        $slug = Str::slug($judul);
        $slugAsli = $slug;
        $nomor = 1;

        while (
            self::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $slugAsli . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            return asset('uploads/berita/' . $this->gambar);
        }

        return asset('images/default-berita.jpg');
    }

    public function getTanggalFormatAttribute(): string
    {
        if ($this->tanggal_publish) {
            return $this->tanggal_publish->format('d M Y');
        }

        return $this->created_at ? $this->created_at->format('d M Y') : '-';
    }
}