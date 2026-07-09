<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        /*
        |--------------------------------------------------------------------------
        | Admin User
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('users')) {
            $userData = [
                'name' => 'Admin Desa Matobe',
                'email' => 'admin@matobe.test',
                'password' => Hash::make('admin12345'),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (Schema::hasColumn('users', 'role')) {
                $userData['role'] = 'admin';
            }

            DB::table('users')->updateOrInsert(
                ['email' => 'admin@matobe.test'],
                $this->filterColumns('users', $userData)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pengaturan Website
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('site_settings')) {
            $settings = [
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

            foreach ($settings as $key => $value) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => $key],
                    $this->filterColumns('site_settings', [
                        'key' => $key,
                        'value' => $value,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Profil Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('profil_desas')) {
            $profils = [
                [
                    'judul' => 'Sejarah Desa',
                    'slug' => 'sejarah-desa',
                    'isi' => 'Desa Matobe merupakan salah satu desa di Kecamatan Sipora Selatan, Kabupaten Kepulauan Mentawai, Sumatera Barat. Desa ini memiliki potensi alam, budaya, dan kehidupan masyarakat yang kuat dalam menjaga nilai gotong royong.',
                    'status' => 'published',
                ],
                [
                    'judul' => 'Visi Misi',
                    'slug' => 'visi-misi',
                    'isi' => 'Visi Desa Matobe adalah mewujudkan desa yang maju, mandiri, transparan, dan sejahtera. Misi desa meliputi peningkatan pelayanan publik, penguatan ekonomi masyarakat, pembangunan infrastruktur, serta pengelolaan informasi desa secara terbuka.',
                    'status' => 'published',
                ],
                [
                    'judul' => 'Profil Desa Matobe',
                    'slug' => 'profil-desa-matobe',
                    'isi' => 'Desa Matobe memiliki karakter wilayah kepulauan dengan masyarakat yang hidup dari sektor pertanian, perikanan, UMKM, dan kegiatan sosial budaya desa.',
                    'status' => 'published',
                ],
            ];

            foreach ($profils as $profil) {
                DB::table('profil_desas')->updateOrInsert(
                    ['slug' => $profil['slug']],
                    $this->filterColumns('profil_desas', array_merge($profil, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]))
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Data 12 Dusun
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('dusuns')) {
            $dusuns = [
                'Dusun Matobe',
                'Dusun Rokot',
                'Dusun Berkat',
                'Dusun Makmur',
                'Dusun Sejahtera',
                'Dusun Maju',
                'Dusun Baru',
                'Dusun Suka Damai',
                'Dusun Harapan',
                'Dusun Jaya',
                'Dusun Sinar',
                'Dusun Bersatu',
            ];

            foreach ($dusuns as $index => $namaDusun) {
                $urutan = $index + 1;

                DB::table('dusuns')->updateOrInsert(
                    ['nama_dusun' => $namaDusun],
                    $this->filterColumns('dusuns', [
                        'nama_dusun' => $namaDusun,
                        'kepala_dusun' => 'Kepala ' . $namaDusun,
                        'jumlah_penduduk' => 180 + ($urutan * 12),
                        'jumlah_kk' => 45 + ($urutan * 3),
                        'laki_laki' => 90 + ($urutan * 6),
                        'perempuan' => 90 + ($urutan * 6),
                        'deskripsi' => $namaDusun . ' merupakan bagian dari wilayah administratif Desa Matobe.',
                        'urutan' => $urutan,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Perangkat Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('perangkat_desas')) {
            $perangkats = [
                ['nama' => 'Kepala Desa Matobe', 'jabatan' => 'Kepala Desa', 'urutan' => 1],
                ['nama' => 'Sekretaris Desa', 'jabatan' => 'Sekretaris Desa', 'urutan' => 2],
                ['nama' => 'Kaur Keuangan', 'jabatan' => 'Kaur Keuangan', 'urutan' => 3],
                ['nama' => 'Kaur Umum', 'jabatan' => 'Kaur Umum dan Perencanaan', 'urutan' => 4],
                ['nama' => 'Kasi Pemerintahan', 'jabatan' => 'Kasi Pemerintahan', 'urutan' => 5],
                ['nama' => 'Kasi Kesejahteraan', 'jabatan' => 'Kasi Kesejahteraan', 'urutan' => 6],
            ];

            foreach ($perangkats as $perangkat) {
                DB::table('perangkat_desas')->updateOrInsert(
                    ['jabatan' => $perangkat['jabatan']],
                    $this->filterColumns('perangkat_desas', array_merge($perangkat, [
                        'foto' => null,
                        'deskripsi' => 'Perangkat desa yang bertugas membantu penyelenggaraan pemerintahan Desa Matobe.',
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]))
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Berita Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('beritas')) {
            $beritas = [
                'Pemerintah Desa Matobe Gelar Musyawarah Desa',
                'Kegiatan Gotong Royong Bersama Masyarakat Desa Matobe',
                'Peningkatan Layanan Administrasi Desa Melalui Website Desa',
            ];

            foreach ($beritas as $judul) {
                $slug = Str::slug($judul);

                DB::table('beritas')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('beritas', [
                        'judul' => $judul,
                        'slug' => $slug,
                        'isi' => 'Kegiatan ini menjadi bagian dari upaya Pemerintah Desa Matobe dalam meningkatkan pelayanan, partisipasi masyarakat, dan keterbukaan informasi desa.',
                        'gambar' => null,
                        'status' => 'published',
                        'views' => 0,
                        'tanggal_publish' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Pengumuman
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('pengumumans')) {
            $pengumumans = [
                'Pengumuman Pelayanan Administrasi Desa',
                'Jadwal Musyawarah Desa Matobe',
                'Informasi Pendataan Bantuan Sosial',
            ];

            foreach ($pengumumans as $judul) {
                $slug = Str::slug($judul);

                DB::table('pengumumans')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('pengumumans', [
                        'judul' => $judul,
                        'slug' => $slug,
                        'isi' => 'Pengumuman ini disampaikan kepada seluruh masyarakat Desa Matobe agar dapat diketahui dan dilaksanakan sebagaimana mestinya.',
                        'status' => 'published',
                        'tanggal_publish' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Agenda Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('agendas')) {
            $agendas = [
                [
                    'judul' => 'Musyawarah Desa',
                    'lokasi' => 'Kantor Desa Matobe',
                    'tanggal_mulai' => now()->addDays(7)->toDateString(),
                ],
                [
                    'judul' => 'Gotong Royong Desa',
                    'lokasi' => 'Lingkungan Desa Matobe',
                    'tanggal_mulai' => now()->addDays(14)->toDateString(),
                ],
            ];

            foreach ($agendas as $agenda) {
                $slug = Str::slug($agenda['judul']);

                DB::table('agendas')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('agendas', [
                        'judul' => $agenda['judul'],
                        'slug' => $slug,
                        'deskripsi' => 'Agenda kegiatan desa yang melibatkan pemerintah desa dan masyarakat.',
                        'lokasi' => $agenda['lokasi'],
                        'tanggal_mulai' => $agenda['tanggal_mulai'],
                        'tanggal_selesai' => null,
                        'waktu_mulai' => '09:00:00',
                        'waktu_selesai' => '12:00:00',
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Potensi Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('potensi_desas')) {
            $potensis = [
                ['judul' => 'Potensi Perikanan Desa Matobe', 'kategori' => 'Ekonomi'],
                ['judul' => 'Potensi Wisata Alam Desa Matobe', 'kategori' => 'Wisata'],
                ['judul' => 'Potensi Budaya Masyarakat Mentawai', 'kategori' => 'Budaya'],
                ['judul' => 'UMKM Masyarakat Desa Matobe', 'kategori' => 'UMKM'],
            ];

            foreach ($potensis as $potensi) {
                $slug = Str::slug($potensi['judul']);

                DB::table('potensi_desas')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('potensi_desas', [
                        'judul' => $potensi['judul'],
                        'slug' => $slug,
                        'kategori' => $potensi['kategori'],
                        'deskripsi' => 'Potensi ini menjadi salah satu kekuatan Desa Matobe yang dapat dikembangkan untuk kesejahteraan masyarakat.',
                        'gambar' => null,
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Layanan Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('layanans')) {
            $layanans = [
                'Surat Keterangan Domisili',
                'Surat Keterangan Tidak Mampu',
                'Surat Pengantar KTP',
                'Surat Pengantar Kartu Keluarga',
            ];

            foreach ($layanans as $judul) {
                $slug = Str::slug($judul);

                DB::table('layanans')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('layanans', [
                        'judul' => $judul,
                        'slug' => $slug,
                        'deskripsi' => 'Layanan administrasi desa untuk membantu kebutuhan dokumen masyarakat Desa Matobe.',
                        'persyaratan' => "1. Fotokopi KTP\n2. Fotokopi KK\n3. Surat pengantar dari kepala dusun jika diperlukan",
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | FAQ
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('faqs')) {
            $faqs = [
                [
                    'pertanyaan' => 'Bagaimana cara mengajukan surat administrasi desa?',
                    'jawaban' => 'Masyarakat dapat datang langsung ke kantor desa dengan membawa persyaratan yang dibutuhkan.',
                    'kategori' => 'Layanan',
                    'urutan' => 1,
                ],
                [
                    'pertanyaan' => 'Bagaimana cara menyampaikan pengaduan masyarakat?',
                    'jawaban' => 'Pengaduan dapat disampaikan melalui halaman Pengaduan Masyarakat pada website desa.',
                    'kategori' => 'Pengaduan',
                    'urutan' => 2,
                ],
            ];

            foreach ($faqs as $faq) {
                DB::table('faqs')->updateOrInsert(
                    ['pertanyaan' => $faq['pertanyaan']],
                    $this->filterColumns('faqs', array_merge($faq, [
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]))
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Galeri
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('galeris')) {
            $galeris = [
                ['judul' => 'Kegiatan Musyawarah Desa', 'kategori' => 'Kegiatan'],
                ['judul' => 'Gotong Royong Masyarakat', 'kategori' => 'Masyarakat'],
                ['judul' => 'Pembangunan Infrastruktur Desa', 'kategori' => 'Pembangunan'],
            ];

            foreach ($galeris as $galeri) {
                DB::table('galeris')->updateOrInsert(
                    ['judul' => $galeri['judul']],
                    $this->filterColumns('galeris', [
                        'judul' => $galeri['judul'],
                        'kategori' => $galeri['kategori'],
                        'deskripsi' => 'Dokumentasi kegiatan Desa Matobe.',
                        'gambar' => null,
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Dokumen Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('dokumens')) {
            $dokumens = [
                ['judul' => 'Profil Desa Matobe', 'kategori' => 'Profil'],
                ['judul' => 'Dokumen Informasi Layanan Desa', 'kategori' => 'Layanan'],
            ];

            foreach ($dokumens as $dokumen) {
                $slug = Str::slug($dokumen['judul']);

                DB::table('dokumens')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('dokumens', [
                        'judul' => $dokumen['judul'],
                        'slug' => $slug,
                        'kategori' => $dokumen['kategori'],
                        'deskripsi' => 'Dokumen publik yang dapat diakses oleh masyarakat.',
                        'file' => null,
                        'jumlah_download' => 0,
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | APBDesa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('apbdesas')) {
            $apbdesas = [
                ['jenis' => 'pendapatan', 'kategori' => 'Dana Desa', 'uraian' => 'Pendapatan Dana Desa', 'anggaran' => 800000000, 'realisasi' => 650000000],
                ['jenis' => 'belanja', 'kategori' => 'Pembangunan', 'uraian' => 'Belanja Pembangunan Infrastruktur', 'anggaran' => 350000000, 'realisasi' => 250000000],
                ['jenis' => 'belanja', 'kategori' => 'Pemberdayaan', 'uraian' => 'Belanja Pemberdayaan Masyarakat', 'anggaran' => 150000000, 'realisasi' => 90000000],
            ];

            foreach ($apbdesas as $apbdesa) {
                DB::table('apbdesas')->updateOrInsert(
                    [
                        'tahun' => date('Y'),
                        'jenis' => $apbdesa['jenis'],
                        'kategori' => $apbdesa['kategori'],
                        'uraian' => $apbdesa['uraian'],
                    ],
                    $this->filterColumns('apbdesas', array_merge($apbdesa, [
                        'tahun' => date('Y'),
                        'keterangan' => 'Data contoh APBDesa.',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]))
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Statistik Penduduk
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('statistik_penduduks')) {
            DB::table('statistik_penduduks')->updateOrInsert(
                [
                    'tahun' => date('Y'),
                    'kategori' => 'penduduk',
                    'label' => 'Jumlah Penduduk Desa Matobe',
                ],
                $this->filterColumns('statistik_penduduks', [
                    'tahun' => date('Y'),
                    'kategori' => 'penduduk',
                    'label' => 'Jumlah Penduduk Desa Matobe',
                    'jumlah' => 2650,
                    'jumlah_penduduk' => 2650,
                    'jumlah_kk' => 680,
                    'laki_laki' => 1340,
                    'perempuan' => 1310,
                    'usia_0_17' => 720,
                    'usia_18_55' => 1560,
                    'usia_56_keatas' => 370,
                    'keterangan' => 'Data statistik contoh untuk tampilan awal website.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Bansos Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('bansos_desas')) {
            $bansos = [
                ['nama_program' => 'Bantuan Langsung Tunai Dana Desa', 'dusun' => 'Dusun Matobe', 'jumlah_penerima' => 35],
                ['nama_program' => 'Bantuan Pangan Masyarakat', 'dusun' => 'Dusun Rokot', 'jumlah_penerima' => 28],
            ];

            foreach ($bansos as $item) {
                $slug = Str::slug($item['nama_program'] . '-' . $item['dusun'] . '-' . date('Y'));

                DB::table('bansos_desas')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('bansos_desas', [
                        'nama_program' => $item['nama_program'],
                        'slug' => $slug,
                        'kategori' => 'Bantuan Sosial',
                        'dusun' => $item['dusun'],
                        'sumber_dana' => 'Dana Desa',
                        'tahun' => date('Y'),
                        'jumlah_penerima' => $item['jumlah_penerima'],
                        'deskripsi' => 'Data bantuan sosial contoh untuk masyarakat Desa Matobe.',
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Stunting Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('stunting_desas')) {
            $stuntings = [
                ['judul' => 'Data Stunting Dusun Matobe', 'dusun' => 'Dusun Matobe', 'diperiksa' => 42, 'normal' => 36, 'berisiko' => 4, 'stunting' => 2],
                ['judul' => 'Data Stunting Dusun Rokot', 'dusun' => 'Dusun Rokot', 'diperiksa' => 38, 'normal' => 32, 'berisiko' => 4, 'stunting' => 2],
            ];

            foreach ($stuntings as $item) {
                $slug = Str::slug($item['judul'] . '-' . date('Y'));

                DB::table('stunting_desas')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('stunting_desas', [
                        'judul' => $item['judul'],
                        'slug' => $slug,
                        'dusun' => $item['dusun'],
                        'tahun' => date('Y'),
                        'jumlah_balita_diperiksa' => $item['diperiksa'],
                        'jumlah_balita_normal' => $item['normal'],
                        'jumlah_balita_berisiko' => $item['berisiko'],
                        'jumlah_balita_stunting' => $item['stunting'],
                        'keterangan' => 'Data contoh pemantauan stunting desa.',
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Pembangunan Desa
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('pembangunan_desas')) {
            $pembangunans = [
                [
                    'nama_kegiatan' => 'Pembangunan Jalan Lingkungan Desa',
                    'lokasi' => 'Dusun Matobe',
                    'anggaran' => 250000000,
                    'realisasi' => 180000000,
                    'progres' => 75,
                    'status_pembangunan' => 'berjalan',
                ],
                [
                    'nama_kegiatan' => 'Rehabilitasi Fasilitas Umum Desa',
                    'lokasi' => 'Dusun Rokot',
                    'anggaran' => 120000000,
                    'realisasi' => 120000000,
                    'progres' => 100,
                    'status_pembangunan' => 'selesai',
                ],
            ];

            foreach ($pembangunans as $item) {
                $slug = Str::slug($item['nama_kegiatan'] . '-' . date('Y'));

                DB::table('pembangunan_desas')->updateOrInsert(
                    ['slug' => $slug],
                    $this->filterColumns('pembangunan_desas', [
                        'nama_kegiatan' => $item['nama_kegiatan'],
                        'slug' => $slug,
                        'lokasi' => $item['lokasi'],
                        'sumber_dana' => 'Dana Desa',
                        'tahun' => date('Y'),
                        'nilai_anggaran' => $item['anggaran'],
                        'nilai_realisasi' => $item['realisasi'],
                        'progres' => $item['progres'],
                        'status_pembangunan' => $item['status_pembangunan'],
                        'deskripsi' => 'Data contoh kegiatan pembangunan Desa Matobe.',
                        'status' => 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }
    }

    private function filterColumns(string $table, array $data): array
    {
        return collect($data)
            ->filter(function ($value, $key) use ($table) {
                return Schema::hasColumn($table, $key);
            })
            ->toArray();
    }
}