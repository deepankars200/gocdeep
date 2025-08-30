@php
    use Illuminate\Support\Facades\Crypt;
@endphp
<div class="table-responsive">
    <table class="table table-hover table-center mb-0">
        <thead>
            <tr>
                <th>Record ID </th>
                <th>Upload Date</th>
                <th>Type </th>
                <th>Source</th>
                <th>Collaborators </th>
                <th>Remarks</th>
                <th>Status</th>

                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($developmentalPlans as $item)
                <tr>
                    <td>
                        <span class="link-primary cursor-arrow">#{{$item->dp_id}}</span></a>
                    </td>
                    <td>{{$item->date}}<br> {{$item->time}}</td>
                    <td>{{$item->dp_type}}</td>
                    <td>
                        @if ($item->u_id == auth()->user()->u_id)
                            Self uploaded
                        @else
                            Collaborated
                        @endif
                    </td>
                    <td>
                        <div class="mb-1 ms-1 cursor-pointer viewCollaboratorsBtn" data-dp-id="{{ $item->dp_id }}">
                            <div class="user-guest-pills d-flex align-items-center">
                                @forelse ($item->acceptedCollaboraters->take(3) as $user)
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

                                @if (($item->acceptedCollaboraters->count() ?? 0) > 3)
                                    <span>+{{ $item->acceptedCollaboraters->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1 ms-1 cursor-pointer commentsBtn" data-dp-id="{{Crypt::encryptString($item->dp_id)}}">
                            <div class="user-guest-pills d-flex align-items-center">
                                @forelse ($item->acceptedCollaboraters->take(3) as $user)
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

                                @if (($item->acceptedCollaboraters->count() ?? 0) > 3)
                                    <span>+{{ $item->acceptedCollaboraters->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                class="fa fa-circle me-1 fs-7"></i>
                                @if ($item->dp_current_status=="")
                                    NA
                                @else
                                    {{$item->dp_current_status}}
                                @endif
                            </span></td>

                    <td>
                        <div class="d-flex align-items-center  gap-1 justify-content-evenly">
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                title="View">
                                <i class="fa fa-file-text"></i>
                            </p>

                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                title="Share">
                                <i class="fa fa-share-alt"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 addCollaboraterBtn"
                                title="Collaborate" data-bs-toggle="modal" data-bs-target="#addCollaborateModal" data-dp-id="{{ $item->dp_id }}">
                                <i class="fa fa-user-plus"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 editDevelopmentalPlanBtn"
                                title="Edit" data-dp-id="{{ $item->dp_id }}">
                                <i class="fa fa-edit"></i>
                            </p>


                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                title="Download">
                                <i class="fa fa-download"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal deleteDevelopmentalPlan"
                                title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                data-dp-id="{{ $item->dp_id }}">
                                <i class="fa fa-trash"></i>
                            </p>

                        </div>
                    </td>
                </tr>
            @empty
            @endforelse

        </tbody>
    </table>
</div>
