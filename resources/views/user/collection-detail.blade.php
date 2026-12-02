@extends('layouts.user')
@section('title', $collection->name . ' - Museum Perkebunan Indonesia')
@section('meta_description', Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $collection->description))), 160))
@if($collection->image)
    @section('og_image', asset('storage/' . $collection->image))
@endif

@section('content')
@php
    $detailHeadingCls = 'font-heading text-[1.25rem]/[1.4] max-768:text-[1.05rem]/[1.35] text-primary-dark flex items-center gap-[10px] max-768:gap-[8px] mt-0 mx-0 mb-[12px] max-768:mb-[8px]';
    $specItemCls = 'spec-item bg-bg border border-border rounded-[12px] px-[16px] py-[14px] max-768:px-[10px] max-768:py-[9px] min-w-0';
    $specDtCls = 'flex items-center gap-[8px] max-768:gap-[5px] text-[0.75rem] max-768:text-[0.7rem] font-semibold text-text-muted mb-[4px] max-768:mb-[2px]';
    $specDdCls = 'm-0 text-[0.875rem] max-768:text-[0.78rem]/[1.35] font-semibold text-text break-words';
@endphp
<main class="collection-detail pt-[32px] max-768:pt-[18px] pb-[var(--section-gap)]">
    <div class="m-container">
        <nav aria-label="Breadcrumb">
            <ol class="m-breadcrumb flex flex-wrap items-center gap-[8px] mt-0 mb-[12px] max-768:gap-[6px] max-768:mb-[8px] p-0 list-none text-[0.875rem]/[1.25rem] max-768:text-[0.75rem]/[1.2] text-text-muted">
                <li><a href="{{ route('home') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Beranda</a></li>
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li><a href="{{ route('collections.index') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Koleksi</a></li>
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li class="m-breadcrumb__current text-text font-medium" aria-current="page">{{ $collection->name }}</li>
            </ol>
        </nav>

        <div class="detail-grid grid grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)] max-992:grid-cols-1 gap-[40px] max-992:gap-[24px] max-768:gap-[16px] [align-items:start] mt-[24px] max-768:mt-[12px]">
            <div class="detail-media sticky top-[calc(var(--nav-height)+24px)] max-992:static">
                <div class="main-image relative rounded-[16px] overflow-hidden bg-surface border border-border [box-shadow:var(--shadow-card)] aspect-[4/3] max-768:aspect-auto max-768:h-[260px] max-480:h-[220px]">
                    <picture>
                        @include('partials.webp-source', ['path' => $collection->image])
                        <img class="w-full h-full object-cover block" src="{{ $collection->image ? asset('storage/' . $collection->image) : asset('images/layouts/no-image.png') }}" alt="{{ $collection->name }}" id="mainImage" fetchpriority="high">
                    </picture>
                    <button type="button" class="zoom-button absolute bottom-[16px] right-[16px] max-768:bottom-[10px] max-768:right-[10px] w-[44px] h-[44px] max-768:w-[36px] max-768:h-[36px] border border-border rounded-[50%] bg-surface text-primary-dark inline-flex items-center justify-center text-[1.05rem] max-768:text-[0.9rem] cursor-pointer [box-shadow:var(--shadow-card)] [transition:background-color_0.22s_ease,color_0.22s_ease,transform_0.22s_ease] hover:bg-primary hover:border-primary hover:text-surface hover:[transform:scale(1.05)]" aria-label="Perbesar foto {{ $collection->name }}">
                        <i class="fas fa-search-plus" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <article class="detail-info bg-surface border border-border rounded-[16px] [box-shadow:var(--shadow-card)] p-[32px] max-768:p-[18px] max-480:p-[14px]">
                <header class="flex flex-col items-start gap-[12px] max-768:gap-[8px] pb-[24px] max-768:pb-[14px] border-b border-b-border">
                    @if($collection->category)
                        <span class="m-badge m-badge--primary-soft">{{ $collection->category->name }}</span>
                    @endif
                    <h1 class="detail-title m-0 text-text text-[clamp(1.75rem,3vw,2.25rem)] max-768:text-[1.35rem] max-480:text-[1.2rem] leading-[1.25]">{{ $collection->name }}</h1>
                    <div class="detail-meta flex flex-wrap gap-y-[8px] gap-x-[18px] max-768:gap-y-[4px] max-768:gap-x-[12px] text-text-muted text-[0.875rem] max-768:text-[0.75rem]">
                        <span class="m-card__meta-item">
                            <i class="far fa-calendar-alt" aria-hidden="true"></i>
                            Ditambahkan {{ $collection->created_at->translatedFormat('d M Y') }}
                        </span>
                        <span class="m-card__meta-item">
                            <i class="far fa-eye" aria-hidden="true"></i>
                            {{ number_format($collection->view_count) }} kali dilihat
                        </span>
                    </div>
                </header>

                <div class="detail-content m-prose mt-[24px] max-768:mt-[16px] flex flex-col gap-[32px] max-768:gap-[20px] max-480:gap-[16px]">
                    <section class="detail-block">
                        <h2 class="{{ $detailHeadingCls }}"><i class="fas fa-align-left text-accent text-[1rem] max-768:text-[0.88rem]" aria-hidden="true"></i> Deskripsi Koleksi</h2>
                        <p class="m-0 text-text leading-[1.625rem] max-768:text-[0.85rem]/[1.6] max-480:text-[0.8125rem]/[1.55]">{!! nl2br(e($collection->description)) !!}</p>
                    </section>

                    <section class="detail-block">
                        <h2 class="{{ $detailHeadingCls }}"><i class="fas fa-list-alt text-accent text-[1rem] max-768:text-[0.88rem]" aria-hidden="true"></i> Spesifikasi</h2>
                        <dl class="spec-grid grid grid-cols-[repeat(2,minmax(0,1fr))] gap-[12px] max-768:gap-[8px] m-0">
                            <div class="{{ $specItemCls }}">
                                <dt class="{{ $specDtCls }}"><i class="fas fa-ruler-combined text-primary shrink-0" aria-hidden="true"></i> Dimensi</dt>
                                <dd class="{{ $specDdCls }}">{{ $collection->dimension ?? '-' }}</dd>
                            </div>
                            <div class="{{ $specItemCls }}">
                                <dt class="{{ $specDtCls }}"><i class="fas fa-weight-hanging text-primary shrink-0" aria-hidden="true"></i> Berat</dt>
                                <dd class="{{ $specDdCls }}">{{ $collection->weight !== null ? rtrim(rtrim((string) $collection->weight, '0'), '.') . ' kg' : '-' }}</dd>
                            </div>
                            <div class="{{ $specItemCls }}">
                                <dt class="{{ $specDtCls }}"><i class="fas fa-layer-group text-primary shrink-0" aria-hidden="true"></i> Material</dt>
                                <dd class="{{ $specDdCls }}">{{ $collection->material ?? '-' }}</dd>
                            </div>
                            <div class="{{ $specItemCls }}">
                                <dt class="{{ $specDtCls }}"><i class="fas fa-shield-alt text-primary shrink-0" aria-hidden="true"></i> Kondisi</dt>
                                <dd class="{{ $specDdCls }}">{{ $collection->condition ?? '-' }}</dd>
                            </div>
                        </dl>
                    </section>

                    @if($collection->history)
                    <section class="detail-block">
                        <h2 class="{{ $detailHeadingCls }}"><i class="fas fa-landmark text-accent text-[1rem] max-768:text-[0.88rem]" aria-hidden="true"></i> Sejarah</h2>
                        <p class="m-0 text-text leading-[1.625rem] max-768:text-[0.85rem]/[1.6] max-480:text-[0.8125rem]/[1.55]">{!! nl2br(e($collection->history)) !!}</p>
                    </section>
                    @endif

                    @if($collection->conservation)
                    <section class="detail-block">
                        <h2 class="{{ $detailHeadingCls }}"><i class="fas fa-hands-helping text-accent text-[1rem] max-768:text-[0.88rem]" aria-hidden="true"></i> Proses Konservasi</h2>
                        <p class="m-0 text-text leading-[1.625rem] max-768:text-[0.85rem]/[1.6] max-480:text-[0.8125rem]/[1.55]">{!! nl2br(e($collection->conservation)) !!}</p>
                    </section>
                    @endif

                    <div class="detail-back pt-[16px] max-768:pt-[12px] border-t border-t-border">
                        <a href="{{ route('collections.index') }}" class="m-btn m-btn--outline m-btn--sm">
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                            <span>Kembali ke Daftar Koleksi</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>

        @if($related->count() > 0)
        <section class="related-collections mt-[var(--section-gap)]">
            @include('partials.user.section-heading', [
                'title' => 'Koleksi Terkait',
                'description' => 'Artefak lain dalam kategori yang sama di Museum Perkebunan Indonesia.',
                'linkUrl' => route('collections.index'),
                'linkLabel' => 'Lihat semua koleksi',
            ])

            <div class="related-grid grid grid-cols-[repeat(4,minmax(0,1fr))] max-1100:grid-cols-[repeat(2,minmax(0,1fr))] gap-[24px] max-768:flex max-768:overflow-x-auto max-768:gap-[12px] max-768:pb-[6px] max-768:[scroll-snap-type:x_mandatory] max-768:[-webkit-overflow-scrolling:touch] max-768:[scrollbar-width:none] max-768:[&::-webkit-scrollbar]:hidden">
                @foreach($related as $item)
                <article class="m-card max-768:flex-[0_0_230px] max-768:w-[230px] max-480:flex-[0_0_205px] max-480:w-[205px] max-768:[scroll-snap-align:start]">
                    <div class="m-card__media max-768:h-[128px] max-480:h-[118px]">
                        <picture>
                            @include('partials.webp-source', ['path' => $item->image])
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/layouts/no-image.png') }}" alt="{{ $item->name }}" loading="lazy" decoding="async">
                        </picture>
                        @if($item->category)
                            <div class="m-card__badges-top">
                                <span class="m-badge m-badge--surface">{{ $item->category->name }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="m-card__body">
                        <div class="m-card__meta">
                            <span class="m-card__meta-item">
                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                Ditambahkan {{ $item->created_at->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <h3 class="m-card__title">{{ $item->name }}</h3>
                        <p class="m-card__desc">{{ strip_tags($item->description) }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('collections.show', $item->id) }}" class="m-card__link m-card__link--stretched">
                                Lihat detail <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</main>

{{-- Modal Zoom Gambar --}}
<div id="zoomModal" class="zoom-modal hidden fixed inset-0 z-[2000] bg-[rgba(17,24,39,0.88)] items-center justify-center p-[24px] max-768:p-[16px]" role="dialog" aria-modal="true" aria-label="Pratinjau foto koleksi">
    <button type="button" class="close-modal fixed top-[20px] right-[24px] max-768:top-[14px] max-768:right-[14px] w-[44px] h-[44px] max-768:w-[36px] max-768:h-[36px] rounded-[50%] border border-[rgba(255,255,255,0.35)] bg-[rgba(17,24,39,0.7)] text-surface text-[1.75rem]/[1] max-768:text-[1.35rem]/[1] cursor-pointer inline-flex items-center justify-center hover:bg-primary" id="closeZoom" aria-label="Tutup pratinjau foto">&times;</button>
    <img class="zoom-modal-content max-w-[min(92vw,1080px)] max-h-[86vh] object-contain rounded-[12px] [box-shadow:var(--shadow-hover)]" id="zoomedImg" alt="{{ $collection->name }}">
</div>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-collection-detail.js')
@endpush
