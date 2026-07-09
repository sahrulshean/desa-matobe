@extends('layouts.app')

@section('title', 'Tambah Perangkat Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Tambah Perangkat Desa
            </h1>

            <form action="{{ route('admin.perangkat-desa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom:16px;">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama perangkat desa">
                    @error('nama') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Kepala Desa">
                    @error('jabatan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Foto</label>
                    <input type="file" name="foto" accept="image/*">
                    @error('foto') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 1) }}">
                    @error('urutan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" placeholder="Keterangan singkat">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perangkat</button>
                    <a href="{{ route('admin.perangkat-desa.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection