@php
    $navItems = [
        ['route' => 'home', 'pattern' => 'home', 'icon' => 'fa-home', 'label' => 'Beranda'],
        ['route' => 'collections.index', 'pattern' => 'collections.*', 'icon' => 'fa-th-large', 'label' => 'Koleksi'],
        ['route' => 'activities.index', 'pattern' => 'activities.*', 'icon' => 'fa-calendar-alt', 'label' => 'Kegiatan'],
        ['route' => 'news.index', 'pattern' => 'news.*', 'icon' => 'fa-newspaper', 'label' => 'Berita'],
        ['route' => 'profile', 'pattern' => 'profile', 'icon' => 'fa-landmark', 'label' => 'Profil Kami'],
    ];
    $navLinkBase = 'site-nav__link relative inline-flex items-center gap-[7px] px-[12px] py-[8px] rounded-[8px] text-[0.875rem] leading-[1.3] whitespace-nowrap [transition:background-color_0.22s_ease,color_0.22s_ease] nav-mid:px-[10px] nav-mid:py-[8px] nav-mid:text-[0.8125rem] max-992:w-full max-992:min-h-[44px] max-992:px-[14px] max-992:py-[10px] max-992:text-[0.95rem] max-768:min-h-[40px] max-768:px-[12px] max-768:py-[8px] max-768:text-[0.875rem]';
    $navLinkActive = 'active bg-primary-soft text-primary-dark font-semibold hover:bg-primary-soft hover:text-primary-dark max-992:bg-primary-soft max-992:text-primary-dark max-992:hover:bg-primary-soft max-992:hover:text-primary-dark';
    $navLinkIdle = 'text-[rgba(255,255,255,0.94)] font-medium hover:bg-[rgba(255,255,255,0.14)] hover:text-surface max-992:text-text max-992:hover:bg-bg max-992:hover:text-primary-dark';
    $navIconActive = 'text-[0.875rem] text-primary opacity-100 max-992:w-[20px] max-992:text-center max-992:text-primary';
    $navIconIdle = 'text-[0.875rem] opacity-90 max-992:w-[20px] max-992:text-center max-992:text-primary';
@endphp
<header class="site-header sticky top-0 z-[1000] bg-primary text-surface border-b border-b-[rgba(255,255,255,0.14)] [box-shadow:0_2px_12px_rgba(27,94,32,0.18)]">
    <div class="m-container site-header__inner flex items-center justify-between gap-[24px] min-h-[72px] py-[10px] max-768:min-h-[58px] max-768:py-[8px] max-768:gap-[12px] max-480:min-h-[54px] max-480:py-[6px]">
        <a href="{{ route('home') }}" class="site-brand inline-flex items-center gap-[12px] max-768:gap-[9px] text-surface no-underline shrink min-w-0 hover:text-surface" aria-label="Beranda Museum Perkebunan Indonesia">
            <picture class="shrink-0">
                <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" class="site-brand__logo w-[44px] h-[44px] object-contain shrink-0 rounded-[50%] bg-[rgba(255,255,255,0.12)] p-[2px] max-768:w-[36px] max-768:h-[36px] max-420:w-[32px] max-420:h-[32px]" width="44" height="44" fetchpriority="high">
            </picture>
            <span class="site-brand__name font-heading text-[1.15rem] font-bold leading-[1.2] tracking-[-0.01em] text-surface nav-mid:text-[1rem] max-992:text-[1.05rem] max-768:text-[0.98rem] max-480:text-[0.9rem] max-420:text-[0.85rem]">Museum Perkebunan Indonesia</span>
        </a>

        <nav class="site-nav flex items-center gap-[24px] nav-mid:gap-[16px] max-992:fixed max-992:top-0 max-992:right-0 max-992:bottom-0 max-992:z-[1100] max-992:w-[min(320px,86vw)] max-992:flex-col max-992:items-stretch max-992:gap-[24px] max-992:p-[24px] max-768:w-[min(280px,84vw)] max-768:p-[18px] max-768:gap-[16px] max-992:bg-surface max-992:text-text max-992:[box-shadow:-8px_0_32px_rgba(17,24,39,0.18)] max-992:[transform:translateX(100%)] max-992:invisible max-992:[transition:transform_0.26s_ease,visibility_0.26s_ease] max-992:overflow-y-auto max-992:[&.is-open]:[transform:translateX(0)] max-992:[&.is-open]:visible max-992:[&.is-open]:[transition:transform_0.26s_ease]" id="siteNav" aria-label="Navigasi utama">
            <div class="site-nav__mobile-head hidden max-992:flex max-992:items-center max-992:justify-between max-992:pb-[14px] max-768:pb-[10px] max-992:border-b max-992:border-b-border">
                <span class="site-nav__mobile-title max-992:font-heading max-992:text-[1.2rem] max-768:text-[1.05rem] max-992:font-bold max-992:text-primary-dark">Menu</span>
                <button type="button" class="site-nav__close max-992:inline-flex max-992:items-center max-992:justify-center max-992:w-[40px] max-992:h-[40px] max-768:w-[36px] max-768:h-[36px] max-992:border max-992:border-border max-992:rounded-[8px] max-992:bg-bg max-992:text-text max-992:text-[1.1rem] max-768:text-[0.95rem] max-992:cursor-pointer max-992:hover:bg-primary-soft max-992:hover:text-primary-dark" id="mobileMenuClose" aria-label="Tutup menu navigasi">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <ul class="site-nav__list flex items-center gap-[4px] list-none m-0 p-0 max-992:flex-col max-992:items-stretch max-992:gap-[6px] max-768:gap-[4px]" id="navbar">
                @foreach($navItems as $item)
                    @php($isActive = request()->routeIs($item['pattern']))
                    <li>
                        <a href="{{ route($item['route']) }}" class="{{ $navLinkBase }} {{ $isActive ? $navLinkActive : $navLinkIdle }}" @if($isActive) aria-current="page" @endif>
                            <i class="fas {{ $item['icon'] }} {{ $isActive ? $navIconActive : $navIconIdle }}" aria-hidden="true"></i><span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <button type="button" class="mobile-menu-btn hidden max-992:inline-flex items-center justify-center w-[44px] h-[44px] max-768:w-[38px] max-768:h-[38px] max-480:w-[36px] max-480:h-[36px] border border-[rgba(255,255,255,0.35)] rounded-[8px] bg-[rgba(255,255,255,0.1)] text-surface text-[1.15rem] max-768:text-[1rem] cursor-pointer shrink-0 [transition:background-color_0.22s_ease] hover:bg-[rgba(255,255,255,0.2)]" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="siteNav">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
    </div>
    <div class="site-nav-backdrop fixed inset-0 z-[1090] bg-[rgba(17,24,39,0.55)] opacity-0 pointer-events-none [transition:opacity_0.25s_ease] [&.is-visible]:opacity-100 [&.is-visible]:pointer-events-auto" id="siteNavBackdrop" hidden></div>
</header>
