<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none">

<head>
    <meta charset="utf-8" />
    <meta NAME="robots" CONTENT="noindex,nofollow">
    {{-- zz --}}
    <title>Dashboard | {{ productAdminInfo()['project_page_title'] }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta NAME="robots" CONTENT="noindex,nofollow">
    @yield('meta')
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">
    <!-- nouisliderribute css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/nouislider/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/gridjs/theme/mermaid.min.css') }}">
    <!-- jsvectormap css -->
    <link href="{{ asset('assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />
    <!--Swiper slider css-->
    <link href="{{ asset('assets/libs/swiper/swiper-bundle.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Layout config Js -->
    <script src="{{ asset('assets/js/layout.js') }}"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="{{ asset('assets/css/snackbar.css') }}">
    <script src="{{ asset('assets/js/snackbar.js') }}"></script>
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.css" />

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.js"></script>
    <script>
        sessionStorage.setItem("data-preloader", "enable");
    </script>
</head>

<body>
    <style>
        .pl {
            display: block;
            margin: auto;
            width: 16em;
            height: auto;
        }

        .pl line {
            animation-duration: 3s;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
        }

        .pl__line1,
        .pl__line9 {
            animation-name: line1;
        }

        .pl__line2,
        .pl__line8 {
            animation-name: line2;
        }

        .pl__line3,
        .pl__line7 {
            animation-name: line3;
        }

        .pl__line4,
        .pl__line6 {
            animation-name: line4;
        }

        .pl__line5 {
            animation-name: line5;
        }

        /* Dark theme */
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: hsl(var(--hue), 90%, 10%);
                --fg: hsl(var(--hue), 90%, 90%);
            }
        }

        /* Animations */
        @keyframes line1 {

            from,
            8% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            18% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            28% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            38% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            48% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            53% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            56% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            60% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            70% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            80% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            90% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line2 {

            from,
            6% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            16% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            26% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            36% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            46% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            51% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            54% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            58% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            68% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            78% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            88% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            98%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line3 {

            from,
            4% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            14% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            24% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            34% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            44% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            49% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            52% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            56% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            66% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            76% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            86% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            96%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line4 {

            from,
            2% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            12% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            22% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            32% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            42% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            47% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            50% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            54% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            64% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            74% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            84% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            94%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line5 {
            from {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            10% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            20% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            30% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            40% {
                stroke-dashoffset: -16;
                transform: translate(0, 15px);
            }

            50% {
                stroke-dashoffset: -31;
                transform: translate(0, -48px);
            }

            58% {
                stroke-dashoffset: -31;
                transform: translate(0, 8px);
            }

            65% {
                stroke-dashoffset: -31.99;
                transform: translate(0, -24px);
            }

            71.99% {
                animation-timing-function: steps(1);
                stroke-dashoffset: -31.99;
                transform: translate(0, -16px);
            }

            72% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            82% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            92%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        .svgD {
            display: flex;
            font: 1em/1.5 sans-serif;
            /* height: 100vh; */


        }
    </style>

    <!-- Begin page -->
    <div id="layout-wrapper">
        <div id="preloader"
            style="background: rgba(0, 0, 0, 0.4); position: fixed; top: 0; left: 0; right: 0; bottom: 0; display: flex; justify-content: center; align-items: center;">
            <svg class="pl" viewBox="0 0 128 128" width="128px" height="128px">
                <defs>
                    <linearGradient id="pl-grad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#000" />
                        <stop offset="100%" stop-color="#fff" />
                    </linearGradient>
                    <mask id="pl-mask">
                        <rect x="0" y="0" width="128" height="128" fill="url(#pl-grad)" />
                    </mask>
                </defs>
                <g stroke-linecap="round" stroke-width="8" stroke-dasharray="32 32">
                    <g stroke="hsl(193,90%,50%)">
                        <line class="pl__line1" x1="4" y1="48" x2="4" y2="80" />
                        <line class="pl__line2" x1="19" y1="48" x2="19" y2="80" />
                        <line class="pl__line3" x1="34" y1="48" x2="34" y2="80" />
                        <line class="pl__line4" x1="49" y1="48" x2="49" y2="80" />
                        <line class="pl__line5" x1="64" y1="48" x2="64" y2="80" />
                        <g transform="rotate(180,79,64)">
                            <line class="pl__line6" x1="79" y1="48" x2="79" y2="80" />
                        </g>
                        <g transform="rotate(180,94,64)">
                            <line class="pl__line7" x1="94" y1="48" x2="94" y2="80" />
                        </g>
                        <g transform="rotate(180,109,64)">
                            <line class="pl__line8" x1="109" y1="48" x2="109" y2="80" />
                        </g>
                        <g transform="rotate(180,124,64)">
                            <line class="pl__line9" x1="124" y1="48" x2="124" y2="80" />
                        </g>
                    </g>
                    <g stroke="hsl(283,90%,50%)" mask="url(#pl-mask)">
                        <line class="pl__line1" x1="4" y1="48" x2="4" y2="80" />
                        <line class="pl__line2" x1="19" y1="48" x2="19" y2="80" />
                        <line class="pl__line3" x1="34" y1="48" x2="34" y2="80" />
                        <line class="pl__line4" x1="49" y1="48" x2="49" y2="80" />
                        <line class="pl__line5" x1="64" y1="48" x2="64" y2="80" />
                        <g transform="rotate(180,79,64)">
                            <line class="pl__line6" x1="79" y1="48" x2="79" y2="80" />
                        </g>
                        <g transform="rotate(180,94,64)">
                            <line class="pl__line7" x1="94" y1="48" x2="94" y2="80" />
                        </g>
                        <g transform="rotate(180,109,64)">
                            <line class="pl__line8" x1="109" y1="48" x2="109" y2="80" />
                        </g>
                        <g transform="rotate(180,124,64)">
                            <line class="pl__line9" x1="124" y1="48" x2="124" y2="80" />
                        </g>
                    </g>
                </g>
            </svg>
        </div>

        {{-- <div class="svgD">

            <svg class="pl" viewBox="0 0 128 128" width="128px"  height="128px">
                <defs>
                    <linearGradient id="pl-grad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#000" />
                        <stop offset="100%" stop-color="#fff" />
                    </linearGradient>
                    <mask id="pl-mask">
                        <rect x="0" y="0" width="128" height="128" fill="url(#pl-grad)" />
                    </mask>
                </defs>
                <g stroke-linecap="round" stroke-width="8" stroke-dasharray="32 32">
                    <g stroke="hsl(193,90%,50%)">
                        <line class="pl__line1" x1="4" y1="48" x2="4" y2="80" />
                        <line class="pl__line2" x1="19" y1="48" x2="19" y2="80" />
                        <line class="pl__line3" x1="34" y1="48" x2="34" y2="80" />
                        <line class="pl__line4" x1="49" y1="48" x2="49" y2="80" />
                        <line class="pl__line5" x1="64" y1="48" x2="64" y2="80" />
                        <g transform="rotate(180,79,64)">
                            <line class="pl__line6" x1="79" y1="48" x2="79" y2="80" />
                        </g>
                        <g transform="rotate(180,94,64)">
                            <line class="pl__line7" x1="94" y1="48" x2="94" y2="80" />
                        </g>
                        <g transform="rotate(180,109,64)">
                            <line class="pl__line8" x1="109" y1="48" x2="109" y2="80" />
                        </g>
                        <g transform="rotate(180,124,64)">
                            <line class="pl__line9" x1="124" y1="48" x2="124" y2="80" />
                        </g>
                    </g>
                    <g stroke="hsl(283,90%,50%)" mask="url(#pl-mask)">
                        <line class="pl__line1" x1="4" y1="48" x2="4" y2="80" />
                        <line class="pl__line2" x1="19" y1="48" x2="19" y2="80" />
                        <line class="pl__line3" x1="34" y1="48" x2="34" y2="80" />
                        <line class="pl__line4" x1="49" y1="48" x2="49" y2="80" />
                        <line class="pl__line5" x1="64" y1="48" x2="64" y2="80" />
                        <g transform="rotate(180,79,64)">
                            <line class="pl__line6" x1="79" y1="48" x2="79" y2="80" />
                        </g>
                        <g transform="rotate(180,94,64)">
                            <line class="pl__line7" x1="94" y1="48" x2="94" y2="80" />
                        </g>
                        <g transform="rotate(180,109,64)">
                            <line class="pl__line8" x1="109" y1="48" x2="109" y2="80" />
                        </g>
                        <g transform="rotate(180,124,64)">
                            <line class="pl__line9" x1="124" y1="48" x2="124" y2="80" />
                        </g>
                    </g>
                </g>
            </svg>

        </div> --}}

        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="{{ route('index') }}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset('assets/images/logo-sm.png') }}" alt=""
                                        height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('assets/images/logo-dark.png') }}" alt=""
                                        height="17">
                                </span>
                            </a>

                            <a href="{{ route('index') }}" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('assets/images/logo-light.png') }}" alt=""
                                        height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('assets/images/logo-light.png') }}" alt=""
                                        height="17">
                                </span>
                            </a>
                        </div>

                        <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                            id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>

                        <!-- App Search-->
                        <form class="app-search d-none d-md-block">
                            <div class="position-relative">
                                <input type="text" class="form-control" placeholder="Search..."
                                    autocomplete="off" id="search-options" value="">
                                <span class="mdi mdi-magnify search-widget-icon"></span>
                                <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                                    id="search-close-options"></span>
                            </div>
                            <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
                                <div data-simplebar style="max-height: 320px;">
                                    <!-- item-->
                                    <div class="dropdown-header">
                                        <h6 class="text-overflow text-muted mb-0 text-uppercase">Recent Searches</h6>
                                    </div>

                                    <div class="dropdown-item bg-transparent text-wrap">
                                        <a href="{{ route('index') }}"
                                            class="btn btn-soft-secondary btn-sm btn-rounded">how to
                                            setup <i class="mdi mdi-magnify ms-1"></i></a>
                                        <a href="{{ route('index') }}"
                                            class="btn btn-soft-secondary btn-sm btn-rounded">buttons
                                            <i class="mdi mdi-magnify ms-1"></i></a>
                                    </div>
                                    <!-- item-->
                                    <div class="dropdown-header mt-2">
                                        <h6 class="text-overflow text-muted mb-1 text-uppercase">Pages</h6>
                                    </div>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-bubble-chart-line align-middle fs-18 text-muted me-2"></i>
                                        <span>Analytics Dashboard</span>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-lifebuoy-line align-middle fs-18 text-muted me-2"></i>
                                        <span>Help Center</span>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-user-settings-line align-middle fs-18 text-muted me-2"></i>
                                        <span>My account settings</span>
                                    </a>

                                    <!-- item-->
                                    <div class="dropdown-header mt-2">
                                        <h6 class="text-overflow text-muted mb-2 text-uppercase">Members</h6>
                                    </div>

                                    <div class="notification-list">
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="assets/images/users/avatar-2.jpg"
                                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-1">
                                                    <h6 class="m-0">Angela Bernier</h6>
                                                    <span class="fs-11 mb-0 text-muted">Manager</span>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="assets/images/users/avatar-3.jpg"
                                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-1">
                                                    <h6 class="m-0">David Grasso</h6>
                                                    <span class="fs-11 mb-0 text-muted">Web Designer</span>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="assets/images/users/avatar-5.jpg"
                                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-1">
                                                    <h6 class="m-0">Mike Bunch</h6>
                                                    <span class="fs-11 mb-0 text-muted">React Developer</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="text-center pt-3 pb-1">
                                    <a href="pages-search-results.html" class="btn btn-primary btn-sm">View All
                                        Results
                                        <i class="ri-arrow-right-line ms-1"></i></a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown d-md-none topbar-head-dropdown header-item">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                                id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="bx bx-search fs-22"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-search-dropdown">
                                <form class="p-3">
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search ..."
                                                aria-label="Recipient's username">
                                            <button class="btn btn-primary" type="submit"><i
                                                    class="mdi mdi-magnify"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                                data-toggle="fullscreen">
                                <i class='bx bx-fullscreen fs-22'></i>
                            </button>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button"
                                class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                                <i class='bx bx-moon fs-22'></i>
                            </button>
                        </div>

                        <div class="dropdown topbar-head-dropdown ms-1 header-item">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                                id="page-header-notifications-dropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class='bx bx-bell fs-22'></i>
                                <span
                                    class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">3<span
                                        class="visually-hidden">unread messages</span></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-notifications-dropdown">

                                <div class="dropdown-head bg-primary bg-pattern rounded-top">
                                    <div class="p-3">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                            </div>
                                            <div class="col-auto dropdown-tabs">
                                                <span class="badge badge-soft-light fs-13"> 4 New</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="px-2 pt-2">
                                        <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom"
                                            data-dropdown-tabs="true" id="notificationItemsTab" role="tablist">
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#all-noti-tab"
                                                    role="tab" aria-selected="true">
                                                    All (4)
                                                </a>
                                            </li>
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link" data-bs-toggle="tab" href="#messages-tab"
                                                    role="tab" aria-selected="false">
                                                    Messages
                                                </a>
                                            </li>
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link" data-bs-toggle="tab" href="#alerts-tab"
                                                    role="tab" aria-selected="false">
                                                    Alerts
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>

                                <div class="tab-content" id="notificationItemsTabContent">
                                    <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab"
                                        role="tabpanel">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3">
                                                        <span
                                                            class="avatar-title bg-soft-info text-info rounded-circle fs-16">
                                                            <i class="bx bx-badge-check"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-2 lh-base">Your <b>Elite</b> author
                                                                Graphic
                                                                Optimization <span class="text-secondary">reward</span>
                                                                is
                                                                ready!
                                                            </h6>
                                                        </a>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> Just 30 sec
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="all-notification-check01">
                                                            <label class="form-check-label"
                                                                for="all-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative active">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-2.jpg"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Angela Bernier</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Answered to your comment on the cash flow
                                                                forecast's
                                                                graph 🔔.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 48 min
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="all-notification-check02" checked>
                                                            <label class="form-check-label"
                                                                for="all-notification-check02"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3">
                                                        <span
                                                            class="avatar-title bg-soft-danger text-danger rounded-circle fs-16">
                                                            <i class='bx bx-message-square-dots'></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-2 fs-13 lh-base">You have received <b
                                                                    class="text-success">20</b> new messages in the
                                                                conversation
                                                            </h6>
                                                        </a>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 2 hrs
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="all-notification-check03">
                                                            <label class="form-check-label"
                                                                for="all-notification-check03"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-8.jpg"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Maureen Gibson</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.
                                                            </p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 4 hrs
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="all-notification-check04">
                                                            <label class="form-check-label"
                                                                for="all-notification-check04"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="my-3 text-center">
                                                <button type="button"
                                                    class="btn btn-soft-success waves-effect waves-light">View
                                                    All Notifications <i
                                                        class="ri-arrow-right-line align-middle"></i></button>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane fade py-2 ps-2" id="messages-tab" role="tabpanel"
                                        aria-labelledby="messages-tab">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-3.jpg"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">James Lemire</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.
                                                            </p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 30 min
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="messages-notification-check01">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-2.jpg"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Angela Bernier</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Answered to your comment on the cash flow
                                                                forecast's
                                                                graph 🔔.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 2 hrs
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="messages-notification-check02">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check02"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-6.jpg"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Kenneth Brown</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Mentionned you in his comment on 📃
                                                                invoice
                                                                #12501.
                                                            </p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 10 hrs
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="messages-notification-check03">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check03"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="assets/images/users/avatar-8.jpg"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Maureen Gibson</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.
                                                            </p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 3 days
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="" id="messages-notification-check04">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check04"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="my-3 text-center">
                                                <button type="button"
                                                    class="btn btn-soft-success waves-effect waves-light">View
                                                    All Messages <i
                                                        class="ri-arrow-right-line align-middle"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade p-4" id="alerts-tab" role="tabpanel"
                                        aria-labelledby="alerts-tab">
                                        <div class="w-25 w-sm-50 pt-3 mx-auto">
                                            <img src="assets/images/svg/bell.svg" class="img-fluid" alt="user-pic">
                                        </div>
                                        <div class="text-center pb-5 mt-2">
                                            <h6 class="fs-18 fw-semibold lh-base">Hey! You have no any notifications
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    @if (Auth::user()->profile_image == '')
                                        <div class="avatar-sm img-thumbnail rounded-circle flex-shrink-0">
                                            <div class="avatar-title bg-soft-danger text-danger rounded-circle">
                                                {{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}
                                            </div>
                                        </div>
                                    @else
                                        <img class="rounded-circle header-profile-user"
                                            src="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}"
                                            {{ profile_img_error() }} alt="Header Avatar">
                                    @endif
                                    <span class="text-start ms-xl-2">
                                        <span
                                            class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ Auth::user()->name }}</span>
                                        <span
                                            class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ Auth::user()->designation }}</span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome Anna!</h6>
                                <a class="dropdown-item" href="pages-profile.html"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <a class="dropdown-item" href="apps-chat.html"><i
                                        class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Messages</span></a>
                                <a class="dropdown-item" href="apps-tasks-kanban.html"><i
                                        class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Taskboard</span></a>
                                <a class="dropdown-item" href="pages-faqs.html"><i
                                        class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Help</span></a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="pages-profile.html"><i
                                        class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Balance : <b>$5971.67</b></span></a>
                                <a class="dropdown-item" href="pages-profile-settings.html"><span
                                        class="badge bg-soft-success text-success mt-1 float-end">New</span><i
                                        class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Settings</span></a>
                                <a class="dropdown-item" href="auth-lockscreen-basic.html"><i
                                        class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Lock screen</span></a>
                                <a class="dropdown-item" href="{{ route('log_off') }}"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="{{ route('index') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('img/logo-light.png') }}" alt="" height="30">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('img/logo-light.png') }}" alt="" height="50">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{{ route('index') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('img/logo-light.png') }}" alt="" height="30">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('img/logo-light.png') }}" alt="" height="50">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">
                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('index') }}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                            </a>
                        </li>
                        <li class="menu-title"><i class="ri-more-fill"></i> <span>Config</span></li>
                        {{-- Blog Menu start --}}

                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('manage_blogs') || request()->routeIs('manage_shorts') || request()->routeIs('manage_list') || request()->routeIs('manage_info_graphics') || request()->routeIs('manage_comments') || request()->routeIs('manage_blog_category') || request()->routeIs('manage_interest') || request()->routeIs('manage_review_blogs') || request()->routeIs('manage_user_published_blogs') || request()->routeIs('manage_stories') ? 'active' : ' ' }}"
                                href="#blogApps" data-bs-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="blogApps">
                                <i class="ri-book-read-fill"></i> <span data-key="t-articles">Articles</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->routeIs('manage_blogs') || request()->routeIs('manage_shorts') || request()->routeIs('manage_list') || request()->routeIs('manage_info_graphics') || request()->routeIs('manage_comments') || request()->routeIs('manage_blog_category') || request()->routeIs('manage_interest') || request()->routeIs('manage_review_blogs') || request()->routeIs('manage_user_published_blogs') || request()->routeIs('manage_stories') ? 'show' : ' ' }}"
                                id="blogApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_blogs') }}"
                                            class="nav-link {{ request()->routeIs('manage_blogs') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Articles
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_shorts') }}"
                                            class="nav-link {{ request()->routeIs('manage_shorts') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Shots
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_list') }}"
                                            class="nav-link {{ request()->routeIs('manage_list') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Lists
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_info_graphics') }}"
                                            class="nav-link {{ request()->routeIs('manage_info_graphics') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Info-Graphics
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_stories') }}"
                                            class="nav-link {{ request()->routeIs('manage_stories') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Stories
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_comments') }}"
                                            class="nav-link {{ request()->routeIs('manage_comments') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Comments
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_blog_category') }}"
                                            class="nav-link {{ request()->routeIs('manage_blog_category') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Category
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_interest') }}"
                                            class="nav-link {{ request()->routeIs('manage_interest') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Manage Interest
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_user_published_blogs') }}"
                                            class="nav-link {{ request()->routeIs('manage_user_published_blogs') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Publish Article
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_review_blogs') }}"
                                            class="nav-link {{ request()->routeIs('manage_review_blogs') ? 'active' : ' ' }}"
                                            data-key="t-articles">
                                            Review Articles
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('manage_breakingNews') || request()->routeIs('add_news') ? 'active' : '' }}"
                                href="#breakingNews" data-bs-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="breakingNews">
                                <i class="ri-book-read-fill"></i> <span data-key="t-apps">Breaking News</span>
                            </a>
                            <div class="collapse menu-dropdown  {{ request()->routeIs('manage_breakingNews') ? 'show' : '' }}"
                                id="breakingNews">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_breakingNews') }}"
                                            class="nav-link {{ request()->routeIs('manage_breakingNews') ? 'active' : '' }}"
                                            data-key="t-manage-newsletter">
                                            Manage News
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#resApps" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="resApps">
                                <i class="ri-book-read-fill"></i> <span data-key="t-apps">Resources</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->routeIs('manage_resource') || request()->routeIs('manage_resource_category') || request()->routeIs('manage_resource_contributers') || request()->routeIs('manage_resource_comments') || request()->routeIs('manage_resource_setting') || request()->routeIs('manage_user_resource') ? 'show' : ' ' }}"
                                id="resApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_resource') }}"
                                            class="nav-link {{ request()->routeIs('manage_resource') ? 'active' : ' ' }}"
                                            data-key="t-manage-resource">
                                            Manage Resources
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_resource_category') }}"
                                            class="nav-link {{ request()->routeIs('manage_resource_category') ? 'active' : ' ' }}"
                                            data-key="t-manage-resource-category">
                                            Manage Category
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_resource_contributers') }}"
                                            class="nav-link {{ request()->routeIs('manage_resource_contributers') ? 'active' : ' ' }}"
                                            data-key="t-manage-contributor">
                                            Manage Contributor
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_resource_comments') }}"
                                            class="nav-link {{ request()->routeIs('manage_resource_comments') ? 'active' : ' ' }}"
                                            data-key="t-manage-comment">
                                            Manage Comment
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_resource_setting') }}"
                                            class="nav-link {{ request()->routeIs('manage_resource_setting') ? 'active' : ' ' }}"
                                            data-key="t-manage-config">
                                            Manage Config
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_user_resource') }}"
                                            class="nav-link {{ request()->routeIs('manage_user_resource') ? 'active' : ' ' }}"
                                            data-key="t-manage-resource">
                                            Manage User Resources
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        {{-- glossary start --}}
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#subApps" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="subApps">
                                <i class="ri-book-read-fill"></i> <span data-key="t-apps">Subscription</span>
                            </a>
                            <div class="collapse menu-dropdown  {{ request()->routeIs('manage_newsletter') || request()->routeIs('manage_whatapp') ? 'show' : '' }}"
                                id="subApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_newsletter') }}"
                                            class="nav-link {{ request()->routeIs('manage_newsletter') ? 'active' : '' }}"
                                            data-key="t-manage-newsletter">
                                            Manage Newsletter
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_whatapp') }}"
                                            class="nav-link {{ request()->routeIs('manage_whatapp') ? 'active' : '' }}"
                                            data-key="t-manage-whatapp">
                                            Manage Whatsapp
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        {{-- glossary end --}}
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#subGlossary" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="subGlossary">
                                <i class="ri-book-read-fill"></i> <span data-key="t-apps">Glossary</span>
                            </a>
                            <div class="collapse menu-dropdown  {{ request()->routeIs('manage_glossary') ? 'show' : '' }}"
                                id="subGlossary">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_glossary') }}"
                                            class="nav-link {{ request()->routeIs('manage_glossary') ? 'active' : '' }}"
                                            data-key="t-manage-glossary">
                                            Manage Glossary
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#eventApps" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="eventApps">
                                <i class="ri-book-read-fill"></i> <span data-key="t-apps">Events</span>
                            </a>
                            <div class="collapse menu-dropdown  {{ request()->routeIs('manage_admin_event') ? 'show' : '' }}"
                                id="eventApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_admin_event') }}"
                                            class="nav-link {{ request()->routeIs('manage_admin_event') ? 'active' : '' }}"
                                            data-key="t-manage-newsletter">
                                            Manage Events
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        {{-- Blog Menu end --}}
                        <li class="nav-item">
                            <a class="nav-link menu-link  {{ request()->routeIs('manage_product') || request()->routeIs('manage_category') || request()->routeIs('manage_brand') || request()->routeIs('manage_badge') || request()->routeIs('manage_intervention') || request()->routeIs('manage_hsn_sac') || request()->routeIs('manage_safety') || request()->routeIs('manage_color') || request()->routeIs('manage_size') ? 'active' : ' ' }}"
                                href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="sidebarApps">
                                <i class="ri-shopping-bag-2-line"></i> <span data-key="t-apps">Products</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->routeIs('manage_product') || request()->routeIs('manage_category') || request()->routeIs('manage_brand') || request()->routeIs('manage_badge') || request()->routeIs('manage_intervention') || request()->routeIs('manage_hsn_sac') || request()->routeIs('manage_safety') || request()->routeIs('manage_color') || request()->routeIs('manage_size') ? 'show' : ' ' }}"
                                id="sidebarApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_product') }}"
                                            class="nav-link {{ request()->routeIs('manage_product') ? 'active' : '' }}"
                                            data-key="t-chat">
                                            Manage Catalog
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_category') }}"
                                            class="nav-link {{ request()->routeIs('manage_category') ? 'active' : '' }}"
                                            data-key="t-horizontal">Manage Categories</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_brand') }}"
                                            class="nav-link {{ request()->routeIs('manage_brand') ? 'active' : '' }}"
                                            data-key="t-detached">Manage Brands</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_badge') }}"
                                            class="nav-link {{ request()->routeIs('manage_badge') ? 'active' : '' }}"
                                            data-key="t-two-column">Manage Badges</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_intervention') }}"
                                            class="nav-link {{ request()->routeIs('manage_intervention') ? 'active' : '' }}"
                                            data-key="t-hovered">Manage Interventions</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_hsn_sac') }}"
                                            class="nav-link {{ request()->routeIs('manage_hsn_sac') ? 'active' : '' }}"
                                            data-key="t-hovered">Manage HSN/SAC</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_safety') }}"
                                            class="nav-link {{ request()->routeIs('manage_safety') ? 'active' : '' }}"
                                            data-key="t-hovered">Manage Safety</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_color') }}"
                                            class="nav-link {{ request()->routeIs('manage_color') ? 'active' : '' }}"
                                            data-key="t-hovered">Manage Color</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_size') }}"
                                            class="nav-link {{ request()->routeIs('manage_size') ? 'active' : '' }}"
                                            data-key="t-hovered">Manage Size</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('manage_orders') || request()->routeIs('manage_returns') || request()->routeIs('manage_replacements') || request()->routeIs('manage_qc_check') || request()->routeIs('manage_damage') || request()->routeIs('manage_pickup_address') ? 'active' : ' ' }}"
                                href="#orderApps" data-bs-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="orderApps">
                                <i class="ri-shopping-cart-2-line"></i> <span data-key="t-apps">Orders</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->routeIs('manage_orders') || request()->routeIs('manage_return') || request()->routeIs('manage_replacement') || request()->routeIs('manage_qc_check') || request()->routeIs('manage_damage') || request()->routeIs('manage_pickup_address') ? 'show' : ' ' }}"
                                id="orderApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_orders', ['tab' => 'pending']) }}"
                                            class="nav-link" data-key="t-chat">
                                            Manage Orders
                                        </a>
                                    </li>


                                    <li class="nav-item">
                                        <a href="{{ route('manage_returns') }}" class="nav-link" data-key="t-chat">
                                            Manage Returns
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('manage_replacements') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Replacement
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('manage_qc_check') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage QC Check
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('manage_damage') }}" class="nav-link" data-key="t-chat">
                                            Manage Damage
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('manage_pickup_address') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Pickup Address
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#customerApps" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="customerApps">
                                <i class=" ri-account-box-line"></i> <span data-key="t-apps">Customers</span>
                            </a>
                            <div class="collapse menu-dropdown" id="customerApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_customers') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Customers
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="apps-chat.html" class="nav-link" data-key="t-chat"> Manage Referrals
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#gloassaryTab" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="gloassaryTab">
                                <i class=" ri-account-box-line"></i> <span data-key="t-apps">Gloassary</span>
                            </a>
                            <div class="collapse menu-dropdown" id="gloassaryTab">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_gloassary') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Gloassary
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#gloassaryTab" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="gloassaryTab">
                                <i class=" ri-account-box-line"></i> <span data-key="t-apps">Daily Activities Log</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dailyActivitiesLog">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_gloassary') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Gloassary
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li> --}}
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('manage_contactus_form') }}">
                                <i class="ri-question-answer-line"></i> <span data-key="t-contact">Contact-Form</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('manage_reviews') }}">
                                <i class="ri-star-half-line"></i> <span data-key="t-dashboards">Rating &
                                    Reviews</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('manage_question_answer') }}"> 
                                <i class="ri-question-answer-line"></i> <span data-key="t-dashboards">Q & A's</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#giftcard">
                                <i class="ri-gift-line"></i> <span data-key="t-dashboards">Gift Cards</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#discountApps" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="discountApps">
                                <i class="ri-price-tag-3-line"></i> <span data-key="t-apps">Promotion &
                                    Discounts</span>
                            </a>
                            <div class="collapse menu-dropdown" id="discountApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_coupons') }}" class="nav-link"
                                            data-key="t-chat">Manage
                                            Coupons
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_notification') }}" class="nav-link"
                                            data-key="t-chat">Manage Notification
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="apps-chat.html" class="nav-link" data-key="t-chat"> Sales and
                                            discounts
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ request()->routeIs('manage_inventory') || request()->routeIs('manage_price') || request()->routeIs('manage_tax_slabs') || request()->routeIs('manage_gst_codes') ? 'active' : ' ' }}"
                                href="#inventoryApps" data-bs-toggle="collapse" role="button" aria-expanded='false'
                                aria-controls="inventoryApps">
                                <i class="ri-line-chart-line"></i> <span data-key="t-apps">Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->routeIs('manage_inventory') || request()->routeIs('manage_price') || request()->routeIs('manage_tax_slabs') || request()->routeIs('manage_gst_codes') ? 'show' : ' ' }}"
                                id="inventoryApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('manage_inventory') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Inventory
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_price') }}" class="nav-link" data-key="t-chat">
                                            Manage
                                            Pricing
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_hsn_sac_code') }}" class="nav-link"
                                            data-key="t-chat">
                                            Manage Tax
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('update_product') }}" class="nav-link" data-key="t-chat">
                                            Tax Settings
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#recommentApps" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="recommentApps">
                                <i class="ri-code-s-slash-line"></i> <span data-key="t-apps">Recommend Engine</span>
                            </a>
                            <div class="collapse menu-dropdown" id="recommentApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="apps-chat.html" class="nav-link" data-key="t-chat">
                                            Personalized recommendations
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="apps-chat.html" class="nav-link" data-key="t-chat"> Cross-sell and
                                            Upsell
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>
                        <li class="menu-title"><i class="ri-more-fill"></i> <span>Management Tools</span></li>
                        @if (in_array('userR', request()->user_right))
                            <li class="nav-item">
                                <a class="nav-link menu-link" href="#userApps" data-bs-toggle="collapse"
                                    role="button" aria-expanded="false" aria-controls="userApps">
                                    <i class="ri-team-line"></i> <span data-key="t-layouts">User Management</span>
                                </a>
                                <div class="collapse menu-dropdown" id="userApps">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{ route('manage_users') }}" class="nav-link"
                                                data-key="t-detached">Manage User</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('manage_roles') }}" class="nav-link"
                                                data-key="t-horizontal">Manage Role</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('manage_professional_roles') }}" class="nav-link"
                                                data-key="t-horizontal">Manage Professional Role</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('manage_roles') }}">
                                <i class="ri-truck-line"></i> <span data-key="r-settings">Logistics</span>
                            </a>
                        </li>
                        @if (in_array('settingR', request()->user_right))
                            <li class="nav-item">
                                <a class="nav-link menu-link" href="#settingApps" data-bs-toggle="collapse"
                                    role="button" aria-expanded="false" aria-controls="settingApps">
                                    <i class="ri-settings-2-line"></i> <span data-key="t-layouts">Settings</span>
                                </a>
                                <div class="collapse menu-dropdown" id="settingApps">
                                    <ul class="nav nav-sm flex-column">
                                        {{-- <li class="nav-item">
                                        <a href="{{ route('manage_category') }}" class="nav-link"
                                            data-key="t-horizontal">Manage Categories</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_brand') }}" class="nav-link"
                                            data-key="t-detached">Manage Brands</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_badge') }}" class="nav-link"
                                            data-key="t-two-column">Manage Badges</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_intervention') }}" class="nav-link"
                                            data-key="t-hovered">Manage Interventions</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_hsn_sac') }}" class="nav-link"
                                            data-key="t-hovered">Manage HSN/SAC</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_safety') }}" class="nav-link"
                                            data-key="t-hovered">Manage Safety</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_color') }}" class="nav-link"
                                            data-key="t-hovered">Manage Color</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('manage_size') }}" class="nav-link"
                                            data-key="t-hovered">Manage Size</a>
                                    </li> --}}
                                    </ul>
                                </div>
                            </li>
                        @endif
                        <li class="menu-title"><i class="ri-more-fill"></i> <span>Quick Links</span></li>

                        <li class="nav-item">
                            <a class="nav-link menu-link"
                                href="{{ productAdminInfo()['primary_domain'] }}/help-center/" target="_blank">
                                <i class=" ri-lifebuoy-line"></i> <span data-key="r-settings">Help Center</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                                href="{{ productAdminInfo()['primary_domain'] }}/terms-conditions/"
                                target="_blank">
                                <i class=" ri-file-shield-2-line"></i> <span data-key="r-settings">Terms Of
                                    Service</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                                href="{{ productAdminInfo()['primary_domain'] }}/privacy-policy/" target="_blank">
                                <i class="ri-fingerprint-line"></i> <span data-key="r-settings">Privacy
                                    Policy</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link"
                                href="{{ productAdminInfo()['primary_domain'] }}/delivery-returns/"
                                target="_blank">
                                <i class=" lab la-accessible-icon"></i> <span data-key="r-settings">Delivery And
                                    Returns</span>
                            </a>
                        </li>
                        {{-- -------------------- --}}
                        @if (in_array('settingR', request()->user_right))
                            <li class="nav-item">
                                <a class="nav-link menu-link" href="#userCustomization" data-bs-toggle="collapse"
                                    role="button" aria-expanded="false" aria-controls="settingApps">
                                    <i class="ri-settings-2-line"></i> <span data-key="t-layouts">User
                                        Customization</span>
                                </a>
                                <div class="collapse menu-dropdown" id="userCustomization">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-detached">Our Story</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-two-column">Product
                                                Customization</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-hovered">FAQ</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-hovered">Join Our
                                                Team</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-hovered">Reseller</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-hovered">Media Kit</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif
                        {{-- ---------------------- --}}
                    </ul>
                </div>
            </div>
            <div class="sidebar-background"></div>
        </div>
        <div class="vertical-overlay"></div>
        <div class="main-content">

            @yield('page-content')
            <!-- End Page-content -->

            <footer class="footer fs-12"
                style="position: fixed;
            bottom: 0 !important;
            border-top: 1px solid #F3F3F9;
            box-shadow: 9px 8px 45px #d6d6d8;z-index:999">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>
                                document.write(new Date().getFullYear())
                            </script> © Gods Own Child.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Quacklabs
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>

    {{-- @if (request()->is('admin/dashboard'))
        <div class="customizer-setting d-none d-md-block">
            <div class="btn-info btn-rounded shadow-lg btn btn-icon btn-lg p-2" data-bs-toggle="offcanvas"
                data-bs-target="#theme-settings-offcanvas" aria-controls="theme-settings-offcanvas">
                <i class='mdi mdi-spin mdi-cog-outline fs-22'></i>
            </div>
        </div>
    @endif --}}
    {{-- <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-settings-offcanvas">

        <div class="d-flex align-items-center bg-primary bg-gradient p-3
        offcanvas-header">
            <h5 class="m-0 me-2 text-white">Theme Customizer</h5>

            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div data-simplebar class="h-100">
                <div class="p-4">
                    <h6 class="mb-0 fw-semibold text-uppercase">Layout</h6>
                    <p class="text-muted">Choose your layout</p>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout01" name="data-layout" type="radio" value="vertical"
                                    class="form-check-input">
                                <label class="form-check-label p-0 avatar-md w-100" for="customizer-layout01">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span
                                                class="bg-light d-flex
                                            h-100 flex-column gap-1
                                            p-1">
                                                <span
                                                    class="d-block p-1
                                                px-2 bg-soft-primary
                                                rounded mb-2"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span
                                                class="d-flex h-100
                                            flex-column">
                                                <span
                                                    class="bg-light
                                                d-block p-1"></span>
                                                <span
                                                    class="bg-light
                                                d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Vertical</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout02" name="data-layout" type="radio"
                                    value="horizontal" class="form-check-input">
                                <label class="form-check-label p-0 avatar-md
                                w-100"
                                    for="customizer-layout02">
                                    <span class="d-flex h-100 flex-column
                                    gap-1">
                                        <span
                                            class="bg-light d-flex p-1
                                        gap-1 align-items-center">
                                            <span
                                                class="d-block p-1
                                            bg-soft-primary rounded
                                            me-1"></span>
                                            <span
                                                class="d-block p-1 pb-0
                                            px-2 bg-soft-primary
                                            ms-auto"></span>
                                            <span
                                                class="d-block p-1 pb-0
                                            px-2 bg-soft-primary"></span>
                                        </span>
                                        <span class="bg-light d-block p-1"></span>
                                        <span
                                            class="bg-light d-block p-1
                                        mt-auto"></span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Horizontal</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input id="customizer-layout03" name="data-layout" type="radio"
                                    value="twocolumn" class="form-check-input">
                                <label class="form-check-label p-0 avatar-md
                                w-100"
                                    for="customizer-layout03">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span
                                                class="bg-light d-flex
                                            h-100 flex-column gap-1">
                                                <span
                                                    class="d-block p-1
                                                bg-soft-primary mb-2"></span>
                                                <span
                                                    class="d-block p-1
                                                pb-0 bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                pb-0 bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                pb-0 bg-soft-primary"></span>
                                            </span>
                                        </span>
                                        <span class="flex-shrink-0">
                                            <span
                                                class="bg-light d-flex
                                            h-100 flex-column gap-1
                                            p-1">
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span
                                                class="d-flex h-100
                                            flex-column">
                                                <span
                                                    class="bg-light
                                                d-block p-1"></span>
                                                <span
                                                    class="bg-light
                                                d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Two Column</h5>
                        </div>
                        <!-- end col -->
                    </div>

                    <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Color
                        Scheme</h6>
                    <p class="text-muted">Choose Light or Dark Scheme.</p>
                    <div class="colorscheme-cardradio">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-check card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-mode"
                                        id="layout-mode-light" value="light">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="layout-mode-light">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column gap-1
                                                p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Light</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check card-radio dark">
                                    <input class="form-check-input" type="radio" name="data-layout-mode"
                                        id="layout-mode-dark" value="dark">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100 bg-dark"
                                        for="layout-mode-dark">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-soft-light
                                                d-flex h-100 flex-column
                                                gap-1 p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-light
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-light"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-light"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-light"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-soft-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-soft-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Dark</h5>
                            </div>
                        </div>
                    </div>

                    <div id="layout-width">
                        <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Layout
                            Width</h6>
                        <p class="text-muted">Choose Fluid or Boxed layout.</p>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-check card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-width"
                                        id="layout-width-fluid" value="fluid">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="layout-width-fluid">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column gap-1
                                                p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Fluid</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-width"
                                        id="layout-width-boxed" value="boxed">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100 px-2"
                                        for="layout-width-boxed">
                                        <span
                                            class="d-flex gap-1 h-100
                                        border-start border-end">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column gap-1
                                                p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Boxed</h5>
                            </div>
                        </div>
                    </div>

                    <div id="layout-position">
                        <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Layout
                            Position</h6>
                        <p class="text-muted">Choose Fixed or Scrollable
                            Layout Position.</p>

                        <div class="btn-group radio" role="group">
                            <input type="radio" class="btn-check" name="data-layout-position"
                                id="layout-position-fixed" value="fixed">
                            <label class="btn btn-light w-sm" for="layout-position-fixed">Fixed</label>
                            <input type="radio" class="btn-check" name="data-layout-position"
                                id="layout-position-scrollable" value="scrollable">
                            <label class="btn btn-light w-sm ms-0"
                                for="layout-position-scrollable">Scrollable</label>
                        </div>
                    </div>
                    <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Topbar
                        Color</h6>
                    <p class="text-muted">Choose Light or Dark Topbar Color.</p>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio" name="data-topbar"
                                    id="topbar-color-light" value="light">
                                <label class="form-check-label p-0 avatar-md
                                w-100"
                                    for="topbar-color-light">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span
                                                class="bg-light d-flex
                                            h-100 flex-column gap-1
                                            p-1">
                                                <span
                                                    class="d-block p-1
                                                px-2 bg-soft-primary
                                                rounded mb-2"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span
                                                class="d-flex h-100
                                            flex-column">
                                                <span
                                                    class="bg-light
                                                d-block p-1"></span>
                                                <span
                                                    class="bg-light
                                                d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Light</h5>
                        </div>
                        <div class="col-4">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio" name="data-topbar"
                                    id="topbar-color-dark" value="dark">
                                <label class="form-check-label p-0 avatar-md
                                w-100"
                                    for="topbar-color-dark">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span
                                                class="bg-light d-flex
                                            h-100 flex-column gap-1
                                            p-1">
                                                <span
                                                    class="d-block p-1
                                                px-2 bg-soft-primary
                                                rounded mb-2"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-primary"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span
                                                class="d-flex h-100
                                            flex-column">
                                                <span
                                                    class="bg-primary
                                                d-block p-1"></span>
                                                <span
                                                    class="bg-light
                                                d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Dark</h5>
                        </div>
                    </div>

                    <div id="sidebar-size">
                        <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Sidebar
                            Size</h6>
                        <p class="text-muted">Choose a size of Sidebar.</p>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-default" value="lg">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-size-default">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column gap-1
                                                p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Default</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-compact" value="md">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-size-compact">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column gap-1
                                                p-1">
                                                    <span
                                                        class="d-block p-1
                                                    bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Compact</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-small" value="sm">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-size-small">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column
                                                gap-1">
                                                    <span
                                                        class="d-block p-1
                                                    bg-soft-primary
                                                    mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Small
                                    (Icon View)</h5>
                            </div>

                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar-size"
                                        id="sidebar-size-small-hover" value="sm-hover">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-size-small-hover">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column
                                                gap-1">
                                                    <span
                                                        class="d-block p-1
                                                    bg-soft-primary
                                                    mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Small
                                    Hover View</h5>
                            </div>
                        </div>
                    </div>

                    <div id="sidebar-view">
                        <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Sidebar
                            View</h6>
                        <p class="text-muted">Choose Default or Detached
                            Sidebar view.</p>

                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-style"
                                        id="sidebar-view-default" value="default">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-view-default">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-light d-flex
                                                h-100 flex-column gap-1
                                                p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Default</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-layout-style"
                                        id="sidebar-view-detached" value="detached">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-view-detached">
                                        <span
                                            class="d-flex h-100
                                        flex-column">
                                            <span
                                                class="bg-light d-flex p-1
                                            gap-1 align-items-center
                                            px-2">
                                                <span
                                                    class="d-block p-1
                                                bg-soft-primary rounded
                                                me-1"></span>
                                                <span
                                                    class="d-block p-1
                                                pb-0 px-2
                                                bg-soft-primary
                                                ms-auto"></span>
                                                <span
                                                    class="d-block p-1
                                                pb-0 px-2
                                                bg-soft-primary"></span>
                                            </span>
                                            <span
                                                class="d-flex gap-1 h-100
                                            p-1 px-2">
                                                <span class="flex-shrink-0">
                                                    <span
                                                        class="bg-light
                                                    d-flex h-100
                                                    flex-column gap-1
                                                    p-1">
                                                        <span
                                                            class="d-block
                                                        p-1 px-2 pb-0
                                                        bg-soft-primary"></span>
                                                        <span
                                                            class="d-block
                                                        p-1 px-2 pb-0
                                                        bg-soft-primary"></span>
                                                        <span
                                                            class="d-block
                                                        p-1 px-2 pb-0
                                                        bg-soft-primary"></span>
                                                    </span>
                                                </span>
                                            </span>
                                            <span
                                                class="bg-light d-block
                                            p-1 mt-auto px-2"></span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Detached</h5>
                            </div>
                        </div>
                    </div>
                    <div id="sidebar-color">
                        <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Sidebar
                            Color</h6>
                        <p class="text-muted">Choose a color of Sidebar.</p>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio"
                                    data-bs-toggle="collapse" data-bs-target="#collapseBgGradient.show">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-light" value="light">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-color-light">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-white
                                                border-end d-flex h-100
                                                flex-column gap-1 p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-primary
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-primary"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Light</h5>
                            </div>
                            <div class="col-4">
                                <div class="form-check sidebar-setting
                                card-radio"
                                    data-bs-toggle="collapse" data-bs-target="#collapseBgGradient.show">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-dark" value="dark">
                                    <label
                                        class="form-check-label p-0
                                    avatar-md w-100"
                                        for="sidebar-color-dark">
                                        <span class="d-flex gap-1 h-100">
                                            <span class="flex-shrink-0">
                                                <span
                                                    class="bg-primary
                                                d-flex h-100 flex-column
                                                gap-1 p-1">
                                                    <span
                                                        class="d-block p-1
                                                    px-2 bg-soft-light
                                                    rounded mb-2"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-light"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-light"></span>
                                                    <span
                                                        class="d-block p-1
                                                    px-2 pb-0
                                                    bg-soft-light"></span>
                                                </span>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span
                                                    class="d-flex h-100
                                                flex-column">
                                                    <span
                                                        class="bg-light
                                                    d-block p-1"></span>
                                                    <span
                                                        class="bg-light
                                                    d-block p-1
                                                    mt-auto"></span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                <h5 class="fs-13 text-center mt-2">Dark</h5>
                            </div>
                            <div class="col-4">
                                <button
                                    class="btn btn-link avatar-md w-100
                                p-0 overflow-hidden border collapsed"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseBgGradient"
                                    aria-expanded="false" aria-controls="collapseBgGradient">
                                    <span class="d-flex gap-1 h-100">
                                        <span class="flex-shrink-0">
                                            <span
                                                class="bg-vertical-gradient
                                            d-flex h-100 flex-column
                                            gap-1 p-1">
                                                <span
                                                    class="d-block p-1
                                                px-2 bg-soft-light
                                                rounded mb-2"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-light"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-light"></span>
                                                <span
                                                    class="d-block p-1
                                                px-2 pb-0
                                                bg-soft-light"></span>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span
                                                class="d-flex h-100
                                            flex-column">
                                                <span
                                                    class="bg-light
                                                d-block p-1"></span>
                                                <span
                                                    class="bg-light
                                                d-block p-1 mt-auto"></span>
                                            </span>
                                        </span>
                                    </span>
                                </button>
                                <h5 class="fs-13 text-center mt-2">Gradient</h5>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="collapse" id="collapseBgGradient">
                            <div
                                class="d-flex gap-2 flex-wrap img-switch
                            p-2 px-3 bg-light rounded">

                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient" value="gradient">
                                    <label
                                        class="form-check-label p-0
                                    avatar-xs rounded-circle"
                                        for="sidebar-color-gradient">
                                        <span
                                            class="avatar-title
                                        rounded-circle
                                        bg-vertical-gradient"></span>
                                    </label>
                                </div>
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient-2" value="gradient-2">
                                    <label
                                        class="form-check-label p-0
                                    avatar-xs rounded-circle"
                                        for="sidebar-color-gradient-2">
                                        <span
                                            class="avatar-title
                                        rounded-circle
                                        bg-vertical-gradient-2"></span>
                                    </label>
                                </div>
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient-3" value="gradient-3">
                                    <label
                                        class="form-check-label p-0
                                    avatar-xs rounded-circle"
                                        for="sidebar-color-gradient-3">
                                        <span
                                            class="avatar-title
                                        rounded-circle
                                        bg-vertical-gradient-3"></span>
                                    </label>
                                </div>
                                <div class="form-check sidebar-setting
                                card-radio">
                                    <input class="form-check-input" type="radio" name="data-sidebar"
                                        id="sidebar-color-gradient-4" value="gradient-4">
                                    <label
                                        class="form-check-label p-0
                                    avatar-xs rounded-circle"
                                        for="sidebar-color-gradient-4">
                                        <span
                                            class="avatar-title
                                        rounded-circle
                                        bg-vertical-gradient-4"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="sidebar-img">
                        <h6 class="mt-4 mb-0 fw-semibold text-uppercase">Sidebar
                            Images</h6>
                        <p class="text-muted">Choose a image of Sidebar.</p>
                        <div class="d-flex gap-2 flex-wrap img-switch">
                            <div class="form-check sidebar-setting
                            card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-none" value="none">
                                <label class="form-check-label p-0 avatar-sm
                                h-auto"
                                    for="sidebarimg-none">
                                    <span
                                        class="avatar-md w-auto bg-light
                                    d-flex align-items-center
                                    justify-content-center">
                                        <i class="ri-close-fill fs-20"></i>
                                    </span>
                                </label>
                            </div>

                            <div class="form-check sidebar-setting
                            card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-01" value="img-1">
                                <label class="form-check-label p-0 avatar-sm
                                h-auto"
                                    for="sidebarimg-01">
                                    <img src="{{ asset('assets/images/sidebar/img-1.jpg') }}" alt=""
                                        class="avatar-md w-auto
                                    object-cover">
                                </label>
                            </div>

                            <div class="form-check sidebar-setting
                            card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-02" value="img-2">
                                <label class="form-check-label p-0 avatar-sm
                                h-auto"
                                    for="sidebarimg-02">
                                    <img src="{{ asset('assets/images/sidebar/img-2.jpg') }}" alt=""
                                        class="avatar-md w-auto
                                    object-cover">
                                </label>
                            </div>
                            <div class="form-check sidebar-setting
                            card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-03" value="img-3">
                                <label class="form-check-label p-0 avatar-sm
                                h-auto"
                                    for="sidebarimg-03">
                                    <img src="{{ asset('assets/images/sidebar/img-3.jpg') }}" alt=""
                                        class="avatar-md w-auto
                                    object-cover">
                                </label>
                            </div>
                            <div class="form-check sidebar-setting
                            card-radio">
                                <input class="form-check-input" type="radio" name="data-sidebar-image"
                                    id="sidebarimg-04" value="img-4">
                                <label class="form-check-label p-0 avatar-sm
                                h-auto"
                                    for="sidebarimg-04">
                                    <img src="{{ asset('assets/images/sidebar/img-4.jpg') }}" alt=""
                                        class="avatar-md w-auto
                                    object-cover">
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <div class="offcanvas-footer border-top p-3 text-center">
            <div class="row">
                <div class="col-6">
                    <button type="button" class="btn btn-light w-100" id="reset-layout">Reset</button>
                </div>
                <div class="col-6">
                    <a class="btn btn-primary w-100" data-bs-dismiss="offcanvas">Ok</a>
                </div>
            </div>
        </div>
    </div> --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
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
    <script>
        function validate_mo(evt) {
            var theEvent = evt || window.event;
            if (theEvent.type === 'paste') {
                key = event.clipboardData.getData('text/plain');
            } else {
                var key = theEvent.keyCode || theEvent.which;
                key = String.fromCharCode(key);
            }
            var regex = /[0-9]|\./;
            if (!regex.test(key)) {
                theEvent.returnValue = false;
                if (theEvent.preventDefault) theEvent.preventDefault();
            }
        }

        $(document).ready(function() {
            $('#preloader').addClass('d-none');
        });
    </script>
    @yield('script')
</body>

</html>
