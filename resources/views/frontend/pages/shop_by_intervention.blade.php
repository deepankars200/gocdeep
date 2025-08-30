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
                        <a class="nav-link active" data-bs-toggle="tab" href="#menu1">Shop By Intervention</a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content mt-50">
                    <div class="tab-pane active" id="menu1">
                        <div class="product-tab second-tab">
                            <div class="row">
                                @isset($pIntervention)
                                @php
                                    $count = 0;
                                @endphp
                                @foreach ($pIntervention as $item)
                                @if ($count % 5 == 0)
                                @php
                                    $count = 0
                                @endphp
                                @endif
                                @php
                                    $imagePath = "./img/categorey_frame" . ($count + 1) . ".webp";
                                @endphp
                                <div class="col-lg-2 mb-sm-20 col-md-6 col-sm-6 col-6">
                                    <div class="product-img-container">
                                        <a href="{{ route('product_intervention', ['product_id' => $item->intervention_id]) }}" class="text-decoration-none">
                                            <img src="{{asset($imagePath)}}" class="img-fluid p-img"
                                                alt="frame" title="frame">
                                            <img src="{{ asset('assets/intervention_image_thumbnails')}}/{{ $item->intervention_thumbnail }}" class="img-fluid main-p-img"
                                                alt="product-img" title="product-img">
                                            <span class="d-block mt-15 tab-product-name">{{$item->intervention_name}}</span>
                                        </a>
                                    </div>
                                </div>
                                @php
                                    $count++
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
