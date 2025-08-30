@extends('frontend.layout.master_layout2')
@section('main-content')
<!-- Modern Hero Banner Section -->
<section class="hero-banner" style="position: relative; background: #0066cc; height: 35vh; overflow: hidden; display: flex; align-items: center;">
    <!-- Animated Background Elements -->
    <div class="hero-bg-elements">
        <div class="floating-circle circle-1"></div>
        <div class="floating-circle circle-2"></div>
        <div class="floating-circle circle-3"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="fw-bold text-white mb-3" style="font-size: 30px;">Meet Our Contributors</h1>
                    <p class="text-white-50 mb-0">Discover the passionate experts and advocates who contribute their knowledge and insights to support the autism community.</p>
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
                    <div class="col-lg-3 col-md-6 col-12 mb-4">
                        <div class="single-author-card h-100 author-card-{{ ($details->module_id === 1)? 'red': (($details->designation ==='Customer')? 'black' : 'blue') }}" 
                             data-aos="fade-up" data-aos-duration="800"
                             onclick="redirectToPage('{{ route('single_author', ['aid' => Crypt::encryptString($auth_id)]) }}')">
                            <div class="author-thumb">
                                <div class="author-image-wrapper">
                                    @if ($image->profile_image === null || $image->profile_image === ' ' || $image->profile_image === '')
                                        <img class="w-100" src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" 
                                             alt="{{ $auth_name }}" style="aspect-ratio: 1/1; object-fit: cover; object-position: top;">
                                    @else
                                        <img class="w-100" src="{{ asset('assets/profile_image') }}/{{ $image['profile_image'] }}" 
                                             alt="{{ $auth_name }}" style="aspect-ratio: 1/1; object-fit: cover; object-position: top;">
                                    @endif
                                </div>
                                <!-- Member Since - Top left positioned -->
                                <div class="member-since-overlay-top">
                                    <span class="member-since-pill">
                                        <i class="fa fa-calendar me-1"></i>
                                        Since {{ Carbon::parse($details->created_at)->format('M Y') }}
                                    </span>
                                </div>
                                <!-- Author Tags - Bottom positioned -->
                                <div class="author-overlay-info">
                                    <div class="author-tags">
                                        @if ($details->module_id === 1)
                                            <span class="tag-pill tag-red">Admin</span>
                                        @elseif ($details->designation === 'Customer')
                                            <span class="tag-pill tag-black">Customer</span>
                                        @else
                                            <span class="tag-pill tag-blue">Professional</span>
                                        @endif
                                        <span class="tag-pill tag-secondary">General Consumer</span>
                                        @if ($details->designation !== 'Customer')
                                            <span class="tag-pill tag-secondary">Expert</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="author-details">
                                <h4 class="author-name">
                                    <a href="{{ route('single_author', ['aid' => Crypt::encryptString($auth_id)]) }}" 
                                       class="text-decoration-none text-dark">{{ $auth_name }}</a>
                                </h4>
                                <p class="author-designation">{{ $details->designation }}</p>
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

        /* Author Card Redesign - Article Card Style */
        .single-author-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .single-author-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        /* Author Card Borders by Type - All sides */
        .author-card-red {
            border: 2px solid #dc3545;
        }

        .author-card-black {
            border: 2px solid #343a40;
        }

        .author-card-blue {
            border: 2px solid #0066cc;
        }

        /* Author Image */
        .author-thumb {
            position: relative;
            overflow: hidden;
        }

        .author-image-wrapper img {
            transition: transform 0.3s ease;
        }

        .single-author-card:hover .author-image-wrapper img {
            transform: scale(1.05);
        }

        /* Member Since - Top left positioned */
        .member-since-overlay-top {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 2;
        }

        /* Author Overlay Info - Bottom positioned */
        .author-overlay-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.6));
            padding: 30px 15px 15px 15px;
        }

        .author-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-start;
        }

        .member-since-pill {
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.7rem;
            font-weight: 500;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .member-since-pill i {
            color: #0066cc;
        }

        .tag-pill {
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .tag-red {
            background: rgba(220, 53, 69, 0.9);
            color: white;
        }

        .tag-black {
            background: rgba(52, 58, 64, 0.9);
            color: white;
        }

        .tag-blue {
            background: rgba(0, 102, 204, 0.9);
            color: white;
        }

        .tag-secondary {
            background: rgba(108, 117, 125, 0.9);
            color: white;
        }

        /* Author Details */
        .author-details {
            padding: 20px;
        }

        .author-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .author-name a:hover {
            color: #0066cc !important;
        }

        .author-designation {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 0;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-banner {
                height: 25vh !important;
                display: flex !important;
                align-items: center !important;
            }
            
            .hero-content h1 {
                font-size: 24px !important;
            }
            
            .hero-content p {
                font-size: 0.9rem;
            }

            /* Mobile Author Cards */
            .author-details {
                padding: 15px;
            }

            .author-name {
                font-size: 1.1rem;
            }

            .author-designation {
                font-size: 0.9rem;
            }

            .tag-pill, .member-since-pill {
                font-size: 0.65rem;
                padding: 3px 8px;
            }

            .author-overlay-info {
                padding: 20px 10px 10px 10px;
            }

            .member-since-overlay-top {
                top: 10px;
                left: 10px;
            }
        }
    </style>
    <script>
        function redirectToPage(url) {
            window.location.href = url;
        }
    </script>
@endsection
