@extends('layouts.app')
@section('title','Wilayah Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Wilayah Desa','subtitle'=>'Informasi wilayah desa Desa Matobe.'])
<section class="section-sm"><div class="container"><article class="article-card"><div class="article-body" style="white-space:pre-line;">{{ $profil->isi ?? 'Wilayah Desa Matobe berada di Kecamatan Sipora Selatan, Kabupaten Kepulauan Mentawai, Sumatera Barat.' }}</div></article></div></section>
@endsection