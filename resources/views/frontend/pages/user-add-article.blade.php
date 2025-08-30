@extends('frontend.layout.master_layout_user')

@section('main-content')
    <style>
        .form-group1 label {
            position: static;
        }
    </style>

    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between   mb-3">
            <h1 class="mb-0">Add Article
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a href="{{ route('Index') }}" class=" text-decoration-none">My Articles</a>
                    <a class=" text-decoration-none" href="#">Add Article
                    </a>

                </div>
            </div>
        </div>
        <div class="content-area bg-white card w-100 p-0">

            <div class="address-container mt-2">
                <div class="address-form " id="addressForm">
                    <div class="card pb-3 mb-4">
                        <div class="card-header h-auto" style="background-color: #f5f5f5;">
                            Add Article
                        </div>
                        <div class="card-body">
                            <form action="#" method="POST" id="createUserBlogForm">
                                @csrf
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="required">Article Title</label>
                                            <input type="text" class="form-control" id="article_title"
                                                name="article_title" value="" placeholder="Enter Article title">
                                        </div>
                                        <div class="col-md-12">
                                            <input type="hidden" class="form-control" id="article_slug" name="article_slug"
                                                placeholder="slug">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <label class="required">Article Description</label>
                                            <div class="snow-editor" id="blog_description" style="height: 400px;">

                                            </div>
                                            <input type="hidden" name="article_description" id="article_description">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-group1 mb-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <h5 class="fs-14 mb-1">Article Image <span
                                                    class="text-primary">(Optional)</span></h5>
                                            <p class="text-muted">Include a Article image.(recommended size 865*865 px)</p>
                                            <input type="file" class="filepond filepond-input-multiple" name="blog_image"
                                                id="blog_image" data-allow-reorder="true" data-max-file-size="4MB"
                                                data-max-files="1">
                                            <input type="file" class="image-upload" name="image_upload" id="image_field"
                                                hidden>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label>Image Source</label>
                                            <input type="text" class="form-control" id="img_source" name="img_source"
                                                value="" placeholder="Enter Image Source">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <label class="required">Reference content</label>
                                            <div class="snow-editor" id="reference_description" style="height: 400px;">

                                            </div>
                                            <input type="hidden" name="reference_description" id="current_reference">
                                        </div>
                                    </div>
                                </div>
                                <div class="" hidden>
                                    <input type="text" id="category_publish_date" name="blog_publish_date"
                                        class="form-control" placeholder="Enter publish date"
                                        value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                    <input type="text" class="form-control d-none" id="parent_date_picker"
                                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                                </div>
                                <div class="mt-3 mb-4 ">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h5 class="mb-3">Steps For Posting Articles </h5>
                                            <div
                                                class="p-3 Steps-block d-flex justify-content-evenly align-items-center shadow">
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center gap-3">
                                                    <div class="steps text-center shadow">
                                                        <h1 class="mb-0">1</h1>
                                                    </div>
                                                    <p class="fs-12"><span class="w-600 fs-11">Submit Your Articles 
                                                        </span> <br> Share your insights & articles using this web <br> form. No need to worry about perfection—we’ll handle the rest!
                                                    </p>
                                                </div>
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center gap-3">
                                                    <div class="steps text-center shadow">
                                                        <h1 class="mb-0">2</h1>
                                                    </div>

                                                    <p class="fs-12"><span class="w-600 fs-11">We Edit & Publish 
                                                        </span> <br> Our team will review, refine, and format your article to <br> ensure clarity and impact while keeping your original message intact. 
                                                    </p>
                                                </div>
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center gap-3">
                                                    <div class="steps text-center shadow">
                                                        <h1 class="mb-0">3</h1>
                                                    </div>

                                                    <p class="fs-12"><span class="w-600 fs-11">Gain Validation & Reach

                                                        </span> <br> Community professionals can read and endorse your <br> article, boosting its credibility. Feel free to share it across all platforms!
                                                    </p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn text-btn cursor-pointer he-50 mx-3"
                                    id="cancelFormBtn">Cancel</button>
                                <button type="submit" class="btn default-btn he-50" id="saveUserBlog">Upload</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
        $('#article_title').focus();
        $(document).on('keyup', '#article_title', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }
            if ($('#article_title').val !== '') {
                $('#article_title').val(makeEachLetterOfWordCapitalize($(this).val()));
                let slug = makeSlug($(this).val());
                $.ajax({
                    url: '/user-check-slug',
                    type: 'GET',
                    data: {
                        slug: slug
                    },
                    success: function(response) {
                        if (response.exists) {
                            slug += '-' + Math.random().toString(36).substring(7);
                        }
                        $('#article_slug').val(slug);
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
        var quill = new Quill('#blog_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Article Content Mention a concise summary of the article.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#article_description').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/article/");
        });
        var quill1 = new Quill('#reference_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Reference Content Mention a concise summary of the article.',
        });
        quill1.on('text-change', function(delta, source) {
            var justHtml = quill1.root.innerHTML;
            $('#current_reference').val(justHtml);
        });
    </script>
    <script>
        $(document).ready(function() {

            $('#category_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
            });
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
        $(document).ready(function() {
            $('#cancelFormBtn').on('click', function(e) {
                e.preventDefault();
                window.location.href = window.location.origin +
                    "/user-my-article"
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#saveUserBlog').on('click', function(e) {
                e.preventDefault();
                if ($('#article_title').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#article_title').focus();
                } else if ($('#article_description').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#article_description').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#createUserBlogForm')[0]);
                    formData.append('category_visibility', 'pending');
                    $.ajax({
                        type: "post",
                        url: "{{ route('user_add_article_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                console.log(response);
                                window.location.href = window.location.origin +
                                    "/user-my-article"
                            }
                        }
                    });
                }
            })
        });
    </script>
@endsection
