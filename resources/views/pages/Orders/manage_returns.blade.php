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
                        <h4 class="mb-sm-0">Return</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Manage Return</li>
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
                                <h5 class="card-title mb-0 flex-grow-1">Return History</h5>
                                <div class="flex-shrink-0">
                                    {{-- <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModal"><i
                                            class="ri-add-line align-bottom me-1"></i> Create Order</button>
                                    <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                            class="ri-delete-bin-2-line"></i></button> --}}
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
                                // manage_returns
                            @endphp

                            <div class="ps-3" style="overflow-x: scroll">
                                <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab active All py-3" id="All" href="#"
                                            data-status="all">
                                            <i class="ri-store-2-fill me-1 align-bottom"></i> New Return Order
                                            <span class="badge bg-danger align-middle ms-1">{{ $allOrderCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Accepted" href="#"
                                            data-status="return request approved">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Ready To Pick
                                            <span class="badge bg-danger align-middle ms-1">{{ $approvedCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Delivered" href="#"
                                            data-status="return pickup scheduled">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> PickUp
                                            <span class="badge bg-danger align-middle ms-1">{{ $pickupScheduledCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 InTransit" href="#"
                                            data-status="return order pickedup">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> In Transit
                                            <span class="badge bg-danger align-middle ms-1">{{ $pickedupCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Recieved" href="#"
                                            data-status="return order received">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> Recieved
                                            <span class="badge bg-danger align-middle ms-1">{{ $receivedCount }}</span>
                                        </a>
                                    </li>
                                    {{-- <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 Rto" href="#"
                                            data-status="return to origin">
                                            <i class="ri-close-circle-line me-1 align-bottom"></i> RTO
                                            <span class="badge bg-danger align-middle ms-1"></span>
                                        </a>
                                    </li> --}}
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
                                        @include('partials.partial_manage_return_order', [
                                            'Orders' => $allOrder,
                                            'status' => 'all',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="acceptReturnOrder" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to approve the Return order request ?</h4>
                        <p class="text-muted fs-15 mb-4">Approving the Request</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('approve_return_order_request_status_post') }}" method="post"
                                id="acceptReturnOrders">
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
    <div class="modal fade" id="showReturnRejectModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Reason To Reject the
                        Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('reject_return_order_request_status_post') }}"
                        id="rejectOrderForm">
                        @csrf
                        <input type="hidden" name="order_status" value="rejected">
                        <input type="hidden" name="order_id" id="order_id" value="">
                        <div class="mb-3">
                            <label for="message-text" class="col-form-label">Message:</label>
                            <input type="hidden" name="reject_msg_category" id="reject_message_category">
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
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Payment was not completed successfully" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Payment Not Received"
                            value="Payment Not Received : Payment was not completed successfully."
                            data-bs-original-title="Payment was not completed successfully.">Payment
                            Not Received</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Order flagged as high-risk or suspicious" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Fraud Detection"
                            value="Fraud Detection - Order flagged as high-risk or suspicious."
                            data-bs-original-title="Order flagged as high-risk or suspicious.">Fraud
                            Detection</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="The amount paid does not match the order total" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Incorrect Payment Amount"
                            value="Incorrect Payment Amount - The amount paid does not match the order total."
                            data-bs-original-title="The amount paid does not match the order total.">
                            Incorrect Payment Amount</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="The product is unavailable at the moment" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Out of Stock"
                            value="Out of Stock - The product is unavailable at the moment."
                            data-bs-original-title="The product is unavailable at the moment."> Out
                            of Stock</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="This item is no longer being sold" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Product Discontinued"
                            value="Product Discontinued - This item is no longer being sold."
                            data-bs-original-title="This item is no longer being sold."> Product
                            Discontinued</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Ordered quantity exceeds available inventory" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Limited Stock"
                            value="Limited Stock -  Ordered quantity exceeds available inventory."
                            data-bs-original-title=" Ordered quantity exceeds available inventory.">
                            Limited Stock</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title=" We do not deliver to the provided location" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Address Not Serviceable"
                            value="Address Not Serviceable  -  We do not deliver to the provided location."
                            data-bs-original-title=" We do not deliver to the provided location.">
                            Address Not Serviceable </button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Address details are incomplete or incorrect" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Incorrect Shipping Address"
                            value="Incorrect Shipping Address  - Address details are incomplete or incorrect."
                            data-bs-original-title="Address details are incomplete or incorrect.">
                            Incorrect Shipping Address </button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="The entered pincode is not in our serviceable areas"
                            onclick="quicknotesApplySingle(event)" data-bs-trigger="hover" data-bs-toggle="tooltip"
                            data-bs-heading="Pincode Mismatch"
                            value="Pincode Mismatch  -  The entered pincode is not in our serviceable areas."
                            data-bs-original-title=" The entered pincode is not in our serviceable areas.">
                            Pincode Mismatch </button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Your order exceeds the maximum allowed quantity" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Bulk Order Limit Exceeded"
                            value="Bulk Order Limit Exceeded  - Your order exceeds the maximum allowed quantity."
                            data-bs-original-title="Your order exceeds the maximum allowed quantity.">
                            Bulk Order Limit Exceeded </button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Orders for unauthorized resale are not permitted"
                            onclick="quicknotesApplySingle(event)" data-bs-trigger="hover" data-bs-toggle="tooltip"
                            data-bs-heading="Resale Detected"
                            value="Resale Detected - Orders for unauthorized resale are not permitted."
                            data-bs-original-title="Orders for unauthorized resale are not permitted.">
                            Resale Detected</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="The order does not meet our terms & conditions" onclick="quicknotesApplySingle(event)"
                            data-bs-trigger="hover" data-bs-toggle="tooltip" data-bs-heading="Policy Violation"
                            value="Policy Violation - The order does not meet our terms & conditions."
                            data-bs-original-title="The order does not meet our terms & conditions.">
                            Policy Violation</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title=" Order could not be processed due to a system issue"
                            onclick="quicknotesApplySingle(event)" data-bs-trigger="hover" data-bs-toggle="tooltip"
                            data-bs-heading="Technical Error"
                            value="Technical Error -  Order could not be processed due to a system issue."
                            data-bs-original-title=" Order could not be processed due to a system issue.">
                            Technical Error</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="The product is delayed or unavailable from our supplier"
                            onclick="quicknotesApplySingle(event)" data-bs-trigger="hover" data-bs-toggle="tooltip"
                            data-bs-heading="Supplier Issue"
                            value="Supplier Issue -  The product is delayed or unavailable from our supplier."
                            data-bs-original-title=" The product is delayed or unavailable from our supplier.">
                            Supplier Issue</button>
                        <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                            title="Details for a custom product were incomplete or incorrect"
                            onclick="quicknotesApplySingle(event)" data-bs-trigger="hover" data-bs-toggle="tooltip"
                            data-bs-heading="Customization Issue"
                            value="Customization Issue - Details for a custom product were incomplete or incorrect."
                            data-bs-original-title="Details for a custom product were incomplete or incorrect.">
                            Customization Issue</button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="submitBtnRejectModal" class="btn btn-primary">Reject</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="shippingDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Pickup Details</h5>
                    <button type="button" class="btn-close" id="shipingModalClose" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-5 text-start">

                    <form id="shippingDetailsform">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="firstNameinput" class="form-label ">ShipRocket
                                        Order Id</label>
                                    <input type="text" class="form-control" name="shiprocket_id"
                                        placeholder="Enter ShipRocket Order Id" id="shiprocket_id">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lastNameinput" class="form-label">AWB_Number</label>
                                    <input type="text" class="form-control" placeholder="Enter AWB_Number"
                                        id="awb_number" name="awb_number">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="compnayNameinput" class="form-label">PickUp
                                        Partner Name</label>
                                    <input type="text" class="form-control" placeholder="PickUp Partner Name"
                                        id="pickup_partner_name" name="pickup_partner_name">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phonenumberInput" class="form-label custom-date-input">Pickup date and
                                        time</label>
                                    <input type="datetime-local" class="form-control"
                                        placeholder="Select Pickup date and time" id="pickup_date_time"
                                        name="pickup_date_time">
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

    <div class="modal fade flip" id="pickupModalDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to Picked Up the order ?</h4>
                        <p class="text-muted fs-15 mb-4">Approving the order</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="dispatchOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="return order pickedup">
                                <button type="button" class="btn btn-info" id="dispatch_order">Yes,
                                    Picked Up</button>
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
                                <input type="hidden" name="status" value="return order received">
                                <input type="hidden" name="dateTime"  value="{{ now_date_and_time() }}">
                                <button type="button" class="btn btn-info" id="delivery_order">Yes, Mark as
                                    Received</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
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
                        url: '{{ route('add_pickup_details') }}', // Adjust the URL as per your route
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
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function approveAction(e, order_id) {
            console.log(order_id);
            var acceptReturnOrder = new bootstrap.Modal(document.getElementById('acceptReturnOrder'), {
                keyboard: false
            });
            $('#selected_order_id').val(order_id);
            acceptReturnOrder.show();
        }

        function rejectAction(e, order_id) {
            console.log(order_id);
            var rejectReasonModal = new bootstrap.Modal(document.getElementById('showReturnRejectModal'), {
                keyboard: false
            });
            $('#order_id').val('');
            $('#order_id').val(order_id);
            rejectReasonModal.show();
        }
    </script>
    <script>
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
                    url: "{{ route('fetch_return_orders') }}",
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
                    url: "{{ route('return_shipping_status_update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.reload();
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
    <script>
        $(document).on("click", ".receivedbtn", function(e) {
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
                        url: "{{ route('return_shipping_status_update') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            // $("#orderContent").html(response);
                            window.location.href = window.location.origin +
                                '/admin/manage-returns?success=modified'
                        },
                        error: function() {
                            alert("Something went wrong.");
                        }
                    });
                });
            });
        });
    </script>
@endsection
