<div class="pagination-area" data-aos="fade-up" data-aos-duration="1200" style="display: flex; justify-content: center;">

    {{-- Previous Page Link --}}
    @if ($allComments->onFirstPage())
        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
            aria-label="@lang('pagination.previous')">
            <i class="bx bx-left-arrow-alt"></i>
        </a>
    @else
        <a href="{{ $allComments->appends(['selectedData' => $status])->previousPageUrl() }}" class="next page-numbers"
            rel="prev" aria-label="@lang('pagination.previous')">
            <i class="bx bx-left-arrow-alt"></i>
        </a>
    @endif

    {{-- Pagination Links --}}
    @php
        $start = $allComments->currentPage() - 2;
        $end = $allComments->currentPage() + 2;
        if ($start < 1) {
            $start = 1;
            $end += 1;
        }
        if ($end >= $allComments->lastPage()) {
            $end = $allComments->lastPage();
        }
    @endphp

    {{-- First Page Link with Dots --}}
    @if ($start > 1)
        <a href="{{ $allComments->appends(['selectedData' => $status])->url(1) }}" class="page-numbers">1</a>
        @if ($allComments->currentPage() != 4)
            <span class="page-numbers disabled">...</span>
        @endif
    @endif

    {{-- Dynamic Page Links --}}
    @for ($i = $start; $i <= $end; $i++)
        <a href="{{ $allComments->appends(['selectedData' => $status])->url($i) }}"
            class="page-numbers {{ $allComments->currentPage() == $i ? 'current' : '' }}">
            {{ $i }}
        </a>
    @endfor

    {{-- Last Page Link with Dots --}}
    @if ($end < $allComments->lastPage())
        @if ($allComments->currentPage() + 3 != $allComments->lastPage())
            <span class="page-numbers disabled">...</span>
        @endif
        <a href="{{ $allComments->appends(['selectedData' => $status])->url($allComments->lastPage()) }}"
            class="page-numbers">
            {{ $allComments->lastPage() }}
        </a>
    @endif

    {{-- Next Page Link --}}
    @if ($allComments->hasMorePages())
        <a href="{{ $allComments->appends(['selectedData' => $status])->nextPageUrl() }}" class="next page-numbers"
            rel="next" aria-label="@lang('pagination.next')">
            <i class="bx bx-right-arrow-alt"></i>
        </a>
    @else
        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
            aria-label="@lang('pagination.next')">
            <i class="bx bx-right-arrow-alt"></i>
        </a>
    @endif
</div>
