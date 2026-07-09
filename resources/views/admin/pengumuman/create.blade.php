@extends('layouts.app')

@section('title', 'Tambah Pengumuman Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Tambah Pengumuman Desa
            </h1>

            <form action="{{ route('admin.pengumuman.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:16px;">
                    <label>Judul Pengumuman</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul pengumuman">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Isi Pengumuman</label>
                    <textarea name="isi" placeholder="Tulis isi pengumuman">{{ old('isi') }}</textarea>
                    @error('isi') <p style="color:red;">{{ $message }}</p> @enderror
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
                    <button type="submit" class="btn btn-primary">Simpan Pengumuman</button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection