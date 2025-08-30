{{-- @php
    $deliveryAddress = getDeliveryAddress();
@endphp --}}
{{-- resources/views/components/razorpay-form.blade.php --}}
<form action="{{ route('razorpay.payment.store') }}" method="POST">
    @csrf
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <button class="buy-btn-cart product-btn h-up text-center d-block" id="payBtn">Pay {{ $totalOurprice }} INR
    </button>
</form>
<script>
    document.getElementById('payBtn').onclick = function(e) {
        e.preventDefault(); // Prevent default button behavior

        // Get the selected radio button value
        let selectedAddress = document.querySelector('input[name="address"]:checked');
        let addressData = null;
        if (selectedAddress) {
            addressData = JSON.parse(selectedAddress.value); // Log the selected address
        } else {
            console.log("No address selected");
        }
        var totalOurPrice = Number("{{ $totalOurprice }}");
        $.ajax({
            url: "{{ route('get_checkout_products') }}",
            type: 'get',
            success: function(response) {
                if (totalOurPrice === response.totalOurPrice) {
                    var options = {
                        "key": "{{ env('RAZORPAY_API_KEY') }}",
                        "amount": totalOurPrice * 100,
                        "name": addressData && addressData.add_u_name ? addressData.add_u_name :
                        "{{ auth()->user()->name }}",
                        "description": "Razorpay payment",
                        "image": "https://staging.godsownchild.com/assets-frontend/img/uplogobackground.png",
                        "prefill": {
                            "name": addressData && addressData.add_u_name ? addressData.add_u_name :
                                "{{ auth()->user()->name }}",
                            "email": addressData && addressData.email ? addressData.email :
                                "{{ auth()->user()->email }}",
                        },
                        "theme": {
                            "color": "#fff"
                        },
                        "handler": function(res) {
                            if ($('#gstSelectionCheckbox') && $('#gstSelectionCheckbox').is(
                                    ':checked')) {
                                var selectedGst = $('#gstSelectionCheckbox').val();
                            } else {
                                var selectedGst = null;
                            }



                            $.ajax({
                                url: "/payment/create",
                                type: 'POST',
                                dataType: 'json',
                                data: {
                                    _token: "{{ csrf_token() }}", // CSRF token
                                    response: {
                                        razorpay_payment_id: res.razorpay_payment_id
                                    },
                                    delivery_address: addressData,
                                    totalOurPrice: totalOurPrice,
                                    selectedGst: selectedGst,
                                    checkoutProductData: response.productData,
                                    couponData:response.couponData,
                                    couponApplicableProductData:response.couponApplicableProductData,
                                    totalCouponDiscount:response.totalCouponDiscount
                                },
                                success: function(res) {
                                    if (res.success = true) {
                                        window.location.href =
                                            '/order-success'; //payment failure
                                    }
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    console.log(
                                        'Error sending payment failure information:',
                                        textStatus,
                                        errorThrown);
                                }
                            });
                        },
                        "modal": {
                            "ondismiss": function() {
                                // This function is called when the user closes the modal
                                window.location.href = '/'; // Redirect to your failure page
                            }
                        }
                    };
                    var rzp = new Razorpay(options);
                    rzp.open(); // Open Razorpay modal
                } else {
                    new Notify({
                        status: 'error',
                        title: "An error occurred.",
                        text: ' An error occurred. Please try again after page reload.',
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
                    window.location.reload();
                }

            }
        });

        // console.log(addressData.add_u_name)




    };


    rzp.on('payment.failed', function(response) {

        event.preventDefault();
        if (response.reason = "payment_failed") {
            const {
                error,
                reason
            } = response;
            $.ajax({
                url: "/payment/failure",
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}", // CSRF token
                    response: {
                        error,
                        reason
                    }
                },
                success: function(response) {
                    new Notify({
                        status: 'error',
                        title: "Payment Error",
                        text: 'Something went wrong please try again after sometime',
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
                    // console.log('Payment failure data sent to server', response);
                    // if (response.success = true) {
                    //     window.location.href = '/payment-options'; //payment failure
                    // }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log('Error sending payment failure information:', textStatus,
                        errorThrown);
                }
            });
        }
    });
</script>
