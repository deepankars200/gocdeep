@extends('frontend.layout.master_layout_user')
@section('main-content')
    {{-- @php
    dd($event)
@endphp --}}
    {{-- <div>event details {{$event->event_id}}</div> --}}
    <div class="container my-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Approval Requests</h4>
            </div>
            <div class="list-group list-group-flush">
                @forelse($event->participants as $item)
                    <!-- Repeat this block for each user -->
                    <div class="list-group-item d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <!-- User Icon -->
                            <img src="{{ asset('assets-frontend/img/user.jpg') }}" height="50" width="50"
                                alt="User Icon" class="rounded-circle me-3">

                            <!-- User Info -->
                            <div>
                                <h5 class="mb-0">{{ $item->p_f_name . ' ' . $item->p_l_name }}</h5>
                                <small class="text-muted">{{ $item->p_email }}</small>
                            </div>
                        </div>

                        <!-- Date -->
                        <div class="text-muted">
                            <small>{{ $item->created_at }}</small>
                        </div>

                        <!-- Action Buttons -->
                        @if ($item->p_approval_status == 'Pending')
                            <div>
                                <button onclick="approvalStatus('Approved',{{ $item->p_id }})"
                                    class="btn btn-success btn-sm me-2">Approve</button>
                                <button onclick="approvalStatus('Rejected',{{ $item->p_id }})"
                                    class="btn btn-danger btn-sm">Decline</button>
                            </div>
                        @else
                            <div>
                                <p>{{ $item->p_approval_status }}</p>
                            </div>
                        @endif
                    </div>
                    <!-- End of User Block -->
                @empty
                @endforelse

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function approvalStatus(status, participantId) {
            $.ajax({
                url: '{{ route('participant_approval_status') }}', // This generates the correct URL for the route
                type: 'POST',
                data: {
                    _method: 'PUT', // Simulate a PUT request using POST
                    _token: '{{ csrf_token() }}', // Include the CSRF token for security
                    status: status,
                    participantId: participantId
                },
                success: function(response) {
                    // Handle success response, e.g., show a success message
                    alert(response.message);
                    location.reload(); // Optionally, refresh the page or update the UI accordingly
                },
                error: function(xhr) {
                    // Handle error response
                    alert('Something went wrong. Please try again.');
                }
            });
        }
    </script>
@endsection
