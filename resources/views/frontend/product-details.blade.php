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

            <!-- Column 1: Image Gallery -->
            <div class="tw-pd-gallery" data-pd-gallery>
                <div class="tw-pd-thumbs-wrap">
                    <div class="tw-pd-thumbs" data-pd-thumbs>
                        @if ($hasGalleryImages)
                            @foreach ($initialGalleryImages as $imgUrl)
                                <button type="button"
                                        class="tw-pd-thumb @if ($loop->first) is-active @endif"
                                        data-pd-thumb
                                        data-pd-index="{{ $loop->index }}"
                                        data-pd-src="{{ $imgUrl }}">
                                    <img src="{{ $imgUrl }}" alt="{{ $product->display_name }}" loading="lazy">
                                </button>
                            @endforeach
                        @else
                            <div class="tw-pd-thumb is-active tw-pd-thumb--placeholder" data-pd-thumb-placeholder>
                                <i class="bi bi-bag"></i>
                            </div>
                        @endif
                    </div>

                    <button type="button"
                            class="tw-pd-thumb tw-pd-thumb--360 @if (! $hasMultipleGalleryImages) d-none @endif"
                            data-pd-rotate-btn
                            title="Cycle product views">
                        <span class="tw-pd-360-label">360°</span>
                        <i class="bi bi-arrow-repeat"></i>
                    </button>
                </div>

                <div class="tw-pd-stage">
                    <span class="tw-pd-stage-badge @if (! $initialPricing['discount_percent']) d-none @endif" data-pd-stage-badge>
                        @if ($initialPricing['discount_percent'])
                            -{{ $initialPricing['discount_percent'] }}%
                        @endif
                    </span>

                    <div class="tw-pd-stage-actions">
                        <button type="button" class="tw-pd-circle-btn" data-pd-wishlist>
                            <i class="bi bi-heart"></i>
                        </button>
                        <button type="button" class="tw-pd-circle-btn" data-pd-share title="Copy product link">
                            <i class="bi bi-share"></i>
                        </button>
                    </div>

                    <button type="button" class="tw-pd-stage-nav tw-pd-stage-prev @if (! $hasMultipleGalleryImages) d-none @endif" data-pd-prev>
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="tw-pd-stage-nav tw-pd-stage-next @if (! $hasMultipleGalleryImages) d-none @endif" data-pd-next>
                        <i class="bi bi-chevron-right"></i>
                    </button>

                    <div class="tw-pd-main-media">
                        <img src="{{ $mainImage }}"
                             alt="{{ $product->display_name }}"
                             class="tw-pd-main-img @if (! $hasGalleryImages) d-none @endif"
                             data-pd-main-img>
                        <div class="tw-pd-main-placeholder @if ($hasGalleryImages) d-none @endif" data-pd-main-placeholder>
                            <i class="bi bi-bag"></i>
                        </div>
                    </div>

                    <div class="tw-pd-dots @if (! $hasMultipleGalleryImages) d-none @endif" data-pd-dots>
                        @foreach ($initialGalleryImages as $imgUrl)
                            <button type="button"
                                    class="tw-pd-dot @if ($loop->first) is-active @endif"
                                    data-pd-dot
                                    data-pd-index="{{ $loop->index }}"></button>
                        @endforeach
                    </div>

                    <button type="button"
                            class="tw-pd-zoom-btn @if (! $hasGalleryImages) d-none @endif"
                            data-pd-zoom-open
                            title="View full image">
                        <i class="bi bi-fullscreen"></i>
                    </button>
                </div>
            </div>

            <!-- Column 2: Product Information & Purchase Controls -->
            <div class="tw-pd-info">
                <div class="tw-pd-brand-row d-flex align-items-center justify-content-between">
                    <span class="tw-pd-brand">{{ $brandName }}</span>
                    <span class="tw-pd-bestseller-tag">Bestseller</span>
                </div>

                <h1 class="tw-pd-title">
                    {{ $product->display_name }}<span data-pd-title-color>@if (! empty($selectedColor['name'])) ({{ $selectedColor['name'] }})@endif</span>
                </h1>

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
                        <span class="tw-pd-price" data-pd-price>{{ $initialPricing['formatted_display_price'] }}</span>
                        <span class="tw-pd-compare-price @if (! $initialPricing['formatted_compare_price']) d-none @endif" data-pd-compare-price>{{ $initialPricing['formatted_compare_price'] }}</span>
                        <span class="tw-pd-off-pill @if (! $initialPricing['discount_percent']) d-none @endif" data-pd-off-pill>
                            @if ($initialPricing['discount_percent'])
                                {{ $initialPricing['discount_percent'] }}% OFF
                            @endif
                        </span>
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

                <!-- Color Selector (Backend Data) -->
                @if (! empty($productColors))
                    <div class="tw-pd-option-group" data-pd-color-group>
                        <div class="tw-pd-option-head">
                            <span class="tw-pd-option-label">Color: <strong class="tw-pd-color-label-text" data-pd-color-label>{{ $selectedColor['name'] }}</strong></span>
                        </div>

                        <div class="tw-pd-color-list">
                            @foreach ($productColors as $color)
                                <button type="button"
                                        class="tw-pd-color-card @if ($color['is_active']) is-active @endif"
                                        data-pd-color
                                        data-color-id="{{ $color['id'] }}"
                                        data-color-name="{{ $color['name'] }}"
                                        data-color-code="{{ $color['code'] }}"
                                        title="{{ $color['name'] }}">
                                    @if ($color['cover_image_url'])
                                        <img src="{{ $color['cover_image_url'] }}" alt="{{ $color['name'] }}" class="tw-pd-color-img">
                                        <span class="tw-pd-color-badge-dot" style="background-color: {{ $color['code'] }};"></span>
                                    @else
                                        <span class="tw-pd-color-dot" style="background-color: {{ $color['code'] }};"></span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Size Selector (Backend Data) -->
                @if (! empty($productSizes))
                    <div class="tw-pd-option-group" data-pd-size-group>
                        <div class="tw-pd-option-head d-flex align-items-center justify-content-between">
                            <span class="tw-pd-option-label">Size: <strong data-pd-size-label>{{ $selectedSize['display_label'] }}</strong></span>
                            <button type="button" class="tw-pd-size-guide-link" data-pd-jump-tab="size-guide">
                                <i class="bi bi-rulers" aria-hidden="true"></i>
                                <span>Size Guide</span>
                            </button>
                        </div>

                        <div class="tw-pd-size-list">
                            @foreach ($productSizes as $size)
                                <button type="button"
                                        class="tw-pd-size-btn @if ($size['is_active']) is-active @endif @if (! $size['is_available']) is-unavailable @endif"
                                        data-pd-size
                                        data-size-id="{{ $size['id'] }}"
                                        data-size-code="{{ $size['code'] }}"
                                        data-size-label="{{ $size['display_label'] }}"
                                        title="{{ $size['name'] }}"
                                        @if (! $size['is_available']) disabled @endif>{{ $size['code'] }}</button>
                            @endforeach
                        </div>
                    </div>
                @endif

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

            <!-- Column 3: Delivery Details, Highlights & Offers Sidebar -->
            <aside class="tw-pd-sidebar" aria-label="Delivery details, highlights and offers">

                <!-- Section 1: Delivery Details (Flipkart-style grouped panel) -->
                <div class="tw-pd-side-card tw-pd-delivery-panel" data-pd-collapse-card>
                    <button type="button" class="tw-pd-panel-head" data-pd-collapse-toggle aria-expanded="true">
                        <h6 class="tw-pd-panel-title mb-0">Delivery details</h6>
                        <span class="tw-pd-panel-chevron" aria-hidden="true">
                            <i class="bi bi-chevron-up"></i>
                        </span>
                    </button>

                    <div class="tw-pd-panel-body" data-pd-collapse-body>
                        <div class="tw-pd-delivery-box">
                            <!-- Address Row -->
                            <button type="button" class="tw-pd-deliv-row" data-pd-address-toggle aria-expanded="false">
                                <span class="tw-pd-deliv-icon" aria-hidden="true">
                                    <i class="bi bi-house-door"></i>
                                </span>
                                <span class="tw-pd-deliv-content">
                                    <span class="tw-pd-deliv-line">
                                        <strong class="tw-pd-deliv-tag">HOME</strong>
                                        <span class="tw-pd-deliv-addr" data-pd-address-text>Kerala, India - 673001</span>
                                    </span>
                                </span>
                                <i class="bi bi-chevron-right tw-pd-deliv-arrow" aria-hidden="true"></i>
                            </button>

                            <!-- Inline Address / Pincode Editor -->
                            <div class="tw-pd-address-editor d-none" data-pd-address-editor>
                                <div class="tw-pd-address-input-row">
                                    <input type="text"
                                           class="tw-pd-address-input"
                                           placeholder="Enter delivery city or pincode..."
                                           value="Kerala, India - 673001"
                                           aria-label="Delivery address or pincode"
                                           data-pd-address-input>
                                    <button type="button" class="tw-pd-address-save" data-pd-address-save>Check</button>
                                </div>
                            </div>

                            <!-- Delivery ETA Row -->
                            <div class="tw-pd-deliv-row tw-pd-deliv-row--static">
                                <span class="tw-pd-deliv-icon" aria-hidden="true">
                                    <i class="bi bi-truck"></i>
                                </span>
                                <span class="tw-pd-deliv-content">
                                    <span class="tw-pd-deliv-line">
                                        <span>Delivery by</span>
                                        <strong class="tw-pd-delivery-date">{{ $deliveryDate }}</strong>
                                        @if ($isFreeDelivery)
                                            <span class="tw-pd-free-pill">FREE</span>
                                        @endif
                                    </span>
                                    <span class="tw-pd-deliv-sub">Fast doorstep delivery across India</span>
                                </span>
                                <i class="bi bi-chevron-right tw-pd-deliv-arrow" aria-hidden="true"></i>
                            </div>

                            <!-- Seller Row -->
                            <div class="tw-pd-deliv-row tw-pd-deliv-row--static">
                                <span class="tw-pd-deliv-icon" aria-hidden="true">
                                    <i class="bi bi-shop"></i>
                                </span>
                                <span class="tw-pd-deliv-content">
                                    <span class="tw-pd-deliv-line">
                                        <span>Sold By</span>
                                        <strong>{{ $sellerName }}</strong>
                                    </span>
                                    <span class="tw-pd-deliv-sub">
                                        <span class="tw-pd-seller-rating">4.6 <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                                        <span>&bull; Verified TrendWear Partner</span>
                                    </span>
                                </span>
                                <i class="bi bi-chevron-right tw-pd-deliv-arrow" aria-hidden="true"></i>
                            </div>
                        </div>

                        <!-- Trust Pills Strip -->
                        <div class="tw-pd-trust-pills" role="list" aria-label="Order guarantees">
                            <span class="tw-pd-trust-pill" role="listitem">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                <span>{{ $returnDays }}-Day Return</span>
                            </span>
                            <span class="tw-pd-trust-pill" role="listitem">
                                <i class="bi bi-cash-stack" aria-hidden="true"></i>
                                <span>Cash on Delivery</span>
                            </span>
                            <span class="tw-pd-trust-pill" role="listitem">
                                <i class="bi bi-shield-check" aria-hidden="true"></i>
                                <span>TrendWear Assured</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Product Highlights (2-Column Grid + All Details Link) -->
                @if (! empty($productHighlights))
                    <div class="tw-pd-side-card tw-pd-highlights-panel" data-pd-collapse-card>
                        <button type="button" class="tw-pd-panel-head" data-pd-collapse-toggle aria-expanded="true">
                            <h6 class="tw-pd-panel-title mb-0">Product highlights</h6>
                            <span class="tw-pd-panel-chevron" aria-hidden="true">
                                <i class="bi bi-chevron-up"></i>
                            </span>
                        </button>

                        <div class="tw-pd-panel-body" data-pd-collapse-body>
                            <div class="tw-pd-highlights-grid">
                                @foreach ($productHighlights as $highlight)
                                    <div class="tw-pd-hl-cell">
                                        <span class="tw-pd-hl-key">{{ $highlight['label'] }}</span>
                                        @if (! empty($highlight['is_color']))
                                            <strong class="tw-pd-hl-val text-capitalize" data-pd-highlight-color>{{ $highlight['value'] }}</strong>
                                        @else
                                            <strong class="tw-pd-hl-val">{{ $highlight['value'] }}</strong>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="tw-pd-all-details-btn" data-pd-jump-tab="specifications">
                                <span class="tw-pd-all-details-text">
                                    <strong>All details</strong>
                                    <small>Features, description and more</small>
                                </span>
                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Section 3: Available Offers -->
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
                                <article class="tw-pd-rel-card" data-pd-rel-card data-product-card>
                                    <div class="tw-pd-rel-media position-relative">
                                        @if ($related->discount_percent)
                                            <span class="tw-pd-rel-badge">-{{ $related->discount_percent }}%</span>
                                        @endif
                                        <button type="button" class="tw-pd-rel-wishlist" data-pd-card-wishlist aria-label="Add {{ $related->display_name }} to wishlist" aria-pressed="false">
                                            <i class="bi bi-heart" aria-hidden="true"></i>
                                        </button>
                                        <a href="{{ $related->details_url }}" class="tw-pd-rel-img-link" data-card-link aria-label="{{ $related->display_name }}">
                                            @if ($related->display_image_url)
                                                <img src="{{ $related->display_image_url }}"
                                                     alt="{{ $related->display_name }}"
                                                     class="tw-pd-rel-img"
                                                     data-card-img
                                                     data-default-src="{{ $related->display_image_url }}"
                                                     loading="lazy">
                                            @else
                                                <div class="tw-pd-rel-placeholder" aria-hidden="true">
                                                    <i class="bi bi-bag"></i>
                                                </div>
                                            @endif
                                        </a>
                                    </div>

                                    <div class="tw-pd-rel-body d-flex flex-column">
                                        <h3 class="tw-pd-rel-name" title="{{ $related->card_title }}">
                                            <a href="{{ $related->details_url }}" data-card-link>{{ $related->card_title }}</a>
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
            <img src="{{ $mainImage }}"
                 alt="{{ $product->display_name }}"
                 class="tw-pd-lightbox-img @if (! $hasGalleryImages) d-none @endif"
                 data-pd-lightbox-img>
        </div>
    </div>

    <script type="application/json" data-pd-config>@json($productDetailPayload)</script>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/page-js/product-details.js') }}?v={{ time() }}"></script>
@endpush
