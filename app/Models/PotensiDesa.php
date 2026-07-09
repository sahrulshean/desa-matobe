<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PotensiDesa extends Model
{
    protected $table = 'potensi_desas';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'deskripsi',
        'gambar',
        'status',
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
            return asset('uploads/potensi/' . $this->gambar);
        }

        return asset('images/default-potensi.jpg');
    }
}