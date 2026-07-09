@extends('layouts.app')
@section('title', $pengumuman->judul . ' - Desa Matobe')
@section('content')
@php
    $pengumumanTerbaru = \App\Models\Pengumuman::where('status', 'published')
        ->where('id', '!=', $pengumuman->id)
        ->latest('tanggal_publish')
        ->take(4)
        ->get();
@endphp
<section class="section">
    <div class="container article-layout">
        <article class="article-card">
            <span class="card-chip">Pengumuman Desa</span>
            <h1>{{ $pengumuman->judul }}</h1>
            <div class="article-meta">{{ $pengumuman->tanggal_format }} · Informasi Resmi Pemerintah Desa Matobe</div>
            <div class="article-hero-illustration">
                <img src="{{ asset('images/illustrations/pengumuman.svg') }}" alt="Ilustrasi pengumuman">
            </div>
            <div class="article-body">{!! nl2br(e($pengumuman->isi ?? '')) !!}</div>
        </article>
        <aside class="sidebar-card">
            <h3>Pengumuman Terbaru</h3>
            <p>Informasi terbaru agar masyarakat tidak tertinggal pemberitahuan penting dari desa.</p>
            <div class="side-list">
                @forelse($pengumumanTerbaru as $item)
                    <a href="{{ route('pengumuman.detail', $item->slug) }}">{{ $item->judul }}</a>
                @empty
                    <span class="empty-mini">Belum ada pengumuman lain.</span>
                @endforelse
            </div>
            <a class="read-link" href="{{ route('pengumuman') }}">Lihat semua pengumuman</a>
        </aside>
    </div>
</section>
@endsection
