@extends('frontend.layout.master_layout2')
@section('main-content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/feather.css') }}">

    <style>
        .icon-space {
            margin-right: 8px;
            /* Adjust the value as needed */
        }
    </style>
    <div class="content content-space">
        <div class="container">
            <div class="doctor-content">
                <div class="container">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="back-link">
                                <a href="paitent-details.html"><i class="fa-solid fa-arrow-left-long"></i> Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-8 col-md-6">
                            <div class="paitent-header">
                                <h4 class="paitent-title">Type of Consultation</h4>
                            </div>
                            <div class="consultation-grid">
                                <div class="consultation-info">
                                    <p>Online Consultation</p>
                                    <div class="consultation-list">
                                        <ul>
                                            <li>
                                                <div class="consultation-types active">
                                                    <a href="javascript:void(0);">
                                                        <i data-feather="video" class="icon-space"></i> Video Consulting
                                                    </a>
                                                    <span><i class="fas fa-circle-check"></i></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="consultation-types">
                                                    <a href="javascript:void(0);">
                                                        <i data-feather="mic" class="icon-space"></i> Audio Consulting
                                                    </a>
                                                    <span><i class="fas fa-circle-check"></i></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="consultation-types">
                                                    <a href="javascript:void(0);">
                                                        <i data-feather="message-square" class="icon-space"></i> Chat
                                                        Consulting
                                                    </a>
                                                    <span><i class="fas fa-circle-check"></i></span>
                                                </div>
                                            </li>
                                        </ul>

                                    </div>
                                </div>
                                <div class="consultation-info">
                                    <p>Home Visit</p>
                                    <div class="consultation-list">
                                        <ul>
                                            <li>
                                                <div class="consultation-types">
                                                    <a href="javascript:void(0);">
                                                        <i data-feather="home" class="icon-space"></i> Home Visit
                                                    </a>
                                                    <span><i class="fas fa-circle-check"></i></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="consultation-types">
                                                    <a href="javascript:void(0);">
                                                        <i data-feather="users" class="icon-space"></i> Consult Instatly
                                                    </a>
                                                    <span><i class="fas fa-circle-check"></i></span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="booking-btn">
                                <a href="{{route('payment_page')}}"
                                    class="btn btn-primary prime-btn justify-content-center align-items-center">
                                    Next <i data-feather="arrow-right-circle" class="icon-space" ></i>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="booking-header">
                                <h4 class="booking-title">Booking Summary</h4>
                            </div>
                            <div class="card booking-card">
                                <div class="card-body booking-card-body">
                                    <div class="booking-doctor-details">
                                        <div class="booking-doctor-left">
                                            <div class="booking-doctor-img">
                                                <a href="doctor-profile.html">
                                                    <img src="{{ asset('assets-frontend/img/book-appointment/img/doctors/dentist-doctor-01.jpg') }}"
                                                        alt="John Doe">
                                                </a>
                                            </div>
                                            <div class="booking-doctor-info">
                                                <h4><a href="doctor-profile.html">Dr. John Doe</a></h4>
                                                <p>MBBS, Dentist</p>
                                            </div>
                                        </div>
                                        <div class="booking-doctor-right">
                                            <p>
                                                <i class="fas fa-circle-check"></i>
                                                <a href="doctor-profile-settings.html">Edit</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card booking-card">
                                <div class="card-body booking-card-body booking-list-body">
                                    <div class="booking-list">
                                        <div class="booking-date-list">
                                            <ul>
                                                <li>Booking Date: <span>Sun, 30 Aug 2023</span></li>
                                                <li>Booking Time: <span>10.00AM to 11:00AM</span></li>
                                            </ul>
                                        </div>
                                        <div class="booking-doctor-right">
                                            <p>
                                                <a href="booking.html">Edit</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card booking-card">
                                <div class="card-body booking-card-body">
                                    <div class="booking-doctor-details">
                                        <div class="booking-doctor-left">
                                            <div class="booking-doctor-img">
                                                <a href="javascript:void(0);">
                                                    <img src="{{ asset('assets-frontend/img/book-appointment/img/patients/patient3.jpg') }}"
                                                        alt="John Smith">
                                                </a>
                                            </div>
                                            <div class="booking-doctor-info">
                                                <h4><a href="profile-settings.html">John Smith</a></h4>
                                                <p>P123456</p>
                                            </div>
                                        </div>
                                        <div class="booking-doctor-right">
                                            <p>
                                                <a href="profile-settings.html">Edit</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card booking-card">
                                <div class="card-body booking-card-body">
                                    <div class="booking-doctor-details">
                                        <div class="booking-device">
                                            <div class="booking-device-img">
                                                <img src="{{ asset('assets-frontend/img/book-appointment/img/icons/device-message.svg') }}"
                                                    alt="device-message-image">
                                            </div>
                                            <div class="booking-doctor-info">
                                                <h3>We can help you</h3>
                                                <p class="device-text">Call us +1 888-888-8888 (or) chat with our customer
                                                    support team.</p>
                                                <a href="chat.html" class="btn">Chat With Us</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card booking-card mb-0">
                                <div class="card-body booking-card-body">
                                    <div class="booking-doctor-details">
                                        <div class="booking-device">
                                            <div class="booking-device-img">
                                                <img src="{{ asset('assets-frontend/img/book-appointment/img/icons/smart-phone.svg') }}"
                                                    alt="smart-phone">
                                            </div>
                                            <div class="booking-doctor-info">
                                                <h3>Get the App</h3>
                                                <p class="device-text">Download our app for better experience and for more
                                                    feature</p>
                                                <div class="app-images">
                                                    <a href="javascript:void(0);">
                                                        <img src="{{ asset('assets-frontend/img/book-appointment/img/google-img.svg') }}"
                                                            alt="google-image">
                                                    </a>
                                                    <a href="javascript:void(0);">
                                                        <img src="{{ asset('assets-frontend/img/book-appointment/img/app-img.svg') }}"
                                                            alt="app-image">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets-frontend/js/medical/feather.min.js') }}" type="text/javascript"></script>
@endsection

@section('script')
    <script>
        feather.replace(); // This will replace all <i> tags with the actual icons
    </script>
@endsection
