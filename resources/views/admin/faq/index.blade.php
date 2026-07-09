@extends('layouts.app')

@section('title', 'Kelola FAQ Desa')

@section('content')

<section class="section">
    <div class="container">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
            <div>
                <h1 class="section-title">Kelola FAQ Desa</h1>
                <p class="section-subtitle">
                    Tambah, edit, dan hapus pertanyaan yang sering ditanyakan masyarakat.
                </p>
            </div>

            <a href="{{ route('admin.faq.create') }}" class="btn btn-primary">
                + Tambah FAQ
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
                        <th style="padding:14px; text-align:left;">Pertanyaan</th>
                        <th style="padding:14px; text-align:left;">Kategori</th>
                        <th style="padding:14px; text-align:left;">Urutan</th>
                        <th style="padding:14px; text-align:left;">Status</th>
                        <th style="padding:14px; text-align:right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($faqs as $faq)
                        <tr style="border-top:1px solid var(--border);">
                            <td style="padding:14px;">
                                <strong>{{ $faq->pertanyaan }}</strong>
                            </td>

                            <td style="padding:14px;">
                                {{ $faq->kategori ?? '-' }}
                            </td>

                            <td style="padding:14px;">
                                {{ $faq->urutan }}
                            </td>

                            <td style="padding:14px;">
                                {{ $faq->status }}
                            </td>

                            <td style="padding:14px; text-align:right;">
                                <a href="{{ route('admin.faq.edit', $faq->id) }}" class="btn btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('admin.faq.destroy', $faq->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus FAQ ini?')">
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
                                Belum ada FAQ.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:24px;">
            {{ $faqs->links() }}
        </div>

    </div>
</section>

@endsection