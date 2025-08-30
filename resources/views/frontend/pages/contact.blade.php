@extends('frontend.layout.master_layout2')
@section('main-content')
<!-- Modern Hero Banner Section -->
<section class="hero-banner" style="position: relative; background: #0066cc; min-height: 35vh; overflow: hidden;">
    <!-- Animated Background Elements -->
    <div class="hero-bg-elements">
        <div class="floating-circle circle-1"></div>
        <div class="floating-circle circle-2"></div>
        <div class="floating-circle circle-3"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="fw-bold text-white mb-3" style="font-size: 30px;">Let's Start a Conversation</h1>
                    <p class="text-white-50 mb-4">We're here to support you every step of the way. Reach out to our dedicated team for personalized assistance and expert guidance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Email Card -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-4 mx-auto" style="width: 70px; height: 70px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-envelope fa-2x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3" style="font-weight: 600;">Email Us</h3>
                        <p class="mb-0"><a href="mailto:support@godsownchild.com" class="text-decoration-none text-dark">support@godsownchild.com</a></p>
                    </div>
                </div>
            </div>

            <!-- Phone Card -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1200">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-4 mx-auto" style="width: 70px; height: 70px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-phone fa-2x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3" style="font-weight: 600;">Call Us</h3>
                        <p class="mb-0"><a href="tel:8220041504" class="text-decoration-none text-dark">+91 8220041504</a></p>
                    </div>
                </div>
            </div>

            <!-- Social Media Card -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1400">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-4 mx-auto" style="width: 70px; height: 70px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-share-alt fa-2x text-primary"></i>
                        </div>
                        <h3 class="h5 mb-3" style="font-weight: 600;">Follow Us</h3>
                        <div class="social-links">
                            <a href="https://www.facebook.com/Godsownchildin" class="text-decoration-none mx-2" target="_blank">
                                <i class="fa fa-facebook fa-lg text-primary"></i>
                            </a>
                            <a href="https://twitter.com/godsownchildin" class="text-decoration-none mx-2" target="_blank">
                                <i class="fa fa-twitter fa-lg text-info"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/godsownchildindia/" class="text-decoration-none mx-2" target="_blank">
                                <i class="fa fa-linkedin fa-lg text-primary"></i>
                            </a>
                            <a href="https://www.instagram.com/godsownchildin/" class="text-decoration-none mx-2" target="_blank">
                                <i class="fa fa-instagram fa-lg text-danger"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form and Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h3 mb-4" style="font-weight: 600;">Send Us a Message</h2>
                        <form class="contact__form" action="{{ route('contact_form') }}" method="POST" id="contactForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="fullName" name="fullName" placeholder="Your Name" required>
                                        <label for="fullName">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="InputEmail" name="InputEmail" placeholder="Your Email" required>
                                        <label for="InputEmail">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="InputPhone" name="InputPhone" placeholder="Your Phone" required onkeypress="return isNumberKey(event)">
                                        <label for="InputPhone">Your Phone</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="msg_subject" name="msg_subject" placeholder="Subject" required>
                                        <label for="msg_subject">Subject</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="comments" name="message" placeholder="Your Message" style="height: 150px" required></textarea>
                                        <label for="comments">Your Message</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="button" class="btn btn-primary px-4 py-2" id="formSubmit">
                                        <i class="fa fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Image -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="contact-image-wrapper h-100 position-relative">
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Contact Us" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;">
                        <div class="contact-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                             style="background: rgba(0, 102, 204, 0.8);">
                            <div class="text-center text-white">
                                <div class="display-4 mb-3">
                                    <i class="fa fa-handshake-o"></i>
                                </div>
                                <h3 class="h4 fw-bold">Ready to Connect?</h3>
                                <p class="mb-0">We're just a message away!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Office Locations Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold mb-3">Our Office Locations</h2>
            <p class="lead text-muted">Visit us at any of our convenient locations across the country</p>
        </div>
        
        <div class="row g-4">
            <!-- Office 1 - Head Office -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                <div class="office-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="office-header d-flex align-items-center mb-3">
                            <div class="office-icon me-3" style="width: 60px; height: 60px; background: #0066cc; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-building text-white fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="h5 mb-1 fw-bold">Head Office</h4>
                                <span class="badge bg-primary">Primary Location</span>
                            </div>
                        </div>
                        <div class="office-details">
                            <div class="mb-3">
                                <i class="fa fa-map-marker text-primary me-2"></i>
                                <span>1124 Sai Complex, 3rd Lane, ITER College Road, Bhubaneswar - 751030, Odisha</span>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-phone text-success me-2"></i>
                                <a href="tel:8220041504" class="text-decoration-none">+91 8220041504</a>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-envelope text-info me-2"></i>
                                <a href="mailto:headoffice@godsownchild.com" class="text-decoration-none">headoffice@godsownchild.com</a>
                            </div>
                            <div class="office-hours">
                                <i class="fa fa-clock-o text-warning me-2"></i>
                                <span class="small text-muted">Mon - Fri: 9:00 AM - 6:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office 2 - Mumbai Branch -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000">
                <div class="office-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="office-header d-flex align-items-center mb-3">
                            <div class="office-icon me-3" style="width: 60px; height: 60px; background: #0066cc; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-building-o text-white fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="h5 mb-1 fw-bold">Mumbai Branch</h4>
                                <span class="badge bg-secondary">Regional Office</span>
                            </div>
                        </div>
                        <div class="office-details">
                            <div class="mb-3">
                                <i class="fa fa-map-marker text-primary me-2"></i>
                                <span>2nd Floor, Business Hub, Andheri East, Mumbai - 400069, Maharashtra</span>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-phone text-success me-2"></i>
                                <a href="tel:9876543210" class="text-decoration-none">+91 9876543210</a>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-envelope text-info me-2"></i>
                                <a href="mailto:mumbai@godsownchild.com" class="text-decoration-none">mumbai@godsownchild.com</a>
                            </div>
                            <div class="office-hours">
                                <i class="fa fa-clock-o text-warning me-2"></i>
                                <span class="small text-muted">Mon - Fri: 9:30 AM - 6:30 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office 3 - Delhi Support Center -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1200">
                <div class="office-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="office-header d-flex align-items-center mb-3">
                            <div class="office-icon me-3" style="width: 60px; height: 60px; background: #0066cc; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-support text-white fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="h5 mb-1 fw-bold">Delhi Support Center</h4>
                                <span class="badge bg-success">Support Hub</span>
                            </div>
                        </div>
                        <div class="office-details">
                            <div class="mb-3">
                                <i class="fa fa-map-marker text-primary me-2"></i>
                                <span>Block A, Sector 15, Noida - 201301, Uttar Pradesh</span>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-phone text-success me-2"></i>
                                <a href="tel:9123456789" class="text-decoration-none">+91 9123456789</a>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-envelope text-info me-2"></i>
                                <a href="mailto:delhi@godsownchild.com" class="text-decoration-none">delhi@godsownchild.com</a>
                            </div>
                            <div class="office-hours">
                                <i class="fa fa-clock-o text-warning me-2"></i>
                                <span class="small text-muted">Mon - Sat: 9:00 AM - 7:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office 4 - Bangalore Tech Hub -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1400">
                <div class="office-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="office-header d-flex align-items-center mb-3">
                            <div class="office-icon me-3" style="width: 60px; height: 60px; background: #0066cc; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-laptop text-white fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="h5 mb-1 fw-bold">Bangalore Tech Hub</h4>
                                <span class="badge bg-info">Technology Center</span>
                            </div>
                        </div>
                        <div class="office-details">
                            <div class="mb-3">
                                <i class="fa fa-map-marker text-primary me-2"></i>
                                <span>Tech Park, Electronic City, Bangalore - 560100, Karnataka</span>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-phone text-success me-2"></i>
                                <a href="tel:9234567890" class="text-decoration-none">+91 9234567890</a>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-envelope text-info me-2"></i>
                                <a href="mailto:bangalore@godsownchild.com" class="text-decoration-none">bangalore@godsownchild.com</a>
                            </div>
                            <div class="office-hours">
                                <i class="fa fa-clock-o text-warning me-2"></i>
                                <span class="small text-muted">Mon - Fri: 8:30 AM - 5:30 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office 5 - Kolkata Regional -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1600">
                <div class="office-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="office-header d-flex align-items-center mb-3">
                            <div class="office-icon me-3" style="width: 60px; height: 60px; background: #0066cc; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-home text-white fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="h5 mb-1 fw-bold">Kolkata Regional</h4>
                                <span class="badge bg-warning text-dark">Eastern Hub</span>
                            </div>
                        </div>
                        <div class="office-details">
                            <div class="mb-3">
                                <i class="fa fa-map-marker text-primary me-2"></i>
                                <span>Park Street, Central Kolkata, Kolkata - 700016, West Bengal</span>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-phone text-success me-2"></i>
                                <a href="tel:9345678901" class="text-decoration-none">+91 9345678901</a>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-envelope text-info me-2"></i>
                                <a href="mailto:kolkata@godsownchild.com" class="text-decoration-none">kolkata@godsownchild.com</a>
                            </div>
                            <div class="office-hours">
                                <i class="fa fa-clock-o text-warning me-2"></i>
                                <span class="small text-muted">Mon - Fri: 10:00 AM - 6:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office 6 - Chennai Outreach -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1800">
                <div class="office-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="office-header d-flex align-items-center mb-3">
                            <div class="office-icon me-3" style="width: 60px; height: 60px; background: #0066cc; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-users text-white fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="h5 mb-1 fw-bold">Chennai Outreach</h4>
                                <span class="badge bg-danger">Community Center</span>
                            </div>
                        </div>
                        <div class="office-details">
                            <div class="mb-3">
                                <i class="fa fa-map-marker text-primary me-2"></i>
                                <span>T. Nagar, Chennai - 600017, Tamil Nadu</span>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-phone text-success me-2"></i>
                                <a href="tel:9456789012" class="text-decoration-none">+91 9456789012</a>
                            </div>
                            <div class="mb-3">
                                <i class="fa fa-envelope text-info me-2"></i>
                                <a href="mailto:chennai@godsownchild.com" class="text-decoration-none">chennai@godsownchild.com</a>
                            </div>
                            <div class="office-hours">
                                <i class="fa fa-clock-o text-warning me-2"></i>
                                <span class="small text-muted">Mon - Sat: 9:00 AM - 6:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero Banner Styles */
.hero-banner {
    position: relative;
    display: flex;
    align-items: center;
}

.hero-bg-elements {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.floating-circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    animation: float 6s ease-in-out infinite;
}

.circle-1 {
    width: 120px;
    height: 120px;
    background: white;
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.circle-2 {
    width: 80px;
    height: 80px;
    background: white;
    top: 60%;
    right: 15%;
    animation-delay: 2s;
}

.circle-3 {
    width: 60px;
    height: 60px;
    background: white;
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.wave-separator {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100px;
}

.wave-separator svg {
    width: 100%;
    height: 100%;
}



/* Contact Cards */
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

/* Office Cards */
.office-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 16px !important;
}

.office-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}

.office-header {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 1rem;
}

.office-details {
    padding-top: 1rem;
}

.office-details > div {
    display: flex;
    align-items: flex-start;
    line-height: 1.6;
}

.office-details i {
    margin-top: 2px;
    flex-shrink: 0;
}

/* Contact Image */
.contact-image-wrapper {
    min-height: 400px;
    border-radius: 16px !important;
    overflow: hidden;
}

.contact-overlay {
    background: rgba(0, 102, 204, 0.8) !important;
    backdrop-filter: blur(1px);
}

/* Form Styles */
.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label {
    color: #0066cc;
}
.form-control:focus {
    border-color: #0066cc;
    box-shadow: 0 0 0 0.25rem rgba(0,102,204,0.25);
}
.btn-primary {
    background-color: #0066cc;
    border-color: #0066cc;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background-color: #0052a3;
    border-color: #0052a3;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,102,204,0.3);
}

/* Social Links */
.social-links a {
    transition: transform 0.3s ease;
}
.social-links a:hover {
    transform: translateY(-3px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-banner {
        min-height: 30vh !important;
    }
    
    .office-header {
        flex-direction: column;
        text-align: center;
    }
    
    .office-icon {
        margin-bottom: 1rem !important;
        margin-right: 0 !important;
    }
    
    .contact-image-wrapper {
        min-height: 300px;
    }
}
</style>

@endsection

@section('script')
<script>
    // Existing JavaScript code...
    $(document).ready(function() {
        // Add smooth scrolling to all links
        $("a").on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();
                var hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top
                }, 800, function(){
                    window.location.hash = hash;
                });
            }
        });

        // Form validation and submission code...
        $('#formSubmit').click(function(e) {
            e.preventDefault();
            if ($('#fullName').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Full Name To Continue',
                    pos: 'bottom-center'
                });
                $('#fullName').focus();
            } else if ($('#InputEmail').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Email To Continue',
                    pos: 'bottom-center'
                });
                $('#InputEmail').focus();
            } else if (!isValidEmail($('#InputEmail').val())) {
                Snackbar.show({
                    text: 'Please Enter a Valid Email Address',
                    pos: 'bottom-center'
                });
                $('#InputEmail').focus();
            } else if ($('#InputPhone').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Phone Number To Continue',
                    pos: 'bottom-center'
                });
                $('#InputPhone').focus();
            } else if (!isValidNumber($('#InputPhone').val())) {
                Snackbar.show({
                    text: 'Please Enter a 10 digit mobile Number',
                    pos: 'bottom-center'
                });
                $('#InputPhone').focus();
            } else if ($('#comments').val() == "") {
                Snackbar.show({
                    text: 'Please Enter a Comment Message',
                    pos: 'bottom-center'
                });
                $('#comments').focus();
            } else {
                $('#contactForm').submit();
            }
        });
    });

    // Success/Error notifications
    $(document).ready(function() {
        @if (request()->success == 'added')
            new Notify({
                status: 'success',
                title: 'Form Submitted',
                text: "We'll get back to you soon",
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
        @elseif (request()->success == 'failed')
            new Notify({
                status: 'error',
                title: 'Form Not Submitted',
                text: "Error During Form Submission",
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
