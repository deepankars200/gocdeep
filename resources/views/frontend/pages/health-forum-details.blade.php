@extends('frontend.layout.master_layout2')
{{-- @php
    dd($query);
@endphp --}}
@section('meta')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ Str::limit($query->qry_title, 58, '..') }}" />
    <meta property="og:description" content="{{ strip_tags($query->qry_desc) }}" />
    {{-- <meta property="og:image" content="{{ resizeImage('assets/infographic_image/' . $infographics->info_thumbnail) }}" /> --}}

    <meta name="twitter:card" content="summary_large_image">
    {{-- <meta name="twitter:site" content="@your_twitter_handle"> <!-- Optional --> --}}
    <meta name="twitter:title" content="{{ Str::limit($query->qry_title, 58, '..') }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($query->qry_desc), 158, '...') }}">
    {{-- <meta name="twitter:image" content="{{ resizeImage('assets/infographic_image/' . $infographics->info_thumbnail) }}"> --}}
    <meta name="twitter:url" content="{{ url()->current() }}">
@endsection
@section('main-content')
    <?php
    // dd(Auth::user());
    // dd($query);
    $url = $_SERVER['REQUEST_URI'];
    $url = explode('/', $url);
    $urlParts = explode('?', end($url));
    // print_r($url[1]);
    if (isset($urlParts[1])) {
        parse_str($urlParts[1], $queryParams);
        $tempVal = $queryParams['param'];
    } else {
        $tempVal = '';
    }
    ?>

    <div class="healthforum-ans  ">
        <div class="container-fluid">
            <div class="row hForum">
                <div class="col-lg-5 left-side-question">

                    <div class="hforum-question ">
                        <div class="question-inner">
                            <div class="share-forum">

                                <ul class="social-media2 d-flex flex-column gap-3 mt-3">
                                    <li>
                                        <x-facebook-share url="{{ url()->current() }}" />

                                    </li>
                                    <li>
                                        <x-x-share url="{{ url()->current() }}" :name="$query->qry_title" />
                                    </li>
                                    <li>
                                        <x-linked-in-share url="{{ url()->current() }}" />
                                    </li>
                                </ul>
                            </div>
                            <p class="text-muted text-start m-1"><span>All</span> / <span>HR Management</span> /
                                <span>Recruiting</span>
                            </p>
                            <h1>
                                {{ $query->qry_title }}
                            </h1>
                        </div>
                        <div class="comments-wrap ps-3 pt-1 pe-1 ">
                            <ul>
                                <li class="d-flex justify-content-start gap-3 align-items-center">
                                    <span>
                                        @if ($query->user->profile_image === '' || $query->user->profile_image === ' ' || $query->user->profile_image === null)
                                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="Image " class="inner-forum-qPerson2 ms-1"
                                                style="width:90px;height:90px;border-radius:50%;">
                                        @else
                                            <img src="{{ asset('assets/profile_image') }}/{{ $query->user->profile_image }}"
                                                alt="Image " class="inner-forum-qPerson2 ms-1"
                                                style="width:90px;height:90px;border-radius:50%;">
                                        @endif
                                        <span>
                                            <span class="">
                                                <h2 class="forum-inner-qPerson">{{ $query->user->name }} </h2>
                                                <span class="text-muted">{{ $query->user->designation }}</span>
                                            </span>
                                        </span>
                                </li>
                            </ul>
                        </div>
                    </div>


                </div>
                <div class="col-lg-7 pe-0">
                    <div class="hforum-answers">
                        <div class="question-person-section">
                            <div class="row align-items-center">
                                <div class="col-lg-10">
                                    <div
                                        class="question-head <?php if ($tempVal != 'Ans') {
                                            echo 'd-flex';
                                        } else {
                                            echo 'd-none';
                                        } ?>  align-items-center justify-content-start">
                                        <div class="question-person ">
                                            @if (Auth::user())
                                                @if (Auth::user()->profile_image && trim(Auth::user()->profile_image) != '')
                                                    <img class="q-person" id="qperson"
                                                        src="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}"
                                                        alt="user-img">
                                                @else
                                                    @if (Auth::user()->gender == 'female')
                                                        <img class="q-person" id="qperson"
                                                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                            alt="user-img">
                                                    @else
                                                        <img class="q-person" id="qperson"
                                                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                            alt="user-img">
                                                    @endif
                                                @endif
                                            @else
                                                <img class="q-person" id="qperson"
                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                    alt="user-img">
                                            @endif

                                        </div>
                                        <button type="button " class="btn answer-modal-inner-forum" id="ans-area">
                                            <a>Add Your Answer</a>
                                        </button>
                                    </div>
                                    <h6 class="headq <?php if ($tempVal != 'Ans') {
                                        echo 'd-none';
                                    } ?> ps-5 ms-5">Leave Your Answer</h6>
                                </div>
                                <div class="col-lg-2 d-flex justify-content-end">
                                    <div class="q-count text-dark">
                                        <p class="text-muted">{{ $queryAnsCount }} Answers</p>
                                    </div>
                                </div>

                            </div>
                            <div class="reply-ans-area-sec row <?php if ($tempVal != 'Ans') {
                                echo 'd-none';
                            } ?> align-items-start">
                                <div class="col-1 pe-0">
                                    <div class="question-person ">
                                        @if (Auth::user())
                                            @if (Auth::user()->profile_image && trim(Auth::user()->profile_image) != '')
                                                <img class="qperson-ans m-0"
                                                    src="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}"
                                                    alt="">
                                            @else
                                                <img class="qperson-ans m-0"
                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                    alt="">
                                            @endif
                                        @else
                                            <img class="qperson-ans m-0"
                                                src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-11 d-flex align-items-baseline pe-0">
                                    <div class="blog-details-right-area blog-details-right-area-forum  ">
                                        <div class="blog-widget bg-light blog-widget2 search-widget p-1 m-0"
                                            data-aos="fade-up" data-aos-duration="800">
                                            <form action="#" method="post" id="queryAnsForm">
                                                @csrf
                                                <input type="hidden" name="query_id"
                                                    value="{{ Crypt::encryptstring($query->qry_id) }}">
                                                <textarea class=" bg-light border-0" name="answer_area" id="answer_area" cols="95" rows="7"
                                                    placeholder="Write Your Answer"></textarea>
                                                <p class="word-count-limit text-muted fs-6"><span>0</span>/<span>650</span>
                                                </p>
                                                <div class="ans-footer-btn d-flex justify-content-end gap-3 m-2">
                                                    <input id="back-ans" type="button" value="Back">
                                                    @if (Auth::check())
                                                        <input class="forum-reply-submit" type="button" id="queryAnsBtn"
                                                            value="Submit">
                                                    @else
                                                        <input class="forum-reply-submit" type="button"
                                                            onclick="openLoginModal('e')" value="Submit">
                                                    @endif
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row .q-ans-sec mt-2">
                            <!-- replies to question -->
                            @isset($queryAns)
                                @forelse ($queryAns->take(3) as $ans)
                                    @php
                                        // dd($ans->ans_id);
                                        $user_name = getUserName($ans->u_id);
                                        $timeComponents = explode(':', $ans->ans_time);
                                        $hour = $timeComponents[0];
                                        $minute = $timeComponents[1];
                                        $ampm = substr($timeComponents[2], -2);
                                        $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $ans->ans_date)->format(
                                            'd M Y',
                                        );
                                        $innerAns = get_InnerHealthQueryAns($ans->ans_id);
                                    @endphp

                                    <div class="q-ans   col-12">
                                        <div class="blog-details-left-area">
                                            <div class="comments-wrap">
                                                <ul>
                                                    <li class="first-reply reply-sec">
                                                        @php
                                                            // dd($user_name->profile_image);
                                                        @endphp
                                                        @if ($user_name->profile_image === '' ||$user_name->profile_image === ' ' || $user_name->profile_image === null)
                                                            <img class="q-person"
                                                                src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                                alt="Image">
                                                        @else
                                                            <img class="q-person"
                                                                src='{{ asset('assets/profile_image') }}/{{ $user_name->profile_image }}'
                                                                alt="Image">
                                                        @endif
                                                        <div class="qhead d-flex align-items-center gap-3">
                                                            <a href="#">
                                                                <h6 class="m-0">{{ $user_name->name }}</h6>
                                                            </a>
                                                        </div>
                                                        <span class="text-muted">{{ $dateWithoutTime }}</span>
                                                        <p class="cmtOnBlog">{{ $ans->ans_desc }}</p>
                                                        <div
                                                            class="like-reply-forum  d-flex justify-content-between align-items-center ">
                                                            <div class="like-forum">
                                                                <div class="like-info">
                                                                    <div class="  d-flex gap-2 align-items-center">
                                                                        <button type="button"
                                                                            class="btn p-0 like-dis2  answer-modal border-0"
                                                                            data-bs-toggle="modal"
                                                                            onclick="showExampleModal(event,{{ $ans->ans_id }})">
                                                                            Helpful
                                                                        </button>
                                                                        <span class="text-muted fs-3 mb-3">.</span>
                                                                        @php
                                                                            $source = 'health forum comment';
                                                                            $count = get_all_helpfulData_count(
                                                                                $ans->ans_id,
                                                                                $source,
                                                                            );
                                                                        @endphp
                                                                        <span
                                                                            class="mb-0 text-muted">{{ $count }}</span>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <span class="d-flex gap-2 align-items-center m-0">


                                                                @if ($innerAns->isNotEmpty())
                                                                    @php
                                                                        $replyCount = count($innerAns);
                                                                    @endphp
                                                                    <p id="replyOnCmt"
                                                                        class="d-flex align-items-center cursor-pointer fs-12"
                                                                        onclick="toggleComments(event, {{ $ans->ans_id }}, {{ $replyCount }})">
                                                                        Show
                                                                        Reply
                                                                        (<span class="m-0">{{ count($innerAns) }}</span>)
                                                                    </p>
                                                                @endif
                                                                <span class="mb-3 fs-3 text-muted">.</span>
                                                                <button type="button"
                                                                    class="btn p-0 like-dis2  answer-modal border-0 fs-14 cursor-pointer"
                                                                    data-bs-toggle="modal">
                                                                    <span id="replyOnCmt" class="m-0 "
                                                                        onclick="showReplyModal(event,{{ $ans->ans_id }}, this)">
                                                                        @if ($innerAns->isNotEmpty())
                                                                            Reply
                                                                        @else
                                                                            Be The First One To Reply
                                                                        @endif
                                                                    </span>
                                                                </button>
                                                            </span>

                                                            <!-- <div class="reply-line"></div> -->

                                                        </div>
                                                    </li>
                                                </ul>
                                                @if ($innerAns->isNotEmpty())
                                                    @php
                                                        // dd($innerAns);
                                                    @endphp
                                                    <div class="child-comments" id="comments-{{ $ans->ans_id }}"
                                                        style="display: none;">
                                                        @include(
                                                            'frontend.Partials.partial_healthforumDetails',
                                                            [
                                                                'comments' => $innerAns,
                                                                'cmtPart' => 2,
                                                            ]
                                                        )
                                                    </div>
                                                @endif
                                            </div>
                                        </div>


                                    </div>
                                @empty
                                @endforelse
                            @endisset
                            {{-- <div class="q-ans   col-12">
                                <div class="blog-details-left-area">
                                    <div class="comments-wrap">
                                        <ul>
                                            <li class="sec-reply">
                                                <img src="assets/img/blog/comment-img-1.jpg" alt="Image">
                                                <div class="qhead d-flex align-items-center gap-3">
                                                    <a href="healthforum-inner.php">
                                                        <h6 class="m-0">sawan kumar Achary(reply 2 of ans3)</h6>
                                                    </a>
                                                </div>
                                                <span class="text-muted">January 12, 2023</span>
                                                <p>Software hack from an initial feasibility study, continuing through l
                                                    implna business you have to be But we know there's a better.</p>
                                                <div
                                                    class="like-reply-forum  d-flex justify-content-between align-items-center ">
                                                    <div class="like-forum">
                                                        <div class="like-info">
                                                            <div class="  d-flex gap-2 align-items-center">
                                                                <button type="button"
                                                                    class="btn p-0 like-dis2  answer-modal border-0"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#exampleModalCenter">
                                                                    Helpful
                                                                </button>
                                                                <span class="text-muted">.</span>
                                                                <span class="mb-0 text-muted">21</span>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <a class="reply" href="#"> Reply</a>

                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="q-ans  col-12">
                                    <div class="blog-details-left-area">
                                        <div class="comments-wrap">
                                            <ul>
                                                <li class="third-reply">
                                                    <img src="assets/img/blog/comment-img-1.jpg" alt="Image">
                                                    <div class="qhead d-flex align-items-center gap-3">
                                                        <a href="healthforum-inner.php">
                                                            <h6 class="m-0">sawan kumar Achary(reply1 of reply2)
                                                            </h6>
                                                        </a>
                                                        <p class="q-date text-muted">2nd</p>
                                                    </div>
                                                    <span class="text-muted">January 12, 2023</span>
                                                    <p>Software hack from an initial feasibility study, continuing
                                                        through l implna business you have to be But we know there's a
                                                        better.</p>
                                                    <div class="row align-items-center ">
                                                        <div class="col-3 p-0">
                                                            <div class="like-reply-forum  d-flex">
                                                                <div class="like-forum">
                                                                    <div class="like-info">
                                                                        <div class=" like-dis like-dis2 reaction-button"
                                                                            data-id=""
                                                                            onmouseover="showReactionMenu(this)"
                                                                            onmouseout="hideReactionMenu(this)">
                                                                            <span>Helpful</span>
                                                                        </div>
                                                                        <div class="reaction-menu-forum"
                                                                            onmouseover="showReactionMenu(this)"
                                                                            onmouseout="hideReactionMenu(this)">
                                                                            <p>Does this ans Helpfull ?</p>
                                                                            <span
                                                                                class="d-flex justify-content-around">
                                                                                <span class="reaction"
                                                                                    onclick="selectReaction('Yes','1', this)">
                                                                                    <a href="">Yes</a>
                                                                                </span>
                                                                                <span class="reaction"
                                                                                    onclick="selectReaction('No','2', this)">
                                                                                    <a href="">No</a>
                                                                                </span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </div>
                                                        <div class="col-6"></div>
                                                        <div class="col-3">
                                                        </div>
                                                    </div>

                                                    <!-- <div class="ans-third-reply"> -->

                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="q-ans  col-12">
                                    <div class="blog-details-left-area">
                                        <div class="comments-wrap">
                                            <ul>
                                                <li class="third-reply">
                                                    <img src="assets/img/blog/comment-img-1.jpg" alt="Image">
                                                    <div class="qhead d-flex align-items-center gap-3">
                                                        <a href="healthforum-inner.php">
                                                            <h6 class="m-0">sawan kumar Achary(reply2 of reply2)
                                                            </h6>
                                                        </a>
                                                        <p class="q-date text-muted">2nd</p>
                                                    </div>
                                                    <span class="text-muted">January 12, 2023</span>
                                                    <p>Software hack from an initial feasibility study, continuing
                                                        through l implna business you have to be But we know there's a
                                                        better.</p>
                                                    <div class="row align-items-center ">
                                                        <div class="col-3 p-0">
                                                            <div class="like-reply-forum  d-flex">
                                                                <div class="like-forum">
                                                                    <div class="like-info">
                                                                        <div class=" like-dis like-dis2 reaction-button"
                                                                            data-id=""
                                                                            onmouseover="showReactionMenu(this)"
                                                                            onmouseout="hideReactionMenu(this)">
                                                                            <span>Helpful</span>
                                                                        </div>
                                                                        <div class="reaction-menu-forum"
                                                                            onmouseover="showReactionMenu(this)"
                                                                            onmouseout="hideReactionMenu(this)">
                                                                            <p>Does this ans Helpfull ?</p>
                                                                            <span
                                                                                class="d-flex justify-content-around">
                                                                                <span class="reaction"
                                                                                    onclick="selectReaction('Yes','1', this)">
                                                                                    <a href="">Yes</a>
                                                                                </span>
                                                                                <span class="reaction"
                                                                                    onclick="selectReaction('No','2', this)">
                                                                                    <a href="">No</a>
                                                                                </span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </div>
                                                        <div class="col-6"></div>
                                                        <div class="col-3">
                                                        </div>
                                                    </div>

                                                    <!-- <div class="ans-third-reply"> -->

                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>


                            </div> --}}


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" data-bs-backdrop="static" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog forum-report-modal  modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Report</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="all-reports">
                        <li class="pb-1 pt-1">
                            <h6>Why are you reporting this?</h6>
                        </li>
                        <li class="report1 d-flex justify-content-between align-items-center mt-1 pb-1">
                            <p>Suspicious, spam or fake</p> <i class="fa fa-long-arrow-right"></i>
                        </li>
                        <li class="report2 d-flex justify-content-between align-items-center mt-1 pb-1">
                            <p>Harassement or hatefull speech</p> <i class="fa fa-long-arrow-right"></i>
                        </li>
                        <li class="report3 d-flex justify-content-between align-items-center mt-1 pb-1">
                            <p>Violence or physical harm</p> <i class="fa fa-long-arrow-right"></i>
                        </li>
                        <li class="report4 d-flex justify-content-between align-items-center mt-1 pb-1">
                            <p>Adult content</p> <i class="fa fa-long-arrow-right"></i>
                        </li>
                        <li class="report5 d-flex justify-content-between align-items-center mt-1 pb-1">
                            <p>intellectual property infringement or defamation</p> <i class="fa fa-long-arrow-right"></i>
                        </li>
                    </ul>
                    <div class="report1-inner modalInnerClass d-none">
                        <h5 class="mb-2">How is this suspicious, spam or fake?</h5>
                        <ul>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Misinformation

                                    </label>
                                </div>
                                <span class="text-muted ps-4">Spreading false or misleading information as if it were
                                    factual</span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Fraud or scam
                                    </label>
                                </div>

                                <span class="text-muted ps-4">Deceiving others to obtain money or access private
                                    information</span>
                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Spam
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Sharing irrelevant or repeated content to boost visibility or
                                    for monetary gain
                                </span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Fake account
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Inaccurate or misleading representation
                                </span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Illigal goods and services
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Attempts to sell illegal or regulated goods and services
                                </span>

                            </li>
                        </ul>
                        <div class="modal-footer-btn d-flex justify-content-end align-items-center gap-3 mt-4">
                            <input type="submit" value="Back">
                            <input type="submit" class="disabled" value="Submit">
                        </div>
                    </div>
                    <div class="report2-inner modalInnerClass d-none">
                        <h5 class="mb-2">How is this harassment or hateful speech?</h5>
                        <ul>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Bullying or trolling

                                    </label>
                                </div>
                                <span class="text-muted ps-4">Attacking or intimidating others, or deliberately and
                                    repeatedly disrupting conversations</span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Sexual harassment
                                    </label>
                                </div>

                                <span class="text-muted ps-4">Unwanted romantic advances, requests for sexual favors, or
                                    unwelcome sexual remarks</span>
                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Hateful or abusive speech
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Hateful, degrading, or inflammatory speech
                                </span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Spam
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Sharing irrelevant or repeated content to boost visibility or
                                    for monetary gain
                                </span>

                            </li>

                        </ul>
                        <div class="modal-footer-btn d-flex justify-content-end align-items-center gap-3 mt-4">
                            <input type="submit" value="Back">
                            <input type="submit" class="disabled" value="Submit">
                        </div>
                    </div>
                    <div class="report3-inner modalInnerClass d-none">
                        <h5 class="mb-2">How is this violence or physical harm?</h5>
                        <ul>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        inciting violence or is a threat

                                    </label>
                                </div>
                                <span class="text-muted ps-4">Encouraging violent acts or threatening physical harm
                                </span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Self-harm
                                    </label>
                                </div>

                                <span class="text-muted ps-4">Promotion, encouragement or any portrayal of suicide or
                                    self-harm</span>
                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Shocking or gory
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Shocking or graphic content
                                </span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Terorism or act of extreme violence
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Depicting or encouraging terrorist acts or severe harm

                                </span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Child exploitation
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Features or promotes child exploitation or nudity
                                </span>

                            </li>
                        </ul>
                        <div class="modal-footer-btn d-flex justify-content-end align-items-center gap-3 mt-4">
                            <input type="submit" value="Back">
                            <input type="submit" class="disabled" value="Submit">
                        </div>
                    </div>
                    <div class="report4-inner modalInnerClass d-none">
                        <h5 class="mb-2">How is this adult content?</h5>
                        <ul>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Nudity or sexual content

                                    </label>
                                </div>
                                <span class="text-muted ps-4">Nudity, sexual scenes or language, or sex trafficking</span>

                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Shocking or gory
                                    </label>
                                </div>

                                <span class="text-muted ps-4">Shocking or graphic content</span>
                            </li>
                            <li class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        SpaSexual harassmentm
                                    </label>
                                </div>
                                <span class="text-muted ps-4">Unwanted romantic advances, requests for sexual favors, or
                                    unwelcome sexual remarks
                                </span>

                            </li>

                        </ul>
                        <div class="modal-footer-btn d-flex justify-content-end align-items-center gap-3 mt-4">
                            <input type="submit" value="Back">
                            <input type="submit" class="disabled" value="Submit">
                        </div>
                    </div>
                    <div class="report5-inner modalInnerClass d-none">
                        <h5 class="mb-2">How is this intellectual property infringement or defamation?</h5>
                        <ul>
                            <li class=" report5-inner-li d-flex justify-content-between align-items-end mt-2 pb-1">
                                <span>
                                    <p class="m-1">Copyright infringement</p>
                                    <span class="text-muted ps-1">Using your copyrighted work without your
                                        permission</span>
                                </span>
                                <i class="fa fa-up-right-arrow-from-square fs-5 pb-1"></i>
                            </li>
                            <li class=" report5-inner-li d-flex justify-content-between align-items-end mt-2 pb-1">
                                <span>
                                    <p class="m-1">Trademark infringement</p>
                                    <span class="text-muted ps-1">Using your trademark without your permission</span>
                                </span>
                                <i class="fa fa-up-right-arrow-from-square fs-5 pb-1"></i>
                            </li>
                            <li class=" report5-inner-li d-flex justify-content-between align-items-end mt-2 pb-1">
                                <span>
                                    <p class="m-1">Defamation</p>
                                    <span class="text-muted ps-1">Sharing falsehoods about you that could harm your
                                        reputation</span>
                                </span>
                                <i class="fa fa-up-right-arrow-from-square fs-5 pb-1"></i>
                            </li>

                        </ul>
                        <div class="modal-footer-btn d-flex justify-content-end align-items-center gap-3 mt-4">
                            <input type="submit" value="Back">
                            <input type="submit" class="disabled" value="Submit">
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal" id="exampleModalCenter" tabindex="-1"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content ps-3 pe-3 pt-3 pb-5">

                <div class="modal-body d-flex fs-3 justify-content-center">
                    Was this Answer helpful?
                </div>
                <form action="#" method="post" id="helpFulForm">
                    @csrf
                    <input type="hidden" name="msg_id" id="msg_id" value="">
                    <div class="helpfulmodal-footer-btn d-flex justify-content-evenly">
                        <button type="button" id="yesBtn" class="btn fs-5 " data-bs-dismiss="modal"> Yes</button>
                        <button type="button" id="noBtn" class="btn fs-5 "> No</button>
                    </div>
                </form>
                <div class="d-flex justify-content-center mt-3">
                    <p class=" fs-6 text-muted"><span id="yesCount">0</span> out of <span id="totalCount">0</span> found
                        this helpful</p>
                </div>
                <div class=" d-flex justify-content-center mt-5">
                    <p class="fs-6"><span class="fs-6">Have more questions? </span><a href="">Submit a request
                        </a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade bd-example-modal" id="replyOnComment" tabindex="-1"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content ps-3 pe-3 pt-3 pb-3">
                @if (Auth::user())
                    <div class="modal-body p-2 text=center">
                        <div class="blog-widget bg-light blog-widget2 search-widget p-1 m-0 aos-init aos-animate"
                            data-aos="fade-up" data-aos-duration="800">
                            <form action="#" method="post" id="replyCmt" class="replyCmt"
                                onsubmit="queryCmtReplySubmit(event)">
                                @csrf
                                <input type="hidden" id="queryId" name="query_id" value="{{ $query->qry_id }}">
                                <input type="hidden" id="parentCmtId" name="parent_cmt_id" value="">
                                <input type="text" id="parentCmt" class="form-control" value=""
                                    name="parentCmt" disabled>
                                <label class="required">Post Your Reply</label>
                                <textarea class=" bg-light border-0" name="queryAns_cmt" id="user_reply" cols="200" rows="5"
                                    placeholder="Write Your Answer"></textarea>
                                <p class="word-count-limit text-muted fs-6"><span
                                        id="countAnswer">0</span>/<span>650</span>
                                </p>
                                <div class="ans-footer-btn d-flex justify-content-end gap-3 m-2">
                                    <button type="button" class="btn default-btn fs-5 " data-dismiss="modal">
                                        Back</button>
                                    <button type="submit" id="submitReplyForm" class="btn default-btn fs-5 ">
                                        Submit</button>
                                </div>
                            </form>

                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            var exampleModal = new bootstrap.Modal(document.getElementById('exampleModal'), {
                backdrop: 'static',
                keyboard: false
            });

            $('#exampleModal').on('shown.bs.modal', function() {
                $(document).on('mousedown', function(e) {
                    if (!$(e.target).closest('.modal-content').length) {
                        console.log("clicked outside modal");
                        exampleModal.hide();
                        console.log("hide");

                        $('.all-reports').removeClass('d-none');
                        $('.modalInnerClass').addClass('d-none');
                    }
                });
            });

            $('#exampleModal').on('hidden.bs.modal', function() {
                $(document).off('mousedown');
            });
        });


        $('#exampleModal').on('hidden.bs.modal', function() {
            $(document).off('mousedown');
        });

        function showReactionMenu(element) {

            console.log("reaction emojis view");
            const menu = element.closest('.like-forum').querySelector('.reaction-menu-forum');
            if (menu) {
                menu.classList.add('active');
            }


        }

        function hideReactionMenu(element) {
            const menu = element.closest('.like-forum').querySelector('.reaction-menu-forum');
            if (menu) {
                menu.classList.remove('active');
            }
        }

        function selectReaction(iconClass, likeCatNum, shortId, element) {
            console.log(likeCatNum);
            console.log(shortId);
            const button = element.closest('.like-forum').querySelector('.reaction-button');
        }
    </script>
    <script>
        function changeclass() {

            var NAME = document.getElementById("ans-area")

            NAME.toggleClass = "d-none";

        }
        $('#ans-area').click(function() {
            $('.reply-ans-area-sec').removeClass('d-none');
            $('#qperson').addClass('d-none');
            $('#ans-area').addClass('d-none');
            $('.headq').removeClass('d-none');

            // $(this).addClass('showhidenew');
        });
        $('.forum-reply-submit').click(function() {
            $('.reply-ans-area-sec').addClass('d-none');
            $('#qperson').removeClass('d-none');
            $('#ans-area').removeClass('d-none');
            $('.headq').addClass('d-none');
            $('.question-head').removeClass('d-none');
            $('.question-head').addClass('d-flex');

        });
        $('#back-ans').click(function() {
            $('.reply-ans-area-sec').addClass('d-none');
            $('#qperson').removeClass('d-none');
            $('#ans-area').removeClass('d-none');
            $('.question-head').removeClass('d-none');
            $('.question-head').addClass('d-flex');
            $('.headq').removeClass('d-flex');
            $('.headq').addClass('d-none');
            $('.head').addClass('d-none');


        });
    </script>
    <script>
        $('.forum-reply-submit').click(function() {
            $('.reply-ans-area-sec').addClass('d-none');


        });
        $('.report1').click(function() {
            $('.report1-inner').removeClass('d-none');
            $('.all-reports').addClass('d-none');
        });
        $('.report2').click(function() {
            $('.report2-inner').removeClass('d-none');
            $('.all-reports').addClass('d-none');
        });
        $('.report3').click(function() {
            $('.report3-inner').removeClass('d-none');
            $('.all-reports').addClass('d-none');
        });
        $('.report4').click(function() {
            $('.report4-inner').removeClass('d-none');
            $('.all-reports').addClass('d-none');
        });
        $('.report5').click(function() {
            $('.report5-inner').removeClass('d-none');
            $('.all-reports').addClass('d-none');
        });
    </script>
    <script>
        var url = window.location.href;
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
        function showReplyModal(e, parentCmt_id, element) {
            var cmtModal = new bootstrap.Modal(document.getElementById('replyOnComment'), {
                keyboard: false
            });
            // console.log($(element).closest('.first-reply').find('.cmtOnBlog').text().trim());
            // var commentText = $(element).parent().parent().find('#cmtOnBlog').text();
            var commentText = $(element).closest('.reply-sec').find('.cmtOnBlog').text().trim();
            console.log(commentText);
            console.log(parentCmt_id);
            // let cmt = $(this)
            $('#parentCmtId').val(parentCmt_id);
            $('#parentCmt').text(commentText);
            $('#parentCmt').val(commentText);
            cmtModal.show();
        }
    </script>
    <script>
        function openQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.show();
        }

        function closeQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.hide();
        }

        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            loginModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#post_query').on('click', function(e) {
                console.log("query post phase ");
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
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#healthQuery')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_health_forum_query') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/health-forum?success=added"
                            } else if (response.status == 400) {
                                new Notify({
                                    status: 'success',
                                    title: 'Error !',
                                    text: 'Try After Some Time',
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
                                closeQueryModal();
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#phNum').keypress(function(e) {
                $('#phNum').removeClass('is-invalid');
            });
            $('#user_password').keypress(function(e) {
                $('#user_password').removeClass('is-invalid');
            });
            $('#submitLoginForm').click(function(e) {
                e.preventDefault();
                var inputVal = $('#phNum').val().trim();
                var password = $('#user_password').val().trim();
                var isValid = false;

                if (inputVal === "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number or Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phNum').addClass('is-invalid');
                    $('#phNum').parent().find('.invalid-feedback').text('');
                    $('#phNum').parent().find('.invalid-feedback').text(
                        'Enter Email or Phone No To Continue');
                    $('#phNum').focus();
                } else {
                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (emailRegex.test(inputVal)) {
                        // Valid email
                        isValid = true;
                    } else if (/^\d+$/.test(inputVal)) {
                        // Input contains only digits, check if it's a 10-digit number
                        if (inputVal.length === 10) {
                            isValid = true;
                        } else {
                            Snackbar.show({
                                text: 'Please Enter a Valid 10-digit Phone Number',
                                pos: 'bottom-center'
                            });
                            $('#phNum').addClass('is-invalid');
                            $('#phNum').parent().find('.invalid-feedback').text('');
                            $('#phNum').parent().find('.invalid-feedback').text(
                                'Enter a Valid 10-digit Phone Number');
                            $('#phNum').focus();
                        }
                    } else {
                        Snackbar.show({
                            text: 'Please Enter a Valid Email Address',
                            pos: 'bottom-center'
                        });
                        $('#phNum').addClass('is-invalid');
                        $('#phNum').parent().find('.invalid-feedback').text('');
                        $('#phNum').parent().find('.invalid-feedback').text(
                            'Enter a Valid Email Address');
                        $('#phNum').focus();
                    }

                    if (isValid && password === "") {
                        Snackbar.show({
                            text: 'Please Enter Password To Continue',
                            pos: 'bottom-center'
                        });
                        $('#user_password').addClass('is-invalid');
                        $('#user_password').parent().find('.invalid-feedback').text('');
                        $('#user_password').parent().find('.invalid-feedback').text('Enter Valid Password');
                        $('#user_password').focus();
                        isValid = false;
                    }
                    if (isValid) {
                        $(e.target).text("");
                        $(e.target).attr('disabled', true);
                        $(e.target).append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        var formdata = new FormData($('#ByNumberSignUpForm')[0]);
                        $.ajax({
                            type: "POST",
                            url: "{{ route('homepage_login_post', ['source' => 'health_forum_details']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                console.log(response.query_id);
                                if (response.status === 200) {
                                    new Notify({
                                        status: 'success',
                                        title: 'Successfully Logged In',
                                        text: 'you have successfully logged in',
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
                                    setInterval(function() {
                                        window.location.href = window.location.origin +
                                            "/health-forum-details/" + response
                                            .query_id;
                                    }, 1000);
                                } else if (response.status === 400) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: 'User id and password didnot matched.',
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User Id and Password Doesn't match",
                                        text: 'Please Enter Valid User Id and Password',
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
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                } else if (response.status === 404) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
                                    $('#phNum').addClass('is-invalid');
                                    $('#phNum').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#phNum').parent().find('.invalid-feedback').text(
                                        "User id didn't found in databas");
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        '');
                                    $('#user_password').parent().find('.invalid-feedback').text(
                                        'Enter Valid Password');
                                    Snackbar.show({
                                        text: "User id didn't found in database.",
                                        pos: 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'error',
                                        title: "User id didn't found in database.",
                                        text: 'Please Enter Valid User Id and Password',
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
                                    $(e.target).text("Sign In");
                                    $(e.target).attr('disabled', false);
                                    // console.log("failed");
                                }
                            },
                            error: function(xhr, status, error) {
                                new Notify({
                                    status: 'error',
                                    title: "An error occurred.",
                                    text: ' An error occurred. Please try again.',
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
                                Snackbar.show({
                                    text: 'An error occurred. Please try again.',
                                    pos: 'bottom-center'
                                });
                                $(e.target).text("Sign In");
                                $(e.target).attr('disabled', false);
                                // console.log("error");
                            }
                        })
                    }
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#queryAnsBtn').on('click', function(e) {
                e.preventDefault();
                console.log("ans btn clicked");
                if ($('#answer_area').val().trim() == '') {
                    Snackbar.show({
                        text: "Enter the Answer to continue",
                        pos: 'bottom-center'
                    });
                    $('#answer_area').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#queryAnsForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_query_answer_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                new Notify({
                                    status: 'success',
                                    title: 'Answer Uploaded',
                                    text: 'Thanks for posting!',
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
                                setTimeout(function() {
                                    location.reload();
                                }, 3000);
                            } else if (response.status == 400) {
                                new Notify({
                                    status: 'Error',
                                    title: 'Unable to Upload Answer',
                                    text: 'Try Again Later!',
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
                        }
                    });
                }
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            function queryCmtReplySubmit(e) {
                // console.log("final call");
                if ($('#user_reply').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please enter the reply to continue',
                        pos: 'bottom-center'
                    });
                    $('#user_reply').focus();
                } else {
                    $('#submitReplyForm').text("");
                    $('#submitReplyForm').attr('disabled', true);
                    $('#submitReplyForm').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#replyCmt')[0]);
                    $.ajax({
                        type: "POST",
                        url: "{{ route('user_healthforum_ans_cmt_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if (response.status == 200) {
                                Snackbar.show({
                                    text: 'Comment Submited successfully',
                                    pos: 'bottom-center'
                                });
                                new Notify({
                                    status: 'success',
                                    title: "Comment Submited",
                                    text: 'Comment Submited successfully',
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
                                setInterval(function() {
                                    window.location.reload();
                                }, 2000);
                            } else {
                                Snackbar.show({
                                    text: 'Comment Submission Failed',
                                    pos: 'bottom-center'
                                });
                                $('#submitReplyForm').text("");
                                $('#submitReplyForm').attr('disabled', false);
                                $('#submitReplyForm').text("Submit");
                                new Notify({
                                    status: 'error',
                                    title: "Comment is not Submited",
                                    text: 'Comment Submission failed ',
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
                        },
                        error: function(xhr, status, error) {
                            if (xhr.status == 422) {
                                let errors = xhr.responseJSON.errors;
                                if (errors) {
                                    if (errors.queryAns_cmt) {
                                        // console.log(errors.queryAns_cmt[0]);
                                        Snackbar.show({
                                            text: errors.queryAns_cmt[0],
                                            pos: 'bottom-center'
                                        });
                                        $('#user_reply').focus();
                                        $('#submitReplyForm').text("");
                                        $('#submitReplyForm').attr('disabled', false);
                                        $('#submitReplyForm').text("Submit");
                                        new Notify({
                                            status: 'error',
                                            title: "Comment is not Submited",
                                            text: 'Comment Submission failed ',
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
                                } else {
                                    console.log(xhr.responseJSON.message);
                                }
                            } else {
                                console.log("An unexpected error occurred.");
                            }
                        }
                    });
                }
            }
            $('#submitReplyForm').on('click', function(e) {
                e.preventDefault();
                queryCmtReplySubmit(e);
            });

            $('#replyCmt').on('submit', function(e) {
                e.preventDefault();
                queryCmtReplySubmit(e);

            });
        });
    </script>
    <script>
        const isAuthenticated = @json(Auth::check());
    </script>
    <script>
        function showExampleModal(e, id) {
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
@endsection
