@extends('frontend.layout.master_layout_user')

@section('main-content')
    <style>

    </style>
    <div class="page-content">
        {{-- <div class="col-lg-8 col-xl-9"> --}}
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">My Wishlist
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Wishlist
                    </a>

                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header h-auto d-flex justify-content-between align-items-center"
                style="background-color: #f5f5f5;">
                <!-- <a href="#">Edit</a> -->
            </div>


            <div class="card-body">
                <div class="card-body">
                    <!-- First Wishlist Item -->
                    @isset($allList)
                        @forelse ($allList as $item)
                            @php
                                // dd($item);
                                $product_image = get_product_details($item->product_id);
                                $product_details = get_productDetails($item->product_id);
                                // dd($product_details);
                            @endphp

                            {{-- <div class="wishlist-item mt-3 row align-items-center border-bottom pb-2 pt-0">
                                <div class="col-10 col-md-10">
                                    <a href="{{ route('view_product', ['product_name' => $product_details->product_slug, 'product_key' => $product_details->product_key]) }}"
                                        class="text-decoration-none">
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="parentImageBox">
                                                    <img src="{{ asset('assets/product_image_thumbnails') }}/{{ $product_image->image_name }}"
                                                        alt="Item Image" style="object-fit: cover; width: 100%;">
                                                </div>
                                            </div>
                                            <div class="col-9 d-flex flex-column">
                                                <h5 class="item-title mt-1 fs-16">{{ $product_details->prod_name }}</h5>
                                                <p class="item-price text-primary fs-14">₹{{ $product_details->our_price }}
                                                    <span class="text-success">
                                                        {{ calculate_percentage($product_details->product_mrp, $product_details->our_price) }}%
                                                        off</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-2 col-md-2 d-flex justify-content-end">
                                    <button class="btn delete-btn" onclick="deleteWishlist(event,'{{ $item->product_id }}')">
                                        <i class="fa fa-trash" style="color: red;"></i>
                                    </button>
                                </div>
                            </div> --}}
                            <div class="cart-inner-card">
                                <div class="cart-inner-container ">
                                    <div class="cart-inner-img">
                                        <a href="#"><img
                                                src="http://127.0.0.1:8000/assets/product_image_thumbnails/bKkR2v5KMa_2025_01_02_152542pm.png"
                                                alt="img" title="img"></a>
                                    </div>
                                    <div class="cart-inner-content w-100">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="d-block fs-12 font-600 primary-font ">Kaka 3 Bullets(bullet
                                                Edit)re-edited</span>
                                            <span
                                                class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Product</span>
                                        </div>
                                        <p class="fs-14 mb-2 primary-font  color-paragraph"><span class="color-tomato">Brand:
                                            </span>
                                            Philips</p>

                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="price">
                                                <span class="mrp d-inline-block me-2">MRP</span>
                                                <span class="old-price strike-text me-1">₹12333</span>
                                                <span class="new-price">₹10333</span>
                                                <span class="color-green ms-2 fs-6">16%
                                                    off</span>
                                                <span class="ms-2 fs-6 cursor-pointer text-primary"
                                                    onclick="moveBackToCart('eyJpdiI6InFRMVhhcTFENUJwV0hmMzBrZEVteXc9PSIsInZhbHVlIjoiaXpFaUYzQ2ludUlUVTJLZWdISnZkUT09IiwibWFjIjoiYWE2ZjFlNGZhZTg2OWU2NmE4NGQxMjdmZjY4OWRjYjA0NWQwMGJmMjc5MjhiMjM4YjBmMzNlNzQ5N2NmMzVkNCIsInRhZyI6IiJ9')">Move
                                                    To
                                                    Cart</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">


                                                <div class="quantity cart-small-quan">
                                                    <button type="button" class="minus" disabled="">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                    <input type="number" id="quantityInput-" class="input-text qty text"
                                                        step="1" min="1" value="1" title="Qty"
                                                        inputmode="numeric" autocomplete="off" disabled="">
                                                    <button type="button" class="plus" disabled="">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                                <button title="Remove"
                                                    onclick="deleteCartSaveForLaterItem('eyJpdiI6Ilg2d2tQYkRXeTVoZndTTmZTek82T1E9PSIsInZhbHVlIjoiM2dwY2orQUplQ3p0a0xpVllaM25vUT09IiwibWFjIjoiMDRlYjc4OWQ4MTZmN2E0ZGM5YTkxMzBmNjg5MTkxNWUwODk2MDBjOWJiZDYyNjc3MDViNWE4Y2MxYTJlZjMyYSIsInRhZyI6IiJ9')"
                                                    class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                                    <i class="fa fa-trash fs-12"></i>
                                                    <span class="fs-12">Remove</span>
                                                </button>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                        @endforelse
                        @if (count($allList) == 0)
                            <div class="text-center mb-5" id="no-address">
                                <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                                    colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                                </img>
                                <h5 class="mt-2">No Product Added To Wishlist</h5>
                                <p class="text-muted mb-0">We couldn't find any product at the moment.
                                    Stay
                                    tuned!</p>
                            </div>
                        @endif
                    @endisset

                </div>

            </div>
        </div>

        {{-- </div> --}}
        <!-- Modal -->
        <div class="modal fade flip" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-5 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                        <div class="mt-4 text-center">
                            <h4>You are about to delete a product from your wishlist ?</h4>
                            <p class="text-muted fs-15 mb-4">Deleting your product will remove
                                from your wishlist.</p>
                            <div class="hstack gap-2 justify-content-center remove">
                                <button class="btn btn-link link-success fw-medium text-decoration-none"
                                    data-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                    Close</button>
                                <form action="#" method="post" id="deleteModalForm">
                                    @csrf
                                    <input type="hidden" name="selected_prod_id" id="selected_prod_id">
                                    <button type="submit" class="btn btn-danger" id="delete_prod">Yes,
                                        Delete It</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function deleteWishlist(event, prod_id) {
            event.stopPropagation();
            event.stopPropagation();
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteModal'), {
                keyboard: false
            });
            $('#selected_prod_id').val(prod_id);
            deleteCategory.show();
        }
        $('#delete_prod').on('click', function(e) {
            e.preventDefault();
            deleteWishlistProduct();
        });

        $('#deleteModalForm').on('submit', function(e) {
            e.preventDefault();
            deleteWishlistProduct();
        });

        function deleteWishlistProduct() {
            $('#delete_prod').text("");
            $('#delete_prod').attr('disabled', true);
            $('#delete_prod').append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            var formData = new FormData($('#deleteModalForm')[0]);
            $.ajax({
                type: "POST",
                url: "{{ route('delete_wishlist_product_post') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        new Notify({
                            status: 'success',
                            title: 'Deleted',
                            text: 'Successfully Wishlist Product Deleted',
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
                        setInterval(function() {
                            window.location.reload();
                        }, 2000)
                    } else if (response.status == 400) {
                        new Notify({
                            status: 'error',
                            title: 'Deletion failed',
                            text: 'Wishlist Product is not Deleted',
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
                        $('#delete_prod').text("");
                        $('#delete_prod').attr('disabled', false)
                        $('#delete_prod').text("Yes, Delete It");
                    } else {
                        new Notify({
                            status: 'error',
                            title: 'Deletion failed',
                            text: 'Wishlist Product is not Deleted',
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
                        $('#delete_prod').text("");
                        $('#delete_prod').attr('disabled', false)
                        $('#delete_prod').text("Yes, Delete It");
                    }
                },
                error: function(xhr, status, error) {
                    new Notify({
                        status: 'error',
                        title: 'Deletion failed',
                        text: 'Error submitting review. Please try again.',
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
                    $('#delete_prod').text("");
                    $('#delete_prod').attr('disabled', false)
                    $('#delete_prod').text("Yes, Delete It");
                }
            });
        }
    </script>
@endsection
