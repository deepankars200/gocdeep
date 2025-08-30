@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage GST Codes</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                <li class="breadcrumb-item active">Manage GST Codes</li>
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
                                                <th class="sort text-center" data-column-id="city" data-sort="city"
                                                    style="width:80px">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                // dd($product);
                                            @endphp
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
                                                        {{ $product->sku_code }}</td>
                                                    <td data-column-id="author" class="gridjs-td text-center">
                                                        <span class="fw-medium">
                                                            <div class="input-step">
                                                                @if ($product->stock_amount == 0)
                                                                    <div type="button"
                                                                        data-id="{{ $product->product_id }}"
                                                                        class="btn-disabled minus material-shadow">–</div>
                                                                @else
                                                                    <button type="button"
                                                                        data-id="{{ $product->product_id }}"
                                                                        class="minus material-shadow">–</button>
                                                                @endif
                                                                <input type="number" class="stock-quantity"
                                                                    value="{{ $product->stock_amount }}" min="0"
                                                                    max="100">
                                                                <button type="button"
                                                                    data-id="{{ $product->product_id }}"
                                                                    class="plus material-shadow">+</button>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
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
        </div>
    </div>
@endsection
@section('script')
@endsection
