@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">System Generated
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">System Generated
                    </a>

                </div>
            </div>
        </div>
        <div class="w-100">
            <div class="card">
                <div class="card-body">


                    <div class="text-center mb-5" id="no-address">
                        <img class="mt-2" src="{{ asset('assets-frontend/img/coming-soon.webp') }}"
                            trigger="loop" colors="primary:#121331,secondary:#08a88a"
                            style="width:60px;height:60px">
                        </img>
                        <h2 class="mt-2">Feature Launching Soon ...</h2>
                        <p class="text-muted mb-0">We are building this for you. Stay tuned.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
