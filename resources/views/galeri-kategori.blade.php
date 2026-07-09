@extends('layouts.app')
@section('title')
{{ ($judulKategori ?? 'Galeri Desa') . ' - Desa Matobe' }}
@endsection
@section('content')
@include('partials.page-head',['title'=>$judulKategori ?? 'Galeri Desa','subtitle'=>'Dokumentasi kegiatan Desa Matobe berdasarkan kategori.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($galeris as $item)<article class="listing-card"><div class="listing-thumb"><span>{{ $item->judul }}</span></div><div class="listing-body"><h3>{{ $item->judul }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}</p><span class="read-link">{{ $item->tanggal_format }}</span></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada galeri.</div>@endforelse</div><div style="margin-top:22px">{{ $galeris->links() }}</div></div></section>
@endsection