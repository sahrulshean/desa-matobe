@extends('layouts.app')
@section('title', $bansos->nama_program . ' - Desa Matobe')
@section('content')
<section class="section">
    <div class="container">
        <div class="detail-hero detail-hero-bansos">
            <div>
                <span class="card-chip">Detail Bansos Desa</span>
                <h1>{{ $bansos->nama_program }}</h1>
                <p class="detail-lead">Informasi program bantuan sosial untuk memastikan masyarakat menerima data yang jelas, terbuka, dan mudah dipahami.</p>
                <div class="metric-row">
                    <div class="metric-card"><small>Dusun</small><strong>{{ $bansos->dusun ?? '-' }}</strong></div>
                    <div class="metric-card"><small>Tahun</small><strong>{{ $bansos->tahun ?? '-' }}</strong></div>
                    <div class="metric-card"><small>Penerima</small><strong>{{ number_format($bansos->jumlah_penerima ?? 0, 0, ',', '.') }}</strong></div>
                </div>
            </div>
            <div class="detail-illustration floating-animate">
                <img src="{{ asset('images/illustrations/bansos.svg') }}" alt="Ilustrasi bantuan sosial">
            </div>
        </div>

        <div class="stats-grid detail-stats-grid detail-stats-grid-3">
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-users"></i></div><div><h3>Jumlah Penerima</h3><strong>{{ number_format($bansos->jumlah_penerima ?? 0, 0, ',', '.') }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-box-open"></i></div><div><h3>Jenis Bantuan</h3><strong>{{ $bansos->jenis_bantuan ?? '-' }}</strong></div></div>
            <div class="stat-box"><div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div><div><h3>Status</h3><strong>{{ $bansos->status_penyaluran ?? 'Aktif' }}</strong></div></div>
        </div>

        <div class="detail-box">
            <h3>Keterangan Program</h3>
            <p class="article-body">{{ $bansos->deskripsi ?? $bansos->keterangan ?? 'Program bantuan sosial ini disajikan untuk meningkatkan transparansi dan memudahkan masyarakat memperoleh informasi penerima bantuan.' }}</p>
        </div>
    </div>
</section>
@endsection
