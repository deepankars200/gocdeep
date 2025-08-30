@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .image-wrapper img {
            width: 90%;
            height: auto;
            border-radius: 20px;
            position: relative;
            z-index: 1;
        }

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

        #whyJoinImage {
            height: 315px;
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
    </style>
    <section class="pt-5 grey-bg pb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12">
                    <h1>
                        Our Driving Principle
                    </h1>

                    <div class="redline-heading"></div>
                    <p class="pt-2">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laudantium quam nulla natus
                        autem blanditiis eos ullam sunt cupiditate facere, asperiores hic dolore at fugit unde molestiae
                        magni nihil voluptate adipisci. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ab ipsam
                        eum impedit optio quidem error libero quod vero. Laborum optio magni soluta?</p>
                </div>
                <div class="col-lg-5">
                    <img class="img-fluid" src="{{ asset('assets-frontend/img/Stronger-Togather.png') }}" alt="">
                </div>
            </div>
        </div>
    </section>

    <div class="embracing-differences-section">
        <div class="container">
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
                        <h1>Strengths Over Deficits</h1>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Suscipit officia fugiat commodi
                            voluptatibus distinctio dolor, necessitatibus et illum repellat quia enim autem qui pariatur
                            mollitia assumenda facilis facere neque rerum minus asperiores quod ad. Quidem, deserunt
                            praesentium. Expedita ipsam ipsum suscipit officia perferendis eveniet fugiat commodi illo?
                            Reiciendis labore consectetur quo exercitationem recusandae fuga, rem nobis ullam debitis sequi.
                            Rem, voluptatibus aut. Possimus libero vitae atque officiis iusto sed blanditiis consequuntur
                            dicta excepturi est consequatur, ipsa quaerat exercitationem alias eos iste aliquam
                            perspiciatis, sapiente amet mollitia corrupti corporis, voluptates nostrum hic? Consequuntur
                            fuga cum deleniti dolore temporibus fugit, incidunt vero!</p>

                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="embracing-differences-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="content-wrapper">
                        <h1>Empowerment, Not Sympathy</h1>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nemo cupiditate perspiciatis maxime
                            illum, rerum modi. Consectetur culpa porro tenetur maiores cupiditate neque illo dolores, fugiat
                            animi odit. Facere commodi unde alias earum nostrum dolorem iusto labore ducimus autem
                            necessitatibus blanditiis quidem reprehenderit nulla, a quisquam, voluptatem quibusdam repellat
                            sequi, sed omnis neque? Repellat autem suscipit qui neque dicta, cum at ad adipisci natus unde
                            enim facilis quibusdam amet. Facere molestiae debitis aspernatur perferendis dolorum non sunt
                            ipsum reiciendis cum eligendi? Doloribus recusandae unde minus deleniti sapiente numquam ullam
                            laudantium, libero eos! Ipsa quisquam minima consequatur vero sapiente eum nam dolorum.</p>

                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image-container" style="padding-right: 0;padding-left: 30px;">
                        <div class="image-wrapper">
                            <img src="{{ asset('assets/images/about/children-group.jpg') }}" alt="Children Group">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="embracing-differences-section">
        <div class="container">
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
                        <h1>Information, Not Intervention</h1>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Suscipit officia fugiat commodi
                            voluptatibus distinctio dolor, necessitatibus et illum repellat quia enim autem qui pariatur
                            mollitia assumenda facilis facere neque rerum minus asperiores quod ad. Quidem, deserunt
                            praesentium. Expedita ipsam ipsum suscipit officia perferendis eveniet fugiat commodi illo?
                            Reiciendis labore consectetur quo exercitationem recusandae fuga, rem nobis ullam debitis sequi.
                            Rem, voluptatibus aut. Possimus libero vitae atque officiis iusto sed blanditiis consequuntur
                            dicta excepturi est consequatur, ipsa quaerat exercitationem alias eos iste aliquam
                            perspiciatis, sapiente amet mollitia corrupti corporis, voluptates nostrum hic? Consequuntur
                            fuga cum deleniti dolore temporibus fugit, incidunt vero!</p>

                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="embracing-differences-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="content-wrapper">
                        <h1>Neutral & Unbiased</h1>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nemo cupiditate perspiciatis maxime
                            illum, rerum modi. Consectetur culpa porro tenetur maiores cupiditate neque illo dolores, fugiat
                            animi odit. Facere commodi unde alias earum nostrum dolorem iusto labore ducimus autem
                            necessitatibus blanditiis quidem reprehenderit nulla, a quisquam, voluptatem quibusdam repellat
                            sequi, sed omnis neque? Repellat autem suscipit qui neque dicta, cum at ad adipisci natus unde
                            enim facilis quibusdam amet. Facere molestiae debitis aspernatur perferendis dolorum non sunt
                            ipsum reiciendis cum eligendi? Doloribus recusandae unde minus deleniti sapiente numquam ullam
                            laudantium, libero eos! Ipsa quisquam minima consequatur vero sapiente eum nam dolorum.</p>

                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image-container" style="padding-right: 0;padding-left: 30px;">
                        <div class="image-wrapper">
                            <img src="{{ asset('assets/images/about/children-group.jpg') }}" alt="Children Group">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
     <div class="embracing-differences-section">
        <div class="container">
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
                        <h1>Impact Over Revenue</h1>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Suscipit officia fugiat commodi
                            voluptatibus distinctio dolor, necessitatibus et illum repellat quia enim autem qui pariatur
                            mollitia assumenda facilis facere neque rerum minus asperiores quod ad. Quidem, deserunt
                            praesentium. Expedita ipsam ipsum suscipit officia perferendis eveniet fugiat commodi illo?
                            Reiciendis labore consectetur quo exercitationem recusandae fuga, rem nobis ullam debitis sequi.
                            Rem, voluptatibus aut. Possimus libero vitae atque officiis iusto sed blanditiis consequuntur
                            dicta excepturi est consequatur, ipsa quaerat exercitationem alias eos iste aliquam
                            perspiciatis, sapiente amet mollitia corrupti corporis, voluptates nostrum hic? Consequuntur
                            fuga cum deleniti dolore temporibus fugit, incidunt vero!</p>

                        <a href="#" class="explore-more-btn">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
@endsection
