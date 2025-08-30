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
                        <h4 class="mb-sm-0">Create Resource Category</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Resource</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_resource_category') }}">Manage
                                        Category</a>
                                </li>
                                <li class="breadcrumb-item active">Add Resource Category</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            {{-- form start --}}
            <form action="{{ route('add_category_resource_post') }}" method="POST" id="createResourceCategoryForm"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="category_name">Category Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="category_name"
                                        value="" name="category_name" placeholder="Enter category">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Category Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="category_slug"
                                            name="category_slug" aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Category Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="category_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="category_description" id="current_category">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Category Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <h5 class="fs-14 mb-1">Category Image <span class="text-danger">*</span></h5>
                                    <p class="text-muted">Include a category image.</p>
                                    <input type="file" class="filepond filepond-input-multiple" name="category_image"
                                        id="category_image" data-allow-reorder="true" data-max-file-size="3MB"
                                        data-max-files="1">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Alternative
                                                Name </label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter image Alterenative Name" id="alt_name" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control"
                                                placeholder="Enter image source" id="img_source" name="img_source">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                        {{-- publish start --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Parent
                                                Category</label>

                                            @php
                                                $get_all_resource_category = get_all_resource_category();
                                                // dd($get_all_resource_category);
                                            @endphp
                                            <select class="form-select" id="parent_category_id" name="parent_category_id"
                                                data-choices data-choices-search-false>
                                                <option value="0" selected>Select Parent Category</option>
                                                @forelse ($get_all_resource_category as $category_list)
                                                    <option value="{{ $category_list->res_category_id }}">
                                                        {{ $category_list->res_category_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6" hidden>
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="category_visibility" name="category_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" selected>Public</option>
                                                <option value="No">Hidden</option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row" hidden>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="category_status" name="category_status"
                                                data-choices data-choices-search-false>
                                                <option value="Published" selected>Published</option>
                                                <option value="Scheduled">Scheduled</option>
                                                <option value="Draft">Draft</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6" hidden>
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="category_publish_date" name="category_publish_date"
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
                        {{-- publish start end --}}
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
                                            <input class="form-control" name="meta_keywords" id="meta_keywords"
                                                data-choices data-choices-multiple-remove="true" placeholder="Enter tags"
                                                type="text" value="" />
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
                        </div>
                        <!-- end card -->
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                {{-- <button type="reset"
                                    class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                <a class="btn btn-outline-danger waves-effect waves-light"
                                    href="{{ route('manage_resource_category') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="create_resource_category">Create
                                    Category</button>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->
                    <input type="hidden" name="checkfile" id="checkfile" value="No">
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
                    <!-- end col -->
                </div>
                <!-- end row -->
            </form>
            {{-- form end --}}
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
        $(document).on('keyup', '#category_name', function(e) {
            if ($('#category_name').val() !== '') {
                $('#category_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#category_slug').val(makeSlug($(this).val()))
            }
        });
        const makeEachLetterOfWordCapitalize = (text) => {
            return text.split(" ").map(part => {
                if (part.length > 0)
                    return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
            }).join(" ");
        }
        const makeSlug = (text) => {
            return text.split(" ").join("-").toLowerCase()
        }
    </script>
    <script>
        var quill = new Quill('#category_description', {
            theme: 'snow',
            placeholder: 'Enter category description Mention a concise summary of the category.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_category').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/resource-category/");
        });
    </script>
     <script>
        $('#category_status').change(function(e) {
            if ($(this).val() == "Draft") {
                $('#parent_date_picker').removeClass('d-none');
                $('#category_publish_date').addClass('d-none');
                $('#create_category').text('Save Draft');
            } else if ($(this).val() == "Scheduled") {
                $('#parent_date_picker').addClass('d-none');
                $('#category_publish_date').removeClass('d-none');
                $('#create_category').text('Schedule Category');
                $('#category_publish_date').flatpickr({
                    minDate: "today",
                    enableTime: true,
                    dateFormat: "d M Y H:i",
                });
            } else {
                $('#create_category').text('Create Category');
                $('#parent_date_picker').addClass('d-none');
                $('#category_publish_date').removeClass('d-none');
                $('#category_publish_date').flatpickr({
                    minDate: "today",
                    maxDate: "today",
                    enableTime: false,
                    dateFormat: "d M Y H:i",
                });
            }
        });
    </script>
    <script>
        $('#create_resource_category').click(function(e) {
            e.preventDefault();
            if ($('#category_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Category Name To Continue',
                    pos: 'bottom-center'
                });
                $('#category_name').focus();
            } else if ($('#category_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Category Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#category_slug').focus();
            } else if ($('#current_category').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Category Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_category').focus();
            } else if ($('#checkfile').val() == "No") {
                Snackbar.show({
                    text: 'Please Enter resource category Image To Continue',
                    pos: 'bottom-center'
                });
                $('#category_image').focus();
            } else if ($('#category_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Category Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#category_visibility').focus();
            } else if ($('#category_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Category Status To Continue',
                    pos: 'bottom-center'
                });
                $('#category_status').focus();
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
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                $(this).parents('form').submit();
            }
        });
    </script>
@endsection
