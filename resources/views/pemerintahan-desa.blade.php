@extends('layouts.app')
@section('title','Pemerintahan Desa - Desa Matobe')
@section('content')
<section class="section"><div class="container"><h1 style="font-size:28px;text-transform:uppercase;margin:0 0 18px;">Aparat Pemerintah Desa</h1><div class="staff-grid">@forelse($perangkats as $item)<article class="staff-card"><div class="staff-photo">{{ strtoupper(substr($item->nama,0,1)) }}</div><div class="staff-info"><h3>{{ $item->nama }}</h3><p>{{ $item->jabatan }}</p></div></article>@empty<div class="empty" style="grid-column:1/-1">Belum ada data perangkat desa.</div>@endforelse</div></div></section>
@endsection