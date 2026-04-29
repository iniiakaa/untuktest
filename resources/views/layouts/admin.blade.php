<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – @yield('title', 'Panel Admin') | Peta Priangan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ===== RESET ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 16px; }
        body {
            font-family: "Nunito", sans-serif;
            background: #f0f4ff;
            color: #1a1a1a;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
        }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }
        ul { list-style: none; }
        button, input, select, textarea { font-family: inherit; font-size: inherit; }

        /* ===== CSS VARIABLES ===== */
        :root {
            --sidebar-width: 240px;
            --sidebar-bg: #004aad;
            --sidebar-hover: rgba(255,255,255,0.12);
            --sidebar-active: rgba(255,255,255,0.2);
            --topbar-height: 60px;
            --primary: #004aad;
            --primary-dark: #003680;
        }

        /* ===== SIDEBAR ===== */
        .admin-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            box-shadow: 3px 0 20px rgba(0,0,0,0.12);
            transition: transform .3s ease;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            text-decoration: none;
        }
        .sidebar-logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }
        .sidebar-logo-text {
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
        }
        .sidebar-logo-text small {
            display: block;
            font-size: 11px;
            font-weight: 400;
            opacity: 0.65;
        }

        .sidebar-section {
            padding: 16px 12px 8px;
        }
        .sidebar-section-label {
            font-size: 10px;
            font-weight: 800;
            color: rgba(255,255,255,0.45);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .sidebar-nav { padding: 8px 12px; flex: 1; }
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            color: rgba(255,255,255,0.8);
            transition: all .2s;
            margin-bottom: 2px;
            cursor: pointer;
        }
        .sidebar-item:hover {
            background: var(--sidebar-hover);
            color: #fff;
            transform: translateX(3px);
        }
        .sidebar-item.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: inset 3px 0 0 rgba(255,255,255,0.7);
        }
        .sidebar-item .nav-icon { font-size: 18px; flex-shrink: 0; width: 22px; text-align: center; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 8px;
            background: rgba(255,255,255,0.08);
        }
        .sidebar-user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.35);
            flex-shrink: 0;
        }
        .sidebar-user-info { flex: 1; min-width: 0; }
        .sidebar-user-name {
            font-size: 13px; font-weight: 800; color: #fff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 11px; color: rgba(255,255,255,0.55);
        }

        .btn-logout-sidebar {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 12px;
            background: rgba(220,53,69,0.15);
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #ff8080;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-logout-sidebar:hover { background: rgba(220,53,69,0.3); color: #fff; }

        /* ===== MAIN CONTENT ===== */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .admin-topbar {
            height: var(--topbar-height);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            box-shadow: 0 1px 0 #e8ecf4;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-title {
            font-size: 18px;
            font-weight: 800;
            color: #004aad;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-link {
            font-size: 13px;
            font-weight: 700;
            color: #666;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all .2s;
        }
        .topbar-link:hover { background: #f0f4ff; color: #004aad; }

        /* ===== PAGE CONTENT ===== */
        .admin-content {
            flex: 1;
            padding: 28px;
        }

        /* ===== FLASH ALERT ===== */
        .flash-alert {
            margin-bottom: 20px;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn .3s ease;
        }
        .flash-success { background: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .flash-error   { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
        @keyframes slideIn { from { opacity:0; transform: translateY(-8px); } to { opacity:1; transform:none; } }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .admin-main { margin-left: 0; }
        }
    </style>

    @yield('styles')
</head>
<body>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="sidebar-logo" title="Kembali ke website">
            <img src="{{ asset('images/pwi-1-1.png') }}" alt="Logo Priangan">
            <div class="sidebar-logo-text">
                Peta Priangan
                <small>Admin Panel</small>
            </div>
        </a>

        {{-- Nav --}}
        <nav class="sidebar-nav">
            <div class="sidebar-section-label" style="padding:10px 8px 6px; font-size:10px; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:.8px;">Menu Utama</div>

            <a href="{{ route('admin.index') }}" class="sidebar-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                <span class="nav-icon">🗂️</span> Destinasi
            </a>
            <a href="{{ route('admin.create') }}" class="sidebar-item {{ request()->routeIs('admin.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Tambah Destinasi
            </a>
            <a href="{{ route('profile.show') }}" class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Profil Saya
            </a>

            <div style="border-top: 1px solid rgba(255,255,255,0.1); margin: 12px 0;"></div>

            <a href="{{ route('home') }}" class="sidebar-item">
                <span class="nav-icon">🌐</span> Lihat Website
            </a>
            <a href="{{ route('destinations.index') }}" class="sidebar-item">
                <span class="nav-icon">🏔️</span> Halaman Destinasi
            </a>
        </nav>

        {{-- User Footer --}}
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <img class="sidebar-user-avatar" src="{{ asset('images/desain-tanpa-judul-1.png') }}" alt="Avatar">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                    <div class="sidebar-user-role">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout-sidebar">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="admin-main">

        {{-- Topbar --}}
        <header class="admin-topbar">
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-right">
                <span style="font-size:13px; color:#888;">Halo, <strong style="color:#004aad;">{{ Auth::user()->name }}</strong> 👋</span>
                <a href="{{ route('home') }}" class="topbar-link">← Website</a>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div style="padding: 0 28px;">
            @if(session('success'))
                <div class="flash-alert flash-success" style="margin-top:20px;">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-alert flash-error" style="margin-top:20px;">❌ {{ session('error') }}</div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script>
    // Sidebar toggle for mobile
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('sidebarToggle');
    if (toggle) toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    </script>

    @yield('scripts')
</body>
</html>
