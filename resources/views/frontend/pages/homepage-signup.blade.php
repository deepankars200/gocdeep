<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Sign Up | Gods Own Child</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta NAME="robots" CONTENT="noindex,nofollow">
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/snackbar.css') }}">
    <script src="{{ asset('assets/js/snackbar.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.css" />

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.js"></script>
    <style>
        :root {
            --primary-color: #0d96e4;
            --secondary-color: #0d96e4;
            --black: #000000;
            --white: #ffffff;
            --gray: #efefef;
            --gray-2: #757575;
            --facebook-color: #4267B2;
            --google-color: #DB4437;
            --twitter-color: #1DA1F2;
            --insta-color: #E1306C;
        }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600&display=swap');

        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100vh;
            overflow: hidden;
        }

        .container {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            height: 100vh;
        }

        .col {
            width: 50%;
        }

        .align-items-center {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .form-wrapper {
            width: 100%;
            max-width: 28rem;
        }

        .form {
            padding: 1rem;
            background-color: var(--white);
            border-radius: 1.5rem;
            width: 100%;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            transform: scale(0);
            transition: .5s ease-in-out;
            transition-delay: 1s;
        }

        .input-group {
            position: relative;
            width: 100%;
            margin: 1rem 0;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            font-size: 1.4rem;
            color: var(--gray-2);
        }

        .input-group input {
            width: 100%;
            padding: 1rem 3rem;
            font-size: 1rem;
            background-color: var(--gray);
            border-radius: .5rem;
            border: 0.125rem solid var(--white);
            outline: none;
        }

        .input-group input:focus {
            border: 0.125rem solid var(--primary-color);
        }

        .form button {
            cursor: pointer;
            width: 100%;
            padding: .6rem 0;
            border-radius: .5rem;
            border: none;
            background-color: var(--primary-color);
            color: var(--white);
            font-size: 1.2rem;
            outline: none;
        }

        .form p {
            margin: 1rem 0;
            font-size: .7rem;
        }

        .flex-col {
            flex-direction: column;
        }

        .social-list {
            margin: 2rem 0;
            padding: 1rem;
            border-radius: 1.5rem;
            width: 100%;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            transform: scale(0);
            transition: .5s ease-in-out;
            transition-delay: 1.2s;
        }

        .social-list>div {
            color: var(--white);
            margin: 0 .5rem;
            padding: .7rem;
            cursor: pointer;
            border-radius: .5rem;
            cursor: pointer;
            transform: scale(0);
            transition: .5s ease-in-out;
        }

        .social-list>div:nth-child(1) {
            transition-delay: 1.4s;
        }

        .social-list>div:nth-child(2) {
            transition-delay: 1.6s;
        }

        .social-list>div:nth-child(3) {
            transition-delay: 1.8s;
        }

        .social-list>div:nth-child(4) {
            transition-delay: 2s;
        }

        .social-list>div>i {
            font-size: 1.5rem;
            transition: .4s ease-in-out;
        }

        .social-list>div:hover i {
            transform: scale(1.5);
        }

        .facebook-bg {
            background-color: var(--facebook-color);
        }

        .google-bg {
            background-color: var(--google-color);
        }

        .twitter-bg {
            background-color: var(--twitter-color);
        }

        .insta-bg {
            background-color: var(--insta-color);
        }

        .pointer {
            cursor: pointer;
        }

        .container.sign-in .form.sign-in,
        .container.sign-in .social-list.sign-in,
        .container.sign-in .social-list.sign-in>div,
        .container.sign-up .form.sign-up,
        .container.sign-up .social-list.sign-up,
        .container.sign-up .social-list.sign-up>div {
            transform: scale(1);
        }

        .content-row {
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 6;
            width: 100%;
        }

        .text {
            margin: 4rem;
            color: var(--white);
        }

        .text h2 {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 2rem 0;
            transition: 1s ease-in-out;
        }

        .text p {
            font-weight: 600;
            transition: 1s ease-in-out;
            transition-delay: .2s;
        }

        .img img {
            width: 30vw;
            transition: 1s ease-in-out;
            transition-delay: .4s;
        }

        .text.sign-in h2,
        .text.sign-in p,
        .img.sign-in img {
            transform: translateX(-250%);
        }

        .text.sign-up h2,
        .text.sign-up p,
        .img.sign-up img {
            transform: translateX(250%);
        }

        .container.sign-in .text.sign-in h2,
        .container.sign-in .text.sign-in p,
        .container.sign-in .img.sign-in img,
        .container.sign-up .text.sign-up h2,
        .container.sign-up .text.sign-up p,
        .container.sign-up .img.sign-up img {
            transform: translateX(0);
        }

        .container::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            height: 100vh;
            width: 300vw;
            transform: translate(35%, 0);
            background-image: linear-gradient(-45deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            transition: 1s ease-in-out;
            z-index: 6;
            box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
            border-bottom-right-radius: max(50vw, 50vh);
            border-top-left-radius: max(50vw, 50vh);
        }

        .container.sign-in::before {
            transform: translate(0, 0);
            right: 50%;
        }

        .container.sign-up::before {
            transform: translate(100%, 0);
            right: 50%;
        }

        .animate {
            -webkit-animation: ripple 0.4s linear;
            animation: ripple 0.4s linear;
        }

        @-webkit-keyframes ripple {
            100% {
                opacity: 0;
                transform: scale(2.5);
            }
        }

        @keyframes ripple {
            100% {
                opacity: 0;
                transform: scale(2.5);
            }
        }

        @media only screen and (max-width: 425px) {

            .container::before,
            .container.sign-in::before,
            .container.sign-up::before {
                height: 100vh;
                border-bottom-right-radius: 0;
                border-top-left-radius: 0;
                z-index: 0;
                transform: none;
                right: 0;
            }

            /* .container.sign-in .col.sign-up {
            transform: translateY(100%);
        } */

            .container.sign-in .col.sign-in,
            .container.sign-up .col.sign-up {
                transform: translateY(0);
            }

            .content-row {
                align-items: flex-start !important;
            }

            .content-row .col {
                transform: translateY(0);
                background-color: unset;
            }

            .pointer {
                text-decoration: underline;
            }

            .pointer:hover {
                color: #0d96e4;
            }

            .col {
                width: 100%;
                position: absolute;
                padding: 2rem;
                background-color: var(--white);
                border-top-left-radius: 2rem;
                border-top-right-radius: 2rem;
                transform: translateY(100%);
                transition: 1s ease-in-out;
            }

            .row {
                align-items: flex-end;
                justify-content: flex-end;
            }

            .form,
            .social-list {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }

            .text {
                margin: 0;
            }

            .text p {
                display: none;
            }

            .text h2 {
                margin: .5rem;
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div id="container" class="container">

        <div class="row">

            <div class="col align-items-center flex-col sign-up">
                <div class="form-wrapper align-items-center">
                    <div class="form sign-up">
                        <form action="#" method="post" id="createUserForm">
                            @csrf
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bxs-user'></i></span>
                                <input type="text" name="fname" id="first_name" class="form-control"
                                    placeholder="First name">
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bxs-user'></i></span>
                                <input type="text" name="lname" id="last_name" class="form-control"
                                    placeholder="Last name">
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bx-mail-send'></i></span>
                                <input type="email" name="email" id="email" class="form-control"
                                    placeholder="Email">
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='las la-phone-volume'></i></span>
                                <input type="number" name="phone" id="phone" class="form-control"
                                    placeholder="phone number">
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bxs-lock-alt'></i></span>
                                <input type="password" name="password" id="pass" class="form-control"
                                    placeholder="Password">
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bxs-lock-alt'></i></span>
                                <input type="password" name="cpass" id="cpass" class="form-control"
                                    placeholder="Confirm password">
                            </div>
                            <button type="button" class="btn btn-primary" id="create_user">
                                Sign up
                            </button>
                        </form>
                        <p>
                            <span style="font-size: 15px; font-weight:bold">
                                Already have an account?
                            </span>
                            <a href="{{ route('homepage_login') }}">
                                <b class="pointer" style="font-size: 15px">Signin</b></a>
                            <span style="font-size:15px; text-decoration: none; font-weight:bold">here</span>

                        </p>
                    </div>
                </div>

            </div>
            <div class="col align-items-center flex-col sign-in">
                <div class="form-wrapper align-items-center">
                    <div class="form sign-in">
                        <form action="#" method="post" id="loginUserForm">
                            @csrf
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bxs-user'></i></span>
                                <input type="text" name="email" id="login_email" class="form-control" placeholder="User name/Email">
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class='bx bxs-lock-alt'></i></span>
                                <input type="password" name="password" id="login_pass" class="form-control" placeholder="Password">
                            </div>
                            <button class="btn btn-primary" id="login_user">
                                Sign in
                            </button>
                        </form>
                        <p>
                            <b style="font-size: 15px; font-weight:bold;">
                                Forgot password?
                            </b>
                        </p>
                        <p>
                            <span style="font-size: 15px;font-weight:bold;">
                                Don't have an account?
                            </span>
                            <b onclick="toggle()" class="pointer" style="font-size: 15px; font-weight:bold;">
                                Signup here
                            </b>
                        </p>
                    </div>
                </div>
                <div class="form-wrapper">

                </div>
            </div>

        </div>

        <div class="row content-row">

            <div class="col align-items-center flex-col">
                <div class="img sign-in">

                </div>
                <div class="text sign-in">

                    <h2>Welcome</h2>
                </div>


            </div>
            <div class="col align-items-center flex-col">
                <div class="img sign-up"></div>
                <div class="text sign-up">
                    <h2>Join with us</h2>
                    <div class="img sign-up">
                        <img src="{{ asset('img/logo.webp') }}" class="mt-5" alt="Logo">
                    </div>
                </div>
            </div>


        </div>

    </div>
</body>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="{{ asset('assets/js/plugins.js') }}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).on('click', '#login_user', function(e) {
        e.preventDefault();
        if ($('#login_email').val() == "") {
            Snackbar.show({
                text: 'Please Enter UserName To Continue',
                pos: 'bottom-center'
            });
            $('#login_email').focus();
        } else if ($('#login_pass').val() == "") {
            Snackbar.show({
                text: 'Please Enter Password To Continue',
                pos: 'bottom-center'
            });
            $('#login_pass').focus();
        } else{
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
            var formData = new FormData($('#loginUserForm')[0]);
            $.ajax({
                type:"post",
                url: "{{ route('homepage_login_post') }}",
                data: formData,
                processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +"/"
                        }else {
                        window.location.href = window.location.origin + "/login?success=failed"
                    }
                    }
            })
        }
    });
</script>
{{-- message tab start --}}
<script>
    $(document).ready(function() {
            @if (request()->success == 'failed')
                new Notify({
                    status: 'Failed',
                    title: 'Login Error',
                    text: 'Login details are not valid',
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
{{-- message tab end --}}
<script>
    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    function validatePhone(phone) {
        var number = phone.trim();
        var phoneRegex = /^\d{10}$/;
        return phoneRegex.test(number);
    }

    function validatePassword(pass) {
        var password = pass.trim();
        return password.length > 7;
    }

    function validateCPassword(cpas, pas) {
        var cpas = cpas;
        var pas = pas;
        // console.log(cpas);
        // console.log(pas);
        if (cpas === pas) {
            return true;
        } else {
            return false;
        }
    }
</script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).on('click', '#create_user', function(e) {
        e.preventDefault();
        if ($('#first_name').val() == "") {
            Snackbar.show({
                text: 'Please Enter First Name To Continue',
                pos: 'bottom-center'
            });
            $('#product_name').focus();
        } else if ($('#last_name').val() == "") {
            Snackbar.show({
                text: 'Please Enter Last Name To Continue',
                pos: 'bottom-center'
            });
            $('#last_name').focus();
        } else if ($('#email').val() == "") {
            Snackbar.show({
                text: 'Please Enter Email To Continue',
                pos: 'bottom-center'
            });
            $('#email').focus();
        } else if (!validateEmail($('#email').val())) {
            Snackbar.show({
                text: 'Please Enter Valid Email To Continue',
                pos: 'bottom-center'
            });
            $('#email').focus();
        } else if ($('#phone').val() == "") {
            Snackbar.show({
                text: 'Please Enter Phone Number To Continue',
                pos: 'bottom-center'
            });
            $('#phone').focus();
        } else if (!validatePhone($('#phone').val())) {
            Snackbar.show({
                text: 'Please Enter Valid 10-digit Number',
                pos: 'bottom-center'
            });
            $('#phone').focus();
        } else if ($('#pass').val() == "") {
            Snackbar.show({
                text: 'Please Enter Password To Continue',
                pos: 'bottom-center'
            });
            $('#pass').focus();
        } else if ($('#pass').val() == "") {
            Snackbar.show({
                text: 'Please Enter Password To Continue',
                pos: 'bottom-center'
            });
            $('#pass').focus();
        } else if (!validatePassword($('#pass').val())) {
            Snackbar.show({
                text: 'Password Length Must Be Greater Than 7',
                pos: 'bottom-center'
            });
            $('#pass').focus();
        } else if ($('#cpass').val() == "") {
            Snackbar.show({
                text: 'Please Enter Confirm Password To Continue',
                pos: 'bottom-center'
            });
            $('#pass').focus();
        } else if (!validateCPassword($('#cpass').val(), $('#pass').val())) {
            Snackbar.show({
                text: "Password did n't Match",
                pos: 'bottom-center'
            });
            $('#pass').focus();
        } else {
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
            var formData = new FormData($('#createUserForm')[0]);
            $.ajax({
                type: "post",
                url: "{{ route('homepage_signup_post') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        window.location.href = window.location.origin + "/login"
                    }
                }
            });
        }
    });
</script>

<script>
    let container = document.getElementById('container');
    toggle = () => {
        container.classList.toggle('sign-in');
        container.classList.toggle('sign-up');
    }

    container.classList.remove('sign-in');
    container.classList.add('sign-up');
</script>

</html>
