@extends('layouts.app')

@section('title', 'Kelola Data Pembangunan Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
            <div>
                <h1 class="section-title">Kelola Data Pembangunan Desa</h1>
                <p class="section-subtitle">
                    Tambah, edit, dan hapus data pembangunan Desa Matobe.
                </p>
            </div>

            <a href="{{ route('admin.pembangunan-desa.create') }}" class="btn btn-primary">
                + Tambah Pembangunan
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
                        <th style="padding:14px; text-align:left;">Kegiatan</th>
                        <th style="padding:14px; text-align:left;">Lokasi</th>
                        <th style="padding:14px; text-align:left;">Tahun</th>
                        <th style="padding:14px; text-align:left;">Anggaran</th>
                        <th style="padding:14px; text-align:left;">Progres</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pembangunans as $item)
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:14px;">
                                <strong>{{ $item->nama_kegiatan }}</strong>
                            </td>

                            <td style="padding:14px;">
                                {{ $item->lokasi ?? '-' }}
                            </td>

                            <td style="padding:14px;">
                                {{ $item->tahun }}
                            </td>

                            <td style="padding:14px;">
                                Rp {{ number_format($item->nilai_anggaran, 0, ',', '.') }}
                            </td>

                            <td style="padding:14px;">
                                {{ $item->progres }}%
                            </td>

                            <td style="padding:14px;">
                                {{ ucfirst($item->status_pembangunan) }}
                            </td>

                            <td style="padding:14px; text-align:right;">
                                <a href="{{ route('admin.pembangunan-desa.edit', $item->id) }}" class="btn btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('admin.pembangunan-desa.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus data pembangunan ini?')">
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
                            <td colspan="7" style="padding:18px; color:var(--muted);">
                                Belum ada data pembangunan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:24px;">
            {{ $pembangunans->links() }}
        </div>

    </div>
</section>

@endsection