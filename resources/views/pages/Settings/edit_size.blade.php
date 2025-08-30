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
                        <h4 class="mb-sm-0">Edit Size</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_size') }}">Manage Safety</a>
                                </li>
                                <li class="breadcrumb-item active">Add Size</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form action="{{ route('edit_size_post') }}" method="POST" id="createsizeForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_size_id" value="{{ $size->size_id }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="size_set_name">Size Set Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="size_set_name"
                                                value="{{ $size->size_name }}" name="size_set_name"
                                                placeholder="Enter size set name">
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label" for="size_name">Size Chart</label>
                                                @if ($size->size_chart)

                                                <a class="mouseover-thumbnail-holder c-pointer">
                                                    <div class="avatar-xxs rounded">
                                                        <img id="update_image" class="rounded avatar-xxs img-thumbnail"
                                                            src="{{ asset('assets/size_chart') }}/{{ $size->size_chart }}"
                                                            alt="">
                                                        <img class="large-thumbnail-style"
                                                            src="{{ asset('assets/size_chart') }}/{{ $size->size_chart }}"
                                                            alt="">
                                                    </div>
                                                </a>
                                                @endif
                                            </div>
                                            <input type="file" class="form-control" id="size_chart" name="size_chart">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div id="apndAddMoreSize">
                                            @php
                                                $explode_size = explode(',',$size->size_code);
                                            @endphp
                                            @php
                                                $b_count = 0;
                                            @endphp
                                            @foreach ($explode_size as $size_code)
                                                @if ($b_count == 0)
                                                <div class="mb-2">
                                                    <label class="form-label" for="size_name">Size Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="size_name" value="{{ $size_code }}"
                                                        placeholder="e.g Small, Medium, Extra Large" name="size_name[]">
                                                </div>
                                                @else
                                                <div class="row mt-2 closestsinglessize">
                                                    <div class="col-md-11 pe-0">
                                                        <div class="">
                                                        <input type="text" class="form-control" id="size_name"
                                                        value="{{ $size_code }}" placeholder="e.g Small, Medium, Extra Large" name="size_name[]">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1 d-flex justify-content-end">
                                                        <button type="button" class="btn btn-soft-danger" onclick="delete_size(event)">
                                                        -</button>
                                                    </div>
                                                </div>
                                                @endif
                                                @php
                                                    $b_count++;
                                                @endphp
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <span class="text-info fs-12 c-pointer" onclick="addnewsize(event)">Add New</span>
                                    </div>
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

                                    <div class="col-md-4">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="size_visibility" name="size_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" {{ $size->is_visible == 'Yes' ? 'selected' : '' }}>
                                                    Public</option>
                                                <option value="No" {{ $size->is_visible == 'No' ? 'selected' : '' }}>
                                                    Hidden</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="size_status" name="size_status" data-choices
                                                data-choices-search-false>
                                                <option value="Published"
                                                    {{ $size->category_status == 'Published' ? 'selected' : '' }}>
                                                    Published
                                                </option>
                                                <option value="Scheduled"
                                                    {{ $size->category_status == 'Scheduled' ? 'selected' : '' }}>
                                                    Scheduled
                                                </option>
                                                <option value="Draft"
                                                    {{ $size->category_status == 'Draft' ? 'selected' : '' }}>
                                                    Draft</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="size_publish_date" name="size_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ $size->size_publish_date }}" data-provider="flatpickr"
                                                data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none" id="parent_date_picker"
                                                value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>

                                        </div>

                                    </div>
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
                                    href="{{ route('manage_size') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="create_size">Update
                                    Size</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Size Definition:</b><br>
                            We are implementing a new feature on our e-commerce portal to enhance the visibility and
                            credibility of certain products. As part of this initiative, we kindly request your
                            collaboration in adding a special size to your listed products that meet specific criteria.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Size Categorization:</b><br>
                            Once there, locate the product(s) that qualify for the size based on the predefined criteria,
                            such as best-selling, new arrivals, or promotions. Please ensure that the selected products
                            align with our guidelines and standards.
                        </p>
                        {{-- <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            As the addition of the size will not only benefit your products but also contribute to an improved shopping experience for our customers.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            In the product management interface, you'll find an option labeled "Size" or "Special Label."
                            Click on this option and follow the prompts to attach the designated size to the eligible
                            products. If you encounter any difficulties or have questions during this process, our support
                            team is readily available to assist you.
                        </p> --}}

                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </form>
        </div>
        <!-- container-fluid -->
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            $('#size_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>


    <script>
        $('#create_size').click(function(e) {
            e.preventDefault();
            if ($('#size_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Size Name To Continue',
                    pos: 'bottom-center'
                });
                $('#size_name').focus();
            } else if ($('#size_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Size Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#size_visibility').focus();
            } else if ($('#size_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Size Status To Continue',
                    pos: 'bottom-center'
                });
                $('#size_status').focus();
            } else if ($('#size_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Size Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#size_publish_date').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#createsizeForm')[0]);

                $.ajax({
                    type: "post",
                    url: "{{ route('edit_size_post') }}",
                    data:formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 300) {
                            new Notify({
                                status: 'error',
                                title: 'Duplicate Set',
                                text: 'Set with this name already exists!',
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
                            $(e.target).text("Update Size");
                            $(e.target).attr('disabled', false)
                        } else {
                            window.location.href = window.location.origin+ "/manage-size?success=modified";
                        }
                    }
                });
            }
        });
    </script>
    <script>
        $('#size_status').change(function(e) {
            if ($(this).val() == "Draft") {
                $('#parent_date_picker').removeClass('d-none');
                $('#size_publish_date').addClass('d-none');
                $('#create_size').text('Save Draft');
            } else if ($(this).val() == "Scheduled") {
                $('#parent_date_picker').addClass('d-none');
                $('#size_publish_date').removeClass('d-none');
                $('#create_size').text('Schedule Size');
                $('#size_publish_date').flatpickr({
                    minDate: "today",
                    enableTime: true,
                    dateFormat: "d M Y H:i",
                });
            } else {
                $('#create_size').text('Create Size');
                $('#parent_date_picker').addClass('d-none');
                $('#size_publish_date').removeClass('d-none');
                $('#size_publish_date').flatpickr({
                    minDate: "today",
                    maxDate: "today",
                    enableTime: false,
                    dateFormat: "d M Y H:i",
                });
            }
        });

        function addnewsize(e) {
            let apndAddMoreSize = ` <div class="row mt-2 closestsinglessize">

                                        <div class="col-md-11 pe-0">
                                            <div class="">
                                            <input type="text" class="form-control" id="size_name"
                                                value="" placeholder="e.g Small, Medium, Extra Large" name="size_name[]" placeholder="Enter size set name">
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_size(event)">
                                            -</button>
                                        </div>
                                    </div>`;
            $('#apndAddMoreSize').append(apndAddMoreSize);
        }

        function delete_size(e) {
            $(e.target).closest('.closestsinglessize').remove();
        }
        document.body.querySelector('#size_chart')
            .addEventListener('change', function() {
                if (this.files[0] && this.files[0].type === 'image/jpeg' || this.files[0].type === 'image/gif' || this
                    .files[0] && this.files[0].type ===
                    'image/jpg' || this.files[0] && this.files[0].type === 'image/png' || this.files[0] && this.files[0]
                    .type === 'image/bmp') {} else {
                    Snackbar.show({
                        text: 'Invalid Logo file type. Only JPG, PNG, JPEG, BMP, GIF are allowed.!',
                        pos: 'bottom-center'
                    });
                    $('#size_chart').val(null);
                }
            });
    </script>
@endsection
