@extends('frontend.layout.master_layout2')
@section('main-content')
<section class="container-fluid bg-blue ps-0 pe-0 mb-4 ">
    <div class="common-header d-flex justify-content-between ">
        <div class=" d-flex flex-column justify-content-evenly    pt-3 w-63 ">
            <div class="d-flex flex-column justify-content-evenly  gap-2  upper-section ">
                <h1 class="  text-white mb-0 ">Infographics for Autism Motivation</h1>
                <p class="fs-6  text-white  mb-3">
                    Get inspired with your daily Autism motivation. </p>

                <div class="blog-details-right-area   mb-1">
                    <div class="blog-widget mt-0 blog-widget2 search-widget bg-none" data-aos="fade-up"
                        data-aos-duration="800">
                        <form class="search-form  d-flex gap-2 mb-2">
                            <input type="search" class="form-control height-50  border-0"
                                placeholder="Search by List title">
                            <input type="text" id="calender" class="form-control height-50  border-1p"
                                placeholder="Select the dates">
                            <button class="submit-btn  top-auto" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </form>
                        <p class="text-white fonts-14 mt-2">You searched for </span><span
                                class="text-main-color w-600 ms-2">lorem</span> <span
                                class="common-pills4 ms-2">reset</span></p>
                    </div>
                </div>
            </div>
            <div class="heading-dropdown d-flex  justify-content-between align-items-center w-100  bg-light-blue mt-auto"
                data-aos="fade-up" data-aos-duration="1200">
                <div class="left-heading ">
                    <div class="page-info-rank  ">
                        <a href="{{route('Index')}}" class=" text-decoration-none text-white">Home</a>
                        <a class=" text-decoration-none" href="#">Events</a>
    
                    </div>
                </div>
                <div class="right-heading">
                    <div class="form-group ">
                        <select class="d-block bg-transparent text-white border-0 ">
                            <option class="bg-blue" value="latest first ">Filter</option>
                            <option class="bg-blue" value="latest first">oldest First</option>
                            <option class="bg-blue" value="latest first">Latest First</option>
                            <option class="bg-blue" value="latest first">Latest First</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>
       
        <div class="right-banner-img w-37">
            <img class="header-banner-img" src="{{ asset('assets-frontend/img/blog/blog-7.jpg') }}" alt="">
        </div>
    </div>
</section>

    <div class="container-fluid py-2 mt-5">

        <!-- Tabs Navigation -->

        <!-- Tabs Content -->

        <div class="row g-4">

            <div class="col-lg-3 order-lg-0 order-1">
                <div class="filter-card">
                    <h1 class="filter-title">Filter</h1>
                    <div class="filter-inner">
                        <div class="filter-box">
                            <div class=" mb-3 all-event-cards lg-all-event-cards">
                                <ul class="nav nav-tabs d-flex justify-content-between align-items-center" id="eventsTab"
                                    role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active " id="upcoming-tab" data-bs-toggle="tab"
                                            data-bs-target="#upcoming" type="button" role="tab"
                                            aria-controls="upcoming" aria-selected="true">Upcoming Events</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link " id="past-tab" data-bs-toggle="tab" data-bs-target="#past"
                                            type="button" role="tab" aria-controls="past" aria-selected="false"
                                            tabindex="-1">Past Events</button>
                                    </li>
                                </ul>
                            </div>

                        </div>
                        <!-- box end  -->
                    </div>
                </div>
            </div>


            <div class="col-lg-9 order-0 order-lg-1">
                <div class=" mb-3 all-event-cards responsive-all-event-cards">
                    <ul class="nav nav-tabs d-flex justify-content-between align-items-center" id="eventsTab"
                        role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active " id="upcoming-tab" data-bs-toggle="tab"
                                data-bs-target="#upcoming" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="true">Upcoming Events</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link " id="past-tab" data-bs-toggle="tab" data-bs-target="#past"
                                type="button" role="tab" aria-controls="past" aria-selected="false"
                                tabindex="-1">Past Events</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="eventsTabContent">
                    <!-- Upcoming Events Tab -->
                    <div class="tab-pane fade show active" id="upcoming" role="tabpanel"
                        aria-labelledby="upcoming-tab">
                        <div class="container-fluid p-0">
                            <div class="row mb-4  me-2 justify-content-start align-items-center border-1">
                                <div class="col-lg-8">
                                    <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                                </div>
                                <div class="col-lg-3">

                                    <div class="right-heading ">
                                        <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                            <label for="short ">Short By</label>
                                            <select class="d-block mt-2 mb-2">
                                                <option value="latest first">Relevance</option>
                                                <option value="latest first">Popularity</option>
                                                <option value="latest first">Price -- Low to High</option>
                                                <option value="latest first">Price -- High to Low</option>
                                                <option value="latest first">Newest First</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-1 goc-d-sm-none text-end">
                                    <div class="list-grid-div">
                                        <span class="me-3 list-grid-icon active" onclick="gocCard()" id="gocGrid"><i
                                                class="fa  fa-th-large"></i></span>
                                        <span class="list-grid-icon" onclick="gocList()" id="gocList"><i
                                                class="fa  fa-list "></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="serach-result-product list-layout" id="searchResultProduct">
                                <div class="row">
                                    @php
                                        // dd($allEvent);
                                        // Sort events by 'event_start_timing' in ascending order
                                        $sortedEvents = $allEvent->sortBy(function ($event) {
                                            return \Carbon\Carbon::parse($event->event_start_timing);
                                        });
                                        // Sort events by 'event_start_timing' in descending order
                                        $descSortedEvents = $allEvent->sortByDesc(function ($event) {
                                            return \Carbon\Carbon::parse($event->event_start_timing);
                                        });

                                        $previousDate = null; // To keep track of the last date displayed
                                        $today = \Carbon\Carbon::today();
                                        $tomorrow = \Carbon\Carbon::tomorrow();
                                        $yesterday = \Carbon\Carbon::yesterday();
                                    @endphp
                                    @forelse($sortedEvents as $item)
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
                                        {{-- Only display the card if the event is in the future --}}
                                        @if ($eventEndTime->greaterThanOrEqualTo($currentTime))
                                            {{-- Display the date and day name if it's different from the previous one --}}
                                            @if ($previousDate !== $eventDate)
                                                <h5 class="mt-4">{{ $formattedDate }}</h5>
                                                @php
                                                    $previousDate = $eventDate; // Update the previous date
                                                @endphp
                                            @endif
                                            <div class="col-lg-4 ps-0    gList">
                                                <div class="sensory-product-card-container">
                                                    <div
                                                        class="sen-product-img-container position-relative d-flex align-items-center justify-content-center">
                                                        <a
                                                            href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"><img
                                                                src="{{ asset('assets/event_images') }}/{{ $item->event_banner_folder }}/{{ $item->event_banner }}"
                                                                class="sensory-product-img" alt="sensory-product"
                                                                title="sensory-product"></a>
                                                        <div class="product-wish">
                                                            <a href="product-inner.php" class="text-decoration-none"><i
                                                                    class="fa fa-heart wish-icon"></i></a>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="sen-product-text-container d-flex flex-column justify-content-between align-items-start">
                                                        <a href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"
                                                            class="sen-product-name text-decoration-none">{{ $item->event_title }}</a>
                                                        <div class="mb-1">
                                                            <div class="d-flex align-items-center">
                                                                <div class="text-success me-2">
                                                                    {{-- need to updated by srinath --}}
                                                                    {{-- you just have to make the green color blink (continuously) --}}
                                                                    <span class="dot"
                                                                        style="width: 10px; height: 10px; background-color: {{ $currentTime > $eventStartTime && $currentTime < $eventEndTime ? 'green' : 'orange' }}; border-radius: 50%; display: inline-block;"></span>
                                                                </div>
                                                                <small>{{ $eventStartTime->format('h:i A') }} UST -
                                                                    {{ $eventEndTime->format('h:i A') }} UST
                                                                    {{ $currentTime > $eventStartTime && $currentTime < $eventEndTime ? 'Live' : null }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-1">
                                                            <i class="fa fa-user me-1"></i>
                                                            <span>{{ $item->participants[0]->p_f_name . ' ' . $item->participants[0]->p_l_name }}</span>
                                                        </div>
                                                        <p class="sen-product-sub text-muted">
                                                            {{ $item->event_location_type == 'physical' ? 'Location:' . $item->event_city . ', ' . $item->event_country : 'Event Link: ' . $item->virtual_event_link }}
                                                            {{-- Location: {{$item->event_city?$item->event_city.",":null}} {{$item->event_city?$item->event_city.".":null}} --}}
                                                        </p>
                                                        @php
                                                            // dd(count($item->participants));
                                                            // foreach ($item->participants as $key => $value) {
                                                            //     # code...
                                                            //     dd($value->user);
                                                            // }
                                                        @endphp
                                                        <div class="mb-2">
                                                            <span class="icon-group"
                                                                style="position: relative; margin-top:20px;">
                                                                @forelse ($item->participants->take(3) as $user)
                                                                    {{-- need to updated by srinath --}}
                                                                    {{-- refer lu.ma how they have shown users in the event card 3icons,+number --}}
                                                                    @if (isset($user->user->profile_image) && trim($user->user->profile_image) != '')
                                                                        <img src="{{ asset('assets/profile_image') }}/{{ $user->user->profile_image }}"
                                                                            alt="user icon" style="left: 0;"
                                                                            height="20" width="20">
                                                                    @else
                                                                        <i class="fa fa-user-circle"
                                                                            style="font-size: 20px; position: absolute; left: 0;"></i>
                                                                    @endif
                                                                @empty
                                                                @endforelse
                                                                @if (count($item->participants) > 3)
                                                                    <span>+{{ count($item->participants) - 3 }}</span>
                                                                @endif
                                                            </span>

                                                        </div>
                                                        <a href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"
                                                            class="shop-btn read-more text-center d-block w-150">View-Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @empty
                                        <p>No events available.</p>
                                    @endforelse
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
                        <div class="container-fluid ps-2 pe-2">
                            <div class="row mb-4   me-2 justify-content-start align-items-center border-1">
                                <div class="col-lg-8">

                                    <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                                </div>
                                <div class="col-lg-3">

                                    <div class="right-heading ">
                                        <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                            <label for="short ">Short By</label>
                                            <select class="d-block mt-2 mb-2">
                                                <option value="latest first">Relevance</option>
                                                <option value="latest first">Popularity</option>
                                                <option value="latest first">Price -- Low to High</option>
                                                <option value="latest first">Price -- High to Low</option>
                                                <option value="latest first">Newest First</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-1 goc-d-sm-none text-end">
                                    <div class="list-grid-div">
                                        <span class="me-3 list-grid-icon active" onclick="gocCard()" id="gocGrid"><i
                                                class="fa  fa-th-large"></i></span>
                                        <span class="list-grid-icon" onclick="gocList()" id="gocList"><i
                                                class="fa  fa-list "></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="serach-result-product list-layout" id="searchResultProduct">
                                <div class="row">
                                    @forelse($descSortedEvents as $item)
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
                                        {{-- Only display the card if the event is in the future --}}
                                        @if ($eventEndTime->lessThan($currentTime))
                                            {{-- Display the date and day name if it's different from the previous one --}}
                                            @if ($previousDate !== $eventDate)
                                                <h5 class="mt-4">{{ $formattedDate }}</h5>
                                                @php
                                                    $previousDate = $eventDate; // Update the previous date
                                                @endphp
                                            @endif
                                            <div class="col-lg-4 ps-0    gList">
                                                <div class="sensory-product-card-container">
                                                    <div
                                                        class="sen-product-img-container position-relative d-flex align-items-center justify-content-center">
                                                        <a
                                                            href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"><img
                                                                src="{{ asset('assets/event_images') }}/{{ $item->event_banner_folder }}/{{ $item->event_banner }}"
                                                                class="sensory-product-img" alt="sensory-product"
                                                                title="sensory-product"></a>
                                                        <div class="product-wish">
                                                            <a href="product-inner.php" class="text-decoration-none"><i
                                                                    class="fa fa-heart wish-icon"></i></a>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="sen-product-text-container d-flex flex-column justify-content-between align-items-start">
                                                        <a href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"
                                                            class="sen-product-name text-decoration-none">{{ $item->event_title }}</a>
                                                        <div class="mb-1">
                                                            <div class="d-flex align-items-center">
                                                                <div class="text-success me-2">
                                                                    <span class="dot"
                                                                        style="width: 10px; height: 10px; background-color: red; border-radius: 50%; display: inline-block;"></span>
                                                                </div>
                                                                <small>{{ $eventStartTime->format('h:i A') }} UST -
                                                                    {{ $eventEndTime->format('h:i A') }} UST Ended</small>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-1">
                                                            <i class="fa fa-user me-1"></i>
                                                            <span>{{ $item->participants[0]->p_f_name . ' ' . $item->participants[0]->p_l_name }}</span>
                                                        </div>
                                                        <p class="sen-product-sub text-muted">
                                                            {{ $item->event_location_type == 'physical' ? 'Location:' . $item->event_city . ', ' . $item->event_country : 'Event Link: ' . $item->virtual_event_link }}
                                                            {{-- Location: {{$item->event_city?$item->event_city.",":null}} {{$item->event_city?$item->event_city.".":null}} --}}
                                                        </p>
                                                        @php
                                                            // dd(count($item->participants));
                                                            // foreach ($item->participants as $key => $value) {
                                                            //     # code...
                                                            //     dd($value->user);
                                                            // }
                                                        @endphp
                                                        <div class="mb-2">
                                                            <span class="icon-group"
                                                                style="position: relative; margin-top:20px;">
                                                                @forelse ($item->participants->take(3) as $user)
                                                                    {{-- need to updated by srinath --}}
                                                                    {{-- refer lu.ma how they have shown users in the event card 3icons,+number --}}
                                                                    @if (isset($user->user->profile_image) && trim($user->user->profile_image) != '')
                                                                        <img src="{{ asset('assets/profile_image') }}/{{ $user->user->profile_image }}"
                                                                            alt="user icon" style="left: 0;"
                                                                            height="20" width="20">
                                                                    @else
                                                                        <i class="fa fa-user-circle"
                                                                            style="font-size: 20px; position: absolute; left: 0;"></i>
                                                                    @endif
                                                                @empty
                                                                @endforelse
                                                                @if (count($item->participants) > 3)
                                                                    <span>+{{ count($item->participants) - 3 }}</span>
                                                                @endif
                                                            </span>

                                                        </div>
                                                        <a href="{{ route('event_details', Crypt::encryptString($item->event_id)) }}"
                                                            class="shop-btn read-more text-center d-block w-150">View-Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @empty
                                        <p>No events available.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




        </div>


        <!-- Past Events Tab -->






    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.page-title-area').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#datepicker", {
                // Configuration options
                // enableTime: true,
                dateFormat: "d-m-Y",
                mode: "range",
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('#calender', {
                dateFormat: "d-m-Y",
                mode: "range",
            })
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        function gocList(e) {
            $('.gList').addClass('col-lg-12');
            $('.sensory-product-card-container').addClass('d-flex');
            $('#gocList').addClass('active');
            $('#gocGrid').removeClass('active');
        }

        function gocCard(e) {
            $('.gList').removeClass('col-lg-12');
            $('.sensory-product-card-container').removeClass('d-flex');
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
        let userId;
        let eventId;

        function openConfirmationModal(eventIdParam) {
            eventId = eventIdParam; // Store event ID for AJAX call
            $('#confirmationModal').modal('show'); // Show the confirmation modal
        }

        $(document).on('click', '#confirmJoin', function() {
            $.ajax({
                url: "{{ route('add_participant') }}", // Use your POST route URL
                type: 'POST', // Use POST method
                data: {
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    // Handle success (e.g., show a success message)
                    alert('Successfully joined the event!');
                    $('#confirmationModal').modal('hide'); // Hide the modal
                    location.reload()
                },
                error: function(xhr) {
                    // Handle error
                    alert('An error occurred while joining the event. Please try again.');
                }
            });
        });
    </script>
    <script>
        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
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
                            url: "{{ route('homepage_login_post', ['source' => 'add_participant']) }}",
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
                                        window.location.href = window.location.origin +
                                            "/events/";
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
@endsection
