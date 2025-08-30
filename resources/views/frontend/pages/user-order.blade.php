@extends('frontend.layout.master_layout2')

@section('main-content')
<style>
    .sidebar-filters {
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.04);
            padding: 2rem 1.5rem;
        }

        .sidebar-filters h6 {
            color: #222;
            font-size: 1rem;
            font-weight: 600;
        }

        .sidebar-list li {
            margin-bottom: 0.5rem;
            font-size: 15px;
        }

        .sidebar-list input[type="checkbox"] {
            accent-color: #0066cc;
            margin-right: 6px;
        }

        .sidebar-list label {
            cursor: pointer;
        }
</style>
    <div class="container-fluid py-4">

        <div class="row g-xl-2">
            <aside class="col-md-12 col-lg-3 filters-col content d-none d-lg-block ">

                <!-- Start Sidebar filters -->
                {{-- <div class="sidebar-filters p-3 bx-shadow">
                    <div class="mb-4">
                        <div class="mb-3 d-flex justify-content-between align-items-end">
                            <a href="dashboard.php"
                                class="answer-modal-inner-forum px-3 py-1 fw-medium reset text-decoration-none text-uppercase fs-12">Back</a>
                            <h4 class="fs-16 fw-semibold mb-0">Filters</h4>
                        </div>
                        <!-- Start Range Slider -->
                        <!-- <div class="js-range-slider"></div> -->
                        <!-- End Range Slider -->
                    </div>
                    <div class="mb-4">
                        <div class="mb-3 d-flex justify-content-between">
                            <h4 class="fs-16 fw-semibold mb-0">ORDER STATUS</h4> <a href="#"
                                class="fs-12 fw-medium reset text-decoration-none text-uppercase">Reset</a>
                        </div>
                        <!-- Start Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="localityOne">
                            <label class="form-check-label w-100 " for="localityOne"> On the way </label>
                        </div>
                        <!-- End Form Check -->
                        <!-- Start Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="localityTwo" checked="">
                            <label class="form-check-label w-100" for="localityTwo"> Delivered </label>
                        </div>
                        <!-- End Form Check -->
                        <!-- Start Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="localityThree">
                            <label class="form-check-label w-100" for="localityThree"> Cancelled </label>
                        </div>
                        <!-- End Form Check -->
                        <!-- Start Form Check -->
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" value="" id="localityFour">
                            <label class="form-check-label w-100" for="localityFour"> Returned </label>
                        </div>
                        <!-- End Form Check -->
                    </div>

                    <div class="mb-4">

                        <!-- End Form Check -->
                    </div>
                    <div>
                        <div class="mb-3 d-flex justify-content-between align-items-end">
                            <h4 class="fs-16 fw-semibold mb-0">ORDER TIME</h4> <a href="#"
                                class="fs-12 fw-medium reset text-decoration-none text-uppercase">Reset</a>
                        </div>
                        <!-- Start Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="lnCheckOne">
                            <label class="form-check-label w-100" for="lnCheckOne"> Last 30 days </label>
                        </div>
                        <!-- End Form Check -->
                        <!-- Start Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="lnCheckTwo" checked="">
                            <label class="form-check-label w-100" for="lnCheckTwo"> 2024 </label>
                        </div>
                        <!-- End Form Check -->
                        <!-- Start Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="lnCheckThree">
                            <label class="form-check-label w-100" for="lnCheckThree"> 2023 </label>
                        </div>
                        <!-- End Form Check -->
                        <!-- Start Form Check -->
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" value="" id="lnCheckFour">
                            <label class="form-check-label w-100" for="lnCheckFour"> 2022 </label>
                        </div>
                        <!-- End Form Check -->
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="lnCheckThree">
                            <label class="form-check-label w-100" for="lnCheckThree"> 2021 </label>
                        </div>


                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="" id="lnCheckThree">
                            <label class="form-check-label w-100" for="lnCheckThree"> Other </label>
                        </div>


                    </div>
                </div> --}}
                <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                    <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-filter me-2"></i>Filter</h5>
                    {{-- <div class="mb-4">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Price</h6>
                        <input type="range" class="form-range" min="0" max="2000" step="100">
                        <div class="d-flex justify-content-between small text-muted mt-1">
                            <span>₹0</span><span>₹2000+</span>
                        </div>
                    </div> --}}
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Order Status</h6>
                        <ul class="list-unstyled mb-0 sidebar-list">
                            <li><input type="checkbox" id="cat1"> <label for="cat1">On the way</label>
                            </li>
                            <li><input type="checkbox" id="cat2"> <label for="cat2">Delivered</label>
                            </li>
                            <li><input type="checkbox" id="cat3"> <label for="cat3">Cancelled</label>
                            </li>
                            <li><input type="checkbox" id="cat4"> <label for="cat4">Returned</label>
                            </li>
                            
                        </ul>
                    </div>
                    {{-- <div>
                        <h6 class="fw-semibold mb-3 border-bottom pb-2">Interventions</h6>
                        <ul class="list-unstyled mb-0 sidebar-list" style="max-height: 120px; overflow-y: auto;">
                            <li><input type="checkbox" id="int1"> <label for="int1">Evidence Based</label>
                            </li>
                            <li><input type="checkbox" id="int1"> <label for="int1">Positive Impact
                                    Pursuits</label>
                            </li>
                            <li><input type="checkbox" id="int1"> <label for="int1">Mindful Moments</label>
                            </li>
                            <li><input type="checkbox" id="int1"> <label for="int1">Intratech</label>
                            </li>
                            <li><input type="checkbox" id="int1"> <label for="int1">Dsafasdf</label>
                            </li>
                        </ul>
                    </div> --}}
                </div>
                <!-- End Sidebar filters -->
            </aside>
            <div class="col-md-12 col-lg-9 sidebar ">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <h3 class="fw-bold mb-0">My Orders</h3>

                </div>
                <!-- Start Toolbox  -->
                {{-- <ul class="d-flex list-inline flex-wrap gap-2 p-2 bx-shadow">
                    <li class="list-inline-item m-1">
                        <div class="d-inline-flex align-items-center ws-nowrap h-100"> <span
                                class="fw-semibold me-2 text-dark w-100">Short By:</span>
                            <!-- Start Form Select -->
                            <select class="form-select form-select-sm d-block h-100">
                                <option value="sortby" selected="">On the way</option>
                                <option value="mostRecent">Delivered(Default)</option>
                                <option value="newest">Cancelled</option>
                                <option value="priceHighLow">Returned</option>
                                <!-- <option value="priceLowHigh">Rating</option> -->
                                <!-- <option value="topSellers">Experience</option> -->
                            </select>
                            <!-- Start Form Select -->
                        </div>
                    </li>

                    <li class="list-inline-item m-1">
                        <!-- Start Form Select -->
                        <select class="form-select form-select-sm d-block h-100">
                            <option value="alphabeticalOrderSelect1" selected="">Last 30 days</option>
                            <option value="alphabeticalOrderSelect2">2024</option>
                            <option value="alphabeticalOrderSelect2">2023</option>
                            <option value="alphabeticalOrderSelect2">2022</option>
                            <option value="alphabeticalOrderSelect2">Others</option>
                        </select>
                        <!-- End Form Select -->
                    </li>
                    <li class="list-inline-item m-1 me-0 flex-grow-1">
                        <div class="d-flex">
                            <input type="text" class="form-control form-control-sm" placeholder="Search...">
                            <button class="btn btn-sm default-btn">Search</button>
                        </div>
                    </li>

                </ul> --}}
                <!-- /.End Toolbox  -->

                <!-- Start Card -->

                @if (isset($orders))
                    @include('frontend.Partials.dashboard_orders')
                @endif
                {{-- End Card --}}

                <div class="col-lg-12 ps-0 my-4 d-flex justify-content-center align-items-center">
                    <button class="answer-modal-inner-forum" id="showMoreBtn">Show More Orders</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function openOrderDetailsPage(tOrderId) {
            $.ajax({
                url: `/encrypt-id/${tOrderId}`,
                type: 'GET',
                success: function(encryptedId) {
                    if (encryptedId) {
                        window.location.href = `/user-order-details/${encryptedId}`
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Encryption Error:', error);
                }
            });
        }
    </script>
    <script>
        // $(document).ready(function() {
        //     $(".delivered").click(function() {
        //         window.location.href = "dashboard-manage-order.php"; // Replace with your target URL
        //     });
        // });
        // $(document).ready(function() {
        //     $(".cancelled").click(function() {
        //         window.location.href = "dashboard-cancelled-order.php"; // Replace with your target URL
        //     });
        // });
        // $(document).ready(function() {
        //     $(".replaced").click(function() {
        //         window.location.href = "dashboard-replacement-order.php"; // Replace with your target URL
        //     });
        // });
        // $(document).ready(function() {
        //     $(".multi-order").click(function() {
        //         window.location.href = "dashboard-multi-order.php"; // Replace with your target URL
        //     });
        // });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('.gList');
            const showMoreBtn = document.getElementById('showMoreBtn');
            let visibleCount = 10;

            // Show the first 10 items initially
            items.forEach((item, index) => {
                if (index < visibleCount) {
                    item.classList.remove('d-none');

                }
            });

            // Add event listener to the button
            showMoreBtn.addEventListener('click', () => {
                items.forEach((item, index) => {
                    if (index >= visibleCount) {
                        item.classList.remove('d-none');

                    }
                });

                // Hide the button after all items are shown
                showMoreBtn.style.display = 'none';
            });
        });
    </script>
@endsection
