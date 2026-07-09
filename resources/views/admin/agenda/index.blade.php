@extends('layouts.app')

@section('title', 'Kelola Agenda Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
            <div>
                <h1 class="section-title">Kelola Agenda Desa</h1>
                <p class="section-subtitle">
                    Tambah, edit, dan hapus agenda kegiatan desa.
                </p>
            </div>

            <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary">
                + Tambah Agenda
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
                        <th style="padding:14px; text-align:left;">Tanggal</th>
                        <th style="padding:14px; text-align:left;">Lokasi</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($agendas as $agenda)
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:14px;">
                                <strong>{{ $agenda->judul }}</strong>
                            </td>

                            <td style="padding:14px;">
                                {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d M Y') }}
                            </td>

                            <td style="padding:14px;">
                                {{ $agenda->lokasi ?? '-' }}
                            </td>

                            <td style="padding:14px;">
                                {{ $agenda->status }}
                            </td>

                            <td style="padding:14px; text-align:right;">
                                <a href="{{ route('admin.agenda.edit', $agenda->id) }}" class="btn btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('admin.agenda.destroy', $agenda->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus agenda ini?')">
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
                                Belum ada agenda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:24px;">
            {{ $agendas->links() }}
        </div>

    </div>
</section>

@endsection