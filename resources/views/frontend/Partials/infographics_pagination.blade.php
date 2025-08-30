









{{-- new pagination start --}}
@if (!empty($allInfo))
@if ($allInfo->hasPages())
<div class="col-lg-12">
    <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200" style="display: flex; justify-content: center;">
        {{-- Previous Page Link --}}
        @if ($allInfo->onFirstPage())
        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
            <i class="bx bx-left-arrow-alt"></i>
        </a>
        @else
        <a href="{{ $allInfo->previousPageUrl() . '&searchText=' . request('searchText') }}"
           class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
            <i class="bx bx-left-arrow-alt"></i>
        </a>
        @endif

        {{-- Pagination Links --}}
        <?php
        $start = $allInfo->currentPage() - 2; // show 2 pages before current
        $end = $allInfo->currentPage() + 2; // show 2 pages after current
        if ($start < 1) {
            $start = 1;
            $end += 1;
        }
        if ($end >= $allInfo->lastPage()) {
            $end = $allInfo->lastPage();
        }
        ?>

        {{-- First Page Link with Dots --}}
        @if ($start > 1)
        <a href="{{ $allInfo->url(1) . '&searchText=' . request('searchText') }}" class="page-numbers">1</a>
        @if ($allInfo->currentPage() != 4)
        <span class="page-numbers disabled">...</span>
        @endif
        @endif

        {{-- Dynamic Page Links --}}
        @for ($i = $start; $i <= $end; $i++)
        <a href="{{ $allInfo->url($i) . '&searchText=' . request('searchText') }}"
           class="page-numbers {{ $allInfo->currentPage() == $i ? 'current' : '' }}">
            {{ $i }}
        </a>
        @endfor

        {{-- Last Page Link with Dots --}}
        @if ($end < $allInfo->lastPage())
        @if ($allInfo->currentPage() + 3 != $allInfo->lastPage())
        <span class="page-numbers disabled">...</span>
        @endif
        <a href="{{ $allInfo->url($allInfo->lastPage()) . '&searchText=' . request('searchText') }}"
           class="page-numbers">
            {{ $allInfo->lastPage() }}
        </a>
        @endif

        {{-- Next Page Link --}}
        @if ($allInfo->hasMorePages())
        <a href="{{ $allInfo->nextPageUrl() . '&searchText=' . request('searchText') }}"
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
@endif
{{-- new pagination end --}}
