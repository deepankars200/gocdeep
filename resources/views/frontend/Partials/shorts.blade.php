@php
    $count = 0;
@endphp
@forelse ($shots as $shot)
    @if ($count === 8 || $count == 8)
        <div class="fables-testimonial fables-after-overlay fables-about-caption  bg-rules position-relative px-0"
            style="background-image:url('{{ asset('assets-frontend/img/header_banner_2.png') }}')">
            <div class="bg-filter w-100 ">
                <div class="container quote-container bg-light-blue">
                    <div class="row">
                        <div class="position-relative  col-12 col-md-8 offset-md-2 text-center wow zoomIn Qoute-section"
                            data-wow-duration="2s"
                            style="visibility: visible; animation-duration: 2s; animation-name: zoomIn;z-index:9;">
                            <img class="top-quote-img" src="{{ asset('img/icon.png') }}" alt="">
                            <img class="bottom-quote-img" src="{{ asset('img/icon.png') }}" alt="">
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
    <div class="col-lg-3 d-flex justify-content-center card-footer1">
        <div class="single-blog-inner single-blog-inner2 bg-light rounded-3 shadow-sm" data-aos="fade-up"
            data-aos-duration="800"
            style="padding:0px !important; border-radius:0px !important; margin-bottom:0px !important;">
            <div class="thumb position-relative">
                <button type="button" onclick="openShortsLightbox(this)"
                    class="btn read-more-btn border-0 shadow-none p-0 w-100 position-relative"
                    style="border-radius:0px !important;" title="click to enlarge"
                    data-img="{{ asset('assets/shorts_image') }}/{{ $shot->shorts_thumbnail }}"
                    data-title="{{ strip_tags($shot->shorts_page_title) }}"
                    data-url="{{ route('short_details_internal', Crypt::encryptString($shot->shorts_id)) }}">
                    <div class="position-relative">
                        <img class="shorts-img-zoom responsive-shorts-img rounded-3 w-100"
                            src="{{ asset('assets/shorts_image') }}/{{ $shot->shorts_thumbnail }}" alt="img"
                            style="border-radius:0px !important;">
                        <div class="position-absolute top-0 start-0 w-100 h-100"
                            style="background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0) 100%);">
                        </div>
                    </div>
                </button>

                <!-- Social Media Icons Overlay -->
                <div class="social-share-overlay position-absolute top-0 start-0 p-2 d-flex flex-column gap-2"
                    style="z-index: 1;">
                    <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('short_details_internal', Crypt::encryptString($shot->shorts_id)) }}"
                            target="_blank" class="text-decoration-none text-dark">
                            <i class="fa fa-facebook" style="font-size: 16px;"></i>
                        </a>
                    </div>
                    <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;">
                        <a href="https://twitter.com/intent/tweet?url={{ route('short_details_internal', Crypt::encryptString($shot->shorts_id)) }}&text={{ urlencode($shot->shorts_page_title) }}"
                            target="_blank" class="text-decoration-none text-dark">
                            <i class="fa fa-twitter" style="font-size: 16px;"></i>
                        </a>
                    </div>
                    <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;">
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('short_details_internal', Crypt::encryptString($shot->shorts_id)) }}"
                            target="_blank" class="text-decoration-none text-dark">
                            <i class="fa fa-linkedin" style="font-size: 16px;"></i>
                        </a>
                    </div>
                    <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;">
                        <a href="#" target="_blank" class="text-decoration-none text-dark">
                            <i class="fa fa-instagram" style="font-size: 16px;"></i>
                        </a>
                    </div>
                    <div class="social-icon-rect bg-white rounded-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;">
                        <a href="{{ asset('assets/shorts_image') }}/{{ $shot->shorts_thumbnail }}"
                            download="Autism_Awareness_by_GOC_{{ now()->format('Y_m_d_His') }}"
                            class="text-decoration-none text-dark">
                            <i class="fa fa-download" style="font-size: 16px;"></i>
                        </a>
                    </div>
                </div>

                <!-- Date Overlay -->
                @php
                    $date = DateTime::createFromFormat('d M Y H:i', $shot->shorts_publish_dt);
                @endphp
                <div class="date-overlay position-absolute top-0 end-0 p-2" style="z-index: 1;">
                    <div class="bg-white px-2 py-1 shadow-sm">
                        <i class="fa fa-calendar text-primary"></i>
                        <span class="text-dark" style="font-size: 14px;">{{ $date->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="blog-meta meta-3 d-flex justify-content-between align-items-center p-3">
                    <div class="text-white" style="font-size: 11px;">Have you posted your reaction?</div>
                    <div class="reactions d-flex align-items-center gap-2">
                        <div class="like-info">
                            <div class="like-dis reaction-button" data-id="{{ $shot->shorts_id }}"
                                onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)"
                                count="{{ $shot->shots_like }}">
                                @if (Auth::check())
                                    @if ($shot->shots_like > 0)
                                        @php
                                            $checkLike = checkLikeByUser($shot->shorts_id);
                                            $checkLikeCategory = $checkLike
                                                ? checkLikeCategory($shot->shorts_id)
                                                : null;
                                        @endphp
                                        @if ($checkLike && $checkLikeCategory)
                                            @switch($checkLikeCategory['l_category'])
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
                                                        src="{{ asset('assets-frontend/img/celebrate.svg') }}"
                                                        alt="">
                                                @break

                                                @case(5)
                                                    <img class="insightful"
                                                        src="{{ asset('assets-frontend/img/insightful.svg') }}"
                                                        alt="">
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
                                    onclick="selectReaction('like','1',{{ $shot->shorts_id }}, this)">
                                    <img class="like" src="{{ asset('assets-frontend/img/like.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction2" data-tooltip="handshake"
                                    onclick="selectReaction('support','2',{{ $shot->shorts_id }}, this)">
                                    <img class="support" src="{{ asset('assets-frontend/img/support.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction3" data-tooltip="heart"
                                    onclick="selectReaction('heart','3',{{ $shot->shorts_id }}, this)">
                                    <img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction4" data-tooltip="celebrate"
                                    onclick="selectReaction('celebrate','4',{{ $shot->shorts_id }}, this)">
                                    <img class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}"
                                        alt="">
                                </span>
                                <span class="reaction reaction5" data-tooltip="insightful"
                                    onclick="selectReaction('insightful','5',{{ $shot->shorts_id }}, this)">
                                    <img class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}"
                                        alt="">
                                </span>
                            </div>
                        </div>

                        @php
                            $totalLikeInfo = getTotalShortsLike($shot->shorts_id);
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
                                    data-id="{{ $shot->shorts_id }}">
                                    <span class="likeCount fs-15">{{ $totalLikeCount - 3 }}</span> others
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
        $count++;
    @endphp

    @empty
    @endforelse

    <section class="py-4 bg-light">
        <div class="container">
            <div class="alert alert-info mb-0" role="alert">
                <i class="fa fa-info-circle me-2"></i>
                This resource is provided for educational purposes only. Please respect copyright and usage rights.
                For any
                queries about usage or permissions, please contact our support team.
            </div>
        </div>
    </section>


















































    {{-- @forelse ($shots as $shot)
    @php
        // dd($shot);
    @endphp
    <div class="col-md-3 mb-4">
        <div class="card  rounded-3" style="position:relative">
            <span onclick="openImage(this)">
                <img src="{{ asset('assets/shorts_image') }}/{{ $shot->shorts_thumbnail }}"
                    class="card-img-top shots-image" alt="Card Image">
                @php
                    $date = DateTime::createFromFormat('d M Y H:i', $shot->shorts_publish_dt);
                @endphp
                <div class=" date-section start-0  text-light p-2 text-center"
                    style="width: 70px; margin-top: -70px; background-color: #0d96e4; position:absolute">
                    {{ $date->format('d') }} <br> {{ $date->format('M Y') }}
                </div>
                @php
                    $cleanDescription = preg_replace('/<\/?p>/', '', $shot->shorts_description);
                    $shorts_description = strip_tags(
                        str_replace(
                            '&nbsp;',
                            '',
                            htmlspecialchars_decode(
                                strlen($shot->shorts_description) > 75
                                    ? substr($shot->shorts_description, 0, 74) . '...'
                                    : $shot->shorts_description,
                            ),
                        ),
                    );
                    // if (strlen($shorts_description) > 92) {
                    //     $shorts_description = substr($shorts_description, 0, 91) . '...';
                    // }
                    // dd($shorts_description);
                @endphp
                <div class="p-2 des" style="min-height:75px" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    data-bs-placement="top" title="" data-bs-original-title="{{ $cleanDescription }}">
                    <p class="card-text" style="margin-top: 10px;">
                        {{ $shorts_description }}
                    </p>

                </div>
                @php
                    $desc = strip_tags(str_replace('&nbsp;', '', $shot->shorts_description));
                @endphp
                <p class="fullCard-text" style="display: none">{{ $desc }}</p>

            </span>
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div class="">
                    <a target="_blank" href="#" class="mx-2"><i class="fa-brands fa-facebook-f"></i></a>
                    <a target="_blank" href="#" class="mx-2"><i class="fa-brands fa-twitter"></i></a>
                    <a target="_blank" href="#" class="mx-2"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a target="_blank" href="#" class="mx-2"><i class="fa-brands fa-google-plus-g"></i></a>
                    <div class="btn like-dis reaction-button" data-id="{{ $shot->shorts_id }}"
                        onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)">
                        @php
                            // dd($shot);
                        @endphp
                        @if ($shot->shots_like > 0)
                            @if (Auth::check())
                                @php
                                    $checkLike = checkLikeByUser($shot->shorts_id);
                                    // dd($checkLike);
                                @endphp
                                @if ($checkLike)
                                    @php
                                        $checkLikeCategory = checkLikeCategory($shot->shorts_id);
                                        // dd($checkLikeCategory['l_category']);
                                    @endphp
                                    @if ($checkLikeCategory['l_category'] == '1')
                                        <i class="fas fa-thumbs-up fa-lg green"></i><span
                                            id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                                    @elseif ($checkLikeCategory['l_category'] == '2')
                                        <i class="fas fa-laugh fa-lg green"></i><span
                                            id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                                    @elseif ($checkLikeCategory['l_category'] == '3')
                                        <i class="fas fa-heart fa-lg green"></i><span
                                            id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                                    @elseif ($checkLikeCategory['l_category'] == '4')
                                        <i class="fas fa-hands-clapping fa-lg green"></i><span
                                            id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                                    @elseif ($checkLikeCategory['l_category'] == '5')
                                        <i class="fas fa-surprise fa-lg green"></i><span
                                            id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                                    @endif
                                @else
                                    <i class="fa fa-thumbs-up fa-lg" aria-hidden="true"></i><span
                                        id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                                @endif
                            @else
                                <i class="fa fa-thumbs-up fa-lg" aria-hidden="true"></i><span
                                    id="countSpan{{ $shot->shorts_id }}">({{ $shot->shots_like }})</span>
                            @endif
                        @else
                            <i class="fa fa-thumbs-up fa-lg" aria-hidden="true"></i>
                        @endif
                    </div>
                </div>
                <div class="reaction-menu" onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)">
                    <span class="reaction"
                        onclick="selectReaction('fas fa-thumbs-up','1',{{ $shot->shorts_id }}, this)"><i
                            class="fas fa-thumbs-up"></i></span>
                    <span class="reaction" onclick="selectReaction('fas fa-laugh','2',{{ $shot->shorts_id }}, this)"><i
                            class="fas fa-laugh"></i></span>
                    <span class="reaction" onclick="selectReaction('fas fa-heart','3',{{ $shot->shorts_id }}, this)"><i
                            class="fas fa-heart"></i></span>
                    <span class="reaction"
                        onclick="selectReaction('fas fa-hands-clapping','4',{{ $shot->shorts_id }}, this)"><i
                            class="fas fa-hands-clapping"></i></span>
                    <span class="reaction"
                        onclick="selectReaction('fas fa-surprise','5',{{ $shot->shorts_id }}, this)"><i
                            class="fas fa-surprise"></i></span>
                </div>

                <a href="{{ asset('assets/shorts_image') }}/{{ $shot->shorts_thumbnail }}" download
                    class="fa-brands"><i class="fas fa-download"></i></a>
            </div>
        </div>
    </div>
@empty
@endforelse --}}
