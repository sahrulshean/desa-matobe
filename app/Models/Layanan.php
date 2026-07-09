<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'persyaratan',
        'waktu_layanan',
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
}