@extends('frontend.layout.master_layout_user')
@section('main-content')
    @php
        $curDependant = [];
        if (request('filter', 'self') == 'Dependant1') {
            $curDependant = $dependants[0];
        } elseif (request('filter', 'self') == 'Dependant2') {
            $curDependant = $dependants[1];
        } elseif (request('filter', 'self') == 'Dependant3') {
            $curDependant = $dependants[2];
        }
    @endphp
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">On-going Medications/ Supplements
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">On-going Medications/ Supplements
                    </a>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body ongoing-cards d-flex flex-wrap justify-content-between gap-2 ps-0 pe-0 mb-3">
                    <a href="{{ route('medication', ['filter' => 'self']) }}"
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
                        <a href="{{ route('medication', ['filter' => 'Dependant' . $key + 1]) }}"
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
                    <a href="{{ route('medication', ['filter' => 'collaborated']) }}"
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
                {{-- <div class="card-body ongoing-cards d-flex flex-wrap justify-content-between gap-2 ps-0 pe-0 mb-3">
                    <div class="d-flex ongoing-card pink w-310">
                        <div class="image-box">
                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" alt="">
                        </div>
                        <div class="text-content">
                            <h5 class="mb-1">Lorem, ipsum dolor</h5>
                            <p class="fs-13 mb-0">On-Goings <span>(--)</span></p>
                            <p class="fs-13 mb-0">Past <span>(--)</span></p>
                        </div>
                    </div>
                    

                </div> --}}

                <div class="tab-content p-2 ongoing-active-tab">

                    <div class="row">
                        <div class="col-lg-12">

                            <div class="card-body ps-0 pe-0 d-flex justify-content-between start align-items-center gap-5">
                                <div class="ongoing-card-heading">
                                    @if (request('filter', 'self') != 'collaborated')
                                        @if (request('filter', 'self') == 'self')
                                            <h3 class="mb-0">{{ auth()->user()->name }}</h3>
                                        @else
                                            <h3 class="mb-0">{{ $curDependant->dependant_name }}</h3>
                                        @endif
                                    @endif
                                    <span class="common-pills2">{{ request('filter', 'self') }}</span>
                                </div>
                                <ul class="nav nav-tabs nav-css  " id="myTab" role="tablist">
                                    <li class="nav-item   " role="presentation">
                                        <a class="nav-link w-147 text-center {{ !request('status_filter') || request('status_filter') == 'Ongoing' ? 'active' : '' }}"
                                            id="Sleep-Tracker"
                                            href="{{ route('medication', array_merge(request()->query(), ['status_filter' => 'Ongoing'])) }}">On
                                            Going</a>
                                    </li>
                                    <li class="nav-item   " role="presentation">
                                        <a class="nav-link w-147 text-center {{ request('status_filter') == 'Past' ? 'active' : '' }}"
                                            id="Diet-Nutrition "
                                            href="{{ route('medication', array_merge(request()->query(), ['status_filter' => 'Past'])) }}">Past</a>
                                    </li>




                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content ">

                        <div class="tab-pane fade active show" id="onGoing" role="tabpanel" aria-labelledby="OnGoing">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div
                                        class="Publish-your-article db-box-card-shadow d-flex justify-content-between align-items-center p-3 mb-3 mt-1 bg-blue2">
                                        <div class="publish-article">
                                            <h3 class="">Add Medications</h3>
                                            <p class=" w-500">Lorem ipsum, dolor sit amet consectetur
                                                adipisicing
                                                elit. Nisi, et</p>
                                        </div>
                                        <p class="default-btn mb-1 text-center  m-0  w-250p he-50" data-bs-toggle="modal"
                                            data-bs-target="#addRecord">+ Add Medication
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div
                                        class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                                        <div class="left-heading d-flex align-items-center gap-2">
                                            <div class="dropdown dropdown-checkbox2  w-200"
                                                data-control="checkbox-dropdown">
                                                <label
                                                    class="dropdown-label  height-30 py-2 border-2p text-dark fs-14 rounded">Select
                                                    Source</label>

                                                <div class="dropdown-list">
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="neuro-diverse-indivisuals" />
                                                        Self
                                                    </label>
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="parents-and-care-givers" />
                                                        Collaborated
                                                    </label>




                                                </div>
                                            </div>


                                            <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                                        </div>
                                        <div class="rp d-flex justify-content-end align-items-center gap-3">

                                            <div class="right-heading d-flex align-items-center gap-2">


                                                <div
                                                    class="form-group d-flex justify-content-start align-items-center gap-2">

                                                    <select class="d-block mt-2 mb-2 height-30"
                                                        onchange="window.location.href=this.value">
                                                        <option
                                                            value="{{ route('medication', collect(request()->query())->except('sort')->toArray()) }}"
                                                            {{ request('sort') || empty(request('sort')) ? 'selected' : '' }}>
                                                            Filter
                                                        </option>
                                                        <option
                                                            value="{{ route('medication', array_merge(request()->query(), ['sort' => 'Latest'])) }}"
                                                            {{ request('sort') == 'Latest' ? 'selected' : '' }}>
                                                            Latest
                                                        </option>
                                                        <option
                                                            value="{{ route('medication', array_merge(request()->query(), ['sort' => 'Earliest'])) }}"
                                                            {{ request('sort') == 'Earliest' ? 'selected' : '' }}>
                                                            Earliest
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>



                                        </div>
                                    </div>
                                    <div class="custom-new-table" id="medicationTableWrapper">
                                        @isset($medications)
                                            @include('frontend.Partials.medications.table_medications', [
                                                'medications' => $medications,
                                            ])
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>




        <div class="modal fade " id="addRecord" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <form id="medicationForm">
                        <div class="modal-header  "> <!-- Removes the top border line -->
                            <div class="d-flex align-items-center justify-content-start gap-3">

                                <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                    <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                                        height="40" width="40" alt="title icon">
                                </div>
                                <div class="">
                                    <h2 class="mb-0"> Add Medication
                                    </h2>
                                    <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                        Iusto voluptatibus.</span>
                                </div>
                            </div>

                        </div>
                        <div class="modal-body ">
                            <div class="addRecord-form">
                                <div class="row">
                                    @if (request('filter', 'self') != 'collaborated')
                                        @if (request('filter', 'self') == 'self')
                                            <input type="hidden" id="md_for" name="md_for"
                                                value="{{ auth()->user()->u_id }}">
                                            <input type="hidden" id="md_for_resource" name="md_for_resource"
                                                value="user">
                                            <input type="hidden" id="is_for_self" name="is_for_self" value="true">
                                        @else
                                            <input type="hidden" id="md_for" name="md_for"
                                                value="{{ $curDependant->dependant_id }}">
                                            <input type="hidden" id="md_for_resource" name="md_for_resource"
                                                value="dependant">
                                            <input type="hidden" id="is_for_self" name="is_for_self" value="false">
                                        @endif
                                    @endif
                                    <div class="col-xl-6  col-lg-6 col-sm-12 mb-3">
                                        <div class="form-group mb-3">
                                            <label for="card-value">Health Record ID </label>
                                            <select name="md_hr_id" class="form-select d-block" id="md_hr_id">
                                                <option value="">Select Health Record</option>
                                                @forelse ($healthRecords as $item)
                                                    <option value="{{ $item->hr_id }}">#{{ $item->hr_id }}</option>
                                                @empty
                                                @endforelse

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="">Prescribing Doctor</label>
                                            <input name="md_prescribing_doctor" type="text" class="form-control"
                                                id="" placeholder="Enter Prescribing Doctor Name">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="">Medication / Supplement Name </label>
                                            <input name="md_medication_name" type="text" class="form-control"
                                                id="" placeholder="Enter Supplement  Name">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="">Purpose</label>
                                            <input name="md_purpose" type="text" class="form-control" id=""
                                                placeholder="Enter Purpose">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group mb-1">
                                            <label for="">Start Date</label>
                                            <input name="md_start_date" type="date" class="form-control"
                                                id="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group mb-1">
                                            <label for="">End Date</label>
                                            <input name="md_end_date" type="date" class="form-control"
                                                id="">
                                        </div>
                                    </div>
                                    <div class="col-lg-12  col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="dropdown-option">
                                                <input name="md_is_ongoing" type="checkbox" value="true"
                                                    id="md_is_ongoing" />
                                                On going
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="">Expected Results</label>
                                            <input name="md_expected_results" type="text" class="form-control"
                                                id="" placeholder="Enter Expected Results">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="">Side Effects & Suggestions </label>
                                            <input name="md_side_effect_suggestions" type="text" class="form-control"
                                                id="" placeholder="Enter Side Effects & Suggestions ">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                            <!-- Removes the bottom border line and centers button -->
                            <button id="cancelAddMedication" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                                data-bs-dismiss="modal" aria-label="Close">
                                Cancel
                            </button>
                            <button type="submit" id="confirmAddMedication"
                                class="default-btn fs-6 rounded px-4 py-2 he-50">
                                Add Record
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <div class="modal" id="downloadModal" tabindex="-1">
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
                        <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button id="confirmDownloadMedication" class="default-btn fs-6 rounded px-4 py-2 he-50"
                            data-bs-dismiss="modal">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal" id="deleteModal" tabindex="-1">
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
                            <p class="fs-6">Are you sure you want to delete this record? This action is irreversible.
                                The
                                concerned person will be notified accordingly.
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                        <!-- Removes the bottom border line and centers button -->
                        <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button id="confirmDeleteMedication" class="default-btn fs-6 rounded px-4 py-2 he-50"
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

        {{-- confirm add collaborater modal --}}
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
                        <button id="confirmAddCollaboraterDevelopmentalPlan"
                            class="default-btn fs-6 rounded px-4 py-2 he-50" data-bs-dismiss="modal">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>
        {{-- end confirm add collaborater --}}

        {{-- start display collaborater modal --}}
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


        {{-- end display collaborater modal --}}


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
                            <form id="commentForm" data-md-id="">
                                <label for="">Give Your Comment</label>

                                <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                    <input type="text" placeholder="Enter your Comment" name="mdcmt_desc"
                                        id="mdcmt_desc">
                                    <button class="default-btn" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>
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
                                <textarea class=" bg-light border-0" name="mdcmt_desc" id="user_reply" cols="200" rows="5"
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
        FilePond.registerPlugin(

            FilePondPluginFileEncode,

            FilePondPluginFileValidateSize,

            FilePondPluginFileValidateType,

            FilePondPluginImageExifOrientation,

            FilePondPluginImagePreview
        );
        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['file/*'],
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
                $('#checkfile').val("yes");
            }
        });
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
        function toggleComments(event, commentId, replyCount) {
            // console.log(replyCount);
            const commentsDiv = document.getElementById(`comments-${commentId}`);
            // console.log(commentsDiv);
            if (commentsDiv.style.display === "none") {
                commentsDiv.style.display = "block";
                event.target.innerText = "Hide Reply";
            } else {
                commentsDiv.style.display = "none";
                event.target.innerText = "Show Reply(" + replyCount + ")";
            }
        }
    </script>
    <script>
        function showExampleModal() {
            if (!isAuthenticated) {
                console.log("not logged in yet");
                openLoginModal();
            } else {
                var helpfulModal = new bootstrap.Modal(document.getElementById('exampleModalCenter'), {
                    keyboard: false
                });
                console.log("ajax called");
                $.ajax({
                    type: "GET",
                    url: "{{ route('get_helpful_data_count') }}",
                    data: {
                        id: id,
                        source: 'health forum comment'
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log(response.totalCount);
                        // totalCount && yesCount
                        $('#exampleModalCenter #totalCount').text(response.totalCount);
                        $('#exampleModalCenter #yesCount').text(response.yesCount);
                    }
                });
                $('#msg_id').val(id);
                helpfulModal.show();
            }
        }
        $(document).ready(function() {
            $('#yesBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData(document.getElementById('helpFulForm'));
                formData.append('response', 'Yes');
                formData.append('source', 'health forum comment');
                $.ajax({
                    type: "POST",
                    url: "{{ route('helpful_action_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        // console.log(response);
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        $(e.target).text('');
                        $(e.target).attr('disabled', false);
                        $(e.target).text('Yes');
                    }
                });
            });

            $('#noBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData(document.getElementById('helpFulForm'));
                formData.append('response', 'No');
                formData.append('source', 'health forum comment');
                $.ajax({
                    type: "POST",
                    url: "{{ route('helpful_action_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        // console.log(response);
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        $(e.target).text('');
                        $(e.target).attr('disabled', false);
                        $(e.target).text('No');
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const cards = document.querySelectorAll('.ongoing-card');

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    // Remove 'active' class from all cards
                    cards.forEach(c => c.classList.remove('active'));

                    // Add 'active' class to the clicked card
                    card.classList.add('active');


                });
            });
        });
    </script>


    {{-- submit medication form --}}
    <script>
        $(document).ready(function() {
            $(document).on('submit', '#medicationForm', function(e) {
                e.preventDefault();
                if ($('#md_hr_id').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Record Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#md_hr_id').focus();
                } else {
                    var formData = new FormData($(this)[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_medication') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            new Notify({
                                status: 'success',
                                title: 'Medication Added',
                                text: 'Medication Added Successfully',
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
                                title: 'Medication Error',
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
            $(document).on('click', '.deleteMedication', function() {
                const mdId = $(this).data('md-id');
                $('#confirmDeleteMedication').attr('data-md-id', mdId);
            });

            function getQueryParam(param) {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
            }

            $(document).on('click', '#confirmDeleteMedication', function(event) {
                const mdId = $(this).data('md-id');
                alert(mdId)
                const filter = getQueryParam('filter') || 'all'; // fallback to 'all' if null

                $.ajax({
                    type: "POST",
                    url: `/delete-medication/${mdId}?filter=${filter}`,
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#medicationTableWrapper').html(response.tableHtml);
                        new Notify({
                            status: 'success',
                            title: 'Medication Deleted',
                            text: 'Medication Deleted Successfully',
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


        });
    </script>
    {{-- start collaboration functionality --}}
    <script>
        $(document).ready(function() {
            $(document).on('click', '.addCollaboraterBtn', function() {
                const mdId = $(this).data('md-id');
                $('#addCollaborater').attr('data-md-id', mdId);
            });
        })

        function searchCollaborater(query) {
            if ($.trim(query) === "") {
                const collaboratersListContainer = $('#collaboratersListingContainer');
                collaboratersListContainer.empty(); // Clear existing content
                return;
            }
            let mdId = $('#addCollaborater').attr('data-md-id');
            // alert(mdId)
            // console.log($('#addCollaborater').val());
            $.ajax({
                url: `/medication-collaborater-search`,
                method: 'GET',
                data: {
                    query: query,
                    mdId: mdId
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
                <div class="${item.is_collaborater?"collaboraterAlreadyExists":"addDevelopmentalPlanCollaborater"} w-100 d-flex justify-content-between rounded px-2 py-3 shadow align-items-center mt-2" data-user-id="${item.u_id}" data-md-id="${item.md_id}" data-bs-dismiss="modal">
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

        $(document).on('click', '.addDevelopmentalPlanCollaborater', function() {
            let userId = $(this).attr('data-user-id');
            let mdId = $(this).attr('data-md-id');
            var addCollaboraterModalInstance = new bootstrap.Modal(document.getElementById(
                'addCollaboraterModal'), {
                keyboard: false
            });
            addCollaboraterModalInstance.show();
            $('#confirmAddCollaboraterDevelopmentalPlan').attr('data-md-id', mdId);
            $('#confirmAddCollaboraterDevelopmentalPlan').attr('data-user-id', userId);

        })
        $(document).on('click', '#confirmAddCollaboraterDevelopmentalPlan', function() {
            let userId = $(this).attr('data-user-id');
            let mdId = $(this).attr('data-md-id');
            $.ajax({
                url: `{{ route('add_medication_collaborater') }}`, // endpoint for adding  the event eventHost
                type: 'POST',
                data: {
                    userId: userId, // Pass the userId
                    mdId: mdId, // Pass the hr ID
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
    </script>

    {{-- end collaboration functionality --}}

    {{-- collaborater display script --}}


    <script>
        $(document).ready(function() {
            $(document).on('click', '.viewCollaboratorsBtn', function() {
                let mdId = $(this).attr('data-md-id');
                $.ajax({
                    type: "GET",
                    url: `/get-collaborations-medication`,
                    data: {
                        _token: '{{ csrf_token() }}',
                        mdId: mdId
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

    {{-- end collaborater display script --}}


    <script>
        $(document).ready(function() {
            $(document).on('click', '.commentsBtn', function() {
                let mdId = $(this).attr('data-md-id');
                $('#commentForm').attr('data-md-id', mdId);
                var vcModalElement = document.getElementById(
                    'CommentsModal'); // replace with your modal's actual ID
                var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                    vcModalElement);
                vcModalInstance.show();
                $.ajax({
                    type: "GET",
                    url: `/get-medication-comments/${mdId}`,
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
                if ($('#mdcmt_desc').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Comments',
                        pos: 'bottom-center'
                    });
                    $('#mdcmt_desc').focus();
                } else {
                    let mdId = $(this).attr('data-md-id');
                    console.log(mdId)
                    var formData = new FormData($(this)[0]);
                    $.ajax({
                        type: "post",
                        url: `/add-medication-comments/${mdId}`,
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
                let replyToComment = $(this).attr('data-mdcmt-desc');
                let mdId = $(this).attr('data-md-id');
                console.log(mdId)
                $('#replyCmt').attr('data-md-id', mdId);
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
                let mdId = $(this).attr('data-md-id');
                $.ajax({
                    type: "post",
                    url: `/add-medication-comments/${mdId}`,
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
@endsection
