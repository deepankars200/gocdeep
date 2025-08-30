@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .story-overlay {
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .story-card:hover .story-overlay {
            opacity: 1;
        }

        .stat-card,
        .category-card {
            transition: transform 0.3s ease;
        }

        .stat-card:hover,
        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-icon {
            height: 80px;
            width: 80px;
            border-radius: 50%;
            background: rgba(var(--bs-primary-rgb), 0.1);
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .min-vh-50 {
            min-height: 50vh;
        }

        /* Inspiring Stories Section Styles */
        .story-image-card {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .image-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .story-image-card:hover .image-wrapper img {
            transform: scale(1.1);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            padding: 20px;
            text-align: center;
        }

        .story-image-card:hover .overlay {
            opacity: 1;
        }

        .story-title {
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .story-image-card:hover .story-title {
            transform: translateY(0);
        }

        .overlay .btn {
            transform: translateY(20px);
            transition: transform 0.3s ease;
            opacity: 0;
        }

        .story-image-card:hover .overlay .btn {
            transform: translateY(0);
            opacity: 1;
        }

        .overlay .btn:hover {
            background-color: var(--bs-primary);
            color: white;
        }

        /* Updated Carousel Styles */
        .carousel-indicators {
            margin-bottom: 0;
            gap: 8px;
        }

        .carousel-indicators button {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #E0E0E0;
            /* Light grey for inactive */
            border: none;
            margin: 0;
            padding: 0;
            opacity: 1;
            transition: all 0.3s ease;
        }

        .carousel-indicators button.active {
            background-color: #0D6EFD;
            /* Bootstrap primary blue */
            transform: scale(1.2);
        }

        /* Remove old carousel control styles */
        .carousel-control-prev,
        .carousel-control-next {
            display: none;
        }

        .carousel-item {
            padding: 1rem 0;
        }

        .featured-stories,
        .inspiring-stories {
            background: #232323;
        }

        .carousel-nav-btns {
            display: flex;
            gap: 10px;
        }

        .carousel-arrow-btn {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
            border-radius: 8px;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: background 0.2s, color 0.2s;
            outline: none;
        }

        .carousel-arrow-btn:hover {
            background: #fff;
            color: #232323;
        }

        .custom-carousel {
            overflow: hidden;
            width: 100%;
        }

        .carousel-track {
            transition: transform 0.5s cubic-bezier(.4, 0, .2, 1);
        }

        .carousel-card {
            min-width: 270px;
            max-width: 270px;
            margin-right: 24px;
            background: #181818;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.12);
            position: relative;
        }

        .carousel-img-wrap {
            position: relative;
            width: 100%;
            height: 340px;
            overflow: hidden;
        }

        .carousel-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: grayscale(0.2);
        }

        .carousel-card-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(0deg, rgba(1, 111, 169, 0.85) 70%, rgba(1, 111, 169, 0.1) 100%);
            padding: 24px 18px 18px 18px;
            color: #fff;
            width: 100%;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
            display: flex;
            align-items: flex-end;
            min-height: 90px;
        }

        .carousel-card-title {
            font-weight: 700;
            font-size: 1.1rem;
            line-height: 1.3;
            color: #fff;
            margin: 0;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }

        @media (max-width: 1200px) {

            .carousel-card,
            .carousel-img-wrap {
                min-width: 220px;
                max-width: 220px;
                height: 260px;
            }
        }

        @media (max-width: 900px) {

            .carousel-card,
            .carousel-img-wrap {
                min-width: 180px;
                max-width: 180px;
                height: 200px;
            }
        }

        @media (max-width: 600px) {

            .carousel-card,
            .carousel-img-wrap {
                min-width: 90vw;
                max-width: 90vw;
                height: 180px;
            }

            .carousel-track {
                gap: 0;
            }
        }

        .banner-content {
            /* position: absolute;
                        left: 40px;
                        bottom: 40px;
                        right: auto; */
            position: relative;
            color: #fff;
            text-align: left;
            max-width: 600px;
            z-index: 2;
        }

        .banner-content h1 {
            font-size: 35px;
            font-weight: 600;
            margin-bottom: 20px;
            line-height: 1.2;
            color: #fff;
            text-align: left;
        }

        .banner-content p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 0;
            opacity: 0.9;
            text-align: left;
        }

        @media (max-width: 767px) {
            .banner-content {
                left: 16px;
                bottom: 16px;
                max-width: 95vw;
            }

            .banner-content h1 {
                font-size: 22px;
            }

            .banner-content p {
                font-size: 14px;
            }
        }

        .banner-slide::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            top: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.55) 60%, rgba(0, 0, 0, 0.08) 100%);
            z-index: 1;
            pointer-events: none;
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
    </style>
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100%; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active"
                        style="background-image: url('{{ asset('assets/images/storyban1.jpg') }}'); background-size: cover; background-position: center;">
                        <div class="container">

                            <div class="banner-content">
                                <h1>Share Your Journey</h1>
                                <p>Every story matters. Share your experiences, inspire others, and be part of a community
                                    that understands and supports each other.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Join
                                    The Community</a>
                            </div>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('{{ asset('assets/images/storyban2.jpg') }}'); background-size: cover; background-position: center;">
                        <div class="container">

                            <div class="banner-content">
                                <h1>Inspire the Community</h1>
                                <p>Your voice can help others find hope and connection. Let your story be the light for
                                    someone else.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Join
                                    THe Community</a>
                            </div>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('{{ asset('assets/images/storyban3.jpg') }}'); background-size: cover; background-position: center;">

                        <div class="container">

                            <div class="banner-content">
                                <h1>Connect & Support</h1>
                                <p>Join a growing network of storytellers and readers, and discover the power of shared
                                    experience.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Join
                                    THe Community</a>
                            </div>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('{{ asset('assets/images/storyban4.jpg') }}'); background-size: cover; background-position: center;">
                        <div class="container">

                            <div class="banner-content">
                                <h1>Discover New Perspectives</h1>
                                <p>Explore diverse journeys and find inspiration in the stories of others within our
                                    community.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Join
                                    THe Community</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="banner-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                    <span class="dot" data-slide="3"></span>
                </div>
            </div>
        </div>
    </section>
    <section class="to-purple-600\/10 from-purple-600\/10 mb-5">
        <div class="our-values-content container py-5 ">
            <div class="section-title  ">
                <h1 class="">
                    Unique Challenges We Support
                </h1>
            </div>
            <div class="row ">
                <div class="col-md-6 col-lg-4 " >
                    <div class="resource-card bg-white  shadow2 d-flex gap-2  " style="padding: 0; margin-bottom:28px; border:2px solid #e9c8b1; border-radius:22px;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; padding:0 20px; width: 100%; background-color:#fcfbee; border-radius:22px 0 0 22px">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 88px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration &amp; Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit.  </p>
                            <div class="d-flex d-none justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 " >
                    <div class="resource-card bg-white  shadow2 d-flex gap-2  " style="padding: 0; margin-bottom:28px; border:2px solid #9edcf2; border-radius:22px">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd; border-radius:22px 0 0 22px">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 88px; ">
                            </div>
                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration &amp; Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit.  </p>
                            <div class="d-flex d-none justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 " >
                    <div class="resource-card bg-white  shadow2 d-flex gap-2  " style="padding: 0; margin-bottom:28px; border:2px solid #e9c8b1;border-radius:22px;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; padding:0 20px; width: 100%; background-color:#fcfbee; border-radius:22px 0 0 22px">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 88px;">
                            </div>
                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration &amp; Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit.  </p>
                            <div class="d-flex d-none justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 " >
                    <div class="resource-card bg-white  shadow2 d-flex gap-2  " style="padding: 0; margin-bottom:28px; border:2px solid #9edcf2; border-radius:22px">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;border-radius:22px 0 0 22px">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 88px;">
                            </div>
                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration &amp; Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit.  </p>
                            <div class="d-flex d-none justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 " >
                    <div class="resource-card bg-white  shadow2 d-flex gap-2  " style="padding: 0; margin-bottom:28px; border:2px solid #e9c8b1;border-radius:22px;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; padding:0 20px; width: 100%; background-color:#fcfbee; border-radius:22px 0 0 22px">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 88px;">
                            </div>
                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration &amp; Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit.  </p>
                            <div class="d-flex d-none justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 " >
                    <div class="resource-card bg-white  shadow2 d-flex gap-2  " style="padding: 0; margin-bottom:28px; border:2px solid #9edcf2; border-radius:22px;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;border-radius:22px 0 0 22px">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 88px;">
                            </div>
                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration &amp; Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit.  </p>
                            <div class="d-flex d-none justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <div class="embracing-differences-section bg-gradient-to-br py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="image-container">
                        <div class="image-wrapper">
                            <img class="for-parents-img rounded " src="{{ asset('img/aboutimg2.webp') }}"
                                alt="Children Group">
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="content-wrapper">
                        <h1>Born From One Family's Journey</h1>
                        <p>We believe autism is not a limitation—it’s a different way of experiencing the world. Every child
                            deserves the right tools, understanding, and support to thrive in their own unique way.
                            Here, we come together to build a platform that supports families, brings professionals within
                            reach, and encourages a world where neurodiversity is understood with empathy, dignity, and
                            everyday action.</p>
                        <a href="#" class="explore-more-btn">Read Our Story</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Testimonial Area -->
    <section class="testimonial-section">
        <div class="container">
            <div class="section-title text-center testiheight">
                <h2>What Our Community Says</h2>
            </div>
            <div class="testimonial-carousel">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p class="testimonial-text">"GodsOwnChild has been a lifeline for our family. The resources and
                            support we've found here have made our journey with autism much more manageable."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-author-img">
                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="Parent">
                            </div>
                            <div class="testimonial-author-info">
                                <h4>Priya Sharma</h4>
                                <p>Parent of a 7-year-old</p>
                                <div class="testimonial-rating">
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card active">
                    <div class="testimonial-content">
                        <p class="testimonial-text">"The community at GodsOwnChild is incredibly supportive. It's
                            comforting to know we're not alone in this journey and can share experiences with others who
                            understand."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-author-img">
                                <img src="{{ asset('assets/images/users/avatar-3.jpg') }}" alt="Parent">
                            </div>
                            <div class="testimonial-author-info">
                                <h4>Rajesh Kumar</h4>
                                <p>Parent of a 5-year-old</p>
                                <div class="testimonial-rating">
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p class="testimonial-text">"As a therapist, I've seen firsthand how GodsOwnChild has positively
                            impacted families. Their resources and community support are invaluable."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-author-img">
                                <img src="{{ asset('assets/images/users/avatar-2.jpg') }}" alt="Therapist">
                            </div>
                            <div class="testimonial-author-info">
                                <h4>Dr. Ananya Patel</h4>
                                <p>Child Psychologist</p>
                                <div class="testimonial-rating">
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                    <i class="bx bxs-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial-nav">
                <button class="testimonial-prev"><i class="bx bx-chevron-left"></i></button>
                <button class="testimonial-next"><i class="bx bx-chevron-right"></i></button>
            </div>
            <div class="testimonial-dots">
                <span class="testimonial-dot"></span>
                <span class="testimonial-dot active"></span>
                <span class="testimonial-dot"></span>
            </div>
        </div>
    </section>
    <!-- End Testimonial Area -->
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
        $(document).ready(function() {
            $('.mission').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
        $(document).ready(function() {
            $('.testimonial-aboutUs').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
        $(document).ready(function() {
            $('.main-slider-image').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });

        // Testimonial Carousel
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.testimonial-card');
            const dots = document.querySelectorAll('.testimonial-dot');
            const prevBtn = document.querySelector('.testimonial-prev');
            const nextBtn = document.querySelector('.testimonial-next');
            let currentIndex = 1; // Start with middle card (index 1)

            // Initialize carousel
            function initCarousel() {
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

            // Event Listeners
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentIndex = index;
                    updateCarousel();
                });
            });

            // Initialize carousel
            initCarousel();

            // Auto-rotate every 5 seconds
            setInterval(nextSlide, 5000);
        });
    </script>
@endsection
