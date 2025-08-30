@extends('frontend.layout.master_layout2')

@section('main-content')
    <div class="page-content">
        {{-- @php
            dd("Intial Dashboard");
        @endphp --}}
    </div>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-lg-12 ps-0 pe-0">
                <div
                    class="block-page-db comment-wrap  d-flex justify-content-start align-items-center gap-5 p-3 border-1p w-100 position-relative">
                    <div class="block-page-profile-sec d-flex justify-content-center align-items-center">
                        @if (Auth::user()->profile_image == ''|| Auth::user()->profile_image == null)
                        <img class="" src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" alt="">    
                        @else
                        <img class="" src="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}" alt="">
                        @endif
                    </div>
                    <div class="">
                        <h2 class="mb-2 text-white"><span>Good Morning !</span> {{ Auth::user()->name }}</h2>
                        <p class="text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam, provident.</p>
                        <p><span class="common-pills4">Edit</span></p>
                    </div>
                    <img class="greeting-banner-img1" src="{{ asset('assets-frontend/img/image (1).png') }}" alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid mb-5 all-block-buttons">
        <div class="row">

            <div class="col-lg-8 col-12 ps-0 ">
                <div class="section-title3 text-start ms-0" data-aos="fade-up" data-aos-duration="1200">
                    <h2>Welcome Srinath !</h2>
                </div>
                <div class="row align-items-center justify-content-center ">
                    <div class="col-lg-6 col-12 mt-4 ps-0">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-stack-overflow fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Your Order <span class="common-pills2">Coming Soon</span></h3>
                                <p class="fs-12 tet-muted">Track your orders, review purchases.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 pe-0 cursor-pointer"
                        onclick="redirectToPage('{{ route('user_dashboard') }}')">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-clock-o fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Dashboard</h3>
                                <p class="fs-12 tet-muted">View account activity and notifications.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 ps-0" onclick="redirectToPage('{{ route('user_profile') }}')">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-lock fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Account Settings</h3>
                                <p class="fs-12 tet-muted">Update personal details and preferences.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 pe-0">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-stack-overflow fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Payments <span class="common-pills2">Coming Soon</span></h3>
                                <p class="fs-12 tet-muted">Manage payment methods and transactions.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 ps-0">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-stack-overflow fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Events <span class="common-pills2">Coming Soon</span></h3>
                                <p class="fs-12 tet-muted">Stay updated on autism-related events.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 pe-0">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start ">
                            <div class="view-iconnjk "><i class="fa fa-adn fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Article</h3>
                                <p class="fs-12 tet-muted">Read expert articles and guides</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 ps-0">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-stack-overflow fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Help Center <span class="common-pills2">Coming Soon</span></h3>
                                <p class="fs-12 tet-muted">Get support and FAQs.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mt-4 pe-0">
                        <div
                            class="block-buttons comment-wrap d-flex  border-1 gap-4 align-items-center justify-content-start">
                            <div class="view-iconnjk "><i class="fa fa-stack-overflow fontSize-50"></i></div>
                            <div class="njimk-content">
                                <h3>Login & Security</h3>
                                <p class="fs-12 tet-muted">Manage password and security settings.</p>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            <div class="col-lg-4 col-12 pe-0">
                <div class="section-title3 text-start ms-0" data-aos="fade-up" data-aos-duration="1200">
                    <h2>Check Notifications</h2>
                </div>

                <div class="dashboard-card w-100" style="margin-top: 55px">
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
                                                            on <span> 21 Mar 2025 </span> 10:30 AM</a></h6><span class="message-time">Just Now</span>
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
                                                                New </span> Review for your Appointment </a></h6><span class="message-time">5 Days ago</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="table-noti-info">
                                                <div class="table-noti-icon color-red"><i class="fa fa-calendar-check-o"></i></div>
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
                                    <tr>
                                        <td>
                                            <div class="table-noti-info">
                                                <div class="table-noti-icon color-blue"><i class="fa fa-star"></i>
                                                </div>
                                                <div class="table-noti-message">
                                                    <h6><a href="/react/template/patient/dashboard">You have a <span>
                                                                New </span> Review for your Appointment </a></h6><span class="message-time">5 Days ago</span>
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

    </div>
    <div class="container-fluid mb-4">
        <div class="row align-items-start">
            <div class="col-lg-12 ps-0 mb-3">
                <div class="section-title3 text-start ms-0" data-aos="fade-up" data-aos-duration="1200">
                    <h2>FAQ</h2>
                </div>
            </div>
            <div class="full-col col-xl-6 col-lg-12">
                <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                    <ul class="accordion">
                        <li class="accordion-item">
                            <a class="accordion-title active" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                01. How does being here support my special need journey?
                            </a>

                            <div class="accordion-content show">
                                <p>GodsOwnChild provides a supportive ecosystem where you can connect with professionals,
                                    join communities, access informative articles, find specialized products, and
                                    participate in discussions. Whether you are seeking guidance, resources, or emotional
                                    support, this platform empowers you with knowledge, services, and a like-minded
                                    community to navigate your journey effectively.</p>
                            </div>
                        </li>

                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                02. I am an autism professional. Why should I join this platform?
                            </a>

                            <div class="accordion-content">
                                <p> You can reach more families, build your reputation, offer your services, share your
                                    expertise, and grow your professional network within the autism community. This is just
                                    the beginning – we partner you for a greater societal impact.

                                </p>
                            </div>
                        </li>

                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                03. How can I upload my personal story?
                            </a>

                            <div class="accordion-content">
                                <p>You can upload your personal story from your profile section. You are allowed to submit
                                    one story, which you can edit anytime.</p>
                            </div>
                        </li>


                    </ul>
                </div>
            </div>

            <div class="full-col col-xl-6 col-lg-12">
                <div class="faq-accordion" data-aos="fade-up" data-aos-duration="2000">
                    <ul class="accordion">
                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                05. Where can I find and connect with professionals?
                            </a>

                            <div class="accordion-content">
                                <p>Use the "Search for Professionals" feature to find experts based on specialization,
                                    location, or services offered. (upcoming) .</p>
                            </div>
                        </li>

                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                06. How do I participate in forums and discussions?
                            </a>

                            <div class="accordion-content">
                                <p>Go to the Forums section, browse ongoing discussions, and contribute by posting or
                                    replying to topics.</p>
                            </div>
                        </li>

                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                07. What products are available in the store, and how do I purchase them?
                            </a>

                            <div class="accordion-content">
                                <p>Our marketplace offers specialized autism-related products. Visit the Shop section, add
                                    items to your cart, and proceed to checkout. (upcoming) .</p>
                            </div>
                        </li>

                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class='bx bx-plus'></i>
                                08. Can I sell my services as a professional on this platform?
                            </a>

                            <div class="accordion-content">
                                <p>Yes, professionals can create a profile, configure their services, and even set up a
                                    business page to offer their expertise. (Upcoming) .</p>
                            </div>
                        </li>



                    </ul>
                </div>
            </div>

        </div>
    </div>
    <div class="container-fluid">
        <div class="comment-wrap py-2 px-0 bg-light-blue mb-4">
            <p class="text-center fs-4 bottom-text-dashboard w-600 text-white">Still have Questions ?
                <a class="dashboard-contact-us" href="{{ route('homepage_contact') }}">Contact us</a>
            </p>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function redirectToPage(url) {
            window.location.href = url;
        }
    </script>
@endsection
