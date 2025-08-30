@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Contact Form</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item active"><a href="javascript: void(0);">Manage Contact Form</a></li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- end page title --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">

                                <h5 class="card-title mb-0 flex-grow-1">List Of Contact Data <span
                                        class="fs-14">({{ count($contact_data) }})</span></h5>
                                {{-- <div id="pub_count" data-pub-count="{{ $pub_count }}" hidden></div> --}}
                                <div class="flex-shrink-0">
                                    {{-- <a href="{{ route('add_blog') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Article</button></a> --}}

                                    {{-- <button class="btn btn-soft-danger" onClick="deleteMultipleCategory(event)"><i
                                            class="ri-delete-bin-2-line"></i></button> --}}
                                </div>
                            </div>
                        </div>

                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="blog_name" class="form-control search"
                                                value="{{ isset($name) && $name !== '' ? $name : '' }}"
                                                placeholder="Search for contact...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_contactus_form') }}">Reset</a>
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
                        {{-- tab start --}}
                        <div class="card-header">
                            <div class="row " style="--vz-gutter-x:0">
                                <div class="col">
                                    <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                        <li class="nav-item">
                                            <form action="#" method="POST" id="searchTab">
                                                <a class="nav-link fw-semibold text-warning " id="search_tab"
                                                    style="display: none" data-bs-toggle="tab" href="#productnav-search"
                                                    role="tab">
                                                    Search<span
                                                        class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($result_count) ? $result_count : '0' }}</span>
                                                </a>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        {{-- tab end --}}
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @isset($contact_data)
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
                                                        style="width:100px;">Full Name</th>
                                                    <th class="sort text-center" data-column-id="email" data-sort="product_name"
                                                        style="width:80px;">Email</th>
                                                    <th class="sort text-center" data-column-id="stock" style="width:120px;">
                                                        Phone No</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:180px;">Message</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Date & Time</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($contact_data as $data)
                                                    {{-- {{ $data }} --}}
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $data->contact_id }}" id="checkbox-1">
                                                                    <label class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    {{-- <div class="flex-shrink-0 me-3">
                                                                    <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                        style="overflow: hidden;padding-top:5px !important">
                                                                        <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $blog->blog_thumbnail }}"
                                                                            alt="" class="img-fluid d-block">
                                                                    </div>
                                                                </div> --}}
                                                                    <div class="flex-grow-1">
                                                                        {{-- <h5 class="fs-14 mb-1">
                                                                       </h5> --}}
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">

                                                                                <span
                                                                                    class="fw-medium">{{ $data->contact_name }}</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span>{{ $data->contact_email }}</span>
                                                        </td>
                                                        <td data-column-id="email" class="gridjs-td text-center">
                                                            <span>{{ $data->contact_phone }}</span>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            @php
                                                                $comment = substr($data->contact_comment, 0, 50);
                                                            @endphp
                                                            <span class="fw-medium">{{ $comment }}</span>
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            @php
                                                                $timeComponents = explode(':', $data->contact_time);
                                                                $hour = $timeComponents[0];
                                                                $minute = $timeComponents[1];
                                                                $ampm = substr($timeComponents[2], -2);
                                                                $dateWithoutTime = \DateTime::createFromFormat(
                                                                    'Y-m-d',
                                                                    $data->contact_date,
                                                                )->format('d M Y');
                                                            @endphp
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <li class="list-inline-item c-pointer ModalButton"
                                                                        data-id="{{ Crypt::encryptString($data->contact_id) }}"
                                                                        {{-- onclick="schModal(event,'{{ $data->contact_id }}')" --}} data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="View">
                                                                        <i class="ri-eye-fill fs-16"></i>
                                                                    </li>
                                                                    {{-- <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a class="dropdown-item edit-list" href="#"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li> --}}
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $data->contact_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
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
                                        @if (count($contact_data) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Message Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    Message for you.</p>
                                            </div>
                                        @endif
                                    </div>
                                @endisset
                                @isset($result)
                                    <div class="tab-pane" style="display:none" id="productnav-search" role="tabpanel">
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
                                                        style="width:100px;">Full Name</th>
                                                    <th class="sort text-center" data-column-id="email"
                                                        data-sort="product_name" style="width:80px;">Email</th>
                                                    <th class="sort text-center" data-column-id="stock" style="width:120px;">
                                                        Phone No</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:180px;">Message</th>
                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="published"
                                                        data-sort="published" style="width:120px;">
                                                        Date & Time</th>
                                                    <th class="sort text-center" data-column-id="city" data-sort="city"
                                                        style="width:80px">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($result as $data)
                                                    {{-- {{ $data }} --}}
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $data->contact_id }}" id="checkbox-1">
                                                                    <label class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                <div class="d-flex align-items-center">
                                                                    {{-- <div class="flex-shrink-0 me-3">
                                                                    <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                        style="overflow: hidden;padding-top:5px !important">
                                                                        <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $blog->blog_thumbnail }}"
                                                                            alt="" class="img-fluid d-block">
                                                                    </div>
                                                                </div> --}}
                                                                    <div class="flex-grow-1">
                                                                        {{-- <h5 class="fs-14 mb-1">
                                                                       </h5> --}}
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Name:
                                                                                <span
                                                                                    class="fw-medium">{{ $data->contact_name }}</span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </td>
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <span>{{ $data->contact_email }}</span>
                                                        </td>
                                                        <td data-column-id="email" class="gridjs-td text-center">
                                                            <span>{{ $data->contact_phone }}</span>
                                                        </td>
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $data->contact_comment }}</span>
                                                        </td>
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            @php
                                                                $timeComponents = explode(':', $data->contact_time);
                                                                $hour = $timeComponents[0];
                                                                $minute = $timeComponents[1];
                                                                $ampm = substr($timeComponents[2], -2);
                                                                $dateWithoutTime = \DateTime::createFromFormat(
                                                                    'Y-m-d',
                                                                    $data->contact_date,
                                                                )->format('d M Y');
                                                            @endphp
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span>
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">

                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <a href="#">
                                                                        <li class="list-inline-item c-pointer"
                                                                            data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                            data-bs-placement="top" title=""
                                                                            data-bs-original-title="View">
                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                    </a>
                                                                    </li>
                                                                    {{-- <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Edit">
                                                                        <a class="dropdown-item edit-list" href="#"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li> --}}
                                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $data->contact_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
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
                                        @if (count($result) == 0)
                                            <div class="text-center mb-5">
                                                <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:50px;height:50px">
                                                </lord-icon>
                                                <h5 class="mt-2">No Message Exists</h5>
                                                <p class="text-muted mb-0">We've looked up the database,
                                                    We did not get any
                                                    Message for you.</p>
                                            </div>
                                        @endif
                                    </div>
                                @endisset
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a Contact Message ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Contact Message will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_conatctus_data_post') }}" method="post" id="deleteCategory">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_cat_id">
                                <button type="submit" class="btn btn-danger" id="delete_all_category">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- modal for showing contact us message start --}}
    <div class="modal fade" id="messageModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header row">
                    <div class="d-flex justify-content-between">
                        <div class="justify-content-start" style="padding-right:25px;">
                            <div class="justify-content-center">Name: <span class="modalName"></span></div>
                            <div class="justify-content-center modalNumber"></div>
                        </div>
                        <div class="justify-content-end">
                            <i class="ri-close-fill btn btn-light " onclick="sndModal(event)"
                                data-bs-dismiss="modal"></i>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <label class="form-label px-2">Message :</label>
                    <div><span class="modalMsg"></span></div>

                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    {{-- modal for showing contact us message end --}}
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.ModalButton').click(function(e) {
                schModal(e, $(this).data('id'));
            });
        });

        function schModal(e, id) {
            e.preventDeafult;
            console.log(id);
            $.ajax({
                url: '/admin/contactus-message/' + id,
                method: 'GET',
                success: function(response) {
                    $('.modalName').text(response.name);
                    $('.modalNumber').text(response.number);
                    $('.modalMsg').text(response.msg);

                    var dtPreview = new bootstrap.Modal(document.getElementById('messageModal'), {
                        keyboard: false
                    });
                    dtPreview.show();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
            // var dtPreview = new bootstrap.Modal(document.getElementById('messageModal'), {
            //     keyboard: false
            // });
            // dtPreview.show();
        }

        // function sndModal(e) {
        //     e.preventDefault();
        //     var dtModal = document.getElementById('messageModal');
        //     var dtPreview = new bootstrap.Modal(dtModal, {
        //         keyboard: false
        //     });
        //     $(dtModal).removeClass('show').removeAttr('style');
        // }
    </script>
    <script>
        function select_all(e) {
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function deleteMultipleCategory(e) {
            var count_category_selected = 0;
            const category_id = [];
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true) {
                    count_category_selected++;
                    category_id.push(element.value);
                }
            });
            if (count_category_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Contact Message To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(category_id);
                var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                    keyboard: false
                });
                $('#selected_cat_id').val(converted_id);
                deleteCategory.show();
            }

        }
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Contact Message Added',
                    text: 'Contact Message has been added successfully',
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
                    title: 'Contact Message Modified',
                    text: 'Contact Message has been modified successfully',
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
                    title: 'Contact Message Deleted',
                    text: 'Contact Message has been deleted successfully',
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
        $(document).ready(function() {
            @if (isset($status))
                @if (is_array($status) && count($status) > 0)
                    var productStatus2 = @json($status);
                    var firstStatus = productStatus2[0].trim();
                    // console.log('Array status:', productStatus2);
                    var arrangedStatuses = ['Published', 'Scheduled', 'Draft'];

                    if (arrangedStatuses.includes(firstStatus)) {
                        // console.log(firstStatus);
                        // console.log('Yes, found');
                        setActiveTab(firstStatus);
                    } else {
                        // console.log('not found');
                    }
                @else
                    // console.log(@json($status));
                    setActiveTab(@json($status));
                @endif
            @endif
            function setActiveTab(status) {
                // $("li.nav-item").removeClass("active");
                console.log('Set active tab:', status);
                if (status === "Published") {
                    // console.log('publish active');
                    $("#published_tab").addClass('active');
                    $("#productnav-published").addClass('active');
                    $("#scheduled_tab").removeClass('active');
                    $("#productnav-schedule").removeClass('active');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active');
                } else if (status === "Scheduled") {
                    // console.log('scheduled active');
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active');
                    $("#scheduled_tab").addClass('active');
                    $("#productnav-schedule").addClass('active');
                } else if (status === "Draft") {
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active');
                    // console.log('draft active');
                    $("#draft_tab").addClass('active');
                    $("#productnav-draft").addClass('active');
                } else if (status === "Search") {
                    $("#published_tab").removeClass('active').css('display', 'none');
                    $("#productnav-published").removeClass('active').css('display', 'none');
                    // console.log('draft active');
                    $("#scheduled_tab").removeClass('active').css('display', 'none');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").removeClass('active').css('display', 'none');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                    $("#search_tab").addClass('active').css('display', 'block');
                    $("#productnav-search").addClass('active').css('display', 'block');

                } else {
                    $("#published_tab").addClass('active');
                    $("#productnav-published").addClass('active').css('display', 'block');
                    $("#scheduled_tab").removeClass('active');
                    $("#productnav-schedule").removeClass('active').css('display', 'none');
                    $("#draft_tab").removeClass('active');
                    $("#productnav-draft").removeClass('active').css('display', 'none');
                }
            }
        });
    </script>
@endsection
