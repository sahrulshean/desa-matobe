@extends('layouts.app')

@section('title', 'Kelola APBDesa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
            <div>
                <h1 style="color:var(--dark); font-size:32px;">Kelola APBDesa</h1>
                <p style="color:var(--muted);">Tambah, edit, dan hapus data anggaran Desa Matobe.</p>
            </div>

            <a href="{{ route('admin.apbdesa.create') }}" class="btn btn-primary">
                + Tambah APBDesa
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
                        <th style="padding:14px; text-align:left;">Jenis</th>
                        <th style="padding:14px; text-align:left;">Uraian</th>
                        <th style="padding:14px; text-align:left;">Anggaran</th>
                        <th style="padding:14px; text-align:left;">Realisasi</th>
                        <th style="padding:14px; text-align:left;">Sisa</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($apbdesas as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->tahun }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->jenis }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->uraian }}</strong><br>
                                <small>{{ \Illuminate\Support\Str::limit($item->keterangan, 80) }}</small>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                Rp {{ number_format($item->anggaran, 0, ',', '.') }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                Rp {{ number_format($item->realisasi, 0, ',', '.') }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                Rp {{ number_format($item->sisa, 0, ',', '.') }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.apbdesa.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.apbdesa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data APBDesa ini?')">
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
                            <td colspan="7" style="padding:18px;">
                                Belum ada data APBDesa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $apbdesas->links() }}
        </div>

    </div>
</section>

@endsection