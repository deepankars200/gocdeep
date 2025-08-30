@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">HealthCare Records
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('user_dashboard') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">HealthCare Records
                    </a>

                </div>
            </div>
        </div>

        <div class="card-body ps-0 pe-0">
            <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
                <li class="nav-item  " role="presentation">
                    <a class="nav-link active" id="HealthRecord-Uploads" data-bs-toggle="tab" href="#Uploads" role="tab"
                        aria-controls="Uploads" aria-selected="true">Uploads</a>
                </li>
                <li class="nav-item  " role="presentation">
                    <a class="nav-link" id="System-Generated" data-bs-toggle="tab" href="#SystemGenerated" role="tab"
                        aria-controls="SystemGenerated" aria-selected="false" tabindex="-1">System Generated </a>
                </li>
            </ul>
        </div>
        <div class="col-md-12">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="Uploads" role="tabpanel" aria-labelledby="myreview-tab">
                    <div class="row">
                        <div class="col-lg-12 px-0">
                            <div
                                class="card-body ongoing-cards d-flex flex-wrap justify-content-between gap-2 ps-0 pe-0 mb-3">
                                <a href="{{ route('health_care_records', ['filter' => 'self']) }}"
                                    class="d-flex ongoing-card record-for-filter pink w-310 {{ request('filter', 'self') == 'self' ? 'active' : '' }}">
                                    <div class="image-box">
                                        <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                                    </div>
                                    <div class="text-content">
                                        <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                                        <span class="mb-0  common-pills2 w-auto">Self</span>
                                    </div>
                                </a>
                                @foreach ($dependants as $key => $dependant)
                                    <a href="{{ route('health_care_records', ['filter' => 'Dependant' . $key + 1]) }}"
                                        class="d-flex ongoing-card record-for-filter pink w-310 {{ request('filter', 'self') == 'Dependant' . $key + 1 ? 'active' : '' }}">
                                        <div class="image-box">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                        </div>
                                        <div class="text-content">
                                            <h5 class="mb-1 ">{{ $dependant->dependant_name }}</h5>
                                            <span class="mb-0  common-pills2 w-auto">Dependant{{ $key + 1 }}</span>
                                        </div>
                                    </a>
                                @endforeach
                                <a href="{{ route('health_care_records', ['filter' => 'collaborated']) }}"
                                    class="d-flex ongoing-card record-for-filter pink w-310 {{ request('filter', 'self') == 'collaborated' ? 'active' : '' }}">
                                    <div class="image-box">
                                        <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-content">
                                        <h5 class="mb-1 ">Collaborated</h5>
                                        {{-- <span class="mb-0  common-pills2 w-auto">Dependant3</span>
                                        <p class="fs-13 mb-0">On-Goings <span>(20)</span></p>
                                        <p class="fs-13 mb-0">Past <span>(20)</span></p> --}}
                                    </div>
                                </a>

                            </div>

                        </div>
                    </div>
                    <div
                        class="Publish-your-article db-box-card-shadow d-flex justify-content-between align-items-center p-3 mb-3 mt-1 bg-light-blue">
                        <div class="publish-article">
                            <h3 class="">Upload All Health Records</h3>
                            <p class=" w-500">Share your Insights and Contribute while building your Personal
                                Brand and Thought Leadership.</p>
                        </div>
                        <p class="default-btn mb-1 text-center  m-0  w-250p he-50" data-bs-toggle="modal"
                            data-bs-target="#addRecord">+ Add Record</p>

                    </div>
                    <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                        <div class="left-heading d-flex align-items-center gap-2">
                            <div class="dropdown dropdown-checkbox2  w-200" data-control="checkbox-dropdown">
                                <label class="dropdown-label  height-30 py-2 border-2p text-dark fs-14 rounded">Select
                                    Source</label>

                                <div class="dropdown-list">
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="neuro-diverse-indivisuals" />
                                        Self
                                    </label>
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                        Collaborated
                                    </label>
                                </div>
                            </div>
                            <div class="dropdown dropdown-checkbox2  w-200" data-control="checkbox-dropdown">
                                <label class="dropdown-label  height-30 py-2 border-2p text-dark fs-14 rounded">Select
                                    Type</label>

                                <div class="dropdown-list">
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="open-for-all"
                                            id="open-for-all" />
                                        Select All
                                    </label>
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="neuro-diverse-indivisuals" />
                                        Medical Reports
                                    </label>
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                        Prescriptions
                                    </label>
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                        Therapy & Rehab
                                    </label>
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                        Diagnosis & Evaluations
                                    </label>
                                    <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                        Insurance & Bills
                                    </label>



                                    {{-- <label class="dropdown-option">
                                        <input type="checkbox" name="dropdown-group" value="open-for-all"
                                            id="open-for-all" />
                                        Open for all
                                    </label> --}}
                                </div>
                            </div>

                            <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                        </div>
                        <div class="rp d-flex justify-content-end align-items-center gap-3">

                            <div class="right-heading d-flex align-items-center gap-2">
                                {{-- <p class="w-600 mb-0">From: </p>
                                <input type="date" class="form-control height-30 border-1p me-3" id="pure-date" aria-describedby="date-design-prepend">
                                <p class="w-600 mb-0">To: </p> --}}


                                <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                    <select class="d-block mt-2 mb-2 height-30"
                                        onchange="window.location.href=this.value">
                                        <option
                                            value="{{ route('health_care_records',collect(request()->query())->except('sort')->toArray()) }}"
                                            {{ request('sort') || empty(request('sort')) ? 'selected' : '' }}>
                                            Filter
                                        </option>
                                        <option
                                            value="{{ route('health_care_records', array_merge(request()->query(), ['sort' => 'Latest'])) }}"
                                            {{ request('sort') == 'Latest' ? 'selected' : '' }}>
                                            Latest
                                        </option>
                                        <option
                                            value="{{ route('health_care_records', array_merge(request()->query(), ['sort' => 'Earliest'])) }}"
                                            {{ request('sort') == 'Earliest' ? 'selected' : '' }}>
                                            Earliest
                                        </option>
                                    </select>
                                </div>

                            </div>



                        </div>
                    </div>
                    <div class="custom-new-table" id="hrRecordTableWrapper">
                        @isset($healthRecords)
                            @include('frontend.Partials.health_records.table_health_records', [
                                'healthRecords' => $healthRecords,
                            ])
                        @endisset
                    </div>

                </div>
                <div class="tab-pane fade" id="SystemGenerated" role="tabpanel" aria-labelledby="givereview-tab">
                    <div class="w-100">
                        <div class="card">
                            <div class="card-body">


                                <div class="text-center mb-5" id="no-address">
                                    <img class="mt-2" src="{{ asset('assets-frontend/img/coming-soon.webp') }}"
                                        trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                        style="width:60px;height:60px">
                                    </img>
                                    <h2 class="mt-2">Feature Launching Soon ...</h2>
                                    <p class="text-muted mb-0">We are building this for you. Stay tuned.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <div class="modal fade flip" id="viewCollaborators" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" id="viewCollaboratorsHeader"> <!-- Removes the top border line -->
                    </div>
                    <div class="modal-body" id="viewCollaboratorsBody">

                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade flip" id="CommentsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xxl">
                <div class="modal-content">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0"> All Remarks </h2>
                                <span class="text-muted fs-13" id="collaboraterCount">Total Collaborators: 212</span>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body ">

                        <div class="comments-section px-3 py-2" id="primeryCommentWrapper">

                        </div>
                        <div class="your-comment-section px-3 py-3 bg-gray  rounded class">
                            <form id="commentForm">
                                <label for="">Give Your Comment</label>

                                <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                    <input type="text" placeholder="Enter your Comment" name="hrcmt_desc"
                                        id="hrcmt_desc">
                                    <button class="default-btn" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade " id="addRecord" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <form id="add-health-record-form" name="add-record-form">
                        @csrf
                        <div class="modal-header  "> <!-- Removes the top border line -->
                            <div class="d-flex align-items-center justify-content-start gap-3">

                                <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                    <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                                        height="40" width="40" alt="title icon">
                                </div>
                                <div class="">
                                    <h2 class="mb-0"> Add Record </h2>
                                    <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                        Iusto voluptatibus.</span>
                                </div>
                            </div>

                        </div>
                        <div class="modal-body ">
                            <div class="addRecord-form">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="record-title">Record Title</label>
                                            <input type="text" class="form-control" id="recordTitle"
                                                placeholder="Enter Record Title" name="hr_title">
                                        </div>
                                    </div>
                                    <div class="col-xl-6  col-lg-6 col-sm-12">
                                        <div class="form-group  mb-3">
                                            <label for="hr_for">Record For</label>
                                            <select class="form-select d-block" id="recordFor" name="hr_for">

                                                <option value="{{ auth()->user()->u_id }}/user">Self</option>
                                                @forelse ($dependants as $item)
                                                    <option value="{{ $item->dependant_id }}/dependant">
                                                        {{ $item->dependant_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="record-type">Record Type</label>
                                            <select class="form-select d-block" id="recordType" name="hr_type">
                                                <option value="" selected>Select Type</option>
                                                <option value="Medical Reports">Medical Reports </option>
                                                <option value="Prescriptions">Prescriptions </option>
                                                <option value="Therapy & Rehab">Therapy & Rehab.</option>
                                                <option value="Diagnosis & Evaluations.">Diagnosis & Evaluations.</option>
                                                <option value="Insurance & Bills">Insurance & Bills</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="record-type">Comments(If any)</label>
                                            <input type="text" class="form-control" id="comments"
                                                placeholder="Enter Your Comment" name="hr_comments">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-12">
                                        <div class=" mb-2">
                                            <h5 class="fs-14 mb-1">Upload File </h5>
                                            <p class="text-muted">Lorem ipsum dolor sit(recommended size 4MB)</p>
                                            <input type="file" class="filepond filepond-input-multiple" name="hr_file"
                                                id="hrFile" data-allow-reorder="true" data-max-file-size="4MB"
                                                data-max-files="1">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                            <!-- Removes the bottom border line and centers button -->
                            <button id="" type="button" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                                data-bs-dismiss="modal" aria-label="Close">
                                Cancel
                            </button>
                            <button type="submit" id="" class="default-btn fs-6 rounded px-4 py-2 he-50">
                                Upload Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- edit health record modal --}}
        <div class="modal fade " id="editRecord" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content" id="editRecordFormWrapper">

                </div>
            </div>
        </div>

        {{-- End edit health record modal --}}


        <div class="modal" id="deleteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0"> <!-- Removes the top border line -->
                        <div class="d-flex justify-content-start align-items-center gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <h2 class="mb-0">Confirm Delete</h2>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="">
                            <p class="fs-6">Are you sure you want to reject this registration? This action is
                                irreversible. The concerned person will be notified accordingly.
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                        <!-- Removes the bottom border line and centers button -->
                        <button id="" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button id="confirmDeleteHealthRecord" class="default-btn fs-6 rounded px-4 py-2 he-50"
                            data-bs-dismiss="modal">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- add collaborater modal --}}
        <div class="modal" id="addCollaboraterModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0"> <!-- Removes the top border line -->
                        <div class="d-flex justify-content-start align-items-center gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <h2 class="mb-0">Confirm Collaborater Add</h2>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="">
                            <p class="fs-6">Are you sure you want to reject this registration? This action is
                                irreversible. The concerned person will be notified accordingly.
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                        <!-- Removes the bottom border line and centers button -->
                        <button id="" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button id="confirmAddCollaboraterHealthRecord" class="default-btn fs-6 rounded px-4 py-2 he-50"
                            data-bs-dismiss="modal">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>
        {{-- end add collaborater --}}
        <div class="modal" id="downloadModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0"> <!-- Removes the top border line -->
                        <div class="d-flex justify-content-start align-items-center gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <h2 class="mb-0">Confirm Download</h2>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="">
                            <p class="fs-6">Are you sure you want to delete this record? This action is irreversible. The
                                concerned person will be notified accordingly.
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                        <!-- Removes the bottom border line and centers button -->
                        <button id="" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button id="confirmDownloadHealthRecord" class="default-btn fs-6 rounded px-4 py-2 he-50"
                            data-bs-dismiss="modal">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal" id="addCollaborateModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="addHostModalContent">
                    <div class="modal-header border-0"> <!-- Removes the top border line -->
                        <div class="d-flex justify-content-start align-items-center gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/add-host-user-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <h2 class="mb-0">Add Collaboration</h2>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="">
                            <p class="fs-6">Add a host to highlight them on the event page or to get help managing the
                                event.
                            </p>
                            <div class="form-group has-icon mt-4">
                                <input type="text" name="searchText" id="addCollaborater" class="form-control"
                                    placeholder="Search Events" onkeyup="searchCollaborater(this.value)">
                                <i class="fa fa-magnifying-glass form-icon fs-16 position-absolute top-50 mx-4"></i>
                            </div>
                        </div>
                    </div>
                    <div id="collaboratersListingContainer" class="modal-footer border-0 d-flex justify-content-center">


                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade bd-example-modal" id="replyCommentModal" tabindex="-1"
            aria-labelledby="exampleModalToggle2" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered">
                <div class="modal-content ps-3 pe-3 pt-3 pb-3">

                    <div class="modal-body p-2 text=center">
                        <div class="blog-widget bg-light blog-widget2 search-widget p-1 m-0 aos-init aos-animate"
                            data-aos="fade-up" data-aos-duration="800">
                            <form class="replyCmt" id="replyCmt">

                                <input type="hidden" id="replyToId" name="reply_to_id" value="">
                                <input type="hidden" id="parentCmtId" name="parent_id" value="">
                                <input type="text" id="parentCmt" class="form-control" value=""
                                    name="parentCmt" disabled>
                                <label class="required">Post Your Reply</label>
                                <textarea class=" bg-light border-0" name="hrcmt_desc" id="user_reply" cols="200" rows="5"
                                    placeholder="Write Your Answer"></textarea>
                                <p class="word-count-limit text-muted fs-6"><span
                                        id="countAnswer">0</span>/<span>650</span>
                                </p>
                                <div class="ans-footer-btn d-flex justify-content-end gap-3 m-2">
                                    <button type="button" class="btn default-btn fs-5 "
                                        data-bs-target="#replyCommentModal" data-bs-dismiss="modal">
                                        Back</button>
                                    <button type="submit" id="" class="btn default-btn fs-5 "
                                        data-bs-target="#exampleModalToggle2" data-bs-dismiss="modal">
                                        Submit</button>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade" id="viewFileModal" tabindex="-1" aria-labelledby="viewFileModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewFileModalLabel">File Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="height: 80vh;">
                        <iframe id="filePreviewIframe" src="" width="100%" height="100%"
                            frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
@section('script')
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
        // Register FilePond plugins only once
        FilePond.registerPlugin(
            FilePondPluginFileEncode,
            FilePondPluginFileValidateSize,
            FilePondPluginFileValidateType,
            FilePondPluginImageExifOrientation,
            FilePondPluginImagePreview
        );

        // Common FilePond options
        const filePondOptions = {
            acceptedFileTypes: ['image/*', 'application/pdf', 'application/msword'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve) => resolve(type)),
            allowFileEncode: false,
            storeAsFile: true,
            onaddfile: (error, file) => {
                // Add your logic here if needed
            },
            onremovefile: (error, file) => {
                // Add your logic here if needed
            }
        };

        // Create FilePond instance for main input
        FilePond.create(document.querySelector('#hrFile'), filePondOptions);
    </script>

    {{-- <script>
        FilePond.registerPlugin(
            FilePondPluginFileEncode,
            FilePondPluginFileValidateSize,
            FilePondPluginFileValidateType
        );

        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: [
                'image/*',
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ],
            fileValidateTypeDetectType: (source, type) => new Promise(resolve => resolve(type)),
            allowFileEncode: true,
            storeAsFile: true,
            onaddfile: (error, file) => {
                console.log('MIME:', file.fileType);
                $('#checkfile').val("Yes");
            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
            }
        });
    </script> --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".event-list-filter2");

            if (filterContainer) {
                filterContainer.addEventListener("click", function(event) {
                    const clickedItem = event.target;

                    // Check if the clicked element is an event-list-filter-item
                    if (clickedItem.classList.contains("event-list-filter-item")) {
                        // Remove 'active' class from all items inside the parent
                        filterContainer.querySelectorAll(".event-list-filter-item").forEach(item => item
                            .classList.remove("active"));

                        // Add 'active' class to the clicked item
                        clickedItem.classList.add("active");
                    }
                });
            }
        });
    </script>
    <script>
        (function($) {
            var CheckboxDropdown = function(el) {
                var _this = this;
                this.isOpen = false;
                this.$el = $(el);
                this.$label = this.$el.find(".dropdown-label");
                this.$inputs = this.$el.find('[type="checkbox"]');
                this.$openForAll = this.$el.find('#open-for-all');

                this.onCheckBox();

                this.$label.on("click", function(e) {
                    e.preventDefault();
                    _this.toggleOpen();
                });

                this.$inputs.on("change", function(e) {
                    _this.onCheckBox(e.target);
                });
            };

            CheckboxDropdown.prototype.onCheckBox = function(changedInput) {
                const checked = this.$el.find(":checked");
                const totalInputs = this.$inputs.length;
                const openForAll = this.$openForAll[0];

                // if "Open for all" was changed
                if (changedInput === openForAll) {
                    const isChecked = $(openForAll).is(':checked');
                    this.$inputs.not('#open-for-all').prop('checked', isChecked);
                } else {
                    // update "Open for all" based on others
                    const otherChecked = this.$inputs.not('#open-for-all').filter(':checked').length;
                    if (otherChecked === this.$inputs.not('#open-for-all').length) {
                        this.$openForAll.prop('checked', true);
                    } else {
                        this.$openForAll.prop('checked', false);
                    }
                }

                this.updateLabel();
            };

            CheckboxDropdown.prototype.updateLabel = function() {
                const checked = this.$el.find('[type="checkbox"]:checked');

                if (checked.length === 0) {
                    this.$label.text("Select Options");
                } else if (checked.length === 1) {
                    this.$label.text(checked.parent("label").text().trim());
                } else if (checked.length === this.$inputs.length) {
                    this.$label.text("All Selected");
                } else {
                    this.$label.text(checked.length + " Selected");
                }
            };

            CheckboxDropdown.prototype.toggleOpen = function() {
                var _this = this;

                if (!this.isOpen) {
                    this.isOpen = true;
                    this.$el.addClass("on");
                    $(document).on("click.dropdown", function(e) {
                        if (!$(e.target).closest("[data-control='checkbox-dropdown']").length) {
                            _this.toggleOpen();
                        }
                    });
                } else {
                    this.isOpen = false;
                    this.$el.removeClass("on");
                    $(document).off("click.dropdown");
                }
            };

            $(function() {
                $('[data-control="checkbox-dropdown"]').each(function() {
                    new CheckboxDropdown(this);
                });
            });
            $(function() {
                const $openForAll = $('#open-for-all');
                if ($openForAll.length && $openForAll.is(':checked')) {
                    $openForAll.trigger('change');
                }
            });
        })(jQuery);
    </script>
    <script>
        // submit add health record form
        $(document).ready(function() {
            $('#add-health-record-form').on('submit', function(e) {
                e.preventDefault();
                if ($('#recordTitle').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Record Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#recordTitle').focus();
                } else if ($('#recordFor').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Select Record For',
                        pos: 'bottom-center'
                    });
                    $('#recordFor').focus();
                } else if ($('#recordType').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Select Record Type',
                        pos: 'bottom-center'
                    });
                    $('#recordType').focus();
                } else {
                    var formData = new FormData($(this)[0]);
                    var recordForIdAndResource = $('#recordFor').val();
                    var splittedValue = recordForIdAndResource.split('/');
                    formData.set('hr_for', splittedValue[0]);
                    formData.append('hr_for_resource', splittedValue[1])
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_health_care_records') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            new Notify({
                                status: 'success',
                                title: 'Health Record Added',
                                text: 'Health Record Added Successfully',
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
                            var modalElement = document.getElementById(
                                'addRecord'); // replace with your modal's actual ID
                            var modalInstance = bootstrap.Modal.getInstance(modalElement);
                            modalInstance.hide();
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);


                        },
                        error: function(response) {
                            new Notify({
                                status: 'error',
                                title: 'Health Record Error',
                                text: 'Something went wrong',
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

                    });

                }
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            // delete health records functionality
            $(document).on('click', '.deleteHealthRecord', function() {
                const hrId = $(this).data('hr-id');
                $('#confirmDeleteHealthRecord').attr('data-hr-id', hrId);
            });

            function getQueryParam(param) {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
            }

            $(document).on('click', '#confirmDeleteHealthRecord', function(event) {
                const hrId = $(this).data('hr-id');
                const filter = getQueryParam('filter') || 'all'; // fallback to 'all' if null

                $.ajax({
                    type: "POST",
                    url: `/delete-health-care-records/${hrId}?filter=${filter}`,
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#hrRecordTableWrapper').html(response.tableHtml);
                        new Notify({
                            status: 'success',
                            title: 'Health Record Deleted',
                            text: 'Health Record Deleted Successfully',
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
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });
            });

            // end delete health records functionality

            //download health record
            $(document).on('click', '.downloadHealthRecordFile', function() {
                const hrFile = $(this).data('hr-file');
                $('#confirmDownloadHealthRecord').data('hr-file', hrFile);
            })
            $(document).on('click', '#confirmDownloadHealthRecord', function() {
                const hrFile = $(this).data('hr-file');

                if (hrFile) {
                    const downloadUrl = `/assets/health_records_file/${hrFile}`;
                    const link = document.createElement('a');
                    link.href = downloadUrl;
                    link.download = hrFile;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            });

            //end download health record

            //view health record
            $(document).on('click', '.viewHealthRecordFile', function() {
                const hrFile = $(this).data('hr-file');
                const fileUrl = `/assets/health_records_file/${hrFile}`;
                $('#filePreviewIframe').attr('src', fileUrl);
            });



            //end view healt record


        });
    </script>

    <script>
        $(document).ready(function() {
            $(document).on('click', '.addCollaboraterBtn', function() {
                const hrId = $(this).data('hr-id');
                $('#addCollaborater').attr('data-hr-id', hrId);
            });
        })

        function searchCollaborater(query) {
            if ($.trim(query) === "") {
                const collaboratersListContainer = $('#collaboratersListingContainer');
                collaboratersListContainer.empty(); // Clear existing content
                return;
            }
            let hrId = $('#addCollaborater').attr('data-hr-id');
            // alert(hrId)
            // console.log($('#addCollaborater').val());
            $.ajax({
                url: `/health-record-collaborater-search`,
                method: 'GET',
                data: {
                    query: query,
                    hrId: hrId
                },
                dataType: 'json',
                success: function(data) {
                    renderCollaboraters(data);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching collaboraters:', error);
                    alert('An error occurred while fetching collaboraters. Please try again later.');
                }
            });
        }

        function renderCollaboraters(collaboraters) {
            const collaboratersListContainer = $('#collaboratersListingContainer'); // Select the modal footer
            collaboratersListContainer.empty(); // Clear existing content
            if (collaboraters.length) {
                collaboraters.forEach(item => {
                    const collaboraterHTML = `
                <div class="${item.is_collaborater?"collaboraterAlreadyExists":"addHealthRecordCollaborater"} w-100 d-flex justify-content-between rounded px-2 py-3 shadow align-items-center mt-2" data-user-id="${item.u_id}" data-hr-id="${item.hr_id}" data-bs-dismiss="modal">
                    <div class="d-flex gap-2 align-items-center">
                        <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" alt="user icon" height="20"
                             width="20" style="border-radius: 50%">
                        <p class="p-0 m-0" style="font-weight: 400">${item.first_name}</p>
                        <p class="p-0 m-0">${item.email}</p>
                    </div>
                </div>
            `;
                    collaboratersListContainer.append(collaboraterHTML); // Append each collaborater to the footer
                });
            } else {
                const collaboraterHTML = `<div class="w-100">
                    No User  found......
                </div>`;
                collaboratersListContainer.append(collaboraterHTML)
            }
        }
        $(document).on('click', '.collaboraterAlreadyExists', function() {
            Snackbar.show({
                text: "Already a collaborater for this event",
                pos: 'bottom-center'
            });
        });

        $(document).on('click', '.addHealthRecordCollaborater', function() {
            let userId = $(this).attr('data-user-id');
            let hrId = $(this).attr('data-hr-id');
            var addCollaboraterModalInstance = new bootstrap.Modal(document.getElementById(
                'addCollaboraterModal'), {
                keyboard: false
            });
            addCollaboraterModalInstance.show();
            $('#confirmAddCollaboraterHealthRecord').attr('data-hr-id', hrId);
            $('#confirmAddCollaboraterHealthRecord').attr('data-user-id', userId);

        })
        $(document).on('click', '#confirmAddCollaboraterHealthRecord', function() {
            let userId = $(this).attr('data-user-id');
            let hrId = $(this).attr('data-hr-id');
            $.ajax({
                url: `{{ route('add_health_record_collaborater') }}`, // endpoint for adding  the event eventHost
                type: 'POST',
                data: {
                    userId: userId, // Pass the userId
                    hrId: hrId, // Pass the hr ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('#confirmCancellationModal').modal('hide'); // Close the modal
                        new Notify({
                            status: 'success',
                            title: 'Collaborater Added',
                            text: response.message,
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                        // Reload or update event list if needed
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        new Notify({
                            status: 'success',
                            title: 'Already Invited',
                            text: response.message,
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 2000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    new Notify({
                        status: 'error',
                        title: "Error",
                        text: 'An error occurred while canceling the event. Please try again.',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 4000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                    console.error('Cancel Event Error:', error);
                    // Optionally log the response for further investigation
                    console.error('Response:', xhr.responseText);
                }
            });
        })

        var healthRecordData = @json($healthRecords);

        $(document).on('click', '.editHealthRecordBtn', function() {
            let hrId = $(this).attr('data-hr-id');
            $.ajax({
                url: `{{ route('find_health_record_by_id') }}`, // endpoint for adding  the event eventHost
                type: 'GET',
                data: {
                    hrId: hrId, // Pass the hr ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $('#editRecordFormWrapper').html(response.developmentalPlanHtml);
                    $('#editRecord').modal('show');
                    // Initialize FilePond after modal content is loaded
                    const editInput = document.querySelector('#editHrFile');
                    if (!editInput) return;

                    const editPond = FilePond.create(editInput, {
                        acceptedFileTypes: ['image/*', 'application/pdf', 'application/msword'],
                        fileValidateTypeDetectType: (source, type) =>
                            new Promise((resolve) => resolve(type)),
                        allowFileEncode: true,
                        storeAsFile: true
                    });

                    // Load the existing file from URL
                    if (response.fileName) {
                        editPond.addFile(response.fileName).catch(err => {
                            console.error('File load error:', err);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    new Notify({
                        status: 'error',
                        title: "Error",
                        text: 'An error occurred while canceling the event. Please try again.',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 4000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                    console.error('Cancel Event Error:', error);
                    // Optionally log the response for further investigation
                    console.error('Response:', xhr.responseText);
                }
            });
        })
    </script>
    <script>
        // submit add health record edit form
        $(document).ready(function() {
            $(document).on('submit', '#edit-health-record-form', function(e) {
                e.preventDefault();
                if ($('#editRecordTitle').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Record Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#editRecordTitle').focus();
                } else if ($('#editRecordFor').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Select Record For',
                        pos: 'bottom-center'
                    });
                    $('#editRecordFor').focus();
                } else if ($('#editRecordType').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Select Record Type',
                        pos: 'bottom-center'
                    });
                    $('#editRecordType').focus();
                } else {
                    var formData = new FormData($(this)[0]);
                    var recordForIdAndResource = $('#editRecordFor').val();
                    var splittedValue = recordForIdAndResource.split('/');
                    formData.set('hr_for', splittedValue[0]);
                    formData.append('hr_for_resource', splittedValue[1])
                    $.ajax({
                        type: "post",
                        url: "{{ route('update_health_care_records') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            new Notify({
                                status: 'success',
                                title: 'Health Record Added',
                                text: 'Health Record Added Successfully',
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
                            var modalElement = document.getElementById(
                                'editRecord'); // replace with your modal's actual ID
                            var modalInstance = bootstrap.Modal.getInstance(modalElement);
                            modalInstance.hide();
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);


                        },
                        error: function(response) {
                            new Notify({
                                status: 'error',
                                title: 'Health Record Error',
                                text: 'Something went wrong',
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

                    });

                }
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.viewCollaboratorsBtn', function() {
                let hrId = $(this).attr('data-hr-id');
                $.ajax({
                    type: "GET",
                    url: `/get-collaborations`,
                    data: {
                        _token: '{{ csrf_token() }}',
                        hrId: hrId
                    },
                    success: function(response) {
                        $('#viewCollaboratorsBody').html(response.collaboratorsModalBodyHtml);
                        $('#viewCollaboratorsHeader').html(response
                            .collaboratorsModalHeaderHtml);
                        var vcModalElement = document.getElementById(
                            'viewCollaborators'); // replace with your modal's actual ID
                        var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                            vcModalElement);
                        vcModalInstance.show();
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });


            })
        })
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.commentsBtn', function() {
                let hrId = $(this).attr('data-hr-id');
                $('#commentForm').attr('data-hr-id', hrId);
                var vcModalElement = document.getElementById(
                    'CommentsModal'); // replace with your modal's actual ID
                var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                    vcModalElement);
                vcModalInstance.show();
                $.ajax({
                    type: "GET",
                    url: `/get-health-record-comments/${hrId}`,
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#primeryCommentWrapper').html(response.commentsHtml);
                        $('#collaboraterCount').html(
                            `Total Collaborators: ${response.collaboraterCount}`)
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });
            })

            $(document).on('submit', '#commentForm', function() {
                event.preventDefault();
                if ($('#hrcmt_desc').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Comments',
                        pos: 'bottom-center'
                    });
                    $('#hrcmt_desc').focus();
                } else {
                    let hrId = $(this).attr('data-hr-id');
                    var formData = new FormData($(this)[0]);
                    $.ajax({
                        type: "post",
                        url: `/add-health-record-comments/${hrId}`,
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#primeryCommentWrapper').html(response.commentsHtml);
                            $('#collaboraterCount').html(
                                `Total Collaborators: ${response.collaboraterCount}`)
                        },
                        error: function(xhr) {
                            alert('Something went wrong.');
                        }
                    });
                }
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.replybtn', function() {
                let parentCmtId = $(this).attr('data-parent-cmt-id');
                let replyToId = $(this).attr('data-reply-to-id');
                let replyToComment = $(this).attr('data-hrcmt-desc');
                let hrId = $(this).attr('data-hr-id');
                $('#replyCmt').attr('data-hr-id', hrId);
                $('#parentCmt').val(replyToComment);
                $('#parentCmtId').val(parentCmtId);
                $('#replyToId').val(replyToId);
                var vcModalElement = document.getElementById(
                    'replyCommentModal'); // replace with your modal's actual ID
                var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                    vcModalElement);
                vcModalInstance.show();

            })
            $(document).on('submit', '#replyCmt', function(e) {
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                console.log(formData);
                let hrId = $(this).attr('data-hr-id');
                $.ajax({
                    type: "post",
                    url: `/add-health-record-comments/${hrId}`,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#primeryCommentWrapper').html(response.commentsHtml);
                        $('#collaboraterCount').html(
                            `Total Collaborators: ${response.collaboraterCount}`)
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });
            })
        })
        $(document).on('click', '.toggle-replies', function() {
            $(this).closest('.comment-context-container').find('.comment-discussions').first().toggleClass(
                'd-none');
            const $icon = $(this).find('i');
            // Toggle icon direction
            $icon.toggleClass('fa-angle-down fa-angle-right');
        })
    </script>
    {{-- <script>
        $(document).ready(function() {
            $('.ongoing-card').on('click', function() {
                // Remove 'active' class from all cards
                $('.ongoing-card').removeClass('active');

                // Add 'active' class to the clicked card
                $(this).addClass('active');
                $.ajax({
                    type: "post",
                    url: `/add-health-record-comments/${hrId}`,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#primeryCommentWrapper').html(response.commentsHtml);
                        $('#collaboraterCount').html(
                            `Total Collaborators: ${response.collaboraterCount}`)
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });
            });
        });
    </script> --}}
@endsection
