<div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
    <div class="event-list-filter2 d-flex justify-content-start align-items-center gap-3 iebiuqwbo">
        <p class="w-600 mb-0">Search: </p>
        <form method="GET" action="{{ route('event_listing') }}" class="d-flex">
            <input type="text" class="form-control height-30 border-1p" name="participant_search"
                value="{{ request('participant_search') }}" placeholder="Event/ GoC ID/ Name"
                aria-describedby="text" style="font-size: 13px;" id="pastSearchInput">

            <button type="submit" class="default-btn" id="pastSearchButton">
                <i class="bx bx-search"></i>
            </button>

            <!-- Preserve existing filters except pastPage and upcomingPage -->
            @foreach (request()->except(['pastPage', 'upcomingPage', 'participant_search']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <input type="hidden" name="allRegistrationPage" value="1">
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
                        value="{{ route('event_listing', array_merge(request()->except(['upcomingPage', 'pastPage']), ['participant_sort' => 'desc', 'allRegistrationPage' => 1])) }}"
                        {{ request('participant_sort', 'desc') == 'desc' ? 'selected' : '' }}>
                        Latest
                    </option>
                    <option
                        value="{{ route('event_listing', array_merge(request()->except(['upcomingPage', 'pastPage']), ['participant_sort' => 'asc', 'allRegistrationPage' => 1])) }}"
                        {{ request('participant_sort') == 'asc' ? 'selected' : '' }}>
                        Earliest
                    </option>
                </select>

            </div>
            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                    <option
                        value="{{ route('event_listing', array_merge(request()->except(['pastPage', 'upcomingPage']), ['participation_ticket_type' => 'all'])) }}"
                        {{ request('participation_ticket_type', 'all') == 'all' ? 'selected' : '' }}>
                        Filter
                    </option>
                    <option
                        value="{{ route('event_listing', array_merge(request()->except(['pastPage', 'upcomingPage']), ['participation_ticket_type' => 'Free'])) }}"
                        {{ request('participation_ticket_type') == 'Free' ? 'selected' : '' }}>
                        Free
                    </option>
                    <option
                        value="{{ route('event_listing', array_merge(request()->except(['pastPage', 'upcomingPage']), ['participation_ticket_type' => 'Paid'])) }}"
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
        @if (count($allEventsRegistrations))
            <table class="table table-hover table-center mb-0">
                <thead>
                    <tr>
                        <th>Name & ID</th>
                        <th>Type</th>
                        <th>Event Name</th>
                        <th>Event Type</th>
                        <th>Registration Date</th>
                        <th>Approval Status</th>
                        <th>Event Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allEventsRegistrations as $item)
                        <tr>
                            <td>
                                <h2 class="table-avatar">
                                    <a class="avatar avatar-sm me-2 cursor-arrow">
                                        <img class="avatar-img"
                                            src="{{ $item->user->profile_image == ' ' || $item->user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $item->user->profile_image) }}"
                                            alt="User Image">
                                    </a>

                                    <a class="cursor-arrow">{{ $item->user->name }} <br>
                                        <span class="link-primary cursor-arrow">#{{ $item->p_user_id }}</span></a>


                                </h2>
                            </td>
                            <td>
                                <span class="common-pills2 background-0 mt-2">{{ $item->user->designation }}</span>
                            </td>
                            <td>{{ $item->event->event_title }}</td>
                            @if ($item->event->event_location_type == 'physical')
                                <td>In-Person</td>
                            @else
                                <td>Virtual</td>
                            @endif
                            {{-- <td><span class="common-pills2">Parent and Care Givers</span></td> --}}
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                        class="fa fa-circle me-1 fs-7"></i>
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
                                    id="action{{ $item->p_id }}">
                                    @if (!$item->is_checkedin)
                                        @if ($item->event->is_approval_required)
                                            @if ($item->p_approval_status == 'Pending')
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 approval-status"
                                                    onclick="changeApprovalStatus({{ $item->p_id }},'Approved')">
                                                    Approve</p>
                                                <p class="text-btn cursor-pointer  p-2 fs-13 mb-0 badge text-main-color approval-status"
                                                    onclick="changeApprovalStatus({{ $item->p_id }},'Rejected')">
                                                    Reject</p>
                                            @elseif ($item->p_approval_status == 'Approved')
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge ConfirmCheckinModal kjbobwq w-600 userForCheckin"
                                                    data-user-id="{{ $item->p_id }}"
                                                    data-event-id="{{ $item->p_event_id }}">
                                                    Check
                                                    In</p>
                                                {{-- @elseif ($item->p_approval_status == 'Rejected') --}}
                                            @endif
                                        @else
                                            @if (!$item->is_checkedin)
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge ConfirmCheckinModal kjbobwq w-600 userForCheckin"
                                                    data-user-id="{{ $item->p_id }}"
                                                    data-event-id="{{ $item->p_event_id }}">
                                                    Check
                                                    In</p>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                    <!-- <tr>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar avatar-sm me-2 cursor-arrow">
                                    <img class="avatar-img"
                                        src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                        alt="User Image">
                                </a>

                                <a class="cursor-arrow">Dr. Robert Womack <br>
                                    <span class="link-primary cursor-arrow">#AP1236</span></a>


                            </h2>
                        </td>
                        <td>
                            <span class="common-pills2 background-0 mt-2">Parent/Care Giver</span>
                        </td>
                        <td>Lorem ipsum dolor sit</td>
                        <td>In-Person</td>
                        {{-- <td><span class="common-pills2">Parent and Care Givers</span></td> --}}
                        <td>21 Mar 2024, 10:30 AM</td>
                        <td>
                            <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approval Pending</span>
                        </td>
                        <td>Not Checked-in
                        </td>
                        <td>
                            <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600">
                                    Check In</p>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar avatar-sm me-2 cursor-arrow">
                                    <img class="avatar-img"
                                        src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                        alt="User Image">
                                </a>
                                <a class="cursor-arrow">Dr. Patricia Cassidy <br>
                                    <span class="link-primary cursor-arrow">#AP3656</span>
                                </a>
                            </h2>
                        </td>
                        <td>
                            <span class="common-pills2 background-0 mt-2">Parent/Care Giver</span>
                        </td>
                        <td>Lorem ipsum dolor sit</td>
                        <td>In-Person</td>
                        {{-- <td><span class="common-pills2"> Professionals</span></td> --}}
                        <td>28 Mar 2024, 11:40 AM</td>
                        <td>
                            <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approval Pending</span>
                        </td>
                        <td>Not Checked-in
                        </td>
                        <td>
                            <div class="d-flex align-items-center  gap-3 justify-content-evenly">
                                <p
                                    class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 dissable-btn">
                                    Check In</p>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar avatar-sm me-2 cursor-arrow">
                                    <img class="avatar-img"
                                        src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                        alt="User Image">
                                </a>

                                <a class="cursor-arrow">Dr. Robert Womack <br>
                                    <span class="link-primary cursor-arrow">#AP1236</span>
                                </a>

                            </h2>
                        </td>
                        <td>
                            <span class="common-pills2 background-0 mt-2">Parent/Care Giver</span>
                        </td>
                        <td>Lorem ipsum dolor sit</td>
                        <td>In-Person</td>
                        {{-- <td><span class="common-pills2">Parent and Care Givers</span></td> --}}
                        <td>21 Mar 2024, 10:30 AM</td>
                        <td>
                            <span class="badge badge-xs p-2 badge-soft-danger inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Rejected</span>
                        </td>
                        <td>Not Checked-in
                        </td>
                        <td>
                            <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                <p
                                    class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 dissable-btn">
                                    Check In</p>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar avatar-sm me-2 cursor-arrow">
                                    <img class="avatar-img"
                                        src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                        alt="User Image">
                                </a>
                                <a class="cursor-arrow">Dr. Patricia Cassidy <br>
                                    <span class="link-primary cursor-arrow">#AP3656</span>
                                </a>
                            </h2>
                        </td>
                        <td>
                            <span class="common-pills2 background-0 mt-2">Parent/Care Giver</span>

                        </td>
                        <td>Lorem ipsum dolor sit</td>
                        <td>In-Person</td>
                        {{-- <td><span class="common-pills2"> Professionals</span></td> --}}
                        <td>28 Mar 2024, 11:40 AM</td>
                        <td>
                            <span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Auto Approved</span>
                        </td>
                        <td>Not Checked-in
                        </td>
                        <td>
                            <div class="d-flex align-items-center  gap-3 justify-content-evenly">
                                <p
                                    class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 dissable-btn">
                                    Check In</p>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar avatar-sm me-2 cursor-arrow">
                                    <img class="avatar-img"
                                        src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                        alt="User Image">
                                </a>

                                <a class="cursor-arrow">Dr. Robert Womack <br>
                                    <span class="link-primary cursor-arrow">#AP1236</span>
                                </a>

                            </h2>
                        </td>
                        <td>
                            <span class="common-pills2 background-0 mt-2">Parent/Care Giver</span>
                        </td>
                        <td>Lorem ipsum dolor sit</td>
                        <td>In-Person</td>
                        {{-- <td><span class="common-pills2">Parent and Care Givers</span></td> --}}
                        <td>21 Mar 2024, 10:30 AM</td>
                        <td>
                            <span class="badge badge-xs p-2 badge-soft-green inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approved</span>
                        </td>
                        <td>Checked-in
                        </td>
                        <td>
                            <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                <p
                                    class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 dissable-btn">
                                    Check In</p>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar avatar-sm me-2 cursor-arrow">
                                    <img class="avatar-img"
                                        src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                        alt="User Image">
                                </a>
                                <a class="cursor-arrow">Dr. Patricia Cassidy <br>
                                    <span class="link-primary cursor-arrow">#AP3656</span>
                                </a>
                            </h2>
                        </td>
                        <td>
                            <span class="common-pills2 background-0 mt-2">Parent/Care Giver</span>
                        </td>
                        <td>Lorem ipsum dolor sit</td>
                        <td>Virtual</td>
                        {{-- <td><span class="common-pills2"> Professionals</span></td> --}}
                        <td>28 Mar 2024, 11:40 AM</td>
                        <td>
                            <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approval Pending</span>
                        </td>
                        <td>Self Checked-in
                        </td>
                        <td>
                            <div class="d-flex align-items-center  gap-3 justify-content-evenly">
                                {{-- <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 dissable-btn">
                                    Check In</p> --}}

                            </div>
                        </td>
                    </tr> -->

                </tbody>
            </table>
        @endif
    </div>
</div>
