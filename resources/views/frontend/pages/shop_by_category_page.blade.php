@extends('frontend.layout.master_layout')
@extends('frontend.include.top-header')

@section('main-content')
    <section class="sec-pad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <ul class="nav nav-tabs justify-content-center border-before mx-1150 custom-tab">
                        <li class="batch-left">
                            <img src="./img/batch.webp" class="img-fluid width-60" alt="batch" title="batch">
                        </li>
                        <li class="batch-right">
                            <img src="./img/batch.webp" class="img-fluid width-60" alt="batch" title="batch">
                        </li>
                        <li class="nav-item me-3">
                            <a class="nav-link active" data-bs-toggle="tab" href="#home">Shop By Category</a>
                        </li>
                    </ul>
                    <div class="tab-content mt-50">
                        <!-- tab one  -->
                        <div class="tab-pane active" id="home">
                            <div class="product-tab">
                                <div class="row">
                                    @isset($pCategory)
                                        @php
                                            $count = 0;
                                        @endphp
                                        @foreach ($pCategory as $item)
                                            {{-- {{$item}} --}}
                                            @if ($count % 5 == 0)
                                                @php
                                                    $count = 0;
                                                @endphp
                                            @endif
                                            @php
                                                $imagePath = './img/categorey_frame' . ($count + 1) . '.webp';
                                            @endphp
                                            <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                                <div class="product-img-container">
                                                    <a href="{{ route('product_category', ['product_id' => $item->category_id]) }}" class="text-decoration-none">
                                                        <img src="{{ asset($imagePath) }}" class="img-fluid p-img"
                                                            alt="frame" title="frame">
                                                        <img src="{{ asset('assets/category_image_thumbnails') }}/{{ $item->category_thumbnail }}"
                                                            class="img-fluid main-p-img" alt="product-img" title="product-img">
                                                        <span
                                                            class="d-block mt-15 tab-product-name">{{ $item->category_name }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                            @php
                                                $count++;
                                            @endphp
                                        @endforeach
                                    @endisset
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('frontend.include.footer-1')
@endsection
@section('script')
@endsection
