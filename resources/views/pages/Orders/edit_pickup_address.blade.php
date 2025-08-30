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
                        <h4 class="mb-sm-0">Edit PickUp Address</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('manage_pickup_address') }}">Manage PickUp
                                        Address</a></li>
                                <li class="breadcrumb-item active">Edit PickUp Address</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <form action="#" method="POST" id="editPickUpForm" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        @php
                            // dd($add);
                        @endphp
                        <input type="hidden" name="edit_pickup_add_id" value="{{ Crypt::encryptString($add->pickup_id) }}"
                            hidden>
                        <div class="bg-white">
                            <div class="row  p-3 ">
                                <div class="col-lg-2">
                                    <h6 class="mb-0">Tag this address <img class="ms-1  cursor-pointer"
                                            src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                            title="Give your pickup address a short and easy-to-remember name"></h6>
                                </div>
                                <div class="col-lg-9">
                                    <ul class="topul d-flex justify-content-start align-items-center gap-3"
                                        style="list-style:none;">
                                        <li>
                                            <button type="button"
                                                class="btn rounded-3 custom_margin_b @if ($add->pickup_add_type === 'Home') active @endif">
                                                Home
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button"
                                                class="btn rounded-3 custom_margin_b @if ($add->pickup_add_type === 'Work') active @endif">
                                                Work
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button"
                                                class="btn rounded-3 custom_margin_b @if ($add->pickup_add_type === 'Warehouse') active @endif">
                                                Warehouse
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button"
                                                class="btn rounded-3 custom_margin_b @if (!in_array($add->pickup_add_type, ['Home', 'Work', 'Warehouse'])) active @endif other">
                                                Other
                                            </button>
                                        </li>
                                        <li class="@if (in_array($add->pickup_add_type, ['Home', 'Work', 'Warehouse'])) d-none @endif">
                                            <input type="text" class="form-control py-0" placeholder="Save address as"
                                                value="office" aria-label="Username"
                                                style="border-bottom: 1px solid #bfbfbf;
                                                      border-left: navajowhite;
                                                      border-right: none;
                                                      border-top: none;
                                                      background-color:transparent;">
                                        </li>


                                    </ul>
                                    <input type="hidden" name="address_type" id="address_type"
                                        value="{{ $add->pickup_add_type }}">
                                </div>
                            </div>
                        </div>
                        <div class="bg-white">
                            <div class="row p-3   mt-3">
                                <div class="col-12 ">
                                    <h6>Contact information for this location</h6>

                                </div>
                                <div class="col-lg-6 mt-3">
                                    <label class="mb-1" style="font-size: 11px;">Contact Person</label>
                                    <div class="input-group">


                                        <input type="text" class="form-control"
                                            placeholder="Name of the person to be contacted" aria-label="Username"
                                            aria-describedby="basic-addon1" tooltip="number" id="contact_person_name"
                                            name="contact_person_name" value="{{ $add->pcperson_name }}">
                                        <div class="invalid-feedback">
                                            The name field is required.
                                        </div>

                                    </div>

                                </div>
                                <div class="col-lg-6 mt-3">
                                    <label class="mb-1" style="font-size: 11px;">Contact Number<img
                                            class="ms-1 me-3 cursor-pointer"
                                            src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                            title="Please include the phone number of the person who will be present at this location"></label>
                                    <div class="input-group">

                                        <input type="number" class="form-control"
                                            placeholder="Enter 10 digit mobile number" aria-label="Username"
                                            aria-describedby="basic-addon1" id="phn_number"
                                            value="{{ $add->pcperson_number }}" name="contact_person_phn_number"
                                            onkeypress="return isNumberKey(event)">
                                        <div class="invalid-feedback">
                                            The phone field is required.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mt-3">
                                    <label class="mb-1" style="font-size: 11px;">Email Address</label>
                                    <div class="input-group">

                                        <input type="email" class="form-control" placeholder="i.e acd@gmail.com"
                                            aria-label="Username" aria-describedby="basic-addon1"
                                            value="{{ $add->pcperson_email }}" id="contact_person_email"
                                            name="contact_person_email">
                                        <div class="invalid-feedback">
                                            The phone field is required.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mt-3">
                                    <label class="mb-1" style="font-size: 11px;">Alternate Phone No.(Optional)
                                        <img class="ms-1 me-3 cursor-pointer"
                                            src="{{ asset('assets/style_image/text_info.svg') }}" alt=""
                                            title="Please enter a alternative phone number where a pick up executive can call you if the above number is not reachable .">
                                    </label>
                                    <div class="input-group">

                                        <input type="number" class="form-control"
                                            placeholder="Enter 10 digit mobile number" aria-label="Username"
                                            aria-describedby="basic-addon1" id="alt_number"
                                            value="{{ $add->pcperson_alt_number }}" name="alt_number"
                                            onkeypress="return isNumberKey(event)">
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="bg-white">
                            <div class="row p-3   mt-3">
                                <div class="col-12 mb-3">
                                    <h6>How can the delivery person reach the address?</h6>

                                </div>
                                <div class="col-lg-12 ">
                                    <label class="mb-1" style="font-size: 11px;">Complete address</label>
                                    <div class="input-group">


                                        <textarea type="text" class="form-control" placeholder="House/Floor No, Building Name or Street, Locality"
                                            aria-label="Username" aria-describedby="basic-addon1" tooltip="number" id="cmpt_address" name="cmpt_address">{{ $add->pcmp_address }}</textarea>
                                        <div class="invalid-feedback">
                                            The address field is required.
                                        </div>

                                    </div>

                                </div>
                                <div class="col-lg-12 mt-3 ">
                                    <label class="mb-1" style="font-size: 11px;">Landmark</label>
                                    <div class="input-group">

                                        <input type="text" class="form-control"
                                            placeholder="Any near by post office, market, hospital as the landmark"
                                            aria-label="Username" aria-describedby="basic-addon1"
                                            value="{{ $add->pcmp_landmark }}" id="landmark_address"
                                            name="landmark_address">

                                    </div>
                                </div>
                                <div class="col-lg-4 mt-3">
                                    <label class="mb-1" style="font-size: 11px;">Pincode</label>
                                    <div class="input-group">

                                        <input type="number" class="form-control" placeholder="Add Pincode"
                                            aria-label="Username" aria-describedby="basic-addon1"
                                            value="{{ $add->pickup_pincode }}" id="pincode" name="pincode">
                                        <div class="invalid-feedback">
                                            The pincode field is required.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="row">
                                        <div class="col-lg-4 mt-3">
                                            <label class="mb-1" style="font-size: 11px;">City
                                            </label>
                                            <div class="input-group">

                                                <input type="text" class="form-control" placeholder="City"
                                                    aria-label="Username" aria-describedby="basic-addon1"
                                                    value="{{ $add->pickup_city }}" id="city" name="city">
                                                <div class="invalid-feedback">
                                                    The city field is required.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 mt-3">
                                            <label class="mb-1" style="font-size: 11px;">State
                                            </label>
                                            <div class="input-group">

                                                <input type="text" class="form-control" placeholder="State"
                                                    aria-label="Username" aria-describedby="basic-addon1"
                                                    value="{{ $add->pickup_state }}" id="state" name="state">
                                                <div class="invalid-feedback">
                                                    State field is required.

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 mt-3">
                                            <label class="mb-1" style="font-size: 11px;">Country
                                            </label>
                                            <div class="input-group">

                                                <input type="text" class="form-control" value="India"
                                                    placeholder="Country" aria-label="Username"
                                                    aria-describedby="basic-addon1" value="{{ $add->pickup_country }}"
                                                    id="country" name="country">

                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="bg-white">
                            <div class="row p-3 mt-3">
                                <div class="col-lg-12">
                                    <p class="mb-0 text-blue rto-address-suppler cursor-pointer" style="font-size: 11px">+
                                        Add RTO
                                        Address and Supplier <img class="down-arrow "
                                            src="{{ asset('assets/style_image/down-arrow1.svg') }}" alt=""
                                            style="width:9px;margin-left:5px;"></p>
                                </div>
                                <div class="col-lg-12 mt-3 rto-info @if ($add->pickup_add_supplier !== 'True') d-none @endif">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label class="mb-1" style="font-size: 11px;">Add Supplier</label>


                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="formCheck1"
                                                    @if ($add->pickup_add_supplier === 'True') checked @endif>
                                                <label class="form-check-label" for="formCheck1"
                                                    style="font-size: 10px;">
                                                    Add this address as supplier/vendor address
                                                </label>
                                            </div>
                                        </div>
                                        <div
                                            class="col-lg-6 col-md-8 supplier-details  @if ($add->pickup_add_supplier !== 'True') d-none @endif">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label class="mb-1" style="font-size: 11px;">Supplier/Vendor's
                                                        Name</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder=""
                                                            aria-label="Username"
                                                            value="{{ $add->pickup_supplier_name }}"
                                                            aria-describedby="basic-addon1" tooltip="number"
                                                            id="vendor-name" name="vendor_name">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label class="mb-1" style="font-size: 11px;">Supplier/Vendor's
                                                        GSTIN</label>
                                                    <div class="input-group">


                                                        <input type="text" class="form-control" placeholder=""
                                                            aria-label="Username"
                                                            value="{{ $add->pickup_supplier_gstin }}"aria-describedby="basic-addon1"
                                                            tooltip="number" name="vendor_gstin" id="gstin">


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-12 mt-3 rto-info @if ($add->pickup_add_rto_add !== 'True') d-none @endif">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label class="mb-1" style="font-size: 11px;">Add RTO Address </label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="formCheck2"
                                                    @if ($add->pickup_add_rto_add === 'True') checked @endif>
                                                <label class="form-check-label" for="formCheck2"
                                                    style="font-size: 10px;">
                                                    Use a different RTO address
                                                </label>
                                            </div>
                                        </div>
                                        <div
                                            class="col-lg-6 col-md-8 rto-address @if ($add->pickup_add_rto_add !== 'True') d-none @endif">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label class="mb-1" style="font-size: 11px;">Select Address</label>
                                                    <div class="input-group">
                                                        <select class="form-select mb-1" id="rto_address_id"
                                                            name="rto_address_id" aria-label="Default select example">
                                                            <option value="0" name="selected_Rto_address">
                                                                Select Address </option>
                                                            @php
                                                                $get_all_rto_address = get_all_rto_address();
                                                            @endphp
                                                            @forelse ($get_all_rto_address as $adds)
                                                                <option
                                                                    value="{{ $adds->pickup_id }} {{ $add->pickup_rto_add_id }}"
                                                                    {{ $add->pickup_rto_add_id == $adds->pickup_id ? 'selected' : '' }}>
                                                                    {{ $adds->pcmp_address }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <p class="mb-1 mt-1 text-muted" style="font-size: 9px">Note: Minimum
                                                        chargeable wt
                                                        is 0.5 kg</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="text-end mt-3">
                                        <button type="button"
                                            class="btn btn-outline-primary material-shadow-none "id="cancelBtn">Cancel</button>
                                        <button type="button" id="updateBtn" class="btn btn-primary ms-3">Verify and
                                            Update Address
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Category Definition:</b><br>
                            Begin by clearly defining the proposed category. Specify the types of products that
                            should fall
                            under this category, ensuring clarity and consistency. This step is crucial for
                            maintaining a
                            well-organized and user-friendly platform.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Categorization:</b><br>
                            Please review your current product listings and identify those that belong to the newly
                            proposed
                            category. Ensure that each product is appropriately tagged and categorized. If any new
                            products
                            are being added to accommodate the category, provide detailed information, including
                            product
                            names, descriptions, prices, and images.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Consider the specific attributes and filters that will enhance the search and browsing
                            experience for customers within the new category. This could include size, color, brand,
                            or any
                            other relevant specifications. Providing this information ensures that customers can
                            easily find
                            and compare products within the category.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Before the category goes live, we encourage you to thoroughly test the functionality and
                            appearance of your products within the new category. Additionally, feel free to provide
                            any
                            feedback or suggestions based on your experience. Your insights are valuable in ensuring
                            a
                            smooth and successful integration.
                        </p>

                    </div>
            </form>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#formCheck1').on('click', function() {
                $('.supplier-details').toggleClass('d-none');
                if (!$(this).is(':checked')) {
                    $('#vendor-name, #gstin').val(''); 
                }
            });

            $('#formCheck2').on('click', function() {
                $('.rto-address').toggleClass('d-none');
                if (!$(this).is(':checked')) {
                    $('#rto_address_id').val(0); 
                }
            });

            $('.rto-address-suppler').on('click', function() {
                $('.rto-info').toggleClass('d-none');
                $('.down-arrow').toggleClass('transform');
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll(".topul button");
            const inputListItem = document.querySelector(".topul li.d-none");
            const addressTypeInput = document.getElementById("address_type");
            const otherInput = inputListItem.querySelector("input");

            buttons.forEach(button => {
                button.addEventListener("click", function() {
                    buttons.forEach(btn => btn.classList.remove("active"));
                    this.classList.add("active");

                    if (this.classList.contains("other")) {
                        inputListItem.classList.remove("d-none");
                        otherInput.value = "";
                        otherInput.focus();
                        addressTypeInput.value = "";
                    } else {
                        inputListItem.classList.add("d-none");
                        addressTypeInput.value = this.innerText.trim();
                    }
                });
            });
            otherInput.addEventListener("input", function() {
                addressTypeInput.value = this.value.trim();
            });
        });
    </script>
    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            var regex = /[0-9]/;
            if (!regex.test(String.fromCharCode(charCode))) {
                evt.preventDefault();
                return false;
            }
            return true;
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#updateBtn').on('click', function(e) {
                e.preventDefault();

                var phonePattern = /^\d{10}$/;
                var hasError = false;

                function showError(message, selector) {
                    Snackbar.show({
                        text: message,
                        pos: 'bottom-center'
                    });
                    $(selector).focus();
                    hasError = true;
                }

                // Validation checks
                if ($('#address_type').val().trim() == "") {
                    showError('Please Select Address Type To Continue', '#address_type');
                } else if ($('#contact_person_name').val().trim() == "") {
                    showError('Please Enter Contact Person Name To Continue', '#contact_person_name');
                } else if ($('#phn_number').val().trim() == "") {
                    showError('Please Enter Phone Number To Continue', '#phn_number');
                } else if (!phonePattern.test($('#phn_number').val().trim())) {
                    showError('Please Enter a Valid 10-digit Phone Number', '#phn_number');
                } else if ($('#contact_person_email').val().trim() == "") {
                    showError('Please Enter Contact Person Email To Continue', '#contact_person_email');
                } else if ($('#cmpt_address').val().trim() == "") {
                    showError('Please Enter Complete Address To Continue', '#cmpt_address');
                } else if ($('#landmark_address').val().trim() == "") {
                    showError('Please Enter Landmark Address To Continue', '#landmark_address');
                } else if ($('#pincode').val().trim() == "") {
                    showError('Please Enter Pincode To Continue', '#pincode');
                } else if ($('#city').val().trim() == "") {
                    showError('Please Enter City To Continue', '#city');
                } else if ($('#state').val().trim() == "") {
                    showError('Please Enter State To Continue', '#state');
                } else if ($('#country').val().trim() == "") {
                    showError('Please Enter Country To Continue', '#country');
                } else if ($('#formCheck1').is(':checked') && $('#vendor-name').val().trim() == "") {
                    showError('Please Enter Supplier/Vendor Name', '#vendor-name');
                } else if ($('#formCheck1').is(':checked') && $('#gstin').val().trim() == "") {
                    showError('Please Enter Supplier/Vendor GSTIN', '#gstin');
                } else if ($('#formCheck2').is(':checked') && $('#rto_address_id').val() == "0") {
                    showError('Please Select an RTO Address', '#rto_address_id');
                } else {
                    var supplier_check = $('#formCheck1').is(':checked') ? 1 : 0;
                    var rto_check = $('#formCheck2').is(':checked') ? 1 : 0;
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#editPickUpForm')[0]);
                    formData.append('supplier_check', supplier_check);
                    formData.append('rto_check', rto_check);
                    // AJAX Request
                    $.ajax({
                        url: "{{ route('edit_pickup_address_post') }}",
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                // Snackbar.show({
                                //     text: 'Form submitted successfully!',
                                //     pos: 'bottom-center'
                                // });
                                window.location.href = window.location.origin +
                                    "/admin/manage-pickup-address?success=modified"
                            } else {
                                Snackbar.show({
                                    text: response.message,
                                    pos: 'bottom-center'
                                });
                                $('#updateBtn').prop('disabled', false).text('Verify and Update Address');
                            }
                        },
                        error: function(xhr, status, error) {
                            Snackbar.show({
                                text: 'An error occurred. Please try again.',
                                pos: 'bottom-center'
                            });
                            $('#updateBtn').prop('disabled', false).text('Verify and Update Address');
                        }
                    });
                }
            });
        });
    </script>
@endsection
