@extends('layouts.app')
@section('title', $pembangunan->nama_kegiatan . ' - Desa Matobe')
@section('content')
@php
    $progres = $pembangunan->progres ?? 0;
@endphp
<section class="section">
    <div class="container">
        <div class="detail-hero detail-hero-idm">
            <div>
                <span class="card-chip">Detail IDM / Pembangunan</span>
                <h1>{{ $pembangunan->nama_kegiatan }}</h1>
                <p class="detail-lead">Informasi kegiatan pembangunan desa untuk mendukung keterbukaan program, progres, dan pemanfaatan anggaran.</p>
                <div class="metric-row">
                    <div class="metric-card"><small>Tahun</small><strong>{{ $pembangunan->tahun ?? '-' }}</strong></div>
                    <div class="metric-card"><small>Status</small><strong>{{ $pembangunan->status_pembangunan ?? '-' }}</strong></div>
                    <div class="metric-card"><small>Progres</small><strong>{{ number_format($progres, 0, ',', '.') }}%</strong></div>
                </div>
            </div>
            <div class="detail-illustration floating-animate">
                <img src="{{ asset('images/illustrations/idm.svg') }}" alt="Ilustrasi pembangunan desa">
            </div>
        </div>

        <div class="stats-grid detail-stats-grid detail-stats-grid-3">
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-sack-dollar"></i></div><div><h3>Anggaran</h3><strong>Rp {{ number_format($pembangunan->nilai_anggaran ?? 0, 0, ',', '.') }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-wallet"></i></div><div><h3>Realisasi</h3><strong>Rp {{ number_format($pembangunan->nilai_realisasi ?? 0, 0, ',', '.') }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div><div><h3>Progres</h3><strong>{{ number_format($progres, 0, ',', '.') }}%</strong></div></div>
        </div>

        <div class="detail-box progress-box">
            <h3>Perkembangan Kegiatan</h3>
            <div class="progress-wrap">
                <div class="progress-bar progress-bar-gold"><span style="width: {{ min(max($progres, 0), 100) }}%;"></span></div>
                <strong>{{ number_format($progres, 0, ',', '.') }}%</strong>
            </div>
            <p class="article-body">{{ $pembangunan->deskripsi ?? $pembangunan->keterangan ?? 'Data pembangunan desa membantu masyarakat memantau pelaksanaan program secara lebih terbuka dan akuntabel.' }}</p>
        </div>
    </div>
</section>
@endsection
