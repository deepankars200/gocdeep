@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="forget-password bg-light">
        <div class="container">
            <div class="row justify-content-center align=items-center">
                <div class="col-lg-5 col-md-9 col-sm-12">
                    <div class="password-reset-content p-5 bg-white mb-4">
                        <img src="{{ asset('assets-frontend/img/illustration/two-factor-authentication.svg') }}"
                            class="img-fluid mb-4 w-75" alt="">
                        <h3 class="text-center">Two Factor <span class="style-line">Authentication</span></h3>
                        <p class="mt-3 mb-2 text-center text-muted ">We have to send a code to</p>
                        <p class="mt-1 mb-4 text-center ">{{ $via }}</p>
                        <p class="mt-3 mb-2 text-muted ">Enter the code we have sent you:</p>
                        <form action="#" method="post">
                            <input type="hidden" name="rCode" id="srCode">
                            <input type="hidden" name="ph_num" id="ph_num" value="{{ $via }}">
                            <div class="d-flex justify-content-between gap-2 gap-sm-3 mb-2">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                            </div>
                            <div class="invalid-feedback text-start none">Otp didn't match</div>
                            <div class="d-sm-flex justify-content-between small mb-4">
                                <span>Don't get a code?</span>
                                <a class="btn btn-sm btn-link p-0 text-decoration-none mb-0" id="resendRandomCode" style="display:none;">Click to
                                    resend</a>
                                <span id="countdownText">Wait for <span id="timer">59</span> sec
                                    to
                                    resend OTP</span>
                            </div>
                            <button type="submit" id="verifyBtn" class="btn btn-primary btn-lg w-100">Verify and
                                process</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.code-input');

            inputs.forEach((input, index) => {
                input.addEventListener('input', function() {
                    if (input.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === "Backspace" && input.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });
        });
    </script>
    <script>
        $('.code-input').first().focus();
        $(document).ready(function() {
            startTimer(59);
        });
    </script>
    <script>
        function startTimer(duration) {
            let phone_number = $('#ph_num').val();
            var timeLeft = duration;
            var timerInterval = setInterval(function() {
                if (timeLeft > 0) {
                    if (timeLeft == 2) {
                        $.ajax({
                            type: "POST",
                            url: "{{ route('update_user_otp_status') }}",
                            data: {
                                _token: '{{ csrf_token() }}',
                                phoneNum: phone_number,
                            },
                            success: function(response) {
                                $('#timer').text(timeLeft);
                                timeLeft--;
                            }
                        });
                    } else {
                        $('#timer').text(timeLeft);
                        timeLeft--;
                    }
                    // $('#timer').text(timeLeft);
                    // timeLeft--;
                } else {
                    clearInterval(timerInterval);
                    $('#resendRandomCode').show();
                    $('#countdownText').hide();
                    $('#countdownText #timer').text('');
                }
            }, 1000);
        }
    </script>
    <script>
        $('#resendRandomCode').click(function() {
            let phone_number = $('#ph_num').val();
            $('#resendRandomCode').hide();
            $('#countdownText').show();
            $.ajax({
                url: "{{ route('resend_user_otp') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    number: phone_number
                },
                success: function(response) {
                    if (response.status == 503) {
                        Snackbar.show({
                            text: 'Wait until timer complete',
                            pos: 'top-right',
                            duration: 8000,
                        });
                    } else {
                        // console.log(response);
                        $('.code-input').val('');
                        $('.code-input').first().focus();
                        // Snackbar.show({
                        //     text: 'Your New OTP is ' + response.otp,
                        //     pos: 'top-right',
                        //     duration: 8000,
                        // });
                    }
                    $('#timer').text('59');
                    startTimer(59);
                },
                error: function() {
                    Snackbar.show({
                        text: 'Try Again',
                        pos: 'top-right',
                        duration: 8000,
                    });
                    $('#resendRandomCode').show();
                    $('#countdownText').hide();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // console.log("running");

            @if (isset($otpCode) && $otpCode)
                var otp = @json($otpCode);
                // console.log('OTP:', otp);
                // Snackbar.show({
                //     text: 'Your OTP is ' + otp,
                //     pos: 'top-right',
                //     duration: 10000,
                // });
            @endif

            @if (isset($msg) && $msg)
                var msg = @json($msg);
                // console.log('Message:', msg);
                Snackbar.show({
                    text: msg,
                    pos: 'top-right',
                    duration: 10000,
                });
            @endif
        });
    </script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#verifyBtn').on('click', function(e) {
            e.preventDefault();
            let enteredCode = '';
            var fpotp = @json(isset($otpCode));
            var phone_number = @json($via);
            let allFilled = true;
            // console.log(phone_number);
            // $('.code-input').each(function() {
            //     if ($(this).val() === '') {
            //         allFilled = false;
            //     }
            //     enteredCode += $(this).val();
            // });
            $('.code-input').each(function() {
                if ($(this).val() === '') {
                    allFilled = false;
                }
                enteredCode += $(this).val();
            });
            if (!allFilled) {
                Snackbar.show({
                    text: 'All fields must be filled.',
                    pos: 'bottom-center',
                    duration: 3000,
                });
                $('.code-input').each(function() {
                    $(this).addClass('is-Invalid');
                });
                $('.invalid-feedback').text("");
                $('.invalid-feedback').text("All fields must be filled");
                $('.invalid-feedback').removeClass('none');
                $('.invalid-feedback').addClass('show');
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                $.ajax({
                    type: "post",
                    url: "{{ route('forgot_otp_verification') }}",
                    data: {
                        phone_no: phone_number,
                        enterCode: enteredCode,
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            new Notify({
                                status: 'success',
                                title: "OTP Matched",
                                text: 'OTP matched successfully',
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
                                // window.location.href = window.location.origin +
                                //     "/user-reset-password"
                                var successUrl = response.url;
                                window.location.href = successUrl;
                            }, 3000);
                        } else if (response.status == 400) {
                            $('.code-input').each(function() {
                                $(this).addClass('is-Invalid');
                            });
                            $('.code-input').val('');
                            $('.code-input').first().focus();
                            $('.invalid-feedback').removeClass('none');
                            $('.invalid-feedback').addClass('show');
                            $(e.target).attr('disabled', false);
                            $(e.target).text('');
                            $(e.target).text('Verify and Process');
                            new Notify({
                                status: 'error',
                                title: "OTP didn't match",
                                text: 'Please Enter Valid Input Data',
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
                        }
                    }
                });
            }
        });
    </script>
@endsection





















































{{-- @extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .is-Invalid {
            border-color: #dc3545;
            background-image: '';
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
    </style>
    <div class="align-items-center d-flex justify-content-center text-center vh-100 bg-grey">
        @php
            // dd($otpCode);
            // dd($msg);
        @endphp
        <div class="container m-auto py-5">
            <div class="row justify-content-center">
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="p-4 p-sm-5 rounded-4 shadow bg-white">
                        <!-- Start Illustration Image --><img
                            src="{{ asset('assets-frontend/img/illustration/two-factor-authentication.svg') }}"
                            class="img-fluid mb-4 w-75" alt="">
                        <!-- /.End Illustration Image -->
                        <!-- Start Header Text -->
                        <div class="text-center mb-4">
                            <h3 class="fw-semibold">Two factor <span
                                    class="underline position-relative text-primary">authentication</span></h3>
                            <p class="text-muted text-center mb-0">We have to send a code to <span
                                    class="fw-medium text-dark">{{ $via }}</span></p>
                        </div>
                        <!-- /.End Header Text -->
                        <p class="mb-2 text-start">Enter the code we have sent you:</p>
                        <!-- Start Input -->
                        <form action="#" method="post">
                            <input type="hidden" name="rCode" id="srCode">
                            <input type="hidden" name="ph_num" id="ph_num" value="{{ $via }}">
                            <div class="d-flex justify-content-between gap-1 gap-sm-3 mb-2">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                                <input type="text" maxlength="1" class="form-control text-center code-input">
                            </div>
                            <div class="invalid-feedback text-start none">Otp didn't match</div>
                            <!-- /.End Input -->
                            <div class="d-sm-flex justify-content-between small mb-4">
                                <span>Don't get a code?</span>
                                <a class="btn btn-sm btn-link p-0 text-decoration-none mb-0" id="resendRandomCode"
                                    style="display:none;">Click to
                                    resend</a>
                                <span id="countdownText">Wait for <span id="timer">59</span> sec
                                    to
                                    resend OTP</span>
                            </div>
                            <!-- Start Button -->
                            <button type="submit" id="verifyBtn" class="btn btn-primary btn-lg w-100">Verify and
                                Process</button>
                            <!-- /.End Button -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.include.small-footer')
@endsection --}}
{{-- @section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.code-input');

            inputs.forEach((input, index) => {
                input.addEventListener('input', function() {
                    if (input.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === "Backspace" && input.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });
        });
    </script>
    <script>
        $('.code-input').first().focus();
        $(document).ready(function() {
            startTimer(59);
        });
    </script>
    <script>
        function startTimer(duration) {
            let phone_number = $('#ph_num').val();
            var timeLeft = duration;
            var timerInterval = setInterval(function() {
                if (timeLeft > 0) {
                    if (timeLeft == 2) {
                        $.ajax({
                            type: "POST",
                            url: "{{ route('update_temp_otp_status') }}",
                            data: {
                                _token: '{{ csrf_token() }}',
                                phoneNum: phone_number,
                            },
                            success: function(response) {
                                $('#timer').text(timeLeft);
                                timeLeft--;
                            }
                        });
                    } else {
                        $('#timer').text(timeLeft);
                        timeLeft--;
                    }
                    // $('#timer').text(timeLeft);
                    // timeLeft--;
                } else {
                    clearInterval(timerInterval);
                    $('#resendRandomCode').show();
                    $('#countdownText').hide();
                    $('#countdownText #timer').text('');
                }
            }, 1000);
        }
    </script>
    <script>
        $('#resendRandomCode').click(function() {
            let phone_number = $('#ph_num').val();
            $('#resendRandomCode').hide();
            $('#countdownText').show();
            $.ajax({
                url: "{{ route('resend_otp') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    number: phone_number
                },
                success: function(response) {
                    if (response.status == 503) {
                        Snackbar.show({
                            text: 'Wait until timer complete',
                            pos: 'top-right',
                            duration: 8000,
                        });
                    }else{
                        console.log(response);
                        $('.code-input').val('');
                        $('.code-input').first().focus();
                        Snackbar.show({
                            text: 'Your New OTP is ' + response.otp,
                            pos: 'top-right',
                            duration: 8000,
                        });
                    }
                    $('#timer').text('59');
                    startTimer(59);
                },
                error: function() {
                    Snackbar.show({
                        text: 'Try Again',
                        pos: 'top-right',
                        duration: 8000,
                    });
                    $('#resendRandomCode').show();
                    $('#countdownText').hide();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // console.log("running");

            @if (isset($otpCode) && $otpCode)
                var otp = @json($otpCode);
                // console.log('OTP:', otp);
                Snackbar.show({
                    text: 'Your OTP is ' + otp,
                    pos: 'top-right',
                    duration: 10000,
                });
            @endif

            @if (isset($msg) && $msg)
                var msg = @json($msg);
                // console.log('Message:', msg);
                Snackbar.show({
                    text: msg,
                    pos: 'top-right',
                    duration: 10000,
                });
            @endif
        });
    </script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#verifyBtn').on('click', function(e) {
            e.preventDefault();
            let enteredCode = '';
            var fpotp = @json(isset($otpCode));
            var phone_number = @json($via);
            let allFilled = true;
            // console.log(phone_number);
            // $('.code-input').each(function() {
            //     if ($(this).val() === '') {
            //         allFilled = false;
            //     }
            //     enteredCode += $(this).val();
            // });
            $('.code-input').each(function() {
                if ($(this).val() === '') {
                    allFilled = false;
                }
                enteredCode += $(this).val();
            });
            if (!allFilled) {
                Snackbar.show({
                    text: 'All fields must be filled.',
                    pos: 'bottom-center',
                    duration: 3000,
                });
                $('.code-input').each(function() {
                    $(this).addClass('is-Invalid');
                });
                $('.invalid-feedback').text("");
                $('.invalid-feedback').text("All fields must be filled");
                $('.invalid-feedback').removeClass('none');
                $('.invalid-feedback').addClass('show');
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                $.ajax({
                    type: "post",
                    url: "{{ route('forgot_otp_verification') }}",
                    data: {
                        phone_no: phone_number,
                        enterCode: enteredCode,
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            new Notify({
                                status: 'success',
                                title: "OTP Matched",
                                text: 'OTP matched successfully',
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
                                // window.location.href = window.location.origin +
                                //     "/user-reset-password"
                                var successUrl = response.url;
                                window.location.href = successUrl;
                            }, 3000);
                        } else if (response.status == 400) {
                            $('.code-input').each(function() {
                                $(this).addClass('is-Invalid');
                            });
                            $('.code-input').val('');
                            $('.code-input').first().focus();
                            $('.invalid-feedback').removeClass('none');
                            $('.invalid-feedback').addClass('show');
                            $(e.target).attr('disabled', false);
                            $(e.target).text('');
                            $(e.target).text('Verify and Process');
                            new Notify({
                                status: 'error',
                                title: "OTP didn't match",
                                text: 'Please Enter Valid Input Data',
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
                        }
                    }
                });
            }
        });
    </script>
@endsection --}}
