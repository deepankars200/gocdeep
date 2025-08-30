@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Lists</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Article</a></li>
                                <li class="breadcrumb-item active">Manage Lists</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Of Lists <span
                                        class="fs-14">({{ count($data) }})</span></h5>
                                {{-- <div id="pub_count" data-pub-count="{{ $pub_count }}" hidden></div> --}}
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_lists') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Lists</button></a>

                                    {{-- <button class="btn btn-soft-danger" onClick="deleteMultipleCategory(event)"><i
                                            class="ri-delete-bin-2-line"></i></button> --}}
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="{{ route('list_filter') }}" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="list_name" class="form-control search"
                                                value="{{ isset($name) && $name !== '' ? $name : '' }}"
                                                placeholder="Search for lists...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_list') }}">Reset</a>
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
                        {{-- tab start --}}
                        <div class="card-header">
                            <div class="row " style="--vz-gutter-x:0">
                                <div class="col">
                                    <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                        <li class="nav-item">
                                            <form action="{{ route('manage_list', ['Nstatus' =>'Published']) }}" method="GET" id="pubTab">
                                                <a class="nav-link  fw-semibold text-primary " id="published_tab"
                                                    data-bs-toggle="tab" href="#productnav-published" role="tab">
                                                    Published<span
                                                        class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($pub_count) ? $pub_count : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="{{ route('manage_list', ['Nstatus' =>'Scheduled']) }}" method="GET" id="schTab">
                                                <a class="nav-link fw-semibold text-primary " id="scheduled_tab"
                                                    data-bs-toggle="tab" href="#productnav-schedule" role="tab">
                                                    Scheduled <span
                                                        class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($sch_count) ? $sch_count : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="{{ route('manage_list', ['Nstatus' =>'Draft']) }}" method="GET" id="drfTab">
                                                <a class="nav-link fw-semibold text-warning " id="draft_tab"
                                                    data-bs-toggle="tab" href="#productnav-draft" role="tab">
                                                    Draft<span
                                                        class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($draft_count) ? $draft_count : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="#" method="POST" id="searchTab">
                                                <a class="nav-link fw-semibold text-warning " id="search_tab"
                                                    style="display: none" data-bs-toggle="tab" href="#productnav-search"
                                                    role="tab">
                                                    Search<span
                                                        class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($result_count) ? $result_count : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        {{-- tab end --}}
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @php
                                    // dd($publish_data);
                                @endphp
                                {{-- publish blog start --}}
                                @isset($publish_data)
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
                                                        style="width:180px;">List</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Published</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:120px;">Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($publish_data as $list)
                                                    {{-- {{ $list }} --}}
                                                    <tr>
                                                        {{-- check start --}}
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $list->list_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- check end --}}
                                                        {{-- Blog details start --}}
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_list_details = get_list_details(
                                                                                $list->list_id,
                                                                            );
                                                                            // dd($get_list_details)
                                                                        @endphp
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/list_image_thumbnails') }}/{{ $get_list_details->gallery_image }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $blog_title = substr(
                                                                                    $list->list_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($blog_name);
                                                                                $text = strip_tags($blog_title);
                                                                            @endphp
                                                                            {{ $text }}
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- Blog details end --}}
                                                        {{-- status start --}}
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span
                                                                class="badge {{ get_badge_color('Published') }}">Published</span>
                                                        </td>
                                                        {{-- status end --}}
                                                        {{-- published start --}}
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $list->list_publish_dt }}</span>
                                                        </td>
                                                        {{-- published end --}}
                                                        {{-- update start --}}
                                                        @php
                                                            $timeComponents = explode(':', $list->list_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $list->list_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        {{-- update end --}}
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <li  data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Visibility">
                                                                        <div class="form-check form-switch" dir="ltr">
                                                                            <input type="checkbox" class="form-check-input customSwitchsizesmList"
                                                                                @if ($list->list_visibility == 'Show')
                                                                                checked
                                                                                @endif
                                                                                data-list-id="{{ $list->list_id }}">
                                                                        </div>
                                                                    </li>
                                                                    <a href="#">
                                                                        <li class="list-inline-item c-pointer"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="View">
                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                    </li>
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a class="dropdown-item edit-list"
                                                                            href="{{ route('edit_list', ['list_id' => Crypt::encryptString($list->list_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $list->list_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($publish_data) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Publish List Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    list for you.</p>
                                            </div>
                                        @endif
                                        @if (!empty($publish_data))
                                        {{ $publish_data->onEachSide(0)->links() }}
                                    @endif
                                    </div>
                                @endisset
                                {{-- publish blog end --}}
                                {{-- scheduled blog start --}}
                                @isset($sch_data)
                                    <div class="tab-pane" id="productnav-schedule" role="tabpanel">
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
                                                        style="width:180px;">List</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Published</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:120px;">Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($sch_data as $list)
                                                    {{-- {{ $list }} --}}
                                                    <tr>
                                                        {{-- check start --}}
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $list->list_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- check end --}}
                                                        {{-- Blog details start --}}
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_list_details = get_list_details(
                                                                                $list->list_id,
                                                                            );
                                                                            // dd($get_list_details)
                                                                        @endphp
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/list_image_thumbnails') }}/{{ $get_list_details->gallery_image }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $blog_title = substr(
                                                                                    $list->list_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($blog_name);
                                                                                $text = strip_tags($blog_title);
                                                                            @endphp
                                                                            {{ $text }}
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- Blog details end --}}
                                                        {{-- status start --}}
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span
                                                                class="badge {{ get_badge_color('Scheduled') }}">Scheduled</span>
                                                        </td>
                                                        {{-- status end --}}
                                                        {{-- published start --}}
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $list->list_publish_dt }}</span>
                                                        </td>
                                                        {{-- published end --}}
                                                        {{-- update start --}}
                                                        @php
                                                            $timeComponents = explode(':', $list->list_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $list->list_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        {{-- update end --}}
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <a href="#">
                                                                        <li class="list-inline-item c-pointer"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="View">
                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                    </li>
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a class="dropdown-item edit-list"
                                                                            href="{{ route('edit_list', ['list_id' => Crypt::encryptString($list->list_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $list->list_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($sch_data) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Scheduled List Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    list for you.</p>
                                            </div>
                                        @endif
                                        @if (!empty($sch_data))
                                            {{ $sch_data->onEachSide(0)->links() }}
                                        @endif
                                    </div>
                                @endisset
                                {{-- scheduled blog end --}}
                                {{-- draft blog section start --}}
                                @isset($draft_data)
                                    <div class="tab-pane" id="productnav-draft" role="tabpanel">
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
                                                        style="width:180px;">List</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Published</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:120px;">Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($draft_data as $list)
                                                    {{-- {{ $list }} --}}
                                                    <tr>
                                                        {{-- check start --}}
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $list->list_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- check end --}}
                                                        {{-- Blog details start --}}
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_list_details = get_list_details(
                                                                                $list->list_id,
                                                                            );
                                                                            // dd($get_list_details)
                                                                        @endphp
                                                                        @if (isset($get_list_details->gallery_image))
                                                                            <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                                style="overflow: hidden;padding-top:5px !important">
                                                                                <img src="{{ asset('assets/list_image_thumbnails') }}/{{ $get_list_details->gallery_image }}"
                                                                                    alt="" class="img-fluid d-block">
                                                                            </div>
                                                                        @else
                                                                            <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                                style="overflow: hidden;padding-top:5px !important">
                                                                                <img src="" alt="No Img"
                                                                                    class="img-fluid d-block">
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $blog_title = substr(
                                                                                    $list->list_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($blog_name);
                                                                                $text = strip_tags($blog_title);
                                                                            @endphp
                                                                            {{ $text }}
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- Blog details end --}}
                                                        {{-- status start --}}
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span class="badge {{ get_badge_color('Draft') }}">Draft</span>
                                                        </td>
                                                        {{-- status end --}}
                                                        {{-- published start --}}
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $list->list_publish_dt }}</span>
                                                        </td>
                                                        {{-- published end --}}
                                                        {{-- update start --}}
                                                        @php
                                                            $timeComponents = explode(':', $list->list_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $list->list_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        {{-- update end --}}
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <a href="#">
                                                                        <li class="list-inline-item c-pointer"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="View">
                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                    </li>
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a class="dropdown-item edit-list"
                                                                            href="{{ route('edit_list', ['list_id' => Crypt::encryptString($list->list_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $list->list_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($draft_data) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Draft List Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    list for you.</p>
                                            </div>
                                        @endif
                                        @if (!empty($draft_data))
                                        {{ $draft_data->onEachSide(0)->links() }}
                                    @endif
                                    </div>
                                @endisset
                                {{-- draft blog section end --}}
                                {{-- search blog section start --}}
                                @isset($result)
                                    <div class="tab-pane" style="display:none" id="productnav-search" role="tabpanel">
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
                                                        style="width:180px;">List</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Published</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:120px;">Last
                                                        Update</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($result as $list)
                                                    <tr>
                                                        {{-- check start --}}
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $list->list_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- check end --}}
                                                        {{-- Blog details start --}}
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_list_details = get_list_details(
                                                                                $list->list_id,
                                                                            );
                                                                            // dd($get_list_details)
                                                                        @endphp
                                                                        @if (isset($get_list_details->gallery_image))
                                                                            <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                                style="overflow: hidden;padding-top:5px !important">
                                                                                <img src="{{ asset('assets/list_image_thumbnails') }}/{{ $get_list_details->gallery_image }}"
                                                                                    alt="" class="img-fluid d-block">
                                                                            </div>
                                                                        @else
                                                                            <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                                style="overflow: hidden;padding-top:5px !important">
                                                                                <img src="" alt="No Img"
                                                                                    class="img-fluid d-block">
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $blog_title = substr(
                                                                                    $list->list_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($blog_name);
                                                                                $text = strip_tags($blog_title);
                                                                            @endphp
                                                                            {{ $text }}
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        {{-- Blog details end --}}
                                                        {{-- status start --}}
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span
                                                                class="badge {{ get_badge_color($list->list_status) }}">{{ $list->list_status }}</span>
                                                        </td>
                                                        {{-- status end --}}
                                                        {{-- published start --}}
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $list->list_publish_dt }}</span>
                                                        </td>
                                                        {{-- published end --}}
                                                        {{-- update start --}}
                                                        @php
                                                            $timeComponents = explode(':', $list->list_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $list->list_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        {{-- update end --}}
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    @if ($list->list_status == 'Published')
                                                                    <li  data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Visibility">
                                                                        <div class="form-check form-switch" dir="ltr">
                                                                            <input type="checkbox" class="form-check-input customSwitchsizesmList"
                                                                                @if ($list->list_visibility == 'Show')
                                                                                checked
                                                                                @endif
                                                                                data-list-id="{{ $list->list_id }}">
                                                                        </div>
                                                                    </li>
                                                                    @endif
                                                                    <a href="#">
                                                                        <li class="list-inline-item c-pointer"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="View">
                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                    </li>
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a class="dropdown-item edit-list"
                                                                            href="{{ route('edit_list', ['list_id' => Crypt::encryptString($list->list_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $list->list_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @if (count($result) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Search List Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    list for you.</p>
                                            </div>
                                        @endif
                                        @if (!empty($result))
                                            {{ $result->onEachSide(0)->links() }}
                                        @endif
                                    </div>
                                @endisset
                                {{-- search blog section end --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a List ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your List will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_list_post') }}" method="post" id="deleteCategory">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_cat_id">
                                <button type="button" class="btn btn-danger" id="delete_all_category">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <script>
        function deleteSingleCategory(e, category_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(category_id);
            deleteCategory.show();
        }
    </script>
    <script>
         function select_all(e) {
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

    </script>
    <script>
        $('#delete_all_category').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'List Added',
                    text: 'List has been added successfully',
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
            @elseif (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'List Modified',
                    text: 'List has been modified successfully',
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
            @elseif (request()->success == 'deleted')

                new Notify({
                    status: 'success',
                    title: 'List Deleted',
                    text: 'List has been deleted successfully',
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
        $(document).ready(function() {
            $("#scheduled_tab").on("click", function() {
                $("#schTab").submit();
            });
            $("#published_tab").on("click", function() {
                $("#pubTab").submit();
            });
            $("#draft_tab").on("click", function() {
                $("#drfTab").submit();
            });
            $("#hidden_tab").on("click", function() {
                $("#hiddenTab").submit();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (isset($status))
                @if (is_array($status) && count($status) > 0)
                    var productStatus2 = @json($status);
                    var firstStatus = productStatus2[0].trim();
                    // console.log('Array status:', productStatus2);
                    var arrangedStatuses = ['Published', 'Scheduled', 'Draft'];

                    if (arrangedStatuses.includes(firstStatus)) {
                        // console.log(firstStatus);
                        // console.log('Yes, found');
                        setActiveTab(firstStatus);
                    } else {
                        // console.log('not found');
                    }
                @else
                    // console.log(@json($status));
                    setActiveTab(@json($status));
                @endif
            @endif
            function setActiveTab(status) {
                // $("li.nav-item").removeClass("active");
                console.log('Set active tab:', status);
                if (status === "Published") {
                    // console.log('publish active');
                    $("#published_tab").addClass('active');
                    $("#productnav-published").addClass('active').css('display', 'block');
                    $("#scheduled_tab").removeClass('active');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                } else if (status === "Scheduled") {
                    // console.log('scheduled active');
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active').css('display', 'none');
                    $("#scheduled_tab").addClass('active');
                    $("#productnav-schedule").addClass('active').css('display', 'block');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                } else if (status === "Draft") {
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active').css('display', 'none');
                    $("#scheduled_tab").removeClass('active');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").addClass('active');
                    $("#productnav-draft").addClass('active').css('display', 'block');
                } else if (status === "Search") {
                    $("#published_tab").removeClass('active').css('display', 'none');
                    $("#productnav-published").removeClass('active').css('display', 'none');
                    // console.log('draft active');
                    $("#scheduled_tab").removeClass('active').css('display', 'none');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").removeClass('active').css('display', 'none');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                    $("#search_tab").addClass('active').css('display', 'block');
                    $("#productnav-search").addClass('active').css('display', 'block');
                } else {
                    $("#published_tab").addClass('active');
                    $("#productnav-published").addClass('active').css('display', 'block');
                    $("#scheduled_tab").removeClass('active');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                }
            }
        });
    </script>
    {{-- <script>
        $(document).ready(function() {
            var pub_count = $("#pub_count").data("pub-count");

            $("#pubTab").on("click", function() {
                $("#published_tab").addClass('active');
                $("#productnav-published").addClass('active').css('display', 'block');
                $("#scheduled_tab").removeClass('active');
                $("#productnav-schedule").removeClass('active').css('display', 'none');
                $("#draft_tab").removeClass('active');
                $("#productnav-draft").removeClass('active').css('display', 'none');
            });
            $("#schTab").on("click", function() {
                $("#published_tab").removeClass('active');
                $("#productnav-published").removeClass('active').css('display', 'none');
                $("#scheduled_tab").addClass('active');
                $("#productnav-schedule").addClass('active').css('display', 'block');
                $("#draft_tab").removeClass('active');
                $("#productnav-draft").removeClass('active').css('display', 'none');
            });
            $("#drfTab").on("click", function() {
                $("#published_tab").removeClass('active');
                $("#productnav-published").removeClass('active').css('display', 'none');
                $("#scheduled_tab").removeClass('active');
                $("#productnav-schedule").removeClass('active').css('display', 'none');
                $("#draft_tab").addClass('active');
                $("#productnav-draft").addClass('active').css('display', 'block');
            });
        });
    </script> --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function () {
            $('.customSwitchsizesmList').click(function() {
                // console.log("clicked");
                var $this = $(this);
                var checked = $(this).prop('checked');
                var status = checked ? 'Show' : 'Hide';
                var listId = $(this).data('list-id');
                $.ajax({
                    url: '/admin/update-list-visibilty',
                    method: 'POST',
                    data: {
                        id: listId,
                        status: status
                    },
                    success: function(response) {
                        // console.log(response);
                        var url = $(this).attr('href');
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });
        });
    </script>
@endsection
