{{-- @if (Auth::check())
    @forelse ($allProduct as $item)
        <div class="col-lg-4 ps-0 gList">
            <div class="sensory-product-card-container">
                <div
                    class="sen-product-img-container position-relative d-flex align-items-center justify-content-center">
                    <a
                        href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img
                            src="{{ asset('assets/product_image') }}/{{ $item->galleries[0]->image_name }}"
                            class="sensory-product-img" alt="sensory-product" title="sensory-product"></a>
                    <div class="product-wish">
                        <span class="text-decoration-none cursor-pointer" data-product-id="{{ $item->product_id }}"
                            data-wishlist-status="{{ isset($item->wishlist[0]) ? 'true' : 'false' }}"
                            onclick="{{ auth()->check() ? 'toggleWishlist(' . $item->product_id . ')' : 'openLoginModal(' . $item->product_id . ', \'add_to_wish_list\')' }}">
                            <i class="fa fa-heart wish-icon"
                                style="color: {{ isset($item->wishlist[0]) ? 'red' : '' }};"></i>
                        </span>

                    </div>
                </div>
                <div class="sen-product-text-container">
                    <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"
                        class="sen-product-name text-decoration-none">{{ substr($item->prod_name, 0, 36) }}</a>
                        @php
                        $ratingsCount = getProductRatingsCount($item->product_id);
                        $reviewsCount = getProductReviewsCount($item->product_id);
                        $rrating = getProductreviewRating($item->product_id);
                                    // dd($rrating);
                                    $oneStarRating = getStarCount($item->product_id, 1);
                                    $twoStarRating = getStarCount($item->product_id, 2);
                                    $threeStarRating = getStarCount($item->product_id, 3);
                                    $fourStarRating = getStarCount($item->product_id, 4);
                                    $fiveStarRating = getStarCount($item->product_id, 5);
                                    $sumRatings =
                                        $oneStarRating +
                                        $twoStarRating +
                                        $threeStarRating +
                                        $fourStarRating +
                                        $fiveStarRating;

                                    $fiveStarWidth = $sumRatings ? ($fiveStarRating / $sumRatings) * 100 : 0;
                                    $fourStarWidth = $sumRatings ? ($fourStarRating / $sumRatings) * 100 : 0;
                                    $threeStarWidth = $sumRatings ? ($threeStarRating / $sumRatings) * 100 : 0;
                                    $twoStarWidth = $sumRatings ? ($twoStarRating / $sumRatings) * 100 : 0;
                                    $oneStarWidth = $sumRatings ? ($oneStarRating / $sumRatings) * 100 : 0;
                                    $averageRating = $sumRatings
                                        ? ($fiveStarRating * 5 +
                                                $fourStarRating * 4 +
                                                $threeStarRating * 3 +
                                                $twoStarRating * 2 +
                                                $oneStarRating * 1) /
                                            $sumRatings
                                        : 0;
                    @endphp
                    <div class="mb-1">
                        @if ($ratingsCount > 0 || $reviewsCount > 0)
                        <span class="modal-star fs-14 bg-green">{{ number_format($averageRating, 1) }} ★</span>
                        <span class="modal-review-name mb-1 d-inline-block ms-2">
                            {{ $ratingsCount }} Ratings&nbsp; &amp;&nbsp;{{ $reviewsCount }} Reviews
                        </span>
                        @else
                        <span class="modal-star fs-14 bg-green">0 ★</span>
                        <span class="modal-review-name mb-1 d-inline-block ms-2">0
                            Ratings&nbsp; &amp;
                            &nbsp;0 Reviews</span>
                        @endif
                       
                    </div>
                    <p class="sen-product-sub text-muted">{!! \Illuminate\Support\Str::limit(strip_tags($item->prod_description), 50, '...') !!}</p>
                    <div class="mb-2">
                        <span class="d-inline-block fs-5 fw-500 primary-color me-2 ">₹{{ $item->our_price }}</span>
                        <span
                            class="col-fade fs-16  text-decoration-line-through text-muted">₹{{ $item->product_mrp }}</span>

                        <span
                            class="ms-2 fs-14 font-600 color-green">{{ calculate_percentage($item->product_mrp, $item->our_price) }}%
                            Off</span>

                    </div>
                    <div class="d-flex  justify-content-between gap-2">

                        <span class="w-50" id="addToCartBtnWrapper{{$item->product_id}}">
                            @if (isset($item->cart[0]))
                                <span class="shop-btn read-more text-center d-block w-100  cursor-pointer go-to-cart">Go
                                    To
                                    Cart</span>
                            @else
                                <span  onclick="addToCart({{ $item->product_id }})"
                                    class="shop-btn read-more text-center d-block w-100  cursor-pointer">Add To
                                    Cart</span>
                            @endif
                        </span>
                        <a href="/product-checkout/{{ Crypt::encryptString($item->product_id) }}/product"
                            class="shop-btn read-more text-center d-block w-50 cursor-pointer">Buy
                            Now</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse
@else
    @forelse ($allProduct as $item)
        <div class="col-lg-4 ps-0 gList">
            <div class="sensory-product-card-container">
                <div
                    class="sen-product-img-container position-relative d-flex align-items-center justify-content-center">
                    <a
                        href="{{ route('view_product', ['product_name' => $item['product_slug'], 'product_key' => $item['product_key']]) }}"><img
                            src="{{ asset('assets/product_image') }}/{{ $item['galleries'][0]['image_name'] }}"
                            class="sensory-product-img" alt="sensory-product" title="sensory-product"></a>
                    <div class="product-wish">
                        <span class="text-decoration-none cursor-pointer" data-product-id="{{ $item['product_id'] }}"
                            data-wishlist-status="{{ isset($item['wishlist'][0]) ? 'true' : 'false' }}"
                            onclick="{{ auth()->check() ? 'toggleWishlist(' . $item['product_id'] . ')' : 'openLoginModal(' . $item['product_id'] . ', \'add_to_wish_list\')' }}">
                            <i class="fa fa-heart wish-icon"
                                style="color: {{ isset($item['wishlist'][0]) ? 'red' : '' }};"></i>
                        </span>

                    </div>
                </div>
                <div class="sen-product-text-container">
                    <a href="{{ route('view_product', ['product_name' => $item['product_slug'], 'product_key' => $item['product_key']]) }}"
                        class="sen-product-name text-decoration-none">{{ $item['prod_name'] }}</a>
                        @php
                            $ratingsCount = getProductRatingsCount($item->product_id);
                            $reviewsCount = getProductReviewsCount($item->product_id);
                            $rrating = getProductreviewRating($item->product_id);
                                        // dd($rrating);
                                        $oneStarRating = getStarCount($item->product_id, 1);
                                        $twoStarRating = getStarCount($item->product_id, 2);
                                        $threeStarRating = getStarCount($item->product_id, 3);
                                        $fourStarRating = getStarCount($item->product_id, 4);
                                        $fiveStarRating = getStarCount($item->product_id, 5);
                                        $sumRatings =
                                            $oneStarRating +
                                            $twoStarRating +
                                            $threeStarRating +
                                            $fourStarRating +
                                            $fiveStarRating;

                                        $fiveStarWidth = $sumRatings ? ($fiveStarRating / $sumRatings) * 100 : 0;
                                        $fourStarWidth = $sumRatings ? ($fourStarRating / $sumRatings) * 100 : 0;
                                        $threeStarWidth = $sumRatings ? ($threeStarRating / $sumRatings) * 100 : 0;
                                        $twoStarWidth = $sumRatings ? ($twoStarRating / $sumRatings) * 100 : 0;
                                        $oneStarWidth = $sumRatings ? ($oneStarRating / $sumRatings) * 100 : 0;
                                        $averageRating = $sumRatings
                                            ? ($fiveStarRating * 5 +
                                                    $fourStarRating * 4 +
                                                    $threeStarRating * 3 +
                                                    $twoStarRating * 2 +
                                                    $oneStarRating * 1) /
                                                $sumRatings
                                            : 0;
                        @endphp
                    <div class="mb-1">
                        @if ($ratingsCount > 0 || $reviewsCount > 0)
                        <span class="modal-star fs-14 bg-green">{{ number_format($averageRating, 1) }} ★</span>
                        <span class="modal-review-name mb-1 d-inline-block ms-2">
                            {{ $ratingsCount }} Ratings&nbsp; &amp;&nbsp;{{ $reviewsCount }} Reviews
                        </span>
                        @else
                        <span class="modal-star fs-14 bg-green">0 ★</span>
                        <span class="modal-review-name mb-1 d-inline-block ms-2">0 Ratings&nbsp;
                            &amp;&nbsp;0 Reviews</span>
                        @endif
                    </div>
                    <p class="sen-product-sub text-muted">{!! \Illuminate\Support\Str::limit(strip_tags($item['prod_description']), 50, '...') !!}</p>
                    <div class="mb-2">
                        <span class="d-inline-block fs-5 fw-500 primary-color me-2 ">₹{{ $item['our_price'] }}</span>
                        <span
                            class="col-fade fs-16  text-decoration-line-through text-muted">₹{{ $item['product_mrp'] }}</span>

                        <span
                            class="ms-2 fs-14 font-600 color-green">{{ calculate_percentage($item['product_mrp'], $item['our_price']) }}%
                            Off</span>

                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="w-50" id="addToCartBtnWrapper{{$item['product_id']}}">
                            @if (isset($item['cart'][0]))
                                <span class="shop-btn read-more text-center d-block w-100  cursor-pointer go-to-cart">Go
                                    To
                                    Cart</span>
                            @else
                                <span onclick="addToCart({{ $item['product_id'] }})"
                                    class="shop-btn read-more text-center d-block w-100  cursor-pointer">Add To
                                    Cart</span>
                            @endif
                        </span>
                        <a href="/product-checkout/{{ Crypt::encryptString($item['product_id']) }}/product"
                            class="shop-btn read-more text-center d-block w-50 cursor-pointer">Buy
                            Now</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse

@endif --}}
@if (Auth::check())
    @forelse ($allProduct as $item)
        <div class="col-md-6 col-lg-4">
            <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column position-relative">
                <div class="position-absolute wishlist-icon">
                    <div  class="wishlist-icon-btn" >
                        <svg width="20" height="18" viewBox="0 0 18 16">
                            <path
                                d="M9.01163699,14.9053769 C8.72930024,14.7740736 8.41492611,14.6176996 8.07646224,14.4366167 C7.06926649,13.897753 6.06198912,13.2561336 5.12636931,12.5170512 C2.52930452,10.4655288 1.00308384,8.09476443 1.00000218,5.44184117 C0.997549066,2.99198843 2.92175104,1.01242822 5.28303025,1.01000225 C6.41066623,1.00972036 7.49184369,1.4629765 8.28270844,2.2678673 L8.99827421,2.9961237 L9.71152148,2.26559643 C10.4995294,1.45849728 11.5791258,1.0023831 12.7071151,1.00000055 L12.7060299,1.00000225 C15.0693815,0.997574983 16.9967334,2.97018759 17.0000037,5.421337 C17.0038592,8.07662382 15.4809572,10.4530151 12.8850542,12.5121483 C11.9520963,13.2521931 10.9477036,13.8951276 9.94340074,14.4354976 C9.60619585,14.6169323 9.29297309,14.7736855 9.01163699,14.9053769 Z"
                                stroke="#2D2D2D" stroke-width="1" />
                        </svg>
                    </div>
                </div>
                <a
                    href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img
                        src="{{ asset('assets/product_image') }}/{{ $item->galleries[0]->image_name }}"
                        alt="{{ $item->prod_name }}" class="img-fluid rounded-top"
                        style="height: 220px; object-fit: cover;"></a>
                <div class="p-3 flex-grow-1 d-flex flex-column">
                    <h5 class="fw-semibold mb-1">{{ substr($item->prod_name, 0, 36) }}</h5>
                    <div class="small text-muted mb-2">{!! \Illuminate\Support\Str::limit(strip_tags($item->prod_description), 50, '...') !!}</div>
                    <div class="d-flex align-items-end justify-content-between mt-auto">
                        <div>
                            <span class="text-danger fw-bold" style="font-size: 18px;">₹{{ $item->our_price }}</span>
                            <span class="text-muted text-decoration-line-through ms-2">₹{{ $item->product_mrp }}</span>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                        <button class="btn btn-success flex-grow-1">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse
@else
    @forelse ($allProduct as $item)
        <div class="col-md-6 col-lg-4">
            <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                <a
                    href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"><img
                        src="{{ asset('assets/product_image') }}/{{ $item->galleries[0]->image_name }}"
                        alt="{{ $item->prod_name }}" class="img-fluid rounded-top"
                        style="height: 220px; object-fit: cover;"></a>
                <div class="p-3 flex-grow-1 d-flex flex-column">
                    <h5 class="fw-semibold mb-1">{{ substr($item->prod_name, 0, 36) }}</h5>
                    <div class="small text-muted mb-2">{!! \Illuminate\Support\Str::limit(strip_tags($item->prod_description), 50, '...') !!}</div>
                    <div class="d-flex align-items-end justify-content-between mt-auto">
                        <div>
                            <span class="text-danger fw-bold" style="font-size: 18px;">₹{{ $item->our_price }}</span>
                            <span class="text-muted text-decoration-line-through ms-2">₹{{ $item->product_mrp }}</span>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                        <button class="btn btn-success flex-grow-1">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse

@endif
