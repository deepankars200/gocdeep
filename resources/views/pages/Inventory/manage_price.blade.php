@extends('master-layout')
@php
    // dd($product[1])
@endphp
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Price</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                <li class="breadcrumb-item active">Manage Price</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header  border-0">
                    <div class="d-flex align-items-center">

                        <h5 class="card-title mb-0 flex-grow-1">List Of Inventory <span class="fs-14">(12)</span>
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
                                        <th class="sort" data-column-id="product" data-sort="product-name"
                                            style="width:150px;">Product Name</th>
                                        <th class="sort text-center" data-column-id="sku-code" data-sort="sku-code"
                                            style="width:80px;">SKU Code</th>
                                        <th class="sort text-center" data-column-id="mrp" data-sort="mrp"
                                            style="width:80px;">MRP</th>
                                        <th class="sort text-center" data-column-id="our-price" data-sort="our-price"
                                            style="width:80px;">Our Price</th>
                                        <th class="sort text-center" data-column-id="discount" data-sort="discount"
                                            style="width:80px;">Discount</th>
                                        <th class="sort text-center" data-column-id="hsn" data-sort="hsn"
                                            style="width:80px;">HSN Code</th>
                                        <th class="sort text-center" data-column-id="tax-rate" data-sort="tax-rate"
                                            style="width:80px;">Tax Slab</th>
                                        <th class="sort text-center" data-column-id="tax-amount" data-sort="tax-amount"
                                            style="width:80px;">Tax Amount</th>
                                        <th class="sort text-center" data-column-id="realized-amount"
                                            data-sort="realized-amount" style="width:80px;">Realized Amount</th>
                                        <th class="sort text-center" data-column-id="last-modified"
                                            data-sort="last-modified" style="width:150px;">Last Modified</th>
                                        <th class="sort text-center" data-column-id="modified-by" data-sort="modified-by"
                                            style="width:120px;">
                                            Modified By</th>
                                        <th class="sort text-center" data-column-id="update" data-sort="update"
                                            style="width:120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($product as $product)
                                        <tr>
                                            <td data-column-id="#" class="gridjs-td"><span>
                                                    <div class="form-check checkbox-product-list">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="{{ $product->product_id }}" id="checkbox-1">
                                                        <label class="form-check-label" for="checkbox-1"></label>
                                                    </div>
                                                </span>
                                            </td>
                                            <td data-column-id="product-name" class="gridjs-td"><span>
                                                    {{ $product->prod_name }}
                                                </span>
                                            </td>
                                            <td data-column-id="sku-code" class="gridjs-td">
                                                <span class="fw-mediup">
                                                    {{ $product->sku_code }}
                                                </span>
                                            </td>
                                            <td data-column-id="mrp" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    @php
                                                        // dd(($product->product_mrp !== null) ? $product->product_mrp : 'N/A');
                                                    @endphp
                                                    {{ $product->product_mrp !== null ? $product->product_mrp : 'N/A' }}
                                                </span>
                                            </td>
                                            <td data-column-id="our-price" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    {{ $product->our_price !== null ? $product->our_price : 'N/A' }}
                                                </span>
                                            </td>
                                            <td data-column-id="discount" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    @if ($product->product_mrp && $product->our_price)
                                                        {{ calculate_percentage($product->product_mrp, $product->our_price) }}%
                                                    @else
                                                        N/A
                                                    @endif

                                                </span>
                                            </td>
                                            <td data-column-id="hsn" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    {{ $product->hsn_sac_code }}
                                                </span>
                                            </td>
                                            <td data-column-id="rax-rate" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    {{ $product->hsn_sac_tax }}
                                                </span>
                                            </td>
                                            @php
                                                $realize_amount =
                                                    $product->hsn_sac_tax != 'N/A'
                                                        ? calculate_realize_amount(
                                                            $product->our_price,
                                                            $product->hsn_sac_tax,
                                                        )
                                                        : 'N/A';
                                            @endphp
                                            <td data-column-id="tax-amount" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    @if (
                                                        $realize_amount != 'N/A' &&
                                                            is_numeric(str_replace(',', '', $product->our_price)) &&
                                                            is_numeric(str_replace(',', '', $realize_amount)))
                                                        {{ bcsub((string) str_replace(',', '', $product->our_price), (string) str_replace(',', '', $realize_amount), 2) }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </td>
                                            <td data-column-id="realized-amount" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    {{ $realize_amount }}
                                                </span>
                                            </td>
                                            <td data-column-id="last-modified" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    @php
                                                        // dd($product);
                                                    @endphp
                                                    {{-- {{ $product->last_modified == null ? '' : $product->last_modified['modified_at'] }}
                                                    {{ $product->last_modified == null ? '' : $product->last_modified['time'] }} --}}
                                                    @php
                                                        $last_modified_date = get_modified_product_price_history(
                                                            $product->product_id,
                                                        );
                                                    @endphp
                                                    {{ $last_modified_date }}
                                                </span>
                                            </td>
                                            <td data-column-id="modified-by" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    {{ $product->last_modified == null ? '' : $product->last_modified['modified_by'] }}
                                                </span>
                                            </td>
                                            <td data-column-id="update" class="gridjs-td text-center">
                                                <span class="fw-medium">
                                                    <a class="dropdown-item edit-list" style="margin: 0; padding: 0;"
                                                        onclick="openUpdatePriceModal({{ $product->product_id }})">
                                                        <i class="ri-pencil-fill fs-16"></i>
                                                    </a>
                                                </span>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td>{{$item->prod_name}}</td>
                                            <td>{{$item->sku_code}}</td>
                                            <td>{{$item->product_mrp}}</td>
                                            <td>{{$item->our_price}}</td>
                                            <td>{{calculate_percentage($item->product_mrp, $item->our_price)}}</td>
                                            <td>{{$product->gtin_code}}</td>
                                            <td>$item->realized_amount</td>
                                            <td>{{$item->updated_date}}</td>
                                            <td> </td>
                                            <td><a class="dropdown-item remove-list" href="#"
                                                data-id="1" data-bs-toggle="modal"
                                                onclick="deleteSingleCategory(event,'{{ $item->product_id }}')"
                                                style="margin: 0; padding: 0;">
                                                <i class="ri-delete-bin-5-fill fs-16"
                                                    style="margin-right: 3vh"></i>
                                            </a></td>
                                        </tr> --}}
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- update modal --}}
    <div class="modal fade" id="updatePrice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="updateexampleModalLabel">Update price</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="updateclose-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">

                    <form action="" method="POST" id="update_product_price" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="update_product_name">Product Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control " id="update_product_name"
                                                maxlength="10" value="" name="update_product_name"
                                                placeholder="Enter Price">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="update_sku_code">SKU Code<span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " id="update_sku_code"
                                                    value="" name="update_sku_code" placeholder="Enter SKU Code">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="update_mrp"> MRP </label>
                                            <input type="text" class="form-control " id="update_mrp"
                                                onkeypress="validate_mo(event)" value="" name="update_mrp"
                                                placeholder="Enter MRP">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="update_our_price">Our Price </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " id="update_our_price"
                                                    onkeypress="validate_mo(event)" value=""
                                                    name="update_our_price" placeholder="Enter Our Price">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="update_price">Update
                            Price</button>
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
        function openUpdatePriceModal(product_id) {
            var updatePrice = new bootstrap.Modal(document.getElementById('updatePrice'), {
                keyboard: false
            })

            $.ajax({
                type: 'get',
                url: `{{ route('fetch_product_details', ':id') }}`.replace(':id', product_id),
                success: function(response) {

                    // Assuming the response contains the hsn_sac_code field you want to set
                    $('#update_product_name').val(response.data[0].prod_name);
                    $('#update_product_name').prop('disabled', true);
                    $('#update_sku_code').val(response.data[0].sku_code);
                    // $('#update_sku_code').prop('disabled', true);
                    $('#update_mrp').val(response.data[0].product_mrp);
                    $('#update_our_price').val(response.data[0].our_price);
                    $('#update_price').attr('data-id', product_id);

                    // Show the element (if required)
                    updatePrice.show();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching HSN/SAC details:', error);
                }
            });

            updatePrice.show();


        }
    </script>
    <script>
        $('#update_price').click(function(e) {
            e.preventDefault();
            // if ($('#update_mrp').val() == "") {
            //     Snackbar.show({
            //         text: 'Please Enter MRP To Continue',
            //         pos: 'bottom-center'
            //     });
            //     $('#update_mrp').focus();
            if ($('#update_mrp').val() !== "" && $('#update_our_price').val() !== "" && parseInt($(
                        '#update_our_price')
                    .val()) > parseInt($('#update_mrp').val())) {
                Snackbar.show({
                    text: 'Our Price Must Be Less Than M.R.P Price',
                    pos: 'bottom-center'
                });
                $('#update_mrp').focus();
            } else if ($('#update_sku_code').val() == "") {
                Snackbar.show({
                    text: 'Please Enter SKU code To Continue',
                    pos: 'bottom-center'
                });
                $('#update_sku_code').focus();
                // } else if ($('#update_our_price').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Our Price To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#update_our_price').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#update_product_price')[0]);
                let product_id = $('#update_price').attr('data-id');
                formData.append('product_id', product_id);
                $.ajax({
                    type: "POST",
                    url: "{{ route('update_product_price') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        new Notify({
                            status: 'success',
                            title: 'Price Updated',
                            text: response.message,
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
                        var instancePrice = document.getElementById('updatePrice')
                        var closePrice = bootstrap.Modal.getInstance(instancePrice)
                        closePrice.hide();
                        $(e.target).text("Update Price");
                        $(e.target).attr('disabled', false);
                        window.location.reload();
                    }
                });
            }
        });
    </script>
@endsection
