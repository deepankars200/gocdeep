@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Add Whatapp Number</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Subscription</a></li>
                                <li class="breadcrumb-item">Manage Whatapp</li>
                                <li class="breadcrumb-item active">Add Whatapp Number</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- end page title --}}
            {{-- start form --}}
            <form action="#" method="POST" id="createWhatappForm" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Whatsapp Number</h5>
                            </div>
                            <div class="card-body">
                                <div id="prod_spec_dyn">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div>
                                                <label class="form-label" for="meta-description-input">Country Code
                                                    <span class="text-danger">*</span></label>
                                                <div>
                                                    <input type="text" class="form-control text-capitalize"
                                                        name="country_code[]" value="+91" id="country_code"
                                                        placeholder="Country-Code" oninput="updateCountryCode()">
                                                    {{-- onkeydown="handleCountryCodeInput(event)"> --}}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-6 pe-0">
                                            <div class="">
                                                <label class="form-label" for="meta-description-input">Number <span
                                                        class="text-danger">*</span></label>
                                                <div>
                                                    <input type="number" class="form-control text-capitalize"
                                                        value="" name="wp_number[]" placeholder="Enter Whatapp Number"
                                                        onkeydown="handleWhatsappNumInput(event)" onpaste="handlePaste(event)" oninput="handleInput(event)">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="choices-publish-status-input" class="form-label">Type
                                                    <span class="text-danger">*</span></label>

                                                <select class="form-select" id="email_type" name="email_type[]" data-choices
                                                    data-choices-search-false>
                                                    <option value="Subscriber" selected>Subscriber</option>
                                                    <option value="Parent">Parent</option>
                                                    <option value="Professional">Professional</option>
                                                    <option value="Business">Business</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <span class="float-end text-info fs-10 mt-1 c-pointer"
                                    onclick="addMoreProdSpecification(event)">Add
                                    More</span>
                            </div>
                            <!-- end card body -->
                        </div>
                        <div class="card ">
                            <div class="d-flex justify-content-between">
                                <div class="mt-4 mb-4 ms-3">
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_whatapp') }}">Cancel</a>
                                </div>
                                <div class="mt-4 mb-4">
                                    <a class="btn btn-outline-secondary waves-effect waves-light me-2"
                                        href="{{ route('add_whatapp') }}">Clear Form</a>
                                    {{-- <button type="submit" class="btn btn-info w-lg me-3" id="create_product">Create
                                                            Product</button> --}}
                                    <button type="button" class="btn btn-info w-lg me-3" id="create_wp_number">Create
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Definition:</b><br>
                            Begin by clearly defining the proposed product. Specify the types of products that should fall
                            under this product, ensuring clarity and consistency. This step is crucial for maintaining a
                            well-organized and user-friendly platform.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Categorization:</b><br>
                            Please review your current product listings and identify those that belong to the newly proposed
                            product. Ensure that each product is appropriately tagged and categorized. If any new products
                            are being added to accommodate the product, provide detailed information, including product
                            names, descriptions, prices, and images.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Consider the specific attributes and filters that will enhance the search and browsing
                            experience for customers within the new product. This could include size, color, brand, or any
                            other relevant specifications. Providing this information ensures that customers can easily find
                            and compare products within the product.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Before the product goes live, we encourage you to thoroughly test the functionality and
                            appearance of your products within the new product. Additionally, feel free to provide any
                            feedback or suggestions based on your experience. Your insights are valuable in ensuring a
                            smooth and successful integration.
                        </p>
                    </div>
                </div>
            </form>
            {{-- end form --}}
        </div>
    </div>
@endsection
@section('script')
    <script>
        function addMoreProdSpecification(e) {
            let add_more_specificaition = ` <div class="row mt-2 closestsinglesspecification">
                                        <div class="col-md-2">
                                            <div>
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control text-capitalize"
                                                        name="country_code[]" value="+91" id="country_code"
                                                        placeholder="Country-Code" oninput="updateCountryCode()"
                                                        onkeydown="handleCountryCodeInput(event)">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 pe-0">
                                            <div class="">
                                                <div id="bullet_point">
                                                    <input type="number" class="form-control text-capitalize"
                                                        value="" name="wp_number[]" placeholder="Enter Whatapp Number"
                                                        onkeydown="handleWhatsappNumInput(event)" onpaste="handlePaste(event)" oninput="handleInput(event)">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="">
                                                <select class="form-select" id="email_type" name="email_type[]"
                                                    data-choices data-choices-search-false>
                                                    <option value="Subscriber" selected>Subscriber</option>
                                                    <option value="Parent">Parent</option>
                                                    <option value="Professional">Professional</option>
                                                    <option value="Business">Business</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-soft-danger" onclick="delete_specification(event)">
                                            -</button>
                                        </div>
                                    </div>`;
            $('#prod_spec_dyn').append(add_more_specificaition);
        }

        function delete_specification(e) {
            $(e.target).closest('.closestsinglesspecification').remove();
        }
    </script>
    <script>
        function updateCountryCode() {
            var countryCodeInput = document.getElementById('country_code');
            var countryCodeValue = countryCodeInput.value;
            if (!countryCodeValue.startsWith('+')) {
                // console.log("digit");
                countryCodeInput.value = '+' + countryCodeValue.slice(1, 5);
            } else if (countryCodeValue.length > 4) {
                // console.log("digit11");
                countryCodeInput.value = countryCodeValue.slice(0, 4);
            }
        }

        // function handleCountryCodeInput(event) {
        //     var countryCodeInput = document.getElementById('country_code');
        //     var cursorPosition = countryCodeInput.selectionStart;
        //     var keyCode = event.keyCode || event.which;

        //     // Prevent deletion of '+' sign and restrict the length to 3 characters
        //     if ((keyCode === 8 || keyCode === 46) && cursorPosition <= 1) {
        //         event.preventDefault();
        //     }

        //     // Restrict input to only numeric characters after the '+' sign
        //     if (cursorPosition === 1 && keyCode >= 48 && keyCode <= 57 && countryCodeInput.value.length >= 3) {
        //         event.preventDefault();
        //     }
        // }

        // function handleWhatsappNumInput(event) {
        //     var keyCode = event.keyCode || event.which;

        //     // Allow only numbers (0-9), backspace (8), and delete (46) keys
        //     if ((keyCode < 48 || keyCode > 57) && keyCode !== 8 && keyCode !== 46 &&
        //         (keyCode < 96 || keyCode > 105)) {
        //         event.preventDefault();
        //     }
        // }
        function handlePaste(event) {
            console.log("paste function called");
            var pasteData = (event.clipboardData || window.clipboardData).getData('text');
            if (!/^\d+$/.test(pasteData)) {
                event.preventDefault();
            }
        }
        function handleInput(event) {
            var value = event.target.value;
            event.target.value = value.replace(/\D/g, '');
        }
    </script>
    <script>
        function check_number() {
            let inputs = $('#prod_spec_dyn').find('.row'); // Select all rows

            let isValid = true;

            inputs.each(function(index, element) {
                let countryCode = $(element).find('input[name="country_code[]"]').val().trim().replace("+", "");
                console.log(countryCode);
                let phoneNumber = $(element).find('input[name="wp_number[]"]').val().trim();


                if (countryCode === "") {
                    isValid = false;
                    Snackbar.show({
                        text: 'Please Enter Country Code',
                        pos: 'bottom-center'
                    });
                    return false;
                }

                if (phoneNumber === "") {
                    isValid = false;
                    Snackbar.show({
                        text: 'Number field cannot be empty',
                        pos: 'bottom-center'
                    });
                    return false;
                }


                if (phoneNumber.length !== 10) {
                    isValid = false;
                    Snackbar.show({
                        text: 'Phone numbers need to be 10 digits long.',
                        pos: 'bottom-center'
                    });
                    return false;
                }
            });

            return isValid;
        }

        function isExistnumber() {
            let inputs = $('#prod_spec_dyn').find('.row'); // Select all rows
            let focusElements = [];
            let isValid = true;

            const promises = inputs.map(function(index, element) {
                let countryCode = $(element).find('input[name="country_code[]"]').val().trim();
                let phoneNumber = $(element).find('input[name="wp_number[]"]').val().trim();
                let numbertType = $(element).find('select[name="email_type[]"]').val();

                console.log(countryCode);
                console.log(phoneNumber);

                return $.ajax({
                    // url: '#',
                    url: '{{ route('check_number_with_type') }}',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        code: countryCode,
                        number: phoneNumber,
                        type: numbertType
                    }),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                }).then(function(response) {
                    if (response.exists) {
                        console.log(
                            ` ${countryCode} and Number ${phoneNumber} with type ${numbertType} exists in the database.`
                            );
                        Snackbar.show({
                            text: 'Number is already exist with same type',
                            pos: 'bottom-center'
                        });
                        isValid = false;
                        focusElements.push($(element));
                    } else {
                        console.log(
                            ` ${countryCode} and number ${phoneNumber} with type ${numbertType} does not exist in the database.`
                            );
                    }
                }).catch(function(err) {
                    console.error('Error checking number:', err);
                    isValid = false;
                });
            });

            return Promise.all(promises).then(function() {
                if (focusElements.length > 0) {
                    focusElements.forEach(function(el) {
                        // el.find('input[name="newsletterEmail[]"]').focus();
                        // el.css('border', '1px solid red');
                        let numCode = el.find('input[name="country_code[]"]');
                        let phoneNumber = el.find('input[name="wp_number[]"]');
                        let numbertType = el.find('select[name="email_type[]"]');

                        numCode.focus();
                        numCode.css('border', '1px solid red');
                        phoneNumber.css('border', '1px solid red');
                        numbertType.css('border', '1px solid red');

                        phoneNumber.on('change', function() {
                            phoneNumber.css('border', '');
                        });
                        numCode.on('input', function() {
                            numCode.css('border', '');
                        });
                        numbertType.on('change', function() {
                            numbertType.css('border', '');
                        });
                    });
                }
                return isValid;
            });
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#create_wp_number').click(function(e) {
                e.preventDefault();
                console.log("clicked");
                if (!check_number()) {

                } else {
                    isExistnumber().then(function(isValid) {
                        if (isValid) {
                            console.log("passed");
                            var formData = new FormData($('#createWhatappForm')[0]);
                            $.ajax({
                                type: "POST",
                                url: '{{ route('sub_by_number_admin') }}',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    if (response.status == 200) {
                                        window.location.href = window.location.origin +
                                            "/admin/manage-whatapp?success=added";
                                    } else {
                                        window.location.href = window.location.origin +
                                            "/admin/manage-whatapp?success=failed";
                                    }
                                }
                            });
                        } else {
                            console.log("One or more Number already exist in the database.");

                        }
                    });
                }
            });
        });
    </script>
@endsection
