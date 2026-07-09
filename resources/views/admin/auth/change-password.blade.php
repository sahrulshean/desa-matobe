@extends('layouts.app')
@section('title','Ganti Password Admin - Desa Matobe')
@section('content')
<section class="section">
    <div class="container">
        <form class="form-card auth-card" method="POST" action="{{ route('admin.password.change.process') }}" style="max-width:540px;">
            @csrf
            <h1 style="text-align:center;margin:0 0 8px;font-size:30px;">Ganti Password</h1>
            <p style="text-align:center;margin:0 0 22px;color:var(--muted);">Perbarui password akun admin agar akses website tetap aman.</p>

            @if(session('success'))
                <div class="note">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="note orange">{{ $errors->first() }}</div>
            @endif

            <div class="form-row">
                <label>Password Lama</label>
                <input class="input" type="password" name="current_password" required>
            </div>

            <div class="form-row">
                <label>Password Baru</label>
                <input class="input" type="password" name="password" required>
            </div>

            <div class="form-row">
                <label>Konfirmasi Password Baru</label>
                <input class="input" type="password" name="password_confirmation" required>
            </div>

            <div class="auth-action-row">
                <a class="btn btn-outline-dark" href="{{ route('admin.dashboard') }}">Kembali ke Admin</a>
                <button class="btn btn-green" type="submit">Simpan Password</button>
            </div>
        </form>
    </div>
</section>
@endsection
