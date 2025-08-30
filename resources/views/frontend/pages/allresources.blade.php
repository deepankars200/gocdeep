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
                    <input type="text" class="form-control search-input" placeholder="Search resources..." id="resourceSearch">
                    <i class="fa fa-search search-icon"></i>
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-filter me-2"></i>Filter</h5>
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Filter by Category</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="rcat1"> <label for="rcat1">Educational Materials</label></li>
                        <li><input type="checkbox" id="rcat2"> <label for="rcat2">Research Papers</label></li>
                        <li><input type="checkbox" id="rcat3"> <label for="rcat3">Activity Guides</label></li>
                        <li><input type="checkbox" id="rcat4"> <label for="rcat4">Assessment Tools</label></li>
                        <li><input type="checkbox" id="rcat5"> <label for="rcat5">Parent Resources</label></li>
                        <li><input type="checkbox" id="rcat6"> <label for="rcat6">Professional Development</label></li>
                        <li><input type="checkbox" id="rcat7"> <label for="rcat7">Support Materials</label></li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Filter by Type</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="type1"> <label for="type1">PDF Documents</label></li>
                        <li><input type="checkbox" id="type2"> <label for="type2">Interactive Tools</label></li>
                        <li><input type="checkbox" id="type3"> <label for="type3">Video Resources</label></li>
                        <li><input type="checkbox" id="type4"> <label for="type4">Audio Files</label></li>
                        <li><input type="checkbox" id="type5"> <label for="type5">Worksheets</label></li>
                    </ul>
                </div>
            </div>
        </aside>
        
        <!-- Main Resource Grid -->
        <main class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h4 class="fw-normal mb-0" style="font-size: 16px; color: #666;">You have searched for: <span style="color: #0066cc; font-weight: 500;">Educational Resources</span></h4>
                <div class="d-flex align-items-center gap-2">
                    <label for="sortSelect" class="me-2 small text-muted">Sort By:</label>
                    <select id="sortSelect" class="form-select form-select-sm" style="min-width: 180px;">
                        <option selected disabled>Choose...</option>
                        <option>Newest First</option>
                        <option>Oldest First</option>
                        <option>Most Downloaded</option>
                        <option>Most Popular</option>
                        <option>Highest Rated</option>
                    </select>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Resource Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">PDF</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Understanding Autism Spectrum Disorders</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">TOOL</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Interactive Assessment Toolkit</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">VIDEO</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Parent Training Workshop Series</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">GUIDE</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Sensory Integration Activity Guide</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">PDF</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Communication Strategies Handbook</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">WORKSHEET</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Behavioral Support Planning Templates</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 7 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">AUDIO</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Calming Sounds and Music Collection</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 8 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">RESEARCH</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Latest Research in Autism Interventions</h5>
                        </div>
                    </div>
                </div>

                <!-- Resource Card 9 -->
                <div class="col-lg-4 col-md-6">
                    <div class="resource-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                        <div class="resource-image-wrapper position-relative">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Resource" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                            
                            <!-- Text Pill Overlay on Top Right -->
                            <div class="resource-pill-overlay">
                                <span class="resource-pill">TOOL</span>
                            </div>
                        </div>
                        <div class="px-4 pt-3">
                            <h5 class="fw-semibold mb-3 resource-title-text">Progress Tracking and Monitoring Tools</h5>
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
.resource-card {
    transition: box-shadow 0.2s, transform 0.2s;
    padding: 0;
}
.resource-card:hover {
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

/* Resource Pill Overlay Styles */
.resource-pill-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 3;
}

.resource-pill {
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

.resource-title-text {
    color: #333;
    font-size: 1.1rem;
    line-height: 1.4;
    transition: color 0.2s;
}

.resource-card:hover .resource-title-text {
    color: #0066cc;
}

.resource-image-wrapper {
    overflow: hidden;
}

.resource-image-wrapper img {
    transition: transform 0.3s ease;
}

.resource-card:hover .resource-image-wrapper img {
    transform: scale(1.05);
}
</style>
