@extends('master-layout')

@section('content')
<div class="stories-page">
    <!-- Hero Section -->
    <section class="hero-section py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Unlocking the Storytelling Potential</h1>
                    <p class="lead mb-4">Discover inspiring stories that connect, empower, and transform lives across the globe.</p>
                    <a href="#share-story" class="btn btn-primary btn-lg">Share Your Story</a>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('assets/images/stories-hero.svg') }}" alt="Stories Hero" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Stats Section -->
    <section class="impact-stats py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm">
                        <h2 class="display-4 fw-bold text-primary mb-2">1k+</h2>
                        <p class="text-muted mb-0">Stories Covered</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm">
                        <h2 class="display-4 fw-bold text-primary mb-2">50+</h2>
                        <p class="text-muted mb-0">Countries</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm">
                        <h2 class="display-4 fw-bold text-primary mb-2">10k+</h2>
                        <p class="text-muted mb-0">Heartprints</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4 rounded-4 bg-white shadow-sm">
                        <h2 class="display-4 fw-bold text-primary mb-2">100k+</h2>
                        <p class="text-muted mb-0">Social Reach</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Stories Section -->
    <section class="featured-stories py-5">
        <div class="container">
            <h2 class="text-center mb-5">Featured Stories</h2>
            <div class="row g-4">
                @for ($i = 1; $i <= 3; $i++)
                <div class="col-lg-4 col-md-6">
                    <div class="story-card h-100 rounded-4 overflow-hidden shadow-sm">
                        <img src="{{ asset('assets/images/story-' . $i . '.jpg') }}" alt="Story {{ $i }}" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                        <div class="p-4">
                            <span class="badge bg-primary mb-2">Featured</span>
                            <h3 class="h5 mb-3">Inspiring Journey of Transformation</h3>
                            <p class="text-muted mb-3">Discover how one person's determination changed countless lives...</p>
                            <a href="#" class="btn btn-link text-primary p-0">Read More →</a>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Story Categories Section -->
    <section class="story-categories py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Explore Stories by Category</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="category-card text-center p-4 rounded-4 bg-white shadow-sm">
                        <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                        <h3 class="h5 mb-3">Her Story</h3>
                        <p class="text-muted">Empowering stories of women making a difference</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card text-center p-4 rounded-4 bg-white shadow-sm">
                        <i class="fas fa-star fa-3x text-primary mb-3"></i>
                        <h3 class="h5 mb-3">Game Changer</h3>
                        <p class="text-muted">Innovative stories that are transforming lives</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card text-center p-4 rounded-4 bg-white shadow-sm">
                        <i class="fas fa-fire fa-3x text-primary mb-3"></i>
                        <h3 class="h5 mb-3">Passion Story</h3>
                        <p class="text-muted">Stories driven by passion and purpose</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Share Your Story Section -->
    <section id="share-story" class="share-story py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="mb-4">Share Your Story</h2>
                    <p class="lead mb-4">Your story has the power to inspire others. Share your journey and make an impact.</p>
                    <a href="#" class="btn btn-primary btn-lg">Start Writing</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.stories-page {
    font-family: 'Inter', sans-serif;
}

.hero-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.stat-card {
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.story-card {
    transition: transform 0.3s ease;
}

.story-card:hover {
    transform: translateY(-5px);
}

.category-card {
    transition: all 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.share-story {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.btn-primary {
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 500;
}
</style>
@endsection 