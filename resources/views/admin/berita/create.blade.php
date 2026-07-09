@extends('layouts.app')

@section('title', 'Tambah Berita Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Tambah Berita Desa
            </h1>

            <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom:16px;">
                    <label>Judul Berita</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul berita">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Ringkasan</label>
                    <textarea name="ringkasan" placeholder="Tulis ringkasan singkat berita">{{ old('ringkasan') }}</textarea>
                    @error('ringkasan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Isi Berita</label>
                    <textarea name="isi" placeholder="Tulis isi lengkap berita">{{ old('isi') }}</textarea>
                    @error('isi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Gambar Berita</label>
                    <input type="file" name="gambar" accept="image/*">
                    @error('gambar') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis', 'Admin Desa') }}">
                    @error('penulis') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="published">Published / Tampilkan</option>
                        <option value="draft">Draft / Simpan Dulu</option>
                    </select>
                    @error('status') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Tanggal Publish</label>
                    <input type="datetime-local" name="tanggal_publish" value="{{ old('tanggal_publish') }}">
                    @error('tanggal_publish') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Berita</button>
                    <a href="{{ route('admin.berita.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection