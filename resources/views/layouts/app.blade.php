<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $siteData = $site ?? [];
        $namaDesa = $siteData['nama_desa'] ?? 'Desa Matobe';
        $deskripsi = $siteData['deskripsi_hero'] ?? 'Website resmi Desa Matobe';
    @endphp

    <title>@yield('title', $namaDesa)</title>
    <meta name="description" content="{{ $deskripsi }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/matobe-digitaldesa.css') }}?v={{ file_exists(public_path('css/matobe-digitaldesa.css')) ? filemtime(public_path('css/matobe-digitaldesa.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('css/kkn-matobe-force.css') }}?v={{ file_exists(public_path('css/kkn-matobe-force.css')) ? filemtime(public_path('css/kkn-matobe-force.css')) : time() }}">

    @stack('styles')
</head>

@php
    $bodyClass = trim($__env->yieldContent('body_class')) ?: (request()->routeIs('admin.dashboard') ? 'admin-dashboard-page' : (request()->routeIs('beranda') ? 'home-page' : 'inner-page'));
    $headerClass = trim($__env->yieldContent('header_class')) ?: (request()->routeIs('admin.dashboard') ? 'dashboard-transparent' : (request()->routeIs('beranda') ? 'home-transparent' : ''));

    $logo = asset('images/logo-kepulauan-mentawai.png');

    $host = request()->getHost();
    $showVisitWidget = ! in_array($host, ['127.0.0.1', 'localhost'], true);
@endphp

<body class="{{ $bodyClass }}">

<header class="site-header {{ $headerClass }}" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="{{ route('beranda') }}">
            <div class="brand-logo">
                <img src="{{ asset('images/logo-kepulauan-mentawai.png') }}" alt="Logo Kabupaten Kepulauan Mentawai">
            </div>
            <div class="brand-text">
                <strong>DESA MATOBE</strong>
                <span>Kecamatan Sipora Selatan, Kepulauan Mentawai</span>
            </div>
        </a>

        <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <ul class="nav-menu" id="navMenu">
            <li class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('beranda') }}">Beranda</a>
            </li>

            <li class="nav-item has-dropdown {{ request()->routeIs('profil*', 'sejarah', 'visi-misi', 'pemerintahan', 'lembaga*', 'data-desa', 'wilayah', 'peta') ? 'active' : '' }}">
                <button class="nav-toggle" type="button">
                    Profil Desa <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown">
                    <a href="{{ route('profil') }}">Profil Desa</a>
                    <a href="{{ route('pemerintahan') }}">Pemerintahan Desa</a>
                    <a href="{{ route('lembaga') }}">Lembaga Desa</a>
                    <a href="{{ route('data-desa') }}">Data Dusun</a>
                    <a href="{{ route('wilayah') }}">Wilayah Desa</a>
                    <a href="{{ route('peta') }}">Peta Desa</a>
                </div>
            </li>

            <li class="nav-item {{ request()->routeIs('statistik', 'apbdesa', 'stunting*', 'bansos*', 'pembangunan*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('statistik') }}">Infografis</a>
            </li>

            <li class="nav-item has-dropdown {{ request()->routeIs('berita*', 'pengumuman*', 'agenda*', 'dokumen*', 'galeri*') ? 'active' : '' }}">
                <button class="nav-toggle" type="button">
                    Informasi <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown">
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('pengumuman') }}">Pengumuman</a>
                    <a href="{{ route('agenda') }}">Agenda</a>
                    <a href="{{ route('dokumen') }}">Dokumen</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                </div>
            </li>

            <li class="nav-item {{ request()->routeIs('potensi*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('potensi') }}">UMKM</a>
            </li>

            <li class="nav-item has-dropdown {{ request()->routeIs('layanan*', 'informasi-layanan', 'persyaratan', 'faq', 'pengaduan') ? 'active' : '' }}">
                <button class="nav-toggle" type="button">
                    Layanan <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown">
                    <a href="{{ route('layanan') }}">Layanan Desa</a>
                    <a href="{{ route('informasi-layanan') }}">Informasi Layanan</a>
                    <a href="{{ route('persyaratan') }}">Persyaratan</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('pengaduan') }}">Pengaduan</a>
                </div>
            </li>

            <li class="nav-item {{ request()->routeIs('kontak') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kontak') }}">Kontak kami</a>
            </li>

            <li class="nav-item {{ request()->routeIs('pencarian') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('pencarian') }}">Cari</a>
            </li>

            @auth
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.password.change') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.password.change') }}">Password</a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </li>
            @else
                <li class="nav-item {{ request()->routeIs('login', 'password.forgot') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                </li>
            @endauth
        </ul>
    </div>
</header>

<main>
    @yield('content')
</main>

@if($showVisitWidget)
<div class="floating-visit" id="visitBox">
    <div class="visit-main">
        <i class="fa-regular fa-chart-bar"></i>
        <strong>{{ number_format($siteData['kunjungan_hari_ini'] ?? 38, 0, ',', '.') }}</strong>
        <small>Kunjungan<br>Hari Ini</small>
        <i class="fa-solid fa-chevron-down visit-arrow"></i>
    </div>

    <div class="visit-details">
        <div><span>Hari Ini</span><b>{{ number_format($siteData['kunjungan_hari_ini'] ?? 38, 0, ',', '.') }}</b></div>
        <div><span>Kemarin</span><b>{{ number_format($siteData['kunjungan_kemarin'] ?? 41, 0, ',', '.') }}</b></div>
        <div><span>Minggu Ini</span><b>{{ number_format($siteData['kunjungan_minggu_ini'] ?? 245, 0, ',', '.') }}</b></div>
        <div><span>Bulan Ini</span><b>{{ number_format($siteData['kunjungan_bulan_ini'] ?? 1316, 0, ',', '.') }}</b></div>
        <div><span>Total</span><b>{{ number_format($siteData['kunjungan_total'] ?? 29800, 0, ',', '.') }}</b></div>
    </div>
</div>
@endif

<a class="floating-pengaduan" href="{{ route('pengaduan') }}">
    <i class="fa-solid fa-headset"></i>
    <span>Pengaduan</span>
</a>

<footer class="site-footer kkn-footer">
    <div class="container">
        <div class="kkn-footer-grid">
            <div class="kkn-footer-about">
                <h3>KKN MATOBE UNP 2026</h3>
                <p>
                    Kuliah Kerja Nyata Universitas Negeri Padang di Desa Matobe 2026 — membangun kolaborasi,
                    inovasi, dan pengabdian untuk masyarakat Kepulauan Mentawai.
                </p>

                <div class="kkn-logo-card">
                    <img class="kkn-footer-logo" src="{{ asset('images/logo-kkn-matobe-2026.png') }}" alt="Logo KKN Matobe UNP 2026">
                    <div>
                        <strong>KKN MATOBE UNP 2026</strong>
                        <p>Pengabdian. Kolaborasi. Inovasi.</p>
                    </div>
                </div>

                <div class="kkn-mentawai-card">
                    <img src="{{ asset('images/logo-kepulauan-mentawai.png') }}" alt="Logo Kabupaten Kepulauan Mentawai">
                    <div>
                        <strong>Kabupaten Kepulauan Mentawai</strong>
                        <p>Budaya. Alam. Harmoni.</p>
                    </div>
                </div>
            </div>

            <div>
                <h4>Navigation</h4>
                <ul class="kkn-footer-list">
                    <li><a href="{{ route('beranda') }}"><i class="fa-solid fa-house"></i>Beranda</a></li>
                    <li><a href="{{ route('profil') }}"><i class="fa-solid fa-landmark"></i>Profil Desa</a></li>
                    <li><a href="{{ route('berita') }}"><i class="fa-regular fa-newspaper"></i>Berita</a></li>
                    <li><a href="{{ route('galeri') }}"><i class="fa-regular fa-images"></i>Galeri</a></li>
                    <li><a href="{{ route('pengaduan') }}"><i class="fa-solid fa-headset"></i>Pengaduan</a></li>
                </ul>
            </div>

            <div>
                <h4>Resources</h4>
                <ul class="kkn-footer-list">
                    <li><a href="{{ route('statistik') }}"><i class="fa-solid fa-chart-column"></i>Infografis</a></li>
                    <li><a href="{{ route('layanan') }}"><i class="fa-solid fa-list-check"></i>Layanan Desa</a></li>
                    <li><a href="{{ route('dokumen') }}"><i class="fa-regular fa-folder-open"></i>Dokumen</a></li>
                    <li><a href="{{ route('apbdesa') }}"><i class="fa-solid fa-money-bill-wave"></i>APBDesa</a></li>
                    <li><a href="{{ route('potensi') }}"><i class="fa-solid fa-store"></i>UMKM</a></li>
                </ul>
            </div>

            <div>
                <h4>Contact Us</h4>
                <div class="kkn-contact-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <p>Desa Matobe, Kec. Siberut Selatan<br>Kabupaten Kepulauan Mentawai<br>Sumatera Barat</p>
                </div>
                <div class="kkn-contact-item">
                    <i class="fa-regular fa-envelope"></i>
                    <p>{{ $siteData['email'] ?? $site['email'] ?? 'kknmatobe2026@gmail.com' }}</p>
                </div>
            </div>
        </div>

        <div class="kkn-footer-bottom">
            <span>@2026 KKN MATOBE UNP.</span>
            <b>Built with Sahrul Amin</b>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');
    const header = document.getElementById('siteHeader');
    const visitBox = document.getElementById('visitBox');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function () {
            navMenu.classList.toggle('show');
        });
    }

    document.querySelectorAll('.nav-item.has-dropdown > .nav-toggle').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
            if (window.innerWidth <= 991 || isTouchDevice) {
                e.preventDefault();
                const parent = btn.parentElement;
                document.querySelectorAll('.nav-item.has-dropdown.open').forEach(function (item) {
                    if (item !== parent) item.classList.remove('open');
                });
                parent.classList.toggle('open');
            }
        });
    });

    function updateHeader() {
        if (!header) return;
        if (header.classList.contains('home-transparent') || header.classList.contains('dashboard-transparent')) {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
    }

    updateHeader();
    window.addEventListener('scroll', updateHeader);

    if (visitBox) {
        visitBox.addEventListener('click', function () {
            visitBox.classList.toggle('open');
        });
    }
});
</script>

@stack('scripts')
</body>
</html>
