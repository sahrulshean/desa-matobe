@extends('layouts.app')

@section('title', 'Edit Agenda Desa')

@section('content')

<section class="section">
    <div class="container">
        <h1 class="section-title">Edit Agenda Desa</h1>
        <p class="section-subtitle">
            Perbarui data agenda kegiatan desa.
        </p>

        @if ($errors->any())
            <div style="background:#fee2e2; color:#991b1b; border-radius:14px; padding:14px 16px; margin-bottom:20px;">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.agenda.update', $agenda->id) }}" method="POST" style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); padding:24px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label>Judul Agenda</label>
                <input type="text" name="judul" value="{{ old('judul', $agenda->judul) }}" required>
            </div>

            <div style="margin-bottom:16px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
            </div>

            <div style="margin-bottom:16px;">
                <label>Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $agenda->lokasi) }}">
            </div>

            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                <div style="margin-bottom:16px;">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $agenda->tanggal_mulai) }}" required>
                </div>

                <div style="margin-bottom:16px;">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $agenda->tanggal_selesai) }}">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                <div style="margin-bottom:16px;">
                    <label>Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $agenda->waktu_mulai) }}">
                </div>

                <div style="margin-bottom:16px;">
                    <label>Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $agenda->waktu_selesai) }}">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required>
                    <option value="published" {{ old('status', $agenda->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $agenda->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.agenda.index') }}" class="btn" style="background:#e2e8f0; color:var(--dark);">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</section>

@endsection