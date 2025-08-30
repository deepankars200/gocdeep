@extends('frontend.layout.master_layout2')
@section('main-content')
    @php
        // dd($allProduct);
    @endphp
    <section class="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 ps-0">
                    <div class="page-info-rank mb-3 mt-4 ">
                        <a href="index.php" class=" text-decoration-none">Home</a>
                        <a class=" text-decoration-none" href="#">You Search For a Book</a>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="cart-section">
        <div class="container-fluid">
            <div class="row">

                <div class="col-lg-8 order-lg-0 order-1 ps-0">
                    <div class="row">
                        <div class="col-lg-12 p-0 cart-products-display">
                            @if (count($allProduct) == 0)
                                <div class="col-lg-12 order-lg-0 order-1 pe-0">
                                    <div
                                        class="cart-inner-card d-flex flex-column justify-content-center align-items-center ">
                                        <img class=" mb-1" style="width: 120px"
                                            src="{{ asset('assets-frontend/img/pngtree-cart-empty-vector-png-image_15213170.png') }}"
                                            alt="">
                                        <p class="fonts-30 text-main-color w-600 mb-1">Your cart is empty!</p>
                                        <p>Explore our wide range of special need offerings.

                                        </p>


                                    </div>

                                </div>
                            @endif
                            @isset($allProduct)
                                @include('frontend.Partials.cart_product', [
                                    'allProduct' => $allProduct,
                                    // 'currentPage' => $currentPage,
                                ])
                                {{-- @include('frontend.Partials.shorts_pagination', [
                                    'shots' => $shots,
                                    'currentPage' => $currentPage,
                                ]) --}}
                            @endisset
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 p-0 cart-save-for-later-products-display">
                            @isset($cartSaveForLaterProduct)
                                @include('frontend.Partials.cart_save_for_later_partial', [
                                    'cartSaveForLaterProduct' => $cartSaveForLaterProduct,
                                    // 'currentPage' => $currentPage,
                                ])
                            @endisset
                        </div>
                    </div>
                    <!-- <div class="sticky-button sticky-bottom">
                                    <div class="login-change border-0  row justify-content-between align-items-start p-30">
                                        <div class="col-lg-7"></div>
                                        <div class="col-lg-5 p-0">
                                            <a href="#" class="buy-btn-cart product-btn h-up text-center d-block w-100">Place order</a>

                                        </div>

                                    </div>
                                </div> -->
                </div>

                @php
                    $totalMrp = 0;
                    $totalOurprice = 0;
                    foreach ($allProduct as $item) {
                        if ($item->item_type == 'event') {
                            $totalMrp = $totalMrp + $item->event->ticket_price * $item->quantity;
                            $totalOurprice =
                                $totalOurprice +
                                ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity;
                        } elseif ($item->item_type == 'product') {
                            $totalMrp = $totalMrp + $item->product->product_mrp * $item->quantity;
                            $totalOurprice = $totalOurprice + $item->product->our_price * $item->quantity;
                        }
                    }
                @endphp
                <div class="col-lg-4 pe-0 cart-price-section">
                    @if (count($allProduct) == 0)
                        <div class="sticky mb-3">
                            <div class="cart-inner-card ">
                                <div class="cart-right">
                                    <p class="mb-3 primary-font font-600">Price details</p>
                                </div>
                                <div class="mt-4 card-price-details-div" id="cartPriceBreakupWrapper">
                                    <div class="cart-right-price d-flex justify-content-between">
                                        <div class="">
                                            <p class="mb-0 primary-font font-15">Price (0 items)</p>
                                        </div>
                                        <div class="mb-0 font-15">
                                            <p>₹----</p>
                                        </div>
                                    </div>
                                    <div class="cart-right-price d-flex justify-content-between mt-2">
                                        <div class="">
                                            <p class="mb-0 primary-font font-15">Discount <span
                                                    class="text-main-color">(--%)</span></p>
                                        </div>
                                        <div class="mb-0 font-15">
                                            <p class="color-green primary-font">− ₹----</p>
                                        </div>
                                    </div>
                                    <div class="cart-right-price d-flex justify-content-between mt-2">
                                        <div class="">
                                            <p class="mb-0 primary-font font-15">Delivery Charges</p>
                                        </div>
                                        <div class="mb-0 font-15">
                                            <p class="color-green primary-font">----</p>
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
                                            <p class="mb-0 fs-18 primary-font font-700"> ₹----</p>
                                        </div>
                                    </div>
                                </div>
                                {{-- <p class="text-green mt-2 mb-0 w-500 fs-11">You will save <span class="w-600">₹----</span>
                                    on this order!</p> --}}

                                <div class="my-2">
                                    <a href="http://127.0.0.1:8000/product-checkout"
                                        class="buy-btn-cart product-btn h-up text-center d-block w-100"><span
                                            class="me-2 align-middle"><i class="fa fa-truck"></i></span>No products for checkout</a>
                                </div>

                            </div>
                            <div class="payment-assurance d-flex justify-content-start align-items-center gap-2 mx-4 ">
                                <img src="http://127.0.0.1:8000/assets-frontend/img/shield_5f9216.png" alt="">
                                <p class="text-muted fs-13">Safe and Secure Payments. Easy returns. 100% Authentic products
                                </p>
                            </div>
                        </div>
                    @endif
                    @include('frontend.Partials.cart_price', [
                        'totalMrp' => $totalMrp,
                        'totalOurprice' => $totalOurprice,
                        'parentPage' => 'cart',
                        'itemCount' => $itemCount,
                    ])

                </div>
            </div>
        </div>
        <!-- Confirmation Remove Modal -->
        <div class="modal fade" id="confirmRemoveModal" tabindex="-1" aria-labelledby="confirmRemoveModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-3">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmRemoveModalLabel">Confirm Removal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to remove this item from the cart?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn gst-change-btn br-main" data-bs-dismiss="modal"
                            aria-label="Close">Cancel</button>
                        <button type="button" onclick="deleteProduct()" data-dismiss="modal"
                            class=" buy-btn-cart px-3 py-2 fs-13" id="confirmRemoveBtn">Remove</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        function removeProductModal(cartId, itemType = null) {
            $('#confirmRemoveBtn').attr('data-cart-id', cartId);
            $('#confirmRemoveBtn').attr('data-item-type', itemType);

        }

        function deleteProduct() {
            $('#confirmRemoveBtn').attr('disabled', true);
            let cartId = $('#confirmRemoveBtn').attr('data-cart-id');
            let itemType = $('#confirmRemoveBtn').attr('data-item-type') || null;
            $.ajax({
                url: `/delete-from-cart/${cartId}/${itemType}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        if (response.cartCount) {
                            $(`#cartCounterText`).text(response.cartCount);
                        }
                        $('#confirmRemoveBtn').attr('disabled', false);
                        // Update the product list
                        $('.cart-products-display').html(response.productHtml);

                        // Update the price details
                        $('.cart-price-section').html(response.priceHtml);
                        $(`#cartCounterText`).text(response.cartCount);
                        // modal close does not work
                        $('#confirmRemoveModal').modal('hide');
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });

        }


        function updateQuantity(cartId, changeType, itemType = null) {
            let inputField = $(`#quantityInput-${cartId}`);
            let quantityValue = parseInt(inputField.val());

            if (changeType === 'decrement' && quantityValue > 1) {
                quantityValue -= 1;
            } else if (changeType === 'increment') {
                quantityValue += 1;
            } else if (changeType === 'input') {
                quantityValue = quantityValue >= 1 ? quantityValue : 1; // Reset to 1 if invalid
            }

            inputField.val(quantityValue); // Update the input field value locally

            $.ajax({
                url: `/update-product-quantity`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    cart_id: cartId,
                    quantity: quantityValue,
                    page_name: 'cart',
                    item_type: itemType
                },
                success: function(response) {
                    if (response.status === 200) {
                        // Update the product list
                        $('.cart-products-display').html(response.productHtml);

                        // Update the price details
                        $('.cart-price-section').html(response.priceHtml);
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
    <script>
        function addToSaveForLater(cartId) {
            $.ajax({
                url: `/add-to-cartsaveforlater/` + cartId,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        if (response.cartCount) {
                            $(`#cartCounterText`).text(response.cartCount);
                        }
                        // Update the product list
                        $('.cart-products-display').html(response.productHtml);

                        // Update the price details
                        $('.cart-price-section').html(response.priceHtml);
                        $('.cart-save-for-later-products-display').html(response.saveForLaterHtml)

                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function moveBackToCart(csflId) {
            $.ajax({
                url: `/move-back-to-cart/` + csflId,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        if (response.cartCount) {
                            $(`#cartCounterText`).text(response.cartCount);
                        }
                        // Update the product list
                        $('.cart-products-display').html(response.productHtml);

                        // Update the price details
                        $('.cart-price-section').html(response.priceHtml);
                        $('.cart-save-for-later-products-display').html(response.saveForLaterHtml)

                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function deleteCartSaveForLaterItem(csflId) {
            $.ajax({
                url: `/delete-cart-save-for-later/` + csflId,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {

                        $('.cart-save-for-later-products-display').html(response.saveForLaterHtml)

                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
