@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        .body-tag {
            font-family: 'Karla', sans-serif;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #ffffff;
            padding-bottom: 75px;
        }

        @media (min-width: 768px) {
            .body-tag {
                padding-bottom: 110px;
            }
        }


        .vh-87 {
            height: 87vh;
        }

        .page-title {
            font-size: 80px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        @media (max-width: 767px) {
            .page-title {
                font-size: 35px;
                margin-bottom: 14px;
            }
        }

        .page-description {
            max-width: 465px;
            font-size: 18px;
            margin-bottom: 59px;
        }

        @media (max-width: 767px) {
            .page-description {
                font-size: 14px;
            }
        }

        p {
            font-size: 14px;
            margin-bottom: 21px;
        }

        .footer-social-links .social-link {
            display: inline-block;
            text-align: center;
            line-height: 40px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #ffffff;
            color: #000000;
            margin-right: 16px;
            transition: all 0.3s ease-in-out;
        }

        .footer-social-links .social-link:last-child {
            margin-right: 0;
        }

        .footer-social-links .social-link:hover {
            text-decoration: none;
            background-color: #000000;
            color: #ffffff;
        }

        .navbar-brand {
            margin-right: 0;

            img {
                height: 60px;
            }
        }

        .navbar-dark {
            padding-top: 22px;
            padding-bottom: 22px;

            .navbar-text {
                color: #ffffff;
                opacity: 1;
                padding: 0 20px;
                border-right: 1px solid #ffffff;
                font-size: 18px;
                font-weight: bold;
                text-align: center;

                &:last-child {
                    border-right: 0;
                }
            }

            @media (max-width: 767px) {
                padding-bottom: 0;
            }
        }

        .page-title {
            font-size: 80px;
            font-weight: bold;
            margin-bottom: 6px;

            @media (max-width: 767px) {
                font-size: 35px;
                margin-bottom: 14px;
            }
        }

        .page-description {
            max-width: 465px;
            font-size: 18px;
            margin-bottom: 59px;

            @media (max-width: 767px) {
                font-size: 14px;
            }
        }

        p {
            font-size: 14px;
            margin-bottom: 21px;
        }

        .footer-social-links {
            .social-link {
                display: inline-block;
                text-align: center;
                line-height: 40px;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background-color: #ffffff;
                color: #000000;
                margin-right: 16px;
                transition: all 0.3s ease-in-out;

                &:last-child {
                    margin-right: 0;
                }

                &:hover {
                    text-decoration: none;
                    background-color: #000000;
                    color: #ffffff;
                }
            }
        }
    </style>
    <div class="vh-87 d-flex flex-column body-tag" data-background="{{ asset('assets-frontend/img/bg.jpg') }}">

        {{-- <header>
        <div class="container">
            <nav class="navbar navbar-dark bg-transparenet">
                <a class="navbar-brand" href="{{ route('Index') }}">
                    <img src="{{ asset('assets-frontend/img/uplogobackground.png') }}" alt="logo">
                </a>
                <span>
                <span class="navbar-text ml-auto d-none d-sm-inline-block">
                    (+91) 822004150 </span>
                <span class="navbar-text d-none d-sm-inline-block">support@godsownchild.com</span></span>
            </nav>
        </div>
    </header> --}}
        <main class="my-5">
            <div class="container">
                <h1 class="page-title text-white">Section Going Live on</h1>
                @if (request()->route()->uri == 'coming-soon-page-p')
                {{-- @dd("product page") --}}
                <h2 class="page-title text-white">07.02.2025</h2>
                @else 
                {{-- @dd("event page") --}}
                <h2 class="page-title text-white">14.02.2025</h2>
                @endif
                <p class="page-description text-white">We're building this for you. Check back soon for updates!
                </p>
                <p class="text-white">Stay connected</p>
                <nav class="footer-social-links">
                    <a href="#!" class="social-link"><i class="fa fa-facebook"></i></a>
                    <a href="#!" class="social-link"><i class="fa fa-twitter"></i></a>
                    <a href="#!" class="social-link"><i class="fa fa-linkedin"></i></a>
                    <a href="#!" class="social-link"><i class="fa fa-instagram"></i></a>
                    <a href="#!" class="social-link"><i class="fa fa-youtube-play"></i></a>
                </nav>
            </div>
        </main>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.body-tag').each(function() {
                console.log("found");

                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
@endsection
