@extends('frontend.layout.master_layout2')
@section('main-content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/custom.css') }}">
<link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/fontawesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets-frontend/css/medical/book_appointment/feather.css') }}">
    <div class="doctor-content">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="back-link">
                        <a href="payment.html"><i class="fa-solid fa-arrow-left-long"></i> Back</a>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="success-content">
                        <div class="success-icon">
                            <i class="fas fa-circle-check"></i>
                        </div>
                        <h4>Your Appointment Booked Succesfully</h4>
                    </div>
                    <div class="card booking-card">
                        <div class="card-body booking-card-body booking-list-body">
                            <div class="booking-doctor-left booking-success-info">
                                <div class="booking-doctor-img">
                                    <a href="javascript:void(0);">
                                        <img src="{{ asset('assets-frontend/img/book-appointment/img/doctors/doctor-02.jpg') }}" alt="John Doe" class="img-fluid">
                                    </a>
                                </div>
                                <div class="booking-doctor-info">
                                    <h4><a href="javascript:void(0);">Dr. John Doe</a></h4>
                                    <p>MBBS, Dentist</p>
                                    <div class="booking-doctor-location">
                                        <p>
                                            <i data-feather="map-pin" class="fs-6 me-2 align-middle"></i>
                                            New York, USA
                                        </p>                                        
                                    </div>                                    
                                </div>
                            </div>
                            <div class="booking-list">
                                <div class="booking-date-list consultation-date-list">
                                    <ul>
                                        <li>Booking Date: <span>Sun, 30 Aug 2023</span></li>
                                        <li>Booking Time: <span>10.00AM to 11:00AM</span></li>
                                        <li>
                                            Type of Consultation: 
                                            <span>
                                                <i data-feather="video" class="fs-6 me-2"></i> <!-- fs-6 for smaller size, me-2 for spacing -->
                                                Video Consulting
                                            </span>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="success-btn">
                        <a href="javascript:void(0);" class="btn btn-primary prime-btn">
                            Add to Google Calendar
                        </a>
                        <a href="javascript:void(0);" class="btn btn-light">
                            Appointment
                        </a>
                    </div>
                    <div class="success-dashboard-link">
                        <a href="index.html">
                            <i class="fa-solid fa-arrow-left-long"></i> Back to Dashboard
                        </a>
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