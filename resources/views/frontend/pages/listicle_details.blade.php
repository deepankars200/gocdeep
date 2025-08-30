@extends('frontend.layout.master_layout2')
@php
    // dd($listicle_image);
    // {{ asset('assets/list_image') }}/{{ $item1->gallery_image }}
    // dd($comment);
@endphp
@section('meta')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ Str::limit($listicle->list_title, 58, '..') }}" />
    <meta property="og:description" content="{{ strip_tags($listicle->page_title) }}" />
    <meta property="og:image" content="{{ resizeImage('assets/list_image/' . $listicle_image->gallery_image) }}" />

    <meta name="twitter:card" content="summary_large_image">
    {{-- <meta name="twitter:site" content="@your_twitter_handle"> <!-- Optional --> --}}
    <meta name="twitter:title" content="{{ Str::limit($listicle->list_title, 58, '..') }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($listicle->page_title), 158, '...') }}">
    <meta name="twitter:image" content="{{ resizeImage('assets/list_image/' . $listicle_image->gallery_image) }}">
    <meta name="twitter:url" content="{{ url()->current() }}">
@endsection
@section('script')
    <script>
        window.location.href = window.location.origin +
        "/listicles";
    </script>
@endsection
@section('main-content')
    <!-- Start listicle Details Area -->
    <div>
        this page is not implemented for display in website it's for share component internal purpose
    </div>
@endsection
