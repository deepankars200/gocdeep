@extends('frontend.layout.master_layout2')
@section('main-content')
    {{-- <section class="pb-5 mt-4">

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

                            <h1>Why You Should Tell Your Story ?
                            </h1>
                        </div>
                        <div class="title-shape2 mb-3"></div>
                        <div class="mb-2 blue-tick-point">

                            <h4 class="mb-2">
                                You'll Inspire Others.
                            </h4>
                            <p>Your journey can be the light someone needs to move forward with strength and confidence.
                            </p>
                        </div>
                        <div class="blue-tick-point">
                            <h4 class="mb-2">
                                You'll build awareness.
                            </h4>
                            <p class="mb-2">Real experiences speak louder than data. Help the world understand autism with
                                raw, heartfell stories.
                            </p>
                        </div>
                        <div class="blue-tick-point">
                            <h4 class="mb-2">
                                You'll create change.
                            </h4>
                            <p class="mb-2">Stories open minds. Your voice can calienge stigma, shift perceptions, and
                                spark action.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    {{-- <style>
        .hero-icon {
            margin-bottom: 2rem;
        }



        /* .hero-subtitle {
                            font-weight: 600;
                            margin-bottom: 2rem;
                            opacity: 0.9;
                        } */

        .hero-text {
            line-height: 1.7;
            margin-bottom: 1rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Why Section */
        .why-section {
            background-color: #f8f9fa;
            padding: 80px 0;
        }

        .section-icon {
            margin-bottom: 1rem;
        }



        .card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0;
        }

        .card-text {
            line-height: 1.6;
        }

        /* How It Works Section */
        .how-it-works {
            background-color: #f1f3f4;
            padding: 80px 0;
        }

        .steps-container {
            /* max-width: 800px; */
            margin: 0 auto;
        }

        .step-item {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .step-item:hover {
            transform: translateX(10px);
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            /* box-shadow: rgba(255, 255, 255, 0.1) 0px 1px 1px 0px inset, rgba(50, 50, 93, 0.25) 0px 50px 100px -20px, rgba(0, 0, 0, 0.3) 0px 30px 60px -30px; */
        }

        .step-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .step-description {
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* Privacy Section */
        .privacy-section {
            background: linear-gradient(45deg, #e3f2fd 0%, #f3e5f5 100%);
            padding: 80px 0;
        }

        .privacy-item {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .privacy-item:hover {
            transform: scale(1.02);
        }



        /* Call to Action Section */


        .cta-icon {

            margin-bottom: 2rem;
        }

        .cta-title {
            margin-bottom: 2rem;
        }

        .cta-text {
            line-height: 1.7;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }

        /* Responsive Design */
        @media (max-width: 768px) {



            .why-section,
            .how-it-works,
            .privacy-section,
            .cta-section {
                padding: 60px 0;
            }
        }

        @media (max-width: 576px) {


            .step-item:hover {
                transform: none;
            }

            .privacy-item:hover {
                transform: none;
            }
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom Bootstrap Overrides */
        .border-4 {
            border-width: 4px !important;
        }

        .text-muted {
            color: #6c757d !important;
        }
    </style> --}}
    <style>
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
    </style>
    {{-- <section class="hero-section Our-Commitments py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <div class="section-header justify-content-center mb-1">

                        <h1 class="hero-title mb-2">Share Your Story with the World</h1>
                    </div>
                    <div class="title-shape2 mx-auto mb-4"></div>
                    <p class="hero-text">
                        Every parent. Every professional. Every journey with autism is unique — filled with
                        challenges, breakthroughs, love, and moments that redefine life itself.

                        At GodsOwnChild.com, they offer <i>hope</i> to
                        <i>parents</i>, <i>guidance to professionals</i>, and inspiration to the entire autism community.
                    </p>
                </div>
            </div>
        </div>
    </section> --}}
    <section class="pt-5 grey-bg pb-5">
        <div class="container">


            <div class="text-center">
                <div class=" w-auto">

            <h1>
                Share Your Story with the World
            </h1>
            <div class="redline-heading mx-auto"></div>
                </div>

            <p class="pt-2">Every parent. Every professional. Every journey with autism is unique — filled with
                challenges, breakthroughs, love, and moments that redefine life itself.

                At GodsOwnChild.com, they offer <i>hope</i> to
                <i>parents</i>, <i>guidance to professionals</i>, and inspiration to the entire autism community.
            </p>
            </div>


        </div>
    </section>
    <!-- Section 2: Why Tell Your Story -->
    <section class="about-style-one pt-20 mb-4">
        <div class="container">
            <div class="row clearfix min-vh-50">
                <div class="full-col col-lg-5 col-md-12 col-sm-12 content-column">
                    <div class="content_block_5 h-100" data-aos="fade-up" data-aos-duration="1200">
                        <div class="content-box d-flex flex-column  h-100">
                            <div class="sec-title" style="margin-bottom: 20px;">
                                <!--- <span>About</span> -->
                                <h3 class="mb-1">Why Should You Tell Your Story?</h3>
                                <div class="title-shape"></div>
                                <p class="mt-2 mb-3">Telling your story can inspire others, raise awareness, and build
                                    empathy. It helps break stigma, fosters community, and reminds others they're not alone.
                                    Your journey matters—and sharing it can spark change, healing, and understanding for
                                    many.</p>
                            </div>
                            <div class="text">
                                <h4 class="mb-1">What We Offer</h4>
                                <div class="title-shape"></div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <div class="offer-card">
                                            <div class="offer-icon">
                                                <i class='bx bx-book'></i>
                                            </div>
                                            <div class="offer-content">
                                                <h5>You'll inspire
                                                    others</h5>
                                                <p>Your journey can be the light
                                                    someone needs to move forward with strength and confidence.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="offer-card">
                                            <div class="offer-icon">
                                                <i class='bx bx-group'></i>
                                            </div>
                                            <div class="offer-content">
                                                <h5>You'll build
                                                    awareness</h5>
                                                <p>Real experiences speak louder
                                                    than data. Help the world understand autism with raw, heartfelt stories.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="offer-card">
                                            <div class="offer-icon">
                                                <i class='bx bx-group'></i>
                                            </div>
                                            <div class="offer-content">
                                                <h5>You'll create
                                                    change</h5>
                                                <p>Stories open minds. Your voice
                                                    can challenge stigma, shift perceptions, and spark action.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row">

                        <div class="full-col col-lg-6 col-md-6 col-sm-12 image-column">
                            <figure class="image-box image-box2">
                                <img src="{{ asset('assets-frontend/img/about/our_story_2.jpg') }}" alt="">
                            </figure>
                            <figure class="image-box image-box2">
                                <img src="{{ asset('assets-frontend/img/about/our_story_3.jpg') }}" alt="">
                            </figure>
                        </div>
                        <div class="full-col col-lg-6 col-md-6 col-sm-12 image-column">
                            <figure class="image-box h-100 p-3 pe-0">
                                <img class="h-100" src="{{ asset('assets-frontend/img/about/our_story_1.jpg') }}"
                                    alt="">
                            </figure>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="inspiring-stories py-5" style="background: #e9e9e9;">
        <div class="container position-relative">
            <div class="d-flex justify-content-between align-items-end section-header" style="margin-bottom: 32px;">
                <div>
                    <h2
                        style="font-size: 22px; font-weight: 600; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Inspiring Stories</h2>
                    <div
                        style="width: 40px; height: 2px; background: #23aaff; margin-top: 4px; margin-bottom: 0; position: relative;">
                    </div>
                </div>
                <div class="slider-nav carousel-nav-btns ms-3">
                    <button class="carousel-arrow-btn me-2" id="inspiringPrev"
                        style="color: #0066cc;border: 2px solid #0066cc;"><span>&larr;</span></button>
                    <button class="carousel-arrow-btn" id="inspiringNext"
                        style="color: #0066cc;border: 2px solid #0066cc;"><span>&rarr;</span></button>
                </div>
            </div>
            <div class="custom-carousel" id="inspiringStoriesCustomCarousel">
                <div class="carousel-track d-flex">
                    <div class="carousel-card">
                        <div class="carousel-img-wrap">
                            <img src="{{ asset('assets-frontend/img/inspiring1.jpg') }}" alt="Story Title"
                                class="img-fluid">
                            <div class="carousel-card-overlay">
                                <div class="carousel-card-title">Breaking Barriers</div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-card">
                        <div class="carousel-img-wrap">
                            <img src="{{ asset('assets-frontend/img/inspiring2.jpg') }}" alt="Story Title"
                                class="img-fluid">
                            <div class="carousel-card-overlay">
                                <div class="carousel-card-title">Journey to Success</div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-card">
                        <div class="carousel-img-wrap">
                            <img src="{{ asset('assets-frontend/img/inspiring3.jpg') }}" alt="Story Title"
                                class="img-fluid">
                            <div class="carousel-card-overlay">
                                <div class="carousel-card-title">Empowering Others</div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-card">
                        <div class="carousel-img-wrap">
                            <img src="{{ asset('assets-frontend/img/inspiring4.jpg') }}" alt="Story Title"
                                class="img-fluid">
                            <div class="carousel-card-overlay">
                                <div class="carousel-card-title">Overcoming Challenges</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="embracing-differences-section my-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="image-container" style="padding-right: 0;padding-left: 30px;">
                        <div class="image-wrapper">
                            <img src="{{ asset('assets/images/about/child1.png') }}" alt="Children Group">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="content-wrapper" style=" padding-left: 0;    padding-right: 50px;">
                        <h1>How It Works</h1>
                        <p>Publishing your story is simple and powerful. Sign up as a member, access the 'Share Your Story'
                            section within your admin pannel, and submit your experience through a guided form. Our team
                            will review, lightly edit if needed, and publish it with full credit to you. You will receive a
                            email confirmation when its published. Every story matters—it educates, connects, and inspires
                            others walking a similar path.</p>
                        <a href="#" class="explore-more-btn">Start Writing</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Section 3: How It Works -->
    <!-- Section 4: Privacy Section -->
    <!-- Start Counter Area -->
    <section class="counter-area pb-40 pt-20">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="impact-title-card w-100 d-flex align-items-center justify-content-center"
                        data-aos="fade-up" data-aos-duration="1200">
                        <h1 class="text-center mb-2">Our Commitment</h1>
                        <div class="mission-divider mb-3"></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="800">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/24x7-support.png') }}" alt="24x7 Support">
                        </div>
                        <div class="content">
                            <h3 class="mb-1"> Privacy Ensured</h3>
                            <p>No personal information shared</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1000">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/free-consultancy.png') }}" alt="Free Consultancy">
                        </div>
                        <div class="content">
                            <h3 class="mb-1"> Attributions Respected</h3>
                            <p>Credit given where due</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="info-box" data-aos="fade-up" data-aos-duration="1200">
                        <div class="icon">
                            <img src="{{ asset('assets/icons/customization.png') }}" alt="Customization">
                        </div>
                        <div class="content">
                            <h3 class="mb-1"> Personal Control</h3>
                            <p>User managed content right</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Counter Area -->



    <!-- Section 5: Call to Action -->
    <section class="cta-section py-5"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('{{ asset('assets/images/search-bg.jpg') }}') center/contain;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h2
                        style="font-size: 22px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Ready to Share Your Story?</h2>
                    <div
                        style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                    <p class="lead mb-4" style="font-size: 16px; margin-top: 10px;">Your story could inspire someone
                        else's journey. Join our community of storytellers today.</p>
                    <a href="#" class="btn btn-primary" style="font-size: 1rem; padding: 6px 22px;">Start
                        Writing</a>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        // Custom carousel logic for both carousels
        function setupCustomCarousel(carouselId, prevBtnId, nextBtnId, cardsPerView = 4) {
            const carousel = document.getElementById(carouselId);
            const track = carousel.querySelector('.carousel-track');
            const cards = track.children;
            let currentIndex = 0;
            const totalCards = cards.length;

            function updateCarousel() {
                const cardWidth = cards[0].offsetWidth + 24; // card + margin
                track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
            }
            document.getElementById(prevBtnId).onclick = function() {
                if (currentIndex > 0) {
                    currentIndex--;
                    updateCarousel();
                }
            };
            document.getElementById(nextBtnId).onclick = function() {
                if (currentIndex < totalCards - cardsPerView) {
                    currentIndex++;
                    updateCarousel();
                }
            };
            // Autoplay
            setInterval(function() {
                if (currentIndex < totalCards - cardsPerView) {
                    currentIndex++;
                } else {
                    currentIndex = 0;
                }
                updateCarousel();
            }, 5000);
            // Responsive: update on window resize
            window.addEventListener('resize', updateCarousel);
        }

        document.addEventListener('DOMContentLoaded', function() {
            setupCustomCarousel('featuredStoriesCustomCarousel', 'featuredPrev', 'featuredNext', 4);
            setupCustomCarousel('inspiringStoriesCustomCarousel', 'inspiringPrev', 'inspiringNext', 4);
        });
    </script>
@endsection
