@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Roles</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting</a></li>
                                <li class="breadcrumb-item active">Manage Roles</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                @forelse ($get_role as $role)
                                    @php
                                        $checkRoleHasUsers = checkRoleHasUsers($role->role_id);
                                    @endphp
                                    <div class="col-md-4">
                                        <div class="card profile-project-card profile-project-primary mb-3 card-animate">
                                            <div class="card-body p-4 pt-3 pb-3">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1 text-muted overflow-hidden">
                                                        @if (count($checkRoleHasUsers) > 0)
                                                            <h5 class="fs-15 text-muted mb-1"> Total
                                                                {{ count($checkRoleHasUsers) }} users </h5>
                                                        @else
                                                            <h5 class="fs-15 text-muted mb-1"> No Users Mapped </h5>
                                                        @endif
                                                        <p class="text-muted text-truncate mb-0 fs-12">
                                                            Created On : <span
                                                                class="fw-semibold text-muted">{{ human_formated_date($role->date) }}</span>
                                                        </p>
                                                    </div>
                                                    @if (count($checkRoleHasUsers) > 0)
                                                        <div class="flex-shrink-0 ms-2">
                                                            <div class="avatar-group">
                                                                @foreach ($checkRoleHasUsers as $user_profile)
                                                                    @if ($user_profile->profile_image == '' || $user_profile->profile_image == null)
                                                                        <div class="avatar-group-item"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="{{ $user_profile->name }}">
                                                                            <div
                                                                                class="avatar-xs rounded-circle flex-shrink-0">
                                                                                <div
                                                                                    class="avatar-title bg-soft-danger text-danger rounded-circle">
                                                                                    {{ substr($user_profile->first_name, 0, 1) }}{{ substr($user_profile->last_name, 0, 1) }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <div class="avatar-group-item"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="{{ $user_profile->name }}">
                                                                            <div class="avatar-xs">
                                                                                <img src="{{ asset('assets/profile_image/') . '/' . $user_profile->profile_image }}"
                                                                                    {{ profile_img_error() }} alt=""
                                                                                    class="rounded-circle img-fluid">
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endforeach

                                                            </div>
                                                        </div>
                                                    @elseif ($role->role_id == 1)
                                                        <div class="flex-shrink-0 ms-2">
                                                            <div>
                                                                <h5 class="fs-14 mb-0 text-danger"
                                                                    style="cursor:not-allowed" data-bs-toggle="tooltip"
                                                                    title="Delete Role"> <i
                                                                        class="ri-delete-bin-line text-muted"></i> </h5>
                                                            </div>
                                                        </div>
                                                    @else
                                                        @if (in_array('userD', request()->user_right ?? []))
                                                            <div class="flex-shrink-0 ms-2">
                                                                <div>
                                                                    <h5 class="fs-14 mb-0 text-danger"
                                                                        style="cursor: pointer"
                                                                        onclick="deleteRole(event,'{{ Crypt::encryptString($role->role_id) }}')"
                                                                        data-bs-toggle="tooltip" title="Delete Role"> <i
                                                                            class="ri-delete-bin-line"></i> </h5>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="flex-shrink-0 ms-2">
                                                                <div>
                                                                    <h5 class="fs-14 mb-0 text-muted"
                                                                        data-bs-toggle="tooltip" title="Right Not Assigned"
                                                                        style="cursor: not-allowed"> <i
                                                                            class="ri-delete-bin-line"></i> </h5>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="mt-4">
                                                    <h5 class="text-muted"><b>{{ $role->role_name }}</b></h5>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="flex-grow-1">
                                                            @if (in_array('userW', request()->user_right ?? []))
                                                                <div>
                                                                    {{-- @php
                                                                        dd($role->role_id);
                                                                    @endphp --}}
                                                                    <h5 class="fs-12  mb-0 text-info c-pointer"
                                                                        style="cursor: pointer"
                                                                        onclick="editRole(event,'{{ Crypt::encryptString($role->role_id) }}','{{ $role->role_name }}')">
                                                                        Edit Role
                                                                    </h5>
                                                                </div>
                                                            @else
                                                                <div>
                                                                    <h5 class="fs-12  mb-0 text-muted c-pointer"
                                                                        data-bs-toggle="tooltip" title="Right Not Assigned"
                                                                        style="cursor: not-allowed">
                                                                        Edit Role
                                                                    </h5>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="flex-shrink-1">
                                                            @if (in_array('userC', request()->user_right ?? []))
                                                                <div>
                                                                    <h5 class="fs-14 mb-0 text-muted"
                                                                        data-bs-toggle="tooltip" style="cursor: pointer"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        onclick="cloneRole(event,'{{ Crypt::encryptString($role->role_id) }}','{{ $role->role_name }}')"
                                                                        title=""
                                                                        data-bs-original-title="Clone This Role">
                                                                        <i class="ri-file-copy-line"></i>
                                                                    </h5>
                                                                </div>
                                                            @else
                                                                <div>
                                                                    <h5 class="fs-14 mb-0 text-muted"
                                                                        data-bs-toggle="tooltip" title="Right Not Assigned"
                                                                        style="cursor: not-allowed">
                                                                        <i class="ri-file-copy-line"></i>
                                                                    </h5>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse
                                @if (in_array('userC', request()->user_right ?? []))
                                    <div class="col-md-4">
                                        <div class="card profile-project-card profile-project-primary mb-3 card-animate">
                                            <div class="card-body p-4 pt-3 pb-3">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <img src="{{ asset('assets/images/coming-soon-img.png') }}"
                                                            alt="" width="100%" style="height: 111px !important"
                                                            class="img-fluid">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <button type="button"
                                                            class="btn btn-info btn-animation waves-effect waves-light"
                                                            data-bs-toggle="modal" data-bs-target="#addRoleModal"
                                                            data-text="Add New Role"><span>Add New Role</span></button>
                                                        <p class="text-muted fs-12 mt-2 mb-4">Add role, if it does not
                                                            exist
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Role Modal -->
    <div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">
                    <form id="addRoleForm" class="row g-3 p-2" action="{{ route('manage_roles_post') }}"
                        method="post">
                        @csrf
                        <div class="col-12">
                            <label class="form-label" for="modalRoleName">Role Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="role_name" name="role_name" class="form-control text-capitalize"
                                placeholder="Enter a role name" tabindex="-1" />
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="modalRoleName">Role Permissions <span
                                    class="text-danger">*</span></label>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Administrator Access
                                                <i class="bx bx-info-circle bx-xs" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="Allows a full access to the system"></i>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="admin_management_all" id="selectAllAccess" />
                                                    <label class="form-check-label text-muted" for="selectAllAccess">
                                                        All Access
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Article Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="article_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="article_management_write" id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="article_management_create" id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="article_management_delete" id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Resources Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="resource_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="resource_management_write" id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="resource_management_create" id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="resource_management_delete" id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Subscription Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="subscription_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="subscription_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="subscription_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="subscription_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Product Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="prod_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="prod_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="prod_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="prod_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Order Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="order_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="order_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="order_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="order_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Customer Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="customer_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="customer_management_write" id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="customer_management_create" id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="customer_management_delete" id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Reviews Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="review_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="review_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="review_management_create" id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="review_management_delete" id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Q & A's Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="qa_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="qa_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="qa_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="qa_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Gift Cards Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="gift_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="gift_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="gift_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="gift_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Promotion & Discounts Management
                                            </td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="pro_disc_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="pro_disc_management_write" id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="pro_disc_management_create" id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="pro_disc_management_delete" id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Inventory Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="inventory_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="inventory_management_write" id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="inventory_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="inventory_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Recommend Engine Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="recomm_engine_management_read"
                                                            id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="recomm_engine_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="recomm_engine_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="recomm_engine_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">User Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="user_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="user_management_write"
                                                            id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="user_management_create"
                                                            id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)" name="user_management_delete"
                                                            id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Logistics Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="logistic_management_read" id="userManagementRead" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementRead">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="logistic_management_write" id="userManagementWrite" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementWrite">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="logistic_management_create" id="userManagementCreate" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementCreate">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="logistic_management_delete" id="userManagementDelete" />
                                                        <label class="form-check-label text-muted"
                                                            for="userManagementDelete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Permission table -->
                        </div>

                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="create_role">Create Role</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--/ Add Role Modal -->

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="edit_role_header"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">
                    <form id="editRoleForm" class="row g-3 p-2" action="{{ route('edit_roles_post') }}" method="post">
                        @csrf
                        <input type="hidden" name="edit_role_id" id="edit_role_id">
                        <div class="col-12">
                            <label class="form-label" for="modalRoleName">Role Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="edit_role_name" name="edit_role_name"
                                class="form-control text-capitalize" placeholder="Enter a role name" tabindex="-1" />
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="modalRoleName">Role Permissions <span
                                    class="text-danger">*</span></label>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Administrator Access
                                                <i class="bx bx-info-circle bx-xs" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="Allows a full access to the system"></i>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="edit_admin_management_all" id="edit_selectAllAccess" />
                                                    <label class="form-check-label text-muted" for="selectAllAccess">
                                                        All Access
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Article Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_article_management_read"
                                                            id="edit_article_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_article_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_article_management_write"
                                                            id="edit_article_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_article_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_article_management_create"
                                                            id="edit_article_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_article_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_article_management_delete"
                                                            id="edit_article_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_article_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Resource Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_resource_management_read"
                                                            id="edit_resource_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_resource_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_resource_management_write"
                                                            id="edit_resource_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_resource_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_resource_management_create"
                                                            id="edit_resource_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_resource_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_resource_management_delete"
                                                            id="edit_resource_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_resource_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Subscription Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_subscription_management_read"
                                                            id="edit_subscription_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_subscription_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_subscription_management_write"
                                                            id="edit_subscription_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_subscription_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_subscription_management_create"
                                                            id="edit_subscription_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_subscription_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_subscription_management_delete"
                                                            id="edit_subscription_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_subscription_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Product Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_prod_management_read"
                                                            id="edit_prod_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_prod_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_prod_management_write"
                                                            id="edit_prod_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_prod_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_prod_management_create"
                                                            id="edit_prod_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_prod_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_prod_management_delete"
                                                            id="edit_prod_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_prod_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Order Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_order_management_read"
                                                            id="edit_order_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_order_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_order_management_write"
                                                            id="edit_order_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_order_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_order_management_create"
                                                            id="edit_order_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_order_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_order_management_delete"
                                                            id="edit_order_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_order_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Customer Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_customer_management_read"
                                                            id="edit_customer_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_customer_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_customer_management_write"
                                                            id="edit_customer_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_customer_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_customer_management_create"
                                                            id="edit_customer_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_customer_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_customer_management_delete"
                                                            id="edit_customer_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_customer_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Reviews Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_review_management_read"
                                                            id="edit_review_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_review_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_review_management_write"
                                                            id="edit_review_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_review_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_review_management_create"
                                                            id="edit_review_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_review_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_review_management_delete"
                                                            id="edit_review_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_review_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Q & A's Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_qa_management_read" id="edit_qa_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_qa_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_qa_management_write"
                                                            id="edit_qa_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_qa_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_qa_management_create"
                                                            id="edit_qa_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_qa_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_qa_management_delete"
                                                            id="edit_qa_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_qa_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Gift Cards Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_gift_management_read"
                                                            id="edit_gift_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_gift_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_gift_management_write"
                                                            id="edit_gift_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_gift_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_gift_management_create"
                                                            id="edit_gift_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_gift_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_gift_management_delete"
                                                            id="edit_gift_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_gift_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Promotion & Discounts Management
                                            </td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_pro_disc_management_read"
                                                            id="edit_pro_disc_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_pro_disc_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_pro_disc_management_write"
                                                            id="edit_pro_disc_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_pro_disc_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_pro_disc_management_create"
                                                            id="edit_pro_disc_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_pro_disc_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_pro_disc_management_delete"
                                                            id="edit_pro_disc_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_pro_disc_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Inventory Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_inventory_management_read"
                                                            id="edit_inventory_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_inventory_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_inventory_management_write"
                                                            id="edit_inventory_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_inventory_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_inventory_management_create"
                                                            id="edit_inventory_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_inventory_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_inventory_management_delete"
                                                            id="edit_inventory_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_inventory_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Recommend Engine Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_recomm_engine_management_read"
                                                            id="edit_recomm_engine_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_recomm_engine_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_recomm_engine_management_write"
                                                            id="edit_recomm_engine_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_recomm_engine_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_recomm_engine_management_create"
                                                            id="edit_recomm_engine_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_recomm_engine_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_recomm_engine_management_delete"
                                                            id="edit_recomm_engine_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_recomm_engine_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">User Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_user_management_read"
                                                            id="edit_user_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_user_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_user_management_write"
                                                            id="edit_user_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_user_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_user_management_create"
                                                            id="edit_user_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_user_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_user_management_delete"
                                                            id="edit_user_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_user_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Logistics Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="edit_logistic_management_read"
                                                            id="edit_logistic_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_logistic_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_logistic_management_write"
                                                            id="edit_logistic_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_logistic_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_logistic_management_create"
                                                            id="edit_logistic_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_logistic_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="edit_logistic_management_delete"
                                                            id="edit_logistic_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="edit_logistic_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Permission table -->
                        </div>

                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="edit_create_role">Update
                            Role</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--/ Edit Role Modal -->

    <!-- clone Role Modal -->
    <div class="modal fade" id="cloneRoleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header p-3">
                    <h5 class="modal-title" id="clone_role_header"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body "data-simplebar style="max-height: 500px;">
                    <form id="cloneRoleForm" class="row g-3 p-2" action="{{ route('clone_roles_post') }}"
                        method="post">
                        @csrf
                        <input type="hidden" name="clone_role_id" id="clone_role_id">
                        <div class="col-12">
                            <label class="form-label" for="modalRoleName">Role Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="clone_role_name" name="clone_role_name"
                                class="form-control text-capitalize" placeholder="Enter a role name" tabindex="-1" />
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="modalRoleName">Role Permissions <span
                                    class="text-danger">*</span></label>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Administrator Access
                                                <i class="bx bx-info-circle bx-xs" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="Allows a full access to the system"></i>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="clone_admin_management_all" id="clone_selectAllAccess" />
                                                    <label class="form-check-label text-muted" for="selectAllAccess">
                                                        All Access
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- article start --}}
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Article Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_article_management_read"
                                                            id="clone_article_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_article_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_article_management_write"
                                                            id="clone_article_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_article_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_article_management_create"
                                                            id="clone_article_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_article_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_article_management_delete"
                                                            id="clone_article_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_article_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- article end --}}
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Resource Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_resource_management_read"
                                                            id="clone_resource_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_resource_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_resource_management_write"
                                                            id="clone_resource_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_resource_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_resource_management_create"
                                                            id="clone_resource_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_resource_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_resource_management_delete"
                                                            id="clone_resource_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_resource_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Subscription Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_subscription_management_read"
                                                            id="clone_subscription_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_subscription_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_subscription_management_write"
                                                            id="clone_subscription_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_subscription_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_subscription_management_create"
                                                            id="clone_subscription_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_subscription_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_subscription_management_delete"
                                                            id="clone_subscription_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_subscription_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Product Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_prod_management_read"
                                                            id="clone_prod_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_prod_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_prod_management_write"
                                                            id="clone_prod_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_prod_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_prod_management_create"
                                                            id="clone_prod_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_prod_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_prod_management_delete"
                                                            id="clone_prod_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_prod_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Order Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_order_management_read"
                                                            id="clone_order_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_order_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_order_management_write"
                                                            id="clone_order_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_order_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_order_management_create"
                                                            id="clone_order_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_order_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_order_management_delete"
                                                            id="clone_order_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_order_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Customer Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_customer_management_read"
                                                            id="clone_customer_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_customer_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_customer_management_write"
                                                            id="clone_customer_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_customer_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_customer_management_create"
                                                            id="clone_customer_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_customer_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_customer_management_delete"
                                                            id="clone_customer_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_customer_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Reviews Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_review_management_read"
                                                            id="clone_review_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_review_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_review_management_write"
                                                            id="clone_review_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_review_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_review_management_create"
                                                            id="clone_review_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_review_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_review_management_delete"
                                                            id="clone_review_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_review_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Q & A's Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_qa_management_read"
                                                            id="clone_qa_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_qa_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_qa_management_write"
                                                            id="clone_qa_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_qa_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_qa_management_create"
                                                            id="clone_qa_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_qa_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_qa_management_delete"
                                                            id="clone_qa_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_qa_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Gift Cards Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_gift_management_read"
                                                            id="clone_gift_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_gift_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_gift_management_write"
                                                            id="clone_gift_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_gift_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_gift_management_create"
                                                            id="clone_gift_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_gift_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_gift_management_delete"
                                                            id="clone_gift_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_gift_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Promotion & Discounts Management
                                            </td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_pro_disc_management_read"
                                                            id="clone_pro_disc_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_pro_disc_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_pro_disc_management_write"
                                                            id="clone_pro_disc_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_pro_disc_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_pro_disc_management_create"
                                                            id="clone_pro_disc_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_pro_disc_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_pro_disc_management_delete"
                                                            id="clone_pro_disc_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_pro_disc_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Inventory Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_inventory_management_read"
                                                            id="clone_inventory_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_inventory_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_inventory_management_write"
                                                            id="clone_inventory_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_inventory_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_inventory_management_create"
                                                            id="clone_inventory_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_inventory_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_inventory_management_delete"
                                                            id="clone_inventory_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_inventory_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Recommend Engine Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_recomm_engine_management_read"
                                                            id="clone_recomm_engine_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_recomm_engine_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_recomm_engine_management_write"
                                                            id="clone_recomm_engine_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_recomm_engine_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_recomm_engine_management_create"
                                                            id="clone_recomm_engine_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_recomm_engine_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_recomm_engine_management_delete"
                                                            id="clone_recomm_engine_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_recomm_engine_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">User Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_user_management_read"
                                                            id="clone_user_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_user_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_user_management_write"
                                                            id="clone_user_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_user_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_user_management_create"
                                                            id="clone_user_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_user_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_user_management_delete"
                                                            id="clone_user_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_user_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-muted">Logistics Management</td>
                                            <td>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleParentCheckbox(event)"
                                                            name="clone_logistic_management_read"
                                                            id="clone_logistic_management_read" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_logistic_management_read">
                                                            Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_logistic_management_write"
                                                            id="clone_logistic_management_write" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_logistic_management_write">
                                                            Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check me-3 me-lg-4">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_logistic_management_create"
                                                            id="clone_logistic_management_create" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_logistic_management_create">
                                                            Create
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            onclick="toggleCheckbox(event)"
                                                            name="clone_logistic_management_delete"
                                                            id="clone_logistic_management_delete" />
                                                        <label class="form-check-label text-muted"
                                                            for="clone_logistic_management_delete">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Permission table -->
                        </div>

                    </form>
                </div>
                <div class="modal-footer p-1">
                    <div class="col-12 text-center">
                        <button type="reset" class="btn btn-outline-danger waves-effect waves-light me-2"
                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" class="btn btn-info me-sm-3 w-lg" id="clone_create_role">Update
                            Role</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--/ clone Role Modal -->

    <!-- Modal -->
    <div class="modal fade flip" id="deleteRole" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a role ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your role will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-muted text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <input type="hidden" name="delete_role_id" id="delete_role_id">
                            <button class="btn btn-danger" id="delete_role">Yes, Delete It</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end modal -->

@endsection
@section('script')
    <script>
        function check_input_checked() {
            let check_checkbox = true;
            $('#addRoleModal').find('input[type=checkbox]').each(function(index, element) {
                if ($(this).is(':checked')) {
                    check_checkbox = false;
                }
            });
            return check_checkbox;
        }

        function check_input_checked_edit() {
            let check_checkbox = true;
            $('#editRoleModal').find('input[type=checkbox]').each(function(index, element) {
                if ($(this).is(':checked')) {
                    check_checkbox = false;
                }
            });
            return check_checkbox;
        }

        function check_input_checked_clone() {
            let check_checkbox = true;
            $('#cloneRoleModal').find('input[type=checkbox]').each(function(index, element) {
                if ($(this).is(':checked')) {
                    check_checkbox = false;
                }
            });
            return check_checkbox;
        }
        $(document).ready(function() {
            $('#selectAllAccess').click(function(e) {
                $('#addRoleModal').find('input').each(function(index, element) {
                    element.checked = $(e.target).is(':checked');
                });
            });
            $('#edit_selectAllAccess').click(function(e) {
                $('#editRoleModal').find('input').each(function(index, element) {
                    element.checked = $(e.target).is(':checked');
                });
            });
            $('#clone_selectAllAccess').click(function(e) {
                $('#cloneRoleModal').find('input').each(function(index, element) {
                    element.checked = $(e.target).is(':checked');
                });
            });
            $('#create_role').click(function(e) {
                e.preventDefault();
                if ($('#role_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Role Name To Add',
                        pos: 'bottom-center'
                    });
                } else if (check_input_checked()) {
                    Snackbar.show({
                        text: 'Please Select Atleast One Permission To Create',
                        pos: 'bottom-center'
                    });
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#addRoleForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('manage_roles_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Role has been created successfully.',
                                    pos: 'bottom-center'
                                });
                                setTimeout(() => {
                                    location.reload();

                                }, 1500);
                            } else {}
                        }
                    });

                }
            });
            $('#clone_create_role').click(function(e) {
                e.preventDefault();
                if ($('#clone_role_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Role Name To Add',
                        pos: 'bottom-center'
                    });
                } else if (check_input_checked_clone()) {
                    Snackbar.show({
                        text: 'Please Select Atleast One Permission To Create',
                        pos: 'bottom-center'
                    });
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#cloneRoleForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('clone_roles_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Role has been cloned successfully.',
                                    pos: 'bottom-center'
                                });
                                setTimeout(() => {
                                    location.reload();

                                }, 1500);
                            } else {}
                        }
                    });

                }
            });
        });
        $('#edit_create_role').click(function(e) {
            e.preventDefault();
            if ($('#edit_role_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Role Name To Add',
                    pos: 'bottom-center'
                });
            } else if (check_input_checked_edit()) {
                Snackbar.show({
                    text: 'Please Select Atleast One Permission To Create',
                    pos: 'bottom-center'
                });
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#editRoleForm')[0]);
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_roles_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            Snackbar.show({
                                text: 'Role has been modified successfully.',
                                pos: 'bottom-center'
                            });
                            setTimeout(() => {
                                location.reload();

                            }, 1500);
                        } else {}
                    }
                });

            }
        });

        function editRole(e, role_id, role_name) {
            $('#edit_role_header').text(`Edit ${role_name}`);
            var editRoleModal = new bootstrap.Modal(document.getElementById('editRoleModal'), {
                keyboard: false
            })
            editRoleModal.show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/fetch-roles/" + role_id,
                success: function(response) {
                    console.log(response);
                    // console.log(role_id);
                    let dataJson = response.roles;
                    $('#edit_role_name').val(dataJson.role_name);
                    $('#edit_role_id').val(dataJson.role_id);

                    let article_management = dataJson.article_management.split(",");
                    article_management[0] == 0 ? $('#edit_article_management_read').attr('checked', false) : $(
                        '#edit_article_management_read').attr('checked', true);
                    article_management[1] == 0 ? $('#edit_article_management_write').attr('checked', false) : $(
                        '#edit_article_management_write').attr('checked', true);
                    article_management[2] == 0 ? $('#edit_article_management_create').attr('checked', false) :
                        $(
                            '#edit_article_management_create').attr('checked', true);
                    article_management[3] == 0 ? $('#edit_article_management_delete').attr('checked', false) :
                        $(
                            '#edit_article_management_delete').attr('checked', true);

                    let subscription_management = dataJson.subscription_management.split(",");
                    subscription_management[0] == 0 ? $('#edit_subscription_management_read').attr('checked',
                        false) : $('#edit_subscription_management_read').attr('checked', true);
                    subscription_management[1] == 0 ? $('#edit_subscription_management_write').attr('checked',
                        false) : $('#edit_subscription_management_write').attr('checked', true);
                    subscription_management[2] == 0 ? $('#edit_subscription_management_create').attr('checked',
                        false) : $('#edit_subscription_management_create').attr('checked', true);
                    subscription_management[3] == 0 ? $('#edit_subscription_management_delete').attr('checked',
                        false) : $('#edit_subscription_management_delete').attr('checked', true);

                    let resource_management = dataJson.resource_management.split(",");
                    resource_management[0] == 0 ? $('#edit_resource_management_read').attr('checked',
                        false) : $('#edit_resource_management_read').attr('checked', true);
                    resource_management[1] == 0 ? $('#edit_resource_management_write').attr('checked',
                        false) : $('#edit_resource_management_write').attr('checked', true);
                    resource_management[2] == 0 ? $('#edit_resource_management_create').attr('checked',
                        false) : $('#edit_resource_management_create').attr('checked', true);
                    resource_management[3] == 0 ? $('#edit_resource_management_delete').attr('checked',
                        false) : $('#edit_resource_management_delete').attr('checked', true);

                    let product_management = dataJson.product_management.split(",");
                    product_management[0] == 0 ? $('#edit_prod_management_read').attr('checked', false) : $(
                        '#edit_prod_management_read').attr('checked', true);
                    product_management[1] == 0 ? $('#edit_prod_management_write').attr('checked', false) : $(
                        '#edit_prod_management_write').attr('checked', true);
                    product_management[2] == 0 ? $('#edit_prod_management_create').attr('checked', false) : $(
                        '#edit_prod_management_create').attr('checked', true);
                    product_management[3] == 0 ? $('#edit_prod_management_delete').attr('checked', false) : $(
                        '#edit_prod_management_delete').attr('checked', true);

                    let order_management = dataJson.order_management.split(",");
                    order_management[0] == 0 ? $('#edit_order_management_read').attr('checked', false) : $(
                        '#edit_order_management_read').attr('checked', true);
                    order_management[1] == 0 ? $('#edit_order_management_write').attr('checked', false) : $(
                        '#edit_order_management_write').attr('checked', true);
                    order_management[2] == 0 ? $('#edit_order_management_create').attr('checked', false) : $(
                        '#edit_order_management_create').attr('checked', true);
                    order_management[3] == 0 ? $('#edit_order_management_delete').attr('checked', false) : $(
                        '#edit_order_management_delete').attr('checked', true);

                    let customer_management = dataJson.customer_management.split(",");
                    customer_management[0] == 0 ? $('#edit_customer_management_read').attr('checked', false) :
                        $('#edit_customer_management_read').attr('checked', true);
                    customer_management[1] == 0 ? $('#edit_customer_management_write').attr('checked', false) :
                        $('#edit_customer_management_write').attr('checked', true);
                    customer_management[2] == 0 ? $('#edit_customer_management_create').attr('checked', false) :
                        $('#edit_customer_management_create').attr('checked', true);
                    customer_management[3] == 0 ? $('#edit_customer_management_delete').attr('checked', false) :
                        $('#edit_customer_management_delete').attr('checked', true);

                    let review_management = dataJson.review_management.split(",");
                    review_management[0] == 0 ? $('#edit_review_management_read').attr('checked', false) : $(
                        '#edit_review_management_read').attr('checked', true);
                    review_management[1] == 0 ? $('#edit_review_management_write').attr('checked', false) : $(
                        '#edit_review_management_write').attr('checked', true);
                    review_management[2] == 0 ? $('#edit_review_management_create').attr('checked', false) : $(
                        '#edit_review_management_create').attr('checked', true);
                    review_management[3] == 0 ? $('#edit_review_management_delete').attr('checked', false) : $(
                        '#edit_review_management_delete').attr('checked', true);

                    let q_a_management = dataJson.q_a_management.split(",");
                    q_a_management[0] == 0 ? $('#edit_qa_management_read').attr('checked', false) : $(
                        '#edit_qa_management_read').attr('checked', true);
                    q_a_management[1] == 0 ? $('#edit_qa_management_write').attr('checked', false) : $(
                        '#edit_qa_management_write').attr('checked', true);
                    q_a_management[2] == 0 ? $('#edit_qa_management_create').attr('checked', false) : $(
                        '#edit_qa_management_create').attr('checked', true);
                    q_a_management[3] == 0 ? $('#edit_qa_management_delete').attr('checked', false) : $(
                        '#edit_qa_management_delete').attr('checked', true);

                    let gift_card_management = dataJson.gift_card_management.split(",");
                    gift_card_management[0] == 0 ? $('#edit_gift_management_read').attr('checked', false) : $(
                        '#edit_gift_management_read').attr('checked', true);
                    gift_card_management[1] == 0 ? $('#edit_gift_management_write').attr('checked', false) : $(
                        '#edit_gift_management_write').attr('checked', true);
                    gift_card_management[2] == 0 ? $('#edit_gift_management_create').attr('checked', false) : $(
                        '#edit_gift_management_create').attr('checked', true);
                    gift_card_management[3] == 0 ? $('#edit_gift_management_delete').attr('checked', false) : $(
                        '#edit_gift_management_delete').attr('checked', true);

                    let prom_disc_management = dataJson.prom_disc_management.split(",");
                    prom_disc_management[0] == 0 ? $('#edit_pro_disc_management_read').attr('checked', false) :
                        $('#edit_pro_disc_management_read').attr('checked', true);
                    prom_disc_management[1] == 0 ? $('#edit_pro_disc_management_write').attr('checked', false) :
                        $('#edit_pro_disc_management_write').attr('checked', true);
                    prom_disc_management[2] == 0 ? $('#edit_pro_disc_management_create').attr('checked',
                        false) : $('#edit_pro_disc_management_create').attr('checked', true);
                    prom_disc_management[3] == 0 ? $('#edit_pro_disc_management_delete').attr('checked',
                        false) : $('#edit_pro_disc_management_delete').attr('checked', true);

                    let inventory_management = dataJson.inventory_management.split(",");
                    inventory_management[0] == 0 ? $('#edit_inventory_management_read').attr('checked', false) :
                        $('#edit_inventory_management_read').attr('checked', true);
                    inventory_management[1] == 0 ? $('#edit_inventory_management_write').attr('checked',
                        false) : $('#edit_inventory_management_write').attr('checked', true);
                    inventory_management[2] == 0 ? $('#edit_inventory_management_create').attr('checked',
                        false) : $('#edit_inventory_management_create').attr('checked', true);
                    inventory_management[3] == 0 ? $('#edit_inventory_management_delete').attr('checked',
                        false) : $('#edit_inventory_management_delete').attr('checked', true);

                    let recomm_engine_management = dataJson.recomm_engine_management.split(",");
                    recomm_engine_management[0] == 0 ? $('#edit_recomm_engine_management_read').attr('checked',
                        false) : $('#edit_recomm_engine_management_read').attr('checked', true);
                    recomm_engine_management[1] == 0 ? $('#edit_recomm_engine_management_write').attr('checked',
                        false) : $('#edit_recomm_engine_management_write').attr('checked', true);
                    recomm_engine_management[2] == 0 ? $('#edit_recomm_engine_management_create').attr(
                        'checked', false) : $('#edit_recomm_engine_management_create').attr('checked', true);
                    recomm_engine_management[3] == 0 ? $('#edit_recomm_engine_management_delete').attr(
                        'checked', false) : $('#edit_recomm_engine_management_delete').attr('checked', true);

                    let user_management = dataJson.user_management.split(",");
                    user_management[0] == 0 ? $('#edit_user_management_read').attr('checked', false) : $(
                        '#edit_user_management_read').attr('checked', true);
                    user_management[1] == 0 ? $('#edit_user_management_write').attr('checked', false) : $(
                        '#edit_user_management_write').attr('checked', true);
                    user_management[2] == 0 ? $('#edit_user_management_create').attr('checked', false) : $(
                        '#edit_user_management_create').attr('checked', true);
                    user_management[3] == 0 ? $('#edit_user_management_delete').attr('checked', false) : $(
                        '#edit_user_management_delete').attr('checked', true);

                    let logistics_management = dataJson.logistics_management.split(",");
                    logistics_management[0] == 0 ? $('#edit_logistic_management_read').attr('checked', false) :
                        $('#edit_logistic_management_read').attr('checked', true);
                    logistics_management[1] == 0 ? $('#edit_logistic_management_write').attr('checked', false) :
                        $('#edit_logistic_management_write').attr('checked', true);
                    logistics_management[2] == 0 ? $('#edit_logistic_management_create').attr('checked',
                        false) : $('#edit_logistic_management_create').attr('checked', true);
                    logistics_management[3] == 0 ? $('#edit_logistic_management_delete').attr('checked',
                        false) : $('#edit_logistic_management_delete').attr('checked', true);

                    let setting_management = dataJson.setting_management.split(",");
                    setting_management[0] == 0 ? $('#edit_selectAllAccess').attr('checked', false) : $(
                        '#edit_selectAllAccess').attr('checked', true);

                }
            });


        }

        function cloneRole(e, role_id, role_name) {
            $('#clone_role_header').text(`Clone ${role_name}`);
            var cloneRoleModal = new bootstrap.Modal(document.getElementById('cloneRoleModal'), {
                keyboard: false
            })
            cloneRoleModal.show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/fetch-roles/" + role_id,
                success: function(response) {
                    console.log(response);
                    let dataJson = response.roles;
                    $('#clone_role_id').val(dataJson.role_id);

                    let article_management = dataJson.article_management.split(",");
                    article_management[0] == 0 ? $('#clone_article_management_read').attr('checked', false) : $(
                        '#clone_article_management_read').attr('checked', true);
                    article_management[1] == 0 ? $('#clone_article_management_write').attr('checked', false) :
                        $(
                            '#clone_article_management_write').attr('checked', true);
                    article_management[2] == 0 ? $('#clone_article_management_create').attr('checked', false) :
                        $(
                            '#clone_article_management_create').attr('checked', true);
                    article_management[3] == 0 ? $('#clone_article_management_delete').attr('checked', false) :
                        $(
                            '#clone_article_management_delete').attr('checked', true);

                    let subscription_management = dataJson.subscription_management.split(",");
                    subscription_management[0] == 0 ? $('#clone_subscription_management_read').attr('checked',
                        false) : $('#clone_subscription_management_read').attr('checked', true);
                    subscription_management[1] == 0 ? $('#clone_subscription_management_write').attr('checked',
                        false) : $('#clone_subscription_management_write').attr('checked', true);
                    subscription_management[2] == 0 ? $('#clone_subscription_management_create').attr('checked',
                        false) : $('#clone_subscription_management_create').attr('checked', true);
                    subscription_management[3] == 0 ? $('#clone_subscription_management_delete').attr('checked',
                        false) : $('#clone_subscription_management_delete').attr('checked', true);

                    let resource_management = dataJson.resource_management.split(",");
                    resource_management[0] == 0 ? $('#clone_resource_management_read').attr('checked',
                        false) : $('#clone_resource_management_read').attr('checked', true);
                    resource_management[1] == 0 ? $('#clone_resource_management_write').attr('checked',
                        false) : $('#clone_resource_management_write').attr('checked', true);
                    resource_management[2] == 0 ? $('#clone_resource_management_create').attr('checked',
                        false) : $('#clone_resource_management_create').attr('checked', true);
                    resource_management[3] == 0 ? $('#clone_resource_management_delete').attr('checked',
                        false) : $('#clone_resource_management_delete').attr('checked', true);

                    let product_management = dataJson.product_management.split(",");
                    product_management[0] == 0 ? $('#clone_prod_management_read').attr('checked', false) : $(
                        '#clone_prod_management_read').attr('checked', true);
                    product_management[1] == 0 ? $('#clone_prod_management_write').attr('checked', false) : $(
                        '#clone_prod_management_write').attr('checked', true);
                    product_management[2] == 0 ? $('#clone_prod_management_create').attr('checked', false) : $(
                        '#clone_prod_management_create').attr('checked', true);
                    product_management[3] == 0 ? $('#clone_prod_management_delete').attr('checked', false) : $(
                        '#clone_prod_management_delete').attr('checked', true);

                    let order_management = dataJson.order_management.split(",");
                    order_management[0] == 0 ? $('#clone_order_management_read').attr('checked', false) : $(
                        '#clone_order_management_read').attr('checked', true);
                    order_management[1] == 0 ? $('#clone_order_management_write').attr('checked', false) : $(
                        '#clone_order_management_write').attr('checked', true);
                    order_management[2] == 0 ? $('#clone_order_management_create').attr('checked', false) : $(
                        '#clone_order_management_create').attr('checked', true);
                    order_management[3] == 0 ? $('#clone_order_management_delete').attr('checked', false) : $(
                        '#clone_order_management_delete').attr('checked', true);

                    let customer_management = dataJson.customer_management.split(",");
                    customer_management[0] == 0 ? $('#clone_customer_management_read').attr('checked', false) :
                        $('#clone_customer_management_read').attr('checked', true);
                    customer_management[1] == 0 ? $('#clone_customer_management_write').attr('checked', false) :
                        $('#clone_customer_management_write').attr('checked', true);
                    customer_management[2] == 0 ? $('#clone_customer_management_create').attr('checked',
                        false) : $('#clone_customer_management_create').attr('checked', true);
                    customer_management[3] == 0 ? $('#clone_customer_management_delete').attr('checked',
                        false) : $('#clone_customer_management_delete').attr('checked', true);

                    let review_management = dataJson.review_management.split(",");
                    review_management[0] == 0 ? $('#clone_review_management_read').attr('checked', false) : $(
                        '#clone_review_management_read').attr('checked', true);
                    review_management[1] == 0 ? $('#clone_review_management_write').attr('checked', false) : $(
                        '#clone_review_management_write').attr('checked', true);
                    review_management[2] == 0 ? $('#clone_review_management_create').attr('checked', false) : $(
                        '#clone_review_management_create').attr('checked', true);
                    review_management[3] == 0 ? $('#clone_review_management_delete').attr('checked', false) : $(
                        '#clone_review_management_delete').attr('checked', true);

                    let q_a_management = dataJson.q_a_management.split(",");
                    q_a_management[0] == 0 ? $('#clone_qa_management_read').attr('checked', false) : $(
                        '#clone_qa_management_read').attr('checked', true);
                    q_a_management[1] == 0 ? $('#clone_qa_management_write').attr('checked', false) : $(
                        '#clone_qa_management_write').attr('checked', true);
                    q_a_management[2] == 0 ? $('#clone_qa_management_create').attr('checked', false) : $(
                        '#clone_qa_management_create').attr('checked', true);
                    q_a_management[3] == 0 ? $('#clone_qa_management_delete').attr('checked', false) : $(
                        '#clone_qa_management_delete').attr('checked', true);

                    let gift_card_management = dataJson.gift_card_management.split(",");
                    gift_card_management[0] == 0 ? $('#clone_gift_management_read').attr('checked', false) : $(
                        '#clone_gift_management_read').attr('checked', true);
                    gift_card_management[1] == 0 ? $('#clone_gift_management_write').attr('checked', false) : $(
                        '#clone_gift_management_write').attr('checked', true);
                    gift_card_management[2] == 0 ? $('#clone_gift_management_create').attr('checked', false) :
                        $('#clone_gift_management_create').attr('checked', true);
                    gift_card_management[3] == 0 ? $('#clone_gift_management_delete').attr('checked', false) :
                        $('#clone_gift_management_delete').attr('checked', true);

                    let prom_disc_management = dataJson.prom_disc_management.split(",");
                    prom_disc_management[0] == 0 ? $('#clone_pro_disc_management_read').attr('checked', false) :
                        $('#clone_pro_disc_management_read').attr('checked', true);
                    prom_disc_management[1] == 0 ? $('#clone_pro_disc_management_write').attr('checked',
                        false) : $('#clone_pro_disc_management_write').attr('checked', true);
                    prom_disc_management[2] == 0 ? $('#clone_pro_disc_management_create').attr('checked',
                        false) : $('#clone_pro_disc_management_create').attr('checked', true);
                    prom_disc_management[3] == 0 ? $('#clone_pro_disc_management_delete').attr('checked',
                        false) : $('#clone_pro_disc_management_delete').attr('checked', true);

                    let inventory_management = dataJson.inventory_management.split(",");
                    inventory_management[0] == 0 ? $('#clone_inventory_management_read').attr('checked',
                        false) : $('#clone_inventory_management_read').attr('checked', true);
                    inventory_management[1] == 0 ? $('#clone_inventory_management_write').attr('checked',
                        false) : $('#clone_inventory_management_write').attr('checked', true);
                    inventory_management[2] == 0 ? $('#clone_inventory_management_create').attr('checked',
                        false) : $('#clone_inventory_management_create').attr('checked', true);
                    inventory_management[3] == 0 ? $('#clone_inventory_management_delete').attr('checked',
                        false) : $('#clone_inventory_management_delete').attr('checked', true);

                    let recomm_engine_management = dataJson.recomm_engine_management.split(",");
                    recomm_engine_management[0] == 0 ? $('#clone_recomm_engine_management_read').attr('checked',
                        false) : $('#clone_recomm_engine_management_read').attr('checked', true);
                    recomm_engine_management[1] == 0 ? $('#clone_recomm_engine_management_write').attr(
                        'checked', false) : $('#clone_recomm_engine_management_write').attr('checked', true);
                    recomm_engine_management[2] == 0 ? $('#clone_recomm_engine_management_create').attr(
                        'checked', false) : $('#clone_recomm_engine_management_create').attr('checked',
                        true);
                    recomm_engine_management[3] == 0 ? $('#clone_recomm_engine_management_delete').attr(
                        'checked', false) : $('#clone_recomm_engine_management_delete').attr('checked',
                        true);

                    let user_management = dataJson.user_management.split(",");
                    user_management[0] == 0 ? $('#clone_user_management_read').attr('checked', false) : $(
                        '#clone_user_management_read').attr('checked', true);
                    user_management[1] == 0 ? $('#clone_user_management_write').attr('checked', false) : $(
                        '#clone_user_management_write').attr('checked', true);
                    user_management[2] == 0 ? $('#clone_user_management_create').attr('checked', false) : $(
                        '#clone_user_management_create').attr('checked', true);
                    user_management[3] == 0 ? $('#clone_user_management_delete').attr('checked', false) : $(
                        '#clone_user_management_delete').attr('checked', true);

                    let logistics_management = dataJson.logistics_management.split(",");
                    logistics_management[0] == 0 ? $('#clone_logistic_management_read').attr('checked', false) :
                        $('#clone_logistic_management_read').attr('checked', true);
                    logistics_management[1] == 0 ? $('#clone_logistic_management_write').attr('checked',
                        false) : $('#clone_logistic_management_write').attr('checked', true);
                    logistics_management[2] == 0 ? $('#clone_logistic_management_create').attr('checked',
                        false) : $('#clone_logistic_management_create').attr('checked', true);
                    logistics_management[3] == 0 ? $('#clone_logistic_management_delete').attr('checked',
                        false) : $('#clone_logistic_management_delete').attr('checked', true);
                    let setting_management = dataJson.setting_management.split(",");
                    setting_management[0] == 0 ? $('#clone_selectAllAccess').attr('checked', false) : $(
                        '#clone_selectAllAccess').attr('checked', true);

                }
            });


        }

        function deleteRole(e, role_id) {
            var deleteRole = new bootstrap.Modal(document.getElementById('deleteRole'), {
                keyboard: false
            })
            $('#delete_role_id').val(role_id);
            deleteRole.show();
        }
        $('#delete_role').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/delete-role/" + $('#delete_role_id').val(),
                success: function(response) {
                    if (response.status == 200) {
                        Snackbar.show({
                            text: 'Role has been deleted successfully.',
                            pos: 'bottom-center'
                        });
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {}
                }
            });
        });
    </script>
    <script>
        function toggleParentCheckbox(e) {
            let element1 = $(e.target).parents('tr').find('input').eq(1);
            let element2 = $(e.target).parents('tr').find('input').eq(2);
            let element3 = $(e.target).parents('tr').find('input').eq(3);
            if (!$(e.target).is(":checked")) {
                element1.prop('checked', false);
                element2.prop('checked', false);
                element3.prop('checked', false);
            }
        }

        function toggleCheckbox(e) {
            let element = $(e.target).parents('tr').find('input').eq(0);
            if ($(e.target).is(":checked")) {
                element.prop('checked', true);
            }
        }
    </script>
@endsection
