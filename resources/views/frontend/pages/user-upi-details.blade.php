@extends('frontend.layout.master_layout_user')

@section('main-content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js">

    @php
        // dd(Auth::user());
        // dd($allDetails);
    @endphp
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Saved UPI</h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                    <a class=" text-decoration-none" href="#">Saved UPI</a>

                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header h-auto bg-light text-start">
                Manage Saved UPI
            </div>
            @isset($allDetails)
                @forelse ($allDetails as $upi)
                    @php
                        // dd($upi->upi_provider);
                        if ($upi->upi_provider == 'AMAZON PAY') {
                            $providerImg = 'AMAZONPAY.png';
                        } elseif ($upi->upi_provider == 'BHIM') {
                            $providerImg = 'BHIM.png';
                        } elseif ($upi->upi_provider == 'CRED') {
                            $providerImg = 'CRED.png';
                        } elseif ($upi->upi_provider == 'GOOGLE PAY') {
                            $providerImg = 'GOOGLEPAY.png';
                        } elseif ($upi->upi_provider == 'MOBIKWIK') {
                            $providerImg = 'MOBIKWIK.png';
                        } elseif ($upi->upi_provider == 'PAYTM') {
                            $providerImg = 'PAYTM.png';
                        }
                    @endphp
                    <div class="card-body d-flex align-items-center border p-3 mb-2">
                        <div class="d-flex align-items-center flex-grow-1">
                            <img src="{{ asset('assets-frontend/img/upi') }}/{{ $providerImg }}" alt="UPI Icon"
                                class="mr-3 rounded-circle" style="width: 40px; height: 40px; margin-right: 10px">
                            <div>
                                <h6 class="mb-0">{{ $upi->upi_provider }}</h6>
                                <div class="text-muted">{{ $upi->upi_payUpi_id }}</div>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-link text-danger p-0"
                                onclick="deleteSingleUPIdetails('{{ $upi->upi_id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                @empty
                @endforelse
                @if (count($allDetails) == 0)
                    <div class="text-center mb-5" id="no-address">
                        <img class="mt-2" src="{{ asset('assets-frontend/img/upi-icon.png') }}" trigger="loop"
                            colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">
                        </img>
                        <h5 class="mt-2">No Saved UPI Found</h5>
                        <p class="text-muted mb-0">We couldn't find any UPI at the moment.
                            Stay
                            tuned!</p>
                    </div>
                @endif
            @endisset
        </div>
        <div class="card mb-4">
            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                FAQs
            </div>
            <div class="card-body">
                <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                    <ul class="accordion">
                        <li class="accordion-item m-0 ">
                            <a class="accordion-title active" href="javascript:void(0)">
                                
                                01. Why is my UPI being saved on Flipkart?
                            <i class="fa fa-chevron-down"></i></a>
    
                            <div class="accordion-content show">
                                <p>It's quicker. You can save the hassle of typing in the complete UPI information every time you shop
                                    at Flipkart by saving your UPI details. You can make your payment by selecting the saved UPI ID of
                                    your choice at checkout. While this is obviously faster, it is also very secure.</p>
                            </div>
                        </li>
    
                        <li class="accordion-item m-0 ">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                02. Is it safe to save my UPI on Flipkart?
                            <i class="fa fa-chevron-down"></i></a>
    
                            <div class="accordion-content">
                                <p> Absolutely. Your UPI ID information is 100 percent safe with us. UPI ID details are non PCI compliant
                                    and are non-confidential data.
    
                                </p>
                            </div>
                        </li>
    
                        <li class="accordion-item m-0 ">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                03. What all UPI information does Flipkart store?
                            <i class="fa fa-chevron-down"></i></a>
    
                            <div class="accordion-content">
                                <p>Flipkart only stores UPI ID and payment provider details. We do not store UPI PIN/MPIN.</p>
                            </div>
                        </li>
                        <li class="accordion-item m-0 ">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                04. Can I delete my saved UPI?
                            <i class="fa fa-chevron-down"></i></a>
    
                            <div class="accordion-content">
                                <p>Yes, you can delete your UPI ID at any given time.</p>
                            </div>
                        </li>
    
                    </ul>
                </div>


                {{-- <p><a href="#" class=" fw-bold fs-16 text-btn" >View all FAQs</a></p> --}}
            </div>
           
            <!-- </div> -->

        </div>

        <!--  -->
        {{-- </div> --}}
    </div>
    <div class="modal fade" id="deleteCategory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a UPI ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your UPI will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="bi bi-x"></i>
                                Close</button>
                            <form action="{{ route('deleteUpiDetails') }}" method="post" id="deleteCategory">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    {{-- <script>
        function deleteSingleUPIdetails(e, category_id) {
            var deleteCategory = new bootstrap.Modal(document.getElementById('deleteCategory'), {
                keyboard: false
            });
            $('#selected_cat_id').val(category_id);
            deleteCategory.show();
        }
    </script> --}}
    <script>
        $(document).ready(function() {

            @if (request()->success == 'deleted')
                new Notify({
                    status: 'success',
                    title: 'UPI Id Deleted',
                    text: 'UPI Id has been deleted successfully',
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
        function deleteSingleUPIdetails(upi_id) {
            // SweetAlert for confirmation
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this UPI record!",
                icon: "warning",
                buttons: {
                    cancel: {
                        text: "No, cancel!",
                        value: false,
                        visible: true,
                        className: "btn btn-secondary custom-cancel-btn",
                        closeModal: true,
                    },
                    confirm: {
                        text: "Yes, delete it!",
                        value: true,
                        visible: true,
                        className: "btn btn-danger custom-confirm-btn",
                        closeModal: false
                    }
                }
            }).then((isConfirm) => {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ route('deleteUpiDetails') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            upi_payUpi_id: upi_id
                        },
                        success: function(response) {
                            if (response.success) {
                                window.location.href = window.location.origin +
                                    "/user-upi-details?success=deleted"
                            } else {
                                swal("Error!", response.message, "error");
                            }
                        },
                        error: function(xhr) {
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                } else {
                    swal("Cancelled", "Your UPI is safe.", "error");
                }
            });
        }
    </script>
@endsection
