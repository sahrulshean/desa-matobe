@extends('layouts.app')
@section('title','Persyaratan Administrasi - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Persyaratan Administrasi','subtitle'=>'Daftar persyaratan layanan administrasi desa.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($layanans as $item)<article class="listing-card"><div class="listing-thumb"><span>{{ $item->judul ?? $item->judul ?? 'Desa Matobe' }}</span></div><div class="listing-body"><h3>{{ $item->judul ?? $item->judul }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? $item->isi ?? ''), 125) }}</p><a class="read-link" href="{{ route('layanan.detail',$item->slug) }}">Lihat detail</a></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada data.</div>@endforelse</div><div style="margin-top:22px;">{{ $layanans->links() }}</div></div></section>
@endsection