@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="sign-up-page mt-5 mb-5">
        <div class="container">
            <div class="row align-items-center ">
                <div class="col-lg-7">
                    <div class="signupimage">
                        <img src="{{ asset('assets-frontend/img/illustration/login.svg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sign-up-content d-flex flex-column justify-content-center ">
                        <h3 class="text-center">Sign up into your <span class="style-line">account!</span></h3>
                        <p class="mt-2 mb-2 text-center">Create your account, no credit card required</p>
                        <a href="{{ route('linkedin_auth') }}">
                            <div class="sign-in-with-btn d-flex align-items-center mt-3 gap-2">
                                <i class="fa fa-linkedin fs-5  p-2"></i>
                                <p class="fs-5">Sign up with Linkedln</p>
                            </div>
                        </a>
                        <a href="{{ route('google_auth') }}">
                            <div class="sign-in-with-btn d-flex align-items-center mt-3 gap-2">
                                <i class="fa fa-google fs-5 p-2 "></i>
                                <p class="fs-5">Sign up with Google</p>
                            </div>
                        </a>
                        <span class="mt-3 text-muted fs-6 text-center">We won't post anything without your permission and
                            your personal details are kept private</span>
                        <div class="align-items-center d-flex my-4">
                            <hr class="flex-grow-1 m-0"> <span class="fs-5 fw-bold px-3 text-dark ">Or</span>
                            <hr class="flex-grow-1 m-0">
                        </div>
                        <form action="{{ route('homepage_login_post') }}" method="POST" class="register-form"
                            id="ByNumberSignUpForm">
                            @csrf
                            <div class="form-group-edited mb-4">
                                {{-- <label class="required ">Enter Email / Phone No</label> --}}
                                <input type="text" id="phNum" name="ph_number" placeholder="Enter Email / Phone No"
                                    value="<?= isset($inputData) ? $inputData : '' ?>" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            <div class="form-check mb-4">
                                <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_SITE_KEY') }}"></div>
                            </div>
                            <div class="form-check mb-4 text-start">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault"> By signing up, you agree to the <a
                                        href="{{ route('homepage_termconditions') }}" target="_blank">terms of
                                        service</a></label>
                            </div>
                            <button type="submit" id="submitSignupForm" class="btn default-btn btn-lg w-100">Sign
                                Up</button>
                        </form>
                        <div class="bottom-text text-center my-3 text-muted"> Already have an account?
                            <a href="{{ route('homepage_login') }}" class="fw-medium text-decoration-underline">Sign In</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered sign-up-page-modal">
            <div class="modal-content">
                <div class="modal-body pb-5 px-5 text-center">
                    <div class="px-5 pt-3 pb-3 text-center border-bottom-1p">
                        <img class="modal-profile-profile-img pb-3"
                            src="{{ asset('assets-frontend/img/User-img-login-modal.png') }}" alt="">
                        <h3>You are an existing user. <br> Log in to continue</h3>
                        {{-- <p class="mb-1 pt-2">Log in to react the article .</p> --}}

                    </div>

                    <form action="#" method="post" class="register-form" id="loginPost">
                        @csrf
                        <div class="form-group form-group-edited mb-4">
                            {{-- <label class="required">Enter Email / Phone No</label> --}}
                            <input type="text" id="user_name" class="form-control" placeholder="Enter Email / Phone No"
                                value="<?= isset($inputData) ? $inputData : '' ?>" name="ph_number">
                            <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                        </div>
                        <div class="form-group form-group-edited mb-4">
                            {{-- <label class="required">Password</label> --}}
                            <input type="password" class="form-control password" id="user_password" name="password"
                                placeholder="Enter Password" autocomplete="off">
                            <i class="fa fa-eye-slash eye-icon"></i>
                            <div class="invalid-feedback text-start">Password didn't match</div>
                        </div>

                        <button type="submit" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign
                            in</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    Snackbar.show({
                        text: "{{ $error }}",
                        pos: 'bottom-center',
                        showAction: false,
                        duration: 3000
                    });
                    new Notify({
                        status: 'error',
                        title: "Validation Error",
                        text: "{{ $error }}",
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
                @endforeach
            @endif
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            function formSubmit(e) {
                e.preventDefault();
                if ($('#user_name').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Phone Number or Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_name').focus();
                } else if ($('#user_password').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Password To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_password').focus();
                } else {

                    console.log("final stage");
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formdata = new FormData($('#loginPost')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('homepage_login_post') }}",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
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
                                setInterval(function() {
                                    window.location.href = window.location.origin +
                                        "/dashboard"
                                }, 3000);
                            } else if (response.status == 404) {
                                $('#user_password').addClass('is-invalid');
                                $(e.target).attr('disabled', false);
                                $(e.target).text('');
                                $(e.target).text('Sign in');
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
                            } else {
                                $('#user_password').addClass('is-invalid');
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).text("Sign in");
                                new Notify({
                                    status: 'error',
                                    title: 'Invalid Input Data',
                                    text: 'Please Enter Valid Input Data',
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
                            }
                        }
                    });
                }
            }
            $('#loginPost').on('submit', function(event) {
                formSubmit(e);
            });
            $('#submitLoginForm').on('click', function(e) {
                formSubmit(e);
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            @if (isset($exist))
                var showModal = @json($exist);
                if (showModal == true) {
                    // console.log(showModal);
                    var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                        keyboard: false
                    });
                    deleteCategory.show();
                    $('#deleteCategory').on('shown.bs.modal', function() {
                        setTimeout(function() {
                            $('#user_password').focus();
                        }, 500);
                    });
                }
            @endif
            $('#user_password').keypress(function(e) {
                $('#user_password').removeClass('is-invalid');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#phNum').focus();
            $('#flexCheckDefault').on('click', function(e) {
                if ($('#flexCheckDefault').hasClass('is-invalid')) {
                    $('#flexCheckDefault').removeClass('is-invalid');
                }
            });

            $('#submitSignupForm').click(function(e) {
                e.preventDefault();
                validateAndSubmit(e);
            });
            $('#phNum').keypress(function(e) {
                if ($('#phNum').hasClass('is-invalid')) {
                    $('#phNum').removeClass('is-invalid');
                }
                if (e.which == 13) {
                    e.preventDefault();
                    validateAndSubmit();
                }
            });

            function validateAndSubmit(e) {
                // e.preventDefault();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                var noRegex = /^\d+$/;
                var letterRegex = /[a-zA-Z]/;
                var inputVal = $('#phNum').val();
                var checkIN = noRegex.test(inputVal);
                var checkIE = letterRegex.test(inputVal) || emailRegex.test(inputVal);
                var recaptchaResponse = grecaptcha.getResponse();

                if (inputVal === "") {
                    Snackbar.show({
                        text: 'Please Enter Email or Phone Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                } else if (checkIN && inputVal.length != 10) {
                    Snackbar.show({
                        text: 'Please Enter a Valid 10-digit Phone Number',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                    $('.invalid-feedback').text('Enter valid Phone Number');
                } else if ((checkIE) && !(emailRegex.test(inputVal))) {
                    Snackbar.show({
                        text: 'Please Enter a Valid Email Id',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                    $('.invalid-feedback').text('Enter valid Email Id');
                }  else if (recaptchaResponse.length === 0) {
                    Snackbar.show({
                        text: 'Please complete the CAPTCHA verification',
                        pos: 'bottom-center'
                    });
                } else if (!$('#flexCheckDefault').is(':checked')) {
                    Snackbar.show({
                        text: 'Please agree to the terms of service to continue',
                        pos: 'bottom-center'
                    });
                    $('#flexCheckDefault').addClass('is-invalid');
                } else {
                    $('#submitSignupForm').text("");
                    $('#submitSignupForm').attr('disabled', true);
                    $('#submitSignupForm').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    $('#ByNumberSignUpForm').submit();
                    // console.log("in submit phase");
                }
            }
        });
    </script>
@endsection
