@extends('layouts.app')
@section('title')
{{ $profil->judul }} - Desa Matobe
@endsection
@section('content')
<section class="section"><div class="container"><a class="read-link" href="{{ route('profil') }}">← Kembali</a><article class="article-card" style="margin-top:18px;"><h1>{{ $profil->judul }}</h1><div class="article-body" style="white-space:pre-line;">{{ $profil->isi }}</div></article></div></section>
@endsection