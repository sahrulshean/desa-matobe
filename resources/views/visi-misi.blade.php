@extends('layouts.app')
@section('title','Visi dan Misi - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Visi dan Misi','subtitle'=>'Informasi visi dan misi Desa Matobe.'])
<section class="section-sm"><div class="container"><article class="article-card"><div class="article-body" style="white-space:pre-line;">{{ $profil->isi ?? 'Visi Desa Matobe adalah mewujudkan desa yang maju, mandiri, transparan, dan sejahtera. Misi desa meliputi peningkatan pelayanan publik, penguatan ekonomi masyarakat, pembangunan infrastruktur, serta pengelolaan informasi desa secara terbuka.' }}</div></article></div></section>
@endsection