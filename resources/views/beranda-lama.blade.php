@extends('layouts.app')

@section('title', ($site['nama_desa'] ?? 'Desa Matobe') . ' - Website Resmi Desa')

@section('content')

@php
    use Illuminate\Support\Facades\Schema;

    $beritas = $beritas ?? collect();

    $pengumumans = Schema::hasTable('pengumumans')
        ? \App\Models\Pengumuman::where('status', 'published')->latest('tanggal_publish')->take(4)->get()
        : collect();

    $dusuns = Schema::hasTable('dusuns')
        ? \App\Models\Dusun::orderBy('urutan')->get()
        : collect();

    $perangkats = Schema::hasTable('perangkat_desas')
        ? \App\Models\PerangkatDesa::orderBy('urutan')->take(4)->get()
        : collect();

    $potensis = Schema::hasTable('potensi_desas')
        ? \App\Models\PotensiDesa::where('status', 'published')->latest()->take(3)->get()
        : collect();

    $galeris = Schema::hasTable('galeris')
        ? \App\Models\Galeri::latest()->take(6)->get()
        : collect();

    $layanans = Schema::hasTable('layanans')
        ? \App\Models\Layanan::where('status', 'published')->latest()->take(4)->get()
        : collect();

    $pembangunans = class_exists(\App\Models\PembangunanDesa::class) && Schema::hasTable('pembangunan_desas')
        ? \App\Models\PembangunanDesa::where('status', 'published')->latest()->take(4)->get()
        : collect();

    $bansosCount = class_exists(\App\Models\BansosDesa::class) && Schema::hasTable('bansos_desas')
        ? \App\Models\BansosDesa::where('status', 'published')->count()
        : 0;

    $bansosPenerima = class_exists(\App\Models\BansosDesa::class) && Schema::hasTable('bansos_desas')
        ? \App\Models\BansosDesa::where('status', 'published')->sum('jumlah_penerima')
        : 0;

    $stuntingCount = class_exists(\App\Models\StuntingDesa::class) && Schema::hasTable('stunting_desas')
        ? \App\Models\StuntingDesa::where('status', 'published')->count()
        : 0;

    $pembangunanCount = class_exists(\App\Models\PembangunanDesa::class) && Schema::hasTable('pembangunan_desas')
        ? \App\Models\PembangunanDesa::where('status', 'published')->count()
        : 0;

    $profilHero = Schema::hasTable('profil_desas')
        ? \App\Models\ProfilDesa::whereNotNull('gambar')->latest()->first()
        : null;

    $heroImage = $profilHero && $profilHero->gambar
        ? asset('uploads/profil/' . $profilHero->gambar)
        : null;

    $apbItems = Schema::hasTable('apbdesas')
        ? \App\Models\Apbdesa::latest()->get()
        : collect();

    $apbPendapatan = $apbItems->filter(function ($item) {
        $jenis = strtolower($item->jenis ?? $item->tipe ?? $item->kategori ?? '');
        return str_contains($jenis, 'pendapatan');
    })->sum('anggaran');

    $apbBelanja = $apbItems->filter(function ($item) {
        $jenis = strtolower($item->jenis ?? $item->tipe ?? $item->kategori ?? '');
        return str_contains($jenis, 'belanja');
    })->sum('anggaran');

    $apbPembiayaan = $apbItems->filter(function ($item) {
        $jenis = strtolower($item->jenis ?? $item->tipe ?? $item->kategori ?? '');
        return str_contains($jenis, 'pembiayaan');
    })->sum('anggaran');

    $totalPenduduk = $dusuns->sum('jumlah_penduduk');
    $totalKK = $dusuns->sum('jumlah_kk');
    $totalLaki = $dusuns->sum('laki_laki');
    $totalPerempuan = $dusuns->sum('perempuan');
    $totalDusun = $dusuns->count();

    $rupiah = fn ($angka) => 'Rp' . number_format((float) $angka, 0, ',', '.');
@endphp

<section class="hero" @if($heroImage) style="--hero-bg: url('{{ $heroImage }}');" @endif>
    <div class="container">
        <div class="hero-grid">
            <div>
                <span class="hero-label">Selamat Datang</span>

                <h1 class="hero-title">
                    Website Resmi {{ $site['nama_desa'] ?? 'Desa Matobe' }}
                </h1>

                <p class="hero-desc">
                    {{ $site['deskripsi_hero'] ?? 'Sumber informasi resmi tentang pemerintahan, pelayanan, data desa, potensi, berita, pengaduan masyarakat, dan transparansi pembangunan Desa Matobe.' }}
                </p>

                <div class="hero-actions">
                    <a href="{{ route('profil') }}" class="btn btn-white">Profil Desa</a>
                    <a href="{{ route('statistik') }}" class="btn btn-warning">Lihat Infografis</a>
                    <a href="{{ route('pengaduan') }}" class="btn btn-primary">Kirim Pengaduan</a>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <strong>{{ number_format($totalPenduduk, 0, ',', '.') }}</strong>
                        <span>Penduduk</span>
                    </div>
                    <div class="hero-stat">
                        <strong>{{ number_format($totalKK, 0, ',', '.') }}</strong>
                        <span>Kepala Keluarga</span>
                    </div>
                    <div class="hero-stat">
                        <strong>{{ number_format($totalDusun, 0, ',', '.') }}</strong>
                        <span>Dusun</span>
                    </div>
                </div>
            </div>

            <div class="hero-panel">
                <div class="profile-mini">
                    <div class="avatar-fallback">DM</div>
                    <div>
                        <h2>{{ $site['nama_desa'] ?? 'Desa Matobe' }}</h2>
                        <p>{{ $site['kecamatan'] ?? 'Sipora Selatan' }}, {{ $site['kabupaten'] ?? 'Kepulauan Mentawai' }}</p>
                    </div>
                </div>

                <div style="display:grid; gap:12px; margin-top:24px;">
                    <a href="{{ route('berita') }}" class="list-item"><strong>Berita Desa</strong><p>Kabar terbaru kegiatan dan program desa.</p></a>
                    <a href="{{ route('apbdesa') }}" class="list-item"><strong>APBDesa</strong><p>Transparansi pendapatan, belanja, dan pembiayaan desa.</p></a>
                    <a href="{{ route('pembangunan') }}" class="list-item"><strong>Pembangunan Desa</strong><p>Informasi progres pembangunan dan realisasi kegiatan.</p></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="quick-menu-wrap">
    <div class="container">
        <div class="quick-grid">
            <a href="{{ route('profil') }}" class="quick-card"><div class="quick-icon">🏛️</div><h3>Profil</h3><p>Identitas desa</p></a>
            <a href="{{ route('statistik') }}" class="quick-card"><div class="quick-icon">📊</div><h3>Infografis</h3><p>Data penduduk</p></a>
            <a href="{{ route('apbdesa') }}" class="quick-card"><div class="quick-icon">💰</div><h3>APBDesa</h3><p>Transparansi</p></a>
            <a href="{{ route('berita') }}" class="quick-card"><div class="quick-icon">📰</div><h3>Berita</h3><p>Kabar desa</p></a>
            <a href="{{ route('bansos') }}" class="quick-card"><div class="quick-icon">🤝</div><h3>Bansos</h3><p>Bantuan sosial</p></a>
            <a href="{{ route('galeri') }}" class="quick-card"><div class="quick-icon">🖼️</div><h3>Galeri</h3><p>Dokumentasi</p></a>
            <a href="{{ route('layanan') }}" class="quick-card"><div class="quick-icon">📄</div><h3>Layanan</h3><p>Administrasi</p></a>
            <a href="{{ route('pengaduan') }}" class="quick-card"><div class="quick-icon">📢</div><h3>Pengaduan</h3><p>Aspirasi warga</p></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">Jelajahi Desa</div>
                <h2 class="section-title">Informasi utama {{ $site['nama_desa'] ?? 'Desa Matobe' }}</h2>
                <p class="section-subtitle">Melalui website ini masyarakat dapat mengakses profil, data wilayah, layanan, berita, potensi desa, pengaduan, dan informasi pembangunan secara terpusat.</p>
            </div>
        </div>

        <div class="feature-grid">
            <a href="{{ route('pemerintahan') }}" class="feature-card"><div class="circle-icon">👥</div><h3>Pemerintahan Desa</h3><p>Struktur perangkat desa dan informasi tata kelola pemerintahan.</p></a>
            <a href="{{ route('data-desa') }}" class="feature-card"><div class="circle-icon">🗂️</div><h3>Data 12 Dusun</h3><p>Data penduduk, kepala keluarga, dan informasi dasar setiap dusun.</p></a>
            <a href="{{ route('potensi') }}" class="feature-card"><div class="circle-icon">🌿</div><h3>Potensi Desa</h3><p>Potensi alam, budaya, ekonomi, UMKM, dan wisata lokal.</p></a>
            <a href="{{ route('dokumen') }}" class="feature-card"><div class="circle-icon">📁</div><h3>Dokumen Desa</h3><p>Arsip dokumen yang dapat diakses atau diunduh masyarakat.</p></a>
            <a href="{{ route('agenda') }}" class="feature-card"><div class="circle-icon">📅</div><h3>Agenda Desa</h3><p>Jadwal kegiatan pemerintahan dan masyarakat desa.</p></a>
            <a href="{{ route('kontak') }}" class="feature-card"><div class="circle-icon">☎️</div><h3>Kontak Desa</h3><p>Alamat, nomor telepon, email, dan kanal komunikasi resmi desa.</p></a>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="split-grid">
            <div class="welcome-card card">
                <div class="section-kicker">Sambutan</div>
                <h2 class="section-title" style="font-size:32px;">Sambutan Pemerintah Desa</h2>
                <p>
                    Website ini dikembangkan sebagai media informasi resmi yang membantu masyarakat memperoleh layanan, berita, data, dan informasi pembangunan secara lebih mudah. Pemerintah desa dapat memperbarui isi website melalui halaman admin sehingga informasi yang tampil tetap dinamis dan relevan.
                </p>
                <a href="{{ route('profil') }}" class="btn btn-primary" style="margin-top:20px;">Baca Profil Desa</a>
            </div>

            <div>
                <div class="section-kicker">Peta Desa</div>
                <h2 class="section-title" style="font-size:32px;">Lokasi {{ $site['nama_desa'] ?? 'Desa Matobe' }}</h2>
                <div class="map-box" style="margin-top:18px;">
                    @if (!empty($site['link_maps']))
                        {!! $site['link_maps'] !!}
                    @else
                        <div class="map-placeholder">
                            <div>
                                <strong>Peta Desa</strong>
                                <p>Tambahkan iframe Google Maps melalui menu Admin → Pengaturan Website agar peta muncul otomatis di halaman ini.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">SOTK</div>
                <h2 class="section-title">Struktur Organisasi dan Tata Kerja</h2>
                <p class="section-subtitle">Data perangkat desa ditampilkan dari menu admin perangkat desa.</p>
            </div>
            <a href="{{ route('pemerintahan') }}" class="btn btn-primary">Lihat Semua</a>
        </div>

        <div class="sotk-grid">
            @forelse ($perangkats as $perangkat)
                <div class="sotk-card">
                    @if (!empty($perangkat->foto))
                        <img src="{{ asset('uploads/perangkat/' . $perangkat->foto) }}" alt="{{ $perangkat->nama }}">
                    @else
                        <div class="avatar-fallback">{{ strtoupper(substr($perangkat->nama, 0, 1)) }}</div>
                    @endif
                    <h3>{{ $perangkat->nama }}</h3>
                    <p>{{ $perangkat->jabatan }}</p>
                </div>
            @empty
                <div class="empty-card">Belum ada data perangkat desa.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">Administrasi Penduduk</div>
                <h2 class="section-title">Infografis Kependudukan</h2>
                <p class="section-subtitle">Ringkasan jumlah penduduk, kepala keluarga, laki-laki, perempuan, dan wilayah dusun.</p>
            </div>
            <a href="{{ route('statistik') }}" class="btn btn-primary">Data Lengkap</a>
        </div>

        <div class="info-grid">
            <a href="{{ route('statistik') }}" class="info-card"><span>Penduduk</span><strong>{{ number_format($totalPenduduk, 0, ',', '.') }}</strong><p>Total penduduk tercatat.</p></a>
            <a href="{{ route('statistik') }}" class="info-card"><span>Laki-Laki</span><strong>{{ number_format($totalLaki, 0, ',', '.') }}</strong><p>Total penduduk laki-laki.</p></a>
            <a href="{{ route('statistik') }}" class="info-card"><span>Perempuan</span><strong>{{ number_format($totalPerempuan, 0, ',', '.') }}</strong><p>Total penduduk perempuan.</p></a>
            <a href="{{ route('data-desa') }}" class="info-card"><span>Kepala Keluarga</span><strong>{{ number_format($totalKK, 0, ',', '.') }}</strong><p>Total kepala keluarga.</p></a>
            <a href="{{ route('data-desa') }}" class="info-card"><span>Dusun</span><strong>{{ number_format($totalDusun, 0, ',', '.') }}</strong><p>Wilayah administrasi dusun.</p></a>
            <a href="{{ route('bansos') }}" class="info-card"><span>Bansos</span><strong>{{ number_format($bansosPenerima, 0, ',', '.') }}</strong><p>Penerima bantuan sosial.</p></a>
            <a href="{{ route('stunting') }}" class="info-card"><span>Stunting</span><strong>{{ number_format($stuntingCount, 0, ',', '.') }}</strong><p>Data pemantauan stunting.</p></a>
            <a href="{{ route('pembangunan') }}" class="info-card"><span>Pembangunan</span><strong>{{ number_format($pembangunanCount, 0, ',', '.') }}</strong><p>Data kegiatan pembangunan.</p></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="apb-box">
            <div>
                <div class="section-kicker" style="color:#d9fff0;">APBDesa</div>
                <h2 class="section-title">Transparansi Anggaran Desa</h2>
                <p>Akses cepat terhadap ringkasan pendapatan, belanja, dan pembiayaan desa. Data ini tetap terhubung dengan fitur APBDesa yang sudah ada di sistem admin.</p>
                <a href="{{ route('apbdesa') }}" class="btn btn-white" style="margin-top:22px;">Lihat Detail APBDesa</a>
            </div>

            <div class="apb-list">
                <div class="apb-item"><span>Pendapatan</span><strong>{{ $rupiah($apbPendapatan) }}</strong></div>
                <div class="apb-item"><span>Belanja</span><strong>{{ $rupiah($apbBelanja) }}</strong></div>
                <div class="apb-item"><span>Pembiayaan</span><strong>{{ $rupiah($apbPembiayaan) }}</strong></div>
                <div class="apb-item"><span>Surplus/Defisit</span><strong>{{ $rupiah($apbPendapatan - $apbBelanja + $apbPembiayaan) }}</strong></div>
            </div>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="split-grid">
            <div>
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Pengumuman</div>
                        <h2 class="section-title" style="font-size:32px;">Informasi Resmi</h2>
                    </div>
                    <a href="{{ route('pengumuman') }}" class="btn btn-primary">Semua</a>
                </div>
                <div class="list-card">
                    @forelse ($pengumumans as $pengumuman)
                        <a href="{{ route('pengumuman.detail', $pengumuman->slug) }}" class="list-item">
                            <span>Pengumuman</span>
                            <strong>{{ $pengumuman->judul }}</strong>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($pengumuman->isi ?? ''), 110) }}</p>
                        </a>
                    @empty
                        <p class="empty-text">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Pembangunan</div>
                        <h2 class="section-title" style="font-size:32px;">Pembangunan Terbaru</h2>
                    </div>
                    <a href="{{ route('pembangunan') }}" class="btn btn-primary">Semua</a>
                </div>
                <div class="list-card">
                    @forelse ($pembangunans as $pembangunan)
                        <a href="{{ route('pembangunan.detail', $pembangunan->slug) }}" class="list-item">
                            <span>{{ ucfirst($pembangunan->status_pembangunan ?? 'Pembangunan') }}</span>
                            <strong>{{ $pembangunan->nama_kegiatan }}</strong>
                            <p>{{ $pembangunan->lokasi ?? '-' }} — Progres {{ $pembangunan->progres ?? 0 }}%</p>
                        </a>
                    @empty
                        <p class="empty-text">Belum ada data pembangunan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">Berita Desa</div>
                <h2 class="section-title">Kabar terbaru dari desa</h2>
                <p class="section-subtitle">Menyajikan informasi terbaru tentang kegiatan, program, dan perkembangan {{ $site['nama_desa'] ?? 'Desa Matobe' }}.</p>
            </div>
            <a href="{{ route('berita') }}" class="btn btn-primary">Lihat Semua</a>
        </div>

        <div class="news-grid">
            @forelse ($beritas as $berita)
                <a href="{{ route('berita.detail', $berita->slug) }}" class="news-card">
                    @if (!empty($berita->gambar))
                        <img src="{{ asset('uploads/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="news-image">
                    @else
                        <div class="image-placeholder">Berita Desa</div>
                    @endif
                    <span class="badge">Berita</span>
                    <h3>{{ $berita->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($berita->ringkasan ?: ($berita->isi ?? '')), 130) }}</p>
                </a>
            @empty
                <div class="empty-card">Belum ada berita desa.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">Potensi Desa</div>
                <h2 class="section-title">Potensi dan kemajuan desa</h2>
                <p class="section-subtitle">Informasi tentang potensi alam, budaya, ekonomi, UMKM, wisata, dan pengembangan masyarakat.</p>
            </div>
            <a href="{{ route('potensi') }}" class="btn btn-primary">Lihat Potensi</a>
        </div>

        <div class="explore-grid">
            @forelse ($potensis as $potensi)
                <a href="{{ route('potensi.detail', $potensi->slug) }}" class="explore-card">
                    @if (!empty($potensi->gambar))
                        <img src="{{ asset('uploads/potensi/' . $potensi->gambar) }}" alt="{{ $potensi->judul }}" class="news-image">
                    @endif
                    <span class="badge">{{ $potensi->kategori ?? 'Potensi' }}</span>
                    <h3>{{ $potensi->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($potensi->deskripsi ?? ''), 130) }}</p>
                </a>
            @empty
                <div class="empty-card">Belum ada data potensi desa.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">Layanan Desa</div>
                <h2 class="section-title">Layanan administrasi masyarakat</h2>
                <p class="section-subtitle">Informasi layanan yang dapat membantu masyarakat memahami persyaratan dan alur pelayanan desa.</p>
            </div>
            <a href="{{ route('layanan') }}" class="btn btn-primary">Semua Layanan</a>
        </div>

        <div class="service-grid">
            @forelse ($layanans as $layanan)
                <a href="{{ route('layanan.detail', $layanan->slug) }}" class="service-card">
                    <span>Layanan</span>
                    <h3>{{ $layanan->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($layanan->deskripsi ?? ''), 120) }}</p>
                </a>
            @empty
                <div class="empty-card">Belum ada data layanan.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="section-kicker">Galeri Desa</div>
                <h2 class="section-title">Dokumentasi kegiatan desa</h2>
                <p class="section-subtitle">Menampilkan kegiatan pemerintahan, pembangunan, dan aktivitas masyarakat.</p>
            </div>
            <a href="{{ route('galeri') }}" class="btn btn-primary">Lihat Galeri</a>
        </div>

        <div class="gallery-grid">
            @forelse ($galeris as $galeri)
                <a href="{{ route('galeri') }}" class="gallery-item" title="{{ $galeri->judul }}">
                    @if (!empty($galeri->gambar))
                        <img src="{{ asset('uploads/galeri/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}">
                    @else
                        <div class="image-placeholder" style="height:100%; margin:0;">Galeri</div>
                    @endif
                </a>
            @empty
                <div class="empty-card">Belum ada foto galeri yang diunggah.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="cta-box">
            <div>
                <div class="section-kicker" style="color:#d9fff0;">Pengaduan Masyarakat</div>
                <h2>Sampaikan laporan, aspirasi, atau keluhan Anda</h2>
                <p>Pemerintah desa menyediakan kanal pengaduan agar masyarakat dapat menyampaikan kebutuhan, masalah, atau masukan terkait pelayanan dan pembangunan desa.</p>
            </div>
            <a href="{{ route('pengaduan') }}" class="btn btn-white">Kirim Pengaduan</a>
        </div>
    </div>
</section>

@endsection
