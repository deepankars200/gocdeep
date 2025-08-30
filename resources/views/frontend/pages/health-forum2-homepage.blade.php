@extends('frontend.layout.master_layout2')
@push('head')
    <!-- Font Awesome 6.5.2 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-T2d1Q6Xo8XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush
@section('main-content')
    <style>
        /* Discussion Card Styles */
        .discussion-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .discussion-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
        }

        /* Category Card Styles */
        .category-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
        }

        /* Stat Card Styles */
        .stat-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        /* Badge Styles */
        .badge {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 4px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .discussion-card {
                margin-bottom: 1rem;
            }

            .category-card {
                margin-bottom: 1rem;
            }

            .stat-card {
                margin-bottom: 1rem;
            }
        }

        /* Custom Styles */
        .search-banner-box {
            max-width: 650px !important;
            min-width: 600px;
            background: #fff !important;
            border-radius: 9px;
            padding: 0.2rem 0.5rem;
            box-shadow: 0 2px 16px 0 rgba(0, 0, 0, 0.10);
            position: relative;
            z-index: 2;
            margin-left: 1.5rem;
        }

        .search-form {
            width: 100%;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: end;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .search-form .input-group {
            flex: 1;
            min-width: 280px;
            height: 40px;
            border: none;
            background: transparent;
        }

        .search-form .form-control {
            height: 40px;
            font-size: 14px;
            background: none;
            color: #222;
            border: none;
            padding-left: 0.5rem;
        }

        .search-form .form-control::placeholder {
            font-size: 14px;
            color: #666;
        }

        .search-form .btn {
            height: 40px;
            font-size: 14px;
            min-width: 80px;
            border-radius: 7px;
            font-weight: 600;
            padding: 0.25rem 1rem;
        }

        /* Hero Banner Styles */
        .banner-section {
            position: relative;
            overflow: hidden;
        }

        .main-banner {
            position: relative;
            width: 100%;
            height: 400px;
            border-radius: 0;
        }

        .banner-slider {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .banner-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s cubic-bezier(0.4, 0, 0.2, 1);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .banner-slide.active {
            opacity: 1;
        }

        .banner-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.55) 60%, rgba(0,0,0,0.08) 100%);
            pointer-events: none;
        }

        .banner-content {
            position: absolute;
            left: 40px;
            bottom: 40px;
            right: auto;
            transform: translateY(0);
            z-index: 3;
            color: white;
            max-width: 600px;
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
            margin-top: 20px;
        }

        .banner-search-form {
            display: flex;
            max-width: 500px;
        }

        .banner-search-input {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #333;
            font-size: 14px;
            padding: 10px 16px;
        }

        .banner-search-input::placeholder {
            color: #666;
        }

        .banner-search-input:focus {
            background: rgba(255, 255, 255, 1);
            border-color: #0066cc;
            box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
            outline: none;
        }

        .banner-search-btn {
            background: #0066cc !important;
            border: 1px solid #0066cc !important;
            color: white;
            font-size: 14px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .banner-search-btn:hover {
            background: #0052a3 !important;
            border-color: #0052a3 !important;
            transform: translateY(-1px);
        }

        /* Mobile Responsive */
        @media (max-width: 767px) {
            .main-banner {
                height: 300px;
            }
            
            .banner-slider {
                height: 300px;
            }
            
            .banner-content {
                left: 20px;
                right: 20px;
                bottom: 20px;
                max-width: none;
            }
            
            .banner-content h1 {
                font-size: 24px;
                margin-bottom: 12px;
            }
            
            .banner-content p {
                font-size: 14px;
                margin-bottom: 15px;
            }
            
            .banner-search-container {
                margin-top: 15px;
            }
            
            .banner-search-form {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            .banner-content h1 {
                font-size: 20px;
            }
            
            .banner-search-input,
            .banner-search-btn {
                font-size: 12px;
                padding: 8px 12px;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            .banner-content {
                left: 30px;
                bottom: 30px;
                max-width: 500px;
            }
            
            .banner-content h1 {
                font-size: 28px;
            }
        }
    </style>
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100vw; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1559666126-84f389727b9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                </div>
                
                <!-- Static Banner Content Outside Slides -->
                <div class="banner-content">
                    <h1>Community Health Forum</h1>
                    <p>Join the conversation and connect with our community of healthcare professionals, patients, and advocates sharing knowledge and support.</p>
                    
                    <!-- Left-aligned Search Box -->
                    <div class="banner-search-container" style="margin-top: 18px;">
                        <form class="banner-search-form" action="#" method="GET" style="max-width: 500px;">
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control banner-search-input" 
                                       placeholder="Search discussions..."
                                       aria-label="Search discussions"
                                       name="search"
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
    <!-- Featured Discussions Section -->
    <section class="featured-discussions py-5">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Featured Discussions</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
                <p class="lead text-muted" style="margin-top: 12px;">Popular topics and trending conversations</p>
            </div>
            <div class="row g-4">
                {{-- <div class="col-md-6 col-lg-4">
                    <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                        <div class="discussion-header p-3 border-bottom">
                            <div class="d-flex align-items-center mb-2">
                                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=600&auto=format&fit=crop&q=60"
                                    alt="User Avatar" class="rounded-circle me-2"
                                    style="width: 40px; height: 40px; object-fit: cover;">
                                <div>
                                    <h6 class="mb-0" style="font-size: 14px;">Dr. Sarah Johnson</h6>
                                    <small class="text-muted">Child Development Expert</small>
                                </div>
                            </div>
                            <h5 class="mb-2" style="font-size: 16px;">Understanding Early Intervention</h5>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary-subtle text-primary">Early Intervention</span>
                                <span class="badge bg-info-subtle text-info">Development</span>
                            </div>
                        </div>
                        <div class="discussion-body p-3">
                            <p class="text-muted mb-3" style="font-size: 14px;">Exploring effective strategies for early
                                intervention in child development and sharing success stories...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-3">
                                    <span class="text-muted small"><i class="fa fa-comment me-1"></i> 24 replies</span>
                                    <span class="text-muted small"><i class="fa fa-eye me-1"></i> 156 views</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary">Join Discussion</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                        <div class="discussion-header p-3 border-bottom">
                            <div class="d-flex align-items-center mb-2">
                                <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=600&auto=format&fit=crop&q=60"
                                    alt="User Avatar" class="rounded-circle me-2"
                                    style="width: 40px; height: 40px; object-fit: cover;">
                                <div>
                                    <h6 class="mb-0" style="font-size: 14px;">Michael Chen</h6>
                                    <small class="text-muted">Parent & Advocate</small>
                                </div>
                            </div>
                            <h5 class="mb-2" style="font-size: 16px;">Navigating School Support Systems</h5>
                            <div class="d-flex gap-2">
                                <span class="badge bg-success-subtle text-success">Education</span>
                                <span class="badge bg-warning-subtle text-warning">Support</span>
                            </div>
                        </div>
                        <div class="discussion-body p-3">
                            <p class="text-muted mb-3" style="font-size: 14px;">Sharing experiences and tips for working
                                with schools to get the best support for our children...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-3">
                                    <span class="text-muted small"><i class="fa fa-comment me-1"></i> 18 replies</span>
                                    <span class="text-muted small"><i class="fa fa-eye me-1"></i> 203 views</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary">Join Discussion</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                        <div class="discussion-header p-3 border-bottom">
                            <div class="d-flex align-items-center mb-2">
                                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&auto=format&fit=crop&q=60"
                                    alt="User Avatar" class="rounded-circle me-2"
                                    style="width: 40px; height: 40px; object-fit: cover;">
                                <div>
                                    <h6 class="mb-0" style="font-size: 14px;">Dr. Emily Parker</h6>
                                    <small class="text-muted">Behavioral Therapist</small>
                                </div>
                            </div>
                            <h5 class="mb-2" style="font-size: 16px;">Effective Communication Strategies</h5>
                            <div class="d-flex gap-2">
                                <span class="badge bg-danger-subtle text-danger">Communication</span>
                                <span class="badge bg-secondary-subtle text-secondary">Therapy</span>
                            </div>
                        </div>
                        <div class="discussion-body p-3">
                            <p class="text-muted mb-3" style="font-size: 14px;">Discussing proven communication techniques
                                and tools that help in building stronger connections...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-3">
                                    <span class="text-muted small"><i class="fa fa-comment me-1"></i> 32 replies</span>
                                    <span class="text-muted small"><i class="fa fa-eye me-1"></i> 189 views</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary">Join Discussion</a>
                            </div>
                        </div>
                    </div>
                </div> --}}

                {{-- @php
                    dd($feature_health_query);
                @endphp --}}
                @forelse ($feature_health_query as $item)
                    @php
                        // dd($item->user);
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                            <div class="discussion-header p-3 border-bottom">
                                <div class="d-flex align-items-center mb-2">
                                    @if ($item->user->profile_image === ' ' || $item->user->profile_image === null)
                                    <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" alt="User Avatar"
                                        class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                    <img src="{{ asset('assets/profile_image') }}/{{ $item->user->profile_image }}" alt="User Avatar"
                                        class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <h6 class="mb-0" style="font-size: 14px;">{{ $item->user->name }}</h6>
                                        <small class="text-muted">{{ $item->userDetails->user_short_desc }}</small>
                                    </div>
                                </div>
                                <h5 class="mb-2" style="font-size: 16px;" data-title={{ strlen($item->qry_title) }}>
                                    {{ strlen($item->qry_title) > 20 ? substr($item->qry_title, 0, 19) . '...' : $item->qry_title }}
                                </h5>
                                @if ($item->qry_category !== null || $item->qry_category !== '')
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-primary-subtle text-primary">{{ $item->qry_category }}</span>
                                    </div>
                                @else
                                @endif
                            </div>
                            <div class="discussion-body p-3">
                                <p class="text-muted mb-3" style="font-size: 14px;">
                                    {{ strlen($item->qry_desc) > 102 ? substr($item->qry_desc, 0, 100) . '...' : $item->qry_desc }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-3">
                                        <span class="text-muted small"><i class="fa fa-comment me-1"></i>
                                            {{ $item->answers_count }} replies</span>
                                        <span class="text-muted small"><i class="fa fa-eye me-1"></i> 156 views</span>
                                    </div>
                                    <a href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($item->qry_id)]) }}"
                                        class="btn btn-sm btn-outline-primary">Join Discussion</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </section>

    <!-- Forum Categories Section -->
    <section class="forum-categories py-5 bg-light">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Forum Categories</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
                <p class="lead text-muted" style="margin-top: 12px;">Find topics that interest you</p>
            </div>
            <div class="row g-4">
                <!-- Category Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-child fa-2x text-primary"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Child Development</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Discuss developmental milestones and
                            challenges</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">245 topics</span>
                            <a href="#" class="btn btn-link text-primary p-0">Browse →</a>
                        </div>
                    </div>
                </div>
                <!-- Category Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-graduation-cap fa-2x text-success"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Education</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">School support and learning strategies</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">189 topics</span>
                            <a href="#" class="btn btn-link text-success p-0">Browse →</a>
                        </div>
                    </div>
                </div>
                <!-- Category Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-heart fa-2x text-danger"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Parent Support</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Share experiences and get advice</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">312 topics</span>
                            <a href="#" class="btn btn-link text-danger p-0">Browse →</a>
                        </div>
                    </div>
                </div>
                <!-- Category Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-comments fa-2x text-info"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">General Discussion</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Open forum for all topics</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">156 topics</span>
                            <a href="#" class="btn btn-link text-info p-0">Browse →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Stats Section -->
    <section class="community-stats py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-4">
                        <div class="stat-icon mb-3">
                            <i class="fa fa-users fa-2x text-primary"></i>
                        </div>
                        <h3 class="mb-1" style="font-size: 24px; color: #333;">2,500+</h3>
                        <p class="text-muted mb-0" style="font-size: 14px;">Active Members</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-4">
                        <div class="stat-icon mb-3">
                            <i class="fa fa-comments fa-2x text-success"></i>
                        </div>
                        <h3 class="mb-1" style="font-size: 24px; color: #333;">15,000+</h3>
                        <p class="text-muted mb-0" style="font-size: 14px;">Discussions</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-4">
                        <div class="stat-icon mb-3">
                            <i class="fa fa-lightbulb fa-2x text-warning"></i>
                        </div>
                        <h3 class="mb-1" style="font-size: 24px; color: #333;">45,000+</h3>
                        <p class="text-muted mb-0" style="font-size: 14px;">Replies</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-4">
                        <div class="stat-icon mb-3">
                            <i class="fa fa-star fa-2x text-danger"></i>
                        </div>
                        <h3 class="mb-1" style="font-size: 24px; color: #333;">98%</h3>
                        <p class="text-muted mb-0" style="font-size: 14px;">Satisfaction Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section py-5"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1500&q=80') center/cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h2
                        style="font-size: 28px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Join Our Community</h2>
                    <div
                        style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                    <p class="lead mb-4" style="font-size: 18px; margin-top: 16px;">Connect with experts, share
                        experiences, and learn from others in our supportive community.</p>
                    <a class="btn btn-primary btn-lg px-4 py-2" style="font-size: 16px;" onclick="openQueryModal()">Start
                        Discussion</a>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade flip" id="queryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="d-flex justify-content-end">
                        <i class="fa fa-times" id="firstModelcancel(event)" aria-hidden="true"
                            data-bs-dismiss="modal"></i>
                    </div>
                    <div class="mt-4 text-center">
                        <form action="#" id="healthQuery" method="POST">
                            @csrf
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="recipient-name" class="form-label">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="query_title"
                                    placeholder="Enter the Query Title" name="query_title">
                            </div>
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="message-text" class="form-label">Description <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="query_desc" placeholder="Enter the Query Description" name="query_desc"
                                    rows="4"></textarea>
                            </div>
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="message-text" class="form-label">Category </label>
                                <input type="text" class="form-control" id="category" name="query_category"
                                    placeholder="(Optional)">
                            </div>
                            <button type="button" class="btn btn-primary" id="post_query">
                                Post Query</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Query Added',
                    text: 'Query has been added successfully',
                    effect: 'fade',
                    speed: 300,
                    showIcon: true,
                    showCloseButton: true,
                    autoclose: true,
                    autotimeout: 3000,
                    gap: 20,
                    distance: 20,
                    type: 1,
                    position: 'right top'
                });
            @endif
        });
    </script>
    <script>
        function openQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.show();
        }

        function closeQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.hide();
        }

        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#post_query').on('click', function(e) {
                console.log("query post phase ");
                e.preventDefault();
                if ($('#query_title').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Title to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_title').focus();
                } else if ($('#query_desc').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Description to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_desc').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#healthQuery')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_health_forum_query') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/health-forum?success=added"
                            } else if (response.status == 400) {
                                new Notify({
                                    status: 'success',
                                    title: 'Error !',
                                    text: 'Try After Some Time',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 3000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                                closeQueryModal();
                            }
                        }
                    });
                }
            });
        });
    </script>
    
    <!-- Banner Slider Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.banner-slide');
            let currentSlide = 0;
            
            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }
            
            function startSlideshow() {
                setInterval(nextSlide, 4000); // Change slide every 4 seconds
            }
            
            // Initialize slideshow
            if (slides.length > 1) {
                startSlideshow();
            }
        });
    </script>
@endsection
