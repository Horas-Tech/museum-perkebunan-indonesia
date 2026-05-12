<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Museum Perkebunan Indonesia')</title>
    <meta name="description" content="@yield('meta_description', 'Museum Perkebunan Indonesia - Menghubungkan Masa Lalu dan Masa Depan')">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <link rel="stylesheet" href="{{ asset('css/user/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/background.css') }}">
    @stack('styles')
</head>
<body>

@include('partials.user.header')

@yield('content')

@include('partials.user.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="{{ asset('js/user/script.js') }}"></script>
<script src="{{ asset('js/user/button_mobile.js') }}"></script>
@stack('scripts')

</body>
</html>
