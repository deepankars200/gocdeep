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
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">Report Infringement</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We're here to help and answer any
                questions you might have</p>
        </div>
    </section>
    <div class="entry-content mt-5 mb-5" data-aos="fade-up" data-aos-duration="2000">
        <div class="container-fluid">
            <div class="privacy-content row">
                <div class="col-lg-4">
                    <div class="left-image-sticky">
                        <img src="{{ asset('img/report_infringement.png') }}" alt=""
                            style="width: 80%;">
                    </div>
                </div>
                <div class="col-lg-8">

                    <h4>Report Infringement</h4>
                    <p>At <a class="text-main-color" href="/">GodsOwnChild.com</a>, we are deeply committed to fostering an inclusive and
                        respectful digital space
                        for the autism community. Our platform hosts a wide array of original, curated, and user-submitted
                        content, including educational materials, blogs, infographics, downloadable resources, and
                        motivational stories.</p>
                    <p><strong class="text-muted">Given the nature of our content—</strong> which may include publicly shared materials,
                        third-party references,
                        and user-generated contributions—there may be instances where content inadvertently infringes upon
                        copyright or intellectual property rights.</p>
                    <p>

                        We take such concerns seriously. If you believe that any material published on our website violates
                        your
                        rights, we request you to notify us immediately, so we may investigate and take appropriate
                        corrective
                        action.
                    </p>
                    <h4>What Constitutes Infringement?</h4>
                    <p class="mb-2">You may report a potential infringement if:</p>
                    <ul class="mb-2">
                        <li>• Your copyrighted work (text, image, video, graphic, downloadable file, etc.) has been used
                            without permission or proper attribution.</li>
                        <li>• Your trademarked brand name, logo, or proprietary identity is being misused.</li>
                        <li>• Content has been copied, adapted, or shared without your authorization or a valid license.
                        </li>
                        <li>• You are the authorized agent or rights-holder and believe your intellectual property has been
                            compromised.</li>
                    </ul>

                    <h4>How to Submit a Copyright or IP Violation Notice</h4>
                    <p>Please send a detailed email to: <a class="text-main-color"
                            href="">copyrights@godsownchild.com</a> </p>
                    <p class="mb-2">Include the following mandatory information in your complaint:</p>
                    <ol>
                        <li><strong class="text-muted">Your Full Name and Organization </strong>(if applicable)</li>
                        <li><strong class="text-muted">Email Address and Contact Number</strong></li>
                        <li><strong class="text-muted">Detailed Description of the Infringed Work </strong><br>e.g., title, format (image,
                            article, etc.), publication link if applicable</li>
                        <li><strong class="text-muted">Exact URL</strong> or <strong class="text-muted"> Location</strong> of the infringing content on <a
                                class="text-main-color" href="">GodsOwnChild.com</a> </li>
                        <li><strong class="text-muted">Proof of Ownership </strong><br>(This can include registration certificates, published
                            links, or official statements)</li>

                    </ol>
                    <h4>Our Review and Response Process</h4>
                    <p class="mb-2">Once we receive a valid infringement notice:</p>
                    <ul>
                        <li>• We will acknowledge your email within 3 business days</li>
                        <li>• Conduct a preliminary internal review</li>
                        <li>• If the claim appears valid, we may remove or temporarily disable the content</li>
                        <li>• We may reach out to the content contributor (if applicable) to share the claim and offer a
                            chance to respond</li>
                        <li>• Based on the outcome, a final decision will be made, which may include content removal,
                            crediting the original creator, or reinstating the content if a counterclaim is valid</li>
                    </ul>
                    <p>We aim to complete the review process within <strong class="text-muted">7 business days</strong> of receiving all
                        necessary information.</p>
                    <h4>Important Notes</h4>
                    <ul>
                        <li>•	Filing a false or misleading infringement report is a serious offense under applicable laws.</li>
                        <li>•	If you are unsure whether the material violates your rights, we suggest consulting a expert before submitting a complaint.</li>

                        <li>•	We reserve the right to request additional verification or documentation where necessary.</li>
                        <li>•	Submissions unrelated to IP rights (e.g., content dislike, factual disputes, general concerns) should be sent through our <a class="text-main-color" href="/contact">Contact Us</a>  page instead.</li>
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
