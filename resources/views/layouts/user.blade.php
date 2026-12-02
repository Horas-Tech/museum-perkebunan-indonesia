<!DOCTYPE html>
<html lang="id" class="scroll-smooth [-webkit-text-size-adjust:100%]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        // Inline @section values are already HTML-escaped by Blade, so they are
        // printed raw below to avoid double-encoding (e.g. "&amp;amp;").
        $pageTitle = trim($__env->yieldContent('title')) ?: 'Museum Perkebunan Indonesia';
        $metaDescription = trim($__env->yieldContent('meta_description')) ?: 'Museum Perkebunan Indonesia - Menghubungkan Masa Lalu dan Masa Depan';
        $ogImage = trim($__env->yieldContent('og_image')) ?: e(asset('images/profile/bangunan.jpg'));
        $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    @endphp
    <title>{!! $pageTitle !!}</title>
    <meta name="description" content="{!! $metaDescription !!}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Museum Perkebunan Indonesia">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{!! $ogType !!}">
    <meta property="og:title" content="{!! $pageTitle !!}">
    <meta property="og:description" content="{!! $metaDescription !!}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{!! $ogImage !!}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/webp" href="{{ asset('images/logos/logo.webp') }}">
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
