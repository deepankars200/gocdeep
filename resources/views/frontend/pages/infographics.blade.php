@extends('frontend.layout.master_layout2')
@php
    // dd($allInfo)
@endphp
@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div class="d-flex flex-column align-items-center align-items-md-start justify-content-center text-center text-md-start mb-3 mb-md-0" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold page-title" style="font-size:1.5rem; font-size: clamp(1.2rem, 4vw, 2rem);">
                    Infographics: Understand at a Glance
                </h1>
                <div class="text-white mb-0 page-description" style="font-size:0.9rem; font-size: clamp(0.8rem, 3vw, 1rem); opacity:0.85;">Knowledge that matters, in one
                    powerful image.
                </div>
            </div>
            <form action="{{ route('infographics_search_filter') }}" method="post"
                class="d-flex flex-row align-items-center justify-content-between gap-2 flex-wrap w-auto search-form-mobile"
                style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
                @csrf
                <div class="input-group flex-nowrap align-items-center" style="width: 80%;">
                    <input type="text" class="form-control border-0 bg-transparent text-dark ps-2"
                        placeholder="Search Keyword"
                        value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}" name="searchText"
                        style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                </div>
                <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                    style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
            </form>
            @if (isset($variable))
                <div class="text-white mb-0 text-start"
                    style="font-size:1rem; opacity:0.85;padding: .3rem 0.5rem;margin-left: 1.5rem;">
                    {{ $allInfoCount }} Results are founded in this keyword
                    <a href="{{ route('info_graphics') }}" class="search-reset-btn">Reset</a>
                </div>
            @endif
    </section>
    <!-- Breadcrumb and Filter Bar -->
    <div class="w-100" style="background: #fff; border-bottom: 1px solid #eee;">
        <div class="container-fluid" style="max-width: 1400px;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center py-2 flex-wrap" style="padding: 0 15px;">
                <nav aria-label="breadcrumb" class="mb-2 mb-md-0">
                    <ol class="breadcrumb mb-0 bg-transparent" style="font-size: 14px;">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"
                                style="color:#016fa9;">Home</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"
                                style="color:#016fa9;">Knowledge</a></li>
                        <li class="breadcrumb-item active text-dark" aria-current="page">Infographics</li>
                    </ol>
                </nav>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false"
                        style="min-width: 150px; font-size: 14px; padding: 3px;">
                        Sort by (Default)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="sortDropdown">
                        <li><a class="dropdown-item active" href="#">Sort by (Default)</a></li>
                        <li><a class="dropdown-item" href="#">Newest</a></li>
                        <li><a class="dropdown-item" href="#">Oldest</a></li>
                        <li><a class="dropdown-item" href="#">Random</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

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

    <!-- Infographics Lightbox Modal -->
    <div class="modal fade" id="infographicLightboxModal" tabindex="-1" aria-labelledby="infographicLightboxLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 800px; max-height: 90vh;">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-2"
                        data-bs-dismiss="modal" aria-label="Close" style="z-index:10;"></button>
                    <div class="row justify-content-center align-items-center">
                        <div class="col-12">
                            <div class="position-relative">
                                <img id="infographicLightboxImg" src="" alt="Infographic Image"
                                    class="img-fluid rounded-3" style="object-fit:contain; background:#fff; max-width: 100%; max-height: 80vh; display: block; margin: 0 auto;">
                                <div id="infographicLightboxSocial"
                                    class="position-absolute top-0 start-0 p-2 d-flex flex-column gap-2"
                                    style="z-index: 2;"></div>
                            </div>
                            <div class="mt-3 text-center">
                                <h5 id="infographicLightboxTitle" class="mb-0 text-dark"></h5>
                            </div>
                        </div>
                    </div>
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

    {{-- <div class="blog-cards">
        <div class="team-area ptb-20">
            <div class="container-block-fluid">
                <div style="text-align: center; margin-bottom: 36px; margin-top: 24px;">
                    <h2
                        style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                        Check Autism Shorts</h2>
                    <div
                        style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                </div>
                <div class="row g-2">
                    @forelse ($interestedShorts as $item)
                        <div class="col-lg-3 col-md-6">
                            <div class="single-team-inner text-center bg-white rounded-3 shadow-sm"
                                style="padding: 0.5rem;" data-aos="fade-up" data-aos-duration="1200">
                                <div class="thumb blog-card-thumb" style="margin-bottom: 0.5rem;">
                                    <img id="responsive-image" class="rounded-3 w-100"
                                        src="{{ asset('assets/shorts_image') }}/{{ $item['shorts_thumbnail'] }}"
                                        alt="img">
                                </div>
                                <div class="hover-details-wrap">
                                    <a href="{{ route('homepage_shorts') }}" class="text-decoration-none">
                                        <div class="hover-details-inner">
                                            @php
                                                $desc = strip_tags(html_entity_decode($item['shorts_description']));
                                            @endphp
                                            <p class="mb-0 small text-white">
                                                {{ strlen($desc) > 90 ? substr($desc, 0, 89) . '...' : $desc }}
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
    </div> --}}
    {{-- <div class="container-fluid mb-5">
        <div class="align-items-center d-flex my-4">
            <div style="text-align: center; margin-bottom: 36px; margin-top: 24px; width: 100%;">
                <h2
                    style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                    Check Autism Articles</h2>
                <div
                    style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                </div>
            </div>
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
                    <div class="responsive-single-blog-inner single-blog-inner responsive-cards-article {{ $extraClass }}"
                        style="box-shadow:none" data-aos="fade-up" data-aos-duration="800">
                        <div class="row">
                            <div class="full-col col-xl-5 col-lg-12 col-md-12">
                                <div class="thumb">
                                    <a class="read-more-btn responsive-image h-450"
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                        <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}"
                                            alt="img" style="width:100%">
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
    </div> --}}


    <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
        <button class="modal-close-button" id="modal-close-button" data-bs- dismiss="modal" aria-label="Close"><i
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
    
    <style>
        /* Mobile responsive styles for search bar */
        @media (max-width: 767px) {
            .search-form-mobile {
                flex-direction: column !important;
                width: 100% !important;
                min-width: auto !important;
                margin-left: 0 !important;
                padding: 0.5rem !important;
            }
            .search-form-mobile .input-group {
                width: 100% !important;
                margin-bottom: 0.5rem;
            }
            .search-form-mobile .btn {
                width: 100%;
            }
        }
        
        /* Page title and description alignment */
        .page-title, .page-description {
            text-align: left;
        }
        
        @media (max-width: 767px) {
            .page-title, .page-description {
                text-align: center;
            }
        }
    </style>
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
        function openInfographicLightbox(btn) {
            var img = btn.getAttribute('data-img');
            var title = btn.getAttribute('data-title');
            var url = btn.getAttribute('data-url');
            
            // Social icons HTML
            var socialHTML = `
                <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}" target="_blank" class="text-decoration-none text-dark">
                        <i class="fa fa-facebook" style="font-size: 16px;"></i>
                    </a>
                </div>
                <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <a href="https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}" target="_blank" class="text-decoration-none text-dark">
                        <i class="fa fa-twitter" style="font-size: 16px;"></i>
                    </a>
                </div>
                <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(url)}" target="_blank" class="text-decoration-none text-dark">
                        <i class="fa fa-linkedin" style="font-size: 16px;"></i>
                    </a>
                </div>
                <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <a href="#" target="_blank" class="text-decoration-none text-dark">
                        <i class="fa fa-instagram" style="font-size: 16px;"></i>
                    </a>
                </div>
                <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <a href="${img}" download="Autism_Awareness_by_GOC_${(new Date()).toISOString().replace(/[-:.TZ]/g, '')}" class="text-decoration-none text-dark">
                        <i class="fa fa-download" style="font-size: 16px;"></i>
                    </a>
                </div>
            `;
            
            document.getElementById('infographicLightboxImg').src = img;
            document.getElementById('infographicLightboxTitle').textContent = title;
            document.getElementById('infographicLightboxSocial').innerHTML = socialHTML;
            
            var modal = new bootstrap.Modal(document.getElementById('infographicLightboxModal'));
            modal.show();
        }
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
                                button.innerHTML =
                                    `<img class="like" src="{{ asset('assets-frontend/img/like.svg') }}" alt="">`;
                            } else if (iconClass == 'support') {
                                button.innerHTML =
                                    ` <img class="support" src="{{ asset('assets-frontend/img/support.svg') }}" alt="">`;
                            } else if (iconClass == 'heart') {
                                button.innerHTML =
                                    `  <img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}" alt="">`;
                            } else if (iconClass == 'celebrate') {
                                button.innerHTML =
                                    `<img class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}" alt="">`;
                            } else if (iconClass == 'insightful') {
                                button.innerHTML =
                                    `<img class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}" alt="">`;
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
                                console.log("--------------------------------");
                                console.log(response.count.info_like);
                                console.log("----------------------------");
                                const extraCount = response.count.info_like - 3;
                                console.log(extraCount);
                                otherCount.attr('count', extraCount);
                                if (extraCount > 0) {
                                    // console.log("inside extra count phase");
                                    // console.log(extraCount);
                                    otherCount.text(extraCount).closest('.react-count').show();
                                } else {
                                    otherCount.text('').closest('.react-count').hide();
                                }
                            }
                            // $(countStage).text(response.count['info_like']);
                        } else if (response.status == 400) {

                        }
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
                                        // window.location.href = window.location.origin +
                                        //     "/info-graphics";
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
