@extends('layouts.app')
@section('title', $layanan->judul . ' - Desa Matobe')
@section('content')
@php
    $faqItems = \App\Models\Faq::where('status', 'published')->orderBy('urutan')->take(4)->get();
@endphp
<section class="section">
    <div class="container article-layout">
        <article class="article-card">
            <span class="card-chip">Layanan Desa</span>
            <h1>{{ $layanan->judul }}</h1>
            <div class="article-meta">Layanan administrasi desa untuk membantu kebutuhan dokumen masyarakat Desa Matobe.</div>
            <div class="article-hero-illustration">
                <img src="{{ asset('images/illustrations/layanan.svg') }}" alt="Ilustrasi layanan desa">
            </div>
            <div class="article-body" style="white-space:pre-line;">{{ $layanan->deskripsi ?? '' }}</div>

            @if(!empty($layanan->persyaratan))
                <div class="detail-box">
                    <h3>Persyaratan</h3>
                    <div class="article-body" style="white-space:pre-line;">{{ $layanan->persyaratan }}</div>
                </div>
            @endif

            @if(!empty($layanan->waktu_layanan))
                <div class="detail-box detail-box-soft">
                    <h3>Waktu Layanan</h3>
                    <p>{{ $layanan->waktu_layanan }}</p>
                </div>
            @endif
        </article>

        <aside class="sidebar-card sidebar-stack">
            <div>
                <h3>FAQ Layanan</h3>
                <div class="side-list">
                    @forelse($faqItems as $faq)
                        <a href="{{ route('faq') }}">{{ $faq->pertanyaan }}</a>
                    @empty
                        <span class="empty-mini">Belum ada FAQ.</span>
                    @endforelse
                </div>
            </div>

            <div>
                <h3>Persyaratan Administrasi</h3>
                <p>Daftar syarat umum layanan administrasi dapat dilihat pada halaman persyaratan.</p>
                <a class="read-link" href="{{ route('persyaratan') }}">Lihat persyaratan</a>
            </div>

            <div>
                <h3>Pengaduan</h3>
                <p>Jika Anda memiliki kendala dalam proses layanan, silakan kirim pengaduan secara online.</p>
                <a class="read-link" href="{{ route('pengaduan') }}">Kirim pengaduan</a>
            </div>
        </aside>
    </div>
</section>
@endsection
