@extends('frontend.layout.master_layout2')
@section('main-content')
<!-- Modern Hero Banner Section -->
<section class="hero-banner" style="position: relative; background: #0066cc; min-height: 35vh; overflow: hidden;">
    <!-- Animated Background Elements -->
    <div class="hero-bg-elements">
        <div class="floating-circle circle-1"></div>
        <div class="floating-circle circle-2"></div>
        <div class="floating-circle circle-3"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="fw-bold text-white mb-3" style="font-size: 30px;">Meet Our Contributors</h1>
                    <p class="text-white-50 mb-4">Discover the passionate experts and advocates who contribute their knowledge and insights to support the autism community.</p>
                </div>
            </div>
        </div>
    </div>
</section>
    <div class="team-area ptb-20">
        <div class="container-block-fluid">
            <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                <h2>Our Expert Team</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt dolore magna
                    aliqua. Quis ipsum suspendisse ultrices gravida.</p>
            </div>
            <div class="row">
                @php
                  use Carbon\Carbon; 
                @endphp
                @forelse ($all_author as $author)
                    @php
                        // dd($author);
                        
                        $auth_id = $author->author_id;
                        $auth_name = get_Author_name($auth_id);
                        $image = get_Author_image($auth_id);
                        // dd($image['profile_image']);
                        $auth_details = author_details($auth_id);
                        $details = getUserName($auth_id);
                        // dd($details);
                    @endphp
                    <div class="full-col col-lg-4 col-md-6 p-3 cursor-pointer" onclick="redirectToPage('{{ route('single_author', ['aid' => Crypt::encryptString($auth_id)]) }}')">

                        <div class="author-card-d  {{ ($details->module_id === 1)? 'abg-red': (($details->designation ==='Customer')? 'abg-black' : 'abg-blue') }}">
                            <div class=" author-card-inner">
                                <div class="author-card-content d-flex flex-column gap-3 ">
                                    <div class="">
                                        <h2 class="w-600 text-black">{{ $auth_name }}</h2>
                                        <h4 class="fw-400 text-black">{{ $details->designation }}</h4>
                                    </div>
                                    <div class="author-profile-type d-flex flex-wrap">
                                        <span>General Consumer</span>
                                        <span>Professional</span>
                                        <span>Parents</span>
                                    </div>
                                    <div class=" bg-white author-footer-member">
                                        <p class="ms-4 w-600 text-black">Member Since : <span
                                                class="fw-500">{{ Carbon::parse($details->created_at)->format('d M, Y') }}</span></p>
                                    </div>
                                    <div class="author-card-particles">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">
                                        <img src="{{ asset('assets-frontend/img/author-particle3.png') }}" alt="">


                                    </div>
                                </div>

                                <div class="author-image-right">
                                    @if ($image->profile_image === null || $image->profile_image === ' ' || $image->profile_image === '')
                                        <img src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                            alt="">
                                    @else
                                        <img src="{{ asset('assets/profile_image') }}/{{ $image['profile_image'] }}"
                                            alt="">
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                @empty
                @endforelse
                @if ($all_author->hasPages())
                    <div class="col-lg-12">
                        <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                            style="display: flex; justify-content: center;">
                            {{-- Previous Page Link --}}
                            @if ($all_author->onFirstPage())
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @else
                                <a href="{{ $all_author->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                    aria-label="@lang('pagination.previous')">
                                    <i class="bx bx-left-arrow-alt"></i>
                                </a>
                            @endif

                            {{-- Pagination Links --}}
                            <?php
                            $start = $all_author->currentPage() - 2;
                            $end = $all_author->currentPage() + 2;
                            if ($start < 1) {
                                $start = 1;
                                $end += 1;
                            }
                            if ($end >= $all_author->lastPage()) {
                                $end = $all_author->lastPage();
                            }
                            ?>

                            {{-- First Page Link with Dots --}}
                            @if ($start > 1)
                                <a href="{{ $all_author->url(1) }}" class="page-numbers">1</a>
                                @if ($all_author->currentPage() != 4)
                                    <span class="page-numbers disabled">...</span>
                                @endif
                            @endif

                            {{-- Dynamic Page Links --}}
                            @for ($i = $start; $i <= $end; $i++)
                                <a href="{{ $all_author->url($i) }}"
                                    class="page-numbers {{ $all_author->currentPage() == $i ? 'current' : '' }}">
                                    {{ $i }}
                                </a>
                            @endfor

                            {{-- Last Page Link with Dots --}}
                            @if ($end < $all_author->lastPage())
                                @if ($all_author->currentPage() + 3 != $all_author->lastPage())
                                    <span class="page-numbers disabled">...</span>
                                @endif
                                <a href="{{ $all_author->url($all_author->lastPage()) }}" class="page-numbers">
                                    {{ $all_author->lastPage() }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($all_author->hasMorePages())
                                <a href="{{ $all_author->nextPageUrl() }}" class="next page-numbers" rel="next"
                                    aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @else
                                <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                    aria-label="@lang('pagination.next')">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
@section('script')
    <style>
        /* Hero Banner Styles */
        .floating-circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .circle-1 {
            width: 120px;
            height: 120px;
            background: white;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .circle-2 {
            width: 80px;
            height: 80px;
            background: white;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .circle-3 {
            width: 60px;
            height: 60px;
            background: white;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Enhanced Team Section */
        .team-area {
            background: #f8f9fa;
        }

        .section-title {
            margin-bottom: 3rem;
        }

        .section-title h2 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .section-title p {
            color: #6c757d;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        /* Author Card Enhancements */
        .author-card-d {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 16px;
            overflow: hidden;
        }

        .author-card-d:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-banner {
                min-height: 25vh !important;
            }
            
            .hero-content h1 {
                font-size: 24px !important;
            }
            
            .hero-content p {
                font-size: 0.9rem;
            }
        }
    </style>
    <script>
        function redirectToPage(url) {
            window.location.href = url;
        }
    </script>
@endsection
