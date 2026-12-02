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

    $today = now()->toDateString();

    $formatWaNumber = function (?string $raw): string {
        $digits = preg_replace('/[^0-9]/', '', (string) ($raw ?: '+62 822-8723-3036'));
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return $digits !== '' ? $digits : '6282287233036';
    };

    $actTabBtnCls = 'tab-button inline-flex items-center justify-center min-h-[38px] px-[16px] py-[8px] rounded-[8px] text-[0.875rem] font-semibold text-text-muted no-underline whitespace-nowrap [transition:background-color_0.22s_ease,color_0.22s_ease] hover:text-primary-dark hover:bg-primary-soft [&.active]:bg-primary [&.active]:text-surface [&.active]:hover:bg-primary [&.active]:hover:text-surface max-768:min-h-[34px] max-768:px-[12px] max-768:py-[6px] max-768:text-[0.78rem] max-640:flex-auto max-640:px-[8px] max-480:min-h-[32px] max-480:px-[6px] max-480:py-[5px] max-480:text-[0.72rem]';
    $actMetaListBase = 'activity-meta-list list-none mt-[2px] mx-0 mb-0 flex flex-wrap max-640:flex-col max-640:items-start gap-y-[6px] gap-x-[14px] max-768:gap-y-[3px] max-768:gap-x-[8px] text-[0.875rem]/[1.25rem] max-768:text-[0.74rem]/[1.25] max-480:text-[0.7rem]/[1.25] text-text-muted [&>li]:inline-flex [&>li]:items-start [&>li]:gap-[6px] max-768:[&>li]:gap-[4px] [&_i]:text-primary [&_i]:text-[0.85em] [&_i]:w-[14px] max-768:[&_i]:w-[12px] [&_i]:mt-[2px] [&_i]:text-center [&_i]:shrink-0';
@endphp

<div class="m-container" data-filter-list data-filter-default="type=all">
    {{-- Toolbar: Pencarian + Segmented Filter Tabs --}}
    <div class="m-toolbar activity-toolbar justify-between">
        <form method="GET" action="{{ route('activities.index') }}" class="m-search-field activity-search-form m-0" id="activitySearchForm" role="search" aria-label="Cari kegiatan">
            <i class="fas fa-search m-search-field__icon" aria-hidden="true"></i>
            <label for="searchInput" class="sr-only">Cari kegiatan</label>
            <input
                type="search"
                name="search"
                class="m-input"
                value="{{ $currentSearch }}"
                placeholder="Cari nama atau deskripsi kegiatan..."
                id="searchInput"
                data-filter-live
            >
            <input type="hidden" name="type" id="activityTypeInput" value="{{ $currentType }}">
        </form>

        <nav class="activities-tabs m-segmented max-640:w-full" aria-label="Filter jenis kegiatan">
            <a data-filter-link data-filter-with-search href="{{ $buildTabUrl('all') }}" class="{{ $actTabBtnCls }}{{ $currentType === 'all' ? ' active' : '' }}" data-type="all" @if($currentType === 'all') aria-current="page" @endif>Semua</a>
            <a data-filter-link data-filter-with-search href="{{ $buildTabUrl('permanent') }}" class="{{ $actTabBtnCls }}{{ $currentType === 'permanent' ? ' active' : '' }}" data-type="permanent" @if($currentType === 'permanent') aria-current="page" @endif>Pameran Tetap</a>
            <a data-filter-link data-filter-with-search href="{{ $buildTabUrl('special') }}" class="{{ $actTabBtnCls }}{{ $currentType === 'special' ? ' active' : '' }}" data-type="special" @if($currentType === 'special') aria-current="page" @endif>Acara Khusus</a>
        </nav>
    </div>

    <div class="activities-results-wrapper group relative min-h-[220px]" id="activitiesResultsWrapper">
        <div class="activities-loading hidden group-[.is-loading]:flex items-center justify-center gap-[10px] px-[18px] py-[12px] mb-[24px] bg-primary-soft text-primary-dark border border-border rounded-[12px] text-[0.875rem] font-semibold" id="activitiesLoading" role="status" aria-live="polite">
            <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
            <span>Memuat kegiatan...</span>
        </div>

        <div class="activities-results group-[.is-loading]:opacity-50 group-[.is-loading]:pointer-events-none group-[.is-loading]:[transition:opacity_0.2s_ease]" id="activitiesResults">
            @if($activities->isEmpty())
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
                        <a data-filter-link href="{{ route('activities.index') }}" class="m-btn m-btn--primary m-btn--sm">Tampilkan semua kegiatan</a>
                    @endif
                </div>
            @else
                <div class="activities-grid grid grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[12px] max-480:gap-[8px]">
                    @foreach($activities as $activity)
                        @php
                            $isSpecial = $activity->type === 'special';
                            $upcoming = $isSpecial && $activity->start_date?->toDateString() > $today;
                            $status = $upcoming
                                ? ['label' => 'Akan Datang', 'badge' => 'm-badge--accent']
                                : ['label' => 'Berlangsung', 'badge' => 'm-badge--primary'];
                            $dateLabel = $activity->dateLabel();
                            $timeLabel = $activity->time ?: '08.00 - 16.00 WIB';
                            $priceLabel = $activity->price !== null
                                ? ($activity->price > 0 ? 'Rp ' . $activity->formattedPrice() : 'Gratis')
                                : null;
                            $features = $activity->features ?: ['Tur interaktif', 'Info terpusat', 'Pengalaman menarik'];
                            $waDigits = $formatWaNumber($activity->contact ?? null);
                            $waMessage = 'Halo Musperin, saya ingin mendaftar/menanyakan informasi mengenai kegiatan "' . $activity->name . '".';
                            $waUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waMessage);
                        @endphp
                        <article class="m-card activity-card min-w-0">
                            <div class="m-card__media max-768:h-[140px] max-480:h-[118px]">
                                <picture>
                                    @include('partials.webp-source', ['path' => $activity->image])
                                    <img src="{{ $activity->image ? asset('storage/' . $activity->image) : asset('images/layouts/no-image.png') }}" alt="{{ $activity->name }}" loading="lazy" decoding="async">
                                </picture>
                                <div class="m-card__badges-top max-640:flex-col max-640:items-start max-640:gap-[4px]">
                                    <span class="m-badge {{ $isSpecial ? 'm-badge--accent-soft' : 'm-badge--primary-soft' }}">
                                        {{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}
                                    </span>
                                    <span class="m-badge {{ $status['badge'] }}">{{ $status['label'] }}</span>
                                </div>
                            </div>

                            <div class="m-card__body max-480:p-[9px]">
                                <h2 class="m-card__title">{{ $activity->name }}</h2>

                                <ul class="{{ $actMetaListBase }} p-0" aria-label="Informasi jadwal kegiatan">
                                    <li><i class="far fa-calendar-alt" aria-hidden="true"></i><span>{{ $dateLabel }}</span></li>
                                    <li><i class="far fa-clock" aria-hidden="true"></i><span>{{ $timeLabel }}</span></li>
                                    <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>Musperin 1 &amp; 2</span></li>
                                    @if($priceLabel !== null)
                                        <li><i class="fas fa-ticket-alt" aria-hidden="true"></i><span>{{ $priceLabel }}</span></li>
                                    @endif
                                </ul>

                                <p class="m-card__desc activity-excerpt-text">{{ strip_tags($activity->description) }}</p>

                                <div class="m-card__footer activity-card__actions flex flex-wrap max-640:flex-col max-640:items-stretch gap-[8px] max-768:gap-[6px] max-480:gap-[5px] justify-start">
                                    <button
                                        type="button"
                                        class="m-btn m-btn--outline m-btn--sm activity-detail-btn flex-none max-640:w-full max-480:px-[6px] max-480:text-[0.7rem]"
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
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="m-btn m-btn--primary m-btn--sm flex-auto max-640:w-full max-480:px-[6px] max-480:gap-[4px] max-480:text-[0.7rem]">
                                        <i class="fab fa-whatsapp shrink-0" aria-hidden="true"></i>
                                        <span>Daftar via WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{ $activities->appends(request()->query())->links('partials.user.pagination') }}
        </div>
    </div>
</div>
