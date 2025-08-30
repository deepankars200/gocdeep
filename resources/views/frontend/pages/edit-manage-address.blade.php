@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <h3 class="fs-35">Edit Address</h3>
        <hr>
        <div class="content-area bg-white card w-100 p-0"
            style="border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <div class="address-container mt-2">
                <div class="address-form" id="addressForm">
                    <form action="#" method="POST" id="userAddressForm">
                        @csrf
                        <div class="row">
                            <div class="col-12">

                                <button type="button" class="shop-btn  mb-3" id="currentLocation_modal">Use my current
                                    location</button>
                            </div>
                        </div>
                        <input type="hidden" class="addressId" id="addressId" name="addressId"
                            value="{{ Crypt::encryptString($add_id->add_id) }}">
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                <label for="panCardNumber"> Name</label>

                                    <input type="text" class="form-control" id="uName" name="u_name"
                                        value="{{ $add_id->add_u_name }}" placeholder="Name">
                                </div>
                                <div class="col-md-6">
                                <label for="panCardNumber">Phone number</label>

                                    <input type="text" class="form-control" id="ph_number" name="ph_number"
                                        value="{{ $add_id->add_ph_no }}" placeholder="10-digit mobile number"
                                        onkeypress="return isNumberKey(event)" maxlength="10">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                <label for="panCardNumber">Pincode</label>

                                    <input type="text" class="form-control" id="pincode"
                                        onkeypress="return isNumberKey(event)" onpaste="return validate_mo(event)"
                                        name="pincode" value="{{ $add_id->add_pincode }}" placeholder="Pincode">
                                </div>
                                <div class="col-md-6">
                                <label for="panCardNumber">Locality</label>

                                    <input type="text" class="form-control" id="locality"
                                        value="{{ $add_id->add_locality }}" name="locality" placeholder="Locality">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-12">
                                    <label for="panCardNumber">Address</label>

                                    <input type="text" class="form-control" value="{{ $add_id->add_area_street }}"
                                        id="address" name="areaStreet" placeholder="Address (Area and Street)">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                <label for="panCardNumber">City/District/Town</label>

                                    <input type="text" class="form-control" id="districtCT"
                                        value="{{ $add_id->add_dtcity }}" name="districtCT"
                                        placeholder="City/District/Town">
                                </div>
                                <div class="col-md-6">
                                <label for="">State</label>

                                    <select class="form-select js-example-templating d-block" id="state" name="state">
                                        <option value="0" selected="">Select State</option>
                                        @php
                                            $all_state = get_all_state();
                                        @endphp
                                        @forelse ($all_state as $state)
                                            <option value="{{ $state->loc_id }}"
                                                {{ $add_id->add_state == $state->loc_id ? 'selected' : '' }}>
                                                {{ $state->loc_name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                <label for="panCardNumber">Landmark</label>

                                    <input type="text" class="form-control" id="landmark" name="landMark"
                                        value="{{ $add_id->add_landmark }}" placeholder="Landmark (Optional)">
                                </div>
                                <div class="col-md-6">
                                <label for="panCardNumber">Alternate Phn. number</label>

                                    <input type="text" class="form-control" id="alt_ph_number" name="alt_phone"
                                        value="{{ $add_id->add_alt_phone }}" placeholder="Alternate Phone (Optional)">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">

                                <div class="custom-form-group mb-1 p-1">
                                    <label style="padding-right: 5px;">Address Type</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="addressType" id="home"
                                            value="Home" {{ $add_id->add_type == 'Home' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="home">Home</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="addressType" id="work"
                                            value="Work" {{ $add_id->add_type == 'Work' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="work">Work</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="McjNgr mt-2 mb-3 p-1 ms-3">
                                    <div class="VqFmfV">

                                        <div class="form-check d-flex flex-start gap-2">
                                            <input class="form-check-input" type="checkbox" id="formCheck6"
                                                data-gtm-form-interact-field-id="0">
                                            <label class="form-check-label" for="formCheck6">
                                                Make this the default address
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">

                                <button type="button" class="btn btn-secondary" id="cancelFormBtn">Cancel</button>
                                <button type="button" class="btn btn-primary" id="updateUserAddress">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#currentLocation_modal').on('click', function(e) {
                swal({
                    title: "Comming Soon",
                    text: "Cooking Something good for you!",
                    icon: "{{ asset('assets-frontend/img/comming-soon.jpg') }}",
                })
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#cancelFormBtn').on('click', function(e) {
                window.location.href = window.location.origin +
                    "/user-manage-address"
            })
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#updateUserAddress').on('click', function(e) {
                e.preventDefault();
                if ($('#uName').val().trim() == "") {
                    Snackbar.show({
                        'text': 'Enter your name to continue',
                        'pos': 'bottom-center'
                    })
                    $('#uName').focus();
                } else if ($('#ph_number').val().trim() == ' ') {
                    Snackbar.show({
                        'text': 'Enter your Phone Number to continue',
                        'pos': 'bottom-center'
                    })
                    $('#ph_number').focus();
                } else if ($('#ph_number').val().trim().length != 10) {
                    Snackbar.show({
                        'text': 'Enter your 10 digit Phone Number to continue',
                        'pos': 'bottom-center'
                    })
                    $('#ph_number').focus();
                } else if ($('#pincode').val().trim() == '') {
                    Snackbar.show({
                        'text': 'Enter your Pincode to continue',
                        'pos': 'bottom-center'
                    })
                    $('#pincode').focus();
                } else if ($('#locality').val().trim() == '') {
                    Snackbar.show({
                        'text': 'Enter your Locality to continue',
                        'pos': 'bottom-center'
                    })
                    $('#locality').focus();
                } else if ($('#address').val().trim() == '') {
                    Snackbar.show({
                        'text': 'Enter your Area and Street to continue',
                        'pos': 'bottom-center'
                    })
                    $('#address').focus();
                } else if ($('#districtCT').val().trim() == '') {
                    Snackbar.show({
                        'text': 'Enter your District Or City Or Town to continue',
                        'pos': 'bottom-center'
                    })
                    $('#districtCT').focus();
                } else if ($('#state').val().trim() == '' || $('#state').val().trim() == '0') {
                    Snackbar.show({
                        'text': 'Select your State to continue',
                        'pos': 'bottom-center'
                    })
                    $('#state').focus();
                } else if (!$('input[name="addressType"]:checked').val()) {
                    Snackbar.show({
                        'text': 'Please select an address type to continue',
                        'pos': 'bottom-center'
                    });
                    $('#home').focus();
                } else if ($('#alt_ph_number').val().trim() !== ' ' && $('#alt_ph_number').val().trim()
                    .length != 10) {
                    Snackbar.show({
                        'text': 'Enter your 10 digit Alternative Phone Number to continue',
                        'pos': 'bottom-center'
                    });
                    $('#alt_ph_number').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#userAddressForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_user_adddress_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/user-manage-address?success=modified"
                            } else {
                                Snackbar.show({
                                    'text': 'Error! Try After Some Time',
                                    'pos': 'bottom-center'
                                });
                            }
                        }
                    });
                }
            })
        });
    </script>
@endsection
