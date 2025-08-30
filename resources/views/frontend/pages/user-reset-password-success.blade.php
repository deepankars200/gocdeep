@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="align-items-center d-flex justify-content-center text-center vh-100 bg-grey">
     
        <div class="container m-auto py-5">
            <div class="row justify-content-center">
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="p-4 p-sm-5 rounded-4 shadow bg-white">
                        <!-- Start Illustration Image --><img src="{{ asset('assets-frontend/img/illustration/forgot-password.svg')}}"
                            alt="" class="img-fluid mb-4 w-75">
                        <!-- /.End Illustration Image -->
                        <!-- Start Header Text -->
                        <div class="text-center mb-4">
                            <h3 class="fw-semibold">Password <span
                                    class="underline position-relative text-primary">Reset</span>
                            </h3>
                            <p class="text-muted text-center mb-0">Fill with your mail to receive instructions on how to
                                reset your password.</p>
                        </div>
                        <!-- /.End Header Text -->
                        <form class="register-form">
                            <!-- Start Form Group -->
                            <h3>success </h3>
                            <!-- /.End Form Group -->
                            <!-- Start Button -->
                            <button type="submit" class="btn btn-primary btn-lg mb-2 w-100">Success</button>
                            <!-- /.End Button -->
                        </form>
                        <!-- Start Bottom Text -->
                        <div class="bottom-text text-center mt-3"> Remember your password? <a href="{{ route('homepage_login')}}"
                                class="fw-medium text-decoration-underline">Log in</a> </div>
                        <!-- /.End Bottom Text -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.include.small-footer')
@endsection
