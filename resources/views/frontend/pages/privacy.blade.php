@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative;  background-image: url('{{ asset('assets-frontend/img/header_banner_2.png') }}');
    background-repeat: repeat-x;
    background-position: center center;
    background-size: contain;
     min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center py-4"
            style="position: relative; z-index: 2;">
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">Privacy Policy</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We're here to help and answer any
                questions you might have</p>
        </div>
    </section>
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
    </div> --}}
    {{-- <div class="page-title-area" data-background="{{ asset('assets-frontend/img/header_banner_2.png') }}">
        <div class="container">
            <div class="page-title-content">
                <h2>Privacy Policy</h2>
                <ul>
                    <li><a href="{{ route('Index') }}">Home</a></li>
                    <li class="active">Privacy Policy</li>
                </ul>
            </div>
        </div>
    </div> --}}
    <div class="entry-content mt-5 mb-5" data-aos="fade-up" data-aos-duration="2000">
        <div class="container-fluid">
            <div class="privacy-content row">
                <div class="col-lg-4">
                    <div class="left-image-sticky">
                        <img src="{{ asset('img/privacy.png') }}" alt=""
                            style="width: 80%;">
                    </div>
                </div>
                <div class="col-lg-8">

                    <h5 class="mt-2">Policy Last Updated: 25th June 2025.</h5>
                    <p>At <strong class="text-muted">GodsOwnChild.com</strong>, we are committed to respecting your privacy
                        and protecting your personal
                        information. We understand the sensitivity of the data you share with us—especially when it involves
                        your child and family—and we handle all information with the utmost care, responsibility, and
                        transparency.</p>
                    <p>This Privacy Policy outlines how we collect, use, store, and protect your information when you
                        interact with our website, purchase our products, book services, or engage with our community.</p>

                    <h5 class="mt-2">1. Information We Collect</h5>
                    <p>We collect different types of information depending on how you use our platform:</p>

                    <p class="mb-2 "><strong class="text-muted">a. Personal Information</strong></p>
                    <ul>
                        <li>• Name, email address, phone number, billing/shipping address</li>
                        <li>• Child-related information (only when voluntarily provided for service personalization)</li>
                        <li>• Payment details (processed securely via third-party payment gateways)</li>
                    </ul>
                    <p class="mb-2  mt-3"><strong class="text-muted">b. Account & Usage Information</strong></p>
                    <ul>
                        <li>• Login credentials and preferences</li>
                        <li>• Purchase history, service bookings, return requests</li>
                        <li>• Browsing behavior, pages visited, time spent, and referral sources</li>
                    </ul>
                    <p class="mb-2  mt-3"><strong class="text-muted">c. Communications</strong></p>
                    <ul>
                        <li>• Emails, chat support queries, or feedback submitted via forms or surveys</li>
                        <li>• Responses to campaigns, contests, or community engagement activities</li>
                    </ul>
                    <h5 class="mt-2">2. How We Use Your Information</h5>
                    <p>Your data is used strictly for purposes that improve your experience and help us serve you better.
                        These include:</p>
                    <ul>
                        <li>• Processing orders, returns, and service bookings</li>
                        <li>• Providing personalized product or service recommendations</li>
                        <li>• Sending transactional updates, confirmations, or important service-related notifications</li>
                        <li>• Offering customer support and resolving disputes</li>
                        <li>• Improving our platform, content, and community services through analytics</li>
                        <li>• Informing you about new features, special offers, or events (only with your consent)</li>
                    </ul>
                    <h5 class="mt-2">3. Data Sharing & Disclosure</h5>
                    <p>We do not sell or rent your personal data to third parties. We only share information in the
                        following circumstances:</p>
                    <ul>
                        <li>• With trusted third-party partners (e.g., payment processors, logistics partners) solely to
                            fulfill services</li>
                        <li>• With service providers (e.g., therapists, consultants) only if you book a session and consent
                            to share relevant details</li>
                        <li>• When required by law, legal process, or regulatory authorities</li>
                    </ul>
                    <h5 class="mt-2">3. Data Sharing & Disclosure</h5>
                    <p>We use cookies and similar technologies to enhance your browsing experience. These help us:</p>
                    <ul>
                        <li>• Remember your preferences</li>
                        <li>• Understand how our website is used</li>
                        <li>• Provide relevant content and offers</li>

                    </ul>
                    <p>You can choose to disable cookies through your browser settings, though this may affect certain
                        functionalities on the site.</p>
                    <h5 class="mt-2">5. Data Security</h5>
                    <p>We take strong measures to protect your data against unauthorized access, misuse, or alteration.
                        These include:</p>
                    <ul>
                        <li>• SSL encryption on transactions and sensitive pages</li>
                        <li>• Secure servers and firewalls</li>
                        <li>• Limited access to personal data, granted only to authorized personnel under strict
                            confidentiality</li>
                    </ul>
                    <p>However, while we implement robust security protocols, no system is entirely immune to
                        vulnerabilities. We encourage you to use strong passwords and avoid sharing login credentials.
                    </p>
                    <h5 class="mt-2">6. Your Rights & Choices</h5>
                    <p>You have full control over your information and can:</p>
                    <ul>
                        <li>• View and update your profile anytime from your Customer Panel</li>
                        <li>• Request deletion of your account and personal data by contacting us</li>
                        <li>• Opt-out of promotional emails via the unsubscribe link provided in each email</li>
                        <li>• Reach out for a summary of the data we store about you</li>
                    </ul>
                    <h5 class="mt-2">7. Children’s Privacy</h5>
                    <p>We understand the importance of protecting children’s privacy. While parents may share relevant
                        information to access services, <strong class="text-muted">our platform is not designed for
                            independent use by children
                            under
                            13 years of age</strong>. All data shared about a child must be with <strong
                            class="text-muted">informed parental
                            or guardian consent.</strong>
                    </p>
                    <h5 class="mt-2">8. Policy Updates</h5>
                    <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal
                        requirements. We will notify users through email or a notice on our website whenever significant
                        updates are made.
                    </p>
                    <h5 class="mt-2">9. Contact Us</h5>
                    <p>For questions, feedback, or data-related requests, please write to:</p>
                    <ul>
                        <li><strong class="text-muted">Email:</strong> privacy@godsownchild.com</li>
                        <li><strong class="text-muted">Phone/WhatsApp: </strong>0000000000</li>
                    </ul>
                    <p>At <strong class="text-muted">GodsOwnChild.com</strong>, we believe privacy is not just a legal
                        requirement—it’s a fundamental right. Thank you for trusting us to be a part of your journey.</p>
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
