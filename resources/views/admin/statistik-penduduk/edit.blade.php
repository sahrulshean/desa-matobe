@extends('layouts.app')

@section('title', 'Edit Statistik Penduduk')

@section('content')

<section class="section">
    <div class="container">
        <div style="background:white; border:1px solid var(--border); border-radius:18px; box-shadow:var(--shadow); padding:28px; max-width:900px;">
            <h1 style="color:var(--dark); font-size:32px; margin-bottom:22px;">Edit Statistik Penduduk</h1>

            <form action="{{ route('admin.statistik-penduduk.update', $statistikPenduduk->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.statistik-penduduk.form', ['statistik' => $statistikPenduduk])

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.statistik-penduduk.index') }}" class="btn" style="background:#64748b; color:white;">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection