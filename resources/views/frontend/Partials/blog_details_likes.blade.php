<ul class="nav nav-tabs flex-column flex-md-row" id="myTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="allTab" data-toggle="tab" href="#all" role="tab" aria-controls="available"
            aria-selected="true">All</a>
    </li>
    @if (count($allFirstLike) > 0)
        <li class="nav-item">
            <a class="nav-link" id="allFirstLikeTab" data-toggle="tab" href="#allFirstLike" role="tab"
                aria-controls="upcoming" aria-selected="false"> <i class="fas fa-thumbs-up green"></i>Like</a>
        </li>
    @endif
    @if (count($allSecondLike) > 0)
        <li class="nav-item">
            <a class="nav-link" id="allSecondLikeTab" data-toggle="tab" href="#allSecondLike" role="tab"
                aria-controls="upcoming" aria-selected="false"><i class="fas fa-laugh green"></i> Support</a>
        </li>
    @endif
    @if (count($allThirdLike) > 0)
        <li class="nav-item">
            <a class="nav-link" id="allThirdLikeTab" data-toggle="tab" href="#allThirdLike" role="tab"
                aria-controls="upcoming" aria-selected="false"> <i class="fas fa-heart green"></i>Love</a>
        </li>
    @endif
    @if (count($allFourthLike) > 0)
        <li class="nav-item">
            <a class="nav-link" id="allFourthLikeTab" data-toggle="tab" href="#allFourthLike" role="tab"
                aria-controls="upcoming" aria-selected="false"> <i class="fas fa-hands-clapping green"></i>
                Celebrate</a>
        </li>
    @endif
    @if (count($allFifthLike) > 0)
        <li class="nav-item">
            <a class="nav-link" id="allFifthLikeTab" data-toggle="tab" href="#allFifthLike" role="tab"
                aria-controls="upcoming" aria-selected="false"> <i class="fas fa-surprise green"></i> insightful</a>
        </li>
    @endif
</ul>
<div class="tab-content" id="myTabContent">
    <div class="tab-pane d-block" id="all" role="tabpanel" aria-labelledby="available-tab">
        <div class="row mt-4">
            <div class="col-12">
                @isset($all)
                    @forelse ($all as $item)
                        @php
                            // dd($item->l_category);
                            $userName = getUserName($item->u_id);
                            $likeCat = $item->l_category;
                            // profile_image
                            // dd($userName);
                        @endphp
                        <div class="d-flex">
                            <p
                                style="
                                                            margin-right: 5px;
                                                            margin-bottom: 0;">
                                {{ $userName->name }}</p>
                            <div>
                                @if ($likeCat == '1')
                                    <i class="fas fa-thumbs-up green"></i>
                                @elseif ($likeCat == '2')
                                    <i class="fas fa-laugh green"></i>
                                @elseif ($likeCat == '3')
                                    <i class="fas fa-heart green"></i>
                                @elseif ($likeCat == '4')
                                    <i class="fas fa-hands-clapping green"></i>
                                @elseif ($likeCat == '5')
                                    <i class="fas fa-surprise green"></i>
                                @endif
                            </div>
                        </div>

                    @empty
                    @endforelse
                @endisset
            </div>
        </div>
    </div>
    @isset($allFirstLike)
        @if (count($allFirstLike) > 0)
            <div class="container d-none" id="allFirstLike">
                <div class="tab-pane" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
                    <div class="row mt-4">
                        <div class="col-12">
                            @forelse ($allFirstLike as $item)
                                @php
                                    // dd($item->l_category);
                                    $userName = getUserName($item->u_id);
                                @endphp
                                <div class="d-flex">
                                    <p
                                        style="
                                                            margin-right: 5px;
                                                            margin-bottom: 0;">
                                        {{ $userName->name }}</p>
                                    <div>
                                        <i class="fas fa-thumbs-up green"></i>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endisset
    @isset($allSecondLike)
        @if (count($allSecondLike) > 0)
            <div class="container d-none" id="allSecondLike">
                <div class="tab-pane" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
                    <div class="row mt-4">
                        <div class="col-12">
                            @forelse ($allSecondLike as $item)
                                @php
                                    // dd($item->l_category);
                                    $userName = getUserName($item->u_id);
                                @endphp
                                <div class="d-flex">
                                    <p
                                        style="
                                                            margin-right: 5px;
                                                            margin-bottom: 0;">
                                        {{ $userName->name }}</p>
                                    <div>
                                        <i class="fas fa-laugh green"></i>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endisset
    @isset($allThirdLike)
        @if (count($allThirdLike) > 0)
            <div class="container d-none" id="allThirdLike">
                <div class="tab-pane" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
                    <div class="row mt-4">
                        <div class="col-12">
                            @forelse ($allThirdLike as $item)
                                @php
                                    // dd($item->l_category);
                                    $userName = getUserName($item->u_id);
                                @endphp
                                <div class="d-flex">
                                    <p
                                        style="
                                                            margin-right: 5px;
                                                            margin-bottom: 0;">
                                        {{ $userName->name }}</p>
                                    <div>
                                        <i class="fas fa-heart green"></i>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endisset
    @isset($allFourthLike)
        @if (count($allFourthLike) > 0)
            <div class="container d-none" id="allFourthLike">
                <div class="tab-pane" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
                    <div class="row mt-4">
                        <div class="col-12">
                            @forelse ($allFourthLike as $item)
                                @php
                                    // dd($item->l_category);
                                    $userName = getUserName($item->u_id);
                                @endphp
                                <div class="d-flex">
                                    <p
                                        style="
                                                            margin-right: 5px;
                                                            margin-bottom: 0;">
                                        {{ $userName->name }}</p>
                                    <div>
                                        <i class="fas fa-hands-clapping green"></i>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endisset
    @isset($allFifthLike)
        @if (count($allFifthLike) > 0)
            <div class="container d-none" id="allFifthLike">
                <div class="tab-pane" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
                    <div class="row mt-4">
                        <div class="col-12">
                            @forelse ($allFifthLike as $item)
                                @php
                                    // dd($item->l_category);
                                    $userName = getUserName($item->u_id);
                                @endphp
                                <div class="d-flex">
                                    <p
                                        style="
                                                            margin-right: 5px;
                                                            margin-bottom: 0;">
                                        {{ $userName->name }}</p>
                                    <div>
                                        <i class="fas fa-surprise green"></i>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endisset
</div>
