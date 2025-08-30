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
                <h2>Terms And Conditions</h2>
                <ul>
                    <li><a href="{{ route('Index') }}">Home</a></li>
                    <li class="active">Terms And Conditions</li>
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
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">Terms And Conditions</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We're here to help and answer any
                questions you might have</p>
        </div>
    </section>
    <div class="entry-content mt-5 mb-5" data-aos="fade-up" data-aos-duration="2000">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-image-sticky">
                        <img src="{{ asset('img/terms-condition.png') }}" alt=""
                            style="width: 80%;">
                    </div>
                </div>
                <div class="col-lg-8">

                    <h6 class="my-3">Last updated: 26th June 2025</h6>
                    <p>Welcome to <strong class="text-muted"> GodsOwnChild.com</strong>. By accessing or using our website, mobile application,
                        or any of our
                        services, you agree to comply with the following Terms and Conditions. These terms govern the
                        relationship between <strong class="text-muted"> GodsOwnChild.com</strong> (“we,” “us,” or “our”) and you, the
                        user—whether you’re a
                        <strong class="text-muted"> parent/customer, professional, or business partner</strong>.
                    </p>
                    <p>If you do not agree with any part of these terms, you should discontinue use of our platform.</p>
                    <h6 class="my-3">1. User Categories Covered</h6>
                    <p class="mb-2">These terms apply to:</p>
                    <ul>
                        <li>• <strong class="text-muted"> Customers/Parents:</strong> Individuals purchasing products, downloading materials, or
                            booking services
                            for themselves or their child</li>
                        <li>• <strong class="text-muted"> Professionals:</strong> Therapists, consultants, educators, or content contributors
                            using the platform
                            to offer services or contribute resources</li>
                        <li>• <strong class="text-muted"> Businesses:</strong> Organizations listing their services, tools, or therapy-related
                            products via our
                            aggregation model</li>
                    </ul>
                    <h6 class="my-3">2. Account Registration & Use</h6>
                    <ul>
                        <li>• You must be 18 years or older to create an account or use our services.</li>
                        <li>• You agree to provide accurate, complete, and current information during registration.</li>
                        <li>• You are responsible for maintaining the confidentiality of your login credentials.</li>
                        <li>• Any misuse of account access, including impersonation or unauthorized use, may result in
                            suspension or legal action.</li>
                    </ul>

                    
                    <h6 class="my-3">3. Platform Usage Guidelines</h6>
                    <p class="mb-2">By using the platform, you agree:</p>
                    <ul>
                        <li>• To use the website only for lawful purposes and in a manner that doesn’t infringe the rights
                            of others</li>
                        <li>• Not to post or transmit any content that is <strong class="text-muted"> abusive</strong>,
                            <strong class="text-muted"> defamatory</strong>,<strong class="text-muted"> obscene</strong> , <strong class="text-muted"> misleading</strong>, or
                            <strong class="text-muted"> violates any law</strong>
                        </li>
                        <li>• Not to attempt to gain unauthorized access to other accounts, data, or systems connected to
                            GodsOwnChild.com</li>
                        <li>• Not to distribute malware, spam, or engage in phishing or fraudulent behavior</li>
                    </ul>
                    <p>We reserve the right to remove any content or suspend accounts that violate these terms without prior
                        notice.</p>
                    <h6 class="my-3">4. Orders, Bookings & Payments</h6>
                    <ul>
                        <li>• All orders for products and bookings for services are subject to availability and acceptance
                            by GodsOwnChild.com.</li>
                        <li>• Prices, shipping charges, and service fees are subject to change without prior notice.</li>
                        <li>• Once placed, product cancellations are only allowed before dispatch, and services must be
                            cancelled at least 24 hours in advance.</li>
                        <li>• Returns, refunds, and wallet credits are governed by our <a href="" class="text-main-color">Cancellation &
                                Returns Policy</a> .</li>
                    </ul>
                    <h6 class="my-3">5. Content Ownership & Use</h6>
                    <ul>
                        <li>• All content on the platform—including images, videos, infographics, articles, and branding—is
                            the intellectual property of GodsOwnChild.com unless otherwise credited.</li>
                        <li>• You may not copy, reproduce, distribute, or commercially exploit any content without prior
                            written permission.</li>
                        <li>• Professionals and businesses contributing original content retain ownership but grant us a
                            royalty-free, non-exclusive license to use, publish, and promote it on our platform.</li>
                    </ul>
                    <h6 class="my-3">6. Conduct for Professionals & Businesses</h6>
                    <p class="mb-2">If you are using GodsOwnChild.com to offer services or list your business, you must:</p>
                    <ul>
                        <li>• Ensure that all information provided is true, ethical, and professional</li>
                        <li>• Maintain a high standard of service delivery and communicate clearly with clients</li>
                        <li>• Honor bookings and notify clients in advance of any changes</li>
                        <li>• Comply with any relevant regulations or licenses applicable to your field of work</li>

                    </ul>
                    <p>GodsOwnChild.com is a platform, not an employer or guarantor of services. We facilitate discovery and
                        communication but are not liable for direct interactions between users and service providers.
                    </p>
                    <h6 class="my-3">7. Data & Privacy</h6>
                    <p>Your privacy is important to us. By using the platform, you agree to our <a href="" class="text-main-color"> Privacy
                            Policy</a>, which
                        explains how your data is collected, used, and protected.
                        You are responsible for maintaining the confidentiality of any personal or client-related data
                        shared with you through the platform.
                    </p>
                    <h6 class="my-3">8. Third-Party Links & Integrations</h6>
                    <p>Our website may contain links to third-party websites or services. We are not responsible for the
                        content, accuracy, or policies of these external sites. Any interaction with them is at your own
                        risk.
                    </p>
                    <h6 class="my-3">9. Limitation of Liability</h6>
                    <p class="mb-2">While we strive to provide accurate information and reliable services:</p>
                    <ul>
                        <li>• We do not guarantee that the website will be error-free, uninterrupted, or free of security
                            issues.</li>
                        <li>• GodsOwnChild.com will not be held liable for any loss, injury, or damages arising from the use
                            or inability to use our platform, products, or services.</li>
                        <li>• In no event shall our total liability exceed the amount paid by you for a specific product or
                            service.</li>
                    </ul>
                    <h6 class="my-3">10. Termination of Access</h6>
                    <p class="mb-2">We reserve the right to suspend or terminate your access to the platform:</p>
                    <ul>
                        <li>• For violation of these terms</li>
                        <li>• If fraudulent, abusive, or harmful activity is detected</li>
                        <li>• Or if required by law enforcement or regulatory authorities</li>
                    </ul>
                    <h6 class="my-3">11. Modifications to Terms</h6>
                    <p>We may revise these Terms & Conditions at any time. Updates will be posted on this page with the
                        effective date. Continued use of the platform after updates implies acceptance of the revised terms.
                    </p>
                    <h6 class="my-3">12. Governing Law & Jurisdiction</h6>
                    <p>These terms shall be governed by and construed in accordance with the laws of India. Any disputes
                        arising under these terms shall be subject to the jurisdiction of the courts in <strong class="text-muted"> [Insert
                            City, India].</strong>
                    </p>
                    <h6 class="my-3">13. Contact Us</h6>
                    <p class="mb-2">For questions or concerns about these Terms & Conditions, please contact us:</p>
                    <ul>
                        <li><strong class="text-muted"> Email:</strong> support@godsownchild.com</li>
                        <li><strong class="text-muted"> Phone/WhatsApp:</strong> 0000000000</li>
                    </ul>
                    <p><strong class="text-muted"> Your trust is our responsibility. Thank you for being a part of the GodsOwnChild
                            community</strong></p>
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
