@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-2">
            <h1 class="mb-0">Manage Addresses</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">Manage Addresses</a>

                </div>
            </div>
        </div>
        <div class="content-area bg-white  w-100 p-0" >
            <div class="address-container mt-2">
                <button class="default-btn  btn-add-address m-2 mt-2" id="toggleFormBtn">+ Add a New Address</button>

                <div class="address-form d-none pb-3 " id="addressForm">
                    <div class="card">
                        <div class="card-header h-auto" style="background-color: #f5f5f5;">
                            Add New Address
                        </div>
                        <div class="card-body mt-2">
                            <form action="#" method="POST" id="userAddressForm">
                                <div class="row">
                                    <div class="col-12">

                                        <button type="button" class="shop-btn  mb-3" id="currentLocation_modal">Use my
                                            current
                                            location</button>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                <label for="panCardNumber"> Name</label>

                                            <input type="text" class="form-control" id="uName" name="u_name"
                                                value="{{ Auth::user()->name }}" placeholder="Name">
                                        </div>
                                        <div class="col-md-6">
                                <label for="panCardNumber">Phone number</label>

                                            <input type="text" class="form-control" id="ph_number" name="ph_number"
                                                value="{{ Auth::user()->phone }}" placeholder="10-digit mobile number"
                                                onkeypress="return isNumberKey(event)" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                <label for="panCardNumber">Pincode</label>

                                            <input type="text" class="form-control" id="pincode"
                                                onkeypress="return isNumberKey(event)" onpaste="return validate_mo(event)"
                                                name="pincode" placeholder="Pincode">
                                        </div>
                                        <div class="col-md-6">
                                <label for="panCardNumber">Locality</label>

                                            <input type="text" class="form-control" id="locality" name="locality"
                                                placeholder="Locality">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="panCardNumber">Address</label>

                                            <textarea type="text" class="form-control" id="address" name="areaStreet" cols="30" rows="4"
                                                placeholder="Address (Area and Street)"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                <label for="panCardNumber">City/District/Town</label>

                                            <input type="text" class="form-control" id="districtCT" name="districtCT"
                                                placeholder="City/District/Town">
                                        </div>
                                        <div class="col-md-6">
                                <label for="panCardNumber">State</label>
                                            
                                            <select class="form-select js-example-templating d-block" id="state"
                                                name="state">
                                                <option value="0" selected="">Select State</option>
                                                @php
                                                    $all_state = get_all_state();

                                                @endphp
                                                @forelse ($all_state as $state)
                                                    <option value="{{ $state->loc_id }}">{{ $state->loc_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                <label for="panCardNumber">Landmark</label>

                                            <input type="text" class="form-control" id="landmark" name="landMark"
                                                placeholder="Landmark (Optional)">
                                        </div>
                                        <div class="col-md-6">
                                <label for="panCardNumber">Alternate Phn. number</label>

                                            <input type="text" class="form-control" id="alt_ph_number" name="alt_phone"
                                                placeholder="Alternate Phone (Optional)">
                                        </div>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-md-8">

                                        <div class="custom-form-group mb-1 p-1 ms-3">
                                            <label style="padding-right: 5px;">Address Type</label>
                                            <div class="form-check form-check-inline me-3">
                                                <input class="form-check-input" type="radio" name="addressType"
                                                    id="home" value="Home">
                                                <label class="form-check-label" for="home">Home</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="addressType"
                                                    id="work" value="Work">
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
                                <div class="row mb-4">
                                    <div
                                        class="contact-form-col mt-2 col-lg-8 px-4 col-md-12 d-flex justify-content-start">
                                        <button type="submit" id="saveUserAddress"
                                            class="default-btn submit-d-adrress icon four">
                                            Save
                                        </button>
                                        <button type="button" id="cancelFormBtn" class=" fs-6 ms-3 _0eTOkm ">
                                            Cancel
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- <div class="mt-1 p-2 adresslist">
                    <div class="text-center mb-5" id="no-address">
                        <img class="mt-2" src="https://godsownchild.com/assets-frontend/img/address.webp"
                            trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">

                        <h5 class="mt-2">No Address Found</h5>
                        <p class="text-muted mb-0">No addresses to display at the moment. Please add new address for
                            updates.</p>
                    </div>

                </div> --}}
                <div class="mt-1 p-2 adresslist">
                    @php
                        // dd($uAdd);
                    @endphp
                    @forelse ($uAdd as $add)
                        <div class="card mb-3" id="card-1">
                            <div
                                class="address-header pt-1 pb-1 ps-3 pe-3 d-flex justify-content-between align-items-center fw-bold">
                                <h4 style="padding: 5px 10px;" class="f-16 m-0">{{ $add->add_type }} <span
                                        class="common-pills2 mt-0 ms-3 bg-transparent">Primary Address</span></h4>
                                <div class="edit-dropdown">
                                    <div class="edit-dots">⋮</div>
                                    <div class="edit-address-dropdown-content">
                                        <a
                                            href="{{ route('edit_user_address', ['useraddress_id' => Crypt::encryptString($add->add_id)]) }}">Edit</a>
                                        <a href="#"
                                            onclick="deleteAddress('event','{{ Crypt::encryptString($add->add_id) }}')">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="fw-bold" id="nameDisplay-card-1">{{ $add->add_u_name }}</div>
                                <div class="text-muted" id="phoneDisplay-card-1">{{ $add->add_ph_no }}</div>
                                @php
                                    $getState = getState($add->add_state);
                                @endphp
                                <p class="mb-0" id="addressDisplay-card-1">{{ $add->add_area_street }},
                                    {{ $add->add_locality }}, {{ $add->add_dtcity }} ,{{ $getState }} -
                                    {{ $add->add_pincode }}</p>
                            </div>
                        </div>
                    @empty
                    @endforelse

                    @if (count($uAdd) == 0)
                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/address.webp') }}" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">

                            <h5 class="mt-2">No Address Found</h5>
                            <p class="text-muted mb-0">No addresses to display at the moment. Please add new address for
                                updates.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('#toggleFormBtn').on("click", function(e) {
            $("#addressForm").toggleClass("d-none");
            $("#no-address").toggleClass("d-none");
        });
        $('#cancelFormBtn').on("click", function(e) {
            $("#addressForm").addClass("d-none");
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
        $('#cancelFormBtn').on("mouseHover", function(e) {
            $("#addressForm").addClass("d-none");
        });
    </script>
    <script>
        function deleteAddress(e, addId) {
            swal({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('delete_address_post') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            addressId: addId
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/user-manage-address?success=deleted"
                            } else if (response.status == 400) {
                                swal("Error!", response.message, "error");
                            }
                        },
                        error: function(xhr) {
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                } else {
                    swal("Cancelled", "Your Address is safe.", "error");
                }
            });
        }
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#saveUserAddress').on('click', function(e) {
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
                        url: "{{ route('add_address_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            window.location.href = window.location.origin +
                                "/user-manage-address?success=added"
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Address Added',
                    text: 'Address has been added successfully',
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
            @elseif (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'Address Modified',
                    text: 'Address has been modified successfully',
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
            @elseif (request()->success == 'deleted')

                new Notify({
                    status: 'success',
                    title: 'Address Deleted',
                    text: 'Address has been deleted successfully',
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
            @endif
        });
    </script>
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script> --}}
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
@endsection


{{-- @section('main-content')
    <style>
        .swal-icon img {
            max-width: 50%;
            max-height: 50%;
        }
    </style>
    <div class="page-content">
        <h3 class="fs-35">Manage Addresses</h3>
        <hr>
        <div class="content-area bg-white card w-100 p-0"
            style="border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">

            <div class="address-container mt-2">

                <button class="btn btn-primary btn-add-address m-2 mt-2" id="toggleFormBtn">+ Add a New Address</button>

                <div class="address-form" id="addressForm" style="display: none;">
                    <form action="#" method="POST" id="userAddressForm">
                        @csrf
                        <button type="button" class="btn btn-primary mb-3" id="currentLocation_modal">Use my current
                            location</button>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="uName" name="u_name"
                                        value="{{ Auth::user()->name }}" placeholder="Name">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="ph_number" name="ph_number"
                                        value="{{ Auth::user()->phone }}" placeholder="10-digit mobile number"
                                        onkeypress="return isNumberKey(event)" maxlength="10">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="pincode"
                                        onkeypress="return isNumberKey(event)" onpaste="return validate_mo(event)"
                                        name="pincode" placeholder="Pincode">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="locality" name="locality"
                                        placeholder="Locality">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <input type="text" class="form-control" id="address" name="areaStreet"
                                placeholder="Address (Area and Street)">
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="districtCT" name="districtCT"
                                        placeholder="City/District/Town">
                                </div>
                                <div class="col-md-6">
                                    <select class="form-select js-example-templating" id="state" name="state">
                                        <option value="0" selected>Select State</option>
                                        @php
                                            $all_state = get_all_state();

                                        @endphp
                                        @forelse ($all_state as $state)
                                            <option value="{{ $state->loc_id }}">{{ $state->loc_name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="landmark" name="landMark"
                                        placeholder="Landmark (Optional)">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="alt_ph_number" name="alt_phone"
                                        placeholder="Alternate Phone (Optional)">
                                </div>
                            </div>
                        </div>
                        <div class="custom-form-group mb-1 p-1">
                            <label style="padding-right: 5px;">Address Type</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="addressType" id="home"
                                    value="Home">
                                <label class="form-check-label" for="home">Home</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="addressType" id="work"
                                    value="Work">
                                <label class="form-check-label" for="work">Work</label>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary" id="cancelFormBtn">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveUserAddress">Save</button>
                    </form>
                </div>
                <div class="mt-1 p-2 adresslist">
                    @php

                    @endphp
                    @forelse ($uAdd as $add)
                        @php

                        @endphp
                        <div class="card mb-3" id="card-1">
                            <div class="address-header p-1 d-flex justify-content-between align-items-center fw-bold">
                                <h4 style="padding: 5px 10px;" class="f-16 m-0">{{ $add->add_type }}</h4>
                                <div class="dropdown">
                                    <div class="dots">&#x22EE;</div>
                                    <div class="dropdown-content">
                                        <a
                                            href="{{ route('edit_user_address', ['useraddress_id' => Crypt::encryptString($add->add_id)]) }}">Edit</a>
                                        <a href="#"
                                            onclick="deleteAddress('event','{{ Crypt::encryptString($add->add_id) }}')">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="fw-bold" id="nameDisplay-card-1">{{ $add->add_u_name }}</div>
                                <div class="text-muted" id="phoneDisplay-card-1">{{ $add->add_ph_no }}</div>
                                @php
                                    $getState = getState($add->add_state);
                                @endphp
                                <p class="mb-0" id="addressDisplay-card-1">{{ $add->add_area_street }},
                                    {{ $add->add_locality }}, {{ $add->add_dtcity }} ,{{ $getState }} -
                                    {{ $add->add_pincode }}</p>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    @if (count($uAdd) == 0)
                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/address.webp') }}" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                            </img>
                            <h5 class="mt-2">No Address Found</h5>
                            <p class="text-muted mb-0">No addresses to display at the moment. Please add new address for
                                updates.</p>
                        </div>
                    @endif

                </div>


                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Address</h5>
                                <button type="button" class="close" aria-label="Close" onclick="closeModal()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="editForm">
                                    <div class="form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control" id="name">
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" class="form-control" id="phone">
                                    </div>
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <input type="text" class="form-control" id="address">
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
                                <button type="button" class="btn btn-primary" onclick="saveChanges()">Save
                                    changes</button>
                            </div>
                        </div>
                    </div>

                </div>



            </div>
        </div>

    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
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
        document.getElementById('toggleFormBtn').addEventListener('click', function() {
            var form = document.getElementById('addressForm');
            if (form.style.display === 'none') {
                form.style.display = 'block';
                $('#no-address').addClass('d-none');
            } else {
                form.style.display = 'none';
                $('#no-address').removeClass('d-none');
            }
        });

        document.getElementById('cancelFormBtn').addEventListener('click', function() {
            document.getElementById('addressForm').style.display = 'none';
            $('#no-address').removeClass('d-none');
        });
    </script>

    <script>
        function toggleDropdown() {
            document.getElementById("myDropdown").classList.toggle("show");
        }


        window.onclick = function(event) {
            if (!event.target.matches('.dots')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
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
        let currentEditId = '';

        function editAddress(cardId) {
            currentEditId = cardId;
            const name = document.getElementById(`nameDisplay-${cardId}`).innerText;
            const phone = document.getElementById(`phoneDisplay-${cardId}`).innerText;
            const address = document.getElementById(`addressDisplay-${cardId}`).innerText;

            document.getElementById('name').value = name;
            document.getElementById('phone').value = phone;
            document.getElementById('address').value = address;

            $('#editModal').modal('show');
        }

        function deleteAddress(e, addId) {
            swal({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('delete_address_post') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            addressId: addId
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/user-manage-address?success=deleted"
                            } else if (response.status == 400) {
                                swal("Error!", response.message, "error");
                            }
                        },
                        error: function(xhr) {
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                } else {
                    swal("Cancelled", "Your Address is safe.", "error");
                }
            });
        }

        function saveChanges() {
            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const address = document.getElementById('address').value;

            document.getElementById(`nameDisplay-${currentEditId}`).innerText = name;
            document.getElementById(`phoneDisplay-${currentEditId}`).innerText = phone;
            document.getElementById(`addressDisplay-${currentEditId}`).innerText = address;

            closeModal();
        }

        function closeModal() {
            $('#editModal').modal('hide');
        }
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#saveUserAddress').on('click', function(e) {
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
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#userAddressForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_address_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            window.location.href = window.location.origin +
                                "/user-manage-address?success=added"
                        }
                    });
                }
            })
        });
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Address Added',
                    text: 'Address has been added successfully',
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
            @elseif (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'Address Modified',
                    text: 'Address has been modified successfully',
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
            @elseif (request()->success == 'deleted')

                new Notify({
                    status: 'success',
                    title: 'Address Deleted',
                    text: 'Address has been deleted successfully',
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
            @endif
        });
    </script>
@endsection --}}
