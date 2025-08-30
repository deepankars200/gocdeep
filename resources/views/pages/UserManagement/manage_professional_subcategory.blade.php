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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Professional Roles</a>
                                </li>
                                <li class="breadcrumb-item active">Manage Professional Sub Category</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <form action="{{ route('add_professional_user_sub_category') }}" method="post"
                                id="userSubCategoryForm">
                                @csrf
                                <div class="row">

                                    {{-- <h5 class="card-title mb-0 flex-grow-1">Create Professional Category </h5> --}}
                                    <input type="text" class="form-control d-none" name="today_date"
                                        id="parent_date_picker" value="{{ now_date_and_time() }}" style="cursor:not-allowed"
                                        readonly>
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
                                        {{-- <input type="text" class="form-control" value="" name="secondary_category"
                                            placeholder="Enter Category"> --}}
                                        <div class="invalid-feedback">Please select a primary category name.</div>
                                    </div>
                                    <div class="col-md-3">
                                        {{-- <div class="col-md-4"> --}}
                                        <label for="choices-publish-visibility-input" class="form-label">Secondary
                                            Category</label>
                                        <input type="text" class="form-control" value="" name="secondary_category"
                                            placeholder="Enter Category">
                                        <div class="invalid-feedback">Please enter a primary category name.</div>
                                        {{-- </div> --}}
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
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                    <thead class="text-muted table-light" style="height: 48px">
                                        <tr class="text-uppercase">
                                            <th scope="col" style="width: 25px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll"
                                                        onclick="select_all(event)" value="option">
                                                </div>
                                            </th>
                                            <th class="sort text-center" data-sort="customer_name">Category</th>
                                            <th class="sort text-center" data-sort="customer_name1">Parent Category</th>
                                            <th class="sort text-center" data-sort="product_name">Role</th>
                                            <th class="sort text-center" data-sort="amount1">Created Date</th>
                                            <th class="sort text-center" data-sort="amount2">Updated Date</th>
                                            <th class="sort text-center" data-sort="city">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data as $item)
                                            @php
                                                // dd($item);
                                            @endphp
                                            <tr>
                                                <th scope="row">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="checkAll"
                                                            value="{{ $item->pb_sub_cat_id }}">
                                                    </div>
                                                </th>
                                                <td class="c-pointer">
                                                    <div>
                                                        <h5 class="fs-14 my-1">{{ $item->pb_sub_category }}
                                                        </h5>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <h5 class="fs-14 my-1 fw-normal">{{ $item->pb_category }}</h5>
                                                </td>
                                                <td class="text-center">
                                                    <h5 class="fs-14 my-1 fw-normal">{{ $item->pb_sub_parent_role }}</h5>
                                                </td>
                                                <td class="text-center">
                                                    <h5 class="fs-14 my-1 fw-normal">{{ $item->pb_sub_cat_create_date }}
                                                    </h5>
                                                </td>
                                                <td class="text-center">
                                                    <h5 class="fs-14 my-1 fw-normal">{{ $item->pb_sub_cat_update_date }}
                                                    </h5>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center">
                                                        <span class="fw-medium">
                                                            <a class="dropdown-item edit-list"
                                                                style="margin: 0; padding: 0;"
                                                                onclick="openUpdateCategoryModal({{ $item->pb_sub_cat_id }})">
                                                                <i class="ri-pencil-fill fs-16"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>

                                        @empty
                                        @endforelse
                                    </tbody>
                                </table>
                                @if (count($data) == 0)
                                    <div class="text-center mb-5">
                                        <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                            trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                            style="width:50px;height:50px">
                                        </lord-icon>
                                        <h5 class="mt-2">No Sub Category Exists</h5>
                                        <p class="text-muted mb-0">We've looked up the database,
                                            We did not get any
                                            category for you.</p>
                                    </div>
                                @endif
                                @if (!empty($data))
                                    {{ $data->onEachSide(0)->links() }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updateCatgeory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="updateexampleModalLabel">Update Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="updateclose-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">
                    <form action="{{ route('edit_professional_user_sub_category') }}" method="post"
                        id="userEditSubCategoryForm">
                        @csrf
                        <div class="row">

                            {{-- <h5 class="card-title mb-0 flex-grow-1">Create Professional Category </h5> --}}
                            <input type="text" class="form-control d-none" name="today_date" id="parent_date_picker"
                                value="{{ now_date_and_time() }}" style="cursor:not-allowed" readonly>
                            <input type="hidden" name="cat_id" value="" id="cat_id">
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
                                <input type="text" class="form-control" value="" id="edit_category_name"
                                    name="secondary_category" placeholder="Enter Category">
                                <div class="invalid-feedback">Please enter a primary category name.</div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="button" class="btn btn-info me-sm-3 w-lg" id="update_category_btn">Update
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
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
        $('#userEditSubCategoryForm #user_category').on('change', function() {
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
                        let primarySelect = $('#userEditSubCategoryForm #primary_category');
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
    <script>
        function openUpdateCategoryModal(catId) {
            var updateCatgeory = new bootstrap.Modal(document.getElementById('updateCatgeory'), {
                keyboard: false
            })
            $.ajax({
                type: "GET",
                url: "{{ route('get_professional_sub_category_details') }}",
                data: {
                    cat_id: catId
                },
                success: function(response) {
                    if (response.data && response.data.length > 0) {
                        let category = response.data[0];
                        console.log(category);
                        // 
                        $.ajax({
                            url: "{{ route('get_primary_categories_by_user') }}",
                            type: 'POST',
                            data: {
                                user_category: category.pb_sub_parent_role,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response2) {
                                let primarySelect = $('#userEditSubCategoryForm #primary_category');
                                primarySelect.empty();
                                primarySelect.append('<option value="0">Select</option>');

                                $.each(response2.categories, function(index, item) {
                                    primarySelect.append(
                                        `<option value="${item.pb_category}" data-id="${item.pb_cat_id}">${item.pb_category}</option>`
                                    );
                                });

                                // After loading options, set selected primary category
                                primarySelect.val(category.pb_category);
                            },
                            error: function() {
                                alert('Something went wrong while loading primary categories.');
                            }
                        });



                        // 
                        $('#userEditSubCategoryForm #edit_category_name').val(category.pb_sub_category);
                        $('#userEditSubCategoryForm #primary_category').val(category.pb_category);
                        $('#userEditSubCategoryForm #user_category').val(category.pb_sub_parent_role);
                        $('#userEditSubCategoryForm #cat_id').val(category.pb_sub_cat_id);
                    }
                }
            });
            updateCatgeory.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#update_category_btn').on('click', function(e) {
                e.preventDefault(); // prevent form submit

                let isValid = true;

                // Clear all previous validation errors
                $('#userEditSubCategoryForm').find('.form-control, .form-select').removeClass('is-invalid');

                // Validate User Category
                if ($('#userEditSubCategoryForm #user_category').val() == "0") {
                    $('#userEditSubCategoryForm #user_category').addClass('is-invalid');
                    isValid = false;
                }

                // Validate Primary Category
                if ($('#userEditSubCategoryForm #primary_category').val() == "0") {
                    $('#userEditSubCategoryForm #primary_category').addClass('is-invalid');
                    isValid = false;
                }

                // Validate Secondary Category (edit_category_name)
                if ($('#userEditSubCategoryForm #edit_category_name').val().trim() == "") {
                    $('#userEditSubCategoryForm #edit_category_name').addClass('is-invalid');
                    isValid = false;
                }

                if (isValid) {
                    $(this).html(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    $(this).attr('disabled', true);
                    $('#userEditSubCategoryForm').submit();
                }
            });
        })
    </script>
@endsection
