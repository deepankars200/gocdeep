@extends('master-layout')
@section('page-content')
    <!-- Plugins css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">

    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit Article</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Article</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Articles</a></li>
                                <li class="breadcrumb-item active">Edit Article</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <form action="#" method="POST" id="updateBlogForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_blog_id" value="{{ Crypt::encryptString($blog->blog_id) }}">
                <input type="hidden" class="form-control d-none" name="today_date" id="today_date"
                    value="{{ now_date_and_time() }}">
                <input type="hidden" class="form-control text-capitalize" value="{{ isset($source) ? $source : null }}"
                    name="source_name" placeholder="Source name">
                @php

                    // dd($blog);
                @endphp
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Article Title <span class="text-danger">*</span></label>
                                    {{-- <div class="snow-editor" id="blog_name" style="height: 100px;">
                                    </div> --}}
                                    {{-- <input type="hidden" class="form-control text-capitalize" id="current_blog_name"
                                        value="" name="blog_name" placeholder="Enter blog title"> --}}
                                    <input type="text" class="form-control text-capitalize" id="current_blog_name"
                                        value="{!! strip_tags($blog->blog_name) !!}" name="blog_name" placeholder="Enter article title"
                                        maxlength="60">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">Article Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="blog_slug"
                                            name="blog_slug" value="{{ $blog->blog_slug }}" aria-describedby="basic-addon3">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label>Article Content <span class="text-danger">*</span></label>

                                    <div class="snow-editor" id="blog_description" style="height: 400px;">

                                    </div>
                                    <input type="hidden" name="blog_description" id="current_blog">
                                </div>
                                <div>

                                    <label for="basic-url" class="form-label">Article Boiler Text </label>
                                    <div class="input-group">
                                        <textarea name="boiler_text" id="" cols="127%" rows="3" class="form-control" minlength="100"
                                            maxlength="200">{{ $blog->blog_boiler_text }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Article Image</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14 mb-1">Article Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted">Include a Article image.(recommended size 865*865 px)</p>
                                        </div>

                                        <div class="me-4">
                                            <a class="mouseover-thumbnail-holder c-pointer">
                                                <div class="avatar-xxs rounded">
                                                    <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $blog->blog_thumbnail }}"
                                                        alt="" class="rounded avatar-sm">
                                                    <img class="large-thumbnail-style"
                                                        src="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}"
                                                        alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" class="filepond filepond-input-multiple" name="blog_image"
                                        id="blog_image" data-allow-reorder="true" data-max-file-size="20MB"
                                        data-max-files="1">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Alternative
                                                Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter image Alterenative Name"
                                                value="{{ $blog->thumbnail_alt_name }}" id="alt_name" name="alt_name">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label for="choices-publish-visibility-input" class="form-label">
                                                Author <span class="text-danger">*</span></label>
                                            @if (isset($source) && $source == 'userPreview_page')
                                                <select class="form-select js-example-templating" id="author"
                                                    name="author_id" disabled>
                                                    @php
                                                        $author_name = get_Author_name($blog->blog_author_id);
                                                    @endphp
                                                    <option value="{{ $blog->blog_author_id }}" selected>
                                                        {{ $author_name }}</option>
                                                </select>
                                                <input type="hidden" name="author_id"
                                                    value="{{ $blog->blog_author_id }}">
                                            @else
                                                <select class="form-select js-example-templating" id="author"
                                                    name="author_id">
                                                    @php
                                                        $all_Author = get_all_AuthorEdit();
                                                        // dd($blog->author_id);
                                                    @endphp
                                                    @forelse ($all_Author as $author_list)
                                                        <option value="{{ $author_list->u_id }}"
                                                            {{ $blog->blog_author_id == $author_list->u_id ? 'selected' : '' }}>
                                                            {{ $author_list->name }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Image Source </label>
                                            <input type="text" class="form-control" placeholder="Enter image source"
                                                value="{{ $blog->image_source }}" id="img_source" name="img_source">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--  --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add Article Details </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">
                                                        Interest<span class="text-danger">*</span></label>
                                                    <select class="form-select js-example-templating" id="interest_id"
                                                        name="interest_id[]" multiple>
                                                        @php
                                                            $get_all_publish_interest = get_all_publish_interest();
                                                        @endphp
                                                        @forelse ($get_all_publish_interest as $interest)
                                                            <option value="{{ $interest->interest_id }}"
                                                                {{ in_array($interest->interest_id, explode(',', $blog->interest_id)) ? 'selected' : '' }}
                                                                data-image="{{ asset('assets/interest_image_thumbnails') . '/' . $interest->interest_thumbnail }}">
                                                                {{ $interest->interest_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">
                                                        Category</label>

                                                    @php
                                                        $get_all_category = get_all_blog_category();
                                                    @endphp
                                                    <select class="form-select" id="parent_category_id"
                                                        name="category_id" data-choices data-choices-search-false>
                                                        <option value="0" selected>Select Category</option>
                                                        @forelse ($get_all_category as $category_list)
                                                            <option value="{{ $category_list->category_id }}"
                                                                {{ $blog->category_id == $category_list->category_id ? 'selected' : '' }}
                                                                data-image="{{ asset('assets/blog_image_thumbnails') . '/' . $blog->blog_thumbnail }}">
                                                                {{ $category_list->category_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-6" hidden>
                                        <div>
                                            <label for="choices-publish-visibility-input" class="form-label">Status
                                                <span class="text-danger">*</span></label>
                                            <select class="form-select" id="category_visibility"
                                                name="category_visibility" data-choices data-choices-search-false>
                                                <option value="publish"
                                                    {{ $blog->blog_status == 'publish' ? 'selected' : '' }}>Publish
                                                </option>
                                                <option value="pending"
                                                    {{ $blog->blog_status == 'pending' ? 'selected' : '' }}>Pending
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Allow
                                                        Comments
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="allow_comments" name="allow_comments"
                                                        data-choices data-choices-search-false>
                                                        <option value="Yes"
                                                            {{ $blog->blog_allow_comments == 'Yes' ? 'selected' : '' }}>Yes
                                                        </option>
                                                        <option value="No"
                                                            {{ $blog->blog_allow_comments == 'No' ? 'selected' : '' }}>No
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Approve
                                                        Comments
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="approve_comments"
                                                        name="approve_comments" data-choices data-choices-search-false>
                                                        <option value="Yes"
                                                            {{ $blog->blog_approve_comments == 'Yes' ? 'selected' : '' }}>
                                                            Yes</option>
                                                        <option value="No"
                                                            {{ $blog->blog_approve_comments == 'No' ? 'selected' : '' }}>No
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--  --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Additional Data</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Tag <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control js-example-basic-multiple1" name="tags"
                                                id="tags" placeholder="Enter tags" multiple type="text">
                                                @if ($blog->tags)
                                                    @foreach (explode(',', $blog->tags) as $tags)
                                                        <option value="{{ $tags }}" selected>{{ $tags }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4" hidden>
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Header
                                                        position
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="header" name="header"
                                                        data-choices data-choices-search-false>
                                                        <option value="0"
                                                            {{ $blog->header == '0' ? 'selected' : '' }}>No
                                                        </option>
                                                        <option value="1"
                                                            {{ $blog->header == '1' ? 'selected' : '' }}>1
                                                        </option>
                                                        <option value="2"
                                                            {{ $blog->header == '2' ? 'selected' : '' }}>2
                                                        </option>
                                                        <option value="3"
                                                            {{ $blog->header == '3' ? 'selected' : '' }}>3
                                                        </option>
                                                        <option value="4"
                                                            {{ $blog->header == '4' ? 'selected' : '' }}>4
                                                        </option>
                                                        <option value="5"
                                                            {{ $blog->header == '5' ? 'selected' : '' }}>5
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4" hidden>
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">feature
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="feature" name="feature"
                                                        data-choices data-choices-search-false>
                                                        <option value="0"
                                                            {{ $blog->feature == '0' ? 'selected' : '' }}>No
                                                        </option>
                                                        <option value="1"
                                                            {{ $blog->feature == '1' ? 'selected' : '' }}>Yes
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">Top Read
                                                        <span class="text-danger">*</span></label>

                                                    <select class="form-select" id="top_read" name="top_read"
                                                        data-choices data-choices-search-false>

                                                        <option value="No"
                                                            {{ $blog->blogs_top_read == 'No' ? 'selected' : '' }}>No
                                                        </option>
                                                        <option value="Yes"
                                                            {{ $blog->blogs_top_read == 'Yes' ? 'selected' : '' }}>Yes
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="choices-publish-status-input" class="form-label">
                                                        Endrosement</label>
        
                                                    @php
                                                        $get_all_endros_category = get_all_endros_category();
                                                        // dd($get_all_endros_category);
                                                    @endphp
                                                        <select class="form-select js-example-templating" id="endros_category"
                                                        name="endros_category[]" multiple>
                                                        @forelse ($get_all_endros_category as $category_list)
                                                            <option value="{{ $category_list->pb_category }}" 
                                                                {{ in_array($category_list->pb_category, explode(',', $blog->endrosment_by)) ? 'selected' : '' }}
                                                                data-id="{{ $category_list->pb_cat_id }}">
                                                                {{ $category_list->pb_category }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
        
                                            </div>
                                        </div>
                                    </div>
                                    {{-- header --}}
                                    {{-- feature --}}
                                </div>
                            </div>
                        </div>
                        {{-- date time start --}}
                        <div class="card" hidden>
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="blog_publish_date" name="blog_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none" id="parent_date_picker"
                                                value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- date time end --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><label>Reference Content <span
                                            class="text-danger">*</span></label> </h5>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="snow-editor" id="reference_description" style="height: 400px;">

                                        </div>
                                        <input type="hidden" name="reference_description" id="current_reference">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Meta Data</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Page
                                                title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter meta title" value="{{ $blog->blog_meta_title }}"
                                                id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags" type="text">
                                                @if ($blog->blog_meta_keywords)
                                                    @foreach (explode(',', $blog->blog_meta_keywords) as $keyword)
                                                        <option value="{{ $keyword }}" selected>{{ $keyword }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <div>
                                    <label class="form-label" for="meta-description-input">Meta
                                        Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" required
                                        placeholder="Enter meta description" rows="3">{{ $blog->blog_meta_description }}</textarea>
                                </div>
                            </div>
                            <!-- end card body -->
                            <div class="card text-center">
                                <div class="mt-4 mb-4">
                                    {{-- <button type="reset"
                            class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    @php
                                        // dd($source);
                                    @endphp
                                    @if ($source == 'review_page')
                                        <a class="btn btn-outline-danger waves-effect waves-light"
                                            href="{{ route('manage_review_blogs') }}">Cancel</a>
                                    @elseif($source == 'userPreview_page')
                                        <a class="btn btn-outline-danger waves-effect waves-light"
                                            href="{{ route('manage_user_published_blogs') }}">Cancel</a>
                                    @else
                                        <a class="btn btn-outline-danger waves-effect waves-light"
                                            href="{{ route('manage_blogs') }}">Cancel</a>
                                    @endif

                                    @if ($blog->blog_status == 'draft' || $blog->blog_status == 'scheduled')
                                        <button type="submit" class="btn btn-info w-lg" id="create_drf_blog">Update as
                                            Draft</button>
                                    @endif
                                    @if (isset($source) && ($source == 'userPreview_page' || $source == 'review_page'))
                                        <button type="button" class="btn w-sm btn-danger mx-2"
                                            id="update_reject_blog">Reject</button>
                                    @endif
                                    <button type="button" class="btn btn-info w-lg me-3"
                                        onclick="openFullPreview(event)" id="preview_blogs">Preview & Proceed
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Category Definition:</b><br>
                            Begin by clearly defining the proposed category. Specify the types of products that should fall
                            under this category, ensuring clarity and consistency. This step is crucial for maintaining a
                            well-organized and user-friendly platform.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Categorization:</b><br>
                            Please review your current product listings and identify those that belong to the newly proposed
                            category. Ensure that each product is appropriately tagged and categorized. If any new products
                            are being added to accommodate the category, provide detailed information, including product
                            names, descriptions, prices, and images.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Consider the specific attributes and filters that will enhance the search and browsing
                            experience for customers within the new category. This could include size, color, brand, or any
                            other relevant specifications. Providing this information ensures that customers can easily find
                            and compare products within the category.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Before the category goes live, we encourage you to thoroughly test the functionality and
                            appearance of your products within the new category. Additionally, feel free to provide any
                            feedback or suggestions based on your experience. Your insights are valuable in ensuring a
                            smooth and successful integration.
                        </p>

                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- prv modal start --}}
    <div class="modal fade" id="previewProductModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header justify-content-end">
                    <button type="button" class="btn w-sm btn-info mx-2" id="downloadPreview">Download</button>
                    {{-- <i class="fa-light fa-download btn btn-light" id="downloadPreview"></i> --}}
                    @php
                        // $tDate = today_date();
                        $timeComponents = explode(':', today_time());
                        $hour = $timeComponents[0];
                        $minute = $timeComponents[1];
                        $ampm = substr($timeComponents[2], -2);
                        $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', today_date())->format('d M Y');
                        $today_dt = $today_dt = $dateWithoutTime . ' ' . $hour . ':' . $minute;
                        // dd($today_dt);
                    @endphp
                    @if ($blog->blog_status == 'draft' || $blog->blogs_publish_dt > $today_dt || $blog->blogs_publish_dt == null)
                        <button type="button" class="btn w-sm btn-info mx-2" onclick="schDateTime(event)">Update &
                            Scheduled</button>
                    @else
                    @endif
                    @if (isset($source) && ($source == 'userPreview_page' || $source == 'review_page'))
                        <button type="button" class="btn w-sm btn-info mx-2" id="update_approve_blogs">Approve &
                            Publish</button>
                    @else
                        <button type="button" class="btn w-sm btn-info mx-2" id="create_publish_blogs">Update &
                            Publish</button>
                    @endif
                    <i class="ri-pencil-fill align-bottom btn btn-light" id="firstModelcancel(event)"
                        data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body" id="previewProduct">
                </div>
            </div>
        </div>
    </div>
    {{-- prv modal end --}}
    {{-- sch date modal start --}}
    <div class="modal fade" id="SchDateModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                {{-- <div class="justify-content-center">Add Date & Time </div> --}}
                <div class="modal-header justify-content-end">
                    <i class="ri-pencil-fill align-bottom btn btn-light" onclick="sndModal(event)"></i>
                </div>
                <div class="modal-body">
                    <label class="form-label px-2">Add Date & Time </label>
                    {{-- <input type="text" id="blog_publish_date" name="blog_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($blog->blogs_publish_dt ? $blog->blogs_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time> --}}
                    <input type="text" id="product_publish_date" name="blog_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($blog->blogs_publish_dt ? $blog->blogs_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="create_sch_blog">Update</button>
                </div>
            </div>
        </div>
    </div>
    {{-- sch date modal end --}}
    @if ($blog->blog_thumbnail != '')
        <input type="hidden" name="checkfile" id="checkfile" value="Yes">
    @else
        <input type="hidden" name="checkfile" id="checkfile" value="No">
    @endif
@endsection
@section('script')
    <!-- quill js -->
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <!-- filepond js -->
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
    <script>
        $(document).on('keyup', '#current_blog_name', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text
                    .replace(/\/{2,}/g, '&') 
                    .replace(/\//g, '-') 
                    .replace(/\s+/g, '-') 
                    .toLowerCase();
            };
            if ($('#current_blog_name').val !== '') {
                $('#blog_name').val(makeEachLetterOfWordCapitalize($(this).val()));
                $('#blog_slug').val(makeSlug($(this).val()));
                console.log("updating");
            }
        });
        $(document).ready(function() {

            $('#blog_publish_date').flatpickr({
                minDate: "today",
                enableTime: false,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });

            $('#product_publish_date').flatpickr({
                minDate: "today",
                enableTime: true,
                dateFormat: "d M Y H:i",
                // defaultDate: '{{ today_date() }}' + " " + '{{ today_time_short() }}'
            });
        });
    </script>
    <script>
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        const toolbarOptions1 = [
            [{
                'size': ['small', false, 'large', 'huge']
            }],

            ['bold', 'italic', 'underline'],

        ];
        const toolbarOptions = [
            [{
                'size': ['small', false, 'large', 'huge']
            }],
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }],
            ['bold', 'italic', 'underline'],
            ['link', 'image'],
            [{
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }],
        ];
        var quill = new Quill('#blog_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Blog Content Mention a concise summary of the Blog.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#current_blog').val(justHtml);
        });
        quill.root.innerHTML = `{!! $blog->blog_description !!}`;
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/blogs/");
        });

        var quill1 = new Quill('#reference_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Reference Content Mention a concise summary of the article.',
        });
        quill1.on('text-change', function(delta, source) {
            var justHtml = quill1.root.innerHTML;
            $('#current_reference').val(justHtml);
        });
        quill1.root.innerHTML = `{!! $blog->blog_reference_description !!}`;
    </script>
    <script>
        FilePond.registerPlugin(

            // encodes the file as base64 data
            FilePondPluginFileEncode,

            // validates the size of the file
            FilePondPluginFileValidateSize,

            FilePondPluginFileValidateType,

            // corrects mobile image orientation
            FilePondPluginImageExifOrientation,

            // previews dropped images
            FilePondPluginImagePreview
        );
        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['image/*'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
            onaddfile: (error, file) => {
                $('#checkfile').val("Yes");
            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
            }
        });
    </script>
    <script>
        function checkImage() {
            var imageName = "";
            $('#blog_image').on('FilePond:addfile', function(e) {
                var imageUrl = e.detail.file.getFileEncodeDataURL();
                imageName = $(e.detail.file.HTMLElement).find('legend').text().trim();
                console.log(imageName);
                if (imageName === "") {
                    Snackbar.show({
                        text: 'Please upload an image To Continue',
                        pos: 'bottom-center'
                    });
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {

            function stripTags(input) {
                return input.replace(/<\/?[^>]+(>|$)/g, "");
            }

            $('#create_publish_blogs').click(function(e) {
                e.preventDefault();
                if ($('#current_blog_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog_name').focus();
                } else if ($('#blog_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_slug').focus();
                } else if (stripTags($('#current_blog').val()) == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Blog Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_image').focus();
                } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                    Snackbar.show({
                        text: 'Please Enter Blog Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#parent_category_id').focus();
                } else if ($('#category_visibility').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Status To Continue',
                        pos: 'bottom-center'
                    });
                    $('#category_visibility').focus();
                } else if ($('#tags').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Tag To Continue',
                        pos: 'bottom-center'
                    });
                    $('#tags').focus();
                } else if ($('#blog_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Category Publish Date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_publish_date').focus();
                } else if ($('#page_title').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Page Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#page_title').focus();
                } else if ($('#meta_keywords').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Meta Keyword To Continue',
                        pos: 'bottom-center'
                    });
                    $('#meta_keywords').focus();
                } else if ($('#meta_description').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Meta Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#meta_description').focus();
                } else {
                    // $('#blog_image').val();
                    // console.log($('#blog_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    // $(this).parents('form').submit();
                    var formData = new FormData($('#updateBlogForm')[0]);
                    formData.append('category_visibility', 'publish');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_blog_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-blogs?success=modified"
                            } else if (response.status == 201) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-review-blogs?success=modified"
                            } else if (response.status == 202) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-user-published-blogs?success=modified"
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            function stripTags(input) {
                return input.replace(/<\/?[^>]+(>|$)/g, "");
            }
            $('#create_sch_blog').click(function(e) {
                e.preventDefault();
                var blogPublishDate = $('#SchDateModal #product_publish_date').val();
                $('#blog_publish_date').val(blogPublishDate);
                if ($('#current_blog_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog_name').focus();
                } else if ($('#blog_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_slug').focus();
                } else if (stripTags($('#current_blog').val()) == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog').focus();
                } else if ($('#checkfile').val() == "No") {
                    Snackbar.show({
                        text: 'Please Enter Blog Image To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_image').focus();
                } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                    Snackbar.show({
                        text: 'Please Enter Blog Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#parent_category_id').focus();
                } else if ($('#category_visibility').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Status To Continue',
                        pos: 'bottom-center'
                    });
                    $('#category_visibility').focus();
                } else if ($('#tags').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Tag To Continue',
                        pos: 'bottom-center'
                    });
                    $('#tags').focus();
                } else if ($('#blog_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Category Publish Date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_publish_date').focus();
                } else if ($('#page_title').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Page Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#page_title').focus();
                } else if ($('#meta_keywords').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Meta Keyword To Continue',
                        pos: 'bottom-center'
                    });
                    $('#meta_keywords').focus();
                } else if ($('#meta_description').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Meta Description To Continue',
                        pos: 'bottom-center'
                    });
                    $('#meta_description').focus();
                }  else if ($('#product_publish_date').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Scheduled date To Continue',
                        pos: 'bottom-center'
                    });
                    $('#product_publish_date').focus();
                } else {
                    // $('#blog_image').val();
                    // console.log($('#blog_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    // $(this).parents('form').submit();
                    var formData = new FormData($('#updateBlogForm')[0]);
                    formData.append('category_visibility', 'scheduled');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_blog_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-blogs?success=modified"
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#create_drf_blog').click(function(e) {
                e.preventDefault();
                if ($('#current_blog_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_blog_name').focus();
                } else if ($('#blog_slug').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Blog Slug To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blog_slug').focus();
                } else {
                    // $('#blog_image').val();
                    // console.log($('#blog_image').get(0).files);
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    // $(this).parents('form').submit();
                    var formData = new FormData($('#updateBlogForm')[0]);
                    formData.append('category_visibility', 'draft');
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_blog_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/admin/manage-blogs?success=modified"
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $('.js-example-templating').select2({
            templateResult: formatState,
            templateSelection: formatState
        });

        function formatState(opt) {
            if (!opt.id) {
                return opt.text;
            }

            var optimage = $(opt.element).attr('data-image');
            // console.log(optimage);
            if (!optimage) {
                return opt.text;
            } else {
                var img = $("<img width='16px'>");
                img.attr("src", optimage);
                var $opt = $('<span>' + img.prop('outerHTML') + opt.text + '</span>');
                return $opt;
            }
        };
    </script>
    <script>
        $('.js-example-basic-multiple').select2();
    </script>
    <script>
        function schDateTime(e) {
            var myModalEl = document.getElementById('previewProductModal')
            var modal = bootstrap.Modal.getInstance(myModalEl)
            modal.hide();
            var dtPreview = new bootstrap.Modal(document.getElementById('SchDateModal'), {
                keyboard: false
            });
            dtPreview.show();
        }

        function sndModal(e) {
            e.preventDefault();
            var dtModal = document.getElementById('SchDateModal');
            var dtPreview = new bootstrap.Modal(dtModal, {
                keyboard: false
            });
            $(dtModal).removeClass('show').removeAttr('style');
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            $(previewProductModal).addClass('show');
            // previewProductModal.toggle();
        }
        $('#SchDateModal').on('hidden.bs.modal', function(e) {
            e.preventDefault();
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            previewProduct.show();
        });

        function openFullPreview(e) {
            var previewProduct = new bootstrap.Modal(document.getElementById('previewProductModal'), {
                keyboard: false,

            });
            previewProduct.show();
        }

        function firstModelcancel(e) {
            e.preventDefault();
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            // previewProduct.toggle();
            if ($(previewProductModal).hasClass('show')) {
                $(previewProductModal).removeClass('show');
            }
            // previewProduct.dispose();
            // $('.modal-backdrop-show').css('opacity', '0');
        }
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_reject_blog', function(e) {
            function stripTags(input) {
                return input.replace(/<\/?[^>]+(>|$)/g, "");
            }
            e.preventDefault();
            if ($('#current_blog_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_blog_name').focus();
            } else if ($('#blog_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#blog_slug').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#updateBlogForm')[0]);
                formData.append('review_status', 'Rejected');
                $.ajax({
                    type: "post",
                    url: "{{ route('update_blog_status') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-blogs?success=modified"
                        } else if (response.status == 201) {
                            window.location.href = window.location.origin +
                                "/admin/manage-review-blogs?success=modified"
                        } else if (response.status == 202) {
                            window.location.href = window.location.origin +
                                "/admin/manage-user-published-blogs?success=modified"
                        }
                    }
                });
            }
        });
        $(document).on('click', '#update_approve_blogs', function(e) {
            e.preventDefault();

            function stripTags(input) {
                return input.replace(/<\/?[^>]+(>|$)/g, "");
            }
            if ($('#current_blog_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_blog_name').focus();
            } else if ($('#blog_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#blog_slug').focus();
            } else if (stripTags($('#current_blog').val()) == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Description To Continue',
                    pos: 'bottom-center'
                });
                $('#current_blog').focus();
            } else if ($('#checkfile').val() == "No") {
                Snackbar.show({
                    text: 'Please Enter Blog Image To Continue',
                    pos: 'bottom-center'
                });
                $('#blog_image').focus();
            } else if ($('#parent_category_id').val() == "" || $('#parent_category_id').val() == 0) {
                Snackbar.show({
                    text: 'Please Enter Blog Category To Continue',
                    pos: 'bottom-center'
                });
                $('#parent_category_id').focus();
            } else if ($('#category_visibility').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Status To Continue',
                    pos: 'bottom-center'
                });
                $('#category_visibility').focus();
            } else if ($('#tags').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Tag To Continue',
                    pos: 'bottom-center'
                });
                $('#tags').focus();
            } else if ($('#blog_publish_date').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Category Publish Date To Continue',
                    pos: 'bottom-center'
                });
                $('#blog_publish_date').focus();
            } else if (stripTags($('#current_reference').val()) == "") {
                Snackbar.show({
                    text: 'Please Enter Blog Reference To Continue',
                    pos: 'bottom-center'
                });
                $('#current_reference').focus();
            } else if ($('#page_title').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Page Title To Continue',
                    pos: 'bottom-center'
                });
                $('#page_title').focus();
            } else if ($('#meta_keywords').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Keyword To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_keywords').focus();
            } else if ($('#meta_description').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Description To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#updateBlogForm')[0]);
                formData.append('review_status', 'Approved');
                $.ajax({
                    type: "post",
                    url: "{{ route('update_blog_status') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-blogs?success=modified"
                        } else if (response.status == 201) {
                            window.location.href = window.location.origin +
                                "/admin/manage-review-blogs?success=modified"
                        } else if (response.status == 202) {
                            window.location.href = window.location.origin +
                                "/admin/manage-user-published-blogs?success=modified"
                        }
                    }
                });
            }
        });
    </script>
@endsection
