{{-- <style>
    .boxed_icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        /* Adjust width as needed */
        height: 50px;
        /* Adjust height as needed */
        background-color: #3b5998;
        /* Facebook color */
        border-radius: 25px;
        /* Make it circular */
        text-decoration: none;
        /* Remove underline */
        transition: background-color 0.3s;
    }

    .boxed_icon:hover {
        background-color: #2d4373;
        /* Darker shade on hover */
    }

    .text-white {
        color: white;
        /* White text */
    }

    .fs-19 {
        font-size: 19px;
        /* Font size */
    }

    .position-relative {
        position: relative;
        /* Positioning */
    }

    .fab {
        margin-right: 5px;
        /* Space between icon and text */
    }

    span {
        font-weight: bold;
        /* Make the span text bold */
    }
</style> --}}
{{-- @php
dd($url);
@endphp --}}
<!-- resources/views/components/facebook-share.blade.php -->
<a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($url) }}"
   target="_blank"
   rel="noopener noreferrer"
   data-share-url="{{ $url }}">
   <img src="{{ asset('assets/icons/linkedin.png') }}" alt="LinkedIn" width="20" height="20">
</a>
