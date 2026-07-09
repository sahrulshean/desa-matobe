<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $site['nama_desa'] ?? 'Desa Matobe')</title>

    <meta name="description" content="{{ $site['deskripsi_hero'] ?? 'Website Sistem Informasi Desa Matobe' }}">
    <meta name="keywords" content="Desa Matobe, Kepulauan Mentawai, Website Desa, Sistem Informasi Desa">
    <meta name="author" content="{{ $site['nama_desa'] ?? 'Desa Matobe' }}">

    <style>
        :root {
            --primary: #034AA6;
            --primary-dark: #023675;
            --primary-soft: #eef5ff;
            --secondary: #f59e0b;
            --dark: #0f172a;
            --text: #334155;
            --muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --white: #ffffff;
            --danger: #dc2626;
            --shadow: 0 12px 35px rgba(15, 23, 42, .08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: min(1180px, calc(100% - 32px));
            margin: auto;
        }

        .section {
            padding: 70px 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 12px;
            padding: 11px 18px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
            font-size: 14px;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        input,
        textarea,
        select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 14px;
            outline: none;
            font-size: 15px;
            background: white;
            color: var(--text);
            font-family: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        label {
            display: block;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 7px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(3, 74, 166, .12);
        }

        .topbar {
            background: var(--dark);
            color: #cbd5e1;
            font-size: 14px;
            padding: 9px 0;
        }

        .topbar-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .navbar-inner {
            min-height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 54px;
            height: 54px;
            border-radius: 0;
            background: transparent;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: visible;
            box-shadow: none;
        }

        .brand-logo img {
            width: 54px;
            height: 54px;
            object-fit: contain;
            display: block;
        }

        .brand-text strong {
            display: block;
            color: var(--dark);
            font-size: 17px;
            line-height: 1.2;
        }

        .brand-text span {
            color: var(--muted);
            font-size: 13px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
        }

        .nav-menu > li {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--dark);
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
            background: transparent;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .nav-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 270px;
            max-height: calc(100vh - 95px);
            overflow-y: auto;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 10px;
            display: none;
            z-index: 80;
        }

        .dropdown-right {
            left: auto;
            right: 0;
            min-width: 310px;
        }

        .dropdown a {
            display: block;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--text);
            font-size: 14px;
            font-weight: 700;
        }

        .dropdown a:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .nav-menu > li:hover .dropdown {
            display: block;
        }

        .mobile-toggle {
            display: none;
            border: 1px solid var(--border);
            background: white;
            color: var(--dark);
            border-radius: 12px;
            padding: 9px 12px;
            font-size: 20px;
            cursor: pointer;
        }

        .logout-form {
            margin: 0;
        }

        .floating-pengaduan {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 40;
            background: var(--secondary);
            color: white;
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 999px;
            font-weight: 900;
            box-shadow: 0 15px 35px rgba(245, 158, 11, .35);
        }

        .hero {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(3, 74, 166, .94), rgba(15, 23, 42, .82)),
                url("{{ asset('images/default-desa.jpg') }}") center/cover no-repeat;
            color: white;
            padding: 90px 0 70px;
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 36px;
            align-items: center;
        }

        .hero-label,
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .15);
            color: white;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 999px;
            padding: 9px 14px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .hero h1,
        .hero-title {
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.08;
            margin-bottom: 18px;
            color: white;
            font-weight: 900;
        }

        .hero p,
        .hero-desc {
            font-size: 17px;
            color: #e2e8f0;
            max-width: 760px;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .hero-stats,
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 26px;
        }

        .hero-stat,
        .stat-item {
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 16px;
            padding: 18px;
            color: white;
        }

        .hero-stat strong,
        .stat-item strong {
            display: block;
            font-size: 22px;
            color: white;
        }

        .hero-stat span,
        .stat-item span {
            color: #cbd5e1;
            font-size: 13px;
        }

        .hero-card {
            background: rgba(255, 255, 255, .96);
            color: var(--dark);
            border-radius: 26px;
            padding: 28px;
            box-shadow: var(--shadow);
        }

        .hero-card h2,
        .hero-card h3 {
            color: var(--dark);
            margin-bottom: 12px;
        }

        .hero-card p {
            color: var(--muted);
        }

        .quick-grid,
        .explore-grid,
        .news-grid,
        .berita-grid {
            display: grid;
            gap: 20px;
        }

        .quick-grid {
            grid-template-columns: repeat(6, 1fr);
        }

        .explore-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .news-grid,
        .berita-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .quick-card,
        .explore-card,
        .news-card,
        .berita-card,
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 22px;
            text-decoration: none;
            color: var(--text);
            transition: .2s;
        }

        .quick-card:hover,
        .explore-card:hover,
        .news-card:hover,
        .berita-card:hover,
        .card:hover {
            transform: translateY(-3px);
            border-color: rgba(3, 74, 166, .25);
        }

        .quick-card h3,
        .explore-card h3,
        .news-card h3,
        .berita-card h3,
        .card h3 {
            color: var(--dark);
            margin-bottom: 8px;
        }

        .quick-card p,
        .explore-card p,
        .news-card p,
        .berita-card p,
        .card p {
            color: var(--muted);
        }

        .section-title {
            font-size: 34px;
            color: var(--dark);
            margin-bottom: 10px;
            font-weight: 900;
        }

        .section-subtitle {
            color: var(--muted);
            max-width: 760px;
            margin-bottom: 28px;
        }

        .card-image,
        .news-image,
        .berita-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 16px;
        }

        .footer {
            background: var(--dark);
            color: #cbd5e1;
            padding: 50px 0 20px;
            margin-top: 40px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1fr;
            gap: 28px;
            margin-bottom: 32px;
        }

        .footer h3,
        .footer h4 {
            color: white;
            margin-bottom: 12px;
        }

        .footer p,
        .footer a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
        }

        .footer a:hover {
            color: white;
        }

        .footer-links {
            display: grid;
            gap: 8px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .12);
            padding-top: 18px;
            text-align: center;
            font-size: 14px;
            color: #94a3b8;
        }

        @media (max-width: 1050px) {
            .mobile-toggle {
                display: block;
            }

            .nav-menu {
                position: absolute;
                top: 74px;
                left: 0;
                width: 100%;
                background: white;
                border-bottom: 1px solid var(--border);
                box-shadow: var(--shadow);
                padding: 14px 16px 18px;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }

            .nav-menu.show {
                display: flex;
            }

            .nav-menu > li {
                width: 100%;
            }

            .nav-link {
                width: 100%;
                justify-content: space-between;
            }

            .dropdown,
            .dropdown-right {
                position: static;
                display: block;
                box-shadow: none;
                border: none;
                padding: 4px 0 4px 12px;
                min-width: 0;
                max-height: none;
                overflow: visible;
            }

            .dropdown a {
                padding: 8px 10px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
            }

            .quick-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .explore-grid,
            .news-grid,
            .berita-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            .section {
                padding: 48px 0;
            }

            .brand-text strong {
                font-size: 15px;
            }

            .brand-text span {
                display: none;
            }

            .topbar {
                font-size: 12px;
            }

            .hero {
                padding: 64px 0 48px;
            }

            .hero-stats,
            .stats-grid,
            .quick-grid,
            .explore-grid,
            .news-grid,
            .berita-grid {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                flex-direction: column;
            }

            .hero-actions .btn {
                width: 100%;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .floating-pengaduan {
                right: 14px;
                bottom: 14px;
                padding: 12px 14px;
                font-size: 13px;
            }
        }
    
/* ===== V7 FOOTER & HEADER TEXT FIX ===== */
/* Header sudah menggunakan logo Kabupaten Mentawai, teks brand diganti via Blade */

.kkn-footer-list i,
.kkn-contact-item i {
    color: #ffffff !important;
}

/* Ikon kontak tetap berbentuk tombol, tetapi icon-nya putih seperti referensi */
.kkn-contact-item i {
    background: rgba(255,255,255,.12) !important;
    border: 1px solid rgba(255,255,255,.18) !important;
}

/* Rapikan area label logo KKN pada footer */
.kkn-logo-card strong {
    color: #ffffff !important;
    font-weight: 900 !important;
    letter-spacing: .1px !important;
}
.kkn-logo-card p {
    margin: 0 !important;
}

/* Footer bawah lebih rapi dan sejajar */
.kkn-footer-bottom {
    width: 100% !important;
    margin-top: 34px !important;
    padding: 20px 0 2px !important;
    border-top: 1px solid rgba(255,255,255,.22) !important;
    color: rgba(255,255,255,.94) !important;
    text-align: center !important;
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 6px !important;
    font-size: 14px !important;
    line-height: 1.6 !important;
}
.kkn-footer-bottom span,
.kkn-footer-bottom b {
    color: #ffffff !important;
}
.kkn-footer-bottom b {
    font-weight: 900 !important;
}

/* Agar footer tetap proporsional di layar kecil */
@media (max-width: 991px) {
    .kkn-footer-bottom {
        margin-top: 28px !important;
        padding-top: 18px !important;
    }
}

</style>

    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/kkn-matobe-force.css') }}?v={{ file_exists(public_path('css/kkn-matobe-force.css')) ? filemtime(public_path('css/kkn-matobe-force.css')) : time() }}">
</head>
<body class="{{ request()->routeIs('admin.dashboard') ? 'admin-dashboard-page' : '' }}">

    <div class="topbar">
        <div class="container topbar-inner">
            <div>
                {{ $site['alamat'] ?? 'Desa Matobe, Kepulauan Mentawai' }}
            </div>

            <div>
                {{ $site['email'] ?? 'desamatobe@gmail.com' }}
                |
                {{ $site['nomor_hp'] ?? '08xxxxxxxxxx' }}
            </div>
        </div>
    </div>

    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('beranda') }}" class="brand">
                <div class="brand-logo"><img src="{{ asset('images/logo-kepulauan-mentawai.png') }}" alt="Logo Kabupaten Kepulauan Mentawai"></div>
                <div class="brand-text">
                    <strong>DESA MATOBE</strong>
                    <span>Kecamatan Sipora Selatan, Kepulauan Mentawai</span>
                </div>
            </a>

            <button class="mobile-toggle" type="button" onclick="toggleMenu()">
                ☰
            </button>

            <ul class="nav-menu" id="navMenu">
                <li>
                    <a href="{{ route('beranda') }}" class="nav-link">Beranda</a>
                </li>

                <li>
                    <span class="nav-link">Profil ▾</span>

                    <div class="dropdown">
                        <a href="{{ route('profil') }}">Profil Desa</a>
                        <a href="{{ route('pemerintahan') }}">Pemerintahan Desa</a>
                        <a href="{{ route('lembaga') }}">Lembaga Desa</a>
                        <a href="{{ route('data-desa') }}">Data 12 Dusun</a>
                        <a href="{{ route('wilayah') }}">Wilayah Desa</a>
                        <a href="{{ route('peta') }}">Peta Desa</a>
                    </div>
                </li>

                <li>
                    <span class="nav-link">Informasi ▾</span>

                    <div class="dropdown">
                        <a href="{{ route('berita') }}">Berita Desa</a>
                        <a href="{{ route('pengumuman') }}">Pengumuman</a>
                        <a href="{{ route('agenda') }}">Agenda Desa</a>
                        <a href="{{ route('dokumen') }}">Dokumen Desa</a>
                        <a href="{{ route('bansos') }}">Bansos Desa</a>
                        <a href="{{ route('stunting') }}">Data Stunting</a>
                        <a href="{{ route('pembangunan') }}">Pembangunan Desa</a>
                        <a href="{{ route('galeri') }}">Semua Galeri</a>
                        <a href="{{ route('galeri.kategori', 'kegiatan') }}">Foto Kegiatan</a>
                        <a href="{{ route('galeri.kategori', 'pembangunan') }}">Galeri Pembangunan</a>
                        <a href="{{ route('galeri.kategori', 'pemerintahan') }}">Pemerintahan Desa</a>
                        <a href="{{ route('galeri.kategori', 'masyarakat') }}">Masyarakat</a>
                        <a href="{{ route('apbdesa') }}">APBDesa</a>
                        <a href="{{ route('statistik') }}">Statistik Kependudukan</a>
                    </div>
                </li>

                <li>
                    <span class="nav-link">Potensi ▾</span>

                    <div class="dropdown">
                        <a href="{{ route('potensi') }}">Semua Potensi</a>
                        <a href="{{ route('potensi.kategori', 'alam') }}">Potensi Alam</a>
                        <a href="{{ route('potensi.kategori', 'budaya') }}">Potensi Budaya</a>
                        <a href="{{ route('potensi.kategori', 'ekonomi') }}">Potensi Ekonomi</a>
                        <a href="{{ route('potensi.kategori', 'umkm') }}">UMKM</a>
                        <a href="{{ route('potensi.kategori', 'wisata') }}">Wisata</a>
                    </div>
                </li>

                <li>
                    <span class="nav-link">Layanan ▾</span>

                    <div class="dropdown">
                        <a href="{{ route('layanan') }}">Semua Layanan</a>
                        <a href="{{ route('informasi-layanan') }}">Informasi Layanan</a>
                        <a href="{{ route('persyaratan') }}">Persyaratan Administrasi</a>
                        <a href="{{ route('faq') }}">FAQ</a>
                        <a href="{{ route('pengaduan') }}">Pengaduan Masyarakat</a>
                    </div>
                </li>

                <li>
                    <a href="{{ route('pengaduan') }}" class="nav-link">Pengaduan</a>
                </li>

                <li>
                    <a href="{{ route('pencarian') }}" class="nav-link">Cari</a>
                </li>

                <li>
                    <a href="{{ route('kontak') }}" class="nav-link">Kontak</a>
                </li>

                @auth
                    <li>
                        <span class="nav-link">Admin ▾</span>

                        <div class="dropdown dropdown-right">
                            <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            <a href="{{ route('admin.berita.index') }}">Kelola Berita</a>
                            <a href="{{ route('admin.pengumuman.index') }}">Kelola Pengumuman</a>
                            <a href="{{ route('admin.profil-desa.index') }}">Kelola Profil Desa</a>
                            <a href="{{ route('admin.dusun.index') }}">Kelola Data Dusun</a>
                            <a href="{{ route('admin.perangkat-desa.index') }}">Kelola Perangkat Desa</a>
                            <a href="{{ route('admin.lembaga-desa.index') }}">Kelola Lembaga Desa</a>
                            <a href="{{ route('admin.agenda.index') }}">Kelola Agenda Desa</a>
                            <a href="{{ route('admin.potensi-desa.index') }}">Kelola Potensi Desa</a>
                            <a href="{{ route('admin.layanan.index') }}">Kelola Layanan Desa</a>
                            <a href="{{ route('admin.faq.index') }}">Kelola FAQ</a>
                            <a href="{{ route('admin.bansos-desa.index') }}">Kelola Bansos Desa</a>
                            <a href="{{ route('admin.stunting-desa.index') }}">Kelola Data Stunting</a>
                            <a href="{{ route('admin.pembangunan-desa.index') }}">Kelola Pembangunan Desa</a>
                            <a href="{{ route('admin.galeri.index') }}">Kelola Galeri</a>
                            <a href="{{ route('admin.dokumen.index') }}">Kelola Dokumen Desa</a>
                            <a href="{{ route('admin.pengaduan.index') }}">Kelola Pengaduan</a>
                            <a href="{{ route('admin.apbdesa.index') }}">Kelola APBDesa</a>
                            <a href="{{ route('admin.statistik-penduduk.index') }}">Kelola Statistik Penduduk</a>
                            <a href="{{ route('admin.pengaturan.index') }}">Pengaturan Website</a>
                        </div>
                    </li>

                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                            @csrf

                            <button type="submit" class="nav-link" style="color:#dc2626;">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <a href="{{ route('pengaduan') }}" class="floating-pengaduan">
        Pengaduan
    </a>

    <footer class="footer kkn-footer">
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
        function toggleMenu() {
            const menu = document.getElementById('navMenu');

            if (menu) {
                menu.classList.toggle('show');
            }
        }
    </script>

    @stack('scripts')
</body>
</html>