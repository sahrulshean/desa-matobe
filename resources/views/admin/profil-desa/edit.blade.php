@extends('layouts.app')

@section('title', 'Edit Profil Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Profil Desa
            </h1>

            <form action="{{ route('admin.profil-desa.update', $profilDesa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Judul Profil</label>
                    <input type="text" name="judul" value="{{ old('judul', $profilDesa->judul) }}">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Isi Profil</label>
                    <textarea name="isi">{{ old('isi', $profilDesa->isi) }}</textarea>
                    @error('isi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Gambar</label>

                    @if ($profilDesa->gambar)
                        <img src="{{ $profilDesa->gambar_url }}" style="width:180px; height:115px; object-fit:cover; border-radius:12px; margin-bottom:10px;">
                    @endif

                    <input type="file" name="gambar" accept="image/*">
                    @error('gambar') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.profil-desa.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection