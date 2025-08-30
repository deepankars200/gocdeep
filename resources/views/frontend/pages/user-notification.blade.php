@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">My Notifications</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Notifications</a>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">

                @php
                    // dd($notf);
                @endphp
                @forelse ($notf as $data)
                    <div class="notification-card d-flex align-items-start p-3">
                        <div class="imgpart">
                            <img src="{{ asset('assets/notification_image_thumbnails') }}/{{ $data->notf_image }}"
                                alt="Notification Image" class="notification-img">
                        </div>
                        <div class="notification-text flex-grow-1">
                            <h6 class="fw-bold mb-0">{{ $data->notf_title }}</h6>
                            @php
                                $notf_desc = strip_tags($data->notf_desc);
                                $notf_desc1 = strlen($notf_desc) ? substr($notf_desc, 0, 110) . '...' : $notf_desc;
                            @endphp
                            <p class="mb-0 half-content">{{ $notf_desc1 }}</p>
                            <div class="more-details-content mt-0" style="display: none;">
                                <p class=" mb-0">{{ $notf_desc }}</p>
                            </div>
                            @php
                                $timeComponents = explode(':', $data->notf_create_time);
                                $hour = $timeComponents[0];
                                $minute = $timeComponents[1];
                                $ampm = substr($timeComponents[2], -2);
                                $dateWithoutTime = \DateTime::createFromFormat(
                                    'Y-m-d',
                                    $data->notf_create_date,
                                )->format('d M Y');
                            @endphp
                            <div class="para d-flex justify-content-between align-items-center mt-1">
                                <p class="notification-date mb-0"><i
                                        class="fa-solid fa-right-from-bracket icon me-2"></i>{{ $dateWithoutTime }}</p>
                                <a href="#" class="more-details text-primary mt-0"><i
                                        class="fa-solid fa-chevron-right fa-rotate-270" style="color: #b0bec5;"></i> More
                                    Details</a>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="notification-card d-flex align-items-center p-3" style="position: relative;">
                        <img src="{{ asset('assets/notification_image_thumbnails') }}/{{ $data->notf_image }}"
                            alt="Notification Image" class="notification-img mx-auto">
                        <div class="notification-text flex-grow-1" style="padding-left: 10px;">
                            <h6 class="fw-bold mb-0">{{ $data->notf_title }}</h6>
                            @php
                                $notf_desc = strip_tags($data->notf_desc);
                                $notf_desc = strlen($notf_desc) ? substr($notf_desc, 0, 110) . '...' : $notf_desc;
                            @endphp
                            <p class="mb-0">
                                {{ $notf_desc }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-0">
                                @php
                                    $timeComponents = explode(':', $data->notf_create_time);
                                    $hour = $timeComponents[0];
                                    $minute = $timeComponents[1];
                                    $ampm = substr($timeComponents[2], -2);
                                    $dateWithoutTime = \DateTime::createFromFormat(
                                        'Y-m-d',
                                        $data->notf_create_date,
                                    )->format('d M Y');
                                @endphp
                                <p class="notification-date mb-0"><i
                                        class="fa-solid fa-right-from-bracket icon me-2"></i>{{ $dateWithoutTime }}</p>
                                <a href="#" class="more-details text-primary mt-0">More Details</a>
                            </div>
                        </div>
                    </div> --}}
                @empty
                @endforelse
                @if (count($notf) == 0)
                    <div class="text-center mb-5" id="no-address">
                        <img class="mt-2" src="{{ asset('assets-frontend/img/coupon.png') }}" trigger="loop"
                            colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                        </img>
                        <h5 class="mt-2">No Notification Found</h5>
                        <p class="text-muted mb-0">We couldn't find any Notification at the moment.
                            Stay
                            tuned!</p>
                    </div>
                @endif
                <div class="dashboard-card w-100">

                    <div class="dashboard-card-body">
                        <div class="table-responsive">
                            <table class="table dashboard-table">
                                <tbody>
                                    <tr class="mb-2">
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
                                    <tr class="mb-2">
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
                                    <tr class="mb-2">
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
                                    <tr class="mb-2">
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
                                    <tr class="mb-2">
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
                                    <tr class="mb-2">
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
                                    <tr class="mb-2">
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
                {{-- <div class="notification-card d-flex align-items-center p-3" style="position: relative;">
                    <img src="https://cureskin.com/wp-content/uploads/2023/11/cureskin-treatment-kit-3.jpg"
                        alt="Notification Image" class="notification-img mx-auto">
                    <div class="notification-text flex-grow-1" style="padding-left: 10px;">
                        <h6 class="fw-bold mb-0">Lorem ipsum dolor sit amet.</h6>
                        <p class="mb-0">High Fashion Standards? You've met your match! Explore our collection from Ginger,
                            Bossini, Melange & more. Shop Now ..</p>
                        <div class="d-flex justify-content-between align-items-center mt-0">

                            <p class="notification-date mb-0"><i class="fa-solid fa-right-from-bracket icon me-2"></i>30
                                Jul, 2024</p>
                            <a href="#" class="more-details text-primary mt-0">More Details</a>
                        </div>
                    </div>
                </div> --}}

                {{-- <div class="notification-card d-flex align-items-start p-3">
                    <div class="imgpart">
                        <img src="https://cureskin.com/wp-content/uploads/2023/11/cureskin-treatment-kit-3.jpg" alt="Notification Image" class="notification-img">
                    </div>
                    <div class="notification-text flex-grow-1">
                        <h6 class="fw-bold mb-0">Lorem ipsum dolor sit amet.</h6>
                        <p class="mb-0">High Fashion Standards? You've met your match! Explore our collection from Ginger, Bossini, Melange & more. Shop Now ></p>
                        <!-- Dropdown content placed above the .para div -->
                        <div class="more-details-content mt-0" style="display: none;">
                            <p class=" mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Alias cupiditate aliquid fugit perspiciatis consectetur possimus inventore assumenda omnis expedita temporibus.</p>
                        </div>
                        <div class="para d-flex justify-content-between align-items-center mt-1">
                            <p class="notification-date mb-0"><i class="fa-solid fa-right-from-bracket icon me-2"></i>30 Jul, 2024</p>
                            <a href="#" class="more-details text-primary mt-0">More Details</a>
                        </div>
                    </div>
                </div> --}}


            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var cards = document.querySelectorAll('.notification-card');

            cards.forEach(function(card) {
                var moreDetailsLink = card.querySelector('.more-details');
                var moreDetailsContent = card.querySelector('.more-details-content');
                var halfDetailsContent = card.querySelector('.half-content');
                var icon = moreDetailsLink.querySelector('i');

                moreDetailsLink.addEventListener('click', function(event) {
                    event.preventDefault();
                    if (moreDetailsContent.style.display === 'none' || moreDetailsContent.style
                        .display === '') {
                        halfDetailsContent.style.display = 'none';
                        moreDetailsContent.style.display = 'block';
                        moreDetailsLink.innerHTML =
                            `<i class="fa-solid fa-chevron-right fa-rotate-90" style="color: #b0bec5;"></i>&nbsp;Less Details`;
                    } else {
                        moreDetailsContent.style.display = 'none';
                        halfDetailsContent.style.display = 'block';
                        moreDetailsLink.textContent = 'More Details';
                        moreDetailsLink.innerHTML =
                            `<i class="fa-solid fa-chevron-right fa-rotate-270" style="color: #b0bec5;"></i>&nbsp;More Details`;
                    }
                });
            });
        });
    </script>
@endsection
