@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="d-flex align-items-center justify-content-between  mb-3">
        <h1 class="mb-0">Hosting Invitations
        </h1>
        <div class=" ps-0">
            <div class="page-info-rank  ">
                <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                {{-- <a href="{{ route('Index') }}" class=" text-decoration-none">Upcoming Event</a> --}}

                <a class=" text-decoration-none" href="#">Hosting Invitation
                </a>

            </div>
        </div>
    </div>
    <div class="tab-content" id="eventsTabContent">
        <!-- Upcoming Events Tab -->
        <div class="row ">
            <div class="col-12 p-0 d-flex justify-content-between align-items-center">
                <div class=" mb-1 all-event-cards lg-all-event-cards">
                    <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                        id="eventsTab" role="tablist">
                        <li class="nav-item " role="presentation">
                            <button class="nav-link active " id="invitation-received" data-bs-toggle="tab"
                                data-bs-target="#invitationReceived" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="true">Invitations Received</button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link  " id="invitation-sent" data-bs-toggle="tab"
                                data-bs-target="#invitationSent" type="button" role="tab" aria-controls="upcoming"
                                aria-selected="false">Invitations Sent </button>
                        </li>


                    </ul>
                </div>

            </div>
        </div>


        <div class="tab-pane fade show active" id="invitationReceived" role="tabpanel"
            aria-labelledby="invitation-received">
            @include('frontend.Partials.event_partials.recieved_host_invites', [
                'receivedHostinvites' => $receivedHostinvites,
            ])
            @if ($receivedHostinvites->hasPages())
                <div class="col-lg-12">
                    <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200"
                        style="display: flex; justify-content: center;">

                        {{-- Previous Page Link --}}
                        @if ($receivedHostinvites->onFirstPage())
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @else
                            <a href="{{ $receivedHostinvites->previousPageUrl() . '&invite_sort=' . request('invite_sort') }}"
                                class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @endif

                        {{-- Pagination Number Links --}}
                        @php
                            $start = max(1, $receivedHostinvites->currentPage() - 2);
                            $end = min($receivedHostinvites->lastPage(), $receivedHostinvites->currentPage() + 2);
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $receivedHostinvites->url(1) . '&invite_sort=' . request('invite_sort') }}"
                                class="page-numbers">1</a>
                            @if ($start > 2)
                                <span class="page-numbers disabled">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            <a href="{{ $receivedHostinvites->url($i) . '&invite_sort=' . request('invite_sort') }}"
                                class="page-numbers {{ $receivedHostinvites->currentPage() == $i ? 'current' : '' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if ($end < $receivedHostinvites->lastPage())
                            @if ($end + 1 < $receivedHostinvites->lastPage())
                                <span class="page-numbers disabled">...</span>
                            @endif
                            <a href="{{ $receivedHostinvites->url($receivedHostinvites->lastPage()) . '&invite_sort=' . request('invite_sort') }}"
                                class="page-numbers">{{ $receivedHostinvites->lastPage() }}</a>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($receivedHostinvites->hasMorePages())
                            <a href="{{ $receivedHostinvites->nextPageUrl() . '&invite_sort=' . request('invite_sort') }}"
                                class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                                <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        @else
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.next')">
                                <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        <div class="tab-pane fade " id="invitationSent" role="tabpanel" aria-labelledby="invitation-sent">
            @include('frontend.Partials.event_partials.sent_host_invites', [
                'sentHostinvites' => $sentHostinvites,
            ])
            @if ($sentHostinvites->hasPages())
                <div class="col-lg-12">
                    <div class="pagination-area aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200"
                        style="display: flex; justify-content: center;">

                        {{-- Previous Page Link --}}
                        @if ($sentHostinvites->onFirstPage())
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @else
                            <a href="{{ $sentHostinvites->previousPageUrl() . '&invite_sort=' . request('invite_sort') }}"
                                class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @endif

                        {{-- Pagination Number Links --}}
                        @php
                            $start = max(1, $sentHostinvites->currentPage() - 2);
                            $end = min($sentHostinvites->lastPage(), $sentHostinvites->currentPage() + 2);
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $sentHostinvites->url(1) . '&invite_sort=' . request('invite_sort') }}"
                                class="page-numbers">1</a>
                            @if ($start > 2)
                                <span class="page-numbers disabled">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            <a href="{{ $sentHostinvites->url($i) . '&invite_sort=' . request('invite_sort') }}"
                                class="page-numbers {{ $sentHostinvites->currentPage() == $i ? 'current' : '' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if ($end < $sentHostinvites->lastPage())
                            @if ($end + 1 < $sentHostinvites->lastPage())
                                <span class="page-numbers disabled">...</span>
                            @endif
                            <a href="{{ $sentHostinvites->url($sentHostinvites->lastPage()) . '&invite_sort=' . request('invite_sort') }}"
                                class="page-numbers">{{ $sentHostinvites->lastPage() }}</a>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($sentHostinvites->hasMorePages())
                            <a href="{{ $sentHostinvites->nextPageUrl() . '&invite_sort=' . request('invite_sort') }}"
                                class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                                <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        @else
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.next')">
                                <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>
    <div class="modal" id="ApproveModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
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
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button class=" fs-6  px-4 py-2 he-50 bg-none text-main-color" data-bs-dismiss="modal"
                        aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmApprove" class="default-btn fs-6 rounded px-4 py-2 he-50" data-bs-dismiss="modal"
                        data-status="Approved">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="RejectModal" tabindex="-1">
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
                    <button class=" fs-6  px-4 py-2 he-50 bg-none text-main-color" data-bs-dismiss="modal"
                        aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmReject" class="default-btn fs-6 rounded px-4 py-2 he-50" data-bs-dismiss="modal"
                        data-status="Rejected">
                        Confirm
                    </button>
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            let activeTab = "invitationReceived"; // Default active tab

            if (urlParams.has('recievedPage')) {
                activeTab = "invitationReceived";
            } else if (urlParams.has('sentPage')) {
                activeTab = "invitationSent";
            }

            // Activate the correct tab
            let selectedTabButton = document.querySelector(`[data-bs-target="#${activeTab}"]`);
            if (selectedTabButton) {
                new bootstrap.Tab(selectedTabButton).show();
            }
        });
    </script>
    <script>
        $(document).on('click', '.approveModal', function(event) {
            event.preventDefault(); // optional, prevents default link/button behavior

            // Fetch data attributes or perform any logic here
            const hId = $(this).data('h-id');
            $('#confirmApprove').attr('data-h-id', hId)
        });
        $(document).on('click', '.rejectModal', function(event) {
            event.preventDefault(); // optional, prevents default link/button behavior

            // Fetch data attributes or perform any logic here
            const hId = $(this).data('h-id');
            $('#confirmReject').attr('data-h-id', hId)
        });
        $(document).on('click', '#confirmApprove, #confirmReject', function(event) {
            const hId = $(this).data('h-id')
            const status = $(this).data('status');
            $.ajax({
                url: `{{ route('invite_host_status_update') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    hId: hId,
                    status: status, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $(`#invitationReceived`).html(response.recivedHostHtml);
                    new Notify({
                        status: 'success',
                        title: 'CheckIn Status',
                        text: response.message,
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
                    // Reload or update event list if needed

                },
                error: function(xhr, status, error) {
                    new Notify({
                        status: 'error',
                        title: "Error",
                        text: 'An error occurred while canceling the event. Please try again.',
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
                    console.error('Cancel Event Error:', error);
                    // Optionally log the response for further investigation
                    console.error('Response:', xhr.responseText);
                }
            });
        });
    </script>
@endsection
