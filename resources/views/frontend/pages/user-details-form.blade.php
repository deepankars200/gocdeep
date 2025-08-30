@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="sign-up-page mt-5 mb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="signupimage">
                        <img src="{{ asset('assets-frontend/img/illustration/login.svg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sign-up-content user-d d-flex flex-column justify-content-center ">
                        <h3 class="text-center">User details to create your <br><span class="style-line">Account!</span></h3>
                        <p class="mt-3 mb-5 text-center text-muted fs-12">Create your account, no credit card required</p>
                        <form action="#" method="POST" class="register-form" id="register-form"
                            enctype="multipart/form-data">
                            @csrf

                            <?php
                            $inputData = session('InputData');
                            function isPhoneNumber($input)
                            {
                                return preg_match('/^\d{10}$/', $input);
                            }
                            function isEmail($input)
                            {
                                return filter_var($input, FILTER_VALIDATE_EMAIL);
                            }
                            ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group-edited mb-4">
                                        <label class="required ">First Name<span>*</span></label>
                                        <input type="text" id="user_first_name" class="form-control" value=""
                                            name="user_first_name">
                                        <div class="invalid-feedback text-start">Enter your First Name</div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group-edited mb-4">
                                        <label class="required ">Last Name<span class="required-star">*</span></label>
                                        <input type="text" id="user_last_name" class="form-control" value=""
                                            name="user_last_name">
                                        <div class="invalid-feedback text-start">Enter your valid Last Name</div>
                                    </div>
                                </div>
                            </div>
                            {{-- phone no start --}}
                            <?php
                                if (isPhoneNumber($inputData)) {?>
                            <div class="form-group-edited mb-4">
                                <label class="required ">Enter Email<span class="required-star">*</span></label>
                                <input type="text" id="user_email" class="form-control"
                                    value="{{ isEmail($inputData) ? $inputData : '' }}" name="user_email">
                                <div class="invalid-feedback text-start">Enter your valid Email</div>
                            </div>
                            <?php
                            }
                            ?>
                            {{-- phone no end --}}
                            {{-- email start --}}
                            <?php
                            if (isEmail($inputData)){
                            ?>
                            <div class="form-group-edited mb-4">
                                <label class="required ">Enter Phone Number<span class="required-star">*</span></label>
                                <input type="text" id="user_phNumber" class="form-control"
                                    value="{{ isPhoneNumber($inputData) ? $inputData : '' }}" name="user_phNumber"
                                    onkeypress="return isNumberKey(event)">
                                <div class="invalid-feedback text-start">Enter your valid phone number</div>
                            </div>
                            <?php
                            }
                            ?>
                            {{-- email end --}}
                            <div class="form-group-edited mb-4">
                                <label class="required ">Enter Password<span class="required-star">*</span></label>
                                <input type="text" id="uPassword" name="uPassword" class="form-control" value="">
                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted"
                                    type="button" id="password-addon">
                                    <i class="fa fa-eye align-middle"></i></button>
                                <div class="invalid-feedback text-start">Enter your valid Password</div>
                            </div>
                            {{-- <h6 class="mb-3">What Describe You Best <span class="required-star">*</span></h6> --}}
                            <input type="text" id="user_desig" name="user_desig" value="Customer" class="form-control" hidden>
                            {{-- <div class="form-check mb-3 text-start">
                                <input class="form-check-input " type="checkbox" value="" id="flexCheck1">
                                <label class="form-check-label fw-bold" for="flexCheck1"> I'm a Customer</a></label>
                                <div class="invalid-feedback text-start">Please select an option</div>
                            </div>
                            <div class="form-check mb-3 text-start">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheck2">
                                <label class="form-check-label fw-bold" for="flexCheck2"> I'm a Professional</label>
                                <div class="invalid-feedback text-start">Please select an option</div>
                            </div>
                            <div class="form-check mb-4 text-start">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheck3">
                                <label class="form-check-label fw-bold" for="flexCheck3"> I'm a professional and a
                                    business owner.</label>
                                <div class="invalid-feedback text-start">Please select an option</div>
                            </div> --}}

                            <button type="submit" id="create_user_details" class="btn btn-primary btn-lg w-100">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#datepicker", {
                // Configuration options
                // enableTime: true,
                dateFormat: "d-m-Y",
            });
        });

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
            $('#user_first_name').focus();
            $('#password-addon').click(function(e) {
                const passwordField = $('#uPassword');
                const passwordFieldType = passwordField.attr('type');
                const icon = $(this).find('i');

                if (passwordFieldType === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
    <script>
        $('#user_first_name').keypress(function(e) {
            $('#user_first_name').removeClass('is-invalid');
        });
        $('#user_last_name').keypress(function(e) {
            $('#user_last_name').removeClass('is-invalid');
        });
        $('#user_email').keypress(function(e) {
            $('#user_email').removeClass('is-invalid');
        });
        $('#user_phNumber').keypress(function(e) {
            $('#user_phNumber').removeClass('is-invalid');
        });
        $('#uPassword').keypress(function(e) {
            $('#uPassword').removeClass('is-invalid');
        });
    </script>
    <script>
        $('#register-form').on('keydown', function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                $('#create_user_details').trigger('click');
            }
        });
        $(document).ready(function() {
            $('#create_user_details').click(function(e) {
                // console.log($('#uPassword').val().trim.length)
                // console.log();
                e.preventDefault();
                // console.log("clicked for create user");
                var pattern = new RegExp(
                    /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i
                );
                var phonePattern = /^\d{10}$/;
                // if ($('#flexCheck1').is(':checked')) {
                //     $('#user_desig').val('Customer');
                // }
                // if ($('#flexCheck2').is(':checked')) {
                //     $('#user_desig').val('Professional');
                //     $('#uPassword').val().trim().length
                // }
                // if ($('#flexCheck3').is(':checked')) {
                //     $('#user_desig').val('PandBusiness');
                // }
                // console.log("crossed phase 1");
                if ($('#user_first_name').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter First Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_first_name').addClass('is-invalid');
                    $('#user_first_name').focus();
                } else if ($('#user_last_name').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Last Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_last_name').addClass('is-invalid');
                    $('#user_last_name').focus();
                } else if ($('#user_email').length && $('#user_email').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_email').addClass('is-invalid');
                    $('#user_email').focus();
                } else if ($('#user_email').length && !pattern.test($('#user_email').val())) {
                    Snackbar.show({
                        text: 'Please Enter valid Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_email').addClass('is-invalid');
                    $('#user_email').parent().find('.invalid-feedback').text(
                        'Enter a valid Email');
                    $('#user_email').focus();
                } else if ($('#user_phNumber').length && $('#user_phNumber').val().trim() ==
                    "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_phNumber').addClass('is-invalid');
                    $('#user_phNumber').focus();
                } else if ($('#user_phNumber').length && !phonePattern.test($('#user_phNumber')
                        .val())) {
                    Snackbar.show({
                        text: 'Please Enter a valid 10-digit Phone Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_phNumber').addClass('is-invalid');
                    $('#user_phNumber').parent().find('.invalid-feedback').text('');
                    $('#user_phNumber').parent().find('.invalid-feedback').text(
                        'Enter a valid 10-digit Phone Number');
                    $('#user_phNumber').focus();
                } else if ($('#uPassword').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Password To Continue',
                        pos: 'bottom-center'
                    });
                    $('#uPassword').addClass('is-invalid');
                    $('#uPassword').focus();
                } else if ($('#uPassword').val().trim().length < 7) {
                    Snackbar.show({
                        text: 'Please Enter Password of 8 Character Long To Continue',
                        pos: 'bottom-center'
                    });
                    $('#uPassword').addClass('is-invalid');
                    $('#uPassword').parent().find('.invalid-feedback').text('');
                    $('#uPassword').parent().find('.invalid-feedback').text(
                        'Enter Password of 8 Character Long');
                    $('#uPassword').focus();
                // } else if ($('#user_desig').val().trim() == "" && (!$('#flexCheck1').is(
                //             ':checked') && !$('#flexCheck2').is(':checked') && !$('#flexCheck3')
                //         .is(':checked'))) {
                //     Snackbar.show({
                //         text: 'Please Enter Your Designation To Continue',
                //         pos: 'bottom-center'
                //     });
                //     // $('#user_desig').addClass('is-invalid');
                //     $('.form-check-input').addClass('is-invalid');
                //     $('.form-check-input').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    console.log("final stage to controller");
                    var formData = new FormData($('#register-form')[0]);
                    console.log(formData);
                    $.ajax({
                        type: "post",
                        url: "{{ route('user_details_form_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'User has been created successfully.',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: 'User Created',
                                    text: 'User has been created successfully',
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
                                window.location.href = window.location.origin +
                                    "/dashboard";
                            } else if (response.status == 409) {
                                Snackbar.show({
                                    text: response.message,
                                    pos: 'bottom-center'
                                });
                                // console.log(response.via);
                                var loginUrl = "{{ route('homepage_login') }}";
                                // loginUrl += '?via=' + encodeURIComponent(response.via);
                                loginUrl += '?via=' + response.via;
                                if (response.type == 'email') {
                                    $('#user_email').val('');
                                    $('#uPassword').val('');
                                    $('#user_email').addClass('is-invalid');
                                    $('#user_email').parent().find('.invalid-feedback').text(
                                        '');
                                    // $('#user_email').parent().find('.invalid-feedback').text(
                                    //     'This email is already associated with an existing user! <span>signIn</span>');
                                    $('#user_email').parent().find('.invalid-feedback').html(
                                        'This email is already associated with an existing user! <span><a href="' +
                                        loginUrl + '"> Sign in</a></span>'
                                    );
                                    $('#user_email').focus();
                                } else if (response.type == 'number') {
                                    var loginUrl = "{{ route('homepage_login') }}";
                                    loginUrl += '?via=' + encodeURIComponent(response.via);
                                    // var loginUrl = "{{ route('homepage_login') }}?via=" +
                                    // encodeURIComponent(
                                    //     '{{ Crypt::encrypt(' + response.via + ') }}');
                                    $('#user_phNumber').val('');
                                    $('#uPassword').val('');
                                    $('#user_phNumber').addClass('is-invalid');
                                    $('#user_phNumber').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_phNumber').parent().find('.invalid-feedback').html(
                                        'This phone number is already associated with an existing user! <span><a href="' +
                                        loginUrl + '"> Sign in</a></span>'
                                    );
                                    $('#user_phNumber').focus();
                                }
                                $(e.target).text("Create User");
                                $(e.target).attr('disabled', false);
                            } else {
                                Snackbar.show({
                                    text: 'This email is already associated with an existing user!',
                                    pos: 'bottom-center'
                                });
                                $(e.target).text("Create User");
                                $(e.target).attr('disabled', false);
                            }
                        }
                    });

                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#flexCheckMale").change(function() {
                if ($(this).is(":checked")) {
                    $("#flexCheckFemale").prop('checked', false);
                }
            })
            $("#flexCheckFemale").change(function() {
                if ($(this).is(":checked")) {
                    $("#flexCheckMale").prop('checked', false);
                }
            })
        });
        $(document).ready(function() {
            $("#flexCheck1").change(function() {
                if ($(this).is(":checked")) {
                    $('.form-check-input').removeClass('is-invalid');
                    $("#flexCheck2").prop('checked', false);
                    $("#flexCheck3").prop('checked', false);
                }
            })
            $("#flexCheck2").change(function() {
                if ($(this).is(":checked")) {
                    $('.form-check-input').removeClass('is-invalid');
                    $("#flexCheck1").prop('checked', false);
                    $("#flexCheck3").prop('checked', false);
                }
            })
            $("#flexCheck3").change(function() {
                if ($(this).is(":checked")) {
                    $('.form-check-input').removeClass('is-invalid');
                    $("#flexCheck1").prop('checked', false);
                    $("#flexCheck2").prop('checked', false);
                }
            })
        });
    </script>
@endsection
