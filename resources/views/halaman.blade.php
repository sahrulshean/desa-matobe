@extends('layouts.app')
@section('title', ($halaman->judul ?? 'Halaman') . ' - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>$halaman->judul ?? 'Halaman','subtitle'=>'Informasi Pemerintah Desa Matobe.'])
<section class="section-sm"><div class="container"><article class="article-card"><div class="article-body">{!! nl2br(e($halaman->isi ?? '')) !!}</div></article></div></section>
@endsection