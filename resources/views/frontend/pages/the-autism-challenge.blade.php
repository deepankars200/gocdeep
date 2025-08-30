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


        .text-green-500 {
            --tw-text-opacity: 1;
            color: rgb(34 197 94 / var(--tw-text-opacity, 1));
        }

        .text-red-500 {
            --tw-text-opacity: 1;
            color: rgb(239 68 68 / var(--tw-text-opacity, 1));
        }

        .text-orange-500 {
            --tw-text-opacity: 1;
            color: rgb(249 115 22 / var(--tw-text-opacity, 1));
        }

        .text-blue-500 {
            --tw-text-opacity: 1;
            color: rgb(59 130 246 / var(--tw-text-opacity, 1));
        }

        .text-green-500 {
            --tw-text-opacity: 1;
            color: rgb(34 197 94 / var(--tw-text-opacity, 1));
        }

        .text-orange-600 {
            --tw-text-opacity: 1;
            color: rgb(234 88 12 / var(--tw-text-opacity, 1));
        }

        .text-red-600 Specificity: (0, 1, 0) {
            --tw-text-opacity: 1;
            color: rgb(220 38 38 / var(--tw-text-opacity, 1));
        }
    </style>
    <section class="relative py-5 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-purple-600/10"></div>
        <div class="  mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <h1 class="">Tackling Autism's Challenges
                    Together</h1>
                <div
                    style="width: 80px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 0px; margin-bottom: 20px; position: relative; ">
                </div>
                <p class="text-xl w-700 mb-8 max-w-3xl mx-auto leading-relaxed">Unique challenges in this space often hinder
                    progress. We're working to close the gap between ideas and impact to address the pressing needs of the
                    autism community.</p>
                <div class=" justify-center">
                    <a href="#" class="btn btn-primary"
                        style="font-size: 1rem; padding: 16px 22px;border-radius:50px">
                        <i class="j-button-icon icon-left"></i>
                        Join Our Mission
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5 bg-white">
        <div class="  mx-auto px-4 sm:px-6 px-5 container">
            <div class="grid grid-cols-2 gap-5 items-items-center">
                <div>
                    <div class="section-header ps-0 ">
                        <h2 class="text-3xl font-bold  mb-3">A Challenge of Magnitude & Complexity</h2>
                    </div>
                    <p class="text-lg text-gray-700 mb-4">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Labore
                        deserunt dolores ut culpa, soluta quasi inventore mollitia iure voluptas sed delectus animi veniam,
                        autem, eveniet debitis maiores repellendus fugiat sapiente?</p>
                    <p class=" mb-5">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ex tempore
                        repellendus labore consectetur repudiandae quae similique, deleniti in, enim obcaecati fuga delectus
                        laboriosam molestiae expedita!</p>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-4 rounded">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white rounded-lg p-1 shadow text-center">
                            <div
                                class="bg-gray-50 px-4 py-2 rounded-xl text-center hover:shadow-lg transition-all duration-300 ">
                                <div class="flex justify-center mb-3"><svg xmlns="http://www.w3.org/2000/svg" width="38"
                                        height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-users text-blue-600">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl w-700 text-gray-900 mb-2">5.4M</h2>
                                <h5 class="">Adults with autism in the US</h5>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-2 shadow text-center">
                            <div
                                class="bg-gray-50 px-4 py-2 rounded-xl text-center hover:shadow-lg transition-all duration-300 ">
                                <div class="flex justify-center mb-3"><svg xmlns="http://www.w3.org/2000/svg" width="38"
                                        height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-brain text-blue-600">
                                        <path
                                            d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z">
                                        </path>
                                        <path
                                            d="M12 5a3 3 0 1 1 5.997.125 4 4 0 0 1 2.526 5.77 4 4 0 0 1-.556 6.588A4 4 0 1 1 12 18Z">
                                        </path>
                                        <path d="M15 13a4.5 4.5 0 0 1-3-4 4.5 4.5 0 0 1-3 4"></path>
                                        <path d="M17.599 6.5a3 3 0 0 0 .399-1.375"></path>
                                        <path d="M6.003 5.125A3 3 0 0 0 6.401 6.5"></path>
                                        <path d="M3.477 10.896a4 4 0 0 1 .585-.396"></path>
                                        <path d="M19.938 10.5a4 4 0 0 1 .585.396"></path>
                                        <path d="M6 18a4 4 0 0 1-1.967-.516"></path>
                                        <path d="M19.967 17.484A4 4 0 0 1 18 18"></path>
                                    </svg></div>
                                <h2 class="text-3xl w-700 text-gray-900 mb-2">1.4M</h2>
                                <h5 class="">Children with autism in the US</h5>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-2 shadow text-center">
                            <div
                                class="bg-gray-50 px-4 py-2 rounded-xl text-center hover:shadow-lg transition-all duration-300 ">
                                <div class="flex justify-center mb-3"><svg xmlns="http://www.w3.org/2000/svg" width="38"
                                        height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-heart text-red-500">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z">
                                        </path>
                                    </svg></div>
                                <h2 class="text-3xl w-700 text-gray-900 mb-2">Multiple</h2>
                                <h5 class="">Common comorbidities</h5>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-2 shadow text-center">
                            <div
                                class="bg-gray-50 px-4 py-2 rounded-xl text-center hover:shadow-lg transition-all duration-300 ">
                                <div class="flex justify-center mb-3"><svg xmlns="http://www.w3.org/2000/svg" width="38"
                                        height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-trending-up text-green-500">
                                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                        <polyline points="16 7 22 7 22 13"></polyline>
                                    </svg>
                                </div>
                                <h2 class="text-3xl w-700 text-gray-900 mb-2">Growing</h2>
                                <h5 class="">Need for innovation</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="  mx-auto px-4 sm:px-6 container">
            <h1 class="text-center">Barriers to Equitable Opportunities</h1>
            <div
                style="width: 80px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 0px; margin-bottom: 20px; position: relative; ">
            </div>
            <p class="text-xl w-700 mb-8 max-w-3xl mx-auto leading-relaxed text-center">Individuals with autism and their
                families face
                challenges across education, healthcare, and human services
            </p>
            {{-- <div class="text-center mb-5">
                <div class="section-title text-center mb-4">
                    <h2 class=" mb-2">Barriers to Equitable Opportunities</h2>
                </div>
                <p class="text-xl  max-w-3xl mx-auto">Individuals with autism and their families face
                    challenges across education, healthcare, and human services
                </p>
            </div> --}}
            <div class="row ">
                <div class="col-lg-6">
                    <div
                        class=" bg-white rounded-2xl shadow mb-4 hover:shadow-lg transition-all duration-300 overflow-hidden  whole-sdg-card">
                        <div class="p-6 cursor-pointer view-content-sdg">
                            <div class="">
                                <div class="d-flex space-x-4 w-100 gap-4">
                                    <div
                                        class="p-3 bg-gradient-to-r from-green-400 to-green-600 rounded flex items-center justify-center text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-heart text-red-500">
                                            <path
                                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="">Healthcare Access</h3>
                                        <p class="">Many individuals lack access to diagnosis, treatment, and
                                            ongoing support services.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div
                        class=" bg-white rounded-2xl shadow mb-4 hover:shadow-lg transition-all duration-300 overflow-hidden  whole-sdg-card">
                        <div class="p-6 cursor-pointer view-content-sdg">
                            <div class="">
                                <div class="d-flex space-x-4 w-100 gap-4">
                                    <div
                                        class="p-3 bg-gradient-to-r from-red-400 to-red-600 rounded flex items-center justify-center text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-book-open text-blue-500">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="">Educational Challenges</h3>
                                        <p class="">Limited access to appropriate educational resources and
                                            specialized learning environments.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div
                        class=" bg-white rounded-2xl shadow mb-4 hover:shadow-lg transition-all duration-300 overflow-hidden  whole-sdg-card">
                        <div class="p-6 cursor-pointer view-content-sdg">
                            <div class="">
                                <div class="d-flex space-x-4 w-100 gap-4">
                                    <div
                                        class="p-3 bg-gradient-to-r from-purple-400  rounded flex items-center justify-center text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-home text-green-500">
                                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="">Independent Living
                                        </h3>
                                        <p class="">Struggles with communication, comorbidities, and achieving
                                            independent living goals.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div
                        class=" bg-white rounded-2xl shadow mb-4 hover:shadow-lg transition-all duration-300 overflow-hidden  whole-sdg-card">
                        <div class="p-6 cursor-pointer view-content-sdg">
                            <div class="">
                                <div class="d-flex space-x-4 w-100 gap-4">
                                    <div
                                        class="p-3 bg-gradient-to-r from-pink-400 to-pink-600 rounded flex items-center justify-center text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-alert-triangle text-orange-500">
                                            <path
                                                d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z">
                                            </path>
                                            <path d="M12 9v4"></path>
                                            <path d="M12 17h.01"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="">Employment Barriers</h3>
                                        <p class="">Low-income or unemployment persist, even for those with
                                            high school or college degrees.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="who-can-join bg-none">
        <div class="container">
            <div class="row ">
                <div class="col-lg-4 col-sm-12 my-auto mx-auto pt-5">
                    <div class="who-can-join-header ">
                        <div class="section-header ps-0 mb-1">
                            <h1>The Need for Unity</h1>
                        </div>
                        <div class="title-shape2 mb-3"></div>
                        <p>The lack of clarity surrounding best practices is often at the source of the community's divide.
                            We need to bring together diverse perspectives and expertise to create meaningful change.
                        </p>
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
                    <div class="intervention-slider latest-products-slider slick-initialized slick-slider">
                        <div aria-live="polite" class="slick-list draggable">
                            <div class="slick-track"
                                style="opacity: 1; width: 711px; transform: translate3d(0px, 0px, 0px);" role="listbox">
                                <div class="slide slick-slide slick-current slick-active" data-slick-index="0"
                                    aria-hidden="false" style="width: 237px;" tabindex="-1" role="option"
                                    aria-describedby="slick-slide00">
                                    <div class="intervention-card border-0 p-0">
                                        <div class="trending-card yellow d-flex flex-column align-items-start gap-2">
                                            <div class="trending-card-image">
                                                <img src="{{ asset('assets/blog_image/pretend-play.jpg') }}"
                                                    alt="Pretend Play">
                                            </div>
                                            <div class="trending-card-content">
                                                <div class="trending-card-title fs-5">Countless Expressions
                                                </div>
                                                <div class="trending-card-desc">Just as there are countless expressions of
                                                    autism, <br> there are endless ways to treat it.
                                                </div>
                                                {{-- <a href="#" class="trending-card-link" tabindex="0">Read More</a> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="slide slick-slide slick-active" data-slick-index="1" aria-hidden="false"
                                    style="width: 237px;" tabindex="-1" role="option"
                                    aria-describedby="slick-slide01">
                                    <div class="intervention-card border-0 p-0">
                                        <div class="trending-card blue d-flex flex-column align-items-start gap-2">
                                            <div class="trending-card-image">
                                                <img src="{{ asset('assets/blog_image/inclusive-friendships.jpg') }}"
                                                    alt="Pretend Play">
                                            </div>
                                            <div class="trending-card-content">
                                                <div class="trending-card-title fs-5">Competing Approaches
                                                </div>
                                                <div class="trending-card-desc">Behavioral and developmental therapists
                                                    often compete rather than collaborate effectively.
                                                </div>
                                                {{-- <a href="#" class="trending-card-link" tabindex="0">Read More</a> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="slide slick-slide slick-active" data-slick-index="2" aria-hidden="false"
                                    style="width: 237px;" tabindex="-1" role="option"
                                    aria-describedby="slick-slide02">
                                    <div class="intervention-card border-0 p-0">
                                        <div class="trending-card yellow d-flex flex-column align-items-start gap-2">
                                            <div class="trending-card-image">
                                                <img src="{{ asset('assets/blog_image/pretend-play.jpg') }}"
                                                    alt="Pretend Play">
                                            </div>
                                            <div class="trending-card-content">
                                                <div class="trending-card-title fs-5">Technology Skepticism
                                                </div>
                                                <div class="trending-card-desc">Many providers and payors remain skeptical
                                                    due to limited information and access.
                                                </div>
                                                {{-- <a href="#" class="trending-card-link" tabindex="0">Read More</a> --}}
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
    </section>
    <section id="solutions" class="py-20 bg-gray-50 bg-gradient-to-br">
        <div class="  mx-auto sm:px-6 container">
            <h1 class="text-center">Accelerating Positive Impact Together</h1>
            <div
                style="width: 80px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 0px; margin-bottom: 20px; position: relative; ">
            </div>
            <p class="text-xl w-700 mb-8 max-w-3xl mx-auto leading-relaxed text-center">We bring together leaders,
                innovators, advocates,
                mentors, philanthropists, and partners around innovative solutions for the largest challenges facing
                autism.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded shadow hover:shadow-xl transition-all duration-300 ">
                    <div class="flex items-center mb-6 gap-3">
                        <div class="p-3 bg-gray-50 rounded-lg mr-4 bg-gradient-to-r"><svg
                                xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-users text-blue-600">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg></div>
                        <div>
                            <h3 class="  mb-1">Enable Institutions and Individuals</h3>
                            <p class=" leading-relaxed">We work with organizations and individuals to build capacity,
                                share resources.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-4 rounded shadow hover:shadow-xl transition-all duration-300 ">
                    <div class="flex items-center mb-6 gap-3">
                        <div class="p-3 bg-gray-50 rounded-lg mr-4 bg-gradient-to-r"><svg
                                xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-target text-green-600">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg></div>
                        <div>
                            <h3 class="  mb-1">Address Unmet Needs and Gaps</h3>
                            <p class=" leading-relaxed">Identifying and filling critical gaps in services, research,
                                and support systems.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-4 rounded shadow hover:shadow-xl transition-all duration-300 ">
                    <div class="flex items-center mb-6 gap-3">
                        <div class="p-3 bg-gray-50 rounded-lg mr-4 bg-gradient-to-r"><svg
                                xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-zap text-purple-600">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                            </svg></div>
                        <div>
                            <h3 class="  mb-1">Support Top Innovators</h3>
                            <p class=" leading-relaxed">Connecting breakthrough innovations with the resources and
                                partnerships they need to scale.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-4 rounded shadow hover:shadow-xl transition-all duration-300 ">
                    <div class="flex items-center mb-6 gap-3">
                        <div class="p-3 bg-gray-50 rounded-lg mr-4 bg-gradient-to-r"><svg
                                xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-eye text-orange-600">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg></div>
                        <div>
                            <h3 class="  mb-1">Increase Visibility</h3>
                            <p class=" leading-relaxed">Showcasing successful initiatives and creating awareness
                                around effective solutions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="cta-section py-5"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('{{ asset('assets/images/search-bg.jpg') }}') center/contain;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h1
                        style="font-size: 32px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Ready to Make a Difference?</h1>
                    <p class="lead mb-2" style="font-size: 16px; margin-top: 10px;"> Join our mission to create meaningful
                        change in the autism community. Together, we can build a more inclusive and supportive future.</p>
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
                            Get Involved</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
@endsection
