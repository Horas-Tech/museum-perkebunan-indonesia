<!DOCTYPE html>
<html lang="id" class="scroll-smooth [-webkit-text-size-adjust:100%]">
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
<body class="musperin-public m-0 p-0 bg-bg text-text font-body text-[1rem]/[1.625rem] text-left overflow-x-clip antialiased">
<a href="#main-content" class="skip-link absolute top-[-64px] left-[16px] z-[2000] bg-primary-dark text-surface px-[16px] py-[10px] rounded-[8px] font-semibold text-[0.875rem] focus:top-[12px] focus:text-surface">Langsung ke konten utama</a>

@include('partials.user.header')

<div id="main-content">
@yield('content')
</div>

@include('partials.user.footer')

@vite('resources/js/musperin-user.js')
@stack('scripts')

</body>
</html>
