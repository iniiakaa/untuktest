<header class="navbar">
    {{-- Logo --}}
    <div class="nav-left">
        <a href="{{ route('home') }}">
            <img class="PWI" src="{{ asset('images/pwi-1-1.png') }}" alt="Logo Peta Priangan">
        </a>
    </div>

    {{-- Search --}}
    <div class="nav-center">
        <form action="{{ route('destinations.index') }}" method="GET" class="navbar-search">
            <input type="search" name="q"
                   placeholder="Cari destinasi di Priangan..."
                   value="{{ request('q') }}"
                   aria-label="Cari destinasi">
        </form>
    </div>

    {{-- Navigation --}}
    <div class="nav-right">
        <ul class="nav-list">
            <li>
                <a href="{{ route('destinations.index') }}"
                   class="nav-link {{ request()->routeIs('destinations.*') ? 'active' : '' }}">
                   Destination
                </a>
            </li>
            <li>
                <a href="{{ route('map') }}"
                   class="nav-link {{ request()->routeIs('map') ? 'active' : '' }}">
                   Peta
                </a>
            </li>
            <li>
                <a href="{{ route('event') }}"
                   class="nav-link {{ request()->routeIs('event') ? 'active' : '' }}">
                   Event
                </a>
            </li>
            <li>
                <a href="{{ route('culinary') }}"
                   class="nav-link {{ request()->routeIs('culinary') ? 'active' : '' }}">
                   Kuliner
                </a>
            </li>
        </ul>

        {{-- Auth area --}}
        <div class="nav-auth">
            @auth
                {{-- Dropdown profil --}}
                <div class="profile-dropdown" id="profileDropdown">
                    <button class="profile-btn" id="profileBtn" type="button" aria-label="Menu profil">
                        <img class="profile-avatar"
                             src="{{ asset('images/desain-tanpa-judul-1.png') }}"
                             alt="{{ Auth::user()->name }}">
                        <span>{{ Str::limit(Auth::user()->name, 14) }}</span>
                        <span class="profile-caret">▼</span>
                    </button>

                    <div class="dropdown-menu" id="dropdownMenu">
                        <div class="dropdown-header">
                            <div class="user-name">{{ Auth::user()->name }}</div>
                            <div class="user-email">{{ Auth::user()->email }}</div>
                        </div>

                        <a href="{{ route('profile.show') }}" class="dropdown-item">
                            <span class="item-icon">👤</span> Profil Saya
                        </a>
                        @if(Auth::user()->role === \App\Enums\UserRole::ADMIN)
                            <a href="{{ route('admin.index') }}" class="dropdown-item">
                                <span class="item-icon">🗂️</span> Admin Panel
                            </a>
                        @endif

                        <div style="height:1px; background:#f0f0f0; margin:4px 0;"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <span class="item-icon">🚪</span> Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    👤 Login
                </a>
            @endauth
        </div>
    </div>
</header>
