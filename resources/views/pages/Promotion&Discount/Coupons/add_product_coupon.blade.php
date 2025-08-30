@extends('master-layout')
@section('page-content')
    <!-- Plugins css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Create Coupon For Products</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Coupons</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Coupons</a></li>
                                <li class="breadcrumb-item active">Add Coupon For Products</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            {{-- form for coupon start --}}
            <form action="#" method="POST" id="createCouponForm" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="mb-3">
                                        <label for="choices-publish-status-input" class="form-label">Coupon Code
                                            <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="coupon_code" name="coupon_code"
                                            maxlength="8" minlength="6">
                                        <div class="form-check" style="float:right;">
                                            <input class="form-check-input" type="checkbox"
                                                id="inlineCheckboxCouponCodegenerator" value="option1">
                                            <label class="form-check-label" for="inlineCheckboxCode">Auto
                                                Generate</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Coupon Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="coupon_slug"
                                            name="coupon_slug" aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Coupon Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="coupon_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="coupon_desc" id="current_coupon">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add Coupon Details </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            {{-- <div class="col-md-12"> --}}
                                            {{-- <div class="mt-3"> --}}
                                            {{-- <div class="col-xl-4 col-md-4"> --}}
                                            <label for="choices-publish-status-input" class="form-label">
                                                Discount Type <span class="text-danger">*</span></label>
                                            {{-- </div> --}}
                                            {{-- <div class="col-xl-8 col-md-8"> --}}
                                            <div class="mt-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="inlineCheckboxPercentage" value="percentage"
                                                        name="discount_type">
                                                    <label class="form-check-label" for="inlineCheckbox1">Percentage</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="inlineCheckboxAmount" value="flat" name="discount_type">
                                                    <label class="form-check-label" for="inlineCheckbox2">Flat</label>
                                                </div>
                                                {{-- <div hidden>
                                                    <input type="text" name="coupon_off_type" id="coupon_off_type">
                                                </div> --}}
                                            </div>
                                            {{-- </div> --}}
                                            {{-- </div> --}}
                                            {{-- </div> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Discount
                                                        Value
                                                        <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control text-lowercase"
                                                            id="copuon_off_value" name="discount_value"
                                                            aria-describedby="basic-addon3">
                                                        <span class="input-group-text" id="coupon_off_type_sign"></span>

                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Minimum
                                                        Cart Value
                                                        <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control text-lowercase"
                                                            id="copuon_off_value" name="minimum_cart_value"
                                                            aria-describedby="basic-addon3">
                                                        <span class="input-group-text">̥₹</span>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add Coupon Details 2 </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Select
                                                        Category
                                                        <span class="text-danger">*</span></label>
                                                    <select class="form-select js-example-templating"
                                                        name="selected_category[]" id="category_id" multiple>
                                                        @php
                                                            $get_all_publish_category = get_all_publish_parent_category();
                                                        @endphp
                                                        @forelse ($get_all_publish_category as $categorys)
                                                            <option value="{{ $categorys->category_id }}"
                                                                data-image="{{ asset('assets/category_image_thumbnails') . '/' . $categorys->category_thumbnail }}">
                                                                {{ $categorys->category_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Select
                                                        Brand
                                                        <span class="text-danger">*</span></label>
                                                    <select class="form-select js-example-templating"
                                                        name="selected_brand[]" id="brand_id" multiple>
                                                        @php
                                                            $get_all_publish_brand = get_all_publish_brand();
                                                        @endphp
                                                        @forelse ($get_all_publish_brand as $brand)
                                                            <option value="{{ $brand->brand_id }}"
                                                                data-image="{{ asset('assets/brand_image_thumbnails') . '/' . $brand->brand_thumbnail }}">
                                                                {{ $brand->brand_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Select
                                                        Product
                                                        <span class="text-danger">*</span></label>
                                                    <select class="form-select js-example-templating"
                                                        name="selected_products[]" id="product_id" multiple>
                                                        @php
                                                            $get_all_publish_product = get_all_publish_product();
                                                        @endphp
                                                        @forelse ($get_all_publish_product as $product)
                                                            <option value="{{ $product->product_id }}"
                                                                data-image="{{ asset('assets/product_image_thumbnails') }}/{{ $product->galleries[0]->image_name }}">
                                                                {{ $product->prod_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- usage limit usage count etc --}}
                                <div class="row">
                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="add_stock">Usage Limit </label>
                                                    <div class="input-step">
                                                        <button type="button" class="minus material-shadow" onclick="updateUsageLimit('decrease')">-</button>
                                                        <input type="number" class="form-control" id="usage_limit"
                                                            value="NA" name="usage_limit" placeholder="Not Applicable"
                                                            style="width: 100%">
                                                        <button type="button" class="plus material-shadow" onclick="updateUsageLimit('increase')">+</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="add_stock">Loyality Point Required </label>
                                                    <div class="input-step">
                                                        <button type="button" class="minus material-shadow" onclick="updateUsageCount('decrease')">-</button>
                                                        <input type="number" class="form-control" id="usage_count"
                                                            value="NA" name="loyality_point" placeholder="Not Applicable"
                                                            style="width: 100%">
                                                        <button type="button" class="plus material-shadow" onclick="updateUsageCount('increase')">+</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add Coupon Details 3 </h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Auto
                                                Applicable
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="auto_applicable" name="auto_applicable"
                                                data-choices data-choices-search-false>
                                                <option value="Yes">Yes</option>
                                                <option value="No" selected>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Subscription
                                                Type
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="applicable_limit" name="subscription_type"
                                                data-choices data-choices-search-false>
                                                <option value="Not Applicable" selected>Not Applicable</option>
                                                <option value="Monthly">Monthly</option>
                                                <option value="Annually">Annually</option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Occassion
                                                Type
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="applicable_limit" name="occassion_type"
                                                data-choices data-choices-search-false>
                                                <option value="Not Applicable" selected>Not Applicable</option>
                                                <option value="Birthday">Birthday</option>
                                                <option value="Anniversary">Anniversary</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">User Specific
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="user_specific" name="user_specific">
                                                <option value="Not Applicable" selected>Not Applicable</option>
                                                <option value="First Time User">First Time User</option>
                                                <option value="Corporate">Corporate</option>
                                                <option value="Partner">Partner</option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Location
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select js-example-templating" placeholder='Global'
                                                name="location[]" id="location_id" multiple>
                                                @php
                                                    $get_all_state = get_all_state();
                                                @endphp
                                                @forelse ($get_all_state as $state)
                                                    <option value="{{ $state->loc_id }}">
                                                        {{ $state->loc_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-6">
                                            <label for="choices-publish-status-input" class="form-label">Expiry
                                                Date
                                                <span class="text-danger">*</span></label>

                                            <input type="text" id="product_publish_date" name="expiry_date"
                                                class="form-control" placeholder="Enter validity date" value=""
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none" id="validity_date_picker"
                                                name="coupon_validity_date1" value="" style="cursor:not-allowed"
                                                disabled>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- date and time for coupon status start --}}
                        <div class="card" hidden>
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="couponAll_publish_date" name="coupon_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none" id="parent_date_picker"
                                                value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- date and time for coupon status end --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Meta Data</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Page
                                                title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter meta title" id="coupon_meta_title" name="coupon_meta_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags" type="text">

                                            </select>
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <div>
                                    <label class="form-label" for="meta-description-input">Meta
                                        Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="coupon_meta_description" name="coupon_meta_description" placeholder="Enter meta description"
                                        rows="3"></textarea>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                {{-- <button type="reset"
                                    class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                <a class="btn btn-outline-danger waves-effect waves-light me-2" href="#">Cancel</a>
                                {{-- <button type="submit" class="btn btn-info w-lg me-2" id="create_drf_coupon">Save as
                                    Draft</button> --}}
                                {{-- id="create_coupon" --}}
                                <button type="button" class="btn btn-info w-lg me-2" 
                                    id="submit_coupon">Submit</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Category Definition:</b><br>
                            Begin by clearly defining the proposed category. Specify the types of products that should fall
                            under this category, ensuring clarity and consistency. This step is crucial for maintaining a
                            well-organized and user-friendly platform.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Categorization:</b><br>
                            Please review your current product listings and identify those that belong to the newly proposed
                            category. Ensure that each product is appropriately tagged and categorized. If any new products
                            are being added to accommodate the category, provide detailed information, including product
                            names, descriptions, prices, and images.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Consider the specific attributes and filters that will enhance the search and browsing
                            experience for customers within the new category. This could include size, color, brand, or any
                            other relevant specifications. Providing this information ensures that customers can easily find
                            and compare products within the category.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Before the category goes live, we encourage you to thoroughly test the functionality and
                            appearance of your products within the new category. Additionally, feel free to provide any
                            feedback or suggestions based on your experience. Your insights are valuable in ensuring a
                            smooth and successful integration.
                        </p>

                    </div>
                </div>
            </form>
            {{-- form for coupon end --}}
        </div>
    </div>
    <div class="modal fade" id="previewProductModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header justify-content-end">
                    <button type="button" class="btn w-sm btn-info mx-2" id="downloadPreview">Download</button>
                    {{-- <i class="fa-light fa-download btn btn-light" id="downloadPreview"></i> --}}
                    <button type="button" class="btn w-sm btn-info mx-2" onclick="schDateTime(event)">Scheduled</button>
                    <button type="button" class="btn w-sm btn-info mx-2" id="create_publish_coupon">Publish</button>
                    <i class="ri-pencil-fill align-bottom btn btn-light" id="firstModelcancel(event)"
                        data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body" id="previewProduct">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="SchDateModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                {{-- <div class="justify-content-center">Add Date & Time </div> --}}
                <div class="modal-header justify-content-end">
                    <i class="ri-pencil-fill align-bottom btn btn-light" onclick="sndModal(event)"></i>
                </div>
                <div class="modal-body">
                    <label class="form-label px-2">Add Date & Time </label>
                    <input type="text" id="couponSch_publish_date" name="blog_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="create_sch_coupon">Create</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <!-- quill js -->
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <!-- filepond js -->
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        const toolbarOptions1 = [
            [{
                'size': ['small', false, 'large', 'huge']
            }],

            ['bold', 'italic', 'underline'],
        ];
        const toolbarOptions = [
            [{
                'size': ['small', false, 'large', 'huge']
            }],
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }],
            ['bold', 'italic', 'underline'],
            ['link', 'image'],
            [{
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }],
            [{
                'align': []
            }],
        ];
        var quill = new Quill('#coupon_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Coupon Content Mention a concise summary of the coupon.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_coupon').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/coupon/");
        });
    </script>
    <script>
        $('#inlineCheckboxPercentage').on('change', function(e) {
            if ($(this).is(':checked')) {
                $('#inlineCheckboxAmount').prop('checked', false);
                $('#coupon_off_type').val('Percentage');
                $('#coupon_off_type_sign').text('%');
            } else {
                if (!$('#inlineCheckboxAmount').is(':checked')) {
                    $('#coupon_off_type').val('');
                    $('#coupon_off_type_sign').text('');
                }
            }
        });

        $('#inlineCheckboxAmount').on('change', function(e) {
            if ($(this).is(':checked')) {
                $('#inlineCheckboxPercentage').prop('checked', false);
                $('#coupon_off_type').val('Amount');
                $('#coupon_off_type_sign').text('₹');
            } else {
                if (!$('#inlineCheckboxPercentage').is(':checked')) {
                    $('#coupon_off_type').val('');
                    $('#coupon_off_type_sign').text('');
                }
            }
        });


        function generateCouponCode(length) {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            return result;
        }

        $('#inlineCheckboxCouponCodegenerator').on('change', function(e) {
            if ($(this).is(':checked')) {
                const couponCode = generateCouponCode(8);
                $('#coupon_code').val(couponCode);
                const makeSlug = (text) => {
                    return text.split(" ").join("-").toLowerCase();
                }
                $('#coupon_slug').val(makeSlug(couponCode));
            } else {
                $('#coupon_code').val('');
            }

        });
    </script>
    <script>
        $(document).on('keyup', '#coupon_code', function(e) {
            console.log("title action play")
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }

            if ($('#coupon_code').val() !== '') {
                // console.log("slug making phase")
                $('#coupon_code').val(makeEachLetterOfWordCapitalize($(this).val()));
                $('#coupon_slug').val(makeSlug($(this).val()));
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#product_publish_date').flatpickr({
                minDate: "today",
                enableTime: true,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
        $(document).ready(function() {

            $('#couponSch_publish_date').flatpickr({
                minDate: "today",
                enableTime: true,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
        $(document).ready(function() {

            $('#couponAll_publish_date').flatpickr({
                minDate: "today",
                enableTime: true,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        function schDateTime(e) {
            var myModalEl = document.getElementById('previewProductModal')
            var modal = bootstrap.Modal.getInstance(myModalEl)
            modal.hide();
            var dtPreview = new bootstrap.Modal(document.getElementById('SchDateModal'), {
                keyboard: false
            });
            dtPreview.show();
        }

        function sndModal(e) {
            e.preventDefault();
            var dtModal = document.getElementById('SchDateModal');
            var dtPreview = new bootstrap.Modal(dtModal, {
                keyboard: false
            });
            $(dtModal).removeClass('show').removeAttr('style');
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            $(previewProductModal).addClass('show');
            // previewProductModal.toggle();
        }
        $('#SchDateModal').on('hidden.bs.modal', function(e) {
            e.preventDefault();
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            previewProduct.show();
        });

        function openFullPreview(e) {
            var previewProduct = new bootstrap.Modal(document.getElementById('previewProductModal'), {
                keyboard: false,

            });
            previewProduct.show();
        }
    </script>
    <script>
        function addMoreProdSpecification(e) {
            let add_more_field = ` <div class="row mt-2 closestsinglesspecification">
                                        <div class="col-md-11">
                                            <div>
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="" name="termAndCondition[]"
                                                        placeholder="Enter Term's and condition">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_specification(event)">
                                            -</button>
                                        </div>
                                    </div>`;
            $('#prod_spec_dyn').append(add_more_field);
        }

        function delete_specification(e) {
            $(e.target).closest('.closestsinglesspecification').remove();
        }
    </script>
    <script>
        $('.js-example-templating').select2({
            templateResult: formatState,
            templateSelection: formatState
        });

        function formatState(opt) {
            if (!opt.id) {
                return opt.text;
            }

            var optimage = $(opt.element).attr('data-image');
            // console.log(optimage);
            if (!optimage) {
                return opt.text;
            } else {
                var img = $("<img width='16px'>");
                img.attr("src", optimage);
                var $opt = $('<span>' + img.prop('outerHTML') + opt.text + '</span>');
                return $opt;
            }
        };
    </script>
    <script>
        $(document).ready(function() {
            $('#category_id').on('change', function() {
                var selectedCategoryId = $(this).val();
                console.log(selectedCategoryId);
                if (selectedCategoryId) {
                    $.ajax({
                        url: "{{ route('fetch-subcategories') }}",
                        type: 'GET',
                        data: {
                            category_id: selectedCategoryId
                        },
                        success: function(data) {
                            // console.log(data);
                            $('#subcategory_id').empty();
                            $.each(data, function(key, value) {
                                $('#subcategory_id').append('<option value="' + value
                                    .category_id + '" data-image="' + value
                                    .category_thumbnail_url + '">' + value
                                    .category_name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#subcategory_id')
                        .empty();
                }
            });
        });
    </script>
    <script>
        function check_bullets() {
            let input = $('#prod_spec_dyn').find('input');
            let submit_count = 0;
            input.each(function(index, element) {
                if (element.value == "" || element.value == null) {
                    submit_count++;
                }
            });
            if (submit_count == 0) {
                return false
            } else {
                return true
            }
        }
        $(document).on('click', '#submit_coupon', function(e) {
            var validDate = $('#product_publish_date').val();
            // console.log(validDate);
            $('#validity_date_picker').val(validDate);
            // var publishDate = $('#')
            // $('#couponAll_publish_date').val();
            e.preventDefault();
            if ($('#coupon_code').val().trim() == "") {
                Snackbar.show({
                    text: 'Please Enter Coupon Name To Continue',
                    pos: 'bottom-center'
                });
                $('#coupon_code').focus();
            } else if ($('#coupon_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Coupon Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#coupon_slug').focus();
            } else if ($('#coupon_desc').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Coupon Description To Continue',
                    pos: 'bottom-center'
                });
                $('#coupon_desc').focus();
            } else if ($('#discount_type').val() == "") {
                Snackbar.show({
                    text: 'Please Select Coupon Amount Type To Continue',
                    pos: 'bottom-center'
                });
                $('#inlineCheckboxPercentage').focus();
            } else if ($('#discount_value').val() == "") {
                Snackbar.show({
                    text: 'Please Select Coupon Amount Type To Continue',
                    pos: 'bottom-center'
                });
                $('#discount_value').focus();
            } else {
                console.log('all test passed');
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#createCouponForm')[0]);
                formData.append('item_category', 'product');
                $.ajax({
                    type: "post",
                    url: "{{ route('add_coupons_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-coupons?success=added"
                        }
                    }
                });
            }
        });
        // $(document).on('click', '#create_drf_coupon', function(e) {
        //     var validDate = $('#product_publish_date').val();
        //     // console.log(validDate);
        //     $('#validity_date_picker').val(validDate);
        //     e.preventDefault();
        //     if ($('#current_coupon_name').val().trim() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Coupon Name To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#current_coupon_name').focus();
        //     } else if ($('#coupon_slug').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Coupon Slug To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#coupon_slug').focus();
        //     } else {
        //         console.log('all test passed');
        //         $(e.target).text("");
        //         $(e.target).attr('disabled', true)
        //         $(e.target).append(
        //             '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
        //         var formData = new FormData($('#createCouponForm')[0]);
        //         formData.append('coupon_status', 'draft');
        //         $.ajax({
        //             type: "post",
        //             url: "{{ route('add_coupons_post') }}",
        //             data: formData,
        //             processData: false,
        //             contentType: false,
        //             success: function(response) {
        //                 if (response.status == 200) {
        //                     window.location.href = window.location.origin +
        //                         "/admin/manage-coupons?success=added"
        //                 }
        //             }
        //         });
        //     }
        // });
        // $(document).on('click', '#create_sch_coupon', function(e) {
        //     var validDate = $('#product_publish_date').val();
        //     // console.log(validDate);
        //     $('#validity_date_picker').val(validDate);
        //     var publishDate = $('#SchDateModal #couponSch_publish_date').val();
        //     $('#couponAll_publish_date').val(publishDate);
        //     e.preventDefault();
        //     if ($('#current_coupon_name').val().trim() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Coupon Name To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#current_coupon_name').focus();
        //     } else if ($('#coupon_slug').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Coupon Slug To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#coupon_slug').focus();
        //     } else if ($('#current_coupon').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Coupon Description To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#coupon_description').focus();
        //     } else if ($('#coupon_off_type').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Select Coupon Amount Type To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#inlineCheckboxPercentage').focus();
        //     } else if ($('#copuon_off_value').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Select Coupon Amount Type To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#copuon_off_value').focus();
        //     } else if ($('#validity_date_picker').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Select Validity till date To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#validity_date_picker').focus();
        //     } else if (check_bullets()) {
        //         Snackbar.show({
        //             text: 'Please Enter Term and Condition Bullets To Continue',
        //             pos: 'bottom-center'
        //         });
        //     } else if ($('#coupon_code_value').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Coupon Code To Continue',
        //             pos: 'bottom-center'
        //         });
        //     } else if ($('#category_id').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Select Applicable Category To Continue',
        //             pos: 'bottom-center'
        //         });
        //     } else if ($('#page_title').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Page Title To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#page_title').focus();
        //     } else if ($('#meta_keywords').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Meta Keyword To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#meta_keywords').focus();
        //     } else if ($('#meta_description').val() == "") {
        //         Snackbar.show({
        //             text: 'Please Enter Meta Description To Continue',
        //             pos: 'bottom-center'
        //         });
        //         $('#meta_description').focus();
        //     } else {
        //         console.log('all test passed');
        //         $(e.target).text("");
        //         $(e.target).attr('disabled', true)
        //         $(e.target).append(
        //             '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
        //         var formData = new FormData($('#createCouponForm')[0]);
        //         formData.append('coupon_status', 'scheduled');
        //         $.ajax({
        //             type: "post",
        //             url: "{{ route('add_coupons_post') }}",
        //             data: formData,
        //             processData: false,
        //             contentType: false,
        //             success: function(response) {
        //                 if (response.status == 200) {
        //                     window.location.href = window.location.origin +
        //                         "/admin/manage-coupons?success=added"
        //                 }
        //             }
        //         });
        //     }
        // });
    </script>
    <script>
        function updateUsageLimit(actionType){
                if(actionType==="increase") {
                    let currentValue = parseInt($('#usage_limit').val()) || 0;
                    $('#usage_limit').val(currentValue + 1);
                }
                else {
                    let currentValue = parseInt($('#usage_limit').val()) || 0;
                    if (currentValue > 0) {
                        $('#usage_limit').val(currentValue - 1);
                    }
                };
        }
        function updateUsageCount(actionType){
                if(actionType==="increase") {
                    let currentValue = parseInt($('#usage_count').val()) || 0;
                    $('#usage_count').val(currentValue + 1);
                }
                else {
                    let currentValue = parseInt($('#usage_count').val()) || 0;
                    if (currentValue > 0) {
                        $('#usage_count').val(currentValue - 1);
                    }
                };
        }
    </script>
    
@endsection
