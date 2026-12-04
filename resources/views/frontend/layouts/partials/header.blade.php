<header class="tw-header">

    <!-- 1. TOP UTILITY BAR -->
    <div class="tw-topbar">
        <div class="container">
            <div class="tw-topbar-inner">
                <div class="tw-topbar-left">
                    <span class="tw-topbar-item">
                        <i class="bi bi-truck tw-topbar-icon-yellow"></i> Free Delivery on Orders Above ₹999
                    </span>
                    <span class="tw-topbar-item d-none d-md-inline-flex">
                        <i class="bi bi-shield-check tw-topbar-icon-yellow"></i> 100% Genuine Products
                    </span>
                    <span class="tw-topbar-item d-none d-lg-inline-flex">
                        <i class="bi bi-arrow-repeat tw-topbar-icon-yellow"></i> Easy Returns (7 Days)
                    </span>
                </div>

                <div class="tw-topbar-right d-none d-sm-flex">
                    <a href="#" class="tw-topbar-link">Track Order</a>
                    <span class="tw-topbar-sep">|</span>
                    <a href="#" class="tw-topbar-link">
                        <i class="bi bi-telephone tw-topbar-icon-yellow"></i> Help &amp; Support
                    </a>
                    <span class="tw-topbar-sep d-none d-md-inline">|</span>
                    <a href="#" class="tw-topbar-link d-none d-md-inline-flex">
                        <i class="bi bi-phone"></i> Download App
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN DARK NAVY HEADER BAR -->
    <div class="tw-mainbar">
        <div class="container">
            <div class="tw-mainbar-inner">

                <!-- Mobile Hamburger + Brand Group -->
                <div class="d-flex align-items-center gap-2">
                    <button class="tw-mobile-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                        <i class="bi bi-list"></i>
                    </button>

                    <!-- Brand Logo -->
                    <a class="tw-brand text-decoration-none" href="{{ url('/') }}">
                        <div class="tw-brand-bag">
                            <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- Yellow Bag Handle -->
                                <path d="M13.5 14V10.8C13.5 7.59675 16.4101 5 20 5C23.5899 5 26.5 7.59675 26.5 10.8V14" stroke="#facc15" stroke-width="2.8" stroke-linecap="round"/>
                                <!-- Bag Body -->
                                <rect x="6" y="13" width="28" height="23" rx="5" fill="#facc15"/>
                                <path d="M6 17.5C6 15.0147 8.01472 13 10.5 13H29.5C31.9853 13 34 15.0147 34 17.5V19H6V17.5Z" fill="#eab308" fill-opacity="0.35"/>
                                <!-- Dark 'T' Letter inside bag -->
                                <path d="M14.5 21H25.5M20 21V31.5" stroke="#0b1526" stroke-width="3.2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="tw-brand-text">
                            <div class="tw-brand-name">Trend<span class="tw-brand-yellow">Wear</span></div>
                            <div class="tw-brand-tagline">STYLE FOR EVERY YOU</div>
                        </div>
                    </a>
                </div>

                <!-- Deliver To Location Selector -->
                <a href="#" class="tw-location d-none d-xl-flex text-decoration-none">
                    <i class="bi bi-geo-alt tw-location-icon"></i>
                    <div class="tw-location-text">
                        <span class="tw-location-label">Deliver to</span>
                        <span class="tw-location-value">Kerala, India <i class="bi bi-chevron-down"></i></span>
                    </div>
                </a>

                <!-- Central Search Box -->
                <div class="tw-search-wrapper">
                    <form action="#" method="GET" class="tw-search-form">
                        <input type="text" class="tw-search-input" placeholder="Search for products, brands and more...">
                        <button type="submit" class="tw-search-btn" aria-label="Search">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Right Action Links (Account, Wishlist, Cart) -->
                <div class="tw-actions">
                    <a href="{{ route('login') }}" class="tw-action-item tw-action-account text-decoration-none">
                        <i class="bi bi-person tw-action-icon"></i>
                        <div class="tw-action-text d-none d-sm-flex">
                            <span class="tw-action-sub">Hi, Sign In</span>
                            <span class="tw-action-main">Account <i class="bi bi-chevron-down"></i></span>
                        </div>
                    </a>

                    <a href="#" class="tw-action-item text-decoration-none">
                        <i class="bi bi-heart tw-action-icon"></i>
                        <span class="tw-action-single d-none d-md-inline">Wishlist</span>
                    </a>

                    <a href="#" class="tw-action-item tw-action-cart text-decoration-none">
                        <div class="tw-cart-icon-wrap">
                            <i class="bi bi-cart3 tw-action-icon"></i>
                            <span class="tw-cart-badge">2</span>
                        </div>
                        <span class="tw-action-single d-none d-md-inline">Cart</span>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- 3. WHITE CATEGORY NAVIGATION BAR (MEGA MENU HOST) -->
    <nav class="navbar navbar-expand-lg tw-catbar">
        <div class="container">

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header border-bottom">
                    <a class="tw-brand text-decoration-none" href="{{ url('/') }}">
                        <div class="tw-brand-bag">
                            <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.5 14V10.8C13.5 7.59675 16.4101 5 20 5C23.5899 5 26.5 7.59675 26.5 10.8V14" stroke="#eab308" stroke-width="2.8" stroke-linecap="round"/>
                                <rect x="6" y="13" width="28" height="23" rx="5" fill="#facc15"/>
                                <path d="M14.5 21H25.5M20 21V31.5" stroke="#0b1526" stroke-width="3.2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="tw-brand-text">
                            <div class="tw-brand-name text-dark">Trend<span class="tw-brand-yellow-dark">Wear</span></div>
                            <div class="tw-brand-tagline text-muted">STYLE FOR EVERY YOU</div>
                        </div>
                    </a>
                    <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body">
                    <ul class="navbar-nav tw-cat-nav w-100 mb-2 mb-lg-0 align-items-lg-center">

                        <!-- Mobile Only: All Categories -->
                        <li class="nav-item d-lg-none">
                            <a href="#" class="nav-link fw-bold"><i class="bi bi-grid me-2"></i>All Categories</a>
                        </li>

                        <!-- MEN (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu">
                            <a href="#" class="nav-link" id="menDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Men <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="menDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Category Sidebar -->
                                    <div class="men-mega-sidebar">
                                        <a href="#" class="men-side-item active">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                </svg>
                                                <span>Men's Fashion</span>
                                            </span>
                                            <i class="bi bi-chevron-right men-side-arrow"></i>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                </svg>
                                                <span>Top Wear</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M6 2h12l1 20h-5l-2-11-2 11H5L6 2z"></path>
                                                </svg>
                                                <span>Bottom Wear</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M8 3l4 4 4-4h3v18H5V3h3z"></path>
                                                </svg>
                                                <span>Innerwear &amp; Loungewear</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 2L4 7v13h16V7l-8-5z"></path>
                                                    <path d="M12 11v9"></path>
                                                </svg>
                                                <span>Winter Wear</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M6.5 6.5L17.5 17.5"></path>
                                                    <path d="M3 10l7-7 4 4-7 7-4-4z"></path>
                                                    <path d="M14 17l7-7-4-4-7 7 4 4z"></path>
                                                </svg>
                                                <span>Sports &amp; Activewear</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="5" y="2" width="14" height="20" rx="2"></rect>
                                                    <line x1="12" y1="2" x2="12" y2="12"></line>
                                                </svg>
                                                <span>Ethnic Wear</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="7"></circle>
                                                    <polyline points="12 9 12 12 13.5 13.5"></polyline>
                                                </svg>
                                                <span>Accessories</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="7" y="7" width="10" height="15" rx="2"></rect>
                                                    <path d="M10 7V4h4v3"></path>
                                                </svg>
                                                <span>Personal Care</span>
                                            </span>
                                        </a>

                                        <a href="#" class="men-side-item">
                                            <span class="men-side-left">
                                                <i class="bi bi-grid"></i>
                                                <span>All Men's Products</span>
                                            </span>
                                        </a>
                                    </div>

                                    <!-- 2. Center Links + Shop by Occasion -->
                                    <div class="men-mega-center">
                                        <!-- 4 Columns Grid -->
                                        <div class="men-links-grid">
                                            <div class="men-link-col">
                                                <h6 class="men-col-heading">Top Wear</h6>
                                                <ul class="men-col-list">
                                                    <li><a href="#">T-Shirts</a></li>
                                                    <li><a href="#">Casual Shirts</a></li>
                                                    <li><a href="#">Formal Shirts</a></li>
                                                    <li><a href="#">Polos</a></li>
                                                    <li><a href="#">Sweatshirts</a></li>
                                                    <li><a href="#">Hoodies</a></li>
                                                    <li><a href="#">Jackets &amp; Blazers</a></li>
                                                </ul>
                                            </div>

                                            <div class="men-link-col">
                                                <h6 class="men-col-heading">Bottom Wear</h6>
                                                <ul class="men-col-list">
                                                    <li><a href="#">Jeans</a></li>
                                                    <li><a href="#">Casual Trousers</a></li>
                                                    <li><a href="#">Formal Trousers</a></li>
                                                    <li><a href="#">Chinos</a></li>
                                                    <li><a href="#">Shorts</a></li>
                                                    <li><a href="#">Track Pants</a></li>
                                                    <li><a href="#">Cargo Pants</a></li>
                                                </ul>
                                            </div>

                                            <div class="men-link-col">
                                                <h6 class="men-col-heading">Innerwear</h6>
                                                <ul class="men-col-list">
                                                    <li><a href="#">Vests</a></li>
                                                    <li><a href="#">Briefs</a></li>
                                                    <li><a href="#">Boxers</a></li>
                                                    <li><a href="#">Trunks</a></li>
                                                    <li><a href="#">Thermals</a></li>
                                                </ul>
                                            </div>

                                            <div class="men-link-col">
                                                <h6 class="men-col-heading">More</h6>
                                                <ul class="men-col-list">
                                                    <li><a href="#">Sports Wear</a></li>
                                                    <li><a href="#">Ethnic Wear</a></li>
                                                    <li><a href="#">Loungewear</a></li>
                                                    <li><a href="#">Socks</a></li>
                                                    <li><a href="#">Belts</a></li>
                                                    <li><a href="#">Caps &amp; Hats</a></li>
                                                    <li><a href="#">Sunglasses</a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <!-- Shop by Occasion Strip -->
                                        <div class="men-occasion-section">
                                            <h6 class="men-occasion-title">Shop by Occasion</h6>
                                            <div class="men-occasion-grid">
                                                <a href="#" class="men-occasion-card">
                                                    <div class="men-occasion-img-box">
                                                        <img src="https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=240&auto=format&fit=crop&q=80" alt="Office">
                                                    </div>
                                                    <span class="men-occasion-label">Office</span>
                                                </a>

                                                <a href="#" class="men-occasion-card">
                                                    <div class="men-occasion-img-box">
                                                        <img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=240&auto=format&fit=crop&q=80" alt="Casual">
                                                    </div>
                                                    <span class="men-occasion-label">Casual</span>
                                                </a>

                                                <a href="#" class="men-occasion-card">
                                                    <div class="men-occasion-img-box">
                                                        <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=240&auto=format&fit=crop&q=80" alt="Party">
                                                    </div>
                                                    <span class="men-occasion-label">Party</span>
                                                </a>

                                                <a href="#" class="men-occasion-card">
                                                    <div class="men-occasion-img-box">
                                                        <img src="https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=240&auto=format&fit=crop&q=80" alt="Sports">
                                                    </div>
                                                    <span class="men-occasion-label">Sports</span>
                                                </a>

                                                <a href="#" class="men-occasion-card">
                                                    <div class="men-occasion-img-box">
                                                        <img src="https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?w=240&auto=format&fit=crop&q=80" alt="Ethnic">
                                                    </div>
                                                    <span class="men-occasion-label">Ethnic</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 3. Right Promo Banner -->
                                    <div class="men-mega-promo">
                                        <div class="men-promo-banner">
                                            <div class="men-promo-content">
                                                <h3 class="men-promo-heading">Men's<br>Fashion</h3>
                                                <p class="men-promo-sub">Up to</p>
                                                <div class="men-promo-discount">60% Off</div>
                                                <a href="#" class="men-promo-btn">
                                                    Shop Now <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </div>
                                            <img src="https://images.unsplash.com/photo-1617137968427-85924c800a22?w=600&auto=format&fit=crop&q=80" alt="Men's Fashion" class="men-promo-model">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </li>

                        <!-- WOMEN (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu">
                            <a href="#" class="nav-link" id="womenDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Women <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu women-mega-menu" aria-labelledby="womenDropdown">
                                <div class="mega-menu-inner">
                                    
                                    <!-- Column 1: Clothing -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-pink">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Clothing</h6>
                                                <span class="col-subtitle">Express your style</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li><a href="#" class="mega-link-item"><span>Tops</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Dresses</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Jeans</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Trousers</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Skirts</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Jackets</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sweaters & Cardigans</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Hoodies</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-pink-tint">
                                            <img src="https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?w=160&auto=format&fit=crop&q=80" alt="Everyday Essentials" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Everyday Essentials</div>
                                                <div class="mini-card-sub">Comfort meets style <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 2: Footwear -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-purple">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3.5 13h4.5l3-3h5l4 4.5v3.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-4a1 1 0 0 1 .5-1z"></path>
                                                    <path d="M8 13v-2.5"></path>
                                                    <path d="M11 13v-3.5"></path>
                                                    <path d="M14 13v-3.5"></path>
                                                    <path d="M3 17h18"></path>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Footwear</h6>
                                                <span class="col-subtitle">Step into confidence</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li><a href="#" class="mega-link-item"><span>Sneakers</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Heels</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Flats</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sandals</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Boots</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sports Shoes</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-purple-tint">
                                            <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=160&auto=format&fit=crop&q=80" alt="Stylish Footwear" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Stylish Footwear</div>
                                                <div class="mini-card-sub">For every occasion <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 3: Accessories -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-mint">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Accessories</h6>
                                                <span class="col-subtitle">Complete your look</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li><a href="#" class="mega-link-item"><span>Handbags</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Watches</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Jewellery</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sunglasses</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Belts</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Scarves</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-mint-tint">
                                            <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=160&auto=format&fit=crop&q=80" alt="Trendy Accessories" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Trendy Accessories</div>
                                                <div class="mini-card-sub">Add a little extra <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 4: Featured -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-peach">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Featured</h6>
                                                <span class="col-subtitle">Our top picks</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li>
                                                <a href="#" class="mega-link-item">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span>New Arrivals</span>
                                                        <span class="pill-badge pill-badge-new">NEW</span>
                                                    </div>
                                                    <i class="bi bi-arrow-right link-arrow"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="mega-link-item">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span>Best Sellers</span>
                                                        <span class="pill-badge pill-badge-hot">HOT</span>
                                                    </div>
                                                    <i class="bi bi-arrow-right link-arrow"></i>
                                                </a>
                                            </li>
                                            <li><a href="#" class="mega-link-item"><span>Casual Wear</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Party Wear</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sale</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-peach-tint">
                                            <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=160&auto=format&fit=crop&q=80" alt="Up to 50% Off" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Up to 50% Off</div>
                                                <div class="mini-card-sub">Limited time offer <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 5: Right Banner Showcase -->
                                    <div class="mega-col mega-banner-col">
                                        <div class="showcase-banner-card women-banner-card">
                                            <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&auto=format&fit=crop&q=80" alt="Style That Speaks" class="banner-model-img">
                                            <div class="banner-overlay-gradient women-overlay-gradient"></div>
                                            <div class="banner-text-content">
                                                <span class="banner-eyebrow">WOMEN'S COLLECTION</span>
                                                <h3 class="banner-headline">Style<br>That Speaks</h3>
                                                <p class="banner-desc">Trendy. Elegant.<br>Just for You.</p>
                                                <a href="#" class="btn-banner-shop">
                                                    Shop Now <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </li>

                        <!-- KIDS (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu">
                            <a href="#" class="nav-link" id="kidsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Kids <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu kids-mega-menu" aria-labelledby="kidsDropdown">
                                <div class="mega-menu-inner">
                                    
                                    <!-- Column 1: Clothing -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-blue">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Clothing</h6>
                                                <span class="col-subtitle">Playful & comfy</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li><a href="#" class="mega-link-item"><span>T-Shirts & Tops</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Dresses & Frocks</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Jeans & Joggers</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Shorts & Skirts</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Jackets & Hoodies</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Nightwear & Onesies</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Ethnic Wear</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-blue-tint">
                                            <img src="https://images.unsplash.com/photo-1519689680058-324335c77eba?w=160&auto=format&fit=crop&q=80" alt="Comfy Everyday" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Comfy Everyday</div>
                                                <div class="mini-card-sub">Pure cotton comfort <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 2: Footwear -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-yellow">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3.5 13h4.5l3-3h5l4 4.5v3.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-4a1 1 0 0 1 .5-1z"></path>
                                                    <path d="M8 13v-2.5"></path>
                                                    <path d="M11 13v-3.5"></path>
                                                    <path d="M14 13v-3.5"></path>
                                                    <path d="M3 17h18"></path>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Footwear</h6>
                                                <span class="col-subtitle">Tiny steps, big joy</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li><a href="#" class="mega-link-item"><span>Sneakers & Trainers</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>School Shoes</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sandals & Floaters</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Boots</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Flip Flops & Clogs</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Light-Up Shoes</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-yellow-tint">
                                            <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=160&auto=format&fit=crop&q=80" alt="Active Kicks" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Active Kicks</div>
                                                <div class="mini-card-sub">Built for play <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 3: Accessories -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-green">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Accessories</h6>
                                                <span class="col-subtitle">Fun essentials</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li><a href="#" class="mega-link-item"><span>School Bags</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Caps & Hats</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Watches & Bands</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Hair Accessories</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Socks & Gloves</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Water Bottles</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-green-tint">
                                            <img src="https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=160&auto=format&fit=crop&q=80" alt="Cute Backpacks" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Cute Backpacks</div>
                                                <div class="mini-card-sub">School & adventure <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 4: Featured -->
                                    <div class="mega-col">
                                        <div class="mega-col-header">
                                            <div class="header-icon-box icon-circle-orange">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                                </svg>
                                            </div>
                                            <div class="header-text-group">
                                                <h6 class="col-title">Featured</h6>
                                                <span class="col-subtitle">Our top picks</span>
                                            </div>
                                        </div>
                                        <div class="header-accent-line"></div>

                                        <ul class="mega-link-list">
                                            <li>
                                                <a href="#" class="mega-link-item">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span>New Arrivals</span>
                                                        <span class="pill-badge pill-badge-new">NEW</span>
                                                    </div>
                                                    <i class="bi bi-arrow-right link-arrow"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="mega-link-item">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span>Best Sellers</span>
                                                        <span class="pill-badge pill-badge-hot">HOT</span>
                                                    </div>
                                                    <i class="bi bi-arrow-right link-arrow"></i>
                                                </a>
                                            </li>
                                            <li><a href="#" class="mega-link-item"><span>Cartoon & Heroes</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Party Wear</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                            <li><a href="#" class="mega-link-item"><span>Sale</span><i class="bi bi-arrow-right link-arrow"></i></a></li>
                                        </ul>

                                        <a href="#" class="mini-promo-card card-orange-tint">
                                            <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=160&auto=format&fit=crop&q=80" alt="Up to 50% Off" class="mini-card-img">
                                            <div class="mini-card-info">
                                                <div class="mini-card-title">Up to 50% Off</div>
                                                <div class="mini-card-sub">Limited time offer <i class="bi bi-arrow-right"></i></div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Column 5: Right Banner Showcase -->
                                    <div class="mega-col mega-banner-col">
                                        <div class="showcase-banner-card kids-banner-card">
                                            <img src="{{ asset('assets/img/collections/kids-collection.png') }}" alt="Playful & Bright" class="banner-model-img">
                                            <div class="banner-overlay-gradient kids-overlay-gradient"></div>
                                            <div class="banner-text-content">
                                                <span class="banner-eyebrow">KIDS' COLLECTION</span>
                                                <h3 class="banner-headline">Playful<br>& Bright</h3>
                                                <p class="banner-desc">Made for Comfort.<br>Ready for Fun.</p>
                                                <a href="#" class="btn-banner-shop">
                                                    Shop Now <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </li>

                        <!-- OTHER CATEGORY ITEMS -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">Footwear <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Accessories <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Bags <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Watches <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Beauty <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Home &amp; Living <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Electronics <i class="bi bi-chevron-down dropdown-icon"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">New Arrivals</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link tw-deals-link">Deals <span class="tw-fire-emoji">🔥</span></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>
