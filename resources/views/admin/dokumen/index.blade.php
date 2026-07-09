@extends('layouts.app')

@section('title', 'Kelola Dokumen Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
            <div>
                <h1 class="section-title">Kelola Dokumen Desa</h1>
                <p class="section-subtitle">
                    Tambah, edit, hapus, dan kelola dokumen yang dapat diunduh masyarakat.
                </p>
            </div>

            <a href="{{ route('admin.dokumen.create') }}" class="btn btn-primary">
                + Tambah Dokumen
            </a>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; border-radius:14px; padding:14px 16px; margin-bottom:20px; font-weight:800;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:20px; box-shadow:var(--shadow); overflow:hidden;">
            <table style="width:100%; border-collapse:collapse;">
                <thead style="background:var(--primary-soft); color:var(--dark);">
                    <tr>
                        <th style="padding:14px; text-align:left;">Judul</th>
                        <th style="padding:14px; text-align:left;">Kategori</th>
                        <th style="padding:14px; text-align:left;">Download</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dokumens as $dokumen)
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:14px;">
                                <strong>{{ $dokumen->judul }}</strong>
                            </td>

                            <td style="padding:14px;">
                                {{ $dokumen->kategori ?? '-' }}
                            </td>

                            <td style="padding:14px;">
                                {{ $dokumen->jumlah_download }} kali
                            </td>

                            <td style="padding:14px;">
                                {{ $dokumen->status }}
                            </td>

                            <td style="padding:14px; text-align:right;">
                                <a href="{{ $dokumen->file_url }}" target="_blank" class="btn" style="background:#e2e8f0; color:var(--dark);">
                                    Lihat
                                </a>

                                <a href="{{ route('admin.dokumen.edit', $dokumen->id) }}" class="btn btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('admin.dokumen.destroy', $dokumen->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn" style="background:#dc2626; color:white;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:18px; color:var(--muted);">
                                Belum ada dokumen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:24px;">
            {{ $dokumens->links() }}
        </div>

    </div>
</section>

@endsection