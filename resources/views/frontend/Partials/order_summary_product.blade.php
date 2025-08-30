@php
    checkoutDataStore($allProduct);
@endphp
@forelse ($allProduct as $item)
    @if ($item->item_type == 'product')
        <!-- cart-inner-card -->
        <div class="cart-inner-card ">
            <div class="row ">
                <div class="col-lg-9">
                    <div class="cart-inner-container align-items-start justify-content-start">
                        <div class=" d-flex flex-column align-items-center justify-content-center">
                            <div class="cart-inner-img">
                                <a href="#"><img
                                        src="{{ asset('assets/product_image_thumbnails') }}/{{ $item->product->galleries[0]->image_name }}"
                                        alt="img" title="img"></a>
                            </div>
                        </div>
                        <div class="cart-inner-content pt-2 all-cart-products" id="{{$item->item_type}}Item{{$item->item_id}}">
                            <span class="d-block fs-12 font-600 primary-font ">{{ $item->product->prod_name }}
                                &nbsp;&nbsp;&nbsp;&nbsp; <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Product</span></span>
                            <p class="fs-14 mb-2 primary-font  color-paragraph"><span class="color-tomato">Brand:
                                </span>
                                {{ $item->product->brand->brand_name }}</p>
                            {{-- <p class="fs-13 mb-3 primary-font cart-dec color-paragraph">{!! \Illuminate\Support\Str::limit(strip_tags($item->product->prod_description), 50, '...') !!} </p> --}}
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="price">
                                    <span class="mrp d-inline-block me-2">MRP</span>
                                    <span class="old-price strike-text me-1">₹{{ $item->product->product_mrp }}</span>
                                    <span class="new-price" id="{{$item->item_type}}{{$item->item_id}}FinalPrice">₹{{ $item->product->our_price }}</span>
                                    @if ($item->product->product_mrp > $item->product->our_price)                                         
                                        <span class="text-main-color w-600 ms-2"><span id="{{$item->item_type}}{{$item->item_id}}FinalDiscount">{{calculate_percentage($item->product->product_mrp,$item->product->our_price)}}</span>% Off</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-green fs-12">Rs <span id="{{$item->item_type}}{{$item->item_id}}FinalSavings">{{$item->product->product_mrp-$item->product->our_price}}</span> saved on this order</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 pt-2 text-end">
                    <p class="mb-1">Delivery by mon Dec 9
                    </p>
                    {{-- <div class="open-box-delivery d-flex justify-content-end align-items-center gap-2 ms-4">
                    <img src="assets/img/8ed1a6e7-6892-41e9-b208-75f043e1c258.webp" alt="">
                    <p class="fs-20">Open Box Delivery is eligible for this item. You will receive
                        a conformation post payment.</p>
                </div> --}}
                    <p class="text-main-color w-600   mb-1 fs-13">Free Delivery Applicable</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 ">
                    <div class="bottom-row-cart ms-3 d-flex justify-content-start align-items-center ">
                        <div class="quantity cart-small-quan">
                            <button type="button" class="minus"
                                onclick="updateQuantity({{ $item->cart_id }}, 'decrement')">
                                <i class="fa fa-minus"></i>
                            </button>
                            <input type="number" id="quantityInput-{{ $item->cart_id }}"
                                onchange="updateQuantity({{ $item->cart_id }}, 'input')" class="input-text qty text"
                                step="1" min="1" value="{{ $item->quantity }}" title="Qty"
                                inputmode="numeric" autocomplete="off">
                            <button type="button" class="plus"
                                onclick="updateQuantity({{ $item->cart_id }}, 'increment')">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div class="remove-item text-end ms-4">
                            <h6 onclick="deleteProduct({{ $item->cart_id }})">remove</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- cart-inner-end -->
    @elseif($item->item_type == 'event')
        <div class="cart-inner-card ">
            <div class="row ">
                <div class="col-lg-9">
                    <div class="cart-inner-container align-items-start justify-content-start">
                        <div class=" d-flex flex-column align-items-center justify-content-center">
                            <div class="cart-inner-img mb-3">
                                <a href="#"><img
                                        src="{{ asset('assets/event_images') }}/{{ $item->event->event_banner_folder }}/{{ $item->event->event_banner }}"
                                        alt="img" title="img"></a>
                            </div>
                        </div>
                        <div class="cart-inner-content pt-2 all-cart-products" id="{{$item->item_type}}Item{{$item->item_id}}">
                            <span class="d-block fs-12 font-600 primary-font ">{{ $item->event->event_title }}
                                &nbsp;&nbsp;&nbsp;&nbsp; <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Event</span></span>
                            <p class="fs-14 mb-2 primary-font  color-paragraph"><span class="color-tomato">Location
                                    Type:
                                </span>
                                {{ $item->event->event_location_type }}</p>
                            <p class="fs-13 mb-3 primary-font cart-dec color-paragraph">{!! \Illuminate\Support\Str::limit(strip_tags($item->event->event_description), 50, '...') !!} </p>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="price">
                                    <span class="mrp d-inline-block me-2">MRP</span>
                                    <span class="old-price strike-text me-1">₹{{ $item->event->ticket_price }}</span>
                                    <span class="new-price" id="{{$item->item_type}}{{$item->item_id}}FinalPrice">₹{{ $item->event->ticket_price - $item->event->discount_amount }}</span>
                                    @if ($item->event->discount_amount && $item->event->discount_amount > 0)
                                        <span class="text-main-color w-600 ms-2"><span id="{{$item->item_type}}{{$item->item_id}}FinalDiscount">{{calculate_percentage($item->event->ticket_price,$item->event->ticket_price- $item->event->discount_amount)}}</span>% Off</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-green fs-12">Rs <span id="{{$item->item_type}}{{$item->item_id}}FinalSavings">{{$item->event->ticket_price-$item->event->discount_amount}}</span> saved on this order</p>
                        </div>      
                    </div>
                </div>

                <div class="col-lg-3 pt-2 text-end">
                    
                        <p class="mb-1">Delivery by mon Dec 9
                        </p>
                        {{-- <div class="open-box-delivery d-flex justify-content-end align-items-center gap-2 ms-4">
                    <img src="assets/img/8ed1a6e7-6892-41e9-b208-75f043e1c258.webp" alt="">
                    <p class="fs-20">Open Box Delivery is eligible for this item. You will receive
                        a conformation post payment.</p>
                </div> --}}
                        <p class="text-main-color w-600   mb-1 fs-13">Free Delivery Applicable</p>
                    
                </div>
                <div class="row">
                    <div class="col-lg-8 ">
                        <div class="bottom-row-cart ms-3 d-flex justify-content-start align-items-center ">
                            <div class="quantity cart-small-quan">
                                <button type="button" class="minus"
                                    onclick="updateQuantity({{ $item->cart_id }}, 'decrement')">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <input type="number" id="quantityInput-{{ $item->cart_id }}"
                                    onchange="updateQuantity({{ $item->cart_id }}, 'input')"
                                    class="input-text qty text" step="1" min="1"
                                    value="{{ $item->quantity }}" title="Qty" inputmode="numeric"
                                    autocomplete="off">
                                <button type="button" class="plus"
                                    onclick="updateQuantity({{ $item->cart_id }}, 'increment')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <div class="remove-item text-end ms-4">
                                <h6 onclick="deleteProduct({{ $item->cart_id }})">remove</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- cart-inner-end -->
        </div>
    @endif
@empty
@endforelse
