@extends('frontend.layout.master_layout2')
@extends('frontend.include.top-header')

@push('head')
    <!-- Font Awesome 6.5.2 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-T2d1Q6Xo8XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section('main-content')
    <!-- Banner Section with Search -->
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=1500&q=80') repeat-x center center/cover; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
            <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">Discover Our Resources</h1>
                <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Explore our curated collection
                    of books, PDFs, and learning materials</div>
            </div>
            <form class="d-flex flex-row align-items-center justify-content-end gap-2 flex-wrap w-auto"
                style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
                <div class="input-group flex-nowrap align-items-center"
                    style="max-width: 280px; min-width: 180px; border-right: 1px solid #eee;">
                    <span class="input-group-text bg-transparent border-0 pe-0"
                        style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i
                            class="fa fa-list-ul"></i></span>
                    <input type="text" class="form-control border-0 bg-transparent text-dark ps-2"
                        placeholder="Resource Type" style="background: none; color: #222; height:40px; font-size: 14px;">
                </div>
                <div class="input-group flex-nowrap align-items-center"
                    style="max-width: 200px; min-width: 150px; border-right: 1px solid #eee;">
                    <span class="input-group-text bg-transparent border-0 pe-0"
                        style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i
                            class="fa fa-calendar"></i></span>
                    <input type="date" class="form-control border-0 bg-transparent text-dark ps-2"
                        placeholder="Date Added" style="background: none; color: #222; height:40px; font-size: 14px;">
                </div>
                <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                    style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
            </form>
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
                <!-- Resource Card 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding: 0;">
                        <div class="resource-img position-relative">
                            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGJvb2tzfGVufDB8fDB8fHww"
                                alt="Resource 1" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                            <div class="resource-type position-absolute top-0 end-0 bg-primary text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">Book</div>
                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Understanding Child Development</h5>
                            <p class="text-muted small mb-2" style="font-size: 14px;">By Dr. Sarah Johnson</p>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-download me-1"></i> 1.2k</span>
                                    <span class="text-muted small ms-3"><i class="fa fa-star me-1"></i> 4.8</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Resource Card 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding: 0;">
                        <div class="resource-img position-relative">
                            <img src="https://images.unsplash.com/photo-1589998059171-988d887df646?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fHBkZnxlbnwwfHwwfHx8MA%3D%3D"
                                alt="Resource 2" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                            <div class="resource-type position-absolute top-0 end-0 bg-success text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">PDF</div>
                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Early
                                Intervention Guide</h5>
                            <p class="text-muted small mb-2" style="font-size: 14px;">By Early Learning Institute</p>
                            <p class="text-muted mb-3" style="font-size: 14px;">Essential strategies and techniques for
                                early intervention in child development.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-download me-1"></i> 2.5k</span>
                                    <span class="text-muted small ms-3"><i class="fa fa-star me-1"></i> 4.9</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Resource Card 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding: 0;">
                        <div class="resource-img position-relative">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHRlYWNoaW5nfGVufDB8fDB8fHww"
                                alt="Resource 3" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                            <div class="resource-type position-absolute top-0 end-0 bg-info text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">Guide</div>
                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Teaching
                                Strategies Handbook</h5>
                            <p class="text-muted small mb-2" style="font-size: 14px;">By Education Experts</p>
                            <p class="text-muted mb-3" style="font-size: 14px;">Practical teaching strategies and
                                classroom management techniques.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-download me-1"></i> 3.1k</span>
                                    <span class="text-muted small ms-3"><i class="fa fa-star me-1"></i> 4.7</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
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
                <!-- Latest Resource Card 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding-top: 0px;">
                        <div class="resource-img">
                            <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?w=600&auto=format&fit=crop&q=60"
                                alt="Resource Cover" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="resource-info p-3">
                            <span class="badge bg-light text-primary mb-2" style="font-size: 12px;">Book</span>
                            <h5 class="mb-2" style="font-size: 16px; color: #333;">Healthy Living</h5>
                            <p class="text-muted mb-2" style="font-size: 13px;">By Dr. Michael Brown</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size: 12px;"><i class="far fa-clock me-1"></i> 2
                                    days ago</span>
                                <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Latest Resource Card 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding-top: 0px;">
                        <div class="resource-img">
                            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=600&auto=format&fit=crop&q=60"
                                alt="Resource Cover" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="resource-info p-3">
                            <span class="badge bg-light text-success mb-2" style="font-size: 12px;">PDF</span>
                            <h5 class="mb-2" style="font-size: 16px; color: #333;">Exercise Guide 2024</h5>
                            <p class="text-muted mb-2" style="font-size: 13px;">By Fitness Experts</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size: 12px;"><i class="far fa-clock me-1"></i> 3
                                    days ago</span>
                                <a href="#" class="btn btn-sm btn-outline-success">Download</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Latest Resource Card 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding-top: 0px;">
                        <div class="resource-img">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop&q=60"
                                alt="Resource Cover" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="resource-info p-3">
                            <span class="badge bg-light text-info mb-2" style="font-size: 12px;">Guide</span>
                            <h5 class="mb-2" style="font-size: 16px; color: #333;">Mental Health Basics</h5>
                            <p class="text-muted mb-2" style="font-size: 13px;">By Wellness Institute</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size: 12px;"><i class="far fa-clock me-1"></i> 4
                                    days ago</span>
                                <a href="#" class="btn btn-sm btn-outline-info">Read</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Latest Resource Card 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm h-100" style="padding-top: 0px;">
                        <div class="resource-img">
                            <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=600&auto=format&fit=crop&q=60"
                                alt="Resource Cover" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="resource-info p-3">
                            <span class="badge bg-light text-warning mb-2" style="font-size: 12px;">Video</span>
                            <h5 class="mb-2" style="font-size: 16px; color: #333;">Nutrition Workshop</h5>
                            <p class="text-muted mb-2" style="font-size: 13px;">By Nutrition Experts</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size: 12px;"><i class="far fa-clock me-1"></i> 5
                                    days ago</span>
                                <a href="#" class="btn btn-sm btn-outline-warning">Watch</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section py-5"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1500&q=80') center/cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h2
                        style="font-size: 28px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">
                        Share Your Knowledge</h2>
                    <div
                        style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                    <p class="lead mb-4" style="font-size: 18px; margin-top: 16px;">Have valuable resources to share?
                        Contribute to our growing collection of knowledge.</p>
                    <a href="#" class="btn btn-primary btn-lg px-4 py-2" style="font-size: 16px;">Submit
                        Resource</a>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Resource Card Styles */
        .resource-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .resource-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
        }

        .resource-img {
            position: relative;
            overflow: hidden;
        }

        .resource-img img {
            transition: transform 0.5s ease;
        }

        .resource-card:hover .resource-img img {
            transform: scale(1.05);
        }

        .resource-badge {
            z-index: 1;
        }

        .category-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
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

        /* Search Form Styles */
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

        /* Resource Meta Styles */
        .resource-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .resource-meta span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Button Styles */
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

        /* Badge Styles */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        /* Section Header Styles */
        .section-header {
            position: relative;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: #0066cc;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .search-form {
                margin-top: 1rem;
                margin-left: 0 !important;
                min-width: 100% !important;
            }

            .resource-card {
                margin-bottom: 1rem;
            }

            .category-card {
                margin-bottom: 1rem;
            }
        }
    </style>
@endsection
