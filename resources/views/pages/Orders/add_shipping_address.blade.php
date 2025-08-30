@extends('master-layout')
@section('page-content')
    <style>
        .transform {
            transform: rotate(180deg)
        }

        .down-arrow {
            transition: .5s;
        }

        .pack-img {
            display: none;
        }

        .nao-ch-del {
            padding: 8px 16px;
            margin-right: 20px;
            color: #4c4c4c;
            font-size: 12px;
            font-weight: 400;
            border-radius: 6px;
            border: 1px solid #E3E2E2;
            background: #FFF;
            margin-bottom: 12px;
        }

        .nao-add-ch {
            padding: 4px 6px;
            border-radius: 4px;
            background: #EFEDFF;
            color: #735ae5;
            font-size: 10px;
            font-weight: 500;
            margin-left: 16px;
        }

        .nao-ch-del img {
            margin-right: 4px;
            width: 14px;
            height: 14px;
            margin-left: 4px;
        }

        .nao-ch-del-selected {
            border: 1px solid #735AE5 !important;
        }

        .topul li button {
            width: 92px;
            height: 24px;
            padding: 2px 5px;
            border-radius: 12px !important;
            border: solid .5px #d3d3d3;
            background-color: #fff;
        }

        .topul li button.active {
            width: 92px;
            height: 24px;
            padding: 2px 5px;
            border-radius: 12px !important;
            border: solid .5px #745be7;
            background-color: #e5e0ff;
            color: #745be7;
        }

        .text-blue {
            color: blue;
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Orders</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Add Shipping Address</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row p-3 border-1p bg-white">
                <div class="col-lg-11">
                    <div class="pickup-address ">
                        <h6>Pickup Address</h6>
                        <div class="input-group">
                            <select class="form-select" id="inputGroupSelect02">
                                <option selected="">

                                    <p class="nao-add-1"><span _ class="" style="font-weight: 600">Office</span> |
                                        1124/6255, Sai Complex, 3rd
                                        Lane, ITER College Road Khorda Odisha-751030 </p>

                                </option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>

                        </div>
                    </div>
                </div>
                <div class="col-lg-1 d-flex justify-content-end align-items-center gap-2 pt-4">

                    <img class="cursor-pointer" src="{{ asset('assets/style_image/edit (1).svg') }}" alt=""
                        onclick="editAddress(event,'1')">
                    <p class="mb-0 text-muted">|</p>
                    <img class="cursor-pointer" src="{{ asset('assets/style_image/add-location.svg') }}" alt=""
                        onclick="addAddress(event,'2')">

                </div>
            </div>
            <div class="row p-3   bg-white mt-3">
                <div class="col-12 mb-3">
                    <h6>Delivery Details</h6>
                    <span class="fs-13">Enter the Delivery Details of your buyer for whom you are making this order
                    </span>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Mobile Number</label>
                    <div class="input-group">

                        <span class="input-group-text" id="basic-addon1">+91</span>
                        <input type="number" class="form-control" placeholder="Enter mobile number" aria-label="Username"
                            aria-describedby="basic-addon1" tooltip="number">
                        <div class="invalid-feedback">
                            Please enter your mobile number.
                        </div>

                    </div>

                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Full Name</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="Enter full name" aria-label="Username"
                            aria-describedby="basic-addon1">
                        <div class="invalid-feedback">
                            Please enter your full name.
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Complete Address</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="Enter Buyer's full address"
                            aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Landmark(Optional)</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="Enter any near by landmark"
                            aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Pincode</label>
                    <div class="input-group">

                        <input type="number" class="form-control" placeholder="Enter pincode" aria-label="Username"
                            aria-describedby="basic-addon1">
                        <div class="invalid-feedback">
                            Please enter your Pincode.
                        </div>
                    </div>

                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">City</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="City" aria-label="Username"
                            aria-describedby="basic-addon1">
                        <div class="invalid-feedback">
                            Please enter your city.
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">State</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="State" aria-label="Username"
                            aria-describedby="basic-addon1">
                        <div class="invalid-feedback">
                            Please enter your state.
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Alternate Mobile Number (Optional)
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" id="basic-addon1">+91</span>

                        <input type="text" class="form-control" placeholder="Enter mobile number"
                            aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="mb-1" style="font-size: 11px;">Email Id (Optional)</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="Enter Email address"
                            aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row   p-3" style="background-color: #f3f3f9;">
                        <div class="col-lg-12">
                            <div class="form-check ">
                                <input class="form-check-input billing-details-checkbox" type="checkbox" id="formCheck6"
                                    checked="">
                                <label class="mb-1" style="font-size: 11px;" class="form-check-label "
                                    for="formCheck6">
                                    Billing Details are same as Delivery Details
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">Mobile Number</label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">+91</span>
                                <input type="number" class="form-control" placeholder="Enter mobile number"
                                    aria-label="Username" aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">Full Name</label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="Enter full name"
                                    aria-label="Username" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="col-lg-6 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">Complete Address</label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="Enter Buyer's full address"
                                    aria-label="Username" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">Landmark(Optional)</label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="Enter any near by landmark"
                                    aria-label="Username" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">Pincode</label>
                            <div class="input-group">

                                <input type="number" class="form-control" placeholder="Enter pincode"
                                    aria-label="Username" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">City</label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="City" aria-label="Username"
                                    aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3 billing-address d-none">
                            <label class="mb-1" style="font-size: 11px;">State</label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="State" aria-label="Username"
                                    aria-describedby="basic-addon1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row  p-3  bg-white mt-3">
                <div class="col-lg-12 mb-3">
                    <h5>Product Details
                    </h5>
                </div>
                <div class="col-lg-5">


                    <label class="mb-1" style="font-size: 11px;">Product name</label>
                    <div class="input-group">

                        <input type="text" class="form-control" placeholder="Enter or search your product name"
                            aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="mb-1" style="font-size: 11px;">Unit Price </label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">₹</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label class="mb-1" style="font-size: 11px;">Quantity</label>
                            <div class="input-step w-100 justify-content-between">
                                <button type="button" class="minus material-shadow">–</button>
                                <input type="number" class="product-quantity" value="2" min="0"
                                    max="100" readonly="">
                                <button type="button" class="plus material-shadow">+</button>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="mb-1" style="font-size: 11px;">Product Discount(Optional)</label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">₹</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label class="mb-1" style="font-size: 11px;">Tax Rate(Optional)
                            </label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">%</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-1 mt-4 pt-2">
                    <img class="cursor-pointer" src="{{ asset('assets/style_image/delete.svg') }}" alt="">
                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row">
                        <div class="col-lg-4">
                            <label class="mb-1" style="font-size: 11px;">HSN Code (Optional) <a href="">infoWhy
                                    is it important?</a></label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="Enter product HSN Code"
                                    aria-label="Username" aria-describedby="basic-addon1">

                            </div>
                            <label class="mb-1" style="font-size: 9px;">Don't know your HSN Code?<a href="">
                                    Know Here</a></label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row">
                        <div class="col-lg-2">

                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="+ Add another product"
                                    aria-label="Username" aria-describedby="basic-addon1">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row   p-3" style="background-color: #f3f3f9;">
                        <div class="col-lg-12">


                            <h6 class="show-other-charges cursor-pointer" style="font-size: 11px; font-weight:600;">
                                Billing Details are same as Delivery Details
                            </h6>

                        </div>
                        <div class="col-lg-2 mt-3 other-charges d-none">
                            <label class="mb-1" style="font-size: 11px;">Shipping Charges</label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">₹</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>
                        <div class="col-lg-2 mt-3 other-charges d-none">
                            <label class="mb-1" style="font-size: 11px;">Gift Wrap
                            </label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">₹</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>
                        <div class="col-lg-2 mt-3 other-charges d-none">
                            <label class="mb-1" style="font-size: 11px;">Transaction Charges info
                            </label>
                            <div class="input-group">

                                <span class="input-group-text" id="basic-addon1">₹</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                            </div>
                        </div>
                        <div class="col-lg-2 mt-3 other-charges d-none">
                            <label class="mb-1" style="font-size: 11px;">Total Discount info
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" id="basic-addon1">₹</span>
                                <input type="number" class="form-control" placeholder="0.00" aria-label="Username"
                                    aria-describedby="basic-addon1">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-12 mt-3">
                    <div class="row p-3" style="background-color: #eff5ff;">
                        <div class="col-lg-12 d-flex align-items-center justify-content-between">
                            <p class="mb-1 " style="font-size: 12px">Sub-total for Product</p>
                            <p class="mb-1 " style="font-size: 12px">₹ <span>0</span></p>
                        </div>
                        <div class="col-lg-12 d-flex align-items-center justify-content-between">
                            <p class="mb-1 " style="font-size: 12px">Other Charges</p>
                            <p class="mb-1 " style="font-size: 12px">₹ <span>0</span></p>
                        </div>
                        <div class="col-lg-12 d-flex align-items-center justify-content-between">
                            <p class="mt-1 mb-1" style="font-size: 12px;font-weight:600;">Total Order Value
                            </p>
                            <p class="mt-1 mb-1" style="font-size: 12px;font-weight:600;">₹ <span>0</span></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <p class="text-muted mb-2 mt-1" style="font-size: 10px;">Note: All the Prices/ Charges are inclusive
                        of GST.
                    </p>
                </div>
            </div>
            <div class="row p-3  bg-white mt-3">
                <div class="col-lg-12 mb-3">
                    <h5>Payment Method
                    </h5>
                    <p class=" mb-2 mt-1" style="font-size: 10px;">Select the payment mode, chosen by the buyer for this
                        order.</p>
                </div>
                <div class="col-lg-12">
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="form-check px-2 py-2"
                            style="border:1px solid #9ba9a291;border-radius:3px;width:201px;">
                            <input class="form-check-input ms-1 me-2" type="radio" name="flexRadioDefault"
                                id="flexRadioDefault1">
                            <label class="form-check-label" for="flexRadioDefault1"style="font-size: 10px">
                                Cash on delivery
                            </label>
                            <img class="ms-1 me-3 cursor-pointer" src="{{ asset('assets/style_image/text_info.svg') }}"
                                alt=""
                                title="COD will be remitted to your account as per your selected payment cycle">
                        </div>
                        <div class="form-check px-2 py-2"
                            style="border:1px solid #9ba9a291;border-radius:3px; width:201px;">
                            <input class="form-check-input ms-1 me-2" type="radio" name="flexRadioDefault"
                                id="flexRadioDefault2" checked="">
                            <label class="form-check-label" for="flexRadioDefault2" style="font-size: 10px">
                                Prepaid
                            </label> <img class="ms-1 me-3 cursor-pointer"
                                src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                title="Payment already received from buyer">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row p-3  bg-white mt-3">
                <div class="col-lg-12 mb-3">
                    <div class="row">
                        <div class="col-lg-9">
                            <h5>Package Details
                            </h5>
                            <p class=" mb-2 mt-1" style="font-size: 10px;">Provide the details of the final package that
                                includes
                                all the ordered items packed together.
                            </p>
                        </div>
                        <div class="col-lg-3">
                            <div class="tip d-flex justify-content-start align-items-center gap-2"
                                style="border-radius: 6px;border: 1px solid #BBEEFB;padding: 6px 8px;background: #E6FAFF;margin-left: auto;">
                                <img src="{{ asset('assets/style_image/tips.svg') }}" alt="">
                                <p class="mb-0" style="font-size: 10px"><span>Tip:</span> Add correct values to avoid
                                    weight discrepancy</p>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-2">
                    <label class="mb-1" style="font-size: 11px;">Dead Weight
                        <br>
                        <p class="text-muted mb-0" style="font-size: 9px;">Physical weight of a package</p>
                    </label>
                    <div class="input-group">


                        <input type="text" class="form-control" placeholder="0.00" aria-label="Username"
                            aria-describedby="basic-addon1">
                        <span class="input-group-text" id="basic-addon2">Kg</span>
                    </div>
                    <p class="mb-1 mt-1 text-muted" style="font-size: 9px">Note: Minimum chargeable wt is 0.5 kg</p>
                </div>
                <div class="col-lg-10">
                    <div class="row">
                        <div class="col-lg-7">
                            <label class="mb-1" style="font-size: 11px;">Dead Weight
                                <br>
                                <p class="text-muted mb-0" style="font-size: 9px;">Physical weight of a package</p>
                            </label>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="input-group">


                                        <input type="text" class="form-control" placeholder="Length"
                                            aria-label="Username" aria-describedby="basic-addon1">
                                        <span class="input-group-text" id="basic-addon2">cm</span>
                                    </div>
                                    <p class="mb-1 mt-1 text-muted" style="font-size: 9px">Note: Value should be greater
                                        than
                                        0.50 cm</p>
                                </div>
                                <div class="col-lg-4">
                                    <div class="input-group">


                                        <input type="text" class="form-control" placeholder="Breadth"
                                            aria-label="Username" aria-describedby="basic-addon1">
                                        <span class="input-group-text" id="basic-addon2">cm</span>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="input-group">


                                        <input type="text" class="form-control" placeholder="Height"
                                            aria-label="Username" aria-describedby="basic-addon1">
                                        <span class="input-group-text" id="basic-addon2">cm</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">

                            <label class="mb-3" style="font-size: 11px;">Dead Weight
                                Volumetric Weight <img class="ms-2"
                                    src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                    style="margin-bottom: 2px">
                            </label>
                            <div class="input-group">


                                <input type="text" disabled class="form-control" placeholder="0"
                                    aria-label="Username" aria-describedby="basic-addon1">
                                <span class="input-group-text" id="basic-addon2">kg</span>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="applicable-weight d-flex justify-content-start align-items-center gap-2"
                        style=" margin-top: 20px; border-radius: 6px; border: 1px solid rgba(31, 180, 66, .2); background: #F2FFF5; padding: 10px; }">
                        <img src="{{ asset('assets/style_image/KG_ICON.svg') }}" alt="">
                        <div class="">
                            <p class="fw-600 mb-1" style="font-weight:600;">Applicable Weight:
                                <span style=" color: #1fb442; font-size: 18px; font-weight: bold;">0
                                    <span style="font-size:9px">kg</span>
                                </span>
                            </p>
                            <p class="mb-1" style="font-size: 10px;">Applicable weight is the higher of the dead weight
                                or volumetric weight, used by the courier for freight charges.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-3"style="background-color: #f3f3f9;border-radius:10px;">
                    <div
                        class="pack-like-pro p-3 d-flex justify-content-between align-items-center see-guidelines cursor-pointer">
                        <p class="mb-0" style="font-weight: 600">Pack like a Pro <span style="font-size: 9px">-
                                Guidelines for Packaging and Measuring</span></p>
                        <p class="mb-0 ">See Guidelines <img class=" down-arrow"
                                src="{{ asset('assets/style_image/down-arrow1.svg') }}" alt=""
                                style="width:12px;margin-left:5px;"></p>
                    </div>
                    <div class="pack-img">
                        <img class="w-100" src="{{ asset('assets/style_image/Guidelines.png') }}" alt="">
                    </div>
                </div>
            </div>
            <div class="row p-3  bg-white mt-3">
                <h5>Other Details <img class=" down-arrow" src="{{ asset('assets/style_image/down-arrow1.svg') }}"
                        alt="" style="width:12px;margin-left:5px;">
                </h5>
                <div class="other-details">
                    <label class="mb-3" style="font-size: 11px; font-weight:600;">Mobile Number
                        <span class="text-muted" style="font-size: 9px;font-weight:500">(Your order source)</span>
                        <img src="{{ asset('assets/style_image/text_info.svg') }}" alt="">
                    </label>
                    <div class="d-flex">
                        <button aria-label="renderChannelList" type="button" class="nao-ch-del "><img
                                src="https://sr-cdn-1.shiprocket.in/shiprocket/files/custom.png" alt="custom.png"><span
                                class="nao-ch-name"> CUSTOM</span><!----></button>
                        <button aria-label="renderChannelList" type="button" class="nao-ch-del  "><img
                                src="https://sr-cdn-1.shiprocket.in/shiprocket/files/instagram.svg"
                                alt="instagram.svg"><span class="nao-ch-name">
                                Instagram</span><span class="nao-add-ch "> + Add
                            </span><!----></button>
                        <button aria-label="renderChannelList" type="button" class="nao-ch-del "><img
                                src="https://sr-cdn-1.shiprocket.in/shiprocket/files/facebook.svg"
                                alt="facebook.svg"><span class="nao-ch-name"> Facebook</span><span class="nao-add-ch "> +
                                Add </span><!----></button>
                        <button aria-label="renderChannelList" type="button" class="nao-ch-del "><img
                                src="https://sr-cdn-1.shiprocket.in/shiprocket/files/whatsapp.svg"
                                alt="whatsapp.svg"><span class="nao-ch-name"> WhatsApp</span><span class="nao-add-ch "> +
                                Add </span><!----></button>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="mb-1" style="font-size: 11px;">Order Tag <span class="text-muted"
                                    style="font-size: 9px;">(Optional)</span></label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="Enter full name"
                                    aria-label="Username" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <label class="mb-1" style="font-size: 11px;">
                                Order Id<span class="text-muted" style="font-size: 9px;">(Autogenerated)</span></label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="000000001" aria-label="Username"
                                    aria-describedby="basic-addon1" value="5776907364">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <label class="mb-1" style="font-size: 11px;">Notes <span class="text-muted"
                                    style="font-size: 9px;">(Optional)</span><img class="ms-1 me-3 cursor-pointer"
                                    src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                    title="Use notes to add any additional information or context that may be helpful ."></label>
                            <div class="input-group">

                                <input type="text" class="form-control" placeholder="Notes" aria-label="Username"
                                    aria-describedby="basic-addon1">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-start mt-3">
                        <button type="submit" class="btn btn-primary">Ship Now</button>
                        <button type="submit" class="btn btn-outline-primary material-shadow-none ms-3">Add
                            Order</button>
                    </div>
                </div>
            </div>

        </div>
        <div class="offcanvas offcanvas-end border-0 " tabindex="-1" id="edit-address" aria-modal="true"
            role="dialog" style="width: 75vw">

            <!--end offcanvas-header-->
            <div class="offcanvas-body profile-offcanvas p-4">
                <div class="row p-3 pb-0">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4>Edit Pick Up Address</h4>
                            <img class="cursor-pointer" onclick="removeCanvas()"
                                src="{{ asset('assets/style_image/cross.svg') }}" alt="">
                        </div>

                    </div>
                </div>
                <hr>

                <div class="row px-3 pb-3">
                    <div class="col-lg-2">
                        <h6 class="mb-0">Tag this address <img class="ms-1 cursor-pointer"
                                src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                title="Give your pickup address a short and easy-to-remember name"></h6>
                    </div>
                    <div class="col-lg-9">
                        <ul class="topul d-flex justify-content-start align-items-center gap-3" style="list-style:none;">
                            <li><button type="button" class="btn rounded-3 custom_margin_b active"> Home </button></li>
                            <li><button type="button" class="btn rounded-3 custom_margin_b"> Work </button></li>
                            <li><button type="button" class="btn rounded-3 custom_margin_b"> Warehouse </button></li>
                            <li><button type="button" class="btn rounded-3 custom_margin_b other"> Other </button></li>
                            <li class="d-none"><input type="text" class="form-control " placeholder="Office"
                                    aria-label="Username"
                                    style="border-bottom: 1px solid #bfbfbf;
                                      border-left: navajowhite;
                                      border-right: none;
                                       border-top: none;
                                        }">
                            </li>

                        </ul>
                    </div>
                </div>
                <hr class="mt-0 mb-0">

                <div class="row p-3  bg-white ">
                    <div class="col-12 ">
                        <h6>Contact information for this location</h6>

                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Contact Person</label>
                        <div class="input-group">


                            <input type="text" class="form-control" placeholder="Name of the person to be contacted"
                                aria-label="Username" aria-describedby="basic-addon1" tooltip="number">
                            <div class="invalid-feedback">
                                The name field is required.
                            </div>

                        </div>

                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Contact Number<img
                                class="ms-1 me-3 cursor-pointer" src="{{ asset('assets/style_image/text_info.svg') }}"
                                alt=""
                                title="Please include the phone number of the person who will be present at this location"></label>
                        <div class="input-group">

                            <input type="number" class="form-control" placeholder="Enter 10 digit mobile number"
                                aria-label="Username" aria-describedby="basic-addon1">
                            <div class="invalid-feedback">
                                The phone field is required.
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Email Address</label>
                        <div class="input-group">

                            <input type="email" class="form-control" placeholder="i.e acd@gmail.com"
                                aria-label="Username" aria-describedby="basic-addon1">
                            <div class="invalid-feedback">
                                The phone field is required.
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Alternate Phone No.(Optional)
                            <img class="ms-1 me-3 cursor-pointer" src="{{ asset('assets/style_image/text_info.svg') }}"
                                alt=""
                                title="Please enter a alternative phone number where a pick up executive can call you if the above number is not reachable .">
                        </label>
                        <div class="input-group">

                            <input type="number" class="form-control" placeholder="Enter 10 digit mobile number"
                                aria-label="Username" aria-describedby="basic-addon1">
                        </div>
                    </div>

                </div>
                <div class="row p-3  bg-white ">
                    <div class="col-12 mb-3">
                        <h6>How can the delivery person reach the address?</h6>

                    </div>
                    <div class="col-lg-6 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Complete address</label>
                        <div class="input-group">


                            <input type="text" class="form-control"
                                placeholder="House/Floor No, Building Name or Street, Locality" aria-label="Username"
                                aria-describedby="basic-addon1" tooltip="number">
                            <div class="invalid-feedback">
                                The address field is required.
                            </div>

                        </div>

                    </div>
                    <div class="col-lg-6 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Landmark</label>
                        <div class="input-group">

                            <input type="text" class="form-control"
                                placeholder="Any near by post office, market, hospital as the landmark"
                                aria-label="Username" aria-describedby="basic-addon1">

                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Pincode</label>
                        <div class="input-group">

                            <input type="number" class="form-control" placeholder="Add Pincode" aria-label="Username"
                                aria-describedby="basic-addon1">
                            <div class="invalid-feedback">
                                The pincode field is required.
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">City
                        </label>
                        <div class="input-group">

                            <input type="text" class="form-control" placeholder="City" aria-label="Username"
                                aria-describedby="basic-addon1">
                            <div class="invalid-feedback">
                                The city field is required.
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">State
                        </label>
                        <div class="input-group">

                            <input type="text" class="form-control" placeholder="State" aria-label="Username"
                                aria-describedby="basic-addon1">
                            <div class="invalid-feedback">
                                State field is required.

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <label class="mb-1" style="font-size: 11px;">Country
                        </label>
                        <div class="input-group">

                            <input type="text" disabled class="form-control" readonly value="India"
                                placeholder="Country" aria-label="Username" aria-describedby="basic-addon1">

                        </div>
                    </div>

                </div>
                <div class="row p-3">
                    <div class="col-lg-12">
                        <p class="mb-0 text-blue rto-address-suppler cursor-pointer" style="font-size: 11px">+ Add RTO
                            Address and Supplier <img class="down-arrow "
                                src="http://127.0.0.1:8000/assets/style_image/down-arrow1.svg" alt=""
                                style="width:9px;margin-left:5px;"></p>
                    </div>
                    <div class="col-lg-12 mt-3 rto-info d-none">
                        <div class="row">
                            <div class="col-lg-4">
                                <label class="mb-1" style="font-size: 11px;">Add Supplier</label>


                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck1">
                                    <label class="form-check-label" for="formCheck1">
                                        Add this address as supplier/vendor address
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-8 supplier-details d-none">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label class="mb-1" style="font-size: 11px;">Supplier/Vendor's Name</label>
                                        <div class="input-group">


                                            <input type="text" class="form-control" placeholder=""
                                                aria-label="Username" aria-describedby="basic-addon1" tooltip="number">


                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="mb-1" style="font-size: 11px;">Supplier/Vendor's GSTIN</label>
                                        <div class="input-group">


                                            <input type="text" class="form-control" placeholder=""
                                                aria-label="Username" aria-describedby="basic-addon1" tooltip="number">


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-12 mt-3 rto-info d-none">
                        <div class="row">
                            <div class="col-lg-4">
                                <label class="mb-1" style="font-size: 11px;">Add RTO Address </label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="formCheck2">
                                    <label class="form-check-label" for="formCheck2">
                                        Use a different RTO address
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-8 rto-address d-none">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label class="mb-1" style="font-size: 11px;">Select Address</label>
                                        <div class="input-group">


                                            <select class="form-select mb-1" aria-label="Default select example">
                                                <option selected="">Select Address </option>
                                                <option value="1">Declined Payment</option>
                                                <option value="2">Delivery Error</option>
                                                <option value="3">Wrong Amount</option>
                                            </select>


                                        </div>
                                        <p class="mb-1 mt-1 text-muted" style="font-size: 9px">Note: Minimum chargeable wt
                                            is 0.5 kg</p>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-outline-primary material-shadow-none ">Cancel</button>
                            <button type="submit" class="btn btn-primary ms-3">Verify and Save Address </button>
                        </div>
                    </div>
                </div>
            </div>
            <!--end offcanvas-body-->
            
        </div>
        <div class="offcanvas offcanvas-end border-0 " tabindex="-1" id="add-address" aria-modal="true" role="dialog"
            style="width: 75vw">

            <!--end offcanvas-header-->
            <div class="offcanvas-body profile-offcanvas p-0">

                <div class="offcanvas-body profile-offcanvas p-4">
                    <div class="row p-3 pb-0">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4>Edit Pick Up Address</h4>
                                <img class="cursor-pointer" onclick="removeCanvas()"
                                    src="{{ asset('assets/style_image/cross.svg') }}" alt="">
                            </div>
    
                        </div>
                    </div>
                    <hr>
    
                    <div class="row px-3 pb-3">
                        <div class="col-lg-2">
                            <h6 class="mb-0">Tag this address <img class="ms-1  cursor-pointer"
                                    src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                    title="Give your pickup address a short and easy-to-remember name"></h6>
                        </div>
                        <div class="col-lg-9">
                            <ul class="topul d-flex justify-content-start align-items-center gap-3" style="list-style:none;">
                                <li><button type="button" class="btn rounded-3 custom_margin_b active"> Home </button></li>
                                <li><button type="button" class="btn rounded-3 custom_margin_b"> Work </button></li>
                                <li><button type="button" class="btn rounded-3 custom_margin_b"> Warehouse </button></li>
                                <li><button type="button" class="btn rounded-3 custom_margin_b other"> Other </button></li>
                                <li class="d-none"><input type="text" class="form-control " placeholder="Office"
                                        aria-label="Username"
                                        style="border-bottom: 1px solid #bfbfbf;
                                          border-left: navajowhite;
                                          border-right: none;
                                           border-top: none;
                                            }">
                                </li>
    
                            </ul>
                        </div>
                    </div>
                    <hr class="mt-0 mb-0">
    
                    <div class="row p-3  bg-white ">
                        <div class="col-12 ">
                            <h6>Contact information for this location</h6>
    
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Contact Person</label>
                            <div class="input-group">
    
    
                                <input type="text" class="form-control" placeholder="Name of the person to be contacted"
                                    aria-label="Username" aria-describedby="basic-addon1" tooltip="number">
                                <div class="invalid-feedback">
                                    The name field is required.
                                </div>
    
                            </div>
    
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Contact Number<img
                                    class="ms-1 me-3 cursor-pointer" src="{{ asset('assets/style_image/text_info.svg') }}"
                                    alt=""
                                    title="Please include the phone number of the person who will be present at this location"></label>
                            <div class="input-group">
    
                                <input type="number" class="form-control" placeholder="Enter 10 digit mobile number"
                                    aria-label="Username" aria-describedby="basic-addon1">
                                <div class="invalid-feedback">
                                    The phone field is required.
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Email Address</label>
                            <div class="input-group">
    
                                <input type="email" class="form-control" placeholder="i.e acd@gmail.com"
                                    aria-label="Username" aria-describedby="basic-addon1">
                                <div class="invalid-feedback">
                                    The phone field is required.
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Alternate Phone No.(Optional)
                                <img class="ms-1 me-3 cursor-pointer" src="{{ asset('assets/style_image/text_info.svg') }}"
                                    alt=""
                                    title="Please enter a alternative phone number where a pick up executive can call you if the above number is not reachable .">
                            </label>
                            <div class="input-group">
    
                                <input type="number" class="form-control" placeholder="Enter 10 digit mobile number"
                                    aria-label="Username" aria-describedby="basic-addon1">
                            </div>
                        </div>
    
                    </div>
                    <div class="row p-3  bg-white ">
                        <div class="col-12 mb-3">
                            <h6>How can the delivery person reach the address?</h6>
    
                        </div>
                        <div class="col-lg-6 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Complete address</label>
                            <div class="input-group">
    
    
                                <input type="text" class="form-control"
                                    placeholder="House/Floor No, Building Name or Street, Locality" aria-label="Username"
                                    aria-describedby="basic-addon1" tooltip="number">
                                <div class="invalid-feedback">
                                    The address field is required.
                                </div>
    
                            </div>
    
                        </div>
                        <div class="col-lg-6 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Landmark</label>
                            <div class="input-group">
    
                                <input type="text" class="form-control"
                                    placeholder="Any near by post office, market, hospital as the landmark"
                                    aria-label="Username" aria-describedby="basic-addon1">
    
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Pincode</label>
                            <div class="input-group">
    
                                <input type="number" class="form-control" placeholder="Add Pincode" aria-label="Username"
                                    aria-describedby="basic-addon1">
                                <div class="invalid-feedback">
                                    The pincode field is required.
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">City
                            </label>
                            <div class="input-group">
    
                                <input type="text" class="form-control" placeholder="City" aria-label="Username"
                                    aria-describedby="basic-addon1">
                                <div class="invalid-feedback">
                                    The city field is required.
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">State
                            </label>
                            <div class="input-group">
    
                                <input type="text" class="form-control" placeholder="State" aria-label="Username"
                                    aria-describedby="basic-addon1">
                                <div class="invalid-feedback">
                                    State field is required.
    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-3">
                            <label class="mb-1" style="font-size: 11px;">Country
                            </label>
                            <div class="input-group">
    
                                <input type="text" disabled class="form-control" readonly value="India"
                                    placeholder="Country" aria-label="Username" aria-describedby="basic-addon1">
    
                            </div>
                        </div>
    
                    </div>
                    <div class="row p-3">
                        <div class="col-lg-12">
                            <p class="mb-0 text-blue rto-address-suppler cursor-pointer" style="font-size: 11px">+ Add RTO
                                Address and Supplier <img class="down-arrow "
                                    src="http://127.0.0.1:8000/assets/style_image/down-arrow1.svg" alt=""
                                    style="width:9px;margin-left:5px;"></p>
                        </div>
                        <div class="col-lg-12 mt-3 rto-info d-none">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label class="mb-1" style="font-size: 11px;">Add Supplier</label>
    
    
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="formCheck1">
                                        <label class="form-check-label" for="formCheck1">
                                            Add this address as supplier/vendor address
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-8 supplier-details d-none">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label class="mb-1" style="font-size: 11px;">Supplier/Vendor's Name</label>
                                            <div class="input-group">
    
    
                                                <input type="text" class="form-control" placeholder=""
                                                    aria-label="Username" aria-describedby="basic-addon1" tooltip="number">
    
    
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="mb-1" style="font-size: 11px;">Supplier/Vendor's GSTIN</label>
                                            <div class="input-group">
    
    
                                                <input type="text" class="form-control" placeholder=""
                                                    aria-label="Username" aria-describedby="basic-addon1" tooltip="number">
    
    
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
    
                        </div>
                        <div class="col-lg-12 mt-3 rto-info d-none">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label class="mb-1" style="font-size: 11px;">Add RTO Address </label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="formCheck2">
                                        <label class="form-check-label" for="formCheck2">
                                            Use a different RTO address
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-8 rto-address d-none">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label class="mb-1" style="font-size: 11px;">Select Address</label>
                                            <div class="input-group">
    
    
                                                <select class="form-select mb-1" aria-label="Default select example">
                                                    <option selected="">Select Address </option>
                                                    <option value="1">Declined Payment</option>
                                                    <option value="2">Delivery Error</option>
                                                    <option value="3">Wrong Amount</option>
                                                </select>
    
    
                                            </div>
                                            <p class="mb-1 mt-1 text-muted" style="font-size: 9px">Note: Minimum chargeable wt
                                                is 0.5 kg</p>
                                        </div>
    
                                    </div>
                                </div>
                            </div>
    
    
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-outline-primary material-shadow-none ">Cancel</button>
                                <button type="submit" class="btn btn-primary ms-3">Verify and Save Address </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end offcanvas-body-->
           
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {


            // Open the upload modal
            $('.billing-details-checkbox').on('click', function() {
                $('.billing-address').toggleClass('d-none');
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            // Open the upload modal
            $('#formCheck1').on('click', function() {
                $('.supplier-details').toggleClass('d-none');
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            // Open the upload modal
            $('#formCheck2').on('click', function() {
                $('.rto-address').toggleClass('d-none');
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            // Open the upload modal
            $('.rto-address-suppler').on('click', function() {
                $('.rto-info').toggleClass('d-none');
                $('.down-arrow').toggleClass('transform');

            });
        });
    </script>
    <script>
        $(document).ready(function() {


            // Open the upload modal
            $('.show-other-charges').on('click', function() {
                $('.other-charges').toggleClass('d-none');
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            // Open the upload modal
            $('.see-guidelines').on('click', function() {
                $('.down-arrow').toggleClass('transform');
                $(".pack-img").slideToggle("slow");
            });
        });
    </script>
    <script>
        function removeCanvas() {
            e.preventDefault();
            $("#edit-address").offcanvas('hide');
            $('.mdi-modal').hide();
        }
    </script>
    <script>
        $(document).ready(function() {
            $(".nao-ch-del").click(function() {
                // Remove class from all buttons
                $(".nao-ch-del").removeClass("nao-ch-del-selected");

                // Add class to the clicked button
                $(this).addClass("nao-ch-del-selected");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll(".topul button");
            const inputListItem = document.querySelector(".topul li.d-none");

            buttons.forEach(button => {
                button.addEventListener("click", function() {
                    // Remove 'active' class from all buttons
                    buttons.forEach(btn => btn.classList.remove("active"));

                    // Add 'active' class to the clicked button
                    this.classList.add("active");

                    // Toggle input visibility if 'Other' is selected
                    if (this.classList.contains("other")) {
                        inputListItem.classList.remove("d-none");
                    } else {
                        inputListItem.classList.add("d-none");
                    }
                });
            });
        });
    </script>
    <script>
        function editAddress(e, category_id) {
            e.preventDefault();
            $("#edit-address").offcanvas('show');
            $('.mdi-modal').show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/get-category-details/" + category_id,
                success: function(response) {
                    $('#category_offcanvas_name').text(response.category.category_name);
                    if (response.category.category_thumbnail == null || response.category.category_thumbnail ==
                        "") {
                        $("#team_cover").attr('src', '/assets/images/ecom_banner.jpg');
                        $('#category_offcanvas_logo').addClass('bg-info');
                        $('#category_offcanvas_logo').removeClass('bg-danger');
                        $("#category_offcanvas_logo").html(
                            `<h2 class="text-primary mb-0">${getInitials(response.category.category_name)}</h2>`
                        );
                    } else {
                        $("#category_offcanvas_logo").html(
                            `<img class="avatar-lg img-thumbnail rounded-circle mx-auto" src="/assets/category_image_thumbnails/${response.category.category_thumbnail}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/images/no_company.jpg') }}';">`
                        );
                    }
                    $('#website_top_link,#redirect_slug').attr('href',
                        '{{ productAdminInfo()['primary_domain'] }}' + "/category/" +
                        response.category.category_slug);
                    $('#name_sub_website').text('{{ productAdminInfo()['primary_domain'] }}' + '/category/' +
                        response.category
                        .category_slug);
                    $('#offcanvas_total_product').text(response.total_product + " Products");
                    // $('#offcanvas_total_earning').text("₹ " + response.total_product + " Earnings");
                    // $('#offcanvas_total_reviews').text(response.total_product + " Reviews");
                    if (response.category.category_parant_id == 0) {
                        $('#dyn_parent_cat_id').addClass('d-none');
                        $('#offcanvas_parent_category').text("");
                    } else {
                        $('#dyn_parent_cat_id').removeClass('d-none');
                        $('#offcanvas_parent_category').text(response.category.category_parant_id);

                    }
                    if (response.category.is_visible == "Yes") {
                        $('#offcanvas_visibilty').text("Public");
                    } else {
                        $('#offcanvas_visibilty').text("Hidden");
                    }
                    $("#about_category").html(response.category.category_description);
                    $('#offcanvas_status').text(response.category.category_status);
                    $('#offcanvas_publish_date').text(response.category.category_publish_date);
                    $('#offcanvas_page_title').text(response.category.category_page_title);
                    $('#offcanvas_meta_keywords').text(response.category.category_meta_keywords);
                    $('#meta_description').text(response.category.category_meta_desc);
                    $('#category_history').empty();
                    $.each(response.category_history, function(indexInArray, data) {
                        $('#category_history').append(`<div class="accordion-item border-0">
                                <div class="accordion-header" id="headingOne${data.activity_log_id}">
                                    <a class="accordion-button p-2 shadow-none collapsed" data-bs-toggle="collapse"
                                        href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 avatar-xs">
                                                <div class="avatar-title bg-info rounded-circle">
                                                    <i class="ri-save-2-line"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="fs-12 mb-0 fw-semibold text-muted">${data.activity_type}</h6>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div id="collapseOne" class="accordion-collapse " aria-labelledby="headingOne${data.activity_log_id}"
                                    data-bs-parent="#accordionExample" style="">
                                    <div class="accordion-body ms-2 ps-5 pt-0">
                                        <h6 class="mb-1 text-muted">${data.activity_notes} by ${data.user_name}</h6>
                                        <p class="text-muted">${moment(data.date,'YYYY-MM-DD').format('D MMM YYYY')} - ${data.time}</p>
                                    </div>
                                </div>
                            </div>`);
                    });
                    setTimeout(() => {
                        $('.mdi-modal').hide();
                    }, 500);
                }
            });
        }
    </script>
    <script>
        function addAddress(e, category_id) {
            e.preventDefault();
            $("#add-address").offcanvas('show');
            $('.mdi-modal').show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/get-category-details/" + category_id,
                success: function(response) {
                    $('#category_offcanvas_name').text(response.category.category_name);
                    if (response.category.category_thumbnail == null || response.category.category_thumbnail ==
                        "") {
                        $("#team_cover").attr('src', '/assets/images/ecom_banner.jpg');
                        $('#category_offcanvas_logo').addClass('bg-info');
                        $('#category_offcanvas_logo').removeClass('bg-danger');
                        $("#category_offcanvas_logo").html(
                            `<h2 class="text-primary mb-0">${getInitials(response.category.category_name)}</h2>`
                        );
                    } else {
                        $("#category_offcanvas_logo").html(
                            `<img class="avatar-lg img-thumbnail rounded-circle mx-auto" src="/assets/category_image_thumbnails/${response.category.category_thumbnail}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/images/no_company.jpg') }}';">`
                        );
                    }
                    $('#website_top_link,#redirect_slug').attr('href',
                        '{{ productAdminInfo()['primary_domain'] }}' + "/category/" +
                        response.category.category_slug);
                    $('#name_sub_website').text('{{ productAdminInfo()['primary_domain'] }}' + '/category/' +
                        response.category
                        .category_slug);
                    $('#offcanvas_total_product').text(response.total_product + " Products");
                    // $('#offcanvas_total_earning').text("₹ " + response.total_product + " Earnings");
                    // $('#offcanvas_total_reviews').text(response.total_product + " Reviews");
                    if (response.category.category_parant_id == 0) {
                        $('#dyn_parent_cat_id').addClass('d-none');
                        $('#offcanvas_parent_category').text("");
                    } else {
                        $('#dyn_parent_cat_id').removeClass('d-none');
                        $('#offcanvas_parent_category').text(response.category.category_parant_id);

                    }
                    if (response.category.is_visible == "Yes") {
                        $('#offcanvas_visibilty').text("Public");
                    } else {
                        $('#offcanvas_visibilty').text("Hidden");
                    }
                    $("#about_category").html(response.category.category_description);
                    $('#offcanvas_status').text(response.category.category_status);
                    $('#offcanvas_publish_date').text(response.category.category_publish_date);
                    $('#offcanvas_page_title').text(response.category.category_page_title);
                    $('#offcanvas_meta_keywords').text(response.category.category_meta_keywords);
                    $('#meta_description').text(response.category.category_meta_desc);
                    $('#category_history').empty();
                    $.each(response.category_history, function(indexInArray, data) {
                        $('#category_history').append(`<div class="accordion-item border-0">
                                   <div class="accordion-header" id="headingOne${data.activity_log_id}">
                                       <a class="accordion-button p-2 shadow-none collapsed" data-bs-toggle="collapse"
                                           href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                           <div class="d-flex align-items-center">
                                               <div class="flex-shrink-0 avatar-xs">
                                                   <div class="avatar-title bg-info rounded-circle">
                                                       <i class="ri-save-2-line"></i>
                                                   </div>
                                               </div>
                                               <div class="flex-grow-1 ms-3">
                                                   <h6 class="fs-12 mb-0 fw-semibold text-muted">${data.activity_type}</h6>
                                               </div>
                                           </div>
                                       </a>
                                   </div>
                                   <div id="collapseOne" class="accordion-collapse " aria-labelledby="headingOne${data.activity_log_id}"
                                       data-bs-parent="#accordionExample" style="">
                                       <div class="accordion-body ms-2 ps-5 pt-0">
                                           <h6 class="mb-1 text-muted">${data.activity_notes} by ${data.user_name}</h6>
                                           <p class="text-muted">${moment(data.date,'YYYY-MM-DD').format('D MMM YYYY')} - ${data.time}</p>
                                       </div>
                                   </div>
                               </div>`);
                    });
                    setTimeout(() => {
                        $('.mdi-modal').hide();
                    }, 500);
                }
            });
        }
    </script>
@endsection
