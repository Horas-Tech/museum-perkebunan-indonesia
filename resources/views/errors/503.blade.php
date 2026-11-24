<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 Pemeliharaan Sistem - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/errors/500.css') }}">
</head>
<body>
    <div class="background-animation"></div>

    <div class="container">
        <div class="error-card">
            <div class="error-code">503</div>
            <h1 class="error-message">Sedang Dalam Pemeliharaan</h1>
            <p class="description">
                <span class="description-header">🌿 Website Museum Perkebunan Indonesia sedang dalam pemeliharaan terjadwal.</span>

                <span class="explore-text">
                    Kami akan segera kembali melayani Anda. Terima kasih atas kesabaran Anda! 🍃
                </span>
            </p>

            <a href="{{ route('home') }}" class="home-btn">
                Coba Muat Ulang
            </a>
        </div>
    </div>
</body>
</html>
