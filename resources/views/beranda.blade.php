@extends('layouts.app')

@section('title', ($site['nama_desa'] ?? 'Desa Matobe') . ' - Website Resmi Desa')
@section('body_class', 'home-page')
@section('header_class', 'home-transparent')

@section('content')
@php
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Str;

    $siteData = $site ?? [];
    $namaDesa = $siteData['nama_desa'] ?? 'Desa Matobe';
    $kecamatan = $siteData['kecamatan'] ?? 'Sipora Selatan';
    $kabupaten = $siteData['kabupaten'] ?? 'Kepulauan Mentawai';

    $beritas = $beritas ?? collect();

    $perangkats = isset($perangkats)
        ? collect($perangkats)
        : (
            Schema::hasTable('perangkat_desas')
                ? \App\Models\PerangkatDesa::orderBy('urutan')->take(4)->get()
                : collect()
        );

    $dusuns = isset($dusuns)
        ? collect($dusuns)
        : (
            Schema::hasTable('dusuns')
                ? \App\Models\Dusun::orderBy('urutan')->get()
                : collect()
        );

    $apbdesas = Schema::hasTable('apbdesas')
        ? \App\Models\Apbdesa::latest()->get()
        : collect();

    $totalPenduduk = $dusuns->sum('jumlah_penduduk');
    $totalKK = $dusuns->sum('jumlah_kk');
    $totalDusun = $dusuns->count();
    $totalAnggaran = $apbdesas->sum('anggaran');
    $totalRealisasi = $apbdesas->sum('realisasi');

    $formatAngka = fn ($angka) => number_format((float) $angka, 0, ',', '.');
    $formatRupiah = fn ($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');

    $quick = [
        ['url' => route('profil'), 'label' => 'Profil Desa', 'icon' => 'fa-solid fa-landmark'],
        ['url' => route('statistik'), 'label' => 'Infografis', 'icon' => 'fa-solid fa-chart-column'],
        ['url' => route('berita'), 'label' => 'Berita', 'icon' => 'fa-regular fa-newspaper'],
        ['url' => route('peta'), 'label' => 'Peta Desa', 'icon' => 'fa-solid fa-map-location-dot'],
        ['url' => route('layanan'), 'label' => 'Layanan', 'icon' => 'fa-solid fa-list-check'],
        ['url' => route('apbdesa'), 'label' => 'APBDesa', 'icon' => 'fa-solid fa-money-bill-wave'],
        ['url' => route('potensi'), 'label' => 'UMKM', 'icon' => 'fa-solid fa-store'],
        ['url' => route('pengaduan'), 'label' => 'Pengaduan', 'icon' => 'fa-solid fa-headset'],
    ];

    $jelajah = [
        ['url' => route('profil'), 'label' => 'Profil Desa', 'icon' => 'fa-solid fa-landmark'],
        ['url' => route('statistik'), 'label' => 'Infografis', 'icon' => 'fa-solid fa-chart-pie'],
        ['url' => route('pembangunan'), 'label' => 'Pembangunan', 'icon' => 'fa-solid fa-person-digging'],
        ['url' => route('dokumen'), 'label' => 'Dokumen', 'icon' => 'fa-regular fa-folder-open'],
    ];
@endphp

<section class="home-hero">
    <div class="container hero-inner">
        <div class="content">
            <h1>
                Selamat Datang<br>
                Website Resmi {{ $namaDesa }}
            </h1>

            <p>
                {{ $siteData['deskripsi_hero'] ?? 'Portal informasi resmi Desa Matobe yang menyajikan profil desa, data kependudukan, berita, pengumuman, layanan, potensi desa, galeri, pengaduan masyarakat, dan transparansi pembangunan.' }}
            </p>

            <div class="hero-actions">
                <a class="btn btn-light" href="{{ route('profil') }}">Profil Desa</a>
                <a class="btn btn-outline" href="{{ route('statistik') }}">Lihat Infografis</a>
            </div>
        </div>
    </div>
</section>

<section class="quick-section">
    <div class="container">
        <div class="quick-grid">
            @foreach ($quick as $item)
                <a class="quick-card" href="{{ $item['url'] }}">
                    <i class="{{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container explore">
        <div>
            <h2 class="section-title">Jelajahi Desa</h2>
            <p class="section-sub">
                Melalui website ini masyarakat dapat menjelajahi informasi pemerintahan,
                data penduduk, demografi, potensi desa, layanan, serta berita terbaru {{ $namaDesa }}.
            </p>
        </div>

        <div class="explore-grid">
            @foreach ($jelajah as $item)
                <a href="{{ $item['url'] }}" class="explore-card">
                    <div>
                        <i class="{{ $item['icon'] }}"></i>
                        <span>{{ strtoupper($item['label']) }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container welcome-row">
        <img class="welcome-photo" src="{{ asset('images/logo-mentawai.png') }}" alt="Logo Kabupaten Kepulauan Mentawai">

        <div>
            <h2 class="section-title">Sambutan Pemerintah Desa</h2>
            <h3 class="welcome-name">Pemerintah {{ $namaDesa }}</h3>
            <p class="welcome-role">{{ $kecamatan }}, {{ $kabupaten }}</p>
            <p>
                Selamat datang di Website Resmi {{ $namaDesa }}. Website ini menjadi media
                informasi publik untuk memperkuat pelayanan, transparansi, serta komunikasi
                antara pemerintah desa dan masyarakat.
            </p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <h2 class="section-title">Peta Desa</h2>
        <p class="section-sub">Menampilkan lokasi {{ $namaDesa }} dan wilayah sekitarnya.</p>
        <div class="map-frame">
            <iframe src="https://www.google.com/maps?q=Desa%20Matobe%20Sipora%20Selatan%20Kepulauan%20Mentawai&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <h2 class="section-title">SOTK</h2>
        <p class="section-sub">Struktur Organisasi dan Tata Kerja Pemerintah {{ $namaDesa }}.</p>

        <div class="staff-grid">
            @forelse ($perangkats->take(4) as $item)
                <article class="staff-card">
                    <div class="staff-photo">
                        @if (!empty($item->foto))
                            <img src="{{ asset('uploads/perangkat/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy">
                        @else
                            <div class="staff-initial">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>
                        @endif
                    </div>

                    <div class="staff-info">
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->jabatan }}</p>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada data perangkat desa.</div>
            @endforelse
        </div>

        <a href="{{ route('pemerintahan') }}" class="more-link">
            <i class="fa-regular fa-id-card"></i>
            LIHAT STRUKTUR LEBIH LENGKAP
        </a>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <h2 class="section-title">Administrasi Penduduk</h2>
        <p class="section-sub">Ringkasan data kependudukan yang dikelola oleh pemerintah desa.</p>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div><h3>Penduduk</h3><strong>{{ $formatAngka($totalPenduduk) }}</strong></div>
            </div>
            <div class="stat-box">
                <div class="stat-icon"><i class="fa-solid fa-people-roof"></i></div>
                <div><h3>Kepala Keluarga</h3><strong>{{ $formatAngka($totalKK) }}</strong></div>
            </div>
            <div class="stat-box">
                <div class="stat-icon"><i class="fa-solid fa-map"></i></div>
                <div><h3>Dusun</h3><strong>{{ $formatAngka($totalDusun) }}</strong></div>
            </div>
            <div class="stat-box">
                <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div><h3>Infografis</h3><strong>Aktif</strong></div>
            </div>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <h2 class="section-title">APBDesa</h2>
        <p class="section-sub">Informasi ringkas anggaran dan realisasi pembangunan desa.</p>

        <div class="apb-summary">
            <div class="apb-box">
                <h3>Total Anggaran</h3>
                <strong>{{ $formatRupiah($totalAnggaran) }}</strong>
            </div>
            <div class="apb-box">
                <h3>Total Realisasi</h3>
                <strong>{{ $formatRupiah($totalRealisasi) }}</strong>
            </div>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <h2 class="section-title">Berita Desa</h2>

        <div class="listing-grid">
            @forelse ($beritas as $item)
                <article class="listing-card">
                    <div class="listing-thumb">
                        @if (!empty($item->gambar))
                            <img src="{{ $item->gambar_url ?? asset('uploads/berita/' . $item->gambar) }}" alt="{{ $item->judul }}" loading="lazy">
                        @else
                            <span>Berita Desa</span>
                        @endif
                    </div>

                    <div class="listing-body">
                        <h3>{{ $item->judul }}</h3>
                        <p>{{ Str::limit(strip_tags($item->ringkasan ?: $item->isi), 110) }}</p>
                        <a class="read-link" href="{{ route('berita.detail', $item->slug) }}">Baca selengkapnya</a>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada berita.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
