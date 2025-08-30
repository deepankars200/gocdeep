@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">QC Check</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Manage QC Check</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- row start --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">QC History</h5>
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
                            <div class="ps-3">
                                <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab active return_to_origin py-3" id="All"
                                            href="#" data-status="return to origin">
                                            <i class="ri-store-2-fill me-1 align-bottom"></i> RTO
                                            <span class="badge bg-danger align-middle ms-1">{{ $rtoCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 return" href="#"
                                            data-status="return order received">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Return
                                            <span class="badge bg-danger align-middle ms-1">{{ $returnCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 replacement" href="#"
                                            data-status="replace order received">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Replacement
                                            <span class="badge bg-danger align-middle ms-1">{{ $replacementCount }}</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="table-responsive table-card mb-1">
                                    <div class="tab-content text-muted" id="orderContent">
                                        @include('partials.partial_manage_qc_check', [
                                            'rtoData' => $rtoData,
                                            'status' => 'return to origin',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- row end --}}
        </div>
    </div>
    <div class="modal fade flip" id="rtoModalAcceptDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>Are you sure you want to accept this order from RTO?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm to Accept?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="rtoAcceptOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="rto qc check accepted">
                                <button type="button" class="btn btn-info" id="rto_accept_order">Yes, Mark as
                                    Accept</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="rtoModalReturnAcceptDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>Are you sure you want to accept this order from RTO?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm to Accept?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="rtoReturnAcceptOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="return qc check accepted">
                                <button type="button" class="btn btn-info" id="rto_return_accept_order">Yes, Mark as
                                    Accept</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- reject modal start --}}
    {{-- <div class="modal fade flip" id="rtoModalRejectDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>Are you sure you want to reject this order from RTO?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm to Reject?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="rtoRejectOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="return rejected">
                                <button type="button" class="btn btn-info" id="rto_reject_order">Yes, Mark as
                                    Reject</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="modal fade flip" id="rtoModalRejectDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Reason To Reject The Return
                        Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="text-center">
                        {{-- <h4>Are you sure you want to reject this order from RTO?</h4> --}}
                        {{-- <p class="text-muted fs-15 mb-4">Confirm to Reject?</p> --}}
                        <div class="hstack gap-2 justify-content-center remove">
                            {{-- <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button> --}}
                            <form action="#" method="post" id="rtoRejectOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="rto qc check rejected">
                                <div class="mb-3">
                                    <label for="message-text" class="col-form-label">Message:</label>
                                    <input type="hidden" name="reject_msg_category" id="reject_message_category">
                                    <textarea class="form-control" name="reject_msg" id="message_text" rows="4"></textarea>
                                </div>
                                {{-- <button type="button" class="btn btn-info" id="rto_reject_order">Yes, Mark as
                                    Reject</button> --}}
                                {{-- </form> --}}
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
                                        title="Payment was not completed successfully"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Payment Not Received"
                                        value="Payment Not Received : Payment was not completed successfully."
                                        data-bs-original-title="Payment was not completed successfully.">Payment
                                        Not Received</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Order flagged as high-risk or suspicious"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Fraud Detection"
                                        value="Fraud Detection - Order flagged as high-risk or suspicious."
                                        data-bs-original-title="Order flagged as high-risk or suspicious.">Fraud
                                        Detection</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The amount paid does not match the order total"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Incorrect Payment Amount"
                                        value="Incorrect Payment Amount - The amount paid does not match the order total."
                                        data-bs-original-title="The amount paid does not match the order total.">
                                        Incorrect Payment Amount</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The product is unavailable at the moment"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Out of Stock"
                                        value="Out of Stock - The product is unavailable at the moment."
                                        data-bs-original-title="The product is unavailable at the moment."> Out
                                        of Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="This item is no longer being sold" onclick="quicknotesApplySingle(event)"
                                        data-bs-trigger="hover" data-bs-toggle="tooltip"
                                        data-bs-heading="Product Discontinued"
                                        value="Product Discontinued - This item is no longer being sold."
                                        data-bs-original-title="This item is no longer being sold."> Product
                                        Discontinued</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Ordered quantity exceeds available inventory"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Limited Stock"
                                        value="Limited Stock -  Ordered quantity exceeds available inventory."
                                        data-bs-original-title=" Ordered quantity exceeds available inventory.">
                                        Limited Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title=" We do not deliver to the provided location"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Address Not Serviceable"
                                        value="Address Not Serviceable  -  We do not deliver to the provided location."
                                        data-bs-original-title=" We do not deliver to the provided location.">
                                        Address Not Serviceable </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Address details are incomplete or incorrect"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Incorrect Shipping Address"
                                        value="Incorrect Shipping Address  - Address details are incomplete or incorrect."
                                        data-bs-original-title="Address details are incomplete or incorrect.">
                                        Incorrect Shipping Address </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The entered pincode is not in our serviceable areas"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Pincode Mismatch"
                                        value="Pincode Mismatch  -  The entered pincode is not in our serviceable areas."
                                        data-bs-original-title=" The entered pincode is not in our serviceable areas.">
                                        Pincode Mismatch </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Your order exceeds the maximum allowed quantity"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Bulk Order Limit Exceeded"
                                        value="Bulk Order Limit Exceeded  - Your order exceeds the maximum allowed quantity."
                                        data-bs-original-title="Your order exceeds the maximum allowed quantity.">
                                        Bulk Order Limit Exceeded </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Orders for unauthorized resale are not permitted"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Resale Detected"
                                        value="Resale Detected - Orders for unauthorized resale are not permitted."
                                        data-bs-original-title="Orders for unauthorized resale are not permitted.">
                                        Resale Detected</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The order does not meet our terms & conditions"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Policy Violation"
                                        value="Policy Violation - The order does not meet our terms & conditions."
                                        data-bs-original-title="The order does not meet our terms & conditions.">
                                        Policy Violation</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title=" Order could not be processed due to a system issue"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Technical Error"
                                        value="Technical Error -  Order could not be processed due to a system issue."
                                        data-bs-original-title=" Order could not be processed due to a system issue.">
                                        Technical Error</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The product is delayed or unavailable from our supplier"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Supplier Issue"
                                        value="Supplier Issue -  The product is delayed or unavailable from our supplier."
                                        data-bs-original-title=" The product is delayed or unavailable from our supplier.">
                                        Supplier Issue</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Details for a custom product were incomplete or incorrect"
                                        onclick="quicknotesApplySingle(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Customization Issue"
                                        value="Customization Issue - Details for a custom product were incomplete or incorrect."
                                        data-bs-original-title="Details for a custom product were incomplete or incorrect.">
                                        Customization Issue</button>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-danger" id="rto_reject_order">Yes, Mark as
                                        Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- reject modal end --}}
    <div class="modal fade flip" id="rtoModalReturnRejectDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Reason To Reject The Return
                        Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="text-center">
                        {{-- <h4>Are you sure you want to reject this order from RTO?</h4> --}}
                        {{-- <p class="text-muted fs-15 mb-4">Confirm to Reject?</p> --}}
                        <div class="hstack gap-2 justify-content-center remove">
                            {{-- <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button> --}}
                            <form action="#" method="post" id="rtoReturnRejectOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="return qc check rejected">
                                <div class="mb-3">
                                    <label for="message-text" class="col-form-label">Message:</label>
                                    <input type="hidden" name="reject_msg_category" id="reject_message_category">
                                    <textarea class="form-control" name="reject_msg" id="message_text" rows="4"></textarea>
                                </div>
                                {{-- <button type="button" class="btn btn-info" id="rto_reject_order">Yes, Mark as
                                    Reject</button> --}}
                                {{-- </form> --}}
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
                                        title="Payment was not completed successfully"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Payment Not Received"
                                        value="Payment Not Received : Payment was not completed successfully."
                                        data-bs-original-title="Payment was not completed successfully.">Payment
                                        Not Received</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Order flagged as high-risk or suspicious"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Fraud Detection"
                                        value="Fraud Detection - Order flagged as high-risk or suspicious."
                                        data-bs-original-title="Order flagged as high-risk or suspicious.">Fraud
                                        Detection</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The amount paid does not match the order total"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Incorrect Payment Amount"
                                        value="Incorrect Payment Amount - The amount paid does not match the order total."
                                        data-bs-original-title="The amount paid does not match the order total.">
                                        Incorrect Payment Amount</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The product is unavailable at the moment"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Out of Stock"
                                        value="Out of Stock - The product is unavailable at the moment."
                                        data-bs-original-title="The product is unavailable at the moment."> Out
                                        of Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="This item is no longer being sold" onclick="quicknotesApplySingle1(event)"
                                        data-bs-trigger="hover" data-bs-toggle="tooltip"
                                        data-bs-heading="Product Discontinued"
                                        value="Product Discontinued - This item is no longer being sold."
                                        data-bs-original-title="This item is no longer being sold."> Product
                                        Discontinued</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Ordered quantity exceeds available inventory"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Limited Stock"
                                        value="Limited Stock -  Ordered quantity exceeds available inventory."
                                        data-bs-original-title=" Ordered quantity exceeds available inventory.">
                                        Limited Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title=" We do not deliver to the provided location"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Address Not Serviceable"
                                        value="Address Not Serviceable  -  We do not deliver to the provided location."
                                        data-bs-original-title=" We do not deliver to the provided location.">
                                        Address Not Serviceable </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Address details are incomplete or incorrect"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Incorrect Shipping Address"
                                        value="Incorrect Shipping Address  - Address details are incomplete or incorrect."
                                        data-bs-original-title="Address details are incomplete or incorrect.">
                                        Incorrect Shipping Address </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The entered pincode is not in our serviceable areas"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Pincode Mismatch"
                                        value="Pincode Mismatch  -  The entered pincode is not in our serviceable areas."
                                        data-bs-original-title=" The entered pincode is not in our serviceable areas.">
                                        Pincode Mismatch </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Your order exceeds the maximum allowed quantity"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Bulk Order Limit Exceeded"
                                        value="Bulk Order Limit Exceeded  - Your order exceeds the maximum allowed quantity."
                                        data-bs-original-title="Your order exceeds the maximum allowed quantity.">
                                        Bulk Order Limit Exceeded </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Orders for unauthorized resale are not permitted"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Resale Detected"
                                        value="Resale Detected - Orders for unauthorized resale are not permitted."
                                        data-bs-original-title="Orders for unauthorized resale are not permitted.">
                                        Resale Detected</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The order does not meet our terms & conditions"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Policy Violation"
                                        value="Policy Violation - The order does not meet our terms & conditions."
                                        data-bs-original-title="The order does not meet our terms & conditions.">
                                        Policy Violation</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title=" Order could not be processed due to a system issue"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Technical Error"
                                        value="Technical Error -  Order could not be processed due to a system issue."
                                        data-bs-original-title=" Order could not be processed due to a system issue.">
                                        Technical Error</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The product is delayed or unavailable from our supplier"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Supplier Issue"
                                        value="Supplier Issue -  The product is delayed or unavailable from our supplier."
                                        data-bs-original-title=" The product is delayed or unavailable from our supplier.">
                                        Supplier Issue</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Details for a custom product were incomplete or incorrect"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Customization Issue"
                                        value="Customization Issue - Details for a custom product were incomplete or incorrect."
                                        data-bs-original-title="Details for a custom product were incomplete or incorrect.">
                                        Customization Issue</button>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-danger" id="rto_return_reject_order">Yes, Mark as
                                        Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- replacement models start --}}
    <div class="modal fade flip" id="rtoModalReplaceAcceptDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>Are you sure you want to accept this order from RTO?</h4>
                        <p class="text-muted fs-15 mb-4">Confirm to Accept?</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="rtoReplaceAcceptOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="replace qc check accepted">
                                <button type="button" class="btn btn-info" id="rto_replace_accept_order">Yes, Mark as
                                    Accept</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="rtoModalReplaceRejectDIv" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Reason To Reject The Return
                        Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="text-center">
                        {{-- <h4>Are you sure you want to reject this order from RTO?</h4> --}}
                        {{-- <p class="text-muted fs-15 mb-4">Confirm to Reject?</p> --}}
                        <div class="hstack gap-2 justify-content-center remove">
                            {{-- <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button> --}}
                            <form action="#" method="post" id="rtoReplaceRejectOrder">
                                @csrf
                                <input type="hidden" name="shipping_order_id" id="selected_order_id">
                                <input type="hidden" name="status" value="replace qc check rejected">
                                <div class="mb-3">
                                    <label for="message-text" class="col-form-label">Message:</label>
                                    <input type="hidden" name="reject_msg_category" id="reject_message_category">
                                    <textarea class="form-control" name="reject_msg" id="message_text" rows="4"></textarea>
                                </div>
                                {{-- <button type="button" class="btn btn-info" id="rto_reject_order">Yes, Mark as
                                    Reject</button> --}}
                                {{-- </form> --}}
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
                                        title="Payment was not completed successfully"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Payment Not Received"
                                        value="Payment Not Received : Payment was not completed successfully."
                                        data-bs-original-title="Payment was not completed successfully.">Payment
                                        Not Received</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Order flagged as high-risk or suspicious"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Fraud Detection"
                                        value="Fraud Detection - Order flagged as high-risk or suspicious."
                                        data-bs-original-title="Order flagged as high-risk or suspicious.">Fraud
                                        Detection</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The amount paid does not match the order total"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Incorrect Payment Amount"
                                        value="Incorrect Payment Amount - The amount paid does not match the order total."
                                        data-bs-original-title="The amount paid does not match the order total.">
                                        Incorrect Payment Amount</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The product is unavailable at the moment"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Out of Stock"
                                        value="Out of Stock - The product is unavailable at the moment."
                                        data-bs-original-title="The product is unavailable at the moment."> Out
                                        of Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="This item is no longer being sold" onclick="quicknotesApplySingle1(event)"
                                        data-bs-trigger="hover" data-bs-toggle="tooltip"
                                        data-bs-heading="Product Discontinued"
                                        value="Product Discontinued - This item is no longer being sold."
                                        data-bs-original-title="This item is no longer being sold."> Product
                                        Discontinued</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Ordered quantity exceeds available inventory"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Limited Stock"
                                        value="Limited Stock -  Ordered quantity exceeds available inventory."
                                        data-bs-original-title=" Ordered quantity exceeds available inventory.">
                                        Limited Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title=" We do not deliver to the provided location"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Address Not Serviceable"
                                        value="Address Not Serviceable  -  We do not deliver to the provided location."
                                        data-bs-original-title=" We do not deliver to the provided location.">
                                        Address Not Serviceable </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Address details are incomplete or incorrect"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Incorrect Shipping Address"
                                        value="Incorrect Shipping Address  - Address details are incomplete or incorrect."
                                        data-bs-original-title="Address details are incomplete or incorrect.">
                                        Incorrect Shipping Address </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The entered pincode is not in our serviceable areas"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Pincode Mismatch"
                                        value="Pincode Mismatch  -  The entered pincode is not in our serviceable areas."
                                        data-bs-original-title=" The entered pincode is not in our serviceable areas.">
                                        Pincode Mismatch </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Your order exceeds the maximum allowed quantity"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Bulk Order Limit Exceeded"
                                        value="Bulk Order Limit Exceeded  - Your order exceeds the maximum allowed quantity."
                                        data-bs-original-title="Your order exceeds the maximum allowed quantity.">
                                        Bulk Order Limit Exceeded </button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Orders for unauthorized resale are not permitted"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Resale Detected"
                                        value="Resale Detected - Orders for unauthorized resale are not permitted."
                                        data-bs-original-title="Orders for unauthorized resale are not permitted.">
                                        Resale Detected</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The order does not meet our terms & conditions"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Policy Violation"
                                        value="Policy Violation - The order does not meet our terms & conditions."
                                        data-bs-original-title="The order does not meet our terms & conditions.">
                                        Policy Violation</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title=" Order could not be processed due to a system issue"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Technical Error"
                                        value="Technical Error -  Order could not be processed due to a system issue."
                                        data-bs-original-title=" Order could not be processed due to a system issue.">
                                        Technical Error</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="The product is delayed or unavailable from our supplier"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Supplier Issue"
                                        value="Supplier Issue -  The product is delayed or unavailable from our supplier."
                                        data-bs-original-title=" The product is delayed or unavailable from our supplier.">
                                        Supplier Issue</button>
                                    <button type="button" class="btn btn-sm btn-outline-info waves-effect waves-light"
                                        title="Details for a custom product were incomplete or incorrect"
                                        onclick="quicknotesApplySingle1(event)" data-bs-trigger="hover"
                                        data-bs-toggle="tooltip" data-bs-heading="Customization Issue"
                                        value="Customization Issue - Details for a custom product were incomplete or incorrect."
                                        data-bs-original-title="Details for a custom product were incomplete or incorrect.">
                                        Customization Issue</button>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-danger" id="rto_replace_reject_order">Yes, Mark as
                                        Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- replacement models end --}}
@endsection
@section('script')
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
        function quicknotesApplySingle1(e) {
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
        $(document).on("click", ".acceptBtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalAcceptDIv'), {
                keyboard: false
            });
            $('#rtoAcceptOrder #selected_order_id').val('');
            $('#rtoAcceptOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();
        });
        $(document).ready(function() {
            $('#rto_accept_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoAcceptOrder #rto_accept_order').text('');
                $('#rtoAcceptOrder #rto_accept_order').attr('disabled', true);
                $('#rtoAcceptOrder #rto_accept_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoAcceptOrder')[0]);
                $.ajax({
                    url: "{{ route('rto_status_update_post') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-qc-check?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
    <script>
        $(document).on("click", ".rejectBtn", function(e) {
            console.log(this);
            console.log("reject clicked");

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalRejectDIv'), {
                keyboard: false
            });
            $('#rtoRejectOrder #selected_order_id').val('');
            $('#rtoRejectOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();
        });
        $(document).ready(function() {
            $('#rto_reject_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoRejectOrder #rto_reject_order').text('');
                $('#rtoRejectOrder #rto_reject_order').attr('disabled', true);
                $('#rtoRejectOrder #rto_reject_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoRejectOrder')[0]);
                $.ajax({
                    url: "{{ route('rto_status_update_post') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-qc-check?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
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
                    url: "{{ route('fetch_rto_orders') }}",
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
        $(document).on("click", ".returnRejectBtn", function(e) {
            console.log(this);
            console.log("reject clicked");

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalReturnRejectDIv'), {
                keyboard: false
            });
            $('#rtoReturnRejectOrder #selected_order_id').val('');
            $('#rtoReturnRejectOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();

            $(document).ready(function() {
            $('#rto_return_reject_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoReturnRejectOrder #rto_return_reject_order').text('');
                $('#rtoReturnRejectOrder #rto_return_reject_order').attr('disabled', true);
                $('#rtoReturnRejectOrder #rto_return_reject_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoReturnRejectOrder')[0]);
                $.ajax({
                    url: "{{ route('rto_status_update_post') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-qc-check?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
        });
    </script>
    <script>
         $(document).on("click", ".returnAccpetBtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalReturnAcceptDIv'), {
                keyboard: false
            });
            $('#rtoReturnAcceptOrder #selected_order_id').val('');
            $('#rtoReturnAcceptOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();

            $(document).ready(function() {
            $('#rto_return_accept_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoReturnAcceptOrder #rto_return_accept_order').text('');
                $('#rtoReturnAcceptOrder #rto_return_accept_order').attr('disabled', true);
                $('#rtoReturnAcceptOrder #rto_return_accept_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoReturnAcceptOrder')[0]);
                $.ajax({
                    url: "{{ route('rto_status_update_post') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-qc-check?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
        });
    </script>
    {{-- replacement accept and reject --}}
     <script>
        $(document).on("click", ".replaceRejectBtn", function(e) {
            console.log(this);
            console.log("reject clicked");

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalReplaceRejectDIv'), {
                keyboard: false
            });
            $('#rtoReplaceRejectOrder #selected_order_id').val('');
            $('#rtoReplaceRejectOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();

            $(document).ready(function() {
            $('#rto_replace_reject_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoReplaceRejectOrder #rto_replace_reject_order').text('');
                $('#rtoReplaceRejectOrder #rto_replace_reject_order').attr('disabled', true);
                $('#rtoReplaceRejectOrder #rto_replace_reject_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoReplaceRejectOrder')[0]);
                $.ajax({
                    url: "{{ route('rto_status_update_post') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-qc-check?success=modified'
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
        });
    </script>
    <script>
         $(document).on("click", ".replaceAccpetBtn", function(e) {
            console.log(this);

            // Get the data attribute value
            let shipping_order_id = $(this).data("order-shipping-id");

            console.log("Clicked!");
            console.log("Shipping Order ID:", shipping_order_id);
            var rtoModalDIv = new bootstrap.Modal(document.getElementById('rtoModalReplaceAcceptDIv'), {
                keyboard: false
            });
            $('#rtoReplaceAcceptOrder #selected_order_id').val('');
            $('#rtoReplaceAcceptOrder #selected_order_id').val(shipping_order_id);
            rtoModalDIv.show();

            $(document).ready(function() {
            $('#rto_replace_accept_order').on('click', function(e) {
                e.preventDefault();
                $('#rtoReplaceAcceptOrder #rto_replace_accept_order').text('');
                $('#rtoReplaceAcceptOrder #rto_replace_accept_order').attr('disabled', true);
                $('#rtoReplaceAcceptOrder #rto_replace_accept_order').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#rtoReplaceAcceptOrder')[0]);
                $.ajax({
                    url: "{{ route('rto_status_update_post') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // $("#orderContent").html(response);
                        window.location.href = window.location.origin +
                            '/admin/manage-qc-check?success=modified'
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
