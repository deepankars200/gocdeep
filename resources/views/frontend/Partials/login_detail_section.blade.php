<div class="row">
    <div class="col-lg-12">

        <div class="d-address-head d-flex justify-content-start align-items-center gap-2">
            <div class="sec-adress-count">
                <p class="log-id-count bg-white fs-12  ">1</p>
            </div>
            <div class="d-address">
                <h6 class="m-0">LOG IN</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-12 mb-4 d-block" id="userDetailsShow">
        <div class="login-change ad-area p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="">
                    <p><span class="text-muted">Name</span> <span class="fs-6 w-600 ps-1">{{Auth::user()->name}}</span></p>
                    <p class=""><span class="text-muted">Phone</span> <span
                            class="fs-6 w-600 ps-1">+91{{Auth::user()->phone}}</span></p>
                    <span onclick="openLoginLogoutForm()" class="py-1 mb-2 cursor-pointer text-btn">Logout & Sign in to another account</span>
                    <span onclick="addressModify()" class="buy-btn-cart product-btn h-up text-center d-block cursor-pointer  py-2 my-2">CONTINUE
                        CHECKOUT</span>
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
    <div class="col-lg-12">
        <div class="order-summary mt-4 d-flex justify-content-start align-items-center gap-2">
            <div class="sec-adress-count">
                <p class="order-count  fs-12  ">2</p>
            </div>
            <div class="">
                <h6 class="m-0">DELIVERY ADDRESS</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="order-summary mt-4 d-flex justify-content-start align-items-center gap-2">
            <div class="sec-adress-count">
                <p class="order-count  fs-12  ">3</p>
            </div>
            <div class="">
                <h6 class="m-0">ORDER SUMMARY</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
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
