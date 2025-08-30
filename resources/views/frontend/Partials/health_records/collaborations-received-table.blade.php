@if ($recievedCollaborations->count())
    <table class="table table-hover table-center mb-0">
        <thead>
            <tr>
                <th>Record ID</th>
                <th>Record For </th>
                <th>Title </th>
                <th>Upload Date</th>
                <th>Type</th>
                <th>Collaborators </th>
                <th>Request From</th>
                <th>Status</th>

                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recievedCollaborations as $item)
                <tr>
                    <td>
                        <span class="link-primary cursor-arrow">#{{ $item->hrc_id }}</span></a>
                    </td>
                    <td>
                        @if ($item->healthRecord->hr_for_resource == 'user')
                            {{ $item->healthRecord->userRecord->name }}
                        @elseif($item->healthRecord->hr_for_resource == 'dependant')
                            {{ $item->healthRecord->dependantRecord->dependant_name }}
                        @endif
                    </td>
                    <td>{{ $item->healthRecord->hr_title }}</td>
                    @php
                        $createdAt = \Carbon\Carbon::parse($item->healthRecord->created_at);
                    @endphp
                    <td>{{ $createdAt }}</td>
                    <td><span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                class="fa fa-circle me-1 fs-7"></i>{{ $item->healthRecord->hr_type }}</span> </td>


                    <td>
                        <div class="mb-1 ms-1 cursor-pointer viewCollaboratorsBtn"
                            data-hr-id="{{ $item->healthRecord->hr_id }}">
                            <div class="user-guest-pills d-flex align-items-center">
                                @forelse ($item->healthRecord->acceptedCollaboraters->take(3) as $user)
                                    @php
                                        $profileImage = $user->collaborater->profile_image ?? null;
                                    @endphp

                                    @if ($profileImage && trim($profileImage) != '')
                                        <div class="user-guest">
                                            <img class="guest-profile"
                                                src="{{ asset('assets/profile_image') }}/{{ $profileImage }}"
                                                alt="user icon" style="left: 0;" height="20" width="20">
                                        </div>
                                    @else
                                        <div class="user-guest">
                                            <i class="fa fa-user-circle guest-profile"
                                                style="font-size: 20px; position: absolute; left: 0;"></i>
                                        </div>
                                    @endif
                                @empty
                                    {{-- No collaborators --}}
                                @endforelse

                                @if (($item->healthRecord->acceptedCollaboraters->count() ?? 0) > 3)
                                    <span>+{{ $item->healthRecord->acceptedCollaboraters->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->healthRecord->uploadedUser->name }}</td>
                    @if ($item->hrc_acceptance_status == 'Approved')
                        <td><span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approved</span></td>
                    @elseif($item->hrc_acceptance_status == 'Rejected')
                        <td><span class="badge badge-xs p-2 badge-soft-danger inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approval Rejected</span></td>
                    @else
                        <td><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                    class="fa fa-circle me-1 fs-7"></i>Approval Pending</span></td>
                    @endif




                    <td>
                        @if ($item->hrc_acceptance_status == 'Pending')
                            <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                <p class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 collaboration-approve"
                                    data-hrc-id="{{ $item->hrc_id }}">
                                    Approve</p>
                                <p class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color collaboration-reject"
                                    data-hrc-id="{{ $item->hrc_id }}">
                                    Decline</p>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
            @endforelse


        </tbody>
    </table>
@else
    No data Found
@endif
