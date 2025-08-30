@extends('frontend.layout.master_layout2')

@section('main-content')
<div class="container-fluid py-4" style="background: #f8f9fb; min-height: 100vh;">
    <div class="row">
        <!-- Sidebar Filters -->
        <aside class="col-lg-3 mb-4 mb-lg-0">
            <!-- Search Box -->
            <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-search me-2"></i>Search</h5>
                <div class="search-input-wrapper">
                    <input type="text" class="form-control search-input" placeholder="Search events..." id="eventSearch">
                    <i class="fa fa-search search-icon"></i>
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-filter me-2"></i>Filter</h5>
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Filter by Type</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="type1"> <label for="type1">Workshops</label></li>
                        <li><input type="checkbox" id="type2"> <label for="type2">Webinars</label></li>
                        <li><input type="checkbox" id="type3"> <label for="type3">Conferences</label></li>
                        <li><input type="checkbox" id="type4"> <label for="type4">Support Groups</label></li>
                        <li><input type="checkbox" id="type5"> <label for="type5">Training Sessions</label></li>
                        <li><input type="checkbox" id="type6"> <label for="type6">Fundraisers</label></li>
                        <li><input type="checkbox" id="type7"> <label for="type7">Panel Discussions</label></li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Filter by Format</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="format1"> <label for="format1">In-Person</label></li>
                        <li><input type="checkbox" id="format2"> <label for="format2">Online</label></li>
                        <li><input type="checkbox" id="format3"> <label for="format3">Hybrid</label></li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Filter by Date</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="date1"> <label for="date1">This Week</label></li>
                        <li><input type="checkbox" id="date2"> <label for="date2">This Month</label></li>
                        <li><input type="checkbox" id="date3"> <label for="date3">Next Month</label></li>
                        <li><input type="checkbox" id="date4"> <label for="date4">Upcoming</label></li>
                    </ul>
                </div>
            </div>
        </aside>
        
        <!-- Main Event Grid -->
        <main class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h4 class="fw-normal mb-0" style="font-size: 16px; color: #666;">You have searched for: <span style="color: #0066cc; font-weight: 500;">All Events</span></h4>
                <div class="d-flex align-items-center gap-2">
                    <label for="sortSelect" class="me-2 small text-muted">Sort By:</label>
                    <select id="sortSelect" class="form-select form-select-sm" style="min-width: 180px;">
                        <option selected disabled>Choose...</option>
                        <option>Date (Nearest First)</option>
                        <option>Date (Furthest First)</option>
                        <option>Most Popular</option>
                        <option>Recently Added</option>
                        <option>Alphabetical</option>
                    </select>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Event Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Workshop" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-workshop">WORKSHOP</span>
                            </div>
                            
                            <!-- Event Date Badge -->
                            <div class="event-date-badge">
                                <div class="date-day">15</div>
                                <div class="date-month">DEC</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Early Intervention Strategies Workshop</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>2:00 PM - 5:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>45 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-primary">In-Person</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary btn-sm w-100 mt-auto">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Webinar" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-webinar">WEBINAR</span>
                            </div>
                            
                            <!-- Event Date Badge -->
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
                            <a href="#" class="btn btn-outline-success btn-sm w-100 mt-auto">Join Online</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Conference" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-conference">CONFERENCE</span>
                            </div>
                            
                            <!-- Event Date Badge -->
                            <div class="event-date-badge">
                                <div class="date-day">22</div>
                                <div class="date-month">DEC</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Inclusive Education Summit 2024</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>9:00 AM - 6:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>300 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-warning">Hybrid</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-warning btn-sm w-100 mt-auto">Register Now</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Support Group" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-support">SUPPORT GROUP</span>
                            </div>
                            
                            <!-- Event Date Badge -->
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
                            <a href="#" class="btn btn-outline-info btn-sm w-100 mt-auto">Join Group</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Training" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-training">TRAINING</span>
                            </div>
                            
                            <!-- Event Date Badge -->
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
                            <a href="#" class="btn btn-outline-primary btn-sm w-100 mt-auto">Register</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Fundraiser" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-fundraiser">FUNDRAISER</span>
                            </div>
                            
                            <!-- Event Date Badge -->
                            <div class="event-date-badge">
                                <div class="date-day">30</div>
                                <div class="date-month">DEC</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Community Fundraising Gala</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>7:00 PM - 11:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>200 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-danger">In-Person</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-danger btn-sm w-100 mt-auto">Buy Tickets</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 7 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Panel" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-panel">PANEL</span>
                            </div>
                            
                            <!-- Event Date Badge -->
                            <div class="event-date-badge">
                                <div class="date-day">05</div>
                                <div class="date-month">JAN</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Expert Panel Discussion</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>3:00 PM - 5:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>75 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-success">Online</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-success btn-sm w-100 mt-auto">RSVP</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 8 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Workshop" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-workshop">WORKSHOP</span>
                            </div>
                            
                            <!-- Event Date Badge -->
                            <div class="event-date-badge">
                                <div class="date-day">08</div>
                                <div class="date-month">JAN</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Sensory Integration Techniques</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>1:00 PM - 4:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>35 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-primary">In-Person</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary btn-sm w-100 mt-auto">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Event Card 9 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" alt="Webinar" style="height: 250px; object-fit: cover;">
                            <!-- Event Type Pill -->
                            <div class="event-pill-overlay">
                                <span class="event-pill event-pill-webinar">WEBINAR</span>
                            </div>
                            
                            <!-- Event Date Badge -->
                            <div class="event-date-badge">
                                <div class="date-day">12</div>
                                <div class="date-month">JAN</div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-semibold mb-3 event-title-text">Communication Strategies for Autism</h5>
                            <div class="event-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="event-details">
                                    <small class="text-muted"><i class="fa fa-clock me-1"></i>6:30 PM - 8:00 PM</small><br>
                                    <small class="text-muted"><i class="fa fa-users me-1"></i>95 attending</small>
                                </div>
                                <div class="event-format">
                                    <span class="badge bg-light text-success">Online</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-success btn-sm w-100 mt-auto">Join Online</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <nav class="mt-5 d-flex justify-content-center">
                <ul class="pagination custom-pagination">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </main>
    </div>
</div>

@endsection

<style>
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

/* Event Pill Overlay Styles */
.event-pill-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 3;
}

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

.event-pill-workshop {
    background: rgba(13, 110, 253, 0.9);
    color: #fff;
}

.event-pill-webinar {
    background: rgba(25, 135, 84, 0.9);
    color: #fff;
}

.event-pill-conference {
    background: rgba(255, 193, 7, 0.9);
    color: #000;
}

.event-pill-support {
    background: rgba(13, 202, 240, 0.9);
    color: #000;
}

.event-pill-training {
    background: rgba(102, 16, 242, 0.9);
    color: #fff;
}

.event-pill-fundraiser {
    background: rgba(220, 53, 69, 0.9);
    color: #fff;
}

.event-pill-panel {
    background: rgba(111, 66, 193, 0.9);
    color: #fff;
}

/* Event Date Badge */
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

.event-card:hover .event-title-text {
    color: #0066cc;
}

.event-image-wrapper {
    overflow: hidden;
}

.event-image-wrapper img {
    transition: transform 0.3s ease;
}

.event-card:hover .event-image-wrapper img {
    transform: scale(1.05);
}

.custom-pagination .page-link {
    color: #0066cc;
    border-radius: 8px;
    margin: 0 6px;
    padding: 0.5rem 1.1rem;
    font-weight: 500;
    font-size: 1rem;
    background: #fff;
    border: 1px solid #e0e0e0;
    transition: background 0.2s, color 0.2s;
}

.custom-pagination .page-item.active .page-link {
    background: #0066cc;
    color: #fff;
    border: none;
    box-shadow: 0 2px 8px rgba(0,102,204,0.10);
}

.custom-pagination .page-link:hover {
    background: #e6f0fa;
    color: #0066cc;
}

.sidebar-filters {
    border: 1px solid #e0e0e0;
    box-shadow: 0 2px 12px 0 rgba(0,0,0,0.04);
    padding: 2rem 1.5rem;
}

.sidebar-filters h6 {
    color: #222;
    font-size: 1rem;
    font-weight: 600;
}

.sidebar-list li {
    margin-bottom: 0.5rem;
    font-size: 15px;
}

.sidebar-list input[type="checkbox"] {
    accent-color: #0066cc;
    margin-right: 6px;
}

.sidebar-list label {
    cursor: pointer;
}

.search-input-wrapper {
    position: relative;
}

.search-input {
    padding-right: 2.5rem;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.search-input:focus {
    border-color: #0066cc;
    box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
    outline: none;
}

.search-icon {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
    font-size: 14px;
}

.event-meta .event-details small {
    display: block;
    margin-bottom: 2px;
}

@media (max-width: 768px) {
    .event-card {
        margin-bottom: 1.5rem;
    }
    
    .event-pill {
        font-size: 0.65rem;
        padding: 3px 6px;
    }
    
    .event-date-badge {
        bottom: 8px;
        left: 8px;
        padding: 6px;
        min-width: 45px;
    }
    
    .date-day {
        font-size: 1rem;
    }
    
    .date-month {
        font-size: 0.65rem;
    }
}
</style>
