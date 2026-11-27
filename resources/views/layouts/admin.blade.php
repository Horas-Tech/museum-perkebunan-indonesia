<!DOCTYPE html>
<html lang="id" class="text-[16px] antialiased">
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
    @stack('styles')
    @vite('resources/css/tailwind.css')
</head>
<body class="musperin-admin m-0 p-0 font-adm-sans text-[0.9375rem]/[1.55] text-adm-text bg-adm-bg overflow-x-hidden">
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

        $topbarIconBtnCls = 'topbar-icon-btn w-[38px] h-[38px] rounded-[10px] border border-adm-border bg-adm-surface text-adm-text-secondary items-center justify-center cursor-pointer [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] shrink-0 hover:bg-adm-primary-soft hover:text-adm-primary-dark hover:border-adm-primary-border';
        $roleTagColors = match ($userRole) {
            'owner' => 'role-owner bg-adm-accent-soft text-adm-accent-dark',
            'staff' => 'role-staff bg-adm-surface-muted text-adm-text-secondary',
            default => 'role-' . $userRole . ' bg-adm-primary-soft text-adm-primary-dark',
        };
    @endphp

    <div class="admin-shell min-h-screen flex bg-adm-bg">
        @include('partials.admin.sidebar')

        <div class="admin-main-wrapper">
            <header class="admin-topbar sticky top-0 z-[900] h-[var(--adm-topbar-height)] bg-[rgba(255,255,255,0.92)] [backdrop-filter:blur(12px)] border-b border-b-adm-border py-0 px-[28px] max-992:px-[18px] flex items-center justify-between gap-[16px]">
                <div class="topbar-left flex items-center gap-[12px] min-w-0">
                    <button type="button" class="{{ $topbarIconBtnCls }} topbar-mobile-btn [display:none] max-992:[display:inline-flex]" id="hamburger-btn"
                        aria-label="Buka menu navigasi" aria-controls="sidebar" aria-expanded="false"
                        onclick="toggleMobileSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <button type="button" class="{{ $topbarIconBtnCls }} topbar-desktop-btn inline-flex max-992:hidden" id="sidebar-toggle-btn"
                        aria-label="Lipat atau buka sidebar" aria-controls="sidebar" aria-expanded="true"
                        onclick="toggleSidebar()">
                        <i class="fas fa-bars-staggered" id="toggle-icon"></i>
                    </button>

                    <nav class="topbar-breadcrumb flex items-center gap-[8px] text-[0.875rem] text-adm-text-muted min-w-0" aria-label="Breadcrumb">
                        <a href="{{ route('admin.dashboard') }}" class="text-adm-text-muted font-medium hover:text-adm-primary">Admin</a>
                        <span class="topbar-breadcrumb-sep text-adm-text-light text-[0.72rem]" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                        <span class="topbar-breadcrumb-current text-adm-text font-semibold whitespace-nowrap overflow-hidden text-ellipsis">@yield('breadcrumb', $breadcrumbLabel)</span>
                    </nav>
                </div>

                <div class="topbar-right flex items-center gap-[12px] shrink-0">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="topbar-site-link inline-flex items-center gap-[7px] py-[8px] px-[14px] rounded-[10px] border border-adm-border bg-adm-surface text-adm-text-secondary text-[0.82rem] font-semibold [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] hover:bg-adm-primary-soft hover:border-adm-primary-border hover:text-adm-primary-dark"
                        title="Buka website publik Musperin">
                        <i class="fas fa-arrow-up-right-from-square"></i>
                        <span class="max-768:hidden">Lihat Website</span>
                    </a>

                    <div class="topbar-user-pill inline-flex items-center gap-[9px] pt-[5px] pr-[12px] pb-[5px] pl-[6px] max-768:pt-[4px] max-768:pr-[8px] max-768:pb-[4px] max-768:pl-[5px] rounded-[var(--adm-radius-pill)] bg-adm-surface-subtle border border-adm-border" title="{{ $userName }} ({{ ucfirst($userRole) }})">
                        <span class="topbar-user-avatar w-[30px] h-[30px] rounded-[50%] bg-adm-primary text-white text-[0.75rem] font-bold inline-flex items-center justify-center" aria-hidden="true">{{ $userInitials }}</span>
                        <span class="topbar-user-name text-[0.82rem] font-semibold text-adm-text max-w-[150px] whitespace-nowrap overflow-hidden text-ellipsis max-768:hidden">{{ $userName }}</span>
                        <span class="topbar-role-tag text-[0.7rem] font-bold uppercase tracking-[0.04em] py-[2px] px-[8px] rounded-[var(--adm-radius-pill)] max-480:hidden {{ $roleTagColors }}">{{ $userRole }}</span>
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

                <div class="admin-page-body flex-1">
                    @yield('content')
                </div>

                <footer class="copyright-footer mt-[40px] pt-[20px] border-t border-t-adm-border flex items-center justify-between gap-[12px] flex-wrap text-[0.8rem] text-adm-text-muted">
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
