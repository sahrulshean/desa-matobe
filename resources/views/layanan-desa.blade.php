@extends('layouts.app')
@section('title','Layanan Desa - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Layanan Desa','subtitle'=>'Informasi layanan administrasi, surat-menyurat, dan pelayanan masyarakat Desa Matobe.'])
<section class="section-sm">
    <div class="container">
        <div class="listing-grid">
            @forelse($layanans as $item)
                <article class="listing-card info-card-equal">
                    <div class="listing-thumb listing-thumb-icon">
                        <img src="{{ asset('images/illustrations/layanan.svg') }}" alt="Ilustrasi layanan desa">
                    </div>
                    <div class="listing-body">
                        <span class="card-chip">Layanan Administrasi</span>
                        <h3>{{ $item->judul }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? $item->isi ?? ''), 125) }}</p>
                        <a class="read-link" href="{{ route('layanan.detail',$item->slug) }}">Lihat detail</a>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada data.</div>
            @endforelse
        </div>
        <div style="margin-top:22px;">{{ $layanans->links() }}</div>
    </div>
</section>
@endsection
