@extends('layouts.app')
@section('title','UMKM - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'UMKM','subtitle'=>'Produk UMKM, hasil usaha, dan karya unggulan warga lokal Desa Matobe.'])
<section class="section-sm">
    <div class="container">
        <div class="listing-grid">
            @forelse($potensis as $item)
                <article class="listing-card info-card-equal">
                    <div class="listing-thumb listing-thumb-image">
                        @if(!empty($item->gambar))
                            <img src="{{ asset('uploads/potensi/' . $item->gambar) }}" alt="{{ $item->judul }}">
                        @else
                            <img src="{{ asset('images/illustrations/umkm.svg') }}" alt="Ilustrasi UMKM Desa Matobe">
                        @endif
                    </div>
                    <div class="listing-body">
                        <span class="card-chip">UMKM Warga Lokal</span>
                        <h3>{{ $item->judul }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? $item->isi ?? ''), 125) }}</p>
                        <a class="read-link" href="{{ route('potensi.detail',$item->slug) }}">Lihat detail</a>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada data.</div>
            @endforelse
        </div>
        <div style="margin-top:22px;">{{ $potensis->links() }}</div>
    </div>
</section>
@endsection
