@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="cart-section bg-color mb-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 order-lg-0 order-1">
                    <div class="row">
                        <div class="col-lg-12 p-0 mb-4">
                            <div class="login-change ad-area d-flex justify-content-between align-items-start">
                                <div class="login-id d-flex justify-content-start align-items-start">
                                    <div class="id-number me-3">
                                        <p class="log-id-count fs-12  ">1</p>
                                    </div>
                                    <div class="login-id-name">
                                        <span class="d-flex justify-content-start align-items-center gap-2 mb-2">
                                            <p class="login text-muted m-0">LOGIN </p><i class="fa fa-check  pb-1"></i>
                                        </span>
                                        <p class="id-name fs-13">{{ auth()->user()->name }} <span
                                                class="fs-13">+91{{ auth()->user()->phone }}</span></p>
                                    </div>
                                </div>
                                <a class="default-btn m-0">CHANGE</a>
                            </div>
                        </div>
                        <div class="col-lg-12 p-0 mb-4">
                            <div class="login-change ad-area d-flex justify-content-between align-items-start gap-3">
                                <div class="login-id d-flex justify-content-start align-items-start">
                                    <div class="id-number me-3">
                                        <p class="log-id-count fs-12  ">2</p>
                                    </div>
                                    <div class="login-id-name">
                                        <span class="d-flex justify-content-start align-items-center gap-2 mb-2">
                                            <p class="login text-muted m-0">DELIVERY ADDRESS </p><i
                                                class="fa fa-check  pb-1"></i>
                                        </span>
                                        @isset($deliveryAddress)
                                            <p class="id-name fs-13">{{ $deliveryAddress->add_u_name }} &nbsp; <span
                                                    class="fs-13">
                                                    @if ($deliveryAddress->add_locality)
                                                        {{ $deliveryAddress->add_locality }},
                                                    @endif
                                                    @if ($deliveryAddress->add_area_street)
                                                        {{ $deliveryAddress->add_area_street }},
                                                    @endif
                                                    @if ($deliveryAddress->add_landmark)
                                                        {{ $deliveryAddress->add_landmark }},
                                                    @endif
                                                    @if ($deliveryAddress->add_dtcity)
                                                        {{ $deliveryAddress->add_dtcity }},
                                                    @endif
                                                    @if ($deliveryAddress->add_state)
                                                        {{ $deliveryAddress->add_state }} -
                                                    @endif
                                                    @if ($deliveryAddress->add_pincode)
                                                        <span class="_7Csqyg fs-12">{{ $deliveryAddress->add_pincode }}</span>
                                                    @endif
                                                </span>
                                            </p>
                                        @endisset
                                    </div>
                                </div>
                                <a class="default-btn m-0" href="{{ route('product_checkout_page') }}">CHANGE</a>
                            </div>
                        </div>
                        <div class="col-lg-12 p-0">
                            <div class="d-address-head d-flex justify-content-start align-items-center gap-2">
                                <div class="sec-adress-count">
                                    <p class="log-id-count bg-white fs-12  ">3</p>
                                </div>
                                <div class="d-address">
                                    <h6 class="m-0">ORDER SUMMARY</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 p-0 order-summary-products-display">
                            @include('frontend.Partials.order_summary_product', [
                                'allProduct' => $allProduct,
                            ])
                        </div>
                        <div class="col-lg-12 p-0">
                            @php
                                $GSTDetails = get_customers_gst_details(Auth::user()->u_id);
                                // dd($GSTDetails);
                            @endphp
                            @if ($GSTDetails)
                                <div id="GSTDetailsDIv">
                                    <div class="col-lg-12 mb-4">
                                        <div class="login-change ad-area d-flex justify-content-between align-items-start">
                                            <div class="login-id d-flex justify-content-start align-items-start">
                                                <div class="id-number me-3">
                                                    <p class="log-id-count fs-12  ">1</p>
                                                </div>
                                                <div class="login-id-name">
                                                    <span
                                                        class="d-flex justify-content-start align-items-center gap-2 mb-2">
                                                        <p class="login text-muted m-0">LOGIN </p><i
                                                            class="fa fa-check  pb-1"></i>
                                                    </span>
                                                    <p class="id-name fs-13">GST Number: {{ $GSTDetails->gst_number }}
                                                        <br><span class="fs-13">Company
                                                            Name: {{ $GSTDetails->company_name }}
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                            <a class="default-btn m-0">Edit</a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div
                                    class="order-summary box-shadow mt-3 d-flex justify-content-start align-items-center gap-2">
                                    <p class="gst-invoice">GST Invoice not available <span>details</span></p>
                                    <button type="button" class="btn btn-lg btn-toggle" data-toggle="button"
                                        aria-pressed="false" autocomplete="off">
                                        <div class="switch"></div>
                                </div>
                                <div id="gstin_Form" class="d-none">
                                    <form class="contact__form aos-init aos-animate" id="addNewGSTDetailsForm"
                                        method="post" data-aos="fade-up" data-aos-duration="1600" action="">
                                        @csrf
                                        <div class="row">
                                            <div class="contact-form-col mt-4 ">
                                                <div class="form-group">
                                                    <input type="text" name="gstin_number" id="gstin_number"
                                                        class="form-control" data-error="Please enter your GST Number"
                                                        placeholder="Your GST Number" maxlength="15">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="contact-form-col mt-4 ">
                                                <div class="form-group">
                                                    <input type="text" name="company_name" id="company_name"
                                                        class="form-control" data-error="Please enter your Company Name"
                                                        placeholder="Your Company Name">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="contact-form-col mt-4 col-lg-12 col-md-12">
                                                <button type="button" id="addGSTDetails"
                                                    class="default-btn submit-d-adrress icon four">
                                                    Save And Submit
                                                </button>
                                                <button type="button" id="cancleGSTDetails"
                                                    class="cancle-address-form fs-6 ms-3">
                                                    Cancel
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-12 p-0">
                            <div
                                class="order-summary box-shadow mt-3 d-flex justify-content-between align-items-center gap-2">
                                <p class="fs-13 confirmation-mail m-0">Order confirmation email will be sent to
                                    <span>{{ $deliveryAddress->email ?? auth()->user()->email }}</span>
                                </p>
                                <div class="">

                                <a href="{{ route('payment_options') }}"
                                    class="buy-btn-cart product-btn h-up text-center d-block ">CONTINUE</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 p-0">
                            <div
                                class="order-summary box-shadow mt-3 d-flex justify-content-start align-items-center gap-2">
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
                <div class="col-lg-4 p-0 cart-price-section sticky">
                    @include('frontend.Partials.cart_price', [
                        'totalMrp' => $totalMrp,
                        'totalOurprice' => $totalOurprice,
                    ])
                </div>


            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.btn-toggle').on('click', function(e) {
                const isPressed = $(this).attr('aria-pressed') === 'true';
                console.log(isPressed);
                if (isPressed) {
                    $('#gstin_number').val('');
                    $('#company_name').val('');
                    $('#gstin_Form').addClass('d-none');
                } else {
                    $('#gstin_Form').removeClass('d-none');
                }
            });
            $('#cancleGSTDetails').on('click', function() {
                // console.log("cancel btn clicked");
                $('#gstin_number').val('');
                $('#company_name').val('');
            })
        });
        $(document).ready(function() {
            $('#addGSTDetails').on('click', function(e) {
                e.preventDefault();
                // console.log("submit btn clicked");
                if ($('#gstin_number').val().trim() == '') {
                    SnackBar.show({
                        text: 'Please enter your GST Number',
                        pos: 'bottom-center'
                    });
                    $('#addGSTDetails').addClass('is-invalid');
                } else if ($('#gstin_number').val().trim().length !== 15) {
                    SnackBar.show({
                        text: 'GST Number must be exactly 15 characters long',
                        pos: 'bottom-center'
                    });
                    $('#gstin_number').addClass('is-invalid');
                } else if ($('#company_name').val().trim() == '') {
                    SnackBar.show({
                        text: 'Please enter your Company Name',
                        pos: 'bottom-center'
                    });
                    $('#company_name').addClass('is-invalid');
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formdata = new FormData($('#addNewGSTDetailsForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('gst_details_submit_post') }}",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                new Notify({
                                    status: 'success',
                                    title: 'GST Details Successfully Added',
                                    text: 'you have successfully added GST Details',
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
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text("Save And Submit");
                            } else if (response.status == 400) {
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text("Save And Submit");
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            $(e.target).text('Save And Submit');
                            $(e.target).attr('disabled', false);
                        }
                    });
                }
            })
        });
    </script>
    <script>
        function deleteProduct(cartId) {
            if (confirm('Are you sure you want to remove this item from the cart?')) {
                $.ajax({
                    url: `/delete-from-cart/${cartId}`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            // Update the product list
                            $('.order-summary-products-display').html(response.orderSummaryProduct);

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
        }

        function updateQuantity(cartId, changeType) {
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
                url: `update-product-quantity`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    cart_id: cartId,
                    quantity: quantityValue
                },
                success: function(response) {
                    if (response.status === 200) {
                        // Update the product list
                        $('.order-summary-products-display').html(response.productHtml);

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
  
@endsection
