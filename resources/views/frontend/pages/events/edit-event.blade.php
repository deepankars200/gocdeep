@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="container-fluid">
        <form action="#" method="POST" id="createEventForm">
            @csrf
            <div class="d-flex align-items-center justify-content-between  mb-3 mt-3">
                <h1 class="mb-0">Edit Event</h1>
                <div class=" ps-0">
                    <div class="page-info-rank  ">
                        <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                        <a href="{{ route('Index') }}" class=" text-decoration-none">Manage Event</a>

                        <a class=" text-decoration-none" href="#">Edit Event</a>

                    </div>
                </div>
            </div>
            <div class="create-event row">
                <div class="col-lg-3 ps-0">
                    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom"
                        aria-labelledby="offcanvasBottomLabel">
                        <div class="offcanvas-body small">
                            <!-- Theme Selection -->
                            <div class="d-flex flex-wrap justify-content-between mb-4">
                                <div class="form-group me-2 flex-grow-1">
                                    <label for="themeNameDropdown" class="required">Theme Name</label>
                                    <select id="themeNameDropdown" name="theme_name"
                                        class="form-select mt-2 d-block bx-shadow-none">
                                        @forelse($themes as $key => $item)
                                            <option value="{{ $item->theme_name }}"
                                                data-color="{{ $item->theme_color_code }}"
                                                data-font="{{ $item->theme_font_option }}"
                                                data-displaytype="{{ $item->theme_display_type }}"
                                                {{ $eventDetails->theme_name === $item->theme_name ? 'selected' : '' }}>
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
                                            <option value="#FF0000" data-color="#FF0000"
                                                {{ $eventDetails->theme_color_code == '#FF0000' ? 'selected' : '' }}>
                                                Red
                                            </option>
                                            <option value="#0000FF" data-color="#0000FF"
                                                {{ $eventDetails->theme_color_code == '#0000FF' ? 'selected' : '' }}>
                                                Blue</option>
                                            <option value="#FFFFFF" data-color="#FFFFFF"
                                                {{ $eventDetails->theme_color_code == '#FFFFFF' ? 'selected' : '' }}>
                                                White</option>
                                            <option value="#008000" data-color="#008000"
                                                {{ $eventDetails->theme_color_code == '#008000' ? 'selected' : '' }}>
                                                Green</option>
                                            <option value="#FFFF00" data-color="#FFFF00"
                                                {{ $eventDetails->theme_color_code == '#FFFF00' ? 'selected' : '' }}>
                                                Yellow</option>
                                            <option value="#FFC0CB" data-color="#FFC0CB"
                                                {{ $eventDetails->theme_color_code == '#FFC0CB' ? 'selected' : '' }}>
                                                Pink</option>
                                            <option value="#FFA500" data-color="#FFA500"
                                                {{ $eventDetails->theme_color_code == '#FFA500' ? 'selected' : '' }}>
                                                Orange</option>
                                        </select>
                                    </div>
                                </div>



                                <div class="form-group me-2 flex-grow-1">
                                    <label for="themeFontDropdown">Theme Font</label>
                                    <select id="themeFontDropdown" class="form-select mt-2 d-block"
                                        name="theme_font_family">
                                        <option value="option1" data-font-family="Arial, sans-serif" data-font-size="14px"
                                            {{ $eventDetails->theme_font_family == 'Arial, sans-serif' ? 'selected' : '' }}>
                                            Arial, sans-serif, 14px
                                        </option>
                                        <option value="option2" data-font-family="Georgia, serif" data-font-size="15px"
                                            {{ $eventDetails->theme_font_family == 'Georgia, serif' ? 'selected' : '' }}>
                                            Georgia, serif, 15px
                                        </option>
                                        <option value="option3" data-font-family="Courier New, monospace"
                                            data-font-size="16px"
                                            {{ $eventDetails->theme_font_family == 'Courier New, monospace' ? 'selected' : '' }}>
                                            Courier New, monospace, 16px
                                        </option>
                                        <option value="option4" data-font-family="Times New Roman, serif"
                                            data-font-size="14px"
                                            {{ $eventDetails->theme_font_family == 'Times New Roman, serif' ? 'selected' : '' }}>
                                            Times New Roman, serif, 14px
                                        </option>
                                        <option value="option5" data-font-family="Verdana, sans-serif" data-font-size="18px"
                                            {{ $eventDetails->theme_font_family == 'Verdana, sans-serif' ? 'selected' : '' }}>
                                            Verdana, sans-serif, 18px
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group flex-grow-1">
                                    <label for="themeDisplayType">Display Type</label>
                                    <select name="theme_display_type" id="themeDisplayType"
                                        class="form-select mt-2 d-block">
                                        <option value="light"
                                            {{ $eventDetails->theme_display_type == 'light' ? 'selected' : '' }}>
                                            Light
                                        </option>
                                        <option value="dark"
                                            {{ $eventDetails->theme_display_type == 'dark' ? 'selected' : '' }}>
                                            Dark
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- left column --}}
                    <div class="left-column">
                        <div class="form-group mb-4">
                            <div class="event-image-preview position-relative">
                                <img src="{{ asset('assets/event_images/' . $eventDetails->event_banner_folder . '/' . $eventDetails->event_banner) }}"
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
                                {{ $eventDetails->theme_name }}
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
                        <div class="card">
                            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                Edit Event
                            </div>
                            <div class="card-body mt-2">
                                <div class="form-group mb-4">
                                    <div class="d-flex justify-content-between responsive-flex-column">
                                        <div class="input-group custom-input-audience">
                                            <label for="">Target Participants</label>
                                            @php
                                                $targetAudienceRaw = $eventDetails->target_audience ?? null;
                                                $targetAudience = $targetAudienceRaw
                                                    ? explode(',', $targetAudienceRaw)
                                                    : [];
                                                $checkAll =
                                                    is_null($targetAudienceRaw) ||
                                                    in_array('open-for-all', $targetAudience);
                                            @endphp

                                            <div class="dropdown dropdown-checkbox w-100"
                                                data-control="checkbox-dropdown">
                                                <label class="dropdown-label rounded">Select</label>

                                                <div class="dropdown-list">
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="neuro-diverse-indivisuals"
                                                            {{ $checkAll || in_array('neuro-diverse-indivisuals', $targetAudience) ? 'checked' : '' }} />
                                                        Neuro Diverse Indivisuals
                                                    </label>
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="parents-and-care-givers"
                                                            {{ $checkAll || in_array('parents-and-care-givers', $targetAudience) ? 'checked' : '' }} />
                                                        Parents and care givers
                                                    </label>
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group"
                                                            value="professionals"
                                                            {{ $checkAll || in_array('professionals', $targetAudience) ? 'checked' : '' }} />
                                                        Professionals
                                                    </label>
                                                    <label class="dropdown-option">
                                                        <input type="checkbox" name="dropdown-group" value="open-for-all"
                                                            id="open-for-all" {{ $checkAll ? 'checked' : '' }} />
                                                        Open for all
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- Hidden field to be submitted -->
                                            <input type="hidden" name="target_audience" id="target_audience" />


                                        </div>
                                        <div class="input-group custom-input-type">
                                            <label for="panCardNumber">Event Type</label>
                                            <select class="form-select  custom-privacy-input d-block w-auto rounded"
                                                id="eventPrivacy" name="event_privacy">
                                                <option value="false"
                                                    {{ $eventDetails->event_privacy ? '' : 'selected' }}>
                                                    Public
                                                </option>
                                                <option value="true"
                                                    {{ $eventDetails->event_privacy ? 'selected' : '' }}>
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
                                        name="event_title" value="{{ $eventDetails->event_title }}"
                                        placeholder="Event Title" maxlength="30">
                                </div>


                                <!-- Event Description -->
                                <div class="form-group mb-4">
                                    <label for="panCardNumber">Event Description</label>
                                    <textarea class="form-control custom-description showTimeZone " id="event_description" name="event_description"
                                        rows="3" placeholder="Add event description"
                                        aria-valuetext="kvbkjoe o jnou bou lkn oub p ojn oub oo no bou  o y7tfu tcyr r6do ino jbutd o kjug ciy"
                                        maxlength="1000">{{ $eventDetails->event_description }}</textarea>
                                </div>

                                <!-- Event Start and End Date & Time -->
                                <label for="panCardNumber">Event Duration</label>
                                <div class="date-section d-flex justify-content-between align-items-center">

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
                                                    value="{{ $eventDetails->event_start_timing }}"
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
                                                    name="event_end_timing" value="{{ $eventDetails->event_end_timing }}"
                                                    placeholder="Select end date and time"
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
                                            class="   form-group  d-flex align-items-center event-choose position-relative">
                                            <span class="me-2 w-600">Virtual Event</span>
                                            <!-- Label for "Physical" on the left -->
                                            <span class="form-check form-switch me-2">
                                                <input class="form-check-input cursor-pointer" type="checkbox"
                                                    id="eventLocationTypeToggle" name="event_location_type"
                                                    onchange="togglePhysicalFields()"
                                                    {{ $eventDetails->event_location_type == 'physical' ? 'checked' : '' }}>
                                            </span>
                                            <span class="w-600">In Person</span>
                                            <!-- Label for "Virtual" on the right -->
                                        </div>
                                    </div>
                                    <div class="card-body mt-2">

                                        <!-- Event Location Fields -->
                                        <div class="form-group " id="physicalLocationFields"
                                            style="{{ $eventDetails->event_location_type == 'physical' ? 'display:block' : 'display:none' }}">
                                            <div class="row ">
                                                <div
                                                    class="col-lg-5 col-12 mb-3 responsive-lg-view physicalLocationFieldsClass ps-0">
                                                    <label for="panCardNumber">
                                                        Address</label>
                                                    <input type="text" class="form-control" id="address"
                                                        name="event_address" placeholder="Address"
                                                        value="{{ $eventDetails->event_location_type == 'physical' ? $eventDetails->event_address : '' }}">
                                                </div>
                                                <div class="col-lg-7">
                                                    <div class="row">
                                                        <div class="col-lg-3 col-12 mb-3 physicalLocationFieldsClass ps-0">
                                                            <label for="panCardNumber">City</label>

                                                            <input type="text" class="form-control" id="city"
                                                                name="event_city" placeholder="City"
                                                                value="{{ $eventDetails->event_location_type == 'physical' ? $eventDetails->event_city : '' }}">
                                                        </div>
                                                        <div class="col-lg-3 col-12 mb-3 physicalLocationFieldsClass ">
                                                            <label for="panCardNumber">State</label>

                                                            <input type="text" class="form-control" id="state"
                                                                name="event_state" placeholder="State"
                                                                value="{{ $eventDetails->event_location_type == 'physical' ? $eventDetails->event_state : '' }}">
                                                        </div>
                                                        <div class="col-lg-3 col-12 mb-3 physicalLocationFieldsClass ">
                                                            <label for="panCardNumber">Country</label>

                                                            <input type="text" class="form-control" id="country"
                                                                name="event_country" placeholder="Country"
                                                                value="{{ $eventDetails->event_location_type == 'physical' ? $eventDetails->event_country : '' }}">
                                                        </div>
                                                        <div class="col-lg-3 col-12 mb-3 physicalLocationFieldsClass pe-0">
                                                            <label for="panCardNumber">Pincode</label>

                                                            <input type="number" class="form-control" id="pincode"
                                                                name="event_pincode" placeholder="Pincode"
                                                                value="{{ $eventDetails->event_location_type == 'physical' ? $eventDetails->event_pincode : '' }}">
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <span
                                            class="{{ $eventDetails->event_location_type == 'physical' ? 'd-none' : 'd-block' }}  "
                                            id="eventLocationField">
                                            <div class="row">
                                                <div class="col-lg-9">

                                                    <!-- Single Event Location Field -->


                                                    <div class="form-group  mb-3">
                                                        <label for="panCardNumber">
                                                            Event Link</label>
                                                        <input type="text" class="form-control virtual-event-link "
                                                            id="virtual_event_link" name="virtual_event_link"
                                                            placeholder="Enter virtual event link"
                                                            value="{{ $eventDetails->event_location_type != 'physical' ? $eventDetails->virtual_event_link : '' }}">
                                                    </div>
                                                </div>

                                                <div class="col-lg-3">
                                                    <div class="form-group  mb-3 d-flex flex-column">
                                                        <label for="">
                                                            Event Platform</label>
                                                        <select class="form-select custom-privacy-input d-block"
                                                            name="event_platform">
                                                            <option value="Zoom"
                                                                {{ $eventDetails->event_platform == 'Zoom' ? 'selected' : null }}>
                                                                <p><i class="fa fa-video-camera"></i>

                                                                    Zoom </p>
                                                            </option>
                                                            <option value="Google Meet"
                                                                {{ $eventDetails->event_platform == 'Google Meet' ? 'selected' : null }}>
                                                                <p>
                                                                    <i class="fa fa-google"></i>
                                                                    Google Meet
                                                                </p>
                                                            </option>

                                                        </select>
                                                    </div>
                                                </div>


                                            </div>
                                        </span>
                                    </div>
                                </div>
                                <!-- Ticket Type -->
                                <div class="row   mb-4 responsive-flex">

                                    <div class="col-lg-3 ps-0">

                                        {{-- 
                                        <div
                                            class=" required-approval form-control  d-flex align-items-center justify-content-start gap-5  w-100">
                                            <div class="form-check ">
                                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                    id="flexRadioDefault1">
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check ">
                                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                    id="flexRadioDefault2" checked>
                                                <label class="form-check-label" for="flexRadioDefault2">
                                                    No
                                                </label>
                                                
                                            </div>
                                            
                                        </div> --}}
                                        <div class="form-group  position-relative ticket-types w-100 ">
                                            <label for="panCardNumber"> Approval Required<i class="fa fa-info-circle ms-2"
                                                    title="Lorem ipsum dolor sit amet consectetur adipisicing elit Quasi cumque."></i></label>
                                            <div class="approve-type-options d-flex align-items-center ">
                                                <div class="approve-type w-600 {{ $eventDetails->is_approval_required ? 'active' : '' }}"
                                                    data-value='on'>Yes</div>
                                                <div class="approve-type w-600 fs-6 {{ $eventDetails->is_approval_required ? '' : 'active' }}"
                                                    data-value='off'>No</div>
                                                <input type="text"
                                                    value="{{ $eventDetails->is_approval_required ? 'on' : 'off' }}"
                                                    id="is_approval_required" hidden name="is_approval_required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 ">
                                        <div class="form-group  position-relative ticket-types w-100 ">
                                            <label for="panCardNumber">
                                                Event Type</label>
                                            <div class="ticket-type-options d-flex align-items-center ">
                                                <div class="ticket-type w-600 {{ $eventDetails->ticket_type == 'Free' ? 'active' : '' }}"
                                                    onclick="changeTicketType('Free')">
                                                    Free</div>
                                                <div class="ticket-type w-600 fs-6 {{ $eventDetails->ticket_type == 'Paid' ? 'active' : '' }}"
                                                    onclick="changeTicketType('Paid')">
                                                    Paid
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 pe-0">
                                        <label for="panCardNumber">Event Capacity</label>

                                        <input class="form-control" type="number" name="capacity"
                                            value="{{ $eventDetails->capacity }}" placeholder="Event Capacity">
                                    </div>
                                    <!-- Approval Toggle -->
                                </div>
                                <!-- Buttons -->
                                <div class="row mb-4 {{ $eventDetails->ticket_type == 'Paid' ? '' : 'd-none' }}"
                                    id="priceForm">
                                    <div class="col-lg-6 ps-0">
                                        <div class="form-group">
                                            <label class="  ">Event Fee</label>
                                            <input type="number" class="form-control" id="event_price"
                                                name="ticket_price" value="{{ $eventDetails->ticket_price }}"
                                                placeholder="Enter Amount" onblur="displayDiscountPercentage()">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 pe-0">
                                        <div class="form-group">
                                            <label class="  ">Discount (If Any)</label>
                                            <input type="number" class="form-control" id="discountAmount"
                                                name="discount_amount" value="{{ $eventDetails->discount_amount }}"
                                                placeholder="Enter Discount Amount" onblur="displayDiscountPercentage()">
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

                                <span class="d-flex align-items-center gap-4">
                                    <button
                                        type="button"class="height-48 cancel-event read-more text-center d-block w-100"
                                        data-href = "{{ Crypt::encryptString($eventDetails->event_id) }}"
                                        style="width:100%" id="cancelFormBtn">Cancel</button>
                                    <button type="submit"
                                        class="height-48 upload-btn read-more text-center d-block w-100" id="saveEvent"
                                        style="width: 100%"
                                        data-ticket-type="{{ $eventDetails->ticket_type }}">Update</button>

                                </span>
                                <div class="modal fade" id="uploadImageModal" tabindex="-1"
                                    aria-labelledby="uploadImageModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" style="max-width: 800px;">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title" id="uploadImageModalLabel">Upload Event
                                                    Image</h2>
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
                                                                id="fileInput" class="filepond event-img-input" />


                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="defaultImagesCategoryWrapper mt-3">
                                                    <!-- Category Tabs -->
                                                    <div class="d-flex">
                                                        <div class="nav flex-column nav-pills me-3" id="v-pills-tab"
                                                            role="tablist" aria-orientation="vertical">
                                                            <button class="nav-link active" id="event_default_banners-tab"
                                                                data-bs-toggle="pill"
                                                                data-bs-target="#event_default_banners" type="button"
                                                                role="tab" aria-controls="event_default_banners"
                                                                aria-selected="true">event_default_banners</button>
                                                            <button class="nav-link" id="event_abc_banner-tab"
                                                                data-bs-toggle="pill" data-bs-target="#event_abc_banner"
                                                                type="button" role="tab"
                                                                aria-controls="event_abc_banner"
                                                                aria-selected="false">event_abc_banner</button>
                                                            <button class="nav-link" id="event_abc1_banner-tab"
                                                                data-bs-toggle="pill" data-bs-target="#event_abc1_banner"
                                                                type="button" role="tab"
                                                                aria-controls="event_abc1_banner"
                                                                aria-selected="false">event_abc1_banner</button>
                                                            <!-- Add more categories as needed -->
                                                        </div>

                                                        <div class="tab-content" id="v-pills-tabContent">
                                                            <div class="tab-pane fade show active"
                                                                id="event_default_banners" role="tabpanel"
                                                                aria-labelledby="event_default_banners-tab">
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
                                                            <div class="tab-pane fade" id="event_abc_banner"
                                                                role="tabpanel" aria-labelledby="event_abc_banner-tab">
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
                                                            <div class="tab-pane fade" id="event_abc1_banner"
                                                                role="tabpanel" aria-labelledby="event_abc1_banner-tab">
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
                                            <input type="hidden" name="event_banner_folder"
                                                value="event_default_banners" id="event_banner_folder">
                                            <input type="hidden" name="is_initial_banner" value="true"
                                                id="is_initial_banner">
                                        </div>
                                    </div>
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
    {{-- timing validations custom devd --}}
    <script>
        function validateDateTime(changedField) {
            let startInput = document.getElementById("event_start_timing");
            let endInput = document.getElementById("event_end_timing");
            let errorMessage = document.getElementById("error-message");

            let now = new Date().toISOString().slice(0, 16); // Get current datetime in 'YYYY-MM-DDTHH:MM' format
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

                    if (changedField === 'start') {
                        startInput.value = ""; // Reset invalid start time
                    } else {
                        endInput.value = ""; // Reset invalid end time
                    }
                } else {
                    errorMessage.style.display = "none";
                }
            }

            // Restrict selectable end times if start time is selected
            if (changedField === 'start' && start) {
                endInput.min = start;
            }

            // Restrict selectable start times if end time is selected
            if (changedField === 'end' && end) {
                startInput.max = end;
            }
        }

        // Set minimum values on page load
        window.onload = function() {
            let now = new Date().toISOString().slice(0, 16);
            document.getElementById("event_start_timing").min = now;
            document.getElementById("event_end_timing").min = now;
        };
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
                vLink.addClass('d-block');
            }
        }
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
            // applyThemeSettings();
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
        // Set the initial file with FilePond.setOptions after initialization
        pond.setOptions({
            files: [{
                source: "{{ asset('assets/event_images/' . $eventDetails->event_banner_folder . '/' . $eventDetails->event_banner) }}"
            }]
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#cancelFormBtn').on('click', function(e) {
                e.preventDefault();
                var id = $(this).data('href');
                // console.log(id);
                window.location.href = window.location.origin +
                    "/events/manage-event/" + id;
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
            console.log(formData);

            function submitForm(formData) {
                console.log('devd', formData);
                $.ajax({
                    type: "post",
                    url: "{{ route('update_event', ['eventId' => $eventDetails->event_id]) }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);
                        if (response.status == 200) {
                            
                                window.location.href = window.location.origin +
                                    "/events/event-lists?successfullyUpdated=1";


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
            // console.log("auto function")
            $('#saveEvent').data('ticket-type', ticketType)
            if (ticketType === 'Paid') {
                $('#priceForm').removeClass('d-none');
                $('#priceForm').addClass('d-flex');
                $('#approvalToggle').prop('disabled', true).prop('checked', false);

                // Add a tooltip
                $('#approvalToggle').after('<span class="tooltip-text">This option is disabled</span>');
            } else {
                $('#priceForm').addClass('d-none');
                $('#priceForm').removeClass('d-flex');
                $('#approvalToggle').attr('disabled', false);
                $('.tooltip-text').remove();
            }
        }
    </script>
    <script>
        function showTimeZone() {
            $('#dropdown-options').toggleClass('d-none');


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

    {{-- @if ($eventDetails->ticket_type == 'Paid')
        <script>
            window.onload = function() {
                changeTicketType("Paid");
            };
        </script>
    @endif --}}
@endsection
