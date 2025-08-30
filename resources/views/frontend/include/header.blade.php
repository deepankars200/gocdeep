<section>
    <!-- top header  -->
    <div class="top-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-lg-start text-center">
                    <span class="top-header-title">Order now - same day dispatch guaranteed !</span>
                </div>
                <div class="col-lg-6 ">
                    <div>
                        <div class="d-flex justify-content-lg-end justify-content-center">
                            <div class="me-4">
                                <a href="#" class="fs-14 link-hover font-primary text-white"><span><span
                                            class="me-2"><i
                                                class="fa-solid fa-phone"></i></span>+919124368566</span></a>
                            </div>
                            <div>
                                <a href="#" class="fs-14 link-hover font-primary text-white"><span><span
                                            class="me-2"><i class="fa-solid fa-truck"></i></span>Track your
                                        Order</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- header start  -->
    <div class="desktop-header">
        <div class="container">
            <div class="top-header-section">
                <div class="row  align-items-center">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                        <a href="{{ route('Index') }}"><img src="{{ asset('img/logo.webp') }}" class="img-fluid logo"
                                alt="logo" title="Brand-logo"></a>
                    </div>
                    <div class="col-lg-8 ts-sm-end col-md-6 col-sm-6 col-6">
                        <!-- desktop menu  -->
                        <div class="desktop-menu">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="search me-lg-4">
                                    <div class="gow-search-div position-relative">
                                        <form action="{{ route('search_filter') }}" method="POST">
                                            @csrf
                                            <input type="text" class="search-input"
                                                placeholder="What are you looking for?">
                                            <button type="submit" class="btn-submit" id="searchResult"><i
                                                    class="fa-solid fa-magnifying-glass"></i></button>
                                        </form>
                                    </div>
                                </div>
                                <div class="login-reg-section d-flex align-items-center">
                                    <style>
                                        .dropbtn {
                                            background-color: #04AA6D;
                                            color: white;
                                            padding: 16px;
                                            font-size: 16px;
                                            border: none;
                                        }

                                        .dropdown {
                                            position: relative;
                                            display: inline-block;
                                        }

                                        .dropdown-content {
                                            display: none;
                                            position: absolute;
                                            background-color: #f1f1f1;
                                            min-width: 160px;
                                            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
                                            z-index: 1;
                                        }

                                        .dropdown-content a {
                                            color: black;
                                            padding: 12px 16px;
                                            text-decoration: none;
                                            display: block;
                                        }

                                        .rounded-circle {
                                            cursor: pointer;
                                        }


                                        .dropdown-content a:hover {
                                            background-color: #ddd;
                                        }

                                        .dropdown:hover .dropdown-content {
                                            display: block;
                                        }

                                        .dropdown:hover .dropbtn {
                                            background-color: #3e8e41;
                                        }
                                    </style>
                                    @if (Auth::user())
                                        <div class="d-flex m-2" style="width: 10rem">
                                            <div class="dropdown">
                                                <div class="rounded-circle"
                                                    style="height: 35px; width: 35px; background-color: #000;  border-radius: 50%; text-align: center; line-height: 35px; color:white;">
                                                    {{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}
                                                </div>
                                                <div class="dropdown-content">
                                                    <a href="{{ route('my_profile') }}"> <i class="fa fa-user"
                                                            aria-hidden="true"></i> My Profile</a>
                                                    <a href="#"> <i class="fa fa-shopping-cart"
                                                            aria-hidden="true"></i> Order</a>
                                                    <a href="#"><i class="fa fa-heart" aria-hidden="true"></i>
                                                        Wishlist</a>
                                                    <a href="{{ route('homepage_logout_post') }}"><i
                                                            class="fa fa-sign-out" aria-hidden="true"></i>
                                                        Logout</a>
                                                </div>
                                            </div>
                                            <div class=" dropdown" style="margin-left: 8px; padding-top:5px;">
                                                {{ Auth::user()->first_name }}
                                            </div>
                                        </div>
                                    @else
                                        <div class="log-in-rege me-4">
                                            <a href="{{ route('homepage_login') }}" class="br-1 fs-13 me-1"> <span
                                                    class="user-icon me-3"><i
                                                        class="fa-solid fa-user"></i></span>LOGIN</a>
                                            <a href="{{ route('homepage_signup') }}" class="fs-13">REGISTER</a>
                                        </div>
                                    @endif
                                    <div class="cart-btn">
                                        <a href="{{ route('my_profile', ['tab' => 'wishlist']) }}"
                                            class="wishlist me-4 text-decoration-none position-relative">
                                            <span><i class="fa-regular fa-heart"></i></span>
                                            <span class="cart-counter">
                                                @if (Auth::check())
                                                    @php
                                                        $getWishListProduct = get_wishlist_product(Auth::user()->id);
                                                        // dd(count($getWishListProduct));
                                                    @endphp
                                                    {{ count($getWishListProduct) }}
                                                @else
                                                    ..
                                                @endif
                                            </span>
                                        </a>
                                        <a href="#" class="wishlist shop text-decoration-none position-relative">
                                            <span><i class="fa-brands fa-shopify"></i></span>
                                            <span class="cart-counter">1</span>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>










                        <!-- mobile menu  -->
                        <div class="mobile-menu">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="mob-search me-3">
                                    <div class="mob-serch-icon">
                                        <span><i class="fa-solid fa-magnifying-glass"></i></span>
                                    </div>
                                </div>
                                <div class="humBurger" id="humBurger">
                                    <span class="hum-line one"></span>
                                    <span class="hum-line two"></span>
                                    <span class="hum-line three"></span>
                                </div>
                            </div>
                            <!-- mobile menu link  -->
                            <div class="mobile-menu-container">
                                <div>
                                    <ul class="px-12">
                                        <li><a href="{{ route('Index') }}" class="color-blue"><i
                                                    class="fa-solid fa-house-chimney"></i></a></li>
                                        <li class="mob-menu-has-child"><a href="#"
                                                class="menu-has-dropdown main-menu">Sensory <span><i
                                                        class="fa-solid fa-angle-down"></i></span></a>
                                            <ul class="mobile-mega-menu mob-mm">
                                                <li class="mob-menu-has-child-sub"><a href="#"
                                                        class="menu-has-dropdown title">Calming Inputs <span><i
                                                                class="fa-solid fa-angle-down"></i></span></a>
                                                    <ul class="ps-2 n-mobile-menu mob-mm-nest">
                                                        <li><a href="#">Body Wraps</a></li>
                                                        <li><a href="#">Calming Lights</a></li>
                                                        <li><a href="#">Calming Music</a></li>
                                                        <li><a href="#">Ear Muffs</a></li>
                                                        <li><a href="#">Special Clothing</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weighted Lap Toys</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weights & Compression</a></li>
                                                    </ul>
                                                </li>
                                                <li class="mob-menu-has-child-sub"><a href="#"
                                                        class="menu-has-dropdown title">Sensory Seekers <span><i
                                                                class="fa-solid fa-angle-down"></i></span></a>
                                                    <ul class="ps-2 n-mobile-menu mob-mm-nest">
                                                        <li><a href="#">Body Wraps</a></li>
                                                        <li><a href="#">Calming Lights</a></li>
                                                        <li><a href="#">Calming Music</a></li>
                                                        <li><a href="#">Ear Muffs</a></li>
                                                        <li><a href="#">Special Clothing</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weighted Lap Toys</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weights & Compression</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#" class="menu-has-dropdown">Play & Learn <span><i
                                                        class="fa-solid fa-angle-down"></i></span></a>
                                            <ul class="mobile-mega-menu mob-mm">
                                                <li class="mob-menu-has-child-sub"><a href="#"
                                                        class="menu-has-dropdown title">Calming Inputs <span><i
                                                                class="fa-solid fa-angle-down"></i></span></a>
                                                    <ul class="ps-2 n-mobile-menu mob-mm-nest">
                                                        <li><a href="#">Body Wraps</a></li>
                                                        <li><a href="#">Calming Lights</a></li>
                                                        <li><a href="#">Calming Music</a></li>
                                                        <li><a href="#">Ear Muffs</a></li>
                                                        <li><a href="#">Special Clothing</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weighted Lap Toys</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weights & Compression</a></li>
                                                    </ul>
                                                </li>
                                                <li class="mob-menu-has-child-sub"><a href="#"
                                                        class="menu-has-dropdown title">Sensory Seekers <span><i
                                                                class="fa-solid fa-angle-down"></i></span></a>
                                                    <ul class="ps-2 n-mobile-menu mob-mm-nest">
                                                        <li><a href="#">Body Wraps</a></li>
                                                        <li><a href="#">Calming Lights</a></li>
                                                        <li><a href="#">Calming Music</a></li>
                                                        <li><a href="#">Ear Muffs</a></li>
                                                        <li><a href="#">Special Clothing</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weighted Lap Toys</a></li>
                                                        <li><a href="#">Vibration & Brushing</a></li>
                                                        <li><a href="#">Weights & Compression</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- btm header  -->
            @if (Request::is('my-profile'))
            @else
                <div class="btn-header" id="fixedHeader">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="btm-header-menu-container position-relative">
                                <ul class="d-flex btm-menu-list align-items-center justify-content-center">
                                    <li><a href="#" class="color-blue"><i
                                                class="fa-solid fa-house-chimney"></i></a></li>
                                    <li class="menu-has-mega-menu"><a href="#">Sensory</a>
                                        <div class="goc-mega-menu">
                                            <div class="row">
                                                @php
                                                    // $allCat = get_all_category();
                                                    $allCat = get_reCat();
                                                    // dd($allCat);
                                                    // $count = 0;
                                                @endphp
                                                @foreach ($allCat as $cat)
                                                    {{-- @if ($count < 5) --}}
                                                    <div class="col-lg-3 mb-20">
                                                        <div>
                                                            <span
                                                                class="mega-menu-title d-block">{{ $cat->category_name }}</span>
                                                            <ul class="ps-0">
                                                                @php
                                                                    $allProd = get_cat_rel_product($cat->category_id);
                                                                @endphp
                                                                @foreach ($allProd as $prod)
                                                                    <li><a
                                                                            href="{{ route('view_product', ['product_name' => $prod->product_slug, 'product_key' => $prod->product_key]) }}">{{ $prod->prod_name }}</a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    {{-- @php
                                                    $count +=1;
                                                @endphp --}}
                                                    {{-- @endif --}}
                                                @endforeach
                                                <div class="col-lg-3 offset-3  mb-10">
                                                    <div>
                                                        <a href="#"><img
                                                                src="{{ asset('img/sensoryimg4.jpg') }}"
                                                                class="img-fluid mega-menu-product-img-link"
                                                                alt="product-img" title="product-link"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li><a href="#">Play & Learn</a></li>
                                    <li><a href="#">Learning Aids</a></li>
                                    <li><a href="#">Everyday</a></li>
                                    <li><a href="#">Books</a></li>
                                    <li><a href="#">Special Food</a></li>
                                    <li><a href="#">Awareness & Gifts</a></li>
                                    <li class="hover-list">
                                        <a href="#">Resource Centre <span class="ms-2"><i
                                                    class="fa-solid fa-angle-down"></i></span></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
