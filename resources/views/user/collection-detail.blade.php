@extends('layouts.user')
@section('title', $collection->name . ' - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-collection-detail.css')
@endpush

@section('content')
<main class="collection-detail">
    <div class="m-container">
        <nav aria-label="Breadcrumb">
            <ol class="m-breadcrumb flex flex-wrap items-center gap-[8px] mt-0 mb-[12px] p-0 list-none text-[0.875rem]/[1.25rem] text-text-muted">
                <li><a href="{{ route('home') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Beranda</a></li>
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li><a href="{{ route('collections.index') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Koleksi</a></li>
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li class="m-breadcrumb__current text-text font-medium" aria-current="page">{{ $collection->name }}</li>
            </ol>
        </nav>

        <div class="detail-grid">
            <div class="detail-media">
                <div class="main-image">
                    <img src="{{ $collection->image ? asset('storage/' . $collection->image) : asset('images/layouts/no-image.png') }}" alt="{{ $collection->name }}" id="mainImage" fetchpriority="high">
                    <button type="button" class="zoom-button" aria-label="Perbesar foto {{ $collection->name }}">
                        <i class="fas fa-search-plus" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <article class="detail-info">
                <header>
                    @if($collection->category)
                        <span class="m-badge m-badge--primary-soft">{{ $collection->category->name }}</span>
                    @endif
                    <h1 class="detail-title">{{ $collection->name }}</h1>
                    <div class="detail-meta">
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

                <div class="detail-content m-prose">
                    <section class="detail-block">
                        <h2><i class="fas fa-align-left" aria-hidden="true"></i> Deskripsi Koleksi</h2>
                        <p>{!! nl2br(e($collection->description)) !!}</p>
                    </section>

                    <section class="detail-block">
                        <h2><i class="fas fa-list-alt" aria-hidden="true"></i> Spesifikasi</h2>
                        <dl class="spec-grid">
                            <div class="spec-item">
                                <dt><i class="fas fa-ruler-combined" aria-hidden="true"></i> Dimensi</dt>
                                <dd>{{ $collection->dimension ?? '-' }}</dd>
                            </div>
                            <div class="spec-item">
                                <dt><i class="fas fa-weight-hanging" aria-hidden="true"></i> Berat</dt>
                                <dd>{{ $collection->weight !== null ? rtrim(rtrim((string) $collection->weight, '0'), '.') . ' kg' : '-' }}</dd>
                            </div>
                            <div class="spec-item">
                                <dt><i class="fas fa-layer-group" aria-hidden="true"></i> Material</dt>
                                <dd>{{ $collection->material ?? '-' }}</dd>
                            </div>
                            <div class="spec-item">
                                <dt><i class="fas fa-shield-alt" aria-hidden="true"></i> Kondisi</dt>
                                <dd>{{ $collection->condition ?? '-' }}</dd>
                            </div>
                        </dl>
                    </section>

                    @if($collection->history)
                    <section class="detail-block">
                        <h2><i class="fas fa-landmark" aria-hidden="true"></i> Sejarah</h2>
                        <p>{!! nl2br(e($collection->history)) !!}</p>
                    </section>
                    @endif

                    @if($collection->conservation)
                    <section class="detail-block">
                        <h2><i class="fas fa-hands-helping" aria-hidden="true"></i> Proses Konservasi</h2>
                        <p>{!! nl2br(e($collection->conservation)) !!}</p>
                    </section>
                    @endif

                    <div class="detail-back">
                        <a href="{{ route('collections.index') }}" class="m-btn m-btn--outline m-btn--sm">
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                            <span>Kembali ke Daftar Koleksi</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>

        @if($related->count() > 0)
        <section class="related-collections">
            @include('partials.user.section-heading', [
                'title' => 'Koleksi Terkait',
                'description' => 'Artefak lain dalam kategori yang sama di Museum Perkebunan Indonesia.',
                'linkUrl' => route('collections.index'),
                'linkLabel' => 'Lihat semua koleksi',
            ])

            <div class="related-grid">
                @foreach($related as $item)
                <article class="m-card">
                    <div class="m-card__media">
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/layouts/no-image.png') }}" alt="{{ $item->name }}" loading="lazy" decoding="async">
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
<div id="zoomModal" class="zoom-modal" role="dialog" aria-modal="true" aria-label="Pratinjau foto koleksi">
    <button type="button" class="close-modal" id="closeZoom" aria-label="Tutup pratinjau foto">&times;</button>
    <img class="zoom-modal-content" id="zoomedImg" alt="{{ $collection->name }}">
</div>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-collection-detail.js')
@endpush
