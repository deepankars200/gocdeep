@php
    use Illuminate\Support\Facades\Crypt;
@endphp
<div class="table-responsive">
    <table class="table table-hover table-center mb-0">
        <thead>
            <tr>
                <th>Record ID</th>
                <th>Record For </th>
                <th>Title </th>
                <th>Upload Date</th>
                <th>Type</th>
                <th>Source</th>
                <th>Collaborators </th>
                <th>File</th>
                <th>Comments</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($healthRecords as $item)
                <tr>
                    <td>
                        <span class="link-primary cursor-arrow">#{{ $item->hr_id }}</span></a>
                    </td>
                    <td>
                        @if ($item->hr_for_resource == 'user')
                            {{ $item->userRecord->name }}
                        @elseif($item->hr_for_resource == 'dependant')
                            {{ $item->dependantRecord->dependant_name }}
                        @endif
                    </td>
                    <td>{{ $item->hr_title }}</td>
                    @php
                        $createdAt = \Carbon\Carbon::parse($item->created_at);
                    @endphp
                    <td>{{ $createdAt->format('d M Y,') }}<br> {{ $createdAt->format('h:i A') }}</td>
                    <td><span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                class="fa fa-circle me-1 fs-7"></i>{{ $item->hr_type }}</span> </td>
                    <td>
                        @if ($item->u_id == auth()->user()->u_id)
                            Self uploaded
                        @else
                            Collaborated
                        @endif
                    </td>

                    <td>
                        <div class="mb-1 ms-1 cursor-pointer viewCollaboratorsBtn" data-hr-id="{{ $item->hr_id }}">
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
                        @isset($item->hr_file)
                            @if (pathinfo($item->hr_file, PATHINFO_EXTENSION) == 'pdf')
                                <span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                        class="fa fa-circle me-1 fs-7"></i><i
                                        class="fa fa-file me-2"></i>{{ pathinfo($item->hr_file, PATHINFO_EXTENSION) }}</span>
                            @else
                                <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                        class="fa fa-circle me-1 fs-7"></i><i
                                        class="fa fa-file me-2"></i>{{ pathinfo($item->hr_file, PATHINFO_EXTENSION) }}</span>
                            @endif
                        @endisset

                    </td>
                    <td>
                        <div class="mb-1 ms-1 cursor-pointer commentsBtn" data-hr-id="{{Crypt::encryptString($item->hr_id)}}">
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
                        <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                            <p class="text-btn2 cursor-pointer p-2 fs-13 mb-0 badge kjbobwq w-600 viewHealthRecordFile"
                                data-bs-toggle="modal" data-bs-target="#viewFileModal"
                                data-hr-file="{{ $item->hr_file }}" title="View">
                                <i class="fa fa-file-text"></i>
                            </p>


                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                title="Share">
                                <i class="fa fa-share-alt"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal addCollaboraterBtn"
                                title="Collaborate" data-bs-toggle="modal" data-bs-target="#addCollaborateModal" data-hr-id="{{ $item->hr_id }}">
                                <i class="fa fa-user-plus"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 editHealthRecordBtn"
                                title="Edit" data-hr-id="{{ $item->hr_id }}">
                                <i class="fa fa-edit"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal downloadHealthRecordFile"
                                title="Download" data-bs-toggle="modal" data-bs-target="#downloadModal"
                                data-hr-file="{{ $item->hr_file }}">
                                <i class="fa fa-download"></i>
                            </p>
                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal deleteHealthRecord"
                                title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                data-hr-id="{{ $item->hr_id }}">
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
