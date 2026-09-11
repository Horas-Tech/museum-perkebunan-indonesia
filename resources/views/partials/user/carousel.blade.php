<div class="carousel">
    @forelse($carousels as $index => $carousel)
    @php($carouselWebp = \App\Services\ImageOptimizer::webpPath($carousel->image))
    <div>
        <picture>
            @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($carouselWebp))
            <source srcset="{{ asset('storage/' . $carouselWebp) }}" type="image/webp">
            @endif
            <img src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel {{ $index + 1 }}" @if($index === 0) fetchpriority="high" @endif>
        </picture>
    </div>
    @empty
    <div><img src="{{ asset('images/carousels/Banner.jpg') }}" alt="Banner Default 1" fetchpriority="high"></div>
    <div><img src="{{ asset('images/carousels/Banner Museum.jpeg') }}" alt="Banner Default 2"></div>
    @endforelse
</div>
