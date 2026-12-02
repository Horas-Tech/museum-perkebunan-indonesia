@if($carousels->isNotEmpty())
<section class="home-banners py-[40px] max-768:py-[16px] max-480:py-[12px]" aria-label="Banner Museum Perkebunan Indonesia">
    <div class="m-container">
        <div class="banner-carousel group relative rounded-[16px] overflow-hidden [box-shadow:var(--shadow-card)] [touch-action:pan-y_pinch-zoom]" data-banner-carousel role="region" aria-roledescription="carousel" aria-label="Banner museum">
            <div class="banner-carousel__stage relative w-full aspect-[5/1] max-768:aspect-[3/1] max-768:min-h-[115px] max-480:min-h-[105px] overflow-hidden bg-primary-soft">
                @foreach($carousels as $index => $carousel)
                    @php
                        $bannerAlt = trim(strip_tags($carousel->title ?? ''))
                            ?: trim(strip_tags($carousel->judul ?? ''))
                            ?: 'Banner Museum Perkebunan Indonesia';
                    @endphp
                    <div class="absolute inset-0 block opacity-100 visible [transition:opacity_0.45s_ease,visibility_0.45s_ease] z-[1] [&[hidden]]:block [&[hidden]]:opacity-0 [&[hidden]]:invisible [&[hidden]]:pointer-events-none [&[hidden]]:z-0" data-banner-slide role="group" aria-roledescription="slide" aria-label="Banner {{ $index + 1 }} dari {{ $carousels->count() }}" @if($index !== 0) hidden @endif>
                        <picture>
                            @include('partials.webp-source', ['path' => $carousel->image])
                            <img class="block w-full h-full object-cover object-center" src="{{ asset('storage/' . $carousel->image) }}" alt="{{ $bannerAlt }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" decoding="async" draggable="false">
                        </picture>
                    </div>
                @endforeach

                @if($carousels->count() > 1)
                    @php($bannerArrowCls = 'banner-carousel__arrow absolute top-[50%] [transform:translateY(-50%)] z-[3] inline-flex items-center justify-center w-[40px] h-[40px] max-768:w-[32px] max-768:h-[32px] max-768:text-[0.8rem] p-0 [border:0] rounded-[50%] bg-[rgba(255,255,255,0.85)] text-primary [box-shadow:0_2px_8px_rgba(31,41,55,0.22)] cursor-pointer opacity-0 max-768:opacity-100 group-hover:opacity-100 group-focus-within:opacity-100 [transition:opacity_0.22s_ease,background-color_0.22s_ease,color_0.22s_ease,transform_0.22s_ease] hover:bg-surface hover:text-primary-dark hover:[transform:translateY(-50%)_scale(1.06)] focus-visible:outline-offset-[2px]')
                    <button type="button" class="{{ $bannerArrowCls }} banner-carousel__arrow--prev left-[16px] max-768:left-[8px]" data-banner-prev aria-label="Banner sebelumnya">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="{{ $bannerArrowCls }} banner-carousel__arrow--next right-[16px] max-768:right-[8px]" data-banner-next aria-label="Banner berikutnya">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>

                    <div class="banner-carousel__dots absolute left-[50%] bottom-[12px] max-768:bottom-[6px] [transform:translateX(-50%)] z-[3] inline-flex items-center justify-center gap-[8px] max-768:gap-[4px] p-0" role="group" aria-label="Pilih banner">
                        @foreach($carousels as $index => $carousel)
                            <button type="button" class="banner-carousel__dot inline-flex items-center justify-center min-w-[20px] min-h-[24px] max-768:min-w-[16px] max-768:min-h-[20px] p-0 [border:0] rounded-[9999px] bg-transparent cursor-pointer before:content-[''] before:block before:w-[10px] before:h-[8px] max-768:before:w-[7px] max-768:before:h-[6px] before:rounded-[9999px] before:bg-[rgba(255,255,255,0.65)] before:[box-shadow:0_1px_4px_rgba(0,0,0,0.45)] before:[transition:width_0.25s_ease,background-color_0.25s_ease] hover:before:bg-[rgba(255,255,255,0.9)] aria-[current=true]:before:w-[28px] max-768:aria-[current=true]:before:w-[20px] aria-[current=true]:before:bg-surface aria-[current=true]:before:[box-shadow:0_2px_6px_rgba(0,0,0,0.55)]" data-banner-dot="{{ $index }}" aria-label="Tampilkan banner {{ $index + 1 }} dari {{ $carousels->count() }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
