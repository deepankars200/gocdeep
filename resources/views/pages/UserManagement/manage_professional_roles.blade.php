@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Professional Roles</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting</a></li>
                                <li class="breadcrumb-item active">Manage Professional Roles</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            {{-- <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <form action="{{ route('add_professional_user_category') }}" method="post"
                                id="userCategoryForm">
                                @csrf
                                <div class="row">

                                    <div class="col-md-4">
                                        <label for="choices-publish-visibility-input" class="form-label">User
                                            Category</label>
                                        <select class="form-select js-example-basic-single" id="primary_category"
                                            name="user_category">
                                            <option value="0" selected>Select</option>
                                            <option value="Professional">Professional</option>
                                            <option value="Bussiness">Bussiness</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a valid user category.</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="choices-publish-visibility-input" class="form-label">Primary
                                            Category</label>
                                        <input type="text" class="form-control" value="" name="secondary_category"
                                            placeholder="Enter Category">
                                        <div class="invalid-feedback">Please enter a primary category name.</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="flex-shrink-0">
                                            <a href="#">
                                                <button type="button" class="btn btn-success add-btn"
                                                    id="create_category_btn"><i class="ri-add-line align-bottom me-1"></i>
                                                    Create</button></a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <form action="{{ route('add_professional_user_sub_category') }}" method="post"
                                id="userSubCategoryForm">
                                @csrf
                                <div class="row">

                                    <div class="col-md-3">
                                        <label for="choices-publish-visibility-input" class="form-label">User
                                            Category</label>
                                        <select class="form-select js-example-basic-single" id="user_category"
                                            name="user_category">
                                            <option value="0" selected>Select</option>
                                            <option value="Professional">Professional</option>
                                            <option value="Bussiness">Bussiness</option>

                                        </select>
                                        <div class="invalid-feedback">Please select a valid user category.</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="choices-publish-visibility-input" class="form-label">Primary
                                            Category</label>
                                        <select class="form-select js-example-basic-single" id="primary_category"
                                            name="primary_category">
                                            <option value="0" selected>Select</option>
                                        </select>
                                       
                                        <div class="invalid-feedback">Please select a primary category name.</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="choices-publish-visibility-input" class="form-label">Secondary
                                            Category</label>
                                        <input type="text" class="form-control" value="" name="secondary_category"
                                            placeholder="Enter Category">
                                        <div class="invalid-feedback">Please enter a primary category name.</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="flex-shrink-0">
                                            <a href="#">
                                                <button type="button" class="btn btn-success add-btn"
                                                    id="create_sub_category_btn"><i
                                                        class="ri-add-line align-bottom me-1"></i>
                                                    Create</button></a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!-- card -->
                    <div class="card card-animate">
                        <a href="{{ route('manage_professional_category') }}">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                            Create Category</p>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-soft-success rounded fs-3">
                                            <i class="bx bx-dollar-circle text-success"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- card -->
                    <div class="card card-animate">
                        <a href="{{ route('manage_professional_subcategory') }}">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                            Create Sub Category</p>
                                    </div>
                                    <div class="avatar-sm flex-shrink-0">
                                        <span class="avatar-title bg-soft-success rounded fs-3">
                                            <i class="bx bx-dollar-circle text-success"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#create_category_btn').on('click', function(e) {
                var primary = $('#primary_category').val();
                var secondary = $('input[name="secondary_category"]').val().trim();

                let isValid = true;

                $('#primary_category').removeClass('is-invalid');
                $('input[name="secondary_category"]').removeClass('is-invalid');

                if ($('#primary_category').val() === "0") {
                    $('#primary_category').addClass('is-invalid');
                    isValid = false;
                    Snackbar.show({
                        text: 'Please Select User Type ',
                        pos: 'bottom-center'
                    });
                }

                if (secondary === "") {
                    $('input[name="secondary_category"]').addClass('is-invalid');
                    isValid = false;
                    Snackbar.show({
                        text: 'Please Enter Primary Category ',
                        pos: 'bottom-center'
                    });
                }

                if (isValid) {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    $('#userCategoryForm').submit();
                }
            });
        });
    </script>
    <script>
        $('#userSubCategoryForm #user_category').on('change', function() {
            let selectedCategory = $(this).val();
            console.log(selectedCategory);
            console.log("option selected");
            if (selectedCategory !== '0') {
                $.ajax({
                    url: "{{ route('get_primary_categories_by_user') }}",
                    type: 'POST',
                    data: {
                        user_category: selectedCategory,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);
                        let primarySelect = $('#userSubCategoryForm #primary_category');
                        primarySelect.empty();
                        primarySelect.append('<option value="0">Select</option>');

                        $.each(response.categories, function(index, item) {
                            primarySelect.append(
                                `<option value="${item.pb_category}" data-id="${item.pb_cat_id}">${item.pb_category}</option>`
                            );
                        });
                    },
                    error: function() {
                        alert('Something went wrong. Please try again.');
                    }
                });
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#create_sub_category_btn').on('click', function(e) {
                e.preventDefault(); // prevent default button action

                var userCategory = $('#userSubCategoryForm #user_category').val();
                var primaryCategory = $('#userSubCategoryForm #primary_category').val().trim();
                var secondaryCategory = $('#userSubCategoryForm input[name="secondary_category"]').val()
                    .trim();

                let isValid = true;

                $('#userSubCategoryForm #user_category').removeClass('is-invalid');
                $('#userSubCategoryForm #primary_category').removeClass('is-invalid');
                $('#userSubCategoryForm input[name="secondary_category"]').removeClass('is-invalid');

                // Validate User Category
                if (userCategory === "0") {
                    $('#userSubCategoryForm #user_category').addClass('is-invalid');
                    isValid = false;
                    Snackbar.show({
                        text: 'Please select User Category',
                        pos: 'bottom-center'
                    });
                }

                // Validate Primary Category (value is now category name like "prof11v", so just check for empty or 0)
                if (primaryCategory === "0" || primaryCategory === "") {
                    $('#userSubCategoryForm #primary_category').addClass('is-invalid');
                    isValid = false;
                    Snackbar.show({
                        text: 'Please select Primary Category',
                        pos: 'bottom-center'
                    });
                }

                // Validate Secondary Category (text input)
                if (secondaryCategory === "") {
                    $('#userSubCategoryForm input[name="secondary_category"]').addClass('is-invalid');
                    isValid = false;
                    Snackbar.show({
                        text: 'Please enter Secondary Category',
                        pos: 'bottom-center'
                    });
                }

                // Submit if all is valid
                if (isValid) {
                    $(this).html(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    $(this).attr('disabled', true);
                    $('#userSubCategoryForm').submit();
                }
            });
        });
    </script>
@endsection
