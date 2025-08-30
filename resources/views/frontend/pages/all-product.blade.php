{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 ps-0">
                    <div class="page-info-rank mb-3 mt-4">
                        <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                        <a class=" text-decoration-none" href="#">You Search For a Book</a>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="filter-pad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 order-lg-0 order-1 ps-0">
                    <div class="filter-card">
                        <h1 class="filter-title">Filter</h1>
                        <div class="filter-inner">

                            <div class="filter-box">
                                <div class="filter-box-header">
                                    <div class="row align-items-center">
                                        <div class="col-lg-9 col-md-9 col-sm-9 col-9 p-0">
                                            <span class="d-block filter-heading">Price</span>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                            <span class="filter-icon"><i
                                                    class="fa  fa-angle-up fs-4 fa-rotate-180"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-box-content mt-30">
                                    <div class="flex relative justify-center items-center h-20 w-full mx-auto rounded">

                                        &nbsp;
                                        <div class="range-slider">
                                            <div class="progress"></div>
                                            <span class="range-min-wrapper">
                                                <input class="range-min" type="range" min="0" max="100"
                                                    value="0">
                                            </span>
                                            <span class="range-max-wrapper">
                                                <input class="range-max" type="range" min="0" max="100"
                                                    value="100">
                                            </span>
                                        </div>
                                        &nbsp;
                                        <span
                                            class="range-values d-flex flex-wrap justify-content-start gap-3 align-items-center">
                                            <p class="m-0">Price</p>
                                            <p class="mb-0">:</p>
                                            <div
                                                class="min-value numberVal d-flex align=items-center gap-1 justify-content-center">
                                                <i class="fa fa-rupee fs-6 text-muted"></i><input type="number"
                                                    class="" min="0" max="100" value="0" disabled>
                                            </div>
                                            <p class="mb-2">.</p>
                                            <div
                                                class="max-value numberVal d-flex align=items-center justify-content-center gap-1">
                                                <i class="fa fa-rupee fs-6 text-muted"></i><input type="number"
                                                    class="border text-center" min="0" max="100" value="100  "
                                                    disabled>
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </div>
                          
                            <div class="filter-box">
                                <div class="filter-box-header">
                                    <div class="row justify-content-between">
                                        <div class="col-lg-9 col-md-9 col-sm-9 col-9 p-0">
                                            <span class="d-block filter-heading">Categories</span>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                            <span class="filter-icon"><i
                                                    class="fa  fa-angle-up fs-4 fa-rotate-180"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-box-content">
                                    <div>
                                        <ul class="filter-menu-list ps-0">
                                            <li class="filter-dropdown-head"><a href="#">Awareness &amp; Gifts <span
                                                        class="filter-link-icon "></span></a>
                                                <ul class="filter-mega-menu-container  pe-3 d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Awareness
                                                            Products <span class="filter-link-icon "></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                                            <li class="filter-dropdown-head"><a href="#">Books <span
                                                        class="filter-link-icon"></span></a>
                                                <ul class="filter-mega-menu-container d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Awareness
                                                            Products <span class="filter-link-icon"></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                                            <li class="filter-dropdown-head"><a href="#">Everyday <span
                                                        class="filter-link-icon "></span></a>
                                                <ul class="filter-mega-menu-container ps-3 d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Everyday <span
                                                                class="filter-link-icon "></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                                            <li class="filter-dropdown-head"><a href="#">Learning Aid <span
                                                        class="filter-link-icon"></span></a>
                                                <ul class="filter-mega-menu-container d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Everyday <span
                                                                class="filter-link-icon"></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                                            <li class="filter-dropdown-head"><a href="#">Play &amp; Learn <span
                                                        class="filter-link-icon"></span></a>
                                                <ul class="filter-mega-menu-container d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Everyday <span
                                                                class="filter-link-icon"></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                                            <li class="filter-dropdown-head"><a href="#">Sensory <span
                                                        class="filter-link-icon"></span></a>
                                                <ul class="filter-mega-menu-container d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Everyday <span
                                                                class="filter-link-icon"></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                                            <li class="filter-dropdown-head"><a href="#">Special Food <span
                                                        class="filter-link-icon"></span></a>
                                                <ul class="filter-mega-menu-container d-none">
                                                    <li class="filter-dropdown-secHead"> <a href="#">Everyday <span
                                                                class="filter-link-icon"></span></a>
                                                        <ul class="filter-mega-menu-container  d-none">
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
                           
                            <div class="filter-box border-bottom-none">
                                <div class="filter-box-header">
                                    <div class="row justify-content-between">
                                        <div class="col-lg-9 col-lg-9 col-md-9 col-sm-9 col-9">
                                            <span class="d-block filter-heading">Interventions</span>
                                        </div>
                                        <div class="col-lg-3 col-lg-3 col-md-3 col-sm-3 col-3 text-end">
                                            <span class="filter-icon"><i
                                                    class="fa  fa-angle-up fs-4 fa-rotate-180"></i></span>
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
                                            <li><a href="#">Concentration &amp; Focus </a></li>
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
                                            <li><a href="#">Strength &amp; Balance </a></li>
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
                <div class="col-lg-9 order-0 order-lg-1 pe-0">
                    <div class="row mb-4 justify-content-start align-items-center border-1">
                        <div class="col-lg-6 ">
                            <span class="font-14   d-block">Showing 1–9 of {{ $totalProduct }} results</span>
                        </div>
                        <div class="col-lg-5">

                            <div class="right-heading ">
                                <form id="searchFilterForm" action="{{ route('all_product_search_filter') }}"
                                    method="post" class="form-group d-flex justify-content-end align-items-center gap-2">
                                    @csrf
                                    <label for="short ">Short By</label>
                                    <select class="d-block mt-2 mb-2" id="sortOption" name="sortParam">
                                        <option value="relevance"
                                            {{ isset($sortParam) && $sortParam == 'relevance' ? 'selected' : null }}>
                                            Relevance
                                        </option>
                                        <option value="popular"
                                            {{ isset($sortParam) && $sortParam == 'popular' ? 'selected' : null }}>
                                            Popularity
                                        </option>
                                        <option value="lowtohigh"
                                            {{ isset($sortParam) && $sortParam == 'lowtohigh' ? 'selected' : null }}>Price
                                            -- Low
                                            to High</option>
                                        <option value="hightolow"
                                            {{ isset($sortParam) && $sortParam == 'hightolow' ? 'selected' : null }}>Price
                                            -- High
                                            to Low</option>
                                        <option value="latestfirst"
                                            {{ !isset($sortParam) || $sortParam == 'latestfirst' ? 'selected' : null }}>
                                            Newest
                                            First</option>
                                        <option value="oldestfirst"
                                            {{ isset($sortParam) && $sortParam == 'oldestfirst' ? 'selected' : null }}>
                                            Oldest
                                            First</option>
                                    </select>
                                </form>
                            </div>

                        </div>
                        <div class="col-lg-1 goc-d-sm-none text-end">
                            <div class="list-grid-div">
                                <span class="me-1 list-grid-icon active" onclick="gocCard()" id="gocGrid"><i
                                        class="fa  fa-th-large"></i></span>
                                <span class="list-grid-icon" onclick="gocList()" id="gocList"><i
                                        class="fa  fa-list "></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="serach-result-product list-layout" id="searchResultProduct">
                        <div class="row">
                            @isset($allProduct)
                                @include('frontend.Partials.all_product_partial', [
                                    'allProduct' => $allProduct,
                                    'currentPage' => $currentPage,
                                ])
                               
                                @php
                                    // dd($allProduct);
                                @endphp
                                @if ($allProduct->hasPages())
                                    <div class="col-lg-12">
                                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                            style="display: flex; justify-content: center;">
                                            
                                            @if ($allProduct->onFirstPage())
                                                <a href="javascript:void(0);" class="next page-numbers disabled"
                                                    aria-disabled="true" aria-label="@lang('pagination.previous')">
                                                    <i class="bx bx-left-arrow-alt"></i>
                                                </a>
                                            @else
                                                <a href="{{ $allProduct->previousPageUrl() }}" class="next page-numbers"
                                                    rel="prev" aria-label="@lang('pagination.previous')">
                                                    <i class="bx bx-left-arrow-alt"></i>
                                                </a>
                                            @endif

                                           
                                            <?php
                                            $start = $allProduct->currentPage() - 2;
                                            $end = $allProduct->currentPage() + 2;
                                            if ($start < 1) {
                                                $start = 1;
                                                $end += 1;
                                            }
                                            if ($end >= $allProduct->lastPage()) {
                                                $end = $allProduct->lastPage();
                                            }
                                            ?>

                                            
                                            @if ($start > 1)
                                                <a href="{{ $allProduct->url(1) }}" class="page-numbers">1</a>
                                                @if ($allProduct->currentPage() != 4)
                                                    <span class="page-numbers disabled">...</span>
                                                @endif
                                            @endif

                                            
                                            @for ($i = $start; $i <= $end; $i++)
                                                <a href="{{ $allProduct->url($i) }}"
                                                    class="page-numbers {{ $allProduct->currentPage() == $i ? 'current' : '' }}">
                                                    {{ $i }}
                                                </a>
                                            @endfor

                                            
                                            @if ($end < $allProduct->lastPage())
                                                @if ($allProduct->currentPage() + 3 != $allProduct->lastPage())
                                                    <span class="page-numbers disabled">...</span>
                                                @endif
                                                <a href="{{ $allProduct->url($allProduct->lastPage()) }}"
                                                    class="page-numbers">
                                                    {{ $allProduct->lastPage() }}
                                                </a>
                                            @endif

                                           
                                            @if ($allProduct->hasMorePages())
                                                <a href="{{ $allProduct->nextPageUrl() }}" class="next page-numbers"
                                                    rel="next" aria-label="@lang('pagination.next')">
                                                    <i class="bx bx-right-arrow-alt"></i>
                                                </a>
                                            @else
                                                <a href="javascript:void(0);" class="next page-numbers disabled"
                                                    aria-disabled="true" aria-label="@lang('pagination.next')">
                                                    <i class="bx bx-right-arrow-alt"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                
                            @endisset
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="justify-content-center">
                        <h3>Login</h3>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mt-4 text-center">
                            <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                                @csrf
                                <div class="form-group mb-4">
                                    <label class="required">Phone Number / Email</label>
                                    <input type="text" id="phNum" name="ph_number" class="form-control">
                                    <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="required">Password</label>
                                    <input type="password" class="form-control password" id="user_password"
                                        name="password" autocomplete="off">
                                    <i class="far fa-eye-slash"></i>
                                    <div class="invalid-feedback text-start">Password didn't match</div>
                                </div>
                                <input type="text" name="action_type" id="actionType" hidden>
                                <input type="text" name="product_id" id="productId" hidden>
                                <button type="submit" id="submitLoginForm"
                                    class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3">Sign
                                    In </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        function gocList(e) {
            $('.gList').addClass('col-lg-12');
            $('.sensory-product-card-container').addClass('d-flex');
            $('#gocList').addClass('active');
            $('#gocGrid').removeClass('active');
            $('.sen-product-img-container').css('width', '400');
            $('.sen-product-text-container').addClass('w-50');

        }

        function gocCard(e) {
            $('.gList').removeClass('col-lg-12');
            $('.sensory-product-card-container').removeClass('d-flex');
            $('#gocGrid').addClass('active');
            $('#gocList').removeClass('active');
            $('.sen-product-img-container').css('width', 'auto');
            $('.sen-product-text-container').removeClass('w-50');
        }
    </script>
    <script>
        $('#sortOption').change(function(e) {
            e.preventDefault();
            let selectedOption = $(this).val();
            if (selectedOption === "latestfirst" || selectedOption === "hightolow" || selectedOption ===
                "lowtohigh" || selectedOption === "oldestfirst") {
                $("#searchFilterForm").submit();
            }
        });
    </script>
    <script>
        function addToCart(productId) {
            $.ajax({
                url: '/add-to-cart/' + productId + '/product',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                },
                success: function(response) {
                    if (response.status === 200) {
                        $(`#addToCartBtnWrapper${productId}`).html(
                            `<span class="shop-btn read-more text-center d-block w-100  cursor-pointer go-to-cart">Go
                                    To
                                    Cart</span>`
                        )
                        if (response.cartCount) {
                            $(`#cartCounterText`).text(response.cartCount);
                        }

                    }
                    console.log("Response:", response);
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
    <script>
        function toggleWishlist(productId) {
            const spanElement = $(`[data-product-id="${productId}"]`); 
            let wishlistStatus = spanElement.data("wishlist-status");
            let initUrl = wishlistStatus ? '/remove_from_wishlist/' : '/add-to-wishlist/';

            $.ajax({
                url: initUrl + productId,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                },
                success: function(response) {
                    console.log("Response:", response);
                    if (initUrl === "/remove_from_wishlist/") {
                        new Notify({
                            status: 'success',
                            title: 'Wishlist Updated',
                            text: 'Product  removed from wishlist successfully',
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
                        spanElement.attr("data-wishlist-status", false);
                        spanElement.data("wishlist-status", false); 
                        spanElement.find('i.wish-icon').css('color', '');
                    } else if (initUrl === "/add-to-wishlist/") {
                        new Notify({
                            status: 'success',
                            title: 'Wishlist Updated',
                            text: 'Product  added to wishlist successfully',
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
                        spanElement.attr("data-wishlist-status", true);
                        spanElement.data("wishlist-status", true); 
                        spanElement.find('i.wish-icon').css('color', 'red');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
    <script>
        function openLoginModal(product_id, action_type) {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            $('#actionType').val(action_type);
            $('#productId').val(product_id);
            loginModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            // $('#phNum').focus();
            $('#phNum').keypress(function(e) {
                $('#phNum').removeClass('is-invalid');
            });
            $('#user_password').keypress(function(e) {
                $('#user_password').removeClass('is-invalid');
            });
            $('#submitLoginForm').click(function(e) {
                e.preventDefault();
                var inputVal = $('#phNum').val().trim();
                var password = $('#user_password').val().trim();
                var isValid = false;

                if (inputVal === "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number or Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                    $('#phNum').parent().find('.invalid-feedback').text('');
                    $('#phNum').parent().find('.invalid-feedback').text(
                        'Enter Email or Phone No To Continue');
                    $('#phNum').focus();
                } else {
                    
                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (emailRegex.test(inputVal)) {
                        // Valid email
                        isValid = true;
                    } else if (/^\d+$/.test(inputVal)) {
                        
                        if (inputVal.length === 10) {
                            isValid = true;
                        } else {
                            Snackbar.show({
                                text: 'Please Enter a Valid 10-digit Phone Number',
                                pos: 'bottom-center'
                            });
                            $('#phNum').addClass('is-invalid');
                            $('#phNum').parent().find('.invalid-feedback').text('');
                            $('#phNum').parent().find('.invalid-feedback').text(
                                'Enter a Valid 10-digit Phone Number');
                            $('#phNum').focus();
                        }
                    } else {
                        Snackbar.show({
                            text: 'Please Enter a Valid Email Address',
                            pos: 'bottom-center'
                        });
                        $('#phNum').addClass('is-invalid');
                        $('#phNum').parent().find('.invalid-feedback').text('');
                        $('#phNum').parent().find('.invalid-feedback').text(
                            'Enter a Valid Email Address');
                        $('#phNum').focus();
                    }

                    if (isValid && password === "") {
                        Snackbar.show({
                            text: 'Please Enter Password To Continue',
                            pos: 'bottom-center'
                        });
                        $('#user_password').addClass('is-invalid');
                        $('#user_password').parent().find('.invalid-feedback').text('');
                        $('#user_password').parent().find('.invalid-feedback').text('Enter Valid Password');
                        $('#user_password').focus();
                        isValid = false;
                    }

                    if (isValid) {
                        $(e.target).text("");
                        $(e.target).attr('disabled', true);
                        $(e.target).append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                       
                        var formdata = new FormData($('#ByNumberSignUpForm')[0]);
                        $.ajax({
                            type: "POST",
                            url: "{{ route('homepage_login_post', ['source' => 'all_product']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                               
                                if (response.status === 200) {
                                    new Notify({
                                        status: 'success',
                                        title: 'Successfully Logged In',
                                        text: 'you have successfully logged in',
                                        effect: 'fade',
                                        speed: 300,
                                        showIcon: true,
                                        showCloseButton: true,
                                        autoclose: true,
                                        autotimeout: 2000,
                                        gap: 20,
                                        distance: 20,
                                        type: 1,
                                        position: 'right top'
                                    });
                                    
                                    setInterval(function() {
                                        
                                        window.location.reload();
                                    }, 1000);
                                  
                                } else if (response.status === 400) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: 'User id and password didnot matched.',
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User Id and Password Doesn't match",
                                        text: 'Please Enter Valid User Id and Password',
                                        effect: 'fade',
                                        speed: 300,
                                        showIcon: true,
                                        showCloseButton: true,
                                        autoclose: true,
                                        autotimeout: 4000,
                                        gap: 20,
                                        distance: 20,
                                        type: 1,
                                        position: 'right top'
                                    });
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    
                                } else if (response.status === 404) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: "User id didn't found in database.",
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User id didn't found in database.",
                                        text: 'Please Enter Valid User Id and Password',
                                        effect: 'fade',
                                        speed: 300,
                                        showIcon: true,
                                        showCloseButton: true,
                                        autoclose: true,
                                        autotimeout: 4000,
                                        gap: 20,
                                        distance: 20,
                                        type: 1,
                                        position: 'right top'
                                    });
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    
                                }
                            },
                            error: function(xhr, status, error) {
                                new Notify({
                                    status: 'error',
                                    title: "An error occurred.",
                                    text: ' An error occurred. Please try again.',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 4000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                                Snackbar.show({
                                    text: 'An error occurred. Please try again.',
                                    pos: 'bottom-center'
                                });
                                $(e.target).text("Sign In");
                                $(e.target).attr('disabled', false);
                            }
                        });
                    }
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on("click", ".go-to-cart", function() {
                console.log("clicked");
                window.location.href = "{{ route('cart_page') }}";
            });
        });
    </script>
@endsection --}}


@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .product-card {
            transition: box-shadow 0.2s;
        }

        .product-card:hover {
            box-shadow: 0 6px 24px 0 rgba(0, 0, 0, 0.10);
            transform: translateY(-4px);
        }

        .form-range {
            accent-color: #0066cc;
        }

        .custom-pagination .page-link {
            color: #0066cc;
            border-radius: 8px;
            margin: 0 6px;
            padding: 0.5rem 1.1rem;
            font-weight: 500;
            font-size: 1rem;
            background: #fff;
            border: 1px solid #e0e0e0;
            transition: background 0.2s, color 0.2s;
        }

        .custom-pagination .page-item.active .page-link {
            background: #0066cc;
            color: #fff;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 102, 204, 0.10);
        }

        .custom-pagination .page-link:hover {
            background: #e6f0fa;
            color: #0066cc;
        }

        .sidebar-filters {
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.04);
            padding: 2rem 1.5rem;
        }

        .sidebar-filters h6 {
            color: #222;
            font-size: 1rem;
            font-weight: 600;
        }

        .sidebar-list li {
            margin-bottom: 0.5rem;
            font-size: 15px;
        }

        .sidebar-list input[type="checkbox"] {
            accent-color: #0066cc;
            margin-right: 6px;
        }

        .sidebar-list label {
            cursor: pointer;
        }
    </style>
    <div class="container-fluid py-4" style="background: #f8f9fb; min-height: 100vh;">
        <div class="row">
            <!-- Sidebar Filters -->
            <aside class="col-lg-3 mb-4 mb-lg-0">
                <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                    <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-filter me-2"></i>Filter</h5>
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Search</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search products..." id="searchInput">
                            <button class="btn btn-outline-primary" type="button" id="searchBtn">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Price</h6>
                        <input type="range" class="form-range" min="0" max="2000" step="100">
                        <div class="d-flex justify-content-between small text-muted mt-1">
                            <span>₹0</span><span>₹2000+</span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Categories</h6>
                        <ul class="list-unstyled mb-0 sidebar-list">
                            @forelse ($categories as $item)
                                <li><input type="checkbox" id="cat1"> <label
                                        for="cat1">{{ $item->category_name }}</label>
                                </li>
                            @empty
                                <li><input type="checkbox" id="cat1"> <label for="cat1">Awareness & Gifts</label>
                                </li>
                                <li><input type="checkbox" id="cat2"> <label for="cat2">Books</label></li>
                                <li><input type="checkbox" id="cat3"> <label for="cat3">Everyday</label></li>
                                <li><input type="checkbox" id="cat4"> <label for="cat4">Learning Aid</label></li>
                                <li><input type="checkbox" id="cat5"> <label for="cat5">Play & Learn</label></li>
                                <li><input type="checkbox" id="cat6"> <label for="cat6">Sensory</label></li>
                                <li><input type="checkbox" id="cat7"> <label for="cat7">Special Food</label></li>
                            @endforelse
                        </ul>
                    </div>
                    <div>
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Interventions</h6>
                        <ul class="list-unstyled mb-0 sidebar-list" style="max-height: 120px; overflow-y: auto;">
                            @forelse ($intervention as $item)
                                <li><input type="checkbox" id="int1"> <label
                                        for="int1">{{ $item->intervention_name }}</label>
                                </li>
                            @empty
                                <li><input type="checkbox" id="int1"> <label for="int1">Concentration &
                                        Focus</label>
                                </li>
                                <li><input type="checkbox" id="int2"> <label for="int2">Counting</label></li>
                                <li><input type="checkbox" id="int3"> <label for="int3">Fine Motor Skills</label>
                                </li>
                                <li><input type="checkbox" id="int4"> <label for="int4">Object Recognition</label>
                                </li>
                                <li><input type="checkbox" id="int5"> <label for="int5">Sorting</label></li>
                                <li><input type="checkbox" id="int6"> <label for="int6">Speech & Language</label>
                                </li>
                                <li><input type="checkbox" id="int7"> <label for="int7">Visual Simulation</label>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </aside>

            <main class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <h3 class="fw-bold mb-0">You have searched for: Abacus (18 results found)</h3>
                    <div class="d-flex align-items-center gap-2">
                        <label for="sortSelect" class="me-2 small text-muted">Sort By:</label>
                        <select id="sortSelect" class="form-select form-select-sm" style="min-width: 180px;">
                            <option selected disabled>Choose...</option>
                            <option>Relevance</option>
                            <option>Popularity</option>
                            <option>Price -- Low to High</option>
                            <option>Price -- High to Low</option>
                            <option>Newest First</option>
                            <option>Oldest First</option>
                        </select>
                    </div>
                </div>
                <div class="row g-4">
                    @isset($allProduct)
                        @include('frontend.Partials.all_product_partial', [
                            'allProduct' => $allProduct,
                            'currentPage' => $currentPage,
                        ])
                        @if ($allProduct->hasPages())
                            <div class="col-lg-12">
                                <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                    style="display: flex; justify-content: center;">

                                    @if ($allProduct->onFirstPage())
                                        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                            aria-label="@lang('pagination.previous')">
                                            <i class="bx bx-left-arrow-alt"></i>
                                        </a>
                                    @else
                                        <a href="{{ $allProduct->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                            aria-label="@lang('pagination.previous')">
                                            <i class="bx bx-left-arrow-alt"></i>
                                        </a>
                                    @endif


                                    <?php
                                    $start = $allProduct->currentPage() - 2;
                                    $end = $allProduct->currentPage() + 2;
                                    if ($start < 1) {
                                        $start = 1;
                                        $end += 1;
                                    }
                                    if ($end >= $allProduct->lastPage()) {
                                        $end = $allProduct->lastPage();
                                    }
                                    ?>


                                    @if ($start > 1)
                                        <a href="{{ $allProduct->url(1) }}" class="page-numbers">1</a>
                                        @if ($allProduct->currentPage() != 4)
                                            <span class="page-numbers disabled">...</span>
                                        @endif
                                    @endif


                                    @for ($i = $start; $i <= $end; $i++)
                                        <a href="{{ $allProduct->url($i) }}"
                                            class="page-numbers {{ $allProduct->currentPage() == $i ? 'current' : '' }}">
                                            {{ $i }}
                                        </a>
                                    @endfor


                                    @if ($end < $allProduct->lastPage())
                                        @if ($allProduct->currentPage() + 3 != $allProduct->lastPage())
                                            <span class="page-numbers disabled">...</span>
                                        @endif
                                        <a href="{{ $allProduct->url($allProduct->lastPage()) }}" class="page-numbers">
                                            {{ $allProduct->lastPage() }}
                                        </a>
                                    @endif


                                    @if ($allProduct->hasMorePages())
                                        <a href="{{ $allProduct->nextPageUrl() }}" class="next page-numbers" rel="next"
                                            aria-label="@lang('pagination.next')">
                                            <i class="bx bx-right-arrow-alt"></i>
                                        </a>
                                    @else
                                        <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                            aria-label="@lang('pagination.next')">
                                            <i class="bx bx-right-arrow-alt"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endisset
                </div>
            </main>
        </div>
    </div>
@endsection

@section('script')
<script>
    $(function() {
        $(".wishlist-icon-btn").on("click", function() {
            $(this).toggleClass("is-active");
        });

        // Search functionality
        $('#searchBtn').on('click', function() {
            performSearch();
        });

        $('#searchInput').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                performSearch();
            }
        });

        function performSearch() {
            const searchTerm = $('#searchInput').val().trim();
            if (searchTerm) {
                // Update the title to show search results
                $('h3.fw-bold').text(`You have searched for: ${searchTerm} (18 results found)`);
                
                // Here you can add AJAX call to perform actual search
                // For now, just updating the title
                console.log('Searching for:', searchTerm);
            }
        }
    });
</script>

@endsection
