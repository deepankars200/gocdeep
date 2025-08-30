@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="d-flex align-items-center justify-content-between  mb-3">
        <h1 class="mb-0">Rating And Reviews
        </h1>
        <div class=" ps-0">
            <div class="page-info-rank  ">
                <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                {{-- <a href="{{ route('Index') }}" class=" text-decoration-none">Upcoming Event</a> --}}

                <a class=" text-decoration-none" href="#">Rating And Reviews
                </a>

            </div>
        </div>
    </div>
    <div class="tab-content" id="eventsTabContent">
        <!-- Upcoming Events Tab -->
        <div class="row ">
            <div class="col-12 p-0 d-flex justify-content-between align-items-center">
                <div class=" mb-1 all-event-cards lg-all-event-cards">
                    <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                        id="eventsTab" role="tablist">
                        <li class="nav-item " role="presentation">
                            <button class="nav-link  active" id="give-Review" data-bs-toggle="tab"
                                data-bs-target="#giveReview" type="button" role="tab" aria-controls="giveReview"
                                aria-selected="true">Give Review </button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link  " id="rating-received" data-bs-toggle="tab"
                                data-bs-target="#ratingReceived" type="button" role="tab"
                                aria-controls="ratingReceived" aria-selected="false">Ratings Received</button>
                        </li>
                        <li class="nav-item " role="presentation">
                            <button class="nav-link  " id="rating-Give" data-bs-toggle="tab" data-bs-target="#ratingGive"
                                type="button" role="tab" aria-controls="upcoming" aria-selected="false">Ratings Given
                            </button>
                        </li>


                    </ul>
                </div>

            </div>
        </div>
        <div class="tab-pane fade show active" id="giveReview" role="tabpanel" aria-labelledby="giveReview">


            <div class="mb-4 products">
                {{-- <h4>Orders you might be interested in reviewing</h4> --}}
                <!-- Repeat this card structure for each suggested product -->
                @forelse ($pastEventsWithOutReview as $item)
                    @php
                        // dd($item->p_id);
                    @endphp
                    <div class=" mb-3 h-auto w-100">
                        <div class="row align-items-center g-0 shadow">
                            <div
                                class="col-md-2 col-lg-1 d-flex align-items-center justify-content-center p-2 product-img-container">
                                <img src="{{ asset('assets/event_images') }}/{{ $item->event->event_banner_folder }}/{{ $item->event->event_banner }}"
                                    alt="Product Image" class="img-fluid rounded w-75 he-65">

                            </div>

                            <div class="col-md-10 col-lg-11 p-2">
                                <div class=" d-flex align-items-center justify-content-between w-100">
                                    <span>
                                        <h4 class="card-title mb-37q   " style="text-align: start;">
                                            {{ $item->event->event_title }}</h4>
                                        <p class="mb-0 fs-13"><span class="text-muted">Event Date:</span>
                                            {{ \Carbon\Carbon::parse($item->event->event_start_timing)->format('d M Y') }}
                                        </p>
                                    </span>
                                    <a href="{{ route('event_participation_details', Crypt::encryptString($item->p_id)) }}"
                                        class="btn btn-sm answer-modal-inner-forum">Rate and
                                        Review</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card mb-3">
                        <div class="card-body d-flex flex-column">
                            <p>No Data Found</p>
                        </div>
                    </div>
                @endforelse
            </div>


        </div>

        <div class="tab-pane fade " id="ratingReceived" role="tabpanel" aria-labelledby="ratingReceived">

            <div class="mb-4 products">
                <!-- Repeat this card structure for each review -->
                @php
                // dd($pastEventsHosted);
            @endphp
                @forelse ($pastEventsHosted as $item)
                {{-- @php
                    dd($item);
                @endphp --}}
                    <div class="card mb-3">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex gap-3 w-100">
                                <!-- Product Image Column -->
                                <div class=" py-3">
                                    <img src="{{ asset('assets/event_images') }}/{{ $item->event_banner_folder }}/{{ $item->event_banner }}"
                                        alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                                </div>
                                <!-- Product Details Column -->


                                <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                    <!-- Product Information -->

                                    <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                        {{ $item->event_title }}</h5>
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="badge bg-success me-2">
                                            <i class="fa fa-star text-white me-1"></i>2
                                        </span>
                                        <p class="mb-0 w-600 fs-12">Bad</p>
                                    </div>
                                    <div class=" text-container">
                                        <p class=" mb-1 fs-12 text">
                                            <span class="visible-text">vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d
                                                21hd
                                                buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                                vd2d1...</span>
                                            {{-- <span class="hidden-text">2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy
                                                gy
                                                bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d
                                                21hd
                                                buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                                vd2d1 2d
                                                21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                                vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb
                                                uhuy
                                                u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki
                                                buy hb
                                                uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy
                                                bki
                                                buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh</span> --}}
                                        </p>
                                        <p class="d-none fs-13 text-btn w-600 cursor-pointer" onclick="toggleText(this)">
                                            Read More</p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                        <p class="text-muted mb-0 ">Reviewed by <span>debarchan</span> <span
                                                class="common-pills2">professional</span></span>
                                        </p>
                                        <a href="{{ route('event_participation_details', Crypt::encryptString($item->p_id)) }}"
                                            class="btn btn-sm answer-modal-inner-forum">Manage Review</a>
                                    </div>


                                    <!-- Thumbs and Edit Part -->

                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="card mb-3">
                        <div class="card-body d-flex flex-column">
                            <p>No Data Found</p>
                        </div>
                    </div>
                @endforelse
                {{-- <div class="card mb-3">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-3 w-100">
                            <!-- Product Image Column -->
                            <div class=" py-3">
                                <img src="http://127.0.0.1:8000/assets/product_image/Ttiioq418I_2025_01_01_130155pm.jpeg"
                                    alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                            </div>
                            <!-- Product Details Column -->


                            <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                <!-- Product Information -->

                                <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                    Kaka 3 Bullets(bullet Edit) 111</h5>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-success me-2">
                                        <i class="fa fa-star text-white me-1"></i>2
                                    </span>
                                    <p class="mb-0 w-600 fs-12">Bad</p>
                                </div>
                                <div class=" text-container">
                                    <p class=" mb-1 fs-12 text">
                                        <span class="visible-text">vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1...</span>
                                        <span class="hidden-text">2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy
                                            bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d
                                            21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy
                                            u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb
                                            uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki
                                            buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh</span>
                                    </p>
                                    <p class="fs-13 text-btn w-600 cursor-pointer" onclick="toggleText(this)">
                                        Read More</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                    <p class="text-muted mb-0 ">Reviewed by <span>debarchan</span> <span
                                            class="common-pills2">professional</span></span>
                                    </p>
                                    <a href="http://127.0.0.1:8000/user-review-rating2/eyJpdiI6IlZKSXBxL1NFY20vNzZKbnByZ0N2OFE9PSIsInZhbHVlIjoiWDVDTkRxUmdaUjlFb3FsUWpyYk9zUT09IiwibWFjIjoiZDk2MjEwNWQyNmIwZTc4NjUzZTFiM2ZjNTFlOTNlNGNlNWEwNDQzMzVlZjgyNTNkNzkyNmRjNmJhYmRlMzVkYiIsInRhZyI6IiJ9"
                                        class="btn btn-sm answer-modal-inner-forum">Manage Review</a>
                                </div>


                                <!-- Thumbs and Edit Part -->

                            </div>
                        </div>

                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-3 w-100">
                            <!-- Product Image Column -->
                            <div class=" py-3">
                                <img src="http://127.0.0.1:8000/assets/product_image/SGvDjfFIbx_2025_01_01_234042pm.png"
                                    alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                            </div>
                            <!-- Product Details Column -->


                            <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                <!-- Product Information -->

                                <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                    Demo Sch 1111212321231</h5>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-success me-2">
                                        <i class="fa fa-star text-white me-1"></i>1
                                    </span>
                                    <p class="mb-0 w-600 fs-12">Very Bad</p>
                                </div>
                                <div class=" text-container">
                                    <p class=" mb-1 fs-12 text">d4b r6ytgd5rcfyhdtcgu hdtc yhdcty drh</p>
                                    <p class="fs-13 text-btn w-600 cursor-pointer d-none" onclick="toggleText(this)">
                                        Read More</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                    <p class="text-muted mb-0 ">Reviewed by <span>debarchan</span> <span
                                            class="common-pills2">professional</span></span>
                                    </p>
                                    <a href="http://127.0.0.1:8000/user-review-rating2/eyJpdiI6IlZKSXBxL1NFY20vNzZKbnByZ0N2OFE9PSIsInZhbHVlIjoiWDVDTkRxUmdaUjlFb3FsUWpyYk9zUT09IiwibWFjIjoiZDk2MjEwNWQyNmIwZTc4NjUzZTFiM2ZjNTFlOTNlNGNlNWEwNDQzMzVlZjgyNTNkNzkyNmRjNmJhYmRlMzVkYiIsInRhZyI6IiJ9"
                                        class="btn btn-sm answer-modal-inner-forum">Manage Review</a>
                                </div>


                                <!-- Thumbs and Edit Part -->

                            </div>
                        </div>

                    </div>
                </div> --}}
            </div>

        </div>

        <div class="tab-pane fade " id="ratingGive" role="tabpanel" aria-labelledby="ratingGive">
            <div class="mb-4 products">
                <!-- Repeat this card structure for each review -->
                @forelse ($pastEventsWithReview as $item)
                    @php
                        // dd($item);
                    @endphp
                    <div class="card mb-3">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex gap-3 w-100">
                                <!-- Product Image Column -->
                                <div class=" py-3">
                                    <img src="{{ asset('assets/event_images') }}/{{ $item->event->event_banner_folder }}/{{ $item->event->event_banner }}"
                                        alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                                </div>
                                <!-- Product Details Column -->


                                <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                    <!-- Product Information -->

                                    <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                        {{ $item->event->event_title }}</h5>
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="badge bg-success me-2">
                                            <i class="fa fa-star text-white me-1"></i>{{ $item->reviewrating->e_rating }}
                                        </span>
                                        <p class="mb-0 w-600 fs-12">
                                            {{ (((($item->reviewrating->e_rating == 1 ? 'very Bad' : $item->reviewrating->e_rating == 2) ? 'Bad' : $item->reviewrating->e_rating == 3) ? 'Average' : $item->reviewrating->e_rating == 4) ? 'Good' : $item->reviewrating->e_rating == 5) ? 'Best' : 'N/A' }}
                                        </p>
                                    </div>
                                    <div class=" text-container">
                                        <p class=" mb-1 fs-12 text">
                                            <span class="visible-text">{{ $item->reviewrating->e_msg }}</span>
                                            {{-- <span class="hidden-text">2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy
                                            bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d
                                            21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy
                                            u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb
                                            uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki
                                            buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh</span> --}}
                                        </p>
                                        <p class="d-none fs-13 text-btn w-600 cursor-pointer" onclick="toggleText(this)">
                                            Read More</p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                        <p class="text-muted mb-0 ">Reviewed on <span
                                                class="text-muted">{{ \Carbon\Carbon::parse($item->reviewrating->create_date)->format('d M Y') }}</span>
                                        </p>
                                        <a href="{{ route('event_participation_details', Crypt::encryptString($item->p_id)) }}"
                                            class="btn btn-sm answer-modal-inner-forum">Manage Review</a>
                                    </div>



                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="card mb-3">
                        <div class="card-body d-flex flex-column">
                            <p>No Data Found</p>
                        </div>
                    </div>
                @endforelse
                {{-- <div class="card mb-3">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-3 w-100">
                            <!-- Product Image Column -->
                            <div class=" py-3">
                                <img src="http://127.0.0.1:8000/assets/product_image/Ttiioq418I_2025_01_01_130155pm.jpeg"
                                    alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                            </div>
                            <!-- Product Details Column -->


                            <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                <!-- Product Information -->

                                <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                    Kaka 3 Bullets(bullet Edit) 111</h5>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-success me-2">
                                        <i class="fa fa-star text-white me-1"></i>2
                                    </span>
                                    <p class="mb-0 w-600 fs-12">Bad</p>
                                </div>
                                <div class=" text-container">
                                    <p class=" mb-1 fs-12 text">
                                        <span class="visible-text">vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1...</span>
                                        <span class="hidden-text">2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy
                                            bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d
                                            21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy
                                            u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb
                                            uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki
                                            buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh</span>
                                    </p>
                                    <p class="fs-13 text-btn w-600 cursor-pointer" onclick="toggleText(this)">
                                        Read More</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                    <p class="text-muted mb-0 ">Reviewed on <span class="text-muted">Mar 10,
                                            2025</span>
                                    </p>
                                    <a href="http://127.0.0.1:8000/user-review-rating2/eyJpdiI6IlZKSXBxL1NFY20vNzZKbnByZ0N2OFE9PSIsInZhbHVlIjoiWDVDTkRxUmdaUjlFb3FsUWpyYk9zUT09IiwibWFjIjoiZDk2MjEwNWQyNmIwZTc4NjUzZTFiM2ZjNTFlOTNlNGNlNWEwNDQzMzVlZjgyNTNkNzkyNmRjNmJhYmRlMzVkYiIsInRhZyI6IiJ9"
                                        class="btn btn-sm answer-modal-inner-forum">Manage Review</a>
                                </div>



                            </div>
                        </div>

                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-3 w-100">
                            <!-- Product Image Column -->
                            <div class=" py-3">
                                <img src="http://127.0.0.1:8000/assets/product_image/Ttiioq418I_2025_01_01_130155pm.jpeg"
                                    alt="Product Image" class=" rounded " style="height: 70px;width:70px;">
                            </div>
                            <!-- Product Details Column -->


                            <div class="d-flex flex-column  justify-content-start align-items-start py-3 w-100">
                                <!-- Product Information -->

                                <h5 class="card-title mb-2 text-muted" style="text-align: start;">
                                    Kaka 3 Bullets(bullet Edit) 111</h5>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-success me-2">
                                        <i class="fa fa-star text-white me-1"></i>3
                                    </span>
                                    <p class="mb-0 w-600 fs-12">good</p>
                                </div>
                                <div class=" text-container">
                                    <p class=" mb-1 fs-12 text">
                                        <span class="visible-text">vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1...</span>
                                        <span class="hidden-text">2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy
                                            bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd
                                            buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d
                                            21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh
                                            vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy
                                            u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb
                                            uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki
                                            buy hb uhuy u ybh vd2d1 2d 21hd buy gy bki buy hb uhuy u ybh</span>
                                    </p>
                                    <p class="fs-13 text-btn w-600 cursor-pointer" onclick="toggleText(this)">
                                        Read More</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center w-100 mt-2">
                                    <p class="text-muted mb-0 ">Reviewed on <span class="text-muted">Mar 10,
                                            2025</span>
                                    </p>
                                    <a href="http://127.0.0.1:8000/user-review-rating2/eyJpdiI6IlZKSXBxL1NFY20vNzZKbnByZ0N2OFE9PSIsInZhbHVlIjoiWDVDTkRxUmdaUjlFb3FsUWpyYk9zUT09IiwibWFjIjoiZDk2MjEwNWQyNmIwZTc4NjUzZTFiM2ZjNTFlOTNlNGNlNWEwNDQzMzVlZjgyNTNkNzkyNmRjNmJhYmRlMzVkYiIsInRhZyI6IiJ9"
                                        class="btn btn-sm answer-modal-inner-forum">Manage Review</a>
                                </div>



                            </div>
                        </div>

                    </div>
                </div> --}}



            </div>
        </div>





    </div>
@endsection
@section('script')
@endsection
