@extends('layouts.user')
@section('title', $collection->name . ' - Museum Perkebunan Indonesia')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/page_collection.css') }}">
@endpush

@section('content')
<main class="collection-detail">
    <div class="detail-container">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('collections.index') }}">Koleksi</a>
            <i class="fas fa-chevron-right"></i>
            <span>{{ $collection->name }}</span>
        </nav>
        
        <div class="detail-grid">
            <div class="detail-media">
                <div class="main-image">
                    <img src="{{ asset('storage/' . $collection->image) }}" alt="{{ $collection->name }}" id="mainImage">
                    <button class="zoom-button" aria-label="Zoom image">
                        <i class="fas fa-search-plus"></i>
                    </button>
                </div>
            </div>

            <article class="detail-info">
                <header>
                    <h1 class="detail-title">{{ $collection->name }}</h1>
                    <div class="detail-meta">
                        @if($collection->category)
                        <span class="category"><i class="fas fa-tag"></i> {{ $collection->category->name }}</span>
                        @endif
                        <span class="date"><i class="far fa-calendar-alt"></i> Ditambahkan: {{ $collection->created_at->format('d F Y') }}</span>
                    </div>
                </header>
                
                <div class="detail-content">
                    <section class="description">
                        <h2><i class="fas fa-align-left icon-section"></i> Deskripsi Koleksi</h2>
                        {!! nl2br(e($collection->description)) !!}
                    </section>

                    <section class="specifications">
                        <h2><i class="fas fa-list-alt icon-section"></i> Spesifikasi</h2>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <i class="fas fa-ruler-combined"></i>
                                <div>
                                    <h3>Dimensi</h3>
                                    <p>-</p>
                                </div>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-weight-hanging"></i>
                                <div>
                                    <h3>Berat</h3>
                                    <p>-</p>
                                </div>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-layer-group"></i>
                                <div>
                                    <h3>Material</h3>
                                    <p>-</p>
                                </div>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-heart"></i>
                                <div>
                                    <h3>Kondisi</h3>
                                    <p>-</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

            </article>
        </div>

        @if($related->count() > 0)
        <!-- Koleksi Terkait -->
        <section class="related-collections">
            <h2 class="section-title"><i class="fas fa-link"></i> Koleksi Terkait</h2>
            <div class="collection-grid">
                @foreach($related as $item)
                <div class="collection-card">
                    <div class="card-image">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">{{ $item->name }}</h3>
                        <div class="card-meta">
                            <span class="card-date">
                                <i class="fas fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}
                            </span>
                            @if($item->category)
                            <span class="card-category">
                                <i class="fas fa-tag"></i> {{ $item->category->name }}
                            </span>
                            @endif
                        </div>
                        <p class="card-description">
                            {{ Str::limit(strip_tags($item->description), 100) }}
                        </p>
                        <a href="{{ route('collections.show', $item->id) }}" class="card-button"><i class="fas fa-info-circle"></i> Lihat Detail</a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
        
    </div>
</main>

<!-- Modal Zoom Gambar -->
<div id="zoomModal" class="zoom-modal">
  <span class="close-modal" id="closeZoom">&times;</span>
  <img class="zoom-modal-content" id="zoomedImg">
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/user/page_collection.js') }}"></script>
@endpush
