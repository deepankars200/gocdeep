{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    @php
        $uData = getUserName($story_details->u_id);
        $uDetails = checkUserProfileDetails($story_details->u_id);
    @endphp
    <section class="container-fluid bg-blue ps-0 pe-0 mb-4 ">
        <div class="common-header d-flex justify-content-between ">
            <div class=" d-flex flex-column justify-content-evenly    pt-3 w-63 ">
                <div class="d-flex flex-column justify-content-evenly  gap-2  upper-section ">
                    <h1 class="  text-white mb-0 ">Shorts for Autism Motivation</h1>
                    <p class="fs-6  text-white  mb-3">
                        Get inspired with your daily Autism motivation. </p>

                    <div class="blog-details-right-area   mb-1">
                        <div class="blog-widget mt-0 blog-widget2 search-widget bg-none" data-aos="fade-up"
                            data-aos-duration="800">
                            <form class="search-form  d-flex gap-2 mb-2">
                                <input type="search" class="form-control height-50  border-0"
                                    placeholder="Search by List title">
                                <input type="text" id="calender" class="form-control height-50  border-1p"
                                    placeholder="Select the dates">
                                <button class="submit-btn  top-auto" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                            <p class="text-white fonts-14 mt-2">You searched for </span><span
                                    class="text-main-color w-600 ms-2">lorem</span> <span
                                    class="common-pills4 ms-2">reset</span></p>
                        </div>
                    </div>
                </div>
                <div class="heading-dropdown d-flex  justify-content-between align-items-center w-100  bg-light-blue mt-auto"
                    data-aos="fade-up" data-aos-duration="1200">
                    <div class="left-heading ">
                        <p class=" text-white  fonts-14 ">Home <span class="text-main-color">> Story Details</span></p>
                    </div>
                    <div class="right-heading">
                        <div class="form-group ">
                            <select class="d-block bg-transparent text-white border-0 ">
                                <option class="bg-blue" value="latest first ">Filter</option>
                                <option class="bg-blue" value="latest first">oldest First</option>
                                <option class="bg-blue" value="latest first">Latest First</option>
                                <option class="bg-blue" value="latest first">Latest First</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <div class="right-banner-img w-37">
                <img class="header-banner-img" src="{{ asset('assets-frontend/img/blog/blog-7.jpg') }}" alt="">
            </div>
        </div>
    </section>
    <div class="container-fluid mb-4">
        <div class="row">
            <div class="col-lg-12 mt-4 blog-details-left-area ps-0 pe-0">
                <div class="row mb-4">
                    <div class="col-md-6 ps-0">
                        <div class="story-details-photo2">
                            @if ($uData->profile_image == ' ' || $uData->profile_image == null)
                                <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" alt="img">
                            @else
                                <img src="{{ asset('assets/profile_image') }}/{{ $uData->profile_image }}" alt="img">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 pt-3">
                        <h1 class="text-center mb-4 fs-35">Lorem ipsum dolor sit amet consectetur adipisicing elit
                            Doloremque neque .</h1>
                        <h2 class="text-center ">{{ $uData->name }}</h2>
                        <ul class="social-media-story mt-4 mb-3 text-center">
                            @if ($uDetails)
                                @if ($uDetails->facebook && $uDetails->facebook !== null)
                                    <li>
                                        <a target="_blank" class="facebook border-round1" href="{{ $uDetails->facebook }}"
                                            title="facebook">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="social-icon-dissable facebook border-round1" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                @endif
                                @if ($uDetails->twitter && $uDetails->twitter !== null)
                                    <li>
                                        <a class="twitter border-round1" href="{{ $uDetails->twitter }}" target="_blank"
                                            title="twitter">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="social-icon-dissable twitter border-round1" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                @endif
                                @if ($uDetails->instagram && $uDetails->instagram !== null)
                                    <li>
                                        <a class="instagram border-round1" href="{{ $uDetails->instagram }}"
                                            title="instagram" target="_blank">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="social-icon-dissable instagram border-round1" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                @endif
                                @if ($uDetails->youtube && $uDetails->youtube !== null)
                                    <li>
                                        <a class="youtube border-round1" href="{{ $uDetails->youtube }}" title="youtube"
                                            target="_blank">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="social-icon-dissable youtube border-round1" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li>
                                @endif
                            @else
                                <li>
                                    <a class="social-icon-dissable facebook border-round1" href="#">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                </li>
                                <li>
                                    <a class="social-icon-dissable twitter border-round1" href="#">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a class="social-icon-dissable instagram border-round1" href="#">
                                        <i class="fa fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a class="social-icon-dissable youtube border-round1" href="#">
                                        <i class="fa fa-youtube-play"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                        <div class="blog-details-left-area p-3">
                            <blockquote class="blockquote aos-init aos-animate" data-aos="fade-up"
                                data-aos-duration="1600">
                                @if ($story_details->stories_boiler_text === '' || $story_details->stories_boiler_text === null || $story_details->stories_boiler_text === ' ')
                                    <p class="fonts-18">No Boiler Text Found</p>
                                @else
                                    <p class="fonts-18">{{ $story_details->stories_boiler_text }}</p>
                                @endif
                            </blockquote>
                        </div>
                    </div>
                </div>
                <div class="pe-3 ">
                    {!! $story_details->story_description !!}
                </div>
                <div class="blog-details-sheare aos-init aos-animate mt-4" data-aos="fade-up" data-aos-duration="2000">
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-sm-12 d-flex justify-content-start align-items-center gap-2 flex-wrap">
                            <div class="blog-sheare-tag">
                                <ul>
                                    <li>Share Article</li>
                                </ul>
                            </div>
                            <ul class="social-icon">
                                <li>
                                    <a href="" target="_blank" rel="noopener noreferrer" data-share-url="">
                                        <i class="bx bxl-facebook"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="" target="_blank" rel="noopener noreferrer" data-share-url="">
                                        <i class="bx bxl-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="" target="_blank" rel="noopener noreferrer">
                                        <i class="bx bxl-linkedin"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection --}}

@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .story-hero-section {
            background: #fff;
            padding: 40px 0 0 0;
        }

        .story-hero-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 2.5rem;
            max-width: 1100px;
            margin: 0 auto 0 auto;
        }

        .story-hero-img {
            flex: 0 0 420px;
            max-width: 420px;
            border-radius: 16px;
            object-fit: cover;
            height: 320px;
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.08);
        }

        .story-hero-content {
            flex: 1 1 0%;
            min-width: 260px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .story-title-lg {
            font-size: 2rem;
            font-weight: 700;
            color: #234;
            margin-bottom: 0.7rem;
            line-height: 1.2;
        }

        .story-subtitle {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 1.2rem;
            font-weight: 400;
        }

        .story-author {
            font-size: 1.1rem;
            font-weight: 600;
            color: #016fa9;
            margin-bottom: 1.1rem;
        }

        .story-social {
            display: flex;
            gap: 0.7rem;
            margin-bottom: 1.2rem;
        }

        .story-social a {
            color: #016fa9;
            font-size: 1.25rem;
            background: #eaf6fb;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, color 0.2s;
        }

        .story-social a:hover {
            background: #016fa9;
            color: #fff;
        }

        .story-blockquote-section {
            max-width: 1100px;
            margin: 2.2rem auto 2.2rem auto;
            padding: 0;
        }

        .story-blockquote {
            background: #f7fafc;
            border-left: 6px solid #016fa9;
            border-radius: 10px;
            font-size: 1.18rem;
            color: #234;
            font-style: italic;
            padding: 2.2rem 2.5rem 2.2rem 2.5rem;
            margin: 0;
            box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.04);
        }

        .story-main-content {
            max-width: 1100px;
            margin: 0 auto 2.5rem auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.04);
            padding: 2.2rem 2.5rem 2.2rem 2.5rem;
            font-size: 1.08rem;
            color: #222;
            line-height: 1.8;
        }

        .related-stories-section {
            background: #f8f9fa;
            padding: 60px 0 60px 0;
            min-height: 60vh;
        }

        .related-stories-title {
            font-size: 2.1rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .related-story-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .related-story-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 8px 32px 0 rgba(1, 111, 169, 0.13);
        }

        .related-story-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

        .related-story-card .card-body {
            padding: 1.5rem 1.3rem 1.3rem 1.3rem;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }

        .related-story-card .card-title {
            font-size: 1.18rem;
            font-weight: 600;
            margin-bottom: 0.7rem;
            color: #016fa9;
        }

        .related-story-card .card-text {
            color: #555;
            font-size: 1rem;
            margin-bottom: 1.2rem;
            flex: 1 1 auto;
        }

        .read-more-btn {
            color: #fff;
            background: #016fa9;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: background 0.2s;
            align-self: flex-start;
        }

        .read-more-btn:hover {
            background: #014e7a;
            color: #fff;
            text-decoration: none;
        }

        @media (max-width: 1200px) {

            .story-hero-inner,
            .story-blockquote-section,
            .story-main-content {
                max-width: 98vw;
            }

            .story-hero-img {
                max-width: 100%;
                height: 220px;
            }
        }

        @media (max-width: 991px) {
            .story-hero-inner {
                flex-direction: column;
                align-items: center;
                gap: 1.5rem;
            }

            .story-hero-img {
                width: 100%;
                max-width: 100%;
                height: 180px;
            }

            .story-hero-content {
                width: 100%;
            }

            .story-main-content,
            .story-blockquote {
                padding: 1.2rem 1rem;
            }
        }

        @media (max-width: 767px) {
            .story-title-lg {
                font-size: 1.2rem;
            }

            .story-main-content {
                font-size: 0.98rem;
            }

            .related-stories-title {
                font-size: 1.4rem;
            }

            .related-story-card img {
                height: 150px;
            }

                    .story-blockquote {
            font-size: 1rem;
            padding: 1.2rem 0.7rem;
        }
        
        /* Story Pill Overlay Styles for Related Stories */
        .related-story-card .position-relative {
            position: relative;
        }
        
        .related-story-card .story-pill-overlay {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
        }
        
        .related-story-card .story-pill {
            display: inline-block;
            background: rgba(255, 255, 255, 0.95);
            color: #016fa9;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 12px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    }
</style>
    @php
        // dd($story_details);
    @endphp
    <div class="story-hero-section">
        <div class="container">
            <div class="story-hero-inner">
                @if (trim($story_details->story_thumbnail) !== '' && $story_details->story_thumbnail !== null)
                    <img
                        src="{{ asset('assets/story_image') }}/{{ $story_details->story_thumbnail }}" alt="Story"
                        class="story-hero-img">
                @elseif (trim($story_details->author->profile_image) !== '' && $story_details->author->profile_image !== null)
                    <img
                        src="{{ asset('assets/profile_image') }}/{{ $story_details->author->profile_image }}" alt="Story"
                        class="story-hero-img">
                @else
                    <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                        alt="Story" class="story-hero-img">
                @endif
                <div class="story-hero-content">
                    <span class="common-pills2" style="width:fit-content; margin-bottom: 1rem;">Personal Journey</span>
                    <div class="story-title-lg">{{ $story_details->story_title }}
                    </div>
                    <div class="story-author">{{ $story_details->author->name }}</div>
                    <div class="story-social">
                        @if ($story_details->userdetails !== null)
                            <a
                                href="{{ $story_details->userdetails->facebook !== null || $story_details->userdetails->facebook == '' ?: '#' }}">
                                <i class="fa fa-facebook"></i>
                            </a>
                            <a
                                href="{{ $story_details->userdetails->twitter !== null || $story_details->userdetails->twitter !== '' ?: '#' }}">
                                <i class="fa fa-twitter"></i>
                            </a>
                            <a
                                href="{{ $story_details->userdetails->linkedin !== null || $story_details->userdetails->linkedin !== '' ?: '#' }}">
                                <i class="fa fa-linkedin"></i>
                            </a>
                            <a
                                href="{{ $story_details->userdetails->instagram !== null || $story_details->userdetails->instagram !== '' ?: '#' }}">
                                <i class="fa fa-instagram"></i>
                            </a>
                        @else
                            <a href="#">
                                <i class="fa fa-facebook"></i>
                            </a>
                            <a href="#">
                                <i class="fa fa-twitter"></i>
                            </a>
                            <a href="#">
                                <i class="fa fa-linkedin"></i>
                            </a>
                            <a href="#">
                                <i class="fa fa-instagram"></i>
                            </a>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="story-blockquote-section">
        <blockquote class="story-blockquote">
            {{ $story_details->stories_boiler_text == null || $story_details->stories_boiler_text == '' ? 'No Boiler Details Found' : $story_details->stories_boiler_text }}
        </blockquote>
    </div>
    <div class="story-main-content">
        {!! $story_details->story_description !!}
    </div>
    <!-- Share and Reaction Row -->
    <div class="container" style="max-width: 1100px; margin: 0 auto 2.5rem auto;">
        <div class="d-flex justify-content-between align-items-center flex-wrap py-3"
            style="border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea;">
            <div class="d-flex align-items-center gap-3">
                <span class="fw-semibold me-2">Share this:</span>
                <a href="#" class="text-decoration-none text-primary fs-4 me-2"><i class="fa fa-facebook"></i></a>
                <a href="#" class="text-decoration-none text-danger fs-4 me-2"><i class="fa fa-instagram"></i></a>
                <a href="#" class="text-decoration-none text-info fs-4 me-2"><i class="fa fa-linkedin"></i></a>

            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="fw-semibold me-2">Post your reaction:</span>
                <a href="#" class="text-decoration-none fs-4 me-2" title="Like"><i class="fa fa-thumbs-up"
                        style="color:#016fa9;"></i></a>
                <a href="#" class="text-decoration-none fs-4 me-2" title="Love"><i class="fa fa-heart"
                        style="color:#e25555;"></i></a>
                <a href="#" class="text-decoration-none fs-4" title="Smiley"><i class="fa fa-smile-o"
                        style="color:#f7b731;"></i></a>
            </div>
        </div>
    </div>
    <div class="related-stories-section">
        <div class="container">
            <div class="related-stories-title">Related Stories</div>
            <div class="row g-4 justify-content-center">
                @forelse ($relatedStories as $item)
                    @php
                        // dd($item);
                    @endphp
                    <div class="col-md-4 col-sm-6">
                        <div class="card related-story-card">
                            <div class="position-relative">
                                @if (!empty(trim($item->story_thumbnail)))
                                    <img class="card-img-top"
                                        src="{{ asset('assets/story_image') }}/{{ $item->story_thumbnail }}"
                                        alt="Related Story">
                                @elseif (!empty(trim($item->author->profile_image)))
                                    <img class="card-img-top"
                                        src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}"
                                        alt="Related Story">
                                @else
                                    <img class="card-img-top"
                                        src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                        alt="Related Story">
                                @endif
                                
                                <!-- Text Pill Overlay on Top Right -->
                                <div class="story-pill-overlay">
                                    <span class="story-pill">Story</span>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    {{ $item->story_title }}
                                </h5>
                                <p class="card-text">
                                    {{ strlen(strip_tags($item->story_description)) > 28 ? substr(strip_tags($item->story_description), 0, 27) : strip_tags($item->story_description) }}
                                </p>
                                <a href="{{ route('story_details', ['story_slug' => $item->story_slug]) }}"
                                    class="read-more-btn mt-auto">Read More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-4 col-sm-6">
                        <div class="card related-story-card">
                            <div class="position-relative">
                                <img src="{{ asset('assets-frontend/img/story2.jpg') }}" class="card-img-top"
                                    alt="Related Story">
                                
                                <!-- Text Pill Overlay on Top Right -->
                                <div class="story-pill-overlay">
                                    <span class="story-pill">Story</span>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Related Story Title 1</h5>
                                <p class="card-text">Brief description of the related story goes here. This is a short
                                    summary
                                    to entice the reader to click and read more.</p>
                                <a href="#" class="read-more-btn mt-auto">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="card related-story-card">
                            <div class="position-relative">
                                <img src="{{ asset('assets-frontend/img/story3.jpg') }}" class="card-img-top"
                                    alt="Related Story">
                                
                                <!-- Text Pill Overlay on Top Right -->
                                <div class="story-pill-overlay">
                                    <span class="story-pill">Story</span>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Related Story Title 2</h5>
                                <p class="card-text">Brief description of the related story goes here. This is a short
                                    summary
                                    to entice the reader to click and read more.</p>
                                <a href="#" class="read-more-btn mt-auto">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="card related-story-card">
                            <div class="position-relative">
                                <img src="{{ asset('assets-frontend/img/story4.jpg') }}" class="card-img-top"
                                    alt="Related Story">
                                
                                <!-- Text Pill Overlay on Top Right -->
                                <div class="story-pill-overlay">
                                    <span class="story-pill">Story</span>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Related Story Title 3</h5>
                                <p class="card-text">Brief description of the related story goes here. This is a short
                                    summary
                                    to entice the reader to click and read more.</p>
                                <a href="#" class="read-more-btn mt-auto">Read More</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Call to Action Section -->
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
                        else's
                        journey. Join our community of storytellers today.</p>
                    <a href="#" class="btn btn-primary" style="font-size: 1rem; padding: 6px 22px;">Start
                        Writing</a>
                </div>
            </div>
        </div>
    </section>
@endsection
