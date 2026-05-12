@extends('layouts.user')
@section('title', 'Berita - Museum Perkebunan Indonesia')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/caraousel.css') }}">
<link rel="stylesheet" href="{{ asset('css/user/news.css') }}">
@endpush

@section('content')
<!-- Carousel -->
<div class="carousel">
    @forelse($carousels as $index => $carousel)
    <div><img src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel {{ $index + 1 }}"></div>
    @empty
    <div><img src="{{ asset('images/carousels/Banner.jpg') }}" alt="Banner Default 1"></div>
    <div><img src="{{ asset('images/carousels/Banner Museum.jpeg') }}" alt="Banner Default 2"></div>
    @endforelse
</div>

<section class="news-section">
    <form method="GET" action="{{ route('news.index') }}" class="search-container">
        <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Cari berita...">
        <span class="search-icon">
            <i class="fas fa-search"></i>
        </span>
        @if(request('tag'))
        <input type="hidden" name="tag" value="{{ request('tag') }}">
        @endif
    </form>

    <div class="section-header">
        <h1>Berita Terbaru</h1>
        <p>Ikuti perkembangan terbaru dan kegiatan menarik di Museum Perkebunan Indonesia</p>
    </div>

    <div class="news-container">
        @forelse($news as $item)
        <div class="news-card">
            <div class="news-image">
                @php $heroImage = $item->images->where('position', 1)->first(); @endphp
                <img src="{{ $heroImage ? asset('storage/' . $heroImage->image) : asset('images/layouts/no-image.png') }}" alt="{{ $item->title }}">
                <div class="news-date">{{ $item->created_at->format('d M Y') }}</div>
            </div>
            <div class="news-content">
                @if($item->tags->count() > 0)
                <span class="news-category">{{ $item->tags->first()->name }}</span>
                @endif
                <h3 class="news-title">{{ $item->title }}</h3>
                <p class="news-excerpt">{{ Str::limit(strip_tags($item->content), 150) }}</p>
                <a href="{{ route('news.show', $item->slug) }}" class="news-read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
            <p>Belum ada berita yang tersedia.</p>
        </div>
        @endforelse
    </div>
    
    {{ $news->appends(request()->query())->links('partials.user.pagination') }}
</section>
@endsection

@push('scripts')
@endpush
