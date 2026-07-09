@extends('layouts.app')
@section('title','Agenda - Desa Matobe')
@section('content')
@include('partials.page-head',['title'=>'Agenda','subtitle'=>'Jadwal kegiatan, rapat, dan agenda pelayanan Pemerintah Desa Matobe.'])
<section class="section-sm">
    <div class="container">
        <div class="listing-grid">
            @forelse($agendas as $item)
                <article class="listing-card info-card-equal">
                    <div class="listing-thumb listing-thumb-icon">
                        <img src="{{ asset('images/illustrations/agenda.svg') }}" alt="Ilustrasi agenda">
                    </div>
                    <div class="listing-body">
                        <span class="card-chip">Agenda Desa</span>
                        <h3>{{ $item->judul }}</h3>
                        <p class="card-meta">
                            <i class="fa-regular fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
                            @if($item->lokasi)
                                · {{ $item->lokasi }}
                            @endif
                        </p>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi ?? ''), 120) }}</p>
                        <a class="read-link" href="{{ route('agenda.detail',$item->slug) }}">Baca selengkapnya</a>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada data.</div>
            @endforelse
        </div>
        <div style="margin-top:22px">{{ $agendas->links() }}</div>
    </div>
</section>
@endsection
