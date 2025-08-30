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
                        <h4 class="mb-sm-0">Edit Stories</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Article</a></li>
                                <li class="breadcrumb-item active"><a href="javascript: void(0);">Manage Stories</a></li>
                                <li class="breadcrumb-item active">Edit Stories</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <form action="#" method="POST" id="updateStoryForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_story_id" value="{{ Crypt::encryptString($story->stories_id) }}">
                <input type="hidden" class="form-control text-capitalize" value="{{ isset($source) ? $source : null }}"
                    name="source_name" placeholder="Source name">
                @php
                    // dd($story);
                @endphp
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Story Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="story_title"
                                        value="{!! strip_tags($story->story_title) !!}" name="story_title" placeholder="Enter Story title">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Story Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="story_slug"
                                            name="story_slug" value="{{ $story->story_slug }}"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label>Story Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="story_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="story_description" id="current_story_description">
                                </div>
                                <div>

                                    <label for="basic-url" class="form-label">Story Boiler Text </label>
                                    <div class="input-group">
                                        <textarea name="boiler_text" id="" cols="127%" rows="3" class="form-control" minlength="100"
                                            maxlength="200">{{ $story->story_boiler_text }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Story Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Story Image</h5>
                                            <p class="text-muted">Include a Story image.(recommended size 865*865 px)</p>
                                        </div>

                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/story_image_thumbnails') }}/{{ $story->story_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/story_image') }}/{{ $story->story_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="image_upload"
                                        id="image_field" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                </div>
                            </div>
                        </div>
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                <a class="btn btn-outline-danger waves-effect waves-light"
                                    href="{{ route('manage_stories') }}">Cancel</a>
                                <button type="button" class="btn w-sm btn-danger mx-2"
                                    id="update_reject_stories">Reject</button>
                                <button type="button" class="btn btn-info w-lg me-3" id="update_approve_stories">Approve
                                    & Publish
                                </button>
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
    @if ($story->story_thumbnail != '')
        <input type="hidden" name="checkfile" id="checkfile" value="Yes">
    @else
        <input type="hidden" name="checkfile" id="checkfile" value="No">
    @endif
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
        $(document).on('keyup', '#story_title', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }
            if ($('#story_title').val !== '') {
                // console.log("value is not null");
                let slug = makeSlug($(this).val());
                $.ajax({
                    url: '/user-story-check-slug',
                    type: 'GET',
                    data: {
                        slug: slug
                    },
                    success: function(response) {
                        // console.log("response got");
                        if (response.exists) {
                            slug += '-' + Math.random().toString(36).substring(7);
                        }
                        $('#story_slug').val(slug);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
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
            [{
                'align': []
            }],
        ];
        var quill = new Quill('#story_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Story Content Mention a concise summary of the article.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_story_description').val(justHtml);
        });
        quill.root.innerHTML = `{!! $story->story_description !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/stories/");
        });
    </script>
    <script>
        FilePond.registerPlugin(

            FilePondPluginFileEncode,

            FilePondPluginFileValidateSize,

            FilePondPluginFileValidateType,

            FilePondPluginImageExifOrientation,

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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_reject_stories', function(e) {
            function stripTags(input) {
                return input.replace(/<\/?[^>]+(>|$)/g, "");
            }
            e.preventDefault();
            if ($('#story_title').val().trim() === '') {
                Snackbar.show({
                    text: 'Please Enter Story Title To Continue',
                    pos: 'bottom-center'
                });
                $('#story_title').focus();
            } else if ($('#current_story_description').val().trim() === '') {
                Snackbar.show({
                    text: 'Please Enter Story description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_story_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#updateStoryForm')[0]);
                formData.append('review_status', 'Rejected');
                $.ajax({
                    type: "post",
                    url: "{{ route('update_story_status_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-stories?success=modified"
                        } else {
                            $(e.target).text("");
                            $(e.target).attr('disabled', false);
                            $(e.target).text("Reject");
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
        $(document).on('click', '#update_approve_stories', function(e) {
            function stripTags(input) {
                return input.replace(/<\/?[^>]+(>|$)/g, "");
            }
            e.preventDefault();
            if ($('#story_title').val().trim() === '') {
                Snackbar.show({
                    text: 'Please Enter Story Title To Continue',
                    pos: 'bottom-center'
                });
                $('#story_title').focus();
            } else if ($('#current_story_description').val().trim() === '') {
                Snackbar.show({
                    text: 'Please Enter Story description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_story_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#updateStoryForm')[0]);
                formData.append('review_status', 'Approve');
                $.ajax({
                    type: "post",
                    url: "{{ route('update_story_status_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-stories?success=modified"
                        } else {
                            $(e.target).text("");
                            $(e.target).attr('disabled', false);
                            $(e.target).text("Approve");
                        }
                    }
                });
            }
        });
    </script>
@endsection
