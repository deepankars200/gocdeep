@php
    // Build the query parameters with the required URL.
    $params = ['u' => $url];

    // Add optional parameters if they exist.
    if (!empty($title)) {
        $params['title'] = $title;
    }
    if (!empty($description)) {
        $params['description'] = $description;
    }
    if (!empty($image)) {
        $params['picture'] = $image;
    }
@endphp

<a href="https://www.facebook.com/sharer/sharer.php?{{ http_build_query($params) }}"
   target="_blank"
   rel="noopener noreferrer"
   data-share-url="{{ $url }}">
   <img src="{{ asset('assets/icons/facebook.png') }}" alt="Facebook" width="20" height="20">
</a>
