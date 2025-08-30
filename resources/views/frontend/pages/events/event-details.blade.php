@extends('frontend.layout.master_layout2')
@php
    use Carbon\Carbon;

    $eventStartTime = \Carbon\Carbon::parse($eventDetails->event_start_timing);
    $eventEndTime = \Carbon\Carbon::parse($eventDetails->event_end_timing);
    $registrationClosedTime = \Carbon\Carbon::parse($eventDetails->registration_close_date);
    // Get the date part of the event start time (YYYY-MM-DD)
    $eventDate = $eventStartTime->toDateString();
    $currentTime = \Carbon\Carbon::now();
    $formattedStartDate = $eventStartTime->format('l, F j, Y'); // This will format the date as "Saturday, October 19"
    $formattedStartTime = $eventStartTime->format('g:i A'); // "2:50 PM" 12 hour format
    $formattedEndDate = $eventStartTime->format('l, F j, Y'); // This will format the date as "Saturday, October 19"
    $formattedEndTime = $eventEndTime->format('g:i A'); // "2:50 PM" 12 hour format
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
    <!-- Start Page Header -->

    <!-- /.End Page Header -->
    <div class="team-details-page ptb-40">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-9">
                    <div class="row align-items-center author-d" data-aos="fade-up" data-aos-duration="1600">
                        <div class="full-col col-xl-5 col-lg-6 single-blog-inner single-blog-inner2 aos-init aos-animate mb-0"
                            data-aos="fade-up" data-aos-duration="800">
                            <div class="thumb image-hover-animate ms-2 me-4 " id="event-details-image" data-aos="fade-up"
                                data-aos-duration="1200">
                                <img src="{{ asset('assets/event_images') }}/{{ $eventDetails->event_banner_folder }}/{{ $eventDetails->event_banner }}"
                                    alt="img">
                                <span class="d-flex blog-meta pt-3 pb-2 justify-content-between align-items-center">
                                    <ul class="footer-social footer-social-info copy-link">
                                        <li class="d-flex align-items-center gap-1">
                                            <p id="copy-link" class="fs-6 mb-1"> Copy Link </p><span
                                                class="copied d-none fs-6 mb-1">copied <i class="fa fa-check"></i></span>
                                        </li>
                                    </ul>
                                    <ul class="footer-social footer-social-info ">
                                        <li>
                                            <x-facebook-share url="{{ url()->current() }}" />
                                        </li>
                                        <li>
                                            <x-x-share url="{{ url()->current() }}" :name="$eventDetails->event_title" />

                                        </li>
                                        <li>
                                            <x-linked-in-share url="{{ url()->current() }}" />
                                        </li>
                                        {{-- <li>
                                            <a href="#" title="instagram"><span><i
                                                        class="fa fa-instagram"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="#" title="youtube"><span><i
                                                        class="fa fa-youtube-play"></i></span></a>
                                        </li> --}}
                                    </ul>
                                </span>
                            </div>
                        </div>
                        <div class="full-col col-xl-7 col-lg-6 col-12  p-2">
                            <div class="team-details-info event-details-info d-flex flex-column justify-content-center    mt-3"
                                data-aos="fade-up" data-aos-duration="1600">
                                <h3>{{ $eventDetails->event_title }}</h3>
                                <!-- <p class="designation">Founder</p> -->
                                <p class="content mb-3 mt-4">{!! $eventDetails->event_description !!}</p>
                                <ul class="details-info mt-1">
                                    <li class="mt-3"><i class="fa fa-calendar text-bolt"></i> :
                                        <span>{{ $formattedStartDate }}
                                        </span><span>-</span> <span> {{ $formattedEndDate }}</span>
                                    </li>
                                    <li class="mt-4"><i class="fa fa-clock-o"></i> :
                                        <span>{{ $formattedStartTime }}</span>
                                        <span>-</span> <span>{{ $formattedEndTime }}</span> <span>GMT+5:30</span>
                                    </li>
                                    <li class="mt-4 mb-2"><i class="fa fa-map-marker pe-1"></i> : <span class="  ">
                                            @if ($eventDetails->event_location_type == 'physical')
                                                {{ $eventDetails->event_city }}, {{ $eventDetails->event_state }},
                                                {{ $eventDetails->event_country }}
                                            @else
                                                {{ $eventDetails->virtual_event_link }}
                                            @endif
                                        </span></li>
                                </ul>
                                <div class="mb-2 mt-3">
                                    <span class="d-inline-block fs-6 fw-500  me-2 ">
                                        <span class="text-dark fs-6 me-1">₹ </span>:
                                        <span class="d-none">
                                            <span class="primary-color"> 20,990</span>
                                            <span class="col-fade fs-16  text-decoration-line-through text-muted">₹23,990
                                                <span class="ms-2 fs-6 font-600 color-green">70% Off</span>
                                            </span>
                                        </span>
                                    </span>
                                    @if ($eventDetails->ticket_type == 'Paid')
                                        <span
                                            class=" w-600 fs-6 common-pills">{{ $eventDetails->ticket_price - $eventDetails->discount_amount }}</span>
                                        <span>Discount :
                                            {{ calculate_percentage($eventDetails->ticket_price, $eventDetails->ticket_price - $eventDetails->discount_amount) }}%</span>
                                        <span>MRP: {{ $eventDetails->ticket_price }}</span>
                                    @else
                                        <span class=" w-600 fs-6 common-pills">Free</span>
                                    @endif

                                </div>
                                {{-- <span class="d-flex align-items-baseline justify-content-end">
                                    <a href="#"
                                        class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3">Click
                                        to Register</a>
                                </span> --}}
                                @php
                                    $curParticipants = count($eventDetails->participants);
                                    $participantExists = false;
                                @endphp
                                @if ($eventDetails->ticket_type == 'Paid')
                                    {{-- if the event is paid then the conditions will check event is not ended and not full then the add to cart and purchasenow options will display --}}
                                    @if (
                                        $eventEndTime->greaterThanOrEqualTo($currentTime) &&
                                            ($registrationClosedTime->greaterThanOrEqualTo($currentTime) || !$eventDetails->is_registration_closed))
                                        {{-- if the event is not a past event  --}}
                                        @if ($eventDetails->capacity == 'unlimited' || $eventDetails->capacity > $curParticipants)

                                            @if (Auth::User())
                                                @php
                                                    // Get the authenticated user's ID
                                                    $userId = Auth::User()->u_id;

                                                    // Check if the authenticated user is in the participants list
                                                    foreach ($eventDetails->participants as $participant) {
                                                        if (
                                                            $participant->p_user_id == $userId &&
                                                            $participant->p_is_participant
                                                        ) {
                                                            $participantExists = true;
                                                            break; // Exit the loop early if found
                                                        }
                                                    }
                                                @endphp
                                                @if (!$participantExists)
                                                    {{-- user is not participated --}}
                                                    <div class="card mt-4">
                                                        <h5 class="card-header">Registration</h5>
                                                        <div class="card-body">
                                                            <h5 class="card-title">Approval Not Required</h5>
                                                            <p class="card-text">Welcome! To join the event, please
                                                                complete the purchase
                                                                below..
                                                            </p>
                                                            <div class="d-flex justify-content-between gap-2">
                                                                <span class="w-50" id="addToCartBtnWrapper">
                                                                    @if (isset($eventInCart) && $eventInCart)
                                                                        <span
                                                                            class="shop-btn read-more text-center d-block w-100  cursor-pointer go-to-cart">Go
                                                                            To
                                                                            Cart</span>
                                                                    @else
                                                                        <span
                                                                            onclick="addToCart({{ $eventDetails['event_id'] }})"
                                                                            class="shop-btn read-more text-center d-block w-100  cursor-pointer"
                                                                            data-bs-toggle="offcanvas"
                                                                            data-bs-target=".cart-offcanvas">Add
                                                                            To
                                                                            Cart</span>
                                                                    @endif
                                                                </span>
                                                                <a href="/product-checkout/{{ Crypt::encryptString($eventDetails['event_id']) }}/event"
                                                                    class="shop-btn read-more text-center d-block w-50 cursor-pointer">Buy
                                                                    Now</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    {{-- user already participated --}}
                                                    <div class="card mt-4">
                                                        <h5 class="card-header">Registration</h5>
                                                        <div class="card-body">
                                                            <h5 class="card-title text-danger">Thank you for
                                                                participating
                                                            </h5>
                                                            <!-- Changed to "Sold Out" with a red color -->
                                                            <p class="card-text">You have already Registered.</p>
                                                            {{-- <button class="btn btn-secondary w-100" disabled></button> --}}
                                                            <!-- Disabled button with "Sold Out" label -->
                                                        </div>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="card mt-4">
                                                    <h5 class="card-header">Registration</h5>
                                                    <div class="card-body">
                                                        <h5 class="card-title">Approval Not Required</h5>
                                                        <p class="card-text">Welcome! To join the event, please
                                                            complete the purchase
                                                            below..
                                                        </p>
                                                        <div class="d-flex justify-content-between gap-2">
                                                            <span class="w-50" id="addToCartBtnWrapper">
                                                                @if (isset($eventInCart) && $eventInCart)
                                                                    <span
                                                                        class="shop-btn read-more text-center d-block w-100  cursor-pointer go-to-cart">Go
                                                                        To
                                                                        Cart</span>
                                                                @else
                                                                    <span
                                                                        onclick="addToCart({{ $eventDetails['event_id'] }})"
                                                                        class="shop-btn read-more text-center d-block w-100  cursor-pointer"
                                                                        data-bs-toggle="offcanvas"
                                                                        data-bs-target=".cart-offcanvas">Add
                                                                        To
                                                                        Cart</span>
                                                                @endif
                                                            </span>
                                                            <a href="/product-checkout/{{ Crypt::encryptString($eventDetails['event_id']) }}/event"
                                                                class="shop-btn read-more text-center d-block w-50 cursor-pointer">Buy
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <div class="card mt-4">
                                                <h5 class="card-header">Registration</h5>
                                                <div class="card-body">
                                                    <h5 class="card-title text-danger">Sold Out</h5>
                                                    <!-- Changed to "Sold Out" with a red color -->
                                                    <p class="card-text">Unfortunately, this event is fully booked and no
                                                        further
                                                        registrations can be accepted.</p>
                                                    <button class="btn btn-secondary w-100" disabled>Sold Out</button>
                                                    <!-- Disabled button with "Sold Out" label -->
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        {{-- past event --}}
                                        <div class="card mt-4">
                                            <h5 class="card-header">Registration</h5>
                                            <div class="card-body">
                                                <h5 class="card-title text-danger">Closed</h5>
                                                <!-- Changed to "Sold Out" with a red color -->
                                                <p class="card-text">The event is already Completed.</p>
                                                {{-- <button class="btn btn-secondary w-100" disabled>Sold Out</button> --}}
                                                <!-- Disabled button with "Sold Out" label -->
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    @if (
                                        $eventEndTime->greaterThanOrEqualTo($currentTime) &&
                                            ($registrationClosedTime->greaterThanOrEqualTo($currentTime) || !$eventDetails->is_registration_closed))
                                        {{-- if the event is not a past event  --}}
                                        @if ($eventDetails->capacity == 'unlimited' || $eventDetails->capacity > $curParticipants)
                                            {{-- check whether approval required or not --}}
                                            @if (!$eventDetails->is_approval_required)
                                                {{-- if  approval not required --}}
                                                {{-- check session logged in or not --}}
                                                @if (Auth::User())
                                                    @php
                                                        // Get the authenticated user's ID
                                                        $userId = Auth::User()->u_id;

                                                        // Check if the authenticated user is in the participants list
                                                        foreach ($eventDetails->participants as $participant) {
                                                            if (
                                                                $participant->p_user_id == $userId &&
                                                                $participant->p_is_participant
                                                            ) {
                                                                $participantExists = true;
                                                                break; // Exit the loop early if found
                                                            }
                                                        }
                                                    @endphp
                                                    @if (!$participantExists)
                                                        {{-- user is not participated --}}
                                                        <div class="card mt-4">
                                                            <h5 class="card-header">Registration</h5>
                                                            <div class="card-body">
                                                                <h5 class="card-title">Approval Not Required</h5>
                                                                <p class="card-text">Welcome! To join the event, please
                                                                    register
                                                                    below..
                                                                </p>
                                                                <button type="button"
                                                                    class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#joinConfirmationModal">One
                                                                    Click
                                                                    Register</button>
                                                            </div>
                                                        </div>
                                                    @else
                                                        {{-- user already participated --}}
                                                        <div class="card mt-4">
                                                            <h5 class="card-header">Registration</h5>
                                                            <div class="card-body">
                                                                <h5 class="card-title text-danger">Thank you for
                                                                    participating
                                                                </h5>
                                                                <!-- Changed to "Sold Out" with a red color -->
                                                                <p class="card-text">You have already Registered.</p>
                                                                {{-- <button class="btn btn-secondary w-100" disabled></button> --}}
                                                                <!-- Disabled button with "Sold Out" label -->
                                                            </div>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="card mt-4">
                                                        <h5 class="card-header">Registration</h5>
                                                        <div class="card-body">
                                                            <h5 class="card-title">No Approval Required</h5>
                                                            <p class="card-text">Welcome! To join the event, please
                                                                register
                                                                below..
                                                            </p>
                                                            <button
                                                                class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#loginModal">Register</button>
                                                        </div>
                                                    </div>
                                                @endif
                                            @else
                                                @if (Auth::User())
                                                    @php
                                                        // Get the authenticated user's ID
                                                        $userId = Auth::User()->u_id;

                                                        // Check if the authenticated user is in the participants list
                                                        foreach ($eventDetails->participants as $participant) {
                                                            if (
                                                                $participant->p_user_id == $userId &&
                                                                $participant->p_is_participant &&
                                                                $participant->p_approval_status == 'Approved'
                                                            ) {
                                                                $participantExists = true;
                                                                break; // Exit the loop early if found
                                                            } elseif (
                                                                $participant->p_user_id == $userId &&
                                                                $participant->p_is_participant &&
                                                                $participant->p_approval_status == 'Pending'
                                                            ) {
                                                                $pendingApproval = true;
                                                                break; // Exit the loop early if found
                                                            }
                                                        }
                                                    @endphp
                                                    {{-- if approval required --}}
                                                    @if (!$participantExists)
                                                    {{-- if the participant registered and approval pending --}}
                                                        @if (isset($pendingApproval) && $pendingApproval)
                                                            <div class="card mt-4">
                                                                <h5 class="card-header">Registration</h5>
                                                                <div class="card-body">
                                                                    <h5 class="card-title text-danger">Thank you for
                                                                        participating
                                                                    </h5>
                                                                    <!-- Changed to "Sold Out" with a red color -->
                                                                    <p class="card-text">Your approval is pending.</p>
                                                                    {{-- <button class="btn btn-secondary w-100" disabled></button> --}}
                                                                    <!-- Disabled button with "Sold Out" label -->
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="card mt-4">
                                                                <h5 class="card-header">Registration</h5>
                                                                <div class="card-body">
                                                                    <h5 class="card-title">Approval Required</h5>
                                                                    <p class="card-text">Your registration is subject to
                                                                        approval by
                                                                        the
                                                                        host.
                                                                    </p>
                                                                    <button
                                                                        class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#joinConfirmationModal">Request to
                                                                        Join</button>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        {{-- user already participated --}}
                                                        <div class="card mt-4">
                                                            <h5 class="card-header">Registration</h5>
                                                            <div class="card-body">
                                                                <h5 class="card-title text-danger">Thank you for
                                                                    participating
                                                                </h5>
                                                                <!-- Changed to "Sold Out" with a red color -->
                                                                <p class="card-text">You have already Registered.</p>
                                                                {{-- <button class="btn btn-secondary w-100" disabled></button> --}}
                                                                <!-- Disabled button with "Sold Out" label -->
                                                            </div>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="card mt-4">
                                                        <h5 class="card-header">Registration</h5>
                                                        <div class="card-body">
                                                            <h5 class="card-title">Approval Required</h5>
                                                            <p class="card-text">Your registration is subject to approval
                                                                by
                                                                the host.
                                                            </p>
                                                            <button
                                                                class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#loginModal">Request to
                                                                Join</button>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                        @else
                                            <div class="card mt-4">
                                                <h5 class="card-header">Registration</h5>
                                                <div class="card-body">
                                                    <h5 class="card-title text-danger">Sold Out</h5>
                                                    <!-- Changed to "Sold Out" with a red color -->
                                                    <p class="card-text">Unfortunately, this event is fully booked and no
                                                        further
                                                        registrations can be accepted.</p>
                                                    <button class="btn btn-secondary w-100" disabled>Sold Out</button>
                                                    <!-- Disabled button with "Sold Out" label -->
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        {{-- past event --}}
                                        <div class="card mt-4">
                                            <h5 class="card-header">Registration</h5>
                                            <div class="card-body">
                                                <h5 class="card-title text-danger">Closed</h5>
                                                <!-- Changed to "Sold Out" with a red color -->
                                                <p class="card-text">The event is already Completed.</p>
                                                {{-- <button class="btn btn-secondary w-100" disabled>Sold Out</button> --}}
                                                <!-- Disabled button with "Sold Out" label -->
                                            </div>
                                        </div>

                                    @endif
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 pe-0 ">
                    <div class="main-slider-area ">
                        <div class="blog-details-right-area ">
                            <div class="blog-widget author-right-side recent-post-widget pt-20" data-aos="fade-up"
                                data-aos-duration="1200">
                                <ul>
                                    @forelse ($recentFutureEvents as $item)
                                        <li>
                                            <a href="blog-details-right-sidebar.html">
                                                <img src="{{ asset('assets/event_images') }}/{{ $eventDetails->event_banner_folder }}/{{ $item->event_banner }}"
                                                    alt="Image">
                                                <h3>{{ $item->event_title }}</h3>
                                            </a>
                                        </li>
                                    @empty
                                        <li>
                                            <a>
                                                {{-- <img src="assets/img/blog/blog-11.jpg" alt="Image"> --}}
                                                <h3>No other events here</h3>
                                            </a>
                                        </li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>

    {{-- events by host --}}


    {{-- related start --}}
    {{-- Join Request confirmation modal  --}}
    <div class="modal" tabindex="-1" id="joinConfirmationModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Joining</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>By clicking "Join", you agree to share your details with the event host. Do you
                        wish to proceed?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">cancel</button>
                    @if ($eventDetails->is_approval_required)
                        <button type="button" class="btn btn-primary"
                            onclick="addParticipant('request')">Request</button>
                    @else
                        <button type="button" class="btn btn-primary" onclick="addParticipant('join')">Join</button>
                    @endif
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
                            <button type="submit" id="submitLoginForm"
                                class="shop-btn default-btn  text-center border-1 d-block w-100 mt-4 pt-3 pb-3">Sign
                                In </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas offcanvas-end off-40 cart-offcanvas  " tabindex="-1" id="offcanvasRight"
        aria-labelledby="offcanvasRightLabel" style="visibility: hidden;" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasRightLabel"></h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="epic-custom-body" id="offcanvasPartialWrapper">

                @if (isset($cart))
                    @include('frontend.Partials.cart_offcanvas_partial', ['cart' => $cart])
                @endif

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Pass the session value from PHP to JavaScript
        const sessionCheck = @json(session('demo'));

        if (sessionCheck) {
            $(document).ready(function() {
                alert(1);
                $('#joinConfirmationModal').modal('show');
            });

            // Forget the session in Blade
            @php
                Session::forget('demo');
            @endphp
        }
    </script>

    <script>
        var eventId = {{ $eventDetails->event_id }}

        function addParticipant(joinType) {
            if (joinType == 'join') {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "{{ route('add_participant') }}",
                    data: {
                        eventId: eventId
                    },
                    success: function(response) {
                        $('#joinConfirmationModal').modal('hide');
                        // console.log(response);
                        if (response.status === 200) {
                            new Notify({
                                status: 'success',
                                title: 'ThankYou  For Joining',
                                text: 'your participation is confirmed',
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
                            // window.location.reload();
                            setInterval(function() {
                                // window.location.href = window.location.origin +
                                //     "/events/";
                                window.location.reload();
                            }, 1000);
                            // console.log("success");
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#joinConfirmationModal').modal('hide');
                        if (xhr.status === 400) {
                            Snackbar.show({
                                text: xhr.responseJSON.message,
                                pos: 'bottom-center'
                            });
                            new Notify({
                                status: 'error',
                                title: 'Already Participated',
                                text: xhr.responseJSON.message,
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
                            // console.log("failed");
                        } else {
                            new Notify({
                                status: 'error',
                                title: "An error occurred.",
                                text: ' An error occurred. Please try again.',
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
                            Snackbar.show({
                                text: 'An error occurred. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.log("error");
                        }
                    }
                });
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "{{ route('add_participant') }}",
                    data: {
                        eventId: eventId
                    },

                    success: function(response) {
                        $('#joinConfirmationModal').modal('hide');
                        if (response.status === 200) {
                            new Notify({
                                status: 'success',
                                title: 'ThankYou  For Your Interest',
                                text: 'your participation is submitted to the Host for approval',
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
                            // window.location.reload();
                            setInterval(function() {
                                // window.location.href = window.location.origin +
                                //     "/events/";
                                window.location.reload();
                            }, 1000);
                            // console.log("success");
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#joinConfirmationModal').modal('hide');
                        if (xhr.status === 400) {
                            Snackbar.show({
                                text: xhr.responseJSON.message,
                                pos: 'bottom-center'
                            });
                            new Notify({
                                status: 'error',
                                title: 'Already Participated',
                                text: xhr.responseJSON.message,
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
                            // console.log("failed");
                        } else {
                            new Notify({
                                status: 'error',
                                title: "An error occurred.",
                                text: ' An error occurred. Please try again.',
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
                            Snackbar.show({
                                text: 'An error occurred. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.log("error");
                        }
                    }
                });
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            // $('#phNum').focus();
            $('#phNum').keypress(function(e) {
                $('#phNum').removeClass('is-invalid');
            });
            $('#user_password').keypress(function(e) {
                $('#user_password').removeClass('is-invalid');
            });
            $('#submitLoginForm').click(function(e) {
                e.preventDefault();
                var inputVal = $('#phNum').val().trim();
                var password = $('#user_password').val().trim();
                var isValid = false;

                if (inputVal === "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number or Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                    $('#phNum').parent().find('.invalid-feedback').text('');
                    $('#phNum').parent().find('.invalid-feedback').text(
                        'Enter Email or Phone No To Continue');
                    $('#phNum').focus();
                } else {
                    // Check if input is email or phone number
                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (emailRegex.test(inputVal)) {
                        // Valid email
                        isValid = true;
                    } else if (/^\d+$/.test(inputVal)) {
                        // Input contains only digits, check if it's a 10-digit number
                        if (inputVal.length === 10) {
                            isValid = true;
                        } else {
                            Snackbar.show({
                                text: 'Please Enter a Valid 10-digit Phone Number',
                                pos: 'bottom-center'
                            });
                            $('#phNum').addClass('is-invalid');
                            $('#phNum').parent().find('.invalid-feedback').text('');
                            $('#phNum').parent().find('.invalid-feedback').text(
                                'Enter a Valid 10-digit Phone Number');
                            $('#phNum').focus();
                        }
                    } else {
                        Snackbar.show({
                            text: 'Please Enter a Valid Email Address',
                            pos: 'bottom-center'
                        });
                        $('#phNum').addClass('is-invalid');
                        $('#phNum').parent().find('.invalid-feedback').text('');
                        $('#phNum').parent().find('.invalid-feedback').text(
                            'Enter a Valid Email Address');
                        $('#phNum').focus();
                    }

                    if (isValid && password === "") {
                        Snackbar.show({
                            text: 'Please Enter Password To Continue',
                            pos: 'bottom-center'
                        });
                        $('#user_password').addClass('is-invalid');
                        $('#user_password').parent().find('.invalid-feedback').text('');
                        $('#user_password').parent().find('.invalid-feedback').text('Enter Valid Password');
                        $('#user_password').focus();
                        isValid = false;
                    }

                    if (isValid) {
                        $(e.target).text("");
                        $(e.target).attr('disabled', true);
                        $(e.target).append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        // console.log("going to submit the form phase");
                        // $('#ByNumberSignUpForm').submit();ByNumberSignUpForm
                        var formdata = new FormData($('#ByNumberSignUpForm')[0]);
                        $.ajax({
                            type: "POST",
                            url: "{{ route('homepage_login_post', ['source' => 'event_join_request']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                // console.log(response);
                                if (response.status === 200) {
                                    new Notify({
                                        status: 'success',
                                        title: 'Successfully Logged In',
                                        text: 'you have successfully logged in',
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
                                    // window.location.reload();
                                    setInterval(function() {
                                        // window.location.href = window.location.origin +
                                        //     "/events/";
                                        window.location.reload();
                                    }, 1000);
                                    // console.log("success");
                                } else if (response.status === 400) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: 'User id and password didnot matched.',
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User Id and Password Doesn't match",
                                        text: 'Please Enter Valid User Id and Password',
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
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    // console.log("failed");
                                } else if (response.status === 404) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: "User id didn't found in database.",
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User id didn't found in database.",
                                        text: 'Please Enter Valid User Id and Password',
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
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    // console.log("failed");
                                }
                            },
                            error: function(xhr, status, error) {
                                new Notify({
                                    status: 'error',
                                    title: "An error occurred.",
                                    text: ' An error occurred. Please try again.',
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
                                Snackbar.show({
                                    text: 'An error occurred. Please try again.',
                                    pos: 'bottom-center'
                                });
                                $(e.target).text("Sign In");
                                $(e.target).attr('disabled', false);
                                // console.log("error");
                            }
                        });
                    }
                }
            });
        });
    </script>
    <script>
        function addToCart(itemId) {
            $.ajax({
                url: '/add-to-cart-update-offcanvas/' + itemId + '/event',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: itemId
                },
                success: function(response) {
                    if (response.status === 200) {
                        $(`#addToCartBtnWrapper`).html(
                            `<span class="shop-btn read-more text-center d-block w-100  cursor-pointer go-to-cart">Go
                                    To
                                    Cart</span>`
                        )
                        if (response.cartCount) {
                            $(`#cartCounterText`).text(response.cartCount);
                        }
                        $('#offcanvasPartialWrapper').html(response.offCanvasHtml);


                    }
                    console.log("Response:", response);
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
