@extends('frontend.layout.master_layout2')
@php
    // dd($short);
    // dd($comment);
@endphp
@section('meta')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ $short->shorts_page_title }}" />
    <meta property="og:description" content="{{ strip_tags($short->shorts_description) }}" />
    <meta property="og:image" content="{{ asset('assets/shorts_image') }}/{{ $short->shorts_thumbnail }}" />

    <meta name="twitter:card" content="summary_large_image">
    {{-- <meta name="twitter:site" content="@your_twitter_handle"> <!-- Optional --> --}}
    <meta name="twitter:title" content="{{ $short->shorts_page_title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($short->shorts_description), 158, '...') }}">
    <meta name="twitter:image" content="{{ resizeImage('assets/shorts_image/' . $short->shorts_thumbnail) }}">
    <meta name="twitter:url" content="{{ url()->current() }}">
@endsection
@section('script')
    <script>
        window.location.href = window.location.origin +
        "/shorts";
    </script>
@endsection
@section('main-content')
    <!-- Start Blog Details Area -->
    <div>
        this page is not implemented for display in website it's for share component internal purpose
    </div>
@endsection
