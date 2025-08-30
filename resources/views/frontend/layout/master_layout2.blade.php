<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ get_meta_page_data()['title'] }}</title>
    {{-- <meta name="description" content={{ get_meta_page_data() }}> --}}
    <meta name="description" content="{{ get_meta_page_data()['description'] }}">
    <meta name="keywords" content="{{ get_meta_page_data()['keywords'] }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- <meta NAME="robots" CONTENT="noindex,nofollow"> --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">
    @yield('meta')
    {{-- new start --}}
    <!-- BOOTSTRAP CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/bootstrap.min.css') }}">
    <!-- OWL THEME DEFAULT CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/owl.theme.default.min.css') }}">
    <!-- OWL CAROUSEL CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/owl.carousel.min.css') }}">
    <!-- MAGNIFIC POPUP CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/magnific-popup.min.css') }}">
    <!-- ANIMATE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/animate.css') }}">
    <!-- BOXICONS CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/boxicons.min.css') }}">
    <!-- FONT AWESOME CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/font-awesome.min.css') }}">
    <!-- FONT AWESOME2 CSS -->
    <!-- <link rel="stylesheet" href="./assets/css/all.min.css"> -->
    <!-- Remixicon CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/remixicon.css') }}">
    <!-- NICE SELECT CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/nice-select.css') }}">
    <!-- ODOMETER CSS-->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/odometer.css') }}">
    <!-- Data Aos CSS-->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/aos.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/snackbar.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/snackbar.css') }}">
    <!-- STYLE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/style.css') }}">
    <!-- RESPONSIVE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/responsive.css') }}">
    <!-- FOOTER CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/footer.css') }}">
    <!-- flatpickr calender -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/libs/flatpickr/themes/airbnb.css') }}">
    <!-- ABOUT PAGE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/about.css') }}">
    {{-- new end --}}
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/simple-notify.min.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    @php
        // dd(request()->route()->uri);
    @endphp
    @if (request()->route()->uri == 'login' ||
            request()->route()->uri == 'signup' ||
            request()->route()->uri == 'user-forgot-password' ||
            request()->route()->uri == 'user-login-post' ||
            request()->route()->uri == 'user-login-post/{source?}' ||
            request()->route()->uri == 'user-forgot-password-success' ||
            request()->route()->uri == 'user-forgot-password-otp' ||
            request()->route()->uri == 'user-reset-password' ||
            request()->route()->uri == 'user-details-form' ||
            request()->route()->uri == 'user-forgot-password-otpv' ||
            request()->route()->uri == 'user-reset-password-success')
        @include('frontend.include.small-header')
    @else
        @include('frontend.include.header1')
    @endif
    @yield('main-content')
    @if (request()->route()->uri == 'login' ||
            request()->route()->uri == 'signup' ||
            request()->route()->uri == 'user-forgot-password' ||
            request()->route()->uri == 'user-login-post' ||
            request()->route()->uri == 'user-login-post/{source?}' ||
            request()->route()->uri == 'user-forgot-password-success' ||
            request()->route()->uri == 'user-forgot-password-otp' ||
            request()->route()->uri == 'user-reset-password' ||
            request()->route()->uri == 'user-details-form' ||
            request()->route()->uri == 'user-forgot-password-otpv' ||
            request()->route()->uri == 'user-reset-password-success')
        @include('frontend.include.small-footer')
    @else
        @include('frontend.include.footer2')
    @endif
</body>
{{-- new start --}}
<!-- JQUERY.SLIM.MIN.JS -->
<script src="{{ asset('assets-frontend/js/jquery.slim.min.js') }}"></script>
<!-- POPPER JS -->
<script src="{{ asset('assets-frontend/js/popper.min.js') }}"></script>
<!-- BOOTSTRAP JS -->
<script src="{{ asset('assets-frontend/js/bootstrap.min.js') }}"></script>
<!-- WOW JS -->
<script src="{{ asset('assets-frontend/js/wow.min.js') }}"></script>
<!-- OWL CAROUSEL JS -->
<script src="{{ asset('assets-frontend/js/owl.carousel.js') }}"></script>
<!-- MAGNIFIC POPUP JS -->
<script src="{{ asset('assets-frontend/js/magnific-popup.min.js') }}"></script>
<!-- NICE SELECT JS -->
<script src="{{ asset('assets-frontend/js/jquery.nice-select.min.js') }}"></script>
<!-- APPEAR JS -->
<script src="{{ asset('assets-frontend/js/jquery.appear.js') }}"></script>
<!-- ODOMETER JS -->
<script src="{{ asset('assets-frontend/js/odometer.min.js') }}"></script>
<!-- Data Aos JS -->
<script src="{{ asset('assets-frontend/js/aos.js') }}"></script>
<!-- MAIN JS -->
{{-- <script src="{{ asset('assets/js/snackbar.js') }}"></script> --}}
<script src="{{ asset('assets-frontend/js/snackbar.js') }}"></script>
<script src="{{ asset('assets-frontend/js/main.js') }}"></script>
<!-- Flatpickr calender -->
<script src="{{ asset('assets-frontend/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/jquery-3.5.1.min.js') }}"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script> --}}
<!----------------------------------------------------------------- silck jas-------------------------------------- -->
<script src="{{ asset('assets-frontend/js/slick.js') }}"></script>
<script src="{{ asset('assets-frontend/js/jquery.zoom.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/simple-notify.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/custom.js') }}"></script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
{{-- new end --}}
@yield('script')

<!-- Scripts -->
<script src="{{ asset('assets-frontend/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/wow.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/meanmenu.js') }}"></script>
<script src="{{ asset('assets-frontend/js/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/form-validator.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/contact-form-script.js') }}"></script>
<script src="{{ asset('assets-frontend/js/banner.js') }}"></script>

</html>
