@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="container-fluid">
        <form action="#" method="POST" id="createEventForm">
            @csrf
            <div class="create-event row mb-5">
                <div class="col-lg-3">
                    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom"
                        aria-labelledby="offcanvasBottomLabel">
                        <div class="offcanvas-body small">
                            <!-- Theme Selection -->
                            <div class="d-flex flex-wrap justify-content-between mb-4">
                                <div class="form-group me-2 flex-grow-1">
                                    <label for="themeNameDropdown" class="required">Theme Name</label>
                                    <select id="themeNameDropdown" name="theme_name" class="form-select mt-2 d-block">
                                        @forelse($themes as $key => $item)
                                            <option value="{{ $item->theme_name }}"
                                                data-color="{{ $item->theme_color_code }}"
                                                data-font="{{ $item->theme_font_option }}"
                                                data-displaytype="{{ $item->theme_display_type }}"
                                                {{ $key === 0 ? 'selected' : '' }}>
                                                {{ $item->theme_name }}
                                            </option>
                                        @empty
                                            <option value="">No themes available</option>
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group me-2 flex-grow-1">
                                    <label for="themeColorDropdown">Theme Color</label>
                                    <div class="color-custom-dropdown">
                                        <select id="themeColorDropdown" name="theme_color_code"
                                            class="form-select mt-2 d-block">
                                            <option value="#FF0000" data-color="#FF0000">Red</option>
                                            <option value="#0000FF" data-color="#0000FF">Blue</option>
                                            <option value="#FFFFFF" data-color="#FFFFFF">White</option>
                                            <option value="#008000" data-color="#008000">Green</option>
                                            <option value="#FFFF00" data-color="#FFFF00">Yellow</option>
                                            <option value="#FFC0CB" data-color="#FFC0CB">Pink</option>
                                            <option value="#FFA500" data-color="#FFA500">Orange</option>
                                        </select>
                                    </div>
                                </div>



                                <div class="form-group me-2 flex-grow-1">
                                    <label for="themeFontDropdown">Theme Font</label>
                                    <select id="themeFontDropdown" class="form-select mt-2 d-block">
                                        <option value="option1" data-font-family="Arial, sans-serif" data-font-size="14px">
                                            Arial, sans-serif, 14px
                                        </option>
                                        <option value="option2" data-font-family="Georgia, serif" data-font-size="15px">
                                            Georgia, serif, 15px
                                        </option>
                                        <option value="option3" data-font-family="Courier New, monospace"
                                            data-font-size="16px">
                                            Courier New, monospace, 16px
                                        </option>
                                        <option value="option4" data-font-family="Times New Roman, serif"
                                            data-font-size="14px">
                                            Times New Roman, serif, 14px
                                        </option>
                                        <option value="option5" data-font-family="Verdana, sans-serif"
                                            data-font-size="18px">
                                            Verdana, sans-serif, 18px
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group flex-grow-1">
                                    <label for="themeDisplayType">Display Type</label>
                                    <select name="theme_display_type" id="themeDisplayType"
                                        class="form-select mt-2 d-block">
                                        <option value="light">Light</option>
                                        <option value="dark">Dark</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="left-column">
                        <div class="form-group mb-4">
                            <div class="event-image-preview position-relative">
                                <img src="{{ asset('assets/event_images/event_default_banners/' . $randomImage) }}"
                                    alt="Default Event Image" id="eventImagePreview">
                                <div class="upload-icon">
                                    <i class="fa fa-camera-retro fa-3x " aria-hidden="true" id="openModalIcon"
                                        onclick="EditTHemeModal()"></i>
                                </div>
                            </div>
                        </div>
                        <div
                            class="form-group custom-theme-name-display d-flex justify-content-between align-items-center ">
                            <span class="theme-name-span w-600">
                                Event Theme1
                            </span>
                            <button type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottom"
                                aria-controls="offcanvasBottom" class="btn btn-outline-secondary btn-sm">
                                <i class="fa fa-edit"></i>
                            </button>
                        </div>

                    </div>
                </div>
                <div class="col-lg-9 pe-0">
                    <div class="right-column">
                        <div class="card pb-3 mb-4">
                            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                Create Event
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-4">
                                    <div class="d-flex justify-content-between responsive-flex-column">


                                        <div class="input-group custom-input-audience ">
                                            <label for="">Target Participants</label>

                                            {{-- <select class="form-select custom-privacy-input d-block w-auto rounded"
                                                id="targetAudience" name="target_audience">
                                                <option value="neuro-diverse-indivisuals" selected>
                                                    Neuro diverse indivisuals
                                                </option>
                                                <option value="parents-and-care-givers">
                                                    Parents and care givers
                                                </option>
                                                <option value="professionals">
                                                    Professionals
                                                </option>
                                                <option value="open-for-all">

                                                    Open for all
                                                </option>
                                            </select> --}}
                                            <div class="dropdown dropdown-checkbox w-100" data-control="checkbox-dropdown">
                                                <label class="dropdown-label rounded">Select</label>

                                                <div class="dropdown-list">
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="neuro-diverse-indivisuals" checked />
                                                        Neuro Diverse Indivisuals
                                                    </label>
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="parents-and-care-givers" checked />
                                                        Parents and care givers
                                                    </label>

                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="professionals" checked />
                                                        Professionals
                                                    </label>

                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group" value="open-for-all"
                                                            id="open-for-all" checked />
                                                        Open for all
                                                    </label>
                                                </div>
                                            </div>
                                            <!-- Hidden field to be submitted -->
                                            <input type="hidden" name="target_audience" id="target_audience" />

                                        </div>
                                        <div class="input-group custom-input-type round">
                                            <label for="panCardNumber">Event Type</label>

                                            <select class="form-select  custom-privacy-input d-block w-auto rounded"
                                                id="eventPrivacy" name="event_privacy">
                                                <option value="false">
                                                    Public
                                                </option>
                                                <option value="true">
                                                    Private
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Event Title -->
                                <div class="form-group mb-4">
                                    <label for="panCardNumber">Event Title</label>

                                    <input type="text" class="form-control custom-title-input" id="event_title"
                                        name="event_title" placeholder="Event Title" maxlength="30">
                                </div>


                                <!-- Event Description -->
                                <div class="form-group mb-4">
                                    <label for="panCardNumber">Event Description</label>

                                    <textarea class="form-control custom-description  " id="event_description" name="event_description" rows="1"
                                        placeholder="Add event description" maxlength="1000"></textarea>
                                </div>

                                <!-- Event Start and End Date & Time -->
                                <label for="panCardNumber">Event Duration</label>

                                <div class="date-section d-flex justify-content-between align-items-center p">
                                    <div
                                        class="date-time-wrapper h-auto  d-flex  justify-content-between align-items-center responsive-flex px-3 ms-1">
                                        <div
                                            class="date-label-wrapper d-flex flex-row align-items-center justify-content-center gap-2">
                                            <div class="date-label">Start : </div>
                                            <!-- <div class="arrow">↓</div> -->
                                            <div class="form-group ">
                                                <input type="datetime-local"
                                                    class="form-control custom-date-input border-0"
                                                    id="event_start_timing" name="event_start_timing"
                                                    placeholder="Select start date and time"
                                                    onchange="validateDateTime('start')">
                                            </div>

                                        </div>
                                        <div
                                            class=" date-label-wrapper date-input-wrapper d-flex flex-row align-items-center justify-content-center gap-2">
                                            <div class="date-label">End : </div>
                                            <div class="form-group ">
                                                <input type="datetime-local"
                                                    class="form-control custom-date-input border-0" id="event_end_timing"
                                                    name="event_end_timing" placeholder="Select end date and time"
                                                    onchange="validateDateTime('end')">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="timezone-wrapper custom-dropdown border-0" id="dropdown">
                                        <div class="selected-option d-flex align-items-center gap-2" id="selected-option">
                                            <i class="fa fa-globe"></i>
                                            <div id="dropdown-label">GMT +5:30</div>
                                            <div id="dropdown-location">Calcutta</div>
                                        </div>
                                        <div class="dropdown-options" id="dropdown-options">
                                            <div class="option" data-value="GMT+5:30">
                                                <div>GMT +5:30</div>
                                                <div>Calcutta</div>
                                            </div>
                                            <div class="option" data-value="GMT+1:00">
                                                <div>GMT +1:00</div>
                                                <div>London</div>
                                            </div>
                                            <div class="option" data-value="GMT-5:00">
                                                <div>GMT -5:00</div>
                                                <div>New York</div>
                                            </div>
                                            <div class="option" data-value="GMT-6:00">
                                                <div>GMT -6:00</div>
                                                <div>Chicago</div>
                                            </div>
                                            <div class="option" data-value="GMT-7:00">
                                                <div>GMT -7:00</div>
                                                <div>Denver</div>
                                            </div>
                                            <div class="option" data-value="GMT-8:00">
                                                <div>GMT -8:00</div>
                                                <div>Los Angeles</div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="event_timezone" id="event_timezone" value="GMT+5:30">


                                </div>
                                <!-- Physical and Virtual Event Toggle -->
                                <div class="card mb-3">
                                    <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                        <div
                                            class="col-lg-6  ps-0 form-group  d-flex align-items-center event-choose position-relative">
                                            <span class="me-2 w-600">Virtual Event</span>
                                            <!-- Label for "Physical" on the left -->
                                            <span class="form-check form-switch me-2">
                                                <input class="form-check-input cursor-pointer" type="checkbox"
                                                    id="eventLocationTypeToggle" name="event_location_type"
                                                    onchange="togglePhysicalFields()">
                                            </span>
                                            <span class="w-600">In Person</span>
                                            <!-- Label for "Virtual" on the right -->
                                        </div>
                                    </div>
                                    <div class="card-body mt-2">


                                        <!-- Event Location Fields -->
                                        <div class="form-group mb-4" id="physicalLocationFields" style="display: none;">
                                            <div class="row ">
                                                <div class="col-lg-5 col-12  responsive-lg-view">
                                                    <label class="  ">Address</label>
                                                    <input type="text" class="form-control" id="address"
                                                        name="event_address" placeholder="Address">
                                                </div>
                                                <div class="col-lg-7 ">
                                                    <div class="row">
                                                        <div class="col-lg-3">
                                                            <label class="  ">City</label>
                                                            <input type="text" class="form-control" id="city"
                                                                name="event_city" placeholder="City">
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <label class="  ">State</label>
                                                            <input type="text" class="form-control" id="state"
                                                                name="event_state" placeholder="State">
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <label class="  ">Country</label>
                                                            <input type="text" class="form-control" id="country"
                                                                name="event_country" placeholder="Country">
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <label class="  ">Pincode</label>
                                                            <input type="number" class="form-control" id="pincode"
                                                                name="event_pincode" placeholder="Pincode">
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="row mb-4 " id="eventLocationField">
                                            <!-- Single Event Location Field -->
                                            <div class="col-lg-9 ps-0">
                                                <div class="form-group w-100">
                                                    <label class="  ">Event Link</label>
                                                    <input type="text" class="form-control virtual-event-link "
                                                        id="virtual_event_link" name="virtual_event_link"
                                                        placeholder="Enter virtual event link">
                                                </div>
                                            </div>

                                            <div class="col-lg-3">
                                                <div class="form-group  mb-3 d-flex flex-column">
                                                    <label for="">
                                                        Event Platform</label>
                                                    <select class="form-select custom-privacy-input d-block"
                                                        name="event_platform">
                                                        <option value="Zoom">
                                                            <p><i class="fa fa-video-camera"></i>

                                                                Zoom </p>
                                                        </option>
                                                        <option value="Google Meet">
                                                            <p>
                                                                <i class="fa fa-google"></i>
                                                                Google Meet
                                                            </p>
                                                        </option>

                                                    </select>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>


                                <!-- Ticket Type -->
                                <div class="row mb-4 responsive-flex">

                                    <div class="col-lg-3 col-md-6 pe-0">
                                        <div class="form-group  position-relative ticket-types w-100 ">
                                            <label for="panCardNumber"> Approval Required<i class="fa fa-info-circle ms-2"
                                                    title="Lorem ipsum dolor sit amet consectetur adipisicing elit Quasi cumque."></i></label>
                                            <div class="approve-type-options d-flex align-items-center ">
                                                <div class="approve-type  w-600" data-value='on'>Yes</div>
                                                <div class="approve-type active w-600 fs-6" data-value='off'>No</div>
                                            </div>
                                            <input type="text" value="off" id="is_approval_required" hidden
                                                name="is_approval_required">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6  mb-3">
                                        <div class="form-group  position-relative ticket-types w-100 ">
                                            <label class="  " for="ticket_type"> Event
                                                Type</label>
                                            <div class=" ticket-type-options  d-flex align-items-center ">
                                                <div class="ticket-type active w-600" onclick="changeTicketType('Free')">
                                                    Free
                                                </div>
                                                <div class="ticket-type w-600 fs-6 trigger"
                                                    onclick="changeTicketType('Paid')">
                                                    Paid
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-lg-6 ps-0">
                                        <div class="form-group">
                                            <label class="  ">Event Capacity</label>

                                            <input class="form-control " type="number" placeholder="Event Capacity"
                                                name="capacity">
                                        </div>

                                    </div>

                                    <!-- Approval Toggle -->




                                </div>
                                <div class="row mb-4  d-none" id="priceForm">
                                    <div class="col-lg-6 ps-0">
                                        <div class="form-group">
                                            <label class="  ">Event Fee</label>
                                            <input type="number" class="form-control" id="event_price"
                                                name="ticket_price" placeholder="Ticket Price"
                                                onblur="displayDiscountPercentage()">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 pe-0">
                                        <div class="form-group">
                                            <label class="  ">Discount (If Any)</label>
                                            <input type="number" class="form-control" id="discountAmount"
                                                name="discount_amount" placeholder="Discount Amount"
                                                onblur="displayDiscountPercentage()">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 pe-0">
                                        <div class="form-group">
                                            <label class="  ">Discount Percentage</label>
                                            <input type="number" class="form-control" id="discountPercentageDisplay"
                                                name="discount_amount" placeholder="Auto Generate" disabled>
                                        </div>
                                    </div>


                                </div>
                                <!-- Buttons -->
                                <span class="d-flex align-items-center gap-4">
                                    <button type="button" id="cancelFormBtn"
                                        class="height-48 cancel-event read-more text-center d-block w-100">Cancel</button>
                                    <button type="submit" id="saveEvent"
                                        class="height-48 upload-btn read-more text-center d-block w-100"
                                        data-ticket-type="Free">Upload</button>

                                </span>
                            </div>
                        </div>
                        <div class="modal fade" id="uploadImageModal" tabindex="-1"
                            aria-labelledby="uploadImageModalLabel" aria-hidden="true">
                            <div class="modal-dialog" style="max-width: 800px;">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="uploadImageModalLabel">Upload Event
                                            Image</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group form-group1 mb-4">
                                            <div class="row">
                                                <div class="col-md-12 mb-2">
                                                    <h5 class="fs-14 mb-1">Event Image</h5>
                                                    <p class="text-muted">Include an event image.
                                                        (recommended size
                                                        865*865 px)</p>

                                                    <!-- File input for uploading an image -->
                                                    <input type="file" accept="image/*" name="event_banner"
                                                        id="fileInput" class="filepond" />


                                                </div>
                                            </div>
                                        </div>

                                        <div id="defaultImagesCategoryWrapper mt-3">
                                            <!-- Category Tabs -->
                                            <div class="d-flex">
                                                <div class="nav flex-column nav-pills me-3" id="v-pills-tab"
                                                    role="tablist" aria-orientation="vertical">
                                                    <button class="nav-link active" id="event_default_banners-tab"
                                                        data-bs-toggle="pill" data-bs-target="#event_default_banners"
                                                        type="button" role="tab"
                                                        aria-controls="event_default_banners"
                                                        aria-selected="true">event_default_banners</button>
                                                    <button class="nav-link" id="event_abc_banner-tab"
                                                        data-bs-toggle="pill" data-bs-target="#event_abc_banner"
                                                        type="button" role="tab" aria-controls="event_abc_banner"
                                                        aria-selected="false">event_abc_banner</button>
                                                    <button class="nav-link" id="event_abc1_banner-tab"
                                                        data-bs-toggle="pill" data-bs-target="#event_abc1_banner"
                                                        type="button" role="tab" aria-controls="event_abc1_banner"
                                                        aria-selected="false">event_abc1_banner</button>
                                                    <!-- Add more categories as needed -->
                                                </div>

                                                <div class="tab-content" id="v-pills-tabContent">
                                                    <div class="tab-pane fade show active" id="event_default_banners"
                                                        role="tabpanel" aria-labelledby="event_default_banners-tab">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_default_banners/event-banner1.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_default_banners/event-banner2.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 2"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_default_banners/event-banner3.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 2"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_default_banners/event-banner4.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 2"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_default_banners/event-banner5.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 2"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <!-- Add more images for event_default_banners -->
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="event_abc_banner" role="tabpanel"
                                                        aria-labelledby="event_abc_banner-tab">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc_banner/event-banner1.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc_banner/event-banner2.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc_banner/event-banner3.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc_banner/event-banner4.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc_banner/event-banner5.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <!-- Add more images for event_abc_banner -->
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="event_abc1_banner" role="tabpanel"
                                                        aria-labelledby="event_abc1_banner-tab">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner1.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 1"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner2.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 2"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner3.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 3"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner4.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 4"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <div class="col-6">
                                                                <img src="{{ asset('assets/event_images/event_abc1_banner/event-banner5.jpg') }}"
                                                                    class="img-thumbnail" alt="Image 5"
                                                                    onclick="selectImage(this)">
                                                            </div>
                                                            <!-- Add more images for event_abc1_banner -->
                                                        </div>
                                                    </div>
                                                    <!-- Add more categories as needed -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="is_default_banner" value="true"
                                        id="is_default_banner">
                                    <input type="hidden" name="differentiate_slug" value=""
                                        id="differentiate_slug">
                                    <input type="hidden" name="event_banner_folder" value="event_default_banners"
                                        id="event_banner_folder">
                                    <input type="hidden" name="is_initial_banner" value="true"
                                        id="is_initial_banner">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Modal for uploading an image -->
@endsection
@section('script')
    <!-- quill js -->
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <!-- filepond js -->
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.filepond--credits').css('display', 'none');
        })
    </script>
    {{-- timing validations custom devd --}}
    <script>
        function validateDateTime(changedField) {
            let startInput = document.getElementById("event_start_timing");
            let endInput = document.getElementById("event_end_timing");
            let now = new Date().toISOString().slice(0, 16);

            startInput.min = now;
            endInput.min = now;

            let start = startInput.value;
            let end = endInput.value;

            if (start && end) {
                if (new Date(start) < new Date(now) || new Date(end) < new Date(now) || new Date(start) >= new Date(end)) {
                    new Notify({
                        status: 'error',
                        title: 'Timing Error',
                        text: 'Start time must be earlier than end time',
                        effect: 'fade',
                        speed: 300,
                        showIcon: true,
                        showCloseButton: true,
                        autoclose: true,
                        autotimeout: 2000,
                        gap: 20,
                        distance: 20,
                        type: 1,
                        position: 'right top'
                    });

                    // Instead of resetting the value, set a custom validation message
                    if (changedField === 'start') {
                        startInput.setCustomValidity("Start time must be before end time.");
                    } else {
                        endInput.setCustomValidity("End time must be after start time.");
                    }
                } else {
                    // Clear custom validation messages once corrected
                    startInput.setCustomValidity("");
                    endInput.setCustomValidity("");
                }
            }

            // Restrict selectable times
            if (changedField === 'start' && start) {
                endInput.min = start;
            }
            if (changedField === 'end' && end) {
                startInput.max = end;
            }
        }

        // Ensure minimum values on page load
        window.onload = function() {
            let now = new Date().toISOString().slice(0, 16);
            document.getElementById("event_start_timing").min = now;
            document.getElementById("event_end_timing").min = now;
        };
    </script>
    <script>
        $(document).ready(function() {
            // Function to update the capacity display
            function updateCapacityDisplay() {
                const capacityValue = $('#modal-capacity').val();

                // Show "unlimited" if the input is empty or null, otherwise show the input value
                $('#capacityDisplay').text(capacityValue === "" || capacityValue === null ? "unlimited" :
                    capacityValue);
            }

            // Update the display when the modal is saved
            $('#saveCapacity').on('click', function() {
                const capacityValue = $('#modal-capacity').val();
                console.log('Saved Capacity:', capacityValue);

                // Update the span with the new capacity value
                updateCapacityDisplay();

                // Close the modal
                $('#capacityModal').modal('hide');
            });

            // Initialize the display when the page loads
            updateCapacityDisplay();
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#eventLocationTypeToggle').change(function() {
                if ($(this).is(':checked')) {
                    // Show physical location fields
                    $('#physicalLocationFields').show();
                    $('#eventLocationField').hide(); // Hide single location field
                } else {
                    // Show single event location field
                    $('#physicalLocationFields').hide(); // Hide physical fields
                    $('#eventLocationField').show(); // Show single location field
                }
            });
            //function below selects image from suggetion 
            function selectImage(imgElement) {
                const imgSrc = $(imgElement).attr('src');
                const imageName = imgSrc.split('/').pop();
                const lastDirName = imgSrc.match(/\/([^\/]+)\/[^\/]+$/)[1];
                $('#event_banner_folder').val(lastDirName);
                // Fetch the image as a Blob
                fetch(imgSrc)
                    .then(response => response.blob())
                    .then(blob => {
                        // Create a new File object using the Blob
                        const file = new File([blob], imageName, {
                            type: blob.type
                        });

                        //make the field value default to differentiate that it's a default suggested photo
                        $('#differentiate_slug').val("suggested_img");
                        // Use FilePond's addFile method to add the selected file
                        pond.addFile(file);

                    })
                    .catch(error => {
                        console.error('Error selecting image:', error);
                    });
            }

            // Attach the click event to images with the class `img-thumbnail`
            $('.img-thumbnail').on('click', function() {
                selectImage(this);
            });
        });
    </script>
    <script>
        //color dropdown script
        $(document).ready(function() {
            const $dropdown = $('#themeColorDropdown');

            function updateColorBox() {
                const $selectedOption = $dropdown.find('option:selected');
                const color = $selectedOption.data('color');
                if ($('#themeColorDropdown option[value="' + color + '"]').length) {
                    $('#themeColorDropdown').val(color);
                    $('.color-custom-dropdown').css('--option-color', color);
                }
            }

            // Update the color box when the dropdown value changes
            $dropdown.on('change', updateColorBox);

            // Set the initial color box when the page loads
        });
    </script>

    {{-- themename display start --}}
    {{-- The function below will update the theme name in the span which is selected or by default selected  --}}
    <script>
        $(document).ready(function() {
            function updateThemeName() {
                // Get the selected theme name
                const themeName = $('#themeNameDropdown option:selected').text();

                // Update the theme name span
                $('.theme-name-span').text(themeName);
            }

            // Attach change event listener to the themeNameDropdown
            $('#themeNameDropdown').on('change', function() {
                updateThemeName();
            });

            // Initialize with the default selected theme
            updateThemeName();
        });
    </script>
    {{-- themename display end --}}


    <script>
        $(document).ready(function() {
            // Function to apply theme settings based on the selected theme
            function applyThemeSettings() {
                // Get the selected option from the theme dropdown
                const selectedOption = $('#themeNameDropdown').find(':selected');

                // Retrieve data attributes from the selected theme option
                const selectedColor = selectedOption.data('color');
                const selectedFont = selectedOption.data('font');
                const selectedDisplayType = selectedOption.data('displaytype');

                // Update the color dropdown only if the selected color matches an option
                if ($('#themeColorDropdown option[value="' + selectedColor + '"]').length) {
                    $('#themeColorDropdown').val(selectedColor);
                    $('.color-custom-dropdown').css('--option-color', selectedColor);
                }

                // Update the font dropdown only if the selected font matches an option
                if ($('#themeFontDropdown option[value="' + selectedFont + '"]').length) {
                    $('#themeFontDropdown').val(selectedFont);
                }

                // Update the display type dropdown if the selected display type matches an option
                if ($('#themeDisplayType option[value="' + selectedDisplayType + '"]').length) {
                    $('#themeDisplayType').val(selectedDisplayType);
                }

                // Update the font preview if the font dropdown value has been set
                const fontDropdown = $('#themeFontDropdown').find(':selected');
                const fontFamily = fontDropdown.data('font-family');
                const fontSize = fontDropdown.data('font-size');

                // Apply the selected font family and size to the preview element
                $('#fontPreview').css({
                    'font-family': fontFamily || 'default-font', // Fallback to a default if not provided
                    'font-size': fontSize || '14px' // Fallback to a default if not provided
                });
            }

            // Apply the theme settings when the theme dropdown changes
            $('#themeNameDropdown').on('change', applyThemeSettings);

            // Apply the theme settings when the page loads for the first time
            applyThemeSettings();
        });


        // Ensure that changes in the font dropdown also update the preview area
        $('#themeFontDropdown').on('change', function() {
            const selectedFontOption = $(this).find(':selected');
            const fontFamily = selectedFontOption.data('font-family');
            const fontSize = selectedFontOption.data('font-size');

            $('#fontPreview').css({
                'font-family': fontFamily || 'default-font',
                'font-size': fontSize || '14px'
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            let selectedImageDataUrl = null; // Variable to hold the Data URL of the uploaded image

            // Open the upload modal
            $('#openModalIcon').on('click', function() {
                $('#uploadImageModal').modal('show');
            });
        });
    </script>


    <script>
        $('#event_title').focus();
        $(document).on('keyup', '#event_title', function(e) {
            const makeFirstLetterCapitalize = (text) => {
                if (text.length === 0) return text;
                return text.charAt(0).toUpperCase() + text.slice(1).toLowerCase();
            };

            const updatedText = makeFirstLetterCapitalize($(this).val());
            $(this).val(updatedText);
        });
    </script>
    <script>
        const toolbarOptions = [
            [{
                'size': ['small', false, 'large', 'huge']
            }],
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }],
            ['bold', 'italic', 'underline'],
            ['link', 'image'],
            [{
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }],
            [{
                'align': []
            }],
        ];
        var quill = new Quill('#blog_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Article Content Mention a concise summary of the article.',
        });
        quill.on('text-change', function(delta, source) {
            var justHtml = quill.root.innerHTML;
            $('#article_description').val(justHtml);
        });
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/article/");
        });
        var quill1 = new Quill('#reference_description', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Enter Reference Content Mention a concise summary of the article.',
        });
    </script>
    <script>
        FilePond.registerPlugin(
            FilePondPluginFileEncode,
            FilePondPluginFileValidateSize,
            FilePondPluginFileValidateType,
            FilePondPluginImageExifOrientation,
            FilePondPluginImagePreview
        );

        const pond = FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['image/*'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
            onaddfile: (error, file) => {
                if (error) {
                    console.error('Error adding file:', error);
                    return;
                }
                //if any change occurs to initial image then change is_initial_banner value
                $('#is_initial_banner').val('false');
                // Access the file name correctly
                const fileName = file.file.name;
                console.log('Uploaded file name:', fileName);

                let tempVariable = $('#differentiate_slug').val();
                if (tempVariable === "suggested_img") {
                    $('#is_default_banner').val('true');
                } else {
                    $('#is_default_banner').val('false');
                }

                // Update the main image preview with the uploaded image
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#eventImagePreview').attr('src', event.target.result);
                    console.log(event.target.result);
                };
                reader.readAsDataURL(file.file);

                // Close the modal
                $('#uploadImageModal').modal('hide');
            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
                document.getElementById('is_default_banner').value = true; // or false
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#cancelFormBtn').on('click', function(e) {
                e.preventDefault();
                window.location.href = window.location.origin +
                    "/events/event-lists"
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            const tempDefaultImage = $('#eventImagePreview').attr('src');
            $('#saveEvent').on('click', function(e) {
                e.preventDefault();
                const ticketType = $('#saveEvent').data('ticket-type');
                if ($('#event_title').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please Enter Event Title To Continue',
                        pos: 'bottom-center'
                    });
                    $('#event_title').focus();
                } else if (!$('#event_start_timing').val() || !$('#event_start_timing')[0]
                    .checkValidity()) {
                    Snackbar.show({
                        text: 'Please Select Event Start Date and Time Both',
                        pos: 'bottom-center'
                    });
                    $('#event_start_timing').focus();
                } else if (!$('#event_end_timing').val() || !$('#event_end_timing')[0].checkValidity()) {
                    Snackbar.show({
                        text: 'Please Select Event End Date and Time Both',
                        pos: 'bottom-center'
                    });
                    $('#event_end_timing').focus();
                } else if (ticketType == "Paid" && (!$('#event_price').val() || $('#event_price').val() <
                        1)) {
                    Snackbar.show({
                        text: 'Please Enter Event Fee',
                        pos: 'bottom-center'
                    });
                    $('#event_price').focus();
                } else {
                    // Enable ticket_type before submitting (if it was previously disabled)
                    $('#ticket_type').prop('disabled', false);

                    $(e.target).text("");
                    $(e.target).attr('disabled', true);
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );

                    // Prepare target_audience value
                    const openForAll = $('#open-for-all').is(':checked');
                    const selectedAudience = [];

                    if (openForAll) {
                        $('#target_audience').val('open-for-all');
                    } else {
                        $('.dropdown-option input[type="checkbox"]').not('#open-for-all').each(function() {
                            if ($(this).is(':checked')) {
                                selectedAudience.push($(this).val());
                            }
                        });
                        $('#target_audience').val(selectedAudience.join(','));
                    }

                    var formData = new FormData($('#createEventForm')[0]);
                    console.log('deb formData', formData.get('event_banner'))
                    // Log formData to check if ticket_type is being captured
                    formData.forEach((value, key) => {
                        console.log(key + ": " + value);
                    });
                    const selectedFontOption = $('#themeFontDropdown').find(':selected');
                    formData.append('theme_font_family', selectedFontOption.data('font-family'));
                    formData.append('theme_font_size', selectedFontOption.data('font-size'));
                    formData.append('ticket_type', ticketType);
                    console.log('default', formData.get('is_default_banner'))
                    if (formData.get('is_initial_banner') === "true") {
                        // If no uploaded image, append the default image
                        const defaultImageFile = tempDefaultImage; // This is the src of the image

                        // Convert the image source to a Blob
                        fetch(defaultImageFile)
                            .then(res => res.blob())
                            .then(blob => {
                                // Extract the filename from the URL
                                const fileName = defaultImageFile.split('/').pop();
                                const file = new File([blob], fileName, {
                                    type: blob.type
                                }); // Use the extracted filename
                                formData.append('event_banner', file); // Append the default image file
                                formData.append('is_default_banner', true);
                                console.log('The uploaded image is the same as the default image.');

                                // Make the AJAX call after appending the default image
                                return submitForm(formData);
                            })
                            .catch(error => {
                                console.error('Error fetching the default image:', error);
                            });
                    } else {
                        formData.append('is_default_banner', false);
                        console.log('The uploaded image is different from the default image.');

                        // Proceed with form submission or other actions
                        submitForm(formData);
                    }
                }
            });

            function submitForm(formData) {
                $.ajax({
                    type: "post",
                    url: "{{ route('store_new_event') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            window.location.href = window.location.origin + "/events/event-lists?successfullyCreated=1";
                        }
                    }
                });
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#selected-option').on('click', function(event) {
                event.stopPropagation(); // Prevent closing when clicking inside
                $('#dropdown-options').toggle();
            });

            $('.option').on('click', function() {
                const timezone = $(this).children('div').eq(0).text(); // Get timezone text
                const location = $(this).children('div').eq(1).text(); // Get location text

                $('#dropdown-label').text(timezone);
                $('#dropdown-location').text(location);
                $('#event_timezone').val($(this).data('value'));

                $('#dropdown-options').hide(); // Close dropdown after selection
            });

            $(document).on('click', function() {
                $('#dropdown-options').hide(); // Hide dropdown when clicking outside
            });
        });
    </script>
    <script>
        const service = $('.virtual-event-link');
        input.addEventListener("input", (e) => {
            let minRange = parseInt(range[0].value);
            let maxRange = parseInt(range[1].value);

            if (maxRange - minRange < gap) {
                if (e.target.className === "range-min") {
                    range[0].value = maxRange - gap;
                } else {
                    range[1].value = minRange + gap;
                }
            } else {
                progress.style.left = (minRange / range[0].max) * 100 + "%";
                progress.style.right = 100 - (maxRange / range[1].max) * 100 + "%";
                inputValue[0].value = minRange;
                inputValue[1].value = maxRange;
            }
        });





        function showTimeZone() {
            $('#dropdown-options').toggleClass('d-none');


        }

        function EditTHemeModal() {
            const modal = $('#uploadImageModal');
            $('.offcanvas-vghuio').removeClass('d-none');
            modal.toggleClass('show');
            // if (modal.length === 0) {
            //     console.error('Modal element not found.');
            //     return;
            // }
            modal.css('display', 'block');
        }

        function closeUploadImageModal() {
            $('.offcanvas-vghuio').addClass('d-none');
            $('#uploadImageModal').addClass('d-none');


        }
    </script>
    <script>
        function togglePhysicalFields() {
            const checkbox = $("#eventLocationTypeToggle");
            const fields = $("#physicalLocationFields");
            const vLink = $('#eventLocationField');
            if (checkbox.is(":checked")) {
                fields.show(); // Show the fields
                vLink.addClass('d-none');
            } else {
                fields.hide(); // Hide the fields
                vLink.removeClass('d-none');
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            var $modal = $(".modal-paid"); // Corrected to match the class in the HTML
            var $trigger = $(".trigger");
            var $closeButton = $(".paid-close-button");
            var $ticketType = $(".ticket-type");
            $trigger.on("click", function() {
                toggleModal();
            });
            $closeButton.on("click", function() {
                toggleModal();

            });
            $(window).on("click", function(event) {
                if ($(event.target).is($modal)) {
                    toggleModal();

                }
            });

            function toggleModal() {
                $modal.toggleClass("show-modal");
            }



        });
        document.querySelectorAll(".ticket-type").forEach(item => {
            item.addEventListener("click", function() {
                document.querySelectorAll(".ticket-type").forEach(el => el.classList.remove("active"));
                this.classList.add("active");
            });
        });
    </script>

    <script>
        const changeTicketType = (ticketType) => {
            $('#saveEvent').data('ticket-type', ticketType)
            if (ticketType === 'Paid') {
                $('#priceForm').removeClass('d-none');
                $('#priceForm').addClass('d-flex');
                $('#approvalToggle').prop('disabled', true).prop('checked', false);

                // Add a tooltip
                $('#approvalToggle').after('<span class="tooltip-text">This option is disabled</span>');
            } else {
                $('#event_price').val("");
                $('#discountAmount').val("");
                $('#priceForm').addClass('d-none');
                $('#priceForm').removeClass('d-flex');
                $('#approvalToggle').attr('disabled', false);
                $('.tooltip-text').remove();
            }
        }
    </script>
    <script>
        document.querySelectorAll(".approve-type").forEach(item => {
            item.addEventListener("click", function() {
                // Remove active class from all
                document.querySelectorAll(".approve-type").forEach(el => el.classList.remove("active"));

                // Add active class to clicked item
                this.classList.add("active");

                // Get selected data-value
                let selectedValue = this.getAttribute("data-value");

                // Update hidden input value properly
                let inputField = document.getElementById("is_approval_required");
                inputField.value = selectedValue;
                inputField.setAttribute("value", selectedValue); // Ensure correct form data submission
            });
        });
    </script>
    <script>
        function displayDiscountPercentage() {
            let discount_amount = parseInt($('#discountAmount').val().trim()) || 0;
            let event_price = parseInt($('#event_price').val().trim()) || 0;

            if (discount_amount > 0 && event_price > 0 && discount_amount < event_price) {
                let discountPercentage = Math.round((discount_amount * 100) / event_price);
                $('#discountPercentageDisplay').val(discountPercentage);
            } else {
                $('#discountPercentageDisplay').val("");
            }
        }
    </script>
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
                    this.$label.text("Open For All");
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
@endsection
