@extends('master-layout')
@section('page-content')
    <style>
        .input-step .btn-disabled {
            width: 1.4em;
            font-weight: 300;
            height: 100%;
            line-height: .1em;
            font-size: 1.4em;
            padding: .2em !important;
            background: var(--vz-light);
            color: var(--vz-body-color);
            border: none;
            border-radius: .25rem;
            display: flex;
            align-items: center;
            cursor: not-allowed;
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Inventory</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                <li class="breadcrumb-item active">Manage Inventory</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Of Inventory <span
                                        class="fs-14">({{ $productCount }})</span>
                                </h5>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="product_name" class="form-control search"
                                                value="{{ isset($name) && $name !== '' ? $name : '' }}"
                                                placeholder="Search for Product...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_inventory') }}">Reset</a>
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
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @isset($products)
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
                                                        style="width:150px;">Product Name</th>
                                                    <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                        style="width:80px;">SKU Code</th>
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Stock</th>
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Back-Orders</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Zero Stock Action</th>
                                                    <th class="sort text-center" data-column-id="update" data-sort="update"
                                                        style="width:120px;">Show Availible Stock</th>
                                                    <th class="sort text-center" data-column-id="review"
                                                        data-sort="review_status" style="width:80px;">Last Modified</th>
                                                    <th class="sort text-center" data-column-id="reviewer" data-sort="reviewer"
                                                        style="width:80px;">Edited By</th>
                                                    <th class="sort text-center" data-column-id="action" data-sort="action"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    // dd($product);
                                                @endphp
                                                @forelse ($products as $product)
                                                    @php
                                                        // dd($product);
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $product->product_id }}" id="checkbox-1">
                                                                    <label class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_product_details = get_product_details(
                                                                                $product->product_id,
                                                                            );
                                                                            // dd($get_product_details)
                                                                        @endphp
                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                            <img src="{{ asset('assets/product_image_thumbnails') }}/{{ $get_product_details->image_name }}"
                                                                                alt="" class="img-fluid d-block">
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="fs-14 mb-1"><a
                                                                                href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                target="_blank"
                                                                                class="text-dark">{{ $product->prod_name }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td">
                                                            {{ $product->sku_code ? $product->sku_code : 'NA' }}</td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="fw-medium">
                                                                {{-- <div class="input-step"> --}}
                                                                {{-- <button type="button"
                                                                    data-id="{{ $product->product_id }}"
                                                                    class="minus material-shadow">–</button> --}}
                                                                {{-- <input type="number" class="stock-quantity"
                                                                    value="
                                                                        {{ $product->stock_amount }}" min="0"
                                                                    max="100"> --}}
                                                                {{ $product->stock_amount }}
                                                                {{-- <button type="button"
                                                                    data-id="{{ $product->product_id }}"
                                                                    class="plus material-shadow">+</button> --}}
                                                                {{-- </div> --}}
                                                            </span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            {{ $product->back_order == null ? 'NA' : $product->back_order }}
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            {{ $product->zero_stock_action == null ? 'NA' : $product->zero_stock_action }}
                                                        </td>
                                                        <td data-column-id="update" class="gridjs-td text-center">
                                                            {{ $product->show_available_stock == null ? 'NA' : $product->show_available_stock }}
                                                        </td>
                                                        <td data-column-id="review" class="gridjs-td text-center">
                                                            @php
                                                                $last_modified_date = get_modified_product_history(
                                                                    $product->product_id,
                                                                );
                                                            @endphp
                                                            {{ $last_modified_date }}
                                                        </td>
                                                        <td data-column-id="reviewer" class="gridjs-td text-center">
                                                            @php
                                                                $user_name = get_Author_id_product_history(
                                                                    $product->product_id,
                                                                );
                                                            @endphp
                                                            {{ $user_name }}
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td text-center">
                                                            <div class="d-flex justify-content-center">
                                                                <a class="dropdown-item edit-list" href="#"
                                                                    data-id="1" data-bs-toggle="modal"
                                                                    onclick="editSingleInventory(event,'{{ $product->product_id }}')"
                                                                    style="margin: 0; padding: 0;">
                                                                    <i class="ri-pencil-fill fs-16"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        @php
                                            // dd($products);
                                        @endphp
                                        @if ($products->isEmpty())
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Product Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    product for you.</p>
                                            </div>
                                        @endif
                                        @if ($products->count() > 0)
                                            {{ $products->onEachSide(0)->links() }}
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
    {{-- modal start --}}
    <div class="modal fade flip" id="editProductInventory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body p-2">
                    <form action="{{ route('update_Product_Intervention') }}" method="POST"
                        id="editProductInventoryForm" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row">
                                    {{-- <div class="col-md-12"> --}}
                                    <input type="hidden" class="form-control" id="selected_product_id" value=""
                                        name="product_id" hidden>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="availible_stock">Availible Stock </label>
                                            <span class="input-group-text" id="availible_stock"></span>

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="add_stock">Add Stock </label>
                                            <div class="input-step">
                                                <button type="button" class="minus material-shadow">-</button>
                                                <input type="number" class="form-control" id="add_stock" value=""
                                                    name="add_stock" placeholder="Enter Stock" style="width: 100%">
                                                <button type="button" class="plus material-shadow">+</button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- </div> --}}

                                </div>
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label" for="back_order">Back Order </label>
                                        <select class="form-select" id="back_order" name="back_order" data-choices
                                            data-choices-search-false>
                                            <option id="select" value="null" selected>Select</option>
                                            <option id="yes" value="Yes">Yes</option>
                                            <option id="no" value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="zero_stock_action">Zero Stock Action </label>
                                        <select class="form-select" id="zero_stock_action" name="zero_stock_action"
                                            data-choices data-choices-search-false>
                                            <option id="select" value="null" selected>Select</option>
                                            <option id="yes" value="Yes">Yes</option>
                                            <option id="no" value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label" for="show_availible_stock">Show Availiblie Stock
                                        </label>
                                        <select class="form-select" id="show_availible_stock" name="show_availible_stock"
                                            data-choices data-choices-search-false>
                                            <option id="select" value="null" selected>Select</option>
                                            <option id="yes" value="Yes">Yes</option>
                                            <option id="no" value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="stock_number">Stock Number </label>
                                        <input type="number" class="form-control" name="number_input" id="number_input"
                                            value=''>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="product_visbility">Product_visbility </label>
                                        <select class="form-select" id="product_visbility" name="product_visbility"
                                            data-choices data-choices-search-false>
                                            <option id="yes" value="Yes">Yes</option>
                                            <option id="no" value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label for="labelInput" class="form-label">Returnable/Replaceable ?<span
                                                    class="text-danger">&nbsp;*</span></label>
                                            <div class="btn-group btn-group-sm d-flex flex-row-reverse" role="group"
                                                aria-label="Horizontal radio toggle button group"
                                                id="return_replace_field">
                                                <input type="radio" class="btn-check " name="return_replace"
                                                    id="vbtn-radio1" value="None">
                                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                                    for="vbtn-radio1">None</label>
                                                <input type="radio" class="btn-check " name="return_replace"
                                                    id="vbtn-radio2" value="Replaceable">
                                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                                    for="vbtn-radio2">Replaceable</label>
                                                <input type="radio" class="btn-check " name="return_replace"
                                                    id="vbtn-radio3" checked value="Returnable">
                                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                                    for="vbtn-radio3">Returnable</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Returnable/Replaceable
                                                TimeLine </label>
                                            <div class="form-icon position-relative">
                                                <input type="text" placeholder="in Days" name="rr_timeline"
                                                    onpaste="return false;" id="rr_timeline" value="7"
                                                    onkeypress="validate_mo(event)"
                                                    class="form-control form-control-icon ps-2"
                                                    aria-describedby="validationTooltipUsernamePrepend">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                                data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="submit" class="btn btn-info me-sm-3 w-lg" id="edit_product_inventory">Update
                                Intervention</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- modal end --}}
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <script>
        function editSingleInventory(e, product_id) {
            var editProductInventory = new bootstrap.Modal(document.getElementById('editProductInventory'), {
                keyboard: false
            });

            $('#editProductInventoryForm #availible_stock').text('');
            $('#back_order option').removeAttr('selected');
            $('#zero_stock_action option').removeAttr('selected');
            $('#show_availible_stock option').removeAttr('selected');
            $('#product_visbility option').removeAttr('selected');

            $('#back_order option[value="Select"]').attr('selected', 'selected');
            $('#zero_stock_action option[value="Select"]').attr('selected', 'selected');
            $('#show_availible_stock option[value="Select"]').attr('selected', 'selected');
            $('#product_visbility option[value="Select"]').attr('selected', 'selected');
            $('#selected_product_id').val(product_id);

            var fetchUrl = "{{ route('fetch_product_details', ['productId' => ':product_id']) }}".replace(':product_id',
                product_id);
            $.ajax({
                type: "get",
                url: fetchUrl,
                data: {
                    dataId: product_id,
                },
                success: function(response) {
                    console.log(response);
                    $('#editProductInventoryForm #availible_stock').text(response.stock);
                    $('#back_order option').removeAttr('selected');
                    if (response.back_order === 'Yes') {
                        $('#back_order #yes').attr('selected', 'selected');
                    } else if (response.back_order === 'No') {
                        $('#back_order #no').attr('selected', 'selected');
                    } else {
                        $('#back_order option[value="Select"]').attr('selected',
                            'selected');
                    }

                    $('#zero_stock_action option').removeAttr('selected');
                    if (response.zero_stock_action === 'Yes') {
                        $('#zero_stock_action #yes').attr('selected', 'selected');
                    } else if (response.zero_stock_action === 'No') {
                        $('#zero_stock_action #no').attr('selected', 'selected');
                    } else {
                        $('#zero_stock_action option[value="Select"]').attr('selected',
                            'selected');
                    }

                    $('#show_availible_stock option').removeAttr('selected');
                    if (response.show_available_stock === 'Yes') {
                        $('#show_availible_stock #yes').attr('selected', 'selected');
                    } else if (response.show_available_stock === 'No') {
                        $('#show_availible_stock #no').attr('selected', 'selected');
                    } else {
                        $('#show_availible_stock option[value="Select"]').attr('selected',
                            'selected');
                    }

                    $('#product_visbility option').removeAttr('selected');
                    if (response.product_visibility === 'Yes') {
                        $('#product_visbility #yes').attr('selected', 'selected');
                    } else if (response.product_visibility === 'No') {
                        $('#product_visbility #no').attr('selected', 'selected');
                    }
                    $('#return_replace_field input').prop('checked', false);
                    if (response.rr_field === 'None') {
                        $('#vbtn-radio1').prop('checked', true);
                    } else if (response.rr_field === 'Replaceable') {
                        $('#vbtn-radio2').prop('checked', true);
                    } else if (response.rr_field === 'Returnable') {
                        $('#vbtn-radio3').prop('checked', true);
                    }
                    $('#rr_timeline').val('');
                    $('#rr_timeline').val(response.rr_timeline);
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching product details:", error);
                }
            });
            editProductInventory.show();
        }
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#add_stock').val(0);

            $('.plus').click(function() {
                let currentValue = parseInt($('#add_stock').val()) || 0;
                $('#add_stock').val(currentValue + 1);
            });

            $('.minus').click(function() {
                let currentValue = parseInt($('#add_stock').val()) || 0;
                let availableStock = parseInt($('#availible_stock').text()) || 0;
                // console.log(availableStock + currentValue);
                if (currentValue > 0) {
                    $('#add_stock').val(currentValue - 1);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'Inventory Update Successfully',
                    text: 'Inventory has been Updated successfully',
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
@endsection
