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
                <h2>Payment</h2>
                <ul>
                    <li><a href="{{ route('Index') }}">Home</a></li>
                    <li class="active">Payment</li>
                </ul>
            </div>
        </div>
    </div> --}}
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background-image: url('{{ asset('assets-frontend/img/header_banner_2.png') }}');
    background-repeat: repeat-x;
    background-position: center center;
    background-size: contain;
     min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center py-4"
            style="position: relative; z-index: 2;">
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">Payment</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We strive to make your payment
                experience smooth, secure, and flexible—whether you're purchasing from within India or overseas.</p>
        </div>
    </section>
    <div class="entry-content mt-5 mb-5" data-aos="fade-up" data-aos-duration="2000">
        <div class="container-fluid">
            <div class="privacy-content row">
                <div class="col-lg-4">
                    <div class="left-image-sticky">
                        <img src="{{ asset('assets-frontend/img/bill.png') }}" alt="" style="width: 80%;">
                    </div>
                </div>
                <div class="col-lg-8">

                    <h5 class="mb-3">For Indian Customers</h5>
                    <p class="mb-1">We’ve integrated Razorpay, one of India’s most trusted payment gateways, to offer a seamless checkout
                        process. You can pay using:</p>
                    <ul>
                        <li>• <strong class="text-muted">Credit/Debit Cards</strong> (Visa, Mastercard, Rupay, etc.)</li>
                        <li>• <strong class="text-muted">UPI </strong>(Google Pay, PhonePe, BHIM, etc.)</li>
                        <li>• <strong class="text-muted">Net Banking</strong> (All major banks)</li>
                        <li>• <strong class="text-muted">Wallets</strong> (Paytm, Freecharge, Mobikwik, etc.)</li>
                        <li>• <strong class="text-muted">EMI options</strong> (On eligible cards)</li>
                        <li>• <strong class="text-muted">Razorpay Pay Later</strong></li>
                    </ul>
                    <h5 class="my-3">For International Customers</h5>
                    <p class="mb-1">We accept payments in international currencies through Razorpay’s global payment support. You can pay
                        via:</p>
                    <ul>
                        <li>• <strong class="text-muted">International Credit/Debit Cards</strong> (Visa, Mastercard,
                            American Express)</li>
                        <li>• <strong class="text-muted">Paypal</strong> (Coming Soon)</li>
                        <li>• <strong class="text-muted">Stripe and Other Gateways</strong> (To be added in future)</li>
                    </ul>
                    <p class="mb-1">International orders will automatically convert your currency to INR using real-time exchange rates.
                        Please note that additional conversion or transaction fees may be charged by your bank or card
                        provider.</p>

                    <h5 class="my-3">Payment Security</h5>
                    <p class="mb-1">Your security is our top priority. All transactions on our platform are encrypted and PCI-DSS
                        compliant, ensuring end-to-end protection of your financial data.</p>
                    <ul>
                        <li>• We <strong class="text-muted">do not store</strong> your card details.</li>
                        <li>• Payments are processed via <strong class="text-muted">secure SSL encryption.</strong></li>
                        <li>• <strong class="text-muted">Razorpay</strong> is <strong class="text-muted">certified</strong>
                            by the Payment Card Industry Data
                            Security Standard <strong class="text-muted">(PCI DSS)</strong>.</li>
                    </ul>
                    <h5 class="my-3">Refunds & Failed Transactions</h5>
                    <ul>
                        <li>
                            • If your payment fails but the amount is debited, it is usually <strong
                                class="text-muted">refunded automatically</strong> within 5–7 business days.
                        </li>
                        <li>• For eligible orders, refunds will be processed as per our <a class="text-main-color"
                                href=""> Refund Policy</a>.</li>
                        <li>• If you face any issues, write to us at support@godsownchild.com with your order and
                            transaction details.</li>
                    </ul>

                    <h5 class="my-3">Need Help?</h5>
                    <p class="mb-1">Have a question about payments or facing an issue during checkout? Our support team is here to help.
                    </p>
                    <ul>
                        <li>📧<strong class="text-muted"> Email:</strong> support@godsownchild.com</li>
                        <li>📞 <strong class="text-muted">Call/WhatsApp:</strong> +91-0000000000 (Mon–Sat, 10 AM–6 PM IST)
                        </li>
                    </ul>
                    <p class="mb-1"><strong class="text-muted">At GodsOwnChild.com, your trust means everything to us. Shop securely, pay
                            effortlessly.</strong></p>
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
