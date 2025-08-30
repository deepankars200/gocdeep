@extends('frontend.layout.master_layout2')
@section('main-content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/feather.css') }}">

    <div class="content content-space">
        <div class="container">

            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="booking-header">
                        <h4 class="booking-title">Select Available Slots</h4>
                    </div>
                    <div class="booking-date choose-date-book">
                        <p>Choose Date</p>
                        <div class="booking-range">
                            <div class="bookingrange btn">
                                <img src="{{ asset('assets-frontend/img/book-appointment/img/icons/today-icon.svg') }}"
                                    alt="calendar-mage">
                                <span></span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card booking-card">
                        <div class="card-body time-slot-card-body">
                            <div class="booking-date-slider">
                                <ul class="date-slider slick">
                                    <li class="active">
                                        <h4>Monday</h4>
                                        <p>Sep 5</p>
                                    </li>
                                    <li>
                                        <h4>Tuesday</h4>
                                        <p>Sep 6</p>
                                    </li>
                                    <li>
                                        <h4>Wednesday</h4>
                                        <p>Sep 7</p>
                                    </li>
                                    <li>
                                        <h4>Thursday</h4>
                                        <p>Sep 8</p>
                                    </li>
                                    <li>
                                        <h4>Friday</h4>
                                        <p>Sep 9</p>
                                    </li>
                                    <li>
                                        <h4>Saturday</h4>
                                        <p>Sep 10</p>
                                    </li>
                                    <li>
                                        <h4>Sunday</h4>
                                        <p>Sep 11</p>
                                    </li>
                                    <li>
                                        <h4>Monday</h4>
                                        <p>Sep 12</p>
                                    </li>
                                </ul>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4">
                                    <div class="time-slot time-slot-blk">
                                        <h4>Morning</h4>
                                        <div class="time-slot-list">
                                            <ul>
                                                <li>
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 09:00 - 09:30</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 10:00 - 10:30</span>
                                                    </a>
                                                </li>
                                                <li class="time-slot-open time-slot-morning">
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 11:00 - 11:30</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="load-more-timings load-more-morning">
                                                        <a href="javascript:void(0);">Load More</a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <div class="time-slot time-slot-blk">
                                        <h4>Afternoon</h4>
                                        <div class="time-slot-list">
                                            <ul>
                                                <li>
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 12:00 - 12:30</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="timing active" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 01:00 - 01:30</span>
                                                    </a>
                                                </li>
                                                <li class="time-slot-open time-slot-afternoon">
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 02:30 - 03:00</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="load-more-timings load-more-afternoon">
                                                        <a href="javascript:void(0);">Load More</a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <div class="time-slot time-slot-blk">
                                        <h4>Evening</h4>
                                        <div class="time-slot-list">
                                            <ul>
                                                <li>
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 03:00 - 03:30</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 04:00 - 04:30</span>
                                                    </a>
                                                </li>
                                                <li class="time-slot-open time-slot-evening">
                                                    <a class="timing" href="javascript:void(0);">
                                                        <span><i class="fa-regular fa-clock"></i> 05:00 - 05:30</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="load-more-timings load-more-evening">
                                                        <a href="javascript:void(0);">Load More</a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="booking-btn">
                        <span class="btn btn-primary prime-btn justify-content-center align-items-center"
                            @if (Auth::check()) onclick="openQueryModal('e')"
                            @else
                            onclick="openLoginModal('e')" @endif>
                            Next <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="booking-header">
                        <h4 class="booking-title">Booking Summary</h4>
                    </div>
                    <div class="card booking-card">
                        <div class="card-body booking-card-body">
                            <div class="booking-doctor-details">
                                <div class="booking-doctor-left">
                                    <div class="booking-doctor-img">
                                        <a href="doctor-profile.html">
                                            <img src="{{ asset('assets-frontend/img/book-appointment/img/doctors/doctor-01.jpg') }}"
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
                                        <i class="fas fa-check-circle"></i>
                                        <a href="doctor-profile-settings.html">Edit</a>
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
                                            alt="device-message">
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
    <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="justify-content-center">
                    <h3>Login</h3>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mt-4 text-center">
                        <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="required">Phone Number / Email</label>
                                <input type="text" id="phNum" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input type="password" class="form-control password" id="user_password" name="password"
                                    autocomplete="off">
                                <i class="far fa-eye-slash"></i>
                                <div class="invalid-feedback text-start">Password didn't match</div>
                            </div>
                            {{-- <button type="submit" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign
                                In </button> --}}
                                <a href="{{route('patient_details')}}" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign
                                    In </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
@endsection

@section('script')
{{-- <script src="{{ asset('js/slick.js') }}" type="text/javascript"></script> --}}
{{-- <script src="{{ asset('assets-frontend/plugins/slick/slick.min.js') }}" type="text/javascript"></script> --}}
<script src="{{ asset('assets/libs/moment/min/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/libs/feather.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets-frontend/js/medical/script.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets-frontend/js/medical/daterangepicker.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets-frontend/js/medical/rocket-loader.min.js') }}" type="text/javascript"></script>
    <script>
        function openQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.show();
        }

        function closeQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.hide();
        }

        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
        }
    </script>
@endsection
