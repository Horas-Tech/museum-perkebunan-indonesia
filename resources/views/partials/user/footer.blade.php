@php
    $footerLocations = $publicLocations ?? collect();
    $footerLinkClass = 'inline-flex items-center gap-[10px] text-primary-soft text-[0.875rem]/[1.25rem] no-underline hover:text-surface hover:underline';
    $footerSocialClass = 'inline-flex items-center justify-center w-[44px] h-[44px] rounded-[50%] bg-[rgba(255,255,255,0.12)] border border-[rgba(255,255,255,0.22)] text-surface text-[1.05rem] [transition:background-color_0.22s_ease,transform_0.22s_ease] hover:bg-accent hover:border-accent hover:text-surface hover:[transform:translateY(-2px)]';
    $footerHeadingClass = 'site-footer__heading inline-block font-heading text-[1.1rem]/[1.4] text-surface m-0 mb-[16px] pb-[8px] border-b-[2px] border-b-[rgba(200,137,59,0.55)]';
    $footerGridCols = $footerLocations->isEmpty()
        ? 'site-footer__grid--compact grid-cols-[1.25fr_0.75fr]'
        : 'grid-cols-[1.25fr_0.75fr_1fr_1.25fr]';
@endphp
<footer class="site-footer bg-primary-dark text-surface mt-[56px]">
    <div class="m-container site-footer__grid grid {{ $footerGridCols }} gap-y-[40px] gap-x-[32px] pt-[56px] pb-[48px] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-640:grid-cols-1 max-640:gap-[32px] max-640:pt-[48px] max-640:pb-[40px]">
        {{-- Kolom 1: Identitas & Kontak --}}
        <div class="site-footer__col min-w-0">
            <a href="{{ route('home') }}" class="site-footer__brand inline-flex items-center gap-[12px] text-surface no-underline mb-[16px] hover:text-surface">
                <picture>
                    <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" class="w-[44px] h-[44px] object-contain rounded-[50%] bg-[rgba(255,255,255,0.12)] p-[3px] shrink-0" width="44" height="44" loading="lazy" decoding="async">
                </picture>
                <div>
                    <strong class="site-footer__name block font-heading text-[1.1rem]/[1.3] text-surface">Museum Perkebunan Indonesia</strong>
                    <span class="site-footer__tagline block text-[0.75rem]/[1.45] text-primary-soft mt-[2px]">"Menghubungkan Masa Lalu dan Masa Depan"</span>
                </div>
            </a>

            <ul class="site-footer__contact list-none m-0 mb-[24px] p-0 flex flex-col gap-[10px]">
                <li>
                    <a href="tel:+6282287233036" class="{{ $footerLinkClass }}">
                        <i class="fas fa-phone w-[16px] text-center text-accent-soft" aria-hidden="true"></i>
                        <span>+62 822-8723-3036</span>
                    </a>
                </li>
                <li>
                    <a href="mailto:info@musperin.id" class="{{ $footerLinkClass }}">
                        <i class="fas fa-envelope w-[16px] text-center text-accent-soft" aria-hidden="true"></i>
                        <span>info@musperin.id</span>
                    </a>
                </li>
            </ul>

            <div class="site-footer__social flex items-center gap-[10px]" aria-label="Media sosial Musperin">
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
            <ul class="site-footer__links list-none m-0 p-0 flex flex-col gap-[10px]">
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
            <ul class="site-footer__hours list-none m-0 p-0 flex flex-col gap-[10px]">
                @foreach($footerLocations as $loc)
                    <li class="flex flex-col gap-[4px] text-[0.875rem]/[1.25rem]">
                        <strong class="text-surface font-semibold">{{ $loc->name }}</strong>
                        <span class="inline-flex items-center gap-[6px] text-primary-soft"><i class="far fa-clock" aria-hidden="true"></i> {{ $loc->operating_hours }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Kolom 4: Lokasi & Google Maps --}}
        <div class="site-footer__col min-w-0">
            <h3 class="{{ $footerHeadingClass }}">Lokasi Kami</h3>
            <ul class="site-footer__locations list-none m-0 p-0 flex flex-col gap-[10px]">
                @foreach($footerLocations as $loc)
                    <li class="flex flex-col gap-[4px] text-[0.875rem]/[1.25rem]">
                        <strong class="text-surface font-semibold">{{ $loc->name }}</strong>
                        <p class="m-0 text-primary-soft text-[0.875rem]/[1.5]">{{ $loc->address }}</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($loc->address) }}" target="_blank" rel="noopener noreferrer" class="site-footer__map-link inline-flex items-center gap-[6px] mt-[2px] text-accent-soft text-[0.75rem] font-semibold no-underline hover:text-surface hover:underline">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>Buka di Google Maps</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <div class="site-footer__bottom border-t border-t-[rgba(255,255,255,0.14)] bg-[rgba(0,0,0,0.14)] py-[16px]">
        <div class="m-container site-footer__bottom-inner text-center">
            <p class="m-0 text-[0.875rem] text-primary-soft">&copy; {{ date('Y') }} Museum Perkebunan Indonesia. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>
