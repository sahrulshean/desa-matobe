@extends('layouts.app')
@section('title', $berita->judul . ' - Desa Matobe')
@section('content')
<section class="section"><div class="container article-layout"><article class="article-card"><a class="read-link" href="{{ route('berita') }}">/ Berita Desa Matobe</a><h1>{{ $berita->judul }}</h1><div class="article-meta">{{ $berita->tanggal_format }} · Ditulis oleh {{ $berita->penulis }} · Dilihat {{ $berita->views }} kali</div><div class="article-body">{!! nl2br(e($berita->isi)) !!}</div></article><aside class="sidebar-card"><h3>Berita Terbaru</h3><p>Informasi dan kegiatan terbaru Pemerintah Desa Matobe.</p><a class="read-link" href="{{ route('berita') }}">Lihat semua berita</a></aside></div></section>
@endsection