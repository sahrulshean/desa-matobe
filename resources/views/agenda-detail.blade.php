@extends('layouts.app')
@section('title', $agenda->judul . ' - Desa Matobe')
@section('content')
@php
    $agendaTerbaru = \App\Models\Agenda::where('status', 'published')
        ->where('id', '!=', $agenda->id)
        ->orderBy('tanggal_mulai')
        ->take(4)
        ->get();
@endphp
<section class="section">
    <div class="container article-layout">
        <article class="article-card">
            <span class="card-chip">Agenda Desa</span>
            <h1>{{ $agenda->judul }}</h1>
            <div class="article-meta">
                {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->translatedFormat('d M Y') }}
                @if($agenda->tanggal_selesai)
                    s.d. {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->translatedFormat('d M Y') }}
                @endif
                @if($agenda->waktu_mulai)
                    · {{ $agenda->waktu_mulai }}
                    @if($agenda->waktu_selesai)
                        - {{ $agenda->waktu_selesai }}
                    @endif
                @endif
                @if($agenda->lokasi)
                    · {{ $agenda->lokasi }}
                @endif
            </div>
            <div class="article-hero-illustration">
                <img src="{{ asset('images/illustrations/agenda.svg') }}" alt="Ilustrasi agenda">
            </div>
            <div class="article-body">{!! nl2br(e($agenda->deskripsi ?? '')) !!}</div>
        </article>
        <aside class="sidebar-card">
            <h3>Agenda Lainnya</h3>
            <p>Lihat kegiatan desa lain yang akan atau sedang dilaksanakan.</p>
            <div class="side-list">
                @forelse($agendaTerbaru as $item)
                    <a href="{{ route('agenda.detail', $item->slug) }}">{{ $item->judul }}</a>
                @empty
                    <span class="empty-mini">Belum ada agenda lain.</span>
                @endforelse
            </div>
            <a class="read-link" href="{{ route('agenda') }}">Lihat semua agenda</a>
        </aside>
    </div>
</section>
@endsection
