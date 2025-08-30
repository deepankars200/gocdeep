@extends('frontend.layout.master_layout2')

@section('main-content')
    @php
        use Carbon\Carbon;
    @endphp
    
    <!-- Add Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <style>
        .info-boxes-section {
            padding: 30px 0;
            background: #f8f9fa;
        }
        
        .info-box {
            display: flex
;
    align-items: center;
    padding: 10px 15px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease;
    margin: 10px 0;
    min-height: 75px;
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

        .banner-section {
            padding: 30px 0;
            background: #f8f9fa;
        }

        .main-banner {
            position: relative;
            height: 600px;
            background-image: url('{{ asset("assets/blog_image/children-friendship.jpg") }}');
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            overflow: hidden;
        }

        .main-banner::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70%;
            background: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.8));
        }

        .banner-content {
            position: absolute;
            bottom: 50px;
            left: 50px;
            right: 50px;
            color: #fff;
        }

        .banner-content h1 {
            font-size: 35px;
            font-weight: 600;
            margin-bottom: 20px;
            line-height: 1.2;
            color: #fff;
        }

        .banner-content p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .banner-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .banner-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            background-size: cover;
            background-position: center;
        }

        .banner-slide.active {
            opacity: 1;
        }

        .banner-slide::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70%;
            background: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.8));
        }

        .banner-dots {
            position: absolute;
            bottom: 30px;
            left: 50px;
            display: flex;
            gap: 8px;
            z-index: 10;
        }

        .banner-dots .dot {
            width: 10px;
            height: 10px;
            background: rgba(255,255,255,0.5);
            border-radius: 50%;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .banner-dots .dot.active {
            background: #fff;
        }

        .trending-section {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
        }

        .trending-section h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .trending-section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: #0066cc;
        }

        .article-card {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .article-card:last-child {
            border-bottom: none;
        }

        .article-image {
            width: 100px;
            height: 100px;
            flex-shrink: 0;
        }

        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .article-content h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .article-content p {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }

        .read-more {
            color: #0066cc;
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
            margin-top: 10px !important;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        /* Additional carousel styles */
        .owl-carousel .owl-stage-outer {
            padding: 10px 0;
        }
        
        .intervention-carousel .intervention-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 10px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }
        
        .intervention-carousel .intervention-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        
        .intervention-carousel .intervention-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        
        .intervention-carousel .intervention-card h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.4;
            min-height: 45px;
        }
        
        .intervention-carousel .view-more {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            padding: 5px 0;
        }
        
        .carousel-nav {
            width: 40px;
            height: 40px;
            background: #0066cc;
            color: #fff;
            border-radius: 50%;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border: none;
            transition: all 0.3s ease;
        }
        
        .carousel-nav:hover {
            background: #0052a3;
        }
        
        .carousel-nav.prev {
            left: -20px;
        }
        
        .carousel-nav.next {
            right: -20px;
        }

        /* Intervention Areas Styles */
        .intervention-areas-section {
            padding: 40px 0;
            background: #f5f9ff;
        }
        
        .section-header {
            margin-bottom: 25px;
            padding-left: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-header h2 {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            position: relative;
            display: inline-block;
            margin: 0;
            padding-bottom: 8px;
        }
        
        .section-header h2:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background: #0066cc;
        }

        .section-header .slider-nav {
            display: flex;
            gap: 10px;
            padding-right: 15px;
        }

        /* Update navigation arrows */
        .slider-nav button {
            width: 32px;
            height: 60px;
            background: #0066cc;
            border-radius: 50%;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-nav button:hover {
            background: #0052a3;
        }

        .slider-nav button i {
            font-size: 16px;
        }

        /* Hide default Slick arrows */
        .slick-prev,
        .slick-next {
            display: none !important;
        }

        .intervention-slider {
            padding: 0;
        }

        .intervention-card {
            margin: 10px;
            padding: 15px;

            text-align: left;
            transition: all 0.3s ease;
           
        }
        
        .intervention-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .intervention-card img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            margin-bottom: 12px;
        }
        
        .intervention-card h3 {
            font-size: 13px;
            color: #333;
            margin: 0;
            line-height: 1.4;
            height: 40px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            font-weight: 500;
        }
        
        .intervention-card .view-more {
            display: inline-block;
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
            font-size: 12px;
            padding: 5px 0;
            position: relative;
        }

        .intervention-card .view-more:after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 0;
            width: 100%;
            height: 1px;
            background: #0066cc;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .intervention-card .view-more:hover:after {
            transform: scaleX(1);
        }
        
        /* Slick Slider Custom Styles */
        .slick-prev,
        .slick-next {
            width: 32px;
            height: 32px;
            background: #0066cc;
            border-radius: 50%;
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .slick-prev {
            left: -5px;
        }
        
        .slick-next {
            right: -5px;
        }
        
        .slick-prev:hover,
        .slick-next:hover {
            background: #0052a3;
        }
        
        .slick-prev:before,
        .slick-next:before {
            font-family: 'slick';
            font-size: 16px;
            line-height: 1;
            opacity: 1;
            color: white;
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
    <div class="banner-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="main-banner">
                        <div class="banner-slider">
                            <div class="banner-slide active" style="background-image: url('{{ asset("assets/blog_image/children-friendship.jpg") }}')">
                                <div class="banner-content">
                                    <h1>Cultivating Lasting Friendships<br>For Children With Autism</h1>
                                    <p>In today's diverse and inclusive society, fostering meaningful connections among children is more important than ever. For parents and caregivers of autistic children, navigating the social landscape to support their kids in building friendships can be both challenging and rewarding.</p>
                                </div>
                            </div>
                            <div class="banner-slide" style="background-image: url('{{ asset("assets/blog_image/banner2.jpg") }}')">
                                <div class="banner-content">
                                    <h1>Supporting Social Development<br>Through Play and Interaction</h1>
                                    <p>Play is a fundamental part of childhood development. For children with autism, structured play activities can provide valuable opportunities to develop social skills and build lasting friendships in a comfortable environment.</p>
                                </div>
                            </div>
                            <div class="banner-slide" style="background-image: url('{{ asset("assets/blog_image/banner3.jpg") }}')">
                                <div class="banner-content">
                                    <h1>Building Inclusive Communities<br>For Every Child</h1>
                                    <p>Creating inclusive spaces where all children can thrive is essential. Through understanding, acceptance, and support, we can help foster environments where friendships naturally develop between children of all abilities.</p>
                                </div>
                            </div>
                            <div class="banner-slide" style="background-image: url('{{ asset("assets/blog_image/banner4.jpg") }}')">
                                <div class="banner-content">
                                    <h1>Empowering Parents as<br>Social Development Partners</h1>
                                    <p>Parents play a crucial role in supporting their children's social growth. By understanding effective strategies and approaches, parents can help their children develop meaningful friendships and social connections.</p>
                                </div>
                            </div>
                            <div class="banner-slide" style="background-image: url('{{ asset("assets/blog_image/banner5.jpg") }}')">
                                <div class="banner-content">
                                    <h1>Creating Lasting Bonds<br>Through Understanding</h1>
                                    <p>When children understand and appreciate differences, beautiful friendships can bloom. By fostering empathy and acceptance, we create opportunities for meaningful connections that can last a lifetime.</p>
                                </div>
                            </div>
                        </div>
                        <div class="banner-dots">
                            <span class="dot active" data-slide="0"></span>
                            <span class="dot" data-slide="1"></span>
                            <span class="dot" data-slide="2"></span>
                            <span class="dot" data-slide="3"></span>
                            <span class="dot" data-slide="4"></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="trending-section">
                        <h2>Trending Today</h2>
                        <div class="trending-articles">
                            <div class="article-card">
                                <div class="article-image">
                                    <img src="{{ asset('assets/blog_image/pretend-play.jpg') }}" alt="Pretend Play">
                                </div>
                                <div class="article-content">
                                    <h3>The Role Of Pretend Play In Social Development</h3>
                                    <p>Financial And Life Skills For Adults With Autism</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                            </div>
                            <div class="article-card">
                                <div class="article-image">
                                    <img src="{{ asset('assets/blog_image/inclusive-friendships.jpg') }}" alt="Inclusive Friendships">
                                </div>
                                <div class="article-content">
                                    <h3>Inclusive Friendships: Neurotypical & Autistic Peers</h3>
                                    <p>Financial And Life Skills For Adults With Autism</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                            </div>
                            <div class="article-card">
                                <div class="article-image">
                                    <img src="{{ asset('assets/blog_image/emotional-strengths.jpg') }}" alt="Emotional Strengths">
                                </div>
                                <div class="article-content">
                                    <h3>The Unique Emotional Strengths Of Children With Autism</h3>
                                    <p>Financial And Life Skills For Adults With Autism</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End New Banner Section -->

  

    <!-- Start Shop by Intervention Areas Section -->
    <div class="intervention-areas-section">
        <div class="container-fluid">
            <div class="section-header">
                <h2>Shop by Intervention Areas</h2>
                <div class="slider-nav">
                    <button class="prev-arrow" aria-label="Previous slide">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <button class="next-arrow" aria-label="Next slide">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            <div class="intervention-slider">
                <div class="slide">
                    <div class="intervention-card">
                        <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Body Socks">
                        <h3>Role Of Body Socks In Supporting Autistic Individuals</h3>
                        <a href="#" class="view-more">View More</a>
                    </div>
                </div>
                <div class="slide">
                    <div class="intervention-card">
                        <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Turtle Toy">
                        <h3>Tortoise Fur Cloth Soft Toy Turtle 30cm (Green & Yellow)</h3>
                        <a href="#" class="view-more">View More</a>
                    </div>
                </div>
                <div class="slide">
                    <div class="intervention-card">
                        <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Color Cards">
                        <h3>Lorem Ipsum is simply dummy text of the printing</h3>
                        <a href="#" class="view-more">View More</a>
                    </div>
                </div>
                <div class="slide">
                    <div class="intervention-card">
                        <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Weighted Vest">
                        <h3>Weighted Caps With Side Blinds - The Autism Visual Stimuli</h3>
                        <a href="#" class="view-more">View More</a>
                    </div>
                </div>
                <div class="slide">
                    <div class="intervention-card">
                        <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Soft Gym">
                        <h3>Soft Gym Product text of the printing</h3>
                        <a href="#" class="view-more">View More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.banner-slide');
            const dots = document.querySelectorAll('.banner-dots .dot');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                
                slides[index].classList.add('active');
                dots[index].classList.add('active');
                currentSlide = index;
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function startSlideshow() {
                slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }

            function resetInterval() {
                clearInterval(slideInterval);
                startSlideshow();
            }

            // Add click events to dots
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    resetInterval();
                });
            });

            // Start the slideshow
            startSlideshow();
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

    <script>
    $(document).ready(function(){
        var $slider = $('.intervention-slider');
        
        $slider.slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: false, // Disable default arrows
            dots: false,
            pauseOnHover: true,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });

        // Custom navigation
        $('.prev-arrow').click(function(){
            $slider.slick('slickPrev');
        });

        $('.next-arrow').click(function(){
            $slider.slick('slickNext');
        });
    });
    </script>
@endsection
