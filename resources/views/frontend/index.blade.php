@extends('frontend.layouts.FrontendLayout')

@section('content')

<div class="home">
    <!-- Hero Banner Carousel Section -->
    <section class="hero-carousel-section" aria-label="Featured fashion banners">
        <div id="heroBannerCarousel"
             class="carousel slide tw-hero-carousel"
             data-bs-ride="carousel"
             data-bs-interval="5000"
             data-bs-pause="hover"
             data-bs-touch="true">

            <!-- Carousel Slides -->
            <div class="carousel-inner">

                <!-- Slide 1: Men's Fashion -->
                <div class="carousel-item active">
                    <div class="tw-hero-slide">
                        <img src="{{ asset('assets/img/banner-image/banner3.png') }}"
                             alt="New Season Arrivals - Men's Fashion"
                             class="tw-hero-bg-img"
                             style="object-position: center 15%;"
                             loading="eager">

                        <div class="tw-hero-scrim" aria-hidden="true"></div>

                        <div class="tw-hero-overlay">
                            <div class="tw-hero-content">
                                <span class="tw-hero-eyebrow">NEW SEASON ARRIVALS</span>
                                <h1 class="tw-hero-heading">
                                    <span class="tw-hero-title-main">Upgrade Your</span>
                                    <span class="tw-hero-title-accent-row">
                                        <span class="tw-hero-title-accent">Style</span>
                                        <svg class="tw-hero-swoosh" viewBox="0 0 180 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M2 20 C 55 4, 120 3, 176 15 C 122 9, 58 12, 2 24 Z" fill="#facc15"/>
                                        </svg>
                                    </span>
                                </h1>
                                <p class="tw-hero-subtitle">Discover the latest trends in Men's Fashion</p>
                                <div class="tw-hero-cta-row">
                                    <a href="#men-collection" class="tw-hero-cta">
                                        <span>Shop Now</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="tw-hero-offer-card">
                                <div class="tw-offer-crown" aria-hidden="true">
                                    <i class="fa-solid fa-crown"></i>
                                </div>
                                <span class="tw-offer-prefix">Up to</span>
                                <div class="tw-offer-figure">
                                    <span class="tw-offer-num">50</span>
                                    <span class="tw-offer-meta">
                                        <span class="tw-offer-percent">%</span>
                                        <span class="tw-offer-off">OFF</span>
                                    </span>
                                </div>
                                <span class="tw-offer-sub">On Selected Styles</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Women's Collection -->
                <div class="carousel-item">
                    <div class="tw-hero-slide">
                        <img src="{{ asset('assets/img/banner-image/Banner1.png') }}"
                             alt="Women's Collection - Trending Fashion"
                             class="tw-hero-bg-img"
                             style="object-position: center 12%;"
                             loading="lazy">

                        <div class="tw-hero-scrim" aria-hidden="true"></div>

                        <div class="tw-hero-overlay">
                            <div class="tw-hero-content">
                                <span class="tw-hero-eyebrow">WOMEN'S COLLECTION</span>
                                <h2 class="tw-hero-heading">
                                    <span class="tw-hero-title-main">Elevate Your</span>
                                    <span class="tw-hero-title-accent-row">
                                        <span class="tw-hero-title-accent">Look</span>
                                        <svg class="tw-hero-swoosh" viewBox="0 0 180 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M2 20 C 55 4, 120 3, 176 15 C 122 9, 58 12, 2 24 Z" fill="#facc15"/>
                                        </svg>
                                    </span>
                                </h2>
                                <p class="tw-hero-subtitle">Discover the latest trends in Women's Fashion</p>
                                <div class="tw-hero-cta-row">
                                    <a href="#women-collection" class="tw-hero-cta">
                                        <span>Shop Now</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="tw-hero-offer-card">
                                <div class="tw-offer-crown" aria-hidden="true">
                                    <i class="fa-solid fa-crown"></i>
                                </div>
                                <span class="tw-offer-prefix">Up to</span>
                                <div class="tw-offer-figure">
                                    <span class="tw-offer-num">40</span>
                                    <span class="tw-offer-meta">
                                        <span class="tw-offer-percent">%</span>
                                        <span class="tw-offer-off">OFF</span>
                                    </span>
                                </div>
                                <span class="tw-offer-sub">On New Arrivals</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Kids' Edition -->
                <div class="carousel-item">
                    <div class="tw-hero-slide">
                        <img src="{{ asset('assets/img/banner-image/Banner2.png') }}"
                             alt="Kids' Fashion - Playful & Trendy Styles"
                             class="tw-hero-bg-img"
                             style="object-position: center 15%;"
                             loading="lazy">

                        <div class="tw-hero-scrim" aria-hidden="true"></div>

                        <div class="tw-hero-overlay">
                            <div class="tw-hero-content">
                                <span class="tw-hero-eyebrow">KIDS' EDITION</span>
                                <h2 class="tw-hero-heading">
                                    <span class="tw-hero-title-main">Little Stars</span>
                                    <span class="tw-hero-title-accent-row">
                                        <span class="tw-hero-title-accent">Big Style</span>
                                        <svg class="tw-hero-swoosh" viewBox="0 0 180 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M2 20 C 55 4, 120 3, 176 15 C 122 9, 58 12, 2 24 Z" fill="#facc15"/>
                                        </svg>
                                    </span>
                                </h2>
                                <p class="tw-hero-subtitle">Discover the latest trends in Kids' Fashion</p>
                                <div class="tw-hero-cta-row">
                                    <a href="#kids-collection" class="tw-hero-cta">
                                        <span>Shop Now</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="tw-hero-offer-card">
                                <div class="tw-offer-crown" aria-hidden="true">
                                    <i class="fa-solid fa-crown"></i>
                                </div>
                                <span class="tw-offer-prefix">Up to</span>
                                <div class="tw-offer-figure">
                                    <span class="tw-offer-num">35</span>
                                    <span class="tw-offer-meta">
                                        <span class="tw-offer-percent">%</span>
                                        <span class="tw-offer-off">OFF</span>
                                    </span>
                                </div>
                                <span class="tw-offer-sub">On Kids' Styles</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 4: Family Collection -->
                <div class="carousel-item">
                    <div class="tw-hero-slide">
                        <img src="{{ asset('assets/img/banner-image/banner4.png') }}"
                             alt="Family Collection - Style For Everyone"
                             class="tw-hero-bg-img"
                             style="object-position: center 15%;"
                             loading="lazy">

                        <div class="tw-hero-scrim" aria-hidden="true"></div>

                        <div class="tw-hero-overlay">
                            <div class="tw-hero-content">
                                <span class="tw-hero-eyebrow">FAMILY COLLECTION</span>
                                <h2 class="tw-hero-heading">
                                    <span class="tw-hero-title-main">Style For</span>
                                    <span class="tw-hero-title-accent-row">
                                        <span class="tw-hero-title-accent">Everyone</span>
                                        <svg class="tw-hero-swoosh" viewBox="0 0 180 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M2 20 C 55 4, 120 3, 176 15 C 122 9, 58 12, 2 24 Z" fill="#facc15"/>
                                        </svg>
                                    </span>
                                </h2>
                                <p class="tw-hero-subtitle">Explore curated fashion for Men, Women &amp; Kids</p>
                                <div class="tw-hero-cta-row">
                                    <a href="#family-collection" class="tw-hero-cta">
                                        <span>Shop Now</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                    <div class="tw-hero-inline-offer">
                                        <i class="fa-solid fa-crown" aria-hidden="true"></i>
                                        <span>Up to <strong>50% OFF</strong> &bull; On Family Combos</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Left / Right Circular Navigation Arrows -->
            <button class="carousel-control-prev tw-hero-nav tw-hero-nav-prev"
                    type="button"
                    data-bs-target="#heroBannerCarousel"
                    data-bs-slide="prev"
                    aria-label="Previous slide">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </button>

            <button class="carousel-control-next tw-hero-nav tw-hero-nav-next"
                    type="button"
                    data-bs-target="#heroBannerCarousel"
                    data-bs-slide="next"
                    aria-label="Next slide">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </button>

            <!-- Bottom Pagination Dots -->
            <div class="carousel-indicators tw-hero-indicators">
                <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>

        </div>
    </section>

    <!-- 2. 5-Item Trust Features Strip -->
    <section class="tw-trust-strip-section" aria-label="Shopping benefits">
        <div class="container-fluid px-2 px-md-3">
            <div class="tw-trust-strip-box">

                <!-- Free Delivery -->
                <div class="tw-trust-col">
                    <div class="tw-trust-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="5" width="14" height="11" rx="1.5"></rect>
                            <path d="M15 9h4.2l2.8 3.2V16h-7V9z"></path>
                            <circle cx="6" cy="17.5" r="2"></circle>
                            <circle cx="18" cy="17.5" r="2"></circle>
                        </svg>
                    </div>
                    <div class="tw-trust-info">
                        <h6>Free Delivery</h6>
                        <p>On Orders Above ₹999</p>
                    </div>
                </div>

                <!-- 100% Original -->
                <div class="tw-trust-col">
                    <div class="tw-trust-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2.5L4.5 5.8v5.5c0 4.9 3.2 9.4 7.5 10.7 4.3-1.3 7.5-5.8 7.5-10.7V5.8L12 2.5z"></path>
                            <path d="M9 12.2l2 2.1 4.2-4.3"></path>
                        </svg>
                    </div>
                    <div class="tw-trust-info">
                        <h6>100% Original</h6>
                        <p>Branded Products</p>
                    </div>
                </div>

                <!-- Easy Returns -->
                <div class="tw-trust-col">
                    <div class="tw-trust-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12a9 9 0 0 0-15.5-6.2"></path>
                            <polyline points="3 4 3 9 8 9"></polyline>
                            <path d="M3 12a9 9 0 0 0 15.5 6.2"></path>
                            <polyline points="21 20 21 15 16 15"></polyline>
                        </svg>
                    </div>
                    <div class="tw-trust-info">
                        <h6>Easy Returns</h6>
                        <p>Within 7 Days</p>
                    </div>
                </div>

                <!-- Secure Payments -->
                <div class="tw-trust-col">
                    <div class="tw-trust-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2.5"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                            <line x1="6" y1="14.5" x2="9" y2="14.5"></line>
                            <line x1="12" y1="14.5" x2="14" y2="14.5"></line>
                        </svg>
                    </div>
                    <div class="tw-trust-info">
                        <h6>Secure Payments</h6>
                        <p>UPI, Cards &amp; Wallets</p>
                    </div>
                </div>

                <!-- 24/7 Support -->
                <div class="tw-trust-col">
                    <div class="tw-trust-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 13v-1a8 8 0 0 1 16 0v1"></path>
                            <rect x="2.5" y="12.5" width="3.5" height="6" rx="1.5"></rect>
                            <rect x="18" y="12.5" width="3.5" height="6" rx="1.5"></rect>
                            <path d="M19.5 18.5v.5a3 3 0 0 1-3 3H13"></path>
                        </svg>
                    </div>
                    <div class="tw-trust-info">
                        <h6>24/7 Support</h6>
                        <p>We're Here to Help</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. Shop by Category Section -->
    @if ($categories->isNotEmpty())
        <section class="categories-section" aria-label="Shop by Category">
            <div class="container-fluid px-2 px-md-3">

                <!-- Header Row -->
                <div class="categories-header">
                    <div class="categories-title-wrap">
                        <h2 class="categories-title">Shop by Category</h2>
                        <span class="categories-yellow-dash" aria-hidden="true"></span>
                    </div>

                    <a href="#all-categories" class="categories-view-all">
                        <span>View All Categories</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <!-- Dynamic Backend Category Cards Grid -->
                <div class="categories-grid">
                    @foreach ($categories as $category)
                        <div class="category-item">
                            <a href="#category-{{ $category->id }}" class="category-link">
                                <div class="category-thumb-box">
                                    <img src="{{ $category->mediaFile->url }}"
                                         alt="{{ $category->name_en }}"
                                         class="category-thumb-img"
                                         loading="lazy">
                                </div>
                                <span class="category-name">{{ $category->name_en }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    @endif

    <!-- 4. Promotional Banners Section (Dynamic from Settings Module) -->
    @if ($banners->isNotEmpty())
        @php
            $shouldAutoScrollBanners = $banners->count() > 3;
            $bannerScrollDuration = max(18, $banners->count() * 6);
        @endphp
        <section class="tw-promo-banners-section" aria-label="Featured Promotions">
            <div class="container-fluid px-2 px-md-3">
                <div @class([
                    'tw-promo-banners-viewport',
                    'is-marquee' => $shouldAutoScrollBanners,
                ]) style="--tw-promo-duration: {{ $bannerScrollDuration }}s;">
                    <div class="tw-promo-banners-marquee">
                        <div class="tw-promo-banners-group">
                            @foreach ($banners as $banner)
                                <article @class([
                                    'tw-promo-banner-card',
                                    'tw-promo-banner-card--product' => $banner->is_wide_image,
                                ])>
                                    <div class="tw-promo-banner-content">
                                        <h3 class="tw-promo-banner-title">{{ app()->getLocale() === 'ar' ? ($banner->text_ar ?: $banner->text_en) : $banner->text_en }}</h3>
                                        <a href="#banner-{{ $banner->id }}" class="tw-promo-banner-btn">
                                            <span>Shop Now</span>
                                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>

                                    @if ($banner->display_image_url)
                                        <div class="tw-promo-banner-media">
                                            <img src="{{ $banner->display_image_url }}"
                                                 alt="{{ $banner->text_en }}"
                                                 class="tw-promo-banner-img"
                                                 loading="lazy">
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>

                        @if ($shouldAutoScrollBanners)
                            <div class="tw-promo-banners-group" aria-hidden="true">
                                @foreach ($banners as $banner)
                                    <article @class([
                                        'tw-promo-banner-card',
                                        'tw-promo-banner-card--product' => $banner->is_wide_image,
                                    ])>
                                        <div class="tw-promo-banner-content">
                                            <h3 class="tw-promo-banner-title">{{ app()->getLocale() === 'ar' ? ($banner->text_ar ?: $banner->text_en) : $banner->text_en }}</h3>
                                            <a href="#banner-{{ $banner->id }}" class="tw-promo-banner-btn" tabindex="-1">
                                                <span>Shop Now</span>
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>

                                        @if ($banner->display_image_url)
                                            <div class="tw-promo-banner-media">
                                                <img src="{{ $banner->display_image_url }}"
                                                     alt=""
                                                     class="tw-promo-banner-img"
                                                     loading="lazy">
                                            </div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif
</div>

@endsection
