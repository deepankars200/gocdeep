@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between  mb-3">
                    <h1 class="mb-0">Resources
                    </h1>
                    <div class=" ps-0">
                        <div class="page-info-rank  ">
                            <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                            <a class=" text-decoration-none" href="#">Resources
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-content" id="eventsTabContent">
            <div class="row ">
                <div class="col-12  d-flex justify-content-between align-items-center">
                    <div class=" mb-1 all-event-cards lg-all-event-cards">
                        <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                            id="eventsTab" role="tablist">
                            <li class="nav-item " role="presentation">
                                <button class="nav-link active " id="Resources-dashboard" data-bs-toggle="tab"
                                    data-bs-target="#Dashboard" type="button" role="tab" aria-controls="upcoming"
                                    aria-selected="true">Dashboard</button>
                            </li>
                            <li class="nav-item " role="presentation">
                                <button class="nav-link  " id="My-resources" data-bs-toggle="tab"
                                    data-bs-target="#myResources" type="button" role="tab" aria-controls="Resources"
                                    aria-selected="false">My Resources</button>
                            </li>
                            <li class="nav-item " role="presentation">
                                <button class="nav-link  " id="My-Contributions" data-bs-toggle="tab"
                                    data-bs-target="#myContributions" type="button" role="tab"
                                    aria-controls="myArticle" aria-selected="false">My Contributions

                                    <span>(1)</span></button>
                            </li>


                        </ul>
                    </div>

                </div>
            </div>
            <div class="tab-pane fade show active" id="Dashboard" role="tabpanel" aria-labelledby="">
                <div class="header-part mt-3">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 ps-0">
                            <div class="dashboard-box-col w-100 row">
                                <div class="col-xl-12">
                                    <div class="dashboard-widget-box2 ">
                                        <div class="dashboard-content-info">
                                            <h6>My Contributions </h6>
                                            <h4 class="text-danger">978</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box2"><i class="fa fa-file"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">

                                    <div class="dashboard-widget-box2 ">
                                        <div class="dashboard-content-info">
                                            <h6>Total Downloads</h6>
                                            <h4 class="h4-text-green">80k</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box2"><i class="fa fa-download"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">

                                    <div class="dashboard-widget-box2 ">
                                        <div class="dashboard-content-info">
                                            <h6>All Contributors</h6>
                                            <h4 class="h4-text-sky">50k</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box2"><i class="fa fa-user"></i></span>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-xl-6">

                                    <div class="dashboard-widget-box2 ">
                                        <div class="dashboard-content-info">
                                            <h6>All Contributors</h6>
                                            <h4 class="ha-text-purple">80</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box2"><i class="fa fa-inbox"></i></span>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6">
                            <h5 class="mb-4 text-center">Category wise Files </h5>
                            <div class="d-flex flex-column justify-content-evenly  gap-2">

                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Autism Research And Latest Findings</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-75" role="progressbar" aria-valuenow="75"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Latest Autism Products</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-75" role="progressbar" aria-valuenow="75"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Learning Aids For Autistic Children</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-35" role="progressbar" aria-valuenow="35"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Nutrition For Autism</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-35" role="progressbar" aria-valuenow="35"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Toys And Play Ideas</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-25" role="progressbar" aria-valuenow="25"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div
                            class="Publish-your-article d-flex justify-content-between align-items-center p-3 mt-3 bg-light-blue">
                            <div class="publish-article">
                                <h3 class="">Create Your Downloadable Resources</h3>
                                <p class=" w-500">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Cupiditate esse earum totam aliquid delectus name.</p>
                            </div>
                            <a href="" class="default-btn mb-1 text-center d-block m-0  w-250p"
                                data-bs-toggle="modal" data-bs-target="#createYourResources">Create Your Resources</a>

                        </div>
                    </div>
                </div>
                <div class="latest-resources">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="my-3">Latest Resources</h3>
                            <div class="custom-new-table">
                                <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Resource Title </th>
                                                <th>Category</th>
                                                <th>Published</th>
                                                <th>Author</th>
                                                <th>File Type </th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-2.jpg"
                                                                alt="User Image">
                                                        </a>



                                                    </h2>
                                                </td>
                                                <td>Lorem ipsum dolor sit</td>
                                                <td>Toys And Play Ideas</td>

                                                <td>21 Mar 2024, 10:30 AM</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img"
                                                                src="http://127.0.0.1:8000/assets/images/users/avatar-6.jpg"
                                                                alt="User Image">
                                                        </a>

                                                        <a class="cursor-arrow">Dr. Robert Womack <br>
                                                            <span class="link-primary cursor-arrow">#AP1236</span></a>


                                                    </h2>
                                                </td>
                                                <td><span
                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                            class="fa fa-circle me-1 fs-7"></i><i
                                                            class="fa fa-file me-2"></i>pdf</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Download">
                                                            <i class="fa fa-download"></i>
                                                        </p>


                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-2.jpg"
                                                                alt="User Image">
                                                        </a>

                                                    </h2>
                                                </td>
                                                <td>Lorem ipsum dolor sit</td>
                                                <td>Nutrition For Autism</td>


                                                <td>28 Mar 2024, 11:40 AM</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img"
                                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                                                alt="User Image">
                                                        </a>

                                                        <a class="cursor-arrow">Dr. Robert Womack <br>
                                                            <span class="link-primary cursor-arrow">#AP1236</span></a>


                                                    </h2>
                                                </td>
                                                <td><span
                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                            class="fa fa-circle me-1 fs-7"></i><i
                                                            class="fa fa-file me-2"></i>Word</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Download">
                                                            <i class="fa fa-download"></i>
                                                        </p>


                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-3.jpg"
                                                                alt="User Image">
                                                        </a>



                                                    </h2>
                                                </td>
                                                <td>Lorem ipsum dolor sit</td>
                                                <td>Latest Autism Products</td>


                                                <td>21 Mar 2024, 10:30 AM</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img"
                                                                src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg"
                                                                alt="User Image">
                                                        </a>

                                                        <a class="cursor-arrow">Dr. Robert Womack <br>
                                                            <span class="link-primary cursor-arrow">#AP1236</span></a>


                                                    </h2>
                                                </td>
                                                <td><span
                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                            class="fa fa-circle me-1 fs-7"></i><i
                                                            class="fa fa-file me-2"></i>pdf</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Download">
                                                            <i class="fa fa-download"></i>
                                                        </p>


                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-2.jpg"
                                                                alt="User Image">
                                                        </a>

                                                    </h2>
                                                </td>
                                                <td>Lorem ipsum dolor sit</td>
                                                <td>Learning Aids For <br> Autistic Children</td>


                                                <td>28 Mar 2024, 11:40 AM</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img"
                                                                src="http://127.0.0.1:8000/assets/images/users/avatar-4.jpg"
                                                                alt="User Image">
                                                        </a>

                                                        <a class="cursor-arrow">Dr. Robert Womack <br>
                                                            <span class="link-primary cursor-arrow">#AP1236</span></a>


                                                    </h2>
                                                </td>
                                                <td><span
                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                            class="fa fa-circle me-1 fs-7"></i><i
                                                            class="fa fa-file me-2"></i>pdf</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Download">
                                                            <i class="fa fa-download"></i>
                                                        </p>


                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-2.jpg"
                                                                alt="User Image">
                                                        </a>



                                                    </h2>
                                                </td>
                                                <td>Lorem ipsum dolor sit</td>
                                                <td>Latest Autism Products</td>


                                                <td>21 Mar 2024, 10:30 AM</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img"
                                                                src="http://127.0.0.1:8000/assets/images/users/avatar-3.jpg"
                                                                alt="User Image">
                                                        </a>

                                                        <a class="cursor-arrow">Dr. Robert Womack <br>
                                                            <span class="link-primary cursor-arrow">#AP1236</span></a>


                                                    </h2>
                                                </td>
                                                <td><span
                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                            class="fa fa-circle me-1 fs-7"></i><i
                                                            class="fa fa-file me-2"></i>Word</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Download">
                                                            <i class="fa fa-download"></i>
                                                        </p>


                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-2.jpg"
                                                                alt="User Image">
                                                        </a>

                                                    </h2>
                                                </td>
                                                <td>Lorem ipsum dolor sit</td>
                                                <td>Latest Autism Products</td>


                                                <td>28 Mar 2024, 11:40 AM</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="avatar-img"
                                                                src="http://127.0.0.1:8000/assets/images/users/avatar-5.jpg"
                                                                alt="User Image">
                                                        </a>

                                                        <a class="cursor-arrow">Dr. Robert Womack <br>
                                                            <span class="link-primary cursor-arrow">#AP1236</span></a>


                                                    </h2>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                            class="fa fa-circle me-1 fs-7"></i><i
                                                            class="fa fa-file me-2"></i>Word</span>

                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Download">
                                                            <i class="fa fa-download"></i>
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
            </div>
            <div class="tab-pane fade  active" id="myResources" role="tabpanel" aria-labelledby="">
                <div class="row">
                    <div class="col-12">
                        <div class="event-filter d-flex mb-2 py-1  justify-content-between align-items-center border-1">
                            <div class="event-list-filter d-flex justify-content-start align-items-center gap-3 ">
                                <p class="event-list-filter-item active mb-0">All</p>
                                <p class="event-list-filter-item mb-0">Stage</p>
                                <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                            </div>
                            <div class="rp d-flex justify-content-end align-items-center gap-3">
                                <div class="right-heading d-flex align-items-center">
                                    <div class="form-group d-flex justify-content-start align-items-center gap-2">
                                        <select class="d-block mt-2 mb-2 height-30">
                                            <option value="latest first">Filter</option>
                                            <option value="latest first">Submitted</option>
                                            <option value="latest first">Published</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="mt-1  adresslist ">
                            <div class="card db-card-shadow border-0">
                                <div class="card-body-article   p-3 pt-4 ">
                                    <div class="d-flex flex-column flex-md-row  post grid-post hidden-section ">
                                        <div class="myarticle-img overflow-hidden me-md-4   mb-md-0">
                                            <img src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-2.jpg"
                                                alt="No image" class="imgsrc w-170 he-117 mt-2">
                                        </div>
                                        <div class="d-flex flex-column justify-content-between align-items-start w-100">
                                            <div class="w-100">
                                                <div
                                                    class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between align-items-center ">
                                                    <div>
                                                        <h4 class="fw-bold  mb-0  ">
                                                            Types Of Products
                                                        </h4>
                                                    </div>
                                                    <div class="edit-dropdown">
                                                        <div class="edit-dots pt-0 fs-4 w-600">⋮</div>
                                                        <div class="edit-address-dropdown-content"style="top:35px;">
                                                            <a href="">View</a>
                                                            <a href="">Edit</a>
                                                            <a href="#">Delete</a>
                                                            <a href="#">Share</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="mb-0 fs-13">Lorem, ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    Repellendus possimus ipsam mollitia sed voluptate ipsa, architecto
                                                    beatae ab hic
                                                    itaque!</p>
                                                <div class="my-2 ">
                                                    <a href="" class=" me-3 text-muted fs-13"><span
                                                            class="w-500 "><i class="fa fa-file"></i> 232
                                                            Views</span></a>
                                                    <a href="" class="text-muted fs-13"><span class="w-500 ">
                                                            <i class="fa fa-calendar"></i> 20 may 2024</span></a>
                                                </div>
                                                <div class="container-status3 ">
                                                    <div class="card border-0">

                                                        <!-- Add class 'active' to progress -->
                                                        <div class="row d-flex justify-content-center">
                                                            <div class="col-12">
                                                                <ul id="progressbar" class="text-center DProgress-bar">
                                                                    <li class="active step0"><span class="mt-2">
                                                                            Scheduled
                                                                            (11-04-2024)</span></li>
                                                                    {{-- <li class="active step0"><span class="mt-2">
                                                                            Reviewed
                                                                            (11-04-2024) </span></li>
                                                                    <li class="active step0"><span class="mt-2"> Edited
                                                                            (11-04-2024)</span></li> --}}
                                                                    <li class="active step0"><span class="mt-2">
                                                                            Published
                                                                            (11-04-2024) </span></li>
                                                                </ul>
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

                        <div class="card db-card-shadow border-0 mt-3">
                            <div class="card-body-article d-flex justify-content-center align-items-center   p-4 pb-4 ">
                                <div class="text-center mb-4" id="no-address">
                                    <img class="mt-2" src="http://127.0.0.1:8000/assets-frontend/img/wishlist.svg"
                                        trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                        style="width:60px;height:60px">

                                    <h5 class="mt-2">No Resources Found.</h5>
                                    <p class="text-muted mb-0 fs-13">You have not submitted any Resources for Publishing.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade " id="myContributions" role="tabpanel" aria-labelledby="">
                <div class="w-100">
                    <div class="card db-card-shadow">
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
    <div class="modal fade " data-bs-backdrop="static" id="createYourResources" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header  "> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> Upload Your Digital Resources</h2>
                            <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                Iusto voluptatibus.</span>
                        </div>
                    </div>

                </div>
                <div class="modal-body ">
                    <div class="createResources-form">
                        <form action="{{ route('add_user_resources_post') }}" method="post" id="createResourcesForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12  col-lg-6 col-sm-12">
                                    <div class="form-group  mb-3">
                                        <label for="card-value">Description
                                        </label>
                                        <textarea name="resource_description" id="resource_description" cols="30" rows="3"
                                            placeholder="Enter Description"></textarea>
                                    </div>
                                </div>
                                <div class="col-xl-12 col-lg-12 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="card-value">Attributes (If Any)

                                        </label>
                                        <input type="text" class="form-control" name="res_attribute" id="recordTitle"
                                            placeholder="Enter Attribute">
                                    </div>
                                </div>

                                <div class="col-12 col-md-12">
                                    <div class=" mb-2">
                                        <label for="record-type">Attach File (Only PDF)

                                        </label>
                                        <p class="text-muted">Lorem ipsum dolor sit(recommended size 4MB)</p>
                                        <input type="file" class="image-upload" name="file_upload" id="image_field">
                                    </div>
                                </div>
                                <div class="col-12 mt-2">
                                    <input type="checkbox" id="vehicle1" name="standardCheckBox" value="">
                                    <label for="" class="text-main-color fs-13"> I agree to the standard terms of
                                        document uploads.
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmCloseRegistration" class="default-btn fs-6 rounded px-4 py-2 he-50">
                        Upload Resources
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/protonet-jquery.inview/1.1.2/jquery.inview.min.js"></script> --}}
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
        $(document).on('click', '#confirmCloseRegistration', function(e) {
            e.preventDefault();
            const fileInput = document.getElementById("image_field");
            const file = fileInput.files[0];
            const allowedType = "application/pdf";
            const maxSizeMB = 4;
            const maxSizeBytes = maxSizeMB * 1024 * 1024;
            if (!file) {
                Snackbar.show({
                    text: 'Please upload a PDF file.',
                    pos: 'bottom-center'
                });
                $('#image_field').focus();
                return;
            } else if (file.type !== allowedType) {
                Snackbar.show({
                    text: 'Only PDF files are allowed.',
                    pos: 'bottom-center'
                });
                fileInput.value = "";
                $('#image_field').focus();
                return;
            } else if (file.size > maxSizeBytes) {
                Snackbar.show({
                    text: "File size exceeds 4MB limit.",
                    pos: 'bottom-center'
                });
                fileInput.value = "";
                $('#image_field').focus();
                e.preventDefault();
                return;
            } else if (!$('#vehicle1').is(':checked')) {
                Snackbar.show({
                    text: "You must agree to the standard terms of document uploads.",
                    pos: 'bottom-center'
                });
                $('#vehicle1').focus();
                e.preventDefault();
                return;
            } else {
                console.log("condition passed ajax");
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                //     $('#createResourcesForm').submit();
                //    $(this).parents('form').submit();

                var formData = new FormData($('#createResourcesForm')[0]);
                // formData.append('resource_visibility', 'published');
                $.ajax({
                    type: "POST",
                    url: "{{ route('add_user_resources_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            // console.log(response.status);
                            new Notify({
                                status: 'Success',
                                title: 'Successfully Uploaded',
                                text: 'Resources is Uploaded Succesfully.',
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
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else if (response.status == 420) {
                            new Notify({
                                status: 'Failed',
                                title: 'Failed To Upload',
                                text: 'Try After Some Time',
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
                        } else {
                            console.log("error");
                        }
                    }
                });
            }
        });
    </script>
@endsection
