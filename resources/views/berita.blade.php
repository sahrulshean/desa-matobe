@extends('layouts.app')
@section('title','Berita Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Berita','subtitle'=>'Informasi terbaru kegiatan dan program Desa Matobe.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($beritas as $item)<article class="listing-card"><div class="listing-thumb"><span>Berita Desa</span></div><div class="listing-body"><h3>{{ $item->judul }}</h3><p>{{ $item->tanggal_format }} · {{ $item->penulis }}</p><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->ringkasan ?: $item->isi), 120) }}</p><a class="read-link" href="{{ route('berita.detail',$item->slug) }}">Baca selengkapnya</a></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada berita.</div>@endforelse</div><div style="margin-top:22px">{{ $beritas->links() }}</div></div></section>
@endsection