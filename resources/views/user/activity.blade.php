@extends('layouts.user')
@section('title', 'Kegiatan - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-activity.css')
@endpush

@section('content')
<!-- Carousel -->
@include('partials.user.carousel')

<!-- Activities Section -->
<section class="activities-section">
    @php
        $currentType = in_array($type ?? 'all', ['all', 'permanent', 'special'], true) ? ($type ?? 'all') : 'all';
        $currentSearch = request('search');
        $buildTabUrl = function (string $tabType) use ($currentSearch): string {
            $params = ['type' => $tabType];
            if ($currentSearch !== null && $currentSearch !== '') {
                $params['search'] = $currentSearch;
            }
            return route('activities.index', $params);
        };
    @endphp
    <form method="GET" action="{{ route('activities.index') }}" class="search-container" id="activitySearchForm">
        <input type="text" name="search" class="search-input" value="{{ $currentSearch }}" placeholder="Cari Kegiatan..." id="searchInput">
        <span class="search-icon">
            <i class="fas fa-search"></i>
        </span>
        <input type="hidden" name="type" id="activityTypeInput" value="{{ $currentType }}">
    </form>

    <div class="activities-container">
        <div class="section-header">
            <h2>Kegiatan Museum</h2>
            <p>Jelajahi berbagai pameran dan acara khusus kami</p>
        </div>
        
        <div class="activities-tabs" aria-label="Filter jenis kegiatan">
            <a href="{{ $buildTabUrl('all') }}" class="tab-button {{ $currentType === 'all' ? 'active' : '' }}" data-type="all" @if($currentType === 'all') aria-current="page" @endif>Semua</a>
            <a href="{{ $buildTabUrl('permanent') }}" class="tab-button {{ $currentType === 'permanent' ? 'active' : '' }}" data-type="permanent" @if($currentType === 'permanent') aria-current="page" @endif>Pameran Tetap</a>
            <a href="{{ $buildTabUrl('special') }}" class="tab-button {{ $currentType === 'special' ? 'active' : '' }}" data-type="special" @if($currentType === 'special') aria-current="page" @endif>Acara Khusus</a>
        </div>

        <div class="activities-results-wrapper" id="activitiesResultsWrapper">
            <div class="activities-loading" id="activitiesLoading" role="status" aria-live="polite">
                <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
                <span>Memuat kegiatan...</span>
            </div>

            <div class="activities-results" id="activitiesResults">
                <div class="activities-grid">
            @forelse($activities as $activity)
            @php
                $isSpecial = $activity->type === 'special';
                $dateLabel = $isSpecial && $activity->start_date
                    ? ($activity->end_date && !$activity->start_date->isSameDay($activity->end_date)
                        ? $activity->start_date->translatedFormat('d') . '-' . $activity->end_date->translatedFormat('d F Y')
                        : $activity->start_date->translatedFormat('d F Y'))
                    : 'Setiap Hari';
                $features = $activity->features ?: ['Tur interaktif', 'Info terpusat', 'Pengalaman menarik'];
            @endphp
            <div class="activity-card {{ $activity->type === 'permanent' ? 'permanent' : 'temporary' }}">
                <div class="card-image">
                    @php($activityWebp = \App\Services\ImageOptimizer::webpPath($activity->image))
                    <picture>
                        @if(\App\Services\ImageOptimizer::hasWebpVariant($activity->image))
                        <source srcset="{{ asset('storage/' . $activityWebp) }}" type="image/webp">
                        @endif
                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->name }}" loading="lazy" decoding="async">
                    </picture>
                    @if($isSpecial && $activity->start_date)
                    <div class="date-badge">
                        <span>{{ $activity->start_date->format('d') }}</span>
                        <span>{{ $activity->start_date->format('M') }}</span>
                    </div>
                    @endif
                    <div class="event-type-badge {{ !$isSpecial ? 'permanent-badge' : '' }}">
                        {{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}
                    </div>
                </div>
                <div class="card-content">
                    <h3>{{ $activity->name }}</h3>
                    <div class="activity-meta">
                        @if($isSpecial && $activity->start_date)
                        <span class="meta-item">
                            <i class="fas fa-calendar-day"></i> {{ $dateLabel }}
                        </span>
                        @else
                        <span class="meta-item">
                            <i class="fas fa-calendar-alt"></i> {{ $dateLabel }}
                        </span>
                        @endif
                        <span class="meta-item">
                            <i class="fas fa-clock"></i> {{ $activity->time ?? '08.00 - 16.00 WIB' }}
                        </span>
                        @if($activity->price !== null)
                        <span class="meta-item">
                            <i class="fas fa-tag"></i> {{ $activity->price > 0 ? 'Rp ' . number_format($activity->price, 0, ',', '.') : 'Gratis' }}
                        </span>
                        @endif
                    </div>
                    <div class="excerpt">
                        <p class="excerpt-text">{{ strip_tags($activity->description) }}</p>
                        <div class="read-more-trigger">
                            <span class="read-more-text">
                                <i class="fas fa-eye"></i> Baca selengkapnya
                            </span>
                        </div>
                        <ul class="activity-details">
                            @foreach($features as $feature)
                            <li><i class="fas fa-check-circle"></i> {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="activity-contact">
                        <strong>Info lebih lanjut hubungi:</strong>
                        @php($contactPhone = $activity->contact ?? '+62 822-8723-3036')
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" class="contact-number" data-phone="{{ $contactPhone }}">
                            <i class="fas fa-phone-alt"></i> {{ $contactPhone }}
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
        </div>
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

<div id="copyNotification" class="copy-notification" style="position:fixed; bottom:24px; right:24px; background:#2d8659; color:#fff; padding:10px 18px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.2); z-index:9999; opacity:0; pointer-events:none; transition:opacity 0.25s ease;">
    <i class="fas fa-check-circle"></i> Nomor kontak disalin ke clipboard
</div>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-activity.js')
@endpush
