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
                <div class="tw-mainbar-left d-flex align-items-center gap-2">
                    <button class="tw-mobile-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                        <i class="bi bi-list"></i>
                    </button>

                    <!-- Brand Logo -->
                    <a class="tw-brand text-decoration-none" href="{{ url('/') }}">
                        <div class="tw-brand-bag">
                            <img src="{{ asset('assets/img/logo-img/logo.png') }}" alt="TrendWear" class="tw-brand-logo">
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

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header tw-offcanvas-header">
                    <a class="tw-brand text-decoration-none" href="{{ url('/') }}">
                        <div class="tw-brand-bag">
                            <img src="{{ asset('assets/img/logo-img/logo.png') }}" alt="TrendWear" class="tw-brand-logo tw-brand-logo--sm">
                        </div>
                        <div class="tw-brand-text">
                            <div class="tw-brand-name">Trend<span class="tw-brand-yellow">Wear</span></div>
                            <div class="tw-brand-tagline">STYLE FOR EVERY YOU</div>
                        </div>
                    </a>
                    <button type="button" class="btn-close btn-close-white text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body">
                    <ul class="navbar-nav tw-cat-nav w-100 mb-2 mb-lg-0 align-items-lg-center">

                        <!-- Mobile Only: All Categories -->
                        <li class="nav-item d-lg-none">
                            <a href="#" class="nav-link fw-bold"><i class="bi bi-grid me-2"></i>All Categories</a>
                        </li>

                        <!-- MEN (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="menDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Men <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="menDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="{{ asset('assets/img/mega-menu/men-fashion-model.webp') }}"
                                             alt="Men's Fashion"
                                             class="men-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Men's Fashion</h3>
                                            <div class="men-promo-left-offer">Up to 40% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <!-- Column 1: Topwear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Topwear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">T-Shirts</a></li>
                                                <li><a href="#">Shirts</a></li>
                                                <li><a href="#">Polos</a></li>
                                                <li><a href="#">Sweatshirts</a></li>
                                                <li><a href="#">Hoodies</a></li>
                                                <li><a href="#">Jackets</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 2: Bottomwear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M6 2h12l1.2 20H14l-2-10-2 10H4.8L6 2z"></path>
                                                        <line x1="6" y1="6" x2="18" y2="6"></line>
                                                        <line x1="12" y1="2" x2="12" y2="8"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Bottomwear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Jeans</a></li>
                                                <li><a href="#">Trousers</a></li>
                                                <li><a href="#">Track Pants</a></li>
                                                <li><a href="#">Cargos</a></li>
                                                <li><a href="#">Shorts</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 3: Innerwear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 6h18v4c-2.5 0-5 2.5-6.5 6.5a1.5 1.5 0 0 1-1.4 1h-2.2a1.5 1.5 0 0 1-1.4-1C8 12.5 5.5 10 3 10V6z"></path>
                                                        <line x1="3" y1="9" x2="21" y2="9"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Innerwear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Briefs</a></li>
                                                <li><a href="#">Trunks</a></li>
                                                <li><a href="#">Vests</a></li>
                                                <li><a href="#">Thermals</a></li>
                                                <li><a href="#">Socks</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 4: Ethnic Wear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 3h6l4 3.5-1.5 4.5-1.5-.5V21H8V10.5l-1.5.5L5 6.5 9 3z"></path>
                                                        <path d="M12 3v9"></path>
                                                        <path d="M9.5 3.5L12 6l2.5-2.5"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Ethnic Wear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Kurtas</a></li>
                                                <li><a href="#">Kurta Sets</a></li>
                                                <li><a href="#">Nehru Jackets</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 5: Sports & Active -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 16.5c0-1 .5-1.8 1.5-2.1l3.2-1 2.8-4.2c.5-.7 1.5-.8 2.1-.2 1.1 1 2.6 1.5 4.4 1.5h1.2c1 0 1.8.8 1.8 1.8v2.2c0 1.7-1.3 3-3 3H4.5A1.5 1.5 0 0 1 3 16.5z"></path>
                                                        <line x1="3.5" y1="15.5" x2="19.5" y2="15.5"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Sports &amp; Active</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Sports T-Shirts</a></li>
                                                <li><a href="#">Track Suits</a></li>
                                                <li><a href="#">Active Shorts</a></li>
                                                <li><a href="#">Sports Shoes</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>For Men</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="{{ asset('assets/img/mega-menu/men-new-arrival-shoe.webp') }}"
                                                 alt="New Arrivals For Men"
                                                 class="men-promo-right-shoe"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- WOMEN (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="womenDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Women <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="womenDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&auto=format&fit=crop&q=80"
                                             alt="Women's Fashion"
                                             class="men-promo-left-img women-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Women's Fashion</h3>
                                            <div class="men-promo-left-offer">Up to 40% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <!-- Column 1: Western Wear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Western Wear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Tops</a></li>
                                                <li><a href="#">Dresses</a></li>
                                                <li><a href="#">Jeans</a></li>
                                                <li><a href="#">Trousers</a></li>
                                                <li><a href="#">Skirts</a></li>
                                                <li><a href="#">Jackets</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 2: Ethnic Wear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 3h6l4 3.5-1.5 4.5-1.5-.5V21H8V10.5l-1.5.5L5 6.5 9 3z"></path>
                                                        <path d="M12 3v9"></path>
                                                        <path d="M9.5 3.5L12 6l2.5-2.5"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Ethnic Wear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Kurtas &amp; Kurtis</a></li>
                                                <li><a href="#">Sarees</a></li>
                                                <li><a href="#">Salwar Suits</a></li>
                                                <li><a href="#">Lehengas</a></li>
                                                <li><a href="#">Ethnic Sets</a></li>
                                                <li><a href="#">Dupattas</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 3: Winter & Lounge -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2v20"></path>
                                                        <path d="m17 7-5 5-5-5"></path>
                                                        <path d="m17 17-5-5-5 5"></path>
                                                        <path d="M2 12h20"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Winter &amp; Lounge</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Sweaters</a></li>
                                                <li><a href="#">Cardigans</a></li>
                                                <li><a href="#">Hoodies</a></li>
                                                <li><a href="#">Nightwear</a></li>
                                                <li><a href="#">Loungewear</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 4: Footwear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 16.5c0-1 .5-1.8 1.5-2.1l3.2-1 2.8-4.2c.5-.7 1.5-.8 2.1-.2 1.1 1 2.6 1.5 4.4 1.5h1.2c1 0 1.8.8 1.8 1.8v2.2c0 1.7-1.3 3-3 3H4.5A1.5 1.5 0 0 1 3 16.5z"></path>
                                                        <line x1="3.5" y1="15.5" x2="19.5" y2="15.5"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Footwear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Sneakers</a></li>
                                                <li><a href="#">Heels</a></li>
                                                <li><a href="#">Flats</a></li>
                                                <li><a href="#">Sandals</a></li>
                                                <li><a href="#">Boots</a></li>
                                                <li><a href="#">Sports Shoes</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 5: Accessories -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Accessories</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Handbags</a></li>
                                                <li><a href="#">Watches</a></li>
                                                <li><a href="#">Jewellery</a></li>
                                                <li><a href="#">Sunglasses</a></li>
                                                <li><a href="#">Belts</a></li>
                                                <li><a href="#">Scarves</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>For Women</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&auto=format&fit=crop&q=80"
                                                 alt="New Arrivals For Women"
                                                 class="women-promo-right-thumb"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- KIDS (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="kidsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Kids <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="kidsDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="{{ asset('assets/img/banner-image/Banner2.png') }}"
                                             alt="Kids' Fashion"
                                             class="men-promo-left-img kids-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Kids' Fashion</h3>
                                            <div class="men-promo-left-offer">Up to 35% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <!-- Column 1: Boys Clothing -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Boys Clothing</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">T-Shirts &amp; Polos</a></li>
                                                <li><a href="#">Shirts</a></li>
                                                <li><a href="#">Jeans &amp; Joggers</a></li>
                                                <li><a href="#">Shorts</a></li>
                                                <li><a href="#">Hoodies &amp; Jackets</a></li>
                                                <li><a href="#">Ethnic Wear</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 2: Girls Clothing -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 3h6l4 3.5-1.5 4.5-1.5-.5V21H8V10.5l-1.5.5L5 6.5 9 3z"></path>
                                                        <path d="M12 3v9"></path>
                                                        <path d="M9.5 3.5L12 6l2.5-2.5"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Girls Clothing</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Dresses &amp; Frocks</a></li>
                                                <li><a href="#">Tops &amp; Tees</a></li>
                                                <li><a href="#">Skirts &amp; Shorts</a></li>
                                                <li><a href="#">Jeans &amp; Leggings</a></li>
                                                <li><a href="#">Sweaters &amp; Jackets</a></li>
                                                <li><a href="#">Ethnic Wear</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 3: Infants & Lounge -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="9"></circle>
                                                        <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                                                        <line x1="9" y1="9" x2="9.01" y2="9"></line>
                                                        <line x1="15" y1="9" x2="15.01" y2="9"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Infants &amp; Lounge</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Onesies &amp; Rompers</a></li>
                                                <li><a href="#">Nightwear Sets</a></li>
                                                <li><a href="#">Cotton Combos</a></li>
                                                <li><a href="#">Sweatshirts</a></li>
                                                <li><a href="#">Winter Wear</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 4: Footwear -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 16.5c0-1 .5-1.8 1.5-2.1l3.2-1 2.8-4.2c.5-.7 1.5-.8 2.1-.2 1.1 1 2.6 1.5 4.4 1.5h1.2c1 0 1.8.8 1.8 1.8v2.2c0 1.7-1.3 3-3 3H4.5A1.5 1.5 0 0 1 3 16.5z"></path>
                                                        <line x1="3.5" y1="15.5" x2="19.5" y2="15.5"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Footwear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Sneakers &amp; Trainers</a></li>
                                                <li><a href="#">School Shoes</a></li>
                                                <li><a href="#">Sandals &amp; Floaters</a></li>
                                                <li><a href="#">Boots</a></li>
                                                <li><a href="#">Flip Flops &amp; Clogs</a></li>
                                                <li><a href="#">Light-Up Shoes</a></li>
                                            </ul>
                                        </div>

                                        <!-- Column 5: Accessories -->
                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Accessories</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">School Bags</a></li>
                                                <li><a href="#">Caps &amp; Hats</a></li>
                                                <li><a href="#">Watches &amp; Bands</a></li>
                                                <li><a href="#">Hair Accessories</a></li>
                                                <li><a href="#">Socks &amp; Gloves</a></li>
                                                <li><a href="#">Water Bottles</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>For Kids</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=400&auto=format&fit=crop&q=80"
                                                 alt="New Arrivals For Kids"
                                                 class="women-promo-right-thumb"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- FOOTWEAR (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="footwearDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Footwear <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="footwearDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600&auto=format&fit=crop&q=80"
                                             alt="Footwear Collection"
                                             class="men-promo-left-img women-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Footwear Edit</h3>
                                            <div class="men-promo-left-offer">Up to 45% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 16.5c0-1 .5-1.8 1.5-2.1l3.2-1 2.8-4.2c.5-.7 1.5-.8 2.1-.2 1.1 1 2.6 1.5 4.4 1.5h1.2c1 0 1.8.8 1.8 1.8v2.2c0 1.7-1.3 3-3 3H4.5A1.5 1.5 0 0 1 3 16.5z"></path>
                                                        <line x1="3.5" y1="15.5" x2="19.5" y2="15.5"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Men's Shoes</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Sneakers</a></li>
                                                <li><a href="#">Running Shoes</a></li>
                                                <li><a href="#">Casual Shoes</a></li>
                                                <li><a href="#">Formal Shoes</a></li>
                                                <li><a href="#">Loafers</a></li>
                                                <li><a href="#">Sandals</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 17h18"></path>
                                                        <path d="M4 17l2-9 4 4 5-2 5 5v2"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Women's Shoes</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Heels</a></li>
                                                <li><a href="#">Flats</a></li>
                                                <li><a href="#">Sneakers</a></li>
                                                <li><a href="#">Wedges</a></li>
                                                <li><a href="#">Boots</a></li>
                                                <li><a href="#">Ethnic Juttis</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="9"></circle>
                                                        <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                                                        <line x1="9" y1="9" x2="9.01" y2="9"></line>
                                                        <line x1="15" y1="9" x2="15.01" y2="9"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Kids' Shoes</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">School Shoes</a></li>
                                                <li><a href="#">Kids Sneakers</a></li>
                                                <li><a href="#">Sandals &amp; Floaters</a></li>
                                                <li><a href="#">Clogs &amp; Sliders</a></li>
                                                <li><a href="#">Light-Up Shoes</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Sports &amp; Active</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Running</a></li>
                                                <li><a href="#">Gym &amp; Training</a></li>
                                                <li><a href="#">Football Studs</a></li>
                                                <li><a href="#">Trekking Boots</a></li>
                                                <li><a href="#">Court Shoes</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Shoe Care</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Ankle Socks</a></li>
                                                <li><a href="#">Comfort Insoles</a></li>
                                                <li><a href="#">Shoe Cleaners</a></li>
                                                <li><a href="#">Shoe Laces</a></li>
                                                <li><a href="#">Flip Flops</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>In Footwear</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="{{ asset('assets/img/mega-menu/men-new-arrival-shoe.webp') }}"
                                                 alt="New Arrivals In Footwear"
                                                 class="men-promo-right-shoe"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- ACCESSORIES (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="accessoriesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Accessories <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="accessoriesDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=600&auto=format&fit=crop&q=80"
                                             alt="Style Accessories"
                                             class="men-promo-left-img women-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Style Accessories</h3>
                                            <div class="men-promo-left-offer">Up to 40% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="6" cy="14" r="4"></circle>
                                                        <circle cx="18" cy="14" r="4"></circle>
                                                        <path d="M10 14h4"></path>
                                                        <path d="M2 14h0"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Eyewear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Aviator Shades</a></li>
                                                <li><a href="#">Wayfarers</a></li>
                                                <li><a href="#">Polarized Sunglasses</a></li>
                                                <li><a href="#">Blue-Light Glasses</a></li>
                                                <li><a href="#">Eyeglass Frames</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <polygon points="6 3 18 3 22 9 12 22 2 9 6 3"></polygon>
                                                        <line x1="2" y1="9" x2="22" y2="9"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Jewellery</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Necklaces &amp; Chains</a></li>
                                                <li><a href="#">Earrings</a></li>
                                                <li><a href="#">Bracelets</a></li>
                                                <li><a href="#">Rings</a></li>
                                                <li><a href="#">Anklets</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 15a9 9 0 0 1 18 0"></path>
                                                        <path d="M2 15h20"></path>
                                                        <path d="M5 15l-2 3h18l-2-3"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Headwear</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Baseball Caps</a></li>
                                                <li><a href="#">Beanies</a></li>
                                                <li><a href="#">Bucket Hats</a></li>
                                                <li><a href="#">Sun Hats</a></li>
                                                <li><a href="#">Bandanas</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                                        <circle cx="16" cy="12" r="1.5"></circle>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Wallets &amp; Belts</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Leather Wallets</a></li>
                                                <li><a href="#">Card Holders</a></li>
                                                <li><a href="#">Formal Belts</a></li>
                                                <li><a href="#">Casual Belts</a></li>
                                                <li><a href="#">Gift Combos</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20 12v10H4V12"></path>
                                                        <path d="M2 7h20v5H2z"></path>
                                                        <path d="M12 22V7"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Scarves &amp; More</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Stoles &amp; Scarves</a></li>
                                                <li><a href="#">Ties &amp; Bowties</a></li>
                                                <li><a href="#">Hair Accessories</a></li>
                                                <li><a href="#">Socks</a></li>
                                                <li><a href="#">Keychains</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>Accessories</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&auto=format&fit=crop&q=80"
                                                 alt="New Arrivals In Accessories"
                                                 class="women-promo-right-thumb"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- BAGS (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="bagsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Bags <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="bagsDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&auto=format&fit=crop&q=80"
                                             alt="Bags and Luggage"
                                             class="men-promo-left-img women-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Bags &amp; Luggage</h3>
                                            <div class="men-promo-left-offer">Up to 50% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Women's Bags</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Tote Bags</a></li>
                                                <li><a href="#">Sling Bags</a></li>
                                                <li><a href="#">Clutches</a></li>
                                                <li><a href="#">Shoulder Bags</a></li>
                                                <li><a href="#">Satchels</a></li>
                                                <li><a href="#">Potli Bags</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10z"></path>
                                                        <path d="M9 6V4a3 3 0 0 1 6 0v2"></path>
                                                        <line x1="8" y1="14" x2="16" y2="14"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Backpacks</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Laptop Backpacks</a></li>
                                                <li><a href="#">College Bags</a></li>
                                                <li><a href="#">School Bags</a></li>
                                                <li><a href="#">Anti-Theft Bags</a></li>
                                                <li><a href="#">Mini Backpacks</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                                                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Men's Bags</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Messenger Bags</a></li>
                                                <li><a href="#">Office Briefcases</a></li>
                                                <li><a href="#">Crossbody Bags</a></li>
                                                <li><a href="#">Gym Duffels</a></li>
                                                <li><a href="#">Waist Pouches</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="5" y="6" width="14" height="15" rx="2"></rect>
                                                        <path d="M9 6V3h6v3"></path>
                                                        <line x1="9" y1="21" x2="9" y2="23"></line>
                                                        <line x1="15" y1="21" x2="15" y2="23"></line>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Travel &amp; Luggage</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Cabin Trolleys</a></li>
                                                <li><a href="#">Suitcases</a></li>
                                                <li><a href="#">Weekender Bags</a></li>
                                                <li><a href="#">Travel Organizers</a></li>
                                                <li><a href="#">Passport Holders</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                                        <path d="M2 10h20"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Pouches &amp; Wallets</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Bi-Fold Wallets</a></li>
                                                <li><a href="#">Zip Wallets</a></li>
                                                <li><a href="#">Cosmetic Pouches</a></li>
                                                <li><a href="#">Coin Purses</a></li>
                                                <li><a href="#">Card Cases</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>In Bags</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&auto=format&fit=crop&q=80"
                                                 alt="New Arrivals In Bags"
                                                 class="women-promo-right-thumb"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- WATCHES (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="watchesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Watches <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="watchesDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80"
                                             alt="Luxury Watches"
                                             class="men-promo-left-img women-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Watch Collection</h3>
                                            <div class="men-promo-left-offer">Up to 35% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="6"></circle>
                                                        <polyline points="12 9 12 12 14 13"></polyline>
                                                        <path d="M9.5 2h5l.5 4h-6l.5-4z"></path>
                                                        <path d="M9.5 22h5l.5-4h-6l.5 4z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Men's Watches</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Analog Watches</a></li>
                                                <li><a href="#">Chronograph</a></li>
                                                <li><a href="#">Leather Strap</a></li>
                                                <li><a href="#">Metal Bracelet</a></li>
                                                <li><a href="#">Minimalist</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="7"></circle>
                                                        <polyline points="12 8 12 12 15 12"></polyline>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Women's Watches</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Rose Gold</a></li>
                                                <li><a href="#">Bracelet Watches</a></li>
                                                <li><a href="#">Petite Dials</a></li>
                                                <li><a href="#">Ceramic Watches</a></li>
                                                <li><a href="#">Gift Sets</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="6" y="6" width="12" height="12" rx="3"></rect>
                                                        <path d="M9 6V3h6v3"></path>
                                                        <path d="M9 18v3h6v-3"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Smartwatches</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">AMOLED Calling</a></li>
                                                <li><a href="#">Fitness Trackers</a></li>
                                                <li><a href="#">Sports GPS</a></li>
                                                <li><a href="#">Kids Smartwatches</a></li>
                                                <li><a href="#">Hybrid Watches</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">By Style</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Formal Watches</a></li>
                                                <li><a href="#">Casual Daily</a></li>
                                                <li><a href="#">Luxury Editions</a></li>
                                                <li><a href="#">Sports Digital</a></li>
                                                <li><a href="#">Couple Sets</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Straps &amp; Care</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Leather Straps</a></li>
                                                <li><a href="#">Silicone Bands</a></li>
                                                <li><a href="#">Mesh Straps</a></li>
                                                <li><a href="#">Watch Boxes</a></li>
                                                <li><a href="#">Watch Cleaners</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>In Watches</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&auto=format&fit=crop&q=80"
                                                 alt="New Arrivals In Watches"
                                                 class="women-promo-right-thumb"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- BEAUTY (MEGA MENU) -->
                        <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                            <a href="#" class="nav-link" id="beautyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Beauty <i class="bi bi-chevron-down dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="beautyDropdown">
                                <div class="men-mega-layout">

                                    <!-- 1. Left Promo Banner Card -->
                                    <div class="men-promo-left-card">
                                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=600&auto=format&fit=crop&q=80"
                                             alt="Beauty and Care"
                                             class="men-promo-left-img women-promo-left-img"
                                             loading="lazy">
                                        <div class="men-promo-left-scrim" aria-hidden="true"></div>
                                        <div class="men-promo-left-content">
                                            <h3 class="men-promo-left-title">Beauty &amp; Care</h3>
                                            <div class="men-promo-left-offer">Up to 40% OFF</div>
                                            <a href="{{ route('trending.products') }}" class="men-promo-left-btn">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- 2. Five Category Columns -->
                                    <div class="men-mega-columns">

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8l-6.2 4.5 2.4-7.4L2 9.4h7.6L12 2z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Makeup</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Lipsticks</a></li>
                                                <li><a href="#">Foundation</a></li>
                                                <li><a href="#">Eyeliners &amp; Kajal</a></li>
                                                <li><a href="#">Mascara</a></li>
                                                <li><a href="#">Compact Powder</a></li>
                                                <li><a href="#">Makeup Brushes</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Skincare</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Face Wash</a></li>
                                                <li><a href="#">Moisturizers</a></li>
                                                <li><a href="#">Face Serums</a></li>
                                                <li><a href="#">Sunscreens</a></li>
                                                <li><a href="#">Sheet Masks</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M7 21h10"></path>
                                                        <path d="M12 21V7"></path>
                                                        <path d="M12 7a5 5 0 0 0-5-5"></path>
                                                        <path d="M12 7a5 5 0 0 1 5-5"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Haircare</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Shampoos</a></li>
                                                <li><a href="#">Conditioners</a></li>
                                                <li><a href="#">Hair Oils</a></li>
                                                <li><a href="#">Hair Serums</a></li>
                                                <li><a href="#">Styling Tools</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="7" y="9" width="10" height="12" rx="2"></rect>
                                                        <path d="M10 9V6h4v3"></path>
                                                        <path d="M9 3h6"></path>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Fragrances</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Perfumes (EDP)</a></li>
                                                <li><a href="#">Body Mists</a></li>
                                                <li><a href="#">Deodorants</a></li>
                                                <li><a href="#">Luxury Scents</a></li>
                                                <li><a href="#">Gift Sets</a></li>
                                            </ul>
                                        </div>

                                        <div class="men-cat-col">
                                            <div class="men-cat-head">
                                                <span class="men-cat-icon" aria-hidden="true">
                                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </span>
                                                <h6 class="men-col-heading">Men's Grooming</h6>
                                            </div>
                                            <ul class="men-col-list">
                                                <li><a href="#">Beard Oils</a></li>
                                                <li><a href="#">Face Scrubs</a></li>
                                                <li><a href="#">Trimmers</a></li>
                                                <li><a href="#">Shaving Kits</a></li>
                                                <li><a href="#">Grooming Combos</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                    <!-- 3. Right New Arrivals Promo Card -->
                                    <a href="{{ route('trending.products') }}" class="men-promo-right-card">
                                        <div class="men-promo-right-accent" aria-hidden="true"></div>
                                        <div class="men-promo-right-header">
                                            <h3 class="men-promo-right-title">New Arrivals<br>In Beauty</h3>
                                        </div>

                                        <div class="men-promo-right-stage">
                                            <div class="men-promo-pedestal" aria-hidden="true"></div>
                                            <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400&auto=format&fit=crop&q=80"
                                                 alt="New Arrivals In Beauty"
                                                 class="women-promo-right-thumb"
                                                 loading="lazy">
                                        </div>

                                        <span class="men-promo-right-arrow" aria-hidden="true">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>

                                </div>
                            </div>
                        </li>

                        <!-- DIRECT NAV LINKS -->
                        <li class="nav-item">
                            <a href="{{ route('trending.products') }}" class="nav-link">New Arrivals</a>
                        </li>
                        <li class="nav-item">
                            <a href="#deals-of-the-week" class="nav-link tw-deals-link">Deals <span class="tw-fire-emoji">🔥</span></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>
