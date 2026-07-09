@extends('layouts.app')

@section('title', 'Kelola Pengumuman Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
            <div>
                <h1 style="color:var(--dark); font-size:32px;">Kelola Pengumuman Desa</h1>
                <p style="color:var(--muted);">Tambah, edit, hapus, dan publikasikan pengumuman Desa Matobe.</p>
            </div>

            <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">
                + Tambah Pengumuman
            </a>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:760px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:14px; text-align:left;">Judul</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:left;">Tanggal</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengumumans as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->judul }}</strong><br>
                                <small>{{ \Illuminate\Support\Str::limit($item->isi, 100) }}</small>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->status }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->tanggal_format }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.pengumuman.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn" style="background:#dc2626; color:white;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:18px;">
                                Belum ada pengumuman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $pengumumans->links() }}
        </div>

    </div>
</section>

@endsection