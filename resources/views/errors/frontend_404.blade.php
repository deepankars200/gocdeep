<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none">

<head>
    <meta charset="utf-8" />
    <title>404 Error | {{ productAdminInfo()['project_page_title'] }}</title>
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
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/aos.css') }}">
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
    <!-- Page Loader -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="loader"></div>
        </div>
    </div>
    <!-- /.Page Loader -->
    <!-- Start 404 Page Area -->
    <section class="page-error-area ptb-40">
        <div class="container-fluid">
            <div class="page-error-content">
                <img class="height-480" src="{{ asset('assets-frontend/img/error.png') }}" alt="image" data-aos="fade-up" data-aos-duration="1200">
                <h3 data-aos="fade-up" data-aos-duration="1400">Error 404 : Page Not Found</h3>
                <p data-aos="fade-up" data-aos-duration="1600">The page you are looking for might have been removed had
                    its name changed or is temporarily unavailable.</p>
                <a data-aos="fade-up" data-aos-duration="1800" href="index.html" class="default-btn icon">
                    <i class='bx bx-home-circle'></i>
                    Return to Prev. Page
                </a>
                <p class="mt-2"data-aos="fade-up" data-aos-duration="2000"><a href="index.php">Home</a> | <a href="shorts.php">Daily Shorts</a> | <a
                        href="info-graphics.php"></a> | <a href="listicles.php">Listicles</a> | <a
                        href="healthforum.php">Health Forum</a></p>
            </div>
        </div>
    </section>
    <!-- End 404 Page Area  -->
    <!-- Optional JavaScript -->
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
    <script src="{{ asset('assets/js/snackbar.js') }}"></script>
    <script src="{{ asset('assets-frontend/js/main.js') }}"></script>
    <!-- Flatpickr calender -->
    <script src="{{ asset('assets-frontend/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets-frontend/js/jquery-3.5.1.min.js') }}"></script>
    <!----------------------------------------------------------------- silck jas-------------------------------------- -->
    <script src="{{ asset('assets-frontend/js/slick.js') }}"></script>
    <script src="{{ asset('assets-frontend/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('assets-frontend/js/simple-notify.min.js') }}"></script>
    <script src="{{ asset('assets-frontend/js/custom.js') }}"></script>
</body>

</html>
