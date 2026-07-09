@extends('layouts.app')

@section('title', 'Edit Data Stunting Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Edit Data Stunting Desa</h1>
        <p class="section-subtitle">
            Perbarui data stunting desa.
        </p>

        @if ($errors->any())
            <div style="background:#fee2e2; color:#991b1b; border-radius:14px; padding:14px 16px; margin-bottom:20px;">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.stunting-desa.update', $stuntingDesa->id) }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label>Judul Data</label>
                <input type="text" name="judul" value="{{ old('judul', $stuntingDesa->judul) }}" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Dusun</label>
                <input type="text" name="dusun" value="{{ old('dusun', $stuntingDesa->dusun) }}">
            </div>

            <div style="margin-bottom:16px;">
                <label>Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', $stuntingDesa->tahun) }}" min="2000" max="2100" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jumlah Balita Diperiksa</label>
                <input type="number" name="jumlah_balita_diperiksa" value="{{ old('jumlah_balita_diperiksa', $stuntingDesa->jumlah_balita_diperiksa) }}" min="0" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jumlah Balita Normal</label>
                <input type="number" name="jumlah_balita_normal" value="{{ old('jumlah_balita_normal', $stuntingDesa->jumlah_balita_normal) }}" min="0" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jumlah Balita Berisiko</label>
                <input type="number" name="jumlah_balita_berisiko" value="{{ old('jumlah_balita_berisiko', $stuntingDesa->jumlah_balita_berisiko) }}" min="0" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jumlah Balita Stunting</label>
                <input type="number" name="jumlah_balita_stunting" value="{{ old('jumlah_balita_stunting', $stuntingDesa->jumlah_balita_stunting) }}" min="0" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Keterangan</label>
                <textarea name="keterangan">{{ old('keterangan', $stuntingDesa->keterangan) }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status', $stuntingDesa->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $stuntingDesa->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.stunting-desa.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection