<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ get_meta_page_data()['title'] }}</title>
    <meta name="description" content="{{ get_meta_page_data()['description'] }}">
    <meta name="keywords" content="{{ get_meta_page_data()['keywords'] }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('meta')
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/x-icon">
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
    <!-- FOOTER CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/footer.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('assets-frontend/css/style1.css') }}"> --}}
    <!-- RESPONSIVE CSS -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/responsive.css') }}">
    <!-- flatpickr calender -->
    <link rel="stylesheet" href="{{ asset('assets-frontend/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/libs/flatpickr/themes/airbnb.css') }}">
    {{-- new end --}}
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/simple-notify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
</head>

<body class="sticky-header">
    <div class="preloader">
        <div class="lds-ripple">
            <div class="loader"></div>
        </div>
    </div>
    @if (request()->route()->uri == 'login' ||
            request()->route()->uri == 'user-login-post' ||
            request()->route()->uri == 'user-details-form')
    @else
        @include('frontend.include.header1')
        @if (request()->route()->uri == 'user-order' || request()->route()->uri == 'health-forum')
            <div class="container">
                <div class="row">
                    @yield('main-content')

                </div>
            </div>
        @else
            <div class="dashborad pb-4"
                style="background: linear-gradient(to bottom, #016fa9 0%, #016fa9 50px, rgba(1, 111, 169, 0.7) 100px, rgba(1, 111, 169, 0.3) 150px, white 200px);">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 col-lg-3 col-xl-3 card position-relative overflow-visible pb-4 dashborad-sidebar border-0 ps-0"
                            style="margin-top: 100px;">


                            <div class="profile-card shadow-sm rounded-3 bg-white p-4 mb-4"
                                style="border: 1px solid #eaeaea">
                                <div class="text-center position-relative">
                                    <img src="{{ Auth::user()->profile_image == ' ' || Auth::user()->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . Auth::user()->profile_image) }}"
                                        alt="User Image" class="rounded-circle border-4 border-white shadow"
                                        style="width: 120px; height: 120px; object-fit: cover;">
                                    <span class="profile-img-edit position-absolute bg-white shadow-sm cursor-pointer"
                                        id="imageChangeModal"
                                        style="border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; bottom: 0; right: 0; transform: translate(10px, 0);">
                                        <i class="fa fa-camera" style="color: #016fa9;"></i>
                                    </span>
                                </div>
                                <div class="text-center mt-4">
                                    <h3 class="fw-bold mb-1"><a href="#">{{ Auth::user()->name }}</a></h3>
                                    <p class="d-flex gap-2 align-items-center justify-content-center flex-wrap"><span
                                            class="common-pills2 ">Parent/Care Giver</span><span
                                            class="common-pills2 ">Professional</span></p>

                                    <p class="text-muted small"><i class="fa fa-calendar-alt me-2"></i>Member since •
                                        11 mar, 2024</p>
                                </div>
                            </div>
                            <ul class="nav flex-column mt-0 theiaStickySidebar border-1p pt-4">


                                <div class="d-flex  flex-column ">

                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Dashboard"
                                            aria-controls="Dashboard" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Dashboard </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="Dashboard">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Personal
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Professional <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Business <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#myProfile"
                                            aria-controls="myProfile" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Profile </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="myProfile">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Basic
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Public
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Professional
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Business <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <a href="{{ route('user_stories') }}"
                                        class="d-flex justify-content-between align-items-center text-decoration-none text-dark menu-item">
                                        <div
                                            class="mb-0 px-3 pt-5 pb-4 menu-item d-flex align-items-center flex-grow-1">

                                            <i class="fa fa-heart icons me-3 text-main-color"></i>
                                            <div
                                                class="separate d-flex align-items-center flex-grow-1 justify-content-between">
                                                <h6 class="text-uppercase text-muted mb-0">
                                                    <strong>My Story</strong>
                                                </h6>
                                                <i class="fa fa-chevron-right ms-3"></i>
                                            </div>
                                        </div>
                                    </a>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('user_dependants') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#MyDiagnosticProfile"
                                            aria-expanded=" {{ request()->routeIs('user_dependants') ? 'true' : 'false' }}"
                                            aria-controls="MyDiagnosticProfile"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user text-main-color icons me-3"></i>
                                                <strong>Care Profiles
                                                </strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#MyDiagnosticProfile"
                                                aria-expanded="false" aria-controls="MyDiagnosticProfile">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('user_dependants') ? 'show' : '' }}"
                                            id="MyDiagnosticProfile">
                                            <a href="{{ route('user_dependants') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_dependants') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                Manage
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                            aria-expanded=" {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? 'true' : 'false' }}"
                                            aria-controls="Knowledge"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user text-main-color icons me-3"></i>
                                                <strong>Knowledgebase</strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                                aria-expanded="false" aria-controls="Knowledge">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? 'show' : '' }}"
                                            id="Knowledge">
                                            <a href="{{ route('knowledge_article') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('knowledge_article') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                My Article
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                            <a href="{{ route('knowledge_resources') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('knowledge_resources') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Downloads
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer {{  request()->routeIs('user_myWishlist')  ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#SpecialNeedProducts"
                                            aria-controls="SpecialNeedProducts" aria-expanded="{{ request()->routeIs('user_myWishlist')  ? 'true' : 'false' }}"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Special Need Products </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  {{ request()->routeIs('user_myWishlist') ? 'show' : '' }}" id="SpecialNeedProducts">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Order History
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Reviews
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Manage Cart
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Saved For Latter <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                             <a href="{{ route('user_myWishlist') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_myWishlist') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                My Wishlist
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                     <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer {{ request()->routeIs('user_giftcard') || request()->routeIs('user_upiDetails') || request()->routeIs('user_savedCards') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#giftcardSettingsCollapse"
                                            aria-expanded="{{ request()->routeIs('user_giftcard') || request()->routeIs('user_upiDetails') || request()->routeIs('user_savedCards') ? 'true' : 'false' }}"
                                            aria-controls="giftcardSettingsCollapse"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-cc-mastercard icons me-3 text-main-color"></i>
                                                <strong>Payments</strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#giftcardSettingsCollapse" aria-expanded="false"
                                                aria-controls="giftcardSettingsCollapse">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>

                                        <div class="collapse {{ request()->routeIs('user_giftcard') || request()->routeIs('user_upiDetails') || request()->routeIs('user_savedCards') || request()->routeIs('edit_user_address') ? 'show' : '' }}"
                                            id="giftcardSettingsCollapse">
                                            <a href="{{ route('user_giftcard') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_giftcard') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="event.stopPropagation()">
                                                Gift Cards
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('user_upiDetails') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_upiDetails') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Saved UPI
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('user_savedCards') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_savedCards') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Saved Cards
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                        </div>
                                    </div>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer {{ request()->routeIs('event_listing') || request()->routeIs('setting_events') || request()->routeIs('guests_list') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#eventCollapse"
                                            aria-expanded="{{ request()->routeIs('event_listing') || request()->routeIs('setting_events') || request()->routeIs('guests_list') ? 'true' : 'false' }}"
                                            aria-controls="eventCollapse"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-calendar text-main-color icons me-3"></i>
                                                <strong>Events</strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#eventCollapse" aria-expanded="false"
                                                aria-controls="eventCollapse">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('event_listing') || request()->routeIs('setting_events') || request()->routeIs('guests_list') || request()->routeIs('event_participating') || request()->routeIs('event_hosting_invitations') || request()->routeIs('rating_and_reviews') ? 'show' : ' ' }}"
                                            id="eventCollapse">
                                            <a href="{{ route('event_listing') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('event_listing') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="event.stopPropagation()">

                                                Hosting
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('event_participating') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('event_participating') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Participating
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('event_hosting_invitations') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('event_hosting_invitations') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Hosting Invitations
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('rating_and_reviews') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('rating_and_reviews') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Rating & Reviews
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            {{-- <a href="{{ route('setting_events') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('setting_events') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Event Settings 
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a> --}}
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Forums" aria-controls="Forums"
                                            aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Forums </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="Forums">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Questions <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Answers <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Communities <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#RatingsReviewsComments"
                                            aria-controls="RatingsReviewsComments" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Ratings, Reviews, Comments </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="RatingsReviewsComments">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Submitted
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Received <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('medication') || request()->routeIs('activity_log') || request()->routeIs('critical_incident_reporting') || request()->routeIs('daily_activity_collaboration') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#dailyActivitiesLog"
                                            aria-expanded=" {{ request()->routeIs('medication') || request()->routeIs('activity_log') || request()->routeIs('critical_incident_reporting') || request()->routeIs('daily_activity_collaboration') ? 'true' : 'false' }}"
                                            aria-controls="dailyActivitiesLog"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user text-main-color icons me-3"></i>
                                                <strong>Trackers</strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#dailyActivitiesLog"
                                                aria-expanded="false" aria-controls="dailyActivitiesLog">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('medication') || request()->routeIs('activity_log') || request()->routeIs('critical_incident_reporting') || request()->routeIs('daily_activity_collaboration') ? 'show' : '' }}"
                                            id="dailyActivitiesLog">
                                            <a href="{{ route('medication') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('medication') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                Medications
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                            <a href="{{ route('activity_log') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('activity_log') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Daily Logs
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                            <a href="{{ route('daily_activity_collaboration') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('daily_activity_collaboration') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Collaborations
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('health_care_records') || request()->routeIs('track_collaborations') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#healthCareRecords"
                                            aria-expanded="{{ request()->routeIs('health_care_records') || request()->routeIs('track_collaborations') ? 'true' : 'false' }}"
                                            aria-controls="healthCareRecords"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-stethoscope text-main-color icons me-3"></i>
                                                <strong>health-care-records</strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#healthCareRecords"
                                                aria-expanded="false" aria-controls="healthCareRecords">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('health_care_records') || request()->routeIs('track_collaborations') ? 'show' : '' }}"
                                            id="healthCareRecords">
                                            <a href="{{ route('health_care_records') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('health_care_records') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                Manage
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            
                                            <a href="{{ route('track_collaborations') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('track_collaborations') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                 Collaborations
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('development_idps') || request()->routeIs('development_ieps') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#DevelopmentalPlans"
                                            aria-expanded=" {{ request()->routeIs('development_idps') || request()->routeIs('development_ieps') ? 'true' : 'false' }}"
                                            aria-controls="DevelopmentalPlans"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user text-main-color icons me-3"></i>
                                                <strong>Developmental Plans
                                                </strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#DevelopmentalPlans"
                                                aria-expanded="false" aria-controls="DevelopmentalPlans">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('development_adl_goals') || request()->routeIs('development_collaborations') ? 'show' : '' }}"
                                            id="DevelopmentalPlans">



                                            <a href="{{ route('development_adl_goals') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('development_adl_goals') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Manage


                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('development_collaborations') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('development_collaborations') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Collaborations


                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer {{ request()->routeIs('journals') || request()->routeIs('idea_vault') || request()->routeIs('scheduler') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#PersonalTools"
                                            aria-controls="PersonalTools" aria-expanded="{{ request()->routeIs('journals') || request()->routeIs('idea_vault') || request()->routeIs('scheduler') ? 'true' : 'false' }}"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Personal Tools

                                                </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="menu-item collapse  {{ request()->routeIs('journals') || request()->routeIs('idea_vault') || request()->routeIs('scheduler')  ? 'show' : '' }}" id="PersonalTools">
                                            <a href="{{ route('scheduler') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 "
                                                onclick="event.stopPropagation()">
                                                <span>

                                                    Scheduler 
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('journals') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2  mt-2 {{ request()->routeIs('journals') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }}"
                                                onclick="event.stopPropagation()">
                                                <span>
                                                    Journals 
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('idea_vault') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 {{ request()->routeIs('idea_vault') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }}"
                                                onclick="event.stopPropagation()">
                                                <span>

                                                    Idea Vault 
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Collaborations"
                                            aria-controls="Collaborations" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Collaborations
                                                </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="Collaborations">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Manage <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#BillingPayments"
                                            aria-controls="BillingPayments" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Billing & Payments
                                                </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="BillingPayments">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    PAN & GST <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Invoices <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Coupons-Offers"
                                            aria-controls="Coupons-Offers" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Coupons & Offers
                                                </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="Coupons-Offers">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Usable <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Offered <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer {{ request()->routeIs('user_notification') ? 'show' : '' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Alert" aria-controls="Alert"
                                            aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Alert </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  {{ request()->routeIs('user_notification') ? 'show' : '' }}" id="Alert">
                                            <a href="{{ route('user_notification') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_notification') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Notifications
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>

                                                    Messages <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer ">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#mySettings"
                                            aria-controls="mySettings" aria-expanded=""
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-folder-open icons me-3 text-main-color"></i>
                                                <strong>Settings </strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>

                                        </h6>
                                        <div class="menu-item collapse  " id="mySettings">
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 cursor-not-allowed"
                                                onclick="event.preventDefault()">
                                                <span>
                                                    Privacy <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href=""
                                                class="d-flex justify-content-between align-items-center text-decoration-none  p-2 mt-2 cursor-not-allowed mt-2"
                                                onclick="event.preventDefault()">
                                                <span>
                                                    Delete Account <span class="common-pills2">Coming Soon</span>
                                                </span>
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div
                                        class="d-flex justify-content-center align-items-center text-decoration-none text-danger p-2 mt-3 cursor-pointer border-1p-mainColor ">
                                        <a href="{{ route('homepage_logout_post') }}" class="text-main-color">
                                            <i class="fa fa-sign-out  fs-5 w-500"></i> <strong> Logout
                                            </strong></a>
                                    </div>
                                    {{-- <div class="mt-2 text-muted fs-14 p-1 m-1 text-center track-order-help">
                                        <a href="#" class="">Track Order</a> |
                                        <a href="#" class="">Help Center</a>
                                    </div> --}}
                                    <div class="px-3 pt-5 pb-4 d-flex align-items-center ">
                                        <a href="{{ route('user_dashboard') }}"
                                            class="d-flex justify-content-between text-decoration-none">
                                            <div class=" d-flex align-items-center flex-grow-1">
                                                <div class=" d-flex align-items-center flex-grow-1">
                                                    <i class="fa fa-list-ul text-main-color  icons me-3"></i>
                                                    <div
                                                        class="separate d-flex align-items-center flex-grow-1 justify-content-between">
                                                        <h6 class="text-uppercase mb-0">
                                                            <strong class="text-dark">
                                                                My DashBoard </strong>
                                                        </h6>

                                                    </div>
                                                </div>
                                            </div>

                                        </a>
                                    </div>
                                    <a href="{{ route('user_order') }}"
                                        class="d-flex justify-content-between align-items-center text-decoration-none text-dark menu-item">
                                        <div
                                            class="mb-0 px-3 pt-5 pb-4 menu-item d-flex align-items-center flex-grow-1">

                                            <i class="fa fa-shopping-cart icons me-3 text-main-color"></i>
                                            <div
                                                class="separate d-flex align-items-center flex-grow-1 justify-content-between">
                                                <h6 class="text-uppercase text-muted mb-0">
                                                    <strong>My Orders</strong>
                                                </h6>
                                                <i class="fa fa-chevron-right ms-3"></i>
                                            </div>
                                        </div>
                                    </a>
                                    {{-- <div class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('health_care_records') || request()->routeIs('track_collaborations') ? '' : 'collapsed' }}"
                                        data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                        aria-expanded="{{ request()->routeIs('health_care_records') || request()->routeIs('track_collaborations') ? 'true' : 'false' }}"
                                        aria-controls="Knowledge">
                                        <h6
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user text-main-color icons me-3"></i>
                                                <strong>Knowledgebase</strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                                aria-expanded="false" aria-controls="Knowledge">
                                                data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                                aria-expanded="false" aria-controls="Knowledge">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? 'show' : '' }}"
                                            id="Knowledge">
                                            <a href="{{ route('knowledge_article') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('knowledge_article') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                Articles
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('knowledge_resources') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('knowledge_resources') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                Resources
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div> 
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                            aria-expanded=" {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? 'true' : 'false' }}"
                                            aria-controls="Knowledge"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user text-main-color icons me-3"></i>
                                                <strong>Knowledgebase</strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#Knowledge"
                                                aria-expanded="false" aria-controls="Knowledge">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('knowledge_article') || request()->routeIs('knowledge_resources') ? 'show' : '' }}"
                                            id="Knowledge">
                                            <a href="{{ route('knowledge_article') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('knowledge_article') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                My Article
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                            <a href="{{ route('knowledge_resources') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('knowledge_resources') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Resources
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                        </div>
                                    </div> --}}
                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item  cursor-pointer {{ request()->routeIs('user_profile') || request()->routeIs('user_manage_address') || request()->routeIs('user_pan_details') || request()->routeIs('edit_user_address') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#accountSettingsCollapse"
                                            aria-expanded="{{ request()->routeIs('user_profile') || request()->routeIs('user_manage_address') || request()->routeIs('user_pan_details') || request()->routeIs('edit_user_address') ? 'true' : 'false' }}"
                                            aria-controls="accountSettingsCollapse"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-id-card text-main-color icons me-3"></i>
                                                <strong>Account Settings</strong>
                                            </div>
                                            <button class="btn btn-link p-0 collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#accountSettingsCollapse"
                                                aria-expanded="false" aria-controls="accountSettingsCollapse">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="collapse {{ request()->routeIs('user_profile') || request()->routeIs('user_manage_address') || request()->routeIs('user_pan_details') || request()->routeIs('edit_user_address') || request()->routeIs('user_dependants') ? 'show' : '' }}"
                                            id="accountSettingsCollapse">
                                            <a href="{{ route('user_profile') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_profile') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="console.log('Clicked!'); event.stopPropagation()">
                                                Profile Information
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('user_dependants') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_dependants') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Dependants
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('user_manage_address') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_manage_address') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                Manage Addresses
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('user_pan_details') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_pan_details') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                PAN Card Information
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                        </div>
                                    </div>

                                   


                                    <div
                                        class="mb-0 px-3 pt-5 pb-4 menu-item cursor-pointer {{ request()->routeIs('user_myCoupon') || request()->routeIs('user_review_rating') || request()->routeIs('user_notification') || request()->routeIs('user_comment') || request()->routeIs('user_article') || request()->routeIs('user_add_article') ? '' : 'collapsed' }}">
                                        <h6 data-bs-toggle="collapse" data-bs-target="#mystuffSettingsCollapse"
                                            aria-controls="mystuffSettingsCollapse"
                                            aria-expanded="{{ request()->routeIs('user_myCoupon') || request()->routeIs('user_review_rating') || request()->routeIs('user_notification') || request()->routeIs('user_comment') || request()->routeIs('user_article') || request()->routeIs('user_add_article') ? 'true' : 'false' }}"
                                            class="text-uppercase text-muted mb-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-spinner icons me-3 text-main-color"></i>
                                                <strong>My Stuff</strong>
                                            </div>
                                            <button class="btn btn-link p-0" type="button">
                                                <i class="fa fa-plus text-muted"></i>
                                            </button>
                                        </h6>
                                        <div class="menu-item collapse  {{ request()->routeIs('user_myCoupon') || request()->routeIs('user_review_rating')  || request()->routeIs('user_comment') || request()->routeIs('user_article') || request()->routeIs('user_add_article') || request()->routeIs('user_stories') ? 'show' : '' }}"
                                            id="mystuffSettingsCollapse">
                                            <a href="{{ route('user_myCoupon') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_myCoupon') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2"
                                                onclick="event.stopPropagation()">
                                                My Coupons
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            <a href="{{ route('user_review_rating') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_review_rating') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                My Reviews & Ratings
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>

                                            {{-- <a href="{{ route('user_stories') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_stories') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                My Story
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a> --}} 
                                            
                                            <a href="{{ route('user_comment') }}"
                                                class="d-flex justify-content-between align-items-center text-decoration-none {{ request()->routeIs('user_comment') ? 'accountSettingsCollapsejndsoa text-white' : 'text-dark' }} p-2 mt-2"
                                                onclick="event.stopPropagation()">
                                                My Comment
                                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                                            </a>
                                            
                                        </div>
                                    </div>
                                </div>
                            </ul>
                        </div>
                        <div class="col-lg-9 col-md-6 col-xl-9 pe-0 order-lg-1 order-0">
                            @yield('main-content')
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal fade flip" id="ImageChangeModal" tabindex="-1" aria-hidden="true">
                <button class="modal-close-button" id="modal-close-button" data-dismiss="modal" aria-label="Close"
                    style="position: absolute;
                top: 10px;
                right: 10px;
                background: none;
                font-size: 40px;
                font-weight:300;">
                    <i class="fa fa-close"></i></button>
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <div class="d-flex justify-content-start align-items-center gap-3">
                                <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                    <img src="{{ asset('assets-frontend/img/add-host-user-icon.svg') }}"
                                        height="40" width="40" alt="title icon">
                                </div>
                                <h2 class="mb-0">Update Your Profile Image</h2>
                            </div>
                            <div class="p-2  d-flex justify-content-around align-items-center lknwrfpwe ms-2">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="modal-body p-5 text-center">
                            <div>
                                <form action="#" method="POST" class="changeProfilePic"
                                    id="changeProfilePicForm" onsubmit="changeProfilePicAction(e)"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="profileImage">
                                        <div class="circle">
                                            <img class="profile-pic"style="height: 44vh;width:22vw;"
                                                @if (Auth::user()->profile_image != null && Auth::user()->profile_image != ' ') src ="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}"
                                                @else
                                                src="{{ asset('assets-frontend/img/user.jpg') }}" @endif>
                                        </div>
                                        <div class="p-image ">
                                            <p for="image-section" class="custom-file-upload"
                                                id="custom-file-upload">
                                                Change/Update Image
                                            </p>
                                            <input class="file-upload" type="file" accept="image/*"
                                                style="padding-left: 90px;" name="profile_image"
                                                id="image-section" />
                                        </div>
                                    </div>
                                    <button type="submit" id="changeProfilePicBtn"
                                        class="btn default-btn btn-lg float-end">Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @include('frontend.include.footer2')
    @endif
</body>
{{-- ----------------------------- --}}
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
<script src="{{ asset('assets-frontend/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/Chart.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/line-chat.min.js') }}"></script>
<script src="{{ asset('assets-frontend/js/pie-chat.min.js') }}"></script>

<!----------------------------------------------------------------- silck jas-------------------------------------- -->
{{-- <script>
    document.getElementById('toggleButton').addEventListener('click', function() {
        const content = document.getElementById('accountSettingsCollapse');
        if (content.style.display === 'none' || content.style.display === '') {
            content.style.display = 'block';
            this.innerHTML = '<i class="fas fa-minus"></i>';
        } else {
            content.style.display = 'none';
            this.innerHTML = '<i class="fas fa-plus"></i>';
        }
    });
</script> --}}
<script>
    document.querySelectorAll(".menu-item a").forEach((link) => {
        link.addEventListener("click", function(event) {
            event.stopPropagation();
            let parentCollapse = this.closest(".collapse");
            if (parentCollapse) {
                parentCollapse.classList.add("show"); // Force it to stay open
            }
        });
    });
    $(document).ready(function() {
        function ProfileImageChangeModal() {
            var cmtModal = new bootstrap.Modal(document.getElementById('ImageChangeModal'), {
                keyboard: false
            });
            cmtModal.show();
        }
        $('#imageChangeModal').on('click', function(e) {
            e.preventDefault();
            console.log("change image model");
            ProfileImageChangeModal();
        })
    });
</script>
<script>
    $(document).ready(function() {
        var readURL = function(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.profile-pic').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $(".file-upload").on('change', function() {
            readURL(this);
        });
        $(".upload-button").on('click', function() {
            $(".file-upload").click();
        });
    });
</script>
<script>
    $(document).ready(function() {
        function changeProfilePicAction(e) {
            console.log("function for change profile image");
            var imageInput = $('#image-section')[0];
            var file = imageInput.files[0];
            console.log(file);
            if (file) {
                var allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    $('.profileImage').addClass('is-invalid');
                    $('.profileImage').siblings('.invalid-feedback').text(
                        'Please select a valid image file (JPEG, PNG, or GIF)').show();
                    Snackbar.show({
                        text: 'Upload The Valid Profile image To Continue',
                        pos: 'bottom-center'
                    });
                    return;
                }
            } else {
                Snackbar.show({
                    text: 'Upload The Profile image To Continue',
                    pos: 'bottom-center'
                });
                return;
            }
            var formData = new FormData($('#changeProfilePicForm')[0]);
            console.log("Submitting form...");
            formData.forEach((value, key) => {
                console.log(`${key}:`, value);
            });
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );

            $.ajax({
                url: "{{ route('update_user_profileimg_post') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        new Notify({
                            status: 'success',
                            title: "Profile Image Updated",
                            text: 'Profile Image Updated successfully',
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
                            window.location.reload();
                        }, 2000);
                    } else if (response.status == 400) {
                        Snackbar.show({
                            text: 'Profile Image Updated Failed',
                            pos: 'bottom-center'
                        });
                        $('#changeProfilePicBtn').text("");
                        $('#changeProfilePicBtn').attr('disabled', false);
                        $('#changeProfilePicBtn').text("Update");
                        new Notify({
                            status: 'error',
                            title: "Profile Image is not Updated",
                            text: 'Profile Image Updated failed ',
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
                },
                error: function(xhr, status, error) {
                    Snackbar.show({
                        text: 'Profile Image Updated Failed',
                        pos: 'bottom-center'
                    });
                    $('#changeProfilePicBtn').text("");
                    $('#changeProfilePicBtn').attr('disabled', false);
                    $('#changeProfilePicBtn').text("Update");
                    new Notify({
                        status: 'error',
                        title: "Profile Image is not Updated",
                        text: 'Profile Image Updated failed ',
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
            });
        }
        $('#changeProfilePicForm').on('submit', function(e) {
            e.preventDefault();
            changeProfilePicAction(e);
        });
        $('#changeProfilePicBtn').on('click', function(e) {
            e.preventDefault();
            changeProfilePicAction(e);
        })
    });
</script>
@yield('script')

</html>
