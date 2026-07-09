@extends('layouts.app')

@section('title', 'Edit Data Bansos Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Edit Data Bansos Desa</h1>
        <p class="section-subtitle">
            Perbarui data bantuan sosial desa.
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

        <form action="{{ route('admin.bansos-desa.update', $bansosDesa->id) }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label>Nama Program</label>
                <input type="text" name="nama_program" value="{{ old('nama_program', $bansosDesa->nama_program) }}" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Kategori Bantuan</label>
                <select name="kategori">
                    <option value="">Pilih Kategori</option>
                    <option value="BLT Dana Desa" {{ old('kategori', $bansosDesa->kategori) == 'BLT Dana Desa' ? 'selected' : '' }}>BLT Dana Desa</option>
                    <option value="PKH" {{ old('kategori', $bansosDesa->kategori) == 'PKH' ? 'selected' : '' }}>PKH</option>
                    <option value="BPNT" {{ old('kategori', $bansosDesa->kategori) == 'BPNT' ? 'selected' : '' }}>BPNT</option>
                    <option value="Lansia" {{ old('kategori', $bansosDesa->kategori) == 'Lansia' ? 'selected' : '' }}>Lansia</option>
                    <option value="Disabilitas" {{ old('kategori', $bansosDesa->kategori) == 'Disabilitas' ? 'selected' : '' }}>Disabilitas</option>
                    <option value="Pendidikan" {{ old('kategori', $bansosDesa->kategori) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                    <option value="Kesehatan" {{ old('kategori', $bansosDesa->kategori) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label>Dusun</label>
                <input type="text" name="dusun" value="{{ old('dusun', $bansosDesa->dusun) }}">
            </div>

            <div style="margin-bottom:16px;">
                <label>Sumber Dana</label>
                <input type="text" name="sumber_dana" value="{{ old('sumber_dana', $bansosDesa->sumber_dana) }}">
            </div>

            <div style="margin-bottom:16px;">
                <label>Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', $bansosDesa->tahun) }}" min="2000" max="2100" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jumlah Penerima</label>
                <input type="number" name="jumlah_penerima" value="{{ old('jumlah_penerima', $bansosDesa->jumlah_penerima) }}" min="0" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ old('deskripsi', $bansosDesa->deskripsi) }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status', $bansosDesa->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $bansosDesa->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.bansos-desa.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection