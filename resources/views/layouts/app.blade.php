<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Peta Priangan – Platform informasi pariwisata, budaya, event, dan kuliner khas kawasan Priangan Jawa Barat.">
    <title>@yield('title', 'Peta Priangan') – Wisata Jawa Barat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,400;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <style>
        /* ===== RESET ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 16px; scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            font-family: "Nunito", Helvetica, Arial, sans-serif;
            background: #e9e9e9;
            color: #1a1a1a;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        h1,h2,h3,h4,h5,h6 { font-weight: inherit; line-height: 1.2; }
        p { line-height: 1.5; }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }
        ul, ol { list-style: none; }
        button, input, select, textarea {
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
        }

        /* ===== NAVBAR ===== */
        :root {
            --navbar-height: 68px;
            --primary: #004aad;
            --primary-dark: #003680;
            --primary-light: #e8f0fe;
        }

        .navbar {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: var(--navbar-height);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 28px;
            background: #004bad;
            z-index: 1000;
            box-shadow: 0 2px 16px rgba(0,0,0,0.18);
        }

        .nav-left {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }
        .nav-left .PWI {
            height: 44px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
            transition: transform .35s ease, opacity .35s ease;
        }
        .nav-left .PWI:hover { transform: scale(1.04); opacity: 0.9; }

        .nav-center {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 0 24px;
        }
        .navbar-search {
            width: 100%;
            max-width: 360px;
        }
        .navbar-search input {
            width: 100%;
            height: 38px;
            border-radius: 20px;
            border: none;
            padding: 0 18px;
            font-size: 14px;
            color: #333;
            background: #fff;
            box-shadow: 0 1px 6px rgba(0,0,0,0.15);
            outline: none;
            transition: box-shadow .25s ease, transform .25s ease;
        }
        .navbar-search input::placeholder { color: #aaa; }
        .navbar-search input:focus {
            box-shadow: 0 0 0 3px rgba(255,255,255,0.5);
            transform: scale(1.02);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }
        .nav-list {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 14px;
            height: 36px;
            font-size: 13.5px;
            font-weight: 700;
            color: rgba(255,255,255,0.9);
            border-radius: 8px;
            white-space: nowrap;
            position: relative;
            transition: background .25s ease, color .25s ease, transform .2s ease;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateY(-1px);
        }
        .nav-link.active {
            background: rgba(255,255,255,0.22);
            color: #fff;
        }

        /* Auth area di navbar */
        .nav-auth {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-left: 8px;
            padding-left: 8px;
            border-left: 1px solid rgba(255,255,255,0.25);
        }

        /* Dropdown profil */
        .profile-dropdown {
            position: relative;
        }
        .profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px 4px 4px;
            background: rgba(255,255,255,0.15);
            border: none;
            border-radius: 24px;
            cursor: pointer;
            transition: background .25s;
            color: #fff;
            font-weight: 700;
            font-size: 13.5px;
        }
        .profile-btn:hover { background: rgba(255,255,255,0.25); }
        .profile-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.4);
            flex-shrink: 0;
        }
        .profile-caret {
            font-size: 10px;
            opacity: 0.7;
            margin-left: 2px;
            transition: transform .25s;
        }
        .profile-dropdown.open .profile-caret { transform: rotate(180deg); }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: #fff;
            border-radius: 14px;
            min-width: 200px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.16);
            overflow: hidden;
            z-index: 999;
            animation: dropIn .2s ease;
        }
        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .profile-dropdown.open .dropdown-menu { display: block; }

        .dropdown-header {
            padding: 14px 16px 10px;
            border-bottom: 1px solid #f0f0f0;
        }
        .dropdown-header .user-name {
            font-size: 14px; font-weight: 800; color: #1a1a1a;
        }
        .dropdown-header .user-email {
            font-size: 12px; color: #888; margin-top: 2px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            transition: background .2s;
            cursor: pointer;
            width: 100%;
            border: none;
            background: none;
            text-align: left;
            text-decoration: none;
        }
        .dropdown-item:hover { background: #f5f7ff; color: var(--primary); }
        .dropdown-item.danger:hover { background: #fff5f5; color: #dc3545; }
        .dropdown-item .item-icon { font-size: 16px; flex-shrink: 0; }

        /* Login button */
        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 18px;
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: 1.5px solid rgba(255,255,255,0.35);
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            transition: all .25s;
        }
        .btn-login:hover { background: rgba(255,255,255,0.28); border-color: rgba(255,255,255,0.6); }

        main { padding-top: var(--navbar-height); }

        /* ===== FLASH ALERT ===== */
        .flash-alert {
            position: fixed;
            top: calc(var(--navbar-height) + 12px);
            left: 50%;
            transform: translateX(-50%);
            z-index: 1100;
            min-width: 300px;
            max-width: 540px;
            padding: 13px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.14);
            animation: slideDown .35s ease, fadeOut .5s ease 3.5s forwards;
            white-space: nowrap;
        }
        .flash-success { background: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .flash-error   { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
        @keyframes slideDown {
            from { opacity: 0; top: calc(var(--navbar-height) + 0px); }
            to   { opacity: 1; top: calc(var(--navbar-height) + 12px); }
        }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; pointer-events: none; } }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .nav-center { padding: 0 12px; }
            .nav-link { padding: 6px 10px; font-size: 13px; }
        }
        @media (max-width: 768px) {
            .navbar { flex-wrap: wrap; height: auto; padding: 10px 16px; gap: 8px; }
            .nav-center { order: 3; width: 100%; padding: 0; }
            .navbar-search { max-width: 100%; }
            .nav-right { order: 2; }
            main { padding-top: 110px; }
        }
        @media (max-width: 480px) {
            .nav-link { padding: 5px 8px; font-size: 12px; }
        }
    </style>

    @yield('styles')
</head>
<body>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="flash-alert flash-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash-alert flash-error">❌ {{ session('error') }}</div>
    @endif

    {{-- Konten Utama --}}
    @yield('content')

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Dropdown toggle script --}}
    <script>
    // Profile dropdown toggle
    const pd = document.querySelector('.profile-dropdown');
    if (pd) {
        pd.querySelector('.profile-btn').addEventListener('click', (e) => {
            e.stopPropagation();
            pd.classList.toggle('open');
        });
        document.addEventListener('click', () => pd.classList.remove('open'));
    }
    </script>

    @yield('scripts')
</body>
</html>
