@extends('frontend.layout.master_layout2')
@php

    // dd($orders[0]);
@endphp
@section('main-content')
    <style>
        #imageContainer {
            display: flex;
            align-items: center;
        }

        #imageContainer img {
            margin-right: 10px;
        }

        #imageContainer .btn-remove {
            padding: 0;
            position: absolute;
            top: -14px;
            right: -2px;
            background: transparent;
            border: none;
            color: red;
            cursor: pointer;
            padding: 3px;
            font-size: 16px;
        }
    </style>
    <div class="container-fluid mb-4">
        <div class="d-flex align-items-center justify-content-between  mt-4 ">
            <h1 class="mb-0">Order Details</h1>
            <div class=" ps-0">
                <div class="page-info-rank ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a href="{{ route('user_order') }}" class=" text-decoration-none">My orders</a>
                    <a class=" text-decoration-none" href="#">Order Details</a>

                </div>
            </div>
        </div>
        <div class="custom-container my-3">
            <!-- Delivery Address and Your Rewards Section -->
            <div class=" card shadow-sm p-2">
                <div class="card-body row">
                    <div class="col-md-4">
                        <h5 class="card-title ">Delivery Address</h5>
                        @php
                            // Extract shipping address components
                            $addressParts = explode(',', $orders[0]->ship_address);

                            // Remove the first part (e.g., name or flat no) and rejoin the rest
                            $shipAddressWithoutFirst = implode(',', array_slice($addressParts, 1));
                        @endphp
                        <p class="mb-1 mt-3"><strong><i class="fa fa-user fs-12 me-2"></i> {{ $addressParts[0] }}</strong>, <br><span class=" fs-12 mt-2"><i class="fa fa-home text-dark fs-12 me-2"></i> {{ $shipAddressWithoutFirst }}</span></p>
                        {{-- <p class="mb-1">Kalpana square Gautam Nagar, Roma traders<br>Bhubaneswar, Odisha - 751014</p>
                        <p class="mb-0"><strong>Phone number:</strong> 7504252870</p> --}}
                    </div>
                    <div class="col-md-3 d-flex flex-column align-items-start border-start ps-3">
                        <!-- Flex container for title and button -->
                        <div class="d-flex align-items-center justify-content-between w-100">
                            <h5 class="card-title">Your Rewards</h5>
                            <!-- Trigger modal -->
                            <button class="btn answer-modal-inner-forum pt-1 pb-1 ps-2 pe-2 mt-1 ms-3 "
                                data-bs-toggle="modal" data-bs-target="#customRewardsModal">View all</button>
                        </div>
                        <div class="d-flex align-items-center my-2">
                            <img src="{{ asset('assets-frontend/img/rewards-icon.png') }}" class="me-2 w-30"
                                alt="SuperCoins">
                            <span>
                                <h6 class="fs-14 m-0">12 SuperCoins Cashback</h6>
                                <p class="fs-13 mt-1">Use it to save on your next order</p>
                            </span>
                        </div>
                        <div class="d-flex align-items-center my-2">
                            <img src="{{ asset('assets-frontend/img/rewards-icon.png') }}" class="me-2 w-30"
                                alt="SuperCoins">
                            <span>
                                <h6 class="fs-14 m-0">₹21 Saved Using SuperCoins</h6>
                                <p class="fs-13 mt-1">21 coins paid</p>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-5 d-flex flex-column align-items-start border-start ps-3 ">
                        <!-- Flex container for title and button -->
                        <div class="d-flex align-items-center justify-content-between w-100">
                            <h5 class="card-title">More Actions</h5>
                            <!-- Trigger modal -->
                        </div>
                        <div class="d-flex align-items-center justify-content-between w-100">
                            <div class="d-flex align-items-center justify-content-start gap-2">
                                <img src="{{ asset('assets-frontend/img/downloadInvoice_e0f744.png') }}" class="w-30"
                                    alt="">
                                <p>Download Invoice</p>
                            </div>
                            <button class="btn answer-modal-inner-forum pt-1 pb-1 ps-2 pe-2">Download</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Custom Modal -->
        <div class="modal fade" id="customRewardsModal" tabindex="-1" aria-labelledby="customRewardsModalLabel"
            aria-hidden="true">
            <div class="modal-dialog custom-modal">
                <div class="modal-content custom-modal-content">
                    <div class="modal-header border-0 align-items-center">
                        <h5 class="modal-title fw-bold" id="customRewardsModalLabel">Your Rewards</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Modal content -->
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('assets-frontend/img/rewards-icon.png') }}" class="me-2" alt="SuperCoins">
                            <div>
                                <h6 class="mb-1">12 SuperCoins Cashback</h6>
                                <p class="fs-13 mb-0">Use it to save on your next order</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('assets-frontend/img/rewards-icon.png') }}" class="me-2" alt="SuperCoins">
                            <div>
                                <h6 class="mb-1">₹21 Saved Using SuperCoins</h6>
                                <p class="fs-13 mb-0">21 coins paid</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('assets-frontend/img/rewards-icon.png') }}" class="me-2" alt="SuperCoins">
                            <div>
                                <h6 class="mb-1">Early Access to this Sale</h6>
                                <p class="fs-13 mb-0">For Flipkart Plus Members</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="returnReason" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-labelledby="returnReasonLabel" aria-hidden="true">
            <div class="modal-dialog custom-modal">
                <div class="modal-content custom-modal-content">
                    <div class="modal-header border-0 align-items-center">
                        <h5 class="modal-title fw-bold" id="returnReasonLabel">Reason To Return This Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="#" method="post" id="reasonModalForm">
                        <div class="modal-body">
                            <!-- Modal content -->
                            <div class="row">
                                <div class="card p-3">
                                    <label for="returnReasonSelect" class="fw-bold">Reason to return: <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select d-block mt-1" name="reason">
                                        <option value="" selected disabled>Select a reason</option>
                                        <option value="damaged">Damaged product</option>
                                        <option value="wrong">Wrong product delivered</option>
                                        <option value="defective">Defective product</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <input type="hidden" name="order_id" id="order_id" value="">
                                    <input type="hidden" name="user_id" id="user_id" value="">
                                    <input type="hidden" name="product_id" id="product_id" value="">
                                    <input type="hidden" name="item_type" id="item_type" value="">
                                    <label for="returnExplanation" class="fw-bold mt-3">Explain your reason: <span
                                            class="text-danger">*</span></label>
                                    <textarea class="form-control mt-1" id="returnExplanation" name="returnExplanation"
                                        placeholder="Provide more details..." style="height:100px;"></textarea>
                                    <label for="image" class="fw-bold mt-1">Image Upload</label>
                                    <div class="d-flex align-items-center mt-3">
                                        <div id="imageContainer" class="d-flex flex-wrap">
                                            <!-- Images will be appended here -->
                                        </div>
                                        <!-- Hidden file input -->
                                        <input type="file" id="fileInput" style="display: none;"
                                            accept="image/*, video/*" multiple>
                                        <!-- Camera button -->
                                        <button type="button" class="btn btn-light border" id="cameraButton">
                                            <i class="fa fa-camera"></i>
                                        </button>
                                    </div>
                                    <div class="mt-3">
                                        <label for="">What do you want?</label>
                                        @php
                                            // dd($orders);
                                        @endphp
                                        <div id="returnReplaceOptions"></div>
                                    </div>
                                </div>
                                <div class="card mt-3">
                                    <div class="card-body" id="bank_details" style="display: none;">
                                        <h5 class="fw-bold">Bank Details</h5>

                                        <div class="mb-3">
                                            <label for="bank_name" class="form-label">Bank Name</label>
                                            <input type="text" class="form-control" id="bank_name" name="bank_name"
                                                placeholder="Enter bank name">
                                            <div class="text-danger small" id="bank_name_error"></div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="account_holder" class="form-label">Account Holder Name</label>
                                            <input type="text" class="form-control" id="account_holder"
                                                name="account_holder" placeholder="Enter account holder name">
                                            <div class="text-danger small" id="account_holder_error"></div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="account_number" class="form-label">Account Number</label>
                                            <input type="text" class="form-control" id="account_number"
                                                name="account_number" placeholder="Enter account number">
                                            <div class="text-danger small" id="account_number_error"></div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="ifsc_code" class="form-label">IFSC Code</label>
                                            <input type="text" class="form-control" id="ifsc_code" name="ifsc_code"
                                                placeholder="Enter IFSC code">
                                        </div>
                                    </div>

                                    <div class="card-body" id="relateditem_for_exchange" style="display: none;">
                                        <label for="replacerequirement" class="fw-bold mt-3">Explain Your Requirement:
                                            <span class="text-danger">*</span></label>
                                        <textarea class="form-control mt-1" id="replace_requirement" name="replace_requirement"
                                            placeholder="Provide more details..." style="height:100px;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="submitReturnReason">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- 2nd -->

        {{-- include  --}}
        @isset($orders)
            @include('frontend.Partials.dashboard_order_details')
        @endisset



        <!--  -->
    </div>
    {{-- <div class="container-fluid my-4">
        <div class="custom-container my-4">
            <div class="order-container mt-0">
                <div class="card shadow-sm p-4">
                    <h5>Rate your experience</h5>
                    <div class="d-flex justify-content-start align-items-center gap-2 mt-3">
                        <i class="fa fa-shopping-cart fs-5 text-gray-400 me-1"></i>
                        <a href="">How was your cancellation experience? </a>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('script')
    <script src="{{ asset('assets-frontend/js/moment.min.js') }}"></script>
    <script>
        // $(document).on('change', '#refundOption, #replaceOption', function() {
        //     const refundRadio = $('#refundOption')[0];
        //     const replaceRadio = $('#replaceOption')[0];
        //     const bankDetails = $('#bank_details')[0];
        //     const exchangeSection = $('#relateditem_for_exchange')[0];

        //     function clearBankDetails() {
        //         const fields = ["bank_name", "account_holder", "account_number", "ifsc_code"];
        //         fields.forEach(function(id) {
        //             const input = document.getElementById(id);
        //             const error = document.getElementById(id + "_error");

        //             if (input) input.value = "";
        //             if (input) input.classList.remove("is-invalid");
        //             if (error) error.textContent = "";
        //         });
        //     }

        //     if (refundRadio.checked) {
        //         bankDetails.style.display = 'block';
        //         exchangeSection.style.display = 'none';
        //     } else if (replaceRadio.checked) {
        //         bankDetails.style.display = 'none';
        //         exchangeSection.style.display = 'block';
        //         clearBankDetails();
        //     }
        // });
        $(document).on('change', '#refundRadio, #replaceRadio', function() {
            const refundRadio = $('#refundRadio')[0];
            const replaceRadio = $('#replaceRadio')[0];
            const bankDetails = $('#bank_details')[0];
            const exchangeSection = $('#relateditem_for_exchange')[0];

            function clearBankDetails() {
                const fields = ["bank_name", "account_holder", "account_number", "ifsc_code"];
                fields.forEach(function(id) {
                    const input = document.getElementById(id);
                    const error = document.getElementById(id + "_error");

                    if (input) input.value = "";
                    if (input) input.classList.remove("is-invalid");
                    if (error) error.textContent = "";
                });
            }

            if (refundRadio && refundRadio.checked) {
                if (bankDetails) bankDetails.style.display = 'block';
                if (exchangeSection) exchangeSection.style.display = 'none';
            } else if (replaceRadio && replaceRadio.checked) {
                if (bankDetails) bankDetails.style.display = 'none';
                if (exchangeSection) exchangeSection.style.display = 'block';
                clearBankDetails();
            }
        });
    </script>
    <script>
        $(document).on('input', '#account_number', function() {
            const input = this;
            const errorEl = $('#account_number_error');

            if (!/^\d*$/.test(input.value)) {
                errorEl.text('Only numbers are allowed');
                $(input).addClass('is-invalid');
            } else {
                errorEl.text('');
                $(input).removeClass('is-invalid');
            }
        });

        $(document).on('input', '#account_holder', function() {
            const input = this;
            const errorEl = $('#account_holder_error');

            if (/\d/.test(input.value)) {
                errorEl.text('Numbers are not allowed in the name');
                $(input).addClass('is-invalid');
            } else {
                errorEl.text('');
                $(input).removeClass('is-invalid');
            }
        });

        $(document).on('input', '#bank_name', function() {
            const input = this;
            const errorEl = $('#bank_name_error');

            if (/\d/.test(input.value)) {
                errorEl.text('Bank name cannot contain numbers');
                $(input).addClass('is-invalid');
            } else {
                errorEl.text('');
                $(input).removeClass('is-invalid');
            }
        });
    </script>
    <script>
        const cameraButton = document.getElementById('cameraButton');
        const fileInput = document.getElementById('fileInput');
        const imageContainer = document.getElementById('imageContainer');

        let media = [];

        cameraButton.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {
            const files = fileInput.files;
            let addedCount = 0;

            Array.from(files).forEach(file => {
                if (media.length >= 3) return;

                const reader = new FileReader();

                reader.onload = (e) => {
                    if (media.length >= 3) {
                        return;
                    }

                    const wrapperDiv = document.createElement('div');
                    wrapperDiv.style.position = 'relative';
                    wrapperDiv.style.marginRight = '10px';

                    if (file.type.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'img-thumbnail';
                        img.style.width = '50px';
                        img.style.height = '50px';
                        img.style.objectFit = 'cover';
                        wrapperDiv.appendChild(img);
                    } else if (file.type.startsWith('video/')) {
                        const video = document.createElement('video');
                        video.src = e.target.result;
                        video.className = 'img-thumbnail';
                        video.style.width = '50px';
                        video.style.height = '50px';
                        video.style.objectFit = 'cover';
                        video.setAttribute('controls', true);
                        wrapperDiv.appendChild(video);
                    }

                    const removeBtn = document.createElement('button');
                    removeBtn.className = 'btn-remove';
                    removeBtn.innerHTML = '&times;';
                    removeBtn.addEventListener('click', () => {
                        imageContainer.removeChild(wrapperDiv);
                        media = media.filter(item => item !== e.target.result);
                    });

                    wrapperDiv.appendChild(removeBtn);
                    imageContainer.appendChild(wrapperDiv);
                    media.push(e.target.result);
                    addedCount++;
                };

                reader.readAsDataURL(file);
            });

            if ((files.length > 0 && addedCount < files.length) || media.length >= 3) {
                new Notify({
                    status: 'error',
                    title: 'Limit Exceed',
                    text: 'You can only add up to 3 images/videos.',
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

            fileInput.value = '';
        });
    </script>

    <script>
        $(document).ready(function() {
            $(document).on('click', '#modalForReturn', function(e) {
                e.preventDefault();
                const button = $(this);
                var orderId = $(this).data('orderid');
                var itemId = $(this).data('itemid');
                var status = $(this).data('status');
                var userId = $(this).data('uid');
                var itemType = $(this).data('itemtype');

                $('#returnReason #reasonModalForm #order_id').val(orderId);
                $('#returnReason #reasonModalForm #user_id').val(userId);
                $('#returnReason #reasonModalForm #product_id').val(itemId);
                $('#returnReason #reasonModalForm #item_type').val(itemType);
                const returnType = button.data('return'); // Returnable, Replaceable, or both
                const deliveryDate = button.data('rr-deadline'); // format: d M Y H:i
                const rrTimeline = button.data('rr-timeline');
                $('#returnReplaceOptions').html('');
                if (deliveryDate && rrTimeline) {
                    const returnDeadline = moment(deliveryDate, "D MMM YYYY HH:mm").add(rrTimeline, 'days');
                    const today = moment();

                    if (today.isSameOrBefore(returnDeadline)) {
                        if (returnType === 'Returnable') {
                            $('#returnReplaceOptions').append(`
                    <input type="radio" name="return_type" id="refundRadio" value="refund">
                    <label for="refundRadio">Refund</label>
                    <p class="text-muted" for="replaceRadio">Replace not applicable</p>
                `);
                        } else if (returnType === 'Replaceable') {
                            $('#returnReplaceOptions').append(`
                            <p class="text-muted" for="refundRadio">Refund not applicable</p>
                    <input type="radio" name="return_type" id="replaceRadio" value="replace">
                    <label for="replaceRadio">Replace</label>
                `);
                        } else if (returnType !== 'Returnable' && returnType != 'Replaceable') {
                            $('#returnReplaceOptions').append(`
                    <p class="text-muted" for="refundRadio">Refund not applicable</p>
                    <br/>
                    <p class="text-muted" for="replaceRadio">Replace not applicable</p>
                `);
                        }
                    }
                }
                var ModalForReturn = new bootstrap.Modal(document.getElementById('returnReason'), {
                    keyboard: false
                })

                ModalForReturn.show();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '#modalForReplacement', function(e) {
                var ModalForReturn = new bootstrap.Modal(document.getElementById('replacementReason'), {
                    keyboard: false
                })
                ModalForReturn.show();
            });
        });
    </script>
    <script>
        // $(document).ready(function() {
        //     $(document).on('click', '#submitReturnReason', function(e) {
        //         e.preventDefault();
        //         if ($('#returnExplanation').val().trim() == '') {
        //             Snackbar.show({
        //                 text: "please add reason to continue",
        //                 pos: 'bottom-center'
        //             });
        //             ('#returnExplanation').focus();
        //         } else {
        //             $(e.target).text("");
        //             $(e.target).attr('disabled', true);
        //             $(e.target).append(
        //                 '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
        //             );
        //             var formdata = new FormData($('#reasonModalForm')[0]);
        //             $.ajax({
        //                 type: "POST",
        //                 url: "{{ route('add_return_details_post') }}",
        //                 data: formdata,
        //                 processData: false,
        //                 contentType: false,
        //                 success: function(response) {
        //                     if (response.status == 200) {
        //                         Snackbar.show({
        //                             'text': "Request For Return this order Successfully",
        //                             'pos': 'bottom-center'
        //                         });
        //                         new Notify({
        //                             status: 'success',
        //                             title: 'Return Request Successfully',
        //                             text: 'Request For Retrun this order Successfully',
        //                             effect: 'fade',
        //                             speed: 300,
        //                             showIcon: true,
        //                             showCloseButton: true,
        //                             autoclose: true,
        //                             autotimeout: 2000,
        //                             gap: 20,
        //                             distance: 20,
        //                             type: 1,
        //                             position: 'right top'
        //                         });
        //                         setTimeout(() => {
        //                             window.location.reload();
        //                         }, 2000);
        //                     } else {

        //                     }
        //                 }
        //             });
        //         }
        //     })
        // });
        $(document).ready(function() {
            $(document).on('click', '#submitReturnReason', function(e) {
                e.preventDefault();

                let hasError = false;
                const reason = $('select[name="reason"]').val();
                if (!reason) {
                    Snackbar.show({
                        text: "Please select a reason for return.",
                        pos: 'bottom-center'
                    });
                    $('select[name="reason"]').addClass('is-invalid').focus();
                    return;
                } else if ($('#returnExplanation').val().trim() === '') {
                    Snackbar.show({
                        text: "Please add reason to continue",
                        pos: 'bottom-center'
                    });
                    $('#returnExplanation').focus();
                    return;
                } else if (!($('#refundRadio').is(':checked')) && !($('#replaceRadio').is(':checked'))) {
                    Snackbar.show({
                        text: "Please select any method to continue",
                        pos: 'bottom-center'
                    });
                    $('#refundRadio').focus();
                    $('#replaceRadio').focus();
                    return;
                } else if ($('#replaceRadio').is(':checked') && $('#replace_requirement').val().trim() ==
                    '') {
                    Snackbar.show({
                        text: "Please select any method to continue",
                        pos: 'bottom-center'
                    });
                    $('#replace_requirement').focus();
                    return;
                }

                // Check if refund is selected
                const isRefund = $('#refundRadio').is(':checked');
                if (isRefund) {
                    const bankFields = [{
                            id: "bank_name",
                            name: "Bank Name"
                        },
                        {
                            id: "account_holder",
                            name: "Account Holder Name"
                        },
                        {
                            id: "account_number",
                            name: "Account Number"
                        },
                        {
                            id: "ifsc_code",
                            name: "IFSC Code"
                        },
                    ];

                    // Validate each field
                    bankFields.forEach(field => {
                        const input = $(`#${field.id}`);
                        const value = input.val().trim();
                        const errorDiv = $(`#${field.id}_error`);
                        errorDiv.text(""); // Clear previous error

                        if (value === '') {
                            input.addClass('is-invalid');
                            errorDiv.text(`${field.name} is required.`);
                            Snackbar.show({
                                text: `${field.name} is required.`,
                                'pos': 'bottom-center'
                            });
                            hasError = true;
                        } else {
                            input.removeClass('is-invalid');
                            errorDiv.text('');
                        }
                    });

                    if (hasError) return;
                }

                // Proceed with form submit
                const button = $(e.target);
                button.text("");
                button.attr('disabled', true);
                button.append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );

                var formdata = new FormData($('#reasonModalForm')[0]);
                let filePromises = [];

                media.forEach((file, index) => {
                    let filePromise = fetch(file)
                        .then(res => res.blob())
                        .then(blob => {
                            let fileName, fileExtension;
                            if (blob.type.startsWith('image/')) {
                                fileExtension = blob.type.split('/')[1];
                                fileName = `image_${index + 1}.${fileExtension}`;
                            } else if (blob.type.startsWith('video/')) {
                                fileExtension = blob.type.split('/')[1];
                                fileName = `video_${index + 1}.${fileExtension}`;
                            } else {
                                throw new Error('Unsupported file type');
                            }
                            formdata.append('media[]', blob, fileName);
                        });
                    filePromises.push(filePromise);
                });
                Promise.all(filePromises)
                    .then(() => {
                        $.ajax({
                            type: "POST",
                            url: "{{ route('add_return_details_post') }}",
                            data: formdata,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                if (response.status == 200) {
                                    Snackbar.show({
                                        'text': "Request For Return this order Successfully",
                                        'pos': 'bottom-center'
                                    });
                                    new Notify({
                                        status: 'success',
                                        title: 'Return Request Successfully',
                                        text: 'Request For Return this order Successfully',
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
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 2000);
                                } else {
                                    Snackbar.show({
                                        text: "Something went wrong. Please try again.",
                                        pos: 'bottom-center'
                                    });
                                    button.html("Submit");
                                    button.attr('disabled', false);
                                }
                            }
                        });
                    })
                    .catch(error => {
                        Snackbar.show({
                            text: 'Error processing media files. Please try again.',
                            pos: 'bottom-center'
                        });
                        // console.error(error);
                        $('#reviewFormSubmit').text("");
                        $('#reviewFormSubmit').attr('disabled', false);
                        $('#reviewFormSubmit').text("Submit");
                        new Notify({
                            status: 'error',
                            title: "Review is not Submited",
                            text: 'Review Submission failed ',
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
                    });
            });
        });
    </script>
@endsection
