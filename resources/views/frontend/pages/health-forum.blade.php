@extends('frontend.layout.master_layout2')

@section('main-content')
    <div class="page-content pt-5">
        <div class="py-5" style="transform: none;">
            <div class="container py-3" style="transform: none;">
                <div class="row" style="transform: none;">
                    <div class="col-md-7 col-lg-8 content"
                        style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">

                        <!-- Start Pagination-->

                        <!-- End Pagination-->
                        <div class="theiaStickySidebar"
                            style="padding-top: 1px; padding-bottom: 1px; position: static; transform: none;">
                            <div class="row">
                                <!-- Start Grid Post -->
                                <div class="col-md-12 post grid-post aos-init border border-dark mt-1 mb-4 aos-animate"
                                    data-aos="fade" data-aos-delay="400">
                                    <div class="grid-post__thumb position-relative">
                                        <a href="#"
                                            class="align-items-center d-flex justify-content-center overflow-hidden position-relative rounded-3 thumb-overlay">
                                            <figure class="w-100 m-0"><img src="assets/img/blog/01-lg.jpg"
                                                    class="img-fluid w-100" alt=""> </figure>
                                            <div
                                                class="bottom-0 opacity-0 position-absolute start-0 thumb-content top-0 w-100 z-index-1">
                                                <div class="position-absolute text-center top-50 w-100">
                                                    <h4 class="d-inline-block fs-12 fw-medium l-spacing-2 link text-white">
                                                        Continue Reading <i class="fa fa-angle-right text-white"></i></h4>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- /.image -->
                                    </div>
                                    <div class="post-info text-center">
                                        <div class="bg-white m-auto position-relative post-header z-index-1">
                                            <!-- Start Category --><a href="blog-category.html"
                                                class="entry-cat mb-1 d-block fw-semibold">Gynecologist/Obstetrician</a>
                                            <!-- /.End Category -->
                                            <!-- Start Post Title -->
                                            <h3 class="post-title fw-bold mb-3">
                                                <a href="#">Ask Query To Qualified Doctors
                                                    To Get Your Solution
                                                </a>
                                            </h3>
                                            <!-- /.End Post Title -->
                                            <!-- Start Author Info -->
                                            <div class="authar-info d-flex flex-wrap fs-13 justify-content-center list-unstyled m-0 text-capitalize"
                                                style="
                                                align-items: center;
                                            ">
                                                Post A question <div class="ms-3 ms-sm-0" onclick="openQueryModal('e')"><a
                                                        class="btn btn-primary btn-sm" href="#">Ask<i
                                                            class="fa-solid fa-arrow-right ms-2"></i></a></div>
                                            </div>
                                            <!-- /.End Author Info -->
                                        </div>
                                        <p class="mb-0">Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                                            Cupiditate quisquam exercitationem non.</p>
                                    </div>

                                </div>
                                <div
                                    class="border-0 text-inherit card mb-4 overflow-hidden shadow doctor-card bg-soft-primary">
                                    <div class="card-body p-0">
                                        <div
                                            class="bg-white col-lg-12 col-md-12 col-xl-12 doctor-list_info p-3 p-lg-4 p-md-3 p-sm-4">
                                            <div class="flex-grow-1">
                                                <!-- Start Name -->
                                                <h6 class="fs-17 fw-bold mb-2 mb-sm-1">My stool smells extremely foul,
                                                    almost rancid. What could be wrong?</h6>
                                                <div class="d-flex justify-content-between">
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">26 Sept 2023
                                                    </div>
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">31 Answered
                                                    </div>
                                                </div>
                                                <div class="d-none d-sm-block">Excepteur sint occaecat cupidatat non
                                                    proident, sunt in culpa qui officia deserunt mollit anim id est laborume
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                    accusantium doloremque.</div>
                                                <!-- End Language Skills -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="border-0 text-inherit card mb-4 overflow-hidden shadow doctor-card bg-soft-primary">
                                    <div class="card-body p-0">
                                        <div
                                            class="bg-white col-lg-12 col-md-12 col-xl-12 doctor-list_info p-3 p-lg-4 p-md-3 p-sm-4">
                                            <div class="flex-grow-1">
                                                <!-- Start Name -->
                                                <h6 class="fs-17 fw-bold mb-2 mb-sm-1">My stool smells extremely foul,
                                                    almost rancid. What could be wrong?</h6>
                                                <div class="d-flex justify-content-between">
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">26 Sept 2023
                                                    </div>
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">31 Answered
                                                    </div>
                                                </div>
                                                <div class="d-none d-sm-block">Excepteur sint occaecat cupidatat non
                                                    proident, sunt in culpa qui officia deserunt mollit anim id est laborume
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                    accusantium doloremque.</div>
                                                <!-- End Language Skills -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="border-0 text-inherit card mb-4 overflow-hidden shadow doctor-card bg-soft-primary">
                                    <div class="card-body p-0">
                                        <div
                                            class="bg-white col-lg-12 col-md-12 col-xl-12 doctor-list_info p-3 p-lg-4 p-md-3 p-sm-4">
                                            <div class="flex-grow-1">
                                                <!-- Start Name -->
                                                <h6 class="fs-17 fw-bold mb-2 mb-sm-1">My stool smells extremely foul,
                                                    almost rancid. What could be wrong?</h6>
                                                <div class="d-flex justify-content-between">
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">26 Sept 2023
                                                    </div>
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">31 Answered
                                                    </div>
                                                </div>
                                                <div class="d-none d-sm-block">Excepteur sint occaecat cupidatat non
                                                    proident, sunt in culpa qui officia deserunt mollit anim id est laborume
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                    accusantium doloremque.</div>
                                                <!-- End Language Skills -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="border-0 text-inherit card mb-4 overflow-hidden shadow doctor-card bg-soft-primary">
                                    <div class="card-body p-0">
                                        <div
                                            class="bg-white col-lg-12 col-md-12 col-xl-12 doctor-list_info p-3 p-lg-4 p-md-3 p-sm-4">
                                            <div class="flex-grow-1">
                                                <!-- Start Name -->
                                                <h6 class="fs-17 fw-bold mb-2 mb-sm-1">My stool smells extremely foul,
                                                    almost rancid. What could be wrong?</h6>
                                                <div class="d-flex justify-content-between">
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">26 Sept 2023
                                                    </div>
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">31 Answered
                                                    </div>
                                                </div>
                                                <div class="d-none d-sm-block">Excepteur sint occaecat cupidatat non
                                                    proident, sunt in culpa qui officia deserunt mollit anim id est laborume
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                    accusantium doloremque.</div>
                                                <!-- End Language Skills -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="border-0 text-inherit card mb-4 overflow-hidden shadow doctor-card bg-soft-primary">
                                    <div class="card-body p-0">
                                        <div
                                            class="bg-white col-lg-12 col-md-12 col-xl-12 doctor-list_info p-3 p-lg-4 p-md-3 p-sm-4">
                                            <div class="flex-grow-1">
                                                <!-- Start Name -->
                                                <h6 class="fs-17 fw-bold mb-2 mb-sm-1">My stool smells extremely foul,
                                                    almost rancid. What could be wrong?</h6>
                                                <div class="d-flex justify-content-between">
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">26 Sept 2023
                                                    </div>
                                                    <div class="fw-semibold mb-0 mb-sm-3 small text-primary">31 Answered
                                                    </div>
                                                </div>
                                                <div class="d-none d-sm-block">Excepteur sint occaecat cupidatat non
                                                    proident, sunt in culpa qui officia deserunt mollit anim id est laborume
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                    accusantium doloremque.</div>
                                                <!-- End Language Skills -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="resize-sensor"
                                style="position: absolute; inset: 0px; overflow: hidden; z-index: -1; visibility: hidden;">
                                <div class="resize-sensor-expand"
                                    style="position: absolute; left: 0; top: 0; right: 0; bottom: 0; overflow: hidden; z-index: -1; visibility: hidden;">
                                    <div
                                        style="position: absolute; left: 0px; top: 0px; transition: all; width: 890px; height: 2343px;">
                                    </div>
                                </div>
                                <div class="resize-sensor-shrink"
                                    style="position: absolute; left: 0; top: 0; right: 0; bottom: 0; overflow: hidden; z-index: -1; visibility: hidden;">
                                    <div
                                        style="position: absolute; left: 0; top: 0; transition: 0s; width: 200%; height: 200%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 col-lg-4 ps-xxl-5 mt-5 mt-md-0 sidebar"
                        style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">




                        <div class="theiaStickySidebar"
                            style="padding-top: 0px; padding-bottom: 1px; position: static; transform: none;">
                            <div class="mb-4">
                                <!-- Start Title -->
                                <h4 class="fw-semibold mb-3 text-capitalize">Search <span
                                        class="underline position-relative text-primary">Blog</span>
                                </h4>
                                <!-- /.End Title -->
                                <div class="border rounded-3 p-4">
                                    <div class="input-group flex-nowrap"> <span class="input-group-text"
                                            id="addon-wrapping"><i class="fa-solid fa-magnifying-glass"></i></span>
                                        <input type="text" class="form-control" placeholder="Type and hit enter">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <!-- Start Title -->
                                <h4 class="fw-semibold mb-3 text-capitalize">Latest <span
                                        class="underline position-relative text-primary">Posts</span>
                                </h4>
                                <!-- /.End Title -->
                                <div class="border rounded-3 p-4">
                                    <div class="news-list">
                                        <!-- Start News Item -->
                                        <div class="news-list-item d-flex border-bottom py-3">
                                            <div class="flex-shrink-0 img-wrapper">
                                                <!-- Start Image Thumb -->
                                                <a href="blog-details.html"
                                                    class="thumb position-relative d-block overflow-hidden position-relative rounded">
                                                    <img src="assets/img/blog/01-sm.jpg" alt="" height="85"
                                                        width="115"> </a>
                                                <!-- /.End Image Thumb -->
                                            </div>
                                            <div class="flex-grow-1 p-post ms-3">
                                                <!-- Start Title -->
                                                <h4 class="fs-16 fw-bold mb-2 overflow-hidden"><a
                                                        href="blog-details.html">It is a long established fact
                                                        that a reader</a>
                                                </h4>
                                                <!-- /.End Title -->
                                                <!-- Start Author Info -->
                                                <ul
                                                    class="authar-info d-flex flex-wrap fs-13 list-unstyled m-0 text-capitalize">
                                                    <li><a href="#"><i class="ti-comment"></i>189 Comment</a></li>
                                                </ul>
                                                <!-- /.End Author Info -->
                                            </div>
                                        </div>
                                        <!-- /.End News Item -->
                                        <!-- Start News Item -->
                                        <div class="news-list-item d-flex border-bottom py-3">
                                            <div class="flex-shrink-0 img-wrapper">
                                                <!-- Start Image Thumb -->
                                                <a href="blog-details.html"
                                                    class="thumb position-relative d-block overflow-hidden position-relative rounded">
                                                    <img src="assets/img/blog/02-sm.jpg" alt="" height="85"
                                                        width="115"> </a>
                                                <!-- /.End Image Thumb -->
                                            </div>
                                            <div class="flex-grow-1 p-post ms-3">
                                                <!-- Start Title -->
                                                <h4 class="fs-16 fw-bold mb-2 overflow-hidden"><a
                                                        href="blog-details.html">It was popularised in the 1960s
                                                        with the</a></h4>
                                                <!-- /.End Title -->
                                                <!-- Start Author Info -->
                                                <ul
                                                    class="authar-info d-flex flex-wrap fs-13 list-unstyled m-0 text-capitalize">
                                                    <li><a href="#"><i class="ti-comment"></i>189 Comment</a></li>
                                                </ul>
                                                <!-- /.End Author Info -->
                                            </div>
                                        </div>
                                        <!-- /.End News Item -->
                                        <!-- Start News Item -->
                                        <div class="news-list-item d-flex border-bottom py-3">
                                            <div class="flex-shrink-0 img-wrapper">
                                                <!-- Start Image Thumb -->
                                                <a href="blog-details.html"
                                                    class="thumb position-relative d-block overflow-hidden position-relative rounded">
                                                    <img src="assets/img/blog/03-sm.jpg" alt="" height="85"
                                                        width="115"> </a>
                                                <!-- /.End Image Thumb -->
                                            </div>
                                            <div class="flex-grow-1 p-post ms-3">
                                                <!-- Start Title -->
                                                <h4 class="fs-16 fw-bold mb-2 overflow-hidden"><a
                                                        href="blog-details.html">There are many variations of
                                                        passages.</a></h4>
                                                <!-- /.End Title -->
                                                <!-- Start Author Info -->
                                                <ul
                                                    class="authar-info d-flex flex-wrap fs-13 list-unstyled m-0 text-capitalize">
                                                    <li><a href="#"><i class="ti-comment"></i>189 Comment</a></li>
                                                </ul>
                                                <!-- /.End Author Info -->
                                            </div>
                                        </div>
                                        <!-- /.End News Item -->
                                        <!-- Start News Item -->
                                        <div class="news-list-item d-flex border-bottom py-3">
                                            <div class="flex-shrink-0 img-wrapper">
                                                <!-- Start Image Thumb -->
                                                <a href="blog-details.html"
                                                    class="thumb position-relative d-block overflow-hidden position-relative rounded">
                                                    <img src="assets/img/blog/04-sm.jpg" alt="" height="85"
                                                        width="115"> </a>
                                                <!-- /.End Image Thumb -->
                                            </div>
                                            <div class="flex-grow-1 p-post ms-3">
                                                <!-- Start Title -->
                                                <h4 class="fs-16 fw-bold mb-2 overflow-hidden"><a
                                                        href="blog-details.html">All the Lorem Ipsum generators on
                                                        the</a></h4>
                                                <!-- /.End Title -->
                                                <!-- Start Author Info -->
                                                <ul
                                                    class="authar-info d-flex flex-wrap fs-13 list-unstyled m-0 text-capitalize">
                                                    <li><a href="#"><i class="ti-comment"></i>189 Comment</a></li>
                                                </ul>
                                                <!-- /.End Author Info -->
                                            </div>
                                        </div>
                                        <!-- /.End News Item -->
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <!-- Start Title -->
                                <h4 class="fw-semibold mb-3 text-capitalize">Category</h4>
                                <!-- /.End Title -->
                                <ul
                                    class="border category-list fs-15 fw-medium list-unstyled m-0 overflow-hidden position-relative ps-0 py-4 rounded-3">
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a
                                            href="#">Gynecologist <span>12</span></a> </li>
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a
                                            href="#">Obstetrician <span>26</span></a> </li>
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a
                                            href="#">Physiotherapist
                                            <span>55</span></a></li>
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a href="#">Dentist
                                            <span>37</span></a></li>
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a href="#">General
                                            Surgeon
                                            <span>62</span></a></li>
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a
                                            href="#">Orthopedist <span>10</span></a> </li>
                                    <li class="hvr-sweep-to-bottom position-relative px-4 py-2"><a
                                            href="#">Gynecologist <span>43</span></a> </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="queryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="mt-4 text-center">
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="recipient-name" class="form-label">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="query_title"
                                    placeholder="Enter the Query Title" name="query_title">
                            </div>
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="message-text" class="form-label">Description <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="query_desc" placeholder="Enter the Query Description" name="query_desc"
                                    rows="4"></textarea>
                            </div>
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="message-text" class="form-label">Category </label>
                                <input type="text" class="form-control" id="category" name="query_category"
                                    placeholder="(Optional)">
                            </div>
                            <button type="button" class="btn btn-primary" id="post_query">
                                Post Query</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function openQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#post_query').on('click', function(e) {
                e.preventDefault();
                if ($('#query_title').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Title to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_title').focus();
                } else if ($('#query_desc').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Description to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_desc').focus();
                } else {

                }
            });
        });
    </script>
@endsection
