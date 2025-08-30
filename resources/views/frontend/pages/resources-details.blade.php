{{-- old ui with dynamic data start --}}
{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="team-details-page ">
        <div class="container-fluid">
            <div class="">
                <div class="">
                    @php
                        use Carbon\Carbon;
                    @endphp
                    <div class="row align-items-start  aos-init aos-animate" data-aos="fade-up" data-aos-duration="1600">
                        <div class=" col-xl-5 col-lg-5 ps-0 resourcesDetails-image aos-init aos-animate mb-0"
                            data-aos="fade-up" data-aos-duration="800">
                            <div class="page-info-rank mb-2 ">
                                <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                                <a class=" text-decoration-none" href="{{ route('download_resource') }}">Resources</a>
                                <a class=" text-decoration-none"
                                    href="#">{{ substr($resource->res_title, 0, 15) }}</a>
                            </div>
                            <div class="thumb image-hover-animate ms-0 me-0 aos-init aos-animate " id=""
                                data-aos="fade-up" data-aos-duration="1200">
                                <img src="{{ asset('assets/resource_image') }}/{{ $resource->res_thumbnail }}"
                                    alt="img">
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
                                <button id="addHosts" class="   fs-6 default-btn px-4 py-2 he-50 w-100">
                                    Save for Later</button>
                                <button id="addHosts"
                                    @if (!Auth::user()) class="fs-6 default-btn px-4 py-2 he-50 w-100 notLoggedIn"
                                    @else
                                    class="fs-6 default-btn px-4 py-2 he-50 w-100 dbtn"
                                    data-res-id ="{{ $resource->res_id }}" @endif>
                                    Download</button>
                            </div>
                        </div>
                        <div class="pe-0 col-xl-7 col-lg-7 col-12  mt-4 pt-2">
                            <div class="team-details-info event-details-info d-flex flex-column justify-content-center  aos-init aos-animate mobile-content-spacing"
                                data-aos="fade-up" data-aos-duration="1600">
                                <h1 class="w-500">{{ $resource->res_title }}</h1>
                                <div class="d-flex mt-2 flex-wrap">
                                    @isset($categories)
                                        @forelse ($categories as $item)
                                            <span class="common-pills2 w-auto mx-1">{{ $item->res_category_name }}</span>
                                        @empty
                                        @endforelse
                                    @endisset
                                    <div class="ms-lg-4">
                                        <span class="modal-star fs-14 bg-green">0 ★</span>
                                        <span class="modal-review-name mb-1 d-inline-block ms-2">0 Ratings&nbsp;
                                            &amp;&nbsp;0 Reviews</span>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Description</span>
                                    </div>
                                    <div class="col-lg-10">

                                        <p class="content mb-3 mt-2" id="half-content">{!! \Illuminate\Support\Str::limit(preg_replace('/^<p>(.*?)<\/p>$/s', '$1', $resource->res_description), 100) !!}

                                        </p>
                                        <p class="content d-none mb-3 mt-2" id="full-content">{!! preg_replace('/^<p>(.*?)<\/p>$/s', '$1', $resource->res_description) !!}
                                        </p>
                                        <div>
                                            <div class="d-flex align-items-baseline">
                                                <span class="more-anchor  mb-3  dec-show-more">Show More <span
                                                        class="ms-2 fs-10"><i class="fa fa-chevron-down"></i></span></span>
                                                <span class="more-anchor d-none  mb-3  dec-show-less">Show less <span
                                                        class="ms-2 fs-10"><i class="fa fa-chevron-up"></i></span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @isset($resource->res_attributes)
                                    <div class="Resources-attribute row ">
                                        <div class="col-lg-2">
                                            <span class="d-block col-fade  font-600 fs-14">Attributes</span>

                                        </div>
                                        <div class="col-lg-10">

                                            <p class="half-attribute">
                                                {!! \Illuminate\Support\Str::limit(preg_replace('/^<p>(.*?)<\/p>$/s', '$1', $resource->res_attributes), 100) !!}
                                            </p>
                                            <p class="d-none full-attribute">
                                                {!! preg_replace('/^<p>(.*?)<\/p>$/s', '$1', $resource->res_attributes) !!}

                                            </p>
                                            <div>
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor  mb-3  attr-show-more">Show More <span
                                                            class="ms-2 fs-10"><i class="fa fa-chevron-down"></i></span></span>
                                                    <span class="more-anchor  mb-3  d-none attr-show-less">Show less <span
                                                            class="ms-2 fs-10"><i class="fa fa-chevron-up"></i></span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endisset
                                <div class="Resources-specs mt-3 row">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Resource Specs</span>

                                    </div>
                                    <div class="col-lg-10">
                                        @php
                                            $file_size_mb = number_format($resource->file_size, 3);
                                            $datetime = new DateTime($resource->res_publish_dt);
                                            $date = $datetime->format('d M Y');
                                            $getName = get_contributer_name($item->res_contributor);
                                        @endphp
                                        <div class="d-flex justify-content-start align-items-center gap-3 flex-wrap">
                                            <div class="FType shadow w-147">
                                                <p class="text-capitalize"><i class="fa fa-file me-2 text-success"></i><span
                                                        class="w-500">{{ $resource->file_type }}</span></p>
                                            </div>
                                            <div class="FSize shadow w-147">
                                                <p><i class="fa fa-save me-2 text-main-color"></i><span
                                                        class="w-500">{{ $file_size_mb }}MB</span></p>
                                            </div>
                                            <div class="FPages shadow w-147 ">
                                                <p><i class="fa fa-book me-2 text-light-blue"></i><span
                                                        class="w-500">{{ $resource->res_page_count }}
                                                        Pages</span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="Statistic-specs mt-3 row">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Usage Statistics</span>

                                    </div>
                                    <div class="col-lg-10">

                                        <div class="d-flex justify-content-start align-items-center gap-3 flex-wrap">
                                            <div class="FPages shadow ">
                                                <p><span class=" text-light-blue"> <i class="fa fa-calendar me-1 "></i>
                                                    </span><span class="w-500">{{ $date }}</span></p>
                                            </div>
                                            <div class="FType shadow ">
                                                <p class=""><span class=" badge-soft-success background-none"><i
                                                            class="fa fa-file me-1"></i> </span><span
                                                        class="w-500">{{ $resource->res_view_count }}
                                                        Views</span></p>
                                            </div>
                                            <div class="FSize shadow">
                                                <p><span class=" text-main-color"> <i class="fa fa-download me-1"></i>

                                                    </span><span class="w-500"
                                                        id="downloadCount">{{ $resource->download_count }}
                                                        Downloads</span>
                                                </p>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <div class="contridetails mt-3 row">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Contributor</span>

                                    </div>
                                    <div class="col-lg-10">

                                        <div class="d-flex justify-content-start align-items-center gap-3 flex-wrap">

                                            <div class="FPages shadow ">
                                                <p><span class=" badge-soft-purple background-none"><i
                                                            class="fa fa-user me-1"></i>
                                                        {{ $resource->getAuthorName->name }}</span><br>
                                                    @php
                                                    @endphp
                                                    @forelse (explode(',', $resource->getAuthorName->designation) as $deg)
                                                        <span class="common-pills2">{{ trim($deg) }}</span>
                                                    @empty
                                                    @endforelse
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="disclaimer-attribute shadow p-2 row mt-3">

                                    <div class="col-lg-12">

                                        <p class="fs-13">
                                            <span class="font-600 fs-14">Disclaimer : </span>
                                            The downloadable resources on this site are sourced from public repositories and
                                            contributions from our community members for general use. While we strive to
                                            ensure compliance, any copyrighted material inadvertently included will be
                                            promptly removed upon notification. These materials are intended for personal or
                                            classroom use only and may not be sold for monetary gain. Downloads will always
                                            be FREE for registered users.

                                        </p>

                                    </div>
                                </div>
                                <div class="rounded  pt-3   mt-4 ">
                                    <div class="row border-py align-items-center">
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-6">
                                            <span class="add-info">Ratings & Reviews</span>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-6 text-end">
                                            @php
                                                $rrating = getResourcereviewRating($resource->res_id);
                                            @endphp
                                            <div id="ratingSectionWrapper">
                                                @include('frontend.Partials.resource_rating_section', [
                                                    'resource' => $resource,
                                                ])
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div>
                                    @if (count($rrating) > 0)
                                        <div class="row mt-4">
                                            @php
                                                $ratingsCount = getResourceRatingsCount($resource->res_id);
                                                $reviewsCount = getResourceReviewsCount($resource->res_id);
                                                $rrating = getResourcereviewRating($resource->res_id);
                                                $oneStarRating = getResourceStarCount($resource->res_id, 1);
                                                $twoStarRating = getResourceStarCount($resource->res_id, 2);
                                                $threeStarRating = getResourceStarCount($resource->res_id, 3);
                                                $fourStarRating = getResourceStarCount($resource->res_id, 4);
                                                $fiveStarRating = getResourceStarCount($resource->res_id, 5);
                                                $sumRatings =
                                                    $oneStarRating +
                                                    $twoStarRating +
                                                    $threeStarRating +
                                                    $fourStarRating +
                                                    $fiveStarRating;

                                                $fiveStarWidth = $sumRatings
                                                    ? ($fiveStarRating / $sumRatings) * 100
                                                    : 0;
                                                $fourStarWidth = $sumRatings
                                                    ? ($fourStarRating / $sumRatings) * 100
                                                    : 0;
                                                $threeStarWidth = $sumRatings
                                                    ? ($threeStarRating / $sumRatings) * 100
                                                    : 0;
                                                $twoStarWidth = $sumRatings ? ($twoStarRating / $sumRatings) * 100 : 0;
                                                $oneStarWidth = $sumRatings ? ($oneStarRating / $sumRatings) * 100 : 0;
                                                $averageRating = $sumRatings
                                                    ? ($fiveStarRating * 5 +
                                                            $fourStarRating * 4 +
                                                            $threeStarRating * 3 +
                                                            $twoStarRating * 2 +
                                                            $oneStarRating * 1) /
                                                        $sumRatings
                                                    : 0;
                                            @endphp
                                            <div class="col-lg-8">
                                                <div class="row align-items-center">
                                                    <div class="col-lg-3 text-center">
                                                        <div>
                                                            <span class="rate-anly">{{ number_format($averageRating, 1) }}
                                                                <span class="">★</span></span>
                                                        </div>
                                                        <p class="fs-13 color-6a text-muted">{{ $ratingsCount }} Ratings
                                                            &amp;
                                                            {{ $reviewsCount }} Reviews</p>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <div>
                                                            <div class="rateing-bar">
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <span class="star-indicator">5 ★</span>
                                                                    </div>
                                                                    <div class="w-75">
                                                                        <div class="rateing-bar-bg">
                                                                            <span class="bg-green rateing-bar-data"
                                                                                style="width: {{ $fiveStarWidth }}%;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <span
                                                                            class="fs-13 color-6a text-muted">{{ $fiveStarRating }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <span class="star-indicator">4 ★</span>
                                                                    </div>
                                                                    <div class="w-75">
                                                                        <div class="rateing-bar-bg">
                                                                            <span class="bg-green rateing-bar-data"
                                                                                style="{{ $fourStarWidth }}%;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <span
                                                                            class="fs-13 color-6a text-muted">{{ $fourStarRating }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <span class="star-indicator">3 ★</span>
                                                                    </div>
                                                                    <div class="w-75">
                                                                        <div class="rateing-bar-bg">
                                                                            <span class="bg-green rateing-bar-data"
                                                                                style="width: {{ $threeStarWidth }}%;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <span
                                                                            class="fs-13 color-6a text-muted">{{ $threeStarRating }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <span class="star-indicator">2 ★</span>
                                                                    </div>
                                                                    <div class="w-75">
                                                                        <div class="rateing-bar-bg">
                                                                            <span class="bg-yellow rateing-bar-data"
                                                                                style="width: {{ $twoStarWidth }}%;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <span
                                                                            class="fs-13 color-6a text-muted">{{ $twoStarRating }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center">
                                                                    <div>
                                                                        <span class="star-indicator">1 ★</span>
                                                                    </div>
                                                                    <div class="w-75">
                                                                        <div class="rateing-bar-bg">
                                                                            <span class="bg-tomato rateing-bar-data"
                                                                                style="width: {{ $oneStarWidth }}%;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <span
                                                                            class="fs-13 color-6a text-muted">{{ $oneStarRating }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 text-end">
                                                <div>
                                                    <div class="d-flex justify-content-lg-end">
                                                        <div>
                                                            <div class="progress-circle p10">
                                                                <span>{{ number_format($averageRating, 1) }}</span>
                                                                <div class="left-half-clipper">
                                                                    <div class="first50-bar"></div>
                                                                    <div class="value-bar"></div>
                                                                </div>

                                                            </div>
                                                            <p class="text-center">Performance</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-comments">
                                            @forelse ($rrating as $item)
                                                @php
                                                @endphp
                                                <div class="single-product-comment">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div>
                                                                <span class="modal-star bg-green">{{ $item->r_rating }}
                                                                    ★</span>
                                                                <span class="review-modal-headline">
                                                                    @if ($item->r_rating == 1)
                                                                        Poor
                                                                    @elseif ($item->r_rating == 2)
                                                                        Average
                                                                    @elseif ($item->r_rating == 3)
                                                                        Good
                                                                    @elseif ($item->r_rating == 4)
                                                                        Very Good
                                                                    @elseif ($item->r_rating == 5)
                                                                        Fabulous!
                                                                    @endif
                                                                </span>
                                                            </div>
                                                            <div class="my-2 fs-14">
                                                                @if ($item->r_title != null || $item->r_title != '')
                                                                    <p class="mb-0 font-600">{{ $item->r_title }}</p>
                                                                @endif
                                                                <p class="mb-0 font-400">{{ $item->r_msg }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-lg-0 my-2">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                                <div>
                                                                    @php
                                                                        $name = get_author_data($item->u_id);
                                                                    @endphp
                                                                    <span
                                                                        class="modal-review-name">{{ $name->name }}</span>
                                                                    <svg width="14" height="14"
                                                                        viewBox="0 0 12 12"
                                                                        xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                                        <g>
                                                                            <circle cx="6" cy="6" r="6"
                                                                                fill="#878787">
                                                                            </circle>
                                                                            <path stroke="#FFF" stroke-width="1.5"
                                                                                d="M3 6l2 2 4-4" fill="#26BC4E"></path>
                                                                        </g>
                                                                    </svg>
                                                                    @php

                                                                        $dateTimeString = trim(
                                                                            str_replace(
                                                                                ['am', 'pm'],
                                                                                '',
                                                                                $item->r_date .
                                                                                    ' ' .
                                                                                    substr($item->r_time, 0, 5),
                                                                            ),
                                                                        );
                                                                        $postDate = Carbon::createFromFormat(
                                                                            'Y-m-d H:i',
                                                                            $item->r_date .
                                                                                ' ' .
                                                                                substr($item->r_time, 0, 5),
                                                                            'Asia/Kolkata',
                                                                        );
                                                                        $currentDateTime = Carbon::now('Asia/Kolkata');
                                                                        $interval = $postDate->diff($currentDateTime);
                                                                        if ($interval->y > 0) {
                                                                            $timeDifference =
                                                                                $interval->y .
                                                                                ' year' .
                                                                                ($interval->y > 1 ? 's' : '') .
                                                                                ' ago';
                                                                        } elseif ($interval->m > 0) {
                                                                            $timeDifference =
                                                                                $interval->m .
                                                                                ' month' .
                                                                                ($interval->m > 1 ? 's' : '') .
                                                                                ' ago';
                                                                        } elseif ($interval->d > 0) {
                                                                            $timeDifference =
                                                                                $interval->d .
                                                                                ' day' .
                                                                                ($interval->d > 1 ? 's' : '') .
                                                                                ' ago';
                                                                        } elseif ($interval->h > 0) {
                                                                            $timeDifference =
                                                                                $interval->h .
                                                                                ' hour' .
                                                                                ($interval->h > 1 ? 's' : '') .
                                                                                ' ago';
                                                                        } elseif ($interval->i > 0) {
                                                                            $timeDifference =
                                                                                $interval->i .
                                                                                ' minute' .
                                                                                ($interval->i > 1 ? 's' : '') .
                                                                                ' ago';
                                                                        } else {
                                                                            $timeDifference = 'just now';
                                                                        }
                                                                    @endphp
                                                                    <p class="d-none modal-review-date-hidden">
                                                                        {{ $timeDifference }}</p>
                                                                    <span class="blue-tick text-muted fs-13 ms-2">Certified
                                                                        User</span>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                            @endforelse
                                        </div>
                                    @else
                                        <p>No review found given</p>
                                    @endif
                                    <div class="row align-items-baseline border-py">
                                        <div class="col-lg-7">

                                            <span class="add-info">Report infringement issues <i
                                                    class="fa fa-question-circle" title=""></i></span>

                                        </div>
                                        <div class="col-lg-5 text-lg-end">
                                            <button type="btn" id="ask-now-ajkfn"
                                                class="onefpqifnep border-1p">Contact
                                                Us</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
    @endphp
    <section class="sec-pad  light-blue-bg">
        <div class="p-container">
            <span class="product-inner-product-name text-center d-block mb-5">Similar Resources you may be interested in
            </span>
            <div class="blog-slider owl-carousel owl-theme owl-loaded owl-drag">
                <div class="owl-stage-outer">
                    <div class="owl-stage"
                        style="transform: translate3d(-1395px, 0px, 0px); transition: all; width: 4188px;">
                        @forelse ($relatedResources as $index=>$item)
                            @php
                            @endphp
                            @if ($index == 3 || $index == 4 || $index == 5)
                                <div class="owl-item active" style="width: 465.333px;">
                                    <div class="aos-init aos-animate" data-aos="fade-up" data-aos-duration="800">
                                        <div class="might-like-card">
                                            <div class="row align-items-center">
                                                <div class="col-lg-5 col-md-5 col-sm-5 col-5 resposive-image">
                                                    <img src="{{ asset('assets/resource_image') }}/{{ $item->res_thumbnail }}"
                                                        class="img-fluid w-100 h-100" alt="">
                                                </div>
                                                <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                    <span
                                                        class="add-info d-block fs-22">{{ substr($item->res_title, 0, 15) }}...</span>
                                                    <div class="">
                                                        <span class="modal-star fs-14 bg-green">0 ★</span>
                                                        <span
                                                            class="modal-review-name mb-1 d-inline-block ms-2"><span>0</span>
                                                            Ratings & <span>0</span> Reviews</span>
                                                    </div>
                                                    <a href="#" class="m-show-now">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="owl-item cloned" style="width: 465.333px;">
                                    <div class="aos-init aos-animate" data-aos="fade-up" data-aos-duration="800">
                                        <div class="might-like-card">
                                            <div class="row align-items-center">
                                                <div class="col-lg-5 col-md-5 col-sm-5 col-5 resposive-image">
                                                    <img src="{{ asset('assets/resource_image') }}/{{ $item->res_thumbnail }}"
                                                        class="img-fluid w-100 h-100" alt="">
                                                </div>
                                                <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                    <span class="add-info d-block fs-22">{{ $item->res_title }}</span>
                                                    <div class="">
                                                        <span class="modal-star fs-14 bg-green">0 ★</span>
                                                        <span
                                                            class="modal-review-name mb-1 d-inline-block ms-2"><span>0</span>
                                                            Ratings & <span>0</span> Reviews</span>
                                                    </div>
                                                    <a href="#" class="m-show-now">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                        @endforelse
                    </div>
                </div>
                <div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><i
                            class="bx bx-chevrons-left"></i></button><button type="button" role="presentation"
                        class="owl-next"><i class="bx bx-chevrons-right"></i></button></div>
                <div class="owl-dots disabled"><button role="button" class="owl-dot active"><span></span></button></div>
            </div>
        </div>
    </section>
    <div class="modal" tabindex="-1" id="addRateReviewModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center justify-content-start gap-3">
                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0">Add Rate & Review</h2>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="  mt-3 ">
                        <div class="d-flex justify-content-start align-items-center gap-4">
                            <h5 class="card-title mb-0">Rate Resource</h5>
                            <fieldset class="star-rating star-rating-class  hidelabels">

                                <input type="radio" title="Very Bad" class="starRating" id="rating-1" name="rating"
                                    data-value="1">

                                <input type="radio" title="Bad" class="starRating" id="rating-2" name="rating"
                                    data-value="2">

                                <input type="radio" title="Good" class="starRating" id="rating-3" name="rating"
                                    data-value="3">

                                <input type="radio" title="Very Good" class="starRating" id="rating-4"
                                    name="rating" data-value="4">

                                <input type="radio" title="Excellent" class="starRating" id="rating-5"
                                    name="rating" data-value="5">
                            </fieldset>
                        </div>
                        @if (Auth::check())
                            <form action="#" method="POST" id="reviewratingForm" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="user_id" id="u_id" value="{{ Auth::user()->u_id }}"
                                    hidden="">
                                <input type="hidden" name="res_id" id="res_id" value="{{ $resource->res_id }}"
                                    hidden="">
                                <input type="hidden" name="star_rating" id="star_rating">
                                <h5 class="card-title">Your Feedback On Resource</h5>

                                <div class="form-group mt-4">
                                    <textarea class="form-control h-auto" id="description" name="review_description"
                                        placeholder="Describe your overall feedback on this Resource ." rows="5"></textarea>
                                </div>
                                <div class="form-group mt-4">
                                    <label for="title">Title (optional)</label>
                                    <input type="text" class="form-control" name="review_title" id="title"
                                        value="" placeholder="Review title...">
                                </div>
                                <div class="py-2 w-100 mb-2">
                                    <button
                                        class="default-btn width-190  rounded px-4 py-2 he-50 width-190 bg-main-color text-white float-end "
                                        id="reviewFormSubmit">
                                        Submit</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="editRateResourceModalDiv" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="editHostModalContent">
                <div class="modal-header border-0">
                    <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                        <h5 id="editHostEmail">Rate Product</h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ">
                    <div class="">
                        <fieldset class="star-rating hidelabels">
                            <label for="rating-1">1</label>
                            <input type="radio" class="starRating1" id="rating-1" name="rating" data-value="1" />
                            <label for="rating-2">2</label>
                            <input type="radio" class="starRating1" id="rating-2" name="rating" data-value="2" />
                            <label for="rating-3">3</label>
                            <input type="radio" class="starRating1" id="rating-3" name="rating" data-value="3" />
                            <label for="rating-4">4</label>
                            <input type="radio" class="starRating1" id="rating-4" name="rating" data-value="4" />
                            <label for="rating-5">5</label>
                            <input type="radio" class="starRating1" id="rating-5" name="rating" data-value="5" />
                        </fieldset>
                        <form action="#" method="POST" id="editReviewratingForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id" id="u_id" hidden>
                            <input type="hidden" name="res_id" id="r_id" hidden>
                            <input type="hidden" name="review_id" id="review_id" hidden>
                            <input type="hidden" name="star_rating1" id="star_rating1">
                            <h5 class="card-title">Review this product</h5>

                            <div class="form-group mt-4">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" name="review_description" placeholder="Description..."
                                    rows="3"></textarea>
                            </div>
                            <div class="form-group mt-4">
                                <label for="title">Title (optional)</label>
                                <input type="text" class="form-control" name="review_title" id="title"
                                    value="" placeholder="Review title...">
                            </div>
                            <div class="py-2 w-100 mb-2">
                                <button type="button" id="editReviewFormSubmit"
                                    class="default-btn width-190  rounded px-4 py-2 he-50 width-190 bg-main-color text-white float-end ">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" tabindex="-1" id="confirmDownloadModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <div class="d-flex align-items-center justify-content-start gap-3">
                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0">Confirm Download</h2>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="  mt-3 ">
                        <p class="mb-1">You can download <span class=" w-600 text-main-color">5</span> resources per
                            day. Downloads are
                            always <span class="text-main-color w-600">FREE</span>.</p>
                        <p>This is your <span class="text-main-color w-600">No. <span id="userCount">3</span></span> for
                            today.</p>
                        <div class="downloadSecBtn">
                            <button class="default-btn float-end successDownloadBtn"
                                data-bs-dismiss="modal">Download</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="successDownloadModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <div class="d-flex align-items-center justify-content-start gap-3">
                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0">File Successfully Downloaded</h2>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="  mt-3 ">
                        <p class="mb-1">Want to contribute your resources?Visit the Resources section in your admin panel
                            for details</p>
                        <div class="text-center mb-3">

                            <span
                                class="py-2 px-3  bg-light-pink shadow fs-4 w-500 text-center mt-3 w-auto border-1p">Thank
                                You !</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection --}}
{{-- @section('script')
    <script>
        $(document).on('click', '.dec-show-more', function(e) {
            e.preventDefault();
            $('.dec-show-more').addClass('d-none');
            $('#half-content').addClass('d-none');
            $('#full-content').removeClass('d-none');
            $('.dec-show-less').removeClass('d-none');
        })
        $(document).on('click', '.dec-show-less', function(e) {
            e.preventDefault();
            $('.dec-show-less').addClass('d-none');
            $('#full-content').addClass('d-none');
            $('#half-content').removeClass('d-none');
            $('.dec-show-more').removeClass('d-none');
        })
        $(document).on('click', '.attr-show-more', function(e) {
            e.preventDefault();
            $('.attr-show-more').addClass('d-none');
            $('.half-attribute').addClass('d-none');
            $('.full-attribute').removeClass('d-none');
            $('.attr-show-less').removeClass('d-none');
        })
        $(document).on('click', '.attr-show-less', function(e) {
            e.preventDefault();
            $('.attr-show-less').addClass('d-none');
            $('.full-attribute').addClass('d-none');
            $('.half-attribute').removeClass('d-none');
            $('.attr-show-more').removeClass('d-none');
        })
    </script>
    <script>
        var downloadModal;
        $(document).on('click', '.dbtn', function(e) {
            e.preventDefault();
            let id = $(this).data('res-id');
            $.ajax({
                type: 'GET',
                url: "{{ route('download_resource_check') }}",
                data: {
                    res_id: id,
                },
                success: function(response) {
                    if (response.status == 200) {
                        var nowLimit = response.userlimit + 1;
                        var downloadModal = new bootstrap.Modal(document.getElementById(
                            'confirmDownloadModal'), {
                            keyboard: false
                        });
                        $('#confirmDownloadModal .successDownloadBtn').attr('data-res-id', id);
                        $('#confirmDownloadModal').find('#userCount').text(nowLimit);
                        downloadModal.show();
                    } else if (response.status == 413) {
                        var nowLimit = response.userlimit + 1;
                        var downloadModal = new bootstrap.Modal(document.getElementById(
                            'confirmDownloadModal'), {
                            keyboard: false
                        });
                        $('#confirmDownloadModal').find('#userCount').text(nowLimit);
                        $('.downloadSecBtn').html('');
                        downloadModal.show();
                    } else if (response.status == 401) {
                        new Notify({
                            status: 'error',
                            title: 'Login Required',
                            text: 'You must log in to download this resource',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else {
                        new Notify({
                            status: 'error',
                            title: 'Try After Sometime',
                            text: 'Try after Sometime',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }
                },
                error: function(xhr) {

                }
            });
        });
        $(document).on('click', '.notLoggedIn', function(e) {
            e.preventDefault();
            new Notify({
                status: 'error',
                title: 'Login Required',
                text: 'You must log in to download this resource',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 2000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
        });
        $(document).on('click', '.successDownloadBtn', function(e) {
            e.preventDefault();
            if (downloadModal) {
                downloadModal.hide();
            }
            let id = $(this).data('res-id');
            $.ajax({
                type: 'POST',
                url: "{{ route('download_resource') }}",
                data: {
                    res_id: id,
                },
                success: function(response) {
                    console.log(response);
                    console.log(response.status);
                    if (response.status === 413) {
                        new Notify({
                            status: 'error',
                            title: 'Limit Exceed',
                            text: 'You can download 5 resource per day.',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else if (response.status === 200) {
                        console.log(response.filePath);
                        const link = document.createElement('a');
                        link.href = response.filePath;
                        link.download = response.filename;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('get_rating_section') }}",
                            data: {
                                res_id: id
                            },
                            success: function(response) {
                                $('#ratingSectionWrapper').html(response
                                    .html);
                            }
                        });
                    } else if (response.status === 401) {
                        new Notify({
                            status: 'error',
                            title: 'Login Required',
                            text: 'You must log in to download this resource',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else {
                        new Notify({
                            status: 'error',
                            title: 'Try After Sometime',
                            text: 'Try after Sometime',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        new Notify({
                            status: 'error',
                            title: 'Login Required',
                            text: 'You must log in to download this resource',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else if (xhr.status === 404) {
                        alert('File not found.');
                    }
                }
            });
            var successModal = new bootstrap.Modal(document.getElementById('successDownloadModal'), {
                keyboard: false
            });
            successModal.show();
        });
    </script>
    <script>
        $('.starRating').on('click', function() {
            var value = $(this).data('value');
            $('#star_rating').val(value);
            $('.starRating').removeClass('selected');
            $(this).prevAll('.starRating').addBack().addClass('selected');
            $('.text').hide();
            $('.text[data-value="' + value + '"]').show();
        });
    </script>
    <script>
        $('.starRating1').on('click', function() {
            var value = $(this).data('value');
            $('#star_rating1').val(value);
            $('.starRating1').removeClass('selected');
            $(this).prevAll('.starRating1').addBack().addClass('selected');
            $('.text').hide();
            $('.text[data-value="' + value + '"]').show();
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#reviewFormSubmit').on('click', function(e) {
                e.preventDefault();
                FormSubmit();
            });
            $('#reviewratingForm').on('submit', function(e) {
                e.preventDefault();
                FormSubmit();
            });
            function FormSubmit() {
                let isValid = true;
                if ($('#reviewratingForm #star_rating').val() == "" || $('#reviewratingForm #star_rating').val() ==
                    null) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    $('#reviewratingForm .stars').focus();
                    isValid = false;
                } else if (($('#reviewratingForm #description').val().trim().length > 0) && ($(
                        '#reviewratingForm #description').val().trim().length < 10)) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    $('#reviewratingForm #description').focus();
                    isValid = false;
                }
                if (isValid) {
                    $('#reviewFormSubmit').text("");
                    $('#reviewFormSubmit').attr('disabled', true);
                    $('#reviewFormSubmit').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#reviewratingForm')[0]);
                    $.ajax({
                        url: "{{ route('resource_review_added') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Review submitted successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Review Submited",
                                    text: 'Review Submited successfully',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 3000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                                window.location.reload();
                            } else if (response.status == 400) {
                                Snackbar.show({
                                    text: 'Review submission Failed',
                                    pos: 'bottom-center'
                                });
                                $('#reviewFormSubmit').text("");
                                $('#reviewFormSubmit').attr('disabled', false);
                                $('#reviewFormSubmit').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 3000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Snackbar.show({
                                text: 'Review submission Failed',
                                pos: 'bottom-center'
                            });
                            $('#reviewFormSubmit').text("");
                            $('#reviewFormSubmit').attr('disabled', false);
                            $('#reviewFormSubmit').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
                                text: 'Review Submission failed ',
                                effect: 'fade',
                                speed: 300,
                                showIcon: true,
                                showCloseButton: true,
                                autoclose: true,
                                autotimeout: 3000,
                                gap: 20,
                                distance: 20,
                                type: 1,
                                position: 'right top'
                            });
                        }
                    });
                }
            }
        });
    </script>
    <script>
        function editRateResourceModal(uId, rId, rating) {
            var editRateModal = new bootstrap.Modal(document.getElementById('editRateResourceModalDiv'), {
                keyboard: false
            });
            console.log(rating[0]);
            console.log(rating[0]['r_title']);
            $('#editRateResourceModalDiv #u_id').val(uId);
            $('#editRateResourceModalDiv #r_id').val(rId);
            $('#editRateResourceModalDiv #review_id').val(rating[0]['r_id']);
            $('#editRateResourceModalDiv #star_rating1').val(rating[0]['r_rating']);
            $('#editRateResourceModalDiv #description').text(rating[0]['r_msg']);
            $('.starRating1').prop('checked', false);

            if (rating[0]['r_rating']) {
                $('#editRateResourceModalDiv #rating-' + rating[0]['r_rating']).prop('checked', true);
            }
            if (rating[0]['r_title'] !== null) {
                $('#editRateResourceModalDiv #title').text(rating[0]['r_title']);
                $('#editRateResourceModalDiv #title').val(rating[0]['r_title']);
            }
            editRateModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#editReviewFormSubmit').on('click', function(e) {
                e.preventDefault();
                EditFormSubmit();
            });

            $('#editReviewratingForm').on('submit', function(e) {
                e.preventDefault();
                EditFormSubmit();
            });

            function EditFormSubmit() {
                let isValid = true;
                if ($('#editReviewratingForm #star_rating1').val() == "" || $('#editReviewratingForm #star_rating1')
                    .val() ==
                    null) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    $('#editReviewratingForm .stars').focus();
                    isValid = false;
                } else if (($('#editReviewratingForm #description').val().trim().length > 0) && ($(
                        '#editReviewratingForm #description').val().trim().length < 10)) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    $('#editReviewratingForm #description').focus();
                    isValid = false;
                }
                if (isValid) {
                    $('#editReviewFormSubmit').text("");
                    $('#editReviewFormSubmit').attr('disabled', true);
                    $('#editReviewFormSubmit').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#editReviewratingForm')[0]);
                    console.log("form data added");
                    $.ajax({
                        url: "{{ route('resource_review_edited_post') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Review submitted successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Review Submited",
                                    text: 'Review Submited successfully',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 3000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                                window.location.reload();
                            } else if (response.status == 400) {
                                Snackbar.show({
                                    text: 'Review submission Failed',
                                    pos: 'bottom-center'
                                });
                                $('#reviewFormSubmit').text("");
                                $('#reviewFormSubmit').attr('disabled', false);
                                $('#reviewFormSubmit').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 3000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Snackbar.show({
                                text: 'Error submitting review. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.error(xhr.responseText);
                            $('#reviewFormSubmit').text("");
                            $('#reviewFormSubmit').attr('disabled', false);
                            $('#reviewFormSubmit').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
                                text: 'Review Submission failed ',
                                effect: 'fade',
                                speed: 300,
                                showIcon: true,
                                showCloseButton: true,
                                autoclose: true,
                                autotimeout: 3000,
                                gap: 20,
                                distance: 20,
                                type: 1,
                                position: 'right top'
                            });
                        }
                    });
                }
            }
        });
    </script>
@endsection --}}
{{-- old ui with dynamic data end --}}
{{-- new ui integration start --}}
@extends('frontend.layout.master_layout2')
@section('style')
    <style>
        .resource-detail-hero {
            background: linear-gradient(to bottom, #f8f9fa, #fff);
        }

        .resource-cover-wrapper:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        .btn-primary:hover {
            background: #0052a3 !important;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: #0066cc !important;
            color: white !important;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .share-buttons .btn:hover {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .author-image:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }

        .resource-item:hover {
            transform: translateX(5px);
            transition: transform 0.3s ease;
        }

        .preview-images img:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        @media (max-width: 991.98px) {
            .resource-info {
                padding-left: 0 !important;
            }

            .preview-images {
                grid-template-columns: 1fr !important;
            }
            
            /* Mobile resource detail fixes */
            .resourcesDetails-image {
                margin-bottom: 1.5rem !important;
            }
            
            .resourcesDetails-image .thumb {
                margin: 0 !important;
                width: 100% !important;
            }
            
            .resourcesDetails-image .thumb img {
                width: 100% !important;
                max-width: none !important;
                border-radius: 8px;
            }
            
            .mobile-content-spacing {
                margin-top: 1.5rem !important;
                padding-top: 0 !important;
            }
        }
    </style>
@endsection
@section('main-content')
    <!-- Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <!-- Cover Image - Square -->
                <div class="col-md-4">
                    <div class="resource-cover-wrapper" style="aspect-ratio: 1/1; max-width: 300px; margin: 0 auto;">
                        <img src="{{ asset('assets/resource_image') }}/{{ $resource->res_thumbnail }}" alt="Resource Cover"
                            class="img-fluid rounded shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <!-- Resource Info -->
                <div class="col-md-8">
                    <div class="resource-info ps-md-4">
                        <h1 class="mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">
                            {{ $resource->res_title }}</h1>
                        @php
                            $file_size_mb = number_format($resource->file_size, 3);
                            $datetime = new DateTime($resource->res_publish_dt);
                            $date = $datetime->format('d M Y');
                            $getName = get_contributer_name($resource->res_contributor);
                        @endphp
                        <!-- Metadata -->
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                <i class="fa fa-file me-1"></i> {{ $resource->file_type }}
                            </span>
                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                <i class="fa fa-search me-1"></i> {{ $file_size_mb }} MB
                            </span>
                            <span class="badge bg-info rounded-pill px-3 py-2">
                                <i class="fa fa-download me-1"></i> {{ $resource->download_count }} Downloads
                            </span>
                            <span class="badge bg-dark rounded-pill px-3 py-2">
                                <i class="fa fa-calendar me-1"></i> Published: {{ $date }}
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="lead mb-4" style="color: #666; font-size: 1.1rem;">
                            {!! substr(preg_replace('/^<p>(.*?)<\/p>$/s', '$1', $resource->res_description), 0, 239) !!} ... <a href="#description">Read More</a>
                        </p>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3">
                            {{-- <a href="#" class="btn btn-primary px-4 py-2">
                                <i class="fa fa-download me-2"></i>Download Resource
                            </a> --}}

                            @if (!Auth::user())
                                <a class="btn btn-primary px-4 py-2 notLoggedIn">
                                    <i class="fa fa-download me-2"></i>Download Resource
                                </a>
                            @else
                                <a class="btn btn-primary px-4 py-2 dbtn" data-res-id ="{{ $resource->res_id }}">
                                    <i class="fa fa-download me-2"></i>Download Resource
                                </a>
                            @endif

                            <div class="dropdown">
                                <button class="btn btn-outline-secondary px-4 py-2" type="button"
                                    data-bs-toggle="dropdown">
                                    <i class="fa fa-share me-2"></i>Share
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i
                                                class="fab fa-facebook me-2"></i>Facebook</a></li>
                                    <li><a class="dropdown-item" href="#"><i
                                                class="fab fa-twitter me-2"></i>Twitter</a></li>
                                    <li><a class="dropdown-item" href="#"><i
                                                class="fab fa-linkedin me-2"></i>LinkedIn</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-link me-2"></i>Copy
                                            Link</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About This Resource Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4" id="description"
                        style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">About This
                        Resource</h2>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <p class="mb-4" style="color: #666; font-size: 1.1rem;">
                                {!! preg_replace('/^<p>(.*?)<\/p>$/s', '$1', $resource->res_description) !!}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About the Author Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">About the
                        Author</h2>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-3 text-center mb-4 mb-md-0">
                                    @if (
                                        $resource->getAuthorName->profile_image === '' ||
                                            $resource->getAuthorName->profile_image === null ||
                                            $resource->getAuthorName->profile_image === ' ')
                                        <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                            alt="Author" class="rounded-circle"
                                            style="width: 150px; height: 150px; object-fit: cover;">
                                    @else
                                        <img src="{{ asset('assets/profile_image') }}/{{ $resource->getAuthorName->profile_image }}"
                                            alt="Author" class="rounded-circle"
                                            style="width: 150px; height: 150px; object-fit: cover;">
                                    @endif
                                    {{-- <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8ZmVtYWxlfGVufDB8fDB8fHww"
                                        alt="Author" class="rounded-circle"
                                        style="width: 150px; height: 150px; object-fit: cover;"> --}}
                                </div>
                                <div class="col-md-9">
                                    <h3 class="h4 mb-2" style="color: #333; font-weight: 600;">
                                        {{ $resource->getAuthorName->name }}</h3>
                                    <p class="text-muted mb-3">{{ $resource->getAuthorName->userdetails->user_short_desc }}
                                    </p>
                                    <p class="mb-3" style="color: #666;">
                                        {{ $resource->getAuthorName->userdetails->user_long_desc }}
                                    </p>
                                    <div class="d-flex gap-3">
                                        {{-- <a href="#" class="text-primary"><i class="fa fa-linkedin fa-lg"></i></a>
                                        <a href="#" class="text-primary"><i class="fa fa-instagram fa-lg"></i></a>
                                        <a href="#" class="text-primary"><i class="fa fa-facebook fa-lg"></i></a> --}}
                                        @if ($resource->getAuthorName->userdetails->linkedin && $resource->getAuthorName->userdetails->linkedin != null)
                                            <a href="{{ $resource->getAuthorName->userdetails->linkedin }}"
                                                class="text-primary"><i class="fa fa-linkedin fa-lg"></i></a>
                                        @else
                                            <a href="#" class="text-primary social-icon-dissable"><i
                                                    class="fa fa-linkedin fa-lg"></i></a>
                                        @endif
                                        @if ($resource->getAuthorName->userdetails->instagram && $resource->getAuthorName->userdetails->instagram != null)
                                            <a href="{{ $resource->getAuthorName->userdetails->instagram }}"
                                                class="text-primary"><i class="fa fa-instagram fa-lg"></i></a>
                                        @else
                                            <a href="#" class="text-primary social-icon-dissable"><i
                                                    class="fa fa-instagram fa-lg"></i></a>
                                        @endif
                                        @if ($resource->getAuthorName->userdetails->facebook && $resource->getAuthorName->userdetails->facebook != null)
                                            <a href="{{ $resource->getAuthorName->userdetails->facebook }}"
                                                class="text-primary"><i class="fa fa-facebook fa-lg"></i></a>
                                        @else
                                            <a href="#" class="text-primary social-icon-dissable"><i
                                                    class="fa fa-facebook fa-lg"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Resources Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">Other Resources
            </h2>
            <div class="row g-4">
                
                @php
                    // dd($relatedResources);
                @endphp
                @forelse ($relatedResources as $item)
                    <div class="col-md-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="{{ asset('assets/resource_image') }}/{{ $item->res_thumbnail }}"
                                class="card-img-top" alt="Resource" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title" style="font-weight: 600;">{{ strlen($item->res_title) > 16 ? substr($item->res_title, 0, 15).''.'...': $item->res_title }}</h5>
                                <p class="card-text text-muted small">{!! strlen($item->res_description) > 61 ? substr($item->res_description, 0, 60).''.'...': $item->res_description !!}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-primary">{{ $item->file_type }}</span>
                                    @if (!Auth::user())
                                    <a class="btn btn-sm btn-outline-primary notLoggedIn">Download</a>
                                    @else
                                    <a class="btn btn-sm btn-outline-primary dbtn" data-res-id ="{{ $item->res_id }}">Download</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse

            </div>
        </div>
    </section>

    <!-- Download Disclaimer -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="alert alert-info mb-0" role="alert">
                <i class="fa fa-info-circle me-2"></i>
                This resource is provided for educational purposes only. Please respect copyright and usage rights. For any
                queries about usage or permissions, please contact our support team.
            </div>
        </div>
    </section>
    {{-- Modal section start --}}
    <div class="modal" tabindex="-1" id="confirmDownloadModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <div class="d-flex align-items-center justify-content-start gap-3">
                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0">Confirm Download</h2>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="  mt-3 ">
                        <p class="mb-1">You can download <span class=" w-600 text-main-color">5</span> resources per
                            day. Downloads are
                            always <span class="text-main-color w-600">FREE</span>.</p>
                        <p>This is your <span class="text-main-color w-600">No. <span id="userCount">3</span></span> for
                            today.</p>
                        <div class="downloadSecBtn">
                            <button class="default-btn float-end successDownloadBtn" data-res-id=""
                                data-bs-dismiss="modal">Download</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="successDownloadModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <div class="d-flex align-items-center justify-content-start gap-3">
                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0">File Successfully Downloaded</h2>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="  mt-3 ">
                        <p class="mb-1">Want to contribute your resources?Visit the Resources section in your admin panel
                            for details</p>
                        <div class="text-center mb-3">

                            <span
                                class="py-2 px-3  bg-light-pink shadow fs-4 w-500 text-center mt-3 w-auto border-1p">Thank
                                You !</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        var downloadModal;
        $(document).on('click', '.dbtn', function(e) {
            e.preventDefault();
            let id = $(this).data('res-id');
            $.ajax({
                type: 'GET',
                url: "{{ route('download_resource_check') }}",
                data: {
                    res_id: id,
                },
                success: function(response) {
                    if (response.status == 200) {
                        var nowLimit = response.userlimit + 1;
                        var downloadModal = new bootstrap.Modal(document.getElementById(
                            'confirmDownloadModal'), {
                            keyboard: false
                        });
                        $('#confirmDownloadModal .successDownloadBtn').removeAttr('data-res-id');
                        $('#confirmDownloadModal .successDownloadBtn').attr('data-res-id', id);
                        $('#confirmDownloadModal').find('#userCount').text(nowLimit);
                        downloadModal.show();
                    } else if (response.status == 413) {
                        var nowLimit = response.userlimit + 1;
                        var downloadModal = new bootstrap.Modal(document.getElementById(
                            'confirmDownloadModal'), {
                            keyboard: false
                        });
                        $('#confirmDownloadModal').find('#userCount').text(nowLimit);
                        $('.downloadSecBtn').html('');
                        downloadModal.show();
                    } else if (response.status == 401) {
                        new Notify({
                            status: 'error',
                            title: 'Login Required',
                            text: 'You must log in to download this resource',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else {
                        new Notify({
                            status: 'error',
                            title: 'Try After Sometime',
                            text: 'Try after Sometime',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }
                },
                error: function(xhr) {

                }
            });
        });
        $(document).on('click', '.notLoggedIn', function(e) {
            e.preventDefault();
            new Notify({
                status: 'error',
                title: 'Login Required',
                text: 'You must log in to download this resource',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 2000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
        });
        $(document).on('click', '.successDownloadBtn', function(e) {
            e.preventDefault();
            if (downloadModal) {
                downloadModal.hide();
            }
            let id = $(this).attr('data-res-id');
            $.ajax({
                type: 'POST',
                url: "{{ route('download_resource') }}",
                data: {
                    res_id: id,
                },
                success: function(response) {
                    if (response.status === 413) {
                        new Notify({
                            status: 'error',
                            title: 'Limit Exceed',
                            text: 'You can download 5 resource per day.',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else if (response.status === 200) {
                        const link = document.createElement('a');
                        link.href = response.filePath;
                        link.download = response.filename;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('get_rating_section') }}",
                            data: {
                                res_id: id
                            },
                            success: function(response) {
                                $('#ratingSectionWrapper').html(response
                                    .html);
                            }
                        });
                    } else if (response.status === 401) {
                        new Notify({
                            status: 'error',
                            title: 'Login Required',
                            text: 'You must log in to download this resource',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else {
                        new Notify({
                            status: 'error',
                            title: 'Try After Sometime',
                            text: 'Try after Sometime',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        new Notify({
                            status: 'error',
                            title: 'Login Required',
                            text: 'You must log in to download this resource',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    } else if (xhr.status === 404) {
                        new Notify({
                            status: 'error',
                            title: 'File not found.',
                            text: 'Try After Some Time',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }
                }
            });
            var successModal = new bootstrap.Modal(document.getElementById('successDownloadModal'), {
                keyboard: false
            });
            successModal.show();
        });
    </script>
@endsection
{{-- new ui integration end --}}
