@extends('frontend.layout.master_layout2')
@section('main-content')
    {{-- header carousel start --}}
    {{-- <div>
        <div class="masonry-post1 position-relative pt-4">
            <div class="text-center">
                <!-- Start Post Category Tag -->
                <div class="mx-auto p-4 post-block">
                    <h1 class="display-4 fw-bold">Thank you For <br>Subscribe
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#0d96e4"
                            class="bi bi-check-circle-fill" viewBox="0 0 16 16"> <!-- Fill with color code -->
                            <path
                                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                        </svg>

                    </h1>
                </div>
                <!-- /.End Post Category Tag -->
                <h2 class="fw-semibold mb-3" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                    title="" data-bs-original-title="#">

                    <a href="#"></a>
                </h2>
            </div>
        </div>
    </div> --}}
    {{-- header carousel end --}}
    {{-- text after header carousel start --}}
    <div class="py-5">
        <div class="container py-3">
            <div class="text-center">
                <h1 class="display-4 fw-bold"><span
                    class="underline position-relative text-primary">Thank You </span> for Subscribing
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#0d96e4"
                        class="bi bi-check-circle-fill" viewBox="0 0 16 16"> <!-- Fill with color code -->
                        <path
                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                    </svg>
                </h1>
                <h5>We look forward to keep you Autism updated and motivated!
                </h5>
            </div>
            <div class="row">
                <div class="col-md-7 col-lg-8 content">
                    {{-- <div class="text-center ">
                        <div class="col-xl-12  text-center">
                            <!-- Start Title -->

                            <h1 class="display-4 fw-bold"><span
                                    class="underline position-relative text-primary">Welcome</span> to
                                our
                                Autism Awareness Blog</h1>
                            <!-- /.End Title -->
                            <!-- Start Short Sescription -->
                            <p class="fs-17">This blog is dedicated to Autism Awareness, Understanding, and Empowerment.
                                Here, we
                                aim to provide valuable knowledge and support, as we explore unique experiences and share
                                insights
                                to help navigate this journey together. Let's empower each other through knowledge and
                                understanding.</p>
                            <!-- /.End Short Sescription -->
                        </div>
                    </div> --}}
                    <div class="row g-4 g-xl-5 mt-5">
                        <!-- Start Grid Post -->
                        {{-- Feature start  --}}

                        <!-- /.End Grid Post -->
                        {{-- Feature End  --}}
                        @php
                            $postCount = 0;
                            $isLastPage = $allPost->currentPage() == $allPost->lastPage();
                            $postsOnLastPage = $allPost->total() % $allPost->perPage();
                        @endphp
                        @forelse ($allPost as $item)
                            @php
                                $tags = $item->tags;
                                $tagArray = explode(',', $tags);
                                foreach ($tagArray as $key => $tag) {
                                    $tagArray[$key] = ucwords(trim($tag));
                                }
                                $capitalizedTags = implode('-', $tagArray);
                            @endphp
                            <!-- Start Grid Post -->
                            <div class="col-sm-6 col-md-12 col-lg-6 post grid-post" data-aos="fade" data-aos-delay="400">
                                <div class="grid-post__thumb position-relative">
                                    <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"
                                        class="align-items-center d-flex justify-content-center overflow-hidden position-relative rounded-3 thumb-overlay">
                                        <figure class="w-100 m-0">
                                            <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                                class="img-fluid w-100" alt=""
                                                style="object-fit: cover; height: 300px;">
                                        </figure>
                                        <div
                                            class="bottom-0 opacity-0 position-absolute start-0 thumb-content top-0 w-100 z-index-1">
                                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                                <h4 class="d-inline-block fs-12 fw-medium l-spacing-2 link text-white">
                                                    Continue Reading <i class="fa fa-angle-right text-white"></i></h4>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.image -->
                                </div>
                                @php
                                    $tags = $item->tags;
                                    $tagArray = explode(',', $tags);
                                    foreach ($tagArray as $key => $tag) {
                                        $tagArray[$key] = ucwords(trim($tag));
                                    }
                                    $capitalizedTags = implode('-', $tagArray);
                                    $cat = getBlogCat($item->category_id);

                                @endphp
                                <div class="post-info text-center">
                                    <div class="bg-white m-auto position-relative post-header z-index-1">
                                        <!-- Start Category --><a href="#"
                                            class="entry-cat mb-1 d-block fw-semibold">{{ $cat->category_name }}</a>
                                        <!-- /.End Category -->
                                        <!-- Start Post Title -->
                                        <h5 class="post-title fw-bold mb-3" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                            data-bs-placement="top" title=""
                                            data-bs-original-title="{{ strip_tags($item->blog_name) }}">
                                            @php
                                                $blog_title =
                                                    strlen($item->blog_name) > 69
                                                        ? substr($item->blog_name, 0, 58) . '...'
                                                        : $item->blog_name;
                                            @endphp
                                            <a
                                                href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title !!}</a>
                                        </h5>
                                        <!-- /.End Post Title -->
                                        <!-- Start Author Info -->
                                        @php
                                            $get_author_name = get_Author_name($item->blog_author_id);
                                        @endphp
                                        <ul
                                            class="authar-info d-flex flex-wrap fs-13 justify-content-center list-unstyled m-0 text-capitalize">
                                            <li data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                                title="" data-bs-original-title="Comming Soon"><a href="#"><i
                                                        class="ti-comment"></i>0 Comment</a></li>
                                            <li><a href="#"><i class="ti-user"></i>By
                                                    {{ $get_author_name }}</a></li>
                                        </ul>
                                        <!-- /.End Author Info -->
                                    </div>
                                    <p class="mb-0"></p>
                                </div>
                                @php
                                    $postCount++;
                                @endphp

                            </div>
                            <!-- /.End Grid Post -->
                            @php
                                // dd($item);
                            @endphp
                            {{-- @if ($loop->last)
                                <div class="col-md-12 post grid-post hidden-section" data-aos="fade" data-aos-delay="400"
                                    style="box-shadow: 0 30px 50px rgba(11, 8, 8, 0.1); border-radius: 10px; background-color: rgb(255, 230, 190);">
                                    <div class=" mt-3" id="news">
                                        <div class="row justify-content-around ">
                                            <div class="col-lg-12">
                                                <div class="" style="padding-bottom: 48px; padding-top: 10px;">
                                                    <div class="row g-0 align-items-center">
                                                        <div class="col-md-8">
                                                            <div class="card-body">
                                                                <h3 class="card-title fw-bold pb-3">Subscribe to our
                                                                    Awesome Newsletters</h3>
                                                                <p class="entry-cat mb-1 d-block pb-4">Be a part of our
                                                                    ever-growing community of 10,000+ members directly
                                                                    connected with the Autism cause.</p>
                                                                <form action="" method="POST" id="subscriptionForm">
                                                                    @csrf
                                                                    <div class="mb-3 d-flex align-items-center">
                                                                        <input type="email" class="form-control"
                                                                            id="emailInput" name="subEmail"
                                                                            placeholder="Enter your email">
                                                                        <button type="submit" class="btn btn-primary mx-3"
                                                                            id="subscribe_btn">Subscribe</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">

                                                            <img src="your-image-url.jpg" class="img-fluid rounded-end "
                                                                alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif --}}

                        @empty
                        @endforelse
                        <!-- Start Pagination-->
                        {{-- @if (!empty($allPost))
                            {{ $allPost->onEachSide(0)->links() }}
                        @endif --}}
                        @if (!empty($allPost))
                            @if ($allPost->lastPage() > 1)
                                <nav
                                    class="align-items-center border-top d-flex flex-wrap justify-content-center justify-content-sm-between mt-5 pagination">
                                    <ul class="list-unstyled m-0 pages mt-3">
                                        @if ($allPost->currentPage() > 1)
                                            <li><a href="{{ $allPost->previousPageUrl() }}">&laquo;</a></li>
                                        @endif
                                        @for ($i = 1; $i <= $allPost->lastPage(); $i++)
                                            <li class="{{ $allPost->currentPage() == $i ? 'active' : '' }}">
                                                <a href="{{ $allPost->url($i) }}">{{ $i }}</a>
                                            </li>
                                        @endfor

                                        @if ($allPost->currentPage() < $allPost->lastPage())
                                            <li><a href="{{ $allPost->nextPageUrl() }}">&raquo;</a></li>
                                        @endif
                                    </ul>
                                    <div class="ms-3 ms-sm-0 mt-3">
                                        <a class="btn btn-primary btn-sm" href="{{ $allPost->nextPageUrl() }}">Next<i
                                                class="fa-solid fa-arrow-right ms-2"></i></a>
                                    </div>
                                    <script>
                                        $(document).ready(function() {
                                            $('#subscriptionBtn').click(function(e) {
                                                e.preventDefault();
                                                $('html, body').animate({
                                                    scrollTop: $('#news').offset().top
                                                }, 'slow');
                                            });
                                        });
                                    </script>
                                </nav>
                            @endif
                        @endif
                        <!-- End Pagination-->
                    </div>


                </div>

                <script>
                    $(document).ready(function() {

                        if ($('.pages li.active a').text() === '1') {
                            $('.hidden-section').show();
                        } else {
                            $('.hidden-section').hide();
                        }
                    });
                </script>
                <div class="col-md-5 col-lg-4 ps-xxl-5 mt-5  sidebar">
                    {{-- <div class="mb-5 ">
                        <img src={{ asset('img/side.jpeg') }} alt="img" width="100%" class="rounded-3">
                    </div> --}}

                    <div class="mb-4">
                        <!-- Start Title -->
                        <h4 class="fw-semibold mb-3 text-capitalize">Search <span
                                class="underline position-relative text-primary">Articles</span>
                        </h4>
                        <!-- /.End Title -->
                        <div class="border rounded-3 p-4">
                            <div class="input-group flex-nowrap"> <span class="input-group-text" id="addon-wrapping"><i
                                        class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" class="form-control" placeholder="Type and hit enter">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <!-- Start Title -->
                        <h4 class="fw-semibold mb-3 text-capitalize">Latest <span
                                class="underline position-relative text-primary">Posts</span>
                        </h4>
                        <!-- /.End Title -->
                        <div class="border rounded-3 p-4">
                            <div class="news-list">
                                @forelse ($lastestPost as $item)
                                    @php
                                        $tags = $item->tags;
                                        $tagArray = explode(',', $tags);
                                        foreach ($tagArray as $key => $tag) {
                                            $tagArray[$key] = ucwords(trim($tag));
                                        }
                                        $capitalizedTags = implode('-', $tagArray);
                                    @endphp
                                    <!-- Start News Item -->
                                    <div class="news-list-item d-flex border-bottom py-3">
                                        <div class="flex-shrink-0 img-wrapper">
                                            <!-- Start Image Thumb -->
                                            <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"
                                                class="thumb position-relative d-block overflow-hidden position-relative rounded">
                                                <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                                    alt="" height="85" width="115"> </a>
                                            <!-- /.End Image Thumb -->
                                        </div>
                                        <div class="flex-grow-1 p-post ms-3">
                                            <!-- Start Title -->
                                            @php
                                                $title = strip_tags($item->blog_name);
                                                $blog_title =
                                                    strlen($title) > 40 ? substr($title, 0, 40) . '...' : $title;
                                            @endphp
                                            <h4 class="fs-16 fw-bold mb-2 overflow-hidden" data-bs-toggle="tooltip"
                                                data-bs-trigger="hover" data-bs-placement="top" title=""
                                                data-bs-original-title="{{ strip_tags($item->blog_name) }}"><a
                                                    href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title !!}</a>
                                            </h4>
                                            <!-- /.End Title -->
                                            <!-- Start Author Info -->
                                            <ul
                                                class="authar-info d-flex flex-wrap fs-13 list-unstyled m-0 text-capitalize">
                                                <li data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                    data-bs-placement="top" title=""
                                                    data-bs-original-title="Comming Soon"><a href="#"><i
                                                            class="ti-comment"></i>0 Comment</a></li>
                                            </ul>
                                            <!-- /.End Author Info -->
                                        </div>
                                    </div>
                                    <!-- /.End News Item -->
                                @empty
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <!-- Start Title -->
                        <h4 class="fw-semibold mb-3 text-capitalize">Latest <span
                                class="underline position-relative text-primary">Shorts</span>
                        </h4>
                        <!-- /.End Title -->
                        <div class="border rounded-3 p-4">
                            <div class="news-list">
                                @forelse ($lastestShorts as $item)
                                    <!-- Start News Item -->
                                    <div class="news-list-item d-flex border-bottom py-3">
                                        <div class="flex-shrink-0 img-wrapper">
                                            <!-- Start Image Thumb -->
                                            <a href="#"
                                                class="thumb position-relative d-block overflow-hidden position-relative rounded">
                                                <img src="{{ asset('assets/shorts_image') }}/{{ $item->shorts_thumbnail }}"
                                                    alt="" height="85" width="115"> </a>
                                            <!-- /.End Image Thumb -->
                                        </div>
                                        <div class="flex-grow-1 p-post ms-3">
                                            @php
                                                $text = strip_tags($item->shorts_description);
                                                $shorts_description =
                                                    str_replace(
                                                        '&nbsp;',
                                                        '',
                                                        htmlspecialchars_decode(
                                                            strlen($text) > 20
                                                                ? substr($text, 0, 25) . '...'
                                                                : $text,
                                                        ),
                                                    );
                                                // dd($shorts_description);
                                            @endphp
                                            <!-- Start Author Info -->
                                            {{-- <h4 class="fs-16 fw-bold mb-2 overflow-hidden"><;'a
                                                    href="#">{!! $shorts_description !!}</a>
                                            </h4> --}}
                                            <!-- /.End Author Info -->
                                            <h4 class="fs-16 fw-bold mb-2 overflow-hidden">
                                                <a href="#">{{ $shorts_description }}</a>
                                            </h4>
                                            <!-- /.End Title -->
                                            <!-- Start Author Info -->

                                        </div>
                                    </div>
                                    <!-- /.End News Item -->
                                @empty
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <!-- Start Title -->
                        <h4 class="fw-semibold mb-3 text-capitalize">Select <span
                                class="underline position-relative text-primary">Topics</span>
                        </h4>
                        <!-- /.End Title -->
                        <ul
                            class="border category-list fs-15 fw-medium list-unstyled m-0 overflow-hidden position-relative ps-0 py-4 rounded-3">
                            @php
                                // dd($allCategory)
                            @endphp
                            @forelse ($allCategory as $cat)
                                @php
                                    $checkBlogCategoryHasProduct = checkBlogCategoryHasProduct($cat->category_id);
                                @endphp
                                <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a href="#"
                                        style="color:black">{{ $cat->category_name }}
                                        <span>{{ $checkBlogCategoryHasProduct }}</span></a> </li>
                            @empty
                            @endforelse
                        </ul>
                    </div>
                    <div class="mb-4">
                        <!-- Start Title -->
                        <h4 class="fw-semibold mb-3 text-capitalize">Tag <span
                                class="underline position-relative text-primary">Clouds</span>
                        </h4>
                        <!-- /.End Title -->
                        <!-- Start Tags -->
                        <div class="ui tag labels">
                            @php
                                $totalTagsCount = 0;
                                $displayedTags = [];
                            @endphp

                            @foreach ($tagsArray as $tags)
                                @php
                                    $tags = explode(',', $tags);
                                    $tags = array_unique($tags);
                                @endphp
                                @foreach ($tags as $tag)
                                    @if ($totalTagsCount < 10 && !in_array($tag, $displayedTags))
                                        <a href="#"
                                            class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">{{ $tag }}</a>
                                        @php
                                            $totalTagsCount++;
                                            $displayedTags[] = $tag;
                                        @endphp
                                    @endif
                                    @if ($totalTagsCount >= 10)
                                    @break
                                @endif
                            @endforeach
                            @if ($totalTagsCount >= 10)
                            @break
                        @endif
                    @endforeach
                    {{-- <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">Beauty</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">summerholidays</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">health</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">superfood</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">yoga</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">travelling</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">sport</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">Katy
                                B</a> <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">Music</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">Lifestyle</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">jamie
                                oliver</a>
                            <a href="#"
                                class="d-inline-block fs-13 fw-medium label mb-2 ms-3 position-relative px-3 py-2 ui">healthyfood</a> --}}
                </div>
                <!-- /.End Tags -->
            </div>
        </div>
    </div>
</div>
</div>
{{-- text after header carousel end --}}
{{-- modal start --}}
{{-- <div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="align-items-center d-flex justify-content-center text-center vh-100 bg-grey">
            <div class="container m-auto py-5">
                <div class="row justify-content-center">
                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5 col-xxl-4">
                        <div class="p-4 p-sm-5 rounded-4 shadow bg-white">
                            <div class="text-center mb-4">
                                <h3 class="fw-semibold">Thank you for Subscribe !<span
                                        class="underline position-relative text-primary"></span></h3>
                            </div>
                            <p class="mb-2 text-start"></p>
                            <div class="d-sm-flex justify-content-between small mb-4">
                                <button type="submit" class=" close btn btn-primary btn-lg w-100">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
{{-- modal end --}}



@include('frontend.include.footer2')
@endsection
@section('script')
<script>
    function isValidEmail(email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).ready(function() {
        $('#subscribe_btn').click(function(e) {
            e.preventDefault();
            if ($('#emailInput').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Email To Subscribe',
                    pos: 'bottom-center'
                });
                $('#emailInput').focus();
            } else if (!isValidEmail($('#emailInput').val())) {
                Snackbar.show({
                    text: 'Please Enter a Valid Email Address',
                    pos: 'bottom-center'
                });
                $('#emailInput').focus();
            } else {
                $.ajax({
                    url: '{{ route('check_email_exist') }}',
                    type: 'POST',
                    data: {
                        email: $('#emailInput').val()
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            var formData = new FormData($('#subscriptionForm')[0]);
                            $.ajax({
                                url: '{{ route('sub_by_email') }}',
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    if (response.status == 200) {
                                        window.location.href =
                                            '{{ route('success_page') }}';
                                        // $("#myModal").css("display", "block");
                                        // $(".close").click(function() {
                                        //     $("#myModal").css("display",
                                        //         "none");
                                        // });
                                        // setTimeout(function() {
                                        //     $("#myModal").css("display",
                                        //         "none");
                                        // }, 3000);
                                        // $('#emailInput').val('');
                                    } else if (response.status == 300) {
                                        // Handle error
                                    }
                                }
                            });
                        } else if (response.status == 400) {
                            // Email already exists, show error message
                            Snackbar.show({
                                text: 'Email already exists',
                                pos: 'bottom-center'
                            });
                        }
                    }
                });
            }
        });
    });
</script>
@endsection
