@extends('frontend.layout.master_layout')
@extends('frontend.include.top-header')

@section('main-content')
    <!-- banner slider start -->
    <section class="banner-section">
        <div>
            <div class="row">
                <div class="col-lg-8 mb-sm-20 pe-2">
                    <div class="owl-carousel">
                        <div class="item">
                            <img src="./img/slider/slider-1.webp" class="img-fluid br-10" alt="slider-one-img"
                                title="slider-one">
                        </div>
                        <div class="item">
                            <img src="./img/slider/slider-2.webp" class="img-fluid br-10" alt="slider-one-img"
                                title="slider-one">
                        </div>
                        <div class="item">
                            <img src="./img/slider/slider-3.webp" class="img-fluid br-10" alt="slider-one-img"
                                title="slider-one">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 ps-lg-0 ">
                    <div class="row">
                        <div class="col-lg-12 mb-2">
                            <div class="position-relative">
                                <img src="./img/slider/site-slider-1.webp" class="img-fluid br-10 min-75" alt="side-slide"
                                    title="side-slider-one">
                                <div class="f-slider-12">
                                    <span class="d-block sensory">Sensory</span>
                                    <strong class="s-sub-title">Weighted Blankets</strong>
                                    <a href="#" class="shop-btn">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 pe-lg-2 mb-lg-0 mb-2">
                            <img src="./img/slider/site-slider-2.webp" class="img-fluid big-bard-img min-43 br-10"
                                alt="side-slide" title="side-slider-one">
                            <div class="position-relative">
                                <div class="caterpillarCon">
                                    <span class="d-block big-beads">BIG BEADS</span>
                                    <div class="btn-caontainer">
                                        <a href="#"
                                            class="cartbtn position-static text-decoration-none big-b-shop">Shop Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 ps-lg-0">
                            <div class="site-banner position-relative">
                                <div class="img">
                                    <img src="./img/caterpillarimg.webp" class="img-fluid" alt="">
                                </div>
                                <div class="caterpillar_ofer">
                                    <span>5%</span> <strong>OFF</strong>
                                </div>
                                <div class="caterpillarCon">
                                    <span class="d-block">Caterpillar Pop-Up</span>
                                    <p>The fisher-price caterpillar pop-up is loaded with surprising fun for your baby to
                                        discover.</p>
                                    <a href="#" class="cartbtn text-decoration-none">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner slider end -->
    <!-- tab section start -->
    <section class="sec-pad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <ul class="nav nav-tabs justify-content-center border-before mx-1150 custom-tab">
                        <li class="batch-left">
                            <img src="./img/batch.webp" class="img-fluid width-60" alt="batch" title="batch">
                        </li>
                        <li class="batch-right">
                            <img src="./img/batch.webp" class="img-fluid width-60" alt="batch" title="batch">
                        </li>
                        <li class="nav-item me-3">
                            <a class="nav-link active" data-bs-toggle="tab" href="#home">Shop By Category</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#menu1">Shop By Intervention</a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content mt-50">
                        <!-- tab one  -->
                        <div class="tab-pane active" id="home">
                            <div class="product-tab">
                                <div class="row">
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame4.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/categorey_product4.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Books</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame2.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/categorey_product2.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Learning Aids</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame1.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/categorey_product1.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Play & Learn</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame5.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/categorey_product5.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Special Food</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 text-sm-center col-md-12 col-sm-12 col-12">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame3.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/categorey_product3.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Sensory</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="view-all-btn">
                                    <a href="#">View All <span class="ms-2"><i
                                                class="fa-solid fa-arrow-up-right-from-square"></i></span></a>
                                </div>
                            </div>
                        </div>
                        <!-- tab two  -->
                        <div class="tab-pane  fade" id="menu1">
                            <div class="product-tab second-tab">
                                <div class="row">
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame1.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/calming-inputs-attr.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Calming Input</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame5.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/analytical-and-logical-attr.webp"
                                                    class="img-fluid main-p-img" alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Analytical and Logical</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame3.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/hand-eye-coordination-attr.webp"
                                                    class="img-fluid main-p-img" alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Hand Eye Coordination</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame5.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/auditory-development.webp" class="img-fluid main-p-img"
                                                    alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Auditory Development</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 text-sm-center col-md-12 col-sm-12 col-12">
                                        <div class="product-img-container">
                                            <a href="#" class="text-decoration-none">
                                                <img src="./img/categorey_frame3.webp" class="img-fluid p-img"
                                                    alt="frame" title="frame">
                                                <img src="./img/alphabet-recognition-attr.webp"
                                                    class="img-fluid main-p-img" alt="product-img" title="product-img">
                                                <span class="d-block mt-15 tab-product-name">Alphabet Recognition</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="view-all-btn">
                                    <a href="#">View All <span class="ms-2"><i
                                                class="fa-solid fa-arrow-up-right-from-square"></i></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- tab section end -->
    <!-- feature product start  -->
    <section class="feature-product-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="feature-title">
                        Featured Products
                    </h1>
                </div>
            </div>
            <div class="f-product-slider-section">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="owl-carousel">
                            <div class="item">
                                <div class="f-card">
                                    <div class="f-card-img-container">
                                        <img src="./img/model-img.webp" class="img-fluid feature-product-img"
                                            alt="feature-product-img" title="feature-product">
                                        <div class="add-to-cart-btn">
                                            <a href="#" class="f-cart-btn">Select Options</a>
                                        </div>
                                        <div class="add-to-wish">
                                            <a href="#" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart"></i></a>
                                        </div>
                                    </div>
                                    <div class="price-product-name">
                                        <span class="f-product-name">Premium Round Neck Autism Awareness T-shirt Men</span>
                                        <p class="f-product-dec">Raise Autism Awareness: Show your support for Autism..</p>
                                        <div class="price">
                                            <span class="old-price">₹999</span>
                                            <span class="new-price">₹569</span>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="f-card">
                                    <div class="f-card-img-container">
                                        <img src="./img/model-img.webp" class="img-fluid feature-product-img"
                                            alt="feature-product-img" title="feature-product">
                                        <div class="add-to-cart-btn">
                                            <a href="#" class="f-cart-btn">Select Options</a>
                                        </div>
                                        <div class="add-to-wish">
                                            <a href="#" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart"></i></a>
                                        </div>
                                    </div>
                                    <div class="price-product-name">
                                        <span class="f-product-name">Premium Round Neck Autism Awareness T-shirt Men</span>
                                        <p class="f-product-dec">Raise Autism Awareness: Show your support for Autism..</p>
                                        <div class="price">
                                            <span class="old-price">₹999</span>
                                            <span class="new-price">₹569</span>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="f-card">
                                    <div class="f-card-img-container">
                                        <img src="./img/model-img.webp" class="img-fluid feature-product-img"
                                            alt="feature-product-img" title="feature-product">
                                        <div class="add-to-cart-btn">
                                            <a href="#" class="f-cart-btn">Select Options</a>
                                        </div>
                                        <div class="add-to-wish">
                                            <a href="#" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart"></i></a>
                                        </div>
                                    </div>
                                    <div class="price-product-name">
                                        <span class="f-product-name">Premium Round Neck Autism Awareness T-shirt Men</span>
                                        <p class="f-product-dec">Raise Autism Awareness: Show your support for Autism..</p>
                                        <div class="price">
                                            <span class="old-price">₹999</span>
                                            <span class="new-price">₹569</span>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="f-card">
                                    <div class="f-card-img-container">
                                        <img src="./img/model-img.webp" class="img-fluid feature-product-img"
                                            alt="feature-product-img" title="feature-product">
                                        <div class="add-to-cart-btn">
                                            <a href="#" class="f-cart-btn">Select Options</a>
                                        </div>
                                        <div class="add-to-wish">
                                            <a href="#" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart"></i></a>
                                        </div>
                                    </div>
                                    <div class="price-product-name">
                                        <span class="f-product-name">Premium Round Neck Autism Awareness T-shirt Men</span>
                                        <p class="f-product-dec">Raise Autism Awareness: Show your support for Autism..</p>
                                        <div class="price">
                                            <span class="old-price">₹999</span>
                                            <span class="new-price">₹569</span>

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
    <!-- feature product end  -->
    <!-- sensory toy start  -->
    <section class="sendory-toy">
        <div class="container">
            <div class="row pt-30 align-items-center">
                <div class="col-lg-3">
                    <h2 class="sen-title">Sensory Toys</h2>
                </div>
                <div class="col-lg-4">
                    <p class="sensory-sun-title">Hand-picked products to help special kids learn to use all their senses
                        together - that is touch, smell, taste, sight and hearing. </p>
                </div>

            </div>
            <!-- slider  -->
            <div class="sensory-slider mt-40">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel">
                            <div class="item">
                                <div class="sensory-product-card-container">
                                    <div class="sen-product-img-container position-relative">
                                        <a href="product-inner.php"><img src="./img/book.jpg" class="sensory-product-img"
                                                alt="sensory-product" title="sensory-product"></a>
                                        <div class="product-wish">
                                            <a href="product-inner.php" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart wish-icon"></i></a>
                                        </div>
                                    </div>
                                    <div class="sen-product-text-container">
                                        <a href="product-inner.php" class="sen-product-name text-decoration-none">Blue
                                            Motion Glitter Lava Lamp 16 Inch (Sliver Base)</a>
                                        <div class="mb-1">
                                            <span class="modal-star fs-14 bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382
                                                Ratings&nbsp; &amp;
                                                &nbsp;3,992 Reviews</span>
                                        </div>
                                        <p class="sen-product-sub">Festive Ambiance: The Decorative Wish Ball LED
                                            Curtain..</p>
                                        <div class="mb-2">
                                            <span
                                                class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span>
                                            <span class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                            <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                        </div>
                                        <a href="product-inner.php"
                                            class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- sensory toy end  -->
    <!-- duck cta section stat  -->
    <section class="duck-cta-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="duck-cta-container">
                        <div class="img">
                            <img src="./img/duckimg.webp" class="duck-img" alt="duck-img" title="duck-img">
                        </div>
                        <div class="text-center">
                            <h2 class="duck-ttl">Rocking Duck</h2>
                            <p class="cta-flat">Flat 5% Off</p>
                            <div class="text-center d-flex justify-content-center">
                                <a href="#" class="shop-btn  text-center d-block w-150">Shop Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="duck-cta-container learn-section bg-white bg-c">
                        <div class="text-center position-relative">
                            <h3 class="duck-ttl">Learning Aids</h3>
                            <p class="cta-flat">Flat
                                10% Off</p>
                            <div class="text-center d-flex justify-content-center">
                                <a href="#" class="shop-btn   text-center d-block w-150">Shop Now</a>
                            </div>
                        </div>
                        <div class="img d-lg-block d-none">
                            <img src="./img/learnimg.webp" class="learn-img" alt="duck-img" title="duck-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- duck cta section stat  -->
    <!-- active toy start  -->
    <section class="sendory-toy gd-blue-bg">
        <div class="container">
            <div class="row pt-30 align-items-center">
                <div class="col-lg-3">
                    <h3 class="sen-title">Sensory Toys</h3>
                </div>
                <div class="col-lg-4">
                    <p class="sensory-sun-title">Hand-picked products to help special kids learn to use all their senses
                        together – that is touch, smell, taste, sight and hearing. </p>
                </div>

            </div>
            <!-- slider  -->
            <div class="sensory-slider mt-40">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel">
                            <div class="item">
                                <div class="sensory-product-card-container">
                                    <div class="sen-product-img-container position-relative">
                                        <a href="product-inner.php"><img src="./img/book.jpg" class="sensory-product-img"
                                                alt="sensory-product" title="sensory-product"></a>
                                        <div class="product-wish">
                                            <a href="product-inner.php" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart wish-icon"></i></a>
                                        </div>
                                    </div>
                                    <div class="sen-product-text-container">
                                        <a href="product-inner.php" class="sen-product-name text-decoration-none">Blue
                                            Motion Glitter Lava Lamp 16 Inch (Sliver Base)</a>
                                        <div class="mb-1">
                                            <span class="modal-star fs-14 bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382
                                                Ratings&nbsp; &amp;
                                                &nbsp;3,992 Reviews</span>
                                        </div>
                                        <p class="sen-product-sub">Festive Ambiance: The Decorative Wish Ball LED
                                            Curtain..</p>
                                        <div class="mb-2">
                                            <span
                                                class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span>
                                            <span class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                            <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                        </div>
                                        <a href="product-inner.php"
                                            class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- active toy end  -->
    <!-- play and learn cta section -->
    <section class="play-and-learn">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="position-relative">
                        <div>
                            <img src="./img/play-learn-cta.webp" class="img-fluid ofc" alt="cta" title="cta">
                            <div class="p-ab">
                                <h3 class="play-text">Play and Learn</h3>
                                <a href="#" class="cta-shop-now pad-btn-sm d-inline-block mt-2">Shop Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- play and learn cta section -->
    <!-- claming-input start  -->
    <section class="sendory-toy light-blue-bg">
        <div class="container">
            <div class="row pt-30 align-items-center">
                <div class="col-lg-3">
                    <h3 class="sen-title">Calming Input
                    </h3>
                </div>
                <div class="col-lg-4">
                    <p class="sensory-sun-title">Hand-picked products to help special kids learn to use all their senses
                        together – that is touch, smell, taste, sight and hearing. </p>
                </div>

            </div>
            <!-- slider  -->
            <div class="sensory-slider mt-40">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel">
                            <div class="item">
                                <div class="sensory-product-card-container">
                                    <div class="sen-product-img-container position-relative">
                                        <a href="product-inner.php"><img src="./img/book.jpg" class="sensory-product-img"
                                                alt="sensory-product" title="sensory-product"></a>
                                        <div class="product-wish">
                                            <a href="product-inner.php" class="text-decoration-none"><i
                                                    class="fa-regular fa-heart wish-icon"></i></a>
                                        </div>
                                    </div>
                                    <div class="sen-product-text-container">
                                        <a href="product-inner.php" class="sen-product-name text-decoration-none">Blue
                                            Motion Glitter Lava Lamp 16 Inch (Sliver Base)</a>
                                        <div class="mb-1">
                                            <span class="modal-star fs-14 bg-green">4.9 ★</span>
                                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382
                                                Ratings&nbsp; &amp;
                                                &nbsp;3,992 Reviews</span>
                                        </div>
                                        <p class="sen-product-sub">Festive Ambiance: The Decorative Wish Ball LED
                                            Curtain..</p>
                                        <div class="mb-2">
                                            <span
                                                class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span>
                                            <span class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                            <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                        </div>
                                        <a href="product-inner.php"
                                            class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- claming input end  -->
    <!-- testimonial start -->
    <section class="testimonial">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h4 class="sen-title">Testimonials</h4>
                </div>
            </div>
            <div class="testimonial-container mt-40">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel">

                            <div class="item">
                                <div class="testimonial-card">
                                    <div>
                                        <span class="client-name">Dr. Sadhana Nayak</span>
                                        <p class="client-feedback">I have been using your portal for sending gifts for my
                                            Grandson, who happens to be special. He really loves them. May god bless your
                                            team.</p>
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="testimonial-card">
                                    <div>
                                        <span class="client-name">Sarita Swain</span>
                                        <p class="client-feedback">Your sensory pathways are a major attraction at my play
                                            school. The kids love them. Dealing with you has been a pleasure.</p>
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="testimonial-card">
                                    <div>
                                        <span class="client-name">Sejal Shah</span>
                                        <p class="client-feedback">I was able to customize a weighted blanket just perfect
                                            for my child. Thank you for the fast delivery.</p>
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="testimonial-card">
                                    <div>
                                        <span class="client-name">Sachin Gokhale</span>
                                        <p class="client-feedback">The directory section on special schools is helpful.
                                            Much needed information is easily available.</p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial end -->
    <!-- explore brands  -->
    <section class="explore-brand">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h5 class="sen-title">
                        Explore Our Brands
                    </h5>
                </div>
            </div>
            <!-- brand slider section  -->
            <div class="brand-slider mx-1246 mt-40">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="owl-carousel">
                            <div class="item">
                                <img src="./img/brand/brand-4.webp" alt="img" title="img">
                            </div>
                            <div class="item">
                                <img src="./img/brand/brand-5.webp" alt="img" title="img">
                            </div>
                            <div class="item">
                                <img src="./img/brand/brand-6.webp" alt="img" title="img">
                            </div>
                            <div class="item">
                                <img src="./img/brand/brand-1.webp" alt="img" title="img">
                            </div>
                            <div class="item">
                                <img src="./img/brand/brand-2.webp" alt="img" title="img">
                            </div>
                            <div class="item">
                                <img src="./img/brand/brand-3.webp" alt="img" title="img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- explore brands  -->
    <!-- about us start  -->
    <section class="about-us mx-1246">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="about-img">
                        <img src="./img/aboutimg1.webp" class="img-fluid about-img-one" alt="about-img"
                            class="about-img">
                        <img src="./img/aboutimg2.webp" class="img-fluid about-img-two" alt="about-img-two"
                            title="about-img-two">
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="">
                        <h6 class="sen-title mb-4">About Us</h6>
                        <p class="primary-font color-39">Our mission is to create best learning experiences and happiness
                            for your Autistic Child. We source and manufacture all of our products with care, ensuring that
                            any product that you find here is best suitable for your autistic child’s need. Explore our
                            activity toys for autistic kids, to give your child the much-needed fun with learning, or our
                            sensory products for autism, to give them a sense of soothing calmness.</p>
                        <p class="primary-font color-39">GoC also give you an opportunity to explore the best gifts for an
                            Autistic child or spread Autism awareness among all for a more accepting environment for the
                            Autistic. We are tirelessly working</p>
                        <a href="#" class="btn-red primary-font text-decoration-none">Read More <span></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about us end  -->
    <!-- goc cta start  -->
    <section class="cta">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 mb-sm-20">
                    <div class="cta-card d-flex align-items-center">
                        <div class="position-relative me-3">
                            <img src="./img/shiping_circle1.webp" class="img-fluid cta-cruve-img" alt="img"
                                title="img">
                            <span class="cta-icon"><i class="fa-solid fa-truck"></i></span>
                        </div>
                        <div>
                            <span class="d-block cta-title primary-font">Free Shipping</span>
                            <p class="mb-0 primary-font text-cta">On All Orders Over Rs.599</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-sm-20">
                    <div class="cta-card d-flex align-items-center">
                        <div class="position-relative me-3">
                            <img src="./img/shiping_circle2.webp" class="img-fluid cta-cruve-img" alt="img"
                                title="img">
                            <span class="cta-icon"><i class="fa-solid fa-credit-card"></i></span>
                        </div>
                        <div>
                            <span class="d-block cta-title primary-font">Secure Payment</span>
                            <p class="mb-0 primary-font text-cta">All Cards Accepted</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-sm-20">
                    <div class="cta-card d-flex align-items-center">
                        <div class="position-relative me-3">
                            <img src="./img/shiping_circle3.webp" class="img-fluid cta-cruve-img" alt="img"
                                title="img">
                            <span class="cta-icon"><i class="fa-solid fa-headphones"></i></span>
                        </div>
                        <div>
                            <span class="d-block cta-title primary-font">Help Center</span>
                            <p class="mb-0 primary-font text-cta">24/7 Support System</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-sm-20">
                    <div class="cta-card d-flex align-items-center">
                        <div class="position-relative me-3">
                            <img src="./img/shiping_circle4.webp" class="img-fluid cta-cruve-img" alt="img"
                                title="img">
                            <span class="cta-icon"><i class="fa-solid fa-percent"></i></span>
                        </div>
                        <div>
                            <span class="d-block cta-title primary-font">Discounts</span>
                            <p class="mb-0 primary-font text-cta">Best Prices Guaranteed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- goc cta end  -->
    @include('frontend.include.footer-1')
@endsection
@section('script')
@endsection
