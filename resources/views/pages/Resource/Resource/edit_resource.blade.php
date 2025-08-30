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
                        <h4 class="mb-sm-0">Edit Resource</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Resource</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Resource</a></li>
                                <li class="breadcrumb-item active">Edit Resource</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <form action="#" method="POST" id="createResourceForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_resource_id" value="{{ Crypt::encryptString($resource->res_id) }}">
                <input type="hidden" class="form-control text-capitalize" value="{{ isset($source) ? $source : null }}"
                    name="source_name" placeholder="Source name">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Resource Title <span class="text-danger">*</span></label>
                                    {{-- <div class="snow-editor" id="blog_name" style="height: 100px;"> --}}
                                    {{-- </div> --}}
                                    <input type="text" class="form-control text-capitalize"
                                        value="{{ $resource->res_title }}" id="current_resource_name" name="resource_name"
                                        placeholder="Enter resource title">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Resource Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="resource_slug"
                                            name="resource_slug" value="{{ $resource->res_slug }}"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Resource Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="resource_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="resource_description" id="current_resource">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Article Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Article Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a Article image.(recommended size 865*865 px)</p>
                                        </div>

                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/resource_image_thumbnails') }}/{{ $resource->res_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/resource_image') }}/{{ $resource->res_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="resource_image"
                                        id="resource_image" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Alternative
                                                Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter image Alterenative Name"
                                                value="{{ $resource->res_alt_name }}" id="alt_name" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control" placeholder="Enter image source"
                                                value="{{ $resource->res_img_source }}" id="img_source"
                                                name="img_source">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--  --}}
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Add Resource Details </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="choices-publish-visibility-input" class="form-label">
                                                            Category <span class="text-danger">*</span></label>
                                                        {{-- <select class="form-select js-example-templating"
                                                            id="parent_category_id" name="category_id">
                                                            <option value="0" selected>Select Category</option>
                                                            @php
                                                                $get_all_category = get_all_resource_category();
                                                            @endphp
                                                            @forelse ($get_all_category as $category_list)
                                                                <option value="{{ $category_list->res_category_id }}"
                                                                    {{ $resource->res_category_id == $category_list->res_category_id ? 'selected' : '' }}
                                                                    data-image="{{ asset('assets/resource_category_image_thumbnails') . '/' . $category_list->res_category_thumbnail }}">
                                                                    {{ $category_list->res_category_name }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select> --}}
                                                        <select class="form-select js-example-templating"
                                                            id="parent_category_id" name="category_id[]" multiple>
                                                            @php
                                                                $get_all_category = get_all_resource_category();
                                                            @endphp
                                                            @forelse ($get_all_category as $category_list)
                                                                <option value="{{ $category_list->res_category_id }}"
                                                                    {{ in_array($category_list->res_category_id, explode(',', $resource->res_category_id)) ? 'selected' : '' }}
                                                                    data-image="{{ asset('assets/resource_category_image_thumbnails') . '/' . $category_list->res_category_thumbnail }}">
                                                                    {{ $category_list->res_category_name }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="meta-title-input">File</label>
                                                        @if ($resource->file)
                                                            <p id="extend_file">{{ $resource->file }}</p>
                                                        @endif
                                                        <input type="file" class="form-control"
                                                            placeholder="Enter file name" id="file" name="file">
                                                    </div>
                                                </div>
                                                {{-- <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="meta-title-input">File Name
                                                        </label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Enter file name" id="file_name"
                                                            value="{{ $resource->res_file_name }}" name="file_name">
                                                    </div>
                                                </div> --}}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="meta-title-input">File Name
                                                    </label>
                                                    <input type="text" class="form-control"
                                                        placeholder="Enter file name" id="file_name"
                                                        value="{{ $resource->res_file_name }}" name="file_name">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="meta-title-input">Page Count </label>
                                                    <input type="text" class="form-control"
                                                        placeholder="Enter Page Count" id="page_count"
                                                        value="{{ $resource->res_page_count }}" name="page_count">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label>Resource attribute</label>

                                            <div class="snow-editor" id="resource_attribute" style="height: 400px;">

                                            </div>
                                            <input type="hidden" name="resource_attribute"
                                                id="current_resource_attribute">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">

                                </div>
                            </div>
                            {{--  --}}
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
                                                <input type="text" id="resource_publish_date"
                                                    name="resource_publish_date" class="form-control"
                                                    placeholder="Enter publish date"
                                                    value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                    data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                                <input type="text" class="form-control d-none" id="parent_date_picker"
                                                    value="{{ now_date_and_time() }}" style="cursor:not-allowed"
                                                    disabled>

                                            </div>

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
                                                <input type="text" class="form-control text-capitalize"
                                                    placeholder="Enter meta title" id="page_title"
                                                    value="{{ $resource->res_meta_title }}" name="page_title">
                                            </div>
                                        </div>
                                        <!-- end col -->

                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="meta-keywords-input">Meta
                                                    Keywords <span class="text-danger">*</span></label>
                                                {{-- <input class="form-control" name="meta_keywords" id="meta_keywords"
                                                    data-choices data-choices-multiple-remove="true"
                                                    placeholder="Enter tags" type="text"
                                                    value="{{ $resource->res_meta_keywords }}" /> --}}
                                                <select class="form-control js-example-basic-multiple1"
                                                    name="meta_keywords[]" id="meta_keywords" multiple
                                                    placeholder="Enter tags" type="text">
                                                    @if ($resource->res_meta_keywords)
                                                        @foreach (explode(',', $resource->res_meta_keywords) as $keyword)
                                                            <option value="{{ $keyword }}" selected>
                                                                {{ $keyword }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <!-- end col -->
                                    </div>
                                    <div>
                                        <label class="form-label" for="meta-description-input">Meta
                                            Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="meta_description" name="meta_description" required
                                            placeholder="Enter meta description" rows="3">{{ $resource->res_meta_description }}</textarea>
                                    </div>
                                </div>
                                <!-- end card body -->
                                <div class="card">
                                    <div class="d-flex justify-content-between">
                                        <div class="mt-4 mb-4 ms-3">
                                            @if (isset($source) && $source == 'userResource_page')
                                                <a class="btn btn-outline-danger waves-effect waves-light"
                                                    href="{{ route('manage_user_resource') }}">Cancel</a>
                                            @else
                                                <a class="btn btn-outline-danger waves-effect waves-light"
                                                    href="{{ route('manage_resource') }}">Cancel</a>
                                            @endif
                                        </div>
                                        <div class="mt-4 mb-4">
                                            <a class="btn btn-outline-secondary waves-effect waves-light me-2"
                                                href="{{ route('add_resource') }}">Clear Form</a>
                                            <button type="button" class="btn btn-info w-lg me-3"
                                                id="update_draft">Update & Draft</button>
                                            <button type="button" class="btn btn-info w-lg me-3"
                                                onclick="schDateTime(event)">Update & Schedule</button>
                                            <button type="button" class="btn btn-info w-lg me-3" id="update_pub">Update
                                                & Publish</button>
                                        </div>
                                    </div>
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
    {{-- sch date modal start --}}
    <div class="modal fade" id="SchDateModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                {{-- <div class="justify-content-center">Add Date & Time </div> --}}
                <div class="modal-header justify-content-end" data-bs-dismiss="modal">
                    <i class="ri-pencil-fill align-bottom btn btn-light"></i>
                </div>
                <div class="modal-body">
                    <label class="form-label px-2">Add Date & Time </label>
                    <input type="text" id="category_publish_date" name="resource_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($resource->res_publish_dt ? $resource->res_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="update_sch">Update & Scheduled</button>
                </div>
            </div>
        </div>
    </div>
    {{-- sch date modal end --}}
    @if ($resource->res_thumbnail == '')
        <input type="hidden" name="checkfile" id="checkfile" value="No">
    @else
        <input type="hidden" name="checkfile" id="checkfile" value="Yes">
    @endif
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
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        $(document).on('keyup', '#current_resource_name', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }
            if ($('#current_resource_name').val !== '') {
                $('#current_resource_name').val($(this).val());
                console.log("updating");
                $('#resource_slug').val(makeSlug($(this).val()));
            }
        });
        // $(document).ready(function() {

        //     $('#category_publish_date').flatpickr({
        //         minDate: "today",
        //         enableTime: false,
        //         dateFormat: "d M Y H:i",
        //         // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
        //     });
        // });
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
        var quill = new Quill('#resource_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Resource Content Mention a concise summary of the Resource.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_resource').val(justHtml);
        });
        quill.root.innerHTML = `{!! $resource->res_description !!}`;

        var quill1 = new Quill('#resource_attribute', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Resource Content Mention a concise summary of the Resource.',
        });
        quill1.on('text-change', function(delta, source) {
            var justHtml = quill1.root.innerHTML;
            $('#current_resource_attribute').val(justHtml);
        });
        quill1.root.innerHTML = `{!! $resource->res_attributes !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/resource/");
        });
    </script>
    <script>
        function schDateTime(e) {
            var dtPreview = new bootstrap.Modal(document.getElementById('SchDateModal'), {
                keyboard: false
            });
            dtPreview.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#update_draft').click(function(e) {
                e.preventDefault();
                if ($('#current_resource_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_resource_name').focus();
                } else if ($('#resource_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#resource_slug').focus();
                } else {
                    // console.log("passed");
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    // $(this).parents('form').submit();
                    var formData = new FormData($('#createResourceForm')[0]);
                    formData.append('resource_visibility', 'draft');
                    $.ajax({
                        type: "POST",
                        url: "{{ route('edit_resource_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-resource?success=modified"
                            } else if (response.status == 201) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-user-resource?success=modified"
                            } else {
                                console.log(response.status);
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#update_pub').click(function(e) {
                e.preventDefault();
                console.log($('#extend_file').text());
                if ($('#current_resource_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_resource_name').focus();
                } else if ($('#resource_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#resource_slug').focus();
                } else if ($('#current_resource').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_resource').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Resource Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#resource_image').focus();
                } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                    Snackbar.show({
                        text: 'Please Enter Resource Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#parent_category_id').focus();
                } else if ($('#file_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter File To Continue',
                        pos: 'bottom-center'
                    });
                    $('#file_name').focus();
                } else if ($('#file').val() == "" && $('#extend_file').text() == "") {
                    Snackbar.show({
                        text: 'Please Enter File To Continue',
                        pos: 'bottom-center'
                    });
                    $('#file').focus();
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
                    // console.log("passed in publish creation");
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#createResourceForm')[0]);
                    formData.append('resource_visibility', 'published');
                    $.ajax({
                        type: "POST",
                        url: "{{ route('edit_resource_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-resource?success=modified"
                            } else if (response.status == 201) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-user-resource?success=modified"
                            } else {
                                console.log(response);
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#update_sch').click(function(e) {
                e.preventDefault();
                var resourcePublishDate = $('#SchDateModal #category_publish_date').val();
                $('#resource_publish_date').val(resourcePublishDate);
                if ($('#current_resource_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_resource_name').focus();
                } else if ($('#resource_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#resource_slug').focus();
                } else if ($('#current_resource').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Resource Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_resource').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Resource Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#resource_image').focus();
                } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                    Snackbar.show({
                        text: 'Please Enter Resource Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#parent_category_id').focus();
                } else if ($('#file_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter File To Continue',
                        pos: 'bottom-center'
                    });
                    $('#file_name').focus();
                } else if ($('#file').val() == "" && $('#extend_file').text() == "") {
                    Snackbar.show({
                        text: 'Please Enter File To Continue',
                        pos: 'bottom-center'
                    });
                    $('#file').focus();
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
                    // console.log("passed in sch creation");
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#createResourceForm')[0]);
                    formData.append('resource_visibility', 'scheduled');
                    $.ajax({
                        type: "POST",
                        url: "{{ route('edit_resource_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-resource?success=modified"
                            } else if (response.status == 201) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-user-resource?success=modified"
                            } else {
                                console.log(response.status);
                            }
                        }
                    });
                }
            });
        });
    </script>
@endsection
