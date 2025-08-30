@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="align-items-center d-flex justify-content-center text-center vh-100">
      
        <div class="container m-auto py-5">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-lg-10">
                    <div class="align-items-center g-4 row">
                        <div class="col-lg-6 col-xl-5">
                            <!-- Start Header Text -->
                            <div class="text-center mb-4">
                                <h3 class="fw-semibold">Sign up Your <span
                                        class="underline position-relative text-primary">Account!</span></h3>
                                <p class="text-muted text-center mb-0">Start your 15-day trial, no credit card required</p>
                            </div>
                            <!-- /.End Header Text -->

                            <!-- /.End Social Button Wrapper -->
                            <!-- Start Text -->
                            <p>We won't post anything without your permission and your personal details are kept private</p>
                            <!-- /.End Text -->
                            <!-- Start Divider -->

                            <!-- /.End Divider -->
                            <form action="{{ route('homepage_login_post') }}" method="POST" class="register-form"
                                id="ByNumberSignUpForm">
                                @csrf
                                <!-- Start Form Group -->
                                <div class="form-group mb-4">
                                    <label class="required">Phone Number / Email</label>
                                    <input type="text" id="phNum" name="ph_number" class="form-control">
                                </div>
                                <!-- /.End Form Group -->
                                <!-- Start Button -->
                                <button type="button" id="submitLoginForm" class="btn btn-primary btn-lg w-100">Sign
                                    Up</button>
                                <!-- End Button -->
                            </form>

                        </div>
                        <div class="col-lg-6 col-xl-7 order-lg-first pe-xl-5">
                            <!-- Start Illustration Image --><img src="assets/img/illustration/login.svg" alt=""
                                class="img-fluid" style="animation: slideIn 3s ease-in-out infinite;">
                            <!-- /.End Illustration Image -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        // $(document).ready(function() {
        //     $('#submitLoginForm').click(function(e) {
        //         e.preventDefault();
        //         if ($('#phNum').val() == "") {
        //             Snackbar.show({
        //                 text: 'Please Enter Phone Number To Continue',
        //                 pos: 'bottom-center'
        //             });
        //             $('#phNum').focus();
        //         }else{
        //             console.log("going to submit the form phase");
        //             $('#ByNumberSignUpForm').submit();
        //         }

        //     });
        // });
        $(document).ready(function() {
            $('#submitLoginForm').click(function(e) {
                e.preventDefault();
                var inputVal = $('#phNum').val();
                var isValid = false;

                if (inputVal === "") {
                    Snackbar.show({
                        text: 'Please Enter Phone Number or Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#phNum').focus();
                } else {
                    if (/^\d+$/.test(inputVal)) {
                        if (inputVal.length === 10) {
                            isValid = true;
                        } else {
                            Snackbar.show({
                                text: 'Please Enter a Valid 10-digit Phone Number',
                                pos: 'bottom-center'
                            });
                            $('#phNum').focus();
                        }
                    } else {
                        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (emailRegex.test(inputVal)) {
                            isValid = true;
                        } else {
                            Snackbar.show({
                                text: 'Please Enter a Valid Email Address',
                                pos: 'bottom-center'
                            });
                            $('#phNum').focus();
                        }
                    }

                    if (isValid) {
                        $(e.target).text("");
                        $(e.target).attr('disabled', true);
                        $(e.target).append(
                            '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                        );
                        console.log("going to submit the form phase");
                        $('#ByNumberSignUpForm').submit();
                    }
                }
            });
        });
    </script>
    </script>
@endsection
