@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Pickup Address</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Manage Pickup Address</li>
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
                                <h5 class="card-title mb-0 flex-grow-1">Pickup Address List <span
                                        class="fs-14">({{ count($address) }})</span></h5>
                                <div class="flex-shrink-0">
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('add_pickup_add') }}">
                                            <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                    class="ri-add-line align-bottom me-1"></i> Create Pickup
                                                Address</button></a>

                                        <button class="btn btn-soft-danger" onClick="deleteMultiplePickupAddress(event)"><i
                                                class="ri-delete-bin-2-line"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body border border-dashed border-end-0 border-start-0">
                                <form action="#" method="POST" id="pickupaddFilter">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-xxl-5 col-sm-6">
                                            <div class="search-box">
                                                <input type="text" name="pickupadd_name" class="form-control search"
                                                    placeholder="Search for pickup address...">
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
                                                <a class="btn btn-primary"
                                                    href="{{ route('manage_pickup_address') }}">Reset</a>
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
                                                <th class="sort" data-sort="customer_name">Pickup Address</th>
                                                <th class="sort text-center" data-sort="product_name">Pickup Person</th>
                                                <th class="sort text-center" data-sort="amount">Address Type</th>
                                                <th class="sort text-center" data-sort="Location">Location</th>
                                                <th class="sort text-center" data-sort="city">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @isset($address)
                                                @forelse ($address as $add)
                                                    @php
                                                        // dd($add);
                                                    @endphp
                                                    <tr>
                                                        <td scope="row">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="checkAll"
                                                                    value="{{ $add->pickup_id }}">
                                                            </div>
                                                        </td>
                                                        <td class="c-pointer"
                                                            onclick="quick_view(event,'{{ Crypt::encryptString($add->pickup_id) }}')">
                                                            <div class="d-flex align-items-center">
                                                                <div>
                                                                    <span
                                                                        class="text-muted">{{ strip_tags(substr($add->pcmp_address, 0, 100)) }}</span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="">
                                                            <div>
                                                                <p class="m-0 p-0">Name: {{ $add->pcperson_name }}</p>
                                                                <p class="m-0 p-0">Number :{{ $add->pcperson_number }}</p>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge rounded-pill {{ get_badge_color($add->pickup_add_type) }}">{{ $add->pickup_add_type }}</span>
                                                        </td>
                                                        <td class="">
                                                            <div>
                                                                <p class="m-0 p-0">City: {{ $add->pickup_city }}</p>
                                                                <p class="m-0 p-0">State: {{ $add->pickup_state }}</p>
                                                                <p class="m-0 p-0">Country: {{ $add->pickup_country }}</p>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="d-flex justify-content-center">
                                                                <ul class="list-inline hstack gap-2 mb-0">
                                                                    <li class="list-inline-item c-pointer"
                                                                        data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                        data-bs-placement="top" title="View"
                                                                        data-bs-original-title="View">
                                                                        <i class="ri-eye-fill fs-16"
                                                                            onclick="quick_view(event,'{{ Crypt::encryptString($add->pickup_id) }}')"></i>
                                                                    </li>
                                                                    <li class="list-inline-item c-pointer edit"
                                                                        data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                        data-bs-placement="top" title=""
                                                                        data-bs-original-title="Edit">
                                                                        <a href="{{ route('edit_pickup_address', ['pickup_address_id' => Crypt::encryptString($add->pickup_id)]) }}"
                                                                            class="text-primary d-inline-block edit-item-btn">
                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    <li class="list-inline-item c-pointer"
                                                                        data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                        data-bs-placement="top" title=""
                                                                        data-bs-original-title="Remove">
                                                                        <a class="text-danger d-inline-block remove-item-btn"
                                                                            onclick="deleteSingleCategory(event,'{{ $add->pickup_id }}')">
                                                                            <i class="ri-delete-bin-5-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                @if (count($address) == 0)
                                                    <div class="text-center mb-5">
                                                        <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                            trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                            style="width:50px;height:50px">
                                                        </lord-icon>
                                                        <h5 class="mt-2">No Scheduled Address Exists</h5>
                                                        <p class="text-muted mb-0">We've looked up the database,
                                                            We did not get any
                                                            address for you.</p>
                                                    </div>
                                                @endif
                                                @if (!empty($address))
                                                    {{ $address->onEachSide(0)->links() }}
                                                @endif
                                            @endisset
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
    {{-- modal start --}}
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a pickup address ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your pickup address will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_pickup_address_post') }}" method="post" id="deleteCategory">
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
    {{-- modal end --}}
    {{-- modal start --}}
    <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="viewSafety">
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
                        <div class="avatar-title rounded-circle bg-light" id="safety_offcanvas_logo">

                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <h5 class="fs-15"><a href="javascript:void(0);" class="link-primary"
                            id="safety_offcanvas_name"></a></h5>
                </div>
            </div>
            <hr>
            <!--end row-->
            <div class="p-3">

                <h6 class="text-muted  fw-semibold mb-3">Address</h6>
                <p class="text-muted mb-4"><span id="about_safety" class="text-break"
                        style="text-align: justify"></span></p>
                <div class="table-responsive table-card">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td class="fw-medium text-muted" scope="row">Landmark</td>
                                <td class="text-muted" id="offcanvas_total_product"></td>
                            </tr>
                            <tr class="" id="turnover">
                                <td class="fw-medium text-muted" scope="row">Address Type</td>
                                <td class="text-muted" id="offcanvas_visibilty"></td>
                            </tr>
                            <tr class="" id="employee">
                                <td class="fw-medium text-muted" scope="row">Status</td>
                                <td class="text-muted" id="offcanvas_status"></td>
                            </tr>
                            <tr class="" id="nature">
                                <td class="fw-medium text-muted" scope="row">Contact Number</td>
                                <td class="text-muted" id="offcanvas_publish_date"></td>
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
                        <div class="accordion accordion-flush" id="safety_history">

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--end offcanvas-body-->
        <div class="offcanvas-foorter border p-3 text-center c-pointer" data-bs-dismiss="offcanvas">
            <a href="#!">Close View</a>
        </div>
    </div>
    {{-- modal end --}}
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
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Pickup Address Added',
                    text: 'Pickup Address has been added successfully',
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
                    title: 'Pickup Address Modified',
                    text: 'Pickup Address has been modified successfully',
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
                    title: 'Pickup Address Deleted',
                    text: ' Pickup Address has been deleted successfully',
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

        function quick_view(e, add_id) {
            e.preventDefault();
            $("#viewSafety").offcanvas('show');
            $('.mdi-modal').show();
            $.ajax({
                type: "get",
                url: window.location.origin + "/admin/get-pickup-address-details/" + add_id,
                success: function(response) {
                    console.log(response);
                    $('#safety_offcanvas_name').text(response.address.pcperson_name);
                    $("#safety_offcanvas_logo").html(
                        `<h2 class="text-primary mb-0">${getInitials(response.address.pcperson_name)}</h2>`
                    );

                    $('#offcanvas_total_product').text(response.address.pcmp_landmark);
                    $('#offcanvas_visibilty').text(response.address.pickup_add_type);

                    $("#about_safety").html(response.address.pcmp_address);
                    $('#offcanvas_status').text(response.address.pickup_state);
                    $('#offcanvas_publish_date').text(response.address.pcperson_number);
                    $('#safety_history').empty();
                    $.each(response.address_history, function(indexInArray, data) {
                        $('#safety_history').append(`<div class="accordion-item border-0">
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
    </script>
    <script>
        function select_all(e) {
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function deleteMultiplePickupAddress(e) {
            var count_safety_selected = 0;
            const safety_id = [];
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true) {
                    count_safety_selected++;
                    safety_id.push(element.value);
                }
            });
            if (count_safety_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Pickup Address To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(safety_id);
                var deletePickupAdd = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                    keyboard: false
                });
                $('#selected_cat_id').val(converted_id);
                deletePickupAdd.show();
            }
        }
    </script>
@endsection
