@extends('layouts.user')
@section('title', 'Profil Kami - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-profile.css')
@endpush

@section('content')
@include('partials.user.page-header', [
    'title' => 'Profil Kami',
    'current' => 'Profil Kami',
    'description' => 'Mengenal sejarah pendirian, visi dan misi, struktur pengelola, lokasi gedung, prestasi, serta mitra Museum Perkebunan Indonesia.',
])

{{-- Sticky Sub-Navigation Bar (tepat di bawah navbar utama, scroll-spy + geser horizontal di mobile) --}}
<nav class="profile-subnav" aria-label="Navigasi bagian profil">
    <div class="m-container">
        <ul class="profile-subnav__list">
            <li><a href="#sejarah" class="profile-subnav__link active" aria-current="true"><i class="fas fa-history" aria-hidden="true"></i><span>Sejarah</span></a></li>
            @if($visionMission)
            <li><a href="#visi-misi" class="profile-subnav__link"><i class="fas fa-bullseye" aria-hidden="true"></i><span>Visi &amp; Misi</span></a></li>
            @endif
            <li><a href="#struktur" class="profile-subnav__link"><i class="fas fa-sitemap" aria-hidden="true"></i><span>Struktur</span></a></li>
            <li><a href="#lokasi" class="profile-subnav__link"><i class="fas fa-map-marked-alt" aria-hidden="true"></i><span>Lokasi</span></a></li>
            @if($achievements->count() > 0)
            <li><a href="#prestasi" class="profile-subnav__link"><i class="fas fa-trophy" aria-hidden="true"></i><span>Prestasi</span></a></li>
            @endif
            @if($partners->count() > 0)
            <li><a href="#mitra" class="profile-subnav__link"><i class="fas fa-handshake" aria-hidden="true"></i><span>Mitra</span></a></li>
            @endif
        </ul>
    </div>
</nav>

<main class="profile-main">
    {{-- 1. Sejarah --}}
    <section id="sejarah" class="m-section profile-section">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Sejarah Museum',
                'description' => 'Perjalanan pendirian Museum Perkebunan Indonesia dari gagasan awal hingga pengembangan layanan edukasi modern.',
            ])

            <div class="history-layout">
                <ol class="history-timeline">
                    @foreach($histories as $history)
                        <li class="timeline-item">
                            <div class="timeline-marker" aria-hidden="true"></div>
                            <div class="timeline-card">
                                <span class="m-badge m-badge--primary-soft timeline-year">{{ $history->year }}</span>
                                <h3 class="timeline-title">{{ $history->title }}</h3>
                                <p class="timeline-desc">{{ $history->description }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                @if($historyImages->count() > 0)
                    <div class="history-gallery">
                        @foreach($historyImages as $img)
                            <figure class="history-gallery__item">
                                <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? 'Dokumentasi sejarah Museum Perkebunan Indonesia' }}" loading="lazy" decoding="async">
                                @if($img->caption)
                                    <figcaption>{{ $img->caption }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. Visi & Misi --}}
    @if($visionMission)
    <section id="visi-misi" class="m-section m-section--surface profile-section">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Visi & Misi',
                'description' => 'Arah dan komitmen Museum Perkebunan Indonesia dalam melestarikan serta mengedukasi warisan perkebunan Nusantara.',
            ])

            <div class="vm-grid">
                <article class="vm-card">
                    <div class="vm-card__head">
                        <span class="vm-card__icon" aria-hidden="true"><i class="fas fa-eye"></i></span>
                        <h3>Visi</h3>
                    </div>
                    <p class="vm-card__vision m-prose">{{ $visionMission->vision }}</p>
                </article>

                <article class="vm-card">
                    <div class="vm-card__head">
                        <span class="vm-card__icon" aria-hidden="true"><i class="fas fa-list-check"></i></span>
                        <h3>Misi</h3>
                    </div>
                    <ul class="vm-card__list">
                        @foreach($visionMission->missions as $mission)
                            <li>
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>
    @endif

    {{-- 3. Struktur Organisasi (Bagan Utuh, Tanpa Scroll Bersarang) --}}
    <section id="struktur" class="m-section profile-section">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Struktur Organisasi',
                'description' => 'Susunan pimpinan, kepala divisi, dan tim pengelola Museum Perkebunan Indonesia.',
            ])

            @php
                $membersByLevel = $orgMembers->where('is_staff', false)->groupBy('position_number')->sortKeys();
                $staffGroups = $orgMembers->where('is_staff', true);
            @endphp

            <div class="org-tree">
                @foreach($membersByLevel as $posNum => $group)
                    @php
                        $isLead = (int) $posNum <= 2;
                        $levelModifier = (int) $posNum === 1
                            ? 'org-level--director'
                            : ((int) $posNum === 2 ? 'org-level--deputy' : 'org-level--division');
                    @endphp
                    <div class="org-level {{ $levelModifier }}">
                        @foreach($group as $member)
                            <article class="org-card {{ (int) $posNum === 1 ? 'org-card--lead' : '' }}">
                                <div class="org-avatar">
                                    @if($member->photo)
                                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" loading="lazy" decoding="async">
                                    @else
                                        <i class="fas fa-user" aria-hidden="true"></i>
                                    @endif
                                </div>
                                <div class="org-card__info">
                                    <h3 class="org-card__name">{{ $member->name }}</h3>
                                    <p class="org-card__role">{{ $member->position_title }}</p>
                                    @if(!empty($member->details))
                                        <p class="org-card__detail">{{ $member->details }}</p>
                                    @elseif((int) $posNum === 1)
                                        <p class="org-card__detail">Memimpin Museum Perkebunan Indonesia</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach

                @if($staffGroups->count() > 0)
                    <div class="org-staff-block">
                        <h3 class="org-staff-block__heading">Tim Operasional &amp; Divisi</h3>
                        <div class="org-level org-level--staff">
                            @foreach($staffGroups as $staff)
                                <article class="org-card org-card--staff">
                                    <div class="org-avatar">
                                        @if($staff->photo)
                                            <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->position_title }}" loading="lazy" decoding="async">
                                        @else
                                            <i class="fas fa-user-friends" aria-hidden="true"></i>
                                        @endif
                                    </div>
                                    <div class="org-card__info">
                                        <h4 class="org-card__name">{{ $staff->position_title }}</h4>
                                        @if($staff->staff_division)
                                            <p class="org-card__role">Divisi {{ $staff->staff_division }}</p>
                                        @endif
                                        @if($staff->staff_count)
                                            <span class="m-badge m-badge--primary-soft">{{ $staff->staff_count }} Staf</span>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 4. Lokasi (Tab Musperin 1 / Musperin 2 + Google Maps Lazy-Load) --}}
    <section id="lokasi" class="m-section m-section--surface profile-section">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Lokasi Museum',
                'description' => 'Informasi alamat, jam operasional, fasilitas, dan peta interaktif untuk setiap gedung Musperin.',
            ])

            @if($locations->count() > 0)
                <div class="lokasi-tabs m-segmented" role="tablist" aria-label="Pilih gedung museum">
                    @foreach($locations as $index => $location)
                        <button
                            type="button"
                            class="tab-btn m-segmented__item {{ $index === 0 ? 'active' : '' }}"
                            role="tab"
                            id="tab-lokasi-{{ $index + 1 }}"
                            aria-controls="musperin{{ $index + 1 }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                            data-tab="musperin{{ $index + 1 }}"
                        >
                            {{ $location->name }}
                        </button>
                    @endforeach
                </div>

                @foreach($locations as $index => $location)
                    @php
                        $fallbackMaps = [
                            0 => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d248.8834125907005!2d98.68917518874265!3d3.556448522145945!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30313049053a852d%3A0xabbdd59e512b1d5a!2sMuseum%20Perkebunan%20Indonesia%20(MUSPERIN-1)!5e0!3m2!1sid!2sid!4v1753561355621!5m2!1sid!2sid',
                            1 => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248.8758309311707!2d98.68053767411446!3d3.584421351903523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031317a94519557%3A0x98858f1ea7439af2!2sMuseum%20Perkebunan%20Indonesia%20-%202!5e0!3m2!1sid!2sid!4v1753561396909!5m2!1sid!2sid',
                        ];
                        $mapEmbedUrl = \App\Models\ProfileLocation::extractMapEmbedUrl($location->map_embed ?? null)
                            ?? ($fallbackMaps[$index] ?? $fallbackMaps[0]);
                        $cleanTel = preg_replace('/[^0-9+]/', '', (string) $location->phone);
                    @endphp
                    <div
                        class="lokasi-panel {{ $index === 0 ? 'active' : '' }}"
                        id="musperin{{ $index + 1 }}"
                        role="tabpanel"
                        aria-labelledby="tab-lokasi-{{ $index + 1 }}"
                        @if($index !== 0) hidden @endif
                    >
                        <div class="lokasi-detail">
                            <h3 class="lokasi-detail__title">{{ $location->name }}</h3>
                            <ul class="lokasi-detail__list">
                                <li>
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                    <span>{{ $location->address }}</span>
                                </li>
                                <li>
                                    <i class="far fa-clock" aria-hidden="true"></i>
                                    <span>Jam Operasional: {{ $location->operating_hours }}</span>
                                </li>
                                <li>
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                    <a href="tel:{{ $cleanTel }}">{{ $location->phone }}</a>
                                </li>
                            </ul>

                            @if(!empty($location->facilities))
                                <div class="lokasi-facilities">
                                    <span class="lokasi-facilities__label">Fasilitas Tersedia:</span>
                                    <div class="m-chip-bar">
                                        @foreach($location->facilities as $facility)
                                            <span class="m-badge m-badge--primary-soft">{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="lokasi-detail__cta">
                                <a
                                    href="https://www.google.com/maps/search/?api=1&query={{ urlencode($location->address) }}"
                                    class="m-btn m-btn--primary m-btn--sm"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <i class="fas fa-directions" aria-hidden="true"></i>
                                    <span>Petunjuk Arah</span>
                                </a>
                            </div>
                        </div>

                        <div class="lokasi-map">
                            <iframe
                                src="{{ $mapEmbedUrl }}"
                                title="Peta lokasi {{ $location->name }}"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    {{-- 5. Prestasi & Penghargaan (Grid Bersih + Fallback Ikon jika Gambar Gagal Muat) --}}
    @if($achievements->count() > 0)
    <section id="prestasi" class="m-section profile-section">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Prestasi & Penghargaan',
                'description' => 'Apresiasi dan sertifikasi atas komitmen Museum Perkebunan Indonesia dalam tata kelola, edukasi, dan inovasi.',
            ])

            <div class="prestasi-grid">
                @foreach($achievements as $achievement)
                    @php
                        $achievementImg = Str::startsWith((string) $achievement->image, ['http://', 'https://'])
                            ? $achievement->image
                            : ($achievement->image ? asset('storage/' . $achievement->image) : null);
                    @endphp
                    <article class="prestasi-card">
                        <div class="prestasi-card__thumb {{ $achievementImg ? '' : 'is-fallback' }}">
                            @if($achievementImg)
                                <img
                                    src="{{ $achievementImg }}"
                                    alt="{{ $achievement->title }}"
                                    loading="lazy"
                                    decoding="async"
                                    data-fallback-icon
                                >
                            @endif
                            <div class="prestasi-card__fallback" aria-hidden="true">
                                <i class="fas fa-award"></i>
                            </div>
                        </div>
                        <div class="prestasi-card__body">
                            <div class="prestasi-card__meta">
                                <span class="m-badge m-badge--accent-soft">{{ $achievement->year }}</span>
                                @if($achievement->category)
                                    <span class="m-badge m-badge--primary-soft">{{ $achievement->category }}</span>
                                @endif
                            </div>
                            <h3 class="prestasi-card__title">{{ $achievement->title }}</h3>
                            <p class="prestasi-card__desc">{{ $achievement->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 6. Mitra Kami (Grid Logo Grayscale -> Berwarna saat Hover, Tanpa Tombol Scroll) --}}
    @if($partners->count() > 0)
    <section id="mitra" class="m-section m-section--surface profile-section">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Mitra Kami',
                'description' => 'Lembaga dan instansi yang mendukung pelestarian sejarah serta pengembangan program edukasi Musperin.',
            ])

            <div class="mitra-grid">
                @foreach($partners as $partner)
                    @php($partnerWebp = \App\Services\ImageOptimizer::webpPath($partner->logo))
                    <div class="mitra-card" tabindex="0">
                        <div class="mitra-card__logo">
                            <picture>
                                @if(\App\Services\ImageOptimizer::hasWebpVariant($partner->logo))
                                    <source srcset="{{ asset('storage/' . $partnerWebp) }}" type="image/webp">
                                @endif
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->name }}" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <p class="mitra-card__name">{{ $partner->name }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</main>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-profile.js')
@endpush
