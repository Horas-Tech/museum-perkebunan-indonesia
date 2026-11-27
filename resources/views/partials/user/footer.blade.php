@php
    $footerLocations = (isset($publicLocations) && $publicLocations->count() > 0)
        ? $publicLocations
        : collect([
            (object) [
                'name' => 'Musperin 1',
                'address' => 'Jl. Brigjen Katamso No. 53, Kp. Baru, Kec. Medan Maimun, Kota Medan, Sumatera Utara 20151',
                'operating_hours' => 'Selasa-Minggu, 08:00-16:00 WIB',
            ],
            (object) [
                'name' => 'Musperin 2',
                'address' => 'Gedung BKSPPS Lt. 3, Jl. Pemuda No. 12, Alur, Kec. Medan Maimun, Kota Medan, Sumatera Utara 20221',
                'operating_hours' => 'Rabu-Minggu, 09:00-17:00 WIB',
            ],
        ]);
@endphp
<footer class="site-footer">
    <div class="m-container site-footer__grid">
        {{-- Kolom 1: Identitas & Kontak --}}
        <div class="site-footer__col">
            <a href="{{ route('home') }}" class="site-footer__brand">
                <picture>
                    <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" width="44" height="44" loading="lazy" decoding="async">
                </picture>
                <div>
                    <strong class="site-footer__name">Museum Perkebunan Indonesia</strong>
                    <span class="site-footer__tagline">"Menghubungkan Masa Lalu dan Masa Depan"</span>
                </div>
            </a>

            <ul class="site-footer__contact">
                <li>
                    <a href="tel:+6282287233036">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <span>+62 822-8723-3036</span>
                    </a>
                </li>
                <li>
                    <a href="mailto:info@musperin.id">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <span>info@musperin.id</span>
                    </a>
                </li>
            </ul>

            <div class="site-footer__social" aria-label="Media sosial Musperin">
                <a href="https://instagram.com/musperin" target="_blank" rel="noopener noreferrer" aria-label="Instagram Museum Perkebunan Indonesia">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="https://wa.me/6282287233036" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Museum Perkebunan Indonesia">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                </a>
                <a href="https://www.facebook.com/musperin" target="_blank" rel="noopener noreferrer" aria-label="Facebook Museum Perkebunan Indonesia">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Kolom 2: Menu Cepat --}}
        <div class="site-footer__col">
            <h3 class="site-footer__heading">Menu Cepat</h3>
            <ul class="site-footer__links">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('collections.index') }}">Koleksi</a></li>
                <li><a href="{{ route('activities.index') }}">Kegiatan</a></li>
                <li><a href="{{ route('news.index') }}">Berita</a></li>
                <li><a href="{{ route('profile') }}">Profil Kami</a></li>
            </ul>
        </div>

        {{-- Kolom 3: Jam Buka --}}
        <div class="site-footer__col">
            <h3 class="site-footer__heading">Jam Buka</h3>
            <ul class="site-footer__hours">
                @foreach($footerLocations as $loc)
                    <li>
                        <strong>{{ $loc->name }}</strong>
                        <span><i class="far fa-clock" aria-hidden="true"></i> {{ $loc->operating_hours }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Kolom 4: Lokasi & Google Maps --}}
        <div class="site-footer__col">
            <h3 class="site-footer__heading">Lokasi Kami</h3>
            <ul class="site-footer__locations">
                @foreach($footerLocations as $loc)
                    <li>
                        <strong>{{ $loc->name }}</strong>
                        <p>{{ $loc->address }}</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($loc->address) }}" target="_blank" rel="noopener noreferrer" class="site-footer__map-link">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>Buka di Google Maps</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="m-container site-footer__bottom-inner">
            <p>&copy; {{ date('Y') }} Museum Perkebunan Indonesia. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>
