@php
    use Illuminate\Support\Facades\Crypt;
@endphp
<div class="modal-header  "> <!-- Removes the top border line -->
    <div class="d-flex align-items-center justify-content-start gap-3">

        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40" width="40"
                alt="title icon">
        </div>
        <div class="">
            <h2 class="mb-0"> Edit plan For -
                <Span>
                    @if ($developmentalPlan->is_for_self)
                        {{ $developmentalPlan->userPlan->name }}
                    @else
                        {{ $developmentalPlan->dependantPlan->dependant_name }}
                    @endif
                </Span>
            </h2>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body p-4">
    <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
        <li class="nav-item text-center " role="presentation">
            <a class="nav-link active w-147 text-center" id="ADLGoals" data-bs-toggle="tab" href="#ADL"
                role="tab" aria-controls="adl" aria-selected="true">ADL</a>
        </li>
        <li class="nav-item  text-center" role="presentation">
            <a class="nav-link w-147 text-center" id="IEPs-plan" data-bs-toggle="tab" href="#IEPs" role="tab"
                aria-controls="DietNutrition" aria-selected="false" tabindex="-1">IEPs
            </a>
        </li>
        <li class="nav-item  text-center" role="presentation">
            <a class="nav-link w-147 text-center" id="IAPs-plan" data-bs-toggle="tab" href="#IAPs" role="tab"
                aria-controls="IAPs" aria-selected="false" tabindex="-1">IAPs</a>
        </li>
        <li class="nav-item  text-center" role="presentation">
            <a class="nav-link w-147 text-center" id="IDPs-plan" data-bs-toggle="tab" href="#IDPs" role="tab"
                aria-controls="IDPs" aria-selected="false" tabindex="-1">IDPs</a>
        </li>



    </ul>
    <div class="tab-content">
        <div class="tab-pane fade active show" id="ADL" role="tabpanel" aria-labelledby="myreview-tab">
            <div class="addRecord-form">
                <form id="editDevelopmentalPlanForm">
                    <input type="hidden" name="dp_id" value="{{Crypt::encryptString($developmentalPlan->dp_id)}}">
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="form-group mb-3 mt-3">
                                <label for="categorySelect">ADL Category
                                </label>
                                <select class="form-select d-block" name="dp_adl_categroy" id="editCategorySelect">
                                    <option value="">-- Select Category --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="form-group mb-3 mt-3">

                                <label for="itemSelect">ADL List</label>
                                <select name="dp_adl_list" class="form-select d-block" id="editItemSelect">
                                    <option value="">-- Select List --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <label for="" class="mt-3">If Other</label>
                            <input type="text" class="form-control updateHovewr " id="" name="dp_others"
                                value="{{$developmentalPlan->dp_others?$developmentalPlan->dp_others:null}}" placeholder="Type the ADL Category ">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Activities Planned
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Activities Planned" name="dp_activities_planned" value="{{$developmentalPlan->dp_activities_planned?$developmentalPlan->dp_activities_planned:null}}">
                        </div>
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Comments
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Comments" name="dp_comments" value="{{$developmentalPlan->dp_comments?$developmentalPlan->dp_comments:null}}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 ">
                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                            <select class="form-select  d-block " id="Social-Media" name="dp_tracking_frequency">

                                <option {{$developmentalPlan->dp_tracking_frequency=='' || !$developmentalPlan->dp_tracking_frequency ?'selected':null}} >Select</option>
                                <option {{$developmentalPlan->dp_tracking_frequency=='weekly' ?'selected':null}} value="weekly">Weekly</option>
                                <option {{$developmentalPlan->dp_tracking_frequency=='monthly' ?'selected':null}} value="monthly">Monthly</option>
                                <option {{$developmentalPlan->dp_tracking_frequency=='yearly' ?'selected':null}} value="yearly">Yearly</option>
                            </select>
                        </div>
                        <div class="col-xl-9">
                            <div class="custom-gender-group ticket-types mt-3">
                                <label class="pr-4 mb-1">Current Status</label>
                                <div class="ticket-type-options d-flex align-items-center ">
                                    <div class="ticket-type Gender1  w-600 fs-6 {{$developmentalPlan->dp_current_status=='Not Started' ?'active':null}}" data-val="Not Started">
                                        Not Started
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6 {{$developmentalPlan->dp_current_status=='Beginner' ?'active':null}}" data-val="Beginner">
                                        Beginner</div>
                                    <div class="ticket-type Gender1 w-600 fs-6 {{$developmentalPlan->dp_current_status=='Practitioner' ?'active':null}}" data-val="Practitioner">
                                        Practitioner
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6 {{$developmentalPlan->dp_current_status=='Proficient' ?'active':null}}" data-val="Proficient">
                                        Proficient</div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="dp_type" value="ADL">
                        <input type="hidden" id="edit_dp_current_status" name="dp_current_status">

                    </div>

                    <button type="submit"
                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                </form>
            </div>
        </div>
        <div class="tab-pane fade" id="IEPs" role="tabpanel" aria-labelledby="myreview-tab">
            <div class="addRecord-form">
                <form action="">


                    <div class="row">
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Activities Planned
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Activities Planned" name="" value="">
                        </div>
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Comments
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Comments" name="" value="">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 ">
                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                            <select class="form-select  d-block " id="Social-Media" name="">

                                <option value="" selected="">Select</option>
                                <option value="">Weekly</option>
                                <option value="">Monthly</option>
                                <option value="">Yearly</option>
                            </select>
                        </div>
                        <div class="col-xl-9">
                            <div class="custom-gender-group ticket-types mt-3">
                                <label class="pr-4 mb-1">Current Status</label>
                                <div class="ticket-type-options d-flex align-items-center ">
                                    <div class="ticket-type Gender1 active w-600 fs-6 ">
                                        Not Started
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6">
                                        Beginner</div>
                                    <div class="ticket-type Gender1 w-600 fs-6 ">
                                        Practitioner
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6">
                                        Proficient</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button href=""
                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                </form>
            </div>
        </div>
        <div class="tab-pane fade" id="IDPs" role="tabpanel" aria-labelledby="myreview-tab">
            <div class="addRecord-form">
                <form action="">


                    <div class="row">
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Activities Planned
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Activities Planned" name="" value="">
                        </div>
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Comments
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Comments" name="" value="">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 ">
                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                            <select class="form-select  d-block " id="Social-Media" name="">

                                <option value="" selected="">Select</option>
                                <option value="">Weekly</option>
                                <option value="">Monthly</option>
                                <option value="">Yearly</option>
                            </select>
                        </div>
                        <div class="col-xl-9">
                            <div class="custom-gender-group ticket-types mt-3">
                                <label class="pr-4 mb-1">Current Status</label>
                                <div class="ticket-type-options d-flex align-items-center ">
                                    <div class="ticket-type Gender1 active w-600 fs-6 ">
                                        Not Started
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6">
                                        Beginner</div>
                                    <div class="ticket-type Gender1 w-600 fs-6 ">
                                        Practitioner
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6">
                                        Proficient</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button href=""
                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                </form>
            </div>
        </div>
        <div class="tab-pane fade" id="IAPs" role="tabpanel" aria-labelledby="myreview-tab">
            <div class="addRecord-form">
                <form action="">


                    <div class="row">
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Activities Planned
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Activities Planned" name="" value="">
                        </div>
                        <div class="col-12">
                            <label for="" class="mb-2 mt-3">Comments
                            </label>
                            <input type="text" class="form-control updateHovewr " id=""
                                placeholder="Type Comments" name="" value="">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 ">
                            <label for="basic-url" class=" mt-3">Tracking Frequency</label>
                            <select class="form-select  d-block " id="Social-Media" name="">

                                <option value="" selected="">Select</option>
                                <option value="">Weekly</option>
                                <option value="">Monthly</option>
                                <option value="">Yearly</option>
                            </select>
                        </div>
                        <div class="col-xl-9">
                            <div class="custom-gender-group ticket-types mt-3">
                                <label class="pr-4 mb-1">Current Status</label>
                                <div class="ticket-type-options d-flex align-items-center ">
                                    <div class="ticket-type Gender1 active w-600 fs-6 ">
                                        Not Started
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6">
                                        Beginner</div>
                                    <div class="ticket-type Gender1 w-600 fs-6 ">
                                        Practitioner
                                    </div>
                                    <div class="ticket-type Gender1  w-600  fs-6">
                                        Proficient</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button href=""
                        class="default-btn mb-1 text-center d-block m-0  w-250p float-end mt-5">Create</button>
                </form>
            </div>
        </div>

    </div>


</div>