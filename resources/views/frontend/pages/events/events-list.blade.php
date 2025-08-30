@extends('frontend.layout.master_layout_user')

@section('main-content')
    @php
        // dd($goc);
    @endphp
    <div class="d-flex align-items-center justify-content-between  mb-3">
        <h1 class="mb-0">Hosting
        </h1>
        <div class=" ps-0">
            <div class="page-info-rank  ">
                <a href="{{ route('Index') }}" class=" text-decoration-none">dashboard</a>
                <a class=" text-decoration-none" href="#">Hosting
                </a>

            </div>
        </div>
    </div>
    {{-- <div class=" mb-3 all-event-cards responsive-all-event-cards">
        <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0" id="eventsTab" role="tablist">
            <li class="nav-item " role="presentation">
                <button class="nav-link active " id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#dashboard"
                    type="button" role="tab" aria-controls="upcoming" aria-selected="true">dashboard</button>
            </li>
            <li class="nav-item " role="presentation">
                <button class="nav-link  " id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button"
                    role="tab" aria-controls="upcoming" aria-selected="false">Upcoming Events (1)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link " id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button"
                    role="tab" aria-controls="past" aria-selected="false" tabindex="-1">Past
                    Events (1)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link " id="setting" data-bs-toggle="tab" data-bs-target="#settings" type="button"
                    role="tab" aria-controls="settings" aria-selected="false" tabindex="-1">Settings</button>
            </li>
        </ul>
    </div> --}}
    <div class="tab-content" id="eventsTabContent">
        <!-- Upcoming Events Tab -->
        <div class="row ">
            <div class="col-12 p-0 d-flex justify-content-between align-items-center">
                <div class=" mb-1 all-event-cards lg-all-event-cards">
                    <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                        id="eventsTab" role="tablist">
                        <li class="nav-item " role="presentation">
                            <button class="nav-link active " id="dashboard-tab" data-bs-toggle="tab"
                                data-bs-target="#dashboard" type="button" role="tab" aria-controls="dashboard"
                                aria-selected="true">Dashboard</button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link  " id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming"
                                type="button" role="tab" aria-controls="upcoming" aria-selected="false">Upcoming
                                Events <span>({{ $upcomingEventsCount }})</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link " id="past-tab" data-bs-toggle="tab" data-bs-target="#past"
                                type="button" role="tab" aria-controls="past" aria-selected="false" tabindex="-1">Past
                                Events <span>({{ $pastEventsCount }})</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link " id="past-tab" data-bs-toggle="tab"
                                data-bs-target="#all-registrations" type="button" role="tab"
                                aria-controls="all-registrations" aria-selected="false" tabindex="-1">All
                                Registrations</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link " id="past-tab" data-bs-toggle="tab" data-bs-target="#analytics"
                                type="button" role="tab" aria-controls="analytics" aria-selected="false"
                                tabindex="-1">Analytics</button>
                        </li>
                    </ul>
                </div>

            </div>
        </div>


        <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">

            <div class="my-dashboard-content row">
                <div class="col-xl-9 d-flex ps-0">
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
                                            <div class="health-records icon-amber"><span><i
                                                        class="fa fa-thermometer-4"></i>Body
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
                                            <div class="health-records icon-blue"><span><i
                                                        class="fa fa-pencil"></i>SPo2</span>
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
                                        <div class="chart-inner"><iframe class="chartjs-hidden-iframe"
                                                style="width: 100%; display: block; border: 0px; height: 0px; margin: 0px; position: absolute; inset: 0px;"></iframe>
                                            <canvas id="BA-chart-job-error" width="305" height="236"
                                                style="width: 305px; height: 236px;"></canvas>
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
                <div class="col-xl-3 d-flex pe-0">
                    <div class="favourites-dashboard w-100">
                        @if (Auth::User())
                            <a href="{{ route('create_event') }}"
                                class="shop-btn mb-1 text-center d-block w-100 m-0 mb-3">Create
                                Event</a>
                        @endif
                        <div class="dashboard-card w-100">
                            <div class="dashboard-card-head">
                                <div class="header-title">
                                    <h5>Favourites</h5>
                                </div>
                                <div class="card-view-link"><a href="/react/template/patient/favourites">View All</a>
                                </div>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="doctor-fav-list">
                                    <div class="doctor-info-profile"><a class="table-avatar"
                                            href="/react/template/patient/dashboard"><img alt="Img"
                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"></a>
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
                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"></a>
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
                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"></a>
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
                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"></a>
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
                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"></a>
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
                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"></a>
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
            </div>

        </div>

        <div class="tab-pane fade " id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
            <div class="event-filter d-flex mb-4 py-1  justify-content-between align-items-center border-1">
                <div class="event-list-filter d-flex justify-content-start align-items-center gap-3">
                    {{-- <p class="event-list-filter-item active mb-0 cursor-pointer" onclick="filterUpcomingEvents('')">All</p>
                    <p class="event-list-filter-item mb-0 cursor-pointer" onclick="filterUpcomingEvents('week')">This Week</p>
                    <p class="event-list-filter-item mb-0 cursor-pointer" onclick="filterUpcomingEvents('month')">This Month</p> --}}
                    <a href="{{ route('event_listing', ['filter' => 'all', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'upcomingPage' => 1]) }}"
                        class="event-list-filter-item mb-0 cursor-pointer {{ request('filter', 'all') == 'all' ? 'active' : '' }}">All</a>

                    <a href="{{ route('event_listing', ['filter' => 'week', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'upcomingPage' => 1]) }}"
                        class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'week' ? 'active' : '' }}">This
                        Week</a>

                    <a href="{{ route('event_listing', ['filter' => 'month', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'upcomingPage' => 1]) }}"
                        class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'month' ? 'active' : '' }}">This
                        Month</a>


                    <span class="font-14   d-block">Showing
                        {{ $upcomingEvents->firstItem() }}–{{ $upcomingEvents->lastItem() }} of {{ $upcomingEventsCount }}
                        results</span>
                    <!-- Search for Upcoming Events Tab -->
                    <div class="search-container" id="upcomingSearch">
                        <input type="text" class="form-control height-30 border-1p" name="search"
                            value="{{ request('search') }}" placeholder="Event Title/Description"
                            aria-describedby="text" style="font-size: 13px;" id="upcomingSearchInput">
                        <button type="button" class="default-btn" id="upcomingSearchButton">
                            <i class="bx bx-search"></i>
                        </button>
                    </div>



                </div>
                <div class="rp d-flex justify-content-end align-items-center gap-3">

                    <div class="right-heading d-flex align-items-center">
                        <div class="event-type-filter d-flex justify-content-start align-items-center gap-3 me-3">
                            <a href="{{ route('event_listing', array_merge(request()->query(), ['ticket_type' => 'all', 'upcomingPage' => 1])) }}"
                                class="event-list-filter-item mb-0 {{ request('ticket_type', 'all') == 'all' ? 'active' : '' }}">
                                All
                            </a>
                            <a href="{{ route('event_listing', array_merge(request()->query(), ['ticket_type' => 'Free', 'upcomingPage' => 1])) }}"
                                class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Free' ? 'active' : '' }}">
                                Free
                            </a>

                            <a href="{{ route('event_listing', array_merge(request()->query(), ['ticket_type' => 'Paid', 'upcomingPage' => 1])) }}"
                                class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Paid' ? 'active' : '' }}">
                                Paid
                            </a>
                        </div>
                        <div class="form-group d-flex justify-content-start align-items-center gap-2">
                            <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                                <option
                                    value="{{ route('event_listing', array_merge(request()->query(), ['event_location_type' => '', 'ticket_type' => request('ticket_type', ''), 'upcomingPage' => 1])) }}"
                                    {{ empty(request('event_location_type')) ? 'selected' : '' }}>
                                    Filter
                                </option>
                                <option
                                    value="{{ route('event_listing', array_merge(request()->query(), ['event_location_type' => 'virtual', 'ticket_type' => request('ticket_type', ''), 'upcomingPage' => 1])) }}"
                                    {{ request('event_location_type') == 'virtual' ? 'selected' : '' }}>
                                    Virtual
                                </option>
                                <option
                                    value="{{ route('event_listing', array_merge(request()->query(), ['event_location_type' => 'physical', 'ticket_type' => request('ticket_type', ''), 'upcomingPage' => 1])) }}"
                                    {{ request('event_location_type') == 'physical' ? 'selected' : '' }}>
                                    In Person
                                </option>
                            </select>

                        </div>
                    </div>
                    <div class="list-grid-div">
                        <span class="list-grid-icon active me-2" onclick="gocList()" id="gocList"><i
                                class="fa  fa-list mt-1 fs-31"></i></span>
                        <span class=" list-grid-icon " onclick="gocCard()" id="gocGrid"><i
                                class="fa  fa-th-large mt-1 fs-31"></i></span>
                    </div>
                </div>
            </div>
            <div class="container-fluid p-0">
                <div class="serach-result-product list-layout" id="searchResultProduct">
                    <div class="row ">
                        @php
                            $previousDate = null; // To keep track of the last date displayed
                            $today = \Carbon\Carbon::today();
                            $tomorrow = \Carbon\Carbon::tomorrow();
                            $yesterday = \Carbon\Carbon::yesterday();
                        @endphp
                        @isset($upcomingEvents)
                            @forelse ($upcomingEvents as $item)
                                @php
                                    // dd($item);
                                    // Get the current time
                                    $currentTime = \Carbon\Carbon::now();
                                    // Parse the event start time
                                    $eventStartTime = \Carbon\Carbon::parse($item->event_start_timing);
                                    $eventEndTime = \Carbon\Carbon::parse($item->event_end_timing);
                                    // Get the date part of the event start time (YYYY-MM-DD)
                                    $eventDate = $eventStartTime->toDateString();
                                    // Determine if the date is today, tomorrow, or a future date
                                    $formattedDate =
                                        $eventDate === $today->toDateString()
                                            ? 'Today'
                                            : ($eventDate === $tomorrow->toDateString()
                                                ? 'Tomorrow'
                                                : $eventStartTime->format('F j, Y (l)'));
                                @endphp
                                <div class="col-xl-12  ps-0  gList">
                                    <div class="sensory-product-card-container event-card">
                                        <div
                                            class="sen-product-img-container position-relative d-flex align-items-center justify-content-center">
                                            <a href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}">
                                                @if ($item->is_default_banner)
                                                    <img src="{{ asset('assets/event_images') }}/{{ $item->event_banner_folder }}/{{ $item->event_banner }}"
                                                        alt="..." class="sensory-product-img">
                                                @else
                                                    <img src="{{ asset('assets/event_images/event_custom_banners') }}/{{ $item->event_banner }}"
                                                        alt="..." class="sensory-product-img">
                                                @endif
                                            </a>
                                            <div class="product-wish">
                                                <a href="#" class="text-decoration-none"><i
                                                        class="fa fa-heart wish-icon"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-data d-flex justify-content-between  pb-2 w-100">
                                            <div
                                                class="sen-product-text-container d-flex flex-column justify-content-between align-items-start w-100 mt-0">
                                                <a href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"
                                                    class="sen-product-name text-decoration-none">
                                                    {{ $item->event_title }}
                                                    {{-- Lorem ipsum, dolor sit amet consectetur adipisicing elit. Mollitia, omnis. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quibusdam, repellendus? --}}
                                                    @if ($item->event_location_type == 'virtual')
                                                        <span class="common-pills bg-blue mb-0">Virtual</span>
                                                    @else
                                                        <span class="common-pills mb-0">In person</span>
                                                    @endif
                                                    <span class="common-pills mb-0">Registration open</span>

                                                </a>
                                                {{-- <p class="db-event-sub text-muted">{{ $item->event_description }}</p> --}}
                                                <p class="db-event-sub text-muted">{{ $item->event_description }} <span
                                                        class="text-btn fs-13 cursor-pointer">See
                                                        More</span></p>
                                                <div
                                                    class="event-card-footer-c d-flex  align-items-end justify-content-between gap-3 w-100">
                                                    <div class="">
                                                        <div class="mb-1">
                                                            <div class="d-flex align-items-center">
                                                                @if ($item->event_location_type == 'virtual')
                                                                    <div class=" me-2">
                                                                        <i class="bx bxs-location-plus"></i>
                                                                    </div>
                                                                    <p class="fs-6"><a
                                                                            href="{{ $item->virtual_event_link }}">{{ $item->virtual_event_link }}</a>
                                                                    </p>
                                                                @else
                                                                    <div class=" me-2">
                                                                        <i class="bx bxs-location-plus"></i>
                                                                    </div>
                                                                    <p class="fs-6">{{ $item->event_address }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="mb-1 ms-1">
                                                            <div class="d-flex align-items-center">
                                                                <div class="text-success me-2">
                                                                    <span class="dot"
                                                                        style="background-color:  rgb(3, 36, 146) ;"></span>
                                                                </div>
                                                                <p class="w-500 fs-6">
                                                                    {{ $item->event_payment != 'Free' ? '₹' : null }}{{ $item->event_payment }}{{ $item->event_payment != 'Free' ? ' /-' : null }}
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <div class="mb-1 ms-1">
                                                            <div class="d-flex align-items-center">
                                                                <div class="text-success me-2">
                                                                    <span class="dot"
                                                                        style="background-color: {{ $currentTime > $eventStartTime && $currentTime < $eventEndTime ? 'green' : 'orange' }};"></span>
                                                                </div>
                                                                <p class="fs-12">{{ $eventStartTime->format('h:i A') }}
                                                                    UST <span
                                                                        class="w-600">{{ $currentTime > $eventStartTime && $currentTime < $eventEndTime ? '- Live' : null }}</span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-1 ms-1">
                                                            <div class="user-guest-pills d-flex align-items-center">
                                                                <div class="user-guest">
                                                                    <img class="guest-profile" id="guest1"
                                                                        src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="user-guest">
                                                                    <img class="guest-profile" id="guest2"
                                                                        src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="user-guest">
                                                                    <img class="guest-profile" id="guest3"
                                                                        src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                                    <span>+99</span> Registration
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="list-view-buttons   align-items-baseline gap-2 float-right ">
                                                        <a href="{{ route('manage_event', ['eventId' => Crypt::encryptString($item->event_id)]) }}"
                                                            class="answer-modal-inner-forum  w-147 text-center d-block  ps-2 pe-2 pt-1 pb-1"><i
                                                                class="fa fa-cogs fs-16 pe-2 "></i>Manage event</a>

                                                        <a href="dashboard-manage-event.php"
                                                            class="answer-modal-inner-forum w-147 text-center d-block  ps-2 pe-2 pt-1 pb-1"><i
                                                                class="fa fa-share fs-16 pe-2 "></i>Share
                                                            event</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column align-items-end justify-content-end">



                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        @endisset
                        <div class="col-xl-12  ps-0  ">
                            <div class="sensory-product-card-container event-card d-flex justify-content-center align-items-center">
                                <div class="text-center mb-5" id="no-address">
                                    <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                                        colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                                    </img>
                                    <h5 class="mt-2">No Events</h5>
                                    <p class="text-muted mb-0">We couldn't find any event at the moment.
                                        Stay
                                        tuned!</p>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                {{-- <a href="#" class="next page-numbers">
                    <i class="bx bx-left-arrow-alt"></i>
                </a>

                <span class="page-numbers current" aria-current="page">1</span>
                <a href="#" class="page-numbers">2</a>
                <a href="#" class="page-numbers">3</a>
                <a href="#" class="next page-numbers">
                    <i class="bx bx-right-arrow-alt"></i>
                </a> --}}
                {{-- {{ $upcomingEvents->links() }} --}}
                @if ($upcomingEvents->hasPages())
                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">

                            {{-- Previous Page Link --}}
                            @if ($upcomingEvents->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $upcomingEvents->previousPageUrl() . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            {{-- Pagination Links --}}
                            <?php
                            $start = max(1, $upcomingEvents->currentPage() - 2);
                            $end = min($upcomingEvents->lastPage(), $upcomingEvents->currentPage() + 2);
                            ?>

                            {{-- First Page Link with Dots --}}
                            @if ($start > 1)
                                <a href="{{ $upcomingEvents->url(1) . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="page-numbers">1</a>
                                @if ($start > 2)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            {{-- Dynamic Page Links --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $upcomingEvents->url($i) . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="page-numbers {{ $upcomingEvents->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            {{-- Last Page Link with Dots --}}
                            @if ($end < $upcomingEvents->lastPage())
                                @if ($end + 1 < $upcomingEvents->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $upcomingEvents->url($upcomingEvents->lastPage()) . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="page-numbers">
                                    {{ $upcomingEvents->lastPage() }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($upcomingEvents->hasMorePages())
                                <a href="{{ $upcomingEvents->nextPageUrl() . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @else
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>


        <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
            <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                <div class="event-list-filter2 d-flex justify-content-start align-items-center gap-3">
                    <a href="{{ route('event_listing', ['filter' => 'all', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'pastPage' => 1]) }}"
                        class="event-list-filter-item mb-0 cursor-pointer {{ request('filter', 'all') == 'all' ? 'active' : '' }}">All</a>

                    <a href="{{ route('event_listing', ['filter' => 'week', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'pastPage' => 1]) }}"
                        class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'week' ? 'active' : '' }}">This
                        Week</a>

                    <a href="{{ route('event_listing', ['filter' => 'month', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'pastPage' => 1]) }}"
                        class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'month' ? 'active' : '' }}">This
                        Month</a>

                    <span class="font-14   d-block">Showing {{ $pastEvents->firstItem() }}–{{ $pastEvents->lastItem() }}
                        of {{ $pastEventsCount }} results</span>
                    <!-- Search for Past Events Tab -->
                    <div class="search-container" id="pastSearch">
                        <input type="text" class="form-control height-30 border-1p" name="search"
                            value="{{ request('search') }}" placeholder="Event Title/Description"
                            aria-describedby="text" style="font-size: 13px;" id="pastSearchInput">
                        <button type="button" class="default-btn" id="pastSearchButton">
                            <i class="bx bx-search"></i>
                        </button>
                    </div>
                </div>
                <div class="rp d-flex justify-content-end align-items-center gap-3">

                    <div class="right-heading d-flex align-items-center">
                        <div class="event-type-filter d-flex justify-content-start align-items-center gap-3 me-3">
                            <a href="{{ route('event_listing', array_merge(request()->query(), ['ticket_type' => 'all', 'pastPage' => 1])) }}"
                                class="event-list-filter-item mb-0 {{ request('ticket_type', 'all') == 'all' ? 'active' : '' }}">
                                All
                            </a>
                            <a href="{{ route('event_listing', array_merge(request()->query(), ['ticket_type' => 'Free', 'pastPage' => 1])) }}"
                                class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Free' ? 'active' : '' }}">
                                Free
                            </a>

                            <a href="{{ route('event_listing', array_merge(request()->query(), ['ticket_type' => 'Paid', 'pastPage' => 1])) }}"
                                class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Paid' ? 'active' : '' }}">
                                Paid
                            </a>
                        </div>
                        {{-- <input type="date" class="form-control height-30 border-1p me-3" id="pure-date"
                            aria-describedby="date-design-prepend"> --}}
                        <div class="form-group d-flex justify-content-start align-items-center gap-2">

                            <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                                <option
                                    value="{{ route('event_listing', array_merge(request()->query(), ['event_location_type' => '', 'ticket_type' => request('ticket_type', ''), 'pastPage' => 1])) }}"
                                    {{ empty(request('event_location_type')) ? 'selected' : '' }}>
                                    Filter
                                </option>
                                <option
                                    value="{{ route('event_listing', array_merge(request()->query(), ['event_location_type' => 'virtual', 'ticket_type' => request('ticket_type', ''), 'pastPage' => 1])) }}"
                                    {{ request('event_location_type') == 'virtual' ? 'selected' : '' }}>
                                    Virtual
                                </option>
                                <option
                                    value="{{ route('event_listing', array_merge(request()->query(), ['event_location_type' => 'physical', 'ticket_type' => request('ticket_type', ''), 'pastPage' => 1])) }}"
                                    {{ request('event_location_type') == 'physical' ? 'selected' : '' }}>
                                    In Person
                                </option>
                            </select>
                        </div>
                    </div>


                    <div class="list-grid-div">
                        <span class="list-grid-icon active me-2" onclick="gocList()" id="gocList"><i
                                class="fa  fa-list mt-1 fs-31"></i></span>
                        <span class=" list-grid-icon " onclick="gocCard()" id="gocGrid"><i
                                class="fa  fa-th-large mt-1 fs-31"></i></span>
                    </div>
                </div>
            </div>
            <div class="container-fluid ps-0 pe-0">
                <div class="serach-result-product list-layout" id="searchResultProduct">
                    <div class="row">
                        @isset($pastEvents)
                            @forelse ($pastEvents as $item)
                                @php
                                    // dd($item);
                                    // Get the current time
                                    $currentTime = \Carbon\Carbon::now();
                                    // Parse the event start time
                                    $eventStartTime = \Carbon\Carbon::parse($item->event_start_timing);
                                    $eventEndTime = \Carbon\Carbon::parse($item->event_end_timing);
                                    // Get the date part of the event start time (YYYY-MM-DD)
                                    $eventDate = $eventStartTime->toDateString();
                                    // Determine if the date is today, tomorrow, or a future date
                                    $formattedDate =
                                        $eventDate === $today->toDateString()
                                            ? 'Today'
                                            : ($eventDate === $tomorrow->toDateString()
                                                ? 'Tomorrow'
                                                : $eventStartTime->format('F j, Y (l)'));
                                @endphp
                                {{-- @if ($eventEndTime->lessThanOrEqualTo($currentTime)) --}}
                                <div class="col-xl-12 ps-0  gList">
                                    <div class="sensory-product-card-container event-card ">
                                        <div
                                            class="sen-product-img-container position-relative d-flex align-items-center justify-content-center">
                                            <a href="#">
                                                @if ($item->is_default_banner)
                                                    <img src="{{ asset('assets/event_images') }}/{{ $item->event_banner_folder }}/{{ $item->event_banner }}"
                                                        alt="..." class="sensory-product-img">
                                                @else
                                                    <img src="{{ asset('assets/event_images/event_custom_banners') }}/{{ $item->event_banner }}"
                                                        alt="..." class="sensory-product-img">
                                                @endif
                                            </a>
                                            <div class="product-wish">
                                                <a href="#" class="text-decoration-none"><i
                                                        class="fa fa-heart wish-icon"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-data d-flex justify-content-between  pb-2 w-100">
                                            <div
                                                class="sen-product-text-container d-flex flex-column justify-content-between align-items-start w-100 mt-0">
                                                <a href="#"
                                                    class="sen-product-name text-decoration-none text-truncate">{{ $item->event_title }}
                                                    @if ($item->event_location_type == 'virtual')
                                                        <span class="common-pills bg-blue mb-0">Virtual</span>
                                                    @else
                                                        <span class="common-pills mb-0">In person</span>
                                                    @endif
                                                </a>
                                                <p class="db-event-sub text-muted">{{ $item->event_description }}</p>
                                                <div
                                                    class="event-card-footer-c d-flex  align-items-end justify-content-between gap-3 w-100">
                                                    <div class="">
                                                        <div class="mb-1">
                                                            <div class="d-flex align-items-center">
                                                                @if ($item->event_location_type == 'virtual')
                                                                    <div class=" me-2">
                                                                        <i class="bx bxs-location-plus"></i>
                                                                    </div>
                                                                    <p class="fs-6"><a
                                                                            href="{{ $item->virtual_event_link }}">{{ $item->virtual_event_link }}</a>
                                                                    </p>
                                                                @else
                                                                    <div class=" me-2">
                                                                        <i class="bx bxs-location-plus"></i>
                                                                    </div>
                                                                    <p class="fs-6">{{ $item->event_address }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="mb-1 ms-1">
                                                            <div class="d-flex align-items-center">
                                                                <div class="text-success me-2">
                                                                    <span class="dot"
                                                                        style="background-color:  rgb(3, 36, 146) ;"></span>
                                                                </div>
                                                                <p class="w-500 fs-6">
                                                                    {{ $item->event_payment != 'Free' ? '₹' : null }}{{ $item->event_payment }}{{ $item->event_payment != 'Free' ? ' /-' : null }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-1 ms-1">
                                                            <div class="d-flex align-items-center">
                                                                <div class="text-success me-2">
                                                                    <span class="dot"
                                                                        style="background-color:  red ;"></span>
                                                                </div>
                                                                <p class="fs-12">{{ $eventEndTime->format('h:i A') }} UST
                                                                    - <span class="w-600">End </span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-1 ms-1">
                                                            <div class="user-guest-pills d-flex align-items-center">
                                                                <div class="user-guest">
                                                                    <img class="guest-profile" id="guest1"
                                                                        src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="user-guest">
                                                                    <img class="guest-profile" id="guest2"
                                                                        src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="user-guest">
                                                                    <img class="guest-profile" id="guest3"
                                                                        src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                                    <span>+99</span> Registration
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="list-view-buttons   align-items-baseline gap-2 float-right ">
                                                        <a href="{{ route('manage_event', ['eventId' => Crypt::encryptString($item->event_id)]) }}"
                                                            class="answer-modal-inner-forum w-147 text-center d-block ps-2 pe-2 pt-1 pb-1"><i
                                                                class="fa fa-cogs fs-16 pe-2 "></i>Manage event</a>


                                                    </div>
                                                    {{-- <div
                                                            class="card-view-buttons   align-items-baseline gap-2 float-right ">
                                                            <a href="{{ route('manage_event', ['eventId' => Crypt::encryptString($item->event_id)]) }}"
                                                                class="answer-modal-inner-forum manage-eb text-center d-block w-150 ps-2 pe-2  pb-1"><i
                                                                    class="fa fa-cogs fs-16 pe-2 "></i>Manage </a>
                                                            <a href="{{ route('guests_list', ['eventId' => Crypt::encryptString($item->event_id)]) }}"
                                                                class="answer-modal-inner-forum text-center d-block w-150 ps-2 pe-2 pt-1 pb-1"><i
                                                                    class="ri-eye-fill fs-16 pe-2 "></i>CheckIn </a>
                                                            <a href="{{ $item->is_cancelled ? '#' : route('event_edit', Crypt::encryptString($item->event_id)) }}"
                                                                class="answer-modal-inner-forum text-center d-block w-150 ps-1 pe-4 pt-1 pb-1"><i
                                                                    class="ri-pencil-fill fs-16 pe-2 "></i>Edit </a>
                                                            <a href="dashboard-manage-event.php"
                                                                class="answer-modal-inner-forum text-center d-block w-150 ps-2 pe-2 pt-1 pb-1"><i
                                                                    class="ri-delete-bin-5-fill fs-16 pe-2 "></i>Delete </a>
                                                        </div> --}}
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column align-items-end justify-content-end">



                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- @endif --}}
                            @empty
                            @endforelse
                        @endisset
                    </div>
                </div>
            </div>
            <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                @if ($pastEvents->hasPages())
                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">

                            {{-- Previous Page Link --}}
                            @if ($pastEvents->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $pastEvents->previousPageUrl() . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            {{-- Pagination Links --}}
                            <?php
                            $start = max(1, $pastEvents->currentPage() - 2);
                            $end = min($pastEvents->lastPage(), $pastEvents->currentPage() + 2);
                            ?>

                            {{-- First Page Link with Dots --}}
                            @if ($start > 1)
                                <a href="{{ $pastEvents->url(1) . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="page-numbers">1</a>
                                @if ($start > 2)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            {{-- Dynamic Page Links --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $pastEvents->url($i) . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="page-numbers {{ $pastEvents->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            {{-- Last Page Link with Dots --}}
                            @if ($end < $pastEvents->lastPage())
                                @if ($end + 1 < $pastEvents->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $pastEvents->url($pastEvents->lastPage()) . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="page-numbers">
                                    {{ $pastEvents->lastPage() }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($pastEvents->hasMorePages())
                                <a href="{{ $pastEvents->nextPageUrl() . '&search=' . request('search') . '&filter=' . request('filter') . '&event_location_type=' . request('event_location_type') . '&ticket_type=' . request('ticket_type') }}"
                                    class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @else
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="tab-pane fade" id="all-registrations" role="tabpanel" aria-labelledby="all-registrations">
            @include('frontend.Partials.event_partials.all_event_registrations', [
                'allEventsRegistrations' => $allEventsRegistrations,
            ])
            <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                @if ($allEventsRegistrations->hasPages())
                    @php
                        // Exclude pagination parameter and unwanted params
                        $queryParams = request()->except(['allRegistrationPage', 'pastPage', 'upcomingPage']);
                    @endphp

                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">

                            {{-- Previous Page Link --}}
                            @if ($allEventsRegistrations->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $allEventsRegistrations->previousPageUrl() . '&' . http_build_query($queryParams) }}"
                                    class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            {{-- Pagination Numbers --}}
                            @php
                                $start = max(1, $allEventsRegistrations->currentPage() - 2);
                                $end = min(
                                    $allEventsRegistrations->lastPage(),
                                    $allEventsRegistrations->currentPage() + 2,
                                );
                            @endphp

                            {{-- First Page Link --}}
                            @if ($start > 1)
                                <a href="{{ $allEventsRegistrations->url(1) . '&' . http_build_query($queryParams) }}"
                                    class="page-numbers">1</a>
                                @if ($start > 2)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            {{-- Dynamic Page Links --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $allEventsRegistrations->url($i) . '&' . http_build_query($queryParams) }}"
                                    class="page-numbers {{ $allEventsRegistrations->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            {{-- Last Page Link --}}
                            @if ($end < $allEventsRegistrations->lastPage())
                                @if ($end + 1 < $allEventsRegistrations->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $allEventsRegistrations->url($allEventsRegistrations->lastPage()) . '&' . http_build_query($queryParams) }}"
                                    class="page-numbers">
                                    {{ $allEventsRegistrations->lastPage() }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($allEventsRegistrations->hasMorePages())
                                <a href="{{ $allEventsRegistrations->nextPageUrl() . '&' . http_build_query($queryParams) }}"
                                    class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @else
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @endif

                        </div>
                    </div>
                @endif
            </div>



        </div>
        <div class="tab-pane fade" id="analytics" role="tabpanel" aria-labelledby="past-tab">
            <div class="w-100">
                <div class="card">
                    <div class="card-body">


                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/coming-soon.webp') }}"
                                trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                            </img>
                            <h2 class="mt-2">Feature Launching Soon ...</h2>
                            <p class="text-muted mb-0">We are building this for you. Stay tuned.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="confirmCheckinModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Check In</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Action certifies that this person has attended the event. This action is
                            irreversible. The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmCheckInGuest" class="default-btn fs-6 rounded px-4 py-2 he-50"
                        data-bs-dismiss="modal">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script>
        $(window).on('load', function() {
            // Wait for loader to disappear (adjust selector if needed)
            const loaderCheck = setInterval(() => {
                if (!$('#loader').is(':visible')) {
                    clearInterval(loaderCheck); // Stop checking

                    const url = new URL(window.location.href);
                    const params = new URLSearchParams(url.search);

                    if (params.has('successfullyCreated')) {
                        new Notify({
                            status: 'success',
                            title: 'Event Status',
                            text: 'Event Created Successfully',
                            effect: 'fade',
                            speed: 500,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                        params.delete('successfullyCreated');
                    } else if (params.has('successfullyUpdated')) {
                        new Notify({
                            status: 'success',
                            title: 'Event Status',
                            text: 'Event Updated Successfully',
                            effect: 'fade',
                            speed: 500,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                        params.delete('successfullyUpdated');
                    }

                    // Remove the param from URL
                    const newUrl = url.origin + url.pathname + (params.toString() ? '?' + params
                        .toString() : '');
                    window.history.replaceState({}, document.title, newUrl);
                }
            }, 100); // Check every 100ms
        });
    </script>

    <script>
        function gocList(e) {

            $('.gList').addClass('col-xl-12');
            $('.gList').removeClass('col-xl-4');
            $('.sensory-product-card-container').removeClass('h-517');
            $('.event-card').css('flex-direction', 'row');
            // $('.sensory-product-card-container').css('width' , '285px');
            $('#gocList').addClass('active');
            $('#gocGrid').removeClass('active');

        }

        function gocCard(e) {
            $('.gList').addClass('col-xl-4');
            $('.sensory-product-card-container').addClass('h-517');
            $('.gList').removeClass('col-xl-12');
            $('.event-card').css('flex-direction', 'column');
            $('#gocGrid').addClass('active');
            $('#gocList').removeClass('active');


        }
    </script>
    <script>
        const range = document.querySelectorAll(".range-slider span input");
        progress = document.querySelector(".range-slider .progress");
        let gap = 0;
        const inputValue = document.querySelectorAll(".numberVal input");

        range.forEach((input) => {
            input.addEventListener("input", (e) => {
                let minRange = parseInt(range[0].value);
                let maxRange = parseInt(range[1].value);

                if (maxRange - minRange < gap) {
                    if (e.target.className === "range-min") {
                        range[0].value = maxRange - gap;
                    } else {
                        range[1].value = minRange + gap;
                    }
                } else {
                    progress.style.left = (minRange / range[0].max) * 100 + "%";
                    progress.style.right = 100 - (maxRange / range[1].max) * 100 + "%";
                    inputValue[0].value = minRange;
                    inputValue[1].value = maxRange;
                }
            });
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
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".event-list-filter");

            if (filterContainer) {
                filterContainer.addEventListener("click", function(event) {
                    const clickedItem = event.target;

                    // Check if the clicked element is an event-list-filter-item
                    if (clickedItem.classList.contains("event-list-filter-item")) {
                        // Remove 'active' class from all items inside the parent
                        filterContainer.querySelectorAll(".event-list-filter-item").forEach(item => item
                            .classList.remove("active"));

                        // Add 'active' class to the clicked item
                        clickedItem.classList.add("active");
                    }
                });
            }
        });
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".event-list-filter2");

            if (filterContainer) {
                filterContainer.addEventListener("click", function(event) {
                    const clickedItem = event.target;

                    // Check if the clicked element is an event-list-filter-item
                    if (clickedItem.classList.contains("event-list-filter-item")) {
                        // Remove 'active' class from all items inside the parent
                        filterContainer.querySelectorAll(".event-list-filter-item").forEach(item => item
                            .classList.remove("active"));

                        // Add 'active' class to the clicked item
                        clickedItem.classList.add("active");
                    }
                });
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".event-type-filter");

            if (filterContainer) {
                filterContainer.addEventListener("click", function(event) {
                    const clickedItem = event.target;

                    // Check if the clicked element is an event-list-filter-item
                    if (clickedItem.classList.contains("event-list-filter-item")) {
                        // Remove 'active' class from all items inside the parent
                        filterContainer.querySelectorAll(".event-list-filter-item").forEach(item => item
                            .classList.remove("active"));

                        // Add 'active' class to the clicked item
                        clickedItem.classList.add("active");
                    }
                });
            }
        });
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".event-type-filter2");

            if (filterContainer) {
                filterContainer.addEventListener("click", function(event) {
                    const clickedItem = event.target;

                    // Check if the clicked element is an event-list-filter-item
                    if (clickedItem.classList.contains("event-list-filter-item")) {
                        // Remove 'active' class from all items inside the parent
                        filterContainer.querySelectorAll(".event-list-filter-item").forEach(item => item
                            .classList.remove("active"));

                        // Add 'active' class to the clicked item
                        clickedItem.classList.add("active");
                    }
                });
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const limit = 218;
            document.querySelectorAll(".db-event-sub").forEach(element => {
                let text = element.textContent.trim();
                if (text.length > limit) {
                    element.textContent = text.slice(0, limit) + "...";
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            let activeTab = "dashboard"; // Default active tab

            if (urlParams.has('upcomingPage')) {
                activeTab = "upcoming";
            } else if (urlParams.has('pastPage')) {
                activeTab = "past";
            } else if (urlParams.has('allRegistrationPage')) {
                activeTab = "all-registrations";
            }

            // Activate the correct tab
            let selectedTabButton = document.querySelector(`[data-bs-target="#${activeTab}"]`);
            if (selectedTabButton) {
                new bootstrap.Tab(selectedTabButton).show();
            }
        });
    </script>
    <script>
        function filterUpcomingEvents(filter) {
            fetch(`/event_listing?filter=${filter}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('eventListContainer').innerHTML = html;
                })
                .catch(error => console.error('Error fetching events:', error));
        }
    </script>
    <script>
        // Get the search button and input field
        // Function to handle search action
        function handleSearch(searchInputId, searchButtonId, tabType) {
            const searchButton = document.getElementById(searchButtonId);
            const searchInput = document.getElementById(searchInputId);

            searchButton.addEventListener('click', function() {
                const searchValue = searchInput.value.trim();

                // Check if search value length is at least 3 characters
                if (searchValue.length >= 3) {
                    // Get the current URL without query parameters
                    var currentUrl = window.location.href.split('?')[0];

                    // Create URLSearchParams object to manage query parameters
                    var params = new URLSearchParams(window.location.search);

                    // Set the search parameter
                    params.set('search', searchValue);

                    // Add existing parameters (filters) for the specific tab
                    if (tabType === 'upcoming') {
                        params.set('filter', '{{ request('filter', 'all') }}');
                        params.set('event_location_type', '{{ request('event_location_type', 'all') }}');
                        params.set('ticket_type', '{{ request('ticket_type', 'all') }}');
                        params.set('upcomingPage', 1);
                    } else if (tabType === 'past') {
                        params.set('filter', '{{ request('filter', 'all') }}');
                        params.set('event_location_type', '{{ request('event_location_type', 'all') }}');
                        params.set('ticket_type', '{{ request('ticket_type', 'all') }}');
                        params.set('pastPage', 1);
                    }

                    // Combine the base URL with the updated query parameters
                    var newUrl = currentUrl + '?' + params.toString();

                    // Reload the page with the updated URL
                    window.location.href = newUrl;
                } else {
                    // Get the current URL without query parameters
                    var currentUrl = window.location.href.split('?')[0];

                    // Create URLSearchParams object from current query string
                    var params = new URLSearchParams(window.location.search);

                    // Check if "search" exists in the URL
                    if (params.has('search')) {
                        // Remove the "search" parameter
                        params.delete('search');

                        // Construct the new URL without "search" but keeping other parameters
                        var newUrl = currentUrl + (params.toString() ? '?' + params.toString() : '');

                        // Reload the page with the updated URL
                        window.location.href = newUrl;
                    }

                }
            });
        }

        // Initialize search handlers for both upcoming and past events
        handleSearch('upcomingSearchInput', 'upcomingSearchButton', 'upcoming');
        handleSearch('pastSearchInput', 'pastSearchButton', 'past');
    </script>
    <script>
        const changeApprovalStatus = (participantId, status) => {
            $('.approval-status').attr('disabled', true);
            $.ajax({
                type: "put",
                url: "{{ route('participant_approval_status') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    participantId: participantId,
                    status: status
                },
                success: function(response) {
                    if (response.status == "Approved") {
                        $(`#action${participantId}`).html(`<p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge ConfirmCheckinModal kjbobwq w-600 userForCheckin"
                                                    data-user-id="${participantId}" data-event-id="${response.eventDetails.event_id}">
                                                    Check
                                                    In</p>`)
                        new Notify({
                            status: 'success',
                            title: 'Participant Status',
                            text: 'Participant updated successfully',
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
                    } else if (response.status == "Rejected") {
                        $(`#action${participantId}`).html(``);
                        new Notify({
                            status: 'success',
                            title: 'Participant Status',
                            text: 'Participant updated successfully',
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
                    } else if (response.status == "Pending") {
                        new Notify({
                            status: 'success',
                            title: 'Participant Status',
                            text: 'Participant updated successfully',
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
                error: function(response) {
                    $('.approval-status').attr('disabled', false);
                    new Notify({
                        status: 'error',
                        title: 'Error Occured',
                        text: 'Something Went Wrong',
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
    </script>
    <script>
        var participantId = null;
        var eventId = null;
        $(document).on('click', '.userForCheckin', function() {
            const userTitle = $(this).data('user-title'); // Get the title from the data attribute
            const userRegisteredAt = $(this).data('created-at'); // Get the registration time
            $('#modalUserTitle').text(userTitle); // Set the title in the <h2> element
            $('#undoUserTitle').text(userTitle); // Set the title in the <h2> element undo modal
            $('#registeredTime').text(userRegisteredAt); // Set the registration time
            $('#undoRegisteredTime').text(userRegisteredAt); // Set the registration time
            participantId = $(this).data('user-id');
            const checkedInStatus = $(this).data('checked-in')
            eventId = $(this).data('event-id');

        });
        $('#confirmCheckInGuest').on('click', function() {
            changeCheckinStatus(eventId);
        });
        $('#undoCheckInGuest').on('click', function() {
            changeCheckinStatus();
        });

        function changeCheckinStatus(eventId) {
            // Get the event ID dynamically

            $.ajax({
                url: `{{ route('guest_checkin') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    participantId: participantId,
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $('#confirmCancellationModal').modal('hide'); // Close the modal
                    $(`#action${participantId}`).html(``)
                    new Notify({
                        status: 'success',
                        title: 'CheckIn Status',
                        text: response.message,
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 2000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                    // Reload or update event list if needed
                    // setInterval(() => {
                    //     location.reload();
                    // }, 1000);
                },
                error: function(xhr, status, error) {
                    new Notify({
                        status: 'error',
                        title: "Error",
                        text: 'An error occurred while canceling the event. Please try again.',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 4000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                    console.error('Cancel Event Error:', error);
                    // Optionally log the response for further investigation
                    console.error('Response:', xhr.responseText);
                }
            });
        }
    </script>
    <script>
        $(document).on('click', '.ConfirmCheckinModal', function() {
            $('#confirmCheckinModal').modal('show');
        });
    </script>
@endsection
{{-- @section('script')
    <script>
        function openConfirmationModal(eId) {
            var queryModal = new bootstrap.Modal(document.getElementById('confirmationModal'), {
                keyboard: false
            });
            queryModal.show();
        }

        function closeConfirmationModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('confirmationModal'), {
                keyboard: false
            });
            queryModal.hide();
        }

    </script>
@endsection --}}
