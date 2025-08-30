@forelse ($allProduct as $item)
    <!-- cart-inner-card -->
    @if ($item->item_type == 'product')
        <div class="cart-inner-card">
            <div class="cart-inner-container ">
                <div class="cart-inner-img">
                    <a href="#"><img
                            src="{{ asset('assets/product_image_thumbnails') }}/{{ $item->product->galleries[0]->image_name }}"
                            alt="img" title="img"></a>
                </div>
                <div class="cart-inner-content w-100 all-cart-products" id="{{$item->item_type}}Item{{$item->item_id}}">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="d-block fs-12 font-600 primary-font ">{{ $item->product->prod_name }}</span>
                        <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Product</span>
                    </div>
                    <p class="fs-14 mb-3 primary-font color-paragraph"><span class="color-tomato">Brand: </span>
                        {{ $item->product->brand->brand_name }}</p>
                    {{-- <p class="fs-13 mb-3 primary-font cart-dec color-paragraph">{!! \Illuminate\Support\Str::limit(strip_tags($item->product->prod_description), 50, '...') !!} </p> --}}
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="price">
                            <span class="mrp d-inline-block me-2">MRP</span>
                            <span class="old-price strike-text me-1">₹{{ $item->product->product_mrp }}</span>
                            <span class="new-price">₹{{ $item->product->our_price }}</span>
                            <span
                                class="color-green ms-2 fs-6">{{ calculate_percentage($item->product->product_mrp, $item->product->our_price) }}%
                                off</span>
                            @if (auth()->check())
                                <span
                                    onclick="addToSaveForLater('{{ Crypt::encryptString(auth()->check() ? $item->cart_id : $item->item_id) }}')"
                                    class="text-primary ms-2 fs-6 cursor-pointer">Save For Later
                                </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="quantity cart-small-quan">
                                <button type="button" class="minus"
                                    onclick="updateQuantity('{{ auth()->check() ? $item->cart_id : $item->item_id }}', 'decrement','{{ $item->item_type }}')">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <input type="number"
                                    id="quantityInput-{{ auth()->check() ? $item->cart_id : $item->item_id }}"
                                    onchange="updateQuantity('{{ auth()->check() ? $item->cart_id : $item->item_id }}', 'input','{{ $item->item_type }}')"
                                    class="input-text qty text" step="1" min="1" value="{{ $item->quantity }}"
                                    title="Qty" inputmode="numeric" autocomplete="off">
                                <button type="button" class="plus"
                                    onclick="updateQuantity('{{ auth()->check() ? $item->cart_id : $item->item_id }}', 'increment','{{ $item->item_type }}')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <button 
                                title="Remove" 
                                data-bs-toggle="modal" 
                                data-bs-target="#confirmRemoveModal" 
                                onclick="removeProductModal('{{ auth()->check() ? $item->cart_id : $item->item_id }}', '{{ auth()->check() ? null : $item->item_type }}')" 
                                class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                <i class="fa fa-trash fs-12"></i>
                                <span class="fs-12">Remove</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($item->item_type == 'event')
        <div class="cart-inner-card">
            <div class="cart-inner-container ">
                <div class="cart-inner-img">
                    <a href="#"><img
                            src="{{ asset('assets/event_images') }}/{{ $item->event->event_banner_folder }}/{{ $item->event->event_banner }}"
                            alt="img" title="img"></a>
                </div>
                <div class="cart-inner-content w-100 all-cart-products" id="{{$item->item_type}}Item{{$item->item_id}}">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="d-block fs-12 font-600 primary-font ">{{ $item->event->event_title }}</span>
                        <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Event</span>
                    </div>
                    <p class="fs-14 mb-3 primary-font color-paragraph"><span class="color-tomato">LocationType: </span>
                        {{ $item->event->event_location_type }}</p>
                    <p class="fs-13 mb-3 primary-font cart-dec color-paragraph">{!! \Illuminate\Support\Str::limit(strip_tags($item->event->event_description), 50, '...') !!} </p>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="price">
                            <span class="mrp d-inline-block me-2">MRP</span>
                            <span class="old-price strike-text me-1">₹{{ $item->event->ticket_price }}</span>
                            <span class="new-price">₹{{ $item->event->ticket_price-$item->event->discount_amount }}</span>
                            <span
                                class="color-green ms-2 fs-6">{{ calculate_percentage($item->event->ticket_price, $item->event->ticket_price-$item->event->discount_amount) }}%
                                off</span>
                            @if (auth()->check())
                                <span
                                    onclick="addToSaveForLater('{{ Crypt::encryptString(auth()->check() ? $item->cart_id : $item->item_id) }}')"
                                    class="text-primary ms-2 fs-6 cursor-pointer">Save For Later
                                </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="quantity cart-small-quan">
                                <button type="button" class="minus"
                                    onclick="updateQuantity('{{ auth()->check() ? $item->cart_id : $item->item_id }}', 'decrement','{{ $item->item_type }}')">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <input type="number"
                                    id="quantityInput-{{ auth()->check() ? $item->cart_id : $item->item_id }}"
                                    onchange="updateQuantity('{{ auth()->check() ? $item->cart_id : $item->item_id }}', 'input','{{ $item->item_type }}')"
                                    class="input-text qty text" step="1" min="1" value="{{ $item->quantity }}"
                                    title="Qty" inputmode="numeric" autocomplete="off">
                                <button type="button" class="plus"
                                    onclick="updateQuantity('{{ auth()->check() ? $item->cart_id : $item->item_id }}', 'increment','{{ $item->item_type }}')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <button 
                                title="Remove" 
                                data-bs-toggle="modal" 
                                data-bs-target="#confirmRemoveModal" 
                                onclick="removeProductModal('{{ auth()->check() ? $item->cart_id : $item->item_id }}', '{{ auth()->check() ? null : $item->item_type }}')" 
                                class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                <i class="fa fa-trash fs-12"></i>
                                <span class="fs-12">Remove</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- cart-inner-end -->
@empty
@endforelse
