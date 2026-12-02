@php
    $pgBtnBase = 'pagination-button inline-flex items-center justify-center gap-[6px] min-w-[40px] min-h-[40px] px-[14px] py-[8px] max-768:min-w-[34px] max-768:min-h-[34px] max-768:px-[10px] max-768:py-[6px] max-480:min-w-[32px] max-480:min-h-[32px] max-480:px-[8px] max-480:py-[5px] rounded-[8px] border font-body text-[0.875rem] max-768:text-[0.78rem] max-480:text-[0.74rem] font-semibold no-underline [transition:all_0.22s_ease]';
    $pgLinkCls = $pgBtnBase . ' border-border bg-surface text-text cursor-pointer hover:border-primary hover:bg-primary-soft hover:text-primary-dark';
    $pgActiveCls = $pgBtnBase . ' active bg-primary border-primary text-surface cursor-default';
    $pgDisabledCls = $pgBtnBase . ' border-border bg-surface text-text cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed';
@endphp
@if ($paginator->hasPages())
<nav class="pagination-container flex flex-wrap items-center justify-center gap-[8px] mt-[40px] max-768:gap-[5px] max-768:mt-[24px] max-480:gap-[4px] max-480:mt-[18px]" aria-label="Navigasi halaman">
    @if ($paginator->onFirstPage())
        <button type="button" class="{{ $pgDisabledCls }} prev-next" disabled aria-label="Halaman sebelumnya">
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
            <span class="max-768:hidden">Sebelumnya</span>
        </button>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="{{ $pgLinkCls }} prev-next" rel="prev" aria-label="Halaman sebelumnya">
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
            <span class="max-768:hidden">Sebelumnya</span>
        </a>
    @endif

    <div class="page-numbers inline-flex flex-wrap items-center gap-[6px] max-768:gap-[4px] max-480:gap-[3px]">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="ellipsis px-[6px] max-768:px-[3px] py-0 text-text-muted max-768:text-[0.78rem] font-semibold" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button type="button" class="{{ $pgActiveCls }}" aria-current="page">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="{{ $pgLinkCls }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="{{ $pgLinkCls }} prev-next" rel="next" aria-label="Halaman selanjutnya">
            <span class="max-768:hidden">Selanjutnya</span>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </a>
    @else
        <button type="button" class="{{ $pgDisabledCls }} prev-next" disabled aria-label="Halaman selanjutnya">
            <span class="max-768:hidden">Selanjutnya</span>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </button>
    @endif
</nav>
@endif
