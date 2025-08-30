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
                        <h4 class="mb-sm-0">Create HSN/SAC</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item "><a href="{{ route('manage_hsn_sac') }}">Manage HSN/SAC</a>
                                </li>
                                <li class="breadcrumb-item active">Add HSN/SAC</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form action="{{ route('add_hsn_sac_post') }}" method="POST" id="createhsn_sacForm"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="hsn_sac_code">HSN/SAC Code <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control " id="hsn_sac_code"
                                                onkeypress="validate_mo(event)" maxlength="10" value=""
                                                name="hsn_sac_code" placeholder="Enter HSN/SAC">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="hsn_sac_tax">HSN/SAC Tax % <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " id="hsn_sac_tax"
                                                    onkeypress="validate_mo(event)" maxlength="2" value=""
                                                    name="hsn_sac_tax" placeholder="Enter HSN/SAC Tax">
                                                <span class="input-group-text" id="basic-addon2">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label>HSN/SAC Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="hsn_sac_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="hsn_sac_description" id="current_hsn_sac">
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
                                            <select class="form-select" id="hsn_sac_visibility" name="hsn_sac_visibility"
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

                                            <select class="form-select" id="hsn_sac_status" name="hsn_sac_status"
                                                data-choices data-choices-search-false>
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
                                            <input type="text" id="hsn_sac_publish_date" name="hsn_sac_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none" id="parent_date_picker" value="{{now_date_and_time()}}" style="cursor:not-allowed"
                                                disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                        <div class="card text-center">
                            <div class="mt-4 mb-4">
                                {{-- <button type="reset"
                                    class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_hsn_sac') }}">Cancel</a>
                                <button type="submit" class="btn btn-info w-lg" id="create_hsn_sac">Create
                                    HSN/SAC</button>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>HSN/SAC Definition:</b><br>
                            In order to enhance the efficiency of our operations and ensure compliance with taxation
                            regulations, we kindly request your assistance in adding Harmonized System Nomenclature (HSN) or
                            Service Accounting Code (SAC) to your product listings.
                        </p>
                        <p class="text-muted mb-2">
                            <b>HSN/SAC Categorization:</b><br>
                            Once there, you should find an option to edit or update product details. In this section, there
                            should be a field specifically designated for entering the HSN or SAC code corresponding to each
                            product. If you encounter any difficulties or have questions about which code to use for a
                            particular product category, please refer to the official HSN/SAC code directory.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Ensure that you update the codes for all your products within the stipulated timeframe to avoid
                            any disruptions in sales. This process is crucial for accurate tax calculations, and it helps us
                            provide customers with transparent information about the products they purchase.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Your prompt attention to this matter is highly appreciated. If you have any further questions or
                            require assistance during this process, do not hesitate to contact our support team.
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
        var websiteReg =
            /^(https?:\/\/.)?((w{3}\.)?)[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,6}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)$/;
    </script>
    <script>
        $(document).ready(function() {

            $('#hsn_sac_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        var quill = new Quill('#hsn_sac_description', {
            theme: 'snow',
            placeholder: 'Enter HSN/SAC description Mention a concise summary of the HSN/SAC.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_hsn_sac').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/hsn_sac/");
        });
    </script>
    <script>
        $('#create_hsn_sac').click(function(e) {
            e.preventDefault();
            if ($('#hsn_sac_code').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Code To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_code').focus();
            } else if ($('#hsn_sac_tax').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Tax To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_tax').focus();
            } else if ($('#current_hsn_sac').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_hsn_sac').focus();
            } else if ($('#hsn_sac_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Visibility To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_visibility').focus();
            } else if ($('#hsn_sac_status').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Status To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_status').focus();
            } else if ($('#hsn_sac_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#hsn_sac_publish_date').focus();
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
        $('#hsn_sac_status').change(function(e) {
            if ($(this).val() == "Draft") {
                $('#parent_date_picker').removeClass('d-none');
                $('#hsn_sac_publish_date').addClass('d-none');
                $('#create_hsn_sac').text('Save Draft');
            } else if ($(this).val() == "Scheduled") {
                $('#parent_date_picker').addClass('d-none');
                $('#hsn_sac_publish_date').removeClass('d-none');
                $('#create_hsn_sac').text('Schedule HSN/SAC');
                $('#hsn_sac_publish_date').flatpickr({
                    minDate: "today",
                    enableTime: true,
                    dateFormat: "d M Y H:i",
                });
            } else {
                $('#create_hsn_sac').text('Create HSN/SAC');
                $('#parent_date_picker').addClass('d-none');
                $('#hsn_sac_publish_date').removeClass('d-none');
                $('#hsn_sac_publish_date').flatpickr({
                    minDate: "today",
                    maxDate: "today",
                    enableTime: false,
                    dateFormat: "d M Y H:i",
                });
            }
        });
    </script>
@endsection
