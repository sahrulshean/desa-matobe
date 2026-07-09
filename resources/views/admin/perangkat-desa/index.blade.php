@extends('layouts.app')

@section('title', 'Kelola Perangkat Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
            <div>
                <h1 style="color:var(--dark); font-size:32px;">Kelola Perangkat Desa</h1>
                <p style="color:var(--muted);">Tambah, edit, dan hapus data perangkat Desa Matobe.</p>
            </div>

            <a href="{{ route('admin.perangkat-desa.create') }}" class="btn btn-primary">
                + Tambah Perangkat
            </a>
        </div>

        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:850px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:14px; text-align:left;">Foto</th>
                        <th style="padding:14px; text-align:left;">Nama</th>
                        <th style="padding:14px; text-align:left;">Jabatan</th>
                        <th style="padding:14px; text-align:left;">Urutan</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($perangkats as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">
                                @if ($item->foto)
                                    <img src="{{ $item->foto_url }}" style="width:70px; height:70px; object-fit:cover; border-radius:50%;">
                                @else
                                    <div style="width:70px; height:70px; background:#d1fae5; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800;">
                                        Foto
                                    </div>
                                @endif
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->nama }}</strong>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->jabatan }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->urutan }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.perangkat-desa.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.perangkat-desa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                                Belum ada data perangkat desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $perangkats->links() }}
        </div>

    </div>
</section>

@endsection