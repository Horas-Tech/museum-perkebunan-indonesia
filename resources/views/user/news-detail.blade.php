@extends('layouts.user')
@section('title', $news->title . ' - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-news-detail.css')
@endpush

@section('content')
@php
    $paragraphs = preg_split('/\R\s*\R/', trim((string) $news->content)) ?: [];
    $images = $news->images->keyBy('position');
    $subsections = $news->subsections->sortBy('sort_order');
    $midpoint = (int) ceil(count($paragraphs) / 2);
@endphp

<!-- Bagian Utama Berita -->
<main class="news-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a> <i class="fas fa-chevron-right"></i>
        <a href="{{ route('news.index') }}"><i class="fas fa-newspaper"></i> Berita</a> <i class="fas fa-chevron-right"></i>
        <span>{{ Str::limit($news->title, 50) }}</span>
    </div>

    <!-- Konten Berita Utama -->
    <article class="news-article">
        <div class="news-header">
            <h1>{{ $news->title }}</h1>
            <div class="news-meta">
                <span><i class="far fa-calendar"></i> {{ $news->created_at->translatedFormat('d F Y') }}</span>
                <span><i class="far fa-user"></i> {{ $news->author }}</span>
                @if($news->tags->count() > 0)
                <span><i class="far fa-folder"></i> {{ $news->tags->first()->name }}</span>
                @endif
                <span><i class="far fa-eye"></i> {{ number_format($news->view_count) }} views</span>
            </div>
        </div>
        
        @if(isset($images[1]))
        <div class="news-image">
            <img src="{{ asset('storage/' . $images[1]->image) }}" alt="{{ $news->title }}">
            @if($images[1]->caption)
            <div class="image-caption">{{ $images[1]->caption }}</div>
            @endif
        </div>
        @endif
        
        <div class="news-content">
            @if($subsections->count() > 0)
                {{-- Render all opening paragraphs --}}
                @foreach($paragraphs as $p)
                <p>{!! nl2br(e($p)) !!}</p>
                @endforeach

                {{-- Gallery images before subsections --}}
                @if(isset($images[2]) || isset($images[3]))
                <div class="news-gallery">
                    @if(isset($images[2]))
                    <div class="gallery-item">
                        <img src="{{ asset('storage/' . $images[2]->image) }}" alt="Gambar 2" loading="lazy" decoding="async">
                        @if($images[2]->caption)<div class="gallery-caption">{{ $images[2]->caption }}</div>@endif
                    </div>
                    @endif
                    @if(isset($images[3]))
                    <div class="gallery-item">
                        <img src="{{ asset('storage/' . $images[3]->image) }}" alt="Gambar 3" loading="lazy" decoding="async">
                        @if($images[3]->caption)<div class="gallery-caption">{{ $images[3]->caption }}</div>@endif
                    </div>
                    @endif
                </div>
                @endif

                {{-- Subsections --}}
                @foreach($subsections as $sub)
                <h2>{{ $sub->title }}</h2>
                @foreach(preg_split('/\R\s*\R/', trim((string) $sub->content)) ?: [] as $sp)
                <p>{!! nl2br(e($sp)) !!}</p>
                @endforeach
                @endforeach
            @else
                {{-- No subsections: interleave images in content --}}
                @foreach($paragraphs as $index => $p)
                    <p>{!! nl2br(e($p)) !!}</p>
                    @if($index + 1 === $midpoint && (isset($images[2]) || isset($images[3])))
                    <div class="news-gallery">
                        @if(isset($images[2]))
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $images[2]->image) }}" alt="Gambar 2" loading="lazy" decoding="async">
                            @if($images[2]->caption)<div class="gallery-caption">{{ $images[2]->caption }}</div>@endif
                        </div>
                        @endif
                        @if(isset($images[3]))
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $images[3]->image) }}" alt="Gambar 3" loading="lazy" decoding="async">
                            @if($images[3]->caption)<div class="gallery-caption">{{ $images[3]->caption }}</div>@endif
                        </div>
                        @endif
                    </div>
                    @endif
                @endforeach
            @endif

            @if($news->quote)
            <blockquote>
                "{{ $news->quote }}"
            </blockquote>
            @endif
        </div>
        
        @if($news->tags->count() > 0)
        <div class="news-tags">
            <span><i class="fas fa-tags"></i> Tags:</span>
            @foreach($news->tags as $tag)
            <a href="{{ route('news.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
            @endforeach
        </div>
        @endif
        
        <div class="news-share">
            <span>Bagikan artikel ini (<span id="share-count">{{ $news->share_count }}</span>x):</span>
            <a href="javascript:void(0)" onclick="shareNews('facebook')" class="social-share facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="javascript:void(0)" onclick="shareNews('twitter')" class="social-share twitter"><i class="fab fa-twitter"></i></a>
            <a href="javascript:void(0)" onclick="shareNews('linkedin')" class="social-share linkedin"><i class="fab fa-linkedin-in"></i></a>
            <a href="javascript:void(0)" onclick="shareNews('whatsapp')" class="social-share whatsapp"><i class="fab fa-whatsapp"></i></a>
        </div>
    </article>
    
    @if($related->count() > 0)
    <!-- Berita Terkait -->
    <section class="related-news">
        <h2><i class="fas fa-newspaper"></i> Berita Terkait</h2>
        <div class="related-news-grid">
            @foreach($related as $item)
            <div class="news-card">
                <div class="news-image">
                    @php $img = $item->images->where('position', 1)->first(); @endphp
                    <img src="{{ $img ? asset('storage/' . $img->image) : asset('images/layouts/no-image.png') }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                    <div class="news-date">{{ $item->created_at->translatedFormat('d M Y') }}</div>
                </div>
                <div class="news-content">
                    @if($item->tags->count() > 0)
                    <span class="news-category">{{ $item->tags->first()->name }}</span>
                    @endif
                    <h3 class="news-title">{{ $item->title }}</h3>
                    <p class="news-excerpt">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                    <a href="{{ route('news.show', $item->slug) }}" class="news-read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</main>
@endsection

@push('scripts')
<script>
function shareNews(platform) {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(@js($news->title));
    let shareUrl = '';

    switch(platform) {
        case 'whatsapp': shareUrl = `https://wa.me/?text=${title}%20${url}`; break;
        case 'facebook': shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`; break;
        case 'twitter': shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`; break;
        case 'linkedin': shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`; break;
    }

    window.open(shareUrl, '_blank', 'noopener,noreferrer');

    // AJAX increment share count
    fetch('{{ route("news.share", $news->slug) }}', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('share-count').textContent = data.new_count;
        }
    });
}
</script>
@vite('resources/js/musperin-user-news-detail.js')
@endpush
