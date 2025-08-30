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
                    <input type="text" class="form-control search-input" placeholder="Search products..." id="productSearch">
                    <i class="fa fa-search search-icon"></i>
                </div>
            </div>
            
            <div class="bg-white rounded-4 shadow p-4 mb-4 sidebar-filters">
                <h5 class="fw-bold mb-4 text-primary"><i class="fa fa-filter me-2"></i>Filter</h5>
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Price</h6>
                    <input type="range" class="form-range" min="0" max="2000" step="100">
                    <div class="d-flex justify-content-between small text-muted mt-1">
                        <span>₹0</span><span>₹2000+</span>
                    </div>
                </div>
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Categories</h6>
                    <ul class="list-unstyled mb-0 sidebar-list">
                        <li><input type="checkbox" id="cat1"> <label for="cat1">Awareness & Gifts</label></li>
                        <li><input type="checkbox" id="cat2"> <label for="cat2">Books</label></li>
                        <li><input type="checkbox" id="cat3"> <label for="cat3">Everyday</label></li>
                        <li><input type="checkbox" id="cat4"> <label for="cat4">Learning Aid</label></li>
                        <li><input type="checkbox" id="cat5"> <label for="cat5">Play & Learn</label></li>
                        <li><input type="checkbox" id="cat6"> <label for="cat6">Sensory</label></li>
                        <li><input type="checkbox" id="cat7"> <label for="cat7">Special Food</label></li>
                    </ul>
                </div>
                <div>
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Interventions</h6>
                    <ul class="list-unstyled mb-0 sidebar-list" style="max-height: 120px; overflow-y: auto;">
                        <li><input type="checkbox" id="int1"> <label for="int1">Concentration & Focus</label></li>
                        <li><input type="checkbox" id="int2"> <label for="int2">Counting</label></li>
                        <li><input type="checkbox" id="int3"> <label for="int3">Fine Motor Skills</label></li>
                        <li><input type="checkbox" id="int4"> <label for="int4">Object Recognition</label></li>
                        <li><input type="checkbox" id="int5"> <label for="int5">Sorting</label></li>
                        <li><input type="checkbox" id="int6"> <label for="int6">Speech & Language</label></li>
                        <li><input type="checkbox" id="int7"> <label for="int7">Visual Simulation</label></li>
                    </ul>
                </div>
            </div>
        </aside>
        <!-- Main Product Grid -->
        <main class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h4 class="fw-normal mb-0" style="font-size: 16px; color: #666;">You have searched for: <span style="color: #0066cc; font-weight: 500;">Abacus</span></h4>
                <div class="d-flex align-items-center gap-2">
                    <label for="sortSelect" class="me-2 small text-muted">Sort By:</label>
                    <select id="sortSelect" class="form-select form-select-sm" style="min-width: 180px;">
                        <option selected disabled>Choose...</option>
                        <option>Relevance</option>
                        <option>Popularity</option>
                        <option>Price -- Low to High</option>
                        <option>Price -- High to Low</option>
                        <option>Newest First</option>
                        <option>Oldest First</option>
                    </select>
                </div>
            </div>
            <div class="row g-4">
                <!-- Product Card 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&auto=format&fit=crop&q=60" alt="Organic Vitamin C" class="img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-semibold mb-1">Organic Vitamin C</h5>
                            <div class="small text-muted mb-2">Boost your immune system naturally</div>
                            <div class="d-flex align-items-end justify-content-between mt-auto">
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 18px;">₹799</span>
                                    <span class="text-muted text-decoration-line-through ms-2">₹1000</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                                <button class="btn btn-success flex-grow-1">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1499096382193-ebb232527fee?w=600&auto=format&fit=crop&q=60" alt="Omega-3 Fish Oil" class="img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-semibold mb-1">Omega-3 Fish Oil</h5>
                            <div class="small text-muted mb-2">Essential fatty acids for heart health</div>
                            <div class="d-flex align-items-end justify-content-between mt-auto">
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 18px;">₹699</span>
                                    <span class="text-muted text-decoration-line-through ms-2">₹899</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                                <button class="btn btn-success flex-grow-1">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                        <img src="https://plus.unsplash.com/premium_photo-1661630984481-e29093921ff7?w=600&auto=format&fit=crop&q=60" alt="Probiotic Blend" class="img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-semibold mb-1">Probiotic Blend</h5>
                            <div class="small text-muted mb-2">Support your gut health naturally</div>
                            <div class="d-flex align-items-end justify-content-between mt-auto">
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 18px;">₹599</span>
                                    <span class="text-muted text-decoration-line-through ms-2">₹799</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                                <button class="btn btn-success flex-grow-1">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1617858123189-b26eb62d8eb4?w=600&auto=format&fit=crop&q=60" alt="Vitamin D3" class="img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-semibold mb-1">Vitamin D3</h5>
                            <div class="small text-muted mb-2">For strong bones and immunity</div>
                            <div class="d-flex align-items-end justify-content-between mt-auto">
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 18px;">₹499</span>
                                    <span class="text-muted text-decoration-line-through ms-2">₹699</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                                <button class="btn btn-success flex-grow-1">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1596344084757-b83f2081da8b?w=600&auto=format&fit=crop&q=60" alt="Herbs" class="img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-semibold mb-1">Herbs</h5>
                            <div class="small text-muted mb-2">Natural herbal supplements</div>
                            <div class="d-flex align-items-end justify-content-between mt-auto">
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 18px;">₹899</span>
                                    <span class="text-muted text-decoration-line-through ms-2">₹1099</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                                <button class="btn btn-success flex-grow-1">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="product-card bg-white rounded-3 shadow-sm h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1535914254981-b5012eebbd15?w=600&auto=format&fit=crop&q=60" alt="Wellness" class="img-fluid rounded-top" style="height: 220px; object-fit: cover;">
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-semibold mb-1">Wellness</h5>
                            <div class="small text-muted mb-2">Holistic wellness essentials</div>
                            <div class="d-flex align-items-end justify-content-between mt-auto">
                                <div>
                                    <span class="text-danger fw-bold" style="font-size: 18px;">₹999</span>
                                    <span class="text-muted text-decoration-line-through ms-2">₹1299</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary flex-grow-1">Add to Cart</button>
                                <button class="btn btn-success flex-grow-1">Buy Now</button>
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
    </div>
</div>

@endsection

<style>
.product-card {
    transition: box-shadow 0.2s;
}
.product-card:hover {
    box-shadow: 0 6px 24px 0 rgba(0,0,0,0.10);
    transform: translateY(-4px);
}
.form-range {
    accent-color: #0066cc;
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
</style> 