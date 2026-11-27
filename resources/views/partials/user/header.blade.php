<header class="site-header">
    <div class="logo-container">
        <picture>
            <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
            <img src="{{ asset('images/logos/logo.png') }}" alt="Logo" class="logo" width="60" height="60" fetchpriority="high">
        </picture>
        <div class="museum-name">Museum Perkebunan Indonesia</div>
    </div>

    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>

    <ul class="navbar" id="navbar">
        <li>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fas fa-home icon"></i>Beranda
            </a>
        </li>
        <li>
            <a href="{{ route('collections.index') }}" class="{{ request()->routeIs('collections.*') ? 'active' : '' }}">
                <i class="fas fa-th icon"></i>Koleksi
            </a>
        </li>
        <li>
            <a href="{{ route('activities.index') }}" class="{{ request()->routeIs('activities.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt icon"></i>Kegiatan
            </a>
        </li>
        <li>
            <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper icon"></i>Berita
            </a>
        </li>
        <li>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="fas fa-info-circle icon"></i>Profil Kami
            </a>
        </li>
    </ul>
</header>
