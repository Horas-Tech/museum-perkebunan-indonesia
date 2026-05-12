@extends('layouts.user')
@section('title', 'Kegiatan - Museum Perkebunan Indonesia')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/caraousel.css') }}">
<link rel="stylesheet" href="{{ asset('css/user/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/user/activity.css') }}">
@endpush

@section('content')
<!-- Carousel -->
<div class="carousel">
    @forelse($carousels as $index => $carousel)
    <div><img src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel {{ $index + 1 }}"></div>
    @empty
    <div><img src="{{ asset('images/carousels/Banner.jpg') }}" alt="Banner Default 1"></div>
    <div><img src="{{ asset('images/carousels/Banner Museum.jpeg') }}" alt="Banner Default 2"></div>
    @endforelse
</div>

<!-- Activities Section -->
<section class="activities-section">
    <form method="GET" action="{{ route('activities.index') }}" class="search-container">
        <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Cari Kegiatan..." id="searchInput">
        <span class="search-icon">
            <i class="fas fa-search"></i>
        </span>
        <input type="hidden" name="type" value="{{ $type ?? 'all' }}">
    </form>

    <div class="activities-container">
        <div class="section-header">
            <h2>Kegiatan Museum</h2>
            <p>Jelajahi berbagai pameran dan acara khusus kami</p>
        </div>
        
        <div class="activities-tabs">
            <button class="tab-button {{ request('type', 'all') === 'all' ? 'active' : '' }}" data-tab="all" onclick="window.location.href='{{ route('activities.index', ['type' => 'all', 'search' => request('search')]) }}'">Semua</button>
            <button class="tab-button {{ request('type') === 'permanent' ? 'active' : '' }}" data-tab="permanent" onclick="window.location.href='{{ route('activities.index', ['type' => 'permanent', 'search' => request('search')]) }}'">Pameran Tetap</button>
            <button class="tab-button {{ request('type') === 'special' ? 'active' : '' }}" data-tab="temporary" onclick="window.location.href='{{ route('activities.index', ['type' => 'special', 'search' => request('search')]) }}'">Acara Khusus</button>
        </div>
        
        <div class="activities-grid">
            @forelse($activities as $activity)
            <div class="activity-card {{ $activity->type === 'permanent' ? 'permanent' : 'temporary' }}">
                <div class="card-image">
                    <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->name }}">
                    @if($activity->type === 'special' && $activity->start_date)
                    <div class="date-badge">
                        <span>{{ $activity->start_date->format('d') }}</span>
                        <span>{{ $activity->start_date->format('M') }}</span>
                    </div>
                    @endif
                    <div class="event-type-badge {{ $activity->type === 'permanent' ? 'permanent-badge' : '' }}">
                        {{ $activity->type === 'permanent' ? 'Pameran Tetap' : 'Acara Khusus' }}
                    </div>
                </div>
                <div class="card-content">
                    <h3>{{ $activity->name }}</h3>
                    <div class="activity-meta">
                        @if($activity->type === 'special' && $activity->start_date)
                        <span class="meta-item">
                            <i class="fas fa-calendar-day"></i> {{ $activity->start_date->format('d') }}-{{ $activity->end_date->format('d M Y') }}
                        </span>
                        @else
                        <span class="meta-item">
                            <i class="fas fa-calendar-alt"></i> Setiap Hari
                        </span>
                        @endif
                        <span class="meta-item">
                            <i class="fas fa-clock"></i> 08.00 - 16.00 WIB
                        </span>
                    </div>
                    <div class="excerpt">
                        <p class="excerpt-text">{{ strip_tags($activity->description) }}</p>
                        <div class="read-more-trigger">
                            <span class="read-more-text" onclick="showModal('{{ addslashes($activity->name) }}', '{{ addslashes(preg_replace('/\s+/', ' ', strip_tags($activity->description))) }}')">
                                <i class="fas fa-eye"></i> Baca selengkapnya
                            </span>
                        </div>
                        <ul class="activity-details">
                            <li><i class="fas fa-check-circle"></i> Tur interaktif</li>
                            <li><i class="fas fa-check-circle"></i> Info terpusat</li>
                            <li><i class="fas fa-check-circle"></i> Pengalaman menarik</li>
                        </ul>
                    </div>
                    <div class="activity-contact">
                        <strong>Info lebih lanjut hubungi:</strong>
                        <a href="tel:+6282287233036" class="contact-number">
                            <i class="fas fa-phone-alt"></i> +62 822-8723-3036
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                <p>Belum ada kegiatan yang tersedia.</p>
            </div>
            @endforelse
        </div>
        
        {{ $activities->appends(request()->query())->links('partials.user.pagination') }}
    </div>
</section>

<!-- Modal untuk Read More -->
<div id="readMoreModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle"></h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p id="modalText"></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showModal(title, text) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalText').innerText = text;
    document.getElementById('readMoreModal').style.display = "block";
}

document.querySelector('.close').onclick = function() {
    document.getElementById('readMoreModal').style.display = "none";
}

window.onclick = function(event) {
    if (event.target == document.getElementById('readMoreModal')) {
        document.getElementById('readMoreModal').style.display = "none";
    }
}
</script>
<script src="{{ asset('js/user/activity.js') }}"></script>
@endpush
