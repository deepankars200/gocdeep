.dashboard-header {
    background: linear-gradient(135deg, var(--mainColor) 0%, rgba(255,255,255,0.8) 100%);
    height: 150px;
    padding: 30px 0;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

.dashboard-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, var(--mainColor) 0%, rgba(255,255,255,0.8) 100%);
    z-index: 1;
}

.dashboard-header .container {
    position: relative;
    z-index: 2;
}

.dashboard-header h1 {
    color: #ffffff;
    font-size: 28px;
    font-weight: 600;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.dashboard-header .page-info-rank a {
    color: #ffffff;
    opacity: 0.8;
    transition: opacity 0.3s ease;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.dashboard-header .page-info-rank a:hover {
    opacity: 1;
}

<ul class="nav flex-column mt-0 theiaStickySidebar">
    <div class="dashboard-menu">
        <div class="menu-item active rounded-3 mb-3">
            <a href="https://godsownchild.com/user-dashboard"
                class="d-flex align-items-center text-decoration-none p-3">
                <i class="fas fa-tachometer-alt me-3" style="color: #016fa9;"></i>
                <span class="fw-medium text-dark">My Dashboard</span>
            </a>
        </div>

        <div class="menu-item rounded-3 mb-3">
            <a href="https://godsownchild.com/user-order"
                class="d-flex align-items-center justify-content-between text-decoration-none p-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-shopping-bag me-3" style="color: #016fa9;"></i>
                    <span class="fw-medium text-dark">My Orders</span>
                </div>
                <i class="fas fa-chevron-right text-muted"></i>
            </a>
        </div>

        <div class="menu-item rounded-3 mb-3">
            <div class="p-3 cursor-pointer" data-toggle="collapse" data-target="#eventCollapse"
                aria-expanded="false" aria-controls="eventCollapse">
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
                    <a href="https://godsownchild.com/events/event-lists"
                        class="d-flex align-items-center text-decoration-none mb-2 text-muted hover-primary"
                        onclick="event.stopPropagation()">
                        <i class="fas fa-circle me-2" style="font-size: 6px; color: #016fa9;"></i>
                        <span>Hosting</span>
                    </a>
                    <a href="https://godsownchild.com/events/setting-events"
                        class="d-flex align-items-center text-decoration-none text-muted hover-primary"
                        onclick="event.stopPropagation()">
                        <i class="fas fa-circle me-2" style="font-size: 6px; color: #016fa9;"></i>
                        <span>Event Settings</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="menu-item rounded-3 mb-3">
            <div class="p-3 cursor-pointer" data-toggle="collapse" data-target="#accountSettingsCollapse"
                aria-expanded="false" aria-controls="accountSettingsCollapse">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-cog me-3" style="color: #016fa9;"></i>
                        <span class="fw-medium text-dark">Account Settings</span>
                    </div>
                    <i class="fas fa-chevron-down text-muted"></i>
                </div>
            </div>
            <div class="collapse" id="accountSettingsCollapse">
                <a href="https://godsownchild.com/user-profile"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2"
                    onclick="event.stopPropagation()">
                    Profile Information
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-manage-address"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    Manage Addresses
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-pancard-details"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    PAN Card Information
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
            </div>
        </div>

        <div class="menu-item rounded-3 mb-3 cursor-pointer collapsed"
            data-toggle="collapse" data-target="#giftcardSettingsCollapse"
            aria-expanded="false"
            aria-controls="giftcardSettingsCollapse">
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
                <a href="https://godsownchild.com/user-giftcard"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2"
                    onclick="event.stopPropagation()">
                    Gift Cards
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-upi-details"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    Saved UPI
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-saved-cards"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    Saved Cards
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
            </div>
        </div>

        <div class="menu-item rounded-3 mb-3 cursor-pointer collapsed"
            data-toggle="collapse" data-target="#mystuffSettingsCollapse"
            aria-expanded="false"
            aria-controls="mystuffSettingsCollapse">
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
                <a href="https://godsownchild.com/user-mycoupon"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2"
                    onclick="event.stopPropagation()">
                    My Coupons
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-review-rating"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    My Reviews &amp; Ratings
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-notification"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    All Notifications
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-stories"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    All Stories
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-my-wishlist"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    My Wishlist
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-mycomments"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    My Comment
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
                <a href="https://godsownchild.com/user-my-article"
                    class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 mt-2"
                    onclick="event.stopPropagation()">
                    My Articles
                    <i class="fa fa-long-arrow-right text-end text-muted me-3 fs-5"></i>
                </a>
            </div>
        </div>

        <div class="logout-btn">
            <a href="https://godsownchild.com/user-logout-post" class="d-flex justify-content-center align-items-center">
                <i class="fas fa-sign-out-alt me-2"></i> <strong>Logout</strong>
            </a>
        </div>

        <div class="quick-links">
            <a href="#" class="btn-primary-action"><i class="fas fa-truck me-1"></i> Track Order</a>
            <a href="#" class="btn-primary-action"><i class="fas fa-question-circle me-1"></i> Help Center</a>
        </div>
    </div>
</ul>

<style>
.dashboard-menu .menu-item {
    transition: all 0.3s ease;
    background: #fff;
    border-radius: 8px;
    margin-bottom: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #cdc9c9;
}
.dashboard-menu .menu-item:hover {
    background: #f8f9fa;
    border-left: 3px solid #016fa9;
}
.dashboard-menu .menu-item a,
.dashboard-menu .menu-item .p-3 {
    padding: 10px 15px !important;
}
.dashboard-menu .menu-item a:hover,
.dashboard-menu .menu-item .hover-primary:hover {
    color: #016fa9 !important;
}
.dashboard-menu .fa-chevron-down,
.dashboard-menu .fa-chevron-right {
    font-size: 12px;
    opacity: 0.6;
}
.dashboard-menu .collapse {
    padding-left: 15px;
}
.dashboard-menu .collapse a {
    padding: 8px 10px !important;
    margin-bottom: 5px;
    border-radius: 4px;
}
</style> 