@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        {{-- <div class="col-lg-8 col-xl-9 text-center text-md-start mb-0"> --}}
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Gift Cards</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">Gift Cards</a>

                </div>
            </div>
        </div>
        {{-- </div> --}}

        {{-- <div class="main-content mt-0"> --}}
        <div class="card mb-3">

            <div class="card-header h-auto d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center"
                style="background-color: #f5f5f5;">
                <h4 class="mb-2 mb-md-0">Buy a Flipkart Gift Card</h4>
                <div class="fs-15">
                    <a href="#" class="headerlink d-block d-md-inline" id="buyGiftCard"
                        style="margin-bottom: 10px; margin-right: 15px;">Buy a Gift Card</a>
                    <a href="#" class="headerlink d-block d-md-inline" id="checkGiftCardBalanceBtn">Check Gift Card
                        Balance</a>
                </div>
            </div>

            <div class="card-body">
                <ul class="nav nav-css nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="personal-tab" data-toggle="tab" href="#personal" role="tab"
                            aria-controls="personal" aria-selected="true">Personal Gift Cards</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="corporate-tab" data-toggle="tab" href="#corporate" role="tab"
                            aria-controls="corporate" aria-selected="false">Corporate Requirements</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <!-- Personal Gift Cards Tab -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                        <div id="gift-cards-container">
                            <div class="gift-card-section" id="gift-card-section">
                                <!-- <button class="close-btn" onclick="removeCard(this)">x</button> -->
                                <div class="row mt-4">
                                    <div class="col-md-6 ps-0">
                                        <div class="card">
                                            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                                Buy Flipkart Gift Cards for Personal
                                            </div>
                                            <div class="card-body mt-2">
                                                <form>
                                                    <div class="form-group mb-3">
                                                        <label for="email">Recipient's Email ID</label>
                                                        <input type="email" class="form-control" id="email"
                                                            placeholder="Enter recipient's email">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label for="name">Recipient's Name</label>
                                                        <input type="text" class="form-control" id="name"
                                                            placeholder="Enter recipient's name">
                                                    </div>
                                                    <div class="row d-flex flex-column flex-md-row mb-3">
                                                        <div class="form-group col-md-6 col-12 mb-3">
                                                            <label for="card-value">Card Value</label>
                                                            <select class="form-select d-block" id="card-value">
                                                                <option>Select</option>
                                                                <option>₹500</option>
                                                                <option>₹1000</option>
                                                                <option>₹2000</option>
                                                                <option>₹5000</option>
                                                            </select>
                                                        </div>
                                                        <div
                                                            class="form-group col-md-6 col-12 d-flex flex-column  form-group mb-3">
                                                            <label for="num-cards">Number of Cards</label>
                                                            <select class="form-select d-block" id="num-cards">
                                                                <option>1</option>
                                                                <option>2</option>
                                                                <option>3</option>
                                                                <option>4</option>
                                                                <option>5</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label for="gifter-name">Gifter's Name (Optional)</label>
                                                        <input type="text" class="form-control" id="gifter-name"
                                                            placeholder="Enter gifter's name">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label for="message">Write a message (Optional, 300
                                                            characters)</label>
                                                        <textarea class="form-control" id="message" rows="3"></textarea>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <img src="https://st.depositphotos.com/1832639/1467/i/450/depositphotos_14679439-stock-photo-gift-card.jpg"
                                            alt="Gift Card Image" class="gift-card-image mw-100 h-auto">
                                    </div>

                                </div>
                            </div>

                          
                            <div class="mb-3">
                                <a href="#" class="text-main-color fs-16" id="add-card-btn">+ Buy Another Gift
                                    Card</a>
                            </div>
                            <div class=" d-flex justify-content-start">
                                <button class="btn buy-btn-cart">BUY GIFT CARD FOR ₹0</button>
                            </div>

                            <!-- model for pop up display page-->

                            <div class="modal fade" id="giftCardModal" tabindex="-1" role="dialog"
                                aria-labelledby="giftCardModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="giftCardModalLabel">Check Gift Card Balance</h5>
                                            <button type="button" class="close px-2 py-1" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form>
                                                <div class="form-group mt-3">
                                                    <label for="giftCardNumber">Gift Card Number *</label>
                                                    <input type="text" id="giftCardNumber" class="form-control"
                                                        required>
                                                </div>
                                                <div class="form-group mt-3">
                                                    <label for="pin">PIN *</label>
                                                    <input type="password" id="pin" class="form-control" required>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn default-btn" id="checkBalanceBtn">CHECK
                                                GIFT CARD BALANCE</button>
                                        </div>
                                    </div>
                                </div>
                            </div>






                            <div class="card mb-4 mt-4">
                                <div class="card-header h-auto">
                                    <span>FAQs</span>
                                </div>
                                <div class="card-body ">
                                    <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                                        <ul class="accordion">
                                            <li class="accordion-item m-0">
                                                <a class="accordion-title active" href="javascript:void(0)">
                                                    
                                                    01. What happens when I update my email address (or mobile number)?
                                                <i class="fa fa-chevron-down"></i></a>

                                                <div class="accordion-content show">
                                                    <p>Your login email id (or mobile number) changes, likewise. You'll
                                                        receive
                                                        all your
                                                        account related communication on your updated email address (or
                                                        mobile
                                                        number).</p>
                                                </div>
                                            </li>

                                            <li class="accordion-item m-0">
                                                <a class="accordion-title" href="javascript:void(0)">
                                                    
                                                    02.When will my Flipkart account be updated with the new email address
                                                    (or
                                                    mobile number)?
                                                <i class="fa fa-chevron-down"></i></a>

                                                <div class="accordion-content">
                                                    <p> It happens as soon as you confirm the verification code sent to your
                                                        email (or
                                                        mobile) and save the changes.

                                                    </p>
                                                </div>
                                            </li>

                                            <li class="accordion-item m-0">
                                                <a class="accordion-title" href="javascript:void(0)">
                                                    
                                                    03. What happens to my existing Flipkart account when I update my email
                                                    address
                                                    (or mobile number)?
                                                <i class="fa fa-chevron-down"></i></a>

                                                <div class="accordion-content">
                                                    <p>Updating your email address (or mobile number) doesn't invalidate
                                                        your
                                                        account. Your
                                                        account remains fully functional. You'll continue seeing your Order
                                                        history, saved
                                                        information and personal details.</p>
                                                </div>
                                            </li>
                                            <li class="accordion-item m-0">
                                                <a class="accordion-title" href="javascript:void(0)">
                                                    
                                                    04. Does my Seller account get affected when I update my email address?
                                                <i class="fa fa-chevron-down"></i></a>

                                                <div class="accordion-content">
                                                    <p>Flipkart has a 'single sign-on' policy. Any changes will reflect in
                                                        your
                                                        Seller
                                                        account also.</p>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- 2nd -->

                    <div class="tab-pane fade" id="corporate" role="tabpanel" aria-labelledby="corporate-tab">
                        <div class="custom-container mt-0 p-0">
                            <div class="card">
                                <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                    Buy Flipkart Gift Cards for Businesses
                                </div>
                                <div class="card-body mt-2">

                                    <form>
                                        <div class="row d-flex flex-column flex-md-row mt-4">
                                            <div class="form-group col-md-6 col-12">
                                                <label for="firstName">First Name *</label>
                                                <input type="text" class="form-control" id="firstName"
                                                    placeholder="First Name">
                                            </div>
                                            <div class="form-group col-md-6 col-12 mt-3 mt-md-0">
                                                <label for="lastName">Last Name (Optional)</label>
                                                <input type="text" class="form-control" id="lastName"
                                                    placeholder="Last Name">
                                            </div>
                                        </div>
                                        <div class="row d-flex flex-column flex-md-row mt-3">
                                            <div class="form-group col-md-6 col-12">
                                                <label for="mobileNumber">Mobile Number *</label>
                                                <input type="text" class="form-control" id="mobileNumber"
                                                    placeholder="Mobile Number">
                                            </div>
                                            <div class="form-group col-md-6 col-12 mt-3 mt-md-0">
                                                <label for="email">Email ID *</label>
                                                <input type="email" class="form-control" id="email"
                                                    placeholder="Email ID">
                                            </div>
                                        </div>
                                        <div class="row d-flex flex-column flex-md-row mt-3">
                                            <div class="form-group col-md-6 col-12">
                                                <label for="location">Location *</label>
                                                <select id="location" class="form-select d-block">
                                                    <option selected>--None--</option>
                                                    <!-- Add location options here -->
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6 col-12 mt-3 mt-md-0">
                                                <label for="companyName">Company Name</label>
                                                <input type="text" class="form-control" id="companyName"
                                                    placeholder="Company Name">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <button type="submit" class="btn default-btn mt-3">Submit
                                                    Details</button>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row">
                                        <div class="col-md-12">

                                            <div class="mt-4">
                                                <p><strong>Need Help?</strong></p>
                                                <p>Have Flipkart Gift Card related queries? <a
                                                        class="w-600 text-main-color" href="mailto:ContactUs">Contact
                                                        Us</a></p>
                                                <p>Bulk sale enquiries can be sent to <a class="w-600 text-main-color"
                                                        href="mailto:egvmarketing@flipkart.com">egvmarketing@flipkart.com</a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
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
                                                    
                                                    01. What happens when I update my email address (or mobile number)?
                                               <i class="fa fa-chevron-down"></i> </a>

                                                <div class="accordion-content show">
                                                    <p>Your login email id (or mobile number) changes, likewise. You'll
                                                        receive all your
                                                        account related communication on your updated email address (or
                                                        mobile number).</p>
                                                </div>
                                            </li>

                                            <li class="accordion-item m-0">
                                                <a class="accordion-title" href="javascript:void(0)">
                                                    
                                                    02. When will my Flipkart account be updated with the new email address
                                                    (or
                                                    mobile number)?
                                               <i class="fa fa-chevron-down"></i> </a>

                                                <div class="accordion-content">
                                                    <p>It happens as soon as you confirm the verification code sent to your
                                                        email (or
                                                        mobile) and save the changes.

                                                    </p>
                                                </div>
                                            </li>

                                            <li class="accordion-item m-0">
                                                <a class="accordion-title" href="javascript:void(0)">
                                                    
                                                    03. What happens to my existing Flipkart account when I update my email
                                                    address
                                                    (or mobile number)?
                                               <i class="fa fa-chevron-down"></i> </a>

                                                <div class="accordion-content">
                                                    <p>Updating your email address (or mobile number) doesn't invalidate
                                                        your account. Your
                                                        account remains fully functional. You'll continue seeing your Order
                                                        history, saved
                                                        information and personal details.</p>
                                                </div>
                                            </li>
                                            <li class="accordion-item m-0">
                                                <a class="accordion-title" href="javascript:void(0)">
                                                    
                                                    03.Does my Seller account get affected when I update my email address?
                                               <i class="fa fa-chevron-down"></i> </a>

                                                <div class="accordion-content">
                                                    <p>Flipkart has a 'single sign-on' policy. Any changes will reflect in
                                                        your Seller
                                                        account also.</p>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        {{-- </div> --}}
    </div>
    </div>
@endsection
@section('script')
    <script>
        function openCorporateTab() {
            $('#corporate-tab').tab('show');
        }

        $(document).ready(function() {
            $('#myTab a').on('click', function(e) {
                e.preventDefault();
                $(this).tab('show');
            });
        });


        // scroll part


        $(document).ready(function() {
            $('#buyGiftCard').on('click', function(event) {
                event.preventDefault();
                $('#personal-tab').tab('show'); // Show the Personal Gift Cards tab
                $('html, body').animate({
                    scrollTop: $("#personal").offset().top
                }, 500); // Smooth scroll to the Personal Gift Cards tab
            });
        });
    </script>
    <script>
        document.getElementById('add-card-btn').addEventListener('click', function(event) {
            event.preventDefault();
            addGiftCard();
        });

        // <script>
        function addGiftCard() {
            const cardContainer = document.getElementById('gift-card-section');
            const newCard = document.createElement('div');
            newCard.classList.add('gift-card-section-cont');
            newCard.innerHTML = `
           
            <div class="row mt-4 addhr">
                <div class="col-md-6">
                    <div class="card">
                    <div class="card-header h-auto" style="background-color: #f5f5f5;">
                       Buy Flipkart Gift Cards for personal
                        <span class="float-end text-btn px-2 cursor-pointer" onclick="removeCard(this)">x</span>
                    </div>
                    <div class="card-body mt-2">
                    <form>
                        <div class="form-group mb-3">
                            <label for="email">Recipient's Email ID</label>
                            <input type="email" class="form-control" placeholder="Enter recipient's email">
                        </div>
                        <div class="form-group mb-3">
                            <label for="name">Recipient's Name</label>
                            <input type="text" class="form-control" placeholder="Enter recipient's name">
                        </div>
                        <div class="row d-flex flex-row">
                            <div class="form-group col-md-6 mb-3">
                                <label for="card-value">Card Value</label>
                                <select class="form-select">
                                    <option>Select</option>
                                    <option>₹500</option>
                                    <option>₹1000</option>
                                    <option>₹2000</option>
                                    <option>₹5000</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                <label for="num-cards">Number of Cards</label>
                                <select class="form-select">
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="gifter-name">Gifter's Name (Optional)</label>
                            <input type="text" class="form-control" placeholder="Enter gifter's name">
                        </div>
                        <div class="form-group mb-3">
                            <label for="message">Write a message (Optional, 300 characters)</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                    </form>
                    </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="https://st.depositphotos.com/1832639/1467/i/450/depositphotos_14679439-stock-photo-gift-card.jpg" alt="Gift Card Image" class="gift-card-image mw-100 h-auto">
                </div>
            </div>
        `;
            cardContainer.append(newCard);
        }

        function removeCard(button) {
            const cardSection = button.closest('.gift-card-section-cont');
            cardSection.remove();
        }
        //
    </script>

    <script>
        $(document).ready(function() {
            $('#checkGiftCardBalanceBtn').on('click', function() {
                $('#giftCardModal').modal('show');
            });

            $('.close, .modal').on('click', function() {
                $('#giftCardModal').modal('hide');
            });

            $('#checkBalanceBtn').on('click', function() {
                // Handle form submission logic here
                alert('Checking gift card balance...');
                $('#giftCardModal').modal('hide');
            });
        });
    </script>
@endsection
