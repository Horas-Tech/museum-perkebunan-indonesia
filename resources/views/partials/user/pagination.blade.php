@if ($paginator->hasPages())
<nav class="pagination-container" aria-label="Navigasi halaman">
    @if ($paginator->onFirstPage())
        <button type="button" class="pagination-button prev-next" disabled aria-label="Halaman sebelumnya">
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
            <span>Sebelumnya</span>
        </button>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="pagination-button prev-next" rel="prev" aria-label="Halaman sebelumnya">
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
            <span>Sebelumnya</span>
        </a>
    @endif

    <div class="page-numbers">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="ellipsis" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button type="button" class="pagination-button active" aria-current="page">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="pagination-button">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="pagination-button prev-next" rel="next" aria-label="Halaman selanjutnya">
            <span>Selanjutnya</span>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </a>
    @else
        <button type="button" class="pagination-button prev-next" disabled aria-label="Halaman selanjutnya">
            <span>Selanjutnya</span>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </button>
    @endif
</nav>
@endif
