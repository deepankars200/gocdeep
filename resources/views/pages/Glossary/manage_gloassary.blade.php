@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Gloassary</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active"> Gloassary</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Of Gloassary <span
                                        class="fs-14">({{ $dataCount }})</span>
                                </h5>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_gloassary') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Gloassary</button></a>

                                    {{-- <button class="btn btn-soft-danger" onClick="deleteMultipleCategory(event)"><i
                                            class="ri-delete-bin-2-line"></i></button> --}}
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                {{-- view data --}}
                                @php
                                    // dd($data);
                                @endphp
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
                                                    style="width:40px;">first letter</th>
                                                <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                    style="width:220px;">Description</th>

                                                {{-- Author start --}}
                                                <th class="sort text-center" data-column-id="author"
                                                    data-sort="product_name" style="width:80px;">Author</th>
                                                {{-- Author start --}}
                                                <th class="sort text-center" data-column-id="published"
                                                    data-sort="published" style="width:120px;">
                                                    Published</th>
                                                <th class="sort text-center" data-column-id="update" data-sort="update"
                                                    style="width:120px;">Last
                                                    Update</th>
                                                <th class="sort text-center" data-column-id="city" data-sort="city"
                                                    style="width:80px">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($gloassary as $data)
                                                @php
                                                    // dd($data);
                                                @endphp
                                                <tr>
                                                    <td data-column-id="#" class="gridjs-td"><span>
                                                            <div class="form-check checkbox-product-list">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $data->gloassary_id }}" id="checkbox-1">
                                                                <label class="form-check-label" for="checkbox-1"></label>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="product" class="gridjs-td"><span>
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1">
                                                                    <h5 class="fs-14 mb-1">
                                                                        {{ $data->gloassary_f_letter }}
                                                                    </h5>
                                                                </div>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="stock" class="gridjs-td">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <h5 class="fs-14 mb-1">
                                                                    {{ $data->gloassary_title }}
                                                                </h5>
                                                                <div class="d-flex">
                                                                    <p class="text-muted mb-0" style="margin-right: 10px;">
                                                                        Desc:
                                                                        @php
                                                                            $desc = strip_tags($data->gloassary_desc);
                                                                            $desc = substr($desc, 0, 40);
                                                                        @endphp
                                                                        <span
                                                                            class="fw-medium">{{ $desc }}...</span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td data-column-id="author" class="gridjs-td text-center">
                                                        <span class="fw-medium">{{ $data->author->name }}</span>
                                                    </td>
                                                    @php
                                                        $timeComponents = explode(':', $data->create_time);
                                                        $hour = $timeComponents[0];
                                                        $minute = $timeComponents[1];
                                                        $ampm = substr($timeComponents[2], -2);
                                                        $dateWithoutTime = \DateTime::createFromFormat(
                                                            'Y-m-d',
                                                            $data->create_date,
                                                        )->format('d M Y');
                                                    @endphp
                                                    <td data-column-id="published" class="gridjs-td text-center">
                                                        <span>{{ $dateWithoutTime }}
                                                            {{ $hour }}:{{ $minute }}
                                                            {{ $ampm }}</span>
                                                    </td>
                                                    @php
                                                        $timeComponents = explode(':', $data->update_time);
                                                        $hour1 = $timeComponents[0];
                                                        $minute1 = $timeComponents[1];
                                                        $ampm1 = substr($timeComponents[2], -2);
                                                        $dateWithoutTime1 = \DateTime::createFromFormat(
                                                            'Y-m-d',
                                                            $data->update_date,
                                                        )->format('d M Y');
                                                    @endphp
                                                    <td data-column-id="update" class="gridjs-td text-center">
                                                        <span>{{ $dateWithoutTime1 }}
                                                            {{ $hour1 }}:{{ $minute1 }}
                                                            {{ $ampm1 }}</span>
                                                    </td>
                                                    <td data-column-id="action" class="gridjs-td">
                                                        <div class="d-flex justify-content-center">

                                                            <ul class="list-inline hstack gap-2 mb-0 ">
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Edit">
                                                                    <a class="dropdown-item edit-list"
                                                                        href="{{ route('edit_gloassary', ['gloassary_id' => Crypt::encryptString($data->gloassary_id)]) }}"
                                                                        style="margin: 0; padding: 0;">
                                                                        <i class="ri-pencil-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a class="dropdown-item remove-list" href="#"
                                                                        data-id="1" data-bs-toggle="modal"
                                                                        onclick="deleteSingleCategory(event,'{{ $data->gloassary_id }}')"
                                                                        style="margin: 0; padding: 0;">
                                                                        <i class="ri-delete-bin-5-fill fs-16"
                                                                            style="margin-right: 3vh;color: red;"></i>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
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
    {{-- delete modal start --}}
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a Gloassary ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Gloassary will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_gloassary_post') }}" method="post"
                                id="deleteCategory">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_cat_id">
                                <button type="button" class="btn btn-danger" id="delete_all_category">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- delete modal end --}}
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Gloassary Added',
                    text: 'Gloassary has been added successfully',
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
                    title: 'Gloassary Modified',
                    text: 'Gloassary has been modified successfully',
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
                    title: 'Gloassary Deleted',
                    text: 'Gloassary has been deleted successfully',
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
    <script>
        function deleteSingleCategory(e, category_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(category_id);
            deleteCategory.show();
        }
    </script>
    <script>
        $('#delete_all_category').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });
    </script>
@endsection
