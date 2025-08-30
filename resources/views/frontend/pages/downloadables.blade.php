@extends('frontend.layout.master_layout2')
@section('main-content')
    <!-- Hero Section (Fading Slider) -->
    <section class="banner-section" style="padding: 0; background: #fff;">
        <div style="width: 100vw; margin-left: 50%; transform: translateX(-50%);">
            <div class="main-banner" style="position: relative; height: 400px; background: none; border-radius: 0;">
                <div class="banner-slider" style="height: 400px;">
                    <div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                    <div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center;"></div>
                </div>
                
                <!-- Static Banner Content Outside Slides -->
                <div class="banner-content">
                    <h1>Discover Educational Resources</h1>
                    <p>Explore our comprehensive collection of educational materials, guides, and resources designed to support learning and development.</p>
                    
                    <!-- Left-aligned Search Box -->
                    <div class="banner-search-container" style="margin-top: 18px;">
                        <form class="banner-search-form" action="{{ route('resources_search_filter') }}" method="post" style="max-width: 500px;">
                            @csrf
                            <div class="input-group">
                                <input type="search" 
                                       class="form-control banner-search-input" 
                                       name="searchText" 
                                       id="searchText"
                                       value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}"
                                       placeholder="Search resources..."
                                       aria-label="Search resources"
                                       style="border-radius: 25px 0 0 25px; border: 1px solid #e0e0e0; padding: 8px 16px;">
                                <button class="btn btn-primary banner-search-btn" type="submit" style="border-radius: 0 25px 25px 0; background: #0066cc; border: 1px solid #0066cc; padding: 8px 20px;">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </form>
                        @if (isset($variable))
                            <div style="margin-top: 12px;">
                                <p class="text-white" style="font-size: 14px; margin: 0;">
                                    You searched for:
                                    @if (isset($textInput) && isset($inputDate) && $inputDate != '')
                                        <span style="color: #ffd700; font-weight: 600;">{{ $textInput }}</span> and date range <span style="color: #ffd700; font-weight: 600;">{{ $inputDate }}</span>
                                    @elseif (isset($textInput))
                                        <span style="color: #ffd700; font-weight: 600;">{{ $textInput }}</span>
                                    @elseif (isset($inputDate) && $inputDate != '')
                                        date range <span style="color: #ffd700; font-weight: 600;">{{ $inputDate }}</span>
                                    @endif
                                    <button class="btn btn-sm btn-outline-light ms-2" id="common-pills4" data-href="{{ route('homepage_resources') }}" style="font-size: 12px; padding: 2px 8px;">Clear</button>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="resources">
        <div class="container-fluid">
            <div class="row resources-inner justify-content-center">
                <div class="col-lg-9 ps-0">
                    <div class="resources-cards">

                        @isset($resourceData)
                            <div class="py-1" id="res-container">
                                @include('frontend.Partials.partial_downloadable', [
                                    'resourceData' => $resourceData,
                                    'currentPage' => $currentPage,
                                ])
                            </div>

                            @if (!empty($resourceData))
                                <span id="res-paginator">

                                    @include('frontend.Partials.partial_downloadable_paginatior', [
                                        'resourceData' => $resourceData,
                                    ])
                                </span>

                                <?php
                                $start = $resourceData->currentPage() - 2;
                                $end = $resourceData->currentPage() + 2;
                                if ($start < 1) {
                                    $start = 1;
                                    $end += 1;
                                }
                                if ($end >= $resourceData->lastPage()) {
                                    $end = $resourceData->lastPage();
                                }
                                ?>
                            @endif
                        @endisset
                        @if ($resourceData === 0)
                            <div class="d-flex flex-column justify-content-center align-items-center">
                                <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="">
                                <h1>Sorry! No Result Found :(</h1>
                                <p class="text-muted">We're sorry what you are looking for.Please try another way.</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-3 pe-0">
                    <div class="blog-details-right-area">
                        <div class="blog-widget tags-widget aos-init aos-animate mb-4" data-aos="fade-up"
                            data-aos-duration="2800">
                            <div class="category-header mb-4">
                                <h3 class="title position-relative d-inline-block mb-0"
                                    style="color: #2c3e50; font-size: 1.5rem;">
                                    Resource Categories
                                    <span class="position-absolute"
                                        style="bottom: -8px; left: 0; width: 40px; height: 3px; background: #0066cc; border-radius: 2px;"></span>
                                </h3>
                            </div>

                            <div class="category-list">
                                <div class="category-item mb-3">
                                    <div class="res-cat-pill active d-flex align-items-center justify-content-between p-2 rounded-3 cursor-pointer"
                                        id="resCat0" data-res-id="0"
                                        style="background: rgba(0,102,204,0.05); transition: all 0.3s ease; border: 1px solid rgba(0,102,204,0.1);">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="category-icon rounded-3 overflow-hidden"
                                                style="width: 40px; height: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                <img src="{{ asset('assets-frontend/img/AllImage.jpeg') }}"
                                                    class="w-100 h-100" alt="All Categories" style="object-fit: cover;">
                                            </div>
                                            <span class="category-name fw-medium"
                                                style="color: #2c3e50; font-size: 0.95rem;">All Categories</span>
                                        </div>
                                        <div class="category-count d-flex align-items-center gap-1">
                                            <span class="count-badge rounded-pill px-2 py-1"
                                                style="background: #0066cc; color: white; font-size: 0.8rem; font-weight: 500;">
                                                {{ $AllresourceCount }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                @forelse ($resCategory as $cat)
                                    @php
                                        $checkResourceCategoryHasProduct = checkResourceCategoryHasProductfrontend(
                                            $cat->res_category_id,
                                        );
                                        $count = 1;
                                    @endphp
                                    <div class="category-item mb-3">
                                        <div class="res-cat-pill d-flex align-items-center justify-content-between p-2 rounded-3 cursor-pointer"
                                            id="resCat{{ $count }}" data-res-id="{{ $cat->res_category_id }}"
                                            style="background: rgba(0,102,204,0.05); transition: all 0.3s ease; border: 1px solid rgba(0,102,204,0.1);">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="category-icon rounded-3 overflow-hidden"
                                                    style="width: 40px; height: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                    <img src="{{ asset('assets/resource_category_image') }}/{{ $cat->res_category_thumbnail }}"
                                                        class="w-100 h-100" alt="{{ $cat->res_category_name }}"
                                                        style="object-fit: cover;">
                                                </div>
                                                <span class="category-name fw-medium"
                                                    style="color: #2c3e50; font-size: 0.95rem;">{{ $cat->res_category_name }}</span>
                                            </div>
                                            <div class="category-count d-flex align-items-center gap-1">
                                                <span class="count-badge rounded-pill px-2 py-1"
                                                    style="background: #0066cc; color: white; font-size: 0.8rem; font-weight: 500;">
                                                    {{ $checkResourceCategoryHasProduct }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                        </div>

                        <div class="blog-widget tags-widget" data-aos="fade-up" data-aos-duration="2800">
                            <h3 class="title">Disclaimer</h3>
                            <p class="fs-13 text-muted">The downloadable resources on this site are sourced from public
                                repositories and contributions from our community members for general use. While we strive
                                to ensure compliance, any copyrighted material inadvertently included will be promptly
                                removed upon notification. These materials are intended for personal or classroom use only
                                and may not be sold for monetary gain. Downloads will always be FREE for registered users.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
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

                </div>

                <div class="modal-body px-5 pb-0 text-center  ">

                    <div class="mt-4 ">
                        <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                            @csrf

                            <div class=" form-group-edited mb-4">
                                <label class="required ">Enter Email / Phone No</label>
                                <input type="text" id="phNum" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>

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

    <div class="blog-cards">
        <div class="team-area ptb-20">
            <div class="container-block-fluid">
                <div style="text-align: center; margin-bottom: 36px;">
                    <h2
                        style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">
                        Check Autism <span style="color: #0066cc;">shorts</span></h2>
                    <div
                        style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;">
                    </div>
                </div>
                <div class="row">
                    @php

                    @endphp
                    @forelse ($interestedShorts as $item)
                        @php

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
                                                {{ strlen($desc) > 70 ? substr($desc, 0, 69) . '...' : $desc }}</p>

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
@endsection
@section('script')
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        const isAuthenticated = @json(Auth::check());
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#calender", {
                dateFormat: "d-m-Y",
                mode: "range",
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#sortOptions').change(function(e) {
                e.preventDefault();
                var catId = $('#selectedCat').val();
                console.log(catId);
                var selectedValue = $(this).val();
                console.log(selectedValue);

                $.ajax({
                    url: "{{ route('resource_option_filter') }}",
                    type: 'GET',
                    data: {
                        sortOption: selectedValue,
                        CategoryId: catId
                    },
                    success: function(data) {
                        console.log(data);
                        if (data && data.resourceData) {
                            console.log(data.resourceData);
                            $('#res-container').html(data.resourceData);
                        } else {
                            console.error('No resource data found in the response');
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
        document.addEventListener('DOMContentLoaded', function() {
            const pills = document.querySelectorAll('.res-cat-pill');

            pills.forEach(pill => {
                pill.addEventListener('click', function() {
                    pills.forEach(p => {
                        p.classList.remove('active');
                        p.style.background = 'rgba(0,102,204,0.05)';
                    });

                    this.classList.add('active');
                    this.style.background = 'rgba(0,102,204,0.1)';

                    const resId = this.getAttribute('data-res-id');
                    fetchResources(resId);
                });
            });

            function fetchResources(resId, pageUrl = null) {
                console.log("ajax call", resId);
                let url = pageUrl ? pageUrl : '/resource-by-category';
                let method = pageUrl ? 'GET' : 'POST';
                $.ajax({
                    url: url,
                    method: method,
                    data: {
                        res_id: resId,
                        _token: '{{ csrf_token() }}',
                        searchText: $('#searchText').val(),
                        dateRange: $('#dateRange').val()
                    },
                    success: function(data) {
                        if (data && data.resourceData) {
                            console.log(data.resourceData);
                            $('#res-container').html(data.resourceData);
                            $('#res-paginator').html(data.pagination);
                            attachPaginationHandlers(resId);
                            updateSearchForm(resId);
                        } else {
                            console.log("failed data");
                            $('#res-container').html(`<div class="text-center mb-5">
                                <i class="fa-solid fa-magnifying-glass" style="color: #63E6BE;"></i>
                                                                <h5 class="mt-2">No Resources Found</h5>
                                                                <p class="text-muted mb-0">
                                                                    We did not get any
                                                                    Resources for you.</p>
                                                            </div>`);
                            $('#res-paginator').html('');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            function attachPaginationHandlers(resId) {
                document.querySelectorAll('#res-paginator .page-link').forEach(paginationLink => {
                    paginationLink.addEventListener('click', function(e) {
                        e.preventDefault();
                        let pageUrl = this.getAttribute('href');
                        fetchResources(resId, pageUrl);
                    });
                });
            }

            function updateSearchForm(resId) {
                console.log("update function called")
                let searchText = $('#searchText').val();
                let dateRange = $('#calender').val();
                $('#searchForm input[name="searchText"]').val(searchText);
                $('#searchForm input[name="dateRange"]').val(dateRange);
                $('#selectedCat').val(resId);
            }
            attachPaginationHandlers(document.querySelector('.res-cat-pill.active').getAttribute('data-res-id'));
        });
    </script>
    <script>
        function showReactionMenu(element) {
            if (isAuthenticated) {
                console.log("reaction emojis view");
                const menu = element.closest('.cFooter').querySelector('.reaction-menu');
                if (menu) {
                    menu.classList.add('active');
                }
            } else {
                console.log("login before any action");
            }
        }

        function hideReactionMenu(element) {
            const menu = element.closest('.cFooter').querySelector('.reaction-menu');
            if (menu) {
                menu.classList.remove('active');
            }
        }

        function selectReaction(iconClass, likeCatNum, resourceId, element) {
            console.log(likeCatNum);
            console.log(resourceId);
            const button = element.closest('.cFooter').querySelector('.reaction-button');
            if (button) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "{{ route('like_action_resource_post') }}",
                    data: {
                        resourceId: resourceId,
                        likeCatNum: likeCatNum,
                    },
                    processData: true,

                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            console.log(response.status);
                            button.innerHTML =
                                `<i class="green ${iconClass}"></i><span id="countSpan"${resourceId} >(${response.count['resource_like']})</span>`;
                        } else if (response.status == 400) {
                            console.log(response.status);
                            button.innerHTML = `<i class="${iconClass}"></i><span
                            id="countSpan"${resourceId} >(${response.count['resource_like']})</span>`;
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
            $('.notLoggedIn').on('click', function() {
                new Notify({
                    status: 'error',
                    title: 'Login To Download',
                    text: 'Login To Download this Resource',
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
                openLoginModal();
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            ;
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

                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (emailRegex.test(inputVal)) {

                        isValid = true;
                    } else if (/^\d+$/.test(inputVal)) {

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

                        var formdata = new FormData($('#ByNumberSignUpForm')[0]);
                        $.ajax({
                            type: "POST",
                            url: "{{ route('homepage_login_post', ['source' => 'Resources']) }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {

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

                                    setInterval(function() {
                                        window.location.href = window.location.origin +
                                            "/downloadables";
                                    }, 1000);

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
        // Hero Banner Slider functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.banner-slide');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.remove('active');
                });
                slides[index].classList.add('active');
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function startSlideshow() {
                slideInterval = setInterval(nextSlide, 4000); // Change slide every 4 seconds
            }

            // Initialize the slideshow
            if (slides.length > 0) {
                showSlide(0);
                startSlideshow();
            }
        });
    </script>
@endsection

<style>
    .res-cat-pill {
        position: relative;
        overflow: hidden;
    }

    .res-cat-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        background: rgba(0, 102, 204, 0.08) !important;
    }

    .res-cat-pill.active {
        background: rgba(0, 102, 204, 0.1) !important;
        border-color: rgba(0, 102, 204, 0.2) !important;
    }

    .res-cat-pill.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: #0066cc;
        border-radius: 2px;
    }

    .category-icon {
        transition: transform 0.3s ease;
    }

    .res-cat-pill:hover .category-icon {
        transform: scale(1.05);
    }

    .count-badge {
        transition: all 0.3s ease;
    }

    .res-cat-pill:hover .count-badge {
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(0, 102, 204, 0.2);
    }

    @media (max-width: 991.98px) {
        .category-list {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .category-list::-webkit-scrollbar {
            width: 4px;
        }

        .category-list::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 2px;
        }

        .category-list::-webkit-scrollbar-thumb {
            background: rgba(0, 102, 204, 0.2);
            border-radius: 2px;
        }

        .category-list::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 102, 204, 0.3);
        }
    }

    /* Disclaimer Styles */
    .blog-widget.tags-widget .title {
        color: #2c3e50;
        font-size: 1.25rem;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .blog-widget.tags-widget p {
        line-height: 1.6;
        margin-bottom: 0;
    }

    @media (max-width: 991.98px) {
        .blog-widget.tags-widget {
            margin-top: 2rem;
        }
    }

    /* Hero Banner Styles */
    .banner-section {
        position: relative;
        overflow: hidden;
    }

    .banner-slider {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .banner-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        transform: scale(1.05);
    }

    .banner-slide.active {
        opacity: 1;
        transform: scale(1);
    }

    .banner-slide::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(0, 102, 204, 0.6) 0%, rgba(0, 51, 102, 0.7) 100%);
        z-index: 1;
    }

    .banner-content {
        position: absolute;
        top: 50%;
        left: 8%;
        transform: translateY(-50%);
        z-index: 3;
        color: white;
        max-width: 600px;
        opacity: 1;
        transform: translateY(-50%);
    }

    .banner-content h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        font-family: 'Poppins', Arial, sans-serif;
    }

    .banner-content p {
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        line-height: 1.6;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    }

    .banner-search-container {
        position: relative;
        z-index: 4;
    }

    .banner-search-input {
        height: 45px;
        font-size: 16px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .banner-search-btn {
        height: 45px;
        font-size: 16px;
        font-weight: 600;
    }

    /* Mobile responsive styles */
    @media (max-width: 767px) {
        .main-banner {
            height: 300px !important;
        }
        
        .banner-slider {
            height: 300px !important;
        }
        
        .banner-content {
            left: 5%;
            max-width: 90%;
        }
        
        .banner-content h1 {
            font-size: 24px;
        }
        
        .banner-content p {
            font-size: 16px;
        }
        
        .banner-search-form {
            max-width: 100% !important;
        }
        
        .banner-search-input,
        .banner-search-btn {
            padding: 6px 15px !important;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .banner-content h1 {
            font-size: 20px;
        }
        
        .banner-content p {
            font-size: 13px;
        }
        
        .main-banner {
            height: 250px !important;
        }
        
        .banner-slider {
            height: 250px !important;
        }
    }

    /* Tablet responsive styles */
    @media (min-width: 768px) and (max-width: 991px) {
        .banner-content h1 {
            font-size: 28px;
        }
        
        .banner-content p {
            font-size: 15px;
        }
    }
</style>
