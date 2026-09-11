<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Halaman Tidak Ditemukan - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/errors/404.css') }}">
</head>
<body>
    <div class="background-animation"></div>

    <div class="container">
        <div class="error-card">
            <div class="leaf-container">
                <svg class="leaf leaf-1" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path fill="var(--primary)" d="M50,0 Q60,30 50,60 Q40,90 50,100 Q60,90 70,60 Q80,30 90,0 Q70,20 50,0 Z"/>
                </svg>
                <svg class="leaf leaf-2" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path fill="var(--secondary)" d="M50,0 Q60,30 50,60 Q40,90 50,100 Q60,90 70,60 Q80,30 90,0 Q70,20 50,0 Z"/>
                </svg>
            </div>

            <div class="logo-container">
                <picture>
                    <source srcset="{{ asset('images/errors/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/errors/logo.png') }}" alt="Museum Logo" class="museum-logo" width="150" height="150">
                </picture>
            </div>

            <div class="error-code">404</div>
            <h1 class="error-message">Halaman Tidak Ditemukan</h1>
            <p class="description">
                <span class="description-header">🌿 Oops! Halaman yang Anda cari hilang di antara koleksi kami.</span>

                <div class="reasons">
                    <span class="reason-bullet">Halaman dipindahkan/dihapus</span>
                    <span class="reason-bullet">Kesalahan penulisan URL</span>
                </div>

                <span class="explore-text">
                    Yuk jelajahi lagi dari halaman utama untuk menemukan
                    keindahan warisan Nusantara! 🍃
                </span>
            </p>

            <a href="{{ route('home') }}" class="home-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
