@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Coupons</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Promotion &
                                        Discounts</a></li>
                                <li class="breadcrumb-item active">Manage Coupons</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Of Coupons <span class="fs-14">(
                                        {{ count($allCoupon) }}
                                        )</span></h5>
                                <div id="pub_count" data-pub-count="{{ count($availableCoupons) }}" hidden></div>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_coupons') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Coupon</button></a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="coupon_name" class="form-control search"
                                                value="" placeholder="Search for coupon...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_coupons') }}">Reset</a>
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
                                            <form action="{{ route('manage_coupons', ['Nstatus' => 'Published']) }}"
                                                method="GET" id="pubTab">
                                                <a class="nav-link  fw-semibold text-primary " id="published_tab"
                                                    data-bs-toggle="tab" href="#productnav-published" role="tab">
                                                    Avaliable<span
                                                        class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($availableCoupons) ? count($availableCoupons) : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="{{ route('manage_coupons', ['Nstatus' => 'Scheduled']) }}"
                                                method="GET" id="schTab">
                                                <a class="nav-link fw-semibold text-primary " id="scheduled_tab"
                                                    data-bs-toggle="tab" href="#productnav-schedule" role="tab">
                                                    Upcoming <span
                                                        class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($upcomingCoupons) ? count($upcomingCoupons) : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                        <li class="nav-item">
                                            <form action="{{ route('manage_coupons', ['Nstatus' => 'Draft']) }}"
                                                method="GET" id="drfTab">
                                                <a class="nav-link fw-semibold text-warning " id="draft_tab"
                                                    data-bs-toggle="tab" href="#productnav-draft" role="tab">
                                                    Expired<span
                                                        class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($expiredCoupons) ? count($expiredCoupons) : '0' }}</span>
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
                                    // dd($availableCoupons);
                                @endphp
                                @isset($availableCoupons)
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
                                                        style="width:180px;">Coupon</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Coupon Code</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:100px;">Off Value</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Coupon validity</th>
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
                                                @forelse ($availableCoupons as $cp)
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $cp->coupon_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $coupon_title = substr(
                                                                                    $cp->coupon_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($coupon_title);
                                                                                $text = strip_tags($coupon_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $cp_desc = strip_tags(
                                                                                        $cp->coupon_desc,
                                                                                    );
                                                                                    $cp_desc = substr($cp_desc, 0, 40);
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $cp_desc }}...</span>
                                                                                {{-- <span
                                                                    class="fw-medium">{!! $cp->coupon_desc !!}</span> --}}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_code }}</span>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span
                                                                class="badge {{ get_badge_color('Published') }}">Avaliable</span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            @php
                                                                $value = $cp->coupon_off_value;
                                                                $sign =
                                                                    $cp->coupon_off_type == 'percentage' ? '%' : '₹';
                                                            @endphp
                                                            <span
                                                                class="fw-medium">{{ $value }}{{ $sign }}</span><br>
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_validity }}</span>
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_publish_date }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $cp->coupon_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $cp->coupon_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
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
                                                                            href="{{ route('edit_coupon', ['coupon_id' => Crypt::encryptString($cp->coupon_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $cp->coupon_id }}')"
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
                                        @if (count($availableCoupons) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Available Coupon Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    Coupon for you.</p>
                                            </div>
                                        @endif
                                    </div>
                                @endisset
                                @isset($upcomingCoupons)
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
                                                        style="width:180px;">Coupon</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Coupon Code</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:100px;">Off Value</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Coupon validity</th>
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
                                                @forelse ($upcomingCoupons as $cp)
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $cp->coupon_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $coupon_title = substr(
                                                                                    $cp->coupon_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($coupon_title);
                                                                                $text = strip_tags($coupon_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $cp_desc = strip_tags(
                                                                                        $cp->coupon_desc,
                                                                                    );
                                                                                    $cp_desc = substr($cp_desc, 0, 40);
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $cp_desc }}...</span>
                                                                                {{-- <span
                                                                class="fw-medium">{!! $cp->coupon_desc !!}</span> --}}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_code }}</span>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span
                                                                class="badge {{ get_badge_color('Scheduled') }}">Upcoming</span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            @php
                                                                $value = $cp->coupon_off_value;
                                                                $sign =
                                                                    $cp->coupon_off_type == 'percentage' ? '%' : '₹';
                                                            @endphp
                                                            <span
                                                                class="fw-medium">{{ $value }}{{ $sign }}</span><br>
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_validity }}</span>
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_publish_date }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $cp->coupon_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $cp->coupon_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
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
                                                                            href="{{ route('edit_coupon', ['coupon_id' => Crypt::encryptString($cp->coupon_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $cp->coupon_id }}')"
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
                                        @if (count($upcomingCoupons) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Upcoming Coupon Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    Coupon for you.</p>
                                            </div>
                                        @endif
                                    </div>
                                @endisset
                                @isset($expiredCoupons)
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
                                                        style="width:180px;">Coupon</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Coupon Code</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Status</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:100px;">Off Value</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Coupon validity</th>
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
                                                @forelse ($expiredCoupons as $cp)
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $cp->coupon_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1">
                                                                            @php
                                                                                $coupon_title = substr(
                                                                                    $cp->coupon_title,
                                                                                    0,
                                                                                    50,
                                                                                );
                                                                                // dd($coupon_title);
                                                                                $text = strip_tags($coupon_title);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $cp_desc = strip_tags(
                                                                                        $cp->coupon_desc,
                                                                                    );
                                                                                    $cp_desc = substr($cp_desc, 0, 40);
                                                                                @endphp
                                                                                <span
                                                                                    class="fw-medium">{{ $cp_desc }}...</span>
                                                                                {{-- <span
                                                                class="fw-medium">{!! $cp->coupon_desc !!}</span> --}}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_code }}</span>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="badge {{ get_badge_color('Draft') }}">Expired</span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            @php
                                                                $value = $cp->coupon_off_value;
                                                                $sign =
                                                                    $cp->coupon_off_type == 'percentage' ? '%' : '₹';
                                                            @endphp
                                                            <span
                                                                class="fw-medium">{{ $value }}{{ $sign }}</span><br>
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_validity }}</span>
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $cp->coupon_publish_date }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $cp->coupon_update_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $cp->coupon_update_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }} {{ $ampm }}</span>
                                                        </td>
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
                                                                            href="{{ route('edit_coupon', ['coupon_id' => Crypt::encryptString($cp->coupon_id)]) }}"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $cp->coupon_id }}')"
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
                                        @if (count($expiredCoupons) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Expired Coupon Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    Coupon for you.</p>
                                            </div>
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
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a Coupon ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Coupon will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_coupon_post') }}" method="post" id="deleteCategory">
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

        function deleteMultipleCategory(e) {
            var count_category_selected = 0;
            const category_id = [];
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true) {
                    count_category_selected++;
                    category_id.push(element.value);
                }
            });
            if (count_category_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Coupon To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(category_id);
                var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                    keyboard: false
                });
                $('#selected_cat_id').val(converted_id);
                deleteCategory.show();
            }
        }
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
        function select_all(e) {
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Coupon Added',
                    text: 'Coupon has been added successfully',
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
                    title: 'Coupon Modified',
                    text: 'Coupon has been modified successfully',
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
                    title: 'Coupon Deleted',
                    text: 'Coupon has been deleted successfully',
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
                    console.log('Array status:', productStatus2);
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
                    // $("#published_tab").addClass('active');
                    // $("#productnav-published").addClass('active');
                    // $("#scheduled_tab").removeClass('active');
                    // $("#productnav-schedule").removeClass('active');
                    // $("#draft_tab").removeClass('active');
                    // $("#productnav-draft").removeClass('active');
                    $("#published_tab").addClass('active');
                    $("#productnav-published").addClass('active').css('display', 'block');
                    $("#scheduled_tab").removeClass('active');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                } else if (status === "Scheduled") {
                    // console.log('scheduled active');
                    // $("#published_tab").removeClass('active');
                    // $("#productnav-published").removeClass('active');
                    // $("#scheduled_tab").addClass('active');
                    // $("#productnav-schedule").addClass('active');
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active').css('display', 'none');
                    $("#scheduled_tab").addClass('active');
                    $("#productnav-schedule").addClass('active').css('display', 'block');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                } else if (status === "Draft") {
                    // $("#published_tab").removeClass('active');
                    // $("#productnav-published").removeClass('active');
                    // // console.log('draft active');
                    // $("#draft_tab").addClass('active');
                    // $("#productnav-draft").addClass('active');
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
@endsection
