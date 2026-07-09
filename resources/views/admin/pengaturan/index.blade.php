@extends('layouts.app')

@section('title', 'Pengaturan Website')

@section('content')

<section class="section">
    <div class="container">

        <div style="margin-bottom:24px;">
            <h1 style="color:var(--dark); font-size:32px;">Pengaturan Website</h1>
            <p style="color:var(--muted);">Ubah identitas website, kontak, dan informasi utama Desa Matobe.</p>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:950px;">
            <form action="{{ route('admin.pengaturan.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                    <div style="margin-bottom:16px;">
                        <label>Nama Desa</label>
                        <input type="text" name="nama_desa" value="{{ old('nama_desa', $settings['nama_desa'] ?? '') }}">
                        @error('nama_desa') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $settings['kecamatan'] ?? '') }}">
                        @error('kecamatan') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Kabupaten</label>
                        <input type="text" name="kabupaten" value="{{ old('kabupaten', $settings['kabupaten'] ?? '') }}">
                        @error('kabupaten') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $settings['provinsi'] ?? '') }}">
                        @error('provinsi') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}">
                        @error('email') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Nomor HP</label>
                        <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $settings['nomor_hp'] ?? '') }}">
                        @error('nomor_hp') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label>Alamat</label>
                    <textarea name="alamat">{{ old('alamat', $settings['alamat'] ?? '') }}</textarea>
                    @error('alamat') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Judul Hero Beranda</label>
                    <input type="text" name="judul_hero" value="{{ old('judul_hero', $settings['judul_hero'] ?? '') }}">
                    @error('judul_hero') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi Hero Beranda</label>
                    <textarea name="deskripsi_hero">{{ old('deskripsi_hero', $settings['deskripsi_hero'] ?? '') }}</textarea>
                    @error('deskripsi_hero') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Link Google Maps</label>
                    <textarea name="link_maps" placeholder="Tempel link embed Google Maps di sini">{{ old('link_maps', $settings['link_maps'] ?? '') }}</textarea>
                    @error('link_maps') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>

    </div>
</section>

<style>
    @media (max-width: 800px) {
        form div[style*="repeat(2"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection