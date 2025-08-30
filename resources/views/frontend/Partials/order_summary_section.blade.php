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
                <a class="default-btn m-0 w-190" onclick="openLoginDetail()">CHANGE</a>
            </div>
        </div>

        @if (isset($deliveryType))
            @if ($deliveryType == 'both')
                <div class="col-lg-12 p-0 mb-4">
                    <div class="col-lg-12 px-0 ">
                        <div class=" py-2 px-3 bg-light-pink  rounded">
                            <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Delivery address only applicable on phycal products.</p>
                        </div>
                    </div>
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
                                @php
                                    // dd($deliveryAddress);
                                @endphp
                                @isset($deliveryAddress)
                                    <p class="id-name fs-13">{{ $deliveryAddress->add_u_name }} &nbsp; <span class="fs-13">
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
                        <span onclick="addressModify()" class="default-btn m-0 w-190">CHANGE</span>
                    </div>
                </div>
            @elseif ($deliveryType == 'only-physical')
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
                                @php
                                    // dd($deliveryAddress);
                                @endphp
                                @isset($deliveryAddress)
                                    <p class="id-name fs-13">{{ $deliveryAddress->add_u_name }} &nbsp; <span class="fs-13">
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
                        <span onclick="addressModify()" class="default-btn m-0 w-190">CHANGE</span>
                    </div>
                </div>
            @else
            <div class="col-lg-12 p-0 mb-4">
                <div class="col-lg-12 px-0 mb-4 ">
                    <div class="login-change ad-area d-flex justify-content-between align-items-start">
                        <p>Purchase details will be sent through email</p>
                    </div>
                </div>
            </div>
            @endif
        @endif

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
        <div class="col-lg-12 p-0 order-summary-products-display" id="order_summary_product">
            @include('frontend.Partials.order_summary_product', [
                'allProduct' => $allProduct,
            ])
        </div>
        {{-- <div class="col-lg-12 p-0">
            <div class="order-summary box-shadow mt-3 d-flex justify-content-start align-items-center gap-2">
                <p class="gst-invoice">GST Invoice not available <span>details</span></p>
            </div>
        </div> --}}

        @php
            $GSTDetails = get_customers_gst_details(Auth::user()->u_id);
        @endphp

        <div class="col-lg-12 p-0" id="gstDisplay">

            @include('frontend.Partials.gst_listing', [
                'GSTDetails' => $GSTDetails,
            ])
        </div>





        <div class="col-lg-12 p-0">
            <div class="order-summary box-shadow mt-3 d-flex justify-content-between align-items-center gap-2">
                <p class="fs-13 confirmation-mail m-0">Order confirmation email will be sent to
                    <span>{{ $deliveryAddress->email ?? auth()->user()->email }}</span>
                </p>
                <span class="buy-btn-cart product-btn h-up text-center cursor-pointer d-block "
                    onclick="openPaymentOptions()">CONTINUE</span>
            </div>
        </div>
        <div class="col-lg-12 p-0">
            <div class="order-summary box-shadow mt-3 d-flex justify-content-start align-items-center gap-2">
                <div class="sec-adress-count">
                    <p class="order-count  fs-12  ">4</p>
                </div>
                <div class="">
                    <h6 class="m-0">PAYMENT OPTIONS</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="gst-change-modal" tabindex="-1" aria-modal="true" role="dialog">
        @include('frontend.Partials.selectgst_modal_partial', [
            'GSTDetails' => $GSTDetails,
        ])
    </div>
    <div class="modal fade " id="gst-create-modal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="addHostModalContent">

                <div class="modal-body">
                    <div class="">
                        <h3>Your GST Information</h3>
                        <form action="" id="addNewGSTDetailsForm">
                            @csrf
                            <div class=" form-group-edited mb-4 mt-3">
                                <label class="required ">Enter GSTIN</label>
                                <input type="text" name="gstin_number" id="gstin_number" class="form-control"
                                    data-error="Please enter your GST Number" maxlength="15">
                                <div class="invalid-feedback text-start">Enter GSTIN</div>
                            </div>
                            <div class=" form-group-edited mb-2">
                                <label class="required ">Enter Business Name</label>
                                <input type="text" name="company_name" id="company_name" class="form-control"
                                    value="" data-error="Please enter your Company Name">
                                <div class="invalid-feedback text-start">Enter Business Name</div>
                            </div>
                            <div
                                class="add-new-gst d-flex justify-content-start align-items-center cursor-pointer gap-3 p-4">
                                <i class="fa fa-exclamation-circle"></i>
                                <p>Pls ensure correct Business GST details. 
                            </p>
                            </div>
                            <button type="submit" id="addGSTDetails"
                                class="checkin-btn fs-6 rounded py-3 cancel-nlnfe w-100"
                                data-bs-dismiss="modal">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade " id="gst-edit-modal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="editGSTModalContent">

                <div class="modal-body">
                    <div class="">
                        <h3>Your GST Information</h3>
                        <form action="" id="editGSTDetailsForm">
                            @csrf
                            <div class=" form-group-edited mb-4 mt-3">
                                <label class="required ">Enter GSTIN</label>
                                <input type="text" name="gstin_number" id="edit_gstin_number"
                                    class="form-control" data-error="Please enter your GST Number" maxlength="15">
                                <div class="invalid-feedback text-start">Enter GSTIN</div>
                            </div>
                            <div class=" form-group-edited mb-2">
                                <label class="required ">Enter Business Name</label>
                                <input type="text" name="company_name" id="edit_company_name"
                                    class="form-control" value="" data-error="Please enter your Company Name">
                                <div class="invalid-feedback text-start">Enter Business Name</div>
                            </div>
                            <div
                                class="add-new-gst d-flex justify-content-start align-items-center cursor-pointer gap-3 p-4">
                                <i class="fa fa-exclamation-circle"></i>
                                <p>Incorrect GST details will leads to order cancellation</p>
                            </div>
                            <button type="button" id="editGSTDetails"
                                class="checkin-btn fs-6 rounded py-3 cancel-nlnfe w-100" data-bs-dismiss="modal"
                                onclick="updateGst()">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
