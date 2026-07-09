<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $site = [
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

            try {
                if (Schema::hasTable('site_settings')) {
                    $databaseSettings = SiteSetting::pluck('value', 'key')->toArray();
                    $site = array_merge($site, $databaseSettings);
                }
            } catch (\Throwable $e) {
                //
            }

            $view->with('site', $site);
        });
    }
}