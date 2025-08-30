@extends('frontend.layout.master_layout2')
@section('main-content')
    @if (auth()->check())
        <section class="bg-color mb-5">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 order-lg-0 order-1 ps-0" id="checkout-section">
                        <div class="row mt-2">
                            <div class="col-lg-12 px-0 mb-4 ">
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
                                    <div class="col-lg-12 px-0">

                                        <div class="d-address-head d-flex justify-content-start align-items-center gap-2">
                                            <div class="sec-adress-count">
                                                <p class="log-id-count bg-white fs-12  ">2</p>
                                            </div>
                                            <div class="d-address">
                                                <h6 class="m-0">DELIVERY ADDRESS</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 px-0 mb-4">
                                        <div class=" py-2 px-3 bg-light-pink  rounded">
                                            <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Only applicable for orders with physical product delivery.
</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 px-0 mb-4">
                                        <div class="main-address">
                                            <div class="all-address" id="all-addresses">
                                                @include('frontend.Partials.display_address', [
                                                    'allAddress' => $allAddress,
                                                ])
                                            </div>


                                            <div class="view-more-address  d-flex-justify-content-start align-items-center gap-2 "
                                                onclick="ViewMoreAddress()">
                                                <h6 id="viewMoreAddressHeading"><i class="fa fa-angle-down  fs-5"></i>View
                                                    all

                                                    addresses({{ $allAddress->count() }})
                                                </h6>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-new-address-form d-none main-address pt-3
                                         mb-3">
                                        <form class="contact__form aos-init aos-animate" id="addNewAddressForm"
                                            method="post" data-aos="fade-up" data-aos-duration="1600" action="">
                                            @csrf
                                            <div class="d-flex justify-content-between align-items-center px-4">
                                                <div class="">
                                                    <h3 class="mb-0">Add New Address</h3>
                                                </div>
                                                <div class="">
                                                    <span onclick="cancelAddress()"
                                                        class="cursor-pointer _0eTOkm lwfnwfopwd fs-5">close</span>
                                                </div>
                                            </div>
                                            <div class="row  ">

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="u_name" id="name"
                                                            class="form-control" required=""
                                                            data-error="Please enter your name" placeholder=" Name">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="number" name="ph_number" id="pnumber"
                                                            class="form-control" required=""
                                                            data-error="Please enter your mobile number"
                                                            placeholder="10-digit mobile number">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="number" name="pincode" id="pincode" required=""
                                                            data-error="Please enter your pincode" class="form-control"
                                                            placeholder="Pincode">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="locality" id="msg_subject"
                                                            class="form-control" required=""
                                                            data-error="Please enter your Locality" placeholder="Locality">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-12  col-md-12">
                                                    <div class="form-group">
                                                        <textarea name="areaStreet" class="form-control" id="message" cols="30" rows="4" required=""
                                                            data-error="Write Address " placeholder="Address (area and street)"></textarea>
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>
                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="districtCT" id="district"
                                                            class="form-control" required=""
                                                            data-error="Please enter City/District/Town"
                                                            placeholder="City/District/Town">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <select class="form-select d-block height-50p" id="state"
                                                            aria-label="Default select example" name="state">
                                                            <option selected value="">Select your state </option>
                                                            <option value="Andra Pradesh">Andra Pradesh</option>
                                                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                                            <option value="Assam">Assam</option>
                                                            <option value="Bihar">Bihar</option>
                                                            <option value="Chhattisgarh">Chhattisgarh</option>
                                                            <option value="Goa">Goa</option>
                                                            <option value="Gujarat">Gujarat</option>
                                                            <option value="Haryana">Haryana</option>
                                                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                                                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                                            <option value="Jharkhand">Jharkhand</option>
                                                            <option value="Karnataka">Karnataka</option>
                                                            <option value="Kerala">Kerala</option>
                                                            <option value="Madya Pradesh">Madya Pradesh</option>
                                                            <option value="Maharashtra">Maharashtra</option>
                                                            <option value="Manipur">Manipur</option>
                                                            <option value="Meghalaya">Meghalaya</option>
                                                            <option value="Mizoram">Mizoram</option>
                                                            <option value="Nagaland">Nagaland</option>
                                                            <option value="Orissa">Orissa</option>
                                                            <option value="Punjab">Punjab</option>
                                                            <option value="Rajasthan">Rajasthan</option>
                                                            <option value="Sikkim">Sikkim</option>
                                                            <option value="Tamil Nadu">Tamil Nadu</option>
                                                            <option value="Telangana">Telangana</option>
                                                            <option value="Tripura">Tripura</option>
                                                            <option value="Uttaranchal">Uttaranchal</option>
                                                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                                                            <option value="West Bengal">West Bengal</option>
                                                            <option disabled>UNION
                                                                Territories</option>
                                                            <option value="Andaman and Nicobar Islands">Andaman and Nicobar
                                                                Islands
                                                            </option>
                                                            <option value="Chandigarh">Chandigarh</option>
                                                            <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli
                                                            </option>
                                                            <option value="Daman and Diu">Daman and Diu</option>
                                                            <option value="Delhi">Delhi</option>
                                                            <option value="Lakshadeep">Lakshadeep</option>
                                                            <option value="Pondicherry">Pondicherry</option>
                                                        </select>
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="landMark" id="landMark"
                                                            data-error="Please enter your landmark" class="form-control"
                                                            placeholder="Landmark(Optional) ">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="alt_phone" id="alt_phone_number"
                                                            class="form-control" data-error="Please enter your subject"
                                                            placeholder="Alternate Phone number(optional)">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="McjNgr mt-4 px-4">
                                                    <p class="EcJ375">Address Type</p>
                                                    <div class="VqFmfV">

                                                        <div class="d-flex justify-content-start">
                                                            <label for="HOME"
                                                                class="VKzPTL d-flex justify-content-start align-items-center gap-2">
                                                                <input type="radio" class="zGVBds" name="addressType"
                                                                    readonly="" id="HOME" value="Home">

                                                                <div class=""><span>Home (All day delivery)</span>
                                                                </div>
                                                            </label>
                                                            <label for="WORK"
                                                                class="VKzPTL d-flex justify-content-start align-items-center gap-2">
                                                                <input type="radio" class="zGVBds" name="addressType"
                                                                    readonly="" id="WORK" value="Work">

                                                                <div class=""><span>Work (Delivery between 10 AM - 5
                                                                        PM)</span>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="contact-form-col mt-4 col-lg-12  col-md-12 px-4">
                                                    <button type="submit" id="addNewAddressBtn"
                                                        class="default-btn submit-d-adrress icon four">
                                                        Save And Deliver Here
                                                    </button>
                                                    <button type="button" class=" fs-6 ms-3 _0eTOkm "
                                                        onclick="cancelAddress()">
                                                        Cancel
                                                    </button>
                                                </div>
                                                <!-- Start Form Message -->
                                                <div class="col-12">
                                                    <div class="text-center alert alert-success successform contact__msg"
                                                        role="alert">
                                                        Your address was sent successfully.
                                                    </div>
                                                </div>
                                                <!-- End Form Message -->
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-12 px-0 " id="address-form-open-btn">
                                        <div class="add-new-address border-0  d-flex-justify-content-start align-items-center gap-2 "
                                            onclick="openAddAddressFormOnclick()">
                                            <span class="d-flex "><i class="fa fa-plus  fs-13 text-muted pt-1"></i>
                                                <h6>Add New addresses</h6>
                                            </span>

                                        </div>
                                    </div>
                                @elseif ($deliveryType == 'only-physical')
                                    <div class="col-lg-12 px-0">

                                        <div class="d-address-head d-flex justify-content-start align-items-center gap-2">
                                            <div class="sec-adress-count">
                                                <p class="log-id-count bg-white fs-12  ">2</p>
                                            </div>
                                            <div class="d-address">
                                                <h6 class="m-0">DELIVERY ADDRESS</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 px-0 ">
                                        <div class=" py-2 px-3 bg-light-pink  rounded">
                                            <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Only applicable for orders with physical product delivery.
</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 px-0 mb-4">
                                        <div class="main-address">
                                            <div class="all-address" id="all-addresses">
                                                @include('frontend.Partials.display_address', [
                                                    'allAddress' => $allAddress,
                                                ])
                                            </div>


                                            <div class="view-more-address  d-flex-justify-content-start align-items-center gap-2 "
                                                onclick="ViewMoreAddress()">
                                                <h6 id="viewMoreAddressHeading"><i class="fa fa-angle-down  fs-5"></i>View all Addresses. Total Available 
                                                    {{ $allAddress->count() }}
                                                    
                                                </h6>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-new-address-form d-none
                                    p-0 mb-3">
                                        <form class="contact__form aos-init aos-animate" id="addNewAddressForm"
                                            method="post" data-aos="fade-up" data-aos-duration="1600" action="">
                                            @csrf
                                            <div class="d-flex justify-content-between align-items-center px-4">
                                                <div class="">
                                                    <h3 class="mb-0">Add New Address</h3>
                                                </div>
                                                <div class="">
                                                    <span onclick="cancelAddress()"
                                                        class="cursor-pointer _0eTOkm lwfnwfopwd fs-5">close</span>
                                                </div>
                                            </div>
                                            <div class="row">

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="u_name" id="name"
                                                            class="form-control" required=""
                                                            data-error="Please enter your name" placeholder=" Name">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="number" name="ph_number" id="pnumber"
                                                            class="form-control" required=""
                                                            data-error="Please enter your mobile number"
                                                            placeholder="10-digit mobile number">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="number" name="pincode" id="pincode"
                                                            required="" data-error="Please enter your pincode"
                                                            class="form-control" placeholder="Pincode">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="locality" id="msg_subject"
                                                            class="form-control" required=""
                                                            data-error="Please enter your Locality"
                                                            placeholder="Locality">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-12  col-md-12">
                                                    <div class="form-group">
                                                        <textarea name="areaStreet" class="form-control" id="message" cols="30" rows="4" required=""
                                                            data-error="Write Address " placeholder="Address (area and street)"></textarea>
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>
                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="districtCT" id="district"
                                                            class="form-control" required=""
                                                            data-error="Please enter City/District/Town"
                                                            placeholder="City/District/Town">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <select class="form-select d-block height-50p" id="state"
                                                            aria-label="Default select example" name="state">
                                                            <option selected value="">Select your state </option>
                                                            <option value="Andra Pradesh">Andra Pradesh</option>
                                                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                                            <option value="Assam">Assam</option>
                                                            <option value="Bihar">Bihar</option>
                                                            <option value="Chhattisgarh">Chhattisgarh</option>
                                                            <option value="Goa">Goa</option>
                                                            <option value="Gujarat">Gujarat</option>
                                                            <option value="Haryana">Haryana</option>
                                                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                                                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                                            <option value="Jharkhand">Jharkhand</option>
                                                            <option value="Karnataka">Karnataka</option>
                                                            <option value="Kerala">Kerala</option>
                                                            <option value="Madya Pradesh">Madya Pradesh</option>
                                                            <option value="Maharashtra">Maharashtra</option>
                                                            <option value="Manipur">Manipur</option>
                                                            <option value="Meghalaya">Meghalaya</option>
                                                            <option value="Mizoram">Mizoram</option>
                                                            <option value="Nagaland">Nagaland</option>
                                                            <option value="Orissa">Orissa</option>
                                                            <option value="Punjab">Punjab</option>
                                                            <option value="Rajasthan">Rajasthan</option>
                                                            <option value="Sikkim">Sikkim</option>
                                                            <option value="Tamil Nadu">Tamil Nadu</option>
                                                            <option value="Telangana">Telangana</option>
                                                            <option value="Tripura">Tripura</option>
                                                            <option value="Uttaranchal">Uttaranchal</option>
                                                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                                                            <option value="West Bengal">West Bengal</option>
                                                            <option disabled>UNION
                                                                Territories</option>
                                                            <option value="Andaman and Nicobar Islands">Andaman and Nicobar
                                                                Islands
                                                            </option>
                                                            <option value="Chandigarh">Chandigarh</option>
                                                            <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli
                                                            </option>
                                                            <option value="Daman and Diu">Daman and Diu</option>
                                                            <option value="Delhi">Delhi</option>
                                                            <option value="Lakshadeep">Lakshadeep</option>
                                                            <option value="Pondicherry">Pondicherry</option>
                                                        </select>
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="landMark" id="landMark"
                                                            data-error="Please enter your landmark" class="form-control"
                                                            placeholder="Landmark(Optional) ">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                                    <div class="form-group">
                                                        <input type="text" name="alt_phone" id="alt_phone_number"
                                                            class="form-control" data-error="Please enter your subject"
                                                            placeholder="Alternate Phone number(optional)">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="McjNgr mt-4 px-4">
                                                    <p class="EcJ375">Address Type</p>
                                                    <div class="VqFmfV">

                                                        <div class="d-flex justify-content-start">
                                                            <label for="HOME"
                                                                class="VKzPTL d-flex justify-content-start align-items-center gap-2">
                                                                <input type="radio" class="zGVBds" name="addressType"
                                                                    readonly="" id="HOME" value="Home">

                                                                <div class=""><span>Home (All day delivery)</span>
                                                                </div>
                                                            </label>
                                                            <label for="WORK"
                                                                class="VKzPTL d-flex justify-content-start align-items-center gap-2">
                                                                <input type="radio" class="zGVBds" name="addressType"
                                                                    readonly="" id="WORK" value="Work">

                                                                <div class=""><span>Work (Delivery between 10 AM - 5
                                                                        PM)</span>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="contact-form-col mt-4 col-lg-12  col-md-12 px-4">
                                                    <button type="submit" id="addNewAddressBtn"
                                                        class="default-btn submit-d-adrress icon four">
                                                        Save And Deliver Here
                                                    </button>
                                                    <button type="button" class=" fs-6 ms-3 _0eTOkm "
                                                        onclick="cancelAddress()">
                                                        Cancel
                                                    </button>
                                                </div>
                                                <!-- Start Form Message -->
                                                <div class="col-12">
                                                    <div class="text-center alert alert-success successform contact__msg"
                                                        role="alert">
                                                        Your address was sent successfully.
                                                    </div>
                                                </div>
                                                <!-- End Form Message -->
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-lg-12 px-0 " id="address-form-open-btn">
                                        <div class="add-new-address  d-flex-justify-content-start align-items-center gap-2 "
                                            onclick="openAddAddressFormOnclick()">
                                            <span class="d-flex "><i class="fa fa-plus  fs-13 text-muted pt-1"></i>
                                                <h6>Add New addresses</h6>
                                            </span>

                                        </div>
                                    </div>
                                @else
                                    <div class="col-lg-12 px-0 mb-4 ">
                                        <div class="login-change ad-area d-flex justify-content-between align-items-start">
                                            <p>Purchase details will be sent through email</p>
                                            <span onclick="openOrderSummary()"
                                                class="QqFHMw buy-btn-cart mt-3 h-up text-center d-block cursor-pointer">CONTINUE</span>
                                        </div>
                                    </div>
                                @endif
                            @endif
                            <div class="col-lg-12 px-0">
                                <div class="order-summary mt-4 d-flex justify-content-start align-items-center gap-2">
                                    <div class="sec-adress-count">
                                        <p class="order-count  fs-12  ">3</p>
                                    </div>
                                    <div class="">
                                        <h6 class="m-0">ORDER SUMMARY</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 px-0">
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
                    </div>
                    <div class="col-lg-8 order-lg-0 order-1 d-none" id="ordersummary-section">
                        @include('frontend.Partials.order_summary_section', [
                            'allProduct' => $allProduct,
                            'deliveryAddress' => $deliveryAddress,
                        ])
                    </div>
                    <div class="col-lg-8 order-lg-0 order-1 d-none" id="login-detail-section">
                        @include('frontend.Partials.login_detail_section')
                    </div>
                    <div class="col-lg-8 order-lg-0 order-1 position-relative d-none" id="payment-options-section">
                        @include('frontend.Partials.payment_options_section', [
                            'totalOurprice' => $totalOurprice,
                            'deliveryAddress' => $deliveryAddress,
                        ])
                    </div>
                    {{-- in the above login form when the user clicks logout and login in to another 
                    account this user will open without logout the auth user --}}
                    <div class="col-lg-8 order-lg-0 order-1 d-none login-form-with-user" id="login-logout-form">
                        @include('frontend.Partials.login_and_logout_partial')
                    </div>
                    <div class="col-lg-4 p-0 checkout-price-section">
                        @include('frontend.Partials.cart_price', [
                            'totalMrp' => $totalMrp,
                            'totalOurprice' => $totalOurprice,
                            'itemCount' => $itemCount,
                        ])
                    </div>
                </div>
                <input type="text" id="buy-now-field" value="{{ $buyNow }}" hidden>
                <input type="number" id="address-count" value="{{ $allAddress->count() ? $allAddress->count() : 0 }}"
                    hidden>

            </div>
        </section>
    @else
        @include('frontend.Partials.product_checkout_login')
    @endif
    @if (isset($item_id) && $item_id && isset($item_type) && $item_type)
        <div hidden data-checkout-item-id={{ $item_id }} data-checkout-item-type={{ $item_type }}
            id="hiddenItemIdType"></div>
    @endif
    {{-- edit address modal --}}
@endsection
@section('script')
    <script>
        function ViewMoreAddress() {
            cancelAddress();
            let hiddenAddresses = $(".extra-address");

            if (hiddenAddresses.is(":visible")) {
                hiddenAddresses.addClass("d-none");
                $(this).text("Show More");
            } else {
                hiddenAddresses.removeClass("d-none");
                $(this).text("Show Less");
            }
            $('.view-more-address').addClass('d-none');
            $('#payment-options-section').addClass('d-none');
            $('#login-logout-form').addClass('d-none');

        }

        function addressForm() {
            let addressCount = $('#address-count').val();
            if (addressCount === "0") {
                $('.d-new-address-form').removeClass('d-none');
                $('#address-form-open-btn').addClass('d-none');
                // $('.add-new-address').addClass('d-none');
                $('#login-logout-form').addClass('d-none');
                // $('.address-content').addClass('d-none');
            }

        }

        function openAddAddressFormOnclick() {
            $('.d-new-address-form').removeClass('d-none');
            $('#address-form-open-btn').addClass('d-none');
            // $('.add-new-address').addClass('d-none');
            $('#login-logout-form').addClass('d-none');
            // $('.address-content').addClass('d-none');
        }

        function cancelAddress() {
            $('#address-form-open-btn').removeClass('d-none');
            $('.d-new-address-form').addClass('d-none');
            $('#login-logout-form').addClass('d-none');
            // $('.add-new-address').removeClass('d-none');

        }
        $('.adresses').on('click', function(e) {
            cancelAddress()
            const $clickedAddress = $(this); // Store a reference to the clicked element
            const radioButton = $clickedAddress.find('input[type="radio"]');
            const addressId = $clickedAddress.data(
                'address-id'); // Assuming each address has a unique `address-id` attribute

            // Set the radio button to checked
            radioButton.prop('checked', true);

            // Make the AJAX call to update `is_delivery_address`
            $.ajax({
                url: '/update-delivery-address', // Update with your route
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // CSRF token
                    address_id: addressId, // Send address ID to update the correct address
                },
                success: function(response) {
                    // Hide the edit buttons for all other addresses
                    $('.adresses').each(function() {
                        $(this).find('.OuY1an').addClass(
                            'd-none'); // Hide edit button for all addresses
                        $(this).find('.QqFHMw').addClass(
                            'd-none'); // Hide edit button for all addresses
                        $(this).removeClass('active'); // Remove active class from all addresses
                    });

                    // Show the edit button for the selected address and mark it as active
                    $clickedAddress.addClass('active');
                    $clickedAddress.find('.OuY1an').removeClass('d-none');
                    $clickedAddress.find('.QqFHMw').removeClass('d-none');
                },
                error: function(xhr, status, error) {
                    // Handle any errors here
                    console.error(error);
                    Snackbar.show({
                        text: 'An error occurred while updating the delivery address.',
                        pos: 'bottom-center'
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            console.log(window.Snackbar);
            $('#addNewAddressBtn').on('click', function(e) {
                e.preventDefault();

                // Validate form fields
                if (!validateForm()) {
                    return; // Stop execution if validation fails
                }

                var formData = new FormData($('#addNewAddressForm')[0]);

                $.ajax({
                    url: "/user-add-address-post",
                    type: 'POST',
                    data: formData,
                    processData: false, // Prevent jQuery from automatically transforming the FormData object into a query string
                    contentType: false, // Ensure that the Content-Type is set correctly for FormData
                    success: function(response) {
                        if (response.status === 200) {
                            $('.d-new-address-form').addClass('d-none');
                            $('#login-logout-form').addClass('d-none');
                            $('.add-new-address').removeClass('d-none');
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
                            $('#all-addresses').html(response.allAddressHtml)
                            $('.view-more-address').removeClass('d-none')
                            $('#viewMoreAddressHeading').html(`<i class="fa fa-angle-down  fs-5"></i>View all ${response.allAddressCount}
                                            addresses`)
                            $('#address-count').val(`${response.allAddressCount}`)
                            // setTimeout(() => {
                            //     window.location.reload();
                            // }, 500);
                            // Update the UI as needed
                            // $('.cart-products-display').html(response.productHtml);
                            // $('.checkout-price-section').html(response.priceHtml);
                        } else {
                            Snackbar.show({
                                text: response.message,
                                pos: 'bottom-center'
                            });
                            // alert(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            });

            // Function to validate the form
            function validateForm() {
                let isValid = true;

                // Validate Name
                if ($('#name').val().trim() === '') {
                    Snackbar.show({
                        text: 'Please enter your name',
                        pos: 'bottom-center'
                    });
                    // alert('Please enter your name');
                    $('#name').focus();
                    isValid = false;
                }

                // Validate Phone Number
                else if (
                    $('#pnumber').val().trim() === '' ||
                    !/^\d{10}$/.test($('#pnumber').val())
                ) {
                    Snackbar.show({
                        text: 'Please enter a valid 10-digit mobile number',
                        pos: 'bottom-center'
                    });
                    // alert('Please enter a valid 10-digit mobile number');
                    $('#pnumber').focus();
                    isValid = false;
                }

                // Validate Pincode
                else if (
                    $('#pincode').val().trim() === '' ||
                    !/^\d{6}$/.test($('#pincode').val())
                ) {
                    Snackbar.show({
                        text: 'Please enter a valid 6-digit pincode',
                        pos: 'bottom-center'
                    });
                    $('#pincode').focus();
                    isValid = false;
                }

                // Validate Locality
                else if ($('#msg_subject').val().trim() === '') {
                    Snackbar.show({
                        text: 'Please enter your locality',
                        pos: 'bottom-center'
                    });
                    $('#msg_subject').focus();
                    isValid = false;
                }

                // Validate Address
                else if ($('#message').val().trim() === '') {
                    Snackbar.show({
                        text: 'Please enter your address',
                        pos: 'bottom-center'
                    });
                    $('#message').focus();
                    isValid = false;
                } else if ($('#state').val().trim() === '') {
                    Snackbar.show({
                        text: 'Please select your state',
                        pos: 'bottom-center'
                    });
                    $('#state').focus();
                    isValid = false;
                }

                // Validate City/District/Town
                else if ($('#district').val().trim() === '') {
                    Snackbar.show({
                        text: 'Please enter your City/District/Town',
                        pos: 'bottom-center'
                    });
                    $('#district').focus();
                    isValid = false;
                }

                // // Validate Email
                // else if (
                //     $('#email').val().trim() === '' ||
                //     !/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test($('#email').val())
                // ) {
                //     alert('Please enter a valid email address');
                //     $('#email').focus();
                //     isValid = false;
                // }

                // Validate Radio Button (Address Type)
                else if (!$("input[name='addressType']:checked").val()) {
                    Snackbar.show({
                        text: 'Please select an address type (Home or Work)',
                        pos: 'bottom-center'
                    });
                    isValid = false;
                }

                return isValid;
            }


        });
    </script>
    <script>
        function openLoginDetail() {
            cancelAddress()
            document.getElementById('login-detail-section').classList.remove('d-none');

            document.getElementById('ordersummary-section').classList.add('d-none');
            document.getElementById('checkout-section').classList.add('d-none');
            $('#payment-options-section').addClass('d-none');
            $('#login-logout-form').addClass('d-none');

        }

        function openOrderSummary() {
            // Remove the 'd-none' class from the element with id 'ordersummary-section'
            document.getElementById('ordersummary-section').classList.remove('d-none');

            // Add a class (e.g., 'd-none') to the element with id 'checkout-section'
            document.getElementById('checkout-section').classList.add('d-none');
            document.getElementById('login-detail-section').classList.add('d-none');
            $('#payment-options-section').addClass('d-none');
            $('#login-logout-form').addClass('d-none');


        }
    </script>
    <script>
        function deleteProduct(cartId) {
            $.ajax({
                url: `/delete-from-cart/${cartId}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    pageSource: 'product-checkout'
                },
                success: function(response) {
                    if (response.status === 200) {
                        // Update the product list
                        $('.order-summary-products-display').html(response.orderSummaryProduct);

                        // Update the price details
                        $(`#cartCounterText`).text(response.cartCount);
                        if (response.razorpayForm) {
                            $('#payment_section_wrapper').html(response.razorpayForm);
                        }
                        if ($("#removeCouponBtn").length) {
                            removeCoupon()
                            applyCoupon()
                        } else {
                            $('.checkout-price-section').html(response.priceHtml);

                        }
                    } else {
                        Snackbar.show({
                            text: response.message,
                            pos: 'bottom-center'
                        });
                        // alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function updateQuantity(cartId, changeType) {
            let inputField = $(`#quantityInput-${cartId}`);
            let quantityValue = parseInt(inputField.val());
            let isBuyNow = $('#buy-now-field').val() === '1'; // Check if the field value is 'true'

            if (changeType === 'decrement' && quantityValue > 1) {
                quantityValue -= 1;
            } else if (changeType === 'increment') {
                quantityValue += 1;
            } else if (changeType === 'input') {
                quantityValue = quantityValue >= 1 ? quantityValue : 1; // Reset to 1 if invalid
            }

            inputField.val(quantityValue); // Update the input field value locally

            // Prepare the data object
            let data = {
                _token: '{{ csrf_token() }}',
                cart_id: cartId,
                quantity: quantityValue,
                pageSource: 'product-checkout',
            };

            // Conditionally add isBuyNow to the data object
            if (isBuyNow) {
                data.isBuyNow = true;
            }

            $.ajax({
                url: `/update-product-quantity`,
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response.status === 200) {
                        // Update the product list
                        $('.order-summary-products-display').html(response.orderSummaryProduct);

                        // Update the price details
                        $('.checkout-price-section').html(response.priceHtml);
                        if (response.razorpayForm) {
                            $('#payment_section_wrapper').html(response.razorpayForm);
                        }
                    } else {
                        Snackbar.show({
                            text: response.message,
                            pos: 'bottom-center'
                        });
                        // alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
    <script>
        function addressModify() {
            // Add a class (e.g., 'd-none') to the element with id 'checkout-section'
            document.getElementById('ordersummary-section').classList.add('d-none');
            document.getElementById('login-detail-section').classList.add('d-none');
            $('#payment-options-section').addClass('d-none');
            $('#login-logout-form').addClass('d-none');


            // Remove the 'd-none' class from the element with id 'ordersummary-section'
            document.getElementById('checkout-section').classList.remove('d-none');
            $('.view-more-address').addClass('d-none');
            addressForm();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#addGSTDetails').on('click', function(e) {
                e.preventDefault();
                // console.log("submit btn clicked");
                if ($('#gstin_number').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please enter your GST Number',
                        pos: 'bottom-center'
                    });
                    $('#addGSTDetails').addClass('is-invalid');
                } else if ($('#gstin_number').val().trim().length !== 15) {
                    Snackbar.show({
                        text: 'GST Number must be exactly 15 characters long',
                        pos: 'bottom-center'
                    });
                    $('#gstin_number').addClass('is-invalid');
                } else if ($('#company_name').val().trim() == '') {
                    Snackbar.show({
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
                                $('#gstDisplay').html(response
                                    .gstListingHtml);
                                $('#gst-change-modal').html(response.gstModalListingHtml);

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
        const editGST = (gstId) => {
            let gstNumber = $(event.target).data('gst_number');
            let companyName = $(event.target).data('company_name');
            $('#gst-change-modal').modal('hide');
            $('#gst-edit-modal').modal('show');
            $('#edit_gstin_number').val(gstNumber);
            $('#edit_company_name').val(companyName);

            // Store the gstId as a data attribute on the button
            $('#editGSTDetails').data('gstId', gstId);
        };

        const updateGst = () => {
            // Retrieve the gstId stored as a data attribute on the button
            let gstId = $('#editGSTDetails').data('gstId');
            let gstNumber = $('#edit_gstin_number').val().trim();
            let companyName = $('#edit_company_name').val().trim();

            // Form Validation
            if (gstNumber === '') {
                Snackbar.show({
                    text: 'Please enter your GST Number',
                    pos: 'bottom-center'
                });
                $('#edit_gstin_number').addClass('is-invalid');
                return;
            } else if (gstNumber.length !== 15) {
                Snackbar.show({
                    text: 'GST Number must be exactly 15 characters long',
                    pos: 'bottom-center'
                });
                $('#edit_gstin_number').addClass('is-invalid');
                return;
            } else {
                $('#edit_gstin_number').removeClass('is-invalid');
            }

            if (companyName === '') {
                Snackbar.show({
                    text: 'Please enter your Company Name',
                    pos: 'bottom-center'
                });
                $('#edit_company_name').addClass('is-invalid');
                return;
            } else {
                $('#edit_company_name').removeClass('is-invalid');
            }

            // Disable Button and Show Spinner
            let button = $('#editGSTDetails');
            button.text("");
            button.prop('disabled', true);
            button.append('<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');

            // Prepare Data
            var formdata = {
                _token: '{{ csrf_token() }}',
                gst_id: gstId,
                company_name: companyName,
                gst_number: gstNumber
            };

            // AJAX Call
            $.ajax({
                type: "POST",
                url: "{{ route('gst_details_update') }}",
                data: formdata,
                success: function(response) {
                    if (response.status == 200) {
                        new Notify({
                            status: 'success',
                            title: 'GST Details Successfully Updated',
                            text: 'You have successfully updated GST Details',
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

                        // Reset Button and Update UI
                        button.text("Save And Submit");
                        button.prop('disabled', false);
                        $('#gstDisplay').html(response.gstListingHtml);
                        $('#gst-change-modal').html(response.gstModalListingHtml);
                        $('#gst-edit-modal').modal('hide');
                    } else if (response.status == 400) {
                        button.text("Save And Submit");
                        button.prop('disabled', false);
                        Snackbar.show({
                            text: 'Failed to update GST details. Please try again.',
                            pos: 'bottom-center'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    button.text("Save And Submit");
                    button.prop('disabled', false);
                    Snackbar.show({
                        text: 'An error occurred. Please try again.',
                        pos: 'bottom-center'
                    });
                }
            });
        };
    </script>
    <script>
        function openPaymentOptions() {
            document.getElementById('ordersummary-section').classList.add('d-none');
            document.getElementById('login-detail-section').classList.add('d-none');
            $('#payment-options-section').removeClass('d-none');
        }
    </script>
    <script>
        $(document).ready(function() {
            // $('#phNum').focus();
            $('#phNum').keypress(function(e) {
                $('#phNum').removeClass('is-invalid');
            });
            $('#user_password').keypress(function(e) {
                $('#user_password').removeClass('is-invalid');
            });
            $('#submitLoginForm,#logoutAndLogin').click(function(e) {
                e.preventDefault();
                var inputVal = $('#phNum').val().trim();
                var password = $('#user_password').val().trim();
                var isValid = false;

                if (inputVal === "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number or Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                    $('#phNum').parent().find('.invalid-feedback').text('');
                    $('#phNum').parent().find('.invalid-feedback').text(
                        'Enter Email or Phone No To Continue');
                    $('#phNum').focus();
                } else {
                    // Check if input is email or phone number
                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (emailRegex.test(inputVal)) {
                        // Valid email
                        isValid = true;
                    } else if (/^\d+$/.test(inputVal)) {
                        // Input contains only digits, check if it's a 10-digit number
                        if (inputVal.length === 10) {
                            isValid = true;
                        } else {
                            Snackbar.show({
                                text: 'Please Enter a Valid 10-digit Phone Number',
                                pos: 'bottom-center'
                            });
                            $('#phNum').addClass('is-invalid');
                            $('#phNum').parent().find('.invalid-feedback').text('');
                            $('#phNum').parent().find('.invalid-feedback').text(
                                'Enter a Valid 10-digit Phone Number');
                            $('#phNum').focus();
                        }
                    } else {
                        Snackbar.show({
                            text: 'Please Enter a Valid Email Address',
                            pos: 'bottom-center'
                        });
                        $('#phNum').addClass('is-invalid');
                        $('#phNum').parent().find('.invalid-feedback').text('');
                        $('#phNum').parent().find('.invalid-feedback').text(
                            'Enter a Valid Email Address');
                        $('#phNum').focus();
                    }

                    if (isValid && password === "") {
                        Snackbar.show({
                            text: 'Please Enter Password To Continue',
                            pos: 'bottom-center'
                        });
                        $('#user_password').addClass('is-invalid');
                        $('#user_password').parent().find('.invalid-feedback').text('');
                        $('#user_password').parent().find('.invalid-feedback').text('Enter Valid Password');
                        $('#user_password').focus();
                        isValid = false;
                    }

                    if (isValid) {
                        $(e.target).text("");
                        $(e.target).attr('disabled', true);
                        $(e.target).append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        // console.log("going to submit the form phase");
                        // $('#ByNumberSignUpForm').submit();ByNumberSignUpForm
                        var formdata = new FormData($('#ByNumberSignUpForm')[0]);
                        $.ajax({
                            type: "POST",
                            url: "{{ route('homepage_login_post', ['source' => 'product_checkout']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                // console.log(response);
                                if (response.status === 200) {
                                    new Notify({
                                        status: 'success',
                                        title: 'Successfully Logged In',
                                        text: 'you have successfully logged in',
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
                                    // window.location.reload();
                                    setInterval(function() {
                                        // window.location.href = window.location.origin +
                                        //     "/events/";
                                        window.location.reload();
                                    }, 1000);
                                    // console.log("success");
                                } else if (response.status === 400) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: 'User id and password didnot matched.',
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User Id and Password Doesn't match",
                                        text: 'Please Enter Valid User Id and Password',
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
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    // console.log("failed");
                                } else if (response.status === 404) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: "User id didn't found in database.",
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User id didn't found in database.",
                                        text: 'Please Enter Valid User Id and Password',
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
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    // console.log("failed");
                                }
                            },
                            error: function(xhr, status, error) {
                                new Notify({
                                    status: 'error',
                                    title: "An error occurred.",
                                    text: ' An error occurred. Please try again.',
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
                                Snackbar.show({
                                    text: 'An error occurred. Please try again.',
                                    pos: 'bottom-center'
                                });
                                $(e.target).text("Sign In");
                                $(e.target).attr('disabled', false);
                                // console.log("error");
                            }
                        });
                    }
                }
            });
        });
    </script>

    {{-- below written code will open login and logout form --}}
    <script>
        function openLoginLogoutForm() {
            // Remove the 'd-none' class from the element with id 'login-logout-form'
            $('#login-logout-form').removeClass('d-none');
            document.getElementById('ordersummary-section').classList.add('d-none');

            // Add a class (e.g., 'd-none') to the element with id 'checkout-section'
            document.getElementById('checkout-section').classList.add('d-none');
            document.getElementById('login-detail-section').classList.add('d-none');
            $('#payment-options-section').addClass('d-none');


        }
    </script>
    <script>
        var tempaddress = '';
        var addLebelId = null;
        const addressFormModal = (addressJson) => {
            // alert(11);
            // console.log(addressJson);
            cancelAddress()
            tempaddress = $(`#addressDisplay${addressJson.add_id}`).html();
            addLebelId = `#addressDisplay${addressJson.add_id}`;
            $(`#addressDisplay${addressJson.add_id}`).html(
                `
                    <div id="edit-address-form">
                        
                        <div class="modal-body p-4 ">
                            <div class=" d-flex justify-content-start align-items-center">
                            <h3 class="mb-0 ps-4">Edit Address</h3>
                        </div>
                            <div class="mt-2 text-center">
                                <form class="contact__form aos-init aos-animate" id="editAddressForm" method="post" data-aos="fade-up"
                                    data-aos-duration="1600" action="">
                                    @csrf
                                    <div class="row">
                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="text" name="u_name" id="edit_name" class="form-control" required=""
                                                    data-error="Please enter your name" placeholder="Your Name">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="number" name="ph_number" id="edit_pnumber" class="form-control" required=""
                                                    data-error="Please enter your mobile number" placeholder="10-digit mobile number">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="number" name="pincode" id="edit_pincode" required=""
                                                    data-error="Please enter your pincode" class="form-control" placeholder="Pincode">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="text" name="locality" id="edit_locality" class="form-control" required=""
                                                    data-error="Please enter your Locality" placeholder="Locality">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-12  col-md-12">
                                            <div class="form-group">
                                                <textarea name="areaStreet" class="form-control" id="edit_areaStreet" cols="30" rows="4" required=""
                                                    data-error="Write Address " placeholder="Address (area and street)"></textarea>
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="text" name="districtCT" id="edit_district" class="form-control"
                                                    required="" data-error="Please enter City/District/Town"
                                                    placeholder="City/District/Town">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <select class="form-select d-block height-50p" id="edit_state"
                                                    aria-label="Default select example" name="state">
                                                    <option selected value="">Select your state </option>
                                                    <option value="Andra Pradesh">Andra Pradesh</option>
                                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                                    <option value="Assam">Assam</option>
                                                    <option value="Bihar">Bihar</option>
                                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                                    <option value="Goa">Goa</option>
                                                    <option value="Gujarat">Gujarat</option>
                                                    <option value="Haryana">Haryana</option>
                                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                                    <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                                    <option value="Jharkhand">Jharkhand</option>
                                                    <option value="Karnataka">Karnataka</option>
                                                    <option value="Kerala">Kerala</option>
                                                    <option value="Madya Pradesh">Madya Pradesh</option>
                                                    <option value="Maharashtra">Maharashtra</option>
                                                    <option value="Manipur">Manipur</option>
                                                    <option value="Meghalaya">Meghalaya</option>
                                                    <option value="Mizoram">Mizoram</option>
                                                    <option value="Nagaland">Nagaland</option>
                                                    <option value="Orissa">Orissa</option>
                                                    <option value="Punjab">Punjab</option>
                                                    <option value="Rajasthan">Rajasthan</option>
                                                    <option value="Sikkim">Sikkim</option>
                                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                                    <option value="Telangana">Telangana</option>
                                                    <option value="Tripura">Tripura</option>
                                                    <option value="Uttaranchal">Uttaranchal</option>
                                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                                    <option value="West Bengal">West Bengal</option>
                                                    <option disabled>UNION
                                                        Territories</option>
                                                    <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands
                                                    </option>
                                                    <option value="Chandigarh">Chandigarh</option>
                                                    <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
                                                    <option value="Daman and Diu">Daman and Diu</option>
                                                    <option value="Delhi">Delhi</option>
                                                    <option value="Lakshadeep">Lakshadeep</option>
                                                    <option value="Pondicherry">Pondicherry</option>
                                                </select>
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="text" name="landMark" id="edit_landMark"
                                                    data-error="Please enter your landmark" class="form-control"
                                                    placeholder="Landmark(Optional) ">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>

                                        <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                                            <div class="form-group">
                                                <input type="text" name="alt_phone" id="edit_alt_phone_number" class="form-control"
                                                    data-error="Please enter your subject" placeholder="Alternate Phone number(optional)">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        {{-- hidden field to store id --}}
                                        <input type="text" id="addIdHidden" data-add-id=0 hidden>

                                        <div class="McjNgr mt-4 px-4">
                                            <p class="EcJ375 text-start">Address Type</p>
                                            <div class="VqFmfV">
                                                <div class="d-flex">
                                                    <label for="HOME" class="VKzPTL d-flex justify-content-start align-items-center gap-2">
                                                        <input type="radio" class="zGVBds" name="addressType" readonly=""
                                                            id="edit_HOME" value="Home">

                                                        <div class=""><span>Home (All day delivery)</span>
                                                        </div>
                                                    </label>
                                                    <label for="WORK" class="VKzPTL d-flex justify-content-start align-items-center gap-2">
                                                        <input type="radio" class="zGVBds" name="addressType" readonly=""
                                                            id="edit_WORK" value="Work">

                                                        <div class=""><span>Work (Delivery between 10 AM - 5
                                                                PM)</span>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="contact-form-col mt-4 col-lg-12 px-4 col-md-12 d-flex justify-content-start">
                                            <button type="submit" id="editAddressBtn" onclick="editAddressMethod()"
                                                class="default-btn submit-d-adrress icon four">
                                                Update Address Details
                                            </button>
                                            <button type="button" class=" fs-6 ms-3 _0eTOkm " onclick="cancelEditAddress()">
                                                Cancel
                                            </button>
                                        </div>
                                        <!-- Start Form Message -->
                                        <div class="col-12">
                                            <div class="text-center alert alert-success successform contact__msg" role="alert">
                                                Your address was sent successfully.
                                            </div>
                                        </div>
                                        <!-- End Form Message -->
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                `
            )
            $('#edit_name').val(addressJson.add_u_name);
            $('#edit_pnumber').val(addressJson.add_ph_no);
            $('#edit_pincode').val(addressJson.add_pincode);
            $('#edit_locality').val(addressJson.add_locality);
            $('#edit_areaStreet').val(addressJson.add_area_street);
            $('#edit_district').val(addressJson.add_dtcity);
            $('#edit_state').val(addressJson.add_state);
            $('#edit_landMark').val(addressJson.add_landmark);
            $('#edit_alt_phone_number').val(addressJson.add_alt_phone);
            $('#addIdHidden').attr('data-add-id', addressJson.add_id);
            if (addressJson.add_type === 'Home') {
                $('#edit_HOME').prop('checked', true); // Selects the radio button
            } else if (addressJson.add_type === 'Work') {
                $('#edit_WORK').prop('checked', true); // Selects the radio button
            }
        }
    </script>
    <script>
        const editAddressMethod = () => {
            // Prevent default form submission
            event.preventDefault();
            const addressId = $('#addIdHidden').attr('data-add-id');

            var formdata = new FormData($('#editAddressForm')[0]);
            formdata.append('add_id', addressId);

            // AJAX call to updateAddress API
            $.ajax({
                url: '/user-update-address-post', // Replace with your API endpoint
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Handle success response
                    if (response.status === 200) {
                        $('#editAddressModal').modal('hide');
                        new Notify({
                            status: 'success',
                            title: 'Update Address',
                            text: 'Address updated successfully!',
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
                        $(`#addressDisplay${addressId}`).html(`
                            <label for="" 
                                    class="adresses d-flex justify-content-start align-items-start gap-3" 
                                    data-address-id="${addressId}">
                                <input type="radio" class="zGVBds mt-1" value="${JSON.stringify(response.updatedAddress).replace(/'/g, "&apos;").replace(/"/g, "&quot;")}" name="address" readonly="" id=""
                                    checked>

                                <div class="VTUEC- address-content">
                                    <div class="xe4Z9L">
                                        <div id="" class="MJrwCP">
                                            <p class="_2CGQQ4"><span class="_7Csqyg fs-12">${ response.updatedAddress.add_u_name }</span><span
                                                    class="VpZoP0 ms-2 ">${ response.updatedAddress.add_type }</span><span
                                                    class="AhImHH ms-2 _7Csqyg fs-12">${ response.updatedAddress.add_ph_no }</span>
                                            </p>
                                            <span class="_2CGQQ4 H9XH1D fs-13">
                                                ${response.updatedAddress.add_locality ? `${response.updatedAddress.add_locality},` : ''}
                                                ${response.updatedAddress.add_area_street ? `${response.updatedAddress.add_area_street},` : ''}
                                                ${response.updatedAddress.add_landmark ? `${response.updatedAddress.add_landmark},` : ''}
                                                ${response.updatedAddress.add_dtcity ? `${response.updatedAddress.add_dtcity},` : ''}
                                                ${response.updatedAddress.add_state ? `${response.updatedAddress.add_state} -` : ''}
                                                ${response.updatedAddress.add_pincode ? `<span class="_7Csqyg fs-12">${response.updatedAddress.add_pincode}</span>` : ''}
                                            </span>

                                            <span onclick="openOrderSummary()"
                                                class="QqFHMw buy-btn-cart mt-3 h-up text-center d-block cursor-pointer">CONTINUE</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="OuY1an edit-btn-wrapper">
                                    <button type="button" onclick="addressFormModal(${JSON.stringify(response.updatedAddress).replace(/'/g, "&apos;").replace(/"/g, "&quot;")}"
                                        class="_0eTOkm">EDIT</button>
                                </div>
                                <div class="edit-address-form d-none p-0"></div>
                            </label>
                        `)

                    } else {
                        Snackbar.show({
                            text: 'Error updating address: ' + response.message,
                            pos: 'bottom-center'
                        });
                        // alert('Error updating address: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error('AJAX Error:', error);
                    Snackbar.show({
                        text: 'Failed to update address. Please try again. ',
                        pos: 'bottom-center'
                    });
                }
            });
        };
        const cancelEditAddress = () => {
            if (addLebelId) {
                $(`${addLebelId}`).html(tempaddress);
            }
            tempaddress = '';
            addLebelId = null;
        }
    </script>
    {{-- gst selection code below --}}
    <script>
        const changeGstSelection = () => {
            var gstValue = $('input[name="gst"]:checked').val();
            $('#gstSelectionCheckbox').val(gstValue);
            $('#gstSelectionCheckbox').prop('checked', true);
            const gstJson = JSON.parse(gstValue);
            // console.log(gstJson.gst_number);
            // console.log(gstJson.company_name);
            $('#GstSelectionDataWrapper').html(`
                ${gstJson.gst_number} <span class="fs-6 px-2 text-muted">|</span>
                ${gstJson.company_name}
            `)

        }
    </script>
    <script>
        const applyCoupon = () => {
            let coupon_code = $('#couponCode').val();
            let item_type = null;
            let item_id = null;
            if ($('#hiddenItemIdType').length) {
                item_id = $('#hiddenItemIdType').data('checkout-item-id');
                item_type = $('#hiddenItemIdType').data('checkout-item-type');
            }
            if (coupon_code.trim().length < 6 || coupon_code.trim().length > 8) {
                Snackbar.show({
                    text: 'Invalid Coupon Code',
                    pos: 'bottom-center'
                });
                $('#couponCode').focus();
            } else {

                $('#applyCouponBtn').prop('disabled', true);
                $.ajax({
                    url: `/apply-coupon`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        coupon_code: coupon_code,
                        ...(item_id ? {
                            item_id: item_id
                        } : {}),
                        ...(item_type ? {
                            item_type: item_type
                        } : {})
                    },
                    success: function(response) {
                        if (response.success && response.applicableCartProducts !== []) {
                            new Notify({
                                status: 'success',
                                title: 'Coupon Applied',
                                text: response.message || 'Coupon successfully applied!',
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

                            $('.checkout-price-section').html(response.priceHtml);
                            if (response.razorpayForm) {
                                $('#payment_section_wrapper').html(response.razorpayForm);
                            }

                            // let applicableCartProducts=JSON.parse(response.applicableCartProducts);
                            let appliedIds = [];
                            for (let curIndex in response.applicableCartProducts) {
                                let item_type = response.applicableCartProducts[curIndex].item_type;
                                let item_id = response.applicableCartProducts[curIndex].item_id;
                                let containerId = `${item_type}Item${item_id}`;
                                appliedIds.push(containerId);
                                $(`#${containerId}`).append(
                                    '<div class="color-green primary-font after-coupon-applied">Coupon Applied !</div>'
                                )
                                let item_coupon_discount = 0;
                                if (response.coupon.discount_type == "flat") {
                                    item_coupon_discount = Math.round(response.totalDiscount / Object.keys(response
                                        .applicableCartProducts).length)
                                    if (item_type === "product") {
                                        let finalprice = response.applicableCartProducts[curIndex].product
                                            .our_price - item_coupon_discount;
                                        $(`#${item_type}${item_id}FinalPrice`).html(`₹${finalprice}`);
                                        $(`#${item_type}${item_id}FinalDiscount`).html(Math.round(((response
                                                .applicableCartProducts[curIndex].product
                                                .product_mrp - finalprice) * 100) / response
                                            .applicableCartProducts[curIndex].product.product_mrp));
                                        $(`#${item_type}${item_id}FinalSavings`).html(`₹${parseFloat(response
                                                .applicableCartProducts[curIndex].product
                                                .product_mrp)-parseFloat(finalprice)}`);
                                    } else if (item_type === "event") {
                                        let finalprice = (response.applicableCartProducts[curIndex].event
                                            .ticket_price - response.applicableCartProducts[curIndex]
                                            .event.discount_amount) - item_coupon_discount;
                                        $(`#${item_type}${item_id}FinalPrice`).html(`₹${finalprice}`);
                                        $(`#${item_type}${item_id}FinalDiscount`).html(Math.round(((response
                                                .applicableCartProducts[curIndex].event
                                                .ticket_price - finalprice) * 100) / response
                                            .applicableCartProducts[curIndex].event.ticket_price));
                                        $(`#${item_type}${item_id}FinalSavings`).html(`₹${parseFloat(response
                                                .applicableCartProducts[curIndex].event
                                                .ticket_price)-parseFloat(finalprice)}`);

                                    }
                                } else if (response.coupon.discount_type == "percentage") {
                                    if (item_type === "product") {
                                        item_coupon_discount = response.applicableCartProducts[curIndex]
                                            .product.our_price * (response.coupon.discount_value / 100);
                                        let finalprice = response.applicableCartProducts[curIndex].product
                                            .our_price - item_coupon_discount;
                                        $(`#${item_type}${item_id}FinalPrice`).html(`₹${finalprice}`);
                                        $(`#${item_type}${item_id}FinalDiscount`).html(Math.round(((response
                                                .applicableCartProducts[curIndex].product
                                                .product_mrp - finalprice) * 100) / response
                                            .applicableCartProducts[curIndex].product.product_mrp));
                                        $(`#${item_type}${item_id}FinalSavings`).html(`₹${parseFloat(response
                                                .applicableCartProducts[curIndex].product
                                                .product_mrp)-parseFloat(finalprice)}`);
                                    } else if (item_type === "event") {
                                        item_coupon_discount = (response.applicableCartProducts[curIndex]
                                            .event.ticket_price - response.applicableCartProducts[
                                                curIndex].event.discount_amount) * (response.coupon
                                            .discount_value / 100);
                                        let finalprice = (response.applicableCartProducts[curIndex].event
                                            .ticket_price - response.applicableCartProducts[curIndex]
                                            .event.discount_amount) - item_coupon_discount;
                                        $(`#${item_type}${item_id}FinalPrice`).html(`₹${finalprice}`);
                                        $(`#${item_type}${item_id}FinalDiscount`).html(Math.round(((response
                                                .applicableCartProducts[curIndex].event
                                                .ticket_price - finalprice) * 100) / response
                                            .applicableCartProducts[curIndex].event.ticket_price));
                                        $(`#${item_type}${item_id}FinalSavings`).html(`₹${parseFloat(response
                                                .applicableCartProducts[curIndex].event
                                                .ticket_price)-parseFloat(finalprice)}`);
                                    }
                                }
                            }
                            $(".all-cart-products").map(function() {
                                if (!appliedIds.includes(this.id)) {
                                    $(`#${this.id}`).append(
                                        '<div class="color-primary primary-font after-coupon-applied">Coupon Not Applied !</div>'
                                    )
                                }
                            });

                        } else {
                            new Notify({
                                status: 'error',
                                title: 'Error',
                                text: response.error || 'Something went wrong!',
                                effect: 'fade',
                                speed: 300,
                                showIcon: true,
                                showCloseButton: true,
                                autoclose: true,
                                autotimeout: 3000,
                                gap: 20,
                                distance: 20,
                                type: 1,
                                position: 'right top'
                            });
                            $('#applyCouponBtn').prop('disabled', false);

                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Something went wrong! Please try again.';

                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        }

                        new Notify({
                            status: 'error',
                            title: 'Error',
                            text: errorMessage,
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 3000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                        $('#applyCouponBtn').prop('disabled', false);
                    }
                });

            }
        }
        const removeCoupon = () => {
            $.ajax({
                url: `/remove-coupon`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    // coupon_code: coupon_code
                },
                success: function(response) {
                    if (response.success) {
                        new Notify({
                            status: 'success',
                            title: 'Coupon Removed',
                            text: response.message || 'Coupon Removed successfully!',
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
                        $('#order_summary_product').html(response.orderSummaryProduct)
                        $('.checkout-price-section').html(response.priceHtml);
                        if (response.razorpayForm) {
                            $('#payment_section_wrapper').html(response.razorpayForm);
                        }
                        $('#couponCode').prop('disabled', false);
                        $('#couponCode').val('');
                        $('.after-coupon-applied').remove()
                    } else {
                        new Notify({
                            status: 'error',
                            title: 'Error',
                            text: response.error || 'Something went wrong!',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 3000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });


                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Something went wrong! Please try again.';

                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    }

                    new Notify({
                        status: 'error',
                        title: 'Error',
                        text: errorMessage,
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 3000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });

                }
            });
        }
    </script>
    @if (isset($allAddress) && $allAddress->count() === 0)
        <script>
            $('.view-more-address').addClass('d-none');
            addressForm();
        </script>
    @endif
@endsection
