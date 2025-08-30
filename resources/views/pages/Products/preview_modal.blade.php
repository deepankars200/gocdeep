<div class="modal fade" id="previewProductModal" tabindex="-1" aria-labelledby="exampleModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                id="btn-close"></button>
        </div>
        <div class="modal-body">

            <div class="container-fluid">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mt-n4 mx-n4">
                            <div class="bg-warning-subtle">
                                <div class="card-body pb-0 px-4">
                                    <div class="row mb-3">
                                        <div class="col-md">
                                            <div class="row align-items-center g-3">
                                                <div class="col-md">
                                                    <div class="prod">
                                                        <h4 class="fw-bold product_name"></h4>
                                                        <div class="hstack gap-3 flex-wrap">
                                                            <div class="slug"></div>
                                                            <div class="vr"></div>
                                                            <div>Old Price : <span class="fw-medium old-price"></span>
                                                            </div>
                                                            <div class="vr"></div>
                                                            <div style="padding-bottom: 5px;">New Price: <span class="fw-medium new-price"></span>
                                                            </div>
                                                            <div class="vr"></div>
                                                            <div>Brand Name: <div class="badge rounded-pill bg-info fs-12 brand-text"></div></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-auto">
                                            <div class="hstack gap-1 flex-wrap">
                                                <button type="button"
                                                    class="btn py-0 fs-16 favourite-btn material-shadow-none active">
                                                    <i class="ri-star-fill"></i>
                                                </button>
                                                <button type="button"
                                                    class="btn py-0 fs-16 text-body material-shadow-none">
                                                    <i class="ri-share-line"></i>
                                                </button>
                                                <button type="button"
                                                    class="btn py-0 fs-16 text-body material-shadow-none">
                                                    <i class="ri-flag-line"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active fw-semibold" data-bs-toggle="tab"
                                                href="#project-overview" role="tab" aria-selected="true">
                                                Description
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#project-documents1" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Bullets & Product Safety Information
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#prod-spec" role="tab" aria-selected="false"
                                                tabindex="-1">
                                                Product Specification & Additional Information
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#prod-ship-dimension" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Product Dimension & Shipping Dimension
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#prod-inventory-other" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Inventory & Other
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#meta-data" role="tab" aria-selected="false"
                                                tabindex="-1">
                                                Meta Data
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- end card body -->
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <div class="row d-flex">
                    <div class="col-lg-12">
                        <div class="tab-content text-muted">
                            <div class="tab-pane fade show active" id="project-overview" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase" >Description</h6>
                                                    <p class="desc"></p>
                                                    <div class=" sales pt-3 border-top border-top-dashed mt-4">
                                                        <div class="row gy-3">

                                                            <div class="col-lg-3 col-sm-6">
                                                                <div>
                                                                    <p class="mb-2 text-uppercase fw-medium">Sales
                                                                        Price :</p>
                                                                    <h5 class="fs-15 mb-0 sales_price"></h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-sm-6">
                                                                <div>
                                                                    <p class="mb-2 text-uppercase fw-medium">Sales
                                                                        Start Date :</p>
                                                                    <h5 class="fs-15 mb-0 start-date"></h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-sm-6">
                                                                <div>
                                                                    <p class="mb-2 text-uppercase fw-medium">Sales
                                                                        End Date :</p>
                                                                    <div class="fs-15 mb-0 end-date"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="publish pt-3 border-top border-top-dashed mt-4">
                                                        <div class="row gy-3">

                                                            <div class="col-lg-3 col-sm-6">
                                                                <div>
                                                                    <p class="mb-2 text-uppercase fw-medium">
                                                                        Visibility :</p>
                                                                    <h5 class="fs-15 mb-0 pVisi">Public</h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-sm-6">
                                                                <div>
                                                                    <p class="mb-2 text-uppercase fw-medium">
                                                                        Publish Status :</p>
                                                                    <h5 class="fs-15 mb-0" id="pStatus">Published</h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-sm-6">
                                                                <div>
                                                                    <p class="mb-2 text-uppercase fw-medium">
                                                                        Publish Date & Time :</p>
                                                                    <div class="fs-15 mb-0" id="publishDT">9 Dec, 2021</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                    </div>
                                    <!-- ene col -->
                                    <!-- ene col -->
                                </div>
                                <!-- end row -->
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="project-documents1" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Bullets :</h6>
                                                    <p>
                                                        <ul class="product-inner-page-list list-unstyled" id="product-inner-page-list">
                                                        </ul>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Product Safety
                                                        information :</h6>
                                                    <p id="prod-safety-info"></p>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="prod-spec" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Product
                                                        Specification :</h6>
                                                    <p id="product-spec">
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Product Additional
                                                        Information :</h6>
                                                        <p id="product-add-info">
                                                        </p>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="prod-ship-dimension" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Product Dimension
                                                        :</h6>
                                                        <div class="mt-4">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Product
                                                                        Weight :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="prod-weight"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Product Weight
                                                                        Unit :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="prod-weight-unit"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Length :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="prod-length"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Width :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="prod-width"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Height :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="prod-height"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Unit :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="pd-unit"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Shipping Dimension
                                                        :</h6>
                                                        <div class="mt-4">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Shipping
                                                                        Weight :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="shp-weight"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Shipping Weight
                                                                        Unit :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="shp-weight-unit"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Length :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="shp-length"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Width :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="shp-width"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Height :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="shp-height"></p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <span
                                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Unit :</span>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <p id="shp-unit"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="prod-inventory-other" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Inventory :</h6>
                                                    <div class="mt-4">
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">SKU Code :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="sku-code"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">EAN Code :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="ean-code"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">HSN/SAC :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="hsn-sac"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">GTIN :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="gtin-code"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Other :</h6>
                                                    <div class="mt-4">
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">1. Maximum quantity per
                                                                    order :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="max_qty_order"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">2. Message on this
                                                                    product? :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="prod_message"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">3. Gift wrap for this
                                                                    product? :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="wrap"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">4. Allowed product
                                                                    customization? :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="customization"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">5. Return allowed to this
                                                                    product? :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="return"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="meta-data" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <h6 class="mb-3 fw-semibold text-uppercase">Meta Data :</h6>
                                                    <div class="mt-4">
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">Page Title :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="pTitle"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">Meta Keyword :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="mkey"></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <span
                                                                    class="d-block col-fade primary-font font-600 fs-14 py-2">Meta Description :</span>
                                                            </div>
                                                            <div class="col-lg-9">
                                                                <p id="mDesc"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 batch">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Brand: </h5>
                                <div class="d-flex flex-wrap gap-2 fs-16" id="brand-product-card">

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Category: </h5>
                                <div class="d-flex flex-wrap gap-2 fs-16" id="cat-product-card">

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Intervention: </h5>
                                <div class="d-flex flex-wrap gap-2 fs-16" id="interv-product-card">

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Badge: </h5>
                                <div class="d-flex flex-wrap gap-2 fs-16" id="badge-product-card">

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-2 goc-my-20 col-md-2 order-lg-0 order-md-0 order-1 image-container">
                        <div class="slider thum-img slider-nav main-image">
                            <div class="slider thum-img slider-nav" id="Images-nav">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Back</button>
                <button type="button" class="btn w-sm btn-danger " id="delete-product">Yes,
                    Delete
                    It!</button>
            </div>
            {{-- demo preview end --}}

        </div>
    </div>
</div>
</div>






{{-- order details --}}

<div class="row">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-nowrap align-middle table-borderless mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th scope="col">Product Details</th>
                                <th scope="col">Item Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Rating</th>
                                <th scope="col" class="text-end">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                            <img src="assets/images/products/img-8.png" alt="" class="img-fluid d-block">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="fs-15"><a href="apps-ecommerce-product-details.html" class="link-primary">Sweatshirt for Men (Pink)</a></h5>
                                            <p class="text-muted mb-0">Color: <span class="fw-medium">Pink</span></p>
                                            <p class="text-muted mb-0">Size: <span class="fw-medium">M</span></p>
                                        </div>
                                    </div>
                                </td>
                                <td>$119.99</td>
                                <td>02</td>
                                <td>
                                    <div class="text-warning fs-15">
                                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-half-fill"></i>
                                    </div>
                                </td>
                                <td class="fw-medium text-end">
                                    $239.98
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                            <img src="assets/images/products/img-7.png" alt="" class="img-fluid d-block">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="fs-15"><a href="apps-ecommerce-product-details.html" class="link-primary">Noise NoiseFit Endure Smart Watch</a></h5>
                                            <p class="text-muted mb-0">Color: <span class="fw-medium">Black</span></p>
                                            <p class="text-muted mb-0">Size: <span class="fw-medium">32.5mm</span></p>
                                        </div>
                                    </div>
                                </td>
                                <td>$94.99</td>
                                <td>01</td>
                                <td>
                                    <div class="text-warning fs-15">
                                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-half-fill"></i>
                                    </div>
                                </td>
                                <td class="fw-medium text-end">
                                    $94.99
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                            <img src="assets/images/products/img-3.png" alt="" class="img-fluid d-block">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="fs-15"><a href="apps-ecommerce-product-details.html" class="link-primary">350 ml Glass Grocery Container</a></h5>
                                            <p class="text-muted mb-0">Color: <span class="fw-medium">White</span></p>
                                            <p class="text-muted mb-0">Size: <span class="fw-medium">350 ml</span></p>
                                        </div>
                                    </div>
                                </td>
                                <td>$24.99</td>
                                <td>01</td>
                                <td>
                                    <div class="text-warning fs-15">
                                        <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-half-fill"></i><i class="ri-star-line"></i><i class="ri-star-line"></i>
                                    </div>
                                </td>
                                <td class="fw-medium text-end">
                                    $24.99
                                </td>
                            </tr>
                            <tr class="border-top border-top-dashed">
                                <td colspan="3"></td>
                                <td colspan="2" class="fw-medium p-0">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td>Sub Total :</td>
                                                <td class="text-end">$359.96</td>
                                            </tr>
                                            <tr>
                                                <td>Discount <span class="text-muted">(VELZON15)</span> : :</td>
                                                <td class="text-end">-$53.99</td>
                                            </tr>
                                            <tr>
                                                <td>Shipping Charge :</td>
                                                <td class="text-end">$65.00</td>
                                            </tr>
                                            <tr>
                                                <td>Estimated Tax :</td>
                                                <td class="text-end">$44.99</td>
                                            </tr>
                                            <tr class="border-top border-top-dashed">
                                                <th scope="row">Total (USD) :</th>
                                                <th class="text-end">$415.96</th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--end card-->
    </div>
    <!--end col-->
</div>
