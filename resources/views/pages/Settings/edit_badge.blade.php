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
                        <h4 class="mb-sm-0">Edit Badge</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_badge') }}">Manage Badge</a>
                                </li>
                                <li class="breadcrumb-item active">Edit Badge</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form id="createproduct-form" action="{{ route('edit_badge_post') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_badge_id" value="{{ Crypt::encryptString($badge->badge_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="badge_name">Badge Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="badge_name"
                                        value="{{ $badge->badge_name }}" name="badge_name" placeholder="Enter badge">
                                </div>
                                <div>
                                    <label>Badge Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="badge_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="badge_description" id="current_badge">
                                </div>
                            </div>
                        </div>
                        <!-- end card -->

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Badge Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Badge Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a badge image.</p>
                                        </div>
                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/badge_image_thumbnails') }}/{{ $badge->badge_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/badge_image') }}/{{ $badge->badge_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>

                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="badge_image"
                                        data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1">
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
                                    @php
                                        $get_all_badge = get_all_badge();
                                    @endphp
                                    <div class="col-md-4">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="badge_visibility" name="badge_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" {{ $badge->is_visible == 'Yes' ? 'selected' : '' }}>
                                                    Public</option>
                                                <option value="No" {{ $badge->is_visible == 'No' ? 'selected' : '' }}>
                                                    Hidden</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="badge_status" name="badge_status" data-choices
                                                data-choices-search-false>
                                                <option value="Published"
                                                    {{ $badge->category_status == 'Published' ? 'selected' : '' }}>
                                                    Published
                                                </option>
                                                <option value="Scheduled"
                                                    {{ $badge->category_status == 'Scheduled' ? 'selected' : '' }}>
                                                    Scheduled
                                                </option>
                                                <option value="Draft"
                                                    {{ $badge->category_status == 'Draft' ? 'selected' : '' }}>
                                                    Draft</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date & Time
                                                <span class="text-danger">*</span></label>
                                            <input type="text" id="badge_publish_date" name="badge_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ $badge->badge_publish_date }}" data-provider="flatpickr"
                                                data-date-format="d M Y" data-enable-time>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                {{-- <button type="reset"
                                    class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_badge') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="update_badge">Update Badge</button>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Badge Definition:</b><br>
                            We are implementing a new feature on our e-commerce portal to enhance the visibility and
                            credibility of certain products. As part of this initiative, we kindly request your
                            collaboration in adding a special badge to your listed products that meet specific criteria.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Badge Categorization:</b><br>
                            Once there, locate the product(s) that qualify for the badge based on the predefined criteria,
                            such as best-selling, new arrivals, or promotions. Please ensure that the selected products
                            align with our guidelines and standards.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            As the addition of the badge will not only benefit your products but also contribute to an
                            improved shopping experience for our customers.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            In the product management interface, you'll find an option labeled "Badge" or "Special Label."
                            Click on this option and follow the prompts to attach the designated badge to the eligible
                            products. If you encounter any difficulties or have questions during this process, our support
                            team is readily available to assist you.
                        </p>

                    </div>

                    <!-- end col -->
                </div>
                <!-- end row -->
            </form>
        </div>
        <!-- container-fluid -->
        <input type="hidden" name="checkfile" id="checkfile" value="Yes">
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
        var websiteReg =
            /^(https?:\/\/.)?((w{3}\.)?)[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,6}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)$/;
    </script>
    <script>
        $(document).on('keyup', '#badge_name', function(e) {
            if ($('#badge_name').val() !== '') {
                $('#badge_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#badge_slug').val(makeSlug($(this).val()))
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

            $('#badge_publish_date').flatpickr({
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
        });
    </script>
    <script>
        var quill = new Quill('#badge_description', {
            theme: 'snow',
            placeholder: 'Enter badge description Mention a concise summary of the badge.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_badge').val(justHtml);
        });
        quill.root.innerHTML = `{!! $badge->badge_description !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/badge/");
        });
    </script>
    <script>
        $('#update_badge').click(function(e) {
            e.preventDefault();
            if ($('#badge_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Badge Name To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_name').focus();
            } else if ($('#current_badge').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Badge Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_badge').focus();
            } else if ($('#checkfile').val() == "No") {
                Snackbar.show({
                    text: 'Please Enter Badge Image To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_image').focus();
            } else if ($('#badge_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Badge Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_visibility').focus();
            } else if ($('#badge_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Badge Status To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_status').focus();
            } else if ($('#badge_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Badge Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#badge_publish_date').focus();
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
