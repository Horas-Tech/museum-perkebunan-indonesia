<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 Sesi Kedaluwarsa - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/errors/404.css') }}">
</head>
<body>
    <div class="background-animation"></div>

    <div class="container">
        <div class="error-card">
            <div class="logo-container">
                <picture>
                    <source srcset="{{ asset('images/errors/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/errors/logo.png') }}" alt="Museum Logo" class="museum-logo" width="150" height="150">
                </picture>
            </div>

            <div class="error-code">419</div>
            <h1 class="error-message">Sesi Halaman Kedaluwarsa</h1>
            <p class="description">
                <span class="description-header">🌿 Oops! Sesi keamanan halaman ini telah habis karena terlalu lama tidak aktif.</span>

                <span class="explore-text">
                    Silakan kembali ke halaman sebelumnya dan muat ulang halaman sebelum mengirim ulang formulir.
                </span>
            </p>

            @php
                $previousUrl = url()->previous();
                $previousHost = $previousUrl ? parse_url($previousUrl, PHP_URL_HOST) : null;
                $safeBackUrl = ($previousUrl && $previousHost === request()->getHost() && $previousUrl !== url()->current())
                    ? $previousUrl
                    : route('home');
            @endphp
            <a href="{{ $safeBackUrl }}" class="home-btn">
                Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</body>
</html>
