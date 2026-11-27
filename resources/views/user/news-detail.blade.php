@extends('layouts.user')
@section('title', $news->title . ' - Museum Perkebunan Indonesia')

@section('content')
@php
    $paragraphs = preg_split('/\R\s*\R/', trim((string) $news->content)) ?: [];
    $images = $news->images->keyBy('position');
    $subsections = $news->subsections->sortBy('sort_order');
    $midpoint = (int) ceil(count($paragraphs) / 2);
    $galleryItemCls = 'gallery-item m-0 rounded-[12px] overflow-hidden border border-border bg-bg';
    $galleryImgCls = 'w-full aspect-[4/3] object-cover block cursor-zoom-in [transition:transform_0.3s_ease] hover:[transform:scale(1.03)]';
    $galleryCapCls = 'gallery-caption px-[12px] py-[10px] text-[0.75rem] text-text-muted border-t border-t-border';
    $shareBtnCls = 'social-share inline-flex items-center justify-center w-[40px] h-[40px] rounded-[50%] border border-border bg-bg text-primary-dark text-[0.95rem] cursor-pointer [transition:background-color_0.22s_ease,color_0.22s_ease,border-color_0.22s_ease] hover:bg-primary hover:border-primary hover:text-surface';
@endphp

<main class="news-detail pt-[32px] pb-[var(--section-gap)]">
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

        <article class="news-article max-w-[860px] mt-[24px] mx-auto mb-0 bg-surface border border-border rounded-[16px] [box-shadow:var(--shadow-card)] p-[40px] max-640:p-[24px]">
            <div class="news-header pb-[24px] border-b border-b-border">
                @if($news->tags->count() > 0)
                    <div class="news-header__chips mb-[12px]">
                        <span class="m-badge m-badge--primary-soft">{{ $news->tags->first()->name }}</span>
                    </div>
                @endif
                <h1 class="text-[clamp(1.75rem,3.2vw,2.5rem)] leading-[1.22] text-text mt-0 mx-0 mb-[14px]">{{ $news->title }}</h1>
                <div class="news-meta flex flex-wrap gap-y-[8px] gap-x-[18px] text-text-muted text-[0.875rem]">
                    <span class="inline-flex items-center gap-[6px]"><i class="far fa-calendar-alt text-primary" aria-hidden="true"></i> {{ $news->created_at->translatedFormat('d F Y') }}</span>
                    <span class="inline-flex items-center gap-[6px]"><i class="far fa-user text-primary" aria-hidden="true"></i> {{ $news->author }}</span>
                    <span class="inline-flex items-center gap-[6px]"><i class="far fa-eye text-primary" aria-hidden="true"></i> {{ number_format($news->view_count) }} kali dibaca</span>
                </div>
            </div>

            @if(isset($images[1]))
            <figure class="news-hero-image my-[32px] mx-0 rounded-[12px] overflow-hidden border border-border bg-bg">
                <img class="w-full aspect-[16/9] object-cover block" src="{{ asset('storage/' . $images[1]->image) }}" alt="{{ $news->title }}" fetchpriority="high">
                @if($images[1]->caption)
                <figcaption class="image-caption px-[14px] py-[10px] text-[0.875rem] text-text-muted border-t border-t-border">{{ $images[1]->caption }}</figcaption>
                @endif
            </figure>
            @endif

            <div class="news-content m-prose">
                @if($subsections->count() > 0)
                    @foreach($paragraphs as $p)
                    <p>{!! nl2br(e($p)) !!}</p>
                    @endforeach

                    @if(isset($images[2]) || isset($images[3]))
                    <div class="news-gallery grid grid-cols-[repeat(2,minmax(0,1fr))] max-640:grid-cols-1 gap-[16px] my-[32px] mx-0">
                        @if(isset($images[2]))
                        <figure class="{{ $galleryItemCls }}">
                            <img class="{{ $galleryImgCls }}" src="{{ asset('storage/' . $images[2]->image) }}" alt="{{ $images[2]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                            @if($images[2]->caption)<figcaption class="{{ $galleryCapCls }}">{{ $images[2]->caption }}</figcaption>@endif
                        </figure>
                        @endif
                        @if(isset($images[3]))
                        <figure class="{{ $galleryItemCls }}">
                            <img class="{{ $galleryImgCls }}" src="{{ asset('storage/' . $images[3]->image) }}" alt="{{ $images[3]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                            @if($images[3]->caption)<figcaption class="{{ $galleryCapCls }}">{{ $images[3]->caption }}</figcaption>@endif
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
                        <div class="news-gallery grid grid-cols-[repeat(2,minmax(0,1fr))] max-640:grid-cols-1 gap-[16px] my-[32px] mx-0">
                            @if(isset($images[2]))
                            <figure class="{{ $galleryItemCls }}">
                                <img class="{{ $galleryImgCls }}" src="{{ asset('storage/' . $images[2]->image) }}" alt="{{ $images[2]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                                @if($images[2]->caption)<figcaption class="{{ $galleryCapCls }}">{{ $images[2]->caption }}</figcaption>@endif
                            </figure>
                            @endif
                            @if(isset($images[3]))
                            <figure class="{{ $galleryItemCls }}">
                                <img class="{{ $galleryImgCls }}" src="{{ asset('storage/' . $images[3]->image) }}" alt="{{ $images[3]->caption ?? 'Dokumentasi ' . $news->title }}" loading="lazy" decoding="async">
                                @if($images[3]->caption)<figcaption class="{{ $galleryCapCls }}">{{ $images[3]->caption }}</figcaption>@endif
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

            <div class="news-article__footer mt-[40px] pt-[24px] border-t border-t-border flex flex-col gap-[24px]">
                @if($news->tags->count() > 0)
                <div class="news-tags flex flex-wrap items-center gap-y-[10px] gap-x-[14px]">
                    <span class="news-tags__label text-[0.875rem] font-semibold text-text inline-flex items-center gap-[6px]"><i class="fas fa-tags text-primary" aria-hidden="true"></i> Topik:</span>
                    <div class="m-chip-bar">
                        @foreach($news->tags as $tag)
                        <a href="{{ route('news.index', ['tag' => $tag->slug]) }}" class="m-filter-chip">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="news-share flex flex-wrap items-center gap-y-[10px] gap-x-[14px]">
                    <span class="news-share__label text-[0.875rem] font-semibold text-text inline-flex items-center gap-[6px]">Bagikan artikel:</span>
                    <div class="news-share__buttons inline-flex items-center gap-[8px]">
                        <button type="button" onclick="shareNews('whatsapp')" class="{{ $shareBtnCls }}" aria-label="Bagikan ke WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareNews('facebook')" class="{{ $shareBtnCls }}" aria-label="Bagikan ke Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareNews('twitter')" class="{{ $shareBtnCls }}" aria-label="Bagikan ke X/Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareNews('linkedin')" class="{{ $shareBtnCls }}" aria-label="Bagikan ke LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
        </article>

        @if($related->count() > 0)
        <section class="related-news mt-[var(--section-gap)]">
            @include('partials.user.section-heading', [
                'title' => 'Berita Terkait',
                'description' => 'Artikel dan kabar lain dengan topik serupa dari Museum Perkebunan Indonesia.',
                'linkUrl' => route('news.index'),
                'linkLabel' => 'Lihat semua berita',
            ])

            <div class="related-news-grid grid grid-cols-[repeat(3,minmax(0,1fr))] max-992:grid-cols-[repeat(2,minmax(0,1fr))] max-640:grid-cols-1 gap-[24px]">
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
