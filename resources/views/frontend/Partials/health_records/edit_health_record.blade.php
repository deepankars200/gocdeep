<form id="edit-health-record-form" name="editRecordForm">
    @csrf
    <div class="modal-header  "> <!-- Removes the top border line -->
        <div class="d-flex align-items-center justify-content-start gap-3">

            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}"
                    height="40" width="40" alt="title icon">
            </div>
            <div class="">
                <h2 class="mb-0"> Edit Record </h2>
                <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                    Iusto voluptatibus.</span>
            </div>
        </div>

    </div>
    <input type="hidden" value="{{$healthRecord->hr_id}}" name="hrId" >
    <div class="modal-body ">
        <div class="editRecord-form">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="record-title">Record Title</label>
                        <input type="text" class="form-control" id="editRecordTitle"
                            placeholder="Enter Record Title" name="hr_title" value="{{$healthRecord->hr_title}}">
                    </div>
                </div>
                <div class="col-xl-6  col-lg-6 col-sm-12">
                    <div class="form-group  mb-3">
                        <label for="hr_for">Record For</label>
                        <select class="form-select d-block" id="editRecordFor" name="hr_for">

                            <option {{$healthRecord->hr_for_resource=="user"?'selected':null}} value="{{ auth()->user()->u_id }}/user">Self</option>
                            @forelse ($dependants as $item)
                                <option {{$healthRecord->hr_for_resource=="dependant" && $healthRecord->hr_for=="$item->dependant_id"?'selected':null}} value="{{ $item->dependant_id }}/dependant">
                                    {{ $item->dependant_name }}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="record-type">Record Type</label>
                        <select class="form-select d-block" id="editRecordType" name="hr_type">
                            <option value="" {{!$healthRecord->hr_type|| $healthRecord->hr_type==""?'selected':null}}>Select Type</option>
                            <option value="Medical Reports" {{$healthRecord->hr_type == "Medical Reports"?'selected':null}}>Medical Reports </option>
                            <option value="Prescriptions" {{$healthRecord->hr_type == "Prescriptions"?'selected':null}}>Prescriptions </option>
                            <option value="Therapy & Rehab" {{$healthRecord->hr_type == "Therapy & Rehab"?'selected':null}}>Therapy & Rehab.</option>
                            <option value="Diagnosis & Evaluations." {{$healthRecord->hr_type == "Diagnosis & Evaluations."?'selected':null}}>Diagnosis & Evaluations.</option>
                            <option value="Insurance & Bills" {{$healthRecord->hr_type == "Insurance & Bills"?'selected':null}}>Insurance & Bills</option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="record-type">Comments(If any)</label>
                        <input type="text" class="form-control" id="editComments"
                            placeholder="Enter Your Comment" name="hr_comments" value="{{$healthRecord->hr_comments}}">
                    </div>
                </div>
                <div class="col-12 col-md-12">
                    <div class=" mb-2">
                        <h5 class="fs-14 mb-1">Upload File </h5>
                        <p class="text-muted">Lorem ipsum dolor sit(recommended size 4MB)</p>
                        <input type="file" class="filepond filepond-input-multiple" name="hr_file"
                            id="editHrFile" data-allow-reorder="true" data-max-file-size="4MB"
                            data-max-files="1" value="{{asset('assets/health_records_file'.$healthRecord->hrFile)}}">
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
        <!-- Removes the bottom border line and centers button -->
        <button id="" type="button" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
            data-bs-dismiss="modal" aria-label="Close">
            Cancel
        </button>
        <button type="submit" id="" class="default-btn fs-6 rounded px-4 py-2 he-50">
            Update Record
        </button>
    </div>
</form>