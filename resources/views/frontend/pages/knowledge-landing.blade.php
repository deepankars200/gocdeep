@extends('frontend.layout.master_layout2')

@section('main-content')
<div class="knowledge-page">
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100%; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active"
                        style="background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;">
                        <div class="banner-content">
                            <h1>Expand Your Knowledge</h1>
                            <p>Discover comprehensive articles, daily insights, visual infographics, and curated lists to deepen your understanding of autism and special needs.</p>
                            <a href="#knowledge-sections" class="btn btn-light btn-sm banner-read-btn"
                                style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Explore Knowledge</a>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;">
                        <div class="banner-content">
                            <h1>Daily Learning</h1>
                            <p>Stay informed with our daily shorts, quick insights, and bite-sized knowledge that fits into your busy schedule.</p>
                            <a href="#daily-shorts" class="btn btn-light btn-sm banner-read-btn"
                                style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">View Daily Shorts</a>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;">
                        <div class="banner-content">
                            <h1>Visual Learning</h1>
                            <p>Explore our collection of infographics that make complex information easy to understand and share.</p>
                            <a href="#infographics" class="btn btn-light btn-sm banner-read-btn"
                                style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Browse Infographics</a>
                        </div>
                    </div>
                    <div class="banner-slide"
                        style="background-image: url('https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;">
                        <div class="banner-content">
                            <h1>Curated Lists</h1>
                            <p>Access our carefully curated listicles covering tips, resources, and practical guidance for everyday challenges.</p>
                            <a href="#listicles" class="btn btn-light btn-sm banner-read-btn"
                                style="margin-top: 18px; font-size: 0.98rem; padding: 4px 18px; font-weight: 500; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">Read Lists</a>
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

    <!-- Knowledge Stats Section -->
    <section class="knowledge-stats py-5 bg-light">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">
                        <h2 class="display-4 fw-bold text-primary mb-2">500+</h2>
                        <p class="text-muted mb-0">Articles Published</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">
                        <h2 class="display-4 fw-bold text-primary mb-2">1k+</h2>
                        <p class="text-muted mb-0">Daily Insights</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">
                        <h2 class="display-4 fw-bold text-primary mb-2">200+</h2>
                        <p class="text-muted mb-0">Infographics</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm h-100">
                        <h2 class="display-4 fw-bold text-primary mb-2">150+</h2>
                        <p class="text-muted mb-0">Helpful Lists</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Knowledge Categories Section -->
    <section id="knowledge-sections" class="knowledge-categories py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 mb-3">Knowledge Categories</h2>
                <p class="text-muted">Explore our comprehensive knowledge base across different formats</p>
            </div>
            
            <div class="row g-4">
                <!-- Articles Section -->
                <div class="col-lg-6 col-md-6">
                    <div class="knowledge-category-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="category-icon me-3 bg-primary bg-opacity-10 rounded-3 p-3">
                                <i class="fa fa-file-text fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Articles</h4>
                                <p class="text-muted mb-0">In-depth research and insights</p>
                            </div>
                        </div>
                        <p class="mb-3">Comprehensive articles covering autism research, therapy techniques, educational strategies, and family support resources.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">500+ articles available</small>
                            <a href="#articles" class="btn btn-outline-primary btn-sm">Browse Articles</a>
                        </div>
                    </div>
                </div>

                <!-- Daily Shorts Section -->
                <div class="col-lg-6 col-md-6">
                    <div class="knowledge-category-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="category-icon me-3 bg-success bg-opacity-10 rounded-3 p-3">
                                <i class="fa fa-clock fa-2x text-success"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Daily Shorts</h4>
                                <p class="text-muted mb-0">Quick daily insights</p>
                            </div>
                        </div>
                        <p class="mb-3">Bite-sized daily content with tips, motivation, and quick insights that you can read in under 2 minutes.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Updated daily</small>
                            <a href="#daily-shorts" class="btn btn-outline-success btn-sm">View Today's Short</a>
                        </div>
                    </div>
                </div>

                <!-- Infographics Section -->
                <div class="col-lg-6 col-md-6">
                    <div class="knowledge-category-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="category-icon me-3 bg-warning bg-opacity-10 rounded-3 p-3">
                                <i class="fa fa-bar-chart fa-2x text-warning"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Infographics</h4>
                                <p class="text-muted mb-0">Visual learning made easy</p>
                            </div>
                        </div>
                        <p class="mb-3">Visual representations of complex information, statistics, and step-by-step guides that are easy to understand and share.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">200+ infographics</small>
                            <a href="#infographics" class="btn btn-outline-warning btn-sm">Explore Graphics</a>
                        </div>
                    </div>
                </div>

                <!-- Listicles Section -->
                <div class="col-lg-6 col-md-6">
                    <div class="knowledge-category-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="category-icon me-3 bg-info bg-opacity-10 rounded-3 p-3">
                                <i class="fa fa-list fa-2x text-info"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Listicles</h4>
                                <p class="text-muted mb-0">Curated lists and guides</p>
                            </div>
                        </div>
                        <p class="mb-3">Carefully curated lists covering top resources, practical tips, recommended tools, and actionable advice.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">150+ helpful lists</small>
                            <a href="#listicles" class="btn btn-outline-info btn-sm">View Lists</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Articles Section -->
    <section id="articles" class="featured-articles py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end section-header mb-4">
                <div>
                    <h2 class="h3 mb-3">Featured Articles</h2>
                    <p class="text-muted">In-depth insights and research-backed content</p>
                </div>
                <a href="#" class="btn btn-outline-primary">View All Articles</a>
            </div>
            
            <div class="row g-4">
                <!-- Article Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="article-card bg-white rounded-4 shadow-sm h-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=600&q=80" 
                             class="card-img-top" alt="Article" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="badge bg-primary text-white">Research</span>
                                <span class="badge bg-light text-muted ms-1">5 min read</span>
                            </div>
                            <h5 class="card-title">Understanding Sensory Processing in Autism</h5>
                            <p class="card-text text-muted">Explore the latest research on sensory processing differences and practical strategies for support.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Dec 10, 2024</small>
                                <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Article Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="article-card bg-white rounded-4 shadow-sm h-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=600&q=80" 
                             class="card-img-top" alt="Article" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="badge bg-success text-white">Education</span>
                                <span class="badge bg-light text-muted ms-1">7 min read</span>
                            </div>
                            <h5 class="card-title">Inclusive Classroom Strategies</h5>
                            <p class="card-text text-muted">Proven methods for creating inclusive learning environments that benefit all students.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Dec 8, 2024</small>
                                <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Article Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="article-card bg-white rounded-4 shadow-sm h-100 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80" 
                             class="card-img-top" alt="Article" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="badge bg-warning text-dark">Family</span>
                                <span class="badge bg-light text-muted ms-1">4 min read</span>
                            </div>
                            <h5 class="card-title">Building Communication Skills at Home</h5>
                            <p class="card-text text-muted">Practical activities and techniques parents can use to support communication development.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Dec 5, 2024</small>
                                <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Daily Shorts Section -->
    <section id="daily-shorts" class="daily-shorts py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end section-header mb-4">
                <div>
                    <h2 class="h3 mb-3">Today's Daily Shorts</h2>
                    <p class="text-muted">Visual insights for your daily motivation</p>
                </div>
                <a href="#" class="btn btn-outline-success">View All Shorts</a>
            </div>
            
            <div class="row g-4">
                <!-- Daily Short 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="shorts-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative shorts-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="shorts-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=400&q=80" 
                                     alt="Daily Short" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Daily Short 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="shorts-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative shorts-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="shorts-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80" 
                                     alt="Daily Short" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Daily Short 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="shorts-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative shorts-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="shorts-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=400&q=80" 
                                     alt="Daily Short" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Daily Short 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="shorts-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative shorts-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="shorts-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=400&q=80" 
                                     alt="Daily Short" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Infographics Section -->
    <section id="infographics" class="infographics py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end section-header mb-4">
                <div>
                    <h2 class="h3 mb-3">Featured Infographics</h2>
                    <p class="text-muted">Visual insights and data at a glance</p>
                </div>
                <a href="#" class="btn btn-outline-warning">View All Graphics</a>
            </div>
            
            <div class="row g-4">
                <!-- Infographic 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="infographic-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative infographic-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="infographic-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=400&q=80" 
                                     alt="Infographic" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Infographic 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="infographic-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative infographic-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="infographic-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=400&q=80" 
                                     alt="Infographic" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Infographic 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="infographic-card bg-white rounded-3 shadow-sm overflow-hidden h-100">
                        <button type="button" class="btn border-0 shadow-none p-0 w-100 position-relative infographic-btn" 
                                style="border-radius: 0px !important;" title="Click to view">
                            <div class="position-relative">
                                <img class="infographic-img rounded-3 w-100" 
                                     src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=400&q=80" 
                                     alt="Infographic" style="height: 300px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 100%);">
                                </div>
                            </div>
                        </button>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <!-- Listicles Section -->
    <section id="listicles" class="listicles py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end section-header mb-4">
                <div>
                    <h2 class="h3 mb-3">Helpful Listicles</h2>
                    <p class="text-muted">Curated lists and practical guides</p>
                </div>
                <a href="#" class="btn btn-outline-info">View All Lists</a>
            </div>
            
            <div class="row g-4">
                <!-- Listicle 1 -->
                <div class="col-lg-6">
                    <div class="listicle-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex">
                            <div class="listicle-number bg-info text-white rounded-3 d-flex align-items-center justify-content-center me-3" 
                                 style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; flex-shrink: 0;">10</div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">Essential Apps for Autism Support</h5>
                                <p class="text-muted mb-3">Discover the top 10 mobile applications that can help with communication, learning, and daily routines.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Updated Dec 12, 2024</small>
                                    <a href="#" class="btn btn-sm btn-outline-info">Read List</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Listicle 2 -->
                <div class="col-lg-6">
                    <div class="listicle-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex">
                            <div class="listicle-number bg-success text-white rounded-3 d-flex align-items-center justify-content-center me-3" 
                                 style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; flex-shrink: 0;">15</div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">Calming Techniques for Meltdowns</h5>
                                <p class="text-muted mb-3">Practical strategies and techniques to help manage and prevent meltdowns in various situations.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Updated Dec 10, 2024</small>
                                    <a href="#" class="btn btn-sm btn-outline-success">Read List</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Listicle 3 -->
                <div class="col-lg-6">
                    <div class="listicle-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex">
                            <div class="listicle-number bg-primary text-white rounded-3 d-flex align-items-center justify-content-center me-3" 
                                 style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; flex-shrink: 0;">7</div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">Books Every Autism Parent Should Read</h5>
                                <p class="text-muted mb-3">Recommended reading list for parents, caregivers, and professionals working with autism.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Updated Dec 8, 2024</small>
                                    <a href="#" class="btn btn-sm btn-outline-primary">Read List</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Listicle 4 -->
                <div class="col-lg-6">
                    <div class="listicle-card bg-white rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex">
                            <div class="listicle-number bg-warning text-dark rounded-3 d-flex align-items-center justify-content-center me-3" 
                                 style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; flex-shrink: 0;">12</div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">Sensory-Friendly Activities at Home</h5>
                                <p class="text-muted mb-3">Creative and engaging activities you can do at home to support sensory development.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Updated Dec 6, 2024</small>
                                    <a href="#" class="btn btn-sm btn-outline-warning">Read List</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section py-5"
        style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1500&q=80') center/cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h2 class="h3 mb-3" style="color: #ffffff !important;">Stay Updated with New Knowledge</h2>
                    <p class="lead mb-4">Subscribe to receive the latest articles, daily insights, and curated content directly to your inbox.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="#" class="btn btn-primary btn-lg">Subscribe to Newsletter</a>
                        <a href="#" class="btn btn-outline-light btn-lg">Explore All Content</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

<style>
/* Knowledge Page Styles */
.knowledge-page {
    overflow-x: hidden;
}

/* Banner Styles (inherited from stories page) */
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

/* Stats Section */
.stat-card {
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

/* Knowledge Category Cards */
.knowledge-category-card {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
    border: 1px solid #e9ecef;
}

.knowledge-category-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.category-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Article Cards */
.article-card {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
    border: 1px solid #e9ecef;
}

.article-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

/* Daily Short Cards */
.shorts-card {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
    border: 1px solid #e9ecef;
}

.shorts-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.shorts-btn {
    transition: transform 0.2s ease;
}

.shorts-btn:hover {
    transform: scale(1.02);
}

.shorts-img {
    transition: transform 0.3s ease;
}

.shorts-card:hover .shorts-img {
    transform: scale(1.05);
}

/* Infographic Cards */
.infographic-card {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
    border: 1px solid #e9ecef;
}

.infographic-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.infographic-btn {
    transition: transform 0.2s ease;
}

.infographic-btn:hover {
    transform: scale(1.02);
}

.infographic-img {
    transition: transform 0.3s ease;
}

.infographic-card:hover .infographic-img {
    transform: scale(1.05);
}

/* Listicle Cards */
.listicle-card {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
    border: 1px solid #e9ecef;
}

.listicle-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

/* Banner Slider Styles */
.main-banner {
    overflow: hidden;
}

.banner-slider {
    position: relative;
}

.banner-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 1s ease-in-out;
}

.banner-slide.active {
    opacity: 1;
}

.banner-dots {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 3;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: background 0.3s ease;
}

.dot.active {
    background: rgba(255, 255, 255, 1);
}

/* Mobile Responsive */
@media (max-width: 768px) {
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

    .section-header {
        flex-direction: column;
        align-items: start !important;
        gap: 1rem;
    }

    .listicle-card .d-flex {
        flex-direction: column;
        text-align: center;
    }

    .listicle-number {
        margin-bottom: 1rem;
        margin-right: 0 !important;
        align-self: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Banner slider functionality
    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.dot');
    let currentSlide = 0;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    // Auto advance slides
    setInterval(nextSlide, 5000);

    // Dot click handlers
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
