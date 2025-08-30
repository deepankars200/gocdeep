@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        @php
            // dd(Auth::user());
            // dd($allCards[0]);
        @endphp

        <div class="d-flex align-items-center justify-content-between  mb-2">
            <h1 class="mb-0">Pan Card Details</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">Pan Card Details</a>

                </div>
            </div>
        </div>

        @if (count($allCards) == 0)
            <div class="content-area bg-white card w-100 p-0" style="border-radius: 10px; ">
                <div class="card">
                    <div class="card-header h-auto" style="background-color: #f5f5f5;">
                        PAN Card Information
                    </div>
                    <div class="card-body mt-2">
                        <form action="#" method="POST" id="PanFormDetails">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="panCardNumber">PAN Card Number</label>
                                <input type="text" class="form-control" name="panCardNumber" id="panCardNumber"
                                    placeholder="Enter PAN Card Number">
                            </div>
                            <div class="form-group mb-3">
                                <label for="fullName">Full Name</label>
                                <input type="text" class="form-control" id="fullName" name="fullName"
                                    placeholder="Enter Full Name">
                            </div>
                            <div class="form-group mb-3">
                                <label for="uploadPAN">Upload PAN Card (Only JPEG file is allowed)</label>
                                <input type="file" name="uploadPAN" class="form-control form-control-file pt-4"
                                    style="height: 75px;" id="uploadPAN" accept=".jpg, .jpeg">
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="declaration">
                                <label class="form-check-label fw-normal " for="declaration">I do hereby declare that PAN
                                    furnished/stated above is correct and belongs to me, registered as an account holder
                                    with www.godsownchild.com. I further declare that I shall solely be held responsible for
                                    the
                                    consequences, in case of any false PAN declaration.</label>
                            </div>
                            <button type="submit" id="PanFormSubmitBtn" class="btn default-btn">UPLOAD</button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-header">
                </div>
                <div class="card-body">
                    <a class="text-decoration-none">
                        <div class="wishlist-item row align-items-center border-bottom pb-1 pt-0">
                            <div class="col-4 col-md-2 d-flex">
                                <img src="{{ asset('assets/pancard_image_thumbnails') }}/{{ $allCards[0]->pan_image }}"
                                    alt="Item Image" class="img-fluid"
                                    style="max-width: 100%; height: auto; object-fit: cover;">
                            </div>
                            <div class="col-6 col-md-8">
                                <h5 class="item-title mt-1 fs-16 text-capitalize">{{ $allCards[0]->pan_full_name }}</h5>
                                <p class="item-price text-primary fs-14">{{ $allCards[0]->pan_card_number }}</p>
                            </div>
                            <div class="col-2 col-md-2 d-flex justify-content-end">
                                <button class="btn delete-btn" id="panCardEdtBtn"
                                    data-id="{{ Crypt::encryptstring($allCards[0]->pan_id) }}">
                                    <i class="fa-solid fa-pencil" style="color: red;"></i>
                                </button>
                                <button class="btn delete-btn"
                                    onclick="deleteSingleCategory(event,'{{ Crypt::encryptstring($allCards[0]->pan_id) }}')"
                                    id="panCardDltBtn">
                                    <i class="fas fa-trash-alt" style="color: red;"></i>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        @endif
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a Pan Details ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your Pan Details will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none" data-dismiss="modal"><i
                                    class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="#" method="post" id="deleteFCategory">
                                @csrf
                                <input type="hidden" name="selected_cat_id" id="selected_cat_id">
                                <button type="submit" class="btn btn-danger" id="delete_all_category">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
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

                var fileInput = $('#uploadPAN')[0].files[0];
                if (!fileInput) {
                    Snackbar.show({
                        text: 'Please upload PAN Card (JPEG only)',
                        pos: 'bottom-center'
                    });
                    // $('#uploadPAN').focus();
                    return;
                } else if (fileInput.type != "image/jpeg") {
                    Snackbar.show({
                        text: 'Only JPEG files are allowed',
                        pos: 'bottom-center'
                    });
                    return;
                }

                if (!$('#declaration').is(':checked')) {
                    $('#declaration').focus();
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
                $.ajax({
                    type: "POST",
                    url: "{{ route('pan_details_submit_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            new Notify({
                                status: 'success',
                                title: "PanCard Added",
                                text: 'PanCard Added successfully',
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
                            setInterval(function() {
                                window.location.reload();
                            }, 2000);
                        } else if (response.status == 400) {
                            new Notify({
                                status: 'Error',
                                title: "PanCard Submission failed",
                                text: 'PanCard Submission failed',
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
                            $('#PanFormSubmitBtn').text("");
                            $('#PanFormSubmitBtn').text("UPLOAD");
                            $('#PanFormSubmitBtn').attr('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        Snackbar.show({
                            text: 'Error submitting Pan. Please try again.',
                            pos: 'bottom-center'
                        });
                        console.error(xhr.responseText);
                    }
                });
            }
        });
        // $(document).ready(function() {
        //     function deleteSingleCategory(e, category_id) {
        //         var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
        //             keyboard: false
        //         });
        //         $('#selected_cat_id').val(category_id);
        //         deleteCategory.show();
        //     }

        //     $('#panCardDltBtn').on('click', function(e) {
        //         e.preventDefault();
        //     });
        // });edit-user-pancard-details
    </script>
    <script>
        $(document).ready(function() {
            $('#panCardEdtBtn').on('click', function(e) {
                e.preventDefault();
                var panCardId = $(this).data('id');
                window.location.href = window.location.origin + "/edit-user-pancard-details/" + panCardId;
            })
        });

        function deleteSingleCategory(e, pan_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(pan_id);
            deleteCategory.show();
        }
    </script>
    <script>
        $(document).ready(function() {
            @if (request()->success == 'deleted')
                new Notify({
                    status: 'Deleted',
                    title: 'Pan Detalils Deleted',
                    text: 'Pan Detalils has been deleted successfully',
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
            @endif
        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            function deletePanDetails() {
                var formData = new FormData($('#deleteFCategory')[0]);
                $.ajax({
                    type: "POST",
                    url: "{{ route('delete_user_pancard_details_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            Snackbar.show({
                                text: 'PanCard deleted successfully',
                                pos: 'bottom-center'
                            });
                            new Notify({
                                status: 'success',
                                title: "PanCard Deleted",
                                text: 'PanCard Deleted successfully',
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
                            setInterval(function() {
                                window.location.reload();
                            }, 2000);
                        } else if (response.status == 400) {
                            Snackbar.show({
                                text: 'PanCard deletion failed',
                                pos: 'bottom-center'
                            });
                            new Notify({
                                status: 'success',
                                title: "PanCard deletion failed",
                                text: 'Try After Some Time',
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
                    },
                    error: function(xhr, status, error) {
                        Snackbar.show({
                            text: 'Error Deleteing Pan details. Please try again.',
                            pos: 'bottom-center'
                        });
                        new Notify({
                            status: 'error',
                            title: "Deleting pan details Failed",
                            text: 'Try After Some Time',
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
                });
            }
            $('#delete_all_category').on('click', function(e) {
                e.preventDefault();
                deletePanDetails();
            })
            $('#deleteCategory').on('submit', function(e) {
                e.preventDefault();
                deletePanDetails();
            })
        });
    </script>
@endsection
