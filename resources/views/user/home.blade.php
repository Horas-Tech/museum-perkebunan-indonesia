@extends('layouts.user')
@section('title', 'Museum Perkebunan Indonesia — Beranda')
@php
    $heroSlides = [
        [
            'image' => asset('images/profile/bangunan.jpg'),
            'alt' => 'Gedung utama Museum Perkebunan Indonesia di Medan',
        ],
    ];
@endphp
@push('styles')
<link rel="preload" as="image" href="{{ $heroSlides[0]['image'] }}" fetchpriority="high">
@endpush

@section('content')
@php
    $visitLocations = $publicLocations;
    $totalBuildings = $visitLocations->count();
@endphp

{{-- 1. Hero foto gedung dengan overlay gelap dan teks HTML tetap --}}
<section class="home-hero relative min-h-[520px] max-768:min-h-[440px] flex flex-col justify-center bg-primary-dark overflow-hidden" aria-label="Sorotan Museum Perkebunan Indonesia" data-hero-carousel>
    <div class="home-hero__slides absolute inset-0 z-0">
        @foreach($heroSlides as $idx => $slide)
            <div class="home-hero__slide absolute inset-0 opacity-0 [transition:opacity_0.65s_ease] pointer-events-none [&.is-active]:opacity-100 {{ $idx === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $idx }}" @if($idx !== 0) aria-hidden="true" @endif>
                <img class="w-full h-full object-cover object-[65%_center] block" src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" @if($idx === 0) loading="eager" fetchpriority="high" @else loading="lazy" decoding="async" @endif>
            </div>
        @endforeach
    </div>
    <div class="home-hero__overlay absolute inset-0 z-[1] [background:linear-gradient(102deg,rgba(17,45,20,0.88)_0%,rgba(27,94,32,0.66)_56%,rgba(17,45,20,0.36)_100%)]" aria-hidden="true"></div>

    <div class="m-container home-hero__content relative z-[2] py-[64px] max-768:pt-[48px] max-768:pb-[64px]">
        <div class="home-hero__inner max-w-[660px]">
            <h1 class="home-hero__title text-surface text-[clamp(2.125rem,4.2vw,3rem)] leading-[1.18] mt-0 mx-0 mb-[16px]">Museum Perkebunan Indonesia</h1>
            <p class="home-hero__subtitle text-[rgba(255,255,255,0.92)] text-[1.0625rem] max-768:text-[0.95rem] leading-[1.68] max-w-[58ch] mt-0 mx-0 mb-[32px]">
                Menghubungkan Masa Lalu dan Masa Depan — telusuri jejak sejarah perkebunan Nusantara melalui artefak, dokumentasi, dan program edukasi di Kota Medan.
            </p>
            <div class="home-hero__actions flex flex-wrap gap-[12px] max-480:flex-col max-480:items-stretch">
                <a href="{{ route('collections.index') }}" class="m-btn m-btn--primary max-480:w-full">
                    <i class="fas fa-th-large" aria-hidden="true"></i>
                    <span>Lihat Koleksi</span>
                </a>
                <a href="#info-kunjungan" class="m-btn m-btn--light-outline max-480:w-full">
                    <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                    <span>Rencanakan Kunjungan</span>
                </a>
            </div>
        </div>
    </div>

    @if(count($heroSlides) > 1)
    <div class="m-container home-hero__controls absolute left-0 right-0 bottom-[20px] z-[3] flex items-center justify-between gap-[16px]" aria-label="Kontrol slide hero">
        <div class="home-hero__dots inline-flex items-center gap-[8px]" role="tablist" aria-label="Pilih gambar sorotan">
            @foreach($heroSlides as $idx => $slide)
                <button
                    type="button"
                    class="home-hero__dot w-[10px] h-[10px] p-0 rounded-[9999px] border border-[rgba(255,255,255,0.85)] bg-[rgba(255,255,255,0.35)] cursor-pointer [transition:width_0.22s_ease,background-color_0.22s_ease] [&.is-active]:w-[28px] [&.is-active]:bg-surface [&.is-active]:border-surface {{ $idx === 0 ? 'is-active' : '' }}"
                    data-hero-dot="{{ $idx }}"
                    role="tab"
                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                    aria-label="Tampilkan slide {{ $idx + 1 }} dari {{ count($heroSlides) }}"
                ></button>
            @endforeach
        </div>
        <div class="home-hero__arrows inline-flex items-center gap-[8px]">
            <button type="button" class="home-hero__arrow inline-flex items-center justify-center w-[40px] h-[40px] rounded-[50%] border border-[rgba(255,255,255,0.55)] bg-[rgba(17,45,20,0.5)] text-surface cursor-pointer [transition:background-color_0.22s_ease,border-color_0.22s_ease] hover:bg-primary hover:border-surface" data-hero-prev aria-label="Slide sebelumnya">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="home-hero__arrow inline-flex items-center justify-center w-[40px] h-[40px] rounded-[50%] border border-[rgba(255,255,255,0.55)] bg-[rgba(17,45,20,0.5)] text-surface cursor-pointer [transition:background-color_0.22s_ease,border-color_0.22s_ease] hover:bg-primary hover:border-surface" data-hero-next aria-label="Slide berikutnya">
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

        <div class="home-visit__grid grid grid-cols-[repeat(2,minmax(0,1fr))] max-768:grid-cols-1 gap-[24px]">
            @forelse($visitLocations as $loc)
                <article class="m-card visit-card">
                    @php
                        $buildingPhoto = \App\Models\ProfileLocation::resolveBuildingPhoto($loc->building_photo ?? null, $loc->name ?? null);
                    @endphp
                    @if($buildingPhoto)
                        <div class="m-card__media">
                            <img
                                src="{{ asset($buildingPhoto) }}"
                                alt="Foto {{ $loc->name }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    @endif
                    <div class="m-card__body">
                        <h3 class="visit-card__title m-0 font-heading text-[1.375rem]/[1.35] text-primary-dark">{{ $loc->name }}</h3>
                        <ul class="visit-card__meta list-none mt-[4px] mx-0 mb-0 p-0 flex flex-col gap-[10px]">
                            <li class="flex items-start gap-[10px] text-[0.875rem]/[1.55] text-text">
                                <i class="fas fa-map-marker-alt mt-[4px] w-[16px] text-center text-primary shrink-0" aria-hidden="true"></i>
                                <span>{{ $loc->address }}</span>
                            </li>
                            <li class="flex items-start gap-[10px] text-[0.875rem]/[1.55] text-text">
                                <i class="far fa-clock mt-[4px] w-[16px] text-center text-primary shrink-0" aria-hidden="true"></i>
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
            @empty
                <div class="m-empty-state">
                    <p class="m-empty-state__desc">Informasi lokasi dan jam buka museum belum tersedia.</p>
                </div>
            @endforelse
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

        <div class="home-grid home-grid--3 grid gap-[24px] grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-768:grid-cols-1">
            @forelse($homeActivities as $act)
                @php
                    $isSpecial = $act->type === 'special';
                    $dateText = $act->dateLabel();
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

        <div class="home-grid home-grid--4 grid gap-[24px] grid-cols-[repeat(4,minmax(0,1fr))] max-1100:grid-cols-[repeat(2,minmax(0,1fr))] max-768:grid-cols-1">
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

        <div class="home-grid home-grid--3 grid gap-[24px] grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-768:grid-cols-1">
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

        <div class="home-about__grid grid grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] max-992:grid-cols-1 gap-[40px] [align-items:start]">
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

                <div class="home-stats grid grid-cols-[repeat(3,minmax(0,1fr))] gap-[16px] mt-[32px] p-[24px] max-768:p-[16px] bg-surface border border-border rounded-[16px] [box-shadow:var(--shadow-card)]" aria-label="Ringkasan angka Museum Perkebunan Indonesia">
                    <div class="home-stats__item flex flex-col gap-[4px] pr-[16px] border-r border-r-border last:pr-0 last:[border-right:none]">
                        <span class="home-stats__value font-heading text-[1.875rem]/[1.2] max-768:text-[1.5rem] font-bold text-primary-dark">2016</span>
                        <span class="home-stats__label text-[0.75rem] font-medium text-text-muted">Tahun Berdiri</span>
                    </div>
                    <div class="home-stats__item flex flex-col gap-[4px] pr-[16px] border-r border-r-border last:pr-0 last:[border-right:none]">
                        <span class="home-stats__value font-heading text-[1.875rem]/[1.2] max-768:text-[1.5rem] font-bold text-primary-dark">{{ $totalBuildings }}</span>
                        <span class="home-stats__label text-[0.75rem] font-medium text-text-muted">Gedung Museum</span>
                    </div>
                    <div class="home-stats__item flex flex-col gap-[4px] pr-[16px] border-r border-r-border last:pr-0 last:[border-right:none]">
                        <span class="home-stats__value font-heading text-[1.875rem]/[1.2] max-768:text-[1.5rem] font-bold text-primary-dark">{{ number_format($totalCollections) }}</span>
                        <span class="home-stats__label text-[0.75rem] font-medium text-text-muted">Koleksi Terdata</span>
                    </div>
                </div>

                <div class="home-about__cta mt-[32px]">
                    <a href="{{ route('profile') }}" class="m-btn m-btn--primary">
                        <span>Selengkapnya</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <figure class="home-about__media m-0 bg-surface border border-border rounded-[16px] overflow-hidden [box-shadow:var(--shadow-card)]">
                <img
                    class="w-full aspect-[4/3] object-cover block"
                    src="{{ asset('images/profile/peresmian.jpg') }}"
                    alt="Suasana ruang pamer dan peresmian Museum Perkebunan Indonesia"
                    loading="lazy"
                    decoding="async"
                >
                <figcaption class="px-[16px] py-[12px] text-[0.875rem] text-text-muted border-t border-t-border">Dokumentasi Museum Perkebunan Indonesia di Kota Medan.</figcaption>
            </figure>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-home.js')
@endpush
