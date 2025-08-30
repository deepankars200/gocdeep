@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="d-flex align-items-center justify-content-between  mb-3">
        <h1 class="mb-0">Participating
        </h1>
        <div class=" ps-0">
            <div class="page-info-rank  ">
                <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                {{-- <a href="{{ route('Index') }}" class=" text-decoration-none">Upcoming Event</a> --}}

                <a class=" text-decoration-none" href="#">Participating
                </a>

            </div>
        </div>
        @php
            // dd(Auth::User())
        @endphp
    </div>
    <div class="tab-content" id="eventsTabContent">
        <!-- Upcoming Events Tab -->
        <div class="row ">
            <div class="col-12 p-0 d-flex justify-content-between align-items-center">
                <div class=" mb-1 all-event-cards lg-all-event-cards">
                    <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                        id="eventsTab" role="tablist">
                        <li class="nav-item " role="presentation">
                            <button class="nav-link active " id="upcoming-tab" data-bs-toggle="tab"
                                data-bs-target="#dashboard" type="button" role="tab" aria-controls="upcoming"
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
                            <button class="nav-link " id="all-participations" data-bs-toggle="tab"
                                data-bs-target="#allparticipations" type="button" role="tab" aria-controls="past"
                                aria-selected="false" tabindex="-1">All Participations </button>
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
                        {{-- @if (Auth::User()) --}}
                        {{-- <a href="" class="shop-btn mb-1 text-center d-block w-100 m-0 mb-3">Create
                            Event</a> --}}
                        {{-- @endif --}}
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
            @if (count($upcomingEvents))
                <div class="event-filter d-flex mb-4 py-1  justify-content-between align-items-center border-1">
                    <div class="event-list-filter d-flex justify-content-start align-items-center gap-3">
                        {{-- <p class="event-list-filter-item active mb-0 cursor-pointer" onclick="filterUpcomingEvents('')">All</p>
                    <p class="event-list-filter-item mb-0 cursor-pointer" onclick="filterUpcomingEvents('week')">This Week</p>
                    <p class="event-list-filter-item mb-0 cursor-pointer" onclick="filterUpcomingEvents('month')">This Month</p> --}}
                        <a href="{{ route('event_participating', ['filter' => 'all', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'upcomingPage' => 1]) }}"
                            class="event-list-filter-item mb-0 cursor-pointer {{ request('filter', 'all') == 'all' ? 'active' : '' }}">All</a>

                        <a href="{{ route('event_participating', ['filter' => 'week', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'upcomingPage' => 1]) }}"
                            class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'week' ? 'active' : '' }}">This
                            Week</a>

                        <a href="{{ route('event_participating', ['filter' => 'month', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'upcomingPage' => 1]) }}"
                            class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'month' ? 'active' : '' }}">This
                            Month</a>


                        <span class="font-14   d-block">Showing
                            {{ $upcomingEvents->firstItem() }}–{{ $upcomingEvents->lastItem() }} of
                            {{ $upcomingEventsCount }}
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
                                <a href="{{ route('event_participating', array_merge(request()->query(), ['ticket_type' => 'all', 'upcomingPage' => 1])) }}"
                                    class="event-list-filter-item mb-0 {{ request('ticket_type', 'all') == 'all' ? 'active' : '' }}">
                                    All
                                </a>
                                <a href="{{ route('event_participating', array_merge(request()->query(), ['ticket_type' => 'Free', 'upcomingPage' => 1])) }}"
                                    class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Free' ? 'active' : '' }}">
                                    Free
                                </a>

                                <a href="{{ route('event_participating', array_merge(request()->query(), ['ticket_type' => 'Paid', 'upcomingPage' => 1])) }}"
                                    class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Paid' ? 'active' : '' }}">
                                    Paid
                                </a>
                            </div>
                            <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                                    <option
                                        value="{{ route('event_participating', array_merge(request()->query(), ['event_location_type' => '', 'ticket_type' => request('ticket_type', ''), 'upcomingPage' => 1])) }}"
                                        {{ empty(request('event_location_type')) ? 'selected' : '' }}>
                                        Filter
                                    </option>
                                    <option
                                        value="{{ route('event_participating', array_merge(request()->query(), ['event_location_type' => 'virtual', 'ticket_type' => request('ticket_type', ''), 'upcomingPage' => 1])) }}"
                                        {{ request('event_location_type') == 'virtual' ? 'selected' : '' }}>
                                        Virtual
                                    </option>
                                    <option
                                        value="{{ route('event_participating', array_merge(request()->query(), ['event_location_type' => 'physical', 'ticket_type' => request('ticket_type', ''), 'upcomingPage' => 1])) }}"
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
                                                                <div class="d-flex align-items-center">
                                                                    <div class="text-success me-2">
                                                                        <span class="dot"
                                                                            style="background-color:  #6938EF   ;"></span>
                                                                    </div>
                                                                    <span
                                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">
                                                                        @if (!$item->participants[0]->is_checkedin)
                                                                            @if ($item->is_approval_required)
                                                                                {{ $item->participants[0]->p_approval_status }}
                                                                            @else
                                                                                Not Required
                                                                            @endif
                                                                        @else
                                                                            CheckedIn
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @php
                                                            $userPID = null;

                                                            foreach ($item->participants as $participant) {
                                                                if ($participant->p_user_id == auth()->user()->u_id) {
                                                                    $userPID = $participant->p_id;
                                                                    break;
                                                                }
                                                            }
                                                        @endphp

                                                        <div
                                                            class="list-view-buttons   align-items-baseline gap-2 float-right ">
                                                            <a href="{{ route('event_participation_details', Crypt::encryptString($userPID)) }}"
                                                                class="answer-modal-inner-forum   text-center d-block fs-6  ps-2 pe-2 pt-1 pb-1"><i
                                                                    class="fa fa-cogs fs-16 pe-2 "></i>Manage Participation</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column align-items-end justify-content-end">



                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-xl-12  ps-0  gList">
                                        <div
                                            class="sensory-product-card-container event-card d-flex justify-content-center align-items-center">
                                            <div class="text-center mb-5" id="no-address">
                                                <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:60px;height:60px">
                                                </img>
                                                <h5 class="mt-2">No Events</h5>
                                                <p class="text-muted mb-0">We couldn't find any event at the moment.
                                                    Stay
                                                    tuned!</p>
                                            </div>

                                        </div>
                                    </div>
                                @endforelse
                            @endisset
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
            @else
                <div class="col-xl-12  ps-0  gList">
                    <div
                        class="sensory-product-card-container event-card d-flex justify-content-center align-items-center">
                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                            </img>
                            <h5 class="mt-2">No Participation Yet.</h5>
                            <p class="text-muted mb-0">Once you participate in an event, you will find them here.</p>
                        </div>

                    </div>
                </div>
            @endif


        </div>


        <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
            @if (count($pastEvents))
                <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                    <div class="event-list-filter2 d-flex justify-content-start align-items-center gap-3">
                        <a href="{{ route('event_participating', ['filter' => 'all', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'pastPage' => 1]) }}"
                            class="event-list-filter-item mb-0 cursor-pointer {{ request('filter', 'all') == 'all' ? 'active' : '' }}">All</a>

                        <a href="{{ route('event_participating', ['filter' => 'week', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'pastPage' => 1]) }}"
                            class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'week' ? 'active' : '' }}">This
                            Week</a>

                        <a href="{{ route('event_participating', ['filter' => 'month', 'event_location_type' => request('event_location_type'), 'search' => request('search'), 'ticket_type' => request('ticket_type'), 'pastPage' => 1]) }}"
                            class="event-list-filter-item mb-0 cursor-pointer {{ request('filter') == 'month' ? 'active' : '' }}">This
                            Month</a>

                        <span class="font-14   d-block">Showing
                            {{ $pastEvents->firstItem() }}–{{ $pastEvents->lastItem() }}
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
                                <a href="{{ route('event_participating', array_merge(request()->query(), ['ticket_type' => 'all', 'pastPage' => 1])) }}"
                                    class="event-list-filter-item mb-0 {{ request('ticket_type', 'all') == 'all' ? 'active' : '' }}">
                                    All
                                </a>
                                <a href="{{ route('event_participating', array_merge(request()->query(), ['ticket_type' => 'Free', 'pastPage' => 1])) }}"
                                    class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Free' ? 'active' : '' }}">
                                    Free
                                </a>

                                <a href="{{ route('event_participating', array_merge(request()->query(), ['ticket_type' => 'Paid', 'pastPage' => 1])) }}"
                                    class="event-list-filter-item mb-0 {{ request('ticket_type') == 'Paid' ? 'active' : '' }}">
                                    Paid
                                </a>
                            </div>
                            {{-- <input type="date" class="form-control height-30 border-1p me-3" id="pure-date"
                                aria-describedby="date-design-prepend"> --}}
                            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                                    <option
                                        value="{{ route('event_participating', array_merge(request()->query(), ['event_location_type' => '', 'ticket_type' => request('ticket_type', ''), 'pastPage' => 1])) }}"
                                        {{ empty(request('event_location_type')) ? 'selected' : '' }}>
                                        Filter
                                    </option>
                                    <option
                                        value="{{ route('event_participating', array_merge(request()->query(), ['event_location_type' => 'virtual', 'ticket_type' => request('ticket_type', ''), 'pastPage' => 1])) }}"
                                        {{ request('event_location_type') == 'virtual' ? 'selected' : '' }}>
                                        Virtual
                                    </option>
                                    <option
                                        value="{{ route('event_participating', array_merge(request()->query(), ['event_location_type' => 'physical', 'ticket_type' => request('ticket_type', ''), 'pastPage' => 1])) }}"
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
                @php
                    $previousDate = null; // To keep track of the last date displayed
                    $today = \Carbon\Carbon::today();
                    $tomorrow = \Carbon\Carbon::tomorrow();
                    $yesterday = \Carbon\Carbon::yesterday();
                @endphp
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
                                                                <div class="d-flex align-items-center">
                                                                    <div class="text-success me-2">
                                                                        <span class="dot"
                                                                            style="background-color:  #04BD6C  ;"></span>
                                                                    </div>
                                                                    <span
                                                                        class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center">
                                                                        @if (!$item->participants[0]->is_checkedin)
                                                                            @if ($item->is_approval_required)
                                                                                {{ $item->participants[0]->p_approval_status }}
                                                                            @else
                                                                                Not Required
                                                                            @endif
                                                                        @else
                                                                            CheckedIn
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @php
                                                            $userPID = null;

                                                            foreach ($item->participants as $participant) {
                                                                if ($participant->p_user_id == auth()->user()->u_id) {
                                                                    $userPID = $participant->p_id;
                                                                    break;
                                                                }
                                                            }
                                                        @endphp

                                                        <div
                                                            class="list-view-buttons   align-items-baseline gap-2 float-right ">
                                                            <a href="{{ route('event_participation_details', Crypt::encryptString($userPID)) }}"
                                                                class="answer-modal-inner-forum  text-center d-block ps-2 fs-6 pe-2 pt-1 pb-1 "><i
                                                                    class="fa fa-cogs fs-16 pe-2 "></i>Manage Participation</a>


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
            @else
                <div class="col-xl-12  ps-0  gList">
                    <div
                        class="sensory-product-card-container event-card d-flex justify-content-center align-items-center">
                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                            </img>
                            <h5 class="mt-2">No Participation Yet.</h5>
                            <p class="text-muted mb-0">Once you participate in an event, you will find them here.</p>
                        </div>

                    </div>
                </div>
            @endif
        </div>
        <div class="tab-pane fade" id="allparticipations" role="tabpanel" aria-labelledby="all-participations">
            @include('frontend.Partials.event_partials.all_event_participations', [
                'allEventsParticipations' => $allEventsParticipations,
            ])
            <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                @if ($allEventsParticipations->hasPages())
                    @php
                        $queryParams = request()->except(['allParticipationsPage', 'pastPage', 'upcomingPage']);
                    @endphp

                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">

                            {{-- Previous Page Link --}}
                            @if ($allEventsParticipations->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $allEventsParticipations->appends($queryParams)->previousPageUrl() }}"
                                    class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            {{-- Page Numbers --}}
                            @php
                                $start = max(1, $allEventsParticipations->currentPage() - 2);
                                $end = min(
                                    $allEventsParticipations->lastPage(),
                                    $allEventsParticipations->currentPage() + 2,
                                );
                            @endphp

                            {{-- First Page --}}
                            @if ($start > 1)
                                <a href="{{ $allEventsParticipations->appends($queryParams)->url(1) }}"
                                    class="page-numbers">1</a>
                                @if ($start > 2)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            {{-- Middle Pages --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $allEventsParticipations->appends($queryParams)->url($i) }}"
                                    class="page-numbers {{ $allEventsParticipations->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            {{-- Last Page --}}
                            @if ($end < $allEventsParticipations->lastPage())
                                @if ($end + 1 < $allEventsParticipations->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $allEventsParticipations->appends($queryParams)->url($allEventsParticipations->lastPage()) }}"
                                    class="page-numbers">
                                    {{ $allEventsParticipations->lastPage() }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($allEventsParticipations->hasMorePages())
                                <a href="{{ $allEventsParticipations->appends($queryParams)->nextPageUrl() }}"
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
                        <h2 class="mb-0">Confirm Self Check In</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Are you sure, You have attended this event ?</p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="cancelCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmCloseRegistration" class="default-btn fs-6 rounded px-4 py-2 he-50"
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
            } else if (urlParams.has('allParticipationPage')) {
                activeTab = "allparticipations";
            }

            // Activate the correct tab
            let selectedTabButton = document.querySelector(`[data-bs-target="#${activeTab}"]`);
            if (selectedTabButton) {
                new bootstrap.Tab(selectedTabButton).show();
            }
        });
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
        $('.checkinConfirmModal').on('click', function() {
            let participantId = $(this).data('p-id');
            let eventId = $(this).data('event-id');
            $('#confirmCloseRegistration').attr('data-p-id', participantId)
            $('#confirmCloseRegistration').attr('data-event-id', eventId)
            $('#confirmCheckinModal').modal('show');
        });
    </script>
    <script>
        $(document).on('click', '#confirmCloseRegistration', function(event) {
            event.preventDefault(); // prevent default behavior, if needed

            // Get the propagated data-p-id
            const participantId = $(this).data('p-id');
            const eventId = $(this).data('event-id');

            $.ajax({
                url: `{{ route('guest_checkin') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    participantId: participantId,
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $(`#actionbtn${participantId}`).html(``);
                    $(`#approvalstatus${participantId}`).html(`<i
                                        class="fa fa-circle me-1 fs-7"></i>CheckedIn`)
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
        });
    </script>
@endsection
