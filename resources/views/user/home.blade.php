@extends('layouts.user')
@section('title', 'Museum Perkebunan Indonesia — Beranda')
@php
    $heroSlides = [
        [
            'image' => asset('images/profile/bangunan.jpg'),
            'webp' => asset('images/profile/bangunan.webp'),
            'mobile' => asset('images/profile/bangunan-mobile.webp'),
            'alt' => 'Gedung utama Museum Perkebunan Indonesia di Medan',
        ],
    ];
@endphp
@push('styles')
<link rel="preload" as="image" type="image/webp" href="{{ $heroSlides[0]['mobile'] }}" media="(max-width: 768px)" fetchpriority="high">
<link rel="preload" as="image" type="image/webp" href="{{ $heroSlides[0]['webp'] }}" media="(width > 768px)" fetchpriority="high">
@endpush

@section('content')
@php
    $visitLocations = $publicLocations;
    $totalBuildings = $visitLocations->count();
    $homeSwipeCls = 'max-768:flex max-768:overflow-x-auto max-768:gap-[12px] max-480:gap-[10px] max-768:pb-[6px] max-768:[scroll-snap-type:x_mandatory] max-768:[-webkit-overflow-scrolling:touch] max-768:[scrollbar-width:none] max-768:[&::-webkit-scrollbar]:hidden';
    $homeSwipeCardCls = 'max-768:flex-[0_0_235px] max-768:w-[235px] max-480:flex-[0_0_210px] max-480:w-[210px] max-768:[scroll-snap-align:start]';
@endphp

{{-- 1. Hero foto gedung dengan overlay gelap dan teks HTML tetap --}}
<section class="home-hero relative min-h-[520px] max-768:min-h-[300px] max-480:min-h-[260px] flex flex-col justify-center bg-primary-dark overflow-hidden" aria-label="Sorotan Museum Perkebunan Indonesia" data-hero-carousel>
    <div class="home-hero__slides absolute inset-0 z-0">
        @foreach($heroSlides as $idx => $slide)
            <div class="home-hero__slide absolute inset-0 opacity-0 [transition:opacity_0.65s_ease] pointer-events-none [&.is-active]:opacity-100 {{ $idx === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $idx }}" @if($idx !== 0) aria-hidden="true" @endif>
                <picture class="block h-full">
                    <source srcset="{{ $slide['mobile'] }}" media="(max-width: 768px)" type="image/webp">
                    <source srcset="{{ $slide['webp'] }}" type="image/webp">
                    <img class="w-full h-full object-cover object-[65%_center] block" src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" @if($idx === 0) loading="eager" fetchpriority="high" @else loading="lazy" decoding="async" @endif>
                </picture>
            </div>
        @endforeach
    </div>
    <div class="home-hero__overlay absolute inset-0 z-[1] [background:linear-gradient(102deg,rgba(17,45,20,0.88)_0%,rgba(27,94,32,0.66)_56%,rgba(17,45,20,0.36)_100%)]" aria-hidden="true"></div>

    <div class="m-container home-hero__content relative z-[2] py-[64px] max-768:pt-[28px] max-768:pb-[32px] max-480:pt-[22px] max-480:pb-[26px]">
        <div class="home-hero__inner max-w-[660px]">
            <h1 class="home-hero__title text-surface text-[clamp(2.125rem,4.2vw,3rem)] max-768:text-[1.5rem]/[1.22] max-480:text-[1.32rem]/[1.22] leading-[1.18] mt-0 mx-0 mb-[16px] max-768:mb-[10px] max-480:mb-[8px]">Museum Perkebunan Indonesia</h1>
            <p class="home-hero__subtitle text-[rgba(255,255,255,0.92)] text-[1.0625rem] max-768:text-[0.84rem]/[1.5] max-480:text-[0.78rem]/[1.45] leading-[1.68] max-w-[58ch] mt-0 mx-0 mb-[32px] max-768:mb-[18px] max-480:mb-[14px]">
                Menghubungkan Masa Lalu dan Masa Depan — telusuri jejak sejarah perkebunan Nusantara melalui artefak, dokumentasi, dan program edukasi di Kota Medan.
            </p>
            <div class="home-hero__actions flex flex-wrap gap-[12px] max-768:gap-[8px]">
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

    @if(count($heroSlides) > 1)
    <div class="m-container home-hero__controls absolute left-0 right-0 bottom-[20px] max-768:bottom-[12px] z-[3] flex items-center justify-between gap-[16px]" aria-label="Kontrol slide hero">
        <div class="home-hero__dots inline-flex items-center gap-[8px] max-768:gap-[6px]" role="tablist" aria-label="Pilih gambar sorotan">
            @foreach($heroSlides as $idx => $slide)
                <button
                    type="button"
                    class="home-hero__dot w-[10px] h-[10px] max-768:w-[8px] max-768:h-[8px] p-0 rounded-[9999px] border border-[rgba(255,255,255,0.85)] bg-[rgba(255,255,255,0.35)] cursor-pointer [transition:width_0.22s_ease,background-color_0.22s_ease] [&.is-active]:w-[28px] max-768:[&.is-active]:w-[20px] [&.is-active]:bg-surface [&.is-active]:border-surface {{ $idx === 0 ? 'is-active' : '' }}"
                    data-hero-dot="{{ $idx }}"
                    role="tab"
                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                    aria-label="Tampilkan slide {{ $idx + 1 }} dari {{ count($heroSlides) }}"
                ></button>
            @endforeach
        </div>
        <div class="home-hero__arrows inline-flex items-center gap-[8px] max-768:gap-[6px]">
            <button type="button" class="home-hero__arrow inline-flex items-center justify-center w-[40px] h-[40px] max-768:w-[34px] max-768:h-[34px] rounded-[50%] border border-[rgba(255,255,255,0.55)] bg-[rgba(17,45,20,0.5)] text-surface cursor-pointer [transition:background-color_0.22s_ease,border-color_0.22s_ease] hover:bg-primary hover:border-surface" data-hero-prev aria-label="Slide sebelumnya">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="home-hero__arrow inline-flex items-center justify-center w-[40px] h-[40px] max-768:w-[34px] max-768:h-[34px] rounded-[50%] border border-[rgba(255,255,255,0.55)] bg-[rgba(17,45,20,0.5)] text-surface cursor-pointer [transition:background-color_0.22s_ease,border-color_0.22s_ease] hover:bg-primary hover:border-surface" data-hero-next aria-label="Slide berikutnya">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    @endif
</section>

@include('partials.user.carousel')

{{-- 2. Section Info Kunjungan (2 Gedung Berdampingan) --}}
<section id="info-kunjungan" class="m-section home-visit [.home-banners+&]:pt-0">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Info Kunjungan',
            'description' => 'Periksa alamat dan jam buka Museum Perkebunan Indonesia sebelum berkunjung.',
            'linkUrl' => $visitLocations->isNotEmpty() ? route('profile') . '#lokasi' : null,
            'linkLabel' => 'Lihat peta lengkap',
        ])

        <div class="home-visit__grid grid grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[10px] max-480:gap-[8px]">
            @forelse($visitLocations as $loc)
                <article class="m-card visit-card min-w-0">
                    @php
                        $buildingPhoto = \App\Models\ProfileLocation::resolveBuildingPhoto($loc->building_photo ?? null, $loc->name ?? null);
                    @endphp
                    @if($buildingPhoto)
                        <div class="m-card__media max-768:h-[115px] max-480:h-[96px]">
                            <picture>
                                <source srcset="{{ str_replace(' ', '%20', asset(\App\Services\ImageOptimizer::webpPath($buildingPhoto))) }}" type="image/webp">
                                <img src="{{ asset($buildingPhoto) }}" alt="Foto {{ $loc->name }}" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    @endif
                    <div class="m-card__body">
                        <h3 class="visit-card__title m-0 font-heading text-[1.375rem]/[1.35] max-768:text-[0.98rem]/[1.28] max-480:text-[0.88rem]/[1.25] text-primary-dark">{{ $loc->name }}</h3>
                        <ul class="visit-card__meta list-none mt-[4px] max-768:mt-[2px] mx-0 mb-0 p-0 flex flex-col gap-[10px] max-768:gap-[6px] max-480:gap-[4px]">
                            <li class="flex items-start gap-[10px] max-768:gap-[5px] text-[0.875rem]/[1.55] max-768:text-[0.75rem]/[1.4] max-480:text-[0.71rem]/[1.35] text-text">
                                <i class="fas fa-map-marker-alt mt-[4px] max-768:mt-[2px] w-[16px] max-768:w-[12px] max-768:text-[0.72rem] text-center text-primary shrink-0" aria-hidden="true"></i>
                                <span>{{ $loc->address }}</span>
                            </li>
                            <li class="flex items-start gap-[10px] max-768:gap-[5px] text-[0.875rem]/[1.55] max-768:text-[0.75rem]/[1.4] max-480:text-[0.71rem]/[1.35] text-text">
                                <i class="far fa-clock mt-[4px] max-768:mt-[2px] w-[16px] max-768:w-[12px] max-768:text-[0.72rem] text-center text-primary shrink-0" aria-hidden="true"></i>
                                <span>{{ $loc->operating_hours }}</span>
                            </li>
                        </ul>
                        <div class="m-card__footer">
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($loc->address) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="m-btn m-btn--outline m-btn--sm m-card__actions-interactive max-640:w-full max-480:px-[8px] max-480:text-[0.72rem]"
                            >
                                <i class="fas fa-directions" aria-hidden="true"></i>
                                <span>Petunjuk Arah</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-empty-state">
                    <p class="m-empty-state__desc">Informasi lokasi dan jam buka museum belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 3. Section Kegiatan Mendatang (3 Kartu, Geser Horizontal di Mobile) --}}
<section class="m-section m-section--surface">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Kegiatan Mendatang',
            'description' => 'Pameran tetap, lokakarya, dan agenda edukasi di Museum Perkebunan Indonesia.',
            'linkUrl' => route('activities.index'),
            'linkLabel' => 'Lihat semua',
        ])

        <div class="home-grid home-grid--3 grid gap-[24px] grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] {{ $homeSwipeCls }}">
            @forelse($homeActivities as $act)
                @php
                    $isSpecial = $act->type === 'special';
                    $dateText = $act->dateLabel();
                @endphp
                <article class="m-card {{ $homeSwipeCardCls }}">
                    <div class="m-card__media max-768:h-[130px] max-480:h-[120px]">
                        <picture>
                            @include('partials.webp-source', ['path' => $act->image])
                            <img
                                src="{{ $act->image ? asset('storage/' . $act->image) : asset('images/layouts/no-image.png') }}"
                                alt="{{ $act->name }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </picture>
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
                <div class="m-empty-state w-full">
                    <p class="m-empty-state__desc">Belum ada kegiatan yang dijadwalkan saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 4. Section Koleksi Unggulan (4 Kartu, Geser Horizontal di Mobile) --}}
<section class="m-section">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Koleksi Unggulan',
            'description' => 'Artefak pilihan yang merekam perjalanan panjang industri dan budaya perkebunan Indonesia.',
            'linkUrl' => route('collections.index'),
            'linkLabel' => 'Lihat semua',
        ])

        <div class="home-grid home-grid--4 grid gap-[24px] grid-cols-[repeat(4,minmax(0,1fr))] max-1100:grid-cols-[repeat(2,minmax(0,1fr))] {{ $homeSwipeCls }}">
            @forelse($homeCollections as $col)
                <article class="m-card {{ $homeSwipeCardCls }}">
                    <div class="m-card__media max-768:h-[130px] max-480:h-[120px]">
                        <picture>
                            @include('partials.webp-source', ['path' => $col->image])
                            <img
                                src="{{ $col->image ? asset('storage/' . $col->image) : asset('images/layouts/no-image.png') }}"
                                alt="{{ $col->name }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </picture>
                        @if($col->category)
                            <div class="m-card__badges-top">
                                <span class="m-badge m-badge--surface max-w-full truncate">{{ $col->category->name }}</span>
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
                <div class="m-empty-state w-full">
                    <p class="m-empty-state__desc">Belum ada koleksi yang ditampilkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 5. Section Berita Terbaru (3 Kartu, Geser Horizontal di Mobile) --}}
<section class="m-section m-section--surface">
    <div class="m-container">
        @include('partials.user.section-heading', [
            'title' => 'Berita Terbaru',
            'description' => 'Kabar kegiatan, pelestarian koleksi, dan artikel sejarah perkebunan dari tim Musperin.',
            'linkUrl' => route('news.index'),
            'linkLabel' => 'Lihat semua',
        ])

        <div class="home-grid home-grid--3 grid gap-[24px] grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] {{ $homeSwipeCls }}">
            @forelse($homeNews as $article)
                @php($heroImg = $article->images->first())
                <article class="m-card {{ $homeSwipeCardCls }}">
                    <div class="m-card__media max-768:h-[130px] max-480:h-[120px]">
                        <picture>
                            @include('partials.webp-source', ['path' => $heroImg?->image])
                            <img
                                src="{{ $heroImg ? asset('storage/' . $heroImg->image) : asset('images/layouts/no-image.png') }}"
                                alt="{{ $article->title }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </picture>
                    </div>
                    <div class="m-card__body">
                        <div class="m-card__meta">
                            @if($article->tags->count() > 0)
                                <span class="m-badge m-badge--primary-soft max-w-full truncate">{{ $article->tags->first()->name }}</span>
                            @endif
                            <span class="m-card__meta-item">
                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                {{ $article->created_at->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <h3 class="m-card__title">{{ $article->title }}</h3>
                        <p class="m-card__desc">{{ $article->excerpt }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('news.show', $article->slug) }}" class="m-card__link m-card__link--stretched">
                                Baca selengkapnya <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-empty-state w-full">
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

        <div class="home-about__grid grid grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] max-992:grid-cols-1 gap-[40px] max-768:gap-[20px] max-480:gap-[16px] [align-items:start]">
            <div class="home-about__text m-prose max-768:[&_p]:text-[0.82rem]/[1.55] max-768:[&_p]:mb-[10px] max-480:[&_p]:text-[0.78rem]/[1.5] max-768:[&_p:last-of-type]:mb-0">
                <p>
                    Museum Perkebunan Indonesia (Musperin) digagas oleh tokoh perkebunan nasional Soedjai Kartasasmita melalui Yayasan Museum Perkebunan Indonesia. Perencanaannya dimulai pada 10 Desember 2010 bertepatan dengan Hari Perkebunan Indonesia, lalu diresmikan pada 10 Desember 2016 oleh Gubernur Sumatera Utara, Tengku Erry Nuradi.
                </p>
                <p>
                    Musperin menempati dua bangunan bersejarah di Kota Medan: Musperin 1 di Kompleks Pusat Penelitian Kelapa Sawit (PPKS) Jalan Brigjen Katamso dan Musperin 2 di Gedung BKSPPS Jalan Pemuda.
                </p>
                <p>
                    Mengusung slogan "Menghubungkan Masa Lalu dan Masa Depan", museum ini hadir sebagai ruang edukasi, riset, dan rekreasi bagi masyarakat untuk mengenal warisan perkebunan Indonesia secara utuh.
                </p>

                <div class="home-stats grid grid-cols-[repeat(3,minmax(0,1fr))] gap-[16px] max-768:gap-[10px] max-480:gap-[8px] mt-[32px] max-768:mt-[18px] max-480:mt-[14px] p-[24px] max-768:p-[12px] max-480:p-[10px] bg-surface border border-border rounded-[16px] [box-shadow:var(--shadow-card)]" aria-label="Ringkasan angka Museum Perkebunan Indonesia">
                    <div class="home-stats__item flex flex-col gap-[4px] max-768:gap-[2px] pr-[16px] max-768:pr-[10px] max-480:pr-[6px] min-w-0 border-r border-r-border last:pr-0 last:[border-right:none]">
                        <span class="home-stats__value font-heading text-[1.875rem]/[1.2] max-768:text-[1.25rem]/[1.2] max-480:text-[1.1rem]/[1.2] font-bold text-primary-dark">2016</span>
                        <span class="home-stats__label text-[0.75rem] max-768:text-[0.7rem]/[1.25] font-medium text-text-muted">Tahun Berdiri</span>
                    </div>
                    <div class="home-stats__item flex flex-col gap-[4px] max-768:gap-[2px] pr-[16px] max-768:pr-[10px] max-480:pr-[6px] min-w-0 border-r border-r-border last:pr-0 last:[border-right:none]">
                        <span class="home-stats__value font-heading text-[1.875rem]/[1.2] max-768:text-[1.25rem]/[1.2] max-480:text-[1.1rem]/[1.2] font-bold text-primary-dark">{{ $totalBuildings }}</span>
                        <span class="home-stats__label text-[0.75rem] max-768:text-[0.7rem]/[1.25] font-medium text-text-muted">Gedung Museum</span>
                    </div>
                    <div class="home-stats__item flex flex-col gap-[4px] max-768:gap-[2px] pr-[16px] max-768:pr-[10px] max-480:pr-[6px] min-w-0 border-r border-r-border last:pr-0 last:[border-right:none]">
                        <span class="home-stats__value font-heading text-[1.875rem]/[1.2] max-768:text-[1.25rem]/[1.2] max-480:text-[1.1rem]/[1.2] font-bold text-primary-dark">{{ number_format($totalCollections) }}</span>
                        <span class="home-stats__label text-[0.75rem] max-768:text-[0.7rem]/[1.25] font-medium text-text-muted">Koleksi Terdata</span>
                    </div>
                </div>

                <div class="home-about__cta mt-[32px] max-768:mt-[16px]">
                    <a href="{{ route('profile') }}" class="m-btn m-btn--primary">
                        <span>Selengkapnya</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <figure class="home-about__media m-0 bg-surface border border-border rounded-[16px] overflow-hidden [box-shadow:var(--shadow-card)]">
                <img
                    class="w-full aspect-[4/3] max-768:aspect-auto max-768:h-[190px] max-480:h-[165px] object-cover block"
                    src="{{ asset('images/profile/peresmian.jpg') }}"
                    alt="Suasana ruang pamer dan peresmian Museum Perkebunan Indonesia"
                    loading="lazy"
                    decoding="async"
                >
                <figcaption class="px-[16px] py-[12px] max-768:px-[12px] max-768:py-[8px] text-[0.875rem] max-768:text-[0.74rem] text-text-muted border-t border-t-border">Dokumentasi Museum Perkebunan Indonesia di Kota Medan.</figcaption>
            </figure>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-home.js')
@endpush
