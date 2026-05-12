@if ($paginator->hasPages())
<div class="pagination-container">
    {{-- Previous Page Button --}}
    @if ($paginator->onFirstPage())
    <button class="pagination-button prev-next" disabled>
        <i class="fas fa-chevron-left"></i>
        <span>Sebelumnya</span>
    </button>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" class="pagination-button prev-next" style="text-decoration:none;">
        <i class="fas fa-chevron-left"></i>
        <span>Sebelumnya</span>
    </a>
    @endif

    <div class="page-numbers">
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="ellipsis">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button class="pagination-button active">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="pagination-button" style="text-decoration:none;">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>

    {{-- Next Page Button --}}
    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="pagination-button prev-next" style="text-decoration:none;">
        <span>Selanjutnya</span>
        <i class="fas fa-chevron-right"></i>
    </a>
    @else
    <button class="pagination-button prev-next" disabled>
        <span>Selanjutnya</span>
        <i class="fas fa-chevron-right"></i>
    </button>
    @endif
</div>
@endif
