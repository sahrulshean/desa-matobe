@extends('layouts.app')
@section('title','Peta Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Peta Desa','subtitle'=>'Menampilkan lokasi Desa Matobe dengan titik lokasi peta.'])
<section class="section-sm"><div class="container"><div class="map-frame" style="height:540px"><iframe src="https://www.google.com/maps?q=Desa%20Matobe%20Sipora%20Selatan%20Kepulauan%20Mentawai&output=embed" loading="lazy"></iframe></div></div></section>
@endsection