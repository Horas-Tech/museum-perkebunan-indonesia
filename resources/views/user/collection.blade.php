@extends('layouts.user')
@section('title', 'Koleksi - Museum Perkebunan Indonesia')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/caraousel.css') }}">
<link rel="stylesheet" href="{{ asset('css/user/collection.css') }}">
@endpush

@section('content')
<div class="carousel">
    @forelse($carousels as $index => $carousel)
    <div><img src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel {{ $index + 1 }}"></div>
    @empty
    <div><img src="{{ asset('images/carousels/Banner.jpg') }}" alt="Banner Default 1"></div>
    <div><img src="{{ asset('images/carousels/Banner Museum.jpeg') }}" alt="Banner Default 2"></div>
    @endforelse
</div>

<section class="collection-section">
    <!-- Search Bar -->
    <form method="GET" action="{{ route('collections.index') }}" class="search-container">
        <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Cari koleksi...">
        <i class="fas fa-search search-icon"></i>
    </form>
    
    <div class="section-header">
        <h2>Koleksi Museum</h2>
        <p>Jelajahi kekayaan budaya dan sejarah dalam koleksi kami</p>
    </div>
    
    <div class="collection-container">
        <div class="collection-grid">
            @forelse($collections as $collection)
            <div class="collection-card">
                @if($loop->first && request('page', 1) == 1 && !request('search'))
                <div class="card-badge">Baru</div>
                @endif
                <div class="image-container">
                    <img src="{{ asset('storage/' . $collection->image) }}" alt="{{ $collection->name }}" class="collection-image">
                </div>
                <div class="collection-details">
                    <h3 class="collection-name">{{ $collection->name }}</h3>
                    <div class="collection-meta">
                        <span class="collection-date"><i class="far fa-calendar-alt"></i> {{ $collection->created_at->format('d F Y') }}</span>
                        @if($collection->category)
                        <span class="collection-category"><i class="fas fa-tag"></i> {{ $collection->category->name }}</span>
                        @endif
                    </div>
                    <p class="collection-desc">{{ Str::limit(strip_tags($collection->description), 120) }}</p>
                    <button class="cek-button" onclick="window.location.href='{{ route('collections.show', $collection->id) }}'">Lihat Detail Koleksi<i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                <p>Belum ada koleksi yang tersedia atau ditemukan.</p>
            </div>
            @endforelse
        </div>
        
        {{ $collections->appends(request()->query())->links('partials.user.pagination') }}
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/user/collection.js') }}"></script>
@endpush
