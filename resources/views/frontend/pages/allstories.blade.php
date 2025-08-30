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
                    <input type="text" class="form-control search-input" placeholder="Search stories..." id="storySearch">
                    <i class="fa fa-search search-icon"></i>
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-filter me-2"></i>Filter</h5>
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Filter by Category</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="cat1"> <label for="cat1">Parents</label></li>
                        <li><input type="checkbox" id="cat2"> <label for="cat2">Influencers</label></li>
                        <li><input type="checkbox" id="cat3"> <label for="cat3">Teachers</label></li>
                        <li><input type="checkbox" id="cat4"> <label for="cat4">Moderators</label></li>
                        <li><input type="checkbox" id="cat5"> <label for="cat5">Healthcare Professionals</label></li>
                        <li><input type="checkbox" id="cat6"> <label for="cat6">Community Leaders</label></li>
                        <li><input type="checkbox" id="cat7"> <label for="cat7">Special Needs Advocates</label></li>
                    </ul>
                </div>
            </div>
        </aside>
        
        <!-- Main Story Grid -->
        <main class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h4 class="fw-normal mb-0" style="font-size: 16px; color: #666;">You have searched for: <span style="color: #0066cc; font-weight: 500;">Inspiring Stories</span></h4>
                <div class="d-flex align-items-center gap-2">
                    <label for="sortSelect" class="me-2 small text-muted">Sort By:</label>
                    <select id="sortSelect" class="form-select form-select-sm" style="min-width: 180px;">
                        <option selected disabled>Choose...</option>
                        <option>Newest First</option>
                        <option>Oldest First</option>
                        <option>Most Popular</option>
                        <option>Most Liked</option>
                        <option>Most Viewed</option>
                    </select>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Story Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/story1.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">Breaking Through Barriers: A Journey of Hope</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/story2.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">Finding Strength in Community Support</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/story3.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">A Teacher's Impact on Special Needs Education</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/story4.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">Overcoming Challenges with Determination</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/inspiring1.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">The Power of Early Intervention</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/inspiring2.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">Creating Inclusive Learning Environments</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 7 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/inspiring3.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">Building Bridges Through Understanding</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 8 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/inspiring4.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">From Struggle to Success: A Parent's Journey</h5>
                        </div>
                    </div>
                </div>

                <!-- Story Card 9 -->
                <div class="col-lg-4 col-md-6">
                    <div class="story-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="story-image-wrapper position-relative">
                            <img src="{{ asset('assets-frontend/img/story1.jpg') }}" alt="Story" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="story-pill-overlay">
                                <span class="story-pill">Story</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-semibold mb-3 story-title-text">Advocacy and Awareness: Making a Difference</h5>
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
.story-card {
    transition: box-shadow 0.2s, transform 0.2s;
}
.story-card:hover {
    box-shadow: 0 6px 24px 0 rgba(0,0,0,0.10);
    transform: translateY(-4px);
    cursor: pointer;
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

/* Story Pill Overlay Styles */
.story-pill-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 3;
}

.story-pill {
    display: inline-block;
    background: rgba(255, 255, 255, 0.95);
    color: #016fa9;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 12px;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.story-title-text {
    color: #333;
    font-size: 1.1rem;
    line-height: 1.4;
    transition: color 0.2s;
}

.story-card:hover .story-title-text {
    color: #0066cc;
}

.story-image-wrapper {
    overflow: hidden;
}

.story-image-wrapper img {
    transition: transform 0.3s ease;
}

.story-card:hover .story-image-wrapper img {
    transform: scale(1.05);
}
</style>
