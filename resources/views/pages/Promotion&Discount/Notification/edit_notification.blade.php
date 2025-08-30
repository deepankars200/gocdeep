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
                        <h4 class="mb-sm-0">Create Notification</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Notification</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Notification</a></li>
                                <li class="breadcrumb-item active">Add Notification</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <form action="#" method="POST" id="updateNotificationForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_notification_id" value="{{ Crypt::encryptString($notf->notf_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Notification Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize"
                                        id="current_notification_name" value="{{ $notf->notf_title }}"
                                        name="notification_title" placeholder="Enter Notification title" maxlength="60">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Notification Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="notification_slug"
                                            name="notification_slug" value="{{ $notf->notf_slug }}"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div>
                                    <label>Notification Content <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="notification_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="notification_description" id="current_notification">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Notification Image</h5>
                            </div>
                            <div class="card-body">
                                {{-- <div>
                                    <h5 class="fs-14 mb-1">Notification Image <span class="text-danger">*</span></h5>
                                    <p class="text-muted">Include a Notification image.</p>
                                    <input type="file" class="filepond filepond-input-multiple" name="notification_image"
                                        id="notification_image" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                    <input type="file" class="image-upload" name="image_upload" id="image_field" hidden>
                                </div> --}}

                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Article Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a Article image.(recommended size 865*865 px)</p>
                                        </div>

                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/notification_image_thumbnails') }}/{{ $notf->notf_image }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/notification_image') }}/{{ $notf->notf_image }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="notification_image"
                                        id="notification_image" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add Notification Details </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-2">
                                        <label for="choices-publish-status-input" class="form-label">Notification Type
                                            <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-6">
                                        <div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckboxPush"
                                                    value="option1" <?php echo $notf->notf_type == 'Push' || $notf->notf_type == 'All' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="inlineCheckbox1">Push</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckboxMobile"
                                                    value="option2" <?php echo $notf->notf_type == 'Mobile' || $notf->notf_type == 'All' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="inlineCheckbox2">Mobile</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckboxAll"
                                                    value="option3" <?php echo $notf->notf_type == 'All' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="inlineCheckbox3">All
                                                </label>
                                            </div>
                                            <div hidden>
                                                <input type="text" name="notification_type" id="notification_type">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                {{-- <button type="reset"
                                    class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                <a class="btn btn-outline-danger waves-effect waves-light" href="{{ route('manage_notification')}}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="update_notification">Update
                                    Notification</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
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
        var quill = new Quill('#notification_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Notification Content Mention a concise summary of the Notification.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_notification').val(justHtml);
        });
        quill.root.innerHTML = `{!! $notf->notf_desc !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/notification/");
        });
    </script>
    <script>
        function checkImage() {
            var imageName = "";
            $('#notification_image').on('FilePond:addfile', function(e) {
                var imageUrl = e.detail.file.getFileEncodeDataURL();
                imageName = $(e.detail.file.HTMLElement).find('legend').text().trim();
                console.log(imageName);
                if (imageName === "") {
                    Snackbar.show({
                        text: 'Please upload an image To Continue',
                        pos: 'bottom-center'
                    });
                }
            });
        }
    </script>
    <script>
        $('#inlineCheckboxAll').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('#inlineCheckboxPush').prop('checked', isChecked);
            $('#inlineCheckboxMobile').prop('checked', isChecked);
        });

        function checkAllStatus() {
            if ($('#inlineCheckboxPush').is(':checked') && $('#inlineCheckboxMobile').is(':checked')) {
                $('#inlineCheckboxAll').prop('checked', true);
            } else {
                $('#inlineCheckboxAll').prop('checked', false);
            }
        }
        $('#inlineCheckboxPush, #inlineCheckboxMobile').on('change', checkAllStatus);
    </script>
    <script>
        $(document).on('keyup', '#current_notification_name', function(e) {
            console.log("title action play")
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }

            if ($('#current_notification_name').val() !== '') {
                console.log("slug making phase")
                $('#current_notification_name').val(makeEachLetterOfWordCapitalize($(this).val()));
                $('#notification_slug').val(makeSlug($(this).val()));
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#update_notification').click(function(e) {
                e.preventDefault();
                if ($('#inlineCheckboxPush').is(':checked')) {
                    $('#notification_type').val('Push');
                }
                if ($('#inlineCheckboxMobile').is(':checked')) {
                    $('#notification_type').val('Mobile');
                }
                if ($('#inlineCheckboxAll').is(':checked')) {
                    $('#notification_type').val('All');
                }
                if ($('#current_notification_name').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Notification Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_notification_name').focus();
                } else if ($('#current_notification').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Notification Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#notification_description').focus();
                } else if (checkImage()) {
                    Snackbar.show({
                        text: 'Please Enter Notification Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#notification_image').focus();
                } else if (!$('#inlineCheckboxPush').is(':checked') &&
                    !$('#inlineCheckboxMobile').is(':checked') && !$('#inlineCheckboxAll').is(':checked')) {
                    Snackbar.show({
                        text: 'Please Check the Notification Type',
                        pos: 'bottom-center'
                    });
                    $('#inlineCheckboxAll').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#updateNotificationForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_notification_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-notification?success=modified"
                            }
                        }
                    });
                }
            });
        });
    </script>
@endsection
