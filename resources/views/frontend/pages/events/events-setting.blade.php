@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mt-2">
            <h1 class="mb-0">Event Settings</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{route('Index')}}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">Event Settings</a>

                </div>
            </div>
        </div>
    </div>
@endsection
