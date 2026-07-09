@extends('layouts.app')

@section('title', 'Edit Galeri Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Galeri Desa
            </h1>

            <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Judul Galeri</label>
                    <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $galeri->kategori) }}">
                    @error('kategori') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Gambar</label>

                    @if ($galeri->gambar)
                        <img src="{{ $galeri->gambar_url }}" style="width:180px; height:115px; object-fit:cover; border-radius:12px; margin-bottom:10px;">
                    @endif

                    <input type="file" name="gambar" accept="image/*">
                    @error('gambar') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Tanggal Kegiatan</label>
                    <input
                        type="date"
                        name="tanggal_kegiatan"
                        value="{{ old('tanggal_kegiatan', optional($galeri->tanggal_kegiatan)->format('Y-m-d')) }}"
                    >
                    @error('tanggal_kegiatan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.galeri.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection