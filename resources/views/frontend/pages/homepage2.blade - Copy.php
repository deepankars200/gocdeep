@extends('frontend.layout.master_layout2')

@section('main-content')
    @php
        use Carbon\Carbon;
    @endphp
    <!-- Search Overlay -->
    {{-- <div class="search-overlay">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="search-overlay-layer"></div>
                <div class="search-overlay-layer"></div>
                <div class="search-overlay-layer"></div>

                <div class="search-overlay-close">
                    <span class="search-overlay-close-line"></span>
                    <span class="search-overlay-close-line"></span>
                </div>

                <div class="search-overlay-form">
                    <form>
                        <input type="text" class="input-search" placeholder="Search here...">
                        <button type="submit"><i class='bx bx-search'></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End Search Overlay -->

    <!-- Start Breaking News Area -->
    {{-- <div class=" container-fluid ">
        <div class="news-banner">
            <div class="row d-flex flex-wrap-reverse">
                <div class="col-lg-9">
                    <div class="breaking-news-area ">
                        <div class="">
                            <div class="breaking-news-content breaking-news-content1">
                                <div class="">
                                    <span>Breaking  New News</span>
                                    @if (count($breakingNews) == 0)
                                        <p>Comming Soon</p>
                                    @else
                                        <div class="breaking-news-slider  owl-carousel owl-theme">
                                            @forelse ($breakingNews as $item)
                                                <a href="#">
                                                    <p>{{ $item->news_title }}</p>
                                                </a>
                                            @empty
                                            @endforelse
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="blog-details-right-area  ">
                        <div class="blog-widget blog-widget2 search-widget" data-aos="fade-up" data-aos-duration="800">
                            <form action="{{ route('homepage_search_page', ['source' => 'homepage_search']) }}"
                                method="POST" class="search-form search-form1" id="SearchFromForBlog">
                                @csrf
                                <input type="search" class="form-control form-control1" name="searchText" id="search_input"
                                    placeholder="Search...">
                                <button type="button" id="submitBtnForBlog">
                                    <a href="#">
                                        <i class="bx bx-search"></i></a>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End Breaking News Area -->

    <!-- Start Info Boxes Section -->
    <div class="info-boxes-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="info-box box-1" data-aos="fade-up" data-aos-duration="800">
                        <div class="content-left">
                            <h3>Resources</h3>
                            <a href="#" class="read-more">Learn More <i class="bx bx-chevron-right"></i></a>
                        </div>
                        <div class="icon-right">
                            <i class="bx bx-book-content"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box box-2" data-aos="fade-up" data-aos-duration="1000">
                        <div class="content-left">
                            <h3>Community</h3>
                            <a href="#" class="read-more">Join Now <i class="bx bx-chevron-right"></i></a>
                        </div>
                        <div class="icon-right">
                            <i class="bx bx-group"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box box-3" data-aos="fade-up" data-aos-duration="1200">
                        <div class="content-left">
                            <h3>Events</h3>
                            <a href="#" class="read-more">View Events <i class="bx bx-chevron-right"></i></a>
                        </div>
                        <div class="icon-right">
                            <i class="bx bx-calendar-check"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box box-4" data-aos="fade-up" data-aos-duration="1400">
                        <div class="content-left">
                            <h3>Support</h3>
                            <a href="#" class="read-more">Get Support <i class="bx bx-chevron-right"></i></a>
                        </div>
                        <div class="icon-right">
                            <i class="bx bx-support"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Info Boxes Section -->

    <!-- Start New Banner Section -->
    <div class="new-banner-section">
        <div class="container-fluid p-0">
            <div class="banner-slider">
                <div class="banner-slide">
                    <img src="{{ asset('assets/blog_image/1.png') }}" alt="Banner 1" class="banner-img">
                </div>
                <div class="banner-slide">
                    <img src="{{ asset('assets/blog_image/2.png') }}" alt="Banner 2" class="banner-img">
                </div>
                <div class="banner-slide">
                    <img src="{{ asset('assets/blog_image/3.png') }}" alt="Banner 3" class="banner-img">
                </div>
            </div>
            <div class="banner-nav">
                <button class="banner-prev"><i class="bx bx-chevron-left"></i></button>
                <button class="banner-next"><i class="bx bx-chevron-right"></i></button>
            </div>
            <div class="banner-dots"></div>
        </div>
    </div>
    <!-- End New Banner Section -->

    <!-- Start Intervention Section -->
    <section class="intervention-section">
        <div class="container">
            <div class="section-title text-center">
                <h2>Intervention</h2>
            </div>
            <div class="intervention-grid">
                @for($i = 1; $i <= 28; $i++)
                    <a href="#" class="intervention-item">
                        <img src="{{ asset('assets/home_intervention/' . $i . '.png') }}" alt="Intervention {{ $i }}" class="img-fluid">
                    </a>
                @endfor
            </div>
        </div>
    </section>
    <!-- End Intervention Section -->

   

    <!-- Start Blog Area -->
    @php
        $firstBlogCategory = count(get_blogData_By_catgeory($allCategories[2]));
        $SecondBlogCategory = count(get_blogData_By_catgeory($allCategories[1]));
        $ThirdBlogCategory = count(get_blogData_By_catgeory($allCategories[0]));
    @endphp

    @isset($firstBlogCategory)
        @php
            $category_name = get_blog_category_name1($allCategories[2]);
            $words = explode(' ', $category_name['category_name']);
            $firstTwoWords = implode(' ', array_slice($words, 0, 2));
            $data = get_blogData_By_catgeory($allCategories[2]);
        @endphp
        <div class="blog-area pb-20">
            <div class="container-block-fluid">
                <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                    <h2>{{ $firstTwoWords }} Insights</h2>
                </div>
                <div class="blog-slider owl-carousel owl-theme">
                    @forelse ($data->take(6) as $blog)
                        @php
                            $author_name = get_Author_name($blog->blog_author_id);
                        @endphp
                        <div class="single-blog-inner" data-aos="fade-up" data-aos-duration="800">
                            <div class="thumb">
                                <a class="read-more-btn"
                                    href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">
                                    <img class="responsive-blog-img-h"
                                        src="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}" alt="img">
                                </a>
                                <ul class="blog-meta">
                                    <li><i class="fa fa-user-o"></i> Author: {{ $author_name }}</li>
                                    <li><i class="fa fa-calendar"></i> Date:
                                        {{ Carbon::parse($blog->blogs_publish_dt)->format('M d, Y') }}</li>
                                </ul>
                            </div>
                            <div class="details">
                                @php
                                    $blog_title = strip_tags($blog->blog_name);
                                    $blog_title1 =
                                        strlen($blog_title) > 40 ? substr($blog_title, 0, 39) . '...' : $blog_title;
                                @endphp
                                <h4><a
                                        href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">{!! $blog_title1 !!}</a>
                                </h4>
                                @php
                                    $blog_desc = strip_tags($blog->blog_description);
                                    $blog_desc = substr($blog_desc, 0, 80);
                                @endphp
                                <p>{{ $blog_desc }}.</p>
                                <a class="read-more-btn"
                                    href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}"><i
                                        class="bx bx-chevron-right"></i></a>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    @endisset

    <!-- Start Ad Area -->
    <div class="ad-area pt-20 pb-20" data-aos="fade-up" data-aos-duration="1200">
        <div class="container-fluid">
            <div class="ad-wrapper" data-background="{{ asset('assets-frontend/img/header_banner_2.png') }}">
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
    <!-- End Ad Area -->

    @isset($SecondBlogCategory)
        @php
            $category_name = get_blog_category_name1($allCategories[1]);
            $words = explode(' ', $category_name['category_name']);
            $firstTwoWords = implode(' ', array_slice($words, 0, 2));
            $data = get_blogData_By_catgeory($allCategories[1]);
        @endphp
        <div class="blog-area pb-20">
            <div class="container-block-fluid">
                <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                    <h2>{{ $firstTwoWords }} Insights</h2>
                </div>
                <div class="row justify-content-center">
                    @forelse ($data->take(6) as $blog)
                        @php
                            $author_name = get_Author_name($blog->blog_author_id);
                        @endphp
                        <div class="full-col col-lg-6 col-md-6">
                            <div class="single-blog-inner" data-aos="fade-up" data-aos-duration="2800">
                                <div class="thumb">
                                    <a class="read-more-btn"
                                        href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">
                                        <img class="feature-article-responsive-img"
                                            src="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}"
                                            alt="img">
                                    </a>
                                    <ul class="blog-meta black-color">
                                        <li><i class="fa fa-user-o"></i> Author: {{ $author_name }}</li>
                                        <li><i class="fa fa-calendar"></i> Date:
                                            {{ Carbon::parse($blog->blogs_publish_dt)->format('M d, Y') }}</li>
                                    </ul>
                                </div>
                                <div class="details">
                                    @php
                                        $blog_title = strip_tags($blog->blog_name);
                                        $blog_title1 =
                                            strlen($blog_title) > 60 ? substr($blog_title, 0, 59) . '...' : $blog_title;
                                    @endphp
                                    <h4><a
                                            href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">{!! $blog_title1 !!}</a>
                                    </h4>
                                    @php
                                        $blog_desc = strip_tags($blog->blog_description);
                                        $blog_desc = substr($blog_desc, 0, 80);
                                    @endphp
                                    <p>{{ $blog_desc }}.</p>
                                    <a class="read-more-btn"
                                        href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}"><i
                                            class="bx bx-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    @endisset

    @isset($ThirdBlogCategory)
        @php
            $category_name = get_blog_category_name1($allCategories[0]);
            $words = explode(' ', $category_name['category_name']);
            $firstTwoWords = implode(' ', array_slice($words, 0, 2));
            $data = get_blogData_By_catgeory($allCategories[0]);
        @endphp
        <div class="blog-area blog-style-two pb-20">
            <div class="container-fluid">
                <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                    <h2>{{ $firstTwoWords }} Insights</h2>
                </div>
                <div class="row justify-content-center">
                    @php
                        $count = 1;
                    @endphp
                    @forelse ($data->take(14) as $blog)
                        @if ($count === 1)
                            <div class="full-col col-lg-6 col-md-12">
                                <div class="row">
                        @endif
                        @if ($count === 8)
                            </div>
                            </div>
                            <div class="full-col col-lg-6 col-md-12">
                                <div class="row">
                        @endif
                        @php
                            $author_name = get_Author_name($blog->blog_author_id);
                        @endphp
                        @if ($count <= 7)
                            @if ($count === 1)
                                <div class="full-col col-lg-6 col-md-6">
                                    <div class="single-blog-inner" data-aos="fade-up" data-aos-duration="2800">
                                        <div class="thumb">
                                            <a class="read-more-btn"
                                                href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">
                                                <img class="responsive-blog-img-h"
                                                    src="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}"
                                                    alt="img">
                                            </a>
                                            <ul class="blog-meta black-color">
                                                <li><i class="fa fa-user-o"></i> Author: {{ $author_name }}</li>
                                                <li><i class="fa fa-calendar"></i>
                                                    {{ Carbon::parse($blog->blogs_publish_dt)->format('M d, Y') }}</li>
                                            </ul>
                                        </div>
                                        <div class="details">
                                            @php
                                                $blog_title = strip_tags($blog->blog_name);
                                                $blog_title1 =
                                                    strlen($blog_title) > 40
                                                        ? substr($blog_title, 0, 39) . '...'
                                                        : $blog_title;
                                            @endphp
                                            <h4><a
                                                    href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">{{ $blog_title1 }}</a>
                                            </h4>
                                            @php
                                                $blog_desc = strip_tags($blog->blog_description);
                                                $blog_desc = substr($blog_desc, 0, 80);
                                            @endphp
                                            <p>{{ $blog_desc }}</p>
                                            <a class="read-more-btn"
                                                href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}"><i
                                                    class="bx bx-chevron-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                @if ($count > 1 && $count <= 7)
                                    @if ($count === 2)
                                        <div class="full-col col-lg-6 col-md-6">
                                            <div class="main-slider-area">
                                                <div class="blog-details-right-area">
                                                    <div class="blog-widget recent-post-widget pt-20" data-aos="fade-up"
                                                        data-aos-duration="1200">
                                                        <ul>
                                    @endif
                                    <li @if ($count === 7) class="d-none" @endif>
                                        <a href="{{ route('view_blogs', ['article_name' => $blog->blog_slug]) }}">
                                            <img src="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}"
                                                alt="Image">
                                            @php
                                                $blog_title = strip_tags($blog->blog_name);
                                                $blog_title1 =
                                                    strlen($blog_title) > 60
                                                        ? substr($blog_title, 0, 59) . '...'
                                                        : $blog_title;
                                            @endphp
                                            <h3>{{ $blog_title1 }}</h3>
                                        </a>
                                    </li>
                                    @if ($count === 7)
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        @endif
                        @php
                            $count = $count + 1;
                        @endphp
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    @endisset

    <div class="container-fluid">
        <div class="mt-4 cardTextHome">
            <div class="card cardone">
                <div class="card-header cardheaderone">
                    <h6 class="w-600">Godsownchild | Autism Knowledge and Resources</h6>
                </div>
                <div class="card-body cardbodyone pb-3">
                    <p class="text-gray">Our mission is to empower you with simple and easy-to-practice knowledge,
                        resources, and tools
                        needed to navigate the unique journey of raising and supporting children on the autism spectrum.
                        We believe that with the right tools and support, every child can reach their full potential.
                        We offer a wide range of services designed to address the diverse needs of the autism community.
                        Through informative articles and expert advice, we are here to support you every step of the
                        journey. Our platform also provides a space for sharing experiences, finding encouragement, and
                        building a network of like-minded individuals</p>
                </div>
            </div>
        </div>
        <div class="cardTextHome mt-3">
            <div class="card cardone">
                <div class="card-header cardheaderone">
                    <h6 class="w-600">Empower Yourself with Autism Knowledge And Tools that Matters</h6>
                </div>
                <div class="card-body cardbodyone pb-0">
                    <p class="text-gray mb-0">Our platform offers a wealth of reliable and practical information designed
                        to empower you with
                        the knowledge needed to make a meaningful impact. By staying informed, you can better navigate
                        the challenges, celebrate the successes, and support the unique journey of your child. Discover
                        a range of carefully curated resources that matter most to you and your family.</p>
                    <p class="text-gray mb-0"><span class="fw-bold">Articles :</span> In-depth articles, personal
                        stories, and expert insights on various aspects of autism.
                        Our articles cover a wide range of topics, including early diagnosis, intervention strategies,
                        educational resources, and personal experiences from parents and professionals.</p>
                </div>
                <div class="card-body cardbodyone pb-0">
                    <p class="text-gray mb-0"> <span class="fw-bold">Infographics :</span> Visual aids that provide
                        essential autism knowledge and care tips. These infographics are designed to simplify complex
                        information and make it accessible to everyone, offering valuable insights into autism care and
                        best practices.</p>
                </div>
                <div class="card-body cardbodyone pb-0">
                    <p class="text-gray mb-0"><span class="fw-bold">Shots :</span> Daily motivational images to
                        inspire and uplift. Each image is thoughtfully curated to provide encouragement and positivity,
                        helping you stay motivated and hopeful on your journey.</p>
                </div>
                <div class="card-body cardbodyone pb-0">
                    <p class="text-gray mb-0"><span class="fw-bold">Listicles :</span> Easy-to-read articles
                        focused on autism care and best practices. These listicles break down important information into
                        digestible points, offering practical advice and tips for managing various aspects of autism.
                    </p>
                </div>
                <div class="card-body cardbodyone">
                    <p class="text-gray mb-0"><span class="fw-bold">Educational Resources :</span> Here we offer
                        free downloadable teaching aids, guides, activity sheets, checklists, and flashcards to empower
                        and support the autism community. We have one of the largest depository of teaching resources,
                        which is expanding each day.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function redirectToPage(url) {
            window.location.href = url;
        }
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
            $('#submitBtnForBlog').on('click', function(e) {
                e.preventDefault();
                if ($('#search_input').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Search Data To Continue',
                        pos: 'bottom-center'
                    });
                    $('#search_input').focus();
                } else {
                    $('#SearchFromForBlog')[0].submit();
                }
            })

            $('#SearchFromForBlog').on('submit', function(e) {
                e.preventDefault();
                $('#submitBtnForBlog').click();
            });
        });
    </script>

    <!-- Initialize New Banner Slider -->
    <script>
        $(document).ready(function() {
            $('.new-banner-slider').owlCarousel({
                items: 1,
                loop: true,
                margin: 0,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                smartSpeed: 1000,
                navText: [
                    '<i class="bx bx-chevron-left"></i>',
                    '<i class="bx bx-chevron-right"></i>'
                ],
                responsive: {
                    0: {
                        nav: false
                    },
                    768: {
                        nav: true
                    }
                }
            });
        });
    </script>
@endsection
