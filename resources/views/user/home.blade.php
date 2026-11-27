@extends('layouts.user')
@section('title', 'Museum Perkebunan Indonesia — Beranda')
@push('styles')
@vite('resources/css/musperin-user-home.css')
@endpush

@section('content')
@php
    $heroSlides = [
        [
            'image' => asset('images/profile/bangunan.jpg'),
            'alt' => 'Gedung utama Museum Perkebunan Indonesia 1 di Medan',
        ],
        [
            'image' => asset('images/profile/musperin 2.jpg'),
            'alt' => 'Gedung Museum Perkebunan Indonesia 2 di Jalan Pemuda Medan',
        ],
        [
            'image' => asset('images/profile/peresmian.jpg'),
            'alt' => 'Suasana peresmian dan ruang pamer Museum Perkebunan Indonesia',
        ],
    ];

    $visitLocations = (isset($publicLocations) && $publicLocations->count() > 0)
        ? $publicLocations->values()
        : collect([
            (object) [
                'name' => 'Musperin 1',
                'address' => 'Jl. Brigjen Katamso No. 53, Kp. Baru, Kec. Medan Maimun, Kota Medan, Sumatera Utara 20151',
                'operating_hours' => 'Selasa-Minggu, 08:00-16:00 WIB',
                'phone' => '(061) 4531234',
            ],
            (object) [
                'name' => 'Musperin 2',
                'address' => 'Gedung BKSPPS Lt. 3, Jl. Pemuda No. 12, Alur, Kec. Medan Maimun, Kota Medan, Sumatera Utara 20221',
                'operating_hours' => 'Rabu-Minggu, 09:00-17:00 WIB',
                'phone' => '(061) 4567890',
            ],
        ]);

    $buildingPhotos = [
        asset('images/profile/bangunan.jpg'),
        asset('images/profile/musperin 2.jpg'),
    ];

    $today = now()->startOfDay();
    $homeActivities = \App\Models\Activity::query()
        ->where('status', 'active')
        ->latest()
        ->get()
        ->sortBy(function ($act) use ($today) {
            if ($act->type === 'permanent' || !$act->start_date) {
                return 0; // Berlangsung
            }
            $start = $act->start_date->copy()->startOfDay();
            $end = ($act->end_date ?? $act->start_date)->copy()->endOfDay();
            if ($today->between($start, $end)) {
                return 0;
            }
            return $start->gt($today) ? 1 : 2;
        })
        ->take(3)
        ->values();

    $homeCollections = \App\Models\Collection::with('category')
        ->orderByDesc('view_count')
        ->orderByDesc('created_at')
        ->limit(4)
        ->get();

    $homeNews = \App\Models\News::with([
            'tags',
            'images' => fn ($q) => $q->where('position', 1),
        ])
        ->latest()
        ->limit(3)
        ->get();

    $totalCollections = \App\Models\Collection::count();
    $totalBuildings = $visitLocations->count();
@endphp

{{-- 1. Hero dengan foto gedung asli + overlay gelap + teks HTML + slider aksesibel --}}
<section class="home-hero" aria-label="Sorotan Museum Perkebunan Indonesia" data-hero-carousel>
    <div class="home-hero__slides">
        @foreach($heroSlides as $idx => $slide)
            <div class="home-hero__slide {{ $idx === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $idx }}" @if($idx !== 0) aria-hidden="true" @endif>
                <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" @if($idx === 0) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
            </div>
        @endforeach
    </div>
    <div class="home-hero__overlay" aria-hidden="true"></div>

    <div class="m-container home-hero__content">
        <div class="home-hero__inner">
            <h1 class="home-hero__title">Museum Perkebunan Indonesia</h1>
            <p class="home-hero__subtitle">
                Menghubungkan Masa Lalu dan Masa Depan — telusuri jejak sejarah perkebunan Nusantara melalui artefak, dokumentasi, dan program edukasi di Kota Medan.
            </p>
            <div class="home-hero__actions">
                <a href="{{ route('collections.index') }}" class="m-btn m-btn--primary">
                    <i class="fas fa-th-large" aria-hidden="true"></i>
                    <span>Lihat Koleksi</span>
                </a>
                <a href="#info-kunjungan" class="m-btn m-btn--light-outline">
                    <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                    <span>Rencanakan Kunjungan</span>
                </a>
            </div>
        </div>
    </div>

    <div class="m-container home-hero__controls" aria-label="Kontrol slide hero">
        <div class="home-hero__dots" role="tablist" aria-label="Pilih gambar sorotan">
            @foreach($heroSlides as $idx => $slide)
                <button
                    type="button"
                    class="home-hero__dot {{ $idx === 0 ? 'is-active' : '' }}"
                    data-hero-dot="{{ $idx }}"
                    role="tab"
                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                    aria-label="Tampilkan slide {{ $idx + 1 }} dari {{ count($heroSlides) }}"
                ></button>
            @endforeach
        </div>
        <div class="home-hero__arrows">
            <button type="button" class="home-hero__arrow" data-hero-prev aria-label="Slide sebelumnya">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="home-hero__arrow" data-hero-next aria-label="Slide berikutnya">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</section>

{{-- 2. Section Info Kunjungan (2 Gedung Berdampingan) --}}
<section id="info-kunjungan" class="m-section home-visit">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Info Kunjungan',
            'description' => 'Museum Perkebunan Indonesia hadir di dua gedung bersejarah di Kota Medan. Periksa alamat dan jam buka sebelum berkunjung.',
            'linkUrl' => route('profile') . '#lokasi',
            'linkLabel' => 'Lihat peta lengkap',
        ])

        <div class="home-visit__grid">
            @foreach($visitLocations->take(2) as $idx => $loc)
                <article class="m-card visit-card">
                    <div class="m-card__media">
                        <img
                            src="{{ $buildingPhotos[$idx] ?? $buildingPhotos[0] }}"
                            alt="Foto {{ $loc->name }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div class="m-card__body">
                        <h3 class="visit-card__title">{{ $loc->name }}</h3>
                        <ul class="visit-card__meta">
                            <li>
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <span>{{ $loc->address }}</span>
                            </li>
                            <li>
                                <i class="far fa-clock" aria-hidden="true"></i>
                                <span>{{ $loc->operating_hours }}</span>
                            </li>
                        </ul>
                        <div class="m-card__footer">
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($loc->address) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="m-btn m-btn--outline m-btn--sm m-card__actions-interactive"
                            >
                                <i class="fas fa-directions" aria-hidden="true"></i>
                                <span>Petunjuk Arah</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Section Kegiatan Mendatang (3 Kartu) --}}
<section class="m-section m-section--surface">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Kegiatan Mendatang',
            'description' => 'Pameran tetap, lokakarya, dan agenda edukasi di Museum Perkebunan Indonesia.',
            'linkUrl' => route('activities.index'),
            'linkLabel' => 'Lihat semua',
        ])

        <div class="home-grid home-grid--3">
            @forelse($homeActivities as $act)
                @php
                    $isSpecial = $act->type === 'special';
                    $dateText = $isSpecial && $act->start_date
                        ? ($act->end_date && !$act->start_date->isSameDay($act->end_date)
                            ? $act->start_date->translatedFormat('d') . '–' . $act->end_date->translatedFormat('d M Y')
                            : $act->start_date->translatedFormat('d M Y'))
                        : 'Setiap Hari';
                @endphp
                <article class="m-card">
                    <div class="m-card__media">
                        <img
                            src="{{ $act->image ? asset('storage/' . $act->image) : asset('images/layouts/no-image.png') }}"
                            alt="{{ $act->name }}"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="m-card__badges-top">
                            <span class="m-badge {{ $isSpecial ? 'm-badge--accent-soft' : 'm-badge--primary-soft' }}">
                                {{ $isSpecial ? 'Acara Khusus' : 'Pameran Tetap' }}
                            </span>
                        </div>
                    </div>
                    <div class="m-card__body">
                        <div class="m-card__meta">
                            <span class="m-card__meta-item"><i class="far fa-calendar-alt" aria-hidden="true"></i> {{ $dateText }}</span>
                            @if($act->time)
                                <span class="m-card__meta-item"><i class="far fa-clock" aria-hidden="true"></i> {{ $act->time }}</span>
                            @endif
                        </div>
                        <h3 class="m-card__title">{{ $act->name }}</h3>
                        <p class="m-card__desc">{{ strip_tags($act->description) }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('activities.index', ['type' => $act->type]) }}" class="m-card__link m-card__link--stretched">
                                Lihat kegiatan <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-empty-state">
                    <p class="m-empty-state__desc">Belum ada kegiatan yang dijadwalkan saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 4. Section Koleksi Unggulan (4 Kartu) --}}
<section class="m-section">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Koleksi Unggulan',
            'description' => 'Artefak pilihan yang merekam perjalanan panjang industri dan budaya perkebunan Indonesia.',
            'linkUrl' => route('collections.index'),
            'linkLabel' => 'Lihat semua',
        ])

        <div class="home-grid home-grid--4">
            @forelse($homeCollections as $col)
                <article class="m-card">
                    <div class="m-card__media">
                        <img
                            src="{{ $col->image ? asset('storage/' . $col->image) : asset('images/layouts/no-image.png') }}"
                            alt="{{ $col->name }}"
                            loading="lazy"
                            decoding="async"
                        >
                        @if($col->category)
                            <div class="m-card__badges-top">
                                <span class="m-badge m-badge--surface">{{ $col->category->name }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="m-card__body">
                        <h3 class="m-card__title">{{ $col->name }}</h3>
                        <p class="m-card__desc">{{ strip_tags($col->description) }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('collections.show', $col->id) }}" class="m-card__link m-card__link--stretched">
                                Lihat detail <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-empty-state">
                    <p class="m-empty-state__desc">Belum ada koleksi yang ditampilkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 5. Section Berita Terbaru (3 Kartu) --}}
<section class="m-section m-section--surface">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Berita Terbaru',
            'description' => 'Kabar kegiatan, pelestarian koleksi, dan artikel sejarah perkebunan dari tim Musperin.',
            'linkUrl' => route('news.index'),
            'linkLabel' => 'Lihat semua',
        ])

        <div class="home-grid home-grid--3">
            @forelse($homeNews as $article)
                @php($heroImg = $article->images->first())
                <article class="m-card">
                    <div class="m-card__media">
                        <img
                            src="{{ $heroImg ? asset('storage/' . $heroImg->image) : asset('images/layouts/no-image.png') }}"
                            alt="{{ $article->title }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div class="m-card__body">
                        <div class="m-card__meta">
                            @if($article->tags->count() > 0)
                                <span class="m-badge m-badge--primary-soft">{{ $article->tags->first()->name }}</span>
                            @endif
                            <span class="m-card__meta-item">
                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                {{ $article->created_at->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <h3 class="m-card__title">{{ $article->title }}</h3>
                        <p class="m-card__desc">{{ strip_tags($article->content) }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('news.show', $article->slug) }}" class="m-card__link m-card__link--stretched">
                                Baca selengkapnya <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-empty-state">
                    <p class="m-empty-state__desc">Belum ada berita terbaru yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 6. Section Tentang Kami (2 Kolom + Strip Angka + Tombol Selengkapnya) --}}
<section class="m-section home-about">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Tentang Kami',
            'description' => 'Museum perkebunan pertama di Sumatera Utara dan Indonesia yang melestarikan sejarah komoditas unggulan Nusantara.',
        ])

        <div class="home-about__grid">
            <div class="home-about__text m-prose">
                <p>
                    Museum Perkebunan Indonesia (Musperin) digagas oleh tokoh perkebunan nasional Soedjai Kartasasmita melalui Yayasan Museum Perkebunan Indonesia. Perencanaannya dimulai pada 10 Desember 2010 bertepatan dengan Hari Perkebunan Indonesia, lalu diresmikan pada 10 Desember 2016 oleh Gubernur Sumatera Utara, Tengku Erry Nuradi.
                </p>
                <p>
                    Musperin menempati dua bangunan bersejarah di Kota Medan: Musperin 1 di Kompleks Pusat Penelitian Kelapa Sawit (PPKS) Jalan Brigjen Katamso dan Musperin 2 di Gedung BKSPPS Jalan Pemuda.
                </p>
                <p>
                    Mengusung slogan "Menghubungkan Masa Lalu dan Masa Depan", museum ini hadir sebagai ruang edukasi, riset, dan rekreasi bagi masyarakat untuk mengenal warisan perkebunan Indonesia secara utuh.
                </p>

                <div class="home-stats" aria-label="Ringkasan angka Museum Perkebunan Indonesia">
                    <div class="home-stats__item">
                        <span class="home-stats__value">2016</span>
                        <span class="home-stats__label">Tahun Berdiri</span>
                    </div>
                    <div class="home-stats__item">
                        <span class="home-stats__value">{{ $totalBuildings }}</span>
                        <span class="home-stats__label">Gedung Museum</span>
                    </div>
                    <div class="home-stats__item">
                        <span class="home-stats__value">{{ number_format($totalCollections) }}</span>
                        <span class="home-stats__label">Koleksi Terdata</span>
                    </div>
                </div>

                <div class="home-about__cta">
                    <a href="{{ route('profile') }}" class="m-btn m-btn--primary">
                        <span>Selengkapnya</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <figure class="home-about__media">
                <img
                    src="{{ asset('images/profile/peresmian.jpg') }}"
                    alt="Suasana ruang pamer dan peresmian Museum Perkebunan Indonesia"
                    loading="lazy"
                    decoding="async"
                >
                <figcaption>Dokumentasi Museum Perkebunan Indonesia di Kota Medan.</figcaption>
            </figure>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-home.js')
@endpush
