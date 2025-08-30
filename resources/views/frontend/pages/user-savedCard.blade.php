@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        {{-- <div class="col-lg-8 col-xl-9"> --}}
            <div class="d-flex align-items-center justify-content-between  mb-3">
                <h1 class="mb-0">Saved Cards</h1>
                <div class=" ps-0">
                    <div class="page-info-rank  ">
                        <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                        <a class=" text-decoration-none" href="#">Saved Cards</a>
    
                    </div>
                </div>
            </div>


        <div class="card">
            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                Manage Saved UPI
            </div>

            {{-- <div class="card-body">
                    <div id="card-list">
                        <!-- Credit Card Items will be injected here -->
                    </div>
                </div> --}}
            <div class="card-body">
                @isset($cards)
                @forelse ($cards as $card)
                    @php
                        // dd($card->card_no);
                        $cardNumber = $card->card_no;
                        $maskedCardNumber = str_repeat('**** ', 3) . substr($cardNumber, -4);
                    @endphp
                    <div id="card-list11" class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">
                        <!-- Credit Card Items will be injected here -->
                        <div>
                            <p class="card-number mb-0">{{ $card->card_provider }}</p>
                            <p class="mb-0">{{ $maskedCardNumber }}</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="#" class="btn btn-link mr-2"
                                onclick="editCard('{{ Crypt::encryptString($card->card_id) }}')">EDIT</a>
                            <a href="#" class="text-muted"
                                onclick="deleteCard('{{ Crypt::encryptString($card->card_id) }}')"><i
                                    class="fas fa-trash-alt"></i></a>
                        </div>
                    </div>
                @empty
                @endforelse
                @if (count($cards) == 0)
                    <div class="text-center mb-5" id="no-address">
                        <img class="mt-2" src="{{ asset('assets-frontend/img/card.png') }}" trigger="loop"
                            colors="primary:#121331,secondary:#08a88a" style="width:80px;height:60px">
                        </img>
                        <h5 class="mt-2">No Saved Card Found</h5>
                        <p class="text-muted mb-0">We couldn't find any card at the moment.
                            Stay
                            tuned!</p>
                    </div>
                @endif
                @endisset
                {{-- <div id="card-list11" class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">
                        <!-- Credit Card Items will be injected here -->
                        <div>
                            <p class="card-number mb-0">State Bank of India</p>
                            <p class="mb-0">**** **** **** 2365</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="#" class="btn btn-link mr-2" onclick="editCard('1')">EDIT</a>
                            <a href="#" class="text-muted" onclick="deleteCard('1')"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </div> --}}
            </div>
        </div>

        <!-- Modal for Editing Card -->
        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
            aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Credit Card</h5>
                        <button type="button" class="close" aria-label="Close" onclick="closeModal()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="#" method="post" id="editForm">
                            @csrf
                            <input type="hidden" id="edit_saved_card_id" value="">
                            <div class="form-group">
                                <label for="cardName">Card Name</label>
                                <input type="text" name="card_name" class="form-control" id="cardName">
                            </div>
                            <div class="form-group mt-4">
                                <label for="cardNumber">Card Number</label>
                                <input type="text" name="card_number" class="form-control" id="cardNumber">
                            </div>
                            <button type="submit" class="btn btn-primary mt-4" id="editSave">Save changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-4 mt-4">
            <div class="card-header h-auto" style="background-color: #f5f5f5;">
                FAQs
            </div>
            <div class="card-body">
               

                <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1600">
                    <ul class="accordion">
                        <li class="accordion-item m-0">
                            <a class="accordion-title active" href="javascript:void(0)">
                                
                                01. Why is my card being tokenised?
                            <i class="fa fa-chevron-down"></i></a>

                            <div class="accordion-content show">
                                <p>As per the new RBI guidelines to make card data more secure, merchants like Flipkart cannot store the
                                    card details of users...</p>
                            </div>
                        </li>

                        <li class="accordion-item m-0">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                02.What is a token?
                            <i class="fa fa-chevron-down"></i></a>

                            <div class="accordion-content">
                                <p>A token is generated when a user gives consent to Flipkart to tokenise their card...

                                </p>
                            </div>
                        </li>

                        <li class="accordion-item m-0">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                03. Is it safe to tokenise my card?
                            <i class="fa fa-chevron-down"></i></a>

                            <div class="accordion-content">
                                <p>Yes, a tokenised card transaction is considered safer as the actual card details are not shared with
                                    the Flipkart...</p>
                            </div>
                        </li>
                        <li class="accordion-item m-0">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                04. Is tokenisation of card mandatory?
                            <i class="fa fa-chevron-down"></i></a>

                            <div class="accordion-content">
                                <p>No, the customer can choose whether or not to tokenise their card.</p>
                            </div>
                        </li>
                        <li class="accordion-item m-0">
                            <a class="accordion-title" href="javascript:void(0)">
                                
                                05. What happens if I don't give consent to secure my card?
                            <i class="fa fa-chevron-down"></i></a>

                            <div class="accordion-content">
                                <p>If you don't give consent to tokenise your card, you need to enter your card details for every
                                    transaction...</p>
                            </div>
                        </li>
                    </ul>
                </div>
                {{-- <p><a href="#" class=" fw-bold fs-16 text-btn cursor-pointer" >View all FAQs</a></p> --}}

            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        $('#cardNumber').on('input', function() {
            let value = this.value.replace(/[^0-9]/g, '');
            value = value.replace(/(.{4})/g, '$1 ').trim();
            this.value = value;
        });
    </script>
    <script>
        function editCard(index) {
            // console.log(index);
            $.ajax({
                type: "get",
                url: "{{ route('retrive_SavedCard_Data') }}",
                data: {
                    id: index
                },
                success: function(response) {
                    var formattedCardNumber = response.data.card_no.replace(/(\d{4})(?=\d)/g, '$1 ');
                    // console.log(response);
                    document.getElementById('edit_saved_card_id').value = index;
                    document.getElementById('cardName').value = response.data.card_provider;
                    document.getElementById('cardNumber').value = formattedCardNumber;
                    $('#editModal').modal('show');
                }
            });
            // const card = cards[index];
            // document.getElementById('cardName').value = card.name;
            // document.getElementById('cardNumber').value = card.number;
            // $('#editModal').modal('show');

            // document.getElementById('editForm').onsubmit = function(e) {
            //     e.preventDefault();
            //     cards[index].name = document.getElementById('cardName').value;
            //     cards[index].number = document.getElementById('cardNumber').value;
            //     closeModal();
            //     renderCards();
            // };
        }
        $(document).ready(function() {
            $('#editSave').on('click', function(e) {
                // console.log($('#cardNumber').val().trim()
                // .length)
                e.preventDefault();
                let cardNumber = $('#cardNumber').val().trim().replace(/\D/g, '');
                if ($('#cardName').val().trim() == '') {
                    Snackbar.show({
                        text: 'Please Enter Card Name To Continue',
                        pos: 'bottom-center'
                    });
                    $('#cardName').focus();
                } else if (cardNumber == '' || cardNumber.length < 15) {
                    Snackbar.show({
                        text: 'Please Enter Card Number To Continue',
                        pos: 'bottom-center'
                    });
                    $('#cardNumber').focus();
                } else {
                    $(e.target).text("");
                    $(e.target).attr('disabled', true)
                    $(e.target).append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#editForm')[0]);
                    $.ajax({
                        type: "post",
                        url: "{{ route('edit_saved_card') }}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            // if (response.status == 200) {
                            //     window.location.href = window.location.origin +
                            //         "/form-success-page?success=added"
                            // }
                        }
                    });
                }
            });
        });


        function deleteCard(index) {
            // console.log(index);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Card record!",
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
                        type: "post",
                        url: "{{ route('delete_saved_card') }}",
                        data: {
                            id: index
                        },
                        success: function(response) {
                            console.log(response);
                            window.location.href = window.location.origin +
                                "/user-saved-cards?success=deleted"
                        },
                        error: function(xhr) {
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                } else {
                    swal("Cancelled", "Your Card is safe", "error");
                }
            });


        }

        function closeModal() {
            $('#editModal').modal('hide');
        }

        // document.addEventListener('DOMContentLoaded', renderCards);
    </script>
    <script>
        $(document).ready(function() {

            @if (request()->success == 'deleted')
                new Notify({
                    status: 'success',
                    title: 'Card Deleted',
                    text: 'Card has been deleted successfully',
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
@endsection
