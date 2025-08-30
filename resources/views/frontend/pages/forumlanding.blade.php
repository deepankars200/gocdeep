@extends('frontend.layout.master_layout2')
@extends('frontend.include.top-header')

@push('head')
<!-- Font Awesome 6.5.2 CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-T2d1Q6Xo8XzQkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q6QkQvQk6Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section('main-content')
<!-- Banner Section with Search -->
<section class="container-fluid ps-0 pe-0" style="position: relative; background: url('https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=1500&q=80') repeat-x center center/cover; min-height: 150px;">
    <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center" style="min-height: 150px;">
            <div class="col-lg-6">
                <h1 class="text-white mb-0" style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 32px;">Community Forum</h1>
                <p class="text-white-50 mb-0 mt-2" style="font-size: 16px;">Join the conversation and connect with our community</p>
            </div>
            <div class="col-lg-6">
                <div class="search-banner-box">
                    <form class="search-form" action="#" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search discussions..." name="search">
                        </div>
                        <button class="btn btn-primary px-3 py-1 fw-bold" type="submit" style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Discussions Section -->
<section class="featured-discussions py-5">
    <div class="container">
        <div style="text-align: center; margin-bottom: 36px;">
            <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">Featured Discussions</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
            <p class="lead text-muted" style="margin-top: 12px;">Popular topics and trending conversations</p>
        </div>
        <div class="row g-4">
            <!-- Featured Discussion Card 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                    <div class="discussion-header p-3 border-bottom">
                        <div class="d-flex align-items-center mb-2">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=600&auto=format&fit=crop&q=60" alt="User Avatar" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0" style="font-size: 14px;">Dr. Sarah Johnson</h6>
                                <small class="text-muted">Child Development Expert</small>
                            </div>
                        </div>
                        <h5 class="mb-2" style="font-size: 16px;">Understanding Early Intervention</h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-primary-subtle text-primary">Early Intervention</span>
                            <span class="badge bg-info-subtle text-info">Development</span>
                        </div>
                    </div>
                    <div class="discussion-body p-3">
                        <p class="text-muted mb-3" style="font-size: 14px;">Exploring effective strategies for early intervention in child development and sharing success stories...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-3">
                                <span class="text-muted small"><i class="fa fa-comment me-1"></i> 24 replies</span>
                                <span class="text-muted small"><i class="fa fa-eye me-1"></i> 156 views</span>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-primary">Join Discussion</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Featured Discussion Card 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                    <div class="discussion-header p-3 border-bottom">
                        <div class="d-flex align-items-center mb-2">
                            <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=600&auto=format&fit=crop&q=60" alt="User Avatar" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0" style="font-size: 14px;">Michael Chen</h6>
                                <small class="text-muted">Parent & Advocate</small>
                            </div>
                        </div>
                        <h5 class="mb-2" style="font-size: 16px;">Navigating School Support Systems</h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success-subtle text-success">Education</span>
                            <span class="badge bg-warning-subtle text-warning">Support</span>
                        </div>
                    </div>
                    <div class="discussion-body p-3">
                        <p class="text-muted mb-3" style="font-size: 14px;">Sharing experiences and tips for working with schools to get the best support for our children...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-3">
                                <span class="text-muted small"><i class="fa fa-comment me-1"></i> 18 replies</span>
                                <span class="text-muted small"><i class="fa fa-eye me-1"></i> 203 views</span>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-primary">Join Discussion</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Featured Discussion Card 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="discussion-card bg-white rounded-3 shadow-sm h-100">
                    <div class="discussion-header p-3 border-bottom">
                        <div class="d-flex align-items-center mb-2">
                            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&auto=format&fit=crop&q=60" alt="User Avatar" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0" style="font-size: 14px;">Dr. Emily Parker</h6>
                                <small class="text-muted">Behavioral Therapist</small>
                            </div>
                        </div>
                        <h5 class="mb-2" style="font-size: 16px;">Effective Communication Strategies</h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-danger-subtle text-danger">Communication</span>
                            <span class="badge bg-secondary-subtle text-secondary">Therapy</span>
                        </div>
                    </div>
                    <div class="discussion-body p-3">
                        <p class="text-muted mb-3" style="font-size: 14px;">Discussing proven communication techniques and tools that help in building stronger connections...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-3">
                                <span class="text-muted small"><i class="fa fa-comment me-1"></i> 32 replies</span>
                                <span class="text-muted small"><i class="fa fa-eye me-1"></i> 189 views</span>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-primary">Join Discussion</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Forum Categories Section -->
<section class="forum-categories py-5 bg-light">
    <div class="container">
        <div style="text-align: center; margin-bottom: 36px;">
            <h2 style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 24px; color: #333; margin-bottom: 0;">Forum Categories</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
            <p class="lead text-muted" style="margin-top: 12px;">Find topics that interest you</p>
        </div>
        <div class="row g-4">
            <!-- Category Card 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                    <div class="category-icon mb-3">
                        <i class="fa fa-child fa-2x text-primary"></i>
                    </div>
                    <h5 class="mb-2" style="font-size: 18px; color: #333;">Child Development</h5>
                    <p class="text-muted mb-3" style="font-size: 14px;">Discuss developmental milestones and challenges</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">245 topics</span>
                        <a href="#" class="btn btn-link text-primary p-0">Browse →</a>
                    </div>
                </div>
            </div>
            <!-- Category Card 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                    <div class="category-icon mb-3">
                        <i class="fa fa-graduation-cap fa-2x text-success"></i>
                    </div>
                    <h5 class="mb-2" style="font-size: 18px; color: #333;">Education</h5>
                    <p class="text-muted mb-3" style="font-size: 14px;">School support and learning strategies</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">189 topics</span>
                        <a href="#" class="btn btn-link text-success p-0">Browse →</a>
                    </div>
                </div>
            </div>
            <!-- Category Card 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                    <div class="category-icon mb-3">
                        <i class="fa fa-heart fa-2x text-danger"></i>
                    </div>
                    <h5 class="mb-2" style="font-size: 18px; color: #333;">Parent Support</h5>
                    <p class="text-muted mb-3" style="font-size: 14px;">Share experiences and get advice</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">312 topics</span>
                        <a href="#" class="btn btn-link text-danger p-0">Browse →</a>
                    </div>
                </div>
            </div>
            <!-- Category Card 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="category-card bg-white rounded-3 shadow-sm text-center p-4 h-100">
                    <div class="category-icon mb-3">
                        <i class="fa fa-comments fa-2x text-info"></i>
                    </div>
                    <h5 class="mb-2" style="font-size: 18px; color: #333;">General Discussion</h5>
                    <p class="text-muted mb-3" style="font-size: 14px;">Open forum for all topics</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">156 topics</span>
                        <a href="#" class="btn btn-link text-info p-0">Browse →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Community Stats Section -->
<section class="community-stats py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card text-center p-4">
                    <div class="stat-icon mb-3">
                        <i class="fa fa-users fa-2x text-primary"></i>
                    </div>
                    <h3 class="mb-1" style="font-size: 24px; color: #333;">2,500+</h3>
                    <p class="text-muted mb-0" style="font-size: 14px;">Active Members</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card text-center p-4">
                    <div class="stat-icon mb-3">
                        <i class="fa fa-comments fa-2x text-success"></i>
                    </div>
                    <h3 class="mb-1" style="font-size: 24px; color: #333;">15,000+</h3>
                    <p class="text-muted mb-0" style="font-size: 14px;">Discussions</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card text-center p-4">
                    <div class="stat-icon mb-3">
                        <i class="fa fa-lightbulb fa-2x text-warning"></i>
                    </div>
                    <h3 class="mb-1" style="font-size: 24px; color: #333;">45,000+</h3>
                    <p class="text-muted mb-0" style="font-size: 14px;">Replies</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card text-center p-4">
                    <div class="stat-icon mb-3">
                        <i class="fa fa-star fa-2x text-danger"></i>
                    </div>
                    <h3 class="mb-1" style="font-size: 24px; color: #333;">98%</h3>
                    <p class="text-muted mb-0" style="font-size: 14px;">Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section py-5" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1500&q=80') center/cover;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <h2 style="font-size: 28px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">Join Our Community</h2>
                <div style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
                <p class="lead mb-4" style="font-size: 18px; margin-top: 16px;">Connect with experts, share experiences, and learn from others in our supportive community.</p>
                <a href="#" class="btn btn-primary btn-lg px-4 py-2" style="font-size: 16px;">Start Discussion</a>
            </div>
        </div>
    </div>
</section>

<style>
/* Discussion Card Styles */
.discussion-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.discussion-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
}

/* Category Card Styles */
.category-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
}

/* Stat Card Styles */
.stat-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

/* Badge Styles */
.badge {
    font-size: 12px;
    padding: 5px 10px;
    border-radius: 4px;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .discussion-card {
        margin-bottom: 1rem;
    }
    
    .category-card {
        margin-bottom: 1rem;
    }
    
    .stat-card {
        margin-bottom: 1rem;
    }
}

/* Custom Styles */
.search-banner-box {
    max-width: 650px !important;
    min-width: 600px;
    background: #fff !important;
    border-radius: 9px;
    padding: 0.2rem 0.5rem;
    box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10);
    position: relative;
    z-index: 2;
    margin-left: 1.5rem;
}

.search-form {
    width: 100%;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: end;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.search-form .input-group {
    flex: 1;
    min-width: 280px;
    height: 40px;
    border: none;
    background: transparent;
}

.search-form .form-control {
    height: 40px;
    font-size: 14px;
    background: none;
    color: #222;
    border: none;
    padding-left: 0.5rem;
}

.search-form .form-control::placeholder {
    font-size: 14px;
    color: #666;
}

.search-form .btn {
    height: 40px;
    font-size: 14px;
    min-width: 80px;
    border-radius: 7px;
    font-weight: 600;
    padding: 0.25rem 1rem;
}
</style>
@endsection 