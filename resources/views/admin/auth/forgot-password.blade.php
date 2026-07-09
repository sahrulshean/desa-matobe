@extends('layouts.app')
@section('title','Lupa Password Admin - Desa Matobe')
@section('content')
<section class="section">
    <div class="container auth-reset-grid">
        <form class="form-card auth-card" method="POST" action="{{ route('password.otp.send') }}">
            @csrf
            <h1 style="text-align:center;margin:0 0 8px;font-size:30px;">Kirim OTP</h1>
            <p style="text-align:center;margin:0 0 22px;color:var(--muted);">Masukkan email admin. Sistem akan mengirim kode OTP untuk verifikasi reset password.</p>

            @if(session('success'))
                <div class="note">{{ session('success') }}</div>
            @endif

            @if($errors->has('email'))
                <div class="note orange">{{ $errors->first('email') }}</div>
            @endif

            <div class="form-row">
                <label>Email Admin</label>
                <input class="input" type="email" name="email" value="{{ old('email', session('password_reset_email')) }}" required>
            </div>

            <button class="btn btn-green" style="width:100%;" type="submit">
                <i class="fa-solid fa-paper-plane"></i>
                Kirim Kode OTP
            </button>
        </form>

        <form class="form-card auth-card" method="POST" action="{{ route('password.forgot.process') }}">
            @csrf
            <h1 style="text-align:center;margin:0 0 8px;font-size:30px;">Reset Password</h1>
            <p style="text-align:center;margin:0 0 22px;color:var(--muted);">Masukkan email, kode OTP dari email, dan password baru.</p>

            @if($errors->has('otp') || $errors->has('password'))
                <div class="note orange">{{ $errors->first('otp') ?: $errors->first('password') }}</div>
            @endif

            <div class="form-row">
                <label>Email Admin</label>
                <input class="input" type="email" name="email" value="{{ old('email', session('password_reset_email')) }}" required>
            </div>

            <div class="form-row">
                <label>Kode OTP</label>
                <input class="input otp-input" type="text" name="otp" inputmode="numeric" maxlength="6" placeholder="6 digit OTP" required>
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
                <a class="btn btn-outline-dark" href="{{ route('login') }}">Kembali ke Login</a>
                <button class="btn btn-green" type="submit">Reset Password</button>
            </div>
        </form>
    </div>
</section>
@endsection
