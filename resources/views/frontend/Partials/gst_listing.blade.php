@if (isset($GSTDetails) && $GSTDetails->count())
    <div class="order-summary box-shadow mt-3 ">
        <div class="form-check">
            <input class="form-check-input" type="checkbox"  id="gstSelectionCheckbox"
                checked="true" value="{{$GSTDetails[0]}}">
            <label class="form-check-label w-600" for="flexCheckDefault2">
               Business Purchase ? Add GST Details
            </label>
        </div>
        <div class="d-flex align-items-center justify-content-between ps-4 mt-2">
            <p class="text-muted fs-13" id="GstSelectionDataWrapper">{{$GSTDetails[0]->gst_number}} <span class="fs-6 px-2 text-muted">|</span>
                {{$GSTDetails[0]->company_name}}</p>
            <div class="login-id"><button class="gst-change-btn" data-bs-toggle="modal"
                    data-bs-target="#gst-change-modal">change</button></div>
        </div>
    </div>
@else
    <div class="order-summary box-shadow mt-3 d-flex justify-content-start align-items-center gap-2">
        <div class="form-check w-100" data-bs-toggle="modal" data-bs-target="#gst-create-modal">
            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
            <label class="form-check-label w-600 w-100" for="flexCheckDefault">
                Business Purchase ? Add GST Details
            </label>
        </div>

    </div>
@endif