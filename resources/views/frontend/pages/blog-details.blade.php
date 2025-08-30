@extends('frontend.layout.master_layout2')
@php
    // dd($blog);
    // dd($comment);
@endphp
@section('meta')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ $blog->blog_name }}" />
    <meta property="og:description" content="{{ strip_tags($blog->blog_description) }}" />
    <meta property="og:image" content="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}" />

    <meta name="twitter:card" content="summary_large_image">
    {{-- <meta name="twitter:site" content="@your_twitter_handle"> <!-- Optional --> --}}
    <meta name="twitter:title" content="{{ $blog->blog_name }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($blog->blog_description), 158, '...') }}">
    <meta name="twitter:image" content="{{ resizeImage('assets/blog_image/' . $blog->blog_thumbnail) }}">
    <meta name="twitter:url" content="{{ url()->current() }}">
@endsection
@section('main-content')
    <!-- Start Blog Details Area -->
    <section class="blog-area blog-details-area ptb-20 pt-0 ">
        <div class="container-block-fluid">
            <div class="row">
                <div class="full-col col-lg-8 col-12">
                    <div class="blog-details-left-area blog-widget">
                        <div class="blog-details-single-post" data-aos="fade-up" data-aos-duration="1400">
                            <div class="blog-details-img">
                                <img src="{{ asset('assets/blog_image') }}/{{ $blog->blog_thumbnail }}" alt="Image">
                                <div class="blog-title-overlay">
                                    <h1>{!! $blog->blog_name !!}</h1>
                                </div>
                            </div>
                            <div class="px-3 ">
                                <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3">
                                    <ul class="mb-0">
                                        @php
                                            use Carbon\Carbon;
                                        @endphp
                                        <li><i class="bx bx-time"></i>
                                            {{ Carbon::parse($blog->blogs_publish_dt)->format('M d, Y') }}</li>
                                        <li>
                                            <a href="#">
                                                <i class="bx bx-street-view"></i>
                                                {{ $blog->blog_view_count }} Views
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#comment-secd">
                                                <i class="bx bx-comment"></i>
                                                @php
                                                    $cmtCount = countBlogComment($blog->blog_id);
                                                @endphp
                                                {{ $cmtCount }} Comments
                                            </a>
                                        </li>
                                    </ul>
                                    @php
                                        $cat = get_blog_category_name1($blog->category_id);
                                        $cat = $cat['category_name'];
                                    @endphp
                                    <span class="common-pills2 fs-12 mt-0">{{ $cat }}</span>
                                </div>
                                <div class="list-style">
                                    @php
                                        $descriptionWithTags = $blog->blog_description;
                                    @endphp
                                    {!! $descriptionWithTags !!}
                                </div>
                            </div>
                        </div>
                        @isset($blog->blog_boiler_text)
                            <div class="story-blockquote-section">
                                <blockquote class="story-blockquote" data-aos="fade-up" data-aos-duration="1600"
                                    style="border-radius:10px;">
                                    {{ $blog->blog_boiler_text }}
                                </blockquote>
                            </div>
                        @endisset
                        <div class="blog-details-sheare" data-aos="fade-up" data-aos-duration="2000">
                            <div class="row align-items-center">
                                <div
                                    class="col-lg-12 col-sm-12 d-flex justify-content-start align-items-center gap-2 flex-wrap">
                                    <div class="blog-sheare-tag">
                                        <ul>
                                            <li>Share Article</li>
                                        </ul>
                                    </div>
                                    <ul class="social-icon">
                                        <li>
                                            <x-facebook-share url="{{ url()->current() }}" />
                                        </li>
                                        <li>
                                            <x-x-share url="{{ url()->current() }}" :name="$blog->blog_name" />
                                        </li>
                                        <li>
                                            <x-linked-in-share url="{{ url()->current() }}" />
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="profile ps-3 pe-3" data-aos="fade-up" data-aos-duration="2400">
                            <div class="profile-img pb-1">
                                <div class="ribbons">
                                    <div class="ribbon">
                                        <span class="ribbon-text">Member Since:
                                            {{ Carbon::parse($auth_name->created_at)->format('d M, Y') }}</span>
                                    </div>
                                    @php
                                        $count = get_author_blog_count($auth_name->u_id);
                                    @endphp
                                    <div class="ribbon">
                                        <span class="ribbon-text">Articles: {{ $count }}</span>
                                    </div>
                                </div>
                                <div class="d-flex article-profile pt-4 pe-4 gap-4">
                                    <div class="author-image-container">
                                        @if (isset($auth_name->profile_image) && $auth_name->profile_image != '' && $auth_name->profile_image != null)
                                            <a class="author-image-bd"
                                                href="{{ route('single_author', ['aid' => Crypt::encryptString($auth_name->u_id)]) }}"><img
                                                    class="bd-profile-image"
                                                    src="{{ asset('assets/profile_image') }}/{{ $auth_name->profile_image }}"
                                                    alt="Author Image"></a>
                                        @else
                                            <img class="bd-profile-image"
                                                src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="Author Image">
                                        @endif
                                    </div>

                                    <div class="author-info-container d-flex gap-4">
                                        <div class="author-details">
                                            <h3 class="mb-1"><a
                                                    href="{{ route('single_author', ['aid' => Crypt::encryptString($auth_name->u_id)]) }}">{{ $auth_name->name }}</a>
                                            </h3>
                                            <p class="text-muted">
                                                @if ($auth_dtls)
                                                    {{ html_entity_decode(strip_tags($auth_dtls->user_short_desc)) }}
                                                @else
                                                    No Description Found
                                                @endif
                                            </p>
                                            <p class="text-muted ">
                                                @if ($auth_dtls)
                                                    {{ html_entity_decode(strip_tags($auth_dtls->user_long_desc)) }}
                                                @else
                                                    No Description Found
                                                @endif
                                            </p>
                                        </div>
                                        <div class="author-social-links d-flex flex-column gap-3 align-items-end justify-content-end ms-auto"
                                            style="margin-right: -30px;">
                                            <img src="{{ asset('assets/icons/facebook.png') }}" alt="Facebook"
                                                style="width: 20px; height: 20px; max-width:none;">
                                            <img src="{{ asset('assets/icons/x.png') }}" alt="X"
                                                style="width: 20px; height: 20px; max-width:none;">
                                            <img src="{{ asset('assets/icons/linkedin.png') }}" alt="LinkedIn"
                                                style="width: 20px; height: 20px; max-width:none;">
                                            <img src="{{ asset('assets/icons/instagram.png') }}" alt="Instagram"
                                                style="width: 20px; height: 20px; max-width:none;">
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="mt-4 comment-wrap" data-aos="fade-up" data-aos-duration="2400"
                            style="border: 1px solid #eaeaea; padding: 20px;">
                            <h4>How We Reviewed This Article:</h4>
                            <ul class="nav nav-tabs" id="myTab" role="tablist">

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="givereview-tab" data-bs-toggle="tab" href="#myreview"
                                        role="tab" aria-controls="myreview" aria-selected="false"
                                        tabindex="-1">History</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link " id="myreview-tab" data-bs-toggle="tab" href="#givereview"
                                        role="tab" aria-controls="givereview" aria-selected="true">References</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-4">
                                <div class="tab-pane  active show" id="myreview" role="tabpanel"
                                    aria-labelledby="myreview-tab">
                                    <div class=" text-white">
                                        <p class="text-gray mt-3">Every article we publish is reviewed before and after
                                            publication to ensure accuracy, relevance, and clarity. We don't just share
                                            content—we curate knowledge that empowers the autism community.</p>
                                        <h5></h5>
                                        @php
                                            $history = all_history_data_blog($blog->blog_id);
                                            // dd($history);
                                            $latestBlogAdded = $history
                                                ->where('activity_type', 'Blog Added')
                                                ->sortByDesc(function ($item) {
                                                    // Clean the time field: remove any "am"/"pm"
                                                    $time = preg_replace('/\s?(am|pm)/i', '', $item->time);
                                                    return \Carbon\Carbon::parse("{$item->date} {$time}");
                                                })
                                                ->first();

                                            $latestBlogModified = $history
                                                ->where('activity_type', 'Blog Modified')
                                                ->sortByDesc(function ($item) {
                                                    $time = preg_replace('/\s?(am|pm)/i', '', $item->time);
                                                    return \Carbon\Carbon::parse("{$item->date} {$time}");
                                                })
                                                ->first();

                                            $latestEndorsed = $history
                                                ->where('activity_type', 'Blog Endrosed')
                                                ->sortByDesc(function ($item) {
                                                    $time = preg_replace('/\s?(am|pm)/i', '', $item->time);
                                                    return \Carbon\Carbon::parse("{$item->date} {$time}");
                                                })
                                                ->first();

                                            $latestReviewed = $history
                                                ->where('activity_type', 'Blog Review Status Updated')
                                                ->sortByDesc(function ($item) {
                                                    $time = preg_replace('/\s?(am|pm)/i', '', $item->time);
                                                    return \Carbon\Carbon::parse("{$item->date} {$time}");
                                                })
                                                ->first();

                                            // $filtered = collect([
                                            //     $latestBlogAdded,
                                            //     $latestBlogModified,
                                            //     $latestEndorsed,
                                            //     $latestReviewed,
                                            // ])->filter();
                                            $filtered = collect([
                                                $latestBlogAdded,
                                                $latestBlogModified,
                                                $latestEndorsed,
                                                $latestReviewed,
                                            ])
                                                ->filter()
                                                ->sortBy(function ($item) {
                                                    $time = preg_replace('/\s?(am|pm)/i', '', $item->time);
                                                    return \Carbon\Carbon::parse("{$item->date} {$time}");
                                                })
                                                ->values();
                                            // dd($filtered);
                                        @endphp
                                        <ul class="list-group list-group-flush w-100 mt-3">
                                            <li
                                                class="list-group-item article-side-list border-0 post-block left-line-full-d pb-3">
                                                <div class="d-flex flex-column align-items-start ms-1   m-top-10">
                                                    <h5 class="article-publish-time fs-14 mb-2">Current Version</h5>
                                                </div>
                                            </li>


                                            {{-- @foreach ($history as $index => $data)
                                                <li @if ($loop->last) class="list-group-item article-side-list border-0 post-block pt-0 pb-3 history-item" @else  class="list-group-item article-side-list border-0 post-block pt-0 pb-3 history-item post-block left-line-full-d" @endif
                                                    style="display: {{ $index < 5 ? 'block' : 'none' }};">
                                                    <div class="d-flex flex-column align-items-start ms-1">
                                                        <h6 class="article-publish-time fs-14 mb-2">
                                                            @if ($data->activity_type === 'Blog Added')
                                                                Published By
                                                            @elseif ($data->activity_type === 'Blog Review Status Updated')
                                                                Reviewed By
                                                            @elseif ($data->activity_type === 'Blog Modified')
                                                                Edited By
                                                            @elseif ($data->activity_type === 'Blog Endrosed')
                                                                Endrosed By
                                                            @else
                                                                {{ $data->activity_type }}
                                                            @endif
                                                        </h6>
                                                        <div class="d-flex flex-wrap column-gap-2">
                                                            <p class="text-muted fs-13 mb-2">
                                                                <span>{{ $data->user_name }}</span> -
                                                                <span
                                                                    class="text-gray fs-13">{{ Carbon::parse($data->date)->format('M d, Y') }}</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach --}}
                                            @foreach ($filtered as $data)
                                                <li
                                                    @if ($loop->last) class="list-group-item article-side-list border-0 post-block pt-0 pb-3 history-item" @else  class="list-group-item article-side-list border-0 post-block pt-0 pb-3 history-item post-block left-line-full-d" @endif>
                                                    <div class="d-flex flex-column align-items-start ms-1">
                                                        <h6 class="article-publish-time fs-14 mb-2">
                                                            @if ($data->activity_type === 'Blog Added')
                                                                Published By
                                                            @elseif ($data->activity_type === 'Blog Review Status Updated')
                                                                Reviewed By
                                                            @elseif ($data->activity_type === 'Blog Modified')
                                                                Edited By
                                                            @elseif ($data->activity_type === 'Blog Endrosed')
                                                                Endrosed By
                                                            @else
                                                                {{ $data->activity_type }}
                                                            @endif
                                                        </h6>
                                                        <div class="d-flex flex-wrap column-gap-2">
                                                            <p class="text-muted fs-13 mb-2">
                                                                <span>{{ $data->user_name }}</span> -
                                                                <span
                                                                    class="text-gray fs-13">{{ \Carbon\Carbon::parse($data->date)->format('M d, Y') }}</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach

                                        </ul>
                                        @if (count($filtered) > 5)
                                            <button id="show-more-btn" class="btn btn-primary mt-3"
                                                onclick="showMoreHistory()">Show More</button>
                                        @endif
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="givereview" role="tabpanel"
                                    aria-labelledby="givereview-tab">
                                    @php
                                        $ref = $blog->blog_reference_description;
                                    @endphp

                                    @if (empty($ref))
                                        <p>No References Provided!</p>
                                    @else
                                        <p>{!! $ref !!}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @php
                            $data = retrive_nextprevious_blog($blog->blog_id);
                        @endphp

                        <div class="prev-next" data-aos="fade-up" data-aos-duration="2200">
                            <div class="row align-items-center">
                                <div class="col-lg-6 col-sm-6">
                                    <div class="prev-post">
                                        @if ($data['previous'] === null)
                                            <a class="social-icon-dissable">
                                                <i class="bx bx-left-arrow-alt"></i>
                                                Previous post
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('view_blogs', ['article_name' => $data['previous']->blog_slug]) }}">
                                                <i class="bx bx-left-arrow-alt"></i>
                                                Previous post
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-6 col-sm-6">
                                    <div class="next-post">
                                        @if ($data['next'] === null)
                                            <a class="social-icon-dissable">
                                                Next post
                                                <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('view_blogs', ['article_name' => $data['next']->blog_slug]) }}">
                                                Next post
                                                <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (count($comment) != 0)
                            {{-- @php
                            dd(count($comment));
                        @endphp --}}
                            <div class="comments-wrap" data-aos="fade-up" data-aos-duration="2600">
                                <h3 class="title px-3" id="comment-secd">Comments <span class="fs-6">-
                                        {{ $cmtCount }}
                                        comments till
                                        now</span></h3>
                                @forelse ($comment->take(3) as $item)
                                    @php
                                        // dd($item);
                                        $author_name = getUserName($item->u_id);
                                        $timeComponents = explode(':', $item->create_time);
                                        $hour = $timeComponents[0];
                                        $minute = $timeComponents[1];
                                        $ampm = substr($timeComponents[2], -2);
                                        $dateWithoutTime = \DateTime::createFromFormat(
                                            'Y-m-d',
                                            $item->create_date,
                                        )->format('d M Y');
                                        $innerCmt = get_InnerCmt($item->cmt_id);
                                    @endphp
                                    <div class="q-ans  col-12 ">
                                        <div class="">
                                            <div class="comments-wrap ">
                                                <ul>
                                                    <li class="first-reply">
                                                        @php
                                                            // dd($author_name->profile_image === '');
                                                        @endphp
                                                        @if ($author_name->profile_image === ' ' || $author_name->profile_image === '' || $author_name->profile_image === null)
                                                            <img class="q-person"
                                                                src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                                alt="Image">
                                                        @elseif (Storage::disk('public')->exists('assets/profile_image/' . $author_name->profile_image))
                                                            <img class="q-person"
                                                                src="{{ asset('assets/profile_image/' . $author_name->profile_image) }}"
                                                                alt="Image">
                                                        @else
                                                            <img class="q-person"
                                                                src="{{ asset('assets/profile_image') }}/{{ $author_name->profile_image }}"
                                                                alt="Image">
                                                        @endif
                                                        <div class="qhead d-flex align-items-center gap-3">

                                                            <h6 class="m-0">{{ $author_name->name }}</h6>

                                                        </div>
                                                        <span class="text-muted">{{ $dateWithoutTime }}</span>
                                                        <p class="cmtOnBlog">{{ $item->cmt_msg }}</p>
                                                        <div
                                                            class="like-reply-forum  d-flex justify-content-between align-items-center ">
                                                            <div class="like-forum">
                                                                <div class="like-info">
                                                                    <div class="  d-flex gap-2 align-items-center">
                                                                        <button type="button"
                                                                            class="btn p-0 like-dis2  answer-modal border-0"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-cmtId={{ $item->cmt_id }}
                                                                            onclick="showExampleModal(event,{{ $item->cmt_id }})">
                                                                            Helpful
                                                                        </button>
                                                                        <span class="text-muted">.</span>
                                                                        @php
                                                                            $source = 'blog comments';
                                                                            $count = get_all_helpfulData_count(
                                                                                $item->cmt_id,
                                                                                $source,
                                                                            );
                                                                        @endphp
                                                                        <span
                                                                            class="mb-0 text-muted">{{ $count }}</span>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <span class="d-flex gap-2 align-items-center m-0">
                                                                @if ($innerCmt->isNotEmpty())
                                                                    @php
                                                                        $replyCount = count($innerCmt);
                                                                    @endphp
                                                                    <p id="replyOnCmt"
                                                                        class="d-flex align-items-center cursor-pointer fs-12"
                                                                        onclick="toggleComments(event, {{ $item->cmt_id }}, {{ $replyCount }})">
                                                                        Show
                                                                        Reply
                                                                        (<span
                                                                            class="m-0">{{ count($innerCmt) }}</span>)
                                                                    </p>
                                                                @endif
                                                                <span class="mb-3 fs-3 text-muted">.</span>
                                                                <button type="button"
                                                                    class="btn p-0 like-dis2  answer-modal border-0 fs-14 cursor-pointer"
                                                                    data-bs-toggle="modal">
                                                                    <span id="replyOnCmt" class="m-0 "
                                                                        onclick="showReplyModal(event,{{ $item->cmt_id }}, this)">
                                                                        @if ($innerCmt->isNotEmpty())
                                                                            Reply
                                                                        @else
                                                                            Be The First One To Reply
                                                                        @endif
                                                                    </span>
                                                                </button>

                                                            </span>
                                                        </div>
                                                    </li>
                                                </ul>
                                                @if ($innerCmt->isNotEmpty())
                                                    <div class="child-comments" id="comments-{{ $item->cmt_id }}"
                                                        style="display: none;">
                                                        @php
                                                            // dd($innerCmt);
                                                        @endphp
                                                        @include('frontend.Partials.partial_blog_comment', [
                                                            'comments' => $innerCmt,
                                                            'cmtPart' => 2,
                                                        ])
                                                    </div>
                                                @endif


                                            </div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                        @endif

                        <div class="comment-area" data-aos="fade-up" data-aos-duration="2800" style="border: 1px solid #e0e0e0; border-radius: 8px; background-color: #ffffff; margin-top: 20px;">
                            <div class="row">
                                <div class="full-col col-lg-12">
                                    <div class="comment-wrap mt-0">
                                        <div class="comment-form">
                                            <div class="comment-title ps-0">
                                                <h2>Post Your Comment</h2>
                                            </div>
                                            @if (Auth::User())
                                                <form action="#" method="post" id="blogCmtForm">
                                                    @csrf
                                                    <div class="row">
                                                        <input type="hidden" name="blog_id" id="blog_id"
                                                            value="{{ $blog->blog_id }}">
                                                        <input type="hidden" name="parent_cmt_id" id="parent_cmt_id"
                                                            value="0">
                                                    </div>
                                                    <div class="form-group-edited mb-4">
                                                        <label class="required">Your Message </label>
                                                        <textarea type="text" name="blog_cmt" id="blog_cmt" class="form-control" rows="8" cols="30"
                                                            data-error="Write your message"></textarea>
                                                        <div class="invalid-feedback text-start">Enter your Message
                                                        </div>
                                                    </div>

                                                    <button type="submit" id="cmtSubmitBtn"
                                                        class="btn default-btn float-end">Submit</button>
                                                </form>
                                            @else
                                                <form action="#" method="post" id="commentWAForm">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="full-col col-lg-6 col-sm-6 pe-3">
                                                            <input type="hidden" id="blogId" name="blog_id"
                                                                value="{{ $blog->blog_id }}">
                                                            <div class=" form-group-edited mb-4">
                                                                <label class="required ">Phone Number / Email</label>
                                                                <input type="text" id="userW_auth_name"
                                                                    class="form-control" value="" name="ph_number">
                                                                <div class="invalid-feedback text-start">Enter your valid
                                                                    email
                                                                    / phone</div>
                                                            </div>
                                                        </div>

                                                        <div class="full-col col-lg-6 col-sm-6 ">
                                                            <div class=" form-group-edited mb-4">
                                                                <label class="required ">Password</label>
                                                                <input type="password" id="userW_auth_cpassword"
                                                                    class="form-control password" value=""
                                                                    name="password" autocomplete="off">
                                                                <div class="invalid-feedback text-start">Password didn't
                                                                    match
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="full-col col-lg-12 col-md-12 ">

                                                            <div class=" form-group-edited mb-4">
                                                                <label class="required ">Your Message</label>
                                                                <textarea type="text" id="blogW_auth_cmt" class="form-control" value="" name="blog_cmt" cols="30"
                                                                    rows="8" data-error="Write your message"></textarea>
                                                                <div class="invalid-feedback text-start">Enter your Message
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="full-col col-lg-12 col-md-12">
                                                            <button type="button" id="cmtSubmitWABtn"
                                                                class="default-btn icon">
                                                                <i class="ri-message-2-line"></i>Comment
                                                            </button>
                                                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <form action="#" method="post" id="blogCmtForm" hidden>
                                                    @csrf
                                                    <div class="row">
                                                        <input type="hidden" name="blog_id" id="blog_id"
                                                            value="{{ $blog->blog_id }}">
                                                        <input type="hidden" name="parent_cmt_id" id="parent_cmt_id"
                                                            value="0">
                                                    </div>
                                                    <div class="form-group-edited mb-4">
                                                        <label class="required">Your Message </label>
                                                        <textarea type="text" name="blog_cmt" id="blog_cmt" class="form-control" rows="8" cols="30"
                                                            data-error="Write your message"></textarea>
                                                        <div class="invalid-feedback text-start">Enter your Message
                                                        </div>
                                                    </div>

                                                    <button type="submit" id="cmtSubmitBtn"
                                                        class="btn default-btn float-end ms-0">Submit</button>
                                                </form>
                                            @endif


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="full-col col-lg-4 col-12">
                    <div class="blog-details-right-area blog-right-sidebar">


                        <div class="blog-widget recent-post-widget" data-aos="fade-up" data-aos-duration="1200">
                            <h3 class="title">Recent Articles</h3>
                            <div class=" text-white">

                                <ul class="list-group list-group-flush w-100">
                                    @forelse ($relatedBlogs as $item)
                                        @php
                                            $currentDateTime = createDateTime(now_date_and_time());
                                            $publishDate = createDateTime($item->blogs_publish_dt);
                                            $interval = $publishDate->diff($currentDateTime);
                                            if ($interval->y > 0) {
                                                $timeDifference =
                                                    $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
                                            } elseif ($interval->m > 0) {
                                                $timeDifference =
                                                    $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
                                            } elseif ($interval->d > 0) {
                                                $timeDifference =
                                                    $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ' ago';
                                            } elseif ($interval->h > 0) {
                                                $timeDifference =
                                                    $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
                                            } elseif ($interval->i > 0) {
                                                $timeDifference =
                                                    $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
                                            } else {
                                                $timeDifference = 'just now';
                                            }
                                        @endphp
                                        <li class="list-group-item article-side-list border-0 post-block left-line-d">

                                            <h6 class="publish-time fs-14 mb-2">{{ $timeDifference }}</h6>
                                            <a target="_blank"
                                                href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}"
                                                class="update_time text-muted fs-13 latestPost4 ps-3">
                                                {{ strlen($item->blog_name) > 80 ? substr($item->blog_name, 0, 79) . '...' : $item->blog_name }}
                                            </a>

                                        </li>
                                    @empty
                                    @endforelse
                                </ul>
                                <div class="text-right" style=" padding: 0.5rem 1.5rem;">
                                    <a href="{{ route('homepage_artical') }}"
                                        class=" fs-14 text-decoration-none d-block right w-600">View
                                        All <i class="fa fa-long-arrow-right"></i></a>
                                </div>



                            </div>
                        </div>
                        <div class="blog-widget categories-widget" data-aos="fade-up" data-aos-duration="2400">
                            <h3 class="title">Article Categories</h3>
                            @php
                                $categories = get_all_published_blog_category();
                                // dd($categories);
                            @endphp
                            <ul>
                                @foreach ($categories->take(20) as $item)
                                    <li id="categoryList" class="cursor-pointer"
                                        onclick="catSelected(this,{{ $item->category_id }},'{{ $item->category_name }}')">
                                        <a>
                                            {{ $item->category_name }}
                                        </a>
                                    </li>
                                @endforeach
                                <form action="{{ route('homepage_search_page', ['source' => 'blog_category']) }}"
                                    method="post" id="categoryForm">
                                    @csrf
                                    <input type="hidden" name="data" id="blogCategory">
                                    <input type="hidden" name="id" id="blogCategoryId">
                                </form>
                            </ul>
                        </div>
                        <div class="blog-widget archives-widget" data-aos="fade-up" data-aos-duration="2000">
                            <h3 class="title">Archives</h3>

                            <ul>
                                @php
                                    $formattedDate = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
                                    $monthsList = [];
                                    for ($i = 1; $i <= 6; $i++) {
                                        $monthYear = $formattedDate->copy()->subMonthsNoOverflow($i);
                                        $monthsList[] = [
                                            'month' => $monthYear->format('F'),
                                            'year' => $monthYear->format('Y'),
                                        ];
                                    }
                                    // dd($monthsList);
                                @endphp


                                @foreach ($monthsList as $monthData)
                                    <li id="monthList" class="cursor-pointer"
                                        onclick="timeSelected(this,'{{ $monthData['month'] }}', '{{ $monthData['year'] }}')">
                                        <a>
                                            {{ $monthData['month'] }}
                                            <span>{{ $monthData['year'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                                <form action="{{ route('homepage_search_page', ['source' => 'blog_archive']) }}"
                                    method="post" id="monthForm">
                                    @csrf
                                    <input type="hidden" name="dateRange" id="daterangeInput">
                                </form>
                            </ul>
                        </div>
                        {{-- @php
                            $tags = explode(',', $blog->tags);
                        @endphp

                        <div class="blog-widget tags-widget" data-aos="fade-up" data-aos-duration="2800">
                            <h3 class="title">Tags</h3>

                            <ul>
                                @forelse ($tags as $tag)
                                    <li class="cursor-pointer" onclick="tagSelected(this,'{{ $tag }}')">
                                        <a>
                                            {{ $tag }}
                                        </a>
                                    </li>
                                @empty
                                @endforelse
                                <form action="{{ route('homepage_search_page', ['source' => 'blog_tag']) }}"
                                    method="post" id="blogTagForm">
                                    @csrf
                                    <input type="hidden" name="data" id="blogTag">
                                </form>
                            </ul>
                        </div> --}}
                        {{-- blog interest start --}}
                        <div class="blog-widget categories-widget" data-aos="fade-up" data-aos-duration="2400">
                            <h3 class="title">Article Interests</h3>
                            @php
                                // $interest = get_all_published_blog_interest();
                                $interest = get_top_5_blog_interests();
                                // dd($interest);
                            @endphp
                            <ul>
                                {{-- @foreach ($interest->take(20) as $item) --}}
                                @foreach ($interest as $item)
                                    <li id="interestList" class="cursor-pointer"
                                        onclick="interestSelected(this, {{ $item['interest_id'] }}, '{{ $item['interest_name'] }}')">
                                        <a>
                                            {{ $item['interest_name'] }}
                                        </a>
                                    </li>
                                @endforeach
                                <form action="{{ route('homepage_search_page', ['source' => 'blog_interest']) }}"
                                    method="POST" id="InterestForm">
                                    @csrf
                                    <input type="hidden" name="data" id="blogInterest">
                                    <input type="hidden" name="id" id="blogInterestId">
                                </form>
                            </ul>
                        </div>
                        {{-- blog interest end --}}
                        <div class="sticky-boxes">
                            <div class="blog-widget tags-widget" data-aos="fade-up" data-aos-duration="2800">
                                <h3 class="title">Disclaimer</h3>
                                <p class="fs-13 text-muted">All articles are for informational purposes only and is not a
                                    substitute for professional medical advice, diagnosis, or treatment. Never disregard
                                    professional medical advice or delay in seeking it because of something you have read
                                    here
                                    or any of our partner websites. For further details, check our declaimer section here.
                                </p>
                            </div>
                            <div class="blog-widget tags-widget" data-aos="fade-up" data-aos-duration="2800">
                                <h3 class="title">Is this article useful?</h3>
                                <div class="feedback-buttons d-flex gap-3">
                                    <button class="btn btn-outline-primary feedback-btn UI-functional"
                                        data-feedback="useful">
                                        <i class="bx bx-like me-2"></i> Useful
                                    </button>
                                    <button class="btn btn-outline-primary feedback-btn UI-functional"
                                        data-feedback="not-useful">
                                        <i class="bx bx-dislike me-2"></i> Not Useful
                                    </button>
                                </div>
                                <p class="usefull-response" style="display: none;">Thank You for your response</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
    {{-- start modal for helpful --}}
    <div class="modal fade bd-example-modal " id="exampleModalCenter" tabindex="-1"
        aria-labelledby="exampleModalCenterTitle" aria-modal="true" role="dialog">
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
    {{-- end modal for helpful --}}
    {{-- modal start --}}

    <div class="modal fade flip" id="replyOnComment" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                @if (Auth::user())
                    <div class="modal-body p-5 text-center">
                        <div>
                            <h3>Reply To Comment</h3>
                        </div>
                        <form action="#" method="post" class="replyCmt" id="replyCmt"
                            onsubmit="blogcmtReplySubmit(event)">
                            @csrf
                            <div class="form-group mb-4">
                                <input type="hidden" id="blogId" name="blog_id" value="{{ $blog->blog_id }}">
                                <input type="hidden" id="parentCmtId" name="parent_cmt_id" value="">
                                <input type="text" id="parentCmt" class="form-control" value=""
                                    name="parentCmt" disabled>
                            </div>
                            <div class="form-group mb-4">
                                <label class="required">Post Your Reply</label>
                                <textarea cols="50" rows="10" id="user_reply" class="form-control" name="blog_cmt"></textarea>
                            </div>
                            <button type="submit" id="submitReplyForm"
                                class="btn default-btn btn-lg w-100">Submit</button>
                        </form>
                    </div>
                @else
                    <div class="modal-body p-5 text-center">
                        <div class="mb-5">
                            <h3>Login To Reply On Comment</h3>
                        </div>
                        <form action="#" method="POST" class="register-form" id="loginCPost">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="required">Phone Number / Email</label>
                                <input type="text" id="user_cname" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone
                                </div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input type="password" class="form-control password" id="user_cpassword" name="password"
                                    autocomplete="off">
                                <i class="far fa-eye-slash"></i>
                                <div class="invalid-feedback text-start">Password didn't match</div>
                            </div>
                            <button type="submit" id="submitCLoginForm" class="btn default-btn btn-lg w-100">Sign
                                In </button>
                        </form>
                        <form action="#" method="post" class="replyCmt" id="replyCmt"
                            onsubmit="blogcmtReplySubmit(event)" hidden>
                            @csrf
                            <div class="form-group mb-4">
                                <input type="hidden" id="blogId" name="blog_id" value="{{ $blog->blog_id }}">
                                <input type="hidden" id="parentCmtId" name="parent_cmt_id" value="">
                                <input type="text" id="parentCmt" class="form-control" value=""
                                    name="parentCmt" disabled>
                            </div>
                            <div class="form-group mb-4">
                                <label class="required">Post Your Reply</label>
                                <textarea cols="50" rows="10" id="user_reply" class="form-control" name="blog_cmt"></textarea>
                            </div>
                            <button type="submit" id="submitReplyForm"
                                class="btn default-btn btn-lg w-100">Submit</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- modal end --}}
    <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
        <button class="modal-close-button" id="modal-close-button" data-dismiss="modal" aria-label="Close"><i
                class="fa fa-close"></i></button>
        <div class="modal-dialog modal-dialog-centered sign-in-modal-dialog mw-500">
            <div class="modal-content ">

                <div class="px-5 pt-5 text-center border-bottom-1p">
                    <img class="modal-profile-profile-img"
                        src="{{ asset('assets-frontend/img/User-img-login-modal.png') }}" alt="">
                    <h1>Login</h1>
                    {{-- <p class="mb-1 pt-2">Log in to react the article .</p> --}}

                </div>

                <div class="modal-body px-5 pb-0 text-center  ">

                    <div class="mt-4 ">
                        <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                            @csrf
                            {{-- <div class="form-group mb-4">
                                <label class="required">Phone Number / Email</label>
                                <input type="text" id="phNum" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div> --}}
                            <div class=" form-group-edited mb-4">
                                <label class="required ">Enter Email / Phone No</label>
                                <input type="text" id="phNum" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            {{-- <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input type="password" class="form-control password" id="user_password" name="password"
                                    autocomplete="off">
                                <i class="far fa-eye-slash"></i>
                                <div class="invalid-feedback text-start">Password didn't match</div>
                            </div> --}}
                            <div class=" form-group-edited mb-2">
                                <label class="required ">Password</label>
                                <input type="password" class="form-control password" id="user_password" name="password"
                                    autocomplete="off">
                                <i class="fa fa-eye-slash eye-icon"></i>
                                <div class="invalid-feedback text-start">Password didn't match</div>
                            </div>

                            <button type="submit" id="submitLoginForm"
                                class="btn default-btn btn-lg mt-3 me-0 ms-0 mb-0 w-100">Sign
                                In </button>
                            <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
                                <div> <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                                    <label for="vehicle1"> Remember Me</label>
                                </div>
                                <a class="w-600 fs-6" href="{{ route('user_forgot_password') }}">Forgot Your Password
                                    ?</a>
                            </div>
                        </form>

                    </div>

                </div>
                <div class="p-4 mt-4 bg-aliceblue">
                    <p class="text-center  mb-1">Don't have an account? <a href="{{ route('homepage_signup') }}">Sign
                            Up</a></p>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>
        function showReplyModal(e, parentCmt_id, element) {
            var cmtModal = new bootstrap.Modal(document.getElementById('replyOnComment'), {
                keyboard: false
            });
            // console.log($(element).parent().parent().find('.cmtOnBlog')[0].textContent.trim());
            // var commentText = $(element).parent().parent().find('#cmtOnBlog').text();
            var commentText = $(element).parent().parent().parent().parent().find('.cmtOnBlog')[0].textContent.trim();
            // console.log(commentText);
            // let cmt = $(this)
            $('#parentCmtId').val(parentCmt_id);
            $('#parentCmt').text(commentText);
            $('#parentCmt').val(commentText);
            cmtModal.show();
        }
    </script>
    <script>
        function toggleComments(event, commentId, replyCount) {
            // console.log(replyCount);
            // console.log(commentId);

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
        function BlogCommentFormSubmit() {
            // console.log("cmt submitted");
            if ($('#blog_cmt').val().trim() == "") {
                Snackbar.show({
                    text: 'Add Comment Before Submiting',
                    pos: 'bottom-center'
                });
                $('#blog_cmt').focus();
            } else {
                $('#cmtSubmitBtn').text("");
                $('#cmtSubmitBtn').attr('disabled', true);
                $('#cmtSubmitBtn').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#blogCmtForm')[0]);
                $.ajax({
                    type: "POST",
                    url: "{{ route('user_blog_cmt_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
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
                            $('#cmtSubmitBtn').text("");
                            $('#cmtSubmitBtn').attr('disabled', false);
                            $('#cmtSubmitBtn').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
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
                        Snackbar.show({
                            text: 'Comment Submission Failed',
                            pos: 'bottom-center'
                        });
                        $('#cmtSubmitBtn').text("");
                        $('#cmtSubmitBtn').attr('disabled', false);
                        $('#cmtSubmitBtn').text("Submit");
                        new Notify({
                            status: 'error',
                            title: "Review is not Submited",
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
                });
            }
        }
        $('#blogCmtForm').on('submit', function(e) {
            e.preventDefault();
            BlogCommentFormSubmit();
        })
        $('#cmtSubmitBtn').on('click', function(e) {
            e.preventDefault();
            BlogCommentFormSubmit();
        })
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#userW_auth_name').keypress(function(e) {
            $('#userW_auth_name').removeClass('is-invalid');
        });
        $('#userW_auth_cpassword').keypress(function(e) {
            $('#userW_auth_cpassword').removeClass('is-invalid');
        });
        $('#cmtSubmitWABtn').on('click', function(e) {
            // function blogcmtSubmitWAuth(e) {
            e.preventDefault();
            // console.log("function called");
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var noRegex = /^\d+$/;
            var letterRegex = /[a-zA-Z]/;
            var inputVal = $('#userW_auth_name').val().trim();
            var checkIN = noRegex.test(inputVal);
            var checkIE = letterRegex.test(inputVal) || emailRegex.test(inputVal);
            if ($('#userW_auth_name').val().trim() == '') {
                Snackbar.show({
                    text: 'Please Enter Phone Number or Email To Continue',
                    pos: 'bottom-center'
                });
                $('#userW_auth_name').addClass('is-invalid');
                $('#userW_auth_name').parent().find('.invalid-feedback').text('');
                $('#userW_auth_name').parent().find('.invalid-feedback').text(
                    'Enter Email or Phone No To Continue');
                $('#userW_auth_name').focus();
            } else {
                if (checkIN && inputVal.length != 10) {
                    Snackbar.show({
                        text: 'Please Enter a Valid 10-digit Phone Number',
                        pos: 'bottom-center'
                    });
                    $('#userW_auth_name').addClass('is-invalid');
                    $('#userW_auth_name').parent().find('.invalid-feedback').text('');
                    $('#userW_auth_name').parent().find('.invalid-feedback').text('Enter valid Phone Number');
                } else if ((checkIE) && !(emailRegex.test(inputVal))) {
                    Snackbar.show({
                        text: 'Please Enter a Valid Email Id',
                        pos: 'bottom-center'
                    });
                    $('#userW_auth_name').addClass('is-invalid');
                    $('#userW_auth_name').parent().find('.invalid-feedback').text('');
                    $('#userW_auth_name').parent().find('.invalid-feedback').text('Enter valid Email Id');
                } else if ($('#userW_auth_cpassword').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Password To Continue',
                        pos: 'bottom-center'
                    });
                    $('#userW_auth_cpassword').focus();
                } else if ($('#blogW_auth_cmt').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Comment To Continue',
                        pos: 'bottom-center'
                    });
                    $('#blogW_auth_cmt').focus();
                } else {
                    // console.log("final stage");
                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formdata = new FormData($('#commentWAForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('homepage_login_post', ['source' => 'blog_post']) }}",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            // console.log(response);
                            if (response.status == 200) {
                                $('#blogCmtForm').find('textarea[name="blog_cmt"]').text(response
                                    .cmt_msg);
                                // $('#blog_cmt').text()
                                BlogCommentFormSubmit();
                            } else if (response.status == 404) {
                                $('#userW_auth_name').addClass('is-invalid');
                                $('#userW_auth_cpassword').addClass('is-invalid');
                                $(e.target).text('');
                                $(e.target).attr('disabled', false);
                                $(e.target).html('<i class="ri-message-2-line"></i>Comment');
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
                            } else {
                                $('#userW_auth_name').addClass('is-invalid');
                                $('#userW_auth_cpassword').addClass('is-invalid');
                                $(e.target).text("");
                                $(e.target).attr('disabled', false);
                                $(e.target).html('<i class="ri-message-2-line"></i>Comment');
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
                            }
                        }
                    });
                }
            }
            // }
        });
    </script>

    <script>
        $(document).ready(function() {
            function blogcmtReplySubmit(e) {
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
                        url: "{{ route('user_blog_cmt_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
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
                                    title: "Review is not Submited",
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
                            Snackbar.show({
                                text: 'Comment Submission Failed',
                                pos: 'bottom-center'
                            });
                            $('#submitReplyForm').text("");
                            $('#submitReplyForm').attr('disabled', false);
                            $('#submitReplyForm').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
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

                    });
                }
            }

            $('#submitReplyForm').on('click', function(e) {
                e.preventDefault();
                blogcmtReplySubmit(e);
            });

            $('#replyCmt').on('submit', function(e) {
                e.preventDefault();
                blogcmtReplySubmit(e);
            });
        });
    </script>
    <script>
        function timeSelected(element, month, year) {
            const monthNames = {
                January: "01",
                February: "02",
                March: "03",
                April: "04",
                May: "05",
                June: "06",
                July: "07",
                August: "08",
                September: "09",
                October: "10",
                November: "11",
                December: "12"
            };
            const formattedMonth = monthNames[month];
            if (!formattedMonth) {
                console.error("Invalid month:", month);
                return;
            }
            const startDate = `01-${formattedMonth}-${year}`;
            const lastDay = new Date(year, parseInt(formattedMonth), 0).getDate();
            const endDate = `${lastDay}-${formattedMonth}-${year}`;
            const dateRange = `${startDate} to ${endDate}`;
            console.log("Date range:", dateRange);
            document.getElementById("daterangeInput").value = dateRange;
            document.getElementById("monthForm").submit();
        }
    </script>
    <script>
        function catSelected(element, id, cat) {
            document.getElementById("blogCategory").value = cat;
            document.getElementById("blogCategoryId").value = id;
            document.getElementById("categoryForm").submit();
        }
    </script>
    <script>
        function tagSelected(element, tag) {
            document.getElementById("blogTag").value = tag;
            document.getElementById("blogTagForm").submit();
        }
    </script>
    <script>
        function interestSelected(element, id, interest) {
            document.getElementById("blogInterest").value = interest;
            document.getElementById("blogInterestId").value = id;
            document.getElementById("InterestForm").submit();
        }
    </script>
    <script>
        let currentIndex = 5;
        const histories = document.querySelectorAll('.history-item');
        const showMoreBtn = document.getElementById('show-more-btn');

        function showMoreHistory() {
            let totalItems = histories.length;

            for (let i = currentIndex; i < currentIndex + 5 && i < totalItems; i++) {
                histories[i].style.display = 'block';
            }

            currentIndex += 5;

            if (currentIndex >= totalItems) {
                showMoreBtn.style.display = 'none';
            }
        }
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
                $.ajax({
                    type: "GET",
                    url: "{{ route('get_helpful_data_count') }}",
                    data: {
                        id: id,
                        source: 'blog comments'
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
                formData.append('source', 'blog comments');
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
                formData.append('source', 'blog comments');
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
        function openLoginModal() {
            $('#modal-close-button-full-image').click();
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
        }
        $(document).ready(function() {
            // $('#phNum').focus();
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
                    // Check if input is email or phone number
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
                        // console.log("going to submit the form phase");
                        // $('#ByNumberSignUpForm').submit();ByNumberSignUpForm
                        var formdata = new FormData($('#ByNumberSignUpForm')[0]);
                        $.ajax({
                            type: "POST",
                            url: "{{ route('homepage_login_post', ['source' => 'blog_details']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                // console.log(response);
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
                                    // window.location.reload();
                                    setInterval(function() {
                                        window.location.reload();
                                    }, 1000);
                                    // console.log("success");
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
                                    // console.log("failed");
                                } else if (response.status === 404) {
                                    $('#user_password').val('');
                                    $('#user_password').addClass('is-invalid');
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
                        });
                    }
                }
            });
        });
    </script>
    <style>
        .blog-details-right-area {
            position: relative;
        }

        .sticky-boxes {
            width: 100%;
        }

        .sticky-boxes .blog-widget.tags-widget {
            background: #fff;
            border-radius: 0px;
            padding: 20px;
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
            width: 100%;
        }

        .sticky-boxes .blog-widget.tags-widget:last-child {
            margin-bottom: 0;
        }

        /* Adjust sticky position for mobile devices */
        @media (max-width: 991px) {
            .sticky-boxes {
                position: static !important;
                top: auto !important;
                width: 100% !important;
            }
        }
        
        /* Additional mobile styles to ensure no sticky behavior */
        @media (max-width: 768px) {
            .sticky-boxes {
                position: static !important;
                top: auto !important;
                width: 100% !important;
                transform: none !important;
            }
            
            .sticky-boxes .blog-widget.tags-widget {
                margin-bottom: 15px;
                padding: 15px;
            }
        }

        .blog-details-left-area {
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .profile {
            border: 1px solid #eaeaea;
            position: relative;
        }

        .profile .bd-profile-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .profile .ribbons {
            position: absolute;
            top: 0;
            right: 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 10px;
        }

        .profile .ribbon {
            background: #f8f9fa;
            padding: 5px 10px;

        }

        .profile .ribbon-text {
            font-size: 12px;
            color: #6c757d;
            font-weight: 500;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stickyBoxes = document.querySelector('.sticky-boxes');
            const rightArea = document.querySelector('.blog-details-right-area');
            const blogDetailsArea = document.querySelector('.blog-area.blog-details-area');
            const footer = document.querySelector('footer');

            if (stickyBoxes && rightArea && blogDetailsArea) {
                let originalPosition = stickyBoxes.offsetTop;
                let isSticky = false;
                let lastScrollTop = 0;
                const originalWidth = stickyBoxes.offsetWidth;
                const blogDetailsEnd = blogDetailsArea.offsetTop + blogDetailsArea.offsetHeight;

                function handleScroll() {
                    const scrollPosition = window.scrollY;
                    const stickyBoxesRect = stickyBoxes.getBoundingClientRect();
                    const footerRect = footer ? footer.getBoundingClientRect() : null;

                    // Check if we've scrolled past the original position and not past the blog details area
                    if (scrollPosition >= originalPosition && scrollPosition + window.innerHeight <=
                        blogDetailsEnd) {
                        if (!isSticky) {
                            stickyBoxes.style.position = 'fixed';
                            stickyBoxes.style.top = '100px';
                            stickyBoxes.style.width = originalWidth + 'px';
                            isSticky = true;
                        }
                    } else {
                        // If we've scrolled back above the original position or past the blog details area
                        if (isSticky) {
                            stickyBoxes.style.position = '';
                            stickyBoxes.style.top = '';
                            stickyBoxes.style.width = '';
                            isSticky = false;
                        }
                    }
                }

                // Add scroll event listener
                window.addEventListener('scroll', handleScroll);

                // Handle window resize
                window.addEventListener('resize', function() {
                    if (!isSticky) {
                        originalPosition = stickyBoxes.offsetTop;
                        blogDetailsEnd = blogDetailsArea.offsetTop + blogDetailsArea.offsetHeight;
                    }
                });

                // Handle mobile devices
                if (window.innerWidth <= 991) {
                    stickyBoxes.style.position = 'static';
                    stickyBoxes.style.top = 'auto';
                    stickyBoxes.style.width = '100%';
                }
                
                // Additional mobile check for smaller screens
                if (window.innerWidth <= 768) {
                    stickyBoxes.style.position = 'static';
                    stickyBoxes.style.top = 'auto';
                    stickyBoxes.style.width = '100%';
                    stickyBoxes.style.transform = 'none';
                }
            }
        });
    </script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const feedbackButtons = document.querySelectorAll('.feedback-btn');
            const response = document.querySelector('.usefull-response');
            feedbackButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    feedbackButtons.forEach(btn => btn.classList.remove('active'));

                    // Add active class to clicked button
                    this.classList.add('active');
                    response.classList.add('show');
                    // Get the feedback value
                    const feedback = this.getAttribute('data-feedback');

                    // Here you can add your AJAX call to save the feedback
                    // Example:
                    // fetch('/save-feedback', {
                    //     method: 'POST',
                    //     headers: {
                    //         'Content-Type': 'application/json',
                    //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    //     },
                    //     body: JSON.stringify({
                    //         blog_id: {{ $blog->blog_id }},
                    //         feedback: feedback
                    //     })
                    // });
                });
            });
        });
    </script>
    <script>
        const buttons = document.querySelectorAll('.feedback-btn');
        const response = document.querySelector('.usefull-response');

        button.addEventListener('click', () => {
            response.classList.add('show');

            setTimeout(() => {
                response.classList.remove('show');
                setTimeout(() => {
                    response.style.display = 'none';
                }, 500); // Wait for fade-out to finish
            }, 2000);
            response.style.display = 'block';
        });
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const feedbackButtons = document.querySelectorAll('.feedback-btn');
            const response = document.querySelector('.usefull-response');

            feedbackButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    feedbackButtons.forEach(btn => btn.classList.remove('active'));

                    // Add active class to clicked button
                    this.classList.add('active');

                    // Show the response message
                    response.style.display = 'block';

                    // Hide it after 2 seconds
                    setTimeout(() => {
                        response.style.display = 'none';
                    }, 2000);

                    // Get the feedback value
                    const feedback = this.getAttribute('data-feedback');

                    // Optional: AJAX call to save feedback
                    // fetch('/save-feedback', {
                    //     method: 'POST',
                    //     headers: {
                    //         'Content-Type': 'application/json',
                    //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    //     },
                    //     body: JSON.stringify({
                    //         blog_id: {{ $blog->blog_id }},
                    //         feedback: feedback
                    //     })
                    // });
                });
            });
        });
    </script>
@endsection
