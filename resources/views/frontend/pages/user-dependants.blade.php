@extends('frontend.layout.master_layout_user')
@section('main-content')
    @php
        $maxDependants = 3;
        $dependantsCount = min($dependants->count(), $maxDependants);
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
                            {{-- Always create Dependant 1 --}}
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="self-tab" data-bs-toggle="tab" href="#selfTab"
                                    role="tab" aria-controls="selfTab" aria-selected="true">
                                    Self
                                </a>
                            </li>

                            {{-- Now create other dependant tabs dynamically if exist --}}
                            @for ($i = 1; $i <= $dependantsCount; $i++)
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="dependant{{ $i }}-tab" data-bs-toggle="tab"
                                        href="#dependant{{ $i }}" role="tab"
                                        aria-controls="dependant{{ $i }}" aria-selected="false">
                                        Dependant {{ $i }}
                                    </a>
                                </li>
                            @endfor

                            {{-- Show "Add More" only if dependants are less than max --}}
                            @if ($dependantsCount < $maxDependants)
                                <li class="nav-item" role="presentation" id="addMoreTab">
                                    <a class="nav-link" id="addMore-tab" href="#">
                                        Add More <i class="fa fa-plus ms-2"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>


                    </div>
                </div>

                <div class="tab-pane fade active show" id="selfTab" role="tabpanel" aria-labelledby="self-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded ">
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
                                            <div class="circle1">
                                                <img class="profile-pic4"
                                                    src="{{ isset(Auth::user()->profile_image)
                                                        ? asset('assets/profile_image' . '/' . Auth::user()->profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}">
                                            </div>
                                            <div class="p-image1 cursor-pointer "
                                                data-dependant-id="{{ isset($selfDependant) && isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : null }}">
                                                <i class="fa fa-camera upload-button4 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input disabled id="image-userNGform1" class="file-upload4" type="file"
                                                    accept="image/*"
                                                    value="{{ isset(Auth::user()->profile_image)
                                                        ? asset('assets/profile_image' . '/' . Auth::user()->profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                    data-dependant-id="{{ isset($selfDependant) && isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : null }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span>
                                            <span>{{ isset($selfDependant) && isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : '____' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span>
                                            <span>{{ isset($selfDependant) && isset($selfDependant->created_at) ? \Carbon\Carbon::parse($selfDependant->created_at)->format('Y-m-d') : '__/__/__' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>{{ isset($selfDependant) && isset($selfDependant->updated_at) ? \Carbon\Carbon::parse($selfDependant->updated_at)->format('Y-m-d') : '__/__/__' }}</span>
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
                    <div class="card mb-4" id="personalInfoCard4">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails4">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="selfDependantForm"
                                data-dependant-id="{{ isset($selfDependant) && isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : null }}">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name-d1"placeholder="Enter Your Name"
                                            name="dependant_name" value="{{ auth()->user()->name }}">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant
                                        </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="your_relation_with_dependant">


                                            <option value="Self" selected>
                                                Self</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="dependant_dob"
                                                value="{{ isset(auth()->user()->dob) ? \Carbon\Carbon::parse(auth()->user()->dob)->format('Y-m-d') : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="dependant_blood_group">

                                            <option value="O+"
                                                {{ !isset($selfDependant->dependant_blood_group) || $selfDependant->dependant_blood_group == 'O+' ? 'selected' : null }}>
                                                O+</option>
                                            <option value="O-"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'O-' ? 'selected' : null }}>
                                                O-</option>
                                            <option value="B+"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'B+' ? 'selected' : null }}>
                                                B+</option>
                                            <option value="B-"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'B-' ? 'selected' : null }}>
                                                B-</option>
                                            <option value="A+"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'A+' ? 'selected' : null }}>
                                                A+</option>
                                            <option value="A-"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'A-' ? 'selected' : null }}>
                                                A-</option>
                                            <option value="AB+"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'AB+' ? 'selected' : null }}>
                                                AB+</option>
                                            <option value="AB-"
                                                {{ isset($selfDependant->dependant_blood_group) && $selfDependant->dependant_blood_group == 'AB-' ? 'selected' : null }}>
                                                AB-</option>

                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ !isset(auth()->user()->gender) || auth()->user()->gender == 'not to say' || !auth()->user()->gender ? 'active' : null }}"
                                                    data-opt-value="Prefer not to say">
                                                    Not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ isset(auth()->user()->gender) && isset(auth()->user()->gender) && auth()->user()->gender == 'male' ? 'active' : null }}"
                                                    data-opt-value="Male">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ isset(auth()->user()->gender) && isset(auth()->user()->gender) && auth()->user()->gender == 'female' ? 'active' : null }}"
                                                    data-opt-value="Female">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ isset(auth()->user()->gender) && isset(auth()->user()->gender) && auth()->user()->gender == 'other' ? 'active' : null }}"
                                                    data-opt-value="Other">
                                                    Other</div>
                                                <input id="dependantgender1" type="hidden" name="dependant_gender"
                                                    value="{{ isset(auth()->user()->gender) && auth()->user()->gender ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button id="cancelPersonalInfo4" type="button"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button id="savePersonalInfo4" type="submit"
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
                            <form action="#" method="post">
                                <div id="emergencyContact4" class="emergency-contact-container">
                                    @if (isset($selfDependant) &&
                                            !empty($selfDependant->emergency_contacts && $selfDependant->emergency_contacts->count() > 0))
                                        @forelse ($selfDependant->emergency_contacts as $index => $item)
                                            <div class="custom-form-group row emergency-contact"
                                                id="EmergencyRow{{ $index + 1 }}">
                                                <input type="hidden" name="dec_id" value="{{ $item->dec_id ?? '' }}">
                                                <div class="col-xl-3 col-lg-12">
                                                    <label class="mb-1 mt-3">Name</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        id="dec_name" name="dec_name"
                                                        value="{{ $item->dec_name ?? '' }}"
                                                        placeholder="Enter Your Name">
                                                </div>
                                                <div class="col-xl-7 col-lg-10 emergencyDetailsField{{ $index + 1 }}">
                                                    <div class="row">
                                                        <div class="col-xl-4 col-lg-4 ps-0">
                                                            <label class="mb-1 mt-3">Phone No.</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_phone_number"
                                                                value="{{ $item->dec_phone_number ?? '' }}"
                                                                placeholder="Enter Your Number">
                                                        </div>
                                                        <div class="col-xl-4 col-lg-4">
                                                            <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_additional_phone_number"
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
                                                        @if ($loop->first && $loop->last)
                                                            {{-- Only one item exists --}}
                                                            <span data-form-id="4"
                                                                class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                        @elseif ($loop->last)
                                                            {{-- Multiple items: last row gets both add and remove --}}
                                                            <span data-form-id="4"
                                                                class="add-newEmergencyContact  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            {{-- All middle rows just get remove --}}
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Initial one row if no emergency contact exists --}}
                                        <div class="custom-form-group row emergency-contact" id="EmergencyRow1">
                                            <input type="hidden" value="" name="dec_id">
                                            <div class="col-xl-3 col-lg-12">
                                                <label class="mb-1 mt-3">Name</label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled name="dec_name" placeholder="Enter Your Name"
                                                    value="">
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
                                                                <option value="{{ $relation }}">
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
                                                    {{-- Only one item exists --}}
                                                    <span data-form-id="4"
                                                        class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13  cursor-not-allowed">
                                                        <i class="fa fa-plus me-2"></i>Add More
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}


                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo4"
                                    onclick="saveEmergencyInfoForm({{ isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : 0 }},4)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers4">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo4">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post">
                                <div id="govtIdCardContainer4" class="govt-id-proofs-container">
                                    @if (isset($selfDependant) && !empty($selfDependant->govt_ids && $selfDependant->govt_ids->count() > 0))
                                        @forelse ($selfDependant->govt_ids as $index => $item)
                                            <div class="row govt-id-proofs" id="govtIdRow{{ $index + 1 }}">
                                                <input type="hidden" name="dgi_id" value="{{ $item->dgi_id ?? '' }}">

                                                <div class="col-xl-5 col-lg-4 col-md-6">
                                                    <label class="mb-1 mt-3">Choose Card</label>
                                                    <input type="text" name="dgi_govt_id_name"
                                                        class="cursor-not-allowed form-control" list="CardName" disabled
                                                        placeholder="Choose any Card or type"
                                                        value="{{ $item->dgi_govt_id_name }}">
                                                    <datalist id="CardName">
                                                        <option value="Aadhaar (INDIA)">
                                                        <option value="Disability ID (UDID - India)">
                                                        <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                    </datalist>
                                                </div>

                                                <div class="col-xl-5 col-lg-5 col-md-6">
                                                    <div class="mt-3">
                                                        <label class="mb-1">ID Number</label>
                                                        <input type="text"
                                                            class="form-control updateHovewr cursor-not-allowed" disabled
                                                            name="dgi_govt_id_number"
                                                            placeholder="Enter the selected ID number"
                                                            value="{{ $item->dgi_govt_id_number }}">
                                                    </div>
                                                </div>

                                                <div
                                                    class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                    @if ($loop->first && $loop->last)
                                                        <span data-form-id="4"
                                                            class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                    @elseif ($loop->last)
                                                        <span data-form-id="4"
                                                            class="add-govtid-btn govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                        <span data-form-id="4"
                                                            class="remove-govt-id govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @else
                                                        <span data-form-id="4"
                                                            class="remove-govt-id govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        <div class="row govt-id-proofs" id="govtIdRow1">
                                            <input type="hidden" name="dgi_id" value="">
                                            <div class="col-xl-5 col-lg-4 col-md-6">
                                                <label class="mb-1 mt-3">Choose Card</label>
                                                <input type="text" name="dgi_govt_id_name"
                                                    class="cursor-not-allowed form-control" list="CardName" disabled
                                                    placeholder="Choose any Card or type">
                                                <datalist id="CardName">
                                                    <option value="Aadhaar (INDIA)">
                                                    <option value="Disability ID (UDID - India)">
                                                    <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                </datalist>
                                            </div>

                                            <div class="col-xl-5 col-lg-5 col-md-6">
                                                <div class="mt-3">
                                                    <label class="mb-1">ID Number</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dgi_govt_id_number"
                                                        placeholder="Enter the selected ID number">
                                                </div>
                                            </div>

                                            <div
                                                class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                <span data-form-id="4"
                                                    class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                    <i class="fa fa-plus me-2"></i>Add More
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn4"
                                    onclick="saveGovtIdForm({{ isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : null }},4)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4 uniqueChallenges" id="uniqueChallenges4">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo4">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm4">
                                @csrf
                                <div id="specialChallenges4" class="special-challenges-container">
                                    @if (isset($selfDependant) &&
                                            !empty($selfDependant->special_challenges && $selfDependant->special_challenges->count() > 0))
                                        @forelse ($selfDependant->special_challenges as $index => $item)
                                            <div class="row formRow1 special-challenges-remark" id="formContainer4">
                                                <div class="col-xl-5 col-lg-5">
                                                    <input type="hidden" value="{{ $item->id }}" name="dsc_id">
                                                    <label for="lastName" class="mb-1">Select Challenges</label>
                                                    <select
                                                        class="form-select js-example-templating d-block cursor-not-allowed"
                                                        id="Relationship" disabled="disabled"
                                                        name="dsc_special_challanges_name">
                                                        <option value="" disabled>Select Challenge</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">
                                                            Communication
                                                            Challenges</option>
                                                        <option value="Non-verbal"
                                                            {{ $item->dsc_special_challanges_name == 'Non-verbal' ? 'selected' : '' }}>
                                                            Non-verbal</option>
                                                        <option value="Limited Vocabulary"
                                                            {{ $item->dsc_special_challanges_name == 'Limited Vocabulary' ? 'selected' : '' }}>
                                                            Limited Vocabulary</option>
                                                        <option value="Echolalia(Repeating words)"
                                                            {{ $item->dsc_special_challanges_name == 'Echolalia(Repeating words)' ? 'selected' : '' }}>
                                                            Echolalia(Repeating words)</option>
                                                        <option value="Difficulty following instructions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty following instructions' ? 'selected' : '' }}>
                                                            Difficulty following instructions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Behavioral
                                                            Challenges</option>
                                                        <option value="Aggression"
                                                            {{ $item->dsc_special_challanges_name == 'Aggression' ? 'selected' : '' }}>
                                                            Aggression</option>
                                                        <option value="Self-harm tendencies"
                                                            {{ $item->dsc_special_challanges_name == 'Self-harm tendencies' ? 'selected' : '' }}>
                                                            Self-harm tendencies</option>
                                                        <option value="Anxiety/Panic attacks"
                                                            {{ $item->dsc_special_challanges_name == 'Anxiety/Panic attacks' ? 'selected' : '' }}>
                                                            Anxiety/Panic attacks</option>
                                                        <option value="Sensory-seeking behaviors"
                                                            {{ $item->dsc_special_challanges_name == 'Sensory-seeking behaviors' ? 'selected' : '' }}>
                                                            Sensory-seeking behaviors</option>
                                                        <option value="Difficulty with transitions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with transitions' ? 'selected' : '' }}>
                                                            Difficulty with transitions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Motor &
                                                            coordination Challenges</option>
                                                        <option
                                                            value="Difficulty with fine motor skills(e.g., writing, tying shoelaces)"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with fine motor skills(e.g., writing, tying shoelaces)' ? 'selected' : '' }}>
                                                            Difficulty with fine motor skills(e.g., writing, tying
                                                            shoelaces)
                                                        </option>
                                                        <option value="Poor balance or coordination"
                                                            {{ $item->dsc_special_challanges_name == 'Poor balance or coordination' ? 'selected' : '' }}>
                                                            Poor balance or coordination</option>
                                                        <option
                                                            value="Challenges with gross motor skills(e.g., walking, jumping)"
                                                            {{ $item->dsc_special_challanges_name == 'Challenges with gross motor skills(e.g., walking, jumping)' ? 'selected' : '' }}>
                                                            Challenges with gross motor skills(e.g., walking, jumping)
                                                        </option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Cognitive
                                                            Challenges</option>
                                                        <option value="Learning difficulties"
                                                            {{ $item->dsc_special_challanges_name == 'Learning difficulties' ? 'selected' : '' }}>
                                                            Learning difficulties</option>
                                                        <option value="Short attention span"
                                                            {{ $item->dsc_special_challanges_name == 'Short attention span' ? 'selected' : '' }}>
                                                            Short attention span</option>
                                                        <option value="Difficulty processing information"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty processing information' ? 'selected' : '' }}>
                                                            Difficulty processing information</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Sensory
                                                            Sensitivities</option>
                                                        <option value="Hypersensitivity to sounds"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to sounds' ? 'selected' : '' }}>
                                                            Hypersensitivity to sounds</option>
                                                        <option value="Hypersensitivity to textures(Clothes,food)"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to textures(Clothes,food)' ? 'selected' : '' }}>
                                                            Hypersensitivity to textures(Clothes,food)</option>
                                                        <option value="Sensitivity to bright lights"
                                                            {{ $item->dsc_special_challanges_name == 'Sensitivity to bright lights' ? 'selected' : '' }}>
                                                            Sensitivity to bright lights</option>
                                                        <option value="Avoid certain smells/tastes"
                                                            {{ $item->dsc_special_challanges_name == 'Avoid certain smells/tastes' ? 'selected' : '' }}>
                                                            Avoid certain smells/tastes</option>
                                                        <option value="Other"
                                                            {{ $item->dsc_special_challanges_name == 'Other' ? 'selected' : '' }}>
                                                            Other</option>
                                                    </select>
                                                </div>

                                                <div class="col-xl-5 col-lg-5">
                                                    <label for="lastName" class="mb-1">Remarks If Any</label>
                                                    <textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled" name="dsc_remarks"
                                                        placeholder="Enter any additional challenges">{{ $item->dsc_remarks }}</textarea>
                                                </div>

                                                <div class="col-xl-2 col-lg-2 mt-auto">
                                                    <div class="special-challenges-btn-wrapper w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                        id="addMoreDescription1">
                                                        @if ($loop->first && $loop->last)
                                                            <span data-form-id="4"
                                                                class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                                <i class="fa fa-plus me-3"></i>Add More
                                                            </span>
                                                        @elseif ($loop->last)
                                                            <span data-form-id="4"
                                                                class="add-challenges-btn w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="4"
                                                                class="remove-challenges-btn  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            <span data-form-id="4"
                                                                class="remove-challenges-btn  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Render a default empty row if no data --}}
                                        <div class="row formRow1 special-challenges-remark" id="formContainer4">
                                            <div class="col-xl-5 col-lg-5">
                                                <input type="hidden" value="" name="dsc_id">
                                                <label for="lastName" class="mb-1 ">Select Challenges</label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    id="Relationship"disabled="disabled"
                                                    name="dsc_special_challanges_name">

                                                    <option value="" selected="">Select Challenge</option>
                                                    <option value="Communication Challenges" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Communication Challenges</option>

                                                    <option value="Non-verbal">Non-verbal</option>
                                                    <option value="Limited Vocabulary">Limited Vocabulary</option>
                                                    <option value="Echolalia(Repeating words)">Echolalia(Repeating
                                                        words)
                                                    </option>
                                                    <option value="Difficulty following instructions">Difficulty
                                                        following
                                                        instructions</option>
                                                    <option value="" disabled class="bg-light-blue text-dark w-600">
                                                        Behavioral Challenges</option>
                                                    <option value="Aggression">Aggression</option>
                                                    <option value="Self-harm tendencies">Self-harm tendencies</option>
                                                    <option value="Anxiety/Panic attacks">Anxiety/Panic attacks
                                                    </option>
                                                    <option value="Sensory-seeking behaviors">Sensory-seeking behaviors
                                                    </option>
                                                    <option value="Difficulty with transitions">Difficulty with
                                                        transitions
                                                    </option>
                                                    <option value="" disabled class="bg-light-blue text-dark w-600">
                                                        Motor & coordination Challenges</option>
                                                    <option
                                                        value="Difficulty with fine motor skills(e.g., writing,
                                            tying shoelaces)">
                                                        Difficulty with fine motor skills(e.g., writing,
                                                        tying shoelaces)</option>
                                                    <option value="Poor balance or coordination">Poor balance or
                                                        coordination
                                                    </option>
                                                    <option
                                                        value="Challenges with gross motor skills(e.g., walking,
                                            jumping)">
                                                        Challenges with gross motor skills(e.g., walking,
                                                        jumping)</option>
                                                    <option value="" disabled class="bg-light-blue text-dark w-600">
                                                        Cognitive Challenges</option>
                                                    <option value="Learning difficulties">Learning difficulties
                                                    </option>
                                                    <option value="Short attention span">Short attention span</option>
                                                    <option value="Difficulty processing information">Difficulty
                                                        processing
                                                        information</option>
                                                    <option value="" disabled class="bg-light-blue text-dark w-600">
                                                        Sensory Sensitivities</option>
                                                    <option value="Hypersensitivity to sounds">Hypersensitivity to
                                                        sounds
                                                    </option>
                                                    <option value="Hypersensitivity to textures(Clothes,food)">
                                                        Hypersensitivity
                                                        to textures(Clothes,food)</option>
                                                    <option value="Sensitivity to bright lights">Sensitivity to bright
                                                        lights
                                                    </option>
                                                    <option value="Avoid certain smells/tastes">Avoid certain
                                                        smells/tastes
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
                                                <div class=" special-challenges-btn-wrapper  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                    id="addMoreDescription1"><span data-form-id="4"
                                                        class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                        <i class="fa fa-plus me-3"></i>Add
                                                        More</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelSpecialChallenges4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn4"
                                    onclick="saveSpecialChallengesForm({{ isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : null }},4)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard4">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details</span>
                            <p class="cursor-pointer" id="AllergyInfoEditBtn4">Edit</p>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm4">
                                @csrf
                                @php
                                    $allergy = $selfDependant->allergies[0] ?? null;
                                @endphp

                                <div class="">
                                    <div class="row formRow11">
                                        <!-- Food Allergy -->
                                        <div class="col-xl-6">
                                            <input type="hidden" value="{{ $allergy->dad_id ?? '' }}" name="dad_id">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" id="foodAllergy4" name="dad_food_allergy_name"
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies"
                                                value="{{ $allergy->dad_food_allergy_name ?? '' }}">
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
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Medication Allergy -->
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies (If any)</label>
                                            <input id="medicationAllergy4"
                                                class="form-control updateHovewr cursor-not-allowed"
                                                name="dad_medication_allergy_name" disabled="disabled"
                                                placeholder="Enter Medication Allergies"
                                                value="{{ $allergy->dad_medication_allergy_name ?? '' }}">
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Environmental Allergy -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies</label>
                                                <input type="text" id="enviormentAllergy4"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" placeholder="Enter the environmental allergies"
                                                    name="dad_enviormental_allergy_name"
                                                    value="{{ $allergy->dad_enviormental_allergy_name ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Reaction Type -->
                                        @php
                                            $reactionType = $allergy->dad_reaction_type ?? '';
                                        @endphp
                                        <div class="col-xl-6">
                                            <label for="dad_reaction_type" class="mb-1 mt-3">Reaction Type</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="reactionType4" name="dad_reaction_type">
                                                <option value="" {{ $reactionType === '' ? 'selected' : '' }}>
                                                    Select
                                                    Reaction</option>
                                                <option value="Mild" {{ $reactionType === 'Mild' ? 'selected' : '' }}>
                                                    Mild</option>
                                                <option value="Moderate"
                                                    {{ $reactionType === 'Moderate' ? 'selected' : '' }}>Moderate</option>
                                                <option value="Severe" {{ $reactionType === 'Severe' ? 'selected' : '' }}>
                                                    Severe</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- First Response -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of
                                                    Exposure</label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="firstResponse4"
                                                    placeholder="Enter First Response in Case of Exposure"
                                                    name="dad_first_response"
                                                    value="{{ $allergy->dad_first_response ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>



                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn4" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn4"
                                    onclick="saveAllergyInfoForm({{ isset($selfDependant->dependant_id) ? $selfDependant->dependant_id : null }},4)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                </div>
                <div class="tab-pane fade" id="dependant1" role="tabpanel" aria-labelledby="dependant1-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded ">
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
                                            <div class="circle1">
                                                <img class="profile-pic1"
                                                    src="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[0]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}">
                                            </div>
                                            <div class="p-image1 cursor-pointer "
                                                data-dependant-id="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }}">
                                                <i class="fa fa-camera upload-button1 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input id="image-userNGform1" class="file-upload1" type="file"
                                                    accept="image/*"
                                                    value="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[0]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                    data-dependant-id="{{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }}" />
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
                                                    Not to say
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
                            <form action="#" method="post">
                                <div id="emergencyContact1" class="emergency-contact-container">
                                    @if (isset($dependants[0]) &&
                                            !empty($dependants[0]->emergency_contacts && $dependants[0]->emergency_contacts->count() > 0))
                                        @forelse ($dependants[0]->emergency_contacts as $index => $item)
                                            <div class="custom-form-group row emergency-contact"
                                                id="EmergencyRow{{ $index + 1 }}">
                                                <input type="hidden" name="dec_id" value="{{ $item->dec_id ?? '' }}">
                                                <div class="col-xl-3 col-lg-12">
                                                    <label class="mb-1 mt-3">Name</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        id="dec_name" name="dec_name"
                                                        value="{{ $item->dec_name ?? '' }}"
                                                        placeholder="Enter Your Name">
                                                </div>
                                                <div class="col-xl-7 col-lg-10 emergencyDetailsField{{ $index + 1 }}">
                                                    <div class="row">
                                                        <div class="col-xl-4 col-lg-4 ps-0">
                                                            <label class="mb-1 mt-3">Phone No.</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_phone_number"
                                                                value="{{ $item->dec_phone_number ?? '' }}"
                                                                placeholder="Enter Your Number">
                                                        </div>
                                                        <div class="col-xl-4 col-lg-4">
                                                            <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_additional_phone_number"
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
                                                        @if ($loop->first && $loop->last)
                                                            {{-- Only one item exists --}}
                                                            <span data-form-id="1"
                                                                class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                        @elseif ($loop->last)
                                                            {{-- Multiple items: last row gets both add and remove --}}
                                                            <span data-form-id="1"
                                                                class="add-newEmergencyContact  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            {{-- All middle rows just get remove --}}
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Initial one row if no emergency contact exists --}}
                                        <div class="custom-form-group row emergency-contact" id="EmergencyRow1">
                                            <input type="hidden" value="" name="dec_id">
                                            <div class="col-xl-3 col-lg-12">
                                                <label class="mb-1 mt-3">Name</label>
                                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                                    disabled name="dec_name" placeholder="Enter Your Name"
                                                    value="">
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
                                                                <option value="{{ $relation }}">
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
                                                    {{-- Only one item exists --}}
                                                    <span data-form-id="1"
                                                        class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                        <i class="fa fa-plus me-2"></i>Add More
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}


                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo1"
                                    onclick="saveEmergencyInfoForm({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : 0 }},1)"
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
                            <form action="#" method="post">
                                <div id="govtIdCardContainer1" class="govt-id-proofs-container">
                                    @if (isset($dependants[0]) && !empty($dependants[0]->govt_ids && $dependants[0]->govt_ids->count() > 0))
                                        @forelse ($dependants[0]->govt_ids as $index => $item)
                                            <div class="row govt-id-proofs" id="govtIdRow{{ $index + 1 }}">
                                                <input type="hidden" name="dgi_id" value="{{ $item->dgi_id ?? '' }}">

                                                <div class="col-xl-5 col-lg-4 col-md-6">
                                                    <label class="mb-1 mt-3">Choose Card</label>
                                                    <input type="text" name="dgi_govt_id_name"
                                                        class="cursor-not-allowed form-control" list="CardName" disabled
                                                        placeholder="Choose any Card or type"
                                                        value="{{ $item->dgi_govt_id_name }}">
                                                    <datalist id="CardName">
                                                        <option value="Aadhaar (INDIA)">
                                                        <option value="Disability ID (UDID - India)">
                                                        <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                    </datalist>
                                                </div>

                                                <div class="col-xl-5 col-lg-5 col-md-6">
                                                    <div class="mt-3">
                                                        <label class="mb-1">ID Number</label>
                                                        <input type="text"
                                                            class="form-control updateHovewr cursor-not-allowed" disabled
                                                            name="dgi_govt_id_number"
                                                            placeholder="Enter the selected ID number"
                                                            value="{{ $item->dgi_govt_id_number }}">
                                                    </div>
                                                </div>

                                                <div
                                                    class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                    @if ($loop->first && $loop->last)
                                                        <span data-form-id="1"
                                                            class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                    @elseif ($loop->last)
                                                        <span data-form-id="1"
                                                            class="add-govtid-btn govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                        <span data-form-id="1"
                                                            class="remove-govt-id govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @else
                                                        <span data-form-id="1"
                                                            class="remove-govt-id govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        <div class="row govt-id-proofs" id="govtIdRow1">
                                            <input type="hidden" name="dgi_id" value="">
                                            <div class="col-xl-5 col-lg-4 col-md-6">
                                                <label class="mb-1 mt-3">Choose Card</label>
                                                <input type="text" name="dgi_govt_id_name"
                                                    class="cursor-not-allowed form-control" list="CardName" disabled
                                                    placeholder="Choose any Card or type">
                                                <datalist id="CardName">
                                                    <option value="Aadhaar (INDIA)">
                                                    <option value="Disability ID (UDID - India)">
                                                    <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                </datalist>
                                            </div>

                                            <div class="col-xl-5 col-lg-5 col-md-6">
                                                <div class="mt-3">
                                                    <label class="mb-1">ID Number</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dgi_govt_id_number"
                                                        placeholder="Enter the selected ID number">
                                                </div>
                                            </div>

                                            <div
                                                class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                <span data-form-id="1"
                                                    class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                    <i class="fa fa-plus me-2"></i>Add More
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn1"
                                    onclick="saveGovtIdForm({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }},1)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4 uniqueChallenges" id="uniqueChallenges1">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo1">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm1">
                                @csrf
                                <div id="specialChallenges1" class="special-challenges-container">
                                    @if (isset($dependants[0]) &&
                                            !empty($dependants[0]->special_challenges && $dependants[0]->special_challenges->count() > 0))
                                        @forelse ($dependants[0]->special_challenges as $index => $item)
                                            <div class="row formRow1 special-challenges-remark" id="formContainer1">
                                                <div class="col-xl-5 col-lg-5">
                                                    <input type="hidden" value="{{ $item->id }}"
                                                        name="dsc_id">
                                                    <label for="lastName" class="mb-1">Select Challenges</label>
                                                    <select
                                                        class="form-select js-example-templating d-block cursor-not-allowed"
                                                        id="Relationship" disabled="disabled"
                                                        name="dsc_special_challanges_name">
                                                        <option value="" disabled>Select Challenge</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">
                                                            Communication
                                                            Challenges</option>
                                                        <option value="Non-verbal"
                                                            {{ $item->dsc_special_challanges_name == 'Non-verbal' ? 'selected' : '' }}>
                                                            Non-verbal</option>
                                                        <option value="Limited Vocabulary"
                                                            {{ $item->dsc_special_challanges_name == 'Limited Vocabulary' ? 'selected' : '' }}>
                                                            Limited Vocabulary</option>
                                                        <option value="Echolalia(Repeating words)"
                                                            {{ $item->dsc_special_challanges_name == 'Echolalia(Repeating words)' ? 'selected' : '' }}>
                                                            Echolalia(Repeating words)</option>
                                                        <option value="Difficulty following instructions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty following instructions' ? 'selected' : '' }}>
                                                            Difficulty following instructions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Behavioral
                                                            Challenges</option>
                                                        <option value="Aggression"
                                                            {{ $item->dsc_special_challanges_name == 'Aggression' ? 'selected' : '' }}>
                                                            Aggression</option>
                                                        <option value="Self-harm tendencies"
                                                            {{ $item->dsc_special_challanges_name == 'Self-harm tendencies' ? 'selected' : '' }}>
                                                            Self-harm tendencies</option>
                                                        <option value="Anxiety/Panic attacks"
                                                            {{ $item->dsc_special_challanges_name == 'Anxiety/Panic attacks' ? 'selected' : '' }}>
                                                            Anxiety/Panic attacks</option>
                                                        <option value="Sensory-seeking behaviors"
                                                            {{ $item->dsc_special_challanges_name == 'Sensory-seeking behaviors' ? 'selected' : '' }}>
                                                            Sensory-seeking behaviors</option>
                                                        <option value="Difficulty with transitions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with transitions' ? 'selected' : '' }}>
                                                            Difficulty with transitions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Motor &
                                                            coordination Challenges</option>
                                                        <option
                                                            value="Difficulty with fine motor skills(e.g., writing, tying shoelaces)"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with fine motor skills(e.g., writing, tying shoelaces)' ? 'selected' : '' }}>
                                                            Difficulty with fine motor skills(e.g., writing, tying
                                                            shoelaces)
                                                        </option>
                                                        <option value="Poor balance or coordination"
                                                            {{ $item->dsc_special_challanges_name == 'Poor balance or coordination' ? 'selected' : '' }}>
                                                            Poor balance or coordination</option>
                                                        <option
                                                            value="Challenges with gross motor skills(e.g., walking, jumping)"
                                                            {{ $item->dsc_special_challanges_name == 'Challenges with gross motor skills(e.g., walking, jumping)' ? 'selected' : '' }}>
                                                            Challenges with gross motor skills(e.g., walking, jumping)
                                                        </option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Cognitive
                                                            Challenges</option>
                                                        <option value="Learning difficulties"
                                                            {{ $item->dsc_special_challanges_name == 'Learning difficulties' ? 'selected' : '' }}>
                                                            Learning difficulties</option>
                                                        <option value="Short attention span"
                                                            {{ $item->dsc_special_challanges_name == 'Short attention span' ? 'selected' : '' }}>
                                                            Short attention span</option>
                                                        <option value="Difficulty processing information"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty processing information' ? 'selected' : '' }}>
                                                            Difficulty processing information</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Sensory
                                                            Sensitivities</option>
                                                        <option value="Hypersensitivity to sounds"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to sounds' ? 'selected' : '' }}>
                                                            Hypersensitivity to sounds</option>
                                                        <option value="Hypersensitivity to textures(Clothes,food)"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to textures(Clothes,food)' ? 'selected' : '' }}>
                                                            Hypersensitivity to textures(Clothes,food)</option>
                                                        <option value="Sensitivity to bright lights"
                                                            {{ $item->dsc_special_challanges_name == 'Sensitivity to bright lights' ? 'selected' : '' }}>
                                                            Sensitivity to bright lights</option>
                                                        <option value="Avoid certain smells/tastes"
                                                            {{ $item->dsc_special_challanges_name == 'Avoid certain smells/tastes' ? 'selected' : '' }}>
                                                            Avoid certain smells/tastes</option>
                                                        <option value="Other"
                                                            {{ $item->dsc_special_challanges_name == 'Other' ? 'selected' : '' }}>
                                                            Other</option>
                                                    </select>
                                                </div>

                                                <div class="col-xl-5 col-lg-5">
                                                    <label for="lastName" class="mb-1">Remarks If Any</label>
                                                    <textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                        name="dsc_remarks" placeholder="Enter any additional challenges">{{ $item->dsc_remarks }}</textarea>
                                                </div>

                                                <div class="col-xl-2 col-lg-2 mt-auto">
                                                    <div class="special-challenges-btn-wrapper w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                        id="addMoreDescription1">
                                                        @if ($loop->first && $loop->last)
                                                            <span data-form-id="1"
                                                                class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                                <i class="fa fa-plus me-3"></i>Add More
                                                            </span>
                                                        @elseif ($loop->last)
                                                            <span data-form-id="1"
                                                                class="add-challenges-btn w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="1"
                                                                class="remove-challenges-btn  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            <span data-form-id="1"
                                                                class="remove-challenges-btn  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed"">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Render a default empty row if no data --}}
                                        <div class="row formRow1 special-challenges-remark" id="formContainer1">
                                            <div class="col-xl-5 col-lg-5">
                                                <input type="hidden" value="" name="dsc_id">
                                                <label for="lastName" class="mb-1 ">Select Challenges</label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    id="Relationship"disabled="disabled"
                                                    name="dsc_special_challanges_name">

                                                    <option value="" selected="">Select Challenge</option>
                                                    <option value="Communication Challenges" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Communication Challenges</option>

                                                    <option value="Non-verbal">Non-verbal</option>
                                                    <option value="Limited Vocabulary">Limited Vocabulary</option>
                                                    <option value="Echolalia(Repeating words)">Echolalia(Repeating
                                                        words)
                                                    </option>
                                                    <option value="Difficulty following instructions">Difficulty
                                                        following
                                                        instructions</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Behavioral Challenges</option>
                                                    <option value="Aggression">Aggression</option>
                                                    <option value="Self-harm tendencies">Self-harm tendencies</option>
                                                    <option value="Anxiety/Panic attacks">Anxiety/Panic attacks
                                                    </option>
                                                    <option value="Sensory-seeking behaviors">Sensory-seeking behaviors
                                                    </option>
                                                    <option value="Difficulty with transitions">Difficulty with
                                                        transitions
                                                    </option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Motor & coordination Challenges</option>
                                                    <option
                                                        value="Difficulty with fine motor skills(e.g., writing,
                                            tying shoelaces)">
                                                        Difficulty with fine motor skills(e.g., writing,
                                                        tying shoelaces)</option>
                                                    <option value="Poor balance or coordination">Poor balance or
                                                        coordination
                                                    </option>
                                                    <option
                                                        value="Challenges with gross motor skills(e.g., walking,
                                            jumping)">
                                                        Challenges with gross motor skills(e.g., walking,
                                                        jumping)</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Cognitive Challenges</option>
                                                    <option value="Learning difficulties">Learning difficulties
                                                    </option>
                                                    <option value="Short attention span">Short attention span</option>
                                                    <option value="Difficulty processing information">Difficulty
                                                        processing
                                                        information</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Sensory Sensitivities</option>
                                                    <option value="Hypersensitivity to sounds">Hypersensitivity to
                                                        sounds
                                                    </option>
                                                    <option value="Hypersensitivity to textures(Clothes,food)">
                                                        Hypersensitivity
                                                        to textures(Clothes,food)</option>
                                                    <option value="Sensitivity to bright lights">Sensitivity to bright
                                                        lights
                                                    </option>
                                                    <option value="Avoid certain smells/tastes">Avoid certain
                                                        smells/tastes
                                                    </option>
                                                    <option value="Other">Other</option>
                                                </select>

                                            </div>
                                            <div class="col-xl-5 col-lg-5">
                                                <label for="lastName" class="mb-1 ">Remarks If Any
                                                </label>
                                                <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                    name="dsc_remarks" placeholder="Enter any additional challenges"></Textarea>

                                            </div>
                                            <div class="col-xl-2 col-lg-2 mt-auto">
                                                <div class=" special-challenges-btn-wrapper  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                    id="addMoreDescription1"><span data-form-id="1"
                                                        class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                        <i class="fa fa-plus me-3"></i>Add
                                                        More</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelSpecialChallenges1"
                                    class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn1"
                                    onclick="saveSpecialChallengesForm({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }},1)"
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
                            <form action="#" method="post" id="AllergyInfoForm1">
                                @csrf
                                @php
                                    $allergy = $dependants[0]->allergies[0] ?? null;
                                @endphp

                                <div class="">
                                    <div class="row formRow11">
                                        <!-- Food Allergy -->
                                        <div class="col-xl-6">
                                            <input type="hidden" value="{{ $allergy->dad_id ?? '' }}"
                                                name="dad_id">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" id="foodAllergy1" name="dad_food_allergy_name"
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies"
                                                value="{{ $allergy->dad_food_allergy_name ?? '' }}">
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
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Medication Allergy -->
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies (If any)</label>
                                            <input id="medicationAllergy1"
                                                class="form-control updateHovewr cursor-not-allowed"
                                                name="dad_medication_allergy_name" disabled="disabled"
                                                placeholder="Enter Medication Allergies"
                                                value="{{ $allergy->dad_medication_allergy_name ?? '' }}">
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Environmental Allergy -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies</label>
                                                <input type="text" id="enviormentAllergy1"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" placeholder="Enter the environmental allergies"
                                                    name="dad_enviormental_allergy_name"
                                                    value="{{ $allergy->dad_enviormental_allergy_name ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Reaction Type -->
                                        @php
                                            $reactionType = $allergy->dad_reaction_type ?? '';
                                        @endphp
                                        <div class="col-xl-6">
                                            <label for="dad_reaction_type" class="mb-1 mt-3">Reaction Type</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="reactionType1" name="dad_reaction_type">
                                                <option value="" {{ $reactionType === '' ? 'selected' : '' }}>
                                                    Select
                                                    Reaction</option>
                                                <option value="Mild" {{ $reactionType === 'Mild' ? 'selected' : '' }}>
                                                    Mild</option>
                                                <option value="Moderate"
                                                    {{ $reactionType === 'Moderate' ? 'selected' : '' }}>Moderate</option>
                                                <option value="Severe"
                                                    {{ $reactionType === 'Severe' ? 'selected' : '' }}>
                                                    Severe</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- First Response -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of
                                                    Exposure</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="firstResponse1"
                                                    placeholder="Enter First Response in Case of Exposure"
                                                    name="dad_first_response"
                                                    value="{{ $allergy->dad_first_response ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>



                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn1"
                                    onclick="saveAllergyInfoForm({{ $dependantsCount > 0 && isset($dependants[0]->dependant_id) ? $dependants[0]->dependant_id : null }},1)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->


                </div>
                <div class="tab-pane fade" id="dependant2" role="tabpane" aria-labelledby="dependant2-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded ">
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
                                            <div class="circle1">
                                                <img class="profile-pic2"
                                                    src="{{ $dependantsCount > 1 && isset($dependants[1]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[1]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}">
                                            </div>
                                            <div class="p-image1 cursor-pointer "
                                                data-dependant-id="{{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : null }}">
                                                <i class="fa fa-camera upload-button2 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input id="image-userNGform1" class="file-upload2" type="file"
                                                    accept="image/*"
                                                    value="{{ $dependantsCount > 1 && isset($dependants[1]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[1]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                    data-dependant-id="{{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : null }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span>
                                            <span>{{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : '____' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span>
                                            <span>{{ $dependantsCount > 1 && isset($dependants[1]->created_at) ? $dependants[1]->dependant_id : '__/__/__' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>{{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->updated_at : '__/__/__' }}</span>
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
                    <div class="card mb-4" id="personalInfoCard2">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails2">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="userNGform2"
                                data-dependant-id="{{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : null }}">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name-d1"placeholder="Enter Your Name"
                                            name="dependant_name"
                                            value="{{ $dependantsCount > 1 && isset($dependants[1]->dependant_name) ? $dependants[1]->dependant_name : null }}">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant
                                        </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="your_relation_with_dependant">


                                            <option value=""
                                                {{ $dependantsCount < 1 || !isset($dependants[1]->your_relation_with_dependant) ? 'selected' : null }}>
                                                Select Relation</option>
                                            <option value="Mother"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Mother' ? 'selected' : null }}>
                                                Mother</option>
                                            <option value="Father"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Father' ? 'selected' : null }}>
                                                Father</option>
                                            <option value="Grandfather"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Grandfather' ? 'selected' : null }}>
                                                Grandfather</option>
                                            <option value="Legal Guardian"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Legal Guardian' ? 'selected' : null }}>
                                                Legal Guardian</option>
                                            <option value="Sibling"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Sibling' ? 'selected' : null }}>
                                                Sibling</option>
                                            <option value="Other Family Member"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Other Family Member' ? 'selected' : null }}>
                                                Other Family Member</option>
                                            <option value="Caregiver"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Caregiver' ? 'selected' : null }}>
                                                Caregiver</option>
                                            <option value="Special Educator"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Special Educator' ? 'selected' : null }}>
                                                Special Educator</option>
                                            <option value="Therapist"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Therapist' ? 'selected' : null }}>
                                                Therapist</option>
                                            <option value="Other"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->your_relation_with_dependant)) && $dependants[1]->your_relation_with_dependant == 'Other' ? 'selected' : null }}>
                                                Other (Pls mention)</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="dependant_dob"
                                                value="{{ $dependantsCount > 1 || isset($dependants[1]->dependant_dob) ? $dependants[1]->dependant_dob : null }}">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="dependant_blood_group">

                                            <option value="O+"
                                                {{ $dependantsCount < 1 || !isset($dependants[1]->dependant_blood_group) || $dependants[1]->dependant_blood_group == 'O+' ? 'selected' : null }}>
                                                O+</option>
                                            <option value="O-"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'O-' ? 'selected' : null }}>
                                                O-</option>
                                            <option value="B+"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'B+' ? 'selected' : null }}>
                                                B+</option>
                                            <option value="B-"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'B-' ? 'selected' : null }}>
                                                B-</option>
                                            <option value="A+"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'A+' ? 'selected' : null }}>
                                                A+</option>
                                            <option value="A-"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'A-' ? 'selected' : null }}>
                                                A-</option>
                                            <option value="AB+"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'AB+' ? 'selected' : null }}>
                                                AB+</option>
                                            <option value="AB-"
                                                {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_blood_group)) && $dependants[1]->dependant_blood_group == 'AB-' ? 'selected' : null }}>
                                                AB-</option>

                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ $dependantsCount < 1 || !isset($dependants[1]->dependant_gender) || $dependants[1]->dependant_gender == 'Prefer not to say' || !$dependants[1]->dependant_gender ? 'active' : null }}"
                                                    data-opt-value="Prefer not to say">
                                                    Not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_gender)) && $dependants[1]->dependant_gender == 'Male' ? 'active' : null }}"
                                                    data-opt-value="Male">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_gender)) && $dependants[1]->dependant_gender == 'Female' ? 'active' : null }}"
                                                    data-opt-value="Female">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ ($dependantsCount > 1 || isset($dependants[1]->dependant_gender)) && $dependants[1]->dependant_gender == 'Other' ? 'active' : null }}"
                                                    data-opt-value="Other">
                                                    Other</div>
                                                <input id="dependantgender1" type="hidden" name="dependant_gender"
                                                    value="{{ $dependants[1]->dependant_gender ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button id="cancelPersonalInfo2" type="button"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button id="savePersonalInfo2" type="submit"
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
                            <form action="#" method="post">
                                <div id="emergencyContact2" class="emergency-contact-container">
                                    @if (isset($dependants[1]) &&
                                            !empty($dependants[1]->emergency_contacts && $dependants[1]->emergency_contacts->count() > 0))
                                        @forelse ($dependants[1]->emergency_contacts as $index => $item)
                                            <div class="custom-form-group row emergency-contact"
                                                id="EmergencyRow{{ $index + 1 }}">
                                                <input type="hidden" name="dec_id"
                                                    value="{{ $item->dec_id ?? '' }}">
                                                <div class="col-xl-3 col-lg-12">
                                                    <label class="mb-1 mt-3">Name</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        id="dec_name" name="dec_name"
                                                        value="{{ $item->dec_name ?? '' }}"
                                                        placeholder="Enter Your Name">
                                                </div>
                                                <div
                                                    class="col-xl-7 col-lg-10 emergencyDetailsField{{ $index + 1 }}">
                                                    <div class="row">
                                                        <div class="col-xl-4 col-lg-4 ps-0">
                                                            <label class="mb-1 mt-3">Phone No.</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_phone_number"
                                                                value="{{ $item->dec_phone_number ?? '' }}"
                                                                placeholder="Enter Your Number">
                                                        </div>
                                                        <div class="col-xl-4 col-lg-4">
                                                            <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_additional_phone_number"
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
                                                        @if ($loop->first && $loop->last)
                                                            {{-- Only one item exists --}}
                                                            <span data-form-id="2"
                                                                class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                        @elseif ($loop->last)
                                                            {{-- Multiple items: last row gets both add and remove --}}
                                                            <span data-form-id="2"
                                                                class="add-newEmergencyContact  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            {{-- All middle rows just get remove --}}
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Initial one row if no emergency contact exists --}}
                                        <div class="custom-form-group row emergency-contact" id="EmergencyRow1">
                                            <input type="hidden" value="" name="dec_id">
                                            <div class="col-xl-3 col-lg-12">
                                                <label class="mb-1 mt-3">Name</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed" disabled
                                                    name="dec_name" placeholder="Enter Your Name" value="">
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
                                                                <option value="{{ $relation }}">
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
                                                    {{-- Only one item exists --}}
                                                    <span data-form-id="2"
                                                        class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                        <i class="fa fa-plus me-2"></i>Add More
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}


                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo2"
                                    onclick="saveEmergencyInfoForm({{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : 0 }},2)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers2">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo2">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post">
                                <div id="govtIdCardContainer2" class="govt-id-proofs-container">
                                    @if (isset($dependants[1]) && !empty($dependants[1]->govt_ids && $dependants[1]->govt_ids->count() > 0))
                                        @forelse ($dependants[1]->govt_ids as $index => $item)
                                            <div class="row govt-id-proofs" id="govtIdRow{{ $index + 1 }}">
                                                <input type="hidden" name="dgi_id"
                                                    value="{{ $item->dgi_id ?? '' }}">

                                                <div class="col-xl-5 col-lg-4 col-md-6">
                                                    <label class="mb-1 mt-3">Choose Card</label>
                                                    <input type="text" name="dgi_govt_id_name"
                                                        class="cursor-not-allowed form-control" list="CardName" disabled
                                                        placeholder="Choose any Card or type"
                                                        value="{{ $item->dgi_govt_id_name }}">
                                                    <datalist id="CardName">
                                                        <option value="Aadhaar (INDIA)">
                                                        <option value="Disability ID (UDID - India)">
                                                        <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                    </datalist>
                                                </div>

                                                <div class="col-xl-5 col-lg-5 col-md-6">
                                                    <div class="mt-3">
                                                        <label class="mb-1">ID Number</label>
                                                        <input type="text"
                                                            class="form-control updateHovewr cursor-not-allowed" disabled
                                                            name="dgi_govt_id_number"
                                                            placeholder="Enter the selected ID number"
                                                            value="{{ $item->dgi_govt_id_number }}">
                                                    </div>
                                                </div>

                                                <div
                                                    class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                    @if ($loop->first && $loop->last)
                                                        <span data-form-id="2"
                                                            class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                    @elseif ($loop->last)
                                                        <span data-form-id="2"
                                                            class="add-govtid-btn govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                        <span data-form-id="2"
                                                            class="remove-govt-id govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @else
                                                        <span data-form-id="2"
                                                            class="remove-govt-id govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        <div class="row govt-id-proofs" id="govtIdRow1">
                                            <input type="hidden" name="dgi_id" value="">
                                            <div class="col-xl-5 col-lg-4 col-md-6">
                                                <label class="mb-1 mt-3">Choose Card</label>
                                                <input type="text" name="dgi_govt_id_name"
                                                    class="cursor-not-allowed form-control" list="CardName" disabled
                                                    placeholder="Choose any Card or type">
                                                <datalist id="CardName">
                                                    <option value="Aadhaar (INDIA)">
                                                    <option value="Disability ID (UDID - India)">
                                                    <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                </datalist>
                                            </div>

                                            <div class="col-xl-5 col-lg-5 col-md-6">
                                                <div class="mt-3">
                                                    <label class="mb-1">ID Number</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dgi_govt_id_number"
                                                        placeholder="Enter the selected ID number">
                                                </div>
                                            </div>

                                            <div
                                                class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                <span data-form-id="2"
                                                    class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                    <i class="fa fa-plus me-2"></i>Add More
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn2"
                                    onclick="saveGovtIdForm({{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : null }},2)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4 uniqueChallenges" id="uniqueChallenges2">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo2">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm2">
                                @csrf
                                <div id="specialChallenges2" class="special-challenges-container">
                                    @if (isset($dependants[1]) &&
                                            !empty($dependants[1]->special_challenges && $dependants[1]->special_challenges->count() > 0))
                                        @forelse ($dependants[1]->special_challenges as $index => $item)
                                            <div class="row formRow1 special-challenges-remark" id="formContainer2">
                                                <div class="col-xl-5 col-lg-5">
                                                    <input type="hidden" value="{{ $item->id }}"
                                                        name="dsc_id">
                                                    <label for="lastName" class="mb-1">Select Challenges</label>
                                                    <select
                                                        class="form-select js-example-templating d-block cursor-not-allowed"
                                                        id="Relationship" disabled="disabled"
                                                        name="dsc_special_challanges_name">
                                                        <option value="" disabled>Select Challenge</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">
                                                            Communication
                                                            Challenges</option>
                                                        <option value="Non-verbal"
                                                            {{ $item->dsc_special_challanges_name == 'Non-verbal' ? 'selected' : '' }}>
                                                            Non-verbal</option>
                                                        <option value="Limited Vocabulary"
                                                            {{ $item->dsc_special_challanges_name == 'Limited Vocabulary' ? 'selected' : '' }}>
                                                            Limited Vocabulary</option>
                                                        <option value="Echolalia(Repeating words)"
                                                            {{ $item->dsc_special_challanges_name == 'Echolalia(Repeating words)' ? 'selected' : '' }}>
                                                            Echolalia(Repeating words)</option>
                                                        <option value="Difficulty following instructions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty following instructions' ? 'selected' : '' }}>
                                                            Difficulty following instructions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Behavioral
                                                            Challenges</option>
                                                        <option value="Aggression"
                                                            {{ $item->dsc_special_challanges_name == 'Aggression' ? 'selected' : '' }}>
                                                            Aggression</option>
                                                        <option value="Self-harm tendencies"
                                                            {{ $item->dsc_special_challanges_name == 'Self-harm tendencies' ? 'selected' : '' }}>
                                                            Self-harm tendencies</option>
                                                        <option value="Anxiety/Panic attacks"
                                                            {{ $item->dsc_special_challanges_name == 'Anxiety/Panic attacks' ? 'selected' : '' }}>
                                                            Anxiety/Panic attacks</option>
                                                        <option value="Sensory-seeking behaviors"
                                                            {{ $item->dsc_special_challanges_name == 'Sensory-seeking behaviors' ? 'selected' : '' }}>
                                                            Sensory-seeking behaviors</option>
                                                        <option value="Difficulty with transitions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with transitions' ? 'selected' : '' }}>
                                                            Difficulty with transitions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Motor &
                                                            coordination Challenges</option>
                                                        <option
                                                            value="Difficulty with fine motor skills(e.g., writing, tying shoelaces)"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with fine motor skills(e.g., writing, tying shoelaces)' ? 'selected' : '' }}>
                                                            Difficulty with fine motor skills(e.g., writing, tying
                                                            shoelaces)
                                                        </option>
                                                        <option value="Poor balance or coordination"
                                                            {{ $item->dsc_special_challanges_name == 'Poor balance or coordination' ? 'selected' : '' }}>
                                                            Poor balance or coordination</option>
                                                        <option
                                                            value="Challenges with gross motor skills(e.g., walking, jumping)"
                                                            {{ $item->dsc_special_challanges_name == 'Challenges with gross motor skills(e.g., walking, jumping)' ? 'selected' : '' }}>
                                                            Challenges with gross motor skills(e.g., walking, jumping)
                                                        </option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Cognitive
                                                            Challenges</option>
                                                        <option value="Learning difficulties"
                                                            {{ $item->dsc_special_challanges_name == 'Learning difficulties' ? 'selected' : '' }}>
                                                            Learning difficulties</option>
                                                        <option value="Short attention span"
                                                            {{ $item->dsc_special_challanges_name == 'Short attention span' ? 'selected' : '' }}>
                                                            Short attention span</option>
                                                        <option value="Difficulty processing information"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty processing information' ? 'selected' : '' }}>
                                                            Difficulty processing information</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Sensory
                                                            Sensitivities</option>
                                                        <option value="Hypersensitivity to sounds"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to sounds' ? 'selected' : '' }}>
                                                            Hypersensitivity to sounds</option>
                                                        <option value="Hypersensitivity to textures(Clothes,food)"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to textures(Clothes,food)' ? 'selected' : '' }}>
                                                            Hypersensitivity to textures(Clothes,food)</option>
                                                        <option value="Sensitivity to bright lights"
                                                            {{ $item->dsc_special_challanges_name == 'Sensitivity to bright lights' ? 'selected' : '' }}>
                                                            Sensitivity to bright lights</option>
                                                        <option value="Avoid certain smells/tastes"
                                                            {{ $item->dsc_special_challanges_name == 'Avoid certain smells/tastes' ? 'selected' : '' }}>
                                                            Avoid certain smells/tastes</option>
                                                        <option value="Other"
                                                            {{ $item->dsc_special_challanges_name == 'Other' ? 'selected' : '' }}>
                                                            Other</option>
                                                    </select>
                                                </div>

                                                <div class="col-xl-5 col-lg-5">
                                                    <label for="lastName" class="mb-1">Remarks If Any</label>
                                                    <textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                        name="dsc_remarks" placeholder="Enter any additional challenges">{{ $item->dsc_remarks }}</textarea>
                                                </div>

                                                <div class="col-xl-2 col-lg-2 mt-auto">
                                                    <div class="special-challenges-btn-wrapper w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                        id="addMoreDescription1">
                                                        @if ($loop->first && $loop->last)
                                                            <span data-form-id="2"
                                                                class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                                <i class="fa fa-plus me-3"></i>Add More
                                                            </span>
                                                        @elseif ($loop->last)
                                                            <span data-form-id="2"
                                                                class="add-challenges-btn w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="2"
                                                                class="remove-challenges-btn  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            <span data-form-id="2"
                                                                class="remove-challenges-btn  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Render a default empty row if no data --}}
                                        <div class="row formRow1 special-challenges-remark" id="formContainer2">
                                            <div class="col-xl-5 col-lg-5">
                                                <input type="hidden" value="" name="dsc_id">
                                                <label for="lastName" class="mb-1 ">Select Challenges</label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    id="Relationship"disabled="disabled"
                                                    name="dsc_special_challanges_name">

                                                    <option value="" selected="">Select Challenge</option>
                                                    <option value="Communication Challenges" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Communication Challenges</option>

                                                    <option value="Non-verbal">Non-verbal</option>
                                                    <option value="Limited Vocabulary">Limited Vocabulary</option>
                                                    <option value="Echolalia(Repeating words)">Echolalia(Repeating
                                                        words)
                                                    </option>
                                                    <option value="Difficulty following instructions">Difficulty
                                                        following
                                                        instructions</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Behavioral Challenges</option>
                                                    <option value="Aggression">Aggression</option>
                                                    <option value="Self-harm tendencies">Self-harm tendencies</option>
                                                    <option value="Anxiety/Panic attacks">Anxiety/Panic attacks
                                                    </option>
                                                    <option value="Sensory-seeking behaviors">Sensory-seeking behaviors
                                                    </option>
                                                    <option value="Difficulty with transitions">Difficulty with
                                                        transitions
                                                    </option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Motor & coordination Challenges</option>
                                                    <option
                                                        value="Difficulty with fine motor skills(e.g., writing,
                                            tying shoelaces)">
                                                        Difficulty with fine motor skills(e.g., writing,
                                                        tying shoelaces)</option>
                                                    <option value="Poor balance or coordination">Poor balance or
                                                        coordination
                                                    </option>
                                                    <option
                                                        value="Challenges with gross motor skills(e.g., walking,
                                            jumping)">
                                                        Challenges with gross motor skills(e.g., walking,
                                                        jumping)</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Cognitive Challenges</option>
                                                    <option value="Learning difficulties">Learning difficulties
                                                    </option>
                                                    <option value="Short attention span">Short attention span</option>
                                                    <option value="Difficulty processing information">Difficulty
                                                        processing
                                                        information</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Sensory Sensitivities</option>
                                                    <option value="Hypersensitivity to sounds">Hypersensitivity to
                                                        sounds
                                                    </option>
                                                    <option value="Hypersensitivity to textures(Clothes,food)">
                                                        Hypersensitivity
                                                        to textures(Clothes,food)</option>
                                                    <option value="Sensitivity to bright lights">Sensitivity to bright
                                                        lights
                                                    </option>
                                                    <option value="Avoid certain smells/tastes">Avoid certain
                                                        smells/tastes
                                                    </option>
                                                    <option value="Other">Other</option>
                                                </select>

                                            </div>
                                            <div class="col-xl-5 col-lg-5">
                                                <label for="lastName" class="mb-1 ">Remarks If Any
                                                </label>
                                                <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                    name="dsc_remarks" placeholder="Enter any additional challenges"></Textarea>

                                            </div>
                                            <div class="col-xl-2 col-lg-2 mt-auto">
                                                <div class=" special-challenges-btn-wrapper  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                    id="addMoreDescription1"><span data-form-id="2"
                                                        class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                        <i class="fa fa-plus me-3"></i>Add
                                                        More</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelSpecialChallenges2"
                                    class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn2"
                                    onclick="saveSpecialChallengesForm({{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : null }},2)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard2">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details</span>
                            <p class="cursor-pointer" id="AllergyInfoEditBtn1">Edit</p>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm2">
                                @csrf
                                @php
                                    $allergy = $dependants[1]->allergies[0] ?? null;
                                @endphp

                                <div class="">
                                    <div class="row formRow11">
                                        <!-- Food Allergy -->
                                        <div class="col-xl-6">
                                            <input type="hidden" value="{{ $allergy->dad_id ?? '' }}"
                                                name="dad_id">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" id="foodAllergy2" name="dad_food_allergy_name"
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies"
                                                value="{{ $allergy->dad_food_allergy_name ?? '' }}">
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
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Medication Allergy -->
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies (If any)</label>
                                            <input id="medicationAllergy2"
                                                class="form-control updateHovewr cursor-not-allowed"
                                                name="dad_medication_allergy_name" disabled="disabled"
                                                placeholder="Enter Medication Allergies"
                                                value="{{ $allergy->dad_medication_allergy_name ?? '' }}">
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Environmental Allergy -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies</label>
                                                <input type="text" id="enviormentAllergy2"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" placeholder="Enter the environmental allergies"
                                                    name="dad_enviormental_allergy_name"
                                                    value="{{ $allergy->dad_enviormental_allergy_name ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Reaction Type -->
                                        @php
                                            $reactionType = $allergy->dad_reaction_type ?? '';
                                        @endphp
                                        <div class="col-xl-6">
                                            <label for="dad_reaction_type" class="mb-1 mt-3">Reaction Type</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="reactionType2" name="dad_reaction_type">
                                                <option value="" {{ $reactionType === '' ? 'selected' : '' }}>
                                                    Select
                                                    Reaction</option>
                                                <option value="Mild" {{ $reactionType === 'Mild' ? 'selected' : '' }}>
                                                    Mild</option>
                                                <option value="Moderate"
                                                    {{ $reactionType === 'Moderate' ? 'selected' : '' }}>Moderate</option>
                                                <option value="Severe"
                                                    {{ $reactionType === 'Severe' ? 'selected' : '' }}>
                                                    Severe</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- First Response -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of
                                                    Exposure</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="firstResponse2"
                                                    placeholder="Enter First Response in Case of Exposure"
                                                    name="dad_first_response"
                                                    value="{{ $allergy->dad_first_response ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>



                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn2" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn2"
                                    onclick="saveAllergyInfoForm({{ $dependantsCount > 1 && isset($dependants[1]->dependant_id) ? $dependants[1]->dependant_id : null }},2)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                </div>

                <div class="tab-pane fade" id="dependant3" role="tabpanel" aria-labelledby="dependant3-tab">
                    <div class=" py-2 px-3 bg-light-pink mb-3 rounded ">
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
                                            <div class="circle1">
                                                <img class="profile-pic3"
                                                    src="{{ $dependantsCount > 2 && isset($dependants[2]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[2]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}">
                                            </div>
                                            <div class="p-image1 cursor-pointer "
                                                data-dependant-id="{{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : null }}">
                                                <i class="fa fa-camera upload-button3 border-1p px-2 py-1 fs-13"><span
                                                        class="fs-12 ff-default ms-2">Upload Image</span></i>
                                                <input id="image-userNGform1" class="file-upload3" type="file"
                                                    accept="image/*"
                                                    value="{{ $dependantsCount > 2 && isset($dependants[2]->dependant_profile_image)
                                                        ? asset('assets/dependant_profile_image/' . $dependants[2]->dependant_profile_image)
                                                        : asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                                    data-dependant-id="{{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : null }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Profile ID:</span>
                                            <span>{{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : '____' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Created:</span>
                                            <span>{{ $dependantsCount > 2 && isset($dependants[2]->created_at) ? $dependants[2]->dependant_id : '__/__/__' }}</span>
                                        </p>
                                        <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                                class="w-600 me-2 text-muted">Last Modified:</span>
                                            <span>{{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->updated_at : '__/__/__' }}</span>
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
                    <div class="card mb-4" id="personalInfoCard3">

                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Personal Information</span>
                            <a href="#" id="editPersonalDetails3">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post" id="userNGform3"
                                data-dependant-id="{{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : null }}">
                                @csrf
                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                                <div class="custom-form-group row">
                                    <div class="col-xl-6 col-lg-4">
                                        <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled" id="Name-d1"placeholder="Enter Your Name"
                                            name="dependant_name"
                                            value="{{ $dependantsCount > 2 && isset($dependants[2]->dependant_name) ? $dependants[2]->dependant_name : null }}">
                                    </div>
                                    <div class="col-xl-6 col-lg-4 ">
                                        <label for="lastName" class="mb-1 mt-3">Your Relationship with Dependant
                                        </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="Relationship" name="your_relation_with_dependant">


                                            <option value=""
                                                {{ $dependantsCount < 2 || !isset($dependants[2]->your_relation_with_dependant) ? 'selected' : null }}>
                                                Select Relation</option>
                                            <option value="Mother"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Mother' ? 'selected' : null }}>
                                                Mother</option>
                                            <option value="Father"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Father' ? 'selected' : null }}>
                                                Father</option>
                                            <option value="Grandfather"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Grandfather' ? 'selected' : null }}>
                                                Grandfather</option>
                                            <option value="Legal Guardian"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Legal Guardian' ? 'selected' : null }}>
                                                Legal Guardian</option>
                                            <option value="Sibling"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Sibling' ? 'selected' : null }}>
                                                Sibling</option>
                                            <option value="Other Family Member"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Other Family Member' ? 'selected' : null }}>
                                                Other Family Member</option>
                                            <option value="Caregiver"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Caregiver' ? 'selected' : null }}>
                                                Caregiver</option>
                                            <option value="Special Educator"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Special Educator' ? 'selected' : null }}>
                                                Special Educator</option>
                                            <option value="Therapist"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Therapist' ? 'selected' : null }}>
                                                Therapist</option>
                                            <option value="Other"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->your_relation_with_dependant)) && $dependants[2]->your_relation_with_dependant == 'Other' ? 'selected' : null }}>
                                                Other (Pls mention)</option>

                                        </select>
                                    </div>



                                    <div class="col-xl-3 col-lg-4">
                                        <div class="mt-3">
                                            <label class="pr-4 mb-1">Date of Birth </label>
                                            <input type="date" class="form-control updateHovewr cursor-not-allowed"
                                                disabled="disabled" id="Dob" name="dependant_dob"
                                                value="{{ $dependantsCount > 2 || isset($dependants[2]->dependant_dob) ? $dependants[2]->dependant_dob : null }}">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-3">
                                        <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                        <select class="form-select js-example-templating d-block cursor-not-allowed"
                                            disabled="disabled" id="" name="dependant_blood_group">

                                            <option value="O+"
                                                {{ $dependantsCount < 2 || !isset($dependants[2]->dependant_blood_group) || $dependants[2]->dependant_blood_group == 'O+' ? 'selected' : null }}>
                                                O+</option>
                                            <option value="O-"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'O-' ? 'selected' : null }}>
                                                O-</option>
                                            <option value="B+"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'B+' ? 'selected' : null }}>
                                                B+</option>
                                            <option value="B-"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'B-' ? 'selected' : null }}>
                                                B-</option>
                                            <option value="A+"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'A+' ? 'selected' : null }}>
                                                A+</option>
                                            <option value="A-"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'A-' ? 'selected' : null }}>
                                                A-</option>
                                            <option value="AB+"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'AB+' ? 'selected' : null }}>
                                                AB+</option>
                                            <option value="AB-"
                                                {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_blood_group)) && $dependants[2]->dependant_blood_group == 'AB-' ? 'selected' : null }}>
                                                AB-</option>

                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-9 ">
                                        <div class="custom-gender-group ticket-types mt-3 select-gender-field">
                                            <label class="pr-4 mb-1">Select Gender </label>
                                            <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ $dependantsCount < 2 || !isset($dependants[2]->dependant_gender) || $dependants[2]->dependant_gender == 'Prefer not to say' || !$dependants[2]->dependant_gender ? 'active' : null }}"
                                                    data-opt-value="Prefer not to say">
                                                    Not to say
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_gender)) && $dependants[2]->dependant_gender == 'Male' ? 'active' : null }}"
                                                    data-opt-value="Male">
                                                    Male</div>
                                                <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_gender)) && $dependants[2]->dependant_gender == 'Female' ? 'active' : null }}"
                                                    data-opt-value="Female">
                                                    Female
                                                </div>
                                                <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6 {{ ($dependantsCount > 2 || isset($dependants[2]->dependant_gender)) && $dependants[2]->dependant_gender == 'Other' ? 'active' : null }}"
                                                    data-opt-value="Other">
                                                    Other</div>
                                                <input id="dependantgender1" type="hidden" name="dependant_gender"
                                                    value="{{ $dependants[2]->dependant_gender ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <button id="cancelPersonalInfo3" type="button"
                                        class="btn btn-secondary m-2 d-none">Cancel</button>
                                    <button id="savePersonalInfo3" type="submit"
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
                            <form action="#" method="post">
                                <div id="emergencyContact3" class="emergency-contact-container">
                                    @if (isset($dependants[2]) &&
                                            !empty($dependants[2]->emergency_contacts && $dependants[2]->emergency_contacts->count() > 0))
                                        @forelse ($dependants[2]->emergency_contacts as $index => $item)
                                            <div class="custom-form-group row emergency-contact"
                                                id="EmergencyRow{{ $index + 1 }}">
                                                <input type="hidden" name="dec_id"
                                                    value="{{ $item->dec_id ?? '' }}">
                                                <div class="col-xl-3 col-lg-12">
                                                    <label class="mb-1 mt-3">Name</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        id="dec_name" name="dec_name"
                                                        value="{{ $item->dec_name ?? '' }}"
                                                        placeholder="Enter Your Name">
                                                </div>
                                                <div
                                                    class="col-xl-7 col-lg-10 emergencyDetailsField{{ $index + 1 }}">
                                                    <div class="row">
                                                        <div class="col-xl-4 col-lg-4 ps-0">
                                                            <label class="mb-1 mt-3">Phone No.</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_phone_number"
                                                                value="{{ $item->dec_phone_number ?? '' }}"
                                                                placeholder="Enter Your Number">
                                                        </div>
                                                        <div class="col-xl-4 col-lg-4">
                                                            <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                            <input type="text"
                                                                class="form-control updateHovewr cursor-not-allowed"
                                                                disabled name="dec_additional_phone_number"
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
                                                        @if ($loop->first && $loop->last)
                                                            {{-- Only one item exists --}}
                                                            <span data-form-id="3"
                                                                class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                        @elseif ($loop->last)
                                                            {{-- Multiple items: last row gets both add and remove --}}
                                                            <span data-form-id="3"
                                                                class="add-newEmergencyContact  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            {{-- All middle rows just get remove --}}
                                                            <span data-form-id="${formId}"
                                                                class="removeChallenge44  cursor-pointer w-50 d-flex align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Initial one row if no emergency contact exists --}}
                                        <div class="custom-form-group row emergency-contact" id="EmergencyRow1">
                                            <input type="hidden" value="" name="dec_id">
                                            <div class="col-xl-3 col-lg-12">
                                                <label class="mb-1 mt-3">Name</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed" disabled
                                                    name="dec_name" placeholder="Enter Your Name" value="">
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
                                                                <option value="{{ $relation }}">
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
                                                    {{-- Only one item exists --}}
                                                    <span data-form-id="3"
                                                        class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                        <i class="fa fa-plus me-2"></i>Add More
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}


                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelEmergencyInfo3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveEmergencyInfo3"
                                    onclick="saveEmergencyInfoForm({{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : 0 }},3)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="GovtIDNumbers3">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Govt. ID Numbers</span>
                            <a href="#" id="editEmailInfo3">Edit</a>
                        </div>
                        <div class="card-body pt-0">
                            <form action="#" method="post">
                                <div id="govtIdCardContainer3" class="govt-id-proofs-container">
                                    @if (isset($dependants[2]) && !empty($dependants[2]->govt_ids && $dependants[2]->govt_ids->count() > 0))
                                        @forelse ($dependants[2]->govt_ids as $index => $item)
                                            <div class="row govt-id-proofs" id="govtIdRow{{ $index + 1 }}">
                                                <input type="hidden" name="dgi_id"
                                                    value="{{ $item->dgi_id ?? '' }}">

                                                <div class="col-xl-5 col-lg-4 col-md-6">
                                                    <label class="mb-1 mt-3">Choose Card</label>
                                                    <input type="text" name="dgi_govt_id_name"
                                                        class="cursor-not-allowed form-control" list="CardName" disabled
                                                        placeholder="Choose any Card or type"
                                                        value="{{ $item->dgi_govt_id_name }}">
                                                    <datalist id="CardName">
                                                        <option value="Aadhaar (INDIA)">
                                                        <option value="Disability ID (UDID - India)">
                                                        <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                    </datalist>
                                                </div>

                                                <div class="col-xl-5 col-lg-5 col-md-6">
                                                    <div class="mt-3">
                                                        <label class="mb-1">ID Number</label>
                                                        <input type="text"
                                                            class="form-control updateHovewr cursor-not-allowed" disabled
                                                            name="dgi_govt_id_number"
                                                            placeholder="Enter the selected ID number"
                                                            value="{{ $item->dgi_govt_id_number }}">
                                                    </div>
                                                </div>

                                                <div
                                                    class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                    @if ($loop->first && $loop->last)
                                                        <span data-form-id="3"
                                                            class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add More
                                                        </span>
                                                    @elseif ($loop->last)
                                                        <span data-form-id="3"
                                                            class="add-govtid-btn govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                                                        <span data-form-id="3"
                                                            class="remove-govt-id govt-btns  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @else
                                                        <span data-form-id="3"
                                                            class="remove-govt-id govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        <div class="row govt-id-proofs" id="govtIdRow1">
                                            <input type="hidden" name="dgi_id" value="">
                                            <div class="col-xl-5 col-lg-4 col-md-6">
                                                <label class="mb-1 mt-3">Choose Card</label>
                                                <input type="text" name="dgi_govt_id_name"
                                                    class="cursor-not-allowed form-control" list="CardName" disabled
                                                    placeholder="Choose any Card or type">
                                                <datalist id="CardName">
                                                    <option value="Aadhaar (INDIA)">
                                                    <option value="Disability ID (UDID - India)">
                                                    <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                </datalist>
                                            </div>

                                            <div class="col-xl-5 col-lg-5 col-md-6">
                                                <div class="mt-3">
                                                    <label class="mb-1">ID Number</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr cursor-not-allowed" disabled
                                                        name="dgi_govt_id_number"
                                                        placeholder="Enter the selected ID number">
                                                </div>
                                            </div>

                                            <div
                                                class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                <span data-form-id="3"
                                                    class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                    <i class="fa fa-plus me-2"></i>Add More
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>

                            <div class="d-flex flex-row mt-2">

                                <button id="cancelEmailInfoBtn3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveGovtIdInfoBtn3"
                                    onclick="saveGovtIdForm({{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : null }},3)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>

                        </div>
                    </div>
                    <div class="card mb-4 uniqueChallenges" id="uniqueChallenges3">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Special Challenges </span>
                            <a href="#" id="editChallengesInfo3">Edit</a>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="uniqueChallengesForm3">
                                @csrf
                                <div id="specialChallenges3" class="special-challenges-container">
                                    @if (isset($dependants[2]) &&
                                            !empty($dependants[2]->special_challenges && $dependants[2]->special_challenges->count() > 0))
                                        @forelse ($dependants[2]->special_challenges as $index => $item)
                                            <div class="row formRow1 special-challenges-remark" id="formContainer3">
                                                <div class="col-xl-5 col-lg-5">
                                                    <input type="hidden" value="{{ $item->id }}"
                                                        name="dsc_id">
                                                    <label for="lastName" class="mb-1">Select Challenges</label>
                                                    <select
                                                        class="form-select js-example-templating d-block cursor-not-allowed"
                                                        id="Relationship" disabled="disabled"
                                                        name="dsc_special_challanges_name">
                                                        <option value="" disabled>Select Challenge</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">
                                                            Communication
                                                            Challenges</option>
                                                        <option value="Non-verbal"
                                                            {{ $item->dsc_special_challanges_name == 'Non-verbal' ? 'selected' : '' }}>
                                                            Non-verbal</option>
                                                        <option value="Limited Vocabulary"
                                                            {{ $item->dsc_special_challanges_name == 'Limited Vocabulary' ? 'selected' : '' }}>
                                                            Limited Vocabulary</option>
                                                        <option value="Echolalia(Repeating words)"
                                                            {{ $item->dsc_special_challanges_name == 'Echolalia(Repeating words)' ? 'selected' : '' }}>
                                                            Echolalia(Repeating words)</option>
                                                        <option value="Difficulty following instructions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty following instructions' ? 'selected' : '' }}>
                                                            Difficulty following instructions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Behavioral
                                                            Challenges</option>
                                                        <option value="Aggression"
                                                            {{ $item->dsc_special_challanges_name == 'Aggression' ? 'selected' : '' }}>
                                                            Aggression</option>
                                                        <option value="Self-harm tendencies"
                                                            {{ $item->dsc_special_challanges_name == 'Self-harm tendencies' ? 'selected' : '' }}>
                                                            Self-harm tendencies</option>
                                                        <option value="Anxiety/Panic attacks"
                                                            {{ $item->dsc_special_challanges_name == 'Anxiety/Panic attacks' ? 'selected' : '' }}>
                                                            Anxiety/Panic attacks</option>
                                                        <option value="Sensory-seeking behaviors"
                                                            {{ $item->dsc_special_challanges_name == 'Sensory-seeking behaviors' ? 'selected' : '' }}>
                                                            Sensory-seeking behaviors</option>
                                                        <option value="Difficulty with transitions"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with transitions' ? 'selected' : '' }}>
                                                            Difficulty with transitions</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Motor &
                                                            coordination Challenges</option>
                                                        <option
                                                            value="Difficulty with fine motor skills(e.g., writing, tying shoelaces)"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty with fine motor skills(e.g., writing, tying shoelaces)' ? 'selected' : '' }}>
                                                            Difficulty with fine motor skills(e.g., writing, tying
                                                            shoelaces)
                                                        </option>
                                                        <option value="Poor balance or coordination"
                                                            {{ $item->dsc_special_challanges_name == 'Poor balance or coordination' ? 'selected' : '' }}>
                                                            Poor balance or coordination</option>
                                                        <option
                                                            value="Challenges with gross motor skills(e.g., walking, jumping)"
                                                            {{ $item->dsc_special_challanges_name == 'Challenges with gross motor skills(e.g., walking, jumping)' ? 'selected' : '' }}>
                                                            Challenges with gross motor skills(e.g., walking, jumping)
                                                        </option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Cognitive
                                                            Challenges</option>
                                                        <option value="Learning difficulties"
                                                            {{ $item->dsc_special_challanges_name == 'Learning difficulties' ? 'selected' : '' }}>
                                                            Learning difficulties</option>
                                                        <option value="Short attention span"
                                                            {{ $item->dsc_special_challanges_name == 'Short attention span' ? 'selected' : '' }}>
                                                            Short attention span</option>
                                                        <option value="Difficulty processing information"
                                                            {{ $item->dsc_special_challanges_name == 'Difficulty processing information' ? 'selected' : '' }}>
                                                            Difficulty processing information</option>

                                                        <option disabled class="bg-light-blue text-dark w-600">Sensory
                                                            Sensitivities</option>
                                                        <option value="Hypersensitivity to sounds"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to sounds' ? 'selected' : '' }}>
                                                            Hypersensitivity to sounds</option>
                                                        <option value="Hypersensitivity to textures(Clothes,food)"
                                                            {{ $item->dsc_special_challanges_name == 'Hypersensitivity to textures(Clothes,food)' ? 'selected' : '' }}>
                                                            Hypersensitivity to textures(Clothes,food)</option>
                                                        <option value="Sensitivity to bright lights"
                                                            {{ $item->dsc_special_challanges_name == 'Sensitivity to bright lights' ? 'selected' : '' }}>
                                                            Sensitivity to bright lights</option>
                                                        <option value="Avoid certain smells/tastes"
                                                            {{ $item->dsc_special_challanges_name == 'Avoid certain smells/tastes' ? 'selected' : '' }}>
                                                            Avoid certain smells/tastes</option>
                                                        <option value="Other"
                                                            {{ $item->dsc_special_challanges_name == 'Other' ? 'selected' : '' }}>
                                                            Other</option>
                                                    </select>
                                                </div>

                                                <div class="col-xl-5 col-lg-5">
                                                    <label for="lastName" class="mb-1">Remarks If Any</label>
                                                    <textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                        name="dsc_remarks" placeholder="Enter any additional challenges">{{ $item->dsc_remarks }}</textarea>
                                                </div>

                                                <div class="col-xl-2 col-lg-2 mt-auto">
                                                    <div class="special-challenges-btn-wrapper w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                        id="addMoreDescription1">
                                                        @if ($loop->first && $loop->last)
                                                            <span data-form-id="3"
                                                                class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                                <i class="fa fa-plus me-3"></i>Add More
                                                            </span>
                                                        @elseif ($loop->last)
                                                            <span data-form-id="3"
                                                                class="add-challenges-btn w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-plus me-2"></i>Add
                                                            </span>
                                                            <span data-form-id="3"
                                                                class="remove-challenges-btn  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @else
                                                            <span data-form-id="3"
                                                                class="remove-challenges-btn  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13 cursor-not-allowed">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        {{-- Render a default empty row if no data --}}
                                        <div class="row formRow1 special-challenges-remark" id="formContainer3">
                                            <div class="col-xl-5 col-lg-5">
                                                <input type="hidden" value="" name="dsc_id">
                                                <label for="lastName" class="mb-1 ">Select Challenges</label>
                                                <select
                                                    class="form-select js-example-templating d-block cursor-not-allowed"
                                                    id="Relationship"disabled="disabled"
                                                    name="dsc_special_challanges_name">

                                                    <option value="" selected="">Select Challenge</option>
                                                    <option value="Communication Challenges" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Communication Challenges</option>

                                                    <option value="Non-verbal">Non-verbal</option>
                                                    <option value="Limited Vocabulary">Limited Vocabulary</option>
                                                    <option value="Echolalia(Repeating words)">Echolalia(Repeating
                                                        words)
                                                    </option>
                                                    <option value="Difficulty following instructions">Difficulty
                                                        following
                                                        instructions</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Behavioral Challenges</option>
                                                    <option value="Aggression">Aggression</option>
                                                    <option value="Self-harm tendencies">Self-harm tendencies</option>
                                                    <option value="Anxiety/Panic attacks">Anxiety/Panic attacks
                                                    </option>
                                                    <option value="Sensory-seeking behaviors">Sensory-seeking behaviors
                                                    </option>
                                                    <option value="Difficulty with transitions">Difficulty with
                                                        transitions
                                                    </option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Motor & coordination Challenges</option>
                                                    <option
                                                        value="Difficulty with fine motor skills(e.g., writing,
                                            tying shoelaces)">
                                                        Difficulty with fine motor skills(e.g., writing,
                                                        tying shoelaces)</option>
                                                    <option value="Poor balance or coordination">Poor balance or
                                                        coordination
                                                    </option>
                                                    <option
                                                        value="Challenges with gross motor skills(e.g., walking,
                                            jumping)">
                                                        Challenges with gross motor skills(e.g., walking,
                                                        jumping)</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Cognitive Challenges</option>
                                                    <option value="Learning difficulties">Learning difficulties
                                                    </option>
                                                    <option value="Short attention span">Short attention span</option>
                                                    <option value="Difficulty processing information">Difficulty
                                                        processing
                                                        information</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Sensory Sensitivities</option>
                                                    <option value="Hypersensitivity to sounds">Hypersensitivity to
                                                        sounds
                                                    </option>
                                                    <option value="Hypersensitivity to textures(Clothes,food)">
                                                        Hypersensitivity
                                                        to textures(Clothes,food)</option>
                                                    <option value="Sensitivity to bright lights">Sensitivity to bright
                                                        lights
                                                    </option>
                                                    <option value="Avoid certain smells/tastes">Avoid certain
                                                        smells/tastes
                                                    </option>
                                                    <option value="Other">Other</option>
                                                </select>

                                            </div>
                                            <div class="col-xl-5 col-lg-5">
                                                <label for="lastName" class="mb-1 ">Remarks If Any
                                                </label>
                                                <Textarea class="form-control updateHovewr cursor-not-allowed" rows="2" disabled="disabled"
                                                    name="dsc_remarks" placeholder="Enter any additional challenges"></Textarea>

                                            </div>
                                            <div class="col-xl-2 col-lg-2 mt-auto">
                                                <div class=" special-challenges-btn-wrapper  w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                                    id="addMoreDescription1"><span data-form-id="3"
                                                        class="add-challenges-btn cursor-pointer cursor-not-allowed w-100 d-flex align-items-center justify-content-center he-50">
                                                        <i class="fa fa-plus me-3"></i>Add
                                                        More</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                            </form>
                            <div class="d-flex flex-row">
                                <button id="cancelSpecialChallenges3"
                                    class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveSpecialChallengesBtn3"
                                    onclick="saveSpecialChallengesForm({{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : null }},3)"
                                    class="btn default-btn py-2 m-2 d-none">Update</button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4" id="AllergyInfoCard3">
                        <div class="card-header h-auto d-flex justify-content-between align-items-center">
                            <span>Allergy Details</span>
                            <p class="cursor-pointer" id="AllergyInfoEditBtn1">Edit</p>
                        </div>
                        <div class="card-body ">
                            <form action="#" method="post" id="AllergyInfoForm3">
                                @csrf
                                @php
                                    $allergy = $dependants[2]->allergies[0] ?? null;
                                @endphp

                                <div class="">
                                    <div class="row formRow11">
                                        <!-- Food Allergy -->
                                        <div class="col-xl-6">
                                            <input type="hidden" value="{{ $allergy->dad_id ?? '' }}"
                                                name="dad_id">
                                            <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                            <input type="text" id="foodAllergy3" name="dad_food_allergy_name"
                                                class="cursor-not-allowed form-control" list="AllergyName"
                                                disabled="disabled" placeholder="Type or Select Food Allergies"
                                                value="{{ $allergy->dad_food_allergy_name ?? '' }}">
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
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Medication Allergy -->
                                        <div class="col-xl-6">
                                            <label class="pr-4 mb-1 mt-3">Medication Allergies (If any)</label>
                                            <input id="medicationAllergy3"
                                                class="form-control updateHovewr cursor-not-allowed"
                                                name="dad_medication_allergy_name" disabled="disabled"
                                                placeholder="Enter Medication Allergies"
                                                value="{{ $allergy->dad_medication_allergy_name ?? '' }}">
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Environmental Allergy -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Environmental Allergies</label>
                                                <input type="text" id="enviormentAllergy3"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" placeholder="Enter the environmental allergies"
                                                    name="dad_enviormental_allergy_name"
                                                    value="{{ $allergy->dad_enviormental_allergy_name ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- Reaction Type -->
                                        @php
                                            $reactionType = $allergy->dad_reaction_type ?? '';
                                        @endphp
                                        <div class="col-xl-6">
                                            <label for="dad_reaction_type" class="mb-1 mt-3">Reaction Type</label>
                                            <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                disabled="disabled" id="reactionType3" name="dad_reaction_type">
                                                <option value="" {{ $reactionType === '' ? 'selected' : '' }}>
                                                    Select
                                                    Reaction</option>
                                                <option value="Mild" {{ $reactionType === 'Mild' ? 'selected' : '' }}>
                                                    Mild</option>
                                                <option value="Moderate"
                                                    {{ $reactionType === 'Moderate' ? 'selected' : '' }}>Moderate</option>
                                                <option value="Severe"
                                                    {{ $reactionType === 'Severe' ? 'selected' : '' }}>
                                                    Severe</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>

                                        <!-- First Response -->
                                        <div class="col-xl-6">
                                            <div class="mt-3">
                                                <label class="pr-4 mb-1">Action Plan / First Response in Case of
                                                    Exposure</label>
                                                <input type="text"
                                                    class="form-control updateHovewr cursor-not-allowed"
                                                    disabled="disabled" id="firstResponse3"
                                                    placeholder="Enter First Response in Case of Exposure"
                                                    name="dad_first_response"
                                                    value="{{ $allergy->dad_first_response ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 mt-auto">
                                            <p><i class="fa fa-info-circle fs-11 mt-1"></i>
                                                <span class="fs-13">Information message</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>



                            </form>
                            <div class="d-flex flex-row mt-2">
                                <button id="cancelAllergyInfoBtn3" class="btn btn-secondary m-2 d-none">Cancel</button>
                                <button id="saveAllergyInfoBtn3"
                                    onclick="saveAllergyInfoForm({{ $dependantsCount > 2 && isset($dependants[2]->dependant_id) ? $dependants[2]->dependant_id : null }},3)"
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
    <script>
        // this script will select gender type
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
                    hiddenInput.value = optVal;
                });
            });
        });
    </script>

    {{-- tabs loading code below --}}
    <script>
        $(document).ready(function() {
            const maxDependants = {{ $maxDependants }};

            // Dynamically count how many dependant tabs already exist
            function getExistingDependantCount() {
                return $('a[id^="dependant"][id$="-tab"]').length;
            }

            function activateTab(tabId) {
                const tabTrigger = new bootstrap.Tab(document.getElementById(`${tabId}-tab`));
                tabTrigger.show();
            }

            $('#addMore-tab').on('click', function(e) {
                e.preventDefault();

                let currentCount = getExistingDependantCount();

                if (currentCount < maxDependants) {
                    const newDependantIndex = currentCount + 1; // e.g., if 1 exists, next is 2
                    const newTabId = `dependant${newDependantIndex}`;

                    // Create tab
                    const $newTab = $(`
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="${newTabId}-tab" data-bs-toggle="tab" href="#${newTabId}" role="tab"
                           aria-controls="${newTabId}" aria-selected="false">Dependant ${newDependantIndex}</a>
                    </li>
                `);
                    $('#addMoreTab').before($newTab);

                    // Create tab content
                    const $newTabContent = $(`
                    <div class="tab-pane fade" id="${newTabId}" role="tabpanel" aria-labelledby="${newTabId}-tab">
                        <p>Content for Dependant ${newDependantIndex}</p>
                    </div>
                `);
                    $('.tab-content').append($newTabContent);

                    // Show new tab immediately
                    activateTab(newTabId);

                    if (newDependantIndex === maxDependants) {
                        $('#addMoreTab').addClass('d-none');
                    }
                }
            });
        });
    </script>


    <script>
        // this script will enable editing of personal information
        $(document).ready(function() {
            function setupEditableSection(index) {
                const $editBtn = $(`#editPersonalDetails${index}`);
                const $cancelBtn = $(`#cancelPersonalInfo${index}`);
                const $saveBtn = $(`#savePersonalInfo${index}`);
                const $card = $(`#personalInfoCard${index}`);

                function toggleEditMode(isEdit) {
                    if (index === 4) {
                        // Only enable/disable the select field with name 'dependant_blood_group'
                        $card.find("select[name='dependant_blood_group']")
                            .prop("disabled", !isEdit)
                            .toggleClass("cursor-not-allowed", !isEdit);
                    } else {
                        $card.find("input, select").prop("disabled", !isEdit)
                            .toggleClass("cursor-not-allowed", !isEdit);

                        $card.find(".ticket-type-options").toggleClass("radio-disable", !isEdit);

                        // Remove 'cursor-not-allowed' if switching to edit, otherwise add it back
                        $card.find("*").each(function() {
                            $(this).toggleClass("cursor-not-allowed", !isEdit);
                        });
                    }
                    $cancelBtn.toggleClass("d-none", !isEdit);
                    $saveBtn.toggleClass("d-none", !isEdit);
                    $editBtn.toggleClass("d-none", isEdit);
                }

                $editBtn.on("click", function(e) {
                    e.preventDefault();
                    toggleEditMode(true);
                });

                $cancelBtn.on("click", function() {
                    toggleEditMode(false);
                });
            }

            // Initialize all editable sections (1 to 4 or more)
            for (let i = 1; i <= 4; i++) {
                setupEditableSection(i);
            }
        });
    </script>

    {{-- start script will enable editing of govtid form --}}
    <script>
        $(document).ready(function() {
            const totalSections = 4; // Number of editable Govt ID sections

            for (let i = 1; i <= totalSections; i++) {
                attachGovtIdEditHandlers(i);
            }

            function attachGovtIdEditHandlers(index) {
                const $editBtn = $(`#editEmailInfo${index}`);
                const $cancelBtn = $(`#cancelEmailInfoBtn${index}`);
                const $saveBtn = $(`#saveGovtIdInfoBtn${index}`);
                const $card = $(`#GovtIDNumbers${index}`);

                $editBtn.on("click", function(e) {
                    e.preventDefault();
                    toggleEditMode(true, $editBtn, $cancelBtn, $saveBtn, $card);
                });

                $cancelBtn.on("click", function() {
                    toggleEditMode(false, $editBtn, $cancelBtn, $saveBtn, $card);
                });
            }

            function toggleEditMode(isEdit, $editBtn, $cancelBtn, $saveBtn, $card) {
                $card.find("input, select, datalist").each(function() {
                    $(this).prop("disabled", !isEdit).toggleClass("cursor-not-allowed", !isEdit);
                });
                $card.find("*").each(function() {
                    $(this).toggleClass("cursor-not-allowed", !isEdit);
                });
                $cancelBtn.toggleClass("d-none", !isEdit);
                $saveBtn.toggleClass("d-none", !isEdit);
                $editBtn.toggleClass("d-none", isEdit);
            }
        });
    </script>
    {{-- end script will enable editing of govtid form --}}

    <script>
        $(document).ready(function() {
            function setupChallengeSection(index) {
                const editBtn = $(`#editChallengesInfo${index}`);
                const containerSelector = `#specialChallenges${index}`;
                const cancelBtn = $(`#cancelSpecialChallenges${index}`);
                const saveBtn = $(`#saveSpecialChallengesBtn${index}`);

                function toggleFields(enable) {
                    $(containerSelector).find(".special-challenges-remark").each(function() {
                        const row = $(this);
                        row.find("input, select, textarea")
                            .prop("disabled", !enable)
                            .toggleClass("cursor-not-allowed", !enable);

                        row.find(".add-challenges-btn, .remove-challenges-btn")
                            .toggleClass("cursor-not-allowed", !enable)
                            .toggleClass("cursor-pointer", enable);

                        row.find("*").toggleClass("cursor-not-allowed", !enable);
                    });
                }

                // Enable on edit
                editBtn.on("click", function(e) {
                    e.preventDefault();
                    toggleFields(true);
                    cancelBtn.removeClass("d-none");
                    saveBtn.removeClass("d-none");
                    editBtn.addClass("d-none");
                });

                // Disable on cancel
                cancelBtn.on("click", function() {
                    toggleFields(false); // <-- fixed this line
                    cancelBtn.addClass("d-none");
                    saveBtn.addClass("d-none");
                    editBtn.removeClass("d-none");
                });

                // Initial state: disabled
                toggleFields(false);
            }

            for (let i = 1; i <= 4; i++) {
                setupChallengeSection(i);
            }
        });
    </script>


    <script>
        $(document).ready(function() {
            function setupAllergySection(index) {
                const editBtn = $(`#AllergyInfoEditBtn${index}`);
                const cancelBtn = $(`#cancelAllergyInfoBtn${index}`);
                const saveBtn = $(`#saveAllergyInfoBtn${index}`);
                const card = $(`#AllergyInfoCard${index}`);

                function toggleFields(enable) {
                    const inputFields = card.find("input, select");
                    const actionBtns = card.find(
                        `.addMoreAllergyInfoBtn${index}, .kjsajoqjwf, .ldjnclqne, .dvjgqe`
                    );


                    inputFields
                        .prop("disabled", !enable)
                        .toggleClass("cursor-not-allowed", !enable);

                    actionBtns
                        .toggleClass("cursor-not-allowed", !enable)
                        .toggleClass("cursor-pointer", enable);

                    card.find("*").toggleClass("cursor-not-allowed", !enable);
                }

                editBtn.on("click", function(e) {
                    e.preventDefault();
                    toggleFields(true);
                    cancelBtn.removeClass("d-none");
                    saveBtn.removeClass("d-none");
                    editBtn.addClass("d-none");
                });

                cancelBtn.on("click", function() {
                    toggleFields(false);
                    cancelBtn.addClass("d-none");
                    saveBtn.addClass("d-none");
                    editBtn.removeClass("d-none");
                });

                // Initialize as read-only
                toggleFields(false);
            }

            // Adjust the number based on how many cards you have
            for (let i = 1; i <= 4; i++) {
                setupAllergySection(i);
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            function setupEmergencySection(index) {
                const section = `.EmergencyInfoCard${index}`;
                const editBtn = $(`#emergencyDetails${index}`);
                const cancelBtn = $(`#cancelEmergencyInfo${index}`);
                const saveBtn = $(`#saveEmergencyInfo${index}`);
                const addMoreBtn = $(`#addMoreEmergency${index}`);

                function toggleFields(enable) {
                    const sectionElement = $(`${section}`);

                    // Enable/disable inputs and selects
                    sectionElement.find(".custom-form-group input, .custom-form-group select").each(function() {
                        $(this).prop('disabled', !enable)
                            .toggleClass('cursor-not-allowed', !enable);
                    });

                    // Add/remove classes from Add More button
                    addMoreBtn
                        .toggleClass('cursor-not-allowed', !enable)
                        .toggleClass('cursor-pointer', enable);

                    // Toggle cursor-not-allowed for all child elements
                    sectionElement.find("*").each(function() {
                        $(this).toggleClass("cursor-not-allowed", !enable);
                    });
                }

                editBtn.on("click", function(e) {
                    e.preventDefault();
                    toggleFields(true);
                    cancelBtn.removeClass("d-none");
                    saveBtn.removeClass("d-none");
                    editBtn.addClass("d-none");
                });

                cancelBtn.on("click", function() {
                    toggleFields(false);
                    cancelBtn.addClass("d-none");
                    saveBtn.addClass("d-none");
                    editBtn.removeClass("d-none");
                });

                // Start with disabled fields
                toggleFields(false);
            }

            // Initialize all Emergency Info sections (adjust the number based on your use case)
            for (let i = 1; i <= 4; i++) {
                setupEmergencySection(i);
            }
        });
    </script>

    {{-- add remove functionality for emergency contacts --}}
    <script>
        $(document).ready(function() {
            function updateEmergencyButtons(container, formId) {
                alert('updateEmergencyCalled')
                formId = formId ?? null;
                const rows = container.find('.emergency-contact');
                rows.each(function(index) {
                    const buttonsDiv = $(this).find('.wyeooie');
                    buttonsDiv.html(''); // Clear previous buttons

                    if (rows.length === 1) {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                <i class="fa fa-plus me-2"></i>Add
                            </span>
                        `);
                    } else if (index === rows.length - 1) {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="add-newEmergencyContact  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                <i class="fa fa-plus me-2"></i>Add
                            </span>
                            <span data-form-id="${formId}" class="removeChallenge44  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                <i class="fa fa-minus me-2"></i>Remove
                            </span>
                        `);
                    } else {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="removeChallenge44  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                <i class="fa fa-minus me-2"></i>Remove
                            </span>
                        `);
                    }
                });
            }


            // Delegate Add
            $(document).on('click', '.add-newEmergencyContact', function() {
                if ($(this).hasClass('cursor-not-allowed')) {
                    return; // Stop execution if element has 'cursor-not-allowed' class
                }
                const formId = $(this).data('formId');
                const container = $(this).closest(`#emergencyContact${formId}`);
                const newIndex = container.find('.emergency-contact').length + 1;
                const newRow = `<div class="custom-form-group row emergency-contact" id="EmergencyRow${newIndex}">
                                    <input type="hidden" value="" name="dec_id">
                                    <div class="col-xl-3 col-lg-12">
                                        <label class="mb-1 mt-3">Name</label>
                                        <input type="text" class="form-control updateHovewr" 
                                            name="dec_name" placeholder="Enter Your Name" value="">
                                    </div>
                                    <div class="col-xl-7 col-lg-10 emergencyDetailsField1">
                                        <div class="row">
                                            <div class="col-xl-4 col-lg-4 ps-0">
                                                <label class="mb-1 mt-3">Phone No.</label>
                                                <input type="text" class="form-control updateHovewr" 
                                                    name="dec_phone_number" placeholder="Enter Your Number" value="">
                                            </div>
                                            <div class="col-xl-4 col-lg-4">
                                                <label class="mb-1 mt-3">Additional Phone No.(If any)</label>
                                                <input type="text" class="form-control updateHovewr" 
                                                    name="dec_additional_phone_number" placeholder="Enter Additional Number" value="">
                                            </div>
                                            <div class="col-xl-4 col-lg-4 pe-0">
                                                <label class="mb-1 mt-3">Relationship with Dependant</label>
                                                <select class="form-select js-example-templating d-block"
                                                     name="dec_relationship_with_dependant">
                                                    <option value="" selected>Select Relation</option>
                                                    <option value="Mother">Mother</option>
                                                    <option value="Father">Father</option>
                                                    <option value="Grandfather">Grandfather</option>
                                                    <option value="Legal Guardian">Legal Guardian</option>
                                                    <option value="Sibling">Sibling</option>
                                                    <option value="Other Family Member">Other Family Member</option>
                                                    <option value="Caregiver">Caregiver</option>
                                                    <option value="Special Educator">Special Educator</option>
                                                    <option value="Therapist">Therapist</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-4 mt-auto">
                                        <div class="wyeooie w-100 d-flex he-50 justify-content-between gap-2 align-items-center">
                                            <span data-form-id="${formId}"
                                                class="add-newEmergencyContact  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                <i class="fa fa-plus me-2"></i>Add More
                                            </span>
                                        </div>
                                    </div>
                                </div>`;



                container.append(newRow);
                updateEmergencyButtons(container, formId);
            });

            // Delegate Remove
            $(document).on('click', '.removeChallenge44', function() {
                if ($(this).hasClass('cursor-not-allowed')) {
                    return; // Stop execution if element has 'cursor-not-allowed' class
                }
                const container = $(this).closest('.emergency-contact-container');
                $(this).closest('.emergency-contact').remove();
                updateEmergencyButtons(container);
            });
        });
    </script>

    {{-- end add remove functionality for emergency contacts --}}


    {{-- add remove functionality for govtid --}}
    <script>
        $(document).ready(function() {
            function updateGovtIdButtons(container, formId) {
                formId = formId ?? null;
                const rows = container.find('.govt-id-proofs');
                rows.each(function(index) {
                    const buttonsDiv = $(this).find('.kjbobwq');
                    buttonsDiv.html(''); // Clear previous buttons
                    console.log(rows.length)
                    if (rows.length === 1) {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                            <i class="fa fa-plus me-2"></i>Add More
                                                        </span>
                        `);
                    } else if (index === rows.length - 1) {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                            <i class="fa fa-plus me-2"></i>Add
                                                        </span>
                            <span data-form-id="${formId}" class="remove-govt-id  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                        `);
                    } else {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="remove-govt-id govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                            <i class="fa fa-minus me-2"></i>Remove
                                                        </span>
                        `);
                    }
                });
            }


            // Delegate Add
            $(document).on('click', '.add-govtid-btn', function() {
                if ($(this).hasClass('cursor-not-allowed')) {
                    return; // Stop execution if element has 'cursor-not-allowed' class
                }
                const formId = $(this).data('formId');
                const container = $(this).closest(`#govtIdCardContainer${formId}`);
                const newIndex = container.find('.govt-id-proofs').length + 1;
                const newRow = `<div class="row govt-id-proofs" id="govtIdRow${formId}">
                                            <input type="hidden" name="dgi_id" value="">
                                            <div class="col-xl-5 col-lg-4 col-md-6">
                                                <label class="mb-1 mt-3">Choose Card</label>
                                                <input type="text" name="dgi_govt_id_name"
                                                    class="form-control" list="CardName" 
                                                    placeholder="Choose any Card or type">
                                                <datalist id="CardName">
                                                    <option value="Aadhaar (INDIA)">
                                                    <option value="Disability ID (UDID - India)">
                                                    <option value="Ayushman Bharat Health Account (ABHA - India)">
                                                </datalist>
                                            </div>
    
                                            <div class="col-xl-5 col-lg-5 col-md-6">
                                                <div class="mt-3">
                                                    <label class="mb-1">ID Number</label>
                                                    <input type="text"
                                                        class="form-control updateHovewr" 
                                                        name="dgi_govt_id_number"
                                                        placeholder="Enter the selected ID number">
                                                </div>
                                            </div>
    
                                            <div
                                                class="kjbobwq col-xl-2 col-lg-3 col-md-4 mt-auto d-flex justify-content-between align-items-center gap-2">
                                                <span data-form-id="${formId}"
                                                    class="add-govtid-btn govt-btns  w-100 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                    <i class="fa fa-plus me-2"></i>Add More
                                                </span>
                                            </div>
                                        </div>`;



                container.append(newRow);
                updateGovtIdButtons(container, formId);
            });

            // Delegate Remove
            $(document).on('click', '.remove-govt-id', function() {
                if ($(this).hasClass('cursor-not-allowed')) {
                    return; // Stop execution if element has 'cursor-not-allowed' class
                }
                const container = $(this).closest('.govt-id-proofs-container');
                $(this).closest('.govt-id-proofs').remove();
                updateGovtIdButtons(container);
            });
        });
    </script>

    {{-- end add remove functionality for govtid --}}

    {{-- add remove functionality for special challenges --}}
    <script>
        $(document).ready(function() {
            function updateSpecialChallengesButtons(container, formId) {
                formId = formId ?? null;
                const rows = container.find('.special-challenges-remark');
                rows.each(function(index) {
                    const buttonsDiv = $(this).find('.special-challenges-btn-wrapper');
                    buttonsDiv.html(''); // Clear previous buttons
                    console.log(rows.length)
                    if (rows.length === 1) {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="add-challenges-btn cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                                                <i class="fa fa-plus me-3"></i>Add More
                                                            </span>
                        `);
                    } else if (index === rows.length - 1) {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="add-challenges-btn cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                                                <i class="fa fa-plus me-3"></i>Add
                                                            </span>
                            <span data-form-id="${formId}" class="remove-challenges-btn  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                        `);
                    } else {
                        buttonsDiv.append(`
                            <span data-form-id="${formId}" class="remove-challenges-btn  w-50 d-flex cursor-pointer align-items-center justify-content-center he-50 fs-13">
                                                                <i class="fa fa-minus me-2"></i>Remove
                                                            </span>
                        `);
                    }
                });
            }


            // Delegate Add
            $(document).on('click', '.add-challenges-btn', function() {
                if ($(this).hasClass('cursor-not-allowed')) {
                    return; // Stop execution if element has 'cursor-not-allowed' class
                }
                const formId = $(this).data('formId');
                const container = $(this).closest(`#specialChallenges${formId}`);
                const newIndex = container.find('.special-challenges-remark').length + 1;
                const newRow = `<div class="row formRow1 special-challenges-remark" id="formContainer${formId}">
                                            <div class="col-xl-5 col-lg-5">
                                                <input type="hidden" value="" name="dsc_id">
                                                <label for="lastName" class="mb-1 ">Select Challenges</label>
                                                <select
                                                    class="form-select js-example-templating d-block"
                                                    id="Relationship"
                                                    name="dsc_special_challanges_name">

                                                    <option value="" selected="">Select Challenge</option>
                                                    <option value="Communication Challenges"
                                                        class="bg-light-blue text-dark w-600">
                                                        Communication Challenges</option>

                                                    <option value="Non-verbal">Non-verbal</option>
                                                    <option value="Limited Vocabulary">Limited Vocabulary</option>
                                                    <option value="Echolalia(Repeating words)">Echolalia(Repeating
                                                        words)
                                                    </option>
                                                    <option value="Difficulty following instructions">Difficulty
                                                        following
                                                        instructions</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Behavioral Challenges</option>
                                                    <option value="Aggression">Aggression</option>
                                                    <option value="Self-harm tendencies">Self-harm tendencies</option>
                                                    <option value="Anxiety/Panic attacks">Anxiety/Panic attacks
                                                    </option>
                                                    <option value="Sensory-seeking behaviors">Sensory-seeking behaviors
                                                    </option>
                                                    <option value="Difficulty with transitions">Difficulty with
                                                        transitions
                                                    </option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Motor & coordination Challenges</option>
                                                    <option
                                                        value="Difficulty with fine motor skills(e.g., writing,
                                            tying shoelaces)">
                                                        Difficulty with fine motor skills(e.g., writing,
                                                        tying shoelaces)</option>
                                                    <option value="Poor balance or coordination">Poor balance or
                                                        coordination
                                                    </option>
                                                    <option
                                                        value="Challenges with gross motor skills(e.g., walking,
                                            jumping)">
                                                        Challenges with gross motor skills(e.g., walking,
                                                        jumping)</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Cognitive Challenges</option>
                                                    <option value="Learning difficulties">Learning difficulties
                                                    </option>
                                                    <option value="Short attention span">Short attention span</option>
                                                    <option value="Difficulty processing information">Difficulty
                                                        processing
                                                        information</option>
                                                    <option value="" disabled
                                                        class="bg-light-blue text-dark w-600">
                                                        Sensory Sensitivities</option>
                                                    <option value="Hypersensitivity to sounds">Hypersensitivity to
                                                        sounds
                                                    </option>
                                                    <option value="Hypersensitivity to textures(Clothes,food)">
                                                        Hypersensitivity
                                                        to textures(Clothes,food)</option>
                                                    <option value="Sensitivity to bright lights">Sensitivity to bright
                                                        lights
                                                    </option>
                                                    <option value="Avoid certain smells/tastes">Avoid certain
                                                        smells/tastes
                                                    </option>
                                                    <option value="Other">Other</option>
                                                </select>

                                            </div>
                                            <div class="col-xl-5 col-lg-5">
                                                <label for="lastName" class="mb-1 ">Remarks If Any
                                                </label>
                                                <Textarea class="form-control updateHovewr" rows="2"
                                                    name="dsc_remarks" placeholder="Enter any additional challenges"></Textarea>

                                            </div>
                                            <div class="col-xl-2 col-lg-2 mt-auto">
                                                <div class="special-challenges-btn-wrapper w-100 d-flex he-50 justify-content-between gap-2 align-items-center"></div>
                                            </div>
                                        </div>`;
                container.append(newRow);
                updateSpecialChallengesButtons(container, formId);
            });

            // Delegate Remove
            $(document).on('click', '.remove-challenges-btn', function() {
                if ($(this).hasClass('cursor-not-allowed')) {
                    return; // Stop execution if element has 'cursor-not-allowed' class
                }
                const container = $(this).closest('.special-challenges-container');
                $(this).closest('.special-challenges-remark').remove();
                updateSpecialChallengesButtons(container);
            });
        });
    </script>

    {{-- end add remove functionality for special challenges --}}


    {{-- below written code will submit the personal information of the dependants --}}
    <script>
        $(document).ready(function() {
            $('#userNGform1, #userNGform2, #userNGform3, #selfDependantForm').on('submit', function(e) {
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
                        const fileInput = document.getElementById(`image-${formId}`);
                        if (fileInput && fileInput.files.length > 0) {
                            formData.append('dependant_profile_image', fileInput.files[0]);
                        }
                    }
                    let formIdName = $(this).attr('id');
                    if (formIdName == "selfDependantForm") {
                        formData.append('is_for_self', true);
                    } else {
                        formData.append('is_for_self', false);
                    }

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
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);


                        }
                    });

                }


            });
        });

        function saveEmergencyInfoForm(dependantId, formId) {
            var emergencyContacts = [];
            var hasError = false; // Track if validation failed
            if (!dependantId) {
                Snackbar.show({
                    text: 'Please Update The Personal Information First',
                    pos: 'bottom-center'
                });
                hasError = true;
                return;
            }


            $(`#emergencyContact${formId} .emergency-contact`).each(function(index) {
                if (hasError) return false; // Stop outer .each if error already found

                let data = {};
                $(this).find('input, select, textarea').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    data[name] = value;

                    if (name === "dec_name" && value.trim() === "") {
                        Snackbar.show({
                            text: 'Please Enter The Emergency Contact Name.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        hasError = true;
                        return false; // Exit inner .each
                    }

                    if (name === "dec_phone_number" && value.trim() === "") {
                        Snackbar.show({
                            text: 'Please Enter The Emergency Phone Number.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        hasError = true;
                        return false;
                    }

                    if (name === "dec_relationship_with_dependant" && value.trim() === "") {
                        Snackbar.show({
                            text: 'Please select your relation with dependant.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        hasError = true;
                        return false;
                    }
                });

                if (!hasError) emergencyContacts.push(data);
            });

            if (hasError) return; // Stop function if validation failed

            // Proceed with AJAX if validation passed
            console.log(emergencyContacts);
            $.ajax({
                type: "POST",
                url: "{{ route('dependant_emergency_contacts') }}",
                data: JSON.stringify({
                    emergencyContacts: emergencyContacts,
                    dependantId: dependantId
                }),
                contentType: "application/json",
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
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            });
        }



        function saveGovtIdForm(dependantId, formId) {
            var govtIds = [];
            var hasError = false;
            if (!dependantId) {
                Snackbar.show({
                    text: 'Please Update The Personal Information First',
                    pos: 'bottom-center'
                });
                hasError = true;
                return;
            }


            $(`#govtIdCardContainer${formId} .govt-id-proofs`).each(function(index) {
                if (hasError) return false; // Stop outer loop if already errored

                let data = {};
                $(this).find('input, select, textarea').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    data[name] = value;

                    if (name === "dgi_govt_id_name" && value.trim() === "") {
                        Snackbar.show({
                            text: 'Please Enter The Govt Id Name.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        hasError = true;
                        return false; // Break inner .each
                    }

                    if (name === "dgi_govt_id_number" && value.trim() === "") {
                        Snackbar.show({
                            text: 'Please Enter Govt Id Number.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        hasError = true;
                        return false;
                    }
                });

                if (!hasError) govtIds.push(data);
            });

            if (hasError) return; // Prevent AJAX call on error

            console.log(govtIds);
            $.ajax({
                type: "POST",
                url: "{{ route('dependant_govt_id') }}",
                data: JSON.stringify({
                    govtIds: govtIds,
                    dependantId: dependantId
                }),
                contentType: "application/json",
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
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            });
        }



        function saveSpecialChallengesForm(dependantId, formId) {
            var specialChallenges = [];
            var hasError = false;
            if (!dependantId) {
                Snackbar.show({
                    text: 'Please Update The Personal Information First',
                    pos: 'bottom-center'
                });
                hasError = true;
                return;
            }


            $(`#specialChallenges${formId} .special-challenges-remark`).each(function(index) {
                if (hasError) return false; // Exit outer loop on error

                let data = {};
                $(this).find('input, select, textarea').each(function() {
                    var name = $(this).attr('name');
                    var value = $(this).val();
                    data[name] = value;

                    if (name === "dsc_special_challanges_name" && value.trim() === "") {
                        Snackbar.show({
                            text: 'Please Enter The Special Challenges Name.',
                            pos: 'bottom-center'
                        });
                        $(this).focus();
                        hasError = true;
                        return false; // Break inner loop
                    }
                });

                if (!hasError) specialChallenges.push(data);
            });

            if (hasError) return; // Skip AJAX if validation fails

            console.log(specialChallenges);

            $.ajax({
                type: "POST",
                url: "{{ route('dependant_special_challenges') }}",
                data: JSON.stringify({
                    specialChallenges: specialChallenges,
                    dependantId: dependantId
                }),
                contentType: "application/json",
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
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            });
        }



        function saveAllergyInfoForm(dependantId, formId) {
            if (
                $(`#foodAllergy${formId}`).val().trim() === "" &&
                $(`#medicationAllergy${formId}`).val().trim() === "" &&
                $(`#enviormentAllergy${formId}`).val().trim() === "" &&
                $(`#reactionType${formId}`).val().trim() === "" &&
                $(`#firstResponse${formId}`).val().trim() === ""
            ) {
                Snackbar.show({
                    text: 'Please Give Any response to update Allergies.',
                    pos: 'bottom-center'
                });
                return; // ⬅️ This stops further execution if no inputs are filled
            }

            var formData = new FormData($(`#AllergyInfoForm${formId}`)[0]);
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
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            });
        }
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
            const chartIDs = [
                'BA-chart-job-error',
                'BA-chart-job-error2',
                'BA-chart-job-error3',
                'BA-chart-job-error4'
            ];

            chartIDs.forEach(function(id, index) {
                const ctx = document.getElementById(id)?.getContext('2d');
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: window[`BAChartDataLabel${index + 1}`] || BAChartDataLabel,
                        datasets: [{
                            data: window[`BAChartDataValue${index + 1}`] ||
                                BAChartDataValue,
                            backgroundColor: window[`BAChartJobErrColors${index + 1}`] ||
                                BAChartJobErrColors,
                            borderColor: '#fff',
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        responsive: false,
                        maintainAspectRatio: true,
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
                                    text: 'Total: ' + (window[
                                            `BAChartCountTotal${index + 1}`] ||
                                        BAChartCountTotal)
                                }]
                            }
                        },
                        legend: {
                            display: true
                        }
                    }
                });
            });
        });
    </script>

    {{-- image file upload js --}}
    <script>
        $(document).ready(function() {
            function setupImageUploader(index) {
                const fileInput = `.file-upload${index}`;
                const uploadBtn = `.upload-button${index}`;
                const previewImg = `.profile-pic${index}`;

                $(uploadBtn).on('click', function() {
                    $(fileInput).click();
                });

                $(fileInput).on('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        const dependantId = $(this).data('dependant-id');

                        reader.onload = function(e) {
                            $(previewImg).attr('src', e.target.result);
                        };
                        reader.readAsDataURL(this.files[0]);

                        if (dependantId) {
                            const formData = new FormData();
                            formData.append('dependant_profile_image', this.files[0]);
                            formData.append('dependantId', dependantId);

                            $.ajax({
                                type: "POST",
                                url: "{{ route('dependant_profile_image_upload') }}",
                                data: formData,
                                contentType: false,
                                processData: false,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    console.log(response);
                                    new Notify({
                                        status: 'success',
                                        title: 'Profile Image Updated',
                                        text: 'Profile Image Updated Successfully',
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
                                },
                                error: function(xhr) {
                                    console.error(xhr.responseText);
                                    new Notify({
                                        status: 'error',
                                        title: 'Failed',
                                        text: 'Image Upload Failed',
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
                    }
                });
            }

            // Loop through all 4 upload sections
            for (let i = 1; i <= 4; i++) {
                setupImageUploader(i);
            }
        });
    </script>
@endsection
