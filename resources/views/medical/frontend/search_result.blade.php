@extends('frontend.layout.master_layout2')
@section('main-content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <div class="page-header bg-img-hero" data-image-src="{{ asset('assets-frontend/img/header_banner_2.png') }}"
        style="background-position: center; background-size: cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <h1 class="text-center mb-3 text-white fw-bold"> Daily <span
                            class="text-primary underline position-relative">
                            Shots </span>for Autism Motivation </h1>
                    <p class="fs-17 text-white">Get inspired with your daily Autism motivation. Each shot is designed to
                        uplift,
                        encourage, and remind you of the strength and beauty within our autism community. Stay motivated,
                        stay connected.
                    </p>
                </div>
            </div>
        </div>
    </div>
    {{-- search start --}}
    <div class="container search-form__wrap">
        <div class="bg-white rounded-4 search-form shadow">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-4 col-8">
                    <!-- Start Search Result -->
                    {{-- <h6 class="fs-18 fw-semibold mb-0 text-xl-center"><strong id="shortsCount">{{ $allShorts }}</strong> --}}
                    <h6 class="fs-18 fw-semibold mb-0 text-xl-center"><strong id="shortsCount">50</strong>
                        results for All
                        Shorts</h6>
                    <!-- End Search Result -->
                </div>
                <div class="col-lg-9 col-md-8 col-4">
                    <!-- Start Button For Mobile -->
                    <div class="d-flex justify-content-end d-lg-none">
                        <!-- Start Search Button For Mobile -->
                        <button type="button" class="btn btn-outline-success btn-sm btn-offcanvas__search"> <i
                                class="fa-solid fa-magnifying-glass fs-16"></i></button>
                        <!-- End Search Button For Mobile -->
                    </div>
                    <!-- End Button For Mobile -->
                    <!-- Start Search Input Content -->
                    <form action="{{ route('shorts_search_filter') }}" method="post">
                        @csrf
                        <div class="row g-lg-2 g-xl-3 g-xxl-4 search-input__content d-none d-lg-flex">
                            <div class="col-lg-6">
                                <!-- Start Search Input With Icon -->
                                <div class="form-group has-icon">
                                    <label class="required"> Search by Keywords</label>
                                    <input type="text" name="searchText"
                                        value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}"
                                        class="form-control" placeholder="Search Shorts"><i
                                        class="fa-solid fa-magnifying-glass form-icon fs-16 position-absolute top-50"></i>
                                </div>
                                <!-- End Search Input With Icon -->
                            </div>
                            <div class="col-lg-4">
                                <!-- Start Search Input With Icon -->
                                <div class="form-group has-icon">
                                    <label class="required">Select Date Range </label>
                                    <input type="text" id="datepicker" name="dateRange"
                                        class="form-control form-control-sm"
                                        value="{{ isset($inputDate) && $inputDate != '' ? $inputDate : 'Select a Date' }}
                                    "
                                        placeholder="Select a Date" /><i
                                        class="fa fa-calendar form-icon fs-16 position-absolute top-50"></i>
                                </div>
                                <!-- End Search Input With Icon -->
                            </div>
                            <div class="col-lg-1">
                                <!-- Start Search Button -->
                                <button type="submit" class="btn btn-search btn-primary" style="padding: 0.8rem;">
                                    <i class="fa-solid fa-magnifying-glass"></i> </button>
                                <!-- End Search Button -->
                            </div>

                        </div>
                        @if (isset($variable))
                            <div>
                                <p class="mb-0 mt-1">
                                    Searching for
                                    @if (isset($textInput) && isset($inputDate) && $inputDate != '')
                                        <b>{{ $textInput }}</b> and date range <b>{{ $inputDate }}</b>
                                    @elseif (isset($textInput))
                                        <b>{{ $textInput }}</b>
                                    @elseif (isset($inputDate) && $inputDate != '')
                                        date range <b>{{ $inputDate }}</b>
                                    @endif
                                    <a class="badge rounded-pill bg-primary clearBtn"
                                        href="{{ route('homepage_shorts') }}">Clear</a>
                                </p>
                            </div>
                        @endif

                    </form>
                    <!-- End Search Input Content -->
                </div>
            </div>
        </div>
    </div>
    {{-- search end --}}
    <div class="offcanvas-search">
        <!-- Start Close Button --><a href="#"
            class="offcanvas-close align-items-center d-flex end-0 filters-close fs-21 justify-content-center position-absolute text-dark text-decoration-none top-0"><i
                class="fa-solid fa-xmark"></i></a>
        <!-- /.End Close Button -->
        <!-- Start Search Input Content For Mobile -->
        <form action="{{ route('shorts_search_filter') }}" method="post">
            @csrf
            <div class="search-input__content--mobile">
                <!-- Start Search Input With Icon -->
                <div class="has-icon position-relative mb-2">
                    <input class="form-control" type="text" name="searchText"
                        value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}" placeholder="Search Shorts">
                    <i class="fa-solid fa-magnifying-glass form-icon fs-18 position-absolute top-50 "></i>
                </div>
                <!-- /.End Search Input With Icon -->
                <!-- Start Search Input With Icon -->
                <div class="has-icon position-relative mb-2">
                    <input class="form-control" id="datepicker" name="dateRange" type="text"
                        value="{{ isset($inputDate) && $inputDate != '' ? $inputDate : 'Select a Date' }}
                "
                        placeholder="Select Date Range"> <i
                        class="fa fa-calendar form-icon fs-16 position-absolute top-50"></i>
                </div>
                <!-- Start Search Button -->
                <button type="submit" class="btn btn-primary w-100 mt-4"> <i
                        class="fa-solid fa-magnifying-glass me-2"></i>Search </button>
                <!-- /.End Search Button -->
            </div>
        </form>
        <!-- /.End Search Input Content For Mobile -->
    </div>
    <main class="main-content py-5">
        <div class="container py-3">
            <div class="row g-xl-5">
                <aside class="col-md-12 col-lg-3 filters-col content d-none d-lg-block border-end">
                    <!-- Start Sidebar filters -->
                    <div class="sidebar-filters">
                        <!-- Start Card -->
                        <div class="card mb-3">
                            <!-- Start Card Header  -->
                            <a href="#collapseOne"
                                class="align-items-center bg-white card-header d-flex fs-16 fw-semibold justify-content-between p-3 text-dark text-decoration-none"
                                data-bs-toggle="collapse" aria-expanded="true" aria-controls="collapseOne">
                                <span>Consultation Fee</span> <span class="fs-13">
                                    <i class="fa-solid fa-rotate-right"></i>
                                    <i class="fa-solid fa-sliders ms-2"></i>
                                </span> </a>
                            <!-- /.End Card Header  -->
                            <!-- Start Collapse -->
                            <div class="collapse show" id="collapseOne">
                                <div class="card-body">
                                    <!-- Start Range Slider -->
                                    <div class="js-range-slider"></div>
                                    <!-- /.End Range Slider -->
                                </div>
                            </div>
                            <!-- /.End Collapse -->
                        </div>
                        <!-- /.End Card -->
                        <!-- Start Card -->
                        <div class="card mb-3">
                            <!-- Start Card Header  -->
                            <a href="#collapseTwo"
                                class="align-items-center bg-white card-header d-flex fs-16 fw-semibold justify-content-between p-3 text-dark text-decoration-none"
                                data-bs-toggle="collapse" aria-expanded="true" aria-controls="collapseTwo">
                                <span>Locality</span> <span class="fs-13">
                                    <i class="fa-solid fa-rotate-right"></i>
                                    <i class="fa-solid fa-sliders ms-2"></i>
                                </span> </a>
                            <!-- End Card Header  -->
                            <!-- Start Collapse -->
                            <div class="collapse show" id="collapseTwo">
                                <div class="card-body">
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="" id="localityOne">
                                        <label class="form-check-label" for="localityOne"> Online Now<span
                                                class="count ms-1">(15)</span> </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="" id="localityTwo"
                                            checked="">
                                        <label class="form-check-label" for="localityTwo"> Available in next 2 hours<span
                                                class="count ms-1">(56)</span> </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="localityThree">
                                        <label class="form-check-label" for="localityThree"> Available today<span
                                                class="count ms-1">(17)</span> </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="localityFour">
                                        <label class="form-check-label" for="localityFour"> Female doctors only<span
                                                class="count ms-1">(21)</span> </label>
                                    </div>
                                    <!-- End Form Check -->
                                </div>
                            </div>
                            <!-- End Collapse -->
                        </div>
                        <!-- /.End Card -->
                        <!-- Start Card -->
                        <div class="card mb-3">
                            <!-- Start Card Header  -->
                            <a href="#collapseThree"
                                class="collapsed align-items-center bg-white card-header d-flex fs-16 fw-semibold justify-content-between p-3 text-dark text-decoration-none"
                                data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseThree">
                                <span>Review</span> <span class="fs-13">
                                    <i class="fa-solid fa-rotate-right"></i>
                                    <i class="fa-solid fa-sliders ms-2"></i>
                                </span> </a>
                            <!-- /.End Card Header  -->
                            <!-- Start Collapse -->
                            <div class="collapse" id="collapseThree">
                                <div class="card-body">
                                    <!-- Start Review -->
                                    <div class="raty"></div>
                                    <!-- End Review -->
                                </div>
                            </div>
                            <!-- /.End Collapse -->
                        </div>
                        <!-- /.End Card -->
                        <!-- Start Card -->
                        <div class="card mb-3">
                            <!-- Start Card Header  -->
                            <a href="#collapseFour"
                                class="collapsed align-items-center bg-white card-header d-flex fs-16 fw-semibold justify-content-between p-3 text-dark text-decoration-none"
                                data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseFour">
                                <span>Doctor Specialities</span> <span class="fs-13">
                                    <i class="fa-solid fa-rotate-right"></i>
                                    <i class="fa-solid fa-sliders ms-2"></i>
                                </span> </a>
                            <!-- /.End Card Header  -->
                            <!-- Start Collapse -->
                            <div class="collapse" id="collapseFour">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <!-- Start Select2 -->
                                        <select class="form-select select2" multiple="">
                                            <option value="1">General Physician</option>
                                            <option value="2">Gynecology</option>
                                            <option value="3">Pediatrics</option>
                                            <option value="4">Dermatology</option>
                                            <option value="5">Psychologist</option>
                                        </select>
                                        <!-- /.End Select2 -->
                                    </div>
                                    <h4 class="fs-16 fw-semibold mb-3">Sort By</h4>
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="sortRadioOne" checked="">
                                        <label class="form-check-label" for="sortRadioOne"> Popularity </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="sortRadioTwo">
                                        <label class="form-check-label" for="sortRadioTwo"> Relevance (Default) </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="sortRadioThree">
                                        <label class="form-check-label" for="sortRadioThree"> Fees: low to high </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="sortRadioFour">
                                        <label class="form-check-label" for="sortRadioFour"> Fees: high to low </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="sortRadioFive">
                                        <label class="form-check-label" for="sortRadioFive"> Rating </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="sortRadioSix">
                                        <label class="form-check-label" for="sortRadioSix"> Experience </label>
                                    </div>
                                    <!-- End Form Check -->
                                </div>
                            </div>
                            <!-- /.End Collapse -->
                        </div>
                        <!-- /.End Card -->
                        <!-- Start Card -->
                        <div class="card mb-3">
                            <!-- Start Card Header  -->
                            <a href="#collapseFive"
                                class="collapsed align-items-center bg-white card-header d-flex fs-16 fw-semibold justify-content-between p-3 text-dark text-decoration-none"
                                data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseFive">
                                <span>Language</span> <span class="fs-13">
                                    <i class="fa-solid fa-rotate-right"></i>
                                    <i class="fa-solid fa-sliders ms-2"></i>
                                </span> </a>
                            <!-- /.End Card Header  -->
                            <!-- Start Collapse -->
                            <div class="collapse" id="collapseFive">
                                <div class="card-body">
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="" id="lnCheckOne">
                                        <label class="form-check-label" for="lnCheckOne"> English </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value="" id="lnCheckTwo"
                                            checked="">
                                        <label class="form-check-label" for="lnCheckTwo"> Hindi </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="lnCheckThree">
                                        <label class="form-check-label" for="lnCheckThree"> Bangla </label>
                                    </div>
                                    <!-- End Form Check -->
                                    <!-- Start Form Check -->
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" value="" id="lnCheckFour">
                                        <label class="form-check-label" for="lnCheckFour"> Arabic </label>
                                    </div>
                                    <!-- End Form Check -->
                                </div>
                            </div>
                            <!-- /.End Collapse -->
                        </div>
                        <!-- /.End Card -->
                    </div>
                    <!-- End Sidebar filters -->
                </aside>
                <div class="col-md-12 col-lg-9 sidebar">
                    <!-- Start Toolbox  -->
                    <ul class="d-flex list-inline mb-4 flex-wrap">
                        <li class="list-inline-item m-1">
                            <div class="d-inline-flex align-items-center ws-nowrap"> <span
                                    class="fw-semibold me-2 text-dark">Short By:</span>
                                <!-- Start Form Select -->
                                <select class="form-select form-select-sm">
                                    <option value="sortby" selected="">Popularity</option>
                                    <option value="mostRecent">Relevance (Default)</option>
                                    <option value="newest">Fees: low to high</option>
                                    <option value="priceHighLow">Fees: high to low</option>
                                    <option value="priceLowHigh">Rating</option>
                                    <option value="topSellers">Experience</option>
                                </select>
                                <!-- Start Form Select -->
                            </div>
                        </li>
                        <li class="list-inline-item m-1">
                            <!-- Start Form Select -->
                            <select class="form-select form-select-sm">
                                <option value="alphabeticalOrderSelect1" selected="">A-to-Z</option>
                                <option value="alphabeticalOrderSelect2">Z-to-A</option>
                            </select>
                            <!-- End Form Select -->
                        </li>
                        <li class="list-inline-item m-1 ms-sm-auto">
                            <!-- Start Button Group -->
                            <div class="btn-group" role="group" aria-label="Basic example"><a
                                    href="hospital-list-1.html" class="btn btn-outline-default btn-sm active"><i
                                        class="fa-solid fa-border-all"></i></a> <a href="hospital-list-1.html"
                                    class="btn btn-outline-default btn-sm"><i class="fa-solid fa-table-list"></i></a>
                            </div>
                            <!-- End Button Group -->
                        </li>
                    </ul>
                    <!-- /.End Toolbox  -->
                    <!-- Start Hospital List -->
                    <div class="bg-grey border-0 card card-hover mb-3 overflow-hidden rounded">
                        <div class="d-sm-flex hospital-list__item">
                            <a href="{{ route('medical_view') }}"
                                class="bg-dark d-block flex-shrink-0 h-list__img overflow-hidden shadow"> <img
                                    src="{{ asset('assets-frontend/img/map/06.jpg') }}" alt="..."> </a>
                            <div class="flex-grow-1 p-4">
                                <div class="align-items-center d-flex fs-13 mb-2 star-rating">
                                    <!-- Start Star Rating -->
                                    <div class="d-flex text-warning"> <i class="fas fa-star"></i> <i
                                            class="fas fa-star"></i> <i class="fas fa-star-half-alt"></i> <i
                                            class="far fa-star"></i> <i class="far fa-star"></i> </div>
                                    <!-- /.End Star Rating -->
                                    <!-- Start Review Numbers -->
                                    <div class="ms-2 review-numbers"> <span class="reviews-stats">4.5</span> <span
                                            class="reviews-count">(862)</span> </div>
                                    <!-- /.End Review Numbers -->
                                </div>
                                <!-- Start Hospital Name -->
                                <h5 class="fs-19 fw-bold h-title mb-1 overflow-hidden text-capitalize"><a
                                        class="text-dark" href="hospital-details.html">Shaheed
                                        Monsur Ali Medical College and Hospital</a></h5>
                                <!-- /.End Hospital Name -->
                                <!-- Start Address -->
                                <address class="fw-medium text-primary">
                                    <i class="fa-solid fa-location-dot me-2"></i>1355 Market St, Suite 900
                                    San Francisco, CA 94103
                                </address>
                                <!-- /.End Address -->
                                <div class="d-flex flex-wrap mt-3"> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5"><i
                                            class="fa-solid fa-compass me-2"></i>Directions</a> <a href="tel:+4733378901"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-phone me-2"></i>(123) 456-7890</a> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-calendar-check me-2"></i>Appointment</a> </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.End Hospital List -->
                    <!-- Start Hospital List new design -->
                    <div class="bg-white border card card-hover mb-4 shadow-sm rounded overflow-hidden position-relative">
                        <!-- Decorative Border for Visual Enhancement -->
                        <div class="border-start border-3 border-primary position-absolute top-0 bottom-0 start-0"></div>

                        <div class="d-sm-flex hospital-list__item position-relative">
                            <!-- Hospital Image with Box Shadow and Rounded Corners -->
                            <a href="{{ route('medical_view') }}"
                                class="bg-dark d-block flex-shrink-0 h-list__img overflow-hidden shadow"> <img
                                    src="{{ asset('assets-frontend/img/map/01.jpg') }}" alt="...">
                            </a>

                            <div class="flex-grow-1 p-4">
                                <!-- Star Rating and Reviews -->
                                <div class="align-items-center d-flex fs-13 mb-2">
                                    <div class="d-flex text-warning me-2">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <i class="far fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <div class="ms-2 review-numbers text-muted">
                                        <span class="reviews-stats">4.5</span>
                                        <span class="reviews-count">(862 Reviews)</span>
                                    </div>
                                </div>
                                <!-- Hospital Name -->
                                <h4 class="fs-19 fw-bold h-title mb-2 text-capitalize">
                                    <a class="text-dark" href="hospital-details.html">Bangladesh Specialized Hospital</a>
                                </h4>

                                <!-- Address with a subtle style -->
                                <address class="fw-medium text-muted mb-3">
                                    <i class="fa-solid fa-location-dot me-2 text-primary"></i>
                                    1355 Market St, Suite 900, San Francisco, CA 94103
                                </address>

                                <!-- Action Buttons with Enhanced Styling -->
                                <div class="d-flex flex-wrap mt-3">
                                    <a href="#"
                                        class="btn btn-outline-primary btn-sm rounded-5 py-1 px-3 me-2 mb-2">
                                        <i class="fa-solid fa-compass me-2"></i>Directions
                                    </a>
                                    <a href="tel:+4733378901"
                                        class="btn btn-outline-success btn-sm rounded-5 py-1 px-3 me-2 mb-2">
                                        <i class="fa-solid fa-phone me-2"></i>(123) 456-7890
                                    </a>
                                    <a href="#" class="btn btn-outline-danger btn-sm rounded-5 py-1 px-3 mb-2">
                                        <i class="fa-solid fa-calendar-check me-2"></i>Appointment
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- /.End Hospital List -->
                    {{--  Docter card --}}
                    <div class="card mb-3 border-0 rounded overflow-hidden shadow">
                        <div class="card-body d-sm-flex">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <a href="doctor-profile.html">
                                        <img src="{{ asset('assets-frontend/img/avatar/01.jpg') }}"
                                            class="img-fluid rounded-circle" alt="John Doe"
                                            style="width: 80px; height: 80px;">
                                    </a>
                                    <div class="mt-2 text-center">
                                        <a href="javascript:void(0)" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-1"><a href="doctor-profile.html" class="text-dark">Dr. John
                                            Doe</a> <i class="fas fa-circle-check text-success"></i></h5>
                                    <p class="text-muted mb-2">MBBS, Dentist</p>
                                    <div>
                                        <p class="text-muted mb-1"><i class="fa-solid fa-map-marker-alt me-2"></i>0.9 mi -
                                            New York, USA <a href="javascript:void(0);" class="text-primary">Get
                                                Direction</a></p>
                                        <p class="text-muted mb-1"><i class="fa-solid fa-award me-2"></i><span>20</span>
                                            Years of Experience</p>
                                        <p class="text-muted mb-2"><i
                                                class="fas fa-star text-warning me-1"></i><span>4.5</span> (35 Reviews)</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <ul class="list-unstyled mb-3">
                                    <li class="mb-1"><i class="fas fa-clock me-2 text-success"></i>Available Today</li>
                                    <li class="mb-1"><i class="fas fa-thumbs-up me-2 text-info"></i>98% <span>(252
                                            Votes)</span></li>
                                    <li class="mb-1"><i class="fas fa-dollar-sign me-2 text-primary"></i>$1500</li>
                                </ul>
                                <div class="d-grid gap-2">
                                    <a class="btn btn-primary btn-sm" href="{{route("select_package")}}">Book Appointment</a>
                                    <a class="btn btn-outline-primary btn-sm" href="booking-2.html">Book Online
                                        Consultation</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- /.End Docter List --}}

                    {{-- Docter Card --}}
                    <div class="card border-0 shadow-lg mb-4">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <a href="doctor-profile.html">
                                    <img src="{{ asset('assets-frontend/img/avatar/01.jpg') }}"
                                        class="img-fluid rounded-start h-100" alt="Dr. John Doe">
                                </a>
                            </div>
                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column justify-content-between h-100">
                                    <div>
                                        <h5 class="card-title fw-bold"><a href="doctor-profile.html"
                                                class="text-dark">Dr. John Doe</a>
                                            <i class="fas fa-circle-check text-success"></i>
                                        </h5>
                                        <p class="text-muted mb-2">MBBS, Dentist</p>
                                        <p class="text-muted mb-3"><i
                                                class="fas fa-map-marker-alt me-2 text-primary"></i>0.9 mi - New York, USA
                                            <a href="javascript:void(0);" class="text-primary">Get Directions</a>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <p class="mb-2"><i class="fas fa-award me-2 text-info"></i>20 Years of
                                                Experience</p>
                                            <p class="mb-0"><i class="fas fa-star text-warning me-1"></i>4.5 (35
                                                Reviews)</p>
                                        </div>
                                        <div class="text-end">
                                            <ul class="list-unstyled">
                                                <li class="mb-2"><i class="fas fa-clock me-2 text-success"></i>Available
                                                    Today</li>
                                                <li class="mb-2"><i class="fas fa-thumbs-up me-2 text-info"></i>98%
                                                    <span>(252 Votes)</span>
                                                </li>
                                                <li><i class="fas fa-dollar-sign me-2 text-primary"></i>$1500</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 mt-3">
                                        <a class="btn btn-primary btn-sm" href="booking.html">Book Appointment</a>
                                        <a class="btn btn-outline-primary btn-sm" href="booking-2.html">Book Online
                                            Consultation</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- /.End Docter Card --}}
                    {{-- Docter Card --}}
                    <div class="card mb-4 border-0 shadow-sm rounded overflow-hidden">
                        <div class="row g-0">
                            <div class="col-md-3 d-flex align-items-center justify-content-center bg-light">
                                <a href="doctor-profile.html">
                                    <img src="{{ asset('assets-frontend/img/avatar/01.jpg') }}"
                                        class="img-fluid rounded-circle" alt="Dr. John Doe"
                                        style="width: 90px; height: 90px;">
                                </a>
                            </div>
                            <div class="col-md-6">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-1"><a href="doctor-profile.html"
                                            class="text-dark">Dr. John Doe</a>
                                        <i class="fas fa-circle-check text-success"></i>
                                    </h5>
                                    <p class="text-muted mb-2">MBBS, Dentist</p>
                                    <p class="text-muted mb-1"><i
                                            class="fa-solid fa-map-marker-alt me-2 text-primary"></i>New York, USA</p>
                                    <p class="text-muted mb-2"><i class="fas fa-star text-warning me-1"></i>4.5 (35
                                        Reviews)</p>
                                    <p class="text-muted mb-1"><i class="fas fa-award me-2 text-info"></i>20 Years of
                                        Experience</p>
                                </div>
                            </div>
                            <div
                                class="col-md-3 d-flex flex-column justify-content-center align-items-center bg-light p-3">
                                <ul class="list-unstyled mb-3 text-center">
                                    <li class="mb-2"><i class="fas fa-clock text-success me-2"></i>Available Today</li>
                                    <li class="mb-2"><i class="fas fa-thumbs-up text-info me-2"></i>98% (252 Votes)</li>
                                    <li class="mb-2"><i class="fas fa-dollar-sign text-primary me-2"></i>$1500</li>
                                </ul>
                                <div class="d-grid gap-2">
                                    <a class="btn btn-primary btn-sm" href="booking.html">Book Appointment</a>
                                    <a class="btn btn-outline-primary btn-sm" href="booking-2.html">Online
                                        Consultation</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- /.End Docter Card --}}
                    {{-- Docter Card --}}
                    <div class="card mb-4 border border-2 shadow-sm rounded overflow-hidden position-relative bg-white">
                        <!-- Doctor's logo at the top-right corner -->
                        {{-- <div class="position-absolute" style="top: 10px; right: 10px;">
                            <img src="{{asset('assets-frontend/img/doctor-logo.png')}}" alt="Doctor Logo" style="width: 40px; height: 40px;">
                        </div> --}}

                        <div class="card-body position-relative">
                            <div class="row align-items-center">
                                <div class="col-md-3 text-center">
                                    <!-- Larger Profile Picture -->
                                    <a href="doctor-profile.html">
                                        <img src="{{ asset('assets-frontend/img/avatar/01.jpg') }}"
                                            class="img-fluid rounded-circle border border-3" alt="Dr. John Doe"
                                            style="width: 120px; height: 120px;">
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <h4 class="fw-bold text-dark">
                                        <a href="doctor-profile.html" class="text-dark">Dr. John Doe</a>
                                        <i class="fas fa-circle-check text-success"></i>
                                    </h4>
                                    <p class="text-muted mb-1">MBBS, Dentist</p>
                                    <p class="text-muted">
                                        <i class="fa-solid fa-map-marker-alt me-2"></i>New York, USA
                                    </p>
                                    <p class="text-warning mb-2">
                                        <i class="fas fa-star me-1"></i>4.5 (35 Reviews)
                                    </p>
                                    <p class="text-info">
                                        <i class="fas fa-award me-2"></i>20 Years of Experience
                                    </p>
                                </div>
                                <div class="col-md-3 text-center">
                                    <ul class="list-unstyled mb-2">
                                        <li class="mb-2"><i class="fas fa-clock text-success me-2"></i>Available Today
                                        </li>
                                        <li class="mb-2"><i class="fas fa-thumbs-up text-info me-2"></i>98% (252 Votes)
                                        </li>
                                        <li class="mb-2"><i class="fas fa-dollar-sign text-primary me-2"></i>$1500</li>
                                    </ul>
                                    <div class="d-grid gap-2">
                                        <a class="btn btn-primary btn-sm" href="booking.html">Book Appointment</a>
                                        <a class="btn btn-outline-primary btn-sm" href="booking-2.html">Online
                                            Consultation</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    {{-- /.End Docter Card --}}
                    <!-- Start Hospital List -->
                    <div class="bg-grey border-0 card card-hover mb-3 overflow-hidden rounded">
                        <div class="d-sm-flex hospital-list__item">
                            <a href="hospital-details.html"
                                class="bg-dark d-block flex-shrink-0 h-list__img overflow-hidden shadow"> <img
                                    src="{{ asset('assets-frontend/img/map/02.jpg') }}" alt="..."> </a>
                            <div class="flex-grow-1 p-4">
                                <div class="align-items-center d-flex fs-13 mb-2 star-rating">
                                    <!-- Start Star Rating -->
                                    <div class="d-flex text-warning"> <i class="fas fa-star"></i> <i
                                            class="fas fa-star"></i> <i class="fas fa-star-half-alt"></i> <i
                                            class="far fa-star"></i> <i class="far fa-star"></i> </div>
                                    <!-- /.End Star Rating -->
                                    <!-- Start Review Numbers -->
                                    <div class="ms-2 review-numbers"> <span class="reviews-stats">4.5</span> <span
                                            class="reviews-count">(862)</span> </div>
                                    <!-- /.End Review Numbers -->
                                </div>
                                <!-- Start Hospital Name -->
                                <h5 class="fs-19 fw-bold h-title mb-1 overflow-hidden text-capitalize"><a
                                        class="text-dark" href="hospital-details.html">Combined
                                        Military Hospital (CMH)</a></h5>
                                <!-- /.End Hospital Name -->
                                <!-- Start Address -->
                                <address class="fw-medium text-primary">
                                    <i class="fa-solid fa-location-dot me-2"></i>1355 Market St, Suite 900
                                    San Francisco, CA 94103
                                </address>
                                <!-- /.End Address -->
                                <div class="d-flex flex-wrap mt-3"> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5"><i
                                            class="fa-solid fa-compass me-2"></i>Directions</a> <a href="tel:+4733378901"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-phone me-2"></i>(123) 456-7890</a> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-calendar-check me-2"></i>Appointment</a> </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.End Hospital List -->
                    <!-- Start Hospital List -->
                    <div class="bg-grey border-0 card card-hover mb-3 overflow-hidden rounded">
                        <div class="d-sm-flex hospital-list__item">
                            <a href="hospital-details.html"
                                class="bg-dark d-block flex-shrink-0 h-list__img overflow-hidden shadow"> <img
                                    src="{{ asset('assets-frontend/img/map/03.jpg') }}" alt="..."> </a>
                            <div class="flex-grow-1 p-4">
                                <div class="align-items-center d-flex fs-13 mb-2 star-rating">
                                    <!-- Start Star Rating -->
                                    <div class="d-flex text-warning"> <i class="fas fa-star"></i> <i
                                            class="fas fa-star"></i> <i class="fas fa-star-half-alt"></i> <i
                                            class="far fa-star"></i> <i class="far fa-star"></i> </div>
                                    <!-- /.End Star Rating -->
                                    <!-- Start Review Numbers -->
                                    <div class="ms-2 review-numbers"> <span class="reviews-stats">4.5</span> <span
                                            class="reviews-count">(862)</span> </div>
                                    <!-- /.End Review Numbers -->
                                </div>
                                <!-- Start Hospital Name -->
                                <h5 class="fs-19 fw-bold h-title mb-1 overflow-hidden text-capitalize"><a
                                        class="text-dark" href="hospital-details.html">Holy Family Red
                                        Crescent Medical College Hospital</a></h5>
                                <!-- /.End Hospital Name -->
                                <!-- Start Address -->
                                <address class="fw-medium text-primary">
                                    <i class="fa-solid fa-location-dot me-2"></i>1355 Market St, Suite 900
                                    San Francisco, CA 94103
                                </address>
                                <!-- /.End Address -->
                                <div class="d-flex flex-wrap mt-3"> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5"><i
                                            class="fa-solid fa-compass me-2"></i>Directions</a> <a href="tel:+4733378901"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-phone me-2"></i>(123) 456-7890</a> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-calendar-check me-2"></i>Appointment</a> </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.End Hospital List -->
                    <!-- Start Hospital List -->
                    <div class="bg-grey border-0 card card-hover mb-3 overflow-hidden rounded">
                        <div class="d-sm-flex hospital-list__item">
                            <a href="hospital-details.html"
                                class="bg-dark d-block flex-shrink-0 h-list__img overflow-hidden shadow"> <img
                                    src="{{ asset('assets-frontend/img/map/04.jpg') }}" alt="..."> </a>
                            <div class="flex-grow-1 p-4">
                                <div class="align-items-center d-flex fs-13 mb-2 star-rating">
                                    <!-- Start Star Rating -->
                                    <div class="d-flex text-warning"> <i class="fas fa-star"></i> <i
                                            class="fas fa-star"></i> <i class="fas fa-star-half-alt"></i> <i
                                            class="far fa-star"></i> <i class="far fa-star"></i> </div>
                                    <!-- /.End Star Rating -->
                                    <!-- Start Review Numbers -->
                                    <div class="ms-2 review-numbers"> <span class="reviews-stats">4.5</span> <span
                                            class="reviews-count">(862)</span> </div>
                                    <!-- /.End Review Numbers -->
                                </div>
                                <!-- Start Hospital Name -->
                                <h5 class="fs-19 fw-bold h-title mb-1 overflow-hidden text-capitalize"><a
                                        class="text-dark" href="hospital-details.html">Holy Family Red
                                        Crescent Medical College Hospital</a></h5>
                                <!-- /.End Hospital Name -->
                                <!-- Start Address -->
                                <address class="fw-medium text-primary">
                                    <i class="fa-solid fa-location-dot me-2"></i>1355 Market St, Suite 900
                                    San Francisco, CA 94103
                                </address>
                                <!-- /.End Address -->
                                <div class="d-flex flex-wrap mt-3"> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5"><i
                                            class="fa-solid fa-compass me-2"></i>Directions</a> <a href="tel:+4733378901"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-phone me-2"></i>(123) 456-7890</a> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-calendar-check me-2"></i>Appointment</a> </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.End Hospital List -->
                    <!-- Start Hospital List -->
                    <div class="bg-grey border-0 card card-hover mb-3 overflow-hidden rounded">
                        <div class="d-sm-flex hospital-list__item">
                            <a href="hospital-details.html"
                                class="bg-dark d-block flex-shrink-0 h-list__img overflow-hidden shadow"> <img
                                    src="{{ asset('assets-frontend/img/map/05.jpg') }}" alt="..."> </a>
                            <div class="flex-grow-1 p-4">
                                <div class="align-items-center d-flex fs-13 mb-2 star-rating">
                                    <!-- Start Star Rating -->
                                    <div class="d-flex text-warning"> <i class="fas fa-star"></i> <i
                                            class="fas fa-star"></i> <i class="fas fa-star-half-alt"></i> <i
                                            class="far fa-star"></i> <i class="far fa-star"></i> </div>
                                    <!-- /.End Star Rating -->
                                    <!-- Start Review Numbers -->
                                    <div class="ms-2 review-numbers"> <span class="reviews-stats">4.5</span> <span
                                            class="reviews-count">(862)</span> </div>
                                    <!-- /.End Review Numbers -->
                                </div>
                                <!-- Start Hospital Name -->
                                <h5 class="fs-19 fw-bold h-title mb-1 overflow-hidden text-capitalize"><a
                                        class="text-dark" href="hospital-details.html">Holy Family Red
                                        Crescent Medical College Hospital</a></h5>
                                <!-- /.End Hospital Name -->
                                <!-- Start Address -->
                                <address class="fw-medium text-primary">
                                    <i class="fa-solid fa-location-dot me-2"></i>1355 Market St, Suite 900
                                    San Francisco, CA 94103
                                </address>
                                <!-- /.End Address -->
                                <div class="d-flex flex-wrap mt-3"> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5"><i
                                            class="fa-solid fa-compass me-2"></i>Directions</a> <a href="tel:+4733378901"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-phone me-2"></i>(123) 456-7890</a> <a href="#"
                                        class="border directions-link fs-13 py-1 rounded-5 ms-1"><i
                                            class="fa-solid fa-calendar-check me-2"></i>Appointment</a> </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.End Hospital List -->
                    <!-- Start Pagination-->
                    <nav
                        class="align-items-center border-top d-flex flex-wrap justify-content-center justify-content-sm-between pagination mt-5">
                        <ul class="list-unstyled m-0 pages mt-3">
                            <li class="active"><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li>...</li>
                            <li><a href="#">12</a></li>
                        </ul>
                        <div class="ms-3 ms-sm-0 mt-3"><a class="btn btn-primary btn-sm" href="#">Next<i
                                    class="fa-solid fa-arrow-right ms-2"></i></a></div>
                    </nav>
                    <!-- End Pagination-->
                </div>
            </div>
        </div>
    </main>
@endsection
