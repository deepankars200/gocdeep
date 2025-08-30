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
                <span class="default-btn m-0 w-190" onclick="openLoginDetail()">CHANGE </span>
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
        <div class="col-lg-12 mb-4 p-0">
            <div class="login-change ad-area d-flex justify-content-between align-items-start gap-3">
                <div class="login-id d-flex justify-content-start align-items-start">
                    <div class="id-number me-3">
                        <p class="log-id-count fs-12  ">3</p>
                    </div>
                    <div class="login-id-name">
                        <span class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <p class="login text-muted m-0">ORDER SUMMARY </p><i class="fa fa-check  pb-1"></i>
                        </span>
                        <p class="id-name fs-13">{{ $allProduct->count() }} items </p>
                    </div>
                </div>
                <span class="default-btn m-0 cursor-pointer w-190" onclick="openOrderSummary()">CHANGE </span>
            </div>
        </div>
        <div class="col-lg-12 p-0">
            <div class="d-address-head d-flex justify-content-start align-items-center gap-2">
                <div class="sec-adress-count">
                    <p class="log-id-count bg-white fs-12  ">4</p>
                </div>
                <div class="d-address">
                    <h6 class="m-0">PAYMENT OPTIONS</h6>
                </div>
            </div>
        </div>
        <div class="col-lg-12 p-0">
            <div class="payment-options ">
                <div class="payment-countdown d-flex justify-content-start align-items-center gap-2">
                    <p class="m-0">Pls complete your payment in  </p>
                    <i class="fa fa-clock-o"></i>
                    <input type="hidden" id="set-time" value="15" />
                    <div id="countdown">
                        <div id='tiles' class="color-full fs-13"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 p-0" id="payment_section_wrapper">
            @include('frontend.Partials.razorpay_form', [
                'totalOurprice' => $totalOurprice,
            ])
        </div>


    </div>

    <div class="sdfgh d-none"></div>
