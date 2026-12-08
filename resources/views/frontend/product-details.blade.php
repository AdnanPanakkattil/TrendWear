@extends('frontend.layouts.FrontendLayout')

@section('title', $product->display_name.' - TrendWear')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/page-css/product-details.css') }}?v={{ time() }}">
@endpush

@section('content')
<div class="tw-pd-page" data-pd-page>

    <div class="container-fluid px-2 px-md-3 tw-pd-container">

        <!-- 1. Breadcrumb -->
        <nav class="tw-pd-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="tw-pd-crumb-home">
                <i class="bi bi-house-door" aria-hidden="true"></i>
                <span>Home</span>
            </a>
            <i class="bi bi-chevron-right tw-pd-crumb-sep" aria-hidden="true"></i>
            <a href="{{ route('trending.products') }}">Trending Products</a>
            <i class="bi bi-chevron-right tw-pd-crumb-sep" aria-hidden="true"></i>
            <span class="tw-pd-crumb-current" aria-current="page">{{ $product->display_name }}</span>
        </nav>

        <!-- 2. Main 3-Column Product Hero -->
        <section class="tw-pd-hero" aria-label="Product overview">

            <!-- Column 1: Image Gallery (Dark Studio Stage with Golden Rim Pedestal) -->
            <div class="tw-pd-gallery" data-pd-gallery>
                <div class="tw-pd-thumbs" role="list" aria-label="Product thumbnails">
                    @if ($product->display_image_url)
                        <button type="button" class="tw-pd-thumb is-active" data-pd-thumb data-pd-index="0" data-pd-src="{{ $product->display_image_url }}" aria-label="View image 1">
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }} view 1" loading="lazy">
                        </button>
                        <button type="button" class="tw-pd-thumb" data-pd-thumb data-pd-index="1" data-pd-src="{{ $product->display_image_url }}" aria-label="View image 2">
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }} view 2" loading="lazy">
                        </button>
                        <button type="button" class="tw-pd-thumb" data-pd-thumb data-pd-index="2" data-pd-src="{{ $product->display_image_url }}" aria-label="View image 3">
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }} view 3" loading="lazy">
                        </button>
                        <button type="button" class="tw-pd-thumb" data-pd-thumb data-pd-index="3" data-pd-src="{{ $product->display_image_url }}" aria-label="View image 4">
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }} view 4" loading="lazy">
                        </button>
                    @else
                        <div class="tw-pd-thumb is-active tw-pd-thumb--placeholder">
                            <i class="bi bi-bag" aria-hidden="true"></i>
                        </div>
                    @endif

                    <button type="button" class="tw-pd-thumb tw-pd-thumb--360" data-pd-rotate-btn title="Cycle product views" aria-label="Cycle product views">
                        <span class="tw-pd-360-label">360°</span>
                        <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                    </button>

                    <button type="button" class="tw-pd-thumb tw-pd-thumb--video" data-pd-zoom-open title="Product video preview" aria-label="Product preview">
                        @if ($product->display_image_url)
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }} video preview" loading="lazy">
                        @endif
                        <span class="tw-pd-video-play" aria-hidden="true">
                            <i class="bi bi-play-fill"></i>
                        </span>
                    </button>
                </div>

                <div class="tw-pd-stage tw-pd-stage--dark">
                    <div class="tw-pd-stage-beam" aria-hidden="true"></div>
                    <div class="tw-pd-stage-pedestal" aria-hidden="true"></div>

                    @if ($product->discount_percent)
                        <span class="tw-pd-stage-badge">-{{ $product->discount_percent }}%</span>
                    @endif

                    <div class="tw-pd-stage-actions">
                        <button type="button" class="tw-pd-circle-btn" data-pd-wishlist aria-label="Add {{ $product->display_name }} to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="tw-pd-circle-btn" data-pd-share aria-label="Share {{ $product->display_name }}" title="Copy product link">
                            <i class="bi bi-share" aria-hidden="true"></i>
                        </button>
                    </div>

                    <button type="button" class="tw-pd-stage-nav tw-pd-stage-prev" data-pd-prev aria-label="Previous image">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="tw-pd-stage-nav tw-pd-stage-next" data-pd-next aria-label="Next image">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>

                    <div class="tw-pd-main-media">
                        @if ($product->display_image_url)
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }}" class="tw-pd-main-img" data-pd-main-img>
                        @else
                            <div class="tw-pd-main-placeholder" aria-hidden="true">
                                <i class="bi bi-bag"></i>
                            </div>
                        @endif
                    </div>

                    <div class="tw-pd-dots" role="tablist" aria-label="Product image indicators">
                        <button type="button" class="tw-pd-dot is-active" data-pd-dot data-pd-index="0" aria-label="Go to image 1"></button>
                        <button type="button" class="tw-pd-dot" data-pd-dot data-pd-index="1" aria-label="Go to image 2"></button>
                        <button type="button" class="tw-pd-dot" data-pd-dot data-pd-index="2" aria-label="Go to image 3"></button>
                        <button type="button" class="tw-pd-dot" data-pd-dot data-pd-index="3" aria-label="Go to image 4"></button>
                    </div>

                    <button type="button" class="tw-pd-zoom-btn" data-pd-zoom-open aria-label="Expand image" title="View full image">
                        <i class="bi bi-fullscreen" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <!-- Column 2: Product Information & Purchase Controls -->
            <div class="tw-pd-info">
                <div class="tw-pd-brand-row d-flex align-items-center justify-content-between">
                    <span class="tw-pd-brand">TrendWear</span>
                    <span class="tw-pd-bestseller-tag">Bestseller</span>
                </div>

                <h1 class="tw-pd-title">{{ $product->display_name }}</h1>

                <div class="tw-pd-rating-strip">
                    <span class="tw-pd-rating-score">
                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                        <strong>4.6</strong>
                    </span>
                    <button type="button" class="tw-pd-review-link" data-pd-jump-tab="reviews">(320 Reviews)</button>
                    <span class="tw-pd-strip-sep">|</span>
                    <span class="tw-pd-sold-count">1,250+ Sold</span>
                </div>

                <!-- Price Row (Backend Amount) -->
                <div class="tw-pd-price-block">
                    <div class="tw-pd-price-row">
                        <span class="tw-pd-price">{{ $product->formatted_display_price }}</span>
                        @if ($product->formatted_compare_price)
                            <span class="tw-pd-compare-price">{{ $product->formatted_compare_price }}</span>
                        @endif
                        @if ($product->discount_percent)
                            <span class="tw-pd-off-pill">{{ $product->discount_percent }}% OFF</span>
                        @endif
                    </div>
                    <p class="tw-pd-tax-note">Inclusive of all taxes</p>
                </div>

                <!-- Prepaid Coupon Banner (UI Only, Expandable) -->
                <div class="tw-pd-offer-box" data-pd-offer-box>
                    <div class="tw-pd-offer-top">
                        <div class="tw-pd-offer-icon" aria-hidden="true">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                        <div class="tw-pd-offer-text">
                            <div class="tw-pd-offer-title">Extra 10% OFF on Prepaid Orders</div>
                            <div class="tw-pd-offer-code-row">
                                <span>Use Code:</span>
                                <span class="tw-pd-code-pill">PREPAID10</span>
                                <button type="button" class="tw-pd-copy-code" data-pd-copy-code="PREPAID10" aria-label="Copy promo code PREPAID10">
                                    <i class="bi bi-copy" aria-hidden="true"></i>
                                    <span data-pd-copy-label>Copy</span>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="tw-pd-offer-toggle" data-pd-offer-toggle aria-expanded="false" aria-label="Toggle offer details">
                            <i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="tw-pd-offer-extra d-none" data-pd-offer-extra>
                        Applicable on UPI, Credit Card, Debit Card &amp; Net Banking orders above ₹999. Max discount ₹500.
                    </div>
                </div>

                <!-- Color Selector (UI Only) -->
                <div class="tw-pd-option-group">
                    <div class="tw-pd-option-head">
                        <span class="tw-pd-option-label">Color: <strong data-pd-color-label>White / Yellow / Black</strong></span>
                    </div>

                    <div class="tw-pd-color-list">
                        <button type="button" class="tw-pd-color-card is-active" data-pd-color data-color-name="White / Yellow / Black" aria-label="White / Yellow / Black">
                            @if ($product->display_image_url)
                                <img src="{{ $product->display_image_url }}" alt="White / Yellow / Black" class="tw-pd-color-img">
                            @else
                                <span class="tw-pd-color-dot" style="background-color: #facc15;"></span>
                            @endif
                        </button>
                        <button type="button" class="tw-pd-color-card" data-pd-color data-color-name="Jet Black" aria-label="Jet Black">
                            <span class="tw-pd-color-dot" style="background-color: #111827;"></span>
                        </button>
                        <button type="button" class="tw-pd-color-card" data-pd-color data-color-name="Royal Navy" aria-label="Royal Navy">
                            <span class="tw-pd-color-dot" style="background-color: #1e3a8a;"></span>
                        </button>
                        <button type="button" class="tw-pd-color-card" data-pd-color data-color-name="Slate Grey" aria-label="Slate Grey">
                            <span class="tw-pd-color-dot" style="background-color: #64748b;"></span>
                        </button>
                        <button type="button" class="tw-pd-color-card" data-pd-color data-color-name="Crimson Red" aria-label="Crimson Red">
                            <span class="tw-pd-color-dot" style="background-color: #dc2626;"></span>
                        </button>
                    </div>
                </div>

                <!-- Size Selector (UI Only) -->
                <div class="tw-pd-option-group">
                    <div class="tw-pd-option-head d-flex align-items-center justify-content-between">
                        <span class="tw-pd-option-label">Size (UK): <strong data-pd-size-label>9</strong></span>
                        <button type="button" class="tw-pd-size-guide-link" data-pd-jump-tab="size-guide">
                            <i class="bi bi-rulers" aria-hidden="true"></i>
                            <span>Size Guide</span>
                        </button>
                    </div>

                    <div class="tw-pd-size-list">
                        <button type="button" class="tw-pd-size-btn" data-pd-size data-size-label="6">6</button>
                        <button type="button" class="tw-pd-size-btn" data-pd-size data-size-label="7">7</button>
                        <button type="button" class="tw-pd-size-btn" data-pd-size data-size-label="8">8</button>
                        <button type="button" class="tw-pd-size-btn is-active" data-pd-size data-size-label="9">9</button>
                        <button type="button" class="tw-pd-size-btn" data-pd-size data-size-label="10">10</button>
                        <button type="button" class="tw-pd-size-btn" data-pd-size data-size-label="11">11</button>
                    </div>
                </div>

                <!-- Quantity Stepper (UI Only) -->
                <div class="tw-pd-qty-row">
                    <span class="tw-pd-option-label">Quantity:</span>
                    <div class="tw-pd-qty-box">
                        <button type="button" class="tw-pd-qty-btn" data-pd-qty-dec aria-label="Decrease quantity">
                            <i class="bi bi-dash" aria-hidden="true"></i>
                        </button>
                        <input type="text" class="tw-pd-qty-input" value="1" readonly aria-label="Quantity" data-pd-qty-input>
                        <button type="button" class="tw-pd-qty-btn" data-pd-qty-inc aria-label="Increase quantity">
                            <i class="bi bi-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Primary CTA Row -->
                <div class="tw-pd-cta-row">
                    <button type="button" class="tw-pd-btn-cart" data-pd-add-cart>
                        <i class="bi bi-cart3" aria-hidden="true"></i>
                        <span>Add to Cart</span>
                    </button>

                    <button type="button" class="tw-pd-btn-buy" data-pd-buy-now>
                        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                        <span>Buy Now</span>
                    </button>
                </div>
            </div>

            <!-- Column 3: Delivery, Trust & Available Offers Sidebar -->
            <aside class="tw-pd-sidebar" aria-label="Delivery, guarantees and offers">

                <!-- Card 1: Deliver To -->
                <div class="tw-pd-side-card tw-pd-deliver-card">
                    <div class="tw-pd-trust-item border-0">
                        <div class="tw-pd-trust-icon" aria-hidden="true">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div class="tw-pd-trust-body">
                            <h6>Deliver to Kerala, India <i class="bi bi-chevron-down tw-pd-trust-chevron" aria-hidden="true"></i></h6>
                            <p>Get it by <strong class="tw-pd-delivery-date">Fri, Dec 12</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Trust Guarantees -->
                <div class="tw-pd-side-card tw-pd-trust-card">
                    <div class="tw-pd-trust-item">
                        <div class="tw-pd-trust-icon" aria-hidden="true">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="tw-pd-trust-body">
                            <h6>Free Delivery</h6>
                            <p>On orders above ₹999</p>
                        </div>
                    </div>

                    <div class="tw-pd-trust-item">
                        <div class="tw-pd-trust-icon" aria-hidden="true">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <div class="tw-pd-trust-body">
                            <h6>Easy Returns</h6>
                            <p>Within 7 Days</p>
                        </div>
                    </div>

                    <div class="tw-pd-trust-item">
                        <div class="tw-pd-trust-icon" aria-hidden="true">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="tw-pd-trust-body">
                            <h6>100% Genuine</h6>
                            <p>Branded Products</p>
                        </div>
                    </div>

                    <div class="tw-pd-trust-item">
                        <div class="tw-pd-trust-icon" aria-hidden="true">
                            <i class="bi bi-credit-card-2-front"></i>
                        </div>
                        <div class="tw-pd-trust-body">
                            <h6>Secure Payments</h6>
                            <p>UPI, Cards &amp; Wallets</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Available Offers -->
                <div class="tw-pd-side-card tw-pd-offers-card">
                    <div class="tw-pd-offers-head">
                        <span class="tw-pd-offers-badge" aria-hidden="true">
                            <i class="bi bi-percent"></i>
                        </span>
                        <h6 class="tw-pd-offers-title mb-0">Available Offers</h6>
                    </div>

                    <ul class="tw-pd-offers-list">
                        <li>
                            <i class="bi bi-check2" aria-hidden="true"></i>
                            <span><strong>Bank Offer:</strong> 10% Instant Discount on select cards</span>
                        </li>
                        <li class="d-none" data-pd-more-offer>
                            <i class="bi bi-check2" aria-hidden="true"></i>
                            <span><strong>UPI Offer:</strong> Flat ₹150 cashback on orders above ₹1,499</span>
                        </li>
                        <li class="d-none" data-pd-more-offer>
                            <i class="bi bi-check2" aria-hidden="true"></i>
                            <span><strong>Combo Deal:</strong> Buy 2 items &amp; get extra 5% OFF</span>
                        </li>
                    </ul>

                    <button type="button" class="tw-pd-offers-more-btn" data-pd-toggle-offers>
                        <span data-pd-offers-label>View All Offers</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>

            </aside>

        </section>

        <!-- 3. 5-Item Product Highlights Strip -->
        <section class="tw-pd-key-strip" aria-label="Key product highlights">
            <div class="tw-pd-key-item">
                <span class="tw-pd-key-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"></path>
                        <line x1="16" y1="8" x2="2" y2="22"></line>
                        <line x1="17.5" y1="15" x2="9" y2="15"></line>
                    </svg>
                </span>
                <div class="tw-pd-key-text">
                    <h6>Lightweight</h6>
                    <p>All-day comfort</p>
                </div>
            </div>

            <div class="tw-pd-key-item">
                <span class="tw-pd-key-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"></path>
                        <path d="M9.6 4.6A2 2 0 1 1 11 8H2"></path>
                        <path d="M12.6 19.4A2 2 0 1 0 14 16H2"></path>
                    </svg>
                </span>
                <div class="tw-pd-key-text">
                    <h6>Breathable</h6>
                    <p>Mesh upper</p>
                </div>
            </div>

            <div class="tw-pd-key-item">
                <span class="tw-pd-key-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </span>
                <div class="tw-pd-key-text">
                    <h6>Cushioned Support</h6>
                    <p>Shock absorption</p>
                </div>
            </div>

            <div class="tw-pd-key-item">
                <span class="tw-pd-key-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="13" cy="4" r="2"></circle>
                        <path d="M7 21l3-6 2 2 4-4"></path>
                        <path d="M10 10l3-2 4 3 3-1"></path>
                        <path d="M6 12l2-3 4 1"></path>
                    </svg>
                </span>
                <div class="tw-pd-key-text">
                    <h6>Anti-slip Grip</h6>
                    <p>Better traction</p>
                </div>
            </div>

            <div class="tw-pd-key-item">
                <span class="tw-pd-key-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                </span>
                <div class="tw-pd-key-text">
                    <h6>Durable Build</h6>
                    <p>Long-lasting use</p>
                </div>
            </div>
        </section>

        <!-- 4. Product Tabs + Customer Reviews Summary -->
        <section class="tw-pd-details-grid" id="product-details-tabs" aria-label="Product specifications and reviews">

            <!-- Left Tabbed Card -->
            <div class="tw-pd-tabs-card">
                <div class="tw-pd-tab-nav" role="tablist" aria-label="Product details tabs">
                    <button type="button" class="tw-pd-tab-btn is-active" role="tab" aria-selected="true" data-pd-tab="description">Description</button>
                    <button type="button" class="tw-pd-tab-btn" role="tab" aria-selected="false" data-pd-tab="specifications">Specifications</button>
                    <button type="button" class="tw-pd-tab-btn" role="tab" aria-selected="false" data-pd-tab="reviews">Reviews (320)</button>
                    <button type="button" class="tw-pd-tab-btn" role="tab" aria-selected="false" data-pd-tab="size-guide">Size Guide</button>
                    <button type="button" class="tw-pd-tab-btn" role="tab" aria-selected="false" data-pd-tab="shipping">Shipping &amp; Returns</button>
                    <button type="button" class="tw-pd-tab-btn" role="tab" aria-selected="false" data-pd-tab="faqs">FAQs</button>
                </div>

                <!-- Tab 1: Description -->
                <div class="tw-pd-tab-panel is-active" data-pd-panel="description">
                    <div class="tw-pd-desc-layout">
                        <div class="tw-pd-desc-copy">
                            <h2 class="tw-pd-panel-heading">Product Description</h2>
                            <p class="tw-pd-desc-text">
                                The {{ $product->display_name }} is designed for all-day comfort, support, and standout performance. With a lightweight build, breathable feel, and responsive cushioning, it is perfect for everyday wear, workouts, and casual outings.
                            </p>

                            <ul class="tw-pd-feature-list">
                                <li>
                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                    <span>Lightweight and durable design</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                    <span>Breathable finish for better ventilation</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                    <span>Cushioned support for superior comfort</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                    <span>Anti-slip grip built for reliable traction</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                    <span>Suitable for daily wear, outings, and active lifestyles</span>
                                </li>
                            </ul>
                        </div>

                        <div class="tw-pd-desc-media">
                            @if ($product->display_image_url)
                                <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }} preview" loading="lazy">
                            @else
                                <div class="tw-pd-desc-placeholder" aria-hidden="true">
                                    <i class="bi bi-bag"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Specifications (UI Only) -->
                <div class="tw-pd-tab-panel" data-pd-panel="specifications">
                    <h2 class="tw-pd-panel-heading">Product Specifications</h2>
                    <div class="tw-pd-spec-grid">
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Product Name</span>
                            <span class="tw-pd-spec-val">{{ $product->display_name }}</span>
                        </div>
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Brand</span>
                            <span class="tw-pd-spec-val">TrendWear</span>
                        </div>
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Fit Type</span>
                            <span class="tw-pd-spec-val">Regular Comfort Fit</span>
                        </div>
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Occasion</span>
                            <span class="tw-pd-spec-val">Everyday &amp; Casual</span>
                        </div>
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Care Instructions</span>
                            <span class="tw-pd-spec-val">Wipe with clean dry cloth</span>
                        </div>
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Warranty</span>
                            <span class="tw-pd-spec-val">100% Authentic Guarantee</span>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Reviews (UI Only) -->
                <div class="tw-pd-tab-panel" data-pd-panel="reviews">
                    <h2 class="tw-pd-panel-heading">Verified Customer Reviews</h2>
                    <div class="tw-pd-review-list">
                        <div class="tw-pd-review-item">
                            <div class="tw-pd-review-top">
                                <div>
                                    <strong class="tw-pd-reviewer">Arjun Menon</strong>
                                    <span class="tw-pd-verified"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Verified Buyer</span>
                                </div>
                                <span class="tw-pd-review-stars">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </span>
                            </div>
                            <p class="tw-pd-review-body">Excellent quality and super comfortable fit right out of the box. Looks exactly like the pictures and arrived quickly.</p>
                        </div>

                        <div class="tw-pd-review-item">
                            <div class="tw-pd-review-top">
                                <div>
                                    <strong class="tw-pd-reviewer">Fathima Nair</strong>
                                    <span class="tw-pd-verified"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Verified Buyer</span>
                                </div>
                                <span class="tw-pd-review-stars">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                                </span>
                            </div>
                            <p class="tw-pd-review-body">Great finish and true to size. Neat packaging and awesome value for the price.</p>
                        </div>
                    </div>
                </div>

                <!-- Tab 4: Size Guide (UI Only) -->
                <div class="tw-pd-tab-panel" data-pd-panel="size-guide">
                    <h2 class="tw-pd-panel-heading">Size Guide</h2>
                    <div class="table-responsive">
                        <table class="table tw-pd-size-table mb-0">
                            <thead>
                                <tr>
                                    <th>UK Size</th>
                                    <th>EU Size</th>
                                    <th>US Size</th>
                                    <th>Foot Length (cm)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><strong>6</strong></td><td>40</td><td>7</td><td>25.0</td></tr>
                                <tr><td><strong>7</strong></td><td>41</td><td>8</td><td>25.8</td></tr>
                                <tr><td><strong>8</strong></td><td>42</td><td>9</td><td>26.6</td></tr>
                                <tr><td><strong>9</strong></td><td>43</td><td>10</td><td>27.5</td></tr>
                                <tr><td><strong>10</strong></td><td>44</td><td>11</td><td>28.3</td></tr>
                                <tr><td><strong>11</strong></td><td>45</td><td>12</td><td>29.1</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 5: Shipping & Returns (UI Only) -->
                <div class="tw-pd-tab-panel" data-pd-panel="shipping">
                    <h2 class="tw-pd-panel-heading">Shipping &amp; Returns</h2>
                    <ul class="tw-pd-feature-list">
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>Fast doorstep delivery across Kerala &amp; pan-India pincodes.</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>Free delivery on orders above ₹999.</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>Easy 7-day returns and quick size exchange.</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>100% secure payments via UPI, Credit/Debit Cards &amp; Wallets.</span>
                        </li>
                    </ul>
                </div>

                <!-- Tab 6: FAQs (UI Only) -->
                <div class="tw-pd-tab-panel" data-pd-panel="faqs">
                    <h2 class="tw-pd-panel-heading">Frequently Asked Questions</h2>
                    <div class="tw-pd-faq-list">
                        <div class="tw-pd-faq-item">
                            <h6>Is this product true to size?</h6>
                            <p>Yes, this item follows standard UK sizing. Check our Size Guide tab for exact measurements.</p>
                        </div>
                        <div class="tw-pd-faq-item">
                            <h6>How many days do I have to return or exchange?</h6>
                            <p>You can request an easy return or size exchange within 7 days of delivery with original tags intact.</p>
                        </div>
                        <div class="tw-pd-faq-item">
                            <h6>How do I apply the PREPAID10 offer?</h6>
                            <p>Copy code <strong>PREPAID10</strong> and apply it at checkout when paying via UPI, Card, or Wallet.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Customer Reviews Summary Card (UI Only) -->
            <aside class="tw-pd-reviews-card" aria-label="Customer reviews summary">
                <h3 class="tw-pd-reviews-title">Customer Reviews</h3>

                <div class="tw-pd-reviews-score-row">
                    <i class="fa-solid fa-star tw-pd-reviews-big-star" aria-hidden="true"></i>
                    <span class="tw-pd-reviews-num">4.6</span>
                    <span class="tw-pd-reviews-outof">out of 5</span>
                </div>
                <p class="tw-pd-reviews-based">Based on 320 reviews</p>

                <div class="tw-pd-bars">
                    <div class="tw-pd-bar-row">
                        <span class="tw-pd-bar-label">5 <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                        <div class="tw-pd-bar-track"><div class="tw-pd-bar-fill" style="width: 72%;"></div></div>
                        <span class="tw-pd-bar-pct">72%</span>
                    </div>
                    <div class="tw-pd-bar-row">
                        <span class="tw-pd-bar-label">4 <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                        <div class="tw-pd-bar-track"><div class="tw-pd-bar-fill" style="width: 18%;"></div></div>
                        <span class="tw-pd-bar-pct">18%</span>
                    </div>
                    <div class="tw-pd-bar-row">
                        <span class="tw-pd-bar-label">3 <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                        <div class="tw-pd-bar-track"><div class="tw-pd-bar-fill" style="width: 6%;"></div></div>
                        <span class="tw-pd-bar-pct">6%</span>
                    </div>
                    <div class="tw-pd-bar-row">
                        <span class="tw-pd-bar-label">2 <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                        <div class="tw-pd-bar-track"><div class="tw-pd-bar-fill" style="width: 2%;"></div></div>
                        <span class="tw-pd-bar-pct">2%</span>
                    </div>
                    <div class="tw-pd-bar-row">
                        <span class="tw-pd-bar-label">1 <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                        <div class="tw-pd-bar-track"><div class="tw-pd-bar-fill" style="width: 2%;"></div></div>
                        <span class="tw-pd-bar-pct">2%</span>
                    </div>
                </div>

                <button type="button" class="tw-pd-write-review-btn" data-pd-toggle-review-form>
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <span>Write a Review</span>
                </button>

                <form class="tw-pd-review-form d-none" data-pd-review-form>
                    <div class="tw-pd-star-picker" role="radiogroup" aria-label="Select rating">
                        <button type="button" class="tw-pd-star-pick is-active" data-pd-star-pick="1" aria-label="1 star"><i class="fa-solid fa-star"></i></button>
                        <button type="button" class="tw-pd-star-pick is-active" data-pd-star-pick="2" aria-label="2 stars"><i class="fa-solid fa-star"></i></button>
                        <button type="button" class="tw-pd-star-pick is-active" data-pd-star-pick="3" aria-label="3 stars"><i class="fa-solid fa-star"></i></button>
                        <button type="button" class="tw-pd-star-pick is-active" data-pd-star-pick="4" aria-label="4 stars"><i class="fa-solid fa-star"></i></button>
                        <button type="button" class="tw-pd-star-pick is-active" data-pd-star-pick="5" aria-label="5 stars"><i class="fa-solid fa-star"></i></button>
                    </div>
                    <textarea class="form-control tw-pd-review-textarea" rows="2" placeholder="Share your experience with this product..." required></textarea>
                    <button type="submit" class="tw-pd-review-submit">Submit Review</button>
                </form>
            </aside>

        </section>

        <!-- 5. You May Also Like Carousel -->
        @if ($relatedProducts->isNotEmpty())
            <section class="tw-pd-related" aria-label="You May Also Like" data-pd-related>
                <div class="tw-pd-related-top">
                    <div class="tw-pd-related-header mb-0">
                        <h2 class="tw-pd-related-title">You May Also Like</h2>
                        <span class="tw-tp-yellow-dash" aria-hidden="true"></span>
                    </div>
                    <a href="{{ route('trending.products') }}" class="tw-pd-view-more text-decoration-none">
                        <span>View More</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="tw-pd-related-stage">
                    <button type="button" class="tw-pd-rel-arrow tw-pd-rel-prev" data-pd-rel-prev aria-label="Previous related products">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>

                    <div class="tw-pd-related-track" data-pd-rel-track>
                        <div class="tw-pd-related-grid" data-pd-rel-grid>
                            @foreach ($relatedProducts as $related)
                                <article class="tw-pd-rel-card" data-pd-rel-card>
                                    <div class="tw-pd-rel-media position-relative">
                                        @if ($related->discount_percent)
                                            <span class="tw-pd-rel-badge">-{{ $related->discount_percent }}%</span>
                                        @endif
                                        <button type="button" class="tw-pd-rel-wishlist" data-pd-card-wishlist aria-label="Add {{ $related->display_name }} to wishlist" aria-pressed="false">
                                            <i class="bi bi-heart" aria-hidden="true"></i>
                                        </button>
                                        <a href="{{ $related->details_url }}" class="tw-pd-rel-img-link" aria-label="{{ $related->display_name }}">
                                            @if ($related->display_image_url)
                                                <img src="{{ $related->display_image_url }}" alt="{{ $related->display_name }}" class="tw-pd-rel-img" loading="lazy">
                                            @else
                                                <div class="tw-pd-rel-placeholder" aria-hidden="true">
                                                    <i class="bi bi-bag"></i>
                                                </div>
                                            @endif
                                        </a>
                                    </div>

                                    <div class="tw-pd-rel-body d-flex flex-column">
                                        <h3 class="tw-pd-rel-name" title="{{ $related->display_name }}">
                                            <a href="{{ $related->details_url }}">{{ $related->display_name }}</a>
                                        </h3>
                                        <div class="tw-pd-rel-rating">
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <span>4.5 (180)</span>
                                        </div>
                                        <div class="tw-pd-rel-price-row">
                                            <span class="tw-pd-rel-price">{{ $related->formatted_display_price }}</span>
                                            @if ($related->formatted_compare_price)
                                                <span class="tw-pd-rel-old">{{ $related->formatted_compare_price }}</span>
                                            @endif
                                        </div>
                                        <button type="button" class="tw-pd-rel-cart" data-pd-card-cart>
                                            <i class="bi bi-cart3" aria-hidden="true"></i>
                                            <span>Add to Cart</span>
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <button type="button" class="tw-pd-rel-arrow tw-pd-rel-next" data-pd-rel-next aria-label="Next related products">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </section>
        @endif

        <!-- 6. Bottom Dark Navy Value Highlights Bar -->
        <section class="tw-highlights-section tw-pd-highlights" aria-label="Why Shop With TrendWear">
            <div class="tw-highlights-bar">
                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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

                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Secure Shopping</h6>
                        <p>100% Safe</p>
                    </div>
                </div>

                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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

                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"></path>
                        </svg>
                    </div>
                    <div class="tw-highlight-text">
                        <h6>Dedicated Support</h6>
                        <p>24/7 Assistance</p>
                    </div>
                </div>

                <div class="tw-highlight-item">
                    <div class="tw-highlight-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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
        </section>

    </div>

    <!-- Fullscreen Image Zoom Lightbox -->
    <div class="tw-pd-lightbox d-none" data-pd-lightbox role="dialog" aria-modal="true" aria-label="Product image preview">
        <button type="button" class="tw-pd-lightbox-close" data-pd-zoom-close aria-label="Close preview">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
        <div class="tw-pd-lightbox-inner">
            @if ($product->display_image_url)
                <img src="{{ $product->display_image_url }}" alt="{{ $product->display_name }}" class="tw-pd-lightbox-img" data-pd-lightbox-img>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/page-js/product-details.js') }}?v={{ time() }}"></script>
@endpush
