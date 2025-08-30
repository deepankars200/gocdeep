@extends('master-layout')
@section('page-content')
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
                        <h4 class="mb-sm-0">Edit Interest</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('manage_interest') }}">Manage Interest</a>
                                </li>
                                <li class="breadcrumb-item active">Edit Interest</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            @php
                // dd($interest);
            @endphp
            <!-- end page title -->
            <form action="#" method="POST" id="createInterestForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_interest_id" value="{{ Crypt::encryptString($interest->interest_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="category_name">Interest Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="interest_name"
                                        value="{{ $interest->interest_name }}" name="interest_name"
                                        placeholder="Enter interest">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Interest Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="interest_slug"
                                            name="interest_slug" value="{{ $interest->interest_slug }}"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Interest Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="interest_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="interest_description" id="current_interest">
                                </div>
                            </div>
                        </div>
                        {{-- <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Interest Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <h5 class="fs-14 mb-1">Interest Image <span class="text-danger">*</span></h5>
                                    <p class="text-muted">Include a Interest image.</p>
                                    <input type="file" class="filepond filepond-input-multiple" name="interest_image"
                                        id="interest_image" data-allow-reorder="true" data-max-file-size="3MB"
                                        data-max-files="1">
                                </div>
                            </div>
                        </div> --}}

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Interest Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Interest Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a Interest image.</p>
                                        </div>
                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/interest_image_thumbnails') }}/{{ $interest->interest_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/interest_image') }}/{{ $interest->interest_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>

                                        </div>

                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="interest_image"
                                        id="interest_image" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Alternative
                                                Name </label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter image Alterenative Name" value="{{$interest->thumbnail_alt_name}}" id="alt_name" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control"
                                                placeholder="Enter image source" id="img_source" value="{{$interest->image_source}}" name="img_source">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Parent
                                                Interest</label>

                                            @php
                                                $get_all_interest = get_all_interest();
                                            @endphp
                                            <select class="form-select" id="parent_category_id" name="parent_interest_id"
                                                data-choices data-choices-search-false>
                                                <option value="0" selected>Select Parent Interest</option>
                                                @forelse ($get_all_interest as $interest_list)
                                                    <option value="{{ $interest_list->interest_id }}"
                                                        {{ $interest_list->interest_id == $interest->interest_parent_id ? 'selected' : '' }}>
                                                        {{ $interest_list->interest_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6" hidden>
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="category_visibility"
                                                name="interest_visibility" data-choices data-choices-search-false>
                                                <option value="Yes" selected>Public</option>
                                                <option value="No">Hidden</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6" hidden>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Status
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="category_status"
                                                        name="interest_status" data-choices data-choices-search-false>
                                                        <option value="Published" selected>Published</option>
                                                        <option value="Scheduled">Scheduled</option>
                                                        <option value="Draft">Draft</option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div>
                                                    <label for="datepicker-publish-input" class="form-label">Publish Date
                                                        &
                                                        Time <span class="text-danger">*</span></label>
                                                    <input type="text" id="category_publish_date"
                                                        name="interest_publish_date" class="form-control"
                                                        placeholder="Enter publish date"
                                                        value="{{ $interest->interest_publish_date }}"
                                                        data-provider="flatpickr" data-date-format="d M Y"
                                                        data-enable-time>

                                                </div>
                                            </div>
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
                                                value="{{ $interest->interest_page_title }}"
                                                placeholder="Enter meta title" id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            <input class="form-control" name="meta_keywords" id="meta_keywords"
                                                value="{{ $interest->interest_meta_keywords }}" data-choices
                                                data-choices-multiple-remove="true" placeholder="Enter tags"
                                                type="text" value="" />
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <div>
                                    <label class="form-label" for="meta-description-input">Meta
                                        Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" required
                                        placeholder="Enter meta description" rows="3">{{ $interest->interest_meta_desc }}</textarea>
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
                                    href="{{ route('manage_interest') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="update_drf_interest">Update Draft
                                    Interest</button>
                                <button type="submit" class="btn btn-info w-lg" id="update_pub_interest">Update Publish
                                    Interest</button>

                            </div>
                        </div>
                    </div>
                    <!-- end col -->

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
            <input type="hidden" name="checkfile" id="checkfile" value="No">
        </div>
    </div>
@endsection
@section('script')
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
        $(document).on('keyup', '#interest_name', function(e) {
            if ($('#interest_name').val() !== '') {
                $('#interest_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#interest_slug').val(makeSlug($(this).val()))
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
        $(document).ready(function() {

            $('#category_publish_date').flatpickr({
                minDate: "today",
                maxDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        var quill = new Quill('#interest_description', {
            theme: 'snow',
            placeholder: 'Enter interest description Mention a concise summary of the interest.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_interest').val(justHtml);
        });
        quill.root.innerHTML = `{!! $interest->interest_desc !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/interest/");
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
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_drf_interest', function(e) {
            e.preventDefault();
            // category_description
            var htmlContent = quill.root.innerHTML;
            var plainTextContent = $(htmlContent).text();
            $('#category_publish_date').val("");
            if ($('#interest_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Interest Name To Continue',
                    pos: 'bottom-center'
                });
                $('#interest_name').focus();
            } else if ($('#interest_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Interest Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#interest_slug').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                // $(this).parents('form').submit();
                var formData = new FormData($('#createInterestForm')[0]);
                formData.append('interest_status', 'Draft');
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_interest_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-interest?success=modified"
                        }
                    }
                });
            }
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_pub_interest', function(e) {
            e.preventDefault();
            // category_description
            var htmlContent = quill.root.innerHTML;
            var plainTextContent = $(htmlContent).text();
            $('#category_publish_date').val("");
            if ($('#interest_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Interest Name To Continue',
                    pos: 'bottom-center'
                });
                $('#interest_name').focus();
            } else if ($('#interest_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Interest Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#interest_slug').focus();
            }  else if ($('#current_interest').val() == "" || plainTextContent.trim() == "") {
                Snackbar.show({
                    text: 'Please Enter Interest Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_interest').focus();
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
                // $(this).parents('form').submit();
                var formData = new FormData($('#createInterestForm')[0]);
                formData.append('interest_status', 'Published');
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_interest_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-interest?success=modified"
                        }
                    }
                });
            }
        });
    </script>
@endsection
