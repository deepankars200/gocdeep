@extends('frontend.layout.master_layout_user')
@section('main-content')
   
    <div class="d-flex flex-column flex-wrap">
        <div class="row">
            <div class="d-flex gap-2 align-items-center">
                <img src="{{ asset('assets/event_images/' . $eventParticipants->event_banner_folder . '/' . $eventParticipants->event_banner) }}"
                    alt="user icon" height="40" width="40" class="rounded">
                <h2>{{ $eventParticipants->event_title }}</h2>
            </div>
        </div>
        <div class="row">
            {{-- <input type="text" name="searchText" id="searchInput" class="form-control" placeholder="Search Events"
                onkeyup="searchEvents(this.value)">
            <i class="fa-solid fa-magnifying-glass form-icon fs-16 position-absolute top-50"></i> --}}
            <div class="form-group has-icon mt-4">
                <input type="text" name="searchText" id="searchInput" class="form-control" placeholder="Search Events"
                    onkeyup="searchEvents(this.value)">
                <i class="fa-solid fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
            </div>
        </div>
        <div class="row mt-4">
            @forelse($eventParticipants->participants as $item)
                <div class="userForCheckin d-flex justify-content-between rounded px-2 py-3 shadow align-items-center mt-2 hover-cursor"
                    data-user-title="{{ $item->p_f_name . ' ' . $item->p_l_name }}" data-user-email="{{ $item->p_email }}"
                    data-user-id={{ $item->p_id }} data-created-at="{{ $item->created_at }}" data-checked-in="{{ $item->is_checkedin }}">
                    <div class="d-flex gap-2 align-items-center">
                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="user icon" height="20"
                            width="20" style="border-radius: 50%">
                        <p class="p-0 m-0" style="font-weight: 400">{{ $item->p_f_name . ' ' . $item->p_l_name }}</p>
                        <p class="p-0 m-0">{{ $item->p_email }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        @if($item->is_checkedin)
                        <button class="rounded "
                        style="color:#3CBD2C;background-color:#E3F4E1;outline:none;border:none">CheckedIn</button>
                        @endif
                        
                        <button class="rounded "
                            style="color:#3CBD2C;background-color:#E3F4E1;outline:none;border:none">Going</button></div>
                </div>
            @empty
                <div class="w-100">
                    No Participant Joined Yet......
                </div>
            @endforelse
        </div>
    </div>

    {{-- confirm checkin modal  --}}
    <div class="modal" id="confirmCheckinModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 d-flex gap-2 justify-content-start align-items-center">
                    <!-- Removes the top border line -->
                    <div class="rounded-circle" style="background-color: #F7DDDE;">
                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" height="50" width="50"
                            alt="title icon" style="border-radius: 50%">
                    </div>
                    <h2 id="modalUserTitle"></h2>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Registered</p>
                        <p class="fs-6" id="registeredTime"></p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCheckInGuest" class="checkin-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: #3CBD2C;border:none;outline:none;">
                        CheckIn Guest
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="undoCheckinModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 d-flex gap-2 justify-content-start align-items-center">
                    <!-- Removes the top border line -->
                    <div class="rounded-circle" style="background-color: #F7DDDE;">
                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}" height="50" width="50"
                            alt="title icon" style="border-radius: 50%">
                    </div>
                    <h2 id="undoUserTitle"></h2>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Registered</p>
                        <p class="fs-6" id="undoRegisteredTime"></p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="undoCheckInGuest" class="checkin-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: #939597;border:none;outline:none;">
                        Undo CheckIn
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var participantId = null;
        $('.userForCheckin').on('click', function() {
            const userTitle = $(this).data('user-title'); // Get the title from the data attribute
            const userRegisteredAt = $(this).data('created-at'); // Get the registration time
            $('#modalUserTitle').text(userTitle); // Set the title in the <h2> element
            $('#undoUserTitle').text(userTitle); // Set the title in the <h2> element undo modal
            $('#registeredTime').text(userRegisteredAt); // Set the registration time
            $('#undoRegisteredTime').text(userRegisteredAt); // Set the registration time
            participantId = $(this).data('user-id');
            const checkedInStatus=$(this).data('checked-in')
            if(checkedInStatus){
                $('#undoCheckinModal').modal('show');
            }else{
                $('#confirmCheckinModal').modal('show');
            }

        });
        $('#confirmCheckInGuest').on('click', function() {
            changeCheckinStatus();
        });
        $('#undoCheckInGuest').on('click', function() {
            changeCheckinStatus();
        });
        function changeCheckinStatus(){
            // Get the event ID dynamically
            const eventId = {{ $eventParticipants->event_id }}; // Ensure this is being set correctly

            $.ajax({
                url: `{{ route('guest_checkin') }}`, // endpoint for canceling the event
                type: 'POST',
                data: {
                    participantId: participantId,
                    eventId: eventId, // Pass the event ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $('#confirmCancellationModal').modal('hide'); // Close the modal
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
                    setInterval(() => {
                        location.reload();
                    }, 1000);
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
        }
    </script>
@endsection
