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

                        @foreach ($headerCategories ?? [] as $category)
                            @if ($category->subCategories->isNotEmpty())
                                <!-- {{ $category->display_name }} (MEGA MENU) -->
                                <li class="nav-item dropdown has-megamenu tw-men-megamenu-item">
                                    <a href="{{ route('category.products', $category->slug) }}"
                                       class="nav-link"
                                       id="categoryDropdown{{ $category->id }}"
                                       role="button"
                                       data-bs-toggle="dropdown"
                                       aria-expanded="false">
                                        {{ $category->display_name }} <i class="bi bi-chevron-down dropdown-icon"></i>
                                    </a>
                                    <div class="dropdown-menu mega-menu modern-light-menu men-fashion-megamenu" aria-labelledby="categoryDropdown{{ $category->id }}">
                                        <div class="men-mega-layout">

                                            <!-- SubCategories & ChildCategories Columns -->
                                            @php
                                                $megaColCount = min(max($category->subCategories->count(), 1), 5);
                                            @endphp
                                            <div class="men-mega-columns" style="--mega-cols: {{ $megaColCount }};">
                                                @foreach ($category->subCategories as $subCategory)
                                                    <div class="men-cat-col">
                                                        <div class="men-cat-head">
                                                            @if ($subCategory->display_image_url)
                                                                <span class="men-cat-icon" aria-hidden="true">
                                                                    <img src="{{ $subCategory->display_image_url }}"
                                                                         alt="{{ $subCategory->display_name }}"
                                                                         class="men-cat-icon-img"
                                                                         loading="lazy">
                                                                </span>
                                                            @endif
                                                            <h6 class="men-col-heading">
                                                                <a href="{{ route('category.products', ['slug' => $category->slug, 'subCategorySlug' => $subCategory->slug]) }}" class="text-decoration-none text-reset">
                                                                    {{ $subCategory->display_name }}
                                                                </a>
                                                            </h6>
                                                        </div>

                                                        @if ($subCategory->childCategories->isNotEmpty())
                                                            <ul class="men-col-list">
                                                                @foreach ($subCategory->childCategories as $childCategory)
                                                                    <li>
                                                                        <a href="{{ route('category.products', ['slug' => $category->slug, 'subCategorySlug' => $subCategory->slug, 'childCategorySlug' => $childCategory->slug]) }}">
                                                                            {{ $childCategory->display_name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>
                                    </div>
                                </li>
                            @else
                                <!-- {{ $category->display_name }} (NO SUBCATEGORIES - DIRECT LINK) -->
                                <li class="nav-item">
                                    <a href="{{ route('category.products', $category->slug) }}" class="nav-link">
                                        {{ $category->display_name }}
                                    </a>
                                </li>
                            @endif
                        @endforeach

                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>
