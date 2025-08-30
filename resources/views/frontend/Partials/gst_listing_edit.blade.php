@if (isset($GSTDetails) && $GSTDetails->count())
    @forelse ($GSTDetails as $item)
    <div class="d-flex align-items-center justify-content-between px-4 pt-3">
        <div class="form-check">
            <input class="form-check-input me-2" name="gst"  value="{{$item}}" type="radio" value="" id="flexCheckDefault{{$item->gst_id}}">
            <label class="form-check-label w-600 fs-6 fw-500" for="flexCheckDefault3">
                {{$item->gst_number}} <br>
                <span class="fs-11 text-muted">{{$item->company_name}}</span>
            </label>

        </div>
        <div class="login-id"><button id="edit-btn-{{$item->gst_id}}" class="gst-change-btn"
                data-bs-target="#gst-change-modal" data-gst_number="{{$item->gst_number}}" data-company_name="{{$item->company_name}}" onclick="editGST({{$item->gst_id}})">Edit</button></div>
    </div>
    @empty
    <div class="d-flex align-items-center justify-content-between px-4 pt-3">
        No GST Information Added Yet...
    </div>
    @endforelse
    
@endif
