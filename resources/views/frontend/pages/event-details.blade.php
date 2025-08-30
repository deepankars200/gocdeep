@extends('frontend.layout.master_layout2')

@section('main-content')
<div class="event-details-page">
    <!-- Event Header Section -->
    <section class="event-header-section py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80') center/cover;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb text-white-50">
                            <li class="breadcrumb-item"><a href="{{ route('Index') }}" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('event_list') }}" class="text-white-50">Events</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Early Intervention Strategies Workshop</li>
                        </ol>
                    </nav>
                    <h1 class="text-white mb-3" style="font-size: 2.5rem; font-weight: 600;">Early Intervention Strategies Workshop</h1>
                    <p class="text-white lead mb-4">Learn evidence-based techniques for early childhood intervention and development support through hands-on activities and expert guidance.</p>
                    
                    <!-- Event Quick Info -->
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <div class="event-quick-info bg-white bg-opacity-20 backdrop-blur rounded px-3 py-2" style="border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fa fa-calendar me-2" style="color: #0066cc;"></i>
                            <span style="color: #0066cc; font-weight: 500;">December 15, 2024</span>
                        </div>
                        <div class="event-quick-info bg-white bg-opacity-20 backdrop-blur rounded px-3 py-2" style="border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fa fa-clock me-2" style="color: #0066cc;"></i>
                            <span style="color: #0066cc; font-weight: 500;">2:00 PM - 5:00 PM</span>
                        </div>
                        <div class="event-quick-info bg-white bg-opacity-20 backdrop-blur rounded px-3 py-2" style="border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fa fa-map-marker me-2" style="color: #0066cc;"></i>
                            <span style="color: #0066cc; font-weight: 500;">In-Person</span>
                        </div>
                        <div class="event-quick-info bg-white bg-opacity-20 backdrop-blur rounded px-3 py-2" style="border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fa fa-users me-2" style="color: #0066cc;"></i>
                            <span style="color: #0066cc; font-weight: 500;">45 Attending</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="event-action-card bg-white rounded-4 p-4 shadow-lg">
                        <div class="event-price mb-3">
                            <span class="h3 text-primary fw-bold">$75</span>
                            <span class="text-muted">per person</span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-success text-white mb-2">Early Bird - Save 25%</span><br>
                            <small class="text-muted">Regular Price: $100</small>
                        </div>
                        <a href="#" class="btn btn-primary btn-lg w-100 mb-2">Register Now</a>
                        <a href="#" class="btn btn-outline-primary w-100">Add to Calendar</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Details Content -->
    <section class="event-content-section py-5">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Event Description -->
                    <div class="event-content-card bg-white rounded-4 shadow-sm p-4 mb-4">
                        <h3 class="h4 mb-4 text-primary">About This Workshop</h3>
                        <div class="event-description">
                            <p class="mb-4">Join us for a comprehensive workshop designed for parents, caregivers, educators, and healthcare professionals who work with children showing early signs of developmental delays or autism spectrum disorders.</p>
                            
                            <p class="mb-4">This hands-on workshop will provide you with practical, evidence-based strategies that can be implemented immediately to support children's communication, social, and behavioral development. Our expert facilitators will guide you through interactive sessions that combine theoretical knowledge with real-world applications.</p>

                            <h5 class="mb-3">What You'll Learn:</h5>
                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Early identification techniques and red flags to watch for</li>
                                <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Communication strategies and visual supports</li>
                                <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Behavioral intervention strategies</li>
                                <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Creating structured learning environments</li>
                                <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Family-centered intervention approaches</li>
                                <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Building collaborative teams with professionals</li>
                            </ul>

                            <div class="alert alert-info">
                                <i class="fa fa-info-circle me-2"></i>
                                <strong>Workshop Materials Included:</strong> All participants will receive a comprehensive resource kit including handouts, activity templates, and access to our online resource library.
                            </div>
                        </div>
                    </div>

                    <!-- Event Schedule -->
                    <div class="event-content-card bg-white rounded-4 shadow-sm p-4 mb-4">
                        <h3 class="h4 mb-4 text-primary">Workshop Schedule</h3>
                        <div class="schedule-timeline">
                            <div class="schedule-item d-flex mb-4">
                                <div class="schedule-time bg-primary text-white rounded px-3 py-2 me-3" style="min-width: 100px; text-align: center;">
                                    <strong>2:00 PM</strong>
                                </div>
                                <div class="schedule-content">
                                    <h6 class="mb-1">Registration & Welcome</h6>
                                    <p class="text-muted mb-0">Check-in, networking, and introduction to the workshop objectives</p>
                                </div>
                            </div>
                            <div class="schedule-item d-flex mb-4">
                                <div class="schedule-time bg-primary text-white rounded px-3 py-2 me-3" style="min-width: 100px; text-align: center;">
                                    <strong>2:30 PM</strong>
                                </div>
                                <div class="schedule-content">
                                    <h6 class="mb-1">Session 1: Early Identification</h6>
                                    <p class="text-muted mb-0">Recognizing early signs and developmental milestones</p>
                                </div>
                            </div>
                            <div class="schedule-item d-flex mb-4">
                                <div class="schedule-time bg-primary text-white rounded px-3 py-2 me-3" style="min-width: 100px; text-align: center;">
                                    <strong>3:30 PM</strong>
                                </div>
                                <div class="schedule-content">
                                    <h6 class="mb-1">Break & Networking</h6>
                                    <p class="text-muted mb-0">Refreshments and peer networking opportunities</p>
                                </div>
                            </div>
                            <div class="schedule-item d-flex mb-4">
                                <div class="schedule-time bg-primary text-white rounded px-3 py-2 me-3" style="min-width: 100px; text-align: center;">
                                    <strong>3:45 PM</strong>
                                </div>
                                <div class="schedule-content">
                                    <h6 class="mb-1">Session 2: Intervention Strategies</h6>
                                    <p class="text-muted mb-0">Hands-on practice with communication and behavioral techniques</p>
                                </div>
                            </div>
                            <div class="schedule-item d-flex mb-0">
                                <div class="schedule-time bg-primary text-white rounded px-3 py-2 me-3" style="min-width: 100px; text-align: center;">
                                    <strong>4:45 PM</strong>
                                </div>
                                <div class="schedule-content">
                                    <h6 class="mb-1">Q&A & Wrap-up</h6>
                                    <p class="text-muted mb-0">Interactive discussion and resource sharing</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Speakers -->
                    <div class="event-content-card bg-white rounded-4 shadow-sm p-4 mb-4">
                        <h3 class="h4 mb-4 text-primary">Featured Speakers</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="speaker-card d-flex">
                                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=100&q=80" 
                                         alt="Dr. Sarah Johnson" class="rounded-circle me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-1">Dr. Sarah Johnson</h6>
                                        <p class="text-muted small mb-1">Pediatric Developmental Specialist</p>
                                        <p class="small mb-0">15+ years experience in early childhood intervention and autism research.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="speaker-card d-flex">
                                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=100&q=80" 
                                         alt="Maria Rodriguez" class="rounded-circle me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-1">Maria Rodriguez, M.S.</h6>
                                        <p class="text-muted small mb-1">Speech-Language Pathologist</p>
                                        <p class="small mb-0">Certified in PECS and other AAC methods for children with communication delays.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Location -->
                    <div class="event-content-card bg-white rounded-4 shadow-sm p-4 mb-4">
                        <h3 class="h4 mb-4 text-primary">Location & Directions</h3>
                        <div class="location-info">
                            <div class="d-flex mb-3">
                                <i class="fa fa-map-marker text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Community Learning Center</h6>
                                    <p class="text-muted mb-0">123 Education Drive, Suite 200<br>Springfield, IL 62701</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <i class="fa fa-car text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Parking</h6>
                                    <p class="text-muted mb-0">Free parking available in the adjacent lot</p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <i class="fa fa-wheelchair text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Accessibility</h6>
                                    <p class="text-muted mb-0">Fully wheelchair accessible with elevator access to all floors</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="#" class="btn btn-outline-primary">Get Directions</a>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Event Summary Card -->
                    <div class="event-sidebar-card bg-white rounded-4 shadow-sm p-4 mb-4">
                        <h5 class="mb-4">Event Summary</h5>
                        <div class="event-meta-list">
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Date:</span>
                                <strong>December 15, 2024</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Time:</span>
                                <strong>2:00 PM - 5:00 PM</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Duration:</span>
                                <strong>3 hours</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Format:</span>
                                <strong>In-Person</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Category:</span>
                                <strong>Workshop</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Language:</span>
                                <strong>English</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-3">
                                <span class="text-muted">Capacity:</span>
                                <strong>50 participants</strong>
                            </div>
                            <div class="meta-item d-flex justify-content-between mb-4">
                                <span class="text-muted">Available Spots:</span>
                                <strong class="text-success">5 remaining</strong>
                            </div>
                        </div>

                        <div class="event-social-share mb-4">
                            <h6 class="mb-3">Share This Event</h6>
                            <div class="social-share-buttons d-flex gap-3 justify-content-center">
                                <a href="#" class="social-icon-link">
                                    <i class="fa fa-facebook" style="font-size: 30px; color: #3b5998;"></i>
                                </a>
                                <a href="#" class="social-icon-link">
                                    <i class="fa fa-instagram" style="font-size: 30px; color: #e4405f;"></i>
                                </a>
                                <a href="#" class="social-icon-link">
                                    <i class="fa fa-whatsapp" style="font-size: 30px; color: #25d366;"></i>
                                </a>
                                <a href="#" class="social-icon-link">
                                    <i class="fa fa-link" style="font-size: 30px; color: #6c757d;"></i>
                                </a>
                            </div>
                        </div>

                        <div class="event-contact-info">
                            <h6 class="mb-3">Questions?</h6>
                            <p class="small text-muted mb-2">Contact our events team for more information:</p>
                            <p class="small mb-1"><i class="fa fa-envelope me-2"></i>events@godsownchild.org</p>
                            <p class="small mb-0"><i class="fa fa-phone me-2"></i>(555) 123-4567</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Events Section -->
    <section class="related-events-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h3 mb-3">Related Events</h2>
                <p class="text-muted">Discover other events that might interest you</p>
            </div>
            
            <div class="row g-4">
                <!-- Related Event 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Webinar" style="height: 200px; object-fit: cover;">
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-webinar">WEBINAR</span>
                            </div>
                            <div class="event-date-badge">
                                <div class="date-day">18</div>
                                <div class="date-month">DEC</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Understanding Autism Spectrum Disorders</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>7:00 PM - 8:30 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>120 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-success">Online</span>
                                </div>
                            </div>
                            <a href="{{ route('event_details') }}" class="btn btn-outline-success btn-sm w-100 mt-auto">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Related Event 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Support Group" style="height: 200px; object-fit: cover;">
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-support">SUPPORT GROUP</span>
                            </div>
                            <div class="event-date-badge">
                                <div class="date-day">24</div>
                                <div class="date-month">DEC</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Parent Support Circle</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>6:00 PM - 7:30 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>25 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-info">In-Person</span>
                                </div>
                            </div>
                            <a href="{{ route('event_details') }}" class="btn btn-outline-info btn-sm w-100 mt-auto">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Related Event 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Training" style="height: 200px; object-fit: cover;">
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-training">TRAINING</span>
                            </div>
                            <div class="event-date-badge">
                                <div class="date-day">28</div>
                                <div class="date-month">DEC</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Life Skills Development Training</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>10:00 AM - 4:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>50 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-primary">In-Person</span>
                                </div>
                            </div>
                            <a href="{{ route('event_details') }}" class="btn btn-outline-primary btn-sm w-100 mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('event_list') }}" class="btn btn-primary">View All Events</a>
            </div>
        </div>
    </section>
</div>

@endsection

<style>
/* Event Details Page Styles */
.event-header-section {
    position: relative;
    backdrop-filter: blur(10px);
}

.event-quick-info {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3) !important;
    background: rgba(255,255,255,0.2) !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.event-quick-info i,
.event-quick-info span {
    color: #0066cc !important;
    text-shadow: 0 1px 3px rgba(255,255,255,0.8);
    font-weight: 500 !important;
}

.event-action-card {
    backdrop-filter: blur(10px);
}

.event-content-card {
    border: 1px solid #e9ecef;
    transition: box-shadow 0.2s ease;
}

.event-content-card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.schedule-timeline {
    position: relative;
}

.schedule-timeline::before {
    content: '';
    position: absolute;
    left: 50px;
    top: 60px;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.schedule-item {
    position: relative;
}

.schedule-time {
    z-index: 2;
    position: relative;
}

.speaker-card img {
    flex-shrink: 0;
}

.event-sidebar-card {
    background: rgba(255,255,255,0.95) !important;
    backdrop-filter: blur(10px);
}

.meta-item {
    border-bottom: 1px solid #f8f9fa;
    padding-bottom: 0.75rem;
}

.meta-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.social-icon-link {
    text-decoration: none;
    border: none;
    background: none;
    padding: 5px;
    transition: transform 0.2s ease;
}

.social-icon-link:hover {
    transform: scale(1.1);
    background: none !important;
    border: none !important;
}

/* Event Pills for Related Events */
.event-pill {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 12px;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.event-pill-webinar {
    background: rgba(25, 135, 84, 0.9);
    color: #fff;
}

.event-pill-support {
    background: rgba(13, 202, 240, 0.9);
    color: #000;
}

.event-pill-training {
    background: rgba(102, 16, 242, 0.9);
    color: #fff;
}

.event-pill-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 3;
}

.event-date-badge {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 8px;
    padding: 8px;
    text-align: center;
    min-width: 50px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(5px);
    z-index: 3;
}

.date-day {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0066cc;
    line-height: 1;
}

.date-month {
    font-size: 0.7rem;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.event-title-text {
    color: #333;
    font-size: 1.1rem;
    line-height: 1.4;
    transition: color 0.2s;
}

.card:hover .event-title-text {
    color: #0066cc;
}

.card {
    transition: box-shadow 0.2s, transform 0.2s;
    border: 1px solid #e9ecef;
    position: relative;
}

.card:hover {
    box-shadow: 0 8px 32px 0 rgba(0,0,0,0.12);
    transform: translateY(-4px);
    cursor: pointer;
}

@media (max-width: 768px) {
    .event-header-section h1 {
        font-size: 2rem !important;
    }
    
    .event-action-card {
        margin-top: 2rem;
    }
    
    .schedule-timeline::before {
        left: 42px;
    }
    
    .schedule-time {
        min-width: 85px !important;
        font-size: 0.85rem;
    }
    
    .event-sidebar-card {
        position: relative !important;
        top: auto !important;
    }
}
</style>
