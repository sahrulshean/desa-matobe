@extends('layouts.app')

@section('title', 'Kelola Statistik Penduduk')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
            <div>
                <h1 style="color:var(--dark); font-size:32px;">Kelola Statistik Penduduk</h1>
                <p style="color:var(--muted);">Tambah, edit, dan hapus data kependudukan Desa Matobe.</p>
            </div>

            <a href="{{ route('admin.statistik-penduduk.create') }}" class="btn btn-primary">
                + Tambah Statistik
            </a>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:1000px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:14px; text-align:left;">Tahun</th>
                        <th style="padding:14px; text-align:left;">Penduduk</th>
                        <th style="padding:14px; text-align:left;">KK</th>
                        <th style="padding:14px; text-align:left;">Laki-laki</th>
                        <th style="padding:14px; text-align:left;">Perempuan</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($statistiks as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">{{ $item->tahun }}</td>
                            <td style="padding:14px; border-top:1px solid var(--border);">{{ number_format($item->jumlah_penduduk, 0, ',', '.') }}</td>
                            <td style="padding:14px; border-top:1px solid var(--border);">{{ number_format($item->jumlah_kk, 0, ',', '.') }}</td>
                            <td style="padding:14px; border-top:1px solid var(--border);">{{ number_format($item->laki_laki, 0, ',', '.') }}</td>
                            <td style="padding:14px; border-top:1px solid var(--border);">{{ number_format($item->perempuan, 0, ',', '.') }}</td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.statistik-penduduk.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.statistik-penduduk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                            <td colspan="6" style="padding:18px;">
                                Belum ada data statistik penduduk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $statistiks->links() }}
        </div>

    </div>
</section>

@endsection