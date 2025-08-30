@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="forget-password pt-3 bg-light">
        <div class="container">
            <div class="row justify-content-center align=items-center">
                <div class="col-lg-5 col-md-9 col-sm-12">
                    <div class="password-reset-content reset-password p-5 bg-white">
                        <img src="{{ asset('assets-frontend/img/setNewPassword.svg') }}" alt=""
                            class="img-fluid align-center mb-4  w-75">
                        <h3 class="text-center">Reset <span class="style-line">Password</span></h3>
                        <p class="mt-3 mb-4 text-center text-muted ">Make sure it's at least 8 characters long and includes
                            a mix of letters, numbers, and special characters for better security.</p>
                        <form action="#" method="post" class="register-form" id="resetPassForm">
                            <input type="hidden" id="hiddenData" name="via" value="{{ $via }}">
                            <div class="form-group-edited mb-4 ">
                                <label class="required ">New Password<span class="required-star">*</span></label>
                                <input type="password" class="form-control password" id="new_password" name="new_password"
                                    autocomplete="off">
                                    <i class="fa fa-eye-slash eye-icon eye1"></i>
                                <div class="invalid-feedback text-start">Enter your new 8 digit Password</div>
                            </div>
                            <div class="form-group-edited mb-4">
                                <label class="required ">Confirm Password<span class="required-star">*</span></label>
                                <input type="password" class="form-control c-password" id="con_password" name="con_password"
                                    autocomplete="off">
                                    <i class="fa fa-eye-slash eye-icon eye2"></i>
                                <div class="invalid-feedback text-start">Enter your new 8 digit Password Again</div>
                            </div>
                            <button type="submit" id="resetBtn" class="btn btn-primary btn-lg w-100">Reset
                                password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            @if (session('fpphone'))
                var phone_no = "{{ session('fpphone') }}";
                // console.log(otp);
            @endif
        });
    </script>
    <script>
        $('#new_password').focus();
        $('#new_password').keypress(function(e) {
            $('#new_password').removeClass('is-invalid');
            $('.eye1').show();
        });
        $('#con_password').keypress(function(e) {
            $('#con_password').removeClass('is-invalid');
            $('.eye2').show();

        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#resetBtn').on('click', function(e) {
                // console.log($('#new_password').val().trim().length)
                e.preventDefault();
                if ($('#new_password').val().trim() == '') {
                    Snackbar.show({
                        text: 'Enter the password to Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('.eye1').hide();
                    $('#new_password').addClass('is-invalid');
                    $('#new_password').focus();
                } else if ($('#new_password').val().trim().length < 7) {
                    Snackbar.show({
                        text: 'Enter Password of 8 Character Long To Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('.eye1').hide();
                    $('#new_password').addClass('is-invalid');
                    $('#new_password').focus();
                } else if ($('#con_password').val().trim() == '') {
                    Snackbar.show({
                        text: 'Enter the Confirm Password to Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('.eye2').hide();
                    $('#con_password').addClass('is-invalid');
                    $('#con_password').focus();
                } else if ($('#con_password').val().trim().length < 7) {
                    Snackbar.show({
                        text: 'Enter the Confirm Password of 8 Character Long To Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('.eye2').hide();
                    $('#con_password').addClass('is-invalid');
                    $('#con_password').focus();
                } else if ($('#con_password').val().trim() != $('#new_password').val().trim()) {
                    Snackbar.show({
                        text: "Password didn't matched.",
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('.eye2').hide();
                    $('.invalid-feedback').text("");
                    $('.invalid-feedback').text("Password didn't matched");
                    $('#con_password').addClass('is-invalid');
                    $('#con_password').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#resetPassForm')[0]);
                    $.ajax({
                        type: "POST",
                        url: "{{ route('user_reset_password_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                new Notify({
                                    status: 'success',
                                    title: "Password Update",
                                    text: 'Password Update successfully',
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
                                setInterval(function() {
                                    window.location.href = window.location.origin +
                                        "/login"
                                }, 2000);
                            } else if (response.status == 400) {
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text("Reset");
                                new Notify({
                                    status: 'failed',
                                    title: "Error Found",
                                    text: 'Try After Some Time',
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
                        }
                    });
                }
            })
        });
    </script>
@endsection






















































{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .is-invalid {
            border-color: #dc3545;
            background-image: '';
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
    </style>
    <div class="align-items-center d-flex justify-content-center text-center vh-100">

        <div class="container m-auto py-5">
            <div class="row justify-content-center">
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="p-4 p-sm-5 rounded-4 shadow bg-white">
                        <!-- Start Illustration Image --><img
                            src="{{ asset('assets-frontend/img/illustration/setNewPassword.svg') }}"
                            class="img-fluid mb-4 w-75" alt="">
                        <!-- /.End Illustration Image -->
                        <!-- Start Header Text -->
                        <div class="text-center mb-4">
                            <h3 class="fw-semibold">Reset <span
                                    class="underline position-relative text-primary">password</span></h3>
                            <p class="text-muted text-center mb-0">Make sure it's at least 8 characters long and includes a
                                mix of letters, numbers, and special characters for better security.
                        </div>
                        <!-- /.End Header Text -->
                        <form action="#" method="post" class="register-form" id="resetPassForm">
                            <input type="hidden" id="hiddenData" name="via" value="{{ $via }}">
                            <!-- Start Form Group -->
                            <div class="form-group mb-4">
                                <label class="required">New Password</label>
                                <input type="text" class="form-control password" id="new_password" name="new_password"
                                    autocomplete="off">
                                <i class="far fa-eye-slash"></i>
                                <div class="invalid-feedback text-start">Enter your new 8 digit Password</div>
                            </div>
                            <!-- /.End Form Group -->
                            <!-- Start Form Group -->
                            <div class="form-group mb-4">
                                <label class="required">Confirm Password</label>
                                <input type="text" class="form-control c-password" id="con_password" name="con_password"
                                    autocomplete="off"> <i class="far fa-eye-slash"></i>
                                    <div class="invalid-feedback text-start">Enter your new 8 digit Password Again</div>
                            </div>
                            <!-- /.End Form Group -->
                            <button type="submit" id="resetBtn" class="btn btn-primary btn-lg w-100">Reset</button>
                        </form>
                        <!-- Start Button -->
                        <!-- /.End Button -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.include.small-footer')
@endsection --}}
{{-- @section('script')
    <script>
        $(document).ready(function() {
            @if (session('fpphone'))
                var phone_no = "{{ session('fpphone') }}";
                // console.log(otp);
            @endif
        });
    </script>
    <script>
        $('#new_password').focus();
        $('#new_password').keypress(function (e) {
            $('#new_password').removeClass('is-invalid');
        });
        $('#con_password').keypress(function (e) {
            $('#con_password').removeClass('is-invalid');
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#resetBtn').on('click', function(e) {
                // console.log($('#new_password').val().trim().length)
                e.preventDefault();
                if ($('#new_password').val().trim() == '') {
                    Snackbar.show({
                        text: 'Enter the password to Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('#new_password').addClass('is-invalid');
                    $('#new_password').focus();
                } else if ($('#new_password').val().trim().length < 7) {
                    Snackbar.show({
                        text: 'Enter Password of 8 Character Long To Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('#new_password').addClass('is-invalid');
                    $('#new_password').focus();
                } else if ($('#con_password').val().trim() == '') {
                    Snackbar.show({
                        text: 'Enter the Confirm Password to Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('#con_password').addClass('is-invalid');
                    $('#con_password').focus();
                } else if ($('#con_password').val().trim().length < 7) {
                    Snackbar.show({
                        text: 'Enter the Confirm Password of 8 Character Long To Continue.',
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('#con_password').addClass('is-invalid');
                    $('#con_password').focus();
                } else if ($('#con_password').val().trim() != $('#new_password').val().trim()) {
                    Snackbar.show({
                        text: "Password didn't matched.",
                        pos: 'bottom-center',
                        duration: 3000,
                    });
                    $('#con_password').addClass('is-invalid');
                    $('#con_password').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#resetPassForm')[0]);
                    $.ajax({
                        type: "POST",
                        url: "{{ route('user_reset_password_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                new Notify({
                                    status: 'success',
                                    title: "Password Update",
                                    text: 'Password Update successfully',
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
                                setInterval(function() {
                                    window.location.href = window.location.origin +
                                        "/login"
                                }, 2000);
                            } else if (response.status == 400) {
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text("Reset");
                                new Notify({
                                    status: 'failed',
                                    title: "Error Found",
                                    text: 'Try After Some Time',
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
                        }
                    });
                }
            })
        });
    </script>
@endsection --}}
