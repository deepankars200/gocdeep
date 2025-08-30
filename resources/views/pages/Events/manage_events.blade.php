@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Events</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Events</a></li>
                                <li class="breadcrumb-item active">Manage Events</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- end page title --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">

                                <h5 class="card-title mb-0 flex-grow-1">List Of Events <span
                                        class="fs-14">({{ count($allEvents) }})</span></h5>

                                <div class="flex-shrink-0">
                                    {{-- <a href="{{ route('add_blog') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Article</button></a> --}}

                                    {{-- <button class="btn btn-soft-danger" onClick="deleteMultipleCategory(event)"><i
                                            class="ri-delete-bin-2-line"></i></button> --}}
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="eventname" class="form-control search"
                                                value="" placeholder="Search for events...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-2 text-end">
                                        <div>
                                            <button type="submit" class="btn btn-success"> <i
                                                    class="ri-equalizer-fill me-1 align-bottom"></i>
                                                Search
                                            </button>
                                            <a class="btn btn-primary" href="{{ route('manage_admin_event') }}">Reset</a>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                            {{-- @isset($name)
                                <div class="mt-1">
                                    <span>searching for <span style="color: blue">"{{ $name }}"</span></span>
                                </div>
                            @endisset --}}
                        </div>
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @php
                                    // dd($publish_data);
                                @endphp
                                {{-- publish blog start --}}
                                @isset($allEvents)
                                    <div class="tab-pane active" id="productnav-published" role="tabpanel">
                                        <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                            <thead class="text-muted table-light" style="height: 48px">
                                                <tr class="text-uppercase">
                                                    <th scope="col" style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="checkAll"
                                                                onclick="select_all(event)" value="option">
                                                        </div>
                                                    </th>
                                                    <th class="sort" data-column-id="product" data-sort="customer_name"
                                                        style="width:180px;">Event name</th>
                                                    <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                        style="width:80px;">Status</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Timing</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Created By</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Event Type</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:120px;">Ticket Type</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($allEvents as $item)
                                                    @php
                                                        // dd($item);
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $item->event_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/event_images') }}/{{ $item->event_banner_folder }}/{{ $item->event_banner }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $event_title = substr(
                                                                                    $item->event_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($blog_name);
                                                                                $text = strip_tags($event_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $event_description = strip_tags(
                                                                                        $item->event_description,
                                                                                    );
                                                                                    $event_description = substr(
                                                                                        $event_description,
                                                                                        0,
                                                                                        40,
                                                                                    );
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $event_description }}...</span>
                                                                                {{-- <span
                                                                        class="fw-medium">{!! $blog->blog_description !!}</span> --}}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            @if ($item->status == 'Pending')
                                                                <span
                                                                    class="badge {{ get_badge_color('Pending') }}">Pending</span>
                                                            @elseif ($item->status == 'Approved')
                                                                <span
                                                                    class="badge {{ get_badge_color('Approved') }}">Approved</span>
                                                            @else
                                                                <span
                                                                    class="badge {{ get_badge_color('Rejected') }}">Rejected</span>
                                                            @endif
                                                        </td>
                                                        {{-- created_by  --}}
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span
                                                                class="fw-medium">{{ \Carbon\Carbon::parse($item->event_start_timing)->format('Y-m-d H:i') }}</span><br>
                                                            <span class="fw-medium">
                                                                {{ \Carbon\Carbon::parse($item->event_end_timing)->format('Y-m-d H:i') }}</span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            @php
                                                                $creater = get_Author_name($item->created_by);
                                                            @endphp
                                                            <span class="fw-medium">{{ $creater }}</span><br>
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $item->event_location_type }}
                                                                @if ($item->event_location_type == 'virtual')
                                                                    <i class=" ri-video-add-fill"></i>
                                                                @else
                                                                    <i class="ri-team-fill"></i>
                                                                @endif
                                                            </span>
                                                        </td>
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span
                                                                    class="badge {{ get_badge_color($item->ticket_type) }}">{{$item->ticket_type}}</span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse

                                            </tbody>
                                        </table>
                                        @if (count($allEvents) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Event Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    event for you.</p>
                                            </div>
                                        @endif
                                        @if (!empty($allEvents))
                                            {{ $allEvents->onEachSide(0)->links() }}
                                        @endif
                                    </div>
                                @endisset
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
