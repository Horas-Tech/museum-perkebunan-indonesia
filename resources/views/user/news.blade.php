@extends('layouts.user')
@section('title', 'Berita - Museum Perkebunan Indonesia')

@section('content')
@php
    $activeTag = (string) request('tag', '');
    $activeSearch = (string) request('search', '');
    $hasFilters = $activeTag !== '' || $activeSearch !== '';
    $newsTags = \App\Models\Tag::query()
        ->whereHas('news')
        ->orderBy('name')
        ->get(['id', 'name', 'slug']);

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

@include('partials.user.page-header', [
    'title' => 'Berita & Artikel',
    'current' => 'Berita',
    'description' => 'Ikuti kabar terbaru, pelestarian koleksi, dan artikel sejarah perkebunan dari Museum Perkebunan Indonesia.',
])

<section class="m-section m-section--tight-top">
    <div class="m-container">
        {{-- Toolbar: Pencarian + Filter Kategori/Tag --}}
        <div class="m-toolbar news-toolbar flex-col items-stretch gap-[14px]">
            <form method="GET" action="{{ route('news.index') }}" class="news-search-form flex flex-wrap items-center gap-[10px] m-0" role="search" aria-label="Cari berita">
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
                    <a href="{{ route('news.index') }}" class="m-btn m-btn--outline m-btn--sm">
                        <i class="fas fa-undo" aria-hidden="true"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            @if($newsTags->isNotEmpty())
                <nav class="m-chip-bar news-filter-chips pt-[12px] border-t border-t-border" aria-label="Filter kategori berita">
                    <a href="{{ $buildTagUrl(null) }}" class="m-filter-chip {{ $activeTag === '' ? 'active' : '' }}" @if($activeTag === '') aria-current="page" @endif>
                        Semua
                    </a>
                    @foreach($newsTags as $tag)
                        <a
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
            <div class="m-empty-state">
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
                    <a href="{{ route('news.index') }}" class="m-btn m-btn--primary m-btn--sm">Tampilkan semua berita</a>
                @endif
            </div>
        @else
            {{-- Berita Utama (Horizontal, Lebar Penuh) --}}
            @if($featuredItem)
                @php($featuredImg = $featuredItem->images->where('position', 1)->first())
                <article class="m-card news-featured grid grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] max-992:grid-cols-1 mb-[32px]">
                    <div class="m-card__media news-featured__media h-full min-h-[320px] max-992:min-h-[auto]">
                        <img
                            src="{{ $featuredImg ? asset('storage/' . $featuredImg->image) : asset('images/layouts/no-image.png') }}"
                            alt="{{ $featuredItem->title }}"
                            fetchpriority="high"
                        >
                        <div class="m-card__badges-top">
                            <span class="m-badge m-badge--accent">Berita Utama</span>
                        </div>
                    </div>
                    <div class="m-card__body news-featured__body p-[32px] max-992:p-[20px] gap-[14px]">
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
                        <h2 class="news-featured__title m-0 font-heading text-[clamp(1.5rem,2.5vw,1.875rem)] leading-[1.3] text-text [display:-webkit-box] [-webkit-line-clamp:3] [-webkit-box-orient:vertical] overflow-hidden">{{ $featuredItem->title }}</h2>
                        <p class="m-card__desc news-featured__excerpt text-[1rem]/[1.625rem] [-webkit-line-clamp:4]">{{ Str::limit(strip_tags($featuredItem->content), 240) }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('news.show', $featuredItem->slug) }}" class="m-card__link m-card__link--stretched">
                                Baca selengkapnya <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            {{-- Grid Berita 3 Kolom --}}
            @if($gridItems->isNotEmpty())
                <div class="news-grid grid grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-640:grid-cols-1 gap-[24px]">
                    @foreach($gridItems as $item)
                        @php($heroImage = $item->images->where('position', 1)->first())
                        <article class="m-card">
                            <div class="m-card__media">
                                <img
                                    src="{{ $heroImage ? asset('storage/' . $heroImage->image) : asset('images/layouts/no-image.png') }}"
                                    alt="{{ $item->title }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                            <div class="m-card__body">
                                <div class="m-card__meta">
                                    @if($item->tags->count() > 0)
                                        <span class="m-badge m-badge--primary-soft">{{ $item->tags->first()->name }}</span>
                                    @endif
                                    <span class="m-card__meta-item">
                                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                        {{ $item->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <h2 class="m-card__title">{{ $item->title }}</h2>
                                <p class="m-card__desc">{{ strip_tags($item->content) }}</p>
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
</section>
@endsection
