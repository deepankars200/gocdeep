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
            background: #f5faff;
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
            background: #fff;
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
            border-radius: 16px;
            padding: 0;
            
        }

        

        .trending-section h2::after {
            content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 2px;
    background: #0066cc;
        }

        .trending-articles {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .trending-card {
            display: flex;
            align-items: center;
            
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            padding: 10px 15px;
            gap: 22px;
            border: 2px solid #e0f0ff;
        }

        .trending-card.yellow {
            border-color: #f4f0bf;
            background: #fcfbee;
        }

        .trending-card.blue {
            border-color: #9edcf2;
            background: #eef9fd;
        }

        .trending-card.pink {
            border-color: #e9c8b1;
            background: #fbf6f2;
        }

        .trending-card-image {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            background: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .trending-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .trending-card-content {
            flex: 1;
        }

        .trending-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
        }

        .trending-card-desc {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }

        .trending-card-link {
            color: #23aaff;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            border-bottom: 2px solid #23aaff;
            padding-bottom: 1px;
            transition: color 0.2s;
        }

        .trending-card-link:hover {
            color: #0077cc;
        }

        @media (max-width: 991px) {
            .trending-section { padding: 20px 10px; }
            .trending-card { flex-direction: column; align-items: flex-start; gap: 16px; }
            .trending-card-image { width: 70px; height: 70px; }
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
            background: #fff;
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
            width: 28px;
            height: 28px;
            font-size: 14px;
            border-radius: 50%;
            padding: 0;
            background: #0066cc;
        }

        .slider-nav button i {
            font-size: 14px;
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

        .trending-categories-section {
            padding: 50px 0;
            background: #fff;
        }

        .categories-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 30px;
        }

        .categories-row {
            display: flex;
            gap: 20px;
            width: 100%;
        }

        .category-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            height: 300px;
        }

        /* First row cards */
        .categories-row:first-child .category-card:first-child {
            width: 50%;
        }

        .categories-row:first-child .category-card:not(:first-child) {
            width: 25%;
        }

        /* Second row cards */
        .categories-row:last-child .category-card {
            width: calc(33.333% - 14px);
        }

        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .category-card:hover img {
            transform: scale(1.1);
        }

        .card-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0));
            color: #fff;
        }

        .card-content h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #fff;
        }

        .card-content p {
            font-size: 14px;
            line-height: 1.5;
            opacity: 0.9;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .categories-row {
                flex-wrap: wrap;
            }

            .categories-row:first-child .category-card:first-child {
                width: 100%;
                margin-bottom: 20px;
            }

            .categories-row:first-child .category-card:not(:first-child) {
                width: calc(50% - 10px);
            }

            .categories-row:last-child .category-card {
                width: calc(50% - 10px);
                margin-bottom: 20px;
            }
        }

        @media (max-width: 576px) {
            .category-card {
                height: 250px;
            }

            .categories-row:first-child .category-card:not(:first-child),
            .categories-row:last-child .category-card {
                width: 100%;
            }
        }

        .embracing-differences-section {
            padding: 80px 0;
            background: #fff;
            overflow: hidden;
        }

        .image-container {
            position: relative;
            padding-right: 30px;
        }

        
        .image-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
        }

        .image-wrapper::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: 20px;
            bottom: 20px;
            border: 2px solid #0066cc;
            border-radius: 20px;
            z-index: 0;
        }

        .image-wrapper img {
            width: 100%;
            height: auto;
            border-radius: 20px;
            position: relative;
            z-index: 1;
        }

        .content-wrapper {
            padding-left: 50px;
        }

        .content-wrapper h2 {
            font-size: 42px;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.2;
        }

        .content-wrapper .main-text {
            font-size: 16px;
            line-height: 1.8;
            color: #666;
            margin-bottom: 20px;
        }

        .content-wrapper .secondary-text {
            font-size: 16px;
            line-height: 1.8;
            color: #666;
            margin-bottom: 30px;
        }

        .explore-more-btn {
            display: inline-block;
            padding: 15px 35px;
            background: #0066cc;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .explore-more-btn:hover {
            background: #0052a3;
            color: #fff;
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .embracing-differences-section {
                padding: 50px 0;
            }

            .image-container {
                margin-bottom: 40px;
                padding-right: 0;
            }

            .content-wrapper {
                padding-left: 15px;
                text-align: center;
            }

            .content-wrapper h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 767px) {
            .content-wrapper h2 {
                font-size: 32px;
            }

            .image-wrapper::before {
                display: none;
            }
        }

        .customer-testimonials-section {
            padding: 80px 0;
            background: #fff;
        }

        .testimonial-content h2 {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            color: #333;
            margin-bottom: 30px;
        }

        .testimonial-content h2 .highlight {
            color: #0099ff;
        }

        .view-experience-btn {
            display: inline-block;
            padding: 15px 35px;
            background: #0099ff;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            margin-bottom: 40px;
            transition: all 0.3s ease;
        }

        .view-experience-btn:hover {
            background: #007acc;
            color: #fff;
            transform: translateY(-2px);
        }

        .testimonial-quote {
            background: #f8f9ff;
            padding: 40px;
            border-radius: 20px;
            position: relative;
        }

        .quote-icon {
            font-size: 24px;
            color: #0099ff;
            margin-bottom: 20px;
        }

        .testimonial-quote p {
            font-size: 16px;
            line-height: 1.8;
            color: #666;
            margin-bottom: 30px;
        }

        .testimonial-author h3 {
            font-size: 18px;
            font-weight: 600;
            color: #0099ff;
            margin-bottom: 5px;
        }

        .testimonial-author p {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .company-logo {
            height: 40px;
            width: auto;
        }

        .testimonial-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .testimonial-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        @media (max-width: 991px) {
            .customer-testimonials-section {
                padding: 50px 0;
            }

            .testimonial-content {
                margin-bottom: 40px;
            }

            .testimonial-content h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 767px) {
            .testimonial-content h2 {
                font-size: 32px;
            }

            .testimonial-quote {
                padding: 30px;
            }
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
                            <div class="trending-card yellow">
                                <div class="trending-card-image">
                                    <img src="{{ asset('assets/blog_image/pretend-play.jpg') }}" alt="Pretend Play">
                                </div>
                                <div class="trending-card-content">
                                    <div class="trending-card-title">The Role Of Pretend Play In Social Development</div>
                                    <div class="trending-card-desc">Financial And Life Skills For Adults With Autism</div>
                                    <a href="#" class="trending-card-link">Read More</a>
                                </div>
                            </div>
                            <div class="trending-card blue">
                                <div class="trending-card-image">
                                    <img src="{{ asset('assets/blog_image/inclusive-friendships.jpg') }}" alt="Inclusive Friendships">
                                </div>
                                <div class="trending-card-content">
                                    <div class="trending-card-title">Inclusive Friendships: Neurotypical & Autistic Peers</div>
                                    <div class="trending-card-desc">Financial And Life Skills For Adults With Autism</div>
                                    <a href="#" class="trending-card-link">Read More</a>
                                </div>
                            </div>
                            <div class="trending-card pink">
                                <div class="trending-card-image">
                                    <img src="{{ asset('assets/blog_image/emotional-strengths.jpg') }}" alt="Emotional Strengths">
                                </div>
                                <div class="trending-card-content">
                                    <div class="trending-card-title">The Unique Emotional Strengths Of Children With Autism</div>
                                    <div class="trending-card-desc">Financial And Life Skills For Adults With Autism</div>
                                    <a href="#" class="trending-card-link">Read More</a>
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

    <!-- Start Trending Categories Section -->
    <div class="trending-categories-section">
        <div class="container-fluid">
            <div class="section-header">
                <h2>Trending Categories</h2>
            </div>
            <div class="categories-grid">
                <!-- First Row -->
                <div class="categories-row">
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-1.jpg') }}" alt="Category 1">
                            <div class="card-content">
                                <h3>Lorem Ipsum is simply dummy</h3>
                                <p>the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-2.jpg') }}" alt="Category 2">
                            <div class="card-content">
                                <h3>Simply dummy</h3>
                                <p>the printing and typesetting industry. the industry's standard dummy.</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-3.jpg') }}" alt="Category 3">
                            <div class="card-content">
                                <h3>Simply dummy</h3>
                                <p>the printing and typesetting industry. the industry's standard dummy.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Second Row -->
                <div class="categories-row">
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-4.jpg') }}" alt="Category 4">
                            <div class="card-content">
                                <h3>Simply dummy</h3>
                                <p>the printing and typesetting industry. the industry's standard dummy text ever since</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-5.jpg') }}" alt="Category 5">
                            <div class="card-content">
                                <h3>Simply dummy</h3>
                                <p>the printing and typesetting industry. the industry's standard dummy text ever since</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-6.jpg') }}" alt="Category 6">
                            <div class="card-content">
                                <h3>Simply dummy</h3>
                                <p>the printing and typesetting industry. the industry's standard dummy text ever since</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
     <!-- Start Latest Products Section -->
     <div class="intervention-areas-section">
        <div class="container-fluid">
            <div class="section-header">
                <h2>Latest Products</h2>
                <div class="slider-nav">
                    <button class="prev-arrow" aria-label="Previous slide">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <button class="next-arrow" aria-label="Next slide">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
                            </div>
            <div class="intervention-slider latest-products-slider">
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

    <!-- Start Embracing Differences Section -->
    <div class="embracing-differences-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="image-container">
                        <div class="image-wrapper">
                            <img src="{{ asset('assets/images/about/children-group.jpg') }}" alt="Children Group">
                            </div>
                            </div>
                        </div>
                <div class="col-lg-6">
                    <div class="content-wrapper">
                        <h2>Embracing Differences.<br>Empowering Lives.</h2>
                        <p class="main-text">GodsOwnChild has been founded by a group of Autism parents, professionals, and advocates who recognized the need for a centralized resource tailored to the unique challenges faced by special need families in India. Our founders have first-hand experience navigating the complexities of raising a child with autism and are committed to making this journey better manageable for others, by harnessing a collaborative and supportive community.</p>
                        <p class="secondary-text">Whether you are a parent, caregiver, professional, or simply someone who wants to make a difference, we invite you to be a part of us.</p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                    </div>
                </div>
            </div>
        </div>


      <!-- Start Embracing Differences Section -->
      <div class="embracing-differences-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                
                <div class="col-lg-6">
                    <div class="content-wrapper" style=" padding-left: 0;
    padding-right: 50px;">
                        <h2>We believe in the power<br>of our community</h2>
                        <p class="main-text">GodsOwnChild has been founded by a group of Autism parents, professionals, and advocates who recognized the need for a centralized resource tailored to the unique challenges faced by special need families in India. Our founders have first-hand experience navigating the complexities of raising a child with autism and are committed to making this journey better manageable for others, by harnessing a collaborative and supportive community.</p>
                        <p class="secondary-text">Whether you are a parent, caregiver, professional, or simply someone who wants to make a difference, we invite you to be a part of us.</p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image-container" style="padding-right: 0;padding-left: 30px;">
                        <div class="image-wrapper">
                            <img src="{{ asset('assets/images/about/child1.png') }}" alt="Children Group">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Embracing Differences Section -->

    <!-- Start Customer Testimonials Section -->
    <div class="customer-testimonials-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="testimonial-content">
                        <h2>
                            Hear What<br>
                            Our <span class="highlight">Customers</span><br>
                            <span class="highlight">Are Saying</span> About Us
                        </h2>
                        <a href="#" class="view-experience-btn">View Customer Experience</a>
                        <div class="testimonial-quote">
                            <i class="fa fa-quote-left quote-icon"></i>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do he i eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan.</p>
                            <div class="testimonial-author">
                                <h3>Varun Alagh</h3><br>
                                <p>COFOUNDER, MAMAEARTH</p>
                                <img src="{{ asset('assets/images/logo/goc-logo.png') }}" alt="GOC Logo" class="company-logo">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="testimonial-image">
                        <img src="{{ asset('assets/images/testimonials/doctor-consultation.jpg') }}" alt="Doctor Consultation">
                    </div>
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
        var $slider = $('.intervention-slider').not('.latest-products-slider');
        
        $slider.slick({
            slidesToShow: 5,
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

        // Custom navigation for Shop by Intervention Areas
        $('.intervention-areas-section .slider-nav .prev-arrow').first().click(function(){
            $slider.slick('slickPrev');
        });
        $('.intervention-areas-section .slider-nav .next-arrow').first().click(function(){
            $slider.slick('slickNext');
        });

        // Latest Products slider
        var $latestSlider = $('.latest-products-slider');
        $latestSlider.slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: false,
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
        // Custom navigation for Latest Products
        $('.intervention-areas-section .slider-nav .prev-arrow').last().click(function(){
            $latestSlider.slick('slickPrev');
        });
        $('.intervention-areas-section .slider-nav .next-arrow').last().click(function(){
            $latestSlider.slick('slickNext');
        });
    });
    </script>
@endsection
