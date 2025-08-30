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
        background-color: #5dc241;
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

<!-- resources/views/components/facebook-share.blade.php -->
<a href="https://x.com/intent/tweet?text={{ urlencode(strip_tags($name)) }}&url={{ urlencode($url) }}&v=1" 
   target="_blank" 
   rel="noopener noreferrer" 
   {{--class="boxed_icon d-flex align-items-center justify-content-center position-relative fs-19 text-white twitter"--}}
   data-share-url="{{ $url }}">
   <img src="{{ asset('assets/icons/x.png') }}" alt="X" width="20" height="20">
</a>
