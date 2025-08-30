@extends('frontend.layout.master_layout2')
@php
    // dd($infographics);
    // {{ asset('assets/list_image') }}/{{ $item1->gallery_image }}
    // dd($comment);
@endphp
@section('meta')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ Str::limit($infographics->info_page_title, 58, '..') }}" />
    <meta property="og:description" content="{{ strip_tags($infographics->info_description) }}" />
    <meta property="og:image" content="{{ resizeImage('assets/infographic_image/' . $infographics->info_thumbnail) }}" />

    <meta name="twitter:card" content="summary_large_image">
    {{-- <meta name="twitter:site" content="@your_twitter_handle"> <!-- Optional --> --}}
    <meta name="twitter:title" content="{{ Str::limit($infographics->info_page_title, 58, '..') }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($infographics->info_description), 158, '...') }}">
    <meta name="twitter:image" content="{{ resizeImage('assets/infographic_image/' . $infographics->info_thumbnail) }}">
    <meta name="twitter:url" content="{{ url()->current() }}">
@endsection
@section('script')
    <script>
        window.location.href = window.location.origin +
        "/info-graphics";
    </script>
@endsection
@section('main-content')
    <!-- Start listicle Details Area -->
    <div>
        this page is not implemented for display in website it's for share component internal purpose
    </div>
@endsection
