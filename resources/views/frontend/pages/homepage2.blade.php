@extends('frontend.layout.master_layout2')

@section('main-content')
    @php
        use Carbon\Carbon;
    @endphp

    <!-- Add Slick Slider CSS -->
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
        
        /* Intervention Areas Navigation Arrows */
        .intervention-slider-container {
            position: relative;
        }
        
        .intervention-nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            font-size: 14px;
            border-radius: 50%;
            padding: 0;
            background: #0066cc;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
        }
        
        .intervention-nav-arrow:hover {
            background: #0056b3;
            transform: translateY(-50%) scale(1.05);
        }
        
        .intervention-nav-arrow i {
            color: #fff;
            font-size: 14px;
        }
        
        .intervention-prev-arrow {
            left: -20px;
        }
        
        .intervention-next-arrow {
            right: -20px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .intervention-nav-arrow {
                width: 28px;
                height: 28px;
            }
            
            .intervention-prev-arrow {
                left: -15px;
            }
            
            .intervention-next-arrow {
                right: -15px;
            }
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

        /* Mobile responsive banner title */
        @media (max-width: 768px) {
            .banner-content h1 {
                font-size: 25px !important;
                margin-bottom: 15px;
            }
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
            height: 141px;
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

        .trending-card-title {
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
                flex-direction: row;
                align-items: center;
                gap: 16px;
                height: auto;
                min-height: 120px;
            }

            .trending-card-image {
                width: 70px;
                height: 70px;
                flex-shrink: 0;
            }

            .trending-card-content {
                flex: 1;
                min-width: 0;
            }
        }

        /* Additional mobile optimizations for very small screens */
        @media (max-width: 576px) {
            .trending-card {
                padding: 8px 12px;
                gap: 12px;
                min-height: 100px;
            }

            .trending-card-image {
                width: 60px;
                height: 60px;
            }

            .trending-card-title {
                font-size: 13px;
                margin-bottom: 4px;
            }

            .trending-card-desc {
                font-size: 12px;
                margin-bottom: 4px;
            }

            .trending-card-link {
                font-size: 12px;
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
        
        /* Ensure uniform text width across all cards */
        .card-content {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            min-height: 120px;
            width: 100%; /* Full width for background gradient */
        }
        
        .card-content h3,
        .card-content p {
            width: 100%;
            max-width: 280px; /* Fixed maximum width for text elements */
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .card-content h3 {
            margin-bottom: 8px;
            line-height: 1.2;
        }
        
        .card-content p {
            margin-bottom: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Mobile responsive styles for trending categories */
        @media (max-width: 991px) {
            .trending-categories-section {
                padding: 15px 0;
            }

            .categories-grid {
                gap: 0;
                margin-top: 20px;
            }

            .categories-row {
                flex-direction: column;
                gap: 0;
                margin-bottom: 15px;
            }

            .categories-row:last-child {
                margin-bottom: 0;
            }

            .category-card {
                width: 100% !important;
                height: 200px;
                margin-bottom: 15px;
            }

            .category-card:last-child {
                margin-bottom: 0;
            }

            .card-content {
                padding: 20px;
                min-height: 100px;
            }

            .card-content h3 {
                font-size: 20px;
                margin-bottom: 8px;
            }

            .card-content p {
                font-size: 13px;
                -webkit-line-clamp: 2;
            }
        }

        /* Small mobile optimizations */
        @media (max-width: 576px) {
            .trending-categories-section {
                padding: 10px 0;
            }

            .categories-grid {
                gap: 0;
                margin-top: 15px;
            }

            .categories-row {
                gap: 0;
                margin-bottom: 12px;
            }

            .categories-row:last-child {
                margin-bottom: 0;
            }

            .category-card {
                height: 180px;
                margin-bottom: 12px;
            }

            .category-card:last-child {
                margin-bottom: 0;
            }

            .card-content {
                padding: 15px;
                min-height: 80px;
            }

            .card-content h3 {
                font-size: 18px;
                margin-bottom: 6px;
            }

            .card-content p {
                font-size: 12px;
            }
        }
        


        /* Latest Products Section Styling */
        .latest-products-section {
            padding: 20px 0;
            background: #fff;
        }
        
        .latest-products-slider {
            margin-top: 30px;
            padding-bottom: 30px; /* Add bottom padding for shadow visibility */
            overflow: visible; /* Ensure shadows are not cropped */
        }
        
        .latest-products-slider .slide {
            padding: 0 10px;
            margin-bottom: 20px; /* Add bottom margin for shadow visibility */
            position: relative; /* Ensure proper positioning context */
        }
        
        .latest-products-slider .product-card {
            height: 400px; /* Fixed uniform height for all cards */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 10px; /* Ensure bottom margin for shadow */
            display: flex;
            flex-direction: column;
        }
        
        .latest-products-slider .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
            z-index: 10; /* Bring hovered card above others */
        }
        
        .latest-products-slider .product-img {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            height: 200px; /* Fixed height for image section */
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0; /* Prevent image section from shrinking */
        }
        
        .latest-products-slider .product-img img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .latest-products-slider .product-info {
            flex: 1; /* Take remaining space */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }
        
        .latest-products-slider .product-info h5 {
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 16px;
            color: #333;
            line-height: 1.3;
            margin-bottom: 8px;
            height: 40px; /* Fixed height for title */
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .latest-products-slider .product-info p {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 15px;
            height: 40px; /* Fixed height for description */
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .latest-products-slider .price {
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .latest-products-slider .btn-outline-primary {
            font-size: 14px;
            padding: 6px 12px;
            align-self: flex-start; /* Align button to the left */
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
                padding-left: 0;
            }

            .content-wrapper {
                padding-left: 15px;
                padding-right: 15px;
                text-align: center;
            }

            .content-wrapper h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 767px) {
            .embracing-differences-section {
                padding: 20px 0;
            }

            .image-container {
                margin-bottom: 30px;
                padding: 0 15px;
            }

            .image-wrapper img {
                width: 100%;
                border-radius: 15px;
            }

            .content-wrapper {
                padding: 0 15px;
                text-align: left;
            }

            .content-wrapper h1 {
                font-size: 28px;
                text-align: left;
                margin-bottom: 20px;
            }

            .content-wrapper p {
                text-align: left;
                margin-bottom: 25px;
            }

            .explore-more-btn {
                text-align: left;
                display: inline-block;
            }
        }

        /* Extra small mobile optimizations */
        @media (max-width: 576px) {
            .embracing-differences-section {
                padding: 15px 0;
            }

            .image-container {
                margin-bottom: 25px;
                padding: 0 20px;
            }

            .image-wrapper img {
                width: 100%;
                border-radius: 12px;
            }

            .content-wrapper {
                padding: 0 20px;
            }

            .content-wrapper h1 {
                font-size: 24px;
                margin-bottom: 18px;
            }

            .content-wrapper p {
                font-size: 14px;
                margin-bottom: 20px;
            }

            .explore-more-btn {
                padding: 8px 12px;
                font-size: 13px;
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
            font-size: 22px;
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
            align-items: start;
            justify-content: flex-start;
            padding-left: 40px;
        }

        .our-values-content-inner {
            max-width: 700px;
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

            .our-values-content-inner {
                max-width: 600px;
            }
        }

        @media (max-width: 768px) {
            .our-values-section {
                padding: 30px 15px;
                margin-bottom: 30px;
            }

            .our-values-accordion {
                height: 440px;
                margin-bottom: 25px;
            }

            .our-values-accordion-item {
                margin: 0 4px;
                border-radius: 15px;
                height: 100%;
            }

            .our-values-accordion-item img {
                height: 100%;
                min-height: 440px;
            }

            .our-values-accordion-label {
                font-size: 16px;
                letter-spacing: 0.5px;
                text-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
            }

            .our-values-content-title {
                font-size: 1.3rem;
                margin-bottom: 10px;
            }

            .our-values-content-desc {
                font-size: 14px;
                line-height: 1.5;
            }

            .our-values-desc {
                font-size: 14px;
                margin-bottom: 25px;
                padding: 0 10px;
            }
        }

        /* Small mobile optimizations */
        @media (max-width: 576px) {
            .our-values-section {
                padding: 20px 10px;
                margin-bottom: 25px;
            }

            .our-values-accordion {
                height: 400px;
                margin-bottom: 20px;
            }

            .our-values-accordion-item img {
                min-height: 400px;
            }

            .our-values-accordion-item {
                margin: 0 3px;
                border-radius: 12px;
            }

            .our-values-accordion-label {
                font-size: 14px;
                letter-spacing: 0.3px;
                text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
            }

            .our-values-content-title {
                font-size: 1.2rem;
                margin-bottom: 8px;
            }

            .our-values-content-desc {
                font-size: 13px;
                line-height: 1.4;
            }

            .our-values-desc {
                font-size: 13px;
                margin-bottom: 20px;
                padding: 0 8px;
            }
        }

        /* Extra small mobile optimizations */
        @media (max-width: 480px) {
            .our-values-section {
                padding: 15px 8px;
                margin-bottom: 20px;
            }

            .our-values-accordion {
                height: 360px;
                margin-bottom: 15px;
            }

            .our-values-accordion-item img {
                min-height: 360px;
            }

            .our-values-accordion-item {
                margin: 0 2px;
                border-radius: 10px;
            }

            .our-values-accordion-label {
                font-size: 12px;
                letter-spacing: 0.2px;
                text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            }

            .our-values-content-title {
                font-size: 1.1rem;
                margin-bottom: 6px;
            }

            .our-values-content-desc {
                font-size: 12px;
                line-height: 1.3;
            }

            .our-values-desc {
                font-size: 12px;
                margin-bottom: 15px;
                padding: 0 5px;
            }
        }

        /* Mobile responsive styles for Features section */
        @media (max-width: 768px) {
            .features-section {
                padding: 15px 0 !important;
            }

            .features-section .col-sm-6 {
                width: 50% !important;
                float: left !important;
            }

            .features-section .col-sm-6:nth-child(odd) {
                clear: left;
            }

            /* Center the last icon (5th) on mobile */
            .features-section .col-sm-6:last-child {
                float: none !important;
                margin: 0 auto !important;
                clear: both !important;
            }

            .feature-box {
                padding: 15px 10px !important;
                margin-bottom: 15px;
            }

            .feature-icon img {
                width: 60px !important;
                height: 60px !important;
            }

            .feature-box h4 {
                font-size: 13px !important;
                margin-bottom: 4px !important;
            }

            .feature-box p {
                font-size: 12px !important;
                line-height: 1.3;
            }
        }

        /* Mobile responsive styles for Our Partners section */
        @media (max-width: 768px) {
            .our-partners-section .col-sm-4 {
                width: 33.333% !important;
                float: left !important;
                padding: 0 5px !important;
            }

            .our-partners-section .col-sm-4:nth-child(3n+1) {
                clear: left;
            }

            .our-partners-section .row {
                width: 100% !important;
                margin: 0 !important;
            }
        }

        @media (max-width: 576px) {
            .our-partners-section .col-sm-4 {
                width: 33.333% !important;
                float: left !important;
                padding: 0 3px !important;
            }

            .our-partners-section .col-sm-4:nth-child(3n+1) {
                clear: left;
            }
        }

        @media (max-width: 480px) {
            .our-partners-section .col-sm-4 {
                width: 33.333% !important;
                float: left !important;
                padding: 0 2px !important;
            }

            .our-partners-section .col-sm-4:nth-child(3n+1) {
                clear: left;
            }
        }

        @media (max-width: 576px) {
            .features-section {
                padding: 10px 0 !important;
            }

            .features-section .col-sm-6 {
                width: 50% !important;
                float: left !important;
            }

            .features-section .col-sm-6:nth-child(odd) {
                clear: left;
            }

            /* Center the last icon (5th) on mobile */
            .features-section .col-sm-6:last-child {
                float: none !important;
                margin: 0 auto !important;
                clear: both !important;
            }

            .feature-box {
                padding: 12px 8px !important;
                margin-bottom: 12px;
            }

            .feature-icon img {
                width: 50px !important;
                height: 50px !important;
            }

            .feature-box h4 {
                font-size: 12px !important;
                margin-bottom: 3px !important;
            }

            .feature-box p {
                font-size: 11px !important;
                line-height: 1.2;
            }
        }

        @media (max-width: 480px) {
            .features-section {
                padding: 8px 0 !important;
            }

            .features-section .col-sm-6 {
                width: 50% !important;
                float: left !important;
            }

            .features-section .col-sm-6:nth-child(odd) {
                clear: left;
            }

            /* Center the last icon (5th) on mobile */
            .features-section .col-sm-6:last-child {
                float: none !important;
                margin: 0 auto !important;
                clear: both !important;
            }

            .feature-box {
                padding: 10px 6px !important;
                margin-bottom: 10px;
            }

            .feature-icon img {
                width: 45px !important;
                height: 45px !important;
            }

            .feature-box h4 {
                font-size: 11px !important;
                margin-bottom: 2px !important;
            }

            .feature-box p {
                font-size: 10px !important;
                line-height: 1.1;
            }
        }

        #whyJoinImage {
            height: 315px;
        }

        /* Desktop layout for Features section - 5 icons properly distributed */
        @media (min-width: 992px) {
            .features-section .row {
                max-width: 1200px;
                margin: 0 auto;
            }
            
            .features-section .col-lg-2 {
                flex: 0 0 auto;
                width: 19% !important;
                margin: 0 0.5% !important;
            }

            .features-section .feature-box {
                padding: 25px 15px !important;
                min-height: 200px;
            }

            .features-section .feature-icon img {
                width: 90px !important;
                height: 90px !important;
            }

            .features-section .feature-box h4 {
                font-size: 16px !important;
                margin-bottom: 8px !important;
            }

            .features-section .feature-box p {
                font-size: 15px !important;
                line-height: 1.4;
            }
        }

        /* Mobile responsive styles for Why Join Us section */
        @media (max-width: 768px) {
            .why-join-section {
                padding: 40px 15px 30px 15px !important;
            }

            .why-join-tabs {
                gap: 8px !important;
                margin-bottom: 30px !important;
                flex-wrap: wrap;
                justify-content: center;
            }

            .why-join-tabs .why-join-tab-btn {
                font-size: 14px !important;
                padding: 12px 20px !important;
                min-width: auto;
                white-space: nowrap;
            }

            .why-join-tabs .why-join-tab-btn.active {
                font-size: 14px !important;
                padding: 12px 20px !important;
            }

            .why-join-content-row {
                flex-direction: column !important;
                align-items: center !important;
            }

            .why-join-content-row .col-lg-6:first-child {
                text-align: center !important;
                margin-bottom: 25px;
            }

            #whyJoinImage {
                max-width: 100% !important;
                height: 250px !important;
                margin: 0 auto;
                display: block;
            }

            .why-join-content-row .col-lg-6:last-child {
                padding-left: 0 !important;
                text-align: center;
            }

            .why-join-content-row .col-lg-6:last-child h2 {
                font-size: 1.5rem;
                margin-bottom: 15px;
            }

            .why-join-content-row .col-lg-6:last-child p {
                font-size: 14px;
                line-height: 1.5;
                margin-bottom: 20px;
            }
        }

        @media (max-width: 576px) {
            .why-join-section {
                padding: 30px 10px 25px 10px !important;
            }

            .why-join-tabs {
                gap: 6px !important;
                margin-bottom: 25px !important;
            }

            .why-join-tabs .why-join-tab-btn {
                font-size: 13px !important;
                padding: 10px 16px !important;
            }

            .why-join-tabs .why-join-tab-btn.active {
                font-size: 13px !important;
                padding: 10px 16px !important;
            }

            #whyJoinImage {
                height: 220px !important;
                margin-bottom: 20px;
            }

            .why-join-content-row .col-lg-6:last-child h2 {
                font-size: 1.3rem;
                margin-bottom: 12px;
            }

            .why-join-content-row .col-lg-6:last-child p {
                font-size: 13px;
                line-height: 1.4;
                margin-bottom: 18px;
            }
        }

        @media (max-width: 480px) {
            .why-join-section {
                padding: 25px 8px 20px 8px !important;
            }

            .why-join-tabs {
                gap: 4px !important;
                margin-bottom: 20px !important;
            }

            .why-join-tabs .why-join-tab-btn {
                font-size: 12px !important;
                padding: 8px 12px !important;
            }

            .why-join-tabs .why-join-tab-btn.active {
                font-size: 12px !important;
                padding: 8px 12px !important;
            }

            #whyJoinImage {
                height: 200px !important;
                margin-bottom: 18px;
            }

            .why-join-content-row .col-lg-6:last-child h2 {
                font-size: 1.2rem;
                margin-bottom: 10px;
            }

            .why-join-content-row .col-lg-6:last-child p {
                font-size: 12px;
                line-height: 1.3;
                margin-bottom: 15px;
            }
        }

        .why-join-tabs .why-join-tab-btn {
            font-size: 18px;
            font-weight: 600;
            color: #000;
            background: #fff;
            border: 0;
            border-radius: 0;
            padding: 16px 48px;
            outline: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .why-join-tabs .why-join-tab-btn.active {
            font-size: 18px;
            font-weight: 600;
            color: #0091ea;
            background: #fff;
            border-bottom: 2px solid #0091ea;
            border-radius: 0px;
            padding: 16px 48px;
            outline: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .our-values-content-desc {
            padding-left: 0.5rem;
            /* adds indentation */
            list-style: none;
            /* padding-left: 0; */
            /* shows bullet dots */
        }

        .our-values-content-desc li {
            position: relative;
            padding-left: 20px;
            margin-bottom: 10px;
            line-height: 1.6;
            /* spacing between list items */
        }

        .our-values-content-desc li::before {
            content: "✔";
            /* Tick mark */
            color: #007BFF;
            /* Bootstrap primary blue or your preferred shade */
            font-weight: bold;
            position: absolute;
            left: 0;
            top: 0;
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
                            <h3>224x7 Autism Support</h3>
                            <p>Have Questions?</p>
                            <p>Just Ask Reya</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1000">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/free-consultancy.png') }}" alt="Free Consultancy">
                        </div>
                        <div class="content">
                            <h3>Special Needs Products</h3>
                            <p>Sensory, therapy, and learning tools</p>
                            <p>Crafted for autism care</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1200">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/customization.png') }}" alt="Customization">
                        </div>
                        <div class="content">
                            <h3>Inspiring Stories</h3>
                            <p>Stories of strength and resilience</p>
                            <p>From our autism community</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1400">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/contractual-services.png') }}" alt="Contractual Services">
                        </div>
                        <div class="content">
                            <h3>Free Learning Resources</h3>
                            <p>Worksheets and guides for autism care</p>
                            <p>Curated and easy to access</p>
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
                            <div class="banner-slide active"
                                style="background-image: url('{{ asset('assets/blog_image/children-friendship.jpg') }}')">
                                <div class="banner-content">
                                    <h1>Cultivating Lasting Friendships<br>For Children With Autism</h1>
                                </div>
                            </div>
                            <div class="banner-slide"
                                style="background-image: url('{{ asset('assets/blog_image/banner2.jpg') }}')">
                                <div class="banner-content">
                                    <h1>Supporting Social Development<br>Through Play and Interaction</h1>
                                </div>
                            </div>
                            <div class="banner-slide"
                                style="background-image: url('{{ asset('assets/blog_image/banner3.jpg') }}')">
                                <div class="banner-content">
                                    <h1>Building Inclusive Communities<br>For Every Child</h1>
                                </div>
                            </div>
                            <div class="banner-slide"
                                style="background-image: url('{{ asset('assets/blog_image/banner4.jpg') }}')">
                                <div class="banner-content">
                                    <h1>Empowering Parents as<br>Social Development Partners</h1>
                                </div>
                            </div>
                            <div class="banner-slide"
                                style="background-image: url('{{ asset('assets/blog_image/banner5.jpg') }}')">
                                <div class="banner-content">
                                    <h1>Creating Lasting Bonds<br>Through Understanding</h1>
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
                        <div class="section-header">
                            <h2>Trending Articles</h2>
                        </div>
                        <div class="trending-articles">
                            @forelse ($trendingBlogs as $index=>$item)
                                @php
                                    // dd($item ) ;
                                @endphp
                                <div
                                    class="trending-card {{ $index == 0 ? 'yellow' : ($index == 1 ? 'blue' : ($index == 2 ? 'pink' : 'pink')) }}">
                                    <div class="trending-card-image">
                                        <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                            alt="Pretend Play">
                                    </div>
                                    <div class="trending-card-content">
                                        <div class="trending-card-title">
                                            {{ strip_tags($item->blog_name) }}
                                        </div>
                                        <div class="trending-card-desc">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->blog_description), 43, '...') }}
                                        </div>
                                        <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"
                                            class="trending-card-link">Read More</a>
                                    </div>
                                </div>
                            @empty
                            @endforelse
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
            <div class="section-header d-flex justify-content-between align-items-center">
                <h2>Shop by Intervention Areas</h2>
                <a href="#" class="show-all-link">
                    Show All <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="intervention-slider-container position-relative">
                <div class="intervention-slider">
                @forelse ($intervention as $item)
                    @php
                        // dd($item);
                    @endphp
                    <div class="slide">
                        <div class="intervention-card">
                            <div class="resource-img position-relative mb-2">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="{{ asset('assets/intervention_image') }}/{{ $item->intervention_thumbnail }}"
                                        alt="" style="max-width: 150px;">
                                </div>


                            </div>
                            <h3>{{ strlen($item->intervention_name) > 23 ? substr($item->intervention_name, 0, 22) : $item->intervention_name }}
                            </h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                @empty
                    <div class="slide">
                        <div class="intervention-card">
                            <div class="resource-img position-relative">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                        style="max-width: 150px;">
                                </div>


                            </div>
                            <h3>Concentration & Focus</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="intervention-card">
                            <img src="{{ asset('assets/images/interventions/object-recognition.png') }}"
                                alt="Turtle Toy">
                            <h3>Object Recognition</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="intervention-card">
                            <img src="{{ asset('assets/images/interventions/sorting.png') }}" alt="Color Cards">
                            <h3>Sorting</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="intervention-card">
                            <img src="{{ asset('assets/images/interventions/counting.png') }}" alt="Weighted Vest">
                            <h3>Counting</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="intervention-card">
                            <img src="{{ asset('assets/images/interventions/visual-simulation.png') }}" alt="Soft Gym">
                            <h3>Visual Simulation</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                @endforelse
                </div>
                
                <!-- Navigation Arrows positioned on left and right sides -->
                <button class="intervention-nav-arrow intervention-prev-arrow" aria-label="Previous slide">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="intervention-nav-arrow intervention-next-arrow" aria-label="Next slide">
                    <i class="fa fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Start Trending Categories Section -->
    <div class="trending-categories-section">
        <div class="container-fluid">
            <div class="section-header d-flex justify-content-between align-items-center">
                <h2>Trending Categories</h2>
                <a href="#" class="show-all-link">
                    Show All <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="categories-grid">
                @php
                    $categoryImages = [
                        'category-1.jpg',
                        'category-2.jpg',
                        'category-3.jpg',
                        'category-4.jpg',
                        'category-5.jpg',
                        'category-6.jpg',
                    ];
                    $categoriesToShow = $productCategory->take(6);
                @endphp
                @forelse ($categoriesToShow->chunk(3) as $chunk)
                    <div class="categories-row">
                        @foreach ($chunk as $category)
                            @php
                                $imageIndex = $loop->parent->index * 3 + $loop->index;
                                $image = $categoryImages[$imageIndex] ?? 'category-1.jpg';
                            @endphp
                            <div class="category-card">
                                <div class="card-inner">
                                    <img src="{{ asset('assets/images/categories/' . $image) }}"
                                        alt="Category {{ $imageIndex + 1 }}">
                                    <div class="card-content">
                                        <h3>
                                            {{ html_entity_decode(strip_tags($category->category_name)) }}
                                        </h3>
                                        <p>
                                            {{ \Illuminate\Support\Str::words(html_entity_decode(strip_tags($category->category_description)), 14, '...') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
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
                    <div class="categories-row">
                        <div class="category-card">
                            <div class="card-inner">
                                <img src="{{ asset('assets/images/categories/category-4.jpg') }}" alt="Category 4">
                                <div class="card-content">
                                    <h3>Simply dummy</h3>
                                    <p>the printing and typesetting industry. the industry's standard dummy text ever since
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="category-card">
                            <div class="card-inner">
                                <img src="{{ asset('assets/images/categories/category-5.jpg') }}" alt="Category 5">
                                <div class="card-content">
                                    <h3>Simply dummy</h3>
                                    <p>the printing and typesetting industry. the industry's standard dummy text ever since
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="category-card">
                            <div class="card-inner">
                                <img src="{{ asset('assets/images/categories/category-6.jpg') }}" alt="Category 6">
                                <div class="card-content">
                                    <h3>Simply dummy</h3>
                                    <p>the printing and typesetting industry. the industry's standard dummy text ever since
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse

                {{-- <div class="categories-row">
                    <div class="category-card">
                        <div class="card-inner">
                            <img src="{{ asset('assets/images/categories/category-1.jpg') }}" alt="Category 1">
                            <div class="card-content">
                                <h3>Lorem Ipsum is simply dummy</h3>
                                <p>the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy
                                    text ever since</p>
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
                </div> --}}
            </div>
        </div>
    </div>


    <!-- Start Latest Products Section -->
    <div class="latest-products-section">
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
            <div class="latest-products-slider">
                <div class="slide">
                    <div class="product-card bg-white rounded-3 shadow-sm">
                        <div class="product-img position-relative">
                            <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Body Socks" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="product-info p-3">
                            <h5 class="mb-2">Roles Of manojsir Socks In Supporting Autistic Individuals</h5>
                            <p class="text-muted small mb-2">Supporting autistic individuals with comfort</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="text-primary fw-bold">₹999</span>
                                    <small class="text-muted text-decoration-line-through ms-2">₹1299</small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide">
                    <div class="product-card bg-white rounded-3 shadow-sm">
                        <div class="product-img position-relative">
                            <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Turtle Toy" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="product-info p-3">
                            <h5 class="mb-2">Tortoise Fur Cloth Soft Toy Turtle 30cm</h5>
                            <p class="text-muted small mb-2">Soft and comforting sensory toy</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="text-primary fw-bold">₹1499</span>
                                    <small class="text-muted text-decoration-line-through ms-2">₹1999</small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide">
                    <div class="product-card bg-white rounded-3 shadow-sm">
                        <div class="product-img position-relative">
                            <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Color Cards" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="product-info p-3">
                            <h5 class="mb-2">Lorem Ipsum is simply dummy text</h5>
                            <p class="text-muted small mb-2">High quality sensory materials</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="text-primary fw-bold">₹799</span>
                                    <small class="text-muted text-decoration-line-through ms-2">₹999</small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide">
                    <div class="product-card bg-white rounded-3 shadow-sm">
                        <div class="product-img position-relative">
                            <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Weighted Vest" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="product-info p-3">
                            <h5 class="mb-2">Weighted Caps With Side Blinds</h5>
                            <p class="text-muted small mb-2">Autism visual stimuli support</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="text-primary fw-bold">₹699</span>
                                    <small class="text-muted text-decoration-line-through ms-2">₹899</small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide">
                    <div class="product-card bg-white rounded-3 shadow-sm">
                        <div class="product-img position-relative">
                            <img src="{{ asset('assets/images/interventions/body-socks.jpg') }}" alt="Soft Gym" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="product-info p-3">
                            <h5 class="mb-2">Soft Gym Product Visual Simulation</h5>
                            <p class="text-muted small mb-2">Interactive sensory experience</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="text-primary fw-bold">₹1199</span>
                                    <small class="text-muted text-decoration-line-through ms-2">₹1499</small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                            </div>
                        </div>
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
                        <h1>Embracing Differences. Empowering Lives.</h1>
                        <p>We believe autism is not a limitation—it’s a different way of experiencing the world. Every child
                            deserves the right tools, understanding, and support to thrive in their own unique way.
                            Here, we come together to build a platform that supports families, brings professionals within
                            reach, and encourages a world where neurodiversity is understood with empathy, dignity, and
                            everyday action.</p>

                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


  

    <!-- Start We Believe Section -->
    <div class="embracing-differences-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="image-container">
                        <div class="image-wrapper">
                            <img src="{{ asset('assets/images/about/child1.png') }}" alt="Children Group">
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="content-wrapper">
                        <h1>We believe in the power of our community</h1>
                        <p>Our strength lies in the people who believe in our mission—parents, therapists, educators,
                            businesses, and advocates. Together, we share knowledge, solve problems, and create lasting
                            impact.
                            Whether you're here to learn, to help, or to grow, you're part of something bigger. Here,
                            community isn’t a feature—it’s the foundation of why we exist.</p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>

            </div>
        </div>
    </div>



    <!-- Start Customer Testimonials Section -->
    <!--  <div class="customer-testimonials-section">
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
                                                                    </div> ---->

    <!-- Start Product Categories Section -->
    <div class="product-categories-section" style="padding: 40px 0; background: #fff;">
        <div class="container-fluid">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2>Product Categories</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div
                        style="display: flex; align-items: center; background: #fcfbee; border: 2px solid #f4efbc; border-radius: 18px; padding: 20px 25px; min-height: 180px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                        <div style="flex: 1;">
                            <div style="font-size: 16px; color: #444; margin-bottom: 10px;">Smart Offer</div>
                            <div style="font-size: 20px; font-weight: 700; color: #222; margin-bottom: 18px;">Save 20%
                                on<br>Body Socks</div>
                            <a href="#"
                                style="color: #23aaff; font-size: 16px; font-weight: 500; text-decoration: none; border-bottom: 2px solid #23aaff; padding-bottom: 1px;">Read
                                More</a>
                        </div>
                        <div
                            style="width: 120px; height: 120px; margin-left: 18px; display: flex; align-items: center; justify-content: center;">
                            <img src="https://img.freepik.com/free-photo/boy-orange-body-sock_23-2149300402.jpg?w=400"
                                alt="Body Socks"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div
                        style="display: flex; align-items: center; background: #eef9fd; border: 2px solid #c2e9f7; border-radius: 18px; padding: 20px 25px; min-height: 180px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                        <div style="flex: 1;">
                            <div style="font-size: 16px; color: #444; margin-bottom: 10px;">Sale off</div>
                            <div style="font-size: 20px; font-weight: 700; color: #222; margin-bottom: 18px;">Great
                                Summer<br>Collection</div>
                            <a href="#"
                                style="color: #23aaff; font-size: 16px; font-weight: 500; text-decoration: none; border-bottom: 2px solid #23aaff; padding-bottom: 1px;">Read
                                More</a>
                        </div>
                        <div
                            style="width: 120px; height: 120px; margin-left: 18px; display: flex; align-items: center; justify-content: center;">
                            <img src="https://img.freepik.com/free-photo/child-having-fun-painting_23-2149300401.jpg?w=400"
                                alt="Summer Collection"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div
                        style="display: flex; align-items: center; background: #fbf6f2; border: 2px solid #f1dccd; border-radius: 18px; padding: 20px 25px; min-height: 180px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                        <div style="flex: 1;">
                            <div style="font-size: 16px; color: #444; margin-bottom: 10px;">New Arrivals</div>
                            <div style="font-size: 20px; font-weight: 700; color: #222; margin-bottom: 18px;">Shop
                                Today's<br>Deals & Offers</div>
                            <a href="#"
                                style="color: #23aaff; font-size: 16px; font-weight: 500; text-decoration: none; border-bottom: 2px solid #23aaff; padding-bottom: 1px;">Read
                                More</a>
                        </div>
                        <div
                            style="width: 120px; height: 120px; margin-left: 18px; display: flex; align-items: center; justify-content: center;">
                            <img src="https://img.freepik.com/free-photo/happy-girl-holding-toy_23-2149300403.jpg?w=400"
                                alt="Deals & Offers"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Product Categories Section -->

    <!-- Start Our Values Accordion Section -->
    <div class="our-values-section">
        <h2 style="text-align: center;">Our Driving Principles </h2>
        <div
            style="width: 40px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
        </div>
        <div class="our-values-desc">The foundation of everything we do—shaping how we support neurodiverse families,
            connect communities, and build a future rooted <br> in empathy, inclusion, and informed choices. </div>
        <div class="our-values-flex">
            <div class="our-values-accordion" id="ourValuesAccordion">
                <div class="our-values-accordion-item active" data-index="0">
                    <img src="{{ asset('assets/images/categories/category-1.jpg') }}" alt="1">
                    <div class="our-values-accordion-label">Strengths Over Deficits</div>
                </div>
                <div class="our-values-accordion-item" data-index="1">
                    <img src="{{ asset('assets/images/categories/category-2.jpg') }}" alt="2">
                    <div class="our-values-accordion-label">Empowerment, Not Sympathy</div>
                </div>
                <div class="our-values-accordion-item" data-index="2">
                    <img src="{{ asset('assets/images/categories/category-3.jpg') }}" alt="3">
                    <div class="our-values-accordion-label">Information, Not Intervention</div>
                </div>
                <div class="our-values-accordion-item" data-index="3">
                    <img src="{{ asset('assets/images/categories/category-4.jpg') }}" alt="4">
                    <div class="our-values-accordion-label">Neutral & Unbiased</div>
                </div>
                <div class="our-values-accordion-item" data-index="4">
                    <img src="{{ asset('assets/images/categories/category-5.jpg') }}" alt="5">
                    <div class="our-values-accordion-label">Impact Over Revenue</div>
                </div>
            </div>
            <div class="our-values-content">
                <div class="our-values-content-inner" id="ourValuesContent">
                    <div class="our-values-content-icon">🧠</div>
                    <div class="our-values-content-title">Strengths Over Deficits</div>
                    <div class="our-values-content-desc">We believe every neurodiverse individual carries within them a
                        world of untapped potential. Rather
                        than focusing on challenges or labels, we spotlight what makes each person unique—their talents,
                        interests, and perspectives that enrich our world. Our community is built around recognizing these
                        strengths and using them as the foundation for growth and empowerment.</div>
                    <a href="{{ route('our_driving_principle') }}" class="explore-more-btn">Explore More</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        const ourValuesData = [{
                icon: '🧠',
                title: 'Strengths Over Deficits',
                descParagraph: 'We believe every neurodiverse individual carries within them a world of untapped potential. Rather than focusing on challenges or labels, we spotlight what makes each person unique—their talents, interests, and perspectives that enrich our world. Our community is built around recognizing these strengths and using them as the foundation for growth and empowerment.',
                desc: [
                    'We highlight abilities, not disabilities.',
                    'We celebrate what makes every child unique.',
                    'We shift focus from fixing to flourishing.'
                ]
            },
            {
                icon: '💡',
                title: 'Empowerment, Not Sympathy',
                descParagraph: 'We’re not here to offer sympathy—we’re here to offer strength. Autism parenting is a journey filled with decisions, doubts, and discoveries. Through evidence-based content, practical tools, and a supportive network, we equip families to walk this path with confidence, courage, and clarity. Our aim is to uplift, not to console.',
                desc: [
                    'We treat families with dignity, not pity.',
                    'We equip you to take charge of your journey.',
                    'You’ll find support, not judgment, here.'
                ]
            },
            {
                icon: '🎨',
                title: 'Information, Not Intervention',
                descParagraph: 'We’re not doctors or therapists—and we don’t pretend to be. What we do offer is something just as valuable: trusted, accessible, and well-curated information and connects globally. From insightful articles and real-life stories to product recommendations and professional services, we help families make informed decisions that suits their unique needs.',
                desc: [
                    'No bias. No pushing therapies. Just clarity.',
                    'You stay in control of the decisions you make.',
                    'We believe informed parents are empowered parents.'
                ]
            },
            {
                icon: '🌱',
                title: 'Neutral & Unbiased',
                descParagraph: 'We stand as a neutral ground in a space often divided by opinions and approaches. We do not promote one therapy over another or favour one professional over the next. Instead, we ensure every voice is heard and every option explored—through verified content, user reviews, and a transparent rating system that puts parents in control.',
                desc: [
                    'No single therapy, ideology, or provider dominates here.',
                    'We curate a wide range of trusted professionals.',
                    'Our loyalty lies only with the child and their needs.'
                ]
            },
            {
                icon: '🔎',
                title: 'Impact Over Revenue',
                descParagraph: "Our true measure of success is the difference we make in people's lives. Every decision is guided by community impact, not profit margins. Every product we make available, every piece of content we share, and every partnership we pursue is measured by the difference it makes in the lives of real people.",
                desc: [
                    'We grow with the community, not at its cost.',
                    'Every feature we build serves a real need.',
                    'Your trust matters more than our margins.'
                ]
            }
        ];

        let ourValuesCurrent = 0;
        let ourValuesInterval;

        function setOurValuesActive(idx) {
            const items = document.querySelectorAll('.our-values-accordion-item');
            items.forEach((item, i) => {
                item.classList.toggle('active', i === idx);
            });

            const data = ourValuesData[idx];
            const paragraph = `<p class="our-values-desc-paragraph">${data.descParagraph}</p>`;
            const listItems = data.desc.map(point => `<li>${point}</li>`).join('');

            document.getElementById('ourValuesContent').innerHTML = `
        <div class="our-values-content-icon">${data.icon}</div>
        <div class="our-values-content-title">${data.title}</div>
        ${paragraph}
        <ul class="our-values-content-desc">${listItems}</ul>
        <a href="{{ route('our_driving_principle') }}" class="explore-more-btn mt-4">Explore More</a>
    `;
            ourValuesCurrent = idx;
        }

        function ourValuesNext() {
            let idx = (ourValuesCurrent + 1) % ourValuesData.length;
            setOurValuesActive(idx);
        }

        function startOurValuesAutoplay() {
            ourValuesInterval = setInterval(ourValuesNext, 5000);
        }

        function stopOurValuesAutoplay() {
            clearInterval(ourValuesInterval);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.our-values-accordion-item');
            items.forEach((item, idx) => {
                item.addEventListener('mouseenter', function() {
                    stopOurValuesAutoplay();
                    setOurValuesActive(idx);
                });
                item.addEventListener('mouseleave', function() {
                    startOurValuesAutoplay();
                });
            });
            setOurValuesActive(0);
            startOurValuesAutoplay();
        });
    </script>


    <!-- Start Trusted Brands Section -->
    <style>
        /* Mobile layout for trusted brands - 3 on first row, 2 on second row */
        @media (max-width: 768px) {
            .trusted-brands-row {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 15px !important;
                justify-items: center !important;
            }
            
            .trusted-brand-card:nth-child(4) {
                grid-column: 2 !important;
            }
            
            .trusted-brand-card:nth-child(5) {
                grid-column: 3 !important;
            }
            
            .trusted-brand-card {
                width: 100% !important;
                max-width: 120px !important;
                margin: 0 !important;
            }
            
            .trusted-brand-card img {
                width: 100% !important;
                max-width: 100px !important;
            }
        }
        
        @media (max-width: 480px) {
            .trusted-brands-row {
                gap: 10px !important;
            }
            
            .trusted-brand-card {
                max-width: 100px !important;
            }
        }
    </style>
    <div class="trusted-brands-section" style="background: #fff; padding: 50px 0 30px 0;">
        <div class="container-fluid">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2>Trusted by global brands across industries</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="trusted-brands-row" style="display: flex; justify-content: center; gap: 28px; flex-wrap: wrap;">
                <div class="trusted-brand-card"
                    style="background: #fff; border: 1px solid #e6ecf2; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 10px 10px; display: flex; align-items: center; margin: 10px;">
                    <img src="{{ asset('assets/brand/brand1.jpg') }}" alt="ASDA" style="width:120px">
                </div>
                <div class="trusted-brand-card"
                    style="background: #fff; border: 1px solid #e6ecf2; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 10px 10px; display: flex; align-items: center; margin: 10px;">
                    <img src="{{ asset('assets/brand/brand2.jpg') }}" alt="BBC" style="width:120px">
                </div>
                <div class="trusted-brand-card"
                    style="background: #fff; border: 1px solid #e6ecf2; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 10px 10px; display: flex; align-items: center; margin: 10px;">
                    <img src="{{ asset('assets/brand/brand3.jpg') }}" alt="Columbia" style="width:120px">

                </div>
                <div class="trusted-brand-card"
                    style="background: #fff; border: 1px solid #e6ecf2; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 10px 10px; display: flex; align-items: center;  margin: 10px;">
                    <img src="{{ asset('assets/brand/brand4.jpg') }}" alt="Svenska Röda Korset" style="width:120px">

                </div>
                <div class="trusted-brand-card"
                    style="background: #fff; border: 1px solid #e6ecf2; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 10px 10px; display: flex; align-items: center; margin: 10px;">
                    <img src="{{ asset('assets/brand/brand5.jpg') }}" alt="DocuWare" style="width:120px">

                </div>

            </div>
        </div>
    </div>
    <!-- End Trusted Brands Section -->

    <!-- Start Why Join Us Section -->
    <div class="why-join-section" style="background: #fff; padding: 60px 0 40px 0;">
        <div class="container-fluid">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2>Why Join Us</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="why-join-tabs" style="display: flex; justify-content: center; gap: 18px; margin-bottom: 40px;">
                <button class="why-join-tab-btn active" data-tab="parents" style="">Parents</button>
                <button class="why-join-tab-btn" data-tab="professionals" style="">Professionals</button>
                <button class="why-join-tab-btn" data-tab="businesses" style="">Businesses</button>
            </div>
            <div class="row align-items-start why-join-content-row"
                style="display: flex; align-items: start; justify-content: center;">
                <div class="col-lg-6" style="text-align: left;">
                    <img id="whyJoinImage"
                        src="https://img.freepik.com/free-vector/doctor-consulting-child_23-2149300404.jpg?w=600"
                        style="max-width: 90%; height: 315px;">
                </div>
                <div class="col-lg-6" style="padding-left: 15px;">
                    <div id="whyJoinTabContent">
                        <h2>Autism Knowledge and Resources</h2>
                        <p>Our mission is to empower you with simple and easy-to-practice knowledge, resources, and tools
                            needed to navigate the unique journey of raising and supporting children on the autism spectrum.
                            We believe that with the right tools and support, every child can reach their full potential. We
                            offer a wide range of services designed to address the diverse needs of the autism community.
                            Through informative articles and expert advice, we are here to support you every step of the
                            journey. Our platform also provides a space for sharing experiences, finding encouragement, and
                            building a network of like-minded individuals</p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const tabBtns = document.querySelectorAll('.why-join-tab-btn');
                const tabContent = document.getElementById('whyJoinTabContent');
                const tabImage = document.getElementById('whyJoinImage');
                const tabData = {
                    parents: {
                        title: 'You’re Not Alone in This Journey',
                        desc: 'We understand how overwhelming the special needs journey can be—the questions, the confusion, the constant search for the right support. That’s why we’re building a trusted space where you’ll find simple answers, expert advice, practical tools, and emotional encouragement. From early intervention tips to therapy resources and real parent stories, we’re here to walk this path with you—step by step, with care that’s personal, not just clinical.',
                        img: 'https://img.freepik.com/free-vector/doctor-consulting-child_23-2149300404.jpg?w=600'
                    },
                    professionals: {
                        title: 'Grow Your Impact',
                        desc: "Whether you're a therapist, special educator, or healthcare provider, We help you reach the families who need you most. List your services, share your knowledge, and build your reputation in a meaningful community. We’re here to amplify your voice, support your professional growth, and connect you with opportunities that make a real difference.",
                        img: 'https://img.freepik.com/free-vector/doctor-consulting-child_23-2149300404.jpg?w=600'
                    },
                    businesses: {
                        title: 'Build with Purpose. Grow with Trust.',
                        desc: "If your products or services support the autism community, we want to help you grow—ethically and impactfully. We offer you access to a focused, high-intent audience that values quality, trust, and care. Collaborate with us to expand your reach, showcase your offerings, and be part of a mission that’s changing lives, not just chasing sales.",
                        img: 'https://img.freepik.com/free-vector/doctor-consulting-child_23-2149300404.jpg?w=600'
                    }
                };
                tabBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        tabBtns.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        const tab = this.getAttribute('data-tab');
                        tabContent.innerHTML = `
                        <h2>${tabData[tab].title}</h2>
                        <p>${tabData[tab].desc}</p>
                        <a href="#" class="explore-more-btn">Explore More</a>
                    `;
                        tabImage.src = tabData[tab].img;
                    });
                });
            });
        </script>
    </div>
    <!-- End Why Join Us Section -->

    <!-- Start Features Section -->
    {{-- <div class="features-section" style="background: #f8f9fa; padding: 20px 0;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/delivery-truck.png') }}" alt="Free Delivery"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">24/7 Customer Care</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E;  ">With Empathy & Expertise</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/authenticity.png') }}" alt="Authenticity"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">100% Authentic Products</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E;  ">Genuine & Expert-Recommended </p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/money-back.png') }}" alt="Money Back"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Hassle Free Returns</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E; ">Not Satisfied? We are with you.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/cash-on-delivery.png') }}" alt="Cash On Delivery"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Cash on Delivery</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E; ">Pay at Your Doorstep</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/express-shipping.png') }}" alt="Express Shipping"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Express Shipping</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E; ">Fast & Reliable Delivery</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/gift-box.png') }}" alt="Gift Bonus"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Gift Bonus On</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E;  ">Saturday & Sunday</p>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="features-section" style="background: #f8f9fa; padding: 20px 0;">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/delivery-truck.png') }}" alt="Free Delivery"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">24/7 Customer Care</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E;  ">With Empathy & Expertise</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/authenticity.png') }}" alt="Authenticity"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">100% Authentic Products</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E;  ">Genuine & Expert-Recommended </p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/money-back.png') }}" alt="Money Back"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Hassle Free Returns</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E; ">Not Satisfied? We are with you.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/cash-on-delivery.png') }}" alt="Cash On Delivery"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Cash on Delivery</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E; ">Pay at Your Doorstep</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <div class="feature-box" style="text-align: center; padding: 20px;">
                        <div class="feature-icon" style="margin-bottom: 15px;">
                            <img src="{{ asset('assets/icons/express-shipping.png') }}" alt="Express Shipping"
                                style="width: 80px; height: 80px;">
                        </div>
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 5px;">Express Shipping</h4>
                        <p style="font-size: 14px; font-weight: 600; color:#354A5E; ">Fast & Reliable Delivery</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Features Section -->

    <!-- Start Our Partners Section -->
    <div class="our-partners-section" style="background: #fff; padding: 30px 0;">
        <div class="container-fluid">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2>Our Partners</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc;  margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>

            <div class="row justify-content-center" style="width: 80%; margin: 0 auto;">
                <!-- First Row -->
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/qapita.png') }}" alt="Qapita"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/cashfree.png') }}" alt="Cashfree Payments"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/callerdesk.png') }}" alt="Caller Desk"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/aws.png') }}" alt="AWS"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/sprinto.png') }}" alt="Sprinto"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/startup.png') }}" alt="Startup"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>

                <!-- Second Row -->
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/parallel-cap.png') }}" alt="Parallel Cap"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/freshworks.png') }}" alt="Freshworks"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/microsoft.png') }}" alt="Microsoft"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/paytm.png') }}" alt="Paytm"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 mb-4">
                    <div style="display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('assets/partners/zyvka.png') }}" alt="Zyvka"
                            style="max-width: 100%; object-fit: contain;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Our Partners Section -->

    <!-- Start Autism Research Insights Section -->
    <div class="autism-research-section" style="padding: 30px 0;">
        <div class="container-fluid">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2>Autism Research Insights</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>


            <div class="row">
                @forelse ($resourceArticle as $index=>$item)
                    @if ($index % 2 == 0)
                        <div class="col-lg-3 col-md-6 mb-4 ">


                            <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"
                                style="width:100%;">
                                <div class="d-flex flex-column justify-content-between"
                                    style="background: #e8f4ff; border-radius: 15px; overflow: hidden; height: 100%; transition: transform 0.3s;">
                                    <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                        alt="Active Listening" style="width: 100%; height: 150px; object-fit: cover;">
                                    <div style="padding: 20px;overflow: hidden;">
                                        <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">
                                            {{ strip_tags($item->blog_name) }}
                                        </h3>
                                        <p style="font-size: 14px; color: #666; margin-bottom: 0;">
                                            {{ strlen(strip_tags($item->blog_description)) > 66 ? substr(strip_tags($item->blog_description), 0, 65) . '...' : strip_tags($item->blog_description) }}
                                        </p>
                                        <a href="#" class="trending-card-link">Read More</a>
                                    </div>
                                </div>
                            </a>

                        </div>
                    @else
                        <div class="col-lg-3 col-md-6 mb-4">
                            <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                <div class="d-flex flex-column justify-content-between"
                                    style="background: #fff5e9; border-radius: 15px; overflow: hidden; height: 100%; transition: transform 0.3s;">
                                    <div style="padding: 20px; overflow: hidden;">
                                        <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">
                                            {{ strip_tags($item->blog_name) }}
                                        </h3>
                                        <p style="font-size: 14px; color: #666; margin-bottom: 0;">
                                            {{ strlen(strip_tags($item->blog_description)) > 66 ? substr(strip_tags($item->blog_description), 0, 65) . '...' : strip_tags($item->blog_description) }}
                                        </p>
                                        <a href="#" class="trending-card-link">Read More</a>
                                    </div>
                                    <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                        alt="Inclusive Friendships"
                                        style="width: 100%; height: 150px; object-fit: cover;">
                                </div>
                            </a>
                        </div>
                    @endif
                @empty

                    <div class="col-lg-3 col-md-6 mb-4">
                        <div
                            style="background: #e8f4ff; border-radius: 15px; overflow: hidden; height: 100%; transition: transform 0.3s;">
                            <img src="{{ asset('assets/images/research/active-listening.jpg') }}" alt="Active Listening"
                                style="width: 100%; height: 150px; object-fit: cover;">
                            <div style="padding: 20px;height: 150px;overflow: hidden;">
                                <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">Master
                                    Active
                                    Listening: Inclusive Conversations...</h3>
                                <p style="font-size: 14px; color: #666; margin-bottom: 0;">Active listening is more than
                                    just a
                                    communication skill—it's a powerful tool...</p>
                                <a href="#" class="trending-card-link">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div
                            style="background: #fff5e9; border-radius: 15px; overflow: hidden; height: 100%; transition: transform 0.3s;">
                            <div style="padding: 20px;height: 150px;overflow: hidden;">
                                <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">Inclusive
                                    Friendships: Neurotypical & Autistic Peers</h3>
                                <p style="font-size: 14px; color: #666; margin-bottom: 0;">Fostering Connection: Inclusive
                                    Friendship Strategies for Neurotypical and Autistic...</p>
                                <a href="#" class="trending-card-link">Read More</a>
                            </div>
                            <img src="{{ asset('assets/images/research/inclusive-play.jpg') }}"
                                alt="Inclusive Friendships" style="width: 100%; height: 150px; object-fit: cover;">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div
                            style="background: #fff0f0; border-radius: 15px; overflow: hidden; height: 100%; transition: transform 0.3s;">
                            <img src="{{ asset('assets/images/research/siblings.jpg') }}" alt="Empowering Siblings"
                                style="width: 100%; height: 150px; object-fit: cover;">
                            <div style="padding: 20px;height: 150px;overflow: hidden;">
                                <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">Empowering
                                    Siblings Through Empathy And Awareness</h3>
                                <p style="font-size: 14px; color: #666; margin-bottom: 0;">Strengthening Bonds: Teaching
                                    Siblings to Understand AutismUnderstanding...</p>
                                <a href="#" class="trending-card-link">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div
                            style="background: #f0fff4; border-radius: 15px; overflow: hidden; height: 100%; transition: transform 0.3s;">
                            <div style="padding: 20px;height: 150px;overflow: hidden;">
                                <h3 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">Fun And
                                    Effective Play Ideas For Building Social Skills</h3>
                                <p style="font-size: 14px; color: #666; margin-bottom: 0;">Creative Play Ideas That
                                    Encourage
                                    Social Interaction in Children with autismPlay</p>
                                <a href="#" class="trending-card-link">Read More</a>
                            </div>
                            <img src="{{ asset('assets/images/research/play-ideas.jpg') }}" alt="Play Ideas"
                                style="width: 100%; height: 150px; object-fit: cover;">
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- End Autism Research Insights Section -->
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
        $(document).ready(function() {
            var $slider = $('.intervention-slider').not('.latest-products-slider');

            $slider.slick({
                slidesToShow: 5,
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
                slidesToShow: 4,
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

    <style>
        /* Show All Link Styles */
        .show-all-link {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid #0066cc;
        }

        .show-all-link:hover {
            background: #0066cc;
            color: white;
            text-decoration: none;
        }

        /* Mobile responsiveness for show all link */
        @media (max-width: 768px) {
            .show-all-link {
                font-size: 14px;
                padding: 6px 12px;
            }
        }
    </style>
@endsection
