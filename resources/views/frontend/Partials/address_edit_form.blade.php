<div id="edit-address-form">
    <div class="justify-content-center">
        <h3>Edit Address</h3>
    </div>
    <div class="modal-body p-4 text-center">
        <div class="mt-4 text-center">
            <form class="contact__form aos-init aos-animate" id="editAddressForm" method="post" data-aos="fade-up"
                data-aos-duration="1600" action="">
                @csrf
                <div class="row">
                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="text" name="u_name" id="edit_name" class="form-control" required=""
                                data-error="Please enter your name" placeholder="Your Name">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="number" name="ph_number" id="edit_pnumber" class="form-control" required=""
                                data-error="Please enter your mobile number" placeholder="10-digit mobile number">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="number" name="pincode" id="edit_pincode" required=""
                                data-error="Please enter your pincode" class="form-control" placeholder="Pincode">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="text" name="locality" id="edit_locality" class="form-control" required=""
                                data-error="Please enter your Locality" placeholder="Locality">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-12 col-md-12">
                        <div class="form-group">
                            <textarea name="areaStreet" class="form-control" id="edit_areaStreet" cols="30" rows="4" required=""
                                data-error="Write Address " placeholder="Address (area and street)"></textarea>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="text" name="districtCT" id="edit_district" class="form-control"
                                required="" data-error="Please enter City/District/Town"
                                placeholder="City/District/Town">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="email" name="email" id="edit_email" class="form-control" required=""
                                data-error="Please enter your email" placeholder="Your Email">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="text" name="landMark" id="edit_landMark"
                                data-error="Please enter your landmark" class="form-control"
                                placeholder="Landmark(Optional) ">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>

                    <div class="contact-form-col mt-4 col-lg-6 col-sm-6">
                        <div class="form-group">
                            <input type="text" name="alt_phone" id="edit_alt_phone_number" class="form-control"
                                data-error="Please enter your subject" placeholder="Alternate Phone number(optional)">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    {{-- hidden field to store id --}}
                    <input type="text" id="addIdHidden" data-add-id=0 hidden>

                    <div class="McjNgr mt-4">
                        <p class="EcJ375">Address Type</p>
                        <div class="VqFmfV">
                            <div class="d-flex">
                                <label for="HOME" class="VKzPTL d-flex justify-content-start align-items-center ">
                                    <input type="radio" class="zGVBds" name="addressType" readonly=""
                                        id="edit_HOME" value="Home">

                                    <div class="VTUEC-"><span>Home (All day delivery)</span>
                                    </div>
                                </label>
                                <label for="WORK" class="VKzPTL d-flex justify-content-start align-items-center">
                                    <input type="radio" class="zGVBds" name="addressType" readonly=""
                                        id="edit_WORK" value="Work">

                                    <div class="VTUEC-"><span>Work (Delivery between 10 AM - 5
                                            PM)</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="contact-form-col mt-4 col-lg-12 col-md-12">
                        <button type="submit" id="editAddressBtn" onclick="editAddressMethod()"
                            class="default-btn submit-d-adrress icon four">
                            Update Address Details
                        </button>
                        <button type="button" class="cancle-address-form fs-6 ms-3" onclick="cancelEditAddress()">
                            Cancel
                        </button>
                    </div>
                    <!-- Start Form Message -->
                    <div class="col-12">
                        <div class="text-center alert alert-success successform contact__msg" role="alert">
                            Your address was sent successfully.
                        </div>
                    </div>
                    <!-- End Form Message -->
                </div>
            </form>
        </div>
    </div>
</div>
