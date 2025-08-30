@extends('frontend.layout.master_layout2')
@section('main-content')
<section class="container-fluid ps-0 pe-0 mb-4" style="position: relative; background: url('{{ asset('assets/images/title-bg.jpg') }}') repeat-x center center/contain;">
    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.8); z-index: 1;"></div>
    <div class="d-flex flex-column align-items-center justify-content-center py-4" style="position: relative; z-index: 2;">
        <h1 class="text-white mb-0 fw-bold text-center">Articles for Autism Motivation</h1>
        
        <div class="search-banner-box px-0 py-0 d-flex flex-column align-items-center w-100" style="max-width: 600px; background: none; box-shadow: none;">
            <form class="search-form w-100 d-flex flex-column align-items-center gap-2" style="max-width: 500px;">
                <div class="d-flex justify-content-center gap-4 mt-2">
                    <label class="form-check-label d-flex align-items-center gap-1 text-white">
                        <input class="form-check-input" type="radio" name="searchType" value="list" checked>
                        <span style="font-size:1.1rem;">Search by list style</span>
                    </label>
                    <label class="form-check-label d-flex align-items-center gap-1 text-white">
                        <input class="form-check-input" type="radio" name="searchType" value="date">
                        <span style="font-size:1.1rem;">Search by dates</span>
                    </label>
                </div>
                <div class="input-group rounded-pill overflow-hidden" style="height:40px; background: rgba(0,0,0,0.5);">
                    <input type="search" class="form-control border-0 ps-4 bg-transparent text-white" placeholder="Search Articles" style="font-size:1.05rem; height:40px; color: #fff; background:#fff !important;">
                    <button class="btn btn-primary d-flex align-items-center justify-content-center px-4" type="submit" style="border-top-right-radius: 50rem; border-bottom-right-radius: 50rem; height:40px;">
                        <i class="fa fa-search" style="font-size:1.2rem;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
    // Remove old tab switch logic, not needed for new design
</script>
    
    <div class="blog-area ">
        <div class="container-block-fluid">
            <div class="row g-4 justify-content-center">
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
                            <div class="ad-area pt-20 pb-20 px-0 aos-init aos-animate" data-aos="fade-up"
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
                            </div>
                        @endif
                        <div class="col-lg-4 col-md-6 mb-2">
                            <div class="single-blog-inner h-100" data-aos="fade-up" data-aos-duration="800">
                                <div class="thumb">
                                    <a class="read-more-btn"
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                        <img class="responsive-shorts-img"
                                            src="{{ asset('assets/blog_image') }}/{{ $item1->blog_thumbnail }}"
                                            alt="img">
                                    </a>
                                    <ul class="blog-meta">
                                        @php
                                            $author_name = get_Author_name($item->blog_author_id);

                                            $date = $item->blogs_publish_dt;
                                            $formattedDate = explode(' ', $date);
                                            $formattedDate = implode(' ', array_slice($formattedDate, 0, 3));
                                        @endphp
                                        <li><i class="fa fa-user-o" style="color: #fff;"></i> Author: {{ $author_name }}</li>
                                        <li><i class="fa fa-calendar" style="color: #fff;"></i> Date: {{ $formattedDate }}</li>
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
                                    <a class="read-more-btn"
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"><i
                                            class="bx bx-chevron-right"></i></a>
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
    <div class="listicle-card">
        <div class="container-fluid">
            <div class="align-items-center d-flex my-3">
                <hr class="flex-grow-1 m-0" style="border-color: rgba(0,0,0,0.1);"> 
                <span class="fs-2 fw-bold px-3 text-dark">Check Autism <span class="style-line" style="color: var(--mainColor);">Listicles</span></span>
                <hr class="flex-grow-1 m-0" style="border-color: rgba(0,0,0,0.1);">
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
                                <h3 class="title listicle-card-heading fw-bold mb-2" style="color: var(--mainColor);">{{ $list->list_title }}</h3>
                                <ul class="listicles-pills d-flex gap-2 flex-wrap">
                                    @php
                                        $tags = $list->list_meta_keywords;
                                        $tagArray = explode(',', $tags);
                                        $limitedTagArray = array_slice($tagArray, 0, 3);
                                    @endphp
                                    @foreach ($limitedTagArray as $tag)
                                        <li>
                                            <p class="common-pills2 bg-light text-dark rounded-pill px-2 py-1 mb-0 small">{{ $tag }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="main-slider main-slider-listicles owl-carousel owl-theme rounded-2 overflow-hidden mb-2">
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
                                    <span class="listicle-date-pill d-inline-flex align-items-center px-3 py-1 bg-light text-dark rounded-pill small">
                                        <i class="fa fa-calendar me-2" style="color: var(--mainColor);"></i> {{ $formattedDate }}
                                    </span>
                                </div>
                                <div class="col text-end">
                                    <div class="listicle-social-group d-inline-flex gap-2">
                                        <a href="#" class="listicle-social-icon d-flex align-items-center justify-content-center" title="facebook">
                                            <img src="{{ asset('assets/icons/facebook.png') }}" alt="facebook" class="listicle-social-img">
                                        </a>
                                        <a href="#" class="listicle-social-icon d-flex align-items-center justify-content-center" title="x">
                                            <img src="{{ asset('assets/icons/x.png') }}" alt="x" class="listicle-social-img">
                                        </a>
                                        <a href="#" class="listicle-social-icon d-flex align-items-center justify-content-center" title="linkedin">
                                            <img src="{{ asset('assets/icons/linkedin.png') }}" alt="linkedin" class="listicle-social-img">
                                        </a>
                                        <a href="#" class="listicle-social-icon d-flex align-items-center justify-content-center" title="instagram">
                                            <img src="{{ asset('assets/icons/instagram.png') }}" alt="instagram" class="listicle-social-img">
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
                <div class="align-items-center d-flex my-3">
                    <hr class="flex-grow-1 m-0" style="border-color: rgba(0,0,0,0.1);"> 
                    <span class="fs-2 fw-bold px-3 text-dark">Check Autism <span class="style-line" style="color: var(--mainColor);">Shorts</span></span>
                    <hr class="flex-grow-1 m-0" style="border-color: rgba(0,0,0,0.1);">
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
                            <div class="single-team-inner text-center bg-white rounded-3 shadow-sm" style="padding: 0.5rem;" data-aos="fade-up" data-aos-duration="1200">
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
    </div>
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
