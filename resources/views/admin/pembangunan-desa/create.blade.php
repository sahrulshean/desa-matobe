@extends('layouts.app')

@section('title', 'Tambah Data Pembangunan Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Tambah Data Pembangunan Desa</h1>
        <p class="section-subtitle">
            Isi data kegiatan pembangunan desa.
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

        <form action="{{ route('admin.pembangunan-desa.store') }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf

            <div style="margin-bottom:16px;">
                <label>Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" placeholder="Contoh: Pembangunan Jalan Desa" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Dusun Matobe">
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
                <label>Nilai Anggaran</label>
                <input type="number" name="nilai_anggaran" value="{{ old('nilai_anggaran', 0) }}" min="0" step="1000" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Nilai Realisasi</label>
                <input type="number" name="nilai_realisasi" value="{{ old('nilai_realisasi', 0) }}" min="0" step="1000" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Progres Pembangunan (%)</label>
                <input type="number" name="progres" value="{{ old('progres', 0) }}" min="0" max="100" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Status Pembangunan</label>
                <select name="status_pembangunan" required>
                    <option value="perencanaan" {{ old('status_pembangunan') == 'perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                    <option value="berjalan" {{ old('status_pembangunan') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="selesai" {{ old('status_pembangunan') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="tertunda" {{ old('status_pembangunan') == 'tertunda' ? 'selected' : '' }}>Tertunda</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Keterangan tambahan tentang pembangunan">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status Tampil</label>
                <select name="status" required>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.pembangunan-desa.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection