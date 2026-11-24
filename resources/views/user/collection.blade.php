@extends('layouts.user')
@section('title', 'Koleksi - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-collection.css')
@endpush

@section('content')
@include('partials.user.carousel')

<section class="collection-section">
    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('collections.index') }}" class="search-container" style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:center; max-width:900px; margin:0 auto 24px;">
        <div style="position:relative; flex:1 1 280px;">
            <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Cari koleksi..." style="width:100%;">
            <i class="fas fa-search search-icon"></i>
        </div>
        @if(isset($categories) && $categories->count() > 0)
        <select name="category" class="collection-filter-select" aria-label="Filter Kategori" style="padding:12px 16px; border-radius:30px; border:1px solid #d0d7de; background:#fff; color:#333; font-family:inherit; font-size:0.95rem; cursor:pointer;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        @endif
        <select name="sort" class="collection-filter-select" aria-label="Urutkan Koleksi" style="padding:12px 16px; border-radius:30px; border:1px solid #d0d7de; background:#fff; color:#333; font-family:inherit; font-size:0.95rem; cursor:pointer;">
            <option value="newest" {{ ($sort ?? request('sort', 'newest')) === 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option value="popular" {{ ($sort ?? request('sort')) === 'popular' ? 'selected' : '' }}>Terpopuler</option>
        </select>
    </form>
    
    <div class="section-header">
        <h2>Koleksi Museum</h2>
        <p>Jelajahi kekayaan budaya dan sejarah dalam koleksi kami</p>
    </div>
    
    <div class="collection-container">
        <div class="collection-grid">
            @forelse($collections as $collection)
            <div class="collection-card">
                @if($loop->first && request('page', 1) == 1 && !request('search') && !request('category') && ($sort ?? request('sort', 'newest')) === 'newest')
                <div class="card-badge">Baru</div>
                @endif
                <div class="image-container">
                    <img src="{{ asset('storage/' . $collection->image) }}" alt="{{ $collection->name }}" class="collection-image" loading="lazy" decoding="async">
                </div>
                <div class="collection-details">
                    <h3 class="collection-name">{{ $collection->name }}</h3>
                    <div class="collection-meta">
                        <span class="collection-date"><i class="far fa-calendar-alt"></i> {{ $collection->created_at->translatedFormat('d F Y') }}</span>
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
@vite('resources/js/musperin-user-collection.js')
@endpush
