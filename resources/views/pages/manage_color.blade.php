@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Color</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting</a></li>
                                <li class="breadcrumb-item active">Manage Color</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">

                                <h5 class="card-title mb-0 flex-grow-1">List of Colors <span
                                        class="fs-14">({{ count($get_color) }})</span></h5>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_color') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Color</button></a>

                                    <button class="btn btn-soft-danger" onClick="deleteMultipleColor(event)"><i
                                            class="ri-delete-bin-2-line"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="{{ route('color_filter') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" class="form-control search" name="color_name" value="{{ isset($color_name)?$color_name:"" }}"
                                                placeholder="Search for colors...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <!--end col-->
                                    <div class="col-xxl-3 col-sm-4">
                                        <div>
                                            <select class="form-control" data-choices data-choices-search-false
                                                name="color_status" id="idStatus">
                                                <option value="" {{ isset($color_status) && $color_status == '' ? 'selected' : '' }}>All</option>
                                                <option value="Published" {{ isset($color_status) && $color_status == 'Published' ? 'selected' : '' }}>Published</option>
                                                <option value="Scheduled" {{ isset($color_status) && $color_status == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                                <option value="Draft" {{ isset($color_status) && $color_status == 'Draft' ? 'selected' : '' }}>Draft</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!--end col-->

                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-4 text-end">
                                        <div>
                                            <button type="submit" class="btn btn-success"> <i
                                                    class="ri-equalizer-fill me-1 align-bottom"></i>
                                                Search
                                            </button>
                                            <a class="btn btn-primary"
                                            href="{{ route('manage_color') }}">Reset</a>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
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
                                            <th class="sort" data-sort="customer_name">Color Name</th>
                                            <th class="sort text-center" data-sort="date">Color Code</th>
                                            <th class="sort text-center" data-sort="product_name">Total Product</th>
                                            <th class="sort text-center" data-sort="amount">Status</th>
                                            <th class="sort text-center" data-sort="city">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($get_color as $color)
                                            @php
                                                $checkColorHasProduct = checkColorHasProduct($color->color_id);
                                            @endphp
                                            <tr>
                                                <th scope="row">
                                                    <div class="form-check">
                                                        <input class="form-check-input"
                                                            {{ $checkColorHasProduct == 0 ? '' : 'disabled' }} type="checkbox"
                                                            name="checkAll" value="{{ $color->color_id }}">
                                                    </div>
                                                </th>
                                                <td class="">
                                                    <h5 class="fs-14 my-1 fw-normal">{{ $color->color_name }}</h5>
                                                </td>
                                                <td class="text-center">
                                                    <input type="color" name="" id="" value="{{ $color->color_code }}" disabled readonly>
                                                </td>
                                                <td class="text-center">
                                                    <h5 class="fs-14 my-1 fw-normal">{{ $checkColorHasProduct }}</h5>
                                                </td>
                                                <td class="text-center">
                                                    <span
                                                        class="badge {{ get_badge_color($color->color_status) }}">{{ $color->color_status }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center">

                                                        <ul class="list-inline hstack gap-2 mb-0">

                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="" data-bs-original-title="Edit">
                                                                <a href="{{ route('edit_color', ['color_id' => Crypt::encryptString($color->color_id)]) }}"
                                                                    class="text-primary d-inline-block edit-item-btn">
                                                                    <i class="ri-pencil-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            @if ($checkColorHasProduct == 0)
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a class="text-danger d-inline-block remove-item-btn"
                                                                        onclick="deleteSingleColor(event,'{{ $color->color_id }}')">
                                                                        <i class="ri-delete-bin-5-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                            @else
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title=""
                                                                    data-bs-original-title="Action Not Allowed">
                                                                    <a class="text-muted d-inline-block remove-item-btn"
                                                                        href="#!" style="cursor: not-allowed">
                                                                        <i class="ri-delete-bin-5-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse

                                    </tbody>
                                </table>
                                @if (count($get_color) == 0)
                                    <div class="text-center mb-5">
                                        <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                            trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                            style="width:50px;height:50px">
                                        </lord-icon>
                                        <h5 class="mt-2">No Color Exists</h5>
                                        <p class="text-muted mb-0">We've looked up the database,
                                            We did not get any
                                            color for you.</p>
                                    </div>
                                @endif
                            </div>
                            {{ $get_color->onEachSide(0)->links() }}

                        </div>
                    </div>

                </div>
                <!--end col-->
            </div>
            <!--end row-->

        </div>
        <!-- container-fluid -->
    </div>

    <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="viewColor">
        <div class="mdi-modal">
            <div class="mdi-spin-modal">
                <i class="mdi mdi-spin mdi-dots-circle text-primary" style="font-size:50px"></i>
            </div>
        </div>
        <!--end offcanvas-header-->
        <div class="offcanvas-body profile-offcanvas p-0">
            <div class="team-cover">
                <img src="{{ asset('assets/images/ecom_banner.jpg') }}" id="team_cover" alt=""
                    class="img-fluid" />
            </div>
            <div class="p-3">
                <div class="team-settings">
                    <div class="row">
                        <div class="col">
                            <div class="bookmark-icon flex-shrink-0 me-2">
                                <label for="favourite13" class="btn-star">
                                    <svg width="20" height="20">
                                        <use xlink:href="#icon-star" />
                                    </svg>
                                </label>
                            </div>
                        </div>
                        <div class="col text-end dropdown">
                            <a href="javascript:void(0);" id="dropdownMenuLink14" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="ri-more-fill fs-17"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <div class="p-3 pb-1 text-center">
                <div class="position-relative">
                    <div class="avatar-lg rounded-circle mx-auto">
                        <div class="avatar-title rounded-circle bg-light" id="color_offcanvas_logo">

                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <h5 class="fs-15"><a href="javascript:void(0);" class="link-primary"
                            id="color_offcanvas_name"></a></h5>
                    <a href="" target="_blank" rel="noopener noreferrer" id="website_top_link">
                        <p class="text-muted" id="name_sub_website">Website Not Added</p>
                    </a>
                </div>
            </div>
            <hr>
            <!--end row-->
            <div class="p-3">

                <h6 class="text-muted  fw-semibold mb-3">About Color</h6>
                <p class="text-muted mb-4"><span id="about_color" class="text-break"
                        style="text-align: justify"></span></p>
                <div class="table-responsive table-card">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td class="fw-medium text-muted" scope="row">Total Products</td>
                                <td class="text-muted" id="offcanvas_total_product"></td>
                            </tr>
                            <tr>
                                <td class="fw-medium text-muted" scope="row">Total Earning</td>
                                <td class="text-muted" id="offcanvas_total_earning">₹ 15,000.00</td>
                            </tr>
                            <tr class="" id="since">
                                <td class="fw-medium text-muted" scope="row">Total Reviews</td>
                                <td class="text-muted" id="offcanvas_total_reviews"><span class="text-info">187
                                        Reviews&nbsp;|&nbsp;Rating : 4.89<i class="bx bxs-star mb-2 ms-1 fs-10"></i></span>
                                </td>
                            </tr>
                            <tr class="d-none" id="dyn_parent_cat_id">
                                <td class="fw-medium text-muted" scope="row">Parent Color</td>
                                <td class="text-muted" id="offcanvas_parent_color"></td>
                            </tr>
                            <tr class="" id="turnover">
                                <td class="fw-medium text-muted" scope="row">Visibility</td>
                                <td class="text-muted" id="offcanvas_visibilty"></td>
                            </tr>
                            <tr class="" id="employee">
                                <td class="fw-medium text-muted" scope="row">Status</td>
                                <td class="text-muted" id="offcanvas_status"></td>
                            </tr>
                            <tr class="" id="nature">
                                <td class="fw-medium text-muted" scope="row">Publish Date</td>
                                <td class="text-muted" id="offcanvas_publish_date"></td>
                            </tr>
                            <tr class="" id="type">
                                <td class="fw-medium text-muted" scope="row">Page Title</td>
                                <td class="text-muted" id="offcanvas_page_title"></td>
                            </tr>
                            <tr class="" id="type">
                                <td class="fw-medium text-muted" scope="row">Meta Keywords</td>
                                <td class="text-muted" id="offcanvas_meta_keywords"></td>
                            </tr>
                            <tr class="" id="type">
                                <td class="fw-medium text-muted fw-semibold" scope="row">Meta Description</td>
                            </tr>
                            <tr class="" id="type">
                                <td colspan="2" class="text-muted" id="meta_description" style="text-align: justify">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="card">
                <div class="card-header bg-light pt-2 pb-2 text-center">
                    <div class="d-sm-flex align-items-center">
                        <h6 class="card-title flex-grow-1 mb-0 fs-15 fw-semibold text-muted">Recent Activities</h6>

                    </div>
                </div>
                <div class="card-body p-1">
                    <div class="profile-timeline">
                        <div class="accordion accordion-flush" id="color_history">

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--end offcanvas-body-->
        <div class="offcanvas-foorter border p-3 text-center">
            <a target="_blank" class="link-success" id="redirect_slug">View This Color <i
                    class="ri-arrow-right-s-line align-middle ms-1"></i></a>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteColor" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a color ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your color will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_color_post') }}" method="post" id="deleteColor">
                                @csrf
                                <input type="hidden" name="selected_color_id" id="selected_color_id">
                                <button type="button" class="btn btn-danger" id="delete_all_color">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end modal -->
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script>
        var getInitials = function(string) {
            var names = string.split(' '),
                initials = names[0].substring(0, 1).toUpperCase();
            if (names.length == 1) {
                initials += names[0].charAt(1).toUpperCase();
            } else {
                initials += names[1].substring(0, 1).toUpperCase();
            }
            return initials;
        };

        function quick_view(e, color_id) {
            e.preventDefault();
            $("#viewColor").offcanvas('show');
            $('.mdi-modal').show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/get-color-details/" + color_id,
                success: function(response) {
                    $('#color_offcanvas_name').text(response.color.color_name);
                    if (response.color.color_thumbnail == null || response.color.color_thumbnail ==
                        "") {
                        $("#team_cover").attr('src', '/assets/images/ecom_banner.jpg');
                        $('#color_offcanvas_logo').addClass('bg-info');
                        $('#color_offcanvas_logo').removeClass('bg-danger');
                        $("#color_offcanvas_logo").html(
                            `<h2 class="text-primary mb-0">${getInitials(response.color.color_name)}</h2>`
                        );
                    } else {
                        $("#color_offcanvas_logo").html(
                            `<img class="avatar-lg img-thumbnail rounded-circle mx-auto" src="/assets/color_image_thumbnails/${response.color.color_thumbnail}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/images/no_company.jpg') }}';">`
                        );
                    }
                    $('#website_top_link,#redirect_slug').attr('href', '{{ productAdminInfo()['primary_domain'] }}' +"/color/" +
                        response.color.color_slug);
                    $('#name_sub_website').text('{{ productAdminInfo()['primary_domain'] }}' +'/color/' + response.color
                        .color_slug);
                    $('#offcanvas_total_product').text(response.total_product + " Products");
                    // $('#offcanvas_total_earning').text("₹ " + response.total_product + " Earnings");
                    // $('#offcanvas_total_reviews').text(response.total_product + " Reviews");
                    if (response.color.color_parant_id == 0) {
                        $('#dyn_parent_cat_id').addClass('d-none');
                        $('#offcanvas_parent_color').text("");
                    } else {
                        $('#dyn_parent_cat_id').removeClass('d-none');
                        $('#offcanvas_parent_color').text(response.color.color_parant_id);

                    }
                    if (response.color.is_visible == "Yes") {
                        $('#offcanvas_visibilty').text("Public");
                    } else {
                        $('#offcanvas_visibilty').text("Hidden");
                    }
                    $("#about_color").html(response.color.color_description);
                    $('#offcanvas_status').text(response.color.color_status);
                    $('#offcanvas_publish_date').text(response.color.color_publish_date);
                    $('#offcanvas_page_title').text(response.color.color_page_title);
                    $('#offcanvas_meta_keywords').text(response.color.color_meta_keywords);
                    $('#meta_description').text(response.color.color_meta_desc);
                    $('#color_history').empty();
                    $.each(response.color_history, function(indexInArray, data) {
                        $('#color_history').append(`<div class="accordion-item border-0">
                                <div class="accordion-header" id="headingOne${data.activity_log_id}">
                                    <a class="accordion-button p-2 shadow-none collapsed" data-bs-toggle="collapse"
                                        href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 avatar-xs">
                                                <div class="avatar-title bg-info rounded-circle">
                                                    <i class="ri-save-2-line"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="fs-12 mb-0 fw-semibold text-muted">${data.activity_type}</h6>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div id="collapseOne" class="accordion-collapse " aria-labelledby="headingOne${data.activity_log_id}"
                                    data-bs-parent="#accordionExample" style="">
                                    <div class="accordion-body ms-2 ps-5 pt-0">
                                        <h6 class="mb-1 text-muted">${data.activity_notes} by ${data.user_name}</h6>
                                        <p class="text-muted">${moment(data.date,'YYYY-MM-DD').format('D MMM YYYY')} - ${data.time}</p>
                                    </div>
                                </div>
                            </div>`);
                    });
                    setTimeout(() => {
                        $('.mdi-modal').hide();
                    }, 500);
                }
            });
        }

        function select_all(e) {
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function deleteMultipleColor(e) {
            var count_color_selected = 0;
            const color_id = [];
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true) {
                    count_color_selected++;
                    color_id.push(element.value);
                }
            });
            if (count_color_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Color To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(color_id);
                var deleteColor = new bootstrap.Modal(document.getElementById('deleteColor'), {
                    keyboard: false
                });
                $('#selected_color_id').val(converted_id);
                deleteColor.show();
            }

        }

        function deleteSingleColor(e, color_id) {
            var deleteColor = new bootstrap.Modal(document.getElementById('deleteColor'), {
                keyboard: false
            });
            $('#selected_color_id').val(color_id);
            deleteColor.show();
        }
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Color Added',
                    text: 'Color has been added successfully',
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
                    title: 'Color Modified',
                    text: 'Color has been modified successfully',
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
                    title: 'Color Deleted',
                    text: 'Color has been deleted successfully',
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
        $('#delete_all_color').click(function(e) {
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
