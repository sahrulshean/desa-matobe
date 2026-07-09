@extends('layouts.app')
@section('title','Galeri Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Galeri Desa','subtitle'=>'Dokumentasi kegiatan, pembangunan, pemerintahan, dan aktivitas masyarakat Desa Matobe.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($galeris as $item)<article class="listing-card"><div class="listing-thumb"><span>Galeri Desa</span></div><div class="listing-body"><h3>{{ $item->judul }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}</p><span class="read-link">Galeri Desa</span></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada data.</div>@endforelse</div><div style="margin-top:22px">{{ $galeris->links() }}</div></div></section>
@endsection