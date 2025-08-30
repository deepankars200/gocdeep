@extends('frontend.layout.master_layout')
@extends('frontend.include.top-header')

@section('main-content')
<section class="">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-info-rank">
                    <a href="index.php" class="primary-font text-decoration-none">Home</a>
                    <a class="primary-font text-decoration-none" href="#">You Search For a Book</a>

                </div>
            </div>
        </div>
    </div>
</section>
<section class="filter-pad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 order-lg-0 order-1">
                <div class="filter-card">
                    <h1 class="filter-title">Filter</h1>
                    <div class="filter-inner">
                        <!-- box start  -->
                        <div class="filter-box">
                            <div class="filter-box-header">
                                <div class="row align-items-center">
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-9">
                                        <span class="d-block filter-heading">Short By</span>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                        <span class="filter-icon"><i
                                                class="fa-solid fa-chevron-up fa-rotate-180"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-box-content mt-30">
                                <div class="goc-radio  mb-3">
                                    <form action="#">
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="radio1" name="optradio"
                                                value="option1" checked>
                                            <label class="form-check-label" for="radio1">Relevance</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="radio2" name="optradio"
                                                value="option2">
                                            <label class="form-check-label" for="radio2">Popularity</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="radio3" name="optradio"
                                                value="option2">
                                            <label class="form-check-label" for="radio3">Price -- Low to
                                                High</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="radio4" name="optradio"
                                                value="option2">
                                            <label class="form-check-label" for="radio4">Price -- High to
                                                Low</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="radio5" name="optradio"
                                                value="option2">
                                            <label class="form-check-label" for="radio5">Newest First</label>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- box end  -->
                        <!-- box start  -->
                        <div class="filter-box">
                            <div class="filter-box-header">
                                <div class="row align-items-center">
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-9">
                                        <span class="d-block filter-heading">Price</span>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                        <span class="filter-icon"><i
                                                class="fa-solid fa-chevron-up fa-rotate-180"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-box-content mt-30">
                                <div>
                                    <div class="rslider">
                                        <div class="progress"></div>
                                    </div>
                                    <div class="range-input">
                                        <input type="range" id="rangeMin" class="range-min" min="0" max="10000"
                                            value="0" step="100">
                                        <input type="range" id="rangeMax" class="range-max" min="0" max="10000"
                                            value="10000" step="100">
                                    </div>
                                    <p class="primary-font price-update font-14">Price - ₹ <span
                                            id="minPrice">0</span> - ₹ <span id="maxPrice">500</span> </p>
                                </div>
                            </div>
                        </div>
                        <!-- box end  -->
                        <!-- box start  -->
                        <div class="filter-box">
                            <div class="filter-box-header">
                                <div class="row justify-content-between">
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-9">
                                        <span class="d-block filter-heading">Categories</span>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                        <span class="filter-icon"><i
                                                class="fa-solid fa-chevron-up fa-rotate-180"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-box-content">
                                <div>
                                    <ul class="filter-menu-list ps-0">
                                        <li><a href="#">Awareness & Gifts</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Awareness Products</a><span
                                                        class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Books</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Awareness Products</a><span
                                                        class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Everyday</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Everyday</a><span class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Learning Aid</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Everyday</a><span class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Play & Learn</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Everyday</a><span class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Sensory</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Everyday</a><span class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Special Food</a><span class="filter-link-icon"></span>
                                            <ul class="filter-mega-menu-container">
                                                <li> <a href="#">Everyday</a><span class="filter-link-icon"></span>
                                                    <ul class="filter-mega-menu-container">
                                                        <li><a href="#">Coffee Mugs</a></li>
                                                        <li><a href="#">Framed Posters</a></li>
                                                        <li><a href="#">Mobile Cases</a></li>
                                                        <li><a href="#">Note Books </a></li>
                                                        <li><a href="#">Other Collecables </a></li>
                                                        <li><a href="#">Sippers </a></li>
                                                        <li><a href="#">Stickers </a></li>
                                                        <li><a href="#">Table Coasters </a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- box end  -->
                        <!-- box start  -->
                        <div class="filter-box border-bottom-none">
                            <div class="filter-box-header">
                                <div class="row justify-content-between">
                                    <div class="col-lg-9 col-lg-9 col-md-9 col-sm-9 col-9">
                                        <span class="d-block filter-heading">Interventions</span>
                                    </div>
                                    <div class="col-lg-3 col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                        <span class="filter-icon"><i
                                                class="fa-solid fa-chevron-up fa-rotate-180"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-box-content">
                                <div>
                                    <ul class="filter-menu-list ps-0">
                                        <li><a href="#">Alphabet Recognition </a></li>
                                        <li><a href="#">Analytical and Logical </a></li>
                                        <li><a href="#">Arithmetic Skills </a></li>
                                        <li><a href="#">Auditory Development </a></li>
                                        <li><a href="#">Calming Input </a></li>
                                        <li><a href="#">Cognitive Development </a></li>
                                        <li><a href="#">Color Recognition </a></li>
                                        <li><a href="#">Concentration & Focus </a></li>
                                        <li><a href="#">Counting </a></li>
                                        <li><a href="#">Creativity And Imagination </a></li>
                                        <li><a href="#">Environment Awareness </a></li>
                                        <li><a href="#">Fine Motor Skills </a></li>
                                        <li><a href="#">Gross Motor Skills </a></li>
                                        <li><a href="#">Hand Eye Coordination </a></li>
                                        <li><a href="#">Memory Building </a></li>
                                        <li><a href="#">Number Recognition </a></li>
                                        <li><a href="#">Object recognition </a></li>
                                        <li><a href="#">Problem Solving </a></li>
                                        <li><a href="#">Sequencing </a></li>
                                        <li><a href="#">Shape Recognition </a></li>
                                        <li><a href="#">Social Skills </a></li>
                                        <li><a href="#">Sorting </a></li>
                                        <li><a href="#">Spatial Awarness </a></li>
                                        <li><a href="#">Speech Stimulation </a></li>
                                        <li><a href="#">Strength & Balance </a></li>
                                        <li><a href="#">Tactile Input </a></li>
                                        <li><a href="#">Vestibular Input </a></li>
                                        <li><a href="#">Visual Stimulation </a></li>
                                        <li><a href="#">Vocabulary Building </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- box end  -->
                    </div>
                </div>
            </div>
            <div class="col-lg-9 order-0 order-lg-1">
                <div class="row">
                    <div class="col-lg-9">
                        <span class="font-14 primary-font mb-20 d-block">Showing 1-9 of 26 results</span>
                    </div>
                    <div class="col-lg-3 goc-d-sm-none text-end">
                        <div class="list-grid-div">
                            <span class="me-3 list-grid-icon list-grid-active" id="gocGrid"><i
                                    class="fa-solid fa-border-all"></i></span>
                            <span class="list-grid-icon" id="gocList"><i class="fa-solid fa-list"></i></span>
                        </div>
                    </div>
                </div>
                <!-- <div class="row mb-20">
                    <div class="col-lg-9">
                        <div class="d-lg-flex d-block align-items-baseline">
                            <div class="shortBy">
                                <span class="color-paragraph primary-font font-14">Short By</span>
                            </div>
                            <ul class="d-flex list-unstyled mb-0">
                                <li class="shorting-item">Popularity</li>
                                <li class="shorting-item">Price -- Low to High</li>
                                <li class="shorting-item">Price -- High to Low</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 goc-d-sm-none text-end">
                        <div class="list-grid-div">
                            <span class="me-3 list-grid-icon list-grid-active" id="gocGrid"><i class="fa-solid fa-border-all"></i></span>
                            <span class="list-grid-icon" id="gocList"><i class="fa-solid fa-list"></i></span>
                        </div>
                    </div>
                </div> -->
                <div class="serach-result-product" id="searchResultProduct">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="sensory-product-card-container">
                                <div class="sen-product-img-container position-relative">
                                    <a href="product-inner.php"><img src="./img/book.jpg"
                                            class="sensory-product-img" alt="sensory-product"
                                            title="sensory-product"></a>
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
                                        <span class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span> <span
                                                class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                        <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                    </div>
                                    <a href="product-inner.php"
                                        class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="sensory-product-card-container">
                                <div class="sen-product-img-container position-relative">
                                    <a href="product-inner.php"><img src="./img/book.jpg"
                                            class="sensory-product-img" alt="sensory-product"
                                            title="sensory-product"></a>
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
                                        <span class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span> <span
                                                class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                        <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                    </div>
                                    <a href="product-inner.php"
                                        class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="sensory-product-card-container">
                                <div class="sen-product-img-container position-relative">
                                    <a href="product-inner.php"><img src="./img/book.jpg"
                                            class="sensory-product-img" alt="sensory-product"
                                            title="sensory-product"></a>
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
                                        <span class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span> <span
                                                class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                        <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                    </div>
                                    <a href="product-inner.php"
                                        class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="sensory-product-card-container">
                                <div class="sen-product-img-container position-relative">
                                    <a href="product-inner.php"><img src="./img/book.jpg"
                                            class="sensory-product-img" alt="sensory-product"
                                            title="sensory-product"></a>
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
                                        <span class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span> <span
                                                class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                        <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                    </div>
                                    <a href="product-inner.php"
                                        class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="sensory-product-card-container">
                                <div class="sen-product-img-container position-relative">
                                    <a href="product-inner.php"><img src="./img/book.jpg"
                                            class="sensory-product-img" alt="sensory-product"
                                            title="sensory-product"></a>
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
                                        <span class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span> <span
                                                class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

                                        <span class="ms-2 fs-14 font-600 color-green">70% Off</span>

                                    </div>
                                    <a href="product-inner.php"
                                        class="shop-btn read-more text-center d-block w-150">Add To Cart</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="sensory-product-card-container">
                                <div class="sen-product-img-container position-relative">
                                    <a href="product-inner.php"><img src="./img/book.jpg"
                                            class="sensory-product-img" alt="sensory-product"
                                            title="sensory-product"></a>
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
                                        <span class="d-inline-block fs-20 primary-color me-2 primary-font">₹20,990</span> <span
                                                class="col-fade fs-16  text-decoration-line-through">₹23,990</span>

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
@include('frontend.include.footer')

@endsection
