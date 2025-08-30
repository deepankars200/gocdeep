@extends('frontend.layout.master_layout2')

@section('main-content')
<section class="container-fluid ps-0 pe-0" style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
    <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;"></div>
    <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap" style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
        <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
            <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">All Stories</h1>
            <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Discover inspiring stories from our community.</div>
        </div>
        <form class="d-flex flex-row align-items-center justify-content-end gap-2 flex-wrap w-auto" style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
            <div class="input-group flex-nowrap align-items-center" style="max-width: 280px; min-width: 180px; border-right: 1px solid #eee;">
                <span class="input-group-text bg-transparent border-0 pe-0" style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i class="fa fa-list-ul"></i></span>
                <input type="text" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="List Style" style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
            </div>
            <div class="input-group flex-nowrap align-items-center" style="max-width: 200px; min-width: 150px; border-right: 1px solid #eee;">
                <span class="input-group-text bg-transparent border-0 pe-0" style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i class="fa fa-calendar"></i></span>
                <input type="date" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="Dates" style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
            </div>
            <button class="btn btn-primary px-3 py-1 fw-bold" type="submit" style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
        </form>
    </div>
</section>

<div class="blog-area">
    <div class="container-block-fluid">
        <div class="row g-4 justify-content-center">
            @php
                $count = 0;
            @endphp
            @isset($allPost)
                @forelse ($allPost as $item)
                    @php
                        $item1 = GetPubBlogData($item->blog_id);
                    @endphp
                    @if ($count === 6)
                        <div class="ad-area pt-20 pb-20 px-0 aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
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
                                <a class="read-more-btn" href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                    @if($count % 4 == 0)
                                        <img class="responsive-shorts-img" src="{{ asset('assets-frontend/img/story1.jpg') }}" alt="img">
                                    @elseif($count % 4 == 1)
                                        <img class="responsive-shorts-img" src="{{ asset('assets-frontend/img/story2.jpg') }}" alt="img">
                                    @elseif($count % 4 == 2)
                                        <img class="responsive-shorts-img" src="{{ asset('assets-frontend/img/story3.jpg') }}" alt="img">
                                    @else
                                        <img class="responsive-shorts-img" src="{{ asset('assets-frontend/img/story4.jpg') }}" alt="img">
                                    @endif
                                </a>
                                <ul class="blog-meta d-flex align-items-center gap-3 mb-0">
                                    @php
                                        $author_name = get_Author_name($item->blog_author_id);
                                        $date = $item->blogs_publish_dt;
                                        $formattedDate = explode(' ', $date);
                                        $formattedDate = implode(' ', array_slice($formattedDate, 0, 3));
                                    @endphp
                                    <li class="d-flex align-items-center gap-2">
                                        <div class="meta-icon-wrapper d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                            <i class="fa fa-user-o" style="color: #fff; font-size: 0.85rem;"></i>
                                        </div>
                                        <span class="text-white" style="font-size: 0.9rem;">{{ $author_name }}</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2">
                                        <div class="meta-icon-wrapper d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                            <i class="fa fa-calendar" style="color: #fff; font-size: 0.85rem;"></i>
                                        </div>
                                        <span class="text-white" style="font-size: 0.9rem;">{{ $formattedDate }}</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="details">
                                @php
                                    $blog_title = strlen($item->blog_name) > 60 ? substr($item->blog_name, 0, 59) . '...' : $item->blog_name;
                                @endphp
                                <h4><a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title !!}</a></h4>
                                @php
                                    $blog_desc = strip_tags($item->blog_description);
                                    $blog_desc = substr($blog_desc, 0, 120);
                                @endphp
                                <p>{{ $blog_desc }} ...</p>
                                <a class="read-more-btn" href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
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
            @endisset
            @if ($allPost === 0)
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <img src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="">
                    <h1>Sorry! No Result Found :(</h1>
                    <p class="text-muted">We're sorry what you are looking for. Please try another way.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Call to Action Section -->
<section class="cta-section py-5" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('{{ asset('assets/images/search-bg.jpg') }}') center/contain;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <h2 style="font-size: 22px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">Ready to Share Your Story?</h2>
                <div style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
                <p class="lead mb-4" style="font-size: 16px; margin-top: 10px;">Your story could inspire someone else's journey. Join our community of storytellers today.</p>
                <a href="#" class="btn btn-primary" style="font-size: 1rem; padding: 6px 22px;">Start Writing</a>
            </div>
        </div>
    </div>
</section>

<style>
.single-blog-inner {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.single-blog-inner:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.thumb {
    position: relative;
    overflow: hidden;
}

.responsive-shorts-img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.single-blog-inner:hover .responsive-shorts-img {
    transform: scale(1.05);
}

.blog-meta {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 15px;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
}

.details {
    padding: 20px;
}

.details h4 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    line-height: 1.4;
}

.details h4 a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.details h4 a:hover {
    color: #016fa9;
}

.details p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 15px;
}

.read-more-btn {
    color: #016fa9;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    transition: color 0.3s ease;
}

.read-more-btn:hover {
    color: #004d7a;
}

.read-more-btn i {
    margin-left: 5px;
    transition: transform 0.3s ease;
}

.read-more-btn:hover i {
    transform: translateX(3px);
}

.ad-area {
    background: #f8f9fa;
    border-radius: 10px;
    margin: 20px 0;
}

.ad-content {
    padding: 20px;
}

.ad-logo {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 5px;
}

.ad-text {
    font-size: 1.1rem;
    color: #333;
}

.default-btn {
    display: inline-block;
    padding: 8px 20px;
    background: #016fa9;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: background 0.3s ease;
}

.default-btn:hover {
    background: #004d7a;
    color: #fff;
}
</style>
@endsection 