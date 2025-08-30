@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Update Profile
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">Update Profile
                    </a>

                </div>
            </div>
        </div>
        <div class="">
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
                                    <div class="circle1">
                                        <img class="profile-pic1"
                                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}">

                                    </div>
                                    <div class="p-image1 cursor-pointer ">
                                        <i class="fa fa-camera upload-button1 border-1p px-2 py-1 fs-13"><span
                                                class="fs-12 ff-default ms-2">Upload Image</span></i>
                                        <input class="file-upload1" type="file" accept="image/*" />
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column">
                                <p class="mb-1 fs-13"><i class="fa fa-user me-2 w-600 text-muted"></i> <span
                                        class="w-600 me-2 text-muted">Profile ID:</span> <span>232</span></p>
                                <p class="mb-1 fs-13"><i class="fa fa-calendar me-2 w-600 text-muted"></i> <span
                                        class="w-600 me-2 text-muted">Created:</span> <span>23-march-2020</span></p>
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
                                            src="{{ asset('assets-frontend/img/qr-code-svgrepo-com.svg') }}" trigger="loop"
                                            colors="primary:#121331,secondary:#08a88a" style="width:85px;height:85px">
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
                    <form action="#" method="post" id="userNGform">
                        @csrf
                        {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                        <div class="custom-form-group row">
                            <div class="col-xl-6 col-lg-4">
                                <label for="firstName" class="mb-1 mt-3 ">Name</label>
                                <input type="text" class="form-control updateHovewr cursorNotAllowed" disabled="disabled"
                                    id="Name"placeholder="Enter Your Name" name="Name" value="">
                            </div>




                            <div class="col-xl-3 col-lg-4">
                                <div class="custom-gender-group mt-3">
                                    <label class="pr-4 mb-1">Date of Birth </label>
                                    <input type="date" class="form-control DOB updateHovewr cursor-not-allowed"
                                        disabled="disabled" id="Dob" name="Date of Birth" value="">
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3">
                                <label for="lastName" class=" mt-3 mb-1">Blood Group </label>
                                <select class="form-select js-example-templating d-block cursor-not-allowed"
                                    disabled="disabled" id="" name="Relationship">

                                    <option value="">select type</option>
                                    <option value="">O+</option>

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
                                <div class="custom-gender-group ticket-types mt-3">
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

                    </form>
                    <div class="d-flex flex-row mt-2">
                        <button id="cancelPersonalInfo1" class="btn btn-secondary m-2 d-none">Cancel</button>
                        <button id="savePersonalInfo1" onclick="savePersonalInfo1()"
                            class="btn default-btn py-2 m-2 d-none">Update</button>
                    </div>
                </div>
            </div>
            <div class="card mb-4 EmergencyInfoCard1">

                <div class="card-header h-auto d-flex justify-content-between align-items-center">
                    <span>Emergency Contacts </span>
                    <a href="#" id="emergencyDetails1">Edit</a>
                </div>
                <div class="card-body pt-0">
                    <form action="#" method="post" id="emergencyDetails1">

                        {{-- <input type="hidden" id="userId" name="userId" value="" placeholder="Enter Your Name"> --}}
                        <div class="custom-form-group row " id="EmergencyRow1">
                            <div class="col-lg-6 col-md-6">
                                <label for="Name" class="mb-1 mt-3 ">Name</label>
                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                    disabled="disabled" id="Name"placeholder="Enter Your Name" name="Name"
                                    value="">
                            </div>


                            <div class="col-lg-6 col-md-6 ps-0">
                                <label for="PNumber" class="mb-1 mt-3 ">Phone No.</label>
                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                    disabled="disabled" id="Name"placeholder="Enter Your Number" name="PNumber"
                                    value="">
                            </div>
                            <div class="col-lg-6 col-md-6 ">
                                <label for="PNumber" class="mb-1 mt-3 ">Additional Phone No.(If
                                    any)</label>
                                <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                    disabled="disabled" id="Name"placeholder="Enter Additional Number"
                                    name="PNumber" value="">
                            </div>
                            <div class="col-lg-4 col-md-4 ">
                                <label for="lastName" class="mb-1 mt-3">Relationship with Me </label>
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




                            <div class="col-lg-2 col-md-2  mt-auto">
                                <div class=" wyeooie cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-between gap-2 align-items-center"
                                    id="addMoreEmergency1"><span
                                        class="kjbobwq w-100 d-flex align-items-center justify-content-center he-50">
                                        <i class="fa fa-plus me-3"></i>Add More
                                    </span></div>

                            </div>




                        </div>

                    </form>
                    <div class="d-flex flex-row mt-2">
                        <button id="cancelEmergencyInfo1" class="btn btn-secondary m-2 d-none">Cancel</button>
                        <button id="saveEmergencyInfo1" onclick="saveEmergencyInfo1()"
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
                        <div class="row " id="chooseCard1">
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
                                <div class="custom-gender-group mt-3">
                                    <label class="pr-4 mb-1">Id Number</label>
                                    <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                        disabled="disabled" id="Dob"placeholder="Enter the selected Id number"
                                        name="" value="">
                                </div>
                            </div>
                            <div
                                class="col-xl-2 col-lg-3 col-md-4 mt-auto addMoreIdBtns d-flex justify-content-between align-items-center gap-2">
                                <div class=" jldanljuqef cursor-pointer cursor-not-allowed w-100 d-flex he-50 justify-content-center align-items-center gap-2"
                                    id="addMoreId1"><span class="kjbobwq  w-100 d-flex he-50 justify-content-center align-items-center">
                                        <i class="fa fa-plus me-3"></i>Add More
                                    </span></div>

                            </div>
                        </div>

                    </form>

                    <div class="d-flex flex-row mt-2">

                        <button id="cancelEmailInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                        <button id="saveEmailInfoBtn1" onclick="saveEmailInfoBtn1()"
                            class="btn default-btn py-2 m-2 d-none">Update</button>
                    </div>

                </div>
            </div>
            <div class="card mb-4" id=" ">
                <div class="card-header h-auto d-flex justify-content-between align-items-center">
                    <span>Special Challenges </span>
                    <a href="#" id="editChallengesInfo1">Edit</a>
                </div>
                <div class="card-body ">
                    <form action="#" method="post" id="uniqueChallengesForm1">
                        @csrf
                        <div class="">

                            <div class="row formRow1" id="formContainer1">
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
                        <button id="saveMobileInfoBtn1" onclick="saveMobileInfoBtn1()"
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
                        <div class="" id="formContainer11">
                            <div class="row formRow11">

                                <div class="col-xl-6 ">
                                    <label class="pr-4 mb-1">Food Allergies (Select Applicable or write)</label>
                                    <input type="text" name="AllergyName  " class="cursor-not-allowed form-control"
                                        list="AllergyName" disabled="disabled"
                                        placeholder="Type or Select Food Allergies  ">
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
                                    <div class="custom-gender-group mt-3">
                                        <label class="pr-4 mb-1">Environmental Allergies </label>
                                        <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                            disabled="disabled"
                                            id="Dob"placeholder="Enter the environmental allergies" name=""
                                            value="">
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
                                    <div class="custom-gender-group mt-3">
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
                        <button id="cancelAllergyInfoBtn1" class="btn btn-secondary m-2 d-none">Cancel</button>
                        <button id="saveAllergyInfoBtn1" onclick="saveAllergyInfoBtn1()"
                            class="btn default-btn py-2 m-2 d-none">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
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


            // Edit functionality for Unique Challenges
            document.getElementById("editChallengesInfo1").addEventListener("click", function(e) {
                e.preventDefault();
                let container = document.getElementById("uniqueChallenges1");
                container.querySelectorAll("textarea, .kjbobwq,select ").forEach(element => {
                    element.disabled = false;
                    element.classList.remove("cursor-not-allowed");
                });
                document.getElementById("cancelMobileInfoBtn1").classList.remove("d-none");
                document.getElementById("saveMobileInfoBtn1").classList.remove("d-none");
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
                document.getElementById("saveMobileInfoBtn1").classList.add("d-none");
                document.getElementById("editChallengesInfo1").classList.remove("d-none");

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
            const editButton = document.getElementById("editPersonalDetails1");
            const cancelButton = document.getElementById("cancelPersonalInfo1");
            const saveButton = document.getElementById("savePersonalInfo1");
            const personalInfoCard = document.getElementById("personalInfoCard1");

            editButton.addEventListener("click", function(event) {
                event.preventDefault();
                toggleEditMode(true);
            });

            cancelButton.addEventListener("click", function() {
                toggleEditMode(false);
            });

            function toggleEditMode(isEdit) {
                // Toggle input and select fields
                personalInfoCard.querySelectorAll(".DOB, select").forEach((element) => {
                    if (isEdit) {
                        element.removeAttribute("disabled");
                    } else {
                        element.setAttribute("disabled", "disabled");
                    }
                    element.classList.toggle("cursor-not-allowed", !isEdit);
                });

                // Toggle radio-disable class from ticket-type-options
                const ticketTypeOptions = personalInfoCard.querySelector(".ticket-type-options");
                if (ticketTypeOptions) {
                    ticketTypeOptions.classList.toggle("radio-disable", !isEdit);
                }

                // Toggle cursor-not-allowed class from all elements inside personalInfoCard
                personalInfoCard.querySelectorAll(".cursor-not-allowed").forEach((element) => {
                    element.classList.toggle("cursor-not-allowed", !isEdit);
                });

                // Show or hide cancel and save buttons
                cancelButton.classList.toggle("d-none", !isEdit);
                saveButton.classList.toggle("d-none", !isEdit);
                editButton.classList.toggle("d-none", isEdit);
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editEmailInfoButton = document.getElementById("editEmailInfo1");
            const cancelEmailInfoButton = document.getElementById("cancelEmailInfoBtn1");
            const saveEmailInfoButton = document.getElementById("saveEmailInfoBtn1");
            const govtIDNumbersCard = document.getElementById("GovtIDNumbers1");
            let addMoreButton = document.getElementsByClassName("kjbobwq ");

            editEmailInfoButton.addEventListener("click", function(event) {
                event.preventDefault();
                toggleGovtIDEditMode(true);
                // addMoreButton.classList.add("jjfoqeb");

            });

            cancelEmailInfoButton.addEventListener("click", function() {
                toggleGovtIDEditMode(false);
                // addMoreButton.classList.remove("cursor-pointer");



            });

            function toggleGovtIDEditMode(isEdit) {
                // Toggle input and select fields
                govtIDNumbersCard.querySelectorAll("input, select, datalist").forEach((element) => {
                    if (isEdit) {
                        element.removeAttribute("disabled");

                    } else {
                        element.setAttribute("disabled", "disabled");
                    }
                    element.classList.toggle("cursor-not-allowed", !isEdit);
                });

                // Remove cursor-not-allowed class from all elements inside GovtIDNumbers
                govtIDNumbersCard.querySelectorAll(".cursor-not-allowed").forEach((element) => {
                    element.classList.toggle("cursor-not-allowed", !isEdit);

                });

                // Show or hide cancel and save buttons
                cancelEmailInfoButton.classList.toggle("d-none", !isEdit);
                saveEmailInfoButton.classList.toggle("d-none", !isEdit);
                editEmailInfoButton.classList.toggle("d-none", isEdit);

            }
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
        document.querySelectorAll(".ticket-type").forEach(item => {
            item.addEventListener("click", function() {
                document.querySelectorAll(".ticket-type").forEach(el => el.classList.remove("active"));
                this.classList.add("active");
            });
        });
    </script>
@endsection
