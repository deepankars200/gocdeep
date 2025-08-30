@php
    $count = 1;
@endphp
<div class="row g-3">
    @foreach ($listData as $list)
        @php
            $firstImgDesc = getListFirstImageDesc($list->list_id);
            $img = getListAllImage($list->list_id);
            $dateTime = $list->list_publish_dt;
            $formattedDate = date('d M Y', strtotime($dateTime));
        @endphp
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="listicle-card-item bg-white rounded-3 shadow-sm p-0 listicle-card-new">
                <div class="thumb position-relative">
                    @if (isset($img[0]))
                        <img class="listicle-img w-100 h-100"
                            src="{{ asset('assets/list_image') }}/{{ $img[0]->gallery_image }}" 
                            alt="Listicle Image">
                    @else
                        <img class="listicle-img w-100 h-100"
                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}" 
                            alt="No Image Available">
                    @endif
                    
                    <!-- Pills overlay on top right -->
                    <div class="listicles-pills-overlay position-absolute top-0 end-0 p-2">
                        <ul class="listicles-pills d-flex gap-1 flex-wrap justify-content-end">
                            @php
                                $tags = $list->list_meta_keywords;
                                $tagArray = explode(',', $tags);
                                $limitedTagArray = array_slice($tagArray, 0, 3);
                            @endphp
                            @foreach ($limitedTagArray as $tag)
                                <li>
                                    <p class="common-pills2 bg-white text-dark rounded-pill px-2 py-1 mb-0 small shadow-sm">{{ trim($tag) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                
                <!-- Title below image - center aligned -->
                <div class="listicle-title-section p-3 text-center">
                    <h3 class="title listicle-card-heading fw-bold mb-0" style="color: var(--mainColor); font-size: 1.1rem; line-height: 1.4;">
                        {{ $list->list_title }}
                    </h3>
                </div>
                <div class="row align-items-center mt-3 listicle-card-footer gx-0">
                    <div class="col-auto">
                        <span class="listicle-date-pill d-inline-flex align-items-center px-3 py-1 bg-light text-dark rounded-pill small">
                            <i class="fa fa-calendar me-2" style="color: var(--mainColor);"></i> {{ $formattedDate }}
                        </span>
                    </div>
                    <div class="col text-center">
                        <div class="like-info d-inline-block">
                            <div class="like-dis reaction-button" data-id="{{ $list->list_id }}"
                                onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)"
                                count="{{ $list->list_like }}">
                                @if (Auth::check())
                                    @if ($list->list_like > 0)
                                        @php
                                            $checkLike = checkListicleLikeByUser($list->list_id);
                                            $checkListicleCategory = $checkLike ? checkListicleCategory($list->list_id) : null;
                                        @endphp
                                        @if ($checkLike && $checkListicleCategory)
                                            @switch($checkListicleCategory['l_category'])
                                                @case(1)
                                                    <img class="like" src="{{ asset('assets-frontend/img/like.svg') }}" alt="">
                                                @break
                                                @case(2)
                                                    <img class="support" src="{{ asset('assets-frontend/img/support.svg') }}" alt="">
                                                @break
                                                @case(3)
                                                    <img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}" alt="">
                                                @break
                                                @case(4)
                                                    <img class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}" alt="">
                                                @break
                                                @case(5)
                                                    <img class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}" alt="">
                                                @break
                                            @endswitch
                                        @else
                                            <img class="like round-like" src="{{ asset('assets-frontend/img/like-black-icon.png') }}" alt="">
                                        @endif
                                    @else
                                        <img class="like round-like" src="{{ asset('assets-frontend/img/like-black-icon.png') }}" alt="">
                                    @endif
                                @else
                                    <img class="like round-like LikeWithOutLogin" src="{{ asset('assets-frontend/img/like-black-icon.png') }}" alt="">
                                @endif
                            </div>
                            <div class="reaction-menu" onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)">
                                <span class="reaction reaction1" data-tooltip="thumbs-up" onclick="selectReaction('like','1',{{ $list->list_id }}, this)">
                                    <img class="like" src="{{ asset('assets-frontend/img/like.svg') }}" alt="">
                                </span>
                                <span class="reaction reaction2" data-tooltip="handshake" onclick="selectReaction('support','2',{{ $list->list_id }}, this)">
                                    <img class="support" src="{{ asset('assets-frontend/img/support.svg') }}" alt="">
                                </span>
                                <span class="reaction reaction3" data-tooltip="heart" onclick="selectReaction('heart','3',{{ $list->list_id }}, this)">
                                    <img class="heart" src="{{ asset('assets-frontend/img/heart.svg') }}" alt="">
                                </span>
                                <span class="reaction reaction4" data-tooltip="celebrate" onclick="selectReaction('celebrate','4',{{ $list->list_id }}, this)">
                                    <img class="celebrate" src="{{ asset('assets-frontend/img/celebrate.svg') }}" alt="">
                                </span>
                                <span class="reaction reaction5" data-tooltip="insightful" onclick="selectReaction('insightful','5',{{ $list->list_id }}, this)">
                                    <img class="insightful" src="{{ asset('assets-frontend/img/insightful.svg') }}" alt="">
                                </span>
                            </div>
                        </div>
                        @php
                            $totalLikeInfo = getTotalListicleLike($list->list_id);
                            $totalLikeCount = count($totalLikeInfo);
                            $lCategoryArray = [
                                '',
                                '<img id="icon1" src="' . asset('assets-frontend/img/like.svg') . '" alt="Like">',
                                '<img id="icon2" src="' . asset('assets-frontend/img/support.svg') . '" alt="Support">',
                                '<img id="icon3" src="' . asset('assets-frontend/img/heart.svg') . '" alt="Heart">',
                                '<img id="icon4" src="' . asset('assets-frontend/img/celebrate.svg') . '" alt="Celebrate">',
                                '<img id="icon5" src="' . asset('assets-frontend/img/insightful.svg') . '" alt="Insightful">',
                            ];
                            $icon1 = isset($totalLikeInfo[0]) && isset($lCategoryArray[$totalLikeInfo[0]->l_category]) ? $lCategoryArray[$totalLikeInfo[0]->l_category] : '';
                            $icon2 = isset($totalLikeInfo[1]) && isset($lCategoryArray[$totalLikeInfo[1]->l_category]) ? $lCategoryArray[$totalLikeInfo[1]->l_category] : '';
                            $icon3 = isset($totalLikeInfo[2]) && isset($lCategoryArray[$totalLikeInfo[2]->l_category]) ? $lCategoryArray[$totalLikeInfo[2]->l_category] : '';
                        @endphp
                        <div class="like-count-icon listicles-like-count-icon d-inline-flex align-items-center">
                            <div class="icons3 d-flex">
                                <div id="icon-1">{!! $icon1 !!}</div>
                                <div id="icon-2">{!! $icon2 !!}</div>
                                <div id="icon-3">{!! $icon3 !!}</div>
                            </div>
                            @if ($totalLikeCount > 3)
                                <div class="react-count">
                                    <button type="button" class="btn p-0 fs-15 ms-1 answer-modal border-0 text-black" data-id="{{ $list->list_id }}">
                                        <span class="likeCount fs-15">{{ $totalLikeCount - 3 }}</span> others
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col text-end">
                        <div class="listicle-social-group d-inline-flex gap-2">
                            <x-facebook-share url="{{ route('listicle_details_internal',Crypt::encryptString($list->list_id)) }}" />
                            <x-x-share url="{{ route('listicle_details_internal',Crypt::encryptString($list->list_id)) }}" :name="$list->list_title"/>
                            <x-linked-in-share url="{{ route('listicle_details_internal',Crypt::encryptString($list->list_id)) }}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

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























































{{-- @php
    $count = 1;
@endphp
@foreach ($listData as $list)
    @php
        // dd($list);
        $firstImgDesc = getListFirstImageDesc($list->list_id);

    @endphp

    <div class="blog-card alt ">
        <div class="meta">
            <div id="carouselExampleIndicators{{ $count }}" class="carousel slide" data-bs-ride="carousel"
                data-bs-interval="60000">
                <ol class="carousel-indicators">
                    @php
                        $no = 0;
                        $img = getListAllImage($list->list_id);
                        // dd($img);
                    @endphp
                    @foreach ($img as $item)
                        <li data-bs-target="#carouselExampleIndicators{{ $count }}"
                            data-bs-slide-to="{{ $no }}" class="{{ $no === 0 ? 'active' : '' }}">
                        </li>
                        @php
                            $no++;
                        @endphp
                    @endforeach
                </ol>
                <div class="carousel-inner">
                    @php
                        $imgCount = 1;
                        // gallery_image
                    @endphp
                    @foreach ($img as $item1)
                        @php
                            // dd($item1);
                        @endphp
                        <div class="carousel-item {{ $imgCount === 1 ? 'active' : '' }}"
                            data-image-id="{{ $item1->gallery_id }}">
                            <div class="ribbon down">
                                <div class="content" style="padding: 10px;opacity: 0.6;">
                                    @php
                                        $no = $item1->gallery_sl_no + 1;
                                    @endphp
                                    <p class="ImgRibbon" style="font-size: 50px;margin:0;">
                                        {{ $no }}
                                    </p>
                                </div>
                            </div>
                            <img class="d-block" src="{{ asset('assets/list_image') }}/{{ $item1->gallery_image }}"
                                alt="{{ $item1->gallery_alt_name }}" style="height: 349px;">
                        </div>
                        <span class="top">
                            <p style="margin-top: 5px;">{{ $item1->gallery_source }}</p>
                        </span>
                        @php
                            $imgCount++;
                        @endphp
                    @endforeach

                </div>
                <a class="carousel-control-prev" href="#carouselExampleIndicators{{ $count }}" role="button"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleIndicators{{ $count }}" role="button"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
            <ul class="details" style="margin-left: 20px;">
                @php
                    $lAuth = getAuthorName($list->list_author_id);
                @endphp

            </ul>
        </div>
        <div class="description">
            <div class="detailsDesc">
                <h1>{{ $list->list_title }}</h1>
                @php
                    $tags = $list->list_meta_keywords;
                    $tagArray = explode(',', $tags);
                    $limitedTagArray = array_slice($tagArray, 0, 3);
                @endphp
                <div class="d-flex justify-content-between">
                    <div>
                        @foreach ($limitedTagArray as $tag)
                            <div
                                class="post-cat bg-primary rounded-1 fs-11 l-spacing-1 py-1 px-2 text-uppercase position-relative text-white d-inline-block mr-1 mb-1">
                                <span>{{ $tag }}</span>
                            </div>
                        @endforeach
                    </div>
                    @php
                        $Imgdescription = preg_replace('/<\/?p>/', '', $firstImgDesc->gallery_img_desc);
                    @endphp
                    <div class="slider">

                        <h5 class="slideicon">
                            <a href="#carouselExampleIndicators{{ $count }}" role="button"
                                data-bs-slide="prev">
                                <i class="fas fa-chevron-circle-left"></i>
                            </a>
                            <div class="navlink"> <span id="navLink">1</span></div>
                            <a href="#carouselExampleIndicators{{ $count }}" role="button"
                                data-bs-slide="next">
                                <i class="fas fa-chevron-circle-right"></i>
                            </a>
                        </h5>
                    </div>
                </div>

                <p id="imageDescription">{!! $Imgdescription !!}</p>
            </div>
            <div class="read-more">

                <div class="author-and-social cFooter d-flex justify-content-between">
                    <div class="authorname">
                        <span class="fw-bold"><i class="ti-user"></i> {{ $lAuth[0] }}</span>
                        @php
                            $dateTime = $list->list_publish_dt;
                            $formattedDate = date('d M Y', strtotime($dateTime));
                        @endphp
                        <span class="pTime fw-bold"><i class="ti-calendar"></i> {{ $formattedDate }}</span>
                    </div>

                    <div class="social-icons">
                        <a target="_blank" href="#" class="mx-2"><i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" href="#" class="mx-2"><i class="fab fa-twitter"></i></a>
                        <a target="_blank" href="#" class="mx-2"><i class="fab fa-instagram"></i></a>
                        <a target="_blank" href="#" class="mx-2"><i class="fab fa-google-plus-g"></i></a>
                        <a target="_blank" href="#" class="mx-2"><i class="fab fa-pinterest-p"></i></a>
                        <div class="btn like-dis reaction-button" data-id="{{ $list->list_id }}"
                            onmouseover="showReactionMenu(this)" onmouseout="hideReactionMenu(this)">
                            @if ($list->list_like > 0)
                                @if (Auth::check())
                                    @php
                                        $checkLike = checkListLikebyUser($list->list_id);
                                    @endphp
                                    @if ($checkLike)
                                        @php
                                            $checkLikeCategory = checkListLikeCategory($list->list_id);
                                        @endphp
                                        @if ($checkLikeCategory['l_category'] == '1')
                                            <i class="fas fa-thumbs-up fa-lg green"></i><span
                                                id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                        @elseif ($checkLikeCategory['l_category'] == '2')
                                            <i class="fas fa-laugh fa-lg green"></i><span
                                                id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                        @elseif ($checkLikeCategory['l_category'] == '3')
                                            <i class="fas fa-heart fa-lg green"></i><span
                                                id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                        @elseif ($checkLikeCategory['l_category'] == '4')
                                            <i class="fas fa-hands-clapping fa-lg green"></i><span
                                                id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                        @elseif ($checkLikeCategory['l_category'] == '5')
                                            <i class="fas fa-surprise fa-lg green"></i><span
                                                id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                        @endif
                                    @else
                                        <i class="fa fa-thumbs-up fa-lg" aria-hidden="true"></i><span
                                            id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                    @endif
                                @else
                                    <i class="fa fa-thumbs-up fa-lg" aria-hidden="true"></i><span
                                        id="countSpan{{ $list->list_id }}">({{ $list->list_like }})</span>
                                @endif
                            @else
                                <i class="fa fa-thumbs-up fa-lg" aria-hidden="true"></i>
                            @endif
                        </div>
                    </div>
                    <div class="reaction-menu" onmouseover="showReactionMenu(this)"
                        onmouseout="hideReactionMenu(this)">
                        <span class="reaction"
                            onclick="selectReaction('fas fa-thumbs-up','1',{{ $list->list_id }}, this)"><i
                                class="fas fa-thumbs-up"></i></span>
                        <span class="reaction"
                            onclick="selectReaction('fas fa-laugh','2',{{ $list->list_id }}, this)"><i
                                class="fas fa-laugh"></i></span>
                        <span class="reaction"
                            onclick="selectReaction('fas fa-heart','3',{{ $list->list_id }}, this)"><i
                                class="fas fa-heart"></i></span>
                        <span class="reaction"
                            onclick="selectReaction('fas fa-hands-clapping','4',{{ $list->list_id }}, this)"><i
                                class="fas fa-hands-clapping"></i></span>
                        <span class="reaction"
                            onclick="selectReaction('fas fa-surprise','5',{{ $list->list_id }}, this)"><i
                                class="fas fa-surprise"></i></span>
                    </div>
                </div>


            </div>
        </div>
    </div>

    @php
        $count = $count + 1;
        // echo $count;
    @endphp
@endforeach

@if (count($listData) == 0)
    <div class="text-center mb-5">
        <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
            colors="primary:#121331,secondary:#08a88a" style="width:50px;height:50px">
        </lord-icon>
        <h5 class="mt-2">No Listicle Found</h5>
        <p class="text-muted mb-0">We've looked up,
            We did not get any
            Listicle for you.</p>
    </div>
@endif --}}
