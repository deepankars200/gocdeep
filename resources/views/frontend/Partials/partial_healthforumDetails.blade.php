@foreach ($comments as $ans)
    @php
        // dd($ans);
        $user_name = getUserName($ans->u_id);
        $timeComponents = explode(':', $ans->ans_time);
        $hour = $timeComponents[0];
        $minute = $timeComponents[1];
        $ampm = substr($timeComponents[2], -2);
        $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $ans->ans_date)->format('d M Y');
        $innerAns = get_InnerHealthQueryAns($ans->ans_id);
    @endphp
    <div class="q-ans   col-12">
        <div class="blog-details-left-area">
            <div class="comments-wrap">
                <ul>
                    <li
                        class="{{ $cmtPart == 2 ? 'sec-reply reply-sec' : ($cmtPart == 3 ? 'third-reply reply-sec' : '') }}">

                        <img src="{{ asset('assets/profile_image') }}/{{ $user_name->profile_image }}" alt="Image">
                        <div class="qhead d-flex align-items-center gap-3">
                            <a href="#">
                                <h6 class="m-0">{{ $user_name->name }}</h6>
                            </a>
                        </div>
                        <span class="text-muted">{{ $dateWithoutTime }}</span>
                        <p class="cmtOnBlog">{{ $ans->ans_desc }}</p>
                        <div class="like-reply-forum  d-flex justify-content-between align-items-center ">
                            <div class="like-forum">
                                <div class="like-info">
                                    <div class="  d-flex gap-2 align-items-center">
                                        <button type="button" class="btn p-0 like-dis2  answer-modal border-0"
                                            data-bs-toggle="modal"
                                            onclick="showExampleModal(event,{{ $ans->ans_id }})">
                                            Helpful
                                        </button>
                                        <span class="text-muted">.</span>
                                        @php
                                            $source = 'health forum comment';
                                            $count = get_all_helpfulData_count($ans->ans_id, $source);
                                        @endphp
                                        <span class="mb-0 text-muted">{{ $count }}</span>
                                    </div>

                                </div>
                            </div>
                            <span class="d-flex gap-2 align-items-center m-0">
                                @if ($cmtPart < 3)
                                    @if ($innerAns->isNotEmpty())
                                        @php
                                            $replyCount = count($innerAns);
                                        @endphp
                                        <p id="replyOnCmt" class="d-flex align-items-center cursor-pointer fs-12"
                                            onclick="toggleComments(event, {{ $ans->ans_id }}, {{ $replyCount }})">
                                            Show
                                            Reply
                                            (<span class="m-0">{{ count($innerAns) }}</span>)
                                        </p>
                                        <span class="mb-3 fs-3 text-muted">.</span>
                                    @endif

                                    <button type="button"
                                        class="btn p-0 like-dis2  answer-modal border-0 fs-14 cursor-pointer"
                                        data-bs-toggle="modal" data-bs-target="#secondReplyModal">
                                        <span id="replyOnCmt" class="m-0"
                                            onclick="showReplyModal(event,{{ $ans->ans_id }}, this)">
                                            @if ($innerAns->isNotEmpty())
                                                Reply
                                            @else
                                                Be The First One To Reply
                                            @endif
                                        </span>
                                    </button>
                                @endif
                            </span>
                        </div>
                    </li>
                </ul>
                @if ($innerAns->isNotEmpty())
                    @php
                        // dd($cmtPart);
                    @endphp
                    <div class="child-comments" id="comments-{{ $ans->ans_id }}" style="display: none;">
                        @include('frontend.Partials.partial_healthforumDetails', [
                            'comments' => $innerAns,
                            'cmtPart' => $cmtPart + 1,
                        ])
                    </div>
                @endif
            </div>
        </div>
    </div>
@endforeach

























































{{-- @foreach ($comments as $ans)
    @php
    // dd($ans);
        $user_name = getUserName($ans->u_id);
        $timeComponents = explode(':', $ans->ans_time);
        $hour = $timeComponents[0];
        $minute = $timeComponents[1];
        $ampm = substr($timeComponents[2], -2);
        $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $ans->ans_date)->format('d M Y');
        $innerAns = get_InnerHealthQueryAns($ans->ans_id);
    @endphp
    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between">
            <h5 class="fs-19 fw-bold h-title mb-1 overflow-hidden text-capitalize"><a
                    class="text-dark">{{ $user_name->name }}</a></h5>
            <div class="raised" style="float: right;">
                {{ $hour }}:{{ $minute }} {{ $ampm }}, {{ $dateWithoutTime }}
            </div>
        </div>
        <p class="cmtOnBlog">{{ $ans->ans_desc }}</p>
        <div class="donation-progress w-semibold mb-4 d-flex justify-content-between">
            <span id="replyOnCmt" onclick="showReplyModal(event,{{ $ans->ans_id }}, this)">
                @if ($innerAns->isNotEmpty())
                    Reply
                @else
                    Be The First One To Reply
                @endif
            </span>
            @if ($innerAns->isNotEmpty())
                @php
                    $replyCount = count($innerAns);
                @endphp
                <p id="replyOnCmt" onclick="toggleComments(event, {{ $ans->ans_id }}, {{ $replyCount }})">
                    Show
                    Reply
                    (<span>{{ count($innerAns) }}</span>)
                </p>
            @endif
        </div>
        @if ($innerAns->isNotEmpty())
            <div class="child-comments" id="comments-{{ $ans->ans_id }}" style="display: none;">
                @include('frontend.Partials.partial_healthforumDetails', ['comments' => $innerAns])
            </div>
        @endif
    </div>
@endforeach --}}
