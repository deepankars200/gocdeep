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
                        <h4 class="mb-sm-0">Edit Color</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_color') }}">Manage Safety</a>
                                </li>
                                <li class="breadcrumb-item active">Edit Color</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form action="{{ route('edit_color_post') }}" method="POST" id="createcolorForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_color_id" value="{{ Crypt::encryptString($color->color_id) }}">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="color_name">Color Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize" id="color_name"
                                                value="{{ $color->color_name }}" name="color_name" placeholder="Enter color">
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <label class="form-label" for="color_name">Color Code <span
                                                    class="text-danger">*</span></label>
                                            <input type="color" class="form-control form-control-color w-100" id="color_code"
                                            value="{{ $color->color_code }}" name="color_code">
                                        </div>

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
                                            <select class="form-select" id="color_visibility" name="color_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" {{ $color->is_visible == 'Yes' ? 'selected' : '' }}>
                                                    Public</option>
                                                <option value="No" {{ $color->is_visible == 'No' ? 'selected' : '' }}>
                                                    Hidden</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="color_status" name="color_status" data-choices
                                                data-choices-search-false>
                                                <option value="Published"
                                                {{ $color->category_status == 'Published' ? 'selected' : '' }}>
                                                Published
                                            </option>
                                            <option value="Scheduled"
                                                {{ $color->category_status == 'Scheduled' ? 'selected' : '' }}>
                                                Scheduled
                                            </option>
                                            <option value="Draft"
                                                {{ $color->category_status == 'Draft' ? 'selected' : '' }}>
                                                Draft</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="color_publish_date" name="color_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ $color->color_publish_date }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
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
                                    href="{{ route('manage_color') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="create_color">Update
                                    Color</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Color Definition:</b><br>
                            We are implementing a new feature on our e-commerce portal to enhance the visibility and
                            credibility of certain products. As part of this initiative, we kindly request your
                            collaboration in adding a special color to your listed products that meet specific criteria.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Color Categorization:</b><br>
                            Once there, locate the product(s) that qualify for the color based on the predefined criteria,
                            such as best-selling, new arrivals, or promotions. Please ensure that the selected products
                            align with our guidelines and standards.
                        </p>
                        {{-- <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            As the addition of the color will not only benefit your products but also contribute to an improved shopping experience for our customers.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            In the product management interface, you'll find an option labeled "Color" or "Special Label."
                            Click on this option and follow the prompts to attach the designated color to the eligible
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

            $('#color_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>


    <script>
        $('#create_color').click(function(e) {
            e.preventDefault();
            if ($('#color_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Color Name To Continue',
                    pos: 'bottom-center'
                });
                $('#color_name').focus();
            } else if ($('#current_color').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Color Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_color').focus();
            } else if ($('#color_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Color Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#color_visibility').focus();
            } else if ($('#color_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Color Status To Continue',
                    pos: 'bottom-center'
                });
                $('#color_status').focus();
            } else if ($('#color_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Color Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#color_publish_date').focus();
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
    <script>
        $('#color_status').change(function(e) {
            if ($(this).val() == "Draft") {
                $('#parent_date_picker').removeClass('d-none');
                $('#color_publish_date').addClass('d-none');
                $('#create_color').text('Save Draft');
            } else if ($(this).val() == "Scheduled") {
                $('#parent_date_picker').addClass('d-none');
                $('#color_publish_date').removeClass('d-none');
                $('#create_color').text('Schedule Color');
                $('#color_publish_date').flatpickr({
                    minDate: "today",
                    enableTime: true,
                    dateFormat: "d M Y H:i",
                });
            } else {
                $('#create_color').text('Create Color');
                $('#parent_date_picker').addClass('d-none');
                $('#color_publish_date').removeClass('d-none');
                $('#color_publish_date').flatpickr({
                    minDate: "today",
                    maxDate: "today",
                    enableTime: false,
                    dateFormat: "d M Y H:i",
                });
            }
        });
    </script>
@endsection
