@if ($paginator->total() > 0)
    <nav class="sbc-pagination d-flex justify-content-between align-items-center flex-wrap gap-3" aria-label="Pagination">
        <div class="sbc-pagination-summary text-muted small">
            Showing
            <span class="fw-medium text-dark">{{ $paginator->firstItem() }}</span>
            to
            <span class="fw-medium text-dark">{{ $paginator->lastItem() }}</span>
            of
            <span class="fw-medium text-dark">{{ number_format($paginator->total()) }}</span>
            records
        </div>

        @if ($paginator->hasPages())
            <ul class="pagination pagination-sm mb-0">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <span class="page-link"><i class="bi bi-chevron-left"></i><span class="d-none d-sm-inline ms-1">Previous</span></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                            <i class="bi bi-chevron-left"></i><span class="d-none d-sm-inline ms-1">Previous</span>
                        </a>
                    </li>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><span class="page-link sbc-pagination-ellipsis">{{ $element }}</span></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                            <span class="d-none d-sm-inline me-1">Next</span><i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <span class="page-link"><span class="d-none d-sm-inline me-1">Next</span><i class="bi bi-chevron-right"></i></span>
                    </li>
                @endif
            </ul>
        @endif
    </nav>
@endif
