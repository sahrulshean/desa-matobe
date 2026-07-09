@extends('layouts.app')
@section('title', $potensi->judul . ' - Desa Matobe')
@section('content')
<section class="section">
    <div class="container article-layout">
        <article class="article-card">
            <span class="card-chip">UMKM Desa Matobe</span>
            <h1>{{ $potensi->judul }}</h1>
            <div class="article-meta">Kategori: {{ $potensi->kategori ?? 'UMKM' }} · Produk unggulan warga lokal</div>
            <div class="article-hero-illustration">
                @if(!empty($potensi->gambar))
                    <img src="{{ asset('uploads/potensi/' . $potensi->gambar) }}" alt="{{ $potensi->judul }}">
                @else
                    <img src="{{ asset('images/illustrations/umkm.svg') }}" alt="Ilustrasi UMKM">
                @endif
            </div>
            <div class="article-body" style="white-space:pre-line;">{{ $potensi->deskripsi ?? '' }}</div>
        </article>
        <aside class="sidebar-card">
            <h3>Dukungan Produk Lokal</h3>
            <p>Halaman ini menampilkan potensi usaha dan karya warga Desa Matobe yang dapat dipromosikan kepada masyarakat luas.</p>
            <div class="side-list">
                <a href="{{ route('potensi') }}">Lihat semua UMKM</a>
                <a href="{{ route('kontak') }}">Hubungi pemerintah desa</a>
                <a href="{{ route('pengaduan') }}">Kirim masukan promosi</a>
            </div>
        </aside>
    </div>
</section>
@endsection
