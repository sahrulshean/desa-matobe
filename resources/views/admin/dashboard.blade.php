@extends('layouts.app')

@section('title', 'Dashboard Admin - KKN MATOBE UNP 2026')
@section('body_class', 'admin-dashboard-page')
@section('header_class', 'dashboard-transparent')

@section('content')

<section class="section">
    <div class="container">

        <div style="margin-bottom:28px;">
            <h1 class="section-title">
                Dashboard Admin
            </h1>

            <p class="section-subtitle">
                Halaman ini digunakan untuk memantau dan mengelola seluruh konten Website Sistem Informasi Desa Matobe.
            </p>
        </div>

        <div class="dashboard-hero">
            <div>
                <span class="dashboard-label">Admin Website Desa</span>

                <h2>
                    Selamat datang di Dashboard Admin
                </h2>

                <p>
                    Kelola berita, pengumuman, data desa, layanan, galeri, bansos,
                    stunting, pembangunan desa, APBDesa, dan pengaduan masyarakat
                    melalui halaman ini.
                </p>
            </div>

            <div class="dashboard-summary">
                <div>
                    <strong>{{ number_format($totalPenduduk ?? 0, 0, ',', '.') }}</strong>
                    <span>Total Penduduk</span>
                </div>

                <div>
                    <strong>{{ number_format($totalKK ?? 0, 0, ',', '.') }}</strong>
                    <span>Total KK</span>
                </div>
            </div>
        </div>

        <div style="margin:34px 0 20px;">
            <h2 class="dashboard-heading">
                Ringkasan Data Website
            </h2>
        </div>

        <div class="dashboard-grid">
            <a href="{{ route('admin.berita.index') }}" class="dashboard-card">
                <span>Berita Desa</span>
                <strong>{{ number_format($jumlahBerita ?? 0, 0, ',', '.') }}</strong>
                <p>{{ number_format($jumlahBeritaTampil ?? 0, 0, ',', '.') }} published, {{ number_format($jumlahBeritaDraft ?? 0, 0, ',', '.') }} draft</p>
            </a>

            <a href="{{ route('admin.pengumuman.index') }}" class="dashboard-card">
                <span>Pengumuman</span>
                <strong>{{ number_format($jumlahPengumuman ?? 0, 0, ',', '.') }}</strong>
                <p>{{ number_format($jumlahPengumumanTampil ?? 0, 0, ',', '.') }} published, {{ number_format($jumlahPengumumanDraft ?? 0, 0, ',', '.') }} draft</p>
            </a>

            <a href="{{ route('admin.profil-desa.index') }}" class="dashboard-card">
                <span>Profil Desa</span>
                <strong>{{ number_format($jumlahProfil ?? 0, 0, ',', '.') }}</strong>
                <p>Data profil, sejarah, visi, dan misi desa.</p>
            </a>

            <a href="{{ route('admin.dusun.index') }}" class="dashboard-card">
                <span>Data Dusun</span>
                <strong>{{ number_format($jumlahDusun ?? 0, 0, ',', '.') }}</strong>
                <p>Data 12 dusun dan kependudukan desa.</p>
            </a>

            <a href="{{ route('admin.perangkat-desa.index') }}" class="dashboard-card">
                <span>Perangkat Desa</span>
                <strong>{{ number_format($jumlahPerangkat ?? 0, 0, ',', '.') }}</strong>
                <p>Struktur pemerintahan Desa Matobe.</p>
            </a>

            <a href="{{ route('admin.lembaga-desa.index') }}" class="dashboard-card">
                <span>Lembaga Desa</span>
                <strong>{{ number_format($jumlahLembaga ?? 0, 0, ',', '.') }}</strong>
                <p>BPD, PKK, Karang Taruna, dan lembaga lainnya.</p>
            </a>

            <a href="{{ route('admin.agenda.index') }}" class="dashboard-card">
                <span>Agenda Desa</span>
                <strong>{{ number_format($jumlahAgenda ?? 0, 0, ',', '.') }}</strong>
                <p>Agenda kegiatan resmi desa.</p>
            </a>

            <a href="{{ route('admin.potensi-desa.index') }}" class="dashboard-card">
                <span>Potensi Desa</span>
                <strong>{{ number_format($jumlahPotensi ?? 0, 0, ',', '.') }}</strong>
                <p>Potensi alam, budaya, ekonomi, UMKM, dan wisata.</p>
            </a>

            <a href="{{ route('admin.layanan.index') }}" class="dashboard-card">
                <span>Layanan Desa</span>
                <strong>{{ number_format($jumlahLayanan ?? 0, 0, ',', '.') }}</strong>
                <p>Informasi layanan dan persyaratan administrasi.</p>
            </a>

            <a href="{{ route('admin.faq.index') }}" class="dashboard-card">
                <span>FAQ</span>
                <strong>{{ number_format($jumlahFaq ?? 0, 0, ',', '.') }}</strong>
                <p>Pertanyaan umum masyarakat desa.</p>
            </a>

            <a href="{{ route('admin.bansos-desa.index') }}" class="dashboard-card dashboard-card-new">
                <span>Bansos Desa</span>
                <strong>{{ number_format($jumlahBansos ?? 0, 0, ',', '.') }}</strong>
                <p>Data bantuan sosial berdasarkan program, dusun, dan tahun.</p>
            </a>

            <a href="{{ route('admin.stunting-desa.index') }}" class="dashboard-card dashboard-card-new">
                <span>Data Stunting</span>
                <strong>{{ number_format($jumlahStunting ?? 0, 0, ',', '.') }}</strong>
                <p>Data pemeriksaan balita dan kasus stunting desa.</p>
            </a>

            <a href="{{ route('admin.pembangunan-desa.index') }}" class="dashboard-card dashboard-card-new">
                <span>Pembangunan Desa</span>
                <strong>{{ number_format($jumlahPembangunan ?? 0, 0, ',', '.') }}</strong>
                <p>Data kegiatan pembangunan, anggaran, realisasi, dan progres.</p>
            </a>

            <a href="{{ route('admin.galeri.index') }}" class="dashboard-card">
                <span>Galeri</span>
                <strong>{{ number_format($jumlahGaleri ?? 0, 0, ',', '.') }}</strong>
                <p>Dokumentasi kegiatan, pembangunan, dan masyarakat.</p>
            </a>

            <a href="{{ route('admin.dokumen.index') }}" class="dashboard-card">
                <span>Dokumen Desa</span>
                <strong>{{ number_format($jumlahDokumen ?? 0, 0, ',', '.') }}</strong>
                <p>File dokumen publik yang bisa diunduh masyarakat.</p>
            </a>

            <a href="{{ route('admin.pengaduan.index') }}" class="dashboard-card">
                <span>Pengaduan</span>
                <strong>{{ number_format($jumlahPengaduan ?? 0, 0, ',', '.') }}</strong>
                <p>Laporan dan aspirasi masyarakat.</p>
            </a>

            <a href="{{ route('admin.apbdesa.index') }}" class="dashboard-card">
                <span>APBDesa</span>
                <strong>{{ number_format($jumlahApbdesa ?? 0, 0, ',', '.') }}</strong>
                <p>Transparansi anggaran dan realisasi desa.</p>
            </a>

            <a href="{{ route('admin.statistik-penduduk.index') }}" class="dashboard-card">
                <span>Statistik Penduduk</span>
                <strong>{{ number_format($jumlahStatistik ?? 0, 0, ',', '.') }}</strong>
                <p>Data statistik kependudukan desa.</p>
            </a>
        </div>

        <div style="margin:40px 0 20px;">
            <h2 class="dashboard-heading">
                Ringkasan APBDesa
            </h2>
        </div>

        <div class="finance-grid">
            <div class="finance-card">
                <span>Total Anggaran</span>
                <strong>Rp {{ number_format($totalAnggaranApbdesa ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="finance-card">
                <span>Total Realisasi</span>
                <strong>Rp {{ number_format($totalRealisasiApbdesa ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="finance-card">
                <span>Sisa Anggaran</span>
                <strong>Rp {{ number_format(($totalAnggaranApbdesa ?? 0) - ($totalRealisasiApbdesa ?? 0), 0, ',', '.') }}</strong>
            </div>
        </div>

        <div style="margin:40px 0 20px;">
            <h2 class="dashboard-heading">
                Menu Cepat Admin
            </h2>
        </div>

        <div class="quick-admin-grid">
            <a href="{{ route('admin.berita.create') }}" class="quick-admin-card">
                + Tambah Berita
            </a>

            <a href="{{ route('admin.pengumuman.create') }}" class="quick-admin-card">
                + Tambah Pengumuman
            </a>

            <a href="{{ route('admin.agenda.create') }}" class="quick-admin-card">
                + Tambah Agenda
            </a>

            <a href="{{ route('admin.bansos-desa.create') }}" class="quick-admin-card">
                + Tambah Bansos
            </a>

            <a href="{{ route('admin.stunting-desa.create') }}" class="quick-admin-card">
                + Tambah Stunting
            </a>

            <a href="{{ route('admin.pembangunan-desa.create') }}" class="quick-admin-card">
                + Tambah Pembangunan
            </a>

            <a href="{{ route('admin.galeri.create') }}" class="quick-admin-card">
                + Tambah Galeri
            </a>

            <a href="{{ route('admin.dokumen.create') }}" class="quick-admin-card">
                + Tambah Dokumen
            </a>

            <a href="{{ route('admin.pengaturan.index') }}" class="quick-admin-card">
                Pengaturan Website
            </a>

            <a href="{{ route('beranda') }}" class="quick-admin-card" target="_blank">
                Lihat Website
            </a>
        </div>

    </div>
</section>

<style>
    .dashboard-hero {
        display: grid;
        grid-template-columns: 1.4fr .6fr;
        gap: 22px;
        align-items: center;
        background:
            linear-gradient(135deg, rgba(15, 118, 110, .96), rgba(15, 23, 42, .88));
        color: white;
        border-radius: 26px;
        padding: 30px;
        box-shadow: var(--shadow);
    }

    .dashboard-label {
        display: inline-flex;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .2);
        color: white;
        border-radius: 999px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 16px;
    }

    .dashboard-hero h2 {
        font-size: 32px;
        margin-bottom: 10px;
        color: white;
    }

    .dashboard-hero p {
        color: #e2e8f0;
        line-height: 1.8;
        max-width: 760px;
    }

    .dashboard-summary {
        display: grid;
        gap: 14px;
    }

    .dashboard-summary div {
        background: rgba(255, 255, 255, .13);
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 18px;
        padding: 18px;
    }

    .dashboard-summary strong {
        display: block;
        font-size: 28px;
        color: white;
    }

    .dashboard-summary span {
        color: #cbd5e1;
        font-size: 14px;
        font-weight: 700;
    }

    .dashboard-heading {
        color: var(--dark);
        font-size: 26px;
        font-weight: 900;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .dashboard-card {
        display: block;
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: var(--shadow);
        padding: 22px;
        text-decoration: none;
        color: var(--text);
        transition: .2s;
        min-height: 160px;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        border-color: rgba(15, 118, 110, .25);
    }

    .dashboard-card span {
        display: inline-flex;
        background: var(--primary-soft);
        color: var(--primary);
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 900;
        margin-bottom: 14px;
    }

    .dashboard-card strong {
        display: block;
        color: var(--dark);
        font-size: 32px;
        font-weight: 900;
        margin-bottom: 8px;
    }

    .dashboard-card p {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .dashboard-card-new {
        border-color: rgba(245, 158, 11, .35);
        background: linear-gradient(180deg, #ffffff, #fffbeb);
    }

    .finance-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .finance-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: var(--shadow);
        padding: 22px;
    }

    .finance-card span {
        display: block;
        color: var(--muted);
        font-weight: 800;
        margin-bottom: 10px;
    }

    .finance-card strong {
        display: block;
        color: var(--primary);
        font-size: 24px;
        font-weight: 900;
    }

    .quick-admin-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
    }

    .quick-admin-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: var(--shadow);
        padding: 16px;
        text-decoration: none;
        color: var(--dark);
        font-weight: 900;
        text-align: center;
        transition: .2s;
    }

    .quick-admin-card:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 1100px) {
        .dashboard-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .quick-admin-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 850px) {
        .dashboard-hero,
        .finance-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .dashboard-grid,
        .quick-admin-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-hero {
            padding: 22px;
        }

        .dashboard-hero h2 {
            font-size: 26px;
        }
    }
</style>

@endsection