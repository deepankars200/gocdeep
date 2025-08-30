@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Notification</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Promotion &
                                        Discounts</a></li>
                                <li class="breadcrumb-item active">Manage Notification</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Of Notification <span
                                        class="fs-14">({{ count($notification) }})</span></h5>
                                {{-- <div id="pub_count" data-pub-count="{{ $pub_count }}" hidden></div> --}}
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_notification') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Notification</button></a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="notification_name" class="form-control search"
                                                value="" placeholder="Search for notification...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_notification') }}">Reset</a>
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
                                @php
                                    // dd($notification);
                                @endphp
                                {{-- @isset($notification)
                                @endisset --}}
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
                                                    style="width:150px;">Notification Title</th>
                                                <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                    style="width:120px;">Notification Type</th>
                                                <th class="sort text-center" data-column-id="published"
                                                    data-sort="published" style="width:120px;">
                                                    Published</th>
                                                <th class="sort text-center" data-column-id="city" data-sort="city"
                                                    style="width:80px">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($notification as $notf)
                                                @php
                                                    // dd($notf);-
                                                @endphp
                                                <tr>
                                                    <td data-column-id="#" class="gridjs-td"><span>
                                                            <div class="form-check checkbox-product-list">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $notf->notf_id }}" id="checkbox-1"> <label
                                                                    class="form-check-label" for="checkbox-1"></label>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="product" class="gridjs-td"><span>
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-shrink-0 me-3">
                                                                    <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                        style="overflow: hidden;padding-top:5px !important">
                                                                        <img src="{{ asset('assets/notification_image_thumbnails') }}/{{ $notf->notf_image }}"
                                                                            alt="" class="img-fluid d-block">
                                                                    </div>
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <h5 class="fs-14 mb-1">
                                                                        @php
                                                                            $notf_title = substr(
                                                                                $notf->notf_title,
                                                                                0,
                                                                                50,
                                                                            );
                                                                            // dd($notf_title);
                                                                            $text = strip_tags($notf_title);
                                                                        @endphp
                                                                        {{ $text }}</h5>
                                                                    <div class="d-flex">
                                                                        <p class="text-muted mb-0"
                                                                            style="margin-right: 10px;">
                                                                            Desc:
                                                                            @php
                                                                                $notf_desc = strip_tags(
                                                                                    $notf->notf_desc,
                                                                                );
                                                                                $notf_desc = substr($notf_desc, 0, 70);
                                                                            @endphp
                                                                            <span
                                                                                class="fw-medium">{{ $notf_desc }}...</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="stock" class="gridjs-td text-center">
                                                        <span class="badge {{ get_badge_color('Published') }}">
                                                            {{ $notf->notf_type }} </span>
                                                    </td>
                                                    @php
                                                        $timeComponents = explode(':', $notf->notf_create_time);
                                                        $hour = $timeComponents[0];
                                                        $minute = $timeComponents[1];
                                                        $ampm = substr($timeComponents[2], -2);
                                                        $dateWithoutTime = \DateTime::createFromFormat(
                                                            'Y-m-d',
                                                            $notf->notf_create_date,
                                                        )->format('d M Y');
                                                    @endphp
                                                    <td data-column-id="published" class="gridjs-td text-center">
                                                        <span>{{ $dateWithoutTime }} {{ $hour }}
                                                            {{ $minute }} {{ $ampm }}</span>
                                                    </td>
                                                    <td data-column-id="action" class="gridjs-td">
                                                        <div class="d-flex justify-content-center">

                                                            <ul class="list-inline hstack gap-2 mb-0 ">
                                                                <li class="list-inline-item c-pointer reloadIcon"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Resend"
                                                                    data-id="{{ Crypt::encryptString($notf->notf_id) }}">
                                                                    <i class=" ri-share-forward-fill fs-16 CodeIcon"></i>
                                                                    <div class="spinner-border spinner-border-sm d-none alticonCOde"
                                                                        role="status"></div>
                                                                </li>
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Edit">
                                                                    <a class="dropdown-item edit-list"
                                                                        href="{{ route('edit_notification', ['notf_id' => Crypt::encryptString($notf->notf_id)]) }}"
                                                                        style="margin: 0; padding: 0;">
                                                                        <i class="ri-pencil-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a class="dropdown-item remove-list" href="#"
                                                                        data-id="1" data-bs-toggle="modal"
                                                                        onclick="deleteSingleCategory(event,'{{ $notf->notf_id }}')"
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
                                    @if (count($notification) == 0)
                                        <div class="text-center mb-5">
                                            <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                style="width:50px;height:50px">
                                            </lord-icon>
                                            <h5 class="mt-2">No Notification Exists</h5>
                                            <p class="text-muted mb-0">We've looked up the database,
                                                We did not get any
                                                notification for you.</p>
                                        </div>
                                    @endif
                                    @if (!empty($notification))
                                        {{ $notification->onEachSide(0)->links() }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a Notification ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Notification will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_notification_post') }}" method="post" id="deleteCategory">
                                @csrf
                                <input type="hidden" name="selected_info_id" id="selected_cat_id">
                                <button type="submit" class="btn btn-danger" id="delete_all_category">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Notification Added',
                    text: 'Notification has been added successfully',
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
                    title: 'Notification Modified',
                    text: 'Notification has been modified successfully',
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
                    title: 'Notification Deleted',
                    text: 'Notification has been deleted successfully',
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
        function select_all(e) {
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function deleteSingleCategory(e, category_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(category_id);
            deleteCategory.show();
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
                    text: 'Please Select Atleast One Blog To Proceed !',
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('.reloadIcon').on('click', function(e) {
                // e.PreventDefault();
                $(e.target).text("");
                console.log(this);
                $(this).find('.CodeIcon').addClass('d-none');
                $(this).find('.alticonCOde').removeClass('d-none');
                $(this).find('.alticonCOde').addClass('d-block');
                var idValue = $(this).data('id');
                console.log("ID Value:", idValue);
                $.ajax({
                    type: "post",
                    url: "{{ route('resend_notification') }}",
                    data: {
                        notfId: idValue
                    },
                    success: function(response) {
                        $('.CodeIcon').removeClass('d-none');
                        $('.alticonCOde').removeClass('d-block');
                        $('.alticonCOde').addClass('d-none');
                        if (response.status == 200) {
                            new Notify({
                                status: 'success',
                                title: 'Notification Resend',
                                text: 'Notification has been successfully Resend',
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
                        } else if (response.status == 400) {
                            new Notify({
                                status: 'Failed',
                                title: 'Notification Resend Failed',
                                text: 'Notification failed to Resend',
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
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        $(this).find('.spinner-border').remove();
                        $('.CodeIcon').show();
                    }
                });
            })
        });
    </script>
@endsection
