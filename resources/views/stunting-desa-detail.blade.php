@extends('layouts.app')
@section('title', $stunting->judul . ' - Desa Matobe')
@section('content')
@php
    $persentase = $stunting->persentase_stunting ?? 0;
@endphp
<section class="section">
    <div class="container">
        <div class="detail-hero detail-hero-stunting">
            <div>
                <span class="card-chip">Detail Data Stunting</span>
                <h1>{{ $stunting->judul }}</h1>
                <p class="detail-lead">Data pemantauan stunting Desa Matobe untuk membantu masyarakat memahami kondisi balita di setiap dusun secara lebih jelas.</p>
                <div class="metric-row">
                    <div class="metric-card"><small>Dusun</small><strong>{{ $stunting->dusun ?? '-' }}</strong></div>
                    <div class="metric-card"><small>Tahun</small><strong>{{ $stunting->tahun ?? '-' }}</strong></div>
                    <div class="metric-card"><small>Persentase</small><strong>{{ number_format($persentase, 2, ',', '.') }}%</strong></div>
                </div>
            </div>
            <div class="detail-illustration floating-animate">
                <img src="{{ asset('images/illustrations/stunting.svg') }}" alt="Ilustrasi data stunting">
            </div>
        </div>

        <div class="stats-grid detail-stats-grid">
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-child-reaching"></i></div><div><h3>Balita Diperiksa</h3><strong>{{ number_format($stunting->jumlah_balita_diperiksa ?? 0, 0, ',', '.') }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-face-smile"></i></div><div><h3>Balita Normal</h3><strong>{{ number_format($stunting->jumlah_balita_normal ?? 0, 0, ',', '.') }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div><div><h3>Balita Berisiko</h3><strong>{{ number_format($stunting->jumlah_balita_berisiko ?? 0, 0, ',', '.') }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-heart-pulse"></i></div><div><h3>Balita Stunting</h3><strong>{{ number_format($stunting->jumlah_balita_stunting ?? 0, 0, ',', '.') }}</strong></div></div>
        </div>

        <div class="detail-box progress-box">
            <h3>Ringkasan Persentase Stunting</h3>
            <div class="progress-wrap">
                <div class="progress-bar"><span style="width: {{ min(max($persentase, 0), 100) }}%;"></span></div>
                <strong>{{ number_format($persentase, 2, ',', '.') }}%</strong>
            </div>
            <p class="article-body">{{ $stunting->keterangan ?? 'Data ini membantu desa memetakan kondisi kesehatan balita dan menyusun langkah intervensi yang lebih tepat sasaran.' }}</p>
        </div>
    </div>
</section>
@endsection
