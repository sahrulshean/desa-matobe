@extends('layouts.app')
@section('title')
{{ $lembaga->nama_lembaga ?? $lembaga->judul ?? "Lembaga Desa" }} - Desa Matobe
@endsection
@section('content')
<section class="section"><div class="container"><a class="read-link" href="{{ route('lembaga') }}">← Kembali</a><article class="article-card" style="margin-top:18px;"><h1>{{ $lembaga->nama_lembaga ?? $lembaga->judul ?? "Lembaga Desa" }}</h1><div class="article-body" style="white-space:pre-line;">{{ $lembaga->deskripsi ?? $lembaga->isi ?? "" }}</div></article></div></section>
@endsection