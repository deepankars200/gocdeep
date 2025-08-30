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
                        <h4 class="mb-sm-0">Edit Brand</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_brand') }}">Manage Brand</a>
                                </li>
                                <li class="breadcrumb-item active">Edit Brand</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form id="createproduct-form" action="{{ route('edit_brand_post') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_brand_id" value="{{ Crypt::encryptString($brand->brand_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="brand_name">Brand Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="brand_name"
                                        value="{{ $brand->brand_name }}" name="brand_name" placeholder="Enter brand">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="brand_website">Brand Website </label>
                                    <input type="text" class="form-control text-lowercase" id="brand_website"
                                        value="{{ $brand->brand_website }}" name="brand_website"
                                        placeholder="Enter brand website">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Brand Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="brand_slug"
                                            value="{{ $brand->brand_slug }}" name="brand_slug"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Brand Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="brand_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="brand_description" id="current_brand">
                                </div>
                            </div>
                        </div>
                        <!-- end card -->

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Brand Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Brand Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a brand image.</p>
                                        </div>
                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/brand_image_thumbnails') }}/{{ $brand->brand_thumbnail }}"
                                                alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/brand_image') }}/{{ $brand->brand_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>

                                        </div>

                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="brand_image"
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
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Parent
                                                Brand</label>
                                            @php
                                                $get_all_brand = get_all_brand();
                                            @endphp
                                            <select class="form-select" id="parent_brand_id" name="parent_brand_id"
                                                data-choices data-choices-search-false>
                                                <option value="0" selected>Select Parent Brand</option>
                                                @forelse ($get_all_brand as $brand_list)
                                                    <option value="{{ $brand_list->brand_id }}"
                                                        {{ $brand_list->brand_id == $brand->brand_parant_id ? 'selected' : '' }}>
                                                        {{ $brand_list->brand_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="brand_visibility" name="brand_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" {{ $brand->brand_id == 'Yes' ? 'selected' : '' }}>Public
                                                </option>
                                                <option value="No" {{ $brand->brand_id == 'No' ? 'selected' : '' }}>Hidden
                                                </option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="brand_status" name="brand_status"
                                                data-choices data-choices-search-false>
                                                <option value="Published"
                                                    {{ $brand->brand_id == 'Published' ? 'selected' : '' }}>Published</option>
                                                <option value="Scheduled"
                                                    {{ $brand->brand_id == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                                <option value="Draft" {{ $brand->brand_id == 'Draft' ? 'selected' : '' }}>Draft
                                                </option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="brand_publish_date" name="brand_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ $brand->brand_publish_date }}" data-provider="flatpickr"
                                                data-date-format="d M Y" data-enable-time>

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
                                                value="{{ $brand->brand_page_title }}" placeholder="Enter meta title"
                                                id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            <input class="form-control" name="meta_keywords" id="meta_keywords"
                                                value="{{ $brand->brand_meta_keywords }}" data-choices
                                                data-choices-multiple-remove="true" placeholder="Enter tags"
                                                type="text" value="" />
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <div>
                                    <label class="form-label" for="meta-description-input">Meta
                                        Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" placeholder="Enter meta description"
                                        rows="3">{{ $brand->brand_meta_desc }}</textarea>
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
                                        href="{{ route('manage_brand') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="update_brand">Update Brand</button>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Brand Definition:</b><br>
                            Portal is now offering a new feature to highlight and showcase brands, and we believe that
                            featuring your brand will significantly enhance the overall shopping experience for our
                            customers. Adding your brand to our platform will not only increase your visibility but also
                            create a more diverse and appealing selection for our customers. Your unique products have
                            caught our attention, and we believe they would be a valuable addition to our growing list of
                            brands.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Brand Categorization:</b><br>
                            Submit your brand details, including a brief description, logo, and any other relevant
                            information. Ensure that the information provided accurately represents your brand, as this will
                            be displayed to customers browsing our platform. If you encounter any issues during this
                            process, our customer support team is available to assist you promptly.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            In addition to basic information, please provide details about the unique selling points of your
                            brand, such as your brand story, key product features, and any special promotions or discounts
                            you may want to offer to our customers. This information will be highlighted on your brand page,
                            creating a compelling narrative that can engage and attract potential buyers. The more
                            comprehensive and appealing your brand profile, the better the chances of driving traffic and
                            sales to your products.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Once you have submitted your brand details, our team will review the information to ensure it
                            aligns with our platform's standards. Once approved, your brand will be live on our portal, and
                            customers will be able to explore and purchase your products. We appreciate your cooperation in
                            enhancing the diversity and quality of products on our platform. If you have any questions or
                            need assistance, feel free to reach out to our support team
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
        $(document).on('keyup', '#brand_name', function(e) {
            if ($('#brand_name').val() !== '') {
                $('#brand_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#brand_slug').val(makeSlug($(this).val()))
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

            $('#brand_publish_date').flatpickr({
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
        var quill = new Quill('#brand_description', {
            theme: 'snow',
            placeholder: 'Enter brand description Mention a concise summary of the brand.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_brand').val(justHtml);
        });
        quill.root.innerHTML = `{!! $brand->brand_description !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/brand/");
        });
    </script>
    <script>
        $('#update_brand').click(function(e) {
            e.preventDefault();
            if ($('#brand_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Brand Name To Continue',
                    pos: 'bottom-center'
                });
                $('#brand_name').focus();
            } else if ($(`#brand_website`).val() != "" && !websiteReg.test($(`#brand_website`).val())) {
                Snackbar.show({
                    text: 'Please Enter a valid website!',
                    pos: 'bottom-center'
                });
            } else if ($('#brand_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Brand Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#brand_slug').focus();
            } else if ($('#current_brand').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Brand Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_brand').focus();
            } else if ($('#checkfile').val() == "No") {
                Snackbar.show({
                    text: 'Please Enter Brand Image To Continue',
                    pos: 'bottom-center'
                });
                $('#brand_image').focus();
            }
            else if ($('#brand_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Brand Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#brand_visibility').focus();
            } else if ($('#brand_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Brand Status To Continue',
                    pos: 'bottom-center'
                });
                $('#brand_status').focus();
            } else if ($('#brand_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Brand Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#brand_publish_date').focus();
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
