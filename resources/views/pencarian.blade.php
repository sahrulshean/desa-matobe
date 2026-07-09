@extends('layouts.app')
@section('title','Pencarian - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Pencarian','subtitle'=>'Cari berita, pengumuman, agenda, layanan, UMKM, dokumen, dan informasi desa lainnya.'])

<section class="section-sm">
    <div class="container">
        <form class="form-card search-card" method="GET" action="{{ route('pencarian') }}">
            <div class="form-row">
                <label>Kata Kunci</label>
                <input class="input" type="text" name="q" value="{{ $keyword ?? request('q') }}" placeholder="Contoh: pengumuman, bansos, layanan, UMKM, stunting">
            </div>
            <button class="btn btn-green" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari
            </button>
        </form>

        @if(($keyword ?? '') !== '')
            <div class="search-summary">
                <strong>Hasil pencarian untuk: “{{ $keyword }}”</strong>
                <span>{{ ($results ?? collect())->count() }} hasil ditemukan</span>
            </div>

            <div class="search-results">
                @forelse($results as $item)
                    <a class="search-result-card" href="{{ $item['url'] }}">
                        <div class="search-result-icon">
                            <i class="{{ $item['icon'] ?? 'fa-solid fa-circle-info' }}"></i>
                        </div>
                        <div>
                            <span class="card-chip">{{ $item['tipe'] ?? 'Informasi' }}</span>
                            <h3>{{ $item['judul'] ?? 'Hasil Pencarian' }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($item['ringkasan'] ?? ''), 150) }}</p>
                            <strong class="read-link">Buka halaman</strong>
                        </div>
                    </a>
                @empty
                    <div class="empty">
                        Tidak ada hasil pencarian untuk kata kunci tersebut.
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</section>
@endsection
