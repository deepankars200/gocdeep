@extends('frontend.layout.master_layout_user')

@section('main-content')

    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between   mb-3">
            <h1 class="mb-0">My Dashboard</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{route('Index')}}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Dashboard</a>
        
                </div>
            </div>
        </div>
        <div class="my-dashboard-content row">
            <div class="col-12 px-0 mb-4">
                <div class="greeting-banner w-100 text-start  my-auto">
                    <div class="greeting-heading">
                        <h1><span class="text-black">Good Morning !</span> <span class="text-capitalize">{{ Auth::user()->name }}</span></h1>
                        <p class="text-gray">Have a nice day at work</p>
                    </div>
                    <img class="greeting-banner-img1" src="{{ asset('assets-frontend/img/bg-img-01.png') }}" alt="">
                </div>
            </div>
            <div class="col-xl-8 d-flex ps-0">
                <div class="dashboard-card w-100">
                    <div class="dashboard-card-head">
                        <div class="header-title">
                            <h5>Health Records</h5>
                        </div>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="row">
                            <div class="col-sm-7">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="health-records icon-orange"><span><i class="fa fa-heart"></i>Heart
                                                Rate</span>
                                            <h3>140 Bpm <sup> 2%</sup></h3>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="health-records icon-amber"><span><i class="fa fa-thermometer-4"></i>Body
                                                Temprature</span>
                                            <h3>37.5 C</h3>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="health-records icon-dark-blue"><span><i
                                                    class="fa fa-plus-square"></i>Glucose Level</span>
                                            <h3>70 - 90<sup> 6%</sup></h3>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="health-records icon-blue"><span><i class="fa fa-pencil"></i>SPo2</span>
                                            <h3>96%</h3>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="health-records icon-red"><span><i class="fa fa-compress"></i>Blood
                                                Pressure</span>
                                            <h3>100 mg/dl<sup> 2%</sup></h3>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="health-records icon-purple"><span><i class="fa fa-user-plus"></i>BMI
                                            </span>
                                            <h3>20.1 kg/m2</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="report-gen-date mt-3">
                                            <p>Report generated on last visit : 25 Mar 2025 <span><i
                                                        class="fa fa-copy"></i></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="chart-over-all-report">
                                    <h5>Overall Report</h5>
                                    <div class="chart-inner">
                                        <canvas id="BA-chart-job-error" width="335" height="260"></canvas>
                                    </div>
                                    <span class="health-percentage">Your health is 95% Normal</span>
                                    <a class="btn btn-primary-gradient w-100 "
                                        href="/react/template/patient/medicaldetails">View Details<i
                                            class="fa fa-chevron-right ms-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 d-flex pe-0">
                <div class="favourites-dashboard w-100">
                    <div class="book-appointment-head">
                        <h3><span>Book a new</span>Appointment</h3><span class="add-icon"><a
                                href="/react/template/patient/dashboard"><i class="fa fa-plus-circle"></i></a></span>
                    </div>
                    <div class="dashboard-card w-100">
                        <div class="dashboard-card-head">
                            <div class="header-title">
                                <h5>Favourites</h5>
                            </div>
                            <div class="card-view-link"><a href="/react/template/patient/favourites">View All</a></div>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Dr. Edalin</a></h5>
                                        <span>Endodontists</span>
                                    </div>
                                </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                        class="fa fa-calendar"></i></a>
                            </div>
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Dr. Maloney</a></h5>
                                        <span>Cardiologist</span>
                                    </div>
                                </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                        class="fa fa-calendar"></i></a>
                            </div>
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Dr. Wayne&nbsp;</a></h5>
                                        <span>Dental Specialist</span>
                                    </div>
                                </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                        class="fa fa-calendar"></i></a>
                            </div>
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Dr. Wayne&nbsp;</a></h5>
                                        <span>Dental Specialist</span>
                                    </div>
                                </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                        class="fa fa-calendar"></i></a>
                            </div>
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Dr. Wayne&nbsp;</a></h5>
                                        <span>Dental Specialist</span>
                                    </div>
                                </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                        class="fa fa-calendar"></i></a>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 d-flex ps-0">
                <div class="dashboard-main-col w-100">
                    <div class="dashboard-card dashboard-slider w-100">
                        <div class="dashboard-card-head">
                            <div class="header-title">
                                <h5>Appointment</h5>
                            </div>
                            <div class="card-view-link">
                                <div id="date_picker">
                                    <div id="date_picker_input">

                                        <input type="text" id="date"
                                            class="date-picks onFocus border-0 py-0 px-2 h-auto" readonly />
                                    </div>
                                    <div id="date_picker_calendar" class="hidden">
                                        <div id="calendar_header">
                                            <button class="cal-btn back"><img
                                                    src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAAAsTAAALEwEAmpwYAAABJUlEQVR4nO2Uv0oDQRCHR9BKrAQJ2FgIdnc7njtzSbMzd7lGC80T5DXMW+gzpNJHsPEJYuELBA60EBELsfIfBGIixvNyt0IKP9h2vt3fb1iAfxaCXZt0DGuOrO8+jmHNQ3JHnwLDeutrOI4lJDcTAcngDwSDSUSkCbK++RSEJAdfejCkfX+31/63oq1N15H0rn7Bch80s42Z22SsdGsLrHQLVxZJLioLSC8BYKlQELLbQpanCrk/Y+y2C4dPFd6bP3s9hrI455aR9GqO219HUbRSWjB6xV5qDcnL7wJ5RZs2oQpIelqi2BOoShBkq0g6LMg932m11qAOhnX/5+zlEHyALOczhp+BL6x1DSR9mPoOHsM42QSfGE6yUR+kQxO7ttfhC80HheuaG9wAq10AAAAASUVORK5CYII="></button>
                                            <span class="text-white "></span>
                                            <button class="cal-btn front"><img
                                                    src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAAAsTAAALEwEAmpwYAAABJUlEQVR4nO2Uv0oDQRCHR9BKrAQJ2FgIdnc7njtzSbMzd7lGC80T5DXMW+gzpNJHsPEJYuELBA60EBELsfIfBGIixvNyt0IKP9h2vt3fb1iAfxaCXZt0DGuOrO8+jmHNQ3JHnwLDeutrOI4lJDcTAcngDwSDSUSkCbK++RSEJAdfejCkfX+31/63oq1N15H0rn7Bch80s42Z22SsdGsLrHQLVxZJLioLSC8BYKlQELLbQpanCrk/Y+y2C4dPFd6bP3s9hrI455aR9GqO219HUbRSWjB6xV5qDcnL7wJ5RZs2oQpIelqi2BOoShBkq0g6LMg932m11qAOhnX/5+zlEHyALOczhp+BL6x1DSR9mPoOHsM42QSfGE6yUR+kQxO7ttfhC80HheuaG9wAq10AAAAASUVORK5CYII="></button>
                                        </div>
                                        <div id="cal_wrapper">
                                            <div id="cal_days"></div>
                                            <div id="calendar_main"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="apponiment-dates">

                                <div class="appointment-dash-card mt-0">
                                    <div class="doctor-fav-list">
                                        <div class="doctor-info-profile"><a class="table-avatar"
                                                href="/react/template/patient/dashboard"><img alt="Img"
                                                    src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                            <div class="doctor-name-info">
                                                <h5><a href="/react/template/patient/dashboard">Dr.Edalin Hendry</a></h5>
                                                <span>Dentist</span>
                                            </div>
                                        </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                                class="fa fa-hospital-o"></i></a>
                                    </div>
                                    <div class="date-time">
                                        <p><i class="fa fa-clock-o"></i>21 Mar 2025 - 10:30 PM </p>
                                    </div>
                                    <div class="card-btns"><a class="btn btn-gray"
                                            href="/react/template/patient/patient-chat"><i
                                                class="fa fa-comment-o"></i>Chat Now</a><a class="btn btn-outline-primary"
                                            href="/react/template/patient/patient-appointments"><i
                                                class="fa fa-calendar-check-o" style="color: "></i>Attend</a></div>
                                </div>
                                <div class="appointment-dash-card">
                                    <div class="doctor-fav-list">
                                        <div class="doctor-info-profile"><a class="table-avatar"
                                                href="/react/template/patient/dashboard"><img alt="Img"
                                                    src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                            <div class="doctor-name-info">
                                                <h5><a href="/react/template/patient/dashboard">Dr.Juliet Gabriel</a></h5>
                                                <span>Cardiologist</span>
                                            </div>
                                        </div><a class="cal-plus-icon" href="/react/template/patient/dashboard"><i
                                                class="fa fa-video-camera"></i></a>
                                    </div>
                                    <div class="date-time">
                                        <p><i class="fa fa-clock-o"></i>22 Mar 2025 - 10:30 PM</p>
                                    </div>
                                    <div class="card-btns"><a class="btn btn-gray"
                                            href="/react/template/patient/patient-chat"><i
                                                class="fa fa-comment-o"></i>Chat Now</a><a class="btn btn-outline-primary"
                                            href="/react/template/patient/patient-appointments"><i
                                                class="fa fa-calendar-check-o"></i>Attend</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-card w-100">
                        <div class="dashboard-card-head">
                            <div class="header-title">
                                <h5>Notifications</h5>
                            </div>
                            <div class="card-view-link"><a href="/react/template/patient/dashboard">View All</a></div>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="table-responsive">
                                <table class="table dashboard-table">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-violet"><i class="fa fa-bell"></i>
                                                    </div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">Booking Confirmed
                                                                on <span> 21 Mar 2025 </span> 10:30 AM</a></h6><span
                                                            class="message-time">Just Now</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-blue"><i class="fa fa-star"></i>
                                                    </div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">You have a <span>
                                                                    New </span> Review for your Appointment </a></h6><span
                                                            class="message-time">5 Days ago</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-blue"><i class="fa fa-star"></i>
                                                    </div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">You have a <span>
                                                                    New </span> Review for your Appointment </a></h6><span
                                                            class="message-time">5 Days ago</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-blue"><i class="fa fa-star"></i>
                                                    </div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">You have a <span>
                                                                    New </span> Review for your Appointment </a></h6><span
                                                            class="message-time">5 Days ago</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-red"><i
                                                            class="fa fa-calendar-check-o"></i></div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">You have
                                                                Appointment with <span> Ahmed </span> by 01:20 PM </a></h6>
                                                        <span class="message-time">12:55 PM</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-yellow"><i class="fa fa-money"></i>
                                                    </div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">Sent an amount of
                                                                <span> $200 </span> for an Appointment by 01:20 PM </a></h6>
                                                        <span class="message-time">2 Days ago</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="table-noti-info">
                                                    <div class="table-noti-icon color-yellow"><i class="fa fa-money"></i>
                                                    </div>
                                                    <div class="table-noti-message">
                                                        <h6><a href="/react/template/patient/dashboard">Sent an amount of
                                                                <span> $200 </span> for an Appointment by 01:20 PM </a></h6>
                                                        <span class="message-time">2 Days ago</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7 d-flex pe-0">
                <div class="dashboard-main-col w-100">
                    <div class="dashboard-card w-100">
                        <div class="dashboard-card-head">
                            <div class="header-title">
                                <h5>Analytics</h5>
                            </div>
                           
                        </div>
                        <div class="dashboard-card-body">

                            <canvas id="barChart"></canvas>

                        </div>
                    </div>
                    <div class="dashboard-card dashboard-slider flex-fill">
                        <div class="dashboard-card-head">
                            <div class="header-title">
                                <h5>Past Appointments</h5>
                            </div>
                            <div class="card-view-link d-flex gap-4">
                                <div class="arrow cursor-pointer px-2" id="prev"><i class="fa fa-chevron-left"></i>
                                </div>
                                <div class="arrow cursor-pointer px-2" id="next"><i class="fa fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        <div class="dashboard-card-body">
                            <section>
                                <div id="cCarousel">


                                    <div id="carousel-vp">
                                        <div id="cCarousel-inner">

                                            <article class="cCarousel-item">

                                                <div class="appointment-dash-card past-appointment mt-0 w-100">
                                                    <div class="doctor-fav-list">
                                                        <div class="doctor-info-profile">
                                                            <a href="#" class="table-avatar">
                                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                    alt="Img">
                                                            </a>
                                                            <div class="doctor-name-info">
                                                                <h5><a href="#">Dr.Edalin Hendry</a></h5>
                                                                <span>Dental Specialist</span>
                                                            </div>
                                                        </div>
                                                        <span class="bg-orange badge"><i
                                                                class="isax isax-video5 me-1"></i>30 Min</span>
                                                    </div>
                                                    <div class="appointment-date-info">
                                                        <h6>Thursday, Mar 2024</h6>
                                                        <ul>
                                                            <li>
                                                                <span><i class="isax isax-clock5"></i></span>Time : 04:00
                                                                PM - 04:30 PM (30 Min)
                                                            </li>
                                                            <li>
                                                                <span><i class="isax isax-location5"></i></span>Newyork,
                                                                United States
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-btns mt-3">
                                                        <a href="patient-appointments.html"
                                                            class="btn btn-md btn-outline-primary ms-0 me-3 ">Reschedule</a>
                                                        <a href="patient-appointment-details.html"
                                                            class="btn btn-md btn-primary-gradient ">View
                                                            Details</a>
                                                    </div>
                                                </div>
                                            </article>

                                            <article class="cCarousel-item">

                                                <div class="appointment-dash-card past-appointment mt-0 w-100">
                                                    <div class="doctor-fav-list">
                                                        <div class="doctor-info-profile">
                                                            <a href="#" class="table-avatar">
                                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                    alt="Img">
                                                            </a>
                                                            <div class="doctor-name-info">
                                                                <h5><a href="#">Dr.Edalin Hendry</a></h5>
                                                                <span>Dental Specialist</span>
                                                            </div>
                                                        </div>
                                                        <span class="bg-orange badge"><i
                                                                class="isax isax-video5 me-1"></i>30 Min</span>
                                                    </div>
                                                    <div class="appointment-date-info">
                                                        <h6>Thursday, Mar 2024</h6>
                                                        <ul>
                                                            <li>
                                                                <span><i class="isax isax-clock5"></i></span>Time : 04:00
                                                                PM - 04:30 PM (30 Min)
                                                            </li>
                                                            <li>
                                                                <span><i class="isax isax-location5"></i></span>Newyork,
                                                                United States
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-btns mt-3">
                                                        <a href="patient-appointments.html"
                                                            class="btn btn-md btn-outline-primary ms-0 me-3 ">Reschedule</a>
                                                        <a href="patient-appointment-details.html"
                                                            class="btn btn-md btn-primary-gradient ">View
                                                            Details</a>
                                                    </div>
                                                </div>
                                            </article>

                                            <article class="cCarousel-item">

                                                <div class="appointment-dash-card past-appointment mt-0 w-100">
                                                    <div class="doctor-fav-list">
                                                        <div class="doctor-info-profile">
                                                            <a href="#" class="table-avatar">
                                                                <img
                                                                    src="{{ asset('assets/images/users/avatar-1.jpg') }}">
                                                            </a>
                                                            <div class="doctor-name-info">
                                                                <h5><a href="#">Dr.Edalin Hendry</a></h5>
                                                                <span>Dental Specialist</span>
                                                            </div>
                                                        </div>
                                                        <span class="bg-orange badge"><i
                                                                class="isax isax-video5 me-1"></i>30 Min</span>
                                                    </div>
                                                    <div class="appointment-date-info">
                                                        <h6>Thursday, Mar 2024</h6>
                                                        <ul>
                                                            <li>
                                                                <span><i class="isax isax-clock5"></i></span>Time : 04:00
                                                                PM - 04:30 PM (30 Min)
                                                            </li>
                                                            <li>
                                                                <span><i class="isax isax-location5"></i></span>Newyork,
                                                                United States
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-btns mt-3">
                                                        <a href="patient-appointments.html"
                                                            class="btn btn-md btn-outline-primary ms-0 me-3 ">Reschedule</a>
                                                        <a href="patient-appointment-details.html"
                                                            class="btn btn-md btn-primary-gradient ">View
                                                            Details</a>
                                                    </div>
                                                </div>
                                            </article>

                                            <article class="cCarousel-item">

                                                <div class="appointment-dash-card past-appointment mt-0 w-100">
                                                    <div class="doctor-fav-list">
                                                        <div class="doctor-info-profile">
                                                            <a href="#" class="table-avatar">
                                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                    alt="Img">
                                                            </a>
                                                            <div class="doctor-name-info">
                                                                <h5><a href="#">Dr.Edalin Hendry</a></h5>
                                                                <span>Dental Specialist</span>
                                                            </div>
                                                        </div>
                                                        <span class="bg-orange badge"><i
                                                                class="isax isax-video5 me-1"></i>30 Min</span>
                                                    </div>
                                                    <div class="appointment-date-info">
                                                        <h6>Thursday, Mar 2024</h6>
                                                        <ul>
                                                            <li>
                                                                <span><i class="isax isax-clock5"></i></span>Time : 04:00
                                                                PM - 04:30 PM (30 Min)
                                                            </li>
                                                            <li>
                                                                <span><i class="isax isax-location5"></i></span>Newyork,
                                                                United States
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-btns mt-3">
                                                        <a href="patient-appointments.html"
                                                            class="btn btn-md btn-outline-primary ms-0 me-3 ">Reschedule</a>
                                                        <a href="patient-appointment-details.html"
                                                            class="btn btn-md btn-primary-gradient ">View
                                                            Details</a>
                                                    </div>
                                                </div>
                                            </article>

                                            <article class="cCarousel-item">

                                                <div class="appointment-dash-card past-appointment mt-0 w-100">
                                                    <div class="doctor-fav-list">
                                                        <div class="doctor-info-profile">
                                                            <a href="#" class="table-avatar">
                                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                    alt="Img">
                                                            </a>
                                                            <div class="doctor-name-info">
                                                                <h5><a href="#">Dr.Edalin Hendry</a></h5>
                                                                <span>Dental Specialist</span>
                                                            </div>
                                                        </div>
                                                        <span class="bg-orange badge"><i
                                                                class="isax isax-video5 me-1"></i>30 Min</span>
                                                    </div>
                                                    <div class="appointment-date-info">
                                                        <h6>Thursday, Mar 2024</h6>
                                                        <ul>
                                                            <li>
                                                                <span><i class="isax isax-clock5"></i></span>Time : 04:00
                                                                PM - 04:30 PM (30 Min)
                                                            </li>
                                                            <li>
                                                                <span><i class="isax isax-location5"></i></span>Newyork,
                                                                United States
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-btns mt-3">
                                                        <a href="patient-appointments.html"
                                                            class="btn btn-md btn-outline-primary ms-0 me-3 ">Reschedule</a>
                                                        <a href="patient-appointment-details.html"
                                                            class="btn btn-md btn-primary-gradient ">View
                                                            Details</a>
                                                    </div>
                                                </div>
                                            </article>

                                            <article class="cCarousel-item">

                                                <div class="appointment-dash-card past-appointment mt-0 w-100">
                                                    <div class="doctor-fav-list">
                                                        <div class="doctor-info-profile">
                                                            <a href="#" class="table-avatar">
                                                                <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                    alt="Img">
                                                            </a>
                                                            <div class="doctor-name-info">
                                                                <h5><a href="#">Dr.Edalin Hendry</a></h5>
                                                                <span>Dental Specialist</span>
                                                            </div>
                                                        </div>
                                                        <span class="bg-orange badge"><i
                                                                class="isax isax-video5 me-1"></i>30 Min</span>
                                                    </div>
                                                    <div class="appointment-date-info">
                                                        <h6>Thursday, Mar 2024</h6>
                                                        <ul>
                                                            <li>
                                                                <span><i class="isax isax-clock5"></i></span>Time : 04:00
                                                                PM - 04:30 PM (30 Min)
                                                            </li>
                                                            <li>
                                                                <span><i class="isax isax-location5"></i></span>Newyork,
                                                                United States
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-btns mt-3">
                                                        <a href="patient-appointments.html"
                                                            class="btn btn-md btn-outline-primary ms-0 me-3 ">Reschedule</a>
                                                        <a href="patient-appointment-details.html"
                                                            class="btn btn-md btn-primary-gradient ">View
                                                            Details</a>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    <div class="dashboard-card w-100">
                        <div class="dashboard-card-head">
                            <div class="header-title">
                                <h5>Dependant</h5>
                            </div>
                            <div class="card-view-link"><a class="add-new" data-bs-toggle="modal"
                                    data-bs-target="#add_dependent" href="/react/template/patient/dashboard"><i
                                        class="fa fa-plus-circle me-2"></i>Add New</a><a
                                    href="/react/template/patient/dependent">View All</a></div>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Laura</a></h5><span>Mother - 58
                                            years 20 days</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center"><a class="cal-plus-icon me-2"
                                        href="/react/template/patient/dashboard"><i class=" fa fa-calendar"></i></a><a
                                        class="cal-plus-icon" href="/react/template/patient/dependent"><i
                                            class="fa fa-eye"></i></a>
                                </div>
                            </div>
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Mathew</a></h5><span>Father - 59
                                            years 15 days</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center"><a class="cal-plus-icon me-2"
                                        href="/react/template/patient/dashboard"><i class=" fa fa-calendar"></i></a><a
                                        class="cal-plus-icon" href="/react/template/patient/dependent"><i
                                            class="fa fa-eye"></i></a>
                                </div>
                            </div>
                            <div class="doctor-fav-list">
                                <div class="doctor-info-profile"><a class="table-avatar"
                                        href="/react/template/patient/dashboard"><img alt="Img"
                                            src="{{ asset('assets/images/users/avatar-1.jpg') }}"></a>
                                    <div class="doctor-name-info">
                                        <h5><a href="/react/template/patient/dashboard">Mathew</a></h5><span>Father - 59
                                            years 15 days</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center"><a class="cal-plus-icon me-2"
                                        href="/react/template/patient/dashboard"><i class=" fa fa-calendar"></i></a><a
                                        class="cal-plus-icon" href="/react/template/patient/dependent"><i
                                            class="fa fa-eye"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 d-flex px-0">
                <div class="dashboard-card w-100">
                    <div class="dashboard-card-head">
                        <div class="header-title">
                            <h5>Reports</h5>
                        </div>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="account-detail-table">
                            <!-- Tab Menu -->
                            <nav class="patient-dash-tab nav-css border-0 pb-0">
                                <ul class="nav nav-tabs-bottom" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" href="#appoint-tab" data-bs-toggle="tab"
                                            aria-selected="true" role="tab">Appointments</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" href="#medical-tab" data-bs-toggle="tab"
                                            aria-selected="false" tabindex="-1" role="tab">Medical Records</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" href="#prsc-tab" data-bs-toggle="tab" aria-selected="false"
                                            tabindex="-1" role="tab">Prescriptions</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" href="#invoice-tab" data-bs-toggle="tab"
                                            aria-selected="false" tabindex="-1" role="tab">Invoices</a>
                                    </li>
                                </ul>
                            </nav>
                            <!-- /Tab Menu -->

                            <!-- Tab Content -->
                            <div class="tab-content pt-0">

                                <!-- Appointments Tab -->
                                <div id="appoint-tab" class="tab-pane fade show active" role="tabpanel">
                                    <div class="custom-new-table">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Doctor</th>
                                                        <th>Date</th>
                                                        <th>Type</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <a href="javascript:void(0);"><span
                                                                    class="link-primary">#AP1236</span></a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Dr. Robert Womack</a>
                                                            </h2>
                                                        </td>
                                                        <td>21 Mar 2024, 10:30 AM</td>
                                                        <td>Video call</td>
                                                        <td>
                                                            <span
                                                                class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                                    class="fa fa-circle me-1 fs-7"></i>Upcoming</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="javascript:void(0);"><span
                                                                    class="link-primary">#AP3656</span></a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Dr. Patricia Cassidy</a>
                                                            </h2>
                                                        </td>
                                                        <td>28 Mar 2024, 11:40 AM</td>
                                                        <td>Clinic Visit</td>
                                                        <td>
                                                            <span
                                                                class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                                    class="fa fa-circle me-1 fs-7"></i>Completed</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="javascript:void(0);"><span
                                                                    class="link-primary">#AP1246</span></a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Dr. Kevin Evans</a>
                                                            </h2>
                                                        </td>
                                                        <td>02 Apr 2024, 09:20 AM</td>
                                                        <td>Audio Call</td>
                                                        <td>
                                                            <span
                                                                class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                                                    class="fa fa-circle me-1 fs-7"></i>Completed</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="javascript:void(0);"><span
                                                                    class="link-primary">#AP6985</span></a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Dr. Lisa Keating</a>
                                                            </h2>
                                                        </td>
                                                        <td>15 Apr 2024, 04:10 PM</td>
                                                        <td>Clinic Visit</td>
                                                        <td>
                                                            <span
                                                                class="badge badge-xs p-2 badge-soft-danger inline-flex align-items-center"><i
                                                                    class="fa fa-circle me-1 fs-7"></i>Cancelled</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="javascript:void(0);"><span
                                                                    class="link-primary">#AP3659</span></a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Dr. John Hammer</a>
                                                            </h2>
                                                        </td>
                                                        <td>10 May 2024, 06:00 PM</td>
                                                        <td>Video Call</td>
                                                        <td>
                                                            <span
                                                                class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                                    class="fa fa-circle me-1 fs-7"></i>Upcoming</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Appointments Tab -->

                                <!-- Medical Records Tab -->
                                <div class="tab-pane fade" id="medical-tab" role="tabpanel">
                                    <div class="custom-table">
                                        <div class="table-responsive">
                                            <table class="table table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Name</th>
                                                        <th>Date</th>
                                                        <th>Record For</th>
                                                        <th>Comments</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><a href="javascript:void(0);" class="link-primary">#MR1236</a>
                                                        </td>
                                                        <td>
                                                            <a href="javascript:void(0);" class="lab-icon">Electro
                                                                cardiography</a>
                                                        </td>
                                                        <td>24 Mar 2024</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="paitent-details.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-3.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="paitent-details.html">Hendrita Clark</a>
                                                            </h2>
                                                        </td>
                                                        <td>Take Good Rest</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_report">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="javascript:void(0);" class="link-primary">#MR3656</a>
                                                        </td>
                                                        <td>
                                                            <a href="javascript:void(0);" class="lab-icon">Complete Blood
                                                                Count</a>
                                                        </td>
                                                        <td>10 Apr 2024</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="paitent-details.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="paitent-details.html">Laura Stewart</a>
                                                            </h2>
                                                        </td>
                                                        <td>Stable, no change</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_report">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="javascript:void(0);" class="link-primary">#MR1246</a>
                                                        </td>
                                                        <td>
                                                            <a href="javascript:void(0);" class="lab-icon">Blood Glucose
                                                                Test</a>
                                                        </td>
                                                        <td>19 Apr 2024</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="paitent-details.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="paitent-details.html">Mathew Charles&nbsp;</a>
                                                            </h2>
                                                        </td>
                                                        <td>All Clear</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_report">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="javascript:void(0);" class="link-primary">#MR6985</a>
                                                        </td>
                                                        <td>
                                                            <a href="javascript:void(0);" class="lab-icon">Liver Function
                                                                Tests</a>
                                                        </td>
                                                        <td>27 Apr 2024</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="paitent-details.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="paitent-details.html">Christopher Joseph</a>
                                                            </h2>
                                                        </td>
                                                        <td>Stable, no change</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_report">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="#" class="link-primary">#MR3659</a></td>
                                                        <td>
                                                            <a href="javascript:void(0);" class="lab-icon">Blood
                                                                Cultures</a>
                                                        </td>
                                                        <td>10 May 2024</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="paitent-details.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="paitent-details.html">Elisa Salcedo</a>
                                                            </h2>
                                                        </td>
                                                        <td>Take Good Rest</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_report">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Medical Records Tab -->

                                <!-- Prescriptions Tab -->
                                <div class="tab-pane fade" id="prsc-tab" role="tabpanel">
                                    <div class="custom-table">
                                        <div class="table-responsive">
                                            <table class="table table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Name</th>
                                                        <th>Date</th>
                                                        <th>Prescriped By</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="link-primary"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#view_prescription">#P1236</a></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                class="lab-icon prescription">Prescription</a>
                                                        </td>
                                                        <td>21 Mar 2024, 10:30 AM</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Edalin Hendry</a>
                                                            </h2>
                                                        </td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_prescription">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="link-primary"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#view_prescription">#P3656</a></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                class="lab-icon prescription">Prescription</a>
                                                        </td>
                                                        <td>28 Mar 2024, 11:40 AM</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">John Homes</a>
                                                            </h2>
                                                        </td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_prescription">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="link-primary"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#view_prescription">#P1246</a></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                class="lab-icon prescription">Prescription</a>
                                                        </td>
                                                        <td>11 Apr 2024, 09:00 AM</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Shanta Neill</a>
                                                            </h2>
                                                        </td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_prescription">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="link-primary"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#view_prescription">#P6985</a></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                class="lab-icon prescription">Prescription</a>
                                                        </td>
                                                        <td>15 Apr 2024, 02:30 PM</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Anthony Tran</a>
                                                            </h2>
                                                        </td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_prescription">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="link-primary"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#view_prescription">#P3659</a></td>
                                                        <td>
                                                            <a href="javascript:void(0);"
                                                                class="lab-icon prescription">Prescription</a>
                                                        </td>
                                                        <td>23 Apr 2024, 06:40 PM</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Susan Lingo</a>
                                                            </h2>
                                                        </td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#view_prescription">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Prescriptions Tab -->

                                <!--Invoices Tab -->
                                <div class="tab-pane fade" id="invoice-tab" role="tabpanel">
                                    <div class="custom-table">
                                        <div class="table-responsive">
                                            <table class="table table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Doctor</th>
                                                        <th>Appointment Date</th>
                                                        <th>Booked on</th>
                                                        <th>Amount</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#invoice_view"
                                                                class="link-primary">#INV1236</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Edalin Hendry</a>
                                                            </h2>
                                                        </td>
                                                        <td>24 Mar 2024</td>
                                                        <td>21 Mar 2024</td>
                                                        <td>$300</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#invoice_view">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#invoice_view"
                                                                class="link-primary">#NV3656</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">John Homes</a>
                                                            </h2>
                                                        </td>
                                                        <td>17 Mar 2024</td>
                                                        <td>14 Mar 2024</td>
                                                        <td>$450</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#invoice_view">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#invoice_view"
                                                                class="link-primary">#INV1246</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Shanta Neill</a>
                                                            </h2>
                                                        </td>
                                                        <td>11 Mar 2024</td>
                                                        <td>07 Mar 2024</td>
                                                        <td>$250</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#invoice_view">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#invoice_view"
                                                                class="link-primary">#INV6985</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Anthony Tran</a>
                                                            </h2>
                                                        </td>
                                                        <td>26 Feb 2024</td>
                                                        <td>23 Feb 2024</td>
                                                        <td>$320</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#invoice_view">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#invoice_view"
                                                                class="link-primary">#INV3659</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.html"
                                                                    class="avatar avatar-sm me-2">
                                                                    <img class="avatar-img"
                                                                        src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.html">Susan Lingo</a>
                                                            </h2>
                                                        </td>
                                                        <td>18 Feb 2024</td>
                                                        <td>15 Feb 2024</td>
                                                        <td>$480</td>
                                                        <td>
                                                            <div class="action-item">
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#invoice_view">
                                                                    <i class="fa fa-link"></i>
                                                                </a>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#delete_modal">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Invoices Tab -->

                            </div>
                            <!-- Tab Content -->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('script')
    <script>
        $('.active-doctor').on('click', function() {
            // alert('success');
            $('.doctor-sub-list').addClass('.show');
        });
    </script>
    <SCRIPT>
        var barChartData = {
            labels: [
                "Absence of OB",
                "Closeness",
                "Credibility",
                "Heritage",
                "M Disclosure",
                "Provenance",
                "Reliability",
                "Transparency"
            ],
            datasets: [{
                    label: "American Express",
                    backgroundColor: "pink",
                    borderColor: "red",
                    borderWidth: 1,
                    data: [3, 5, 6, 7, 3, 5, 6, 7]
                },
                {
                    label: "Mastercard",
                    backgroundColor: "lightblue",
                    borderColor: "blue",
                    borderWidth: 1,
                    data: [4, 7, 3, 6, 10, 7, 4, 6]
                },
                {
                    label: "Paypal",
                    backgroundColor: "lightgreen",
                    borderColor: "green",
                    borderWidth: 1,
                    data: [10, 7, 4, 6, 9, 7, 3, 10]
                },
                {
                    label: "Visa",
                    backgroundColor: "yellow",
                    borderColor: "orange",
                    borderWidth: 1,
                    data: [6, 9, 7, 3, 10, 7, 4, 6]
                }
            ]
        };

        var chartOptions = {
            responsive: true,
            legend: {
                position: "top"
            },
            title: {
                display: true,
                text: "Chart.js Bar Chart"
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }

        window.onload = function() {
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myBar = new Chart(ctx, {
                type: "bar",
                data: barChartData,
                options: chartOptions
            });
        };
    </SCRIPT>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabLinks = document.querySelectorAll('.nav-link');

            tabLinks.forEach(link => {
                link.addEventListener('click', function() {
                    tabLinks.forEach(tab => tab.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
    <script>
        var ctx = document.getElementById("barChart").getContext('2d');
        var barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sst", "Sun"],
                datasets: [{
                    label: 'data-1',
                    data: [12, 19, 3, 17, 28, 24, 7],
                    backgroundColor: "#0D96E4"
                }, {
                    label: 'data-2',
                    data: [30, 29, 5, 5, 20, 3, 10],
                    backgroundColor: "rgb(4, 189, 108)"
                }]
            }
        });
    </script>
    <script>
        var BAChartDataValue = [
            5,
            17,
            9,
            12,
            2,
        ]; /* 개발 연동 데이터 */
        var BAChartDataLabel = [
            'gvuhb',
            'kjwfgwoe',
            'kjdvn',
            'wejn',
            'lwqekn',
        ]; /* 개발 연동 데이터 */
        var BAChartJobErrColors = [
            'rgba(26, 176, 169, 1)',
            'rgba(119, 209, 190, 1)',
            'rgba(127, 188, 212, 1)',
            'rgba(28, 120, 212, 1)',
            'rgba(3, 3, 158, 1)',
        ];

        var BAChartCountTotal = 0;
        if (BAChartDataValue.length > 0) {
            BAChartCountTotal = BAChartDataValue.reduce(function(acc, currentVal, currentIdx, arr) {
                return acc + currentVal;
            }, 0);
        }

        window.addEventListener('load', function() {
            var BAChartCtx = document.getElementById('BA-chart-job-error').getContext('2d');
            var BAChartJobErr = new Chart(BAChartCtx, {
                type: 'doughnut',
                data: {
                    labels: BAChartDataLabel,
                    datasets: [{
                        data: BAChartDataValue,
                        backgroundColor: BAChartJobErrColors,
                        borderColor: '#fff',
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    // title: {
                    //     display: true,
                    //     position: 'top',
                    //     fontSize: 12,
                    //     fontColor: '#000',
                    //     fontStyle: 'bold',
                    //     padding: 14,
                    //     text: 'wekl',
                    // },
                    plugins: {
                        labels: [{
                                render: 'label',
                                fontColor: '#000',
                                position: 'outside'
                            },
                            {
                                render: 'percentage',
                                fontColor: '#fff',
                            }
                        ],
                        doughnutlabel: {
                            labels: [{
                                text: 'Total: ' + BAChartCountTotal,
                            }]
                        }
                    },
                    legend: {
                        display: true
                    }
                }
            });
        });
    </script>
    <script>
        const prev = document.querySelector("#prev");
        const next = document.querySelector("#next");

        let carouselVp = document.querySelector("#carousel-vp");

        let cCarouselInner = document.querySelector("#cCarousel-inner");
        let carouselInnerWidth = cCarouselInner.getBoundingClientRect().width;
        let gsnjhgsaretjn = document.querySelector(".cell_wrapper");
        let jndiou = document.querySelector("#date_picker_calendar");

        let leftValue = 0;

        // Variable used to set the carousel movement value (card's width + gap)
        const totalMovementSize =
            parseFloat(
                document.querySelector(".cCarousel-item").getBoundingClientRect().width,
                10
            ) +
            parseFloat(
                window.getComputedStyle(cCarouselInner).getPropertyValue("gap"),
                10
            );

        prev.addEventListener("click", () => {
            if (!leftValue == 0) {
                leftValue -= -totalMovementSize;
                cCarouselInner.style.left = leftValue + "px";
            }
        });

        next.addEventListener("click", () => {
            const carouselVpWidth = carouselVp.getBoundingClientRect().width;
            if (carouselInnerWidth - Math.abs(leftValue) > carouselVpWidth) {
                leftValue -= totalMovementSize;
                cCarouselInner.style.left = leftValue + "px";
            }
        });
        gsnjhgsaretjn.addEventListener("click", () => {
            alert('success')
            jndiou.addClass('d-none');
        });
        const mediaQuery510 = window.matchMedia("(max-width: 510px)");
        const mediaQuery770 = window.matchMedia("(max-width: 770px)");

        mediaQuery510.addEventListener("change", mediaManagement);
        mediaQuery770.addEventListener("change", mediaManagement);

        let oldViewportWidth = window.innerWidth;

        function mediaManagement() {
            const newViewportWidth = window.innerWidth;

            if (leftValue <= -totalMovementSize && oldViewportWidth < newViewportWidth) {
                leftValue += totalMovementSize;
                cCarouselInner.style.left = leftValue + "px";
                oldViewportWidth = newViewportWidth;
            } else if (
                leftValue <= -totalMovementSize &&
                oldViewportWidth > newViewportWidth
            ) {
                leftValue -= totalMovementSize;
                cCarouselInner.style.left = leftValue + "px";
                oldViewportWidth = newViewportWidth;
            }
        }
    </script>
    <script>
        /*
         * Refactor JSX
         * From https://medium.com/swlh/build-a-date-picker-in-15mins-using-javascript-react-from-scratch-f6932c77db09
         * Into vanilla JS for project
         */

        const calendar = document.querySelector("#calendar_main"),
            input = document.querySelector("#date"),
            calHeader = document.querySelector("#calendar_header"),
            calHeaderTitle = document.querySelector("#calendar_header span"),
            calDays = document.querySelector("#cal_days"),
            days = [
                "Sunday",
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday",
                "Saturday"
            ],
            months = [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December"
            ];

        let oneDay = 60 * 60 * 24 * 1000;
        let todayTimestamp =
            Date.now() -
            (Date.now() % oneDay) +
            new Date().getTimezoneOffset() * 1000 * 60;

        let selectedDay = todayTimestamp;
        // console.log(selectedDay); // Str in millisec

        // Get num of days in month
        // month param 0-11
        const getNumberOfDays = (year, month) => {
            return 40 - new Date(year, month, 40).getDate();
        };
        // getNumberOfDays(2023, 1);

        // Calc day details
        const getDayDetails = (args) => {
            let date = args.index - args.firstDay;
            let day = args.index % 7;
            // console.log(day)
            let prevMonth = args.month - 1;
            let prevYear = args.year;
            if (prevMonth < 0) {
                prevMonth = 11;
                prevYear--;
            }
            let prevMonthNumberOfDays = getNumberOfDays(prevYear, prevMonth);

            let _date =
                (date < 0 ? prevMonthNumberOfDays + date : date % args.numberOfDays) + 1;
            // console.log(_date)
            let month = date < 0 ? -1 : date >= args.numberOfDays ? 1 : 0;
            let timestamp = new Date(args.year, args.month, _date).getTime();
            // console.log(timestamp)
            return {
                date: _date,
                day,
                month,
                timestamp,
                dayString: days[day]
            };
        };

        // [{}] each {} with details for each day of month
        const getMonthDetails = (year, month) => {
            let firstDay = new Date(year, month).getDay();
            let numberOfDays = getNumberOfDays(year, month);
            let monthArray = [];
            let rows = 5;
            let currentDay = null;
            let index = 0;
            let cols = 7;

            for (let row = 0; row < rows; row++) {
                for (let col = 0; col < cols; col++) {
                    currentDay = getDayDetails({
                        index,
                        numberOfDays,
                        firstDay,
                        year,
                        month
                    });
                    monthArray.push(currentDay);
                    index++;
                }
            }
            return monthArray;
        };
        // getMonthDetails(2023, 3)

        // Variables that get updated with "state" changes
        let date = new Date();
        let year = date.getFullYear();
        let month = date.getMonth();
        let monthDetails = getMonthDetails(year, month);

        const isCurrentDay = (day, cell) => {
            if (day.timestamp === todayTimestamp) {
                cell.classList.add("active");
                cell.classList.add("isCurrent");

            }
        };

        // Checks if day is one selected
        const isSelectedDay = (day, cell) => {
            if (day.timestamp === selectedDay) {
                cell.classList.add("active");
                cell.classList.add("isSelected");
            }
        };

        // Get month str
        const getMonthStr = (month) =>
            months[Math.max(Math.min(11, month), 0)] || "Month";
        // console.log(getMonthStr(month))

        // Set year using arrows
        const setHeaderNav = (offset) => {
            month = month + offset;
            if (month === -1) {
                month = 11;
                year--;
            } else if (month === 12) {
                month = 0;
                year++;
            }
            monthDetails = getMonthDetails(year, month);
            // console.log(getMonthDetails(year, month))
            return {
                year,
                month,
                monthDetails
            };
        };

        // Set dynamic calendar header
        const setHeader = (year, month) => {
            calHeaderTitle.innerHTML = getMonthStr(month) + " " + year;
        };

        // Set calendar header
        setHeader(year, month);

        // 1677139200000 => "2023-02-23"
        const getDateStringFromTimestamp = (timestamp) => {
            let dateObject = new Date(timestamp);
            let month = dateObject.getMonth();
            let date = dateObject.getDate();
            // return (
            //   dateObject.getFullYear() +
            //   "-" +
            //   (month < 10 ? "0" + month : month) +
            //   "-" +
            //   (date < 10 ? "0" + date : date)
            // );
            return `${getMonthStr(month)} ${date}, ${dateObject.getFullYear()}`;
        };

        const setDateToInput = (timestamp) => {
            let dateString = getDateStringFromTimestamp(timestamp);
            input.value = dateString;
        };
        setDateToInput(todayTimestamp);

        // Add days row to calendar
        for (let i = 0; i < days.length; i++) {
            let div = document.createElement("div"),
                span = document.createElement("span");

            div.classList.add("cell_wrapper");
            // div.classList.add("cal_days");
            span.classList.add("cell_item");

            span.innerText = days[i].slice(0, 2);

            div.appendChild(span);
            calDays.appendChild(div);
        }

        // Add dates to calendar
        const setCalBody = (monthDetails) => {
            // Add dates to calendar
            for (let i = 0; i < monthDetails.length; i++) {
                let div = document.createElement("div"),
                    span = document.createElement("span");

                div.classList.add("cell_wrapper");
                div.classList.add("cal_date");
                monthDetails[i].month === 0 && div.classList.add("current");
                monthDetails[i].month === 0 && isCurrentDay(monthDetails[i], div);
                span.classList.add("cell_item");

                span.innerText = monthDetails[i].date;

                div.appendChild(span);
                calendar.appendChild(div);
            }
        };

        setCalBody(monthDetails);

        const updateCalendar = (btn) => {
            let newCal, offset;
            if (btn.classList.contains("back")) {
                // let { year, month, monthDetails } = setHeaderNav(-1);
                offset = -1;
            } else if (btn.classList.contains("front")) {
                // let { year, month, monthDetails } = setHeaderNav(1);
                offset = 1;
            }
            newCal = setHeaderNav(offset);
            // console.log(monthDetails)
            setHeader(newCal.year, newCal.month);
            calendar.innerHTML = "";
            setCalBody(newCal.monthDetails);
        };

        // Only one calendar date is selected
        const selectOnClick = () => {
            document.querySelectorAll(".cell_wrapper").forEach((cell) => {
                cell.classList.contains("isSelected") && cell.classList.remove("active");

                if (cell.classList.contains("isCurrent") &&
                    !cell.classList.contains("active")) {
                    cell.querySelector("span").classList.add("inactive_indicator");
                }
            });
        };


        const updateInput = () => {
            let currentDay = document.querySelector(".isCurrent");

            // Update input based on clicked cell
            document.querySelectorAll(".cell_wrapper").forEach((cell) => {
                if (cell.classList.contains("current")) {
                    cell.addEventListener("click", (e) => {
                        let cell_date = e.target.textContent;

                        currentDay !== null && currentDay.classList.remove("active");

                        for (let i = 0; i < monthDetails.length; i++) {
                            if (monthDetails[i].month === 0) {
                                if (monthDetails[i].date.toString() === cell_date) {
                                    selectedDay = monthDetails[i].timestamp;
                                    setDateToInput(selectedDay);
                                    selectOnClick();

                                    isSelectedDay(monthDetails[i], cell);

                                    cell.querySelector('span').classList.contains(
                                        'inactive_indicator') &&
                                        cell.querySelector('span').classList.remove(
                                            'inactive_indicator');
                                }
                            }
                        }
                    });
                }
            });
        };

        updateInput();
        let inputs = document.querySelector(".date-picks");

        // Set header nav actions
        document.querySelectorAll(".cal-btn").forEach((btn) => {
            btn.addEventListener("click", () => {
                updateCalendar(btn);
                updateInput();
            });
        });

        inputs.addEventListener('click', () => {
            document.querySelector('#date_picker_calendar').classList.toggle('hidden');
            document.querySelector('#date_picker_input').classList.toggle('showCal');
            document.querySelector('#date').classList.toggle('onFocus');
        });
    </script>
@endsection
