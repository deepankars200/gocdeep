@extends('frontend.layout.master_layout')
@extends('frontend.include.top-header')

@section('main-content')
    <!-- slik  -->
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <!-- slik theme  -->
    <link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
    <!-- page info  -->
    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-info-rank">

                        <a href="index.php" class="primary-font text-decoration-none">Home</a>
                        <a class="primary-font text-decoration-none" href="#">{{ $product->brand_name }}</a>
                        <a class="primary-font text-decoration-none" href="#">{{ $product->prod_name }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- page end  -->
    <!-- product -inner  -->
    <section class="product-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sticky">
                        <div class="row align-items-center">
                            <div class="col-lg-2 goc-my-20 col-md-2 order-lg-0 order-md-0 order-1">
                                @php
                                    $get_product_images = get_product_images($product->product_id);

                                @endphp
                                <div class="slider thum-img slider-nav">
                                    @foreach ($get_product_images as $product_image)
                                        <div>
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <img class="img-fluid productGalleryCard br-6 c-pointer"
                                                    src="{{ asset('assets/product_image_thumbnails')}}/{{ $product_image->image_name }}"
                                                    alt="">
                                                {{-- <img class="large-thumbnail-style"
                                                    src="{{ productAdminInfo()['app_domain'] }}assets/product_image_thumbnails/{{ $product_image->image_name }}"
                                                    alt=""> --}}
                                            </a>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                            <div class="col-lg-10 col-md-10">
                                <div class="position-relative">
                                    <div class="slider main-product-img slider-for" id="imgContainer">
                                        @foreach ($get_product_images as $product_image)
                                            <div class="img-zoom">
                                                <img class="img-fluid"
                                                    src="{{ asset('assets/product_image')}}/{{ $product_image->image_name }}"
                                                    alt="">
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="Product-share d-flex align-items-center">
                                        <div>
                                            <span
                                                class="font-14 primary-font me-1 color-paragraph share-p text-uppercase">Share</span>
                                        </div>
                                        <div>
                                            <span class="share-open"><i class="fa-solid fa-share-nodes"></i></span>
                                        </div>
                                        <div>
                                            <span class="share-open"><i class="fa-regular fa-heart"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row py-2 py-lg-3  mb-2 mb-lg-0">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-10 offset-lg-2 text-center">
                                        <div class="button_wrap mb-sm-24">
                                            <div class="row">
                                                <div class="col-lg-6 mb-sm-16">
                                                    <button type="button" class="product-cart-btn goc-w-100"
                                                        data-bs-toggle="offcanvas" data-bs-target=".cart-offcanvas"><span
                                                            class="me-3"><i
                                                                class="fa-solid fa-cart-shopping"></i></span>Add to
                                                        cart</button>
                                                </div>
                                                <div class="col-lg-6">
                                                    <button type="button" class="product-buy-btn goc-w-100"><span
                                                            class="me-3"><i
                                                                class="fa-solid fa-bag-shopping"></i></span>Buy
                                                        Now</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-4">
                    <div>
                        <div>
                            <h1 class="product-inner-product-name" {{ $product->prod_name }}>
                                {{ substr($product->prod_name, 0, 40) }}</h1>
                            <div class="bm-primary mb-20 align-items-baseline d-lg-flex">
                                <p class="fs-14 mb-0 primary-font color-paragraph"><span class="color-tomato">Brand:
                                    </span> {{ $product->brand_name }}</p>
                                <div class="ms-lg-4">
                                    {{-- <span class="modal-star fs-14 bg-green">0 ★</span> --}}
                                    <span class="modal-review-name  d-inline-block ms-2">0
                                        Ratings&nbsp; &amp;
                                        &nbsp;0 Reviews</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            @php
                                $get_product_bullets = get_product_bullets($product->product_id);
                            @endphp
                            <ul class="product-inner-page-list list-unstyled">
                                @foreach ($get_product_bullets as $bullet)
                                    <li>{{ $bullet->bullet_point }}</li>
                                @endforeach
                            </ul>

                        </div>
                        <div class="product-page-price-section">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="d-flex">
                                        <div>
                                            <div class="price">
                                                <span class="mrp d-inline-block me-2">MRP</span>
                                                <span class="old-price me-1">₹{{ $product->product_mrp }}</span>
                                                <span class="new-price">₹{{ $product->our_price }}</span>
                                            </div>
                                            <div>
                                                <span class="fs-13 primary-font d-inline-block me-2">(Inclusive of All
                                                    Taxes)</span>
                                            </div>
                                            <div>
                                                <span class="fs-14 primary-font color-tomato d-inline-block me-2">Only
                                                    Few
                                                    Items
                                                    Left In Stock</span>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <p class="fs-14 discount-bg primary-font">
                                                {{ calculate_percentage($product->product_mrp, $product->our_price) }}%
                                                <br>
                                                Off</p>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex justify-content-lg-end where-to-buy-img">
                                        @php
                                            $get_product_badge = get_product_badge($product->badge_id);
                                        @endphp
                                        @foreach ($get_product_badge as $badge)
                                            <div class="me-3">
                                                <img src="{{ asset('assets/badge_image_thumbnails')}}/{{ $badge->badge_thumbnail }}"
                                                    alt="img" title="img">
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-product">
                            <div class="row">
                                <div class="col-lg-12">
                                    <span class="d-block primary-font font-600 fs-14">Related Intervention</span>
                                </div>
                            </div>
                            <!-- rc product-card  -->
                            <div class="row mt-3 rc-product-card">
                                @php
                                    $get_product_intervention = get_product_intervention($product->intervention_id);
                                @endphp
                                @foreach ($get_product_intervention as $intervention)
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-4">
                                        <a href="#"> <img src="{{ asset('assets/intervention_image_thumbnails')}}/{{ $intervention->intervention_thumbnail }}" alt="img" class="img-fluid"></a>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                        <!-- where to buy start -->

                        <!-- where to buy end -->
                        <!-- check-pin start  -->
                        <div>
                            <div class="row align-items-center">
                                <div class="col-lg-2 col-md-3 col-sm-3 col-3">
                                    <span class="d-block primary-font font-600 col-fade fs-14">Delivery</span>
                                </div>
                                <div class="col-lg-5 col-md-9 col-sm-9 col-9">
                                    <div class="position-relative">
                                        <span class="del-location"><i class="fa-solid fa-location-dot"></i></span>
                                        <input type="text" class="goc-del-input" placeholder="Enter Delivery Pincode">
                                        <span class="check fs-14">Check</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-5 offset-md-3 offset-sm-3 offset-3 offset-lg-2">
                                    <p class="mb-0 ex-del">Delivery in 2 Days, Wednesday</p>
                                    <span class="order-time">if ordered before 3:10 PM</span>
                                </div>
                            </div>
                        </div>

                        @if ($product->product_type == 'Variant')
                            @if ($product->text_input == 'Yes')
                                <div class="row align-items-center mt-3">
                                    <div class="col-lg-2 col-md-3 col-sm-3 col-3">
                                        <span class="d-block primary-font font-600 col-fade fs-14">Text input</span>
                                    </div>
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-9">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="inputBox">
                                                    <input type="text" placeholder=" " id="msgOn"
                                                        class="epic-input" id="msgOnCake" maxlength="25">
                                                    <span>Message on T-Shirt </span>
                                                    <article class="goc-text-countdown" id="msgCountDown">
                                                        25
                                                    </article>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            {{-- For Style  --}}
                            @php
                                $get_product_style = get_product_style($product->product_id);
                                $style_count = 1;
                                $count_remaining = 0;
                            @endphp
                            @if (count($get_product_style) > 0)
                                <div class="my-4">
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <span class="d-block primary-font col-fade font-600 fs-14">Color</span>
                                        </div>
                                        <div class="col-lg-10">
                                            <div>
                                                <div class="product-color-choice-img">
                                                    <div class="">
                                                        <div class="d-flex flex-wrap align-items-center">
                                                            @foreach ($get_product_style as $style)
                                                                @if ($style_count <= 4)
                                                                    <div class="color-choice-container">
                                                                        <input type="radio" class="product-color-img"
                                                                            name="color-img" id="one"
                                                                            checked="true">
                                                                        <label for="one">
                                                                            <img src="{{ asset('assets/style_image_thumbnails')}}/{{ $style->style_images }}"
                                                                                class="img-fluid" alt="img"
                                                                                title="img">
                                                                        </label>
                                                                    </div>
                                                                @else
                                                                    @php
                                                                        $count_remaining++;
                                                                    @endphp
                                                                @endif
                                                                @php
                                                                    $style_count++;
                                                                @endphp
                                                            @endforeach
                                                            @if ($count_remaining != 0)
                                                                @php
                                                                    $add_more_count = 1;
                                                                @endphp
                                                                <div class="color-choice-container">
                                                                    <span class="more-anchor" id="moreProductColorImg">+
                                                                        {{ $count_remaining }}
                                                                        more</span>
                                                                </div>
                                                                <div class="hide-product-color-choice-img mt-3">
                                                                    <div class="d-flex flex-wrap">
                                                                        @foreach ($get_product_style as $style)
                                                                            @if ($add_more_count > 4)
                                                                                <div class="color-choice-container">
                                                                                    <input type="radio"
                                                                                        class="product-color-img"
                                                                                        name="color-img" id="one"
                                                                                        checked="true">
                                                                                    <label for="one">
                                                                                        <img src="{{ asset('assets/style_image_thumbnails')}}/{{ $style->style_images }}"
                                                                                            class="img-fluid"
                                                                                            alt="img" title="img">
                                                                                    </label>
                                                                                </div>
                                                                            @else
                                                                            @endif
                                                                            @php
                                                                                $add_more_count++;
                                                                            @endphp
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- For Color  --}}
                            @if ($product->color_id != null || $product->color_id != '' || $product->color_id != 0)
                                @php
                                    $get_product_variant_color = get_product_variant_color($product->color_id);
                                @endphp
                                <div>
                                    <div class="row my-4">
                                        <div class="col-lg-2">
                                            <span class="d-block col-fade primary-font font-600 fs-14">Color</span>
                                        </div>

                                        @php
                                            $color_shape = 'Circle';
                                        @endphp
                                        <div class="col-lg-10">
                                            @if ($product->color_shape == 'Circle')
                                                @php
                                                    $color_shape = 'circle-avatar';
                                                @endphp
                                            @elseif ($product->color_shape == 'Triangle')
                                                @php
                                                    $color_shape = 'triangle-avatar';
                                                @endphp
                                            @elseif ($product->color_shape == 'Square')
                                                @php
                                                    $color_shape = 'square-avatar';
                                                @endphp
                                            @elseif ($product->color_shape == 'Hexagon')
                                                @php
                                                    $color_shape = 'hexagon-avatar';
                                                @endphp
                                            @endif
                                            <div class="">
                                                @foreach ($get_product_variant_color as $color)
                                                    <div class="{{ $color_shape }} d-flex"
                                                        style="background-color: {{ $color->color_code }};">
                                                        <div class="color-choice-container">
                                                            <label for="pcone" title="{{ $color->color_name }}">
                                                                <span
                                                                    style="background-color: {{ $color->color_code }};"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- For Size  --}}
                            @if ($product->size_id != null || $product->size_id != '')
                                @php
                                    $explode_size = explode(',', $product->size_id);
                                @endphp
                                <div class="mt-4">
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <span class="d-block col-fade primary-font font-600 fs-14">Size</span>
                                        </div>
                                        <div class="col-lg-10">
                                            <div class="d-flex product-size-container">
                                                <div class="">
                                                    @foreach ($explode_size as $size)
                                                        <span
                                                            class="product-size-card size-active">{{ $size }}</span>
                                                    @endforeach
                                                    {{-- <span class="product-size-card size-out-of-stoke">M</span> --}}
                                                    {{-- @php
                                                        $check_if_size_chart = check_if_size_chart($product->product_id);
                                                    @endphp --}}
                                                    {{-- <span class="more-anchor" data-bs-toggle="modal" data-bs-target="#sizeChart">Size Chart <img src="{{ asset('img/scale.svg') }}" class="img-fluid ms-1">
                                                    </span> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @php
                                $get_product_custom = get_product_custom($product->product_id);
                            @endphp
                            @if (count($get_product_custom) > 0)
                                @foreach ($get_product_custom as $custom)
                                    <div class="mt-4">
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <span
                                                    class="d-block col-fade primary-font font-600 fs-14">{{ $custom->custom_attribute }}</span>
                                            </div>
                                            <div class="col-lg-10">
                                                <div class="d-flex product-size-container">
                                                    <div class="">
                                                        <span
                                                            class="product-size-card size-active">{{ $custom->custom_value }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        @endif
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-lg-2">
                                    <span class="d-block col-fade primary-font font-600 fs-14">Description</span>
                                </div>
                                <div class="col-lg-10 product-paragraph1">
                                    {!! $product->prod_description !!}
                                    {{-- <div class="dec-hidesec">
                                        <p class="product-paragraph">The Infinix INBook Y1 Plus Neo laptop is powered by
                                            the Intel Celeron N5100 Quad Core processor with 8 GB of RAM and 512 GB of
                                            storage to ensure smooth and fast performance. It has a large 39.62 cm (15.6) FHD
                                            Display to give you an immersive viewing experience. This lightweight laptop
                                            can be carried with you so that you can work from anywhere. It comes with a
                                            long-lasting battery which allows you to work all day long without having to
                                            recharge the laptop every now and then. The 45 W USB Type-C fast charger can
                                            charge the system up to 75% in about 60 minutes to save time. You can also
                                            charge your smartphone with the Type-C USB cable which makes it easy for you
                                            while travelling. </p>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-baseline">
                                            <span class="more-anchor  mb-3 dec-show-more">Show More <span
                                                    class="ms-2 fs-10"><i
                                                        class="fa-solid fa-chevron-down"></i></span></span>
                                        </div>
                                    </div>
                                    <div class="show-less">
                                        <div class="d-flex align-items-baseline">
                                            <span class="more-anchor mb-3 dec-show-less">Show Less <span
                                                    class="ms-2 fs-10"><i
                                                        class="fa-solid fa-chevron-up"></i></span></span>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                        <!-- Description end  -->

                        <!-- safety section  -->
                        <!-- Description start  -->
                        @if ($product->safety_id != 0)
                            @php
                                $get_product_safety = get_product_safety($product->safety_id);
                            @endphp
                            <div class="mt-4">
                                <div class="row">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade primary-font font-600 fs-14">Safety Info</span>
                                    </div>
                                    <div class="col-lg-10 product-paragraph1">
                                        {!! $get_product_safety->safety_description !!}
                                        {{-- <div class="sep-hidesec">
                                        <p class="product-paragraph">The Infinix INBook Y1 Plus Neo laptop is powered by
                                            the
                                            Intel Celeron N5100 Quad Core processor with 8 GB of RAM and 512 GB of
                                            storage
                                            to ensure smooth and fast performance. It has a large 39.62 cm (15.6) FHD
                                            Display to give you an immersive viewing experience. This lightweight laptop
                                            can
                                            be carried with you so that you can work from anywhere. It comes with a
                                            long-lasting battery which allows you to work all day long without having to
                                            recharge the laptop every now and then. The 45 W USB Type-C fast charger can
                                            charge the system up to 75% in about 60 minutes to save time. You can also
                                            charge your smartphone with the Type-C USB cable which makes it easy for you
                                            while travelling. </p>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-baseline">
                                            <span class="more-anchor mb-3 ps-3 sep-show-more">Show More <span
                                                    class="ms-2 fs-10"><i
                                                        class="fa-solid fa-chevron-down"></i></span></span>
                                        </div>
                                    </div>
                                    <div class="">
                                        <div class="d-flex align-items-baseline">
                                            <span class="more-anchor mb-3 ps-3 sep-show-less">Show Less <span
                                                    class="ms-2 fs-10"><i
                                                        class="fa-solid fa-chevron-up"></i></span></span>
                                        </div>
                                    </div> --}}
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!-- Description end  -->
                        <!-- safety section end  -->
                        <!-- Additional information start  -->
                        <div class="">
                            <div class="row border-py">
                                <div class="col-lg-12 goc-tab">
                                    <!-- <span class="add-info">Additional information </span> -->
                                    <ul class="nav nav-tabs">
                                        <li class="nav-item">
                                            <a href="#specification" class="nav-link active add-info"
                                                data-bs-toggle="tab">Specification</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#addInfo" data-bs-toggle="tab" class="nav-link add-info">Additional
                                                Information</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            @php
                                $get_product_specification = get_product_specification($product->product_id);
                                $get_product_addinfo = get_product_addinfo($product->product_id);
                            @endphp
                            <div>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="specification">
                                        <div class="mt-4">
                                            @foreach ($get_product_specification as $specificaiton)
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span
                                                            class="d-block col-fade primary-font font-600 fs-14">{{ $specificaiton->specification_name }}</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph">
                                                            {{ $specificaiton->specification_description }} </p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <!-- second tab  -->
                                    <div class="tab-pane" id="addInfo">
                                        <div class="mt-4">
                                            @foreach ($get_product_addinfo as $addinfo)
                                                <div>
                                                    <div class="row">
                                                        <div class="col-lg-3">
                                                            <span
                                                                class="d-block col-fade primary-font font-600 fs-14">{{ $addinfo->addi_info_name }}</span>
                                                        </div>
                                                        <div class="col-lg-9">
                                                            <p class="product-paragraph">
                                                                {{ $addinfo->addi_info_description }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            {{-- <div class="add-info-two-hide-sec">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span class="d-block col-fade primary-font font-600 fs-14">Part
                                                            Number</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph">71008301085</p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span
                                                            class="d-block col-fade primary-font font-600 fs-14">Series</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph">Y1 Plus Neo (2023)</p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span
                                                            class="d-block col-fade primary-font font-600 fs-14">Color</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph">Grey</p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span
                                                            class="d-block col-fade primary-font font-600 fs-14">Type</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph">Thin and Light Laptop</p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span class="d-block col-fade primary-font font-600 fs-14">Suitable
                                                            For</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph"> Processing & Multitasking</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor mb-3  add-info-two-show-more">Show More <span
                                                            class="ms-2 fs-10"><i
                                                                class="fa-solid fa-chevron-down"></i></span></span>
                                                </div>
                                            </div>
                                            <div class="">
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor mb-3  add-info-two-show-less">Show Less <span
                                                            class="ms-2 fs-10"><i
                                                                class="fa-solid fa-chevron-up"></i></span></span>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- Additional information end  -->
                        <!-- Frequently Bought Together start  -->
                        <div class="d-none">
                            <div class="row border-py">
                                <div class="col-lg-12">
                                    <span class="add-info">Frequently Bought Together</span>
                                </div>
                            </div>
                            <!-- card start  -->
                            <div class="my-4">
                                <div class="row">
                                    <div class="col-lg-4 d-none d-lg-block d-md-block">
                                        <div class="fbuy-crad plus-icon  ">
                                            <div class="fbuy-img text-center">
                                                <a href="#"><img src="{{ asset('img/f-buy.webp') }}"
                                                        alt=""></a>
                                            </div>
                                            <div>
                                                <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo
                                                    (2023)
                                                    Celeron Quad Core 11th Gen - (4 GB/128...</a>
                                                <span class="modal-star bg-green">4.9 ★</span><span
                                                    class="modal-review-name ms-2">(728)</span>
                                            </div>
                                            <div class="mt-2">
                                                <span class="d-block primary-font">₹20,990 <span
                                                        class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                                        <div class="fbuy-crad plus-icon  ">
                                            <div class="form-check f-buy-checkbox">
                                                <input class="form-check-input" type="checkbox" id="check1"
                                                    name="option1" value="something" checked>

                                            </div>
                                            <div class="fbuy-img  text-center">
                                                <a href="#"><img src="{{ asset('img/f-buy-1.webp') }}"
                                                        alt=""></a>
                                            </div>
                                            <div>
                                                <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo
                                                    (2023)
                                                    Celeron Quad Core 11th Gen - (4 GB/128...</a>
                                                <span class="modal-star bg-green">4.9 ★</span><span
                                                    class="modal-review-name ms-2">(728)</span>
                                            </div>
                                            <div class="mt-2">
                                                <span class="d-block primary-font">₹20,990 <span
                                                        class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                                        <div class="fbuy-crad  ">
                                            <div class="form-check f-buy-checkbox">
                                                <input class="form-check-input" type="checkbox" id="check1"
                                                    name="option1" value="something" checked>

                                            </div>
                                            <div class="fbuy-img  text-center">
                                                <a href="#"><img src="{{ asset('img/f-buy-2.webp') }}"
                                                        alt=""></a>
                                            </div>
                                            <div>
                                                <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo
                                                    (2023)
                                                    Celeron Quad Core 11th Gen - (4 GB/128...</a>
                                                <span class="modal-star bg-green">4.9 ★</span><span
                                                    class="modal-review-name ms-2">(728)</span>
                                            </div>
                                            <div class="mt-2">
                                                <span class="d-block primary-font">₹20,990 <span
                                                        class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- f-buy price check  -->
                                <div class="mt-4">
                                    <div class="row align-items-center">
                                        <div class="col-lg-7">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                    <div class="f-buy-subtotal add-plus">
                                                        <span class="modal-review-name">1 Item</span>
                                                        <span class="d-block primary-font fs-18">₹20,990</span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                    <div class="f-buy-subtotal add-eq">
                                                        <span class="modal-review-name">2 Addons</span>
                                                        <span class="d-block primary-font fs-18">₹20,990</span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                    <div class="f-buy-subtotal">
                                                        <span class="modal-review-name">Total</span>
                                                        <span class="d-block primary-font fs-18">₹50,990</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="col-lg-4 mt-lg-0 mt-md-0 mt-3 offset-lg-1 text-lg-end text-md-end text-center">
                                            <button type="button" class="product-cart-btn w-auto-goc">Add 3 Items to
                                                Cart</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- card end  -->
                        </div>
                        <!-- Frequently Bought Together end  -->
                        <!-- review and ratings start  -->
                        <div>
                            <div class="row border-py align-items-center">
                                <div class="col-lg-8 col-md-8 col-sm-6 col-6">
                                    <span class="add-info">Ratings & Reviews</span>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-6 text-end">
                                    <a href="#" class="rate-product">
                                         Product</a>
                                </div>
                            </div>
                            <!-- review  -->
                            <div class="row mt-4">
                                <div class="col-lg-8">
                                    <div class="row align-items-center">
                                        <div class="col-lg-3 text-center">
                                            <div>
                                                <span class="rate-anly">4.1 <span class="">★</span></span>
                                            </div>
                                            <p class="fs-13 color-6a">717 Ratings &
                                                114 Reviews</p>
                                        </div>
                                        <div class="col-lg-9">
                                            <div>
                                                <div class="rateing-bar">
                                                    <div class="d-flex align-items-center">
                                                        <div>
                                                            <span class="star-indicator">5 ★</span>
                                                        </div>
                                                        <div class="w-75">
                                                            <div class="rateing-bar-bg">
                                                                <span class="bg-green rateing-bar-data"
                                                                    style="width: 100%;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="fs-13 color-6a">768</span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div>
                                                            <span class="star-indicator">4 ★</span>
                                                        </div>
                                                        <div class="w-75">
                                                            <div class="rateing-bar-bg">
                                                                <span class="bg-green rateing-bar-data"
                                                                    style="width: 30%;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="fs-13 color-6a">568</span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div>
                                                            <span class="star-indicator">3 ★</span>
                                                        </div>
                                                        <div class="w-75">
                                                            <div class="rateing-bar-bg">
                                                                <span class="bg-green rateing-bar-data"
                                                                    style="width: 12%;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="fs-13 color-6a">205</span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div>
                                                            <span class="star-indicator">2 ★</span>
                                                        </div>
                                                        <div class="w-75">
                                                            <div class="rateing-bar-bg">
                                                                <span class="bg-yellow rateing-bar-data"
                                                                    style="width: 10%;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="fs-13 color-6a">70</span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div>
                                                            <span class="star-indicator">1 ★</span>
                                                        </div>
                                                        <div class="w-75">
                                                            <div class="rateing-bar-bg">
                                                                <span class="bg-tomato rateing-bar-data"
                                                                    style="width: 25%;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="ms-3">
                                                            <span class="fs-13 color-6a">116</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 text-end">
                                    <div>
                                        <div class="d-flex justify-content-lg-end">
                                            <div>
                                                <div class="progress-circle p10">
                                                    <span>3.5</span>
                                                    <div class="left-half-clipper">
                                                        <div class="first50-bar"></div>
                                                        <div class="value-bar"></div>
                                                    </div>

                                                </div>
                                                <p class="text-center">Performance</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- review end  -->
                            <!-- review photos and video -->
                            <div>
                                <div class="review-section-with-img">
                                    <div class="review-img-container" data-bs-toggle="modal"
                                        data-bs-target="#productReviewModal">
                                        <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                    </div>
                                    <div class="review-img-container" data-bs-toggle="modal"
                                        data-bs-target="#productReviewModal">
                                        <img src="{{ asset('img/review-img-main-2.webp') }}" alt="">
                                    </div>
                                    <div class="review-img-container" data-bs-toggle="modal"
                                        data-bs-target="#productReviewModal">
                                        <img src="{{ asset('img/review-img-2webp.webp') }}" alt="">
                                    </div>
                                    <div class="review-img-container" data-bs-toggle="modal"
                                        data-bs-target="#productReviewModal">
                                        <img src="{{ asset('img/review-img-3webp.webp') }}" alt="">
                                    </div>
                                    <div class="review-img-container" data-bs-toggle="modal"
                                        data-bs-target="#productReviewModal">
                                        <img src="{{ asset('img/review-img-4webp.webp') }}" alt="">
                                    </div>
                                    <div class="review-img-container" data-bs-toggle="modal"
                                        data-bs-target="#productReviewModal">
                                        <img src="{{ asset('img/review-img-5webp.webp') }}" alt="">
                                    </div>
                                    <div class="review-img-container more-product-container" data-bs-toggle="modal"
                                        data-bs-target="#moreProductReviewModal">
                                        <img src="{{ asset('img/more.webp') }}" alt="">
                                        <span class="more-modal-num">+ 25</span>
                                    </div>

                                </div>
                            </div>
                            <!-- review photos and end -->
                            <!-- comments with photo video start  -->
                            <div class="product-comments">
                                <div class="single-product-comment">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div>
                                                <span class="modal-star bg-green">5 ★</span>
                                                <span class="review-modal-headline">Fabulous!</span>
                                            </div>
                                            <div class="my-2 fs-14">
                                                <p class="mb-0 font-600">It is amazing product in price range</p>
                                            </div>
                                        </div>
                                        <!-- review comment img  -->
                                        <div class="row mt-2">
                                            <div class="col-lg-12">
                                                <div class="review-section-with-img">
                                                    <div class="review-img-container" data-bs-toggle="modal"
                                                        data-bs-target="#productReviewModal">
                                                        <img src="{{ asset('img/review-img-1webp.webp') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="review-img-container" data-bs-toggle="modal"
                                                        data-bs-target="#productReviewModal">
                                                        <img src="{{ asset('img/review-img-main-2.webp') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="review-img-container" data-bs-toggle="modal"
                                                        data-bs-target="#productReviewModal">
                                                        <img src="{{ asset('img/review-img-2webp.webp') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-lg-0 my-2">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                <div>
                                                    <span class="modal-review-name">Alok kumar</span>
                                                    <svg width="14" height="14" viewBox="0 0 12 12"
                                                        xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                        <g>
                                                            <circle cx="6" cy="6" r="6" fill="#878787">
                                                            </circle>
                                                            <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                                fill="#26BC4E"></path>
                                                        </g>
                                                    </svg>

                                                    <span class="blue-tick">Certified Buyer</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 text-lg-end col-md-6 col-sm-6 col-6">
                                                <div class="modal-like-dislike">
                                                    <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                        class="skCrcq">
                                                        <path fill="#c2c2c2" class="_1LIt4y"
                                                            d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="blue-tick me-3">100</span>

                                                    <svg width="20" style="-webkit-transform: scaleY(-1);"
                                                        height="15" xmlns="http://www.w3.org/2000/svg"
                                                        class="skCrcq pkR4jH">
                                                        <path fill="#c2c2c2" class="_1LIt4y"
                                                            d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="blue-tick">13</span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="single-product-comment">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div>
                                                <span class="modal-star bg-green">5 ★</span>
                                                <span class="review-modal-headline">Wow!</span>
                                            </div>
                                            <div class="my-2 fs-14">
                                                <p class="mb-0 font-600">Good product... great priceee.... Laptop look
                                                    like MacBook....great feeling when I using.... great product... I
                                                    like this product</p>
                                            </div>
                                        </div>
                                        <!-- review comment img  -->
                                        <div class="row mt-2">
                                            <div class="col-lg-12">
                                                <div class="review-section-with-img">
                                                    <div class="review-img-container" data-bs-toggle="modal"
                                                        data-bs-target="#productReviewModal">
                                                        <img src="{{ asset('img/review-img-1webp.webp') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="review-img-container" data-bs-toggle="modal"
                                                        data-bs-target="#productReviewModal">
                                                        <img src="{{ asset('img/review-img-main-2.webp') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="review-img-container" data-bs-toggle="modal"
                                                        data-bs-target="#productReviewModal">
                                                        <img src="{{ asset('img/review-img-2webp.webp') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-lg-0 mt-2">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                <div>
                                                    <span class="modal-review-name">Alok kumar</span>
                                                    <svg width="14" height="14" viewBox="0 0 12 12"
                                                        xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                        <g>
                                                            <circle cx="6" cy="6" r="6" fill="#878787">
                                                            </circle>
                                                            <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                                fill="#26BC4E"></path>
                                                        </g>
                                                    </svg>

                                                    <span class="blue-tick">Certified Buyer</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 text-lg-end col-md-6 col-sm-6 col-6">
                                                <div class="modal-like-dislike">
                                                    <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                        class="skCrcq">
                                                        <path fill="#c2c2c2" class="_1LIt4y"
                                                            d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="blue-tick me-3">100</span>

                                                    <svg width="20" style="-webkit-transform: scaleY(-1);"
                                                        height="15" xmlns="http://www.w3.org/2000/svg"
                                                        class="skCrcq pkR4jH">
                                                        <path fill="#c2c2c2" class="_1LIt4y"
                                                            d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="blue-tick">13</span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- comments with photo video end  -->
                            <!-- QA start  -->
                            <div>
                                <div class="row align-items-baseline border-py">
                                    <div class="col-lg-7">
                                        <span class="add-info">Questions and Answers </span>
                                    </div>
                                    <div class="col-lg-5 text-lg-end">
                                        <a href="#" class="ask-btn">Ask Now</a>
                                    </div>
                                </div>
                                <!-- card  -->
                                <div class="single-qa">
                                    <div class="row py-3">
                                        <div class="col-lg-12">
                                            <!-- card start  -->
                                            <div>
                                                <p class="product-paragraph mb-2 ps-0 fs-16">Q: free fire is running</p>
                                                <p class="product-paragraph mb-0 ps-0 fs-16">A: Yes</p>

                                            </div>
                                            <!-- card end  -->
                                        </div>
                                    </div>
                                    <div class="row mt-lg-0 mt-2">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div>
                                                <span class="modal-review-name">Alok kumar</span>
                                                <svg width="14" height="14" viewBox="0 0 12 12"
                                                    xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                    <g>
                                                        <circle cx="6" cy="6" r="6" fill="#878787">
                                                        </circle>
                                                        <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                            fill="#26BC4E"></path>
                                                    </g>
                                                </svg>

                                                <span class="blue-tick">Certified Buyer</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 text-lg-end col-md-6 col-sm-6 col-6">
                                            <div class="modal-like-dislike">
                                                <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                    class="skCrcq">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick me-3">100</span>

                                                <svg width="20" style="-webkit-transform: scaleY(-1);" height="15"
                                                    xmlns="http://www.w3.org/2000/svg" class="skCrcq pkR4jH">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick">13</span>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end  -->
                                <!-- card  -->
                                <div class="single-qa">
                                    <div class="row py-3">
                                        <div class="col-lg-12">
                                            <!-- card start  -->
                                            <div>
                                                <p class="product-paragraph mb-2 ps-0 fs-16">Q: free fire is running</p>
                                                <p class="product-paragraph mb-0 ps-0 fs-16">A: Yes</p>

                                            </div>
                                            <!-- card end  -->
                                        </div>
                                    </div>
                                    <div class="row mt-lg-0 mt-2">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div>
                                                <span class="modal-review-name">Alok kumar</span>
                                                <svg width="14" height="14" viewBox="0 0 12 12"
                                                    xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                    <g>
                                                        <circle cx="6" cy="6" r="6" fill="#878787">
                                                        </circle>
                                                        <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                            fill="#26BC4E"></path>
                                                    </g>
                                                </svg>

                                                <span class="blue-tick">Certified Buyer</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 text-lg-end col-md-6 col-sm-6 col-6">
                                            <div class="modal-like-dislike">
                                                <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                    class="skCrcq">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick me-3">100</span>

                                                <svg width="20" style="-webkit-transform: scaleY(-1);" height="15"
                                                    xmlns="http://www.w3.org/2000/svg" class="skCrcq pkR4jH">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick">13</span>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end  -->
                                <!-- card  -->
                                <div class="single-qa">
                                    <div class="row py-3">
                                        <div class="col-lg-12">
                                            <!-- card start  -->
                                            <div>
                                                <p class="product-paragraph mb-2 ps-0 fs-16">Q: free fire is running</p>
                                                <p class="product-paragraph mb-0 ps-0 fs-16">A: Yes</p>

                                            </div>
                                            <!-- card end  -->
                                        </div>
                                    </div>
                                    <div class="row mt-lg-0 mt-2">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div>
                                                <span class="modal-review-name">Alok kumar</span>
                                                <svg width="14" height="14" viewBox="0 0 12 12"
                                                    xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                    <g>
                                                        <circle cx="6" cy="6" r="6" fill="#878787">
                                                        </circle>
                                                        <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                            fill="#26BC4E"></path>
                                                    </g>
                                                </svg>

                                                <span class="blue-tick">Certified Buyer</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 text-lg-end col-md-6 col-sm-6 col-6">
                                            <div class="modal-like-dislike">
                                                <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                    class="skCrcq">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick me-3">100</span>

                                                <svg width="20" style="-webkit-transform: scaleY(-1);" height="15"
                                                    xmlns="http://www.w3.org/2000/svg" class="skCrcq pkR4jH">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick">13</span>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end  -->
                            </div>
                            <!-- QA end  -->
                        </div>
                        <!-- review and ratings end  -->
                        <!-- button start  -->
                        <!-- <div>
                                                                                    <div class="quantity_wrap">
                                                                                        <strong class="me-3">Select Quantity:</strong>
                                                                                        <div class="quantity">
                                                                                            <button type="button" class="minus"><i class="fa-solid fa-minus"></i></button>
                                                                                            <input type="number" class="input-text qty text" step="1" min="1" max="" name="quantity" value="1" title="Qty" size="4" placeholder="" inputmode="numeric" autocomplete="off">
                                                                                            <button type="button" class="plus"><i class="fa-solid fa-plus"></i></button>
                                                                                        </div>
                                                                                    </div>

                                                                                </div> -->
                        <!-- buton end -->
                        <!-- Realated Intervention start  -->

                        <!-- Realated Intervention end  -->

                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- product -inner end -->
    <!-- You might be interested in start  -->
    <section class="sec-pad  light-blue-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="product-inner-product-name text-center d-block">You might be interested in</span>
                </div>
            </div>
            <div class="mt-4">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel might-like">
                            <div class="item">
                                <div class="might-like-card">
                                    <div class="row align-items-center">
                                        <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                            <img src="{{ asset('img/might-like.webp') }}"
                                                class="img-fluid might-produt-img" alt="">
                                        </div>
                                        <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                            <span class="add-info d-block fs-22">Mobile Accessories</span>
                                            <span class="d-block col-fade primary-font font-600 fs-14">Min 50%
                                                Off</span>
                                            <a href="#" class="m-show-now">Shop Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- You might be interested in end -->
    <!-- off canvas start  -->
    <!-- similar product  -->
    <section class="sec-pad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="product-inner-product-name text-center d-block">Similar Products</span>
                </div>
            </div>
            <div class="mt-4">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel goc-similar-product">
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <!-- demo card start  -->
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="fbuy-crad">
                                    <div class="fbuy-img text-center">
                                        <a href="#"><img src="{{ asset('img/f-buy.webp') }}" alt=""></a>
                                    </div>
                                    <div>
                                        <a href="#" class="fbuy-title-link d-block">Infinix Y1 Plus Neo (2023)
                                            Celeron
                                            Quad Core 11th Gen - (4 GB/128...</a>
                                        <span class="modal-star bg-green">4.9 ★</span><span
                                            class="modal-review-name ms-2">(728)</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="d-block primary-font">₹20,990 <span
                                                class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>
                                    </div>
                                </div>
                            </div>
                            <!-- demo card end  -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- similar end  -->

    <div class="offcanvas offcanvas-end off-40 cart-offcanvas" tabindex="-1" id="offcanvasRight"
        aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasRightLabel"></h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="epic-custom-body">
                <!-- <div class="title">
                                                                            <h5 class="color-headline font-18">Shopping Cart</h5>
                                                                        </div> -->
                <!-- first slider start  -->
                <div class="first-add-on-slider mb-20  mt-lg-0 mt-md-0 mt-2">
                    <div class="row offcanvas-stiky bm-1">
                        <div class="col-lg-12">
                            <p class="mb-0 primary-font color-main font-15">Subtotal (2 items)</p>
                            <div class="price">
                                <span class="old-price fs-20">₹999</span>
                            </div>
                            <p class="primary-font color-paragraph mb-0 fs-14">Select this option at checkout</p>
                            <div class="button_wrap my-3">
                                {{-- <a href="cart.php"
                                    class="product-cart-btn w-180 mb-sm-16 d-block goc-sm-w-100 text-center text-decoration-none">Continue
                                    Shopping</a> --}}
                                    <a href="{{ route('cart_page') }}"
                                    class="product-cart-btn w-180 mb-sm-16 d-block goc-sm-w-100 text-center text-decoration-none">Continue
                                    Shopping</a>
                                <button href="#" class="product-buy-btn goc-sm-w-100 w-180">Go to
                                    Checkout</button>
                            </div>
                        </div>

                    </div>
                    <!-- cart card start  -->
                    <div class="offcanvas-cart">
                        <div class="row">
                            <div class="col-lg-12">
                                <!-- card start  -->
                                <div class="offcanvas-cart-card">
                                    <div class="off-cart-card-img">
                                        <img src="{{ asset('img/product-1.jpg') }}" alt="cart-off-canvas-product"
                                            title="cart-off-canvas-product">
                                    </div>
                                    <div class="offcanvas-card-content">
                                        <span class="d-block fs-14 primary-font font-600">Autism Awareness
                                            Notebook</span>

                                        <div class="mb-1">
                                            <span class="modal-star bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382 Ratings  &
                                                3,992 Reviews</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="d-inline-block primary-font">₹20,990 <span
                                                    class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>

                                            <span class="ms-2 fs-13 font-600 color-green">70% Off</span>

                                        </div>
                                        <div>
                                            <a href="#"
                                                class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                                to Checkout </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end  -->
                                <!-- card start  -->
                                <div class="offcanvas-cart-card">
                                    <div class="off-cart-card-img">
                                        <img src="{{ asset('img/product-1.jpg') }}" alt="cart-off-canvas-product"
                                            title="cart-off-canvas-product">
                                    </div>
                                    <div class="offcanvas-card-content">
                                        <span class="d-block fs-14 primary-font font-600">Autism Awareness
                                            Notebook</span>

                                        <div class="mb-1">
                                            <span class="modal-star bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382 Ratings  &
                                                3,992 Reviews</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="d-inline-block primary-font">₹20,990 <span
                                                    class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>

                                            <span class="ms-2 fs-13 font-600 color-green">70% Off</span>

                                        </div>
                                        <div>
                                            <a href="#"
                                                class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                                to Checkout </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end  -->
                                <!-- card start  -->
                                <div class="offcanvas-cart-card">
                                    <div class="off-cart-card-img">
                                        <img src="{{ asset('img/product-1.jpg') }}" alt="cart-off-canvas-product"
                                            title="cart-off-canvas-product">
                                    </div>
                                    <div class="offcanvas-card-content">
                                        <span class="d-block fs-14 primary-font font-600">Autism Awareness
                                            Notebook</span>

                                        <div class="mb-1">
                                            <span class="modal-star bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382 Ratings  &
                                                3,992 Reviews</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="d-inline-block primary-font">₹20,990 <span
                                                    class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>

                                            <span class="ms-2 fs-13 font-600 color-green">70% Off</span>

                                        </div>
                                        <div>
                                            <a href="#"
                                                class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                                to Checkout </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end  -->
                                <!-- card start  -->
                                <div class="offcanvas-cart-card">
                                    <div class="off-cart-card-img">
                                        <img src="{{ asset('img/product-1.jpg') }}" alt="cart-off-canvas-product"
                                            title="cart-off-canvas-product">
                                    </div>
                                    <div class="offcanvas-card-content">
                                        <span class="d-block fs-14 primary-font font-600">Autism Awareness
                                            Notebook</span>

                                        <div class="mb-1">
                                            <span class="modal-star bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382 Ratings  &
                                                3,992 Reviews</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="d-inline-block primary-font">₹20,990 <span
                                                    class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>

                                            <span class="ms-2 fs-13 font-600 color-green">70% Off</span>

                                        </div>
                                        <div>
                                            <a href="#"
                                                class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                                to Checkout </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end  -->
                                <!-- card start  -->
                                <div class="offcanvas-cart-card">
                                    <div class="off-cart-card-img">
                                        <img src="{{ asset('img/product-1.jpg') }}" alt="cart-off-canvas-product"
                                            title="cart-off-canvas-product">
                                    </div>
                                    <div class="offcanvas-card-content">
                                        <span class="d-block fs-14 primary-font font-600">Autism Awareness
                                            Notebook</span>

                                        <div class="mb-1">
                                            <span class="modal-star bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382 Ratings  &
                                                3,992 Reviews</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="d-inline-block primary-font">₹20,990 <span
                                                    class="col-fade fs-13 text-decoration-line-through">₹23,990</span></span>

                                            <span class="ms-2 fs-13 font-600 color-green">70% Off</span>

                                        </div>
                                        <div>
                                            <a href="#"
                                                class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                                to Checkout </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end  -->

                            </div>
                        </div>
                    </div>
                    <!-- cart card end  -->
                </div>
                <!-- first slider end  -->


            </div>
        </div>
    </div>
    <!-- off canvas end  -->
    <!-- product review modal  -->
    <div class="modal fade modal-responsive headless-modal" data-bs-backdrop="static" id="productReviewModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <button class="goc-close-modal" type="button" data-bs-dismiss="modal">✕</button>
                <!-- Modal body -->
                <div class="modal-body">
                    <div>
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="review-modal-img-bg">
                                    <img src="{{ asset('img/review-img-main-1.webp') }}" alt=""
                                        class="img-fluid">
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="review-modal-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div>
                                                <span class="modal-star bg-green">5 ★</span>
                                                <span class="review-modal-headline">Just wow!</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 my-2 fs-14">
                                            <p class="mb-0">Very good I loved this one
                                                My first laptop ever. Lorem ipsum dolor sit amet consectetur adipisicing
                                                elit.</p>
                                        </div>
                                        <div class="col-lg-12">
                                            <p class="mb-0"><span class="modal-review-name">Alok kumar</span> <span
                                                    class="modal-review-date">9 months ago</span></p>
                                        </div>
                                    </div>
                                    <div class="row mt-lg-0 mt-2">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div>
                                                <svg width="14" height="14" viewBox="0 0 12 12"
                                                    xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                    <g>
                                                        <circle cx="6" cy="6" r="6" fill="#878787">
                                                        </circle>
                                                        <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                            fill="#26BC4E"></path>
                                                    </g>
                                                </svg>
                                                <span class="blue-tick">Certified Buyer</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div class="modal-like-dislike">
                                                <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                    class="skCrcq">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick me-3">100</span>

                                                <svg width="20" style="-webkit-transform: scaleY(-1);" height="15"
                                                    xmlns="http://www.w3.org/2000/svg" class="skCrcq pkR4jH">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick">13</span>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- product review modal  -->
    <!-- size chart modal start  -->
    <div class="modal fade modal-responsive  size-chart" data-bs-backdrop="static" id="sizeChart">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <button class="goc-close-modal" type="button" data-bs-dismiss="modal">✕</button>
                <div class="modal-header">
                    <div class="row">
                        <div class="col-lg-12">
                            <span class="userUploadTitle">Size Chart</span>
                        </div>
                    </div>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div>
                        <div class="row align-items-center">
                            <div class="col-lg-9 mb-sm-20">
                                <table class="w-100 size-chart-table">
                                    <tr class="table-gray">
                                        <th>Size</th>
                                        <th>Chest</th>
                                        <th>Shoulder</th>
                                        <th>Length</th>
                                        <th>Sleeve Length</th>
                                    </tr>
                                    <tr class="size-chart-info">
                                        <td>s</td>
                                        <td>38</td>
                                        <td>17</td>
                                        <td>28</td>
                                        <td>25</td>
                                    </tr>
                                    <tr class="size-chart-info">
                                        <td>m</td>
                                        <td>38</td>
                                        <td>17</td>
                                        <td>28</td>
                                        <td>25</td>
                                    </tr>
                                    <tr class="size-chart-info">
                                        <td>l</td>
                                        <td>38</td>
                                        <td>17</td>
                                        <td>28</td>
                                        <td>25</td>
                                    </tr>
                                    <tr class="size-chart-info">
                                        <td>xl</td>
                                        <td>38</td>
                                        <td>17</td>
                                        <td>28</td>
                                        <td>25</td>
                                    </tr>
                                    <tr class="size-chart-info">
                                        <td>xxl</td>
                                        <td>38</td>
                                        <td>17</td>
                                        <td>28</td>
                                        <td>25</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-3 text-center">
                                <img src="{{ asset('img/size-chart.webp') }}" alt="img" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- size chart modal end  -->
    <!-- view more review modal  -->
    <div class="modal fade modal-responsive  view-more-review-modal" data-bs-backdrop="static"
        id="moreProductReviewModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" id="oldModalContent">
                <button class="goc-close-modal" type="button" data-bs-dismiss="modal">✕</button>
                <div class="modal-header">
                    <div class="row">
                        <div class="col-lg-12">
                            <span class="userUploadTitle">User Images (99)</span>
                        </div>
                    </div>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div>
                        <div class="moreReviewImgNext">
                            <div class="review-section-with-img more-review-section-with-img">
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>
                                <div class="review-img-container">
                                    <img src="{{ asset('img/review-img-1webp.webp') }}" alt="">
                                </div>

                                <!-- d  -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--step two -->
            <div class="modal-content view-more-step-two-modal" id="newModalContent">
                <button class="goc-close-modal" id="StepTwoClose" type="button" data-bs-dismiss="modal">✕</button>
                <!-- Modal body -->
                <div class="modal-body">
                    <div>
                        <div class="row">
                            <div class="col-lg-7 position-relative">
                                <div class="review-modal-img-bg">
                                    <img src="{{ asset('img/review-img-main-1.webp') }}" alt=""
                                        class="img-fluid">
                                </div>
                                <div class="back-to-modal">
                                    <span id="backToUser"><span class="me-2"><i
                                                class="fa-solid fa-arrow-left"></i></span>Back to user image</span>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="review-modal-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div>
                                                <span class="modal-star bg-green">5 ★</span>
                                                <span class="review-modal-headline">Just wow!</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 my-2 fs-14">
                                            <p class="mb-0">Very good I loved this one
                                                My first laptop ever. Lorem ipsum dolor sit amet consectetur adipisicing
                                                elit.</p>
                                        </div>
                                        <div class="col-lg-12">
                                            <p class="mb-0"><span class="modal-review-name">Alok kumar</span> <span
                                                    class="modal-review-date">9 months ago</span></p>
                                        </div>
                                    </div>
                                    <div class="row mt-lg-0 mt-2">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div>
                                                <svg width="14" height="14" viewBox="0 0 12 12"
                                                    xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                    <g>
                                                        <circle cx="6" cy="6" r="6" fill="#878787">
                                                        </circle>
                                                        <path stroke="#FFF" stroke-width="1.5" d="M3 6l2 2 4-4"
                                                            fill="#26BC4E"></path>
                                                    </g>
                                                </svg>
                                                <span class="blue-tick">Certified Buyer</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                            <div class="modal-like-dislike">
                                                <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                    class="skCrcq">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick me-3">100</span>

                                                <svg width="20" style="-webkit-transform: scaleY(-1);"
                                                    height="15" xmlns="http://www.w3.org/2000/svg"
                                                    class="skCrcq pkR4jH">
                                                    <path fill="#c2c2c2" class="_1LIt4y"
                                                        d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                        fill-rule="evenodd"></path>
                                                </svg>
                                                <span class="blue-tick">13</span>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- step two end  -->
        </div>
    </div>
    <!-- view more review end  -->
    <!-- footer start  -->
    @include('frontend.include.footer')
    <!-- footer end  -->
@endsection
@section('script')
    <!-- slik  -->
    <script src="{{ asset('js/slick.js') }}"></script>
    <!-- zoom  -->
    <script src="{{ asset('js/jquery.zoom.min.js') }}"></script>
    <!-- owl  -->
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script>
        $('.slider-for').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            fade: true,
            asNavFor: '.slider-nav',
        });
        $('.slider-nav').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            asNavFor: '.slider-for',
            dots: false,
            arrows: true,
            centerMode: true,
            focusOnSelect: true,
            vertical: true,
            prevArrow: "<img class='product-arrow slick-prev' src='./img/arrow-top.svg'>",
            nextArrow: "<img class='product-arrow next slick-next' src='./img/arrow-top.svg'>",
            responsive: [{
                breakpoint: 1024,
                settings: {
                    vertical: true,
                    dots: false,
                    arrows: true,

                }
            }, {
                breakpoint: 380,
                settings: {
                    vertical: false,
                    dots: false,
                    arrows: false,
                    centerMode: true,
                    slidesToShow: 3,
                }
            }, {
                breakpoint: 480,
                settings: {
                    vertical: false,
                    dots: false,
                    arrows: false,
                    centerMode: true,
                    slidesToShow: 4,
                },
            }]
        });
        // zoom
        $('.img-zoom').zoom();
    </script>
    <script>
        $('#msgOn').on('keyup', function() {
            let char = $(this).attr('maxlength');
            let typeVal = $(this).val().length;
            let countDown = char - typeVal;
            $('#msgCountDown').html(countDown);

        });
    </script>
@endsection
