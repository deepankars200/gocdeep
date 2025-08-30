@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Track Collaboration-Medications
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">Track Collaboration
                    </a>

                </div>
            </div>
        </div>
        <div class="card-body ps-0 pe-0">
            <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
                <li class="nav-item  " role="presentation">
                    <a class="nav-link active" id="myreview-tab" data-bs-toggle="tab" href="#myreview" role="tab"
                        aria-controls="myreview" aria-selected="true">Collaborations Received</a>
                </li>
                <li class="nav-item  " role="presentation">
                    <a class="nav-link" id="givereview-tab" data-bs-toggle="tab" href="#givereview" role="tab"
                        aria-controls="givereview" aria-selected="false" tabindex="-1">Collaborations Sent</a>
                </li>


            </ul>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade active show" id="myreview" role="tabpanel" aria-labelledby="myreview-tab">
                <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                    <div class="left-heading d-flex align-items-center gap-2">

                        <div class="form-group ">
                            <select class="d-block mt-2 mb-2 height-30" id="">

                                <option>Select Type</option>
                                <option>ADL Goals</option>
                                <option>IDPs </option>
                                <option>IEPs </option>
                                <option>IAPs</option>

                            </select>
                        </div>

                        <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                    </div>
                    <div class="rp d-flex justify-content-end align-items-center gap-3">

                        <div class="right-heading d-flex align-items-center gap-2">


                            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                                    <option
                                        value="{{ route('daily_activity_collaboration',collect(request()->query())->except('sort')->toArray()) }}"
                                        {{ request('sort') || empty(request('sort')) ? 'selected' : '' }}>
                                        Filter
                                    </option>
                                    <option
                                        value="{{ route('daily_activity_collaboration', array_merge(request()->query(), ['sort' => 'Latest'])) }}"
                                        {{ request('sort') == 'Latest' ? 'selected' : '' }}>
                                        Latest
                                    </option>
                                    <option
                                        value="{{ route('daily_activity_collaboration', array_merge(request()->query(), ['sort' => 'Earliest'])) }}"
                                        {{ request('sort') == 'Earliest' ? 'selected' : '' }}>
                                        Earliest
                                    </option>
                                </select>
                            </div>

                        </div>



                    </div>
                </div>
                <div class="custom-new-table">
                    <div class="table-responsive" id="collaborationsRecievedTableWrapper">
                        @include(
                            'frontend.Partials.medications.collaborations-received-table',
                            compact('recievedCollaborations'))
                    </div>
                </div>

            </div>
            <div class="tab-pane fade" id="givereview" role="tabpanel" aria-labelledby="givereview-tab">
                <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                    <div class="left-heading d-flex align-items-center gap-2">

                        <div class="form-group ">
                            <select class="d-block mt-2 mb-2 height-30" id="">
                                <option>Select Type</option>
                                <option>ADL Goals</option>
                                <option>IDPs </option>
                                <option>IEPs </option>
                                <option>IAPs</option>

                            </select>
                        </div>

                        <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                    </div>
                    <div class="rp d-flex justify-content-end align-items-center gap-3">

                        <div class="right-heading d-flex align-items-center gap-2">



                            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                <select class="d-block mt-2 mb-2 height-30" onchange="window.location.href=this.value">
                                    <option
                                        value="{{ route('daily_activity_collaboration',collect(request()->query())->except('sort')->toArray()) }}"
                                        {{ request('sort') || empty(request('sort')) ? 'selected' : '' }}>
                                        Filter
                                    </option>
                                    <option
                                        value="{{ route('daily_activity_collaboration', array_merge(request()->query(), ['sort' => 'Latest'])) }}"
                                        {{ request('sort') == 'Latest' ? 'selected' : '' }}>
                                        Latest
                                    </option>
                                    <option
                                        value="{{ route('daily_activity_collaboration', array_merge(request()->query(), ['sort' => 'Earliest'])) }}"
                                        {{ request('sort') == 'Earliest' ? 'selected' : '' }}>
                                        Earliest
                                    </option>
                                </select>
                            </div>

                        </div>



                    </div>
                </div>
                <div class="custom-new-table">
                    <div class="table-responsive">
                        @include(
                            'frontend.Partials.medications.collaboration-sent-table',
                            compact('sentCollaborations'))
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="viewEndorsements" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header  "> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> All Collaborators </h2>
                            <span class="text-muted fs-13">Total Collaborators: 212</span>
                        </div>
                    </div>

                </div>
                <div class="modal-body ">
                    <div class="all-endorsements d-flex flex-column gap-2">
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">sawan kumar achary </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>

                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Debarchan Dash </p><span class="common-pills2 ">Parent/Care Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Tapan kumar swain </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-4.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Himanshu sahoo </p><span class="common-pills2 ">Parent/Care Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-5.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Soumya ranjan barik </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1 ">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-6.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Asirbad mahanty </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-7.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Himanshu sahoo </p><span class="common-pills2 ">Parent/Care Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-8.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Soumya ranjan barik </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Asirbad mahanty </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="ApproveModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Approve</h2>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Ready to add yourself as one of the hosts for this event? This action is
                            irreversible. The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>x`
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="cancelApproval" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmApproval" class="default-btn fs-6 rounded px-4 py-2 he-50"
                        data-bs-dismiss="modal">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="RejectModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Decline</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Are you sure you want to decline this event hosting request. This action is
                            irreversible. The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmReject" class="default-btn fs-6 rounded px-4 py-2 he-50" data-bs-dismiss="modal">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- view collaboraters button --}}
    <div class="modal fade flip" id="viewCollaborators" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" id="viewCollaboratorsHeader"> <!-- Removes the top border line -->
                </div>
                <div class="modal-body" id="viewCollaboratorsBody">

                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('.approveModal').on('click', function() {
            $('#ApproveModal').modal('show');
        });
    </script>
    <script>
        $('.rejectModal').on('click', function() {
            $('#RejectModal').modal('show');
        });
    </script>

    {{-- approval status update code --}}
    <script>
        $(document).on('click', '.approveModal', function() {
            let mdcId = $(this).attr('data-mdc-id');
            $('#confirmApproval').attr('data-mdc-id', mdcId);
            $('#ApproveModal').modal('show');
        });
    </script>
    <script>
        $(document).on('click', '.rejectModal', function() {
            let mdcId = $(this).attr('data-mdc-id');
            $('#confirmReject').attr('data-mdc-id', mdcId);
            $('#RejectModal').modal('show');
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '#confirmApproval', function(e) {
                let mdcId = $(this).attr('data-mdc-id');
                alert(mdcId);
                $.ajax({
                    type: "post",
                    url: "{{ route('medication_collaboration_status_update') }}",
                    data: {
                        mdcId: mdcId,
                        acceptanceStatus: 'Approved'
                    },
                    success: function(response) {
                        $('#collaborationsRecievedTableWrapper').html(response
                            .recievedCollaborationsHtml)
                        new Notify({
                            status: 'success',
                            title: 'Medication Collaboration',
                            text: 'Medication Collaboration Accepted Successfully',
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
                        var modalElement = document.getElementById(
                            'ApproveModal'); // replace with your modal's actual ID
                        var modalInstance = bootstrap.Modal.getInstance(modalElement);
                        modalInstance.hide();
                    },
                    error: function(response) {
                        new Notify({
                            status: 'error',
                            title: 'Medication Error',
                            text: 'Something went wrong',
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
            })
            $(document).on('click', '#confirmReject', function(e) {
                let mdcId = $(this).attr('data-mdc-id');
                $.ajax({
                    type: "post",
                    url: "{{ route('medication_collaboration_status_update') }}",
                    data: {
                        mdcId: mdcId,
                        acceptanceStatus: 'Rejected'
                    },
                    success: function(response) {
                        $('#collaborationsRecievedTableWrapper').html(response
                            .recievedCollaborationsHtml)
                        new Notify({
                            status: 'success',
                            title: 'Medication Collaboration',
                            text: 'Medication Collaboration Rejected Successfully',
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
                        var modalElement = document.getElementById(
                            'editRecord'); // replace with your modal's actual ID
                        var modalInstance = bootstrap.Modal.getInstance(modalElement);
                        modalInstance.hide();


                    },
                    error: function(response) {
                        new Notify({
                            status: 'error',
                            title: 'Medication Error',
                            text: 'Something went wrong',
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
            })
        })
    </script>

    {{-- collaborater display script --}}


    <script>
        $(document).ready(function() {
            $(document).on('click', '.viewCollaboratorsBtn', function() {
                let mdId = $(this).attr('data-md-id');
                $.ajax({
                    type: "GET",
                    url: `/get-collaborations-medication`,
                    data: {
                        _token: '{{ csrf_token() }}',
                        mdId: mdId
                    },
                    success: function(response) {
                        $('#viewCollaboratorsBody').html(response.collaboratorsModalBodyHtml);
                        $('#viewCollaboratorsHeader').html(response
                            .collaboratorsModalHeaderHtml);
                        var vcModalElement = document.getElementById(
                            'viewCollaborators'); // replace with your modal's actual ID
                        var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                            vcModalElement);
                        vcModalInstance.show();
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });


            })
        })
    </script>

    {{-- end collaborater display script --}}
@endsection
