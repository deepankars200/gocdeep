 @extends('frontend.layout.master_layout_user')

 @section('main-content')
     <div class="page-content">
         @php
             $bioData = checkUserProfileDetails(Auth::user()->u_id);
         @endphp
         <div class="d-flex align-items-center justify-content-between  mt-2">
             <h1 class="mb-0">My Profile</h1>
             <div class=" ps-0">
                 <div class="page-info-rank  ">
                     <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                     <a class=" text-decoration-none" href="#">My Profile</a>

                 </div>
             </div>
         </div>
         <div class="card-body ps-0 pe-0">
             <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
                 <li class="nav-item  " role="presentation">
                     <a class="nav-link active" id="myreview-tab" data-bs-toggle="tab" href="#myreview" role="tab"
                         aria-controls="myreview" aria-selected="true">Basic Details </a>
                 </li>
                 <li class="nav-item  " role="presentation">
                     <a class="nav-link" id="givereview-tab" data-bs-toggle="tab" href="#givereview" role="tab"
                         aria-controls="givereview" aria-selected="false" tabindex="-1">Public Profile</a>
                 </li>
                 <li class="nav-item  " role="presentation">
                     <a class="nav-link " id="myreview-tab" data-bs-toggle="tab" href="#Professional" role="tab"
                         aria-controls="myreview" aria-selected="true">Professional Profile</a>
                 </li>
                 <li class="nav-item  " role="presentation">
                     <a class="nav-link" id="givereview-tab" data-bs-toggle="tab" href="#Business" role="tab"
                         aria-controls="givereview" aria-selected="false" tabindex="-1">Business Page</a>
                 </li>
             </ul>
         </div>
         <div class="col-md-12">
             <div class="tab-content">
                 <div class="tab-pane fade active show" id="myreview" role="tabpanel" aria-labelledby="myreview-tab">
                     <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                         <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> This contains basic information about
                             you and other key identifiers to personalize your experience on the platform.</p>
                     </div>
                     <div class="card mb-4" id="personalInfoCard">

                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Personal Information</span>
                             <a href="#" id="editPersonalInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userNGform">
                                 @csrf
                                 <input type="hidden" id="userId" name="userId" value="{{ Auth::user()->u_id }}">
                                 <div class="custom-form-group row">
                                     <div class="col-md-6 ps-0">
                                         <label for="firstName" class="mb-2">First Name</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="firstName" name="firstName" value="{{ Auth::user()->first_name }}"
                                             disabled="disabled">
                                     </div>
                                     <div class="col-md-6 pe-0">
                                         <label for="lastName" class="mb-2">Last Name</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="lastName" value="{{ Auth::user()->last_name }}" name="lastName"
                                             disabled="disabled">
                                     </div>
                                 </div>
                                 {{-- <div class="custom-gender-group mt-3">
                                     <label class="pr-4">Your Gender</label>
                                     <div class="form-check form-check-inline custom-radio">
                                         <input class="form-check-input cursor-not-allowed" type="radio" name="gender"
                                             id="male" value="male" disabled="disabled"
                                             {{ Auth::user()->gender == 'male' ? 'checked' : '' }}>
                                         <label class="form-check-label" for="male">Male</label>
                                     </div>
                                     <div class="form-check form-check-inline custom-radio">
                                         <input class="form-check-input cursor-not-allowed" type="radio" name="gender"
                                             id="female" value="female" disabled="disabled"
                                             {{ Auth::user()->gender == 'female' ? 'checked' : '' }}>
                                         <label class="form-check-label" for="female">Female</label>
                                     </div>
                                     <div class="form-check form-check-inline custom-radio">
                                         <input class="form-check-input cursor-not-allowed" type="radio" name="gender"
                                             id="not_to_say" value="not to say"
                                             {{ Auth::user()->gender == 'not to say' || Auth::user()->gender == '' ? 'checked' : '' }}
                                             disabled="disabled">
                                         <label class="form-check-label" for="not_to_say">Not To Say</label>
                                     </div>
                                 </div> --}}
                                 <div class="row">


                                     <div class="col-xl-4 ps-0">
                                         <div class="custom-gender-group ticket-types mt-3">
                                             <label class="pr-4 mb-1">Select Gender </label>
                                             <input type="hidden" name="gender" id="gender"
                                                 value="{{ Auth::user()->gender }}" disabled="disabled">
                                             <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                 <div class="ticket-type Gender1 {{ Auth::user()->gender == 'not to say' ? 'active' : '' }} w-600 fs-6 cursor-not-allowed"
                                                     id="not to say" data-gender="not to say">
                                                     Not to say
                                                 </div>
                                                 <div class="ticket-type Gender1 {{ Auth::user()->gender == 'male' ? 'active' : '' }}  w-600 cursor-not-allowed fs-6"
                                                     id="male" data-gender="male">
                                                     Male</div>
                                                 <div class="ticket-type Gender1 {{ Auth::user()->gender == 'female' ? 'active' : '' }} w-600 fs-6 cursor-not-allowed"
                                                     id="female" data-gender="female">
                                                     Female
                                                 </div>
                                                 <div class="ticket-type Gender1 {{ Auth::user()->gender == '' || Auth::user()->gender == 'other' ? 'active' : '' }} w-600 cursor-not-allowed fs-6"
                                                     id="other" data-gender="other">
                                                     Other</div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-8 pe-0">
                                         <div class="custom-gender-group ticket-types mt-3 ">
                                             @php
                                                 $designations = explode(',', Auth::user()->designation ?? '');
                                                 $designations = array_map('trim', $designations); // Trim spaces
                                             @endphp
                                             <label class="pr-4 mb-1">Select What Describes You Best </label>
                                             <input type="hidden" name="profession_type"
                                                 value="{{ Auth::user()->designation }}" id="profession_type"
                                                 value="Not Mentioned">
                                             @php
                                                 //  dd(Auth::user()->designation);
                                             @endphp
                                             <div class="profession-type-options d-flex align-items-center radio-disable ">
                                                 <div
                                                     class="ticket-type Gender1  w-600 fs-12 {{ in_array('Parent/ Caregiver', $designations) ? 'active' : '' }} cursor-not-allowed ">
                                                     Parent/ Caregiver
                                                 </div>
                                                 <div
                                                     class="ticket-type Gender1  w-600  fs-12 {{ in_array('Neurodiverse Individual', $designations) ? 'active' : '' }} cursor-not-allowed py-1">
                                                     Neurodiverse Individual
                                                 </div>
                                                 <div
                                                     class="ticket-type Gender1 w-600 fs-12 {{ in_array('Professional', $designations) ? 'active' : '' }} cursor-not-allowed text-center">
                                                     Professional

                                                 </div>
                                                 <div
                                                     class="ticket-type Gender1  w-600  fs-12 {{ in_array('Neurodiversity Advocate', $designations) ? 'active' : '' }} cursor-not-allowed py-1">
                                                     Neurodiversity Advocate
                                                 </div>
                                                 <div
                                                     class="ticket-type Gender1 w-600 fs-12 {{ in_array('Business Owner', $designations) ? 'active' : '' }} cursor-not-allowed ">
                                                     Business Owner
                                                 </div>
                                                 <div
                                                     class="ticket-type Gender1  w-600 {{ empty($designations) || in_array('Not Mentioned', $designations) ? 'active' : '' }} fs-12 cursor-not-allowed ">
                                                     Not Mentioned</div>

                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelPersonalInfo" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="savePersonalInfo" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Email Address</span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 @csrf
                                 <input type="hidden" id="userId" name="userId" value="{{ Auth::user()->u_id }}">

                                 <input type="email" class="form-control updateHovewr cursor-not-allowed"
                                     id="email" name="email" value="{{ Auth::user()->email }}"
                                     disabled="disabled">
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Mobile Number</span>
                             <a href="#" id="editMobileInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="">
                                 @csrf
                                 <input type="hidden" id="userId" name="userId" value="{{ Auth::user()->u_id }}">

                                 <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                     id="mobile" value="{{ Auth::user()->phone }}" disabled="disabled"
                                     onkeypress="return isNumberKey(event)" maxlength="10" minlength="10">
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelMobileInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveMobileInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <!--  -->
                     <div class="card mb-4">
                         <div class="card-header h-auto">
                             <span>FAQs</span>
                         </div>
                         <div class="card-body ">
                             <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                                 <ul class="accordion">
                                     <li class="accordion-item m-0">
                                         <a class="accordion-title active" href="javascript:void(0)">

                                             01. What happens when I update my email address (or mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content show">
                                             <p>Your login email id (or mobile number) changes, likewise. You'll
                                                 receive
                                                 all your
                                                 account
                                                 related
                                                 communication on your updated email address (or mobile number).</p>
                                         </div>
                                     </li>

                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             02. When will my Flipkart account be updated with the new email
                                             address (or mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p> It happens as soon as you confirm the verification code sent to your
                                                 email (or mobile)
                                                 and
                                                 save
                                                 the
                                                 changes.

                                             </p>
                                         </div>
                                     </li>

                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             03. What happens to my existing Flipkart account when I update my
                                             email address (or
                                             mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p>Updating your email address (or mobile number) doesn't invalidate your
                                                 account. Your
                                                 account
                                                 remains
                                                 fully functional. You'll continue seeing your Order history, saved
                                                 information and
                                                 personal
                                                 details.</p>
                                         </div>
                                     </li>
                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             04. Does my Seller account get affected when I update my email
                                             address?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p>Flipkart has a 'single sign-on' policy. Any changes will reflect in your
                                                 Seller account
                                                 also.</p>
                                         </div>
                                     </li>


                                 </ul>
                             </div>




                             <br>
                             <p><a href="#" class="fs-16 fw-bold text-btn">Deactivate Account</a></p>
                             <p><a href="#" class="fs-16 fw-bold ">Delete Account</a></p>
                         </div>
                     </div>

                 </div>
                 <div class="tab-pane fade" id="givereview" role="tabpanel" aria-labelledby="givereview-tab">
                     <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                         <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Showcases key details visible to
                             others, including attribution for your articles and other interactions on the platform.</p>
                     </div>
                     <div class="card mb-4" id="bioInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Author Information</span>
                             <a href="#" id="editBioDesc">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userBioShortDescform">
                                 @csrf
                                 <div class="custom-form-group row">
                                     <label for="shortDescription" class="mb-2 p-0">Short Description</label>
                                     <input type="text" id="short_desc"
                                         class="form-control updateHovewr cursor-not-allowed"
                                         value="{{ isset($bioData) && $bioData->user_short_desc != null ? $bioData->user_short_desc : '' }}"
                                         name="short_desc" disabled="disabled">
                                     <div class="invalid-feedback text-start">Short Description cannot be empty</div>
                                 </div>
                                 <div class="custom-form-group row mt-2">
                                     <label for="long_desc" class="longDescription p-0">Enter your long
                                         description</label>
                                     <textarea name="long_desc" class="form-control updateHovewr cursor-not-allowed" id="long_desc" rows="10"
                                         disabled="disabled">{{ isset($bioData) && $bioData->user_long_desc != null ? $bioData->user_long_desc : '' }}</textarea>
                                     <div class="invalid-feedback text-start">Long Description cannot be empty</div>
                                 </div>
                                 <div class="Professional-social-input">

                                     <div class="custom-form-group row mt-2">
                                         <div class="col-xl-3 ps-0">
                                             <label for="basic-url" class="form-label">Select Social Media</label>
                                             <select class="form-select js-example-templating d-block cursor-not-allowed"
                                                 id="Social-Media" name="" disabled="disabled">

                                                 <option value="" selected="">Instagram</option>
                                                 <option value="">Twitter</option>
                                                 <option value="">Youtube</option>
                                                 <option value="">Facebook</option>
                                             </select>
                                         </div>
                                         <div class="col-xl-7">
                                             <label for="basic-url" class="form-label">Enter selected Social Media
                                                 Link</label>
                                             <input type="text" id="short_desc"
                                                 class="form-control updateHovewr cursor-not-allowed"
                                                 placeholder="Enter URL" value="" name=""
                                                 disabled="disabled">
                                         </div>
                                         <div class="col-xl-2 mt-auto">
                                             <div class="kjbobwq  social-btn addMoreSocial cursor-not-allowed w-100 he-50 d-flex align-items-center justify-content-center "
                                                 id="addMoreSocialId"><span><i class="fa fa-plus me-3"></i>Add More</span>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </form>
                             <div class="d-flex flex-row mt-3">
                                 <button id="cancelBioInfo" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveBioInfo" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="tab-pane fade " id="Professional" role="tabpanel" aria-labelledby="myreview-tab">
                     <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                         <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Designed only for professionals
                             offering services to the neurodiverse community, highlighting expertise, credentials, and
                             service details. Section Going Live Soon. </p>
                     </div>
                     <div class="card mb-4" id="personalInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Basic Information</span>
                             <a href="#" id="editPersonalInfo2">Edit</a>
                         </div>
                         <div class="card-body ">

                             <form action="#" method="post" id="userNGform">
                                 @csrf
                                 <input type="hidden" id="userId" name="userId" value="">

                                 <div class="row mt-2">
                                     <div class="col-md-6 col-sm-12 ps-0">
                                         <label for="firstName" class="mb-2">Professional Type</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="firstName" name="AltNo" value="lorem kbsakbo asj cjbe"
                                             disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-sm-12 ps-0">
                                         <label for="firstName" class="mb-2">Sub Type</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="firstName" name="AltNo" value="lorem kbsakbo asj cjbe"
                                             disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-sm-6 ps-0">
                                         <label for="firstName" class="mb-2">Practice Location </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="email" value="lorem kbsakbo asj cjbe"
                                             disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-6">
                                         <label for="" class="mb-2"> Language</label>
                                         <div class="pill-container he-50">

                                             <input type="text"
                                                 class="form-control updateHovewr pill-input w-auto h-auto"
                                                 id="pill-input" name="" value="" onclick="activeInput2()">
                                         </div>
                                     </div>

                                 </div>

                             </form>

                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Experience</span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userNGform">
                                 @csrf
                                 <input type="hidden" id="userId" name="userId" value="">
                                 <div class="custom-form-group row">
                                     <div class="col-md-5 ps-0">
                                         <label for="firstName" class="mb-2">Total Experience as on today</label>
                                         <div class="row">
                                             <div class="col-md-6 ps-0">
                                                 {{-- <input type="text"
                                                class="form-control updateHovewr  " id="firstName"
                                                name="firstName" value="Srinath Shitikantha" disabled="disabled">
                                                <span class="input-group-text" id="basic-addon2">Years</span> --}}
                                                 <div class="input-group mb-3">
                                                     <input type="number" class="form-control cursor-not-allowed"
                                                         placeholder="" aria-label="Recipient's username"
                                                         aria-describedby="basic-addon2" disabled="disabled">
                                                     <span class="input-group-text" id="basic-addon2">Years</span>
                                                 </div>
                                             </div>
                                             <div class="col-md-6 ">
                                                 {{-- <input type="text"
                                                class="form-control updateHovewr cursor-not-allowed" id="firstName"
                                                name="firstName" value="Srinath Shitikantha" disabled="disabled">
                                                <span class="input-group-text" id="basic-addon2">Months</span> --}}
                                                 <div class="input-group mb-3">
                                                     <input type="number" class="form-control cursor-not-allowed"
                                                         placeholder="" aria-label="Recipient's username"
                                                         aria-describedby="basic-addon2" disabled="disabled">
                                                     <span class="input-group-text" id="basic-addon2">Months</span>
                                                 </div>
                                             </div>
                                         </div>

                                     </div>
                                     <div class="col-md-7 ps-0">
                                         <div class="custom-gender-group ticket-types ">
                                             <label for="firstName" class="mb-2">Experience Type</label>
                                             <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                 <div class="ticket-type Gender1 active w-600 fs-6 cursor-not-allowed">
                                                     Independent Practitioner

                                                 </div>
                                                 <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                     Organizational Employments
                                                 </div>
                                                 <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                     Both
                                                 </div>

                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="card mb-4" id="personalEmailInfoCard">
                                     <div class="card-header h-auto d-flex justify-content-between align-items-center">
                                         <span>Enter Organizational Employment Details</span>
                                         {{-- <a href="#" id="editEmailInfo">Edit</a> --}}
                                     </div>
                                     <div class="card-body ">
                                         <div class="col-md-12">
                                             <div class="form-wrap mb-2 organizational-logo">
                                                 <div class="change-avatar img-upload d-flex">
                                                     <div class="profile-img">
                                                         <i class="fa fa-file-image-o"></i>
                                                     </div>
                                                     <div class="upload-img">
                                                         <h5>Logo Image</h5>
                                                         <div class="imgs-load d-flex align-items-center">
                                                             <div class="change-photo cursor-pointer">
                                                                 Upload New
                                                                 <input type="file" class="upload" accept="image/*">
                                                             </div>
                                                             <a href="#" class="upload-remove"
                                                                 style="display:none;">Remove</a>
                                                         </div>
                                                         <p class="form-text">Your Image should be below 4 MB, accepted
                                                             formats: jpg, png, svg</p>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                         <div class="row mt-3">
                                             <div class="col-md-6 col-sm-12 col-sm-12 ps-0">
                                                 <label for="firstName" class="mb-2">Organization Name
                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id="firstName"
                                                     name="AltNo" value="lorem kbsakbo asj cjbe" disabled="disabled">
                                             </div>



                                             <div class="col-lg-3 col-md-6 col-sm-12 ps-0">
                                                 <label for="firstName" class="mb-2">City </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="email" value="lorem kbsakbo asj cjbe" disabled="disabled">
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-12 ps-0">
                                                 <label for="firstName" class="mb-2">Country
                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="email" value="India" disabled="disabled">
                                             </div>





                                         </div>
                                         <div class="row mt-3">
                                             <div class="col-lg-4 col-md-6 col-sm-12 ps-0">
                                                 <label for="firstName" class="mb-2">Designation
                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="email" value="" disabled="disabled">
                                             </div>
                                             <div class="col-lg-8 ps-0">
                                                 <div class="custom-gender-group ticket-types ">
                                                     <label for="firstName" class="mb-2">Employment Type</label>
                                                     <div
                                                         class="ticket-type-options d-flex align-items-center  radio-disable">
                                                         <div
                                                             class="ticket-type Gender1 active w-600 fs-6 cursor-not-allowed">
                                                             Full Time

                                                         </div>
                                                         <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                             Part Time
                                                         </div>
                                                         <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                             Visiting Consultant
                                                         </div>
                                                         <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                             Others
                                                         </div>

                                                     </div>
                                                 </div>
                                             </div>

                                         </div>
                                         <div class="row mt-3">


                                             <div class="col-lg-3 col-md-6 col-sm-12 col-sm-12 ps-0">
                                                 <label for="firstName" class="mb-2">Start-date

                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="AltNo" value="lorem kbsakbo asj cjbe" disabled="disabled">
                                             </div>
                                             <div class="col-lg-3 col-md-6 col-sm-12 col-sm-12 ps-0">
                                                 <label for="firstName" class="mb-2">End-date

                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="AltNo" value="lorem kbsakbo asj cjbe" disabled="disabled">
                                             </div>
                                             <div class="col-lg-4 mt-auto mb-3">
                                                 <div class="form-check">
                                                     <input class="form-check-input" type="checkbox" value=""
                                                         id="checkDefault">
                                                     <label class="form-check-label" for="checkDefault">
                                                         Still Continue
                                                     </label>
                                                 </div>
                                             </div>
                                             <div class="col-lg-2 mt-auto">
                                                 <span
                                                     class="kjbobwq cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                                     <i class="fa fa-plus me-3"></i>Add More
                                                 </span>
                                             </div>

                                         </div>
                                     </div>
                                 </div>


                             </form>

                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Enter Qualification Details (Highest First)</span>
                             <a href="#" id="editMobileInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="">
                                 <div class="row">
                                     <div class="col-md-12">
                                         <div class="form-wrap mb-2 organizational-logo">
                                             <div class="change-avatar img-upload d-flex">
                                                 <div class="profile-img">
                                                     <i class="fa fa-file-image-o"></i>
                                                 </div>
                                                 <div class="upload-img">
                                                     <h5>Logo Image</h5>
                                                     <div class="imgs-load d-flex align-items-center">
                                                         <div class="change-photo cursor-pointer">
                                                             Upload New
                                                             <input type="file" class="upload" accept="image/*">
                                                         </div>
                                                         <a href="#" class="upload-remove"
                                                             style="display:none;">Remove</a>
                                                     </div>
                                                     <p class="form-text">Your Image should be below 4 MB, accepted
                                                         formats: jpg, png, svg</p>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-md-6 ">
                                         <label for="" class="mb-2">Course / Certification Name
                                         </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 ">
                                         <label for="" class="mb-2">Institute Name

                                         </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-10 ps-0">
                                         <div class="row">

                                             <div class="col-md-3 ">
                                                 <label for="" class="mb-2">City

                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="" value="" disabled="disabled">
                                             </div>
                                             <div class="col-md-3 ">
                                                 <label for="" class="mb-2">Country

                                                 </label>
                                                 <input type="text"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="" value="" disabled="disabled">
                                             </div>
                                             <div class="col-md-3 ">
                                                 <label for="" class="mb-2">Course Type

                                                 </label>
                                                 <select
                                                     class="form-select js-example-templating d-block cursor-not-allowed"
                                                     id="Relationship" name="Relationship" disabled="disabled">

                                                     <option value="" selected="">Select type</option>
                                                     <option value="">Full time</option>
                                                     <option value="">Part time</option>
                                                     <option value="">Correspondence</option>
                                                     <option value="">Online</option>
                                                     <option value="">Hybrid</option>
                                                     <option value="">Others</option>

                                                 </select>

                                             </div>
                                             <div class="col-md-3 ">
                                                 <label for="" class="mb-2">Passing Year

                                                 </label>
                                                 <input type="Number"
                                                     class="form-control updateHovewr cursor-not-allowed" id=""
                                                     name="" value="" disabled="disabled">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-lg-2 mt-auto">
                                         <span
                                             class="kjbobwq cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                             <i class="fa fa-plus me-3"></i>Add More
                                         </span>
                                     </div>
                                 </div>
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelMobileInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveMobileInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Awards & Recognition</span>
                             <a href="#" id="editMobileInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="">
                                 <div class="row">


                                     <div class="col-lg-6 ">
                                         <label for="" class="mb-2">Award/ Recognition Name

                                         </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-4 ">
                                         <label for="" class="mb-2">Awarding Organization</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-2 ">
                                         <label for="" class="mb-2">Awarded Year</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-10">
                                         <label for="" class="mb-2">Description</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-2 mt-auto">
                                         <span
                                             class="kjbobwq cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                             <i class="fa fa-plus me-3"></i>Add More
                                         </span>
                                     </div>
                                 </div>
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelMobileInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveMobileInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Publications</span>
                             <a href="#" id="editMobileInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="">
                                 <div class="row">


                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2">Publication Title </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2">Publication Year</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-12 col-lg-12  ">
                                         <label for="" class="mb-2">Description</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-6">
                                         <label for="" class="mb-2">Thumbnails (if any)</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-4">
                                         <label for="" class="mb-2">Links (If any)</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-2 mt-auto">
                                         <span
                                             class="kjbobwq cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                             <i class="fa fa-plus me-3"></i>Add More
                                         </span>
                                     </div>
                                 </div>
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelMobileInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveMobileInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Professional Memberships
                             </span>
                             <a href="#" id="editMobileInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="">
                                 <div class="row">
                                     <div class="col-md-12">
                                         <div class="form-wrap mb-2 organizational-logo">
                                             <div class="change-avatar img-upload d-flex">
                                                 <div class="profile-img">
                                                     <i class="fa fa-file-image-o"></i>
                                                 </div>
                                                 <div class="upload-img">
                                                     <h5>Logo Image(if any)</h5>
                                                     <div class="imgs-load d-flex align-items-center">
                                                         <div class="change-photo cursor-pointer">
                                                             Upload New
                                                             <input type="file" class="upload" accept="image/*">
                                                         </div>
                                                         <a href="#" class="upload-remove"
                                                             style="display:none;">Remove</a>
                                                     </div>
                                                     <p class="form-text">Your Image should be below 4 MB, accepted
                                                         formats: jpg, png, svg</p>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2"> Title </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2">Description</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2">Link (if any)</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-4">

                                     </div>
                                     <div class="col-lg-2 mt-auto">
                                         <span
                                             class="kjbobwq cursor-pointer  w-100 d-flex align-items-center justify-content-center he-50">
                                             <i class="fa fa-plus me-3"></i>Add More
                                         </span>
                                     </div>
                                 </div>
                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelMobileInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveMobileInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Gallery Images (Maximum 4)
                             </span>
                             {{-- <a href="#" id="editMobileInfo">Edit</a> --}}
                         </div>
                         <div class="card-body gallery-image-container">
                             <div class="row">

                                 <div class="col-md-12">
                                     <div class="form-wrap mb-2 organizational-logo">
                                         <div class="change-avatar img-upload d-flex">

                                             <div class="upload-img">
                                                 <h5>Add Image(if any)</h5>
                                                 <div class="imgs-load d-flex align-items-center">
                                                     <div class="change-photo cursor-pointer">
                                                         Upload New
                                                         <input type="file" id="imageUploadGallery" class="upload"
                                                             accept="image/*">
                                                     </div>
                                                     {{-- <a href="#" class="upload-remove"
                                                         style="display:none;">Remove</a> --}}
                                                 </div>
                                                 <p class="form-text ">Maximum 4 image can be upload</p>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="row">
                                 <div class="col-lg-3">
                                     <div class="gallery-image position-relative GImage1">
                                         <button class="remove-btn delete-img" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img" alt="">
                                         <input type="text" class="form-control mt-2" placeholder="Enter description">
                                     </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="gallery-image position-relative GImage2">
                                         <button class="remove-btn delete-img" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img" alt="">
                                         <input type="text" class="form-control mt-2" placeholder="Enter description">
                                     </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="gallery-image position-relative GImage3">
                                         <button class="remove-btn delete-img" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img" alt="">
                                         <input type="text" class="form-control mt-2" placeholder="Enter description">
                                     </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="gallery-image position-relative GImage4">
                                         <button class="remove-btn delete-img" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img" alt="">
                                         <input type="text" class="form-control mt-2" placeholder="Enter description">
                                     </div>
                                 </div>

                             </div>
                             <span
                                 class="default-btn cursor-pointer w-147 float-end d-flex align-items-center justify-content-center he-50 mt-2">
                                 Submit
                             </span>
                         </div>
                     </div>

                     <div class="card mb-4">
                         <div class="card-header h-auto">
                             <span>FAQs</span>
                         </div>
                         <div class="card-body ">
                             <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                                 <ul class="accordion">
                                     <li class="accordion-item m-0">
                                         <a class="accordion-title active" href="javascript:void(0)">

                                             01. What happens when I update my email address (or mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content show">
                                             <p>Your login email id (or mobile number) changes, likewise. You'll
                                                 receive
                                                 all your
                                                 account
                                                 related
                                                 communication on your updated email address (or mobile number).</p>
                                         </div>
                                     </li>

                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             02. When will my Flipkart account be updated with the new email
                                             address (or mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p> It happens as soon as you confirm the verification code sent to your
                                                 email (or mobile)
                                                 and
                                                 save
                                                 the
                                                 changes.

                                             </p>
                                         </div>
                                     </li>

                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             03. What happens to my existing Flipkart account when I update my
                                             email address (or
                                             mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p>Updating your email address (or mobile number) doesn't invalidate your
                                                 account. Your
                                                 account
                                                 remains
                                                 fully functional. You'll continue seeing your Order history, saved
                                                 information and
                                                 personal
                                                 details.</p>
                                         </div>
                                     </li>
                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             04. Does my Seller account get affected when I update my email
                                             address?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p>Flipkart has a 'single sign-on' policy. Any changes will reflect in your
                                                 Seller account
                                                 also.</p>
                                         </div>
                                     </li>


                                 </ul>
                             </div>




                             <br>
                             <p><a href="#" class="fs-16 fw-bold text-btn">Deactivate Account</a></p>
                             <p><a href="#" class="fs-16 fw-bold ">Delete Account</a></p>
                         </div>
                     </div>

                 </div>
                 <div class="tab-pane fade " id="Business" role="tabpanel" aria-labelledby="myreview-tab">
                     <div class=" py-2 px-3 bg-light-pink mb-3 rounded">
                         <p class="fs-13"><i class="fa fa-lightbulb-o me-2 fs-5"></i> Exclusively for businesses working
                             in the autism, mental health, and other related space, to showcase their offerings,
                             credentials, and impact for the broader community.
                             Section Going Live Soon.</p>
                     </div>

                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Business </span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">
                                     <div class="col-md-12">
                                         <div class="form-wrap mb-2 organizational-logo">
                                             <div class="change-avatar img-upload d-flex">
                                                 <div class="profile-img">
                                                     <i class="fa fa-file-image-o"></i>
                                                 </div>
                                                 <div class="upload-img">
                                                     <h5>Logo Image(if any)</h5>
                                                     <div class="imgs-load d-flex align-items-center">
                                                         <div class="change-photo cursor-pointer">
                                                             Upload New
                                                             <input type="file" class="upload" accept="image/*">
                                                         </div>
                                                         <a href="#" class="upload-remove"
                                                             style="display:none;">Remove</a>
                                                     </div>
                                                     <p class="form-text">Your Image should be below 4 MB, accepted
                                                         formats: jpg, png, svg</p>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2"> Business Name
                                         </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-3 ">
                                         <label for="" class="mb-2"> Business Type</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-3 ">
                                         <label for="" class="mb-2"> Sub Type</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-6 ">
                                         <label for="" class="mb-2"> About Your Business</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-3 ">
                                         <label for="" class="mb-2"> Year of Establishment</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-6 col-lg-3 ">
                                         <label for="" class="mb-2"> Services Offered
                                         </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>

                                 </div>

                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Contact Details </span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">
                                     <div class="col-md-4 col-lg-4 ">
                                         <label for="" class="mb-2">Contact Numbers </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-4 col-lg-4">
                                         <label for="" class="mb-2">Email IDs </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-md-4 col-lg-4">
                                         <label for="" class="mb-2"> Language</label>
                                         <div class="pill-container he-50">

                                             <input type="text"
                                                 class="form-control updateHovewr pill-input w-auto h-auto"
                                                 id="pill-input" name="" value="" onclick="activeInput()">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="Professional-social-input">

                                     <div class="custom-form-group row mt-2">
                                         <div class="col-xl-3 ">

                                             <label for="basic-url" class="form-label">Select Social Media</label>
                                             <div class="dropdown-SocialMedia w-100" id="socialDropdown">
                                                 <div class="dropdown-select disabled ">Select Social Media<i
                                                         class="fa fa-chevron-down ms-auto me-2 text-muted fs-6 w-500"></i>
                                                 </div>
                                                 <div class="dropdown-options">
                                                     <div><img src="{{ asset('assets-frontend/img/1006771.png') }}"
                                                             alt="Website">Website</div>
                                                     <div><img src="{{ asset('assets-frontend/img/2111463.png') }} "
                                                             alt="Instagram">Instagram </div>
                                                     <div><img src="{{ asset('assets-frontend/img/733579.png') }}"
                                                             alt="Twitter">Twitter</div>
                                                     <div><img src="{{ asset('assets-frontend/img/1384060.png') }}"
                                                             alt="YouTube">YouTube</div>
                                                     <div><img src="{{ asset('assets-frontend/img/733547.png') }}"
                                                             alt="Facebook">Facebook</div>
                                                 </div>
                                             </div>
                                         </div>
                                         <div class="col-xl-7">
                                             <label for="basic-url" class="form-label">Enter selected Social Media
                                                 Link</label>
                                             <input type="text" id="short_desc"
                                                 class="form-control updateHovewr cursor-not-allowed"
                                                 placeholder="Enter URL" value="" name=""
                                                 disabled="disabled">
                                         </div>
                                         <div class="col-xl-2 mt-auto">
                                             <div class="kjbobwq  social-btn addMoreSocial cursor-not-allowed w-100 he-50 d-flex align-items-center justify-content-center "
                                                 id="addMoreSocialId"><span><i class="fa fa-plus me-3"></i>Add
                                                     More</span>
                                             </div>
                                         </div>
                                     </div>
                                 </div>


                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Organization Type</span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">
                                     <div class="col-lg-8">
                                         <div class="custom-gender-group ticket-types ">
                                             <label for="firstName" class="mb-2">Operation Type
                                             </label>
                                             <div class="ticket-type-options d-flex align-items-center  radio-disable">
                                                 <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                     Virtual Only


                                                 </div>
                                                 <div class="ticket-type Gender1  w-600 cursor-not-allowed fs-6">
                                                     Physical Prescence

                                                 </div>
                                                 <div class="ticket-type Gender1 w-600 fs-6 cursor-not-allowed">
                                                     Physical + Victual Operations
                                                 </div>

                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-lg-4">
                                         <label for="" class="mb-2">Working Days / Hours</label>
                                         <div class="input-group">
                                             <span class="input-group-text"> Days / Hours</span>
                                             <input type="text" aria-label="" class="form-control"
                                                 disabled="disabled">
                                             <input type="text" aria-label="" class="form-control"
                                                 disabled="disabled">
                                         </div>
                                     </div>
                                 </div>


                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Virtual Only</span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">
                                     <div class="col-lg-12 ">
                                         <label for="" class="mb-2">Main Business Location </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>

                                 </div>

                             </form>
                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Business Address</span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <label for="" class="mb-2">Main Business Locality </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-4">
                                         <label for="" class="mb-2">City</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-4">
                                         <label for="" class="mb-2">State</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-3">
                                         <label for="" class="mb-2">Country</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-4">
                                         <label for="" class="mb-2">City</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-4">
                                         <label for="" class="mb-2">State</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-4 col-lg-4">
                                         <label for="" class="mb-2">Country</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-4">
                                         <label for="" class="mb-2">contact Number</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-4">
                                         <label for="" class="mb-2">Email ID</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-2 mt-auto">

                                         <div class="kjbobwq mt-auto social-btn addMoreSocial cursor-not-allowed float-end he-50 d-flex align-items-center justify-content-center w-100 px-3"
                                             id="addMoreSocialId"><span><i class="fa fa-plus me-3"></i>Add Branch
                                                 </span>
                                         </div>
                                     </div>
                                 </div>


                             </form>

                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="branchAddress">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Branch Address</span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">
                                     <div class="col-lg-3 ">
                                         <label for="" class="mb-2">Branch Name </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-3">
                                         <label for="" class="mb-2">Main Business Locality </label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-3">
                                         <label for="" class="mb-2">City</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-4">
                                         <label for="" class="mb-2">State</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-xl-3 col-lg-3">
                                         <label for="" class="mb-2">Country</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>

                                     <div class="col-lg-3">
                                         <label for="" class="mb-2">contact Number</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-4">
                                         <label for="" class="mb-2">Email ID</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>

                                     <div class="col-lg-2 mt-auto">

                                         <div class="kjbobwq mt-auto social-btn addMoreSocial cursor-not-allowed float-end he-50 d-flex align-items-center justify-content-center w-100 px-3"
                                             id="addMoreSocialId"><span><i class="fa fa-plus me-3"></i>Add Branch
                                                 </span>
                                         </div>
                                     </div>
                                 </div>
                             </form>
                              <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalEmailInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Certificates or Special Recognitions (Max 3)
                             </span>
                             <span>Certificates or Special Recognitions (Max 3)
                             </span>
                             <a href="#" id="editEmailInfo">Edit</a>
                         </div>
                         <div class="card-body ">
                             <form action="#" method="post" id="userEmailform">
                                 <div class="row">

                                     <div class="col-lg-9">
                                         <label for="" class="mb-2">Certificates or Special
                                             Recognitions</label>
                                         <label for="" class="mb-2">Certificates or Special
                                             Recognitions</label>
                                         <input type="text" class="form-control updateHovewr cursor-not-allowed"
                                             id="" name="" value="" disabled="disabled">
                                     </div>
                                     <div class="col-lg-3 mt-auto">
                                         <div class="kjbobwq  social-btn addMoreSocial cursor-not-allowed w-100 he-50 d-flex align-items-center justify-content-center "
                                             id="addMoreSocialId"><span><i class="fa fa-plus me-3"></i>Add
                                                 More</span>
                                         </div>
                                     </div>
                                 </div>
                             </form>

                             <div class="d-flex flex-row">
                                 <button id="cancelEmailInfoBtn" class="btn btn-secondary m-2 d-none">Cancel</button>
                                 <button id="saveEmailInfoBtn" class="btn default-btn py-2 m-2 d-none">Update</button>
                             </div>
                         </div>
                     </div>
                     <div class="card mb-4" id="personalMobileInfoCard">
                         <div class="card-header h-auto d-flex justify-content-between align-items-center">
                             <span>Gallery Images (Maximum 4)
                             </span>
                             {{-- <a href="#" id="editMobileInfo">Edit</a> --}}
                         </div>
                         <div class="card-body gallery-image-container">
                             <div class="row">
                                 <div class="col-md-12">
                                     <div class="form-wrap mb-2 organizational-logo">
                                         <div class="change-avatar img-upload d-flex">
                                             <div class="upload-img">
                                                 <h5>Add Image(if any)</h5>
                                                 <div class="imgs-load d-flex align-items-center">
                                                     <div class="change-photo cursor-pointer">
                                                         Upload New
                                                         <input type="file" id="imageUploadGalleryBusiness"
                                                             class="upload" accept="image/*">
                                                     </div>
                                                     {{-- <a href="#" class="upload-remove"
                                                        style="display:none;">Remove</a> --}}
                                                 </div>
                                                 <p class="form-text ">Maximum 4 image can be upload</p>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="row">
                                 <div class="col-lg-3">
                                     <div class="gallery-image-business position-relative GImage1">
                                         <button class="remove-btn delete-img-business" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img-business" alt="">
                                         <input type="text" class="form-control mt-2"
                                             placeholder="Enter description">
                                     </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="gallery-image-business position-relative GImage2">
                                         <button class="remove-btn delete-img-business" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img-business" alt="">
                                         <input type="text" class="form-control mt-2"
                                             placeholder="Enter description">
                                     </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="gallery-image-business position-relative GImage3">
                                         <button class="remove-btn delete-img-business" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img-business" alt="">
                                         <input type="text" class="form-control mt-2"
                                             placeholder="Enter description">
                                     </div>
                                 </div>
                                 <div class="col-lg-3">
                                     <div class="gallery-image-business position-relative GImage4">
                                         <button class="remove-btn delete-img-business" style="display: none;"><i
                                                 class="fa fa-trash"></i></button>
                                         <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                             class="uploaded-img-business" alt="">
                                         <input type="text" class="form-control mt-2"
                                             placeholder="Enter description">
                                     </div>
                                 </div>
                             </div>
                             <span
                                 class="default-btn cursor-pointer w-147 float-end d-flex align-items-center justify-content-center he-50 mt-2">
                                 Submit
                             </span>
                         </div>
                     </div>
                     <!--  -->
                     <div class="card mb-4">
                         <div class="card-header h-auto">
                             <span>FAQs</span>
                         </div>
                         <div class="card-body ">
                             <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                                 <ul class="accordion">
                                     <li class="accordion-item m-0">
                                         <a class="accordion-title active" href="javascript:void(0)">

                                             01. What happens when I update my email address (or mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content show">
                                             <p>Your login email id (or mobile number) changes, likewise. You'll
                                                 receive
                                                 all your
                                                 account
                                                 related
                                                 communication on your updated email address (or mobile number).</p>
                                         </div>
                                     </li>

                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             02. When will my Flipkart account be updated with the new email
                                             address (or mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p> It happens as soon as you confirm the verification code sent to your
                                                 email (or mobile)
                                                 and
                                                 save
                                                 the
                                                 changes.

                                             </p>
                                         </div>
                                     </li>

                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             03. What happens to my existing Flipkart account when I update my
                                             email address (or
                                             mobile
                                             number)?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p>Updating your email address (or mobile number) doesn't invalidate your
                                                 account. Your
                                                 account
                                                 remains
                                                 fully functional. You'll continue seeing your Order history, saved
                                                 information and
                                                 personal
                                                 details.</p>
                                         </div>
                                     </li>
                                     <li class="accordion-item m-0">
                                         <a class="accordion-title" href="javascript:void(0)">

                                             04. Does my Seller account get affected when I update my email
                                             address?
                                             <i class="fa fa-chevron-down"></i></a>

                                         <div class="accordion-content">
                                             <p>Flipkart has a 'single sign-on' policy. Any changes will reflect in your
                                                 Seller account
                                                 also.</p>
                                         </div>
                                     </li>


                                 </ul>
                             </div>

                             <br>
                             <p><a href="#" class="fs-16 fw-bold text-btn">Deactivate Account</a></p>
                             <p><a href="#" class="fs-16 fw-bold ">Delete Account</a></p>
                         </div>
                     </div>

                 </div>
             </div>
         </div>
     </div>
 @endsection
 @section('script')
     {{-- My Profile jquery start --}}
     <script>
         $('#editPersonalInfo').on('click', function(e) {
             e.preventDefault();
             $('#userNGform input').prop('disabled', false);
             $('#userNGform input').removeClass('cursor-not-allowed');
             $('.ticket-type-options .ticket-type').removeClass('cursor-not-allowed');
             $('.ticket-type-options ').removeClass('radio-disable');
             $('.profession-type-options .ticket-type').removeClass('cursor-not-allowed');
             $('.profession-type-options ').removeClass('radio-disable');
             $('#cancelPersonalInfo, #savePersonalInfo').removeClass('d-none');
             $(this).parent().parent().find('.updateHovewr').removeClass('updateHovewr');
             $('#firstName').css('cursor', 'text');
             $('#lastName').css('cursor', 'text');
             $('input[name="gender"]').prop('disabled', false).css('cursor', 'pointer');
             $('#savePersonalInfo, #cancelPersonalInfo').show();
             $(this).hide();
             isReadOnly = false;
             $(this).hide();
         });
         $('#cancelPersonalInfo').on('click', function() {
             var uId = $('#userId').val();
             $.ajax({
                 type: "GET",
                 url: "{{ route('fetch_userProfile_id') }}",
                 data: {
                     id: uId
                 },
                 success: function(response) {
                     console.log(response);
                     $('#firstName').val(response[0].first_name);
                     $('#lastName').val(response[0].last_name);
                     var gender = response[0].gender;
                     //  $('input[name="gender"]').prop('checked', false);
                     //  if (gender == 'male') {
                     //      $('#male').prop('checked', true);
                     //  } else if (gender == 'female') {
                     //      $('#female').prop('checked', true);
                     //  } else if (gender == 'not to say') {
                     //      $('#not_to_say').prop('checked', true);
                     //  }
                     $('.ticket-type-options .ticket-type').removeClass('active');
                     $('.ticket-type-options .ticket-type').each(function() {
                         if ($(this).data('gender') === gender) {
                             $(this).addClass('active');
                         }
                     });
                     $('#gender').val(gender);
                     var designationStr = response[0].designation || '';
                     var designationArr = designationStr.split(',').map(function(item) {
                         return item.trim();
                     });
                     $('.profession-type-options .ticket-type').removeClass('active');
                     $('.profession-type-options .ticket-type').each(function() {
                         var itemText = $.trim($(this).text());
                         if (designationArr.includes(itemText)) {
                             $(this).addClass('active');
                         }
                     });
                     $('#profession_type').val(designationArr.join(', '));
                 }
             });
             $('#firstName').css('cursor', 'not-allowed');
             $('#lastName').css('cursor', 'not-allowed');
             $('input[name="gender"]').prop('disabled', true);
             $('#savePersonalInfo, #cancelPersonalInfo').hide();
             $('#userNGform input').prop('disabled', true);
             $('#userNGform input').addClass('cursor-not-allowed');
             $('.ticket-type-options .ticket-type').addClass('cursor-not-allowed');
             $('.ticket-type-options ').addClass('radio-disable');
             $('.profession-type-options .ticket-type').addClass('cursor-not-allowed');
             $('.profession-type-options ').addClass('radio-disable');
             $('#cancelPersonalInfo, #savePersonalInfo').addClass('d-none');
             $('#editPersonalInfo').show();
             $(this).parent().parent().find('.form-control').addClass('updateHovewr')
         });
         $('#savePersonalInfo').on('click', function() {
             if ($('#firstName').val().trim() == "") {
                 Snackbar.show({
                     text: 'Please Enter User First Name To Continue',
                     pos: 'bottom-center'
                 });
             } else if ($('#lastName').val().trim() == "") {
                 Snackbar.show({
                     text: 'Please Enter User Last Name To Continue',
                     pos: 'bottom-center'
                 });
             } else {
                 var formData = new FormData($('#userNGform')[0]);
                 $.ajax({
                     type: "POST",
                     url: "{{ route('update_userProfile_id') }}",
                     data: formData,
                     processData: false,
                     contentType: false,
                     success: function(response) {
                         //  console.log(response);
                         if (response.status == 200) {
                             window.location.href = window.location.origin +
                                 "/user-profile"
                         }
                     }
                 });
                 $('#firstName').css('cursor', 'not-allowed');
                 $('#lastName').css('cursor', 'not-allowed');
                 $('input[name="gender"]').prop('disabled', true);
                 $('#savePersonalInfo, #cancelPersonalInfo').hide();
                 $('#userNGform input').prop('disabled', true);
                 $('#userNGform input').addClass('cursor-not-allowed');
                 $('#cancelPersonalInfo, #savePersonalInfo').addClass('d-none');
                 $('#editPersonalInfo').show();
                 $(this).parent().parent().find('.form-control').addClass('updateHovewr')
             }
         });
     </script>
     <script>
         $('#editPersonalInfo2').on('click', function(e) {
             e.preventDefault();
             $('#userNGform input').prop('disabled', false);
             $('#userNGform input').removeClass('cursor-not-allowed');
             $('.ticket-type-options2 .ticket-type').removeClass('cursor-not-allowed');
             $('.ticket-type-options2 ').removeClass('radio-disable');
             $('.profession-type-options .ticket-type').removeClass('cursor-not-allowed');
             $('.profession-type-options ').removeClass('radio-disable');
             $('#cancelPersonalInfo2, #savePersonalInfo2').removeClass('d-none');
             $(this).parent().parent().find('.updateHovewr').removeClass('updateHovewr');
             $('#firstName').css('cursor', 'text');
             $('#lastName').css('cursor', 'text');
             $('input[name="gender"]').prop('disabled', false).css('cursor', 'pointer');
             $('#savePersonalInfo2, #cancelPersonalInfo2').show();
             $(this).hide();
             isReadOnly = false;
             $(this).hide();
         });
         $('#cancelPersonalInfo2').on('click', function() {
             var uId = $('#userId').val();
             $.ajax({
                 type: "GET",
                 url: "{{ route('fetch_userProfile_id') }}",
                 data: {
                     id: uId
                 },
                 success: function(response) {
                     //  console.log(response);
                     $('#firstName').val(response[0].first_name);
                     $('#lastName').val(response[0].last_name);
                     var gender = response[0].gender;
                     $('input[name="gender"]').prop('checked', false);
                     if (gender == 'male') {
                         $('#male').prop('checked', true);
                     } else if (gender == 'female') {
                         $('#female').prop('checked', true);
                     } else if (gender == 'not to say') {
                         $('#not_to_say').prop('checked', true);
                     }
                 }
             });
             $('#firstName').css('cursor', 'not-allowed');
             $('#lastName').css('cursor', 'not-allowed');
             $('input[name="gender"]').prop('disabled', true);
             $('#savePersonalInfo2, #cancelPersonalInfo2').hide();
             $('#userNGform input').prop('disabled', true);
             $('#userNGform input').addClass('cursor-not-allowed');
             $('.ticket-type-options2 .ticket-type').addClass('cursor-not-allowed');
             $('.ticket-type-options2 ').addClass('radio-disable');
             $('.profession-type-options .ticket-type').addClass('cursor-not-allowed');
             $('.profession-type-options ').addClass('radio-disable');
             $('#cancelPersonalInfo2, #savePersonalInfo2').addClass('d-none');
             $('#editPersonalInfo').show();
             $(this).parent().parent().find('.form-control').addClass('updateHovewr')
         });
         $('#savePersonalInfo2').on('click', function() {
             if ($('#firstName').val().trim() == "") {
                 Snackbar.show({
                     text: 'Please Enter User First Name To Continue',
                     pos: 'bottom-center'
                 });
             } else if ($('#lastName').val().trim() == "") {
                 Snackbar.show({
                     text: 'Please Enter User Last Name To Continue',
                     pos: 'bottom-center'
                 });
             } else {
                 var formData = new FormData($('#userNGform')[0]);
                 $.ajax({
                     type: "POST",
                     url: "{{ route('update_userProfile_id') }}",
                     data: formData,
                     processData: false,
                     contentType: false,
                     success: function(response) {
                         //  console.log(response);
                         if (response.status == 200) {
                             window.location.href = window.location.origin +
                                 "/user-profile"
                         }
                     }
                 });
                 $('#firstName').css('cursor', 'not-allowed');
                 $('#lastName').css('cursor', 'not-allowed');
                 $('input[name="gender"]').prop('disabled', true);
                 $('#savePersonalInfo2, #cancelPersonalInfo2').hide();
                 $('#userNGform input').prop('disabled', true);
                 $('#userNGform input').addClass('cursor-not-allowed');
                 $('#cancelPersonalInfo2, #savePersonalInfo2').addClass('d-none');
                 $('#editPersonalInfo').show();
                 $(this).parent().parent().find('.form-control').addClass('updateHovewr')
             }
         });
     </script>
     <script>
         $('#editPersonalInfo3').on('click', function(e) {
             e.preventDefault();
             $('#userNGform input').prop('disabled', false);
             $('#userNGform input').removeClass('cursor-not-allowed');
             $('.ticket-type-options3 .ticket-type').removeClass('cursor-not-allowed');
             $('.ticket-type-options3 ').removeClass('radio-disable');
             $('.profession-type-options .ticket-type').removeClass('cursor-not-allowed');
             $('.profession-type-options ').removeClass('radio-disable');
             $('#cancelPersonalInfo3, #savePersonalInfo3').removeClass('d-none');
             $(this).parent().parent().find('.updateHovewr').removeClass('updateHovewr');
             $('#firstName').css('cursor', 'text');
             $('#lastName').css('cursor', 'text');
             $('input[name="gender"]').prop('disabled', false).css('cursor', 'pointer');
             $('#savePersonalInfo3, #cancelPersonalInfo3').show();
             $(this).hide();
             isReadOnly = false;
             $(this).hide();
         });
         $('#cancelPersonalInfo3').on('click', function() {
             var uId = $('#userId').val();
             $.ajax({
                 type: "GET",
                 url: "{{ route('fetch_userProfile_id') }}",
                 data: {
                     id: uId
                 },
                 success: function(response) {
                     //  console.log(response);
                     $('#firstName').val(response[0].first_name);
                     $('#lastName').val(response[0].last_name);
                     var gender = response[0].gender;
                     $('input[name="gender"]').prop('checked', false);
                     if (gender == 'male') {
                         $('#male').prop('checked', true);
                     } else if (gender == 'female') {
                         $('#female').prop('checked', true);
                     } else if (gender == 'not to say') {
                         $('#not_to_say').prop('checked', true);
                     }
                 }
             });
             $('#firstName').css('cursor', 'not-allowed');
             $('#lastName').css('cursor', 'not-allowed');
             $('input[name="gender"]').prop('disabled', true);
             $('#savePersonalInfo3, #cancelPersonalInfo3').hide();
             $('#userNGform input').prop('disabled', true);
             $('#userNGform input').addClass('cursor-not-allowed');
             $('.ticket-type-options3 .ticket-type').addClass('cursor-not-allowed');
             $('.ticket-type-options3 ').addClass('radio-disable');
             $('.profession-type-options .ticket-type').addClass('cursor-not-allowed');
             $('.profession-type-options ').addClass('radio-disable');
             $('#cancelPersonalInfo3, #savePersonalInfo3').addClass('d-none');
             $('#editPersonalInfo').show();
             $(this).parent().parent().find('.form-control').addClass('updateHovewr')
         });
         $('#savePersonalInfo3').on('click', function() {
             if ($('#firstName').val().trim() == "") {
                 Snackbar.show({
                     text: 'Please Enter User First Name To Continue',
                     pos: 'bottom-center'
                 });
             } else if ($('#lastName').val().trim() == "") {
                 Snackbar.show({
                     text: 'Please Enter User Last Name To Continue',
                     pos: 'bottom-center'
                 });
             } else {
                 var formData = new FormData($('#userNGform')[0]);
                 $.ajax({
                     type: "POST",
                     url: "{{ route('update_userProfile_id') }}",
                     data: formData,
                     processData: false,
                     contentType: false,
                     success: function(response) {
                         //  console.log(response);
                         if (response.status == 200) {
                             window.location.href = window.location.origin +
                                 "/user-profile"
                         }
                     }
                 });
                 $('#firstName').css('cursor', 'not-allowed');
                 $('#lastName').css('cursor', 'not-allowed');
                 $('input[name="gender"]').prop('disabled', true);
                 $('#savePersonalInfo3, #cancelPersonalInfo3').hide();
                 $('#userNGform input').prop('disabled', true);
                 $('#userNGform input').addClass('cursor-not-allowed');
                 $('#cancelPersonalInfo3, #savePersonalInfo3').addClass('d-none');
                 $('#editPersonalInfo').show();
                 $(this).parent().parent().find('.form-control').addClass('updateHovewr')
             }
         });
     </script>
     <script>
         $('#editEmailInfo').on('click', function(e) {
             e.preventDefault();
             $(this).parent().parent().find('.updateHovewr').removeClass('updateHovewr');
             $('#email').prop('disabled', false).css('cursor', 'text');
             $('#email').removeClass('cursor-not-allowed');
             $('#cancelEmailInfoBtn, #saveEmailInfoBtn').removeClass('d-none');
             $('#saveEmailInfoBtn, #cancelEmailInfoBtn').show();
             $(this).hide();
         });
         $('#cancelEmailInfoBtn').on('click', function(e) {
             e.preventDefault();
             var uId = $('#userId').val();
             $.ajax({
                 type: "GET",
                 url: "{{ route('fetch_userProfile_id') }}",
                 data: {
                     id: uId
                 },
                 success: function(response) {
                     $('#email').val(response[0].email);
                     $('#personalEmailInfoCard').css('border-color', '');
                     $('#email').prop('disabled', true).css('cursor', 'not-allowed');
                     $('#email').addClass('cursor-not-allowed');
                     $('#editEmailInfo').show();
                     $('#saveEmailInfoBtn, #cancelEmailInfoBtn').hide();
                     $('#cancelEmailInfoBtn, #saveEmailInfoBtn').addClass('d-none');
                     // Hide the Cancel and Update buttons
                 }
             });
             $(this).parent().parent().find('.form-control').addClass('updateHovewr');

         });
         $('#saveEmailInfoBtn').on('click', function(e) {
             e.preventDefault();
             var pattern = new RegExp(
                 /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i
             );
             if ($('#email').val().trim() == '' || $('#email').val().trim() === null) {
                 Snackbar.show({
                     text: 'Please Enter User Email To Continue',
                     pos: 'bottom-center'
                 });
                 $('#email').focus();
             } else if (!pattern.test($('#email').val())) {
                 Snackbar.show({
                     text: 'Please Enter Valid Email To Continue',
                     pos: 'bottom-center'
                 });
                 $('#email').focus();
             } else {
                 $('#personalEmailInfoCard').css('border-color', '');
                 $('#email').prop('disabled', true).css('cursor', 'not-allowed');
                 $('#email').addClass('cursor-not-allowed');
                 $('#editEmailInfo').show();
                 $('#saveEmailInfoBtn, #cancelEmailInfoBtn').hide();
                 $('#cancelEmailInfoBtn, #saveEmailInfoBtn').addClass('d-none');
                 var formData = new FormData($('#userEmailform')[0]);
                 $.ajax({
                     type: "POST",
                     url: "{{ route('update_userProfile_email') }}",
                     data: formData,
                     processData: false,
                     contentType: false,
                     success: function(response) {
                         if (response.status == 200) {
                             window.location.href = window.location.origin +
                                 "/user-profile"
                         }
                     }
                 });
             }
         });
     </script>
     <script>
         $('#editMobileInfo').on('click', function(e) {
             e.preventDefault();
             console.log("edit mobile function called");
             $(this).parent().parent().find('.updateHovewr').removeClass('updateHovewr');
             $('#mobile').prop('disabled', false).css('cursor', 'text');
             $('#mobile').removeClass('cursor-not-allowed');
             $('#saveMobileInfoBtn, #cancelMobileInfoBtn').show();
             $('#cancelMobileInfoBtn, #saveMobileInfoBtn').removeClass('d-none');
             $(this).hide();
         });
         $('#cancelMobileInfoBtn').on('click', function(e) {
             e.preventDefault();
             var uId = $('#userId').val();
             //  console.log(uId)
             $.ajax({
                 type: "GET",
                 url: "{{ route('fetch_userProfile_id') }}",
                 data: {
                     id: uId
                 },
                 success: function(response) {
                     // console.log(response[0].phone);
                     $('#mobile').val(response[0].phone);
                     $('#mobile').prop('disabled', true).css('cursor', 'not-allowed');
                     $('#mobile').addClass('cursor-not-allowed');
                     $('#personalMobileInfoCard').css('border-color', '');
                     $('#editMobileInfo').show();
                     // console.log($(this).parent().parent().find('.form-control'));
                     $('#saveMobileInfoBtn, #cancelMobileInfoBtn').hide();
                     $('#cancelMobileInfoBtn, #saveMobileInfoBtn').addClass('d-none');
                     $('#editMobileInfo').show();
                     $(this).parent().parent().find('.form-control').addClass('updateHovewr');
                 }
             });
         })

         $('#saveMobileInfoBtn').on('click', function(e) {
             e.preventDefault();

             function isPhoneNumber($input) {
                 return preg_match('/^\d{10}$/', $input);
             }
             if ($('#mobile').val().trim() === '' || $('#mobile').val().trim() === null) {
                 Snackbar.show({
                     text: 'Please Enter User Phone Number To Continue',
                     pos: 'bottom-center'
                 });
                 $('#mobile').focus();
             } else if (!isPhoneNumber($('#mobile').val())) {
                 Snackbar.show({
                     text: 'Please Enter valid Number To Continue',
                     pos: 'bottom-center'
                 });
                 $('#mobile').focus();
             } else {
                 var formData = new FormData($('#')[0]);
                 $('#mobile').prop('disabled', true);
                 $('#mobile').addClass('cursor-not-allowed');
                 $('#cancelMobileInfoBtn, #saveMobileInfoBtn').addClass('d-none');
                 $('#editMobileInfo').show();
                 $.ajax({
                     type: "POST",
                     url: "{{ route('update_userProfile_number') }}",
                     data: formData,
                     processData: false,
                     contentType: false,
                     success: function(response) {
                         if (response.status == 200) {
                             window.location.href = window.location.origin +
                                 "/user-profile"
                         }
                     }
                 });
             }
         });

         function isNumberKey(evt) {
             var charCode = (evt.which) ? evt.which : evt.keyCode;
             var regex = /[0-9]/;
             if (!regex.test(String.fromCharCode(charCode))) {
                 evt.preventDefault();
                 return false;
             }
             return true;
         }
     </script>
     <script>
         $('#editBioDesc').on('click', function(e) {
             e.preventDefault();
             const $form = $('#userBioShortDescform');
             $form.find('input, textarea, select')
                 .prop('disabled', false)
                 .removeClass('cursor-not-allowed');
             $('#cancelBioInfo, #saveBioInfo').removeClass('d-none').show();
             $('#addMoreSocialId').removeClass('cursor-not-allowed');
             $('#addMoreSocialId').addClass('cursor-pointer');
             $(this).hide();
         });
         $('#cancelBioInfo').on('click', function(e) {
             e.preventDefault();
             $('#addMoreSocialId').addClass('cursor-not-allowed');

             const userId = $('#userId').val();
             $.ajax({
                 type: "GET",
                 url: "{{ route('fetch_userBioProfile_id') }}",
                 data: {
                     id: userId
                 },
                 success: function(response) {
                     if (response && response.length > 0) {
                         const bioData = response[0];
                         const $form = $('#userBioShortDescform');
                         $form.find('#short_desc').val(bioData.user_short_desc || '');
                         $form.find('#long_desc').val(bioData.user_long_desc || '');
                         $form.find('#facebook_link').val(bioData.facebook || '');
                         $form.find('#instagram_link').val(bioData.instagram || '');
                         $form.find('#twitter_link').val(bioData.twitter || '');
                         $form.find('#linkedin_link').val(bioData.linkedin || '');
                         $form.find('#youtube_link').val(bioData.youtube || '');
                         $form.find('input, textarea, select')
                             .prop('disabled', true)
                             .addClass('cursor-not-allowed');
                     }
                     $('#cancelBioInfo, #saveBioInfo').addClass('d-none').hide();
                     $('#editBioDesc').show();
                 },
                 error: function(xhr, status, error) {
                     console.error("AJAX Error:", error);
                 }
             });
         });
         $('#saveBioInfo').on('click', function(e) {
             e.preventDefault();
             var isValid = true;
             $('#short_desc, #long_desc').removeClass('is-invalid');
             if ($('#short_desc').val().trim() === '') {
                 $('#short_desc').addClass('is-invalid');
                 isValid = false;
             }
             if ($('#long_desc').val().trim() === '') {
                 $('#long_desc').addClass('is-invalid');
                 isValid = false;
             }
             var socialLinks = ['facebook_link', 'instagram_link', 'twitter_link', 'linkedin_link',
                 'youtube_link'
             ];
             var validationFunctions = [isValidFacebookUrl, isValidInstagramUrl, isValidTwitterUrl,
                 isValidLinkedInUrl, isValidYoutubeUrl
             ];
             for (var i = 0; i < socialLinks.length; i++) {
                 var linkValue = $('#' + socialLinks[i]).val().trim();
                 if (linkValue !== '' && !validationFunctions[i](linkValue)) {
                     $('#' + socialLinks[i]).addClass('is-invalid');
                     $('#' + socialLinks[i]).siblings('.invalid-feedback').text(
                         'Please enter a valid URL');
                     $('#' + socialLinks[i]).siblings('.invalid-feedback').show();
                     isValid = false;
                 } else {
                     $('#' + socialLinks[i]).removeClass('is-invalid');
                 }
             }
             if (isValid) {
                 var formData = new FormData($('#userBioShortDescform')[0]);
                 $('#saveBioInfo').text("");
                 $('#saveBioInfo').attr('disabled', true);
                 $('#saveBioInfo').append(
                     '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                 );

                 $.ajax({
                     type: "POST",
                     url: "{{ route('user_bio_update_post') }}",
                     data: formData,
                     processData: false,
                     contentType: false,
                     success: function(response) {
                         // console.log(response);
                         $('#userBioShortDescform input, #userBioShortDescform textarea').prop(
                             'disabled', true);
                         $('#userBioShortDescform input, #userBioShortDescform textarea').addClass(
                             'cursor-not-allowed');
                         $('#cancelBioInfo, #saveBioInfo').addClass('d-none');
                         $('#editBioDesc').show();
                         new Notify({
                             status: 'success',
                             title: 'Author Bio Updated',
                             text: 'Author Bio Updated Successfully',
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
                     },
                     error: function(xhr, status, error) {
                         Snackbar.show({
                             text: 'An error occurred. Please try again.',
                             pos: 'bottom-center'
                         });
                         $('#saveBioInfo').text("Submit");
                         $('#saveBioInfo').attr('disabled', false);
                     }
                 });
             }


             $('#short_desc').keypress(function(e) {
                 $('#short_desc').removeClass('is-invalid');
             });
             $('#long_desc').keypress(function(e) {
                 $('#long_desc').removeClass('is-invalid');
             });
             $('#facebook_link').keypress(function(e) {
                 $('#facebook_link').removeClass('is-invalid');
             });
             $('#twitter_link').keypress(function(e) {
                 $('#twitter_link').removeClass('is-invalid');
             });
             $('#instagram_link').keypress(function(e) {
                 $('#instagram_link').removeClass('is-invalid');
             });
             $('#linkedin_link').keypress(function(e) {
                 $('#linkedin_link').removeClass('is-invalid');
             });
             $('#youtube_link').keypress(function(e) {
                 $('#youtube_link').removeClass('is-invalid');
             });

             function isValidFacebookUrl(url) {
                 return url === '' || /^(https?:\/\/)?(www\.)?facebook.com\/[a-zA-Z0-9(\.\?)?]/.test(url);
             }

             function isValidInstagramUrl(url) {
                 return url === '' || /^(https?:\/\/)?(www\.)?instagram.com\/[a-zA-Z0-9_]+\/?$/.test(url);
             }

             function isValidTwitterUrl(url) {
                 return url === '' || /^(https?:\/\/)?(www\.)?twitter.com\/[a-zA-Z0-9_]+\/?$/.test(url);
             }

             function isValidLinkedInUrl(url) {
                 return url === '' || /^(https?:\/\/)?(www\.)?linkedin.com\/(in|company)\/[a-zA-Z0-9\-]+\/?$/.test(
                     url);
             }

             function isValidYoutubeUrl(url) {
                 return url === '' || /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/.test(url);
             }
         });
     </script>
     <script>
         $(document).ready(function() {
             $(".answer").hide(); // Hide all answers initially
             $(".answer").first().show(); // Show the first answer by default

             $(".question").click(function() {
                 $(".answer").not($(this).next()).slideUp(300); // Close other answers smoothly
                 $(this).next(".answer").slideToggle(300); // Toggle the clicked answer
             });
         });
     </script>
     <script>
         $(document).ready(function() {
             $(document).on("click", "#addMoreSocialId", function() {
                 if (!$(this).hasClass("cursor-not-allowed")) {
                     let clonedRow = $(".Professional-social-input .custom-form-group").last().clone();

                     // Reset input values and enable fields
                     clonedRow.find("input").val("").prop("disabled", false);
                     clonedRow.find("select").prop("disabled", false);

                     // Change the previous "Add More" button to "Remove"
                     $(this).removeClass("cursor-not-allowed").html(
                         '<i class="fa fa-trash me-3"></i> Remove').attr("id", "removeSocialId");

                     // Append new row
                     $(".Professional-social-input").append(clonedRow);
                 }
             });

             $(document).on("click", "#removeSocialId", function() {
                 $(this).closest(".custom-form-group").remove();
             });
         });
     </script>









     <script>
         //  document.addEventListener("DOMContentLoaded", function() {
         //      const container = document.querySelector(".ticket-type-options");
         //      const options = container.querySelectorAll(".ticket-type");

         //      options.forEach(option => {
         //          option.addEventListener("click", function() {
         //              // Disable functionality if radio-disable class is present
         //              if (container.classList.contains("radio-disable")) {
         //                  return;
         //              }

         //              // Remove active class from all options
         //              options.forEach(opt => opt.classList.remove("active"));

         //              // Add active class to the clicked option
         //              this.classList.add("active");
         //          });
         //      });
         //  });
         $(document).ready(function() {
             const $container = $(".ticket-type-options");
             const $options = $container.find(".ticket-type");

             $options.on("click", function() {
                 if ($container.hasClass("radio-disable")) {
                     return;
                 }
                 $options.removeClass("active");
                 $(this).addClass("active");
                 //  const selectedGender = $.trim($(this).text());
                 const selectedGender = $(this).data("gender");
                 //  console.log(selectedGender);
                 //  console.log($container.find('#gender'));
                 $container.parent().find("#gender").val(selectedGender);
             });
         });
     </script>
     <script>
         document.addEventListener("DOMContentLoaded", function() {
             const container = document.querySelector(".ticket-type-options2");
             const options = container.querySelectorAll(".ticket-type-options2 .ticket-type");

             options.forEach(option => {
                 option.addEventListener("click", function() {
                     // Disable functionality if radio-disable class is present
                     if (container.classList.contains("radio-disable")) {
                         return;
                     }

                     // Remove active class from all options
                     options.forEach(opt => opt.classList.remove("active"));

                     // Add active class to the clicked option
                     this.classList.add("active");
                 });
             });
         });
     </script>
     <script>
         document.addEventListener("DOMContentLoaded", function() {
             const container = document.querySelector(".ticket-type-options3");
             const options = container.querySelectorAll(".ticket-type-options3 .ticket-type");

             options.forEach(option => {
                 option.addEventListener("click", function() {
                     // Disable functionality if radio-disable class is present
                     if (container.classList.contains("radio-disable")) {
                         return;
                     }

                     // Remove active class from all options
                     options.forEach(opt => opt.classList.remove("active"));

                     // Add active class to the clicked option
                     this.classList.add("active");
                 });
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
             $('.upload').on('change', function() {
                 var file = this.files[0];
                 var formText = $('.form-text');

                 if (file && file.size < 4 * 1024 * 1024) {
                     formText.css('color', ''); // Reset color to default
                     $('.profile-img i').remove();

                     if ($('.profile-img img').length === 0) {
                         $('.profile-img').append(
                             '<img id="preview" style="max-height: 100px; border-radius: 6px;">');
                     }

                     var reader = new FileReader();
                     reader.onload = function(e) {
                         $('#preview').attr('src', e.target.result);
                         $('.upload-remove').show();
                     };
                     reader.readAsDataURL(file);
                 } else {
                     formText.css('color', 'red'); // Highlight error in red
                     $(this).val(''); // Clear the invalid input
                     $('.upload-remove').hide();
                 }
             });

             $('.upload-remove').on('click', function(e) {
                 e.preventDefault();

                 $('#preview').fadeOut(200, function() {
                     $(this).remove();
                     $('.profile-img').append('<i class="fa fa-file-image"></i>');
                 });

                 $('.upload').val('');
                 $('.upload-remove').hide();
                 $('.form-text').css('color', ''); // Reset form text color on remove
             });
         });
     </script>
     <script>
         $(document).ready(function() {
             $('.upload').on('change', function() {
                 var file = this.files[0];
                 var formText = $('.form-text');

                 if (file && file.size < 4 * 1024 * 1024) {
                     formText.css('color', ''); // Reset color to default
                     $('.profile-img i').remove();

                     if ($('.profile-img img').length === 0) {
                         $('.profile-img').append(
                             '<img id="preview" style="max-height: 100px; border-radius: 6px;">');
                     }

                     var reader = new FileReader();
                     reader.onload = function(e) {
                         $('#preview').attr('src', e.target.result);
                         $('.upload-remove').show();
                     };
                     reader.readAsDataURL(file);
                 } else {
                     formText.css('color', 'red'); // Highlight error in red
                     $(this).val(''); // Clear the invalid input
                     $('.upload-remove').hide();
                 }
             });

             $('.upload-remove').on('click', function(e) {
                 e.preventDefault();

                 $('#preview').fadeOut(200, function() {
                     $(this).remove();
                     $('.profile-img').append('<i class="fa fa-file-image"></i>');
                 });

                 $('.upload').val('');
                 $('.upload-remove').hide();
                 $('.form-text').css('color', ''); // Reset form text color on remove
             });
         });
     </script>
     {{-- <script>
         const imageUpload = document.getElementById('imageUploadGallery');
         const maxImages = 4;
         const galleryImages = [
             document.querySelector('.GImage1'),
             document.querySelector('.GImage2'),
             document.querySelector('.GImage3'),
             document.querySelector('.GImage4')
         ];

         let uploadedImages = []; // to store uploaded image files

         imageUpload.addEventListener('change', (event) => {
             const files = Array.from(event.target.files);

             // Add new files but don't exceed maxImages
             files.forEach(file => {
                 if (uploadedImages.length < maxImages) {
                     uploadedImages.push(file);
                 }
             });

             updateGallery();
             // Clear input value so user can select the same file again if needed
             imageUpload.value = '';
         });

         function updateGallery() {
             // Clear gallery first
             galleryImages.forEach(g => g.innerHTML = '');

             uploadedImages.forEach((file, index) => {
                 const reader = new FileReader();

                 reader.onload = function(e) {
                     galleryImages[index].innerHTML = `
                        <div class="image-container">
                            <button class="remove-btn" onclick="removeImage(${index})"><i class="fa fa-trash"></i></button>
                            <img src="${e.target.result}" style="width:100%; height:200px; object-fit:cover; border:1px solid #ccc; border-radius:8px;">
                            <input type="text" class="form-control mt-2" placeholder="Enter description">
                        </div>
                    `;
                 };

                 reader.readAsDataURL(file);
             });
         }

         function removeImage(index) {
             uploadedImages.splice(index, 1); // Remove selected image
             updateGallery(); // Refresh the gallery
         }
     </script> --}}
     <script>
         const maxImages = 4;
         const defaultImage = "{{ asset('assets-frontend/img/image-not-found.png') }}";

         const imageInput = document.getElementById('imageUploadGallery');
         var formText = $('.form-text');
         imageInput.addEventListener('change', function(e) {
             const file = e.target.files[0];
             if (!file) return;

             const reader = new FileReader();
             reader.onload = function(event) {
                 const galleryItems = document.querySelectorAll('.gallery-image');
                 let updated = false;

                 for (const container of galleryItems) {
                     const img = container.querySelector('img.uploaded-img');
                     const btn = container.querySelector('.delete-img');

                     if (img.src.includes('image-not-found')) {
                         img.src = event.target.result;
                         btn.style.display = 'block';

                         // Dynamically bind remove event
                         btn.onclick = function() {
                             img.src = defaultImage;
                             btn.style.display = 'none';
                             container.querySelector('input[type="text"]').value = '';
                         };

                         updated = true;
                         break; // Exit loop after one replacement
                     }
                 }

                 if (!updated) {
                     // alert('Maximum 4 images can be uploaded.');
                     formText.innerHTML = 'Maximum 4 image can be upload';
                     formText.css('color', 'red');

                 }

                 // Reset the input so the same file can be uploaded again if needed
                 imageInput.value = '';
             };

             reader.readAsDataURL(file);
         });
     </script>
     <script>
         const maxImages = 4;
         const defaultImage = "{{ asset('assets-frontend/img/image-not-found.png') }}";

         const imageInput = document.getElementById('imageUploadGalleryBusiness');
         var formText = $('.form-text');
         imageInput.addEventListener('change', function(e) {
             const file = e.target.files[0];
             if (!file) return;

             const reader = new FileReader();
             reader.onload = function(event) {
                 const galleryItems = document.querySelectorAll('.gallery-image-business');
                 let updated = false;

                 for (const container of galleryItems) {
                     const img = container.querySelector('img.uploaded-img-business');
                     const btn = container.querySelector('.delete-img-business');

                     if (img.src.includes('image-not-found')) {
                         img.src = event.target.result;
                         btn.style.display = 'block';

                         // Dynamically bind remove event
                         btn.onclick = function() {
                             img.src = defaultImage;
                             btn.style.display = 'none';
                             container.querySelector('input[type="text"]').value = '';
                         };

                         updated = true;
                         break; // Exit loop after one replacement
                     }
                 }

                 if (!updated) {
                     // alert('Maximum 4 images can be uploaded.');
                     formText.innerHTML = 'Maximum 4 image can be upload';
                     formText.css('color', 'red');

                 }

                 // Reset the input so the same file can be uploaded again if needed
                 imageInput.value = '';
             };

             reader.readAsDataURL(file);
         });
     </script>



     <script>
         const dropdown = document.getElementById('socialDropdown');
         const select = dropdown.querySelector('.dropdown-select');
         const options = dropdown.querySelector('.dropdown-options');

         select.addEventListener('click', () => {
             if (select.classList.contains('disabled')) {
                 // If it has 'disabled', do nothing
                 return;
             }
             options.style.display = options.style.display === 'block' ? 'none' : 'block';
         });

         options.querySelectorAll('div').forEach(option => {
             option.addEventListener('click', () => {
                 if (select.classList.contains('disabled')) {
                     return;
                 }
                 select.innerHTML = option.innerHTML;
                 options.style.display = 'none';
             });
         });

         // Close dropdown if clicked outside
         window.addEventListener('click', function(e) {
             if (!dropdown.contains(e.target)) {
                 options.style.display = 'none';
             }
         });
     </script>

     {{-- bio-data jquery end --}}
     <script>
         (function($) {
             var CheckboxDropdown = function(el) {
                 var _this = this;
                 this.isOpen = false;
                 this.$el = $(el);
                 this.$label = this.$el.find(".dropdown-label");
                 this.$inputs = this.$el.find('[type="checkbox"]');
                 this.$openForAll = this.$el.find('#open-for-all');

                 this.onCheckBox();

                 this.$label.on("click", function(e) {
                     e.preventDefault();
                     _this.toggleOpen();
                 });

                 this.$inputs.on("change", function(e) {
                     _this.onCheckBox(e.target);
                 });
             };

             CheckboxDropdown.prototype.onCheckBox = function(changedInput) {
                 const checked = this.$el.find(":checked");
                 const totalInputs = this.$inputs.length;
                 const openForAll = this.$openForAll[0];

                 // if "Open for all" was changed
                 if (changedInput === openForAll) {
                     const isChecked = $(openForAll).is(':checked');
                     this.$inputs.not('#open-for-all').prop('checked', isChecked);
                 } else {
                     // update "Open for all" based on others
                     const otherChecked = this.$inputs.not('#open-for-all').filter(':checked').length;
                     if (otherChecked === this.$inputs.not('#open-for-all').length) {
                         this.$openForAll.prop('checked', true);
                     } else {
                         this.$openForAll.prop('checked', false);
                     }
                 }

                 this.updateLabel();
             };

             CheckboxDropdown.prototype.updateLabel = function() {
                 const checked = this.$el.find('[type="checkbox"]:checked');

                 if (checked.length === 0) {
                     this.$label.text("Select Options");
                 } else if (checked.length === 1) {
                     this.$label.text(checked.parent("label").text().trim());
                 } else if (checked.length === this.$inputs.length) {
                     this.$label.text("All Selected");
                 } else {
                     this.$label.text(checked.length + " Selected");
                 }
             };

             CheckboxDropdown.prototype.toggleOpen = function() {
                 var _this = this;

                 if (!this.isOpen) {
                     this.isOpen = true;
                     this.$el.addClass("on");
                     $(document).on("click.dropdown", function(e) {
                         if (!$(e.target).closest("[data-control='checkbox-dropdown']").length) {
                             _this.toggleOpen();
                         }
                     });
                 } else {
                     this.isOpen = false;
                     this.$el.removeClass("on");
                     $(document).off("click.dropdown");
                 }
             };

             $(function() {
                 $('[data-control="checkbox-dropdown"]').each(function() {
                     new CheckboxDropdown(this);
                 });
             });
             $(function() {
                 const $openForAll = $('#open-for-all');
                 if ($openForAll.length && $openForAll.is(':checked')) {
                     $openForAll.trigger('change');
                 }
             });
         })(jQuery);
     </script>
     <script>
         const container = document.querySelector('.pill-container');
         const input = document.getElementById('pill-input');

         function createPill(text) {
             const pill = document.createElement('span');
             pill.className = 'pill';
             pill.innerHTML = `${text} <button class="p-0" onclick="this.parentElement.remove()">×</button>`;
             container.insertBefore(pill, input);
         }

         input.addEventListener('keydown', (e) => {
             if (e.key === 'Enter' && input.value.trim() !== '') {
                 e.preventDefault();
                 createPill(input.value.trim());
                 input.value = '';
             }
         });
         input.onblur = function() {
             container.classList.remove("border-1p-mainColor");

         };

         function activeInput() {
             // alert("success");
             container.classList.add("border-1p-mainColor");
         }

         function activeInput2() {
             // alert("success");
             container.classList.add("border-1p-mainColor");
         }
     </script>
 @endsection
