@extends('frontend.layout.master_layout2')
@section('main-content')
<!-- Modern Signup Page (Design Only) -->
<style>
    .signup-hero-section {
        background: #f8f9fa;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }
    .signup-hero-inner {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 32px 0 rgba(1,111,169,0.10);
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        max-width: 1100px;
        min-height: 600px;
        margin: 0;
        overflow: hidden;
        align-self: center;
    }
    .signup-hero-left {
        background: #eaf6fb;
        flex: 0 0 450px;
        max-width: 450px;
        min-height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem 1rem;
    }
    .signup-hero-left img {
        width: 400px;
        height: 400px;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }
    .signup-hero-right {
        flex: 1 1 0%;
        min-width: 300px;
        padding: 2rem 2rem 2rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        max-width: 450px;
    }
    .signup-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #234;
        margin-bottom: 0.5rem;
        text-align: center;
    }
    .signup-subtitle {
        font-size: 1rem;
        color: #555;
        margin-bottom: 0.7rem;
        text-align: center;
    }
    .signup-social-row {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.7rem;
    }
    .signup-social-btn {
        flex: 1 1 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #f7fafc;
        border-radius: 8px;
        padding: 0.5rem 0.5rem;
        font-weight: 600;
        color: #234;
        border: 1px solid #e3e8ee;
        transition: background 0.2s, color 0.2s;
        cursor: pointer;
        text-decoration: none;
        justify-content: center;
        font-size: 0.98rem;
    }
    .signup-social-btn:hover {
        background: #016fa9;
        color: #fff;
    }
    .signup-or {
        display: flex;
        align-items: center;
        margin: 5px 0 10px;
    }
    .signup-or hr {
        flex: 1;
        border: none;
        border-top: 1px solid #e3e8ee;
        margin: 0 0.7rem;
    }
    .signup-or span {
        font-weight: 600;
        color: #888;
        font-size: 1rem;
    }
    .signup-form .form-control {
        border-radius: 7px;
        font-size: 1.02rem;
        padding: 0.5rem 0.7rem;
        margin-bottom: 0.7rem;
        height: 35px;
    }
    .signup-form .form-check-label {
        font-size: 0.95rem;
        color: #555;
    }
    .signup-form .btn {
        border-radius: 7px;
        font-size: 1rem;
        font-weight: 600;
        padding: 0.5rem 0;
        margin-top: 0.3rem;
        text-align: center;
    }
    .signup-bottom-text {
        text-align: center;
        margin-top: 1rem;
        color: #888;
        font-size: 0.95rem;
    }
    .signup-bottom-text a {
        color: #016fa9;
        text-decoration: underline;
        font-weight: 600;
    }
    @media (max-width: 991px) {
        .signup-hero-section {
            padding: 1rem 0.5rem;
        }
        
        .signup-hero-inner { 
            flex-direction: column; 
            max-width: 98vw; 
            min-height: auto; 
        }
        .signup-hero-left,
        .signup-hero-left img { 
            display: none !important;
        }
        .signup-hero-right { 
            padding: 2rem 1.5rem; 
            max-width: 100%; 
        }
    }
</style>
<div class="signup-hero-section">
    <div class="signup-hero-inner">
        <div class="signup-hero-left d-flex align-items-center justify-content-center">
            <img src="{{ asset('assets/images/signup.png') }}" alt="Signup" />
        </div>
        <div class="signup-hero-right">
            <div class="signup-title">Sign up into your <span class="style-line">account!</span></div>
            <div class="signup-subtitle">Create your account, no credit card required</div>
            <div class="signup-social-row">
                <a href="{{ route('linkedin_auth') }}" class="signup-social-btn"><i class="fa fa-linkedin text-main-color fs-5"></i> LinkedIn</a>
                <a href="{{ route('google_auth') }}" class="signup-social-btn"><i class="fa fa-google fs-5"></i> Google</a>
            </div>
            <div class="signup-or"><hr><span>Or</span><hr></div>
            <form action="{{ route('homepage_login_post') }}" method="POST" class="signup-form register-form" id="ByNumberSignUpForm">
                @csrf
                <div class="form-group-edited mb-4">
                    <input type="text" id="phNum" name="ph_number" placeholder="Enter Email / Phone No" value="<?= isset($inputData) ? $inputData : '' ?>" class="form-control">
                    <div class="invalid-feedback text-start">Enter your valid email / phone</div>
                </div>
                <div class="form-check mb-4">
                    <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_SITE_KEY') }}"></div>
                </div>
                <div class="form-check mb-4 text-start">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <label class="form-check-label" for="flexCheckDefault"> By signing up, you agree to the <a href="{{ route('homepage_termconditions') }}" target="_blank">terms of service</a></label>
                </div>
                <button type="submit" id="submitSignupForm" class="btn btn-primary btn-lg w-100">Sign Up</button>
            </form>
            <div class="signup-bottom-text">Already have an account? <a href="{{ route('homepage_login') }}" class="fw-medium text-decoration-underline">Sign In</a></div>
        </div>
    </div>
</div>
@endsection
