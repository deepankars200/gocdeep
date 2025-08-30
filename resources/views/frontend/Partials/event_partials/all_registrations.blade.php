<div class="w-100 d-flex flex-column">
    @if ($allRegistration->count())
        <div class="event-filter d-flex mb-4   justify-content-start align-items-center border-1 py-3">
            <div class="event-list-filter d-flex justify-content-start align-items-center gap-3">
                <p class="event-list-filter-item active mb-0">All</p>
                <p class="event-list-filter-item mb-0">Approval Pending</p>
                <p class="event-list-filter-item mb-0">Cancelled</p>
                <span class="font-14   d-block">Showing 1–9 of 26 results</span>
            </div>

        </div>
        <div class="custom-new-table">
            <div class="table-responsive">
                <table class="table table-hover table-center mb-0">
                    <thead>
                        <tr>
                            <th>Name & ID</th>
                            <th>Type</th>
                            <th>Registration Date</th>
                            <th>Approval Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allRegistration as $item)
                            <tr>

                                <td>
                                    <h2 class="table-avatar">
                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                            <img class="avatar-img"
                                                src="{{ $item->user->profile_image == ' ' || $item->user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $item->user->profile_image) }}"
                                                alt="User Image">
                                        </a>
                                        <a class="cursor-arrow">{{ $item->user->name }} <br><span
                                                class="link-primary cursor-arrow">#{{ $item->user->u_id }}
                                            </span> </a>
                                    </h2>
                                </td>
                                <td><span class="common-pills2">{{ $item->user->designation }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}
                                </td>
                                <td>
                                    <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                            class="fa fa-circle me-1 fs-7"></i>
                                        <span id="all-approvalStatus{{ $item->p_id }}">

                                            @if (!$item->is_checkedin)
                                                @if ($eventDetails->is_approval_required)
                                                    {{ $item->p_approval_status }}
                                                @else
                                                    Not Required
                                                @endif
                                            @else
                                                CheckedIn
                                            @endif
                                        </span>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly"
                                        id="all-action{{ $item->p_id }}">
                                        @if (!$item->is_checkedin)
                                            @if ($eventDetails->is_approval_required)
                                                @if ($item->p_approval_status == 'Pending')
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 approval-status"
                                                        onclick="changeApprovalStatus({{ $item->p_id }},'Approved')">
                                                        Approve</p>
                                                    <p class="text-btn cursor-pointer  p-2 fs-13 mb-0 badge text-main-color approval-status"
                                                        onclick="changeApprovalStatus({{ $item->p_id }},'Rejected')">
                                                        Reject</p>
                                                @elseif ($item->p_approval_status == 'Approved')
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge ConfirmCheckinModal kjbobwq w-600 userForCheckin"
                                                        data-user-id="{{ $item->p_id }}">
                                                        Check
                                                        In</p>
                                                    {{-- @elseif ($item->p_approval_status == 'Rejected') --}}
                                                @endif
                                            @else
                                                @if (!$item->is_checkedin)
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge ConfirmCheckinModal kjbobwq w-600 userForCheckin"
                                                        data-user-id="{{ $item->p_id }}">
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
                    </tbody>
                </table>




            </div>
        </div>
    @else
        <div class="w-100">
            <div class="card">
                <div class="card-body">


                    <div class="text-center mb-5" id="no-address">
                        <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                            colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                        </img>
                        <h5 class="mt-2">No Registrations Yet...</h5>
                        <p class="text-muted mb-0">Once registration happens, you will find them here.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif


</div>

