@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="forget-password bg-light">
        <div class="container">
            <div class="row justify-content-center align=items-center">
                <div class="col-lg-5 col-md-9 col-sm-12">
                    <div class="password-reset-content p-5 bg-white">
                        <img src="{{ 'assets-frontend/img/illustration/forgot-password.svg' }}" alt=""
                            class="img-fluid align-center mb-4  w-75">
                        <h3 class="text-center">Password <span class="style-line">Reset</span></h3>
                        <p class="mt-3 mb-4 text-center text-muted ">Fill with your mail to receive instructions on how to
                            reset your password.</p>
                        <form action="#" method="POST" class="register-form">
                            <div class="form-group-edited mb-4 ">
                                {{-- <label class="required ">Enter Email / Phone no</label> --}}
                                <input type="text" id="forgotUserName" class="form-control" placeholder="Enter Email / Phone no" value="" name="forgotUserName">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            <button type="submit" id="resetHelperBtn" class="btn default-btn btn-lg w-100">Reset
                                password</button>
                        </form>
                        <div class="bottom-text text-center my-3 text-muted"> Remember your password?
                            <a href="{{ route('homepage_login') }}" class="fw-medium text-decoration-underline">Log in</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="deleteCategoryEmail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <img src="{{ asset('assets-frontend/img/illustration/noDataFound3.jpg') }}" class="img-fluid mb-4 w-75"
                        alt="">
                    <div class="mt-4 text-center">
                        <h4>The Email didn't found in our database</h4>
                        <p class="text-muted fs-15 mb-4">Email not found. Please check and try again.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-primary btn-lg mb-2 w-100" data-dismiss="modal"><i
                                    class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="deleteCategoryPhone" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <img src="{{ asset('assets-frontend/img/illustration/noDataFound3.jpg') }}" class="img-fluid mb-4 w-75"
                        alt="">
                    <div class="mt-4 text-center">
                        <h4>The Phone No didn't found in our database</h4>
                        <p class="text-muted fs-15 mb-4">Phone No not found. Please check and try again.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-primary btn-lg mb-2 w-100" data-dismiss="modal"><i
                                    class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script>
    $(document).ready(function() {
        $('#forgotUserName').focus();
        $('.currentLocation_modal').on('click', function(e) {
            swal("Good job!", "You clicked the button!", "success")

        });
        $('#forgotUserName').keypress(function(e) {
            if ($('#forgotUserName').hasClass('is-invalid')) {
                $('#forgotUserName').removeClass('is-invalid');
            }
        });
    });
</script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).ready(function() {
        $('#resetHelperBtn').on('click', function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true);
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            let inputVal = $('#forgotUserName').val().trim();
            // console.log(inputVal);
            if (/^\d+$/.test(inputVal)) {
                if (inputVal.length === 10) {
                    $.ajax({
                        url: "{{ route('retrive_no_data') }}",
                        type: 'GET',
                        data: {
                            val: inputVal
                        },
                        success: function(response) {
                            // console.log(response);
                            if (response.status == 200) {
                                // swal("Good job!", "You clicked the button!", "success");
                                // then Otp send and reset password process.

                                // window.location.href = window.location.origin +
                                //     "/user-forgot-password-otp"
                                $.ajax({
                                    type: "POST",
                                    url: "{{ route('user_forgot_password_otp_post') }}",
                                    data: {
                                        val: inputVal,
                                        type: 'number'
                                    },
                                    success: function(response) {
                                        // console.log(response.via);

                                        if (response.status == 200) {
                                            window.location.href = window
                                                .location.origin +
                                                "/user-forgot-password-otp?via=" +
                                                response.via
                                        } else {
                                            $(e.target).text("");
                                            $(e.target).attr('disabled', false);
                                            $(e.target).text("Reset password");
                                            swal("Try Again Later!",
                                                "we got something error!",
                                                "failed");
                                        }
                                    }
                                });
                            } else if (response.status == 400) {
                                // swal("Failed!", "The Number didn't found in our database",
                                //     "failed")
                                var deleteCategoryPhone = new bootstrap.Modal(document
                                    .getElementById('deleteCategoryPhone'), {
                                        keyboard: false
                                    });
                                deleteCategoryPhone.show();
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text('Reset Password');
                            }
                        }
                    });
                } else {
                    Snackbar.show({
                        text: 'Please Enter a Valid 10-digit Phone Number',
                        pos: 'bottom-center'
                    });
                    $(e.target).text("");
                    $(e.target).attr('disabled', false);
                    $(e.target).text("Reset password");
                    $('#forgotUserName').addClass('is-invalid');
                    $('.invalid-feedback').text("");
                    $('.invalid-feedback').text("Enter a Valid 10-digit Phone Number");
                    $('#forgotUserName').focus();
                }
            } else if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputVal)) {
                $.ajax({
                    url: "{{ route('retrive_email_data') }}",
                    type: "GET",
                    data: {
                        val: inputVal
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {

                            // window.location.href = window.location.origin +
                            //     "/user-forgot-password-success?success=success"
                            $.ajax({
                                type: "POST",
                                url: "{{ route('user_forgot_password_otp_post') }}",
                                data: {
                                    val: inputVal,
                                    type: 'email'
                                },
                                success: function(response) {
                                    // console.log(response.via);

                                    if (response.status == 200) {
                                        console.log(response.url);
                                        var successUrl = window.location
                                            .origin +
                                            "/user-forgot-password-success?success=success&reset_url=" +
                                            encodeURIComponent(response.url);
                                        // window.location.href = window.location.origin +
                                        //     "/user-forgot-password-success?success=success"
                                        window.location.href = successUrl;
                                    } else {
                                        $(e.target).text("");
                                        $(e.target).attr('disabled', false);
                                        $(e.target).text("Reset password");
                                        swal("Try Again Later!",
                                            "we got something error!",
                                            "failed");
                                    }
                                }
                            });
                        } else if (response.status == 400) {
                            var deleteCategoryEmail = new bootstrap.Modal(document
                                .getElementById('deleteCategoryEmail'), {
                                    keyboard: false
                                });
                            deleteCategoryEmail.show();
                            $(e.target).text("");
                            $(e.target).attr('disabled', false);
                            $(e.target).text('Reset Password');
                        }
                    }
                });
            } else {
                // swal("Failed!", "Invalid data", "failed");
                Snackbar.show({
                    text: 'Please Enter a Email or Phone Number',
                    pos: 'bottom-center'
                });
                $(e.target).text("");
                $(e.target).attr('disabled', false);
                $(e.target).text("Reset password");
                $('#forgotUserName').addClass('is-invalid');
                $('#forgotUserName').focus();
            }
        })
    });
</script>
@endsection















































{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="align-items-center d-flex justify-content-center text-center vh-100 bg-grey">

        <div class="container m-auto py-5">
            <div class="row justify-content-center">
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="p-4 p-sm-5 rounded-4 shadow bg-white">
                        <!-- Start Illustration Image --><img
                            src="{{ asset('assets-frontend/img/illustration/forgot-password.svg') }}" alt=""
                            class="img-fluid mb-4 w-75">
                        <!-- /.End Illustration Image -->
                        <!-- Start Header Text -->
                        <div class="text-center mb-4">
                            <h3 class="fw-semibold">Password <span
                                    class="underline position-relative text-primary">Reset</span>
                            </h3>
                            <p class="text-muted text-center mb-0">Fill with your mail to receive instructions on how to
                                reset your password.</p>
                        </div>
                        <!-- /.End Header Text -->
                        <form action="#" method="POST" class="register-form">
                            <!-- Start Form Group -->
                            <div class="form-group mb-4">
                                <label class="required">Enter Email / Phone no</label>
                                <input type="text" name="forgotUserName" id="forgotUserName" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email or phone</div>
                            </div>
                            <!-- /.End Form Group -->
                            <button type="submit" id="resetHelperBtn" class="btn btn-primary btn-lg mb-2 w-100">Reset
                                password</button>
                        </form>
                        <!-- Start Bottom Text -->
                        <div class="bottom-text text-center mt-3"> Remember your password? <a
                                href="{{ route('homepage_login') }}" class="fw-medium text-decoration-underline">Log in</a>
                        </div>
                        <!-- /.End Bottom Text -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="deleteCategoryEmail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <img src="{{ asset('assets-frontend/img/illustration/noDataFound3.jpg') }}" class="img-fluid mb-4 w-75"
                        alt="">
                    <div class="mt-4 text-center">
                        <h4>The Email didn't found in our database</h4>
                        <p class="text-muted fs-15 mb-4">Email not found. Please check and try again.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-primary btn-lg mb-2 w-100" data-bs-dismiss="modal"><i
                                    class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="deleteCategoryPhone" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <img src="{{ asset('assets-frontend/img/illustration/noDataFound3.jpg') }}" class="img-fluid mb-4 w-75"
                        alt="">
                    <div class="mt-4 text-center">
                        <h4>The Phone No didn't found in our database</h4>
                        <p class="text-muted fs-15 mb-4">Phone No not found. Please check and try again.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-primary btn-lg mb-2 w-100" data-bs-dismiss="modal"><i
                                    class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.include.small-footer')
@endsection --}}
{{-- @section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#forgotUserName').focus();
            $('.currentLocation_modal').on('click', function(e) {
                swal("Good job!", "You clicked the button!", "success")

            });
            $('#forgotUserName').keypress(function(e) {
                if ($('#forgotUserName').hasClass('is-invalid')) {
                    $('#forgotUserName').removeClass('is-invalid');
                }
            });
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#resetHelperBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                let inputVal = $('#forgotUserName').val().trim();
                // console.log(inputVal);
                if (/^\d+$/.test(inputVal)) {
                    if (inputVal.length === 10) {
                        $.ajax({
                            url: "{{ route('retrive_no_data') }}",
                            type: 'GET',
                            data: {
                                val: inputVal
                            },
                            success: function(response) {
                                // console.log(response);
                                if (response.status == 200) {
                                    // swal("Good job!", "You clicked the button!", "success");
                                    // then Otp send and reset password process.

                                    // window.location.href = window.location.origin +
                                    //     "/user-forgot-password-otp"
                                    $.ajax({
                                        type: "POST",
                                        url: "{{ route('user_forgot_password_otp_post') }}",
                                        data: {
                                            val: inputVal,
                                            type: 'number'
                                        },
                                        success: function(response) {
                                            // console.log(response.via);

                                            if (response.status == 200) {
                                                window.location.href = window
                                                    .location.origin +
                                                    "/user-forgot-password-otp?via=" +
                                                    response.via
                                            } else {
                                                $(e.target).text("");
                                                $(e.target).attr('disabled', false);
                                                $(e.target).text("Reset password");
                                                swal("Try Again Later!",
                                                    "we got something error!",
                                                    "failed");
                                            }
                                        }
                                    });
                                } else if (response.status == 400) {
                                    // swal("Failed!", "The Number didn't found in our database",
                                    //     "failed")
                                    var deleteCategoryPhone = new bootstrap.Modal(document
                                        .getElementById('deleteCategoryPhone'), {
                                            keyboard: false
                                        });
                                    deleteCategoryPhone.show();
                                    $(e.target).text("");
                                    $(e.target).attr('disabled', false);
                                    $(e.target).text('Reset Password');
                                }
                            }
                        });
                    } else {
                        Snackbar.show({
                            text: 'Please Enter a Valid 10-digit Phone Number',
                            pos: 'bottom-center'
                        });
                        $(e.target).text("");
                        $(e.target).attr('disabled', false);
                        $(e.target).text("Reset password");
                        $('#forgotUserName').addClass('is-invalid');
                        $('.invalid-feedback').text("");
                        $('.invalid-feedback').text("Enter a Valid 10-digit Phone Number");
                        $('#forgotUserName').focus();
                    }
                } else if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputVal)) {
                    $.ajax({
                        url: "{{ route('retrive_email_data') }}",
                        type: "GET",
                        data: {
                            val: inputVal
                        },
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {

                                // window.location.href = window.location.origin +
                                //     "/user-forgot-password-success?success=success"
                                $.ajax({
                                    type: "POST",
                                    url: "{{ route('user_forgot_password_otp_post') }}",
                                    data: {
                                        val: inputVal,
                                        type: 'email'
                                    },
                                    success: function(response) {
                                        // console.log(response.via);

                                        if (response.status == 200) {
                                            console.log(response.url);
                                            var successUrl = window.location
                                                .origin +
                                                "/user-forgot-password-success?success=success&reset_url=" +
                                                encodeURIComponent(response.url);
                                            // window.location.href = window.location.origin +
                                            //     "/user-forgot-password-success?success=success"
                                            window.location.href = successUrl;
                                        } else {
                                            $(e.target).text("");
                                            $(e.target).attr('disabled', false);
                                            $(e.target).text("Reset password");
                                            swal("Try Again Later!",
                                                "we got something error!",
                                                "failed");
                                        }
                                    }
                                });
                            } else if (response.status == 400) {
                                var deleteCategoryEmail = new bootstrap.Modal(document
                                    .getElementById('deleteCategoryEmail'), {
                                        keyboard: false
                                    });
                                deleteCategoryEmail.show();
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text('Reset Password');
                            }
                        }
                    });
                } else {
                    // swal("Failed!", "Invalid data", "failed");
                    Snackbar.show({
                        text: 'Please Enter a Email or Phone Number',
                        pos: 'bottom-center'
                    });
                    $(e.target).text("");
                    $(e.target).attr('disabled', false);
                    $(e.target).text("Reset password");
                    $('#forgotUserName').addClass('is-invalid');
                    $('#forgotUserName').focus();
                }
            })
        });
    </script>
@endsection --}}
