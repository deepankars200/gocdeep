@extends('frontend.layout.master_layout2')
@php
    // dd($shots);
@endphp
@section('main-content')
    <section class="container-fluid ps-0 pe-0 mb-4" style="background-color: var(--mainColor);">
        <div class="common-header d-flex justify-content-between h-100">
            <div class="d-flex flex-column justify-content-evenly pt-4 w-63">
                <div class="d-flex flex-column justify-content-evenly gap-3 upper-section">
                    <h1 class="text-white mb-0 fw-bold">Shorts for Autism Motivation</h1>
                    <p class="fs-5 text-white mb-3 opacity-75">
                        Get inspired with your daily Autism motivation.
                    </p>

                    <div class="blog-details-right-area mb-1">
                        <div class="blog-widget mt-0 blog-widget2 search-widget bg-none" data-aos="fade-up" data-aos-duration="800">
                            <form class="search-form d-flex gap-3 mb-2" action="{{ route('shorts_search_filter') }}" method="post">
                                @csrf
                                <div class="position-relative flex-grow-1">
                                    <input type="search" class="form-control height-50 border-0 rounded-pill ps-4 bg-white" 
                                        placeholder="Search Shorts" name="searchText" 
                                        value="{{ isset($textInput) && $textInput != '' ? $textInput : '' }}"
                                        style="background-color: white !important;">
                                    <i class="fa fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                </div>
                                <div class="position-relative flex-grow-1">
                                    <input type="text" id="calender" name="dateRange" 
                                        class="form-control height-50 border-0 rounded-pill ps-4 bg-white" 
                                        placeholder="Select the dates"
                                        value="{{ isset($inputDate) && $inputDate != '' ? $inputDate : 'Select a Date' }}"
                                        style="background-color: white !important;">
                                    <i class="fa fa-calendar position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                </div>
                                <button class="submit-btn top-auto rounded-pill px-4" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>

                            @if (isset($variable))
                                <div>
                                    <p class="text-white fonts-14 mt-2">
                                        You Searching for
                                        @if (isset($textInput) && isset($inputDate) && $inputDate != '')
                                            <span class="text-white fw-bold ms-2">{{ $textInput }} </span>and date
                                            range <span class="text-white fw-bold ms-2"> {{ $inputDate }}</span>
                                        @elseif (isset($textInput))
                                            <span class="text-white fw-bold ms-2">{{ $textInput }}</span>
                                        @elseif (isset($inputDate) && $inputDate != '')
                                            date range<span class="text-white fw-bold ms-2">{{ $inputDate }}</span>
                                        @endif
                                        <span class="common-pills4 ms-2 bg-white text-blue rounded-pill px-3 py-1" id="common-pills4"
                                            data-href="{{ route('homepage_shorts') }}">reset</span>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="heading-dropdown d-flex justify-content-between align-items-center w-100 bg-light-blue mt-auto rounded-bottom"
                    data-aos="fade-up" data-aos-duration="1200">
                    <div class="left-heading">
                        <div class="page-info-rank">
                            <a href="{{ route('Index') }}" class="text-decoration-none text-white">Home</a>
                            <a class="text-decoration-none text-white ms-2">Shorts</a>
                        </div>
                    </div>
                    <div class="right-heading">
                        <div class="form-group">
                            <select id="sortOptions" class="d-block bg-transparent text-white border-0 rounded-pill px-3 py-2">
                                <option class="bg-blue" value="latestFirst">Latest First</option>
                                <option class="bg-blue" value="oldestFirst">Oldest First</option>
                                <option class="bg-blue" value="topRated">Top Rated</option>
                                <option class="bg-blue" value="topDownloads">Top Downloads</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right-banner-img w-37">
                <img class="header-banner-img w-100 h-100" style="object-fit: cover;" src="{{ asset('assets-frontend/img/blog/blog-7.jpg') }}" alt="">
            </div>
        </div>
    </section>

    <div class="infographics-content-area container-fluid">
        <div class="row g-4" id="shorts-container">
            @php
                // dd($shots);
            @endphp
            @isset($shots)
                @include('frontend.Partials.shorts', [
                    'shots' => $shots,
                    'currentPage' => $currentPage,
                ])
                @include('frontend.Partials.shorts_pagination', [
                    'shots' => $shots,
                    'currentPage' => $currentPage,
                ])
            @endisset
            @if ($allShorts === 0)
                <div class="d-flex flex-column justify-content-center align-items-center py-5">
                    <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="" class="mb-4">
                    <h1 class="text-center mb-3">Sorry! No Result Found :(</h1>
                    <p class="text-muted text-center">We're sorry what you are looking for. Please try another way.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
