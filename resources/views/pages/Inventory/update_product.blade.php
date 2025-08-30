@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Update Product</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                <li class="breadcrumb-item active">Manage Update Product</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Of Product<span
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
                                            <a class="btn btn-primary" href="{{ route('update_product') }}">Reset</a>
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
                                    {{-- <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link  fw-semibold text-primary active" id="showAllTab"
                                                data-bs-toggle="tab" href="#nav-showAllTab" role="tab">
                                                Show All<span
                                                    class="badge badge-soft-info align-middle rounded-pill ms-1">0</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link fw-semibold text-primary " id="blankTab"
                                                data-bs-toggle="tab" href="#nav-blankTab" role="tab">
                                                Blank<span
                                                    class="badge badge-soft-primary align-middle rounded-pill ms-1">0</span>
                                            </a>
                                        </li>
                                    </ul> --}}
                                    <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active fw-semibold" data-bs-toggle="tab"
                                                href="#project-overview" role="tab" aria-selected="false"
                                                tabindex="-1">
                                                Show All<span
                                                    class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($productCount) ? $productCount : '0' }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-documents"
                                                role="tab" aria-selected="true">
                                                Blank<span
                                                    class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($withOutHSNproductCount) ? $withOutHSNproductCount : '0' }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        {{-- tab end --}}
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                {{-- <div class="tab-pane active" id="nav-showAllTab" role="tabpanel">
                                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                        tab 1
                                    </table>
                                </div>
                                <div class="tab-pane" id="blankTab" role="tabpanel">
                                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                        tab 2
                                    </table>
                                </div> --}}
                                <div class="tab-content">
                                    <div class="tab-pane show active fade" id="project-overview" role="tabpanel">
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
                                                        style="width:180px;">Product Name</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Category</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">HSN/SAC</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Last Update</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Modified By</th>
                                                    <th class="sort text-center" data-column-id="action"
                                                        data-sort="action" style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($product as $prd)
                                                    @php
                                                        // dd($prd);
                                                        // hsn_sac_id
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $prd->product_id }}" id="checkbox-1">
                                                                    <label class="form-check-label"
                                                                        for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_product_details = get_product_details(
                                                                                $prd->product_id,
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
                                                                                href="{{ route('view_product', ['product_name' => $prd->product_slug, 'product_key' => $prd->product_key]) }}"
                                                                                target="_blank"
                                                                                class="text-dark">{{ $prd->prod_name }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td">
                                                            @php
                                                                $cat = product_get_category_name($prd->category_id);
                                                                $categoryCount = count($cat);
                                                                // dd($cat);
                                                                $i = 0;
                                                            @endphp
                                                            <p class="text-muted mb-0">
                                                                @foreach ($cat as $cat)
                                                                    @if ($i < 3)
                                                                        <span
                                                                            class="fw-medium {{ get_badge_color('Cat' . $i) }}">{{ $cat['category_name'] }}</span><br>
                                                                        @php
                                                                            $i++;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                                @if ($categoryCount > 3)
                                                                    <span
                                                                        class=" badge rounded-pill bg-danger">+{{ $categoryCount - 3 }}</span>
                                                                @endif
                                                            </p>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            @php
                                                                $hsn_sac_code = get_hsn_sac_name_by_id(
                                                                    $prd->hsn_sac_id,
                                                                );
                                                            @endphp
                                                            <span class="fw-medium">
                                                                {{ $hsn_sac_code }}
                                                            </span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            @php
                                                                $last_modified_date = get_modified_update_product_history(
                                                                    $prd->product_id,
                                                                );
                                                                // dd($last_modified_date);
                                                            @endphp
                                                            {{ $last_modified_date }}
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            @php
                                                                $user_name = get_Author_id_for_update_product_history(
                                                                    $prd->product_id,
                                                                );
                                                            @endphp
                                                            {{ $user_name }}
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td text-center">
                                                            <div class="d-flex justify-content-center">
                                                                <a class="dropdown-item edit-list" href="#"
                                                                    data-id="1" data-bs-toggle="modal"
                                                                    onclick="editSingleInventory(event,'{{ $prd->product_id }}')"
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
                                        @if ($product->isEmpty())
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
                                        @if ($product->count() > 0)
                                            {{ $product->onEachSide(0)->links() }}
                                        @endif
                                    </div>
                                    <div class="tab-pane fade" id="project-documents" role="tabpanel">
                                        <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                            <thead class="text-muted table-light" style="height: 48px">
                                                <tr class="text-uppercase">
                                                    <th scope="col" style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="checkAll" onclick="select_all(event)"
                                                                value="option">
                                                        </div>
                                                    </th>
                                                    <th class="sort" data-column-id="product" data-sort="customer_name"
                                                        style="width:180px;">Product Name</th>
                                                    <th class="sort text-center" data-column-id="stock"
                                                        data-sort="product_name" style="width:80px;">Category</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">HSN/SAC</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                        style="width:150px;">Last Update</th>
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Modified By</th>
                                                    <th class="sort text-center" data-column-id="action"
                                                        data-sort="action" style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($withOutHSNproduct as $prd)
                                                    @php
                                                        // dd($prd);
                                                        // hsn_sac_id
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $prd->product_id }}" id="checkbox-1">
                                                                    <label class="form-check-label"
                                                                        for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        @php
                                                                            $get_product_details = get_product_details(
                                                                                $prd->product_id,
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
                                                                                href="{{ route('view_product', ['product_name' => $prd->product_slug, 'product_key' => $prd->product_key]) }}"
                                                                                target="_blank"
                                                                                class="text-dark">{{ $prd->prod_name }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td">
                                                            @php
                                                                $cat = product_get_category_name($prd->category_id);
                                                                $categoryCount = count($cat);
                                                                // dd($cat);
                                                                $i = 0;
                                                            @endphp
                                                            <p class="text-muted mb-0">
                                                                @foreach ($cat as $cat)
                                                                    @if ($i < 3)
                                                                        <span
                                                                            class="fw-medium {{ get_badge_color('Cat' . $i) }}">{{ $cat['category_name'] }}</span><br>
                                                                        @php
                                                                            $i++;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                                @if ($categoryCount > 3)
                                                                    <span
                                                                        class=" badge rounded-pill bg-danger">+{{ $categoryCount - 3 }}</span>
                                                                @endif
                                                            </p>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            @php
                                                                $hsn_sac_code = get_hsn_sac_name_by_id(
                                                                    $prd->hsn_sac_id,
                                                                );
                                                            @endphp
                                                            <span class="fw-medium">
                                                                {{ $hsn_sac_code }}
                                                            </span>
                                                        </td>
                                                        <td data-column-id="orders" class="gridjs-td text-center">
                                                            @php
                                                                $last_modified_date = get_modified_update_product_history(
                                                                    $prd->product_id,
                                                                );
                                                            @endphp
                                                            {{ $last_modified_date }}
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            @php
                                                                $user_name = get_Author_id_for_update_product_history(
                                                                    $prd->product_id,
                                                                );
                                                            @endphp
                                                            {{ $user_name }}
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td text-center">
                                                            <div class="d-flex justify-content-center">
                                                                <a class="dropdown-item edit-list" href="#"
                                                                    data-id="1" data-bs-toggle="modal"
                                                                    onclick="editSingleInventory(event,'{{ $prd->product_id }}')"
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
                                        @if ($withOutHSNproduct->isEmpty())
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
                                        @if ($withOutHSNproduct->count() > 0)
                                            {{ $withOutHSNproduct->onEachSide(0)->links() }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- row end --}}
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
                    <form action="{{ route('update_product_hsn_intervention_post') }}" method="POST" id="editProductInventoryForm" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row">
                                    <input type="hidden" class="form-control" id="selected_product_id" value=""
                                        name="product_id" hidden>
                                    <div class="mb-3">
                                        <label class="form-label" for="add_stock">HSN/SAC Code</label>
                                        <select class="form-select js-example-basic-single" id="hsn_sac_code"
                                            name="hsn_sac_code">
                                            @php
                                                $get_all_hsn_sac = get_all_hsn_sac();
                                            @endphp
                                            <option value="0" selected>Select</option>
                                            @forelse ($get_all_hsn_sac as $hsn_sacs)
                                                <option value="{{ $hsn_sacs->hsn_sac_id }}">
                                                    {{ $hsn_sacs->hsn_sac_code }}</option>
                                            @empty
                                            @endforelse
                                        </select>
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
    <script>
        function editSingleInventory(e, product_id) {
            var editProductInventory = new bootstrap.Modal(document.getElementById('editProductInventory'), {
                keyboard: false
            });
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
                    console.log(response.hsn_sac_id);
                    $('#editProductInventoryForm #hsn_sac_code').empty();
                    $('#hsn_sac_code').append('<option value="0">Select</option>');
                    @php
                        $get_all_hsn_sac = get_all_hsn_sac();
                    @endphp
                    const hsnSacs = @json($get_all_hsn_sac);

                    hsnSacs.forEach(hsnSac => {
                        const selected = hsnSac.hsn_sac_id == response.hsn_sac_id ? 'selected' : '';
                        $('#hsn_sac_code').append(
                            `<option value="${hsnSac.hsn_sac_id}" ${selected}>${hsnSac.hsn_sac_code}</option>`
                        );
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching product details:", error);
                }
            });
            editProductInventory.show();
        }
    </script>
     <script>
        $(document).ready(function() {

            @if (request()->success == 'modified')
            new Notify({
                    status: 'success',
                    title: 'HSN SAC Code Update Successfully',
                    text: 'HSN SAC Code has been Updated successfully',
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
        $('#edit_product_inventory').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true);
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });
    </script>
@endsection
