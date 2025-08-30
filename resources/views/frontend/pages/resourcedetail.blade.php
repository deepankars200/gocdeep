@extends('frontend.layout.master_layout2')

@section('main-content')
<!-- Hero Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <!-- Cover Image - Square -->
            <div class="col-md-4">
                <div class="resource-cover-wrapper" style="aspect-ratio: 1/1; max-width: 300px; margin: 0 auto;">
                    <img src="https://images.unsplash.com/photo-1510172951991-856a654063f9?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGJvb2t8ZW58MHx8MHx8fDA%3D" alt="Resource Cover" class="img-fluid rounded shadow-sm" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>
            <!-- Resource Info -->
            <div class="col-md-8">
                <div class="resource-info ps-md-4 mt-4 mt-md-0">
                    <h1 class="mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">Understanding Autism: A Comprehensive Guide</h1>
                    
                    <!-- Metadata -->
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <span class="badge bg-primary rounded-pill px-3 py-2">
                            <i class="fa fa-file me-1"></i> PDF
                        </span>
                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                            <i class="fa fa-search me-1"></i> 2.5 MB
                        </span>
                        <span class="badge bg-info rounded-pill px-3 py-2">
                            <i class="fa fa-download me-1"></i> 1.2k Downloads
                        </span>
                        <span class="badge bg-dark rounded-pill px-3 py-2">
                            <i class="fa fa-calendar me-1"></i> Published: Jan 15, 2024
                        </span>
                    </div>

                    <!-- Description -->
                    <p class="lead mb-4" style="color: #666; font-size: 1.1rem;">
                        A comprehensive guide that helps parents, educators, and caregivers understand autism spectrum disorder, its characteristics, and effective support strategies.
                    </p>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-primary px-4 py-2">
                            <i class="fa fa-download me-2"></i>Download Resource
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary px-4 py-2" type="button" data-bs-toggle="dropdown">
                                <i class="fa fa-share me-2"></i>Share
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fab fa-facebook me-2"></i>Facebook</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fab fa-twitter me-2"></i>Twitter</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fab fa-linkedin me-2"></i>LinkedIn</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-link me-2"></i>Copy Link</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About This Resource Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">About This Resource</h2>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <p class="mb-4" style="color: #666; font-size: 1.1rem;">
                            This comprehensive guide provides in-depth information about autism spectrum disorder, including its various aspects, characteristics, and evidence-based support strategies. The resource is designed to be accessible to both professionals and families, offering practical insights and actionable advice.
                        </p>
                        
                        <h3 class="h5 mb-3" style="color: #333; font-weight: 600;">Key Learning Outcomes:</h3>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fa fa-check-circle text-primary me-2 mt-1"></i>
                                <span>Understanding the core characteristics of autism spectrum disorder</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fa fa-check-circle text-primary me-2 mt-1"></i>
                                <span>Identifying early signs and symptoms in children</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fa fa-check-circle text-primary me-2 mt-1"></i>
                                <span>Implementing effective communication strategies</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fa fa-check-circle text-primary me-2 mt-1"></i>
                                <span>Creating supportive learning environments</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fa fa-check-circle text-primary me-2 mt-1"></i>
                                <span>Developing personalized intervention plans</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About the Author Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">About the Author</h2>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center mb-4 mb-md-0">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8ZmVtYWxlfGVufDB8fDB8fHww" alt="Author" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <div class="col-md-9">
                                <h3 class="h4 mb-2" style="color: #333; font-weight: 600;">Dr. Sarah Johnson</h3>
                                <p class="text-muted mb-3">Child Development Specialist | Autism Researcher</p>
                                <p class="mb-3" style="color: #666;">
                                    Dr. Sarah Johnson is a renowned child development specialist with over 15 years of experience in autism research and intervention. She has published numerous papers in leading journals and has worked with hundreds of families to develop effective support strategies.
                                </p>
                                <div class="d-flex gap-3">
                                    <a href="#" class="text-primary"><i class="fa fa-linkedin fa-lg"></i></a>
                                    <a href="#" class="text-primary"><i class="fa fa-instagram fa-lg"></i></a>
                                    <a href="#" class="text-primary"><i class="fa fa-facebook fa-lg"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Other Resources Section -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #333;">Other Resources</h2>
        <div class="row g-4">
            <!-- Resource Card 1 -->
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGJvb2t8ZW58MHx8MHx8fDA%3D" class="card-img-top" alt="Resource" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: 600;">Early Intervention Guide</h5>
                        <p class="card-text text-muted small">A practical guide for early intervention strategies in autism.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">PDF</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Resource Card 2 -->
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1541963463532-d68292c34b19?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8Ym9va3xlbnwwfHwwfHx8MA%3D%3D" class="card-img-top" alt="Resource" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: 600;">Communication Strategies</h5>
                        <p class="card-text text-muted small">Effective communication techniques for children.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">PDF</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Resource Card 3 -->
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGJvb2t8ZW58MHx8MHx8fDA%3D" class="card-img-top" alt="Resource" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: 600;">Sensory Integration</h5>
                        <p class="card-text text-muted small">Understanding and managing sensory processing in autism.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">PDF</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Resource Card 4 -->
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGJvb2t8ZW58MHx8MHx8fDA%3D" class="card-img-top" alt="Resource" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: 600;">Behavior Management</h5>
                        <p class="card-text text-muted small">Positive behavior support strategies for autism.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">PDF</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Download Disclaimer -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="alert alert-info mb-0" role="alert">
            <i class="fa fa-info-circle me-2"></i>
            This resource is provided for educational purposes only. Please respect copyright and usage rights. For any queries about usage or permissions, please contact our support team.
        </div>
    </div>
</section>
@endsection

@section('style')
<style>
    .resource-detail-hero {
        background: linear-gradient(to bottom, #f8f9fa, #fff);
    }

    .resource-cover-wrapper:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }

    .btn-primary:hover {
        background: #0052a3 !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: #0066cc !important;
        color: white !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .share-buttons .btn:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .author-image:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }

    .resource-item:hover {
        transform: translateX(5px);
        transition: transform 0.3s ease;
    }

    .preview-images img:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    @media (max-width: 991.98px) {
        .resource-info {
            padding-left: 0 !important;
        }
        
        .preview-images {
            grid-template-columns: 1fr !important;
        }
        
        /* Mobile resource detail image fixes */
        .resource-cover-wrapper {
            max-width: none !important;
            margin: 0 !important;
        }
    }
</style>
@endsection 