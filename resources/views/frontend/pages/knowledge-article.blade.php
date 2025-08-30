@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between  mb-3">
                    <h1 class="mb-0">Article
                    </h1>
                    <div class=" ps-0">
                        <div class="page-info-rank  ">
                            <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                            <a class=" text-decoration-none" href="#">Article
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php
            $details = checkUserProfileDetails(Auth::user()->u_id);
            $shouldShowModal = empty($details['user_short_desc']) || empty($details['user_long_desc']);
        @endphp
        <div class="tab-content" id="eventsTabContent">
            <!-- Upcoming Events Tab -->
            <div class="row ">
                <div class="col-12  d-flex justify-content-between align-items-center">
                    <div class=" mb-1 all-event-cards lg-all-event-cards">
                        <ul class="nav nav-tabs nav-css d-flex justify-content-start gap-2 align-items-center border-0"
                            id="eventsTab" role="tablist">
                            <li class="nav-item " role="presentation">
                                <button class="nav-link active " id="upcoming-tab" data-bs-toggle="tab"
                                    data-bs-target="#Dashboard" type="button" role="tab" aria-controls="upcoming"
                                    aria-selected="true">Dashboard</button>
                            </li>
                            <li class="nav-item " role="presentation">
                                <button class="nav-link  " id="myArticleBtn" data-bs-toggle="tab"
                                    data-bs-target="#myArticle" type="button" role="tab" aria-controls="myArticle"
                                    aria-selected="false">My
                                    Articles
                                    <span>({{ $articleCount > 0 ? $articleCount : 0 }})</span></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="past-tab" data-bs-toggle="tab" data-bs-target="#Comments"
                                    type="button" role="tab" aria-controls="past" aria-selected="false"
                                    tabindex="-1">Comments
                                    <span>({{ $commentCount > 0 ? $commentCount : 0 }})</span></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link " id="endorsment-tab" data-bs-toggle="tab"
                                    data-bs-target="#all-registrations" type="button" role="tab"
                                    aria-controls="all-registrations" aria-selected="false" tabindex="-1">Endorements
                                </button>
                            </li>

                        </ul>
                    </div>

                </div>
            </div>


            <div class="tab-pane fade show active" id="Dashboard" role="tabpanel" aria-labelledby="upcoming-tab">
                <div class="header-part mt-3">
                    <div class="row">
                        <div class="col-xl-7 col-lg-7 col-sm-12  ps-0">
                            <div class="dashboard-box-col w-100 row">
                                <div class="col-xl-6">
                                    <div class="dashboard-widget-box ">
                                        <div class="dashboard-content-info">
                                            <h6>My Articles </h6>
                                            <h4 class="text-danger">{{ $articleCount > 0 ? $articleCount : 0 }}</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box"><i class="fa fa-user"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">

                                    <div class="dashboard-widget-box ">
                                        <div class="dashboard-content-info">
                                            <h6>My Comments</h6>
                                            <h4 class="h4-text-green">{{ $commentCount > 0 ? $commentCount : 0 }}</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box"><i class="fa fa-clock-o"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">

                                    <div class="dashboard-widget-box ">
                                        <div class="dashboard-content-info">
                                            <h6>Active Contributors</h6>
                                            <h4 class="h4-text-sky">50</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">

                                    <div class="dashboard-widget-box ">
                                        <div class="dashboard-content-info">
                                            <h6>Endorsements Received</h6>
                                            <h4 class="ha-text-purple">80</h4>

                                        </div>
                                        <div class="dashboard-widget-icon">
                                            <span class="dash-icon-box"><i class="fa fa-inbox"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-5 col-lg-5 col-sm-12">
                            <h5 class="mb-4 text-center">Category wise Articles </h5>
                            <div class="d-flex flex-column justify-content-evenly  gap-2">

                                @php
                                    // dd($categoriesWithCount);
                                @endphp
                                @forelse ($categoriesWithCount as $item)
                                    @php
                                        // dd($item);
                                        $percentage =
                                            $item['count'] > 0
                                                ? min(
                                                    100,
                                                    ($item['count'] / $categoriesWithCount->first()['count']) * 100,
                                                )
                                                : 0;
                                    @endphp
                                    <div class="mb-1">
                                        <p class="mb-0 fs-6">{{ $item['category'] }}</p>
                                        <div class="progress he-10">
                                            <div class="progress-bar" style="width: {{ round($percentage) }}%;"
                                                role="progressbar" aria-valuenow="{{ round($percentage) }}"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse

                                {{-- <div class="mb-1">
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
                                        <div class="progress-bar w-35" role="progressbar" aria-valuenow="75"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Nutrition For Autism</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-35" role="progressbar" aria-valuenow="75"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <p class="mb-0 fs-6">Toys And Play Ideas</p>
                                    <div class="progress he-10">
                                        <div class="progress-bar w-25" role="progressbar" aria-valuenow="75"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div
                            class="Publish-your-article d-flex justify-content-between align-items-center p-3 mt-3 bg-blue2">
                            <div class="publish-article">
                                <h3 class="">Publish Your Articles</h3>
                                <p class=" w-500">Share your Insights and Contribute while building your Personal
                                    Brand and Thought Leadership.</p>
                            </div>
                            <button class="default-btn mb-1 text-center d-block m-0  w-250p" id="toggleFormBtn">Publish
                                Your
                                Article</button>

                        </div>
                    </div>
                </div>
                <div class="latest-articles mt-4 row">
                    <div class="col-12">

                        <h3 class="my-3">Latest Articles</h3>
                        <div class="custom-new-table">
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Article Name </th>
                                            <th>Category</th>
                                            <th>Published</th>
                                            <th>Author</th>
                                            <th>Endorsements</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // dd($LatestBlogs);
                                        @endphp
                                        @forelse ($LatestBlogs as $item)
                                            @php
                                                if ($item->blog_author_id == 112) {
                                                    // dd(trim($endorser->profile->profile_image) !== '');
                                                }
                                            @endphp
                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}" class="avatar avatar-sm me-2 cursor-arrow">
                                                            <img class="event-img"
                                                                src="{{ asset('assets/blog_image_thumbnails') }}/{{ $item->blog_thumbnail }}"
                                                                alt="User Image">
                                                        </a>



                                                    </h2>
                                                </td>
                                                <td><a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{{ substr($item->blog_name, 0, 25) }}</a></td>
                                                @php
                                                    $cat = get_blog_category_name1($item->category_id);
                                                    $cat = $cat['category_name'];
                                                @endphp
                                                <td>
                                                    {{ $cat }}
                                                </td>

                                                <td>{{ $item->blogs_publish_dt }}</td>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a class="avatar avatar-sm me-2 cursor-arrow">
                                                            @if (trim($item->author->profile_image !== ''))
                                                                <img class="avatar-img"
                                                                    src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}"
                                                                    alt="User Image">
                                                            @else
                                                                <img class="avatar-img"
                                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                                    alt="User Image">
                                                            @endif
                                                        </a>
                                                        <a class="cursor-arrow">{{ $item->author->name }} <br>
                                                            <span
                                                                class="link-primary cursor-arrow">#GOC{{ str_pad($item->blog_author_id, 6, '0', STR_PAD_LEFT) }}</span></a>
                                                    </h2>
                                                </td>
                                                <td>
                                                    <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                    data-id="{{ $item->blog_id }}" onclick="viewEndorsementsListShow(event,{{ $item->blog_id }})">
                                                        <div class="user-guest-pills d-flex align-items-center">
                                                            @php
                                                                $endorsers = $item->latestEndorsers;
                                                                $c = 1;
                                                            @endphp
                                                            @foreach ($endorsers as $endorser)
                                                                <div class="user-guest">
                                                                    @if (trim($endorser->profile->profile_image) !== '')
                                                                        <img class="guest-profile"
                                                                            id="guest{{ $c }}"
                                                                            src="{{ asset('assets/profile_image/' . $endorser->profile->profile_image) }}"
                                                                            alt=""
                                                                            title="{{ $endorser->profile->name }}">
                                                                    @else
                                                                        <img class="guest-profile"
                                                                            id="guest{{ $c }}"
                                                                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                                            alt="" title="">
                                                                    @endif
                                                                    <span class="fs-12 text-center text-muted">
                                                                        {{-- {{ \Illuminate\Support\Str::limit($endorser->name, 10) }} --}}
                                                                    </span>
                                                                </div>
                                                                @php
                                                                    $c = $c + 1;
                                                                @endphp
                                                            @endforeach
                                                            @if (count($endorsers) > 3)
                                                                <div class="guest-number text-muted w-600 fs-12 mt-1">
                                                                    <span>+{{ count($endorsers) - 3 }}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="View">
                                                            <i class="fa fa-file-text"></i>
                                                        </p>
                                                        <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                            title="Share">
                                                            <i class="fa fa-share-alt"></i>
                                                        </p>
                                                        @php
                                                            // dd(explode(',',Auth::user()->designation));
                                                        @endphp
                                                        @if (in_array('Professional', array_map('trim', explode(',', Auth::user()->designation))))
                                                            <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                                title="Endorse">
                                                                <i class="fa fa-user-plus"></i>
                                                            </p>
                                                        @endif

                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse
                                        {{-- <tr>
                                            <td>
                                                <h2 class="table-avatar">
                                                    <a class="avatar avatar-sm me-2 cursor-arrow">
                                                        <img class="event-img"
                                                            src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}"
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
                                            <td>
                                                <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                                    data-bs-target="#viewEndorsements">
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
                                                    data-bs-target="#viewEndorsements">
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
                                                <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                        title="View">
                                                        <i class="fa fa-file-text"></i>
                                                    </p>
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                        title="Share">
                                                        <i class="fa fa-share-alt"></i>
                                                    </p>
                                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                                        title="Endorse">
                                                        <i class="fa fa-user-plus"></i>
                                                    </p>

                                                </div>
                                            </td>
                                        </tr> --}}


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>


            </div>

            <div class="tab-pane fade " id="myArticle" role="tabpanel" aria-labelledby="upcoming-tab">
                {{-- <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-end">
                            <button class="btn default-btn btn-add-address m-2 mt-2" id="toggleFormBtn">+ Add a New
                                Article</button>
                            
                        </div>
                    </div>
                </div> --}}
                <div class="row">
                    <div class="col-12">
                        <div class="event-filter d-flex mb-2 py-1  justify-content-between align-items-center border-1">
                            <div class="event-list-filter d-flex justify-content-start align-items-center gap-3 ">
                                <p class="event-list-filter-item active mb-0" id="articleAll">All</p>
                                <p class="event-list-filter-item mb-0" id="articleStage">Stage</p>
                                <span class="font-14   d-block">Showing 0-0 of 0 results</span>
                            </div>
                            <div class="rp d-flex justify-content-end align-items-center gap-3">

                                <div class="right-heading d-flex align-items-center">

                                    <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                        <select class="d-block mt-2 mb-2 height-30">
                                            <option value="latest_first">Filter</option>
                                            <option value="submitted">Submitted</option>
                                            <option value="published">Published</option>
                                            <option value="endorsed">Endorsed</option>

                                        </select>
                                    </div>
                                </div>



                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">

                        <div class="mt-1  adresslist " id="allBlogSection">
                            @php
                                // dd($userBlog);
                            @endphp
                            @forelse ($userBlog as $item)
                                @php
                                    // dd($item);
                                @endphp
                                <div class="card db-card-shadow border-0">
                                    <div class="card-body-article   p-3 pt-4 ">
                                        <div class="d-flex flex-column flex-md-row  post grid-post hidden-section ">
                                            <div class="myarticle-img overflow-hidden me-md-4   mb-md-0">
                                                <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $item->blog_thumbnail }}"
                                                    alt="No image" class="imgsrc w-170 he-117 mt-2">
                                            </div>
                                            <div
                                                class="d-flex flex-column justify-content-between align-items-start w-100">
                                                <div class="w-100">
                                                    <div
                                                        class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between align-items-center ">
                                                        <div>
                                                            <h4 class="fw-bold  mb-0  ">
                                                                {{ substr($item->blog_name, 0, 35) }}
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
                                                    <p class="mb-0 fs-13">
                                                        {{ substr(strip_tags($item->blog_description), 0, 129) }}</p>
                                                    <div class="my-2 ">
                                                        <a href="" class=" me-3 text-muted fs-13"><span
                                                                class="w-500 ">{{ $item->blog_view_count }}
                                                                Views</span></a>
                                                        @php
                                                            $cmtCount = countBlogComment($item->blog_id);
                                                        @endphp
                                                        <a href="" class="text-muted fs-13"><span
                                                                class="w-500 ">{{ $cmtCount }}
                                                                Comments</span></a>
                                                    </div>
                                                    @php
                                                        $history = all_history_data_blog($item->blog_id);
                                                        // dd($history);
                                                    @endphp
                                                    <div class="container-status ">
                                                        <div class="card border-0">
                                                            <div class="row d-flex justify-content-center">
                                                                <div class="col-12">
                                                                    <ul id="progressbar"
                                                                        class="text-center DProgress-bar">
                                                                        @foreach ($history as $index => $data)
                                                                            <li
                                                                                class=" {{ $data->activity_type === 'User Blog Added' ? 'active' : '' }} step0">
                                                                                <span class="mt-2">
                                                                                    Scheduled
                                                                                    ({{ $data->date }})
                                                                                </span>
                                                                            </li>
                                                                        @endforeach
                                                                        {{-- <li class="active step0"><span class="mt-2">
                                                                                Scheduled
                                                                                (11-04-2024)
                                                                            </span></li>
                                                                        <li class="active step0"><span class="mt-2">
                                                                                Reviewed
                                                                                (11-04-2024) </span></li>
                                                                        <li class="active step0"><span class="mt-2">
                                                                                Edited
                                                                                (11-04-2024)</span></li>
                                                                        <li class="active step0"><span class="mt-2">
                                                                                Endorsement
                                                                                (11-04-2024) </span></li> --}}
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
                            @empty
                                <div class="card db-card-shadow border-0 mt-3">
                                    <div
                                        class="card-body-article d-flex justify-content-center align-items-center   p-4 pb-4 ">
                                        <div class="text-center mb-4" id="no-address">
                                            <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}"
                                                trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                style="width:60px;height:60px">

                                            <h5 class="mt-2">No Articles Found.</h5>
                                            <p class="text-muted mb-0 fs-13">You have not submitted any Articles for
                                                Publishing.
                                            </p>
                                            <a href="" class="text-main-color w-500 fs-14">Click Here to submit
                                                your first
                                                Article.</a>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                            {{-- <div class="card db-card-shadow border-0">
                                <div class="card-body-article   p-3 pt-4 ">
                                    <div class="d-flex flex-column flex-md-row  post grid-post hidden-section ">
                                        <div class="myarticle-img overflow-hidden me-md-4   mb-md-0">
                                            <img src="{{ asset('assets-frontend/img/blog/blog-2.jpg') }}" alt="No image"
                                                class="imgsrc w-170 he-117 mt-2">
                                        </div>
                                        <div class="d-flex flex-column justify-content-between align-items-start w-100">
                                            <div class="w-100">
                                                <div
                                                    class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between align-items-center ">
                                                    <div>
                                                        <h4 class="fw-bold  mb-0  ">
                                                            Article 111111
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
                                                            class="w-500 ">232
                                                            Views</span></a>
                                                    <a href="" class="text-muted fs-13"><span class="w-500 ">39
                                                            Comments</span></a>
                                                </div>
                                                <div class="container-status ">
                                                    <div class="card border-0">
                                                        <div class="row d-flex justify-content-center">
                                                            <div class="col-12">
                                                                <ul id="progressbar" class="text-center DProgress-bar">
                                                                    <li class="active step0"><span class="mt-2">
                                                                            Scheduled
                                                                            (11-04-2024)</span></li>
                                                                    <li class="active step0"><span class="mt-2">
                                                                            Reviewed
                                                                            (11-04-2024) </span></li>
                                                                    <li class="active step0"><span class="mt-2"> Edited
                                                                            (11-04-2024)</span></li>
                                                                    <li class="active step0"><span class="mt-2">
                                                                            Endorsement
                                                                    <li class="active step0"><span class="mt-2">
                                                                            Endorsement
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
                            </div> --}}

                        </div>
                        {{-- for empty article by user start --}}
                        {{-- <div class="card db-card-shadow border-0 mt-3">
                            <div class="card-body-article d-flex justify-content-center align-items-center   p-4 pb-4 ">
                                <div class="text-center mb-4" id="no-address">
                                    <img class="mt-2" src="http://127.0.0.1:8000/assets-frontend/img/wishlist.svg"
                                        trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                        style="width:60px;height:60px">

                                    <h5 class="mt-2">No Articles Found.</h5>
                                    <p class="text-muted mb-0 fs-13">You have not submitted any Articles for Publishing.
                                    </p>
                                    <a href="" class="text-main-color w-500 fs-14">Click Here to submit your first
                                        Article.</a>
                                </div>
                            </div>
                        </div> --}}
                        {{-- for empty article by user start --}}

                    </div>
                </div>

            </div>


            <div class="tab-pane fade" id="Comments" role="tabpanel" aria-labelledby="past-tab">
                <div class="row">
                    <div class="col-12">
                        <div class="event-filter d-flex mb-2 py-1  justify-content-between align-items-center border-1">
                            <div
                                class="event-list-filter comment-filter d-flex justify-content-start align-items-center my-2 gap-3">
                                <p class="event-list-filter-item active mb-0" id="allcmt">All</p>
                                <p class="event-list-filter-item mb-0" id="cmtGiven">Given</p>
                                <p class="event-list-filter-item mb-0" id="cmtRecevied">Recieved</p>
                                <span class="font-14   d-block" id="resultCount">Showing 0-0 of 0 results</span>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="mt-1  adresslist   " id="allCommentSection">
                            @isset($allComments)
                                @include('frontend.Partials.knowledge_article_comment', [
                                    'allComments' => $allComments,
                                    'status' => $status,
                                ])
                            @endisset
                        </div>
                        {{-- @isset($allComments)
                            @if ($allComments->hasPages())
                                <div class="col-lg-12">
                                    <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                        style="display: flex; justify-content: center;">
                                        @if ($allComments->onFirstPage())
                                            <a href="javascript:void(0);" class="next page-numbers disabled"
                                                aria-disabled="true" aria-label="@lang('pagination.previous')">
                                                <i class="bx bx-left-arrow-alt"></i>
                                            </a>
                                        @else
                                            <a href="{{ $allComments->appends(['tab' => 'comments'])->previousPageUrl() }}"
                                                class="page-numbers {{ $allComments->currentPage() == $i ? 'current' : '' }}">

                                                class="next page-numbers" rel="prev" aria-label="@lang('pagination.previous')">
                                                <i class="bx bx-left-arrow-alt"></i>
                                            </a>
                                        @endif

                                        @php
                                            $start = $allComments->currentPage() - 2;
                                            $end = $allComments->currentPage() + 2;
                                            if ($start < 1) {
                                                $start = 1;
                                                $end += 1;
                                            }
                                            if ($end >= $allComments->lastPage()) {
                                                $end = $allComments->lastPage();
                                            }
                                        @endphp
                                        @if ($start > 1)
                                            <a href="{{ $allComments->appends(['tab' => 'comments'])->url(1) }}"
                                                class="page-numbers">1</a>
                                            @if ($allComments->currentPage() != 4)
                                                <span class="page-numbers disabled">...</span>
                                            @endif
                                        @endif

                                        @for ($i = $start; $i <= $end; $i++)
                                            <a href="{{ $allComments->appends(['tab' => 'comments'])->url($i) }}"
                                                class="page-numbers {{ $allComments->currentPage() == $i ? 'current' : '' }}">
                                                {{ $i }}
                                            </a>
                                        @endfor

                                        @if ($end < $allComments->lastPage())
                                            @if ($allComments->currentPage() + 3 != $allComments->lastPage())
                                                <span class="page-numbers disabled">...</span>
                                            @endif
                                            <a href="{{ $allComments->appends(['tab' => 'comments'])->url($allComments->lastPage()) }}"
                                                class="page-numbers">
                                                {{ $allComments->lastPage() }}
                                            </a>
                                        @endif

                                        @if ($allComments->hasMorePages())
                                            <a href="{{ $allComments->appends(['tab' => 'comments'])->nextPageUrl() }}"
                                                class="next page-numbers" rel="next" aria-label="@lang('pagination.next')">
                                                <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        @else
                                            <a href="javascript:void(0);" class="next page-numbers disabled"
                                                aria-disabled="true" aria-label="@lang('pagination.next')">
                                                <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif


                        @endisset --}}
                        {{-- start --}}
                        @isset($allComments)
                            @if ($allComments->hasPages())
                                <div class="col-lg-12" id="allCommentPagination">
                                    @include('frontend.Partials.knowledge_article_comment_pagination', [
                                        'allComments' => $allComments,
                                        'status' => $status,
                                    ])
                                </div>
                            @endif
                        @endisset

                        {{-- end --}}
                    </div>
                </div>


            </div>
            <div class="tab-pane fade endrosmentSection" id="all-registrations" role="tabpanel"
                aria-labelledby="all-registrations">
                <div class=" py-2 px-3 bg-light-pink mb-3 rounded ">
                    <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Lorem ipsum dolor sit amet consectetur
                        adipisicing elit. Quod quam doloribus ducimus asperiores perferendis omnis quidem debitis nobis!
                        Consectetur, nulla.</p>
                </div>
                <div class="event-filter d-flex mb-2 py-1  justify-content-between align-items-center border-1"
                    id="endrosmentSection">
                    <div class="endorsement-filter d-flex justify-content-start align-items-center gap-3  my-2"
                        id="endorsement-filter">
                        <p class="event-list-filter-item active mb-0" id="invitesEndo">Invites</p>
                        <p class="event-list-filter-item mb-0" id="givenEndo">Given</p>
                        <p class="event-list-filter-item mb-0" id="receivedEndo">Recieved</p>
                        <span class="font-14   d-block" id="showData">Showing 0-0 of 0 results</span>
                        {{-- <p class="event-list-filter-item active mb-0">All</p>
                        <p class="event-list-filter-item mb-0">Given</p>
                        <p class="event-list-filter-item mb-0">Recieved</p>
                        <span class="font-14   d-block">Showing 1–9 of 26 results</span> --}}
                    </div>
                    {{-- <div class="rp d-flex justify-content-end align-items-center gap-3">

                        <div class="right-heading d-flex align-items-center">
                            <div class="endorsement-invites-filter d-flex justify-content-start align-items-center gap-3 ">
                                <p class="event-list-filter-item active mb-0">Total Endorsement Invites
                                </p>
                                <p class="event-list-filter-item mb-0">Endorsements Done
                                </p>
                                <p class="event-list-filter-item mb-0">Endorsements Pending

                                </p>

                            </div>

                        </div>



                    </div> --}}
                </div>
                <div class="custom-new-table">
                    <div class="table-responsive">
                        <table class="table table-hover table-center mb-0">
                            <thead>
                                <tr>
                                    <th>Article Image </th>
                                    <th>Article Name </th>
                                    <th>Category</th>
                                    <th>Author</th>
                                    <th>Publish Date</th>
                                    <th>All Endorsements </th>
                                    <th>My Endorsement </th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="endoTableBody">
                                @isset($allEndo)
                                    @include('frontend.Partials.knowledge_article_endrosment_page', [
                                        'allEndo' => $allEndo,
                                        'status' => $status,
                                    ])
                                @endisset
                            </tbody>
                        </table>
                        @isset($allEndo)
                            @if ($allEndo->hasPages())
                                <div class="col-lg-12" id="endoPagination">
                                    @include('frontend.Partials.knowledge_article_endrosment_pagination', [
                                        'allEndo' => $allEndo,
                                        'status' => $status,
                                    ])
                                </div>
                            @endif
                        @endisset
                    </div>
                    {{-- <div class="table-responsive">
                        <table class="table table-hover table-center mb-0">
                            <thead>
                                <tr>
                                    <th>Article Image </th>
                                    <th>Article Name </th>
                                    <th>Category</th>
                                    <th>Author</th>
                                    <th>Publish Date</th>
                                    <th>All Endorsements </th>
                                    <th>My Endorsement </th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a class="avatar avatar-sm me-2 cursor-arrow">
                                                <img class="event-img"
                                                    src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-6.jpg"
                                                    alt="User Image">
                                            </a>
                                        </h2>
                                    </td>
                                    <td>Lorem ipsum dolor sit</td>
                                    <td>Nutrition For Autism</td>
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
                                    <td>21 Mar 2024,<br> 10:30 AM</td>
                                    <td>
                                        <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                            data-bs-target="#viewEndorsements">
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
                                        <span class="badge badge-xs p-2 badge-soft-green inline-flex align-items-center"><i
                                                class="fa fa-circle me-1 fs-7"></i>Invited To Endorse</span>

                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                            <p
                                                class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600">
                                                View & Endorse
                                            </p>
                                            <p
                                                class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color ">
                                                Undo</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a class="avatar avatar-sm me-2 cursor-arrow">
                                                <img class="event-img"
                                                    src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-5.jpg"
                                                    alt="User Image">
                                            </a>

                                        </h2>
                                    </td>
                                    <td>Lorem ipsum dolor sit</td>
                                    <td>Nutrition For Autism</td>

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
                                    <td>28 Mar 2024,<br> 11:40 AM</td>
                                    <td>
                                        <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                                            data-bs-target="#viewEndorsements">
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
                                        <span
                                            class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                                                class="fa fa-circle me-1 fs-7"></i>Endorsed</span>

                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                                            <p
                                                class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600">
                                                View & Endorse
                                            </p>
                                            <p
                                                class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color ">
                                                Undo</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div> --}}
                </div>
            </div>

        </div>
    </div>
    <div class="modal fade flip" id="EditCmtModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header  border-0"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>

                        <h2 class="mb-0"> Edit Reply</h2>


                    </div>

                </div>
                <div class="modal-body ">
                    <div class=" ">
                        <div class="card  ">
                            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                Edit your Reply
                            </div>
                            <div class="card-body">
                                <form action="#" method="POST" class="register-form" id="editCommentReplyForm">
                                    @csrf
                                    <input type="hidden" id="comment_reply_id" name="comment_reply_id" value="">
                                    <div class="form-group mb-4">
                                        <label class="required">Edit Reply</label>
                                        <textarea name="blog_cmt" id="blog_cmt" class="form-control" rows="3"></textarea>
                                        <div class="invalid-feedback text-start">Enter your reply</div>
                                    </div>
                                    <button type="submit" id="editCommentReply"
                                        class="btn default-btn btn-lg float-end">Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="confirmCancellationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>

                        <h2 class="mb-0">Delete Comment</h2>


                    </div>
                </div>
                <div class="modal-body">
                    <p class="fs-6">Comment will be deleted permanently. Action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCancelEvent" class="default-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: var(--mainColor);">
                        <i class="fa fa-ban"></i> Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="viewEndorsementsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header  "> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> All Endorsements</h2>
                            <span class="text-muted fs-13">Total Endorsements: <span id="dataCount">0</span></span>
                        </div>
                    </div>

                </div>
                <div class="modal-body ">
                    <div class="all-endorsements d-flex flex-column gap-2" id="allEndoModel">

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- modal start --}}
    <div class="modal fade flip" id="endoactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to Endrosed this Blog ?</h4>
                        <p class="text-muted fs-15 mb-4">&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('endrosment_action_post') }}" method="post"
                                id="endoActionModalForm">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_cat_id">
                                <button type="button" class="btn btn-danger" id="endorsed_blog_btn">Yes,
                                    Endrosed It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="undoactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to Undo the Endrosed Blog ?</h4>
                        <p class="text-muted fs-15 mb-4">&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('undrosment_action_post') }}" method="post"
                                id="undoActionModalForm">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_id">
                                <button type="button" class="btn btn-danger" id="undorsed_blog_btn">Yes,
                                    Undo It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <div>
                        <h3>Fill Up The Bio Details to continue</h3>
                    </div>
                    <form action="#" method="post" class="bio-form" id="bioFormPost" onsubmit="SubmitBioForm(e)">
                        @csrf
                        <div class="form-group parent-group1 mb-4">
                            <div class="profileImage">
                                <div class="circle">
                                    <img class="profile-pic"
                                        @if (Auth::user()->profile_image != null && Auth::user()->profile_image != " ") src ="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}"
                                        @else
                                        {{-- src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg" @endif> --}}
                                        src="{{ asset('assets-frontend/img/user.jpg') }}" @endif>
                                </div>
                                <div class="p-image">
                                    <p for="image-section" class="custom-file-upload" id="custom-file-upload">
                                        Change/Update File
                                    </p>
                                    <input class="file-upload" type="file" accept="image/*"
                                        style="padding-left: 90px;" name="profile_image" id="image-section" />
                                </div>
                            </div>
                            <div class="invalid-feedback text-start">Please select a valid image</div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="required">Enter your short description</label>
                            <input type="text" id="short_desc" class="form-control" value=""
                                name="short_desc">
                            <div class="invalid-feedback text-start">Please enter a short description</div>
                        </div>
                        <div class="form-group mb-4">
                            <label class="required">Enter your long description</label>
                            <textarea name="long_desc" class="form-control" id="long_desc" cols="95" rows="10"></textarea>
                            <div class="invalid-feedback text-start">Please enter a long description</div>
                        </div>
                        <div class="form-group mb-4">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="basic-url" class="form-label">Enter Facebook Link</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-brands fa-facebook-f"></i></span>
                                            <input type="text" class="form-control" id="facebook_link"
                                                name="facebook_link" aria-describedby="basic-addon3">
                                            <div class="invalid-feedback text-start">Please enter a valid Facebook URL
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="basic-url" class="form-label">Enter Instagram Link</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-brands fa-instagram"></i></span>
                                            <input type="text" class="form-control" id="instagram_link"
                                                name="instagram_link" aria-describedby="basic-addon3">
                                            <div class="invalid-feedback text-start">Please enter a valid Instagram URL
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="basic-url" class="form-label">Enter Twitter Link</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-brands fa-twitter"></i></span>
                                            <input type="text" class="form-control" id="twitter_link"
                                                name="twitter_link" aria-describedby="basic-addon3">
                                            <div class="invalid-feedback text-start">Please enter a valid Twitter URL</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="basic-url" class="form-label">Enter Linkedin Link</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-brands fa-linkedin"></i></span>
                                            <input type="text" class="form-control" id="linkedin_link"
                                                name="linkedin_link" aria-describedby="basic-addon3">
                                            <div class="invalid-feedback text-start">Please enter a valid LinkedIn URL
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group" style="margin-top: 20px;">
                                        <label for="basic-url" class="form-label">Enter Youtube Link</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-brands fa-youtube"></i></span>
                                            <input type="text" class="form-control" id="youtube_link"
                                                name="youtube_link" aria-describedby="basic-addon3">
                                            <div class="invalid-feedback text-start">Please enter a valid YouTube URL</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="basic-url" class="form-label1"
                                            style="position: static;padding-right:190px;">Enter Your gender <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-groupGen justify-content-evenly">
                                            <div class="genderDiv col-3" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                data-bs-placement="top" title="" data-bs-original-title="Female">
                                                <i class="fa-solid fstDiv fa-venus"></i>
                                            </div>
                                            <div class="genderDiv col-3 secDiv" data-bs-toggle="tooltip"
                                                data-bs-trigger="hover" data-bs-placement="top" title=""
                                                data-bs-original-title="Male">
                                                <i class="fa-solid fa-mars-stroke-up"></i>
                                            </div>
                                            <div class="genderDiv col-3 lastDiv" data-bs-toggle="tooltip"
                                                data-bs-trigger="hover" data-bs-placement="top" title=""
                                                data-bs-original-title="Transgender">
                                                <i class="fa-solid fa-transgender"></i>
                                            </div>
                                            <div class="genderDiv col-3 thirdDiv" data-bs-toggle="tooltip"
                                                data-bs-trigger="hover" data-bs-placement="top" title="Prefer Not To Say"
                                                data-bs-original-title="Prefer Not To Say">
                                                <i class="fa-solid fa-ban"></i>
                                            </div>
                                            <input type="hidden" name="gender" id="gender_value">
                                        </div>
                                        <div class="invalid-feedback text-start">Please select a gender</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" id="submitBioForm" class="btn btn-primary btn-lg w-100">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- modal end --}}
@endsection
@section('script')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script> --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/protonet-jquery.inview/1.1.2/jquery.inview.min.js"></script> --}}
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const steps = document.querySelectorAll('.DProgress-bar li.active, .DProgress-bar li.Canceled');
            steps.forEach((step, index) => {
                const delay = 300 * index;
                setTimeout(() => {
                    step.classList.add('flow');
                }, delay);
            });
        });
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
            const filterContainer = document.querySelector(".event-list-filter");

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
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".comment-filter");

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
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".endorsement-filter");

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
        document.addEventListener("DOMContentLoaded", function() {
            const filterContainer = document.querySelector(".endorsement-invites-filter");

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
    {{-- <script>
        $(document).ready(function() {
            $('.event-list-filter-item').on('click', function(e) {
                e.preventDefault();
                $('.event-list-filter-item').removeClass('active');
                $(this).addClass('active');
                const selectedData = $(this).attr('id');
                $.ajax({
                    type: "GET",
                    url: "{{ route('retrive_cmt_data') }}",
                    data: {
                        selectedData: selectedData
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            console.log(response.html);

                            $('#allCommentSection').html('');
                            $('#allCommentSection').html(response.html);
                            $('#resultCount').text('');
                            $('#resultCount').text(
                                `Showing ${response.start}-${response.end} of ${response.total} results`
                            );
                        } else {
                            $('#allCommentSection').html(
                                '<p class="text-muted">No comments found.</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        $('#allCommentSection').html(
                            '<p class="text-danger">An error occurred while fetching comments.</p>'
                        );
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');

            if (activeTab === 'comments') {
                const commentTabButton = document.querySelector('button[data-bs-target="#Comments"]');
                if (commentTabButton) {
                    new bootstrap.Tab(commentTabButton).show();
                }
            }
        });
    </script> --}}
    <script>
        let selectedData = 'allcmt'; // default

        $(document).ready(function() {
            // On filter click (All, Given, Received)
            $('#Comments .event-list-filter-item').on('click', function(e) {
                e.preventDefault();
                $('#Comments .event-list-filter-item').removeClass('active');
                $(this).addClass('active');
                selectedData = $(this).attr('id'); // update globally

                loadComments(1); // load page 1 with selected filter
            });

            // Handle pagination click using event delegation
            $(document).on('click', '#Comments .pagination-area a.page-numbers', function(e) {
                e.preventDefault();
                let pageUrl = $(this).attr('href');
                let urlParams = new URLSearchParams(pageUrl.split('?')[1]);
                let page = urlParams.get('page') || 1;

                loadComments(page);
            });

            // Load comments with pagination + selectedData
            function loadComments(page = 1) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('retrive_cmt_data') }}",
                    data: {
                        selectedData: selectedData,
                        page: page
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $('#allCommentSection').html(response.html);
                            $('#allCommentPagination').html(response.pagination);
                            $('#resultCount').text(
                                `Showing ${response.start}-${response.end} of ${response.total} results`
                            );
                        } else {
                            $('#allCommentSection').html(
                                '<p class="text-muted">No comments found.</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#allCommentSection').html('<p class="text-danger">An error occurred.</p>');
                    }
                });
            }

            // Optional: load comments if tab is active on page load
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            if (activeTab === 'comments') {
                const commentTabButton = document.querySelector('button[data-bs-target="#Comments"]');
                if (commentTabButton) {
                    new bootstrap.Tab(commentTabButton).show();
                }
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '#past-tab', function() {
                // console.log("past-tab clicked for active all sub-tab");
                $('#Comments #allcmt').click();
            });
        });
        $(document).ready(function() {
            $(document).on('click', '#myArticleBtn', function() {
                // console.log("articleAll");
                $('#myArticle #articleAll').click();
            });
        });
        $(document).ready(function() {
            $(document).on('click', '#endorsment-tab', function() {
                // console.log("articleAll");
                $('#endrosmentSection #invitesEndo').click();
            });
        });
    </script>
    <script>
        let selectedEndoData = 'invitesEndo'; // default
        $(document).ready(function() {
            $('.endorsement-filter .event-list-filter-item').on('click', function(e) {
                e.preventDefault();
                $('.event-list-filter-item').removeClass('active');
                $(this).addClass('active');
                selectedEndoData = $(this).attr('id'); // update globally

                loadEndoData(1); // load page 1 with selected filter
            });
            $(document).on('click', '.endrosmentSection .pagination-area a.page-numbers', function(e) {
                e.preventDefault();
                let pageUrl = $(this).attr('href');
                let urlParams = new URLSearchParams(pageUrl.split('?')[1]);
                let page = urlParams.get('page') || 1;

                loadEndoData(page);
            });

            function loadEndoData(page = 1) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('retrive_endo_data') }}",
                    data: {
                        selectedEndoData: selectedEndoData,
                        page: page
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            if (response.status == 200) {
                                console.log("data update");
                                // 
                                $('#endoTableBody').html('');
                                $('#endoPagination').html('');
                                $('#endrosmentSection #showData').text('');
                                // 
                                $('#endoTableBody').html(response.html);
                                $('#endoPagination').html(response.pagination);
                                $('#endrosmentSection #showData').text(
                                    `Showing ${response.start}-${response.end} of ${response.total} results`
                                );
                            } else {
                                $('#endoTableBody').html(
                                    '<p class="text-muted">No Endorsment data found.</p>');
                            }
                        } else {

                        }
                    },
                    error: function(xhr, status, error) {
                        // $('#allCommentSection').html('<p class="text-danger">An error occurred.</p>');
                    }
                });
            }
            // const urlParams = new URLSearchParams(window.location.search);
            // const activeTab = urlParams.get('tab');
            // if (activeTab === 'comments') {
            //     const commentTabButton = document.querySelector('button[data-bs-target="#Comments"]');
            //     if (commentTabButton) {
            //         new bootstrap.Tab(commentTabButton).show();
            //     }
            // }
        });
    </script>
    <script>
        // approveModal
        function endoAction(e, item_id) {
            var endoactionModal = new bootstrap.Modal(document.getElementById('endoactionModal'), {
                keyboard: false
            });
            $('#selected_cat_id').val(item_id);
            endoactionModal.show();
        }
        $(document).on('click', '#endorsed_blog_btn', function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        })

        function undoAction(e, item_id) {
            var undoactionModal = new bootstrap.Modal(document.getElementById('undoactionModal'), {
                keyboard: false
            });
            console.log(item_id);
            $('#selected_id').val(item_id);
            undoactionModal.show();
        }
        $(document).on('click', '#undorsed_blog_btn', function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        })
    </script>
    <script>
        function viewEndorsementsListShow(e, item_id) {
            var viewEndorsementsModal = new bootstrap.Modal(document.getElementById('viewEndorsementsModal'), {
                keyboard: false
            });
            const profileImageBase = "{{ asset('assets/profile_image') }}";
            const defaultProfileImage = "{{ asset('assets-frontend/img/no-photo-available-icon.png') }}";
            // $('#selected_cat_id').val(item_id);
            $.ajax({
                type: "GET",
                url: "{{ route('retrive_endose_list') }}",
                data: {
                    id: item_id
                },
                success: function(response) {
                    console.log(response);
                    const container = $('#viewEndorsementsModal #allEndoModel');
                    container.empty();
                    $('#viewEndorsementsModal #dataCount').text(response.count);
                    // $('#viewEndorsementsModal #allEndoModel').html();
                    if (response.count > 0 && Array.isArray(response.data)) {
                        response.data.forEach(item => {
                            const profile = item.profile;
                            const userName = profile.name ||
                                `${profile.first_name} ${profile.last_name}`;
                            const profileImage = profile.profile_image && profile.profile_image
                                .trim() !== '' ?
                                `${profileImageBase}/${profile.profile_image}` :
                                defaultProfileImage;
                            console.log(item.profile.profile_image);
                            const endorsementHtml = `
                    <div class="d-flex justify-content-start align-items-center gap-2">
                        <div class="endorsed-image">
                            <img src="${profileImage}" alt="">
                        </div>
                        <div class="endorsed-name">
                            <p>${userName}</p>
                        </div>
                    </div>`;

                            container.append(endorsementHtml);
                        });
                    } else {
                        container.html('<p>No endorsements found.</p>');
                    }
                },
                error: function(error) {
                    console.log('Error fetching endorsements:', error);
                    $('#allEndoModel').html('<p>Something went wrong.</p>');
                }
            });
            viewEndorsementsModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            var shouldShowModal = {{ $shouldShowModal ? 'true' : 'false' }};

            $('#toggleFormBtn').on('click', function(e) {
                e.preventDefault();

                if (shouldShowModal) {
                    // console.log("modal for bio form");
                    var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                        keyboard: false
                    });
                    deleteCategory.show();
                    $('#deleteCategory').on('shown.bs.modal', function() {
                        $('#short_desc').focus();
                    });
                } else {
                    console.log("redirect route");
                    window.location.href = window.location.origin + "/user-add-article";
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }


            $(".file-upload").on('change', function() {
                readURL(this);
            });

            $(".upload-button").on('click', function() {
                $(".file-upload").click();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#image-section').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $('.custom-file-upload').text(fileName);
                } else {
                    $('.custom-file-upload').text('Change/Update File');
                }
                $('.profileImage').removeClass('is-invalid');
                $('.profileImage').siblings('.invalid-feedback').hide();
            });
            $('.genderDiv').on('click', function() {
                $('.genderDiv').removeClass('selected');
                $(this).addClass('selected');
                $('#gender_value').val($(this).data('bs-original-title').toLowerCase());
                $('.input-groupGen').removeClass('is-invalid');
                $('.input-groupGen').siblings('.invalid-feedback').hide();
            });
            $('#submitBioForm').on('click', function(e) {
                e.preventDefault();
                submitBioFormFunction();
            });

            function SubmitBioForm(e) {
                e.preventDefault();
                submitBioFormFunction(e);
            }
            $(".custom-file-upload").on('click', function() {
                $("#image-section").trigger('click');
            });

            // function submitBioFormFunction(e) {
            //     console.log('function called successfully 1 1');
            //     var imageInput = $('#image-section')[0];
            //     var file = imageInput.files[0];
            //     if (!file) {
            //         $('.profileImage').addClass('is-invalid');
            //         $('.profileImage').siblings('.invalid-feedback').text('Please select an image').show();
            //         Snackbar.show({
            //             text: 'Upload The Profile image To Continue',
            //             pos: 'bottom-center'
            //         });
            //         return;
            //     }

            //     var allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            //     if (!allowedTypes.includes(file.type)) {
            //         $('.profileImage').addClass('is-invalid');
            //         $('.profileImage').siblings('.invalid-feedback').text(
            //             'Please select a valid image file (JPEG, PNG, or GIF)').show();
            //             Snackbar.show({
            //             text: 'Upload The Valid Profile image To Continue',
            //             pos: 'bottom-center'
            //         });
            //         return;
            //     }

            //     var maxSizeInMB = 15;
            //     var maxSizeInBytes = maxSizeInMB * 1024 * 1024;
            //     if (file.size > maxSizeInBytes) {
            //         $('.profileImage').addClass('is-invalid');
            //         $('.profileImage').siblings('.invalid-feedback').text(
            //             `Image size should be less than ${maxSizeInMB}MB`).show();
            //         return;
            //     }
            //     if ($('#short_desc').val().trim() === '') {
            //         $('#short_desc').addClass('is-invalid');
            //         $('#short_desc').siblings('.invalid-feedback').text('Please enter a short description');
            //         $('#short_desc').focus();
            //     } else if ($('#long_desc').val().trim() === '') {
            //         $('#long_desc').addClass('is-invalid');
            //         $('#long_desc').siblings('.invalid-feedback').text('Please enter a long description');
            //         $('#long_desc').focus();
            //     } else if (!validateSocialLink('facebook_link', isValidFacebookUrl)) {
            //         $('#facebook_link').focus();
            //     } else if (!validateSocialLink('instagram_link', isValidInstagramUrl)) {
            //         $('#instagram_link').focus();
            //     } else if (!validateSocialLink('twitter_link', isValidTwitterUrl)) {
            //         $('#twitter_link').focus();
            //     } else if (!validateSocialLink('linkedin_link', isValidLinkedInUrl)) {
            //         $('#linkedin_link').focus();
            //     } else if (!validateSocialLink('youtube_link', isValidYoutubeUrl)) {
            //         $('#youtube_link').focus();
            //     } else if ($('#gender_value').val() === '') {
            //         $('.input-groupGen').addClass('is-invalid');
            //         $('.input-groupGen').siblings('.invalid-feedback').show();
            //         $('.input-groupGen').focus();
            //     } else {
            //         // All validations passed, proceed with form submission
            //         console.log('Form is valid, proceeding with submission');

            //         $('#submitBioForm').text("");
            //         $('#submitBioForm').attr('disabled', true);
            //         $('#submitBioForm').append(
            //             '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            //         );

            //         var formData = new FormData($('#bioFormPost')[0]);
            //         $.ajax({
            //             type: "POST",
            //             url: "{{ route('bio_details_post') }}",
            //             data: formData,
            //             processData: false,
            //             contentType: false,
            //             success: function(response) {
            //                 if (response.status == 200) {
            //                     Snackbar.show({
            //                         text: 'Bio details updated successfully.',
            //                         pos: 'bottom-center'
            //                     });
            //                     new Notify({
            //                         status: 'success',
            //                         title: 'Bio Updated',
            //                         text: 'Your bio details have been updated successfully',
            //                         effect: 'fade',
            //                         speed: 300,
            //                         showIcon: true,
            //                         showCloseButton: true,
            //                         autoclose: true,
            //                         autotimeout: 2000,
            //                         gap: 20,
            //                         distance: 20,
            //                         type: 1,
            //                         position: 'right top'
            //                     });
            //                     setTimeout(function() {
            //                         window.location.reload();
            //                     }, 2000);
            //                 } else {
            //                     Snackbar.show({
            //                         text: 'An error occurred. Please try again.',
            //                         pos: 'bottom-center'
            //                     });
            //                     $('#submitBioForm').text("Submit");
            //                     $('#submitBioForm').attr('disabled', false);
            //                 }
            //             },
            //             error: function(xhr, status, error) {
            //                 Snackbar.show({
            //                     text: 'An error occurred. Please try again.',
            //                     pos: 'bottom-center'
            //                 });
            //                 $('#submitBioForm').text("Submit");
            //                 $('#submitBioForm').attr('disabled', false);
            //             }
            //         });
            //     }
            // }

            // function validateSocialLink(inputId, validationFunction) {
            //     let link = $(`#${inputId}`).val().trim();
            //     if (link === '') {
            //         $(`#${inputId}`).addClass('is-invalid');
            //         $(`#${inputId}`).siblings('.invalid-feedback').text('Please enter a URL');
            //         return false;
            //     } else if (!validationFunction(link)) {
            //         $(`#${inputId}`).addClass('is-invalid');
            //         $(`#${inputId}`).siblings('.invalid-feedback').text('Please enter a valid URL');
            //         return false;
            //     } else {
            //         $(`#${inputId}`).removeClass('is-invalid');
            //         return true;
            //     }
            // }

            // function isValidFacebookUrl(url) {
            //     return /^(https?:\/\/)?(www\.)?facebook.com\/[a-zA-Z0-9(\.\?)?]/.test(url);
            // }

            // function isValidInstagramUrl(url) {
            //     return /^(https?:\/\/)?(www\.)?instagram.com\/[a-zA-Z0-9_]+\/?$/.test(url);
            // }

            // function isValidTwitterUrl(url) {
            //     return /^(https?:\/\/)?(www\.)?twitter.com\/[a-zA-Z0-9_]+\/?$/.test(url);
            // }

            // function isValidLinkedInUrl(url) {
            //     return /^(https?:\/\/)?(www\.)?linkedin.com\/(in|company)\/[a-zA-Z0-9\-]+\/?$/.test(url);
            // }

            // function isValidYoutubeUrl(url) {
            //     return /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/.test(url);
            // }
            function submitBioFormFunction(e) {
                console.log('function called successfully');
                var imageInput = $('#image-section')[0];
                var file = imageInput.files[0];

                if (file) {
                    // $('.profileImage').addClass('is-invalid');
                    // $('.profileImage').siblings('.invalid-feedback').text('Please select an image').show();
                    // Snackbar.show({
                    //     text: 'Upload The Profile image To Continue',
                    //     pos: 'bottom-center'
                    // });
                    // return;
                    var allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!allowedTypes.includes(file.type)) {
                        $('.profileImage').addClass('is-invalid');
                        $('.profileImage').siblings('.invalid-feedback').text(
                            'Please select a valid image file (JPEG, PNG, or GIF)').show();
                        Snackbar.show({
                            text: 'Upload The Valid Profile image To Continue',
                            pos: 'bottom-center'
                        });
                        return;
                    }
                }

                if ($('#short_desc').val().trim() === '') {
                    $('#short_desc').addClass('is-invalid');
                    $('#short_desc').siblings('.invalid-feedback').text('Please enter a short description');
                    $('#short_desc').focus();
                    return;
                }

                if ($('#long_desc').val().trim() === '') {
                    $('#long_desc').addClass('is-invalid');
                    $('#long_desc').siblings('.invalid-feedback').text('Please enter a long description');
                    $('#long_desc').focus();
                    return;
                }

                var socialLinks = ['facebook_link', 'instagram_link', 'twitter_link', 'linkedin_link',
                    'youtube_link'
                ];
                var validationFunctions = [isValidFacebookUrl, isValidInstagramUrl, isValidTwitterUrl,
                    isValidLinkedInUrl, isValidYoutubeUrl
                ];

                for (var i = 0; i < socialLinks.length; i++) {
                    var linkValue = $('#' + socialLinks[i]).val().trim();
                    if (linkValue !== '' && !validationFunctions[i](linkValue)) {
                        $('#' + socialLinks[i]).addClass('is-invalid');
                        $('#' + socialLinks[i]).siblings('.invalid-feedback').text('Please enter a valid URL');
                        $('#' + socialLinks[i]).focus();
                        return;
                    }
                }
                if ($('#gender_value').val() === '') {
                    $('.input-groupGen').addClass('is-invalid');
                    $('.input-groupGen').siblings('.invalid-feedback').show();
                    $('.input-groupGen').focus();
                    return;
                }
                var formData = new FormData($('#bioFormPost')[0]);
                $.ajax({
                    url: "{{ route('bio_details_post') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            Snackbar.show({
                                text: 'Bio details updated successfully.',
                                pos: 'bottom-center'
                            });
                            new Notify({
                                status: 'success',
                                title: 'Bio Updated',
                                text: 'Your bio details have been updated successfully',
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
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        } else {
                            Snackbar.show({
                                text: 'An error occurr6ed. Please try again.',
                                pos: 'bottom-center'
                            });
                            $('#submitBioForm').text("Submit");
                            $('#submitBioForm').attr('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        Snackbar.show({
                            text: 'An error occurred. Please try again.',
                            pos: 'bottom-center'
                        });
                        $('#submitBioForm').text("Submit");
                        $('#submitBioForm').attr('disabled', false);
                    }
                });
            }

            function isValidFacebookUrl(url) {
                return url === '' || /^(https?:\/\/)?(www\.)?facebook.com\/[a-zA-Z0-9(\.\?)?]/.test(url);
            }

            function isValidInstagramUrl(url) {
                return url === '' || /^(https?:\/\/)?(www\.)?instagram.com\/[a-zA-Z0-9_]+\/?$/.test(url);
            }

            function isValidTwitterUrl(url) {
                return url === '' || /^(https?:\/\/)?(www\.)?twitter.com\/[a-zA-Z0-9_]+\/?$/.test(url);
            }

            function isValidLinkedInUrl(url) {
                return url === '' || /^(https?:\/\/)?(www\.)?linkedin.com\/(in|company)\/[a-zA-Z0-9\-]+\/?$/.test(
                    url);
            }

            function isValidYoutubeUrl(url) {
                return url === '' || /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/.test(url);
            }
            $('#short_desc, #long_desc').on('input', function() {
                if ($(this).val().trim() !== '') {
                    $(this).removeClass('is-invalid');
                }
            });

            $('.form-control[id$="_link"]').on('input', function() {
                let inputId = $(this).attr('id');
                let validationFunction;
                switch (inputId) {
                    case 'facebook_link':
                        validationFunction = isValidFacebookUrl;
                        break;
                    case 'instagram_link':
                        validationFunction = isValidInstagramUrl;
                        break;
                    case 'twitter_link':
                        validationFunction = isValidTwitterUrl;
                        break;
                    case 'linkedin_link':
                        validationFunction = isValidLinkedInUrl;
                        break;
                    case 'youtube_link':
                        validationFunction = isValidYoutubeUrl;
                        break;
                }
                if ($(this).val().trim() !== '' && validationFunction($(this).val().trim())) {
                    $(this).removeClass('is-invalid');
                }
            });

            $('.genderDiv').on('click', function() {
                $('.genderDiv').removeClass('selected');
                $(this).addClass('selected');
                $('#gender_value').val($(this).data('bs-original-title').toLowerCase());
                $('.input-groupGen').removeClass('is-invalid');
            });
        });
    </script>
    <script>
        $('.genderDiv').on('click', function(e) {
            let val = '';
            $(this).addClass("selected").siblings().removeClass("selected");

            if ($(this).find('.fa-venus').length > 0) {
                val = 'female';
            } else if ($(this).find('.fa-mars-stroke-up').length > 0) {
                val = 'male';
            } else if ($(this).find('.fa-transgender').length > 0) {
                val = 'transgender';
            } else if ($(this).find('.fa-ban').length > 0) {
                val = 'prefer_not_to_say';
            }

            $('#gender_value').val(val);
            console.log(val);
        });
    </script>
@endsection
