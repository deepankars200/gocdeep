@extends('frontend.layout.master_layout2')
@push('head')
    <!-- Font Awesome 6.5.2 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-T2d1Q6Xo8XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush
@section('main-content')
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100vw; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                </div>
                
                <!-- Static Banner Content Outside Slides -->
                <div class="banner-content">
                    <h1>Discover Educational Resources</h1>
                    <p>Explore our comprehensive collection of educational materials, guides, and resources designed to support learning and development.</p>
                    
                    <!-- Left-aligned Search Box -->
                    <div class="banner-search-container" style="margin-top: 18px;">
                        <form class="banner-search-form" action="#" method="GET" style="max-width: 500px;">
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control banner-search-input" 
                                       placeholder="Search resources..."
                                       aria-label="Search resources"
                                       style="border-radius: 25px 0 0 25px; border: 1px solid #e0e0e0; padding: 8px 16px;">
                                <button class="btn btn-primary banner-search-btn" type="submit" style="border-radius: 0 25px 25px 0; background: #0066cc; border: 1px solid #0066cc; padding: 8px 20px;">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Resources Section -->
    <section class="featured-resources py-5">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Featured Resources</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="row g-4">
                @php
                    // dd($featureResource);
                @endphp
                @forelse ($featureResource as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding: 0;">
                            <div class="resource-img position-relative">
                                <img src="{{ asset('assets/resource_image') }}/{{ $item->res_thumbnail }}" alt="Resource 1"
                                    class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                                <div class="resource-type position-absolute top-0 end-0 bg-primary text-white px-3 py-1 rounded-bl-3"
                                    style="font-size: 14px;">{{ $item->file_type }}</div>
                            </div>
                            <div class="resource-info p-3">
                                <h5 class="mb-2"
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                    {{ strlen($item->res_title) > 16 ? substr($item->res_title, 0, 15) . '' . '...' : $item->res_title }}
                                </h5>
                                <p class="text-muted small mb-2" style="font-size: 14px;">By
                                    {{ $item->getAuthorName->name }}</p>
                                <p class="text-muted mb-3" style="font-size: 14px;">
                                    {{-- 79 --}}
                                    {!! strlen($item->res_description) > 76
                                        ? substr($item->res_description, 0, 75) . '' . '...'
                                        : $item->res_description !!}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="resource-meta">
                                        <span class="text-muted small"><i class="fa fa-download me-1"></i>
                                            {{ $item->download_count }}</span>
                                        <span class="text-muted small ms-3"><i class="fa fa-star me-1"></i> 4.8</span>
                                    </div>
                                    <a href="{{ route('resources_details', ['resources_name' => $item->res_slug]) }}"
                                        class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                        Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </section>
    <!-- Resource Categories Section -->
    <section class="resource-categories py-5 bg-light">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Browse by Category</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
                <p class="lead text-muted" style="margin-top: 12px;">Find resources that match your interests and needs
                </p>
            </div>
            <div class="row g-4">
                <!-- Category Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-book fa-2x text-primary"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Books</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Comprehensive guides and educational materials
                        </p>
                        <a href="#" class="btn btn-link text-primary p-0">Browse Books →</a>
                    </div>
                </div>
                <!-- Category Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-file fa-2x text-danger"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">PDFs</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Downloadable resources and research papers</p>
                        <a href="#" class="btn btn-link text-danger p-0">View PDFs →</a>
                    </div>
                </div>
                <!-- Category Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-youtube fa-2x text-success"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Videos</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Educational videos and tutorials</p>
                        <a href="#" class="btn btn-link text-success p-0">Watch Videos →</a>
                    </div>
                </div>
                <!-- Category Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-gear fa-2x text-info"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Tools</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Interactive tools and calculators</p>
                        <a href="#" class="btn btn-link text-info p-0">Explore Tools →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Resources Section -->
    <section class="latest-resources py-5 ">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Latest Resources</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
                <p class="lead text-muted" style="margin-top: 12px;">Find resources that match your interests and needs
                </p>
            </div>
            <div class="row g-4">
                @forelse ($resourceData as $item)
                    <div class="col-lg-3 col-md-6">
                        <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding-top: 0px;">
                            <div class="resource-img">
                                <img src="{{ asset('assets/resource_image') }}/{{ $item->res_thumbnail }}"
                                    alt="Resource Cover" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">
                            </div>
                            <div class="resource-info p-3">
                                <span class="badge bg-light text-primary mb-2"
                                    style="font-size: 12px;">{{ $item->file_type }}</span>
                                <h5 class="mb-2" style="font-size: 16px; color: #333;">
                                    {{ strlen($item->res_title) > 16 ? substr($item->res_title, 0, 15) . '' . '...' : $item->res_title }}
                                </h5>
                                <p class="text-muted mb-2" style="font-size: 13px;">By {{ $item->getAuthorName->name }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted" style="font-size: 12px;"><i class="far fa-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($item->res_publish_dt)->diffForHumans() }}</span>
                                    <a href="{{ route('resources_details', ['resources_name' => $item->res_slug]) }}"
                                        class="btn btn-sm btn-outline-primary">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        // Hero Banner Slider functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.banner-slide');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.remove('active');
                });
                slides[index].classList.add('active');
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function startSlideshow() {
                slideInterval = setInterval(nextSlide, 4000); // Change slide every 4 seconds
            }

            // Initialize the slideshow
            if (slides.length > 0) {
                showSlide(0);
                startSlideshow();
            }
        });
    </script>
@endsection

<style>
    /* Hero Banner Styles */
    .banner-section {
        position: relative;
        overflow: hidden;
    }

    .banner-slider {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .banner-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        transform: scale(1.05);
    }

    .banner-slide.active {
        opacity: 1;
        transform: scale(1);
    }

    .banner-slide::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        top: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.55) 60%, rgba(0,0,0,0.08) 100%);
        z-index: 1;
        pointer-events: none;
    }

    .banner-content {
        position: absolute;
        left: 40px;
        bottom: 40px;
        right: auto;
        color: #fff;
        text-align: left;
        max-width: 600px;
        z-index: 3;
        opacity: 1;
        transform: translateY(0);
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

    .banner-search-container {
        max-width: 500px;
    }

    .banner-search-input {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #333;
    }

    .banner-search-input:focus {
        background: #fff;
        border-color: #0066cc;
        box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
        outline: none;
    }

    .banner-search-btn {
        transition: all 0.3s ease;
    }

    .banner-search-btn:hover {
        background: #0052a3;
        border-color: #0052a3;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 767px) {
        .banner-content {
            left: 16px;
            bottom: 16px;
            max-width: 95vw;
            padding: 0 8px;
        }
        
        .banner-content h1 {
            font-size: 22px;
            line-height: 1.3;
        }
        
        .banner-content p {
            font-size: 14px;
            line-height: 1.4;
            margin-bottom: 10px;
        }
        
        .banner-search-container {
            max-width: 100%;
            margin-top: 12px !important;
        }
        
        .banner-search-input {
            font-size: 14px;
            padding: 6px 12px !important;
        }
        
        .banner-search-btn {
            padding: 6px 15px !important;
            font-size: 14px;
        }
    }

    /* Very small mobile devices */
    @media (max-width: 480px) {
        .banner-content h1 {
            font-size: 20px;
        }
        
        .banner-content p {
            font-size: 13px;
        }
    }

    /* Tablet responsive styles */
    @media (min-width: 768px) and (max-width: 991px) {
        .banner-content h1 {
            font-size: 28px;
        }
        
        .banner-content p {
            font-size: 15px;
        }
    }
</style>
