@extends('frontend.layout.master_layout2')
@extends('frontend.include.top-header')

@push('head')
<!-- Font Awesome 6.5.2 CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-T2d1Q6Xo8XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section('main-content')
<!-- Banner Section with Search (copied from artical.blade.php) -->
<section class="container-fluid ps-0 pe-0" style="position: relative; background: url('https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=1500&q=80') repeat-x center center/cover; min-height: 150px;">
    <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;"></div>
    <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap" style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
        <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
            <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">Discover Our Products</h1>
            <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Explore our curated collection of health and wellness products</div>
        </div>
        <form class="d-flex flex-row align-items-center justify-content-end gap-2 flex-wrap w-auto" style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
            <div class="input-group flex-nowrap align-items-center" style="max-width: 280px; min-width: 180px; border-right: 1px solid #eee;">
                <span class="input-group-text bg-transparent border-0 pe-0" style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i class="fa fa-list-ul"></i></span>
                <input type="text" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="List Style" style="background: none; color: #222; height:40px; font-size: 14px;">
            </div>
            <div class="input-group flex-nowrap align-items-center" style="max-width: 200px; min-width: 150px; border-right: 1px solid #eee;">
                <span class="input-group-text bg-transparent border-0 pe-0" style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i class="fa fa-calendar"></i></span>
                <input type="date" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="Dates" style="background: none; color: #222; height:40px; font-size: 14px;">
            </div>
            <button class="btn btn-primary px-3 py-1 fw-bold" type="submit" style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
        </form>
    </div>
</section>

<!-- Featured Categories Section -->
<section class="featured-categories py-5">
    <div class="container">
        <div style="text-align: center; margin-bottom: 36px;">
            <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">Shop by Category</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
        </div>
        <div class="row g-4">
            <!-- Category Cards -->
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center">
                    <div class="category-img mb-3">
                        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3" alt="Supplements" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Supplements</h5>
                </div>
            </div>
            <!-- Category Card 2 -->
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center">
                    <div class="category-img mb-3">
                        <img src="https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?ixlib=rb-4.0.3" alt="Vitamins" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Vitamins</h5>
                </div>
            </div>
            <!-- Category Card 3 -->
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center">
                    <div class="category-img mb-3">
                        <img src="https://images.unsplash.com/photo-1596344084757-b83f2081da8b" alt="Herbs" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Herbs</h5>
                </div>
            </div>
            <!-- Category Card 4 -->
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center">
                    <div class="category-img mb-3">
                        <img src="https://images.unsplash.com/photo-1573461160327-b450ce3d8e7f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGVzc2VudGlhbCUyMG9pbHxlbnwwfHwwfHx8MA%3D%3D" alt="Essential Oils" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Essential Oils</h5>
                </div>
            </div>
            <!-- Category Card 5 -->
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center">
                    <div class="category-img mb-3">
                        <img src="https://plus.unsplash.com/premium_photo-1726729279950-224b83ae7a75?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Superfoods" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Superfoods</h5>
                </div>
            </div>
            <!-- Category Card 6 -->
            <div class="col-md-4 col-lg-2">
                <div class="category-card text-center">
                    <div class="category-img mb-3">
                        <img src="https://images.unsplash.com/photo-1535914254981-b5012eebbd15?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHdlbGxuZXNzfGVufDB8fDB8fHww" alt="Wellness" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Wellness</h5>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trending Products Section -->
<section class="trending-products py-5 bg-light">
    <div class="container">
        <div style="text-align: center; margin-bottom: 36px;">
            <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">Trending Products</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
        </div>
        <div class="row g-4">
            <!-- Product Cards -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card bg-white rounded-3 shadow-sm">
                    <div class="product-img position-relative">
                        <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8cHJvZHVjdHN8ZW58MHx8MHx8fDA%3D" alt="Organic Vitamin C" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                       
                    </div>
                    <div class="product-info p-3">
                        <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Organic Vitamin C</h5>
                        <p class="text-muted small mb-2" style="font-size: 14px;">Supports immune system</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price">
                                <span class="text-primary fw-bold" style="font-size: 16px;">₹999</span>
                                <small class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">₹1299</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Product Card 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card bg-white rounded-3 shadow-sm">
                    <div class="product-img position-relative">
                        <img src="https://images.unsplash.com/photo-1499096382193-ebb232527fee?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fHByb2R1Y3RzfGVufDB8fDB8fHww" alt="Omega-3 Fish Oil" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        
                    </div>
                    <div class="product-info p-3">
                        <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Omega-3 Fish Oil</h5>
                        <p class="text-muted small mb-2" style="font-size: 14px;">Heart health support</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price">
                                <span class="text-primary fw-bold" style="font-size: 16px;">₹1499</span>
                                <small class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">₹1999</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Product Card 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card bg-white rounded-3 shadow-sm">
                    <div class="product-img position-relative">
                        <img src="https://plus.unsplash.com/premium_photo-1661630984481-e29093921ff7?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjV8fHByb2R1Y3RzfGVufDB8fDB8fHww" alt="Probiotic Blend" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                       
                    </div>
                    <div class="product-info p-3">
                        <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Probiotic Blend</h5>
                        <p class="text-muted small mb-2" style="font-size: 14px;">Gut health support</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price">
                                <span class="text-primary fw-bold" style="font-size: 16px;">₹799</span>
                                <small class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">₹999</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Product Card 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card bg-white rounded-3 shadow-sm">
                    <div class="product-img position-relative">
                        <img src="https://images.unsplash.com/photo-1617858123189-b26eb62d8eb4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MzZ8fHByb2R1Y3RzfGVufDB8fDB8fHww" alt="Vitamin D3" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                        
                    </div>
                    <div class="product-info p-3">
                        <h5 class="mb-2" style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">Vitamin D3</h5>
                        <p class="text-muted small mb-2" style="font-size: 14px;">Bone health support</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price">
                                <span class="text-primary fw-bold" style="font-size: 16px;">₹699</span>
                                <small class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">₹899</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Intervention Section -->
<section class="intervention-section py-5">
    <div class="container">
        <div style="text-align: center; margin-bottom: 36px;">
            <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">Shop by Categories</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="intervention-card bg-white rounded-3 shadow-sm p-4 text-center">
                    <div class="intervention-icon mb-3">
                        <i class="fa fa-heartbeat fa-3x text-primary"></i>
                    </div>
                    <h4 style="font-family: 'Poppins', Arial, sans-serif; font-size: 18px; color: #333; font-weight:600;">Heart Health</h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">Support your cardiovascular system</p>
                    <a href="/shop-by-intervention" class="btn btn-outline-primary mt-3">Shop Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="intervention-card bg-white rounded-3 shadow-sm p-4 text-center">
                    <div class="intervention-icon mb-3">
                        <i class="fa fa-lightbulb-o fa-3x text-primary"></i>
                    </div>
                    <h4 style="font-family: 'Poppins', Arial, sans-serif; font-size: 18px; color: #333; font-weight:600;">Brain Health</h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">Enhance cognitive function</p>
                    <a href="/shop-by-intervention" class="btn btn-outline-primary mt-3">Shop Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="intervention-card bg-white rounded-3 shadow-sm p-4 text-center">
                    <div class="intervention-icon mb-3">
                        <i class="fa fa-hand-grab-o fa-3x text-primary"></i>
                    </div>
                    <h4 style="font-family: 'Poppins', Arial, sans-serif; font-size: 18px; color: #333; font-weight:600;">Bone Health</h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">Strengthen your skeletal system</p>
                    <a href="/shop-by-intervention" class="btn btn-outline-primary mt-3">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{--
<!-- Start Shop by Intervention Areas Section (EXACT COPY from homepage2.blade.php) -->
<div class="intervention-areas-section">
    <div class="container-fluid">
        <div class="section-header">
            <h2>Shop by Intervention Areas</h2>
            <div class="slider-nav">
                <button class="prev-arrow" aria-label="Previous slide">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="next-arrow" aria-label="Next slide">
                    <i class="fa fa-chevron-right"></i>
                </button>
            </div>
        </div>
        <div class="intervention-slider">
            <div class="slide">
                <div class="intervention-card">
                    <img src="{{ asset('assets/images/interventions/concentration-focus.png') }}" alt="Body Socks">
                    <h3>Concentration & Focus</h3>
                    <a href="#" class="view-more">View More</a>
                </div>
            </div>
            <div class="slide">
                <div class="intervention-card">
                    <img src="{{ asset('assets/images/interventions/object-recognition.png') }}" alt="Turtle Toy">
                    <h3>Object Recognition</h3>
                    <a href="#" class="view-more">View More</a>
                </div>
            </div>
            <div class="slide">
                <div class="intervention-card">
                    <img src="{{ asset('assets/images/interventions/sorting.png') }}" alt="Color Cards">
                    <h3>Sorting</h3>
                    <a href="#" class="view-more">View More</a>
                </div>
            </div>
            <div class="slide">
                <div class="intervention-card">
                    <img src="{{ asset('assets/images/interventions/counting.png') }}" alt="Weighted Vest">
                    <h3>Counting</h3>
                    <a href="#" class="view-more">View More</a>
                </div>
            </div>
            <div class="slide">
                <div class="intervention-card">
                    <img src="{{ asset('assets/images/interventions/visual-simulation.png') }}" alt="Soft Gym">
                    <h3>Visual Simulation</h3>
                    <a href="#" class="view-more">View More</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Shop by Intervention Areas Section -->
--}}

<!-- Special Offers Section -->
<section class="special-offers py-5">
    <div class="container">
        <div style="text-align: center; margin-bottom: 36px;">
            <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">Special Offers</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                    <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3" style="font-size: 14px;">-20%</div>
                    <div class="offer-img">
                        <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8cHJvZHVjdHN8ZW58MHx8MHx8fDA%3D" alt="Special Offer 1" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                        <h4 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">Organic Vitamin C</h4>
                        <p class="text-muted mb-2" style="font-size: 14px;">Boost your immune system naturally</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <div>
                                <span class="text-danger fw-bold" style="font-size: 18px;">$24.99</span>
                                <span class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">$29.99</span>
                            </div>
                            <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                    <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3" style="font-size: 14px;">-15%</div>
                    <div class="offer-img">
                        <img src="https://images.unsplash.com/photo-1499096382193-ebb232527fee?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fHByb2R1Y3RzfGVufDB8fDB8fHww" alt="Special Offer 2" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                        <h4 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">Omega-3 Fish Oil</h4>
                        <p class="text-muted mb-2" style="font-size: 14px;">Essential fatty acids for heart health</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <div>
                                <span class="text-danger fw-bold" style="font-size: 18px;">$34.99</span>
                                <span class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">$39.99</span>
                            </div>
                            <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                    <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3" style="font-size: 14px;">-25%</div>
                    <div class="offer-img">
                        <img src="https://plus.unsplash.com/premium_photo-1661630984481-e29093921ff7?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjV8fHByb2R1Y3RzfGVufDB8fDB8fHww" alt="Special Offer 3" class="img-fluid rounded-top" style="height: 200px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                        <h4 style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">Probiotic Blend</h4>
                        <p class="text-muted mb-2" style="font-size: 14px;">Support your gut health naturally</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <div>
                                <span class="text-danger fw-bold" style="font-size: 18px;">$29.99</span>
                                <span class="text-muted text-decoration-line-through ms-2" style="font-size: 14px;">$39.99</span>
                            </div>
                            <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Custom Styles */
.search-banner-box {
    max-width: 650px !important;
    min-width: 600px;
    background: #fff !important;
    border-radius: 9px;
    padding: 0.2rem 0.5rem;
    box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10);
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

.category-card {
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
}

.product-card {
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
}

.wishlist-btn {
    cursor: pointer;
    color: #fff;
    background: rgba(0,0,0,0.1);
    border-radius: 50%;
    transition: all 0.3s ease;
}

.wishlist-btn:hover {
    background: rgba(0,0,0,0.2);
}

.intervention-card {
    transition: transform 0.3s ease;
}

.intervention-card:hover {
    transform: translateY(-5px);
}

.offer-badge {
    z-index: 1;
}

.newsletter-form .form-control {
    border-radius: 30px 0 0 30px;
    padding: 12px 20px;
}

.newsletter-form .btn {
    border-radius: 0 30px 30px 0;
    padding: 12px 30px;
}

.offer-info h4 {
    margin-top: 38px !important;
}

@media (max-width: 768px) {
    .category-img img {
        width: 100px;
        height: 100px;
    }
}

.intervention-areas-section {
    padding: 25px 0;
    background: #fff;
}
.section-header {
    margin-bottom: 15px;
    padding-left: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.section-header h2 {
    font-size: 22px;
    font-weight: 600;
    color: #333;
    position: relative;
    display: inline-block;
    margin: 0;
    padding-bottom: 8px;
}
.section-header h2:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 2px;
    background: #0066cc;
}
.section-header .slider-nav {
    display: flex;
    gap: 10px;
    padding-right: 15px;
}
.slider-nav button {
    width: 28px;
    height: 28px;
    font-size: 14px;
    border-radius: 50%;
    padding: 0;
    background: #0066cc;
    color: #fff;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}
.slider-nav button:hover {
    background: #0052a3;
}
.slider-nav button i {
    font-size: 14px;
}
.intervention-slider {
    padding: 0;
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
}
.slide {
    min-width: 300px;
    margin-right: 10px;
}
.intervention-card {
    margin: 10px 0;
    padding: 24px 18px;
    text-align: left;
    transition: all 0.3s ease;
    border: 1px solid #b7b5b5;
    border-radius: 5px;
    background: #fff;
}
.intervention-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.intervention-card img {
    width: 100%;
    height: 120px;
    object-fit: contain;
    margin-bottom: 12px;
    border-radius: 5px;
}
.intervention-card h3 {
    font-size: 13px;
    color: #333;
    margin: 0 0 8px 0;
    line-height: 1.4;
    height: 40px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    font-weight: 500;
}
.intervention-card .view-more {
    display: inline-block;
    color: #0066cc;
    text-decoration: none;
    font-weight: 500;
    font-size: 12px;
    padding: 5px 0;
    position: relative;
}
.intervention-card .view-more:after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 0;
    width: 100%;
    height: 1px;
    background: #0066cc;
    transform: scaleX(0);
    transition: transform 0.3s ease;
}
.intervention-card .view-more:hover:after {
    transform: scaleX(1);
}
</style>
@endsection

@section('script')
@endsection 