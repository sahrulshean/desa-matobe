@extends('layouts.app')
@section('title','Kontak Kami - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Kontak Kami','subtitle'=>'Informasi kontak resmi Pemerintah Desa Matobe.'])
<section class="section-sm"><div class="container contact-grid"><div class="contact-box"><h3>Lokasi Desa</h3><p>{{ $site['alamat'] ?? 'Desa Matobe, Kecamatan Sipora Selatan, Kabupaten Kepulauan Mentawai, Sumatera Barat' }}</p><div class="map-frame"><iframe src="https://www.google.com/maps?q=Desa%20Matobe%20Sipora%20Selatan%20Kepulauan%20Mentawai&output=embed" loading="lazy"></iframe></div></div><div class="grid"><div class="contact-box"><h3>Email Kami</h3><p>{{ $site['email'] ?? 'desamatobe@gmail.com' }}</p></div><div class="contact-box"><h3>Nomor HP Kami</h3><p>{{ $site['nomor_hp'] ?? '08xxxxxxxxxx' }}</p></div></div></div></section>
@endsection