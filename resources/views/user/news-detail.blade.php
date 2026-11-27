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

<main class="news-detail">
    <div class="m-container">
        <nav aria-label="Breadcrumb">
            <ol class="m-breadcrumb flex flex-wrap items-center gap-[8px] mt-0 mb-[12px] p-0 list-none text-[0.875rem]/[1.25rem] text-text-muted">
                <li><a href="{{ route('home') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Beranda</a></li>
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li><a href="{{ route('news.index') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Berita</a></li>
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li class="m-breadcrumb__current text-text font-medium" aria-current="page">{{ Str::limit($news->title, 55) }}</li>
            </ol>
        </nav>

        <article class="news-article">
            <div class="news-header">
                @if($news->tags->count() > 0)
                    <div class="news-header__chips">
                        <span class="m-badge m-badge--primary-soft">{{ $news->tags->first()->name }}</span>
                    </div>
                @endif
                <h1>{{ $news->title }}</h1>
                <div class="news-meta">
                    <span><i class="far fa-calendar-alt" aria-hidden="true"></i> {{ $news->created_at->translatedFormat('d F Y') }}</span>
                    <span><i class="far fa-user" aria-hidden="true"></i> {{ $news->author }}</span>
                    <span><i class="far fa-eye" aria-hidden="true"></i> {{ number_format($news->view_count) }} kali dibaca</span>
                </div>
            </div>

            @if(isset($images[1]))
            <figure class="news-hero-image">
                <img src="{{ asset('storage/' . $images[1]->image) }}" alt="{{ $news->title }}" fetchpriority="high">
                @if($images[1]->caption)
                <figcaption class="image-caption">{{ $images[1]->caption }}</figcaption>
                @endif
            </figure>
            @endif

            <div class="news-content m-prose">
                @if($subsections->count() > 0)
                    @foreach($paragraphs as $p)
                    <p>{!! nl2br(e($p)) !!}</p>
                    @endforeach

                    @if(isset($images[2]) || isset($images[3]))
                    <div class="news-gallery">
                        @if(isset($images[2]))
                        <figure class="gallery-item">
                            <img src="{{ asset('storage/' . $images[2]->image) }}" alt="{{ $images[2]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                            @if($images[2]->caption)<figcaption class="gallery-caption">{{ $images[2]->caption }}</figcaption>@endif
                        </figure>
                        @endif
                        @if(isset($images[3]))
                        <figure class="gallery-item">
                            <img src="{{ asset('storage/' . $images[3]->image) }}" alt="{{ $images[3]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                            @if($images[3]->caption)<figcaption class="gallery-caption">{{ $images[3]->caption }}</figcaption>@endif
                        </figure>
                        @endif
                    </div>
                    @endif

                    @foreach($subsections as $sub)
                    <h2>{{ $sub->title }}</h2>
                    @foreach(preg_split('/\R\s*\R/', trim((string) $sub->content)) ?: [] as $sp)
                    <p>{!! nl2br(e($sp)) !!}</p>
                    @endforeach
                    @endforeach
                @else
                    @foreach($paragraphs as $index => $p)
                        <p>{!! nl2br(e($p)) !!}</p>
                        @if($index + 1 === $midpoint && (isset($images[2]) || isset($images[3])))
                        <div class="news-gallery">
                            @if(isset($images[2]))
                            <figure class="gallery-item">
                                <img src="{{ asset('storage/' . $images[2]->image) }}" alt="{{ $images[2]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                                @if($images[2]->caption)<figcaption class="gallery-caption">{{ $images[2]->caption }}</figcaption>@endif
                            </figure>
                            @endif
                            @if(isset($images[3]))
                            <figure class="gallery-item">
                                <img src="{{ asset('storage/' . $images[3]->image) }}" alt="{{ $images[3]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                                @if($images[3]->caption)<figcaption class="gallery-caption">{{ $images[3]->caption }}</figcaption>@endif
                            </figure>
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

            <div class="news-article__footer">
                @if($news->tags->count() > 0)
                <div class="news-tags">
                    <span class="news-tags__label"><i class="fas fa-tags" aria-hidden="true"></i> Topik:</span>
                    <div class="m-chip-bar">
                        @foreach($news->tags as $tag)
                        <a href="{{ route('news.index', ['tag' => $tag->slug]) }}" class="m-filter-chip">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="news-share">
                    <span class="news-share__label">Bagikan artikel:</span>
                    <div class="news-share__buttons">
                        <button type="button" onclick="shareNews('whatsapp')" class="social-share" aria-label="Bagikan ke WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareNews('facebook')" class="social-share" aria-label="Bagikan ke Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareNews('twitter')" class="social-share" aria-label="Bagikan ke X/Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareNews('linkedin')" class="social-share" aria-label="Bagikan ke LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
        </article>

        @if($related->count() > 0)
        <section class="related-news">
            @include('partials.user.section-heading', [
                'title' => 'Berita Terkait',
                'description' => 'Artikel dan kabar lain dengan topik serupa dari Museum Perkebunan Indonesia.',
                'linkUrl' => route('news.index'),
                'linkLabel' => 'Lihat semua berita',
            ])

            <div class="related-news-grid">
                @foreach($related as $item)
                @php($img = $item->images->where('position', 1)->first())
                <article class="m-card news-card">
                    <div class="m-card__media">
                        <img src="{{ $img ? asset('storage/' . $img->image) : asset('images/layouts/no-image.png') }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                    </div>
                    <div class="m-card__body">
                        <div class="m-card__meta">
                            @if($item->tags->count() > 0)
                                <span class="m-badge m-badge--primary-soft">{{ $item->tags->first()->name }}</span>
                            @endif
                            <span class="m-card__meta-item">
                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <h3 class="m-card__title">{{ $item->title }}</h3>
                        <p class="m-card__desc">{{ strip_tags($item->content) }}</p>
                        <div class="m-card__footer">
                            <a href="{{ route('news.show', $item->slug) }}" class="m-card__link m-card__link--stretched">
                                Baca selengkapnya <i class="fas fa-arrow-right" aria-hidden="true"></i>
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

    fetch('{{ route("news.share", $news->slug) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        const shareCountEl = document.getElementById('share-count');
        if (data.success && shareCountEl) {
            shareCountEl.textContent = data.new_count;
        }
    })
    .catch(() => {});
}
</script>
@vite('resources/js/musperin-user-news-detail.js')
@endpush
