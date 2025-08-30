@extends('frontend.layout.master_layout2')
@extends('frontend.include.top-header')

@push('head')
    <!-- Font Awesome 6.5.2 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-T2d1Q6Xo8XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endpush

@section('main-content')
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100vw; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1559223607-b4d0555ae8f5?auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                </div>
                
                <!-- Static Banner Content Outside Slides -->
                <div class="banner-content">
                    <h1>Discover Amazing Events</h1>
                    <p>Join workshops, webinars, and community gatherings for learning and growth. Connect with professionals and enthusiasts in our vibrant community.</p>
                    
                    <!-- Left-aligned Search Box -->
                    <div class="banner-search-container" style="margin-top: 18px;">
                        <form class="banner-search-form" action="#" method="GET" style="max-width: 500px;">
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control banner-search-input" 
                                       placeholder="Search events..."
                                       aria-label="Search events"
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

    <!-- Featured Events Section -->
    <section class="featured-events py-5" data-aos="fade-up" data-aos-duration="800">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Featured Events</h2>
                <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
            </div>
            <div class="row g-4">
                <!-- Featured Event Card 1 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Workshop" style="height: 220px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary text-white me-2" style="font-size: 11px;">FEATURED</span>
                                <span class="badge bg-light text-primary" style="font-size: 11px;">WORKSHOP</span>
                            </div>
                            <h5 class="card-title" style="font-size: 16px; color: #333; line-height: 1.4;">
                                Early Intervention Strategies Workshop</h5>
                            <p class="card-text text-muted" style="font-size: 14px; line-height: 1.5;">
                                Learn evidence-based techniques for early childhood intervention and development support.</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted"><i class="fa fa-calendar me-1"></i>Dec 15, 2024</small>
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>2:00 PM</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>45 attending</small>
                                    <a href="#" class="btn btn-sm btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Event Card 2 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Webinar" style="height: 220px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-success text-white me-2" style="font-size: 11px;">ONLINE</span>
                                <span class="badge bg-light text-success" style="font-size: 11px;">WEBINAR</span>
                            </div>
                            <h5 class="card-title" style="font-size: 16px; color: #333; line-height: 1.4;">
                                Understanding Autism Spectrum Disorders</h5>
                            <p class="card-text text-muted" style="font-size: 14px; line-height: 1.5;">
                                Expert-led session on recognizing signs and providing appropriate support for individuals with ASD.</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted"><i class="fa fa-calendar me-1"></i>Dec 18, 2024</small>
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>7:00 PM</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>120 attending</small>
                                    <a href="#" class="btn btn-sm btn-outline-success">Join Online</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Event Card 3 -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Conference" style="height: 220px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-warning text-dark me-2" style="font-size: 11px;">CONFERENCE</span>
                                <span class="badge bg-light text-warning" style="font-size: 11px;">SUMMIT</span>
                            </div>
                            <h5 class="card-title" style="font-size: 16px; color: #333; line-height: 1.4;">
                                Inclusive Education Summit 2024</h5>
                            <p class="card-text text-muted" style="font-size: 14px; line-height: 1.5;">
                                Annual summit bringing together educators, parents, and professionals for inclusive education practices.</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted"><i class="fa fa-calendar me-1"></i>Dec 22, 2024</small>
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>9:00 AM</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>300 attending</small>
                                    <a href="#" class="btn btn-sm btn-outline-warning">Register</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Categories Section -->
    <section class="event-categories py-5 bg-light" data-aos="fade-up" data-aos-duration="800">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Browse by Category</h2>
                <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
                <p class="lead text-muted mt-3">Find events that match your interests and professional needs</p>
            </div>
            <div class="row g-4">
                <!-- Category Card 1 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-cogs fa-2x text-primary"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Workshops</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Hands-on learning sessions with expert facilitators</p>
                        <a href="#" class="btn btn-link text-primary p-0">Browse Workshops →</a>
                    </div>
                </div>
                <!-- Category Card 2 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-play-circle fa-2x text-success"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Webinars</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Online educational sessions and presentations</p>
                        <a href="#" class="btn btn-link text-success p-0">Join Webinars →</a>
                    </div>
                </div>
                <!-- Category Card 3 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-users fa-2x text-warning"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Community Meetups</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Local gatherings for networking and support</p>
                        <a href="#" class="btn btn-link text-warning p-0">Find Meetups →</a>
                    </div>
                </div>
                <!-- Category Card 4 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                    <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                        <div class="category-icon mb-3">
                            <i class="fa fa-graduation-cap fa-2x text-info"></i>
                        </div>
                        <h5 class="mb-2" style="font-size: 18px; color: #333;">Training Programs</h5>
                        <p class="text-muted mb-3" style="font-size: 14px;">Professional development and certification courses</p>
                        <a href="#" class="btn btn-link text-info p-0">View Programs →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="upcoming-events py-5" data-aos="fade-up" data-aos-duration="800">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Upcoming Events</h2>
                <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
                <p class="lead text-muted mt-3">Don't miss these upcoming events in our community</p>
            </div>
            <div class="row g-4">
                <!-- Upcoming Event Card 1 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Support Group" style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-info mb-2 align-self-start" style="font-size: 11px;">SUPPORT GROUP</span>
                            <h5 class="card-title" style="font-size: 16px; color: #333;">Parent Support Circle</h5>
                            <p class="card-text text-muted" style="font-size: 13px;">Weekly support group for parents</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="fa fa-calendar me-1"></i>Every Tuesday</small>
                                <a href="#" class="btn btn-sm btn-outline-info">Join</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Event Card 2 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Skills Training" style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-primary mb-2 align-self-start" style="font-size: 11px;">TRAINING</span>
                            <h5 class="card-title" style="font-size: 16px; color: #333;">Life Skills Development</h5>
                            <p class="card-text text-muted" style="font-size: 13px;">Building independence and confidence</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="fa fa-calendar me-1"></i>Dec 20, 2024</small>
                                <a href="#" class="btn btn-sm btn-outline-primary">Register</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Event Card 3 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Panel Discussion" style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-success mb-2 align-self-start" style="font-size: 11px;">PANEL</span>
                            <h5 class="card-title" style="font-size: 16px; color: #333;">Expert Panel Discussion</h5>
                            <p class="card-text text-muted" style="font-size: 13px;">Q&A with leading professionals</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="fa fa-calendar me-1"></i>Dec 25, 2024</small>
                                <a href="#" class="btn btn-sm btn-outline-success">RSVP</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Event Card 4 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Fundraiser" style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-warning mb-2 align-self-start" style="font-size: 11px;">FUNDRAISER</span>
                            <h5 class="card-title" style="font-size: 16px; color: #333;">Community Fundraiser</h5>
                            <p class="card-text text-muted" style="font-size: 13px;">Supporting local families in need</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="fa fa-calendar me-1"></i>Dec 28, 2024</small>
                                <a href="#" class="btn btn-sm btn-outline-warning">Donate</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section py-5" data-aos="fade-up" data-aos-duration="800"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1500&q=80') center/cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h2 style="font-size: 28px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Host Your Own Event</h2>
                    <div style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
                    <p class="lead mb-4" style="font-size: 18px; margin-top: 16px;">Have an idea for an event? Create and share your own workshops, meetups, or educational sessions with our community.</p>
                    <a href="#" class="btn btn-primary btn-lg px-4 py-2" style="font-size: 16px;">Create Event</a>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Custom Styles for Events Page */
        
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
                margin-bottom: 16px;
            }
            
            .banner-content p {
                font-size: 14px;
            }
            
            .banner-search-container {
                margin-top: 16px;
            }
            
            .banner-search-form {
                max-width: 100%;
            }
            
            .banner-search-input {
                font-size: 12px;
                padding: 8px 12px;
            }
            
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

        /* Event Card Styles */
        .event-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
        }

        .event-img {
            position: relative;
            overflow: hidden;
        }

        .event-img img {
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-img img {
            transform: scale(1.05);
        }

        .event-badge {
            z-index: 1;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .event-date-badge {
            z-index: 1;
        }

        /* Category Card Styles */
        .category-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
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
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .category-card:hover .category-icon {
            transform: scale(1.1);
            background: rgba(var(--bs-primary-rgb), 0.15);
        }

        /* Badge Styles */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            letter-spacing: 0.5px;
        }

        /* Button Hover Effects */
        .btn-outline-primary,
        .btn-outline-success,
        .btn-outline-info,
        .btn-outline-warning {
            border-width: 1px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover,
        .btn-outline-success:hover,
        .btn-outline-info:hover,
        .btn-outline-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Search Form Styles */
        .search-form-mobile .input-group {
            flex: 1;
            min-width: 200px;
            height: 40px;
            border: none;
            background: transparent;
        }

        .search-form-mobile .form-control {
            height: 40px;
            font-size: 14px;
            background: none;
            color: #222;
            border: none;
            padding-left: 0.5rem;
        }

        .search-form-mobile .form-control::placeholder {
            font-size: 14px;
            color: #666;
        }

        .search-form-mobile .btn {
            height: 40px;
            font-size: 14px;
            min-width: 80px;
            border-radius: 7px;
            font-weight: 600;
            padding: 0.25rem 1rem;
        }

        /* Event Meta Styles */
        .event-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .event-meta span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .event-card {
                margin-bottom: 1rem;
            }

            .category-card {
                margin-bottom: 1rem;
            }
            
            .event-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }

        /* AOS Animation Overrides */
        [data-aos] {
            pointer-events: none;
        }

        [data-aos].aos-animate {
            pointer-events: auto;
        }
    </style>
@endsection

@section('script')
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Banner Slider JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.banner-slide');
            let currentSlide = 0;
            const slideInterval = 5000; // 5 seconds

            function showNextSlide() {
                if (slides.length > 1) {
                    slides[currentSlide].classList.remove('active');
                    currentSlide = (currentSlide + 1) % slides.length;
                    slides[currentSlide].classList.add('active');
                }
            }

            // Auto advance slides
            if (slides.length > 1) {
                setInterval(showNextSlide, slideInterval);
            }
        });
    </script>
@endsection
