@php
    $footerLocations = $publicLocations ?? collect();
    $footerLinkClass = 'inline-flex items-center gap-[10px] max-768:gap-[6px] text-primary-soft text-[0.875rem]/[1.25rem] max-768:text-[0.75rem]/[1.35] no-underline hover:text-surface hover:underline';
    $footerSocialClass = 'inline-flex items-center justify-center w-[44px] h-[44px] max-768:w-[32px] max-768:h-[32px] rounded-[50%] bg-[rgba(255,255,255,0.12)] border border-[rgba(255,255,255,0.22)] text-surface text-[1.05rem] max-768:text-[0.85rem] [transition:background-color_0.22s_ease,transform_0.22s_ease] hover:bg-accent hover:border-accent hover:text-surface hover:[transform:translateY(-2px)]';
    $footerHeadingClass = 'site-footer__heading inline-block font-heading text-[1.1rem]/[1.4] max-768:text-[0.88rem]/[1.3] text-surface m-0 mb-[16px] pb-[8px] max-768:mb-[6px] max-768:pb-[3px] border-b-[2px] border-b-[rgba(200,137,59,0.55)]';
    $footerGridCols = $footerLocations->isEmpty()
        ? 'site-footer__grid--compact grid-cols-[1.25fr_0.75fr]'
        : 'grid-cols-[1.25fr_0.75fr_1fr_1.25fr]';
@endphp
<footer class="site-footer bg-primary-dark text-surface mt-[56px] max-768:mt-[28px] max-480:mt-[20px]">
    <div class="m-container site-footer__grid grid {{ $footerGridCols }} gap-y-[40px] gap-x-[32px] pt-[56px] pb-[48px] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-768:pt-[20px] max-768:pb-[16px] max-768:gap-y-[16px] max-768:gap-x-[16px] max-480:pt-[16px] max-480:pb-[14px] max-480:gap-y-[14px] max-480:gap-x-[12px]">
        {{-- Kolom 1: Identitas & Kontak --}}
        <div class="site-footer__col min-w-0">
            <a href="{{ route('home') }}" class="site-footer__brand inline-flex items-center gap-[12px] max-768:gap-[8px] text-surface no-underline mb-[16px] max-768:mb-[8px] hover:text-surface">
                <picture>
                    <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" class="w-[44px] h-[44px] max-768:w-[30px] max-768:h-[30px] object-contain rounded-[50%] bg-[rgba(255,255,255,0.12)] p-[3px] max-768:p-[2px] shrink-0" width="44" height="44" loading="lazy" decoding="async">
                </picture>
                <div>
                    <strong class="site-footer__name block font-heading text-[1.1rem]/[1.3] max-768:text-[0.88rem]/[1.25] max-480:text-[0.82rem]/[1.2] text-surface">Museum Perkebunan Indonesia</strong>
                    <span class="site-footer__tagline block text-[0.75rem]/[1.45] max-768:text-[0.7rem]/[1.3] text-primary-soft mt-[2px]">"Menghubungkan Masa Lalu dan Masa Depan"</span>
                </div>
            </a>

            <ul class="site-footer__contact list-none m-0 mb-[24px] max-768:mb-[10px] p-0 flex flex-col gap-[10px] max-768:gap-[4px]">
                <li>
                    <a href="tel:+6282287233036" class="{{ $footerLinkClass }}">
                        <i class="fas fa-phone w-[16px] max-768:w-[13px] max-768:text-[0.75rem] text-center text-accent-soft shrink-0" aria-hidden="true"></i>
                        <span>+62 822-8723-3036</span>
                    </a>
                </li>
                <li>
                    <a href="mailto:info@musperin.id" class="{{ $footerLinkClass }}">
                        <i class="fas fa-envelope w-[16px] max-768:w-[13px] max-768:text-[0.75rem] text-center text-accent-soft shrink-0" aria-hidden="true"></i>
                        <span>info@musperin.id</span>
                    </a>
                </li>
            </ul>

            <div class="site-footer__social flex items-center gap-[10px] max-768:gap-[6px]" aria-label="Media sosial Musperin">
                <a href="https://instagram.com/musperin" target="_blank" rel="noopener noreferrer" aria-label="Instagram Museum Perkebunan Indonesia" class="{{ $footerSocialClass }}">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="https://wa.me/6282287233036" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Museum Perkebunan Indonesia" class="{{ $footerSocialClass }}">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                </a>
                <a href="https://www.facebook.com/musperin" target="_blank" rel="noopener noreferrer" aria-label="Facebook Museum Perkebunan Indonesia" class="{{ $footerSocialClass }}">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Kolom 2: Menu Cepat --}}
        <div class="site-footer__col min-w-0">
            <h3 class="{{ $footerHeadingClass }}">Menu Cepat</h3>
            <ul class="site-footer__links list-none m-0 p-0 flex flex-col gap-[10px] max-768:gap-[4px]">
                <li><a href="{{ route('home') }}" class="{{ $footerLinkClass }}">Beranda</a></li>
                <li><a href="{{ route('collections.index') }}" class="{{ $footerLinkClass }}">Koleksi</a></li>
                <li><a href="{{ route('activities.index') }}" class="{{ $footerLinkClass }}">Kegiatan</a></li>
                <li><a href="{{ route('news.index') }}" class="{{ $footerLinkClass }}">Berita</a></li>
                <li><a href="{{ route('profile') }}" class="{{ $footerLinkClass }}">Profil Kami</a></li>
            </ul>
        </div>

        @if($footerLocations->isNotEmpty())
        {{-- Kolom 3: Jam Buka --}}
        <div class="site-footer__col min-w-0">
            <h3 class="{{ $footerHeadingClass }}">Jam Buka</h3>
            <ul class="site-footer__hours list-none m-0 p-0 flex flex-col gap-[10px] max-768:gap-[6px]">
                @foreach($footerLocations as $loc)
                    <li class="flex flex-col gap-[4px] max-768:gap-[2px] text-[0.875rem]/[1.25rem] max-768:text-[0.74rem]/[1.3]">
                        <strong class="text-surface font-semibold max-768:text-[0.78rem]">{{ $loc->name }}</strong>
                        <span class="inline-flex items-center gap-[6px] max-768:gap-[4px] text-primary-soft"><i class="far fa-clock shrink-0" aria-hidden="true"></i> <span>{{ $loc->operating_hours }}</span></span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Kolom 4: Lokasi & Google Maps --}}
        <div class="site-footer__col min-w-0">
            <h3 class="{{ $footerHeadingClass }}">Lokasi Kami</h3>
            <ul class="site-footer__locations list-none m-0 p-0 flex flex-col gap-[10px] max-768:gap-[6px]">
                @foreach($footerLocations as $loc)
                    <li class="flex flex-col gap-[4px] max-768:gap-[2px] text-[0.875rem]/[1.25rem] max-768:text-[0.74rem]/[1.3]">
                        <strong class="text-surface font-semibold max-768:text-[0.78rem]">{{ $loc->name }}</strong>
                        <p class="m-0 text-primary-soft text-[0.875rem]/[1.5] max-768:text-[0.72rem]/[1.35]">{{ $loc->address }}</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($loc->address) }}" target="_blank" rel="noopener noreferrer" class="site-footer__map-link inline-flex items-center gap-[6px] max-768:gap-[4px] mt-[2px] text-accent-soft text-[0.75rem] max-768:text-[0.7rem] font-semibold no-underline hover:text-surface hover:underline">
                            <i class="fas fa-map-marker-alt shrink-0" aria-hidden="true"></i>
                            <span>Buka di Google Maps</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <div class="site-footer__bottom border-t border-t-[rgba(255,255,255,0.14)] bg-[rgba(0,0,0,0.14)] py-[16px] max-768:py-[10px]">
        <div class="m-container site-footer__bottom-inner text-center">
            <p class="m-0 text-[0.875rem] max-768:text-[0.72rem] text-primary-soft">&copy; {{ date('Y') }} Museum Perkebunan Indonesia. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>
