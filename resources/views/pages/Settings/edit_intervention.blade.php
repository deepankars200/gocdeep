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
                        <h4 class="mb-sm-0">Edit Intervention</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_intervention') }}">Manage
                                        Intervention</a>
                                </li>
                                <li class="breadcrumb-item active">Edit Intervention</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form id="createproduct-form" action="{{ route('edit_intervention_post') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_intervention_id"
                    value="{{ Crypt::encryptString($intervention->intervention_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="intervention_name">Intervention Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="intervention_name"
                                        value="{{ $intervention->intervention_name }}" name="intervention_name"
                                        placeholder="Enter intervention">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Intervention Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="intervention_slug"
                                            value="{{ $intervention->intervention_slug }}" name="intervention_slug"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Intervention Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="intervention_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="intervention_description" id="current_intervention">
                                </div>
                            </div>
                        </div>
                        <!-- end card -->

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Intervention Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Intervention Image <span class="text-danger">*</span>
                                            </h5>
                                            <p class="text-muted">Include a intervention image.</p>
                                        </div>
                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/intervention_image_thumbnails') }}/{{ $intervention->intervention_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/intervention_image') }}/{{ $intervention->intervention_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>

                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="intervention_image"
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
                                    <div class="col-md-6">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="intervention_visibility"
                                                name="intervention_visibility" data-choices data-choices-search-false>
                                                <option value="Yes"
                                                    {{ $intervention->intervention_id == 'Yes' ? 'selected' : '' }}>Public
                                                </option>
                                                <option value="No"
                                                    {{ $intervention->intervention_id == 'No' ? 'selected' : '' }}>Hidden
                                                </option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="intervention_status"
                                                name="intervention_status" data-choices data-choices-search-false>
                                                <option value="Published"
                                                    {{ $intervention->intervention_id == 'Published' ? 'selected' : '' }}>
                                                    Published</option>
                                                <option value="Scheduled"
                                                    {{ $intervention->intervention_id == 'Scheduled' ? 'selected' : '' }}>
                                                    Scheduled</option>
                                                <option value="Draft"
                                                    {{ $intervention->intervention_id == 'Draft' ? 'selected' : '' }}>Draft
                                                </option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="intervention_publish_date"
                                                name="intervention_publish_date" class="form-control"
                                                placeholder="Enter publish date"
                                                value="{{ $intervention->intervention_publish_date }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>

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
                                                value="{{ $intervention->intervention_page_title }}"
                                                placeholder="Enter meta title" id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            {{-- <input class="form-control" name="meta_keywords" id="meta_keywords"
                                                value="{{ $intervention->intervention_meta_keywords }}" data-choices
                                                data-choices-multiple-remove="true" placeholder="Enter tags"
                                                type="text" value="" /> --}}

                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags" type="text"
                                                value="{{ $intervention->intervention_meta_keywords }}">
                                                @if ($intervention->intervention_meta_keywords)
                                                    @foreach (explode(',', $intervention->intervention_meta_keywords) as $keyword)
                                                        <option value="{{ $keyword }}" selected>{{ $keyword }}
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
                                    <textarea class="form-control" id="meta_description" name="meta_description" placeholder="Enter meta description"
                                        rows="3">{{ $intervention->intervention_meta_desc }}</textarea>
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
                                    href="{{ route('manage_intervention') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="update_intervention">Update
                                    Intervention</button>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Intervention Definition:</b><br>
                            As we continuously strive to enhance the user experience on our e-commerce portal, we have
                            identified a need for additional intervention to improve various aspects of the platform. Your
                            expertise and support are crucial in implementing these changes. Our goal is to optimize the
                            customer journey, streamline processes, and ultimately boost sales.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Intervention Categorization:</b><br>
                            The specific intervention we are looking to implement involves refining the search functionality
                            on the website. We have received valuable feedback from users expressing a desire for more
                            accurate and intuitive search results. Your task is to assess the current search algorithm,
                            identify areas for improvement, and implement necessary adjustments to ensure that users can
                            easily find the products they are looking for.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            In addition to the search functionality, we are also interested in enhancing the product
                            recommendation system. Leveraging your knowledge of our product catalog and customer
                            preferences, we would like you to propose and implement changes that will result in more
                            personalized and effective product recommendations. This will not only contribute to a better
                            user experience but also increase the likelihood of cross-selling and upselling.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            To facilitate this process, we request that you provide a detailed plan outlining the steps you
                            will take to implement the intervention. This should include a timeline, resource requirements,
                            and any potential impact on existing features. We believe that your insights and expertise will
                            play a pivotal role in the success of this project. If you have any questions or require further
                            clarification, please do not hesitate to reach out.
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
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        var websiteReg =
            /^(https?:\/\/.)?((w{3}\.)?)[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,6}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)$/;
    </script>
    <script>
        $(document).on('keyup', '#intervention_name', function(e) {
            if ($('#intervention_name').val() !== '') {
                $('#intervention_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#intervention_slug').val(makeSlug($(this).val()))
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

            $('#intervention_publish_date').flatpickr({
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
        var quill = new Quill('#intervention_description', {
            theme: 'snow',
            placeholder: 'Enter intervention description Mention a concise summary of the intervention.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_intervention').val(justHtml);
        });
        quill.root.innerHTML = `{!! $intervention->intervention_description !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/intervention/");
        });
    </script>
    <script>
        $('#update_intervention').click(function(e) {
            e.preventDefault();
            if ($('#intervention_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Intervention Name To Continue',
                    pos: 'bottom-center'
                });
                $('#intervention_name').focus();
            } else if ($('#intervention_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Intervention Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#intervention_slug').focus();
            } else if ($('#current_intervention').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Intervention Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_intervention').focus();
            } else if ($('#checkfile').val() == "No") {
                Snackbar.show({
                    text: 'Please Enter Intervention Image To Continue',
                    pos: 'bottom-center'
                });
                $('#intervention_image').focus();
            } else if ($('#intervention_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Intervention Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#intervention_visibility').focus();
            } else if ($('#intervention_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Intervention Status To Continue',
                    pos: 'bottom-center'
                });
                $('#intervention_status').focus();
            } else if ($('#intervention_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Intervention Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#intervention_publish_date').focus();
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
