@php
    $total_our_price = 0;
    $item_count = 0;
    foreach ($cart as $item) {
        if($item['item_type']=='product'){
            // dd("kdk");
            $total_our_price += $item['item_details']->our_price;
        }
        elseif($item['item_type']=='event'){
            // dd("event");
            $total_our_price += ($item['item_details']['ticket_price']-$item['item_details']['discount_amount']);
        }
        $item_count = $item_count + 1;
    }
@endphp
<!-- first slider start  -->
<div class="first-add-on-slider mb-3  mt-lg-0 mt-md-0 mt-2">
    <div class="row offcanvas-stiky bm-1">
        <div class="col-lg-12">
            <p class="mb-0 primary-font color-main font-15">Sub-Total (For {{ $item_count }} item/s in Cart)</p>
            <div class="price">
                <span class="old-price  fs-5">₹{{ $total_our_price }} Inclusive of taxes</span>
            </div>
            {{-- <p class="primary-font color-paragraph mb-0 fs-12">Select this option at checkout</p> --}}
            <div class="button_wrap my-3">
                <button href="cart.php"
                    class="product-cart-btn w-180 mb-sm-16 d-block goc-sm-w-100 text-center text-decoration-none"
                    data-bs-dismiss="offcanvas" aria-label="Close">Continue Shopping</button>
                <button id="go-to-checkout-btn" class="product-buy-btn goc-sm-w-100 w-180" data-bs-dismiss="offcanvas"
                    aria-label="Close">Go to Checkout</button>
            </div>
        </div>

    </div>
    <!-- cart card start  -->
    <div class="offcanvas-cart" id="cart-offcanvas">
        <div class="row">
            <div class="col-lg-12">

                @forelse ($cart as $item)
                    {{-- <div>{{$item['item_id']}}</div> --}}
                    <!-- card start  -->
                    @if ($item['item_type']=="product")
                        <div class="offcanvas-cart-card d-flex flex-wrap">
                            <div class="off-cart-card-img">
                                <img src="{{ asset('assets/product_image_thumbnails') }}/{{ $item['item_details']->galleries[0]->image_name }}"
                                    alt="cart-off-canvas-product" title="cart-off-canvas-product">
                            </div>
                            <div class="offcanvas-card-content">
                                <span
                                    class="d-block fs-12 font-600 primary-font ">{{ $item['item_details']->prod_name }} &nbsp;&nbsp;&nbsp;&nbsp; <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11"">Product</span></span>

                                <div class="mb-1">
                                    <span class="modal-star bg-green">4.9 ★</span>
                                    <span class="modal-review-name mb-1 d-inline-block ms-2">27,382
                                        Ratings&nbsp; &amp;
                                        &nbsp;3,992 Reviews</span>
                                </div>
                                <div class="mb-2">
                                    <span class="d-inline-block primary-font">₹{{ $item['item_details']->our_price }} <span
                                            class="col-fade fs-13 text-decoration-line-through">₹{{ $item['item_details']->product_mrp }}</span></span>

                                    <span
                                        class="ms-2 fs-13 font-600 color-green">{{ calculate_percentage($item['item_details']->product_mrp, $item['item_details']->our_price) }}%
                                        Off</span>

                                </div>
                                <div>
                                    <a href="{{ route('product_checkout_page') }}"
                                        class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                        to Checkout </a>
                                </div>
                            </div>
                        </div>
                    @elseif($item['item_type']=="event")
                        <div class="offcanvas-cart-card d-flex flex-wrap">
                            <div class="off-cart-card-img">
                                <img src="{{ asset('assets/event_images') }}/{{ $item['item_details']->event_banner_folder }}/{{ $item['item_details']->event_banner }}"
                                    alt="cart-off-canvas-product" title="cart-off-canvas-product">
                            </div>
                            <div class="offcanvas-card-content">
                                <span
                                    class="d-block fs-12 font-600 primary-font ">{{ $item['item_details']->event_title }} &nbsp;&nbsp;&nbsp;&nbsp; <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Event</span></span>

                                <div class="mb-1">
                                    <span class="modal-star bg-green">4.9 ★</span>
                                    <span class="modal-review-name mb-1 d-inline-block ms-2">27,382
                                        Ratings&nbsp; &amp;
                                        &nbsp;3,992 Reviews</span>
                                </div>
                                <div class="mb-2">
                                    <span class="d-inline-block primary-font">₹{{ $item['item_details']->ticket_price-$item['item_details']->discount_amount }} <span
                                            class="col-fade fs-13 text-decoration-line-through">₹{{ $item['item_details']->ticket_price }}</span></span>

                                    <span
                                        class="ms-2 fs-13 font-600 color-green">{{ calculate_percentage($item['item_details']->ticket_price, $item['item_details']->ticket_price-$item['item_details']->discount_amount) }}%
                                        Off</span>

                                </div>
                                <div>
                                    <a href="{{ route('product_checkout_page') }}"
                                        class="fs-14 primary-font text-decoration-none d-flex align-items-center primary-color">Go
                                        to Checkout</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    <!-- card end  -->
                @empty
                @endforelse

            </div>
        </div>
    </div>
    <!-- cart card end  -->
</div>
<!-- first slider end  -->
