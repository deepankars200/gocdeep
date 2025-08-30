@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Interest</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Blogs</a></li>
                                <li class="breadcrumb-item active">Manage Interest</li>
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

                                <h5 class="card-title mb-0 flex-grow-1">List Interest <span
                                        class="fs-14">({{ count($allInt) }})</span></h5>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('add_interest') }}">
                                        <button type="button" class="btn btn-success add-btn" id="create-btn"><i
                                                class="ri-add-line align-bottom me-1"></i> Create Interest</button></a>

                                    {{-- <button class="btn btn-soft-danger" onClick="deleteMultipleCategory(event)"><i
                                            class="ri-delete-bin-2-line"></i></button> --}}
                                </div>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="interestFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="interest_name" class="form-control search"
                                                value="" placeholder="Search for interest...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_interest') }}">Reset</a>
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
                                            <th class="sort" data-sort="customer_name">Interest</th>
                                            <th class="sort text-center" data-sort="product_name">Total Blogs</th>
                                            <th class="sort text-center" data-sort="amount">Status</th>
                                            <th class="sort text-center" data-sort="city">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // dd($allInt);
                                        @endphp
                                        {{-- {{ var_dump($get_category) }} --}}
                                        @forelse ($allInt as $data)
                                            @php
                                                $checkInterestHasProduct = checkInterestHasProduct($data->interest_id);
                                                // dd($checkInterestHasProduct);
                                            @endphp
                                            <tr>
                                                <th scope="row">
                                                    <div class="form-check">
                                                        <input class="form-check-input"
                                                            {{ $checkInterestHasProduct == 0 ? '' : 'disabled' }}
                                                            type="checkbox" name="checkAll"
                                                            value="{{ $data->interest_id }}">
                                                    </div>
                                                </th>
                                                <td class="c-pointer"
                                                    onclick="quick_view(event,'{{ Crypt::encryptString($data->interest_id) }}')">
                                                    <div class="d-flex align-items-center">
                                                        <div
                                                            class="avatar-sm bg-light rounded p-1 me-2 d-flex align-items-center">
                                                            <img src="{{ asset('assets/interest_image_thumbnails') }}/{{ $data->interest_thumbnail }}"
                                                                alt="" class="img-fluid d-block">
                                                        </div>
                                                        <div>
                                                            <h5 class="fs-14 my-1">{{ $data->interest_name }}
                                                                @if ($data->interest_parant_id != 0)
                                                                    @php
                                                                        $get_interest_name = get_interest_name(
                                                                            $data->interest_parant_id,
                                                                        );
                                                                    @endphp
                                                                    <span
                                                                        class="badge rounded-pill badge-soft-info ms-2">{{ $get_interest_name }}</span>
                                                                @endif
                                                            </h5>
                                                            <span
                                                                class="text-muted">{{ strip_tags(substr($data->interest_description, 0, 100)) }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <h5 class="fs-14 my-1 fw-normal"><a
                                                            href="#">{{ $checkInterestHasProduct }}</a></h5>
                                                </td>
                                                <td class="text-center">
                                                    <span
                                                        class="badge {{ get_badge_color($data->interest_status) }}">{{ $data->interest_status }}</span>
                                                </td>

                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center">

                                                        <ul class="list-inline hstack gap-2 mb-0">
                                                            <li class="list-inline-item c-pointer" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="" data-bs-original-title="View">
                                                                <i class="ri-eye-fill fs-16"
                                                                    onclick="quick_view(event,'{{ Crypt::encryptString($data->interest_id) }}')"></i>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="" data-bs-original-title="Edit">
                                                                <a href="{{ route('edit_interest',['interest_id'=> Crypt::encryptString($data->interest_id)]) }}"
                                                                    class="text-primary d-inline-block edit-item-btn">
                                                                    <i class="ri-pencil-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            @if ($checkInterestHasProduct == 0)
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a class="text-danger d-inline-block remove-item-btn"
                                                                        onclick="deleteSingleCategory(event,'{{ $data->interest_id }}')">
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
                                @if (count($allInt) == 0)
                                    <div class="text-center mb-5">
                                        <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                            trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                            style="width:50px;height:50px">
                                        </lord-icon>
                                        <h5 class="mt-2">No Intrest Exists</h5>
                                        <p class="text-muted mb-0">We've looked up the database,
                                            We did not get any interest
                                            for you.</p>
                                    </div>
                                @endif
                            </div>
                            {{ $allInt->onEachSide(0)->links() }}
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
                        <h4>You are about to delete a interest ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your interest will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_interest_post') }}" method="POST" id="deleteCategory1">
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
    <!--end modal -->
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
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
                    title: 'Interest Added',
                    text: 'Interest has been added successfully',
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
                    title: 'Interest Modified',
                    text: 'Interest has been modified successfully',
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
                    title: 'Interest Deleted',
                    text: ' Interest has been deleted successfully',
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
                    title: 'Interest Deleted',
                    text: 'Interest has been partial deleted successfully',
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
            @elseif (request()->success == 'partial')

                new Notify({
                    status: 'error',
                    title: 'Interest Not Deleted',
                    text: 'Interest Deletion not successfull as this category has multiple child categories',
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
