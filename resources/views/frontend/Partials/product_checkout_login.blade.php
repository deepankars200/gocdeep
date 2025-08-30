<section class="bg-color mb-5">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-8 order-lg-0 order-1 ps-0" id="login-detail-section">
                <div class="row">
                    <div class="col-lg-12 p-0">

                        <div class="d-address-head d-flex justify-content-start align-items-center gap-2">
                            <div class="sec-adress-count">
                                <p class="log-id-count bg-white fs-12  ">1</p>
                            </div>
                            <div class="d-address">
                                <h6 class="m-0">LOG IN</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12  mb-4 d-block px-0" id="userDetailsShow">
                        <div class="login-change ad-area p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="w-35">
                                    <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                                        @csrf
                                        <div class="form-group form-group-edited mb-4">
                                            <label class="required">Phone Number / Email</label>
                                            <input type="text" id="phNum" name="ph_number" class="form-control">
                                            <div class="invalid-feedback text-start">Enter your valid email / phone
                                            </div>
                                        </div>
                                        <div class="form-group form-group-edited mb-4">
                                            <label class="required">Password</label>
                                            <input type="password" class="form-control password" id="user_password"
                                                name="password" autocomplete="off">
                                            <i class="fa fa-eye-slash eye-icon"></i>
                                            <div class="invalid-feedback text-start">Password didn't match</div>
                                        </div>
                                        <input type="text" name="action_type" id="actionType" hidden>
                                        <input type="text" name="product_id" id="productId" hidden>
                                        <button type="submit" id="submitLoginForm"
                                            class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-2 pb-2 ms-0">Sign
                                            In </button>
                                            
                                    </form>
                                    <p class="mt-2">Don't have an account ?<a href="{{route('homepage_signup')}}"> Sign Up</a></p>
                                </div>
                                <div class="">
                                    <p class="text-muted fs-13">Advantage of our secure Login</p>
                                    <p><i class="pe-2 text-main-color fa fa-truck"></i>Easily Track Orders, Hassle Free
                                        Returns</p>
                                    <p><i class="pe-2 text-main-color fa fa-bell"></i>Get Relevant Alerts,
                                        Recommendation</p>
                                    <p><i class="pe-2 text-main-color fa fa-star"></i>Wishlist, Reviews, Ratings and
                                        more.</p>
                                </div>
                            </div>
                            <p class="text-muted fs-11 py-2">Please not that upon clicking"Logout" you will loose all
                                items in cart and will
                                be redirected to home page.</p>
                        </div>
                    </div>
                    <div class="col-lg-12 px-0">
                        <div class="order-summary mt-4 d-flex justify-content-start align-items-center gap-2">
                            <div class="sec-adress-count">
                                <p class="order-count  fs-12  ">2</p>
                            </div>
                            <div class="">
                                <h6 class="m-0">DELIVERY ADDRESS</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 px-0">
                        <div class="order-summary mt-4 d-flex justify-content-start align-items-center gap-2">
                            <div class="sec-adress-count">
                                <p class="order-count  fs-12  ">3</p>
                            </div>
                            <div class="">
                                <h6 class="m-0">ORDER SUMMARY</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 px-0">
                        <div class="order-summary mt-4 d-flex justify-content-start align-items-center gap-2">
                            <div class="sec-adress-count">
                                <p class="order-count  fs-12  ">4</p>
                            </div>
                            <div class="">
                                <h6 class="m-0">PAYMENT OPTIONS</h6>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- <div class="col-lg-4 p-0 checkout-price-section">
                @include('frontend.Partials.cart_price', [
                    'totalMrp' => $totalMrp,
                    'totalOurprice' => $totalOurprice,
                ])
            </div> --}}
        </div>
        {{-- <input type="text" id="buy-now-field" value="{{ $buyNow }}" hidden> --}}
    </div>
</section>

