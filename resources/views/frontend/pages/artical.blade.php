@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div class="d-flex flex-column align-items-center align-items-md-start justify-content-center text-center text-md-start mb-3 mb-md-0" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold page-title" style="font-size:1.5rem; font-size: clamp(1.2rem, 4vw, 2rem);">Articles: Insights with Clarity.
                </h1>
                <div class="text-white mb-0 page-description" style="font-size:0.9rem; font-size: clamp(0.8rem, 3vw, 1rem); opacity:0.85;">Knowledge, opinions, and
                    deep-dive analysis.</div>
            </div>
            <form action="{{ route('homepage_search_page', ['source' => 'search_page']) }}" method="POST"
                class="d-flex flex-row align-items-center justify-content-between gap-2 flex-wrap w-auto search-form-mobile"
                style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
                @csrf
                <div class="input-group flex-nowrap align-items-center" style="width: 80%;">
                    <input type="text" class="form-control border-0 bg-transparent text-dark ps-2"
                        placeholder="Search Keyword" name="searchText"
                        style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                </div>
                <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                    style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
            </form>
        </div>
    </section>
    <!-- Breadcrumb and Filter Bar -->
    <div class="w-100" style="background: #fff; border-bottom: 1px solid #eee;">
        <div class="container-fluid" style="max-width: 1400px;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center py-2 flex-wrap" style="padding: 0 15px;">
                <nav aria-label="breadcrumb" class="mb-2 mb-md-0">
                    <ol class="breadcrumb mb-0 bg-transparent" style="font-size: 14px;">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"
                                style="color:#016fa9;">Home</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"
                                style="color:#016fa9;">Knowledge</a></li>
                        <li class="breadcrumb-item active text-dark" aria-current="page">Article</li>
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
    <style>
        /* Mobile responsive styles for search bar */
        @media (max-width: 767px) {
            .search-form-mobile {
                flex-direction: column !important;
                width: 100% !important;
                min-width: auto !important;
                margin-left: 0 !important;
                padding: 0.5rem !important;
            }
            .search-form-mobile .input-group {
                width: 100% !important;
                margin-bottom: 0.5rem;
            }
            .search-form-mobile .btn {
                width: 100%;
            }
        }
        
        /* Page title and description alignment */
        .page-title, .page-description {
            text-align: left;
        }
        
        @media (max-width: 767px) {
            .page-title, .page-description {
                text-align: center;
            }
        }
    </style>
    <script>
        // Remove old tab switch logic, not needed for new design
    </script>

    <div class="blog-area ">
        <div class="container-block-fluid">
            <div class="row g-3 justify-content-center">
                @php
                    // dd($allPost);
                    $count = 0;
                @endphp
                @isset($allPost)
                    @forelse ($allPost as $item)
                        @php
                            // dd($item);
                            $item1 = GetPubBlogData($item->blog_id);
                        @endphp
                        @if ($count === 6)
                            {{-- <div class="ad-area pt-20 pb-20 px-0 aos-init aos-animate" data-aos="fade-up"
                                data-aos-duration="1200">
                                <div class="container-fluid p-0">
                                    <div class="ad-wrapper"
                                        data-background="{{ asset('assets-frontend/img/header_banner_2.png') }}">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-12">
                                                <div class="ad-content">
                                                    <div class="ad-logo">
                                                        Advertisement
                                                    </div>
                                                    <div class="ad-text">
                                                        Google Adsense or other advertisements will be here.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-12">
                                                <a href="#" class="default-btn">
                                                    Get Started
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="fables-testimonial fables-after-overlay fables-about-caption  bg-rules position-relative px-0"
                                style="background-image:url('{{ asset('assets-frontend/img/header_banner_2.png') }}')">
                                <div class="bg-filter w-100 ">
                                    <div class="container quote-container bg-light-blue">
                                        <div class="row">
                                            <div class="position-relative  col-12 col-md-8 offset-md-2 text-center wow zoomIn Qoute-section"
                                                data-wow-duration="2s"
                                                style="visibility: visible; animation-duration: 2s; animation-name: zoomIn;z-index:9;">
                                                <img class="top-quote-img" src="{{ asset('img/icon.png') }}" alt="">
                                                <img class="bottom-quote-img"
                                                    src="{{ asset('img/icon.png
                                                                                                                                                                                                                                                                ') }}"
                                                    alt="">
                                                <h3 class=" text-white mb-3  font-weight-bold">Quote of The Day</h3>
                                                <p class="text-white fs-11">
                                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean ac lorem
                                                    pretium
                                                    laoreet enim at, malesuada Class aptent taciti sociosqu.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-4 col-md-6 col-12 mb-2">
                            <div class="single-blog-inner h-100" data-aos="fade-up" data-aos-duration="800">
                                <div class="thumb">
                                    <a class="read-more-btn"
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                        <img class="responsive-shorts-img w-100"
                                            src="{{ asset('assets/blog_image') }}/{{ $item1->blog_thumbnail }}" alt="img"
                                            style="height: 300px; object-fit: cover;">
                                    </a>
                                    <ul class="blog-meta d-flex align-items-center gap-3 mb-0">
                                        @php
                                            $author_name = get_Author_name($item->blog_author_id);
                                            $date = $item->blogs_publish_dt;
                                            $formattedDate = explode(' ', $date);
                                            $formattedDate = implode(' ', array_slice($formattedDate, 0, 3));
                                        @endphp
                                        <li class="d-flex align-items-center gap-2">
                                            <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                                <i class="fa fa-user-o" style="color: #fff; font-size: 0.85rem;"></i>
                                            </div>
                                            <span class="text-white" style="font-size: 0.9rem;">{{ $author_name }}</span>
                                        </li>
                                        <li class="d-flex align-items-center gap-2">
                                            <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                                <i class="fa fa-calendar" style="color: #fff; font-size: 0.85rem;"></i>
                                            </div>
                                            <span class="text-white" style="font-size: 0.9rem;">{{ $formattedDate }}</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="details">
                                    @php
                                        $blog_title =
                                            strlen($item->blog_name) > 60
                                                ? substr($item->blog_name, 0, 59) . '...'
                                                : $item->blog_name;
                                    @endphp
                                    <h4><a
                                            href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title !!}</a>
                                    </h4>
                                    @php
                                        $blog_desc = strip_tags($item->blog_description);
                                        $blog_desc = substr($blog_desc, 0, 120);
                                    @endphp
                                    <p>{{ $blog_desc }} ...</p>
                                    <div class="text-end">
                                        <a class="read-more-btn"
                                            href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"
                                            style="color: #016fa9; text-decoration: none; font-weight: 500; white-space: nowrap;">Read more</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $count++;
                        @endphp
                    @empty
                    @endforelse
                @endisset
                @if ($allPost === 0)
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="">
                        <h1>Sorry! No Result Found :(</h1>
                        <p class="text-muted">We're sorry what you are looking for.Please try another way.</p>
                    </div>
                @endif
            </div>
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
                            {{-- Previous Page Link --}}
                            @if ($allPost->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $allPost->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            {{-- Pagination Links --}}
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

                            {{-- First Page Link with Dots --}}
                            @if ($start > 1)
                                <a href="{{ $allPost->url(1) }}" class="page-numbers">1</a>
                                @if ($allPost->currentPage() != 4)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            {{-- Dynamic Page Links --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $allPost->url($i) }}"
                                    class="page-numbers {{ $allPost->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            {{-- Last Page Link with Dots --}}
                            @if ($end < $allPost->lastPage())
                                @if ($allPost->currentPage() + 3 != $allPost->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $allPost->url($allPost->lastPage()) }}" class="page-numbers">
                                    {{ $allPost->lastPage() }}
                                </a>
                            @endif
                            {{-- Next Page Link --}}
                            @if ($allPost->hasMorePages())
                                <a href="{{ $allPost->nextPageUrl() }}" class="next page-numbers" rel="next"
                                    aria-label="@lang('pagination.next')">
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
    {{-- text after header carousel end --}}
    {{-- <div class="listicle-card">
        <div class="container-fluid">
            <!-- Updated heading for Check Autism Listicles to match Popular categories -->
            <div style="text-align: center; margin-bottom: 36px; margin-top: 24px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Check Autism Listicles</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="row g-3">
                @php
                    // dd($collectionListcles);
                @endphp
                @forelse ($collectionListcles as $list)
                    @php
                        // dd($list);
                        $firstImgDesc = getListFirstImageDesc($list->list_id);
                        $img = getListAllImage($list->list_id);
                    @endphp
                    <div class="col-lg-6">
                        <div class="listicle-card-item bg-white rounded-3 shadow-sm p-3">
                            <div class="top-view-area mb-2">
                                <h3 class="title listicle-card-heading fw-bold mb-2" style="color: var(--mainColor);">
                                    {{ $list->list_title }}</h3>
                                <ul class="listicles-pills d-flex gap-2 flex-wrap">
                                    @php
                                        $tags = $list->list_meta_keywords;
                                        $tagArray = explode(',', $tags);
                                        $limitedTagArray = array_slice($tagArray, 0, 3);
                                    @endphp
                                    @foreach ($limitedTagArray as $tag)
                                        <li>
                                            <p class="common-pills2 bg-light text-dark rounded-pill px-2 py-1 mb-0 small">
                                                {{ $tag }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div
                                class="main-slider main-slider-listicles owl-carousel owl-theme rounded-2 overflow-hidden mb-2">
                                @foreach ($img as $item1)
                                    <div class="video-bg video-bg2">
                                        <div class="row align-items-center g-0">
                                            <div class="col-lg-7 p-3">
                                                @php
                                                    $Imgdescription = preg_replace(
                                                        '/<\/?p>/',
                                                        '',
                                                        $item1->gallery_img_desc,
                                                    );
                                                @endphp
                                                <p class="mb-0 small"> {!! $Imgdescription !!} </p>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="video-btn-center listicle-img11 h-100">
                                                    <div class="video-content bg-5 h-100"
                                                        style="background-image: url('{{ asset('assets/list_image') }}/{{ $item1->gallery_image }}'); background-position: center center; background-repeat: no-repeat; background-size: cover;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row align-items-center mt-3 listicle-card-footer gx-0">
                                <div class="col-auto">
                                    <span
                                        class="listicle-date-pill d-inline-flex align-items-center px-3 py-1 bg-light text-dark rounded-pill small">
                                        <i class="fa fa-calendar me-2" style="color: var(--mainColor);"></i>
                                        {{ $formattedDate }}
                                    </span>
                                </div>
                                <div class="col text-end">
                                    <div class="listicle-social-group d-inline-flex gap-2">
                                        <a href="#"
                                            class="listicle-social-icon d-flex align-items-center justify-content-center"
                                            title="facebook">
                                            <img src="{{ asset('assets/icons/facebook.png') }}" alt="facebook"
                                                class="listicle-social-img">
                                        </a>
                                        <a href="#"
                                            class="listicle-social-icon d-flex align-items-center justify-content-center"
                                            title="x">
                                            <img src="{{ asset('assets/icons/x.png') }}" alt="x"
                                                class="listicle-social-img">
                                        </a>
                                        <a href="#"
                                            class="listicle-social-icon d-flex align-items-center justify-content-center"
                                            title="linkedin">
                                            <img src="{{ asset('assets/icons/linkedin.png') }}" alt="linkedin"
                                                class="listicle-social-img">
                                        </a>
                                        <a href="#"
                                            class="listicle-social-icon d-flex align-items-center justify-content-center"
                                            title="instagram">
                                            <img src="{{ asset('assets/icons/instagram.png') }}" alt="instagram"
                                                class="listicle-social-img">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </div>
    <div class="blog-cards">
        <div class="team-area ptb-20">
            <div class="container-block-fluid">
                <!-- Updated heading for Check Autism Shorts to match Listicles -->
                <div style="text-align: center; margin-bottom: 36px; margin-top: 24px;">
                    <h2
                        style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                        Check Autism Shorts</h2>
                    <div
                        style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                </div>
                <div class="row g-2">
                    @php
                        // dd($interestedShorts);
                    @endphp
                    @forelse ($interestedShorts as $item)
                        @php
                            // dd($item['shorts_thumbnail']);
                        @endphp
                        <div class="col-lg-3 col-md-6">
                            <div class="single-team-inner text-center bg-white rounded-3 shadow-sm"
                                style="padding: 0.5rem;" data-aos="fade-up" data-aos-duration="1200">
                                <div class="thumb blog-card-thumb" style="margin-bottom: 0.5rem;">
                                    <img id="responsive-image" class="rounded-3 w-100"
                                        src="{{ asset('assets/shorts_image') }}/{{ $item['shorts_thumbnail'] }}"
                                        alt="img">
                                </div>

                                <div class="hover-details-wrap">
                                    <a href="{{ route('homepage_shorts') }}" class="text-decoration-none">
                                        <div class="hover-details-inner">
                                            @php
                                                $desc = strip_tags(html_entity_decode($item['shorts_description']));
                                            @endphp
                                            <p class="mb-0 small text-white">
                                                {{ strlen($desc) > 90 ? substr($desc, 0, 89) . '...' : $desc }}
                                            </p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.page-title-area').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.ad-wrapper').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#sortOptions').change(function(e) {
                $(this).closest('form').submit();
                // e.preventDefault();
                // var selectedValue = $(this).val();
                // console.log(selectedValue);

                // $.ajaxSetup({
                //     headers: {
                //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //     }
                // });
                // $.ajax({
                //     type: "POST",
                //     url: "{{ route('homepage_artical') }}",
                //     data: {
                //         sortOption: selectedValue,
                //     },

                //     success: function(response) {
                //         console.log(response);
                //     }
                // });
            })
        });
    </script>
@endsection
