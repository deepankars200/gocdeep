@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Create Newsletter</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Subscription</a></li>
                                <li class="breadcrumb-item">Manage Newsletter</li>
                                <li class="breadcrumb-item active">Add Newsletter</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- end page title --}}
            {{-- start form --}}
            <form action="#" method="POST" id="createNewsLetterForm" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Newsletter </h5>
                            </div>
                            <div class="card-body">
                                <div id="prod_spec_dyn">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="">
                                                <label class="form-label" for="meta-description-input">Email <span
                                                        class="text-danger">*</span></label>
                                                <div>
                                                    <input type="text" class="form-control" value=""
                                                        name="newsletterEmail[]" id="emailInput"
                                                        placeholder="Enter Email Id">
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
                        <div class="card">
                            <div class="d-flex justify-content-between">
                                <div class="mt-4 mb-4 ms-3">
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_newsletter') }}">Cancel</a>
                                </div>
                                <div class="mt-4 mb-4">
                                    <a class="btn btn-outline-secondary waves-effect waves-light me-2"
                                        href="{{ route('add_newsletter') }}">Clear Form</a>
                                    {{-- <button type="submit" class="btn btn-info w-lg me-3" id="create_product">Create
                                                            Product</button> --}}
                                    <button type="submit" class="btn btn-info w-lg me-3" id="create_newsletter">Create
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
                                        <div class="col-md-7 pe-0">
                                            <div class="">
                                                <div id="bullet_point">
                                                    <input type="text" class="form-control"
                                                        value="" name="newsletterEmail[]" id="emailInput"
                                                        placeholder="Enter Email Id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">

                                                <select class="form-select" id="email_type" name="email_type[]"
                                                    data-choices data-choices-search-false>
                                                    <option value="Subscriber" selected>Subscriber</option>
                                                    <option value="Parent">Parent</option>
                                                    <option value="Professional">Professional</option>
                                                    <option value="Business">Business</option>
                                                </select>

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
        function isValidEmail(email) {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function checkemail() {
            let inputs = $('#prod_spec_dyn').find('.row'); // Select all rows

            let isValid = true;
            inputs.each(function(index, element) {
                let emailAdd = $(element).find('input[name="newsletterEmail[]"]').val().trim();
                console.log(emailAdd);

                if (emailAdd === "") {
                    isValid = false;
                    Snackbar.show({
                        text: 'Please Enter Email to Continue',
                        pos: 'bottom-center'
                    });
                    return false;
                }
                if (!isValidEmail(emailAdd)) {
                    isValid = false;
                    Snackbar.show({
                        text: 'Please Enter a Valid Email Address',
                        pos: 'bottom-center'
                    });
                    return false;
                }
            });
            return isValid;
        }

        // function isExistEmail() {
        //     let inputs = $('#prod_spec_dyn').find('.row'); // Select all rows
        //     let isValid = true;
        //     const promises = inputs.map(function(index, element) {
        //         let emailAdd = $(element).find('input[name="newsletterEmail[]"]').val().trim();
        //         let emailDrop = $(element).find('select[name="email_type[]"]').val();
        //         console.log(emailAdd);
        //         console.log(emailDrop);

        //         return $.ajax({
        //             url: '{{ route('check_email_with_type') }}',
        //             method: 'POST',
        //             contentType: 'application/json',
        //             data: JSON.stringify({
        //                 email: emailAdd,
        //                 type: emailDrop
        //             }),
        //             headers: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             }
        //         }).then(function(response) {
        //             if (response.exists) {
        //                 console.log(`Email ${emailAdd} with type ${emailDrop} exists in the database.`);
        //                 isValid = false;
        //             } else {
        //                 console.log(
        //                     `Email ${emailAdd} with type ${emailDrop} does not exist in the database.`);
        //             }
        //         }).catch(function(err) {
        //             console.error('Error checking email:', err);
        //             isValid = false;
        //         });
        //     });
        // }
        // $.ajaxSetup({
        //     headers: {
        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //     }
        // });
        // // $(document).ready(function() {
        // //     $('#create_newsletter').click(function(e) {
        // //         e.preventDefault();
        // //         console.log("clicked");
        // //         if (!checkemail()) {

        // //         } else {
        // //             isExistEmail().then(function(isValid) {
        // //                 if (isValid) {
        // //                     console.log("passed");
        // //                     var formData = new FormData($('#createNewsLetterForm')[0]);
        // //                     $.ajax({
        // //                         type: "POST",
        // //                         url: '#', // Update to the actual URL or route
        // //                         // {{ route('sub_by_email_admin') }}
        // //                         data: formData,
        // //                         processData: false,
        // //                         contentType: false,
        // //                         success: function(response) {
        // //                             if (response.status == 200) {
        // //                                 window.location.href = window.location
        // //                                     .origin +
        // //                                     "/admin/manage-newsletter?success=added";
        // //                             } else {
        // //                                 window.location.href = window.location
        // //                                     .origin +
        // //                                     "/admin/manage-newsletter?success=failed";
        // //                             }
        // //                         }
        // //                     });
        // //                 }
        // //             });
        // //         }
        // //         // } else if (isExistEmail()) {

        // //         // } else {
        // //         //     console.log("passed")
        // //         //     var formData = new FormData($('#createNewsLetterForm')[0]);
        // //         //     $.ajax({
        // //         //         type: "POST",
        // //         //         url: '#',
        // //         //         // {{ route('sub_by_email_admin') }}
        // //         //         data: formData,
        // //         //         processData: false,
        // //         //         contentType: false,
        // //         //         success: function(response) {
        // //         //             if (response.status == 200) {
        // //         //                 window.location.href = window.location.origin +
        // //         //                     "/admin/manage-newsletter?success=added";
        // //         //             } else {
        // //         //                 window.location.href = window.location.origin +
        // //         //                     "/admin/manage-newsletter?success=failed";
        // //         //             }
        // //         //         }
        // //         //     });
        // //         // }
        // //     });
        // // });
        // $(document).ready(function() {
        //     $('#create_newsletter').click(function(e) {
        //         e.preventDefault();
        //         console.log("clicked");

        //         if (!checkemail()) {
        //             // Handle checkemail failure
        //         } else {
        //             isExistEmail().then(function(isValid) {
        //                 if (isValid) {
        //                     console.log("passed");
        //                     var formData = new FormData($('#createNewsLetterForm')[0]);
        //                     $.ajax({
        //                         type: "POST",
        //                         // url: '{{ route('sub_by_email_admin') }}',
        //                         url : "#",
        //                         data: formData,
        //                         processData: false,
        //                         contentType: false,
        //                         success: function(response) {
        //                             if (response.status == 200) {
        //                                 window.location.href = window.location.origin +
        //                                     "/admin/manage-newsletter?success=added";
        //                             } else {
        //                                 window.location.href = window.location.origin +
        //                                     "/admin/manage-newsletter?success=failed";
        //                             }
        //                         }
        //                     });
        //                 } else {
        //                     console.log("One or more emails already exist in the database.");
        //                 }
        //             });
        //         }
        //     });
        // });




        function isExistEmail() {
            let inputs = $('#prod_spec_dyn').find('.row'); // Select all rows
            let isValid = true;
            let focusElements = [];

            const promises = inputs.map(function(index, element) {
                let emailAdd = $(element).find('input[name="newsletterEmail[]"]').val().trim();
                let emailDrop = $(element).find('select[name="email_type[]"]').val();
                console.log(emailAdd);
                console.log(emailDrop);

                return $.ajax({
                    url: '{{ route('check_email_with_type') }}',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        email: emailAdd,
                        type: emailDrop
                    }),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                }).then(function(response) {
                    if (response.exists) {
                        console.log(`Email ${emailAdd} with type ${emailDrop} exists in the database.`);
                        Snackbar.show({
                            text: 'Email is already exist with same type',
                            pos: 'bottom-center'
                        });
                        isValid = false;
                        focusElements.push($(element));
                    } else {
                        console.log(
                            `Email ${emailAdd} with type ${emailDrop} does not exist in the database.`);
                    }
                }).catch(function(err) {
                    console.error('Error checking email:', err);
                    isValid = false;
                });
            });

            return Promise.all(promises).then(function() {
                if (focusElements.length > 0) {
                    focusElements.forEach(function(el) {
                        // el.find('input[name="newsletterEmail[]"]').focus();
                        // el.css('border', '1px solid red');
                        let emailInput = el.find('input[name="newsletterEmail[]"]');
                        let emailSelect = el.find('select[name="email_type[]"]');

                        emailInput.focus();
                        emailInput.css('border', '1px solid red');
                        emailSelect.css('border', '1px solid red');

                        emailInput.on('input', function() {
                            emailInput.css('border', '');

                        });
                        emailSelect.on('change', function() {
                            emailSelect.css('border', '');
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
            $('#create_newsletter').click(function(e) {
                e.preventDefault();
                console.log("clicked");

                if (!checkemail()) {

                } else {
                    isExistEmail().then(function(isValid) {
                        if (isValid) {
                            console.log("passed");
                            var formData = new FormData($('#createNewsLetterForm')[0]);
                            $.ajax({
                                type: "POST",
                                url: '{{ route('sub_by_email_admin') }}',
                                // url: '#',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    if (response.status == 200) {
                                        window.location.href = window.location.origin +
                                            "/admin/manage-newsletter?success=added";
                                    } else {
                                        window.location.href = window.location.origin +
                                            "/admin/manage-newsletter?success=failed";
                                    }
                                }
                            });
                        } else {
                            console.log("One or more emails already exist in the database.");

                        }
                    });
                }
            });
        });
    </script>
@endsection
