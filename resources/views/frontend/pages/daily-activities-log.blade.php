@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Activity Logs
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">Activity Logs
                    </a>

                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-md-12">
                <div class="card-body ongoing-cards d-flex flex-wrap justify-content-between gap-2 ps-0 pe-0 mb-3">
                    <div class="d-flex ongoing-card pink w-310">
                        <div class="image-box">
                            <img src="{{ asset('assets-frontend/img/team/team-1.jpg') }}" alt="">
                        </div>
                        <div class="text-content">
                            <h5 class="mb-1">Sawan kumar Achary</h5>
                            <span class="mb-0  common-pills2 w-auto">Self</span>
                            <p class="fs-13 mb-0">On-Goings <span>(20)</span></p>
                            <p class="fs-13 mb-0">Past <span>(20)</span></p>
                        </div>
                    </div>
                    <div class="d-flex ongoing-card pink w-310">
                        <div class="image-box">
                            <img src="{{ asset('assets-frontend/img/team/team-5.jpg') }}" alt="">
                        </div>
                        <div class="text-content">
                            <h5 class="mb-1 ">Debarchan Dash</h5>
                            <span class="mb-0  common-pills2 w-auto">Dependant1</span>
                            <p class="fs-13 mb-0">On-Goings <span>(20)</span></p>
                            <p class="fs-13 mb-0">Past <span>(20)</span></p>
                        </div>
                    </div>
                    <div class="d-flex ongoing-card active pink w-310">
                        <div class="image-box">
                            <img src="{{ asset('assets-frontend/img/team/team-4.jpg') }}" alt="">
                        </div>
                        <div class="text-content">
                            <h5 class="mb-1 ">Tapan kumar Swain</h5>
                            <span class="mb-0  common-pills2 w-auto">Dependant2</span>
                            <p class="fs-13 mb-0">On-Goings <span>(20)</span></p>
                            <p class="fs-13 mb-0">Past <span>(20)</span></p>
                        </div>
                    </div>
                    <div class="d-flex ongoing-card pink w-310">
                        <div class="image-box">
                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                        </div>
                        <div class="text-content">
                            <h5 class="mb-1 ">Subhendu Pattnaik</h5>
                            <span class="mb-0  common-pills2 w-auto">Dependant3</span>
                            <p class="fs-13 mb-0">On-Goings <span>(20)</span></p>
                            <p class="fs-13 mb-0">Past <span>(20)</span></p>
                        </div>
                    </div>

                </div>
                {{-- <div class="tab-content"> --}}
                {{-- <div class="tab-pane fade active show" id="Uploads" role="tabpanel" aria-labelledby="myreview-tab"> --}}
                <div class="p-2 ongoing-active-tab">
                    <div class="ongoing-card-heading p-2">
                        <h3 class="mb-0">Sawan Kumar Achary</h3>
                        <span class="common-pills2">Self</span>
                    </div>
                    <div
                        class="Publish-your-article db-box-card-shadow d-flex justify-content-between align-items-center p-3 mb-3 mt-1 bg-blue2">
                        <div class="publish-article">
                            <h3 class="">Add Activity Logs</h3>
                            <p class=" w-500">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nisi, et
                            </p>
                        </div>
                        <p class="default-btn mb-1 text-center  m-0   he-50" data-bs-toggle="modal"
                            data-bs-target="#addRecord">+ Add Activity Logs <span>(Sawan)</span>
                        </p>
                    </div>
                    <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                        <div class="left-heading d-flex align-items-center gap-2">

                            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                <select class="d-block mt-2 mb-2 height-30">
                                    <option value="latest first" selected>Select Name</option>
                                    <option value="latest first">Srinath Shitikantha</option>
                                    <option value="latest first">Sawan kumar achary</option>

                                </select>
                            </div>

                            <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                        </div>
                        <div class="rp d-flex justify-content-end align-items-center gap-3">

                            <div class="right-heading d-flex align-items-center gap-2">
                                {{-- <p class="w-600 mb-0">From: </p>
                                <input type="date" class="form-control height-30 border-1p me-3" id="pure-date" aria-describedby="date-design-prepend">
                                <p class="w-600 mb-0">To: </p> --}}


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
                    <div class="custom-new-table">
                        <div class="table-responsive">
                            <table class="table table-hover table-center mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th>Date
                                        </th>
                                        <th>Sleep Tracker
                                        </th>
                                        <th>Diet & Nutrition</th>
                                        <th>Play & Physical Activity</th>
                                        <th>Therapy & Educational Sessions
                                        </th>
                                        <th>Critical Incidents
                                        </th>


                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span>21 Mar 2024</span></a>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#SleepTracker">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Diet_Nutrition">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Play_PhysicalActivity">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Therapy_EducationalSessions">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Critical_Incidents">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>


                                        <td>
                                            <div class="d-flex align-items-center  gap-1 justify-content-evenly">
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="View">
                                                    <i class="fa fa-file-text"></i>
                                                </p>

                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Share">
                                                    <i class="fa fa-share-alt"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Collaborate">
                                                    <i class="fa fa-user-plus"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </p>


                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Download">
                                                    <i class="fa fa-download"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Deactivate">
                                                    <i class="fa fa-ban"></i>
                                                </p>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span>21 Mar 2024</span></a>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#SleepTracker">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Diet_Nutrition">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Play_PhysicalActivity">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Therapy_EducationalSessions">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Critical_Incidents">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center  gap-1 justify-content-evenly">
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="View">
                                                    <i class="fa fa-file-text"></i>
                                                </p>

                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Share">
                                                    <i class="fa fa-share-alt"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Collaborate">
                                                    <i class="fa fa-user-plus"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </p>

                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Download">
                                                    <i class="fa fa-download"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Deactivate">
                                                    <i class="fa fa-ban"></i>
                                                </p>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span>21 Mar 2024</span></a>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#SleepTracker">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Diet_Nutrition">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Play_PhysicalActivity">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Therapy_EducationalSessions">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Critical_Incidents">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center  gap-1 justify-content-evenly">
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="View">
                                                    <i class="fa fa-file-text"></i>
                                                </p>

                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Share">
                                                    <i class="fa fa-share-alt"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Collaborate">
                                                    <i class="fa fa-user-plus"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </p>


                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Download">
                                                    <i class="fa fa-download"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Deactivate">
                                                    <i class="fa fa-ban"></i>
                                                </p>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span>21 Mar 2024</span></a>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#SleepTracker">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Diet_Nutrition">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Play_PhysicalActivity">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Therapy_EducationalSessions">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Critical_Incidents">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center  gap-1 justify-content-evenly">
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="View">
                                                    <i class="fa fa-file-text"></i>
                                                </p>

                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Share">
                                                    <i class="fa fa-share-alt"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Collaborate">
                                                    <i class="fa fa-user-plus"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </p>


                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Download">
                                                    <i class="fa fa-download"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Deactivate">
                                                    <i class="fa fa-ban"></i>
                                                </p>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span>21 Mar 2024</span></a>
                                        </td>

                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#SleepTracker">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Diet_Nutrition">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Play_PhysicalActivity">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Therapy_EducationalSessions">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                data-bs-target="#Critical_Incidents">
                                                <div class="user-guest-pills d-flex align-items-center">
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest1"
                                                            src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest2"
                                                            src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="user-guest">
                                                        <img class="guest-profile" id="guest3"
                                                            src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                        <span>+99</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center  gap-1 justify-content-evenly">
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="View">
                                                    <i class="fa fa-file-text"></i>
                                                </p>

                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Share">
                                                    <i class="fa fa-share-alt"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Collaborate">
                                                    <i class="fa fa-user-plus"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </p>


                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Download">
                                                    <i class="fa fa-download"></i>
                                                </p>
                                                <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                    title="Deactivate">
                                                    <i class="fa fa-ban"></i>
                                                </p>

                                            </div>
                                        </td>
                                    </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <div class="modal fade flip" id="SleepTracker" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content ">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0"> Sleep Tracker Details</h2>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-2">
                        <div class="all-endorsements d-flex flex-column gap-2">

                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            Start Time </p>
                                        <p class="fs-5 w-500 text-right me-2">10:30 PM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            End Time </p>
                                        <p class="fs-5 w-500 text-right me-2">7:30 AM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Dependant
                                                    1</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            Start Time </p>
                                        <p class="fs-5 w-500 text-right me-2">10:30 PM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            End Time </p>
                                        <p class="fs-5 w-500 text-right me-2">7:30 AM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-start align-items-center gap-2">
                                    <div class="endorsed-image">
                                        <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                    </div>
                                    <div class="endorsed-name">
                                        <p class="mb-0">sawan kumar achary <span class="common-pills2 ">Dependant
                                                2</span></p>

                                    </div>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            Start Time </p>
                                        <p class="fs-5 w-500 text-right me-2">10:30 PM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            End Time </p>
                                        <p class="fs-5 w-500 text-right me-2">7:30 AM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            Start Time </p>
                                        <p class="fs-5 w-500 text-right me-2">10:30 PM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-calendar text-main-color me-1"></i> Sleep
                                            End Time </p>
                                        <p class="fs-5 w-500 text-right me-2">7:30 AM</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade flip" id="Diet_Nutrition" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content ">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0"> Diet & Nutrition Details</h2>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-2">
                        <div class="all-endorsements d-flex flex-column gap-2">

                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-coffee text-main-color me-1"></i>
                                            Meals Taken </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Breakfast,</span> <span>Lunch</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-stethoscope text-main-color me-1"></i> Appetite</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>

                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-2 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Food & Beverages
                                            Consumed </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Any Food Refusals /
                                            Cravings? </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}" alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-coffee text-main-color me-1"></i>
                                            Meals Taken </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Breakfast,</span> <span>Lunch</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-stethoscope text-main-color me-1"></i> Appetite</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>

                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-2 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Food & Beverages
                                            Consumed </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Any Food Refusals /
                                            Cravings? </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-coffee text-main-color me-1"></i> Meals Taken </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Breakfast,</span> <span>Lunch</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-stethoscope text-main-color me-1"></i> Appetite</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>

                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-2 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Food & Beverages
                                            Consumed </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Any Food Refusals /
                                            Cravings? </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-coffee text-main-color me-1 "></i> Meals Taken </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Breakfast,</span> <span>Lunch,</span>
                                            <span>Tiffin,</span> <span>Dinner</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-stethoscope text-main-color me-1"></i> Appetite</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Overall Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i class="fa fa-bed text-main-color me-1"></i>
                                            Quality of
                                            Sleep</p>
                                        <p class="fs-5 w-500 text-right me-2">Good</p>

                                    </div>

                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-2 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Food & Beverages
                                            Consumed </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-sticky-note text-main-color me-1"></i> Any Food Refusals /
                                            Cravings? </p>

                                        <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur <br>
                                            adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                    </div>
                                </div>
                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade flip" id="Play_PhysicalActivity" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content ">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                                    height="40" width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0">Play & Physical Activity</h2>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-2">
                        <div class="all-endorsements d-flex flex-column gap-2">

                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Type of Activity </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Indoor Play</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Socialization</p>
                                        <p class="fs-5 w-500 text-right me-2">Self Play</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-superpowers text-main-color me-1"></i> Energy Levels</p>
                                        <p class="fs-5 w-500 text-right me-2">Hyperactive</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Type of Activity </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Indoor Play</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Socialization</p>
                                        <p class="fs-5 w-500 text-right me-2">Self Play</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-superpowers text-main-color me-1"></i> Energy Levels</p>
                                        <p class="fs-5 w-500 text-right me-2">Hyperactive</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Type of Activity </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Indoor Play</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Socialization</p>
                                        <p class="fs-5 w-500 text-right me-2">Self Play</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-superpowers text-main-color me-1"></i> Energy Levels</p>
                                        <p class="fs-5 w-500 text-right me-2">Hyperactive</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Type of Activity </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Indoor Play</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Socialization</p>
                                        <p class="fs-5 w-500 text-right me-2">Self Play</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-superpowers text-main-color me-1"></i> Energy Levels</p>
                                        <p class="fs-5 w-500 text-right me-2">Hyperactive</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Type of Activity </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Indoor Play</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Socialization</p>
                                        <p class="fs-5 w-500 text-right me-2">Self Play</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-superpowers text-main-color me-1"></i> Energy Levels</p>
                                        <p class="fs-5 w-500 text-right me-2">Hyperactive</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-between align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Type of Activity </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Indoor Play</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Socialization</p>
                                        <p class="fs-5 w-500 text-right me-2">Self Play</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-superpowers text-main-color me-1"></i> Energy Levels</p>
                                        <p class="fs-5 w-500 text-right me-2">Hyperactive</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>




                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade flip" id="Therapy_EducationalSessions" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content ">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                                    height="40" width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0">Therapy & Educational Sessions</h2>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-2">
                        <div class="all-endorsements d-flex flex-column gap-2">

                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Sessions Attended </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Speech
                                                Therapy</span><span>Occupational Therapy</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Child’s Response</p>
                                        <p class="fs-5 w-500 text-right me-2">Highly Engaged</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>

                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Sessions Attended </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Speech
                                                Therapy</span><span>Occupational Therapy</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Child’s Response</p>
                                        <p class="fs-5 w-500 text-right me-2">Highly Engaged</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>

                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Sessions Attended </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Speech
                                                Therapy</span><span>Occupational Therapy</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Child’s Response</p>
                                        <p class="fs-5 w-500 text-right me-2">Highly Engaged</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>

                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Sessions Attended </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Speech
                                                Therapy</span><span>Occupational Therapy</span>
                                        </p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-handshake-o text-main-color me-1"></i> Child’s Response</p>
                                        <p class="fs-5 w-500 text-right me-2">Highly Engaged</p>

                                    </div>
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-clock-o text-main-color me-1"></i> Duration</p>
                                        <p class="fs-5 w-500 text-right me-2">
                                            < 15 min </p>

                                    </div>

                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-smile-o text-main-color me-1"></i> Mood during
                                            activity </p>

                                        <div class="d-flex align-items-center gap-1 justify-content-end">
                                            <img class="width-19" src="{{ asset('assets-frontend/img/Happy.png') }}"
                                                alt="">
                                            <p class="fs-5 w-500 text-right me-2">Happy</p>
                                        </div>

                                    </div>


                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>





                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade flip" id="Critical_Incidents" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content ">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                                    height="40" width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0">Critical Incidents</h2>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-2">
                        <div class="all-endorsements d-flex flex-column gap-2">

                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Attention Required </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Urgent</span>
                                        </p>

                                    </div>



                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Attention Required </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Urgent</span>
                                        </p>

                                    </div>



                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Attention Required </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Urgent</span>
                                        </p>

                                    </div>



                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="d-flex flex-column mb-2 p-3 shadow3 mx-2 mt-2 border-1p rounded">
                                <div class="d-flex justify-content-between align-items-center">


                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                        <div class="endorsed-image">
                                            <img src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                                                alt="">
                                        </div>
                                        <div class="endorsed-name">
                                            <p class="mb-0">sawan kumar achary <span class="common-pills2">Self</span>
                                            </p>

                                        </div>
                                    </div>
                                    <p class="text-muted fs-13 mb-0"><i class="fa fa-clock-o me-2"></i><span>10:30
                                            AM</span> </p>
                                </div>
                                <div
                                    class="d-flex flex-wrap justify-content-start align-items-center gap-3 Activity-logs-modal-cards mt-2">
                                    <div class="individual-data-card shadow2 px-2 py-1 bg-blue2">
                                        <p class="fs-12 mb-1 text-muted"><i
                                                class="fa fa-soccer-ball-o text-main-color me-1"></i>
                                            Attention Required </p>
                                        <p class="fs-5 w-500 text-right me-2"><span>Urgent</span>
                                        </p>

                                    </div>



                                </div>

                                <div class="row  Activity-logs-modal-cards  mt-2">
                                    <div class="col-lg-3 ps-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-video-camera text-main-color me-1"></i> Upload Media </p>
                                            <div class="text-end cursor-pointer">
                                                <img class="w-45 he-40"
                                                    src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}">
                                            </div>


                                        </div>
                                    </div>
                                    <div class="col-lg-9 pe-0">
                                        <div class="individual-data-card shadow2 px-2 py-1 bg-blue2 he-75">
                                            <p class="fs-12 mb-1 text-muted"><i
                                                    class="fa fa-sticky-note text-main-color me-1"></i> Notes </p>

                                            <p class="fs-13 w-500  me-2 ">Lorem, ipsum dolor sit amet consectetur
                                                adipisicing elit. Totam, kdajfbe feif eq fkq quam!</p>

                                        </div>
                                    </div>

                                </div>


                            </div>






                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade " id="addRecord" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-max">
                <div class="modal-content">
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">

                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                                    height="40" width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0"> Add Activity Logs
                                </h2>
                                <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                    Iusto voluptatibus.</span>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body ">

                        <div class="card-body ps-0 pe-0">
                            <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
                                <li class="nav-item  " role="presentation">
                                    <a class="nav-link active" id="Sleep-Tracker" data-bs-toggle="tab"
                                        href="#SleepTracker" role="tab" aria-controls="SleepTracker"
                                        aria-selected="true"><i class="fa fa-bed me-2"></i>Sleep Tracker</a>
                                </li>
                                <li class="nav-item  " role="presentation">
                                    <a class="nav-link" id="Diet-Nutrition" data-bs-toggle="tab"
                                        href="#DietNutrition" role="tab" aria-controls="DietNutrition"
                                        aria-selected="false" tabindex="-1"><i class="fa fa-spoon me-2"></i>Diet &
                                        Nutrition </a>
                                </li>
                                <li class="nav-item  " role="presentation">
                                    <a class="nav-link" id="Play-Physical-Activity" data-bs-toggle="tab"
                                        href="#PlayPhysicalActivity" role="tab"
                                        aria-controls="PlayPhysicalActivity" aria-selected="false" tabindex="-1"><i
                                            class="fa fa-futbol-o me-2"></i>Play
                                        & Physical Activity </a>
                                </li>
                                <li class="nav-item  " role="presentation">
                                    <a class="nav-link" id="Therapy-Education-Sessions" data-bs-toggle="tab"
                                        href="#TherapyEducationSessions" role="tab"
                                        aria-controls="TherapyEducationSessions" aria-selected="false"
                                        tabindex="-1"><i class="fa fa-stethoscope me-2"></i>Therapy & Education
                                        Sessions </a>
                                </li>
                                <li class="nav-item  " role="presentation">
                                    <a class="nav-link" id="Critical-Incidents" data-bs-toggle="tab"
                                        href="#CriticalIncidents" role="tab" aria-controls="CriticalIncidents"
                                        aria-selected="false" tabindex="-1"><i class="fa fa-shield me-2"></i>Critical
                                        Incidents </a>
                                </li>


                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="SleepTracker" role="tabpanel"
                                aria-labelledby="myreview-tab">
                                <div class="Sleep-Tracker">
                                    <form action="">
                                        <div class="row">
                                            <div class="col-lg-7 col-md-12 com-sm-12">
                                                <div class="row">


                                                    <div class="col-xl-12  col-lg-12 col-sm-12 mb-3 px-0">
                                                        <div class="row">
                                                            <div class="col-lg-6 ps-0">
                                                                <div class="row">
                                                                    <div class="col-7 px-0">
                                                                        <div class="form-group ">
                                                                            <label for="card-value"> Sleep Start
                                                                                Time</label>
                                                                            <input type="time" class="form-control"
                                                                                id="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-5 px-0">
                                                                        <div class="form-group mb-3">
                                                                            <label for="card-value">AM / PM</label>
                                                                            <select class="form-select d-block ps-2"
                                                                                id="card-value">

                                                                                <option selected> AM/PM</option>
                                                                                <option>AM</option>
                                                                                <option>PM</option>

                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 pe-0">
                                                                <div class="row">

                                                                    <div class="col-7 px-0">
                                                                        <div class="form-group ">
                                                                            <label for="card-value"> Sleep End
                                                                                Time</label>
                                                                            <input type="time" class="form-control"
                                                                                id="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-5 px-0">
                                                                        <div class="form-group mb-3">
                                                                            <label for="card-value">AM /
                                                                                PM</label>
                                                                            <select class="form-select d-block ps-2"
                                                                                id="card-value">

                                                                                <option selected> AM/PM
                                                                                </option>
                                                                                <option>AM</option>
                                                                                <option>PM</option>

                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="col-xl-12 col-lg-12 col-sm-12 px-0">
                                                        <div class="form-group mb-3">
                                                            <label for="card-value">Quality of Sleep</label>
                                                            <select class="form-select d-block" id="card-value">

                                                                <option selected>Select Type</option>
                                                                <option>Good</option>
                                                                <option>Disturbed</option>
                                                                <option>Interrupted</option>
                                                                <option>Insomnia</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-xl-5 col-lg-5 col-sm-12  ">
                                                <label for="card-value">Overall Mood during activity</label>
                                                <div
                                                    class="d-flex flex-wrap justify-content-start align-items-center  mood-reactions-input">
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer active d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Happy.png') }}"
                                                            alt="">
                                                        <p class="mb-1  fs-13">Happy</p>
                                                    </div>
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Calm.png') }}"
                                                            style="opacity: 1.3" alt="">
                                                        <p class="mb-1  fs-13">Calm</p>
                                                    </div>
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Focused.png') }}"
                                                            alt="">
                                                        <p class="mb-1  fs-13">Focused</p>
                                                    </div>
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Quite.png') }}"
                                                            style="opacity: .7" alt="">
                                                        <p class="mb-1  fs-13">Qiute</p>
                                                    </div>
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Restless.png') }}"
                                                            alt="">
                                                        <p class="mb-1  fs-13">Restless</p>
                                                    </div>
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Upset.png') }}"
                                                            alt="">
                                                        <p class="mb-1  fs-13">Upset</p>
                                                    </div>
                                                    <div
                                                        class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                        <img src=" {{ asset('assets-frontend/img/Meltdown.png') }}"
                                                            style="opacity: .7" alt="">
                                                        <p class="mb-1  fs-13">Meltdown</p>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-12">
                                                <div class="form-group mb-3">
                                                    <label for="">Notes (Optional) </label>
                                                    <textarea name="" id="" cols="30" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <h5 class="fs-14 mb-1">Upload Media <span
                                                        class="text-primary">(Optional)</span></h5>
                                                <p class="text-muted">Photo/video of activity</p>
                                                <div class="filepond--root filepond filepond-input-multiple filepond--hopper"
                                                    id="blog_image" data-style-button-remove-item-position="left"
                                                    data-style-button-process-item-position="right"
                                                    data-style-load-indicator-position="right"
                                                    data-style-progress-indicator-position="right"
                                                    data-style-button-remove-item-align="false" style="height: 76px;">
                                                    <input class="filepond--browser" type="file"
                                                        id="filepond--browser-7p8wlw2qw" name="blog_image"
                                                        aria-controls="filepond--assistant-7p8wlw2qw"
                                                        aria-labelledby="filepond--drop-label-7p8wlw2qw"
                                                        accept="image/*"><a class="filepond--credits"
                                                        aria-hidden="true" href="https://pqina.nl/" target="_blank"
                                                        rel="noopener noreferrer"
                                                        style="transform: translateY(68px);">Powered by PQINA</a>
                                                    <div class="filepond--drop-label"
                                                        style="transform: translate3d(0px, 0px, 0px); opacity: 1;"><label
                                                            for="filepond--browser-7p8wlw2qw"
                                                            id="filepond--drop-label-7p8wlw2qw" aria-hidden="true">Drag
                                                            &amp; Drop your files or <span class="filepond--label-action"
                                                                tabindex="0">Browse</span></label></div>
                                                    <div class="filepond--list-scroller"
                                                        style="transform: translate3d(0px, 0px, 0px);">
                                                        <ul class="filepond--list" role="list"></ul>
                                                    </div>
                                                    <div class="filepond--panel filepond--panel-root"
                                                        data-scalable="true">
                                                        <div class="filepond--panel-top filepond--panel-root"></div>
                                                        <div class="filepond--panel-center filepond--panel-root"
                                                            style="transform: translate3d(0px, 8px, 0px) scale3d(1, 0.6, 1);">
                                                        </div>
                                                        <div class="filepond--panel-bottom filepond--panel-root"
                                                            style="transform: translate3d(0px, 68px, 0px);"></div>
                                                    </div><span class="filepond--assistant"
                                                        id="filepond--assistant-7p8wlw2qw" role="status"
                                                        aria-live="polite" aria-relevant="additions"></span>
                                                    <div class="filepond--drip"></div>
                                                    <fieldset class="filepond--data"></fieldset>
                                                </div>
                                                <input type="file" class="image-upload" name="image_upload"
                                                    id="image_field" hidden="">
                                            </div>

                                            <div class="col-lg-12">

                                                <button class="default-btn float-end">Submit</button>
                                            </div>


                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="DietNutrition" role="tabpanel"
                                aria-labelledby="givereview-tab">
                                <div class="addRecord-form">
                                    <div class="row">
                                        <div class="col-lg-12 px-0">
                                            <div class="row">
                                                <div class="col-xl-7 col-lg-7 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-xl-6  col-lg-6 col-sm-12 mb-3 ps-0">

                                                            <label for="card-value">Meals Taken </label>

                                                            <div class="dropdown dropdown-checkbox2  "
                                                                data-control="checkbox-dropdown">
                                                                <label
                                                                    class="dropdown-label  he-50 py-3 input-color   fs-14 rounded"
                                                                    id="form-dropdown">Meals Taken</label>

                                                                <div class="dropdown-list w-100">
                                                                    <label class="dropdown-option">
                                                                        <input type="checkbox" name="dropdown-group"
                                                                            value="neuro-diverse-indivisuals" />
                                                                        Breakfast
                                                                    </label>
                                                                    <label class="dropdown-option">
                                                                        <input type="checkbox" name="dropdown-group"
                                                                            value="parents-and-care-givers" />
                                                                        Lunch
                                                                    </label>
                                                                    <label class="dropdown-option">
                                                                        <input type="checkbox" name="dropdown-group"
                                                                            value="parents-and-care-givers" />
                                                                        Snack
                                                                    </label>
                                                                    <label class="dropdown-option">
                                                                        <input type="checkbox" name="dropdown-group"
                                                                            value="parents-and-care-givers" />
                                                                        Dinner
                                                                    </label>




                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6  col-lg-6 col-sm-12 mb-3 pe-0">
                                                            <div class="form-group mb-3">
                                                                <label for="card-value">Appetite: Dropdown </label>
                                                                <select class="form-select d-block" id="card-value">

                                                                    <option>Select Type</option>
                                                                    <option>Good</option>
                                                                    <option>Moderate</option>
                                                                    <option>Poor</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-12 col-lg-12 col-sm-12 px-0">
                                                            <div class="form-group mb-3">
                                                                <label for="">Food & Beverages Consumed</label>
                                                                <input type="text" class="form-control"
                                                                    id=""
                                                                    placeholder="Enter Food & Beverages Consumed">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-5 col-lg-5 col-sm-12   pe-0">
                                                    <label for="card-value">Overall Mood during activity</label>
                                                    <div
                                                        class="d-flex flex-wrap justify-content-start align-items-center  mood-reactions-input">
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer active d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Happy.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Happy</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Calm.png') }}"
                                                                style="opacity: 1.3" alt="">
                                                            <p class="mb-1  fs-13">Calm</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Focused.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Focused</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Quite.png') }}"
                                                                style="opacity: .7" alt="">
                                                            <p class="mb-1  fs-13">Qiute</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Restless.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Restless</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Upset.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Upset</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Meltdown.png') }}"
                                                                style="opacity: .7" alt="">
                                                            <p class="mb-1  fs-13">Meltdown</p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="">Any Food Refusals / Cravings?</label>
                                                <input type="text" class="form-control" id=""
                                                    placeholder="Enter Food Refusals / Cravings">
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 mb-3">
                                            <div class="form-group mb-1">
                                                <label for="">Notes (Optional)</label>
                                                <textarea name="" id="" cols="30" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <h5 class="fs-14 mb-1">Upload Media <span
                                                    class="text-primary">(Optional)</span></h5>
                                            <p class="text-muted">Photo/video of activity</p>
                                            <div class="filepond--root filepond filepond-input-multiple filepond--hopper"
                                                id="blog_image" data-style-button-remove-item-position="left"
                                                data-style-button-process-item-position="right"
                                                data-style-load-indicator-position="right"
                                                data-style-progress-indicator-position="right"
                                                data-style-button-remove-item-align="false" style="height: 76px;">
                                                <input class="filepond--browser" type="file"
                                                    id="filepond--browser-7p8wlw2qw" name="blog_image"
                                                    aria-controls="filepond--assistant-7p8wlw2qw"
                                                    aria-labelledby="filepond--drop-label-7p8wlw2qw" accept="image/*"><a
                                                    class="filepond--credits" aria-hidden="true"
                                                    href="https://pqina.nl/" target="_blank" rel="noopener noreferrer"
                                                    style="transform: translateY(68px);">Powered by PQINA</a>
                                                <div class="filepond--drop-label"
                                                    style="transform: translate3d(0px, 0px, 0px); opacity: 1;"><label
                                                        for="filepond--browser-7p8wlw2qw"
                                                        id="filepond--drop-label-7p8wlw2qw" aria-hidden="true">Drag
                                                        &amp; Drop your files or <span class="filepond--label-action"
                                                            tabindex="0">Browse</span></label></div>
                                                <div class="filepond--list-scroller"
                                                    style="transform: translate3d(0px, 0px, 0px);">
                                                    <ul class="filepond--list" role="list"></ul>
                                                </div>
                                                <div class="filepond--panel filepond--panel-root" data-scalable="true">
                                                    <div class="filepond--panel-top filepond--panel-root"></div>
                                                    <div class="filepond--panel-center filepond--panel-root"
                                                        style="transform: translate3d(0px, 8px, 0px) scale3d(1, 0.6, 1);">
                                                    </div>
                                                    <div class="filepond--panel-bottom filepond--panel-root"
                                                        style="transform: translate3d(0px, 68px, 0px);"></div>
                                                </div><span class="filepond--assistant"
                                                    id="filepond--assistant-7p8wlw2qw" role="status"
                                                    aria-live="polite" aria-relevant="additions"></span>
                                                <div class="filepond--drip"></div>
                                                <fieldset class="filepond--data"></fieldset>
                                            </div>
                                            <input type="file" class="image-upload" name="image_upload"
                                                id="image_field" hidden="">
                                        </div>

                                        <div class="col-lg-12">

                                            <button class="default-btn float-end">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="PlayPhysicalActivity" role="tabpanel"
                                aria-labelledby="givereview-tab">
                                <div class="addRecord-form">
                                    <div class="row">
                                        <div class="col-lg-12 px-0 ">
                                            <div class="row">
                                                <div class="col-xl-7  col-lg-7 col-md-12 col-sm-12  ">
                                                    <div class="row">
                                                        <div class="col-lg-6 ps-0">
                                                            <div class="form-group mb-3">
                                                                <label for="card-value">Type of Activity</label>
                                                                <select class="form-select d-block" id="card-value">

                                                                    <option>Select Type</option>
                                                                    <option>Indoor Play</option>
                                                                    <option>Outdoor Play</option>
                                                                    <option>Sensory Play</option>
                                                                    <option>Other</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6  col-lg-6  col-md-6 col-sm-12 mb-3 pe-0">
                                                            <div class="form-group mb-3">
                                                                <label for="card-value">Socialization </label>
                                                                <select class="form-select d-block" id="card-value">

                                                                    <option>Select Type</option>
                                                                    <option>Self Play</option>
                                                                    <option>Group Activity</option>
                                                                    <option>Mixed</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">

                                                        <div class="col-xl-6  col-lg-6 col-sm-12 mb-3 ps-0">
                                                            <div class="form-group mb-3">
                                                                <label for="card-value">Duration </label>
                                                                <select class="form-select d-block" id="card-value">

                                                                    <option>Select Duration</option>
                                                                    <option>
                                                                        < 15 min </option>
                                                                    <option> 15-30 min</option>
                                                                    <option> > 30 min</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6  col-lg-6 col-sm-12 mb-3 pe-0">
                                                            <div class="form-group mb-3">
                                                                <label for="card-value">Energy Levels</label>
                                                                <select class="form-select d-block" id="card-value">

                                                                    <option>Select Duration</option>
                                                                    <option>Hyperactive</option>
                                                                    <option>Normal</option>
                                                                    <option>Low</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 ">
                                                    <label for="card-value">Overall Mood during activity</label>
                                                    <div
                                                        class="d-flex flex-wrap justify-content-start align-items-center  mood-reactions-input">
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer active d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Happy.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Happy</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Calm.png') }}"
                                                                style="opacity: 1.3" alt="">
                                                            <p class="mb-1  fs-13">Calm</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Focused.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Focused</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Quite.png') }}"
                                                                style="opacity: .7" alt="">
                                                            <p class="mb-1  fs-13">Qiute</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Restless.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Restless</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Upset.png') }}"
                                                                alt="">
                                                            <p class="mb-1  fs-13">Upset</p>
                                                        </div>
                                                        <div
                                                            class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                            <img src=" {{ asset('assets-frontend/img/Meltdown.png') }}"
                                                                style="opacity: .7" alt="">
                                                            <p class="mb-1  fs-13">Meltdown</p>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>





                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-group mb-3">
                                                <label for="">Notes (Optional) </label>
                                                <textarea name="" id="" cols="30" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <h5 class="fs-14 mb-1">Upload Media <span
                                                    class="text-primary">(Optional)</span></h5>
                                            <p class="text-muted">Photo/video of activity</p>
                                            <div class="filepond--root filepond filepond-input-multiple filepond--hopper"
                                                id="blog_image" data-style-button-remove-item-position="left"
                                                data-style-button-process-item-position="right"
                                                data-style-load-indicator-position="right"
                                                data-style-progress-indicator-position="right"
                                                data-style-button-remove-item-align="false" style="height: 76px;">
                                                <input class="filepond--browser" type="file"
                                                    id="filepond--browser-7p8wlw2qw" name="blog_image"
                                                    aria-controls="filepond--assistant-7p8wlw2qw"
                                                    aria-labelledby="filepond--drop-label-7p8wlw2qw" accept="image/*"><a
                                                    class="filepond--credits" aria-hidden="true"
                                                    href="https://pqina.nl/" target="_blank" rel="noopener noreferrer"
                                                    style="transform: translateY(68px);">Powered by PQINA</a>
                                                <div class="filepond--drop-label"
                                                    style="transform: translate3d(0px, 0px, 0px); opacity: 1;"><label
                                                        for="filepond--browser-7p8wlw2qw"
                                                        id="filepond--drop-label-7p8wlw2qw" aria-hidden="true">Drag
                                                        &amp; Drop your files or <span class="filepond--label-action"
                                                            tabindex="0">Browse</span></label></div>
                                                <div class="filepond--list-scroller"
                                                    style="transform: translate3d(0px, 0px, 0px);">
                                                    <ul class="filepond--list" role="list"></ul>
                                                </div>
                                                <div class="filepond--panel filepond--panel-root" data-scalable="true">
                                                    <div class="filepond--panel-top filepond--panel-root"></div>
                                                    <div class="filepond--panel-center filepond--panel-root"
                                                        style="transform: translate3d(0px, 8px, 0px) scale3d(1, 0.6, 1);">
                                                    </div>
                                                    <div class="filepond--panel-bottom filepond--panel-root"
                                                        style="transform: translate3d(0px, 68px, 0px);"></div>
                                                </div><span class="filepond--assistant"
                                                    id="filepond--assistant-7p8wlw2qw" role="status"
                                                    aria-live="polite" aria-relevant="additions"></span>
                                                <div class="filepond--drip"></div>
                                                <fieldset class="filepond--data"></fieldset>
                                            </div>
                                            <input type="file" class="image-upload" name="image_upload"
                                                id="image_field" hidden="">
                                        </div>

                                        <div class="col-lg-12">

                                            <button class="default-btn float-end">Submit</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="TherapyEducationSessions" role="tabpanel"
                                aria-labelledby="givereview-tab">
                                <div class="addRecord-form">
                                    <form action="">

                                        <div class="row">
                                            <div class="col-lg-12 px-0">
                                                <div class="row">
                                                    <div class="col-lg-7 col-lg-5 col-md-12 col-sm-12 ">
                                                        <div class="row">
                                                            <div class="col-xl-6  col-lg-6 col-sm-12 mb-3 ps-0">
                                                                <label for="card-value">Sessions Attended</label>

                                                                <div class="dropdown dropdown-checkbox2  "
                                                                    data-control="checkbox-dropdown">
                                                                    <label
                                                                        class="dropdown-label  he-50 py-3 input-color   fs-14 rounded"
                                                                        id="form-dropdown">Select Sessions
                                                                        Attended</label>

                                                                    <div class="dropdown-list w-100">
                                                                        <label class="dropdown-option">
                                                                            <input type="checkbox" name="dropdown-group"
                                                                                value="neuro-diverse-indivisuals" />
                                                                            Speech Therapy
                                                                        </label>
                                                                        <label class="dropdown-option">
                                                                            <input type="checkbox" name="dropdown-group"
                                                                                value="parents-and-care-givers" />
                                                                            Occupational Therapy
                                                                        </label>
                                                                        <label class="dropdown-option">
                                                                            <input type="checkbox" name="dropdown-group"
                                                                                value="parents-and-care-givers" />
                                                                            Special Education
                                                                        </label>
                                                                        <label class="dropdown-option">
                                                                            <input type="checkbox" name="dropdown-group"
                                                                                value="parents-and-care-givers" />
                                                                            ABA
                                                                        </label>
                                                                        <label class="dropdown-option">
                                                                            <input type="checkbox" name="dropdown-group"
                                                                                value="parents-and-care-givers" />
                                                                            Group Therapy
                                                                        </label>
                                                                        <label class="dropdown-option">
                                                                            <input type="checkbox" name="dropdown-group"
                                                                                value="parents-and-care-givers" />
                                                                            Others
                                                                        </label>




                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-6  col-lg-6 col-sm-12 mb-3 pe-0">
                                                                <div class="form-group mb-3">
                                                                    <label for="card-value">Duration of session</label>
                                                                    <select class="form-select d-block" id="card-value">

                                                                        <option>Select Duration</option>
                                                                        <option>
                                                                            < 30 min</option>
                                                                        <option>30–60 min</option>
                                                                        <option>>60 min</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-12  col-lg-12 col-sm-12 mb-3 px-0">
                                                                <div class="form-group mb-3">
                                                                    <label for="card-value">Child’s Response</label>
                                                                    <select class="form-select d-block" id="card-value">

                                                                        <option>Select Response</option>
                                                                        <option>Highly Engaged</option>
                                                                        <option>Moderately Engaged</option>
                                                                        <option>Distracted</option>
                                                                        <option>Resistant</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 ">
                                                        <label for="card-value">Overall Mood during activity</label>
                                                        <div
                                                            class="d-flex flex-wrap justify-content-start align-items-center  mood-reactions-input">
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer active d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Happy.png') }}"
                                                                    alt="">
                                                                <p class="mb-1  fs-13">Happy</p>
                                                            </div>
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Calm.png') }}"
                                                                    style="opacity: 1.3" alt="">
                                                                <p class="mb-1  fs-13">Calm</p>
                                                            </div>
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Focused.png') }}"
                                                                    alt="">
                                                                <p class="mb-1  fs-13">Focused</p>
                                                            </div>
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Quite.png') }}"
                                                                    style="opacity: .7" alt="">
                                                                <p class="mb-1  fs-13">Qiute</p>
                                                            </div>
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Restless.png') }}"
                                                                    alt="">
                                                                <p class="mb-1  fs-13">Restless</p>
                                                            </div>
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Upset.png') }}"
                                                                    alt="">
                                                                <p class="mb-1  fs-13">Upset</p>
                                                            </div>
                                                            <div
                                                                class="mood-reaction text-center cursor-pointer d-flex-justify-content-center align-items-center flex-column gap-2 me-2 mb-2 px-3 pb-2 pt-2 ">
                                                                <img src=" {{ asset('assets-frontend/img/Meltdown.png') }}"
                                                                    style="opacity: .7" alt="">
                                                                <p class="mb-1  fs-13">Meltdown</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                            <div class="col-lg-12 col-md-12">
                                                <div class="form-group mb-3">
                                                    <label for="">Notes (Optional) </label>
                                                    <textarea name="" id="" cols="30" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <h5 class="fs-14 mb-1">Upload Media <span
                                                        class="text-primary">(Optional)</span></h5>
                                                <p class="text-muted">Photo/video of activity</p>
                                                <div class="filepond--root filepond filepond-input-multiple filepond--hopper"
                                                    id="blog_image" data-style-button-remove-item-position="left"
                                                    data-style-button-process-item-position="right"
                                                    data-style-load-indicator-position="right"
                                                    data-style-progress-indicator-position="right"
                                                    data-style-button-remove-item-align="false" style="height: 76px;">
                                                    <input class="filepond--browser" type="file"
                                                        id="filepond--browser-7p8wlw2qw" name="blog_image"
                                                        aria-controls="filepond--assistant-7p8wlw2qw"
                                                        aria-labelledby="filepond--drop-label-7p8wlw2qw"
                                                        accept="image/*"><a class="filepond--credits"
                                                        aria-hidden="true" href="https://pqina.nl/" target="_blank"
                                                        rel="noopener noreferrer"
                                                        style="transform: translateY(68px);">Powered by PQINA</a>
                                                    <div class="filepond--drop-label"
                                                        style="transform: translate3d(0px, 0px, 0px); opacity: 1;"><label
                                                            for="filepond--browser-7p8wlw2qw"
                                                            id="filepond--drop-label-7p8wlw2qw" aria-hidden="true">Drag
                                                            &amp; Drop your files or <span class="filepond--label-action"
                                                                tabindex="0">Browse</span></label></div>
                                                    <div class="filepond--list-scroller"
                                                        style="transform: translate3d(0px, 0px, 0px);">
                                                        <ul class="filepond--list" role="list"></ul>
                                                    </div>
                                                    <div class="filepond--panel filepond--panel-root"
                                                        data-scalable="true">
                                                        <div class="filepond--panel-top filepond--panel-root"></div>
                                                        <div class="filepond--panel-center filepond--panel-root"
                                                            style="transform: translate3d(0px, 8px, 0px) scale3d(1, 0.6, 1);">
                                                        </div>
                                                        <div class="filepond--panel-bottom filepond--panel-root"
                                                            style="transform: translate3d(0px, 68px, 0px);"></div>
                                                    </div><span class="filepond--assistant"
                                                        id="filepond--assistant-7p8wlw2qw" role="status"
                                                        aria-live="polite" aria-relevant="additions"></span>
                                                    <div class="filepond--drip"></div>
                                                    <fieldset class="filepond--data"></fieldset>
                                                </div>
                                                <input type="file" class="image-upload" name="image_upload"
                                                    id="image_field" hidden="">
                                            </div>

                                            <div class="col-lg-12">

                                                <button class="default-btn float-end">Submit</button>
                                            </div>


                                        </div>
                                    </form>

                                </div>
                            </div>
                            <div class="tab-pane fade" id="CriticalIncidents" role="tabpanel"
                                aria-labelledby="givereview-tab">
                                <div class="addRecord-form">
                                    <div class="row">
                                        <div class="col-xl-6  col-lg-6 col-sm-12 mb-3">
                                            <div class="form-group mb-3">
                                                <label for="card-value">Attention Required </label>
                                                <select class="form-select d-block" id="card-value">
                                                    <option>Select Attention</option>
                                                    <option>Urgent</option>
                                                    <option>Normal</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-group mb-3">
                                                <label for="">Notes (Optional) </label>
                                                <textarea name="" id="" cols="30" rows="2"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-2">
                                            <h5 class="fs-14 mb-1">Upload Media <span
                                                    class="text-primary">(Optional)</span></h5>
                                            <p class="text-muted">Photo/video of activity</p>
                                            <div class="filepond--root filepond filepond-input-multiple filepond--hopper"
                                                id="blog_image" data-style-button-remove-item-position="left"
                                                data-style-button-process-item-position="right"
                                                data-style-load-indicator-position="right"
                                                data-style-progress-indicator-position="right"
                                                data-style-button-remove-item-align="false" style="height: 76px;">
                                                <input class="filepond--browser" type="file"
                                                    id="filepond--browser-7p8wlw2qw" name="blog_image"
                                                    aria-controls="filepond--assistant-7p8wlw2qw"
                                                    aria-labelledby="filepond--drop-label-7p8wlw2qw" accept="image/*"><a
                                                    class="filepond--credits" aria-hidden="true"
                                                    href="https://pqina.nl/" target="_blank" rel="noopener noreferrer"
                                                    style="transform: translateY(68px);">Powered by PQINA</a>
                                                <div class="filepond--drop-label"
                                                    style="transform: translate3d(0px, 0px, 0px); opacity: 1;"><label
                                                        for="filepond--browser-7p8wlw2qw"
                                                        id="filepond--drop-label-7p8wlw2qw" aria-hidden="true">Drag
                                                        &amp; Drop your files or <span class="filepond--label-action"
                                                            tabindex="0">Browse</span></label></div>
                                                <div class="filepond--list-scroller"
                                                    style="transform: translate3d(0px, 0px, 0px);">
                                                    <ul class="filepond--list" role="list"></ul>
                                                </div>
                                                <div class="filepond--panel filepond--panel-root" data-scalable="true">
                                                    <div class="filepond--panel-top filepond--panel-root"></div>
                                                    <div class="filepond--panel-center filepond--panel-root"
                                                        style="transform: translate3d(0px, 8px, 0px) scale3d(1, 0.6, 1);">
                                                    </div>
                                                    <div class="filepond--panel-bottom filepond--panel-root"
                                                        style="transform: translate3d(0px, 68px, 0px);"></div>
                                                </div><span class="filepond--assistant"
                                                    id="filepond--assistant-7p8wlw2qw" role="status"
                                                    aria-live="polite" aria-relevant="additions"></span>
                                                <div class="filepond--drip"></div>
                                                <fieldset class="filepond--data"></fieldset>
                                            </div>
                                            <input type="file" class="image-upload" name="image_upload"
                                                id="image_field" hidden="">
                                        </div>
                                        <div class="col-lg-12">

                                            <button class="default-btn float-end">Submit</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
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
    <script>
        const images = document.querySelectorAll('.reaction-input img');
        const result = document.querySelector('.reaction-result');
        const resultImg = document.querySelector('.reaction-result img');

        images.forEach(img => {
            // On click: Show image in result box
            img.addEventListener('click', () => {
                result.innerHTML = '';
                const clone = img.cloneNode(true);
                clone.classList.add('react-result-img');
                result.appendChild(clone);

            });

            // On hover: Grey out all others
            img.addEventListener('mouseenter', () => {
                images.forEach(other => {
                    if (other !== img) {
                        other.classList.add('grey-filter');
                    }
                });
            });

            // On hover end: Remove grey filter
            img.addEventListener('mouseleave', () => {
                images.forEach(other => {
                    other.classList.remove('grey-filter');
                });
            });
        });
    </script>
@endsection
