@extends('layouts.app')

@section('title', 'Tambah Layanan Desa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Tambah Layanan Desa
            </h1>

            <form action="{{ route('admin.layanan.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:16px;">
                    <label>Judul Layanan</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Surat Keterangan Domisili">
                    @error('judul') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi Layanan</label>
                    <textarea name="deskripsi" placeholder="Jelaskan layanan desa">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Persyaratan</label>
                    <textarea name="persyaratan" placeholder="Contoh:
1. Fotokopi KTP
2. Fotokopi KK
3. Surat pengantar RT/RW">{{ old('persyaratan') }}</textarea>
                    @error('persyaratan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Waktu Layanan</label>
                    <input type="text" name="waktu_layanan" value="{{ old('waktu_layanan') }}" placeholder="Contoh: Senin - Jumat, 08.00 - 15.00">
                    @error('waktu_layanan') <p style="color:red;">{{ $message }}</p> @enderror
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
                    <button type="submit" class="btn btn-primary">Simpan Layanan</button>
                    <a href="{{ route('admin.layanan.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection