@extends('layouts.app')
@section('title','Pengumuman - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Pengumuman','subtitle'=>'Informasi resmi, pemberitahuan, dan himbauan dari Pemerintah Desa Matobe.'])
<section class="section-sm">
    <div class="container">
        <div class="listing-grid">
            @forelse($pengumumans as $item)
                <article class="listing-card info-card-equal">
                    <div class="listing-thumb listing-thumb-icon">
                        <img src="{{ asset('images/illustrations/pengumuman.svg') }}" alt="Ilustrasi pengumuman">
                    </div>
                    <div class="listing-body">
                        <span class="card-chip">Pengumuman Desa</span>
                        <h3>{{ $item->judul }}</h3>
                        <p class="card-meta"><i class="fa-regular fa-calendar"></i> {{ $item->tanggal_format }}</p>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->isi ?? ''), 120) }}</p>
                        <a class="read-link" href="{{ route('pengumuman.detail',$item->slug) }}">Baca selengkapnya</a>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada data.</div>
            @endforelse
        </div>
        <div style="margin-top:22px">{{ $pengumumans->links() }}</div>
    </div>
</section>
@endsection
