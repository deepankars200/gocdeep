{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="page-title-area page-title-area2 " data-background="{{ asset('assets-frontend/img/header_banner_2.png') }}">
        <div class="container">
            <div class="page-title-content page-title-content1">
                <h2>Daily <span class="style-line">Shots</span> for Autism Motivation</h2>
                <p>
                    Get inspired with your daily Autism motivation. Each shot is designed to uplift, encourage, and remind
                    you of the strength and beauty within our autism community. Stay motivated, stay connected.</p>
            </div>
        </div>

    </div>
    <div class="team-area ptb-20">
        <div class="container-block-fluid">
            <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                <h2>Our Expert Team</h2>

            </div>
            @php
            @endphp
            <div class="row">
                @isset($stories_uId)
                    @forelse ($stories_uId as $item)
                        @php
                            $uData = getUserName($item->u_id);
                            $uDetails = checkUserProfileDetails($item->u_id);
                        @endphp
                        <div class="full-col col-lg-3 col-md-6">
                            <div class="single-team-inner text-center" data-aos="fade-up" data-aos-duration="1200">
                                <div class="thumb all-stories">
                                    @if ($uData && ($uData->profile_image == ' ' || $uData->profile_image == null))
                                        <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                            alt="img">
                                    @elseif ($uData)
                                        <img src="{{ asset('assets/profile_image') }}/{{ $uData->profile_image }}"
                                            alt="img">
                                    @else
                                        <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                            alt="img">
                                    @endif
                                </div>
                                <div class="details-wrap">
                                    <div class="details-inner">
                                        @php
                                            $story_slug = getStorySlug($item->u_id);
                                            // dd($story_slug);
                                        @endphp
                                        <h4>
                                            @if ($uData)
                                                <a
                                                    href="{{ route('story_details', ['story_slug' => $story_slug->story_slug]) }}">{{ $uData->name }}</a>
                                            @else
                                                <a
                                                    href="{{ route('story_details', ['story_slug' => $story_slug->story_slug]) }}">Unknown User</a>
                                            @endif
                                        </h4>
                                        <p>{{ $uData ? $uData->designation : 'No designation' }}</p>
                                    </div>
                                </div>
                                <div class="story-hover-details-wrap">
                                    <div class="hover-details-inner">
                                        <h4>
                                            @if ($uData)
                                                <a href="{{ route('story_details', ['story_slug' => $story_slug->story_slug]) }}">{{ $uData->name }}</a>
                                            @else
                                                <a href="{{ route('story_details', ['story_slug' => $story_slug->story_slug]) }}">Unknown User</a>
                                            @endif
                                        </h4>
                                        <p>{{ $uData ? $uData->designation : 'No designation' }}</p>
                                        <ul class="social-media mt-3">
                                            @if ($uDetails)
                                                @if ($uDetails->facebook && $uDetails->facebook !== null)
                                                    <li>
                                                        <a target="_blank" class="facebook" href="{{ $uDetails->facebook }}" title="facebook">
                                                            <i class="fa fa-facebook"></i>
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a class="social-icon-dissable facebook" href="#">
                                                            <i class="fa fa-facebook"></i>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if ($uDetails->twitter && $uDetails->twitter !== null)
                                                    <li>
                                                        <a target="_blank" class="twitter" href="{{ $uDetails->twitter }}" title="twitter">
                                                            <i class="fa fa-twitter"></i>
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a class="social-icon-dissable twitter" href="#">
                                                            <i class="fa fa-twitter"></i>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if ($uDetails->instagram && $uDetails->instagram !== null)
                                                    <li>
                                                        <a class="instagram" href="{{ $uDetails->instagram }}" title="instagram">
                                                            <i class="fa fa-instagram"></i>
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a class="social-icon-dissable instagram" href="#">
                                                            <i class="fa fa-instagram"></i>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if ($uDetails->youtube && $uDetails->youtube !== null)
                                                    <li>
                                                        <a class="youtube" href="{{ $uDetails->youtube }}" title="youtube">
                                                            <i class="fa fa-youtube-play"></i>
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a class="social-icon-dissable youtube" href="#">
                                                            <i class="fa fa-youtube-play"></i>
                                                        </a>
                                                    </li>
                                                @endif
                                            @else
                                                <li>
                                                    <a class="social-icon-dissable facebook" href="#">
                                                        <i class="fa fa-facebook"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="social-icon-dissable twitter" href="#">
                                                        <i class="fa fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="social-icon-dissable instagram" href="#">
                                                        <i class="fa fa-instagram"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="social-icon-dissable youtube" href="#">
                                                        <i class="fa fa-youtube-play"></i>
                                                    </a>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    @if ($stories_uId->hasPages())
                        <div class="col-lg-12">
                            <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                style="display: flex; justify-content: center;">
                                @if ($stories_uId->onFirstPage())
                                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @else
                                    <a href="{{ $stories_uId->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @endif

                                <?php
                                $start = $stories_uId->currentPage() - 2;
                                $end = $stories_uId->currentPage() + 2;
                                if ($start < 1) {
                                    $start = 1;
                                    $end += 1;
                                }
                                if ($end >= $stories_uId->lastPage()) {
                                    $end = $stories_uId->lastPage();
                                }
                                ?>

                                @if ($start > 1)
                                    <a href="{{ $stories_uId->url(1) }}" class="page-numbers">1</a>
                                    @if ($stories_uId->currentPage() != 4)
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                @endif

                                @for ($i = $start; $i <= $end; $i++)
                                    <a href="{{ $stories_uId->url($i) }}"
                                        class="page-numbers {{ $stories_uId->currentPage() == $i ? 'current' : '' }}">
                                        {{ $i }}
                                    </a>
                                @endfor

                                @if ($end < $stories_uId->lastPage())
                                    @if ($stories_uId->currentPage() + 3 != $stories_uId->lastPage())
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                    <a href="{{ $stories_uId->url($stories_uId->lastPage()) }}" class="page-numbers">
                                        {{ $stories_uId->lastPage() }}
                                    </a>
                                @endif

                                @if ($stories_uId->hasMorePages())
                                    <a href="{{ $stories_uId->nextPageUrl() }}" class="next page-numbers" rel="next"
                                        aria-label="@lang('pagination.next')">
                                        <i class="bx bx-right-arrow-alt"></i>
                                    </a>
                                @else
                                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                        aria-label="@lang('pagination.next')">
                                        <i class="bx bx-right-arrow-alt"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (count($stories_uId) === 0)
                        <div>No stories found</div>
                    @endif
                @endisset
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.page-title-area2').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
@endsection --}}

@extends('frontend.layout.master_layout2')

@section('main-content')
    <div class="stories-page">
        <!-- Hero Section (Fading Slider) -->
        <section class="banner-section" style="padding: 0; background: #fff;">
            <div style="width: 100%; margin-left: 50%; transform: translateX(-50%);">
                <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                    <div class="banner-slider" style="height: 400px;">
                        <div class="banner-slide active"
                            style="background-image: url('{{ asset('assets/images/storyban1.jpg') }}'); background-size: cover; background-position: center;">
                            <div class="banner-content">
                                <h1>Share Your Journey</h1>
                                <p>Every story matters. Share your experiences, inspire others, and be part of a community
                                    that understands and supports each other.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Read
                                    Story</a>
                            </div>
                        </div>
                        <div class="banner-slide"
                            style="background-image: url('{{ asset('assets/images/storyban2.jpg') }}'); background-size: cover; background-position: center;">
                            <div class="banner-content">
                                <h1>Inspire the Community</h1>
                                <p>Your voice can help others find hope and connection. Let your story be the light for
                                    someone else.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Read
                                    Story</a>
                            </div>
                        </div>
                        <div class="banner-slide"
                            style="background-image: url('{{ asset('assets/images/storyban3.jpg') }}'); background-size: cover; background-position: center;">
                            <div class="banner-content">
                                <h1>Connect & Support</h1>
                                <p>Join a growing network of storytellers and readers, and discover the power of shared
                                    experience.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Read
                                    Story</a>
                            </div>
                        </div>
                        <div class="banner-slide"
                            style="background-image: url('{{ asset('assets/images/storyban4.jpg') }}'); background-size: cover; background-position: center;">
                            <div class="banner-content">
                                <h1>Discover New Perspectives</h1>
                                <p>Explore diverse journeys and find inspiration in the stories of others within our
                                    community.</p>
                                <a href="{{ route('all_stories_list') }}" class="btn btn-light btn-sm banner-read-btn"
                                    style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Read
                                    Story</a>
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

        <!-- Impact Stats Section -->
        <section class="impact-stats py-5 bg-light">
            <div class="container">
                <div class="row text-center g-4">
                    <div class="col-md-3 col-6">
                        <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">

                            <h2 class="display-4 fw-bold text-primary mb-2">1k+</h2>
                            <p class="text-muted mb-0">Stories Shared</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">

                            <h2 class="display-4 fw-bold text-primary mb-2">50+</h2>
                            <p class="text-muted mb-0">Countries</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">

                            <h2 class="display-4 fw-bold text-primary mb-2">10k+</h2>
                            <p class="text-muted mb-0">Connections Made</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">

                            <h2 class="display-4 fw-bold text-primary mb-2">100k+</h2>
                            <p class="text-muted mb-0">Community Members</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Stories Section -->
        <section class="featured-stories py-5" style="background: #fff;">
            <div class="container position-relative">
                <div class="d-flex justify-content-between align-items-end section-header" style="margin-bottom: 32px;">
                    <div>
                        <h2
                            style="font-size: 22px; font-weight: 600; color: #333; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                            Trending Stories</h2>
                        <div
                            style="width: 40px; height: unset; background: #0066cc; margin-top: 4px; margin-bottom: 0; position: relative;">
                        </div>
                    </div>
                    <div class="slider-nav carousel-nav-btns ms-3">
                        <button class="carousel-arrow-btn me-2" id="featuredPrev"
                            style="border: 2px solid #016fa9; color: #016fa9;"><span>&larr;</span></button>
                        <button class="carousel-arrow-btn" id="featuredNext"
                            style="border: 2px solid #016fa9; color: #016fa9;"><span>&rarr;</span></button>
                    </div>
                </div>
                <div class="custom-carousel" id="featuredStoriesCustomCarousel">
                    <div class="carousel-track d-flex">
                        @forelse ($topStories as $item)
                            @php
                                // dd($item);
                            @endphp
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <a href="{{ route('story_details', ['story_slug' => $item->story_slug]) }}">
                                        @if (!empty(trim($item->story_thumbnail)))
                                            <img src="{{ asset('assets/story_image') }}/{{ $item->story_thumbnail }}"
                                                alt="Story Thumbnail" class="img-fluid">
                                        @elseif (!empty(trim($item->author->profile_image)))
                                            <img src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}"
                                                alt="Author Image" class="img-fluid">
                                        @else
                                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="No Image" class="img-fluid">
                                        @endif
                                        
                                        <!-- Text Pill Overlay on Top Right -->
                                        <div class="story-pill-overlay">
                                            <span class="story-pill">Story</span>
                                        </div>
                                        
                                        <div class="carousel-card-overlay">
                                            <div class="carousel-card-title">
                                                {{ $item->story_title }}
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/story1.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Master Image Integrative Person...</div>
                                    </div>
                                </div>
                            </div>

                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/story2.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Akshay Radhakrishnan – An actor | Biography</div>
                                    </div>
                                </div>
                            </div>

                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/story3.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Global Thought Leader | Bestselling Author | Dr.
                                            Oleg...</div>
                                    </div>
                                </div>
                            </div>

                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/story4.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Rajpal Yadav : Actor, Comedian, Writer, Film
                                            Director...</div>
                                    </div>
                                </div>
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>
        </section>

        <!-- Inspiring Stories Section -->
        <section class="inspiring-stories py-5" style="background: #016fa9;">
            <div class="container position-relative">
                <div class="d-flex justify-content-between align-items-end section-header" style="margin-bottom: 32px;">
                    <div>
                        <h2
                            style="font-size: 22px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                            Inspiring Stories</h2>
                        <div
                            style="width: 40px; height: 2px; background: #23aaff; margin-top: 4px; margin-bottom: 0; position: relative;">
                        </div>
                    </div>
                    <div class="slider-nav carousel-nav-btns ms-3">
                        <button class="carousel-arrow-btn me-2" id="inspiringPrev"><span>&larr;</span></button>
                        <button class="carousel-arrow-btn" id="inspiringNext"><span>&rarr;</span></button>
                    </div>
                </div>
                <div class="custom-carousel" id="inspiringStoriesCustomCarousel">
                    <div class="carousel-track d-flex">

                        @php
                            // dd($remainingStories);
                        @endphp
                        @forelse ($remainingStories as $item)
                            @php
                                // dd($item);
                            @endphp
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <a href="{{ route('story_details', ['story_slug' => $item->story_slug]) }}">
                                        @if (!empty(trim($item->author->story_thumbnail)))
                                            <img src="{{ asset('assets/story_image') }}/{{ $item->story_thumbnail }}"
                                                alt="Story Thumbnail" class="img-fluid">
                                        @elseif (!empty(trim($item->author->profile_image)))
                                            <img src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}"
                                                alt="Author Image" class="img-fluid">
                                        @else
                                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="No Image" class="img-fluid">
                                        @endif

                                        <!-- Text Pill Overlay on Top Right -->
                                        <div class="story-pill-overlay">
                                            <span class="story-pill">Story</span>
                                        </div>

                                        <div class="carousel-card-overlay">
                                            <div class="carousel-card-title">
                                                {{ $item->story_title }}
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/inspiring1.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Breaking Barriers</div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/inspiring2.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Journey to Success</div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/inspiring3.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Empowering Others</div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-card">
                                <div class="carousel-img-wrap">
                                    <img src="{{ asset('assets-frontend/img/inspiring4.jpg') }}" alt="Story Title"
                                        class="img-fluid">
                                    
                                    <!-- Text Pill Overlay on Top Right -->
                                    <div class="story-pill-overlay">
                                        <span class="story-pill">Story</span>
                                    </div>
                                    
                                    <div class="carousel-card-overlay">
                                        <div class="carousel-card-title">Overcoming Challenges</div>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <!-- Story Categories Section -->
        <section class="story-categories py-5 bg-light">
            <div class="container">
                <div style="text-align: center; margin-bottom: 36px;">
                    <h2
                        style="font-size: 22px; font-weight: 600; color: #333; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Explore Stories by Category</h2>
                    <div
                        style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                    <p class="lead text-muted" style="margin-top: 12px;">Find stories that resonate with your journey</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="category-card text-center p-4 rounded-4 bg-white shadow-sm h-100">
                            <div class="category-icon mb-4">
                                <i class="fa fa-heart fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 mb-3">Personal Journey</h3>
                            <p class="text-muted">Stories of personal growth, challenges, and triumphs</p>
                            <a href="#" class="btn btn-outline-primary mt-3">Explore Stories</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="category-card text-center p-4 rounded-4 bg-white shadow-sm h-100">
                            <div class="category-icon mb-4">
                                <i class="fa fa-star fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 mb-3">Success Stories</h3>
                            <p class="text-muted">Inspiring tales of achievement and breakthrough moments</p>
                            <a href="#" class="btn btn-outline-primary mt-3">Explore Stories</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="category-card text-center p-4 rounded-4 bg-white shadow-sm h-100">
                            <div class="category-icon mb-4">
                                <i class="fa fa-users fa-3x text-primary"></i>
                            </div>
                            <h3 class="h4 mb-3">Community Support</h3>
                            <p class="text-muted">Stories of community, support, and making a difference</p>
                            <a href="#" class="btn btn-outline-primary mt-3">Explore Stories</a>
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
    </div>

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
            position: absolute;
            left: 40px;
            bottom: 40px;
            right: auto;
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
    </style>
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
