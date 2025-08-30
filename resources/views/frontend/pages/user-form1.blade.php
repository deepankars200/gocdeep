@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="">
                <!-- Start Title -->
                <div class="row">

                    <!-- /.End Title -->
                    <!-- Start Short Sescription -->
                    <div class="col-lg-12">
                        <h1 class="display-4 fw-bold"><span class="underline position-relative text-primary"> Your </span>
                            daily dose of Autism shots</h1>
                        <p class="fs-17">This blog is dedicated to Autism Awareness, Understanding, and Empowerment. Here,
                            we
                            aim to provide valuable knowledge and support, as we explore unique experiences and share
                            insights
                            to help navigate this journey together. Let's empower each other through knowledge and
                            understanding.
                        </p>

                    </div>
                </div>
                <!-- /.End Short Sescription -->
            </div>
        </div>
        <div class="row mt-3">
            <div class="row justify-content-center">
                <div class="col-md-12 col-lg-10">
                    <div class="col-md-8">

                    </div>
                </div>
            </div>
        </div>

    </div>
    @include('frontend.include.footer2')
@endsection
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
@section('script')
    <script>
        $(document).ready(function() {
            $('#city').select2({
                tags: true,
                maximumSelectionLength: 1,
            });
        });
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
                return text.split(" ").join("-").toLowerCase();
            }
            if ($('#current_full_name').val !== '') {
                $('#current_full_name').val(makeEachLetterOfWordCapitalize($(this).val()));
                console.log("updating");
                $('#user_slug').val($(this).val());

                // let slug = makeSlug($(this).val());
                // $.ajax({
                //     url: '/admin/check-slug',
                //     type: 'GET',
                //     data: {
                //         slug: slug
                //     },
                //     success: function(response) {
                //         if (response.exists) {
                //             slug += '-' + Math.random().toString(36).substring(7);
                //         }
                //         $('#user_slug').val(slug);
                //     },
                //     error: function(xhr, status, error) {
                //         console.error(error);
                //     }
                // });
            }
        });

        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/user/");
        });
    </script>
@endsection
