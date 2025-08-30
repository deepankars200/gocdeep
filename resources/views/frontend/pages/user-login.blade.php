@extends('frontend.layout.master_layout2')
@section('main-content')
    <!-- Modern Login Page -->
    <style>
        .login-hero-section {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-hero-inner {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 32px 0 rgba(1, 111, 169, 0.10);
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            max-width: 1100px;
            min-height: 600px;
            margin: 0;
            overflow: hidden;
            align-self: center;
        }

        .login-hero-left {
            background: #eaf6fb;
            flex: 0 0 450px;
            max-width: 450px;
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
        }

        .login-hero-left img {
            width: 400px;
            height: 400px;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .login-hero-right {
            flex: 1 1 0%;
            min-width: 300px;
            padding: 2rem 2rem 2rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-width: 450px;
        }

        .login-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #234;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .login-subtitle {
            font-size: 1rem;
            color: #555;
            margin-bottom: 0.7rem;
            text-align: center;
        }

        .login-social-row {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.7rem;
        }

        .login-social-btn {
            flex: 1 1 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #f7fafc;
            border-radius: 8px;
            padding: 0.5rem 0.5rem;
            font-weight: 600;
            color: #234;
            border: 1px solid #e3e8ee;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
            text-decoration: none;
            justify-content: center;
            font-size: 0.98rem;
        }

        .login-social-btn:hover {
            background: #016fa9;
            color: #fff;
        }

        .login-or {
            display: flex;
            align-items: center;
            margin: 5px 0 10px;
        }

        .login-or hr {
            flex: 1;
            border: none;
            border-top: 1px solid #e3e8ee;
            margin: 0 0.7rem;
        }

        .login-or span {
            font-weight: 600;
            color: #888;
            font-size: 1rem;
        }

        .login-form .form-control {
            border-radius: 7px;
            font-size: 1.02rem;
            padding: 0.5rem 0.7rem;
            margin-bottom: 0.7rem;
            height: 35px;
        }

        .login-form .form-check-label {
            font-size: 0.95rem;
            color: #555;
        }

        .login-form .btn {
            border-radius: 7px;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.5rem 0;
            margin-top: 0.3rem;
        }

        .login-bottom-text {
            text-align: center;
            margin-top: 1rem;
            color: #888;
            font-size: 0.95rem;
        }

        .login-bottom-text a {
            color: #016fa9;
            text-decoration: underline;
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .login-hero-section {
                padding: 1rem 0.5rem;
            }
            
            .login-hero-inner {
                flex-direction: column;
                max-width: 98vw;
                min-height: auto;
            }

            .login-hero-left,
            .login-hero-left img {
                display: none !important;
            }

            .login-hero-right {
                padding: 2rem 1.5rem;
                max-width: 100%;
            }
        }
    </style>
    <div class="login-hero-section">
        <div class="login-hero-inner">
            <div class="login-hero-left d-flex align-items-center justify-content-center">
                <img src="{{ asset('assets/images/login.png') }}" alt="Login" />
            </div>
            <div class="login-hero-right">
                <div class="login-title">Sign in to your <span class="style-line">account!</span></div>
                <div class="login-subtitle">Create your account, no credit card required</div>
                <div class="login-social-row">
                    <a href="#" class="login-social-btn"><i class="fa fa-linkedin text-main-color fs-5"></i>
                        LinkedIn</a>
                    <a href="#" class="login-social-btn"><i class="fa fa-google fs-5"></i> Google</a>
                </div>
                <div class="login-or">
                    <hr><span>Or</span>
                    <hr>
                </div>
                <form action="#" method="post" class="login-form" id="loginPost">
                    @csrf
                    <input type="text" id="user_name" class="form-control" placeholder="Enter Email / Phone No"
                        value="@isset($via){{ $via }}@endisset" name="ph_number">
                    <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                    <input type="password" id="user_password" class="form-control password" value=""
                        placeholder="Enter Password" name="password" autocomplete="off">
                    <div class="invalid-feedback text-start">Enter your valid password</div>
                    <div class="form-check mb-3 text-start d-flex justify-content-between align-items-center"
                        style="font-size: 0.92rem;">
                        <div>
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault" style="font-size: 0.92rem;"> Remember me
                                next time </label>
                        </div>
                        <a href="{{ route('user_forgot_password') }}"
                            style="font-size: 0.92rem; text-decoration: underline; color: #016fa9; font-weight: 500;">Reset
                            Password</a>
                    </div>
                    <button type="submit" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign in</button>
                </form>
                <div class="login-bottom-text">Don't have an account?
                    <a href="{{ route('homepage_signup') }}">Sign Up</a>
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
