@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Published Articles</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Article</a></li>
                                <li class="breadcrumb-item active">Published Articles</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- row start --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">List Of Published Article <span class="fs-14">(
                                        {{ count($upBlog) }} )
                                    </span></h5>
                                {{-- <div id="pub_count" data-pub-count="{{ $pub_count }}" hidden></div> --}}

                            </div>
                        </div>
                        @php
                            // dd($upBlog);
                        @endphp
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form action="#" method="POST" id="categoryFilter">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" name="blog_name" class="form-control search"
                                                value="{{ isset($name) && $name !== '' ? $name : '' }}"
                                                placeholder="Search for articles...">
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
                                                href="{{ route('manage_user_published_blogs') }}">Reset</a>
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
                                    // dd($upBlog);
                                @endphp
                                {{-- loop section start --}}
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
                                                    style="width:80px;">Status</th>

                                                {{-- Author start --}}
                                                <th class="sort text-center" data-column-id="author"
                                                    data-sort="product_name" style="width:80px;">Author</th>
                                                {{-- Author start --}}
                                                <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                    style="width:150px;">Category</th>
                                                <th class="sort text-center" data-column-id="published"
                                                    data-sort="published" style="width:120px;">
                                                    Published</th>
                                                <th class="sort text-center" data-column-id="update" data-sort="update"
                                                    style="width:120px;">Last
                                                    Update</th>
                                                <th class="sort text-center" data-column-id="review"
                                                    data-sort="review_status" style="width:80px;">Review Status</th>

                                                <th class="sort text-center" data-column-id="city" data-sort="city"
                                                    style="width:80px">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($upBlog as $blog)
                                                {{-- {{ $blog }} --}}
                                                @php
                                                    // dd($blog);
                                                @endphp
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
                                                                            $blog_name = substr(
                                                                                $blog->blog_name,
                                                                                0,
                                                                                50,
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
                                                        <span
                                                            class="badge {{ get_badge_color('Unpublished') }}">Unpublished</span>
                                                    </td>
                                                    {{-- status end --}}
                                                    {{-- author start --}}
                                                    @php
                                                        $author_name = get_Author_name($blog->blog_author_id);
                                                        // dd($author_name);
                                                    @endphp
                                                    <td data-column-id="author" class="gridjs-td text-center">
                                                        <span class="fw-medium">{{ $author_name }}</span>
                                                    </td>
                                                    {{-- author end --}}
                                                    {{-- category start --}}
                                                    <td data-column-id="orders" class="gridjs-td text-center">

                                                        @if ($blog->category_id != null && $blog->category_id != 0)
                                                            @php
                                                                $cat = get_blog_category_name1($blog->category_id);
                                                                $cat = $cat['category_name'];
                                                            @endphp
                                                        @else
                                                            @php
                                                                $cat = 'Not Applied';
                                                            @endphp
                                                        @endif

                                                        <span class="fw-medium">{{ $cat }}</span><br>
                                                    </td>
                                                    {{-- category end --}}
                                                    {{-- published start --}}
                                                    <td data-column-id="published" class="gridjs-td text-center">
                                                        <span>{{ $blog->blogs_publish_dt }}</span>
                                                    </td>
                                                    {{-- published end --}}
                                                    {{-- update start --}}
                                                    @php
                                                        $timeComponents = explode(':', $blog->blogs_update_time);
                                                        $hour = $timeComponents[0];
                                                        $minute = $timeComponents[1];
                                                        $ampm = substr($timeComponents[2], -2);
                                                        $dateWithoutTime = \DateTime::createFromFormat(
                                                            'Y-m-d',
                                                            $blog->blogs_update_date,
                                                        )->format('d M Y');
                                                    @endphp
                                                    <td data-column-id="update" class="gridjs-td text-center">
                                                        <span>{{ $dateWithoutTime }}
                                                            {{ $hour }}:{{ $minute }}
                                                            {{ $ampm }}</span>
                                                    </td>
                                                    {{-- update end --}}
                                                    {{-- reviewer name start --}}
                                                    <td data-column-id="review" class="gridjs-td text-center">
                                                        <span
                                                            class="badge {{ get_badge_color($blog->review) }}">{{ $blog->review }}</span>
                                                    </td>

                                                    {{-- reviewer name end --}}
                                                    <td data-column-id="action" class="gridjs-td">
                                                        <div class="d-flex justify-content-center">
                                                            <ul class="list-inline hstack gap-2 mb-0 ">
                                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Edit">
                                                                    <a
                                                                        href="{{ route('edit_blog', ['blog_id' => Crypt::encryptString($blog->blog_id), 'source' => 'userPreview_page']) }}"><button
                                                                            type="button" class="btn w-sm btn-danger"
                                                                            id="rjct_btn">Reject</button></a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a
                                                                        href="{{ route('edit_blog', ['blog_id' => Crypt::encryptString($blog->blog_id), 'source' => 'userPreview_page']) }}"><button
                                                                            type="button" class="btn w-sm btn-info"
                                                                            id="appv_btn">Approve</button></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                            @endforelse
                                        </tbody>
                                    </table>
                                    @if (count($upBlog) == 0)
                                        <div class="text-center mb-5">
                                            <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                style="width:50px;height:50px">
                                            </lord-icon>
                                            <h5 class="mt-2">No Published Blog Exists</h5>
                                            <p class="text-muted mb-0">We've looked up the database,
                                                We did not get any
                                                blog for you.</p>
                                        </div>
                                    @endif
                                    @if (!empty($upBlog))
                                        {{ $upBlog->onEachSide(0)->links() }}
                                    @endif
                                </div>
                                {{-- loop section end --}}
                            </div>
                        </div>
                    </div>
                    {{-- row end --}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
@endsection
