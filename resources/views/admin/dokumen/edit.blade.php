@extends('layouts.app')

@section('title', 'Edit Dokumen Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Edit Dokumen Desa</h1>
        <p class="section-subtitle">
            Perbarui data dokumen desa.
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

        <form action="{{ route('admin.dokumen.update', $dokumen->id) }}" method="POST" enctype="multipart/form-data" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label>Judul Dokumen</label>
                <input type="text" name="judul" value="{{ old('judul', $dokumen->judul) }}" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="">Pilih Kategori</option>
                    <option value="Formulir Layanan" {{ old('kategori', $dokumen->kategori) == 'Formulir Layanan' ? 'selected' : '' }}>Formulir Layanan</option>
                    <option value="Surat Pengantar" {{ old('kategori', $dokumen->kategori) == 'Surat Pengantar' ? 'selected' : '' }}>Surat Pengantar</option>
                    <option value="Peraturan Desa" {{ old('kategori', $dokumen->kategori) == 'Peraturan Desa' ? 'selected' : '' }}>Peraturan Desa</option>
                    <option value="Laporan Desa" {{ old('kategori', $dokumen->kategori) == 'Laporan Desa' ? 'selected' : '' }}>Laporan Desa</option>
                    <option value="Dokumen Publik" {{ old('kategori', $dokumen->kategori) == 'Dokumen Publik' ? 'selected' : '' }}>Dokumen Publik</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
            </div>

            <div style="margin-bottom:16px;">
                <label>File Lama</label>
                <p>
                    <a href="{{ $dokumen->file_url }}" target="_blank" style="color:var(--primary); font-weight:800;">
                        Lihat file dokumen
                    </a>
                </p>
            </div>

            <div style="margin-bottom:16px;">
                <label>Ganti File Dokumen</label>
                <input type="file" name="file">
                <small style="color:var(--muted);">
                    Kosongkan jika tidak ingin mengganti file.
                </small>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status', $dokumen->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $dokumen->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.dokumen.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection