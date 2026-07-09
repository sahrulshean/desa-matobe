@extends('layouts.app')

@section('title', 'Tambah Data Bansos Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Tambah Data Bansos Desa</h1>
        <p class="section-subtitle">
            Isi data bantuan sosial berdasarkan program, dusun, dan tahun.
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

        <form action="{{ route('admin.bansos-desa.store') }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf

            <div style="margin-bottom:16px;">
                <label>Nama Program</label>
                <input type="text" name="nama_program" value="{{ old('nama_program') }}" placeholder="Contoh: BLT Dana Desa" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Kategori Bantuan</label>
                <select name="kategori">
                    <option value="">Pilih Kategori</option>
                    <option value="BLT Dana Desa" {{ old('kategori') == 'BLT Dana Desa' ? 'selected' : '' }}>BLT Dana Desa</option>
                    <option value="PKH" {{ old('kategori') == 'PKH' ? 'selected' : '' }}>PKH</option>
                    <option value="BPNT" {{ old('kategori') == 'BPNT' ? 'selected' : '' }}>BPNT</option>
                    <option value="Lansia" {{ old('kategori') == 'Lansia' ? 'selected' : '' }}>Lansia</option>
                    <option value="Disabilitas" {{ old('kategori') == 'Disabilitas' ? 'selected' : '' }}>Disabilitas</option>
                    <option value="Pendidikan" {{ old('kategori') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                    <option value="Kesehatan" {{ old('kategori') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label>Dusun</label>
                <input type="text" name="dusun" value="{{ old('dusun') }}" placeholder="Contoh: Dusun Matobe">
            </div>

            <div style="margin-bottom:16px;">
                <label>Sumber Dana</label>
                <input type="text" name="sumber_dana" value="{{ old('sumber_dana') }}" placeholder="Contoh: Dana Desa">
            </div>

            <div style="margin-bottom:16px;">
                <label>Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" min="2000" max="2100" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jumlah Penerima</label>
                <input type="number" name="jumlah_penerima" value="{{ old('jumlah_penerima', 0) }}" min="0" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Keterangan tambahan tentang program bansos">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.bansos-desa.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection