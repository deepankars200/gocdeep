@extends('frontend.layout.master_layout_user')
@section('main-content')
    @php
        $dependantsCount = $dependants->count();
    @endphp
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mt-2">
            <h1 class="mb-0">My Dependants</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">My Dependants</a>

                </div>
            </div>
        </div>
        <div class="card-body ps-0 pe-0">

        </div>
        <div class="col-md-12">
            <div class="tab-content">
                <div class="row">
                    <div class="col-lg-12">
                        <ul class="nav nav-tabs nav-css" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="dependant1-tab" data-bs-toggle="tab" href="#dependant1"
                                    role="tab" aria-controls="dependant1" aria-selected="true">Dependant 1</a>
                            </li>
                            <li class="nav-item" role="presentation" id="addMoreTab">
                                <a class="nav-link" id="addMore-tab" href="#" role="tab">Add More
                                    <i class="fa fa-plus ms-2"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="tab-pane fade active show" id="dependant1" role="tabpanel" aria-labelledby="myreview-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded ">
                        <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Quod quam doloribus ducimus asperiores perferendis omnis quidem debitis nobis!
                            Consectetur, nulla.</p>
                    </div>
                    <div class="card mb-4 border-0 mt-4">


                        <div class="card-body border-0 p-0">
                            <div class="row ">
                                <div class="col-xl-3 col-lg-3 position-relative he-180">
                                    <h5 class="mb-4 text-center">Profile Photo</h5>
                                    <div class=" h-148">
                                        <div class="">
                                            <div class="circle1">
                                                <img class="profile-pic1"
                                                    src="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[0]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}">
                                            </div>
                                            <div class="p-image1 cursor-pointer ">
                                                <i class="fa fa-camera upload-button1 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input id="image-userNGform1" class="file-upload1" type="file"
                                                    accept="image/*"
                                                    value="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[0]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span>
                                            <span>{{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : '____' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span>
                                            <span>{{ $dependantsCount > 0 && isset($dependants[0]->created_at) ? $dependants[0]->dependant_id : '__/__/__' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>{{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->updated_at : '__/__/__' }}</span>
                                        </p>

                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Overall Profile Completion (%)</h5>

                                    <div class="chart-over-all-report ps-0">

                                        <div class="chart-inner2">
                                            <canvas id="BA-chart-job-error" width="150" height="150"
                                                style="width: 150px; height: 142px;"></canvas>
                                        </div>

                                        <p class="text-center mt-4 pt-1 fs-6">Profile Completed (25%)</p>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3 h-100 ">
                                    <h5 class="mb-4 text-center">Section Wise Completion (%)</h5>
                                    <div class="d-flex flex-column justify-content-evenly h-100 bar-graph-dependant">

                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Personal Information</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-75" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Emergency Contacts</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Govt. ID Numbers</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-25" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Special Challenges</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-35" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Allergy Details</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Shareable QR</h5>
                                    <div class="card border-0 h-100">
                                        <div class="card-body">


                                            <div class="text-center d-flex flex-column justify-content-end align-items-center mt-4 pt-2"
                                                id="no-address">
                                                <img class="mt-2 mb-4"
                                                    src="{{ asset('assets-frontend/img/qr-code-svgrepo-com.svg') }}"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:85px;height:85px">
                                                </img>
                                                <p class="mt-2 mb-1">Feature Coming Soon .</p>
                                                <p class="text-muted mb-0 fs-13">We are building this for you. Stay tuned.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                    <div class="card mb-4" id="personalInfoCard1">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails1">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="userNGform1"
                                data-dependant-id="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }}">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name-d1"placeholder="Enter Your Name"
                                            name="dependant_name"
                                            value="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_name) ? $dependants[0]->dependant_name : null }}">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="your_relation_with_dependant">


                                            <option value=""
                                                {{ $dependantsCount < 0 || !isset($dependants[0]->your_relation_with_dependant) ? 'selected' : null }}>
                                                Select Relation</option>
                                            <option value="Mother"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Mother' ? 'selected' : null }}>
                                                Mother</option>
                                            <option value="Father"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Father' ? 'selected' : null }}>
                                                Father</option>
                                            <option value="Grandfather"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Grandfather' ? 'selected' : null }}>
                                                Grandfather</option>
                                            <option value="Legal Guardian"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Legal Guardian' ? 'selected' : null }}>
                                                Legal Guardian</option>
                                            <option value="Sibling"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Sibling' ? 'selected' : null }}>
                                                Sibling</option>
                                            <option value="Other Family Member"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Other Family Member' ? 'selected' : null }}>
                                                Other Family Member</option>
                                            <option value="Caregiver"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Caregiver' ? 'selected' : null }}>
                                                Caregiver</option>
                                            <option value="Special Educator"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Special Educator' ? 'selected' : null }}>
                                                Special Educator</option>
                                            <option value="Therapist"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Therapist' ? 'selected' : null }}>
                                                Therapist</option>
                                            <option value="Other"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->your_relation_with_dependant)) && $dependants[0]->your_relation_with_dependant == 'Other' ? 'selected' : null }}>
                                                Other (Pls mention)</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="dependant_dob"
                                                value="{{ $dependantsCount > 0 || isset($dependants[0]->dependant_dob) ? $dependants[0]->dependant_dob : null }}">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="dependant_blood_group">

                                            <option value="O+"
                                                {{ $dependantsCount < 0 || !isset($dependants[0]->dependant_blood_group) || $dependants[0]->dependant_blood_group == 'O+' ? 'selected' : null }}>
                                                O+</option>
                                            <option value="O-"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'O-' ? 'selected' : null }}>
                                                O-</option>
                                            <option value="B+"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'B+' ? 'selected' : null }}>
                                                B+</option>
                                            <option value="B-"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'B-' ? 'selected' : null }}>
                                                B-</option>
                                            <option value="A+"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'A+' ? 'selected' : null }}>
                                                A+</option>
                                            <option value="A-"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'A-' ? 'selected' : null }}>
                                                A-</option>
                                            <option value="AB+"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'AB+' ? 'selected' : null }}>
                                                AB+</option>
                                            <option value="AB-"
                                                {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_blood_group)) && $dependants[0]->dependant_blood_group == 'AB-' ? 'selected' : null }}>
                                                AB-</option>

                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ $dependantsCount < 0 || !isset($dependants[0]->dependant_gender) || $dependants[0]->dependant_gender == 'Prefer not to say' || !$dependants[0]->dependant_gender ? 'active' : null }}"
                                                    data-opt-value="Prefer not to say">
                                                    Prefer not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_gender)) && $dependants[0]->dependant_gender == 'Male' ? 'active' : null }}"
                                                    data-opt-value="Male">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_gender)) && $dependants[0]->dependant_gender == 'Female' ? 'active' : null }}"
                                                    data-opt-value="Female">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ ($dependantsCount > 0 || isset($dependants[0]->dependant_gender)) && $dependants[0]->dependant_gender == 'Other' ? 'active' : null }}"
                                                    data-opt-value="Other">
                                                    Other</div>
                                                <input id="dependantgender1" type="hidden" name="dependant_gender"
                                                    value="{{ $dependants[0]->dependant_gender ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button id="cancelPersonalInfo1" type="button"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button id="savePersonalInfo1" type="submit"
                                        class="btn default-btn py-2 m-2 d-none">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card mb-4 EmergencyInfoCard1">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Emergency Contacts </span>
                            <a href="#" id="emergencyDetails1">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="emergencyDetails1">
                                @forelse ($dependants[0]->emergency_contacts as $index => $item)
                                    <div class="custom-form-group row emergency-contact"
                                        id="EmergencyRow{{ $index + 1 }}">
                                        <input type="hidden" name="dec_id" value="{{ $item->dec_id ?? '' }}">
                                        <div class="col-xl-3 col-lg-12">
                                            <label class="mb-1 mt-3">Name</label>
                                            <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                disabled id="dec_name" name="dec_name"
                                                value="{{ $item->dec_name ?? '' }}" placeholder="Enter Your Name">
                                        </div>
                                        <div class="col-xl-7 col-lg-10 emergencyDetailsField{{ $index + 1 }}">
                                            <div class="row">
                                                <div class="col-xl-4 col-lg-4 ps-0">
                                                    <label class="mb-1 mt-3">Phone No.</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dec_phone_number"
                                                        value="{{ $item->dec_phone_number ?? '' }}"
                                                        placeholder="Enter Your Number">
                                                </div>
                                                <div class="col-xl-4 col-lg-4">
                                                    <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dec_additional_phone_number"
                                                        value="{{ $item->dec_additional_phone_number ?? '' }}"
                                                        placeholder="Enter Additional Number">
                                                </div>
                                                <div class="col-xl-4 col-lg-4 pe-0">
                                                    <label class="mb-1 mt-3">Relationship with Dependant</label>
                                                    <select
                                                        class="form-select js-example-templating d-block cursor-not-allowed"
                                                        disabled name="dec_relationship_with_dependant">
                                                        <option value="" selected>Select Relation</option>
                                                        @foreach (['Mother', 'Father', 'Grandfather', 'Legal Guardian', 'Sibling', 'Other Family Member', 'Caregiver', 'Special Educator', 'Therapist', 'Other'] as $relation)
                                                            <option value="{{ $relation }}"
                                                                {{ $item->dec_relationship_with_dependant == $relation ? 'selected' : '' }}>
                                                                {{ $relation }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-2 col-lg-2 col-md-4 mt-auto">
                                            <div
                                                class="wyeooie w-100 d-flex he-50 justify-content-between gap-2 align-items-center">
                                                @if ($loop->last)
                                                    <span id="addMoreEmergency{{ $index + 1 }}"
                                                        class="cursor-pointer cursor-not-allowed kjbobwq w-100 d-flex align-items-center justify-content-center he-50">
                                                        <i class="fa fa-plus me-3"></i>Add Another
                                                    </span>
                                                @endif

                                                @if (!$loop->last)
                                                    <span
                                                        class="add-more5 kjbobwq  w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i
                                                            class="fa fa-plus me-2"></i>Add </span>
                                                    <span
                                                        class="remove5 kjbobwq  w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i
                                                            class="fa fa-minus me-2"></i>Remove</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    {{-- Initial one row if no emergency contact exists --}}
                                    <div class="custom-form-group row emergency-contact" id="EmergencyRow1">
                                        <input type="hidden" value="" name="dec_id">
                                        <div class="col-xl-3 col-lg-12">
                                            <label class="mb-1 mt-3">Name</label>
                                            <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                disabled name="dec_name" placeholder="Enter Your Name" value="">
                                        </div>
                                        <div class="col-xl-7 col-lg-10 emergencyDetailsField1">
                                            <div class="row">
                                                <div class="col-xl-4 col-lg-4 ps-0">
                                                    <label class="mb-1 mt-3">Phone No.</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dec_phone_number" placeholder="Enter Your Number"
                                                        value="">
                                                </div>
                                                <div class="col-xl-4 col-lg-4">
                                                    <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dec_additional_phone_number"
                                                        placeholder="Enter Additional Number" value="">
                                                </div>
                                                <div class="col-xl-4 col-lg-4 pe-0">
                                                    <label class="mb-1 mt-3">Relationship with Dependant</label>
                                                    <select
                                                        class="form-select js-example-templating d-block cursor-not-allowed"
                                                        disabled name="dec_relationship_with_dependant">
                                                        <option value="" selected>Select Relation</option>
                                                        @foreach (['Mother', 'Father', 'Grandfather', 'Legal Guardian', 'Sibling', 'Other Family Member', 'Caregiver', 'Special Educator', 'Therapist', 'Other'] as $relation)
                                                            <option value="{{ $relation }}">{{ $relation }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-2 col-lg-2 col-md-4 mt-auto">
                                            <div class="cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                id="addMoreEmergency1">
                                                <span
                                                    class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50">
                                                    <i class="fa fa-plus me-3"></i>Add More
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}


                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo1"
                                    onclick="saveEmergencyInfo1({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }})"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers1">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo1">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="cardContainer1">
                                <div class="row  govt-id-proofs" id="chooseCard1">
                                    <div class="col-xl-5 col-lg-4 col-md-6">
                                        <input type="hidden" value="" name="dgi_id">
                                        <label for="lastName" class="mb-1 mt-3">Choose Card </label>
                                        <input type="text" name="dgi_govt_id_name"
                                            class="cursor-not-allowed form-control" list="CardName" disabled="disabled"
                                            placeholder="Choose any Card or type ">
                                        <datalist id="CardName">
                                            <option value="Aadhaar (INDIA)">
                                            <option value="Disability ID (UDID - India)">
                                            <option value="Ayushman Bharat Health Account (ABHA - India)">

                                        </datalist>

                                    </div>
                                    <div class="col-xl-5 col-lg-5 col-md-6">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Id Number</label>
                                            <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled"
                                                id="Dob"placeholder="Enter the selected Id number"
                                                name="dgi_govt_id_number" value="">
                                        </div>
                                    </div>
                                    <div
                                        class="col-xl-2 col-lg-3 col-md-4 mt-auto addMoreIdBtns d-flex justify-content-between align-items-center gap-2">
                                        <div class=" jldanljuqef cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-center align-items-center gap-2"
                                            id="addMoreId1"><span
                                                class="kjbobwq  w-100 d-flex he-50 justify-content-center align-items-center">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>
                                </div>

                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn1"
                                    onclick="saveGovtIdInfoBtn1({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }})"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4" id="uniqueChallenges1">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo1">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm1">
                                @csrf
                                <div class="">

                                    <div class="row formRow1 special-challenges-remark" id="formContainer1">
                                        <div class="col-xl-5 col-lg-5">
                                            <input type="hidden" value="" name="dsc_id">
                                            <label for="lastName" class="mb-1 ">Select Challenges</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                id="Relationship"disabled="disabled" name="dsc_special_challanges_name">

                                                <option value="" selected="">Select Challenge</option>
                                                <option value="Communication Challenges" disabled
                                                    class="bg-light-blue text-dark w-600">
                                                    Communication Challenges</option>

                                                <option value="Non-verbal">Non-verbal</option>
                                                <option value="Limited Vocabulary">Limited Vocabulary</option>
                                                <option value="Echolalia(Repeating words)">Echolalia(Repeating words)
                                                </option>
                                                <option value="Difficulty following instructions">Difficulty following
                                                    instructions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Behavioral Challenges</option>
                                                <option value="Aggression">Aggression</option>
                                                <option value="Self-harm tendencies">Self-harm tendencies</option>
                                                <option value="Anxiety/Panic attacks">Anxiety/Panic attacks</option>
                                                <option value="Sensory-seeking behaviors">Sensory-seeking behaviors
                                                </option>
                                                <option value="Difficulty with transitions">Difficulty with transitions
                                                </option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Motor & coordination Challenges</option>
                                                <option
                                                    value="Difficulty with fine motor skills(e.g., writing,
                                                    tying shoelaces)">
                                                    Difficulty with fine motor skills(e.g., writing,
                                                    tying shoelaces)</option>
                                                <option value="Poor balance or coordination">Poor balance or coordination
                                                </option>
                                                <option
                                                    value="Challenges with gross motor skills(e.g., walking,
                                                    jumping)">
                                                    Challenges with gross motor skills(e.g., walking,
                                                    jumping)</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Cognitive Challenges</option>
                                                <option value="Learning difficulties">Learning difficulties</option>
                                                <option value="Short attention span">Short attention span</option>
                                                <option value="Difficulty processing information">Difficulty processing
                                                    information</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Sensory Sensitivities</option>
                                                <option value="Hypersensitivity to sounds">Hypersensitivity to sounds
                                                </option>
                                                <option value="Hypersensitivity to textures(Clothes,food)">Hypersensitivity
                                                    to textures(Clothes,food)</option>
                                                <option value="Sensitivity to bright lights">Sensitivity to bright lights
                                                </option>
                                                <option value="Avoid certain smells/tastes">Avoid certain smells/tastes
                                                </option>
                                                <option value="Other">Other</option>
                                            </select>

                                        </div>
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Remarks If Any
                                            </label>
                                            <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled" name="dsc_remarks"
                                                placeholder="Enter any additional challenges"></Textarea>

                                        </div>
                                        <div class="col-xl-2 col-lg-2 mt-auto">
                                            <div class=" bhubfe  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                id="addMoreDescription1"><span
                                                    class="kjbobwq cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                    <i class="fa fa-plus me-3"></i>Add
                                                    More</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelMobileInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn1"
                                    onclick="saveSpecialChallengesBtn1({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }})"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard1">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details</span>
                            <p class="cursor-pointer" id="AllergyInfoEditBtn1">Edit</p>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm11">
                                @csrf
                                <div class="">
                                    <div class="row formRow11">

                                        <div class="col-xl-6 ">
                                            <input type="hidden" value="" name="dad_id">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" id="foodAllergy1" name="dad_food_allergy_name"
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies  ">
                                            <datalist id="AllergyName">
                                                <option value="Dairy"></option>
                                                <option value="Nuts"></option>
                                                <option value="Gluten"></option>
                                                <option value="Eggs"></option>
                                                <option value="Soy"></option>
                                                <option value="Seafood"></option>

                                            </datalist>


                                        </div>
                                        <div class="col-xl-6 d-flex align-items-center mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies(If any)</label>

                                            <input id="medicationAllergy1"
                                                class="form-control updateHovewr cursor-not-allowed" rows="2"
                                                name="dad_medication_allergy_name" disabled="disabled"
                                                placeholder="Enter Medication Allergies">

                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies </label>
                                                <input type="text" id="enviormentAllergy1"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" placeholder="Enter the environmental allergies"
                                                    name="dad_enviormental_allergy_name" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="dad_reaction_type" class="mb-1 mt-3">Reaction Type
                                            </label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="reactionType1" name="dad_reaction_type ">

                                                <option value="" selected="">Select Reaction</option>
                                                <option value="">Mild</option>
                                                <option value="">Moderate</option>
                                                <option value="">Severe</option>


                                            </select>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of Exposure
                                                </label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="firstResponse1"placeholder="Enter First Response in Case of Exposure "
                                                    name="dad_first_response" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>

                                    </div>
                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn1"
                                    onclick="saveAllergyInfoBtn1({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }})"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->


                </div>
                <div class="tab-pane fade " id="dependant2" role="tabpane" aria-labelledby="myreview-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                        <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Lorem ipsum dolor sit amet
                            consectetur
                            adipisicing elit. Quod quam doloribus ducimus asperiores perferendis omnis quidem debitis nobis!
                            Consectetur, nulla.</p>
                    </div>
                    <div class="card mb-4 border-0 mt-4">


                        <div class="card-body border-0 p-0">
                            <div class="row ">
                                <div class="col-xl-3 col-lg-3 position-relative he-180">
                                    <h5 class="mb-4 text-center">Profile Photo</h5>
                                    <div class=" h-148">
                                        <div class="">
                                            <div class="circle2">
                                                <img class="profile-pic2"
                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}">

                                            </div>
                                            <div class="p-image2 cursor-pointer ">
                                                <i class="fa fa-camera upload-button2 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input class="file-upload2" type="file" accept="image/*" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span> <span>232</span></p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span> <span>23-march-2020</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>23-June-2020</span>
                                        </p>

                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Overall Profile Completion (%)</h5>

                                    <div class="chart-over-all-report ps-0">

                                        <div class="chart-inner2">
                                            <canvas id="BA-chart-job-error2" width="165" height="165"
                                                style="width: 165px; height: 165px;"></canvas>
                                        </div>

                                        <p class="text-center mt-4 pt-1">Profile Completed (25%)</p>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3 h-100 ">
                                    <h5 class="mb-4 text-center">Section Wise Completion (%)</h5>
                                    <div class="d-flex flex-column justify-content-evenly h-100 bar-graph-dependant">

                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Personal Information</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-75" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Emergency Contacts</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Govt. ID Numbers</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-25" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Special Challenges</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-35" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Allergy Details</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Shareable QR</h5>
                                    <div class="card border-0 h-100">
                                        <div class="card-body">


                                            <div class="text-center d-flex flex-column justify-content-end align-items-center mt-4 pt-2"
                                                id="no-address">
                                                <img class="mt-2 mb-4"
                                                    src="{{ asset('assets-frontend/img/qr-code-svgrepo-com.svg') }}"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:85px;height:85px">
                                                </img>
                                                <p class="mt-2 mb-1">Feature Coming Soon .</p>
                                                <p class="text-muted mb-0 fs-13">We are building this for you. Stay tuned.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                    {{-- <div class="card mb-4" id="BasicDetails2">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Profile Photo </span>
                            <a href="#" id="editBasicDetails2">Edit</a>
                        </div>
                        <div class="card-body ">
                            <div class="row ">
                                <div class="col-xl-3 position-relative he-180">
                                    <div class="row h-100">
                                        <div class="small-12 medium-2 large-2 columns">
                                            <div class="circle2">
                                                <img class="profile-pic2"
                                                    src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg">

                                            </div>
                                            <div class="p-image2 cursor-pointer cursor-not-allowed">
                                                <i class="fa fa-camera upload-button2 me-2"></i>Upload Image
                                                <input class="file-upload2" type="file" accept="image/*" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div> --}}
                    <div class="card mb-4" id="personalInfoCard2">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails2">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="userNGform2">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name"placeholder="Enter Your Name"
                                            name="Name" value="">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="Relationship">


                                            <option value="" selected="">Select Relation</option>
                                            <option value="">Mother</option>
                                            <option value="">Father</option>
                                            <option value="">Grandfather</option>
                                            <option value="">Legal Guardian</option>
                                            <option value="">Sibling</option>
                                            <option value="">Other Family Member</option>
                                            <option value="">Caregiver</option>
                                            <option value="">Special Educator</option>
                                            <option value="">Therapist</option>
                                            <option value="">Other (Pls mention)</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="Date of Birth" value="">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="Relationship">

                                            <option value="" selected="">O+</option>
                                            <option value="">O-</option>
                                            <option value="">B+</option>
                                            <option value="">B-</option>
                                            <option value="">A+</option>
                                            <option value="">A-</option>
                                            <option value="">AB+</option>
                                            <option value="">AB-</option>


                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 active w-600 fs-6 cursor-not-allowed">
                                                    Prefer not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                    Other</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button type="button" id="cancelPersonalInfo2"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button type="submit" id="savePersonalInfo2" onclick="savePersonalInfo2()"
                                        class="btn default-btn py-2 m-2 d-none">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card mb-4 EmergencyInfoCard2">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Emergency Contacts </span>
                            <a href="#" id="emergencyDetails2">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="emergencyDetails2">

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row " id="EmergencyRow2">
                                    <div class="col-xl-3 col-lg-12">
                                        <label for="Name" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name"placeholder="Enter Your Name"
                                            name="Name" value="">
                                    </div>
                                    <div class="col-xl-7 col-lg-10 emergencyDetailsField2">
                                        <div class="row">
                                            <div class="col-xl-4">
                                                <label for="PNumber" class="mb-1 mt-3 ">Phone No.</label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="Name"placeholder="Enter Your Number"
                                                    name="PNumber" value="">
                                            </div>
                                            <div class="col-xl-4">
                                                <label for="PNumber" class="mb-1 mt-3 ">Additional Phone No.(If
                                                    any)</label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Name"placeholder="Enter Additional Number" name="PNumber"
                                                    value="">
                                            </div>
                                            <div class="col-xl-4">
                                                <label for="lastName" class="mb-1 mt-3">Relationship with Dependant
                                                </label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    disabled="disabled" id="Relationship" name="Relationship">

                                                    <option value="" selected="">Select Relation</option>
                                                    <option value="">Mother</option>
                                                    <option value="">Father</option>
                                                    <option value="">Grandfather</option>
                                                    <option value="">Legal Guardian</option>
                                                    <option value="">Sibling</option>
                                                    <option value="">Other Family Member</option>
                                                    <option value="">Caregiver</option>
                                                    <option value="">Special Educator</option>
                                                    <option value="">Therapist</option>
                                                    <option value="">Other (Pls mention)</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-4 mt-auto">
                                        <div class=" wyeooie2 cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                            id="addMoreEmergency2"><span
                                                class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>




                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo2" onclick="saveEmergencyInfo2()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers2">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo2">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="userEmailform">
                                <div class="row" id="chooseCard2">
                                    <div class="col-xl-5 col-lg-4 col-md-6">
                                        <label for="lastName" class="mb-1 mt-3">Choose Card </label>
                                        <input type="text" name="CardName  " class="cursor-not-allowed form-control"
                                            list="CardName" disabled="disabled" placeholder="Choose any Card or type ">
                                        <datalist id="CardName">
                                            <option value="Aadhaar (INDIA)">
                                            <option value="Disability ID (UDID - India)">
                                            <option value="Ayushman Bharat Health Account (ABHA - India)">

                                        </datalist>

                                    </div>
                                    <div class="col-xl-5 col-lg-5 col-md-6">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Id Number</label>
                                            <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled"
                                                id="Dob"placeholder="Enter the selected Id number" name=""
                                                value="">
                                        </div>
                                    </div>
                                    <div
                                        class="col-xl-2 col-lg-3 col-md-4 mt-auto addMoreIdBtns d-flex justify-content-between align-items-center gap-2">
                                        <div class=" jldanljuqef2 cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-center align-items-center gap-2"
                                            id="addMoreId2"><span
                                                class="kjbobwq  w-100 d-flex he-50 justify-content-center align-items-center">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>
                                </div>

                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn2" onclick="saveGovtIdInfoBtn2()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4" id="uniqueChallenges2">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo2">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm2">
                                @csrf
                                <div class="">

                                    <div class="row formRow2" id="formContainer2">
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Select Challenges</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                id="Relationship"disabled="disabled" name="Relationship">

                                                <option value="" selected="">Select Challenge</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Communication Challenges</option>

                                                <option value="">Non-verbal</option>
                                                <option value="">Limited Vocabulary</option>
                                                <option value="">Echolalia(Repeating words)</option>
                                                <option value="">Difficulty following instructions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Behavioral Challenges</option>
                                                <option value="">Aggression</option>
                                                <option value="">Self-harm tendencies</option>
                                                <option value="">Anxiety/Panic attacks</option>
                                                <option value="">Sensory-seeking behaviors</option>
                                                <option value="">Difficulty with transitions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Motor & coordination Challenges</option>
                                                <option value="">Difficulty with fine motor skills(e.g., writing,
                                                    tying shoelaces)</option>
                                                <option value="">poor balance or coordination</option>
                                                <option value="">Challenges with gross motor skills(e.g., walking,
                                                    jumping)</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Cognitive Challenges</option>
                                                <option value="">Learning difficulties</option>
                                                <option value="">Short attention span</option>
                                                <option value="">Difficulty processing information</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Sensory Sensitivities</option>
                                                <option value="">Hypersensitivity to sounds</option>
                                                <option value="">Hypersensitivity to textures(Clothes,food)</option>
                                                <option value="">Sensitivity to bright lights </option>
                                                <option value="">Avoid certain smells/tastes </option>
                                                <option value="">Other</option>
                                            </select>

                                        </div>
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Remarks If Any
                                            </label>
                                            <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                placeholder="Enter any additional challenges"></Textarea>

                                        </div>
                                        <div class="col-xl-2 col-lg-2 mt-auto">
                                            <div class=" bhubfe2  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                id="addMoreDescription2"><span
                                                    class="kjbobwq cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                    <i class="fa fa-plus me-3"></i>Add
                                                    More</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelMobileInfoBtn2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn2" onclick="saveSpecialChallengesBtn2()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard2">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details </span>
                            <a href="#" id="AllergyInfoEditBtn2">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm22">
                                @csrf
                                <div class="" id="formContainer22">
                                    <div class="row formRow22">

                                        <div class="col-xl-6 ">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" name="AllergyName  "
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies  ">
                                            <datalist id="AllergyName">
                                                <option value="Dairy"></option>
                                                <option value="Nuts"></option>
                                                <option value="Gluten"></option>
                                                <option value="Eggs"></option>
                                                <option value="Soy"></option>
                                                <option value="Seafood"></option>

                                            </datalist>


                                        </div>
                                        <div class="col-xl-6 d-flex align-items-center mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies(If any)</label>

                                            <input class="form-control updateHovewr cursor-not-allowed" rows="2"
                                                disabled="disabled" placeholder="Enter Medication Allergies">

                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies </label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Dob"placeholder="Enter the environmental allergies"
                                                    name="" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="ReactionType " class="mb-1 mt-3">Reaction Type
                                            </label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="ReactionType " name="Reaction_Type ">

                                                <option value="" selected="">Select Reaction</option>
                                                <option value="">Mild</option>
                                                <option value="">Moderate</option>
                                                <option value="">Severe</option>


                                            </select>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of Exposure
                                                </label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Dob"placeholder="Enter First Response in Case of Exposure "
                                                    name="" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>

                                    </div>
                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn2" onclick="saveAllergyInfoBtn2()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->


                </div>
                <div class="tab-pane fade " id="dependant3" role="tabpanel" aria-labelledby="myreview-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                        <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Lorem ipsum dolor sit amet
                            consectetur
                            adipisicing elit. Quod quam doloribus ducimus asperiores perferendis omnis quidem debitis nobis!
                            Consectetur, nulla.</p>
                    </div>
                    <div class="card mb-4 border-0 mt-4">


                        <div class="card-body border-0 p-0">
                            <div class="row ">
                                <div class="col-xl-3 col-lg-3 position-relative he-180">
                                    <h5 class="mb-4 text-center">Profile Photo</h5>
                                    <div class=" h-148">
                                        <div class="">
                                            <div class="circle3">
                                                <img class="profile-pic3"
                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}">

                                            </div>
                                            <div class="p-image3 cursor-pointer ">
                                                <i class="fa fa-camera upload-button3 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input class="file-upload3" type="file" accept="image/*" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span> <span>232</span></p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span> <span>23-march-2020</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>23-June-2020</span>
                                        </p>

                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Overall Profile Completion (%)</h5>

                                    <div class="chart-over-all-report ps-0">

                                        <div class="chart-inner2">
                                            <canvas id="BA-chart-job-error3" width="165" height="165"
                                                style="width: 165px; height: 165px;"></canvas>
                                        </div>

                                        <p class="text-center mt-4 pt-1">Profile Completed (25%)</p>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3 h-100 ">
                                    <h5 class="mb-4 text-center">Section Wise Completion (%)</h5>
                                    <div class="d-flex flex-column justify-content-evenly h-100 bar-graph-dependant">

                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Personal Information</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-75" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Emergency Contacts</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Govt. ID Numbers</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-25" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Special Challenges</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-35" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Allergy Details</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Shareable QR</h5>
                                    <div class="card border-0 h-100">
                                        <div class="card-body">


                                            <div class="text-center d-flex flex-column justify-content-end align-items-center mt-4 pt-2"
                                                id="no-address">
                                                <img class="mt-2 mb-4"
                                                    src="{{ asset('assets-frontend/img/qr-code-svgrepo-com.svg') }}"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:85px;height:85px">
                                                </img>
                                                <p class="mt-2 mb-1">Feature Coming Soon .</p>
                                                <p class="text-muted mb-0 fs-13">We are building this for you. Stay tuned.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>

                    <div class="card mb-4" id="personalInfoCard3">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails3">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="userNGform3">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name"placeholder="Enter Your Name"
                                            name="Name" value="">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant
                                        </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="Relationship">


                                            <option value="" selected="">Select Relation</option>
                                            <option value="">Mother</option>
                                            <option value="">Father</option>
                                            <option value="">Grandfather</option>
                                            <option value="">Legal Guardian</option>
                                            <option value="">Sibling</option>
                                            <option value="">Other Family Member</option>
                                            <option value="">Caregiver</option>
                                            <option value="">Special Educator</option>
                                            <option value="">Therapist</option>
                                            <option value="">Other (Pls mention)</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="Date of Birth"
                                                value="">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="Relationship">

                                            <option value="" selected="">O+</option>
                                            <option value="">O-</option>
                                            <option value="">B+</option>
                                            <option value="">B-</option>
                                            <option value="">A+</option>
                                            <option value="">A-</option>
                                            <option value="">AB+</option>
                                            <option value="">AB-</option>


                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 active w-600 fs-6 cursor-not-allowed">
                                                    Prefer not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                    Other</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button type="button" id="cancelPersonalInfo3"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button type="submit" id="savePersonalInfo3" onclick="savePersonalInfo3()"
                                        class="btn default-btn py-2 m-2 d-none">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card mb-4 EmergencyInfoCard3">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Emergency Contacts </span>
                            <a href="#" id="emergencyDetails3">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="emergencyDetails3">

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row " id="EmergencyRow3">
                                    <div class="col-xl-3 col-lg-12">
                                        <label for="Name" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name"placeholder="Enter Your Name"
                                            name="Name" value="">
                                    </div>
                                    <div class="col-xl-7 col-lg-10 emergencyDetailsField3">
                                        <div class="row">
                                            <div class="col-xl-4">
                                                <label for="PNumber" class="mb-1 mt-3 ">Phone No.</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="Name"placeholder="Enter Your Number"
                                                    name="PNumber" value="">
                                            </div>
                                            <div class="col-xl-4">
                                                <label for="PNumber" class="mb-1 mt-3 ">Additional Phone No.(If
                                                    any)</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Name"placeholder="Enter Additional Number" name="PNumber"
                                                    value="">
                                            </div>
                                            <div class="col-xl-4">
                                                <label for="lastName" class="mb-1 mt-3">Relationship with Dependant
                                                </label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    disabled="disabled" id="Relationship" name="Relationship">

                                                    <option value="" selected="">Select Relation</option>
                                                    <option value="">Mother</option>
                                                    <option value="">Father</option>
                                                    <option value="">Grandfather</option>
                                                    <option value="">Legal Guardian</option>
                                                    <option value="">Sibling</option>
                                                    <option value="">Other Family Member</option>
                                                    <option value="">Caregiver</option>
                                                    <option value="">Special Educator</option>
                                                    <option value="">Therapist</option>
                                                    <option value="">Other (Pls mention)</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-4 mt-auto">
                                        <div class=" wyeooie3 cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                            id="addMoreEmergency3"><span
                                                class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>




                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo3" onclick="saveEmergencyInfo3()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers3">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo3">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="userEmailform">
                                <div class="row" id="chooseCard3">
                                    <div class="col-xl-5 col-lg-4 col-md-6">
                                        <label for="lastName" class="mb-1 mt-3">Choose Card </label>
                                        <input type="text" name="CardName  "
                                            class="cursor-not-allowed form-control" list="CardName"
                                            disabled="disabled" placeholder="Choose any Card or type ">
                                        <datalist id="CardName">
                                            <option value="Aadhaar (INDIA)">
                                            <option value="Disability ID (UDID - India)">
                                            <option value="Ayushman Bharat Health Account (ABHA - India)">

                                        </datalist>

                                    </div>
                                    <div class="col-xl-5 col-lg-5 col-md-6">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Id Number</label>
                                            <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled"
                                                id="Dob"placeholder="Enter the selected Id number" name=""
                                                value="">
                                        </div>
                                    </div>
                                    <div
                                        class="col-xl-2 col-lg-3 col-md-4 mt-auto addMoreIdBtns d-flex justify-content-between align-items-center gap-2">
                                        <div class=" jldanljuqef3 cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-center align-items-center gap-2"
                                            id="addMoreId3"><span
                                                class="kjbobwq  w-100 d-flex he-50 justify-content-center align-items-center">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>
                                </div>

                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn3" onclick="saveGovtIdInfoBtn3()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4" id="uniqueChallenges3">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo3">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm3">
                                @csrf
                                <div class="">

                                    <div class="row formRow3" id="formContainer3">
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Select Challenges</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                id="Relationship"disabled="disabled" name="Relationship">

                                                <option value="" selected="">Select Challenge</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Communication Challenges</option>

                                                <option value="">Non-verbal</option>
                                                <option value="">Limited Vocabulary</option>
                                                <option value="">Echolalia(Repeating words)</option>
                                                <option value="">Difficulty following instructions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Behavioral Challenges</option>
                                                <option value="">Aggression</option>
                                                <option value="">Self-harm tendencies</option>
                                                <option value="">Anxiety/Panic attacks</option>
                                                <option value="">Sensory-seeking behaviors</option>
                                                <option value="">Difficulty with transitions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Motor & coordination Challenges</option>
                                                <option value="">Difficulty with fine motor skills(e.g., writing,
                                                    tying shoelaces)</option>
                                                <option value="">poor balance or coordination</option>
                                                <option value="">Challenges with gross motor skills(e.g., walking,
                                                    jumping)</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Cognitive Challenges</option>
                                                <option value="">Learning difficulties</option>
                                                <option value="">Short attention span</option>
                                                <option value="">Difficulty processing information</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Sensory Sensitivities</option>
                                                <option value="">Hypersensitivity to sounds</option>
                                                <option value="">Hypersensitivity to textures(Clothes,food)</option>
                                                <option value="">Sensitivity to bright lights </option>
                                                <option value="">Avoid certain smells/tastes </option>
                                                <option value="">Other</option>
                                            </select>

                                        </div>
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Remarks If Any
                                            </label>
                                            <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                placeholder="Enter any additional challenges"></Textarea>

                                        </div>
                                        <div class="col-xl-2 col-lg-2 mt-auto">
                                            <div class=" bhubfe3  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                id="addMoreDescription3"><span
                                                    class="kjbobwq cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                    <i class="fa fa-plus me-3"></i>Add
                                                    More</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelMobileInfoBtn3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn3" onclick="saveSpecialChallengesBtn3()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard3">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details </span>
                            <a href="#" id="AllergyInfoEditBtn3">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm33">
                                @csrf
                                <div class="" id="formContainer33">
                                    <div class="row formRow33">

                                        <div class="col-xl-6 ">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" name="AllergyName  "
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies  ">
                                            <datalist id="AllergyName">
                                                <option value="Dairy"></option>
                                                <option value="Nuts"></option>
                                                <option value="Gluten"></option>
                                                <option value="Eggs"></option>
                                                <option value="Soy"></option>
                                                <option value="Seafood"></option>

                                            </datalist>


                                        </div>
                                        <div class="col-xl-6 d-flex align-items-center mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies(If any)</label>

                                            <input class="form-control updateHovewr cursor-not-allowed" rows="2"
                                                disabled="disabled" placeholder="Enter Medication Allergies">

                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies </label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Dob"placeholder="Enter the environmental allergies"
                                                    name="" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="ReactionType " class="mb-1 mt-3">Reaction Type
                                            </label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="ReactionType " name="Reaction_Type ">

                                                <option value="" selected="">Select Reaction</option>
                                                <option value="">Mild</option>
                                                <option value="">Moderate</option>
                                                <option value="">Severe</option>


                                            </select>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of Exposure
                                                </label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Dob"placeholder="Enter First Response in Case of Exposure "
                                                    name="" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>

                                    </div>
                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn3" onclick="saveAllergyInfoBtn3()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->


                </div>
                <div class="tab-pane fade " id="dependant4" role="tabpanel" aria-labelledby="myreview-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                        <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Lorem ipsum dolor sit amet
                            consectetur
                            adipisicing elit. Quod quam doloribus ducimus asperiores perferendis omnis quidem debitis nobis!
                            Consectetur, nulla.</p>
                    </div>
                    <div class="card mb-4 border-0 mt-4">


                        <div class="card-body border-0 p-0">
                            <div class="row ">
                                <div class="col-xl-3 col-lg-3 position-relative he-180">
                                    <h5 class="mb-4 text-center">Profile Photo</h5>
                                    <div class=" h-148">
                                        <div class="">
                                            <div class="circle4">
                                                <img class="profile-pic4"
                                                    src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}">

                                            </div>
                                            <div class="p-image4 cursor-pointer ">
                                                <i class="fa fa-camera upload-button4 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input class="file-upload4" type="file" accept="image/*" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span> <span>232</span></p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span> <span>23-march-2020</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>23-June-2020</span>
                                        </p>

                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Overall Profile Completion (%)</h5>

                                    <div class="chart-over-all-report ps-0">

                                        <div class="chart-inner2">
                                            <canvas id="BA-chart-job-error4" width="165" height="165"
                                                style="width: 165px; height: 165px;"></canvas>
                                        </div>

                                        <p class="text-center mt-4 pt-1">Profile Completed (25%)</p>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3 h-100 ">
                                    <h5 class="mb-4 text-center">Section Wise Completion (%)</h5>
                                    <div class="d-flex flex-column justify-content-evenly h-100 bar-graph-dependant">

                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Personal Information</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-75" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Emergency Contacts</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Govt. ID Numbers</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-25" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Special Challenges</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-35" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        <div class="mb-1">
                                            <p class="mb-0 fs-6">Allergy Details</p>
                                            <div class="progress he-10">
                                                <div class="progress-bar w-55" role="progressbar" aria-valuenow="75"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <h5 class="mb-4 text-center">Shareable QR</h5>
                                    <div class="card border-0 h-100">
                                        <div class="card-body">


                                            <div class="text-center d-flex flex-column justify-content-end align-items-center mt-4 pt-2"
                                                id="no-address">
                                                <img class="mt-2 mb-4"
                                                    src="{{ asset('assets-frontend/img/qr-code-svgrepo-com.svg') }}"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:85px;height:85px">
                                                </img>
                                                <p class="mt-2 mb-1">Feature Coming Soon .</p>
                                                <p class="text-muted mb-0 fs-13">We are building this for you. Stay tuned.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                    <div class="card mb-4" id="personalInfoCard4">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails4">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="userNGform4">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name"placeholder="Enter Your Name"
                                            name="Name" value="">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant
                                        </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="Relationship">


                                            <option value="" selected="">Select Relation</option>
                                            <option value="">Mother</option>
                                            <option value="">Father</option>
                                            <option value="">Grandfather</option>
                                            <option value="">Legal Guardian</option>
                                            <option value="">Sibling</option>
                                            <option value="">Other Family Member</option>
                                            <option value="">Caregiver</option>
                                            <option value="">Special Educator</option>
                                            <option value="">Therapist</option>
                                            <option value="">Other (Pls mention)</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="Date of Birth"
                                                value="">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="Relationship">

                                            <option value="" selected="">O+</option>
                                            <option value="">O-</option>
                                            <option value="">B+</option>
                                            <option value="">B-</option>
                                            <option value="">A+</option>
                                            <option value="">A-</option>
                                            <option value="">AB+</option>
                                            <option value="">AB-</option>


                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 active w-600 fs-6 cursor-not-allowed">
                                                    Prefer not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                    Other</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button type="button" id="cancelPersonalInfo4"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button type="submit" id="savePersonalInfo4" onclick="savePersonalInfo4()"
                                        class="btn default-btn py-2 m-2 d-none">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card mb-4 EmergencyInfoCard4">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Emergency Contacts </span>
                            <a href="#" id="emergencyDetails4">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="emergencyDetails4">

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row " id="EmergencyRow4">
                                    <div class="col-xl-3 col-lg-12">
                                        <label for="Name" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name"placeholder="Enter Your Name"
                                            name="Name" value="">
                                    </div>
                                    <div class="col-xl-7 col-lg-10 emergencyDetailsField4">
                                        <div class="row">
                                            <div class="col-xl-4">
                                                <label for="PNumber" class="mb-1 mt-3 ">Phone No.</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="Name"placeholder="Enter Your Number"
                                                    name="PNumber" value="">
                                            </div>
                                            <div class="col-xl-4">
                                                <label for="PNumber" class="mb-1 mt-3 ">Additional Phone No.(If
                                                    any)</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Name"placeholder="Enter Additional Number" name="PNumber"
                                                    value="">
                                            </div>
                                            <div class="col-xl-4">
                                                <label for="lastName" class="mb-1 mt-3">Relationship with Dependant
                                                </label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    disabled="disabled" id="Relationship" name="Relationship">

                                                    <option value="" selected="">Select Relation</option>
                                                    <option value="">Mother</option>
                                                    <option value="">Father</option>
                                                    <option value="">Grandfather</option>
                                                    <option value="">Legal Guardian</option>
                                                    <option value="">Sibling</option>
                                                    <option value="">Other Family Member</option>
                                                    <option value="">Caregiver</option>
                                                    <option value="">Special Educator</option>
                                                    <option value="">Therapist</option>
                                                    <option value="">Other (Pls mention)</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-4 mt-auto">
                                        <div class=" wyeooie4 cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                            id="addMoreEmergency4"><span
                                                class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>




                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo4" onclick="saveEmergencyInfo4()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers4">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo4">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="userEmailform">
                                <div class="row" id="chooseCard4">
                                    <div class="col-xl-5 col-lg-4 col-md-6">
                                        <label for="lastName" class="mb-1 mt-3">Choose Card </label>
                                        <input type="text" name="CardName  "
                                            class="cursor-not-allowed form-control" list="CardName"
                                            disabled="disabled" placeholder="Choose any Card or type ">
                                        <datalist id="CardName">
                                            <option value="Aadhaar (INDIA)">
                                            <option value="Disability ID (UDID - India)">
                                            <option value="Ayushman Bharat Health Account (ABHA - India)">

                                        </datalist>

                                    </div>
                                    <div class="col-xl-5 col-lg-5 col-md-6">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Id Number</label>
                                            <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled"
                                                id="Dob"placeholder="Enter the selected Id number" name=""
                                                value="">
                                        </div>
                                    </div>
                                    <div
                                        class="col-xl-2 col-lg-3 col-md-4 mt-auto addMoreIdBtns d-flex justify-content-between align-items-center gap-2">
                                        <div class=" jldanljuqef4 cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-center align-items-center gap-2"
                                            id="addMoreId4"><span
                                                class="kjbobwq  w-100 d-flex he-50 justify-content-center align-items-center">
                                                <i class="fa fa-plus me-3"></i>Add More
                                            </span></div>

                                    </div>
                                </div>

                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn4" onclick="saveGovtIdInfoBtn4()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4" id="uniqueChallenges4">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo4">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm4">
                                @csrf
                                <div class="">

                                    <div class="row formRow4" id="formContainer4">
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Select Challenges</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                id="Relationship"disabled="disabled" name="Relationship">

                                                <option value="" selected="">Select Challenge</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Communication Challenges</option>

                                                <option value="">Non-verbal</option>
                                                <option value="">Limited Vocabulary</option>
                                                <option value="">Echolalia(Repeating words)</option>
                                                <option value="">Difficulty following instructions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Behavioral Challenges</option>
                                                <option value="">Aggression</option>
                                                <option value="">Self-harm tendencies</option>
                                                <option value="">Anxiety/Panic attacks</option>
                                                <option value="">Sensory-seeking behaviors</option>
                                                <option value="">Difficulty with transitions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Motor & coordination Challenges</option>
                                                <option value="">Difficulty with fine motor skills(e.g., writing,
                                                    tying shoelaces)</option>
                                                <option value="">poor balance or coordination</option>
                                                <option value="">Challenges with gross motor skills(e.g., walking,
                                                    jumping)</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Cognitive Challenges</option>
                                                <option value="">Learning difficulties</option>
                                                <option value="">Short attention span</option>
                                                <option value="">Difficulty processing information</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">
                                                    Sensory Sensitivities</option>
                                                <option value="">Hypersensitivity to sounds</option>
                                                <option value="">Hypersensitivity to textures(Clothes,food)</option>
                                                <option value="">Sensitivity to bright lights </option>
                                                <option value="">Avoid certain smells/tastes </option>
                                                <option value="">Other</option>
                                            </select>

                                        </div>
                                        <div class="col-xl-5 col-lg-5">
                                            <label for="lastName" class="mb-1 ">Remarks If Any
                                            </label>
                                            <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                placeholder="Enter any additional challenges"></Textarea>

                                        </div>
                                        <div class="col-xl-2 col-lg-2 mt-auto">
                                            <div class=" bhubfe4  w-100 d-flex  he-50 justify-content-between gap-2 align-items-center"
                                                id="addMoreDescription4"><span
                                                    class="kjbobwq cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                    <i class="fa fa-plus me-3"></i>Add
                                                    More</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelMobileInfoBtn4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn4" onclick="saveSpecialChallengesBtn4()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard4">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details </span>
                            <a href="#" id="AllergyInfoEditBtn4">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm33">
                                @csrf
                                <div class="" id="formContainer33">
                                    <div class="row formRow33">

                                        <div class="col-xl-6 ">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" name="AllergyName  "
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies  ">
                                            <datalist id="AllergyName">
                                                <option value="Dairy"></option>
                                                <option value="Nuts"></option>
                                                <option value="Gluten"></option>
                                                <option value="Eggs"></option>
                                                <option value="Soy"></option>
                                                <option value="Seafood"></option>

                                            </datalist>


                                        </div>
                                        <div class="col-xl-6 d-flex align-items-center mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies(If any)</label>

                                            <input class="form-control updateHovewr cursor-not-allowed" rows="2"
                                                disabled="disabled" placeholder="Enter Medication Allergies">

                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies </label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Dob"placeholder="Enter the environmental allergies"
                                                    name="" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="ReactionType " class="mb-1 mt-3">Reaction Type
                                            </label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="ReactionType " name="Reaction_Type ">

                                                <option value="" selected="">Select Reaction</option>
                                                <option value="">Mild</option>
                                                <option value="">Moderate</option>
                                                <option value="">Severe</option>


                                            </select>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class=mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of Exposure
                                                </label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled"
                                                    id="Dob"placeholder="Enter First Response in Case of Exposure "
                                                    name="" value="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6  mt-auto">
                                            <p class=""><i class="fa fa-info-circle fs-11 mt-1"></i> <span
                                                    class="fs-13">Lorem ipsum dolor sit amet consectetur adipisicing
                                                    elit.
                                                    At, odio. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit,
                                                    quia.</span></p>
                                        </div>

                                    </div>
                                </div>

                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn4" onclick="saveAllergyInfoBtn4()"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->


                </div>


            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
    <script>
        let dependantCount = 1; // Initial count
        const maxDependants = 4; // Maximum tabs allowed
        const myTab = document.getElementById("myTab"); // Get tab list
        const addMoreTab = document.getElementById("addMoreTab"); // Get 'Add More' tab

        document.getElementById("addMore-tab").addEventListener("click", function(e) {
            e.preventDefault();

            if (dependantCount < maxDependants) {
                dependantCount++;
                let newTabId = `dependant${dependantCount}`;

                // Create new tab
                let newTab = document.createElement("li");
                newTab.classList.add("nav-item");
                newTab.setAttribute("role", "presentation");
                newTab.innerHTML = `
                <a class="nav-link" id="${newTabId}-tab" data-bs-toggle="tab" href="#${newTabId}" role="tab"
                    aria-controls="${newTabId}" aria-selected="false">Dependant ${dependantCount}</a>
            `;

                // Insert before "Add More"
                myTab.insertBefore(newTab, addMoreTab);
            }

            // Hide "Add More" if max tabs are reached
            if (dependantCount === maxDependants) {
                addMoreTab.classList.add("d-none");
            }
        });
    </script>
    <script>
        document.querySelectorAll(".custom-gender-group").forEach(group => {
            const options = group.querySelectorAll(".ticket-type");
            const hiddenInput = group.querySelector('input[type="hidden"]');

            options.forEach(option => {
                option.addEventListener("click", function() {
                    // Clear active classes for this group
                    options.forEach(opt => opt.classList.remove("active"));
                    // Mark clicked as active
                    this.classList.add("active");
                    // Set value of hidden input
                    let optVal = this.getAttribute("data-opt-value");
                    alert(optVal)
                    console.log(hiddenInput)
                    hiddenInput.value = optVal;
                });
            });
        });
    </script>



    <script>
        $(document).ready(function () {
            function setupEditableSection(index) {
                const $editBtn = $(`#editPersonalDetails${index}`);
                const $cancelBtn = $(`#cancelPersonalInfo${index}`);
                const $saveBtn = $(`#savePersonalInfo${index}`);
                const $card = $(`#personalInfoCard${index}`);

                function toggleEditMode(isEdit) {
                    $card.find("input, select").prop("disabled", !isEdit)
                        .toggleClass("cursor-not-allowed", !isEdit);

                    $card.find(".ticket-type-options").toggleClass("radio-disable", !isEdit);

                    // Remove 'cursor-not-allowed' if switching to edit, otherwise add it back
                    $card.find("*").each(function () {
                        $(this).toggleClass("cursor-not-allowed", !isEdit);
                    });

                    $cancelBtn.toggleClass("d-none", !isEdit);
                    $saveBtn.toggleClass("d-none", !isEdit);
                    $editBtn.toggleClass("d-none", isEdit);
                }

                $editBtn.on("click", function (e) {
                    e.preventDefault();
                    toggleEditMode(true);
                });

                $cancelBtn.on("click", function () {
                    toggleEditMode(false);
                });
            }

            // Initialize all editable sections (1 to 4 or more)
            for (let i = 1; i <= 4; i++) {
                setupEditableSection(i);
            }
        });
    </script>

    <script>
        $(document).ready(function () {
            const totalSections = 4; // Number of editable Govt ID sections

            for (let i = 1; i <= totalSections; i++) {
                attachGovtIdEditHandlers(i);
            }

            function attachGovtIdEditHandlers(index) {
                const $editBtn = $(`#editEmailInfo${index}`);
                const $cancelBtn = $(`#cancelEmailInfoBtn${index}`);
                const $saveBtn = $(`#saveGovtIdInfoBtn${index}`);
                const $card = $(`#GovtIDNumbers${index}`);

                $editBtn.on("click", function (e) {
                    e.preventDefault();
                    toggleEditMode(true, $editBtn, $cancelBtn, $saveBtn, $card);
                });

                $cancelBtn.on("click", function () {
                    toggleEditMode(false, $editBtn, $cancelBtn, $saveBtn, $card);
                });
            }

            function toggleEditMode(isEdit, $editBtn, $cancelBtn, $saveBtn, $card) {
                $card.find("input, select, datalist").each(function () {
                    $(this).prop("disabled", !isEdit).toggleClass("cursor-not-allowed", !isEdit);
                });

                $cancelBtn.toggleClass("d-none", !isEdit);
                $saveBtn.toggleClass("d-none", !isEdit);
                $editBtn.toggleClass("d-none", isEdit);
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                // console.log('container:', button, 'container:id', containerId)

                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".jldanljuqef");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq  w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        // newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                <span class="add-more5 kjbobwq  w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                <span class="remove5 kjbobwq  w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
            `;
                        // newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more5").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove5").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreId1").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard1");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                // console.log('container:', button, 'container:id', containerId)

                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".jldanljuqef2");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                <span class="add-more6 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                <span class="remove6 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
            `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more6").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove6").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreId2").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard2");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                // console.log('container:', button, 'container:id', containerId)

                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".jldanljuqef3");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                <span class="add-more7 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                <span class="remove7 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
            `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more7").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove7").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreId3").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard3");
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                // console.log('container:', button, 'container:id', containerId)

                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".jldanljuqef4");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                <span class="add-more8 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                <span class="remove8 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
            `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more8").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove8").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreId4").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard4");
            });
        });
    </script>











    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Keep the same ID as the previous row
                newRow.id = containerId;

                // Enable inputs in cloned row
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row **right after the last row of the same type**
                container.insertAdjacentElement("afterend", newRow);

                // Find all existing rows of the same type
                let allRows = document.querySelectorAll(`#${containerId}`);

                // Update all previous rows to have 'Remove' button
                allRows.forEach((row, index) => {
                    let button = row.querySelector(".kjbobwq");
                    if (index < allRows.length - 1) { // Not the last row
                        button.innerHTML = '<i class="fa fa-minus me-3"></i>Remove';
                        button.classList.remove("add-more-btn");
                        button.classList.add("remove-btn");
                        button.onclick = function() {
                            this.closest(".row").remove();
                        };
                    } else { // Last row
                        button.innerHTML = '<i class="fa fa-plus me-3"></i>Add More';
                        button.classList.remove("remove-btn");
                        button.classList.add("add-more-btn");
                        button.onclick = function() {
                            addRow(this, containerId);
                        };
                    }
                });
            }

            document.getElementById("addMoreId2").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard2");
            });


        });
    </script> --}}
    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Keep the same ID as the previous row
                newRow.id = containerId;

                // Enable inputs in cloned row
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row **right after the last row of the same type**
                container.insertAdjacentElement("afterend", newRow);

                // Find all existing rows of the same type
                let allRows = document.querySelectorAll(`#${containerId}`);

                // Update all previous rows to have 'Remove' button
                allRows.forEach((row, index) => {
                    let button = row.querySelector(".kjbobwq");
                    if (index < allRows.length - 1) { // Not the last row
                        button.innerHTML = '<i class="fa fa-minus me-3"></i>Remove';
                        button.classList.remove("add-more-btn");
                        button.classList.add("remove-btn");
                        button.onclick = function() {
                            this.closest(".row").remove();
                        };
                    } else { // Last row
                        button.innerHTML = '<i class="fa fa-plus me-3"></i>Add More';
                        button.classList.remove("remove-btn");
                        button.classList.add("add-more-btn");
                        button.onclick = function() {
                            addRow(this, containerId);
                        };
                    }
                });
            }

            document.getElementById("addMoreId3").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard3");
            });


        });
    </script> --}}
    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Keep the same ID as the previous row
                newRow.id = containerId;

                // Enable inputs in cloned row
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row **right after the last row of the same type**
                container.insertAdjacentElement("afterend", newRow);

                // Find all existing rows of the same type
                let allRows = document.querySelectorAll(`#${containerId}`);

                // Update all previous rows to have 'Remove' button
                allRows.forEach((row, index) => {
                    let button = row.querySelector(".kjbobwq ");
                    if (index < allRows.length - 1) { // Not the last row
                        button.innerHTML = '<i class="fa fa-minus me-3"></i>Remove';
                        button.classList.remove("add-more-btn");
                        button.classList.add("remove-btn");
                        button.onclick = function() {
                            this.closest(".row").remove();
                        };
                    } else { // Last row
                        button.innerHTML = '<i class="fa fa-plus me-3"></i>Add More';
                        button.classList.remove("remove-btn");
                        button.classList.add("add-more-btn");
                        button.onclick = function() {
                            addRow(this, containerId);
                        };
                    }
                });
            }

            document.getElementById("addMoreId4").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "chooseCard4");
            });


        });
    </script> --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {


            // Edit functionality for Unique Challenges
            document.getElementById("editChallengesInfo1").addEventListener("click", function(e) {
                e.preventDefault();
                let container = document.getElementById("uniqueChallenges1");
                container.querySelectorAll("textarea, .kjbobwq,select ").forEach(element => {
                    element.disabled = false;
                    element.classList.remove("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn1").classList.remove("d-none");
                document.getElementById("saveSpecialChallengesBtn1").classList.remove("d-none");
                document.getElementById("editChallengesInfo1").classList.add("d-none");
            });

            // Cancel functionality to revert back
            document.getElementById("cancelMobileInfoBtn1").addEventListener("click", function() {
                let container = document.getElementById("uniqueChallenges1");
                container.querySelectorAll("textarea, .kjbobwq, select ").forEach(element => {
                    element.disabled = true;
                    element.classList.add("cursor-not-allowed");

                });
                document.getElementById("cancelMobileInfoBtn1").classList.add("d-none");
                document.getElementById("saveSpecialChallengesBtn1").classList.add("d-none");
                document.getElementById("editChallengesInfo1").classList.remove("d-none");

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {


            // Edit functionality for Unique Challenges
            document.getElementById("editChallengesInfo2").addEventListener("click", function(e) {
                e.preventDefault();
                let container = document.getElementById("uniqueChallenges2");
                container.querySelectorAll("textarea, .kjbobwq, select ").forEach(element => {
                    element.disabled = false;
                    element.classList.remove("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn2").classList.remove("d-none");
                document.getElementById("saveSpecialChallengesBtn2").classList.remove("d-none");
                document.getElementById("editChallengesInfo2").classList.add("d-none");
            });

            // Cancel functionality to revert back
            document.getElementById("cancelMobileInfoBtn2").addEventListener("click", function() {
                let container = document.getElementById("uniqueChallenges2");
                container.querySelectorAll("textarea, .kjbobwq,select ").forEach(element => {
                    element.disabled = true;
                    element.classList.add("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn2").classList.add("d-none");
                document.getElementById("saveSpecialChallengesBtn2").classList.add("d-none");
                document.getElementById("editChallengesInfo2").classList.remove("d-none");

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {


            // Edit functionality for Unique Challenges
            document.getElementById("editChallengesInfo3").addEventListener("click", function(e) {
                e.preventDefault();
                let container = document.getElementById("uniqueChallenges3");
                container.querySelectorAll("textarea, .kjbobwq, select ").forEach(element => {
                    element.disabled = false;
                    element.classList.remove("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn3").classList.remove("d-none");
                document.getElementById("saveSpecialChallengesBtn3").classList.remove("d-none");
                document.getElementById("editChallengesInfo3").classList.add("d-none");
            });

            // Cancel functionality to revert back
            document.getElementById("cancelMobileInfoBtn3").addEventListener("click", function() {
                let container = document.getElementById("uniqueChallenges3");
                container.querySelectorAll("textarea, .kjbobwq,select ").forEach(element => {
                    element.disabled = true;
                    element.classList.add("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn3").classList.add("d-none");
                document.getElementById("saveSpecialChallengesBtn3").classList.add("d-none");
                document.getElementById("editChallengesInfo3").classList.remove("d-none");

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {


            // Edit functionality for Unique Challenges
            document.getElementById("editChallengesInfo4").addEventListener("click", function(e) {
                e.preventDefault();
                let container = document.getElementById("uniqueChallenges4");
                container.querySelectorAll("textarea, .kjbobwq,select ").forEach(element => {
                    element.disabled = false;
                    element.classList.remove("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn4").classList.remove("d-none");
                document.getElementById("saveSpecialChallengesBtn4").classList.remove("d-none");
                document.getElementById("editChallengesInfo4").classList.add("d-none");
            });

            // Cancel functionality to revert back
            document.getElementById("cancelMobileInfoBtn4").addEventListener("click", function() {
                let container = document.getElementById("uniqueChallenges4");
                container.querySelectorAll("textarea, .kjbobwq,select ").forEach(element => {
                    element.disabled = true;
                    element.classList.add("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn4").classList.add("d-none");
                document.getElementById("saveSpecialChallengesBtn4").classList.add("d-none");
                document.getElementById("editChallengesInfo4").classList.remove("d-none");

            });
        });
    </script>
    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formContainer = document.getElementById("formContainer1");

            formContainer.addEventListener("click", function(event) {
                const buttonDiv = event.target.closest(".addMoreChallengesBtn1");

                // Ignore clicks if button has cursor-not-allowed
                if (buttonDiv && buttonDiv.classList.contains("cursor-not-allowed")) {
                    return; // Prevents execution
                }

                if (buttonDiv) {
                    const row = buttonDiv.closest(".formRow1");

                    // Change "Add More" to "Remove" in the clicked row
                    buttonDiv.innerHTML = '<i class="fa fa-minus me-2"></i>Remove';
                    buttonDiv.classList.remove("addMoreChallengesBtn1");
                    buttonDiv.classList.add("removeBtn");

                    // Create a new row
                    const newRow = document.createElement("div");
                    newRow.classList.add("row", "formRow1", "mt-2");
                    newRow.innerHTML = `
                    <div class="col-xl-5">
                                            <label for="lastName" class="mb-1 ">Select Challenges</label>
                                            <select class="form-select js-example-templating d-block " id="Relationship"
                                                name="Relationship">

                                                <option value="" selected="">Select Challenge</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">Communication Challenges</option>

                                                <option value="">Non-verbal</option>
                                                <option value="">Limited Vocabulary</option>
                                                <option value="">Echolalia(Repeating words)</option>
                                                <option value="">Difficulty following instructions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">Behavioral Challenges</option>
                                                <option value="">Aggression</option>
                                                <option value="">Self-harm tendencies</option>
                                                <option value="">Anxiety/Panic attacks</option>
                                                <option value="">Sensory-seeking behaviors</option>
                                                <option value="">Difficulty with transitions</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">Motor & coordination Challenges</option>
                                                <option value="">Difficulty with fine motor skills(e.g., writing, tying shoelaces)</option>
                                                <option value="">poor balance or coordination</option>
                                                <option value="">Challenges with gross motor skills(e.g., walking, jumping)</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">Cognitive Challenges</option>
                                                <option value="">Learning difficulties</option>
                                                <option value="">Short attention span</option>
                                                <option value="">Difficulty processing information</option>
                                                <option value="" disabled class="bg-light-blue text-dark w-600">Sensory Sensitivities</option>
                                                <option value="">Hypersensitivity to sounds</option>
                                                <option value="">Hypersensitivity to textures(Clothes,food)</option>
                                                <option value="">Sensitivity to bright lights </option>
                                                <option value="">Avoid certain smells/tastes </option>
                                                <option value="">Other</option>
                                            </select>

                                        </div>
                <div class="col-xl-5">
                     <label for="lastName" class="mb-1 ">Remarks If Any
                                            </label>
                    <textarea class="form-control" rows="2" placeholder="Enter your text here"></textarea>
                </div>
                
                <div class="col-xl-2 mt-auto">
                    <div class="kjbobwq  cursor-pointer addMoreChallengesBtn1 w-100 he-50 d-flex justify-content-center align-items-center">
                        <span><i class="fa fa-plus me-2"></i>Add More</span>
                    </div>
                </div>
            `;

                    // Append the new row
                    formContainer.appendChild(newRow);
                }

                // Remove row functionality
                if (event.target.closest(".removeBtn")) {
                    event.target.closest(".formRow1").remove();
                }
            });

            // // Remove cursor-not-allowed from initial button (if needed)
            // const initialButton = document.querySelector(".addMoreChallengesBtn");
            // if (initialButton) {
            //     initialButton.classList.remove("cursor-not-allowed");
            // }
        });
    </script> --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".bhubfe");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 cursor-pointer d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                    <span class="add-moreChallenge kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                    <span class="removeChallenge kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
                `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-moreChallenge").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".removeChallenge").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreDescription1").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "formContainer1");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".bhubfe2");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 cursor-pointer d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                    <span class="add-moreChallenge2 kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                    <span class="removeChallenge2 kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
                `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-moreChallenge2").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".removeChallenge2").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreDescription2").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "formContainer2");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".bhubfe3");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 cursor-pointer d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                <span class="add-moreChallenge3 kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                <span class="removeChallenge3 kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
            `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-moreChallenge3").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".removeChallenge3").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreDescription3").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "formContainer3");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".bhubfe4");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 cursor-pointer d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                <span class="add-moreChallenge4 kjbobwq w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                <span id="removeChallenge44" class=" kjbobwq cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
            `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-moreChallenge4").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector("#removeChalleng44").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreDescription4").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "formContainer4");
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const allergyInfoCard = document.getElementById("AllergyInfoCard1");
            const editBtn = document.getElementById("AllergyInfoEditBtn1");
            const cancelBtn = document.getElementById("cancelAllergyInfoBtn1");
            const saveBtn = document.getElementById("saveAllergyInfoBtn1");
            const textareas = allergyInfoCard.querySelectorAll(" input, select");
            // const tagContainer = allergyInfoCard.querySelector("#pillContainer");
            // const pills = tagContainer.querySelectorAll(".pill");
            // const pillContainer = allergyInfoCard.querySelector("#tagContainer");
            const buttons = allergyInfoCard.querySelectorAll(".kjbobwq , .addMoreAllergyInfoBtn1");
            // const inputTag = pillContainer.querySelectorAll("input");

            // Edit Button Click - Enable all fields
            editBtn.addEventListener("click", function(event) {
                event.preventDefault();

                textareas.forEach(textarea => {
                    textarea.removeAttribute("disabled");
                    textarea.classList.remove("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.remove("cursor-not-allowed");
                });
                // console.log(tagContainer.classList);
                // tagContainer.classList.remove("d-none");

                // let inputElement = document.createElement("input");
                // inputElement.type = "text";
                // inputElement.id = "tagInput";
                // inputElement.placeholder = "Type here...";
                // pillContainer.appendChild(inputElement);
                // pillContainer.innerHTML=`<input type="text" id="tagInput" placeholder="Type here...">`;
                // allergyInfoCard.innerHTML ="";
                // pillContainer.innerHTML = ""; // Clear existing content safely
                // pillContainer.insertAdjacentHTML(
                //     "beforeend",
                //     `<input type="text" id="tagInput" placeholder="Type here...">`
                // );
                // pillContainer.innerHTML = `<input type="text" id="tagInput"
            //                                     class="form-control"
            //                                     onclick="focusInput()" placeholder="Type here or click a pill...">`;
                console.log(cancelBtn);
                // console.log(pillContainer);
                // inputElement.focus();


                cancelBtn.classList.remove("d-none");
                saveBtn.classList.remove("d-none");
                editBtn.classList.add("d-none");
                // pillContainer.innerHTML = "";
                pillContainer.classList.remove("cursor-not-allowed");
                // console.log(pills);
                // pills.classList.remove("choosed");
                pills.forEach(pill => {
                    pill.classList.remove("choosed");
                });

            });

            // Cancel Button Click - Reset everything
            cancelBtn.addEventListener("click", function() {
                // tags.length = 0;
                textareas.forEach(textarea => {
                    textarea.setAttribute("disabled", "disabled");
                    textarea.classList.add("cursor-not-allowed");
                });


                buttons.forEach(button => {
                    button.classList.add("cursor-not-allowed");
                });
                // tagContainer.classList.add("d-none");
                // console.log(pillContainer);
                // console.log(inputTag);
                // pillContainer.classList.add("cursor-not-allowed");
                // inputTag.classList.add("cursor-not-allowed");
                // inputTag.setAttribute("disabled", "disabled");
                cancelBtn.classList.add("d-none");
                saveBtn.classList.add("d-none");
                editBtn.classList.remove("d-none");
                // pillContainer.innerHTML = "";
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const allergyInfoCard = document.getElementById("AllergyInfoCard2");
            const editBtn = document.getElementById("AllergyInfoEditBtn2");
            const cancelBtn = document.getElementById("cancelAllergyInfoBtn2");
            const saveBtn = document.getElementById("saveAllergyInfoBtn2");
            const textareas = allergyInfoCard.querySelectorAll("input, select");
            const buttons = allergyInfoCard.querySelectorAll(".kjsajoqjwf , .addMoreAllergyInfoBtn2");

            // Edit Button Click - Enable all fields
            editBtn.addEventListener("click", function(event) {
                event.preventDefault();

                textareas.forEach(textarea => {
                    textarea.removeAttribute("disabled");
                    textarea.classList.remove("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.remove("cursor-not-allowed");
                });

                cancelBtn.classList.remove("d-none");
                saveBtn.classList.remove("d-none");
                editBtn.classList.add("d-none");

            });

            // Cancel Button Click - Reset everything
            cancelBtn.addEventListener("click", function() {
                textareas.forEach(textarea => {
                    textarea.setAttribute("disabled", "disabled");
                    textarea.classList.add("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.add("cursor-not-allowed");
                });

                cancelBtn.classList.add("d-none");
                saveBtn.classList.add("d-none");
                editBtn.classList.remove("d-none");

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const allergyInfoCard = document.getElementById("AllergyInfoCard3");
            const editBtn = document.getElementById("AllergyInfoEditBtn3");
            const cancelBtn = document.getElementById("cancelAllergyInfoBtn3");
            const saveBtn = document.getElementById("saveAllergyInfoBtn3");
            const textareas = allergyInfoCard.querySelectorAll("input, select");
            const buttons = allergyInfoCard.querySelectorAll(".ldjnclqne , .addMoreAllergyInfoBtn3");

            // Edit Button Click - Enable all fields
            editBtn.addEventListener("click", function(event) {
                event.preventDefault();

                textareas.forEach(textarea => {
                    textarea.removeAttribute("disabled");
                    textarea.classList.remove("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.remove("cursor-not-allowed");
                });

                cancelBtn.classList.remove("d-none");
                saveBtn.classList.remove("d-none");
                editBtn.classList.add("d-none");

            });

            // Cancel Button Click - Reset everything
            cancelBtn.addEventListener("click", function() {
                textareas.forEach(textarea => {
                    textarea.setAttribute("disabled", "disabled");
                    textarea.classList.add("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.add("cursor-not-allowed");
                });

                cancelBtn.classList.add("d-none");
                saveBtn.classList.add("d-none");
                editBtn.classList.remove("d-none");

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const allergyInfoCard = document.getElementById("AllergyInfoCard4");
            const editBtn = document.getElementById("AllergyInfoEditBtn4");
            const cancelBtn = document.getElementById("cancelAllergyInfoBtn4");
            const saveBtn = document.getElementById("saveAllergyInfoBtn4");
            const textareas = allergyInfoCard.querySelectorAll("input, select");
            const buttons = allergyInfoCard.querySelectorAll(".dvjgqe , .addMoreAllergyInfoBtn4");

            // Edit Button Click - Enable all fields
            editBtn.addEventListener("click", function(event) {
                event.preventDefault();

                textareas.forEach(textarea => {
                    textarea.removeAttribute("disabled");
                    textarea.classList.remove("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.remove("cursor-not-allowed");
                });

                cancelBtn.classList.remove("d-none");
                saveBtn.classList.remove("d-none");
                editBtn.classList.add("d-none");
            });

            // Cancel Button Click - Reset everything
            cancelBtn.addEventListener("click", function() {
                textareas.forEach(textarea => {
                    textarea.setAttribute("disabled", "disabled");
                    textarea.classList.add("cursor-not-allowed");
                });

                buttons.forEach(button => {
                    button.classList.add("cursor-not-allowed");
                });

                cancelBtn.classList.add("d-none");
                saveBtn.classList.add("d-none");
                editBtn.classList.remove("d-none");

            });
        });
    </script>

    <script>
        $(document).ready(function() {


            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic1').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }


            $(".file-upload1").on('change', function() {
                readURL(this);
            });

            $(".upload-button1").on('click', function() {
                $(".file-upload1").click();
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic2').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }


            $(".file-upload2").on('change', function() {
                readURL(this);
            });

            $(".upload-button2").on('click', function() {
                $(".file-upload2").click();
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic3').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }


            $(".file-upload3").on('change', function() {
                readURL(this);
            });

            $(".upload-button3").on('click', function() {
                $(".file-upload3").click();
            });
        });
    </script>
    <script>
        $(document).ready(function() {


            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic4').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }


            $(".file-upload4").on('change', function() {
                readURL(this);
            });

            $(".upload-button4").on('click', function() {
                $(".file-upload4").click();
            });
        });
    </script>
    <script>
        var BAChartDataValue = [
            15,
            40,



        ]; /* 개발 연동 데이터 */
        var BAChartDataLabel = [
            // 'Rest',
            // 'Completed',
            // 'lanflqw',
            // 'lanflqw',

        ]; /* 개발 연동 데이터 */
        var BAChartJobErrColors = [
            'rgba(26, 176, 169, 1)',
            'rgba(119, 209, 190, 1)',
            // 'rgba(127, 188, 212, 1)',
            // 'rgba(127, 188, 212, 4)',

        ];

        var BAChartCountTotal = 0;
        if (BAChartDataValue.length > 0) {
            BAChartCountTotal = BAChartDataValue.reduce(function(acc, currentVal, currentIdx, arr) {
                return acc + currentVal;
            }, 0);
        }

        window.addEventListener('load', function() {
            var BAChartCtx = document.getElementById('BA-chart-job-error').getContext('2d');
            var BAChartJobErr = new Chart(BAChartCtx, {
                type: 'doughnut',
                data: {
                    labels: BAChartDataLabel,
                    datasets: [{
                        data: BAChartDataValue,
                        backgroundColor: BAChartJobErrColors,
                        borderColor: '#fff',
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    // title: {
                    //     display: true,
                    //     position: 'top',
                    //     fontSize: 12,
                    //     fontColor: '#000',
                    //     fontStyle: 'bold',
                    //     padding: 14,
                    //     text: 'wekl',
                    // },
                    plugins: {
                        labels: [{
                                render: 'label',
                                fontColor: '#000',
                                position: 'outside'
                            },
                            {
                                render: 'percentage',
                                fontColor: '#fff',
                            }
                        ],
                        doughnutlabel: {
                            labels: [{
                                text: 'Total: ' + BAChartCountTotal,
                            }]
                        }
                    },
                    legend: {
                        display: true
                    }
                }
            });
        });
    </script>
    <script>
        var BAChartDataValue = [
            15,
            40,



        ]; /* 개발 연동 데이터 */
        var BAChartDataLabel = [
            // 'Rest',
            // 'Completed',
            // 'lanflqw',
            // 'lanflqw',

        ]; /* 개발 연동 데이터 */
        var BAChartJobErrColors = [
            'rgba(26, 176, 169, 1)',
            'rgba(119, 209, 190, 1)',
            // 'rgba(127, 188, 212, 1)',
            // 'rgba(127, 188, 212, 4)',

        ];

        var BAChartCountTotal = 0;
        if (BAChartDataValue.length > 0) {
            BAChartCountTotal = BAChartDataValue.reduce(function(acc, currentVal, currentIdx, arr) {
                return acc + currentVal;
            }, 0);
        }

        window.addEventListener('load', function() {
            var BAChartCtx = document.getElementById('BA-chart-job-error2').getContext('2d');
            var BAChartJobErr = new Chart(BAChartCtx, {
                type: 'doughnut',
                data: {
                    labels: BAChartDataLabel,
                    datasets: [{
                        data: BAChartDataValue,
                        backgroundColor: BAChartJobErrColors,
                        borderColor: '#fff',
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: true,
                    // title: {
                    //     display: true,
                    //     position: 'top',
                    //     fontSize: 12,
                    //     fontColor: '#000',
                    //     fontStyle: 'bold',
                    //     padding: 14,
                    //     text: 'wekl',
                    // },
                    plugins: {
                        labels: [{
                                render: 'label',
                                fontColor: '#000',
                                position: 'outside'
                            },
                            {
                                render: 'percentage',
                                fontColor: '#fff',
                            }
                        ],
                        doughnutlabel: {
                            labels: [{
                                text: 'Total: ' + BAChartCountTotal,
                            }]
                        }
                    },
                    legend: {
                        display: true
                    }
                }
            });
        });
    </script>
    <script>
        var BAChartDataValue = [
            15,
            40,



        ]; /* 개발 연동 데이터 */
        var BAChartDataLabel = [
            // 'Rest',
            // 'Completed',
            // 'lanflqw',
            // 'lanflqw',

        ]; /* 개발 연동 데이터 */
        var BAChartJobErrColors = [
            'rgba(26, 176, 169, 1)',
            'rgba(119, 209, 190, 1)',
            // 'rgba(127, 188, 212, 1)',
            // 'rgba(127, 188, 212, 4)',

        ];

        var BAChartCountTotal = 0;
        if (BAChartDataValue.length > 0) {
            BAChartCountTotal = BAChartDataValue.reduce(function(acc, currentVal, currentIdx, arr) {
                return acc + currentVal;
            }, 0);
        }

        window.addEventListener('load', function() {
            var BAChartCtx = document.getElementById('BA-chart-job-error3').getContext('2d');
            var BAChartJobErr = new Chart(BAChartCtx, {
                type: 'doughnut',
                data: {
                    labels: BAChartDataLabel,
                    datasets: [{
                        data: BAChartDataValue,
                        backgroundColor: BAChartJobErrColors,
                        borderColor: '#fff',
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: true,
                    // title: {
                    //     display: true,
                    //     position: 'top',
                    //     fontSize: 12,
                    //     fontColor: '#000',
                    //     fontStyle: 'bold',
                    //     padding: 14,
                    //     text: 'wekl',
                    // },
                    plugins: {
                        labels: [{
                                render: 'label',
                                fontColor: '#000',
                                position: 'outside'
                            },
                            {
                                render: 'percentage',
                                fontColor: '#fff',
                            }
                        ],
                        doughnutlabel: {
                            labels: [{
                                text: 'Total: ' + BAChartCountTotal,
                            }]
                        }
                    },
                    legend: {
                        display: true
                    }
                }
            });
        });
    </script>
    <script>
        var BAChartDataValue = [
            15,
            40,



        ]; /* 개발 연동 데이터 */
        var BAChartDataLabel = [
            // 'Rest',
            // 'Completed',
            // 'lanflqw',
            // 'lanflqw',

        ]; /* 개발 연동 데이터 */
        var BAChartJobErrColors = [
            'rgba(26, 176, 169, 1)',
            'rgba(119, 209, 190, 1)',
            // 'rgba(127, 188, 212, 1)',
            // 'rgba(127, 188, 212, 4)',

        ];

        var BAChartCountTotal = 0;
        if (BAChartDataValue.length > 0) {
            BAChartCountTotal = BAChartDataValue.reduce(function(acc, currentVal, currentIdx, arr) {
                return acc + currentVal;
            }, 0);
        }

        window.addEventListener('load', function() {
            var BAChartCtx = document.getElementById('BA-chart-job-error4').getContext('2d');
            var BAChartJobErr = new Chart(BAChartCtx, {
                type: 'doughnut',
                data: {
                    labels: BAChartDataLabel,
                    datasets: [{
                        data: BAChartDataValue,
                        backgroundColor: BAChartJobErrColors,
                        borderColor: '#fff',
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: true,
                    // title: {
                    //     display: true,
                    //     position: 'top',
                    //     fontSize: 12,
                    //     fontColor: '#000',
                    //     fontStyle: 'bold',
                    //     padding: 14,
                    //     text: 'wekl',
                    // },
                    plugins: {
                        labels: [{
                                render: 'label',
                                fontColor: '#000',
                                position: 'outside'
                            },
                            {
                                render: 'percentage',
                                fontColor: '#fff',
                            }
                        ],
                        doughnutlabel: {
                            labels: [{
                                text: 'Total: ' + BAChartCountTotal,
                            }]
                        }
                    },
                    legend: {
                        display: true
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editButton = document.getElementById("emergencyDetails1");
            const cancelButton = document.getElementById("cancelEmergencyInfo1");
            const saveButton = document.getElementById("saveEmergencyInfo1");
            let addMoreButton = document.getElementById("addMoreEmergency1"); // Add more button

            // Function to toggle fields in all rows
            function toggleFields(enable) {
                const allRows = document.querySelectorAll(
                    ".EmergencyInfoCard1 .custom-form-group"); // Select all rows
                allRows.forEach(row => {
                    const formFields = row.querySelectorAll("input, select"); // Get fields within the row
                    formFields.forEach(field => {
                        field.disabled = !enable;
                        field.classList.toggle("cursor-not-allowed", !enable);
                    });
                });

                // Enable or disable the "Add More" button based on the form being editable
                if (enable) {
                    addMoreButton.classList.remove("cursor-not-allowed");
                    addMoreButton.classList.add("cursor-pointer"); // Make it clickable when enabled
                } else {
                    addMoreButton.classList.add("cursor-not-allowed");
                    addMoreButton.classList.remove("cursor-pointer"); // Make it unclickable when disabled
                }
            }

            // Edit button logic
            editButton.addEventListener("click", function(e) {
                e.preventDefault();
                toggleFields(true); // Enable all fields
                cancelButton.classList.remove("d-none");
                saveButton.classList.remove("d-none");
                editButton.classList.add("d-none");
            });

            // Cancel button logic
            cancelButton.addEventListener("click", function() {
                toggleFields(false); // Disable all fields
                cancelButton.classList.add("d-none");
                saveButton.classList.add("d-none");
                editButton.classList.remove("d-none");
            });

            // Ensure fields start disabled
            toggleFields(false);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editButton = document.getElementById("emergencyDetails2");
            const cancelButton = document.getElementById("cancelEmergencyInfo2");
            const saveButton = document.getElementById("saveEmergencyInfo2");
            let addMoreButton = document.getElementById("addMoreEmergency2"); // Add more button

            // Function to toggle fields in all rows
            function toggleFields(enable) {
                const allRows = document.querySelectorAll(
                    ".EmergencyInfoCard2 .custom-form-group"); // Select all rows
                allRows.forEach(row => {
                    const formFields = row.querySelectorAll("input, select"); // Get fields within the row
                    formFields.forEach(field => {
                        field.disabled = !enable;
                        field.classList.toggle("cursor-not-allowed", !enable);
                    });
                });

                // Enable or disable the "Add More" button based on the form being editable
                if (enable) {
                    addMoreButton.classList.remove("cursor-not-allowed");
                    addMoreButton.classList.add("cursor-pointer"); // Make it clickable when enabled
                } else {
                    addMoreButton.classList.add("cursor-not-allowed");
                    addMoreButton.classList.remove("cursor-pointer"); // Make it unclickable when disabled
                }
            }

            // Edit button logic
            editButton.addEventListener("click", function(e) {
                e.preventDefault();
                toggleFields(true); // Enable all fields
                cancelButton.classList.remove("d-none");
                saveButton.classList.remove("d-none");
                editButton.classList.add("d-none");
            });

            // Cancel button logic
            cancelButton.addEventListener("click", function() {
                toggleFields(false); // Disable all fields
                cancelButton.classList.add("d-none");
                saveButton.classList.add("d-none");
                editButton.classList.remove("d-none");
            });

            // Ensure fields start disabled
            toggleFields(false);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editButton = document.getElementById("emergencyDetails3");
            const cancelButton = document.getElementById("cancelEmergencyInfo3");
            const saveButton = document.getElementById("saveEmergencyInfo3");
            let addMoreButton = document.getElementById("addMoreEmergency3"); // Add more button

            // Function to toggle fields in all rows
            function toggleFields(enable) {
                const allRows = document.querySelectorAll(
                    ".EmergencyInfoCard3 .custom-form-group"); // Select all rows
                allRows.forEach(row => {
                    const formFields = row.querySelectorAll("input, select"); // Get fields within the row
                    formFields.forEach(field => {
                        field.disabled = !enable;
                        field.classList.toggle("cursor-not-allowed", !enable);
                    });
                });

                // Enable or disable the "Add More" button based on the form being editable
                if (enable) {
                    addMoreButton.classList.remove("cursor-not-allowed");
                    addMoreButton.classList.add("cursor-pointer"); // Make it clickable when enabled
                } else {
                    addMoreButton.classList.add("cursor-not-allowed");
                    addMoreButton.classList.remove("cursor-pointer"); // Make it unclickable when disabled
                }
            }

            // Edit button logic
            editButton.addEventListener("click", function(e) {
                e.preventDefault();
                toggleFields(true); // Enable all fields
                cancelButton.classList.remove("d-none");
                saveButton.classList.remove("d-none");
                editButton.classList.add("d-none");
            });

            // Cancel button logic
            cancelButton.addEventListener("click", function() {
                toggleFields(false); // Disable all fields
                cancelButton.classList.add("d-none");
                saveButton.classList.add("d-none");
                editButton.classList.remove("d-none");
            });

            // Ensure fields start disabled
            toggleFields(false);
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editButton = document.getElementById("emergencyDetails4");
            const cancelButton = document.getElementById("cancelEmergencyInfo4");
            const saveButton = document.getElementById("saveEmergencyInfo4");
            let addMoreButton = document.getElementById("addMoreEmergency4"); // Add more button

            // Function to toggle fields in all rows
            function toggleFields(enable) {
                const allRows = document.querySelectorAll(
                    ".EmergencyInfoCard4 .custom-form-group"); // Select all rows
                allRows.forEach(row => {
                    const formFields = row.querySelectorAll("input, select"); // Get fields within the row
                    formFields.forEach(field => {
                        field.disabled = !enable;
                        field.classList.toggle("cursor-not-allowed", !enable);
                    });
                });

                // Enable or disable the "Add More" button based on the form being editable
                if (enable) {
                    addMoreButton.classList.remove("cursor-not-allowed");
                    addMoreButton.classList.add("cursor-pointer"); // Make it clickable when enabled
                } else {
                    addMoreButton.classList.add("cursor-not-allowed");
                    addMoreButton.classList.remove("cursor-pointer"); // Make it unclickable when disabled
                }
            }

            // Edit button logic
            editButton.addEventListener("click", function(e) {
                e.preventDefault();
                toggleFields(true); // Enable all fields
                cancelButton.classList.remove("d-none");
                saveButton.classList.remove("d-none");
                editButton.classList.add("d-none");
            });

            // Cancel button logic
            cancelButton.addEventListener("click", function() {
                toggleFields(false); // Disable all fields
                cancelButton.classList.add("d-none");
                saveButton.classList.add("d-none");
                editButton.classList.remove("d-none");
            });

            // Ensure fields start disabled
            toggleFields(false);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".wyeooie");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                    <span class="add-more kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                    <span class="remove kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
                `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreEmergency1").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "EmergencyRow1");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".wyeooie2");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                    <span class="add-more2 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                    <span class="remove2 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
                `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more2").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove2").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreEmergency2").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "EmergencyRow2");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".wyeooie3");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                    <span class="add-more3 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                    <span class="remove3 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
                `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more3").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove3").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreEmergency3").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "EmergencyRow3");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function addRow(button, containerId) {
                // Prevent action if button has 'cursor-not-allowed' class
                if (button.classList.contains("cursor-not-allowed")) return;

                let container = document.getElementById(containerId);
                let newRow = container.cloneNode(true);

                // Clear input values and enable fields
                newRow.querySelectorAll("input, select").forEach(input => {
                    input.value = "";
                    input.disabled = false;
                    input.classList.remove("cursor-not-allowed");
                });

                // Insert new row after the last row
                container.parentNode.appendChild(newRow);

                // Update buttons for all rows
                updateButtons(containerId);
            }

            function removeRow(button, containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                if (allRows.length > 1) {
                    button.closest(".row").remove();
                    updateButtons(containerId); // Ensure last row has both buttons
                }
            }

            function updateButtons(containerId) {
                let allRows = document.querySelectorAll(`#${containerId}`);

                allRows.forEach((row, index) => {
                    let buttonContainer = row.querySelector(".wyeooie4");

                    // Remove existing button
                    let newButton = buttonContainer.cloneNode(true);
                    buttonContainer.replaceWith(newButton);

                    if (index < allRows.length - 1) {
                        // All previous rows: Only "Remove" button
                        newButton.innerHTML =
                            '<span class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50"><i class="fa fa-minus me-3"></i>Remove</span>';
                        newButton.classList.remove("cursor-not-allowed");
                        newButton.onclick = function() {
                            removeRow(this, containerId);
                        };
                    } else {
                        // Last row: Both "Add More" & "Remove" buttons
                        newButton.innerHTML = `
                    <span class="add-more4 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-plus me-2"></i>Add </span> 
                    <span class="remove4 kjbobwq w-50 d-flex align-items-center justify-content-center he-50 fs-13"><i class="fa fa-minus me-2"></i>Remove</span>
                `;
                        newButton.classList.remove("cursor-not-allowed");

                        // Assign event listeners to "Add More" and "Remove" separately
                        newButton.querySelector(".add-more4").onclick = function() {
                            addRow(this, containerId);
                        };
                        newButton.querySelector(".remove4").onclick = function() {
                            removeRow(this, containerId);
                        };
                    }
                });
            }

            // Initialize the first "Add More" button
            document.getElementById("addMoreEmergency4").addEventListener("click", function(e) {
                e.preventDefault();
                addRow(this, "EmergencyRow4");
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#userNGform1, #userNGform2, #userNGform3, #userNGform4').on('submit', function(e) {
                e.preventDefault(); // Prevent default form submission
                let formId = $(this).attr('id');
                // Get form data (optional)
                const nameValue = $(this).find('input[name="dependant_name"]').val().trim();

                if (nameValue == "" || !nameValue) {
                    Snackbar.show({
                        text: 'Please Enter Dependant Name To Proceed',
                        pos: 'bottom-center'
                    });
                    $(this).find('input[name="dependant_name"]').focus();
                } else {
                    // const formData = $(this).serialize();
                    var formData = new FormData($(this)[0]);
                    let dependantId = $(this).data('dependant-id');
                    if (dependantId) {
                        formData.append('dependantId', dependantId);
                    }
                    const fileInput = document.getElementById(`image-${formId}`);
                    if (fileInput && fileInput.files.length > 0) {
                        formData.append('dependant_profile_image', fileInput.files[0]);
                    }
                    console.log('id:', dependantId);
                    console.log('Form submitted via jQuery!');
                    console.log('Form data:', formData);
                    // You can now send this data using AJAX if needed

                    $.ajax({
                        type: "post",
                        url: "{{ route('dependant_personal_info') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            new Notify({
                                status: 'success',
                                title: 'Personal Information Updated',
                                text: 'Personal Information Updated Successfully',
                                effect: 'fade',
                                speed: 300,
                                showIcon: true,
                                showCloseButton: true,
                                autoclose: true,
                                autotimeout: 3000,
                                gap: 20,
                                distance: 20,
                                type: 1,
                                position: 'right top'
                            });



                        }
                    });

                }


            });
        });

        function saveEmergencyInfo1(dependantId) {
            if (!dependantId) {
                Snackbar.show({
                    text: 'Please Update The Personal Information First',
                    pos: 'bottom-center'
                });
                return
            }
            var emergencyContacts = [];
            $('.emergency-contact').each(function(index) {
                let data = {};
                $(this).find('input, select, textarea').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    data[name] = value;
                    if (name == "dec_name" && value.trim() == "") {

                        Snackbar.show({
                            text: 'Please Enter The Emergency Contact Name.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        return

                    } else if (name == "dec_phone_number" && value.trim() == "") {
                        Snackbar.show({
                            text: 'Please Enter The Emergency Phone Number.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        return
                    } else if (name == "dec_relationship_with_dependant" && value.trim() == "") {
                        Snackbar.show({
                            text: 'Please select your relation with dependant.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        return
                    }
                });

                emergencyContacts.push(data);
            });
            console.log(emergencyContacts)
            $.ajax({
                type: "POST",
                url: "{{ route('dependant_emergency_contacts') }}",
                data: JSON.stringify({
                    emergencyContacts: emergencyContacts,
                    dependantId: dependantId
                }),
                contentType: "application/json", // Needed for JSON
                success: function(response) {
                    console.log(response);
                    new Notify({
                        status: 'success',
                        title: 'Personal Information Updated',
                        text: 'Personal Information Updated Successfully',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 3000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                }
            });


        }

        function saveEmergencyInfo2() {
            new Notify({
                status: 'success',
                title: 'Emergency Contacts Updated',
                text: 'Emergency Contacts Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveEmergencyInfo3() {
            new Notify({
                status: 'success',
                title: 'Emergency Contacts Updated',
                text: 'Emergency Contacts Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveEmergencyInfo4() {
            new Notify({
                status: 'success',
                title: 'Emergency Contacts Updated',
                text: 'Emergency Contacts Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveGovtIdInfoBtn1(dependantId) {
            if (!dependantId) {
                Snackbar.show({
                    text: 'Please Update The Personal Information First',
                    pos: 'bottom-center'
                });
                return
            }
            var govtIds = [];
            $('.govt-id-proofs').each(function(index) {
                let data = {};
                $(this).find('input, select, textarea').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    data[name] = value;
                    if (name == "dgi_govt_id_name" && value.trim() == "") {

                        Snackbar.show({
                            text: 'Please Enter The Govt Id Name.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        return

                    } else if (name == "dgi_govt_id_number" && value.trim() == "") {
                        Snackbar.show({
                            text: 'Please Enter Govt Id Number.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        return
                    }
                });

                govtIds.push(data);
            });
            console.log(govtIds)
            $.ajax({
                type: "POST",
                url: "{{ route('dependant_govt_id') }}",
                data: JSON.stringify({
                    govtIds: govtIds,
                    dependantId: dependantId
                }),
                contentType: "application/json", // Needed for JSON
                success: function(response) {
                    console.log(response);
                    new Notify({
                        status: 'success',
                        title: 'Personal Information Updated',
                        text: 'Personal Information Updated Successfully',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 3000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                }
            });


        }

        function saveGovtIdInfoBtn2() {
            new Notify({
                status: 'success',
                title: 'Govt. ID Numbers Updated',
                text: 'Govt. ID Numbers Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveGovtIdInfoBtn3() {
            new Notify({
                status: 'success',
                title: 'Govt. ID Numbers Updated',
                text: 'Govt. ID Numbers Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveGovtIdInfoBtn4() {
            new Notify({
                status: 'success',
                title: 'Govt. ID Numbers Updated',
                text: 'Govt. ID Numbers Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveSpecialChallengesBtn1(dependantId) {
            if (!dependantId) {
                Snackbar.show({
                    text: 'Please Update The Personal Information First',
                    pos: 'bottom-center'
                });
                return
            }
            var specialChallenges = [];
            $('.special-challenges-remark').each(function(index) {
                let data = {};
                $(this).find('input, select, textarea').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    data[name] = value;
                    if (name == "dsc_special_challanges_name" && value.trim() == "") {

                        Snackbar.show({
                            text: 'Please Enter The Special Challenges Name.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        return
                    }
                });

                specialChallenges.push(data);
            });
            console.log(specialChallenges)
            $.ajax({
                type: "POST",
                url: "{{ route('dependant_special_challenges') }}",
                data: JSON.stringify({
                    specialChallenges: specialChallenges,
                    dependantId: dependantId
                }),
                contentType: "application/json", // Needed for JSON
                success: function(response) {
                    console.log(response);
                    new Notify({
                        status: 'success',
                        title: 'Personal Information Updated',
                        text: 'Personal Information Updated Successfully',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 3000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                }
            });


        }

        function saveSpecialChallengesBtn2() {
            new Notify({
                status: 'success',
                title: 'Special Challenges Updated',
                text: 'Special Challenges Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveSpecialChallengesBtn3() {
            new Notify({
                status: 'success',
                title: 'Special Challenges Updated',
                text: 'Special Challenges Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveSpecialChallengesBtn4() {
            new Notify({
                status: 'success',
                title: 'Special Challenges Updated',
                text: 'Special Challenges Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveAllergyInfoBtn1(dependantId) {
            if (
                $('#foodAllergy1').val().trim() === "" &&
                $('#medicationAllergy1').val().trim() === "" &&
                $('#enviormentAllergy1').val().trim() === "" &&
                $('#reactionType1').val().trim() === "" &&
                $('#firstResponse1').val().trim() === ""
            ) {
                Snackbar.show({
                    text: 'Please Give Any response to update Allergies.',
                    pos: 'bottom-center'
                });
                return; // ⬅️ This stops further execution if no inputs are filled
            }

            var formData = new FormData($('#AllergyInfoForm11')[0]);
            formData.append('dad_dependant_id', dependantId)
            console.log(formData);
            $.ajax({
                type: "POST",
                url: "{{ route('dependant_allergies') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log(response);
                    new Notify({
                        status: 'success',
                        title: 'Allergy Details Updated',
                        text: 'Allergy Details Updated Successfully',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 3000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });
                }
            });
        }


        function saveAllergyInfoBtn2() {
            new Notify({
                status: 'success',
                title: 'Allergy Details Updated',
                text: 'Allergy Details Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveAllergyInfoBtn3() {
            new Notify({
                status: 'success',
                title: 'Allergy Details Updated',
                text: 'Allergy Details Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }

        function saveAllergyInfoBtn4() {
            new Notify({
                status: 'success',
                title: 'Allergy Details Updated',
                text: 'Allergy Details Updated Successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
            setInterval(function(e) {
                window.location.reload();
            }, 2000);
        }
    </script>
@endsection
