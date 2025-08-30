{{-- <div class="col-lg-4 col-md-4 col-sm-6 col-6 text-end">
    @php
        $rrating = getResourcereviewRating($resource->res_id);
    @endphp
    @if (Auth::check())
        @php
            $checkDownloadStatus = getResDownloadOrNot(
                Auth::user()->u_id,
                $resource->res_id,
            );
            $checkReviewStatus = getResourceReviewGivenOrNot(
                Auth::user()->u_id,
                $resource->res_id,
            );
        @endphp
        @if ($checkDownloadStatus == true)
            @if (count($checkReviewStatus) > 0)
                <button type="btn" id="editRateResourceModal"
                    onclick="editRateResourceModal({{ Auth::user()->u_id }},{{ $resource->res_id }},{{ $checkReviewStatus }})"
                    class="onefpqifnep border-1p">Rate
                    Resource</button>
            @else
                <button type="btn" id="addRatingModal" data-bs-toggle="modal"
                    data-bs-target="#addRateReviewModal"
                    class="onefpqifnep border-1p">Rate
                    Resource</button>
            @endif
        @else
            <button type="btn" id="rate-product-lwkqe"
                class="onefpqifnep border-1p">Download the Resource To Give
                Rating</button>
        @endif
    @else
    @endif
</div> --}}



@if (Auth::check())
    @php
        $checkDownloadStatus = getResDownloadOrNot(Auth::user()->u_id, $resource->res_id);
        // dd($checkDownloadStatus);
        $checkReviewStatus = getResourceReviewGivenOrNot(Auth::user()->u_id, $resource->res_id);
    @endphp
    @if ($checkDownloadStatus == true)
        @if (count($checkReviewStatus) > 0)
            <button type="btn" id="editRateResourceModal"
                onclick="editRateResourceModal({{ Auth::user()->u_id }},{{ $resource->res_id }},{{ $checkReviewStatus }})"
                class="onefpqifnep border-1p">Rate
                Resource</button>
        @else
            <button type="btn" id="addRatingModal" data-bs-toggle="modal" data-bs-target="#addRateReviewModal"
                class="onefpqifnep border-1p">Rate
                Resource</button>
        @endif
    @else
        <button type="btn" id="rate-product-lwkqe" class="onefpqifnep border-1p">Download the Resource To Give
            Rating</button>
    @endif
@else
    <button type="btn" id="rate-product-lwkqe" class="onefpqifnep border-1p">Login To Give
        Rating</button>
@endif
