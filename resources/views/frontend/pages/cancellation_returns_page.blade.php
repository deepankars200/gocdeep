@extends('frontend.layout.master_layout2')
@section('main-content')
    {{-- <div class="search-overlay">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="search-overlay-layer"></div>
                <div class="search-overlay-layer"></div>
                <div class="search-overlay-layer"></div>

                <div class="search-overlay-close">
                    <span class="search-overlay-close-line"></span>
                    <span class="search-overlay-close-line"></span>
                </div>

                <div class="search-overlay-form">
                    <form>
                        <input type="text" class="input-search" placeholder="Search here...">
                        <button type="submit"><i class='bx bx-search'></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="page-title-area" data-background="{{ asset('assets-frontend/img/header_banner_2.png') }}">
        <div class="container">
            <div class="page-title-content">
                <h2>Cancellation & Return</h2>
                <ul>
                    <li><a href="{{ route('Index') }}">Home</a></li>
                    <li class="active">Cancellation & Return</li>
                </ul>
            </div>
        </div>
    </div> --}}
    <section class="container-fluid ps-0 pe-0"
        style="position: relative;background-image: url('{{ asset('assets-frontend/img/header_banner_2.png') }}');
    background-repeat: repeat-x;
    background-position: center center;
    background-size: contain;
     min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center py-4"
            style="position: relative; z-index: 2;">
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">Cancellation & Return</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We're here to help and answer any
                questions you might have</p>
        </div>
    </section>
    <div class="entry-content mt-5 mb-5" data-aos="fade-up" data-aos-duration="2000">
        <div class="container-fluid">
            <div class="privacy-content row">
                <div class="col-lg-4">
                    <div class="left-image-sticky">
                        <img src="{{ asset('assets-frontend/img/cancellation-return.png') }}" alt=""
                            style="width: 80%;">
                    </div>
                </div>
                <div class="col-lg-8">

                    <h5 class="my-3">Cancellation & Returns </h5>
                    <p>We strive to ensure that every interaction you have with our platform—whether you're purchasing a
                        product or booking a service—is smooth, transparent, and satisfactory. However, we understand that
                        there may be instances where cancellations or returns are necessary. This page outlines our policies
                        to help guide you through such scenarios with ease.</p>

                    <h5 class="my-3">Product Returns</h5>
                    <p>We accept returns on most products within 7 days of delivery, provided certain conditions are met:
                    </p>


                    <h5 class="my-3">Eligibility for Returns:</h5>
                    <ul>
                        <li>• Products must be unused, unwashed, and returned in their original packaging with all tags,
                            accessories, and user manuals intact.</li>
                        <li>• Returns are accepted only if initiated within 7 days of receiving the order.</li>
                        <li>• You can request a return by visiting your <strong class="text-muted">Customer Panel > Order History</strong> and selecting the
                            relevant order. Please provide a brief reason for the return when submitting your request.</li>
                        <li>• Once approved, you’ll receive detailed instructions, including how and where to send the
                            product back.</li>
                    </ul>

                    <h5 class="my-3">Non-Returnable Items:</h5>
                    <p>Certain products may not be eligible for return due to hygiene reasons, customization, safety
                        concerns, or regulatory guidelines. These items will be clearly marked as <strong class="text-muted">“Non-Returnable”</strong> on the
                        product detail page before purchase.</p>

                    <h5 class="my-3">Product Cancellations</h5>
                    <p class="mb-1"><strong class="text-muted">Before Dispatch:</strong></p>
                    <p>If your order has not yet been dispatched from our warehouse, you can cancel it anytime from your
                        <strong class="text-muted">Customer Panel</strong> under <strong class="text-muted">Order History</strong> . The amount will be fully
                        refunded to your chosen refund method.
                    </p>
                    <p class="mb-1"><strong class="text-muted">After Dispatch:</strong></p>
                    <p>Once the order has been shipped, it is no longer eligible for cancellation. However, you may still
                        initiate a return after receiving the item, in accordance with our return policy.
                    </p>
                    <h5 class="my-3">Service Cancellations</h5>
                    <p>Applies to all bookings, including therapy sessions, consultations, assessments, etc.</p>
                    <ul>
                        <li>• Services can be cancelled up to 24 hours before the scheduled time without any penalty.</li>
                        <li>• To cancel, go to your Customer Panel > Service Bookings and choose the relevant booking to
                            initiate cancellation.</li>
                        <li>• Late cancellations (within 24 hours of the service) or no-shows may not be eligible for
                            refunds and may incur cancellation fees, depending on the service provider’s policy.</li>
                        <li>• In case of any emergency or genuine reason, please contact us directly for consideration on a
                            case-by-case basis.</li>
                    </ul>
                    <h5 class="my-3">Refunds</h5>
                    <p>Once your cancellation or return request is approved and processed, your refund will be issued
                        promptly.</p>
                    <p class="mb-2"><strong class="text-muted">Refund Options:</strong></p>
                    <p class="mb-2">You can choose between:</p>
                    <ul>
                        <li>1. <strong class="text-muted">Original Mode of Payment</strong> – Refunds will be processed to your bank account,
                            credit card, or wallet used at the time of payment. (Standard processing time: 5–7 business
                            days)</li>
                        <li>2. <strong class="text-muted">GoC Wallet Credit</strong> – Options to receive your refund in your <strong class="text-muted">GoC Wallet</strong>, which
                            can be used to purchase any product or service on our platform at any time in the future,
                            without any expiry limit. This is often the <strong class="text-muted">fastest refund option</strong>.</li>
                    </ul>
                    <h5 class="my-3">Need Help?</h5>
                    <p>Our support team is always here to help you through any stage of the return or cancellation process.</p>
                    <ul>
                        <li>•	<strong class="text-muted">Email:</strong> support@godsownchild.com</li>
                        <li>•	<strong class="text-muted">Phone/WhatsApp:</strong> 0000000000</li>
                        <li>•	<strong class="text-muted">Support Hours:</strong> 10 AM – 6:30 PM, Monday to Saturday</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.page-title-area').each(function() {
                const bgUrl = $(this).data('background');
                if (bgUrl) {
                    $(this).css('background-image', `url('${bgUrl}')`);
                }
            });
        });
    </script>
@endsection
