@extends('frontend.layout.master_layout_user')
@php
    use Carbon\Carbon;
    $eventStartTime = \Carbon\Carbon::parse($participationDetails->event->event_start_timing);
    $eventEndTime = \Carbon\Carbon::parse($participationDetails->event->event_end_timing);
    // dd($eventStartTime);
    // dd(\Carbon\Carbon::now());
    // Get the date part of the event start time (YYYY-MM-DD)
    $eventDate = $eventStartTime->toDateString();
    $currentTime = \Carbon\Carbon::now();
    $formattedDate = $eventStartTime->format('l, F j'); // This will format the date as "Saturday, October 19"
    $formattedStartTime = $eventStartTime->format('g:i A'); // "2:50 PM" 12 hour format
    $formattedEndTime = $eventEndTime->format('g:i A'); // "2:50 PM" 12 hour format
    $totalEventDuration = $eventStartTime->diff($eventEndTime);
    $totalDurationFormatted = $totalEventDuration->format('%H');
@endphp
@section('main-content')
    <style>
        .container-status {
            .card {
                z-index: 0;
                background: transparent;
                /* padding-bottom: 20px;
                                                                                                                                                                                                margin-top: 90px;
                                                                                                                                                                                                margin-bottom: 90px;
                                                                                                                                                                                                border-radius: 10px; */
            }

            .top {
                padding-top: 40px;
                padding-left: 13% !important;
                padding-right: 13% !important;
            }

            /*Icon progressbar*/
            #progressbar {
                margin-bottom: 30px;
                overflow: hidden;
                color: #455A64;
                padding-left: 0px;
                margin-top: 30px;
            }

            #progressbar li {
                list-style-type: none;
                font-size: 13px;
                width: 25%;
                float: left;
                position: relative;
                font-weight: 400;
            }

            #progressbar .step0:before {
                font-family: FontAwesome;
                content: "\f10c";
                color: #fff;
            }

            #progressbar li:before {
                width: 25px;
                height: 25px;
                line-height: 25px;
                display: block;
                font-size: 12px;
                background: #C5CAE9;
                border-radius: 50%;
                margin: auto;
                padding: 0px;
            }

            /*ProgressBar connectors*/
            #progressbar li:after {
                content: '';
                width: 100%;
                height: 5px;
                background: #C5CAE9;
                position: absolute;
                left: 0;
                top: 11px;
                z-index: -1;

            }

            #progressbar li:last-child:after {
                border-top-right-radius: 10px;
                border-bottom-right-radius: 10px;
                position: absolute;
                left: -50%;
            }

            #progressbar li:nth-child(2):after,
            #progressbar li:nth-child(3):after {
                left: -50%;
            }

            #progressbar li:first-child:after {
                border-top-left-radius: 10px;
                border-bottom-left-radius: 10px;
                position: absolute;
                left: 50%;
            }

            #progressbar li:last-child:after {
                border-top-right-radius: 10px;
                border-bottom-right-radius: 10px;
            }

            #progressbar li:first-child:after {
                border-top-left-radius: 10px;
                border-bottom-left-radius: 10px;
            }

            /*Color number of the step and the connector before it*/
            #progressbar li.active:before,
            #progressbar li.active:after {
                background: #651FFF;
            }

            #progressbar li.active:before {
                font-family: FontAwesome;
                content: "\f00c";
            }

            .icon {
                width: 60px;
                height: 60px;
                margin-right: 15px;
            }

            .icon-content {
                padding-bottom: 20px;
            }

            @media screen and (max-width: 992px) {
                .icon-content {
                    width: 50%;
                }
            }
        }
    </style>
    <div class="d-flex align-items-center justify-content-between  mb-3">
        <h1 class="mb-0">Participation Details
        </h1>
        <div class=" ps-0">
            <div class="page-info-rank  ">
                <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                <a class=" text-decoration-none" href="#">Participation Details
                </a>

            </div>
        </div>
    </div>

    <div class="" id="Dashboard" role="tabpanel" aria-labelledby="upcoming-tab">
        <div class="d-flex flex-column flex-wrap mt-1">
            <div class="row mt-3 py-4 ps-2 rounded " style="background-color: #F4F5F6">
                <div class="col-md-12 col-xl-6">
                    {{-- left card top div  --}}
                    <div class="rounded shadow border">
                        <div class="d-flex justify-content-between  p-2 pb-0 gap-2 manage-event-detail-card">
                            {{-- small card  --}}
                            <div class="d-flex flex-column m-event-card-img">
                                <div class="" style=" height:220px;">
                                    @if ($participationDetails->event->is_default_banner)
                                        <img src="{{ asset('assets/event_images') }}/{{ $participationDetails->event->event_banner_folder }}/{{ $participationDetails->event->event_banner }}"
                                            alt="..." class="rounded w-100 shadow-lg h-100">
                                    @else
                                        <img src="{{ asset('assets/event_images/event_custom_banners') }}/{{ $participationDetails->event->event_banner }}"
                                            alt="..." class="rounded w-100 shadow-lg h-100">
                                    @endif
                                </div>
                            </div>
                            {{-- Mini Card right container --}}
                            <div class="d-flex flex-column px-2 pt-2 m-event-card-desc">
                                {{-- <h3 class="mb-2">{{ $participationDetails->event->event_title }}</h3> --}}
                                <h3 class="mb-2 ">{{ $participationDetails->event->event_title }}</h3>
                                <div class="d-flex align-items-center gap-3 mb-2">

                                    @if ($participationDetails->event->target_audience)
                                        <div class="flex-grow-1 text-truncate">
                                            <div class="title fw-bold text-truncate">Target Participants :
                                            </div>
                                            @php
                                                $targetAudience = explode(
                                                    ',',
                                                    $participationDetails->event->target_audience,
                                                );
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
                                            {{ $participationDetails->event->event_payment != 'Free' ? '₹' : null }}{{ $participationDetails->event->event_payment }}{{ $participationDetails->event->event_payment != 'Free' ? ' /-' : null }}
                                        </span>
                                        {{-- <p class="text-btn cursor-pointer fs-12 px-1 border-1btn">Change</p> --}}
                                    </div>
                                    <div class="card-body pb-2">
                                        <div class="form-check form-switch form-switch-md form-check-right w-100 d-flex justify-content-between align-items-center gap-2 ps-0"
                                            dir="ltr">
                                            <h5>
                                                @if ($participationDetails->is_checkedin)
                                                    CheckedIn
                                                @else
                                                    @if ($participationDetails->event->is_approval_required)
                                                        @if ($participationDetails->p_approval_status == 'Approved')
                                                            Approved
                                                        @else
                                                            Approval {{ $participationDetails->p_approval_status }}
                                                        @endif
                                                    @else
                                                        Approval Not Required
                                                    @endif
                                                @endif
                                            </h5>
                                            {{-- <div class="d-flex align-items-center gap-2">
                                                    <p class="mb-0 fs-13 w-500">Yes</p>
                                                    <input type="checkbox" class="form-check-input ms-0 float-none mt-0"
                                                        id="customSwitchsizemd">
                                                    <p class="mb-0 fs-13 w-500">No</p>
                                                </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between p-2 gap-2">
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mt-2 pb-1">Hosted By</h6>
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
                <div class="col-md-12 col-xl-6 rounded p-4 pb-0 d-flex justify-content-between flex-column ">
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
                                    {{ $participationDetails->event->event_location_type == 'physical' ? 'In-Person' : 'Virtual' }}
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
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5">
                                        <path
                                            d="M2 6.854C2 11.02 7.04 15 8 15s6-3.98 6-8.146C14 3.621 11.314 1 8 1S2 3.62 2 6.854">
                                        </path>
                                        <path d="M9.5 6.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"></path>
                                    </g>
                                </svg>
                            </div>
                            <div class="flex-grow-1 text-truncate">
                                <div class="title fw-bold text-truncate">Address</div>
                                @if ($participationDetails->event->event_location_type == 'physical')
                                    @php
                                        $addressParts = array_filter([
                                            $participationDetails->event->event_address,
                                            $participationDetails->event->event_city,
                                            $participationDetails->event->event_pincode,
                                        ]);
                                    @endphp
                                    <div class="desc text-muted text-truncate">
                                        {{ implode(', ', $addressParts) }}
                                    </div>
                                @else
                                    <a href="{{ $participationDetails->event->virtual_event_link }}"
                                        class="desc text-muted text-truncate" target="_blank"
                                        class="desc text-muted text-truncate">{{ $participationDetails->event->virtual_event_link }}</a>
                                @endif
                            </div>
                        </div>
                        <h3 class="mb-0 mt-3">Event Status</h3>

                        <div class=" w-100 my-3">
                            <div class="container-status px-1 px-md-4  mx-auto">
                                <div class="card border-0">

                                    <!-- Add class 'active' to progress -->
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-12">
                                            <ul id="progressbar" class="text-center">
                                                <li class="active step0"><span class="mt-2"> Order Processed</span></li>
                                                <li class="active step0"><span class="mt-2"> Order Shipped </span></li>
                                                <li class=" step0"><span class="mt-2"> Order En Route </span></li>
                                                <li class=" step0"><span class="mt-2"> Order Arrived </span></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- <div class="row justify-content-between top">
                                                                                                                                                                                                                        <div class="row d-flex icon-content">
                                                                                                                                                                                                                            
                                                                                                                                                                                                                            <div class="d-flex flex-column">
                                                                                                                                                                                                                                <p class="font-weight-bold">Order<br>Processed</p>
                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                        <div class="row d-flex icon-content">
                                                                                                                                                                                                                            
                                                                                                                                                                                                                            <div class="d-flex flex-column">
                                                                                                                                                                                                                                <p class="font-weight-bold">Order<br>Shipped</p>
                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                        <div class="row d-flex icon-content">
                                                                                                                                                                                                                            
                                                                                                                                                                                                                            <div class="d-flex flex-column">
                                                                                                                                                                                                                                <p class="font-weight-bold">Order<br>En Route</p>
                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                        <div class="row d-flex icon-content">
                                                                                                                                                                                                                            
                                                                                                                                                                                                                            <div class="d-flex flex-column">
                                                                                                                                                                                                                                <p class="font-weight-bold">Order<br>Arrived</p>
                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                    </div> -->
                                </div>
                            </div>
                        </div>
                        @if ($eventStartTime < \Carbon\Carbon::now())
                            @if (!$participationDetails->is_checkedin)
                                @if ($participationDetails->event->is_approval_required)
                                    @if ($participationDetails->p_approval_status == 'Approved')
                                        <div class="d-flex align-items-center gap-3 mt-3">
                                            <div
                                                class="icon-container d-flex align-items-center justify-content-center rounded overflow-hidden">
                                                <img src="{{ asset('assets-frontend/img/checkin.svg') }}" alt=""
                                                    width="24" height="24">
                                            </div>
                                            <div class="w-100">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <p class="mb-0 fs-11">Did you attend this event?</p>
                                                    <div class="khbiugkhbib checkinConfirmModal w-200 cursor-pointer">
                                                        <p>Self-checkin</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="d-flex align-items-center gap-3 mt-3">
                                        <div
                                            class="icon-container d-flex align-items-center justify-content-center rounded overflow-hidden">
                                            <img src="{{ asset('assets-frontend/img/checkin.svg') }}" alt=""
                                                width="24" height="24">
                                        </div>
                                        <div class="w-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p class="mb-0 fs-11">Did you attend this event?</p>
                                                <div class="khbiugkhbib checkinConfirmModal w-200 cursor-pointer">
                                                    <p>Self-checkin</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endif


                    </div>
                    {{-- <p class="mt-3">The address is shown publicly on the event page.</p> --}}
                </div>
            </div>
        </div>
        @if ($eventEndTime < \Carbon\Carbon::now())
            <div class="rounded px-3 pt-3 pb-5  mt-4 mb-5">
                <h2>Rate & Review </h2>
                <div class=" py-2 px-3 bg-light-pink mb-2 rounded">
                    <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Section applicable from event date
                        onwards</p>
                </div>
                @php
                    $reviewCheck = reviewCheck(Auth::user()->u_id, $participationDetails->event->event_id);
                @endphp
                @if ($reviewCheck)
                    <div class="mt-3 px-3 pt-3 pb-5 shadow rounded">
                        <div class="d-flex justify-content-start align-items-center gap-4">
                            <h5 class="card-title mb-0">Rate Event</h5>

                            <fieldset class="star-rating star-rating-class hidelabels" disabled="disabled"
                                id="editStarField">
                                @for ($i = 1; $i <= 5; $i++)
                                    <input type="radio"
                                        title="{{ ['Very Bad', 'Bad', 'Good', 'Very Good', 'Excellent'][$i - 1] }}"
                                        class="starRating2" id="rating-{{ $i }}" name="rating"
                                        data-value="{{ $i }}"
                                        {{ $reviewCheck->e_rating == $i ? 'checked' : '' }} />
                                @endfor
                            </fieldset>
                        </div>

                        <form action="#" method="POST" id="editReviewratingForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id" id="u_id" value="{{ Auth::user()->u_id }}">
                            <input type="hidden" name="event_id" id="e_id"
                                value="{{ $participationDetails->event->event_id }}">
                            <input type="hidden" name="star_rating1" id="star_rating2"
                                value="{{ $reviewCheck->e_rating }}">
                            <input type="hidden" name="review_id" id="review_id" value="{{ $reviewCheck->er_id }}">

                            <h5 class="card-title">Your Feedback On Event</h5>

                            <div class="form-group mt-4" id="editDescField">
                                <textarea class="form-control h-auto cursor-not-allowed" disabled="disabled" id="review_description"
                                    name="review_description"
                                    placeholder="Describe your overall feedback on this event and if attending this has been useful to you."
                                    rows="5">{{ $reviewCheck->e_msg }}</textarea>
                            </div>

                            <div class="py-2 w-100 mb-2">
                                <button type="reset"
                                    class="d-none default-btn width-190 rounded px-4 py-2 he-50 width-190 bg-main-color text-white mb-4"
                                    id="resetBtn">Reset</button>
                                <button type="button"
                                    class="d-none default-btn width-190 rounded px-4 py-2 he-50 width-190 bg-main-color text-white float-end mb-4"
                                    id="editreviewFormSubmit">
                                    Submit
                                </button>
                                <button type="button"
                                    class="default-btn width-190 rounded px-4 py-2 he-50 width-190 bg-main-color text-white float-end mb-4"
                                    id="editBtn">
                                    Edit
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="  mt-3 px-3 pt-3 pb-5 shadow rounded">
                        <div class="d-flex justify-content-start align-items-center gap-4">

                            <h5 class="card-title mb-0">Rate Event</h5>

                            <fieldset class="star-rating star-rating-class  hidelabels">

                                <input type="radio" title="Very Bad" class="starRating1" id="rating-1"
                                    name="rating" data-value="1" />

                                <input type="radio" title="Bad" class="starRating1" id="rating-2" name="rating"
                                    data-value="2" />

                                <input type="radio" title="Good" class="starRating1" id="rating-3" name="rating"
                                    data-value="3" />

                                <input type="radio" title="Very Good" class="starRating1" id="rating-4"
                                    name="rating" data-value="4" />

                                <input type="radio" title="Excellent" class="starRating1" id="rating-5"
                                    name="rating" data-value="5" />
                            </fieldset>
                        </div>
                        <form action="#" method="POST" id="addReviewratingForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id" id="u_id" value="{{ Auth::user()->u_id }}"
                                hidden>
                            <input type="hidden" name="event_id" id="e_id"
                                value="{{ $participationDetails->event->event_id }}" hidden>
                            <input type="hidden" name="star_rating1" id="star_rating1">
                            <h5 class="card-title">Your Feedback On Event</h5>

                            <div class="form-group mt-4">
                                <textarea class="form-control h-auto" id="review_description" name="review_description"
                                    placeholder="Describe your overall feedback on this event and if attending this has been useful to you."
                                    rows="5"></textarea>
                            </div>


                            <div class="py-2 w-100 mb-2">
                                <button
                                    class="default-btn width-190  rounded px-4 py-2 he-50 width-190 bg-main-color text-white float-end mb-4"
                                    id="reviewFormSubmit">
                                    Submit</button>

                            </div>
                        </form>
                    </div>
                @endif
                @php
                    // dd($hostParticipant);
                @endphp
                @php
                    $hostReviewCheck = hostReviewCheck(Auth::user()->u_id, $participationDetails->event->event_id);
                    // dd($hostReviewCheck);
                @endphp
                @if (count($hostReviewCheck) > 0)
                    <div class=" mt-3 px-3 pt-3 pb-5 shadow rounded " id="EditRateHost">
                        <p>host review added</p>
                        <form action="#" method="POST" class="edit-host-review-rating-form"
                            id="EditHostReviewratingForm" enctype="multipart/form-data">
                            @csrf
                            @foreach ($hostReviewCheck as $index => $item)
                                {{-- start --}}
                                @php
                                    // dd($item);
                                @endphp
                                @if ($index > 0)
                                    <div class="mb-3 shadow p-3 addMoreViews {{ $index }}">
                                        <div class="row  w-100 align-items-center">
                                            <div class="col-xl-4">

                                                <div class="d-flex justify-content-start align-items-center gap-4">
                                                    <h5 class="card-title  mb-0">Rate Host</h5>

                                                    <fieldset class="star-rating  hidelabels" {{ $item->ehr_rating }}
                                                        disabled="disabled">

                                                        <input type="radio" title="Very Bad"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-1-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="1"
                                                            {{ $item->ehr_rating >= 1 ? 'checked' : '' }} />

                                                        <input type="radio" title="Bad"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-2-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="2"
                                                            {{ $item->ehr_rating >= 2 ? 'checked' : '' }} />

                                                        <input type="radio" title="Good"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-3-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="3"
                                                            {{ $item->ehr_rating >= 3 ? 'checked' : '' }} />

                                                        <input type="radio" title="Very Good"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-4-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="4"
                                                            {{ $item->ehr_rating >= 4 ? 'checked' : '' }} />

                                                        <input type="radio" title="Excellent"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-5-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="5"
                                                            {{ $item->ehr_rating >= 5 ? 'checked' : '' }} />
                                                    </fieldset>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 " id="event_privacy_dropdown">

                                                <div class="d-flex justify-content-start align-items-center ">
                                                    <h5 class="card-title me-3 mb-0">Select Host You Are Rating</h5>
                                                    <div class="input-group custom-input-type  w-400  ">
                                                        <select
                                                            class="form-select  custom-privacy-input d-block  rounded cursor-not-allowed"
                                                            id="event_privacy" name="event_privacy" disabled="disabled">
                                                            @foreach ($hostParticipant as $host)
                                                                @php
                                                                    // dd($host);
                                                                @endphp
                                                                <option value="{{ $host->p_user_id }}"
                                                                    data-id="{{ $host->p_user_id }}"
                                                                    {{ $item->host_id == $host->p_user_id ? 'selected' : '' }}>
                                                                    {{ $host->p_f_name }} {{ $host->p_l_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 lkzxnvodjnoau">
                                                <span></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <input type="hidden" name="user_id{{ $index }}" id="u_id"
                                                    value="{{ Auth::user()->u_id }}" hidden>
                                                <input type="hidden" name="event_id{{ $index }}" id="e_id"
                                                    value="{{ $participationDetails->event->event_id }}" hidden>

                                                <input type="hidden" name="host_user_id{{ $index }}"
                                                    id="host_user_id" value="{{ $host->p_user_id }}" hidden>
                                                <input type="hidden" name="star_rating{{ $index }}"
                                                    id="star_rating1" value="{{ $item->ehr_rating }}">
                                                <input type="hidden" name="review_id{{ $index }}" id="review_id"
                                                    value="{{ $item->ehr_id }}">
                                                <h5 class="card-title">Your Feedback On Host</h5>

                                                <div class="form-group mt-4">
                                                    <textarea class="form-control h-auto cursor-not-allowed" id="review_description" disabled="disabled"
                                                        name="review_description{{ $index }}"
                                                        placeholder="Describe your overall feedback on the host and how the event was conducted." rows="5">{{ $item->ehr_msg }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-3 shadow p-3 addMoreViews {{ $index }}">
                                        <div class="row  w-100 align-items-center">
                                            <div class="col-xl-4">

                                                <div class="d-flex justify-content-start align-items-center gap-4">
                                                    <h5 class="card-title  mb-0">Rate Host</h5>

                                                    <fieldset class="star-rating  hidelabels" {{ $item->ehr_rating }}
                                                        disabled="disabled">

                                                        <input type="radio" title="Very Bad"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-1-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="1"
                                                            {{ $item->ehr_rating >= 1 ? 'checked' : '' }} />

                                                        <input type="radio" title="Bad"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-2-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="2"
                                                            {{ $item->ehr_rating >= 2 ? 'checked' : '' }} />

                                                        <input type="radio" title="Good"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-3-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="3"
                                                            {{ $item->ehr_rating >= 3 ? 'checked' : '' }} />

                                                        <input type="radio" title="Very Good"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-4-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="4"
                                                            {{ $item->ehr_rating >= 4 ? 'checked' : '' }} />

                                                        <input type="radio" title="Excellent"
                                                            class="starRatingHostEdit starRatingHostEdit-{{ $index }}"
                                                            id="rating-5-{{ $index }}"
                                                            name="rating-{{ $index }}" data-value="5"
                                                            {{ $item->ehr_rating >= 5 ? 'checked' : '' }} />
                                                    </fieldset>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 " id="event_privacy_dropdown">

                                                <div class="d-flex justify-content-start align-items-center ">
                                                    <h5 class="card-title me-3 mb-0">Select Host You Are Rating</h5>
                                                    <div class="input-group custom-input-type  w-400  ">
                                                        <select
                                                            class="form-select  custom-privacy-input d-block  rounded cursor-not-allowed"
                                                            id="event_privacy" name="event_privacy" disabled="disabled">
                                                            @foreach ($hostParticipant as $host)
                                                                @php
                                                                    // dd($host);
                                                                @endphp
                                                                <option value="{{ $host->p_user_id }}"
                                                                    data-id="{{ $host->p_user_id }}"
                                                                    {{ $item->host_id == $host->p_user_id ? 'selected' : '' }}>
                                                                    {{ $host->p_f_name }} {{ $host->p_l_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 lkzxnvodjnoau">
                                                <span></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <input type="hidden" name="user_id" id="u_id"
                                                    value="{{ Auth::user()->u_id }}" hidden>
                                                <input type="hidden" name="event_id" id="e_id"
                                                    value="{{ $participationDetails->event->event_id }}" hidden>
                                                <input type="hidden" name="host_user_id" id="host_user_id"
                                                    value="{{ $host->p_user_id }}" hidden>
                                                <input type="hidden" name="star_rating" id="star_rating1"
                                                    value="{{ $item->ehr_rating }}">
                                                <input type="hidden" name="review_id" id="review_id"
                                                    value="{{ $item->ehr_id }}">
                                                <h5 class="card-title">Your Feedback On Host</h5>

                                                <div class="form-group mt-4">
                                                    <textarea class="form-control h-auto cursor-not-allowed" id="review_description" disabled="disabled"
                                                        name="review_description"
                                                        placeholder="Describe your overall feedback on the host and how the event was conducted." rows="5">{{ $item->ehr_msg }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                            <div class="py-2 w-100 mb-2 d-flex justify-content-end align-items-center gap-3">
                                <div
                                    class=" fs-6 rounded editHostReviewBtn cursor-pointer bg-main-color text-white he-50 width-190 d-flex justify-content-center align-items-center">
                                    Edit
                                </div>
                                <div
                                    class="d-none fs-6 rounded cancelHostReviewBtn cursor-pointer  he-50 width-190 d-flex justify-content-center align-items-center">
                                    Cancel
                                </div>
                                <div
                                    class="d-none fs-6 rounded editAddMoreBtn cursor-pointer text-white he-50 width-190 d-flex justify-content-center bg-main-color align-items-center">
                                    <a class=" p-2 " href="#" onclick=""
                                        data-count="{{ count($hostReviewCheck) }}">
                                        + Add More
                                    </a>
                                </div>
                                <button
                                    class="d-none edit-host-review-form-submit-btn default-btn width-190  rounded px-4  he-50 width-190 bg-main-color text-white float-end"
                                    id="editHostReviewFormSubmitbtn">
                                    Submit</button>
                            </div>
                        </form>
                    </div>
                @else
                    {{-- add start --}}
                    <div class=" mt-3 px-3 pt-3 pb-5 shadow rounded " id="RateHost">
                        <form action="#" method="POST" class="host-review-rating-form" id="HostReviewratingForm"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3 shadow p-3 addMoreViews">
                                <div class="row  w-100 align-items-center">
                                    <div class="col-xl-4">

                                        <div class="d-flex justify-content-start align-items-center gap-4">
                                            <h5 class="card-title  mb-0">Rate Host</h5>

                                            <fieldset class="star-rating  hidelabels">

                                                <input type="radio" title="Very Bad" class="starRatingHost"
                                                    id="rating-1" name="rating" data-value="1" />

                                                <input type="radio" title="Bad" class="starRatingHost"
                                                    id="rating-2" name="rating" data-value="2" />

                                                <input type="radio" title="Good" class="starRatingHost"
                                                    id="rating-3" name="rating" data-value="3" />

                                                <input type="radio" title="Very Good" class="starRatingHost"
                                                    id="rating-4" name="rating" data-value="4" />

                                                <input type="radio" title="Excellent" class="starRatingHost"
                                                    id="rating-5" name="rating" data-value="5" />
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 " id="event_privacy_dropdown">

                                        <div class="d-flex justify-content-start align-items-center ">
                                            <h5 class="card-title me-3 mb-0">Select Host You Are Rating</h5>
                                            <div class="input-group custom-input-type  w-400  ">
                                                <select class="form-select  custom-privacy-input d-block  rounded"
                                                    id="event_privacy" name="event_privacy">
                                                    @foreach ($hostParticipant as $host)
                                                        @php
                                                            // dd($host);
                                                        @endphp
                                                        <option value="{{ $host->p_user_id }}"
                                                            data-id="{{ $host->p_user_id }}">
                                                            {{ $host->p_f_name }} {{ $host->p_l_name }}
                                                        </option>
                                                    @endforeach
                                                    {{-- <option value="true" data-id="1">
                                                sinu@gmail.com
                                            </option>
                                            <option value="true" data-id="2">
                                                s1@gmail.com

                                            </option> --}}
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-2 lkzxnvodjnoau">
                                        <span></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">


                                        {{-- <form action="#" method="POST" class="host-review-rating-form"
                                    id="HostReviewratingForm" enctype="multipart/form-data">
                                    @csrf --}}
                                        <input type="hidden" name="user_id" id="u_id"
                                            value="{{ Auth::user()->u_id }}" hidden>
                                        <input type="hidden" name="event_id" id="e_id"
                                            value="{{ $participationDetails->event->event_id }}" hidden>
                                        <input type="hidden" name="host_user_id" id="host_user_id" hidden>
                                        <input type="hidden" name="star_rating" id="star_rating1">
                                        <h5 class="card-title">Your Feedback On Host</h5>

                                        <div class="form-group mt-4">
                                            <textarea class="form-control h-auto" id="review_description" name="review_description"
                                                placeholder="Describe your overall feedback on the host and how the event was conducted." rows="5"></textarea>
                                        </div>


                                        {{-- </form> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="py-2 w-100 mb-2 d-flex justify-content-end align-items-center gap-3">
                                <div
                                    class="fs-6 rounded  pqienfpnf cursor-pointer  he-50 width-190 d-flex justify-content-center align-items-center">
                                    <a class=" p-2 " href="#" onclick="">
                                        + Add More
                                    </a>
                                </div>
                                <button
                                    class="host-review-form-submit-btn default-btn width-190  rounded px-4  he-50 width-190 bg-main-color text-white float-end"
                                    id="hostReviewFormSubmitbtn">
                                    Submit</button>

                            </div>
                        </form>
                    </div>
                    {{-- add end --}}
                @endif

            </div>
        @endif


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
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmCloseRegistration" class="default-btn fs-6 rounded px-4 py-2 he-50"
                        data-bs-dismiss="modal" onclick="changeCheckinStatus()">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script> --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> --}}
    <script>
        $('.starRating1').on('click', function() {
            console.log("star rating 1");
            var value = $(this).data('value');
            $('#addReviewratingForm #star_rating1').val(value);

            $('.starRating1').removeClass('selected');
            $(this).prevAll('.starRating1').addBack().addClass('selected');

            $('.text').hide();
            $('.text[data-value="' + value + '"]').show();
        });

        $('.starRating2').on('click', function() {
            console.log("star rating 2");
            var value = $(this).data('value');
            $('#editReviewratingForm #star_rating2').val(value);

            $('.starRating2').removeClass('selected');
            $(this).prevAll('.starRating2').addBack().addClass('selected');

            $('.text').hide();
            $('.text[data-value="' + value + '"]').show();
        });
        $('#editBtn').on('click', function(e) {
            e.preventDefault();
            $("#review_description").prop('disabled', false);
            $("#review_description").removeClass('cursor-not-allowed');
            $("#editStarField").prop('disabled', false);
            $("#editStarField").removeClass('cursor-not-allowed');
            $('#editBtn').addClass('d-none');
            $('#editreviewFormSubmit').removeClass('d-none');
            $('#resetBtn').removeClass('d-none');
        })
        $('#resetBtn').on('click', function(e) {
            e.preventDefault();
            $("#review_description").prop('disabled', true);
            $("#review_description").addClass('cursor-not-allowed');
            $("#editStarField").prop('disabled', true);
            $("#editStarField").addClass('cursor-not-allowed');
            $('#editBtn').removeClass('d-none');
            $('#editreviewFormSubmit').addClass('d-none');
            $('#resetBtn').addClass('d-none');
            window.location.reload();
        })

        // $('.starRatingHostEdit0').on('click', function() {
        //     console.log("edit star host");
        //     var value = $(this).data('value');
        //     console.log($(this).parent().closest('.addMoreViews').find('#star_rating1'));
        //     // $('#EditHostReviewratingForm #star_rating1').val(value);
        //     $(this).parent().closest('.addMoreViews').find('#star_rating1').val(value);

        //     $('.starRatingHostEdit0').removeClass('selected');
        //     $(this).prevAll('.starRatingHostEdit0').addBack().addClass('selected');

        //     $('.text').hide();
        //     $('.text[data-value="' + value + '"]').show();
        // });

        // --------------------------
        $('.starRatingHostEdit').on('click', function() {
            var value = $(this).data('value');
            var container = $(this).closest('.addMoreViews');
            container.find('input[id^="star_rating1"]').val(value);
            container.find('.starRatingHostEdit').removeClass('selected');
            $(this).prevAll('.starRatingHostEdit').addBack().addClass('selected');
            $('.text').hide();
            $('.text[data-value="' + value + '"]').show();
        });
        // --------------------------



        // $('.starRatingHost').on('click', function() {
        //     var value = $(this).data('value');
        //     $('#HostReviewratingForm #star_rating1').val(value);

        //     $('.starRatingHost').removeClass('selected');
        //     $(this).prevAll('.starRatingHost').addBack().addClass('selected');

        //     $('.text').hide();
        //     $('.text[data-value="' + value + '"]').show();
        // });


        // $(document).on('click', '.starRatingHost', function() {
        //     console.log("event delegation");
        //     const selectedValue = $(this).data('value');
        //     const addMoreContainer = $(this).closest('.addMoreViews');
        //     const inputField = addMoreContainer.find('#star_rating1');
        //     inputField.val(selectedValue);
        //     const fieldset = $(this).closest('fieldset');
        //     fieldset.find('.starRatingHost').removeClass('selected');
        //     fieldset.find('.starRatingHost').each(function() {
        //         if ($(this).data('value') <= selectedValue) {
        //             $(this).addClass('selected');
        //         }
        //     });
        // });
        $(document).on('click', '.starRatingHost', function() {
            console.log("star host");

            const selectedValue = $(this).data('value');
            const addMoreContainer = $(this).closest('.addMoreViews');
            const inputField = addMoreContainer.find('#star_rating1');
            inputField.val(selectedValue);
            const fieldset = $(this).closest('fieldset');
            fieldset.find('.starRatingHost').removeClass('selected');
            fieldset.find('.starRatingHost').each(function() {
                if ($(this).data('value') <= selectedValue) {
                    $(this).addClass('selected');
                }
            });
        });


        // $(document).ready(function() {
        //     $('select[name="event_privacy"]').on('change', function() {
        //         var selectedHostId = $(this).val();
        //         $('#HostReviewratingForm #host_user_id').val(selectedHostId);
        //     });
        //     $('select[name="event_privacy"]').trigger('change');
        // });

        $(document).on('change', 'select[name="event_privacy"]', function() {
            var selectedHostId = $(this).val();
            $(this).closest('.addMoreViews')
                .find('input[name="host_user_id"]')
                .val(selectedHostId);
        });
        $('select[name="event_privacy"]').trigger('change');
    </script>
    <script>
        $(document).ready(function() {
            $('#reviewFormSubmit').on('click', function(e) {
                e.preventDefault();
                FormSubmit();
            });

            $('#addReviewratingForm').on('submit', function(e) {
                e.preventDefault();
                FormSubmit();
            });

            function FormSubmit() {
                let isValid = true;
                if ($('#addReviewratingForm #star_rating1').val() == "" || $('#addReviewratingForm #star_rating1')
                    .val() ==
                    null) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    $('#star-rating-class .starRating1').focus();
                    isValid = false;
                } else if (($('#addReviewratingForm #review_description').val().trim().length > 0) && ($(
                        '#addReviewratingForm #review_description').val().trim().length < 10)) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    $('#addReviewratingForm #review_description').focus();
                    isValid = false;
                }
                if (isValid) {
                    $('#reviewFormSubmit').text("");
                    $('#reviewFormSubmit').attr('disabled', true);
                    $('#reviewFormSubmit').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#addReviewratingForm')[0]);
                    $.ajax({
                        url: "{{ route('event_rating_review_post') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Review submitted successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Review Submited",
                                    text: 'Review Submited successfully',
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
                                window.location.reload();
                            } else if (response.status == 400) {
                                Snackbar.show({
                                    text: 'Review submission Failed',
                                    pos: 'bottom-center'
                                });
                                $('#reviewFormSubmit').text("");
                                $('#reviewFormSubmit').attr('disabled', false);
                                $('#reviewFormSubmit').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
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
                        error: function(xhr, status, error) {
                            Snackbar.show({
                                text: 'Error submitting review. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.error(xhr.responseText);
                            $('#reviewFormSubmit').text("");
                            $('#reviewFormSubmit').attr('disabled', false);
                            $('#reviewFormSubmit').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
                                text: 'Review Submission failed ',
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
                    })
                }
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#editreviewFormSubmit').on('click', function(e) {
                e.preventDefault();
                EditFormSubmit();
            });

            $('#editReviewratingForm').on('submit', function(e) {
                e.preventDefault();
                EditFormSubmit();
            });

            function EditFormSubmit() {
                console.log("edit form submit");
                let isValid = true;
                if ($('#editReviewratingForm #star_rating2').val() == "" || $('#editReviewratingForm #star_rating2')
                    .val() ==
                    null) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    $('#star-rating-class .starRating2').focus();
                    isValid = false;
                } else if (($('#editReviewratingForm #review_description').val().trim().length > 0) && ($(
                        '#editReviewratingForm #review_description').val().trim().length < 10)) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    $('#editReviewratingForm #review_description').focus();
                    isValid = false;
                }
                if (isValid) {
                    $('#editreviewFormSubmit').text("");
                    $('#editreviewFormSubmit').attr('disabled', true);
                    $('#editreviewFormSubmit').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#editReviewratingForm')[0]);
                    $.ajax({
                        url: "{{ route('edit_event_rating_review_post') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Review submitted successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Review Submited",
                                    text: 'Review Submited successfully',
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
                                window.location.reload();
                            } else if (response.status == 400) {
                                Snackbar.show({
                                    text: 'Review submission Failed',
                                    pos: 'bottom-center'
                                });
                                $('#editreviewFormSubmit').text("");
                                $('#editreviewFormSubmit').attr('disabled', false);
                                $('#editreviewFormSubmit').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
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
                        error: function(xhr, status, error) {
                            Snackbar.show({
                                text: 'Error submitting review. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.error(xhr.responseText);
                            $('#editreviewFormSubmit').text("");
                            $('#editreviewFormSubmit').attr('disabled', false);
                            $('#editreviewFormSubmit').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
                                text: 'Review Submission failed ',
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
                    })
                }
            }
        });
    </script>
    <script>
        // $(document).ready(function() {
        //     $('#hostReviewFormSubmitbtn').on('click', function(e) {
        //         e.preventDefault();
        //         hostFormSubmit();
        //     });

        //     $('#HostReviewratingForm').on('submit', function(e) {
        //         e.preventDefault();
        //         hostFormSubmit();
        //     });

        //     function hostFormSubmit() {
        //         let isValid = true;
        //         if ($('#HostReviewratingForm #star_rating1').val() == "" || $('#HostReviewratingForm #star_rating1')
        //             .val() ==
        //             null) {
        //             Snackbar.show({
        //                 text: 'Please give a rating to continue',
        //                 pos: 'bottom-center'
        //             });
        //             $('#star-rating-class .starRating1').focus();
        //             isValid = false;
        //         } else if ($('#host_user_id').val() == '' || $('#host_user_id').val() == 0) {
        //             Snackbar.show({
        //                 text: 'Please give a rating to continue',
        //                 pos: 'bottom-center'
        //             });
        //             $('#event_privacy_dropdown #event_privacy').focus();
        //             isValid = false;
        //         } else if (($('#HostReviewratingForm #review_description').val().trim().length > 0) && ($(
        //                 '#HostReviewratingForm #review_description').val().trim().length < 10)) {
        //             Snackbar.show({
        //                 text: 'Description must be at least 10 characters long',
        //                 pos: 'bottom-center'
        //             });
        //             $('#HostReviewratingForm #review_description').focus();
        //             isValid = false;
        //         }
        //         if (isValid) {
        //             $('#hostReviewFormSubmitbtn').text("");
        //             $('#hostReviewFormSubmitbtn').attr('disabled', true);
        //             $('#hostReviewFormSubmitbtn').append(
        //                 '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
        //             );
        //             var formData = new FormData($('#HostReviewratingForm')[0]);
        //             $.ajax({
        //                 url: "{{ route('event_host_rating_review_post') }}",
        //                 type: 'POST',
        //                 data: formData,
        //                 processData: false,
        //                 contentType: false,
        //                 success: function(response) {
        //                     console.log(response);
        //                     if (response.status == 200) {
        //                         Snackbar.show({
        //                             text: 'Review submitted successfully',
        //                             pos: 'bottom-center'
        //                         });
        //                         new Notify({
        //                             status: 'success',
        //                             title: "Host Review Submited",
        //                             text: 'Host Review Submited successfully',
        //                             effect: 'fade',
        //                             speed: 300,
        //                             showIcon: true,
        //                             showCloseButton: true,
        //                             autoclose: true,
        //                             autotimeout: 3000,
        //                             gap: 20,
        //                             distance: 20,
        //                             type: 1,
        //                             position: 'right top'
        //                         });
        //                         window.location.reload();
        //                     } else if (response.status == 400) {
        //                         Snackbar.show({
        //                             text: 'Review submission Failed',
        //                             pos: 'bottom-center'
        //                         });
        //                         $('#hostReviewFormSubmitbtn').text("");
        //                         $('#hostReviewFormSubmitbtn').attr('disabled', false);
        //                         $('#hostReviewFormSubmitbtn').text("Submit");
        //                         new Notify({
        //                             status: 'error',
        //                             title: "Host Review is not Submited",
        //                             text: 'Host Review Submission failed ',
        //                             effect: 'fade',
        //                             speed: 300,
        //                             showIcon: true,
        //                             showCloseButton: true,
        //                             autoclose: true,
        //                             autotimeout: 3000,
        //                             gap: 20,
        //                             distance: 20,
        //                             type: 1,
        //                             position: 'right top'
        //                         });
        //                     }
        //                 },
        //                 error: function(xhr, status, error) {
        //                     Snackbar.show({
        //                         text: 'Error submitting review. Please try again.',
        //                         pos: 'bottom-center'
        //                     });
        //                     // console.error(xhr.responseText);
        //                     $('#hostReviewFormSubmitbtn').text("");
        //                     $('#hostReviewFormSubmitbtn').attr('disabled', false);
        //                     $('#hostReviewFormSubmitbtn').text("Submit");
        //                     new Notify({
        //                         status: 'error',
        //                         title: "Host Review is not Submited",
        //                         text: 'Host Review Submission failed ',
        //                         effect: 'fade',
        //                         speed: 300,
        //                         showIcon: true,
        //                         showCloseButton: true,
        //                         autoclose: true,
        //                         autotimeout: 3000,
        //                         gap: 20,
        //                         distance: 20,
        //                         type: 1,
        //                         position: 'right top'
        //                     });
        //                 }
        //             })
        //         }
        //     }
        // });
        $(document).ready(function() {
            // // Submit button delegation for dynamic forms
            // $(document).on('click', '#hostReviewFormSubmitbtn', function(e) {
            //     e.preventDefault(); 
            //     const form = $(this).parent().closest('#RateHost').find('#HostReviewratingForm');
            //     console.log(form);
            //     hostFormSubmit(form, $(this)); // Pass the form and the button
            // });

            // // Handle form submission if Enter is pressed (optional)
            // $(document).on('submit', '#HostReviewratingForm', function(e) {
            //     e.preventDefault();
            //     const form = $(this);
            //     const submitBtn = form.find('#hostReviewFormSubmitbtn');
            //     hostFormSubmit(form, submitBtn);
            // });
            $(document).on('click', '.host-review-form-submit-btn', function(e) {
                e.preventDefault();
                const form = $(this).closest('#RateHost').find('.host-review-rating-form');
                hostFormSubmit(form, $(this));
            });

            // Handle form submission if Enter is pressed (optional)
            $(document).on('submit', '.host-review-rating-form', function(e) {
                e.preventDefault();
                const form = $(this);
                const submitBtn = form.closest('#RateHost').find('.host-review-form-submit-btn');
                hostFormSubmit(form, submitBtn);
            });

            function hostFormSubmit(form, submitBtn) {
                let isValid = true;
                // console.log(form);
                // const starRating = form.find('input[name="star_rating1"]').val();
                // const hostUserId = form.find('input[name="host_user_id"]').val();
                // const reviewDesc = form.find('textarea[name="review_description"]').val()?.trim();
                const starRating = form.find('input[name="star_rating"]').val();
                const hostUserId = form.find('input[name="host_user_id"]').val();
                const reviewDesc = form.find('textarea[name="review_description"]').val()?.trim();
                console.log(starRating);
                console.log(hostUserId);
                console.log(reviewDesc);
                if (!starRating) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    form.find('.star_rating1').focus();
                    isValid = false;
                } else if (!hostUserId || hostUserId == 0) {
                    Snackbar.show({
                        text: 'Please provide host user ID',
                        pos: 'bottom-center'
                    });
                    form.find('.host_user_id').focus();
                    isValid = false;
                } else if (reviewDesc.length > 0 && reviewDesc.length < 10) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    form.find('.review_description').focus();
                    isValid = false;
                }

                if (isValid) {
                    submitBtn.html(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    submitBtn.prop('disabled', true);
                    console.log(form[0]);
                    let formData = new FormData(form[0]);

                    $.ajax({
                        url: "{{ route('event_host_rating_review_post') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Review submitted successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Host Review Submitted",
                                    text: 'Host Review submitted successfully',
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
                                window.location.reload();
                            } else {
                                handleFormError(submitBtn, "Review submission failed");
                            }
                        },
                        error: function() {
                            handleFormError(submitBtn, "Error submitting review. Please try again.");
                        }
                    });
                }
            }

            function handleFormError(submitBtn, message) {
                Snackbar.show({
                    text: message,
                    pos: 'bottom-center'
                });
                submitBtn.prop('disabled', false).text("Submit");
                new Notify({
                    status: 'error',
                    title: "Submission Error",
                    text: message,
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
    </script>
    <script>
        $('.checkinConfirmModal').on('click', function() {
            $('#confirmCheckinModal').modal('show');
        });
    </script>
    <script>
        function changeCheckinStatus() {
            // Get the event ID dynamically
            const eventId = {{ $participationDetails->event->event_id }}; // Ensure this is being set correctly

            $.ajax({
                url: `{{ route('guest_checkin') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    participantId: {{ $participationDetails->p_id }},
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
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
                    setTimeout(() => {
                        location.reload();
                    }, 500);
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
        $(document).on('change', 'select[name="event_privacy"]', function() {
            var selectedHostId = $(this).val();
            $(this).closest('.addMoreViews')
                .find('input[id^="host_user_id"]')
                .val(selectedHostId);
        });
    </script>
    <script>
        // document.addEventListener("DOMContentLoaded", function() {
        //     const addMoreBtn = document.querySelector('.pqienfpnf a');
        //     const container = document.getElementById('RateHost');
        //     const addMoreTemplate = document.querySelector('.addMoreViews');
        //     const select = document.querySelector('.form-select');

        //     let addMoreCount = 1; // Initial section is already there

        //     addMoreBtn.addEventListener('click', function(e) {
        //         e.preventDefault();

        //         const maxAllowed = select.options.length;
        //         if (addMoreCount >= maxAllowed) {
        //             // alert("You can't rate more hosts than are available.");
        //             return;
        //         }

        //         // Clone the section
        //         const newSection = addMoreTemplate.cloneNode(true);

        //         // Clear inputs
        //         newSection.querySelectorAll('input[type=radio]').forEach(radio => radio.checked = false);
        //         newSection.querySelector('textarea').value = '';

        //         // Remove any existing remove button (in case it's cloned)
        //         const oldRemove = newSection.querySelector('.remove-btn');
        //         if (oldRemove) oldRemove.remove();

        //         // Add remove button
        //         const removeBtn = document.createElement('button');
        //         removeBtn.textContent = "- Remove";
        //         removeBtn.className = "btn he-50 ms-3 remove-btn float-end pqienfpnf w-147 text-main-color";
        //         removeBtn.type = "button";

        //         // Append the button next to the select
        //         const selectWrapper = newSection.querySelector('.lkzxnvodjnoau span');
        //         selectWrapper.parentElement.appendChild(removeBtn);

        //         // Add remove event
        //         removeBtn.addEventListener('click', function() {
        //             newSection.remove();
        //             addMoreCount--;
        //             updateRemoveButtons();
        //         });

        //         container.insertBefore(newSection, container.querySelector('.py-2'));

        //         addMoreCount++;
        //         updateRemoveButtons();
        //     });

        //     // Hide all remove buttons if only one section remains
        //     function updateRemoveButtons() {
        //         const allSections = container.querySelectorAll('.addMoreViews');

        //         // Only show remove buttons if more than 1 section
        //         allSections.forEach((section, index) => {
        //             const btn = section.querySelector('.remove-btn');
        //             if (btn) {
        //                 btn.style.display = allSections.length > 1 ? 'inline-block' : 'none';
        //             }
        //         });
        //     }
        // });
        document.addEventListener("DOMContentLoaded", function() {
            const addMoreBtn = document.querySelector('.pqienfpnf a');
            const container = document.getElementById('RateHost');
            const select = document.querySelector('.form-select');

            let addMoreCount = 1; // First section already there
            addMoreBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const maxAllowed = select.options.length;
                if (addMoreCount >= maxAllowed) {
                    return;
                }
                console.log("btn clicked to add new section");
                const newSection = document.createElement('div');
                newSection.className = 'mb-3 shadow p-3 addMoreViews';
                newSection.innerHTML = `
                        <div class="row w-100 align-items-center">
                            <div class="col-xl-4">
                                <div class="d-flex justify-content-start align-items-center gap-4">
                                    <h5 class="card-title mb-0">Rate Host</h5>
                                    <fieldset class="star-rating hidelabels">
                                        <input type="radio" title="Very Bad" class="starRatingHost" name="rating_${Date.now()}" data-value="1">
                                        <input type="radio" title="Bad" class="starRatingHost" name="rating_${Date.now()}" data-value="2">
                                        <input type="radio" title="Good" class="starRatingHost" name="rating_${Date.now()}" data-value="3">
                                        <input type="radio" title="Very Good" class="starRatingHost" name="rating_${Date.now()}" data-value="4">
                                        <input type="radio" title="Excellent" class="starRatingHost" name="rating_${Date.now()}" data-value="5">
                                    </fieldset>
                                </div>
                            </div>
                            <div class="col-xl-6" id="event_privacy_dropdown">
                                <div class="d-flex justify-content-start align-items-center">
                                    <h5 class="card-title me-3 mb-0">Select Host You Are Rating</h5>
                                    <div class="input-group custom-input-type w-400">
                                        <select class="form-select custom-privacy-input d-block rounded" name="event_privacy" data-index="${addMoreCount}">
                                            ${select.innerHTML}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 lkzxnvodjnoau">
                                <span></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                    <input type="hidden" name="user_id${ addMoreCount }" id="u_id" value="${document.getElementById('u_id').value}">
                                    <input type="hidden" name="event_id${ addMoreCount }" id="e_id" value="${document.getElementById('e_id').value}">
                                    <input type="hidden" name="host_user_id${ addMoreCount }" id="host_user_id${ addMoreCount }" data-index="${addMoreCount}">
                                    <input type="hidden" name="star_rating${ addMoreCount }" id="star_rating1">
                                    <h5 class="card-title">Your Feedback On Host</h5>
                                    <div class="form-group mt-4">
                                        <textarea class="form-control h-auto" id="review_description" name="review_description${ addMoreCount }" placeholder="Describe your overall feedback on the host and how the event was conducted." rows="5"></textarea>
                                    </div>
                                
                            </div>
                        </div>
                    `;
                // <form action="#" method="POST" class="host-review-rating-form" id="HostReviewratingForm" enctype="multipart/form-data">
                // </form>

                // Create Remove button
                const removeBtn = document.createElement('button');
                removeBtn.textContent = "- Remove";
                removeBtn.className = "btn he-50 ms-3 remove-btn float-end pqienfpnf w-147 text-main-color";
                removeBtn.type = "button";

                const selectWrapper = newSection.querySelector('.lkzxnvodjnoau span');
                selectWrapper.parentElement.appendChild(removeBtn);

                removeBtn.addEventListener('click', function() {
                    newSection.remove();
                    addMoreCount--;
                    updateRemoveButtons();
                });
                const form = container.querySelector('form');
                form.insertBefore(newSection, container.querySelector('.py-2'));
                // container.insertBefore(newSection, container.querySelector('.py-2'));

                addMoreCount++;
                updateRemoveButtons();
            });

            function updateRemoveButtons() {
                const allSections = container.querySelectorAll('.addMoreViews');
                allSections.forEach((section, index) => {
                    const btn = section.querySelector('.remove-btn');
                    if (btn) {
                        btn.style.display = allSections.length > 1 ? 'inline-block' : 'none';
                    }
                });
            }
        });
    </script>
    <script>
        // --------------------------------- .for edit start ---------------------------
        $('.editHostReviewBtn').on('click', function(e) {
            e.preventDefault();
            console.log("edit btn clicked");
            $('.editHostReviewBtn').addClass('d-none');
            $('.editAddMoreBtn').removeClass('d-none');
            $('#editHostReviewFormSubmitbtn').removeClass('d-none');
            $('.cancelHostReviewBtn').removeClass('d-none');
            $('#EditHostReviewratingForm').find('.star-rating').prop('disabled', false);
            $('#EditHostReviewratingForm').find('.custom-privacy-input').prop('disabled', false);
            $('#EditHostReviewratingForm').find('.custom-privacy-input').removeClass('cursor-not-allowed');
            $('#EditHostReviewratingForm').find('#review_description').prop('disabled', false);
            $('#EditHostReviewratingForm').find('#review_description').removeClass('cursor-not-allowed');
        });
        $('.cancelHostReviewBtn').on('click', function(e) {
            e.preventDefault();
            $('.editHostReviewBtn').removeClass('d-none');
            $('.editAddMoreBtn').addClass('d-none');
            $('#editHostReviewFormSubmitbtn').addClass('d-none');
            $('.cancelHostReviewBtn').addClass('d-none');
            $('#EditHostReviewratingForm').find('.star-rating').prop('disabled', true);
            $('#EditHostReviewratingForm').find('.custom-privacy-input').prop('disabled', true);
            $('#EditHostReviewratingForm').find('.custom-privacy-input').addClass('cursor-not-allowed');
            $('#EditHostReviewratingForm').find('#review_description').prop('disabled', true);
            $('#EditHostReviewratingForm').find('#review_description').addClass('cursor-not-allowed');
            window.location.reload();
        });

        document.addEventListener("DOMContentLoaded", function() {
            const addMoreBtn = document.querySelector('.editAddMoreBtn a');
            const container = document.getElementById('EditRateHost');
            const select = document.querySelector('.form-select');
            let addMoreCount = $('.editAddMoreBtn a').data('count');
            // console.log(addMoreCount);
            addMoreBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const maxAllowed = select.options.length;
                if (addMoreCount >= maxAllowed) {
                    return;
                }
                const newSection = document.createElement('div');
                newSection.className = 'mb-3 shadow p-3 addMoreViews';
                newSection.innerHTML = `
                    <div class="row w-100 align-items-center">
                        <div class="col-xl-4">
                            <div class="d-flex justify-content-start align-items-center gap-4">
                                <h5 class="card-title mb-0">Rate Host</h5>
                                <fieldset class="star-rating hidelabels">
                                    <input type="radio" title="Very Bad" class="starRatingHost" name="rating_${Date.now()}" data-value="1">
                                    <input type="radio" title="Bad" class="starRatingHost" name="rating_${Date.now()}" data-value="2">
                                    <input type="radio" title="Good" class="starRatingHost" name="rating_${Date.now()}" data-value="3">
                                    <input type="radio" title="Very Good" class="starRatingHost" name="rating_${Date.now()}" data-value="4">
                                    <input type="radio" title="Excellent" class="starRatingHost" name="rating_${Date.now()}" data-value="5">
                                </fieldset>
                            </div>
                        </div>
                        <div class="col-xl-6" id="event_privacy_dropdown">
                            <div class="d-flex justify-content-start align-items-center">
                                <h5 class="card-title me-3 mb-0">Select Host You Are Rating</h5>
                                <div class="input-group custom-input-type w-400">
                                    <select class="form-select custom-privacy-input d-block rounded" name="event_privacy" data-index="${addMoreCount}">
                                        ${select.innerHTML}
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 lkzxnvodjnoau">
                            <span></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                                <input type="hidden" name="user_id${ addMoreCount }" id="u_id" value="${document.getElementById('u_id').value}">
                                <input type="hidden" name="event_id${ addMoreCount }" id="e_id" value="${document.getElementById('e_id').value}">
                                <input type="hidden" name="host_user_id${ addMoreCount }" id="host_user_id${ addMoreCount }" data-index="${addMoreCount}">
                                <input type="hidden" name="star_rating${ addMoreCount }" id="star_rating1">
                                <h5 class="card-title">Your Feedback On Host</h5>
                                <div class="form-group mt-4">
                                    <textarea class="form-control h-auto" id="review_description" name="review_description${ addMoreCount }" placeholder="Describe your overall feedback on the host and how the event was conducted." rows="5"></textarea>
                                </div>
                            
                        </div>
                    </div>
                `;
                const removeBtn = document.createElement('button');
                removeBtn.textContent = "- Remove";
                removeBtn.className = "btn he-50 ms-3 remove-btn float-end pqienfpnf w-147 text-main-color";
                removeBtn.type = "button";

                const selectWrapper = newSection.querySelector('.lkzxnvodjnoau span');
                selectWrapper.parentElement.appendChild(removeBtn);

                removeBtn.addEventListener('click', function() {
                    newSection.remove();
                    addMoreCount--;
                    updateRemoveButtons();
                });
                const form = container.querySelector('form');
                form.insertBefore(newSection, container.querySelector('.py-2'));
                // container.insertBefore(newSection, container.querySelector('.py-2'));

                addMoreCount++;
                updateRemoveButtons();
            });

            function updateRemoveButtons() {
                const allSections = container.querySelectorAll('.addMoreViews');
                allSections.forEach((section, index) => {
                    const btn = section.querySelector('.remove-btn');
                    if (btn) {
                        btn.style.display = allSections.length > 1 ? 'inline-block' : 'none';
                    }
                });
            }
        });
        $(document).ready(function() {
            $(document).on('click', '.edit-host-review-form-submit-btn', function(e) {
                e.preventDefault();
                const form = $(this).closest('#EditRateHost').find('.edit-host-review-rating-form');
                hostEditFormSubmit(form, $(this));
            });

            // Handle form submission if Enter is pressed (optional)
            $(document).on('submit', '.edit-host-review-rating-form', function(e) {
                e.preventDefault();
                const form = $(this);
                const submitBtn = form.closest('#EditRateHost').find('.edit-host-review-form-submit-btn');
                hostEditFormSubmit(form, submitBtn);
            });

            function hostEditFormSubmit(form, submitBtn) {
                let isValid = true;
                const starRating = form.find('input[name="star_rating"]').val();
                const hostUserId = form.find('input[name="host_user_id"]').val();
                const reviewDesc = form.find('textarea[name="review_description"]').val()?.trim();
                console.log(starRating, hostUserId, reviewDesc);
                if ($('#EditHostReviewratingForm #star_rating1').val() == "" || $(
                        '#EditHostReviewratingForm #star_rating1')
                    .val() ==
                    null) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    $('#star-rating-class .starRating1').focus();
                    isValid = false;
                } else if (($('#EditHostReviewratingForm #review_description').val().trim().length > 0) && ($(
                        '#EditHostReviewratingForm #review_description').val().trim().length < 10)) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    $('#EditHostReviewratingForm #review_description').focus();
                    isValid = false;
                }
                if (isValid) {
                    submitBtn.html(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    submitBtn.prop('disabled', true);
                    console.log(form[0]);
                    let formData = new FormData(form[0]);
                    $.ajax({
                        url: "{{ route('edit_event_host_rating_review_post') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Review submitted successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Review Submited",
                                    text: 'Review Submited successfully',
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
                                window.location.reload();
                            } else if (response.status == 400) {
                                Snackbar.show({
                                    text: 'Review submission Failed',
                                    pos: 'bottom-center'
                                });
                                $('.edit-host-review-form-submit-btn').text("");
                                $('.edit-host-review-form-submit-btn').attr('disabled', false);
                                $('.edit-host-review-form-submit-btn').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Review is not Submited",
                                    text: 'Review Submission failed ',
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
                        error: function(xhr, status, error) {
                            Snackbar.show({
                                text: 'Error submitting review. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.error(xhr.responseText);
                            $('.edit-host-review-form-submit-btn').text("");
                            $('.edit-host-review-form-submit-btn').attr('disabled', false);
                            $('.edit-host-review-form-submit-btn').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
                                text: 'Review Submission failed ',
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
            }
        });
        // --------------------------------- .for edit end -------------------------------
    </script>
@endsection
