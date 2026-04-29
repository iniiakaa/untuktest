@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('styles')
<style>
    body { background: #f0f4ff; }
    .auth-wrapper {
        display: flex; justify-content: center; align-items: center;
        min-height: calc(100vh - 85px);
        padding: 40px 16px;
    }
    .card {
        width: 420px; background: #fff; padding: 36px 32px;
        border-radius: 20px;
        box-shadow: 0 6px 30px rgba(0,74,173,0.12);
    }
    .card-logo { text-align: center; margin-bottom: 8px; }
    .card-logo img { width: 120px; margin: 0 auto; }
    .card h2 {
        font-size: 26px; font-weight: 800; color: #004aad;
        text-align: center; margin-bottom: 24px;
    }
    .input-group { margin-bottom: 18px; }
    .input-group label { font-weight: 700; color: #333; font-size: 14px; display: block; margin-bottom: 6px; }
    .input-group input {
        width: 100%; padding: 12px 14px; border-radius: 10px;
        border: 2px solid #dcdcdc; font-size: 15px;
        transition: border-color .25s, box-shadow .25s;
    }
    .input-group input:focus {
        border-color: #004aad;
        box-shadow: 0 0 0 3px rgba(0,74,173,0.1);
        outline: none;
    }
    .error-text { color: #d64545; font-size: 13px; margin-top: 4px; font-weight: 600; }
    .btn-primary {
        width: 100%; padding: 13px; background: #004aad; border: none; color: #fff;
        font-size: 16px; font-weight: 800; border-radius: 10px; cursor: pointer;
        margin-top: 6px; transition: background .25s, transform .2s;
    }
    .btn-primary:hover { background: #003680; transform: translateY(-1px); }
    .links { margin-top: 20px; text-align: center; font-size: 14px; color: #555; }
    .links a { color: #004aad; font-weight: 700; text-decoration: none; }
    .links a:hover { text-decoration: underline; }
    .divider { margin: 8px 0; }
    .hint { font-size: 12px; color: #999; margin-top: 4px; }
</style>
@endsection

@section('content')
<div class="auth-wrapper">
    <div class="card">
        <div class="card-logo">
            <img src="{{ asset('images/pwi-1-1.png') }}" alt="Logo Priangan">
        </div>
        <h2>Buat Akun Baru</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="input-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}" required>
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                <p class="hint">Minimal 6 karakter</p>
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password"
                       name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-primary">Daftar Sekarang</button>
        </form>

        <div class="links">
            <p class="divider">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
            <a href="{{ route('home') }}">← Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
