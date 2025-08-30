@foreach ($comments as $comment)
    @php
        $author_name = getUserName($comment->u_id);
        $timeComponents = explode(':', $comment->create_time);
        $hour = $timeComponents[0];
        $minute = $timeComponents[1];
        $ampm = substr($timeComponents[2], -2);
        $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $comment->create_date)->format('d M Y');
        $innerCmt = get_InnerCmt($comment->cmt_id);
    @endphp
    <div class="q-ans  col-12 ">
        <div class="blog-details-left-area">
            <div class="comments-wrap ">
                <ul>
                    <li
                        class=@if ($cmtPart == 2) sec-reply
                    @elseif ($cmtPart == 3)
                    third-reply @elseif ($cmtPart > 3) third-reply @endif>
                        @if ($author_name->profile_image === ' ' || $author_name->profile_image === '' || $author_name->profile_image === null)
                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" alt="Image">
                        @elseif (Storage::disk('public')->exists('assets/profile_image/' . $author_name->profile_image))
                            <img src="{{ asset('assets/profile_image/' . $author_name->profile_image) }}" alt="Image">
                        @else
                            <img src="{{ asset('assets/profile_image') }}/{{ $author_name->profile_image }}"
                                alt="Image">
                        @endif
                        {{-- <img src="{{ asset('assets/profile_image') }}/{{ $author_name->profile_image }}" alt="Image"> --}}
                        <div class="qhead d-flex align-items-center gap-3">

                            <h6 class="m-0" {{ $comment->cmt_id }}>{{ $author_name->name }}</h6>

                        </div>
                        <span class="text-muted">{{ $dateWithoutTime }}</span>
                        <p class="cmtOnBlog">{{ $comment->cmt_msg }}</p>
                        <div class="like-reply-forum  d-flex justify-content-between align-items-center ">
                            <div class="like-forum">
                                <div class="like-info">
                                    <div class="  d-flex gap-2 align-items-center">
                                        <button type="button" class="btn p-0 like-dis2  answer-modal border-0"
                                            data-bs-toggle="modal" data-bs-cmtId={{ $comment->cmt_id }}
                                            onclick="showExampleModal(event,{{ $comment->cmt_id }})">
                                            Helpful
                                        </button>
                                        <span class="text-muted">.</span>
                                        <span class="mb-0 text-muted">21</span>
                                    </div>

                                </div>
                            </div>
                            <span class="d-flex gap-2 align-items-center m-0">
                                @if ($innerCmt->isNotEmpty())
                                    @php
                                        $replyCount = count($innerCmt);
                                    @endphp
                                    <p id="replyOnCmt" class="d-flex align-items-center cursor-pointer fs-12"
                                        onclick="toggleComments(event, {{ $comment->cmt_id }}, {{ $replyCount }})">
                                        Show
                                        Reply
                                        (<span class="m-0">{{ count($innerCmt) }}</span>)
                                    </p>
                                @endif
                                <span class="mb-3 fs-3 text-muted">.</span>
                                <button type="button"
                                    class="btn p-0 like-dis2  answer-modal border-0 fs-14 cursor-pointer"
                                    data-bs-toggle="modal">
                                    <span id="replyOnCmt" class="m-0 "
                                        onclick="showReplyModal(event,{{ $comment->cmt_id }}, this)">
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
                    <div class="child-comments" id="comments-{{ $comment->cmt_id }}" style="display: none;">
                        @include('frontend.Partials.partial_blog_comment', [
                            'comments' => $innerCmt,
                            'cmtPart' => $cmtPart + 1,
                        ])
                    </div>
                @endif
            </div>
        </div>
    </div>
@endforeach
