@extends('frontend.layout.master_layout_user')

@section('main-content')

    <div class="page-content">
        <!-- Right Content Area -->
        {{-- <div class="col-lg-8 col-xl-9"> --}}
            <div class="d-flex align-items-center justify-content-between  mb-3">
                <h1 class="mb-0">Coupons
                </h1>
                <div class=" ps-0">
                    <div class="page-info-rank  ">
                        <a href="{{ route('Index') }}" class=" text-decoration-none">Home</a>
                        <a class=" text-decoration-none" href="#">Coupons
                        </a>
    
                    </div>
                </div>
            </div>
        @php
            // dd($availableCoupons);
        @endphp
        <div class="card mb-4">
            <div class="card-header h-auto d-flex justify-content-between align-items-center"
                style="background-color: #f5f5f5;">
                <!-- <a href="#">Edit</a> -->
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs nav-css flex-column flex-md-row" id="myTab" role="tablist">
                    <li class="nav-item ">
                        <a class="nav-link {{ count($availableCoupons) == 0 && count($upcomingCoupons) == 0 ? 'active' : (count($availableCoupons) > 0 ? 'active' : '') }}" id="available-tab" data-toggle="tab" href="#available" role="tab"
                            aria-controls="available" aria-selected="true">Available Coupons</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ count($availableCoupons) == 0 && count($upcomingCoupons) > 0 ? 'active' : '' }}" id="upcoming-tab" data-toggle="tab" role="tab" href="#expired" aria-controls="upcoming"
                            aria-selected="false">Upcoming Coupons</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" id="expired-tab" data-toggle="tab" href="#expired" role="tab"
                            aria-controls="expired" aria-selected="false">Expired Coupons</a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent ">
                    <!-- Available Coupons Tab -->

                    <div class="tab-pane {{ count($availableCoupons) == 0 && count($upcomingCoupons) == 0 ? 'd-block' : (count($availableCoupons) > 0 ? 'd-block' : 'd-none') }}"
                        id="available_Coupons" role="tabpanel" aria-labelledby="available-tab">
                        <div class="row mt-4">
                            <div class="col-12">
                                <h3>Available Coupons</h3>
                                <div class=" mt-4">
                                    <div class="card-container">
                                        @isset($availableCoupons)
                                            @forelse ($availableCoupons as $item)
                                                @php
                                                    // dd($item);
                                                @endphp
                                                <div class="card mb-3">
                                                    <div class="card-body d-flex flex-column flex-lg-row">
                                                        <!-- Content of the first card -->
                                                        <div class="d-flex align-items-center justify-content-center me-lg-3 mt-1 mb-lg-0"
                                                            style="border: 2px dashed var(--mainColor); border-radius: 10px; padding: 10px; min-width: 80px; height: 90px">
                                                            <div class="text-center">
                                                                @php
                                                                    if ($item->coupon_off_type == 'Percentage') {
                                                                        $sign = '%';
                                                                    } elseif ($item->coupon_off_type == 'Amount') {
                                                                        $sign = '₹';
                                                                    }
                                                                @endphp
                                                                <h4 class="m-0">
                                                                    {{ $sign }}{{ $item->coupon_off_value }}</h4> 
                                                                <p class="m-0">OFF</p>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex flex-column flex-grow-1">
                                                            <div
                                                                class="row flex-column flex-lg-row justify-content-between align-items-start align-items-lg-start">
                                                                <div class="col-lg-9 col-md-9 mt-1 mb-lg-0">
                                                                    <h5 class="card-title" style="text-align: start;">
                                                                        {{ $item->coupon_title }}</h5>
                                                                    @php
                                                                        $desc = strip_tags($item->coupon_desc);
                                                                        $desc = substr($desc, 0, 180);
                                                                    @endphp
                                                                    <p class="card-text mt-1">{{ $desc }}</p>
                                                                </div>



                                                                {{-- new code start --}}
                                                                <div
                                                                    class="col-lg-3 col-md-3 d-flex flex-column align-items-end p-0">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <span class="text-success fw-bold me-2">Available</span>
                                                                        
                                                                    </div>
                                                                    <div class="d-flex flex-column align-items-center">
                                                                        <button class="btn default-btn mb-2 coupon-section1a"
                                                                            id="coupon-section1a"
                                                                            style="min-height: 40px; max-width: 170px;"
                                                                            type="button">
                                                                            GET THE DEAL
                                                                        </button>
                                                                        <div class="d-none align-items-center  border-main-color rounded p-1 w-100 coupon-section1"
                                                                            id="coupon-section1"
                                                                            style="border:1px dashed var(--mainColor); min-height: 40px; max-width: 170px;">
                                                                            <span id="couponCode" class="me-1 fw-bold"
                                                                                style="font-size: 1.2rem;">{{ $item->coupon_code }}</span>
                                                                            <i
                                                                                class="fa fa-copy cursor-pointer" title="copy code" onclick="copyToClipboard()" style="padding: 7px;
    background-color: #e0e4ff;"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                {{-- new code end --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer d-flex justify-content-between align-items-start"
                                                        style="border-top: 1px solid #eee; background-color: white;">
                                                        <div class="d-flex align-items-start gap-3">
                                                            <a href="javascript:void(0);" class="showDetails text-btn fs-13">Term & conditions</a>
                                                            <a href="javascript:void(0);" class="d-none hideDetails">Hide
                                                                Details</a>

                                                        </div>
                                                        <div class="icon-container d-flex ml-4 gap-3">
                                                            <i class="fa fa-share-alt share-btn"></i>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer mt-4 details-section d-none" id="details-section-2"
                                                        style="position: relative;">
                                                        
                                                        <ul class="list-unstyled bullet-list">
                                                            <li class="d-flex align-items-center mb-3">
                                                                <span class="bullet-line me-2"></span>
                                                                {{ strip_tags($item->coupon_desc) }}
                                                            </li>
                                                        </ul>
                                                        <button class="btn-close  top-0 end-0 m-2"
                                                            aria-label="Close" data-target="details-section-2"></button>
                                                    </div>
                                                </div>
                                            @empty
                                            @endforelse
                                        @endisset
                                        @if (count($availableCoupons) == 0)
                                            <div class="text-center mb-5" id="no-address">
                                                <img class="mt-2" src="{{ asset('assets-frontend/img/coupon.png') }}"
                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                    style="width:60px;height:60px">
                                                </img>
                                                <h5 class="mt-2">No Coupon Found</h5>
                                                <p class="text-muted mb-0">We couldn't find any coupons at the moment.
                                                    Stay
                                                    tuned!</p>
                                            </div>
                                        @endif
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Coupons Tab -->
                    <div class=" {{ count($availableCoupons) == 0 && count($upcomingCoupons) > 0 ? 'd-block' : 'd-none' }}"
                        id="upcoming_Coupons_tab">
                        <div class="tab-pane" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h3>Upcoming Coupons</h3>
                                    <div class="conatiner mt-4">
                                        <div class="card-container">
                                            @isset($upcomingCoupons)
                                                @forelse ($upcomingCoupons as $item)
                                                    @php
                                                        // dd($item);
                                                    @endphp
                                                    <div class="card mb-3">
                                                        <div class="card-body d-flex flex-column flex-lg-row">
                                                            <!-- Content of the first card -->
                                                            <div class="d-flex align-items-center justify-content-center me-lg-3 mt-1 mb-lg-0"
                                                                style="border: 2px dashed var(--mainColor); border-radius: 10px; padding: 10px; min-width: 80px; height: 90px">
                                                                <div class="text-center">
                                                                    @php
                                                                        if ($item->coupon_off_type == 'Percentage') {
                                                                            $sign = '%';
                                                                        } elseif ($item->coupon_off_type == 'Amount') {
                                                                            $sign = '₹';
                                                                        }
                                                                    @endphp
                                                                    <h4 class="m-0">
                                                                        {{ $sign }}{{ $item->coupon_off_value }}</h4>
                                                                    <p class="m-0">OFF</p>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex flex-column flex-grow-1">
                                                                <div
                                                                    class="row flex-column flex-lg-row justify-content-between align-items-start align-items-lg-start">
                                                                    <div class="col-lg-9 col-md-9 mt-1 mb-lg-0">
                                                                        <h5 class="card-title" style="text-align: start;">
                                                                            {{ $item->coupon_title }}</h5>
                                                                        @php
                                                                            $desc = strip_tags($item->coupon_desc);
                                                                            $desc = substr($desc, 0, 220);
                                                                        @endphp
                                                                        <p class="card-text mt-1">{{ $desc }}</p>
                                                                    </div>
                                                                    <div
                                                                        class="col-lg-3 col-md-3 d-flex flex-column align-items-end p-0">
                                                                        <div class="d-flex align-items-center mb-2 text-start">
                                                                            <span class="text-warning fw-bold me-2">
                                                                                Upcoming</span>
                                                                            
                                                                        </div>
                                                                        <div class="d-flex flex-column align-items-center">
                                                                            <button class="coming_soon btn default-btn mb-2"
                                                                                style="min-height: 40px; max-width: 170px;"
                                                                                type="button">
                                                                                GET THE DEAL
                                                                            </button>
                                                                            <input type="hidden" name="date"
                                                                                class="validity_date"
                                                                                value="{{ $item->coupon_publish_date }}">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card-footer d-flex justify-content-between align-items-start"
                                                            style="border-top: 1px solid #eee; background-color: white;">
                                                            <div class="d-flex align-items-start gap-3">
                                                                <a href="javascript:void(0);" class="showDetails text-btn fs-13">Term & conditions</a>
                                                                <a href="javascript:void(0);" class="d-none hideDetails">Hide
                                                                    Details</a>

                                                            </div>
                                                            <div class="icon-container d-flex ml-4 gap-3">
                                                                <i class="fa fa-share-alt share-btn"></i>
                                                            </div>
                                                        </div>
                                                        <div class="card-footer mt-4 details-section d-none"
                                                            id="details-section-2" style="position: relative;">
                                                            <button class="btn-close position-absolute top-0 end-0 m-2"
                                                                aria-label="Close" data-target="details-section-2"></button>
                                                            <ul class="list-unstyled bullet-list">
                                                                <li class="d-flex align-items-center mb-3">
                                                                    <span class="bullet-line me-2"></span>
                                                                    {{ strip_tags($item->coupon_desc) }}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @empty
                                                @endforelse
                                                {{-- <div class="text-center">
                                                <a href="#" id="view-more-btn" class="btn btn-primary">VIEW
                                                    MORE</a>
                                            </div> --}}
                                            @endisset
                                            @if (count($upcomingCoupons) == 0)
                                                <div class="text-center mb-5" id="no-address">
                                                    <img class="mt-2"
                                                        src="{{ asset('assets-frontend/img/coupon.png') }}"
                                                        trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                        style="width:60px;height:60px">
                                                    </img>
                                                    <h5 class="mt-2">No Coupon Found</h5>
                                                    <p class="text-muted mb-0">We couldn't find any coupons at the moment.
                                                        Stay
                                                        tuned!</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Expired Coupons Tab -->
                    <div class=" d-none" id="expired_Coupons_tab">
                        <div class="tab-pane" role="tabpanel" aria-labelledby="expired-tab">
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h3>Expired Coupons</h3>
                                    <div class="conatiner mt-4">
                                        <div class="card-container">
                                            @isset($expiredCoupons)
                                                @forelse ($expiredCoupons as $item)
                                                    <div class="card mb-3">
                                                        <div class="card-body d-flex flex-column flex-lg-row">
                                                            <!-- Content of the first card -->
                                                            <div class="d-flex align-items-center justify-content-center me-lg-3 mt-1 mb-lg-0"
                                                                style="border: 2px dashed var(--mainColor); border-radius: 10px; padding: 10px; min-width: 80px; height: 80px">
                                                                <div class="text-center">
                                                                    @php
                                                                        if ($item->coupon_off_type == 'Percentage') {
                                                                            $sign = '%';
                                                                        } elseif ($item->coupon_off_type == 'Amount') {
                                                                            $sign = '₹';
                                                                        }
                                                                    @endphp
                                                                    <h4 class="m-0">
                                                                        {{ $sign }}{{ $item->coupon_off_value }}</h4>
                                                                    <p class="m-0">OFF</p>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex flex-column flex-grow-1">
                                                                <div
                                                                    class="row flex-column flex-lg-row justify-content-between align-items-start align-items-lg-start">
                                                                    <div class="col-lg-9 col-md-9 mt-1 mb-lg-0">
                                                                        <h5 class="card-title" style="text-align: start;">
                                                                            {{ $item->coupon_title }}</h5>
                                                                        @php
                                                                            $desc = strip_tags($item->coupon_desc);
                                                                            $desc = substr($desc, 0, 220);
                                                                        @endphp
                                                                        <p class="card-text mt-1">{{ $desc }}</p>
                                                                    </div>
                                                                    <div
                                                                        class="col-lg-3 col-md-3 d-flex flex-column align-items-end">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="text-danger fw-bold me-2">Expired</span>
                                                                            
                                                                        </div>
                                                                        <div class="d-flex flex-column align-items-center">

                                                                            <div class="align-items-center border border-main-color rounded p-1 w-100 coupon-section1"
                                                                                id="coupon-section1"
                                                                                style="border-style: dashed; min-height: 40px; max-width: 150px;">
                                                                                <del><span id="couponCode"
                                                                                        class="me-1 fw-bold"
                                                                                        style="font-size: 1.2rem;">{{ $item->coupon_code }}</span></del>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card-footer d-flex justify-content-between align-items-start"
                                                            style="border-top: 1px solid #eee; background-color: white;">
                                                            <div class="d-flex align-items-start gap-3">
                                                                <a href="javascript:void(0);" class="showDetails text-btn fs-13">Term & conditions</a>
                                                                <a href="javascript:void(0);" class="d-none hideDetails">Hide
                                                                    Details</a>

                                                            </div>
                                                            <div class="icon-container d-flex ml-4 gap-3">
                                                                <i class="fa fa-share-alt share-btn"></i>
                                                            </div>
                                                        </div>
                                                        <div class="card-footer mt-4 details-section d-none"
                                                            id="details-section-2" style="position: relative;">
                                                            <button class="btn-close position-absolute top-0 end-0 m-2"
                                                                aria-label="Close" data-target="details-section-2"></button>
                                                            <ul class="list-unstyled bullet-list">
                                                                <li class="d-flex align-items-center mb-3">
                                                                    <span class="bullet-line me-2"></span>
                                                                    {{ strip_tags($item->coupon_desc) }}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @empty
                                                @endforelse
                                                {{-- <div class="text-center">
                                                <a href="#" class="btn btn-primary">VIEW MORE</a>
                                            </div> --}}
                                            @endisset
                                            @if (count($expiredCoupons) == 0)
                                                <div class="text-center mb-5" id="no-address">
                                                    <img class="mt-2"
                                                        src="{{ asset('assets-frontend/img/coupon.png') }}"
                                                        trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                        style="width:60px;height:60px">
                                                    </img>
                                                    <h5 class="mt-2">No Coupon Found</h5>
                                                    <p class="text-muted mb-0">We couldn't find any coupons at the moment.
                                                        Stay
                                                        tuned!</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Additional available coupons here -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('script')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.coming_soon').on('click', function(e) {
                    var getUDate = $(this).parent().find('.validity_date').val();
                    // console.log(getUDate);
                    e.preventDefault();
                    // swal("Comming Soon", "Cooking Something good for you!")
                    swal({
                        title: "Comming Soon",
                        text: "Availiable on " + getUDate,
                        icon: "{{ asset('assets-frontend/img/timer.svg') }}",
                        // button: "OK"
                    })
                });
            });
        </script>
        <script>
            // $(document).ready(function() {
            //     $('.code-btn').on('click', function(e) {
            //         e.preventDefault();
            //         console.log(this);
            //         $(this).find('.left-side-content').css({
            //             'width': '90px'
            //         });
            //         $(this).find('.right-side-content').attr('id', 'couponCode');
            //         $(this).find('.couponCode').off('click').on('click', function() {
            //             copyToClipboard();
            //         });

            //     })
            // });
            function copyToClipboard(text) {
                const tempInput = document.createElement('input');
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                alert('Coupon code copied: ' + text);
            }

            $(document).ready(function() {
                $('.code-btn').on('click', function(e) {
                    e.preventDefault();

                    const rightSideContent = $(this).find('.right-side-content');
                    rightSideContent.attr('id', 'couponCode');

                    $(this).find('.left-side-content').css({
                        'width': '90px'
                    });

                    rightSideContent.off('click').on('click', function() {
                        const couponText = $(this).text();
                        copyToClipboard(couponText);
                    });
                });
            });
        </script>
        <script>
            $('.showDetails').on('click', function(e) {
                console.log('Show details clicked');
                let detailsSection = $(this).closest('.card').find('.details-section');

                detailsSection.removeClass('d-none').addClass('d-flex');
                $(this).addClass('d-none');
                $(this).siblings('.hideDetails').removeClass('d-none').addClass('d-block');
            });

            $('.hideDetails').on('click', function(e) {
                console.log('Hide details clicked');
                let detailsSection = $(this).closest('.card').find('.details-section');

                detailsSection.removeClass('d-flex').addClass('d-none');
                $(this).addClass('d-none').removeClass('d-block');
                $(this).siblings('.showDetails').removeClass('d-none');
            });





            $('#upcoming-tab').on('click', function(e) {
                console.log("vgvgvv")
                $('#upcoming_Coupons_tab').removeClass('d-none');
                $('#upcoming_Coupons_tab').addClass('d-block');
                $('#available_Coupons').removeClass('d-block');
                $('#available_Coupons').addClass('d-none');
                $('#expired_Coupons_tab').removeClass('d-block');
                $('#expired_Coupons_tab').addClass('d-none');
            })
            $('#expired-tab').on('click', function(e) {
                console.log("expired ")
                $('#expired_Coupons_tab').removeClass('d-none');
                $('#expired_Coupons_tab').addClass('d-block');
                $('#available_Coupons').removeClass('d-block');
                $('#available_Coupons').addClass('d-none');
                $('#upcoming_Coupons_tab').removeClass('d-block');
                $('#upcoming_Coupons_tab').addClass('d-none');
            })
            $('#available-tab').on('click', function(e) {
                // console.log("availiable tab")
                $('#expired_Coupons_tab').removeClass('d-block');
                $('#expired_Coupons_tab').addClass('d-none');
                $('#upcoming_Coupons_tab').removeClass('d-block');
                $('#upcoming_Coupons_tab').addClass('d-none');
                $('#available_Coupons').removeClass('d-none');
                $('#available_Coupons').addClass('d-block');
            })

            $('.btn-close').on('click', function(e) {
                console.log('Close button clicked');
                let detailsSection = $(this).closest('.details-section');
                detailsSection.removeClass('d-flex').addClass('d-none');
                let card = $(this).closest('.card');
                card.find('.hideDetails').addClass('d-none').removeClass('d-block');
                card.find('.showDetails').removeClass('d-none');
            });


            function copyToClipboard() {
                const couponCode = document.getElementById('couponCode').textContent;
                // console.log("coppied");
                navigator.clipboard.writeText(couponCode).then(function() {
                    // alert('Coupon code copied: ' + couponCode);
                    new Notify({
                        status: 'success',
                        title: 'Coppied',
                        text: 'Coupon Coppied Successfully!',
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
                }, function(err) {
                    alert('Failed to copy text: ' + err);
                });
            }


            // function toggleOfferSection(button) {
            //     // Hide the "GET DEAL" button
            //     console.log("btn clicked")
            //     document.getElementById('coupon-section1')
            //     button.style.display = 'none';

            //     // Show the "OFFER" button
            //     const offerButton = button.nextElementSibling;
            //     offerButton.style.display = 'block';
            // }


            // $('#coupon-section1a').on('click', function(e) {
            //     console.log("btn clicked");
            //     $('#coupon-section1').removeClass('d-none');
            //     $('#coupon-section1a').addClass('d-none');
            //     $('#coupon-section1').addClass('d-flex');
            // });


            $('.coupon-section1a').on('click', function(e) {
                console.log("btn clicked");
                console.log(this);
                $(this).addClass('d-none');
                $(this).parent().find('#coupon-section1').removeClass('d-none');
            });


            function toggleDetails(event) {
                const targetId = event.target.getAttribute('data-target');
                const detailsSection = document.getElementById(targetId);
                const isVisible = detailsSection.style.display === 'block';

                detailsSection.style.display = isVisible ? 'none' : 'block';
                event.target.textContent = isVisible ? 'Show Details' : 'Hide Details';
            }


            // Close comment section using the close button
            document.querySelectorAll('.close-comment').forEach(btn => {
                btn.addEventListener('click', function() {
                    const target = document.getElementById(this.getAttribute('data-target'));
                    target.style.display = 'none';
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                // Show/Hide Details Section
                $('.toggle-details-btn').on('click', function() {
                    const card = $(this).closest('.card');
                    const detailsSection = card.find('.details-section');

                    // Toggle the visibility of the details section
                    if (detailsSection.hasClass('d-none')) {
                        detailsSection.removeClass('d-none').addClass('d-flex');
                        $(this).text('Hide Details');
                    } else {
                        detailsSection.removeClass('d-flex').addClass('d-none');
                        $(this).text('Show Details');
                    }
                });

                // Show/Hide Comments Section
                $('.toggle-comments-btn').on('click', function() {
                    const card = $(this).closest('.card');
                    const commentsSection = card.find('.comments-section');

                    // Toggle the visibility of the comments section
                    if (commentsSection.hasClass('d-none')) {
                        commentsSection.removeClass('d-none').addClass('d-flex');
                    } else {
                        commentsSection.removeClass('d-flex').addClass('d-none');
                    }
                });

                // Close Details Section
                $('.close-details').on('click', function() {
                    const detailsSection = $(this).closest('.details-section');
                    const card = $(this).closest('.card');
                    const toggleDetailsBtn = card.find('.toggle-details-btn');

                    // Hide the details section and update the button text
                    detailsSection.removeClass('d-flex').addClass('d-none');
                    toggleDetailsBtn.text('Show Details');
                });

                // Close Comments Section
                $('.close-comments').on('click', function() {
                    const commentsSection = $(this).closest('.comments-section');

                    // Hide the comments section
                    commentsSection.removeClass('d-flex').addClass('d-none');
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                // Show the modal when "GET THE DEAL" button is clicked
                $('#get-deal-btn').on('click', function() {
                    $('#dealModal').modal('show');
                });
            });
        </script>
    @endsection
