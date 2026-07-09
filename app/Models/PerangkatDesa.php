<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerangkatDesa extends Model
{
    protected $table = 'perangkat_desas';

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'deskripsi',
        'urutan',
    ];

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('uploads/perangkat/' . $this->foto);
        }

        return asset('images/default-user.png');
    }
}