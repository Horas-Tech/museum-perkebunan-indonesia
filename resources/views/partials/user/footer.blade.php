<footer>
    <div class="footer-container">
        <div class="footer-column footer-info">
            <div class="footer-logo">
                <picture>
                    <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/logos/logo.png') }}" alt="Museum Perkebunan Indonesia" width="45" height="45" loading="lazy" decoding="async">
                </picture>
                <div>
                    <h3>Museum Perkebunan Indonesia</h3>
                    <p class="footer-tagline">"Menghubungkan Masa Lalu dan Masa Depan"</p>
                </div>
            </div>
            
            <div class="footer-contact">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <p>+62 822-8723-3036</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <p>info@musperin.id</p>
                </div>
            </div>
            
            <div class="footer-social">
                <a href="https://instagram.com/musperin" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/6282287233036" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.facebook.com/musperin" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
        
        <div class="footer-column footer-locations">
            <h4 class="footer-title">Lokasi Kami</h4>
            @if(isset($publicLocations) && $publicLocations->count() > 0)
                @foreach($publicLocations as $loc)
                <div class="location-item">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <strong>{{ $loc->name }}</strong>
                        <p>{{ $loc->address }}</p>
                    </div>
                </div>
                @endforeach
            @else
                <div class="location-item">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <strong>Musperin 1</strong>
                        <p>Jl. Brigjen Katamso, Kp. Baru, Medan Maimun</p>
                    </div>
                </div>
                <div class="location-item">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <strong>Musperin 2</strong>
                        <p>Gedung BKSPPS, Jl. Pemuda, Alur, Medan Maimun</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <div class="copyright">
                &copy; {{ date('Y') }} Museum Perkebunan Indonesia. Semua hak dilindungi.
            </div>
        </div>
    </div>
</footer>
