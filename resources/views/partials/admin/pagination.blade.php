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
    @endphp
    <div class="adm-pagination">
        <div class="adm-pagination-info">
            Menampilkan <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
            dari <strong>{{ $paginator->total() }}</strong> {{ $itemLabel }}
        </div>

        @if($paginator->hasPages())
            <nav class="adm-pagination-nav" aria-label="Navigasi halaman">
                @if($paginator->onFirstPage())
                    <button type="button" class="adm-page-btn" disabled aria-label="Halaman sebelumnya">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="adm-page-btn" aria-label="Halaman sebelumnya">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                @if($start > 1)
                    <a href="{{ $paginator->url(1) }}" class="adm-page-btn">1</a>
                    @if($start > 2)
                        <span class="adm-page-ellipsis" aria-hidden="true">…</span>
                    @endif
                @endif

                @for($i = $start; $i <= $end; $i++)
                    <a href="{{ $paginator->url($i) }}"
                       class="adm-page-btn {{ $i === $current ? 'active' : '' }}"
                       @if($i === $current) aria-current="page" @endif>{{ $i }}</a>
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="adm-page-ellipsis" aria-hidden="true">…</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}" class="adm-page-btn">{{ $last }}</a>
                @endif

                @if($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="adm-page-btn" aria-label="Halaman berikutnya">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button type="button" class="adm-page-btn" disabled aria-label="Halaman berikutnya">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </nav>
        @endif
    </div>
@endif
