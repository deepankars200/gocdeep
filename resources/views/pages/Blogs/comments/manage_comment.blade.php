@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Comments</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Articles</a></li>
                                <li class="breadcrumb-item active">Manage Comments</li>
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
                                <h5 class="card-title mb-0 flex-grow-1">List Of Comments <span
                                        class="fs-14">({{ count($allCmt) }})</span></h5>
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
                                                placeholder="Search for comment...">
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
                                            <a class="btn btn-primary" href="{{ route('manage_comments') }}">Reset</a>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                            {{-- @isset($name)
                                <div class="mt-1">
                                    <span>searching for <span style="color: blue">"{{ $name }}"</span></span>
                                </div>
                            @endisset --}}
                        </div>
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                @php
                                    // dd($allCmt);
                                @endphp
                                @isset($allCmt)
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
                                                        style="width:180px;">Blog</th>
                                                    <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                        style="width:120px;">Comment</th>

                                                    {{-- Author start --}}
                                                    <th class="sort text-center" data-column-id="author"
                                                        data-sort="product_name" style="width:80px;">Author</th>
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
                                                @forelse ($allCmt as $item)
                                                    @php
                                                        // dd($item);
                                                        $blog = GetPubBlogData($item->blog_id);
                                                        // dd($blog);
                                                    @endphp
                                                    <tr>
                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                <div class="form-check checkbox-product-list">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $item->cmt_id }}" id="checkbox-1"> <label
                                                                        class="form-check-label" for="checkbox-1"></label>
                                                                </div>
                                                            </span>
                                                        </td>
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
                                                                                $blog_name = substr(
                                                                                    $blog->blog_name,
                                                                                    0,
                                                                                    40,
                                                                                );
                                                                                // dd($blog_name);
                                                                                $text = strip_tags($blog_name);
                                                                            @endphp
                                                                            {{ $text }}</h5>
                                                                        <div class="d-flex">
                                                                            <p class="text-muted mb-0"
                                                                                style="margin-right: 10px;">
                                                                                Desc:
                                                                                @php
                                                                                    $blog_desc = strip_tags(
                                                                                        $blog->blog_description,
                                                                                    );
                                                                                    $blog_desc = substr(
                                                                                        $blog_desc,
                                                                                        0,
                                                                                        30,
                                                                                    );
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
                                                        <td data-column-id="stock" class="gridjs-td text-center">
                                                            <p class="text-muted mb-0"><span
                                                                    class="fw-medium">{{ substr($item->cmt_msg, 0, 40) }}</span>
                                                            </p>
                                                        </td>
                                                        @php
                                                            $author_name = get_Author_name($item->u_id);
                                                            // dd($author_name);
                                                        @endphp
                                                        <td data-column-id="author" class="gridjs-td text-center">
                                                            <span class="fw-medium">{{ $author_name }}</span>
                                                        </td>
                                                        @php
                                                            $timeComponents = explode(':', $item->create_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $item->create_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <td data-column-id="published" class="gridjs-td text-center">
                                                            <span>{{ $dateWithoutTime }}
                                                                {{ $hour }}:{{ $minute }}</span>
                                                        </td>
                                                        <td data-column-id="action" class="gridjs-td">
                                                            <div class="d-flex justify-content-center">
                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                    <li data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                        data-bs-placement="top" title=""
                                                                        data-bs-original-title="Visibility">
                                                                        <div class="form-check form-switch" dir="ltr">
                                                                            <input type="checkbox"
                                                                                class="form-check-input customSwitchsizesm1"
                                                                                @if ($item->cmt_visibility == 'Show') checked @endif
                                                                                data-cmt-id="{{ $item->cmt_id }}">
                                                                        </div>
                                                                    </li>
                                                                    {{-- <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                        title="" data-bs-original-title="Remove">
                                                                        <a class="dropdown-item remove-list" href="#"
                                                                            data-id="1" data-bs-toggle="modal"
                                                                            onclick="deleteSingleCategory(event,'{{ $item->cmt_id }}')"
                                                                            style="margin: 0; padding: 0;">
                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                style="margin-right: 3vh"></i>
                                                                        </a>
                                                                    </li> --}}
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @endisset
                            </div>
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
            $('.customSwitchsizesm1').change(function() {
                console.log("clicked");
                var $this = $(this);
                var checked = $(this).prop('checked');
                var status = checked ? 'Show' : 'Hide';
                var cmtId = $(this).data('cmt-id');
                $.ajax({
                    url: '/admin/update-comment-visibilty',
                    method: 'POST',
                    data: {
                        id: cmtId,
                        status: status
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            new Notify({
                                status: 'success',
                                title: 'Comment Visibility Updated',
                                text: 'Comment Visibility has been Updated successfully',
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
                            setInterval(function() {
                                window.location.reload();
                            }, 2000);
                        }
                        // console.log(response);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });
        });
    </script>
@endsection
