@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        @php
            // dd(Auth::user());
            // dd($pan_details);
        @endphp

        <h3 class="fs-35">Edit Pan Card</h3>
        <hr>
        <div class="content-area bg-white card w-100 p-0" style="border-radius: 10px; ">
            <div class="card">
                <div class="card-header h-auto" style="background-color: #f5f5f5;">
                    PAN Card Information
                </div>
                <div class="card-body mt-2">
                    <form action="#" method="POST" id="PanFormDetails">
                        @csrf
                        <input type="hidden" name="edit_pan_id" id="edit_pan_id" value="{{ $pan_id }}">
                        <div class="form-group mb-3">
                            <label for="panCardNumber">PAN Card Number</label>
                            <input type="text" class="form-control" name="panCardNumber"
                                value="{{ $pan_details->pan_card_number }}" id="panCardNumber"
                                placeholder="Enter PAN Card Number">
                        </div>
                        <div class="form-group mb-3">
                            <label for="fullName">Full Name</label>
                            <input type="text" class="form-control" id="fullName" name="fullName"
                                placeholder="Enter Full Name" value="{{ $pan_details->pan_full_name }}">
                        </div>
                        <div class="form-group mb-3">
                            <label for="uploadPAN">Upload PAN Card (Only JPEG file is allowed)</label>
                            <input type="file" name="uploadPAN" class="form-control form-control-file pt-4"
                                style="height: 75px;" id="uploadPAN" accept=".jpg, .jpeg">
                            @if ($pan_details->pan_image)
                                <p class="oldFileName mt-2"><span style="color:#0d96e4;">Previously Uploaded File: </span>
                                    {{ $pan_details->pan_image }}</p>
                            @endif
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="declaration">
                            <label class="form-check-label fw-normal " for="declaration">I do hereby declare that PAN
                                furnished/stated above is correct and belongs to me, registered as an account holder
                                with www.godsownchild.com. I further declare that I shall solely be held responsible for
                                the
                                consequences, in case of any false PAN declaration.</label>
                        </div>
                        <button type="submit" id="PanFormSubmitBtn" class="btn btn-primary">UPDATE</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('#panCardNumber').focus();
        $(document).ready(function() {
            $('#PanFormSubmitBtn').on('click', function(e) {
                e.preventDefault();
                panSubmitForm();
            })

            $('#PanFormDetails').on('submit', function(e) {
                e.preventDefault();
                panSubmitForm();
            })

            function panSubmitForm() {
                console.log("submit form");

                var panCardNumber = $('#panCardNumber').val().trim();
                var panCardPattern = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{10}$/;
                if (panCardNumber == "") {
                    Snackbar.show({
                        text: 'Please enter PAN Card Number',
                        pos: 'bottom-center'
                    });
                    return;
                } else if (panCardNumber.length != 10) {
                    Snackbar.show({
                        text: 'PAN Card Number must be exactly 10 characters long',
                        pos: 'bottom-center'
                    });
                    return;
                } else if (!panCardPattern.test(panCardNumber)) {
                    Snackbar.show({
                        text: 'Enter a valid Pan Card Number',
                        pos: 'bottom-center'
                    });
                    return;
                }

                if ($('#fullName').val().trim() == "") {
                    Snackbar.show({
                        text: 'Please enter Full Name',
                        pos: 'bottom-center'
                    });
                    return;
                }
                if (!$('#declaration').is(':checked')) {
                    Snackbar.show({
                        text: 'Please accept the declaration',
                        pos: 'bottom-center'
                    });
                    return;
                }
                var formData = new FormData($('#PanFormDetails')[0]);
                $('#PanFormSubmitBtn').text("");
                $('#PanFormSubmitBtn').attr('disabled', true);
                $('#PanFormSubmitBtn').append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                // ajax function added
                $.ajax({
                    type: "POST",
                    url: "{{ route('edit_pan_details_submit_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // console.log("success");
                        new Notify({
                            status: 'success',
                            title: 'Pan Card Updated',
                            text: 'Your pan card details have been updated successfully',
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
                        setTimeout(function() {
                            window.location.href = window.location.origin + '/user-pancard-details'
                        }, 2000);
                    },
                    error: function(xhr, status, error) {
                        Snackbar.show({
                            text: 'Error Updating Pan. Please try again.',
                            pos: 'bottom-center'
                        });
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    </script>
    <script>
        document.getElementById('uploadPAN').addEventListener('change', function() {
            var fileName = this.files[0] ? this.files[0].name : 'No file selected';
            document.getElementById('newFileName').textContent = 'Selected File: ' + fileName;
        });
    </script>
@endsection
