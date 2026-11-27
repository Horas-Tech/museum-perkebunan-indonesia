@if($paginator->total() > 0)
    @php
        $itemLabel = $label ?? 'data';
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $maxVisible = 5;
        $start = max(1, $current - intdiv($maxVisible, 2));
        $end = min($last, $start + $maxVisible - 1);
        if ($end - $start + 1 < $maxVisible) {
            $start = max(1, $end - $maxVisible + 1);
        }
        $admPageBase = 'adm-page-btn min-w-[36px] h-[36px] py-0 px-[10px] rounded-[9px] border text-[0.84rem] font-semibold inline-flex items-center justify-center no-underline cursor-pointer [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)]';
        $admPageLink = $admPageBase . ' border-adm-border bg-adm-surface text-adm-text-secondary hover:bg-adm-primary-soft hover:border-adm-primary-border hover:text-adm-primary-dark';
        $admPageActive = $admPageBase . ' active bg-adm-primary border-adm-primary text-white';
        $admPageDisabled = $admPageBase . ' border-adm-border bg-adm-surface text-adm-text-secondary disabled:opacity-[0.42] disabled:cursor-not-allowed';
    @endphp
    <div class="adm-pagination flex max-768:flex-col items-center max-768:items-start justify-between gap-[14px] flex-wrap mt-[18px] pt-[16px] border-t border-t-adm-border">
        <div class="adm-pagination-info text-[0.84rem] text-adm-text-muted">
            Menampilkan <strong class="text-adm-text font-semibold">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
            dari <strong class="text-adm-text font-semibold">{{ $paginator->total() }}</strong> {{ $itemLabel }}
        </div>

        @if($paginator->hasPages())
            <nav class="adm-pagination-nav inline-flex items-center gap-[6px] flex-wrap" aria-label="Navigasi halaman">
                @if($paginator->onFirstPage())
                    <button type="button" class="{{ $admPageDisabled }}" disabled aria-label="Halaman sebelumnya">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="{{ $admPageLink }}" aria-label="Halaman sebelumnya">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                @if($start > 1)
                    <a href="{{ $paginator->url(1) }}" class="{{ $admPageLink }}">1</a>
                    @if($start > 2)
                        <span class="adm-page-ellipsis py-0 px-[4px] text-adm-text-light text-[0.84rem]" aria-hidden="true">…</span>
                    @endif
                @endif

                @for($i = $start; $i <= $end; $i++)
                    <a href="{{ $paginator->url($i) }}"
                       class="{{ $i === $current ? $admPageActive : $admPageLink }}"
                       @if($i === $current) aria-current="page" @endif>{{ $i }}</a>
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="adm-page-ellipsis py-0 px-[4px] text-adm-text-light text-[0.84rem]" aria-hidden="true">…</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}" class="{{ $admPageLink }}">{{ $last }}</a>
                @endif

                @if($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="{{ $admPageLink }}" aria-label="Halaman berikutnya">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button type="button" class="{{ $admPageDisabled }}" disabled aria-label="Halaman berikutnya">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </nav>
        @endif
    </div>
@endif
