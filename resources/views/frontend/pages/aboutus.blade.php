@extends('frontend.layout.master_layout2')
@section('main-content')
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
    </style>
    <section class="pt-5 grey-bg pb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12">
                    <h1>
                        We believe in in the power of our community.
                    </h1>

                    <div class="redline-heading"></div>
                    <p class="pt-2">Raising a child with Autism Spectrum Disorder (ASD) can be a challenging yet
                        profoundly rewarding experience. Here, at GodsOwnChild, our mission is to provide a comprehensive
                        ecosystem of support, resources, and community for parents and care-givers of people within the
                        Autistic Spectrum</p>
                </div>
                <div class="col-lg-5">
                    <img class="img-fluid" src="{{ asset('assets-frontend/img/Stronger-Togather.png') }}" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="about-style-one pt-20">
        <div class="container-block-fluid">
            <div class="row clearfix min-vh-50">
                <div class="col-lg-7">
                    <div class="row">
                        <div class="full-col col-lg-6 col-md-6 col-sm-12 image-column">
                            <figure class="image-box">
                                <img src="{{ asset('assets-frontend/img/about/our_story_1.jpg') }}" alt="">
                            </figure>
                            <div class="blog-details-left-area">
                                <blockquote class="blockquote aos-init aos-animate">
                                    <p>Autism doesn't come with a instruction guide. It comes with a family, which never
                                        gives up!</p>
                                </blockquote>
                            </div>
                        </div>
                        <div class="full-col col-lg-6 col-md-6 col-sm-12 image-column">
                            <figure class="image-box image-box2">
                                <img src="{{ asset('assets-frontend/img/about/our_story_2.jpg') }}" alt="">
                            </figure>
                            <figure class="image-box image-box2">
                                <img src="{{ asset('assets-frontend/img/about/our_story_3.jpg') }}" alt="">
                            </figure>
                        </div>
                    </div>


                </div>
                <div class="full-col col-lg-5 col-md-12 col-sm-12 content-column">
                    <div class="content_block_5 h-100" data-aos="fade-up" data-aos-duration="1200">
                        <div class="content-box d-flex flex-column  h-100">
                            <div class="sec-title" style="margin-bottom: 20px;">
                                <!--- <span>About</span> -->
                                <h3 class="mb-1">Embracing Differences. Empowering Lives.</h3>
                                <div class="title-shape"></div>
                                <p class="mt-2 mb-3">GodsOwnChild has been founded by a group of Autism parents,
                                    professionals,
                                    and advocates who recognized the need for a centralized resource tailored to the unique
                                    challenges faced by special need families in India. Our founders have first-hand
                                    experience navigating the complexities of raising a child with autism and are committed
                                    to making this journey better manageable for others, by harnessing a collaborative and
                                    supportive community.</p>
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
                                                <h5>Information and Resources</h5>
                                                <p>Evolving repository of information, offering articles, research updates,
                                                    and practical advice on a wide range of topics related to autism.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="offer-card">
                                            <div class="offer-icon">
                                                <i class='bx bx-group'></i>
                                            </div>
                                            <div class="offer-content">
                                                <h5>Special Needs Products</h5>
                                                <p>Our range of special needs products — from calming aids to therapy and
                                                    educational tools — is created through in-house research, and constantly
                                                    evolving to support real-life challenges faced by children with autism
                                                    and their families.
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
                                                <h5>Support and Community</h5>
                                                <p>We believe in the power of community. Our platform connects parents and
                                                    caregivers with each other through forums, support groups, and events.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="offer-card">
                                            <div class="offer-icon">
                                                <i class='bx bx-user-voice'></i>
                                            </div>
                                            <div class="offer-content">
                                                <h5>Expert Guidance</h5>
                                                <p>We collaborate with a network of professionals, including doctors,
                                                    therapists, educators, and advocates, to provide expert advice and
                                                    insights.</p>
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
    <!-- End About Us Area  -->
    <div class="container-fluid grey-bg" style="padding: 30px 0;">
        <div class="row g-4">
            <div class="col-lg-4 mt-0">
                <div class="mission-card d-flex flex-column h-100">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <i class='bx bx-target-lock fs-4 me-2'></i>
                        <h3 class="mb-0">Our Mission</h3>
                    </div>
                    <div class="mission-divider mb-3"></div>
                    <p class="mb-0">Empowering the Autism community with essential knowledge, resources, and support to
                        help
                        everyone thrive, aspire, and achieve their fullest potential, while fostering a community of
                        shared understanding and support.</p>
                </div>
            </div>
            <div class="col-lg-4 mt-0">
                <div class="mission-card d-flex flex-column h-100">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <i class='bx bx-show fs-4 me-2'></i>
                        <h3 class="mb-0">Our Vision</h3>
                    </div>
                    <div class="mission-divider mb-3"></div>
                    <p class="mb-0">A world where every neurodiverse child reaches their full potential, and parents and
                        caregivers receive unwavering support throughout their journey, through an inclusive,
                        understanding, and compassionate society.</p>
                </div>
            </div>
            <div class="col-lg-4 mt-0">
                <div class="mission-card d-flex flex-column h-100">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <i class='bx bx-heart fs-4 me-2'></i>
                        <h3 class="mb-0">Our Values</h3>
                    </div>
                    <div class="mission-divider mb-3"></div>
                    <p class="mb-0">We are committed to compassion, inclusivity, and excellence in everything we do. We
                        believe in
                        the power of community, the importance of understanding, and the value of every individual's
                        unique journey.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Counter Area -->
    <section class="counter-area pb-40 pt-20">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="impact-title-card w-100 d-flex align-items-center justify-content-center" data-aos="fade-up"
                        data-aos-duration="1200">
                        <h1 class="text-center mb-2">Our Impact</h1>
                        <div class="mission-divider mb-3"></div>
                    </div>
                </div>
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
            </div>
        </div>
    </section>
    <!-- End Counter Area -->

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

    <!-- Start Reyansh Section -->
    <section class="reyansh-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="reyansh-image">
                        <img src="{{ asset('assets/images/about-kid.png') }}" alt="Reyansh">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="reyansh-content">
                        <div class="reyansh-title-wrapper">
                            <span class="reyansh-meet">Meet</span>
                            <h2 class="reyansh-name">Reyansh</h2>
                            <img src="{{ asset('assets/images/arrow.png') }}" alt="Arrow" class="reyansh-arrow">
                        </div>
                        <p class="reyansh-subtitle">Our Chief Motivational Officer</p>
                        <p class="reyansh-description">Reyansh is the heart and soul of GodsOwnChild. Diagnosed with
                            autism, he inspires everything we do here. As the first-hand approver of every idea, product, or
                            initiative, nothing goes live unless it works for Reyansh.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Reyansh Section -->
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
