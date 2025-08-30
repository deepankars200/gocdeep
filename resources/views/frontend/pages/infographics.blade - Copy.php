@extends('frontend.layout.master_layout2')
@php
    // dd($allInfo)
@endphp
@section('main-content')
    <section class="container-fluid bg-blue ps-0 pe-0 mb-4 ">
        <div class="common-header d-flex justify-content-between ">
            <div class=" d-flex flex-column justify-content-evenly    pt-3 w-63 ">
                <div class="d-flex flex-column justify-content-evenly  gap-2  upper-section ">
                    <h1 class="  text-white mb-0 ">Infographics for Autism Motivation</h1>
                    <p class="fs-6  text-white  mb-3">
                        Get inspired with your daily Autism motivation. </p>

                    <div class="blog-details-right-area   mb-1">
                        <div class="blog-widget mt-0 blog-widget2 search-widget bg-none" data-aos="fade-up"
                            data-aos-duration="800">
                            <form class="search-form  d-flex gap-2 mb-2" action="{{ route('infographics_search_filter') }}"
                                method="post">
                                @csrf
                                <input type="search" class="form-control height-50  border-0"
                                    value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}" name="searchText"
                                    placeholder="Search Info Graphics">
                                <input type="text" id="calender" name="dateRange"
                                    class="form-control height-50  border-1p" placeholder="Select the dates"
                                    value="{{ isset($inputDate) && $inputDate != '' ? $inputDate : 'Select a Date' }}">
                                <button class="submit-btn  top-auto" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                            @if (isset($variable))
                                <div>
                                    <p class="text-white fonts-14 mt-2">
                                        You Searching for
                                        @if (isset($textInput) && isset($inputDate) && $inputDate != '')
                                            <span class="text-main-color w-600 ms-2">{{ $textInput }} </span>and date
                                            range <span class="text-main-color w-600 ms-2"> {{ $inputDate }}</span>
                                        @elseif (isset($textInput))
                                            <span class="text-main-color w-600 ms-2">{{ $textInput }}</span>
                                        @elseif (isset($inputDate) && $inputDate != '')
                                            date range<span class="text-main-color w-600 ms-2">{{ $inputDate }}</span>
                                        @endif
                                        <span class="common-pills4 ms-2" id="common-pills4"
                                            data-href="{{ route('info_graphics') }}">reset</span>
                                    </p>
                                </div>
                            @endif
                            {{-- <p class="text-white fonts-14 mt-2">You searched for </span><span
                                    class="text-main-color w-600 ms-2">lorem</span> <span
                                    class="common-pills4 ms-2">reset</span></p> --}}
                        </div>
                    </div>
                </div>
                <div class="heading-dropdown d-flex  justify-content-between align-items-center w-100  bg-light-blue mt-auto"
                    data-aos="fade-up" data-aos-duration="1200">
                    <div class="left-heading ">
                        <div class="page-info-rank  ">
                            <a href="{{ route('Index') }}" class=" text-decoration-none text-white">Home</a>
                            <a class=" text-decoration-none" href="#">InfoGraphics</a>

                        </div>
                    </div>
                    <div class="right-heading">
                        <div class="form-group ">
                            <select id="sortOptions" class="d-block bg-transparent text-white border-0 ">
                                <option class="bg-blue" value="latestFirst">Latest First</option>
                                <option class="bg-blue" value="oldestFirst">Oldest First</option>
                                <option class="bg-blue" value="topRated"> Top Rated</option>
                                <option class="bg-blue" value="topDownloads">Top Downloads</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <div class="right-banner-img w-37">
                <img class="header-banner-img" src="{{ asset('assets-frontend/img/blog/blog-7.jpg') }}" alt="">
            </div>
        </div>
    </section>

    <div class="infographics-content-area container-fluid pt-3">
        <div class=" row" id="info-container">
            <!-- <div class=""> -->
            @isset($allInfo)
                @include('frontend.Partials.infographics', [
                    'allInfo' => $allInfo,
                    'currentPage' => $currentPage,
                ])
                @include('frontend.Partials.infographics_pagination', [
                    'allInfo' => $allInfo,
                    'currentPage' => $currentPage,
                ])
            @endisset
            <!-- </div> -->
            @if ($allInfo === 0)
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="">
                    <h1>Sorry! No Result Found :(</h1>
                    <p class="text-muted">We're sorry what you are looking for.Please try another way.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="modal image-expand fade" id="exampleModalCenter" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <button class="modal-close-button" id="modal-close-button" data-dismiss="modal" aria-label="Close"
            style="position: absolute;
                top: 10px;
                right: 10px;
                background: none;
                font-size: 40px;
                font-weight:300;
            "><i
                class="fa fa-close"></i></button>
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content ">
                <div class=" share-modal width-45">

                    <ul class="social-media2 d-flex flex-column gap-3 mt-3 width-40">
                        <li id="dynamicButtonFacebook">
                        </li>
                        <li id="dynamicButtonX">
                        </li>
                        <li id="dynamicButtonLinkedin">
                        </li>
                        <li>
                            <a id="dynamicDownloadLink" class="youtube" href="#"
                                download="Autism_Awareness_by_GOC_{{ now()->format('Y_m_d_His') }}">
                                <i class="fa fa-download">
                                </i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="modal-body p-0">
                    <img src="" alt="img " id="dynamicImage">
                </div>

            </div>
        </div>
    </div>
    {{-- like count and person modal start --}}
    <div class="modal fade reaction-modal bd-example-modal" id="exampleModalCenter2" tabindex="-1"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg   modal-dialog-centered">
            <div class="modal-content ps-3 pe-3 pt-3 pb-5">
                <div class="modal-header">
                    <div class="ps-3 ">
                        <h5 class="pb-2">Reactions</h5>
                        <div class="modal-body-header d-flex gap-lg-5 fs-3 justify-content-start">
                            <a data-reaction="all">
                                <div class="all-reactions">
                                    <p>All <span>110</span></p>
                                </div>
                            </a>

                            <a data-reaction="like">
                                <div class="Heart-col">
                                    <p><img class="like" src="{{ asset('assets-frontend/img/like.svg') }}"
                                            alt=""> <span>11</span></p>
                                </div>
                            </a>
                            <a data-reaction="support">
                                <div class="Handshake-col">
                                    <p><img class="support" src="{{ asset('assets-frontend/img/support.svg') }}"
                                            alt=""> <span>21</span></p>
                                </div>
                            </a>
                            <a data-reaction="heart">
                                <div class="Bulb-col">
                                    <p><img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}"
                                            alt=""> <span>11</span></p>
                                </div>
                            </a>

                            <a data-reaction="celebrate">
                                <div class="Happy-col">
                                    <p><img class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}"
                                            alt=""> <span>12</span></p>
                                </div>
                            </a>
                            <a data-reaction="insightful">
                                <div class="Happy-col">
                                    <p><img class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}"
                                            alt="">
                                        <span>15</span>
                                    </p>
                                </div>
                            </a>
                        </div>

                    </div>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body reaction-person-profile">
                    <div class=" ">
                        <ul>
                            <li class="d-flex justify-content-start gap-3 mb-3 align-items-center">
                                <span><img src="assets/img/blog/comment-img-1.jpg" alt="Image "
                                        class="react-person"></span>
                                <span>
                                    <span class="">
                                        <h6 class="mb-0 text-capitalize">Tapan kumar swain</h6>
                                        <span class="text-muted fs-12">autism myths</span>
                                    </span>
                                </span>
                            </li>
                            <li class="d-flex justify-content-start gap-3 mb-3 align-items-center">
                                <span><img src="assets/img/blog/comment-img-2.jpg" alt="Image "
                                        class="react-person"></span>
                                <span>
                                    <span class="">
                                        <h6 class="mb-0 text-capitalize">Sawan kumar achary</h6>
                                        <span class="text-muted fs-12">autism myths</span>
                                    </span>
                                </span>
                            </li>
                            <li class="d-flex justify-content-start gap-3 mb-3 align-items-center">
                                <span><img src="assets/img/blog/comment-img-3.jpg" alt="Image "
                                        class="react-person"></span>
                                <span>
                                    <span class="">
                                        <h6 class="mb-0 text-capitalize">debarchan dash</h6>
                                        <span class="text-muted fs-12">autism myths</span>
                                    </span>
                                </span>
                            </li>
                            <li class="d-flex justify-content-start gap-3 mb-3 align-items-center">
                                <span><img src="assets/img/blog/comment-img-1.jpg" alt="Image "
                                        class="react-person"></span>
                                <span>
                                    <span class="">
                                        <h6 class="mb-0 text-capitalize">subhendu pattnaik</h6>
                                        <span class="text-muted fs-12">autism myths</span>
                                    </span>
                                </span>
                            </li>
                            <li class="d-flex justify-content-start gap-3 mb-3 align-items-center">
                                <span><img src="assets/img/blog/comment-img-2.jpg" alt="Image "
                                        class="react-person"></span>
                                <span>
                                    <span class="">
                                        <h6 class="mb-0 text-capitalize">Tapan kumar swain</h6>
                                        <span class="text-muted fs-12">autism myths</span>
                                    </span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- like count and person modal end --}}

    <div class="blog-cards">
        <div class="team-area ptb-20">
            <div class="container-block-fluid">
                <div class="align-items-center d-flex my-4">
                    <hr class="flex-grow-1 m-0"> <span class="fs-2 fw-bold px-3 text-dark ">Check Autism <span
                            class="style-line">shorts</span></span>
                    <hr class="flex-grow-1 m-0">
                </div>
                <div class="row">
                    @php
                        // dd($interestedShorts);
                    @endphp
                    @forelse ($interestedShorts as $item)
                        @php
                            // dd($item['shorts_thumbnail']);
                        @endphp
                        <div class="full-col col-lg-3 col-md-6">
                            <div class="single-team-inner text-center" data-aos="fade-up" data-aos-duration="1200">
                                <div class="thumb blog-card-thumb ">
                                    <img id="responsive-image"
                                        src="{{ asset('assets/shorts_image') }}/{{ $item['shorts_thumbnail'] }}"
                                        alt="img">
                                </div>

                                <div class="hover-details-wrap">
                                    <a href="{{ route('homepage_shorts') }}">
                                        <div class="hover-details-inner">
                                            @php
                                                $desc = strip_tags(html_entity_decode($item['shorts_description']));
                                            @endphp
                                            <p class="p-2">
                                                {{ strlen($desc) > 70 ? substr($desc, 0, 69) . '...' : $desc }}
                                            </p>

                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid mb-5">
        <div class="align-items-center d-flex my-4">
            <hr class="flex-grow-1 m-0"> <span class="fs-2 fw-bold px-3 text-dark ">Check Autism <span
                    class="style-line">Articles</span></span>
            <hr class="flex-grow-1 m-0">
        </div>
        <div class="row justify-content-center">
            @php
                // dd($collectionBlog);
            @endphp
            @forelse ($collectionBlog as $item)
                @php
                    // dd($item);
                    $extraClass = $loop->first ? 'ps-0' : ($loop->last ? 'pe-0' : '');
                    //    dd($extraClass);
                @endphp
                <div class="full-col col-xl-4 col-lg-4 col-md-6 ">
                    <div class="single-blog-inner responsive-cards-article {{ $extraClass }}" data-aos="fade-up"
                        data-aos-duration="800">
                        <div class="row">
                            <div class="full-col col-xl-5 col-lg-12 col-md-12">
                                <div class="thumb">
                                    <a class="read-more-btn responsive-image h-450"
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                        <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                            alt="img">
                                    </a>
                                </div>
                            </div>
                            <div class="full-col col-xl-7 col-lg-12 col-md-12">
                                <div class="details details-author">
                                    <h4>
                                        <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                            {{ $item->blog_name }}
                                        </a>
                                    </h4>
                                    @php
                                        $desc = strip_tags(html_entity_decode($item->blog_description));
                                    @endphp
                                    <p>{{ strlen($desc) > 70 ? substr($desc, 0, 69) . '...' : $desc }}</p>
                                    <a class="read-more-btn"
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                        <i class="bx bx-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>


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
        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
        }
        $(document).ready(function() {
            $('.LikeWithOutLogin').on('click', function() {
                if (!isAuthenticated) {
                    console.log("not logged in yet");
                    openLoginModal();
                }
            })
        });
        $(document).ready(function() {
            $('#sortOptions').change(function(e) {
                e.preventDefault();

                var selectedValue = $(this).val();
                $('#sortOrderId').val(selectedValue);
                $('#filterForm').submit();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.page-title-area').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.ad-wrapper').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
    <script>
        function viewImage(e) {
            console.log(e.target.src);
            var image = e.target.src;
            let url = e.currentTarget.dataset.url;
            let title = e.currentTarget.dataset.title;
            $('#dynamicImage').attr('src', image);
            var downloadUrl = image.replace('path_to_replace',
                'assets/list_image');
            $('#dynamicDownloadLink').attr('href', downloadUrl).attr('title', 'Download');
            $('#dynamicButtonFacebook').html(`<a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    data-share-url="${ url }">
                                                    <i class="bx bxl-facebook"></i>
                                                    </a>`);
            $('#dynamicButtonX').html(`<a href="https://x.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}&v=1" 
                                target="_blank" 
                                rel="noopener noreferrer" 
                                data-share-url="${url}">
                                <i class="bx bxl-twitter"></i>
                           </a>`);

            $('#dynamicButtonLinkedin').html(
                `<a href="https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}" target="_blank" rel="noopener noreferrer" data-share-url="${url}">
                    <i class="bx bxl-linkedin"></i>
                </a>`);
        };
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('#datepicker', {
                dateFormat: "d-m-Y",
                mode: "range",
            })
        })
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('#calender', {
                dateFormat: "d-m-Y",
                mode: "range",
            })
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        function openImage(card) {
            console.log("function called");
            if (card.closest('.card-footer')) {
                return;
            }

            var imageSrc = card.querySelector('img').src;
            console.log(imageSrc);
            var title = card.querySelector('.cardTitle').textContent;
            var text = card.querySelector('.card-text').textContent;

            document.getElementById('popup-image').src = imageSrc;
            document.querySelector('.popup-text').textContent = title;

            document.querySelector('.popup-overlay').style.display = 'flex';
            card.classList.add('opened');
        }

        function closeImage() {
            document.querySelector('.popup-overlay').style.display = 'none';
            document.querySelector('.card-wrap.opened').classList.remove('opened');
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#datepicker", {
                // Configuration options
                // enableTime: true,
                dateFormat: "d-m-Y",
                mode: "range",
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#sortOptions').change(function(e) {
                e.preventDefault();

                var selectedValue = $(this).val();
                // console.log(selectedValue);

                $.ajax({
                    url: '/info-filter',
                    type: 'GET',
                    data: {
                        sortOption: selectedValue
                    },
                    success: function(data) {
                        if (data && data.allInfo) {
                            // console.log(data.allInfo);
                            $('#info-container').html(data.allInfo);
                        } else {
                            console.error('No Info-graphics data found in the response');
                        }
                    },
                    error: function(xhr, status, error) {

                        console.error('Error:', error);
                    }
                });
            });
        });
    </script>
    <script>
        const isAuthenticated = @json(Auth::check());

        function showReactionMenu(element) {
            if (isAuthenticated) {
                // console.log("reaction emojis view");
                const menu = element.closest('.like-info').querySelector('.reaction-menu');
                if (menu) {
                    menu.classList.add('active');
                }
            } else {
                console.log("login before any action");
            }
        }

        function hideReactionMenu(element) {
            const menu = element.closest('.like-info').querySelector('.reaction-menu');
            if (menu) {
                menu.classList.remove('active');
            }
        }

        function selectReaction(iconClass, likeCatNum, infoId, element) {
            // console.log(likeCatNum);
            // console.log(infoId);
            const button = element.closest('.like-info').querySelector('.reaction-button');
            const countStage = $(element.closest('.like-info')).parent().get(0).querySelector('.likeCount');
            const iconContainer = $(element.closest('.like-info')).parent().find('.icons3');
            const otherCount = $(element.closest('.like-info')).parent().find('.react-count .likeCount');
            console.log("select reaction function called");
            // console.log(button);
            if (button) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "{{ route('like_action_infographics_post') }}",
                    data: {
                        infoId: infoId,
                        likeCatNum: likeCatNum,
                    },
                    processData: true,
                    // contentType: false,
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            if (iconClass == 'like') {
                                button.innerHTML = ` <img  src="{{ asset('assets-frontend/img/like.svg') }}"
                                                            alt="">`;
                            } else if (iconClass == 'support') {
                                button.innerHTML =
                                    `<img  src="{{ asset('assets-frontend/img/support.svg') }}" alt="">`;
                            } else if (iconClass == 'heart') {
                                button.innerHTML = `<img  src="{{ asset('assets-frontend/img/heart.svg') }}"
                                                            alt="">`;
                            } else if (iconClass == 'celebrate') {
                                button.innerHTML = `<img
                                                            src="{{ asset('assets-frontend/img/celebrate.svg') }}"
                                                            alt="">`;
                            } else if (iconClass == 'insightful') {
                                button.innerHTML = `<img
                                                            src="{{ asset('assets-frontend/img/insightful.svg') }}"
                                                            alt="">`;
                            }
                            if (countStage) {
                                // console.log("update happening");
                                // console.log(response.count['info_like']);
                                $(countStage).text(response.count['info_like']);
                            }
                            if (response.reactions) {
                                // console.log(response.reactions);
                                // console.log("inside the function");
                                // Update first three emojis
                                const icons = response.reactions.slice(0, 3).map((reaction, index) => {
                                    const id = `icon${index + 1}`;
                                    console.log(reaction.iconClass);
                                    if (reaction.iconClass == "fa fa-thumbs-up") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="like" src="{{ asset('assets-frontend/img/like.svg') }}"
                                        alt=""></div>`
                                    } else if (reaction.iconClass == "fa fa-handshake-o") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="support" src="{{ asset('assets-frontend/img/support.svg') }}"
                                            alt=""></div>`
                                    } else if (reaction.iconClass == "fa fa-heart") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}"
                                        alt=""></div>`
                                    } else if (reaction.iconClass == "fa fa-bell-slash") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}"
                                            alt=""></div>`
                                    } else if (reaction.iconClass == "fa fa-lightbulb-o") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="insightful"
                                            src="{{ asset('assets-frontend/img/insightful.svg') }}" alt=""></div>`
                                    }
                                    // return `<i id="${id}" class="icon-count ${reaction.iconClass} fa-lg"></i>`;
                                }).join('');
                                iconContainer.html(icons);
                                const extraCount = response.count - 3;
                                if (extraCount > 0) {
                                    // console.log("inside extra count phase");
                                    // console.log(extraCount);
                                    otherCount.text(extraCount).closest('.react-count').show();
                                } else {
                                    otherCount.text('').closest('.react-count').hide();
                                }
                            }
                            $(countStage).text(response.count['info_like']);
                        } else if (response.status == 400) {

                        }
                        // if (response.status == 200) {
                        //     console.log(response.status);
                        //     button.innerHTML = `<i class="green ${iconClass}"></i><span
                    //     id="countSpan"${infoId} >(${response.count['info_like']})</span>`;
                        // } else if (response.status == 400) {
                        //     console.log(response.status);
                        //     button.innerHTML = `<i class="${iconClass}"></i><span
                    //     id="countSpan"${infoId} >(${response.count['info_like']})</span>`;
                        // }
                    },
                    error: function(xhr, status, error) {}
                });
            }

            hideReactionMenu(element);
        }
    </script>
    <script>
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
                            url: "{{ route('homepage_login_post', ['source' => 'infographics']) }}",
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
                                        window.location.href = window.location.origin +
                                            "/shorts";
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
    <script>
        $('#common-pills4').on('click', function(e) {
            var resetLink = $(this).data('href');
            window.location.href = resetLink;
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.answer-modal').on('click', function(e) {
                e.preventDefault();
                var ansModal = new bootstrap.Modal(document.getElementById('exampleModalCenter2'), {
                    keyboard: false
                });
                let fetchedData = []; // Store fetched data globally
                var id = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "{{ route('get_info_like_details') }}",
                    data: {
                        infoId: id
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            fetchedData = response.data; // Store the fetched data
                            updateReactionModal(fetchedData); // Initialize modal with all data
                        }
                    }
                });

                function updateReactionModal(data, filterCategory = null) {
                    let totalReactions = data.length;

                    let reactionCounts = {
                        1: 0, // Like
                        2: 0, // Support
                        3: 0, // Love
                        4: 0, // Celebrate
                        5: 0 // Insightful
                    };

                    let userList = '';

                    data.forEach(item => {
                        reactionCounts[item.l_category] = item.count;
                        let profileImage =
                            `{{ asset('assets/profile_image/') }}/${item.profile_image}`;
                        let defaultImage =
                            `{{ asset('assets-frontend/img/no-photo-available-icon.png') }}`;
                        // let profileImage = item.profile_image && item.profile_image.trim() !== '' ?
                        //     `{{ asset('assets/profile_image/') }}/${item.profile_image}` :
                        //     `{{ asset('assets-frontend/img/no-photo-available-icon.png') }}`;

                        // Filter based on the selected reaction type
                        if (filterCategory === null || filterCategory == item.l_category) {
                            userList += `
                            <li class="d-flex justify-content-start gap-3 mb-3 align-items-center">
                                <span>
                                    <img src="${profileImage}" alt="Image" class="react-person"
                                        onerror="this.onerror=null; this.src='${defaultImage}';">
                                </span>
                                <span>
                                    <h6 class="mb-0 text-capitalize">${item.user_name}</h6>
                                </span>
                            </li>`;
                        }
                    });

                    // Update modal content dynamically
                    $('.all-reactions span').text(totalReactions);
                    $('.Heart-col p span').text(reactionCounts[1]);
                    $('.Handshake-col p span').text(reactionCounts[2]);
                    $('.Bulb-col p span').text(reactionCounts[3]);
                    $('.Happy-col p span').text(reactionCounts[4]);
                    $('.Happy-col:last p span').text(reactionCounts[5]);

                    $('.reaction-person-profile ul').html(userList);
                    ansModal.show();
                }
                $(".modal-body-header a").on("click", function() {
                    let reactionClass = $(this).find("img").attr("class");

                    let categoryMap = {
                        "like": 1,
                        "support": 2,
                        "heart": 3,
                        "celebrate": 4,
                        "insightful": 5
                    };

                    let selectedCategory = categoryMap[reactionClass] || null;
                    updateReactionModal(fetchedData, selectedCategory);
                });
            });
        });
    </script>
@endsection
