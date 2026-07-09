@extends('layouts.app')
@section('title','Login Admin - Desa Matobe')
@section('content')
<section class="section">
    <div class="container">
        <form class="form-card auth-card" method="POST" action="{{ route('admin.login.process') }}" style="max-width:480px;">
            @csrf
            <h1 style="text-align:center;margin:0 0 8px;font-size:30px;">Login Admin</h1>
            <p style="text-align:center;margin:0 0 22px;color:var(--muted);">Masuk untuk mengelola Website Desa Matobe.</p>

            @if(session('success'))
                <div class="note">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="note orange">{{ $errors->first() }}</div>
            @endif

            <div class="form-row">
                <label>Email</label>
                <input class="input" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <label>Password</label>
                <input class="input" type="password" name="password" required>
            </div>

            <div class="auth-links-row">
                <a href="{{ route('password.forgot') }}">Lupa password?</a>
            </div>

            <button class="btn btn-green" style="width:100%;" type="submit">Login</button>
        </form>
    </div>
</section>
@endsection
