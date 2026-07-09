@extends('layouts.app')

@section('title', 'Edit Pengumuman Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Pengumuman Desa
            </h1>

            <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Judul Pengumuman</label>
                    <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul) }}">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Isi Pengumuman</label>
                    <textarea name="isi">{{ old('isi', $pengumuman->isi) }}</textarea>
                    @error('isi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="published" {{ old('status', $pengumuman->status) === 'published' ? 'selected' : '' }}>Published / Tampilkan</option>
                        <option value="draft" {{ old('status', $pengumuman->status) === 'draft' ? 'selected' : '' }}>Draft / Simpan Dulu</option>
                    </select>
                    @error('status') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Tanggal Publish</label>
                    <input
                        type="datetime-local"
                        name="tanggal_publish"
                        value="{{ old('tanggal_publish', optional($pengumuman->tanggal_publish)->format('Y-m-d\TH:i')) }}"
                    >
                    @error('tanggal_publish') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection