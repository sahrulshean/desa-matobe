@extends('layouts.app')

@section('title', 'Edit FAQ Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Edit FAQ Desa</h1>
        <p class="section-subtitle">
            Perbarui pertanyaan dan jawaban FAQ.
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

        <form action="{{ route('admin.faq.update', $faq->id) }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label>Pertanyaan</label>
                <input type="text" name="pertanyaan" value="{{ old('pertanyaan', $faq->pertanyaan) }}" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Jawaban</label>
                <textarea name="jawaban" required>{{ old('jawaban', $faq->jawaban) }}</textarea>
            </div>

            <div style="margin-bottom:16px;">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="">Pilih Kategori</option>
                    <option value="Layanan Administrasi" {{ old('kategori', $faq->kategori) == 'Layanan Administrasi' ? 'selected' : '' }}>Layanan Administrasi</option>
                    <option value="Pengaduan" {{ old('kategori', $faq->kategori) == 'Pengaduan' ? 'selected' : '' }}>Pengaduan</option>
                    <option value="Dokumen Desa" {{ old('kategori', $faq->kategori) == 'Dokumen Desa' ? 'selected' : '' }}>Dokumen Desa</option>
                    <option value="Agenda Desa" {{ old('kategori', $faq->kategori) == 'Agenda Desa' ? 'selected' : '' }}>Agenda Desa</option>
                    <option value="Informasi Umum" {{ old('kategori', $faq->kategori) == 'Informasi Umum' ? 'selected' : '' }}>Informasi Umum</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label>Urutan</label>
                <input type="number" name="urutan" value="{{ old('urutan', $faq->urutan) }}" min="0">
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status', $faq->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $faq->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.faq.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection