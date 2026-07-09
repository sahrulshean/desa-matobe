@extends('layouts.app')
@section('title','Profil Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Profil Desa','subtitle'=>'Informasi profil dan identitas Desa Matobe.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($profils as $item)<article class="listing-card"><div class="listing-thumb"><span>Profil Desa</span></div><div class="listing-body"><h3>{{ $item->judul }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 120) }}</p><a class="read-link" href="{{ route('profil.detail',$item->slug) }}">Lihat detail</a></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada data profil.</div>@endforelse</div></div></section>
@endsection