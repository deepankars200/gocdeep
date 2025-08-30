@extends('frontend.layout.master_layout')
@section('main-content')
    <div class="container">
        <div class="card" style="margin-bottom:20px; width: 25% ; border: 1px solid rgb(136, 205, 244);color: #878787; ">
            <div class="card-body d-flex">
                <img class="_3X2gOt mr-3" height="50px" width="50px"
                    src="https://static-assets-web.flixcart.com/fk-p-linchpin-web/fk-cp-zion/img/profile-pic-male_4811a1.svg"
                    alt="Profile Pic" />
                <div>
                    <div style="margin-left: 10px">Hello,</div>
                    <div style="margin-left: 10px">{{ Auth::user()->name }}</div>
                </div>
            </div>
        </div>

        <div class="first d-flex">
            <div class="tab">
                <h3 class="tablinks" onclick="openCity(event, 'order')">
                    <i class="bi bi-bag-fill" style="float: left; font-size: 15px"></i>
                    <span style="margin-left: 10px">My Orders</span>
                    <i class="bi bi-arrow-right" style="float: right; font-size: 15px"></i>
                </h3>

                <h3 class="tablinks" onclick="toggleSettings1(event)">
                    <i class="bi bi-gear-fill"
                        style="float: left; font-size: 15px; padding-right: 8px; margin-top: 1px;"></i>
                    <span>Account Settings</span>
                    <i id="toggleIcon" class="bi bi-caret-down-fill" style="float: right;font-size: 15px;"></i>
                </h3>
                <h4 class="tablinks1 first" onclick="openCity(event, 'info')" id="defaultOpen">
                    Profile information
                </h4>
                <h4 class="tablinks1 first" onclick="openCity(event, 'address')">
                    Manage Addresses
                </h4>
                <h4 class="tablinks1 first" onclick="openCity(event, 'pan')">
                    Pancard Information
                </h4>

                <script>
                    function toggleSettings1(event) {
                        $(".first").toggle();
                        $("#toggleIcon").toggleId("#toggleIcon");
                    }
                </script>

                <h3 class="tablinks" onclick="toggleSettings2(event)">
                    <i class="bi bi-credit-card-fill" style="float: left; font-size: 15px;margin-top: 1px;"></i>
                    <span style="margin-left: 10px">Payments</span>
                    <i id="toggleIcon1" class="bi bi-caret-down-fill" style="float: right"></i>
                </h3>
                <h4 class="tablinks1 first2" onclick="openCity(event, 'giftcards')">
                    Gift Cards
                </h4>
                <h4 class="tablinks1 first2" onclick="openCity(event, 'savedupi')">
                    Saved Upi
                </h4>
                <h4 class="tablinks1 first2" onclick="openCity(event, 'savedcard')">
                    Saved card
                </h4>

                <script>
                    function toggleSettings2(event) {
                        $(".first2").toggle();
                        $("#toggleIcon1").toggleId("#toggleIcon1");
                    }
                </script>

                <h3 class="tablinks" onclick="toggleSettings3(event)">
                    <i class="bi bi-person-rolodex" style="float: left; font-size: 15px"></i>
                    <span style="margin-left: 10px">My Stuff</span>
                    <i id="toggleIcon2" class="bi bi-caret-down-fill" style="float: right"></i>
                </h3>
                <h4 class="tablinks1 first3" onclick="openCity(event, 'Mycoupon')">
                    My Coupons
                </h4>
                <h4 class="tablinks1 first3" onclick="openCity(event, 'Myreviews')">
                    My Reviews & Ratings
                </h4>
                <h4 class="tablinks1 first3" onclick="openCity(event, 'Mynoti')">
                    All Notifications
                </h4>
                <h4 class="tablinks1 first3" id="user_wish_list" onclick="openCity(event, 'Mywish')">
                    My Wishlist
                </h4>
                <script>
                    function toggleSettings3(event) {
                        $(".first3").toggle();
                        $("#toggleIcon2").toggleId("#toggleIcon2");
                    }
                </script>
                <hr>
                <h3 class="tablinks1 first4" id="logout" onclick="openCity(event, 'Logout')" style="color: #878787; ">
                    <i class="bi bi-box-arrow-right"
                        style="float: left; font-size: 15px; padding-right: 10px; color:#007bff"></i>
                    Logout

                </h3>
                <div class="_3E8aIl _75hv9L">

                </div>
            </div>
        </div>
    </div>
    <div class="second" style="display: flex">
        <div class="container">
            <div id="order" class="tabcontent">
                <div class="card mt-4" class="tabcontent card"
                    style="
                border: 1px solid #88cdf4;
                margin-left: 10px;
                margin-bottom: 20px; ">
                    <div class="profile m-3">
                        <span id="pro">No Order</span>
                    </div>
                </div>
            </div>

            <div id="info" class="tabcontent card"
                style="
          border: 1px solid #88cdf4;
          margin-left: 10px;
          margin-bottom: 20px;
        ">
                <div class="_3c8nMP">
                    <div class="profile">
                        <span id="pro">Profile Information</span>
                    </div>
                    <div class="JLGkw1">
                        <div class="row justify-content-center">
                            <div class="col-md-8" style="width: 100%;">
                                <div class="card edit-form"
                                    style="background-color: #fff; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1); padding: 30px; ">

                                    <h5 class="_3q7S5O">Edit Personal Information</h5>

                                    <div class="card-body">
                                        <form id="editForm">
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" class="form-control" id="name"
                                                    value="{{ Auth::user()->name }}" readonly
                                                    style="border: 1px solid #ccc; border-radius: 5px; padding: 8px; margin-bottom: 15px; width: 100%;">
                                            </div>
                                            <div class="mb-3">
                                                <label for="gender" class="form-label">Gender</label>
                                                <select class="form-select" id="gender"
                                                    style="border: 1px solid #ccc; border-radius: 5px; padding: 8px; margin-bottom: 15px; width: 100%;">
                                                    <option value="male" selected>Male</option>
                                                    <option value="female">Female</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email"
                                                    value="{{ Auth::user()->email }}" readonly
                                                    style="border: 1px solid #ccc; border-radius: 5px; padding: 8px; margin-bottom: 15px; width: 100%;">
                                            </div>
                                            <div class="mb-3">
                                                <label for="mobile" class="form-label">Mobile</label>
                                                <input type="tel" class="form-control" id="mobile"
                                                    value="{{ Auth::user()->phone }}"
                                                    style="border: 1px solid #ccc; border-radius: 5px; padding: 8px; margin-bottom: 15px; width: 100%;">
                                            </div>
                                            <div class="text-end mt-2">
                                                <button type="button" class="btn btn-primary edit-fields">Edit</button>
                                                <button type="button"
                                                    class="btn btn-secondary save-fields d-none">Save</button>
                                                <button type="button"
                                                    class="btn btn-danger cancel-fields d-none">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="_2Q9A4t _3cEzE7">
                        <div class="_2PTLbk">FAQs</div>
                        <div>
                            <h4 id="what-happens-when-i-update-my-email-address-or-mobile-number-">
                                What happens when I update my email address (or mobile
                                number)?
                            </h4>
                            <p>
                                Your login email id (or mobile number) changes, likewise.
                                You'll receive all your account related communication on your
                                updated email address (or mobile number).
                            </p>
                            <h4 id="when-will-my-flipkart-account-be-updated-with-the-new-email-address-or-mobile-number-">
                                When will my Godsownchild account be updated with the new
                                email address (or mobile number)?
                            </h4>
                            <p>
                                It happens as soon as you confirm the verification code sent
                                to your email (or mobile) and save the changes.
                            </p>
                            <h4
                                id="what-happens-to-my-existing-flipkart-account-when-i-update-my-email-address-or-mobile-number-">
                                What happens to my existing Godsownchild account when I update
                                my email address (or mobile number)?
                            </h4>
                            <p>
                                Updating your email address (or mobile number) doesn't
                                invalidate your account. Your account remains fully
                                functional. You'll continue seeing your Order history, saved
                                information and personal details.
                            </p>
                            <h4 id="does-my-seller-account-get-affected-when-i-update-my-email-address-">
                                Does my Seller account get affected when I update my email
                                address?
                            </h4>
                            <p>
                                Godsownchild has a 'single sign-on' policy. Any changes will
                                reflect in your Seller account also.
                            </p>
                        </div>
                    </div>
                <div class="_3W6jk-">Deactivate Account</div>

                </div>
            </div>

            <div id="address" class="tabcontent card"
                style="
        border: 1px solid #88cdf4;
        margin-left: 10px;
        margin-bottom: 20px; ">
                <div class="_3E8aIl _3F7kj3">
                    <span class="_3q7S5O">Manage Addresses</span>
                    <div>
                        <div class="qkYgWG">
                            <div>
                                <div style="text-align: center; margin: 5px">
                                    <button
                                        style="
                      padding: 10px 20px;
                      font-size: 16px;
                      background-color:#88cdf4;
                      color: white;
                      border: none;
                      cursor: pointer;
                      border-radius: 5px; "
                                        id="addAddressBtn">
                                        ADD A NEW ADDRESS
                                    </button>
                                </div>
                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                <script>
                                    $(document).ready(function() {
                                        $("#addAddressBtn").click(function() {
                                            $("#addAddressModal").css("display", "block");
                                        });

                                        $("#closeModal").click(function() {
                                            $("#addAddressModal").css("display", "none");
                                        });

                                        $(".cancel").click(function() {
                                            $("#addAddressModal").css("display", "none");
                                        });

                                        $("#cancelBtn").click(function() {
                                            $("#addAddressModal").css("display", "none");
                                        });
                                    });
                                </script>
                                <div id="addAddressModal" class="modal"
                                    style="
                    display: none;
                    position: fixed;
                    z-index: 1;
                    left: 0;
                    top: 0;
                    width: 100%;
                    height: 100%;
                    overflow: auto;
                    background-color: rgba(0, 0, 0, 0.4);
                  ">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title">Add a New Address</h2>
                                                <button type="button" id="cancelBtn" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="addressForm">
                                                    <label for="name" class="form-label">Name:</label>
                                                    <input type="text" id="name" name="name"
                                                        class="form-control" required />

                                                    <label for="mobile" class="form-label">10-digit mobile
                                                        number:</label>
                                                    <input type="tel" id="mobile" name="mobile"
                                                        pattern="[0-9]{10}" class="form-control" required />

                                                    <label for="pincode" class="form-label">Pincode:</label>
                                                    <input type="text" id="pincode" name="pincode"
                                                        class="form-control" required />

                                                    <label for="locality" class="form-label">Locality:</label>
                                                    <input type="text" id="locality" name="locality"
                                                        class="form-control" required />

                                                    <label for="address" class="form-label">Address (Area and
                                                        Street):</label>
                                                    <input type="text" id="address" name="address"
                                                        class="form-control" required />

                                                    <label for="city" class="form-label">City/District/Town:</label>
                                                    <input type="text" id="city" name="city"
                                                        class="form-control" required />

                                                    <label for="state" class="form-label">State:</label>
                                                    <select id="state" name="state" class="form-select" required>
                                                        <option value="" disabled selected>
                                                            --Select State--
                                                        </option>
                                                        <option value="state1">State 1</option>
                                                        <option value="state2">State 2</option>
                                                        <option value="state3">State 3</option>
                                                    </select>

                                                    <label for="landmark" class="form-label">Landmark
                                                        (Optional):</label>
                                                    <input type="text" id="landmark" name="landmark"
                                                        class="form-control" />

                                                    <label for="alternatePhone" class="form-label">Alternate Phone
                                                        (Optional):</label>
                                                    <input type="tel" id="alternatePhone" name="alternatePhone"
                                                        pattern="[0-9]{10}" class="form-control" />

                                                    <label for="addressType" class="form-label">Address Type:</label>
                                                    <select id="addressType" name="addressType" class="form-select"
                                                        required>
                                                        <option value="home">Home</option>
                                                        <option value="work">Work</option>
                                                    </select>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-success">
                                                    SAVE
                                                </button>
                                                <button type="button" id="cancelBtn" class="btn btn-danger"
                                                    data-bs-dismiss="modal">
                                                    CANCEL
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div>

                            <div class="_1CeZIA">
                                <div class="_26SF1Q">
                                    <div class="umgxnI">
                                        <div class="dpjmKp">
                                            <img
                                                src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjE2IiB2aWV3Qm94PSIwIDAgNCAxNiI+CiAgICA8ZyBmaWxsPSIjODc4Nzg3IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPgogICAgICAgIDxjaXJjbGUgY3g9IjIiIGN5PSIyIiByPSIyIi8+CiAgICAgICAgPGNpcmNsZSBjeD0iMiIgY3k9IjgiIHI9IjIiLz4KICAgICAgICA8Y2lyY2xlIGN4PSIyIiBjeT0iMTQiIHI9IjIiLz4KICAgIDwvZz4KPC9zdmc+Cg==" />
                                            <div class="_3E8aIl _1UHYca">
                                                <div class="_16FXBY"><span>Edit</span></div>
                                                <div class="_16FXBY"><span>Delete</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="_2FCIZU">
                                        <span class="_1GczDM">home</span>
                                    </div>
                                    <p class="_2adSi5">
                                        <span class="_3CfVDh">dev</span><span class="_1Z7fmh _3CfVDh">dev</span>
                                    </p>
                                    <span class="_2adSi5 WlNme0">
                                        <span class="_2dQV-8">bbsr</span></span>
                                </div>
                            </div>
                            <div class="_1CeZIA">
                                <div class="_26SF1Q">
                                    <div class="umgxnI">
                                        <div class="dpjmKp">
                                            <img
                                                src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjE2IiB2aWV3Qm94PSIwIDAgNCAxNiI+CiAgICA8ZyBmaWxsPSIjODc4Nzg3IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPgogICAgICAgIDxjaXJjbGUgY3g9IjIiIGN5PSIyIiByPSIyIi8+CiAgICAgICAgPGNpcmNsZSBjeD0iMiIgY3k9IjgiIHI9IjIiLz4KICAgICAgICA8Y2lyY2xlIGN4PSIyIiBjeT0iMTQiIHI9IjIiLz4KICAgIDwvZz4KPC9zdmc+Cg==" />
                                            <div class="_3E8aIl _1UHYca">
                                                <div class="_16FXBY"><span>Edit</span></div>
                                                <div class="_16FXBY"><span>Delete</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="_2FCIZU">
                                        <span class="_1GczDM">HOME</span>
                                    </div>
                                    <p class="_2adSi5">
                                        <span class="_3CfVDh">Dev</span><span class="_1Z7fmh _3CfVDh">8338845496</span>
                                    </p>
                                    <span class="_2adSi5 WlNme0">bbsr <span class="_2dQV-8">751021</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="pan" class="tabcontent card"
                style="border: 1px solid #88cdf4;margin-left: 10px;margin-bottom: 20px;">
                <div class="_3E8aIl _36EkCG">
                    <div>
                        <div class="profile">
                            <span id="pro">Pancard Information</span>
                        </div>
                        <div class="_3lCMLQ">
                            <div>
                                <form autocomplete="off">
                                    <div class="_1Jqgld">
                                        <input type="text" class="_1w3ZZo _2zhU18 _2mFmU7" name="pan"
                                            required="" tabindex="1" value="" /><label for="pan"
                                            class="_1osQq7">PAN Card Number</label>
                                    </div>
                                    <div class="_1Jqgld">
                                        <input type="text" class="_1w3ZZo _2zhU18 _2mFmU7" name="fullName"
                                            required="" tabindex="2" value="" /><label for="fullName"
                                            class="_1osQq7">Full Name</label>
                                    </div>
                                    <div class="_3f7qoW">
                                        <label class="_1Ckee1">Upload PAN Card (Only JPEG file is
                                            allowed)</label><input class="_3xFI80" type="file" id="fileselect"
                                            required="" accept=".jpeg,.jpg" />
                                    </div>
                                    <div class="_1WiSmN">
                                        <label class="_2iDkf8"><input type="checkbox" class="_30VH1S" readonly="" />
                                            <div class="_24_Dny _32asil"></div>
                                            <div class="_3879cV _3cJSy3">
                                                I do hereby declare that PAN furnished/stated above is
                                                correct and belongs to me, registered as an account
                                                holder with www.godsownchild.com. I further declare
                                                that I shall solely be held responsible for the
                                                consequences, in case of any false PAN declaration.
                                            </div>
                                        </label>
                                    </div>
                                    <h3 class="_2KpZ6l _3ExDOB _3dESVI" type="submit">
                                        UPLOAD
                                    </h3>
                                </form>
                                <div class="_10sVx4">
                                    <a href="/pages/terms" target="_blank" rel="noopener noreferrer"
                                        class="_33KWVZ">Read Terms &amp; Conditions of PAN Card Information</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="giftcards" class="tabcontent card"
                style="border: 1px solid #88cdf4;margin-left: 10px;margin-bottom: 20px;">
                <div class="_3E8aIl _3kyhMt">
                    <div>
                        <div class="_2W-h9o">
                            <span class="dcJULu">Godsownchild Gift Card</span><span class="_1aUzGw"><span><span
                                        class="_2o0kH9">Buy a Gift Card</span></span><span><span
                                        id="checkGiftCardBalance">Check Gift Card Balance</span></span></span>
                        </div>
                        <div class="modal fade" id="giftCardModal" tabindex="-1" aria-labelledby="giftCardModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="giftCardModalLabel">
                                            Gift Card Balance
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form>
                                            <div class="mb-3">
                                                <label for="giftCardNumber" class="form-label">Gift Card
                                                    Number</label>
                                                <input type="text" class="form-control" id="giftCardNumber"
                                                    required />
                                            </div>
                                            <div class="mb-3">
                                                <label for="pin" class="form-label">PIN</label>
                                                <input type="password" class="form-control" id="pin" required />
                                            </div>
                                            <button type="submit" class="btn btn-primary">
                                                Check Gift Card Balance
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            document
                                .getElementById("checkGiftCardBalance")
                                .addEventListener("click", function() {
                                    var myModal = new bootstrap.Modal(
                                        document.getElementById("giftCardModal")
                                    );
                                    myModal.show();
                                });
                        </script>
                        <div class="_1Xfh2i" id="addGiftCardButton" style="cursor: pointer"
                            onclick="$('#giftCardModal').css('display', 'block');">
                            <!-- Trigger element -->
                            <div class="text-center">
                                <i class="bi bi-bag-plus-fill"></i>
                                <span id="addGiftCardBtn" style="cursor: pointer;">ADD A GIFT CARD</span>
                            </div>


                            <!-- Modal -->
                            <div class="modal fade" id="addGiftCardModal" tabindex="-1"
                                aria-labelledby="addGiftCardModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class=" text-center">Add A Gift Card</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Gift Card number & PIN are sent to your email inbox</p>
                                            <form id="giftCardForm">
                                                <div class="mb-3">
                                                    <label for="giftCardNumber" class="form-label">Gift Card Number
                                                        *</label>
                                                    <input type="text" class="form-control" id="giftCardNumber"
                                                        required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="pin" class="form-label">PIN *</label>
                                                    <input type="text" class="form-control" id="pin" required>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer d-flex justify-content-center">
                                            <button type="button" class="btn btn-primary" id="addGiftCardSubmitBtn">ADD
                                                GIFT CARD TO ACCOUNT</button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <script>
                            $(document).ready(function() {

                                $('#addGiftCardBtn').click(function() {
                                    $('#addGiftCardModal').modal('show');
                                });

                                $('#addGiftCardSubmitBtn').click(function() {

                                    var giftCardNumber = $('#giftCardNumber').val();
                                    var pin = $('#pin').val();
                                    if (giftCardNumber && pin) {

                                        $('#giftCardForm').submit();

                                        $('#addGiftCardModal').modal('hide');
                                    } else {
                                        alert('Please fill in all required fields.');
                                    }
                                });
                            });
                        </script>


                        <!-- Modal -->
                        <div id="giftCardModal" class="modal"
                            style="
                display: none;
                position: fixed;
                z-index: 1;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0, 0, 0, 0.5);
              "
                            onclick="if (event.target.id === 'giftCardModal') {$('#giftCardModal').css('display', 'none');}">
                            <div class="modal-content"
                                style="
                  background-color: #fefefe;
                  margin: 15% auto;
                  padding: 20px;
                  border: 1px solid #888;
                  width: 80%;
                ">
                                <span class="close"
                                    style="
                    color: #aaaaaa;
                    float: right;
                    font-size: 28px;
                    font-weight: bold;
                    cursor: pointer;
                  "
                                    onclick="$('#giftCardModal').css('display', 'none');">&times;</span>
                                <h2 class="text-center">Add A Gift Card</h2>
                                <p class="text-center">
                                    Gift Card number & PIN are sent to your email inbox
                                </p>
                                <form id="giftCardForm"
                                    onsubmit="event.preventDefault();  $('#giftCardModal').css('display', 'none');">
                                    <div class="form-group">
                                        <label for="giftCardNumber">Gift Card Number:</label>
                                        <input type="text" class="form-control" id="giftCardNumber"
                                            name="giftCardNumber" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="pin">PIN:</label>
                                        <input type="password" class="form-control" id="pin" name="pin"
                                            required />
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mt-3">
                                        <button type="submit" class="btn btn-success">
                                            ADD GIFT CARD TO ACCOUNT
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function() {
                                $("#addGiftCardButton").click(function() {
                                    $("#giftCardModal").css("display", "block");
                                });

                                $(".close").click(function() {
                                    $("#giftCardModal").css("display", "none");
                                });

                                $(window).click(function(event) {
                                    if (event.target.id === "giftCardModal") {
                                        $("#giftCardModal").css("display", "none");
                                    }
                                });

                                $("#giftCardForm").submit(function(event) {
                                    event.preventDefault();

                                    $("#giftCardModal").css("display", "none");
                                });
                            });
                        </script>
                        <div>
                            <div class="h7l2rG">
                                <span class="_1ShqEc" id="">Buy a Godsownchild Gift Card</span>
                                <div class="_19lTC6">
                                    <span class="_3XX8p6">Issued by</span><img src="" height="14" />
                                </div>
                                <div class="Y9tQa0">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab"
                                                data-bs-target="#personal-content" type="button" role="tab"
                                                aria-controls="personal-content" aria-selected="true">
                                                PERSONAL GIFT CARDS
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="corporate-tab" data-bs-toggle="tab"
                                                data-bs-target="#corporate-content" type="button" role="tab"
                                                aria-controls="corporate-content" aria-selected="false">
                                                CORPORATE REQUIREMENTS
                                            </button>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="personal-content" role="tabpanel"
                                            aria-labelledby="personal-tab">
                                            <form method="post" action="/checkout/init?otracker=GiftCard_BuyNow"
                                                class="SHatAd">
                                                <div class="Y2cBJ-"></div>
                                                <div class="_2j4OCl undefined">
                                                    <div class="_1fwqpB">
                                                        <div class="_1r75ws">
                                                            <div>
                                                                <div class="gR0Guz">
                                                                    <div class="_1Jqgld">
                                                                        <input type="text" class="_1w3ZZo _2mFmU7"
                                                                            name="recipient-email[]" required=""
                                                                            tabindex="1" value="" /><label
                                                                            for="recipient-email[]"
                                                                            class="_1osQq7">Receiver’s Email ID
                                                                            *</label>
                                                                    </div>
                                                                </div>
                                                                <div class="gR0Guz">
                                                                    <div class="_1Jqgld">
                                                                        <input type="text" class="_1w3ZZo _2mFmU7"
                                                                            name="recipient-name[]" required=""
                                                                            tabindex="2" value="" /><label
                                                                            for="recipient-name[]"
                                                                            class="_1osQq7">Receiver’s Name *</label>
                                                                    </div>
                                                                </div>
                                                                <div class="gR0Guz">
                                                                    <div class="_33LxRN">
                                                                        <span class="_2-mkho">Card Value in ₹</span>
                                                                        <div class="_1cpOwe _1FyoTA">
                                                                            <select class="_1EDlbo _1FyoTA _3JjjYc"
                                                                                required="" name="voucher-value[]"
                                                                                tabindex="3">
                                                                                <option value="">Select</option>
                                                                                <option value="100">100</option>
                                                                                <option value=" 101">101</option>
                                                                                <option value=" 300">300</option>
                                                                                <option value=" 500">500</option>
                                                                                <option value=" 1000">1000</option>
                                                                                <option value=" 2000">2000</option>
                                                                                <option value=" 2500">2500</option>
                                                                                <option value=" 5000">5000</option>
                                                                                <option value=" 6000">6000</option>
                                                                                <option value=" 7000">7000</option>
                                                                                <option value=" 8000">8000</option>
                                                                                <option value=" 9000">9000</option>
                                                                                <option value=" 10000">
                                                                                    10000
                                                                                </option>
                                                                            </select><span class="_2NY3xT _7mFjR_"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="_3Ub2dL">
                                                                        <div class="_1Jqgld">
                                                                            <input type="text" class="_1w3ZZo _2mFmU7"
                                                                                maxlength="3" name="quantity[]"
                                                                                required="" tabindex="4"
                                                                                value="1" /><label for="quantity[]"
                                                                                class="_1osQq7 -FxG57">No of Cards
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="gR0Guz">
                                                                    <div class="_1Jqgld">
                                                                        <input type="text" class="_1w3ZZo _2mFmU7"
                                                                            name="sender-name[]" tabindex="5"
                                                                            value="" /><label for="sender-name[]"
                                                                            class="_1osQq7">Gifter’s Name
                                                                            (Optional)</label>
                                                                    </div>
                                                                </div>
                                                                <div class="gR0Guz">
                                                                    <div class="_1Jqgld">
                                                                        <textarea class="_1sQQBU _1w3ZZo _2q_D5t" name="message[]" rows="4" cols="10" tabindex="6"
                                                                            maxlength="100"></textarea><label for="message[]"
                                                                            class="_1osQq7">Write a
                                                                            message (Optional, 100
                                                                            characters)</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- HTML for the modal -->
                                                            <div class="modal fade" id="buyGiftCardModal" tabindex="-1"
                                                                aria-labelledby="buyGiftCardModalLabel"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="buyGiftCardModalLabel">
                                                                                Buy Another Gift Card
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="_2j4OCl">
                                                                                <div class="_1fwqpB">
                                                                                    <div class="_1r75ws">
                                                                                        <div>
                                                                                            <div class="gR0Guz">
                                                                                                <div class="_1Jqgld">
                                                                                                    <input type="text"
                                                                                                        class="_1w3ZZo _2mFmU7"
                                                                                                        name="recipient-email[]"
                                                                                                        required=""
                                                                                                        tabindex="1"
                                                                                                        value="" /><label
                                                                                                        for="recipient-email[]"
                                                                                                        class="_1osQq7">Receiver’s
                                                                                                        Email ID
                                                                                                        *</label>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="gR0Guz">
                                                                                                <div class="_1Jqgld">
                                                                                                    <input type="text"
                                                                                                        class="_1w3ZZo _2mFmU7"
                                                                                                        name="recipient-name[]"
                                                                                                        required=""
                                                                                                        tabindex="2"
                                                                                                        value="" /><label
                                                                                                        for="recipient-name[]"
                                                                                                        class="_1osQq7">Receiver’s
                                                                                                        Name *</label>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="gR0Guz">
                                                                                                <div class="_33LxRN">
                                                                                                    <span
                                                                                                        class="_2-mkho">Card
                                                                                                        Value in
                                                                                                        ₹</span>
                                                                                                    <div
                                                                                                        class="_1cpOwe _1FyoTA">
                                                                                                        <select
                                                                                                            class="_1EDlbo _1FyoTA _3JjjYc"
                                                                                                            required=""
                                                                                                            name="voucher-value[]"
                                                                                                            tabindex="3">
                                                                                                            <option
                                                                                                                value="">
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value="100">
                                                                                                                100
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 101">
                                                                                                                101
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 300">
                                                                                                                300
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 500">
                                                                                                                500
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 1000">
                                                                                                                1000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 2000">
                                                                                                                2000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 2500">
                                                                                                                2500
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 5000">
                                                                                                                5000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 6000">
                                                                                                                6000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 7000">
                                                                                                                7000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 8000">
                                                                                                                8000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 9000">
                                                                                                                9000
                                                                                                            </option>
                                                                                                            <option
                                                                                                                value=" 10000">
                                                                                                                10000
                                                                                                            </option>
                                                                                                        </select><span
                                                                                                            class="_2NY3xT _7mFjR_"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="_3Ub2dL">
                                                                                                    <div class="_1Jqgld">
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="_1w3ZZo _2mFmU7"
                                                                                                            maxlength="3"
                                                                                                            name="quantity[]"
                                                                                                            required=""
                                                                                                            tabindex="4"
                                                                                                            value="1" /><label
                                                                                                            for="quantity[]"
                                                                                                            class="_1osQq7 -FxG57">No
                                                                                                            of Cards
                                                                                                        </label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="gR0Guz">
                                                                                                <div class="_1Jqgld">
                                                                                                    <input type="text"
                                                                                                        class="_1w3ZZo _2mFmU7"
                                                                                                        name="sender-name[]"
                                                                                                        tabindex="5"
                                                                                                        value="" /><label
                                                                                                        for="sender-name[]"
                                                                                                        class="_1osQq7">Gifter’s
                                                                                                        Name
                                                                                                        (Optional)</label>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="gR0Guz">
                                                                                                <div class="_1Jqgld">
                                                                                                    <textarea class="_1sQQBU _1w3ZZo _2q_D5t" name="message[]" rows="4" cols="10" tabindex="6"
                                                                                                        maxlength="100"></textarea>
                                                                                                    <label for="message[]"
                                                                                                        class="_1osQq7">Write
                                                                                                        a message
                                                                                                        (Optional, 100
                                                                                                        characters)</label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="_3QtP-B">
                                                                                        <img src=""
                                                                                            class="_2eHODb" />
                                                                                        <div class="-Bkray">
                                                                                            <span class="kRLxBu">Gift
                                                                                                Card Value</span>₹0
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <form>
                                                                                <div class="mb-3">
                                                                                    <label for="giftCardAmount"
                                                                                        class="form-label">Gift Card
                                                                                        Amount</label>
                                                                                    <button type="button"
                                                                                        class="btn btn-primary w-100"
                                                                                        style="
                                              background-color: #007bff;
                                              border-color: #007bff;
                                              color: #ffffff;
                                            ">
                                                                                        Buy
                                                                                    </button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">
                                                                                Close
                                                                            </button>
                                                                            <button type="button"
                                                                                class="btn btn-primary">
                                                                                Buy
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- HTML for the 'Buy Another Gift Card' link -->
                                                            <div class="_1DUQYm" id="buyGiftCardLink">
                                                                <span class="HJoZhD">
                                                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIiIGhlaWdodD0iMTIiIHZpZXdCb3g9IjAgMCAxMiAxMiIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGZpbGw9IiMyMTc1RkYiIGQ9Ik0xMS4yNSA2Ljc1aC00LjV2NC41aC0xLjV2LTQuNUguNzV2LTEuNWg0LjVWLjc1aDEuNXY0LjVoNC41Ii8+PHBhdGggZD0iTS0zLTNoMTh2MThILTMiLz48L2c+PC9zdmc+"
                                                                        height="14" width="14" />
                                                                </span>
                                                                Buy Another Gift Card
                                                            </div>

                                                            <!-- JavaScript to handle modal opening -->
                                                            <script>
                                                                document.addEventListener(
                                                                    "DOMContentLoaded",
                                                                    function() {
                                                                        const buyGiftCardLink =
                                                                            document.getElementById(
                                                                                "buyGiftCardLink"
                                                                            );
                                                                        const buyGiftCardModal =
                                                                            new bootstrap.Modal(
                                                                                document.getElementById(
                                                                                    "buyGiftCardModal"
                                                                                )
                                                                            );

                                                                        buyGiftCardLink.addEventListener(
                                                                            "click",
                                                                            function() {
                                                                                buyGiftCardModal.show();
                                                                            }
                                                                        );
                                                                    }
                                                                );
                                                            </script>
                                                        </div>
                                                        <div class="_3QtP-B">
                                                            <img src="https://cdn-icons-png.freepik.com/512/2611/2611083.png"
                                                                class="_2eHODb" />
                                                            <div class="-Bkray">
                                                                <span class="kRLxBu"></span>₹0
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="_3FJiTs">
                                                    <input type="hidden" name="domain" value="egv" /><button
                                                        class="_2KpZ6l _31Tl2i _3AWRsL" type="submit" tabindex="7">
                                                        BUY GIFT CARD FOR<span class="_3zg_-W">₹0</span>
                                                    </button>
                                                    <div class="_25c2lM"></div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="corporate-content" role="tabpanel"
                                            aria-labelledby="corporate-tab">
                                            <form>
                                                <div class="_2DIHZy">
                                                    <div class="_100_L_">
                                                        Buy Flipkart Gift Cards for Businesses
                                                    </div>
                                                    <div class="_1zOD8P"></div>
                                                    <div>
                                                        <div class="uTAKAJ">
                                                            <div class="_31gxMA _1Jqgld">
                                                                <input type="text" class="_1w3ZZo _2mFmU7"
                                                                    name="firstName" required="" tabindex="1"
                                                                    value="" /><label for="firstName"
                                                                    class="_1osQq7">First Name *</label>
                                                            </div>
                                                            <div class="_31gxMA _1Jqgld">
                                                                <input type="text" class="_1w3ZZo _2mFmU7"
                                                                    name="lastName" tabindex="2"
                                                                    value="" /><label for="lastName"
                                                                    class="_1osQq7">Last Name (Optional)</label>
                                                            </div>
                                                        </div>
                                                        <div class="uTAKAJ">
                                                            <div class="_31gxMA _1Jqgld">
                                                                <input type="text" class="_1w3ZZo _2mFmU7"
                                                                    name="mobile" required="" tabindex="3"
                                                                    maxlength="10" value="" /><label for="mobile"
                                                                    class="_1osQq7">Mobile Number
                                                                    *</label>
                                                            </div>
                                                            <div class="_31gxMA _1Jqgld">
                                                                <input type="text" class="_1w3ZZo _2mFmU7"
                                                                    name="email" required="" tabindex="4"
                                                                    value="" /><label for="email"
                                                                    class="_1osQq7">Email ID *</label>
                                                            </div>
                                                        </div>
                                                        <div class="uTAKAJ">
                                                            <div>
                                                                <div class="_1IvhRv">
                                                                    <span class="YTCjuJ">Location *</span>
                                                                    <div class="_1cpOwe _32DTB4">
                                                                        <select class="_1EDlbo _32DTB4 _2zW5MQ"
                                                                            required="" tabindex="3">
                                                                            <option value="">--None--</option>
                                                                            <option value="Andaman and Nicobar Islands">
                                                                                Andaman and Nicobar Islands
                                                                            </option>
                                                                            <option value="Andhra Pradesh">
                                                                                Andhra Pradesh
                                                                            </option>
                                                                            <option value="Arunachal Pradesh">
                                                                                Arunachal Pradesh
                                                                            </option>
                                                                            <option value="Assam">Assam</option>
                                                                            <option value="Bihar">Bihar</option>
                                                                            <option value="Chandigarh">
                                                                                Chandigarh
                                                                            </option>
                                                                            <option value="Chhattisgarh">
                                                                                Chhattisgarh
                                                                            </option>
                                                                            <option value="Dadra and Nagar Haveli">
                                                                                Dadra and Nagar Haveli
                                                                            </option>
                                                                            <option value="Daman and Diu">
                                                                                Daman and Diu
                                                                            </option>
                                                                            <option value="Delhi">Delhi</option>
                                                                            <option value="Goa">Goa</option>
                                                                            <option value="Gujarat">Gujarat</option>
                                                                            <option value="Haryana">Haryana</option>
                                                                            <option value="Himachal Pradesh">
                                                                                Himachal Pradesh
                                                                            </option>
                                                                            <option value="Jammu and Kashmir">
                                                                                Jammu and Kashmir
                                                                            </option>
                                                                            <option value="Jharkhand">
                                                                                Jharkhand
                                                                            </option>
                                                                            <option value="Karnataka">
                                                                                Karnataka
                                                                            </option>
                                                                            <option value="Kerala">Kerala</option>
                                                                            <option value="Lakshadweep">
                                                                                Lakshadweep
                                                                            </option>
                                                                            <option value="Madhya Pradesh">
                                                                                Madhya Pradesh
                                                                            </option>
                                                                            <option value="Maharashtra">
                                                                                Maharashtra
                                                                            </option>
                                                                            <option value="Manipur">Manipur</option>
                                                                            <option value="Meghalaya">
                                                                                Meghalaya
                                                                            </option>
                                                                            <option value="Mizoram">Mizoram</option>
                                                                            <option value="Nagaland">
                                                                                Nagaland
                                                                            </option>
                                                                            <option value="Odisha">Odisha</option>
                                                                            <option value="Puducherry">
                                                                                Puducherry
                                                                            </option>
                                                                            <option value="Punjab">Punjab</option>
                                                                            <option value="Rajasthan">
                                                                                Rajasthan
                                                                            </option>
                                                                            <option value="Sikkim">Sikkim</option>
                                                                            <option value="Tamil Nadu">
                                                                                Tamil Nadu
                                                                            </option>
                                                                            <option value="Telangana">
                                                                                Telangana
                                                                            </option>
                                                                            <option value="Tripura">Tripura</option>
                                                                            <option value="Uttar Pradesh">
                                                                                Uttar Pradesh
                                                                            </option>
                                                                            <option value="Uttarakhand">
                                                                                Uttarakhand
                                                                            </option>
                                                                            <option value="West Bengal">
                                                                                West Bengal
                                                                            </option>
                                                                        </select><span class="_2NY3xT TRgCKD"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="_31gxMA _1Jqgld">
                                                                <input type="text" class="_1w3ZZo _2mFmU7"
                                                                    name="company" tabindex="5" value="" /><label
                                                                    for="company" class="_1osQq7">Company Name</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="_3Gnw0Q">
                                                        <div class="ysm-S3">Need Help?</div>
                                                        <div class="_2XX4_b">
                                                            Have Flipkart Gift Card related queries ?
                                                            <a href="/s/contact" class="WstjIb">Contact Us</a>
                                                        </div>
                                                        <div class="_2XX4_b">
                                                            Bulk sale enquiries can be send to
                                                            <a href="mailto:egvmarketing@flipkart.com"
                                                                class="WstjIb">godsownchild.com</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="_3FJiTs">
                                                    <button class="_2KpZ6l _31Tl2i _3AWRsL" type="button"
                                                        tabindex="7">
                                                        SUBMIT DETAILS
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="_3ebgDU">
                            <div class="_2Q9A4t">
                                <div class="_2PTLbk">FAQs</div>
                                <div>
                                    <p>
                                        <strong>How do I buy / gift a Godsownchild Gift Card?</strong>
                                    </p>
                                    <ol>
                                        <li>
                                            <p>
                                                Enter the name and email address of the person you
                                                want to send the Godsownchild Gift Card to.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                Select the value of the card you would like to
                                                purchase, then click 'Proceed To Pay'.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                You'll now see the payment options. You can pay by
                                                Credit Card / Debit Card / ATM Card / Netbanking.
                                                Proceed to pay using your preferred choice. If you
                                                need to make any changes to the Gift Card value, you
                                                can always click 'Edit' to modify it.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                Complete the checkout process to receive an email with
                                                the Gift Card details.
                                            </p>
                                        </li>
                                    </ol>
                                    <p>
                                        <strong>How do I pay with a Godsownchild Gift Card?</strong>
                                    </p>
                                    <ol>
                                        <li>
                                            <p>
                                                Go to flipkart.com and select the items you want to
                                                purchase. When you are ready to checkout, click
                                                'Proceed To Pay'.
                                            </p>
                                        </li>
                                        <li>
                                            <p>Select the 'Pay By Gift Card' option.</p>
                                        </li>
                                        <li>
                                            <p>
                                                Enter your 16-digit gift card number and the
                                                corresponding 6-digit PIN number when prompted.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                If the Gift Card value doesn't cover your Order total,
                                                you will be prompted to select an additional payment
                                                method.
                                            </p>
                                            <p>
                                                NOTE: Funds will be deducted from your Godsownchild
                                                Gift Card when you place your order. In case of any
                                                adjustment or cancellation at a later stage, we will
                                                credit the refund back to your Gift Card.
                                            </p>
                                        </li>
                                    </ol>
                                    <p>
                                        <strong>Does my Godsownchild Gift Card expire?</strong>
                                    </p>
                                    <p>
                                        All Godsownchild Gift Cards expire 1 year from the date of
                                        their creation.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <a href="/pages/giftcard-faq" target="_blank" rel="noopener noreferrer" class="_11OerL">View
                            all FAQs<img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNiIgaGVpZ2h0PSIxMCIgdmlld0JveD0iMCAwIDYgMTAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHRpdGxlPjEwMzc0NDBFLTZGNDYtNDc5MS1CRkUxLTczQzczMEI2RTU0NTwvdGl0bGU+PHBhdGggZD0iTTEuMiAxTDQgNSAxIDkiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlPSIjMDI3Q0Q1IiBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPjwvc3ZnPg=="
                                class="_1V2hc2" /></a>
                        <div>
                            <div class="_2fIZqM">Terms &amp; Conditions</div>
                            <div class="_1LJS6T">
                                <div class="_2NKhZn">
                                    <ol>
                                        <li>
                                            Godsownchild Gift Cards (“GCs” or “Gift Cards”) are
                                            issued by Qwikcilver Solutions Pvt. Ltd. ('Qwikcilver')
                                            which is a private limited company incorporated under
                                            the laws of India, and is authorized by the Reserve Bank
                                            of India ('RBI') to issue such Gift Cards.
                                        </li>
                                        <li>
                                            The Gift Cards can be redeemed online against Sellers
                                            listed on www.flipkart.com or Godsownchild Mobile App or
                                            Godsownchild m-site ('Platform') only.
                                        </li>
                                        <li>
                                            Gift Cards can be purchased on www.flipkart.com or
                                            Godsownchild Mobile App using the following payment
                                            modes only - Credit Card, Debit Card and Net Banking.
                                        </li>
                                        <li>
                                            Gift Cards can be redeemed by selecting the payment mode
                                            as Gift Card.
                                        </li>
                                        <li>
                                            Gift Cards cannot be used to purchase other Godsownchild
                                            Gift Cards or Godsownchild First subscriptions.
                                        </li>
                                        <li>
                                            Gift Cards cannot be used to make bulk purchases on the
                                            Platform.
                                        </li>
                                        <li>
                                            If the order value exceeds the Gift Card amount, the
                                            balance must be paid by Credit Card/Debit Card/Internet
                                            Banking. The Cash on Delivery payment option cannot be
                                            used to pay the balance amount.
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <a href="/pages/giftcard-tnc" target="_blank" rel="noopener noreferrer" class="_11OerL">View
                            all T&amp;Cs<img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNiIgaGVpZ2h0PSIxMCIgdmlld0JveD0iMCAwIDYgMTAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHRpdGxlPjEwMzc0NDBFLTZGNDYtNDc5MS1CRkUxLTczQzczMEI2RTU0NTwvdGl0bGU+PHBhdGggZD0iTTEuMiAxTDQgNSAxIDkiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlPSIjMDI3Q0Q1IiBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPjwvc3ZnPg=="
                                class="_1V2hc2" /></a>
                    </div>
                </div>
            </div>
            <div id="savedupi" class="tabcontent card"
                style="
          border: 1px solid #88cdf4;
          margin-left: 10px;
          margin-bottom: 20px;
        ">
                <div class="_2N3w96">
                    <div class="profile">
                        <span id="pro">Manage Saved Upi</span>
                    </div>
                    <div>
                        <div class="modal fade" id="deleteConfirmationModal" tabindex="-1"
                            aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteConfirmationModalLabel">
                                            Delete Item?
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete this item?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            No
                                        </button>
                                        <button type="button" class="btn btn-danger" id="confirmDelete">
                                            Yes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Your existing HTML content -->
                        <div class="_1LCs2w">
                            <div>
                                <div class="FNL0bn">
                                    <div class="Bv11UC _2GI1Le">
                                        <span class="">
                                            <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMiIgaGVpZ2h0PSIxNiIgdmlld0JveD0iMCAwIDEyIDE2Ij4KICAgIDxnIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+CiAgICAgICAgPHBhdGggZD0iTS0xLjUuNWgxNXYxNWgtMTV6Ii8+CiAgICAgICAgPHBhdGggZmlsbD0iI0MyQzJDMiIgZmlsbC1ydWxlPSJub256ZXJvIiBkPSJNMSAxMy44MzNjMCAuOTE3Ljc1IDEuNjY3IDEuNjY3IDEuNjY3aDYuNjY2Yy45MTcgMCAxLjY2Ny0uNzUgMS42NjctMS42Njd2LTEwSDF2MTB6bTEwLjgzMy0xMi41SDguOTE3TDguMDgzLjVIMy45MTdsLS44MzQuODMzSC4xNjdWM2gxMS42NjZWMS4zMzN6Ii8+CiAgICA8L2c+Cjwvc3ZnPgo="
                                                class="_2Nq6Qc" />
                                        </span>
                                    </div>
                                </div>
                                <div class="_1oQ_6n">UPI ID</div>
                            </div>
                            <div><span class="_2Twb11">8093238875@PAYTM</span></div>
                        </div>
                        <script>
                            $(document).ready(function() {
                                $("._2Nq6Qc").click(function() {
                                    $("#deleteConfirmationModal").modal("show");
                                });

                                $("#confirmDelete").click(function() {
                                    console.log("Item deleted.");
                                    $("#deleteConfirmationModal").modal("hide");
                                });
                            });
                        </script>
                    </div>
                    <div class="_2Q9A4t _11GsVD">
                        <div class="_2PTLbk">FAQs</div>
                        <div>
                            <p>
                                <strong>Why is my UPI being saved on Godsownchild?</strong>
                            </p>
                            <p>
                                It's quicker. You can save the hassle of typing in the
                                complete UPI information every time you shop at Godsownchild
                                by saving your UPI details. You can make your payment by
                                selecting the saved UPI ID of your choice at checkout. While
                                this is obviously faster, it is also very secure.
                            </p>
                            <p>
                                <strong>Is it safe to save my UPI on Godsownchild?</strong>
                            </p>
                            <p>
                                Absolutely. Your UPI ID information is 100 percent safe with
                                us. UPI ID details are non PCI compliant and are non
                                confidential data.
                            </p>
                            <p>
                                <strong>What all UPI information does Godsownchild store?</strong>
                            </p>
                            <p>
                                Godsownchild only stores UPI ID and payment provider details.
                                We do not store UPI PIN/MPIN.
                            </p>
                            <p><strong>Can I delete my saved UPI?</strong></p>
                            <p>Yes, you can delete your UPI ID at any given time.</p>
                        </div>
                    </div>
                    <a href="/pages/savedvpa-faq" target="_blank" rel="noopener noreferrer" class="_3CVVxS">View all
                        FAQs<img
                            src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNiIgaGVpZ2h0PSIxMCIgdmlld0JveD0iMCAwIDYgMTAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHRpdGxlPjEwMzc0NDBFLTZGNDYtNDc5MS1CRkUxLTczQzczMEI2RTU0NTwvdGl0bGU+PHBhdGggZD0iTTEuMiAxTDQgNSAxIDkiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlPSIjMDI3Q0Q1IiBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPjwvc3ZnPg=="
                            class="_1-OFaC" /></a>
                </div>
            </div>
            <div id="savedcard" class="tabcontent card"
                style="
          border: 1px solid #88cdf4;
          margin-left: 10px;
          margin-bottom: 20px;
        ">
                <div class="_3zoMA_">
                    <div class="profile">
                        <span id="pro">Manage Saved Cards</span>

                    </div>
                    <img src="https://static.vecteezy.com/system/resources/previews/008/489/893/non_2x/credit-card-transparent-background-png.png"
                        height="100px" width="140px">
                    <div></div>
                    <div class="_2Q9A4t _13YD82">
                        <div class="_2PTLbk">FAQs</div>
                        <div>
                            <p><strong>Why is my card being tokenised?</strong></p>
                            <p>
                                As per the new RBI guidelines to make card data more secure,
                                merchants like Godsownchild cannot store the card details of
                                users. As an alternative, RBI has authorised card networks and
                                card issuers to offer card tokenisation services, which means
                                the replacement of actual credit and debit card details with
                                an alternate code called “token”. The user can either choose
                                to tokenise their card by giving consent for future
                                transactions or choose to continue without tokenisation.
                            </p>
                            <p><strong>What is a token?</strong></p>
                            <p>
                                A token is generated when a user gives consent to Godsownchild
                                to tokenise their card. A token is a unique value for a
                                combination of card, token requestor (Godsownchild is a token
                                requestor &amp; accepts request from the customer for
                                tokenisation of a card and passes it onto the card network to
                                issue a corresponding token) and device. The token does not
                                contain any personal information linked to your card and is
                                generated only when a customer uses a new card for a
                                successful transaction on Godsownchild.
                            </p>
                            <p><strong>Is it safe to tokenise my card?</strong></p>
                            <p>
                                Yes. A tokenised card transaction is considered safer as the
                                actual card details are not shared with the Godsownchild
                                during transaction processing . Card information is stored
                                with the authorised card networks or card issuers only and
                                Godsownchild does not store your 16-digit card number.
                            </p>
                            <p><strong>Is tokenisation of card mandatory?</strong></p>
                            <p>
                                No, customer can choose whether or not to tokenise their card.
                            </p>
                            <p>
                                <strong>What happens if I don’t give consent to secure my
                                    card?</strong>
                            </p>
                            <p>
                                If you don’t give consent to tokenise your card, you need to
                                enter your card details for every transaction as stipulated
                                under the RBI guidelines.
                            </p>
                        </div>
                    </div>
                    <a href="/pages/savedcard_faq" target="_blank" rel="noopener noreferrer" class="_3KgRXZ">View
                        all FAQs<img
                            src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNiIgaGVpZ2h0PSIxMCIgdmlld0JveD0iMCAwIDYgMTAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHRpdGxlPjEwMzc0NDBFLTZGNDYtNDc5MS1CRkUxLTczQzczMEI2RTU0NTwvdGl0bGU+PHBhdGggZD0iTTEuMiAxTDQgNSAxIDkiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlPSIjMDI3Q0Q1IiBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPjwvc3ZnPg=="
                            class="_2UqBqr" /></a>
                </div>
            </div>
            <div id="Mycoupon" class="tabcontent card"
                style="
          border: 1px solid #88cdf4;
          margin-left: 10px;
          margin-bottom: 20px;
        ">
                <div class="_3E8aIl _1lLJ4i">
                    <div class="profile">
                        <span id="pro">Available Coupons</span>
                    </div>
                    <div class="_12iyw- row">
                        <a href="https://www.flipkart.com/all/pr?sid=hlc%2Cetg%2C1rx&amp;offer=nb%3Amp%3A0176d59429&amp;p%5B%5D=facets.availability%255B%255D%3DExclude%2BOut%2Bof%2BStock&amp;preOrderEnabled=false&amp;otracker=coupon"
                            class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Extra 15% off on HealthCare</div>
                                    <div class="_2422t1">
                                        <span>Valid till 31 Mar, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 15% off on 1 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Get Extra 25% Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 30 Apr, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 25% off on 2 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Get Extra 20% Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 30 Apr, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 20% off on 2 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Get Extra 15% Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 30 Apr, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 15% off on 2 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Extra 5% off up to ₹50</div>
                                    <div class="_2422t1">
                                        <span>Valid till 31 Mar, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 5% off upto ₹50 on 1 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Extra 5% Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 7 Mar, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 5% off on 1 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Get Extra 5% Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 30 Apr, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra 5% off on 2 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Extra ₹500 Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 7 Mar, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra ₹500 off on 1 items (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Extra ₹1000 Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 7 Mar, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra ₹1000 off on 1 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a><a href="#" class="Qt1kqV" rel="noopener noreferrer" target="_blank">
                            <div class="row _196wFE">
                                <div class="_2I21cV">
                                    <div class="_2Y8vHM">Extra ₹600 Off</div>
                                    <div class="_2422t1">
                                        <span>Valid till 7 Mar, 2024</span>
                                    </div>
                                </div>
                                <div class="_2I21cV _2CNmKJ">
                                    <div class="Rp7nDO">
                                        Get extra ₹600 off on 1 item(s) (price inclusive of
                                        cashback/coupon)
                                    </div>
                                    <div class="Bv11UC">
                                        <span class="_1h905v">View T&amp;C</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <div class="row _196wFE _3IKWML">View more</div>
                    </div>
                    <div class="HrTrMw">Upcoming Coupons</div>
                    <div class="_12iyw- row">
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">10% off on Men's Clothing</div>
                                <div class="_2422t1">
                                    <span>Valid till 20 Jan, 2024</span>
                                </div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 10% off upto ₹100 on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">5% Off on Men's Clothing</div>
                                <div class="_2422t1">
                                    <span>Valid till 20 Jan, 2024</span>
                                </div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 5% off upto ₹100 on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">5% off on Men's Clothing</div>
                                <div class="_2422t1">
                                    <span>Valid till 20 Jan, 2024</span>
                                </div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 5% off upto ₹100 on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">10% Off on Men's Clothing</div>
                                <div class="_2422t1">
                                    <span>Valid till 20 Jan, 2024</span>
                                </div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 10% off upto ₹100 on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">FN-OO+ON-5%</div>
                                <div class="_2422t1">
                                    <span>Valid till 31 Mar, 2024</span>
                                </div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 5% off on 5 items (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="HrTrMw">Expired Coupons</div>
                    <div class="_12iyw- row">
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Extra 25% off on Luggage</div>
                                <div class="_2422t1"><span>Valid till 1 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 25% off on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Extra 20% off on Luggage</div>
                                <div class="_2422t1"><span>Valid till 1 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 20% off on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Extra 30% off on Luggage</div>
                                <div class="_2422t1"><span>Valid till 1 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 30% off on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Extra 15% off on Luggage</div>
                                <div class="_2422t1"><span>Valid till 1 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra 15% off on 1 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Flat ₹2450 OFF</div>
                                <div class="_2422t1"><span>Valid till 5 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra ₹2450 off on 50 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Flat ₹2450 OFF</div>
                                <div class="_2422t1"><span>Valid till 4 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra ₹2450 off on 50 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Flat ₹2450 OFF</div>
                                <div class="_2422t1"><span>Valid till 3 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra ₹2450 off on 50 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Flat ₹2450 OFF</div>
                                <div class="_2422t1"><span>Valid till 2 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra ₹2450 off on 50 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Flat ₹1640 OFF</div>
                                <div class="_2422t1"><span>Valid till 5 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra ₹1640 off on 50 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE">
                            <div class="_2I21cV">
                                <div class="_2Y8vHM">Flat ₹1640 OFF</div>
                                <div class="_2422t1"><span>Valid till 4 Mar, 2024</span></div>
                            </div>
                            <div class="_2I21cV _2CNmKJ">
                                <div class="Rp7nDO">
                                    Get extra ₹1640 off on 50 item(s) (price inclusive of
                                    cashback/coupon)
                                </div>
                                <div class="Bv11UC">
                                    <span class="_1h905v">View T&amp;C</span>
                                </div>
                            </div>
                        </div>
                        <div class="row _196wFE _3IKWML">View more</div>
                    </div>
                </div>
            </div>
            <div id="Myreviews" class="tabcontent card"
                style="
          border: 1px solid #88cdf4;
          margin-left: 10px;
          margin-bottom: 20px;
        ">
                <div class="w0WEfC">
                    <div class="_2n7_Qo">
                        <div>
                            <div class="_3E8aIl _181VsC">
                                <div class="row">
                                    <div class="_3EyzZi">
                                        <div>
                                            <div class="_2xGBih mt-5">
                                                <img
                                                    src="https://static-assets-web.flixcart.com/fk-p-linchpin-web/fk-cp-zion/img/myReviewsEmpty_343559.png" /><span
                                                    class="_3Juh7R">No Reviews &amp; Ratings</span><span
                                                    class="_3WJ8Jv">You have not rated or reviewed any product
                                                    yet!</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="_3E8aIl">
                                <div class="_2qH5V5">
                                    <div class="_2dWXjF">
                                        Orders you might be interested reviewing
                                    </div>
                                    <div>
                                        <div class="_2FFRxW">
                                            <div class="fkAbEt">
                                                <div class="CXW8mj" style="height: 70px; width: 70px">
                                                    <img loading="lazy" class="_396cs4"
                                                        alt="WOODEN SPOON SET OF 7 Disposable Wooden Serving Spoon, Salad Spoon, Measuring Spoon, Table Spoon Set (Pack of 7) Wooden Spatula"
                                                        src="https://rukminim2.flixcart.com/image/60/60/xif0q/kitchen-tool-set/b/z/c/handmade-cooking-spoon-set-kitchen-utensils-honey-dippers-server-original-imaghwfzehtxmjfp.jpeg?q=100" />
                                                </div>
                                            </div>
                                            <div class="RQh_6_">
                                                <div class="_3q9u94">
                                                    WOODEN SPOON SET OF 7 Disposable Wooden Serving
                                                    Spoon, Salad Spoon, Measuring Spoon, Table Spoon Set
                                                    (Pack of 7) Wooden Spatula
                                                </div>
                                                <div>
                                                    <div class="_2teBVu">
                                                        <span id="star-0-0" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-1-0" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-2-0" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-3-0" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-4-0" class="_3-1Ttc _10DU2-">★</span>
                                                    </div>
                                                </div>
                                                <a href="/wooden-spoon-set-7-disposable-serving-spoon-salad-measuring-table-pack-7-spatula/write-review/itm95ac391bcadc8?pid=PULGH2PF5ZTT4JRT&amp;source=urp_w"
                                                    class="_6fzPq0">Rate and Review</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="_2FFRxW">
                                            <div class="fkAbEt">
                                                <div class="CXW8mj" style="height: 70px; width: 70px">
                                                    <img loading="lazy" class="_396cs4"
                                                        alt="Gopi by GopiStore RG7-100000 Vegetable &amp; Fruit Chopper"
                                                        src="https://rukminim2.flixcart.com/image/60/60/xif0q/shopsy-chopper/m/y/u/no-gopi-by-gopistore-rg7-100000-chopper-gopi-original-imaggjr7fnacygfy.jpeg?q=100" />
                                                </div>
                                            </div>
                                            <div class="RQh_6_">
                                                <div class="_3q9u94">
                                                    Gopi by GopiStore RG7-100000 Vegetable &amp; Fruit
                                                    Chopper
                                                </div>
                                                <div>
                                                    <div class="_2teBVu">
                                                        <span id="star-0-1" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-1-1" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-2-1" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-3-1" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-4-1" class="_3-1Ttc _10DU2-">★</span>
                                                    </div>
                                                </div>
                                                <a href="/gopi-gopistore-rg7-100000-vegetable-fruit-chopper/write-review/itm714b175124572?pid=XCOGGJR7FVNJF2HF&amp;source=urp_w"
                                                    class="_6fzPq0">Write a Review</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="_2FFRxW">
                                            <div class="fkAbEt">
                                                <div class="CXW8mj" style="height: 70px; width: 70px">
                                                    <img loading="lazy" class="_396cs4" alt="Analog Watch  - For Men"
                                                        src="https://rukminim2.flixcart.com/image/60/60/xif0q/shopsy-watch/v/m/t/1-men-s-trending-fornax-men-original-imagqkq73vfvdakh.jpeg?q=100" />
                                                </div>
                                            </div>
                                            <div class="RQh_6_">
                                                <div class="_3q9u94">Analog Watch - For Men</div>
                                                <div>
                                                    <div class="_2teBVu">
                                                        <span id="star-0-2" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-1-2" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-2-2" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-3-2" class="_3-1Ttc _10DU2-">★</span><span
                                                            id="star-4-2" class="_3-1Ttc _10DU2-">★</span>
                                                    </div>
                                                </div>
                                                <a href="/analog-watch-men/write-review/itm6bbd2a85de995?pid=XWWGQKQ7RZU9FKQM&amp;source=urp_w"
                                                    class="_6fzPq0">Write a Review</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="Mynoti" class="tabcontent card"
                style="
          border: 1px solid #88cdf4;
          margin-left: 10px;
          margin-bottom: 20px;
        ">
                <div class="w0WEfC">
                    <div class="_2n7_Qo">
                        <div class="_3E8aIl _2C7-kU">
                            <div>
                                <div>
                                    <div class="profile m-4">
                                        <span id="pro">All Notifications</span>
                                    </div>
                                    <div class="_2J7a03 row">
                                        <div class="_3hJTs3">
                                            <div class="CXW8mj" style="height: 70px; width: 70px">
                                                <img loading="lazy" class="_396cs4" alt=""
                                                    src="https://rukminim2.flixcart.com/fk-p-flap/50/50/image/ef0406f6fcbc0b03.jpg?q=90" />
                                            </div>
                                        </div>
                                        <div class="_2qofEi">
                                            By MSI, ZOTAC, ASUS &amp; More...
                                            <div class="_2afUSs row">
                                                <div class="_1G17rW col-6-12">11 Mar, 2024</div>
                                                <div class="_3EuDKk col-6-12">
                                                    <a
                                                        href="https://www.flipkart.com/computers/computer-components/graphic-cards/pr?sid=6bo%2Cg0i%2C6sn&amp;otracker=categorytree&amp;p%5B%5D=facets.rating%255B%255D%3D4%25E2%2598%2585%2B%2526%2Babove&amp;p%5B%5D=facets.fulfilled_by%255B%255D%3DPlus%2B%2528FAssured%2529&amp;notificationId=0H33UHLY5ELU&amp;omnitureData=0H33UHLY5ELU_TE"><span
                                                            class="_2ErE68">More details</span><svg width="16"
                                                            height="27" viewBox="0 0 16 27"
                                                            xmlns="http://www.w3.org/2000/svg" class="E4KGiV">
                                                            <path
                                                                d="M16 23.207L6.11 13.161 16 3.093 12.955 0 0 13.161l12.955 13.161z"
                                                                fill="#2874f0" class=""></path>
                                                        </svg></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="_2J7a03 row">
                                        <div class="_3hJTs3">
                                            <div class="CXW8mj" style="height: 70px; width: 70px">
                                                <img loading="lazy" class="_396cs4" alt=""
                                                    src="https://rukminim2.flixcart.com/fk-p-flap/50/50/image/a843d3d3e9c2b30e.png?q=90" />
                                            </div>
                                        </div>
                                        <div class="_2qofEi">
                                            We'd love to understand your shopping preferences
                                            better. Help us by taking this quick survey. Start here
                                            &gt;
                                            <div class="_2afUSs row">
                                                <div class="_1G17rW col-6-12">10 Mar, 2024</div>
                                                <div class="_3EuDKk col-6-12">
                                                    <a
                                                        href="https://www.flipkart.com/ama?id=SU-J5SY9&amp;notificationId=IKX9K8QUZ0ON&amp;omnitureData=IKX9K8QUZ0ON_TE"><span
                                                            class="_2ErE68">More details</span><svg width="16"
                                                            height="27" viewBox="0 0 16 27"
                                                            xmlns="http://www.w3.org/2000/svg" class="E4KGiV">
                                                            <path
                                                                d="M16 23.207L6.11 13.161 16 3.093 12.955 0 0 13.161l12.955 13.161z"
                                                                fill="#2874f0" class=""></path>
                                                        </svg></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="Mywish" class="tabcontent card"
                style="border: 1px solid #88cdf4;margin-left: 10px;margin-bottom: 20px;">
                <div class="profile m-4 ">
                    <span id="pro">Wishlist</span>
                </div>
                <div class="_2xGBih">
                    <img src="" />

                    <div class="w0WEfC">
                        {{-- dynamic wishlist start --}}
                        @php
                            // dd($wishlistProducts);
                            $prod = all_WishList_Product($wishlistProducts);
                            // dd(count($prod));
                        @endphp
                        @if (count($prod) > 0)
                            @foreach ($prod as $item)
                                @php
                                    $image = get_product_details($item->product_id);
                                    // dd($item);
                                @endphp
                                <div class="_2n7_Qo">
                                    <div class="_3E8aIl sTQ7AV">
                                        <div class="_1M-Ete">
                                            {{-- target="_blank" rel="noopener noreferrer" --}}
                                            <a href="#" class="XXTbyN">
                                                <div class="_30f2zZ">
                                                    <div class="eS4lgT">
                                                        <div>
                                                            <div class="CXW8mj" style="height: 100px; width: 100px;">

                                                                <img loading="lazy" class="_396cs4"
                                                                    alt="{{ $item->prod_name }}"
                                                                    src="{{ asset('assets/product_image/' . $image->image_name) }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="Gh3O6V row">
                                                    <div class="col col-10-12">
                                                        <div class="_3hscEA" id="product_{{ $item->product_id }}"
                                                            data-product-key="{{ $item->product_key }}"
                                                            data-product-slug="{{ $item->product_slug }}">
                                                            {{ $item->prod_name }}</div>
                                                        <div class="gUuXy- _2D5lwg">
                                                            <span
                                                                id="productRating_LSTSHOFUCYKFSZPBHZ7CLHQAL_SHOFUCYKFSZPBHZ7_"
                                                                class="_1lRcqv">
                                                                <div class="_3LWZlK">3.7
                                                                    {{-- star icon --}}
                                                                    <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMiI+PHBhdGggZmlsbD0iI0ZGRiIgZD0iTTYuNSA5LjQzOWwtMy42NzQgMi4yMy45NC00LjI2LTMuMjEtMi44ODMgNC4yNTQtLjQwNEw2LjUuMTEybDEuNjkgNC4wMSA0LjI1NC40MDQtMy4yMSAyLjg4Mi45NCA0LjI2eiIvPjwvc3ZnPg=="
                                                                        class="_1wB99o">
                                                                    {{-- star icon --}}
                                                                </div>
                                                            </span>
                                                            <span class="_2_R_DZ">(42,678)</span>
                                                        </div>
                                                        <div class="_16qZvh">
                                                            <div class="_25b18c">
                                                                <div class="_30jeq3 _1qGLe2">₹{{ $item->our_price }}
                                                                </div>
                                                                <div class="_3I9_wc _1eAROs">₹{{ $item->product_mrp }}
                                                                </div>
                                                                <div class="_3Ay6Sb">
                                                                    <span>{{ calculate_percentage($item->product_mrp, $item->our_price) }}%
                                                                        Off</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col col-2-12 LaCDhz">
                                                        <div class="Bv11UC _2GI1Le Bh0FCW"><span class=""><img
                                                                    src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMiIgaGVpZ2h0PSIxNiIgdmlld0JveD0iMCAwIDEyIDE2Ij4KICAgIDxnIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+CiAgICAgICAgPHBhdGggZD0iTS0xLjUuNWgxNXYxNWgtMTV6Ii8+CiAgICAgICAgPHBhdGggZmlsbD0iI0MyQzJDMiIgZmlsbC1ydWxlPSJub256ZXJvIiBkPSJNMSAxMy44MzNjMCAuOTE3Ljc1IDEuNjY3IDEuNjY3IDEuNjY3aDYuNjY2Yy45MTcgMCAxLjY2Ny0uNzUgMS42NjctMS42Njd2LTEwSDF2MTB6bTEwLjgzMy0xMi41SDguOTE3TDguMDgzLjVIMy45MTdsLS44MzQuODMzSC4xNjdWM2gxMS42NjZWMS4zMzN6Ii8+CiAgICA8L2c+Cjwvc3ZnPgo="
                                                                    class="_2Nq6Qc"></span></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <span class="_3WJ8Jv">You have no items in your wishlist. Start adding!</span>
                        @endif
                        {{-- dynamic wishlist end --}}

                        {{-- <div class="_2n7_Qo">
                            <div class="_3E8aIl sTQ7AV">
                                <div class="_1M-Ete">
                                    <a href="/k-footlance-loafers-men/p/itm87e4b44685a46?pid=SHOFUCYKFSZPBHZ7&amp;otracker=wishlist&amp;lid=LSTSHOFUCYKFSZPBHZ7CLHQAL&amp;fm=search-autosuggest&amp;iid=73e32ddf-790d-4ca9-84de-e1eb942f2eed.SHOFUCYKFSZPBHZ7.PRODUCTSUMMARY&amp;ppt=sp&amp;ppn=My%20Account&amp;ssid=di29o0qpkw0000001710845242913"
                                        target="_blank" rel="noopener noreferrer" class="XXTbyN">
                                        <div class="_30f2zZ">
                                            <div class="eS4lgT">
                                                <div>
                                                    <div class="CXW8mj" style="height: 100px; width: 100px;"><img
                                                            loading="lazy" class="_396cs4"
                                                            alt="K' Footlance Loafers For Men"
                                                            src="https://rukminim2.flixcart.com/image/312/312/xif0q/shoe/4/m/u/-original-imaghvba93bgahxs.jpeg?q=70">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="Gh3O6V row">
                                            <div class="col col-10-12">
                                                <div class="_3hscEA">K' Footlance Loafers For Men</div>
                                                <div class="gUuXy- _2D5lwg"><span
                                                        id="productRating_LSTSHOFUCYKFSZPBHZ7CLHQAL_SHOFUCYKFSZPBHZ7_"
                                                        class="_1lRcqv">
                                                        <div class="_3LWZlK">3.7<img
                                                                src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMiI+PHBhdGggZmlsbD0iI0ZGRiIgZD0iTTYuNSA5LjQzOWwtMy42NzQgMi4yMy45NC00LjI2LTMuMjEtMi44ODMgNC4yNTQtLjQwNEw2LjUuMTEybDEuNjkgNC4wMSA0LjI1NC40MDQtMy4yMSAyLjg4Mi45NCA0LjI2eiIvPjwvc3ZnPg=="
                                                                class="_1wB99o"></div>
                                                    </span><span class="_2_R_DZ">(42,678)</span></div>
                                                <div class="_16qZvh">
                                                    <div class="_25b18c">
                                                        <div class="_30jeq3 _1qGLe2">₹251</div>
                                                        <div class="_3I9_wc _1eAROs">₹999</div>
                                                        <div class="_3Ay6Sb"><span>74% off</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col col-2-12 LaCDhz">
                                                <div class="Bv11UC _2GI1Le Bh0FCW"><span class=""><img
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMiIgaGVpZ2h0PSIxNiIgdmlld0JveD0iMCAwIDEyIDE2Ij4KICAgIDxnIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+CiAgICAgICAgPHBhdGggZD0iTS0xLjUuNWgxNXYxNWgtMTV6Ii8+CiAgICAgICAgPHBhdGggZmlsbD0iI0MyQzJDMiIgZmlsbC1ydWxlPSJub256ZXJvIiBkPSJNMSAxMy44MzNjMCAuOTE3Ljc1IDEuNjY3IDEuNjY3IDEuNjY3aDYuNjY2Yy45MTcgMCAxLjY2Ny0uNzUgMS42NjctMS42Njd2LTEwSDF2MTB6bTEwLjgzMy0xMi41SDguOTE3TDguMDgzLjVIMy45MTdsLS44MzQuODMzSC4xNjdWM2gxMS42NjZWMS4zMzN6Ii8+CiAgICA8L2c+Cjwvc3ZnPgo="
                                                            class="_2Nq6Qc"></span></div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div> --}}

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks1;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks1 = document.getElementsByClassName("tablinks1");
            for (i = 0; i < tablinks1.length; i++) {
                tablinks1[i].className = tablinks1[i].className.replace(
                    " active",
                    ""
                );
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
        document.getElementById("defaultOpen").click();


        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("editForm");
            const editBtn = document.querySelector(".edit-fields");
            const saveBtn = document.querySelector(".save-fields");
            const cancelBtn = document.querySelector(".cancel-fields");

            const fields = ["name", "gender", "email", "mobile"];
            const fieldInputs = fields.map(field => form.querySelector(`#${field}`));

            function toggleFieldEditing(editing) {
                fieldInputs.forEach(fieldInput => {
                    fieldInput.readOnly = !editing;
                    fieldInput.disabled = !editing;
                });

                editBtn.classList.toggle("d-none", editing);
                saveBtn.classList.toggle("d-none", !editing);
                cancelBtn.classList.toggle("d-none", !editing);
            }

            editBtn.addEventListener("click", function() {
                toggleFieldEditing(true);
            });

            cancelBtn.addEventListener("click", function() {
                fieldInputs.forEach((fieldInput, index) => {
                    fieldInput.value = index === 0 ? "John Doe" : (index === 1 ? "male" : (index ===
                        2 ? "johndoe@example.com" : "123-456-7890"));
                });
                toggleFieldEditing(false);
            });

            saveBtn.addEventListener("click", function() {
                console.log("Saving form data...");
                toggleFieldEditing(false);
            });
        });
    </script>
    @include('frontend.include.footer-1')
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            @if (isset($tab))
                {
                    var tab = "{{ $tab }}";
                    console.log(tab);
                    @if ($tab === 'wishlist')
                        document.getElementById("user_wish_list").click();
                    @else
                    @endif
                }
            @else
                {
                    document.getElementById("defaultOpen").click();
                }
            @endif
        });
    </script>
    <script>
        $(document).ready(function() {
            $('div[id^="product_"]').click(function() {
                var productId = $(this).attr('id').split('_')[1];
                var productKey = $(this).data('product-key');
                var productSlug = $(this).data('product-slug');
                console.log(productId);
                console.log('key');
                console.log(productKey);
                console.log('slug');
                console.log(productSlug);
                var url =
                    "{{ route('view_product', ['product_name' => ':productSlug', 'product_key' => ':productKey']) }}";
                url = url.replace(':productSlug', productSlug).replace(':productKey', productKey);


                window.location.href = url;
            });
        });
    </script>
@endsection
{{-- <a href="{{ route('view_product', ['product_name' => $item->product_slug, 'product_key' => $item->product_key]) }}"> --}}
