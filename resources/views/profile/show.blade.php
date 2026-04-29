@extends('layouts.app')

@section('title', 'Profil Saya')

@section('styles')
<style>
    .profile-page {
        padding-top: calc(68px + 40px);
        padding-bottom: 60px;
        min-height: 100vh;
        background: linear-gradient(160deg, #e8f0fe 0%, #f0f4ff 50%, #e9e9e9 100%);
    }
    .profile-container {
        width: 90%;
        max-width: 860px;
        margin: 0 auto;
    }

    /* Hero card */
    .profile-hero {
        background: #004aad;
        border-radius: 20px;
        padding: 32px 36px;
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 24px;
        box-shadow: 0 8px 32px rgba(0,74,173,0.25);
        position: relative;
        overflow: hidden;
    }
    .profile-hero::before {
        content: "";
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }
    .profile-hero::after {
        content: "";
        position: absolute;
        bottom: -60px; left: 30%;
        width: 280px; height: 280px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }
    .hero-avatar {
        width: 90px; height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.4);
        flex-shrink: 0;
        position: relative; z-index: 1;
    }
    .hero-info { position: relative; z-index: 1; }
    .hero-name {
        font-size: 26px; font-weight: 800; color: #fff;
        margin-bottom: 4px;
    }
    .hero-email {
        font-size: 14px; color: rgba(255,255,255,0.7);
        margin-bottom: 10px;
    }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,0.15);
        color: #fff; font-size: 12px; font-weight: 700;
        padding: 4px 12px; border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.25);
    }

    /* Section cards */
    .section-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(0,74,173,0.07);
    }
    .section-title {
        font-size: 17px; font-weight: 800; color: #004aad;
        margin-bottom: 22px;
        display: flex; align-items: center; gap: 8px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e8f0fe;
    }

    /* Form styles */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .form-group { margin-bottom: 18px; }
    .form-group label {
        display: block; font-weight: 700; color: #333;
        font-size: 13px; margin-bottom: 6px;
    }
    .form-group input {
        width: 100%; padding: 11px 14px;
        border-radius: 10px; border: 2px solid #e0e6f0;
        font-size: 14px; color: #1a1a1a;
        transition: border-color .25s, box-shadow .25s;
    }
    .form-group input:focus {
        border-color: #004aad;
        box-shadow: 0 0 0 3px rgba(0,74,173,0.1);
        outline: none;
    }
    .error-text { color: #d64545; font-size: 12px; margin-top: 4px; font-weight: 600; }

    /* Buttons */
    .btn-save {
        padding: 11px 28px; background: #004aad; border: none; color: #fff;
        font-size: 14px; font-weight: 800; border-radius: 10px; cursor: pointer;
        transition: background .25s, transform .2s;
    }
    .btn-save:hover { background: #003680; transform: translateY(-1px); }
    .btn-danger {
        padding: 11px 28px; background: #dc3545; border: none; color: #fff;
        font-size: 14px; font-weight: 800; border-radius: 10px; cursor: pointer;
        transition: background .25s, transform .2s;
    }
    .btn-danger:hover { background: #c82333; transform: translateY(-1px); }

    .hint { font-size: 12px; color: #aaa; margin-top: 4px; }

    @media (max-width: 600px) {
        .form-row { grid-template-columns: 1fr; }
        .profile-hero { flex-direction: column; text-align: center; padding: 24px 20px; }
        .section-card { padding: 20px 18px; }
    }
</style>
@endsection

@section('content')
<section class="profile-page">
    <div class="profile-container">

        {{-- Hero Card --}}
        <div class="profile-hero">
            <img class="hero-avatar" src="{{ asset('images/desain-tanpa-judul-1.png') }}" alt="{{ $user->name }}">
            <div class="hero-info">
                <div class="hero-name">{{ $user->name }}</div>
                <div class="hero-email">{{ $user->email }}</div>
                <span class="hero-badge" style="{{ $user->role === \App\Enums\UserRole::ADMIN ? 'background: rgba(255,193,7,0.2); border-color: #ffc107; color: #ffc107;' : '' }}">
                    @if($user->role === \App\Enums\UserRole::ADMIN)
                        👑 Administrator
                    @else
                        ✅ User Biasa
                    @endif
                </span>
            </div>
        </div>

        {{-- Update Profil --}}
        <div class="section-card">
            <div class="section-title">
                <span>👤</span> Informasi Profil
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
            </form>
        </div>

        {{-- Ganti Password --}}
        <div class="section-card">
            <div class="section-title">
                <span>🔐</span> Ganti Password
            </div>

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="current_password">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" required>
                    @error('current_password') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input id="password" type="password" name="password" required>
                        <p class="hint">Minimal 6 karakter</p>
                        @error('password') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required>
                    </div>
                </div>

                <button type="submit" class="btn-danger">🔒 Update Password</button>
            </form>
        </div>

        {{-- Info Akun --}}
        <div class="section-card">
            <div class="section-title">
                <span>ℹ️</span> Info Akun
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap:16px;">
                <div style="background:#f8f9ff; border-radius:12px; padding:16px;">
                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:.5px; color:#aaa; font-weight:700; margin-bottom:6px;">Bergabung Sejak</div>
                    <div style="font-size:15px; font-weight:800; color:#004aad;">{{ $user->created_at->format('d M Y') }}</div>
                </div>
                <div style="background:#f8f9ff; border-radius:12px; padding:16px;">
                    <div style="font-size:11px; text-transform:uppercase; letter-spacing:.5px; color:#aaa; font-weight:700; margin-bottom:6px;">Status Akun</div>
                    <div style="font-size:15px; font-weight:800; color:#28a745;">✅ Aktif</div>
                </div>
                @auth
                    @if($user->role === \App\Enums\UserRole::ADMIN)
                        <div style="background:#fffcf2; border-radius:12px; padding:16px; border: 1px solid #ffecb5;">
                            <div style="font-size:11px; text-transform:uppercase; letter-spacing:.5px; color:#b58105; font-weight:700; margin-bottom:6px;">Admin Panel</div>
                            <a href="{{ route('admin.index') }}" style="font-size:14px; font-weight:800; color:#855e00;">🗂️ Buka Admin →</a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>

    </div>
</section>
@endsection
