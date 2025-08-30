@extends('frontend.layout.master_layout2')
@section('main-content')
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
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">Disclaimer</h1>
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
                        <img src="{{ asset('img/disclaimer.png') }}" alt=""
                            style="width: 80%;">
                    </div>
                </div>
                <div class="col-lg-8">

                    <h5 class="">Last Updated: 26th June 2025</h5>
                    <p>Welcome to <strong class="text-muted">GodsOwnChild.com</strong> (“Website”, “We”, “Us”, “Our”). This platform, along
                        with associated web
                        apps, portals etc, is created and operated by <strong class="text-muted">One Life Technology Private Limited</strong>,
                        as a social
                        impact initiative committed to supporting individuals and families navigating the autism spectrum.
                        Before using any part of our website, please read the following disclaimer carefully. By accessing
                        or using any section of our website, you agree to be bound by the terms stated below.</p>


                    <h5 class="mt-2">1. Not a Substitute for Professional Medical Advice</h5>
                    <p>The content presented across GodsOwnChild.com—including but not limited to articles, infographics,
                        life-stage guidance, listicles, masterclasses, community posts, and any form of information—is
                        intended <strong class="text-muted">solely for educational, awareness, and informational purposes</strong>.</p>

                    <p class="mb-2 ">This website <strong class="text-muted">does not offer medical, diagnostic, therapeutic, or psychological
                            advice</strong>.
                        All users are strongly encouraged to consult qualified healthcare professionals or registered
                        specialists before making any decisions regarding diagnosis, treatment, or therapy for autism or any
                        related health condition. <strong class="text-muted">No content on this platform should be considered a replacement for
                            professional medical consultation</strong>.</p>

                    <h5 class="mt-2">2. Product and Service Disclaimers</h5>
                    <p class="mb-1">We offer a wide range of <strong class="text-muted">products and services</strong> for the autism community, including:
                    </p>
                    <ul>
                        <li>• In-house designed and manufactured therapeutic aids and special needs products (e.g.,
                            anti-anxiety solutions, sensory integration tools, compression products, learning aids).</li>
                        <li>• Aggregated third-party products and services from verified professionals and businesses.</li>
                        <li>• Expert consultations, therapy support, and parent-focused lifecycle solutions.</li>

                    </ul>
                    <h5 class="mt-2">2.1 In-House Products</h5>
                    <p>All in-house products are developed with rigorous research, user feedback, and expert consultations.
                        However, effectiveness may vary depending on individual needs, use cases, and personal health
                        conditions. These products are <strong class="text-muted">not certified medical devices unless otherwise
                            mentioned</strong>, and users
                        should consult a therapist or physician before use.</p>

                    <h5 class="mt-2">2.2 Third-Party Products & Services</h5>
                    <p>Our platform also aggregates and facilitates the purchase or booking of third-party products and
                        services. While we conduct a due diligence process to list only trustworthy partners,<strong class="text-muted"> we do
                            not take
                            responsibility or liability for the quality, accuracy, safety, legality, or suitability</strong>
                        of any
                        third-party offerings. Users are advised to perform their own verification and consult their
                        caregivers or medical professionals before purchasing or using any such services.</p>

                    <h5 class="mt-2">3. Lifecycle Management Tools</h5>
                    <p>Our lifecycle management solutions aim to assist parents and caregivers in managing autism-related
                        routines, milestones, and interventions effectively. These include digital tools, trackers,
                        goal-setting features, and reminders. These tools are <strong class="text-muted">meant to support caregiving, not
                            replace
                            clinical assessments or medical tracking platforms</strong>.</p>

                    <p>Any data or analytics generated by these tools should be treated as <strong class="text-muted">supportive
                            insights</strong> and not as
                        conclusive medical or behavioral evaluations. GodsOwnChild will not be liable for any decisions made
                        based on such data without appropriate clinical validation.
                    </p>
                    <h5 class="mt-2">4. Knowledge & Community Content</h5>
                    <p class="mb-1">Our <strong class="text-muted">Knowledge Hub, Infographics, Shots, Listicles, Stories, and Community Forums</strong>
                        feature content
                        submitted by internal teams, professionals, caregivers, and external contributors. While we aim to
                        maintain high editorial standards and factual accuracy:</p>
                    <ul>
                        <li>• We do not guarantee the completeness, relevance, or accuracy of the information.</li>
                        <li>• Articles and posts may reflect personal opinions and not that of GodsOwnChild.</li>
                        <li>• Community contributions are user-generated and we do not endorse, verify, or take
                            responsibility for the claims made in such content.</li>
                    </ul>
                    <p>All users should interpret such information critically and <strong class="text-muted">verify through trusted
                            professionals</strong>.</p>
                    <h5 class="mt-2">5. No Guarantee of Outcomes</h5>
                    <p>Autism is a spectrum, and every individual is unique. The outcomes of any product, tool, therapy, or
                        service promoted or listed on this platform <strong class="text-muted">cannot be guaranteed</strong>. Results will vary
                        based on factors
                        including individual needs, environmental conditions, co-occurring conditions, and the consistency
                        of usage.
                    </p>
                    <p>GodsOwnChild <strong class="text-muted">does not make any warranties, express or implied</strong>, about the suitability
                        or performance of any solution offered through our platform.</p>
                    <h5 class="mt-2">6. Limitation of Liability</h5>
                    <p class="mb-1">To the fullest extent permitted by applicable law, GodsOwnChild, its founders, employees, affiliates,
                        and partners <strong class="text-muted">shall not be liable</strong> for any direct, indirect, incidental,
                        consequential, or punitive
                        damages arising from:
                    </p>
                    <ul>
                        <li>• The use or misuse of any product or service listed on the site.</li>
                        <li>• The reliance on any content or advice provided through our knowledge platforms.</li>
                        <li>
                            • Any interaction, transaction, or dispute with third-party providers.
                        </li>
                    </ul>
                    <p>Users are solely responsible for the choices and outcomes that arise from engaging with the content
                        or services listed on this platform.</p>
                    <h5 class="mt-2">7. Global Accessibility</h5>
                    <p>GodsOwnChild serves a global audience, and some offerings may be subject to regional limitations or
                        regulatory differences. It is the user's responsibility to ensure that the use of any product or
                        service on this platform complies with their local laws, health regulations, and professional
                        guidelines.</p>
                    <h5 class="mt-2">8. External Links</h5>
                    <p>Our platform may include links to external websites or resources. These are provided solely for
                        convenience and informational purposes. GodsOwnChild does not endorse or assume any responsibility
                        for the content, accuracy, or policies of any external sites.</p>
                    <h5 class="mt-2">9. Changes to the Disclaimer</h5>
                    <p>We may update this Disclaimer from time to time to reflect changes in our offerings or legal
                        requirements. Continued use of the platform after such updates constitutes your agreement to the
                        revised terms.</p>
                    <h5 class="mt-2">Contact Us</h5>
                    <p class="mb-1">For questions, clarifications, or concerns related to this disclaimer, please contact:</p>
                    <p class=""><strong class="text-muted"><a class="text-main-color" href="">support@godsownchild.com</a></strong></p>
                    <hr class=" my-3" style="padding-top: 2px">
                    <p><strong class="text-muted">By continuing to use GodsOwnChild.com, you acknowledge that you have read, understood, and agreed to the above disclaimer in full.</strong></p>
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
