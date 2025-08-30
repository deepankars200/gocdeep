@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="relative ptp-10">
        <div
            class="position-absolute zIndex-1 inset-0 mx-auto max-w-7xl -skew-y-2 transform rounded-md bg-primary-300 lg:max-h-96 mt-38">
        </div>
        <div class="relative z-10">
            <div class="container mx-auto d-flex flex-col px-8 2xl:px-0">
                <div class="flip-selection mx-auto d-flex flex-col text-center">
                    <h1 class=" font-basier text-4xl font-semibold leading-tight text-neutral-800 md:text-5.5xl text-white">
                        Let’s Do Work That Matters.
                    </h1>
                    <div
                        style="width: 80px; height: 2px; background: #ffffff;  margin: 0 auto; margin-top: 0px; margin-bottom: 15px; position: relative;">
                    </div>
                    <p class="max-w-3xl text-neutral-800 text-white"><strong>
                            We are a purpose-led, impact-driven team, united by a bold mission — to transform the landscape
                            of
                            autism care and neurodiversity inclusion.</strong> Here, you won’t just build products or
                        solutions; you’ll
                        help shape a better future for countless families and children. Whether you're a problem-solver,
                        creator, or community builder — if you believe in doing meaningful work that creates real change,
                        you’ll feel right at home here. We value thinkers who do, doers who dream, and contributors who
                        care.

                    </p>
                </div>
            </div>
        </div>
        <div class=" career-image-container container-fluid mt-5 mb-5">
            <div class="row  w-100 justify-content-between">
                <div class="col-lg-2 ps-0">

                    <div class="image-career">
                        <img src="{{ asset('assets/blog_image/banner2.jpg') }}" alt="" class="c-image rounded">
                        <span class="border_btm"></span>
                    </div>
                </div>
                <div class="col-lg-2">

                    <div class="image-career">
                        <img src="{{ asset('assets/blog_image/banner2.jpg') }}" alt="" class="c-image rounded">
                        <span class="border_btm"></span>
                    </div>
                </div>
                <div class="col-lg-2">

                    <div class="image-career">
                        <img src="{{ asset('assets/blog_image/banner3.jpg') }}" alt="" class="c-image rounded">
                        <span class="border_btm"></span>
                    </div>
                </div>
                <div class="col-lg-2">

                    <div class="image-career">
                        <img src="{{ asset('assets/blog_image/banner4.jpg') }}" alt="" class="c-image rounded">
                        <span class="border_btm"></span>
                    </div>
                </div>
                <div class="col-lg-2">

                    <div class="image-career">
                        <img src="{{ asset('assets/blog_image/banner5.jpg') }}" alt="" class="c-image rounded">
                        <span class="border_btm"></span>
                    </div>
                </div>
                <div class="col-lg-2 pe-0">

                    <div class="image-career">
                        <img src="{{ asset('assets/blog_image/banner5.jpg') }}" alt="" class="c-image rounded">
                        <span class="border_btm"></span>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <section class="our-values mb-5">
        <div class="our-values-content container py-5">
            <div class="section-header2 text-white mb-4">

                <h2 class="text-white">


                    Together, We Build Better

                </h2>
            </div>
            <div class="mx-auto max-w-7xl">
                <div class="grid gap-x-11 gap-y-10 lg:grid-cols-3" style="column-gap: 2.1rem">
                    <div class="col">
                        <div class="d-flex align-items-start gap-4"><img alt="Icon" loading="lazy" width="32"
                                height="32" decoding="async" data-nimg="1" style="color:transparent"
                                src="{{ asset('assets-frontend/img/customer-first.svg') }}">
                            <div>
                                <h3 class="mb-3 font-inter font-bold text-white">Purpose in Every Role</h3>
                                <div class="rich_content font-inter text-sm font-light leading-relaxed text-neutral-200">
                                    <p>All we do here, contributes to a greater mission: supporting neurodiverse children and their families with compassion, innovation, and action.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-4"><img alt="Icon" loading="lazy" width="32"
                                height="32" decoding="async" data-nimg="1" style="color:transparent"
                                src="{{ asset('assets-frontend/img/distributed.svg') }}">
                            <div>
                                <h3 class="mb-3 font-inter font-bold text-white">Built on Empathy</h3>
                                <div class="rich_content font-inter text-sm font-light leading-relaxed text-neutral-200">
                                    <p>Lived experiences is at our core, hence, empathy isn’t just a value here — it's our foundation. We understand deeply because we’ve been there.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-4"><img alt="Icon" loading="lazy" width="32"
                                height="32" decoding="async" data-nimg="1" style="color:transparent"
                                src="{{ asset('assets-frontend/img/empathy.svg') }}">
                            <div>
                                <h3 class="mb-3 font-inter font-bold text-white">Innovation That Matters</h3>
                                <div class="rich_content font-inter text-sm font-light leading-relaxed text-neutral-200">
                                    <p>We are building solutions for real challenges for real people. Creativity is always celebrated, when it helps someone special thrive.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-4"><img alt="Icon" loading="lazy" width="32"
                                height="32" decoding="async" data-nimg="1" style="color:transparent"
                                src="{{ asset('assets-frontend/img/diversity.svg') }}">
                            <div>
                                <h3 class="mb-3 font-inter font-bold text-white">Growth Without Limits</h3>
                                <div class="rich_content font-inter text-sm font-light leading-relaxed text-neutral-200">
                                    <p>With mentorship, flexibility, and continuous learning, you’ll evolve personally and professionally — at your pace, in your direction.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-4"><img alt="Icon" loading="lazy" width="32"
                                height="32" decoding="async" data-nimg="1" style="color:transparent"
                                src="{{ asset('assets-frontend/img/trust.svg') }}">
                            <div>
                                <h3 class="mb-3 font-inter font-bold text-white">Your Voice Counts</h3>
                                <div class="rich_content font-inter text-sm font-light leading-relaxed text-neutral-200">
                                    <p>We believe in open doors and open minds. Whether you're an intern or a lead, your perspective is always heard and valued.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-4"><img alt="Icon" loading="lazy" width="32"
                                height="32" decoding="async" data-nimg="1" style="color:transparent"
                                src="{{ asset('assets-frontend/img/trust.svg') }}">
                            <div>
                                <h3 class="mb-3 font-inter font-bold text-white">Flexible by Design</h3>
                                <div class="rich_content font-inter text-sm font-light leading-relaxed text-neutral-200">
                                    <p>Remote work, flexible hours, and empathy-led policies help you balance purpose and personal life without compromise.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="job-openings">
        <div class="container py-4">
            <div class="section-header">
                <h2>
                    Current Openings
                </h2>
            </div>
            <hr>
            <div class="jobs  pt-3 w-100">
                <div class="d-flex justify-content-between align-items-end gap-3 ">

                    <div class="left-jobs-section">
                        <h4 class="mb-1">Social Media Executive</h4>
                        <p class="mb-1 fs-13 w-500">Bhubaneswar ( In-office )</p>
                        <p class="mb-1 fs-13 w-500">One Life Technology Private Limited</p>
                    </div>
                    <div class="right-jobs-section">
                        <div class="job-details">
                            <div class="default-btn open-job-details">
                                View Details
                            </div>
                        </div>
                    </div>
                </div>
                <div class="view-job-details  ">
                    <h4 class="mt-4">
                        About This Job
                    </h4>
                    <p>
                        We are looking for a creative and driven Social Media Executive to lead our online engagement. In
                        this role, you will manage our presence across Instagram, Facebook, LinkedIn, and YouTube, creating
                        content that resonates with parents, professionals, and advocates in the autism community. Your
                        primary responsibilities will include ideating and scheduling posts, writing compelling captions,
                        managing community interactions, and collaborating with our content and design teams to ensure
                        consistency in voice and branding.
                    </p>
                    <p>You’ll also track performance metrics and optimize content based on engagement insights. We value
                        originality, empathy, and strategic thinking—someone who understands our mission and can translate
                        it into digital storytelling that informs, supports, and inspires.

                    </p>
                    <p class="mb-2"><strong>What you bring:</strong></p>
                    <ul>
                        <li>
                            • 1–2 years of experience in social media management
                        </li>
                        <li>
                            • Familiarity with analytics tools and platform algorithms
                        </li>
                        <li>
                            • A strong sense of community building
                        </li>
                        <li>
                            • Creative mindset with good copywriting skills
                        </li>
                    </ul>
                    <div class="apply-job-highlight py-3 px-2  bg-light-blue mt-4">
                        <p><span class="w-600 ">Intrested ?</span> Send us your resume with the position title in the
                            subject line at <a href="#" class="text-main-color">career@godsownchild.com</a></p>
                    </div>
                </div>
                <hr class="mt-3">
            </div>
            <div class="jobs  pt-3 w-100">
                <div class="d-flex justify-content-between align-items-end gap-3 ">

                    <div class="left-jobs-section">
                        <h4 class="mb-1">Digital Marketing Executive</h4>
                        <p class="mb-1 fs-13 w-500">Bhubaneswar ( In-office )</p>
                        <p class="mb-1 fs-13 w-500">One Life Technology Private Limited</p>
                    </div>
                    <div class="right-jobs-section">
                        <div class="job-details">
                            <div class="default-btn open-job-details">
                                View Details
                            </div>
                        </div>
                    </div>
                </div>
                <div class="view-job-details  ">
                    <h4 class="mt-4">
                        About This Job
                    </h4>
                    <p>
                        We’re seeking a results-oriented Digital Marketing Executive to amplify our reach and optimize every
                        stage of the customer journey. This role involves managing paid campaigns (Google, Meta, etc.), SEO
                        strategies, email marketing, affiliate partnerships, and analyzing digital funnels. You’ll be
                        responsible for generating leads for both product sales and service bookings, while also improving
                        our overall online visibility.
                    </p>
                    <p>You’ll work closely with content creators, designers, and the product team to run targeted and
                        data-backed marketing efforts that are mission-aligned. This role is ideal for someone who blends
                        analytical thinking with creativity and believes in purpose-driven performance marketing.

                    </p>
                    <p class="mb-2"><strong>What you bring:</strong></p>
                    <ul>
                        <li>
                            • 2+ years of experience in digital marketing
                        </li>
                        <li>
                            • Hands-on knowledge of Google Ads, Meta Ads, SEO tools, and email automation platforms
                        </li>

                        <li>
                            • A/B testing, ROI optimization, and lead conversion knowledge
                        </li>

                        <li>
                            • Strong reporting and analytical skills
                        </li>
                    </ul>
                    <div class="apply-job-highlight py-3 px-2  bg-light-blue mt-4">
                        <p><span class="w-600 ">Intrested ?</span> Send us your resume with the position title in the
                            subject line at <a href="#" class="text-main-color">career@godsownchild.com</a></p>
                    </div>
                </div>
                <hr class="mt-3">
            </div>
            <div class="jobs  pt-3 w-100">
                <div class="d-flex justify-content-between align-items-end gap-3 ">

                    <div class="left-jobs-section">
                        <h4 class="mb-1">E-Commerce Cataloging Manager</h4>
                        <p class="mb-1 fs-13 w-500">Bhubaneswar ( In-office )</p>
                        <p class="mb-1 fs-13 w-500">One Life Technology Private Limited</p>
                    </div>
                    <div class="right-jobs-section">
                        <div class="job-details">
                            <div class="default-btn open-job-details">
                                View Details
                            </div>
                        </div>
                    </div>
                </div>
                <div class="view-job-details  ">
                    <h4 class="mt-4">
                        About This Job
                    </h4>
                    <p>
                        We’re looking for a detail-oriented E-Commerce Cataloging Manager to oversee product onboarding and
                        content quality across our platform. You will manage product uploads, ensure accuracy in
                        specifications, descriptions, pricing, images and category updates across our internal portal as
                        well as marketplaces (like Amazon, Flipkart).
                    </p>
                    <p>Your role will be critical in maintaining consistency and excellence in the customer
                        experience—especially when it comes to special needs products, where clarity and precision matter.
                        You will collaborate with product, design, and operations teams to ensure our catalog is always
                        up-to-date, SEO-optimized, and user-friendly.

                    </p>
                    <p class="mb-2"><strong>
                            What you bring:</strong></p>
                    <ul>
                        <li>
                            • 2+ years in cataloging/e-commerce operations
                        </li>
                        <li>
                            • Experience with Shopify, WooCommerce, or similar CMS platforms
                        </li>
                        <li>
                            • Familiarity with Excel, bulk uploads, and marketplace dashboards
                        </li>
                        <li>
                            • Eye for detail and a process-driven mindset
                        </li>
                    </ul>
                    <div class="apply-job-highlight py-3 px-2  bg-light-blue mt-4">
                        <p><span class="w-600 ">Intrested ?</span> Send us your resume with the position title in the
                            subject line at <a href="#" class="text-main-color">career@godsownchild.com</a></p>
                    </div>
                </div>
                <hr class="mt-3">
            </div>
            <div class="jobs  pt-3 w-100">
                <div class="d-flex justify-content-between align-items-end gap-3 ">

                    <div class="left-jobs-section">
                        <h4 class="mb-1">Tele Customer Care</h4>
                        <p class="mb-1 fs-13 w-500">Bhubaneswar ( In-office )</p>
                        <p class="mb-1 fs-13 w-500">One Life Technology Private Limited</p>
                    </div>
                    <div class="right-jobs-section">
                        <div class="job-details">
                            <div class="default-btn open-job-details">
                                View Details
                            </div>
                        </div>
                    </div>
                </div>
                <div class="view-job-details  ">
                    <h4 class="mt-4">
                        About This Job
                    </h4>
                    <p>
                        We are hiring empathetic and efficient Tele Customer Care executives to support our growing base of
                        parents, caregivers, and professionals. You will be the first point of contact, resolving queries
                        related to products, services, bookings, and deliveries with compassion and clarity.
                    </p>
                    <p>The ideal candidate must be fluent in Hindi and English, have a calm tone, and be patient while
                        handling emotionally sensitive or first-time parents. You’ll also record and escalate unresolved
                        issues, follow up diligently, and maintain daily reports.

                    </p>
                    <p>
                        This role is about more than just handling calls—it’s about making every parent feel heard,
                        supported, and valued.
                    </p>
                    <p class="mb-2"><strong>
                            What you bring:</strong></p>
                    <ul>
                        <li>
                            • 1–3 years of tele-customer service experience
                        </li>
                        <li>
                            • Fluency in Hindi and English (other regional languages are a plus)
                        </li>
                        <li>
                            • Strong listening, problem-solving, and CRM skills
                        </li>
                        <li>
                            • Ability to stay composed and empathetic in every interaction
                        </li>
                    </ul>
                    <div class="apply-job-highlight py-3 px-2  bg-light-blue mt-4">
                        <p><span class="w-600 ">Intrested ?</span> Send us your resume with the position title in the
                            subject line at <a href="#" class="text-main-color">career@godsownchild.com</a></p>
                    </div>
                </div>
                <hr class="mt-3">
            </div>
            <div class="jobs  pt-3 w-100">
                <div class="d-flex justify-content-between align-items-end gap-3 ">

                    <div class="left-jobs-section">
                        <h4 class="mb-1">Graphic Designer</h4>
                        <p class="mb-1 fs-13 w-500">Bhubaneswar ( In-office )</p>
                        <p class="mb-1 fs-13 w-500">One Life Technology Private Limited</p>
                    </div>
                    <div class="right-jobs-section">
                        <div class="job-details">
                            <div class="default-btn open-job-details">
                                View Details
                            </div>
                        </div>
                    </div>
                </div>
                <div class="view-job-details  ">
                    <h4 class="mt-4">
                        About This Job
                    </h4>
                    <p>
                        We’re looking for a visual storyteller with a keen eye for aesthetics, especially in child-centric
                        and emotionally sensitive content. As our Graphic Designer, you’ll work across brand assets, digital
                        creatives, infographics, educational tools, and social media content.
                    </p>
                    <p>Your designs will simplify complex ideas, inspire action, and reflect the soul of our mission. You
                        should be comfortable working on Canva or Adobe Suite and must understand accessibility principles
                        in design—especially when designing for neurodiverse children and parents.

                    </p>
                    <p>
                        You’ll collaborate with content creators, marketers, and product teams to create designs that are
                        not just beautiful but also meaningful.
                    </p>
                     <p class="mb-2"><strong>
                            What you bring:</strong></p>
                    <ul>
                        <li>
                            • 1–3 years of tele-customer service experience
                        </li>
                        <li>
                            •	Proficiency in Canva, Adobe Illustrator, Photoshop
                        </li>
                        <li>
                            •	Portfolio that shows variety and originality
                        </li>
                        <li>
                            •	Strong typography, layout, and visual storytelling skills
                        </li>
                    </ul>
                    <div class="apply-job-highlight py-3 px-2  bg-light-blue mt-4">
                        <p><span class="w-600 ">Intrested ?</span> Send us your resume with the position title in the
                            subject line at <a href="#" class="text-main-color">career@godsownchild.com</a></p>
                    </div>
                </div>
                <hr class="mt-3">
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.open-job-details').on('click', function() {
                const $button = $(this);
                const $jobBox = $button.closest('.jobs');
                const $detailsSection = $jobBox.find('.view-job-details');

                // Slide toggle the details section
                $detailsSection.slideToggle(1000, function() {
                    // Change text based on visibility
                    if ($detailsSection.is(':visible')) {
                        $button.text('Hide Details');
                    } else {
                        $button.text('View Details');
                    }
                });
            });
        });
    </script>
@endsection
