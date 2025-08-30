{{-- @if (!empty($listData))
    @if ($listData->hasPages())
        <ul class="pagination" role="navigation" style="display: flex; justify-content:center;">
            @if ($listData->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $listData->previousPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                        rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                </li>
            @endif

            <?php
            $start = $listData->currentPage() - 2; // show 3 pagination links before current
            $end = $listData->currentPage() + 2; // show 3 pagination links after current
            if ($start < 1) {
                $start = 1; // reset start to 1
                $end += 1;
            }
            if ($end >= $listData->lastPage()) {
                $end = $listData->lastPage();
            } // reset end to last page
            ?>

            @if ($start > 1)
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $listData->url(1) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ 1 }}</a>
                </li>
                @if ($listData->currentPage() != 4)
                    
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span>
                    </li>
                @endif
            @endif
            @for ($i = $start; $i <= $end; $i++)
                <li class="page-item {{ $listData->currentPage() == $i ? ' active' : '' }}">
                    <a class="page-link"
                        href="{{ $listData->url($i) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ $i }}</a>
                </li>
            @endfor
            @if ($end < $listData->lastPage())
                @if ($listData->currentPage() + 3 != $listData->lastPage())
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span>
                    </li>
                @endif
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $listData->url($listData->lastPage()) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">{{ $listData->lastPage() }}</a>
                </li>
            @endif
            @if ($listData->hasMorePages())
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $listData->nextPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                        rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    @endif
@endif --}}
@if (!empty($listData))
    @if ($listData->hasPages())
        <div class="col-lg-12">
            <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                style="display: flex; justify-content: center;">
                {{-- Previous Page Link --}}
                @if ($listData->onFirstPage())
                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                        aria-label="@lang('pagination.previous')">
                        <i class="bx bx-left-arrow-alt"></i>
                    </a>
                @else
                    <a href="{{ $listData->previousPageUrl() . '&searchText=' . request('searchText') }}"
                        class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                        <i class="bx bx-left-arrow-alt"></i>
                    </a>
                @endif

                {{-- Pagination Links --}}
                <?php
                $start = $listData->currentPage() - 2; // show 2 pages before current
                $end = $listData->currentPage() + 2; // show 2 pages after current
                if ($start < 1) {
                    $start = 1;
                    $end += 1;
                }
                if ($end >= $listData->lastPage()) {
                    $end = $listData->lastPage();
                }
                ?>

                {{-- First Page Link with Dots --}}
                @if ($start > 1)
                    <a href="{{ $listData->url(1) . '&searchText=' . request('searchText') }}"
                        class="page-numbers">1</a>
                    @if ($listData->currentPage() != 4)
                        <span class="page-numbers disabled">...</span>
                    @endif
                @endif

                {{-- Dynamic Page Links --}}
                @for ($i = $start; $i <= $end; $i++)
                    <a href="{{ $listData->url($i) . '&searchText=' . request('searchText') }}"
                        class="page-numbers {{ $listData->currentPage() == $i ? 'current' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- Last Page Link with Dots --}}
                @if ($end < $listData->lastPage())
                    @if ($listData->currentPage() + 3 != $listData->lastPage())
                        <span class="page-numbers disabled">...</span>
                    @endif
                    <a href="{{ $listData->url($listData->lastPage()) . '&searchText=' . request('searchText') }}"
                        class="page-numbers">
                        {{ $listData->lastPage() }}
                    </a>
                @endif

                {{-- Next Page Link --}}
                @if ($listData->hasMorePages())
                    <a href="{{ $listData->nextPageUrl() . '&searchText=' . request('searchText') }}"
                        class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                        <i class="bx bx-right-arrow-alt"></i>
                    </a>
                @else
                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                        aria-label="@lang('pagination.next')">
                        <i class="bx bx-right-arrow-alt"></i>
                    </a>
                @endif
            </div>
        </div>
    @endif
@endif
