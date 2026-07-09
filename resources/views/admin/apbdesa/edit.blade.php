@extends('layouts.app')

@section('title', 'Edit APBDesa')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Edit APBDesa
            </h1>

            <form action="{{ route('admin.apbdesa.update', $apbdesa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                    <div style="margin-bottom:16px;">
                        <label>Tahun</label>
                        <input type="number" name="tahun" value="{{ old('tahun', $apbdesa->tahun) }}">
                        @error('tahun') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Jenis</label>
                        <select name="jenis">
                            <option value="">Pilih Jenis</option>
                            <option value="Pendapatan" {{ old('jenis', $apbdesa->jenis) === 'Pendapatan' ? 'selected' : '' }}>Pendapatan</option>
                            <option value="Belanja" {{ old('jenis', $apbdesa->jenis) === 'Belanja' ? 'selected' : '' }}>Belanja</option>
                            <option value="Pembiayaan" {{ old('jenis', $apbdesa->jenis) === 'Pembiayaan' ? 'selected' : '' }}>Pembiayaan</option>
                        </select>
                        @error('jenis') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label>Uraian</label>
                    <input type="text" name="uraian" value="{{ old('uraian', $apbdesa->uraian) }}">
                    @error('uraian') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                    <div style="margin-bottom:16px;">
                        <label>Anggaran</label>
                        <input type="number" name="anggaran" value="{{ old('anggaran', $apbdesa->anggaran) }}">
                        @error('anggaran') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>

                    <div style="margin-bottom:16px;">
                        <label>Realisasi</label>
                        <input type="number" name="realisasi" value="{{ old('realisasi', $apbdesa->realisasi) }}">
                        @error('realisasi') <p style="color:red;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label>Keterangan</label>
                    <textarea name="keterangan">{{ old('keterangan', $apbdesa->keterangan) }}</textarea>
                    @error('keterangan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.apbdesa.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection