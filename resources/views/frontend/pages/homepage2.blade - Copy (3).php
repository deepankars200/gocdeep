@extends('frontend.layout.master_layout2')

@section('main-content')
    @php
        use Carbon\Carbon;
    @endphp
    
    <style>
        .info-boxes-section {
            padding: 30px 0;
            background: #f8f9fa;
        }
        
        .info-box {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            margin: 10px 0;
            min-height: 90px;
        }
        
        .info-box:hover {
            transform: translateY(-3px);
        }
        
        .info-box .icon {
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .info-box .icon img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
        
        .info-box .content {
            flex-grow: 1;
        }
        
        .info-box h3 {
            color: #0066cc;
            font-size: 16px;
            margin-bottom: 4px;
            font-weight: 600;
        }
        
        .info-box p {
            color: #666;
            margin: 0;
            font-size: 12px;
            line-height: 1.3;
        }

        .container-fluid {
            padding-left: 30px;
            padding-right: 30px;
        }
    </style>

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
                    <div class="info-box" data-aos="fade-up" data-aos-duration="800">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/24x7-support.png') }}" alt="24x7 Support">
                        </div>
                        <div class="content">
                            <h3>24X7 Support</h3>
                            <p>Need Support?</p>
                            <p>Live Chat Online</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1000">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/free-consultancy.png') }}" alt="Free Consultancy">
                        </div>
                        <div class="content">
                            <h3>Free Consultancy</h3>
                            <p>Professional Business</p>
                            <p>Advice, Free of Charge.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1200">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/customization.png') }}" alt="Customization">
                        </div>
                        <div class="content">
                            <h3>Customization</h3>
                            <p>All Sorts of Custom</p>
                            <p>Requirements Met.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1400">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/contractual-services.png') }}" alt="Contractual Services">
                        </div>
                        <div class="content">
                            <h3>Contractual Services</h3>
                            <p>Pay In A Way That</p>
                            <p>Suits Your Convenience.</p>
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

    <!-- Testimonial Carousel -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.testimonial-card');
            const dots = document.querySelectorAll('.testimonial-dot');
            const prevBtn = document.querySelector('.testimonial-prev');
            const nextBtn = document.querySelector('.testimonial-next');
            let currentIndex = 0;

            function updateCarousel() {
                cards.forEach((card, index) => {
                    if (index === currentIndex) {
                        card.classList.add('active');
                    } else {
                        card.classList.remove('active');
                    }
                });

                dots.forEach((dot, index) => {
                    if (index === currentIndex) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }

            function nextSlide() {
                currentIndex = (currentIndex + 1) % cards.length;
                updateCarousel();
            }

            function prevSlide() {
                currentIndex = (currentIndex - 1 + cards.length) % cards.length;
                updateCarousel();
            }

            // Event Listeners
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentIndex = index;
                    updateCarousel();
                });
            });

            // Auto-rotate every 5 seconds
            setInterval(nextSlide, 5000);
        });
    </script>
@endsection
