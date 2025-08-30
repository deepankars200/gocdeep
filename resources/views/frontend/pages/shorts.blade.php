@extends('frontend.layout.master_layout2')

@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div class="d-flex flex-column align-items-center align-items-md-start justify-content-center text-center text-md-start mb-3 mb-md-0" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold page-title" style="font-size:1.5rem; font-size: clamp(1.2rem, 4vw, 2rem);">
                    Daily Shorts: One Thought a Day
                </h1>
                <div class="text-white mb-0 page-description" style="font-size:0.9rem; font-size: clamp(0.8rem, 3vw, 1rem); opacity:0.85;">Daily doses of motivation —for
                    the journey you're on.
                </div>
            </div>
            <form class="d-flex flex-row align-items-center justify-content-between gap-2 flex-wrap w-auto search-form-mobile"
                style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;"
                action="{{ route('shorts_search_filter') }}" method="post">
                @csrf
                <div class="input-group flex-nowrap align-items-center" style="width: 80%;">
                    <input type="text" class="form-control border-0 bg-transparent text-dark ps-2" name="searchText"
                        placeholder="Search Keyword"
                        value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}"
                        style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                </div>
                <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                    style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
            </form>
            @if (isset($variable))
                <div class="text-white mb-0 text-start"
                    style="font-size:1rem; opacity:0.85;padding: .3rem 0.5rem;margin-left: 1.5rem;">
                    {{ $allPostCount }} Results are founded in this keyword
                    <a href="{{ route('homepage_shorts') }}" class="search-reset-btn">Reset</a>
                </div>
            @endif
        </div>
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
                        @if (isset($variable))
                            <li class="breadcrumb-item active text-dark" aria-current="page">Search Shorts</li>
                        @else
                            <li class="breadcrumb-item active text-dark" aria-current="page">Shorts</li>
                        @endif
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
    <div class="infographics-content-area container-fluid">
        <div class="row g-4" id="shorts-container">
            @php
                // dd($allShorts);
            @endphp
            @isset($shots)
                @include('frontend.Partials.shorts', [
                    'shots' => $shots,
                    'currentPage' => $currentPage,
                ])
                @include('frontend.Partials.shorts_pagination', [
                    'shots' => $shots,
                    'currentPage' => $currentPage,
                ])
            @endisset
            @if ($allShorts === 0)
                <div class="d-flex flex-column justify-content-center align-items-center py-5">
                    <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="" class="mb-4">
                    <h1 class="text-center mb-3">Sorry! No Result Found :(</h1>
                    <p class="text-muted text-center">We're sorry what you are looking for. Please try another way.</p>
                </div>
            @endif
        </div>
    </div>
    <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
        <button class="modal-close-button" id="modal-close-button" data-bs-dismiss="modal" aria-label="Close"><i
                class="fa fa-close"></i></button>
        <div class="modal-dialog modal-dialog-centered sign-in-modal-dialog mw-500">
            <div class="modal-content ">

                <div class="px-5 pt-5 text-center border-bottom-1p">
                    <img class="modal-profile-profile-img" src="{{ asset('assets-frontend/img/User-img-login-modal.png') }}"
                        alt="">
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
    <!-- Shorts Lightbox Modal -->
    <div class="modal fade" id="shortsLightboxModal" tabindex="-1" aria-labelledby="shortsLightboxLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" style="max-width: 600px; max-height: 80vh;">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-2"
                        data-bs-dismiss="modal" aria-label="Close" style="z-index:10;"></button>
                    <div class="row justify-content-center align-items-center">
                        <div class="col-12">
                            <div class="position-relative">
                                <img id="shortsLightboxImg" src="" alt="Shorts Image"
                                    class="img-fluid rounded-3" style="object-fit:contain; background:#fff; max-width: 100%; max-height: 70vh; display: block; margin: 0 auto;">
                                <div id="shortsLightboxSocial"
                                    class="position-absolute top-0 start-0 p-2 d-flex flex-column gap-2"
                                    style="z-index: 2;"></div>
                            </div>
                            <div class="mt-3 text-center">
                                <h5 id="shortsLightboxTitle" class="mb-0 text-dark"></h5>
                            </div>
                        </div>
                    </div>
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
        function openShortsLightbox(btn) {
            var img = btn.getAttribute('data-img');
            var title = btn.getAttribute('data-title');
            var url = btn.getAttribute('data-url');
            // Social icons HTML (same as overlay)
            var socialHTML = `
            <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
            <a href="https://www.facebook.com/sharer/sharer.php?u=${url}" target="_blank" class="text-decoration-none text-dark">
                <i class="fa fa-facebook" style="font-size: 16px;"></i>
            </a>
            </div>
            <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
            <a href="https://twitter.com/intent/tweet?url=${url}&text=${encodeURIComponent(title)}" target="_blank" class="text-decoration-none text-dark">
                <i class="fa fa-twitter" style="font-size: 16px;"></i>
            </a>
            </div>
            <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=${url}" target="_blank" class="text-decoration-none text-dark">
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
            document.getElementById('shortsLightboxImg').src = img;
            document.getElementById('shortsLightboxTitle').textContent = title;
            document.getElementById('shortsLightboxSocial').innerHTML = socialHTML;
            var modal = new bootstrap.Modal(document.getElementById('shortsLightboxModal'));
            modal.show();
        }
    </script>
    <script>
        const isAuthenticated = @json(Auth::check());

        function showReactionMenu(element) {
            if (isAuthenticated) {
                console.log("reaction emojis view");
                const menu = element.closest('.card-footer1').querySelector('.reaction-menu');
                if (menu) {
                    menu.classList.add('active');
                }
            } else {
                console.log("login before any action");
            }


        }

        function hideReactionMenu(element) {
            const menu = element.closest('.card-footer1').querySelector('.reaction-menu');
            if (menu) {
                menu.classList.remove('active');
            }
        }

        function selectReaction(iconClass, likeCatNum, shortId, element) {
            console.log(iconClass);
            console.log(likeCatNum);
            console.log(shortId);
            const button = element.closest('.card-footer1').querySelector('.reaction-button');
            const countStage = $(element.closest('.like-info')).parent().get(0).querySelector('.likeCount');
            const iconContainer = $(element.closest('.like-info')).parent().find('.icons3');
            const otherCount = $(element.closest('.like-info')).parent().find('.react-count .likeCount');
            if (button) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "{{ route('like_action_shorts_post') }}",
                    data: {
                        shortId: shortId,
                        likeCatNum: likeCatNum,
                    },
                    processData: true,
                    // contentType: false,
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            console.log(response.status);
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


                            // --------------------------------

                            if (countStage) {
                                $(countStage).text(response.count['shots_like']);
                            }
                            if (response.reactions) {
                                console.log(response.reactions);
                                console.log("----------------");
                                console.log(response.count);
                                const icons = response.reactions.slice(0, 3).map((reaction, index) => {
                                    const id = `icon${index + 1}`;
                                    if (reaction.iconClass === "fa fa-thumbs-up") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="like" src="{{ asset('assets-frontend/img/like.svg') }}" alt=""></div>`;
                                    } else if (reaction.iconClass === "fa fa-lightbulb-o") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}" alt=""></div>`;
                                    } else if (reaction.iconClass === "fa fa-handshake-o") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="support" src="{{ asset('assets-frontend/img/support.svg') }}" alt=""></div>`;
                                    } else if (reaction.iconClass === "fa fa-bell-slash") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}" alt=""></div>`;
                                    } else if (reaction.iconClass === "fa fa-heart") {
                                        return `<div id="icon-${index + 1}"><img id="${id}" class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}" alt=""></div>`;
                                    }
                                }).join('');

                                iconContainer.html(icons);

                                // Fix: Use response.reactions.length instead of response.count
                                const extraCount = response.count - 3;
                                if (extraCount > 0) {
                                    otherCount.text(extraCount).closest('.react-count').show();
                                } else {
                                    otherCount.text('').closest('.react-count').hide();
                                }
                            }

                            // --------------------------------
                            //     button.innerHTML = `<i class="green ${iconClass}"></i><span
                        // id="countSpan"${shortId} >(${response.count['shots_like']})</span>`;
                        } else if (response.status == 400) {
                            console.log(response.status);
                            button.innerHTML = `<i class="${iconClass}"></i><span
                        id="countSpan"${shortId} >(${response.count['shots_like']})</span>`;
                        }
                    },
                    error: function(xhr, status, error) {

                    }
                });
            }

            hideReactionMenu(element);
        }
    </script>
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
                            url: "{{ route('homepage_login_post', ['source' => 'shorts']) }}",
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
                                        //     "/shorts";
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
@endsection
