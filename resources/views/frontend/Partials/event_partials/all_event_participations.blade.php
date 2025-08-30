@if (count($allEventsParticipations))
    <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
        <div class="event-list-filter2 d-flex justify-content-start align-items-center gap-3 iebiuqwbo">
            <p class="w-600 mb-0">Search: </p>
            <form method="GET" action="{{ route('event_participating') }}" class="d-flex">
                <input type="text" class="form-control height-30 border-1p" name="participant_search"
                    value="{{ request('participant_search') }}" placeholder="Event/ GoC ID/ Name" aria-describedby="text"
                    style="font-size: 13px;" id="pastSearchInput">

                <button type="submit" class="default-btn" id="pastSearchButton">
                    <i class="bx bx-search"></i>
                </button>

                <!-- Preserve existing filters except pastPage and upcomingPage -->
                @foreach (request()->except(['pastPage', 'upcomingPage', 'participant_search']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <input type="hidden" name="allParticipationPage" value="1">
            </form>

            <p class="fs-12   d-block qbfqeoufokwjd">Showing 1–9 of 26 results</p>
        </div>
        <div class="rp d-flex justify-content-end align-items-center gap-3">

            <div class="right-heading d-flex align-items-center gap-2">
                {{-- <p class="w-600 mb-0">From: </p>
                <input type="date" class="form-control height-30 border-1p me-3" id="pure-date" aria-describedby="date-design-prepend">
                <p class="w-600 mb-0">To: </p> --}}
                <input type="date" class="form-control height-30 border-1p me-3" id="pure-date"
                    aria-describedby="date-design-prepend">

                <div class="form-group d-flex justify-content-start align-items-center gap-2">

                    <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                        <option
                            value="{{ route('event_participating', array_merge(request()->except(['upcomingPage', 'pastPage']), ['participant_sort' => 'desc', 'allParticipationPage' => 1])) }}"
                            {{ request('participant_sort', 'desc') == 'desc' ? 'selected' : '' }}>
                            Latest
                        </option>
                        <option
                            value="{{ route('event_participating', array_merge(request()->except(['upcomingPage', 'pastPage']), ['participant_sort' => 'asc', 'allParticipationPage' => 1])) }}"
                            {{ request('participant_sort') == 'asc' ? 'selected' : '' }}>
                            Earliest
                        </option>
                    </select>

                </div>
                <div class="form-group d-flex justify-content-start align-items-center gap-2">

                    <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                        <option
                            value="{{ route('event_participating', array_merge(request()->except(['pastPage', 'upcomingPage']), ['participation_ticket_type' => 'all'])) }}"
                            {{ request('participation_ticket_type', 'all') == 'all' ? 'selected' : '' }}>
                            Filter
                        </option>
                        <option
                            value="{{ route('event_participating', array_merge(request()->except(['pastPage', 'upcomingPage']), ['participation_ticket_type' => 'Free'])) }}"
                            {{ request('participation_ticket_type') == 'Free' ? 'selected' : '' }}>
                            Free
                        </option>
                        <option
                            value="{{ route('event_participating', array_merge(request()->except(['pastPage', 'upcomingPage']), ['participation_ticket_type' => 'Paid'])) }}"
                            {{ request('participation_ticket_type') == 'Paid' ? 'selected' : '' }}>
                            Paid
                        </option>
                    </select>

                </div>
            </div>



        </div>
    </div>
    <div class="custom-new-table">
        <div class="table-responsive">
            <table class="table table-hover table-center mb-0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Event Name</th>
                        <th>Type</th>
                        <th>Registration Date</th>
                        <th>Approval Status</th>
                        <th>Event Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allEventsParticipations as $item)
                        <tr>
                            <td>
                                <h2 class="table-avatar">
                                    <a class="avatar avatar-sm me-2 cursor-arrow">
                                        <img class="event-img"
                                            src="{{ $item->user->profile_image == ' ' || $item->user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $item->user->profile_image) }}"
                                            alt="User Image">
                                    </a>



                                </h2>
                            </td>
                            <td>{{ $item->event->event_title }}</td>
                            @if ($item->event->event_location_type == 'physical')
                                <td>In-Person</td>
                            @else
                                <td>Virtual</td>
                            @endif

                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"
                                    id="approvalstatus{{ $item->p_id }}"><i class="fa fa-circle me-1 fs-7"></i>
                                    @if (!$item->is_checkedin)
                                        @if ($item->event->is_approval_required)
                                            {{ $item->p_approval_status }}
                                        @else
                                            Not Required
                                        @endif
                                    @else
                                        CheckedIn
                                    @endif
                                </span>
                            </td>
                            <td>
                                @if (\Carbon\Carbon::parse($item->event->event_end_timing)->isPast())
                                    Past
                                @else
                                    Upcoming
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center  gap-2 justify-content-evenly"
                                    id="actionbtn{{ $item->p_id }}">
                                    @if (\Carbon\Carbon::parse($item->event->event_start_timing)->isPast())
                                        @if (!$item->is_checkedin)
                                            @if ($item->event->is_approval_required)
                                                @if ($item->p_approval_status == 'Approved')
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                        data-p-id="{{ $item->p_id }}"
                                                        data-event-id="{{ $item->event->event_id }}">
                                                        Self Check-In</p>
                                                @endif
                                            @else
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    data-p-id="{{ $item->p_id }}"
                                                    data-event-id="{{ $item->event->event_id }}">
                                                    Self Check-In</p>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="col-xl-12  ps-0  gList">
        <div
            class="sensory-product-card-container event-card d-flex justify-content-center align-items-center">
            <div class="text-center mb-5" id="no-address">
                <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}"
                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                    style="width:60px;height:60px">
                </img>
                <h5 class="mt-2">No Participation Yet.</h5>
                <p class="text-muted mb-0">Once you participate in an event, you will find them here.</p>
            </div>

        </div>
    </div>
@endif
