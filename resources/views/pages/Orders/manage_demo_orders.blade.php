@extends('master-layout')
@section('page-content')
    <style>
        .multi-product tr {
            border-bottom: transparent !important;
        }

        .multi-product:last-child {
            border-bottom: !important;
        }

        .shipping-btn {
            width: 205px;
        }

        .down-arrow {
            transition: .3s ease-in-out;
        }

        .transform {
            transform: rotate(180deg);
        }

        .multi-product-row-inner {
            background-color: #0ab19b59;
        }

        .multi-product-data {
            display: none;
            border-bottom: 1px solid  #f7b96738;
            background-color: #0ab19b24 !important;
            margin-bottom: 17px;
        }

        .table-responsive {
            width: 1630px;
            background-color: white;
            overflow-x: auto;
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Orders</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Manage Orders</li>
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
                                <h5 class="card-title mb-0 flex-grow-1">Order History</h5>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModal"><i
                                            class="ri-add-line align-bottom me-1"></i> Create Order</button>
                                    <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                            class="ri-delete-bin-2-line"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form>
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" class="form-control search"
                                                placeholder="Search for order ID, customer, order status or something...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-6">
                                        <div>
                                            <input type="text" class="form-control" data-provider="flatpickr"
                                                data-date-format="d M, Y" data-range-date="true" id="demo-datepicker"
                                                placeholder="Select date">
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-4 text-end">
                                        <div>
                                            <button type="button" class="btn btn-primary "> <i
                                                    class="ri-equalizer-fill me-1 align-bottom"></i>
                                                Filters
                                            </button>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                        </div>
                        <div class="card-body pt-0">
                            @php
                                // dd(request()->route()->action['as']);
                                // manage_orders
                            @endphp
                            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active All py-3" id="All" href="#" data-status="all">
                                        <i class="ri-store-2-fill me-1 align-bottom"></i> All Orders
                                        <span class="badge bg-danger align-middle ms-1">{{ $allOrderCount }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-3 Accepted" href="#" data-status="accepted">
                                        <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Accepted
                                        <span class="badge bg-danger align-middle ms-1">{{ $acceptedOrderCount }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-3 Delivered" href="#" data-status="delivered">
                                        <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Delivered
                                        <span class="badge bg-danger align-middle ms-1">{{ $deliveredOrderCount }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-3 Rejected" href="#" data-status="rejected">
                                        <i class="ri-close-circle-line me-1 align-bottom"></i> Rejected
                                        <span class="badge bg-danger align-middle ms-1">{{ $rejectedOrderCount }}</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="table-responsive  ">
                                <div class="tab-content text-muted" id="orderContent">
                                    @isset($allOrder)
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">
                                                <thead class="text-muted table-light">
                                                    <tr class="text-uppercase">
                                                        <th scope="col" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="checkAll"
                                                                    value="option">
                                                            </div>
                                                        </th>
                                                        <th class="sort" data-sort="id" style="width: 151px">Order ID</th>
                                                        <th class="sort" data-sort="customer_name" style="width:140px">
                                                            Customer</th>
                                                        <th class="sort" data-sort="product_name" style="width: 157px">
                                                            Product</th>
                                                        <th class="sort" data-sort="date" style="width: 216px">Order Date
                                                        </th>
                                                        <th class="sort" data-sort="amount" style="width: 216px">Amount
                                                        </th>
                                                        <th class="sort" data-sort="payment" style="width: 197px">Payment
                                                            Method</th>
                                                        <th class="sort" data-sort="status" style="width: 230px">Delivery
                                                            Status</th>
                                                        <th class="sort" data-sort="city"
                                                            style="text-align: center; width:260px;">
                                                            Action
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list form-check-all">
                                                </tbody>
                                            </table>
                                            @if (count($allOrder) == 0)
                                                <div class="noresult">
                                                    <div class="text-center">
                                                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                            colors="primary:#405189,secondary:#0ab39c"
                                                            style="width:75px;height:75px"></lord-icon>
                                                        <h5 class="mt-2">Sorry! No Result Found</h5>
                                                        <p class="text-muted">We've searched more than 150+ Orders We did
                                                            not find any orders for you search.</p>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!empty($allOrder))
                                                {{ $allOrder->onEachSide(0)->links() }}
                                            @endif
                                        </div>
                                    @endisset
                                </div>
                            </div>
                            <div class="table-responsive  ">
                                <div class="tab-content text-muted" id="orderContent">
                                    <div class="tab-pane active" id="home1" role="tabpanel">
                                        <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                            <tbody class="list form-check-all ">

                                                <tr>
                                                    <th scope="row"style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="checkAll" value="option1">
                                                        </div>
                                                    </th>
                                                    <td class="id" style="width: 140px"><a href="#"
                                                            class="fw-medium link-primary">3</a>
                                                    </td>
                                                    <td class="customer_name"style="width:140px">srinath sinu
                                                    </td>
                                                    <td class="product_name" style="width: 157px">Lorem ipsum dolor
                                                    </td>
                                                    <td class="date" style="width:216px">08 Oct, 2024, <small
                                                            class="text-muted">12:45
                                                            PM</small></td>
                                                    <td class="amount" style="width: 216px">$250</td>
                                                    <td class="payment" style="width: 197px">Cash</td>
                                                    <td class="status" style="width:230px"><span
                                                            class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                    </td>
                                                    <td style="text-align: right;width:260px">
                                                        <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="View">
                                                                <a href="#" class="text-primary d-inline-block">
                                                                    <i class="ri-eye-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Approve">
                                                                <a onclick="approveAction(event,1)"
                                                                    class="text-primary d-inline-block edit-item-btn">
                                                                    <button type="button" class="btn w-sm btn-info"
                                                                        id="apv_btn">Approve</button>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Reject">
                                                                <a onclick="rejectAction(event,1)"
                                                                    class="text-danger d-inline-block remove-item-btn"
                                                                    data-bs-toggle="modal">
                                                                    <button type="button" class="btn w-sm btn-danger"
                                                                        id="rjct_btn">Reject</button>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>

                                                </tr>


                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <div class="tab-content text-muted" id="orderContent">
                                    <div class="tab-pane active" id="home1" role="tabpanel">
                                        <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                            <tbody class="list form-check-all ">

                                                <tr>
                                                    <th scope="row"style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="checkAll" value="option1">
                                                        </div>
                                                    </th>
                                                    <td class="id" style="width: 140px"><a href="#"
                                                            class="fw-medium link-primary">3</a>
                                                    </td>
                                                    <td class="customer_name"style="width:140px">srinath sinu
                                                    </td>
                                                    <td class="product_name" style="width: 157px">Lorem ipsum dolor
                                                    </td>
                                                    <td class="date" style="width:216px">08 Oct, 2024, <small
                                                            class="text-muted">12:45
                                                            PM</small></td>
                                                    <td class="amount" style="width: 216px">$250</td>
                                                    <td class="payment" style="width: 197px">Cash</td>
                                                    <td class="status" style="width:230px"><span
                                                            class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                    </td>
                                                    <td style="text-align: right;width:260px">
                                                        <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="View">
                                                                <a href="#" class="text-primary d-inline-block">
                                                                    <i class="ri-eye-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Approve">
                                                                <a onclick="approveAction(event,1)"
                                                                    class="text-primary d-inline-block edit-item-btn">
                                                                    <button type="button" class="btn w-sm btn-info"
                                                                        id="apv_btn">Approve</button>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Reject">
                                                                <a onclick="rejectAction(event,1)"
                                                                    class="text-danger d-inline-block remove-item-btn"
                                                                    data-bs-toggle="modal">
                                                                    <button type="button" class="btn w-sm btn-danger"
                                                                        id="rjct_btn">Reject</button>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>

                                                </tr>


                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            </div>
                            <div class="multi-products">
                                <div class="table-responsive  multi-product-row cursor-pointer">
                                    <div class="tab-content text-muted  multi-product-row-inner" id="orderContent">
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                                <tbody class="list form-check-all ">

                                                    <tr>
                                                        <th scope="row"style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">3</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu
                                                        </td>
                                                        <td class="product_name" style="width: 157px">5 products <img
                                                                class="down-arrow "
                                                                src="{{ asset('assets/style_image/down-arrow1.svg') }}"
                                                                alt="" style="width:9px;margin-left:5px;">
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="text-align: right;width:260px">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">approve</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>


                                                </tbody>

                                            </table>

                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive   multi-product-data ">
                                    <div class="tab-content text-muted" id="orderContent">
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                                <tbody class="list form-check-all">

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">3</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Demo Sch 1
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">2</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Digital Product Sch
                                                            1ggt
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">2</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Digital Product Sch
                                                            1ggt
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">2</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Digital Product Sch
                                                            1ggt
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">1</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">New Product1
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$150</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">pending</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a onclick="approveAction(event,1)"
                                                                        class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button" class="btn w-sm btn-info"
                                                                            id="apv_btn">Approve</button>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Reject">
                                                                    <a onclick="rejectAction(event,1)"
                                                                        class="text-danger d-inline-block remove-item-btn"
                                                                        data-bs-toggle="modal">
                                                                        <button type="button" class="btn w-sm btn-danger"
                                                                            id="rjct_btn">Reject</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>



                            </div>
                            <div class="multi-products">
                                <div class="table-responsive  multi-product-row cursor-pointer">
                                    <div class="tab-content text-muted multi-product-row-inner" id="orderContent">
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                                <tbody class="list form-check-all ">

                                                    <tr>
                                                        <th scope="row"style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">3</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu
                                                        </td>
                                                        <td class="product_name" style="width: 157px">3 products <img
                                                                class="down-arrow "
                                                                src="{{ asset('assets/style_image/down-arrow1.svg') }}"
                                                                alt="" style="width:9px;margin-left:5px;">
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="text-align: right;width:260px">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">approve</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>


                                                </tbody>

                                            </table>

                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive   multi-product-data ">
                                    <div class="tab-content text-muted" id="orderContent">
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                                <tbody class="list form-check-all">

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">3</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Demo Sch 1
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">2</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Digital Product Sch
                                                            1ggt
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">1</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">New Product1
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$150</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">pending</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a onclick="approveAction(event,1)"
                                                                        class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button" class="btn w-sm btn-info"
                                                                            id="apv_btn">Approve</button>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Reject">
                                                                    <a onclick="rejectAction(event,1)"
                                                                        class="text-danger d-inline-block remove-item-btn"
                                                                        data-bs-toggle="modal">
                                                                        <button type="button" class="btn w-sm btn-danger"
                                                                            id="rjct_btn">Reject</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive  ">
                                <div class="tab-content text-muted" id="orderContent">
                                    <div class="tab-pane active" id="home1" role="tabpanel">
                                        <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                            <tbody class="list form-check-all ">

                                                <tr>
                                                    <th scope="row"style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="checkAll" value="option1">
                                                        </div>
                                                    </th>
                                                    <td class="id" style="width: 140px"><a href="#"
                                                            class="fw-medium link-primary">3</a>
                                                    </td>
                                                    <td class="customer_name"style="width:140px">srinath sinu
                                                    </td>
                                                    <td class="product_name" style="width: 157px">Lorem ipsum dolor
                                                    </td>
                                                    <td class="date" style="width:216px">08 Oct, 2024, <small
                                                            class="text-muted">12:45
                                                            PM</small></td>
                                                    <td class="amount" style="width: 216px">$250</td>
                                                    <td class="payment" style="width: 197px">Cash</td>
                                                    <td class="status" style="width:230px"><span
                                                            class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                    </td>
                                                    <td style="text-align: right;width:260px">
                                                        <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="View">
                                                                <a href="#" class="text-primary d-inline-block">
                                                                    <i class="ri-eye-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Approve">
                                                                <a onclick="approveAction(event,1)"
                                                                    class="text-primary d-inline-block edit-item-btn">
                                                                    <button type="button" class="btn w-sm btn-info"
                                                                        id="apv_btn">Approve</button>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Reject">
                                                                <a onclick="rejectAction(event,1)"
                                                                    class="text-danger d-inline-block remove-item-btn"
                                                                    data-bs-toggle="modal">
                                                                    <button type="button" class="btn w-sm btn-danger"
                                                                        id="rjct_btn">Reject</button>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>

                                                </tr>


                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            </div>

                            <div class="multi-products">
                                <div class="table-responsive  multi-product-row cursor-pointer">
                                    <div class="tab-content text-muted multi-product-row-inner" id="orderContent">
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                                <tbody class="list form-check-all ">

                                                    <tr>
                                                        <th scope="row"style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">3</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu
                                                        </td>
                                                        <td class="product_name" style="width: 157px">2 products <img
                                                                class="down-arrow "
                                                                src="{{ asset('assets/style_image/down-arrow1.svg') }}"
                                                                alt="" style="width:9px;margin-left:5px;">
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="text-align: right;width:260px">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">approve</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>


                                                </tbody>

                                            </table>

                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive   multi-product-data ">
                                    <div class="tab-content text-muted" id="orderContent">
                                        <div class="tab-pane active" id="home1" role="tabpanel">
                                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                                <tbody class="list form-check-all">

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">3</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Demo Sch 1
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <th scope="row" style="width: 25px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="checkAll" value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="id" style="width: 140px"><a href="#"
                                                                class="fw-medium link-primary">2</a>
                                                        </td>
                                                        <td class="customer_name"style="width:140px">srinath sinu</td>
                                                        <td class="product_name" style="width: 157px">Digital Product Sch
                                                            1ggt
                                                        </td>
                                                        <td class="date" style="width:216px">08 Oct, 2024, <small
                                                                class="text-muted">12:45
                                                                PM</small></td>
                                                        <td class="amount" style="width: 216px">$250</td>
                                                        <td class="payment" style="width: 197px">Cash</td>
                                                        <td class="status" style="width:230px"><span
                                                                class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                        </td>
                                                        <td style="width:260px;text-align:right;">
                                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="View">
                                                                    <a href="#" class="text-primary d-inline-block">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Approve">
                                                                    <a class="text-primary d-inline-block edit-item-btn">
                                                                        <button type="button"
                                                                            class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>

                                                    </tr>


                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive  ">
                                <div class="tab-content text-muted" id="orderContent">
                                    <div class="tab-pane active" id="home1" role="tabpanel">
                                        <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                            <tbody class="list form-check-all ">

                                                <tr>
                                                    <th scope="row"style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="checkAll" value="option1">
                                                        </div>
                                                    </th>
                                                    <td class="id" style="width: 140px"><a href="#"
                                                            class="fw-medium link-primary">3</a>
                                                    </td>
                                                    <td class="customer_name"style="width:140px">srinath sinu
                                                    </td>
                                                    <td class="product_name" style="width: 157px">Lorem ipsum dolor
                                                    </td>
                                                    <td class="date" style="width:216px">08 Oct, 2024, <small
                                                            class="text-muted">12:45
                                                            PM</small></td>
                                                    <td class="amount" style="width: 216px">$250</td>
                                                    <td class="payment" style="width: 197px">Cash</td>
                                                    <td class="status" style="width:230px"><span
                                                            class="badge badge-soft-warning text-uppercase">Accepted</span>
                                                    </td>
                                                    <td style="text-align: right;width:260px">
                                                        <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="View">
                                                                <a href="#" class="text-primary d-inline-block">
                                                                    <i class="ri-eye-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Approve">
                                                                <a class="text-primary d-inline-block edit-item-btn">
                                                                    <button type="button"
                                                                        class="btn w-sm btn-info shipping-btn">shipping</button>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>

                                                </tr>


                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            </div>
                            <!-- Varying modal content -->
                            <div class="modal fade" id="showRejectModal" tabindex="-1"
                                aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="varyingcontentModalLabel">Reason To Reject the
                                                Order</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="{{ route('reject_order_status_post') }}"
                                                id="rejectOrderForm">
                                                @csrf
                                                <input type="hidden" name="order_status" value="rejected">
                                                <input type="hidden" name="order_id" id="order_id" value="">
                                                <div class="mb-3">
                                                    <label for="message-text" class="col-form-label">Message:</label>
                                                    <textarea class="form-control" name="reject_msg" id="message_text" rows="4"></textarea>
                                                </div>
                                            </form>
                                            <div class="mb-0">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <label for="inputEmail3" class="form-label fs-11"><span>Quick
                                                                Notes <i
                                                                    class="ri-information-line align-middle text-info"
                                                                    data-bs-toggle="tooltip" title="Quick Notes"
                                                                    data-bs-original-title="Choose the relevant quick note "
                                                                    aria-label="Choose the relevant quick note "></i></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hstack flex-wrap gap-2 mb-3 mb-lg-0">
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="" onclick="quicknotesApplySingle(event)"
                                                    data-bs-trigger="hover" data-bs-toggle="tooltip"
                                                    value="Organizational restructuring : Due to organizational restructuring, your position will be transferred to a new Hiring Manager."
                                                    data-bs-original-title="Due to organizational restructuring, your position will be transferred to a new Hiring Manager.">Organizational
                                                    restructuring</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="" onclick="quicknotesApplySingle(event)"
                                                    data-bs-trigger="hover" data-bs-toggle="tooltip"
                                                    value="Reason Not Listed : I have a different reason that is not included in&nbsp;this&nbsp;list."
                                                    data-bs-original-title="I have a different reason that is not included in&nbsp;this&nbsp;list.">Reason
                                                    Not Listed</button>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="button" id="submitBtnRejectModal"
                                                class="btn btn-primary">Send
                                                message</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade flip" id="deleteOrder" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-body p-5 text-center">
                                            <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                                colors="primary:#405189,secondary:#f06548"
                                                style="width:90px;height:90px"></lord-icon>
                                            <div class="mt-4 text-center">
                                                <h4>You are about to delete a order ?</h4>
                                                <p class="text-muted fs-15 mb-4">Deleting your order will remove
                                                    all of your information from our database.</p>
                                                <div class="hstack gap-2 justify-content-center remove">
                                                    <button
                                                        class="btn btn-link link-success fw-medium text-decoration-none"
                                                        data-bs-dismiss="modal"><i
                                                            class="ri-close-line me-1 align-middle"></i>
                                                        Close</button>
                                                    <button class="btn btn-danger" id="delete-record">Yes,
                                                        Delete It</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end modal -->
                        </div>

                    </div>

                </div>
                <!--end col-->
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $(".multi-product-row").click(function() {
                let parent = $(this).closest(".multi-products");
                let multiProductData = parent.find(".multi-product-data");
                $(this).find('.down-arrow').toggleClass('transform');
                multiProductData.slideToggle("slow");
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".nav-link").click(function(e) {
                e.preventDefault();

                let status = $(this).data("status");

                $.ajax({
                    url: "{{ route('fetch_orders') }}",
                    type: "GET",
                    data: {
                        status: status
                    },
                    success: function(response) {
                        $("#orderContent").html(response);
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".multi-product-row input[type='checkbox']").change(function() {
                let isChecked = $(this).prop("checked"); // Check if checked or not
                let parentRow = $(this).closest(".multi-product-row"); // Find parent row
                let nextTable = parentRow.next(".multi-product-data"); // Find related table

                // Set all checkboxes in multi-product-data based on the main checkbox
                nextTable.find("input[type='checkbox']").prop("checked", isChecked);
            });

            // When a checkbox inside multi-product-data is clicked
            $(".multi-product-data input[type='checkbox']").change(function() {
                let parentTable = $(this).closest(".multi-product-data"); // Get the table
                let parentRow = parentTable.prev(".multi-product-row"); // Get the corresponding row

                // Check if all checkboxes inside multi-product-data are checked
                let allChecked = parentTable.find("tbody input[type='checkbox']").length === parentTable
                    .find("tbody input[type='checkbox']:checked").length;

                // If all checkboxes inside multi-product-data are checked, check the main row checkbox, otherwise uncheck it
                parentRow.find("input[type='checkbox']").prop("checked", allChecked);
            });

            // When the "Select All" checkbox inside multi-product-data is clicked
            $(".multi-product-data thead input[type='checkbox']").change(function() {
                let isChecked = $(this).prop("checked"); // Check if it's checked
                let parentTable = $(this).closest(".multi-product-data"); // Get the table
                let parentRow = parentTable.prev(".multi-product-row"); // Get the corresponding row

                // Select/unselect all checkboxes inside multi-product-data
                parentTable.find("tbody input[type='checkbox']").prop("checked", isChecked);

                // Also sync the main row checkbox with "Select All" checkbox
                parentRow.find("input[type='checkbox']").prop("checked", isChecked);
            });
        });
    </script>
@endsection
