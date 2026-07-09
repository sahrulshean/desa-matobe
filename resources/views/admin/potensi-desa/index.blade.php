@extends('layouts.app')

@section('title', 'Kelola Potensi Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
            <div>
                <h1 style="color:var(--dark); font-size:32px;">Kelola Potensi Desa</h1>
                <p style="color:var(--muted);">Tambah, edit, hapus, dan publikasikan potensi Desa Matobe.</p>
            </div>

            <a href="{{ route('admin.potensi-desa.create') }}" class="btn btn-primary">
                + Tambah Potensi
            </a>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:900px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:14px; text-align:left;">Gambar</th>
                        <th style="padding:14px; text-align:left;">Judul</th>
                        <th style="padding:14px; text-align:left;">Kategori</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($potensis as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">
                                @if ($item->gambar)
                                    <img src="{{ $item->gambar_url }}" style="width:90px; height:64px; object-fit:cover; border-radius:10px;">
                                @else
                                    <div style="width:90px; height:64px; background:#d1fae5; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:800;">
                                        Potensi
                                    </div>
                                @endif
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->judul }}</strong><br>
                                <small>{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</small>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->kategori ?? '-' }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->status }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.potensi-desa.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.potensi-desa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus potensi ini?')">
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
                            <td colspan="5" style="padding:18px;">
                                Belum ada data potensi desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $potensis->links() }}
        </div>

    </div>
</section>

@endsection