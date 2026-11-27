<div class="m-section-head">
    <div class="m-section-head__main">
        <h2 class="m-section-head__title">{{ $title }}</h2>
        <span class="m-section-head__rule" aria-hidden="true"></span>
        @if(!empty($description))
            <p class="m-section-head__desc">{{ $description }}</p>
        @endif
    </div>
    @if(!empty($linkUrl) && !empty($linkLabel))
        <a href="{{ $linkUrl }}" class="m-section-head__link">
            {{ $linkLabel }} <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    @endif
</div>
