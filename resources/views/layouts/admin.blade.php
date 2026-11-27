<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'Admin Panel Musperin')</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/webp" href="{{ asset('images/logos/logo.webp') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/musperin-admin.css')
    @stack('styles')
    @vite('resources/css/tailwind.css')
</head>
<body>
    @php
        $currentUser = auth()->user();
        $userName = $currentUser->full_name ?? $currentUser->username ?? 'Admin';
        $userRole = $currentUser->role ?? 'staff';
        $userInitials = collect(preg_split('/\s+/', trim((string) $userName)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'AD';

        $breadcrumbLabel = match (true) {
            request()->routeIs('admin.dashboard') => 'Dashboard',
            request()->routeIs('admin.collections.*') => 'Koleksi',
            request()->routeIs('admin.news.*') => 'Berita',
            request()->routeIs('admin.activities.*') => 'Kegiatan',
            request()->routeIs('admin.profile.*') => 'Profil Museum',
            request()->routeIs('admin.carousels.*') => 'Carousel Beranda',
            request()->routeIs('admin.accounts.*') => 'Manajemen Akun',
            request()->routeIs('admin.audit.*') => 'Histori Aktivitas',
            default => 'Panel Admin',
        };
    @endphp

    <div class="admin-shell">
        @include('partials.admin.sidebar')

        <div class="admin-main-wrapper">
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="topbar-icon-btn topbar-mobile-btn" id="hamburger-btn"
                        aria-label="Buka menu navigasi" aria-controls="sidebar" aria-expanded="false"
                        onclick="toggleMobileSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <button type="button" class="topbar-icon-btn topbar-desktop-btn" id="sidebar-toggle-btn"
                        aria-label="Lipat atau buka sidebar" aria-controls="sidebar" aria-expanded="true"
                        onclick="toggleSidebar()">
                        <i class="fas fa-bars-staggered" id="toggle-icon"></i>
                    </button>

                    <nav class="topbar-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                        <span class="topbar-breadcrumb-sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                        <span class="topbar-breadcrumb-current">@yield('breadcrumb', $breadcrumbLabel)</span>
                    </nav>
                </div>

                <div class="topbar-right">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="topbar-site-link"
                        title="Buka website publik Musperin">
                        <i class="fas fa-arrow-up-right-from-square"></i>
                        <span>Lihat Website</span>
                    </a>

                    <div class="topbar-user-pill" title="{{ $userName }} ({{ ucfirst($userRole) }})">
                        <span class="topbar-user-avatar" aria-hidden="true">{{ $userInitials }}</span>
                        <span class="topbar-user-name">{{ $userName }}</span>
                        <span class="topbar-role-tag role-{{ $userRole }}">{{ $userRole }}</span>
                    </div>
                </div>
            </header>

            <main class="main-content">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="adm-alert adm-alert-success" role="status" data-autohide="5000">
                        <i class="fas fa-circle-check adm-alert-icon" aria-hidden="true"></i>
                        <div class="adm-alert-body">{{ session('success') }}</div>
                        <button type="button" class="adm-alert-close" aria-label="Tutup notifikasi">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="adm-alert adm-alert-danger" role="alert">
                        <i class="fas fa-circle-exclamation adm-alert-icon" aria-hidden="true"></i>
                        <div class="adm-alert-body">{{ session('error') }}</div>
                        <button type="button" class="adm-alert-close" aria-label="Tutup notifikasi">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                <div class="admin-page-body">
                    @yield('content')
                </div>

                <footer class="copyright-footer">
                    <span>© {{ date('Y') }} Museum Perkebunan Indonesia (Musperin). All rights reserved.</span>
                    <span>Panel Administrasi</span>
                </footer>
            </main>
        </div>
    </div>

    @vite('resources/js/musperin-admin.js')
    @stack('scripts')
</body>
</html>
