@extends('layouts.app')

@section('title', 'Tanggapi Pengaduan')

@section('content')

<section class="section">
    <div class="container">

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">
                Tanggapi Pengaduan
            </h1>

            <div style="background:#f8fafc; border:1px solid var(--border); border-radius:16px; padding:20px; margin-bottom:22px;">
                <p><strong>Nama:</strong> {{ $pengaduan->nama }}</p>
                <p><strong>Email:</strong> {{ $pengaduan->email ?? '-' }}</p>
                <p><strong>Nomor HP:</strong> {{ $pengaduan->nomor_hp ?? '-' }}</p>
                <p><strong>Judul:</strong> {{ $pengaduan->judul }}</p>

                <div style="margin-top:14px;">
                    <strong>Isi Pengaduan:</strong>
                    <p style="line-height:1.8; margin-top:8px; white-space:pre-line;">{{ $pengaduan->isi }}</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="baru" {{ old('status', $pengaduan->status) === 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="diproses" {{ old('status', $pengaduan->status) === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ old('status', $pengaduan->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ old('status', $pengaduan->status) === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label>Tanggapan Admin</label>
                    <textarea name="tanggapan" placeholder="Tulis tanggapan atau tindak lanjut dari admin desa">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                    @error('tanggapan') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Tanggapan</button>
                    <a href="{{ route('admin.pengaduan.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>

    </div>
</section>

@endsection