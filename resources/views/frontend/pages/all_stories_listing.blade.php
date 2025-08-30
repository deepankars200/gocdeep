@extends('frontend.layout.master_layout2')

@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
            <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">All Stories</h1>
                <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Discover inspiring stories
                    from our community.</div>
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

    <div class="blog-area">
        <div class="container-block-fluid">
            <div class="row g-4 justify-content-center">
                @php
                    $count = 0;
                @endphp
                @isset($stories)
                    @forelse ($stories as $item)
                        @php
                            // dd($item);
                        @endphp
                        @if ($count === 6)
                            <div class="ad-area pt-20 pb-20 px-0 aos-init aos-animate" data-aos="fade-up"
                                data-aos-duration="1200">
                                <div class="container-fluid p-0">
                                    <div class="row">
                                        <div class="col-lg-8 col-md-8 col-sm-12">
                                            <div class="ad-content">
                                                <div class="ad-logo">Advertisement</div>
                                                <div class="ad-text">Google Adsense or other advertisements will be here.</div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <a href="#" class="default-btn">Get Started</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-4 col-md-6 mb-2">
                            <div class="single-blog-inner h-100" data-aos="fade-up" data-aos-duration="800">
                                <div class="thumb">
                                    <a class="read-more-btn" href="{{ route('story_details', ['story_slug' => $item->story_slug]) }}">
                                        @if (!empty(trim($item->story_thumbnail)))
                                            <img class="responsive-shorts-img"
                                                src="{{ asset('assets/story_image') }}/{{ $item->story_thumbnail }}"
                                                alt="Story Thumbnail" class="img-fluid">
                                        @elseif (!empty(trim($item->author->profile_image)))
                                            <img class="responsive-shorts-img"
                                                src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}"
                                                alt="Author Image" class="img-fluid">
                                        @else
                                            <img class="responsive-shorts-img"
                                                src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                alt="No Image" class="img-fluid">
                                        @endif
                                    </a>
                                    <ul class="blog-meta d-flex align-items-center gap-3 mb-0">
                                        <li class="d-flex align-items-center gap-2">
                                            <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                                <i class="fa fa-user-o" style="color: #fff; font-size: 0.85rem;"></i>
                                            </div>
                                            <span class="text-white" style="font-size: 0.9rem;">{{ $item->author->name }}</span>
                                        </li>
                                        <li class="d-flex align-items-center gap-2">
                                            <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                                <i class="fa fa-calendar" style="color: #fff; font-size: 0.85rem;"></i>
                                            </div>
                                            <span class="text-white" style="font-size: 0.9rem;">{{ $item->create_date }}</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="details">

                                    <h4><a href="{{ route('story_details', ['story_slug' => $item->story_slug]) }}">{{ $item->story_title }}</a>
                                    </h4>

                                    <p>{!! strlen(strip_tags($item->story_description)) > 41
                                        ? substr(strip_tags($item->story_description), 0, 39) . '...'
                                        : $item->story_description !!}
                                    </p>
                                    <a class="read-more-btn" href="{{ route('story_details', ['story_slug' => $item->story_slug]) }}">
                                        <i class="bx bx-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @php
                            $count++;
                        @endphp
                    @empty
                    @endforelse
                    @if ($stories->hasPages())
                        <div class="col-lg-12">
                            <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                style="display: flex; justify-content: center;">

                                @if ($stories->onFirstPage())
                                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @else
                                    <a href="{{ $stories->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @endif


                                <?php
                                $start = $stories->currentPage() - 2;
                                $end = $stories->currentPage() + 2;
                                if ($start < 1) {
                                    $start = 1;
                                    $end += 1;
                                }
                                if ($end >= $stories->lastPage()) {
                                    $end = $stories->lastPage();
                                }
                                ?>


                                @if ($start > 1)
                                    <a href="{{ $stories->url(1) }}" class="page-numbers">1</a>
                                    @if ($stories->currentPage() != 4)
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                @endif


                                @for ($i = $start; $i <= $end; $i++)
                                    <a href="{{ $stories->url($i) }}"
                                        class="page-numbers {{ $stories->currentPage() == $i ? 'current' : '' }}">
                                        {{ $i }}
                                    </a>
                                @endfor


                                @if ($end < $stories->lastPage())
                                    @if ($stories->currentPage() + 3 != $stories->lastPage())
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                    <a href="{{ $stories->url($stories->lastPage()) }}" class="page-numbers">
                                        {{ $stories->lastPage() }}
                                    </a>
                                @endif


                                @if ($stories->hasMorePages())
                                    <a href="{{ $stories->nextPageUrl() }}" class="next page-numbers" rel="next"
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
                @endisset
                @if ($stories === 0)
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="">
                        <h1>Sorry! No Result Found :(</h1>
                        <p class="text-muted">We're sorry what you are looking for. Please try another way.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
