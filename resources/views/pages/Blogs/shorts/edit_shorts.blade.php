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
                        <h4 class="mb-sm-0">Edit Shots</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Shots</a></li>
                                <li class="breadcrumb-item active">Edit Shots</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            @php

                // dd($short);
            @endphp
            <form action="#" method="POST" id="updateBlogForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_shorts_id" value="{{ Crypt::encryptString($short->shorts_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Shots Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Shots Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a Shots image.(recommended size 865*865 px)</p>
                                        </div>

                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/shorts_image_thumbnails') }}/{{ $short->shorts_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/shorts_image') }}/{{ $short->shorts_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="shorts_image"
                                        id="blog_image" data-allow-reorder="true" data-max-file-size="20MB"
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
                                                placeholder="Enter image Alterenative Name" id="alt_name"
                                                value="{{ $short->thumbnail_alt_name }}" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control" placeholder="Enter image source"
                                                id="img_source" value="{{ $short->image_source }}" name="img_source">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div>
                                    <label>Shots Content <span class="text-danger">*</span></label>
                                    <div>
                                        <textarea class="form-control" name="shorts_description" id="current_blog" cols="185" rows="10" minlength="55"
                                            maxlength="200">{{ $short->shorts_description }}</textarea>
                                    </div>
                                    {{-- <div class="snow-editor" id="blog_description" style="height: 200px;">
                                    </div>
                                    <input type="hidden" name="shorts_description" id="current_blog"> --}}
                                </div>
                            </div>
                        </div>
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
                                            <input type="text" id="shorts_publish_date" name="shorts_publish_date"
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
                                                placeholder="Enter meta title" value="{{ $short->shorts_page_title }}"
                                                id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            {{-- <input class="form-control" name="meta_keywords" id="meta_keywords" data-choices
                                                data-choices-multiple-remove="true" placeholder="Enter tags" type="text"
                                                value="{{ $short->shorts_meta_keywords }}" /> --}}
                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags" type="text">
                                                @if ($short->shorts_meta_keywords)
                                                    @foreach (explode(',', $short->shorts_meta_keywords) as $keyword)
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
                                    <textarea class="form-control" id="meta_description" name="meta_description" required
                                        placeholder="Enter meta description" rows="3">{{ $short->shorts_meta_description }}</textarea>
                                </div>
                            </div>
                            <!-- end card body -->
                            <div class="card text-center">
                                <div class="mt-4 mb-4">
                                    {{-- <button type="reset"
                            class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_shorts') }}">Cancel</a>
                                    @if ($short->shorts_status == 'draft' || $short->shorts_status == 'scheduled')
                                        <button type="submit" class="btn btn-info w-lg" id="update_drf_shorts">Save as
                                            Draft</button>
                                    @endif
                                    <button type="button" class="btn btn-info w-lg me-3"
                                        onclick="openFullPreview(event)" id="preview_shorts">Preview & Proceed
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
                    <button type="button" class="btn w-sm btn-info mx-2" onclick="schDateTime(event)">Update &
                        Schedule</button>
                    <button type="button" class="btn w-sm btn-info mx-2" id="update_publish_shorts">Update &
                        Publish</button>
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
                    {{-- <input type="text" id="shorts_publish_date" name="shorts_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($short->shorts_publish_dt ? $short->shorts_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time> --}}
                    <input type="text" id="product_publish_date" name="shorts_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($short->shorts_publish_dt ? $short->shorts_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="update_sch_shorts">Update & Schedule</button>
                </div>
            </div>
        </div>
    </div>
    {{-- sch date modal end --}}
    <input type="hidden" name="checkfile" id="checkfile" value="Yes">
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

        $(document).ready(function() {

            $('#shorts_publish_date').flatpickr({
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
        // const toolbarOptions = [
        //     [{
        //         'size': ['small', false, 'large', 'huge']
        //     }],
        //     [{
        //         'header': [1, 2, 3, 4, 5, 6, false]
        //     }],
        //     ['bold', 'italic', 'underline'],
        //     ['link', 'image'],
        //     [{
        //         'list': 'ordered'
        //     }, {
        //         'list': 'bullet'
        //     }],
        // ];
        // var quill = new Quill('#blog_description', {
        //     modules: {
        //         toolbar: toolbarOptions
        //     },
        //     theme: 'snow',
        //     placeholder: 'Enter Shorts Content Mention a concise summary of the Shorts.',
        // });
        // quill.on('text-change', function(delta, source) {
        //     var justHtml = quill.root.innerHTML;
        //     $('#current_blog').val(justHtml);
        // });
        // quill.root.innerHTML = `{!! $short->shorts_description !!}`;
        // $(document).ready(function() {
        //     $('#slug').text(window.location.origin + "/shorts/");
        // });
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
        $(document).ready(function() {
            $('#update_publish_shorts').click(function(e) {
                // $('#category_visibility').val('publish')
                e.preventDefault();
                // var htmlContent = quill.root.innerHTML;
                // var plainTextContent = $(htmlContent).text();
                if ($('#current_blog').val() == "" || $('#current_blog').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Shorts Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#current_blog').val().trim().length < 55) {
                    Snackbar.show({
                        text: 'Shorts Description Length Needs More Than 55 Letter',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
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
                    // console.log($('#blog_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateBlogForm')[0]);
                    formData.append('shorts_visibility', 'publish');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_shorts_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-shorts?success=modified"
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
            $('#update_sch_shorts').click(function(e) {
                // $('#category_visibility').val('publish')
                e.preventDefault();
                var shortsPublishDate = $('#SchDateModal #product_publish_date').val();
                $('#shorts_publish_date').val(shortsPublishDate);
                if ($('#current_blog').val() == "" || $('#current_blog').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Shorts Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#current_blog').val().trim().length < 55) {
                    Snackbar.show({
                        text: 'Shorts Description Length Needs More Than 55 Letter',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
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
                } else if ($('#product_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Scheduled date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#product_publish_date').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateBlogForm')[0]);
                    formData.append('shorts_visibility', 'scheduled');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_shorts_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-shorts?success=modified"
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
            $('#update_drf_shorts').click(function(e) {
                // $('#category_visibility').val('publish')
                e.preventDefault();
                if ($('#current_blog').val() == "" || $('#current_blog').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Shorts Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#current_blog').val().trim().length < 55) {
                    Snackbar.show({
                        text: 'Shorts Description Length Needs More Than 55 Letter',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else {
                    // $('#blog_image').val();
                    // console.log($('#blog_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateBlogForm')[0]);
                    formData.append('shorts_visibility', 'draft');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_shorts_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-shorts?success=modified"
                            }
                        }
                    });
                    // $(this).parents('form').submit();
                }
            });
        });
    </script>
@endsection
