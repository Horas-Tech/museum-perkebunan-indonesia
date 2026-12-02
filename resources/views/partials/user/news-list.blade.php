@php
    $activeTag = (string) request('tag', '');
    $activeSearch = (string) request('search', '');
    $hasFilters = $activeTag !== '' || $activeSearch !== '';
    $buildTagUrl = function (?string $slug) use ($activeSearch): string {
        $params = [];
        if ($slug) {
            $params['tag'] = $slug;
        }
        if ($activeSearch !== '') {
            $params['search'] = $activeSearch;
        }
        return route('news.index', $params);
    };

    $items = $news->getCollection()->values();
    $showFeatured = $news->currentPage() === 1 && $items->isNotEmpty();
    $featuredItem = $showFeatured ? $items->first() : null;
    $gridItems = $showFeatured ? $items->slice(1)->values() : $items;
@endphp

<div class="m-container" data-filter-list>
    {{-- Toolbar: Pencarian + Filter Kategori/Tag --}}
    <div class="m-toolbar news-toolbar flex-col items-stretch gap-[14px] max-768:gap-[10px]">
        <form method="GET" action="{{ route('news.index') }}" class="news-search-form flex flex-wrap items-center gap-[10px] max-768:gap-[8px] m-0" role="search" aria-label="Cari berita">
            <div class="m-search-field">
                <i class="fas fa-search m-search-field__icon" aria-hidden="true"></i>
                <label for="newsSearchInput" class="sr-only">Cari berita</label>
                <input
                    id="newsSearchInput"
                    type="search"
                    name="search"
                    class="m-input"
                    value="{{ $activeSearch }}"
                    placeholder="Cari judul berita atau artikel..."
                >
            </div>
            @if($activeTag !== '')
                <input type="hidden" name="tag" value="{{ $activeTag }}">
            @endif
            <button type="submit" class="m-btn m-btn--primary m-btn--sm">
                <i class="fas fa-search" aria-hidden="true"></i>
                <span>Cari</span>
            </button>
            @if($hasFilters)
                <a data-filter-link href="{{ route('news.index') }}" class="m-btn m-btn--outline m-btn--sm">
                    <i class="fas fa-undo" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            @endif
        </form>

        @if($newsTags->isNotEmpty())
            <nav class="m-chip-bar news-filter-chips pt-[12px] max-768:pt-[8px] border-t border-t-border" aria-label="Filter kategori berita">
                <a data-filter-link href="{{ $buildTagUrl(null) }}" class="m-filter-chip {{ $activeTag === '' ? 'active' : '' }}" @if($activeTag === '') aria-current="page" @endif>
                    Semua
                </a>
                @foreach($newsTags as $tag)
                    <a data-filter-link
                        href="{{ $buildTagUrl($tag->slug) }}"
                        class="m-filter-chip {{ $activeTag === $tag->slug ? 'active' : '' }}"
                        @if($activeTag === $tag->slug) aria-current="page" @endif
                    >
                        {{ $tag->name }}
                    </a>
                @endforeach
            </nav>
        @endif
    </div>

    @if($items->isEmpty())
        <div data-filter-results class="m-empty-state">
            <div class="m-empty-state__icon" aria-hidden="true">
                <i class="far fa-newspaper"></i>
            </div>
            <h2 class="m-empty-state__title">Berita tidak ditemukan</h2>
            <p class="m-empty-state__desc">
                @if($hasFilters)
                    Tidak ada berita yang sesuai dengan kata kunci atau kategori yang dipilih.
                @else
                    Belum ada berita yang dipublikasikan saat ini.
                @endif
            </p>
            @if($hasFilters)
                <a data-filter-link href="{{ route('news.index') }}" class="m-btn m-btn--primary m-btn--sm">Tampilkan semua berita</a>
            @endif
        </div>
    @else
        {{-- Berita Utama (Horizontal, Lebar Penuh) --}}
        @if($featuredItem)
            @php($featuredImg = $featuredItem->images->where('position', 1)->first())
            <article data-filter-results class="m-card news-featured grid grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] max-992:grid-cols-1 mb-[32px] max-768:mb-[18px] max-480:mb-[14px]">
                <div class="m-card__media news-featured__media h-full min-h-[320px] max-992:min-h-[auto] max-768:h-[180px] max-480:h-[155px]">
                    <picture>
                        @include('partials.webp-source', ['path' => $featuredImg?->image])
                        <img
                            src="{{ $featuredImg ? asset('storage/' . $featuredImg->image) : asset('images/layouts/no-image.png') }}"
                            alt="{{ $featuredItem->title }}"
                            fetchpriority="high"
                        >
                    </picture>
                    <div class="m-card__badges-top">
                        <span class="m-badge m-badge--accent">Berita Utama</span>
                    </div>
                </div>
                <div class="m-card__body news-featured__body p-[32px] max-992:p-[20px] max-768:p-[14px] max-480:p-[12px] gap-[14px] max-768:gap-[8px] max-480:gap-[6px]">
                    <div class="m-card__meta">
                        @if($featuredItem->tags->count() > 0)
                            <span class="m-badge m-badge--primary-soft">{{ $featuredItem->tags->first()->name }}</span>
                        @endif
                        <span class="m-card__meta-item">
                            <i class="far fa-calendar-alt" aria-hidden="true"></i>
                            {{ $featuredItem->created_at->translatedFormat('d M Y') }}
                        </span>
                        @if($featuredItem->author)
                            <span class="m-card__meta-item">
                                <i class="far fa-user" aria-hidden="true"></i>
                                {{ $featuredItem->author }}
                            </span>
                        @endif
                    </div>
                    <h2 class="news-featured__title m-0 font-heading text-[clamp(1.5rem,2.5vw,1.875rem)] max-768:text-[1.1rem]/[1.3] max-480:text-[1rem]/[1.28] leading-[1.3] text-text [display:-webkit-box] [-webkit-line-clamp:3] max-768:[-webkit-line-clamp:2] [-webkit-box-orient:vertical] overflow-hidden">{{ $featuredItem->title }}</h2>
                    <p class="m-card__desc news-featured__excerpt text-[1rem]/[1.625rem] max-768:text-[0.8rem]/[1.45] max-480:text-[0.75rem]/[1.4] [-webkit-line-clamp:4] max-768:[-webkit-line-clamp:2]">{{ Str::limit($featuredItem->excerpt ?? '', 240) }}</p>
                    <div class="m-card__footer">
                        <a href="{{ route('news.show', $featuredItem->slug) }}" class="m-card__link m-card__link--stretched">
                            Baca selengkapnya <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        {{-- Grid Berita 3 Kolom (2 Kolom Ringkas di Mobile) --}}
        @if($gridItems->isNotEmpty())
            <div data-filter-results class="news-grid grid grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[12px] max-480:gap-[10px]">
                @foreach($gridItems as $item)
                    @php($heroImage = $item->images->where('position', 1)->first())
                    <article class="m-card min-w-0">
                        <div class="m-card__media">
                            <picture>
                                @include('partials.webp-source', ['path' => $heroImage?->image])
                                <img
                                    src="{{ $heroImage ? asset('storage/' . $heroImage->image) : asset('images/layouts/no-image.png') }}"
                                    alt="{{ $item->title }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </picture>
                        </div>
                        <div class="m-card__body">
                            <div class="m-card__meta">
                                @if($item->tags->count() > 0)
                                    <span class="m-badge m-badge--primary-soft max-w-full truncate">{{ $item->tags->first()->name }}</span>
                                @endif
                                <span class="m-card__meta-item">
                                    <i class="far fa-calendar-alt shrink-0" aria-hidden="true"></i>
                                    <span>{{ $item->created_at->translatedFormat('d M Y') }}</span>
                                </span>
                            </div>
                            <h2 class="m-card__title">{{ $item->title }}</h2>
                            <p class="m-card__desc">{{ $item->excerpt }}</p>
                            <div class="m-card__footer">
                                <a href="{{ route('news.show', $item->slug) }}" class="m-card__link m-card__link--stretched">
                                    Baca selengkapnya <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    @endif

    {{ $news->appends(request()->query())->links('partials.user.pagination') }}
</div>
