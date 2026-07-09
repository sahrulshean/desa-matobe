@extends('layouts.app')

@section('title', 'Edit Lembaga Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Edit Lembaga Desa</h1>
        <p class="section-subtitle">
            Perbarui data lembaga desa.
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

        <form action="{{ route('admin.lembaga-desa.update', $lembagaDesa->id) }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label>Nama Lembaga</label>
                <input type="text" name="nama_lembaga" value="{{ old('nama_lembaga', $lembagaDesa->nama_lembaga) }}" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="">Pilih Kategori</option>
                    <option value="BPD" {{ old('kategori', $lembagaDesa->kategori) == 'BPD' ? 'selected' : '' }}>BPD</option>
                    <option value="PKK" {{ old('kategori', $lembagaDesa->kategori) == 'PKK' ? 'selected' : '' }}>PKK</option>
                    <option value="Karang Taruna" {{ old('kategori', $lembagaDesa->kategori) == 'Karang Taruna' ? 'selected' : '' }}>Karang Taruna</option>
                    <option value="LPMD" {{ old('kategori', $lembagaDesa->kategori) == 'LPMD' ? 'selected' : '' }}>LPMD</option>
                    <option value="Posyandu" {{ old('kategori', $lembagaDesa->kategori) == 'Posyandu' ? 'selected' : '' }}>Posyandu</option>
                    <option value="Lembaga Adat" {{ old('kategori', $lembagaDesa->kategori) == 'Lembaga Adat' ? 'selected' : '' }}>Lembaga Adat</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label>Ketua / Penanggung Jawab</label>
                <input type="text" name="ketua" value="{{ old('ketua', $lembagaDesa->ketua) }}">
            </div>

            <div style="margin-bottom:16px;">
                <label>Kontak</label>
                <input type="text" name="kontak" value="{{ old('kontak', $lembagaDesa->kontak) }}">
            </div>

            <div style="margin-bottom:16px;">
                <label>Alamat / Sekretariat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $lembagaDesa->alamat) }}">
            </div>

            <div style="margin-bottom:16px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ old('deskripsi', $lembagaDesa->deskripsi) }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status', $lembagaDesa->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $lembagaDesa->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.lembaga-desa.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection