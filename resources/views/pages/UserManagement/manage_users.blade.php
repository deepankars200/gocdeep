@extends('master-layout')
@section('page-content')
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Users</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">User Management</a></li>
                                <li class="breadcrumb-item active">Manage Users</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="card">
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-sm-8">
                            <form action="{{ route('user_filter') }}" method="POST" class="d-flex">
                                @csrf
                                <div class="search-box">
                                    <input type="text" id="SearchField" name="team_name"
                                        value="{{ isset($user_name) ? $user_name : '' }}" class="form-control"
                                        placeholder="Search for teams...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                                {{-- Adding button for filter --}}
                                <div class="col-xxl-2 col-sm-2 text-end">
                                    <div>
                                        <button type="submit" class="btn btn-primary" id="FilterButton"> <i
                                                class="ri-equalizer-fill me-1 align-bottom"></i>
                                            Filters
                                        </button>
                                        <a class="btn btn-primary" href="{{ route('manage_users') }}">Reset</a>
                                    </div>
                                </div>
                            </form>
                            {{-- End filter button --}}
                        </div>
                        <!--end col-->
                        <div class="col-sm-auto ms-auto">
                            <div class="list-grid-nav hstack gap-1">
                                <button type="button" id="grid-view-button"
                                    class="btn btn-soft-info nav-link btn-icon fs-14 active filter-button"><i
                                        class="ri-grid-fill"></i></button>
                                <button type="button" id="list-view-button"
                                    class="btn btn-soft-info nav-link  btn-icon fs-14 filter-button"><i
                                        class="ri-list-unordered"></i></button>
                                <button type="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false" class="btn btn-soft-info btn-icon fs-14"><i
                                        class="ri-more-2-fill"></i></button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">All</a></li>
                                    <li><a class="dropdown-item" href="#">Last Week</a></li>
                                    <li><a class="dropdown-item" href="#">Last Month</a></li>
                                    <li><a class="dropdown-item" href="#">Last Year</a></li>
                                </ul>
                                @if (in_array('userC', request()->user_right ?? []))
                                    <button class="btn btn-success" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasAddUser"><i class="ri-add-fill me-1 align-bottom"
                                            data-bs-toggle="tooltip" title="Create a new user"></i> Add User</button>
                                @else
                                    <button class="btn btn-light" data-bs-toggle="tooltip" title="Right Not Assigned"
                                        style="cursor: not-allowed"><i class="ri-add-fill me-1 align-bottom"></i> Add
                                        User</button>
                                @endif
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <div class="team-list grid-view-filter row">
                            @php
                                // dd($get_users);
                            @endphp
                            @forelse ($get_users as $user)
                                <div class="col">
                                    <div class="card team-box">
                                        <div class="team-cover">
                                            <img src="{{ asset('assets/images/small/img-12.jpg') }}" alt=""
                                                class="img-fluid" />
                                        </div>
                                        <div class="card-body p-4">
                                            <div class="row align-items-center team-row">
                                                <div class="col team-settings">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="bookmark-icon flex-shrink-0 me-2">
                                                                <input type="checkbox" id="favourite12"
                                                                    class="bookmark-input bookmark-hide" checked />
                                                                <label for="favourite12" class="btn-star">
                                                                    <svg width="20" height="20">
                                                                        <use xlink:href="#icon-star" />
                                                                    </svg>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col text-end dropdown">
                                                            <a href="javascript:void(0);" id="dropdownMenuLink3"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="ri-more-fill fs-17"></i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-end"
                                                                aria-labelledby="dropdownMenuLink3">
                                                                @if (in_array('userW', request()->user_right ?? []))
                                                                    <li><a class="dropdown-item"
                                                                            href="javascript:void(0);"
                                                                            onclick="openEditUser(event,'{{ Crypt::encryptString($user->u_id) }}','{{ $user->role_id }}')"><i
                                                                                class="ri-edit-line me-2 align-middle"></i>Edit</a>
                                                                    </li>
                                                                @else
                                                                    <li><a class="dropdown-item"
                                                                            href="javascript:void(0);"
                                                                            data-bs-toggle="tooltip"
                                                                            title="Right Not Assigned"
                                                                            style="cursor: not-allowed"><i
                                                                                class="ri-edit-line me-2 align-middle"></i>Edit</a>
                                                                    </li>
                                                                @endif
                                                                @if (in_array('userW', request()->user_right ?? []))
                                                                    <li><a class="dropdown-item"
                                                                            href="javascript:void(0);"
                                                                            onclick="openUserDetails(event,'{{ Crypt::encryptString($user->u_id) }}','{{ $user->role_id }}')"><i
                                                                                class="ri-edit-line me-2 align-middle"></i>Update
                                                                            Details</a>
                                                                    </li>
                                                                @else
                                                                    <li><a class="dropdown-item"
                                                                            href="javascript:void(0);"
                                                                            data-bs-toggle="tooltip"
                                                                            title="Right Not Assigned"
                                                                            style="cursor: not-allowed"><i
                                                                                class="ri-edit-line me-2 align-middle"></i>Update
                                                                            Details</a>
                                                                    </li>
                                                                @endif
                                                                @if (in_array('userD', request()->user_right ?? []))
                                                                    <li><a class="dropdown-item"
                                                                            href="javascript:void(0);"
                                                                            onclick="deleteUser(event,'{{ Crypt::encryptString($user->u_id) }}')"><i
                                                                                class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a>
                                                                    </li>
                                                                @else
                                                                    <li><a class="dropdown-item"
                                                                            href="javascript:void(0);"
                                                                            data-bs-toggle="tooltip"
                                                                            title="Right Not Assigned"
                                                                            style="cursor: not-allowed"><i
                                                                                class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-lg-4 col">
                                                    <div class="team-profile-img">
                                                        @if ($user->profile_image == '' || $user->profile_image == null)
                                                            <div
                                                                class="avatar-lg img-thumbnail rounded-circle flex-shrink-0">
                                                                <div
                                                                    class="avatar-title bg-soft-danger text-danger rounded-circle">
                                                                    {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div
                                                                class="avatar-lg img-thumbnail rounded-circle flex-shrink-0">
                                                                <img src="{{ asset('assets/profile_image/') . '/' . $user->profile_image }}"
                                                                    {{ profile_img_error() }} alt=""
                                                                    class="img-fluid d-block rounded-circle" />
                                                            </div>
                                                        @endif
                                                        <div class="team-content">
                                                            <a data-bs-toggle="offcanvas" href="#offcanvasExample"
                                                                aria-controls="offcanvasExample">
                                                                <h5 class="fs-16 mb-1">{{ $user->name }}</h5>
                                                            </a>
                                                            <p class="text-muted mb-0">{{ $user->designation }}</p>
                                                            <p class="text-muted mb-0"><span
                                                                    class="badge badge-soft-info">{{ get_role_name($user->role_id) }}</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-lg-4 col">
                                                    <div class="row text-muted text-center">
                                                        <div class="col-6 border-end border-end-dashed">
                                                            <h5 class="mb-1">0</h5>
                                                            <p class="text-muted mb-0">Products</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <h5 class="mb-1">0</h5>
                                                            <p class="text-muted mb-0">Tasks</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-lg-2 col">
                                                    <div class="text-end">
                                                        <a href="#!" class="btn btn-light view-btn">View
                                                            Profile</a>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </div>
                                    </div>
                                    <!--end card-->
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <!--end row-->
                        @if (count($get_users) == 0)
                            <div class="text-center mb-5">
                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                    colors="primary:#121331,secondary:#08a88a" style="width:50px;height:50px">
                                </lord-icon>
                                <h5 class="mt-2">No Users Exists</h5>
                                <p class="text-muted mb-0">We've looked up the database,
                                    We did not get any
                                    users for you.</p>
                            </div>
                        @endif
                    </div>
                </div><!-- end col -->
            </div>
            <!--end row-->

            <svg class="bookmark-hide">
                <symbol viewBox="0 0 24 24" stroke="currentColor" fill="var(--color-svg)" id="icon-star">
                    <path stroke-width=".4"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                    </path>
                </symbol>
            </svg>

        </div><!-- container-fluid -->
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel"
        aria-modal="true" role="dialog">
        <div class="offcanvas-header card-header p-3 bg-light">
            <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Add User</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">

                        <div class="mb-3 fv-plugins-icon-container">
                            <label class="form-label" for="first_name">First Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control text-capitalize" id="first_name"
                                placeholder="John" name="first_name" aria-label="John">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">

                        <div class="mb-3 fv-plugins-icon-container">
                            <label class="form-label" for="last_name">Last Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control text-capitalize" id="last_name" placeholder="Doe"
                                name="last_name" aria-label="Doe">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                    <input type="text" id="email" class="form-control text-lowercase"
                        placeholder="john.doe@example.com" aria-label="john.doe@example.com" name="email">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                {{-- field for gender start --}}
                <div class="mb-3">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <select class="form-select bg-light js-example-basic-single" name="gender" id="gender">
                        <option value="">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                {{-- field for gender end --}}
                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" id="phone" onkeypress="validate_mo(event)" maxlength="10" minlength="10"
                        class="form-control phone-mask" placeholder="0000000000" name="phone">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                    <input type="password" id="password" maxlength="15" minlength="6" class="form-control"
                        placeholder="Password" name="password">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="designation">Designation <span class="text-danger">*</span></label>
                    <input type="text" id="designation" class="form-control text-capitalize"
                        placeholder="Web Developer" aria-label="jdoe1" name="designation">
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Role <span class="text-danger">*</span></label>
                    <select class="form-select bg-light js-example-basic-single" name="role_id" id="role_id">
                        @php
                            $get_config_role = get_config_role();
                            // dd($get_config_role);
                        @endphp
                        <option value="">Select Role</option>
                        @forelse ($get_config_role as $role)
                            <option value="{{ $role->role_id }}">{{ $role->role_name }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="add-user-company">Date Of Birth</label>
                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                        placeholder="DD-MM-YYYY" data-date-format="d M Y" name="dob" readonly="readonly"
                        id="dob">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="profile_image">Profile Image</label>
                    <input type="file" id="profile_image" class="form-control" aria-label="jdoe1"
                        name="profile_image">
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                        data-bs-dismiss="offcanvas">Cancel</button>
                    <button type="submit" class="btn btn-info" id="create_user">Create User</button>
                </div>
            </form>
        </div>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel"
        aria-modal="true" role="dialog">
        <div class="offcanvas-header card-header p-3 bg-light">
            <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Edit User</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="editNewUserForm"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_user_id" id="edit_user_id">
                <div class="row">
                    <div class="col-md-6">

                        <div class="mb-3 fv-plugins-icon-container">
                            <label class="form-label" for="first_name">First Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control text-capitalize" id="edit_first_name"
                                placeholder="John" name="first_name" aria-label="John">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">

                        <div class="mb-3 fv-plugins-icon-container">
                            <label class="form-label" for="last_name">Last Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control text-capitalize" id="edit_last_name"
                                placeholder="Doe" name="last_name" aria-label="Doe">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                    <input type="text" id="edit_email" class="form-control text-lowercase"
                        placeholder="john.doe@example.com" aria-label="john.doe@example.com" name="email">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                {{-- field for gender start --}}
                <div class="mb-3">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <select class="form-select bg-light js-example-basic-single" name="gender" id="edit_gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                {{-- field for gender end --}}
                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" id="edit_phone" onkeypress="validate_mo(event)" maxlength="10" minlength="10"
                        class="form-control phone-mask" placeholder="0000000000" name="phone">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                    <input type="password" id="edit_password" maxlength="15" minlength="6" class="form-control"
                        placeholder="Password" name="password">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="designation">Designation <span class="text-danger">*</span></label>
                    <input type="text" id="edit_designation" class="form-control text-capitalize"
                        placeholder="Web Developer" aria-label="jdoe1" name="designation">
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Role <span class="text-danger">*</span></label>
                    <select class="form-select bg-light js-example-basic-single" name="role_id" id="edit_role_id">

                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="add-user-company">Date Of Birth</label>
                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                        placeholder="DD-MM-YYYY" data-date-format="d M Y" name="dob" readonly="readonly"
                        id="edit_dob">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="profile_image">Profile Image</label>
                    <input type="file" id="edit_profile_image" class="form-control" aria-label="jdoe1"
                        name="profile_image">
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                        data-bs-dismiss="offcanvas">Cancel</button>
                    <button type="submit" class="btn btn-info" id="edit_create_user">Update User</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete this user ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your user will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-muted text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <input type="hidden" name="delete_user_id" id="delete_user_id">
                            <button class="btn btn-danger" id="delete_user">Yes, Delete It</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end modal -->
    {{-- start details modal --}}
    <div class="modal fade flip" id="UpdateUserDetailModal" data-bs-focus="false" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="exampleModalLabel">You are about to Update this user Details?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body p-5 text-center">
                    <div class="mt-4 text-center">
                        <form action="{{ route('user_profile_details_update_post') }}" method="post"
                            id="userDetailsUpdateForm">
                            @csrf
                            <input type="hidden" id="user_id" name="user_id" hidden>
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="row mb-2">
                                        <div class="mb-3">
                                            <label class="form-label" for="short_desc">Short Description <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control " id="short_desc"
                                                name="short_desc" placeholder="Enter Short Description">
                                        </div>

                                    </div>
                                    <div class="mb-2">
                                        <label>Long Description</label>

                                        <div class="snow-editor" id="long_description" style="height:200px">

                                        </div>
                                        <input type="hidden" name="long_description" id="current_long_desc">
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="instagram">Instagram</label>
                                                <div class="input-group" id="slug_data">
                                                    <span class="input-group-text" id="slug"><i
                                                            class=" ri-instagram-fill"></i></span>
                                                    <input type="text" class="form-control " id="instagram_link"
                                                        value="" name="instagram_link"
                                                        placeholder="Enter Instagram Link">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="facebook">FaceBook</label>
                                                <div class="input-group" id="slug_data">
                                                    <span class="input-group-text" id="slug"><i
                                                            class="ri-facebook-fill"></i></span>
                                                    <input type="text" class="form-control " id="facebook_link"
                                                        value="" name="facebook_link"
                                                        placeholder="Enter Facebook Link">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="youtube">Youtube</label>
                                                <div class="input-group" id="slug_data">
                                                    <span class="input-group-text" id="slug"><i
                                                            class="ri-youtube-fill"></i></span>
                                                    <input type="text" class="form-control " id="youtube_link"
                                                        value="" name="youtube_link"
                                                        placeholder="Enter Youtube Like">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="twitter">Twitter</label>
                                                <div class="input-group" id="slug_data">
                                                    <span class="input-group-text" id="slug"><i
                                                            class="ri-twitter-fill"></i></span>
                                                    <input type="text" class="form-control " id="twitter_link"
                                                        value="" name="twitter_link"
                                                        placeholder="Enter Twitter Link">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="mb-3">
                                            <label class="form-label" for="linkedin">Linkedin</label>
                                            <div class="input-group" id="slug_data">
                                                <span class="input-group-text" id="slug"><i
                                                        class="ri-linkedin-fill"></i></span>
                                                <input type="text" class="form-control " id="linkedin_link"
                                                    value="" name="linkedin_link"
                                                    placeholder="Enter Linkedin Link">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="d-flex justify-content-between">
                                            <button type="reset" class="btn btn-info  w-lg me-3"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="button" class="btn btn-info w-lg me-3"
                                                id="submitUserDetailsBtn">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end details modal --}}
@endsection
@section('script')
    <script src="{{ asset('assets/js/pages/team.init.js') }}"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script>
        var quill = new Quill('#long_description', {
            theme: 'snow',
            placeholder: 'Enter Long description Mention a concise summary of the User.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_long_desc').val(justHtml);
        });
    </script>
    <script>
        $('#submitUserDetailsBtn').on('click', function(e) {
            e.preventDefault();
            if ($('#short_desc').val().trim() == '' || $('#short_desc').val().trim() == null) {
                Snackbar.show({
                    text: 'Please Enter Short Description To Continue',
                    pos: 'bottom-center'
                });
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');

                $('#userDetailsUpdateForm').submit();
            }
        })
    </script>
    <script>
        $(document).ready(function() {
            $('#dob').flatpickr({
                dateFormat: "d M Y",
                maxDate: moment().subtract(18, "years").format("d M Y"),
            });
            $('.js-example-basic-single').select2({
                dropdownParent: $('#offcanvasAddUser')
            });
            $('#create_user').click(function(e) {
                e.preventDefault();
                var pattern = new RegExp(
                    /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i
                );
                if ($('#first_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter First Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#first_name').focus();
                } else if ($('#last_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Last Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#last_name').focus();
                } else if ($('#email').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#email').focus();
                } else if (!pattern.test($('#email').val())) {
                    Snackbar.show({
                        text: 'Please Enter A Valid Email To Proceed!',
                        pos: 'bottom-center'
                    });
                    $('#email').focus()
                } else if ($('#phone').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phone').focus();
                } else if ($('#password').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter password Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#password').focus();
                } else if ($('#designation').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Designation To Continue',
                        pos: 'bottom-center'
                    });
                    $('#designation').focus();
                } else if ($('#role_id').val() == "") {
                    Snackbar.show({
                        text: 'Please Select A Role To Continue',
                        pos: 'bottom-center'
                    });
                    $('#role_id').focus();
                } else if ($('#gender').val() == "") {
                    Snackbar.show({
                        text: 'Please Select Gender To Continue',
                        pos: 'bottom-center'
                    });
                    $('#gender').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#addNewUserForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('manage_users_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'User has been created successfully.',
                                    pos: 'bottom-center'
                                });
                                setTimeout(() => {
                                    location.reload();
                                }, 1500);
                            } else {
                                Snackbar.show({
                                    text: 'This email is already associated with an existing user!',
                                    pos: 'bottom-center'
                                });
                                $(e.target).text("Create User");
                                $(e.target).attr('disabled', false)
                            }
                        }
                    });

                }

            });
        });

        $('#edit_create_user').click(function(e) {
            e.preventDefault();
            var pattern = new RegExp(
                /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i
            );
            if ($('#edit_first_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter First Name To Continue',
                    pos: 'bottom-center'
                });
                $('#edit_first_name').focus();
            } else if ($('#edit_last_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Last Name To Continue',
                    pos: 'bottom-center'
                });
                $('#edit_last_name').focus();
            } else if ($('#edit_email').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Email To Continue',
                    pos: 'bottom-center'
                });
                $('#edit_email').focus();
            } else if (!pattern.test($('#edit_email').val())) {
                Snackbar.show({
                    text: 'Please Enter A Valid Email To Proceed!',
                    pos: 'bottom-center'
                });
                $('#edit_email').focus()
            } else if ($('#edit_phone').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Phone Number To Continue',
                    pos: 'bottom-center'
                });
                $('#edit_phone').focus();
            } else if ($('#edit_designation').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Designation To Continue',
                    pos: 'bottom-center'
                });
                $('#edit_designation').focus();
            } else if ($('#edit_role_id').val() == "") {
                Snackbar.show({
                    text: 'Please Select A Role To Continue',
                    pos: 'bottom-center'
                });
                $('#edit_role_id').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#editNewUserForm')[0]);
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_users_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            Snackbar.show({
                                text: 'User has been modified successfully.',
                                pos: 'bottom-center'
                            });
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            Snackbar.show({
                                text: 'This email is already associated with an existing user!',
                                pos: 'bottom-center'
                            });
                            $(e.target).text("Update User");
                            $(e.target).attr('disabled', false)
                        }
                    }
                });
            }
        });

        function openEditUser(e, user_id, role_id) {
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/fetch-users/" + user_id,
                success: function(response) {
                    console.log(response);
                    $('#edit_first_name').val(response.users.first_name);
                    $('#edit_last_name').val(response.users.last_name);
                    $('#edit_email').val(response.users.email);
                    var genderValue = response.users.gender.toLowerCase();
                    // $('#edit_gender').val(genderValue);
                    $('#edit_phone').val(response.users.phone);
                    $('#edit_designation').val(response.users.designation);
                    $('#edit_dob').val(response.users.dob);
                    $('#edit_user_id').val(user_id);
                    $('#edit_role_id').empty();
                    $.ajax({
                        type: "get",
                        url: '{{ route('fetch_all_roles') }}',
                        success: function(response) {
                            $.each(response.roles, function(indexInArray, valueOfElement) {
                                if (valueOfElement.role_id == role_id) {
                                    $('#edit_role_id').append(
                                        `<option value="${valueOfElement.role_id}" selected>${valueOfElement.role_name}</option>`
                                    );
                                } else {
                                    $('#edit_role_id').append(
                                        `<option value="${valueOfElement.role_id}">${valueOfElement.role_name}</option>`
                                    );
                                }
                            });
                            var genderOptions = ['male', 'female'];
                            $('#edit_gender').empty();
                            $.each(genderOptions, function(index, value) {
                                if (value === genderValue) {
                                    $('#edit_gender').append(
                                        `<option value="${value}" selected>${value.charAt(0).toUpperCase() + value.slice(1)}</option>`
                                    );
                                } else {
                                    $('#edit_gender').append(
                                        `<option value="${value}">${value.charAt(0).toUpperCase() + value.slice(1)}</option>`
                                    );
                                }
                            });
                            $('#edit_role_id').select2({
                                dropdownParent: $('#offcanvasEditUser')
                            });
                        }
                    });
                    var offcanvasEditUser = new bootstrap.Offcanvas(document.getElementById(
                        'offcanvasEditUser'), {
                        keyboard: false
                    })
                    offcanvasEditUser.show();
                }
            });
        }

        function openUserDetails(e, user_id, role_id) {
            var UpdateUserDetailModal = new bootstrap.Modal(document.getElementById('UpdateUserDetailModal'), {
                keyboard: false
            })
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/fetch-users-details/" + user_id,
                success: function(response) {
                    // console.log(response);
                    $('#user_id').val(user_id);
                    $('#short_desc').val(response.users['user_short_desc']);
                    if (response.users['user_long_desc']) {
                        quill.root.innerHTML = response.users['user_long_desc'];
                    } else {
                        quill.root.innerHTML = '';
                    }
                    $('#instagram_link').val(response.users['instagram']);
                    $('#facebook_link').val(response.users['facebook']);
                    $('#youtube_link').val(response.users['youtube']);
                    $('#twitter_link').val(response.users['twitter']);
                    $('#linkedin_link').val(response.users['linkedin']);
                }

            });
            UpdateUserDetailModal.show();
        }

        function deleteUser(e, user_id) {
            var deleteUser = new bootstrap.Modal(document.getElementById('deleteUser'), {
                keyboard: false
            })
            $('#delete_user_id').val(user_id);
            deleteUser.show();
        }
        $('#delete_user').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/delete-users/" + $('#delete_user_id').val(),
                success: function(response) {
                    Snackbar.show({
                        text: 'User has been deleted successfully.',
                        pos: 'bottom-center'
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                }
            });
        });
        document.body.querySelector('#profile_image').addEventListener('change', function() {
            if (this.files[0] && this.files[0].type === 'image/jpeg' || this.files[0].type === 'image/gif' || this
                .files[0] && this.files[0].type ===
                'image/jpg' || this.files[0] && this.files[0].type === 'image/png' || this.files[0] && this.files[0]
                .type === 'image/bmp') {} else {
                Snackbar.show({
                    text: 'Invalid Logo file type. Only JPG, PNG, JPEG, BMP, GIF are allowed.!',
                    pos: 'bottom-center'
                });
                $('#profile_image').val(null);
            };
        });
        document.body.querySelector('#edit_profile_image').addEventListener('change', function() {
            if (this.files[0] && this.files[0].type === 'image/jpeg' || this.files[0].type === 'image/gif' || this
                .files[0] && this.files[0].type ===
                'image/jpg' || this.files[0] && this.files[0].type === 'image/png' || this.files[0] && this.files[0]
                .type === 'image/bmp') {} else {
                Snackbar.show({
                    text: 'Invalid Logo file type. Only JPG, PNG, JPEG, BMP, GIF are allowed.!',
                    pos: 'bottom-center'
                });
                $('#edit_profile_image').val(null);
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'User Added',
                    text: 'User has been added successfully',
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
            @elseif (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'User Modified',
                    text: 'User has been modified successfully',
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
            @elseif (request()->success == 'deleted')

                new Notify({
                    status: 'success',
                    title: 'User Deleted',
                    text: 'User has been deleted successfully',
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
            @endif
        });
    </script>
@endsection
