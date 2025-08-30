@extends('frontend.layout.master_layout2')
@section('main-content')
    <main class="main-content py-5">
        <div class="container py-3">
            <div class="row g-xl-5">
                <div class="g-4 justify-content-center row">
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-3 d-flex">
                        <!-- Start Card -->
                        <a href="{{ route('book_appointment') }}" class="card shadow border-0 text-inherit flex-fill w-100">
                            <div class="card-body text-center">
                                <!-- Start Title -->
                                <h5 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                    Allergist and Clinical</h5>
                                <!-- /.End Title -->
                                <!-- Start Image -->
                                <img src="{{ asset('assets-frontend/img/icon/01.jpg') }}" alt="..." height="100"
                                    width="100" class="mb-3">
                                <!-- /.End Image -->
                                <!-- Start Text -->
                                <div class="mb-2 small">Manage allergies and treat immunity</div>
                                <!-- /.End Text -->
                                <!-- Start Text -->
                                <small class="text-primary fw-medium d-block">Recurring
                                    infections, Immunity deficiency</small>
                                <!-- /.End Text -->
                            </div>
                        </a>
                        <!-- /.End Card -->
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-3 d-flex">
                        <!-- Start Card -->
                        <a href="{{ route('book_appointment') }}" class="card shadow border-0 text-inherit flex-fill w-100">
                            <div class="card-body text-center">
                                <!-- Start Title -->
                                <h5 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                    Bariatrics</h5>
                                <!-- /.End Title -->
                                <!-- Start Image -->
                                <img src="{{ asset('assets-frontend/img/icon/02.png') }}" alt="..." height="100"
                                    width="100" class="mb-3">
                                <!-- /.End Image -->
                                <!-- Start Text -->
                                <div class="mb-2 small">For obesity-related disorders</div>
                                <!-- /.End Text -->
                                <!-- Start Text -->
                                <small class="text-primary fw-medium d-block">Recurring
                                    infections, Immunity deficiency</small>
                                <!-- /.End Text -->
                            </div>
                        </a>
                        <!-- /.End Card -->
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-3 d-flex">
                        <!-- Start Card -->
                        <a href="{{ route('book_appointment') }}" class="card shadow border-0 text-inherit flex-fill w-100">
                            <div class="card-body text-center">
                                <!-- Start Title -->
                                <h5 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                    Cardiology</h5>
                                <!-- /.End Title -->
                                <!-- Start Image -->
                                <img src="{{ asset('assets-frontend/img/icon/03.jpg') }}" alt="..." height="100"
                                    width="100" class="mb-3">
                                <!-- /.End Image -->
                                <!-- Start Text -->
                                <div class="mb-2 small">For heart and blood pressure</div>
                                <!-- /.End Text -->
                                <!-- Start Text -->
                                <small class="text-primary fw-medium d-block">Recurring infections, Immunity
                                    deficiency</small>
                                <!-- /.End Text -->
                            </div>
                        </a>
                        <!-- /.End Card -->
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-3 d-flex">
                        <!-- Start Card -->
                        <a href="{{ route('book_appointment') }}" class="card shadow border-0 text-inherit flex-fill w-100">
                            <div class="card-body text-center">
                                <!-- Start Title -->
                                <h5 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                    Cold, Cough and Fever</h5>
                                <!-- /.End Title -->
                                <!-- Start Image -->
                                <img src="{{ asset('assets-frontend/img/icon/04.jpg') }}" alt="..." height="100"
                                    width="100" class="mb-3">
                                <!-- /.End Image -->
                                <!-- Start Text -->
                                <div class="mb-2 small">For common health concerns</div>
                                <!-- /.End Text -->
                                <!-- Start Text -->
                                <small class="text-primary fw-medium d-block">Fever, Eye Infection, Stomach Ache,
                                    Headache</small>
                                <!-- /.End Text -->
                            </div>
                        </a>
                        <!-- /.End Card -->
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-3 d-flex">
                        <!-- Start Card -->
                        <a href="{{ route('book_appointment') }}" class="card shadow border-0 text-inherit flex-fill w-100">
                            <div class="card-body text-center">
                                <!-- Start Title -->
                                <h5 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                    Colorectal Surgery</h5>
                                <!-- /.End Title -->
                                <!-- Start Image -->
                                <img src="{{ asset('assets-frontend/img/icon/05.jpg') }}" alt="..." height="100"
                                    width="100" class="mb-3">
                                <!-- /.End Image -->
                                <!-- Start Text -->
                                <div class="mb-2 small">For disorders of rectum, anus, and colon </div>
                                <!-- /.End Text -->
                                <!-- Start Text -->
                                <small class="text-primary fw-medium d-block">Inflammatory bowel disease, Fistula,
                                    Intestinal blockage</small>
                                <!-- /.End Text -->
                            </div>
                        </a>
                        <!-- /.End Card -->
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-3 d-flex">
                        <!-- Start Card -->
                        <a href="{{ route('book_appointment') }}" class="card shadow border-0 text-inherit flex-fill w-100">
                            <div class="card-body text-center">
                                <!-- Start Title -->
                                <h5 class="speciality-title overflow-hidden mb-1 fw-bold fs-18 mb-3">
                                    Counseling</h5>
                                <!-- /.End Title -->
                                <!-- Start Image -->
                                <img src="{{ asset('assets-frontend/img/icon/06.jpg') }}" alt="..." height="100"
                                    width="100" class="mb-3">
                                <!-- /.End Image -->
                                <!-- Start Text -->
                                <div class="mb-2 small">Emotional or mental health difficulties </div>
                                <!-- /.End Text -->
                                <!-- Start Text -->
                                <small class="text-primary fw-medium d-block">Depression, Anxiety, Mental Stress,
                                    Trauma</small>
                                <!-- /.End Text -->
                            </div>
                        </a>
                        <!-- /.End Card -->
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection
