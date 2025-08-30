@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Stories</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Article</a></li>
                                <li class="breadcrumb-item active">Manage Stories</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">

                                <h5 class="card-title mb-0 flex-grow-1">List Of Stories <span
                                        class="fs-14">({{ $allStories }})</span></h5>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="blog_name" class="form-control search"
                                                value="{{ isset($name) && $name !== '' ? $name : '' }}"
                                                placeholder="Search for stories...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_stories') }}">Reset</a>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                            @isset($name)
                                <div class="mt-1">
                                    <span>searching for <span style="color: blue">"{{ $name }}"</span></span>
                                </div>
                            @endisset
                        </div>
                        <div class="card-header">
                            <div class="row " style="--vz-gutter-x:0">
                                <div class="col">
                                    {{-- <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                        <li class="nav-item">
                                            <form action="{{ route('manage_stories', ['Nstatus' => 'Pending']) }}"
                                                method="GET" id="pendingForm">
                                                <a class="nav-link {{ request('tab', 'pending') == 'pending' ? 'active' : '' }}"
                                                    id="pending-tab" data-bs-toggle="tab" href="#pending" role="tab"
                                                    aria-controls="pending" aria-selected="true">Pending <span
                                                        class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($pendingStoriesCount) ? $pendingStoriesCount : '0' }}</span></a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="{{ route('manage_stories', ['Nstatus' => 'Approve']) }}"
                                                method="GET" id="approveForm">
                                                <a class="nav-link {{ request('tab') == 'approve' ? 'active' : '' }}"
                                                    id="approve-tab" data-bs-toggle="tab" href="#approve" role="tab"
                                                    aria-controls="approve" aria-selected="true">Approved<span
                                                        class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($approveStoriesCount) ? $approveStoriesCount : '0' }}</span></a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="{{ route('manage_stories', ['Nstatus' => 'Rejected']) }}"
                                                method="GET" id="rejectedForm">
                                                <a class="nav-link {{ request('tab') == 'rejected' ? 'active' : '' }}"
                                                    id="rejected-tab" data-bs-toggle="tab" href="#rejected" role="tab"
                                                    aria-controls="rejected" aria-selected="true">Rejected<span
                                                        class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($rejectedStoriesCount) ? $rejectedStoriesCount : '0' }}</span></a>
                                            </form>
                                        </li>
                                    </ul> --}}
                                    <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link {{ request('tab', 'pending') == 'pending' ? 'active' : '' }}"
                                                id="pending-tab" data-bs-toggle="tab" href="#pending" role="tab"
                                                aria-controls="pending" aria-selected="true">
                                                Pending <span
                                                    class="badge badge-soft-info align-middle rounded-pill ms-1">{{ $pendingStoriesCount ?? '0' }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request('tab') == 'approve' ? 'active' : '' }}"
                                                id="approve-tab" data-bs-toggle="tab" href="#approve" role="tab"
                                                aria-controls="approve" aria-selected="true">
                                                Approved <span
                                                    class="badge badge-soft-info align-middle rounded-pill ms-1">{{ $approveStoriesCount ?? '0' }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ request('tab') == 'rejected' ? 'active' : '' }}"
                                                id="rejected-tab" data-bs-toggle="tab" href="#rejected" role="tab"
                                                aria-controls="rejected" aria-selected="true">
                                                Rejected <span
                                                    class="badge badge-soft-info align-middle rounded-pill ms-1">{{ $rejectedStoriesCount ?? '0' }}</span>
                                            </a>
                                        </li>
                                    </ul>

                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @isset($pendingStories)
                                    <div class="tab-pane active show fade" id="pending" role="tabpanel">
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
                                                        style="width:180px;">Stories</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Author</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Published Date</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:80px;">Published Status</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Review Status</th>
                                                    <th class="sort text-center" data-column-id="reviewer"
                                                        data-sort="reviewer" style="width:80px;">Reviewer</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($pendingStories as $story)
                                                    @php
                                                        // dd($story);
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $story->stories_id }}" id="checkbox-1">
                                                                    <label class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/story_image_thumbnails') }}/{{ $story->story_thumbnail }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $story_title = substr(
                                                                                    $story->story_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                $text = strip_tags($story_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $str_desc = strip_tags(
                                                                                        $story->story_description,
                                                                                    );
                                                                                    $str_desc = substr(
                                                                                        $str_desc,
                                                                                        0,
                                                                                        40,
                                                                                    );
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $str_desc }}...</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        @php
                                                            $author_name = get_Author_name($story->u_id);
                                                        @endphp
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $author_name }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $story->create_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $story->create_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $story->update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $story->update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $story->story_publish }}</span>
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            @php
                                                                if ($story->story_review === 'Approve') {
                                                                    $status = 'Approved';
                                                                } elseif ($story->story_review === 'Rejected') {
                                                                    $status = 'Rejected';
                                                                } else {
                                                                    $status = 'Pending';
                                                                }
                                                            @endphp
                                                            <span
                                                                class="badge {{ get_badge_color($status) }}">{{ $status }}</span>
                                                        </td>
                                                        <td data-column-id="reviewer" class="gridjs-td text-center">
                                                            @php
                                                                $reviewer_name = getStoriesReviwerName(
                                                                    $story->stories_id,
                                                                );
                                                                if ($reviewer_name) {
                                                                    $name = $reviewer_name;
                                                                } else {
                                                                    $name = 'Yet To review';
                                                                }

                                                            @endphp
                                                            <span class="fw-medium">{{ $name }}</span>
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a
                                                                            href="{{ route('edit_stories', ['story_id' => Crypt::encryptString($story->stories_id), 'source' => 'review_page']) }}"><button
                                                                                type="button" class="btn w-sm btn-danger"
                                                                                id="rjct_btn">Reject</button></a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a
                                                                            href="{{ route('edit_stories', ['story_id' => Crypt::encryptString($story->stories_id), 'source' => 'review_page']) }}"><button
                                                                                type="button" class="btn w-sm btn-info"
                                                                                id="rjct_btn">Approve</button></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($pendingStories) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Stories Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    story for you.</p>
                                            </div>
                                        @endif
                                        @if ($pendingStories->hasPages())
                                            {{ $pendingStories->appends(['tab' => 'pending'])->onEachSide(0)->links() }}
                                        @endif

                                    </div>
                                @endisset
                                @isset($approveStories)
                                    <div class="tab-pane fade" id="approve" role="tabpanel">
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
                                                        style="width:180px;">Stories</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Author</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Published Date</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:80px;">Published Status</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Review Status</th>
                                                    <th class="sort text-center" data-column-id="reviewer"
                                                        data-sort="reviewer" style="width:80px;">Reviewer</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($approveStories as $story)
                                                    @php
                                                        // dd($story);
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $story->stories_id }}" id="checkbox-1">
                                                                    <label class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/story_image_thumbnails') }}/{{ $story->story_thumbnail }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $story_title = substr(
                                                                                    $story->story_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                $text = strip_tags($story_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $str_desc = strip_tags(
                                                                                        $story->story_description,
                                                                                    );
                                                                                    $str_desc = substr(
                                                                                        $str_desc,
                                                                                        0,
                                                                                        40,
                                                                                    );
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $str_desc }}...</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        @php
                                                            $author_name = get_Author_name($story->u_id);
                                                        @endphp
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $author_name }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $story->create_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $story->create_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $story->update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $story->update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $story->story_publish }}</span>
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            @php
                                                                if ($story->story_review === 'Approve') {
                                                                    $status = 'Approved';
                                                                } elseif ($story->story_review === 'Rejected') {
                                                                    $status = 'Rejected';
                                                                } else {
                                                                    $status = 'Pending';
                                                                }
                                                            @endphp
                                                            <span
                                                                class="badge {{ get_badge_color($status) }}">{{ $status }}</span>
                                                        </td>
                                                        <td data-column-id="reviewer" class="gridjs-td text-center">
                                                            @php
                                                                $reviewer_name = getStoriesReviwerName(
                                                                    $story->stories_id,
                                                                );
                                                                if ($reviewer_name) {
                                                                    $name = $reviewer_name;
                                                                } else {
                                                                    $name = 'Yet To review';
                                                                }

                                                            @endphp
                                                            <span class="fw-medium">{{ $name }}</span>
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a
                                                                            href="{{ route('edit_stories', ['story_id' => Crypt::encryptString($story->stories_id), 'source' => 'review_page']) }}"><button
                                                                                type="button" class="btn w-sm btn-danger"
                                                                                id="rjct_btn">Reject</button></a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a
                                                                            href="{{ route('edit_stories', ['story_id' => Crypt::encryptString($story->stories_id), 'source' => 'review_page']) }}"><button
                                                                                type="button" class="btn w-sm btn-info"
                                                                                id="rjct_btn">Approve</button></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($approveStories) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Stories Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    story for you.</p>
                                            </div>
                                        @endif
                                        @if ($approveStories->hasPages())
                                            {{ $approveStories->appends(['tab' => 'approve'])->onEachSide(0)->links() }}
                                        @endif
                                    </div>
                                @endisset
                                @isset($rejectedStories)
                                    <div class="tab-pane fade" id="rejected" role="tabpanel">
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
                                                        style="width:180px;">Stories</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Author</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Published Date</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:80px;">Published Status</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Review Status</th>
                                                    <th class="sort text-center" data-column-id="reviewer"
                                                        data-sort="reviewer" style="width:80px;">Reviewer</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                            <tbody>
                                                @forelse ($rejectedStories as $story)
                                                    @php
                                                        // dd($story);
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $story->stories_id }}" id="checkbox-1">
                                                                    <label class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/story_image_thumbnails') }}/{{ $story->story_thumbnail }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $story_title = substr(
                                                                                    $story->story_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                $text = strip_tags($story_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $str_desc = strip_tags(
                                                                                        $story->story_description,
                                                                                    );
                                                                                    $str_desc = substr(
                                                                                        $str_desc,
                                                                                        0,
                                                                                        40,
                                                                                    );
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $str_desc }}...</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        @php
                                                            $author_name = get_Author_name($story->u_id);
                                                        @endphp
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $author_name }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $story->create_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $story->create_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $story->update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $story->update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $story->story_publish }}</span>
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            @php
                                                                if ($story->story_review === 'Approve') {
                                                                    $status = 'Approved';
                                                                } elseif ($story->story_review === 'Rejected') {
                                                                    $status = 'Rejected';
                                                                } else {
                                                                    $status = 'Pending';
                                                                }
                                                            @endphp
                                                            <span
                                                                class="badge {{ get_badge_color($status) }}">{{ $status }}</span>
                                                        </td>
                                                        <td data-column-id="reviewer" class="gridjs-td text-center">
                                                            @php
                                                                $reviewer_name = getStoriesReviwerName(
                                                                    $story->stories_id,
                                                                );
                                                                if ($reviewer_name) {
                                                                    $name = $reviewer_name;
                                                                } else {
                                                                    $name = 'Yet To review';
                                                                }

                                                            @endphp
                                                            <span class="fw-medium">{{ $name }}</span>
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a
                                                                            href="{{ route('edit_stories', ['story_id' => Crypt::encryptString($story->stories_id), 'source' => 'review_page']) }}"><button
                                                                                type="button" class="btn w-sm btn-danger"
                                                                                id="rjct_btn">Reject</button></a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a
                                                                            href="{{ route('edit_stories', ['story_id' => Crypt::encryptString($story->stories_id), 'source' => 'review_page']) }}"><button
                                                                                type="button" class="btn w-sm btn-info"
                                                                                id="rjct_btn">Approve</button></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($rejectedStories) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Stories Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    story for you.</p>
                                            </div>
                                        @endif
                                        @if ($rejectedStories->hasPages())
                                            {{ $rejectedStories->appends(['tab' => 'rejected'])->onEachSide(0)->links() }}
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
    <script>
        $(document).ready(function() {
            @if (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'Story Modified',
                    text: 'Story has been modified successfully',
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
            @endif
        });
    </script>
    <script>
        // $(document).ready(function() {
        //     $('#pending-tab').on('click', function(e) {
        //         $('#approve').addClass('d-none');
        //         $('#rejected').addClass('d-none');
        //         $('#pending').removeClass('d-none');
        //     })
        //     $('#approve-tab').on('click', function(e) {
        //         $('#approve').removeClass('d-none');
        //         $('#pending').addClass('d-none');
        //         $('#rejected').addClass('d-none');
        //     })
        //     $('#rejected-tab').on('click', function(e) {
        //         $('#approve').addClass('d-none');
        //         $('#pending').addClass('d-none');
        //         $('#rejected').removeClass('d-none');
        //     })
        // });
    </script>
    <script>
        // $(document).ready(function() {
        //     function showTab(tab) {
        //         $('.tab-pane').addClass('d-none').removeClass('active show');
        //         $('#' + tab).removeClass('d-none').addClass('active show');
        //         $('.nav-link').removeClass('active');
        //         $('#' + tab + '-tab').addClass('active');
        //     }
        //     let urlParams = new URLSearchParams(window.location.search);
        //     let activeTab = urlParams.get('tab') || 'pending';
        //     showTab(activeTab);
        //     $('.nav-link').on('click', function(e) {
        //         e.preventDefault();
        //         let tab = $(this).attr('id').replace('-tab', '');
        //         urlParams.delete('page');
        //         urlParams.set('tab', tab);

        //         let newUrl = window.location.pathname + '?' + urlParams.toString();
        //         history.pushState(null, '', newUrl);

        //         showTab(tab);
        //     });
        // });



        $(document).ready(function() {
            function updateTab(tab) {
                // Hide all tabs and remove active classes
                $('.tab-pane').addClass('d-none').removeClass('active show');
                // Show the selected tab
                $('#' + tab).removeClass('d-none').addClass('active show');
                // Update nav-link active class
                $('.nav-link').removeClass('active');
                $('#' + tab + '-tab').addClass('active');

                // Update the URL without the `page` parameter
                let newUrl = new URL(window.location.href);
                newUrl.searchParams.set('tab', tab); // Set tab parameter
                newUrl.searchParams.delete('page'); // Remove page parameter

                history.pushState(null, '', newUrl.toString()); // Update URL in browser
            }

            // Get tab from URL parameter, default to 'pending'
            let urlParams = new URLSearchParams(window.location.search);
            let activeTab = urlParams.get('tab') || 'pending';

            updateTab(activeTab);

            // Handle tab clicks
            // $('.nav-link').on('click', function (e) {
            //     e.preventDefault(); // Prevent default anchor behavior
            //     let tab = $(this).attr('id').replace('-tab', '');
            //     updateTab(tab);
            // });
            $('.nav-link').on('click', function(e) {
                e.preventDefault();
                let tab = $(this).attr('id').replace('-tab', '');

                let newUrl = new URL(window.location.href);
                newUrl.searchParams.set('tab', tab); // Set selected tab
                newUrl.searchParams.delete('page'); // Remove pagination

                history.pushState(null, '', newUrl.toString()); // Update URL

                location.reload(); // Reload the page to apply tab changes properly
            });
        });
    </script>
@endsection
