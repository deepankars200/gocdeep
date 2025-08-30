@if (count($receivedHostinvites))
    <div class="event-filter d-flex mb-4   justify-content-start align-items-center border-1 py-3">
        <div class="event-list-filter d-flex justify-content-start align-items-center gap-3">
            @php
                $baseQuery = request()->except(['sentPage', 'recievedPage']); // exclude any param you want
            @endphp

            <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['invite_sort' => 'desc', 'recievedPage' => 1])) }}"
                class="event-list-filter-item mb-0 {{ request('invite_sort') === 'desc' ? 'active' : '' }}">
                Latest
            </a>

            <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['invite_sort' => 'asc', 'recievedPage' => 1])) }}"
                class="event-list-filter-item mb-0 {{ request('invite_sort') === 'asc' ? 'active' : '' }}">
                Earliest
            </a>
            <span class="font-14   d-block">Showing 1–9 of 26 results</span>
        </div>

    </div>

    <div class="custom-new-table">
        <div class="table-responsive">
            <table class="table table-hover table-center mb-0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Event Name</th>
                        <th>Type</th>
                        <th>Target Audience</th>
                        <th>Registration Date</th>
                        <th>Organizing Host</th>
                        <th>Event Rights.</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($receivedHostinvites as $item)
                        <tr>
                            <td>
                                <h2 class="table-avatar">
                                    <a class="avatar avatar-sm me-2 cursor-arrow">
                                        @if ($item->event->is_default_banner)
                                            <img src="{{ asset('assets/event_images') }}/{{ $item->event->event_banner_folder }}/{{ $item->event->event_banner }}"
                                                alt="..." class="event-img">
                                        @else
                                            <img src="{{ asset('assets/event_images/event_custom_banners') }}/{{ $item->event->event_banner }}"
                                                alt="..." class="event-img">
                                        @endif
                                    </a>



                                </h2>
                            </td>
                            <td>{{ $item->event->event_title }}</td>
                            <td><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                        class="fa fa-circle me-1 fs-7"></i>{{ $item->event->event_location_type == 'physical' ? 'In-Person' : 'Virtual' }}</span>
                                <br><span
                                    class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i
                                        class="fa fa-circle me-1 fs-7"></i>{{ $item->event->event_payment != 'Free' ? '₹' : null }}{{ $item->event->event_payment }}{{ $item->event->event_payment != 'Free' ? ' /-' : null }}</span>
                            </td>
                            <td>
                                @if ($item->event->target_audience)
                                    @php
                                        $targetAudience = explode(',', $item->event->target_audience);
                                    @endphp
                                    @forelse ($targetAudience as $ta)
                                        <span class="common-pills2">{{ $ta }}</span>
                                    @empty
                                    @endforelse
                                @else
                                    Open for all
                                @endif
                            </td>

                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <h2 class="table-avatar">
                                    <a class="avatar avatar-sm me-2 cursor-arrow">
                                        <img class="avatar-img"
                                            src="{{ $item->invited_by_user->profile_image == ' ' || $item->invited_by_user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $item->invited_by_user->profile_image) }}"
                                            alt="User Image">
                                    </a>

                                    <a class="cursor-arrow">{{ $item->invited_by_user->name }} <br>
                                        <span
                                            class="link-primary cursor-arrow">#{{ $item->invited_by_user->u_id }}</span></a>


                                </h2>
                            </td>
                            <td><span class="common-pills2">{{ $item->h_role }}</span></td>
                            <td>
                                @if ($item->h_invite_status == 'Approved')
                                    Approved
                                @else
                                    Approval {{ $item->h_invite_status }}
                                @endif
                            </td>
                            <td>
                                @if ($item->h_invite_status == 'Pending')
                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                        <p class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600"
                                            data-h-id={{ $item->h_id }}>
                                            Approve</p>
                                        <p class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color "
                                            data-h-id={{ $item->h_id }}>
                                            Decline</p>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="col-xl-12  ps-0  gList">
        <div class="sensory-product-card-container event-card d-flex justify-content-center align-items-center">
            <div class="text-center mb-5" id="no-address">
                <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                    colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                </img>
                <h5 class="mt-2">No Invites Yet.</h5>
                <p class="text-muted mb-0">Once you recieve host invitation, you will find them here.</p>
            </div>

        </div>
    </div>
@endif
