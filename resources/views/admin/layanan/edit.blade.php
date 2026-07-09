@extends('layouts.app')

@section('title', 'Edit Layanan Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Layanan Desa
            </h1>

            <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Judul Layanan</label>
                    <input type="text" name="judul" value="{{ old('judul', $layanan->judul) }}">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi Layanan</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Persyaratan</label>
                    <textarea name="persyaratan">{{ old('persyaratan', $layanan->persyaratan) }}</textarea>
                    @error('persyaratan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Waktu Layanan</label>
                    <input type="text" name="waktu_layanan" value="{{ old('waktu_layanan', $layanan->waktu_layanan) }}">
                    @error('waktu_layanan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="published" {{ old('status', $layanan->status) === 'published' ? 'selected' : '' }}>Published / Tampilkan</option>
                        <option value="draft" {{ old('status', $layanan->status) === 'draft' ? 'selected' : '' }}>Draft / Simpan Dulu</option>
                    </select>
                    @error('status') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.layanan.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection