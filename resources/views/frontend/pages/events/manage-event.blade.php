@extends('frontend.layout.master_layout_user')
@php
    use Carbon\Carbon;
    $eventStartTime = \Carbon\Carbon::parse($eventDetails->event_start_timing);
    $eventEndTime = \Carbon\Carbon::parse($eventDetails->event_end_timing);
    // Get the date part of the event start time (YYYY-MM-DD)
    $eventDate = $eventStartTime->toDateString();
    $currentTime = \Carbon\Carbon::now();
    $formattedDate = $eventStartTime->format('l, F j'); // This will format the date as "Saturday, October 19"
    $formattedStartTime = $eventStartTime->format('g:i A'); // "2:50 PM" 12 hour format
    $formattedEndTime = $eventEndTime->format('g:i A'); // "2:50 PM" 12 hour format
    $totalEventDuration = $eventStartTime->diff($eventEndTime);
    $totalDurationFormatted = $totalEventDuration->format('%H');
@endphp
@section('meta')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ $eventDetails->event_title }}" />
    <meta property="og:description" content="{{ strip_tags($eventDetails->event_description) }}" />
    <meta property="og:image"
        content="{{ asset('assets/event_images') }}/{{ $eventDetails->event_banner_folder }}/{{ $eventDetails->event_banner }}" />

    <meta name="twitter:card" content="summary_large_image">
    {{-- <meta name="twitter:site" content="@your_twitter_handle"> <!-- Optional --> --}}
    <meta name="twitter:title" content="{{ $eventDetails->event_title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($eventDetails->event_description), 158, '...') }}">
    <meta name="twitter:image"
        content="{{ resizeImage('assets/event_images/' . $eventDetails->event_banner_folder . '/' . $eventDetails->event_banner) }}">
    <meta name="twitter:url" content="{{ url()->current() }}">
@endsection
@section('main-content')
    <style>
        /* General container styling */
        .page-tabs-container {
            width: 100%;
            font-family: Arial, sans-serif;
        }

        /* Tab buttons */
        .page-tab-buttons {
            display: flex;
            justify-content: space-around;
            cursor: pointer;
            border-bottom: 2px solid #ddd;
        }

        .page-tab-buttons div {
            padding: 15px 20px;
            font-weight: bold;
            font-size: 1.1rem;
            color: #555;
            transition: color 0.3s, border-bottom 0.3s;
        }

        .page-tab-buttons div.active {
            color: #007bff;
            border-bottom: 3px solid #007bff;
        }

        .page-tab-buttons div:hover {
            color: #0056b3;
        }

        /* Tab content */
        .page-tab-content {
            display: none;
            border-top: none;
        }

        .page-tab-content.active {
            display: block;
        }
    </style>
    <style>
        .hover-cursor:hover {
            cursor: pointer;
            /* Changes the cursor to a pointer when hovered */
        }


        .icon-wrapper2 {
            background-color: #F2E4F8;
        }

        .icon-wrapper3 {
            background-color: #FBDEED;
        }

        .checkin-btn {
            outline: none;
            border: none;
        }

        .progress-bar {
            font-size: 0.85rem;
            text-align: center;
            color: white;
        }

        /* select role radio cards */
        .card-radio {
            cursor: pointer;
        }

        .card-radio input[type="radio"] {
            display: none;
            /* Hide the default radio button */
        }

        .card-radio.selected {
            border: 2px solid #007bff;
            /* Highlight the selected card */
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
    <div class="d-flex align-items-center justify-content-between  mb-3">
        <h1 class="mb-0">Manage Upcoming Event
        </h1>
        <div class=" ps-0">
            <div class="page-info-rank  ">
                <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                <a href="{{ route('Index') }}" class=" text-decoration-none">Upcoming Event</a>

                <a class=" text-decoration-none" href="#">Manage Event
                </a>

            </div>
        </div>
    </div>
    <div class="tab-content" id="eventsTabContent">
        <!-- Custom Tab Buttons -->
        @php
            // dd($eventRating);
        @endphp

        <div class="row border-bottom-1p mb-3">
            <div class="col-12 p-0 d-flex justify-content-between align-items-center">
                <div class="  all-event-cards lg-all-event-cards">
                    {{-- <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                        id="eventsTab" role="tablist">
                        <li class="nav-item " role="presentation">
                            <button class="nav-link active mb-2" id="overview" data-bs-toggle="tab"
                                data-bs-target="#Dashboard" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="true">Overview</button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link mb-2 " id="all-registrations" data-bs-toggle="tab"
                                data-bs-target="#Registrations" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="false">All Registrations
                            </button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link mb-2 " id="approved-registrations" data-bs-toggle="tab"
                                data-bs-target="#approved-registrations" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="false"> Approved Registrations
                            </button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link mb-2 " id="participants" data-bs-toggle="tab"
                                data-bs-target="#Participants" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="false">Participants
                            </button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link mb-2 " id="analytics" data-bs-toggle="tab"
                                data-bs-target="#analytics" type="button" role="tab" aria-controls="analytics"
                                aria-selected="false">Analytics
                            </button>
                        </li>

                        <li class="nav-item " role="presentation">
                            <button class="nav-link mb-2 " id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#faq"
                                type="button" role="tab" aria-controls="upcoming" aria-selected="false">F&Q
                            </button>
                        </li>

                    </ul> --}}
                    <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                        id="eventsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active mb-2" id="overview-tab" data-bs-toggle="tab"
                                data-bs-target="#Dashboard" type="button" role="tab" aria-controls="Dashboard"
                                aria-selected="true">Overview</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-2" id="registrations-tab" data-bs-toggle="tab"
                                data-bs-target="#Registrations" type="button" role="tab" aria-controls="Registrations"
                                aria-selected="false">All Registrations</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-2" id="approved-registrations-tab" data-bs-toggle="tab"
                                data-bs-target="#approved-registrations" type="button" role="tab"
                                aria-controls="approved-registrations" aria-selected="false">Approved Registrations</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-2" id="participants-tab" data-bs-toggle="tab"
                                data-bs-target="#Participants" type="button" role="tab" aria-controls="Participants"
                                aria-selected="false">Participants</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link mb-2" id="analytics-tab" data-bs-toggle="tab"
                                data-bs-target="#analytics" type="button" role="tab" aria-controls="analytics"
                                aria-selected="false">Analytics</button>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link mb-2" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq"
                                type="button" role="tab" aria-controls="faq" aria-selected="false">F&Q</button>
                        </li> --}}
                    </ul>
                </div>

            </div>
        </div>

        <!-- Tab Content -->
        {{-- overview tab  --}}
        <div class="tab-pane fade show active" id="Dashboard" role="tabpanel" aria-labelledby="upcoming-tab">
            <div class="d-flex flex-column flex-wrap mt-1">
                <div class="row">
                    <!-- Each div will take up equal space across the row on medium screens and above -->
                    <div class="col-md-4 ps-0">
                        <div
                            class="p-2  border rounded event-hbtn shadow-sm d-flex gap-2 justify-content-start align-items-center bg-light-blue">
                            <span class="p-1 icon-wrapper1 rounded"><img
                                    src="{{ asset('assets-frontend/img/calendar.png') }}" alt="Description of SVG"
                                    height="30" width="30" /></span> <span class="fs-5 fw-bold">Registration
                                Open</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2  border rounded event-hbtn shadow-sm d-flex gap-2 justify-content-start align-items-center cursor-pointer bg-light-pink"
                            id="inviteGuests1">
                            <span class="p-1 icon-wrapper1 rounded"><img
                                    src="{{ asset('assets-frontend/img/icon-envelope-white.png') }}"
                                    alt="Description of SVG" height="30" width="30" /></span> <span
                                class="fs-5 fw-bold">Invite
                                Guests</span>
                        </div>
                    </div>

                    <div class="col-md-4 pe-0">
                        <div
                            class="p-2  border rounded event-hbtn shadow-sm d-flex gap-2 justify-content-start align-items-center  bg-light-gray">
                            <span class="p-1 icon-wrapper1 rounded"><img
                                    src="{{ asset('assets-frontend/img/app-icon-share.png') }}" alt="Description of SVG"
                                    height="30" width="30" /></span> <span class="fs-5 fw-bold">Share </span>
                            <div class="ms-auto me-2">
                                <ul class="social-icon d-flex gap-3 ">

                                    <li>
                                        <x-facebook-share url="{{ url()->current() }}" />
                                    </li>
                                    <li>
                                        <x-x-share url="{{ url()->current() }}" :name="$eventDetails->event_title" />
                                    </li>
                                    <li>
                                        <x-linked-in-share url="{{ url()->current() }}" />
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End of top 3 buttons  --}}

                {{-- Start of Middle container --}}
                <div class="row mt-3 py-4 ps-2 rounded " style="background-color: #F4F5F6">
                    <div class="col-md-6">
                        {{-- left card top div  --}}
                        <div class="rounded shadow border">

                            <div class="d-flex justify-content-between  p-2 pb-0 gap-2 manage-event-detail-card">
                                {{-- small card  --}}
                                <div class="d-flex flex-column m-event-card-img">
                                    <div class="" style=" height:220px;">


                                        <img id="eventImagePreview" class="rounded w-100 shadow-lg h-100"
                                            src="{{ asset('assets/event_images') }}/{{ $eventDetails->event_banner_folder }}/{{ $eventDetails->event_banner }}"
                                            height="180" alt="">
                                    </div>

                                </div>
                                {{-- Mini Card right container --}}
                                <div class="d-flex flex-column px-2 pt-2 m-event-card-desc">
                                    {{-- <h3 class="mb-2">{{ $eventDetails->event_title }}</h3> --}}
                                    <h3 class="mb-2 ">{{ $eventDetails->event_title }}</h3>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        @if ($eventDetails->target_audience)
                                            <div class="flex-grow-1 text-truncate">
                                                <div class="title fw-bold text-truncate">Target Participants :
                                                </div>
                                                @php
                                                    $targetAudience = explode(',', $eventDetails->target_audience);
                                                @endphp
                                                <div class=" d-flex gap-2 flex-wrap ">
                                                    @forelse ($targetAudience as $ta)
                                                        <span
                                                            class="common-pills2 bg-transparent text-capitalize">{{ $ta }}</span>
                                                    @empty
                                                    @endforelse
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex-grow-1 text-truncate">
                                                <div class="title fw-bold text-truncate">Target Participants :
                                                </div>
                                                <div class=" d-flex gap-2 flex-wrap ">
                                                    <span class="common-pills2 bg-transparent text-capitalize">Open for
                                                        all</span>

                                                </div>
                                            </div>
                                        @endif

                                    </div>

                                    <div class="card  p-1">
                                        <div
                                            class="card-header d-flex justify-content-between align-items-center"style="background-color: #EBF6FF;">
                                            <h5 class="mb-0">Participation </h5>
                                            <span class="common-pills2 fs-16 py-0 bg-transparent ms-1">
                                                {{ $eventDetails->event_payment != 'Free' ? '₹' : null }}{{ $eventDetails->event_payment }}{{ $eventDetails->event_payment != 'Free' ? ' /-' : null }}
                                            </span>
                                            {{-- <p class="text-btn cursor-pointer fs-12 px-1 border-1btn">Change</p> --}}
                                        </div>
                                        <div class="card-body pb-2">
                                            <div class="form-check form-switch form-switch-md form-check-right w-100 d-flex justify-content-between align-items-center gap-2 ps-0"
                                                dir="ltr">
                                                <h5>Approval Required</h5>
                                                <div class="d-flex align-items-center gap-2">
                                                    <p class="mb-0 fs-13 w-500">Yes</p>
                                                    <input type="checkbox" class="form-check-input ms-0 float-none mt-0"
                                                        id="customSwitchsizemd"
                                                        data-event-id="{{ $eventDetails->event_id }}"
                                                        {{ $eventDetails->is_approval_required ? 'checked' : '' }}>
                                                    <p class="mb-0 fs-13 w-500">No</p>

                                                </div>
                                            </div>


                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="d-flex justify-content-between p-2 gap-2">
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mt-2 pb-1">Hosted By</h6>
                                        <button id="addHosts"
                                            class="addHosts-btn addHosts fs-6 rounded px-4 py-2  bg-white"><i
                                                class="fa fa-plus"></i> Add
                                            Hosts</button>
                                    </div>
                                    <hr class="mb-2 mt-0">
                                    @forelse ($hostParticipant->take(2) as $item)
                                        <div class="d-flex gap-2 mb-1"><img
                                                src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" alt="user icon"
                                                height="20" width="20" style="border-radius: 50%">
                                            <p style="font-weight: 400">{{ $item->p_f_name }} <span
                                                    class="common-pills2 ms-2">parent/care giver</span></p>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="col-md-6 rounded p-4 pb-0 d-flex justify-content-between flex-column ">


                        <div class="">
                            <h3 class="mb-2">When & Where</h3>
                            <div class="d-flex align-items-center gap-3">
                                <div
                                    class="icon-container d-flex align-items-center justify-content-center rounded overflow-hidden">
                                    <div class="">
                                        <img class="width-19" src="{{ asset('assets-frontend/img/placard.png') }}"
                                            alt="">
                                    </div>
                                </div>
                                <div class="flex-grow-1 text-truncate">
                                    <div class="title fw-bold text-truncate">
                                        Event Type :
                                    </div>
                                    <div class="desc text-muted text-truncate">
                                        {{ $eventDetails->event_location_type == 'physical' ? 'In-Person' : 'Virtual' }}
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 mt-3">
                                <div
                                    class="icon-container d-flex align-items-center justify-content-center rounded overflow-hidden">
                                    <div class="">
                                        <i class="fa fa-calendar fonts-20"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 text-truncate">
                                    <div class="title fw-bold text-truncate">{{ $formattedDate }}
                                    </div>
                                    <div class="desc text-muted text-truncate">{{ $formattedStartTime }} -
                                        {{ $formattedEndTime }}<span
                                            class="ms-2">({{ $totalDurationFormatted }}-Hours)</span></div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 mt-3">
                                <div
                                    class="icon-container d-flex align-items-center justify-content-center rounded overflow-hidden flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="bi bi-geo-alt"
                                        width="24" height="24">
                                        <g fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="1.5">
                                            <path
                                                d="M2 6.854C2 11.02 7.04 15 8 15s6-3.98 6-8.146C14 3.621 11.314 1 8 1S2 3.62 2 6.854">
                                            </path>
                                            <path d="M9.5 6.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="flex-grow-1 text-truncate">
                                    <div class="title fw-bold text-truncate">Address</div>
                                    @if ($eventDetails->event_location_type == 'physical')
                                        @php
                                            $addressParts = array_filter([
                                                $eventDetails->event_address,
                                                $eventDetails->event_city,
                                                $eventDetails->event_pincode,
                                            ]);
                                        @endphp
                                        <div class="desc text-muted text-truncate">
                                            {{ implode(', ', $addressParts) }}
                                        </div>
                                    @else
                                        <a href="{{ $eventDetails->virtual_event_link }}"
                                            class="desc text-muted text-truncate" target="_blank"
                                            class="desc text-muted text-truncate">{{ $eventDetails->virtual_event_link }}</a>
                                    @endif

                                </div>
                            </div>
                        </div>
                        <div class="event-check-btn">
                            <div class="d-flex justify-content-center mt-4">
                                <div
                                    class="khbiugkhbib  w-100 fs-6 rounded mt-2 mb-3   he-50 d-flex justify-content-center align-items-center">
                                    <button id="openParticipantsTab" class="py-2"><img
                                            src="{{ asset('assets-frontend/img/checkin.svg') }}" alt="checkin icon"
                                            height="20" width="20"
                                            {{ $eventDetails->is_cancelled ? 'disabled' : '' }}>&nbsp;&nbsp;Check
                                        In
                                        Guests</button>
                                </div>
                            </div>
                            <div class=" d-flex justify-content-between align-items-center   ">
                                <div
                                    class="fs-6 rounded  pqienfpnf col-md-5 he-50 d-flex justify-content-center align-items-center">
                                    <a class=" p-2 "
                                        href="{{ $eventDetails->is_cancelled ? '#' : route('event_edit', Crypt::encryptString($eventDetails->event_id)) }}"
                                        onclick="{{ $eventDetails->is_cancelled ? 'return false;' : '' }}"
                                        {{ $eventDetails->is_cancelled ? 'style="opacity: 0.6; cursor: not-allowed;"' : '' }}>
                                        Edit Event
                                    </a>
                                </div>


                                <button id="openImageModal" class="  pqienfpnf fs-6 rounded p-2  height-40 col-md-5 he-50"
                                    {{ $eventDetails->is_cancelled ? 'disabled' : '' }}>Change Photo</button>
                            </div>
                        </div>


                        {{-- <p class="mt-3">The address is shown publicly on the event page.</p> --}}

                    </div>






                </div>
                {{-- End of Middle container --}}

                {{-- Invite row start --}}
                <div class="row">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between mt-5">
                            <h3>Send Invites</h3> <button id="inviteGuestBtn"
                                class="checkin-btn width-190 bg-main-color fs-6 rounded px-4 py-2 he-50"><i
                                    class="fa fa-plus me-1"></i>Invite Guests</button>
                        </div>
                        <p class="fs-5">Invite subscribers, contacts and past guests via email or SMS.</p>
                    </div>
                </div>

                <div class="row shadow rounded">
                    <div class="col-xl-5 col-lg-12 col-md-12  h-100">
                        <div class=" row position-relative p-4  h-100">
                            <div class="col-xl-4 col-lg-6 col-md-12 ps-0 d-flex flex-column justify-content-between ">
                                <div>
                                    <p class="m-0 fs-2"><b>0</b>/2</p>
                                    <p class="m-0 fs-5"><span>Invites Send</span> / <span>Invites Accepted</span>
                                    </p>
                                </div>
                                <div class=" text-dark">
                                    <span class="m-0 fs-2 text-main-color">0</span> Declined
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-6 col-md-12 h-100">

                                <div class="chart-over-all-report">

                                    <div class="chart-inner"><iframe class="chartjs-hidden-iframe"
                                            style="width: 100%; display: block; border: 0px; height: 0px; margin: 0px; position: absolute; inset: 0px;"></iframe>
                                        <canvas id="BA-chart-job-error" width="205" height="206"
                                            style="width: 305px; height: 283px;"></canvas>
                                    </div>


                                </div>

                            </div>

                            <i class="fa fa-xmark" style="position: absolute; top: 10px; right: 10px;"></i>
                        </div>
                    </div>

                    <div class="col-xl-7 col-lg-12 col-md-12 ">
                        <div class=" p-4 h-100">
                            <div class="w-100 m-0">
                                {{-- <p>RECENTLY ACCEPTED</p> --}}
                                <p>RATING SUMMARY</p>
                                <hr class="m-0">
                            </div>
                            {{-- <div class="d-flex flex-column align-items-center mt-4">
                                <div class="p-2 rounded mb-3" style="background-color: #e7e6e6"><img
                                        src="{{ asset('assets-frontend/img/icon-envelope-white.svg') }}" height="40"
                                        width="40" alt="envelop"></div>
                                <h5>No Invites Accepted… Yet.</h5>
                                <p>Once people accept your invites, you will find them here.</p>
                            </div> --}}
                            {{-- <div class="custom-new-table w-100">
                                <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>Name & ID</th>
                                                <th>Registration Date</th>
                                                <th>Type</th>
                                                <th> Approval Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                               
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img" src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg" alt="User Image">
                                                        </a>
                                                        <a class="cursor-arrow">Dr. Robert Womack <br><span class="link-primary cursor-arrow">#AP1236</span></a>
                                                    </h2>
                                                </td>
                                                <td>21 Mar 2024, 10:30 AM</td>
                                                <td><span class="common-pills2">Parent and Care Givers</span></td>
                                                <td>
                                                    <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i class="fa fa-circle me-1 fs-7"></i>Approval Pending</span>
                                                </td>
    
                                            </tr>
                                            <tr>
                                                
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img" src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg" alt="User Image">
                                                        </a>
                                                        <a class="cursor-arrow">Dr. Patricia Cassidy <br><span class="link-primary cursor-arrow">#AP3656</span></a>
                                                    </h2>
                                                </td>
                                                <td>28 Mar 2024, 11:40 AM</td>
                                                <td><span class="common-pills2"> Professionals</span></td>
                                                <td>
                                                    <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i class="fa fa-circle me-1 fs-7"></i>Approval Pending</span>
                                                </td>
    
                                            </tr>
                                            <tr>
                                               
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img" src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg" alt="User Image">
                                                        </a>
                                                        <a class="cursor-arrow">Dr. Patricia Cassidy <br><span class="link-primary cursor-arrow">#AP3656</span></a>
                                                    </h2>
                                                </td>
                                                <td>28 Mar 2024, 11:40 AM</td>
                                                <td><span class="common-pills2"> Professionals</span></td>
                                                <td>
                                                    <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i class="fa fa-circle me-1 fs-7"></i>Approval Pending</span>
                                                </td>
    
                                            </tr>
    
    
                                        </tbody>
                                    </table>
                                </div>
                            </div> --}}
                            <div class="container-review mt-4">
                                <div class="chart">
                                    <div class="rate-box">
                                        <span class="value">5</span>
                                        <div class="progress-bar">
                                            <span class="progress"></span>
                                        </div>
                                        <span class="count">0</span>
                                    </div>
                                    <div class="rate-box">
                                        <span class="value">4</span>
                                        <div class="progress-bar"><span class="progress"></span></div>
                                        <span class="count">0</span>
                                    </div>
                                    <div class="rate-box">
                                        <span class="value">3</span>
                                        <div class="progress-bar"><span class="progress"></span></div>
                                        <span class="count">0</span>
                                    </div>
                                    <div class="rate-box">
                                        <span class="value">2</span>
                                        <div class="progress-bar"><span class="progress"></span></div>
                                        <span class="count">0</span>
                                    </div>
                                    <div class="rate-box">
                                        <span class="value">1</span>
                                        <div class="progress-bar"><span class="progress"></span></div>
                                        <span class="count">0</span>
                                    </div>
                                </div>
                                <div class="global">
                                    <span class="global-value">0.0</span>
                                    <div class="rating-icons">
                                        <span class="one"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                class="fa fa-star"></i></span>
                                        <span class="two"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                class="fa fa-star"></i><i class="fa fa-star"></i><i
                                                class="fa fa-star"></i></span>
                                    </div>
                                    <p class="mb-0 text-center">
                                        Total Review <br>
                                        <span class="total-reviews">0</span>
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                @php
                    if ($eventDetails->capacity == 'unlimited') {
                        $capacity = ($totalParticipants + $eventInvitesCount) * 2;
                        if ($capacity == 0) {
                            $capacity = 100;
                        }
                    } else {
                        $capacity = $eventDetails->capacity; // Example total capacity
                    }
                    $invitedParticipants = $eventInvitesCount; // Count of invited participants

                    // Calculate percentages based on capacity
                    $totalParticipantsWidth = ($totalParticipants / $capacity) * 100;
                    $invitedParticipantsWidth = ($invitedParticipants / $capacity) * 100;
                    $remainingWidth = 100 - ($totalParticipantsWidth + $invitedParticipantsWidth);
                @endphp

                {{-- Invite row end --}}
                <hr class="mt-5">
                <div class="guests-wrapper rounded px-2 py-3 shadow">
                    <h3 class="black mb-2">Event Capacity/Registrations Done
                    </h3>
                    {{-- <div class="d-flex justify-content-between">
                        <span style="color:#3CBD2C">{{ $totalParticipants }} guest</span>
                        @if ($eventDetails->capacity != 'unlimited')
                            <sapn>cap {{ $eventDetails->capacity }}</span>
                        @endif
                    </div> --}}
                    <div class="progress pkfne-fmwk" style="height: 10px;">
                        <!-- Accepted (Green) -->
                        <div class="progress-bar" role="progressbar"
                            style="width: {{ $totalParticipantsWidth }}%; background-color:#3CBD2C;"
                            aria-valuenow="{{ $totalParticipantsWidth }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                        <!-- Invited (Blue) -->
                        <div class="progress-bar" role="progressbar"
                            style="width: {{ $invitedParticipantsWidth }}%; background-color:#146AEB;"
                            aria-valuenow="{{ $invitedParticipantsWidth }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                        <!-- Remaining (Gray) -->
                        <div class="progress-bar" role="progressbar"
                            style="width: {{ $remainingWidth }}%; background-color:#E2E4E5;"
                            aria-valuenow="{{ $remainingWidth }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <ul class="d-flex  maslvjqp gap-5 px-3 my-2">
                        <li class="p-0 fs-13 uqroqiwl" style="color:#3CBD2C">{{ $totalParticipants }} registrations till
                            now</li>
                        {{-- <li class="fs-13 uqroqiwl" style="color:#146AEB">{{ $eventInvitesCount }} Invited</li> --}}
                    </ul>
                </div>

                <div class="rounded px-2 py-3 shadow mt-4">
                    <div class="d-flex justify-content-between mb-3">
                        <h2>Recent Registrations</h2>
                        <button id="openRegistrationsTab"
                            class="checkin-btn width-190 kjbobwq fs-6 rounded px-4 py-2 he-50"
                            data-bs-target="#Registrations" type="button" aria-controls="Registrations"
                            aria-selected="false">All Registrations <i class="fa fa-arrow-right"></i></button>
                    </div>
                    <div id="manage-event-registrations"
                        class="d-flex justify-content-between rounded px-2 py-3 shadow align-items-center mt-2 w-100">
                        @include('frontend.Partials.event_partials.manage_event_all_registrations', [
                            'status' => 'reg0',
                            'eventDetails' => $eventDetails,
                        ])

                    </div>


                </div>
                <div class="rounded px-2 py-3 shadow mt-4 all-event-reviews">
                    <div class="d-flex justify-content-between align-items-center">

                        <h2>All Reviews</h2>
                        <button id=""
                            class="checkin-btn width-190 addHosts-btn  fs-6 rounded px-4 py-2 he-50 width-190 float-end"><i
                                class="fa fa-star"></i> Rate & Review</button>
                    </div>
                    @forelse ($eventRating as $item)
                        @php
                            // dd($item);
                        @endphp
                        <div class="single-event-comment mt-3">
                            <div class="row event-reviews">
                                <div class="col-lg-12">
                                    <div>
                                        <span class="modal-star bg-green">{{ $item->e_rating }} ★</span>
                                        <span class="review-modal-headline">
                                            {{ (((($item->e_rating == 1 ? 'very Bad' : $item->e_rating == 2) ? 'Bad' : $item->e_rating == 3) ? 'Average' : $item->e_rating == 4) ? 'Good' : $item->e_rating == 5) ? 'Best' : 'N/A' }}

                                        </span>
                                    </div>
                                    <div class="my-2 fs-14">
                                        <p class="mb-0 font-400">{{ $item->e_msg }}</p>
                                    </div>
                                </div>
                                <div class="row mt-lg-0 my-2">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                        <div>
                                            <span class="modal-review-name fs-12">{{ $item->user->name }}</span>

                                            <p class="d-none modal-review-date-hidden">
                                                7 days ago</p>
                                            <span class="blue-tick common-pills2  ms-2">{{ $item->user->designation }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    {{-- <div class="single-event-comment mt-3">
                        <div class="row event-reviews">
                            <div class="col-lg-12">
                                <div>
                                    <span class="modal-star bg-green">3 ★</span>
                                    <span class="review-modal-headline">
                                        Good
                                    </span>
                                </div>
                                <div class="my-2 fs-14">
                                    <p class="mb-0 font-400">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut
                                        velit unde quia consequatur veniam.</p>
                                </div>
                            </div>
                            <div class="row mt-lg-0 my-2">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div>
                                        <span class="modal-review-name fs-12">srinath sinu</span>

                                        <p class="d-none modal-review-date-hidden">
                                            7 days ago</p>
                                        <span class="blue-tick common-pills2  ms-2">parent/care giver</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="single-event-comment mt-3">
                        <div class="row mt-2 event-reviews">
                            <div class="col-lg-12">
                                <div>
                                    <span class="modal-star bg-green">3 ★</span>
                                    <span class="review-modal-headline">
                                        Good
                                    </span>
                                </div>
                                <div class="my-2 fs-14">
                                    <p class="mb-0 font-400">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut
                                        velit unde quia consequatur veniam.</p>
                                </div>
                            </div>
                            <div class="row mt-lg-0 my-2">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div>
                                        <span class="modal-review-name fs-12">Debarchan Dash</span>

                                        <p class="d-none modal-review-date-hidden">
                                            7 days ago</p>
                                        <span class="blue-tick common-pills2  ms-2">parent/care giver</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div> --}}
                    {{-- <div class="row">
                        <div class="col-12 ">
                            <button id="ViewMoreReview"
                                class="checkin-btn width-190 addHosts-btn  fs-6 rounded px-4 py-2 he-50 width-190 float-end"><i
                                    class="fa fa-plus"></i> View More</button>
                        </div>
                    </div> --}}
                    {{-- <div class="d-flex justify-content-center align-items-center  px-2 py-3   mt-2">
                        <div class="d-flex flex-column align-items-center ">
                            <div class="p-2 rounded mb-3" style="background-color: #e7e6e6"><img
                                    src="{{ asset('assets-frontend/img/chat.png') }}" height="40" width="40"
                                    alt="envelop"></div>
                            <h5>No Reviews Yet.</h5>
                            <p>Once review given, you will find them here.</p>
                        </div>
                    </div> --}}
                </div>
                {{-- Host Section --}}
                <div class="rounded px-2 py-3 shadow mt-4">
                    <div class="d-flex justify-content-between mt-4">
                        <h2>Hosts</h2>
                        <button id="addHosts"
                            class="checkin-btn width-190 addHosts addHosts-btn fs-6 rounded px-4 py-2 he-50 width-190"><i
                                class="fa fa-plus"></i> Add
                            Hosts</button>
                    </div>
                    <p class="fs-5">Add hosts, special guests, and event managers.</p>
                    @forelse($hostParticipant as $item)
                        <div class="rounded px-2 py-3 shadow mt-2">

                            <div class="d-flex justify-content-between    align-items-center ">
                                <div class="d-flex gap-2 align-items-start">
                                    <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" class="mt-1"
                                        alt="user icon" height="20" width="20" style="border-radius: 50%">
                                    <div class="d-flex flex-column">

                                        <p class="p-0 m-0" style="font-weight: 400">{{ $item->p_f_name }}
                                            <span class="common-pills2 ms-2">{{ $item->p_role }}</span>

                                        </p>
                                        <p class="p-0 m-0 mt-1 fs-6">{{ $item->p_email }}</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button style="outline:none;border:none;" class="edit-host-btn width-190 he-50"
                                        data-p-user-id={{ $item->p_user_id }} data-p-role={{ $item->p_role }}
                                        data-p-email={{ $item->p_email }}
                                        data-show-on-event-page={{ $item->show_host_on_event }}><i class="fa fa-edit"></i>
                                        Host Settings</button>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
                {{-- Cancel Event Section --}}


            </div>
            <div class="rounded px-2 py-3 shadow mt-4">
                <div class="d-flex justify-content-between">
                    <h2>Close Registration</h2>
                    <button id="closeRegistration" class="checkin-btn fs-6 rounded px-4 py-2 he-50 width-190"
                        style="color: #fff; background-color:{{ $eventDetails->is_registration_closed ? '#aba9a9' : 'var(--mainColor)' }};"
                        {{ $eventDetails->is_registration_closed ? 'disabled' : '' }}><i class="fa fa-ban"></i>
                        Close
                        Registration</button>
                </div>
                <p class="fs-5">Close registration to prevent future checkins. </p>
            </div>
            <hr class="mt-4">
            <div class="rounded px-2 py-3 shadow mt-4 mb-4">
                <div class="d-flex justify-content-between">
                    <h2>Cancel Event</h2>
                    <button id="cancelEventButton" class="checkin-btn width-190 fs-6 rounded px-4 py-2 he-50 width-190"
                        style="color: #fff; background-color:{{ $eventDetails->is_cancelled ? '#aba9a9' : 'var(--mainColor)' }};"
                        {{ $eventDetails->is_cancelled ? 'disabled' : '' }}><i class="fa fa-ban"></i> Cancel
                        Event</button>
                </div>
                <p class="fs-5">Cancel and permanently delete this event. This action is irreversible. Any registered
                    guests will be affected.</p>
            </div>
        </div>
        @php
            $filteredParticipants = $eventDetails->participants->filter(function ($item) {
                return $item->p_is_participant;
            });
        @endphp
        <div class="tab-pane fade " id="Registrations" role="tabpanel" aria-labelledby="upcoming-tab">
            @isset($eventDetails->participants)
                @include('frontend.Partials.event_partials.all_registrations', [
                    'eventDetails' => $eventDetails,
                    'status' => 'reg11',
                ])
            @endisset
            @if ($allRegistration->hasPages())
                <div class="col-lg-12">
                    <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200"
                        style="display: flex; justify-content: center;">

                        {{-- Previous Page Link --}}
                        @if ($allRegistration->onFirstPage())
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @else
                            <a href="{{ $allRegistration->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @endif

                        {{-- Pagination Number Links --}}
                        @php
                            $start = max(1, $allRegistration->currentPage() - 2);
                            $end = min($allRegistration->lastPage(), $allRegistration->currentPage() + 2);
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $allRegistration->url(1) }}" class="page-numbers">1</a>
                            @if ($start > 2)
                                <span class="page-numbers disabled">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            <a href="{{ $allRegistration->url($i) }}"
                                class="page-numbers {{ $allRegistration->currentPage() == $i ? 'current' : '' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if ($end < $allRegistration->lastPage())
                            @if ($end + 1 < $allRegistration->lastPage())
                                <span class="page-numbers disabled">...</span>
                            @endif
                            <a href="{{ $allRegistration->url($allRegistration->lastPage()) }}"
                                class="page-numbers">{{ $allRegistration->lastPage() }}</a>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($allRegistration->hasMorePages())
                            <a href="{{ $allRegistration->nextPageUrl() }}" class="next page-numbers" rel="next"
                                aria-label="@lang('pagination.next')">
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
        <div class="tab-pane fade " id="approved-registrations" role="tabpanel" aria-labelledby="upcoming-tab">
            @isset($eventDetails->participants)
                @include('frontend.Partials.event_partials.approved_registrations', [
                    'status' => 'reg1',
                    'eventDetails' => $eventDetails,
                ])
            @endisset
            @if ($approvedEventParticipant->hasPages())
                <div class="col-lg-12">
                    <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200"
                        style="display: flex; justify-content: center;">

                        {{-- Previous Page Link --}}
                        @if ($approvedEventParticipant->onFirstPage())
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @else
                            <a href="{{ $approvedEventParticipant->previousPageUrl() }}" class="next page-numbers"
                                rel="prev" aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @endif

                        {{-- Pagination Number Links --}}
                        @php
                            $start = max(1, $approvedEventParticipant->currentPage() - 2);
                            $end = min(
                                $approvedEventParticipant->lastPage(),
                                $approvedEventParticipant->currentPage() + 2,
                            );
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $approvedEventParticipant->url(1) }}" class="page-numbers">1</a>
                            @if ($start > 2)
                                <span class="page-numbers disabled">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            <a href="{{ $approvedEventParticipant->url($i) }}"
                                class="page-numbers {{ $approvedEventParticipant->currentPage() == $i ? 'current' : '' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if ($end < $approvedEventParticipant->lastPage())
                            @if ($end + 1 < $approvedEventParticipant->lastPage())
                                <span class="page-numbers disabled">...</span>
                            @endif
                            <a href="{{ $approvedEventParticipant->url($approvedEventParticipant->lastPage()) }}"
                                class="page-numbers">{{ $approvedEventParticipant->lastPage() }}</a>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($approvedEventParticipant->hasMorePages())
                            <a href="{{ $approvedEventParticipant->nextPageUrl() }}" class="next page-numbers"
                                rel="next" aria-label="@lang('pagination.next')">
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
        <div class="tab-pane fade " id="Participants" role="tabpanel" aria-labelledby="upcoming-tab">
            @isset($eventDetails->participants)
                @include('frontend.Partials.event_partials.participants', [
                    'status' => 'reg2',
                    'eventDetails' => $eventDetails,
                ])
            @endisset
            @if ($eventCheckedInParticipant->hasPages())
                <div class="col-lg-12">
                    <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200"
                        style="display: flex; justify-content: center;">

                        {{-- Previous Page Link --}}
                        @if ($eventCheckedInParticipant->onFirstPage())
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @else
                            <a href="{{ $eventCheckedInParticipant->previousPageUrl() }}" class="next page-numbers"
                                rel="prev" aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @endif

                        {{-- Pagination Number Links --}}
                        @php
                            $start = max(1, $eventCheckedInParticipant->currentPage() - 2);
                            $end = min(
                                $eventCheckedInParticipant->lastPage(),
                                $eventCheckedInParticipant->currentPage() + 2,
                            );
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $eventCheckedInParticipant->url(1) }}" class="page-numbers">1</a>
                            @if ($start > 2)
                                <span class="page-numbers disabled">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            <a href="{{ $eventCheckedInParticipant->url($i) }}"
                                class="page-numbers {{ $eventCheckedInParticipant->currentPage() == $i ? 'current' : '' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if ($end < $eventCheckedInParticipant->lastPage())
                            @if ($end + 1 < $eventCheckedInParticipant->lastPage())
                                <span class="page-numbers disabled">...</span>
                            @endif
                            <a href="{{ $eventCheckedInParticipant->url($eventCheckedInParticipant->lastPage()) }}"
                                class="page-numbers">{{ $eventCheckedInParticipant->lastPage() }}</a>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($eventCheckedInParticipant->hasMorePages())
                            <a href="{{ $eventCheckedInParticipant->nextPageUrl() }}" class="next page-numbers"
                                rel="next" aria-label="@lang('pagination.next')">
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
        <div class="tab-pane fade" id="analytics" role="tabpanel" aria-labelledby="analytics-tab">
            <div class="w-100">
                <div class="card">
                    <div class="card-body">


                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/coming-soon.webp') }}" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                            </img>
                            <h2 class="mt-2">Feature Launching Soon ... </h2>
                            <p class="text-muted mb-0">We are building this for you. Stay tuned.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="tab-pane fade " id="faq" role="tabpanel" aria-labelledby="upcoming-tab">
            <div class="row align-items-start">
                <div class="full-col col-xl-12 col-lg-12 ps-0">
                    <div class="card mb-4">
                        <div class="card-header h-auto">
                            <span>FAQs</span>
                        </div>
                        <div class="card-body ">
                            <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                                <ul class="accordion">
                                    <li class="accordion-item m-0">
                                        <a class="accordion-title active" href="javascript:void(0)">

                                            01. How does being here support my special need journey?
                                            <i class="fa fa-chevron-down"></i></a>
                                        <div class="accordion-content show">
                                            <p>GodsOwnChild provides a supportive ecosystem where you can connect with
                                                professionals,
                                                join communities, access informative articles, find specialized products,
                                                and
                                                participate in discussions. Whether you are seeking guidance, resources, or
                                                emotional
                                                support, this platform empowers you with knowledge, services, and a
                                                like-minded
                                                community to navigate your journey effectively.</p>
                                        </div>
                                    </li>

                                    <li class="accordion-item m-0">
                                        <a class="accordion-title" href="javascript:void(0)">

                                            02. I am an autism professional. Why should I join this platform?
                                            <i class="fa fa-chevron-down"></i></a>

                                        <div class="accordion-content">
                                            <p> You can reach more families, build your reputation, offer your services,
                                                share your
                                                expertise, and grow your professional network within the autism community.
                                                This is
                                                just
                                                the beginning – we partner you for a greater societal impact.

                                            </p>
                                        </div>
                                    </li>

                                    <li class="accordion-item m-0">
                                        <a class="accordion-title" href="javascript:void(0)">

                                            03. How can I upload my personal story?
                                            <i class="fa fa-chevron-down"></i></a>

                                        <div class="accordion-content">
                                            <p>You can upload your personal story from your profile section. You are allowed
                                                to
                                                submit
                                                one story, which you can edit anytime.</p>
                                        </div>
                                    </li>
                                    <li class="accordion-item m-0">
                                        <a class="accordion-title" href="javascript:void(0)">

                                            05. Where can I find and connect with professionals?
                                            <i class="fa fa-chevron-down"></i></a>

                                        <div class="accordion-content">
                                            <p>Use the "Search for Professionals" feature to find experts based on
                                                specialization,
                                                location, or services offered. (upcoming) .</p>
                                        </div>
                                    </li>

                                    <li class="accordion-item m-0">
                                        <a class="accordion-title" href="javascript:void(0)">

                                            06. How do I participate in forums and discussions?
                                            <i class="fa fa-chevron-down"></i></a>

                                        <div class="accordion-content">
                                            <p>Go to the Forums section, browse ongoing discussions, and contribute by
                                                posting or
                                                replying to topics.</p>
                                        </div>
                                    </li>

                                    <li class="accordion-item m-0">
                                        <a class="accordion-title" href="javascript:void(0)">

                                            07. What products are available in the store, and how do I purchase them?
                                            <i class="fa fa-chevron-down"></i></a>

                                        <div class="accordion-content">
                                            <p>Our marketplace offers specialized autism-related products. Visit the Shop
                                                section,
                                                add
                                                items to your cart, and proceed to checkout. (upcoming) .</p>
                                        </div>
                                    </li>

                                    <li class="accordion-item m-0">
                                        <a class="accordion-title" href="javascript:void(0)">

                                            08. Can I sell my services as a professional on this platform?
                                            <i class="fa fa-chevron-down"></i></a>

                                        <div class="accordion-content">
                                            <p>Yes, professionals can create a profile, configure their services, and even
                                                set up a
                                                business page to offer their expertise. (Upcoming) .</p>
                                        </div>
                                    </li>



                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div> --}}
    </div>
    {{-- share event modal --}}
    <div class="modal" id="shareEventModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="d-flex justify-content-center align-items-center gap-3 p-3">
                    <x-facebook-share url="{{ url()->current() }}" />
                    <x-x-share url="{{ url()->current() }}" :name="$eventDetails->event_title" />
                    <x-linked-in-share url="{{ url()->current() }}" />
                </div>
            </div>
        </div>
    </div>

    {{-- confirm cancelation modal  --}}
    <div class="modal" id="confirmCancellationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>

                        <h2 class="mb-0">Cancel Event</h2>


                    </div>
                </div>
                <div class="modal-body">
                    <p class="fs-6">If you aren’t able to host your event, you can cancel and we’ll notify your
                        guests</p>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCancelEvent" class="checkin-btn fs-6 rounded px-4 py-2 he-50"
                        style="color: #fff; background-color: var(--mainColor);">
                        <i class="fa fa-ban"></i> Cancel Event
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- image upload modal for direct change image --}}
    <div class="modal fade" id="uploadImageModal" tabindex="-1" aria-labelledby="uploadImageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="max-width: 800px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadImageModalLabel">Upload Event
                        Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group form-group1 mb-4">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <h5 class="fs-14 mb-1">Event Image</h5>
                                <p class="text-muted">Include an event image.
                                    (recommended size
                                    865*865 px)</p>

                                <!-- File input for uploading an image -->
                                <input type="file" accept="image/*" name="event_banner" id="fileInput"
                                    class="filepond" />


                            </div>
                        </div>
                    </div>

                    <div id="defaultImagesCategoryWrapper">
                        <!-- Category Tabs -->
                        <div class="d-flex">
                            <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">
                                <button class="nav-link active" id="event_default_banners-tab" data-bs-toggle="pill"
                                    data-bs-target="#event_default_banners" type="button" role="tab"
                                    aria-controls="event_default_banners"
                                    aria-selected="true">event_default_banners</button>
                                <button class="nav-link" id="event_abc_banner-tab" data-bs-toggle="pill"
                                    data-bs-target="#event_abc_banner" type="button" role="tab"
                                    aria-controls="event_abc_banner" aria-selected="false">event_abc_banner</button>
                                <button class="nav-link" id="event_abc1_banner-tab" data-bs-toggle="pill"
                                    data-bs-target="#event_abc1_banner" type="button" role="tab"
                                    aria-controls="event_abc1_banner" aria-selected="false">event_abc1_banner</button>
                                <!-- Add more categories as needed -->
                            </div>

                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade show active" id="event_default_banners" role="tabpanel"
                                    aria-labelledby="event_default_banners-tab">
                                    <div class="row">
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_default_banners/event-banner1.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_default_banners/event-banner2.jpg') }}"
                                                class="img-thumbnail" alt="Image 2" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_default_banners/event-banner3.jpg') }}"
                                                class="img-thumbnail" alt="Image 2" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_default_banners/event-banner4.jpg') }}"
                                                class="img-thumbnail" alt="Image 2" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_default_banners/event-banner5.jpg') }}"
                                                class="img-thumbnail" alt="Image 2" onclick="selectImage(this)">
                                        </div>
                                        <!-- Add more images for event_default_banners -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="event_abc_banner" role="tabpanel"
                                    aria-labelledby="event_abc_banner-tab">
                                    <div class="row">
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc_banner/event-banner1.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc_banner/event-banner2.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc_banner/event-banner3.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc_banner/event-banner4.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc_banner/event-banner5.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <!-- Add more images for event_abc_banner -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="event_abc1_banner" role="tabpanel"
                                    aria-labelledby="event_abc1_banner-tab">
                                    <div class="row">
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner1.jpg') }}"
                                                class="img-thumbnail" alt="Image 1" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner2.jpg') }}"
                                                class="img-thumbnail" alt="Image 2" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner3.jpg') }}"
                                                class="img-thumbnail" alt="Image 3" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner4.jpg') }}"
                                                class="img-thumbnail" alt="Image 4" onclick="selectImage(this)">
                                        </div>
                                        <div class="col-6">
                                            <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner5.jpg') }}"
                                                class="img-thumbnail" alt="Image 5" onclick="selectImage(this)">
                                        </div>
                                        <!-- Add more images for event_abc1_banner -->
                                    </div>
                                </div>
                                <!-- Add more categories as needed -->
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="is_default_banner" value="true" id="is_default_banner">
                <input type="hidden" name="differentiate_slug" value="" id="differentiate_slug">
                <input type="hidden" name="event_banner_folder" value="event_default_banners" id="event_banner_folder">
            </div>
        </div>
    </div>
    </div>
    {{-- start registration close modal --}}
    <div class="modal" id="confirmCloseRegistrationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Close Registration</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Please click on the Close Registration button if you really want to close
                            registration.</p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class="default-btn fs-6 rounded px-4 py-2 he-50">
                        Close Registration
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- end add host modal --}}

    {{-- start add host modal --}}
    <div class="modal" id="addHostsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="addHostModalContent">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/add-host-user-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Add Host</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Add a host to highlight them on the event page or to get help managing the
                            event.
                        </p>
                        <div class="form-group has-icon mt-4">
                            <input type="text" name="searchText" id="searchParticipant" class="form-control"
                                placeholder="Search Events" onkeyup="searchParticipant(this.value)">
                            <i class="fa fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
                        </div>
                    </div>
                </div>
                <div id="participantsListingContainer" class="modal-footer border-0 d-flex justify-content-center">


                </div>
            </div>
        </div>
    </div>
    {{-- end add host modal --}}

    {{-- edit host modal --}}
    {{-- <div class="modal" id="editHostsModal" tabindex="-1">
    {{-- <div class="modal" id="editHostsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="editHostModalContent">
                <div class="modal-header border-0"> 
                    <div class="p-2 w-100 d-flex justify-content-around align-items-center"
                        style="padding-bottom: 0px !important;">
                        <h5 id="editHostEmail">host@email.com</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="">
                        <div class="w-100 d-flex justify-content-between">
                            <h3>Show on the Event Page</h3>
                            <span class="form-check form-switch">
                                <input class="form-check-input" style="width:50px;" type="checkbox"
                                    id="editShowHostOnEventlToggle" name="edit_show_host_on_event">
                            </span>
                        </div>
                        <p class="fs-6">Help them set up their Goc profile so they show up nicely on the event page.
                        </p>
                        <div class="has-icon ">
                            <div class="d-flex flex-column mt-2 ">
                                <h4>Access Control Role</h4>
                                <div class="row p-w">
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard(this)">
                                            <input type="radio" name="edit_p_role" value="manager">
                                            <h5 class="card-title">Manager</h5>
                                            <p class="card-text">Full manage access to the event</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard(this)">
                                            <input type="radio" name="edit_p_role" value="checkinonly">
                                            <h5 class="card-title">CheckIn Only</h5>
                                            <p class="card-text">Check in guests and view guest list</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard(this)">
                                            <input type="radio" name="edit_p_role" value="non-manager">
                                            <h5 class="card-title">Non-Manager</h5>
                                            <p class="card-text">No manage event access</p>
                                        </label>
                                    </div>
                                </div>
                                <button id="updateHostInfo" class="checkin-btn fs-6 rounded px-4 py-2"
                                    style="color: #fff; background-color: #46e527;border:none;outline:none;">
                                    Submit Host Info
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="modal fade" id="editHostsModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="editHostModalContent">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">


                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="http://127.0.0.1:8000/assets-frontend/img/add-host-user-icon.svg" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Host Settings</h2>
                    </div>
                    <div class="p-2  d-flex justify-content-around align-items-center lknwrfpwe ms-2">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ">
                    <div class="d-flex justify-conttent-start align-items-center gap-2">
                        <h3 class="mb-0">
                            Host:
                        </h3>
                        <h4 class="mb-0" id="editHostEmail"> sinu@gmail.com</h4>
                    </div>

                    <div class="mt-3">
                        <div class="round shadow px-2 py-3 mb-3">
                            <div class="w-100 d-flex justify-content-between ">
                                <h4>Show on the Event Page</h4>
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <p class="w-500 mb-0 fs-13">Yes</p>
                                    <span class="form-check form-switch">
                                        <input class="form-check-input py-2" type="checkbox"
                                            id="editShowHostOnEventlToggle" name="edit_show_host_on_event">
                                    </span>
                                    <p class="w-500 mb-0 fs-13">No</p>
                                </div>

                            </div>
                            <p class="fs-6 mt-2">Help them set up their Goc profile so they show up nicely on the event
                                page.
                            </p>
                        </div>
                        <div class="has-icon round shadow px-2 py-3">
                            <div class="d-flex flex-column mt-2 ">
                                <h4>Access Control Role</h4>
                                <div class="row p-w">
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3 selected" onclick="selectCard()">
                                            <input type="radio" name="edit_p_role" value="manager">
                                            <h5 class="card-title">Manager</h5>
                                            <p class="card-text">Full manage access to the event</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard()">
                                            <input type="radio" name="edit_p_role" value="checkinonly">
                                            <h5 class="card-title">CheckIn Only</h5>
                                            <p class="card-text">Check in guests and view guest list</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard()">
                                            <input type="radio" name="edit_p_role" value="non-manager">
                                            <h5 class="card-title">Non-Manager</h5>
                                            <p class="card-text">No manage event access</p>
                                        </label>
                                    </div>
                                </div>

                            </div>
                            <button id="updateHostInfo" class="default-btn float-end mt-3" data-bs-dismiss="modal">
                                Update Host Info
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end edit host modal --}}
    {{-- <div class="modal fade" id="editHostsModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="editHostModalContent">
                <div class="modal-header border-0">
                    <div class="p-2 w-100 d-flex justify-content-around align-items-center lknwrfpwe">
                        <h5 id="editHostEmail">host@email.com</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ms-3">
                    <div class="">
                        <div class="w-100 d-flex justify-content-between">
                            <h3>Show on the Event Page</h3>
                            <span class="form-check form-switch">
                                <input class="form-check-input py-2" type="checkbox" id="editShowHostOnEventlToggle"
                                    name="edit_show_host_on_event">
                            </span>
                        </div>
                        <p class="fs-6">Help them set up their Goc profile so they show up nicely on the event page.
                        </p>
                        <div class="has-icon ">
                            <div class="d-flex flex-column mt-2 ">
                                <h4>Access Control Role</h4>
                                <div class="row p-w">
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3 selected" onclick="selectCard()">
                                            <input type="radio" name="edit_p_role" value="manager">
                                            <h5 class="card-title">Manager</h5>
                                            <p class="card-text">Full manage access to the event</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard()">
                                            <input type="radio" name="edit_p_role" value="checkinonly">
                                            <h5 class="card-title">CheckIn Only</h5>
                                            <p class="card-text">Check in guests and view guest list</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard()">
                                            <input type="radio" name="edit_p_role" value="non-manager">
                                            <h5 class="card-title">Non-Manager</h5>
                                            <p class="card-text">No manage event access</p>
                                        </label>
                                    </div>
                                </div>
                                <button id="updateHostInfo" class="checkin-btn fs-6 rounded px-4 py-2 "
                                    data-bs-dismiss="modal">
                                    Submit Host Info
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    {{-- start invite guests modal --}}
    <div class="modal fade" id="inviteGuestsModal" tabindex="-1" aria-labelledby="uploadImageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="max-width: 800px;">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">


                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="http://127.0.0.1:8000/assets-frontend/img/add-host-user-icon.svg" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="modal-title mb-0" id="uploadImageModalLabel">Invite Guest</h2>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-1">
                    <p>You can send a email invitation to your guests through this feature.
                    </p>
                    <div class="event-details-modal rounded shadow border p-3 mb-4">
                        <h3 class="mb-3">Event Details</h3>

                        <h4 class="text-muted mb-2">Event Name: <span
                                class="w-500 fs-13 text-dark ms-2">{{ $eventDetails->event_title }}</span></h4>
                        <h4 class="text-muted mb-2">Event Type: <span
                                class="common-pills ms-2">{{ $eventDetails->event_location_type }}</span>
                        </h4>
                        @if ($eventDetails->target_audience)
                            <h4 class="text-muted ">Participant Type:
                                @php
                                    $targetAudience = explode(',', $eventDetails->target_audience);
                                @endphp
                                @forelse ($targetAudience as $ta)
                                    <span class="common-pills2 bg-transparent text-capitalize">{{ $ta }}</span>
                                @empty
                                @endforelse
                            </h4>
                        @else
                            <h4 class="text-muted ">Participant Type:
                                <span class="common-pills2 bg-transparent text-capitalize">Open For All</span>
                            </h4>
                        @endif
                        @if ($eventDetails->event_location_type == 'physical')
                            <h4 class="text-muted mb-2">Location: <span
                                    class="w-500 fs-13 text-dark ms-2">{{ implode(', ', $addressParts) }}</span></h4>
                        @else
                            <h4 class="text-muted mb-2">Link: <span
                                    class="w-500 fs-13 text-dark ms-2">{{ $eventDetails->event_virtual_link }}</span>
                            </h4>
                        @endif

                        <h4 class="text-muted ">Registration Charges: <span
                                class="   ms-2   fs-13 w-500 text-dark price-tag">{{ $eventDetails->event_payment }}{{ $eventDetails->event_payment != 'Free' ? '/-' : null }}</span>
                        </h4>

                    </div>
                    <div id="defaultImagesCategoryWrapper" class="">
                        <!-- Category Tabs -->
                        <div class="">
                            <ul class="nav nav-css  nav-pills me-3 wd-25" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">
                                <li class="nav-item">

                                    <button class="nav-link active" id="enter-email-tab" data-bs-toggle="pill"
                                        data-bs-target="#enter_email" type="button" role="tab"
                                        aria-controls="enter_email" aria-selected="true">Enter Email Id's</button>
                                </li>
                                <li class="nav-item">

                                    <button class="nav-link" id="suggestions-tab" data-bs-toggle="pill"
                                        data-bs-target="#suggestions" type="button" role="tab"
                                        aria-controls="suggestions" aria-selected="false">Suggestions</button>
                                </li>
                                <!-- Add more categories as needed -->
                            </ul>

                            <div class="tab-content w-100 rounded shadow border p-3" id="v-pills-tabContent">
                                <div class="tab-pane fade show active" id="enter_email" role="tabpanel"
                                    aria-labelledby="enter-email-tab">
                                    <div class="row">
                                        {{-- enter email designs --}}
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="form-group has-icon" style="width: 75%;">
                                                <input type="text" name="enteredEmail" id="inviteEmailInput"
                                                    class="form-control" placeholder="Enter Email">
                                                <i
                                                    class="fa fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
                                            </div>
                                            <button id="addEmail" class="product-cart-btn fs-6 rounded py-3"><i
                                                    class="fa fa-plus"></i>
                                                Add</button>
                                        </div>
                                        {{-- this div will be updated with the list --}}
                                        <div id="dynamicContainer">

                                        </div>

                                        <div class="w-100 d-flex justify-content-end mt-4">
                                            <button id="sendInvites" class="default-btn fs-6 rounded px-4 py-3">
                                                Send Invitations
                                            </button>
                                        </div>

                                    </div>
                                </div>
                                <div class="tab-pane fade" id="suggestions" role="tabpanel"
                                    aria-labelledby="suggestions-tab">
                                    <div class="row">
                                        This feature is coming soon...
                                        <!-- Add more images for event_abc_banner -->
                                    </div>
                                </div>
                                <!-- Add more categories as needed -->
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="is_default_banner" value="true" id="is_default_banner">
                <input type="hidden" name="differentiate_slug" value="" id="differentiate_slug">
                <input type="hidden" name="event_banner_folder" value="event_default_banners" id="event_banner_folder">
                <input type="hidden" name="is_initial_banner" value="true" id="is_initial_banner">
            </div>
        </div>
    </div>
    {{-- End invite guests modal --}}

    {{-- confirm checkin modal  --}}
    {{-- <div class="modal" id="confirmCheckinModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 d-flex gap-2 justify-content-start align-items-center">
                    <div class="d-flex justify-content-start align-items-center gap-3\F">

                        <div class="rounded-circle" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" height="50"
                                width="50" alt="title icon" style="border-radius: 50%">
                        </div>
                        <h2 id="modalUserTitle">Confirm Checkin</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Registered</p>
                        <p class="fs-6" id="registeredTime"></p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCheckInGuest" class="checkin-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: #3CBD2C;border:none;outline:none;">
                        CheckIn Guest
                    </button>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="modal" id="undoCheckinModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 d-flex gap-2 justify-content-start align-items-center">
                    <!-- Removes the top border line -->
                    <div class="rounded-circle" style="background-color: #F7DDDE;">
                        <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" height="50" width="50"
                            alt="title icon" style="border-radius: 50%">
                    </div>
                    <h2 id="undoUserTitle"></h2>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Registered</p>
                        <p class="fs-6" id="undoRegisteredTime"></p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="undoCheckInGuest" class="checkin-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: #939597;border:none;outline:none;">
                        Undo CheckIn
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="modal" id="ApproveModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Approve</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Ready to add yourself as one of the hosts for this event? This action is irreversible. The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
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
    </div> --}}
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
    <div class="modal" id="RejectModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Reject</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Are you sure you want to reject this registration? This action is irreversible.
                            The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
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
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <!-- filepond js -->
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>

    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}

    {{-- checkin user --}}
    {{-- <script>
        $('.approveModal').on('click', function() {
            $('#ApproveModal').modal('show');
        }); --}}
    </script>
    <script>
        $(document).on('click', '.ConfirmCheckinModal', function() {
            $('#confirmCheckinModal').modal('show');
        });
    </script>
    <script>
        $('.rejectModal').on('click', function() {
            $('#RejectModal').modal('show');
        });
    </script>
    <script>
        var participantId = null;
        $(document).on('click', '.userForCheckin', function() {
            const userTitle = $(this).data('user-title'); // Get the title from the data attribute
            const userRegisteredAt = $(this).data('created-at'); // Get the registration time
            $('#modalUserTitle').text(userTitle); // Set the title in the <h2> element
            $('#undoUserTitle').text(userTitle); // Set the title in the <h2> element undo modal
            $('#registeredTime').text(userRegisteredAt); // Set the registration time
            $('#undoRegisteredTime').text(userRegisteredAt); // Set the registration time
            participantId = $(this).data('user-id');
            const checkedInStatus = $(this).data('checked-in')

        });
        $('#confirmCheckInGuest').on('click', function() {
            changeCheckinStatus();
        });
        $('#undoCheckInGuest').on('click', function() {
            changeCheckinStatus();
        });

        function changeCheckinStatus() {
            // Get the event ID dynamically
            const eventId = {{ $eventDetails->event_id }}; // Ensure this is being set correctly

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
                    $('#manage-event-registrations').html(response.manageEventAllRegistrationsHtml);
                    $('#Registrations').html(response.allRegistrationsHtml);
                    $('#approved-registrations').html(response.approvedRegistrationsHtml);
                    $('#Participants').html(response.participantsHtml);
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
        function openTab(tabId, btnId) {
            // Hide all tab content
            $('.page-tab-content').removeClass('active');

            // Remove 'active' class from all tab buttons
            $('.page-tab-buttons div').removeClass('active');

            // Show the selected tab content and highlight the selected button
            $(`#${tabId}`).addClass('active');
            $(`#${btnId}`).addClass('active');
        }

        // Default to "Overview" tab on page load
        $(document).ready(function() {
            openTab('overview', 'tab1-btn');
        });
    </script>




    {{-- Start Invite Guests Functionality --}}
    <script>
        var enteredEmails = [];
        $('#inviteGuestBtn, #inviteGuests1').on('click', function() {
            $('#inviteGuestsModal').modal('show')
        })
        $('#addEmail').on('click', function() {
            const entEmail = $('#inviteEmailInput').val();
            // Regular expression to validate the email format
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            // Check if the entered email matches the pattern
            if (emailPattern.test(entEmail)) {
                const username = entEmail.split('@')[0];
                $('#inviteEmailInput').val('');
                enteredEmails.push({
                    'email': entEmail,
                    'name': username,
                    'invited': false,
                }); // Add the valid email to the array
                renderEnteredEmails(); // Render the entered emails
            } else {
                Snackbar.show({
                    text: "Please enter a valid email address.",
                    pos: 'bottom-center'
                }); // Alert if the email is invalid
            }
        })

        function renderEnteredEmails() {
            const eventId = {{ $eventDetails->event_id }}
            $.ajax({
                url: "{{ route('update_invite_status') }}", // Your backend route
                method: 'POST',
                data: {
                    eventId: eventId,
                    invites: enteredEmails,
                    _token: '{{ csrf_token() }}' // CSRF token for security
                },
                success: function(response) {
                    console.log(response); // Handle the response from the backend
                    enteredEmails = response;
                    const targetContainer = $("#dynamicContainer")
                    targetContainer.empty()
                    enteredEmails.forEach(item => {
                        const enteredEmailHTML = `
                                <div class="w-100 d-flex justify-content-between rounded px-2 py-1 shadow align-items-center mt-2" data-email="${item.email}">
                                <div class="d-flex gap-4 align-items-center">
                                    <p class="mb-0 d-flex align-items-center justify-content-center rounded-circle" style="width: 30px;height: 30px;background-color: #DCDDDD;color: #949696;text-align: center;font-size: 20px;font-weight: bold;">${item.email.charAt(0)}</p>
                                    <p class="p-0 m-0 fs-6" style="font-weight: 400;height:40px;text-align:center;line-height:40px;">${item.email}</p>
                                </div>
                                <div class="">
                                    ${item.invited ? 
                                        `<button class="rounded" style="color:#FF5733;background-color:#F8D7DA;outline:none;border:none">Invited</button>` : 
                                        `<button class="rounded" style="color:#3CBD2C;background-color:#E3F4E1;outline:none;border:none">Invite</button>`
                                    }
                                    <p>${item.invited ? 'Invite will not be sent to this email' : ''}</p>
                                </div>
                            </div>
                        `;
                        targetContainer.append(enteredEmailHTML);
                    });
                },
                error: function(xhr) {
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
                    console.error(xhr.responseText); // Handle any errors
                }
            });
        }
        $('#sendInvites').on('click', function() {
            if (enteredEmails.length) {
                const eventId = {{ $eventDetails->event_id }}
                $('#sendInvites').attr('disabled', true);
                $.ajax({
                    url: `{{ route('add_invite_emails') }}`, // endpoint for adding  the event eventHost
                    type: 'POST',
                    data: {
                        eventId: eventId,
                        emailArray: enteredEmails,
                        _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                    },
                    success: function(response) {
                        $('#sendInvites').attr('disabled', false);
                        $('#confirmCancellationModal').modal('hide'); // Close the modal
                        new Notify({
                            status: 'success',
                            title: 'Invites Sent',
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
                        setInterval(() => {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr, status, error) {
                        $('#sendInvites').attr('disabled', false);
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
        })

        // push the imported data into an array

        $(document).ready(function() {
            $('#csvFileInput').on('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        const text = e.target.result;
                        const dataArray = parseCSV(text);
                        enteredEmails = dataArray; // Log the array of objects to the console
                        renderEnteredEmails()
                    };

                    reader.readAsText(file);
                }
            });

            // Function to parse CSV content
            function parseCSV(text) {
                const rows = text.trim().split('\n');
                const headers = rows[0].split(',');

                const dataArray = [];
                rows.slice(1).forEach(row => {
                    const values = row.split(',');
                    const rowData = {
                        'email': $.trim(values[headers.indexOf('Email')]),
                        'name': $.trim(values[headers.indexOf('Name')]),
                        'invited': false
                    };
                    dataArray.push(rowData);
                });
                return dataArray;
            }
        });
    </script>

    {{-- End Invite Guests Functionality --}}


    {{-- start edit host funtionality --}}
    <script>
        $(document).ready(function() {
            var selectedHostId;
            $('.edit-host-btn').on('click', function() {
                $('#editHostsModal').modal('show');

                selectedHostId = $(this).data('p-user-id')
                const hostEmail = $(this).data('p-email');
                const hostRole = $(this).data('p-role'); // Corrected `.data` method here
                const hostShowOnEvent = $(this).data('show-on-event-page');


                // Set the email text
                $('#editHostEmail').text(hostEmail);

                // Check the radio button based on hostRole
                const selectedRadio = $(`input[name="edit_p_role"][value="${hostRole}"]`);
                selectedRadio.prop('checked', true);

                // Remove the 'selected' class from all cards and add it to the selected one
                $('.card-radio').removeClass('selected');
                selectedRadio.closest('.card-radio').addClass('selected');
                hostShowOnEvent ? $('input[name="edit_show_host_on_event"]').prop('checked', true) : $(
                    'input[name="edit_show_host_on_event"]').prop('checked', false);
            });

            $('#updateHostInfo').on('click', function() {
                const selectedRole = $('input[name="edit_p_role"]:checked').val();
                const isShowCheckboxChecked = $('#editShowHostOnEventlToggle').is(':checked');
                const eventId = {{ $eventDetails->event_id }}; // Ensure this is being set correctly
                const p_role = selectedRole;
                $.ajax({
                    url: `{{ route('add_event_host') }}`, // endpoint for adding  the event eventHost
                    type: 'POST',
                    data: {
                        showHostOnEvent: isShowCheckboxChecked, // Pass the show host on event toggle value
                        userId: selectedHostId, // Pass the userId
                        p_role: p_role, // Pass the selected role
                        eventId: eventId, // Pass the event ID
                        _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            $('#confirmCancellationModal').modal('hide'); // Close the modal
                            new Notify({
                                status: 'success',
                                title: 'Host Updated',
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
                            setInterval(() => {
                                location.reload();
                            }, 1000);
                        } else {
                            new Notify({
                                status: 'success',
                                title: 'Already Invited',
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
                        }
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
            })
        });
    </script>

    {{-- end edit host functionality --}}


    {{-- select Host Role in modal design --}}
    <script>
        function selectCard(card) {
            // Remove 'selected' class from all cards
            const cards = document.querySelectorAll('.card-radio');
            cards.forEach(function(item) {
                item.classList.remove('selected');
            });

            // Add 'selected' class to the clicked card
            card.classList.add('selected');

            // Check the radio input
            const radioInput = card.querySelector('input[type="radio"]');
            if (radioInput) {
                radioInput.checked = true;
            }
        }
    </script>
    <script>
        // Start add hosts functionality 
        $('.addHosts').on('click', function() {
            var ShowModal = new bootstrap.Modal(document.getElementById('addHostsModal'), {
                keyboard: false
            });
            // $('#addHostsModal').modal('show');
            ShowModal.show();
        })
        $('#shareEventModalBtn').on('click', function() {
            $('#shareEventModal').modal('show');
        })


        function searchParticipant(query) {
            if (query.trim() == "") {
                const participantsListContainer = $('#participantsListingContainer'); // Select the modal footer
                participantsListContainer.empty(); // Clear existing content
                return
            }
            const eventid = {{ $eventDetails->event_id }}
            // Make the fetch request with appropriate headers
            fetch(`/event-participant-search?query=${encodeURIComponent(query)}&eventId=${eventid}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // Indicates an AJAX request
                        'Content-Type': 'application/json'
                    },
                })
                .then(response => {
                    // Check if the response is OK
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    renderParticipants(data)
                })
                .catch(error => {
                    console.error('Error fetching events:', error);
                    alert('An error occurred while fetching events. Please try again later.');
                });
        }


        function renderParticipants(participants) {
            const participantsListContainer = $('#participantsListingContainer'); // Select the modal footer
            participantsListContainer.empty(); // Clear existing content
            if (participants.length) {
                participants.forEach(item => {
                    const participantHTML = `
                <div class="${item.is_host?"hostAlreadyExists":"addHostParticipant"} w-100 d-flex justify-content-between rounded px-2 py-3 shadow align-items-center mt-2" data-user-id="${item.u_id}">
                    <div class="d-flex gap-2 align-items-center">
                        <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" alt="user icon" height="20"
                             width="20" style="border-radius: 50%">
                        <p class="p-0 m-0" style="font-weight: 400">${item.first_name}</p>
                        <p class="p-0 m-0">${item.email}</p>
                    </div>
                </div>
            `;
                    participantsListContainer.append(participantHTML); // Append each participant to the footer
                });
            } else {
                const participantHTML = `<div class="w-100">
                    No User  found......
                </div>`;
                participantsListContainer.append(participantHTML)
            }
        }
        $(document).on('click', '.hostAlreadyExists', function() {
            Snackbar.show({
                text: "Already a host for this event",
                pos: 'bottom-center'
            });
        });
        //this variable will use to store the user info onselection
        var userId;

        $(document).on('click', '.addHostParticipant', function() {
            userId = $(this).data('user-id');
            const addHostModalContent = $('#addHostModalContent');
            addHostModalContent.empty();
            const participantHTML = `
                
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="p-2 w-100 d-flex justify-content-between align-items-center"
                        >
                       
                       

                     <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/add-host-user-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Host Settings</h2>
                     </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        
                    </div>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-conttent-start align-items-center gap-2">
                        <h3 class="mb-0">
                            Host:
                        </h3>
                         <h5 class="mb-0">sawan@gmail.com</h5>
                    </div>
                    <div class="mt-3">
                         <div class="round shadow px-2 py-3 mb-3">
                        <div class="w-100 d-flex justify-content-between">
                            <h3>Show on the Event Page</h3>
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <p class="w-500 mb-0 fs-13">Yes</p>
                            <span class="form-check form-switch">
                                <input class="form-check-input"  type="checkbox"
                                    id="showHostOnEventlToggle" name="show_host_on_event">
                            </span>
                            <p class="w-500 mb-0 fs-13">No</p>
                            </div>
                        </div>
                        <p class="fs-6 mt-2">Help them set up their Goc profile so they show up nicely on the event page.
                        </p>
                        </div>
                        <div class="has-icon round shadow px-2 py-3">
                            <div class="d-flex flex-column mt-2 ">
                                <h4>Access Control Role</h4>
                                <div class="row p-w">
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard(this)">
                                            <input type="radio" name="p_role" value="manager">
                                            <h5 class="card-title">Manager</h5>
                                            <p class="card-text">Full manage access to the event</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard(this)">
                                            <input type="radio" name="p_role" value="checkinonly">
                                            <h5 class="card-title">CheckIn Only</h5>
                                            <p class="card-text">Check in guests and view guest list</p>
                                        </label>
                                    </div>
                                    <div class="row">
                                        <label class="card card-radio p-3 mb-3" onclick="selectCard(this)">
                                            <input type="radio" name="p_role" value="non-manager">
                                            <h5 class="card-title">Non-Manager</h5>
                                            <p class="card-text">No manage event access</p>
                                        </label>
                                    </div>
                                </div>
                                <button id="saveHostInfo" class="default-btn width-190 float-end mt-3" data-bs-dismiss="modal">
                                    Update Host Info
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            
            `;
            addHostModalContent.append(participantHTML)
        });

        // Back to search user for host 

        $(document).on('click', '#backtoSearchHost', function() {
            const addHostModalContent = $('#addHostModalContent');
            addHostModalContent.empty();
            const searchHostContent = `
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                        <img src="{{ asset('assets-frontend/img/add-host-user-icon.svg') }}" height="40" width="40"
                            alt="title icon">
                    </div>
                </div>
                <div class="modal-body">
                    <div class="">
                        <h2>Add Host</h2>
                        <p class="fs-6">Add a host to highlight them on the event page or to get help managing the event.
                        </p>
                        <div class="form-group has-icon mt-4">
                            <input type="text" name="searchText" id="searchParticipant" class="form-control"
                                placeholder="Search Events" onkeyup="searchParticipant(this.value)">
                            <i class="fa fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
                        </div>
                    </div>
                </div>
                <div id="participantsListingContainer" class="modal-footer border-0 d-flex justify-content-center">


                </div>
            `
            addHostModalContent.append(searchHostContent)

        });

        // submit host information

        $(document).on('click', '#saveHostInfo', function() {
            // alert(userId)
            // Get the value of the checked radio button
            const selectedRole = $('input[name="p_role"]:checked').val();

            let p_role = "checkinonly"
            // Check if a radio button is selected
            if (selectedRole) {
                p_role = selectedRole;
            }
            // Check if the checkbox is checked
            const isShowCheckboxChecked = $('#showHostOnEventlToggle').is(':checked');
            const eventId = {{ $eventDetails->event_id }}; // Ensure this is being set correctly

            $.ajax({
                url: `{{ route('add_event_host') }}`, // endpoint for adding  the event eventHost
                type: 'POST',
                data: {
                    showHostOnEvent: isShowCheckboxChecked, // Pass the show host on event toggle value
                    userId: userId, // Pass the userId
                    p_role: p_role, // Pass the selected role
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('#confirmCancellationModal').modal('hide'); // Close the modal
                        new Notify({
                            status: 'success',
                            title: 'Host Added',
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
                        setInterval(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        new Notify({
                            status: 'success',
                            title: 'Already Invited',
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
                    }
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

        })


        // End add hosts functionality 

        // Close Registration functionality
        $('#closeRegistration').on('click', function() {
            $('#confirmCloseRegistrationModal').modal('show');
        });

        $('#confirmCloseRegistration').on('click', function() {
            changeRegistrationStatus()
        });

        function changeRegistrationStatus() {
            // Get the event ID dynamically
            const eventId = {{ $eventDetails->event_id }}; // Ensure this is being set correctly

            $.ajax({
                url: `{{ route('event_registration_close') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $('#confirmCancellationModal').modal('hide'); // Close the modal
                    new Notify({
                        status: 'success',
                        title: 'Registration Closed',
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
                    setInterval(() => {
                        location.reload();
                    }, 1000);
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


        // End Close Registration functionality

        // Cancel Event functionality
        $('#openImageModal').on('click', function() {
            $('#uploadImageModal').modal('show');
        });
        $('#cancelEventButton').on('click', function() {
            $('#confirmCancellationModal').modal('show');
        });
        $('#confirmCancelEvent').on('click', function() {
            // Get the event ID dynamically
            const eventId = {{ $eventDetails->event_id }}; // Ensure this is being set correctly

            $.ajax({
                url: `{{ route('event_cancel') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $('#confirmCancellationModal').modal('hide'); // Close the modal
                    new Notify({
                        status: 'success',
                        title: 'Event Cancelled',
                        text: 'you have successfully cancelled the event',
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
                    setInterval(() => {
                        location.reload();
                    }, 1000);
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
        // End Cancel Event functionality
    </script>
    <script>
        $(document).ready(function() {
            //function below selects image from suggetion 
            function selectImage(imgElement) {
                const imgSrc = $(imgElement).attr('src');
                const imageName = imgSrc.split('/').pop();
                const lastDirName = imgSrc.match(/\/([^\/]+)\/[^\/]+$/)[1];
                $('#event_banner_folder').val(lastDirName);
                // Fetch the image as a Blob
                fetch(imgSrc)
                    .then(response => response.blob())
                    .then(blob => {
                        // Create a new File object using the Blob
                        const file = new File([blob], imageName, {
                            type: blob.type
                        });

                        //make the field value default to differentiate that it's a default suggested photo
                        $('#differentiate_slug').val("suggested_img");
                        // Use FilePond's addFile method to add the selected file
                        pond.addFile(file);

                    })
                    .catch(error => {
                        console.error('Error selecting image:', error);
                    });
            }

            // Attach the click event to images with the class `img-thumbnail`
            $('.img-thumbnail').on('click', function() {
                selectImage(this);
            });
        });
    </script>
    <script>
        FilePond.registerPlugin(
            FilePondPluginFileEncode,
            FilePondPluginFileValidateSize,
            FilePondPluginFileValidateType,
            FilePondPluginImageExifOrientation,
            FilePondPluginImagePreview
        );

        const pond = FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['image/*'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
            onaddfile: (error, file) => {
                if (error) {
                    console.error('Error adding file:', error);
                    return;
                }
                // Access the file name correctly
                const fileName = file.file.name;

                let tempVariable = $('#differentiate_slug').val();
                const isDefaultBanner = tempVariable === "suggested_img" ? true : false;
                const formData = new FormData();
                formData.append('eventId', {{ $eventDetails->event_id }})
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('file', file.file); // Append the file
                formData.append('is_default_banner', isDefaultBanner); // Append additional data
                formData.append('event_banner_folder', $('#event_banner_folder').val());
                // Close the modal
                $('#uploadImageModal').modal('hide');

                // Send file and data via AJAX
                $.ajax({
                    url: "{{ route('update_image') }}", // replace with your route
                    type: "POST",
                    data: formData,
                    processData: false, // prevent jQuery from converting the data
                    contentType: false, // prevent jQuery from setting content type
                    success: function(response) {
                        console.log('File uploaded successfully:', response);
                        // Handle the response if needed

                        // Update the main image preview with the uploaded image
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            $('#eventImagePreview').attr('src', event.target.result);
                            console.log(event.target.result);
                        };
                        reader.readAsDataURL(file.file);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error uploading file:', error);
                    }
                });


            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
                document.getElementById('is_default_banner').value = true; // or false
            }
        });
    </script>
    <script>
        $('.card-radio').on('click', function() {
            $('.card-radio').removeClass('selected'); // Remove 'selected' from all
            $(this).addClass('selected'); // Add 'selected' to the clicked element
        });
    </script>
    <script>
        var BAChartDataValue = [
            15,
            40,
            39,

        ]; /* 개발 연동 데이터 */
        var BAChartDataLabel = [
            'gvuhb',
            'kjwfgwoe',
            'lanflqw',

        ]; /* 개발 연동 데이터 */
        var BAChartJobErrColors = [
            'rgba(26, 176, 169, 1)',
            'rgba(119, 209, 190, 1)',
            'rgba(127, 188, 212, 1)',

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

    {{-- =============================================================== show review and ratings ============================================================ --}}
    <script>
        let rateBox = Array.from(document.querySelectorAll(".rate-box"));
        let globalValue = document.querySelector(".global-value");
        let two = document.querySelector(".two");
        let totalReviews = document.querySelector(".total-reviews");
        // let reviews = {
        //     5: 27,
        //     4: 21,
        //     3: 10,
        //     2: 20,
        //     1: 10,
        // };
        let reviews = {
            @for ($i = 5; $i >= 1; $i--)
                {{ $i }}: {{ $eventRating->where('e_rating', $i)->count() }}{{ $i > 1 ? ',' : '' }}
            @endfor
        };
        updateValues();

        function updateValues() {
            rateBox.forEach((box) => {
                let valueBox = rateBox[rateBox.indexOf(box)].querySelector(".value");
                let countBox = rateBox[rateBox.indexOf(box)].querySelector(".count");
                let progress = rateBox[rateBox.indexOf(box)].querySelector(".progress");
                console.log(typeof reviews[valueBox.innerHTML]);
                countBox.innerHTML = nFormat(reviews[valueBox.innerHTML]);

                let progressValue = Math.round(
                    (reviews[valueBox.innerHTML] / getTotal(reviews)) * 100
                );
                progress.style.width = `${progressValue}%`;
            });
            totalReviews.innerHTML = getTotal(reviews);
            finalRating();
        }

        function getTotal(reviews) {
            return Object.values(reviews).reduce((a, b) => a + b);
        }

        document.querySelectorAll(".value").forEach((element) => {
            element.addEventListener("click", () => {
                let target = element.innerHTML;
                reviews[target] += 1;
                updateValues();
            });
        });

        function finalRating() {
            let final = Object.entries(reviews)
                .map((val) => val[0] * val[1])
                .reduce((a, b) => a + b);
            // console.log(typeof parseFloat(final / getTotal(reviews)).toFixed(1));
            let ratingValue = nFormat(parseFloat(final / getTotal(reviews)).toFixed(1));
            globalValue.innerHTML = ratingValue;
            two.style.background = `linear-gradient(to right,rgb(218, 165, 32) ${
                (ratingValue / 5) * 100
                }%, transparent 0%)`;
        }

        function nFormat(number) {
            if (number >= 1000 && number < 1000000) {
                return `${number.toString().slice(0, -3)}k`;
            } else if (number >= 1000000 && number < 1000000000) {
                return `${number.toString().slice(0, -6)}m`;
            } else if (number >= 1000000000) {
                return `${number.toString().slice(0, -9)}md`;
            } else if (number === "NaN") {
                return `0.0`;
            } else {
                return number;
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            // Hide all reviews except the first 3
            $(".single-event-comment").hide().slice(0, 3).show();

            $("#ViewMoreReview").click(function() {
                $(".single-event-comment").show(); // Show all reviews
                $(this).hide(); // Hide the button after clicking
            });
        });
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
                    $('#manage-event-registrations').html(response.manageEventAllRegistrationsHtml);
                    $('#Registrations').html(response.allRegistrationsHtml);
                    $('#approved-registrations').html(response.approvedRegistrationsHtml);
                    $('#Participants').html(response.participantsHtml);
                    if (response.status == "Approved") {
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
        $(document).ready(function() {
            $('#customSwitchsizemd').on('change', function() {
                let isChecked = $(this).is(':checked') ? 'on' : 'off';
                let eventId = $(this).data('event-id');

                $.ajax({
                    url: "{{ route('event_approval_toggle') }}",
                    type: "PUT",
                    data: {
                        eventId: eventId,
                        is_approval_required: isChecked,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        new Notify({
                            status: 'success',
                            title: 'Approval Update',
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
                    },
                    error: function(xhr) {
                        new Notify({
                            status: 'error',
                            title: 'Approval Update',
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
                    }
                });
            });
        });
    </script>
    <script>
        document.getElementById('openRegistrationsTab').addEventListener('click', function() {
            let tabElement = document.getElementById('registrations-tab');
            if (tabElement) {
                let tab = new bootstrap.Tab(tabElement);
                tab.show(); // Manually show the tab
            }
        });
        document.getElementById('openParticipantsTab').addEventListener('click', function() {
            let tabElement = document.getElementById('participants-tab');
            if (tabElement) {
                let tab = new bootstrap.Tab(tabElement);
                tab.show(); // Manually show the tab
            }
        });
    </script>
    <script>
        $(document).on('click', '#loadMoreBtn', function() {
            let btn = $(this);
            let offset = parseInt(btn.attr('data-offset'));
            let total = parseInt(btn.attr('data-total'));
            // let eventId = '{{ Crypt::encryptString($eventDetails->id) }}'; // Pass encrypted eventId
            let eventId = $(this).data('event-id');
            let limit = 1;
            console.log(eventId);
            btn.prop('disabled', true).text('Loading...');

            $.ajax({
                url: '{{ route('event_load_more_participants') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    event_id: eventId,
                    offset: offset,
                    limit: limit
                },
                success: function(response) {
                    // $('#Registrations tbody').html('');
                    // $('#Registrations tbody').append(response.html);
                    $('#Registrations tbody').append(response.html);
                    // let newOffset = offset + 1;
                    // btn.attr('data-offset', newOffset).text('Load More').prop('disabled', false);
                    let newOffset = offset + limit;
                    btn.attr('data-offset', newOffset).text('Load More').prop('disabled', false);
                    if (newOffset >= total) {
                        btn.hide(); // All data loaded
                    }
                }
            });
        });
    </script>
    {{-- approved registrations load more button --}}
    <script>
        $(document).on('click', '#loadMoreBtnApproved', function() {
            let btn = $(this);
            let offset = parseInt(btn.attr('data-offset'));
            let total = parseInt(btn.attr('data-total'));
            // let eventId = '{{ Crypt::encryptString($eventDetails->id) }}'; // Pass encrypted eventId
            let eventId = $(this).data('event-id');
            let limit = 1;
            console.log(eventId);
            btn.prop('disabled', true).text('Loading...');

            $.ajax({
                url: '{{ route('event_load_more_participants') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    event_id: eventId,
                    offset: offset,
                    limit: limit,
                    filter: 'Approved'
                },
                success: function(response) {
                    $('#approvedRegistrations').append(response.html);
                    let newOffset = offset + limit;
                    btn.attr('data-offset', newOffset).text('Load More').prop('disabled', false);
                    if (newOffset >= total) {
                        btn.hide(); // All data loaded
                    }
                }
            });
        });
    </script>
    {{-- participants load more button --}}
    <script>
        $(document).on('click', '#loadMoreBtnParticipants', function() {
            let btn = $(this);
            let offset = parseInt(btn.attr('data-offset'));
            let total = parseInt(btn.attr('data-total'));
            // let eventId = '{{ Crypt::encryptString($eventDetails->id) }}'; // Pass encrypted eventId
            let eventId = $(this).data('event-id');
            let limit = 1;
            console.log(eventId);
            btn.prop('disabled', true).text('Loading...');

            $.ajax({
                url: '{{ route('event_load_more_participants') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    event_id: eventId,
                    offset: offset,
                    limit: limit,
                    filter: 'Participants'
                },
                success: function(response) {
                    $('#participantsTable').append(response.html);
                    let newOffset = offset + limit;
                    btn.attr('data-offset', newOffset).text('Load More').prop('disabled', false);
                    if (newOffset >= total) {
                        btn.hide(); // All data loaded
                    }
                }
            });
        });
    </script>
@endsection
