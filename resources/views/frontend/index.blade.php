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
                            <article class="tw-tp-card" data-tp-card>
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

                                    <a href="#product-{{ $product->slug ?: $product->id }}" class="tw-tp-img-link" aria-label="{{ $productName }}">
                                        @if ($product->display_image_url)
                                            <img src="{{ $product->display_image_url }}"
                                                 alt="{{ $productName }}"
                                                 class="tw-tp-img"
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
                                        <a href="#product-{{ $product->slug ?: $product->id }}">{{ $productName }}</a>
                                    </h3>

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-tp-section]').forEach(function (section) {
                const track = section.querySelector('[data-tp-track]');
                const grid = section.querySelector('[data-tp-grid]');
                const navGroup = section.querySelector('[data-tp-nav-group]');
                const prevBtn = section.querySelector('[data-tp-prev]');
                const nextBtn = section.querySelector('[data-tp-next]');

                const updateNavState = function () {
                    if (!track || !prevBtn || !nextBtn) return;
                    const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
                    const hasOverflow = maxScroll > 4;

                    if (navGroup) {
                        navGroup.classList.toggle('d-none', !hasOverflow);
                    }

                    prevBtn.disabled = !hasOverflow || track.scrollLeft <= 4;
                    nextBtn.disabled = !hasOverflow || track.scrollLeft >= maxScroll - 4;
                };

                const scrollByCard = function (direction) {
                    if (!track || !grid) return;
                    const firstCard = track.querySelector('[data-tp-card]');
                    const gap = parseFloat(window.getComputedStyle(grid).columnGap || '16');
                    const step = firstCard ? firstCard.getBoundingClientRect().width + gap : track.clientWidth * 0.75;

                    track.scrollBy({
                        left: direction * step,
                        behavior: 'smooth',
                    });
                };

                if (prevBtn) {
                    prevBtn.addEventListener('click', function () {
                        scrollByCard(-1);
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function () {
                        scrollByCard(1);
                    });
                }

                if (track) {
                    track.addEventListener('scroll', updateNavState, { passive: true });
                }

                window.addEventListener('resize', updateNavState, { passive: true });
                updateNavState();

                section.querySelectorAll('[data-tp-wishlist]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const isActive = btn.classList.toggle('is-active');
                        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                        const icon = btn.querySelector('i');
                        if (icon) {
                            icon.classList.toggle('bi-heart', !isActive);
                            icon.classList.toggle('bi-heart-fill', isActive);
                        }
                    });
                });

                section.querySelectorAll('[data-tp-add-cart]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const label = btn.querySelector('span');
                        const icon = btn.querySelector('i');
                        const cartBadge = document.querySelector('.tw-cart-badge');

                        if (cartBadge) {
                            const currentCount = parseInt(cartBadge.textContent || '0', 10) || 0;
                            cartBadge.textContent = String(currentCount + 1);
                        }

                        btn.classList.add('is-added');
                        if (label) label.textContent = 'Added';
                        if (icon) {
                            icon.classList.remove('bi-cart3');
                            icon.classList.add('bi-check2');
                        }

                        window.setTimeout(function () {
                            btn.classList.remove('is-added');
                            if (label) label.textContent = 'Add to Cart';
                            if (icon) {
                                icon.classList.remove('bi-check2');
                                icon.classList.add('bi-cart3');
                            }
                        }, 1200);
                    });
                });
            });
        });
    </script>
</div>

@endsection
