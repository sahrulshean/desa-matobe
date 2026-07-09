@extends('layouts.app')
@section('title','FAQ - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'FAQ','subtitle'=>'Pertanyaan yang sering diajukan mengenai layanan Desa Matobe.'])
<section class="section-sm"><div class="container"><div class="grid">@forelse($faqs as $item)<div class="content-card card"><h3>{{ $item->pertanyaan ?? $item->judul ?? 'Pertanyaan' }}</h3><p>{{ $item->jawaban ?? $item->isi ?? '' }}</p></div>@empty<div class="empty">Belum ada FAQ.</div>@endforelse</div></div></section>
@endsection