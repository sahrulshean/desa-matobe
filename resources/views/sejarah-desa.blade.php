@extends('layouts.app')
@section('title','Sejarah Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Sejarah Desa','subtitle'=>'Informasi sejarah desa Desa Matobe.'])
<section class="section-sm"><div class="container"><article class="article-card"><div class="article-body" style="white-space:pre-line;">{{ $profil->isi ?? 'Desa Matobe merupakan salah satu desa di Kecamatan Sipora Selatan, Kabupaten Kepulauan Mentawai, Sumatera Barat. Desa ini memiliki potensi alam, budaya, dan kehidupan masyarakat yang kuat dalam menjaga nilai gotong royong.' }}</div></article></div></section>
@endsection