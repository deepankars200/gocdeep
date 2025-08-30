@extends('frontend.layout.master_layout2')
@extends('frontend.include.top-header')

@push('head')
    <!-- Font Awesome 6.5.2 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-T2d1Q6X0XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section('main-content')
<div class="products-page">
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100vw; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1559666126-84f389727b9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                </div>
                
                <!-- Static Banner Content Outside Slides -->
                <div class="banner-content">
                    <h1>Discover Premium Products</h1>
                    <p>Explore our curated collection of high-quality products designed to support your needs and enhance your lifestyle.</p>
                    
                    <!-- Left-aligned Search Box -->
                    <div class="banner-search-container" style="margin-top: 18px;">
                        <form class="banner-search-form" action="#" method="GET" style="max-width: 500px;">
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control banner-search-input" 
                                       placeholder="Search for products..."
                                       aria-label="Search products"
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

    <!-- Featured Categories Section -->
    <section id="featured-categories" class="featured-categories py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="section-header">
                    <h2>Shop by Category</h2>
                </div>
                <a href="#" class="show-all-link">
                    Show All <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-5 justify-content-center">
                @forelse ($categories as $item)
                    <div class="col-4 col-md-6 col-lg-2-4">
                        <div class="category-card text-center">
                            <div class="category-img-wrapper mb-3">
                                <img src="{{ asset('assets/category_image') }}/{{ $item->category_thumbnail }}"
                                    alt="{{ $item->category_name }}" class="img-fluid rounded-circle category-image">
                            </div>
                            <h5 class="category-title">
                                {{ $item->category_name }}
                            </h5>
                        </div>
                    </div>
                @empty
                    <!-- Category Cards -->
                    <div class="col-4 col-md-6 col-lg-2-4">
                        <div class="category-card text-center">
                            <div class="category-img-wrapper mb-3">
                                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3"
                                    alt="Supplements" class="img-fluid rounded-circle category-image">
                            </div>
                            <h5 class="category-title">Supplements</h5>
                        </div>
                    </div>
                    <!-- Category Card 2 -->
                    <div class="col-4 col-md-6 col-lg-2-4">
                        <div class="category-card text-center">
                            <div class="category-img-wrapper mb-3">
                                <img src="https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?ixlib=rb-4.0.3"
                                    alt="Vitamins" class="img-fluid rounded-circle category-image">
                            </div>
                            <h5 class="category-title">Vitamins</h5>
                        </div>
                    </div>
                    <!-- Category Card 3 -->
                    <div class="col-4 col-md-6 col-lg-2-4">
                        <div class="category-card text-center">
                            <div class="category-img-wrapper mb-3">
                                <img src="https://images.unsplash.com/photo-1596344084757-b83f2081da8b" alt="Herbs"
                                    class="img-fluid rounded-circle category-image">
                            </div>
                            <h5 class="category-title">Herbs</h5>
                        </div>
                    </div>
                    <!-- Category Card 4 -->
                    <div class="col-6 col-md-6 col-lg-2-4 offset-3 offset-md-0">
                        <div class="category-card text-center">
                            <div class="category-img-wrapper mb-3">
                                <img src="https://images.unsplash.com/photo-1573461160327-b450ce3d8e7f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGVzc2VudGlhbCUyMG9pbHxlbnwwfHwwfHx8MA%3D%3D"
                                    alt="Essential Oils" class="img-fluid rounded-circle category-image">
                            </div>
                            <h5 class="category-title">Essential Oils</h5>
                        </div>
                    </div>
                    <!-- Category Card 5 -->
                    <div class="col-6 col-md-6 col-lg-2-4">
                        <div class="category-card text-center">
                            <div class="category-img-wrapper mb-3">
                                <img src="https://plus.unsplash.com/premium_photo-1726729279950-224b83ae7a75?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                    alt="Superfoods" class="img-fluid rounded-circle category-image">
                            </div>
                            <h5 class="category-title">Superfoods</h5>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Shop by Intervention Areas Section -->
    <section id="intervention-areas" class="intervention-areas py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="section-header">
                    <h2>Shop by Intervention Areas</h2>
                </div>
                <a href="#" class="show-all-link">
                    Show All <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                @forelse ($intervention ?? [] as $item)
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="intervention-card">
                            <div class="resource-img position-relative mb-2">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="{{ asset('assets/intervention_image') }}/{{ $item->intervention_thumbnail }}"
                                        alt="{{ $item->intervention_name }}" style="max-width: 150px;">
                                </div>
                            </div>
                            <h3>{{ strlen($item->intervention_name) > 23 ? substr($item->intervention_name, 0, 22) : $item->intervention_name }}</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                @empty
                    <!-- Intervention Card 1 -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="intervention-card">
                            <div class="resource-img position-relative mb-2">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3"
                                        alt="Concentration & Focus" style="max-width: 150px;">
                                </div>
                            </div>
                            <h3>Concentration & Focus</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <!-- Intervention Card 2 -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="intervention-card">
                            <div class="resource-img position-relative mb-2">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?ixlib=rb-4.0.3"
                                        alt="Object Recognition" style="max-width: 150px;">
                                </div>
                            </div>
                            <h3>Object Recognition</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <!-- Intervention Card 3 -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="intervention-card">
                            <div class="resource-img position-relative mb-2">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="https://images.unsplash.com/photo-1596344084757-b83f2081da8b"
                                        alt="Sorting" style="max-width: 150px;">
                                </div>
                            </div>
                            <h3>Sorting</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                    <!-- Intervention Card 4 -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="intervention-card">
                            <div class="resource-img position-relative mb-2">
                                <div class="d-flex justify-content-center align-items-center"
                                    style="height: 250px; width: 100%; background-color:#eef9fd;">
                                    <img src="https://images.unsplash.com/photo-1573461160327-b450ce3d8e7f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGVzc2VudGlhbCUyMG9pbHxlbnwwfHwwfHx8MA%3D%3D"
                                        alt="Counting" style="max-width: 150px;">
                                </div>
                            </div>
                            <h3>Counting</h3>
                            <a href="#" class="view-more">View More</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="trending-products" class="trending-products py-5 bg-light">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Trending Products</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="row g-4">
                @forelse ($trendingProduct as $item)
                    @php

                    @endphp
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="product-card bg-white rounded-3 shadow-sm">
                            <div class="product-img position-relative">
                                @if ($item->galleries[0]->image_name == '' || $item->galleries[0]->image_name == null)
                                   <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                        alt="Organic Vitamin C" class="img-fluid rounded-top"
                                        style="height: 200px; width: 100%; object-fit: cover;"></a>
                                @else
                                    <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img src="{{ asset('assets/product_image') }}/{{ $item->galleries[0]->image_name }}"
                                        alt="Organic Vitamin C" class="img-fluid rounded-top"
                                        style="height: 200px; width: 100%; object-fit: cover;"></a>
                                @endif

                            </div>
                            <div class="product-info p-3">
                                <h5 class="mb-2"
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                    {{ strlen($item->prod_name) > 16 ? substr($item->prod_name, 0, 15) : $item->prod_name }}
                                </h5>
                                <p class="text-muted small mb-2" style="font-size: 14px;">{{ $item->brand->brand_name }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span class="text-primary fw-bold"
                                            style="font-size: 16px;">₹{{ $item->our_price }}</span>
                                        <small class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">₹{{ $item->product_mrp }}</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to
                                        Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="product-card bg-white rounded-3 shadow-sm">
                            <div class="product-img position-relative">
                                <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8cHJvZHVjdHN8ZW58MHx8MHx8fDA%3D"
                                    alt="Organic Vitamin C" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">

                            </div>
                            <div class="product-info p-3">
                                <h5 class="mb-2"
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                    Organic
                                    Vitamin C</h5>
                                <p class="text-muted small mb-2" style="font-size: 14px;">Supports immune system</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span class="text-primary fw-bold" style="font-size: 16px;">₹999</span>
                                        <small class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">₹1299</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to
                                        Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="product-card bg-white rounded-3 shadow-sm">
                            <div class="product-img position-relative">
                                <img src="https://images.unsplash.com/photo-1499096382193-ebb232527fee?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fHByb2R1Y3RzfGVufDB8fDB8fHww"
                                    alt="Omega-3 Fish Oil" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">

                            </div>
                            <div class="product-info p-3">
                                <h5 class="mb-2"
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                    Omega-3
                                    Fish Oil</h5>
                                <p class="text-muted small mb-2" style="font-size: 14px;">Heart health support</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span class="text-primary fw-bold" style="font-size: 16px;">₹1499</span>
                                        <small class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">₹1999</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to
                                        Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="product-card bg-white rounded-3 shadow-sm">
                            <div class="product-img position-relative">
                                <img src="https://plus.unsplash.com/premium_photo-1661630984481-e29093921ff7?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjV8fHByb2R1Y3RzfGVufDB8fDB8fHww"
                                    alt="Probiotic Blend" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">

                            </div>
                            <div class="product-info p-3">
                                <h5 class="mb-2"
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                    Probiotic
                                    Blend</h5>
                                <p class="text-muted small mb-2" style="font-size: 14px;">Gut health support</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span class="text-primary fw-bold" style="font-size: 16px;">₹799</span>
                                        <small class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">₹999</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to
                                        Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="product-card bg-white rounded-3 shadow-sm">
                            <div class="product-img position-relative">
                                <img src="https://images.unsplash.com/photo-1617858123189-b26eb62d8eb4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MzZ8fHByb2R1Y3RzfGVufDB8fDB8fHww"
                                    alt="Vitamin D3" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">

                            </div>
                            <div class="product-info p-3">
                                <h5 class="mb-2"
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                    Vitamin D3
                                </h5>
                                <p class="text-muted small mb-2" style="font-size: 14px;">Bone health support</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span class="text-primary fw-bold" style="font-size: 16px;">₹699</span>
                                        <small class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">₹899</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" style="font-size: 14px;">Add to
                                        Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>





    <section id="special-offers" class="special-offers py-5">
        <div class="container">
            <div style="text-align: center; margin-bottom: 36px;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Special Offers</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
            <div class="row g-4">

                @forelse ($secondaryTrendingProduct as $item)
                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                            <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">
                                -{{ calculate_percentage($item->product_mrp, $item->our_price) }}%</div>
                            <div class="offer-img">
                                @if ($item->galleries[0]->image_name == '' || $item->galleries[0]->image_name == null)
                                    <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                        alt="Special Offer 1" class="img-fluid rounded-top"
                                        style="height: 200px; width: 100%; object-fit: cover;"></a>
                                @else
                                    <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img src="{{ asset('assets/product_image') }}/{{ $item->galleries[0]->image_name }}"
                                        alt="Special Offer 1" class="img-fluid rounded-top"
                                        style="height: 200px; width: 100%; object-fit: cover;"></a>
                                @endif
                            </div>
                            <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                                <h4
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">
                                    {{ strlen($item->prod_name) > 20 ? substr($item->prod_name, 0, 19) : $item->prod_name }}
                                </h4>
                                <p class="text-muted mb-2" style="font-size: 14px;">{!! strlen(strip_tags($item->prod_description)) > 25
                                    ? substr(strip_tags($item->prod_description), 0, 24)
                                    : strip_tags($item->prod_description) !!}</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="text-danger fw-bold"
                                            style="font-size: 18px;">${{ $item->our_price }}</span>
                                        <span class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">${{ $item->product_mrp }}</span>
                                    </div>
                                    <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                        <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                            <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">-20%</div>
                            <div class="offer-img">
                                <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8cHJvZHVjdHN8ZW58MHx8MHx8fDA%3D"
                                    alt="Special Offer 1" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">
                            </div>
                            <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                                <h4
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">
                                    Organic Vitamin C</h4>
                                <p class="text-muted mb-2" style="font-size: 14px;">Boost your immune system naturally</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="text-danger fw-bold" style="font-size: 18px;">$24.99</span>
                                        <span class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">$29.99</span>
                                    </div>
                                    <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                        <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                            <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">-15%</div>
                            <div class="offer-img">
                                <img src="https://images.unsplash.com/photo-1499096382193-ebb232527fee?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fHByb2R1Y3RzfGVufDB8fDB8fHww"
                                    alt="Special Offer 2" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">
                            </div>
                            <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                                <h4
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">
                                    Omega-3 Fish Oil</h4>
                                <p class="text-muted mb-2" style="font-size: 14px;">Essential fatty acids for heart health
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="text-danger fw-bold" style="font-size: 18px;">$34.99</span>
                                        <span class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">$39.99</span>
                                    </div>
                                    <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                        <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="offer-card bg-white rounded-3 shadow-sm position-relative">
                            <div class="offer-badge position-absolute top-0 end-0 bg-danger text-white px-3 py-1 rounded-bl-3"
                                style="font-size: 14px;">-25%</div>
                            <div class="offer-img">
                                <img src="https://plus.unsplash.com/premium_photo-1661630984481-e29093921ff7?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjV8fHByb2R1Y3RzfGVufDB8fDB8fHww"
                                    alt="Special Offer 3" class="img-fluid rounded-top"
                                    style="height: 200px; width: 100%; object-fit: cover;">
                            </div>
                            <div class="offer-info p-3 d-flex flex-column" style="height: 170px;">
                                <h4
                                    style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333; margin-top: 38px;">
                                    Probiotic Blend</h4>
                                <p class="text-muted mb-2" style="font-size: 14px;">Support your gut health naturally</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="text-danger fw-bold" style="font-size: 18px;">$29.99</span>
                                        <span class="text-muted text-decoration-line-through ms-2"
                                            style="font-size: 14px;">$39.99</span>
                                    </div>
                                    <button class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px; border-radius: 50%; padding: 0;">
                                        <i class="fa fa-shopping-cart" style="font-size: 16px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

<style>
/* Hero Banner Styles */
.hero-banner-section {
    position: relative;
    min-height: 500px;
    overflow: hidden;
}



.hero-slide {
    position: relative;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
    min-height: 500px;
    display: flex;
    align-items: center;
    width: 100%;
    height: 500px;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Black overlay with 50% opacity */
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
}

.hero-title {
    font-size: 2.5rem;
    line-height: 1.2;
    font-weight: 700;
    color: white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    animation: fadeInUp 1s ease-out;
}

.hero-subtitle {
    font-size: 1rem;
    color: white;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    animation: fadeInUp 1s ease-out 0.2s both;
}

/* Swiper Navigation Styles */
.hero-nav-next,
.hero-nav-prev {
    color: #fff !important;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.hero-nav-next:hover,
.hero-nav-prev:hover {
    background: rgba(255,255,255,0.3);
    transform: scale(1.1);
}

.hero-nav-next::after,
.hero-nav-prev::after {
    font-size: 20px;
    font-weight: bold;
}

/* Swiper Pagination Styles */
.hero-pagination {
    bottom: 30px !important;
}

.hero-pagination .swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background: rgba(255,255,255,0.5);
    opacity: 1;
    transition: all 0.3s ease;
}

.hero-pagination .swiper-pagination-bullet-active {
    background: #fff;
    transform: scale(1.2);
}

/* Hero Search Overlay Styles */
.hero-search-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: transparent;
    padding: 1rem 0;
    z-index: 3;
    /* Ensure visibility */
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.hero-search-container {
    text-align: center;
    margin-top: 20px;
}

.hero-search-form {
    margin-bottom: 0;
}

.hero-search-input {
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px 0 0 50px;
    padding: 0.75rem 1.25rem;
    font-size: 0.8rem !important;
    background: rgba(255, 255, 255, 0.9);
    color: #333 !important;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    font-weight: normal;
}

.hero-search-input::placeholder {
    color: #666;
    opacity: 1;
}

.hero-search-input:focus {
    background: rgba(255, 255, 255, 1);
    border-color: rgba(255, 255, 255, 0.6);
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    outline: none;
}

.hero-search-category {
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 0;
    padding: 0.75rem 1.25rem;
    font-size: 0.8rem !important;
    background: rgba(255, 255, 255, 0.9);
    color: #333 !important;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    font-weight: normal;
}

.hero-search-category:focus {
    background: rgba(255, 255, 255, 1);
    border-color: rgba(255, 255, 255, 0.6);
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    outline: none;
}

.hero-search-category option {
    background: #fff;
    color: #333;
}

.hero-search-btn {
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 0 50px 50px 0;
    padding: 0.75rem 1.5rem;
    font-size: 0.8rem !important;
    font-weight: normal;
    background: rgba(255, 255, 255, 0.9);
    color: #333 !important;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.hero-search-btn:hover {
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 1);
    border-color: rgba(255, 255, 255, 0.6);
    box-shadow: 0 0 25px rgba(255, 255, 255, 0.3);
    color: #333 !important;
}



/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 0.9rem;
    }
    
    .hero-search-container h3 {
        font-size: 1.5rem;
    }
    
    .hero-search-input,
    .hero-search-category,
    .hero-search-btn {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
    
    .hero-nav-next,
    .hero-nav-prev {
        width: 40px;
        height: 40px;
    }
    
    .hero-nav-next::after,
    .hero-nav-prev::after {
        font-size: 16px;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 1.5rem;
    }
    
    .hero-subtitle {
        font-size: 0.8rem;
    }
    
    .hero-search-overlay {
        padding: 2rem 0;
    }
}

/* Utility Classes */
.min-vh-60 {
    min-height: 60vh;
}

/* Featured Categories Section Styles */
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

/* Custom column for 5 items */
@media (min-width: 992px) {
    .col-lg-2-4 {
        flex: 0 0 20%;
        max-width: 20%;
    }
}

/* Intervention Areas Section Styles */
.intervention-areas {
    background: #fff;
}

.intervention-card {
    background: #fff;
    padding: 15px;
    text-align: left;
    transition: all 0.3s ease;
    border: 1px solid #b7b5b5;
    border-radius: 5px;
    height: 100%;
}

.intervention-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.intervention-card .resource-img {
    margin-bottom: 12px;
}

.intervention-card h3 {
    font-size: 13px;
    color: #333;
    margin: 0 0 10px 0;
    line-height: 1.4;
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

.show-all-link {
    color: #0066cc;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: all 0.3s ease;
    padding: 8px 16px;
    border-radius: 20px;
    border: 1px solid #0066cc;
}

.show-all-link:hover {
    background: #0066cc;
    color: white;
    text-decoration: none;
}

/* Category Card Styles */
.category-card {
    transition: all 0.3s ease;
    padding: 1rem;
    border-radius: 12px;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-img-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 1rem;
}

.category-image {
    width: 150px !important;
    height: 150px !important;
    object-fit: cover;
    border: 3px solid #f8f9fa;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border-radius: 50% !important;
}

.category-card:hover .category-image {
    border-color: #0066cc;
    box-shadow: 0 8px 25px rgba(0, 102, 204, 0.2);
}

.category-title {
    font-size: 16px;
    color: #333;
    font-weight: 500;
    margin: 0;
}

/* Product Card Styles */
.product-card {
    transition: box-shadow 0.2s;
}

.product-card:hover {
    box-shadow: 0 6px 24px 0 rgba(0,0,0,0.10);
    transform: translateY(-4px);
}

.offer-card {
    transition: all 0.3s ease;
}

.offer-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}



.intervention-card {
    transition: all 0.3s ease;
}

.intervention-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

/* Banner Slider Styles */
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
    background-size: cover;
    background-position: center;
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
    
    /* Category cards mobile adjustments */
    .category-image {
        width: 80px !important;
        height: 80px !important;
    }
    
    .category-title {
        font-size: 12px !important;
        margin-top: 8px;
    }
    
    .category-card {
        padding: 0.5rem !important;
        margin-bottom: 1rem;
    }
    
    /* Intervention cards mobile adjustments */
    .intervention-card {
        padding: 10px !important;
        font-size: 12px;
    }
    
    .intervention-card .resource-img > div {
        height: 150px !important;
    }
    
    .intervention-card .resource-img img {
        max-width: 80px !important;
    }
    
    .intervention-card h3 {
        font-size: 11px !important;
        line-height: 1.2;
        margin: 8px 0 6px 0 !important;
    }
    
    .intervention-card .view-more {
        font-size: 10px !important;
        padding: 3px 0;
    }
    
    /* Product cards mobile adjustments */
    .product-card {
        font-size: 12px;
    }
    
    .product-card .product-img img {
        height: 120px !important;
    }
    
    .product-card .product-info {
        padding: 8px !important;
    }
    
    .product-card h5 {
        font-size: 12px !important;
        margin-bottom: 4px !important;
        line-height: 1.2;
    }
    
    .product-card .text-muted {
        font-size: 10px !important;
        margin-bottom: 4px !important;
    }
    
    .product-card .price span {
        font-size: 12px !important;
    }
    
    .product-card .price small {
        font-size: 10px !important;
    }
    
    .product-card .btn {
        font-size: 10px !important;
        padding: 4px 8px !important;
    }
    
    /* Offer cards mobile adjustments */
    .offer-card .product-img img {
        height: 120px !important;
    }
    
    .offer-card .product-info {
        padding: 8px !important;
    }
    
    .offer-card h5 {
        font-size: 12px !important;
        margin-bottom: 4px !important;
    }
    
    .offer-card .text-muted {
        font-size: 10px !important;
    }
    
    .offer-card .price span {
        font-size: 12px !important;
    }
    
    .offer-card .price small {
        font-size: 10px !important;
    }
    
    .offer-card .btn {
        font-size: 10px !important;
        padding: 4px 8px !important;
    }
    
    .offer-badge {
        font-size: 10px !important;
        padding: 2px 6px !important;
    }
    
    /* Section headers mobile */
    .section-header h2 {
        font-size: 18px;
    }
    
    .show-all-link {
        font-size: 14px;
        padding: 6px 12px;
    }
    
    /* Container adjustments */
    .container {
        padding-left: 12px;
        padding-right: 12px;
    }
    
    /* Row spacing adjustments for mobile */
    .row.g-5 {
        --bs-gutter-x: 1rem;
        --bs-gutter-y: 1rem;
    }
    
    /* Banner section mobile height */
    .main-banner {
        height: 300px !important;
    }
    
    .banner-slider {
        height: 300px !important;
    }
    
    /* Header section mobile responsiveness */
    .d-flex.justify-content-between {
        flex-direction: row !important;
        align-items: center !important;
        gap: 10px;
    }
    
    .section-header h2 {
        margin-bottom: 0;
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
    
    .category-image {
        width: 60px !important;
        height: 60px !important;
    }
    
    .category-title {
        font-size: 11px !important;
    }
    
    .main-banner {
        height: 250px !important;
    }
    
    .banner-slider {
        height: 250px !important;
    }
    
    /* Intervention cards for very small screens */
    .intervention-card .resource-img > div {
        height: 120px !important;
    }
    
    .intervention-card .resource-img img {
        max-width: 60px !important;
    }
    
    .intervention-card h3 {
        font-size: 10px !important;
    }
    
    .intervention-card .view-more {
        font-size: 9px !important;
    }
    
    /* Product cards for very small screens */
    .product-card .product-img img {
        height: 100px !important;
    }
    
    .product-card h5 {
        font-size: 11px !important;
    }
    
    .product-card .text-muted {
        font-size: 9px !important;
    }
    
    .product-card .price span {
        font-size: 11px !important;
    }
    
    .product-card .price small {
        font-size: 9px !important;
    }
    
    .product-card .btn {
        font-size: 9px !important;
        padding: 3px 6px !important;
    }
    
    /* Offer cards for very small screens */
    .offer-card .product-img img {
        height: 100px !important;
    }
    
    .offer-card h5 {
        font-size: 11px !important;
    }
    
    .offer-card .text-muted {
        font-size: 9px !important;
    }
    
    .offer-card .price span {
        font-size: 11px !important;
    }
    
    .offer-card .price small {
        font-size: 9px !important;
    }
    
    .offer-card .btn {
        font-size: 9px !important;
        padding: 3px 6px !important;
    }
    
    .offer-badge {
        font-size: 9px !important;
        padding: 1px 4px !important;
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
    
    .category-image {
        width: 120px !important;
        height: 120px !important;
    }
    
    .category-title {
        font-size: 14px;
    }

}
</style>

@endsection
@section('script')
    <script>
        // Banner Slider Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.banner-slide');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach(slide => slide.classList.remove('active'));
                slides[index].classList.add('active');
                currentSlide = index;
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function startSlideshow() {
                slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }

            // Start the slideshow
            if (slides.length > 0) {
                startSlideshow();
            }
        });

        // Smooth scroll for anchor links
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
    </script>
@endsection
