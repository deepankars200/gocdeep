<div class="primary-comments">
    @forelse ($comments as $item)
        <div class="main-primary-comment d-flex justify-content-start align-items-start gap-3">
            <div class="comment-person-img">
                <img class="w-45"
                    src="{{ $item->user->profile_image == ' ' || $item->user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $item->user->profile_image) }}"
                    alt="">
            </div>
            <div class="comment-context-container">
                <div class="comment-context mb-2">
                    <div class="comment-person-det d-flex justify-content-start gap-1 mb-1">
                        <p class="mb-0 fs-14 w-6 00 "><span>@</span>{{ $item->user->name }}</p>
                        <p class="comment-time fs-14 text-muted mb-0">
                            {{ timeAgo($item->hrcmt_date, $item->hrcmt_time) }}
                        </p>
                    </div>
                    <p class="mb-0 fs-14 w-500 text-gray">{{ $item->hrcmt_desc }}</p>
                    {{-- <div class="d-flex align-items-center gap-5 mt-2"> --}}
                    <div class="comment-reply-btn p-2 d-flex justify-content-start align-items-center mt-">
                        <span class="fs-5 text-muted w-500 me-2 cursor-pointer ">Like</span><span
                            class="text-muted">|</span>
                        <span class="fs-5 w-500 text-gray cursor-pointer ms-2 replybtn"
                            data-hr-id="{{ Crypt::encryptString($item->hr_id) }}"
                            data-reply-to-id="{{ Crypt::encryptString($item->hrcmt_id) }}"
                            data-parent-cmt-id="{{ Crypt::encryptString($item->hrcmt_id) }}"
                            data-hrcmt-desc="{{ $item->hrcmt_desc }}">Reply</span>
                    </div>

                    {{-- </div> --}}
                    @if ($item->replies->count())
                        <span
                            class="mb-0 fs-5 more-comments-btn    py-2 px-3 bg-light-blue cursor-pointer toggle-replies"><i
                                class="fa fa-angle-right me-2 "></i><span>{{ $item->replies->count() }}</span>
                            replies</span>
                    @endif

                </div>

                @if ($item->replies->count())
                    <div class="comment-discussions mt-3 d-none">
                        @foreach ($item->replies as $reply)
                            <div class="comments-reply d-flex justify-content-start align-items-start gap-3 ">
                                <div class="reply-person-img">
                                    <img class="w-45"
                                        src="{{ $reply->user->profile_image == ' ' || $reply->user->profile_image == null ? asset('assets-frontend/img/user.jpg') : asset('assets/profile_image/' . $reply->user->profile_image) }}"
                                        alt="">
                                </div>
                                <div class="comment-context mb-2">
                                    <div class="comment-person-det d-flex justify-content-start gap-1 mb-1">
                                        <p class="mb-0 fs-14 w-600 "><span>@</span>{{ $reply->user->name }}</p>
                                        <p class="comment-time fs-14 text-muted mb-0">
                                            {{ timeAgo($reply->hrcmt_date, $reply->hrcmt_time) }}</p>
                                    </div>

                                    <p class="mb-0 fs-14 w-500 text-gray"><span class="w-600 text-light-blue me-2"> @
                                            {{ $reply->repliedTo->user->name }}</span>{{ $reply->hrcmt_desc }}</p>
                                    <div
                                        class="comment-reply-btn p-2   d-flex justify-content-start align-items-center">
                                        <span class="fs-5 text-muted w-500 me-2 cursor-pointer ">Like</span><span
                                            class="text-muted">|</span>
                                        <span class="fs-5 w-500 text-gray cursor-pointer ms-2 replybtn"
                                            data-hr-id="{{ Crypt::encryptString($reply->hr_id) }}"
                                            data-reply-to-id="{{ Crypt::encryptString($reply->hrcmt_id) }}"
                                            data-parent-cmt-id="{{ Crypt::encryptString($reply->hrcmt_parent_id) }}"
                                            data-hrcmt-desc="{{ $reply->hrcmt_desc }}">Reply</span>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                @endif

            </div>
        </div>
    @empty
        No Comments Yet
    @endforelse


</div>
