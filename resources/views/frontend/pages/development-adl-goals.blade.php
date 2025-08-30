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

@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0"> Manage Development Plans

            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">ADL Goals
                    </a>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 px-0">
                <div class="card-body ongoing-cards d-flex flex-wrap justify-content-between gap-2 ps-0 pe-0 mb-3">
                    <a href="{{ route('development_adl_goals', ['filter' => 'self']) }}"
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
                        <a href="{{ route('development_adl_goals', ['filter' => 'Dependant' . $key + 1]) }}"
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
                    <a href="{{ route('development_adl_goals', ['filter' => 'collaborated']) }}"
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
        <div class="p-2 ongoing-active-tab">
            <div class="row">
                <div class="col-lg-12 px-0">

                    <div class="card-body ps-0 pe-0 ">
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

                    </div>
                </div>
            </div>
            @if (request('filter') != 'collaborated')
                <div class="Publish-your-article d-flex justify-content-between align-items-center p-3  bg-blue2">
                    <div class="publish-article">
                        <h3 class="">Create A Developmental PLan</h3>
                        <p class=" w-500">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quas, facere.
                        </p>
                    </div>
                    <a href="" class="default-btn mb-1 text-center d-block m-0  " data-bs-toggle="modal"
                        data-bs-target="#createADLGaols"><span class="fs-4 mb-0 me-1 w-500">+</span> Create A Plan
                        <span>
                            @if (request('filter', 'self') != 'collaborated')
                                @if (request('filter', 'self') == 'self')
                                    {{ explode(' ', trim(auth()->user()->name))[0] }}
                                @else
                                    {{ explode(' ', trim($curDependant->dependant_name))[0] }}
                                @endif
                            @endif
                        </span></a>

                </div>
            @endif

            <div class="event-filter d-flex mb-4 mt-3  py-1 justify-content-between align-items-center border-1">
                <div class="left-heading d-flex align-items-center gap-2">
                    <div class="dropdown dropdown-checkbox2  w-200" data-control="checkbox-dropdown">
                        <label class="dropdown-label  height-30 py-2 border-2p text-dark fs-14 rounded">Select
                            Type</label>
                        <div class="dropdown-list">
                            <label class="dropdown-option">
                                <input type="checkbox" name="dropdown-group" value="open-for-all" id="open-for-all" />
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
                        </div>
                    </div>
                    <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                </div>
                <div class="rp d-flex justify-content-end align-items-center gap-3">

                    <div class="right-heading d-flex align-items-center gap-2">


                        <div class="form-group d-flex justify-content-start align-items-center gap-2">

                            <select class="d-block mt-2 mb-2 height-30">
                                <option value="latest first" disabled>Filter</option>
                                <option value="latest first">Latest</option>
                                <option value="latest first">Earliest</option>

                            </select>
                        </div>

                    </div>



                </div>
            </div>
            <div class="custom-new-table" id="dpPlanTableWrapper">
                @isset($developmentalPlans)
                    @include('frontend.Partials.developmental_plans.table_developmental_plans', [
                        'developmentalPlans' => $developmentalPlans,
                    ])
                @endisset
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="viewEndorsements" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header  "> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> All Collaborators </h2>
                            <span class="text-muted fs-13">Total Collaborators: 212</span>
                        </div>
                    </div>

                </div>
                <div class="modal-body ">
                    <div class="all-endorsements d-flex flex-column gap-2">
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">sawan kumar achary </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>

                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-2.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Debarchan Dash </p><span class="common-pills2 ">Parent/Care Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Tapan kumar swain </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-4.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Himanshu sahoo </p><span class="common-pills2 ">Parent/Care Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-5.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Soumya ranjan barik </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1 ">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-6.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Asirbad mahanty </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-1">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-7.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Himanshu sahoo </p><span class="common-pills2 ">Parent/Care Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-8.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Soumya ranjan barik </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
                            <div class="endorsed-image">
                                <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                            </div>
                            <div class="endorsed-name">
                                <p class="mb-0">Asirbad mahanty </p><span class="common-pills2 ">Parent/Care
                                    Giver</span>
                            </div>
                        </div>
                    </div>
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
                        <form id="commentForm" data-dp-id="">
                            <label for="">Give Your Comment</label>

                            <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                <input type="text" placeholder="Enter your Comment" name="dpcmt_desc"
                                    id="dpcmt_desc">
                                <button class="default-btn" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal" id="replyCommentModal" tabindex="-1" aria-labelledby="exampleModalToggle2"
        aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content ps-3 pe-3 pt-3 pb-3">

                <div class="modal-body p-2 text=center">
                    <div class="blog-widget bg-light blog-widget2 search-widget p-1 m-0 aos-init aos-animate"
                        data-aos="fade-up" data-aos-duration="800">
                        <form class="replyCmt" id="replyCmt">

                            <input type="hidden" id="replyToId" name="reply_to_id" value="">
                            <input type="hidden" id="parentCmtId" name="parent_id" value="">
                            <input type="text" id="parentCmt" class="form-control" value="" name="parentCmt"
                                disabled>
                            <label class="required">Post Your Reply</label>
                            <textarea class=" bg-light border-0" name="dpcmt_desc" id="user_reply" cols="200" rows="5"
                                placeholder="Write Your Answer"></textarea>
                            <p class="word-count-limit text-muted fs-6"><span id="countAnswer">0</span>/<span>650</span>
                            </p>
                            <div class="ans-footer-btn d-flex justify-content-end gap-3 m-2">
                                <button type="button" class="btn default-btn fs-5 " data-bs-target="#replyCommentModal"
                                    data-bs-dismiss="modal">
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

    {{-- add developmental plan --}}
    <div class="modal fade flip" id="createADLGaols" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xxl">
            <div class="modal-content">
                <div class="modal-header  "> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> Create plan For -<Span>Sawan Kumar</Span> </h2>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
                        <li class="nav-item text-center " role="presentation">
                            <a class="nav-link active w-147 text-center" id="ADLGoals" data-bs-toggle="tab"
                                href="#ADL" role="tab" aria-controls="adl" aria-selected="true">ADL</a>
                        </li>
                        <li class="nav-item  text-center" role="presentation">
                            <a class="nav-link w-147 text-center" id="IEPs-plan" data-bs-toggle="tab" href="#IEPs"
                                role="tab" aria-controls="DietNutrition" aria-selected="false" tabindex="-1">IEPs
                            </a>
                        </li>
                        <li class="nav-item  text-center" role="presentation">
                            <a class="nav-link w-147 text-center" id="IAPs-plan" data-bs-toggle="tab" href="#IAPs"
                                role="tab" aria-controls="IAPs" aria-selected="false" tabindex="-1">IAPs</a>
                        </li>
                        <li class="nav-item  text-center" role="presentation">
                            <a class="nav-link w-147 text-center" id="IDPs-plan" data-bs-toggle="tab" href="#IDPs"
                                role="tab" aria-controls="IDPs" aria-selected="false" tabindex="-1">IDPs</a>
                        </li>



                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="ADL" role="tabpanel"
                            aria-labelledby="myreview-tab">
                            <div class="addRecord-form">
                                <form id="developmentalPlanForm">

                                    <div class="row">
                                        <div class="col-xl-4">
                                            <div class="form-group mb-3 mt-3">
                                                <label for="categorySelect">ADL Category
                                                </label>
                                                <select class="form-select d-block" name="dp_adl_categroy"
                                                    id="categorySelect">
                                                    <option value="">-- Select Category --</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-4">
                                            <div class="form-group mb-3 mt-3">

                                                <label for="itemSelect">ADL List</label>
                                                <select name="dp_adl_list" class="form-select d-block" id="itemSelect">
                                                    <option value="">-- Select List --</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="" class="mt-3">If Other</label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                name="dp_others" value="" placeholder="Type the ADL Category ">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Activities Planned
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Activities Planned" name="dp_activities_planned"
                                                value="">
                                        </div>
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Comments
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Comments" name="dp_comments" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-3 ">
                                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                                            <select class="form-select  d-block " id="Social-Media"
                                                name="dp_tracking_frequency">

                                                <option selected="">Select</option>
                                                <option value="weekly">Weekly</option>
                                                <option value="monthly">Monthly</option>
                                                <option value="yearly">Yearly</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-9">
                                            <div class="custom-gender-group ticket-types mt-3">
                                                <label class="pr-4 mb-1">Current Status</label>
                                                <div class="ticket-type-options d-flex align-items-center ">
                                                    <div class="ticket-type Gender1 active w-600 fs-6 "
                                                        data-val="Not Started">
                                                        Not Started
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6" data-val="Beginner">
                                                        Beginner</div>
                                                    <div class="ticket-type Gender1 w-600 fs-6 " data-val="Practitioner">
                                                        Practitioner
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6" data-val="Proficient">
                                                        Proficient</div>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="dp_type" value="ADL">
                                        <input type="hidden" id="dp_current_status" name="dp_current_status">
                                        @if (request('filter', 'self') != 'collaborated')
                                            @if (request('filter', 'self') == 'self')
                                                <input type="hidden" id="dp_for" name="dp_for"
                                                    value="{{ auth()->user()->u_id }}">
                                                <input type="hidden" id="dp_for_resource" name="dp_for_resource"
                                                    value="user">
                                                <input type="hidden" id="is_for_self" name="is_for_self"
                                                    value="true">
                                            @else
                                                <input type="hidden" id="dp_for" name="dp_for"
                                                    value="{{ $curDependant->dependant_id }}">
                                                <input type="hidden" id="dp_for_resource" name="dp_for_resource"
                                                    value="dependant">
                                                <input type="hidden" id="is_for_self" name="is_for_self"
                                                    value="false">
                                            @endif
                                        @endif

                                    </div>

                                    <button type="submit"
                                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="IEPs" role="tabpanel" aria-labelledby="myreview-tab">
                            <div class="addRecord-form">
                                <form action="">


                                    <div class="row">
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Activities Planned
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Activities Planned" name="" value="">
                                        </div>
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Comments
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Comments" name="" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-3 ">
                                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                                            <select class="form-select  d-block " id="Social-Media" name="">

                                                <option value="" selected="">Select</option>
                                                <option value="">Weekly</option>
                                                <option value="">Monthly</option>
                                                <option value="">Yearly</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-9">
                                            <div class="custom-gender-group ticket-types mt-3">
                                                <label class="pr-4 mb-1">Current Status</label>
                                                <div class="ticket-type-options d-flex align-items-center ">
                                                    <div class="ticket-type Gender1 active w-600 fs-6 ">
                                                        Not Started
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6">
                                                        Beginner</div>
                                                    <div class="ticket-type Gender1 w-600 fs-6 ">
                                                        Practitioner
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6">
                                                        Proficient</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button href=""
                                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="IDPs" role="tabpanel" aria-labelledby="myreview-tab">
                            <div class="addRecord-form">
                                <form action="">


                                    <div class="row">
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Activities Planned
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Activities Planned" name="" value="">
                                        </div>
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Comments
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Comments" name="" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-3 ">
                                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                                            <select class="form-select  d-block " id="Social-Media" name="">

                                                <option value="" selected="">Select</option>
                                                <option value="">Weekly</option>
                                                <option value="">Monthly</option>
                                                <option value="">Yearly</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-9">
                                            <div class="custom-gender-group ticket-types mt-3">
                                                <label class="pr-4 mb-1">Current Status</label>
                                                <div class="ticket-type-options d-flex align-items-center ">
                                                    <div class="ticket-type Gender1 active w-600 fs-6 ">
                                                        Not Started
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6">
                                                        Beginner</div>
                                                    <div class="ticket-type Gender1 w-600 fs-6 ">
                                                        Practitioner
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6">
                                                        Proficient</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button href=""
                                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="IAPs" role="tabpanel" aria-labelledby="myreview-tab">
                            <div class="addRecord-form">
                                <form action="">


                                    <div class="row">
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Activities Planned
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Activities Planned" name="" value="">
                                        </div>
                                        <div class="col-12">
                                            <label for="" class="mb-2 mt-3">Comments
                                            </label>
                                            <input type="text" class="form-control updateHovewr " id=""
                                                placeholder="Type Comments" name="" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-3 ">
                                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                                            <select class="form-select  d-block " id="Social-Media" name="">

                                                <option value="" selected="">Select</option>
                                                <option value="">Weekly</option>
                                                <option value="">Monthly</option>
                                                <option value="">Yearly</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-9">
                                            <div class="custom-gender-group ticket-types mt-3">
                                                <label class="pr-4 mb-1">Current Status</label>
                                                <div class="ticket-type-options d-flex align-items-center ">
                                                    <div class="ticket-type Gender1 active w-600 fs-6 ">
                                                        Not Started
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6">
                                                        Beginner</div>
                                                    <div class="ticket-type Gender1 w-600 fs-6 ">
                                                        Practitioner
                                                    </div>
                                                    <div class="ticket-type Gender1  w-600  fs-6">
                                                        Proficient</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button href=""
                                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                                </form>
                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
    {{-- end add developmental plan --}}

    {{-- edit developmental plan --}}

    <div class="modal fade flip" id="editADLGaols" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xxl">
            <div class="modal-content" id="editDevelopmentalPlanWrapper">

            </div>
        </div>
    </div>

    {{-- end edit developmental plan --}}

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
                    <button id="" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color" data-bs-dismiss="modal"
                        aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmDeleteDevelopmentalPlan" class="default-btn fs-6 rounded px-4 py-2 he-50"
                        data-bs-dismiss="modal">
                        Confirm
                    </button>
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

    {{-- add collaborater modal --}}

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

    {{-- end add collaborater modal --}}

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
                    <button id="" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color" data-bs-dismiss="modal"
                        aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmAddCollaboraterDevelopmentalPlan" class="default-btn fs-6 rounded px-4 py-2 he-50"
                        data-bs-dismiss="modal">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- end confirm add collaborater --}}
@endsection
@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            $(document).on('click', '.ticket-type-options .ticket-type', function() {
                const $container = $(this).closest('.ticket-type-options');
                const $options = $container.find('.ticket-type');

                // Remove 'active' class from all options in the group
                $options.removeClass('active');

                // Add 'active' class to the clicked option
                $(this).addClass('active');

                // Get selected value
                const selectedValue = $(this).data('val');

                // Set the correct input based on form context
                if ($('#edit_dp_current_status').length) {
                    $('#edit_dp_current_status').val(selectedValue);
                } else if ($('#dp_current_status').length) {
                    $('#dp_current_status').val(selectedValue);
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const container = document.querySelector(".Progress-type-options");
            const options = container.querySelectorAll(".ticket-type");

            options.forEach(option => {
                option.addEventListener("click", function() {
                    // Disable functionality if radio-disable class is present
                    // if (container.classList.contains("radio-disable")) {
                    //     return;
                    // }

                    // Remove active class from all options
                    options.forEach(opt => opt.classList.remove("active-progress"));

                    // Add active class to the clicked option
                    this.classList.add("active-progress");
                });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const container = document.querySelector(".status-type-options");
            const options = container.querySelectorAll(".ticket-type");

            options.forEach(option => {
                option.addEventListener("click", function() {
                    // Disable functionality if radio-disable class is present
                    // if (container.classList.contains("radio-disable")) {
                    //     return;
                    // }

                    // Remove active class from all options
                    options.forEach(opt => opt.classList.remove("active"));

                    // Add active class to the clicked option
                    this.classList.add("active");
                });
            });
        });
    </script>
    <script>
        const adlData = {
            "Personal Hygiene & Grooming": [
                "Brushing teeth / Flossing", "Rinsing mouth after meals", "Washing face", "Combing/brushing hair",
                "Bathing (washing body parts in sequence)", "Shampooing hair", "Applying soap properly",
                "Drying off with towel", "Applying lotion/powder", "Cleaning ears (supervised)",
                "Trimming nails", "Using deodorant (around 9+)", "Menstrual hygiene (for girls from ~9+)", "other"
            ],
            "Toileting & Bowel Management": [
                "Recognizing urge to go", "Asking for help when required", "Getting to the toilet on time",
                "Pulling down/up underwear/pants", "Sitting appropriately", "Using toilet paper correctly",
                "Wiping front to back", "Flushing", "Cleaning up after accidents", "Washing hands afterward",
                "Night-time toilet use", "Using public restrooms", "other"
            ],
            "Dressing & Undressing": [
                "Identifying correct clothing for weather", "Putting on shirt, pants, underwear, socks",
                "Zipping, buttoning, snapping", "Tying shoelaces", "Wearing shoes/slippers",
                "Taking off clothes/shoes", "Folding clothes (basic level)", "Managing school uniforms",
                "Managing special clothes", "Managing seasonal accessories", "Managing changes during menstruation",
                "other"
            ],
            "Eating & Mealtime Skills": [
                "Sitting properly at the table", "Using spoon, fork, and eventually knife",
                "Drinking from open cup",
                "Chewing and swallowing safely", "Using napkin/tissue", "Recognizing hunger/fullness",
                "Opening tiffin box, food packets", "Asking for second help politely", "Cleaning up after meal",
                "Avoiding spills and mess", "Using straw/straw cup if needed",
                "Handling culturally specific food habits", "other"
            ],
            "Functional Mobility": [
                "Getting in/out of bed", "Sitting down and standing up", "Walking around the house/school",
                "Climbing stairs", "Using wheelchair/walker/crutches", "Crossing road safely",
                "Navigating classroom/playground/clinic", "Getting in and out of car/van/school bus", "other"
            ],
            "Communication & Expression of Needs": [
                "Asking for water/food/toilet", "Expressing discomfort/pain", "Requesting help",
                "Saying “no” or indicating dislike", "Sharing basic information", "Emergency communication", "other"
            ],
            "Sleep & Rest Routines": [
                "Recognizing bedtime cues", "Brushing teeth before sleep", "Changing into nightwear",
                "Going to bed on time", "Sleeping through the night", "Using toilet before bed",
                "Using blanket/pillow appropriately", "Managing night terrors or bedwetting",
                "Self-soothing techniques", "Independent waking", "other"
            ],
            "Safety & Environmental Awareness": [
                "Avoiding hot, sharp, toxic items", "Understanding traffic rules",
                "Recognizing strangers vs. safe adults",
                "Responding to fire alarm/emergency", "Handling electrical items safely", "Locking doors/windows",
                "Identifying own belongings", "Crossing road with awareness", "Saying no to inappropriate touch",
                "Understanding online safety (10+)", "other"
            ],
            "Community Participation & Social ADLs": [
                "Greeting neighbours/relatives politely", "Attending family gatherings", "Visiting public places",
                "Waiting in line", "Participating in festivals/rituals", "Managing behaviour in public places",
                "Seeking help from shopkeeper/teacher", "Visiting doctors", "Participating in school activities",
                "other"
            ],
            "Early Instrumental ADLs (IADLs)": [
                "Packing school bag", "Keeping room tidy", "Making simple snacks",
                "Helping in grocery shopping", "Sorting laundry", "Laying the table",
                "Folding towels/clothes", "Feeding a pet", "Handling pocket money",
                "Operating TV/AC/fan with limits", "other"
            ]
        };

        function populateADLCategories(selectElementId, itemElementId, selectedCategory = '', selectedSkill = '') {
            const categorySelect = document.getElementById(selectElementId);
            const itemSelect = document.getElementById(itemElementId);

            if (!categorySelect || !itemSelect) return;

            categorySelect.innerHTML = '<option value="">-- Select Category --</option>';
            itemSelect.innerHTML = '<option value="">-- Select Skill --</option>';

            for (const category in adlData) {
                const option = document.createElement("option");
                option.value = category;
                option.textContent = category;
                if (category === selectedCategory) {
                    option.selected = true;
                }
                categorySelect.appendChild(option);
            }

            if (selectedCategory && adlData[selectedCategory]) {
                adlData[selectedCategory].forEach(skill => {
                    const option = document.createElement("option");
                    option.value = skill;
                    option.textContent = skill;
                    if (skill === selectedSkill) {
                        option.selected = true;
                    }
                    itemSelect.appendChild(option);
                });
            }

            categorySelect.addEventListener("change", function() {
                const selected = this.value;
                itemSelect.innerHTML = '<option value="">-- Select Skill --</option>';
                if (adlData[selected]) {
                    adlData[selected].forEach(skill => {
                        const option = document.createElement("option");
                        option.value = skill;
                        option.textContent = skill;
                        itemSelect.appendChild(option);
                    });
                }
            });
        }

        // Call for Add form (no prepopulation)
        populateADLCategories('categorySelect', 'itemSelect');

        // Call for Edit form (with preselected values from Blade)
        const editCategory = {!! json_encode(old('dp_adl_categroy', $developmentalPlan->dp_adl_categroy ?? '')) !!};
        const editSkill = {!! json_encode(old('dp_adl_list', $developmentalPlan->dp_adl_list ?? '')) !!};
        populateADLCategories('editCategorySelect', 'editItemSelect', editCategory, editSkill);
    </script>


    <script>
        Chart.plugins.register({
            afterDatasetsDraw: function(chart, easing) {
                var ctx = chart.ctx;

                chart.data.datasets.forEach(function(dataset, i) {
                    var meta = chart.getDatasetMeta(i);
                    if (!meta.hidden) {
                        meta.data.forEach(function(element, index) {
                            ctx.fillStyle = 'rgb(0, 0, 0,0.8)';
                            var fontSize = 12;
                            var fontStyle = 'normal';
                            var fontFamily = 'Arial';
                            ctx.font = Chart.helpers.fontString(fontSize, fontStyle,
                                fontFamily);

                            var dataString = dataset.data[index].toString();

                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';

                            var padding = 5;
                            var position = element.tooltipPosition();
                            ctx.fillText(dataString, position.x, position.y - (fontSize / 2) -
                                padding);

                        });
                    }
                });
            }
        });

        $('#chart').on('inview', function(event, isInView) {
            if (isInView) {

                var ctx = document.getElementById("chart");
                var chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ["2019", "2020", "2021", "2022", "2023", "2024", ],
                        datasets: [{
                            label: "20000",
                            borderColor: "rgba(5,197,80,1)",
                            backgroundColor: "rgba(5,197,80,0.1)",
                            data: ["80", "78.2", "78.6", "72.1", "67.5", "61.1", ]
                        }]
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        tooltips: {
                            callbacks: {
                                label: function(tooltipItems, data) {
                                    if (tooltipItems.yLabel == "0") {
                                        return "";
                                    }
                                    return data.datasets[tooltipItems.datasetIndex].label + "：" +
                                        tooltipItems.yLabel + "";
                                }
                            }
                        },
                        title: {
                            display: true,
                            fontSize: 10,
                            text: '2567'
                        },
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                    suggestedMax: 100,
                                    suggestedMin: 0,
                                    stepSize: 10,
                                    callback: function(value) {
                                        return value + ''
                                    }
                                }
                            }],
                            xAxes: [{
                                barPercentage: 0.5,
                            }]
                        }
                    }
                });

            }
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
    {{-- submit developmental form --}}

    <script>
        $(document).ready(function() {
            $(document).on('submit', '#developmentalPlanForm', function(e) {
                e.preventDefault();
                if ($('#categorySelect').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Record Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#categorySelect').focus();
                } else {
                    var formData = new FormData($(this)[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_developmental_plan') }}",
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
                                'createADLGaols'); // replace with your modal's actual ID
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
            $(document).on('click', '.deleteDevelopmentalPlan', function() {
                const dpId = $(this).data('dp-id');
                $('#confirmDeleteDevelopmentalPlan').attr('data-dp-id', dpId);
            });

            function getQueryParam(param) {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
            }

            $(document).on('click', '#confirmDeleteDevelopmentalPlan', function(event) {
                const dpId = $(this).data('dp-id');
                const filter = getQueryParam('filter') || 'all'; // fallback to 'all' if null

                $.ajax({
                    type: "POST",
                    url: `/delete-developmental-plan/${dpId}?filter=${filter}`,
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#dpPlanTableWrapper').html(response.tableHtml);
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

    {{-- Edit developmentalplan --}}
    <script>
        $(document).on('click', '.editDevelopmentalPlanBtn', function() {
            let dpId = $(this).attr('data-dp-id');
            $.ajax({
                url: `{{ route('find_developmental_plan_by_id') }}`, // endpoint for adding  the event eventHost
                type: 'GET',
                data: {
                    dpId: dpId, // Pass the hr ID
                    _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                },
                success: function(response) {
                    $('#editDevelopmentalPlanWrapper').html(response.developmentalPlanHtml);
                    populateADLCategories('editCategorySelect', 'editItemSelect', response.editCategory,
                        response.editSkill);
                    $('#editADLGaols').modal('show');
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

        // submit add health record edit form
        $(document).ready(function() {
            $(document).on('submit', '#editDevelopmentalPlanForm', function(e) {
                e.preventDefault();
                if ($('#editCategorySelect').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Select Category To Continue',
                        pos: 'bottom-center'
                    });
                    $('#editCategorySelect').focus();
                } else {
                    var formData = new FormData($(this)[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('update_developmental_plans') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            new Notify({
                                status: 'success',
                                title: 'Developmental Plan Updated',
                                text: 'Developmental Plan Updated Successfully',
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
                                'editADLGaols'); // replace with your modal's actual ID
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

    {{-- start collaboration functionality --}}
    <script>
        $(document).ready(function() {
            $(document).on('click', '.addCollaboraterBtn', function() {
                const dpId = $(this).data('dp-id');
                $('#addCollaborater').attr('data-dp-id', dpId);
            });
        })

        function searchCollaborater(query) {
            if ($.trim(query) === "") {
                const collaboratersListContainer = $('#collaboratersListingContainer');
                collaboratersListContainer.empty(); // Clear existing content
                return;
            }
            let dpId = $('#addCollaborater').attr('data-dp-id');
            // alert(dpId)
            // console.log($('#addCollaborater').val());
            $.ajax({
                url: `/developmental-plan-collaborater-search`,
                method: 'GET',
                data: {
                    query: query,
                    dpId: dpId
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
                <div class="${item.is_collaborater?"collaboraterAlreadyExists":"addDevelopmentalPlanCollaborater"} w-100 d-flex justify-content-between rounded px-2 py-3 shadow align-items-center mt-2" data-user-id="${item.u_id}" data-dp-id="${item.dp_id}" data-bs-dismiss="modal">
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
            let dpId = $(this).attr('data-dp-id');
            var addCollaboraterModalInstance = new bootstrap.Modal(document.getElementById(
                'addCollaboraterModal'), {
                keyboard: false
            });
            addCollaboraterModalInstance.show();
            $('#confirmAddCollaboraterDevelopmentalPlan').attr('data-dp-id', dpId);
            $('#confirmAddCollaboraterDevelopmentalPlan').attr('data-user-id', userId);

        })
        $(document).on('click', '#confirmAddCollaboraterDevelopmentalPlan', function() {
            let userId = $(this).attr('data-user-id');
            let dpId = $(this).attr('data-dp-id');
            $.ajax({
                url: `{{ route('add_developmental_plan_collaborater') }}`, // endpoint for adding  the event eventHost
                type: 'POST',
                data: {
                    userId: userId, // Pass the userId
                    dpId: dpId, // Pass the hr ID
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
                let dpId = $(this).attr('data-dp-id');
                $.ajax({
                    type: "GET",
                    url: `/get-collaborations-developmental-plan`,
                    data: {
                        _token: '{{ csrf_token() }}',
                        dpId: dpId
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
                let dpId = $(this).attr('data-dp-id');
                $('#commentForm').attr('data-dp-id', dpId);
                var vcModalElement = document.getElementById(
                    'CommentsModal'); // replace with your modal's actual ID
                var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                    vcModalElement);
                vcModalInstance.show();
                $.ajax({
                    type: "GET",
                    url: `/get-developmental-plan-comments/${dpId}`,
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
                if ($('#dpcmt_desc').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Comments',
                        pos: 'bottom-center'
                    });
                    $('#dpcmt_desc').focus();
                } else {
                    let dpId = $(this).attr('data-dp-id');
                    console.log(dpId)
                    var formData = new FormData($(this)[0]);
                    $.ajax({
                        type: "post",
                        url: `/add-developmental-plan-comments/${dpId}`,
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
                let replyToComment = $(this).attr('data-dpcmt-desc');
                let dpId = $(this).attr('data-dp-id');
                console.log(dpId)
                $('#replyCmt').attr('data-dp-id', dpId);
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
                let dpId = $(this).attr('data-dp-id');
                $.ajax({
                    type: "post",
                    url: `/add-developmental-plan-comments/${dpId}`,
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
