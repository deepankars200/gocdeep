@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">My Story
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Story
                    </a>

                </div>
            </div>
        </div>
        <div class="content-area bg-white w-100 p-0">
            {{-- <div class="address-container  mt-2">
                @php
                @endphp

                @isset($userStory)
                    @if (!$userStory->isEmpty())
                        @php
                            $userStoryInstance = $userStory->first();
                        @endphp
                        <div class="card">
                            <div class="card-body1 container py-3"
                                style="margin-left: 0 margin-right:0 padding-left:0;position:relative; box-shadow: 2px 2px 20px 0 rgb(74 63 50 / 41%);">
                                <div class="ribbon">
                                    @if ($userStoryInstance->story_review == 'Pending')
                                        <span>{{ $userStoryInstance->story_review }}</span>
                                    @elseif ($userStoryInstance->story_review == 'Approved')
                                        <span style="background: #4dde33;">{{ $userStoryInstance->story_review }}</span>
                                    @elseif ($userStoryInstance->story_review == 'Rejected')
                                        <span style="background: #d6393e;">{{ $userStoryInstance->story_review }}</span>
                                    @endif
                                </div>
                                <div
                                    class="d-flex flex-column flex-md-row align-items-center post grid-post hidden-section mb-3">

                                    <div class="avatar-container1 overflow-hidden me-md-4 mb-3 mb-md-0"
                                        style="border-radius: 0;">
                                        <img src="{{ asset('assets/story_image_thumbnails') }}/{{ $userStoryInstance->story_thumbnail }}"
                                            alt="No image" style="border-radius: 0%;" class="imgsrc" />
                                    </div>
                                    <div class="d-flex flex-column justify-content-between" style="width: 100%;">
                                        <div>
                                            <div
                                                class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between ">
                                                <div>
                                                    @php
                                                        $user_name = getUserName($userStoryInstance->u_id);
                                                    @endphp
                                                    <h6 class="fw-bold mt-2" style="margin-bottom: 0px;">
                                                        {{ $userStoryInstance->story_title }}
                                                    </h6>
                                                </div>
                                            </div>
                                            @php
                                                $story_desc = strip_tags($userStoryInstance->story_description);
                                                $short_desc = Str::limit($story_desc, 251, '');
                                                $full_desc = $story_desc;
                                            @endphp
                                            <p class="mb-0"><span id="short_desc_{{ $userStoryInstance->stories_id }}">
                                                    {{ $short_desc }}...
                                                    @if (strlen($story_desc) > 251)
                                                        <a href="javascript:void(0);" class="show-more"
                                                            onclick="toggleStoryDescription('{{ $userStoryInstance->stories_id }}')">
                                                            Show More
                                                        </a>
                                                    @endif
                                                </span>
                                                <span id="full_desc_{{ $userStoryInstance->stories_id }}"
                                                    style="display: none;">
                                                    {{ $full_desc }}
                                                    <a href="javascript:void(0);" class="show-less"
                                                        onclick="toggleStoryDescription('{{ $userStoryInstance->stories_id }}')">
                                                        Show Less
                                                    </a>
                                                </span>
                                            </p>
                                            <hr />
                                            <div class="member-info" style="display: flex">
                                                <div class="member-since" style="width: 60%">
                                                    @php
                                                        $clean_time = preg_replace(
                                                            '/\s?(am|pm)/i',
                                                            '',
                                                            $userStoryInstance->create_time,
                                                        );
                                                        $dateTime = new DateTime(
                                                            $userStoryInstance->create_date . ' ' . $clean_time,
                                                        );
                                                        $formatted_date = $dateTime->format('jS F Y');
                                                    @endphp
                                                    <p class="fw-bold mb-0">
                                                        Uploded:
                                                        <span class="badge bg-primary">{{ $formatted_date }}</span>
                                                    </p>
                                                </div>
                                                <div class="articles-submitted" style="30%">
                                                    <p class="fw-bold mb-0">
                                                        Author:
                                                        <span class="badge bg-primary">{{ $user_name->name }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex" style="gap:20px;">
                                    <div class="cursor-pointer"><a style="color: var(--blackColor);"
                                            href="{{ route('edit_user_stories', ['story_id' => Crypt::encryptString($userStoryInstance->stories_id)]) }}">Edit</a>
                                    </div>
                                    <div class="cursor-pointer"
                                        onclick="deleteUserStory(event,'{{ $userStoryInstance->stories_id }}')">Delete</div>
                                    @php
                                    @endphp
                                    @if ($userStoryInstance->story_publish == 'Yes')
                                        <div class="cursor-pointer"
                                            onclick="updateUserStoryPublish(event,'{{ $userStoryInstance->stories_id }}','No')">
                                            UnPublish</div>
                                    @else
                                        <div class="cursor-pointer"
                                            onclick="updateUserStoryPublish(event,'{{ $userStoryInstance->stories_id }}','Yes')">
                                            Publish</div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    @endif
                @endisset

            </div> --}}
            @isset($userStory)
                @if ($userStory->isEmpty())
                    <div class="address-container jhebkjwqb  ">
                        <div class="owehgoeh h-100 d-flex align-items-center justify-content-between ">
                            <div class="jqfnfnlkjqw" data-background="{{ asset('assets-frontend/img/system-bro.svg') }}">

                                <img class="no-story-img" src="{{ asset('assets-frontend/img/yqH5xh2GvtxdZO2ytso8.png') }}"
                                    alt="">
                            </div>
                            <div class="w-50  ">
                                <h1 class="no-story text-start">SHARE YOUR <br>
                                    <span>PERSONAL STORY
                                    </span>
                                </h1>
                                <p class="text-start">Every journey is unique, and your story can inspire, educate, and bring hope to others. Share your experience, let your voice be heard, and make a difference. Submit your story today—because the world needs to hear it! 
                                </p>
                                <button class="default-btn m-2 ms-0" id="toggleFormBtn">+ Add Your Story</button>
                            </div>
                        </div>
                    </div>
                @else
                    @php
                        $userStoryInstance = $userStory->first();
                        // dd($userStoryInstance);

                        $user_name = getUserName($userStoryInstance->u_id);
                        // dd($user_name); 
                    @endphp
                    <div class="row">
                        <div class="col-lg-12 blog-details-left-area ps-0 pe-0">
                            <div class="row mb-4">
                                <div class="col-md-5 ps-0">
                                    <div class="">
                                        @if ($user_name->profile_image == ' ' || $user_name->profile_image == null)
                                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="img" class="w-100">
                                        @else
                                            <img src="{{ asset('assets/profile_image') }}/{{ $user_name->profile_image }}"
                                                alt="img" class="w-100">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-7 pt-4 pe-4 position-relative">
                                    <h2 class="text-center mb-4 fs-28">{{ $userStoryInstance->story_title }} </h2>
                                    <div class="dropdown-container">

                                        <div class="edit-dropdown">
                                            <div class="edit-dots2">⋮</div>
                                            <div class="edit-address-dropdown-content" style="top:22px;">
                                                <a href="">Edit</a>
                                                <a href="#">Delete</a>
                                            </div>
                                        </div>
                                    </div>

                                    <h3 class="text-center ">srinath sinu</h3>
                                    <ul class="social-media-story mt-4 mb-3 text-center">
                                        {{-- @if ($uDetails)
                                    @if ($uDetails->facebook && $uDetails->facebook !== null) --}}
                                        <li>
                                            <a target="_blank" class="facebook border-round1" href="" title="facebook">
                                                <i class="fa fa-facebook"></i>
                                            </a>
                                        </li>
                                        {{-- @else --}}
                                        {{-- <li>
                                            <a class="social-icon-dissable facebook border-round1" href="#">
                                                <i class="fa fa-facebook"></i>
                                            </a>
                                        </li> --}}
                                        {{-- @endif --}}
                                        {{-- @if ($uDetails->twitter && $uDetails->twitter !== null) --}}
                                        <li>
                                            <a class="twitter border-round1" href="" target="_blank" title="twitter">
                                                <i class="fa fa-twitter"></i>
                                            </a>
                                        </li>
                                        {{-- @else --}}
                                        {{-- <li>
                                            <a class="social-icon-dissable twitter border-round1" href="#">
                                                <i class="fa fa-twitter"></i>
                                            </a>
                                        </li>
                                    @endif
                                    @if ($uDetails->instagram && $uDetails->instagram !== null) --}}
                                        <li>
                                            <a class="instagram border-round1" href="}" title="instagram" target="_blank">
                                                <i class="fa fa-instagram"></i>
                                            </a>
                                        </li>
                                        {{-- @else
                                        <li>
                                            <a class="social-icon-dissable instagram border-round1" href="#">
                                                <i class="fa fa-instagram"></i>
                                            </a>
                                        </li>
                                    @endif
                                    @if ($uDetails->youtube && $uDetails->youtube !== null) --}}
                                        <li>
                                            <a class="youtube border-round1" href="" title="youtube" target="_blank">
                                                <i class="fa fa-youtube-play"></i>
                                            </a>
                                        </li>
                                        {{-- @else
                                        <li>
                                            <a class="social-icon-dissable youtube border-round1" href="#">
                                                <i class="fa fa-youtube-play"></i>
                                            </a>
                                        </li>
                                    @endif
                                @else --}}
                                        {{-- <li>
                                        <a class="social-icon-dissable facebook border-round1" href="#">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="social-icon-dissable twitter border-round1" href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="social-icon-dissable instagram border-round1" href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="social-icon-dissable youtube border-round1" href="#">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    </li> --}}
                                        {{-- @endif --}}
                                    </ul>
                                    <div class="blog-details-left-area ">
                                        <blockquote class="blockquote aos-init aos-animate mb-0" data-aos="fade-up"
                                            data-aos-duration="1600">
                                            {{-- @if ($story_details->stories_boiler_text === '' || $story_details->stories_boiler_text === null || $story_details->stories_boiler_text === ' ')
                                        <p class="fonts-18">No Boiler Text Found</p>
                                    @else --}}
                                            <p class="fonts-18">Years later, as Daniel played the melody before an audience, he
                                                noticed
                                                an elderly woman in the crowd with tears in her eyes. After the performance, she
                                                approached him.</p>
                                            {{-- @endif --}}
                                        </blockquote>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 ">
                                {!! $userStoryInstance->story_description !!}
                            </div>
                            <div class="blog-details-sheare aos-init aos-animate mt-4" data-aos="fade-up"
                                data-aos-duration="2000">

                                <div class="row">
                                    <!-- Each div will take up equal space across the row on medium screens and above -->
                                    <div class="col-xl-4 col-lg-6 col-md-12  mt-3"><a href="" class="w-100">
                                            <div class="p-2  border rounded event-hbtn shadow-sm d-flex gap-3 justify-content-start align-items-center bg-light-gray"
                                                href="{{ route('edit_user_stories', ['story_id' => Crypt::encryptString($userStoryInstance->stories_id)]) }}">
                                                <span class="p-1 icon-wrapper1 rounded"><img
                                                        src="{{ asset('assets-frontend/img/edit-gray.png') }}"
                                                        alt="Description of SVG" height="30" width="30"></span> <span
                                                    class="fs-5 fw-bold">Edit Story</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-12 mt-3">
                                        <div class="p-2  border rounded event-hbtn shadow-sm d-flex gap-3 justify-content-start align-items-center cursor-pointer bg-light-gray"
                                            onclick="deleteUserStory(event,'{{ $userStoryInstance->stories_id }}')">
                                            <span class="p-1 icon-wrapper1 rounded"><img
                                                    src="{{ asset('assets-frontend/img/delete-gray.png') }}"
                                                    alt="Description of SVG" height="30" width="30"></span> <span
                                                class="fs-5 fw-bold">Delete Story</span>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-12 col-md-12 mt-3">
                                        <div class="p-2  border rounded event-hbtn shadow-sm d-flex gap-3 justify-content-between align-items-center  bg-light-gray"
                                            id="shareEventModalBtn">
                                            <div class="p-1 icon-wrapper1 rounded d-flex"><img
                                                    src="{{ asset('assets-frontend/img/app-icon-share.png') }}" class="me-3"
                                                    alt="Description of SVG" height="30" width="30"></span> <span
                                                    class="fs-5 fw-bold">Share </div>
                                            <div class=" me-2">
                                                <ul class="social-icon d-flex gap-2 ">

                                                    <li>
                                                        <a class="fs-13r" onclick="event.stopPropagation()" href="#"
                                                            title="facebook">
                                                            <i class="bx bxl-facebook"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="fs-13r" onclick="event.stopPropagation()" href="#"
                                                            title="instagram">
                                                            <i class="bx bxl-instagram"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="fs-13r" onclick="event.stopPropagation()" href="#"
                                                            title="twitter">
                                                            <i class="bx bxl-twitter"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="fs-13r" onclick="event.stopPropagation()" href="#"
                                                            title="linkedin">
                                                            <i class="bx bxl-linkedin"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="fs-13r" onclick="event.stopPropagation()" href="#"
                                                            title="youtube">
                                                            <i class="bx bxl-youtube"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
            @endisset
        </div>

    </div>
    <div class="modal " id="confirmCancellationModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="http://127.0.0.1:8000/assets-frontend/img/cancellation-title-icon.svg"
                                height="40" width="40" alt="title icon">
                        </div>

                        <h2 class="mb-0">Delete Story</h2>


                    </div>
                </div>
                <div class="modal-body">
                    <p class="fs-6">If you aren’t able to host your event, you can cancel and we’ll notify your
                        guests</p>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCancelEvent" class="checkin-btn fs-6 rounded px-4 py-2"
                        style="color: #fff; background-color: var(--mainColor);">
                        <i class="fa fa-ban"></i> Remove Story
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('#deleteStory').on('click', function() {
            $('#confirmCancellationModal').modal('show');
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.jqfnfnlkjqw').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        function toggleStoryDescription(storyId) {
            let shortDesc = document.getElementById("short_desc_" + storyId);
            let fullDesc = document.getElementById("full_desc_" + storyId);

            if (shortDesc.style.display === "none") {
                shortDesc.style.display = "inline";
                fullDesc.style.display = "none";
            } else {
                shortDesc.style.display = "none";
                fullDesc.style.display = "inline";
            }
        }
    </script>
    <script>
        $('#toggleFormBtn').on('click', function(e) {
            e.preventDefault();
            window.location.href = window.location.origin + "/user-add-stories";
        });
    </script>
    <script>
        function deleteUserStory(e, story_id) {
            // console.log(story_id);
            swal({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('user_delete_stories_post') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            storiesId: story_id
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.reload();
                            } else if (response.status == 400) {
                                swal("Error!", response.message, "error");
                            }
                        },
                        error: function(xhr) {
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                } else {
                    swal("Cancelled", "Your Address is safe.", "error");
                }
            });
        }
    </script>
    <script>
        function updateUserStoryPublish(e, story_id, publish_code) {
            swal({
                title: "Are you sure?",
                text: "This story will dlist from the publish stories",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('user_update_stories_publish_post') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            storiesId: story_id,
                            status: publish_code
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.reload();
                            } else if (response.status == 400) {
                                swal("Error!", response.message, "error");
                            }
                        },
                        error: function(xhr) {
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                }

            });
        }
    </script>
@endsection
