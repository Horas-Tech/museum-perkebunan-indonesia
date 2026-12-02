<div class="m-section-head flex flex-wrap items-end justify-between gap-y-[16px] gap-x-[24px] mb-[32px] max-768:gap-y-[8px] max-768:mb-[18px] max-480:mb-[14px]">
    <div class="m-section-head__main max-w-[70ch]">
        <h2 class="m-section-head__title m-0 text-text">{{ $title }}</h2>
        <span class="m-section-head__rule block w-[48px] max-768:w-[36px] h-[3px] bg-accent rounded-[9999px] mt-[10px] max-768:mt-[6px]" aria-hidden="true"></span>
        @if(!empty($description))
            <p class="m-section-head__desc mt-[12px] max-768:mt-[8px] mb-0 text-text-muted text-[1rem]/[1.625rem] max-768:text-[0.85rem]/[1.5] max-480:text-[0.8rem]/[1.45] max-w-[64ch]">{{ $description }}</p>
        @endif
    </div>
    @if(!empty($linkUrl) && !empty($linkLabel))
        <a href="{{ $linkUrl }}" class="m-section-head__link group inline-flex items-center gap-[8px] max-768:gap-[6px] text-[0.875rem] max-768:text-[0.78rem] max-480:text-[0.75rem] font-semibold text-primary py-[8px] max-768:py-[4px] px-0 whitespace-nowrap hover:text-primary-dark">
            {{ $linkLabel }} <i class="fas fa-arrow-right [transition:transform_0.22s_ease] group-hover:[transform:translateX(3px)]" aria-hidden="true"></i>
        </a>
    @endif
</div>
