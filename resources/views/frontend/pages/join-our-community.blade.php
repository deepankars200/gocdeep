@extends('frontend.layout.master_layout2')
@section('main-content')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <style>
        .info-boxes-section {
            padding: 15px 0 15px 0;
            background: #f5faff;
        }

        .info-box {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            margin: 0;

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
            padding: 15px 0;
            background: #fff;
        }

        .main-banner {
            position: relative;
            height: 500px;
            background-image: url('{{ asset('assets/blog_image/children-friendship.jpg') }}');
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
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.8));
        }

        .banner-content {
            /* position: absolute; */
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
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.8));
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
            background: rgba(255, 255, 255, 0.5);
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
            gap: 14px;
        }

        .trending-card {
            display: flex;
            align-items: center;

            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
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

        .trending-card-title fs-5 {
            font-size: 14px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
            line-height: 20px;
        }

        .trending-card-desc {
            font-size: 13px;
            color: #666;
            margin-bottom: 6px;
        }

        .trending-card-link {
            color: #23aaff;
            font-size: 13px;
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
            .trending-section {
                padding: 20px 10px;
            }

            .trending-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .trending-card-image {
                width: 70px;
                height: 70px;
            }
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .intervention-carousel .intervention-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            margin-bottom: 15px;
            border-radius: 5px;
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
            padding: 25px 0;
            background: #fff;
        }

        .section-header {
            margin-bottom: 15px;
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
            padding: 10px;

            text-align: left;
            transition: all 0.3s ease;
            border: 1px solid #b7b5b5;
            border-radius: 5px;

        }

        .intervention-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
            padding: 20px 0;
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
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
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
            padding: 30px 0;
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



        .image-wrapper img {
            width: 90%;
            height: auto;
            border-radius: 20px;
            position: relative;
            z-index: 1;
        }

        .content-wrapper {
            padding-left: 0px;
        }

        .content-wrapper h2 {}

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
            padding: 10px 15px;
            background: #0066cc;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .explore-more-btn:hover {
            background: #0052a3;
            color: #fff;
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .embracing-differences-section {
                padding: 30px 0;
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

        .our-values-section {
            background: #fff;
            padding: 40px 0 40px 30px;
            margin-bottom: 40px;
        }

        .our-values-title {
            text-align: center;
            margin-bottom: 8px;
        }

        .our-values-title-underline {
            height: 4px;
            width: 60px;
            background: #23aaff;
            border-radius: 2px;
            margin: 0 auto 18px auto;
        }

        .our-values-desc {
            text-align: center;
            color: #222;
            margin-bottom: 36px;
        }

        .our-values-flex {
            display: flex;
            align-items: stretch;
            justify-content: center;
            gap: 0;
            max-width: 1400px;
            margin: 0 auto;
        }

        .our-values-accordion {
            display: flex;
            height: 380px;
            flex: 1.2;
        }

        .our-values-accordion-item {
            position: relative;
            flex: 1;
            min-width: 60px;
            max-width: 400px;
            margin: 0 6px;
            border-radius: 18px;
            overflow: hidden;
            cursor: pointer;
            transition: flex 0.5s cubic-bezier(.4, 2.08, .55, .44);
            display: flex;
            align-items: flex-end;
        }

        .our-values-accordion-item.active {
            flex: 4;
            z-index: 2;
        }

        .our-values-accordion-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: filter 0.3s;
            filter: brightness(0.85);
        }

        .our-values-accordion-label {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            top: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 25px;
            font-weight: 700;
            writing-mode: vertical-rl;
            text-align: center;
            letter-spacing: 1px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            background: rgba(0, 0, 0, 0.18);
            transition: background 0.3s;
        }

        .our-values-accordion-item.active .our-values-accordion-label {
            background: rgba(0, 0, 0, 0.08);
            font-size: 20x;
        }

        .our-values-content {
            flex: 1.5;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 40px;
        }

        .our-values-content-inner {
            max-width: 500px;
        }

        .our-values-content-icon {
            font-size: 30px;
            margin-bottom: 18px;
            display: none;
        }

        .our-values-content-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .our-values-content-desc {
            font-size: 16px;
            color: #444;
        }

        @media (max-width: 1200px) {
            .our-values-flex {
                flex-direction: column;
                align-items: stretch;
            }

            .our-values-accordion {
                height: 260px;
                margin-bottom: 30px;
            }

            .our-values-content {
                padding-left: 0;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .our-values-accordion {
                height: 160px;
            }

            .our-values-content-title {
                font-size: 1.5rem;
            }

            .our-values-content-desc {
                font-size: 15px;
            }
        }

        .banner-read-btn {
            color: #016fa9;
            background: #fff;
            border: 1px solid #eaeaea;
            transition: background 0.18s, color 0.18s;
        }

        .banner-read-btn:hover {
            background: #016fa9;
            color: #fff;
            border: 1px solid #016fa9;
            text-decoration: none;
        }

        .banner-content {
            position: relative;
            color: #fff;
            text-align: left;
            max-width: 600px;
            z-index: 2;
        }
    </style>
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100%; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active"
                        style="background-image: url('{{ asset('assets/images/storyban1.jpg') }}'); background-size: cover; background-position: center;">
                        <div class="container">

                            <div class="banner-content" style ="left:0;">
                                <h1>Share Your Journey</h1>
                                <p>Every story matters. Share your experiences, inspire others, and be part of a community
                                    that understands and supports each other.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);color: #016fa9;
    background: #fff;">Join
                                    The Community</a>
                            </div>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('{{ asset('assets/images/storyban2.jpg') }}'); background-size: cover; background-position: center;">
                        <div class="container">

                            <div class="banner-content" style ="left:0;">
                                <h1>Inspire the Community</h1>
                                <p>Your voice can help others find hope and connection. Let your story be the light for
                                    someone else.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);color: #016fa9;
    background: #fff;">Connect
                                    With Us</a>
                            </div>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('{{ asset('assets/images/storyban3.jpg') }}'); background-size: cover; background-position: center;">

                        <div class="container">

                            <div class="banner-content" style ="left:0;">
                                <h1>Connect & Support</h1>
                                <p>Join a growing network of storytellers and readers, and discover the power of shared
                                    experience.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);color: #016fa9;
    background: #fff;">Connect
                                    With Us</a>
                            </div>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('{{ asset('assets/images/storyban4.jpg') }}'); background-size: cover; background-position: center;">
                        <div class="container">

                            <div class="banner-content" style ="left:0;">
                                <h1>Discover New Perspectives</h1>
                                <p>Explore diverse journeys and find inspiration in the stories of others within our
                                    community.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);color: #016fa9;
    background: #fff;">Connect
                                    With Us</a>
                            </div>
                        </div>
                    </div>
                </div>
                

                    <div class="banner-dots" >
                        <span class="dot active" data-slide="0"></span>
                        <span class="dot" data-slide="1"></span>
                        <span class="dot" data-slide="2"></span>
                        <span class="dot" data-slide="3"></span>
                    </div>
                
            </div>
        </div>
    </section>



    <section class="pb-5 mt-4">

        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="image-container">
                        <div class="image-wrapper pe-0">
                            <img class="w-100 content-wrapper" src="{{ asset('assets/images/about/children-group.jpg') }}"
                                alt="Children Group">
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="content-wrapper">
                        <div class="section-header text-start  ps-0 mb-1">

                            <h1>Let’s transform neurodiversity care.
                            </h1>
                        </div>
                        <div class="title-shape2 mb-3"></div>
                        <p>Here, we reimagine how care is delivered, accessed, and experienced. Neurodiverse individuals
                            deserve more than one-size-fits-all solutions—they need systems that are dynamic, empowering,
                            and built with empathy and expertise. We’re here to lead that change with clarity, courage, and
                            commitment.
                        </p>
                        <p>We’re building a space where parents, caregivers, educators, and therapists connect with ease,
                            learn continuously, and access what they need—when they need it. Let’s simplify the journey and
                            create care experiences that are informed, inclusive, and impactful. Together, we can make this
                            possible.
                        </p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="who-can-join ">
        <div class="container">

            <div class="row ">
                <div class="col-lg-4 col-sm-12 my-auto mx-auto pt-5">
                    <div class="who-can-join-header ">
                        <div class="section-header ps-0 mb-1">
                            <h1>Who Must Join</h1>

                        </div>
                        <div class="title-shape2 mb-3"></div>
                        <p>People passionate about shaping a more inclusive, informed, and empowering world for neurodiverse
                            individuals.
                        </p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-12">
                    <div class="d-flex justify-content-end">

                        <div class="slider-nav ms-auto py-3 px-4">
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
                            <div class="intervention-card border-0 p-0">
                                <div class="trending-card yellow d-flex flex-column align-items-start gap-2">
                                    <div class="trending-card-image">
                                        <img src="{{ asset('assets/blog_image/pretend-play.jpg') }}" alt="Pretend Play">
                                    </div>
                                    <div class="trending-card-content">
                                        <div class="trending-card-title fs-5">Parent
                                        </div>
                                        <div class="trending-card-desc">Access tools, guidance, and community to support
                                            your child’s journey.
                                        </div>
                                        <a href="#" class="trending-card-link">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="intervention-card border-0 p-0">
                                <div class="trending-card blue d-flex flex-column align-items-start gap-2">
                                    <div class="trending-card-image">
                                        <img src="{{ asset('assets/blog_image/inclusive-friendships.jpg') }}"
                                            alt="Pretend Play">
                                    </div>
                                    <div class="trending-card-content">
                                        <div class="trending-card-title fs-5">Professionals
                                        </div>
                                        <div class="trending-card-desc">Grow your impact, reach more families, and build
                                            your personal brand.
                                        </div>
                                        <a href="#" class="trending-card-link">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="intervention-card border-0 p-0">
                                <div class="trending-card yellow d-flex flex-column align-items-start gap-2">
                                    <div class="trending-card-image">
                                        <img src="{{ asset('assets/blog_image/pretend-play.jpg') }}" alt="Pretend Play">
                                    </div>
                                    <div class="trending-card-content">
                                        <div class="trending-card-title fs-5">Businesses
                                        </div>
                                        <div class="trending-card-desc">Offer services, reach your audience, and scale with
                                            purpose-driven visibility.
                                        </div>
                                        <a href="#" class="trending-card-link">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="Challenges-we-solve mb-5">

        <div class="container py-5">
            <div class="section-title text-center testiheight mb-4">
                <h1>Challenges we solve</h1>

            </div>
            <div id="demo" class="carousel challenges-we-solve-carousel slide mt-5" data-bs-ride="carousel">

                <!-- Indicators/dots -->
                <div class="carousel-indicators" style="margin-bottom: -2rem">
                    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active "
                        style="background-color: black;"></button>
                    <button type="button" data-bs-target="#demo" data-bs-slide-to="1" class=" "
                        style="background-color: black;"></button>
                    <button type="button" data-bs-target="#demo" data-bs-slide-to="2" class=" "
                        style="background-color: black;"></button>
                </div>

                <!-- The slideshow/carousel -->
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-lg-4 col-12 mb-3">
                                <div class="challenges-we-solve-img position-relative">

                                    <img class="for-parents-img w-100  hp-250" src="{{ asset('img/aboutimg1.webp') }}"
                                    alt="Children Group">
                                    <div class="carousel-badge">
                                        <p>Parents</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-12 mb-3">
                                <div class="carousel-text-area">
                                    <div class="our-values-content-title">
                                        Confused by Too Much Advice and No Clear Answers?
                                    </div>
                                    <div class="mb-2 blue-tick-point">

                                        <h4 class="mb-2">
                                            Clarity When You Need It
                                        </h4>
                                        <p>Get step-by-step guidance, curated tools, and expert advice tailored to your
                                            child’s
                                            unique developmental path.
                                        </p>
                                    </div>
                                    <div class="blue-tick-point">
                                        <h4 class="mb-2">
                                            Support That’s Always Within Reach
                                        </h4>
                                        <p class="mb-2">Connect with a verified network of professionals, community insights, and
                                            everyday resources—right when you need them most.
                                        </p>
                                        <a href="{{ route('for_parents') }}" class="explore-more-btn">View More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-lg-4 col-12 mb-3">
                                <div class="challenges-we-solve-img position-relative">

                                    <img class="for-parents-img w-100  hp-250" src="{{ asset('img/aboutimg2.webp') }}"
                                    alt="Children Group">
                                    <div class="carousel-badge">
                                        <p>Bussiness</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-12 mb-3">
                                <div class="carousel-text-area">
                                    <div class="our-values-content-title">
                                        Better Tech for Bigger Impact?
                                    </div>
                                    <div class="mb-2 blue-tick-point">
                                        <h4 class="mb-2">
                                            Power Up Your Practice
                                        </h4>
                                        <p>Access easy-to-use tools that help you serve more families without getting buried
                                            in admin or logistics.
                                        </p>
                                    </div>
                                    <div class="blue-tick-point">
                                        <h4 class="mb-2">
                                            Create, Connect, Contribute
                                        </h4>
                                        <p class="mb-2">Publish your content, list events, and grow your presence—all within a trusted,
                                            focused ecosystem.
                                        </p>
                                        <a href="{{ route('for_business') }}" class="explore-more-btn">View More</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row ">
                            <div class="col-lg-4 col-12 mb-3">
                                
                                <div class="challenges-we-solve-img position-relative">

                                    <img class="for-parents-img w-100  hp-250" src="{{ asset('img/img.png') }}"
                                    alt="Children Group">
                                    <div class="carousel-badge">
                                        <p>Proffessional</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-12 mb-3">
                                <div class="carousel-text-area ">
                                    <div class="our-values-content-title">
                                        Smarter Tools bring better efficiency
                                    </div>
                                    <div class="mb-2 blue-tick-point">

                                        <h4 class="mb-2">
                                            Tools That Work As Hard As You Do
                                        </h4>
                                        <p>From scheduling to client management—we simplify your backend, so you focus on
                                            delivering care, not chasing admin.
                                        </p>
                                    </div>
                                    <div class="blue-tick-point">
                                        <h4 class="mb-2">
                                            Built to Grow With You
                                        </h4>
                                        <p class="mb-2">Whether you’re a single-practice setup or scaling up, our platform adapts to your
                                            workflow and business goals.
                                        </p>
                                        <a href="{{ route('for_professional') }}" class="explore-more-btn">View More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Left and right controls/icons -->
                <button class="carousel-control-prev challenges-carousel-leftBtn" type="button" data-bs-target="#demo" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next challenges-carousel-rightBtn" type="button" data-bs-target="#demo" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>
    <div class="mt-4">
        <div class="container">
            <div class="section-title text-center testiheight">
                <h1>Our Solution Ecosystem</h1>
            </div>
            <p class="text-center">From scheduling to client management—we simplify your backend, so you focus on
                delivering care, not chasing admin
            </p>
            <div class="trending-articles mt-5">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card yellow">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/AnIsRWcnm1_2024_05_07_193431pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Belong 1111
                                </div>
                                <div class="trending-card-desc">
                                    hose that belong to the newly proposed category. Ensure that each...
                                </div>
                                <a href="http://127.0.0.1:8000/article/belong-1111" class="trending-card-link">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card blue">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/QiIAUrwAjE_2024_04_15_160629pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Deeeefinition
                                </div>
                                <div class="trending-card-desc">
                                    Begin by clearly defining the proposed category. Specify the type...
                                </div>
                                <a href="http://127.0.0.1:8000/article/deeeefinition" class="trending-card-link">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card blue">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/DmqoQGHAK7_2024_07_30_131731pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Carefully Please Product ...
                                </div>
                                <div class="trending-card-desc">
                                    productsproductsproductsproductsproductsproductscarefully Please ...
                                </div>
                                <a href="http://127.0.0.1:8000/article/carefully-please-product-is-appropriately-tagged-including"
                                    class="trending-card-link">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card yellow">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/QiIAUrwAjE_2024_04_15_160629pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Deeeefinition
                                </div>
                                <div class="trending-card-desc">
                                    Begin by clearly defining the proposed category. Specify the type...
                                </div>
                                <a href="http://127.0.0.1:8000/article/deeeefinition" class="trending-card-link">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">

                        <div class="trending-card yellow">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/AnIsRWcnm1_2024_05_07_193431pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Belong 1111
                                </div>
                                <div class="trending-card-desc">
                                    hose that belong to the newly proposed category. Ensure that each...
                                </div>
                                <a href="http://127.0.0.1:8000/article/belong-1111" class="trending-card-link">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card blue">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/DmqoQGHAK7_2024_07_30_131731pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Carefully Please Product ...
                                </div>
                                <div class="trending-card-desc">
                                    productsproductsproductsproductsproductsproductscarefully Please ...
                                </div>
                                <a href="http://127.0.0.1:8000/article/carefully-please-product-is-appropriately-tagged-including"
                                    class="trending-card-link">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card blue">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/DmqoQGHAK7_2024_07_30_131731pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Carefully Please Product ...
                                </div>
                                <div class="trending-card-desc">
                                    productsproductsproductsproductsproductsproductscarefully Please ...
                                </div>
                                <a href="http://127.0.0.1:8000/article/carefully-please-product-is-appropriately-tagged-including"
                                    class="trending-card-link">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="trending-card yellow">
                            <div class="trending-card-image">
                                <img src="{{ asset('assets/blog_image/AnIsRWcnm1_2024_05_07_193431pm.jpg') }}"
                                    alt="Pretend Play">
                            </div>
                            <div class="trending-card-content">
                                <div class="trending-card-title">
                                    Belong 1111
                                </div>
                                <div class="trending-card-desc">
                                    hose that belong to the newly proposed category. Ensure that each...
                                </div>
                                <a href="http://127.0.0.1:8000/article/belong-1111" class="trending-card-link">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="embracing-differences-section  py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="image-container">
                        <div class="image-wrapper">
                            <img class="for-parents-img" src="{{asset('img/aboutimg2.webp')}}" alt="Children Group">
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="content-wrapper">
                        <h1>Born From One Family's Journey</h1>
                        <div class="title-shape2 mb-3"></div>
                        <p>We believe autism is not a limitation—it’s a different way of experiencing the world. Every child
                            deserves the right tools, understanding, and support to thrive in their own unique way.
                            Here, we come together to build a platform that supports families, brings professionals within
                            reach, and encourages a world where neurodiversity is understood with empathy, dignity, and
                           everyday action.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="Our-Commitments py-5 mb-4">
        <div class="container">
            <div class="section-title  mb-4">
                <h1 class="">
                    Commitments & Compliances
                </h1>
            </div>
            <p class="text-center">Trust is the foundation of care. We design every tool with strict security and
                compliance at the
                core.
            </p>
            <div class="row mt-5">
                <div class="col-lg-6 col-12 mb-4">
                    <div class="our-commitments-card  py-4 px-3 rounded  ">
                        <h4>Data Encryption </h4>
                        <p>All personal and therapy data is encrypted at rest and <br> in transit.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-12 mb-4">
                    <div class="our-commitments-card  py-4 px-3 rounded  ">
                        <h4>Role-Based Access </h4>
                        <p>Only authorized users can access sensitive information, with <br> strict permission protocols.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-12 mb-4">
                    <div class="our-commitments-card  py-4 px-3 rounded ">
                        <h4>Secure Cloud Hosting </h4>
                        <p>Hosted on industry-grade infrastructure with multi-layered <br> security.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-12 mb-4">
                    <div class="our-commitments-card  py-4 px-3 rounded ">
                        <h4>Consent-First Approach </h4>
                        <p>Families are always in control of what’s shared and with <br> whom.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-12 mb-4">
                    <div class="our-commitments-card  py-4 px-3 rounded ">
                        <h4>Audit Trails </h4>
                        <p>Transparent tracking of all changes and access for complete <br> accountability.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-12 mb-4">
                    <div class="our-commitments-card  py-4 px-3 rounded  ">
                        <h4>Regulatory Compliance </h4>
                        <p>Built to align with India’s emerging healthcare data laws <br> and global best practices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Call to Action Section -->
    <section class="cta-section py-5"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('{{ asset('assets/images/search-bg.jpg') }}') center/contain;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h1
                        style="font-size: 32px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Need guidance?</h1>
                    <p class="lead mb-2" style="font-size: 16px; margin-top: 10px;"> We would love to help you.</p>
                    <div
                        style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 20px; position: relative;">
                    </div>
                    <div class="d-flex justify-content-center align-items-center gap-3">
                        <a href="#" class="btn btn-primary"
                            style="font-size: 1rem; padding: 6px 22px;border-radius:50px">
                            <i class="j-button-icon icon-left"><svg viewBox="0 0 24 24" fill="none"
                                    style="width:20px" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19 4H5a3 3 0 00-3 3v8a3 3 0 003 3h3v1a2 2 0 003.2 1.6l3.47-2.6H19a3 3 0 003-3V7a3 3 0 00-3-3zm-7 12.5a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5zm1.32-4.62l-.33.24A1 1 0 0111 12a2.18 2.18 0 011.17-1.76c.56-.4.83-.61.83-1.24a1.17 1.17 0 00-1-1 1.17 1.17 0 00-1 1 1 1 0 01-2 0 3.16 3.16 0 013-3 3.16 3.16 0 013 3 3.31 3.31 0 01-1.68 2.88z"
                                        fill="currentColor"></path>
                                </svg></i>
                            Help Desk</a>
                        <a href="#" class="btn btn-primary"
                            style="font-size: 1rem; padding: 6px 22px;border-radius:50px">
                            <i class="j-button-icon icon-left"><svg viewBox="0 0 24 24" fill="none"
                                    style="width:20px" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M15 4H9a7 7 0 00-1 13.92V20a1.5 1.5 0 002.4 1.2l4.27-3.2H15a7 7 0 000-14zm-7 8a1 1 0 110-2 1 1 0 010 2zm4 0a1 1 0 110-2 1 1 0 010 2zm4 0a1 1 0 110-2 1 1 0 010 2z"
                                        fill="currentColor"></path>
                                </svg></i>
                            Chat Support</a>
                        <a href="#" class="btn btn-primary"
                            style="font-size: 1rem; padding: 6px 22px;border-radius:50px">
                            <i class="j-button-icon icon-left"><svg viewBox="0 0 24 24" fill="none"
                                    style="width:20px" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.27 15.73c3.74 3.75 7.07 3.85 8.48 3.68a1.89 1.89 0 001.13-.57l1-1a2 2 0 000-2.83l-.71-.71a2 2 0 00-2.82 0l-.71.71a.997.997 0 01-1.095.219.998.998 0 01-.325-.219L9 10.79a.999.999 0 010-1.42l.71-.71a2 2 0 000-2.82L9 5.13a2 2 0 00-2.83 0l-1 1a1.89 1.89 0 00-.57 1.13c-.18 1.4-.08 4.74 3.67 8.47z"
                                        fill="currentColor"></path>
                                </svg></i>
                            Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $(function() {
            initSlider();
        });

        function initSlider() {
            var slider = $(".slider");
            slider.on("init", function(slick) {
                checkSlides(this, 0);
            });
            slider.on("beforeChange", function(event, slick, currentSlide, nextSlide) {
                $(this).addClass("changing");
            });
            slider.on("afterChange", function(event, slick, currentSlide) {
                $(this).removeClass("changing");
                checkSlides(this, currentSlide);
            });
            slider.slick({
                prevArrow: "<button type='button' class='slick-prev' aria-label='Previous picture'></button>",
                nextArrow: "<button type='button' class='slick-next' aria-label='Next Picture'></button>",
                centerMode: true,
                variableWidth: true,
                dots: true,
                autoplay: true,
                slidesToShow: 1,
            });
        }

        function checkSlides(slider, currentSlide) {
            var slides = $(".slide", $(slider));
            slides.removeClass("prev");
            slides.filter(function(index) {
                return $(this).attr("data-slick-index") < currentSlide;
            }).addClass("prev");;
        }
    </script>
    <script>
        $(function() {
            var swiper = new Swiper('.carousel-gallery .swiper-container', {
                effect: 'slide',
                speed: 900,
                slidesPerView: 5,
                spaceBetween: 20,
                simulateTouch: true,
                autoplay: {
                    delay: 5000,
                    stopOnLastSlide: false,
                    disableOnInteraction: false
                },
                pagination: {
                    el: '.carousel-gallery .swiper-pagination',
                    clickable: true
                },
                breakpoints: {
                    // when window width is <= 320px
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 5
                    },
                    // when window width is <= 480px
                    425: {
                        slidesPerView: 2,
                        spaceBetween: 10
                    },
                    // when window width is <= 640px
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 20
                    }
                }
            }); /*http://idangero.us/swiper/api/*/
        });
    </script>
    <script>
        $(document).ready(function() {
            var $slider = $('.intervention-slider').not('.latest-products-slider');
            $slider.slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: false, // Disable default arrows
                dots: false,
                pauseOnHover: true,
                responsive: [{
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
            $('.intervention-areas-section .slider-nav .prev-arrow').first().click(function() {
                $slider.slick('slickPrev');
            });
            $('.intervention-areas-section .slider-nav .next-arrow').first().click(function() {
                $slider.slick('slickNext');
            });
            // Latest Products slider
            var $latestSlider = $('.latest-products-slider');
            $latestSlider.slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: false,
                dots: false,
                pauseOnHover: true,
                responsive: [{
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
            $('.intervention-areas-section .slider-nav .prev-arrow').last().click(function() {
                $latestSlider.slick('slickPrev');
            });
            $('.intervention-areas-section .slider-nav .next-arrow').last().click(function() {
                $latestSlider.slick('slickNext');
            });
        });
    </script>
    <script>
        $('.challenges-we-solve-carousel').carousel({
            interval: 4000
        })
    </script>
@endsection
