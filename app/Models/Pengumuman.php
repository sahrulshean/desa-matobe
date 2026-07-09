<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'status',
        'tanggal_publish',
    ];

    protected $casts = [
        'tanggal_publish' => 'datetime',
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

    public function getTanggalFormatAttribute(): string
    {
        if ($this->tanggal_publish) {
            return $this->tanggal_publish->format('d M Y');
        }

        return $this->created_at ? $this->created_at->format('d M Y') : '-';
    }
}