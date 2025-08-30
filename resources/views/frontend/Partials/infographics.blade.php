@php
    $count = 0;
@endphp
@foreach ($allInfo as $info)
    @if ($count === 4 || $count === 8)
        <div class="fables-testimonial fables-after-overlay fables-about-caption  bg-rules position-relative px-0"
            style="background-image:url('{{ asset('assets-frontend/img/header_banner_2.png') }}')">
            <div class="bg-filter w-100 ">
                <div class="container quote-container bg-light-blue">
                    <div class="row">
                        <div class="position-relative  col-12 col-md-8 offset-md-2 text-center wow zoomIn Qoute-section"
                            data-wow-duration="2s"
                            style="visibility: visible; animation-duration: 2s; animation-name: zoomIn;z-index:9;">
                            <img class="top-quote-img" src="{{ asset('img/icon.png') }}" alt="">
                            <img class="bottom-quote-img"
                                src="{{ asset('img/icon.png
                                                                                                                ') }}"
                                alt="">
                            <h3 class=" text-white mb-3  font-weight-bold">Quote of The Day</h3>
                            @if (!isset($breakingNews) || count($breakingNews) == 0)
                                <p class="text-white fs-11">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean ac lorem
                                    pretium laoreet enim at, malesuada Class aptent taciti sociosqu.
                                </p>
                            @else
                                <p class="text-white fs-11">
                                    {{ $breakingNews[0]->news_title }}
                                </p>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="col-lg-6 d-flex justify-content-center mb-4">
        <div class="single-blog-inner single-blog-inner-info single-blog-inner2 bg-light rounded-3 shadow-sm infographic-card"
            data-aos="fade-up" data-aos-duration="800" style="padding:0px !important; border-radius:0px !important; width: 100%; height: 500px; display: flex; flex-direction: column;">
            <div class="thumb position-relative flex-grow-1">
                <button type="button" onclick="openInfographicLightbox(this)"
                    class="btn read-more-btn border-0 shadow-none p-0 w-100 h-100" style="border-radius:0px !important; display: flex; align-items: center; justify-content: center;"
                    data-img="{{ asset('assets/infographic_image') }}/{{ $info->info_thumbnail }}"
                    data-title="{{ strip_tags($info->info_page_title) }}"
                    data-url="{{ route('infographics_details_internal', Crypt::encryptString($info->info_id)) }}">
                    <img class="responsive-img shorts-img-zoom rounded-3 w-100 h-100"
                        src="{{ asset('assets/infographic_image') }}/{{ $info->info_thumbnail }}" alt="info img"
                        style="border-radius:0px !important; object-fit: cover;">
                </button>

                <div class="blog-meta meta-3 d-flex justify-content-between align-items-center p-3 border-top">
                    <!-- Social Media Icons -->
                    <div class="social-share d-flex align-items-center gap-2">
                        <div class="social-icon-rect bg-white rounded-1 shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 28px; height: 28px;">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('infographics_details_internal', Crypt::encryptString($info->info_id)) }}"
                                target="_blank"
                                class="text-decoration-none text-dark d-flex align-items-center justify-content-center"
                                style="width: 100%; height: 100%;">
                                <i class="fa fa-facebook" style="font-size: 14px; line-height: 1;"></i>
                            </a>
                        </div>
                        <div class="social-icon-rect bg-white rounded-1 shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 28px; height: 28px;">
                            <a href="https://twitter.com/intent/tweet?url={{ route('infographics_details_internal', Crypt::encryptString($info->info_id)) }}&text={{ urlencode($info->info_page_title) }}"
                                target="_blank"
                                class="text-decoration-none text-dark d-flex align-items-center justify-content-center"
                                style="width: 100%; height: 100%;">
                                <i class="fa fa-twitter" style="font-size: 14px; line-height: 1;"></i>
                            </a>
                        </div>
                        <div class="social-icon-rect bg-white rounded-1 shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 28px; height: 28px;">
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('infographics_details_internal', Crypt::encryptString($info->info_id)) }}"
                                target="_blank"
                                class="text-decoration-none text-dark d-flex align-items-center justify-content-center"
                                style="width: 100%; height: 100%;">
                                <i class="fa fa-linkedin" style="font-size: 14px; line-height: 1;"></i>
                            </a>
                        </div>
                        <div class="social-icon-rect bg-white rounded-1 shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 28px; height: 28px;">
                            <a href="#" target="_blank"
                                class="text-decoration-none text-dark d-flex align-items-center justify-content-center"
                                style="width: 100%; height: 100%;">
                                <i class="fa fa-instagram" style="font-size: 14px; line-height: 1;"></i>
                            </a>
                        </div>
                        <div class="social-icon-rect bg-white rounded-1 shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 28px; height: 28px;">
                            <a href="{{ asset('assets/infographic_image') }}/{{ $info->info_thumbnail }}"
                                download="Autism_Awareness_by_GOC_{{ now()->format('Y_m_d_His') }}"
                                class="text-decoration-none text-dark d-flex align-items-center justify-content-center"
                                style="width: 100%; height: 100%;">
                                <i class="fa fa-download" style="font-size: 14px; line-height: 1;"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Reaction Icon -->
                    <div class="reactions d-flex align-items-center gap-2">
                        <div class="like-info">
                            <div class="like-dis reaction-button" data-id="{{ $info->info_id }}"
                                onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)"
                                count="{{ $info->info_like }}">
                                @if (Auth::check())
                                    @if ($info->info_like > 0)
                                        @php
                                            $checkLike = checInfokLikeByUser($info->info_id);
                                            $checkInfoLikeCategory = $checkLike
                                                ? checkInfoLikeCategory($info->info_id)
                                                : null;
                                        @endphp
                                        @if ($checkLike && $checkInfoLikeCategory)
                                            @switch($checkInfoLikeCategory['l_category'])
                                                @case(1)
                                                    <img class="like" src="{{ asset('assets-frontend/img/like.svg') }}"
                                                        alt="">
                                                @break

                                                @case(2)
                                                    <img class="support" src="{{ asset('assets-frontend/img/support.svg') }}"
                                                        alt="">
                                                @break

                                                @case(3)
                                                    <img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}"
                                                        alt="">
                                                @break

                                                @case(4)
                                                    <img class="celebrate"
                                                        src="{{ asset('assets-frontend/img/celebrate.svg') }}" alt="">
                                                @break

                                                @case(5)
                                                    <img class="insightful"
                                                        src="{{ asset('assets-frontend/img/insightful.svg') }}" alt="">
                                                @break
                                            @endswitch
                                        @else
                                            <img class="like round-like"
                                                src="{{ asset('assets-frontend/img/round-like.png') }}"
                                                alt="">
                                        @endif
                                    @else
                                        <img class="like round-like"
                                            src="{{ asset('assets-frontend/img/round-like.png') }}" alt="">
                                    @endif
                                @else
                                    <img class="like round-like LikeWithOutLogin"
                                        src="{{ asset('assets-frontend/img/round-like.png') }}" alt=""
                                        data-tooltip="login to like">
                                @endif
                            </div>
                            <div class="reaction-menu" onmouseover="showReactionMenu(this)"
                                onmouseout="hideReactionMenu(this)">
                                <span class="reaction reaction1" data-tooltip="thumbs-up"
                                    onclick="selectReaction('like','1',{{ $info->info_id }}, this)">
                                    <img class="like" src="{{ asset('assets-frontend/img/like.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction2" data-tooltip="handshake"
                                    onclick="selectReaction('support','2',{{ $info->info_id }}, this)">
                                    <img class="support" src="{{ asset('assets-frontend/img/support.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction3" data-tooltip="heart"
                                    onclick="selectReaction('heart','3',{{ $info->info_id }}, this)">
                                    <img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction4" data-tooltip="celebrate"
                                    onclick="selectReaction('celebrate','4',{{ $info->info_id }}, this)">
                                    <img class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction5" data-tooltip="insightful"
                                    onclick="selectReaction('insightful','5',{{ $info->info_id }}, this)">
                                    <img class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}"
                                        alt="">
                                </span>
                            </div>
                        </div>

                        @php
                            $totalLikeInfo = getTotalInfoLike($info->info_id);
                            $totalLikeCount = count($totalLikeInfo);
                            $lCategoryArray = [
                                '',
                                '<img id="icon1" src="' . asset('assets-frontend/img/like.svg') . '" alt="Like">',
                                '<img id="icon2" src="' . asset('assets-frontend/img/support.svg') . '" alt="Support">',
                                '<img id="icon3" src="' . asset('assets-frontend/img/heart.svg') . '" alt="Heart">',
                                '<img id="icon4" src="' .
                                asset('assets-frontend/img/celebrate.svg') .
                                '" alt="Celebrate">',
                                '<img id="icon5" src="' .
                                asset('assets-frontend/img/insightful.svg') .
                                '" alt="Insightful">',
                            ];
                            $icon1 =
                                isset($totalLikeInfo[0]) && isset($lCategoryArray[$totalLikeInfo[0]->l_category])
                                    ? $lCategoryArray[$totalLikeInfo[0]->l_category]
                                    : '';
                            $icon2 =
                                isset($totalLikeInfo[1]) && isset($lCategoryArray[$totalLikeInfo[1]->l_category])
                                    ? $lCategoryArray[$totalLikeInfo[1]->l_category]
                                    : '';
                            $icon3 =
                                isset($totalLikeInfo[2]) && isset($lCategoryArray[$totalLikeInfo[2]->l_category])
                                    ? $lCategoryArray[$totalLikeInfo[2]->l_category]
                                    : '';
                        @endphp

                        <div class="like-count-icon">
                            <div class="icons3 d-flex gap-1">
                                <div id="icon-1">{!! $icon1 !!}</div>
                                <div id="icon-2">{!! $icon2 !!}</div>
                                <div id="icon-3">{!! $icon3 !!}</div>
                            </div>
                        </div>

                        @if ($totalLikeCount > 3)
                            <div class="react-count">
                                <button type="button" class="btn p-0 fs-15 ms-1 answer-modal border-0"
                                    data-id="{{ $info->info_id }}">
                                    <span class="likeCount fs-15">{{ $totalLikeCount - 3 }}</span> others
                                </button>
                            </div>
                        @endif
                    </div>
                    <!-- Date -->
                    @php
                        $date = DateTime::createFromFormat('d M Y H:i', $info->info_publish_dt);
                    @endphp
                    <div class="date-display">
                        <div class="bg-white rounded-pill px-3 py-1 shadow-sm">
                            <i class="fa fa-calendar text-primary"></i>
                            <span class="text-dark">{{ $date->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $count++;
    @endphp
@endforeach
<section class="pt-4 bg-light">
    <div class="container">
        <div class="alert alert-info mb-0" role="alert">
            <i class="fa fa-info-circle me-2"></i>
            This resource is provided for educational purposes only. Please respect copyright and usage rights.
            For any
            queries about usage or permissions, please contact our support team.
        </div>
    </div>
</section>
<div class="popup-overlay mt-0 d-none" onclick="closeImage()" style="display:none;">
    <div class="popup-content">
        <img id="popup-image" src="" alt="Popup Image">
        <p class="popup-text"></p>
        <button class="close-button" onclick="closeImage()">X</button>
    </div>
</div>
