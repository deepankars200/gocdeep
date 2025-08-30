@extends('master-layout')
@section('page-content')
    <!-- Plugins css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
    <!-- slik  -->
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <!-- slik theme  -->
    <link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    {{-- jspdf --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <style>
        .select2-results__group {
            cursor: pointer !important;
        }

        @import url(https://fonts.googleapis.com/icon?family=Material+Icons);

        /* @import url("https://fonts.googleapis.com/css?family=Raleway"); */
        /* .color-tamato{
                                                                                                                                                                                                                            color: #ef6a61;
                                                                                                                                                                                                                        } */
        .wrapper {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .image-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .box {
            display: block;
            min-width: 200px;
            height: 240px;
            margin: 10px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 1px 1px 1px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow: hidden;
            /* margin: 10px; */
        }

        .upload-options {
            position: relative;
            height: 40px;
            background-color: #299cdb;
            cursor: pointer;
            overflow: hidden;
            /* text-align: center; */
            transition: background-color ease-in-out 150ms;
        }

        .upload-options input {
            width: 0.1px;
            height: 0.1px;
            opacity: 0;
            overflow: hidden;
            position: absolute;
            z-index: -1;
        }

        .upload-options label span:hover i.material-icons {
            color: lightgray;
        }

        .js--image-preview {
            height: 200px;
            width: 100%;
            position: relative;
            overflow: hidden;
            background-image: url("");
            background-color: white;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .js--image-preview::after {
            content: "photo_size_select_actual";
            font-family: "Material Icons";
            position: relative;
            font-size: 4.5em;
            color: #e6e6e6;
            top: calc(50% - 3rem);
            left: calc(50% - 2.25rem);
            z-index: 0;
        }

        .js--image-preview.js--no-default::after {
            display: none;
        }

        .js--image-preview:nth-child(2) {
            background-image: url("http://bastianandre.at/giphy.gif");
        }

        i.material-icons {
            transition: color 100ms ease-in-out;
            font-size: 2.25em;
            line-height: 55px;
            color: white;
            display: block;
        }

        .drop {
            display: block;
            position: absolute;
            background: rgba(95, 158, 160, 0.2);
            border-radius: 100%;
            transform: scale(0);
        }

        .animate {
            -webkit-animation: ripple 0.4s linear;
            animation: ripple 0.4s linear;
        }

        @-webkit-keyframes ripple {
            100% {
                opacity: 0;
                transform: scale(2.5);
            }
        }

        @keyframes ripple {
            100% {
                opacity: 0;
                transform: scale(2.5);
            }
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Create Simple Product</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_product') }}">Manage Product</a>
                                </li>
                                <li class="breadcrumb-item active">Add Product</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->


            <form action="{{ route('add_simple_product_post') }}" method="POST" id="createCategoryForm"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="col-md-12 mb-3">
                                    <div>
                                        {{-- <form action="{{ route('clone_data') }}" method="post"> --}}
                                        <label for="choices-publish-visibility-input" class="form-label">Clone
                                            Product</label>
                                        <select class="form-select js-example-basic-single" id="clone"
                                            name="clone_name">
                                            <option value="0" id="clone1" selected>Select</option>
                                            @php
                                                $get_all_product = get_all_simple_product();
                                                // dd($get_all_product);
                                            @endphp
                                            @forelse ($get_all_product as $prod)
                                                <option value="{{ $prod->product_id }}">{{ $prod->prod_name }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                        {{-- <div hidden>
                                                <button id="clone_data" type="submit"></button>
                                            </div> --}}
            </form>
        </div>
    </div>
    </div>
    </div>
    <div class=" text-center">
        <div class="signin-other-title">
            <h5 class="fs-13 title" style="background: #F3F3F9">Or Fill The Details Manually</h5>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="product_name">Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control text-capitalize" id="product_name" value=""
                    name="product_name" placeholder="Enter product">
                {{-- @php echo(isset($data) && ($data->product_name) ? $data->product_name : "" )  @endphp --}}

            </div>
            <div class="mb-3">
                <label for="basic-url" class="form-label">Product Slug <span class="text-danger">*</span></label>
                <div class="input-group" id="slug_data">
                    <span class="input-group-text" id="slug"></span>
                    <input type="text" class="form-control text-lowercase" id="product_slug"
                        onkeypress="checkSlugValidation(event)" onpaste="validatePaste(eventx)" name="product_slug"
                        aria-describedby="basic-addon3">
                </div>
            </div>
            {{-- <div class="mb-3">
                <label class="form-label" for="meta-description-input">Bullet Points <span
                        class="text-danger">*</span></label>
                <div id="bullet_point_dyn">
                    <input type="text" class="form-control text-capitalize" value="" name="bullets_name[]"
                        placeholder="Enter bullets">
                </div>
                <span class="float-end text-info fs-10 mt-1 c-pointer" onclick="addMoreBullets(event)">Add More</span>
            </div> --}}
            {{-- New Quil Bullets Editor Start --}}
            <div class="mb-3">
                <label>Bullet Points <span class="text-danger">*</span></label>
                <div id="bullet_point_dyn">
                    <div class="snow-editor" id="bullets_name" style="height: 50px;">
                    </div>
                    <input type="hidden" name="bullets_name[]" id="current_bullets_name">
                </div>
                <span class="float-end text-info fs-10 mt-1 c-pointer" onclick="addMoreBullets(event)">Add More</span>
            </div>

            {{-- New Quil Bullets Editor End --}}
            <div class="mb-3">
                <label>Product Description <span class="text-danger">*</span></label>

                <div class="snow-editor" id="product_description" style="height: 200px;">

                </div>
                <input type="hidden" name="product_description" id="current_product">
            </div>
            <div class="mb-3">
                <div class="row">

                    <div class="col-md-12 mb-3">
                        <div>
                            <label for="choices-publish-visibility-input" class="form-label">Product
                                Safety Information</label>
                            <select class="form-select js-example-basic-single" id="safety_id" name="safety_id">
                                <option value="0" selected>Select</option>
                                @php
                                    $get_all_publish_safety = get_all_publish_safety();
                                @endphp
                                @forelse ($get_all_publish_safety as $safetys)
                                    <option value="{{ $safetys->safety_id }}">
                                        {{ $safetys->safety_name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="mt-3 mb-3" id="safyty_read">
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div>
                            <label for="choices-publish-visibility-input" class="form-label">Brand
                                <span class="text-danger">*</span></label>
                            <select class="form-select js-example-templating" id="brand_id" name="brand_id">
                                <option value="0" selected>Select</option>
                                @php
                                    $get_all_publish_brand = get_all_publish_brand();
                                @endphp
                                @forelse ($get_all_publish_brand as $brands)
                                    <option value="{{ $brands->brand_id }}"
                                        data-image="{{ asset('assets/brand_image_thumbnails') . '/' . $brands->brand_thumbnail }}">
                                        {{ $brands->brand_name }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div>
                            <label for="choices-publish-status-input" class="form-label">Category
                                <span class="text-danger">*</span></label>

                            <select class="form-select js-example-templating" id="category_id" name="category_id[]"
                                multiple>
                                @php
                                    $get_all_publish_category = get_all_publish_category();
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
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            <label for="choices-publish-visibility-input" class="form-label">Intervention
                                <span class="text-danger">*</span></label>
                            <select class="js-example-templating" name="intervention_id[]" id="intervention_id"
                                multiple="multiple">
                                @php
                                    $get_all_publish_intervention = get_all_publish_intervention();
                                @endphp
                                @forelse ($get_all_publish_intervention as $interventions)
                                    <option value="{{ $interventions->intervention_id }}"
                                        data-image="{{ asset('assets/intervention_image_thumbnails') . '/' . $interventions->intervention_thumbnail }}">
                                        {{ $interventions->intervention_name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div>
                            <label for="choices-publish-status-input" class="form-label">Badge <span
                                    class="text-danger">*</span></label>

                            <select class="js-example-templating" name="badge_id[]" id="badge_id" multiple="multiple">
                                @php
                                    $get_all_publish_badge = get_all_publish_badge();
                                @endphp
                                @forelse ($get_all_publish_badge as $badges)
                                    <option value="{{ $badges->badge_id }}"
                                        data-image="{{ asset('assets/badge_image_thumbnails') . '/' . $badges->badge_thumbnail }}">
                                        {{ $badges->badge_name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- end card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Product Specification</h5>
        </div>
        <div class="card-body">
            <div id="prod_spec_dyn">
                <div class="row">
                    <div class="col-md-4">
                        <div>
                            <label class="form-label" for="meta-description-input">Specifications
                                <span class="text-danger">*</span></label>
                            <div>
                                <input type="text" class="form-control text-capitalize" value=""
                                    name="prod_specificaiton[]" placeholder="Specification Name">
                            </div>
                        </div>

                    </div>
                    <div class="col-md-8">
                        <div class="">
                            <label class="form-label" for="meta-description-input">Description <span
                                    class="text-danger">*</span></label>
                            <div>
                                <input type="text" class="form-control text-capitalize" value=""
                                    name="prod_specificaiton_desc[]" placeholder="Specification Description">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <span class="float-end text-info fs-10 mt-1 c-pointer" onclick="addMoreProdSpecification(event)">Add
                More</span>
        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Product Additional Information</h5>
        </div>
        <div class="card-body">
            <div id="prod_add_info_dyn">
                <div class="row">
                    <div class="col-md-4">
                        <div>
                            <label class="form-label" for="meta-description-input">Additional
                                Information
                                <span class="text-danger">*</span></label>
                            <div>
                                <input type="text" class="form-control text-capitalize" value=""
                                    name="prod_add_info[]" placeholder="Additional Information Name">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div>
                            <label class="form-label" for="meta-description-input">Description <span
                                    class="text-danger">*</span></label>
                            <div>
                                <input type="text" class="form-control text-capitalize" value=""
                                    name="prod_add_info_desc[]" placeholder="Additional Information Description">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <span class="float-end text-info fs-10 mt-1 c-pointer" onclick="addMoreProdAdditionalInformation(event)">Add
                More</span>
        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Product Gallery</h5>
        </div>
        <div class="card-body">
            <div>
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="fs-14">Product Image <span class="text-danger">*</span></h5>
                        <p class="text-muted mb-0">Include a product image.</p>
                    </div>
                    <div>
                        <input type="file" name="file[]" accept="image/*" id="attachment"
                            style="visibility: hidden; position: absolute;" multiple />
                        <button type="button" class="btn btn-info w-lg" id="show_browse_div">Upload</button>
                    </div>
                </div>
                <div class="row d-none mt-1" id="browse_div">
                    <div class="col-md-3 text-center fw-semibold">(Main)</div>
                    <div class="col-md-3"></div>
                    <div class="col-md-3"></div>
                    <div class="col-md-3"></div>
                    <div class="col-md-3 target">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,0)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,0)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target ">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,1)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,1)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,2)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,2)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,3)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,3)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target ">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,4)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,4)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,5)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,5)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,6)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,6)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 target">
                        <div class="box" data-should-remove="false">
                            <div class="js--image-preview"></div>
                            <div class="upload-options d-flex justify-content-between">
                                <label class="d-none">
                                    <input type="file" class="image-upload" name="product_image[]" accept="image/*"
                                        onchange="addImage(event,7)" />
                                </label>
                                <button type="button" class="btn btn-info move prev"><i
                                        class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info" onclick="triggerInput(event,7)"><i
                                        class=" ri-add-line align-middle fs-15"></i></button>
                                <button type="button" class="btn btn-info move next"><i
                                        class=" ri-arrow-right-line align-middle fs-15"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <input type="file" class="filepond filepond-input-multiple" name="product_image[]"
                                        id="product_image" data-allow-reorder="true" data-max-file-size="3MB" multiple
                                        data-max-files="10"> --}}
            </div>
        </div>
    </div>
    <!-- end card -->
    {{-- publish field --}}
    <div class="card" hidden>
        <div class="card-header">
            <h5 class="card-title mb-0">Publish</h5>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-4">
                    <div>
                        <label for="choices-publish-visibility-input" class="form-label">Visibility
                            <span class="text-danger">*</span></label>
                        <select class="form-select" id="product_visibility" name="product_visibility" data-choices
                            data-choices-search-false>
                            <option value="Yes" selected>Public</option>
                            <option value="No">Hidden</option>
                        </select>
                    </div>

                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="choices-publish-status-input" class="form-label">Status <span
                                class="text-danger">*</span></label>

                        <select class="form-select" id="product_status" name="product_status" data-choices
                            data-choices-search-false>
                            <option value="Published" selected>Published</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>

                </div>
                <div class="col-md-4">
                    <div>
                        <label for="datepicker-publish-input" class="form-label">Publish Date &
                            Time <span class="text-danger">*</span></label>
                        <input type="text" id="product_publish_date" name="product_publish_date" class="form-control"
                            placeholder="Enter publish date"
                            value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                            data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                        <input type="text" class="form-control d-none" id="parent_date_picker"
                            value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>

                    </div>

                </div>
            </div>


        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" data-bs-toggle="tab" href="#addproduct-pricing-info" role="tab"
                        aria-selected="false" tabindex="-1">
                        Pricing
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#addproduct-dimensions" role="tab"
                        aria-selected="true">
                        Product Dimensions
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#addproduct-dishipping_dimension" role="tab"
                        aria-selected="true">
                        Shipping Dimensions
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#addproduct-inventory" role="tab"
                        aria-selected="true">
                         Identifiers & Return Rules 
                    </a>
                </li>
                {{-- <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#addproduct-others" role="tab"
                        aria-selected="true">
                        Others
                    </a>
                </li> --}}
            </ul>
        </div>
        <!-- end card header -->
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane active show" id="addproduct-pricing-info" role="tabpanel">
                    <div class="row mb-0 pb-0">
                        <div class="col-lg-6 col-sm-6">
                            <div>
                                <label class="form-label" for="stocks-input">M.R.P <i
                                        class="ri-information-line align-middle fs-12" data-bs-toggle="tooltip"
                                        title="MRP Details"></i></label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="product-discount-addon">₹</span>
                                    <input type="number" class="form-control" id="product_mrp" name="product_mrp"
                                        placeholder="Enter M.R.P" aria-label="discount"
                                        aria-describedby="product-discount-addon">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div>
                                <label class="form-label" for="product-price-input">Our Price <i
                                        class="ri-information-line align-middle fs-12" data-bs-toggle="tooltip"
                                        title="Our Price Details"></i></label>
                                <div class="input-group has-validation mb-3">
                                    <span class="input-group-text" id="product-price-addon">₹</span>
                                    <input type="number" class="form-control" id="our_price" name="our_price"
                                        placeholder="Enter price" aria-label="Price"
                                        aria-describedby="product-price-addon">
                                </div>

                            </div>
                            {{-- <span class="float-end text-info fs-10 c-pointer" style="margin-top: -9px"
                                onclick="openPutOnSale(event)" id="put_on_sale">Put on Sale</span> --}}
                        </div>
                        {{-- <div class="col-lg-6 col-sm-6 d-none schedule_sale">
                            <div class="mb-3">
                                <label class="form-label" for="product-discount-input">Sale Price <i
                                        class="ri-information-line align-middle fs-12" data-bs-toggle="tooltip"
                                        title="Sale Price Details"></i></label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="product-discount-addon">₹</span>
                                    <input type="number" class="form-control" id="sale_price" name="sale_price"
                                        placeholder="Enter discount" aria-label="discount"
                                        aria-describedby="product-discount-addon">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-none schedule_sale">
                            <div class="mb-3">
                                <label class="form-label" for="orders-input">Sale Start Date</label>
                                <input type="text" id="sale_start_date" name="sale_start_date" class="form-control"
                                    placeholder="DD MMM YYYY" data-provider="flatpickr" data-date-format="d M Y">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-none schedule_sale">
                            <div class="mb-3">
                                <label class="form-label" for="orders-input">Sale End Date</label>
                                <input type="text" id="sale_end_date" name="sale_end_date" class="form-control"
                                    placeholder="DD MMM YYYY" data-provider="flatpickr" data-date-format="d M Y">
                            </div>
                        </div>
                        <!-- end col --> --}}
                    </div>

                    <!-- end row -->
                </div>
                <!-- end tab-pane -->
                <div class="tab-pane" id="addproduct-dimensions" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Product
                                    Weight</label>
                                <input type="number" class="form-control" placeholder="Enter Weight"
                                    name="product_weight" id="product_weight">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Product Weight
                                    Unit</label>
                                <select class="form-select" id="product_weight_unit" name="product_weight_unit">
                                    <option value="mg">Milligram</option>
                                    <option value="gm">Gram</option>
                                    <option value="kg">Kilogram</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Length</label>
                                <input type="number" class="form-control" placeholder="Enter Length"
                                    id="product_length" name="product_length">
                            </div>
                        </div>
                        <div class="col-lg-1">
                            <div class="mb-3 text-center">
                                <label class="form-label text-white" for="meta-title-input">.</label>
                                <p class="mt-2 ms-1 text-muted">X</p>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Width</label>
                                <input type="number" class="form-control" placeholder="Enter Width" id="product_width"
                                    name="product_width">
                            </div>
                        </div>
                        <div class="col-lg-1">
                            <div class="mb-3 text-center">
                                <label class="form-label text-white" for="meta-title-input">.</label>
                                <p class="mt-2 ms-1 text-muted">X</p>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Height</label>
                                <input type="number" class="form-control" placeholder="Enter Height"
                                    id="product_height" name="product_height">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Unit</label>
                                <select class="form-select" id="product_dimension_unit" name="product_dimension_unit">
                                    <option value="mm">Millimeter</option>
                                    <option value="cms" selected>Centimeter</option>
                                    <option value="inch">Inch</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end tab pane -->
                <div class="tab-pane" id="addproduct-dishipping_dimension" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Shipping
                                    Weight</label>
                                <input type="number" class="form-control" placeholder="Enter Weight"
                                    name="shipping_weight" id="shipping_weight">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Shipping Weight
                                    Unit</label>
                                <select class="form-select" id="shipping_weight_unit" name="shipping_weight_unit">
                                    <option value="mg">Milligram</option>
                                    <option value="gm">Gram</option>
                                    <option value="kg">Kilogram</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Length</label>
                                <input type="number" class="form-control" placeholder="Enter Length"
                                    id="shipping_length" name="shipping_length">
                            </div>
                        </div>
                        <div class="col-lg-1">
                            <div class="mb-3 text-center">
                                <label class="form-label text-white" for="meta-title-input">.</label>
                                <p class="mt-2 ms-1 text-muted">X</p>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Width</label>
                                <input type="number" class="form-control" placeholder="Enter Width" id="shipping_width"
                                    name="shipping_width">
                            </div>
                        </div>
                        <div class="col-lg-1">
                            <div class="mb-3 text-center">
                                <label class="form-label text-white" for="meta-title-input">.</label>
                                <p class="mt-2 ms-1 text-muted">X</p>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Height</label>
                                <input type="number" class="form-control" placeholder="Enter Height"
                                    id="shipping_height" name="shipping_height">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Unit</label>
                                <select class="form-select" id="shipping_dimension_unit" name="shipping_dimension_unit">
                                    <option value="mm">Millimeter</option>
                                    <option value="cms" selected>Centimeter</option>
                                    <option value="inch">Inch</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end tab pane -->
                <div class="tab-pane" id="addproduct-inventory" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="sku_code">SKU Code <span class="text-danger">*
                                    </span></label>
                                <input type="text" class="form-control" placeholder="Enter SKU Code" id="sku_code"
                                    name="sku_code">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">EAN Code</label>
                                <input type="text" class="form-control" placeholder="Enter EAN Code" id="ean_code"
                                    name="ean_code">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="meta-title-input">HSN/SAC</label>
                                    <span class="float-end text-info fs-10 mt-1 c-pointer"
                                        onclick="openHSCSACForm(event)">Add New</span>

                                </div>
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
                                {{-- <input type="number" class="form-control"
                                                        placeholder="Enter HSN/SAC" id="hsn_sac_code"
                                                        name="hsn_sac_code"> --}}
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">GTIN</label>
                                <input type="test" class="form-control" placeholder="Enter GTIN" id="gtin_code"
                                    name="gtin_code">
                            </div>
                        </div>
                        {{--  --}}
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label for="labelInput" class="form-label">Returnable/Replaceable ?<span
                                        class="text-danger">&nbsp;*</span></label>
                                <div class="btn-group btn-group-sm d-flex flex-row-reverse" role="group"
                                    aria-label="Horizontal radio toggle button group">
                                    <input type="radio" class="btn-check " name="return_replace" id="vbtn-radio1"
                                        value="None">
                                    <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                        for="vbtn-radio1">None</label>
                                    <input type="radio" class="btn-check " name="return_replace" id="vbtn-radio2"
                                        value="Replaceable">
                                    <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                        for="vbtn-radio2">Replaceable</label>
                                    <input type="radio" class="btn-check " name="return_replace" id="vbtn-radio3"
                                        checked value="Returnable">
                                    <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                        for="vbtn-radio3">Returnable</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{-- <div class="form-group text-center mb-2">
                                    <label for="labelInput" class="form-label">Select Job
                                        Priority<span class="text-danger">&nbsp;*</span></label>

                                </div> --}}
                            <div class="mb-3">
                                <label class="form-label" for="meta-title-input">Returnable/Replaceable TimeLine </label>
                                <div class="form-icon position-relative">
                                    {{-- <button type="button" class="minus">–</button> --}}
                                    <input type="text" placeholder="in Days" name="rr_timeline"
                                        onpaste="return false;" id="rr_timeline" value="7"
                                        onkeypress="validate_mo(event)" class="form-control form-control-icon ps-2"
                                        aria-describedby="validationTooltipUsernamePrepend">
                                    {{-- <i class="text-muted fs-12 position-absolute top-50 start-87 translate-middle">In
                                            days</i> --}}
                                    {{-- <button type="button" class="plus">+</button> --}}
                                </div>
                            </div>
                            {{--  --}}
                            {{-- <div class="form-icon position-relative">
                                    <input type="text" placeholder="" name="expiry" onpaste="return false;" id="expiry" onkeypress="validate_mo(event)" class="form-control form-control-icon ps-2" aria-describedby="validationTooltipUsernamePrepend">
                                    <i class="text-muted fs-12 position-absolute top-50 start-87 translate-middle">In
                                        days</i>
                                </div> --}}
                            {{--  --}}
                        </div>
                        {{--  --}}
                    </div>
                </div>
                <!-- end tab pane -->
                {{-- <div class="tab-pane" id="addproduct-others" role="tabpanel">
                    <div class="row mb-2">
                        <div class="col-lg-4">
                            <label for="websiteUrl" class="form-label">1. Maximum quantity per
                                order<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-8">
                            <input type="number" class="form-control" placeholder="Enter Quantity" id="max_qty_order"
                                name="max_qty_order">
                        </div>
                    </div>
                    <div class="row mb-2">
                                            <div class="col-lg-4">
                                                <label for="websiteUrl" class="form-label">2. Message on this
                                                    product?<span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-lg-8">
                                                <div class="btn-group btn-group add-group d-flex " role="group"
                                                    aria-label="Horizontal radio toggle button group">
                                                    <input type="radio" class="btn-check add-check"
                                                        name="is_gift_message" id="option1" value="Yes">
                                                    <label class="j_priority btn btn-outline-primary"
                                                        style="border-radius:0" for="option1">Yes</label>
                                                    <input type="radio" class="btn-check " name="is_gift_message"
                                                        id="option2" value="No">
                                                    <label class="j_priority btn btn-outline-primary"
                                                        style="border-radius:0" for="option2">No</label>

                                                </div>
                                            </div>
                                        </div>
                    <div class="row mb-2">
                        <div class="col-lg-4">
                            <label for="websiteUrl" class="form-label">2. Gift wrap for this
                                product?<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-8">
                            <div class="btn-group btn-group add-group d-flex " role="group"
                                aria-label="Horizontal radio toggle button group">
                                <input type="radio" class="btn-check add-check" name="is_gift_wrap" id="option3"
                                    value="Yes">
                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                    for="option3">Yes</label>
                                <input type="radio" class="btn-check " name="is_gift_wrap" id="option4"
                                    value="No">
                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                    for="option4">No</label>

                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-lg-4">
                            <label for="websiteUrl" class="form-label">3. Allowed product
                                customization?<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-8">
                            <div class="btn-group btn-group add-group d-flex " role="group"
                                aria-label="Horizontal radio toggle button group">
                                <input type="radio" class="btn-check add-check" name="is_customization" id="option5"
                                    value="Yes">
                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                    for="option5">Yes</label>
                                <input type="radio" class="btn-check " name="is_customization" id="option6"
                                    value="No">
                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                    for="option6">No</label>

                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-lg-4">
                            <label for="websiteUrl" class="form-label">4. Return allowed to this
                                product?<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-8">
                            <div class="btn-group btn-group add-group d-flex " role="group"
                                aria-label="Horizontal radio toggle button group">
                                <input type="radio" class="btn-check add-check" name="is_return_allowed"
                                    id="option7" value="Yes">
                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                    for="option7">Yes</label>
                                <input type="radio" class="btn-check " name="is_return_allowed" id="option8"
                                    value="No">
                                <label class="j_priority btn btn-outline-primary" style="border-radius:0"
                                    for="option8">No</label>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <!-- end tab pane -->
            </div>
            <!-- end tab content -->
        </div>
        <!-- end card body -->
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Up-Selling</h5>
            <span class="float-end text-info fs-10 c-pointer" style="margin-top: -9px" id="upSelling_switch">
                <div class="form-check form-switch form-switch-right form-switch-md">
                    <input class="form-check-input code-switcher" type="checkbox"
                        id="upSellingSectionBtn gutters-showcode">
                </div>
            </span>
        </div>
        <div class="card-body d-none" id="upSellingSection">
            <div class="row">
                <div class="col-lg-12">
                    <label for="choices-publish-visibility-input" class="form-label">Clone Product</label>
                    <select class="form-select js-example-basic-multiple" id="clonee" name="upselling_select1[]"
                        multiple>
                        @php
                            $get_all_product = get_all_simple_product();
                        @endphp
                        @forelse ($get_all_product as $prod)
                            <option value="{{ $prod->product_id }}">{{ $prod->prod_name }} (SKU: {{ $prod->sku_code }})
                            </option>
                        @empty
                            <option disabled>No products available</option>
                        @endforelse
                    </select>
                </div>
            </div>
        </div>
    </div>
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
                        <input type="text" class="form-control text-capitalize" placeholder="Enter meta title"
                            id="page_title" name="page_title">
                    </div>
                </div>
                <!-- end col -->

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label" for="meta-keywords-input">Meta
                            Keywords <span class="text-danger">*</span></label>
                        <select class="form-control js-example-basic-multiple1" name="meta_keywords[]" id="meta_keywords"
                            multiple placeholder="Enter tags" type="text">

                        </select>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <div>
                <label class="form-label" for="meta-description-input">Meta
                    Description <span class="text-danger">*</span></label>
                <textarea class="form-control" id="meta_description" name="meta_description" placeholder="Enter meta description"
                    rows="3"></textarea>
            </div>
        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
    <div class="card ">
        <div class="d-flex justify-content-between">
            <div class="mt-4 mb-4 ms-3">
                <a class="btn btn-outline-danger waves-effect waves-light"
                    href="{{ route('manage_product') }}">Cancel</a>
            </div>
            <div class="mt-4 mb-4">
                <a class="btn btn-outline-secondary waves-effect waves-light me-2"
                    href="{{ route('add_simple_product') }}">Clear Form</a>
                {{-- <button type="submit" class="btn btn-info w-lg me-3" id="create_product">Create
                                        Product</button> --}}
                <button type="submit" class="btn btn-info w-lg me-3" id="create_draft">Create
                    Draft</button>
                <button type="button" class="btn btn-info w-lg me-3" onclick="openFullPreview(event)"
                    id="preview_product">Preview & Proceed
                </button>
                {{-- <button type="submit" class="btn btn-info w-lg me-3">Create
                                            Product</button> --}}
            </div>
        </div>
    </div>
    </div>
    <!-- end col -->
    <div class="col-lg-3">
        <p class="text-muted mt-3 mb-3">
            Please read the instructions carefully.
        </p>
        <p class="text-muted mb-2">
            <b>Product Definition:</b><br>
            Begin by clearly defining the proposed product. Specify the types of products that should fall
            under this product, ensuring clarity and consistency. This step is crucial for maintaining a
            well-organized and user-friendly platform.
        </p>
        <p class="text-muted mb-2">
            <b>Product Categorization:</b><br>
            Please review your current product listings and identify those that belong to the newly proposed
            product. Ensure that each product is appropriately tagged and categorized. If any new products
            are being added to accommodate the product, provide detailed information, including product
            names, descriptions, prices, and images.
        </p>
        <p class="text-muted mb-2">
            <b>Attributes and Filters:</b><br>
            Consider the specific attributes and filters that will enhance the search and browsing
            experience for customers within the new product. This could include size, color, brand, or any
            other relevant specifications. Providing this information ensures that customers can easily find
            and compare products within the product.
        </p>
        <p class="text-muted mb-2">
            <b>Testing and Feedback:</b><br>
            Before the product goes live, we encourage you to thoroughly test the functionality and
            appearance of your products within the new product. Additionally, feel free to provide any
            feedback or suggestions based on your experience. Your insights are valuable in ensuring a
            smooth and successful integration.
        </p>
    </div>
    <!-- end col -->
    </div>
    <!-- end row -->
    </form>
    </div>
    <!-- container-fluid -->
    </div>
    <!-- Add Role Modal -->
    <div class="modal fade" id="createHSNSAC" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">

                    <form action="{{ route('add_hsn_sac_post') }}" method="POST" id="createhsn_sacForm"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="hsn_sac_code">HSN/SAC Code <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control " id="hsn_sac_code"
                                                onkeypress="validate_mo(event)" maxlength="10" value=""
                                                name="hsn_sac_code" placeholder="Enter HSN/SAC">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="hsn_sac_tax">HSN/SAC Tax % <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " id="hsn_sac_tax"
                                                    onkeypress="validate_mo(event)" maxlength="2" value=""
                                                    name="hsn_sac_tax" placeholder="Enter HSN/SAC Tax">
                                                <span class="input-group-text" id="basic-addon2">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label>HSN/SAC Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="hsn_sac_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="hsn_sac_description" id="current_hsn_sac">
                                </div>
                            </div>
                        </div>
                        <div class="card d-none">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-4">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="hsn_sac_visibility" name="hsn_sac_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" selected>Public</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="hsn_sac_status" name="hsn_sac_status"
                                                data-choices data-choices-search-false>
                                                <option value="Published" selected>Published</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="hsn_sac_publish_date" name="hsn_sac_publish_date"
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
                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="create_hsn_sac">Create
                            HSN/SAC</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Add Role Modal -->
    <div class="modal fade" id="previewProductModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header justify-content-end">
                    <button type="button" class="btn w-sm btn-info mx-2" id="downloadPreview">Download</button>
                    {{-- <i class="fa-light fa-download btn btn-light" id="downloadPreview"></i> --}}
                    <button type="button" class="btn w-sm btn-info mx-2" onclick="schDateTime(event)">Scheduled</button>
                    <button type="button" class="btn w-sm btn-info mx-2" id="create_product">Publish</button>
                    <i class="ri-pencil-fill align-bottom btn btn-light" id="firstModelcancel(event)"
                        data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body" id="previewProduct">
                    <div class="container-fluid">
                        <div class="row">
                            <div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md">
                                                <div class="row align-items-center g-3">
                                                    <div class="col-md">
                                                        <div class="prod">
                                                            <h4 class="fw-bold product_name">Product name</h4>
                                                            <div class="slug">product slug</div>
                                                            <div class="hstack gap-3 flex-wrap">
                                                                <div>Old Price : <span class="fw-medium old-price"
                                                                        id="old-price"></span>
                                                                </div>
                                                                <div class="vr"></div>
                                                                <div style="padding-bottom: 5px;">New Price: <span
                                                                        class="fw-medium new-price" id="new-price"></span>
                                                                </div>
                                                                <div class="vr"></div>
                                                                <div>Brand Name: <div
                                                                        class="badge rounded-pill bg-info fs-12 brand-text">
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
                                {{-- image div start --}}
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase ">Images</h6>
                                            <div class="d-flex justify-content-around flex-wrap" id="Images-nav">
                                                No image Added
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- image div end --}}
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Bullets</h6>
                                            <ul id="product-inner-page-list"></ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Description</h6>
                                            <p id="desc"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Product Safety Information</h6>
                                            <p id="prod-safety-info"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Brand
                                            </h6>
                                            <div class="d-flex flex-wrap gap-2 fs-16" id="brand-product-card">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Category
                                            </h6>
                                            <div class="d-flex flex-wrap gap-2 fs-16" id="cat-product-card">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Intervention
                                            </h6>
                                            <div class="d-flex flex-wrap gap-2 fs-16" id="interv-product-card">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Badge
                                            </h6>
                                            <div class="d-flex flex-wrap gap-2 fs-16" id="badge-product-card">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Product Specification</h6>
                                            <p id="product-spec"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Product Additional Information
                                            </h6>
                                            <p id="product-add-info"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body d-flex">
                                        <div class="text-muted flex-grow-1">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Publish
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Visibility
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="pVisi"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Status
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="pStatus"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Publish
                                                        Date & Time :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="publishDT"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Last
                                                        Edited :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="publishDT"></p>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- new start  --}}
                                        <div class="vl" style="margin-right:4rem;"></div>
                                        <div class="text-muted flex-grow-1">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Pricing
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">M.R.P
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="old-price"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Our
                                                        Price :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="new-price"></p>
                                                </div>
                                            </div>
                                            {{-- <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Sale
                                                        Price :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="sales_price"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Sale
                                                        Start Date :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="start-date"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Sale
                                                        End Date :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="end-date"></p>
                                                </div>
                                            </div> --}}
                                        </div>
                                        {{-- new end --}}
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body d-flex">
                                        <div class="text-muted flex-grow-1">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Product Dimension
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Product
                                                        Weight :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="prod-weight"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Product
                                                        Weight
                                                        Unit :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="prod-weight-unit"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Length
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="prod-length"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Width
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="prod-width"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Height
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="prod-height"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Unit
                                                        :</span>
                                                </div>
                                                <div class="col-lg-4">
                                                    <p class="mt-2" id="pd-unit"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="vl mx-4"></div>
                                        <div class="text-muted flex-grow-1">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Shipping Dimension
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Shipping
                                                        Weight :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="shp-weight"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">Shipping
                                                        Weight
                                                        Unit :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="shp-weight-unit"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Length
                                                        :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="shp-length"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Width
                                                        :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="shp-width"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Height
                                                        :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="shp-height"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Unit
                                                        :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="shp-unit"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body d-flex">
                                        <div class="text-muted flex-grow-1">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Inventory
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">SKU
                                                        Code :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="sku-code"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">EAN
                                                        Code :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="ean-code"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span
                                                        class="d-block col-fade primary-font font-600 fs-14 py-2">HSN/SAC
                                                        :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="hsn-sac"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">GTIN
                                                        :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="gtin-code"></p>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="vl mx-4"></div> --}}
                                        {{-- <div class="text-muted flex-grow-1 ml-auto">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Other
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">1.
                                                        Maximum quantity per
                                                        order :</span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="max_qty_order"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">2.
                                                        Message on this
                                                        product? </span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2"id="prod_message"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">3.
                                                        Gift wrap for this
                                                        product? </span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2" id="wrap"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">4.
                                                        Allowed product
                                                        customization? </span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2"id="customization"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">5.
                                                        Return allowed to this
                                                        product? </span>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="mt-2"id="return"></p>
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-muted">
                                            <h6 class="mb-3 fw-semibold text-uppercase">Meta Data
                                            </h6>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Page
                                                        Title :</span>
                                                </div>
                                                <div class="col-lg-9">
                                                    <p class="mt-2" id="pTitle"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Meta
                                                        Keyword :</span>
                                                </div>
                                                <div class="col-lg-9">
                                                    <p class="mt-2" id="mkey"></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <span class="d-block col-fade primary-font font-600 fs-14 py-2">Meta
                                                        Description :</span>
                                                </div>
                                                <div class="col-lg-9">
                                                    <p class="mt-2" id="mDesc"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-center" id="Images-nav">
                                            No image Added
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>

                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <i class="ri-pencil-fill align-bottom btn btn-light" id="firstModelcancel(event)"
                        data-bs-dismiss="modal"></i>
                    <button type="button" class="btn w-sm btn-info" id="create_product">Publish</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Preview Modals -->
    {{-- download modals start --}}
    <div id="downloadModals" class="d-none">
        <div style="width: 100%; margin: 0 auto; padding: 20px;">
            <h1 style="font-size: 24px; font-weight: bold;" id="DproductName"></h1>
            <p style="font-size: 10px; font-weight: bold;" id="DproductSlug"></p>
            <table style="width: 100%;  border-collapse: collapse; margin-bottom: 20px;">
                <tr>
                    <th style="padding: 5px;">Old Price:</th>
                    <th style="padding: 5px;" id="DproductOldPrice">₹ Not Applied</th>
                    <th style="padding: 5px;">New Price:</th>
                    <th style="padding: 5px;" id="DproductNewPrice">₹ Not Applied</th>
                    <th style="padding: 5px;">Brand Name:</th>
                    <th style="padding: 5px;" id="DproductBrandName">Not Applied</th>
                </tr>
            </table>
            <h6 style="font-size: 16px; font-weight: bold;">Bullets</h6>
            <ul id="product-inner-page-list"></ul>
            <h6 style="font-size: 16px; font-weight: bold; margin-top:5px;">Description</h6>
            <p id="desc" style="width: 80%; padding:10px;"></p>
            <h6 style="font-size: 16px; font-weight: bold; margin-top:5px;">Product Safety Information</h6>
            <p id="prod-safety-info"></p>

        </div>
    </div>
    {{-- download modals end --}}
    {{-- 2nd modal date --}}
    <div class="modal fade" id="SchDateModal" data-bs-focus="false" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                {{-- <div class="justify-content-center">Add Date & Time </div> --}}
                <div class="modal-header justify-content-end">
                    <i class="ri-pencil-fill align-bottom btn btn-light" onclick="sndModal(event)"></i>
                </div>
                <div class="modal-body">
                    <label class="form-label px-2">Add Date & Time </label>
                    <input type="text" id="product_publish_date" name="product_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="create_sch">Create</button>
                </div>
            </div>
        </div>
    </div>
    {{-- 2nd modal date --}}
@endsection
@section('script')
    <!-- quill js -->
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <!-- filepond js -->
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/select2.init.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
    <script>
        var quill = new Quill('#hsn_sac_description', {
            theme: 'snow',
            placeholder: 'Enter HSN/SAC description Mention a concise summary of the HSN/SAC.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_hsn_sac').val(justHtml);
        });
        $(document).on('keyup', '#product_name', function(e) {
            if ($('#product_name').val() !== '') {
                $('#product_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                // $('#product_slug').val(makeSlug($(this).val()))
                let slug = makeSlug($(this).val());
                $.ajax({
                    type: "GET",
                    url: "{{ route('check_product_slug') }}",
                    data: {
                        slug:slug
                    },
                    success: function (response) {
                        if (response.exists) {
                            slug += '-' + Math.random().toString(36).substring(7);
                        }
                        $('#product_slug').val(slug);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
        const makeEachLetterOfWordCapitalize = (text) => {
            return text.split(" ").map(part => {
                if (part.length > 0)
                    return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
            }).join(" ");
        }
        const makeSlug = (text) => {
            let filterSlash = text.split("/").join("-").toLowerCase()
            return filterSlash.split(" ").join("-").toLowerCase()
        }
        $(document).ready(function() {
            $('#product_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        FilePond.registerPlugin(FilePondPluginFileValidateSize,
            FilePondPluginImageExifOrientation, FilePondPluginImagePreview);
        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['application/pdf', 'application/msword', 'application/rtf',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    // Do custom type detection here and return with promise

                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
        });
    </script>
    <script>
        var quill = new Quill('#product_description', {
            theme: 'snow',
            placeholder: 'Enter product description Mention a concise summary of the product.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_product').val(justHtml);
        });

        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/product/");
        });
    </script>
    {{-- bullet editor start --}}
    <script>
        var b_quill = new Quill('#bullets_name', {
            theme: 'snow',
            placeholder: 'Enter bullets',
        });
        b_quill.on('text-change', function(delta, source) {
            var justHtml = b_quill.root.innerHTML;
            console.log(justHtml);
            $('#current_bullets_name').val(justHtml);
        })
    </script>
    {{-- bullet editor end --}}
    <script>
        function check_bullets() {
            // let input = $('#bullet_point_dyn').find('input');
            let editors = $('#bullet_point_dyn').find('.snow-editor');
            let submit_count = 0;

            editors.each(function(index, element) {
                let editorContent = $(element).find('.ql-editor').text().trim();
                if (editorContent === "") {
                    submit_count++;
                }
            });
            console.log(submit_count);
            if (submit_count == 0) {
                return false
            } else {
                return true
            }
        }

        function check_specification() {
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

        // function check_unique_sku_code() {
        //     let input = $('#sku_code').val().trim();
        //     $.ajax({
        //         type: "GET",
        //         url: "{{ route('check_validate_sku_code') }}",
        //         data: {
        //             input: input,
        //         },
        //         processData: false,
        //         contentType: false,
        //         success: function(response) {
        //             // console.log(response.check);
        //             // return true;
        //             if (response.check == false) {
        //                 // console.log("false case");
        //                 return false
        //             } else {
        //                 // console.log("true case");
        //                 return true
        //             }
        //         }
        //     });
        // }


        // function check_unique_sku_code(callback) {
        //     let input = $('#sku_code').val().trim();
        //     $.ajax({
        //         type: "GET",
        //         url: "{{ route('check_validate_sku_code') }}",
        //         data: {
        //             input: input,
        //         },
        //         success: function(response) {
        //             callback(response.check);
        //         }
        //     });
        // }
        async function check_unique_sku_code() {
            let input = $('#sku_code').val().trim();
            return await $.ajax({
                type: "GET",
                url: "{{ route('check_validate_sku_code') }}",
                data: {
                    input: input
                }
            }).then(response => response.check);
        }

        async function check_unique_ean_code() {
            let input = $('#ean_code').val().trim();
            return await $.ajax({
                type: "GET",
                url: "{{ route('check_validate_ean_code') }}",
                data: {
                    input: input
                }
            }).then(response => response.check);
        }


        function check_add_info() {
            let input = $('#prod_add_info_dyn').find('input');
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

        function check_gallery() {
            let input = $('#browse_div').find('input');
            let submit_count = 0;
            input.each(function(index, element) {
                if (element.files.length != 0) {
                    submit_count++;
                }
            });
            console.log(submit_count);
            if (submit_count == 0) {
                return true
            } else {
                return false
            }
        }
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#create_product', async function(e) {
            e.preventDefault();
            console.log($('#product_mrp').val());
            console.log($('#our_price').val().trim() == "");
            // alert(parseInt($('#our_price').val()) >= parseInt($('#product_mrp').val()));
            if ($('#product_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Name To Continue',
                    pos: 'bottom-center'
                });
                $('#product_name').focus();
            } else if ($('#product_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#product_slug').focus();
            } else if (check_bullets()) {
                Snackbar.show({
                    text: 'Please Enter Product Bullets To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#current_product').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_product').focus();
            } else if ($('#brand_id').val() == "0") {
                Snackbar.show({
                    text: 'Please select product brand to continue',
                    pos: 'bottom-center'
                });
                $('#brand_id').focus();
            } else if ($('#category_id').val() == "") {
                Snackbar.show({
                    text: 'Please select product category to continue',
                    pos: 'bottom-center'
                });
                $('#category_id').focus();
            } else if ($('#intervention_id').val() == "") {
                Snackbar.show({
                    text: 'Please select product intervention to continue',
                    pos: 'bottom-center'
                });
                $('#intervention_id').focus();
            } else if ($('#badge_id').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product bandge To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_id').focus();
            // } else if (check_specification()) {
            //     Snackbar.show({
            //         text: 'Please Enter All Product Specification To Continue',
            //         pos: 'bottom-center'
            //     });
            // } else if (check_add_info()) {
            //     Snackbar.show({
            //         text: 'Please Enter All Product Additional Info To Continue',
            //         pos: 'bottom-center'
            //     });
            } else if (check_gallery()) {
                Snackbar.show({
                    text: 'Please Upload Atleast One Product Image To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#product_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#product_visibility').focus();
            } else if ($('#product_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Status To Continue',
                    pos: 'bottom-center'
                });
                $('#product_status').focus();
            } else if ($('#product_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#product_publish_date').focus();
                // } else if ($('#product_mrp').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Product M.R.P To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#product_mrp').focus();
                // } else if ($('#our_price').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Product Our Price To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#our_price').focus();
            } else if ($('#product_mrp').val().trim() == "" && $('#our_price').val().trim() != "") {
                Snackbar.show({
                    text: 'Please Enter Product M.R.P To Continue',
                    pos: 'bottom-center'
                });
                $('#product_mrp').focus();
            } else if ($('#our_price').val().trim() == "" && $('#product_mrp').val().trim() !== "") {
                Snackbar.show({
                    text: 'Please Enter Product Our Price To Continue',
                    pos: 'bottom-center'
                });
                $('#our_price').focus();
            } else if ($('#product_mrp').val().trim() != "" && $('#our_price').val().trim() != "" && parseInt($('#our_price')
                    .val()) > parseInt($('#product_mrp').val())) {

                Snackbar.show({
                    text: 'Our Price Must Be Less Than M.R.P Price',
                    pos: 'bottom-center'
                });
                $('#our_price').focus();
            } else if ($('#rr_timeline').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Mention a Valid Return & Replacement Timeline.',
                    pos: 'bottom-center',
                });
            } else if ($('#sku_code').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Enter Valid SKU Code.',
                    pos: 'bottom-center',
                });
                $('#sku_code').focus();
            } else if (await check_unique_sku_code()) {
                Snackbar.show({
                    text: 'Please Enter Unique SKU code To Continue',
                    pos: 'bottom-center'
                });
                $('#sku_code').focus();
            } else if ($('#ean_code').val().trim() !== '' && await check_unique_ean_code()) {
                Snackbar.show({
                    text: 'Please Enter Valid EAN Code.',
                    pos: 'bottom-center',
                });
                $('#ean_code').focus();
            } else if ($('.code-switcher').prop('checked') && ($('#clonee').val() === null || $('#clonee').val()
                    .length === 0)) {
                Snackbar.show({
                    text: 'Please select at least one product for Up-selling.',
                    pos: 'bottom-center',
                });
            } else if ($('#page_title').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Page Title To Continue',
                    pos: 'bottom-center'
                });
                $('#page_title').focus();
            } else if ($('#meta_keywords').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Keyword To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_keywords').focus();
            } else if ($('#meta_description').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Description To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_description').focus();
            } else {
                // console.log($('#upSellingSectionBtn').is(':checked'));
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#createCategoryForm')[0]);
                formData.append('product_status', 'Published');
                document.querySelectorAll('.image-upload').forEach((item, i) => {
                    console.log(i);
                    console.log(item.files[0])
                    if (item.files[0] != undefined)
                        console.log(item.files[0]);
                    formData.append('product_image1[]', item.files[0]);
                });
                $.ajax({
                    type: "post",
                    url: "{{ route('add_simple_product_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-product?success=added"
                        }
                    }
                });
            }
        });
    </script>
    {{-- Draft product AJAX Start --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#create_draft', function(e) {
            // alert(parseInt($('#our_price').val()));
            // alert(parseInt($('#product_mrp').val()));
            // alert(parseInt($('#product_mrp').val()) <= parseInt($('#our_price').val()));
            e.preventDefault();
            $('#product_status').val("Draft");
            $('#product_publish_date').val("");

            if ($('#product_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Name To Continue',
                    pos: 'bottom-center'
                });
                $('#product_name').focus();
            } else if ($('#product_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#product_slug').focus();
            } else if (check_bullets()) {
                Snackbar.show({
                    text: 'Please Enter Product Bullets To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#current_product').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_product').focus();
            } else if ($('#brand_id').val() == "0") {
                Snackbar.show({
                    text: 'Please select product brand to continue',
                    pos: 'bottom-center'
                });
                $('#brand_id').focus();
            } else if ($('#category_id').val() == "") {
                Snackbar.show({
                    text: 'Please select product category to continue',
                    pos: 'bottom-center'
                });
                $('#category_id').focus();
            } else if ($('#intervention_id').val() == "") {
                Snackbar.show({
                    text: 'Please select product intervention to continue',
                    pos: 'bottom-center'
                });
                $('#intervention_id').focus();
            } else if ($('#badge_id').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product bandge To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_id').focus();
            // } else if (check_specification()) {
            //     Snackbar.show({
            //         text: 'Please Enter All Product Specification To Continue',
            //         pos: 'bottom-center'
            //     });
            // } else if (check_add_info()) {
            //     Snackbar.show({
            //         text: 'Please Enter All Product Additional Info To Continue',
            //         pos: 'bottom-center'
            //     });
            } else if (check_gallery()) {
                Snackbar.show({
                    text: 'Please Upload Atleast One Product Image To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#product_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#product_visibility').focus();
                // } else if ($('#product_mrp').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Product M.R.P To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#product_mrp').focus();
                // } else if ($('#our_price').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Product Our Price To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#our_price').focus();
            } else if ($('#product_mrp').val() == "" && $('#our_price').val().trim() != "") {
                Snackbar.show({
                    text: 'Please Enter Product M.R.P To Continue',
                    pos: 'bottom-center'
                });
                $('#"product_mrp').focus();
            } else if ($('#our_price').val() == "" && $('#product_mrp').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Our Price To Continue',
                    pos: 'bottom-center'
                });
                $('#our_price').focus();
            } else if ($('#product_mrp').val().trim() != "" && $('#our_price').val().trim() != "" && parseInt($(
                    '#our_price').val()) > parseInt($('#product_mrp').val())) {
                Snackbar.show({
                    text: 'Our Price Must Be Less Than M.R.P Price',
                    pos: 'bottom-center'
                });
                $('#our_price').focus();
            } else if ($('#page_title').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Page Title To Continue',
                    pos: 'bottom-center'
                });
                $('#page_title').focus();
            } else if ($('#meta_keywords').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Keyword To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_keywords').focus();
            } else if ($('#meta_description').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Description To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#createCategoryForm')[0]);
                formData.append('product_status', 'Draft');
                document.querySelectorAll('.image-upload').forEach((item, i) => {
                    console.log(i);
                    console.log(item.files[0])
                    if (item.files[0] != undefined)
                        console.log(item.files[0]);
                    formData.append('product_image1[]', item.files[0]);
                });
                $.ajax({
                    type: "post",
                    url: "{{ route('add_simple_product_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-product?success=added"
                        }
                    }
                });
            }
        });
    </script>
    {{-- Draft product AJAX End --}}

    {{-- Scheduled product AJAX End --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#create_sch', async function(e) {
            e.preventDefault();
            var productPublishDate = $('#SchDateModal #product_publish_date').val();
            console.log("getting date form 2nd modal");
            console.log(productPublishDate);
            $('#product_status').val("Scheduled");
            $('#product_publish_date').val(productPublishDate);

            if ($('#product_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Name To Continue',
                    pos: 'bottom-center'
                });
                $('#product_name').focus();
            } else if ($('#product_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#product_slug').focus();
            } else if (check_bullets()) {
                Snackbar.show({
                    text: 'Please Enter Product Bullets To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#current_product').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_product').focus();
            } else if ($('#brand_id').val() == "0") {
                Snackbar.show({
                    text: 'Please select product brand to continue',
                    pos: 'bottom-center'
                });
                $('#brand_id').focus();
            } else if ($('#category_id').val() == "") {
                Snackbar.show({
                    text: 'Please select product category to continue',
                    pos: 'bottom-center'
                });
                $('#category_id').focus();
            } else if ($('#intervention_id').val() == "") {
                Snackbar.show({
                    text: 'Please select product intervention to continue',
                    pos: 'bottom-center'
                });
                $('#intervention_id').focus();
            } else if ($('#badge_id').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product bandge To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_id').focus();
            // } else if (check_specification()) {
            //     Snackbar.show({
            //         text: 'Please Enter All Product Specification To Continue',
            //         pos: 'bottom-center'
            //     });
            // } else if (check_add_info()) {
            //     Snackbar.show({
            //         text: 'Please Enter All Product Additional Info To Continue',
            //         pos: 'bottom-center'
            //     });
            } else if (check_gallery()) {
                Snackbar.show({
                    text: 'Please Upload Atleast One Product Image To Continue',
                    pos: 'bottom-center'
                });
                // } else if ($('#product_mrp').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Product M.R.P To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#"product_mrp').focus();
                // } else if ($('#our_price').val() == "") {
                //     Snackbar.show({
                //         text: 'Please Enter Product Our Price To Continue',
                //         pos: 'bottom-center'
                //     });
                //     $('#our_price').focus();
            } else if ($('#product_mrp').val() == "" && $('#our_price').val().trim() != "") {
                Snackbar.show({
                    text: 'Please Enter Product M.R.P To Continue',
                    pos: 'bottom-center'
                });
                $('#"product_mrp').focus();
            } else if ($('#our_price').val() == "" && $('#product_mrp').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Product Our Price To Continue',
                    pos: 'bottom-center'
                });
                $('#our_price').focus();
            } else if ($('#product_mrp').val().trim() != "" && $('#our_price').val().trim() != "" && parseInt($(
                    '#our_price').val()) > parseInt($('#product_mrp').val())) {
                Snackbar.show({
                    text: 'Our Price Must Be Less Than M.R.P Price',
                    pos: 'bottom-center'
                });
                $('#our_price').focus();
            } else if ($('#rr_timeline').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Mention a Valid Return & Replacement Timeline.',
                    pos: 'bottom-center',
                });
                $('#rr_timeline').focus();
            } else if ($('#sku_code').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Enter Valid SKU Code.',
                    pos: 'bottom-center',
                });
                $('#sku_code').focus();
            } else if (await check_unique_sku_code()) {
                Snackbar.show({
                    text: 'Please Enter Unique SKU code To Continue',
                    pos: 'bottom-center'
                });
                $('#sku_code').focus();
            } else if ($('#ean_code').val().trim() !== '' && await check_unique_ean_code()) {
                Snackbar.show({
                    text: 'Please Enter Valid EAN Code.',
                    pos: 'bottom-center',
                });
                $('#ean_code').focus();
            } else if ($('.code-switcher').prop('checked') && ($('#clonee').val() === null || $('#clonee').val()
                    .length === 0)) {
                Snackbar.show({
                    text: 'Please select at least one product for Up-selling.',
                    pos: 'bottom-center',
                });
            } else if ($('#page_title').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Page Title To Continue',
                    pos: 'bottom-center'
                });
                $('#page_title').focus();
            } else if ($('#meta_keywords').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Keyword To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_keywords').focus();
            } else if ($('#meta_description').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Description To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                var formData = new FormData($('#createCategoryForm')[0]);
                formData.append('product_status', 'Scheduled');
                document.querySelectorAll('.image-upload').forEach((item, i) => {
                    console.log(i);
                    console.log(item.files[0])
                    if (item.files[0] != undefined)
                        console.log(item.files[0]);
                    formData.append('product_image1[]', item.files[0]);
                });
                $.ajax({
                    type: "post",
                    url: "{{ route('add_simple_product_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-product?success=added"
                        }
                    }
                });
            }
        });
    </script>
    {{-- Scheduled product AJAX End --}}

    <script>
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                maximumSelectionLength: 2,
            });
        });

        $(document).ready(function() {
            $('#clone1').select2({
                placeholder: "Search by product name or SKU",
                allowClear: false
            });
        });
        $(document).ready(function() {
            $('#clone2').select2({
                placeholder: "Search by product name or SKU",
                allowClear: false
            });
        });
    </script>
    <script>
        document.getElementById('downloadPreview').addEventListener('click', function() {
            // console.log("download button clicked");
            var pdf = new jsPDF('p', 'pt', 'letter');
            pdf.canvas.height = 72 * 11;
            pdf.canvas.width = 72 * 8.5;
            pdf.fromHTML(document.getElementById('downloadModals'), 15, 15, {
                    'width': 600,
                },
                function dispose() {
                    var name = $('#sku_code').val() ? $('#sku_code').val() : 'sku_code';
                    var tDate = '{{ human_formated_date(today_date()) }}';
                    console.log(name);
                    console.log(tDate);
                    var fileName = name + '_' + tDate;
                    console.log(fileName);
                    pdf.save(fileName + '.pdf');
                }
            );
        });

        // document.getElementById('downloadPreview').addEventListener('click', () => {
        //     const element = document.querySelector('#previewProduct'); // Specify the element to be exported
        //     html2pdf(element);
        // });

        // function addMoreBullets(e) {
        //     let add_more_bullets = `<div class="row mt-2 closestsinglesbullets">
    //         <div class="col-md-11 pe-0">
    //             <input type="text" class="form-control text-capitalize" id="" value="" name="bullets_name[]" placeholder="Enter bullets">
    //         </div>
    //         <div class="col-md-1 d-flex justify-content-end">
    //             <button type="button" class="btn btn-soft-danger" onclick="delete_bullets(event)">
    //             -</button>
    //         </div>
    //     </div>`;
        //     $('#bullet_point_dyn').append(add_more_bullets);
        // }

        // Add bullets quill editor start
        function addMoreBullets(e) {
            let add_more_bullets = `<div class="row mt-2 closestsinglesbullets">
                <div class="col-md-11 pe-0">
                    <div class="snow-editor" style="height: 50px;"></div>
                    <input type="hidden" name="bullets_name[]" class="current_bullets_name">
                </div>
                <div class="col-md-1 d-flex justify-content-end">
                    <button type="button" class="btn btn-soft-danger" onclick="delete_bullets(event)">-</button>
                </div>
            </div>`;
            $('#bullet_point_dyn').append(add_more_bullets);

            var $newEditorContainer = $('#bullet_point_dyn').children().last().find('.snow-editor');
            var quill = new Quill($newEditorContainer[0], {
                theme: 'snow',
                placeholder: 'Enter bullets',
            });

            quill.on('text-change', function(delta, source) {
                var justHtml = quill.root.innerHTML;
                console.log(justHtml);
                $newEditorContainer.siblings('.current_bullets_name').val(justHtml);
            });
        }

        // Add bullets quill editor end

        function delete_bullets(e) {
            $(e.target).closest('.closestsinglesbullets').remove();
        }

        function addMoreProdSpecification(e) {
            let add_more_specificaition = ` <div class="row mt-2 closestsinglesspecification">
                                        <div class="col-md-4">
                                            <div>
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="" name="prod_specificaiton[]"
                                                        placeholder="Specification Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-7 pe-0">
                                            <div class="">
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="" name="prod_specificaiton_desc[]" placeholder="Specification Description">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_specification(event)">
                                            -</button>
                                        </div>
                                    </div>`;
            $('#prod_spec_dyn').append(add_more_specificaition);
        }

        function delete_specification(e) {
            $(e.target).closest('.closestsinglesspecification').remove();
        }

        function addMoreProdAdditionalInformation(e) {
            let add_more_additional_info = ` <div class="row mt-2 closestsinglesadd_info">
                                        <div class="col-md-4">
                                            <div>
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="" name="prod_add_info[]"
                                                        placeholder="Additional Information Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-7 pe-0">
                                            <div class="">
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="" name="prod_add_info_desc[]" placeholder="Additional Information Description">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_add_info(event)">
                                            -</button>
                                        </div>
                                    </div>`;
            $('#prod_add_info_dyn').append(add_more_additional_info);
        }

        function delete_add_info(e) {
            $(e.target).closest('.closestsinglesadd_info').remove();
        }

        function openPutOnSale(e) {
            $('.schedule_sale').removeClass('d-none');
            $('#put_on_sale').attr('onclick', 'closePutOnSale(event)');
            $('#put_on_sale').text('Cancel')
            $('#put_on_sale').addClass('text-danger')
        }

        function closePutOnSale(e) {
            $('.schedule_sale').addClass('d-none');
            $('#put_on_sale').attr('onclick', 'openPutOnSale(event)');
            $('#put_on_sale').removeClass('text-danger')
            $('#put_on_sale').text('Put on Sale')

        }
        $('.js-example-basic-single').select2();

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
        function initImageUpload(box) {
            console.log("Initial add");
            let uploadField = box.querySelector('.image-upload');

            uploadField.addEventListener('change', getFile);

            function getFile(e) {
                console.log('new image added indv');
                let file = e.currentTarget.files[0];
                checkType(file);
            }

            function previewImage(file) {
                // console.log($('#Images-nav').find('img'));
                let thumb = box.querySelector('.js--image-preview'),
                    reader = new FileReader();

                reader.onload = function() {
                    thumb.style.backgroundImage = 'url(' + reader.result + ')';
                }
                reader.readAsDataURL(file);
                thumb.className += ' js--no-default';
                let dd = thumb.nextElementSibling;
                dd.getElementsByTagName('button')[1].removeAttribute("onclick");
                dd.getElementsByTagName('button')[1].setAttribute("onclick", 'removeImage(event)');
                dd.getElementsByTagName('button')[1].innerHTML = "-";
                console.log(reader);
            }

            function checkType(file) {
                let imageType = /image.*/;
                if (!file.type.match(imageType)) {
                    throw 'Datei ist kein Bild';
                } else if (!file) {
                    throw 'Kein Bild gewählt';
                } else {
                    previewImage(file);
                }
            }

        }

        function triggerInput(e) {
            console.log('working');
            $(e.target).parents('.upload-options').find('input').trigger('click')

        }
        // initialize box-scope
        var boxes = document.querySelectorAll('.box');


        for (let i = 0; i < boxes.length; i++) {
            let box = boxes[i];
            initDropEffect(box);
            initImageUpload(box);
        }



        /// drop-effect
        function initDropEffect(box) {
            console.log('initDrop efffct');
            let area, drop, areaWidth, areaHeight, maxDistance, dropWidth, dropHeight, x, y;

            // get clickable area for drop effect
            area = box.querySelector('.js--image-preview');
            area.addEventListener('click', fireRipple);

            function fireRipple(e) {
                area = e.currentTarget
                // create drop
                if (!drop) {
                    drop = document.createElement('span');
                    drop.className = 'drop';
                    this.appendChild(drop);
                }
                // reset animate class
                drop.className = 'drop';

                // calculate dimensions of area (longest side)
                areaWidth = getComputedStyle(this, null).getPropertyValue("width");
                areaHeight = getComputedStyle(this, null).getPropertyValue("height");
                maxDistance = Math.max(parseInt(areaWidth, 10), parseInt(areaHeight, 10));

                // set drop dimensions to fill area
                drop.style.width = maxDistance + 'px';
                drop.style.height = maxDistance + 'px';

                // calculate dimensions of drop
                dropWidth = getComputedStyle(this, null).getPropertyValue("width");
                dropHeight = getComputedStyle(this, null).getPropertyValue("height");

                // calculate relative coordinates of click
                // logic: click coordinates relative to page - parent's position relative to page - half of self height/width to make it controllable from the center
                x = e.pageX - this.offsetLeft - (parseInt(dropWidth, 10) / 2);
                y = e.pageY - this.offsetTop - (parseInt(dropHeight, 10) / 2) - 30;

                // position drop and animate
                drop.style.top = y + 'px';
                drop.style.left = x + 'px';
                drop.className += ' animate';
                e.stopPropagation();

            }
        }
    </script>
    <script>
        function addImage(e, index) {
            console.log('function clicked');
            var imagePreviewContainer = $('#previewProductModal #Images-nav');
            let file = $(e.target).get(0).files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function() {
                    imagePreviewContainer.append(
                        '<div data-index="' + index +
                        '" class="col-md-3"><a class="mouseover-thumbnail-holder c-pointer"><img class="fixed-size-image1 productGalleryCard br-6 c-pointer" src="' +
                        reader.result + '" alt=""></a></div>');
                }
                reader.readAsDataURL(file);
            }
        }
        $(document).ready(function() {
            $(document).on('click', '.next', function() {
                let currentTarget = $(this);
                let moveItem = currentTarget.parents('.target');
                let moveTo = moveItem.next('.target');
                moveItem.insertAfter(moveTo)
                updateCheck();
            });
            $(document).on('click', '.prev', function() {
                let currentTarget = $(this);
                let moveItem = currentTarget.parents('.target');
                let moveTo = moveItem.prev('.target');
                moveItem.insertBefore(moveTo)
                updateCheck();
            });

            updateCheck();

            function updateCheck() {
                $('.target').each(function(index, elem) {
                    $('.target').find('.prev').attr('disabled', false);
                    $('.target').find('.next').attr('disabled', false);
                });
                $('.target').each(function(index, elem) {
                    $('.target').eq(0).find('.prev').attr('disabled', true);
                    $('.target').last().find('.next').attr('disabled', true);
                });
            }
        });
        $('#show_browse_div').click(function(e) {
            e.preventDefault();
            $('#attachment').trigger('click');
        });

        function removeImage(e) {
            var ImgDiv = $(e.target).parents('.box').find('.js--image-preview');
            console.log(ImgDiv);
            ImgDiv.removeAttr('style');
            $(e.target).attr('onclick', "triggerInput(event)");
            $(e.target).text("+");
            let index = $(e.target).data('index');
            console.log(index);
            $('#previewProductModal #Images-nav').find('div[data-index="' + index + '"]').remove();
            $(e.target).parents('.box').find('.image-upload').val(null);

        }
        $("#attachment").on('change', function(e) {
            console.log('attachment run');
            let inputfiles = $('#browse_div').find('.image-upload');
            let i = 0;
            if (this.files.length > 8) {
                Snackbar.show({
                    text: 'Up to 8 images can be uploaded at most.',
                    pos: 'bottom-center'
                });
                $('#attachment').val(null);
            } else {
                let files = this.files;
                for (let i = 0; i < files.length; i++) {
                    let f = files[i];
                    let dt = new DataTransfer();
                    dt.items.add(new File([f.slice(0, f.size, f.type)], f.name));
                    inputfiles[i].files = dt.files;
                }
                let thumb = document.querySelectorAll('.js--image-preview');
                var imagePreviewContainer = $('#previewProductModal #Images-nav');
                imagePreviewContainer.empty();
                $('#browse_div').find('.image-upload').each(function(index, element) {
                    let file = $(this).get(0).files[0];
                    // console.log(index);
                    if (file) {
                        let reader = new FileReader();
                        reader.onload = function() {
                            thumb[index].style.backgroundImage = 'url(' + reader.result + ')';
                            console.log(index);
                            // getting index of no of image field
                            imagePreviewContainer.append(
                                '<div class="col-md-3" data-index="' + index +
                                '"><a class="mouseover-thumbnail-holder c-pointer"><img class="fixed-size-image1 productGalleryCard br-6 c-pointer" src="' +
                                reader.result + '" alt=""></a></div>');
                        }
                        // console.log($('#Images-nav').find('img'));
                        reader.readAsDataURL(file);
                        thumb[index].className += ' js--no-default';
                        let dd = thumb[index].nextElementSibling;
                        dd.getElementsByTagName('button')[1].setAttribute("data-index", index);
                        dd.getElementsByTagName('button')[1].removeAttribute("onclick");
                        dd.getElementsByTagName('button')[1].setAttribute("onclick", 'removeImage(event)');
                        dd.getElementsByTagName('button')[1].innerHTML = "-";
                    }
                });
                $('#browse_div').removeClass('d-none');
                $('#show_browse_div').attr('disabled', true)
            }
            // for (var i = 0; i < this.files.length; i++) {
            //     inputfiles[i].files = this.files[i].item(0);
            // };
            // for (let i = 0; i < dt.items.length; i++) {
            //     console.log(dt.files[i]);
            //     inputfiles[i].files = dt.files;
            // }

            // this.files = dt.files;
            // $('span.file-delete').click(function() {
            //     let name = $(this).next('span.name').text();
            //     $(this).parent().remove();
            //     for (let i = 0; i < dt.items.length; i++) {
            //         if (name === dt.items[i].getAsFile().name) {
            //             dt.items.remove(i);
            //             continue;
            //         }
            //     }
            //     document.getElementById('attachment').files = dt.files;
            // });
        });
        // $('#show_browse_div').click(function(e) {
        //     e.preventDefault();
        //     $('#browse_div').removeClass('d-none');
        //     $('#show_browse_div').attr('disabled', true)
        // });
    </script>
    <script>
        $('#product_status').change(function(e) {
            if ($(this).val() == "Draft") {
                $('#product_publish_date').attr('disabled', true);
                $('#parent_date_picker').removeClass('d-none');
                $('#product_publish_date').addClass('d-none');
                $('#create_product').text('Save Draft');
            } else if ($(this).val() == "Scheduled") {
                $('#product_publish_date').attr('disabled', false);
                $('#parent_date_picker').addClass('d-none');
                $('#product_publish_date').removeClass('d-none');
                $('#create_product').text('Schedule Product');
                $('#product_publish_date').flatpickr({
                    minDate: "today",
                    enableTime: true,
                    dateFormat: "d M Y H:i",
                });
            } else {
                $('#product_publish_date').attr('disabled', false);
                $('#create_product').text('Create Product');
                $('#parent_date_picker').addClass('d-none');
                $('#product_publish_date').removeClass('d-none');
                $('#product_publish_date').flatpickr({
                    minDate: "today",
                    maxDate: "today",
                    enableTime: true,
                    dateFormat: "d M Y H:i",
                });
            }
        });
    </script>
    <script>
        function openHSCSACForm(e) {
            var createHSNSAC = new bootstrap.Modal(document.getElementById('createHSNSAC'), {
                keyboard: false
            })
            createHSNSAC.show();
        }

        function openFullPreview(e) {
            var previewProduct = new bootstrap.Modal(document.getElementById('previewProductModal'), {
                keyboard: false,
                // console.log($('#product_name').val());
            });
            var bulletInputs = $('#bullet_point_dyn').find('input');
            var bullets = [];
            bulletInputs.each(function(index, element) {
                var inputValue = $(element).val();
                if (inputValue !== '') {
                    bullets.push(inputValue);
                }
            });

            var specInputs = $('#prod_spec_dyn').find('.row');
            var specifications = {};
            // console.log(specInput);
            specInputs.each(function(key, value) {
                var name = $(value).find('input[name="prod_specificaiton[]"]').val();
                var description = $(value).find('input[name="prod_specificaiton_desc[]"]').val();
                if (name && description) {
                    specifications[name] = description;
                }
            });

            var AddInfo = $('#prod_add_info_dyn').find('.row');
            var AdditionalInfo = {};
            // console.log(specInput);
            AddInfo.each(function(key, value) {
                var name = $(value).find('input[name="prod_add_info[]"]').val();
                var description = $(value).find('input[name="prod_add_info_desc[]"]').val();
                if (name && description) {
                    AdditionalInfo[name] = description;
                }
            });

            function productDiscount(oldPrice, newPrice) {
                var discountPercentage = ((oldPrice - newPrice) / oldPrice) * 100;
                var formattedDiscount = discountPercentage.toFixed(2) + '%';
                return formattedDiscount;
            }
            // var optimage = $(opt.element).attr('data-image');
            // console.log(optimage);



            var oldPrice = parseFloat($('#product_mrp').val());
            var newPrice = parseFloat($('#our_price').val());
            var formattedDiscount = isNaN(oldPrice) || isNaN(newPrice) ? '' : productDiscount(oldPrice, newPrice);
            prod_slug_full = $('#slug').text() + $('#product_slug').val();
            var Previewdata = {
                product_name: $('#product_name').val() ? $('#product_name').val() : 'Not Applied',
                prod_slug: $('#product_slug').val() ? prod_slug_full : 'Not applied',
                brand_id: ($('#brand_id option:selected').text().trim() && $('#brand_id option:selected').text()
                    .trim() != 'Select') ? $('#brand_id option:selected').text().trim() : 'Not Applied',
                bullets: bullets,
                description: $('#current_product').val() ? $('#current_product').val() : 'Not Applied',
                safety: $.trim($('#safyty_read').text()) || 'Not Applied',

                category_id: $('#category_id option:selected').text().trim() ? $('#category_id option:selected').text()
                    .trim() : 'Not Applied',
                intervention_id: $('#intervention_id option:selected').text().trim() ? $(
                    '#intervention_id option:selected').text().trim() : 'Not Applied',
                badge_id: $('#badge_id option:selected').text().trim() ? $('#badge_id option:selected').text().trim() :
                    'Not Applied',

                specProduct: specifications,
                AddInfo: AdditionalInfo,
                productVisible: $('#product_visibility').val(),
                prod_status: $('#product_status').val(),
                prod_publish_date: $('#product_publish_date').val(),
                prod_page_title: $('#page_title').val() ? $('#page_title').val() : 'Not Applied',
                prod_meta_keyword: $('#meta_keywords').val() ? $('#meta_keywords').val() : 'Not Applied',
                prod_meta_desc: $('#meta_description').val() ? $('#meta_description').val() : 'Not Applied',
                // oldPrice: $('#product_mrp').val(),
                // newPrice: $('#our_price').val(),
                prod_old_price: ($('#product_mrp').val() ? '₹ ' + $('#product_mrp').val() : 'Not Applied'),
                prod_new_price: ($('#our_price').val() ? '₹ ' + $('#our_price').val() : 'Not Applied'),
                prod_discount: formattedDiscount,
                sale_price: ($('#sale_price').val() ? '₹ ' + $('#sale_price').val() : 'Not Applied'),
                sale_startDate: $('#sale_start_date').val() ? $('#sale_start_date').val() : 'Not Applied',
                sale_endDate: $('#sale_end_date').val() ? $('#sale_end_date').val() : 'Not Applied',
                prod_weight: $('#product_weight').val() ? $('#product_weight').val() : 'Not Applied',
                prod_w_unit: $('#product_weight_unit').val() ? $('#product_weight_unit').val() : 'Not Applied',
                prod_length: $('#product_length').val() ? $('#product_length').val() : 'Not Applied',
                prod_width: $('#product_width').val() ? $('#product_width').val() : 'Not Applied',
                prod_height: $('#product_height').val() ? $('#product_height').val() : 'Not Applied',
                prod_unit: $('#product_dimension_unit').val() ? $('#product_dimension_unit').val() : 'Not Applied',
                shp_weight: $('#shipping_weight').val() ? $('#shipping_weight').val() : 'Not Applied',
                shp_w_unit: $('#shipping_weight_unit').val() ? $('#shipping_weight_unit').val() : 'Not Applied',
                shp_length: $('#shipping_length').val() ? $('#shipping_length').val() : 'Not Applied',
                shp_width: $('#shipping_width').val() ? $('#shipping_width').val() : 'Not Applied',
                shp_height: $('#shipping_height').val() ? $('#shipping_height').val() : 'Not Applied',
                shp_unit: $('#shipping_dimension_unit').val() ? $('#shipping_dimension_unit').val() : 'Not Apllied',
                sku_code: $('#sku_code').val() ? $('#sku_code').val() : 'Not Applied',
                ean_code: $('#ean_code').val() ? $('#ean_code').val() : 'Not Applied',
                hsn_sac: ($('#hsn_sac_code').val() && $('#hsn_sac_code').val() != 0) ? $('#hsn_sac_code').val() :
                    'Not Applied',
                gtin_code: $('#gtin_code').val() ? $('#gtin_code').val() : 'Not Applied',
                max_qty_order: $('#max_qty_order').val() ? $('#max_qty_order').val() : 'Not Applied',
                prod_message: $('input[name="is_gift_message"]:checked').val() ? $(
                    'input[name="is_gift_message"]:checked').val() : 'Not Applied',
                wrap: $('input[name="is_gift_wrap"]:checked').val() ? $('input[name="is_gift_wrap"]:checked').val() :
                    'Not Applied',
                customization: $('input[name="is_customization"]:checked').val() ? $(
                    'input[name="is_customization"]:checked').val() : 'Not Applied',
                return: $('input[name="is_return_allowed"]:checked').val() ? $(
                    'input[name="is_return_allowed"]:checked').val() : 'Not Applied',
            }


            // new for container-fluid
            $('#previewProductModal .modal-body .container-fluid .row .card .card-body .row .row .prod .product_name').text(
                Previewdata.product_name);
            $('#downloadModals #DproductName').text(Previewdata.product_name);
            $('#previewProductModal .modal-body .container-fluid .row .card .card-body .row .row .prod .slug').text(
                Previewdata.prod_slug);
            $('#downloadModals #DproductSlug').text(Previewdata.prod_slug

            );
            $('#previewProductModal .modal-body .container-fluid #old-price').text(
                Previewdata.prod_old_price);
            $('#downloadModals #DproductOldPrice').text($('#product_mrp').val());

            $('#previewProductModal .modal-body .container-fluid #new-price').text(
                Previewdata.prod_new_price);
            $('#downloadModals #DproductNewPrice').text($('#our_price').val());
            $('#previewProductModal .modal-body .container-fluid .row .card .card-body .row .row .prod .brand-text').text(
                Previewdata.brand_id);
            $('#previewProductModal .modal-body .container-fluid #desc')
                .html(Previewdata.description);
            $('#downloadModals #desc')
                .html(Previewdata.description);
            var sPrice = $(
                '#previewProductModal .modal-body .container-fluid #sales_price'
            );
            // console.log(Previewdata.sale_price);
            sPrice.empty();
            sPrice.text(Previewdata.sale_price);
            var ssDate = $(
                '#previewProductModal .modal-body .container-fluid #start-date'
            );
            ssDate.empty();
            ssDate.text(Previewdata.sale_startDate);
            var seDate = $(
                '#previewProductModal .modal-body .container-fluid #end-date'
            );
            seDate.empty();
            seDate.text(Previewdata.sale_endDate);

            var visi = $(
                '#previewProductModal .modal-body .container-fluid #pVisi'
            );
            visi.empty();
            visi.text(Previewdata.productVisible);

            var pStaus = $('#previewProductModal #pStatus');
            pStaus.empty();
            pStaus.text(Previewdata.prod_status);

            var pDate = $('#previewProductModal #publishDT');
            pDate.empty();
            pDate.text(Previewdata.prod_publish_date);

            var bulletsContainer = $('#previewProductModal .modal-body .container-fluid #product-inner-page-list');
            bulletsContainer.empty();

            if ($.isEmptyObject(Previewdata.bullets)) {
                bulletsContainer.append('<p class="not-applied-text">Not Applied</p>');
            } else {
                $.each(Previewdata.bullets, function(index, bullet) {
                    bulletsContainer.append('<li>' + bullet + '</li>');
                });
            }
            var bulletsContainer = $('#downloadModals #product-inner-page-list');
            bulletsContainer.empty();

            if ($.isEmptyObject(Previewdata.bullets)) {
                bulletsContainer.append('<p>Not Applied</p>');
            } else {
                $.each(Previewdata.bullets, function(index, bullet) {
                    bulletsContainer.append('<li>' + bullet + '</li>');
                });
            }
            $('#previewProductModal .modal-body .container-fluid #prod-safety-info').html(
                Previewdata.safety);
            $('#downloadModals #prod-safety-info').html(
                Previewdata.safety);

            var specification = $(
                '#previewProductModal .modal-body .container-fluid #product-spec'
            );
            specification.empty();
            if ($.isEmptyObject(Previewdata.specProduct)) {
                specification.append('<p class="not-applied-text">Not Applied</p>');
            } else {
                $.each(Previewdata.specProduct, function(key, value) {
                    specification.append(
                        '<div class="row"> <div class="col-lg-3"><span class="d-block col-fade primary-font font-600 fs-14">' +
                        key + '</span> </div> <div class="col-lg-9"> <p class="product-paragraph">' + value +
                        '</p></div></div>');
                });
            }
            var additionalInfo = $(
                '#previewProductModal .modal-body .container-fluid #product-add-info');
            additionalInfo.empty();
            if ($.isEmptyObject(Previewdata.AddInfo)) {
                additionalInfo.append('<p class="not-applied-text">Not Applied</p>');
            } else {
                $.each(Previewdata.AddInfo, function(key, value) {
                    additionalInfo.append(
                        '<div class="row"> <div class="col-lg-3"><span class="d-block col-fade primary-font font-600 fs-14">' +
                        key + '</span> </div> <div class="col-lg-9"> <p class="product-paragraph">' + value +
                        '</p></div></div>');
                });
            }

            $('#previewProductModal .modal-body .container-fluid #prod-weight').html(Previewdata.prod_weight);
            $('#previewProductModal .modal-body .container-fluid #prod-weight-unit').html(Previewdata.prod_w_unit);
            $('#previewProductModal .modal-body .container-fluid #prod-length').html(Previewdata.prod_length);
            $('#previewProductModal .modal-body .container-fluid #prod-width').html(Previewdata.prod_width);
            $('#previewProductModal .modal-body .container-fluid #prod-height').html(Previewdata.prod_height);
            $('#previewProductModal .modal-body .container-fluid #pd-unit').html(Previewdata.prod_unit);

            $('#previewProductModal .modal-body .container-fluid #shp-weight').html(Previewdata.shp_weight);
            $('#previewProductModal .modal-body .container-fluid #shp-weight-unit').html(Previewdata.shp_w_unit);
            $('#previewProductModal .modal-body .container-fluid #shp-length').html(Previewdata.shp_length);
            $('#previewProductModal .modal-body .container-fluid #shp-width').html(Previewdata.shp_width);
            $('#previewProductModal .modal-body .container-fluid #shp-height').html(Previewdata.shp_height);
            $('#previewProductModal .modal-body .container-fluid #shp-unit').html(Previewdata.shp_unit);

            $('#previewProductModal .modal-body .container-fluid #sku-code').html(Previewdata.sku_code);
            $('#previewProductModal .modal-body .container-fluid #ean-code').html(Previewdata.ean_code);
            $('#previewProductModal .modal-body .container-fluid #hsn-sac').html(Previewdata.hsn_sac);
            $('#previewProductModal .modal-body .container-fluid #gtin-code').html(Previewdata.gtin_code);

            $('#previewProductModal .modal-body .container-fluid #max_qty_order').html(Previewdata.max_qty_order);
            $('#previewProductModal .modal-body .container-fluid #prod_message').html(Previewdata.prod_message);
            $('#previewProductModal .modal-body .container-fluid #wrap').html(Previewdata.wrap);
            $('#previewProductModal .modal-body .container-fluid #customization').html(Previewdata.customization);
            $('#previewProductModal .modal-body .container-fluid #return').html(Previewdata.return);

            $('#previewProductModal .modal-body .container-fluid #pTitle').html(Previewdata.prod_page_title);
            $('#previewProductModal .modal-body .container-fluid #mkey').html(Previewdata.prod_meta_keyword);
            $('#previewProductModal .modal-body .container-fluid #mDesc').html(Previewdata.prod_meta_desc);

            var selectedIntervention = $('#intervention_id option:selected');
            var interventionConatiner = $(
                '#previewProductModal #interv-product-card');
            interventionConatiner.empty();
            if (selectedIntervention.length == 0) {
                interventionConatiner.append('<p class="not-applied-text">Not Applied</p>');
            } else {
                selectedIntervention.each(function() {
                    var InterImage = $(this).data('image');
                    interventionConatiner.append(
                        '<div class="col-lg-2 col-md-2 productGalleryCard col-sm-4 col-4"><a href="#"> <img src="' +
                        InterImage +
                        '" alt="img" class="img-fluid"></a></div>');
                });
            }

            var selectedBadges = $('#badge_id option:selected');
            var badgeConatiner = $(
                '#previewProductModal #badge-product-card'
            );
            badgeConatiner.empty();
            if (selectedBadges.length == 0) {
                badgeConatiner.append('<p class="not-applied-text">Not Applied</p>');
            } else {
                selectedBadges.each(function() {
                    var badgeImage = $(this).data('image');
                    // console.log(badgeImage);
                    badgeConatiner.append(
                        '<div class="col-lg-2 col-md-2 productGalleryCard col-sm-4 col-4"><a href="#"><img src="' +
                        badgeImage +
                        '"alt="img" class="img-fluid" title="img"></a></div>');
                });
            }

            var selectedcategory = $('#category_id option:selected');
            var catConatiner = $(
                '#previewProductModal #cat-product-card');
            catConatiner.empty();
            if (selectedcategory.length == 0) {
                catConatiner.append('<p class="not-applied-text">Not Applied</p>');
            } else {
                selectedcategory.each(function() {
                    var InterImage = $(this).data('image');
                    catConatiner.append(
                        '<div class="col-lg-2 col-md-2 productGalleryCard col-sm-4 col-4"><a href="#"><img src="' +
                        InterImage + '" alt="img" class="img-fluid"></a></div>');
                });
            }

            var selectedbrand = $('#brand_id option:selected');
            var brandConatiner = $(
                '#previewProductModal #brand-product-card');
            brandConatiner.empty();
            // console.log(selectedbrand.val());
            if (selectedbrand.val() > 0) {
                selectedbrand.each(function() {
                    var InterImage = $(this).data('image');
                    brandConatiner.append(
                        '<div class="col-lg-2 productGalleryCard col-md-2 col-sm-4 col-4"><a href="#"> <img src="' +
                        InterImage + '" alt="" class="img-fluid"></a></div>');
                });
            } else {
                brandConatiner.append('<p class="not-applied-text">Not Applied</p>');
            }

            // end for container-fluid

            previewProduct.show();
        }
    </script>
    <script>
        $('#create_hsn_sac').click(function(e) {
            e.preventDefault();
            if ($('#hsn_sac_code').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Code To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_code').focus();
            } else if ($('#hsn_sac_tax').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Tax To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_tax').focus();
            } else if ($('#current_hsn_sac').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_hsn_sac').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#createhsn_sacForm')[0]);
                $.ajax({
                    type: "POST",
                    url: "{{ route('add_hsn_sac_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        new Notify({
                            status: 'success',
                            title: 'HSN/SAC Added',
                            text: 'HSN/SAC has been added successfully',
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
                        var instanceHSNSAC = document.getElementById('createHSNSAC')
                        var closeHSNSAC = bootstrap.Modal.getInstance(instanceHSNSAC)
                        closeHSNSAC.hide();
                        $(e.target).text("Create HSN/SAC");
                        $(e.target).attr('disabled', false);
                        $('#hsn_sac_code').empty();
                        $.ajax({
                            type: "get",
                            url: "{{ route('get_all_hsn_sac') }}",
                            success: function(response) {
                                $.each(response.hsn_sac, function(indexInArray, element) {
                                    $('#hsn_sac_code').append(
                                        `<option value="${element.hsn_sac_id}">${element.hsn_sac_code}</option>`
                                    );
                                });
                                $('#hsn_sac_code').select2();
                            }
                        });
                    }
                });
            }
        });
    </script>
    <script>
        $('#safety_id').change(function(e) {
            if ($(this).val() == "0") {
                $('#safyty_read').addClass('d-none');
            } else {
                $.ajax({
                    type: "get",
                    url: window.location.origin + "/admin/get-safety-detail/" + $(this).val(),
                    success: function(response) {
                        $('#safyty_read').removeClass('d-none');
                        $("#safyty_read").html(response.safety.safety_description);
                    }
                });
            }
        });

        function checkSlugValidation(event) {
            // Get the pressed key code
            var keyCode = event.which || event.keyCode;

            // Allow letters (A-Z, a-z), numbers (0-9), and hyphen
            var isValid = (keyCode >= 65 && keyCode <= 90) || // A-Z
                (keyCode >= 97 && keyCode <= 122) || // a-z
                (keyCode >= 48 && keyCode <= 57) || // 0-9
                keyCode === 45; // hyphen

            // If the pressed key is not valid, prevent it from being entered
            if (!isValid) {
                event.preventDefault();
            }
        }

        function validatePaste(event) {
            // Get the pasted content
            var pastedText = (event.clipboardData || window.clipboardData).getData('text');

            // Check if the pasted content contains only alphanumeric characters and hyphen
            var isValidPaste = /^[a-zA-Z0-9-]+$/.test(pastedText);

            // If the pasted content is not valid, prevent it from being pasted
            if (!isValidPaste) {
                event.preventDefault();
            }
        }
    </script>
    <script>
        function schDateTime(e) {
            // var previewProductModal = document.getElementById('previewProductModal');
            // var previewProduct = new bootstrap.Modal(previewProductModal, {
            //     keyboard: false
            // });
            // if ($(previewProductModal).hasClass('show')) {
            //     $(previewProductModal).removeClass('show');
            //     // previewProduct.hide();
            // }
            var myModalEl = document.getElementById('previewProductModal')
            var modal = bootstrap.Modal.getInstance(myModalEl) // Returns a Bootstrap modal instance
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

        function firstModelcancel(e) {
            e.preventDefault();
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            // previewProduct.toggle();
            if ($(previewProductModal).hasClass('show')) {
                $(previewProductModal).removeClass('show');
            }
            // previewProduct.dispose();
            // $('.modal-backdrop-show').css('opacity', '0');
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#product_weight_unit').select2();
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#clone').on('change', function() {
                console.log('update happening');
                console.log($(this).val());
                var prod_id = $(this).val();
                // $('#clone_data').click();
                $.ajax({
                    type: "GET",
                    url: "/admin/fetch-product-details/" + prod_id,
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        // console.log(data.data[0].prod_name);
                        $('#product_name').val(data.data[0].prod_name);
                        $('#product_slug').val(data.data[0].product_slug);
                        // $('#product_description').val(data.data[0].prod_description);
                        // var quill = new Quill('#product_description', {
                        // theme: 'snow'
                        //  });
                        // quill.setText(data.data[0].prod_description);
                        quill.clipboard.dangerouslyPasteHTML(data.data[0].prod_description);
                        // $('#current_product').val(data.data[0].prod_description);
                        $('#meta_description').val(data.data[0].meta_description);
                        // console.log(data.data[0].meta_keywords);
                        var meta_keywords = data.data[0].meta_keywords.split(",");
                        $('#meta_keywords').html('');
                        $.each(meta_keywords, function(indexInArray, valueOfElement) {
                            $('#meta_keywords').append(
                                `<option value="${valueOfElement}" selected>${valueOfElement}</option>`
                            );
                        });
                        $('#meta_keywords').select2({
                            tags: true
                        });

                        $('#page_title').val(data.data[0].page_title);
                        // $('#product_mrp').val(data.data[0].product_mrp);
                        // $('#our_price').val(data.data[0].our_price);
                        var productDimension = data.data[0].product_dimension;
                        var pDimensionArray = productDimension.split(',');
                        $('#product_weight').val(pDimensionArray[0]);
                        // console.log(pDimensionArray[1]);
                        $('#product_weight_unit').val(pDimensionArray[1]);
                        //  not working
                        // var productWeightUnit = pDimensionArray[1];
                        // // // console.log( $('#product_weight_unit'))
                        // console.log(productWeightUnit);
                        // // console.log('-------');
                        // // console.log('-------');
                        // $('#product_weight_unit option').html('');
                        // $('#product_weight_unit option').each(function() {
                        //     // console.log($(this).val());
                        //     if ($(this).val() === productWeightUnit) {
                        //         console.log('-------');
                        //         console.log("selected");
                        //         console.log($(this).val());
                        //         console.log(productWeightUnit);
                        //         // console.log($(this).prop);
                        //         $(this).prop('selected', true);
                        //         console.log('-------');
                        //     } else {
                        //         console.log("avoid to select");
                        //         console.log($(this).val());
                        //         $(this).prop('selected', false);
                        //     }
                        // })
                        var productWeightUnit = pDimensionArray[1];

                        var unitMapping = {
                            'mg': 'Milligram',
                            'gm': 'Gram',
                            'kg': 'Kilogram'
                        };
                        $('#product_weight_unit option').remove();
                        Object.entries(unitMapping).forEach(function([unit, text]) {
                            var option = $('<option>', {
                                value: unit,
                                text: text
                            });
                            if (unit === productWeightUnit) {
                                option.prop('selected', true);
                            }
                            $('#product_weight_unit').append(option);
                        });

                        //  not working
                        $('#product_length').val(pDimensionArray[2]);
                        $('#product_width').val(pDimensionArray[3]);
                        $('#product_height').val(pDimensionArray[4]);
                        // $('#product_dimension_unit').val(pDimensionArray[5]);4
                        var unitMapping = {
                            'mm': 'Millimeter',
                            'cms': 'Centimeter',
                            'inch': 'Inch'
                        };

                        var productDimensionUnit = pDimensionArray[5];
                        $('#product_dimension_unit option').remove();
                        Object.entries(unitMapping).forEach(function([unit, text]) {
                            var option = $('<option>', {
                                value: unit,
                                text: text
                            });
                            if (unit === productDimensionUnit) {
                                option.prop('selected', true);
                            }
                            $('#product_dimension_unit').append(option);
                        });

                        var shippingDimension = data.data[0].shipping_dimension;
                        var sDimensionArray = shippingDimension.split(',');
                        $('#shipping_weight').val(sDimensionArray[0]);
                        // $('#shipping_weight_unit').val(sDimensionArray[1]);
                        var ShpWeightUnit = sDimensionArray[1];

                        var unitMapping = {
                            'mg': 'Milligram',
                            'gm': 'Gram',
                            'kg': 'Kilogram'
                        };
                        $('#shipping_weight_unit option').remove();
                        Object.entries(unitMapping).forEach(function([unit, text]) {
                            var option = $('<option>', {
                                value: unit,
                                text: text
                            });
                            if (unit === ShpWeightUnit) {
                                option.prop('selected', true);
                            }
                            $('#shipping_weight_unit').append(option);
                        });

                        $('#shipping_length').val(sDimensionArray[2]);
                        $('#shipping_width').val(sDimensionArray[3]);
                        $('#shipping_height').val(sDimensionArray[4]);
                        // $('#shipping_dimension_unit').val(sDimensionArray[5]);
                        var unitMapping = {
                            'mm': 'Millimeter',
                            'cms': 'Centimeter',
                            'inch': 'Inch'
                        };

                        var schDimensionUnit = sDimensionArray[5];
                        $('#shipping_dimension_unit option').remove();
                        Object.entries(unitMapping).forEach(function([unit, text]) {
                            var option = $('<option>', {
                                value: unit,
                                text: text
                            });
                            if (unit === schDimensionUnit) {
                                option.prop('selected', true);
                            }
                            $('#shipping_dimension_unit').append(option);
                        });
                        // $('#sku_code').val(data.data[0].sku_code);
                        // $('#ean_code').val(data.data[0].ean_code);
                        // // $('#hsn_sac_code').val(data.data[0].ean_code);
                        // $('#gtin_code').val(data.data[0].gtin_code);
                        $('#max_qty_order').val(data.data[0].max_qty_order);
                        // $('input[name="is_gift_message"]:checked').val(data.data[0].is_gift_message);
                        var GiftMessage = data.data[0].is_gift_message;
                        $('input[name="is_gift_message"]').filter('[value="' + GiftMessage +
                            '"]').prop('checked', true);
                        var GiftWrap = data.data[0].is_gift_wrap;
                        // console.log(GiftWrap);
                        $('input[name="is_gift_wrap"]').prop('checked', false);
                        // $('input[name="is_gift_wrap"]:checked').filter('[value="' + GiftWrap + '"]').prop('checked', true);
                        $('input[name="is_gift_wrap"][value="' + GiftWrap + '"]').prop(
                            'checked', true);
                        var IsCustomization = data.data[0].is_customization;
                        // console.log(IsCustomization);
                        $('input[name="is_customization"][value="' + IsCustomization + '"]')
                            .prop('checked', true);
                        var Return = data.data[0].is_return_allowed;
                        // console.log(Return);
                        $('input[name="is_return_allowed"][value="' + Return + '"]').prop(
                            'checked', true);
                        var brand_Id = data.brandId;
                        // console.log(brand_Id);
                        let Image = data.brandImage;
                        // console.log(Image);
                        // console.log(data.brandImage);
                        // $('#brand_id').val(brand_Id);

                        $('#brand_id option').each(function() {
                            // console.log($(this).val());
                            if ($(this).val() == brand_Id) {
                                // console.log("Match found");
                                $(this).attr('selected', true);

                            } else {
                                // console.log("Match not found");

                                $(this).attr('selected', false);
                            }
                        });
                        $('#brand_id').trigger('change');
                        $('#brand_id').select2({
                            templateResult: formatState,
                            templateSelection: formatState
                        });
                        console.log("----");
                        console.log(data.safetyId);
                        var safetyid = data.safetyId;
                        $('#safety_id option').each(function() {
                            // $(this).prop('selected', $(this).val() == safetyid)
                            if ($(this).val() == safetyid) {
                                $(this).attr('selected', true);
                            } else {
                                $(this).attr('selected', false);
                            }
                        });
                        $('#safety_id').trigger('change');
                        // $('#safety_id').val(safetyid);
                        // var brandImage = data.brandImage;
                        // $('#brand_image_preview').attr('src', brandImage);
                        // console.log(data.categoryId);
                        let act_cat_id = data.categoryId.split(",");

                        $('#category_id option').each(function() {
                            // console.log($(this).val());
                            if (act_cat_id.includes($(this).val())) {
                                // console.log("Match found");
                                $(this).attr('selected', true);

                            } else {
                                // console.log("Match not found");

                                $(this).attr('selected', false);
                            }
                        });
                        $('#category_id').trigger('change');
                        $('#category_id').select2({
                            templateResult: formatState,
                            templateSelection: formatState
                        });
                        let act_int_id = data.interventionId.split(",");

                        $('#intervention_id option').each(function() {
                            // console.log($(this).val());
                            if (act_int_id.includes($(this).val())) {
                                // console.log("Match found");
                                $(this).attr('selected', true);

                            } else {
                                // console.log("Match not found");

                                $(this).attr('selected', false);
                            }
                        });
                        $('#intervention_id').trigger('change');
                        $('#intervention_id').select2({
                            templateResult: formatState,
                            templateSelection: formatState
                        });

                        let act_badge_id = data.badgeId.split(",");

                        $('#badge_id option').each(function() {
                            // console.log($(this).val());
                            if (act_badge_id.includes($(this).val())) {
                                $(this).attr('selected', true);

                            } else {
                                $(this).attr('selected', false);
                            }
                        });
                        $('#badge_id').trigger('change');
                        $('#badge_id').select2({
                            templateResult: formatState,
                            templateSelection: formatState
                        });
                        // console.log(data.bullets);
                        var all_bullets = data.bullets;
                        // console.log(all_bullets);
                        $('#bullet_point_dyn').html('');
                        all_bullets.forEach(function(bullet, index) {
                            let uniqueEditorId = 'bullets_name_' + index;
                            console.log(index);
                            let inject_bullets;
                            //     let inject_bullets = `
                        // <div class="row mt-2 closestsinglesbullets">
                        //     <div class="col-md-11 pe-0">
                        //         <div class="snow-editor" id="${uniqueEditorId}" style="height: 50px;"></div>
                        //         <input type="hidden" name="bullets_name[]" class="current_bullets_name">
                        //     </div>
                        //     <div class="col-md-1 d-flex justify-content-end">
                        //         <button type="button" class="btn btn-soft-danger" onclick="delete_bullets(event)">-</button>
                        //     </div>
                        // </div>`;

                            // ----------------
                            if (index === 0) {
                                inject_bullets = `
                                <div class="row mt-2 closestsinglesbullets">
                                    <div class="col-md-11 pe-0">
                                        <div class="snow-editor" id="${uniqueEditorId}" style="height: 50px;"></div>
                                        <input type="hidden" name="bullets_name[]" class="current_bullets_name">
                                    </div>
                                </div>`;
                            } else {
                                inject_bullets = `
                                <div class="row mt-2 closestsinglesbullets">
                                    <div class="col-md-11 pe-0">
                                        <div class="snow-editor" id="${uniqueEditorId}" style="height: 50px;"></div>
                                        <input type="hidden" name="bullets_name[]" class="current_bullets_name">
                                    </div>
                                    <div class="col-md-1 d-flex justify-content-end">
                                        <button type="button" class="btn btn-soft-danger" onclick="delete_bullets(event)">-</button>
                                    </div>
                                </div>`;
                            }
                            // ----------------

                            $('#bullet_point_dyn').append(inject_bullets);
                            var b_quill = new Quill(`#${uniqueEditorId}`, {
                                theme: 'snow',
                                placeholder: 'Enter bullets',
                            });
                            b_quill.root.innerHTML = bullet;
                            b_quill.on('text-change', function(delta, source) {
                                var justHtml = b_quill.root.innerHTML;
                                // console.log(justHtml);
                                $(`#${uniqueEditorId}`).next(
                                    '.current_bullets_name').val(justHtml);
                            });
                        });
                        // console.log(data.spec);
                        var specification = data.spec;
                        $('#prod_spec_dyn').html('');
                        specification.forEach(function(spec, index) {
                            let inject_sepc = `<div class="row mt-2 closestsinglesspecification">
                                        <div class="col-md-4">
                                            <div>
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="${spec.name}" name="prod_specificaiton[]"
                                                        placeholder="Specification Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-7 pe-0">
                                            <div class="">
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="${spec.description}" name="prod_specificaiton_desc[]" placeholder="Specification Description">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_specification(event)">
                                            -</button>
                                        </div>
                                    </div>`;
                            $('#prod_spec_dyn').append(inject_sepc);
                        });
                        // console.log(data.addinfo);
                        var addInfo = data.addinfo;
                        console.log(addInfo);
                        $('#prod_add_info_dyn').html('');
                        addInfo.forEach(function(info, index) {
                            let inject_addinfo = `<div class="row mt-2 closestsinglesadd_info">
                                        <div class="col-md-4">
                                            <div>
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="${info.addInfo}" name="prod_add_info[]"
                                                        placeholder="Additional Information Name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-7 pe-0">
                                            <div class="">
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize" value="${info.description}" name="prod_add_info_desc[]" placeholder="Additional Information Description">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_add_info(event)">
                                            -</button>
                                        </div>
                                    </div>`;
                            $('#prod_add_info_dyn').append(inject_addinfo);
                        })

                    }
                });
            });
            // $(document).ready(function () {
            //     $('#meta_keywords').select2({
            //         tags:true,
            //     });
            // });
        });
    </script>
    <script>
        $('.code-switcher').change(function() {
            var checked = $(this).prop('checked');
            if (checked) {
                $('#upSellingSection').removeClass('d-none');
                $('#upSellingSectionBtn').prop('checked', true);
                $('.hidden-na-field').remove();
                console.log("in checked part");
                console.log($('#clonee').val().length);
                console.log($('#clonee option:selected').val());
            } else {
                $('#upSellingSection').addClass('d-none');
                $('#upSellingSectionBtn').prop('checked', false);
                console.log($('#clonee option:selected').val());
                $('#clonee').val(null).trigger('change');
                $('#clonee option:selected').prop('selected', false);
                $('.hidden-na-field').remove();
                $('<input>').attr({
                    type: 'hidden',
                    name: 'upselling_select1[]',
                    value: 'NA',
                    class: 'hidden-na-field',
                }).appendTo('#upSellingSection');
            }
        });
    </script>
@endsection
