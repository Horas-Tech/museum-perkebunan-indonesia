<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'Admin Panel Musperin')</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="icon" type="image/webp" href="{{ asset('images/logos/logo.webp') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    @vite('resources/css/musperin-admin.css')
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">
</head>
<body>
    <button class="hamburger-btn" id="hamburger-btn" onclick="toggleMobileSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    @include('partials.admin.sidebar')

    <div class="admin-main-wrapper">
        <main class="main-content">
            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert alert-success" style="background:#d4edda;color:#155724;padding:12px 20px;border-radius:8px;margin-bottom:16px;border-left:4px solid #28a745;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-error" style="background:#f8d7da;color:#721c24;padding:12px 20px;border-radius:8px;margin-bottom:16px;border-left:4px solid #dc3545;">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
            @endif

            @yield('content')

            <div class="copyright-footer">
                © {{ date('Y') }} Musperin Admin Panel. All rights reserved.
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    @vite('resources/js/musperin-admin.js')
    @stack('scripts')
</body>
</html>
