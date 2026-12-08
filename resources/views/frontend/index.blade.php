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

    <!-- 4. Suggested for You Section (Static HTML + Bootstrap + CSS UI) -->
    <section class="tw-tp-section tw-sfy-section" id="suggested-for-you" aria-label="Suggested for You" data-tp-section>
        <div class="container-fluid px-2 px-md-3">

            <!-- Header Row -->
            <div class="tw-tp-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="tw-tp-title-wrap d-inline-flex align-items-center gap-2">
                    <h2 class="tw-tp-title mb-0">Suggested for You</h2>
                    <span class="tw-tp-yellow-dash" aria-hidden="true"></span>
                </div>

                <div class="tw-tp-controls d-flex align-items-center gap-2">
                    <a href="#suggested-for-you" class="tw-tp-view-all text-decoration-none">
                        <span>View All Products</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>

                    <div class="tw-tp-nav-group d-none" data-tp-nav-group>
                        <button type="button"
                                class="tw-tp-nav-btn"
                                data-tp-prev
                                aria-label="Previous suggested products">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button"
                                class="tw-tp-nav-btn"
                                data-tp-next
                                aria-label="Next suggested products">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Horizontal Track -->
            <div class="tw-tp-track" data-tp-track>
                <div class="tw-tp-grid" data-tp-grid>

                    <!-- Product 1 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-37%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Street Runner Sneakers to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-1" class="tw-tp-img-link tw-sfy-img-link" aria-label="Street Runner Sneakers">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=400&auto=format&fit=crop&q=80" alt="Street Runner Sneakers" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Street Runner Sneakers">
                                <a href="#suggested-product-1">Street Runner Sneakers</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (240) &bull; Footwear</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,899</span>
                                <span class="tw-tp-old-price">₹2,999</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 2 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Floral Midi Summer Dress to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-2" class="tw-tp-img-link tw-sfy-img-link" aria-label="Floral Midi Summer Dress">
                                <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&auto=format&fit=crop&q=80" alt="Floral Midi Summer Dress" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Floral Midi Summer Dress">
                                <a href="#suggested-product-2">Floral Midi Summer Dress</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.7 (185) &bull; Women</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,499</span>
                                <span class="tw-tp-old-price">₹2,499</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 3 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-37%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Classic Leather Tote Bag to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-3" class="tw-tp-img-link tw-sfy-img-link" aria-label="Classic Leather Tote Bag">
                                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&auto=format&fit=crop&q=80" alt="Classic Leather Tote Bag" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Classic Leather Tote Bag">
                                <a href="#suggested-product-3">Classic Leather Tote Bag</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (310) &bull; Bags</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,199</span>
                                <span class="tw-tp-old-price">₹3,499</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 4 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-38%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Minimalist Analog Watch to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-4" class="tw-tp-img-link tw-sfy-img-link" aria-label="Minimalist Analog Watch">
                                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&auto=format&fit=crop&q=80" alt="Minimalist Analog Watch" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Minimalist Analog Watch">
                                <a href="#suggested-product-4">Minimalist Analog Watch</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (412) &bull; Watches</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,499</span>
                                <span class="tw-tp-old-price">₹3,999</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 5 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Classic Biker Leather Jacket to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-5" class="tw-tp-img-link tw-sfy-img-link" aria-label="Classic Biker Leather Jacket">
                                <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&auto=format&fit=crop&q=80" alt="Classic Biker Leather Jacket" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Classic Biker Leather Jacket">
                                <a href="#suggested-product-5">Classic Biker Leather Jacket</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (168) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹3,299</span>
                                <span class="tw-tp-old-price">₹5,499</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 6 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-44%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Polarized Aviator Sunglasses to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-6" class="tw-tp-img-link tw-sfy-img-link" aria-label="Polarized Aviator Sunglasses">
                                <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&auto=format&fit=crop&q=80" alt="Polarized Aviator Sunglasses" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Polarized Aviator Sunglasses">
                                <a href="#suggested-product-6">Polarized Aviator Sunglasses</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.6 (295) &bull; Accessories</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹999</span>
                                <span class="tw-tp-old-price">₹1,799</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 7 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-42%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Everyday Cotton Oversized Tee to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-7" class="tw-tp-img-link tw-sfy-img-link" aria-label="Everyday Cotton Oversized Tee">
                                <img src="https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?w=400&auto=format&fit=crop&q=80" alt="Everyday Cotton Oversized Tee" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Everyday Cotton Oversized Tee">
                                <a href="#suggested-product-7">Everyday Cotton Oversized Tee</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.7 (520) &bull; Women</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹699</span>
                                <span class="tw-tp-old-price">₹1,199</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 8 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-38%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Slim Fit Indigo Denim Jeans to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-8" class="tw-tp-img-link tw-sfy-img-link" aria-label="Slim Fit Indigo Denim Jeans">
                                <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&auto=format&fit=crop&q=80" alt="Slim Fit Indigo Denim Jeans" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Slim Fit Indigo Denim Jeans">
                                <a href="#suggested-product-8">Slim Fit Indigo Denim Jeans</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (334) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,599</span>
                                <span class="tw-tp-old-price">₹2,599</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 9 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-38%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Urban Court High-Tops to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-9" class="tw-tp-img-link tw-sfy-img-link" aria-label="Urban Court High-Tops">
                                <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=400&auto=format&fit=crop&q=80" alt="Urban Court High-Tops" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Urban Court High-Tops">
                                <a href="#suggested-product-9">Urban Court High-Tops</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.7 (198) &bull; Footwear</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,299</span>
                                <span class="tw-tp-old-price">₹3,699</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 10 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-44%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Embroidered Cotton Cap to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-10" class="tw-tp-img-link tw-sfy-img-link" aria-label="Embroidered Cotton Cap">
                                <img src="https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&auto=format&fit=crop&q=80" alt="Embroidered Cotton Cap" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Embroidered Cotton Cap">
                                <a href="#suggested-product-10">Embroidered Cotton Cap</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.6 (142) &bull; Accessories</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹499</span>
                                <span class="tw-tp-old-price">₹899</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 11 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Essential Crewneck Tees Pack to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-11" class="tw-tp-img-link tw-sfy-img-link" aria-label="Essential Crewneck Tees Pack">
                                <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=400&auto=format&fit=crop&q=80" alt="Essential Crewneck Tees Pack" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Essential Crewneck Tees Pack">
                                <a href="#suggested-product-11">Essential Crewneck Tees Pack</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (276) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,199</span>
                                <span class="tw-tp-old-price">₹1,999</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Product 12 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Kids Pure Cotton Lounge Set to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#suggested-product-12" class="tw-tp-img-link tw-sfy-img-link" aria-label="Kids Pure Cotton Lounge Set">
                                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&auto=format&fit=crop&q=80" alt="Kids Pure Cotton Lounge Set" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Kids Pure Cotton Lounge Set">
                                <a href="#suggested-product-12">Kids Pure Cotton Lounge Set</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (154) &bull; Kids</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹899</span>
                                <span class="tw-tp-old-price">₹1,499</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                </div>
            </div>

        </div>
    </section>

    <!-- 5. Promotional Banners Section (Dynamic from Settings Module) -->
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


    

    <!-- 5. Trending Products Section (Dynamic: trending_product = 1 & featured_product = 1) -->
    @if ($trendingProducts->isNotEmpty())
        <section class="tw-tp-section" id="trending-products" aria-label="Trending Products" data-tp-section>
            <div class="container-fluid px-2 px-md-3">

                <!-- Header Row -->
                <div class="tw-tp-header">
                    <div class="tw-tp-title-wrap">
                        <h2 class="tw-tp-title">Trending Products</h2>
                        <span class="tw-tp-yellow-dash" aria-hidden="true"></span>
                    </div>

                    <div class="tw-tp-controls">
                        <a href="{{ route('trending.products') }}" class="tw-tp-view-all">
                            <span>View All Products</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>

                        @if ($trendingProducts->count() > 1)
                            <div class="tw-tp-nav-group d-none" data-tp-nav-group>
                                <button type="button"
                                        class="tw-tp-nav-btn"
                                        data-tp-prev
                                        aria-label="Previous products">
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                </button>
                                <button type="button"
                                        class="tw-tp-nav-btn"
                                        data-tp-next
                                        aria-label="Next products">
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Products Horizontal Track -->
                <div class="tw-tp-track" data-tp-track>
                    <div class="tw-tp-grid" data-tp-grid>
                        @foreach ($trendingProducts as $product)
                            @php
                                $productName = app()->getLocale() === 'ar'
                                    ? ($product->name_ar ?: $product->name_en)
                                    : $product->name_en;
                            @endphp
                            <article class="tw-tp-card" data-tp-card data-product-card>
                                <div class="tw-tp-media">
                                    @if ($product->discount_percent)
                                        <span class="tw-tp-discount-badge">-{{ $product->discount_percent }}%</span>
                                    @endif

                                    <button type="button"
                                            class="tw-tp-wishlist-btn"
                                            data-tp-wishlist
                                            aria-label="Add {{ $productName }} to wishlist"
                                            aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>

                                    <a href="{{ $product->details_url }}" class="tw-tp-img-link" data-card-link aria-label="{{ $productName }}">
                                        @if ($product->display_image_url)
                                            <img src="{{ $product->display_image_url }}"
                                                 alt="{{ $productName }}"
                                                 class="tw-tp-img"
                                                 data-card-img
                                                 data-default-src="{{ $product->display_image_url }}"
                                                 loading="lazy">
                                        @else
                                            <div class="tw-tp-img-placeholder" aria-hidden="true">
                                                <i class="bi bi-bag"></i>
                                            </div>
                                        @endif
                                    </a>
                                </div>

                                <div class="tw-tp-body">
                                    <h3 class="tw-tp-name" title="{{ $productName }}">
                                        <a href="{{ $product->details_url }}" data-card-link>{{ $productName }}</a>
                                    </h3>

                                    @if (! empty($product->display_colors))
                                        <div class="tw-tp-colors" data-card-colors>
                                            <div class="tw-tp-color-dots" role="group" aria-label="Available colors for {{ $productName }}">
                                                @foreach ($product->display_colors as $colorItem)
                                                    @php
                                                        $isActiveColor = ($product->primary_color['id'] ?? null) === $colorItem['id'];
                                                    @endphp
                                                    <button type="button"
                                                            class="tw-tp-color-dot {{ $isActiveColor ? 'is-active' : '' }}"
                                                            style="background-color: {{ $colorItem['code'] }};"
                                                            title="{{ $colorItem['name'] }}"
                                                            aria-label="{{ $colorItem['name'] }}"
                                                            aria-pressed="{{ $isActiveColor ? 'true' : 'false' }}"
                                                            data-card-color-swatch
                                                            data-color-id="{{ $colorItem['id'] }}"
                                                            data-color-name="{{ $colorItem['name'] }}"
                                                            data-color-image="{{ $colorItem['cover_image_url'] ?? '' }}"
                                                            data-color-url="{{ route('product.details', ['identifier' => $product->slug ?: $product->id, 'color' => $colorItem['id']]) }}">
                                                    </button>
                                                @endforeach
                                            </div>
                                            <span class="tw-tp-color-name" data-card-color-name>{{ $product->primary_color['name'] ?? $product->display_colors[0]['name'] }}</span>
                                        </div>
                                    @endif

                                    <div class="tw-tp-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-tp-rating-text">{{ $product->meta_label }}</span>
                                    </div>

                                    <div class="tw-tp-price-row">
                                        <span class="tw-tp-price">{{ $product->formatted_display_price }}</span>
                                        @if ($product->formatted_compare_price)
                                            <span class="tw-tp-old-price">{{ $product->formatted_compare_price }}</span>
                                        @endif
                                    </div>

                                    <button type="button"
                                            class="tw-tp-cart-btn"
                                            data-tp-add-cart
                                            data-product-id="{{ $product->id }}">
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>
    @endif

    <!-- 7. Deals of the Week Section (Static HTML + Bootstrap + CSS UI) -->
    <section class="tw-dow-section" id="deals-of-the-week" aria-label="Deals of the Week" data-dow-section>
        <div class="container-fluid px-2 px-md-3">
            <div class="tw-dow-shell">

                <!-- Left Dark Promo Banner -->
                <div class="tw-dow-banner">
                    <div class="tw-dow-banner-accent" aria-hidden="true"></div>

                    <div class="tw-dow-banner-content">
                        <div class="tw-dow-banner-head">
                            <span class="tw-dow-bolt" aria-hidden="true">
                                <svg width="28" height="44" viewBox="0 0 28 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.5 1L2 24.5H13L10.5 43L26 18.5H14.8L16.5 1Z" fill="#ffd41d"/>
                                </svg>
                            </span>
                            <h2 class="tw-dow-banner-title mb-0">
                                <span class="tw-dow-title-white">Deals of</span>
                                <span class="tw-dow-title-yellow">the Week</span>
                            </h2>
                        </div>

                        <p class="tw-dow-banner-sub">
                            Limited Time Offers<br>on Top Brands
                        </p>

                        <a href="#deals-of-the-week" class="tw-dow-banner-btn text-decoration-none">
                            <span>Shop Deals</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="tw-dow-banner-visual" aria-hidden="true">
                        <div class="tw-dow-pedestal"></div>
                        <img src="{{ asset('assets/img/mega-menu/men-new-arrival-shoe.webp') }}"
                             alt=""
                             class="tw-dow-shoe tw-dow-shoe-back"
                             loading="lazy">
                        <img src="{{ asset('assets/img/mega-menu/men-new-arrival-shoe.webp') }}"
                             alt=""
                             class="tw-dow-shoe tw-dow-shoe-front"
                             loading="lazy">
                    </div>
                </div>

                <!-- Right Countdown Header + Deal Product Cards -->
                <div class="tw-dow-content">

                    <!-- Top Bar: Hurry Up Countdown + View All & Arrows -->
                    <div class="tw-dow-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="tw-dow-countdown-wrap d-flex align-items-center flex-wrap gap-2">
                            <span class="tw-dow-hurry">Hurry Up! Offer Ends In</span>

                            <div class="tw-dow-timer d-inline-flex align-items-center" data-dow-timer>
                                <div class="tw-dow-time-box">
                                    <span class="tw-dow-time-num" data-dow-days>02</span>
                                    <span class="tw-dow-time-label">Days</span>
                                </div>
                                <span class="tw-dow-time-sep">:</span>
                                <div class="tw-dow-time-box">
                                    <span class="tw-dow-time-num" data-dow-hrs>14</span>
                                    <span class="tw-dow-time-label">Hrs</span>
                                </div>
                                <span class="tw-dow-time-sep">:</span>
                                <div class="tw-dow-time-box">
                                    <span class="tw-dow-time-num" data-dow-mins>36</span>
                                    <span class="tw-dow-time-label">Mins</span>
                                </div>
                                <span class="tw-dow-time-sep">:</span>
                                <div class="tw-dow-time-box">
                                    <span class="tw-dow-time-num" data-dow-secs>20</span>
                                    <span class="tw-dow-time-label">Secs</span>
                                </div>
                            </div>
                        </div>

                        <div class="tw-dow-actions d-flex align-items-center gap-2">
                            <a href="#deals-of-the-week" class="tw-dow-view-all text-decoration-none">
                                <span>View All Deals</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>

                            <div class="tw-dow-nav-group d-inline-flex align-items-center gap-1" data-dow-nav-group>
                                <button type="button"
                                        class="tw-dow-nav-btn"
                                        data-dow-prev
                                        aria-label="Previous deals">
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                </button>
                                <button type="button"
                                        class="tw-dow-nav-btn"
                                        data-dow-next
                                        aria-label="Next deals">
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Deal Cards Track -->
                    <div class="tw-dow-track" data-dow-track>
                        <div class="tw-dow-grid" data-dow-grid>

                            <!-- Deal Card 1 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-50%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Men Hooded Sweatshirt to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-1" class="tw-dow-img-link" aria-label="Men Hooded Sweatshirt">
                                        <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&auto=format&fit=crop&q=80" alt="Men Hooded Sweatshirt" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Men Hooded Sweatshirt">
                                        <a href="#deal-product-1">Men Hooded Sweatshirt</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.5</span>
                                        <span class="tw-dow-count">(301)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹1,299</span>
                                        <span class="tw-dow-old-price">₹2,599</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 2 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-40%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Men Baggy Fit Jeans to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-2" class="tw-dow-img-link" aria-label="Men Baggy Fit Jeans">
                                        <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&auto=format&fit=crop&q=80" alt="Men Baggy Fit Jeans" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Men Baggy Fit Jeans">
                                        <a href="#deal-product-2">Men Baggy Fit Jeans</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.5</span>
                                        <span class="tw-dow-count">(179)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹1,599</span>
                                        <span class="tw-dow-old-price">₹2,699</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 3 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-35%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Men Graphic Printed Round Neck T-shirt to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-3" class="tw-dow-img-link" aria-label="Men Graphic Printed Round Neck T-shirt">
                                        <img src="https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=400&auto=format&fit=crop&q=80" alt="Men Graphic Printed Round Neck T-shirt" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Men Graphic Printed Round Neck T-shirt">
                                        <a href="#deal-product-3">Men Graphic Printed Round Neck T-shirt</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.6</span>
                                        <span class="tw-dow-count">(248)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹899</span>
                                        <span class="tw-dow-old-price">₹1,399</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 4 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-30%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add UV Protection Sunglasses Unisex to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-4" class="tw-dow-img-link" aria-label="UV Protection Sunglasses Unisex">
                                        <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&auto=format&fit=crop&q=80" alt="UV Protection Sunglasses Unisex" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="UV Protection Sunglasses Unisex">
                                        <a href="#deal-product-4">UV Protection Sunglasses Unisex</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.4</span>
                                        <span class="tw-dow-count">(166)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹799</span>
                                        <span class="tw-dow-old-price">₹1,149</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 5 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-45%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Men Casual Running Sneakers to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-5" class="tw-dow-img-link" aria-label="Men Casual Running Sneakers">
                                        <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=400&auto=format&fit=crop&q=80" alt="Men Casual Running Sneakers" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Men Casual Running Sneakers">
                                        <a href="#deal-product-5">Men Casual Running Sneakers</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.7</span>
                                        <span class="tw-dow-count">(215)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹1,649</span>
                                        <span class="tw-dow-old-price">₹2,999</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 6 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-35%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Classic Chronograph Watch to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-6" class="tw-dow-img-link" aria-label="Classic Chronograph Watch">
                                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&auto=format&fit=crop&q=80" alt="Classic Chronograph Watch" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Classic Chronograph Watch">
                                        <a href="#deal-product-6">Classic Chronograph Watch</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.8</span>
                                        <span class="tw-dow-count">(192)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹2,199</span>
                                        <span class="tw-dow-old-price">₹3,399</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 7 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-38%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Classic Leather Tote Bag to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-7" class="tw-dow-img-link" aria-label="Classic Leather Tote Bag">
                                        <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&auto=format&fit=crop&q=80" alt="Classic Leather Tote Bag" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Classic Leather Tote Bag">
                                        <a href="#deal-product-7">Classic Leather Tote Bag</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.8</span>
                                        <span class="tw-dow-count">(264)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹1,899</span>
                                        <span class="tw-dow-old-price">₹3,099</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 8 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-42%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Men Biker Leather Jacket to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-8" class="tw-dow-img-link" aria-label="Men Biker Leather Jacket">
                                        <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&auto=format&fit=crop&q=80" alt="Men Biker Leather Jacket" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Men Biker Leather Jacket">
                                        <a href="#deal-product-8">Men Biker Leather Jacket</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.9</span>
                                        <span class="tw-dow-count">(148)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹2,899</span>
                                        <span class="tw-dow-old-price">₹4,999</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 9 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-36%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Floral Midi Summer Dress to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-9" class="tw-dow-img-link" aria-label="Floral Midi Summer Dress">
                                        <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&auto=format&fit=crop&q=80" alt="Floral Midi Summer Dress" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Floral Midi Summer Dress">
                                        <a href="#deal-product-9">Floral Midi Summer Dress</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.7</span>
                                        <span class="tw-dow-count">(204)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹1,399</span>
                                        <span class="tw-dow-old-price">₹2,199</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                            <!-- Deal Card 10 -->
                            <article class="tw-dow-card" data-dow-card>
                                <div class="tw-dow-media position-relative">
                                    <span class="tw-dow-badge">-40%</span>
                                    <button type="button" class="tw-dow-wishlist" data-tp-wishlist aria-label="Add Embroidered Cotton Cap to wishlist" aria-pressed="false">
                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                    </button>
                                    <a href="#deal-product-10" class="tw-dow-img-link" aria-label="Embroidered Cotton Cap">
                                        <img src="https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&auto=format&fit=crop&q=80" alt="Embroidered Cotton Cap" class="tw-dow-img" loading="lazy">
                                    </a>
                                </div>
                                <div class="tw-dow-body d-flex flex-column">
                                    <h3 class="tw-dow-name" title="Embroidered Cotton Cap">
                                        <a href="#deal-product-10">Embroidered Cotton Cap</a>
                                    </h3>
                                    <div class="tw-dow-rating">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        <span class="tw-dow-score">4.6</span>
                                        <span class="tw-dow-count">(132)</span>
                                    </div>
                                    <div class="tw-dow-price-row">
                                        <span class="tw-dow-price">₹479</span>
                                        <span class="tw-dow-old-price">₹799</span>
                                    </div>
                                    <button type="button" class="tw-dow-cart-btn" data-tp-add-cart>
                                        <i class="bi bi-cart3" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </article>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- 8. Top Selling Products Section (Static HTML + Bootstrap + CSS, Single Row Carousel) -->
    <section class="tw-tp-section tw-sfy-section" id="top-selling-products" aria-label="Top Selling Products" data-tp-section>
        <div class="container-fluid px-2 px-md-3">

            <!-- Header Row -->
            <div class="tw-tp-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="tw-tp-title-wrap d-inline-flex align-items-center gap-2">
                    <h2 class="tw-tp-title mb-0">Top Selling Products</h2>
                    <span class="tw-tp-yellow-dash" aria-hidden="true"></span>
                </div>

                <div class="tw-tp-controls d-flex align-items-center gap-2">
                    <a href="#top-selling-products" class="tw-tp-view-all text-decoration-none">
                        <span>View All Products</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>

                    <div class="tw-tp-nav-group d-none" data-tp-nav-group>
                        <button type="button"
                                class="tw-tp-nav-btn"
                                data-tp-prev
                                aria-label="Previous top selling products">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button"
                                class="tw-tp-nav-btn"
                                data-tp-next
                                aria-label="Next top selling products">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Single-Row Horizontal Track -->
            <div class="tw-tp-track" data-tp-track>
                <div class="tw-tp-grid" data-tp-grid>

                    <!-- Top Selling 1 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-42%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Men Slim Fit Denim Shirt to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-1" class="tw-tp-img-link tw-sfy-img-link" aria-label="Men Slim Fit Denim Shirt">
                                <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=400&auto=format&fit=crop&q=80" alt="Men Slim Fit Denim Shirt" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Men Slim Fit Denim Shirt">
                                <a href="#top-selling-1">Men Slim Fit Denim Shirt</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (530) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,149</span>
                                <span class="tw-tp-old-price">₹1,999</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 2 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-35%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Air Flex Running Shoes to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-2" class="tw-tp-img-link tw-sfy-img-link" aria-label="Air Flex Running Shoes">
                                <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=400&auto=format&fit=crop&q=80" alt="Air Flex Running Shoes" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Air Flex Running Shoes">
                                <a href="#top-selling-2">Air Flex Running Shoes</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (418) &bull; Footwear</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,199</span>
                                <span class="tw-tp-old-price">₹3,399</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 3 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Women Tailored Blazer Set to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-3" class="tw-tp-img-link tw-sfy-img-link" aria-label="Women Tailored Blazer Set">
                                <img src="https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?w=400&auto=format&fit=crop&q=80" alt="Women Tailored Blazer Set" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Women Tailored Blazer Set">
                                <a href="#top-selling-3">Women Tailored Blazer Set</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (392) &bull; Women</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,699</span>
                                <span class="tw-tp-old-price">₹4,499</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 4 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-38%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Chronograph Steel Watch to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-4" class="tw-tp-img-link tw-sfy-img-link" aria-label="Chronograph Steel Watch">
                                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&auto=format&fit=crop&q=80" alt="Chronograph Steel Watch" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Chronograph Steel Watch">
                                <a href="#top-selling-4">Chronograph Steel Watch</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (475) &bull; Watches</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,399</span>
                                <span class="tw-tp-old-price">₹3,899</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 5 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-45%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Men Fleece Pullover Hoodie to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-5" class="tw-tp-img-link tw-sfy-img-link" aria-label="Men Fleece Pullover Hoodie">
                                <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&auto=format&fit=crop&q=80" alt="Men Fleece Pullover Hoodie" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Men Fleece Pullover Hoodie">
                                <a href="#top-selling-5">Men Fleece Pullover Hoodie</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.7 (348) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,349</span>
                                <span class="tw-tp-old-price">₹2,499</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 6 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-36%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Structured Leather Handbag to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-6" class="tw-tp-img-link tw-sfy-img-link" aria-label="Structured Leather Handbag">
                                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&auto=format&fit=crop&q=80" alt="Structured Leather Handbag" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Structured Leather Handbag">
                                <a href="#top-selling-6">Structured Leather Handbag</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (289) &bull; Bags</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,099</span>
                                <span class="tw-tp-old-price">₹3,299</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 7 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-33%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add UV Retro Round Sunglasses to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-7" class="tw-tp-img-link tw-sfy-img-link" aria-label="UV Retro Round Sunglasses">
                                <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&auto=format&fit=crop&q=80" alt="UV Retro Round Sunglasses" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="UV Retro Round Sunglasses">
                                <a href="#top-selling-7">UV Retro Round Sunglasses</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.7 (312) &bull; Eyewear</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹899</span>
                                <span class="tw-tp-old-price">₹1,349</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 8 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Men Graphic Cotton T-Shirt to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-8" class="tw-tp-img-link tw-sfy-img-link" aria-label="Men Graphic Cotton T-Shirt">
                                <img src="https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=400&auto=format&fit=crop&q=80" alt="Men Graphic Cotton T-Shirt" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Men Graphic Cotton T-Shirt">
                                <a href="#top-selling-8">Men Graphic Cotton T-Shirt</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (264) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹799</span>
                                <span class="tw-tp-old-price">₹1,349</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 9 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-39%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Relaxed Fit Indigo Jeans to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-9" class="tw-tp-img-link tw-sfy-img-link" aria-label="Relaxed Fit Indigo Jeans">
                                <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&auto=format&fit=crop&q=80" alt="Relaxed Fit Indigo Jeans" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Relaxed Fit Indigo Jeans">
                                <a href="#top-selling-9">Relaxed Fit Indigo Jeans</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.7 (318) &bull; Denim</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,549</span>
                                <span class="tw-tp-old-price">₹2,549</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 10 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-44%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Sport Street Sneakers to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-10" class="tw-tp-img-link tw-sfy-img-link" aria-label="Sport Street Sneakers">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=400&auto=format&fit=crop&q=80" alt="Sport Street Sneakers" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Sport Street Sneakers">
                                <a href="#top-selling-10">Sport Street Sneakers</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (405) &bull; Footwear</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹1,799</span>
                                <span class="tw-tp-old-price">₹3,199</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 11 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-41%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Men Classic Leather Jacket to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-11" class="tw-tp-img-link tw-sfy-img-link" aria-label="Men Classic Leather Jacket">
                                <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&auto=format&fit=crop&q=80" alt="Men Classic Leather Jacket" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Men Classic Leather Jacket">
                                <a href="#top-selling-11">Men Classic Leather Jacket</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.9 (226) &bull; Men</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹2,999</span>
                                <span class="tw-tp-old-price">₹5,099</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                    <!-- Top Selling 12 -->
                    <article class="tw-tp-card" data-tp-card>
                        <div class="tw-tp-media tw-sfy-media position-relative">
                            <span class="tw-tp-discount-badge">-40%</span>
                            <button type="button" class="tw-tp-wishlist-btn" data-tp-wishlist aria-label="Add Kids Soft Cotton Outfit Set to wishlist" aria-pressed="false">
                                <i class="bi bi-heart" aria-hidden="true"></i>
                            </button>
                            <a href="#top-selling-12" class="tw-tp-img-link tw-sfy-img-link" aria-label="Kids Soft Cotton Outfit Set">
                                <img src="https://images.unsplash.com/photo-1519689680058-324335c77eba?w=400&auto=format&fit=crop&q=80" alt="Kids Soft Cotton Outfit Set" class="tw-tp-img tw-sfy-img" loading="lazy">
                            </a>
                        </div>
                        <div class="tw-tp-body d-flex flex-column">
                            <h3 class="tw-tp-name" title="Kids Soft Cotton Outfit Set">
                                <a href="#top-selling-12">Kids Soft Cotton Outfit Set</a>
                            </h3>
                            <div class="tw-tp-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <span class="tw-tp-rating-text">4.8 (174) &bull; Kids</span>
                            </div>
                            <div class="tw-tp-price-row">
                                <span class="tw-tp-price">₹849</span>
                                <span class="tw-tp-old-price">₹1,399</span>
                            </div>
                            <button type="button" class="tw-tp-cart-btn" data-tp-add-cart>
                                <i class="bi bi-cart3" aria-hidden="true"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </article>

                </div>
            </div>

        </div>
    </section>

    <!-- 9. Best Selling Products Section (Static HTML + Bootstrap + CSS, Single Row Carousel) -->
    <section class="tw-bestseller-section" id="best-selling-products" aria-label="Best Selling Products" data-tp-section>
        <div class="container-fluid px-2 px-md-3">

            <!-- Header Row -->
            <div class="tw-bestseller-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="tw-bestseller-title-group d-flex align-items-center flex-wrap gap-2">
                    <h2 class="tw-bestseller-title mb-0">Best Selling Products</h2>
                    <span class="tw-tp-yellow-dash" aria-hidden="true"></span>
                    <span class="tw-bestseller-pill">
                        <i class="fa-solid fa-fire" aria-hidden="true"></i> Top Rated
                    </span>
                </div>

                <div class="tw-tp-controls d-flex align-items-center gap-2">
                    <a href="#best-selling-products" class="tw-tp-view-all text-decoration-none">
                        <span>View All Products</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>

                    <div class="tw-tp-nav-group d-none" data-tp-nav-group>
                        <button type="button"
                                class="tw-tp-nav-btn"
                                data-tp-prev
                                aria-label="Previous best selling products">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button"
                                class="tw-tp-nav-btn"
                                data-tp-next
                                aria-label="Next best selling products">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Single-Row Horizontal Track -->
            <div class="tw-tp-track" data-tp-track>
                <div class="tw-bestseller-grid" data-tp-grid>

                <!-- Best Seller 1 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="men">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">#1 Top</span>
                        <span class="tw-bestseller-discount">-40%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Classic Biker Leather Jacket to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-1" class="tw-bestseller-img-link" aria-label="Classic Biker Leather Jacket">
                            <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=450&auto=format&fit=crop&q=80" alt="Classic Biker Leather Jacket" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Men's Outerwear</span>
                        <h3 class="tw-bestseller-name" title="Classic Biker Leather Jacket">
                            <a href="#bestseller-1">Classic Biker Leather Jacket</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.9</strong> (640)
                            </span>
                            <span class="tw-bestseller-sold">2.1k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹3,299</span>
                            <span class="tw-bestseller-old-price">₹5,499</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 2 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="footwear">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">#2 Top</span>
                        <span class="tw-bestseller-discount">-37%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Street Runner Pro Sneakers to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-2" class="tw-bestseller-img-link" aria-label="Street Runner Pro Sneakers">
                            <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=450&auto=format&fit=crop&q=80" alt="Street Runner Pro Sneakers" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Footwear</span>
                        <h3 class="tw-bestseller-name" title="Street Runner Pro Sneakers">
                            <a href="#bestseller-2">Street Runner Pro Sneakers</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.8</strong> (512)
                            </span>
                            <span class="tw-bestseller-sold">1.8k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹1,899</span>
                            <span class="tw-bestseller-old-price">₹2,999</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 3 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="women">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">#3 Top</span>
                        <span class="tw-bestseller-discount">-40%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Floral Midi Summer Dress to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-3" class="tw-bestseller-img-link" aria-label="Floral Midi Summer Dress">
                            <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=450&auto=format&fit=crop&q=80" alt="Floral Midi Summer Dress" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Women's Dresses</span>
                        <h3 class="tw-bestseller-name" title="Floral Midi Summer Dress">
                            <a href="#bestseller-3">Floral Midi Summer Dress</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.9</strong> (488)
                            </span>
                            <span class="tw-bestseller-sold">1.5k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹1,499</span>
                            <span class="tw-bestseller-old-price">₹2,499</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 4 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="accessories">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-37%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Classic Leather Tote Bag to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-4" class="tw-bestseller-img-link" aria-label="Classic Leather Tote Bag">
                            <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=450&auto=format&fit=crop&q=80" alt="Classic Leather Tote Bag" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Handbags</span>
                        <h3 class="tw-bestseller-name" title="Classic Leather Tote Bag">
                            <a href="#bestseller-4">Classic Leather Tote Bag</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.9</strong> (395)
                            </span>
                            <span class="tw-bestseller-sold">1.3k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹2,199</span>
                            <span class="tw-bestseller-old-price">₹3,499</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 5 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="accessories">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-38%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Minimalist Analog Wrist Watch to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-5" class="tw-bestseller-img-link" aria-label="Minimalist Analog Wrist Watch">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=450&auto=format&fit=crop&q=80" alt="Minimalist Analog Wrist Watch" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Watches</span>
                        <h3 class="tw-bestseller-name" title="Minimalist Analog Wrist Watch">
                            <a href="#bestseller-5">Minimalist Analog Wrist Watch</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.8</strong> (442)
                            </span>
                            <span class="tw-bestseller-sold">1.4k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹2,499</span>
                            <span class="tw-bestseller-old-price">₹3,999</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 6 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="men">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-50%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Fleece Pullover Hooded Sweatshirt to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-6" class="tw-bestseller-img-link" aria-label="Fleece Pullover Hooded Sweatshirt">
                            <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=450&auto=format&fit=crop&q=80" alt="Fleece Pullover Hooded Sweatshirt" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Men's Winterwear</span>
                        <h3 class="tw-bestseller-name" title="Fleece Pullover Hooded Sweatshirt">
                            <a href="#bestseller-6">Fleece Pullover Hooded Sweatshirt</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.7</strong> (380)
                            </span>
                            <span class="tw-bestseller-sold">1.1k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹1,299</span>
                            <span class="tw-bestseller-old-price">₹2,599</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 7 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="women">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-42%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Everyday Cotton Oversized Tee to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-7" class="tw-bestseller-img-link" aria-label="Everyday Cotton Oversized Tee">
                            <img src="https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?w=450&auto=format&fit=crop&q=80" alt="Everyday Cotton Oversized Tee" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Women's Casuals</span>
                        <h3 class="tw-bestseller-name" title="Everyday Cotton Oversized Tee">
                            <a href="#bestseller-7">Everyday Cotton Oversized Tee</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.8</strong> (520)
                            </span>
                            <span class="tw-bestseller-sold">1.9k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹699</span>
                            <span class="tw-bestseller-old-price">₹1,199</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 8 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="men">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-38%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Slim Fit Indigo Denim Jeans to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-8" class="tw-bestseller-img-link" aria-label="Slim Fit Indigo Denim Jeans">
                            <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=450&auto=format&fit=crop&q=80" alt="Slim Fit Indigo Denim Jeans" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Men's Denim</span>
                        <h3 class="tw-bestseller-name" title="Slim Fit Indigo Denim Jeans">
                            <a href="#bestseller-8">Slim Fit Indigo Denim Jeans</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.7</strong> (334)
                            </span>
                            <span class="tw-bestseller-sold">980+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹1,599</span>
                            <span class="tw-bestseller-old-price">₹2,599</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 9 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="footwear">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-38%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Urban Court High-Top Sneakers to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-9" class="tw-bestseller-img-link" aria-label="Urban Court High-Top Sneakers">
                            <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=450&auto=format&fit=crop&q=80" alt="Urban Court High-Top Sneakers" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Footwear</span>
                        <h3 class="tw-bestseller-name" title="Urban Court High-Top Sneakers">
                            <a href="#bestseller-9">Urban Court High-Top Sneakers</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.8</strong> (276)
                            </span>
                            <span class="tw-bestseller-sold">860+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹2,299</span>
                            <span class="tw-bestseller-old-price">₹3,699</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 10 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="accessories">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-44%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Polarized Aviator Sunglasses to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-10" class="tw-bestseller-img-link" aria-label="Polarized Aviator Sunglasses">
                            <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=450&auto=format&fit=crop&q=80" alt="Polarized Aviator Sunglasses" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Eyewear</span>
                        <h3 class="tw-bestseller-name" title="Polarized Aviator Sunglasses">
                            <a href="#bestseller-10">Polarized Aviator Sunglasses</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.7</strong> (315)
                            </span>
                            <span class="tw-bestseller-sold">1.0k+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹999</span>
                            <span class="tw-bestseller-old-price">₹1,799</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 11 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="men">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-35%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Men Graphic Cotton Round Neck Tee to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-11" class="tw-bestseller-img-link" aria-label="Men Graphic Cotton Round Neck Tee">
                            <img src="https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=450&auto=format&fit=crop&q=80" alt="Men Graphic Cotton Round Neck Tee" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Men's Topwear</span>
                        <h3 class="tw-bestseller-name" title="Men Graphic Cotton Round Neck Tee">
                            <a href="#bestseller-11">Men Graphic Cotton Round Neck Tee</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.6</strong> (248)
                            </span>
                            <span class="tw-bestseller-sold">920+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹899</span>
                            <span class="tw-bestseller-old-price">₹1,399</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                <!-- Best Seller 12 -->
                <article class="tw-bestseller-card" data-tp-card data-bestseller-category="kids">
                    <div class="tw-bestseller-media position-relative">
                        <span class="tw-bestseller-rank">Best Seller</span>
                        <span class="tw-bestseller-discount">-40%</span>
                        <button type="button" class="tw-bestseller-wishlist" data-tp-wishlist aria-label="Add Kids Pure Cotton Lounge Set to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <a href="#bestseller-12" class="tw-bestseller-img-link" aria-label="Kids Pure Cotton Lounge Set">
                            <img src="https://images.unsplash.com/photo-1519689680058-324335c77eba?w=450&auto=format&fit=crop&q=80" alt="Kids Pure Cotton Lounge Set" class="tw-bestseller-img" loading="lazy">
                        </a>
                    </div>
                    <div class="tw-bestseller-body d-flex flex-column">
                        <span class="tw-bestseller-cat">Kids' Wear</span>
                        <h3 class="tw-bestseller-name" title="Kids Pure Cotton Lounge Set">
                            <a href="#bestseller-12">Kids Pure Cotton Lounge Set</a>
                        </h3>
                        <div class="tw-bestseller-meta">
                            <span class="tw-bestseller-rating">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                                <strong>4.9</strong> (194)
                            </span>
                            <span class="tw-bestseller-sold">740+ sold</span>
                        </div>
                        <div class="tw-bestseller-price-row">
                            <span class="tw-bestseller-price">₹899</span>
                            <span class="tw-bestseller-old-price">₹1,499</span>
                        </div>
                        <button type="button" class="tw-bestseller-cart-btn" data-tp-add-cart>
                            <i class="bi bi-cart3" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>
                </article>

                </div>
            </div>

        </div>
    </section>

    <!-- 10. Shop by Brand Auto-Scrolling Section (Static HTML + Bootstrap + CSS) -->
    <section class="tw-brands-section" id="shop-by-brand" aria-label="Shop by Brand">
        <div class="container-fluid px-2 px-md-3">

            <!-- Header Row -->
            <div class="tw-brands-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="tw-tp-title-wrap d-inline-flex align-items-center gap-2">
                    <h2 class="tw-tp-title mb-0">Shop by Brand</h2>
                    <span class="tw-tp-yellow-dash" aria-hidden="true"></span>
                </div>
            </div>

            <!-- Auto-Scrolling Infinite Marquee -->
            <div class="tw-brands-viewport">
                <div class="tw-brands-marquee">

                    <!-- Group 1 (Interactive) -->
                    <div class="tw-brands-group">
                        <a href="#brand-nike" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--italic">NIKE</div>
                            <span class="tw-brand-sub">Footwear &amp; Active</span>
                            <span class="tw-brand-offer">Up to 40% OFF</span>
                        </a>

                        <a href="#brand-adidas" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--bold">adidas</div>
                            <span class="tw-brand-sub">Sport &amp; Streetwear</span>
                            <span class="tw-brand-offer">Min 30% OFF</span>
                        </a>

                        <a href="#brand-zara" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--serif">ZARA</div>
                            <span class="tw-brand-sub">Modern Fashion</span>
                            <span class="tw-brand-offer">New Season</span>
                        </a>

                        <a href="#brand-hm" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--red">H&amp;M</div>
                            <span class="tw-brand-sub">Everyday Style</span>
                            <span class="tw-brand-offer">Up to 50% OFF</span>
                        </a>

                        <a href="#brand-puma" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--wide">PUMA</div>
                            <span class="tw-brand-sub">Sneakers &amp; Athleisure</span>
                            <span class="tw-brand-offer">Flat 35% OFF</span>
                        </a>

                        <a href="#brand-levis" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--badge">LEVI'S</div>
                            <span class="tw-brand-sub">Original Denim</span>
                            <span class="tw-brand-offer">Min 25% OFF</span>
                        </a>

                        <a href="#brand-allen-solly" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--clean">ALLEN SOLLY</div>
                            <span class="tw-brand-sub">Smart Casuals</span>
                            <span class="tw-brand-offer">Up to 45% OFF</span>
                        </a>

                        <a href="#brand-fossil" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--spaced">FOSSIL</div>
                            <span class="tw-brand-sub">Watches &amp; Bags</span>
                            <span class="tw-brand-offer">Up to 35% OFF</span>
                        </a>

                        <a href="#brand-rayban" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--script">Ray-Ban</div>
                            <span class="tw-brand-sub">Iconic Eyewear</span>
                            <span class="tw-brand-offer">Min 20% OFF</span>
                        </a>

                        <a href="#brand-ck" class="tw-brand-card text-decoration-none">
                            <div class="tw-brand-mark tw-brand-mark--clean">Calvin Klein</div>
                            <span class="tw-brand-sub">Luxury Essentials</span>
                            <span class="tw-brand-offer">Up to 40% OFF</span>
                        </a>
                    </div>

                    <!-- Group 2 (Seamless Loop Duplicate) -->
                    <div class="tw-brands-group" aria-hidden="true">
                        <a href="#brand-nike" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--italic">NIKE</div>
                            <span class="tw-brand-sub">Footwear &amp; Active</span>
                            <span class="tw-brand-offer">Up to 40% OFF</span>
                        </a>

                        <a href="#brand-adidas" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--bold">adidas</div>
                            <span class="tw-brand-sub">Sport &amp; Streetwear</span>
                            <span class="tw-brand-offer">Min 30% OFF</span>
                        </a>

                        <a href="#brand-zara" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--serif">ZARA</div>
                            <span class="tw-brand-sub">Modern Fashion</span>
                            <span class="tw-brand-offer">New Season</span>
                        </a>

                        <a href="#brand-hm" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--red">H&amp;M</div>
                            <span class="tw-brand-sub">Everyday Style</span>
                            <span class="tw-brand-offer">Up to 50% OFF</span>
                        </a>

                        <a href="#brand-puma" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--wide">PUMA</div>
                            <span class="tw-brand-sub">Sneakers &amp; Athleisure</span>
                            <span class="tw-brand-offer">Flat 35% OFF</span>
                        </a>

                        <a href="#brand-levis" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--badge">LEVI'S</div>
                            <span class="tw-brand-sub">Original Denim</span>
                            <span class="tw-brand-offer">Min 25% OFF</span>
                        </a>

                        <a href="#brand-allen-solly" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--clean">ALLEN SOLLY</div>
                            <span class="tw-brand-sub">Smart Casuals</span>
                            <span class="tw-brand-offer">Up to 45% OFF</span>
                        </a>

                        <a href="#brand-fossil" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--spaced">FOSSIL</div>
                            <span class="tw-brand-sub">Watches &amp; Bags</span>
                            <span class="tw-brand-offer">Up to 35% OFF</span>
                        </a>

                        <a href="#brand-rayban" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--script">Ray-Ban</div>
                            <span class="tw-brand-sub">Iconic Eyewear</span>
                            <span class="tw-brand-offer">Min 20% OFF</span>
                        </a>

                        <a href="#brand-ck" class="tw-brand-card text-decoration-none" tabindex="-1">
                            <div class="tw-brand-mark tw-brand-mark--clean">Calvin Klein</div>
                            <span class="tw-brand-sub">Luxury Essentials</span>
                            <span class="tw-brand-offer">Up to 40% OFF</span>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- 11. Dark Navy Value Highlights Bar (Static HTML + Bootstrap + CSS) -->
    <section class="tw-highlights-section" aria-label="Why Shop With TrendWear">
        <div class="container-fluid px-2 px-md-3">
            <div class="tw-highlights-bar">

                <!-- 1. Best Price -->
                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Best Price</h6>
                        <p>Always</p>
                    </div>
                </div>

                <!-- 2. Secure Shopping -->
                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Secure Shopping</h6>
                        <p>100% Safe</p>
                    </div>
                </div>

                <!-- 3. Easy Returns -->
                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path>
                            <path d="M3 3v5h5"></path>
                            <path d="M21 12a9 9 0 0 1-3 6.7L21 16"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Easy Returns</h6>
                        <p>Within 7 Days</p>
                    </div>
                </div>

                <!-- 4. Dedicated Support -->
                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Dedicated Support</h6>
                        <p>24/7 Assistance</p>
                    </div>
                </div>

                <!-- 5. Exciting Offers -->
                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 12v10H4V12"></path>
                            <path d="M2 7h20v5H2z"></path>
                            <path d="M12 22V7"></path>
                            <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path>
                            <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Exciting Offers</h6>
                        <p>On All Categories</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/page-js/home.js') }}?v={{ time() }}"></script>
@endpush
