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
            border-bottom: 1px solid #f7b96738;
            background-color: #0ab19b24 !important;
            margin-bottom: 17px;
        }

        .table-responsive {
            width: 1630px;
            background-color: white;
            overflow-x: visible;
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
                        <div class="card-body pt-0 ps-0">
                            @php
                                // dd(request()->route()->action['as']);
                                // manage_orders
                            @endphp
                            <div class="ps-3" style="overflow-x: scroll">
                                <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab active All py-3" id="All" href="#"
                                            data-status="all">
                                            <i class="ri-store-2-fill me-1 align-bottom"></i> New Order
                                            <span class="badge bg-danger align-middle ms-1">{{ $allOrderCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Accepted" href="#"
                                            data-status="order approved">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Ready To Ship
                                            <span class="badge bg-danger align-middle ms-1">{{ $readyToShipCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Delivered" href="#"
                                            data-status="pickup scheduled">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> PickUp
                                            <span class="badge bg-danger align-middle ms-1">{{ $pickupCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 InTransit" href="#"
                                            data-status="order dispatched">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> In Transit
                                            <span class="badge bg-danger align-middle ms-1">{{ $dispatchedCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Delivered" href="#"
                                            data-status="order delivered">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> Delivered
                                            <span class="badge bg-danger align-middle ms-1">{{ $deliverCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Rto" href="#"
                                            data-status="return to origin">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> RTO
                                            <span class="badge bg-danger align-middle ms-1">{{ $rtoCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Rejected" href="#"
                                            data-status="rejected">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> Rejected
                                            <span class="badge bg-danger align-middle ms-1">{{ $rejectedCount }}</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="table-responsive table-card mb-1">
                                    <div class="tab-content text-muted" id="orderContent">
                                        @include('partials.partial_manage_order', [
                                            'Orders' => $allOrder,
                                            'status' => 'all',
                                        ])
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
                                                    <input type="hidden" name="reject_msg_category"
                                                        id="reject_message_category">
                                                    <textarea class="form-control" name="reject_msg" id="message_text" rows="4"></textarea>
                                                </div>
                                            </form>
                                            <div class="mb-0">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <label for="inputEmail3" class="form-label fs-11"><span>Quick
                                                                Notes <i class="ri-information-line align-middle text-info"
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
                                                    title="Payment was not completed successfully"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Payment Not Received"
                                                    value="Payment Not Received : Payment was not completed successfully."
                                                    data-bs-original-title="Payment was not completed successfully.">Payment
                                                    Not Received</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="Order flagged as high-risk or suspicious"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Fraud Detection"
                                                    value="Fraud Detection - Order flagged as high-risk or suspicious."
                                                    data-bs-original-title="Order flagged as high-risk or suspicious.">Fraud
                                                    Detection</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="The amount paid does not match the order total"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Incorrect Payment Amount"
                                                    value="Incorrect Payment Amount - The amount paid does not match the order total."
                                                    data-bs-original-title="The amount paid does not match the order total.">
                                                    Incorrect Payment Amount</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="The product is unavailable at the moment"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Out of Stock"
                                                    value="Out of Stock - The product is unavailable at the moment."
                                                    data-bs-original-title="The product is unavailable at the moment."> Out
                                                    of Stock</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="This item is no longer being sold"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Product Discontinued"
                                                    value="Product Discontinued - This item is no longer being sold."
                                                    data-bs-original-title="This item is no longer being sold."> Product
                                                    Discontinued</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="Ordered quantity exceeds available inventory"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Limited Stock"
                                                    value="Limited Stock -  Ordered quantity exceeds available inventory."
                                                    data-bs-original-title=" Ordered quantity exceeds available inventory.">
                                                    Limited Stock</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title=" We do not deliver to the provided location"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Address Not Serviceable"
                                                    value="Address Not Serviceable  -  We do not deliver to the provided location."
                                                    data-bs-original-title=" We do not deliver to the provided location.">
                                                    Address Not Serviceable </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="Address details are incomplete or incorrect"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Incorrect Shipping Address"
                                                    value="Incorrect Shipping Address  - Address details are incomplete or incorrect."
                                                    data-bs-original-title="Address details are incomplete or incorrect.">
                                                    Incorrect Shipping Address </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="The entered pincode is not in our serviceable areas"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Pincode Mismatch"
                                                    value="Pincode Mismatch  -  The entered pincode is not in our serviceable areas."
                                                    data-bs-original-title=" The entered pincode is not in our serviceable areas.">
                                                    Pincode Mismatch </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="Your order exceeds the maximum allowed quantity"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Bulk Order Limit Exceeded"
                                                    value="Bulk Order Limit Exceeded  - Your order exceeds the maximum allowed quantity."
                                                    data-bs-original-title="Your order exceeds the maximum allowed quantity.">
                                                    Bulk Order Limit Exceeded </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="Orders for unauthorized resale are not permitted"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Resale Detected"
                                                    value="Resale Detected - Orders for unauthorized resale are not permitted."
                                                    data-bs-original-title="Orders for unauthorized resale are not permitted.">
                                                    Resale Detected</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="The order does not meet our terms & conditions"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Policy Violation"
                                                    value="Policy Violation - The order does not meet our terms & conditions."
                                                    data-bs-original-title="The order does not meet our terms & conditions.">
                                                    Policy Violation</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title=" Order could not be processed due to a system issue"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Technical Error"
                                                    value="Technical Error -  Order could not be processed due to a system issue."
                                                    data-bs-original-title=" Order could not be processed due to a system issue.">
                                                    Technical Error</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="The product is delayed or unavailable from our supplier"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Supplier Issue"
                                                    value="Supplier Issue -  The product is delayed or unavailable from our supplier."
                                                    data-bs-original-title=" The product is delayed or unavailable from our supplier.">
                                                    Supplier Issue</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-info waves-effect waves-light"
                                                    title="Details for a custom product were incomplete or incorrect"
                                                    onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                                    data-bs-toggle="tooltip" data-bs-heading="Customization Issue"
                                                    value="Customization Issue - Details for a custom product were incomplete or incorrect."
                                                    data-bs-original-title="Details for a custom product were incomplete or incorrect.">
                                                    Customization Issue</button>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="button" id="submitBtnRejectModal"
                                                class="btn btn-primary">Reject</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Delete Order Modal -->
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


                            {{-- shipping details modal --}}
                            <div class="modal fade flip" id="shippingDetailsModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalgridLabel">Shipping Details</h5>
                                            <button type="button" class="btn-close" id="shipingModalClose"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-5 text-start">

                                            <form id="shippingDetailsform">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="firstNameinput" class="form-label ">ShipRocket
                                                                Order Id</label>
                                                            <input type="text" class="form-control"
                                                                name="shiprocket_id"
                                                                placeholder="Enter ShipRocket Order Id"
                                                                id="shiprocket_id">
                                                        </div>
                                                    </div>
                                                    <!--end col-->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="lastNameinput"
                                                                class="form-label">AWB_Number</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="Enter AWB_Number" id="awb_number"
                                                                name="awb_number">
                                                        </div>
                                                    </div>
                                                    <!--end col-->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="compnayNameinput" class="form-label">PickUp
                                                                Partner Name</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="PickUp Partner Name" id="pickup_partner_name"
                                                                name="pickup_partner_name">
                                                        </div>
                                                    </div>
                                                    <!--end col-->
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="phonenumberInput"
                                                                class="form-label custom-date-input">Pickup date and
                                                                time</label>
                                                            <input type="datetime-local" class="form-control"
                                                                placeholder="Select Pickup date and time"
                                                                id="pickup_date_time" name="pickup_date_time">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <div class="text-end">
                                                            <button type="submit" id="shippingDetailsFormSubmit"
                                                                class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </div>
                                                    <!--end col-->
                                                </div>
                                                <!--end row-->
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <!--end col-->
        </div>
    </div>
    </div>
    <div class="modal fade flip" id="acceptOrder" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to approve the order ?</h4>
                        <p class="text-muted fs-15 mb-4">Approving the order</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('approve_order_status_post') }}" method="post" id="acceptOrders">
                                @csrf
                                <input type="hidden" name="ordId" id="selected_order_id">
                                <button type="submit" class="btn btn-info" id="approve_order">Yes,
                                    Approve It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="pickupModalDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to Dispatched the order ?</h4>
                        <p class="text-muted fs-15 mb-4">Approving the order</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="dispatchOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="order dispatched">
                                <button type="button" class="btn btn-info" id="dispatch_order">Yes,
                                    Dispatch It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="ordDevlModalDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to Delivery the order ?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm Order Delivery?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="deliveryOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="order delivered">
                                <input type="hidden" name="dateTime"  value="{{ now_date_and_time() }}">
                                <button type="button" class="btn btn-info" id="delivery_order">Yes, Mark as
                                    Delivered</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="rtoModalDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>Are you sure you want to return this order to origin?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm Return to Origin?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="rtoOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="return to origin">
                                <button type="button" class="btn btn-info" id="rto_order">Yes, Mark as RTO</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="litModalDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>Are you sure you want to return this LIT Phase?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm Lost In Transit?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="litOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="lost in transit">
                                <button type="button" class="btn btn-info" id="lit_order">Yes, Mark as LIT</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="myDataModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Modal Heading</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5 class="fs-15">
                        Overflowing text to show scroll behavior
                    </h5>
                    <p class="text-muted">Transaction Order ID. : <span id="transaction_order_id"></span></p>
                    <p class="text-muted">Shipping Order ID. : <span id="shipping_order_id"></span></p>
                    <p class="text-muted">AWB No. : <span id="awb_no"></span></p>
                    <p class="text-muted">Pickup Schduled Date : <span id="pickup_sch_date"></span></p>
                    <p class="text-muted">Pickup Partner: <span id="pickup_partner"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary " id="closeDataModal">Ok</button>
                </div>

            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    {{-- modal start --}}
    {{-- modal end --}}
    <div class="modal fade flip" id="deliveryDataModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Delivery Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-5 text-center">
                    <p class="text-muted">ShipRocket Order ID : <span id="ship_order_id"></span></p>
                    <p class="text-muted">Transaction ID : <span id="transaction_id"></span></p>
                    <p class="text-muted">ShipRocket ID : <span id="ship_id"></span></p>
                    <p class="text-muted">AWB Number : <span id="awb_number"></span></p>
                    <p class="text-muted">Pickup Schduled Date : <span id="pickup_sch_date1"></span></p>
                    <p class="text-muted">Pickup Partner: <span id="pickup_partner1"></span></p>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#shippingDetailsform').on('submit', function(e) {
                e.preventDefault(); // Prevent default form submission
                $('#shippingDetailsFormSubmit').attr('disabled', true);
                // alert(1)
                if ($('#shiprocket_id').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Shipping Id To Continue',
                        pos: 'bottom-center'
                    });
                    $('#shiprocket_id').focus();
                } else if ($('#awb_number').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter AWB Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#awb_number').focus();
                } else if ($('#pickup_partner_name').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter PickUp Partner Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#pickup_partner_name').focus();
                } else if (!$('#pickup_date_time').val() || !$('#pickup_date_time')[0]
                    .checkValidity()) {
                    Snackbar.show({
                        text: 'Please Select PickUp Date and Time Both',
                        pos: 'bottom-center'
                    });
                    $('#pickup_date_time').focus();
                } else {
                    // alert('Form submitted successfully!'); // Debugging alert
                    $('#shippingDetailsFormSubmit').text('');
                    $('#shippingDetailsFormSubmit').attr('disabled', true);
                    $('#shippingDetailsFormSubmit').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    let formData = new FormData($('#shippingDetailsform')[0]); // Serialize form data
                    // console.log(formData)
                    let orderId = $('#shippingDetailsform').data('order-id')
                    // console.log(orderId)
                    formData.append('order_id', orderId)
                    // console.log(orderId)
                    $.ajax({
                        url: '{{ route('add_shipping_details') }}', // Adjust the URL as per your route
                        type: 'POST',
                        data: formData,
                        processData: false, // Important for FormData (don't process the data)
                        contentType: false, // Important for FormData (let the browser handle the content type)
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // CSRF token for security
                        },
                        success: function(response) {
                            if (response.status === 200) {
                                // alert(response.message);
                                $('#shippingDetailsModal').modal(
                                    'hide'); // Close modal on success
                                new Notify({
                                    status: 'success',
                                    title: 'Saved Successfully',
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
                                shippingDetailsModal(response);
                                setTimeout(() => {
                                    // window.location.reload();
                                }, 1000);
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('Error saving shipping details: ' + xhr.responseText);
                        }
                    });
                }

            });
        });
        $('#closeDataModal').on('click', function(e) {
            window.location.reload();
        });

        function addShippingDetails(orderId = null) {
            var count_order_selected = 0;
            const order_id = [];
            if (orderId) {
                count_order_selected++;
                order_id.push(orderId);
            } else {
                // $(event.target).parents('body').find('input[type="checkbox"]').each(function(index, element) {
                $(event.target).closest('.multi-products').find('.multi-product-data input[type="checkbox"]').each(function(
                    index, element) {
                    if (element.checked == true && element.value !== "" && element.value !== "on") {
                        count_order_selected++;
                        // console.log(element.value);
                        // console.log(count_order_selected);
                        order_id.push(element.value);
                    }
                });
            }
            if (count_order_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Order To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(order_id);
                console.log(order_id);
                $('#shippingDetailsform').attr('data-order-id', converted_id);
                // console.log('the shipping ids are: ',order_id);
                // $('#selected_order_id').val(converted_id);
                var shippingModal = new bootstrap.Modal(document.getElementById('shippingDetailsModal'), {
                    keyboard: false
                });
                $('#selected_order_id').val(converted_id);
                shippingModal.show();
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            var shippingModal = new bootstrap.Modal(document.getElementById('shippingDetailsModal'), {
                keyboard: false
            });

            document.getElementById('shippingDetailsModal').addEventListener('hidden.bs.modal', function() {
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            });
        });
    </script>
    <script>
        function shippingDetailsModal(res) {
            console.log(res);
            var dataModal = new bootstrap.Modal(document.getElementById('myDataModal'), {
                keyboard: false
            });
            $('#myDataModal #transaction_order_id').text(res.transaction_order_id);
            $('#myDataModal #shipping_order_id').text(res.shipping_order_id);
            $('#myDataModal #awb_no').text(res.awb_no);
            $('#myDataModal #pickup_sch_date').text(res.pickup_date_time);
            $('#myDataModal #pickup_partner').text(res.pickup_partner_name);
            dataModal.show();
        }
    </script>
    <script>
        function collectOrderId(e) {
            var count_order_selected = 0;
            const order_id = [];
            // console.log($(e.target).parent('.multi-products').find('.multi-product-data').find('input[type="checkbox"]'));
            // $(e.target).parents('body').find('input[type="checkbox"]').each(function(index, element) {
            $(e.target).closest('.multi-products').find('.multi-product-data input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true && element.value !== "" && element.value !== "on") {
                    count_order_selected++;
                    // console.log(element.value);
                    console.log(count_order_selected);
                    order_id.push(element.value);
                    console.log(order_id);
                }
            });
            if (count_order_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Order To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(order_id);
                var acceptOrder = new bootstrap.Modal(document.getElementById('acceptOrder'), {
                    keyboard: false
                });
                $('#selected_order_id').val(converted_id);
                acceptOrder.show();
            }
        }

        function collectOrderIdRej(e) {
            var count_order_selected = 0;
            const order_id = [];
            $(e.target).closest('.multi-products').find('.multi-product-data input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true && element.value !== "" && element.value !== "on") {
                    count_order_selected++;
                    console.log(element.value);
                    console.log(count_order_selected);
                    order_id.push(element.value);
                }
            });
            if (count_order_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Order To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(order_id);
                var rejectReasonModal = new bootstrap.Modal(document.getElementById('showRejectModal'), {
                    keyboard: false
                });
                $('#order_id').val('');
                $('#order_id').val(converted_id);
                rejectReasonModal.show();
            }
        }
    </script>
    <script>
        document.getElementById("acceptOrders").addEventListener("submit", function(event) {
            let btn = document.getElementById("approve_order");
            btn.disabled = true;
            btn.innerHTML =
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...';
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function approveAction(e, order_id) {
            console.log(order_id);
            var acceptOrder = new bootstrap.Modal(document.getElementById('acceptOrder'), {
                keyboard: false
            });
            $('#selected_order_id').val(order_id);
            acceptOrder.show();
            // $.ajax({
            //     type: "POST",
            //     url: "{{ route('approve_order_status_post') }}",
            //     data: {
            //         ordId: order_id,
            //     },
            //     dataType: "json",
            //     success: function(response) {
            //         // console.log(response);
            //         if (response.status == 200) {
            //             window.location.href = window.location.origin + '/admin/manage-orders?success=modified'
            //         }
            //     }
            // });
        }

        function rejectAction(e, order_id) {
            console.log(order_id);
            var rejectReasonModal = new bootstrap.Modal(document.getElementById('showRejectModal'), {
                keyboard: false
            });
            $('#order_id').val('');
            $('#order_id').val(order_id);
            rejectReasonModal.show();
        }
    </script>
    <script>
        // function quicknotesApplySingle(e) {
        //     var choice = jQuery.trim($(e.target).val());
        //     var textArea = $(e.target).parents('.modal-body').find('textarea');
        //     var inputArea = $(e.target).parents('.modal-body').find('#reject_message_category');
        //     var heading = $(e.target).attr("data-bs-heading"); 
        //     if (jQuery(e.target).hasClass('btn-info')) {
        //         jQuery(e.target).removeClass('btn-info');
        //         jQuery(e.target).addClass('btn-outline-info');

        //         textArea.val(function(_, val) {
        //             return val.replace(choice + '\n', '');
        //         });
        //         inputArea.val(function(_, val) {
        //             return val.replace(heading +',');
        //         });
        //     } else {
        //         jQuery(e.target).removeClass('btn-outline-info');
        //         jQuery(e.target).addClass('btn-info');
        //         textArea.val(function(_, val) {
        //             return val + choice + "\n";
        //         });
        //         inputArea.val(function(_, val) {
        //             return val + heading + ",";
        //         });
        //     }
        // }



        function quicknotesApplySingle(e) {
            var choice = jQuery.trim($(e.target).val());
            var textArea = $(e.target).parents('.modal-body').find('textarea');
            var inputArea = $(e.target).parents('.modal-body').find('#reject_message_category');
            var heading = $(e.target).attr("data-bs-heading");

            if (jQuery(e.target).hasClass('btn-info')) {
                jQuery(e.target).removeClass('btn-info').addClass('btn-outline-info');

                textArea.val(function(_, val) {
                    return val.replace(choice + '\n', '');
                });

                inputArea.val(function(_, val) {
                    var updatedVal = val.split(',').filter(item => item.trim() !== heading).join(',');
                    return updatedVal.replace(/^,|,$/g, '');
                });
            } else {
                jQuery(e.target).removeClass('btn-outline-info').addClass('btn-info');

                textArea.val(function(_, val) {
                    return val + choice + "\n";
                });

                inputArea.val(function(_, val) {
                    return (val ? val + "," : "") + heading;
                });
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#submitBtnRejectModal').on('click', function(e) {
                e.preventDefault();
                if ($('#message_text').val().trim() === '') {
                    Snackbar.show({
                        text: 'Please Enter Message To Continue',
                        pos: 'bottom-center'
                    });
                } else {
                    $(e.target).text('');
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    $('#rejectOrderForm').submit();
                }
            })
        });
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Order Added',
                    text: 'Order has been added successfully',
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
                    title: 'Order Modified',
                    text: 'Order has been modified successfully',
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
                    title: 'Order Deleted',
                    text: 'Order has been deleted successfully',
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
        // shipping - order - id
        $(document).on("click", ".pickedupbtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var pickupModal = new bootstrap.Modal(document.getElementById('pickupModalDIv'), {
                keyboard: false
            });
            $('#dispatchOrder #selected_order_id').val('');
            $('#dispatchOrder #selected_order_id').val(shipping_order_id);
            pickupModal.show();
        });
        $(document).ready(function() {
            $('#dispatch_order').on('click', function(e) {
                e.preventDefault();
                $('#dispatchOrder #dispatch_order').text('');
                $('#dispatchOrder #dispatch_order').attr('disabled', true);
                $('#dispatchOrder #dispatch_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#dispatchOrder')[0]);
                $.ajax({
                    url: "{{ route('shipping_status_update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-orders?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
    <script>
        // shipping - order - id
        $(document).on("click", ".deliveredbtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var ordDevlModal = new bootstrap.Modal(document.getElementById('ordDevlModalDIv'), {
                keyboard: false
            });
            $('#deliveryOrder #selected_order_id').val('');
            $('#deliveryOrder #selected_order_id').val(shipping_order_id);
            ordDevlModal.show();

            $(document).ready(function() {
                $('#delivery_order').on('click', function(e) {
                    e.preventDefault();
                    $('#deliveryOrder #delivery_order').text('');
                    $('#deliveryOrder #delivery_order').attr('disabled', true);
                    $('#deliveryOrder #delivery_order').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#deliveryOrder')[0]);
                    $.ajax({
                        url: "{{ route('shipping_status_update') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            // $("#orderContent").html(response);
                            window.location.href = window.location.origin +
                                '/admin/manage-orders?success=modified'
                        },
                        error: function() {
                            alert("Something went wrong.");
                        }
                    });
                });
            });


            // window.location.href = "{{ route('cart_page') }}";

            // $.ajax({
            //     url: "{{ route('shipping_status_update') }}",
            //     type: "POST",
            //     data: {
            //         status: 'order delivered',
            //         shipping_order_id: shipping_order_id
            //     },
            //     success: function(response) {
            //         $("#orderContent").html(response);

            //         window.location.href = window.location.origin +
            //             '/admin/manage-orders?success=modified'
            //     },
            //     error: function() {
            //         alert("Something went wrong.");
            //     }
            // });
        });
    </script>
    <script>
        // shipping - order - id
        $(document).on("click", ".rtobtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalDIv'), {
                keyboard: false
            });
            $('#rtoOrder #selected_order_id').val('');
            $('#rtoOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();
        });

        $(document).ready(function() {
            $('#rto_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoOrder #rto_order').text('');
                $('#rtoOrder #rto_order').attr('disabled', true);
                $('#rtoOrder #rto_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoOrder')[0]);
                $.ajax({
                    url: "{{ route('shipping_status_update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-orders?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
            // window.location.href = "{{ route('cart_page') }}";

            // $.ajax({
            //     url: "{{ route('shipping_status_update') }}",
            //     type: "POST",
            //     data: {
            //         status: 'return to origin',
            //         shipping_order_id: shipping_order_id
            //     },
            //     success: function(response) {
            //         $("#orderContent").html(response);
            //         // console.log(response);
            //         window.location.href = window.location.origin +
            //             '/admin/manage-orders?success=modified'
            //     },
            //     error: function() {
            //         alert("Something went wrong.");
            //     }
            // });
        });
    </script>
    <script>
         $(document).on("click", ".litbtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('litModalDIv'), {
                keyboard: false
            });
            $('#litOrder #selected_order_id').val('');
            $('#litOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();
        });

        $(document).ready(function() {
            $('#lit_order').on('click', function(e) {
                e.preventDefault();
                $('#litOrder #lit_order').text('');
                $('#litOrder #lit_order').attr('disabled', true);
                $('#litOrder #lit_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#litOrder')[0]);
                $.ajax({
                    url: "{{ route('shipping_status_update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-orders?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
    <script>
        // $(document).ready(function() {
        //     $(".multi-product-row").click(function() {
        //         console.log("opened");
        //         let parent = $(this).closest(".multi-products");
        //         let multiProductData = parent.find(".multi-product-data");
        //         $(this).find('.down-arrow').toggleClass('transform');
        //         multiProductData.slideToggle("slow");
        //     });
        // });
        $(document).ready(function() {
            $(document).on("click", ".multi-product-row", function() {
                console.log("Row clicked, toggling content...");
                let parent = $(this).closest(".multi-products");
                let multiProductData = parent.find(".multi-product-data");
                console.log("Found .multi-product-data:", multiProductData.length);
                $(this).find('.down-arrow').toggleClass('transform');
                multiProductData.slideToggle("slow");
            });
        });
    </script>
    <script>
        // $(document).ready(function() {
        //     $(".multi-product-row input[type='checkbox']").change(function() {
        //         console.log("parent check box clicked");
        //         let isChecked = $(this).prop("checked"); // Check if checked or not
        //         let parentRow = $(this).closest(".multi-product-row"); // Find parent row
        //         let nextTable = parentRow.next(".multi-product-data"); // Find related table

        //         nextTable.find("input[type='checkbox']").prop("checked", isChecked);
        //     });

        //     $(".multi-product-data input[type='checkbox']").change(function() {
        //         console.log("child check box clicked");
        //         let parentTable = $(this).closest(".multi-product-data"); // Get the table
        //         let parentRow = parentTable.prev(".multi-product-row"); // Get the corresponding row

        //         let allChecked = parentTable.find("tbody input[type='checkbox']").length === parentTable
        //             .find("tbody input[type='checkbox']:checked").length;

        //         parentRow.find("input[type='checkbox']").prop("checked", allChecked);
        //     });

        //     $(".multi-product-data thead input[type='checkbox']").change(function() {
        //         let isChecked = $(this).prop("checked"); // Check if it's checked
        //         let parentTable = $(this).closest(".multi-product-data"); // Get the table
        //         let parentRow = parentTable.prev(".multi-product-row"); // Get the corresponding row

        //         parentTable.find("tbody input[type='checkbox']").prop("checked", isChecked);

        //         parentRow.find("input[type='checkbox']").prop("checked", isChecked);
        //     });
        // });
    </script>
    <script>
        function bindCheckboxHandlers() {
            $(document).off("change", ".multi-product-row input[type='checkbox']").on("change",
                ".multi-product-row input[type='checkbox']",
                function() {
                    console.log("parent check box clicked");
                    let isChecked = $(this).prop("checked");
                    let parentRow = $(this).closest(".multi-product-row");
                    let nextTable = parentRow.next(".multi-product-data");

                    nextTable.find("input[type='checkbox']").prop("checked", isChecked);
                });

            $(document).off("change", ".multi-product-data tbody input[type='checkbox']").on("change",
                ".multi-product-data tbody input[type='checkbox']",
                function() {
                    console.log("child check box clicked");
                    let parentTable = $(this).closest(".multi-product-data");
                    let parentRow = parentTable.prev(".multi-product-row");

                    let allChecked = parentTable.find("tbody input[type='checkbox']").length ===
                        parentTable.find("tbody input[type='checkbox']:checked").length;

                    parentRow.find("input[type='checkbox']").prop("checked", allChecked);
                });

            $(document).off("change", ".multi-product-data thead input[type='checkbox']").on("change",
                ".multi-product-data thead input[type='checkbox']",
                function() {
                    let isChecked = $(this).prop("checked");
                    let parentTable = $(this).closest(".multi-product-data");
                    let parentRow = parentTable.prev(".multi-product-row");

                    parentTable.find("tbody input[type='checkbox']").prop("checked", isChecked);
                    parentRow.find("input[type='checkbox']").prop("checked", isChecked);
                });
        }

        $(document).ready(function() {
            bindCheckboxHandlers();

            $(".nav-link-tab").click(function(e) {
                e.preventDefault();
                let status = $(this).data("status");

                $(".nav-link-tab").removeClass("active");
                $(this).addClass("active");

                $.ajax({
                    url: "{{ route('fetch_orders') }}",
                    type: "GET",
                    data: {
                        status: status
                    },
                    success: function(response) {
                        $("#orderContent").html(response);
                        bindCheckboxHandlers();
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
    <script>
        function showDeliveryDataModal(e, res) {
            console.log(res);
            var deliveryDataModal = new bootstrap.Modal(document.getElementById('deliveryDataModal'), {
                keyboard: false
            });
            $('#deliveryDataModal #ship_order_id').text('');
            $('#deliveryDataModal #transaction_id').text('');
            $('#deliveryDataModal #ship_id').text('');
            $('#deliveryDataModal #awb_number').text('');
            $('#deliveryDataModal #pickup_sch_date1').text('');
            $('#deliveryDataModal #pickup_partner1').text('');
            $('#deliveryDataModal #ship_order_id').text(res.shipping_order_id);
            $('#deliveryDataModal #transaction_id').text(res.transaction_order_id);
            $('#deliveryDataModal #ship_id').text(res.shiprocket_id);
            $('#deliveryDataModal #awb_number').text(res.awb_number);
            $('#deliveryDataModal #pickup_sch_date1').text(res.formattedPickupDate);
            $('#deliveryDataModal #pickup_partner1').text(res.pickup_partner_name);
            deliveryDataModal.show();
        }
    </script>
@endsection
