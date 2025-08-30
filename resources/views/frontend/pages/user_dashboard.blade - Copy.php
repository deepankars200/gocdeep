@extends('frontend.layout.master_layout2')

@section('main-content')
<div class="dashborad pt-4" style="background: linear-gradient(to bottom, #016fa9 0%, #016fa9 50px, rgba(1, 111, 169, 0.7) 100px, rgba(1, 111, 169, 0.3) 150px, white 200px);">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-6 col-lg-3 col-xl-3 card position-relative overflow-visible pb-4 dashborad-sidebar border-0 ps-0" style="margin-top:65px; padding-right:0">
                <div class="profile-card shadow-sm rounded-3 bg-white p-4 mb-4" style="border: 1px solid #eaeaea">
                    <div class="text-center position-relative">
                        <img src="{{ asset('assets-frontend/img/user.jpg') }}" alt="User Image" class="rounded-circle border-4 border-white shadow" style="width: 120px; height: 120px; object-fit: cover;">
                        <span class="profile-img-edit position-absolute bg-white shadow-sm cursor-pointer" id="imageChangeModal" style="border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; bottom: 0; right: 0; transform: translate(10px, 0);">
                            <i class="fas fa-camera" style="color: #016fa9;"></i>
                        </span>
                    </div>
                    <div class="text-center mt-4">
                        <h3 class="fw-bold mb-1"><a href="#" class="text-decoration-none text-dark">{{ Auth::user()->name }}</a></h3>
                        <p style="color: #016fa9;" class="mb-2 fw-medium">Member</p>
                        <p class="text-muted small"><i class="fas fa-calendar-alt me-2"></i>Member since • {{ Auth::user()->created_at->format('d M, Y') }}</p>
                    </div>
                </div>

                <!-- Dashboard Menu -->
                <div class="dashboard-menu">
                    <div class="menu-item active rounded-3 mb-3">
                        <a href="{{ route('user.dashboard') }}" class="d-flex align-items-center text-decoration-none p-3">
                            <i class="fas fa-tachometer-alt me-3" style="color: #016fa9;"></i>
                            <span class="fw-medium text-dark">My Dashboard</span>
                        </a>
                    </div>

                    <div class="menu-item rounded-3 mb-3">
                        <a href="{{ route('user.orders') }}" class="d-flex align-items-center justify-content-between text-decoration-none p-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shopping-bag me-3" style="color: #016fa9;"></i>
                                <span class="fw-medium text-dark">My Orders</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                    </div>

                    <!-- Events Menu -->
                    <div class="menu-item rounded-3 mb-3">
                        <div class="p-3 cursor-pointer" data-toggle="collapse" data-target="#eventCollapse" aria-expanded="false" aria-controls="eventCollapse">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt me-3" style="color: #016fa9;"></i>
                                    <span class="fw-medium text-dark">Events</span>
                                </div>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                        </div>
                        <div class="collapse" id="eventCollapse">
                            <div class="ps-5 py-2">
                                <a href="{{ route('events.list') }}" class="d-flex align-items-center text-decoration-none mb-2 text-muted hover-primary">
                                    <i class="fas fa-circle me-2" style="font-size: 6px; color: #016fa9;"></i>
                                    <span>Hosting</span>
                                </a>
                                <a href="{{ route('events.settings') }}" class="d-flex align-items-center text-decoration-none text-muted hover-primary">
                                    <i class="fas fa-circle me-2" style="font-size: 6px; color: #016fa9;"></i>
                                    <span>Event Settings</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Account Settings Menu -->
                    <div class="menu-item rounded-3 mb-3">
                        <div class="p-3 cursor-pointer" data-toggle="collapse" data-target="#accountSettingsCollapse" aria-expanded="false" aria-controls="accountSettingsCollapse">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-cog me-3" style="color: #016fa9;"></i>
                                    <span class="fw-medium text-dark">Account Settings</span>
                                </div>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                        </div>
                        <div class="collapse" id="accountSettingsCollapse">
                            <a href="{{ route('user.profile') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2">
                                Profile Information
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.address') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                Manage Addresses
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.pancard') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                PAN Card Information
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Payments Menu -->
                    <div class="menu-item rounded-3 mb-3 cursor-pointer collapsed" data-toggle="collapse" data-target="#giftcardSettingsCollapse" aria-expanded="false" aria-controls="giftcardSettingsCollapse">
                        <div class="p-3 cursor-pointer">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-credit-card me-3" style="color: #016fa9;"></i>
                                    <span class="fw-medium text-dark">Payments</span>
                                </div>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                        </div>
                        <div class="collapse" id="giftcardSettingsCollapse">
                            <a href="{{ route('user.giftcard') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2">
                                Gift Cards
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.upi') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                Saved UPI
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.cards') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                Saved Cards
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                        </div>
                    </div>

                    <!-- My Stuff Menu -->
                    <div class="menu-item rounded-3 mb-3 cursor-pointer collapsed" data-toggle="collapse" data-target="#mystuffSettingsCollapse" aria-expanded="false" aria-controls="mystuffSettingsCollapse">
                        <div class="p-3 cursor-pointer">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-folder-open me-3" style="color: #016fa9;"></i>
                                    <span class="fw-medium text-dark">My Stuff</span>
                                </div>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                        </div>
                        <div class="collapse" id="mystuffSettingsCollapse">
                            <a href="{{ route('user.coupons') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2">
                                My Coupons
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.reviews') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                My Reviews & Ratings
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.notifications') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                All Notifications
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.stories') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                All Stories
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.wishlist') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                My Wishlist
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.comments') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                My Comments
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                            <a href="{{ route('user.articles') }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2">
                                My Articles
                                <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <div class="logout-btn">
                        <a href="{{ route('user.logout') }}" class="d-flex justify-content-center align-items-center">
                            <i class="fas fa-sign-out-alt me-2"></i> <strong>Logout</strong>
                        </a>
                    </div>

                    <!-- Quick Links -->
                    <div class="quick-links">
                        <a href="#" class="btn-primary-action"><i class="fas fa-truck me-1"></i> Track Order</a>
                        <a href="#" class="btn-primary-action"><i class="fas fa-question-circle me-1"></i> Help Center</a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-6 col-xl-9 pe-0 order-lg-1 order-0">
                <div class="page-content">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h1 class="mb-0" style="color:#fff">My Dashboard</h1>
                        <div class="ps-0">
                            <div class="page-info-rank">
                                <a href="{{ route('home') }}" class="text-decoration-none" style="color:#fff">Home</a>
                                <a class="text-decoration-none" href="#" style="color:#fff">My Dashboard</a>
                            </div>
                        </div>
                    </div>

                    <!-- Health Records Section -->
                    <div class="my-dashboard-content row" style="margin-top:32px">
                        <div class="col-12 px-0 mb-4">
                            <div class="greeting-banner w-100 text-start my-auto" style="height:180px">
                                <div class="greeting-heading">
                                    <h1><span class="text-black">Good Morning !</span> <span class="">{{ Auth::user()->name }}</span></h1>
                                    <p class="text-gray">Have a nice day at work</p>
                                </div>
                                <img class="greeting-banner-img1" src="{{ asset('assets-frontend/img/bg-img-01.png') }}" alt="">
                            </div>
                        </div>

                        <div class="col-xl-8 d-flex ps-0">
                            <div class="dashboard-card w-100">
                                <div class="dashboard-card-head">
                                    <div class="header-title">
                                        <h5>Health Records</h5>
                                    </div>
                                </div>
                                <div class="dashboard-card-body">
                                    <div class="health-records-grid">
                                        <!-- Health Cards -->
                                        <div class="health-card">
                                            <div class="card-icon" style="background-color: #fff5f5;">
                                                <i class="fas fa-heart" style="color: #ff6b6b;"></i>
                                            </div>
                                            <div class="card-content">
                                                <h4>Heart Rate</h4>
                                                <div class="card-value">
                                                    <span>140 Bpm</span>
                                                    <span class="trend-up">+2%</span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Add other health cards similarly -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Add other sections (Appointments, Notifications, etc.) similarly -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Change Modal -->
<div class="modal fade flip" id="ImageChangeModal" tabindex="-1" aria-hidden="true">
    <button class="modal-close-button" id="modal-close-button" data-dismiss="modal" aria-label="Close">
        <i class="fa fa-close"></i>
    </button>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-5 text-center">
                <div>
                    <h3>Change the Profile Image</h3>
                    <form action="{{ route('user.update.profile.image') }}" method="POST" class="changeProfilePic" id="changeProfilePicForm" enctype="multipart/form-data">
                        @csrf
                        <div class="profileImage">
                            <div class="circle">
                                <img class="profile-pic" src="{{ asset('assets-frontend/img/user.jpg') }}">
                            </div>
                            <div class="p-image">
                                <p for="image-section" class="custom-file-upload" id="custom-file-upload">
                                    Change/Update File
                                </p>
                                <input class="file-upload" type="file" accept="image/*" name="profile_image" id="image-section" />
                            </div>
                        </div>
                        <button type="submit" id="changeProfilePicBtn" class="btn btn-primary btn-lg w-100">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Image Change Modal
    document.getElementById('imageChangeModal').addEventListener('click', function() {
        $('#ImageChangeModal').modal('show');
    });

    // File Upload Preview
    document.getElementById('image-section').addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            const file = e.target.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('.profile-pic').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // Form Submission
    document.getElementById('changeProfilePicForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                $('#ImageChangeModal').modal('hide');
                // Update profile image in sidebar
                document.querySelector('.profile-card img').src = data.image_url;
                // Show success message
                Snackbar.show({
                    text: 'Profile image updated successfully',
                    pos: 'bottom-center'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Snackbar.show({
                text: 'Error updating profile image',
                pos: 'bottom-center'
            });
        });
    });
</script>
@endsection
