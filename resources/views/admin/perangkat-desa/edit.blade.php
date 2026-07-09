@extends('layouts.app')

@section('title', 'Edit Perangkat Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Perangkat Desa
            </h1>

            <form action="{{ route('admin.perangkat-desa.update', $perangkatDesa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $perangkatDesa->nama) }}">
                    @error('nama') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $perangkatDesa->jabatan) }}">
                    @error('jabatan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Foto</label>

                    @if ($perangkatDesa->foto)
                        <img src="{{ $perangkatDesa->foto_url }}" style="width:120px; height:120px; object-fit:cover; border-radius:50%; margin-bottom:10px;">
                    @endif

                    <input type="file" name="foto" accept="image/*">
                    @error('foto') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $perangkatDesa->urutan) }}">
                    @error('urutan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $perangkatDesa->deskripsi) }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.perangkat-desa.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection