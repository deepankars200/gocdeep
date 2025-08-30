@extends('frontend.layout.master_layout2')
@section('main-content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Start Page Header -->
    <div class="bg-img-hero position-relative profile-header py-5 text-white background-no-repeat background-size-cover"
        data-image-src="{{ asset('assets-frontend/img/header_banner_2.png') }}">
        <div class="container mt-5 mb-4 position-relative pt-5 z-index-1">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="doctor-info position-relative text-center text-white">
                        <!-- Start Speciality -->
                        <!-- <div class="fs-16 fw-semibold l-spacing-2 mb-3 text-uppercase">Ayurvedic Doctor</div> -->
                        <!-- /.End Speciality -->
                        <!-- Start Star Rating -->
                        <div class="align-items-center d-flex fs-13 justify-content-center mb-2 star-rating">
                            <!-- Start Star Rating Box -->
                            <div class="star-rating__box"> <i
                                    class="align-items-center d-inline-flex fa-star fas justify-content-center rounded-1 bg-warning text-dark"></i>
                                <i
                                    class="align-items-center d-inline-flex fa-star fas justify-content-center rounded-1 bg-warning text-dark"></i>
                                <i
                                    class="align-items-center d-inline-flex fa-star fas justify-content-center rounded-1 bg-warning text-dark "></i>
                                <i
                                    class="align-items-center d-inline-flex fa-star fas justify-content-center rounded-1 bg-warning text-dark"></i>
                                <i
                                    class="far fa-star align-items-center d-inline-flex justify-content-center rounded-1 bg-warning text-dark"></i>
                            </div>
                            <!-- /.End Star Rating Box -->
                            <!-- Start Review Numbers -->
                            <div class="ms-2 review-numbers"> <span class="reviews-stats">4.5</span> <span
                                    class="reviews-count">(862)</span> </div>
                            <!-- /.End Review Numbers -->
                        </div>
                        <!-- /.End Star Rating -->
                        <!-- Start Doctor Degrees -->
                        <h1 class="display-5 fw-semibold mb-5 text-white">Ispahani Islamia Eye Institute and Hospital
                        </h1>
                        <!-- /.End Doctor Degrees -->
                        <div class="fs-25 fw-semibold">Phone: <span
                                class="bg-warning fw-bold px-3 py-1 rounded text-danger">+88 02 814 1969</span></div>
                        <div class="h-email text-decoration-underline"><a href="/cdn-cgi/l/email-protection"
                                class="__cf_email__"
                                data-cfemail="771e191118371e041b161a1e1659101a161e1b5914181a">[email&#160;protected]</a>
                        </div>
                        <!-- Start Doctor Clinic Locations -->
                        <div class="fs-16 fw-medium l-spacing-1 mt-3 text-uppercase"><i
                                class="fa-solid fa-location-dot me-2"></i>1355 Market St, Suite 900 San Francisco, CA 94103
                        </div>
                        <!-- /.End Doctor Clinic Locations --><a href="" class="h-web_address"><i
                                class="fas fa-globe"></i> http://islamia.org.bd</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.End Page Header -->

    <div class="h-details_content py-5">
        <div class="container py-3">
            <div class="row">
                <div class="col-md-8 content pe-xxl-5">
                    <div class="cs-content">
                        <div class="mb-5">
                            <!-- Start Title -->
                            <h4 class="fw-semibold mb-4 text-capitalize"><span
                                    class="underline position-relative text-primary">About Us</span>
                            </h4>
                            <!-- End Title -->
                            <div class="card shadow border-0 text-inherit flex-fill w-100">
                                <div class="card-body p-4 p-sm-5">
                                    <div class="readmore js-read-more" data-rm-words="80">
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                            Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                            unknown printer took a galley of type and scrambled it to make a type specimen
                                            book.</p>
                                        <p>It has survived not only five centuries, but also the leap into electronic
                                            typesetting, remaining essentially unchanged. </p>
                                        <p>It was popularised in the 1960s with the release of Letraset sheets containing
                                            Lorem Ipsum passages, and more recently with desktop publishing software like
                                            Aldus PageMaker including versions of Lorem Ipsum.</p>
                                        <p>It is a long established fact that a reader will be distracted by the readable
                                            content of a page when looking at its layout. The point of using Lorem Ipsum is
                                            that it has a more-or-less normal distribution of letters, as opposed to using
                                            'Content here, content here', making it look like readable English. </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-5">
                            <!-- Start Title -->
                            <h4 class="fw-semibold mb-4 text-capitalize"><span
                                    class="underline position-relative text-primary">Departments</span>
                            </h4>
                            <!-- End Title -->
                            <div class="g-4 justify-content-center row">
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-4 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-list.html" class="card shadow border-0 text-inherit flex-fill w-100">
                                        <div class="card-body text-center">
                                            <!-- Start Title -->
                                            <h6 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                                Allergist and Clinical</h6>
                                            <!-- /.End Title -->
                                            <!-- Start Image --><img src="{{asset("assets-frontend/img/icon/01.jpg")}}" alt="..."
                                                height="80" width="80" class="mb-3">
                                            <!-- /.End Image -->
                                            <!-- Start Text -->
                                            <div class="mb-2 small">Manage allergies and treat immunity</div>
                                            <!-- /.End Text -->
                                            <!-- Start Text --><small class="text-primary fw-medium d-block">Recurring
                                                infections,
                                                Immunity deficiency</small>
                                            <!-- /.End Text -->
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-4 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-list.html" class="card shadow border-0 text-inherit flex-fill w-100">
                                        <div class="card-body text-center">
                                            <!-- Start Title -->
                                            <h6 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                                Bariatrics</h6>
                                            <!-- /.End Title -->
                                            <!-- Start Image --><img src="{{asset("assets-frontend/img/icon/02.png")}}" alt="..."
                                                height="80" width="80" class="mb-3">
                                            <!-- /.End Image -->
                                            <!-- Start Text -->
                                            <div class="mb-2 small">For obesity-related disorders</div>
                                            <!-- /.End Text -->
                                            <!-- Start Text --><small class="text-primary fw-medium d-block">Recurring
                                                infections,
                                                Immunity deficiency</small>
                                            <!-- /.End Text -->
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-4 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-list.html" class="card shadow border-0 text-inherit flex-fill w-100">
                                        <div class="card-body text-center">
                                            <!-- Start Title -->
                                            <h6 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                                Cardiology</h6>
                                            <!-- /.End Title -->
                                            <!-- Start Image --><img src="{{asset("assets-frontend/img/icon/03.jpg")}}" alt="..."
                                                height="80" width="80" class="mb-3">
                                            <!-- /.End Image -->
                                            <!-- Start Text -->
                                            <div class="mb-2 small">For heart and blood pressure</div>
                                            <!-- /.End Text -->
                                            <!-- Start Text --><small class="text-primary fw-medium d-block">Recurring
                                                infections,
                                                Immunity deficiency</small>
                                            <!-- /.End Text -->
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-4 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-list.html" class="card shadow border-0 text-inherit flex-fill w-100">
                                        <div class="card-body text-center">
                                            <!-- Start Title -->
                                            <h6 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                                Cold, Cough and Fever</h6>
                                            <!-- /.End Title -->
                                            <!-- Start Image --><img src="{{asset("assets-frontend/img/icon/04.jpg")}}" alt="..."
                                                height="80" width="80" class="mb-3">
                                            <!-- /.End Image -->
                                            <!-- Start Text -->
                                            <div class="mb-2 small">For common health concerns</div>
                                            <!-- /.End Text -->
                                            <!-- Start Text --><small class="text-primary fw-medium d-block">Fever, Eye
                                                Infection,
                                                Stomach Ache, Headache</small>
                                            <!-- /.End Text -->
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-4 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-list.html" class="card shadow border-0 text-inherit flex-fill w-100">
                                        <div class="card-body text-center">
                                            <!-- Start Title -->
                                            <h6 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                                Colorectal Surgery</h6>
                                            <!-- /.End Title -->
                                            <!-- Start Image --><img src="{{asset("assets-frontend/img/icon/05.jpg")}}" alt="..."
                                                height="80" width="80" class="mb-3">
                                            <!-- /.End Image -->
                                            <!-- Start Text -->
                                            <div class="mb-2 small">For disorders of rectum, anus, and colon </div>
                                            <!-- /.End Text -->
                                            <!-- Start Text --><small class="text-primary fw-medium d-block">Inflammatory
                                                bowel
                                                disease, Fistula, Intestinal
                                                blockage</small>
                                            <!-- /.End Text -->
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-4 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-list.html" class="card shadow border-0 text-inherit flex-fill w-100">
                                        <div class="card-body text-center">
                                            <!-- Start Title -->
                                            <h6 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                                Counseling</h6>
                                            <!-- /.End Title -->
                                            <!-- Start Image --><img src="{{asset("assets-frontend/img/icon/06.jpg")}}" alt="..."
                                                height="80" width="80" class="mb-3">
                                            <!-- /.End Image -->
                                            <!-- Start Text -->
                                            <div class="mb-2 small">Emotional or mental health difficulties </div>
                                            <!-- /.End Text -->
                                            <!-- Start Text --><small class="text-primary fw-medium d-block">Depression,
                                                Anxiety,
                                                Mental Stress, Trauma</small>
                                            <!-- /.End Text -->
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                            </div>
                        </div>
                        <div class="mb-5">
                            <!-- Start Title -->
                            <h4 class="fw-semibold mb-4 text-capitalize"><span
                                    class="underline position-relative text-primary">Doctors</span>
                            </h4>
                            <!-- End Title -->
                            <div class="row g-4">
                                <div class="col-md-6 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-details.html"
                                        class="border-0 text-inherit card overflow-hidden shadow doctor-card bg-soft-primary w-100 flex-fill">
                                        <div class="card-body p-0">
                                            <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <!-- Start Avatar Wrap -->
                                                <div
                                                    class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow">
                                                    <!-- Start Online Dot -->
                                                    <div class="online position-absolute"> <span class="heartbit"></span>
                                                        <span class="point"></span> </div>
                                                    <!-- End Online Dot -->
                                                    <!-- Start Avatar --><img src="assets/img/avatar/01.jpg"
                                                        alt="" class="rounded-bottom rounded-circle">
                                                    <!-- End Avatar -->
                                                </div>
                                                <!-- End Avatar Wrap -->
                                                <div class="flex-grow-1">
                                                    <!-- Start Name -->
                                                    <h6 class="fs-17 fw-semibold mb-2 mb-sm-1">Dr. Chaithanya Ravikumar
                                                    </h6>
                                                    <!-- End Name -->
                                                    <!-- Start Designation -->
                                                    <div class="fw-semibold mb-0 mb-sm-2 small text-primary">MBBS, MD,
                                                        FCCM, FCCP, EDIC </div>
                                                    <!-- Start Designation -->
                                                    <!-- Start Language Skills -->
                                                    <div class="d-none d-sm-block small">English, Punjabi, Hindi, English
                                                    </div>
                                                    <!-- End Language Skills -->
                                                    <!-- Start Chamber  -->
                                                    <div class="d-none d-sm-block small">Apollo Hospitals Indraprastha,
                                                        South Delhi </div>
                                                    <!-- End Chamber  -->
                                                </div>
                                            </div>
                                            <!-- <hr> -->
                                            <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                                                <div class="row g-3">
                                                    <div class="col-auto col-md-12">
                                                        <h6 class="fs-13 mb-1 text-muted">Working in</h6>
                                                        <div class="fw-bold text-black fs-15">Apollo Hospitals Dhaka</div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Rating (7668)</h6>
                                                        <div class="align-items-center d-flex fs-12">
                                                            <!-- Start Star Rating -->
                                                            <div class="d-flex star-rating text-warning"> <i
                                                                    class="fas fa-star"></i> <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                                                    class="far fa-star"></i> </div>
                                                            <!-- End Star Rating -->
                                                            <!-- Start Star Rating count -->
                                                            <div class="fw-semibold ms-1 review-numbers small text-dark">
                                                                <span class="reviews-stats">4.5</span> <span
                                                                    class="reviews-count">(862)</span> </div>
                                                            <!-- End Star Rating count -->
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Experience</h6>
                                                        <div class="fw-bold text-black fs-15">27+ Years</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <div class="col-auto">
                                                    <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                        <div class="align-items-center d-flex price-area">
                                                            <div class="fs-32 fw-bold purchase-price">
                                                                <div class="main-price text-primary">$1,199</div>
                                                            </div>
                                                            <div class="product-price ms-2 fs-13"> <del
                                                                    class="prev-price">$1,299</del>
                                                                <div class="legal text-danger">Save $100</div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 mt-2 ms-sm-3 ms-xl-0 mt-xl-2"> <strong
                                                                class="small">(incl. VAT)</strong>
                                                            <div class="small">Per consultation</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="align-self-center ms-auto"> <i
                                                        class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-md-6 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-details.html"
                                        class="border-0 text-inherit card overflow-hidden shadow doctor-card bg-soft-primary w-100 flex-fill">
                                        <div class="card-body p-0">
                                            <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <!-- Start Avatar Wrap -->
                                                <div
                                                    class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow">
                                                    <!-- Start Online Dot -->
                                                    <div class="online position-absolute"> <span class="heartbit"></span>
                                                        <span class="point"></span> </div>
                                                    <!-- End Online Dot -->
                                                    <!-- Start Avatar --><img src="assets/img/avatar/02.jpg"
                                                        alt="" class="rounded-bottom rounded-circle">
                                                    <!-- End Avatar -->
                                                </div>
                                                <!-- End Avatar Wrap -->
                                                <div class="flex-grow-1">
                                                    <!-- Start Name -->
                                                    <h6 class="fs-17 fw-semibold mb-2 mb-sm-1">Dr. Pranoti Deshpande</h6>
                                                    <!-- End Name -->
                                                    <!-- Start Designation -->
                                                    <div class="fw-semibold mb-0 mb-sm-2 small text-primary">MBBS, MD
                                                        (Dermatology, Venereology andLeprosy)</div>
                                                    <!-- Start Designation -->
                                                    <!-- Start Language Skills -->
                                                    <div class="d-none d-sm-block small">English, Punjabi, Hindi, English
                                                    </div>
                                                    <!-- End Language Skills -->
                                                    <!-- Start Chamber  -->
                                                    <div class="d-none d-sm-block small">Apollo Hospitals Indraprastha,
                                                        South Delhi </div>
                                                    <!-- End Chamber  -->
                                                </div>
                                            </div>
                                            <!-- <hr> -->
                                            <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                                                <div class="row g-3">
                                                    <div class="col-auto col-md-12">
                                                        <h6 class="fs-13 mb-1 text-muted">Working in</h6>
                                                        <div class="fw-bold text-black fs-15">Al-Fateh Medical Sevices
                                                            (Pvt) Ltd.</div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Rating (7668)</h6>
                                                        <div class="align-items-center d-flex fs-12">
                                                            <!-- Start Star Rating -->
                                                            <div class="d-flex star-rating text-warning"> <i
                                                                    class="fas fa-star"></i> <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                                                    class="far fa-star"></i> </div>
                                                            <!-- End Star Rating -->
                                                            <!-- Start Star Rating count -->
                                                            <div class="fw-semibold ms-1 review-numbers small text-dark">
                                                                <span class="reviews-stats">4.5</span> <span
                                                                    class="reviews-count">(862)</span> </div>
                                                            <!-- End Star Rating count -->
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Experience</h6>
                                                        <div class="fw-bold text-black fs-15">27+ Years</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <div class="col-auto">
                                                    <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                        <div class="align-items-center d-flex price-area">
                                                            <div class="fs-32 fw-bold purchase-price">
                                                                <div class="main-price text-primary">$1,199</div>
                                                            </div>
                                                            <div class="product-price ms-2 fs-13"> <del
                                                                    class="prev-price">$1,299</del>
                                                                <div class="legal text-danger">Save $100</div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 mt-2 ms-sm-3 ms-xl-0 mt-xl-2"> <strong
                                                                class="small">(incl. VAT)</strong>
                                                            <div class="small">Per consultation</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="align-self-center ms-auto"> <i
                                                        class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-md-6 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-details.html"
                                        class="border-0 text-inherit card overflow-hidden shadow doctor-card bg-soft-primary w-100 flex-fill">
                                        <div class="card-body p-0">
                                            <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <!-- Start Avatar Wrap -->
                                                <div
                                                    class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow">
                                                    <!-- Start Online Dot -->
                                                    <div class="online position-absolute"> <span class="heartbit"></span>
                                                        <span class="point"></span> </div>
                                                    <!-- End Online Dot -->
                                                    <!-- Start Avatar --><img src="assets/img/avatar/03.jpg"
                                                        alt="" class="rounded-bottom rounded-circle">
                                                    <!-- End Avatar -->
                                                </div>
                                                <!-- End Avatar Wrap -->
                                                <div class="flex-grow-1">
                                                    <!-- Start Name -->
                                                    <h6 class="fs-17 fw-semibold mb-2 mb-sm-1">Dr. S Madhuri</h6>
                                                    <!-- End Name -->
                                                    <!-- Start Designation -->
                                                    <div class="fw-semibold mb-0 mb-sm-2 small text-primary">MBBS, MD
                                                        (DVL), DNB, Fellow (Dermatosurgery & Lasers)</div>
                                                    <!-- Start Designation -->
                                                    <!-- Start Language Skills -->
                                                    <div class="d-none d-sm-block small">English, Punjabi, Hindi, English
                                                    </div>
                                                    <!-- End Language Skills -->
                                                    <!-- Start Chamber  -->
                                                    <div class="d-none d-sm-block small">Apollo Hospitals Indraprastha,
                                                        South Delhi </div>
                                                    <!-- End Chamber  -->
                                                </div>
                                            </div>
                                            <!-- <hr> -->
                                            <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                                                <div class="row g-3">
                                                    <div class="col-auto col-md-12">
                                                        <h6 class="fs-13 mb-1 text-muted">Working in</h6>
                                                        <div class="fw-bold text-black fs-15">Al-Madina General Hospital
                                                            (Pvt.) Ltd.</div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Rating (7668)</h6>
                                                        <div class="align-items-center d-flex fs-12">
                                                            <!-- Start Star Rating -->
                                                            <div class="d-flex star-rating text-warning"> <i
                                                                    class="fas fa-star"></i> <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                                                    class="far fa-star"></i> </div>
                                                            <!-- End Star Rating -->
                                                            <!-- Start Star Rating count -->
                                                            <div class="fw-semibold ms-1 review-numbers small text-dark">
                                                                <span class="reviews-stats">4.5</span> <span
                                                                    class="reviews-count">(862)</span> </div>
                                                            <!-- End Star Rating count -->
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Experience</h6>
                                                        <div class="fw-bold text-black fs-15">27+ Years</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <div class="col-auto">
                                                    <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                        <div class="align-items-center d-flex price-area">
                                                            <div class="fs-32 fw-bold purchase-price">
                                                                <div class="main-price text-primary">$1,599</div>
                                                            </div>
                                                            <div class="product-price ms-2 fs-13"> <del
                                                                    class="prev-price">$1,799</del>
                                                                <div class="legal text-danger">Save $200</div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 mt-2 ms-sm-3 ms-xl-0 mt-xl-2"> <strong
                                                                class="small">(incl. VAT)</strong>
                                                            <div class="small">Per consultation</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="align-self-center ms-auto"> <i
                                                        class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-md-6 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-details.html"
                                        class="border-0 text-inherit card overflow-hidden shadow doctor-card bg-soft-primary w-100 flex-fill">
                                        <div class="card-body p-0">
                                            <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <!-- Start Avatar Wrap -->
                                                <div
                                                    class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow">
                                                    <!-- Start Online Dot -->
                                                    <div class="online position-absolute"> <span class="heartbit"></span>
                                                        <span class="point"></span> </div>
                                                    <!-- End Online Dot -->
                                                    <!-- Start Avatar --><img src="assets/img/avatar/04.jpg"
                                                        alt="" class="rounded-bottom rounded-circle">
                                                    <!-- End Avatar -->
                                                </div>
                                                <!-- End Avatar Wrap -->
                                                <div class="flex-grow-1">
                                                    <!-- Start Name -->
                                                    <h6 class="fs-17 fw-semibold mb-2 mb-sm-1">Dr. Soumen Devidutta</h6>
                                                    <!-- End Name -->
                                                    <!-- Start Designation -->
                                                    <div class="fw-semibold mb-0 mb-sm-2 small text-primary">MBBS, MD, DM
                                                    </div>
                                                    <!-- Start Designation -->
                                                    <!-- Start Language Skills -->
                                                    <div class="d-none d-sm-block small">English, Punjabi, Hindi, English
                                                    </div>
                                                    <!-- End Language Skills -->
                                                    <!-- Start Chamber  -->
                                                    <div class="d-none d-sm-block small">Apollo Hospitals Indraprastha,
                                                        South Delhi </div>
                                                    <!-- End Chamber  -->
                                                </div>
                                            </div>
                                            <!-- <hr> -->
                                            <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                                                <div class="row g-3">
                                                    <div class="col-auto col-md-12">
                                                        <h6 class="fs-13 mb-1 text-muted">Working in</h6>
                                                        <div class="fw-bold text-black fs-15">Al-Helal Specialized Hospital
                                                            Ltd.</div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Rating (7668)</h6>
                                                        <div class="align-items-center d-flex fs-12">
                                                            <!-- Start Star Rating -->
                                                            <div class="d-flex star-rating text-warning"> <i
                                                                    class="fas fa-star"></i> <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                                                    class="far fa-star"></i> </div>
                                                            <!-- End Star Rating -->
                                                            <!-- Start Star Rating count -->
                                                            <div class="fw-semibold ms-1 review-numbers small text-dark">
                                                                <span class="reviews-stats">4.5</span> <span
                                                                    class="reviews-count">(862)</span> </div>
                                                            <!-- End Star Rating count -->
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Experience</h6>
                                                        <div class="fw-bold text-black fs-15">27+ Years</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <div class="col-auto">
                                                    <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                        <div class="align-items-center d-flex price-area">
                                                            <div class="fs-32 fw-bold purchase-price">
                                                                <div class="main-price text-primary">$1,100</div>
                                                            </div>
                                                            <div class="product-price ms-2 fs-13"> <del
                                                                    class="prev-price">$1,299</del>
                                                                <div class="legal text-danger">Save $199</div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 mt-2 ms-sm-3 ms-xl-0 mt-xl-2"> <strong
                                                                class="small">(incl. VAT)</strong>
                                                            <div class="small">Per consultation</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="align-self-center ms-auto"> <i
                                                        class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-md-6 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-details.html"
                                        class="border-0 text-inherit card overflow-hidden shadow doctor-card bg-soft-primary w-100 flex-fill">
                                        <div class="card-body p-0">
                                            <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <!-- Start Avatar Wrap -->
                                                <div
                                                    class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow">
                                                    <!-- Start Online Dot -->
                                                    <div class="online position-absolute"> <span class="heartbit"></span>
                                                        <span class="point"></span> </div>
                                                    <!-- End Online Dot -->
                                                    <!-- Start Avatar --><img src="assets/img/avatar/05.jpg"
                                                        alt="" class="rounded-bottom rounded-circle">
                                                    <!-- End Avatar -->
                                                </div>
                                                <!-- End Avatar Wrap -->
                                                <div class="flex-grow-1">
                                                    <!-- Start Name -->
                                                    <h6 class="fs-17 fw-semibold mb-2 mb-sm-1">Dr. Asha Mahilmaran</h6>
                                                    <!-- End Name -->
                                                    <!-- Start Designation -->
                                                    <div class="fw-semibold mb-0 mb-sm-2 small text-primary">MD, DNB, DM
                                                    </div>
                                                    <!-- Start Designation -->
                                                    <!-- Start Language Skills -->
                                                    <div class="d-none d-sm-block small">English, Punjabi, Hindi, English
                                                    </div>
                                                    <!-- End Language Skills -->
                                                    <!-- Start Chamber  -->
                                                    <div class="d-none d-sm-block small">Apollo Hospitals Indraprastha,
                                                        South Delhi </div>
                                                    <!-- End Chamber  -->
                                                </div>
                                            </div>
                                            <!-- <hr> -->
                                            <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                                                <div class="row g-3">
                                                    <div class="col-auto col-md-12">
                                                        <h6 class="fs-13 mb-1 text-muted">Working in</h6>
                                                        <div class="fw-bold text-black fs-15">Al-Raji Hospital Ltdr</div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Rating (7668)</h6>
                                                        <div class="align-items-center d-flex fs-12">
                                                            <!-- Start Star Rating -->
                                                            <div class="d-flex star-rating text-warning"> <i
                                                                    class="fas fa-star"></i> <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                                                    class="far fa-star"></i> </div>
                                                            <!-- End Star Rating -->
                                                            <!-- Start Star Rating count -->
                                                            <div class="fw-semibold ms-1 review-numbers small text-dark">
                                                                <span class="reviews-stats">4.5</span> <span
                                                                    class="reviews-count">(862)</span> </div>
                                                            <!-- End Star Rating count -->
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Experience</h6>
                                                        <div class="fw-bold text-black fs-15">27+ Years</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <div class="col-auto">
                                                    <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                        <div class="align-items-center d-flex price-area">
                                                            <div class="fs-32 fw-bold purchase-price">
                                                                <div class="main-price text-primary">$999</div>
                                                            </div>
                                                            <div class="product-price ms-2 fs-13"> <del
                                                                    class="prev-price">$1,299</del>
                                                                <div class="legal text-danger">Save $300</div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 mt-2 ms-sm-3 ms-xl-0 mt-xl-2"> <strong
                                                                class="small">(incl. VAT)</strong>
                                                            <div class="small">Per consultation</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="align-self-center ms-auto"> <i
                                                        class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                                <div class="col-md-6 d-flex">
                                    <!-- Start Card -->
                                    <a href="doctor-details.html"
                                        class="border-0 text-inherit card overflow-hidden shadow doctor-card bg-soft-primary w-100 flex-fill">
                                        <div class="card-body p-0">
                                            <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <!-- Start Avatar Wrap -->
                                                <div
                                                    class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow">
                                                    <!-- Start Online Dot -->
                                                    <div class="online position-absolute"> <span class="heartbit"></span>
                                                        <span class="point"></span> </div>
                                                    <!-- End Online Dot -->
                                                    <!-- Start Avatar --><img src="assets/img/avatar/06.jpg"
                                                        alt="" class="rounded-bottom rounded-circle">
                                                    <!-- End Avatar -->
                                                </div>
                                                <!-- End Avatar Wrap -->
                                                <div class="flex-grow-1">
                                                    <!-- Start Name -->
                                                    <h6 class="fs-17 fw-semibold mb-2 mb-sm-1">Dr. Chaithanya Ravikumar
                                                    </h6>
                                                    <!-- End Name -->
                                                    <!-- Start Designation -->
                                                    <div class="fw-semibold mb-0 mb-sm-2 small text-primary">MBBS, MD,
                                                        FCCM, FCCP, EDIC </div>
                                                    <!-- Start Designation -->
                                                    <!-- Start Language Skills -->
                                                    <div class="d-none d-sm-block small">English, Punjabi, Hindi, English
                                                    </div>
                                                    <!-- End Language Skills -->
                                                    <!-- Start Chamber  -->
                                                    <div class="d-none d-sm-block small">Apollo Hospitals Indraprastha,
                                                        South Delhi </div>
                                                    <!-- End Chamber  -->
                                                </div>
                                            </div>
                                            <!-- <hr> -->
                                            <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                                                <div class="row g-3">
                                                    <div class="col-auto col-md-12">
                                                        <h6 class="fs-13 mb-1 text-muted">Working in</h6>
                                                        <div class="fw-bold text-black fs-15">Al Anaiet Adhunik Hospital
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Rating (7668)</h6>
                                                        <div class="align-items-center d-flex fs-12">
                                                            <!-- Start Star Rating -->
                                                            <div class="d-flex star-rating text-warning"> <i
                                                                    class="fas fa-star"></i> <i class="fas fa-star"></i>
                                                                <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                                                    class="far fa-star"></i> </div>
                                                            <!-- End Star Rating -->
                                                            <!-- Start Star Rating count -->
                                                            <div class="fw-semibold ms-1 review-numbers small text-dark">
                                                                <span class="reviews-stats">4.5</span> <span
                                                                    class="reviews-count">(862)</span> </div>
                                                            <!-- End Star Rating count -->
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <h6 class="fs-13 mb-1 text-muted">Total Experience</h6>
                                                        <div class="fw-bold text-black fs-15">27+ Years</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                                                <div class="col-auto">
                                                    <div class="align-items-sm-center d-sm-flex d-xl-block">
                                                        <div class="align-items-center d-flex price-area">
                                                            <div class="fs-32 fw-bold purchase-price">
                                                                <div class="main-price text-primary">$1,199</div>
                                                            </div>
                                                            <div class="product-price ms-2 fs-13"> <del
                                                                    class="prev-price">$1,299</del>
                                                                <div class="legal text-danger">Save $100</div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 mt-2 ms-sm-3 ms-xl-0 mt-xl-2"> <strong
                                                                class="small">(incl. VAT)</strong>
                                                            <div class="small">Per consultation</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="align-self-center ms-auto"> <i
                                                        class="fa-solid fa-arrow-right fs-19 text-primary"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- /.End Card -->
                                </div>
                            </div>
                        </div>
                        <div class="mb-5">
                            <!-- Start Title -->
                            <h4 class="fw-semibold mb-4 text-capitalize"><span
                                    class="underline position-relative text-primary">Location</span>
                            </h4>
                            <!-- End Title -->
                            <!-- Start Map -->
                            <div id="map" class="border rounded-4"></div>
                            <!-- /.End Map -->
                        </div>
                    </div>
                </div>
                <div class="col-md-4 sidebar">
                    <div class="appointment-form">
                        <!-- Start Title -->
                        <h4 class="fw-semibold mb-4 text-capitalize">Book <span
                                class="underline position-relative text-primary">Appointment</span></h4>
                        <!-- End Title -->
                        <!-- Start Tabs Nav -->
                        <ul class="nav nav-tabs mb-5" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link ms-0 active" id="tab-one" data-bs-toggle="tab"
                                    data-bs-target="#tab-one-pane" type="button" role="tab"
                                    aria-controls="tab-one-pane" aria-selected="true">Returning Patient</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-two" data-bs-toggle="tab"
                                    data-bs-target="#tab-two-pane" type="button" role="tab"
                                    aria-controls="tab-two-pane" aria-selected="false">New Registration</button>
                            </li>
                        </ul>
                        <!-- /.End Tabs Nav -->
                        <!-- Start Tab Content -->
                        <div class="tab-content">
                            <!-- Start Tab Pane -->
                            <div class="tab-pane fade show active" id="tab-one-pane" role="tabpanel"
                                aria-labelledby="tab-one" tabindex="0">
                                <form>
                                    <div class="row g-4">
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Mobile Number</label>
                                                <input type="number" class="form-control">
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Appointment Date</label>
                                                <input type="text" class="form-control datepicker"
                                                    placeholder="mm-dd-yyyy">
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-6">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Department</label>
                                                <select name="state" class="form-select">
                                                    <option value="Rajshahi">Rajshahi</option>
                                                    <option value="Rangpur">Rangpur</option>
                                                    <option value="Mymensingh">Mymensingh</option>
                                                    <option value="Barisal">Barisal</option>
                                                    <option value="Chittagong">Chittagong</option>
                                                    <option value="Dhaka">Dhaka</option>
                                                    <option value="Khulna">Khulna</option>
                                                    <option value="Sylhet">Sylhet</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-6">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Doctor</label>
                                                <select name="state" class="form-select">
                                                    <option value="Rajshahi">Begumganj</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Appointment Type</label>
                                                <select name="state" class="form-select">
                                                    <option value="Live Video Call">Live Video Call</option>
                                                    <option value="Live Video Call">Docter Chamber</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Venue</label>
                                                <select name="state" class="form-select">
                                                    <option value="Farmgate Eye hospital">Farmgate Eye hospital</option>
                                                    <option value="Framget">Framget</option>
                                                    <option value="Hitech Multi Care Hospital 03">Hitech Multi Care
                                                        Hospital 03 </option>
                                                    <option value="Ispahani Islamia Eye Institute and Hospital">Ispahani
                                                        Islamia Eye Institute and Hospital</option>
                                                    <option value="national institute of child health care">national
                                                        institute of child health care </option>
                                                    <option value="Online Video Consultation Chamber">Online Video
                                                        Consultation Chamber</option>
                                                    <option value="Popular Diagnostic Center ">Popular Diagnostic Center
                                                    </option>
                                                    <option value="Uttara eye hospital">Uttara eye hospital</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Patient Type</label>
                                                <select name="state" class="form-select">
                                                    <option value="New">New</option>
                                                    <option value="Old">Old</option>
                                                    <option value="Report">Report</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Problem</label>
                                                <textarea class="form-control" placeholder="Write Your problem..." rows="2"></textarea>
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Checkbox -->
                                            <div class="form-check text-start">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    id="flexCheckDefaultOne">
                                                <label class="form-check-label" for="flexCheckDefaultOne"> I agree to the
                                                    <a href="terms-conditions.html"
                                                        class="text-decoration-underline">Terms &amp; Conditions</a>
                                                </label>
                                            </div>
                                            <!-- /.End Checkbox -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Button -->
                                            <button class="btn btn-primary btn-lg w-100" type="submit">Get
                                                Appointment</button>
                                            <!-- /.End Button -->
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="text-center"> <span>Already have an account yet? <a href="#">Sign
                                                In</a></span> </div>
                                </form>
                            </div>
                            <!-- /.End Tab Pane -->
                            <!-- Start Tab Pane -->
                            <div class="tab-pane fade" id="tab-two-pane" role="tabpanel" aria-labelledby="tab-two"
                                tabindex="0">
                                <form>
                                    <div class="row g-4">
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Patient Name</label>
                                                <input type="text" class="form-control" placeholder="Mr./Ms.">
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Phone Number</label>
                                                <input type="number" class="form-control" placeholder="+880">
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-6">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label>Date Of Birth (Optional)</label>
                                                <input type="text" class="form-control datepicker"
                                                    placeholder="mm-dd-yyyy">
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-6">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Gender</label>
                                                <select name="Gender" class="form-select">
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Appointment Date</label>
                                                <input type="text" class="form-control datepicker"
                                                    placeholder="mm-dd-yyyy">
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Department</label>
                                                <select name="Department" class="form-select">
                                                    <option value="1">Cardiology</option>
                                                    <option value="2">Allergy sex &amp; Immunology </option>
                                                    <option value="3">Laser</option>
                                                    <option value="4">Medicine</option>
                                                    <option value="5">Dentistry</option>
                                                    <option value="9">Orthopaedic </option>
                                                    <option value="10">Neuromedicine</option>
                                                    <option value="11">Cancer (Oncology) </option>
                                                    <option value="12">Gynecology</option>
                                                    <option value="13">Pediatrics (CHILD) </option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Doctor</label>
                                                <select name="Department" class="form-select">
                                                    <option value="133">Prof.Dr.Sk.Abdul Fattah</option>
                                                    <option value="449">Dr. Md. Solaiman</option>
                                                    <option value="498">Dr. Mohammad Almas</option>
                                                    <option value="598">Tamim</option>
                                                    <option value="604">Uzzal Chandro Pull</option>
                                                    <option value="610">HIMEL GHOSH</option>
                                                    <option value="613">Ashik Elahi </option>
                                                    <option value="618">Arif Absar Rizvi</option>
                                                    <option value="633">S M Sharfuddin </option>
                                                    <option value="679">Dr. Debdash Paul</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Appointment Type</label>
                                                <select name="Department" class="form-select">
                                                    <option value="Live Video Call">Live Video Call</option>
                                                    <option value="Docter Chamber">Docter Chamber</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Venue</label>
                                                <select name="Department" class="form-select">
                                                    <option value="Farmgate Eye hospital">Farmgate Eye hospital</option>
                                                    <option value="Hitech Multi Care Hospital 03">Hitech Multi Care
                                                        Hospital 03</option>
                                                    <option value="Ispahani Islamia Eye Institute and Hospital">Ispahani
                                                        Islamia Eye Institute and Hospital</option>
                                                    <option value="national institute of child health care">national
                                                        institute of child health care </option>
                                                    <option value="Online Video Consultation Chamber">Online Video
                                                        Consultation Chamber</option>
                                                    <option value="Popular Diagnostic Center ">Popular Diagnostic Center
                                                    </option>
                                                    <option value="Uttara eye hospital">Uttara eye hospital</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group (Select) -->
                                            <div class="form-group">
                                                <label class="required">Patient Type</label>
                                                <select name="Department" class="form-select">
                                                    <option value="New">New</option>
                                                    <option value="Old">Old</option>
                                                    <option value="Report">Report</option>
                                                </select>
                                            </div>
                                            <!-- /.End Form Group (Select) -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Form Group -->
                                            <div class="form-group">
                                                <label class="required">Problem</label>
                                                <textarea class="form-control" placeholder="Write Your problem..." rows="2"></textarea>
                                            </div>
                                            <!-- End Form Group -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Checkbox -->
                                            <div class="form-check text-start">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    id="flexCheckDefaultTwo">
                                                <label class="form-check-label" for="flexCheckDefaultTwo"> I agree to the
                                                    <a href="terms-conditions.html"
                                                        class="text-decoration-underline">Terms &amp;
                                                        Conditions</a> </label>
                                            </div>
                                            <!-- /.End Checkbox -->
                                        </div>
                                        <div class="col-sm-12">
                                            <!-- Start Button -->
                                            <button class="btn btn-primary btn-lg w-100" type="submit">Get
                                                Appointment</button>
                                            <!-- /.End Button -->
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="text-center"> <span>Already have an account yet? <a href="#"
                                                data-toggle="modal" data-target="#loginModal">Sign
                                                In</a></span> </div>
                                </form>
                            </div>
                            <!-- /.End Tab Pane -->
                        </div>
                        <!-- /.End Tab Content -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
