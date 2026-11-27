@if($carousels->isNotEmpty())
<section class="home-banners" aria-label="Banner Museum Perkebunan Indonesia">
    <div class="m-container">
        <div class="banner-carousel" data-banner-carousel role="region" aria-roledescription="carousel" aria-label="Banner museum">
            <div class="banner-carousel__stage">
                @foreach($carousels as $index => $carousel)
                    @php
                        $bannerAlt = trim(strip_tags($carousel->title ?? ''))
                            ?: trim(strip_tags($carousel->judul ?? ''))
                            ?: 'Banner Museum Perkebunan Indonesia';
                    @endphp
                    <div data-banner-slide role="group" aria-roledescription="slide" aria-label="Banner {{ $index + 1 }} dari {{ $carousels->count() }}" @if($index !== 0) hidden @endif>
                        <img src="{{ asset('storage/' . $carousel->image) }}" alt="{{ $bannerAlt }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" decoding="async" draggable="false">
                    </div>
                @endforeach

                @if($carousels->count() > 1)
                    <button type="button" class="banner-carousel__arrow banner-carousel__arrow--prev" data-banner-prev aria-label="Banner sebelumnya">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="banner-carousel__arrow banner-carousel__arrow--next" data-banner-next aria-label="Banner berikutnya">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>

                    <div class="banner-carousel__dots" role="group" aria-label="Pilih banner">
                        @foreach($carousels as $index => $carousel)
                            <button type="button" class="banner-carousel__dot" data-banner-dot="{{ $index }}" aria-label="Tampilkan banner {{ $index + 1 }} dari {{ $carousels->count() }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
