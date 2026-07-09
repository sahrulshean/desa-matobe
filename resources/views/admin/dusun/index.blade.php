@extends('layouts.app')

@section('title', 'Kelola Data Dusun')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
            <div>
                <h1 style="color:var(--dark); font-size:32px;">Kelola Data Dusun</h1>
                <p style="color:var(--muted);">Tambah, edit, dan hapus data 12 dusun Desa Matobe.</p>
            </div>

            <a href="{{ route('admin.dusun.create') }}" class="btn btn-primary">
                + Tambah Dusun
            </a>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:950px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:14px; text-align:left;">No</th>
                        <th style="padding:14px; text-align:left;">Nama Dusun</th>
                        <th style="padding:14px; text-align:left;">Kepala Dusun</th>
                        <th style="padding:14px; text-align:left;">Penduduk</th>
                        <th style="padding:14px; text-align:left;">KK</th>
                        <th style="padding:14px; text-align:left;">Laki-laki</th>
                        <th style="padding:14px; text-align:left;">Perempuan</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dusuns as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->urutan }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->nama_dusun }}</strong>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->kepala_dusun ?? '-' }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ number_format($item->jumlah_penduduk) }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ number_format($item->jumlah_kk) }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ number_format($item->laki_laki) }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ number_format($item->perempuan) }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.dusun.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.dusun.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data dusun ini?')">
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
                            <td colspan="8" style="padding:18px;">
                                Belum ada data dusun.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $dusuns->links() }}
        </div>

    </div>
</section>

@endsection