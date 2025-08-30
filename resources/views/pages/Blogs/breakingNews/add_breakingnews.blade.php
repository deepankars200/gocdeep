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
                        <h4 class="mb-sm-0">Create Breaking News</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Breaking News</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Breaking News</a></li>
                                <li class="breadcrumb-item active">Add Breaking News</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <form action="#" method="POST" id="createNewsForm" onsubmit="newsFormSubmit(e)"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">News Headline <span class="text-danger">*</span></label>
                                    {{-- <div class="snow-editor" id="blog_name" style="height: 100px;"> --}}
                                    {{-- </div> --}}
                                    <input type="text" class="form-control text-capitalize" id="current_news_title"
                                        value="" name="news_name" placeholder="Enter News Headline">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">News link </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="news_title_link"
                                            name="news_title_link" placeholder="Enter News Link"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div class="mb-3" hidden>
                                    <label for="basic-url" class="form-label">News Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="news_slug"
                                            name="news_slug" aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div hidden>
                                    <label>News Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="news_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="news_description" id="current_news">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">News Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <h5 class="fs-14 mb-1">News Image </h5>
                                    <p class="text-muted">Include a News image.(recommended size 865*865 px)</p>
                                    <input type="file" class="filepond filepond-input-multiple" name="news_image"
                                        id="news_image" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                    <input type="file" class="image-upload" name="image_upload" id="image_field" hidden>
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
                                            <input type="text" class="form-control" placeholder="Enter image source"
                                                id="img_source" name="img_source">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3">
                                        <label class="form-label" for="meta-title-input">Image Source Link</label>
                                        <input type="text" class="form-control" placeholder="Enter image source Link"
                                            id="img_source_link" name="img_source_link">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="card text-center">
                            <div class="mt-4 mb-4">
                                <a class="btn btn-outline-danger waves-effect waves-light me-2"
                                    href="{{ route('manage_breakingNews') }}">Cancel</a>
                                <button type="reset"
                                    class="btn btn-outline-danger waves-effect waves-light me-2" href="{{ route('add_news') }}">Clear Form</button>
                                <button type="button" class="btn btn-info w-lg me-3" id="publish_news">Publish
                                </button>
                            </div>
                        </div> --}}
                        <div class="card ">
                            {{-- <div class="card-header">
                                <h5 class="card-title mb-0">Meta Data</h5>
                            </div> --}}
                            {{-- <div class="card-body" hidden>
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
                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags"
                                                type="text"></select>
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
                            </div> --}}
                            <div class="d-flex justify-content-between">
                                <div class="mt-4 mb-4 ms-3">
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_breakingNews') }}">Cancel</a>
                                </div>
                                <div class="mt-4 mb-4">
                                    <a class="btn btn-outline-secondary waves-effect waves-light me-2"
                                        href="{{ route('add_news') }}">Clear Form</a>
                                    <button type="submit" class="btn btn-info w-lg me-3"
                                        id="publish_news">Publish</button>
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
                            Begin by clearly defining the proposed category. Specify the types of products that should
                            fall
                            under this category, ensuring clarity and consistency. This step is crucial for maintaining
                            a
                            well-organized and user-friendly platform.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Categorization:</b><br>
                            Please review your current product listings and identify those that belong to the newly
                            proposed
                            category. Ensure that each product is appropriately tagged and categorized. If any new
                            products
                            are being added to accommodate the category, provide detailed information, including product
                            names, descriptions, prices, and images.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Consider the specific attributes and filters that will enhance the search and browsing
                            experience for customers within the new category. This could include size, color, brand, or
                            any
                            other relevant specifications. Providing this information ensures that customers can easily
                            find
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
    <input type="hidden" name="checkfile" id="checkfile" value="No">
@endsection
@section('script')
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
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
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        $(document).on('keyup', '#current_news_title', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }
            if ($('#current_news_title').val !== '') {
                $('#current_news_title').val(makeEachLetterOfWordCapitalize($(this).val()));
                let slug = makeSlug($(this).val());
                $.ajax({
                    type: "GET",
                    url: "/admin/check-news-slug",
                    // url: "#",
                    data: {
                        slug: slug
                    },
                    success: function(response) {
                        console.log("working");
                        if (response.exists) {
                            slug += '-' + Math.random().toString(36).substring(7);
                        }
                        $('#news_slug').val(slug);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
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
        var quill = new Quill('#news_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter News Content Mention a concise summary.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_news').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/news/");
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
            onaddfile: (error, file) => {
                $('#checkfile').val("Yes");
            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            function newsFormSubmit(e) {
                e.preventDefault();
                console.log("form submited");
                if ($('#current_news_title').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter News title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_news_title').focus();
                } else if ($('#news_slug').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter News Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#news_slug').focus();
                    // } else if ($('#current_news').val() == "") {
                    //     Snackbar.show({
                    //         text: 'Please Enter News Description To Continue',
                    //         pos: 'bottom-center'
                    //     });
                    //     $('#current_news').focus();
                    // } else if ($('#checkfile').val() == "No") {
                    //     Snackbar.show({
                    //         text: 'Please Enter News Image To Continue',
                    //         pos: 'bottom-center'
                    //     });
                    //     $('#news_image').focus();
                    // } else if ($('#page_title').val().trim() == "") {
                    //     Snackbar.show({
                    //         text: 'Please Enter Page Title To Continue',
                    //         pos: 'bottom-center'
                    //     });
                    //     $('#page_title').focus();
                    // } else if ($('#meta_keywords').val() == "") {
                    //     Snackbar.show({
                    //         text: 'Please Enter Meta Keyword To Continue',
                    //         pos: 'bottom-center'
                    //     });
                    //     $('#meta_keywords').focus();
                    // } else if ($('#meta_description').val() == "") {
                    //     Snackbar.show({
                    //         text: 'Please Enter Meta Description To Continue',
                    //         pos: 'bottom-center'
                    //     });
                    //     $('#meta_description').focus();
                } else {
                    $('#publish_news').text("");
                    $('#publish_news').attr('disabled', true)
                    $('#publish_news').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#createNewsForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_news_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-news?success=added"
                            } else {
                                new Notify({
                                    status: 'error',
                                    title: 'Error',
                                    text: 'Try After Sometime',
                                    effect: 'fade',
                                    speed: 300,
                                    showIcon: true,
                                    showCloseButton: true,
                                    autoclose: true,
                                    autotimeout: 3000,
                                    gap: 20,
                                    distance: 20,
                                    type: 1,
                                    position: 'right top'
                                });
                            }
                        }
                    });
                }
            }

            $('#publish_news').on('click', function(e) {
                newsFormSubmit(e);
            })
        });
    </script>
@endsection
