<!-- partial_downloadable_paginatior.blade.php -->
{{-- @if ($resourceData->hasPages())
    <ul class="pagination" role="navigation" style="display: flex; justify-content: center;">
        @if ($resourceData->onFirstPage())
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <span class="page-link" aria-hidden="true">&lsaquo;</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
            </li>
        @endif

        <?php
        $start = $resourceData->currentPage() - 2;
        $end = $resourceData->currentPage() + 2;
        if ($start < 1) {
            $start = 1;
            $end += 1;
        }
        if ($end >= $resourceData->lastPage()) {
            $end = $resourceData->lastPage();
        }
        ?>

        @if ($start > 1)
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->url(1) }}">{{ 1 }}</a>
            </li>
            @if ($resourceData->currentPage() != 4)
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
            @endif
        @endif
        @for ($i = $start; $i <= $end; $i++)
            <li class="page-item {{ $resourceData->currentPage() == $i ? ' active' : '' }}">
                <a class="page-link ajax-pagination" href="{{ $resourceData->url($i) }}">{{ $i }}</a>
            </li>
        @endfor
        @if ($end < $resourceData->lastPage())
            @if ($resourceData->currentPage() + 3 != $resourceData->lastPage())
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
            @endif
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->url($resourceData->lastPage()) }}">{{ $resourceData->lastPage() }}</a>
            </li>
        @endif

        @if ($resourceData->hasMorePages())
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
            </li>
        @else
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <span class="page-link" aria-hidden="true">&rsaquo;</span>
            </li>
        @endif
    </ul>
@endif --}}
@if ($resourceData->hasPages())
    <ul class="pagination" role="navigation" style="display: flex; justify-content: center;">
        @if ($resourceData->onFirstPage())
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <span class="page-link" aria-hidden="true">&lsaquo;</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link ajax-pagination"
                href="{{ $resourceData->previousPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
            </li>
        @endif

        <?php
        $start = $resourceData->currentPage() - 2;
        $end = $resourceData->currentPage() + 2;
        if ($start < 1) {
            $start = 1;
            $end += 1;
        }
        if ($end >= $resourceData->lastPage()) {
            $end = $resourceData->lastPage();
        }
        ?>

        @if ($start > 1)
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->url(1) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ 1 }}</a>
            </li>
            @if ($resourceData->currentPage() != 4)
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
            @endif
        @endif
        @for ($i = $start; $i <= $end; $i++)
            <li class="page-item {{ $resourceData->currentPage() == $i ? ' active' : '' }}">
                <a class="page-link ajax-pagination" href="{{ $resourceData->url($i) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ $i }}</a>
            </li>
        @endfor
        @if ($end < $resourceData->lastPage())
            @if ($resourceData->currentPage() + 3 != $resourceData->lastPage())
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
            @endif
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->url($resourceData->lastPage()) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ $resourceData->lastPage() }}</a>
            </li>
        @endif

        @if ($resourceData->hasMorePages())
            <li class="page-item">
                <a class="page-link ajax-pagination" href="{{ $resourceData->nextPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
            </li>
        @else
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <span class="page-link" aria-hidden="true">&rsaquo;</span>
            </li>
        @endif
    </ul>
@endif


