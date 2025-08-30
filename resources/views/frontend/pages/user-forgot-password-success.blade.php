@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="forget-password bg-light">
        <div class="container">
            <div class="row justify-content-center align=items-center">
                <div class="col-lg-5 col-md-9 col-sm-12">
                    <div class="password-reset-content p-5 bg-white">
                        <img src="{{ asset('assets-frontend/img/mailSuccess.png') }}" alt=""
                            class="img-fluid align-center ps-5  w-75">
                        <h3 class="text-center">Reset Link <span class="style-line">Sent</span></h3>
                        <p class="mt-3 mb-4 text-center text-muted ">A password reset email has been sent. please check your
                            inbox and follow the instructions to reset your password!</p>

                        <button type="button" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Go To Home</button>
                        <div class="bottom-text text-center my-3 text-muted"> Remember your password?
                            <a href="{{ route('homepage_login') }}" class="fw-medium text-decoration-underline">Log in</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <a href="{{ route('user_reset_password') }}" id="mail-link">
        <h2>Mail link</h2>
    </a> --}}
@endsection
@section('script')
    <script>
        const params = new URLSearchParams(window.location.search);
        const resetUrl = params.get('reset_url');
        if (resetUrl) {
            const mailLink = document.querySelector('a#mail-link');
            mailLink.href = resetUrl;
        }
        $(document).ready(function() {
            @if (request()->success == 'success')
                new Notify({
                    status: 'success',
                    title: 'Successful',
                    text: 'A password reset email has been sent!',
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
            $('#submitLoginForm').on('click', function() {
                // console.log(window.location.origin);
                window.location.href = window.location.origin;
            })
        });
    </script>
@endsection
