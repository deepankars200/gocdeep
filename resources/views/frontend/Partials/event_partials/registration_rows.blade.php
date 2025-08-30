@foreach ($eventParticipant as $item)
    <tr>
        <td>
            <h2 class="table-avatar">
                <a class="avatar avatar-sm me-2 cursor-arrow">
                    <img class="avatar-img"
                        src="{{ $item->user->profile_image == ' ' || $item->user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $item->user->profile_image) }}"
                        alt="User Image">
                </a>
                <a class="cursor-arrow">{{ $item->user->name }} <br>
                    <span class="link-primary cursor-arrow">#{{ $item->user->u_id }}</span>
                </a>
            </h2>
        </td>
        <td><span class="common-pills2">{{ $item->user->designation }}</span></td>
        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}</td>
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
                                Check In</p>
                        @endif
                    @else
                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge ConfirmCheckinModal kjbobwq w-600 userForCheckin"
                            data-user-id="{{ $item->p_id }}">
                            Check In</p>
                    @endif
                @endif
            </div>
        </td>
    </tr>
@endforeach