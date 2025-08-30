@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Pending Blog</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Blogs</a></li>
                                <li class="breadcrumb-item active">Manage Pending Blog</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List of Pending Blogs <span
                                        class="fs-14">({{ count($data) }})</span></h5>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_blog') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Blog</button></a>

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
                                            <input type="text" name="category_name" class="form-control search"
                                                value="" placeholder="Search for blogs...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-2 text-end">
                                        <div>
                                            <button type="submit" class="btn btn-primary "> <i
                                                    class="ri-equalizer-fill me-1 align-bottom"></i>
                                                Filters
                                            </button>
                                            <a class="btn btn-primary" href="#">Reset</a>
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
                                            <th class="sort" data-column-id="product" data-sort="customer_name"
                                                style="width:480px;">Blog</th>
                                            <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                style="width:80px;">Status</th>
                                            <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                style="width:84px;">Category</th>
                                            {{-- <th class="sort text-center" data-sort="amount" style="width:200px;">Published
                                            </th> --}}
                                            <th class="sort text-center" data-sort="city" style="width:80px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data as $blog)
                                            {{-- {{ $blog }} --}}
                                            <tr>
                                                {{-- check start --}}
                                                <td data-column-id="#" class="gridjs-td"><span>
                                                        <div class="form-check checkbox-product-list">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="{{ $blog->blog_id }}" id="checkbox-1"> <label
                                                                class="form-check-label" for="checkbox-1"></label>
                                                        </div>
                                                    </span>
                                                </td>
                                                {{-- check end --}}
                                                {{-- Blog details start --}}
                                                <td data-column-id="product" class="gridjs-td"><span>
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-3">
                                                                <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                    style="overflow: hidden;padding-top:5px !important">
                                                                    <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $blog->blog_thumbnail }}"
                                                                        alt="" class="img-fluid d-block">
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h5 class="fs-14 mb-1">
                                                                    @php
                                                                        $blog_name = substr($blog->blog_name, 0, 50);
                                                                    @endphp
                                                                    {{ $blog_name }}</h5>
                                                                <div class="d-flex">
                                                                    <p class="text-muted mb-0" style="margin-right: 10px;">
                                                                        Desc:
                                                                        @php
                                                                            $blog_desc = strip_tags(
                                                                                $blog->blog_description,
                                                                            );
                                                                            $blog_desc = substr($blog_desc, 0, 40);
                                                                        @endphp
                                                                        <span
                                                                            class="fw-medium">{{ $blog_desc }}...</span>
                                                                        {{-- <span
                                                                            class="fw-medium">{!! $blog->blog_description !!}</span> --}}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </span>
                                                </td>
                                                {{-- Blog details end --}}
                                                {{-- status start --}}
                                                <td data-column-id="stock" class="gridjs-td text-center">
                                                    <span class="fw-medium text-center">Pending</span>
                                                </td>
                                                {{-- status end --}}
                                                {{-- category start --}}
                                                <td data-column-id="orders" class="gridjs-td text-center">
                                                    @php
                                                        $cat = get_blog_category_name1($blog->category_id);
                                                        // $categoryCount = count($cat);
                                                        // dd($cat);
                                                    @endphp
                                                    <span class="fw-medium">{{ $cat['category_name'] }}</span><br>
                                                </td>
                                                {{-- category end --}}
                                                {{-- <td data-column-id="published" class="gridjs-td">
                                                    <span>{{ \DateTime::createFromFormat('Y-m-d H:i:s A', $blog->date . ' ' . $blog->time)->format('d M Y H:i') }}</span>
                                                </td> --}}
                                                <td data-column-id="action" class="gridjs-td">
                                                    <div class="d-flex justify-content-center">

                                                        <ul class="list-inline hstack gap-2 mb-0 ">
                                                            <li class="list-inline-item c-pointer"
                                                                data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                data-bs-placement="top" title=""
                                                                data-bs-original-title="View">
                                                                <i class="ri-eye-fill fs-16"
                                                                    onclick="quick_view(event,'{{ Crypt::encryptString($blog->blog_id) }}')"></i>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="" data-bs-original-title="Edit">
                                                                <a class="dropdown-item edit-list"
                                                                    href="{{ route('edit_blog', ['blog_id' => Crypt::encryptString($blog->blog_id)]) }}"
                                                                    style="margin: 0; padding: 0;">
                                                                    <i class="ri-pencil-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="" data-bs-original-title="Remove">
                                                                <a class="dropdown-item remove-list" href="#"
                                                                    data-id="1" data-bs-toggle="modal"
                                                                    onclick="deleteSingleCategory(event,'{{ $blog->blog_id }}')"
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
                                @if (count($data) == 0)
                                    <div class="text-center mb-5">
                                        <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                            trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                            style="width:50px;height:50px">
                                        </lord-icon>
                                        <h5 class="mt-2">No Pending Blog Exists</h5>
                                        <p class="text-muted mb-0">We've looked up the database,
                                            We did not get any
                                            blog for you.</p>
                                    </div>
                                @endif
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
                        <h4>You are about to delete a Blog ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Blog will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_blog_post', ['status' => 'pending']) }}" method="post"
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
    <!--end modal -->
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script>
        function deleteSingleCategory(e, category_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(category_id);
            deleteCategory.show();
        }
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

        function quick_view(e, category_id) {
            e.preventDefault();
            $("#viewCategory").offcanvas('show');
            $('.mdi-modal').show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/get-blog-details/" + category_id,
                success: function(response) {
                    $('#category_offcanvas_name').text(response.category.category_name);
                    if (response.category.category_thumbnail == null || response.category.category_thumbnail ==
                        "") {
                        $("#team_cover").attr('src', '/assets/images/ecom_banner.jpg');
                        $('#category_offcanvas_logo').addClass('bg-info');
                        $('#category_offcanvas_logo').removeClass('bg-danger');
                        $("#category_offcanvas_logo").html(
                            `<h2 class="text-primary mb-0">${getInitials(response.category.category_name)}</h2>`
                        );
                    } else {
                        $("#category_offcanvas_logo").html(
                            `<img class="avatar-lg img-thumbnail rounded-circle mx-auto" src="/assets/category_image_thumbnails/${response.category.category_thumbnail}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/images/no_company.jpg') }}';">`
                        );
                    }
                    $('#website_top_link,#redirect_slug').attr('href',
                        '{{ productAdminInfo()['primary_domain'] }}' + "/category/" +
                        response.category.category_slug);
                    $('#name_sub_website').text('{{ productAdminInfo()['primary_domain'] }}' + '/category/' +
                        response.category
                        .category_slug);
                    $('#offcanvas_total_product').text(response.total_product + " Products");
                    // $('#offcanvas_total_earning').text("₹ " + response.total_product + " Earnings");
                    // $('#offcanvas_total_reviews').text(response.total_product + " Reviews");
                    if (response.category.category_parant_id == 0) {
                        $('#dyn_parent_cat_id').addClass('d-none');
                        $('#offcanvas_parent_category').text("");
                    } else {
                        $('#dyn_parent_cat_id').removeClass('d-none');
                        $('#offcanvas_parent_category').text(response.category.category_parant_id);

                    }
                    if (response.category.is_visible == "Yes") {
                        $('#offcanvas_visibilty').text("Public");
                    } else {
                        $('#offcanvas_visibilty').text("Hidden");
                    }
                    $("#about_category").html(response.category.category_description);
                    $('#offcanvas_status').text(response.category.category_status);
                    $('#offcanvas_publish_date').text(response.category.category_publish_date);
                    $('#offcanvas_page_title').text(response.category.category_page_title);
                    $('#offcanvas_meta_keywords').text(response.category.category_meta_keywords);
                    $('#meta_description').text(response.category.category_meta_desc);
                    $('#category_history').empty();
                    $.each(response.category_history, function(indexInArray, data) {
                        $('#category_history').append(`<div class="accordion-item border-0">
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
    <script>
        $(document).ready(function() {

            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Blog Added',
                    text: 'Blog has been added successfully',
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
                    title: 'Blog Modified',
                    text: 'Blog has been modified successfully',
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
                    title: 'Blog Deleted',
                    text: 'Blog has been deleted successfully',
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
