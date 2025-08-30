@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Customers</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Ecommerce</a></li>
                                <li class="breadcrumb-item active">Customers</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="customerList">
                        <div class="card-header border-bottom-dashed">

                            <div class="row g-4 align-items-center">
                                <div class="col-sm">
                                    <div>
                                        <h5 class="card-title mb-0">Customer List</h5>
                                    </div>
                                </div>
                                <div class="col-sm-auto">
                                    {{-- <div>
                                        <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                                class="ri-delete-bin-2-line"></i></button>
                                        <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal"
                                            id="create-btn" data-bs-target="#showModal"><i
                                                class="ri-add-line align-bottom me-1"></i> Add Customer</button>

                                    </div> --}}
                                </div>
                            </div>
                        </div>
                        <div class="card-body border-bottom-dashed border-bottom">
                            <form action="{{ route('manage_customers') }}" method="POST" id="searchCustomer">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xl-6">
                                        <div class="search-box">
                                            <input type="text" class="form-control search"
                                                placeholder="Search for customer, email..." id="searchValue" name="searchValue">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-xl-6">
                                        <div class="row g-3">
                                            <div class="col-sm-4">
                                                <div>
                                                    <button type="button" class="btn btn-primary w-100" id="searchFormSubmitBtn"> <i
                                                            class="ri-equalizer-fill me-2 align-bottom"></i>Filters</button>
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                    </div>
                                </div>
                                <!--end row-->
                            </form>
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="table-responsive table-card mb-1">
                                    {{-- @php
                                        dd($allUser);
                                    @endphp --}}
                                    @isset($allUser)
                                        <table class="table align-middle" id="customerTable">
                                            <thead class="table-light text-muted">
                                                <tr>
                                                    <th scope="col" style="width:25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="checkAll"
                                                                value="option">
                                                        </div>
                                                    </th>

                                                    <th class="sort text-center" data-sort="name" style="width: 80px;">Name</th>
                                                    <th class="sort text-center" data-sort="email" style="width: 80px;">Email
                                                    </th>
                                                    <th class="sort text-center" data-sort="contact" style="width: 80px;">
                                                        Contact</th>
                                                    <th class="sort text-center" data-sort="address" style="width: 80px;">
                                                        Address</th>
                                                    <th class="sort text-center" data-sort="user_type" style="width: 80px;">User
                                                        Type</th>
                                                    <th class="sort text-center" data-sort="join_date" style="width: 80px;">Date
                                                    </th>
                                                    <th class="sort text-center" data-sort="action" style="width: 80px;">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="list form-check-all">
                                                @php
                                                    // dd($allUser);
                                                @endphp
                                                @foreach ($allUser as $user)
                                                    <tr>
                                                        <th scope="row">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="chk_child"
                                                                    value="option1">
                                                            </div>
                                                        </th>
                                                        <td class="name">{{ $user->user_fullname }}</td>
                                                        <td class="email">{{ $user->user_email }}</td>
                                                        <td class="contact">
                                                            {{ $user->user_pcountryCode }}-{{ $user->user_pnumber }}</td>
                                                        @php
                                                            $state = getState($user->user_state);
                                                            // dd($state);
                                                        @endphp
                                                        <td class="address d-flex">
                                                            <div>
                                                                <p>City:- {{ $user->user_city }}</p>
                                                                <p>State:- {{ $state }}</p>
                                                            </div>

                                                        </td>
                                                        <td class="user_type">{{ $user->user_describe_best }}</td>
                                                        @php
                                                            $timeComponents = explode(':', $user->time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $user->date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td class="join_date"><span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}
                                                                {{ $ampm }}</span></td>
                                                        <td>
                                                            <div class="d-flex justify-content-center">
                                                                <ul class="list-inline hstack gap-2 mb-0">
                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="View">
                                                                        <a href="#" data-bs-toggle="modal"
                                                                            onclick="viewData(event,'{{ $user->user_id }}')"
                                                                            class="text-primary d-inline-block edit-item-btn">
                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                        </a>
                                                                    </li>
                                                                    {{-- <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top" title="Remove">
                                                                <a class="text-danger d-inline-block remove-item-btn"
                                                                    data-bs-toggle="modal" href="#deleteRecordModal">
                                                                    <i class="ri-delete-bin-5-fill fs-16"></i>
                                                                </a>
                                                            </li> --}}
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endisset
                                    {{-- No result start --}}
                                    @if (count($allUser) == 0)
                                        <div class="noresult">
                                            <div class="text-center">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#121331,secondary:#08a88a"
                                                    style="width:75px;height:75px"></lord-icon>
                                                <h5 class="mt-2">Sorry! No Result Found</h5>
                                                <p class="text-muted mb-0">We've searched more than 150+ customer We
                                                    did not find any customer for you search.</p>
                                            </div>
                                        </div>
                                    @endif
                                    @if (!empty($allUser))
                                        {{ $allUser->onEachSide(0)->links() }}
                                    @endif
                                    {{-- No result end --}}
                                </div>

                            </div>
                            {{-- edit modal start --}}
                            <div class="modal fade" id="showModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light p-3">
                                            <h5 class="modal-title" id="exampleModalLabel">Customer Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close" id="close-modal"></button>
                                        </div>
                                        <form action="#">
                                            <div class="modal-body">
                                                <input type="hidden" id="id-field" />

                                                <div class="mb-2" id="modal-id" style="display: none;">
                                                    <label for="id-field1" class="form-label">ID</label>
                                                    <input type="text" class="form-control" placeholder="ID"
                                                        id="user_id_modal" value="" />
                                                </div>

                                                <div class="mb-2 d-flex">
                                                    <label for="customername-field" class="form-label">Customer
                                                        Name: </label>
                                                    <p class="px-2" id="userName"> </p>
                                                </div>

                                                <div class="mb-2 d-flex">
                                                    <label for="email-field" class="form-label">Email: </label>
                                                    <p class="px-2" id="userEmail">s1@gmail.com</p>
                                                </div>

                                                <div class="mb-2 d-flex">
                                                    <label for="phone-field" class="form-label">Phone: </label>
                                                    <p class="px-2" id="phNumber"></p>
                                                </div>

                                                <div class="mb-2 d-flex">
                                                    <label for="phone-field" class="form-label">Whatapp: </label>
                                                    <p class="px-2" id="wpNumber"></p>
                                                </div>

                                                <div class="mb-2 d-flex">
                                                    <label for="phone-field" class="form-label">Country: </label>
                                                    <p class="px-2" id="userCountry"></p>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <label for="phone-field" class="form-label">State: </label>
                                                    <p class="px-2" id="userState"></p>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <label for="phone-field" class="form-label">City: </label>
                                                    <p class="px-2" id="userCity"></p>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <label for="phone-field" class="form-label">Pincode: </label>
                                                    <p class="px-2" id="userPcode"></p>
                                                </div>

                                                <div class="mb-2 d-flex">
                                                    <label for="date-field" class="form-label">Register
                                                        Date: </label>
                                                    <p class="px-2" id="regDt"></p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="button" class="btn btn-light"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            {{-- edit modal end --}}

                            <!-- Modal -->
                            <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close" id="btn-close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mt-2 text-center">
                                                <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                                    colors="primary:#f7b84b,secondary:#f06548"
                                                    style="width:100px;height:100px"></lord-icon>
                                                <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                                    <h4>Are you sure ?</h4>
                                                    <p class="text-muted mx-4 mb-0">Are you sure you want to
                                                        remove this record ?</p>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                                <button type="button" class="btn w-sm btn-light"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="button" class="btn w-sm btn-danger"
                                                    id="delete-record">Yes, Delete It!</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end modal -->
                        </div>
                    </div>

                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/libs/list.js/list.min.js') }}"></script>
    <script src="{{ asset('assets/libs/list.pagination.js/list.pagination.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/ecommerce-customer-list.init.js') }}"></script>
    <script>
        function viewData(e, user_id) {
            var showModal = new bootstrap.Modal(document.getElementById('showModal'), {
                keyboard: false
            });
            $('#id-field').val(user_id);
            // start ajax for update modal dynamic data
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var userId = user_id;
            console.log(userId);
            $.ajax({
                url: '{{ route('get_User_Reg_Data') }}',
                method: 'GET',
                data: {
                    id: userId,
                },
                success: function(response) {
                    console.log(response[0]);
                    $("#showModal #userName").text(response[0].user_fullname);
                    $("#showModal #userEmail").text(response[0].user_email);
                    $("#showModal #phNumber").text(response[0].user_pcountryCode + '-' + response[0]
                        .user_pnumber);
                    $("#showModal #wpNumber").text(response[0].user_wcountryCode + '-' + response[0]
                        .user_wnumber);

                    // $("#showModal #userCountry").text(response[0].user_country);
                    // $("#showModal #userState").text(response[0].user_state);
                    $("#showModal #userCity").text(response[0].user_city);
                    $("#showModal #userPcode").text(response[0].user_pincode);
                    var date = new Date(response[0].date);
                    var options = {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    };
                    var formattedDate = date.toLocaleDateString('en-GB', options).replace(/ /g, ' ');
                    $("#showModal #regDt").text(formattedDate);

                    // get country
                    $.ajax({
                        url: '/get-country',
                        method: 'GET',
                        data: {
                            code: response[0].user_country
                        },
                        success: function(stateResponse) {
                            // console.log(stateResponse[0]);
                            $("#showModal #userCountry").text(stateResponse[0].loc_name);
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                    // get state
                    $.ajax({
                        url: '/get-state',
                        method: 'GET',
                        data: {
                            code: response[0].user_state
                        },
                        success: function(stateResponse) {
                            console.log(stateResponse[0].loc_name);
                            $("#showModal #userState").text(stateResponse[0].loc_name);
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
            // end ajax for update modal dynamic data
            var showModal = new bootstrap.Modal(document.getElementById(
                'showModal'), {
                keyboard: false
            });
            showModal.show();
        }
    </script>
    <script>
        $(document).ready(function () {
            $('#searchFormSubmitBtn').on('click', function(e){
                e.preventDefault();
                if($('#searchValue').val().trim()== '' || ($('#searchValue').val().trim() == null)){
                    snackBar.show({
                        text: 'Please enter data to search',
                        pos: 'bottom-center',
                    });
                }else{
                    $('#searchCustomer').submit();
                }
            })
        });
    </script>
@endsection
