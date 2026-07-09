@extends('layouts.app')

@section('title', 'Edit Potensi Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Potensi Desa
            </h1>

            <form action="{{ route('admin.potensi-desa.update', $potensiDesa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Judul Potensi</label>
                    <input type="text" name="judul" value="{{ old('judul', $potensiDesa->judul) }}">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Pilih Kategori</option>
                        <option value="Alam" {{ old('kategori', $potensiDesa->kategori) === 'Alam' ? 'selected' : '' }}>Alam</option>
                        <option value="Budaya" {{ old('kategori', $potensiDesa->kategori) === 'Budaya' ? 'selected' : '' }}>Budaya</option>
                        <option value="Ekonomi" {{ old('kategori', $potensiDesa->kategori) === 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                        <option value="Wisata" {{ old('kategori', $potensiDesa->kategori) === 'Wisata' ? 'selected' : '' }}>Wisata</option>
                        <option value="UMKM" {{ old('kategori', $potensiDesa->kategori) === 'UMKM' ? 'selected' : '' }}>UMKM</option>
                    </select>
                    @error('kategori') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $potensiDesa->deskripsi) }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Gambar</label>

                    @if ($potensiDesa->gambar)
                        <img src="{{ $potensiDesa->gambar_url }}" style="width:180px; height:115px; object-fit:cover; border-radius:12px; margin-bottom:10px;">
                    @endif

                    <input type="file" name="gambar" accept="image/*">
                    @error('gambar') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="published" {{ old('status', $potensiDesa->status) === 'published' ? 'selected' : '' }}>Published / Tampilkan</option>
                        <option value="draft" {{ old('status', $potensiDesa->status) === 'draft' ? 'selected' : '' }}>Draft / Simpan Dulu</option>
                    </select>
                    @error('status') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.potensi-desa.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection