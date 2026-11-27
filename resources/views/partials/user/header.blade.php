@php
    $visitInfoUrl = request()->routeIs('home') ? '#info-kunjungan' : route('profile') . '#lokasi';
@endphp
<header class="site-header">
    <div class="m-container site-header__inner">
        <a href="{{ route('home') }}" class="site-brand" aria-label="Beranda Museum Perkebunan Indonesia">
            <picture>
                <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" class="site-brand__logo" width="44" height="44" fetchpriority="high">
            </picture>
            <span class="site-brand__name">Museum Perkebunan Indonesia</span>
        </a>

        <nav class="site-nav" id="siteNav" aria-label="Navigasi utama">
            <div class="site-nav__mobile-head">
                <span class="site-nav__mobile-title">Menu</span>
                <button type="button" class="site-nav__close" id="mobileMenuClose" aria-label="Tutup menu navigasi">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <ul class="site-nav__list" id="navbar">
                <li>
                    <a href="{{ route('home') }}" class="site-nav__link {{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                        <i class="fas fa-home" aria-hidden="true"></i><span>Beranda</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('collections.index') }}" class="site-nav__link {{ request()->routeIs('collections.*') ? 'active' : '' }}" @if(request()->routeIs('collections.*')) aria-current="page" @endif>
                        <i class="fas fa-th-large" aria-hidden="true"></i><span>Koleksi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('activities.index') }}" class="site-nav__link {{ request()->routeIs('activities.*') ? 'active' : '' }}" @if(request()->routeIs('activities.*')) aria-current="page" @endif>
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i><span>Kegiatan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('news.index') }}" class="site-nav__link {{ request()->routeIs('news.*') ? 'active' : '' }}" @if(request()->routeIs('news.*')) aria-current="page" @endif>
                        <i class="fas fa-newspaper" aria-hidden="true"></i><span>Berita</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile') }}" class="site-nav__link {{ request()->routeIs('profile') ? 'active' : '' }}" @if(request()->routeIs('profile')) aria-current="page" @endif>
                        <i class="fas fa-landmark" aria-hidden="true"></i><span>Profil Kami</span>
                    </a>
                </li>
            </ul>

            <a href="{{ $visitInfoUrl }}" class="m-btn m-btn--sm site-header__cta">
                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                <span>Info Kunjungan</span>
            </a>
        </nav>

        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="siteNav">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
    </div>
    <div class="site-nav-backdrop" id="siteNavBackdrop" hidden></div>
</header>
