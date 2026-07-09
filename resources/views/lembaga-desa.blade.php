@extends('layouts.app')
@section('title','Lembaga Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Lembaga Desa','subtitle'=>'Informasi kelembagaan Desa Matobe.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($lembagas as $item)<article class="listing-card"><div class="listing-thumb"><span>{{ $item->nama_lembaga ?? $item->judul ?? 'Desa Matobe' }}</span></div><div class="listing-body"><h3>{{ $item->nama_lembaga ?? $item->judul }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? $item->isi ?? ''), 125) }}</p><a class="read-link" href="{{ route('lembaga.detail',$item->slug) }}">Lihat detail</a></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada data.</div>@endforelse</div><div style="margin-top:22px;">{{ $lembagas->links() }}</div></div></section>
@endsection