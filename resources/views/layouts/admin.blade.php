<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'Admin Panel Musperin')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/blade-compat.css') }}">
    @stack('styles')
</head>
<body>
    <button class="hamburger-btn" id="hamburger-btn" onclick="toggleMobileSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    @include('partials.admin.sidebar')

    @hasSection('full_content')
        @yield('full_content')
    @else
    <div class="main-content">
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
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/admin/sidebar.js') }}"></script>
    <script src="{{ asset('js/admin/logout.js') }}"></script>
    @stack('scripts')
</body>
</html>
