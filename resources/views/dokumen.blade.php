@extends('layouts.app')
@section('title','Dokumen Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Dokumen Desa','subtitle'=>'Arsip dokumen publik Desa Matobe.'])
<section class="section-sm"><div class="container"><div class="listing-grid">@forelse($dokumens as $item)<article class="listing-card"><div class="listing-thumb"><span>Dokumen Desa</span></div><div class="listing-body"><h3>{{ $item->judul }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}</p><a class="read-link" href="{{ route('dokumen.download',$item) }}">Download</a></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada data.</div>@endforelse</div><div style="margin-top:22px">{{ $dokumens->links() }}</div></div></section>
@endsection