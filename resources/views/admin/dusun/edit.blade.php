@extends('layouts.app')

@section('title', 'Edit Data Dusun')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit Data Dusun
            </h1>

            <form action="{{ route('admin.dusun.update', $dusun->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Nama Dusun</label>
                    <input type="text" name="nama_dusun" value="{{ old('nama_dusun', $dusun->nama_dusun) }}">
                    @error('nama_dusun') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Kepala Dusun</label>
                    <input type="text" name="kepala_dusun" value="{{ old('kepala_dusun', $dusun->kepala_dusun) }}">
                    @error('kepala_dusun') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                    <div style="margin-bottom:16px;">
                        <label>Jumlah Penduduk</label>
                        <input type="number" name="jumlah_penduduk" value="{{ old('jumlah_penduduk', $dusun->jumlah_penduduk) }}">
                        @error('jumlah_penduduk') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Jumlah KK</label>
                        <input type="number" name="jumlah_kk" value="{{ old('jumlah_kk', $dusun->jumlah_kk) }}">
                        @error('jumlah_kk') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Laki-laki</label>
                        <input type="number" name="laki_laki" value="{{ old('laki_laki', $dusun->laki_laki) }}">
                        @error('laki_laki') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Perempuan</label>
                        <input type="number" name="perempuan" value="{{ old('perempuan', $dusun->perempuan) }}">
                        @error('perempuan') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label>Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $dusun->urutan) }}">
                    @error('urutan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $dusun->deskripsi) }}</textarea>
                    @error('deskripsi') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.dusun.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection