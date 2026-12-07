@if ($paginator->hasPages())
    <nav class="pagination-bar" role="navigation" aria-label="Pagination Navigation">
        <span class="text-small text-muted">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
        </span>

        <ul class="pagination-list">
            @if ($paginator->onFirstPage())
                <li><span class="page-link is-disabled" aria-disabled="true">&laquo; Prev</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="page-link" rel="prev">&laquo; Prev</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-link is-disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="page-link is-active" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="page-link">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="page-link" rel="next">Next &raquo;</a></li>
            @else
                <li><span class="page-link is-disabled" aria-disabled="true">Next &raquo;</span></li>
            @endif
        </ul>
    </nav>
@endif
