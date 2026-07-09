@extends('layouts.app')

@section('title', 'Tambah Potensi Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Tambah Potensi Desa
            </h1>

            <form action="{{ route('admin.potensi-desa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom:16px;">
                    <label>Judul Potensi</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Wisata Pantai Matobe">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Pilih Kategori</option>
                        <option value="Alam">Alam</option>
                        <option value="Budaya">Budaya</option>
                        <option value="Ekonomi">Ekonomi</option>
                        <option value="Wisata">Wisata</option>
                        <option value="UMKM">UMKM</option>
                    </select>
                    @error('kategori') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" placeholder="Tulis deskripsi potensi desa">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Gambar</label>
                    <input type="file" name="gambar" accept="image/*">
                    @error('gambar') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="published">Published / Tampilkan</option>
                        <option value="draft">Draft / Simpan Dulu</option>
                    </select>
                    @error('status') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Potensi</button>
                    <a href="{{ route('admin.potensi-desa.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection