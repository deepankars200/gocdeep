@extends('master-layout')
@section('page-content')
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
                        <h4 class="mb-sm-0">Edit Gloassary</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Gloassary</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Gloassary</a></li>
                                <li class="breadcrumb-item active">Edit Gloassary</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- form start --}}
            <form action="#" method="POST" id="editGloassaryForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_gloassary_id" value="{{ Crypt::encryptString($data->gloassary_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Gloassary Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="current_gloassary_name"
                                        value="{{ $data->gloassary_title }}" name="gloassary_name"
                                        placeholder="Enter gloassary title" maxlength="60">
                                </div>
                                <div class="mb-2">
                                    <label>Gloassary Content <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="gloassary_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="gloassary_description" id="current_gloassary">
                                </div>
                            </div>
                        </div>
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                <a class="btn btn-outline-danger waves-effect waves-light me-2"
                                    href="{{ route('manage_glossary') }}">Cancel</a>
                                <button type="button" class="btn btn-info w-lg me-3" id="edit_gloassary">Update and
                                    Publish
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
            {{-- form end --}}
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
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
        var quill = new Quill('#gloassary_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Gloassary Content Mention a concise summary of the gloassary.',
        });
        quill.root.innerHTML = `{!! $data->gloassary_desc !!}`;
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_gloassary').val(justHtml);
        });
    </script>
    <script>
        $(document).on('click', '#edit_gloassary', function(e) {
            e.preventDefault();
            if ($('#current_gloassary_name').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Enter gloassary Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_gloassary_name').focus();
            } else if ($('#current_gloassary').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Enter gloassary Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_gloassary').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#editGloassaryForm')[0]);
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_gloassary_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-glossary?success=added"
                        } else {
                            Snackbar.show({
                                text: 'Please Recheck all the data',
                                pos: 'bottom-center'
                            });
                        }
                    }
                });
            }
        })
    </script>
@endsection
