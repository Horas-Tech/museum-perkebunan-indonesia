@extends('layouts.user')
@section('title', 'Profil Kami - Museum Perkebunan Indonesia')

@section('content')
@php
    $subnavLinkCls = 'profile-subnav__link inline-flex items-center gap-[8px] max-768:gap-[5px] min-h-[40px] max-768:min-h-[34px] px-[14px] py-[8px] max-768:px-[10px] max-768:py-[6px] rounded-[8px] text-text-muted text-[0.875rem] max-768:text-[0.78rem] max-480:text-[0.74rem] font-semibold whitespace-nowrap border-b-[2px] border-b-transparent [transition:background-color_0.22s_ease,color_0.22s_ease,border-color_0.22s_ease] hover:text-primary-dark hover:bg-bg [&.active]:text-primary-dark [&.active]:bg-primary-soft [&.active]:border-b-primary [&.active]:hover:text-primary-dark [&.active]:hover:bg-primary-soft [&_i]:text-[0.85rem] max-768:[&_i]:text-[0.75rem]';
    $orgCardBase = 'org-card bg-surface border rounded-[16px] p-[20px] [box-shadow:var(--shadow-card)] flex flex-col items-center text-center gap-[12px] max-768:flex-row max-768:items-center max-768:text-left max-768:py-[10px] max-768:px-[12px] max-768:gap-[10px]';
    $orgAvatarCls = 'org-avatar w-[80px] h-[80px] max-768:w-[42px] max-768:h-[42px] rounded-[50%] overflow-hidden bg-primary-soft border-[2px] border-border flex items-center justify-center shrink-0';
    $sectionScrollCls = 'scroll-mt-[calc(var(--nav-height)+64px)] max-768:scroll-mt-[calc(var(--nav-height)+46px)]';
@endphp
@include('partials.user.page-header', [
    'title' => 'Profil Kami',
    'current' => 'Profil Kami',
    'description' => 'Mengenal sejarah pendirian, visi dan misi, struktur pengelola, lokasi gedung, prestasi, serta mitra Museum Perkebunan Indonesia.',
])

{{-- Sticky Sub-Navigation Bar (tepat di bawah navbar utama, scroll-spy + geser horizontal di mobile) --}}
<nav class="profile-subnav sticky top-[var(--nav-height)] z-[900] bg-surface border-b border-b-border [box-shadow:0_2px_8px_rgba(31,41,55,0.04)]" aria-label="Navigasi bagian profil">
    <div class="m-container">
        <ul class="profile-subnav__list flex items-center justify-start gap-[6px] max-768:gap-[4px] list-none m-0 py-[8px] max-768:py-[5px] px-0 overflow-x-auto [-webkit-overflow-scrolling:touch] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden [&>li]:shrink-0">
            <li><a href="#sejarah" class="{{ $subnavLinkCls }} active" aria-current="true"><i class="fas fa-history" aria-hidden="true"></i><span>Sejarah</span></a></li>
            @if($visionMission)
            <li><a href="#visi-misi" class="{{ $subnavLinkCls }}"><i class="fas fa-bullseye" aria-hidden="true"></i><span>Visi &amp; Misi</span></a></li>
            @endif
            <li><a href="#struktur" class="{{ $subnavLinkCls }}"><i class="fas fa-sitemap" aria-hidden="true"></i><span>Struktur</span></a></li>
            <li><a href="#lokasi" class="{{ $subnavLinkCls }}"><i class="fas fa-map-marked-alt" aria-hidden="true"></i><span>Lokasi</span></a></li>
            @if($achievements->count() > 0)
            <li><a href="#prestasi" class="{{ $subnavLinkCls }}"><i class="fas fa-trophy" aria-hidden="true"></i><span>Prestasi</span></a></li>
            @endif
            @if($partners->count() > 0)
            <li><a href="#mitra" class="{{ $subnavLinkCls }}"><i class="fas fa-handshake" aria-hidden="true"></i><span>Mitra</span></a></li>
            @endif
        </ul>
    </div>
</nav>

<main class="profile-main">
    {{-- 1. Sejarah --}}
    <section id="sejarah" class="m-section profile-section {{ $sectionScrollCls }}">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Sejarah Museum',
                'description' => 'Perjalanan pendirian Museum Perkebunan Indonesia dari gagasan awal hingga pengembangan layanan edukasi modern.',
            ])

            <div class="history-layout flex flex-col gap-[40px] max-768:gap-[20px]">
                <ol class="history-timeline list-none m-0 p-0 max-w-[780px]">
                    @foreach($histories as $history)
                        <li class="timeline-item relative pl-[36px] pb-[24px] max-768:pl-[24px] max-768:pb-[14px] last:pb-0 not-last:before:content-[''] not-last:before:absolute not-last:before:left-[7px] max-768:not-last:before:left-[5px] not-last:before:top-[20px] max-768:not-last:before:top-[16px] not-last:before:bottom-0 not-last:before:w-[2px] not-last:before:bg-border">
                            <div class="timeline-marker absolute left-0 top-[6px] w-[16px] h-[16px] max-768:w-[12px] max-768:h-[12px] rounded-[50%] bg-primary border-[3px] max-768:border-[2px] border-primary-soft [box-shadow:0_0_0_1px_var(--color-primary)]" aria-hidden="true"></div>
                            <div class="timeline-card bg-surface border border-border rounded-[16px] p-[20px] max-768:p-[14px] max-480:p-[12px] [box-shadow:var(--shadow-card)]">
                                <span class="m-badge m-badge--primary-soft timeline-year mb-[8px] max-768:mb-[5px]">{{ $history->year }}</span>
                                <h3 class="timeline-title mt-0 mx-0 mb-[6px] max-768:mb-[4px] font-heading text-[1.25rem]/[1.35] max-768:text-[1rem]/[1.3] max-480:text-[0.92rem]/[1.28] text-text">{{ $history->title }}</h3>
                                <p class="timeline-desc m-0 text-text-muted text-[0.875rem]/[1.625rem] max-768:text-[0.78rem]/[1.5] max-480:text-[0.74rem]/[1.45] max-w-[66ch]">{{ $history->description }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                @if($historyImages->count() > 0)
                    <div class="history-gallery grid grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[10px]">
                        @foreach($historyImages as $img)
                            <figure class="history-gallery__item m-0 bg-surface border border-border rounded-[16px] overflow-hidden [box-shadow:var(--shadow-card)] min-w-0">
                                <img class="w-full aspect-[4/3] max-768:aspect-auto max-768:h-[135px] max-480:h-[115px] object-cover block" src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? 'Dokumentasi sejarah Museum Perkebunan Indonesia' }}" loading="lazy" decoding="async">
                                @if($img->caption)
                                    <figcaption class="px-[16px] py-[12px] max-768:px-[10px] max-768:py-[7px] text-[0.875rem] max-768:text-[0.72rem]/[1.35] text-text-muted border-t border-t-border">{{ $img->caption }}</figcaption>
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
    <section id="visi-misi" class="m-section m-section--surface profile-section {{ $sectionScrollCls }}">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Visi & Misi',
                'description' => 'Arah dan komitmen Museum Perkebunan Indonesia dalam melestarikan serta mengedukasi warisan perkebunan Nusantara.',
            ])

            <div class="vm-grid grid grid-cols-[repeat(2,minmax(0,1fr))] max-992:grid-cols-1 max-768:grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[10px] max-480:gap-[8px] [align-items:start]">
                <article class="vm-card bg-bg border border-border border-t-[4px] border-t-primary rounded-[16px] p-[32px] max-768:p-[14px] max-480:p-[10px] [box-shadow:var(--shadow-card)] min-w-0">
                    <div class="vm-card__head flex items-center gap-[12px] max-768:gap-[8px] max-480:gap-[6px] mb-[16px] max-768:mb-[8px]">
                        <span class="vm-card__icon w-[44px] h-[44px] max-768:w-[30px] max-768:h-[30px] max-480:w-[26px] max-480:h-[26px] rounded-[50%] bg-primary-soft text-primary-dark inline-flex items-center justify-center text-[1.1rem] max-768:text-[0.85rem] max-480:text-[0.78rem] shrink-0" aria-hidden="true"><i class="fas fa-eye"></i></span>
                        <h3 class="m-0 font-heading text-[1.375rem] max-768:text-[1rem] max-480:text-[0.92rem] text-primary-dark">Visi</h3>
                    </div>
                    <p class="vm-card__vision m-prose m-0 text-[1rem]/[1.7] max-768:text-[0.78rem]/[1.45] max-480:text-[0.72rem]/[1.4] text-text">{{ $visionMission->vision }}</p>
                </article>

                <article class="vm-card bg-bg border border-border border-t-[4px] border-t-primary rounded-[16px] p-[32px] max-768:p-[14px] max-480:p-[10px] [box-shadow:var(--shadow-card)] min-w-0">
                    <div class="vm-card__head flex items-center gap-[12px] max-768:gap-[8px] max-480:gap-[6px] mb-[16px] max-768:mb-[8px]">
                        <span class="vm-card__icon w-[44px] h-[44px] max-768:w-[30px] max-768:h-[30px] max-480:w-[26px] max-480:h-[26px] rounded-[50%] bg-primary-soft text-primary-dark inline-flex items-center justify-center text-[1.1rem] max-768:text-[0.85rem] max-480:text-[0.78rem] shrink-0" aria-hidden="true"><i class="fas fa-list-check"></i></span>
                        <h3 class="m-0 font-heading text-[1.375rem] max-768:text-[1rem] max-480:text-[0.92rem] text-primary-dark">Misi</h3>
                    </div>
                    <ul class="vm-card__list list-none m-0 p-0 flex flex-col gap-[12px] max-768:gap-[6px] max-480:gap-[5px]">
                        @foreach($visionMission->missions as $mission)
                            <li class="flex items-start gap-[10px] max-768:gap-[6px] max-480:gap-[5px] text-[1rem]/[1.625rem] max-768:text-[0.76rem]/[1.4] max-480:text-[0.71rem]/[1.38] text-text">
                                <i class="fas fa-check-circle text-primary mt-[5px] max-768:mt-[3px] max-768:text-[0.72rem] shrink-0" aria-hidden="true"></i>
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
    <section id="struktur" class="m-section profile-section {{ $sectionScrollCls }}">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Struktur Organisasi',
                'description' => 'Susunan pimpinan, kepala divisi, dan tim pengelola Museum Perkebunan Indonesia.',
            ])

            @php
                $membersByLevel = $orgMembers->where('is_staff', false)->groupBy('position_number')->sortKeys();
                $staffGroups = $orgMembers->where('is_staff', true);
            @endphp

            <div class="org-tree flex flex-col gap-[32px] max-768:gap-[16px] max-480:gap-[12px]">
                @foreach($membersByLevel as $posNum => $group)
                    @php
                        $isLead = (int) $posNum <= 2;
                        $levelClasses = match ((int) $posNum) {
                            1 => 'org-level--director grid-cols-[minmax(0,380px)] justify-center max-768:grid-cols-1 max-768:gap-[8px]',
                            2 => 'org-level--deputy grid-cols-[minmax(0,380px)] justify-center max-768:grid-cols-1 max-768:gap-[8px]',
                            default => 'org-level--division grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-768:grid-cols-1 max-768:gap-[8px]',
                        };
                    @endphp
                    <div class="org-level grid gap-[24px] {{ $levelClasses }}">
                        @foreach($group as $member)
                            <article class="{{ $orgCardBase }} {{ (int) $posNum === 1 ? 'org-card--lead border-primary border-t-[4px] border-t-primary' : 'border-border' }}">
                                <div class="{{ $orgAvatarCls }}">
                                    @if($member->photo)
                                        <img class="w-full h-full object-cover block" src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" loading="lazy" decoding="async">
                                    @else
                                        <i class="fas fa-user text-[1.85rem] max-768:text-[1.1rem] text-primary" aria-hidden="true"></i>
                                    @endif
                                </div>
                                <div class="org-card__info flex flex-col items-center max-768:items-start gap-[4px] max-768:gap-[2px] min-w-0">
                                    <h3 class="org-card__name m-0 font-heading text-[1.125rem]/[1.35] max-768:text-[0.88rem]/[1.25] max-480:text-[0.82rem]/[1.25] text-text">{{ $member->name }}</h3>
                                    <p class="org-card__role m-0 text-[0.875rem] max-768:text-[0.76rem] max-480:text-[0.72rem] font-semibold text-primary-dark">{{ $member->position_title }}</p>
                                    @if(!empty($member->details))
                                        <p class="org-card__detail mt-[4px] max-768:mt-[2px] mx-0 mb-0 text-[0.75rem]/[1.5] max-768:text-[0.7rem]/[1.35] text-text-muted">{{ $member->details }}</p>
                                    @elseif((int) $posNum === 1)
                                        <p class="org-card__detail mt-[4px] max-768:mt-[2px] mx-0 mb-0 text-[0.75rem]/[1.5] max-768:text-[0.7rem]/[1.35] text-text-muted">Memimpin Museum Perkebunan Indonesia</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach

                @if($staffGroups->count() > 0)
                    <div class="org-staff-block pt-[24px] max-768:pt-[14px] border-t border-t-border">
                        <h3 class="org-staff-block__heading mt-0 mx-0 mb-[24px] max-768:mb-[12px] font-heading text-[1.25rem] max-768:text-[1rem] text-text">Tim Operasional &amp; Divisi</h3>
                        <div class="org-level org-level--staff grid gap-[24px] grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-768:grid-cols-1 max-768:gap-[8px]">
                            @foreach($staffGroups as $staff)
                                <article class="{{ $orgCardBase }} org-card--staff border-border">
                                    <div class="{{ $orgAvatarCls }}">
                                        @if($staff->photo)
                                            <img class="w-full h-full object-cover block" src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->position_title }}" loading="lazy" decoding="async">
                                        @else
                                            <i class="fas fa-user-friends text-[1.85rem] max-768:text-[1.1rem] text-primary" aria-hidden="true"></i>
                                        @endif
                                    </div>
                                    <div class="org-card__info flex flex-col items-center max-768:items-start gap-[4px] max-768:gap-[2px] min-w-0">
                                        <h4 class="org-card__name m-0 font-heading text-[1.125rem]/[1.35] max-768:text-[0.88rem]/[1.25] max-480:text-[0.82rem]/[1.25] text-text">{{ $staff->position_title }}</h4>
                                        @if($staff->staff_division)
                                            <p class="org-card__role m-0 text-[0.875rem] max-768:text-[0.76rem] max-480:text-[0.72rem] font-semibold text-primary-dark">Divisi {{ $staff->staff_division }}</p>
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
    <section id="lokasi" class="m-section m-section--surface profile-section {{ $sectionScrollCls }}">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Lokasi Museum',
                'description' => 'Informasi alamat, jam operasional, fasilitas, dan peta interaktif untuk setiap gedung Musperin.',
            ])

            @if($locations->count() > 0)
                <div class="lokasi-tabs m-segmented mb-[24px] max-768:mb-[14px]" role="tablist" aria-label="Pilih gedung museum">
                    @foreach($locations as $index => $location)
                        <button
                            type="button"
                            class="tab-btn m-segmented__item font-body {{ $index === 0 ? 'active' : '' }}"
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
                        class="lokasi-panel grid grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)] max-992:grid-cols-1 gap-[32px] max-768:gap-[16px] items-stretch bg-bg border border-border rounded-[16px] p-[32px] max-768:p-[16px] max-480:p-[12px] [box-shadow:var(--shadow-card)] [&[hidden]]:hidden {{ $index === 0 ? 'active' : '' }}"
                        id="musperin{{ $index + 1 }}"
                        role="tabpanel"
                        aria-labelledby="tab-lokasi-{{ $index + 1 }}"
                        @if($index !== 0) hidden @endif
                    >
                        <div class="lokasi-detail flex flex-col gap-[16px] max-768:gap-[10px]">
                            <h3 class="lokasi-detail__title m-0 font-heading text-[1.5rem] max-768:text-[1.1rem] max-480:text-[1rem] text-primary-dark">{{ $location->name }}</h3>
                            <ul class="lokasi-detail__list list-none m-0 p-0 flex flex-col gap-[12px] max-768:gap-[8px]">
                                <li class="flex items-start gap-[10px] max-768:gap-[8px] text-[0.875rem]/[1.6] max-768:text-[0.78rem]/[1.45] max-480:text-[0.75rem]/[1.4] text-text">
                                    <i class="fas fa-map-marker-alt text-primary w-[16px] max-768:w-[14px] text-center mt-[4px] max-768:mt-[3px] shrink-0" aria-hidden="true"></i>
                                    <span>{{ $location->address }}</span>
                                </li>
                                <li class="flex items-start gap-[10px] max-768:gap-[8px] text-[0.875rem]/[1.6] max-768:text-[0.78rem]/[1.45] max-480:text-[0.75rem]/[1.4] text-text">
                                    <i class="far fa-clock text-primary w-[16px] max-768:w-[14px] text-center mt-[4px] max-768:mt-[3px] shrink-0" aria-hidden="true"></i>
                                    <span>Jam Operasional: {{ $location->operating_hours }}</span>
                                </li>
                                <li class="flex items-start gap-[10px] max-768:gap-[8px] text-[0.875rem]/[1.6] max-768:text-[0.78rem]/[1.45] max-480:text-[0.75rem]/[1.4] text-text">
                                    <i class="fas fa-phone text-primary w-[16px] max-768:w-[14px] text-center mt-[4px] max-768:mt-[3px] shrink-0" aria-hidden="true"></i>
                                    <a href="tel:{{ $cleanTel }}">{{ $location->phone }}</a>
                                </li>
                            </ul>

                            @if(!empty($location->facilities))
                                <div class="lokasi-facilities flex flex-col gap-[8px] max-768:gap-[5px] pt-[8px] max-768:pt-[4px]">
                                    <span class="lokasi-facilities__label text-[0.75rem] max-768:text-[0.7rem] font-semibold text-text-muted">Fasilitas Tersedia:</span>
                                    <div class="m-chip-bar">
                                        @foreach($location->facilities as $facility)
                                            <span class="m-badge m-badge--primary-soft">{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="lokasi-detail__cta mt-auto pt-[16px] max-768:pt-[8px]">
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

                        <div class="lokasi-map min-h-[340px] max-768:min-h-[210px] max-480:min-h-[190px] rounded-[12px] overflow-hidden border border-border bg-surface">
                            <iframe
                                class="w-full h-full min-h-[340px] max-768:min-h-[210px] max-480:min-h-[190px] [border:0] block"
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
    <section id="prestasi" class="m-section profile-section {{ $sectionScrollCls }}">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Prestasi & Penghargaan',
                'description' => 'Apresiasi dan sertifikasi atas komitmen Museum Perkebunan Indonesia dalam tata kelola, edukasi, dan inovasi.',
            ])

            <div class="prestasi-grid grid grid-cols-[repeat(2,minmax(0,1fr))] max-992:grid-cols-1 gap-[24px] max-768:gap-[12px] max-480:gap-[10px]">
                @foreach($achievements as $achievement)
                    @php
                        $achievementImg = Str::startsWith((string) $achievement->image, ['http://', 'https://'])
                            ? $achievement->image
                            : ($achievement->image ? asset('storage/' . $achievement->image) : null);
                    @endphp
                    <article class="prestasi-card bg-surface border border-border rounded-[16px] p-[20px] max-768:p-[12px] max-480:p-[10px] [box-shadow:var(--shadow-card)] flex items-start gap-[18px] max-768:gap-[12px] max-480:gap-[10px] [transition:transform_0.22s_ease,box-shadow_0.22s_ease] hover:[transform:translateY(-2px)] hover:[box-shadow:var(--shadow-hover)]">
                        <div class="prestasi-card__thumb group relative w-[80px] h-[80px] max-768:w-[56px] max-768:h-[56px] max-480:w-[48px] max-480:h-[48px] rounded-[12px] overflow-hidden bg-accent-soft border border-border shrink-0 {{ $achievementImg ? '' : 'is-fallback' }}">
                            @if($achievementImg)
                                <img
                                    class="w-full h-full object-cover block group-[.is-fallback]:hidden"
                                    src="{{ $achievementImg }}"
                                    alt="{{ $achievement->title }}"
                                    loading="lazy"
                                    decoding="async"
                                    data-fallback-icon
                                >
                            @endif
                            <div class="prestasi-card__fallback hidden group-[.is-fallback]:flex w-full h-full items-center justify-center text-accent-dark text-[1.75rem] max-768:text-[1.2rem]" aria-hidden="true">
                                <i class="fas fa-award"></i>
                            </div>
                        </div>
                        <div class="prestasi-card__body min-w-0 flex-auto">
                            <div class="prestasi-card__meta flex flex-wrap gap-[6px] max-768:gap-[4px] mb-[8px] max-768:mb-[4px]">
                                <span class="m-badge m-badge--accent-soft">{{ $achievement->year }}</span>
                                @if($achievement->category)
                                    <span class="m-badge m-badge--primary-soft">{{ $achievement->category }}</span>
                                @endif
                            </div>
                            <h3 class="prestasi-card__title mt-0 mx-0 mb-[6px] max-768:mb-[3px] font-heading text-[1.15rem]/[1.35] max-768:text-[0.92rem]/[1.3] max-480:text-[0.85rem]/[1.28] text-text">{{ $achievement->title }}</h3>
                            <p class="prestasi-card__desc m-0 text-[0.875rem]/[1.625rem] max-768:text-[0.76rem]/[1.45] max-480:text-[0.72rem]/[1.4] text-text-muted">{{ $achievement->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 6. Mitra Kami (Grid Logo Grayscale -> Berwarna saat Hover, Tanpa Tombol Scroll) --}}
    @if($partners->count() > 0)
    <section id="mitra" class="m-section m-section--surface profile-section {{ $sectionScrollCls }}">
        <div class="m-container">
            @include('partials.user.section-heading', [
                'title' => 'Mitra Kami',
                'description' => 'Lembaga dan instansi yang mendukung pelestarian sejarah serta pengembangan program edukasi Musperin.',
            ])

            <div class="mitra-grid grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] max-768:grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:gap-[12px] max-480:gap-[10px]">
                @foreach($partners as $partner)
                    @php($partnerWebp = \App\Services\ImageOptimizer::webpPath($partner->logo))
                    <div class="mitra-card group bg-bg border border-border rounded-[16px] py-[32px] px-[24px] max-768:py-[14px] max-768:px-[10px] max-480:py-[12px] max-480:px-[8px] flex flex-col items-center justify-center text-center gap-[14px] max-768:gap-[8px] min-w-0 [transition:border-color_0.22s_ease,box-shadow_0.22s_ease,transform_0.22s_ease] hover:border-primary hover:[box-shadow:var(--shadow-card)] hover:[transform:translateY(-2px)] focus-visible:border-primary focus-visible:[box-shadow:var(--shadow-card)] focus-visible:[transform:translateY(-2px)]" tabindex="0">
                        <div class="mitra-card__logo w-[96px] h-[96px] max-768:w-[60px] max-768:h-[60px] max-480:w-[52px] max-480:h-[52px] flex items-center justify-center">
                            <picture>
                                @if(\App\Services\ImageOptimizer::hasWebpVariant($partner->logo))
                                    <source srcset="{{ asset('storage/' . $partnerWebp) }}" type="image/webp">
                                @endif
                                <img class="max-w-full max-h-full object-contain [filter:grayscale(100%)] opacity-[0.82] [transition:filter_0.25s_ease,opacity_0.25s_ease,transform_0.25s_ease] group-hover:[filter:grayscale(0%)] group-hover:opacity-100 group-hover:[transform:scale(1.04)] group-focus-visible:[filter:grayscale(0%)] group-focus-visible:opacity-100 group-focus-visible:[transform:scale(1.04)]" src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->name }}" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <p class="mitra-card__name m-0 text-[0.875rem] max-768:text-[0.76rem]/[1.3] max-480:text-[0.72rem]/[1.25] font-semibold text-text">{{ $partner->name }}</p>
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
