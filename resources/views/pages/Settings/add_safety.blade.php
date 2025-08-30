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
                        <h4 class="mb-sm-0">Create Safety Information</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_safety') }}">Manage Safety</a>
                                </li>
                                <li class="breadcrumb-item active">Add Safety Information</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form action="{{ route('add_safety_post') }}" method="POST" id="createsafetyForm" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="safety_name">Safety Information Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="safety_name"
                                        value="" name="safety_name" placeholder="Enter safety">
                                </div>

                                <div>
                                    <label>Safety Information Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="safety_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="safety_description" id="current_safety">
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
                                            <select class="form-select" id="safety_visibility" name="safety_visibility"
                                                data-choices data-choices-search-false>
                                                <option value="Yes" selected>Public</option>
                                                <option value="No">Hidden</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="safety_status" name="safety_status" data-choices
                                                data-choices-search-false>
                                                <option value="Published" selected>Published</option>
                                                <option value="Scheduled">Scheduled</option>
                                                <option value="Draft">Draft</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="safety_publish_date" name="safety_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                                <input type="text" class="form-control d-none" id="parent_date_picker" value="{{now_date_and_time()}}" style="cursor:not-allowed"
                                                disabled>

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
                                    href="{{ route('manage_safety') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="create_safety">Create
                                    Safety Information</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Safety Information Definition:</b><br>
                            We are implementing a new feature on our e-commerce portal to enhance the visibility and
                            credibility of certain products. As part of this initiative, we kindly request your
                            collaboration in adding a special safety to your listed products that meet specific criteria.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Safety Information Categorization:</b><br>
                            Once there, locate the product(s) that qualify for the safety based on the predefined criteria,
                            such as best-selling, new arrivals, or promotions. Please ensure that the selected products
                            align with our guidelines and standards.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            As the addition of the safety will not only benefit your products but also contribute to an improved shopping experience for our customers.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            In the product management interface, you'll find an option labeled "Safety Information" or "Special Label."
                            Click on this option and follow the prompts to attach the designated safety to the eligible
                            products. If you encounter any difficulties or have questions during this process, our support
                            team is readily available to assist you.
                        </p>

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
    <!-- quill js -->
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>


    <script>
        $(document).on('keyup', '#safety_name', function(e) {
            if ($('#safety_name').val() !== '') {
                $('#safety_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#safety_slug').val(makeSlug($(this).val()))
            }
        });
        const makeEachLetterOfWordCapitalize = (text) => {
            return text.split(" ").map(part => {
                if (part.length > 0)
                    return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
            }).join(" ");
        }
        const makeSlug = (text) => {
            return text.split(" ").join("-").toLowerCase()
        }
        $(document).ready(function() {

            $('#safety_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>

    <script>
        var quill = new Quill('#safety_description', {
            theme: 'snow',
            placeholder: 'Enter safety description Mention a concise summary of the safety.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_safety').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/safety/");
        });
    </script>
    <script>
        $('#create_safety').click(function(e) {
            e.preventDefault();
            if ($('#safety_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Safety Information Name To Continue',
                    pos: 'bottom-center'
                });
                $('#safety_name').focus();
            } else if ($('#current_safety').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Safety Information Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_safety').focus();
            } else if ($('#safety_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Safety Information Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#safety_visibility').focus();
            } else if ($('#safety_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Safety Information Status To Continue',
                    pos: 'bottom-center'
                });
                $('#safety_status').focus();
            } else if ($('#safety_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Safety Information Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#safety_publish_date').focus();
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
            $('#safety_status').change(function(e) {
                if ($(this).val() == "Draft") {
                    $('#parent_date_picker').removeClass('d-none');
                    $('#safety_publish_date').addClass('d-none');
                    $('#create_safety').text('Save Draft');
                } else if ($(this).val() == "Scheduled") {
                    $('#parent_date_picker').addClass('d-none');
                    $('#safety_publish_date').removeClass('d-none');
                    $('#create_safety').text('Schedule Safety Information');
                    $('#safety_publish_date').flatpickr({
                        minDate: "today",
                        enableTime: true,
                        dateFormat: "d M Y H:i",
                    });
                } else {
                    $('#create_safety').text('Create Safety Information');
                    $('#parent_date_picker').addClass('d-none');
                    $('#safety_publish_date').removeClass('d-none');
                    $('#safety_publish_date').flatpickr({
                        minDate: "today",
                        maxDate: "today",
                        enableTime: false,
                        dateFormat: "d M Y H:i",
                    });
                }
            });
        </script>
@endsection
