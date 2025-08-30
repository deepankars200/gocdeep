@php
    // dd($cart)
@endphp
@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        #imageContainer {
            display: flex;
            align-items: center;
        }

        #imageContainer img {
            margin-right: 10px;
        }

        #imageContainer .btn-remove {
            position: absolute;
            top: 0;
            right: 2px;
            background: white;
            border: none;
            color: red;
            cursor: pointer;
            font-size: 16px;
            padding: 0;
        }

        .tooltip.show {
            opacity: 1;
        }

        .tooltip .tooltip-inner {
            max-width: 300px !important;
            min-height: 100px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
            padding: 10px;
            text-align: center;
        }
    </style>
    <section class="product-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <div class="sticky">
                        <div class="page-info-rank mb-4">
                            <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                            @php
                                use Carbon\Carbon;
                                $cat = product_get_category_name($product->category_id);
                            @endphp
                            <a class=" text-decoration-none" href="#">{{ $cat[0]['category_name'] }}</a>
                            <a class=" text-decoration-none"
                                href="#">{{ strlen($product->prod_name) > 20 ? substr($product->prod_name, 0, 19) . '...' : $product->prod_name }}</a>
                        </div>
                        @php
                            $get_product_images = get_product_images($product->product_id);
                        @endphp

                        <div class="wrapper-product row justify-content-start align-items-center">
                            <div class="col-lg-2 ps-0 d-flex">

                                <div class="thumbnail-container">
                                    <button class="scroll-up scroll sLeft"><span class="main-icon">▲</span> <span
                                            class="resp-icon">◄</span></button>
                                    <div class="thumbnail">
                                        <!-- Thumbnails will be dynamically populated -->
                                    </div>
                                    <button class="scroll-down scroll sRight"><span class="main-icon">▼</span><span
                                            class="resp-icon">►</span></button>
                                </div>
                            </div>
                            <div
                                class="col-lg-9 border-1p d-flex justify-content-center align-items-center position-relative">
                                <div class="position-absolute wishlist-icon">
                                    <div class="wishlist-icon-btn">
                                        <svg width="20" height="18" viewBox="0 0 18 16">
                                            <path
                                                d="M9.01163699,14.9053769 C8.72930024,14.7740736 8.41492611,14.6176996 8.07646224,14.4366167 C7.06926649,13.897753 6.06198912,13.2561336 5.12636931,12.5170512 C2.52930452,10.4655288 1.00308384,8.09476443 1.00000218,5.44184117 C0.997549066,2.99198843 2.92175104,1.01242822 5.28303025,1.01000225 C6.41066623,1.00972036 7.49184369,1.4629765 8.28270844,2.2678673 L8.99827421,2.9961237 L9.71152148,2.26559643 C10.4995294,1.45849728 11.5791258,1.0023831 12.7071151,1.00000055 L12.7060299,1.00000225 C15.0693815,0.997574983 16.9967334,2.97018759 17.0000037,5.421337 C17.0038592,8.07662382 15.4809572,10.4530151 12.8850542,12.5121483 C11.9520963,13.2521931 10.9477036,13.8951276 9.94340074,14.4354976 C9.60619585,14.6169323 9.29297309,14.7736855 9.01163699,14.9053769 Z"
                                                stroke="#2D2D2D" stroke-width="1" />
                                        </svg>
                                    </div>
                                </div>
                                <section class="mainImage">
                                    <!-- Main image -->
                                </section>
                            </div>
                        </div>
                        <div class="row py-2 py-lg-3  mb-2 mb-lg-0">
                            <div class="col-lg-2"></div>
                            <div class="col-lg-10 offset-lg-2 text-center">
                                <div class="button_wrap mb-sm-24 button_wrapowiehgo">
                                    <div class="row row-gap-1">
                                        <div class="col-lg-6 mb-sm-16 ps-1" id="add-to-cart-wrapper">
                                            @if ($productInCart)
                                                <a href="{{ route('cart_page') }}"
                                                    class="product-buy-btn2  text-center d-block w-100  cursor-pointer go-to-cart"><span
                                                        class="me-3"><i class="fa fa-cart-plus"></i></span>Go
                                                    To
                                                    Cart</a>
                                            @else
                                                <button type="button" onclick="addToCart({{ $product->product_id }})"
                                                    class="product-cart-btn btn-primary goc-w-100 h-100"
                                                    data-bs-toggle="offcanvas" data-bs-target=".cart-offcanvas"><span
                                                        class="me-3"><i class="fa fa-cart-plus"></i></span>Add to
                                                    cart</button>
                                            @endif
                                        </div>
                                        <div class="col-lg-6">
                                            <a href="/product-checkout/{{ Crypt::encryptString($product->product_id) }}/product"
                                                class="product-buy-btn goc-w-100"><span class="OGrnIL me-3"><i
                                                        class="fa fa-bolt"></i></span>Buy
                                                Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-4 pt-4">
                    <div>
                        <div class="sticky-product-name">
                            <h1 class="product-inner-product-name">{{ $product->prod_name }}</h1>
                            <div class="bm-primary mb-3 align-items-baseline d-lg-flex">
                                <p class="fs-14 mb-0  color-paragraph"><span class="color-tomato">Brand:
                                    </span> {{ $product->brand_name }}</p>

                                @php
                                    $ratingsCount = getProductRatingsCount($product->product_id);
                                    $reviewsCount = getProductReviewsCount($product->product_id);
                                    $rrating = getProductreviewRating($product->product_id);
                                    // dd($rrating);
                                    $oneStarRating = getStarCount($product->product_id, 1);
                                    $twoStarRating = getStarCount($product->product_id, 2);
                                    $threeStarRating = getStarCount($product->product_id, 3);
                                    $fourStarRating = getStarCount($product->product_id, 4);
                                    $fiveStarRating = getStarCount($product->product_id, 5);
                                    $sumRatings =
                                        $oneStarRating +
                                        $twoStarRating +
                                        $threeStarRating +
                                        $fourStarRating +
                                        $fiveStarRating;

                                    $fiveStarWidth = $sumRatings ? ($fiveStarRating / $sumRatings) * 100 : 0;
                                    $fourStarWidth = $sumRatings ? ($fourStarRating / $sumRatings) * 100 : 0;
                                    $threeStarWidth = $sumRatings ? ($threeStarRating / $sumRatings) * 100 : 0;
                                    $twoStarWidth = $sumRatings ? ($twoStarRating / $sumRatings) * 100 : 0;
                                    $oneStarWidth = $sumRatings ? ($oneStarRating / $sumRatings) * 100 : 0;
                                    $averageRating = $sumRatings
                                        ? ($fiveStarRating * 5 +
                                                $fourStarRating * 4 +
                                                $threeStarRating * 3 +
                                                $twoStarRating * 2 +
                                                $oneStarRating * 1) /
                                            $sumRatings
                                        : 0;
                                @endphp

                                <div class="ms-lg-4">
                                    @if ($ratingsCount > 0 || $reviewsCount > 0)
                                        <span class="modal-star fs-14 bg-green">{{ number_format($averageRating, 1) }}
                                            ★</span>
                                        <span class="modal-review-name mb-1 d-inline-block ms-2">
                                            {{ $ratingsCount }} Ratings&nbsp; &amp;&nbsp;{{ $reviewsCount }} Reviews
                                        </span>
                                    @else
                                        <span class="modal-star fs-14 bg-green">0 ★</span>
                                        <span class="modal-review-name mb-1 d-inline-block ms-2">0 Ratings&nbsp;
                                            &amp;&nbsp;0 Reviews</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div>
                            <ul class="product-inner-page-list list-unstyled mb-4 ">
                                @php
                                    $get_product_bullets = get_product_bullets($product->product_id);
                                @endphp
                                @foreach ($get_product_bullets as $bullet)
                                    <li>{!! $bullet->bullet_point !!}</li>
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
                                                <span
                                                    class="old-price text-decoration-line-through me-1">₹{{ $product->product_mrp }}</span>
                                                <span class="new-price fs-2 w-600">₹{{ $product->our_price }}</span>
                                            </div>
                                            <div>
                                                <span class="fs-13  d-inline-block me-2">(Inclusive of All
                                                    Taxes)</span>
                                            </div>
                                            <div>
                                                <span class="fs-14  color-tomato d-inline-block me-2">Only
                                                    Few
                                                    Items
                                                    Left In Stock</span>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <p class="fs-14 discount-bg ">
                                                {{ calculate_percentage($product->product_mrp, $product->our_price) }}%
                                                <br>
                                                Off
                                            </p>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex justify-content-lg-end where-to-buy-img">
                                        @php
                                            $get_product_badge = get_product_badge($product->badge_id);
                                        @endphp
                                        @foreach ($get_product_badge as $index => $badge)
                                            @if ($index < 3)
                                                <div class="me-3">
                                                    <img src="{{ asset('assets/badge_image_thumbnails') }}/{{ $badge->badge_thumbnail }}"
                                                        alt="img" title="img">
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-product">
                            <div class="row">
                                <div class="col-lg-12">
                                    <span class="d-block  font-600 fs-14">Related Intervention</span>
                                </div>
                            </div>
                            @php
                                $get_product_intervention = get_product_intervention($product->intervention_id);
                            @endphp
                            <!-- rc product-card  -->
                            <div
                                class=" mt-3 rc-product-card d-flex justify-content-start align-items-center gap-4 flex-wrap">
                                @foreach ($get_product_intervention as $intervention)
                                    @if ($index < 4)
                                        <div class="d-flex flex-column align-items-center gap-1 " data-toggle="tooltip"
                                            data-html="true"
                                            title="Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus minima ab ducimus.">
                                            <a href="#"> <img
                                                    src="{{ asset('assets/intervention_image_thumbnails') }}/{{ $intervention->intervention_thumbnail }}"
                                                    alt="img" class="img-fluid"></a>
                                            <p class="fs-12 text-center">Lorem <br> ipsum dolor</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <!-- where to buy start -->

                        <!-- where to buy end -->
                        <!-- check-pin start  -->
                        <div>
                            <div class="row align-items-center">
                                <div class="col-lg-2 col-md-3 col-sm-3 col-3">
                                    <span class="d-block  font-600 col-fade fs-14 text-muted">Delivery</span>
                                </div>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-9">
                                    <div class="position-relative">
                                        <span class="del-location"><i class="fa fa-location-arrow"></i></span>
                                        <input type="text" class="goc-del-input border-0"
                                            placeholder="Enter Delivery Pincode">
                                        <span class="check fs-14">Check</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-5 offset-md-3 offset-sm-3  offset-lg-2">
                                    <p class="mb-0 ex-del text-muted">Delivery in 2 Days, Wednesday</p>
                                    <span class="order-time fs-12 text-muted">if ordered before 3:10 PM</span>
                                </div>
                            </div>
                        </div>
                        <!-- check pin end  -->
                        <!-- text-input  -->
                        @if ($product->product_type == 'Variant')
                            @if ($product->text_input == 'Yes')
                                <div class="row align-items-center mt-3">
                                    <div class="col-lg-2 col-md-3 col-sm-3 col-3">
                                        <span class="d-block  font-600 col-fade fs-14 text-muted">Text input</span>
                                    </div>
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-9">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="inputBox position-relative">
                                                    <input type="text" placeholder=" " id="msgOn"
                                                        class="epic-input" maxlength="25">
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
                            <!-- text-input end  -->
                            <!-- product img  -->
                            @php
                                $get_product_style = get_product_style($product->product_id);
                                $style_count = 1;
                                $count_remaining = 0;
                            @endphp
                            @if (count($get_product_style) > 0)
                                <div class="my-4">
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <span class="d-block  col-fade font-600 fs-14 text-muted">Color</span>
                                        </div>
                                        <div class="col-lg-10">
                                            <div>
                                                <!-- show section -->
                                                <div class="product-color-choice-img">
                                                    <div class="">
                                                        <form action="">
                                                            <div class="d-flex flex-wrap align-items-center">
                                                                @foreach ($get_product_style as $style)
                                                                    @if ($style_count <= 4)
                                                                        <div class="color-choice-container">
                                                                            <input type="radio"
                                                                                class="product-color-img" name="color-img"
                                                                                id="one" checked="true">
                                                                            <label for="one">
                                                                                <img src="assets/img/product-img.webp"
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
                                                                        <span class="more-anchor"
                                                                            id="moreProductColorImg">+
                                                                            {{ $count_remaining }}
                                                                            more</span>
                                                                    </div>
                                                                    <!-- hide section start  -->
                                                                    <div class="hide-product-color-choice-img mt-3 d-none">
                                                                        <div class="d-flex flex-wrap">
                                                                            @foreach ($get_product_style as $style)
                                                                                @if ($add_more_count > 4)
                                                                                    <div class="color-choice-container">
                                                                                        <input type="radio"
                                                                                            class="product-color-img"
                                                                                            name="color-img"
                                                                                            id="one" checked="true">
                                                                                        <label for="one">
                                                                                            <img src="{{ asset('assets/style_image_thumbnails') }}/{{ $style->style_images }}"
                                                                                                class="img-fluid"
                                                                                                alt="img"
                                                                                                title="img">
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
                                                                    <!-- hide section end  -->
                                                                @endif
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- product img end  -->
                            <!-- plane product color  -->
                            @if ($product->color_id != null || $product->color_id != '' || $product->color_id != 0)
                                @php
                                    $get_product_variant_color = get_product_variant_color($product->color_id);
                                @endphp
                                <div>
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <span class="d-block col-fade  font-600 fs-14 text-muted">Color</span>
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
                                                <div class="product-plane-color d-flex">
                                                    @foreach ($get_product_variant_color as $color)
                                                        <div class="color-choice-container">
                                                            <input type="radio" class="product-color-img"
                                                                name="color-img" id="pcone" checked="true">
                                                            <label for="pcone" title="{{ $color->color_name }}">
                                                                <span
                                                                    style="background-color:{{ $color->color_code }};"></span>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- plane product color end  -->
                            <!-- size start like M, L and XL  -->
                            @if ($product->size_id != null || $product->size_id != '')
                                @php
                                    $explode_size = explode(',', $product->size_id);
                                @endphp
                                <div class="mt-4">
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <span class="d-block col-fade  font-600 fs-14 text-muted">Size</span>
                                        </div>
                                        <div class="col-lg-10">
                                            <div class="d-flex product-size-container">
                                                <div class="">
                                                    @foreach ($explode_size as $size)
                                                        <span
                                                            class="product-size-card size-active">{{ $size }}</span>
                                                    @endforeach
                                                    {{-- <span class="product-size-card size-out-of-stoke">M</span>
                                                    <span class="product-size-card">L</span>
                                                    <span class="product-size-card">XL</span> --}}
                                                    <span class="more-anchor" data-bs-toggle="modal"
                                                        data-bs-target="#sizeChart">Size Chart <img
                                                            src="{{ asset('assets/img/scale.svg') }}"
                                                            class="img-fluid ms-1"> </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- size end  -->
                            <!-- size like large, small  -->

                            <div class="mt-4">
                                <div class="row">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Size</span>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="d-flex product-size-container">
                                            <div class="">
                                                <span class="product-size-card">Small</span>
                                                <span class="product-size-card size-out-of-stoke">Large</span>
                                                <span class="product-size-card size-active">xtra large</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- size end  -->
                            <!-- size like GB, Mb  -->
                            <div class="mt-4">
                                <div class="row">
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Size</span>
                                    </div>
                                    <div class="col-lg-10">
                                        <div class="d-flex product-size-container">
                                            <div class="">
                                                <span class="product-size-card size-active">120 gb</span>
                                                <span class="product-size-card size-out-of-stoke">2 gb</span>
                                                <span class="product-size-card">30 gb</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- size end  -->
                        @endif
                        <!-- Description start  -->
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-lg-2">
                                    <span class="d-block col-fade  font-600 fs-14">Description</span>
                                </div>
                                <div class="col-lg-10">
                                    <p class="product-paragraph">{!! $product->prod_description !!}</p>
                                    <div class="dec-hidesec d-none">
                                        <p class="product-paragraph">The Infinix INBook Y1 Plus Neo laptop is
                                            powered
                                            by
                                            the
                                            Intel Celeron N5100 Quad Core processor with 8 GB of RAM and 512 GB of
                                            storage
                                            to ensure smooth and fast performance. It has a large 39.62 cm (15.6)
                                            FHD
                                            Display to give you an immersive viewing experience. This lightweight
                                            laptop
                                            can
                                            be carried with you so that you can work from anywhere. It comes with a
                                            long-lasting battery which allows you to work all day long without
                                            having to
                                            recharge the laptop every now and then. The 45 W USB Type-C fast charger
                                            can
                                            charge the system up to 75% in about 60 minutes to save time. You can
                                            also
                                            charge your smartphone with the Type-C USB cable which makes it easy for
                                            you
                                            while travelling. </p>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-baseline">
                                            <span class="more-anchor  mb-3  dec-show-more">Show More <span
                                                    class="ms-2 fs-10"><i class="fa fa-chevron-down"></i></span></span>
                                        </div>
                                    </div>
                                    <div class="show-less d-none">
                                        <div class="d-flex align-items-baseline">
                                            <span class="more-anchor mb-3  dec-show-less">Show Less <span
                                                    class="ms-2 fs-10"><i class="fa fa-chevron-up"></i></span></span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Description end  -->
                        <!-- safety section  -->
                        <!-- Description start  -->
                        @if ($product->safety_id != 0)
                            <div class="mt-4">
                                <div class="row">
                                    @php
                                        $get_product_safety = get_product_safety($product->safety_id);
                                    @endphp
                                    <div class="col-lg-2">
                                        <span class="d-block col-fade  font-600 fs-14">Safety Info</span>
                                    </div>
                                    <div class="col-lg-10">
                                        <p class="product-paragraph"> {!! $get_product_safety->safety_description !!}</p>
                                        <div class="sep-hidesec">
                                            <p class="product-paragraph d-none">The Infinix INBook Y1 Plus Neo laptop
                                                is
                                                powered by
                                                the
                                                Intel Celeron N5100 Quad Core processor with 8 GB of RAM and 512 GB of
                                                storage
                                                to ensure smooth and fast performance. It has a large 39.62 cm (15.6)
                                                FHD
                                                Display to give you an immersive viewing experience. This lightweight
                                                laptop
                                                can
                                                be carried with you so that you can work from anywhere. It comes with a
                                                long-lasting battery which allows you to work all day long without
                                                having to
                                                recharge the laptop every now and then. The 45 W USB Type-C fast charger
                                                can
                                                charge the system up to 75% in about 60 minutes to save time. You can
                                                also
                                                charge your smartphone with the Type-C USB cable which makes it easy for
                                                you
                                                while travelling. </p>
                                        </div>
                                        <div>
                                            <div class="d-flex align-items-baseline">
                                                <span class="more-anchor mb-3  sep-show-more">Show More <span
                                                        class="ms-2 fs-10"><i
                                                            class="fa fa-chevron-down"></i></span></span>
                                            </div>
                                        </div>
                                        <div class="d-none">
                                            <div class="d-flex align-items-baseline">
                                                <span class="more-anchor mb-3  sep-show-less">Show Less <span
                                                        class="ms-2 fs-10"><i class="fa fa-chevron-up"></i></span></span>
                                            </div>
                                        </div>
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
                                    <ul class="nav nav-tabs border-0">
                                        <li class="nav-item">
                                            <a href="#addInfo1" class="nav-link active add-info"
                                                data-bs-toggle="tab">Specification</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#addInfo2" data-bs-toggle="tab" class="nav-link add-info">Additional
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
                                    <div class="tab-pane active" id="addInfo1">
                                        <div class="mt-4">
                                            @foreach ($get_product_specification as $specificaiton)
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <span
                                                            class="d-block col-fade  font-600 fs-14 text-muted">{{ $specificaiton->specification_name }}</span>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <p class="product-paragraph">
                                                            {{ $specificaiton->specification_description }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div>
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor mb-3 ps-3 add-info-one-show-more">Show
                                                        More
                                                        <span class="ms-2 fs-10"><i
                                                                class="fa fa-chevron-down"></i></span></span>
                                                </div>
                                            </div>
                                            <div class=" d-none">
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor mb-3 ps-3 add-info-one-show-less">Show
                                                        Less
                                                        <span class="ms-2 fs-10"><i
                                                                class="fa fa-chevron-up"></i></span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- second tab  -->
                                    <div class="tab-pane" id="addInfo2">
                                        <div class="mt-4">
                                            @foreach ($get_product_addinfo as $addinfo)
                                                <div>
                                                    <div class="row">
                                                        <div class="col-lg-3">
                                                            <span
                                                                class="d-block col-fade  font-600 fs-14 text-muted">{{ $addinfo->addi_info_name }}</span>
                                                        </div>
                                                        <div class="col-lg-9">
                                                            <p class="product-paragraph">
                                                                {{ $addinfo->addi_info_description }} </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div>
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor mb-3  add-info-two-show-more">Show
                                                        More
                                                        <span class="ms-2 fs-10"><i
                                                                class="fa fa-chevron-down"></i></span></span>
                                                </div>
                                            </div>
                                            <div class="d-none">
                                                <div class="d-flex align-items-baseline">
                                                    <span class="more-anchor mb-3  add-info-two-show-less">Show
                                                        Less
                                                        <span class="ms-2 fs-10"><i
                                                                class="fa fa-chevron-up"></i></span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- Additional information end  -->
                        <!-- Frequently Bought Together start  -->
                        @isset($UpsellingProduct)
                            <div>
                                <div class="row border-py">
                                    <div class="col-lg-12">
                                        <span class="add-info">Frequently Bought Together</span>
                                    </div>
                                </div>
                                <!-- card start  -->
                                <div class="my-4">
                                    <div class="row">
                                        <div class="col-lg-4 d-none d-lg-block d-md-block">
                                            <div class="fbuy-crad
                                        <?php
                                        if (isset($UpsellingProduct)) {
                                            echo 'plus-icon';
                                        }
                                        ?>">
                                                <div class="fbuy-img text-center">
                                                    <a href="#"><img
                                                            src="{{ asset('assets/product_image') }}/{{ $get_product_images[0]->image_name }}"
                                                            alt=""></a>
                                                </div>
                                                <div>
                                                    <a href="#"
                                                        class="fbuy-title-link d-block">{{ substr($product->prod_name, 0, 64) }}</a>
                                                    <span class="modal-star bg-green">4.9 ★</span><span
                                                        class="modal-review-name ms-2">(728)</span>
                                                </div>
                                                <div class="mt-2">
                                                    <span class="d-block fs-6">₹{{ $product->our_price }} <span
                                                            class="col-fade fs-12 text-decoration-line-through text-muted">₹{{ $product->product_mrp }}</span></span>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $totalAddons = 0;
                                            $totalPrice = 0;
                                            $UpsellingProduct = getUpsellingProductById($product->product_id);
                                        @endphp
                                        @isset($UpsellingProduct)
                                            @if ($UpsellingProduct[0] !== 'NA')
                                                @forelse ($UpsellingProduct as $id)
                                                    @php

                                                        $UpsellingProduct = getProductDetailsById($id);
                                                        $image = get_product_details($UpsellingProduct->product_id);
                                                        // dd($image->image_name);
                                                        $totalAddons++;
                                                        // dd($UpsellingProduct->our_price);
                                                        $totalPrice += $UpsellingProduct->our_price;

                                                    @endphp
                                                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                                                        <div class="fbuy-crad {{ $loop->last ? '' : 'plus-icon' }}  ">
                                                            <div class="form-check f-buy-checkbox">
                                                                <input class="form-check-input" type="checkbox" id="check1"
                                                                    name="option1" value="something" checked="">

                                                            </div>
                                                            <div class="fbuy-img  text-center">
                                                                <a href="#"><img
                                                                        src="{{ asset('assets/product_image') }}/{{ $image->image_name }}"
                                                                        alt=""></a>
                                                            </div>
                                                            <div>
                                                                <a href="#"
                                                                    class="fbuy-title-link d-block">{{ substr($UpsellingProduct->prod_name, 0, 64) }}</a>
                                                                <span class="modal-star bg-green">4.9 ★</span><span
                                                                    class="modal-review-name ms-2">(728)</span>
                                                            </div>
                                                            <div class="mt-2">
                                                                <span class="d-block fs-6">₹{{ $UpsellingProduct->our_price }}
                                                                    <span
                                                                        class="col-fade fs-12 text-decoration-line-through text-muted">₹{{ $UpsellingProduct->product_mrp }}</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                @endforelse
                                            @else
                                            @endif
                                        @endisset
                                    </div>
                                    <!-- f-buy price check  -->
                                    <div class="mt-4">
                                        <div class="row align-items-center">
                                            <div class="col-lg-7">
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                        <div class="f-buy-subtotal add-plus">
                                                            <span class="modal-review-name">1 Item</span>
                                                            <span class="d-block  fs-6">₹{{ $product->our_price }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                        <div class="f-buy-subtotal add-eq">
                                                            <span class="modal-review-name">{{ $totalAddons }} Addons</span>
                                                            <span class="d-block  fs-18">₹{{ $totalPrice }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                        <div class="f-buy-subtotal">
                                                            <span class="modal-review-name">Total</span>
                                                            <span
                                                                class="d-block  fs-18">₹{{ number_format($totalPrice + $product->our_price, 2) }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="col-lg-4 mt-lg-0 mt-md-0 mt-3 offset-lg-1 text-lg-end text-md-end text-center">
                                                <button type="button" class="product-cart-btn w-auto-goc">Add
                                                    {{ $totalAddons + 1 }} Items
                                                    to
                                                    Cart</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end  -->
                            </div>
                        @endisset
                        <!-- Frequently Bought Together end  -->
                        <!-- review and ratings start  -->
                        <div>
                            <div class="row border-py align-items-center">
                                <div class="col-lg-8 col-md-8 col-sm-6 col-6">
                                    <span class="add-info">Ratings &amp; Reviews</span>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-6 text-end">
                                    @php
                                        $rrating = getProductreviewRating($product->product_id);
                                    @endphp
                                    @if (Auth::check())
                                        @php
                                            $checkOrderStatus = getProductBuyOrNot(
                                                Auth::user()->u_id,
                                                $product->product_id,
                                            );
                                            $checkReviewStatus = getProductReviewGivenOrNot(
                                                Auth::user()->u_id,
                                                $product->product_id,
                                            );
                                            // dd($checkReviewStatus);
                                            // $reviewStatus = getProduct
                                            // $rrating = getProductreviewRating($product->product_id);
                                            // dd(count($rrating));
                                        @endphp
                                        @if ($checkOrderStatus == true)
                                            @if (count($checkReviewStatus) > 0)
                                                <button type="btn" id="editRateProductModal"
                                                    onclick="editRateProductModal({{ Auth::user()->u_id }},{{ $product->product_id }},{{ $checkReviewStatus }})"
                                                    class="onefpqifnep border-1p">Rate
                                                    Product</button>
                                            @else
                                                <button type="btn" id="rateProductModal"
                                                    onclick="rateProductModal({{ Auth::user()->u_id }},{{ $product->product_id }})"
                                                    class="onefpqifnep border-1p">Rate
                                                    Product</button>
                                            @endif
                                        @else
                                            <button type="btn" id="rate-product-lwkqe"
                                                class="onefpqifnep border-1p">Buy the product To Give Rating</button>
                                        @endif
                                    @else
                                    @endif
                                </div>
                            </div>
                            @if (count($rrating) > 0)
                                <!-- review  -->
                                <div class="row mt-4">
                                    @php
                                        $ratingsCount = getProductRatingsCount($product->product_id);
                                        $reviewsCount = getProductReviewsCount($product->product_id);
                                        $rrating = getProductreviewRating($product->product_id);
                                        // dd($rrating);
                                        $oneStarRating = getStarCount($product->product_id, 1);
                                        $twoStarRating = getStarCount($product->product_id, 2);
                                        $threeStarRating = getStarCount($product->product_id, 3);
                                        $fourStarRating = getStarCount($product->product_id, 4);
                                        $fiveStarRating = getStarCount($product->product_id, 5);
                                        $sumRatings =
                                            $oneStarRating +
                                            $twoStarRating +
                                            $threeStarRating +
                                            $fourStarRating +
                                            $fiveStarRating;

                                        $fiveStarWidth = $sumRatings ? ($fiveStarRating / $sumRatings) * 100 : 0;
                                        $fourStarWidth = $sumRatings ? ($fourStarRating / $sumRatings) * 100 : 0;
                                        $threeStarWidth = $sumRatings ? ($threeStarRating / $sumRatings) * 100 : 0;
                                        $twoStarWidth = $sumRatings ? ($twoStarRating / $sumRatings) * 100 : 0;
                                        $oneStarWidth = $sumRatings ? ($oneStarRating / $sumRatings) * 100 : 0;
                                        $averageRating = $sumRatings
                                            ? ($fiveStarRating * 5 +
                                                    $fourStarRating * 4 +
                                                    $threeStarRating * 3 +
                                                    $twoStarRating * 2 +
                                                    $oneStarRating * 1) /
                                                $sumRatings
                                            : 0;
                                    @endphp
                                    <div class="col-lg-8">
                                        <div class="row align-items-center">
                                            <div class="col-lg-3 text-center">
                                                <div>
                                                    <span class="rate-anly">{{ number_format($averageRating, 1) }} <span
                                                            class="">★</span></span>
                                                </div>
                                                <p class="fs-13 color-6a text-muted">{{ $ratingsCount }} Ratings &amp;
                                                    {{ $reviewsCount }} Reviews</p>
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
                                                                        style="width: {{ $fiveStarWidth }}%;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span
                                                                    class="fs-13 color-6a text-muted">{{ $fiveStarRating }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <div>
                                                                <span class="star-indicator">4 ★</span>
                                                            </div>
                                                            <div class="w-75">
                                                                <div class="rateing-bar-bg">
                                                                    <span class="bg-green rateing-bar-data"
                                                                        style="width: {{ $fourStarWidth }}%;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span
                                                                    class="fs-13 color-6a text-muted">{{ $fourStarRating }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <div>
                                                                <span class="star-indicator">3 ★</span>
                                                            </div>
                                                            <div class="w-75">
                                                                <div class="rateing-bar-bg">
                                                                    <span class="bg-green rateing-bar-data"
                                                                        style="width: {{ $threeStarWidth }}%;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span
                                                                    class="fs-13 color-6a text-muted">{{ $threeStarRating }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <div>
                                                                <span class="star-indicator">2 ★</span>
                                                            </div>
                                                            <div class="w-75">
                                                                <div class="rateing-bar-bg">
                                                                    <span class="bg-yellow rateing-bar-data"
                                                                        style="width: {{ $twoStarWidth }}%;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span
                                                                    class="fs-13 color-6a text-muted">{{ $twoStarRating }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <div>
                                                                <span class="star-indicator">1 ★</span>
                                                            </div>
                                                            <div class="w-75">
                                                                <div class="rateing-bar-bg">
                                                                    <span class="bg-tomato rateing-bar-data"
                                                                        style="width: {{ $oneStarWidth }}%;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span
                                                                    class="fs-13 color-6a text-muted">{{ $oneStarRating }}</span>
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
                                                        <span>{{ number_format($averageRating, 1) }}</span>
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
                                <!-- review photos and end -->
                                <!-- comments with photo video start  -->
                                <div class="product-comments">
                                    @forelse ($rrating as $item)
                                        @php
                                            // dd($item);
                                        @endphp
                                        <div class="single-product-comment">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div>
                                                        <span class="modal-star bg-green">{{ $item->r_rating }} ★</span>
                                                        <span class="review-modal-headline">
                                                            @if ($item->r_rating == 1)
                                                                Poor
                                                            @elseif ($item->r_rating == 2)
                                                                Average
                                                            @elseif ($item->r_rating == 3)
                                                                Good
                                                            @elseif ($item->r_rating == 4)
                                                                Very Good
                                                            @elseif ($item->r_rating == 5)
                                                                Fabulous!
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <div class="my-2 fs-14">
                                                        @if ($item->r_title != null || $item->r_title != '')
                                                            <p class="mb-0 font-600">{{ $item->r_title }}</p>
                                                        @endif
                                                        <p class="mb-0 font-400">{{ $item->r_msg }}</p>
                                                    </div>
                                                </div>
                                                <!-- review comment img  -->
                                                @if (count($item->rgalleries))
                                                    <div class="row mt-2">
                                                        <div class="col-lg-12">
                                                            <div class="review-section-with-img">
                                                                @forelse ($item->rgalleries as $img)
                                                                    @php
                                                                        // dd($img)
                                                                    @endphp
                                                                    <div class="review-img-container"
                                                                        data-bs-toggle="modal"
                                                                        onclick="openReviewModal(event, {{ $item->r_id }},{{ $img->rimg_id }}, this)">
                                                                        <img class="review-section-with-img-src"
                                                                            src="{{ asset('assets/review_image') }}/{{ $img->rimg_media }}"
                                                                            alt="">
                                                                    </div>
                                                                @empty
                                                                @endforelse
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="row mt-lg-0 my-2">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                        <div>
                                                            @php
                                                                $name = get_author_data($item->u_id);
                                                                // dd($name->name);
                                                            @endphp
                                                            <span class="modal-review-name">{{ $name->name }}</span>
                                                            <svg width="14" height="14" viewBox="0 0 12 12"
                                                                xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                                <g>
                                                                    <circle cx="6" cy="6" r="6"
                                                                        fill="#878787">
                                                                    </circle>
                                                                    <path stroke="#FFF" stroke-width="1.5"
                                                                        d="M3 6l2 2 4-4" fill="#26BC4E"></path>
                                                                </g>
                                                            </svg>
                                                            @php

                                                                $dateTimeString = trim(
                                                                    str_replace(
                                                                        ['am', 'pm'],
                                                                        '',
                                                                        $item->r_date .
                                                                            ' ' .
                                                                            substr($item->r_time, 0, 5),
                                                                    ),
                                                                );
                                                                $postDate = Carbon::createFromFormat(
                                                                    'Y-m-d H:i',
                                                                    $item->r_date . ' ' . substr($item->r_time, 0, 5),
                                                                    'Asia/Kolkata',
                                                                );
                                                                $currentDateTime = Carbon::now('Asia/Kolkata');
                                                                // dd($postDate, $currentDateTime);
                                                                $interval = $postDate->diff($currentDateTime);
                                                                if ($interval->y > 0) {
                                                                    $timeDifference =
                                                                        $interval->y .
                                                                        ' year' .
                                                                        ($interval->y > 1 ? 's' : '') .
                                                                        ' ago';
                                                                } elseif ($interval->m > 0) {
                                                                    $timeDifference =
                                                                        $interval->m .
                                                                        ' month' .
                                                                        ($interval->m > 1 ? 's' : '') .
                                                                        ' ago';
                                                                } elseif ($interval->d > 0) {
                                                                    $timeDifference =
                                                                        $interval->d .
                                                                        ' day' .
                                                                        ($interval->d > 1 ? 's' : '') .
                                                                        ' ago';
                                                                } elseif ($interval->h > 0) {
                                                                    $timeDifference =
                                                                        $interval->h .
                                                                        ' hour' .
                                                                        ($interval->h > 1 ? 's' : '') .
                                                                        ' ago';
                                                                } elseif ($interval->i > 0) {
                                                                    $timeDifference =
                                                                        $interval->i .
                                                                        ' minute' .
                                                                        ($interval->i > 1 ? 's' : '') .
                                                                        ' ago';
                                                                } else {
                                                                    $timeDifference = 'just now';
                                                                }
                                                            @endphp
                                                            <p class="d-none modal-review-date-hidden">
                                                                {{ $timeDifference }}</p>
                                                            <span class="blue-tick text-muted fs-13 ms-2">Certified
                                                                Buyer</span>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            @else
                                <p>Product is yet to be rated !</p>
                            @endif
                            <!-- comments with photo video end  -->
                            <!-- QA start  -->
                            <div>
                                <div class="row align-items-baseline border-py">
                                    <div class="col-lg-7">

                                        <span class="add-info">Questions and Answers </span>

                                    </div>
                                    <div class="col-lg-5 text-lg-end">
                                        @if (Auth::check())
                                            <button type="btn" id="ask-now-ajkfn" class="onefpqifnep border-1p"
                                                data-bs-toggle="modal" onclick="openAskQuestionsModal()">Ask
                                                Now</button>
                                        @else
                                            <button type="btn" id="ask-now-ajkfn" class="onefpqifnep border-1p">Login
                                                to Ask
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <!-- card  -->
                                @isset($product->question)
                                    @php
                                        // dd($product->question);
                                    @endphp
                                    @forelse ($product->question->take(3) as $qn)
                                        @php
                                            // dd($qn);
                                            // $author=
                                        @endphp
                                        <div class="single-qa">
                                            <div class="row py-3">
                                                <div class="col-lg-12">
                                                    <!-- card start  -->
                                                    <div>
                                                        <div class="d-flex justify-content-between cursor-pointer">
                                                            <p class="product-paragraph mb-2 ps-0 fs-16">Q:
                                                                {{ $qn->q_msg }}
                                                            </p>
                                                            @if (Auth::check())
                                                                <span
                                                                    onclick="OpenansModal(event,{{ $qn->q_id }}, this)">Answer</span>
                                                            @else
                                                                <span>Login to Answer</span>
                                                            @endif
                                                        </div>
                                                        @isset($qn->answer)
                                                            @php
                                                                // Separate admin answers and other answers
                                                                $adminAnswers = $qn->answer->filter(
                                                                    fn($ans) => $ans->author->role_id === 1,
                                                                );
                                                                $otherAnswers = $qn->answer->filter(
                                                                    fn($ans) => $ans->author->role_id !== 1,
                                                                );

                                                                // Merge admin answers first, then other answers
                                                                $sortedAnswers = $adminAnswers
                                                                    ->merge($otherAnswers)
                                                                    ->take(2);
                                                            @endphp
                                                            @forelse ($sortedAnswers as $ans)
                                                                <p class="product-paragraph mb-0 ps-0 fs-16">A:
                                                                    {{ $ans->ans_msg }}</p>
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                                    <div>
                                                                        <span
                                                                            class="modal-review-name">{{ $ans->author->name }}</span>

                                                                        @if ($ans->author->role_id === 1)
                                                                            <img src="{{ asset('assets-frontend/img/settings-512.webp') }}"
                                                                                alt="" style="height: 1.3rem;">
                                                                            <span
                                                                                class="blue-tick text-muted fs-13 ms-2">Admin</span>
                                                                        @else
                                                                            @php
                                                                                $checkUserBuy = checkUserBuyProduct(
                                                                                    $ans->author->role_id,
                                                                                    $product->product_id,
                                                                                );
                                                                            @endphp
                                                                            @if ($checkUserBuy == 'True')
                                                                                <svg width="14" height="14"
                                                                                    viewBox="0 0 12 12"
                                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                                    class="D9ex_b">
                                                                                    <g>
                                                                                        <circle cx="6" cy="6"
                                                                                            r="6" fill="#878787"></circle>
                                                                                        <path stroke="#FFF" stroke-width="1.5"
                                                                                            d="M3 6l2 2 4-4" fill="#26BC4E"></path>
                                                                                    </g>
                                                                                </svg>
                                                                                <span
                                                                                    class="blue-tick text-muted fs-13 ms-2">Certified
                                                                                    Buyer</span>
                                                                            @else
                                                                                <span class="blue-tick text-muted fs-13 ms-2">Goc
                                                                                    User</span>
                                                                            @endif
                                                                        @endif
                                                                       <span class=" badge bg-light text-primary border border-primary-subtle  ms-2" style="font-size: 12px; padding:3px 7px;">parent</span>
                                                                    </div>
                                                                </div>
                                                            @empty
                                                            @endforelse
                                                            @if (count($qn->answer) == 0)
                                                                <p>No Answer Given Yet</p>
                                                            @endif
                                                        @endisset
                                                    </div>
                                                    <!-- card end  -->
                                                </div>
                                            </div>
                                            <div class="row mt-lg-0 mt-2">
                                                {{-- <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                        <div>
                                                            <span class="modal-review-name">{{ $ans->author->name }}</span>

                                                            @if ($ans->author->role_id === 1)
                                                                <img src="{{ asset('assets-frontend/img/settings-512.webp') }}" alt="" style="height: 1.3rem;"><span
                                                                    class="blue-tick text-muted fs-13 ms-2">Admin</span>
                                                            @else
                                                                @php
                                                                    $checkUserBuy = checkUserBuyProduct(
                                                                        $ans->author->role_id,
                                                                        $product->product_id,
                                                                    );
                                                                                                                                    @endphp
                                                                @if ($checkUserBuy == 'True')
                                                                    <svg width="14" height="14" viewBox="0 0 12 12"
                                                                        xmlns="http://www.w3.org/2000/svg" class="D9ex_b">
                                                                        <g>
                                                                            <circle cx="6" cy="6" r="6"
                                                                                fill="#878787">
                                                                            </circle>
                                                                            <path stroke="#FFF" stroke-width="1.5"
                                                                                d="M3 6l2 2 4-4" fill="#26BC4E"></path>
                                                                        </g>
                                                                    </svg><span
                                                                        class="blue-tick text-muted fs-13 ms-2">Certified
                                                                        Buyer</span>
                                                                @else
                                                                    <span class="blue-tick text-muted fs-13 ms-2">Goc
                                                                        User</span>
                                                                @endif
                                                            @endif

                                                        </div>
                                                    </div> --}}
                                            </div>
                                        </div>

                                        @empty
                                            <p>No questions asked.</p>
                                        @endforelse
                                    @endisset

                                </div>
                                <!-- QA end  -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="sec-pad  light-blue-bg">
            <div class="p-container">
                <span class="product-inner-product-name text-center d-block mb-5">You Might Be Interested In</span>

                <div class="blog-slider owl-carousel owl-theme">
                    @php
                        $interventions = Relatedinterventions($product->intervention_id);
                        // dd($interventions);
                    @endphp
                    @forelse ($interventions as $item)
                        @php
                            $intervention = get_intervention_From_Intervention_Id($item);
                            // dd($intervention);
                            $listProduct_ids = get_all_product_from_intervention($item);
                            // dd($listProduct_ids);
                            $percentage = get_min_percentage_from_product_list($listProduct_ids);
                            // dd($percentage);
                            $prod_image = get_Random_product_images_from_product_id($listProduct_ids);
                            // dd($prod_image);
                            $random_image = $prod_image[array_rand($prod_image)];
                            // dd($random_image);
                        @endphp
                        <div class="" data-aos="fade-up" data-aos-duration="800">
                            <div class="might-like-card">
                                <div class="row align-items-center">
                                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12 resposive-image">
                                        <img src="{{ asset('assets/product_image') }}/{{ $random_image }}"
                                            class="img-fluid " alt="">
                                    </div>
                                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12 responsive-context">
                                        <a
                                            class="d-block col-fade  font-600 word-wrap fs-21 ">{{ $intervention->intervention_name }}</a>
                                        <span class="fbuy-title-link d-block w-600">Min
                                            {{ $percentage }}%
                                            Off</span>
                                        <a href="{{ route('product_related_intervention', ['intervention_id' => Crypt::encryptString($intervention->intervention_id)]) }}"
                                            class="m-show-now">

                                            Shop Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    {{-- show same intervetion and related end --}}
                </div>
            </div>
        </section>

        <section class="similar-product pb-5 ">
            <div class="p-container p-2 ">
                <h2 class="text-center mb-4 mt-5">Similar Products</h2>
                <section class="customer-logos slider">
                    @php
                        $categoryIds = explode(',', $product->category_id);
                        $getRelatedProduct = getRelatedProductByCategory($categoryIds);
                        // dd($getRelatedProduct);
                    @endphp
                    @forelse ($getRelatedProduct as $item)
                        @php
                            // dd($item->product_id);
                        @endphp
                        <div class="slide">
                            <div class="fbuy-crad">
                                <div class="fbuy-img text-center">
                                    @php
                                        $pImage = get_product_images($item->product_id);
                                    @endphp
                                    <a
                                        href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img
                                            src="{{ asset('assets/product_image') }}/{{ $pImage[0]->image_name }}"
                                            style="height: 200px;" alt=""></a>
                                </div>
                                <div>
                                    <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"
                                        class="fbuy-title-link d-block">{{ $item->prod_name }}</a>
                                    {{-- limiter about 40 character --}}
                                    <span class="modal-star bg-green">4.9 ★</span><span
                                        class="modal-review-name ms-2">(728)</span>
                                </div>
                                <div class="mt-2">
                                    <span class="d-block fs-6">₹{{ $item->our_price }} <span
                                            class="col-fade fs-12 text-decoration-line-through text-muted">{{ $item->product_mrp }}</span></span>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </section>
            </div>
        </section>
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
                                    <img src="assets/img/size-chart.webp" alt="img" class="img-fluid">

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
                    <button class="goc-close-modal" id="StepTwoClose" type="button" onclick="closeParentModal()">✕</button>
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
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>
                                    <div class="review-img-container" onclick="openSingleReview(event)">
                                        <img src="assets/img/review-img-1webp.webp" alt="">
                                    </div>

                                    <!-- d  -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--step two -->
                <div class="modal-content view-more-step-two-modal d-none" id="newModalContent">
                    <button class="goc-close-modal" id="StepTwoClose" type="button"
                        onclick="closeParentModal(event)">✕</button>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div>
                            <div class="row">
                                <div class="col-lg-7 position-relative">
                                    <div class="review-modal-img-bg">
                                        <img src="assets/img/review-img-1webp.webp" alt="" class="img-fluid">
                                    </div>
                                    <div class="back-to-modal " onclick="backToOldModal()">
                                        <span id="backToUser"><span class="me-2"><i
                                                    class="fa fa-arrow-left"></i></span>Back to user image</span>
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
                                                    <span class="blue-tick text-muted fs-13 ms-2">Certified Buyer</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                <div
                                                    class="modal-like-dislike d-flex justify-content-center align-items-center">
                                                    <svg width="20" height="15" xmlns="http://www.w3.org/2000/svg"
                                                        class="skCrcq">
                                                        <path fill="#c2c2c2" class="_1LIt4y"
                                                            d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="blue-tick me-3 text-muted fs-13 ms-2">100</span>

                                                    <svg width="20" style="-webkit-transform: scaleY(-1);" height="15"
                                                        xmlns="http://www.w3.org/2000/svg" class="skCrcq pkR4jH">
                                                        <path fill="#c2c2c2" class="_1LIt4y"
                                                            d="M9.58.006c-.41.043-.794.32-1.01.728-.277.557-2.334 4.693-2.74 5.1-.41.407-.944.6-1.544.6v8.572h7.5c.45 0 .835-.28 1.007-.665 0 0 2.207-6.234 2.207-6.834 0-.6-.47-1.072-1.07-1.072h-3.216c-.6 0-1.07-.535-1.07-1.07 0-.537.835-3.387 1.006-3.944.17-.557-.107-1.157-.664-1.35-.15-.043-.257-.086-.407-.064zM0 6.434v8.572h2.143V6.434H0z"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="blue-tick text-muted fs-13 ms-2">13</span>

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
        <div class="modal fade modal-responsive  view-more-review-modal" id="newModalContent1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content view-more-step-two-modal">
                    <button class="goc-close-modal" id="StepTwoClose" data-dismiss="modal" type="button"
                        onclick="closeParentModal(event)">✕</button>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div>
                            <div class="row">
                                <div class="col-lg-7 position-relative">
                                    <div class="review-modal-img-bg">
                                        <img src="assets/img/review-img-1webp.webp" alt="" class="img-fluid">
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
                                                    <span class="blue-tick fs-12 text-muted">Certified Buyer</span>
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
        <!-- view more review end  -->
        {{-- side bar cart start  --}}
        <div class="offcanvas offcanvas-end off-40 cart-offcanvas  " tabindex="-1" id="offcanvasRight"
            aria-labelledby="offcanvasRightLabel" style="visibility: hidden;" aria-modal="true" role="dialog">
            <div class="offcanvas-header">
                <h5 id="offcanvasRightLabel"></h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div class="epic-custom-body" id="offcanvasPartialWrapper">

                    @if (isset($cart))
                        @include('frontend.Partials.cart_offcanvas_partial', ['cart' => $cart])
                    @endif

                </div>
            </div>
        </div>
        {{-- side bar cart end  --}}
        {{-- rating modal start --}}
        <div class="modal fade" id="rateProductModalDiv" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="editHostModalContent">
                    <div class="modal-header border-0">
                        <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                            <h5 id="editHostEmail">Rate Product</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body ">
                        <div class="">
                            <fieldset class="star-rating hidelabels">
                                <label for="rating-1">1</label>
                                <input type="radio" class="starRating" id="rating-1" name="rating" data-value="1" />
                                <label for="rating-2">2</label>
                                <input type="radio" class="starRating" id="rating-2" name="rating" data-value="2" />
                                <label for="rating-3">3</label>
                                <input type="radio" class="starRating" id="rating-3" name="rating" data-value="3" />
                                <label for="rating-4">4</label>
                                <input type="radio" class="starRating" id="rating-4" name="rating" data-value="4" />
                                <label for="rating-5">5</label>
                                <input type="radio" class="starRating" id="rating-5" name="rating" data-value="5" />
                            </fieldset>
                            <form action="#" method="POST" id="reviewratingForm">
                                @csrf
                                <input type="hidden" name="product_id" id="p_id" hidden>
                                <input type="hidden" name="star_rating" id="star_rating">
                                <h5 class="card-title">Review this product</h5>

                                <div class="form-group mt-4">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description"name="review_description" placeholder="Description..."
                                        rows="3"></textarea>
                                </div>
                                <div class="form-group mt-4">
                                    <label for="title">Title (optional)</label>
                                    <input type="text" class="form-control" name="review_title" id="title"
                                        value="" placeholder="Review title...">
                                </div>
                                <div class="d-flex align-items-center mt-3">
                                    <div id="imageContainer" class="d-flex flex-wrap">
                                    </div>
                                    <input type="file" id="fileInput" style="display: none;" accept="image/*, video/*"
                                        multiple>
                                    <button type="button" class="btn btn-light border" id="cameraButton">
                                        <i class="fa fa-camera"></i>
                                    </button>
                                    <div class="ms-auto">
                                        <button type="button" id="reviewFormSubmit" class="btn btn-warning">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- rating modal end --}}
        {{-- edit rating modal start --}}
        {{-- rating modal start --}}
        <div class="modal fade" id="editRateProductModalDiv" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="editHostModalContent">
                    <div class="modal-header border-0">
                        <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                            <h5 id="editHostEmail">Rate Product</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body ">
                        <div class="">
                            <fieldset class="star-rating hidelabels">
                                <label for="rating-1">1</label>
                                <input type="radio" class="starRating1" id="rating-1" name="rating" data-value="1" />
                                <label for="rating-2">2</label>
                                <input type="radio" class="starRating1" id="rating-2" name="rating" data-value="2" />
                                <label for="rating-3">3</label>
                                <input type="radio" class="starRating1" id="rating-3" name="rating" data-value="3" />
                                <label for="rating-4">4</label>
                                <input type="radio" class="starRating1" id="rating-4" name="rating" data-value="4" />
                                <label for="rating-5">5</label>
                                <input type="radio" class="starRating1" id="rating-5" name="rating" data-value="5" />
                            </fieldset>
                            <form action="#" method="POST" id="editReviewratingForm" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="user_id" id="u_id" hidden>
                                <input type="hidden" name="product_id" id="p_id" hidden>
                                <input type="hidden" name="review_id" id="review_id" hidden>
                                <input type="hidden" name="star_rating1" id="star_rating1">
                                <h5 class="card-title">Review this product</h5>

                                <div class="form-group mt-4">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description" name="review_description" placeholder="Description..."
                                        rows="3"></textarea>
                                </div>
                                <div class="form-group mt-4">
                                    <label for="title">Title (optional)</label>
                                    <input type="text" class="form-control" name="review_title" id="title"
                                        value="" placeholder="Review title...">
                                </div>
                                <div class="d-flex align-items-center mt-3">
                                    <div id="imageContainer" class="d-flex flex-wrap">
                                    </div>
                                    <input type="file" id="fileInput" style="display: none;" accept="image/*, video/*"
                                        multiple>
                                    <button type="button" class="btn btn-light border" id="cameraButton">
                                        <i class="fa fa-camera"></i>
                                    </button>
                                    <div class="ms-auto">
                                        <button type="button" id="editReviewFormSubmit"
                                            class="btn btn-warning">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- rating modal end --}}
        {{-- edit rating modal end --}}
        {{-- ask question modal start --}}
        <div class="modal fade" id="askQuestionsModal" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="editHostModalContent">
                    <div class="modal-header border-0">
                        <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                            <h5 id="editHostEmail">{{ $product->prod_name }}</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="">
                            <h2>Ask Me</h2>
                            <p class="fs-6">Any query about the product. Ask it.
                            </p>
                            <form action="#" method="post" id="askQuestionForm">
                                @csrf
                                <div class="form-group has-icon mt-4">
                                    <input type="hidden" name="product_id" value="{{ $product->product_id }}"
                                        id="product_id" hidden>
                                    @if (Auth::check())
                                        <input type="hidden" name="u_id" value="{{ Auth::user()->u_id }}"
                                            id="u_id" hidden>
                                    @endif
                                    <input type="text" name="searchText" id="searchText" class="form-control"
                                        placeholder="Ask question">
                                    <i class="fa fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
                                </div>
                                <button type="button" id="questionFormSubmitBtn">submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- ask question modal start --}}
        {{-- answer modal start --}}
        <div class="modal fade" id="OpenansModalDiv" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="editHostModalContent">
                    <div class="modal-header border-0">
                        <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                            <h5 id="editHostEmail">{{ $product->prod_name }}</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="">
                            <h2>Answer the question</h2>
                            <p class="fs-6" id="aksedQuestion"></p>
                            <form action="#" method="post" id="ansQuestionForm">
                                @csrf
                                <div class="form-group has-icon mt-4">
                                    <input type="hidden" name="product_id" value="{{ $product->product_id }}"
                                        id="product_id" hidden>
                                    @if (Auth::check())
                                        <input type="hidden" name="u_id" value="{{ Auth::user()->u_id }}"
                                            id="u_id" hidden>
                                    @endif
                                    <input type="hidden" name="q_id" id="q_id" hidden>
                                    <input type="text" name="ans_msg" id="ans_msg" class="form-control"
                                        placeholder="write answer">
                                    <i class="fa fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
                                </div>
                                <button type="button" id="ansFormSubmitBtn">submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- answer modal end --}}
        <div class="modal fade" id="rateProductModal" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="editHostModalContent">
                    <div class="modal-header border-0"> <!-- Removes the top border line -->
                        <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                            <h5 id="editHostEmail">Rate Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body ">
                        <div class="">
                            <fieldset class="star-rating hidelabels">
                                <label for="rating-1">1</label>
                                <input type="radio" id="rating-1" name="rating" value="1" />
                                <label for="rating-2">2</label>
                                <input type="radio" id="rating-2" name="rating" value="2" />
                                <label for="rating-3">3</label>
                                <input type="radio" id="rating-3" name="rating" value="3" />
                                <label for="rating-4">4</label>
                                <input type="radio" id="rating-4" name="rating" value="4" />
                                <label for="rating-5">5</label>
                                <input type="radio" id="rating-5" name="rating" value="5" checked="true" />
                                <label for="rating-6">6</label>
                                <input type="radio" id="rating-6" name="rating" value="6" />
                                <label for="rating-7">7</label>
                                <input type="radio" id="rating-7" name="rating" value="7" />
                                <label for="rating-8">8</label>
                                <input type="radio" id="rating-8" name="rating" value="8" />
                                <label for="rating-9">9</label>
                                <input type="radio" id="rating-9" name="rating" value="9" />
                                <label for="rating-10">10</label>
                                <input type="radio" id="rating-10" name="rating" value="10" />
                            </fieldset>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('script')
        <script>
            const form = document.getElementById('reviewratingForm');
            const cameraButton = form.querySelector('#cameraButton');
            const fileInput = form.querySelector('#fileInput');
            const imageContainer = form.querySelector('#imageContainer');
            const media = [];

            cameraButton.addEventListener('click', () => {
                fileInput.click();
            });

            fileInput.addEventListener('change', () => {
                const files = fileInput.files;

                if (files.length === 0) return;

                Array.from(files).forEach(file => {
                    if (media.length >= 5) {
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = (e) => {
                        if (media.length >= 5) {
                            return;
                        }

                        const fileURL = e.target.result;

                        const wrapperDiv = document.createElement('div');
                        wrapperDiv.style.position = 'relative';
                        wrapperDiv.style.marginRight = '10px';
                        wrapperDiv.style.display = 'inline-block';

                        if (file.type.startsWith('image/')) {
                            const img = document.createElement('img');
                            img.src = fileURL;
                            img.className = 'img-thumbnail';
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.objectFit = 'cover';
                            wrapperDiv.appendChild(img);
                        } else if (file.type.startsWith('video/')) {
                            const video = document.createElement('video');
                            video.src = fileURL;
                            video.className = 'img-thumbnail';
                            video.style.width = '50px';
                            video.style.height = '50px';
                            video.style.objectFit = 'cover';
                            video.controls = true; // Allows play button
                            wrapperDiv.appendChild(video);
                        }

                        // Create a close button
                        const removeBtn = document.createElement('button');
                        removeBtn.className = 'btn-remove';
                        removeBtn.innerHTML = '&times;';
                        removeBtn.style.position = 'absolute';
                        removeBtn.style.top = '0';
                        removeBtn.style.right = '0';
                        removeBtn.style.background = 'red';
                        removeBtn.style.color = 'white';
                        removeBtn.style.border = 'none';
                        removeBtn.style.width = '20px';
                        removeBtn.style.height = '20px';
                        removeBtn.style.cursor = 'pointer';

                        removeBtn.addEventListener('click', () => {
                            imageContainer.removeChild(wrapperDiv);
                            const index = media.indexOf(fileURL);
                            if (index !== -1) {
                                media.splice(index, 1);
                            }
                        });

                        wrapperDiv.appendChild(removeBtn);
                        imageContainer.appendChild(wrapperDiv);
                        media.push(fileURL);
                    };

                    reader.readAsDataURL(file);
                });

                if (media.length >= 5) {
                    new Notify({
                        status: 'error',
                        title: 'Limit Exceeded',
                        text: 'You can only add up to 5 images',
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
                }

                fileInput.value = '';
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#reviewFormSubmit').on('click', function(e) {
                    e.preventDefault();
                    FormSubmit();
                });

                $('#reviewratingForm').on('submit', function(e) {
                    e.preventDefault();
                    FormSubmit();
                });

                function FormSubmit() {
                    let isValid = true;
                    // console.log($('#description').val().trim().length);
                    if ($('#reviewratingForm #star_rating').val() == "" || $('#reviewratingForm #star_rating').val() ==
                        null) {
                        Snackbar.show({
                            text: 'Please give a rating to continue',
                            pos: 'bottom-center'
                        });
                        $('#reviewratingForm .stars').focus();
                        isValid = false;
                    } else if (($('#reviewratingForm #description').val().trim().length > 0) && ($(
                            '#reviewratingForm #description').val().trim().length < 10)) {
                        Snackbar.show({
                            text: 'Description must be at least 10 characters long',
                            pos: 'bottom-center'
                        });
                        $('#reviewratingForm #description').focus();
                        isValid = false;
                    } else if ((media.length > 0) && (media.length > 5)) {
                        Snackbar.show({
                            text: 'You can only upload up to 5 media files',
                            pos: 'bottom-center'
                        });
                        isValid = false;
                    }
                    if (isValid) {
                        $('#reviewFormSubmit').text("");
                        $('#reviewFormSubmit').attr('disabled', true);
                        $('#reviewFormSubmit').append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        var formData = new FormData($('#reviewratingForm')[0]);

                        let filePromises = [];
                        media.forEach((file, index) => {
                            let filePromise = fetch(file)
                                .then(res => res.blob())
                                .then(blob => {
                                    let fileName, fileExtension;
                                    if (blob.type.startsWith('image/')) {
                                        fileExtension = blob.type.split('/')[1];
                                        fileName = `image_${index + 1}.${fileExtension}`;
                                    } else if (blob.type.startsWith('video/')) {
                                        fileExtension = blob.type.split('/')[1];
                                        fileName = `video_${index + 1}.${fileExtension}`;
                                    } else {
                                        throw new Error('Unsupported file type');
                                    }
                                    formData.append('media[]', blob, fileName);
                                });
                            filePromises.push(filePromise);
                        });
                        Promise.all(filePromises)
                            .then(() => {
                                $.ajax({
                                    url: "{{ route('review_added') }}",
                                    type: 'POST',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        if (response.status == 200) {
                                            Snackbar.show({
                                                text: 'Review submitted successfully',
                                                pos: 'bottom-center'
                                            });
                                            new Notify({
                                                status: 'success',
                                                title: "Review Submited",
                                                text: 'Review Submited successfully',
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
                                            window.location.reload();
                                        } else if (response.status == 400) {
                                            Snackbar.show({
                                                text: 'Review submission Failed',
                                                pos: 'bottom-center'
                                            });
                                            $('#reviewFormSubmit').text("");
                                            $('#reviewFormSubmit').attr('disabled', false);
                                            $('#reviewFormSubmit').text("Submit");
                                            new Notify({
                                                status: 'error',
                                                title: "Review is not Submited",
                                                text: 'Review Submission failed ',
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
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        Snackbar.show({
                                            text: 'Error submitting review. Please try again.',
                                            pos: 'bottom-center'
                                        });
                                        // console.error(xhr.responseText);
                                        $('#reviewFormSubmit').text("");
                                        $('#reviewFormSubmit').attr('disabled', false);
                                        $('#reviewFormSubmit').text("Submit");
                                        new Notify({
                                            status: 'error',
                                            title: "Review is not Submited",
                                            text: 'Review Submission failed ',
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
                                    }
                                });
                            })
                            .catch(error => {
                                Snackbar.show({
                                    text: 'Error processing media files. Please try again.',
                                    pos: 'bottom-center'
                                });
                                // console.error(error);
                                $('#reviewFormSubmit').text("");
                                $('#reviewFormSubmit').attr('disabled', false);
                                $('#reviewFormSubmit').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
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
                            });
                    }
                }
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#editReviewFormSubmit').on('click', function(e) {
                    e.preventDefault();
                    EditFormSubmit();
                });

                $('#editReviewratingForm').on('submit', function(e) {
                    e.preventDefault();
                    EditFormSubmit();
                });

                function EditFormSubmit() {
                    let isValid = true;
                    if ($('#editReviewratingForm #star_rating1').val() == "" || $('#editReviewratingForm #star_rating1')
                        .val() ==
                        null) {
                        Snackbar.show({
                            text: 'Please give a rating to continue',
                            pos: 'bottom-center'
                        });
                        $('#editReviewratingForm .stars').focus();
                        isValid = false;
                    } else if (($('#editReviewratingForm #description').val().trim().length > 0) && ($(
                            '#editReviewratingForm #description').val().trim().length < 10)) {
                        Snackbar.show({
                            text: 'Description must be at least 10 characters long',
                            pos: 'bottom-center'
                        });
                        $('#editReviewratingForm #description').focus();
                        isValid = false;
                    } else if ((Emedia.length > 0) && (Emedia.length > 5)) {
                        Snackbar.show({
                            text: 'You can only upload up to 5 media files',
                            pos: 'bottom-center'
                        });
                        isValid = false;
                    }
                    if (isValid) {
                        $('#editReviewFormSubmit').text("");
                        $('#editReviewFormSubmit').attr('disabled', true);
                        $('#editReviewFormSubmit').append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        var formData = new FormData($('#editReviewratingForm')[0]);
                        console.log("form data added");

                        let filePromises = [];
                        Emedia.forEach((file, index) => {
                            console.log("Fetching file:", file);
                            let filePromise = fetch(file)
                                .then(res => res.blob())
                                .then(blob => {
                                    // console.log("Fetched Blob:", blob);
                                    let fileName, fileExtension;
                                    if (blob.type.startsWith('image/')) {
                                        fileExtension = blob.type.split('/')[1];
                                        fileName = `image_${index + 1}.${fileExtension}`;
                                    } else if (blob.type.startsWith('video/')) {
                                        fileExtension = blob.type.split('/')[1];
                                        fileName = `video_${index + 1}.${fileExtension}`;
                                    } else {
                                        throw new Error('Unsupported file type');
                                    }
                                    formData.append('Emedia[]', blob, fileName);
                                });
                            filePromises.push(filePromise);
                        });
                        Promise.all(filePromises)
                            .then(() => {
                                $.ajax({
                                    url: "{{ route('review_edited_post') }}",
                                    type: 'POST',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        if (response.status == 200) {
                                            Snackbar.show({
                                                text: 'Review submitted successfully',
                                                pos: 'bottom-center'
                                            });
                                            new Notify({
                                                status: 'success',
                                                title: "Review Submited",
                                                text: 'Review Submited successfully',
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
                                            window.location.reload();
                                        } else if (response.status == 400) {
                                            Snackbar.show({
                                                text: 'Review submission Failed',
                                                pos: 'bottom-center'
                                            });
                                            $('#reviewFormSubmit').text("");
                                            $('#reviewFormSubmit').attr('disabled', false);
                                            $('#reviewFormSubmit').text("Submit");
                                            new Notify({
                                                status: 'error',
                                                title: "Review is not Submited",
                                                text: 'Review Submission failed ',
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
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        Snackbar.show({
                                            text: 'Error submitting review. Please try again.',
                                            pos: 'bottom-center'
                                        });
                                        // console.error(xhr.responseText);
                                        $('#reviewFormSubmit').text("");
                                        $('#reviewFormSubmit').attr('disabled', false);
                                        $('#reviewFormSubmit').text("Submit");
                                        new Notify({
                                            status: 'error',
                                            title: "Review is not Submited",
                                            text: 'Review Submission failed ',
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
                                    }
                                });
                            })
                            .catch(error => {
                                Snackbar.show({
                                    text: 'Error processing media files. Please try again.',
                                    pos: 'bottom-center'
                                });
                                // console.error(error);
                                $('#reviewFormSubmit').text("");
                                $('#reviewFormSubmit').attr('disabled', false);
                                $('#reviewFormSubmit').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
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
                            });
                    }
                }
            });
        </script>
        <script>
            $('.starRating').on('click', function() {
                var value = $(this).data('value');
                $('#star_rating').val(value);

                $('.starRating').removeClass('selected');
                $(this).prevAll('.starRating').addBack().addClass('selected');

                $('.text').hide();
                $('.text[data-value="' + value + '"]').show();
            });
        </script>
        <script>
            $('.starRating1').on('click', function() {
                var value = $(this).data('value');
                $('#star_rating1').val(value);

                $('.starRating1').removeClass('selected');
                $(this).prevAll('.starRating1').addBack().addClass('selected');

                $('.text').hide();
                $('.text[data-value="' + value + '"]').show();
            });
        </script>
        <script>
            function openSingleReview(e) {
                $('#oldModalContent').addClass('d-none');
                $('#newModalContent').removeClass('d-none');
            }

            function backToOldModal() {
                $('#newModalContent').addClass('d-none');
                $('#oldModalContent').removeClass('d-none');

            }

            function backAllModal() {
                $('#newModalContent').addClass('d-none');
                $('#oldModalContent').removeClass('d-none');

            }
        </script>
        <script>
            function openReviewModal(e, rId, rImgId, element) {
                var deleteCategory = new bootstrap.Modal(document.getElementById('newModalContent1'), {
                    keyboard: false
                });
                let section = $(element).parent().parent().parent().parent();
                let ratingText = section.find('.modal-star').text().trim();
                let ratingNumber = ratingText.replace('★', '').trim();
                let ratingCategory = section.find('.review-modal-headline').text().trim();
                let imageSrc = section.find('.review-section-with-img-src').attr('src');
                let author = section.find('.modal-review-name').text();
                let reviewTitle = section.find('.fs-14 p.font-600').text().trim();
                let reviewMessage = section.find('.fs-14 p.font-400').text().trim();
                let fullReviewText = reviewTitle ? reviewTitle + ' - ' + reviewMessage : reviewMessage;
                let date = section.find('.modal-review-date-hidden').text().trim();
                $('#newModalContent1 .modal-star').text(ratingText);
                $('#newModalContent1 .review-modal-headline').text(ratingCategory);
                $('#newModalContent1 .review-modal-img-bg img').attr('src', imageSrc);
                $('#newModalContent1 .modal-review-name').text(author);
                $('#newModalContent1 .fs-14 p').text(fullReviewText);
                $('#newModalContent1 .modal-review-date').text(date);

                deleteCategory.show();
            }

            function openAllReviewModal(e) {
                var deleteCategory = new bootstrap.Modal(document.getElementById('moreProductReviewModal'), {
                    keyboard: false
                });

                deleteCategory.show();
            }
        </script>
        <script>
            function closeParentModal(e) {
                console.log(bootstrap)
                const $modalElement = $('#StepTwoClose').closest('.modal');
                if ($modalElement.length) {
                    // Use jQuery to hide the modal
                    $modalElement.modal('hide'); // For Bootstrap 4
                }
            }
        </script>
        <script>
            $(document).ready(function() {
                $('.customer-logos').slick({
                    slidesToShow: 6,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 2000,
                    arrows: false,
                    dots: false,
                    pauseOnHover: false,
                    responsive: [{
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    }, {
                        breakpoint: 520,
                        settings: {
                            slidesToShow: 2
                        }
                    }]
                });
            });
        </script>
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
                prevArrow: "<img class='product-arrow slick-prev' src='assets/img/arrow-top.svg'>",
                nextArrow: "<img class='product-arrow next slick-next' src='assets/img/arrow-top.svg'>",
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
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const thumbnailWrapper = document.querySelector(".thumbnail");
                const mainImage = document.querySelector(".mainImage");
                var scrollUpButton = document.querySelector(".sLeft");
                var scrollLeftButton = document.querySelector(".scroll-up");
                var scrollDownButton = document.querySelector(".scroll-down");
                var scrollRightButton = document.querySelector(".sRight");
                const imageList = @json($get_product_images);

                // Scroll thumbnail container
                const scrollStep = 100; // Pixels to scroll per button press
                scrollUpButton.addEventListener("click", () => {
                    thumbnailWrapper.scrollBy({
                        top: -scrollStep,
                        left: -scrollStep,
                        behavior: "smooth"
                    });
                });


                scrollDownButton.addEventListener("click", () => {
                    thumbnailWrapper.scrollBy({
                        top: scrollStep,
                        left: scrollStep,
                        behavior: "smooth"
                    });
                });
                const scrollStep1 = 100; // Pixels to scroll per button press
                scrollLeftButton.addEventListener("click", () => {
                    thumbnailWrapper.scrollBy({
                        top: -scrollStep1,
                        left: -scrollStep1,
                        behavior: "smooth"
                    });
                });
                scrollRightButton.addEventListener("click", () => {
                    thumbnailWrapper.scrollBy({
                        top: scrollStep1,
                        left: scrollStep1,
                        behavior: "smooth"
                    });
                });

                // Handle thumbnail clicks
                thumbnailWrapper.querySelectorAll(".thumbnailBox").forEach((thumbnail) => {
                    thumbnail.addEventListener("click", () => {
                        document.querySelector(".thumbnailBox.active")?.classList.remove("active");
                        thumbnail.classList.add("active");

                        const imageSrc = thumbnail.querySelector("img").getAttribute("src");
                        mainImage.innerHTML = `<img src="${imageSrc}" alt="">`;

                        // Scroll the active thumbnail to the middle of the container
                        const containerHeight = thumbnailWrapper.offsetHeight;
                        const thumbnailTop = thumbnail.offsetTop;
                        const thumbnailHeight = thumbnail.offsetHeight;
                        const scrollTo = thumbnailTop - containerHeight / 2 + thumbnailHeight / 2;
                        thumbnailWrapper.scrollTo({
                            top: scrollTo,
                            behavior: "smooth"
                        });
                    });
                });
            });
        </script>

        {{-- side bar start --}}
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const thumbnailWrapper = document.querySelector(".thumbnail");
                const mainImage = document.querySelector(".mainImage");
                const imageList = @json($get_product_images);


                const basePath = "{{ asset('assets/product_image') }}/";
                const imagePaths = imageList.map(image => `${basePath}${image.image_name}`);
                console.log(imagePaths);
                if (imagePaths.length > 0) {
                    // Set the first image
                    mainImage.innerHTML = `<img src="${basePath}${imageList[0].image_name}" alt="">`;

                    imageList.forEach((image, index) => {
                        console.log(image['image_name']);
                        const isActive = index === 0 ? "active" : "";
                        const child = `<div class="thumbnailBox ${isActive}">
            <img src="${basePath}${image.image_name}" alt="" >
            </div>`;
                        thumbnailWrapper.innerHTML += child;
                    });
                } else {
                    mainImage.innerHTML = `<p>No images available</p>`;
                }

                mainImage.addEventListener("mousemove", (e) => {
                    const rect = mainImage.getBoundingClientRect();
                    const x = e.clientX - rect.left; // Mouse X position relative to container
                    const y = e.clientY - rect.top; // Mouse Y position relative to container

                    const image = mainImage.querySelector("img");

                    // Get scaling and translation values
                    const translateX = ((rect.width / 2 - x) / rect.width) * 100; // Percentage offset
                    const translateY = ((rect.height / 2 - y) / rect.height) * 100;
                    const scale = 2.5; // Zoom level

                    // Apply transform
                    image.style.transformOrigin = `${50 - translateX}% ${50 - translateY}%`;
                    image.style.transform = `scale(${scale})`;
                });

                mainImage.addEventListener("mouseleave", () => {
                    const image = mainImage.querySelector("img");
                    image.style.transform = "scale(1)"; // Reset zoom
                    image.style.transformOrigin = "center"; // Reset origin
                });

                thumbnailWrapper.querySelectorAll(".thumbnailBox").forEach((thumbnail) => {
                    thumbnail.addEventListener("click", () => {
                        document.querySelector(".thumbnailBox.active")?.classList.remove("active");
                        thumbnail.classList.add("active");

                        const imageSrc = thumbnail.querySelector("img").getAttribute("src");
                        mainImage.innerHTML = `<img src="${imageSrc}" alt="">`;
                    });
                });
            });
        </script>
        <script>
            function addToCart(productId) {
                $.ajax({
                    url: '/add-to-cart-update-offcanvas/' + productId + '/product',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            // Update the cart wrapper content
                            $('#add-to-cart-wrapper').html(`
                    <a href="/cart"
                       class="shop-btn text-center d-block w-100 h-100 d-flex align-items-center justify-content-center cursor-pointer go-to-cart"><span
                                                        class="me-3"><i class="fa fa-cart-plus"></i></span>Go
                       To Cart</a>
                `);
                            if (response.cartCount) {
                                $(`#cartCounterText`).text(response.cartCount);
                            }
                            $('#offcanvasPartialWrapper').html(response.offCanvasHtml);

                        }
                        console.log("Response:", response);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            }
        </script>
        {{-- side bar end --}}

        <script>
            $(document).ready(function() {
                $("#go-to-checkout-btn").click(function() {
                    window.location.href = "{{ route('product_checkout_page') }}";
                });
            });
        </script>
        <script>
            function rateProductModal(uId, pId) {
                var rateModal = new bootstrap.Modal(document.getElementById('rateProductModalDiv'), {
                    keyboard: false
                });
                $('#u_id').val(uId);
                $('#p_id').val(pId);
                rateModal.show();
            }
        </script>
        <script>
            let Emedia = [];

            function editRateProductModal(uId, pId, rating) {
                var editRateModal = new bootstrap.Modal(document.getElementById('editRateProductModalDiv'), {
                    keyboard: false
                });

                $('#editRateProductModalDiv #u_id').val(uId);
                $('#editRateProductModalDiv #p_id').val(pId);
                $('#editRateProductModalDiv #review_id').val(rating[0]['r_id']);
                $('#editRateProductModalDiv #star_rating1').val(rating[0]['r_rating']);
                $('#editRateProductModalDiv #description').text(rating[0]['r_msg']);
                $('.starRating1').prop('checked', false);

                if (rating[0]['r_rating']) {
                    $('#editRateProductModalDiv #rating-' + rating[0]['r_rating']).prop('checked', true);
                }
                if (rating[0]['r_title'] !== null) {
                    $('#editRateProductModalDiv #title').text(rating[0]['r_title']);
                }
                let imageContainer = $('#editRateProductModalDiv #imageContainer');
                imageContainer.empty();

                if (rating[0]['rgalleries'] && rating[0]['rgalleries'].length > 0) {
                    let urlInitial = window.location.origin + '/assets/review_image/';

                    rating[0]['rgalleries'].forEach(img => {
                        let imageUrl = urlInitial + img.rimg_media;
                        fetch(imageUrl)
                            .then(response => response.blob())
                            .then(blob => {
                                let reader = new FileReader();
                                reader.readAsDataURL(blob);
                                reader.onloadend = function() {
                                    let base64String = reader.result;
                                    Emedia.push(base64String); // Store Base64 string instead of filename

                                    // Create image preview only after Base64 conversion
                                    let imgTag = `
                                    <div class="media-wrapper" style="position:relative; display:inline-block; margin-right:10px;">
                                        <img src="${imageUrl}" class="img-thumbnail" width="60" height="60">
                                        <button class="btn-remove" onclick="removeExistingMedia('${base64String}', this)" 
                                            style="position:absolute; top:0; right:0; background:red; color:white; border:none; width:20px; height:20px; cursor:pointer;">
                                            &times;
                                        </button>
                                    </div>`;

                                    imageContainer.append(imgTag);
                                };
                            });
                    });
                }

                console.log("Initial media in Base64:", Emedia);
                editRateModal.show();
            }

            document.addEventListener("DOMContentLoaded", function() {
                const form = document.getElementById('editReviewratingForm');
                const cameraButton = form.querySelector('#cameraButton');
                const fileInput = form.querySelector('#fileInput');
                const imageContainer = form.querySelector('#imageContainer');

                if (cameraButton && fileInput) {
                    cameraButton.addEventListener('click', () => {
                        fileInput.click();
                    });

                    fileInput.addEventListener('change', () => {
                        const files = fileInput.files;
                        if (files.length === 0) return;

                        Array.from(files).forEach(file => {
                            if (Emedia.length >= 5) {
                                showLimitError();
                                return;
                            }

                            const reader = new FileReader();
                            reader.onload = (e) => {
                                if (Emedia.length >= 5) {
                                    showLimitError();
                                    return;
                                }

                                const fileURL = e.target.result;
                                if (Emedia.includes(fileURL)) return; // Avoid duplicates

                                const wrapperDiv = document.createElement('div');
                                wrapperDiv.style.position = 'relative';
                                wrapperDiv.style.marginRight = '10px';
                                wrapperDiv.style.display = 'inline-block';

                                if (file.type.startsWith('image/')) {
                                    const img = document.createElement('img');
                                    img.src = fileURL;
                                    img.className = 'img-thumbnail';
                                    img.style.width = '50px';
                                    img.style.height = '50px';
                                    img.style.objectFit = 'cover';
                                    wrapperDiv.appendChild(img);
                                } else if (file.type.startsWith('video/')) {
                                    const video = document.createElement('video');
                                    video.src = fileURL;
                                    video.className = 'img-thumbnail';
                                    video.style.width = '50px';
                                    video.style.height = '50px';
                                    video.style.objectFit = 'cover';
                                    video.controls = true;
                                    wrapperDiv.appendChild(video);
                                }

                                const removeBtn = document.createElement('button');
                                removeBtn.className = 'btn-remove';
                                removeBtn.innerHTML = '&times;';
                                removeBtn.style.position = 'absolute';
                                removeBtn.style.top = '0';
                                removeBtn.style.right = '0';
                                removeBtn.style.background = 'red';
                                removeBtn.style.color = 'white';
                                removeBtn.style.border = 'none';
                                removeBtn.style.width = '20px';
                                removeBtn.style.height = '20px';
                                removeBtn.style.cursor = 'pointer';

                                removeBtn.addEventListener('click', () => {
                                    imageContainer.removeChild(wrapperDiv);
                                    const index = Emedia.indexOf(fileURL);
                                    if (index !== -1) {
                                        Emedia.splice(index, 1);
                                    }
                                });

                                wrapperDiv.appendChild(removeBtn);
                                imageContainer.appendChild(wrapperDiv);
                                Emedia.push(fileURL); // Store new image as base64
                                console.log("Updated media:", Emedia);
                            };
                            reader.readAsDataURL(file);
                        });

                        if (Emedia.length >= 5) {
                            showLimitError();
                        }
                        fileInput.value = '';
                    });
                }
            });


            function showLimitError() {
                new Notify({
                    status: 'error',
                    title: 'Limit Exceeded',
                    text: 'You can only add up to 5 images or videos',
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
            }

            function removeExistingMedia(base64Data, element) {
                console.log("Removing Image:", base64Data);
                console.log("Before Removal, Emedia:", Emedia);

                // Find and remove from Emedia array
                const index = Emedia.indexOf(base64Data);
                if (index !== -1) {
                    Emedia.splice(index, 1); // Remove from array
                    console.log("After Removal, Emedia:", Emedia);
                } else {
                    console.log("Image not found in Emedia array");
                }

                // Remove from UI
                element.parentElement.remove();
            }
        </script>
        <script>
            function openAskQuestionsModal() {
                var askQuestionsModal = new bootstrap.Modal(document.getElementById('askQuestionsModal'), {
                    keyboard: false
                });
                askQuestionsModal.show();
            }
            $(document).ready(function() {
                $('#questionFormSubmitBtn').on('click', function(e) {
                    e.preventDefault();
                    if ($('#searchText').val().trim() == "" || $('#searchText').val().trim() == null) {
                        Snackbar.show({
                            text: 'Please ask a question to continue',
                            pos: 'bottom-center'
                        });
                    } else {
                        $('#questionFormSubmitBtn').text("");
                        $('#questionFormSubmitBtn').attr('disabled', true);
                        $('#questionFormSubmitBtn').append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        var formData = new FormData($('#askQuestionForm')[0]);
                        $.ajax({
                            type: "post",
                            url: "{{ route('product_question_post') }}",
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                console.log(response);
                                if (response.status == 200) {
                                    Snackbar.show({
                                        text: 'Question submitted successfully',
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'success',
                                        title: "Question Submited",
                                        text: 'Question Submited successfully',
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
                                    window.location.reload();
                                } else if (response.status == 400) {
                                    Snackbar.show({
                                        text: 'Question submission Failed',
                                        pos: 'bottom-center'
                                    });
                                    $('#questionFormSubmitBtn').text("");
                                    $('#questionFormSubmitBtn').attr('disabled', false);
                                    $('#questionFormSubmitBtn').text("Submit");
                                    new Notify({
                                        status: 'error',
                                        title: "Question is not Submited",
                                        text: 'Question Submission failed ',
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
                                }
                            }
                        });
                    }
                })
            });
        </script>
        <script>
            function OpenansModal(e, q_id, element) {
                var ansModal = new bootstrap.Modal(document.getElementById('OpenansModalDiv'), {
                    keyboard: false
                });
                var q_msg = $(element).parent().text().trim();
                // console.log($(element).parent().text().trim());
                console.log(q_msg);
                console.log(q_id);
                $('#OpenansModalDiv #aksedQuestion').text(q_msg);
                $('#OpenansModalDiv #q_id').val(q_id);
                ansModal.show();
            }
            $(document).ready(function() {
                $('#ansFormSubmitBtn').on('click', function(e) {
                    e.preventDefault();
                    if ($('#ans_msg').val().trim() == "" || $('#ans_msg').val().trim() == null) {
                        Snackbar.show({
                            text: 'Please ask a question to continue',
                            pos: 'bottom-center'
                        });
                        $('#ans_msg').focus();
                    } else {
                        $('#ansFormSubmitBtn').text("");
                        $('#ansFormSubmitBtn').attr('disabled', true);
                        $('#ansFormSubmitBtn').append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        var formData = new FormData($('#ansQuestionForm')[0]);
                        $.ajax({
                            type: "post",
                            url: "{{ route('user_answer_question_post') }}",
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                console.log(response);
                                if (response.status == 200) {
                                    Snackbar.show({
                                        text: 'Answer submitted successfully',
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'success',
                                        title: "Answer Submited",
                                        text: 'Answer Submited successfully',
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
                                    window.location.reload();
                                } else if (response.status == 400) {
                                    Snackbar.show({
                                        text: 'Answer submission Failed',
                                        pos: 'bottom-center'
                                    });
                                    $('#ansFormSubmitBtn').text("");
                                    $('#ansFormSubmitBtn').attr('disabled', false);
                                    $('#ansFormSubmitBtn').text("Submit");
                                    new Notify({
                                        status: 'error',
                                        title: "Answer is not Submited",
                                        text: 'Answer Submission failed ',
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
                                }
                            }
                        });
                    }
                })
            });
        </script>
        <script>

    $(function() {
      $(".wishlist-icon-btn").on("click", function() {
        $(this).toggleClass("is-active");
      });
    });
</script>
    @endsection
