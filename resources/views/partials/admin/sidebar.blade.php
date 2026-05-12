<div class="sidebar" id="sidebar">
    <h2>Musperin Admin Panel</h2>
    <div class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home icon"></i>
            <span class="text">Beranda</span>
        </a>
        <a href="{{ route('admin.collections.index') }}" class="{{ request()->routeIs('admin.collections.*') ? 'active' : '' }}">
            <i class="fas fa-book icon"></i>
            <span class="text">Koleksi</span>
        </a>
        <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
            <i class="fas fa-newspaper icon"></i>
            <span class="text">Berita</span>
        </a>
        <a href="{{ route('admin.activities.index') }}" class="{{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt icon"></i>
            <span class="text">Kegiatan</span>
        </a>
        <a href="{{ route('admin.profile.index') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <i class="fas fa-info-circle icon"></i>
            <span class="text">Profile</span>
        </a>
        <a href="{{ route('admin.carousels.index') }}" class="{{ request()->routeIs('admin.carousels.*') ? 'active' : '' }}">
            <i class="fas fa-images icon"></i>
            <span class="text">Carousel</span>
        </a>
        @if(in_array(auth()->user()->role, ['owner', 'admin']))
        <a href="{{ route('admin.accounts.index') }}" class="{{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
            <i class="fas fa-user-tie icon"></i>
            <span class="text">Akun</span>
        </a>
        @endif
        <a href="{{ route('admin.audit.index') }}" class="{{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
            <i class="fas fa-history icon"></i>
            <span class="text">Histori</span>
        </a>
    </div>

    <form action="{{ route('admin.logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="logout-button">
            <i class="fas fa-sign-out-alt"></i>
            <span class="text">Keluar</span>
        </button>
    </form>

    <button class="toggle-button" onclick="toggleSidebar()">
        <i class="fas fa-angle-left" id="toggle-icon"></i>
    </button>
</div>
