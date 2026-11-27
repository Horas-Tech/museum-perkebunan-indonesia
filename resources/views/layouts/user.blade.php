<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Museum Perkebunan Indonesia')</title>
    <meta name="description" content="@yield('meta_description', 'Museum Perkebunan Indonesia - Menghubungkan Masa Lalu dan Masa Depan')">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/webp" href="{{ asset('images/logos/logo.webp') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/musperin-user.css')
    @stack('styles')
    @vite('resources/css/tailwind.css')
</head>
<body>
<a href="#main-content" class="skip-link">Langsung ke konten utama</a>

@include('partials.user.header')

<div id="main-content">
@yield('content')
</div>

@include('partials.user.footer')

@vite('resources/js/musperin-user.js')
@stack('scripts')

</body>
</html>
