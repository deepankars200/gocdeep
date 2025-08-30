@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <h3 class="fs-35">Add Story</h3>
        <div class="content-area bg-white card w-100 p-0">

            <div class="address-container ">
                <div class="address-form" id="addressForm">
                    <div class="card">
                        <div class="card-header h-auto" style="background-color: #f5f5f5;">
                            Add Your story
                        </div>
                        <div class="card-body">


                            <form action="#" method="POST" id="createUserStoriesForm">
                                @csrf
                                <div class="form-group mb-4 ">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="required"> Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="story_title" name="story_title"
                                                value="" placeholder="Enter Story title">
                                        </div>
                                        <div class="col-md-12">
                                            <input type="hidden" class="form-control" id="story_slug" name="story_slug"
                                                placeholder="slug">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <label class="required">Story  <span
                                                    class="text-danger">*</span></label>
                                            <div class="snow-editor" id="story_description" style="height: 400px;">

                                            </div>
                                            <input type="hidden" name="story_description" id="current_story_description">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-group1 mb-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <h5 class="fs-14 mb-1">Story Image <span class="text-primary">(Optional)</span>
                                            </h5>
                                            <p class="text-muted">Include a Story image.(recommended size 865*865 px)</p>
                                            <input type="file" class="filepond filepond-input-multiple cursor-pointer"
                                                name="story_image" id="story_image" data-allow-reorder="true"
                                                data-max-file-size="20MB" data-max-files="1">
                                            <input type="file" class="image-upload" name="image_upload" id="image_field"
                                                hidden>
                                        </div>
                                    </div>
                                </div>

                                <div class="" hidden>
                                    <input type="text" id="category_publish_date" name="story_publish_date"
                                        class="form-control" placeholder="Enter publish date"
                                        value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                    <input type="text" class="form-control d-none" id="parent_date_picker"
                                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                                </div>
                                <div class="mt-3 mb-4 ">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h5 class="mb-3">Steps For Sharing Story</h5>
                                            <div class="p-3 Steps-block d-flex justify-content-evenly align-items-center shadow ">
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center gap-3 ">
                                                    <div class="steps text-center shadow">
                                                        <h1 class="mb-0 ">1</h1>
                                                    </div>
                                                    <p class="fs-12"><span class="w-600 fs-11"> Submit Your Story  </span><br> Use this web form to share your story.  No need <br> to worry about writing skills or format—we’re here to help!
                                                    </p>
                                                </div>
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center gap-3 ">
                                                    <div class="steps text-center shadow">
                                                        <h1 class="mb-0">2</h1>
                                                    </div>

                                                    <p class="fs-12"><span class="w-600 fs-11">We Edit & Prepare</span>
                                                        <br> Our team will refine your story while <br> keeping  its  essence intact. We may reach out if needed.
                                                    </p>
                                                </div>
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center gap-3 ">
                                                    <div class="steps text-center shadow">
                                                        <h1 class="mb-0">3</h1>
                                                    </div>

                                                    <p class="fs-12"><span class="w-600 fs-11">Publish & Share</span>
                                                        <br> Once published, you’ll be notified.  You can edit or <br> delete your story anytime. Feel free to share it across platforms!</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn text-btn cursor-pointer he-50" id="cancelFormBtn">Cancel</button>
                                <button type="button" class="btn default-btn he-50 ms-3" id="saveUserStory">Upload</button>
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
        $(document).ready(function() {
            $('#story_slug').text(window.location.origin + "/stories/");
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
                console.log("value is not null");
                let slug = makeSlug($(this).val());
                $.ajax({
                    url: '/user-story-check-slug',
                    type: 'GET',
                    data: {
                        slug: slug
                    },
                    success: function(response) {
                        console.log("response got");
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
        $(document).ready(function() {
            $('#saveUserStory').on('click', function(e) {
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
                    var formData = new FormData($('#createUserStoriesForm')[0]);
                    formData.append('story_publish', 'Yes');
                    $.ajax({
                        type: "post",
                        url: "{{ route('user_add_stories_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin + "/user-stories"
                            } else {

                            }
                            $(e.target).text("");
                            $(e.target).attr('disabled', false)
                            $(e.target).text("Upload");
                        }
                    });
                }
            })
        });
    </script>
@endsection
