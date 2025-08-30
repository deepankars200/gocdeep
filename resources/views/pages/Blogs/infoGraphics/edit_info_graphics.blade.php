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
                        <h4 class="mb-sm-0">Edit Info Graphics</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Info Graphics</a></li>
                                <li class="breadcrumb-item active">Edit Info Graphics</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            @php

                // dd($short);
            @endphp
            <form action="#" method="POST" id="updateInfoGraphicForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_info_id" value="{{ Crypt::encryptString($info->info_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Info Graphic Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Info Graphic Image <span class="text-danger">*</span>
                                            </h5>
                                            <p class="text-muted">Include a Info Graphic image.(recommended size 865*865 px)
                                            </p>
                                        </div>

                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/infographic_image_thumbnails') }}/{{ $info->info_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/infographic_image') }}/{{ $info->info_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="info_image"
                                        id="info_image" data-allow-reorder="true" data-max-file-size="20MB"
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
                                                value="{{ $info->thumbnail_alt_name }}" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control" placeholder="Enter image source"
                                                id="img_source" value="{{ $info->image_source }}" name="img_source">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div>
                                    <label>Info Graphics Content <span class="text-danger">*</span></label>
                                    <div>
                                        <textarea class="form-control" name="info_description" id="current_info" cols="185" rows="10" minlength="55"
                                            maxlength="200">{{ $info->info_description }}</textarea>
                                    </div>
                                    {{-- <div class="snow-editor" id="blog_description" style="height: 200px;">

                                        </div>
                                        <input type="hidden" name="info_description" id="current_info"> --}}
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
                                            <input type="text" id="info_publish_date" name="info_publish_date"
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
                                                placeholder="Enter meta title" value="{{ $info->info_page_title }}"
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
                                                    value="{{ $info->info_meta_keywords }}" /> --}}
                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags" type="text">
                                                @if ($info->info_meta_keywords)
                                                    @foreach (explode(',', $info->info_meta_keywords) as $keyword)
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
                                        placeholder="Enter meta description" rows="3">{{ $info->info_meta_description }}</textarea>
                                </div>
                            </div>
                            <!-- end card body -->
                            <div class="card text-center">
                                <div class="mt-4 mb-4">
                                    {{-- <button type="reset"
                                class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_info_graphics') }}">Cancel</a>
                                    <button type="submit" class="btn btn-info w-lg" id="update_drf_info">Save as
                                        Draft</button>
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
                    <button type="button" class="btn w-sm btn-info mx-2" id="update_publish_info">Update &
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
                    <input type="text" id="info_publish_date" name="info_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($info->info_publish_dt ? $info->info_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="update_sch_info">Update & Schedule</button>
                </div>
            </div>
        </div>
    </div>
    {{-- sch date modal end --}}
    <input type="hidden" name="checkfile" id="checkfile" value="Yes">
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
        ];
        // var quill = new Quill('#blog_description', {
        //     modules: {
        //         toolbar: toolbarOptions
        //     },
        //     theme: 'snow',
        //     placeholder: 'Enter Info Graphics Content Mention a concise summary of the Info Graphics.',
        // });
        // quill.on('text-change', function(delta, source) {
        //     var justHtml = quill.root.innerHTML;
        //     $('#current_info').val(justHtml);
        // });
        // quill.root.innerHTML = `{!! $info->info_description !!}`;
        // $(document).ready(function() {
        //     $('#slug').text(window.location.origin + "/shorts/");
        // });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#update_drf_info').click(function(e) {
                e.preventDefault();

                if ($('#current_info').val() == "" || $('#current_info').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Info Graphics Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_info').focus();
                } else if ($('#current_info').val().trim().length < 55) {
                    Snackbar.show({
                        text: 'Info Graphics Description Length Needs More Than 55 Letter',
                        pos: 'bottom-center'
                    });
                    $('#current_info').focus();
                } else {
                    // $('#shorts_image').val();
                    // console.log($('#shorts_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateInfoGraphicForm')[0]);
                    formData.append('info_visibility', 'Draft');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_info_graphics_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-info-graphics?success=modified"
                            }
                        }
                    });
                    // $(this).parents('form').submit();
                }
            });
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#update_publish_info').click(function(e) {
                // $('#category_visibility').val('publish')
                e.preventDefault();
                if ($('#current_info').val() == "" || $('#current_info').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Info Graphics Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_info').focus();
                } else if ($('#current_info').val().trim().length < 55) {
                    Snackbar.show({
                        text: 'Info Graphics Description Length Needs More Than 55 Letter',
                        pos: 'bottom-center'
                    });
                    $('#current_info').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Info Graphics Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#shorts_image').focus();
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
                    // $('#shorts_image').val();
                    // console.log($('#shorts_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateInfoGraphicForm')[0]);
                    formData.append('info_visibility', 'Published');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_info_graphics_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-info-graphics?success=modified"
                            }
                        }
                    });
                    // $(this).parents('form').submit();
                }
            });
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#update_sch_info').click(function(e) {
                // $('#category_visibility').val('publish')
                var shortsPublishDate = $('#SchDateModal #info_publish_date').val();
                $('#info_publish_date').val(shortsPublishDate);
                e.preventDefault();
                if ($('#current_info').val() == "" || $('#current_info').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Info Graphics Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_info').focus();
                } else if ($('#current_info').val().trim().length < 55) {
                    Snackbar.show({
                        text: 'Info Graphics Description Length Needs More Than 55 Letter',
                        pos: 'bottom-center'
                    });
                    $('#current_info').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Info Graphics Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#shorts_image').focus();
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
                    // $('#shorts_image').val();
                    // console.log($('#shorts_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateInfoGraphicForm')[0]);
                    formData.append('info_visibility', 'Scheduled');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_info_graphics_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-info-graphics?success=modified"
                            }
                        }
                    });
                    // $(this).parents('form').submit();
                }
            });
        });
    </script>
@endsection
