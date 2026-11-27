@extends('layouts.user')
@section('title', 'Kegiatan - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-activity.css')
@endpush

@section('content')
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

    $today = now()->startOfDay();
    $classifyActivity = function ($activity) use ($today): array {
        $isSpecial = $activity->type === 'special';
        if (!$isSpecial || !$activity->start_date) {
            return ['key' => 'ongoing', 'label' => 'Berlangsung', 'badge' => 'm-badge--primary', 'order' => 0];
        }
        $start = $activity->start_date->copy()->startOfDay();
        $end = ($activity->end_date ?? $activity->start_date)->copy()->endOfDay();

        if ($today->between($start, $end)) {
            return ['key' => 'ongoing', 'label' => 'Berlangsung', 'badge' => 'm-badge--primary', 'order' => 0];
        }
        if ($start->gt($today)) {
            return ['key' => 'upcoming', 'label' => 'Akan Datang', 'badge' => 'm-badge--accent', 'order' => 1];
        }
        return ['key' => 'past', 'label' => 'Selesai', 'badge' => 'm-badge--muted', 'order' => 2];
    };

    $decorated = $activities->getCollection()->map(function ($activity) use ($classifyActivity) {
        return (object) [
            'model' => $activity,
            'status' => $classifyActivity($activity),
        ];
    })->sortBy(fn ($entry) => $entry->status['order'])->values();

    $activeAndUpcoming = $decorated->filter(fn ($entry) => $entry->status['key'] !== 'past')->values();
    $pastActivities = $decorated->filter(fn ($entry) => $entry->status['key'] === 'past')->values();

    $formatWaNumber = function (?string $raw): string {
        $digits = preg_replace('/[^0-9]/', '', (string) ($raw ?: '+62 822-8723-3036'));
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return $digits !== '' ? $digits : '6282287233036';
    };
@endphp

@include('partials.user.page-header', [
    'title' => 'Kegiatan Museum',
    'current' => 'Kegiatan',
    'description' => 'Temukan pameran tetap, lokakarya edukatif, dan acara khusus yang diselenggarakan di Museum Perkebunan Indonesia.',
])

<section class="m-section m-section--tight-top activities-section">
    <div class="m-container">
        {{-- Toolbar: Pencarian + Segmented Filter Tabs --}}
        <div class="m-toolbar activity-toolbar">
            <form method="GET" action="{{ route('activities.index') }}" class="m-search-field activity-search-form" id="activitySearchForm" role="search" aria-label="Cari kegiatan">
                <i class="fas fa-search m-search-field__icon" aria-hidden="true"></i>
                <label for="searchInput" class="sr-only">Cari kegiatan</label>
                <input
                    type="search"
                    name="search"
                    class="m-input"
                    value="{{ $currentSearch }}"
                    placeholder="Cari nama atau deskripsi kegiatan..."
                    id="searchInput"
                >
                <input type="hidden" name="type" id="activityTypeInput" value="{{ $currentType }}">
            </form>

            <nav class="activities-tabs m-segmented" aria-label="Filter jenis kegiatan">
                <a href="{{ $buildTabUrl('all') }}" class="tab-button{{ $currentType === 'all' ? ' active' : '' }}" data-type="all" @if($currentType === 'all') aria-current="page" @endif>Semua</a>
                <a href="{{ $buildTabUrl('permanent') }}" class="tab-button{{ $currentType === 'permanent' ? ' active' : '' }}" data-type="permanent" @if($currentType === 'permanent') aria-current="page" @endif>Pameran Tetap</a>
                <a href="{{ $buildTabUrl('special') }}" class="tab-button{{ $currentType === 'special' ? ' active' : '' }}" data-type="special" @if($currentType === 'special') aria-current="page" @endif>Acara Khusus</a>
            </nav>
        </div>

        <div class="activities-results-wrapper" id="activitiesResultsWrapper">
            <div class="activities-loading" id="activitiesLoading" role="status" aria-live="polite">
                <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
                <span>Memuat kegiatan...</span>
            </div>

            <div class="activities-results" id="activitiesResults">
                @if($decorated->isEmpty())
                    <div class="m-empty-state">
                        <div class="m-empty-state__icon" aria-hidden="true">
                            <i class="far fa-calendar-times"></i>
                        </div>
                        <h2 class="m-empty-state__title">Kegiatan tidak ditemukan</h2>
                        <p class="m-empty-state__desc">
                            @if($currentSearch || $currentType !== 'all')
                                Tidak ada kegiatan yang cocok dengan filter atau kata kunci pencarian saat ini.
                            @else
                                Belum ada kegiatan yang tersedia saat ini.
                            @endif
                        </p>
                        @if($currentSearch || $currentType !== 'all')
                            <a href="{{ route('activities.index') }}" class="m-btn m-btn--primary m-btn--sm">Tampilkan semua kegiatan</a>
                        @endif
                    </div>
                @else
                    {{-- Kegiatan Berlangsung & Akan Datang --}}
                    @if($activeAndUpcoming->isNotEmpty())
                        <div class="activities-grid">
                            @foreach($activeAndUpcoming as $entry)
                                @php
                                    $activity = $entry->model;
                                    $status = $entry->status;
                                    $isSpecial = $activity->type === 'special';
                                    $dateLabel = $isSpecial && $activity->start_date
                                        ? ($activity->end_date && !$activity->start_date->isSameDay($activity->end_date)
                                            ? $activity->start_date->translatedFormat('d') . '–' . $activity->end_date->translatedFormat('d M Y')
                                            : $activity->start_date->translatedFormat('d M Y'))
                                        : 'Setiap Hari';
                                    $timeLabel = $activity->time ?: '08.00 - 16.00 WIB';
                                    $priceLabel = $activity->price !== null
                                        ? ($activity->price > 0 ? 'Rp ' . number_format($activity->price, 0, ',', '.') : 'Gratis')
                                        : null;
                                    $features = $activity->features ?: ['Tur interaktif', 'Info terpusat', 'Pengalaman menarik'];
                                    $waDigits = $formatWaNumber($activity->contact ?? null);
                                    $waMessage = 'Halo Musperin, saya ingin mendaftar/menanyakan informasi mengenai kegiatan "' . $activity->name . '".';
                                    $waUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waMessage);
                                    $activityWebp = \App\Services\ImageOptimizer::webpPath($activity->image);
                                @endphp
                                <article class="m-card activity-card">
                                    <div class="m-card__media">
                                        <picture>
                                            @if(\App\Services\ImageOptimizer::hasWebpVariant($activity->image))
                                                <source srcset="{{ asset('storage/' . $activityWebp) }}" type="image/webp">
                                            @endif
                                            <img src="{{ $activity->image ? asset('storage/' . $activity->image) : asset('images/layouts/no-image.png') }}" alt="{{ $activity->name }}" loading="lazy" decoding="async">
                                        </picture>
                                        <div class="m-card__badges-top">
                                            <span class="m-badge {{ $isSpecial ? 'm-badge--accent-soft' : 'm-badge--primary-soft' }}">
                                                {{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}
                                            </span>
                                            <span class="m-badge {{ $status['badge'] }}">{{ $status['label'] }}</span>
                                        </div>
                                    </div>

                                    <div class="m-card__body">
                                        <h2 class="m-card__title">{{ $activity->name }}</h2>

                                        <ul class="activity-meta-list" aria-label="Informasi jadwal kegiatan">
                                            <li><i class="far fa-calendar-alt" aria-hidden="true"></i><span>{{ $dateLabel }}</span></li>
                                            <li><i class="far fa-clock" aria-hidden="true"></i><span>{{ $timeLabel }}</span></li>
                                            <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>Musperin 1 &amp; 2</span></li>
                                            @if($priceLabel !== null)
                                                <li><i class="fas fa-ticket-alt" aria-hidden="true"></i><span>{{ $priceLabel }}</span></li>
                                            @endif
                                        </ul>

                                        <p class="m-card__desc activity-excerpt-text">{{ strip_tags($activity->description) }}</p>

                                        <div class="m-card__footer activity-card__actions">
                                            <button
                                                type="button"
                                                class="m-btn m-btn--outline m-btn--sm activity-detail-btn"
                                                data-title="{{ $activity->name }}"
                                                data-type="{{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}"
                                                data-status="{{ $status['label'] }}"
                                                data-date="{{ $dateLabel }}"
                                                data-time="{{ $timeLabel }}"
                                                data-location="Musperin 1 & 2"
                                                data-price="{{ $priceLabel ?? '' }}"
                                                data-description="{{ strip_tags($activity->description) }}"
                                                data-features="{{ json_encode($features) }}"
                                                data-wa-url="{{ $waUrl }}"
                                            >
                                                <span>Detail</span>
                                            </button>
                                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="m-btn m-btn--primary m-btn--sm">
                                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                                <span>Daftar via WhatsApp</span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    {{-- Kegiatan Sebelumnya (Status Selesai) --}}
                    @if($pastActivities->isNotEmpty())
                        <div class="activities-past-section">
                            <div class="activities-past-section__head">
                                <h2>Kegiatan Sebelumnya</h2>
                                <span class="m-section-head__rule" aria-hidden="true"></span>
                                <p>Arsip acara khusus yang telah selesai dilaksanakan di Museum Perkebunan Indonesia.</p>
                            </div>

                            <div class="activities-grid">
                                @foreach($pastActivities as $entry)
                                    @php
                                        $activity = $entry->model;
                                        $status = $entry->status;
                                        $isSpecial = $activity->type === 'special';
                                        $dateLabel = $isSpecial && $activity->start_date
                                            ? ($activity->end_date && !$activity->start_date->isSameDay($activity->end_date)
                                                ? $activity->start_date->translatedFormat('d') . '–' . $activity->end_date->translatedFormat('d M Y')
                                                : $activity->start_date->translatedFormat('d M Y'))
                                            : 'Setiap Hari';
                                        $timeLabel = $activity->time ?: '08.00 - 16.00 WIB';
                                        $priceLabel = $activity->price !== null
                                            ? ($activity->price > 0 ? 'Rp ' . number_format($activity->price, 0, ',', '.') : 'Gratis')
                                            : null;
                                        $features = $activity->features ?: ['Tur interaktif', 'Info terpusat', 'Pengalaman menarik'];
                                        $waDigits = $formatWaNumber($activity->contact ?? null);
                                        $waMessage = 'Halo Musperin, saya ingin menanyakan jadwal berikutnya untuk kegiatan "' . $activity->name . '".';
                                        $waUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waMessage);
                                        $activityWebp = \App\Services\ImageOptimizer::webpPath($activity->image);
                                    @endphp
                                    <article class="m-card activity-card activity-card--past">
                                        <div class="m-card__media">
                                            <picture>
                                                @if(\App\Services\ImageOptimizer::hasWebpVariant($activity->image))
                                                    <source srcset="{{ asset('storage/' . $activityWebp) }}" type="image/webp">
                                                @endif
                                                <img src="{{ $activity->image ? asset('storage/' . $activity->image) : asset('images/layouts/no-image.png') }}" alt="{{ $activity->name }}" loading="lazy" decoding="async">
                                            </picture>
                                            <div class="m-card__badges-top">
                                                <span class="m-badge {{ $isSpecial ? 'm-badge--accent-soft' : 'm-badge--primary-soft' }}">
                                                    {{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}
                                                </span>
                                                <span class="m-badge {{ $status['badge'] }}">{{ $status['label'] }}</span>
                                            </div>
                                        </div>

                                        <div class="m-card__body">
                                            <h3 class="m-card__title">{{ $activity->name }}</h3>

                                            <ul class="activity-meta-list" aria-label="Informasi jadwal kegiatan">
                                                <li><i class="far fa-calendar-alt" aria-hidden="true"></i><span>{{ $dateLabel }}</span></li>
                                                <li><i class="far fa-clock" aria-hidden="true"></i><span>{{ $timeLabel }}</span></li>
                                                <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>Musperin 1 &amp; 2</span></li>
                                                @if($priceLabel !== null)
                                                    <li><i class="fas fa-ticket-alt" aria-hidden="true"></i><span>{{ $priceLabel }}</span></li>
                                                @endif
                                            </ul>

                                            <p class="m-card__desc activity-excerpt-text">{{ strip_tags($activity->description) }}</p>

                                            <div class="m-card__footer activity-card__actions">
                                                <button
                                                    type="button"
                                                    class="m-btn m-btn--outline m-btn--sm activity-detail-btn"
                                                    data-title="{{ $activity->name }}"
                                                    data-type="{{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}"
                                                    data-status="{{ $status['label'] }}"
                                                    data-date="{{ $dateLabel }}"
                                                    data-time="{{ $timeLabel }}"
                                                    data-location="Musperin 1 & 2"
                                                    data-price="{{ $priceLabel ?? '' }}"
                                                    data-description="{{ strip_tags($activity->description) }}"
                                                    data-features="{{ json_encode($features) }}"
                                                    data-wa-url="{{ $waUrl }}"
                                                >
                                                    <span>Detail</span>
                                                </button>
                                                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="m-btn m-btn--outline m-btn--sm">
                                                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                                    <span>Daftar via WhatsApp</span>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                {{ $activities->appends(request()->query())->links('partials.user.pagination') }}
            </div>
        </div>
    </div>
</section>

{{-- Accessible Activity Detail Modal --}}
<div id="readMoreModal" class="activity-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>
    <div class="activity-modal__dialog">
        <div class="activity-modal__header">
            <div>
                <div class="activity-modal__badges" id="modalBadges"></div>
                <h2 class="activity-modal__title" id="modalTitle"></h2>
            </div>
            <button type="button" class="activity-modal__close close" aria-label="Tutup detail kegiatan">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="activity-modal__body">
            <ul class="activity-meta-list activity-modal__meta" id="modalMeta"></ul>
            <p class="activity-modal__desc" id="modalText"></p>
            <div class="activity-modal__features-wrap" id="modalFeaturesWrap">
                <h3>Rangkaian &amp; Fasilitas</h3>
                <ul class="activity-modal__features" id="modalFeatures"></ul>
            </div>
        </div>
        <div class="activity-modal__footer">
            <button type="button" class="m-btn m-btn--outline m-btn--sm activity-modal__dismiss">Tutup</button>
            <a href="#" id="modalWaLink" target="_blank" rel="noopener noreferrer" class="m-btn m-btn--primary m-btn--sm">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                <span>Daftar via WhatsApp</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-activity.js')
@endpush
