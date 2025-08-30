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
                    <div class="sign-up-content d-flex flex-column justify-content-center ">
                        <h3 class="text-center">Sign in into your <span class="style-line">account!</span></h3>
                        <p class="mt-2 mb-2 text-center">Create your account, no credit card required</p>
                        <a href="">
                            <div class="sign-in-with-btn d-flex align-items-center mt-3 gap-2">
                                <i class="fa fa-linkedin text-main-color fs-5  p-2"></i>
                                <p class="fs-5">Sign in with Linkedln</p>
                            </div>
                        </a>
                        <a href="">
                            <div class="sign-in-with-btn d-flex align-items-center mt-3 gap-2">
                                <i class="fa fa-google fs-5 p-2 "></i>
                                <p class="fs-5">Sign in with Google</p>
                            </div>
                        </a>
                        <span class="mt-3 text-muted fs-6 text-center">We won't post anything without your permission and
                            your personal details are kept private</span>
                        <div class="align-items-center d-flex my-4">
                            <hr class="flex-grow-1 m-0"> <span class="fs-5 fw-bold px-3 text-dark ">Or</span>
                            <hr class="flex-grow-1 m-0">
                        </div>
                      
                        <form action="#" method="post" class="register-form" id="loginPost">
                            @csrf
                            <div class=" form-group-edited mb-4">
                                {{-- <label class="required ">Enter Email / Phone No</label> --}}
                                <input type="text" id="user_name" class="form-control" placeholder="Enter Email / Phone No"
                                    value="@isset($via){{ $via }}@endisset" name="ph_number">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            <div class=" form-group-edited mb-4">
                                {{-- <label class="required ">Password</label> --}}
                                <input type="password" id="user_password" class="form-control password" value="" placeholder="Enter Password"
                                    name="password" autocomplete="off">
                                <i class="fa fa-eye-slash eye-icon"></i>
                                <div class=" invalid-feedback text-start">Enter your valid password</div>
                            </div>
                            <div class="form-check mb-4 text-start">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault"> Remember me next time </label>
                            </div>
                            <button type="submit" id="submitLoginForm" class="btn default-btn btn-lg w-100">Sign
                                in</button>
                        </form>
                        <div class="bottom-text text-center my-3 text-muted"> Don't have an account?
                            <a href="{{ route('homepage_signup') }}" class="fw-medium text-decoration-underline">Sign Up</a>
                            <br> Remind <a href="{{ route('user_forgot_password') }}"
                                class="fw-medium text-decoration-underline">Password</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('#user_name').focus();
        $('#user_name').keypress(function(e) {
            $('#user_name').removeClass('is-invalid');
        });
        $('#user_password').keypress(function(e) {
            $('#user_password').removeClass('is-invalid');
            $('.eye-icon').show();
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#submitLoginForm').click(function(e) {
                e.preventDefault();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                var noRegex = /^\d+$/;
                var letterRegex = /[a-zA-Z]/;
                var inputVal = $('#user_name').val().trim();
                var checkIN = noRegex.test(inputVal);
                var checkIE = letterRegex.test(inputVal) || emailRegex.test(inputVal);
                if ($('#user_name').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Email or Phone No To Continue',
                        pos: 'bottom-center'
                    });
                    $('#user_name').addClass('is-invalid');
                    $('#user_name').parent().find('.invalid-feedback').text('');
                    $('#user_name').parent().find('.invalid-feedback').text(
                        'Enter Email or Phone No To Continue');
                    $('#user_name').focus();
                } else {
                    if (checkIN && inputVal.length != 10) {
                        Snackbar.show({
                            text: 'Please Enter a Valid 10-digit Phone Number',
                            pos: 'bottom-center'
                        });
                        $('#user_name').addClass('is-invalid');
                        $('#user_name').parent().find('.invalid-feedback').text('');
                        $('#user_name').parent().find('.invalid-feedback').text('Enter valid Phone Number');
                    } else if ((checkIE) && !(emailRegex.test(inputVal))) {
                        Snackbar.show({
                            text: 'Please Enter a Valid Email Id',
                            pos: 'bottom-center'
                        });
                        $('#user_name').addClass('is-invalid');
                        $('#user_name').parent().find('.invalid-feedback').text('');
                        $('#user_name').parent().find('.invalid-feedback').text('Enter valid Email Id');
                    } else if ($('#user_password').val().trim() == '') {
                        Snackbar.show({
                            text: 'Please Enter Password To Continue',
                            pos: 'bottom-center'
                        });
                        $('.eye-icon').hide();
                        $('#user_password').addClass('is-invalid');
                        $('#user_password').parent().find('.invalid-feedback').text('');
                        $('#user_password').parent().find('.invalid-feedback').text('Enter Valid Password');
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
                            url: "{{ route('homepage_login_post', ['source' => 'login']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                console.log(response)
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
                                    }, 2000);
                                } else if (response.status == 404) {
                                    $('#user_name').addClass('is-invalid');
                                    $('#user_name').parent().find('.invalid-feedback').text('');
                                    $('#user_name').parent().find('.invalid-feedback').text(
                                        'Enter valid Email Id Or Phone No');
                                    $('.eye-icon').hide();
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').val('');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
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
            });
        });
    </script>
@endsection
