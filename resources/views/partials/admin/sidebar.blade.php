@php
    $sidebarUser = auth()->user();
    $sidebarName = $sidebarUser->full_name ?? $sidebarUser->username ?? 'Admin';
    $sidebarRole = $sidebarUser->role ?? 'staff';
    $sidebarInitials = collect(preg_split('/\s+/', trim((string) $sidebarName)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'AD';
@endphp

<aside class="sidebar" id="sidebar" aria-label="Navigasi Admin">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand" title="Dashboard Admin Musperin">
        <span class="sidebar-brand-logo">
            <picture>
                <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Musperin" width="30" height="30">
            </picture>
        </span>
        <span class="sidebar-brand-text">
            <span class="sidebar-brand-name">Musperin</span>
            <span class="sidebar-brand-sub">Admin Panel</span>
        </span>
    </a>

    <div class="sidebar-scroll">
        <div class="sidebar-group">
            <div class="sidebar-group-label">Utama</div>
            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   title="Dashboard">
                    <i class="fas fa-chart-pie icon" aria-hidden="true"></i>
                    <span class="text">Beranda</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-group">
            <div class="sidebar-group-label">Kelola Konten</div>
            <nav class="sidebar-menu">
                <a href="{{ route('admin.collections.index') }}"
                   class="{{ request()->routeIs('admin.collections.*') ? 'active' : '' }}"
                   title="Kelola Koleksi">
                    <i class="fas fa-book-open icon" aria-hidden="true"></i>
                    <span class="text">Koleksi</span>
                </a>
                <a href="{{ route('admin.news.index') }}"
                   class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}"
                   title="Kelola Berita">
                    <i class="fas fa-newspaper icon" aria-hidden="true"></i>
                    <span class="text">Berita</span>
                </a>
                <a href="{{ route('admin.activities.index') }}"
                   class="{{ request()->routeIs('admin.activities.*') ? 'active' : '' }}"
                   title="Kelola Kegiatan">
                    <i class="fas fa-calendar-days icon" aria-hidden="true"></i>
                    <span class="text">Kegiatan</span>
                </a>
                <a href="{{ route('admin.profile.index') }}"
                   class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"
                   title="Profil Museum">
                    <i class="fas fa-landmark icon" aria-hidden="true"></i>
                    <span class="text">Profil Museum</span>
                </a>
                <a href="{{ route('admin.carousels.index') }}"
                   class="{{ request()->routeIs('admin.carousels.*') ? 'active' : '' }}"
                   title="Banner Carousel">
                    <i class="fas fa-images icon" aria-hidden="true"></i>
                    <span class="text">Carousel</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-group">
            <div class="sidebar-group-label">Sistem</div>
            <nav class="sidebar-menu">
                @if(in_array($sidebarRole, ['owner', 'admin']))
                    <a href="{{ route('admin.accounts.index') }}"
                       class="{{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}"
                       title="Manajemen Akun">
                        <i class="fas fa-users-gear icon" aria-hidden="true"></i>
                        <span class="text">Akun</span>
                    </a>
                @endif
                <a href="{{ route('admin.audit.index') }}"
                   class="{{ request()->routeIs('admin.audit.*') ? 'active' : '' }}"
                   title="Histori Aktivitas">
                    <i class="fas fa-clock-rotate-left icon" aria-hidden="true"></i>
                    <span class="text">Histori</span>
                </a>
            </nav>
        </div>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user-card">
            <span class="sidebar-user-avatar" aria-hidden="true">{{ $sidebarInitials }}</span>
            <div class="sidebar-user-meta">
                <div class="sidebar-user-name">{{ $sidebarName }}</div>
                <div class="sidebar-user-role">{{ ucfirst($sidebarRole) }}</div>
            </div>
        </div>

        <div class="sidebar-footer-actions">
            <form action="{{ route('admin.logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="logout-button" title="Keluar dari Admin Panel">
                    <i class="fas fa-right-from-bracket" aria-hidden="true"></i>
                    <span class="text">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
