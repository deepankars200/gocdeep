@extends('master-layout')
@section('page-content')
    <!-- Plugins css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
    <!-- slik  -->
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <!-- slik theme  -->
    <link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    {{-- jspdf --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage HSN/SAC Code</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                <li class="breadcrumb-item active">Manage HSN/SAC Code</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">

                                <h5 class="card-title mb-0 flex-grow-1">List Of HSN/SAC <span
                                        class="fs-14">({{ $hsnsacCount }})</span>
                                </h5>
                                <button id="create-hsn" class="btn btn-success add-btn me-1" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false" onclick="openHSCSACForm(event)"><i
                                        class="ri-add-line align-bottom me-1"></i> Create
                                    HSN/SAC Code</button>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="product_name" class="form-control search"
                                                value="{{ isset($name) && $name !== '' ? $name : '' }}"
                                                placeholder="Search for Product...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-2 text-end">
                                        <div>
                                            <button type="submit" class="btn btn-success"> <i
                                                    class="ri-equalizer-fill me-1 align-bottom"></i>
                                                Search
                                            </button>
                                            <a class="btn btn-primary" href="{{ route('manage_inventory') }}">Reset</a>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                            @isset($name)
                                <div class="mt-1">
                                    <span>searching for <span style="color: blue">"{{ $name }}"</span></span>
                                </div>
                            @endisset
                        </div>
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                <div class="tab-pane active" id="productnav-published" role="tabpanel">
                                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                        <thead class="text-muted table-light" style="height: 48px">
                                            <tr class="text-uppercase">
                                                <th scope="col" style="width: 25px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="checkAll"
                                                            onclick="select_all(event)" value="option">
                                                    </div>
                                                </th>
                                                <th class="sort" data-column-id="product" data-sort="customer_name"
                                                    style="width:150px;">HSN</th>
                                                <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                    style="width:80px;">No of sku's</th>
                                                <th class="sort text-center" data-column-id="tax" data-sort="product_name"
                                                    style="width:80px;">Tax Slab</th>
                                                <th class="sort text-center" data-column-id="description"
                                                    data-sort="description" style="width:80px;">Description</th>
                                                <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                    style="width:150px;">Last Modified</th>
                                                <th class="sort text-center" data-column-id="published"
                                                    data-sort="published" style="width:120px;">
                                                    Modified By</th>
                                                <th class="sort text-center" data-column-id="update" data-sort="update"
                                                    style="width:120px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                // dd($hsnsac_code);
                                            @endphp
                                            @forelse ($hsnsac_code as $hsnsac_code)
                                                {{-- @php
                                                    $sku_code_arr=explode(',', $hsnsac_code->sku_codes);
                                                @endphp --}}
                                                <tr>
                                                    <td data-column-id="#" class="gridjs-td"><span>
                                                            <div class="form-check checkbox-product-list">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $hsnsac_code->product_id }}"
                                                                    id="checkbox-1">
                                                                <label class="form-check-label" for="checkbox-1"></label>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="product" class="gridjs-td"><span>
                                                            {{ $hsnsac_code->hsn_sac_code }}
                                                        </span>
                                                    </td>
                                                    <td data-column-id="stock" class="gridjs-td">
                                                        @forelse ($hsnsac_code->sku_codes as $sku_code)
                                                            {{ $sku_code }}<br>
                                                        @empty
                                                        @endforelse
                                                        {{-- {{$hsnsac_code->sku_codes}} --}}
                                                    </td>
                                                    <td data-column-id="tax" class="gridjs-td text-center">
                                                        <span class="fw-medium">
                                                            {{ $hsnsac_code->hsn_sac_tax }}%
                                                        </span>
                                                    </td>
                                                    <td data-column-id="description" class="gridjs-td text-center">
                                                        <span class="fw-medium">
                                                            {{ $hsnsac_code->hsn_sac_description == ' ' ? 'NA' : strip_tags(Str::limit($hsnsac_code->hsn_sac_description, 20)) }}
                                                        </span>
                                                    </td>
                                                    <td data-column-id="last-modified" class="gridjs-td text-center">
                                                        <span class="fw-medium">
                                                            {{ $hsnsac_code->modified_at }} {{ $hsnsac_code->time }}
                                                        </span>
                                                    </td>
                                                    <td data-column-id="modified-by" class="gridjs-td text-center">
                                                        <span class="fw-medium">
                                                            {{ $hsnsac_code->modified_by }}
                                                        </span>
                                                    </td>
                                                    <td data-column-id="update" class="gridjs-td text-center">
                                                        <span class="fw-medium">
                                                            <a class="dropdown-item edit-list"
                                                                style="margin: 0; padding: 0;"
                                                                onclick="openUpdateHsnModal({{ $hsnsac_code->hsn_sac_id }})">
                                                                <i class="ri-pencil-fill fs-16"></i>
                                                            </a>
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="createHSNSAC" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Add New HSN/SAC</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">

                    <form action="{{ route('add_hsn_sac_post') }}" method="POST" id="createhsn_sacForm"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-0">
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
                        <div class="card d-none">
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
                                            <input type="text" class="form-control d-none" id="parent_date_picker"
                                                value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="create_hsn_sac">Create
                            HSN/SAC</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- update modal --}}
    <div class="modal fade" id="updateHSNSAC" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="updateexampleModalLabel">Update HSN/SAC</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="updateclose-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">

                    <form action="{{ route('edit_hsn_sac_post') }}" method="POST" id="updatehsn_sacForm"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label" for="hsn_sac_code">HSN/SAC Code <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control " id="updatehsn_sac_code"
                                                onkeypress="validate_mo(event)" maxlength="10" value=""
                                                name="hsn_sac_code" placeholder="Enter HSN/SAC">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="hsn_sac_tax">HSN/SAC Tax % <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " id="updatehsn_sac_tax"
                                                    onkeypress="validate_mo(event)" maxlength="2" value=""
                                                    name="hsn_sac_tax" placeholder="Enter HSN/SAC Tax">
                                                <span class="input-group-text" id="updatebasic-addon2">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label>HSN/SAC Description <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="updatehsn_sac_description" style="height: 200px;">

                                    </div>
                                    <input type="hidden" name="hsn_sac_description" id="updatecurrent_hsn_sac">
                                </div>
                            </div>
                        </div>
                        <div class="card d-none">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-4">
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Visibility
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="updatehsn_sac_visibility"
                                                name="hsn_sac_visibility" data-choices data-choices-search-false>
                                                <option value="Yes" selected>Public</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-status-input" class="form-label">Status <span
                                                    class="text-danger">*</span></label>

                                            <select class="form-select" id="updatehsn_sac_status" name="hsn_sac_status"
                                                data-choices data-choices-search-false>
                                                <option value="Published" selected>Published</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="updatehsn_sac_publish_date"
                                                name="hsn_sac_publish_date" class="form-control"
                                                placeholder="Enter publish date"
                                                value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none"
                                                id="updateparent_date_picker" value="{{ now_date_and_time() }}"
                                                style="cursor:not-allowed" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="update_hsn_sac">Update
                            HSN/SAC</button>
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
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/select2.init.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
    <script>
        var quill = new Quill('#hsn_sac_description', {
            theme: 'snow',
            placeholder: 'Enter HSN/SAC description Mention a concise summary of the HSN/SAC.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_hsn_sac').val(justHtml);
        });
        $(document).on('keyup', '#product_name', function(e) {
            if ($('#product_name').val() !== '') {
                $('#product_name').val(makeEachLetterOfWordCapitalize($(this).val()))
                $('#product_slug').val(makeSlug($(this).val()))
            }
        });
        const makeEachLetterOfWordCapitalize = (text) => {
            return text.split(" ").map(part => {
                if (part.length > 0)
                    return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
            }).join(" ");
        }
        const makeSlug = (text) => {
            let filterSlash = text.split("/").join("-").toLowerCase()
            return filterSlash.split(" ").join("-").toLowerCase()
        }
        $(document).ready(function() {
            $('#product_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        function openHSCSACForm(e) {
            var createHSNSAC = new bootstrap.Modal(document.getElementById('createHSNSAC'), {
                keyboard: false
            })
            createHSNSAC.show();
        }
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
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#createhsn_sacForm')[0]);
                $.ajax({
                    type: "POST",
                    url: "{{ route('add_hsn_sac_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        new Notify({
                            status: 'success',
                            title: 'HSN/SAC Added',
                            text: 'HSN/SAC has been added successfully',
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
                        var instanceHSNSAC = document.getElementById('createHSNSAC')
                        var closeHSNSAC = bootstrap.Modal.getInstance(instanceHSNSAC)
                        closeHSNSAC.hide();
                        $(e.target).text("Create HSN/SAC");
                        $(e.target).attr('disabled', false);
                        $('#hsn_sac_code').empty();
                        window.location.reload();
                        // $.ajax({
                        //     type: "get",
                        //     url: "{{ route('get_all_hsn_sac') }}",
                        //     success: function(response) {
                        //         $.each(response.hsn_sac, function(indexInArray, element) {
                        //             $('#hsn_sac_code').append(
                        //                 `<option value="${element.hsn_sac_id}">${element.hsn_sac_code}</option>`
                        //             );
                        //         });
                        //         $('#hsn_sac_code').select2();
                        //     }
                        // });
                    }
                });
            }
        });
    </script>

    {{-- start update hsn / edit action  --}}
    <script>
        function openUpdateHsnModal(hsn_sac_id) {
            var updateHSNSAC = new bootstrap.Modal(document.getElementById('updateHSNSAC'), {
                keyboard: false
            })

            $.ajax({
                type: 'get',
                url: `{{ route('encrypt_id', ':id') }}`.replace(':id', hsn_sac_id),
                success: function(resp) {
                    $.ajax({
                        type: 'get',
                        url: `{{ route('get_hsn_sac_details', ':id') }}`.replace(':id', resp),
                        success: function(response) {

                            // Assuming the response contains the hsn_sac_code field you want to set
                            $('#updatehsn_sac_code').val(response.hsn_sac.hsn_sac_code);
                            // $('#updatehsn_sac_code').prop('disabled', true);
                            $('#updatehsn_sac_tax').val(response.hsn_sac.hsn_sac_tax);
                            updateQuill.root.innerHTML=response.hsn_sac.hsn_sac_description;
                            $('updatehsn_sac_visibility').val(response.hsn_sac.is_visible);
                            $('#updatehsn_sac_status').val(response.hsn_sac.hsn_sac_status);
                            $('updatehsn_sac_publish_date').val(response.hsn_sac.hsn_sac_publish_date);
                            $('#updatehsn_sac_code').attr('data-id', resp);

                            // Show the element (if required)
                            updateHSNSAC.show();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching HSN/SAC details:', error);
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error encrypting ID:', error);
                }
            });

        }
    </script>
    <script>
        $('#update_hsn_sac').click(function(e) {
            e.preventDefault();
            if ($('#updatehsn_sac_code').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Code To Continue',
                    pos: 'bottom-center'
                });
                $('#updatehsn_sac_code').focus();
            } else if ($('#updatehsn_sac_tax').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Tax To Continue',
                    pos: 'bottom-center'
                });
                $('#updatehsn_sac_tax').focus();
            } else if ($('#updatecurrent_hsn_sac').val() == "") {
                Snackbar.show({
                    text: 'Please Enter HSN/SAC Description To Continue',
                    pos: 'bottom-center'
                });
                $('#updatecurrent_hsn_sac').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData($('#updatehsn_sacForm')[0]);
                let hsn_sac_id=$('#updatehsn_sac_code').attr('data-id');
                formData.append('edit_hsn_sac_id', hsn_sac_id);
                $.ajax({
                    type: "POST",
                    url: "{{ route('edit_hsn_sac_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        new Notify({
                            status: 'success',
                            title: 'HSN/SAC Updated',
                            text: 'HSN/SAC has been updated successfully',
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
                        var instanceHSNSAC = document.getElementById('updateHSNSAC')
                        var closeHSNSAC = bootstrap.Modal.getInstance(instanceHSNSAC)
                        closeHSNSAC.hide();
                        $(e.target).text("Update HSN/SAC");
                        $(e.target).attr('disabled', false);
                        window.location.reload();
                        // $.ajax({
                        //     type: "get",
                        //     url: "{{ route('get_all_hsn_sac') }}",
                        //     success: function(response) {
                        //         $.each(response.hsn_sac, function(indexInArray, element) {
                        //             $('#hsn_sac_code').append(
                        //                 `<option value="${element.hsn_sac_id}">${element.hsn_sac_code}</option>`
                        //             );
                        //         });
                        //         $('#hsn_sac_code').select2();
                        //     }
                        // });
                    }
                });
            }
        });
    </script>
    <script>
        var updateQuill = new Quill('#updatehsn_sac_description', {
            theme: 'snow',
            placeholder: 'Enter HSN/SAC description Mention a concise summary of the HSN/SAC.',
        });
        updateQuill.on('text-change', function(delta, source) {
            var justHtml = updateQuill.root.innerHTML;
            $('#updatecurrent_hsn_sac').val(justHtml);
        });
        $(document).ready(function() {
            $('#updateproduct_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
@endsection
