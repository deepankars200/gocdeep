<body class="sticky-header">
    <style>
        /* Ensure proper spacing between header actions */
        .header-action {
            margin-right: 15px;
        }
        
        .header-action:last-child {
            margin-right: 0;
        }
        
        /* Remove margin-left from header-btn.search */
        .header-action .header-btn.search {
            margin-left: 0 !important;
        }
        
        /* Override responsive margin rules */
        @media only screen and (min-width: 992px) and (max-width: 1199px) {
            .header-action .header-btn.search {
                margin-left: 0 !important;
            }
        }
        
        @media only screen and (min-width: 1200px) {
            .header-action .header-btn.search {
                margin-left: 0 !important;
            }
        }
        
        /* Login button styling */
        .header-action .btn {
            padding: 6px 16px;
            font-size: 14px;
            border-radius: 6px;
        }

        /* Products Mega Menu Styles */
        .products-mega-menu {
            width: 65% !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 8px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1) !important;
            border: none;
            position: absolute;
            top: 100%;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mega-menu-container {
            padding: 30px 0;
            background: #ffffff;
            border: 1px solid #e1e8ed;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .mega-menu-content {
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            gap: 0;
        }

        /* Left Column - Main Categories */
        .mega-menu-left-column {
            width: 250px;
            background: #f8f9fa;
            border-radius: 8px 0 0 8px;
            padding: 20px 0;
            box-shadow: inset -2px 0 5px rgba(0,0,0,0.05);
        }

        .mega-menu-main-category {
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-right: 3px solid transparent;
            position: relative;
            margin-bottom: 5px;
        }

        .mega-menu-main-category:hover,
        .mega-menu-main-category.active {
            background: #0066cc;
            color: #ffffff;
            border-right-color: #0066cc;
            border-radius: 0 8px 8px 0;
        }

        .mega-menu-main-category h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: inherit;
        }

        .mega-menu-main-category.active h4 {
            color: #ffffff;
        }

        /* Right Columns - Sub Categories */
        .mega-menu-right-columns {
            flex: 1;
            display: flex;
            background: #ffffff;
            border-radius: 0 8px 8px 0;
            padding: 20px;
            gap: 15px;
        }

        .mega-menu-sub-column {
            flex: 1;
            padding: 0 10px;
            display: none;
            min-width: 0;
        }

        .mega-menu-sub-column.active {
            display: block;
        }

        .mega-menu-category {
            margin-bottom: 20px;
        }

        .mega-menu-category h5 {
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            padding: 8px 12px;
            background: #f8faff;
            border-radius: 6px;
            border-left: 3px solid #0066cc;
            transition: all 0.3s ease;
        }

        .mega-menu-category:hover h5 {
            background: #e8f4fd;
            transform: translateX(3px);
        }

        .mega-menu-category ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mega-menu-category ul li {
            margin-bottom: 6px;
        }

        .mega-menu-category ul li a {
            color: #555;
            text-decoration: none;
            font-size: 13px;
            padding: 6px 12px !important;
            display: block;
            border-radius: 4px;
            transition: all 0.2s ease;
            border-left: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .mega-menu-category ul li a:hover {
            color: #0066cc;
            background: #f0f8ff;
            border-left-color: #0066cc;
            transform: translateX(3px);
        }

        .mega-menu-category ul li a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: #f0f8ff;
            transition: width 0.2s ease;
            z-index: -1;
        }

        .mega-menu-category ul li a:hover::before {
            width: 100%;
        }



        /* Animation for mega menu appearance */
        .hover-list-sensory:hover .products-mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Add hover state to the mega menu itself to keep it visible */
        .products-mega-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Ensure proper z-index for mega menu */
        .products-mega-menu {
            z-index: 1000;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .mega-menu-content {
                padding: 0 15px;
            }
            
            .mega-menu-left-column {
                width: 220px;
            }
        }

        @media (max-width: 768px) {
            .mega-menu-content {
                flex-direction: column;
                padding: 0 10px;
            }
            
            .mega-menu-left-column {
                width: 100%;
                border-radius: 8px 8px 0 0;
            }
            
            .mega-menu-right-columns {
                border-radius: 0 0 8px 8px;
                padding: 15px;
                flex-direction: column;
            }
            
            .products-mega-menu {
                width: 90% !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
            }
        }

        @media (max-width: 480px) {
            .mega-menu-container {
                padding: 20px 0;
            }
            
            .mega-menu-content {
                padding: 0 5px;
            }
            
            .mega-menu-left-column {
                padding: 15px 0;
            }
            
            .mega-menu-main-category {
                padding: 12px 15px;
            }
            
            .products-mega-menu {
                width: 95% !important;
            }
        }

        /* Hover effects for menu items */
        .mega-menu-category ul li a {
            position: relative;
            overflow: hidden;
        }

        .mega-menu-category ul li a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: #f0f8ff;
            transition: width 0.2s ease;
            z-index: -1;
        }

        .mega-menu-category ul li a:hover::before {
            width: 100%;
        }

        /* Remove dropdown arrow icons */
        .mainmenu>.menu-item-has-children>a::after {
            content: none !important;
        }

        .mainmenu>.menu-item-has-children .main-submenu .menu-item-has-children>a::after {
            content: none !important;
        }

        /* Remove margin-right from dropdown menu items */
        .mainmenu>.menu-item-has-children>a {
            margin-right: 0 !important;
        }

        /* Fix menu spacing - remove extra space from removed caret */
        .mainmenu > li {
            margin-right: 15px;
        }

        .mainmenu > li:last-child {
            margin-right: 0;
        }

        /* Adjust heart and cart icon positioning */
        .mainmenu > li:nth-last-child(3) .header-action {
            margin-right: 15px;
        }

        .mainmenu > li:nth-last-child(2) .header-action {
            margin-left: 15px;
        }

        /* Ensure proper spacing for heart and cart icons */
        .mainmenu > li:nth-last-child(3),
        .mainmenu > li:nth-last-child(2) {
            margin-right: 0;
        }

        /* Remove margin-left from cart icon */
        .mainmenu > li:nth-last-child(2) .header-action,
        .mainmenu > li:nth-last-child(2) .header-action .header-btn.search {
            margin-left: 0 !important;
        }

        /* Force padding override for all mega menu links */
        .mega-menu-category ul li a,
        .mega-menu-category ul li a:hover {
            padding-top: 0px !important;
            padding-bottom: 0px !important;
        }
    </style>

    <!-- Start Preloader Area -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="loader"></div>
        </div>
    </div>
    <!-- End Preloader Area -->

    <!-- Start Header Area -->
    <header class="header main-header">
        <div id="main-sticky-placeholder"></div>
        <div class="main-mainmenu">
            <div class="container-fluid">
                <div class="header-navbar">
                    <div class="header-logo">
                        <!-- <a href="index.php"><img src="assets/img/logo.png" alt="logo"></a> -->
                        <a href="{{ route('Index') }}"><img class="header-main-logo"
                                src="{{ asset('assets-frontend/img/uplogobackground.png') }}" alt="logo"></a>
                    </div>
                    <div class="header-main-nav">
                        <!-- Start Mainmanu Nav -->
                        <nav class="mainmenu-nav offcanvas" id="mobilemenu-popup">
                            <div class="d-block d-lg-none">
                                <div class="mobile-nav-header">
                                    <div class="mobile-nav-logo">
                                        <a href="{{ route('Index') }}">
                                            <img class="light-mode"
                                                src="{{ asset('assets-frontend/img/uplogobackground.png') }}"
                                                alt="Site Logo">
                                            <img class="dark-mode"
                                                src="{{ asset('assets-frontend/img/uplogobackground.png') }}"
                                                alt="Site Logo">
                                        </a>
                                    </div>
                                    <button class="mobile-menu-close" data-bs-dismiss="offcanvas"><i
                                            class="fa fa-times"></i></button>
                                </div>
                            </div>
                            <ul class="mainmenu">
                                <li class="menu-item-has-children menu-item-open">
                                    <a class="" href="javascript:void(0);">Know Autism</a>
                                    <ul class="main-submenu">
                                        <li><a target="_blank"
                                                href="https://godsownchild.com/article/what-is-autism-spectrum-disorder">Autism
                                                Spectrum Disorder</a></li>
                                        <li><a target="_blank"
                                                href="https://godsownchild.com/article/understanding-early-signs-and-symptoms-of-autism">Early
                                                Signs and Diagnosis</a></li>
                                        <li><a target="_blank"
                                                href="https://godsownchild.com/article/exploring-effective-treatment-approaches-for-autism">Intervention
                                                and Therapy Option</a></li>
                                        <li><a target="_blank"
                                                href="https://godsownchild.com/article/understanding-india%27s-autism-laws-and-rights">Autism
                                                Laws and Rights</a></li>
                                    </ul>
                                </li>
                                <li class="menu-item-has-children menu-item-open">
                                    <a @if (request()->route()->uri() == 'all-article' ||
                                            request()->route()->uri() == 'shorts' ||
                                            request()->route()->uri() == 'info-graphics' ||
                                            request()->route()->uri() == 'listicles' ||
                                            request()->route()->uri() == 'all-author') class="active" @endif
                                        href="javascript:void(0);">Knowledge</a>
                                    <ul class="main-submenu">
                                        <li><a href="{{ route('homepage_artical') }}">Articles</a>
                                        </li>
                                        <li><a href="{{ route('homepage_shorts') }}">Daily
                                                shorts</a></li>
                                        <li><a href="{{ route('info_graphics') }}">Infographics</a>
                                        </li>
                                        <li><a href="{{ route('listicles') }}">Listicles</a>
                                        </li>
                                        <li><a href="{{ route('homepage_all_author') }}">Contributors</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="menu-has-mega-menu hover-list-sensory"><a
                                        @if (request()->route()->uri() == 'products') class="active" @endif
                                        href="{{ route('product_homepage') }}">Products</a>
                                        <div class="goc-mega-menu products-mega-menu">
                                            <div class="mega-menu-container">
                                                <div class="mega-menu-content">
                                                    <!-- Left Column - Main Categories -->
                                                    <div class="mega-menu-left-column">
                                                        <div class="mega-menu-main-category active" data-category="learning-aids">
                                                            <h4>Learning Aids</h4>
                                                        </div>
                                                        <div class="mega-menu-main-category" data-category="sensory">
                                                            <h4>Sensory</h4>
                                                        </div>
                                                        <div class="mega-menu-main-category" data-category="play-learn">
                                                            <h4>Play and Learn</h4>
                                                        </div>
                                                    </div>

                                                    <!-- Right Columns - Sub Categories -->
                                                    <div class="mega-menu-right-columns">
                                                        <!-- Learning Aids Content -->
                                                        <div class="mega-menu-sub-column active" id="learning-aids-content">
                                                            <div class="mega-menu-category">
                                                                <h5>Numbers and Shapes</h5>
                                                                <ul>
                                                                    <li><a href="#">Numbers And Counting</a></li>
                                                                    <li><a href="#">Shapes</a></li>
                                                                    <li><a href="#">Number Tracing</a></li>
                                                                    <li><a href="#">Sorting And Patterns</a></li>
                                                                    <li><a href="#">Number Play</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Social Skills</h5>
                                                                <ul>
                                                                    <li><a href="#">Pretend Play</a></li>
                                                                    <li><a href="#">Feelings And Emotions</a></li>
                                                                    <li><a href="#">Games</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="mega-menu-sub-column active" id="learning-aids-content-2">
                                                            <div class="mega-menu-category">
                                                                <h5>Alphabet and Colours</h5>
                                                                <ul>
                                                                    <li><a href="#">Alphabet Play</a></li>
                                                                    <li><a href="#">Alphabet Matching</a></li>
                                                                    <li><a href="#">Alphabet Tracing</a></li>
                                                                    <li><a href="#">Learning Spellings</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Language Builder</h5>
                                                                <ul>
                                                                    <li><a href="#">Sequencing</a></li>
                                                                    <li><a href="#">Vocabulary Builders</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="mega-menu-sub-column active" id="learning-aids-content-3">
                                                            <div class="mega-menu-category">
                                                                <h5>Teaching Aids</h5>
                                                                <ul>
                                                                    <li><a href="#">Writing Boards</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Math</h5>
                                                                <ul>
                                                                    <li><a href="#">Elementary Maths</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Flash Cards</h5>
                                                                <ul>
                                                                    <li><a href="#">Visual Flash Cards</a></li>
                                                                    <li><a href="#">Letters And Number Cards</a></li>
                                                                    <li><a href="#">Animal Cards</a></li>
                                                                    <li><a href="#">Food Item Cards</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <!-- Sensory Content -->
                                                        <div class="mega-menu-sub-column" id="sensory-content">
                                                            <div class="mega-menu-category">
                                                                <h5>Fine Motor</h5>
                                                                <ul>
                                                                    <li><a href="#">Activities & Games</a></li>
                                                                    <li><a href="#">Handwriting Correction</a></li>
                                                                    <li><a href="#">Tactile Play</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Gross Motor</h5>
                                                                <ul>
                                                                    <li><a href="#">Strength And Balance</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="mega-menu-sub-column" id="sensory-content-2">
                                                            <div class="mega-menu-category">
                                                                <h5>Sensory Aids</h5>
                                                                <ul>
                                                                    <li><a href="#">Hear And See</a></li>
                                                                    <li><a href="#">Smell And Taste</a></li>
                                                                    <li><a href="#">Touch</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Oral Motor</h5>
                                                                <ul>
                                                                    <li><a href="#">Chewies And Teethers</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="mega-menu-sub-column" id="sensory-content-3">
                                                            <div class="mega-menu-category">
                                                                <h5>Sensory Seekers</h5>
                                                                <ul>
                                                                    <li><a href="#">Dynamic Seating</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Calming Inputs</h5>
                                                                <ul>
                                                                    <li><a href="#">Weights And Compression</a></li>
                                                                    <li><a href="#">Weighted Lap Toys</a></li>
                                                                    <li><a href="#">Special Clothing</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <!-- Play and Learn Content -->
                                                        <div class="mega-menu-sub-column" id="play-learn-content">
                                                            <div class="mega-menu-category">
                                                                <h5>Puzzles and Games</h5>
                                                                <ul>
                                                                    <li><a href="#">Wooden Puzzles</a></li>
                                                                    <li><a href="#">Matching</a></li>
                                                                    <li><a href="#">Puzzle Cards</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Activity Toys</h5>
                                                                <ul>
                                                                    <li><a href="#">Magnetic Play</a></li>
                                                                    <li><a href="#">Building Blocks</a></li>
                                                                    <li><a href="#">Clock & Calendars</a></li>
                                                                    <li><a href="#">High Interest Toys</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="mega-menu-sub-column" id="play-learn-content-2">
                                                            <div class="mega-menu-category">
                                                                <h5>Sensory Toys</h5>
                                                                <ul>
                                                                    <li><a href="#">Tactile Play</a></li>
                                                                    <li><a href="#">Visual Stimulation</a></li>
                                                                    <li><a href="#">Tactile Toys</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Art and Craft</h5>
                                                                <ul>
                                                                    <li><a href="#">Fun with Colours</a></li>
                                                                    <li><a href="#">Accessories</a></li>
                                                                    <li><a href="#">DIY Craft Kit</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        <div class="mega-menu-sub-column" id="play-learn-content-3">
                                                            <div class="mega-menu-category">
                                                                <h5>Educational Games</h5>
                                                                <ul>
                                                                    <li><a href="#">Memory Games</a></li>
                                                                    <li><a href="#">Logic Puzzles</a></li>
                                                                    <li><a href="#">Strategy Games</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="mega-menu-category">
                                                                <h5>Creative Play</h5>
                                                                <ul>
                                                                    <li><a href="#">Role Playing</a></li>
                                                                    <li><a href="#">Storytelling</a></li>
                                                                    <li><a href="#">Imaginative Play</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                </li>

                                <li class="">
                                    <a @if (request()->route()->uri() == 'health-forum') class="active" @endif
                                        {{-- href="{{ route('health_forum') }}">Forum</a> --}}
                                        href="{{ route('homepage_health_forum') }}">Forum</a>
                                </li>
                                <li class="menu-item-open">
                                    <a @if (request()->route()->uri() == 'events') class="active" @endif
                                        href="{{ route('events_search') }}">Events</a>
                                </li>
                                <li class="menu-item-open">
                                    <a @if (request()->route()->uri() == 'downloadables') class="active" @endif
                                        href="{{ route('homepage_resources') }}">Resources</a>
                                </li>
                                <li>
                                    <div class="header-action position-relative cursor-pointer" onclick="openWishlist()">
                                        <ul class="list-unstyled">
                                            <li class="header-btn search">
                                                <div class=" ">
                                                    <i class='bx bx-heart fs-3'></i>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li style="margin-left: 0 !important;">
                                    <div class="header-action position-relative cursor-pointer" onclick="openCart()">
                                        <ul class="list-unstyled">
                                            <li class="header-btn search">
                                                <div class=" ">
                                                    <span class="cart-pill" id="cartCounterText">{{ cartCountHelper() }}</span>
                                                    <i class='bx bx-cart fs-3'></i>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @guest
                                    <li>
                                        <div class="header-action d-lg-block d-none">
                                            <a href="{{ route('homepage_login') }}" class="btn btn-primary btn-sm">Log-in</a>
                                        </div>
                                    </li>
                                @endguest
                            </ul>
                        </nav>
                        <!-- End Mainmanu Nav -->
                    </div>
                    <div class="header-action">
                        <ul class="list-unstyled">
                            <li class="mobile-menu-btn sidemenu-btn d-lg-none d-block">
                                <button class="btn-wrap btn-dark" data-bs-toggle="offcanvas"
                                    data-bs-target="#mobilemenu-popup">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    @if (Auth::user())
                        <ul class="mainmenu">
                            <li class="menu-item-has-children menu-item-has-children2 menu-item-open lejwfljfnl me-0">
                                <input id="sign-in-btnlsan" type="submit"
                                    value={{ strlen(Auth::user()->first_name) < 7 ? Auth::user()->first_name : substr_replace(Auth::user()->first_name, '...', 6) }}>

                                {{-- <span
                                    class="ms-2 d-lg-inline-block text-white">{{ strlen(Auth::user()->first_name) < 7 ? Auth::user()->first_name : substr_replace(Auth::user()->first_name, '...', 6) }}</span> --}}

                                <ul class="main-submenu p-3">
                                    <li class="d-flex justify-content-center align-items-center pad-a gap-3">
                                        <img class="widthu-45"
                                            @if (Auth::user()->profile_image != null && Auth::user()->profile_image != ' ') src ="{{ asset('assets/profile_image') }}/{{ Auth::user()->profile_image }}"
                                        @else
                                        src="{{ asset('assets-frontend/img/user.jpg') }}" @endif
                                            alt="">
                                        <p class="w-600  userid-menu">{{ Auth::user()->name }}<br><span
                                                class="fw-400 fs-13 py-2 text-muted">+91{{ Auth::user()->phone }}</span>
                                        </p>
                                    </li>
                                    <li><a href="{{ route('user_dashboard') }}">Dashboard</a></li>
                                    <li><a href="{{ route('user_order') }}">My Order</a></li>
                                    <li><a href="{{ route('user_myWishlist') }}">My Wishlist</a></li>
                                    <li><a href="{{ route('user_myCoupon') }}">Coupon</a></li>
                                    <li class="bg-darks"><a href="{{ route('homepage_logout_post') }}">Logout</a></li>
                                </ul>
                            </li>
                        </ul>
                    @else
                        {{-- <div class="d-lg-block d-none">
                            <a href="{{ route('homepage_login') }}"> <input type="submit" value="Log-in"></a>
                        </div> --}}
                    @endif
                </div>
            </div>
        </div>
    </header>
    <!-- End Header Area -->
    <script>
        const openCart = () => {
            window.location.href = "{{ route('cart_page') }}";
        }
        
        const openWishlist = () => {
            window.location.href = "{{ route('user_myWishlist') }}";
        }

        // Mega Menu Category Switching Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mainCategories = document.querySelectorAll('.mega-menu-main-category');
            const subColumns = document.querySelectorAll('.mega-menu-sub-column');
            
            console.log('Mega menu script loaded');
            console.log('Main categories found:', mainCategories.length);
            console.log('Sub columns found:', subColumns.length);
            
            // Function to show content for a specific category
            function showCategoryContent(categoryName) {
                console.log('Switching to category:', categoryName);
                
                // Hide all sub columns
                subColumns.forEach(column => {
                    column.classList.remove('active');
                });
                
                // Remove active class from all main categories
                mainCategories.forEach(cat => {
                    cat.classList.remove('active');
                });
                
                // Add active class to the hovered category
                const activeCategory = document.querySelector(`[data-category="${categoryName}"]`);
                if (activeCategory) {
                    activeCategory.classList.add('active');
                }
                
                // Show the corresponding content columns
                if (categoryName === 'learning-aids') {
                    document.getElementById('learning-aids-content').classList.add('active');
                    document.getElementById('learning-aids-content-2').classList.add('active');
                    document.getElementById('learning-aids-content-3').classList.add('active');
                } else if (categoryName === 'sensory') {
                    document.getElementById('sensory-content').classList.add('active');
                    document.getElementById('sensory-content-2').classList.add('active');
                    document.getElementById('sensory-content-3').classList.add('active');
                } else if (categoryName === 'play-learn') {
                    document.getElementById('play-learn-content').classList.add('active');
                    document.getElementById('play-learn-content-2').classList.add('active');
                    document.getElementById('play-learn-content-3').classList.add('active');
                }
            }
            
            // Add hover event listeners to main categories
            mainCategories.forEach(category => {
                category.addEventListener('mouseenter', function() {
                    const categoryName = this.getAttribute('data-category');
                    showCategoryContent(categoryName);
                });
            });
            
            // Add hover event listener to the mega menu container to keep it open
            const megaMenu = document.querySelector('.products-mega-menu');
            if (megaMenu) {
                megaMenu.addEventListener('mouseenter', function() {
                    // Keep the current active category visible
                });
            }
        });
    </script>
    {{-- <script>
        function fetchCartCount() {
            $.ajax({
                url: '/cart-count-fetch', // Laravel route for fetching cart count
                method: 'GET',
                success: function (response) {
                    if (response.status === 200) {
                        // Update the cart count dynamically
                        $('#cartCounterText').text(response.cartCount); // Default to 0 if cartCount is undefined
                    } else {
                        console.warn('Unexpected response:', response);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching cart count:', error);
                }
            });
        }
    
        $(document).ready(function () {
            // Automatically fetch the cart count on page load
            fetchCartCount();
        });
    </script>
     --}}
