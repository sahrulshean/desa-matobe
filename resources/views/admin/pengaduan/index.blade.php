@extends('layouts.app')

@section('title', 'Kelola Pengaduan Masyarakat')

@section('content')

<section class="section">
    <div class="container">

        <div style="margin-bottom:24px;">
            <h1 style="color:var(--dark); font-size:32px;">Kelola Pengaduan Masyarakat</h1>
            <p style="color:var(--muted);">Lihat, tanggapi, dan ubah status pengaduan masyarakat.</p>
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
                        <th style="padding:14px; text-align:left;">Nama</th>
                        <th style="padding:14px; text-align:left;">Judul</th>
                        <th style="padding:14px; text-align:left;">Kontak</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:left;">Tanggal</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengaduans as $item)
                        <tr>
                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->nama }}</strong>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <strong>{{ $item->judul }}</strong><br>
                                <small>{{ \Illuminate\Support\Str::limit($item->isi, 90) }}</small>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->email ?? '-' }}<br>
                                <small>{{ $item->nomor_hp ?? '-' }}</small>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <span style="background:var(--primary-soft); color:var(--primary); padding:6px 10px; border-radius:999px; font-weight:800; font-size:13px;">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                            <td style="padding:14px; border-top:1px solid var(--border);">
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ route('admin.pengaduan.edit', $item->id) }}" class="btn" style="background:#f59e0b; color:white;">
                                        Tanggapi
                                    </a>

                                    <form action="{{ route('admin.pengaduan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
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
                                Belum ada pengaduan masyarakat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;">
            {{ $pengaduans->links() }}
        </div>

    </div>
</section>

@endsection