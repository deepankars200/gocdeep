@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .abg-black {

            background-color: #a9c0a9;

        }

        .abg-red {
            background-color: #c38686;
        }

        .abg-blue {
            background-color: #6a80b5;
        }

        .author-card-d .author-image-right {
            clip-path: circle(88.7% at 100% 50%);
            height: 278px;
            width: 415px;
        }

        .author-card-d .author-image-right img {
            height: 100%;
            width: 100%;
        }

        .author-card-d .author-footer-member {
            position: absolute;
            left: 0;
            bottom: 20px;
            width: 90%;
        }

        .author-card-d .author-profile-type span {
            clip-path: polygon(91% 0, 100% 50%, 91% 100%, 0 100%, 0 0);
            background-color: #fffbfa29;
            color: #0c0c0c;
            padding: 1px 9px 1px 4px;
            font-size: 14px;

        }

        .author-card-d .author-card-content {
            /* background-color: green; */
            min-width: 287px;
            padding: 30px 2px 50px 20px;
        }

        .author-card-d .author-card-content .author-profile-type {
            gap: .5rem !important;
        }

        @media only screen and (min-width: 1300px) and (max-width: 1750px) {

            .author-card-d .author-card-content {
                min-width: 220px;
                padding: 18px 2px 40px 15px;
            }

            .author-card-d .author-card-content h2 {
                font-size: 20px;
            }

            .author-card-d .author-card-content h4 {
                font-size: 14px;
            }

            .author-card-d .author-card-content .author-profile-type {
                gap: .25rem !important;
            }

            .author-card-d .author-profile-type span {
                clip-path: polygon(91% 0, 100% 50%, 91% 100%, 0 100%, 0 0);
                background-color: #fffbfa29;
                color: #0c0c0c;
                padding: 1px 9px 1px 4px;
                font-size: 12px;
            }

            .author-card-d .author-footer-member {
                bottom: 16px;
            }

            .author-card-d .author-footer-member p {
                font-size: 11px;
            }

            .author-card-d .author-image-right {
                clip-path: circle(79.7% at 100% 50%);
                height: 223px;
                width: 289px;
            }
        }

        @media only screen and (min-width: 1150px) and (max-width: 1295px) {
            .author-card-d .author-image-right {
                clip-path: circle(81.7% at 100% 50%);
                height: 219px;
                width: 301px;
            }

            .author-card-d .author-card-content {
                /* background-color: green; */
                min-width: 215px;
                padding: 15px 2px 45px 15px;
            }

            .author-card-d .author-card-content h2 {
                font-size: 20px;
            }

            .author-card-d .author-card-content h4 {
                font-size: 14px;
            }

            .author-card-d .author-profile-type span {

                padding: 1px 9px 1px 4px;
                font-size: 11px;
            }

            .author-card-d .author-footer-member {
                bottom: 21px;
            }

            .author-card-d .author-footer-member p {
                font-size: 12px;
            }
        }
    </style>
    <div class="page-title-area">
        <div class="container">
            <div class="page-title-content">
                <h2>Author</h2>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li class="active">Author</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Title Area -->

    <!-- Start Team Area -->
    <div class="team-area ptb-20">
        <div class="container-block-fluid">
            <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                <h2>Our Expert Team</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt dolore magna
                    aliqua. Quis ipsum suspendisse ultrices gravida.</p>
            </div>
            <div class="row">
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up" data-aos-duration="1200">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">David Jon Korola</a></h4>
                                <p>Founder</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">David Jon Korola</a></h4>
                                <p>Founder</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up" data-aos-duration="1400">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Mary Baker</a></h4>
                                <p>CEO</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Mary Baker</a></h4>
                                <p>CEO</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up" data-aos-duration="1600">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Merris Polar</a></h4>
                                <p>Manager</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Merris Polar</a></h4>
                                <p>Manager</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up" data-aos-duration="2000">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Shawna Griffin</a></h4>
                                <p>Director</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Shawna Griffin</a></h4>
                                <p>Director</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up"
                        data-aos-duration="2200">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Kilva Dew</a></h4>
                                <p>Marketer</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Kilva Dew</a></h4>
                                <p>Marketer</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up"
                        data-aos-duration="2400">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Aubrey Marin</a></h4>
                                <p>Analyzer</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Aubrey Marin</a></h4>
                                <p>Analyzer</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up"
                        data-aos-duration="2600">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Rose Jennis</a></h4>
                                <p>HR</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Rose Jennis</a></h4>
                                <p>HR</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-3 col-md-6">
                    <div class="single-team-inner text-center" data-aos="fade-up"
                        data-aos-duration="2800">
                        <div class="thumb">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="img">
                        </div>
                        <div class="details-wrap">
                            <div class="details-inner">
                                <h4><a href="team-details.html">Zlek Smith</a></h4>
                                <p>IT Manager</p>
                            </div>
                        </div>
                        <div class="hover-details-wrap">
                            <div class="hover-details-inner">
                                <h4><a href="team-details.html">Zlek Smith</a></h4>
                                <p>IT Manager</p>
                                <ul class="social-media mt-3">
                                    <li>
                                        <a class="facebook" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="twitter" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="instagram" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="youtube" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="full-col col-lg-4 col-md-6 p-3 ">
                    <div class="author-card-d abg-black ">
                        <div class="d-flex justify-content-between">
                            <div class="author-card-content d-flex flex-column gap-3 position-relative">
                                <div class="">
                                    <h2 class="w-600 text-black">Tapan Kumar swain</h2>
                                    <h4 class="fw-400 text-black">Content Specialist at GodsOwnChild</h4>
                                </div>
                                <div class="author-profile-type d-flex flex-wrap">
                                    <span>General Consumer</span>
                                    <span>Professional</span>
                                    <span>Parents</span>
                                </div>
                                <div class=" bg-white author-footer-member">
                                    <p class="ms-4 w-600 text-black">Member Since : <span class="fw-500">13-04-2012</span>
                                    </p>
                                </div>
                            </div>
                            <div class="author-image-right">
                                <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-4 col-md-6 p-3 ">
                    <div class="author-card-d abg-red ">
                        <div class="d-flex justify-content-between">
                            <div class="author-card-content  d-flex flex-column gap-3 position-relative">
                                <div class="">
                                    <h2 class="w-600 text-black">Sawan Kumar Achary</h2>
                                    <h4 class="fw-400 text-black">Content Specialist at GodsOwnChild</h4>
                                </div>
                                <div class="author-profile-type d-flex flex-wrap gap-2">
                                    <span>General Consumer</span>
                                    <span>Professional</span>
                                    <span>Parents</span>
                                </div>
                                <div class=" bg-white author-footer-member">
                                    <p class="ms-4 w-600 text-black">Member Since : <span class="fw-500">13-04-2012</span>
                                    </p>
                                </div>
                            </div>
                            <div class="author-image-right">
                                <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-4 col-md-6 p-3 ">
                    <div class="author-card-d abg-blue ">
                        <div class="d-flex justify-content-between">
                            <div class="author-card-content  d-flex flex-column gap-3 position-relative">
                                <div class="">
                                    <h2 class="w-600 text-black">Subhendu Pattanaik</h2>
                                    <h4 class="fw-400 text-black">Content Specialist at GodsOwnChild</h4>
                                </div>
                                <div class="author-profile-type d-flex flex-wrap gap-2">

                                    <span>General Consumer</span>

                                    <span>Professional</span>
                                    <span>Parents</span>
                                </div>
                                <div class=" bg-white author-footer-member">
                                    <p class="ms-4 w-600 text-black">Member Since : <span class="fw-500">13-04-2012</span>
                                    </p>
                                </div>
                            </div>
                            <div class="author-image-right">
                                <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="blog-area category-area ptb-20">
        <div class="container-block-fluid">

            <div class="row justify-content-center">
                <div class=" col-xl-6 col-lg-4 col-md-6 ">
                    <div class="single-blog-inner single-blog-inner3 p-0" data-aos="fade-up" data-aos-duration="800">
                        <div class="row">
                            <div class="full-col col-xl-6 col-lg-12 col-md-12">
                                <div class="single-team-inner single-blog-inner11 text-center" data-aos="fade-up"
                                    data-aos-duration="2800">
                                    <div class="thumb me-0">
                                        <img src="assets/img/blog/blog-20.jpg" class="w-100 blog-dPerson" alt="img">
                                    </div>

                                    <div class="hover-details-wrap">
                                        <div class="hover-details-inner">
                                            <h4><a href="team-details.html">Zlek Smith</a></h4>
                                            <p>IT Manager</p>
                                            <ul class="social-media mt-3">
                                                <li>
                                                    <a class="facebook" href="#">
                                                        <i class="fa fa-facebook"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="twitter" href="#">
                                                        <i class="fa fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="instagram" href="#">
                                                        <i class="fa fa-instagram"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="youtube" href="#">
                                                        <i class="fa fa-youtube-play"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="full-col col-xl-6 col-lg-12 col-md-12">
                                <div class="details-wrap details-wrap2 p-4">
                                    <div class="details-inner ">
                                        <h4><a href="team-details.html">Zlek Smith</a></h4>
                                        <p>IT Manager</p>
                                    </div>
                                </div>
                                <div class="details ">
                                    <!-- <h4><a href="blog-details-right-sidebar.html">‘Hotel Rwanda’ hero to be released from Rwanda prison.</a></h4> -->
                                    <p class="mb-0">Hello All! I am digital marketeer and content specialist with a deep
                                        passion towards the Autism cause. I love creating insightful and engaging content to
                                        raise awareness and <a href="">...read more</a>

                                    </p>

                                </div>

                            </div>
                            <div class="single-blog-inner p-0 mb-0">
                                <div class="thumb p-0">
                                    <ul class="blog-meta d-flex justify-content-between">
                                        <li><i class="fa fa-user-o"></i> Author: Adam Smith</li>
                                        <li><i class="fa fa-calendar"></i> Date: 25 March 2023</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class=" col-xl-6 col-lg-4 col-md-6">
                    <div class="single-blog-inner single-blog-inner3 p-0" data-aos="fade-up" data-aos-duration="800">
                        <div class="row">
                            <div class="full-col col-xl-6 col-lg-12 col-md-12">
                                <div class="single-team-inner single-blog-inner11 text-center" data-aos="fade-up"
                                    data-aos-duration="2800">
                                    <div class="thumb me-0">
                                        <img src="assets/img/blog/blog-2.jpg" class="w-100 blog-dPerson" alt="img">
                                    </div>

                                    <div class="hover-details-wrap">
                                        <div class="hover-details-inner">
                                            <h4><a href="team-details.html">Zlek Smith</a></h4>
                                            <p>IT Manager</p>
                                            <ul class="social-media mt-3">
                                                <li>
                                                    <a class="facebook" href="#">
                                                        <i class="fa fa-facebook"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="twitter" href="#">
                                                        <i class="fa fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="instagram" href="#">
                                                        <i class="fa fa-instagram"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="youtube" href="#">
                                                        <i class="fa fa-youtube-play"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="full-col col-xl-6 col-lg-12 col-md-12">
                                <div class="details-wrap details-wrap2 p-4">
                                    <div class="details-inner ">
                                        <h4><a href="team-details.html">Zlek Smith</a></h4>
                                        <p>IT Manager</p>
                                    </div>
                                </div>
                                <div class="details ">
                                    <!-- <h4><a href="blog-details-right-sidebar.html">‘Hotel Rwanda’ hero to be released from Rwanda prison.</a></h4> -->
                                    <p class="mb-0">Hello All! I am digital marketeer and content specialist with a deep
                                        passion towards the Autism cause. I love creating insightful and engaging content to
                                        raise awareness and <a href="">...read more</a>

                                    </p>

                                </div>

                            </div>
                            <div class="single-blog-inner p-0 mb-0">
                                <div class="thumb p-0">
                                    <ul class="blog-meta d-flex justify-content-between">
                                        <li><i class="fa fa-user-o"></i> Author: Adam Smith</li>
                                        <li><i class="fa fa-calendar"></i> Date: 25 March 2023</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-lg-12">
                <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200">
                    <a href="#" class="next page-numbers">
                        <i class="bx bx-left-arrow-alt"></i>
                    </a>

                    <span class="page-numbers current" aria-current="page">1</span>
                    <a href="#" class="page-numbers">2</a>
                    <a href="#" class="page-numbers">3</a>
                    <a href="#" class="next page-numbers">
                        <i class="bx bx-right-arrow-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-status ">
        <div class="card border-0">

            <!-- Add class 'active' to progress -->
            <div class="row d-flex justify-content-center">
                <div class="col-12">
                    <ul id="progressbar" class="text-center DProgress-bar">
                        <li class="active step0"><span class="mt-2">
                            Order Confirmed
                                (11-04-2024)</span></li>
                        <li class="active step0"><span class="mt-2">
                            Shipped
                                (15-04-2024) </span></li>
                        <li class="active step0"><span class="mt-2"> Out of Delivery
                                (17-04-2024)</span></li>
                        <li class=" step0 active"><span class="mt-2"> Delivered
                                (18-04-2024) </span></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <div class="container-status2 ">
        <div class="card border-0">

            <!-- Add class 'active' to progress -->
            <div class="row d-flex justify-content-center">
                <div class="col-12">
                    <ul id="progressbar" class="text-center DProgress-bar">
                        <li class="active step0"><span class="mt-2">
                                Order Confirmed
                                (11-04-2024)</span></li>
                        <li class="active step0"><span class="mt-2">
                                Shipped
                                (11-04-2024) </span></li>
                        <li class=" step0 Canceled"><span class="mt-2"> Canceled
                                (11-04-2024)</span></li>
                        
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <div class="container-status3 ">
        <div class="card border-0">

            <!-- Add class 'active' to progress -->
            <div class="row d-flex justify-content-center">
                <div class="col-12">
                    <ul id="progressbar" class="text-center DProgress-bar">
                        <li class="active step0"><span class="mt-2">
                                Order Confirmed
                                (11-04-2024)</span></li>
                        <li class="Canceled step0"><span class="mt-2">
                                Canceled
                                (19-04-2024) </span></li>
                        
                    </ul>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('script')

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const steps = document.querySelectorAll('.DProgress-bar li.active, .DProgress-bar li.Canceled');
        steps.forEach((step, index) => {
            const delay = 900 * index;
            setTimeout(() => {
                step.classList.add('flow');
            }, delay);
        });
    });
</script>
@endsection
