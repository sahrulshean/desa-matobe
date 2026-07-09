@extends('layouts.app')
@section('title')
{{ $dokumen->judul }} - Desa Matobe
@endsection
@section('content')
<section class="section"><div class="container"><a class="read-link" href="{{ route('dokumen') }}">← Kembali</a><article class="article-card" style="margin-top:18px;"><h1>{{ $dokumen->judul }}</h1><div class="article-body" style="white-space:pre-line;">{{ $dokumen->deskripsi ?? "" }}</div></article></div></section>
@endsection