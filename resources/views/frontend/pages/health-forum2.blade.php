{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="container-fluid bg-blue ps-0 pe-0 mb-4 ">
        <div class="common-header d-flex justify-content-between ">
            <div class=" d-flex flex-column justify-content-evenly    pt-3 w-63 ">
                <div class="d-flex flex-column justify-content-evenly  gap-2  upper-section ">
                    <h1 class="  text-white mb-0 ">Forums   for Autism Motivation</h1>
                    <p class="fs-6  text-white  mb-3">
                        Get inspired with your daily Autism motivation. </p>

                    <div class="blog-details-right-area   mb-1">
                        <div class="blog-widget mt-0 blog-widget2 search-widget bg-none" data-aos="fade-up"
                            data-aos-duration="800">
                            <form class="search-form  d-flex gap-2 mb-2">
                                <input type="search" class="form-control height-50  border-0"
                                    placeholder="Search by List title">
                                <input type="text" id="calender" class="form-control height-50  border-1p"
                                    placeholder="Select the dates">
                                <button class="submit-btn  top-auto" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                            <p class="text-white fonts-14 mt-2">You searched for </span><span
                                    class="text-main-color w-600 ms-2">lorem</span> <span
                                    class="common-pills4 ms-2">reset</span></p>
                        </div>
                    </div>
                </div>
                <div class="heading-dropdown d-flex  justify-content-between align-items-center w-100  bg-light-blue mt-auto"
                    data-aos="fade-up" data-aos-duration="1200">
                    <div class="left-heading ">
                        <div class="page-info-rank  ">
                            <a href="{{ route('Index') }}" class=" text-decoration-none text-white">Home</a>
                            <a class=" text-decoration-none" href="#">Forums  </a>

                        </div>
                    </div>
                    <div class="right-heading">
                        <div class="form-group ">
                            <select class="d-block bg-transparent text-white border-0 ">
                                <option class="bg-blue" value="latest first ">Filter</option>
                                <option class="bg-blue" value="latest first">oldest First</option>
                                <option class="bg-blue" value="latest first">Latest First</option>
                                <option class="bg-blue" value="latest first">Latest First</option>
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
    <div class="health-forum">
        <div class=" container-fluid ">
            <div class="row health-forum-inner">
                <div class="all-qa col-lg-9 col-xl-9 col-md-8 ps-0 pe-0">
                    @forelse ($health_query as $query)
                        @php
                           
                            $timeComponents = explode(':', $query->qry_time);
                            $hour = $timeComponents[0];
                            $minute = $timeComponents[1];
                            $ampm = substr($timeComponents[2], -2);
                            $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $query->qry_date)->format('d M Y');
                        @endphp
                        <div class="forum-qa mt-0">
                            <div class="row align-items-start ">
                                <div class="col-lg-8">
                                    <div class="question-head d-flex align-items-center justify-content-start">

                                        <div class="qhead">
                                            <a
                                                href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">
                                                <p class="question">{{ $query->qry_title }}</p>
                                            </a>
                                            <div class="question-head d-flex align-items-center justify-content-start">
                                                <div class="question-person ">

                                                    @if ($query->user->profile_image === ' ' || $query->user->profile_image === null)
                                                        <img class=" question-person1 "
                                                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                            alt="">
                                                    @else
                                                        <img class=" question-person1 "
                                                            src="{{ asset('assets/profile_image') }}/{{ $query->user->profile_image }}"
                                                            alt="">
                                                    @endif
                                                </div>
                                                <div class="qhead d-flex align-items-center gap-2">
                                                    <a
                                                        href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">
                                                        <h6 class="m-0 fs-12">{{ $query->user->name }}</h6>
                                                    </a>
                                                    <span class="text-muted question-dot">.</span>
                                                    <p class="q-date fs-12 m-0">
                                                        {{ $dateWithoutTime }}
                                                        {{ $hour }}:{{ $minute }}
                                                        {{ $ampm }}
                                                    </p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 d-flex flex-column align-items-end justify-content-end">
                                    <a
                                        href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">
                                        <div class="q-count me-4">
                                            <p class="fs-12">{{ count($query->answers) }} Answered</p>
                                        </div>
                                    </a>

                                </div>
                            </div>
                            <div class="relevant-ans relevant-ans1 ">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center ">
                                            @if (count($query->answers))
                                                <p class="fs-12 ">Most Recent Answer</p>
                                            @else
                                                <p class="fs-12 ">No Answer Yet</p>
                                            @endif
                                        </div>
                                    </div>



                                </div>
                            </div>
                            <div class="row">
                                @if (count($query->answers))
                                    @php
                                       
                                    @endphp
                                    <div class="q-ans q-ans1  col-12">
                                        <div class="blog-details-left-area forum-blog-details-left-area">
                                            <div class="comments-wrap">
                                                <ul>
                                                    <li>
                                                        <p>{{ $query->answers->last()->ans_desc }}</p>
                                                        <div class="qhead d-flex flex-wrap align-items-center gap-2">
                                                            @if ($query->answers->last()->user->profile_image === ' ' || $query->answers->last()->user->profile_image === null)
                                                                <img class=" answer-person "
                                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                                    alt="">
                                                            @else
                                                                <img class=" answer-person "
                                                                    src="{{ asset('assets/profile_image') }}/{{ $query->answers->last()->user->profile_image }}"
                                                                    alt="">
                                                            @endif

                                                            <a
                                                                href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">
                                                                <h6 class="m-0 fs-12">
                                                                    {{ $query->answers->last()->user->name }}
                                                                </h6>
                                                            </a>
                                                            <p class="text-muted question-dot question-dot2">.</p>

                                                            <div class="like-reply d-flex align-items-center p-0 gap-2">

                                                                <a class="reply text-muted fs-12"
                                                                    href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">
                                                                    Reply</a>
                                                                <span class="text-muted m-0">|</span>

                                                                <div class="like-forum d-flex gap-1 align-items-center">
                                                                    <button type="button"
                                                                        class="btn p-0 fs-12 text-muted answer-modal border-0"
                                                                        data-bs-toggle="modal"
                                                                        onclick="showExampleModal(event,{{ $query->answers->last()->ans_id }})">
                                                                        Helpful
                                                                    </button>
                                                                    @php
                                                                        $source = 'health forum comment';
                                                                        $countData = get_yes_helpfulData_count(
                                                                            $query->answers->last()->ans_id,
                                                                            $source,
                                                                        );
                                                                    @endphp
                                                                    <button type="button "
                                                                        class="btn answer-modal fs-15 text-primary"
                                                                        data-bs-toggle="modal" 
                                                                        onclick="openExampleModelData(event, {{ $query->answers->last()->ans_id }})">
                                                                        <span>{{ $countData }}</span> people found this
                                                                        helpful
                                                                    </button>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="row align-items-center p-0">
                                                            <div class="col-3 p-0">

                                                            </div>
                                                            <div class="col-6"></div>
                                                            <div class="col-3 d-flex justify-content-end p-0">

                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="row">
                                                            <div
                                                                class="col-12 d-flex justify-content-between align-items-center">
                                                                <button type="button" class=" answer-modal">
                                                                    <a
                                                                        href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">Add
                                                                        your
                                                                        Answer</a>
                                                                </button>
                                                                <a class="view-more-ans"
                                                                    href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">View
                                                                    All
                                                                    Answer</a>

                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            <div class="q-line"></div>
                        </div>
                    @empty
                    @endforelse

                </div>
                <div class="col-lg-3 col-xl-3 col-md-4 pe-0" id="response-Hforum-left">
                    <div class="main-slider-area">
                        <div class="blog-details-right-area">
                            <div class="blog-widget recent-post-widget pt-20" data-aos="fade-up"
                                data-aos-duration="1200">
                              
                            </div>
                        </div>
                    </div>
                    <div class="blog-details-right-area">
                        <div class="blog-widget tags-widget" data-aos="fade-up" data-aos-duration="2800">
                           
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <p class="text-center"><span id="yesCount">0</span> people found this helpful</p>

                </div>
            </div>
        </div>
    </div>
    <div class="modal fade bd-example-modal" id="exampleModalCenter" tabindex="-1"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content ps-3 pe-3 pt-3 pb-5">

                <div class="modal-body d-flex fs-3 justify-content-center">
                    Was this Answer helpful?
                </div>
                <form action="#" method="post" id="helpFulForm">
                    @csrf
                    <input type="hidden" name="msg_id" id="msg_id" value="">
                    <div class="helpfulmodal-footer-btn d-flex justify-content-evenly">
                        <button type="button" id="yesBtn" class="btn fs-5 " data-bs-dismiss="modal"> Yes</button>
                        <button type="button" id="noBtn" class="btn fs-5 "> No</button>
                    </div>
                </form>
                <div class="d-flex justify-content-center mt-3">
                    <p class=" fs-6 text-muted"><span id="yesCount">0</span> out of <span id="totalCount">0</span> found
                        this helpful</p>
                </div>
                <div class=" d-flex justify-content-center mt-5">
                    <p class="fs-6"><span class="fs-6">Have more questions? </span><a href="">Submit a request
                        </a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="queryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="d-flex justify-content-end">
                        <i class="fa fa-times" id="firstModelcancel(event)" aria-hidden="true"
                            data-bs-dismiss="modal"></i>
                    </div>
                    <div class="mt-4 text-center">
                        <form action="#" id="healthQuery" method="POST">
                            @csrf
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="recipient-name" class="form-label">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="query_title"
                                    placeholder="Enter the Query Title" name="query_title">
                            </div>
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="message-text" class="form-label">Description <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="query_desc" placeholder="Enter the Query Description" name="query_desc"
                                    rows="4"></textarea>
                            </div>
                            <div class="mb-3" style="
                            text-align: justify;">
                                <label for="message-text" class="form-label">Category </label>
                                <input type="text" class="form-control" id="category" name="query_category"
                                    placeholder="(Optional)">
                            </div>
                            <button type="button" class="btn btn-primary" id="post_query">
                                Post Query</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="justify-content-center">
                    <h3>Login</h3>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mt-4 text-center">
                        <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="required">Phone Number / Email</label>
                                <input type="text" id="phNum" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input type="password" class="form-control password" id="user_password" name="password"
                                    autocomplete="off">
                                <i class="far fa-eye-slash"></i>
                                <div class="invalid-feedback text-start">Password didn't match</div>
                            </div>
                            <button type="submit" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign
                                In </button>
                        </form>
                        <div class="bottom-text text-center mt-3"> Don't have an account? <a
                                href="{{ route('homepage_signup') }}" class="fw-medium text-decoration-underline">Sign
                                Up</a> </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function showReactionMenu(element) {

            console.log("reaction emojis view");
            const menu = element.closest('.like-forum').querySelector('.reaction-menu-forum');
            if (menu) {
                menu.classList.add('active');
            }


        }

        function hideReactionMenu(element) {
            const menu = element.closest('.like-forum').querySelector('.reaction-menu-forum');
            if (menu) {
                menu.classList.remove('active');
            }
        }

        function selectReaction(iconClass, likeCatNum, shortId, element) {
            console.log(likeCatNum);
            console.log(shortId);
            const button = element.closest('.like-forum').querySelector('.reaction-button');
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('#calender', {
                dateFormat: "d-m-Y",
                mode: "range",
            })
        })
    </script>
    <script>
        function openQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.show();
        }

        function closeQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.hide();
        }

        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#post_query').on('click', function(e) {
                console.log("query post phase ");
                e.preventDefault();
                if ($('#query_title').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Title to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_title').focus();
                } else if ($('#query_desc').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Description to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_desc').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#healthQuery')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_health_forum_query') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/health-forum?success=added"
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
                                closeQueryModal();
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            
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
                            url: "{{ route('homepage_login_post', ['source' => 'health_forum']) }}",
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
                                            "/health-forum?source=health_forum";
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
        $(document).ready(function() {
            @if (isset($source))
                var compData = @json($source);
               
            @else
                
            @endif
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Query Added',
                    text: 'Query has been added successfully',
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
            @endif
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
        const isAuthenticated = @json(Auth::check());
    </script>
    <script>
        function showExampleModal(e, id) {
            if (!isAuthenticated) {
                console.log("not logged in yet");
                openLoginModal();
            } else {
                var helpfulModal = new bootstrap.Modal(document.getElementById('exampleModalCenter'), {
                    keyboard: false
                });
                console.log("ajax called");
                $.ajax({
                    type: "GET",
                    url: "{{ route('get_helpful_data_count') }}",
                    data: {
                        id: id,
                        source: 'health forum comment'
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log(response.totalCount);
                       
                        $('#exampleModalCenter #totalCount').text(response.totalCount);
                        $('#exampleModalCenter #yesCount').text(response.yesCount);
                    }
                });
                $('#msg_id').val(id);
                helpfulModal.show();
            }
        }
        $(document).ready(function() {
            $('#yesBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData(document.getElementById('helpFulForm'));
                formData.append('response', 'Yes');
                formData.append('source', 'health forum comment');
                $.ajax({
                    type: "POST",
                    url: "{{ route('helpful_action_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        $(e.target).text('');
                        $(e.target).attr('disabled', false);
                        $(e.target).text('Yes');
                    }
                });
            });

            $('#noBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData(document.getElementById('helpFulForm'));
                formData.append('response', 'No');
                formData.append('source', 'health forum comment');
                $.ajax({
                    type: "POST",
                    url: "{{ route('helpful_action_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        $(e.target).text('');
                        $(e.target).attr('disabled', false);
                        $(e.target).text('No');
                    }
                });
            });
        });
    </script>
    <script>
        function openExampleModelData(e, id) {
            var helpfulModalData = new bootstrap.Modal(document.getElementById('exampleModal'), {
                keyboard: false
            });
            $.ajax({
                    type: "GET",
                    url: "{{ route('get_helpful_data_count') }}",
                    data: {
                        id: id,
                        source : 'health forum comment'
                    },
                    dataType: "json",
                    success: function (response) {
                        console.log(response.totalCount);
                        $('#exampleModal #yesCount').text(response.yesCount);
                    }
                });
            helpfulModalData.show();
        }
    </script>
@endsection --}}

@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .forum-thread-card {
            transition: box-shadow 0.2s;
            background: #fff;
        }

        .forum-thread-card:hover {
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.10);
        }

        .sidebar-card {
            border-radius: 18px;
            box-shadow: 0 4px 24px 0 rgba(0, 102, 204, 0.07);
            background: #fff;
            padding: 2rem 1.5rem 1.5rem 1.5rem;
        }

        .sidebar-link {
            font-size: 1.08rem;
            font-weight: 500;
            transition: color 0.18s;
        }

        .sidebar-link:hover {
            color: #0066cc;
            text-decoration: underline;
        }

        .custom-pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
        }

        @media (max-width: 991.98px) {
            .order-lg-0 {
                order: 0 !important;
            }

            .order-lg-1 {
                order: 1 !important;
            }

            .sidebar-card {
                margin-top: 2rem;
            }
        }
    </style>
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
            <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">Community Forum</h1>
                <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Join the conversation and
                    connect with our community.</div>
            </div>
            <form class="d-flex flex-row align-items-center justify-content-end gap-2 flex-wrap w-auto"
                style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
                <div class="input-group flex-nowrap align-items-center"
                    style="max-width: 280px; min-width: 180px; border-right: 1px solid #eee;">
                    <span class="input-group-text bg-transparent border-0 pe-0"
                        style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i
                            class="fa fa-list-ul"></i></span>
                    <input type="text" class="form-control border-0 bg-transparent text-dark ps-2"
                        placeholder="List Style"
                        style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                </div>
                <div class="input-group flex-nowrap align-items-center"
                    style="max-width: 200px; min-width: 150px; border-right: 1px solid #eee;">
                    <span class="input-group-text bg-transparent border-0 pe-0"
                        style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i
                            class="fa fa-calendar"></i></span>
                    <input type="date" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="Dates"
                        style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                </div>
                <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                    style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
            </form>
        </div>
    </section>

    <div class="container-fluid py-4" style="background: #f8f9fb; min-height: 100vh;">
        <div class="row">
            <main class="col-lg-9 order-1 order-lg-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-0">
                    <h3 class="fw-bold mb-0" style="line-height: 1.3;">All Discussion Topics</h3>
                    <button class="btn btn-primary ms-auto" onclick="openQueryModal()" style="min-width: 180px;">Start New
                        Thread</button>
                </div>
                <div class="row g-4 mt-1">
                    @forelse ($health_query as $query)
                        @php
                            // dd($query);
                        @endphp
                        @php

                            $timeComponents = explode(':', $query->qry_time);
                            $hour = $timeComponents[0];
                            $minute = $timeComponents[1];
                            $ampm = substr($timeComponents[2], -2);
                            $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $query->qry_date)->format('d M Y');
                        @endphp
                        <div class="col-12">
                            <div class="forum-thread-card bg-white rounded-4 shadow-sm p-4 mb-4"
                                style="line-height: 1.8; font-size: 1.08rem;">
                                <div class="d-flex align-items-start mb-2">
                                    @if ($query->user->profile_image === ' ' || $query->user->profile_image === null)
                                        <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                            class="rounded-circle me-3"
                                            style="width: 48px; height: 48px; object-fit: cover;">
                                    @else
                                        <img src="{{ asset('assets/profile_image') }}/{{ $query->user->profile_image }}"
                                            class="rounded-circle me-3"
                                            style="width: 48px; height: 48px; object-fit: cover;">
                                    @endif
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                                            <div>
                                                <div class="fw-semibold" style="font-size: 1.1rem;">{{ $query->user->name }}
                                                </div>
                                                {{-- <div class="small text-muted">2 days ago</div> --}}
                                                <div class="small text-muted"> {{ $dateWithoutTime }}
                                                    {{ $hour }}:{{ $minute }}
                                                    {{ $ampm }}</div>
                                            </div>
                                            @if ($query->qry_category !== '' || $query->qry_category !== null)
                                                <span class="badge bg-primary"
                                                    style="font-size: 0.95rem;">{{ $query->qry_category }}</span>
                                            @endif
                                        </div>
                                        <h5 class="mt-2 mb-1 fw-bold" style="font-size: 1.25rem; line-height: 1.5;">
                                            {{ $query->qry_title }}</h5>
                                        <p class="mb-3" style="line-height: 1.8;">
                                            {{ strlen($query->qry_desc) > 298 ? substr($query->qry_desc, 0, 297) . '...' : $query->qry_desc }}
                                        </p>
                                        <div class="d-flex gap-3 mb-2">
                                            <button class="btn btn-sm btn-outline-success px-3" style="font-size: 1rem;"><i
                                                    class="fa fa-thumbs-up me-1"></i>Helpful (24)</button>
                                            <button class="btn btn-sm btn-outline-danger px-3" style="font-size: 1rem;"><i
                                                    class="fa fa-thumbs-down me-1"></i>Not Helpful (3)</button>
                                        </div>
                                        <div class="d-flex gap-4 align-items-center small text-muted mb-2"
                                            style="font-size: 1rem;">
                                            <span><i class="fa fa-comment me-1"></i>{{ count($query->answers) }}
                                                replies</span>
                                            <span><i class="fa fa-eye me-1"></i>156 views</span>
                                        </div>
                                        <!-- Recent Replies -->
                                        @if (count($query->answers))
                                            <div class="bg-light rounded-3 p-3 mb-2 mt-3">
                                                <div class="fw-semibold mb-2" style="font-size: 1.05rem;">Recent Replies
                                                </div>
                                                @forelse($query->answers->sortByDesc('ans_id')->take(2) as $answer)
                                                    <div class="d-flex align-items-start mb-2">
                                                        @if ($answer->user->profile_image === ' ' || $answer->user->profile_image === null)
                                                            <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                                class="rounded-circle me-2"
                                                                style="width: 32px; height: 32px; object-fit: cover;">
                                                        @else
                                                            <img src="{{ asset('assets/profile_image') }}/{{ $answer->user->profile_image }}"
                                                                class="rounded-circle me-2"
                                                                style="width: 32px; height: 32px; object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <div class="fw-semibold">{{ $answer->user->name }} <span
                                                                    class="small text-muted ms-2">1 day ago</span></div>
                                                            <div class="small">{{ $answer->ans_desc }}</div>
                                                        </div>
                                                    </div>
                                                @empty
                                                @endforelse

                                            </div>
                                        @endif
                                        <div class="d-flex gap-2 mt-2">
                                            <button class="btn btn-outline-primary btn-sm"><a
                                                    href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">Add
                                                    Your Answer</a></button>
                                            @if (count($query->answers))
                                                <button class="btn btn-outline-secondary btn-sm"><a
                                                        href="{{ route('health_forum_details', ['query_id' => Crypt::encryptstring($query->qry_id)]) }}">View
                                                        All Answers</a></button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <h1 class="text-center mb-3">Sorry! No Result Found :(</h1>
                        <p class="text-muted text-center">We're sorry what you are looking for. Please try another way.</p>
                    @endforelse
                </div>
                @if ($health_query->hasPages())
                    <nav class="mt-5 d-flex justify-content-center">
                        <ul class="pagination custom-pagination">

                            {{-- Previous Page Link --}}
                            @if ($health_query->onFirstPage())
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Previous</a>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link"
                                        href="{{ $health_query->previousPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">
                                        Previous
                                    </a>
                                </li>
                            @endif

                            {{-- Page Number Calculation --}}
                            @php
                                $start = $health_query->currentPage() - 2;
                                $end = $health_query->currentPage() + 2;

                                if ($start < 1) {
                                    $start = 1;
                                    $end += 1;
                                }

                                if ($end >= $health_query->lastPage()) {
                                    $end = $health_query->lastPage();
                                }
                            @endphp

                            {{-- First Page with Dots --}}
                            @if ($start > 1)
                                <li class="page-item">
                                    <a class="page-link"
                                        href="{{ $health_query->url(1) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">
                                        1
                                    </a>
                                </li>
                                @if ($health_query->currentPage() > 4)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                            @endif

                            {{-- Dynamic Page Numbers --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $health_query->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link"
                                        href="{{ $health_query->url($i) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">
                                        {{ $i }}
                                    </a>
                                </li>
                            @endfor

                            {{-- Last Page with Dots --}}
                            @if ($end < $health_query->lastPage())
                                @if ($health_query->currentPage() + 3 < $health_query->lastPage())
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link"
                                        href="{{ $health_query->url($health_query->lastPage()) . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">
                                        {{ $health_query->lastPage() }}
                                    </a>
                                </li>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($health_query->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link"
                                        href="{{ $health_query->nextPageUrl() . '&searchText=' . request('searchText') . '&dateRange=' . request('dateRange') }}">
                                        Next
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Next</a>
                                </li>
                            @endif

                        </ul>
                    </nav>
                @endif
            </main>
            <!-- Sidebar (Right) -->
            <aside class="col-lg-3 order-0 order-lg-1 d-flex flex-column align-items-stretch">
                <div class="sidebar-card bg-white rounded-4 shadow p-4 mb-4"
                    style="border-left: 4px solid #0066cc; box-shadow: 0 4px 24px 0 rgba(0,102,204,0.07);">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa fa-list fa-lg text-primary me-2"></i>
                        <h5 class="fw-bold mb-0 text-primary" style="font-size: 1.15rem;">Categories</h5>
                    </div>
                    <ul class="list-unstyled sidebar-list mb-4 ps-1">
                        @forelse ($categories as $item)
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i
                                        class="fa fa-angle-right me-2 text-primary"></i>{{ $item }}</a></li>
                        @empty
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i
                                        class="fa fa-angle-right me-2 text-primary"></i>General Discussion</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i
                                        class="fa fa-angle-right me-2 text-primary"></i>Child Development</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i
                                        class="fa fa-angle-right me-2 text-primary"></i>Parent Support</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i
                                        class="fa fa-angle-right me-2 text-primary"></i>Education</a></li>
                            <li><a href="#" class="text-decoration-none text-dark sidebar-link"><i
                                        class="fa fa-angle-right me-2 text-primary"></i>Therapy</a></li>
                        @endforelse
                    </ul>
                    <div class="d-flex align-items-center mb-3 mt-4">
                        <i class="fa fa-star fa-lg text-warning me-2"></i>
                        <h5 class="fw-bold mb-0 text-primary" style="font-size: 1.15rem;">Top Contributors</h5>
                    </div>
                    <ul class="list-unstyled sidebar-list ps-1">
                        @forelse ($topContributors as $item)
                            <li class="d-flex align-items-center mb-3">
                                @if ($item->user->profile_image === ' ' || $item->user->profile_image === null)
                                <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                    class="rounded-circle me-2 border border-2 border-primary"
                                    style="width: 36px; height: 36px; object-fit: cover;">
                                @else
                                <img src="{{ asset('assets/profile_image') }}/{{ $item->user->profile_image }}"
                                    class="rounded-circle me-2 border border-2 border-primary"
                                    style="width: 36px; height: 36px; object-fit: cover;">
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $item->user->name }}</div>
                                    <div class="small text-muted">{{ $item->total_queries }} posts</div>
                                </div>
                            </li>
                        @empty
                            <li class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=60&auto=format&fit=crop&q=60"
                                    class="rounded-circle me-2 border border-2 border-primary"
                                    style="width: 36px; height: 36px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold">Dr. Sarah Johnson</div>
                                    <div class="small text-muted">156 posts</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60&auto=format&fit=crop&q=60"
                                    class="rounded-circle me-2 border border-2 border-primary"
                                    style="width: 36px; height: 36px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold">Dr. Emily Chen</div>
                                    <div class="small text-muted">142 posts</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=60&auto=format&fit=crop&q=60"
                                    class="rounded-circle me-2 border border-2 border-primary"
                                    style="width: 36px; height: 36px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold">Dr. Michael Brown</div>
                                    <div class="small text-muted">128 posts</div>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </div>












    {{-- all modals start --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <p class="text-center"><span id="yesCount">0</span> people found this helpful</p>

                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="queryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="d-flex justify-content-end">
                        <i class="fa fa-times" id="firstModelcancel(event)" aria-hidden="true"
                            data-bs-dismiss="modal"></i>
                    </div>
                    <div class="mt-4 text-center">
                        <form action="#" id="healthQuery" method="POST">
                            @csrf
                            <div class="mb-3" style="
                        text-align: justify;">
                                <label for="recipient-name" class="form-label">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="query_title"
                                    placeholder="Enter the Query Title" name="query_title">
                            </div>
                            <div class="mb-3" style="
                        text-align: justify;">
                                <label for="message-text" class="form-label">Description <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="query_desc" placeholder="Enter the Query Description" name="query_desc"
                                    rows="4"></textarea>
                            </div>
                            <div class="mb-3" style="
                        text-align: justify;">
                                <label for="message-text" class="form-label">Category </label>
                                <input type="text" class="form-control" id="category" name="query_category"
                                    placeholder="(Optional)">
                            </div>
                            <button type="button" class="btn btn-primary" id="post_query">
                                Post Query</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="justify-content-center">
                    <h3>Login</h3>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mt-4 text-center">
                        <form action="#" method="POST" class="register-form" id="ByNumberSignUpForm">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="required">Phone Number / Email</label>
                                <input type="text" id="phNum" name="ph_number" class="form-control">
                                <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="required">Password</label>
                                <input type="password" class="form-control password" id="user_password" name="password"
                                    autocomplete="off">
                                <i class="far fa-eye-slash"></i>
                                <div class="invalid-feedback text-start">Password didn't match</div>
                            </div>
                            <button type="submit" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign
                                In </button>
                        </form>
                        <div class="bottom-text text-center mt-3"> Don't have an account? <a
                                href="{{ route('homepage_signup') }}" class="fw-medium text-decoration-underline">Sign
                                Up</a> </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- all modals end --}}
@endsection
@section('script')
    <script>
        const isAuthenticated = @json(Auth::check());
    </script>
    <script>
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Query Added',
                    text: 'Query has been added successfully',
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
            @endif
        });
    </script>
    <script>
        function openQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.show();
        }

        function closeQueryModal() {
            var queryModal = new bootstrap.Modal(document.getElementById('queryModal'), {
                keyboard: false
            });
            queryModal.hide();
        }

        function openLoginModal() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                keyboard: false
            });
            $('#phNum').focus();
            loginModal.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#post_query').on('click', function(e) {
                console.log("query post phase ");
                e.preventDefault();
                if ($('#query_title').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Title to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_title').focus();
                } else if ($('#query_desc').val().trim() == "") {
                    Snackbar.show({
                        text: "Enter the Description to continue",
                        pos: 'bottom-center'
                    });
                    $('#query_desc').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#healthQuery')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_health_forum_query') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/health-forum-list?success=added"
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
                                closeQueryModal();
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        function showExampleModal(e, id) {
            if (!isAuthenticated) {
                console.log("not logged in yet");
                openLoginModal();
            } else {
                var helpfulModal = new bootstrap.Modal(document.getElementById('exampleModalCenter'), {
                    keyboard: false
                });
                console.log("ajax called");
                $.ajax({
                    type: "GET",
                    url: "{{ route('get_helpful_data_count') }}",
                    data: {
                        id: id,
                        source: 'health forum comment'
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log(response.totalCount);

                        $('#exampleModalCenter #totalCount').text(response.totalCount);
                        $('#exampleModalCenter #yesCount').text(response.yesCount);
                    }
                });
                $('#msg_id').val(id);
                helpfulModal.show();
            }
        }
        $(document).ready(function() {
            $('#yesBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData(document.getElementById('helpFulForm'));
                formData.append('response', 'Yes');
                formData.append('source', 'health forum comment');
                $.ajax({
                    type: "POST",
                    url: "{{ route('helpful_action_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {

                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        $(e.target).text('');
                        $(e.target).attr('disabled', false);
                        $(e.target).text('Yes');
                    }
                });
            });

            $('#noBtn').on('click', function(e) {
                e.preventDefault();
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                var formData = new FormData(document.getElementById('helpFulForm'));
                formData.append('response', 'No');
                formData.append('source', 'health forum comment');
                $.ajax({
                    type: "POST",
                    url: "{{ route('helpful_action_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {

                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        $(e.target).text('');
                        $(e.target).attr('disabled', false);
                        $(e.target).text('No');
                    }
                });
            });
        });
    </script>
    <script>
        function openExampleModelData(e, id) {
            var helpfulModalData = new bootstrap.Modal(document.getElementById('exampleModal'), {
                keyboard: false
            });
            $.ajax({
                type: "GET",
                url: "{{ route('get_helpful_data_count') }}",
                data: {
                    id: id,
                    source: 'health forum comment'
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.totalCount);
                    $('#exampleModal #yesCount').text(response.yesCount);
                }
            });
            helpfulModalData.show();
        }
    </script>
@endsection
