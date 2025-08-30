@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Whatsapp</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Subscription</a></li>
                                <li class="breadcrumb-item active">Manage Whatsapp</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- end page title --}}
            <div class="row" id="wholeBody">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">

                                <h5 class="card-title mb-0 flex-grow-1">List Of Whatsapp Subscriber <span
                                        class="fs-14">({{ $sub_all_count }})</span></h5>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_whatapp') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Add Number</button></a>
                                    <button class="btn btn-soft-danger" onClick="deleteMultipleCategory(event)"><i
                                            class="ri-delete-bin-2-line"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="{{ route('whatapp_filter') }}" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="numberInput" class="form-control search"
                                                placeholder="Search for Number..."
                                                value="{{ isset($number) && $number !== '' ? $number : '' }}">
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
                                            <a class="btn btn-primary" href="{{ route('manage_whatapp') }}">Reset</a>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                            @isset($number)
                                <div class="mt-1">
                                    <span>searching for <span style="color: blue">"{{ $number }}"</span>
                                </div>
                            @endisset
                        </div>
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @isset($subscriber)
                                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                        <thead class="text-muted table-light" style="height: 48px">
                                            <tr class="text-uppercase">
                                                <th scope="col" style="width: 15px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="checkAll"
                                                            onclick="select_all(event)" value="option">
                                                    </div>
                                                </th>
                                                <th class="sort" data-column-id="product" data-sort="customer_name"
                                                    style="width:180px;">Number</th>
                                                <th class="sort text-center" data-column-id="author" data-sort="product_name"
                                                    style="width:80px;">Type</th>
                                                <th class="sort text-center" data-column-id="source" data-sort="product_name"
                                                    style="width:80px;">Source</th>
                                                <th class="sort text-center" data-column-id="published" data-sort="published"
                                                    style="width:120px;">
                                                    Subscribe Date</th>
                                                <th class="sort text-center" data-column-id="reg_status" data-sort="reg_status"
                                                    style="width:80px;">Reg Status</th>
                                                <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                    style="width:80px;">Status</th>
                                                <th class="sort text-center" data-column-id="city" data-sort="city"
                                                    style="width:80px">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($subscriber as $sub)
                                                @php
                                                    // dd($sub);
                                                @endphp
                                                <tr>
                                                    <td data-column-id="#" class="gridjs-td"><span>
                                                            <div class="form-check checkbox-product-list">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $sub->wa_scriber_id }}" id="checkbox-1"> <label
                                                                    class="form-check-label" for="checkbox-1"></label>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="product" class="gridjs-td"><span>
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-shrink-0 me-3">
                                                                    <i class="ri-whatsapp-fill"></i>
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <h5 class="fs-14 mb-1">
                                                                        @if (isset($sub->wa_country_code) && $sub->wa_country_code != "")
                                                                            {{ $sub->wa_country_code }}-{{ $sub->wa_mobile_number }}
                                                                        @else
                                                                            {{ $sub->wa_mobile_number }}
                                                                        @endif
                                                                    </h5>
                                                                </div>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="author" class="gridjs-td text-center">
                                                        <span
                                                            class="fw-medium badge {{ get_badge_color('subscribed') }}">{{ $sub->wa_type }}</span>
                                                    </td>
                                                    <td data-column-id="source" class="gridjs-td text-center">
                                                        <span
                                                            class="fw-medium badge {{ get_badge_color('backend') }}">{{ $sub->wa_source }}</span>
                                                    </td>
                                                    @php
                                                        $timeComponents = explode(':', $sub->wa_time);
                                                        $hour = $timeComponents[0];
                                                        $minute = $timeComponents[1];
                                                        $ampm = substr($timeComponents[2], -2);
                                                        $dateWithoutTime = \DateTime::createFromFormat(
                                                            'Y-m-d',
                                                            $sub->wa_date,
                                                        )->format('d M Y');
                                                    @endphp
                                                    <td data-column-id="published" class="gridjs-td text-center">
                                                        <span>{{ $dateWithoutTime }}
                                                            {{ $hour }}:{{ $minute }}
                                                            {{ $ampm }}</span>
                                                    </td>
                                                    <td data-column-id="stock" class="gridjs-td text-center">
                                                        <span
                                                            class="badge {{ get_badge_color("$sub->wa_status") }}">{{ $sub->wa_status }}</span>
                                                    </td>
                                                    <td data-column-id="reg_status" class="gridjs-td text-center">
                                                        <span class="badge {{ get_badge_color("$sub->reg_status") }}"
                                                            id="statuslocation">{{ $sub->reg_status=="registered"?"Registered":"Unregistered" }}</span>
                                                    </td>
                                                    <td data-column-id="action" class="gridjs-td">
                                                        <div class="d-flex justify-content-center">

                                                            <ul class="list-inline hstack gap-2 mb-0 ">
                                                                <li>
                                                                    <div class="form-check form-switch" dir="ltr">
                                                                        <input type="checkbox"
                                                                            class="form-check-input customSwitchsizesm2"
                                                                            @if ($sub->wa_status == 'subscribed') checked @endif
                                                                            data-subscription-id="{{ $sub->wa_scriber_id }}">
                                                                    </div>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a class="dropdown-item remove-list" href="#"
                                                                        data-id="1" data-bs-toggle="modal"
                                                                        onclick="deleteSingleCategory(event,'{{ $sub->wa_scriber_id }}')"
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
                                    @if (count($subscriber) == 0)
                                        <div class="text-center mb-5">
                                            <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                style="width:50px;height:50px">
                                            </lord-icon>
                                            <h5 class="mt-2">No Number Subscriber Exists</h5>
                                            <p class="text-muted mb-0">We've looked up the database,
                                                We did not get any
                                                Subscriber for you.</p>
                                        </div>
                                    @endif
                                    @if (!empty($subscriber))
                                        {{ $subscriber->onEachSide(0)->links() }}
                                    @endif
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
                        <h4>You are about to delete a Subscriber ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Subscriber will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_wp_sub') }}" method="post" id="deleteCategory">
                                @csrf
                                <input type="hidden" name="wp_id" id="selected_cat_id">
                                <button type="button" class="btn btn-danger" id="delete_all_category">Yes,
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
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('.customSwitchsizesm2').change(function() {
                console.log("clicked");
                var $this = $(this);
                var checked = $(this).prop('checked');
                var status = checked ? 'subscribed' : 'unsubscribed';
                var subscriptionId = $(this).data('subscription-id');
                $.ajax({
                    url: '/admin/update-wp-subscription-status',
                    method: 'POST',
                    data: {
                        id: subscriptionId,
                        status: status
                    },
                    success: function(response) {
                        console.log(response);
                        var url = $(this).attr('href');
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });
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
        $('#delete_all_category').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });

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
                    text: 'Please Select Atleast One Number To Proceed !',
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
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Whatapp Subscriber Added',
                    text: 'Subscriber has been added successfully',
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
                    title: ' WhatappSubscriber Modified',
                    text: 'Subscriber has been modified successfully',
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
                    title: 'Whatapp Subscriber Deleted',
                    text: 'Subscriber has been deleted successfully',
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
            @elseif (request()->success == 'partialdeleted')

                new Notify({
                    status: 'success',
                    title: 'Whatapp Subscriber Deleted',
                    text: 'Subscriber has been partial deleted successfully',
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
            @elseif (request()->success == 'failed')

                new Notify({
                    status: 'error',
                    title: 'Subscriber Not Added',
                    text: 'Subscriber Not Added Successfull',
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
