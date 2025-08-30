@extends('frontend.layout.master_layout2')
@section('main-content')
    @php
        use Carbon\Carbon;
    @endphp
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
            <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">Articles: Insights with Clarity.
                </h1>
                <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Knowledge, opinions, and
                    deep-dive analysis.</div>
            </div>
            <div class="">
                @php
                    // dd($textInput);
                @endphp
                <form action="{{ route('homepage_search_page', ['source' => 'search_page']) }}"
                    class="d-flex flex-row align-items-center justify-content-between gap-2 flex-wrap w-auto"
                    style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
                    <div class="input-group flex-nowrap align-items-center" style="width: 80%;">
                        <input type="text" class="form-control border-0 bg-transparent text-dark ps-2"
                            placeholder="Search Keyword" name="searchText"
                            value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}"
                            style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                    </div>
                    <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                        style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
                </form>
                @if (isset($variable))
                    <div class="text-white mb-0 text-start"
                        style="font-size:1rem; opacity:0.85;padding: .3rem 0.5rem;margin-left: 1.5rem;">
                        {{ $allPostCount }} Results are founded in this keyword
                        <a href="{{ route('homepage_artical') }}" class="search-reset-btn">Reset</a>
                    </div>
                @endif
            </div>
        </div>
    </section>
    <!-- Breadcrumb and Filter Bar -->
    <div class="w-100" style="background: #fff; border-bottom: 1px solid #eee;">
        <div class="container-fluid" style="max-width: 1400px;">
            <div class="d-flex justify-content-between align-items-center py-2 flex-wrap">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 bg-transparent" style="font-size: 14px;">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"
                                style="color:#016fa9;">Home</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"
                                style="color:#016fa9;">Article</a></li>
                        <li class="breadcrumb-item active text-dark" aria-current="page">Search Article</li>
                    </ol>
                </nav>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false"
                        style="min-width: 150px;  font-size: 14px; padding: 3px;">
                        Sort by (Default)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="sortDropdown">
                        <li><a class="dropdown-item active" href="#">Sort by (Default)</a></li>
                        <li><a class="dropdown-item" href="#">Newest</a></li>
                        <li><a class="dropdown-item" href="#">Oldest</a></li>
                        <li><a class="dropdown-item" href="#">Random</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- <section class="search-area-list">
        <div class="ad-area  listicles-search-area container-fluid" data-aos="fade-up" data-aos-duration="1200">

            <div class="ad-wrapper listicles-search-area-inner">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="search-text">
                            @if (request()->route()->uri == 'search-page/{source?}')
                                <p>{{ $allPostCount }} Results For All Articles</p>
                            @else
                                <p>Search Articles</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-12">
                        <form action="{{ route('homepage_search_page', ['source' => 'search_page']) }}" method="POST"
                            class="search-form search-form1" id="filterForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-5 col-md-5 col-sm-12">
                                    <div class="blog-details-right-area  ">
                                        <div class="blog-widget blog-widget2 search-widget" data-aos="fade-up"
                                            data-aos-duration="800">
                                            <div class="search-form search-form1">
                                                <input type="search" class="form-control form-control1"
                                                    value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}"
                                                    placeholder="Search by Article title" name="searchText">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-sm-12 p-0">
                                    <div class="blog-details-right-area  ">
                                        <div class="blog-widget blog-widget2 search-widget" data-aos="fade-up"
                                            data-aos-duration="800">
                                            <div class="search-form search-form1">
                                                <input type="text" id="calender" name="dateRange"
                                                    class="form-control form-control1"
                                                    value="{{ isset($inputDate) && $inputDate != '' ? $inputDate : 'Select a Date' }}"
                                                    placeholder="Select the dates">
                                                <input type="text" id="sortOrderId" name="sortOrder"
                                                    value="{{ isset($sortOrder) && $sortOrder == 'ASC' ? 'oldestFirst' : 'latestFirst' }}"
                                                    hidden>
                                                <button type="submit">
                                                    <i class="bx bx-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        @php
                            // dd(request()->route()->uri);
                        @endphp
                        @if (request()->route()->uri == 'search-page/{source?}')
                            @if ((isset($textInput) && $textInput != '') || (isset($inputDate) && $inputDate != ''))
                                @if (isset($textInput) && $textInput != '' && (isset($inputDate) && $inputDate != ''))
                                    <span class="text-black fs-12 p-3 text-capitalize ">you searched for <span
                                            class="keyword text-primary">{{ $textInput }}</span> and <span
                                            class="date text-primary">{{ $inputDate }}</span ><span class="common-pills2 ms-2"><a
                                            class=" px-1 " href="{{ route('homepage_artical') }}">
                                            Reset</a></span></span>
                                @elseif (isset($textInput) && $textInput != '' && !(isset($inputDate) && $inputDate != ''))
                                    <span class="text-black fs-12 p-3 text-capitalize ">you searched for <span
                                            class="keyword text-primary">{{ $textInput }}</span><span class="common-pills2 ms-2"><a
                                            class=" px-1" href="{{ route('homepage_artical') }}">
                                            Reset</a></span></span>
                                @elseif (!(isset($textInput) && $textInput != '') && (isset($inputDate) && $inputDate != ''))
                                    <span class="text-black fs-12 p-3 text-capitalize ">you searched for <span
                                            class="keyword text-primary">{{ $inputDate }}</span> <span class="common-pills2 ms-2"><a
                                            class=" px-1" href="{{ route('homepage_artical') }}">
                                            Reset</a></span></span>
                                @endif
                            @else
                            @endif
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section> --}}
    {{-- <div class="search-heading-list">
        <div class="container-fluid">
            <div class="heading-lists d-flex flex-wrap justify-content-between align-items-center">
                <div class="left-heading">
                    <p class="short-head"><span><a class="text-gray" href="{{ route('Index') }}">Home ></a> </span><span><a
                                class="text-gray" href="#">Search Articles</a>
                        </span></p>
                </div>
                <div class="right-heading">
                    <div class="form-group">
                        @php
                            $sortOrder = isset($sortOrder) && $sortOrder == 'ASC' ? 'oldestFirst' : 'latestFirst';
                        @endphp
                        <select id="sortOptions" class="d-block">
                            <option value="latestFirst" {{ $sortOrder == 'latestFirst' ? 'selected' : '' }}>Latest First
                            </option>
                            <option value="oldestFirst" {{ $sortOrder == 'oldestFirst' ? 'selected' : '' }}>Oldest First
                            </option>
                            <option value="topRated" {{ $sortOrder == 'topRated' ? 'selected' : '' }}>Top Rated</option>
                            <option value="topDownloads" {{ $sortOrder == 'topDownloads' ? 'selected' : '' }}>Top Downloads
                            </option>
                        </select>
                    </div>

                </div>
            </div>
        </div>
    </div> --}}
    <div class="blog-area category-area ptb-20">
        <div class="container-block-fluid">

            <div class="row justify-content-center">
                @isset($allPost)
                    @php
                        // dd($allPost);
                    @endphp
                    @forelse ($allPost as $item)
                        @php
                            $author_name = get_Author_name($item->blog_author_id);
                        @endphp
                        <div class="full-col col-xl-6 col-lg-4 col-md-6 ">
                            <div class="single-blog-inner " data-aos="fade-up" data-aos-duration="800">
                                <div class="row">
                                    <div class="full-col col-xl-6 col-lg-12 col-md-12">
                                        <div class="thumb">
                                            <a class="read-more-btn"
                                                href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                                <img class="responsive-blog-img-h"
                                                    src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                                    alt="img" style="height: 260px; width:100%;">
                                            </a>
                                            <ul class="blog-meta d-flex align-items-center gap-1 mb-0">
                                                <li class="d-flex align-items-center gap-2">
                                                    <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                                        style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                                        <i class="fa fa-user-o" style="color: #fff; font-size: 0.85rem;"></i>
                                                    </div><span class="text-white" style="font-size: 0.9rem;">
                                                        {{ $author_name }}</span>
                                                </li>
                                                <li class="d-flex align-items-center gap-2">
                                                    <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                                        style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                                        <i class="fa fa-calendar" style="color: #fff; font-size: 0.85rem;"></i>
                                                    </div>
                                                    <span class="text-white" style="font-size: 0.9rem;">
                                                        {{ Carbon::parse($item->blogs_publish_dt)->format('M d, Y') }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="full-col col-xl-6 col-lg-12 col-md-12">
                                        <div class="details">
                                            @php
                                                $blog_title = strip_tags($item->blog_name);
                                                $blog_title1 =
                                                    strlen($blog_title) > 60
                                                        ? substr($blog_title, 0, 59) . '...'
                                                        : $blog_title;
                                            @endphp
                                            <h4><a
                                                    href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title1 !!}</a>
                                            </h4>
                                            @php
                                                $blog_desc = strip_tags($item->blog_description);
                                                $blog_desc = substr($blog_desc, 0, 129);
                                            @endphp
                                            <p>{{ $blog_desc }}</p>
                                            <a class="read-more-btn"
                                                href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"><i
                                                    class="bx bx-chevron-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                @endisset
                @if ($allPostCount === 0)
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="">
                        <h1>Sorry! No Result Found :(</h1>
                        <p class="text-muted">We're sorry what you are looking for.Please try another way.</p>
                    </div>
                @endif
            </div>
            {{-- @isset($allPost)
                @if ($allPost->hasPages())
                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">
                            @if ($allPost->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $allPost->previousPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                                    class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif
                            <?php
                            $start = $allPost->currentPage() - 2;
                            $end = $allPost->currentPage() + 2;
                            if ($start < 1) {
                                $start = 1;
                                $end += 1;
                            }
                            if ($end >= $allPost->lastPage()) {
                                $end = $allPost->lastPage();
                            }
                            ?>
                            @if ($start > 1)
                                <a href="{{ $allPost->url(1) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                                    class="page-numbers">1</a>
                                @if ($allPost->currentPage() != 4)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $allPost->url($i) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                                    class="page-numbers {{ $allPost->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor
                            @if ($end < $allPost->lastPage())
                                @if ($allPost->currentPage() + 3 != $allPost->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $allPost->url($allPost->lastPage()) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
                                    class="page-numbers">
                                    {{ $allPost->lastPage() }}
                                </a>
                            @endif
                            @if ($allPost->hasMorePages())
                                <a href="{{ $allPost->nextPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}"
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
            @endisset --}}
            <section class="pt-4 bg-light">
                <div class="container">
                    <div class="alert alert-info mb-0" role="alert">
                        <i class="fa fa-info-circle me-2"></i>
                        This resource is provided for educational purposes only. Please respect copyright and usage rights.
                        For any
                        queries about usage or permissions, please contact our support team.
                    </div>
                </div>
            </section>
            @isset($allPost)
                @if ($allPost->hasPages())
                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">
                            @php
                                $queryParams = request()->except('page');
                                $queryString = http_build_query($queryParams);
                            @endphp

                            @if ($allPost->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $allPost->previousPageUrl() . ($queryString ? '&' . $queryString : '') }}"
                                    class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            @php
                                $start = max($allPost->currentPage() - 2, 1);
                                $end = min($allPost->currentPage() + 2, $allPost->lastPage());
                            @endphp

                            @if ($start > 1)
                                <a href="{{ $allPost->url(1) . ($queryString ? '&' . $queryString : '') }}"
                                    class="page-numbers">1</a>
                                @if ($allPost->currentPage() > 3)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $allPost->url($i) . ($queryString ? '&' . $queryString : '') }}"
                                    class="page-numbers {{ $allPost->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            @if ($end < $allPost->lastPage())
                                @if ($allPost->currentPage() < $allPost->lastPage() - 2)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $allPost->url($allPost->lastPage()) . ($queryString ? '&' . $queryString : '') }}"
                                    class="page-numbers">
                                    {{ $allPost->lastPage() }}
                                </a>
                            @endif

                            @if ($allPost->hasMorePages())
                                <a href="{{ $allPost->nextPageUrl() . ($queryString ? '&' . $queryString : '') }}"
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
            @endisset

        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.page-title-area2').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('#calender', {
                dateFormat: "d-m-Y",
                mode: "range",
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            // $('#sortOptions').change(function(e) {
            //     e.preventDefault();

            //     var selectedValue = $(this).val();
            //     $('#sortOrderId').val(selectedValue);
            //     $('#filterForm').submit();
            // });
        });
    </script>
@endsection












{{-- @extends('frontend.layout.master_layout2')
@section('main-content')

    <!-- Start Page Title -->
    <div class="page-header bg-img-hero" data-image-src="{{ asset('assets-frontend/img/header_banner_2.png') }}"
        style="background-position: center; background-size: cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <h1 class="text-center text-white mb-3 fw-bold">Autism Knowledge <span
                            class="text-primary underline position-relative">Articles</span> </h1>
                    <p class="fs-17 text-white">Dive into well-researched, curated articles on autism. Explore topics
                        ranging from early diagnosis to effective care strategies, all designed to deepen your
                        understanding and support your journey.
                        Stay informed, stay empowered, and help spread awareness through knowledge</p>
                </div>
            </div>
        </div>
    </div>
    <!-- /.End Page Title -->
    <div class="container search-form__wrap">
        <div class="bg-white rounded-4 search-form shadow">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-4 col-8">
                    <h6 class="fs-18 fw-semibold mb-0 text-xl-center"><strong>{{ $allPostCount }}</strong> Results From All
                        Articles</h6>
                </div>
                <div class="col-lg-9 col-md-8 col-4">
                    <div class="d-flex justify-content-end d-lg-none">
                        <button type="button" class="btn btn-outline-success btn-sm btn-offcanvas__search"> <i
                                class="fa-solid fa-magnifying-glass fs-16"></i></button>
                    </div>
                    <!-- End Button For Mobile -->
                    <!-- Start Search Input Content -->
                    <form action="{{ route('blog_search') }}" method="post">
                        @csrf
                        <div class="row g-lg-2 g-xl-3 g-xxl-4 search-input__content d-none d-lg-flex">
                            <div class="col-lg-6">
                                <!-- Start Search Input With Icon -->
                                <div class="form-group has-icon">
                                    <label class="required">Search by Keywords</label>
                                    <input type="text" class="form-control" name="textInput" id="textInput"
                                        value="{{ isset($tagName) && $tagName != '' ? $tagName : '' }}"
                                        placeholder="Search Articles.."><i
                                        class="fa-solid fa-magnifying-glass form-icon fs-16 position-absolute top-50"></i>
                                </div>
                                <!-- End Search Input With Icon -->
                            </div>
                            <div class="col-lg-4">
                                <!-- Start Search Input With Icon -->
                                <div class="form-group has-icon">
                                    <label class="required">Select Date Range </label>
                                    <input type="text" id="datepicker" name="dateRange"
                                        class="form-control form-control-sm"
                                        value="{{ isset($inputDate) && $inputDate != '' ? $inputDate : 'Select a Date' }}
                                    "
                                        placeholder="Select a Date" /><i
                                        class="fa fa-calendar form-icon fs-16 position-absolute top-50"></i>
                                </div>
                                <!-- End Search Input With Icon -->
                            </div>
                            <div class="col-lg-1">
                                <!-- Start Search Button -->
                                <button type="submit" class="btn btn-search btn-warning"> <i
                                        class="fa-solid fa-magnifying-glass"></i> </button>
                                <!-- End Search Button -->
                            </div>
                        </div>
                        @if (isset($variable))
                            <div>
                                <p class="mb-0 mt-1">
                                    searching for
                                    @if (isset($tagName) && isset($inputDate) && $inputDate != '')
                                        <b>{{ $tagName }}</b> and date range <b>{{ $inputDate }}</b>
                                    @elseif (isset($tagName))
                                        <b>{{ $tagName }}</b>
                                    @elseif (isset($inputDate) && $inputDate != '')
                                        date range <b>{{ $inputDate }}</b>
                                    @endif
                                    <a class="badge rounded-pill bg-primary clearBtn" href="{{ route('Index') }}"
                                        id="clrBtn">Clear</a>
                                </p>
                            </div>
                        @endif
                    </form>
                    <!-- End Search Input Content -->
                </div>
            </div>
        </div>
    </div>
    <div class="h-100 layer position-fixed start-0 top-0 w-100"></div>
    <!-- Start Offcanvas For Search -->
    <div class="offcanvas-search">
        <!-- Start Close Button --><a href="#"
            class="offcanvas-close align-items-center d-flex end-0 filters-close fs-21 justify-content-center position-absolute text-dark text-decoration-none top-0"><i
                class="fa-solid fa-xmark"></i></a>
        <!-- /.End Close Button -->
        <!-- Start Search Input Content For Mobile -->
        <div class="search-input__content--mobile">
            <!-- Start Search Input With Icon -->
            <div class="has-icon position-relative mb-2">
                <input class="form-control" type="text" value="{{ isset($tagName) && $tagName != '' ? $tagName : '' }}"
                    placeholder="Search Articles.."> <i
                    class="fa-solid fa-magnifying-glass form-icon fs-18 position-absolute top-50"></i>
            </div>
            <!-- /.End Search Input With Icon -->
            <!-- Start Search Button -->
            <button type="button" class="btn btn-primary w-100 mt-4"> <i
                    class="fa-solid fa-magnifying-glass me-2"></i>Search </button>
            <!-- /.End Search Button -->
        </div>
        <!-- /.End Search Input Content For Mobile -->
    </div>
    <!-- /.End Offcanvas For Search -->
    <!-- Start Offcanvas For Filters -->
    <!-- /.End Offcanvas For Filters -->
    <main class="main-content py-5">
        <div class="container py-3">
            <div class="row g-xl-5">

                <div class="col-md-10 col-lg-9 ">
                    <!-- Start Card -->
                    @forelse ($allPost as $item)
                            // dd($item['blog_meta_description']);
                        @endphp
                        <a href="{{ route('view_blogs', ['article_name' => $item['blog_slug']]) }}"
                            class="border-0 text-inherit card mb-4 overflow-hidden shadow doctor-card bg-soft-primary">
                            <div class="card-body p-0">
                                <div class="g-0 row">
                                    <div
                                        class="bg-white col-lg-7 col-md-7 col-xl-5 doctor-list_info p-3 p-lg-4 p-md-3 p-sm-4">
                                        <div class="d-flex">
                                            <!-- Start Avatar Wrap -->
                                            <div
                                                class="border border-0 d-block doctor-avatar flex-shrink-0 me-3 me-sm-4 p-1 p-sm-2 position-relative rounded-bottom shadow">
                                                <!-- Start Online Dot -->
                                                <!-- End Online Dot -->
                                                <!-- Start Avatar --><img
                                                    src="{{ asset('assets/blog_image') }}/{{ $item['blog_thumbnail'] }}"
                                                    alt="" class="rounded-bottom ">
                                                <!-- End Avatar -->
                                            </div>
                                            <!-- End Avatar Wrap -->
                                            <div class="flex-grow-1">
                                                <!-- Start Name -->
                                                @php
                                                    $new_title = strip_tags($item['blog_name']);
                                                    $blog_title =
                                                        strlen($new_title) > 60
                                                            ? substr($new_title, 0, 59) . '...'
                                                            : $new_title;
                                                @endphp
                                                <h6 class="fs-17 fw-bold mb-2 mb-sm-1">
                                                    {!! $blog_title !!}</h6>
                                                <!-- End Name -->
                                                <!-- Start Designation -->
                                                @php
                                                    $category_name = categoryName($item['category_id']);
                                                @endphp
                                                <div class="fw-semibold mb-0 mb-sm-3 small badge rounded-pill bg-primary">
                                                    {{ $category_name }}</div>
                                                <!-- Start Designation -->
                                                <div class="authDate">
                                                    @php
                                                        $auth_id = get_Author_name($item['blog_author_id']);
                                                        // $auth_id = GetAuthorId
                                                    @endphp
                                                    <div class="d-sm-block fw-bold"><i class="ti-user"></i>
                                                        {{ $auth_id }}
                                                    </div>
                                                    @php
                                                        $dateTime = $item['blogs_publish_dt'];
                                                        $formattedDate = date('d M Y', strtotime($dateTime));
                                                    @endphp
                                                    <div class="d-sm-block fw-bold"><i class="ti-calendar"></i>
                                                        {{ $formattedDate }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-white col-lg-5 col-md-5 col-xl-4 p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-sm-0">
                                        <div class="row g-3">
                                            <div class="col-auto col-md-12">
                                                <h6 class="fw-semibold mb-0 small text-primary">Description</h6>
                                                @php

                                                    $metaDesc = strip_tags($item['blog_meta_description']);
                                                    $blog_metaDesc = strip_tags(
                                                        strlen($metaDesc) > 120
                                                            ? substr($metaDesc, 0, 119) . '...'
                                                            : $metaDesc,
                                                    );
                                                @endphp

                                                <div class="fw-bold text-black fs-15">{{ $blog_metaDesc }}</div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="align-self-center col-lg-12 col-md-12 col-xl-3 p-3 p-lg-4 p-md-3 p-sm-4">
                                        <div class="d-flex">
                                            <div class="col-auto">
                                                <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                    <div class="align-items-center d-flex price-area">
                                                        <div class="fs-32 fw-bold purchase-price">
                                                            <div class="main-price text-primary">Read More</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="align-self-center ms-auto"> <i
                                                    class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                    @endforelse
                    @if (count($allPost) == 0)
                        <div class="text-center mb-5">
                            <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:50px;height:50px">
                            </lord-icon>
                            <h5 class="mt-2">No Blog Found</h5>
                            <p class="text-muted mb-0">
                                We did not get any
                                blog for you.</p>
                        </div>
                    @endif

                    @if (!empty($allPost))
                        @if ($allPost->hasPages())
                            <ul class="pagination" role="navigation" style="display: flex; justify-content:center;">
                                @if ($allPost->onFirstPage())
                                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                                        <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $allPost->previousPageUrl() . '&tagName=' . request('tagName') . '&dateRange=' . request('dateRange') }}"
                                            rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                                    </li>
                                @endif

                                <?php
                                $start = $allPost->currentPage() - 2; // show 3 pagination links before current
                                $end = $allPost->currentPage() + 2; // show 3 pagination links after current
                                if ($start < 1) {
                                    $start = 1; // reset start to 1
                                    $end += 1;
                                }
                                if ($end >= $allPost->lastPage()) {
                                    $end = $allPost->lastPage();
                                } // reset end to last page
                                ?>

                                @if ($start > 1)
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $allPost->url(1) . '&tagName=' . request('tagName') . '&dateRange=' . request('dateRange') }}">{{ 1 }}</a>
                                    </li>
                                    @if ($allPost->currentPage() != 4)
                                        <li class="page-item disabled" aria-disabled="true"><span
                                                class="page-link">...</span>
                                        </li>
                                    @endif
                                @endif
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $allPost->currentPage() == $i ? ' active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $allPost->url($i) . '&tagName=' . request('tagName') . '&dateRange=' . request('dateRange') }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($end < $allPost->lastPage())
                                    @if ($allPost->currentPage() + 3 != $allPost->lastPage())
                                        <li class="page-item disabled" aria-disabled="true"><span
                                                class="page-link">...</span>
                                        </li>
                                    @endif
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $allPost->url($allPost->lastPage()) . '&tagName=' . request('tagName') . '&dateRange=' . request('dateRange') }}">{{ $allPost->lastPage() }}</a>
                                    </li>
                                @endif

                                @if ($allPost->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $allPost->nextPageUrl() . '&tagName=' . request('tagName') . '&dateRange=' . request('dateRange') }}"
                                            rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                                    </li>
                                @else
                                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                                        <span class="page-link" aria-hidden="true">&rsaquo;</span>
                                    </li>
                                @endif
                            </ul>
                        @endif
                    @endif

                </div>

            </div>

        </div>

    </main>
    @include('frontend.include.footer2')
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#datepicker", {

                dateFormat: "d-m-Y",
                mode: "range",
            });
        });
    </script>

@endsection --}}
