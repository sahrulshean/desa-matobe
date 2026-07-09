<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getSettings(): array
    {
        $default = [
            'nama_desa' => 'Desa Matobe',
            'kecamatan' => 'Sipora Selatan',
            'kabupaten' => 'Kepulauan Mentawai',
            'provinsi' => 'Sumatera Barat',
            'alamat' => 'Desa Matobe, Kecamatan Sipora Selatan, Kabupaten Kepulauan Mentawai, Sumatera Barat',
            'email' => 'desamatobe@gmail.com',
            'nomor_hp' => '08xxxxxxxxxx',
            'judul_hero' => 'Website Sistem Informasi Desa Matobe',
            'deskripsi_hero' => 'Portal informasi resmi Desa Matobe yang menyajikan profil desa, data kependudukan, berita, pengumuman, layanan, potensi desa, galeri, pengaduan masyarakat, dan transparansi pembangunan.',
            'link_maps' => '',
        ];

        $settings = self::pluck('value', 'key')->toArray();

        return array_merge($default, $settings);
    }
}