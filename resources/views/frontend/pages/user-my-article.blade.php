@extends('frontend.layout.master_layout_user')
@section('main-content')
    <style>
        .circle {
            border-radius: 100% !important;
            overflow: hidden;
            width: 128px;
            height: 128px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        img.profile-pic {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profileImage {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .p-image {
            margin-top: 10px;
        }


        .parent-group1 {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .genderDiv {
            border-right: 1px solid #ced4da;
            padding: 15px 0px;
        }

        .input-groupGen {
            border: 1px solid #ced4da;
            border-radius: 0.5rem;
        }

        .lastDiv {
            /* border-right: none; */
            border-radius: 0 .5rem .5rem 0;
        }

        .fstDiv {
            border-radius: .5rem 0 0 .5rem;

        }

        .input-groupGen .selected {
            background-color: #0d96e4;
            color: white;
        }

        .invalid-feedback {
            display: none;
        }

        .is-invalid~.invalid-feedback {
            display: block;
        }

        .input-groupGen.is-invalid {
            border-color: #dc3545;
        }

        .custom-file-upload {
            position: static;
            border: 1px solid #ccc;
            display: inline-block;
            padding: 6px 12px;
            cursor: pointer;
            background-color: #f8f9fa;
            color: #495057;
            border-radius: 4px;
        }

        .file-upload {
            display: none;
        }
    </style>
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">My Article
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Article
                    </a>

                </div>
            </div>
        </div>
        {{-- <div class="content-area bg-white card w-100 p-0"
            style="border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            
            <div class="address-container mt-2">
                <div class="mt-1 p-2 adresslist">
                    @isset($userBlog)
                        @php
                        @endphp
                        @forelse ($userBlog as $blog)
                            @php
                            @endphp
                            <div class="card">
                                <div class="card-body1 container py-3"
                                    style="margin-left: 0 margin-right:0 padding-left:0;position:relative; box-shadow: 2px 2px 20px 0 rgb(74 63 50 / 41%);">
                                    <div class="ribbon">
                                        @if ($blog->review == 'No update')
                                            <span>{{ $blog->review }}</span>
                                        @elseif ($blog->review == 'Approved')
                                            <span style="background: #4dde33;">{{ $blog->review }}</span>
                                        @else
                                            <span style="background: #d6393e;">{{ $blog->review }}</span>
                                        @endif
                                    </div>
                                    <div
                                        class="d-flex flex-column flex-md-row align-items-center post grid-post hidden-section mb-3">

                                        <div class="avatar-container1 overflow-hidden me-md-4 mb-3 mb-md-0"
                                            style="border-radius: 0;">
                                            <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $blog->blog_thumbnail }}"
                                                alt="No image" style="border-radius: 0%;" class="imgsrc" />
                                        </div>
                                        <div class="d-flex flex-column justify-content-between" style="width: 100%;">
                                            <div>

                                                <div
                                                    class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between ">
                                                    <div>
                                                        @php
                                                            $user_name = getUserName($blog->blog_author_id);
                                                        @endphp
                                                        <h6 class="fw-bold mt-2" style="margin-bottom: 0px;">
                                                            {{ $blog->blog_name }}
                                                        </h6>
                                                    </div>
                                                </div>
                                                @php
                                                    $blog_desc = strip_tags($blog->blog_description);
                                                    $blog_desc = substr($blog_desc, 0, 150);
                                                @endphp
                                                <p class="mb-0">{{ $blog_desc }}</p>
                                                <hr />
                                                <div class="member-info" style="display: flex">
                                                    <div class="member-since" style="width: 60%">
                                                         @php
                                                            $date = new DateTime($blog->blogs_publish_dt);
                                                            $formatted_date = $date->format('jS F Y');
                                                        @endphp -->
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
                                </div>
                            </div>
                        @empty
                        @endforelse
                        @if (!empty($userBlog))
                            @if ($userBlog->hasPages())
                                <ul class="pagination" role="navigation"
                                    style="display: flex; justify-content:center;margin-top: 34px;">
                                    @if ($userBlog->onFirstPage())
                                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $userBlog->previousPageUrl() }}" rel="prev"
                                                aria-label="@lang('pagination.previous')">&lsaquo;</a>
                                        </li>
                                    @endif

                                    <?php
                                    $start = $userBlog->currentPage() - 2;
                                    $end = $userBlog->currentPage() + 2;
                                    if ($start < 1) {
                                        $start = 1;
                                        $end += 1;
                                    }
                                    if ($end >= $userBlog->lastPage()) {
                                        $end = $userBlog->lastPage();
                                    }
                                    ?>

                                    @if ($start > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $userBlog->url(1) }}">{{ 1 }}</a>
                                        </li>
                                        @if ($userBlog->currentPage() != 4)
                                            <li class="page-item disabled" aria-disabled="true"><span
                                                    class="page-link">...</span></li>
                                        @endif
                                    @endif
                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $userBlog->currentPage() == $i ? ' active' : '' }}">
                                            <a class="page-link" href="{{ $userBlog->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor
                                    @if ($end < $userBlog->lastPage())
                                        @if ($userBlog->currentPage() + 3 != $userBlog->lastPage())
                                            <li class="page-item disabled" aria-disabled="true"><span
                                                    class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $userBlog->url($userBlog->lastPage()) }}">{{ $userBlog->lastPage() }}</a>
                                        </li>
                                    @endif

                                    @if ($userBlog->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $userBlog->nextPageUrl() }}" rel="next"
                                                aria-label="@lang('pagination.next')">&rsaquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                                            <span class="page-link" aria-hidden="true">&rsaquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            @endif
                        @endif
                    @endisset

                    @if (count($userBlog) == 0)
                        <div class="text-center mb-5" id="no-address">
                            <img class="mt-2" src="{{ asset('assets-frontend/img/online_article.svg') }}" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                            </img>
                            <h5 class="mt-2">No Article Found</h5>
                            <p class="text-muted mb-0">No Article to display at the moment. Please add new address for
                                updates.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div> --}}
        <button class="btn default-btn btn-add-address m-2 mt-2" id="toggleFormBtn">+ Add a New Article</button>

        <div class="mt-1 p-2 adresslist cursor-pointer"  data-bs-toggle="modal" data-bs-target="#reviewedModal">
            <div class="card">
                <div class="card-body-article container-fluid pb-5 pt-3  ">
                    <div class="d-flex flex-column flex-md-row align-items-center post grid-post hidden-section mb-3">
                        <div class="myarticle-img overflow-hidden me-md-4 mt-3  mb-md-0">
                            <img src="{{ asset('assets-frontend/img/blog/blog-2.png') }}" alt="No image" class="imgsrc">
                        </div>
                        <div class="d-flex flex-column justify-content-between w-100">
                            <div>
                                <div class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between ">
                                    <div>
                                        <h6 class="fw-bold mt-2 mb-2  ">
                                            Article 111111
                                        </h6>
                                    </div>
                                </div>
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellendus possimus ipsam mollitia sed voluptate ipsa, architecto beatae ab hic itaque!</p>
                                <div class=" Delivery-status ms-3 ps-3 mt-4 w-1000p" >
                                    <div class="article-line article-line-2">
                                        <div class="card delivery-status-card border-0 w-250p" >
                                            <!-- Add class 'active' to progress -->
                                            <div class="row d-flex justify-content-center w-1000p" >
                                                <div class="col-12 ">
                                                    <div class="article-line article-line-2">
                                                        <div class="inner-line-1"></div>
                                                        <div class="status w-600"> Scheduled <span class="fs-12 w-500"> (11-04-2024)</span></div>
                                                    </div>
                                                    <div class="article-line article-line-2">
                                                        <div class="inner-line-2"></div>
                                                        <div class="status w-600">Reviewed <span class="fs-12 w-500"> (11-04-2024)</span> </div>
                                                    </div>
                                                    <div class="article-line article-line-2 delivered-status">
                                                        <div class=" inner-line-3"></div>
                                                        <div class="status w-600 ">Endorsement <span class="fs-12 w-500"> (11-04-2024)</span></div>
                                                        <div class="status w-600" id="edited-myArticle">Edited <span class="fs-12 w-500"> (11-04-2024)</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
        // dd(Auth::user());
        $userDetails = checkUserProfileDetails(Auth::user()->u_id);
        // dd($userDetails);
    @endphp
    {{-- modal start --}}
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
    @php
        $details = checkUserProfileDetails(Auth::user()->u_id);
        $shouldShowModal = empty($details['user_short_desc']) || empty($details['user_long_desc']);
        // is_null($details['facebook']) ||
        // is_null($details['instagram']) ||
        // is_null($details['twitter']) ||
        // is_null($details['linkedin']) ||

        // is_null($details['youtube']);
    @endphp
@endsection
@section('script')
    <script src="{{ asset('assets-frontend/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets-frontend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        $(document).ready(function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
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
