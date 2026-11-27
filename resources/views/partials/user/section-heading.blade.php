<div class="m-section-head flex flex-wrap items-end justify-between gap-y-[16px] gap-x-[24px] mb-[32px]">
    <div class="m-section-head__main max-w-[70ch]">
        <h2 class="m-section-head__title m-0 text-text">{{ $title }}</h2>
        <span class="m-section-head__rule block w-[48px] h-[3px] bg-accent rounded-[9999px] mt-[10px]" aria-hidden="true"></span>
        @if(!empty($description))
            <p class="m-section-head__desc mt-[12px] mb-0 text-text-muted text-[1rem]/[1.625rem] max-w-[64ch]">{{ $description }}</p>
        @endif
    </div>
    @if(!empty($linkUrl) && !empty($linkLabel))
        <a href="{{ $linkUrl }}" class="m-section-head__link group inline-flex items-center gap-[8px] text-[0.875rem] font-semibold text-primary py-[8px] px-0 whitespace-nowrap hover:text-primary-dark">
            {{ $linkLabel }} <i class="fas fa-arrow-right [transition:transform_0.22s_ease] group-hover:[transform:translateX(3px)]" aria-hidden="true"></i>
        </a>
    @endif
</div>
