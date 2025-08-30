@extends('frontend.layout.master_layout_user')

@section('main-content')

    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">My Comments
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Comments
                    </a>

                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header h-auto d-flex justify-content-between align-items-center"
                style="background-color: #f5f5f5;">
            </div>
            @php
                // dd($userCmt);
            @endphp
            @forelse ($userCmt as $item)
                @php
                    // dd($item);
                    $get_blog_details = GetPubBlogData($item->blog_id);
                    // dd($get_blog_details);
                @endphp
                <div class="card-body">
                    <div class="wishlist-item row align-items-center border-bottom pb-2 pt-0">
                        <div class="col-4 col-md-2 d-flex">
                            <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $get_blog_details->blog_thumbnail }}"
                                alt="Item Image" class="img-fluid  he-100 w-100">
                        </div>
                        <div class="col-8 col-md-10">
                            <h5 class="card-title">
                                {{ strlen(strip_tags($get_blog_details->blog_name)) > 50 ? substr(strip_tags($get_blog_details->blog_name), 0, 50) . '...' : $get_blog_details->blog_name }}
                            </h5>
                            <p class="text-muted mt-1">
                                {{ strlen(strip_tags($get_blog_details->blog_description)) > 90 ? substr(strip_tags($get_blog_details->blog_description), 0, 90) . '...' : strip_tags($get_blog_details->blog_description) }}
                            </p>
                            <div class="d-flex justify-content-between flex-wrap">
                                <p class="item-price text-primary fs-14">
                                    @php
                                        $cmt_msg = substr($item->cmt_msg, 0, 90);
                                    @endphp
                                    {{ $cmt_msg }}...
                                </p>
                                <div class="d-flex flex-row">
                                    <p class=" me-3 cursor-pointer text-btn2 mb-0  "
                                        onclick="toggleComments(event,{{ $item->cmt_id }})">
                                        View
                                    </p>
                                    <p class=" me-3 cursor-pointer text-btn2 mb-0 "
                                        onclick="replyOncmtModal(event,{{ $item->cmt_id }},'{{ $item->cmt_msg }}','{{ $item->blog_id }}')">
                                        Add
                                    </p>
                                    <p class=" me-3 cursor-pointer text-btn2 mb-0 "
                                        onclick="openEditModal(event,{{ $item->cmt_id }},'{{ $item->cmt_msg }}')">Edit
                                    </p>
                                    <a class=" me-3 cursor-pointer text-btn " href="#" id="cancelEventButton">
                                        <p class="  mb-0 ">Delete</p>
                                    </a>
                                </div>
                            </div>

                        </div>
                        {{-- <div class="col-2 col-md-2 d-flex justify-content-end">
                            <button class="btn delete-btn" onclick="deletecmtlist(event,'{{ $item->product_id }}')">
                                <i class="fas fa-trash-alt" style="color: red;"></i>
                            </button>
                        </div> --}}
                    </div>
                </div>
                @php
                    $get_cmt_related_blog = get_CmtReply($item->cmt_id);
                    // dd($get_cmt_related_blog);
                @endphp
                @forelse ($get_cmt_related_blog as $cmtReply)
                    @php
                        // dd($cmtReply->cmt_msg);
                        $getAuthor = getAuthorName($cmtReply->u_id);
                        // dd($getAuthor[0]);
                    @endphp
                    <div class="card-body border-bottom showMoreCmt {{ count($get_cmt_related_blog) }}"
                        data-cmt-id="{{ $item->cmt_id }}" style="display: none">
                        <div>
                            <h5 class="fs-19 fw-bold h-title overflow-hidden text-capitalize"><a class="text-dark">
                                    {{ $getAuthor[0] }}</a></h5>
                            <p class="text-muted">
                                {{ $cmtReply->cmt_msg }}
                            </p>
                        </div>
                    </div>
                @empty
                @endforelse
            @empty
            @endforelse
            @if (count($userCmt) == 0)
                <div class="text-center mb-5">
                    <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                        colors="primary:#121331,secondary:#08a88a" style="width:50px;height:50px">
                    </lord-icon>
                    <h5 class="mt-2">No Comment Exists</h5>
                    <p class="text-muted mb-0">
                        We did not get any
                        comment for you.</p>
                </div>
            @endif
            @if (!empty($userCmt))
                {{ $userCmt->onEachSide(0)->links() }}
            @endif
        </div>
    </div>
    <div class="modal fade flip" id="EditModal" tabindex="-1" aria-hidden="true">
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
                                        <label class="required">Edit  Reply</label>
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
                    <button id="confirmCancelEvent" class="checkin-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: var(--mainColor);">
                        <i class="fa fa-ban"></i> Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="replyOnComment" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header  border-0"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>

                        <h2 class="mb-0">Add More Comment</h2>


                    </div>
                    
                </div>
                <div class="modal-body  ">

                    <div class="card pb-0 mb-3">
                        <div class="card-header h-auto" style="background-color: #f5f5f5;">
                            Add More Comments
                        </div>
                        <div class="card-body">
                            <form action="#" method="post" class="replyCmt" id="replyCmt"
                                onsubmit="blogcmtReplySubmit(event)">
                                @csrf
                                <div class="form-group mb-4">
                                    <label class="">Previous Comment</label>
                                    <input type="hidden" id="blogId" name="blog_id" value="" >
                                    <input type="hidden" id="parentCmtId" name="parent_cmt_id" value="" >
                                    <input type="text" id="parentCmt" class="form-control cursor-crosshair" value=""
                                        name="parentCmt" disabled >
                                </div>
                                <div class="form-group mb-4">
                                    <label class="required">Post Your Reply</label>
                                    <textarea cols="50" rows="3" id="user_reply" class="form-control" name="blog_cmt"></textarea>
                                </div>
                                <button type="submit" id="submitReplyForm"
                                    class="btn default-btn btn-lg float-end">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function toggleComments(e, cmtId) {
            const cardBody = e.target.closest('.card-body').parentElement;

            const showMoreCmtList = cardBody.querySelectorAll(`.showMoreCmt[data-cmt-id="${cmtId}"]`);
            showMoreCmtList.forEach(function(showMoreCmt) {
                if (showMoreCmt.style.display === 'none' || showMoreCmt.style.display === '') {
                    showMoreCmt.style.display = 'block';
                } else {
                    showMoreCmt.style.display = 'none';
                }
            });
        }


        // const showMoreCmt = document.getElementById('showMoreCmt');
        // if (showMoreCmt.style.display == 'none') {
        //     showMoreCmt.style.display = 'block';
        // } else {
        //     showMoreCmt.style.display = 'none';
        // }
    </script>
    <script>
        function openEditModal(e, cmt_id, cmt_msg) {
            // console.log("modal open function");
            var EditModal = new bootstrap.Modal(document.getElementById('EditModal'), {
                keyboard: false
            });
            $('#comment_reply_id').val(cmt_id);
            $('#blog_cmt').text(cmt_msg);
            EditModal.show();
        }

        function replyOncmtModal(e, cmt_id, cmt_msg, blog_id) {
            // console.log("modal open function");
            var ReplyModal = new bootstrap.Modal(document.getElementById('replyOnComment'), {
                keyboard: false
            });
            $('#blogId').val(blog_id);
            $('#parentCmtId').val(cmt_id);
            $('#parentCmt').val(cmt_msg);
            ReplyModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            function editCommentpost() {
                if ($('#blog_cmt').val().trim() == "" || $('#blog_cmt').val().trim() == " ") {
                    Snackbar.show({
                        text: "Enter the Comment or Reply to continue",
                        pos: 'bottom-center'
                    });
                } else {
                    $('#editCommentReply').text("");
                    $('#editCommentReply').attr('disabled', true);
                    $('#editCommentReply').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#editCommentReplyForm')[0]);
                    $.ajax({
                        type: "POST",
                        url: "{{ route('edit_user_blog_cmt_post') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response.status);
                            if (response.status == 200) {
                                new Notify({
                                    status: 'success',
                                    title: 'Comment/Reply has been Updated',
                                    text: 'Comment/Reply has been Updated successfully',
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
                                $('#editCommentReply').text("");
                                $('#editCommentReply').text("Update");
                                $('#editCommentReply').attr('disabled', false);
                            }

                        },
                        error: function(xhr, status, error) {
                            new Notify({
                                status: 'error',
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
                            $('#editCommentReply').text("");
                            $('#editCommentReply').text("Update");
                            $('#editCommentReply').attr('disabled', false);
                        }
                    });
                }
            }
            $('#editCommentReply').on('click', function(e) {
                e.preventDefault();
                editCommentpost();
            });
            $('#editCommentReplyForm').on('submit', function(e) {
                e.preventDefault();
                editCommentpost();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            function blogcmtReplySubmit(e) {
                e.preventDefault();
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
                        url: "{{ route('user_dashboard_blog_cmt_post') }}",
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
            $('#submitReplyForm').on('submit', function(e) {
                e.preventDefault();
                blogcmtReplySubmit(e);
            });
        });
    </script>
    <script>
        $('#cancelEventButton').on('click', function() {
            $('#confirmCancellationModal').modal('show');
        });
    </script>
@endsection
