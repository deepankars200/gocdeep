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
                        <h4 class="mb-sm-0">Create Article</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Articles</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Articles</a></li>
                                <li class="breadcrumb-item active">Add Article</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form action="#" method="POST" id="createBlogForm" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Article Title <span class="text-danger">*</span></label>
                                    {{-- <div class="snow-editor" id="blog_name" style="height: 100px;"> --}}
                                    {{-- </div> --}}
                                    <input type="text" class="form-control text-capitalize" id="current_blog_name"
                                        value="" name="blog_name" placeholder="Enter article title" maxlength="60">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Article Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="blog_slug"
                                            name="blog_slug" aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label>Article Content <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="blog_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="blog_description" id="current_blog">
                                </div>
                                <div>

                                    <label for="basic-url" class="form-label">Article Boiler Text </label>
                                    <div class="input-group">
                                        <textarea name="boiler_text" id="" cols="127%" rows="3" class="form-control" minlength="100"
                                            maxlength="200"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Article Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <h5 class="fs-14 mb-1">Article Image <span class="text-danger">*</span></h5>
                                    <p class="text-muted">Include a Article image.(recommended size 865*865 px)</p>
                                    <input type="file" class="filepond filepond-input-multiple" name="blog_image"
                                        id="blog_image" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                    <input type="file" class="image-upload" name="image_upload" id="image_field" hidden>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Alternative
                                                Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter image Alterenative Name" id="alt_name" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-visibility-input" class="form-label">
                                                Author <span class="text-danger">*</span></label>
                                            <select class="form-select js-example-templating" id="author"
                                                name="author_id">
                                                <?php
                                                $all_Author = get_all_Author();
                                                // dd($all_Author);
                                                ?>
                                                <option value="{{ Auth::user()->u_id }}" selected>{{ Auth::user()->name }}
                                                </option>
                                                @forelse ($all_Author as $author_list)
                                                    <option value="{{ $author_list->u_id }}">
                                                        {{ $author_list->name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control" placeholder="Enter image source"
                                                id="img_source" name="img_source">
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        {{--  --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add Article Details </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="md-3">
                                                    <label for="choices-publish-status-input" class="form-label">
                                                        Interest <span class="text-danger">*</span></label>
                                                    <select class="form-select js-example-templating" id="interest_id"
                                                        name="interest_id[]" multiple>
                                                        @php
                                                            $get_all_publish_interest = get_all_publish_interest();
                                                        @endphp
                                                        @forelse ($get_all_publish_interest as $interest)
                                                            <option value="{{ $interest->interest_id }}"
                                                                data-image="{{ asset('assets/interest_image_thumbnails') . '/' . $interest->interest_thumbnail }}">
                                                                {{ $interest->interest_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-visibility-input" class="form-label">
                                                        Category <span class="text-danger">*</span></label>
                                                    <select class="form-select js-example-templating"
                                                        id="parent_category_id" name="category_id">
                                                        <option value="0" selected>Select Category</option>
                                                        @php
                                                            $get_all_category = get_all_blog_category();
                                                        @endphp
                                                        @forelse ($get_all_category as $category_list)
                                                            <option value="{{ $category_list->category_id }}"
                                                                data-image="{{ asset('assets/blog_category_image_thumbnails') . '/' . $category_list->category_thumbnail }}">
                                                                {{ $category_list->category_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">
                                                Category</label>

                                            @php
                                                $get_all_category = get_all_blog_category();
                                            @endphp
                                            <select class="form-select" id="parent_category_id" name="category_id"
                                                data-choices data-choices-search-false>
                                                <option value="0" selected>Select Category</option>
                                                @forelse ($get_all_category as $category_list)
                                                    <option value="{{ $category_list->category_id }}">
                                                        {{ $category_list->category_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>

                                    </div> --}}
                                    <div class="col-md-6" hidden>
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Status
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="category_visibility"
                                                name="category_visibility" data-choices data-choices-search-false>
                                                <option value="publish">Publish</option>
                                                <option value="pending" selected>Pending</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Allow
                                                        Comments
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="allow_comments" name="allow_comments"
                                                        data-choices data-choices-search-false>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No" selected>No</option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Approve
                                                        Comments
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="approve_comments"
                                                        name="approve_comments" data-choices data-choices-search-false>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No" selected>No</option>
                                                    </select>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--  --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Additional Data</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Tag <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control js-example-basic-multiple1" multiple
                                                name="tags[]" id="tags" placeholder="Enter tags" type="text"
                                                value=""></select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="row">
                                            {{-- header --}}
                                            <div class="col-md-4" hidden>
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Header
                                                        position
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="header" name="header"
                                                        data-choices data-choices-search-false>
                                                        <option value="0" selected>No</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- feature --}}
                                            <div class="col-md-4" hidden>
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">feature
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="feature" name="feature"
                                                        data-choices data-choices-search-false>
                                                        <option value="0" selected>No</option>
                                                        <option value="1">Yes</option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Top Read
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="top_read" name="top_read"
                                                        data-choices data-choices-search-false>
                                                        <option value="No" selected>No</option>
                                                        <option value="Yes">Yes</option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">
                                                        Endrosement</label>
        
                                                    @php
                                                        $get_all_endros_category = get_all_endros_category();
                                                        // dd($get_all_endros_category);
                                                    @endphp
                                                        <select class="form-select js-example-templating" id="endros_category"
                                                        name="endros_category[]" multiple>
                                                        @forelse ($get_all_endros_category as $category_list)
                                                            <option value="{{ $category_list->pb_category }}" data-id="{{ $category_list->pb_cat_id }}">
                                                                {{ $category_list->pb_category }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- date time start --}}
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
                                            <input type="text" id="category_publish_date" name="blog_publish_date"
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
                        {{-- date time end --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><label>Reference Content <span
                                            class="text-danger">*</span></label> </h5>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="snow-editor" id="reference_description" style="height: 400px;">

                                        </div>
                                        <input type="hidden" name="reference_description" id="current_reference">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Disclaimer Content <span class="text-danger">*</span></h5>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="snow-editor" id="disclaimer_description" style="height: 400px;">

                                        </div>
                                        <input type="hidden" name="disclaimer_description" id="current_disclaimer">
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- end card body -->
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
                                                placeholder="Enter meta title" id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags"
                                                type="text"></select>
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <div>
                                    <label class="form-label" for="meta-description-input">Meta
                                        Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" required
                                        placeholder="Enter meta description" rows="3"></textarea>
                                </div>
                            </div>
                            <!-- end card body -->
                            <div class="card text-center">
                                <div class="mt-4 mb-4">
                                    {{-- <button type="reset"
                                        class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    <a class="btn btn-outline-danger waves-effect waves-light me-2"
                                        href="{{ route('manage_blogs') }}">Cancel</a>
                                    <button type="submit" class="btn btn-info w-lg me-2" id="create_drf_blogs">Save as
                                        Draft</button>
                                    {{-- <button type="submit" class="btn btn-info w-lg" id="">Publish
                                        Blog</button> --}}
                                    <button type="button" class="btn btn-info w-lg me-3"
                                        onclick="openFullPreview(event)" id="preview_blogs">Preview & Proceed
                                    </button>
                                </div>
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
        </div>
    </div>
    {{-- prv modal start --}}
    <div class="modal fade" id="previewProductModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header justify-content-end">
                    <button type="button" class="btn w-sm btn-info mx-2" id="downloadPreview">Download</button>
                    {{-- <i class="fa-light fa-download btn btn-light" id="downloadPreview"></i> --}}
                    <button type="button" class="btn w-sm btn-info mx-2" onclick="schDateTime(event)">Scheduled</button>
                    <button type="button" class="btn w-sm btn-info mx-2" id="create_publish_blogs">Publish</button>
                    <i class="ri-pencil-fill align-bottom btn btn-light" id="firstModelcancel(event)"
                        data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body" id="previewProduct">
                </div>
            </div>
        </div>
    </div>
    {{-- prv modal end --}}
    {{-- sch date modal start --}}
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
                    {{-- <input type="text" id="category_publish_date" name="blog_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time> --}}
                    <input type="text" id="product_publish_date" name="blog_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="create_sch_blogs">Create</button>
                </div>
            </div>
        </div>
    </div>
    {{-- sch date modal end --}}
    <input type="hidden" name="checkfile" id="checkfile" value="No">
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
        $(document).on('keyup', '#current_blog_name', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                // return text.split(" ").join("-").toLowerCase();
                return text
                    .replace(/\/{2,}/g, '&') 
                    .replace(/\//g, '-') 
                    .replace(/\s+/g, '-') 
                    .toLowerCase();
            }
            if ($('#current_blog_name').val !== '') {
                $('#current_blog_name').val(makeEachLetterOfWordCapitalize($(this).val()));
                // console.log("updating");
                // $('#blog_slug').val(makeSlug($(this).val()));
                let slug = makeSlug($(this).val());
                $.ajax({
                    url: '/admin/check-slug',
                    type: 'GET',
                    data: {
                        slug: slug
                    },
                    success: function(response) {
                        if (response.exists) {
                            slug += '-' + Math.random().toString(36).substring(7);
                        }
                        $('#blog_slug').val(slug);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });

        $(document).ready(function() {

            $('#category_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
        $(document).ready(function() {

            $('#product_publish_date').flatpickr({
                minDate: "today",
                enableTime: true,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        FilePond.registerPlugin(

            // encodes the file as base64 data
            FilePondPluginFileEncode,

            // validates the size of the file
            FilePondPluginFileValidateSize,

            FilePondPluginFileValidateType,

            // corrects mobile image orientation
            FilePondPluginImageExifOrientation,

            // previews dropped images
            FilePondPluginImagePreview
        );
        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['image/*'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
            onaddfile: (error, file) => {
                $('#checkfile').val("Yes");
            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
            }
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
        var quill = new Quill('#blog_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Article Content Mention a concise summary of the article.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_blog').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/article/");
        });

        var quill1 = new Quill('#reference_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Reference Content Mention a concise summary of the article.',
        });
        quill1.on('text-change', function(delta, source) {
            var justHtml = quill1.root.innerHTML;
            $('#current_reference').val(justHtml);
        });

        // var quill2 = new Quill('#disclaimer_description', {
        //     modules: {
        //         toolbar: toolbarOptions
        //     },
        //     theme: 'snow',
        //     placeholder: 'Enter Disclaimer Content Mention a concise summary of the article.',
        // });
        // quill2.on('text-change', function(delta, source) {
        //     var justHtml = quill2.root.innerHTML;
        //     $('#current_disclaimer').val(justHtml);
        // });

        // var quil1 = new Quill('#blog_name', {
        //     modules: {
        //         toolbar: toolbarOptions1
        //     },
        //     theme: 'snow',
        //     placeholder: 'Enter blog title.',
        // });
        // quil1.on('text-change', function(delta, source) {
        //     var justHtml = quil1.root.innerHTML;
        //     var plainText = $(justHtml).text();
        //     $('#current_blog_name').val(justHtml);
        // });
    </script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tagsInput = document.getElementById('tags');

            // Fetch the choices from the backend
            fetch('{{ route('retrive_tags') }}')
                .then(response => response.json())
                .then(data => {
                    const choices = new Choices(tagsInput, {
                        removeItemButton: true,
                        duplicateItemsAllowed: false,
                        addItems: true,
                        placeholderValue: 'Enter tags',
                        searchPlaceholderValue: 'Search tags',
                        choices: data
                    });
                })
                .catch(error => {
                    console.error('Error fetching tags:', error);
                });
        });
    </script> --}}

    <script>
        $(document).ready(function() {
            $('#create_publish_blogs').click(function(e) {
                e.preventDefault();
                // var htmlContent = quil1.root.innerHTML;
                // var plainTextContent = $(htmlContent).text();
                if ($('#current_blog_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog_name').focus();
                } else if ($('#blog_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_slug').focus();
                } else if ($('#current_blog').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                    Snackbar.show({
                        text: 'Please Enter Blog Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#parent_category_id').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Blog Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_image').focus();
                } else if ($('#category_visibility').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Status To Continue',
                        pos: 'bottom-center'
                    });
                    $('#category_visibility').focus();
                } else if ($('#tags').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Tag To Continue',
                        pos: 'bottom-center'
                    });
                    $('#tags').focus();
                } else if ($('#category_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Category Publish Date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#category_publish_date').focus();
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
                    // $('#blog_image').val();
                    // console.log($('#blog_image').get(0).files.length);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#createBlogForm')[0]);
                    formData.append('category_visibility', 'publish');
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_blog_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-blogs?success=added"
                            }
                        }
                    });
                    // $(this).parents('form').submit();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#create_drf_blogs').click(function(e) {
                e.preventDefault();
                // var htmlContent = quil1.root.innerHTML;
                // var plainTextContent = $(htmlContent).text();
                if ($('#current_blog_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog_name').focus();
                } else if ($('#blog_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_slug').focus();
                } else {
                    // $('#blog_image').val();
                    // console.log($('#blog_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    // $(this).parents('form').submit();
                    var formData = new FormData($('#createBlogForm')[0]);
                    formData.append('category_visibility', 'draft');
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_blog_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-blogs?success=added"
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#create_sch_blogs').click(function(e) {
                e.preventDefault();
                var blogPublishDate = $('#SchDateModal #product_publish_date').val();
                console.log(blogPublishDate);
                // var htmlContent = quil1.root.innerHTML;
                // var plainTextContent = $(htmlContent).text();
                $('#category_publish_date').val(blogPublishDate);
                if ($('#current_blog_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog_name').focus();
                } else if ($('#blog_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_slug').focus();
                } else if ($('#current_blog').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                    Snackbar.show({
                        text: 'Please Enter Blog Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#parent_category_id').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Blog Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_image').focus();
                } else if ($('#category_visibility').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Status To Continue',
                        pos: 'bottom-center'
                    });
                    $('#category_visibility').focus();
                } else if ($('#tags').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Tag To Continue',
                        pos: 'bottom-center'
                    });
                    $('#tags').focus();
                } else if ($('#category_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Category Publish Date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#category_publish_date').focus();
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
                }  else if ($('#product_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Scheduled date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#product_publish_date').focus();
                }else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#createBlogForm')[0]);
                    formData.append('category_visibility', 'scheduled');
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_blog_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-blogs?success=added"
                            }
                        }
                    });
                    // $(this).parents('form').submit();
                }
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
@endsection
