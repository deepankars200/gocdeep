@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        @media (max-width: 400px) {
            .container {
                display: block;
                /* flex-direction: row;
                                                                                justify-content: space-between; */
            }

            .sideCard {
                margin-top: 25px;
            }
        }

        .cardone {
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            /* height: 380px; */

        }

        .cardheaderone {
            background-color: #f0f0f0;
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }

        .cardbodyone {
            padding: 20px;
            line-height: 2;

        }

        .cardbodyone p {
            margin-bottom: 10px;
        }





        .rowone {
            display: flex;
            flex-direction: column;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 0 20px 20px 20px;
        }

        .rowtwo {
            flex: 1 1 40%;
            /* max-width: 40%; */
            box-sizing: border-box;
        }

        .cardone {
            /* border: 2px solid #ccc; */
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            /* padding: 20px; */
            margin-bottom: 30px;
            background: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            font-family: Arial, sans-serif;

        }

        .cardone:hover {
            transform: translateY(-10px);
            box-shadow: 10px 12px 24px rgba(0, 0, 0, 0.3);
        }

        .cardheaderone {
            background-color: white;
            color: black;
            padding-top: 20px;
            border-bottom: 1px solid #00796b;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to bottom, lightblue, white);
            border-top-right-radius: 5px;
            border-top-left-radius: 5px;

        }

        .card-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            text-transform: capitalize;
            letter-spacing: 1.2px;
        }

        .cardbodyone {
            padding: 20px;
            line-height: 1.5;
            text-align: justify;
        }

        /* .cardbodyone ul {
                                                        padding-left: 20px;
                                                    } */

        .cardbodyone ul li {
            margin-bottom: 15px;
            color: #333;
            font-size: 1rem;
            display: flex;
            align-items: center;
            list-style: none;
            position: relative;
            padding-left: 30px;
            list-style-type: circle;
        }

        .cardbodyone ul li::before {
            content: "●";
            font-size: 1.5rem;
            color: black;
            position: absolute;
            left: 0;
            background-color: white;
            line-height: 0.9rem;

        }


        @media (max-width: 768px) {
            .rowtwo {
                flex: 1 1 100%;
                max-width: 100%;
                padding: 0;
                margin: 0;
            }

            .cardone {
                width: 100%;
                /* margin: 0 auto 20px; */
                box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.15);
                /* padding-left: 0; */
                /* margin-left: 0; */
            }

            .cardone:hover {

                transform: none;
                box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.20);
            }

            .cardheaderone {
                /* padding: 0; */
                height: auto;
            }

            .card-title {
                font-size: 1rem;
                /* padding: 3px; */
            }

            .cardbodyone {
                padding: 15px;
            }


            .cardbodyone ul li {
                font-size: 0.8rem;
                margin-bottom: 8px;

            }
        }

        @media (max-width: 300px) {
            .rowone {
                flex-direction: column;
                gap: 10px;
                margin: 10px;
            }

            .rowtwo {
                flex: 1 1 100%;
                max-width: 100%;
                padding: 0;
                margin: 0;
            }

            .cardone {
                margin-bottom: 20px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .cardheaderone {
                padding-top: 15px;
            }

            .card-title {
                font-size: 0.9rem;
                letter-spacing: 1px;
                /* padding: 2px; */
            }

            .cardbodyone {
                padding: 10px;
            }

            .cardbodyone ul li {
                margin-bottom: 1px;
                font-size: 0.7rem;
                padding-left: 1px;
            }

            .cardbodyone ul li::before {
                font-size: 1rem;
            }
        }
    </style>
    <div class="page-header bg-img-hero" data-image-src="{{ asset('assets-frontend/img/header_banner_2.png') }}"
        style="background-position: center; background-size: cover;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <h1 class="text-center mb-3 text-white fw-bold"> <span class="text-primary underline position-relative">
                            Join Us </span> in building the most comprehensive ecosystem around Autism. </h1>
                    <p class="fs-17 text-white">Here pride is mutual. Join a network where your achievements are celebrated,
                        and
                        you inspire others with your journey. Together, we uplift each other, share stories, and create
                        a supportive environment where everyone's success is valued. Looking forward to neurodiverse
                        individuals, parents, caregivers and professionals to join as we take this journey ahead.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <br><br>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-column flex-md-row">

            <!-- <a href="#" class="see-more"></a> -->
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-7">
                        <form action="#" method="POST" id="UserForm">
                            @csrf

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body ">
                                            <div class="cardheaderone"
                                                style="height: 50%; justify-content:start; padding-top:10px;">
                                                <h4 class="fw-semibold text-capitalize card-title"
                                                    style="font-size: 0.9rem;">
                                                    Join the Community
                                                </h4>
                                            </div>

                                            <div class="form-group mt-3 mb-3">

                                                <label class="form-label">Full Name <span
                                                        class="text-danger">*</span></label>
                                                {{-- <div class="snow-editor" id="blog_name" style="height: 100px;"> --}}
                                                {{-- </div> --}}
                                                <input type="text" class="form-control text-capitalize"
                                                    id="current_full_name" value="" name="full_name"
                                                    placeholder="Enter Full Name">
                                            </div>
                                            <div class="mb-3" hidden>
                                                <label for="basic-url" class="form-label">User Slug <span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text" id="slug"></span>
                                                    <input type="text" class="form-control text-lowercase" id="user_slug"
                                                        name="user_slug" aria-describedby="basic-addon3">
                                                </div>
                                            </div>
                                            {{-- Email start --}}
                                            <div class="form-group mb-3 mt-3">
                                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                                {{-- <div class="snow-editor" id="blog_name" style="height: 100px;"> --}}
                                                {{-- </div> --}}
                                                <input type="text" class="form-control" id="emailInput" value=""
                                                    name="emailinput" placeholder="Enter Your Email">
                                            </div>
                                            {{-- Email end --}}
                                            {{-- contact number start --}}
                                            <label class="form-label">Mobile Number <span
                                                    class="text-danger">*</span></label>
                                            <div class="mb-3">
                                                <div class="d-flex mt-2">
                                                    <div class="row ">
                                                        <div class="form-group col-md-3">
                                                            <label class="form-label"> Code </label>
                                                            <input type="text" class="form-control" id="mobileCode"
                                                                value="+91" onkeypress="return isNumberKey(event)" name="mobileCode" placeholder="Code"
                                                                oninput="updateCountryCode()">
                                                        </div>
                                                        <div class="form-group col-md-9">
                                                            <label class="form-label">Number </label>
                                                            <input type="text" class="form-control"
                                                                onkeypress="return isNumberKey(event)" id="mobileNumber"
                                                                value="" name="mobileNumber"
                                                                placeholder="Enter Your Number">
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <span class="float-end text-info fs-10 mt-1 c-pointer"
                                                    onclick="updateNumber(event)">Add More</span> --}}
                                                {{-- Same as Whatapp Number<input type="checkbox" class="float-end text-info fs-10 mt-1 c-pointer" onclick="updateNumber(event)"> --}}



                                            </div>
                                            {{-- contact number end --}}
                                            {{-- whatapp number start --}}
                                            <div class="mb-3">
                                                <label class="form-label">Whatsapp Number <span
                                                        class="text-danger">*</span></label>
                                                <label class="mx-2 text-info c-pointer">
                                                    <input type="checkbox" id="updateNumber"><span class="mx-1">Same
                                                        as
                                                        Above</span>
                                                </label>
                                                <div class="d-flex mt-2">
                                                    <div class="row">
                                                        <div class="form-group col-md-3">
                                                            <label class="form-label">Code </label>
                                                            <input type="text" class="form-control" id="wpCode"
                                                                value="+91" onkeypress="return isNumberKey(event)" name="wpCode" placeholder="Code"
                                                                oninput="updateWpCountryCode()">
                                                        </div>
                                                        <div class="form-group col-md-9">
                                                            <label class="form-label">Number </label>
                                                            <input type="text" class="form-control" id="wpNumber"
                                                                value="" onkeypress="return isNumberKey(event)"
                                                                name="wpNumber" placeholder="Enter Your Number">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- whatapp number end --}}
                                            {{-- location start --}}
                                            <div class="row mb-3">
                                                <div class="form-group col-md-6 mt-3">
                                                    <label for="country" class="form-label">Country <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select" id="country" name="country"
                                                        data-choices data-choices-search-true
                                                        onchange="checkPinCodeValidation(this.value)">
                                                        <option value="100" selected>India</option>
                                                        <?php $country = get_country(); ?>
                                                        @foreach ($country as $c)
                                                            <option value="{{ $c->loc_id }}">{{ $c->loc_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6 mt-3">
                                                    <label for="pincode" class="form-label">Pin code <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" maxlength="6" onkeypress="validate_mo(event)"
                                                        onpaste="return validate_mo(event)" name="pincode"
                                                        class="form-control" id="pincode" placeholder="Enter Postcode">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="form-group col-md-6 mt-3">
                                                    <label for="state" class="form-label size">State <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="state" class="form-control"
                                                        id="state" placeholder="Enter City">
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6 mt-3">
                                                    <label for="city" class="form-label">City/Town <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="city" class="form-control"
                                                        id="city" placeholder="Enter City">
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- location end --}}
                                            {{-- what describe you best option start --}}


                                            <div class="cardheaderone"
                                                style="height: 50%; justify-content:start; padding-top:10px;">
                                                <h4 class="fw-semibold  text-capitalize card-title"
                                                    style="font-size: 0.9rem;">
                                                    Choose What Describe You Best:
                                                </h4>
                                            </div>
                                            <div class="row mb-3">

                                                {{-- <label class="form-check-label">Choose What Describe You Best: <span
                                                        class="text-danger">*</span></label> --}}
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="flexCheckDefaultAustIndi">
                                                        <label class="form-check-label" for="flexCheckDefaultAustIndi">
                                                            I am a Autistic/ Neurodiverse Individual
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="flexCheckDefaultParent">
                                                        <label class="form-check-label" for="flexCheckDefaultParent">
                                                            I am a Parent/Caregiver </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="flexCheckDefaultProfessional">
                                                        <label class="form-check-label"
                                                            for="flexCheckDefaultProfessional"> Professional (e.g.,
                                                            Medical, Therapist, Educator etc) </label>
                                                    </div>
                                                    <div id="ProfessionalBox" class="d-none">
                                                        <div class="form-group form-check text-start mt-3">
                                                            <label for="profession" class="form-label">Choose Your
                                                                Profession: <span class="text-danger">*</span></label>
                                                            <select class="form-control dropdown" id="profession"
                                                                name="profession">
                                                                <option value="no" selected>--Select--</option>
                                                                <option value="therapist">Therapist </option>
                                                                <option value="educator">Educator</option>
                                                                <option value="medical professional">Medical
                                                                    Professional
                                                                </option>
                                                                <option value="Other" id="otherSelect">Other</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-check text-start mt-4 d-none"
                                                            id="otherProfSelect">
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="ProfOther" name="ProfOther"
                                                                placeholder="If other selected as Profession">
                                                        </div>

                                                        <div class="form-group form-check text-start mt-4">
                                                            <label class="form-label">Specialization/Area of Expertise:
                                                                <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="ProfAreaExpert" name="ProfAreaExpert"
                                                                placeholder="Enter Specialization or Area of Expertise">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="flexCheckDefaultBussiness">
                                                        <label class="form-check-label"
                                                            for="flexCheckDefaultBussiness">Business/ NGO / Advocacy
                                                        </label>
                                                    </div>
                                                    <div id="BusinessBox" class="d-none">
                                                        <div class="form-group form-check text-start mt-3">
                                                            <label class="form-label">Business Name <span
                                                                    class="text-danger">*</span></label>
                                                            {{-- <div class="snow-editor" id="blog_name" style="height: 100px;"> --}}
                                                            {{-- </div> --}}
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="business_name" name="business_name"
                                                                placeholder="Enter Business Name">
                                                        </div>
                                                        <div class="form-group form-check text-start mt-3">
                                                            <label for="bussinessNgo" class="form-label">Type of
                                                                Business:
                                                                <span class="text-danger">*</span></label>
                                                            <select class="form-control dropdown" id="bussinessNgo"
                                                                name="bussinessNgo">
                                                                <option value="no" selected>--Select--</option>
                                                                <option value="Therapy Center">Therapy Center </option>
                                                                <option value="Educational Institution">Educational
                                                                    Institution</option>
                                                                <option value="Product Supplier">Product Supplier
                                                                    (e.g.,
                                                                    toys, sensory aids)</option>
                                                                <option value="Service Provider">Service Provider
                                                                    (e.g.,
                                                                    transportation, special needs planning)</option>
                                                                <option value="Other" id="otherSelectType">Other
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="form-check text-start mt-3 d-none"
                                                            id="otherBusSelect">
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="BusOther" name="BusOther"
                                                                placeholder="If other selected as Type of Business">
                                                        </div>
                                                        <div class="form-group form-check text-start mt-3">
                                                            <label class="form-label">Services/Products Offered: <span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="serviceOff" value="" name="serviceOff"
                                                                placeholder="Enter Services/Products Offered">
                                                        </div>
                                                        <div class="form-group  form-check text-start mt-3">
                                                            <label class="form-label">Business Website:</label>
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="busWebsiteUrl" name="busWebsiteUrl"
                                                                placeholder="Enter Business Website Url">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="flexCheckDefaultOther">
                                                        <label class="form-check-label" for="flexCheckDefaultOther">
                                                            Others </label>
                                                    </div>

                                                    <div id="otherOption" class="d-none">
                                                        <div class="form-check text-start mt-2">
                                                            <input type="text" class="form-control text-capitalize"
                                                                id="otherMainOption" value=""
                                                                name="otherMainOption"
                                                                placeholder="Enter data if Other is selected">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div hidden>
                                                    <input type="text" name="describe_best_value" id="describe_best">
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <div class="cardheaderone"
                                                        style="height: 50%; justify-content:start; padding-top:10px;">
                                                        <h4 class="fw-semibold text-capitalize card-title"
                                                            style="font-size: 0.9rem;">
                                                            interested to help develop GodsOwnChild?
                                                        </h4>
                                                    </div>
                                                    {{-- <label class="form-check-label" style="font-weight: 900;">Are you
                                                        interested to help develop GodsOwnChild?
                                                         </label> --}}
                                                    <div class="form-check text-start mt-2">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="checkJoinAdv">
                                                        <label class="form-check-label" for="checkJoinAdv">
                                                            Want to join the GoC advisory panel
                                                            <span data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                data-bs-placement="top" title=""
                                                                data-bs-original-title="We will reach out to you to gather your views and advice regarding our product, service, and feature offerings, on a pro-bono basis.">
                                                                <i class="fa-solid fa-question-circle "></i></span></label>
                                                    </div>
                                                    <input type="text" value="" name="checkJoinAdvInput"
                                                        id="checkJoinAdvInput" hidden>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start ">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="checkContribute">
                                                        <label class="form-check-label" for="checkContribute">
                                                            Want to contribute articles and write-ups
                                                            <span data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                data-bs-placement="right" title=""
                                                                data-bs-original-title="We will publish your articles on our site under your name, provided they meet our guidelines. This will be on a pro-bono basis."><i
                                                                    class="fa-solid fa-question-circle "></i></span></label>
                                                    </div>
                                                    <input type="text" value="" name="checkContributeInput"
                                                        id="checkContributeInput" hidden>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <div class="form-check text-start ">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="checkHowElseSupport">
                                                        <label class="form-check-label" for="checkContribute">
                                                            Want to know how else I could support <span
                                                                data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                data-bs-placement="right" title=""
                                                                data-bs-original-title="Thank You For Your Interest. We Will Get In Touch Personally To Discuss Options."><i
                                                                    class="fa-solid fa-question-circle "></i></span></label>
                                                    </div>
                                                    <input type="text" value="" name="checkHowElseSupportInput"
                                                        id="checkHowElseSupportInput" hidden>
                                                </div>

                                                <div class="col-md-12 mt-3">
                                                    <div class="cardheaderone"
                                                        style="height: 50%; justify-content:start; padding-top:10px;">
                                                        <h4 class="fw-semibold text-capitalize card-title"
                                                            style="font-size: 0.9rem;">
                                                            Data Privacy Agreement:
                                                        </h4>
                                                    </div>

                                                    {{-- <label class="form-check-label" style="font-weight: 900;">Data Privacy
                                                        Agreement: <span class="text-danger">*</span> </label> --}}
                                                    <div class="form-check text-start mt-2">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="dataPrivacy">
                                                        <label class="form-check-label" for="dataPrivacy">
                                                            I consent to the collection and use of my data in
                                                            accordance
                                                            with the privacy policy. </label>

                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row text-center">
                                                <div class="mt-4 mb-4">
                                                    <a class="btn me-3 btn-outline-danger waves-effect waves-light"
                                                        href="{{ route('user_From') }}">Clear</a>
                                                    <button type="button" class="btn btn-primary w-lg me-3"
                                                        id="user_submit">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- what describe you best option end  --}}
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                    {{-- side banner start --}}
                    <div class="sideCard col-md-5 mb-2 mb-md-0">
                        <div class="rowone" style="padding-top: 0px;">
                            <div class="rowtwo ">
                                <div class="cardone">
                                    <!-- Start Title -->
                                    <div class="cardheaderone">
                                        <h4 class="fw-semibold mb-4 text-capitalize card-title">
                                            Why Register as a Parent or Care-giver?
                                        </h4>
                                    </div>
                                    <!-- /.End Title -->

                                    <div class="cardbodyone">
                                        <ul class="list-checked">
                                            <li>Access a curated collection of articles, guides, and tips</li>
                                            <li>Connect with other parents and support groups</li>
                                            <li>Receive personalized recommendations and expert advice</li>
                                            <li>Participate in exclusive webinars and workshops</li>
                                            <li>Stay connected as we build a comprehensive ecosystem around Autism</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="rowtwo">
                                <div class="cardone">
                                    <div class="cardheaderone">
                                        <h4 class="fw-semibold mb-4 text-capitalize card-title">
                                            Why Register as a Professional or Org.?
                                        </h4>
                                    </div>
                                    <!-- /.End Title -->

                                    <div class="cardbodyone">
                                        <ul class="list-checked">
                                            <li>Access a curated collection of articles, guides, and tips</li>
                                            <li>Connect with other parents and support groups</li>
                                            <li>Receive personalized recommendations and expert advice</li>
                                            <li>Participate in exclusive webinars and workshops</li>
                                            <li>Stay connected as we build a comprehensive ecosystem around Autism</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('frontend.include.footer2')
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
        function emailcheck() {
            var email = $('#emailInput').val();
            var isValid = false;

            $.ajax({
                url: '/check-email-form',
                type: 'GET',
                data: {
                    email: email
                },
                async: false,
                success: function(response) {
                    isValid = response.isValid;
                    console.log(isValid);
                },
                error: function(xhr, status, error) {
                    console.error('Error occurred while checking email:', error);
                }
            });

            return isValid;
        }
    </script>
    <script>
        // contactForm
        $(document).ready(function() {
            $('#user_submit').click(function(e) {
                // console.log($('#mobileCode').val());
                // console.log($('#state').val());
                // console.log($('#profession').val());
                // console.log($('#bussinessNgo').val());
                if ($('#flexCheckDefaultAustIndi').is(':checked')) {
                    $('#describe_best').val('Austism / Neurodiverse Indivisual')
                }
                if ($('#flexCheckDefaultParent').is(':checked')) {
                    $('#describe_best').val('Parent')
                } else if ($('#flexCheckDefaultProfessional').is(':checked')) {
                    $('#describe_best').val('Professional')
                } else if ($('#flexCheckDefaultBussiness').is(':checked')) {
                    $('#describe_best').val('Business')
                } else if ($('#flexCheckDefaultOther').is(':checked')) {
                    let describeValue = $('#otherMainOption').val();
                    $('#describe_best').val(describeValue);
                }
                if ($('#checkJoinAdv').is(':checked')) {
                    $('#checkJoinAdvInput').val('Yes')
                } else {
                    $('#checkJoinAdvInput').val('No')
                }
                if ($('#checkContribute').is(':checked')) {
                    $('#checkContributeInput').val('Yes')
                } else {
                    $('#checkContributeInput').val('No')
                }
                if ($('#checkHowElseSupport').is(':checked')) {
                    $('#checkHowElseSupportInput').val('Yes')
                } else {
                    $('#checkHowElseSupportInput').val('No')
                }
                e.preventDefault();
                if ($('#current_full_name').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#current_full_name').focus();
                } else if ($('#emailInput').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Email To Continue',
                        pos: 'bottom-center'
                    });
                    $('#emailInput').focus();
                } else if (emailcheck()) {
                    Snackbar.show({
                        text: 'Email Is Already Exist',
                        pos: 'bottom-center'
                    });
                    $('#emailInput').focus();
                } else if ($('#mobileCode').val() == "+") {
                    Snackbar.show({
                        text: 'Please Enter Mobile Number Code To Continue',
                        pos: 'bottom-center'
                    });
                    $('#mobileCode').focus();
                } else if ($('#mobileNumber').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Mobile Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#mobileNumber').focus();
                } else if ($('#mobileNumber').val().trim().length != 10) {
                    Snackbar.show({
                        text: 'Mobile numbers need to be 10 digits long',
                        pos: 'bottom-center'
                    });
                    $('#mobileNumber').focus();
                } else if ($('#wpCode').val() == "+") {
                    Snackbar.show({
                        text: 'Please Enter Mobile Number Code To Continue',
                        pos: 'bottom-center'
                    });
                    $('#wpCode').focus();
                } else if ($('#wpNumber').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter Mobile Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#wpNumber').focus();
                } else if ($('#wpNumber').val().trim().length != 10) {
                    Snackbar.show({
                        text: 'Mobile numbers need to be 10 digits long',
                        pos: 'bottom-center'
                    });
                    $('#wpNumber').focus();
                } else if ($('#pincode').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter the pincode ',
                        pos: 'bottom-center'
                    });
                    $('#pincode').focus();
                } else if ($('#city').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter the City/Town To Continue',
                        pos: 'bottom-center'
                    });
                    $('#city').focus();
                } else if ($('#state').val() == "") {
                    Snackbar.show({
                        text: 'Please Enter the State To Continue',
                        pos: 'bottom-center'
                    });
                    $('#state').focus();
                } else if (!$('#flexCheckDefaultAustIndi').is(':checked') &&
                    !$('#flexCheckDefaultParent').is(':checked') &&
                    !$('#flexCheckDefaultProfessional').is(':checked') &&
                    !$('#flexCheckDefaultBussiness').is(':checked') &&
                    !$('#flexCheckDefaultOther').is(':checked')) {
                    Snackbar.show({
                        text: 'Please select at least one option From Describe You Best to continue',
                        pos: 'bottom-center'
                    });
                } else if ($('#flexCheckDefaultProfessional').is(':checked') && $('#profession').val() ==
                    "no") {
                    Snackbar.show({
                        text: 'Please select at least one option to continue',
                        pos: 'bottom-center'
                    });
                    $('#profession').focus();
                } else if ($('#flexCheckDefaultProfessional').is(':checked') && $('#profession').val() ==
                    "Other" && $('#ProfOther').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter the Other Text to continue',
                        pos: 'bottom-center'
                    });
                    $('#ProfOther').focus();
                } else if ($('#flexCheckDefaultProfessional').is(':checked') && $('#ProfAreaExpert').val()
                    .trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Specialization/Area of Expertise to continue',
                        pos: 'bottom-center'
                    });
                    $('#ProfAreaExpert').focus();
                } else if ($('#flexCheckDefaultBussiness').is(':checked') && $('#business_name').val()
                    .trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Business Name to continue',
                        pos: 'bottom-center'
                    });
                    $('#business_name').focus();
                } else if ($('#flexCheckDefaultBussiness').is(':checked') && $('#bussinessNgo').val() ==
                    "no") {
                    Snackbar.show({
                        text: 'Please Enter Business Type to continue',
                        pos: 'bottom-center'
                    });
                    $('#bussinessNgo').focus();
                } else if ($('#flexCheckDefaultBussiness').is(':checked') && $('#bussinessNgo').val() ==
                    "Other" && $('#BusOther').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Business Type to continue',
                        pos: 'bottom-center'
                    });
                    $('#bussinessNgo').focus();
                } else if ($('#flexCheckDefaultBussiness').is(':checked') && $('#serviceOff').val()
                    .trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Business Type to continue',
                        pos: 'bottom-center'
                    });
                    $('#bussinessNgo').focus();
                } else if ($('#flexCheckDefaultOther').is(':checked') && $('#otherMainOption').val()
                    .trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Business Type to continue',
                        pos: 'bottom-center'
                    });
                    $('#bussinessNgo').focus();
                } else if (!$('#dataPrivacy').is(':checked')) {
                    Snackbar.show({
                        text: 'Please select the Privacy Condition To Continue',
                        pos: 'bottom-center'
                    });
                    $('#dataPrivacy').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#UserForm')[0]);
                    formData.append('product_status', 'Published');
                    $.ajax({
                        type: "post",
                        url: "{{ route('add_user_form') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 200) {
                                window.location.href = window.location.origin +
                                    "/form-success-page?success=added"
                            }
                        }
                    });
                }
            });
        });
    </script>
    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            var regex = /[0-9]/;
            if (!regex.test(String.fromCharCode(charCode))) {
                evt.preventDefault();
                return false;
            }
            return true;
        }
        $(document).ready(function() {
            // $('#city').select2({
            //     tags: true,
            //     maximumSelectionLength: 1,
            // });
            // state update dropdown
            // $('#country').on('change', function() {
            //     $("#state").html('');
            //     $.ajax({
            //         url: window.location.origin + "/get-states-by-country/" + $('#country').val(),
            //         type: "get",
            //         success: function(result) {
            //             $.each(result, function(key, value) {
            //                 $("#state").append(
            //                     `<option value="${value.loc_id},${value.loc_name}">${value.loc_name}</option>`
            //                 );
            //             });
            //             $("#state").select2();
            //         }
            //     });

            // });
        });
        // city/town update
        // $('#state').on('change', function() {
        //     console.log("function called ");
        //     $("#city").html('');
        //     $.ajax({
        //         url: window.location.origin + "/get-city-by-state/" + $('#state').val(),
        //         type: "get",
        //         success: function(result) {
        //             $.each(result, function(key, value) {
        //                 $("#city").append(
        //                     `<option value="${value.loc_id},${value.loc_name}">${value.loc_name}</option>`
        //                 );
        //             });
        //             $("#city").select2();
        //         }
        //     });

        // });
        $(document).ready(function() {
            $('#updateNumber').on('change', function() {
                if ($(this).is(':checked')) {
                    console.log("active");
                    var countryCodeInput = $('#mobileCode').val();
                    console.log(countryCodeInput);
                    $('#wpCode').val(countryCodeInput);
                    var mobileNumber = $('#mobileNumber').val();
                    $('#wpNumber').val(mobileNumber);
                } else {
                    console.log("inactive");
                    $('#wpCode').val('+91');
                    $('#wpNumber').val('');
                }
            });
        });

        // function updateNumber(event) {
        //     if (event.target.checked) {
        //         console.log("active");
        //         var countryCodeInput = document.getElementById('mobileCode').value;
        //         console.log(countryCodeInput);
        //     } else {
        //         console.log("inactive");
        //     }
        // }

        function updateCountryCode() {
            var countryCodeInput = document.getElementById('mobileCode');
            var countryCodeValue = countryCodeInput.value;
            if (!countryCodeValue.startsWith('+')) {
                countryCodeInput.value = '+' + countryCodeValue.slice(1, 3);
            } else if (countryCodeValue.length > 3) {
                countryCodeInput.value = countryCodeValue.slice(0, 3);
            }
        }

        function updateWpCountryCode() {
            var countryCodeInput = document.getElementById('wpCode');
            var countryCodeValue = countryCodeInput.value;
            if (!countryCodeValue.startsWith('+')) {
                countryCodeInput.value = '+' + countryCodeValue.slice(1, 3);
            } else if (countryCodeValue.length > 3) {
                countryCodeInput.value = countryCodeValue.slice(0, 3);
            }
        }
        $(document).on('keyup', '#current_full_name', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                let filterSlash = text.split("/").join("-").toLowerCase()
                return filterSlash.split(" ").join("-").toLowerCase()
            }
            if ($('#current_full_name').val !== '') {
                $('#current_full_name').val(makeEachLetterOfWordCapitalize($(this).val()));
                console.log("updating");
                // $('#user_slug').val(makeSlug($(this).val()));

                let slug = makeSlug($(this).val());
                $.ajax({
                    url: '/check-name-slug',
                    type: 'GET',
                    data: {
                        slug: slug
                    },
                    success: function(response) {
                        if (response.exists) {
                            slug += '-' + Math.random().toString(36).substring(7);
                        }
                        $('#user_slug').val(slug);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });

        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/user/");
        });
    </script>
    <script>
        $(document).ready(function() {
            // professional start
            $("#flexCheckDefaultProfessional").change(function() {
                if ($(this).is(":checked")) {
                    $("#ProfessionalBox").removeClass("d-none");
                    $("#flexCheckDefaultParent").prop('checked', false);
                    $("#flexCheckDefaultBussiness").prop('checked', false);
                    $("#BusinessBox").addClass("d-none").find("input, select").val("").trigger('change');
                    $("#flexCheckDefaultOther").prop('checked', false);
                    $("#otherOption").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultAustIndi").prop('checked', false);
                } else {
                    $("#ProfessionalBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                }
            });
            $("#profession").change(function() {
                if ($(this).val() === "Other") {
                    $("#otherProfSelect").removeClass("d-none");
                } else {
                    $("#otherProfSelect").addClass("d-none");
                }
            });
            // professional end

            // bussiness/NGO start
            $("#flexCheckDefaultBussiness").change(function() {
                if ($(this).is(":checked")) {
                    $("#BusinessBox").removeClass("d-none");
                    $("#flexCheckDefaultProfessional").prop('checked', false);
                    $("#ProfessionalBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultParent").prop('checked', false);
                    $("#flexCheckDefaultOther").prop('checked', false);
                    $("#flexCheckDefaultAustIndi").prop('checked', false);
                    $("#otherOption").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                } else {
                    $("#BusinessBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                }
            });
            $("#bussinessNgo").change(function() {
                if ($(this).val() === "Other") {
                    $("#otherBusSelect").removeClass("d-none");
                } else {
                    $("#otherBusSelect").addClass("d-none");
                }
            });
            // bussiness/NGO end

            // parent start
            $("#flexCheckDefaultParent").change(function() {
                if ($(this).is(":checked")) {
                    $("#flexCheckDefaultProfessional").prop('checked', false);
                    $("#ProfessionalBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultBussiness").prop('checked', false);
                    $("#BusinessBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultOther").prop('checked', false);
                    $("#otherOption").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultAustIndi").prop('checked', false);
                } else {
                    $("#flexCheckDefaultParent").prop('checked', false);
                }
            });
            // parent end
            // Autistic start
            $("#flexCheckDefaultAustIndi").change(function() {
                if ($(this).is(":checked")) {
                    $("#flexCheckDefaultProfessional").prop('checked', false);
                    $("#ProfessionalBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultBussiness").prop('checked', false);
                    $("#BusinessBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultOther").prop('checked', false);
                    $("#otherOption").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultParent").prop('checked', false);
                } else {
                    $("#flexCheckDefaultAustIndi").prop('checked', false);
                }
            });
            // Autistic end
            // other start
            $("#flexCheckDefaultOther").change(function() {
                if ($(this).is(":checked")) {
                    $("#otherOption").removeClass("d-none");
                    $("#flexCheckDefaultProfessional").prop('checked', false);
                    $("#ProfessionalBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultBussiness").prop('checked', false);

                    $("#flexCheckDefaultBussiness").prop('checked', false);
                    $("#BusinessBox").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                    $("#flexCheckDefaultParent").prop('checked', false);
                    $("#flexCheckDefaultAustIndi").prop('checked', false);
                } else {
                    $("#otherOption").addClass("d-none").find("input, select").val("").trigger(
                        'change');
                }
            });
            // other end
        });
    </script>
    <script>
        // $(document).ready(function() {
        //     $("#state").html('');
        //     $.ajax({
        //         url: window.location.origin + "/get-states-by-country/100",
        //         type: "get",
        //         success: function(result) {
        //             $.each(result, function(key, value) {
        //                 $("#state").append(
        //                     `<option value="${value.loc_id},${value.loc_name}">${value.loc_name}</option>`
        //                 );
        //             });
        //             $("#state").select2();
        //         }
        //     });
        // });
        // $(document).ready(function() {
        //     $("#city").html('');
        //     $.ajax({
        //         url: window.location.origin + "/get-city-by-state/245",
        //         type: "get",
        //         success: function(result) {
        //             $.each(result, function(key, value) {
        //                 $("#city").append(
        //                     `<option value="${value.loc_id},${value.loc_name}">${value.loc_name}</option>`
        //                 );
        //             });
        //             $("#city").select2();
        //         }
        //     });
        // });
    </script>
    <script>
        function validate_mo(evt) {
            var theEvent = evt || window.event;
            var regex = /[0-9]|\./;
            if (theEvent.type === 'paste') {
                key = event.clipboardData.getData('text/plain');
                if ((/[0-9]/.test(key))) {
                    key = key.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, "");
                    evt.target.value = "";
                    evt.target.value = key.slice(0, evt.target.getAttribute('maxLength'));
                } else {
                    evt.target.value = "";
                    evt.preventDefault();
                    Snackbar.show({
                        text: 'Alphabets are not allowed here!',
                        pos: 'bottom-center'
                    });
                }
            } else {
                var key = theEvent.keyCode || theEvent.which;
                key = String.fromCharCode(key);
            }
            if (!regex.test(key)) {
                theEvent.returnValue = false;
                if (theEvent.preventDefault) theEvent.preventDefault();
            }
        }

        function checkPinCodeValidation(country_id) {
            var pinCodeFields = $('#pincode');
            if (country_id == '100') {
                pinCodeFields.removeAttr('maxlength onkeypress onpaste');

                pinCodeFields.attr({
                    'maxlength': '6',
                    'onkeypress': 'validate_mo(event)',
                    'onpaste': 'return validate_mo(event)'
                });
            } else {
                pinCodeFields.removeAttr('maxlength onkeypress onpaste');
            }
        }
    </script>
@endsection
