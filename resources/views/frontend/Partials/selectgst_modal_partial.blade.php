<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" id="addHostModalContent">

        <div class="modal-body">
            <div class="">
                <h3>Select GST Details</h3>
                <div id="gst-listing-edit-wrapper">
                    @include('frontend.Partials.gst_listing_edit',$GSTDetails)
                </div>
                
                <div
                    class="add-new-gst d-flex justify-content-start align-items-center cursor-pointer gap-3 p-4" data-bs-toggle="modal" data-bs-target="#gst-create-modal">
                    <i class="fa fa-plus"></i>
                    <p>Add new GST Details</p>
                </div>
            </div>
            <button id="addGST" onclick="changeGstSelection()" class="checkin-btn fs-6 rounded py-3 cancel-nlnfe w-100"
                data-bs-dismiss="modal">Submit</button>
        </div>

    </div>
</div>