@extends('frontend.layout.master_layout_user')

@section('main-content')
    <style>
        .hidden-text {
            display: none;
        }
    </style>
    @php
        use Carbon\Carbon;
    @endphp
    <div class="page-content">
        <h3 class="fs-35">My Reviews ({{ count($ordersWithReviews) }})</h3>
        <hr>
        <!-- <div class="content-area bg-white card w-100 p-0" style="border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);"> -->
        <div class="card-body">
            @php
                $activeTab = 'myreview'; // Default active tab
                if (count($ordersWithReviews) > 1) {
                    $activeTab = 'myreview'; // More than 1 review
                } elseif (count($ordersWithReviews) === 0 && count($ordersWithoutReviews) > 1) {
                    $activeTab = 'givereview'; // No reviews but more than 1 without review
                }
            @endphp
            <!-- Tab Navigation -->
            <ul class="nav nav-css nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'givereview' ? 'show active' : '' }}" id="givereview-tab"
                        data-bs-toggle="tab" href="#givereview" role="tab" aria-controls="givereview"
                        aria-selected="false">Give Reviews</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'myreview' ? 'show active' : '' }}" id="myreview-tab"
                        data-bs-toggle="tab" href="#myreview" role="tab" aria-controls="myreview"
                        aria-selected="true">My Reviews</a>
                </li>

            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="myTabContent">
                <!-- My Reviews Tab -->
                @php
                    // dd($ordersWithoutReviews);
                @endphp

                <div class="tab-pane fade show {{ $activeTab === 'myreview' ? 'show active' : '' }}" id="myreview"
                    role="tabpanel" aria-labelledby="myreview-tab">
                    @php
                        // dd($ordersWithReviews);
                    @endphp
                    @isset($ordersWithReviews)
                        <div class="mb-4 products">
                            <!-- Repeat this card structure for each review -->
                            @forelse ($ordersWithReviews as $item)
                                @php

                                    // dd($item);
                                    $productDetails = get_productDetails($item->item_id);
                                    // dd($productDetails);
                                    $product_image = get_product_details($item->item_id);
                                    // dd($item);
                                    $reviewData = get_review_details($item->item_id);
                                    // dd($reviewData);
                                @endphp
                                <div class="card mb-3">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex gap-3 w-100">
                                            <!-- Product Image Column -->
                                            <div class=" py-3">
                                                <img src="{{ asset('assets/product_image') }}/{{ $product_image->image_name }}"
                                                    alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                                            </div>
                                            <!-- Product Details Column -->


                                            <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                                <!-- Product Information -->

                                                <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                                    {{ $productDetails->prod_name }}</h5>
                                                <div class="d-flex align-items-center mb-1">
                                                    <span class="badge bg-success me-2">
                                                        <i class="fa fa-star text-white me-1"></i>{{ $reviewData->r_rating }}
                                                    </span>
                                                    <p class="mb-0 w-600 fs-12">{{ $reviewData->r_title }}</p>
                                                </div>
                                                <div class=" text-container">
                                                    <p class=" mb-1 fs-12 text">{{ $reviewData->r_msg }}</p>
                                                    <p class="fs-13 text-btn w-600 cursor-pointer" onclick="toggleText(this)">
                                                        Read More</p>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                                    <p class="text-muted mb-0 fs-12">Reviewed by me on <span
                                                            class="text-muted">{{ Carbon::parse($reviewData->r_date)->format('M d, Y') }}</span>
                                                    </p>
                                                    <div class="d-flex  justify-content-center">
                                                        <i class="fa fa-thumbs-up me-2 text-muted"></i>
                                                        <span class="me-3 text-muted fs-12">0</span>
                                                        <i class="fa fa-thumbs-down text-muted me-2"></i>
                                                        <span class="me-2 text-muted fs-12">0</span>
                                                    </div>
                                                </div>


                                                <!-- Thumbs and Edit Part -->
                                                <div class="d-flex align-items-center justify-content-between mt-3  w-100">
                                                    <div class="editpart d-flex  justify-content-center gap-3">
                                                        <a href="{{ route('edit_user_review_rating2', ['product_id' => Crypt::encryptString($item->item_id), 'review_id' => Crypt::encryptString($reviewData->r_id)]) }}"
                                                            class="  me-2 w-600 fs-13 text-btn2 cursor-pointer">Edit</a>
                                                        <p class="  me-2 fs-13 w-600 text-btn cursor-pointer"
                                                            onclick="deleteReview(event, '{{ Crypt::encryptString($reviewData->r_id) }}')">
                                                            Delete</p>
                                                        <div class="">
                                                            <p class="  me-2 fs-13 w-600 text-btn cursor-pointer">
                                                                Share</p>
                                                            <div class="">
                                                                <div class="d-flex review-share">
                                                                    <div class="round">
                                                                        <i class="fa fa-facebook"></i>
                                                                    </div>
                                                                    <div class="round">
                                                                        <i class="fa fa-instagram">

                                                                        </i>
                                                                    </div>
                                                                    <div class=" round">
                                                                        <i class="fa fa-twitter">

                                                                        </i>
                                                                    </div>
                                                                    <div class="round">
                                                                        <i class="fa fa-Linkedin">

                                                                        </i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>


                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            @empty
                            @endforelse
                        </div>
                        @if (count($ordersWithReviews) == 0)
                            <div class="text-center mb-5">
                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                    colors="primary:#121331,secondary:#08a88a" style="width:50px;height:50px">
                                </lord-icon>
                                <h5 class="mt-2">No Review Added</h5>
                                <p class="text-muted mb-0">We've looked up the database,
                                    We did not get any
                                    Review for you.</p>
                            </div>
                        @endif
                    @endisset
                </div>

                @isset($ordersWithoutReviews)
                    <!-- Give Reviews Tab -->
                    <div class="tab-pane fade {{ $activeTab === 'givereview' ? 'show active' : '' }} mt-3" id="givereview"
                        role="tabpanel" aria-labelledby="givereview-tab">
                        <div class="mb-4 products">
                            <h4>Orders you might be interested in reviewing</h4>
                            <!-- Repeat this card structure for each suggested product -->
                            @forelse ($ordersWithoutReviews as $item)
                                @php
                                    // dd($item);
                                    $productDetails = get_productDetails($item->item_id);
                                    // dd($productDetails);
                                    $product_image = get_product_details($item->item_id);
                                @endphp
                                <div class=" mb-3 h-auto w-100">
                                    <div class="row align-items-center g-0 shadow">
                                        <div
                                            class="col-md-2 col-lg-1 d-flex align-items-center justify-content-center p-2 product-img-container">
                                            <img src="{{ asset('assets/product_image') }}/{{ $product_image->image_name }}"
                                                alt="Product Image" class="img-fluid rounded w-75 h-75">

                                        </div>

                                        <div class="col-md-10 col-lg-11 p-2">
                                            <div class=" d-flex align-items-center justify-content-between w-100">
                                                <span>
                                                    <h4 class="card-title mb-37q   " style="text-align: start;">
                                                        {{ $productDetails->prod_name }}</h4>
                                                    <p class="mb-0 fs-13"><span class="text-muted">Purchased on:</span> 03 Jan
                                                        2025</p>
                                                </span>
                                                <a href="{{ route('user_review_rating2', ['product_id' => Crypt::encryptString($item->item_id)]) }}"
                                                    class="btn btn-sm answer-modal-inner-forum">Rate and
                                                    Review</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                            @if (count($ordersWithoutReviews) == 0)
                                <div class="text-center mb-5">
                                    <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                        colors="primary:#121331,secondary:#08a88a" style="width:50px;height:50px">
                                    </lord-icon>
                                    <h5 class="mt-0">No Order Found to Review</h5>
                                    <p class="text-muted mb-0">We've looked up the database,
                                        We did not get any
                                        Order for you.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endisset

            </div>
        </div>
        <div class="modal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Modal body text goes here.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary">Save changes</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>

                        <h2 class="mb-0">Delete Review</h2>


                    </div>
                </div>
                <div class="modal-body p-3 pt-0">

                    <div class="mt-4 ">
                        <h4>You are about to delete a Review ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Review will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-end remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal">
                                Close</button>
                            <form action="{{ route('delete_user_review_post') }}" method="post" id="deleteCategory">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_cat_id">
                                <button type="button" class="btn default-btn" id="delete_all_category">Yes,
                                    Delete It</button>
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
        // function deleteReview(button) {
        //     if (confirm('Are you sure you want to delete this review?')) {
        //         const card = button.closest('.card');
        //         // card.remove();
        //     }
        // }

        function shareReview() {
            const url = window.location.href;
            const text = 'Check out this review!';
            if (navigator.share) {
                navigator.share({
                    title: 'Review',
                    text: text,
                    url: url
                }).catch(console.error);
            } else {
                alert('Sharing not supported on this browser. Copy and share this URL: ' + url);
            }
        }
    </script>
    <script>
        function deleteReview(e, category_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(category_id);
            deleteCategory.show();
        }
    </script>
    <script>
        $('#delete_all_category').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (request()->success == 'deleted')
                new Notify({
                    status: 'success',
                    title: 'Review Deleted',
                    text: 'Review has been deleted successfully',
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
        $(document).ready(function() {
            $(".text-container").each(function() {
                const paragraph = $(this).find(".text");
                const readMoreBtn = $(this).find(".text-btn");
                const fullText = paragraph.text().trim(); // Get the full text
                const words = fullText.split(" ");
                const wordLimit = 40;

                if (words.length > wordLimit) {
                    const visibleText = words.slice(0, wordLimit).join(" ");
                    const hiddenText = words.slice(wordLimit).join(" ");

                    // Update the paragraph with truncated text
                    paragraph.html(`
                        <span class="visible-text">${visibleText}...</span>
                        <span class="hidden-text">${hiddenText}</span>
                    `);
                } else {
                    readMoreBtn.addClass("d-none"); // Hide "Read More" if text is 40 words or less
                }
            });

            $(".text-btn").click(function() {
                $(this).prev(".text").find(".hidden-text")
                    .show(); // Show the hidden text for this specific paragraph
                $(this).prev(".text").find(".visible-text").append(
                    " "); // Remove the "..." for better readability
                $(this).addClass("d-none"); // Hide only this "Read More" button
            });
        });
    </script>
@endsection
