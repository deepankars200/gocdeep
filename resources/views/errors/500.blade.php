<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none">

<head>
    <meta charset="utf-8" />
    <title>500 Error | {{productAdminInfo()['project_page_title'] }}</title>

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="../../../css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">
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
    <link rel="stylesheet" href="{{ asset('assets/css/snackbar.css') }}">
    <!-- STYLE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/style.css') }}">
    <!-- RESPONSIVE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/responsive.css') }}">
    <!-- flatpickr calender -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/libs/flatpickr/themes/airbnb.css') }}">
    {{-- new end --}}
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/simple-notify.min.css') }}">

</head>
<body>

    <!-- auth-page wrapper -->
    <section class="page-error-area  ptb-40">
        <div class="container-fluid">
            <div class="page-error-content">
                <img class="height-480"  src="{{ asset('assets-frontend/img/500-error.png') }}" id="error500" style="height: 50vh"  alt="image" data-aos="fade-up" data-aos-duration="1200">
                <h3 data-aos="fade-up"
                    data-aos-duration="1400">Error 404 : Page Not Found</h3>
                <p data-aos="fade-up"
                    data-aos-duration="1600">The page you are looking for might have been removed had its name changed or is temporarily unavailable.</p>
                <a data-aos="fade-up"
                    data-aos-duration="1800" href="index.html" class="default-btn icon">
                    <i class='bx bx-home-circle'></i>
                    Return to Prev. Page
                </a>
                <p data-aos="fade-up" data-aos-duration="2500" class="mt-2"><a href="index.php">Home</a> | <a href="shorts.php">Daily Shorts</a> | <a href="info-graphics.php">Infographics</a> | <a href="listicles.php">Listicles</a> | <a href="healthforum.php">Health Forum</a></p>
            </div>
        </div>
    </section>
    <!-- end auth-page-wrapper -->

</body>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('assets/js/plugins.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('assets/libs/jsvectormap/maps/world-merc.js') }}"></script> --}}
    <script src="{{ asset('assets/libs/swiper/swiper-bundle.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/pages/dashboard-ecommerce.init.js') }}"></script> --}}

    <script src="{{ asset('assets/js/app.js') }}"></script>
</html>
