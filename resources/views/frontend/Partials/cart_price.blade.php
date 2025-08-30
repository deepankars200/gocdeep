@if ($itemCount)
    <div class="sticky mb-3">
        <div class="cart-inner-card ">
            <div class="cart-right">
                <p class="mb-3 primary-font font-600">Price details</p>
            </div>
            <div class="mt-4 card-price-details-div" id="cartPriceBreakupWrapper">
                <div class="cart-right-price d-flex justify-content-between">
                    <div class="">
                        <p class="mb-0 primary-font font-15">Price ({{ $itemCount }} items)</p>
                    </div>
                    <div class="mb-0 font-15">
                        <p>₹{{ $totalMrp }}</p>
                    </div>
                </div>
                <div class="cart-right-price d-flex justify-content-between mt-2">
                    <div class="">
                        <p class="mb-0 primary-font font-15">Discount <span class="text-main-color">(6%)</span></p>
                    </div>
                    <div class="mb-0 font-15">
                        <p class="color-green primary-font">− ₹{{ $totalMrp - $totalOurprice }}</p>
                    </div>
                </div>
                @if (isset($totalDiscount))
                    <div class="cart-right-price d-flex justify-content-between mt-2" id="couponDiscountWrapper">
                        <div class="">
                            <p class="mb-0 primary-font font-15">Coupon Discount</p>
                        </div>
                        <div class="mb-0 font-15">
                            <p class="color-green primary-font">- ₹{{ $totalDiscount }}</p>
                        </div>
                    </div>
                @endif
                <div class="cart-right-price d-flex justify-content-between mt-2">
                    <div class="">
                        <p class="mb-0 primary-font font-15">Delivery Charges</p>
                    </div>
                    <div class="mb-0 font-15">
                        <p class="color-green primary-font">Free</p>
                    </div>
                </div>
            </div>
            <div class="cart-right-total-price pb-3 mt-4 mb-3">

                <div class="cart-right-price d-flex justify-content-between align-items-center mt-2">
                    <div class="">
                        <p class="mb-0 fs-18 primary-font font-700">Total Amount</p>
                        <p class="text-main-color fs-13 mb-0">Inclusive of all taxes</p>
                    </div>
                    <div class="mb-0 font-15">
                        <p class="mb-0 fs-18 primary-font font-700"> ₹{{ $totalOurprice }}</p>
                    </div>
                </div>
            </div>
            <p class="text-green mt-2 mb-0 w-500 fs-11">You will save <span
                    class="w-600">₹{{ $totalMrp - $totalOurprice }}</span>
                on this order!</p>
            @if (auth()->check())
                @if (!isset($parentPage) || $parentPage!='cart')
                    @if (isset($coupon))
                        <div class="row">
                            <div class="col-lg-8 px-0">
                                <input type="text" minlength="6" maxlength="8" value="{{ $coupon->coupon_code }}"
                                    name="coupon_code" id="couponCode" placeholder="Enter Coupon Code" disabled>
                            </div>
                            <div class="col-lg-4 pe-0" id="applyRemoveWrapper">
                                <button type="button" id="removeCouponBtn" onclick="removeCoupon()" class="btn-btn-primary">Remove</button>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-lg-8 px-0">
                                <input type="text" minlength="6" maxlength="8" 
                                    name="coupon_code" id="couponCode" placeholder="Enter Coupon Code">
                            </div>
                            <div class="col-lg-4 pe-0" id="applyRemoveWrapper">
                                <button type="button" id="applyCouponBtn" onclick="applyCoupon()"
                                    class="btn-btn-primary w-100">Apply</button>
                            </div>
                        </div>
                    @endif                    
                @endif
            @endif
            {{-- <p class="text-green mt-1 w-500 fs-11">Order products worth Rs 500 more to get Free Shipping !</p> --}}
            @if (isset($parentPage) && $parentPage == 'cart' && $itemCount)
                <div class="my-2">
                    <a href="{{ route('product_checkout_page') }}"
                        class="buy-btn-cart product-btn h-up text-center d-block w-100"><span
                            class="me-2 align-middle"><i class="fa fa-truck"></i></span>Place order</a>
                </div>
            @endif

        </div>
        <div class="payment-assurance d-flex justify-content-start align-items-center gap-2 mx-4 ">
            <img src="{{ asset('assets-frontend/img/shield_5f9216.png') }}" alt="">
            <p class="text-muted fs-13">Safe and Secure Payments. Easy returns. 100% Authentic products</p>
        </div>
    </div>
@endif
