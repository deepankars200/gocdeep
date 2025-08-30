@extends('frontend.layout.master_layout2')

@section('main-content')
<!-- Banner/Header Section -->
<section class="container-fluid ps-0 pe-0" style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
    <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;"></div>
    <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap" style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
        <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
            <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">Community Forum</h1>
            <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Join the conversation and connect with our community.</div>
        </div>
        <form class="d-flex flex-row align-items-center justify-content-end gap-2 flex-wrap w-auto" style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
            <div class="input-group flex-nowrap align-items-center" style="max-width: 280px; min-width: 180px; border-right: 1px solid #eee;">
                <span class="input-group-text bg-transparent border-0 pe-0" style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i class="fa fa-list-ul"></i></span>
                <input type="text" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="List Style" style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
            </div>
            <div class="input-group flex-nowrap align-items-center" style="max-width: 200px; min-width: 150px; border-right: 1px solid #eee;">
                <span class="input-group-text bg-transparent border-0 pe-0" style="color: #5a5a5a; font-size: 1.1rem; background: none; padding:5px"><i class="fa fa-calendar"></i></span>
                <input type="date" class="form-control border-0 bg-transparent text-dark ps-2" placeholder="Dates" style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
            </div>
            <button class="btn btn-primary px-3 py-1 fw-bold" type="submit" style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
        </form>
    </div>
</section>

<div class="container-fluid py-4" style="background: #f8f9fb; min-height: 100vh;">
    <div class="row">
        <!-- Main Forum Content (Left) -->
        <main class="col-lg-9 order-1 order-lg-0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-0">
                <h3 class="fw-bold mb-0" style="line-height: 1.3;">All Discussion Topics</h3>
                <button class="btn btn-primary ms-auto" style="min-width: 180px;">Start New Thread</button>
            </div>
            <div class="row g-4 mt-1">
                <!-- Thread 1 -->
                <div class="col-12">
                    <div class="forum-thread-card bg-white rounded-4 shadow-sm p-4 mb-4" style="line-height: 1.8; font-size: 1.08rem;">
                        <div class="d-flex align-items-start mb-2">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-3" style="width: 48px; height: 48px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <div class="fw-semibold" style="font-size: 1.1rem;">Dr. Sarah Johnson</div>
                                        <div class="small text-muted">2 days ago</div>
                                    </div>
                                    <span class="badge bg-primary" style="font-size: 0.95rem;">Child Development</span>
                                </div>
                                <h5 class="mt-2 mb-1 fw-bold" style="font-size: 1.25rem; line-height: 1.5;">Understanding Early Intervention Strategies</h5>
                                <p class="mb-3" style="line-height: 1.8;">I've been working with children with developmental delays for over 10 years, and I'd like to share some effective early intervention strategies that have shown promising results. Early intervention is crucial for children's development, and I believe we can all benefit from sharing our experiences...</p>
                                <div class="d-flex gap-3 mb-2">
                                    <button class="btn btn-sm btn-outline-success px-3" style="font-size: 1rem;"><i class="fa fa-thumbs-up me-1"></i>Helpful (24)</button>
                                    <button class="btn btn-sm btn-outline-danger px-3" style="font-size: 1rem;"><i class="fa fa-thumbs-down me-1"></i>Not Helpful (3)</button>
                                </div>
                                <div class="d-flex gap-4 align-items-center small text-muted mb-2" style="font-size: 1rem;">
                                    <span><i class="fa fa-comment me-1"></i>24 replies</span>
                                    <span><i class="fa fa-eye me-1"></i>156 views</span>
                                </div>
                                <!-- Recent Replies -->
                                <div class="bg-light rounded-3 p-3 mb-2 mt-3">
                                    <div class="fw-semibold mb-2" style="font-size: 1.05rem;">Recent Replies</div>
                                    <div class="d-flex align-items-start mb-2">
                                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold">Dr. Emily Chen <span class="small text-muted ms-2">1 day ago</span></div>
                                            <div class="small">Thank you for sharing these insights! I've found that incorporating sensory integration techniques has also been very effective in my practice...</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold">Dr. Michael Brown <span class="small text-muted ms-2">12 hours ago</span></div>
                                            <div class="small">I completely agree with your approach. In my experience, early intervention combined with parent education has shown remarkable results...</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-outline-primary btn-sm">Add Your Answer</button>
                                    <button class="btn btn-outline-secondary btn-sm">View All Answers</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Thread 2 (copy structure as needed) -->
                <div class="col-12">
                    <div class="forum-thread-card bg-white rounded-4 shadow-sm p-4 mb-4" style="line-height: 1.8; font-size: 1.08rem;">
                        <div class="d-flex align-items-start mb-2">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-3" style="width: 48px; height: 48px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <div class="fw-semibold" style="font-size: 1.1rem;">Dr. Emily Chen</div>
                                        <div class="small text-muted">1 day ago</div>
                                    </div>
                                    <span class="badge bg-success" style="font-size: 0.95rem;">Parent Support</span>
                                </div>
                                <h5 class="mt-2 mb-1 fw-bold" style="font-size: 1.25rem; line-height: 1.5;">How to Support Parents of Children with Autism?</h5>
                                <p class="mb-3" style="line-height: 1.8;">As a parent of a child with autism, I often feel overwhelmed. What are some strategies or resources that have helped you support your child and yourself?</p>
                                <div class="d-flex gap-3 mb-2">
                                    <button class="btn btn-sm btn-outline-success px-3" style="font-size: 1rem;"><i class="fa fa-thumbs-up me-1"></i>Helpful (12)</button>
                                    <button class="btn btn-sm btn-outline-danger px-3" style="font-size: 1rem;"><i class="fa fa-thumbs-down me-1"></i>Not Helpful (1)</button>
                                </div>
                                <div class="d-flex gap-4 align-items-center small text-muted mb-2" style="font-size: 1rem;">
                                    <span><i class="fa fa-comment me-1"></i>8 replies</span>
                                    <span><i class="fa fa-eye me-1"></i>98 views</span>
                                </div>
                                <!-- Recent Replies -->
                                <div class="bg-light rounded-3 p-3 mb-2 mt-3">
                                    <div class="fw-semibold mb-2" style="font-size: 1.05rem;">Recent Replies</div>
                                    <div class="d-flex align-items-start mb-2">
                                        <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold">Dr. Sarah Johnson <span class="small text-muted ms-2">10 hours ago</span></div>
                                            <div class="small">You are not alone! Connecting with other parents and joining support groups has been very helpful for me...</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-outline-primary btn-sm">Add Your Answer</button>
                                    <button class="btn btn-outline-secondary btn-sm">View All Answers</button>
                                </div>
                            </div>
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
        <!-- Sidebar (Right) -->
        <aside class="col-lg-3 order-0 order-lg-1 d-flex flex-column align-items-stretch">
            <div class="sidebar-card bg-white rounded-4 shadow p-4 mb-4" style="border-left: 4px solid #0066cc; box-shadow: 0 4px 24px 0 rgba(0,102,204,0.07);">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa fa-list fa-lg text-primary me-2"></i>
                    <h5 class="fw-bold mb-0 text-primary" style="font-size: 1.15rem;">Categories</h5>
                </div>
                <ul class="list-unstyled sidebar-list mb-4 ps-1">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i class="fa fa-angle-right me-2 text-primary"></i>General Discussion</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i class="fa fa-angle-right me-2 text-primary"></i>Child Development</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i class="fa fa-angle-right me-2 text-primary"></i>Parent Support</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-dark sidebar-link"><i class="fa fa-angle-right me-2 text-primary"></i>Education</a></li>
                    <li><a href="#" class="text-decoration-none text-dark sidebar-link"><i class="fa fa-angle-right me-2 text-primary"></i>Therapy</a></li>
                </ul>
                <div class="d-flex align-items-center mb-3 mt-4">
                    <i class="fa fa-star fa-lg text-warning me-2"></i>
                    <h5 class="fw-bold mb-0 text-primary" style="font-size: 1.15rem;">Top Contributors</h5>
                </div>
                <ul class="list-unstyled sidebar-list ps-1">
                    <li class="d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-2 border border-2 border-primary" style="width: 36px; height: 36px; object-fit: cover;">
                        <div>
                            <div class="fw-semibold">Dr. Sarah Johnson</div>
                            <div class="small text-muted">156 posts</div>
                        </div>
                    </li>
                    <li class="d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-2 border border-2 border-primary" style="width: 36px; height: 36px; object-fit: cover;">
                        <div>
                            <div class="fw-semibold">Dr. Emily Chen</div>
                            <div class="small text-muted">142 posts</div>
                        </div>
                    </li>
                    <li class="d-flex align-items-center">
                        <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=60&auto=format&fit=crop&q=60" class="rounded-circle me-2 border border-2 border-primary" style="width: 36px; height: 36px; object-fit: cover;">
                        <div>
                            <div class="fw-semibold">Dr. Michael Brown</div>
                            <div class="small text-muted">128 posts</div>
                        </div>
                    </li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection

<style>
.forum-thread-card {
    transition: box-shadow 0.2s;
    background: #fff;
}
.forum-thread-card:hover {
    box-shadow: 0 4px 24px 0 rgba(0,0,0,0.10);
}
.sidebar-card {
    border-radius: 18px;
    box-shadow: 0 4px 24px 0 rgba(0,102,204,0.07);
    background: #fff;
    padding: 2rem 1.5rem 1.5rem 1.5rem;
}
.sidebar-link {
    font-size: 1.08rem;
    font-weight: 500;
    transition: color 0.18s;
}
.sidebar-link:hover {
    color: #0066cc;
    text-decoration: underline;
}
.custom-pagination .page-link {
    border-radius: 8px;
    margin: 0 2px;
}
@media (max-width: 991.98px) {
    .order-lg-0 { order: 0 !important; }
    .order-lg-1 { order: 1 !important; }
    .sidebar-card { margin-top: 2rem; }
}
</style> 