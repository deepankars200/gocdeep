{{-- @if ($shots->hasPages())
    <ul class="pagination" role="navigation" style="display: flex; justify-content: center;">
        @if ($shots->onFirstPage())
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <span class="page-link" aria-hidden="true">&lsaquo;</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link"
                    href="{{ $shots->previousPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}}}"
                    rel="prev" aria-label="@lang('pagination.previous')">
                    &lsaquo;
                </a>
            </li>
        @endif

        <?php
        $start = $shots->currentPage() - 2;
        $end = $shots->currentPage() + 2;
        if ($start < 1) {
            $start = 1;
            $end += 1;
        }
        if ($end >= $shots->lastPage()) {
            $end = $shots->lastPage();
        }
        ?>

        @if ($start > 1)
            <li class="page-item">
                <a class="page-link"
                    href="{{ $shots->url(1) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ 1 }}</a>
            </li>
            @if ($shots->currentPage() != 4)

                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
            @endif
        @endif

        @for ($i = $start; $i <= $end; $i++)
            <li class="page-item {{ $shots->currentPage() == $i ? ' active' : '' }}">
                <a class="page-link"
                    href="{{ $shots->url($i) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ $i }}</a>
            </li>
        @endfor

        @if ($end < $shots->lastPage())
            @if ($shots->currentPage() + 3 != $shots->lastPage())

                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
            @endif
            <li class="page-item">
                <a class="page-link"
                    href="{{ $shots->url($shots->lastPage()) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ $shots->lastPage() }}</a>
            </li>
        @endif
        @if ($shots->hasMorePages())
            <li class="page-item">
                <a class="page-link"
                    href="{{ $shots->nextPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                    rel="next" aria-label="@lang('pagination.next')">
                    &rsaquo;
                </a>
            </li>
        @else
            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <span class="page-link" aria-hidden="true">&rsaquo;</span>
            </li>
        @endif
    </ul>
@endif --}}
@if ($shots->hasPages())
<div class="col-lg-12">
    <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200" style="display: flex; justify-content: center;">
        {{-- Previous Page Link --}}
        @if ($shots->onFirstPage())
        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
            <i class="bx bx-left-arrow-alt"></i>
        </a>
        @else
        <a href="{{ $shots->previousPageUrl() . '&searchText=' . request('searchText') }}"
           class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
            <i class="bx bx-left-arrow-alt"></i>
        </a>
        @endif

        {{-- Pagination Links --}}
        <?php
        $start = $shots->currentPage() - 2; // show 2 pages before current
        $end = $shots->currentPage() + 2; // show 2 pages after current
        if ($start < 1) {
            $start = 1;
            $end += 1;
        }
        if ($end >= $shots->lastPage()) {
            $end = $shots->lastPage();
        }
        ?>

        {{-- First Page Link with Dots --}}
        @if ($start > 1)
        <a href="{{ $shots->url(1) . '&searchText=' . request('searchText') }}" class="page-numbers">1</a>
        @if ($shots->currentPage() != 4)
        <span class="page-numbers disabled">...</span>
        @endif
        @endif

        {{-- Dynamic Page Links --}}
        @for ($i = $start; $i <= $end; $i++)
        <a href="{{ $shots->url($i) . '&searchText=' . request('searchText') }}"
           class="page-numbers {{ $shots->currentPage() == $i ? 'current' : '' }}">
            {{ $i }}
        </a>
        @endfor

        {{-- Last Page Link with Dots --}}
        @if ($end < $shots->lastPage())
        @if ($shots->currentPage() + 3 != $shots->lastPage())
        <span class="page-numbers disabled">...</span>
        @endif
        <a href="{{ $shots->url($shots->lastPage()) . '&searchText=' . request('searchText') }}"
           class="page-numbers">
            {{ $shots->lastPage() }}
        </a>
        @endif

        {{-- Next Page Link --}}
        @if ($shots->hasMorePages())
        <a href="{{ $shots->nextPageUrl() . '&searchText=' . request('searchText') }}"
           class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
            <i class="bx bx-right-arrow-alt"></i>
        </a>
        @else
        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
            <i class="bx bx-right-arrow-alt"></i>
        </a>
        @endif
    </div>
</div>
@endif

