@php
    $activeSort = $sort ?? request('sort', 'newest');
    $hasFilters = request()->filled('search') || request()->filled('category') || $activeSort !== 'newest';
@endphp

<div class="m-container" data-filter-list data-filter-default="sort=newest">
    {{-- Toolbar: Pencarian + Filter Kategori + Urutan dalam satu baris --}}
    <form method="GET" action="{{ route('collections.index') }}" class="m-toolbar collection-toolbar" role="search" aria-label="Cari dan saring koleksi">
        <div class="m-search-field">
            <i class="fas fa-search m-search-field__icon" aria-hidden="true"></i>
            <label for="collectionSearchInput" class="sr-only">Cari koleksi</label>
            <input
                id="collectionSearchInput"
                type="search"
                name="search"
                class="m-input"
                value="{{ request('search') }}"
                placeholder="Cari nama koleksi..."
            >
        </div>

        @if(isset($categories) && $categories->count() > 0)
            <label for="collectionCategorySelect" class="sr-only">Filter kategori koleksi</label>
            <select id="collectionCategorySelect" name="category" class="m-select collection-filter-select max-640:flex-[1_1_calc(50%-6px)] max-640:w-auto" data-filter-submit aria-label="Filter Kategori">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        @endif

        <label for="collectionSortSelect" class="sr-only">Urutkan koleksi</label>
        <select id="collectionSortSelect" name="sort" class="m-select collection-filter-select max-640:flex-[1_1_calc(50%-6px)] max-640:w-auto" data-filter-submit aria-label="Urutkan Koleksi">
            <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option value="popular" {{ $activeSort === 'popular' ? 'selected' : '' }}>Terpopuler</option>
        </select>

        <button type="submit" class="m-btn m-btn--primary m-btn--sm collection-toolbar__submit max-575:flex-auto">
            <i class="fas fa-search" aria-hidden="true"></i>
            <span>Cari</span>
        </button>

        @if($hasFilters)
            <a data-filter-link href="{{ route('collections.index') }}" class="m-btn m-btn--outline m-btn--sm">
                <i class="fas fa-undo" aria-hidden="true"></i>
                <span>Reset</span>
            </a>
        @endif
    </form>

    {{-- Grid Koleksi (4 / 3 / 2 kolom ringkas sampai mobile) --}}
    <div data-filter-results class="collection-grid grid grid-cols-[repeat(4,minmax(0,1fr))] max-1199:grid-cols-[repeat(3,minmax(0,1fr))] max-991:grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[12px] max-480:gap-[10px]">
        @forelse($collections as $collection)
            @php
                $isNewBadge = $loop->first
                    && (int) request('page', 1) === 1
                    && !request('search')
                    && !request('category')
                    && $activeSort === 'newest';
            @endphp
            <article class="m-card collection-card min-w-0">
                <div class="m-card__media">
                    <picture>
                        @include('partials.webp-source', ['path' => $collection->image])
                        <img
                            src="{{ $collection->image ? asset('storage/' . $collection->image) : asset('images/layouts/no-image.png') }}"
                            alt="{{ $collection->name }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </picture>
                    <div class="m-card__badges-top max-480:flex-wrap">
                        @if($collection->category)
                            <span class="m-badge m-badge--surface max-w-full truncate">{{ $collection->category->name }}</span>
                        @else
                            <span></span>
                        @endif
                        @if($isNewBadge)
                            <span class="m-badge m-badge--accent">Baru</span>
                        @endif
                    </div>
                </div>

                <div class="m-card__body">
                    <div class="m-card__meta">
                        <span class="m-card__meta-item collection-card__date whitespace-nowrap max-480:whitespace-normal">
                            <i class="far fa-calendar-alt shrink-0" aria-hidden="true"></i>
                            <span>Ditambahkan {{ $collection->created_at->translatedFormat('d M Y') }}</span>
                        </span>
                    </div>
                    <h2 class="m-card__title">{{ $collection->name }}</h2>
                    <p class="m-card__desc">{{ strip_tags($collection->description) }}</p>
                    <div class="m-card__footer">
                        <a href="{{ route('collections.show', $collection->id) }}" class="m-card__link m-card__link--stretched">
                            Lihat detail <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="m-empty-state">
                <div class="m-empty-state__icon" aria-hidden="true">
                    <i class="fas fa-box-open"></i>
                </div>
                <h2 class="m-empty-state__title">Koleksi tidak ditemukan</h2>
                <p class="m-empty-state__desc">
                    @if($hasFilters)
                        Tidak ada koleksi yang sesuai dengan kata kunci atau kategori yang dipilih. Coba ubah pencarian atau tampilkan semua koleksi.
                    @else
                        Belum ada data koleksi museum yang dipublikasikan saat ini.
                    @endif
                </p>
                @if($hasFilters)
                    <a data-filter-link href="{{ route('collections.index') }}" class="m-btn m-btn--primary m-btn--sm">
                        Tampilkan semua koleksi
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    {{ $collections->appends(request()->query())->links('partials.user.pagination') }}
</div>
