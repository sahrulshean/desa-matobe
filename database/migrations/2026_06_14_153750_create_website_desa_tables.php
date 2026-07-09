<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('profil_desas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('isi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('dusuns', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dusun');
            $table->string('kepala_dusun')->nullable();
            $table->integer('jumlah_penduduk')->default(0);
            $table->integer('jumlah_kk')->default(0);
            $table->integer('laki_laki')->default(0);
            $table->integer('perempuan')->default(0);
            $table->longText('deskripsi')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('perangkat_desas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('foto')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('isi')->nullable();
            $table->string('gambar')->nullable();
            $table->string('penulis')->default('Admin Desa');
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->integer('views')->default(0);
            $table->timestamp('tanggal_publish')->nullable();
            $table->timestamps();
        });

        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('isi')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->timestamp('tanggal_publish')->nullable();
            $table->timestamps();
        });

        Schema::create('potensi_desas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->timestamps();
        });

        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('deskripsi')->nullable();
            $table->longText('persyaratan')->nullable();
            $table->string('waktu_layanan')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->timestamps();
        });

        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->date('tanggal_kegiatan')->nullable();
            $table->timestamps();
        });

        Schema::create('apbdesas', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->enum('tipe', ['pendapatan', 'belanja', 'pembiayaan']);
            $table->string('kategori');
            $table->string('uraian');
            $table->decimal('anggaran', 15, 2)->default(0);
            $table->decimal('realisasi', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('statistik_penduduks', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('label');
            $table->integer('jumlah')->default(0);
            $table->string('jenis_kelamin')->nullable();
            $table->integer('tahun')->default(2026);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_hp')->nullable();
            $table->string('kategori')->nullable();
            $table->longText('isi_pengaduan');
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->longText('catatan_admin')->nullable();
            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            ['key' => 'nama_desa', 'value' => 'Desa Matobe', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'kecamatan', 'value' => 'Sipora Selatan', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'kabupaten', 'value' => 'Kepulauan Mentawai', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'provinsi', 'value' => 'Sumatera Barat', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'alamat', 'value' => 'Desa Matobe, Kecamatan Sipora Selatan, Kabupaten Kepulauan Mentawai, Sumatera Barat', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'email', 'value' => 'desamatobe@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'nomor_hp', 'value' => '08xxxxxxxxxx', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'judul_hero', 'value' => 'Website Sistem Informasi Desa Matobe', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'deskripsi_hero', 'value' => 'Portal informasi resmi Desa Matobe yang menyajikan profil desa, data kependudukan, berita, pengumuman, layanan, potensi desa, galeri, pengaduan masyarakat, dan transparansi pembangunan.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'link_maps', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
        Schema::dropIfExists('statistik_penduduks');
        Schema::dropIfExists('apbdesas');
        Schema::dropIfExists('galeris');
        Schema::dropIfExists('layanans');
        Schema::dropIfExists('potensi_desas');
        Schema::dropIfExists('pengumumans');
        Schema::dropIfExists('beritas');
        Schema::dropIfExists('perangkat_desas');
        Schema::dropIfExists('dusuns');
        Schema::dropIfExists('profil_desas');
        Schema::dropIfExists('site_settings');
    }
};