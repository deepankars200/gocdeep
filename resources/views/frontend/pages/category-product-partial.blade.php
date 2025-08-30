<div class="row" id="product-container">
    @isset($data)
        {{-- {{ $data }} --}}
        @foreach ($data as $item)
            @php
                $mainImg = prod_images($item->product_id);
                // dd($mainImg);
            @endphp
            <div class="col-lg-4">
                <div class="sensory-product-card-container">
                    <div class="sen-product-img-container position-relative">
                        <a href="{{ route('view_product' , ['product_name'=> $item->product_slug,'product_key' => $item->product_key]) }}"><img src="{{ asset('assets/product_image')}}/{{ $mainImg->image_name }}" class="sensory-product-img"
                                alt="sensory-product" title="sensory-product"></a>
                        <div class="product-wish">
                            <a href="#" class="text-decoration-none"><i
                                    class="fa-regular fa-heart wish-icon"></i></a>
                        </div>
                    </div>
                    <div class="sen-product-text-container">
                        <a href="{{ route('view_product' , ['product_name'=> $item->product_slug,'product_key' => $item->product_key]) }}"
                            class="sen-product-name text-decoration-none">{{ $item->prod_name }}</a>
                        <div class="mb-1">
                            <span class="modal-star fs-14 bg-green">4.9 ★</span>
                            <span class="modal-review-name mb-1 d-inline-block ms-2">27,382
                                Ratings&nbsp; &amp;
                                &nbsp;3,992 Reviews</span>
                        </div>
                        <p class="sen-product-sub">
                            {{ strip_tags(substr($item->prod_description, 0, 30)) . (strlen($item->prod_description) > 30 ? '...' : '') }}
                        </p>
                        <div class="mb-2">
                            <span
                                class="d-inline-block fs-20 primary-color me-2 primary-font">₹{{ $item->our_price }}</span>
                            <span
                                class="col-fade fs-16  text-decoration-line-through">₹{{ $item->product_mrp }}</span>

                            <span
                                class="ms-2 fs-14 font-600 color-green">{{ calculate_percentage($item->product_mrp, $item->our_price) }}%
                                Off</span>

                        </div>
                        <a href="#" class="shop-btn read-more text-center d-block w-150">Add To
                            Cart</a>
                    </div>
                </div>
            </div>
        @endforeach
        @if (!empty($data))
            {{ $data->onEachSide(0)->links() }}
        @endif
    @endisset
</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function () {
        $('#product-container').on('click', '.pagination a', function (e) {
            e.preventDefault();

            var url = $(this).attr('href');
            // console.log(url);
            $.ajax({
                url: url,
                type: 'get',
                success: function (data) {
                    console.log(data);
                    var productContainer = $(data).find('#product-container');
                    console.log(productContainer);
                    $('#product-container').html(productContainer.html());
                    // $('#product-container').html(data);
                    // $('#product-container').append(data);
                }
            });
        });
    });
</script>
